<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Account extends My_CI_controller {

	public function __construct() {

		parent::__construct();
		if ($this->auth->is_logged_in()) {
			$this->session->set_flashdata($this->session->flashdata());
			redirect(base_url_cnt());
		}
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	}

	public function index() {
		$output_data = array();

		// remember login
		if ((isset($_COOKIE['autologin']) && $_COOKIE['autologin'] != '') || (isset($_POST['autologin']) && $_POST['autologin'] != '')) {

			//check ip-address
			if (ip_check($this->input->ip_address()) == FALSE) {
				$this->auth->set_error_message("You are not allowed to access");
			} else {
				$remember_me_token = $_COOKIE['autologin'];

				$query = $this->db->select('uacc_email,uacc_password')
					->where("remember_me_token", $remember_me_token)
					->get("user_accounts");

				if ($query->num_rows() == 1) {
					$user = $query->row();
					$this->load->library('encryption');
					$username = $user->uacc_email;
					$password = $this->encryption->decrypt($user->{"uacc_password"});
					if ($this->auth->login($username, $password)) {
						$autocurrenturl = $this->input->cookie('autocurrenturl', TRUE);
						$autocurrenturl = rtrim($autocurrenturl, '/') . '/';
						delete_cookie("autocurrenturl");
						redirect($autocurrenturl);
					}
				}
			}
		}

		$is_login_error = FALSE;
		$is_register_error = FALSE;
		$is_forget_error = FALSE;
		$reset_forgotten_password = false;
		$set_new_password = false;

		if (isset($_POST) & !empty($_POST)) {
			if (isset($_POST["login"])) {
				
				$is_login_error = true;
				$validation_rules = array(
					array('field' => 'log_username', 'label' => 'Email', 'rules' => 'trim|required'),
					array('field' => 'log_password', 'label' => 'Password', 'rules' => 'required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {

					//check ip-address
					if (ip_check($this->input->ip_address()) == FALSE) {
						$this->auth->set_error_message("You are not allowed to access");
					} else {
						
						$username = $this->input->post('log_username');
						$password = $this->input->post('log_password');
						$remember_user = $this->input->post('log_remember');

						$remember_me_token = urlencode(base64_encode($user_id . date('Y-m-d H:i:s')));

						// echo "remember_me_token <pre>";
						// print_r($remember_me_token);
						// exit;

						if ($this->auth->login($username, $password, $remember_user)) {
							
							//echo 'Current PHP version: ' . phpversion();exit;
							$user_id = $this->auth->get_user_id();
							if (isset($remember_user) && !empty($remember_user) && $remember_user == true) {
								$remember_me_token = urlencode(base64_encode($user_id . date('Y-m-d H:i:s')));
								$user_data = array(
									"remember_me_token" => $remember_me_token,
									"uacc_updated_date" => date("Y-m-d H:i:s"),
								);
								$this->db->where("uacc_id", $user_id);
								$this->db->update("user_accounts", $user_data);
								$cookie = array(
									'name' => 'autologin',
									'value' => $remember_me_token,
									'expire' => '31536000',
									'path' => '/',
								);
								$this->input->set_cookie($cookie);
							} else {
								$user_data = array(
									"remember_me_token" => null,
									"uacc_updated_date" => date("Y-m-d H:i:s"),
								);
								$this->db->where("uacc_id", $user_id);
								$this->db->update("user_accounts", $user_data);
								delete_cookie("autologin");
							}
												
							$query = $this->db
							->select('uacc_jwt_access_token')
							->from('user_accounts')
							->where('uacc_id', $user_id)
							->get();
							$access_token = $query->row('uacc_jwt_access_token');
							$response = [
								'status' => true,
								'access_token' => $access_token,
								'redirect_url' => base_url_cnt(),
							];
							
							if($remember_user){
								$cookie = array(
									'name' => 'jwt_access_token',
									'value' => $access_token,
									'expire' => '31536000',
								);
								$this->input->set_cookie($cookie);
							}else{
								$cookie = array(
									'name' => 'jwt_access_token',
									'value' => $access_token,
									'expire' => (int)getenv('JWT_EXPIRATION_TIME'),
								);
								$this->input->set_cookie($cookie);
							}
							
							if ($this->input->is_ajax_request()) {
								echo json_encode($response);
								exit;
							}
							redirect(base_url_cnt());
							$is_login_error = FALSE;
						}
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
			}
			if (isset($_POST["signup"])) {
				$validation_rules = array(
					array('field' => 'reg_username', 'label' => 'Username', 'rules' => 'trim|required|callback_is_allow_signUp'),
					array('field' => 'reg_password', 'label' => 'Password', 'rules' => 'trim|required|min_length[10]|callback_valid_password|matches[reg_c_password]'),
					array('field' => 'reg_c_password', 'label' => 'Confirm Password', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$username = trim($this->input->post('reg_username'));
					$password = trim($this->input->post('reg_password'));
					$user_id = $this->get_userid($username);	
					if (isset($user_id) && intval($user_id)) {
						$response = $this->auth->update_new_password($user_id, $password);
						if (isset($response) && intval($response) > 0) {
							$user_activate = $this->activate_user($user_id);
							if(isset($user_activate) && intval($user_activate) > 0){
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect(base_url() . "account/");
							}else{
								$this->auth->set_error_message("User activation error");
								$is_register_error = true;
							}
						} else {
							$this->auth->set_error_message("User signup error");
							$is_register_error = true;
						}
					} else {
						$this->auth->set_error_message("SignUp error");
						$is_register_error = true;
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
			/*if (isset($_POST["signup"])) {
				$validation_rules = array(
					array('field' => 'reg_username', 'label' => 'Username', 'rules' => 'trim|required|alpha_dash|min_length[4]|is_unique[user_accounts.uacc_username]'),
					array('field' => 'reg_email', 'label' => 'Email Address', 'rules' => 'trim|required|valid_email|is_unique[user_accounts.uacc_email]'),
					array('field' => 'reg_password', 'label' => 'Password', 'rules' => 'trim|required|min_length[4]|matches[reg_c_password]'),
					array('field' => 'reg_c_password', 'label' => 'Confirm Password', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$email = $this->input->post('reg_email');
					$username = $this->input->post('reg_username');
					$password = $this->input->post('reg_password');
					$user_data = FALSE;
					$group_id = NULL;
					$activate = FALSE;
					$response = $this->auth->insert_user($email, $username, $password, $user_data, $group_id, $activate);
					if (isset($response) && intval($response) > 0) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "account/");
					} else {
						$is_register_error = true;
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}*/
			if (isset($_POST["forget"])) {
				$is_forget_error = true;
				$validation_rules = array(
					array('field' => 'forgot_username', 'label' => 'Email', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					//check ip-address
					if (ip_check($this->input->ip_address()) == FALSE) {
						$this->auth->set_error_message("You are not allowed to access");
					} else {
						$username = $this->input->post('forgot_username');
						if ($this->auth->forgotten_password($username)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "account/");
						}
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
			}

		}

		$output_data['is_login_error'] = $is_login_error;
		$output_data['is_register_error'] = $is_register_error;
		$output_data['is_forget_error'] = $is_forget_error;
		$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
		$output_data["is_set_new_password"] = $set_new_password;

		$data['output_data'] = $output_data;
		$data['main_content'] = "common_views/login";
		$data['page_title'] = "Login | Sign Up - Account";
		$this->load->view('common_views/login', $data);
	}

	public function index2() {
		$output_data = array();

		$data['output_data'] = $output_data;
		$data['main_content'] = "common_views/dashboard_index2";
		$data['page_title'] = "Admin Dashboard";
		$this->load->view('templates/template', $data);
	}

	public function index1() {
		$output_data = array();

		$data['output_data'] = $output_data;
		$data['main_content'] = "common_views/dashboard_index1";
		$data['page_title'] = "Admin Dashboard";
		$this->load->view('templates/template', $data);
	}

	/**
	 * check user have block suspend status is null and activate status is 0
	 */
	public function is_allow_signUp($str = NULL) {
		if (!empty($str)) {
			$username = $str."@innvonix.com";
			$this->db->select('t1.uacc_id');

			$this->db->group_start();
			$this->db->where('t1.uacc_email', $username);
			$this->db->or_where('t1.uacc_username', $username);
			$this->db->group_end();

			$this->db->where('t1.uacc_active', FALSE);
			$this->db->where('t1.uacc_suspend IS NULL', null, false);
			$this->db->from('user_accounts t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() != 1) {
				$this->form_validation->set_message('is_allow_signUp', "You are not allowed for SignUp");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	/**
	 * Using jquery check sign up allow or not
	 */
	public function allowSignUp(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$user_slug = trim($_POST['slug']);

			if (isset($user_slug) && !empty($user_slug)) {
				$username = $user_slug."@innvonix.com";
				$this->db->select('t1.uacc_id');

				$this->db->group_start();
				$this->db->where('t1.uacc_email', $username);
				$this->db->or_where('t1.uacc_username', $username);
				$this->db->group_end();

				$this->db->where('t1.uacc_active', FALSE);
				$this->db->where('t1.uacc_suspend IS NULL', null, false);
				$this->db->from('user_accounts t1');
				$sql_query = $this->db->get();
				//if ($sql_query->num_rows() != 1) {  //Comment added by shrungi
				if ($sql_query->num_rows() > 0) { //added this line by shrungi.
					$is_success = TRUE;
					//$message = "You are not allowed for SignUp";
				}else{
					$is_success = FALSE;
					$message = "You are not allowed for SignUp";
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}


	/**
	 * Get user id by using User name
	 */
	public function get_userid($username = NULL){
		$return_data = "";
		if(!empty($username)){
			$user_name = $username."@innvonix.com";
			$this->db->select('uacc_id');
			$this->db->from('user_accounts');
			$this->db->group_start();
			$this->db->where('uacc_email', $user_name);
			$this->db->or_where('uacc_username', $user_name);
			$this->db->group_end();
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->row();
				$return_data = $result->uacc_id;
			}
		}
		return $return_data;
	}

	/**
	 * User activate when password signup
	 */
	public function activate_user($user_id = NULL){
		$return_data = FALSE;
		if(!empty($user_id)){
			$sql_update["uacc_active"] = 1;
			$this->db->update("user_accounts", $sql_update, array("uacc_id" => $user_id));
			return $this->db->affected_rows() == 1;
		}
	}

	public function valid_password($password = ''){
		$password = trim($password);
		$regex_lowercase = '/[a-z]/';
		$regex_uppercase = '/[A-Z]/';
		$regex_number = '/[0-9]/';
		$regex_special = '/[!@#$%^&*()\-_=+{};:,<.>§~]/';

		if (empty($password)){
			$this->form_validation->set_message('valid_password', 'The {field} field is required.');
			return FALSE;
		}

		if (preg_match_all($regex_lowercase, $password) < 1){
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase,uppercase,number,special character.');
			return FALSE;
		}

		if (preg_match_all($regex_uppercase, $password) < 1){
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase,uppercase,number,special character.');
			return FALSE;
		}

		if (preg_match_all($regex_number, $password) < 1){
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase,uppercase,number,special character.');
			return FALSE;
		}

		if (preg_match_all($regex_special, $password) < 1){
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase,uppercase,number,special character.');
			return FALSE;
		}

		if (strlen($password) < 10){
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase,uppercase,number,special character.');
			return FALSE;
		}
		return TRUE;
	}

}
