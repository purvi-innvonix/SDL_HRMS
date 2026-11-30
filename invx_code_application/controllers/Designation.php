<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Designation extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("designation_m");
		if (!($this->auth->is_privileged($this->designation_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->designation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_3_1";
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

		if ($this->auth->is_privileged($this->designation_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["get_list"] = $this->designation_m->get_list();
		/*echo '<pre>';
		print_r($output_data["get_list"]);exit;*/

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "designation_management/index";
		$data['page_title'] = ucwords($this->designation_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function designationNameExists($desg_name = NULL, $id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where_not_in('desg_id', $id);
		}
		$this->db->where('desg_name', $desg_name);
		$this->db->from('user_desg t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('designationNameExists', 'This designation name already exists.');
			return False;
		} else {
			return true;
		}
	}

	public function designationCodeExists($desg_code = NULL, $id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where_not_in('desg_id', $id);
		}
		$this->db->where('desg_code', $desg_code);
		$this->db->from('user_desg t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('designationCodeExists', 'This designation code already exists.');
			return False;
		} else {
			return true;
		}
	}

	public function post() {
		$output_data = array();

		$cnt = $this->designation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->designation_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				/* echo '<pre>';
					                  print_r($_POST);
				*/
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						//array('field' => 'dept_fk_id', 'label' => "Department", 'rules' => 'trim|required|numeric'),
						array('field' => 'desg_name', 'label' => $this->designation_m->cnt["short_title"] . ' Title', 'rules' => 'trim|required|callback_designationNameExists'),
						array('field' => 'desg_desc', 'label' => $this->designation_m->cnt["short_title"] . 'Description', 'rules' => 'trim'),
						array('field' => 'desg_code', 'label' => $this->designation_m->cnt["short_title"] . 'Code', 'rules' => 'trim|required|callback_designationCodeExists'),
						//array('field' => 'desg_fk_id', 'label' => 'Parent ' . $this->designation_m->cnt["short_title"], 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->designation_m->post()) {
							$this->auth->set_status_message(ucfirst($this->designation_m->cnt["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->designation_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['output_data'] = $output_data;
			$data['main_content'] = "designation_management/post_put";
			$data['page_title'] = "Add " . ucwords($this->designation_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->designation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->designation_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->designation_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $this->designation_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->designation_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->designation_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->designation_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						//array('field' => 'dept_fk_id', 'label' => "Department", 'rules' => 'trim|required|numeric'),
						array('field' => 'desg_name', 'label' => $this->designation_m->cnt["short_title"] . ' Title', 'rules' => 'trim|required|callback_designationNameExists[' . $id . ']'),
						array('field' => 'desg_desc', 'label' => $this->designation_m->cnt["short_title"] . 'Description', 'rules' => 'trim'),
						array('field' => 'desg_code', 'label' => $this->designation_m->cnt["short_title"] . 'Code', 'rules' => 'trim|required|callback_designationCodeExists[' . $id . ']'),
						//array('field' => 'desg_fk_id', 'label' => 'Parent ' . $this->designation_m->cnt["short_title"], 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->designation_m->put($id)) {
							$this->auth->set_status_message($this->designation_m->cnt["short_title"] . " has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->designation_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->designation_m->get_list($id);
			/*echo '<pre>';
			print_r($output_data["update_data"]);exit;*/

			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request " . $this->designation_m->cnt["privilege_key"] . " information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->designation_m->cnt["url"]);
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['output_data'] = $output_data;
			$data['main_content'] = "designation_management/post_put";
			$data['page_title'] = "Update " . ucwords($this->designation_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function delete($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->designation_m->cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->designation_m->is_exits($id)) {
					$emp = get_user_based_on_department_or_designation(null, $id);
					if (empty($emp)) {
						if ($this->designation_m->delete($id)) {
							$message = ucfirst($this->designation_m->cnt['short_title'] . " has been removed");
							$is_success = true;
						} else {
							$message = ucfirst("something went wrong in remove");
						}
					} else {
						$message = ucfirst("You can't delete this designation, because employee exists in this designation.");
					}
				} else {
					$message = ucfirst($this->designation_m->cnt['short_title'] . " has been not found");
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

	public function get_department_designation_list($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$output_data = array();
			$output_data["cnt_settings"] = array(
				"cnt" => $this->designation_m->cnt,
				"child" => $this->designation_m->child,
			);

			if (isset($id) && !is_null($id)) {
				$get_data = get_department_designation_list($id);
				if ($this->designation_m->delete($id)) {
					$message = "candidate information has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing candidate";
				}
			} else {
				$message = "User has been not found";
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}
