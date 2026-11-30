<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Practical_task extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("practical_task_m");
		if (!($this->auth->is_privileged($this->practical_task_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->practical_task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_6_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->practical_task_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["get_list"] = $this->practical_task_m->get_list();

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "practical_task/index";
		$data['page_title'] = ucwords($this->practical_task_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$output_data = array();

		$cnt = $this->practical_task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_6_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->practical_task_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
		
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'pract_name', 'label' => $this->practical_task_m->cnt["short_title"] . ' Title', 'rules' => 'trim|required'),
						array('field' => 'pract_desc', 'label' => $this->practical_task_m->cnt["short_title"] . ' Description', 'rules' => 'trim|required'),
						array('field' => 'pract_duration', 'label' => $this->practical_task_m->cnt["short_title"] . 'Code', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->practical_task_m->post()) {
							$this->auth->set_status_message(ucfirst($this->practical_task_m->cnt["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->practical_task_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}
			
			$get_designation_list = $this->practical_task_m->get_designation_list();
			
			$this->load->vars("active_menu_key", $cnt_key);
			$data['get_designation_list'] = $get_designation_list;
			$data['output_data'] = $output_data;
			$data['main_content'] = "practical_task/post_put";
			$data['page_title'] = "Add " . ucwords($this->practical_task_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->practical_task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_6_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->practical_task_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->practical_task_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $this->practical_task_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->practical_task_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->practical_task_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->practical_task_m->cnt["url"]);
			}
		
			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'pract_name', 'label' => $this->practical_task_m->cnt["short_title"] . 'Title', 'rules' => 'trim|required'),
						array('field' => 'pract_desc', 'label' => $this->practical_task_m->cnt["short_title"] . 'Description', 'rules' => 'trim|required'),
						array('field' => 'pract_duration', 'label' => $this->practical_task_m->cnt["short_title"] . 'Code', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->practical_task_m->put($id)) {
							$this->auth->set_status_message($this->practical_task_m->cnt["short_title"] . " has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->practical_task_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->practical_task_m->get_list($id);
			$get_designation_list = $this->practical_task_m->get_designation_list();
			
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request " . $this->practical_task_m->cnt["privilege_key"] . " information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->practical_task_m->cnt["url"]);
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['get_designation_list'] = $get_designation_list;
			$data['output_data'] = $output_data;
			$data['main_content'] = "practical_task/post_put";
			$data['page_title'] = "Update " . ucwords($this->practical_task_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


	public function delete($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->practical_task_m->cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->practical_task_m->is_exits($id)) {
					//$emp = get_user_based_on_department_or_designation(null, $id);
						if ($this->practical_task_m->delete($id)) {
							$message = ucfirst($this->practical_task_m->cnt['short_title'] . " has been removed");
							$is_success = true;
						} else {
							$message = ucfirst("something went wrong in remove");
						}
					
				} else {
					$message = ucfirst($this->practical_task_m->cnt['short_title'] . " has been not found");
				}

			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}



}

?>