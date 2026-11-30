<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Group extends My_CI_controller {

	public function __construct() {

		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("group_m");
		if (!($this->auth->is_privileged($this->group_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

	}

	public function index() {
		// $output_data = array();
		// $output_data["cnt_settings"] = array(
		// 	"cnt" => $this->group_m->cnt,
		// 	"child" => $this->group_m->child,
		// );

		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->group_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "group/index";
		$data['page_title'] = "Roles";
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$output_data = array();
		// $output_data["cnt_settings"] = array(
		// 	"cnt" => $this->group_m->cnt,
		// 	"child" => $this->group_m->child,
		// );

		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		if ($this->auth->is_privileged($this->group_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["post"])) {
					$validation_rules = array(
						array('field' => 'ugrp_name', 'label' => 'Role Name', 'rules' => 'trim|required'),
						array('field' => 'ugrp_desc', 'label' => 'Role Description', 'rules' => 'trim|required'),
						array('field' => 'ugrp_admin', 'label' => 'Role Admin', 'rules' => 'trim|numeric'),
						array('field' => 'ugrp_default', 'label' => 'Role Default', 'rules' => 'trim|numeric'),
						//array('field' => 'upriv_groups[]', 'label' => 'Group Group', 'rules' => 'required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->group_m->post()) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->group_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->group_m->cnt["url"]);
				}
			}
			$this->load->vars("active_menu_key", $cnt_key);
			$data['get_default_role'] = $this->group_m->get_default_role($id);
			$data['output_data'] = $output_data;
			$data['main_content'] = "group/post";
			$data['page_title'] = "Add Role";
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		if ($this->auth->is_privileged($this->group_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->auth->is_group_exits($id)) {
					$this->auth->set_error_message("Request " . $this->group_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->group_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->group_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->group_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["put"])) {
					$validation_rules = array(
						array('field' => 'ugrp_name', 'label' => 'Group Title', 'rules' => 'trim|required'),
						array('field' => 'ugrp_desc', 'label' => 'Group Description', 'rules' => 'trim|required'),
						array('field' => 'ugrp_admin', 'label' => 'Group Admin', 'rules' => 'trim|numeric'),
						array('field' => 'ugrp_default', 'label' => 'Group Default', 'rules' => 'trim|numeric'),
						//array('field' => 'upriv_groups[]', 'label' => 'Group Group', 'rules' => 'required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->group_m->put($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->group_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->group_m->cnt["url"]);
				}
			}

			if (isset($id) && !is_null($id)) {
				$query_result = $this->auth_m->get_group_detail($id);
				if (isset($query_result) && !empty($query_result) && count($query_result) == 1) {
					$output_data["update_data"] = $query_result[0];
					$output_data["privilege_data"] = $this->auth_m->get_group_privilege($id);
				} else {
					$this->auth->set_error_message($this->group_m->cnt["short_title"] . " detail has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->group_m->cnt["url"]);
				}
			}
			$this->load->vars("active_menu_key", $cnt_key);

			$data['get_default_role'] = $this->group_m->get_default_role($id);
			$data['output_data'] = $output_data;
			$data['main_content'] = "group/post";
			$data['page_title'] = "Edit Role";
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function delete($id = NULL) {
		$output_data = array();
		// $output_data["cnt_settings"] = array(
		// 	"cnt" => $this->group_m->cnt,
		// 	"child" => $this->group_m->child,
		// );
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_4";
		$child = $cnt_child[$cnt_key];
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged("privilege_key", $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_group_exits($id)) {
						$message = $this->group_m->cnt["short_title"] . " has been not found";
					}
					if ($this->group_m->delete($id)) {
						$message = $this->group_m->cnt["short_title"] . " has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->group_m->cnt["short_title"] . " is used by active employee.";
					}
				} else {
					$message = $this->group_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged("_privilege_management_", $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_group_exits($id)) {
						$message = $this->group_m->cnt["short_title"] . " has been not found";
						$this->auth->set_error_message($message);
					}
					$this->group_m->delete($id);
					// print_r($abc);
					// exit;
				} else {
					$message = $this->group_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->group_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function get_privilege_list() {

		if ($this->input->is_ajax_request()) {
			$privilege_data = array();
			if (isset($_POST['id']) && !empty($_POST['id'])) {
				$privilege_data = $this->auth_m->get_group_privilege($_POST['id']);
			}
			$data['privilege_data'] = $privilege_data;
			echo $data = $this->load->view('group/privilege_list', $data, true);
			die(); //return;
		} else {
			redirect(base_url_cnt());
		}
	}

	public function get_user_by_role(){
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged("privilege_key", $this->load->get_var("can_view"))) {
				$group_id = $_POST['group_id'];
				if (isset($group_id) && !is_null($group_id)) {
					$user_data = $this->group_m->get_user_by_role($group_id);
					if (!empty($user_data)) {
						$message = "User List";
						$response = $user_data;
						$is_success = TRUE;
					} else {
						$message = " No any emplyee assign for this role";
					}
				} else {
					//$message = $this->group_m->cnt["short_title"] . " has been not found";
					$message = "User Role has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}
	}

	public function removeRole($id = NULL,$role = NULL){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged("privilege_key", $this->load->get_var("can_delete"))) {
				if (isset($id) && !empty($id) && !empty($role)) {
					$result=$this->group_m->removeRole_count($id);
					if($result > 1){
						if($this->group_m->romoveRole_delete($id,$role)){
							$is_success=TRUE;
							$message = "Employee remove successfully from role";
						}else{
							$message = "Error while removing employee";
						}	
					}else{
						$message = "Not allow to remove employee from this role because this user have only one role";
					}
				} else {
					$message = $this->group_m->cnt["short_title"] . " has been not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;		
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function get_default_role(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$response = $this->group_m->get_default_role();
				if($response){
					$is_success = TRUE;
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}

	public function update_default_role(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$response = $this->group_m->update_default_role();
				if($response){
					$is_success = TRUE;
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}
    
	// save data method for parent and chield edit
	public function savedata() {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$id = $_POST["Id"];
			$data = array(
				'view_info' => $_POST["view_info"],
				'insert_info' => $_POST['insert_info'],
				'update_info' => $_POST['update_info'],
				"delete_info" => $_POST['delete_info'],
			);
			if (isset($id) && !is_null($id)) {
				$response = $this->group_m->put_attribute_privilege($id,$data);
				if($response){
					$is_success = TRUE;
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}
	public function getdata(){

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$id = $_POST["Id"];
			
			$this->db->select('view_info');
			$this->db->select('delete_info');
			$this->db->select('update_info');
			$this->db->select('insert_info');
			$this->db->select('upriv_title');
			$this->db->from('user_privileges');
			$this->db->where('upriv_id', $id);
			$sql_query_set = $this->db->get();
			$response=$sql_query_set->result();
			
			if($response){
				$is_success = TRUE;
			}
			echo json_encode(array("response" => $response,"is_success"=>true));
			return; 
		}
		else
		{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**New function created for setting the user privilages */
	public function set_privilege_data(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$response = $this->group_m->put_privilage_data();
				if($response){
					$is_success = TRUE;
					$message = $this->config->item("success_msg");
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			exit;
		}else{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}
	public function get_privilege_data(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_7_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$response = $this->group_m->get_privilage_data();
				if($response){
					$is_success = TRUE;
					$message = $this->config->item("success_msg");
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			exit;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
	}
	
}
