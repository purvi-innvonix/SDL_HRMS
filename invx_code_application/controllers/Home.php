<?php

if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}
require_once APPPATH . 'controllers/My_CI_controller.php';
class Home extends My_CI_controller {

	function __construct() {
		parent::__construct();
	}

	public function index() {
		$data = array();
		redirect(base_url_cnt());
	}

	public function error() {
		$this->load->view('error_404');
	}

	public function update_email($user_id = NULL, $token = NULL) {

		if (isset($user_id, $token) && !empty($user_id) && !empty($token)) {
			$this->flexi_auth->verify_updated_email($user_id, $token);
		} else {
			$this->flexi_auth->set_error_message("Require parameter not found to activate email", 'public', FALSE);
		}
		$temp_array = array('output_message' => $this->flexi_auth->get_messages_array());
		$this->session->set_flashdata($temp_array);
		redirect(base_url());
	}

	public function download() {

		$is_file_found = false;
		$file_data = false;
		$is_success = false;
		$message = "";
		if (isset($_GET["file"])) {
			$temp_file = intval(base64_decode($_GET["file"]));
			$this->db->where('status', TRUE);
			$this->db->where('document_id', $temp_file);
			$query = $this->db->get("user_files");
			if ($query->num_rows() > 0) {
				$file_data = $query->result_array();
				$file_data = $file_data[0];
				$is_file_found = true;
			}
		}

		if ($is_file_found) {
			$uploader_user_id = $file_data['uploader_id'];
			$user_doc_loc = $this->config->item("user_documents_path") . "/" . $uploader_user_id;
			if (is_dir($user_doc_loc)) {
				$filename = $user_doc_loc . "/" . $file_data["file_name"];
				if (file_exists($filename)) {
					$is_success = TRUE;
					header('Content-Description: File Transfer');
					header('Content-Type: application/octet-stream');
					header('Content-Disposition: attachment; filename="' . $file_data["client_name"] . '"');
					header('Expires: 0');
					header('Cache-Control: must-revalidate');
					header('Pragma: public');
					header('Content-Length: ' . filesize($filename));
					ob_clean();
					flush();
					readfile($filename);
					exit;
				} else {
					$message = "Request file not found";
				}
			} else {
				$message = "Request file not found";
			}
		} else {
			$message = "Request file not found";
		}

		if ($is_success) {
			$this->flexi_auth->set_status_message($message, 'public', FALSE);
			$temp_array = array('output_message' => $this->flexi_auth->get_messages_array());
			$this->session->set_flashdata($temp_array);
		} else {
			$this->flexi_auth->set_error_message($message, 'public', FALSE);
			$temp_array = array('output_message' => $this->flexi_auth->get_messages_array());
			$this->session->set_flashdata($temp_array);
		}
		redirect(base_url_cnt());
	}

	public function logout() {
		if ($this->auth->is_logged_in()) {
			$this->auth->logout();
			$this->session->set_flashdata($this->auth->get_messages_array());
		}
		redirect(base_url());
	}

	/**
	 * activate_account
	 * User account activation via email.
	 * The default setup of this demo requires that new account registrations must be authenticated via email before the account is activated.
	 * In this demo, this page is accessed via an activation link in the 'views/includes/email/activate_account.tpl.php' email template.
	 */
	function activate_account($user_id = NULL, $token = FALSE) {
		// The 3rd activate_user() parameter verifies whether to check '$token' matches the stored database value.
		// This should always be set to TRUE for users verifying their account via email.
		// Only set this variable to FALSE in an admin environment to allow activation of accounts without requiring the activation token.
		if (isset($user_id) && !empty($user_id) && isset($token) && !empty($token)) {
			$this->auth->activate_user($user_id, $token, TRUE);
			// Save any public status or error messages (Whilst suppressing any admin messages) to CI's flash session data.
		} else {
			$this->auth->set_error_message("Rquired parameter not found to activate account", 'public', FALSE);
		}
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}

	public function reset_forgotten_password($user_id = NULL, $token = NULL) {
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$output_data = array();

		$is_login_error = FALSE;
		$is_register_error = FALSE;
		$is_forget_error = FALSE;
		$reset_forgotten_password = false;
		$set_new_password = false;

		if (isset($_POST) && !empty($_POST) && isset($_POST['reset_forgotten_password'])) {
			$validation_rules = array(
				array('field' => 'uid', 'label' => 'User Authentication Token', 'rules' => 'trim|required'),
				array('field' => 'sid', 'label' => 'Security Authentication Token', 'rules' => 'trim|required'),
				array('field' => 'reset_password', 'label' => 'New Password', 'rules' => 'trim|required|min_length[4]|matches[reset_c_password]'),
				array('field' => 'reset_c_password', 'label' => 'Confirm Password', 'rules' => 'trim|required'),
			);
			$this->form_validation->set_rules($validation_rules);
			// Run the validation.
			if ($this->form_validation->run() == TRUE) {
				$user_id = $_POST['uid'];
				$token = $_POST['sid'];
				$new_password = $_POST['reset_password'];
				$send_email = FALSE;
				$response = $this->auth->forgotten_password_complete($user_id, $token, $new_password, $send_email);
				if (isset($response) && $response) {
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				} else {
					$reset_forgotten_password = TRUE;
					$output_data['is_login_error'] = $is_login_error;
					$output_data['is_register_error'] = $is_register_error;
					$output_data['is_forget_error'] = $is_forget_error;
					$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
					$output_data["is_set_new_password"] = $set_new_password;

					$data['output_data'] = $output_data;
					$data['main_content'] = "common_views/login";
					$data['page_title'] = "Login | Sign Up - Account";
					$this->load->view('common_views/login', $data);
					return;
				}
			} else {
				$reset_forgotten_password = TRUE;
				$output_data['is_login_error'] = $is_login_error;
				$output_data['is_register_error'] = $is_register_error;
				$output_data['is_forget_error'] = $is_forget_error;
				$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
				$output_data["is_set_new_password"] = $set_new_password;

				$data['output_data'] = $output_data;
				$data['main_content'] = "common_views/login";
				$data['page_title'] = "Login | Sign Up - Account";
				$this->load->view('common_views/login', $data);
				return;
			}
		} else {
			if (isset($user_id) && !empty($user_id) && isset($token) && !empty($token)) {
				$response = $this->auth->validate_forgotten_password($user_id, $token);
				if (isset($response) && $response) {
					$reset_forgotten_password = TRUE;

					$output_data['is_login_error'] = $is_login_error;
					$output_data['is_register_error'] = $is_register_error;
					$output_data['is_forget_error'] = $is_forget_error;
					$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
					$output_data["is_set_new_password"] = $set_new_password;

					$data['output_data'] = $output_data;
					$data['main_content'] = "common_views/login";
					$data['page_title'] = "Login | Sign Up - Account";
					$this->load->view('common_views/login', $data);
					return;
				} else {
					$this->auth->set_error_message("Invalid reset link or reset link expire", 'public', FALSE);
				}
			} else {
				$this->auth->set_error_message("Rquired parameter not found to validate forgotten password");
			}
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function set_new_password($user_id = NULL, $token = NULL) {
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$output_data = array();

		$is_login_error = FALSE;
		$is_register_error = FALSE;
		$is_forget_error = FALSE;
		$reset_forgotten_password = false;
		$set_new_password = false;

		if (isset($_POST) && !empty($_POST) && isset($_POST['set_new_password'])) {
			$validation_rules = array(
				array('field' => 'uid', 'label' => 'User Authentication Token', 'rules' => 'trim|required'),
				array('field' => 'sid', 'label' => 'Security Authentication Token', 'rules' => 'trim|required'),
				array('field' => 'reset_password', 'label' => 'New Password', 'rules' => 'trim|required|min_length[4]|matches[reset_c_password]'),
				array('field' => 'reset_c_password', 'label' => 'Confirm Password', 'rules' => 'trim|required'),
			);
			$this->form_validation->set_rules($validation_rules);
			// Run the validation.
			if ($this->form_validation->run() == TRUE) {
				$user_id = $_POST['uid'];
				$token = $_POST['sid'];
				$new_password = $_POST['reset_password'];
				$send_email = FALSE;
				$updated = false;
				$response = false;

				$response = $this->auth->activate_user($user_id, $token, TRUE); // activate user

				if (isset($response) && $response) {
					$updated = $this->auth->update_new_password($user_id, $new_password); // password update
				}

				if (isset($updated) && $updated) {
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				} else {
					$set_new_password = TRUE;
					$output_data['is_login_error'] = $is_login_error;
					$output_data['is_register_error'] = $is_register_error;
					$output_data['is_forget_error'] = $is_forget_error;
					$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
					$output_data["is_set_new_password"] = $set_new_password;

					$data['output_data'] = $output_data;
					$data['main_content'] = "common_views/login";
					$data['page_title'] = "Login | Sign Up - Account";
					$this->load->view('common_views/login', $data);
					return;
				}
			} else {
				$set_new_password = TRUE;
				$output_data['is_login_error'] = $is_login_error;
				$output_data['is_register_error'] = $is_register_error;
				$output_data['is_forget_error'] = $is_forget_error;
				$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
				$output_data["is_set_new_password"] = $set_new_password;

				$data['output_data'] = $output_data;
				$data['main_content'] = "common_views/login";
				$data['page_title'] = "Login | Sign Up - Account";
				$this->load->view('common_views/login', $data);
				return;
			}
		} else {
			if (isset($user_id) && !empty($user_id) && isset($token) && !empty($token)) {

				$set_new_password = TRUE;

				$output_data['is_login_error'] = $is_login_error;
				$output_data['is_register_error'] = $is_register_error;
				$output_data['is_forget_error'] = $is_forget_error;
				$output_data["is_reset_forgotten_password"] = $reset_forgotten_password;
				$output_data["is_set_new_password"] = $set_new_password;

				$data['output_data'] = $output_data;
				$data['main_content'] = "common_views/login";
				$data['page_title'] = "Login | Sign Up - Account";
				$this->load->view('common_views/login', $data);
				return;
			} else {
				$this->auth->set_error_message("Rquired parameter not found to validate new password");
			}
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function user_lists() {
		header('Content-Type: application/json');
		$user_lists = array();
		if ($this->flexi_auth->is_logged_in()) {
			$sql_select = array("uacc_id", "uacc_email", "disp_name");
			$sql_where = array("uacc_active" => 1, "uacc_id !=" => $this->flexi_auth->get_user_id());
			$user_list = $this->flexi_auth->get_users($sql_select, $sql_where)->result_array();
			if (isset($user_list) && !empty($user_list) && count($user_list) > 0) {
				foreach ($user_list as $key => $value) {
					$name = $value['disp_name'] . " (" . $value['uacc_email'] . ")";
					$user_lists[] = array("text" => $name,
						"value" => $value["uacc_id"],
					);
				}
			}
		}
		echo json_encode($user_lists);
	}

	public function myevent() {
		header('Content-Type: application/json');
		$user_lists = array();
		if ($this->flexi_auth->is_logged_in()) {
			$this->db->select('*');
			$query = $this->db->get('events');

			if (isset($query) && !empty($query) && count($query) > 0) {
				$query = $query->result_array();
				foreach ($query as $key => $value) {
					$user_lists[] = array(
						"id" => intval($value["id"]),
						"title" => $value["title"],
						"start" => date('c', strtotime($value["event_created_date"])),
						"end" => date('c', strtotime($value["event_end_date"])),
						"backgroundColor" => $value["color"],
						"className" => "event_title",
						"event_created_by" => intval($value["event_created_by"]),
						"event_desc" => ((isset($value["event_desc"]) && !empty($value["event_desc"])) ? $value["event_desc"] : ""),
					);
				}
			}
		}
		echo json_encode($user_lists);
	}

	public function msg_read() {

		header('Content-Type: application/json');
		$return_data = array();
		$is_success = false;
		$msg = NULL;
		if ($this->flexi_auth->is_logged_in() && isset($_POST) && !empty($_POST) && isset($_POST["data"])) {

			$this->db->where('id', $_POST["data"]);
			$this->db->from('messages');
			$query = $this->db->count_all_results();
			if (isset($query) && !empty($query) && count($query) > 0) {
				$data = array(
					'is_read' => TRUE,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('id', $_POST["data"]);
				if ($this->db->update('messages', $data) > 0) {
					$is_success = TRUE;
					$msg = "Update Successfull";
				} else {
					$msg = "Server Encounter error into updating";
				}
			} else {
				$msg = "message not found";
			}
		} else {
			$msg = "Require Parameter not found";
		}
		$return_data['is_success'] = $is_success;
		$return_data['msg'] = $msg;
		echo json_encode($return_data);
	}

}

/*
How To Message System work:
To test status and error message put in controler or model.

example: This message fuction which used folloing two method
set_status_message('This is a custom ADMIN status message', 'admin', FALSE)
This would set a status message that would NOT be shown in public areas of the site.
set_status_message('This is a custom PUBLIC status message', 'public', FALSE)
This would set a status message that would be shown in public and admin areas of the site.
set_status_message('This is a custom PUBLIC status message', 'public', TRUE)
This would overwrite any existing messages and then set a status message that would be shown in public and admin areas of the site.

1) Method 1:

$output_data = array();
$output_data['output_message'] = array();

This message system is used when u have to add your custom message with all ready set flexi auth message by your corresponding functionality.
This message system is not availble when page is redirect.
This Type message system availbel only view load we bind with our output datas

$this->flexi_auth->set_error_message("Error Message 1",'public', FALSE);
$this->flexi_auth->set_error_message("Error Message 2",'public', FALSE);
$this->flexi_auth->set_status_message("Status Message 1",'public', FALSE);
$this->flexi_auth->set_status_message("Status Message 2",'public', FALSE);
$output_data['output_message'] = $this->flexi_auth->get_messages_array();

2) Method 2:

This message system used when page is redirect, this message is availabel when after page redirect.
this is codeigniter default flash data system.
CodeIgniter supports “flashdata�?, or session data that will only be available for the next request, and is then automatically cleared.

Usage:

$this->flexi_auth->set_status_message("Thank you for registration", 'public', FALSE);
This is our custom message genrate by using flexi auth.

$this->session->set_flashdata($this->flexi_auth->get_messages_array());
by this line we set the all the message genrate by flexi auth or own, all message set into the flashdata

$this->session->flashdata();
By this way we can retrive the flash data in every place of codeigniter, like template or controller or model

 */