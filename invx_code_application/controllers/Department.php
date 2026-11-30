<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Department extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("department_m");

		if (!($this->auth->is_privileged($this->department_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->department_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$department_list = $this->department_m->get_all_department();

		$output_data["department_list"] = $department_list;

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "department/index";
		$data['page_title'] = ucwords($this->department_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function departmentNameExists($dept_name = NULL, $id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where_not_in('dept_id', $id);
		}
		$this->db->where('dept_name', $dept_name);
		$this->db->from('user_dept t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('departmentNameExists', 'This department name already exists.');
			return False;
		} else {
			return true;
		}
	}

	public function post() {
		if ($this->auth->is_privileged($this->department_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			// $output_data = array();
			// $output_data["cnt_settings"] = array(
			// 	"cnt" => $this->department_m->cnt,
			// 	"child" => $this->department_m->child,
			// );
			$cnt = $this->department_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_11_2_2";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["post_department"])) {
					$validation_rules = array(
						array('field' => 'dept_name', 'label' => 'Department Name', 'rules' => 'trim|required|callback_departmentNameExists'),
						array('field' => 'dept_time', 'label' => 'Department time', 'rules' => 'trim|required'),
						array('field' => 'dept_desc', 'label' => 'Department Description', 'rules' => 'trim|required'));
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->department_m->post()) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->department_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->department_m->cnt["url"]);
				}
			}
			$this->load->vars("active_menu_key", "cnt_11_2_2");
			$data['output_data'] = $output_data;
			$data['main_content'] = "department/post";
			$data['page_title'] = $child["full_title"] . " - " . $this->department_m->cnt["full_title"];
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		if ($this->auth->is_privileged($this->department_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			// $output_data = array();
			// $output_data["cnt_settings"] = array(
			// 	"cnt" => $this->department_m->cnt,
			// 	"child" => $this->department_m->child,
			// );
			$cnt = $this->department_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_11_2_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->department_m->is_department_exits($id)) {
					$this->auth->set_error_message("Request department has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->department_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request department has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->department_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["put_department"])) {
					$validation_rules = array(
						array('field' => 'dept_name', 'label' => 'Department Name', 'rules' => 'trim|required|callback_departmentNameExists[' . $id . ']'),
						array('field' => 'dept_time', 'label' => 'Department time', 'rules' => 'trim|required'),
						array('field' => 'dept_desc', 'label' => 'Department Description', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->department_m->put_department($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->department_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->department_m->cnt["url"]);
				}
			}
			$department_list = $this->department_m->get_department_profile($id);

			$output_data["update_data"] = $department_list;
			$this->load->vars("active_menu_key", "cnt_11_2_3");
			$data['output_data'] = $output_data;
			$data['main_content'] = "department/post";
			$data['page_title'] = "Update" . ucwords($this->department_m->cnt["full_title"]);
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
			if ($this->auth->is_privileged($this->department_m->cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->department_m->is_department_exits($id)) {
						$message = "Department has been not found";
					}
					$emp = get_user_based_on_department_or_designation($id);
					if (empty($emp)) {
						if ($this->department_m->delete_department($id)) {
							$message = "Department has been removed";
							$is_success = TRUE;
						} else {
							$message = "Error into removing department";
						}
					} else {
						$message = ucfirst("You can't delete this department, because employee exists in this department.");
					}
				} else {
					$message = "Department has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->department_m->is_department_exits($id)) {
						$message = "Department has been not found";
						$this->auth->set_error_message($message);
					}
					$this->department_m->delete_department($id);
				} else {
					$message = "Department has been not found";
					$this->auth->set_error_message($message);
				}
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->department_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
