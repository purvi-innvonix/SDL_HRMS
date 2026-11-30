<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Deduction_credit extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("salary/Deduction_credit_m");
		if (!($this->auth->is_privileged($this->Deduction_credit_m->cnt["privilege_key"], $this->Deduction_credit_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->Deduction_credit_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->Deduction_credit_m->index();
			//$output_data["view_data"] = $this->Deduction_credit_m->getDeductedAmountByUser();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/deduction_credit/deduction_credit";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function getDeductedAmountByUser($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($id) && !is_null($id)) {
				$modal_data = $this->Deduction_credit_m->getDeductedAmountByUser($id);
				if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
					$return_data = $modal_data;
					$message = "New deduction amount found";
					$is_success = TRUE;
				} else {
					$message = "Deduction amount not found";
					$is_success = FALSE;
				}
			} else {
				$message = "Something went to wrong";
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function post() {
		//echo '<pre>';
		//print_r($_POST);exit;
		$cnt = $this->Deduction_credit_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_5_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($_POST) & !empty($_POST)) {

				$validation_rules = array(
					array('field' => 'ded_emp', 'label' => 'user account', 'rules' => 'trim|required|numeric'),
					array('field' => 'ded_month[]', 'label' => 'deduction month', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->Deduction_credit_m->post()) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->Deduction_credit_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("No any deduction amount found.");
					$is_register_error = true;
				}
			}
		}

		$output_data["view_data"] = $this->Deduction_credit_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/deduction_credit/deduction_credit";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	// public function put($id = NULL) {
	// 	$cnt = $this->performance_allowance_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_16_3_3";
	// 	$child = $cnt_child[$cnt_key];
	// 	$message = NULL;
	// 	$is_success = FALSE;

	// 	if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 		$is_admin = $this->auth->is_admin();
	// 		$this->load->library('form_validation');
	// 		if (!$this->performance_allowance_m->is_exits($id)) {
	// 			$this->auth->set_error_message("Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found");
	// 			$this->session->set_flashdata($this->auth->get_messages_array());
	// 			redirect($this->performance_allowance_m->cnt["url"]);
	// 		}

	// 		if (isset($_POST) & !empty($_POST)) {

	// 			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	// 			$validation_rules = array(
	// 				array('field' => 'spal_uacc_id', 'label' => 'user account', 'rules' => 'trim|required'),
	// 				array('field' => 'spal_applicable_date', 'label' => 'apply date', 'rules' => 'trim|required|callback_date_month_year_check'),
	// 				array('field' => 'spal_old_salary', 'label' => 'current ctc', 'rules' => 'trim|required|numeric'),
	// 				array('field' => 'spal_increment_amount', 'label' => 'allowance amount', 'rules' => 'trim|numeric|greater_than[0]'),
	// 			);
	// 			$this->form_validation->set_rules($validation_rules);
	// 			if ($this->form_validation->run() === true) {
	// 				if ($this->performance_allowance_m->put($id)) {
	// 					$this->session->set_flashdata($this->auth->get_messages_array());
	// 					redirect($this->performance_allowance_m->cnt["url"]);
	// 				}
	// 			} else {
	// 				$this->auth->set_error_message("Please Correct the form error");
	// 				$is_register_error = true;
	// 			}
	// 		}
	// 	} else {
	// 		$this->auth->set_error_message($this->config->item("access_right_msg"));
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}

	// 	$tds_data = $this->performance_allowance_m->index($id);
	// 	$output_data["update_data"] = $tds_data[0];

	// 	$output_data["cnt_settings"] = array(
	// 		"cnt" => $cnt,
	// 		"cnt_child" => $cnt_child,
	// 		"cnt_key" => $cnt_key,
	// 		"child" => $child,
	// 	);
	// 	$this->load->vars(array(
	// 		"active_menu_key" => $cnt_key,
	// 		"is_active_menu_update" => TRUE,
	// 	));

	// 	$data['output_data'] = $output_data;
	// 	$data['main_content'] = "salary_management/performance_allowance/post_put";
	// 	$data['page_title'] = $child["full_title"] . " - " . $this->performance_allowance_m->cnt["full_title"];
	// 	$this->load->view('templates/template', $data);
	// }

	// public function delete($id = NULL) {
	// 	$cnt = $this->performance_allowance_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_16_3_4";
	// 	$child = $cnt_child[$cnt_key];
	// 	$message = NULL;
	// 	$is_success = FALSE;

	// 	$message = NULL;
	// 	$is_success = FALSE;
	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
	// 			if ($this->performance_allowance_m->is_exits($id)) {
	// 				if ($this->performance_allowance_m->delete($id)) {
	// 					$message = ucfirst($this->performance_allowance_m->cnt["short_title"]) . " has been removed";
	// 					$is_success = TRUE;
	// 				} else {
	// 					$message = "Error into removeing" . $this->performance_allowance_m->cnt["short_title"];
	// 				}
	// 			} else {
	// 				$message = "Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found";
	// 			}
	// 		} else {
	// 			$message = $this->config->item("access_right_msg");
	// 		}
	// 		$this->auth->clear_messages();
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	// 		return;
	// 	} else {
	// 		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

	// 			if ($this->performance_allowance_m->is_exits($id)) {
	// 				if ($this->performance_allowance_m->delete($id)) {
	// 					$message = ucfirst($this->performance_allowance_m->cnt["short_title"]) . " has been removed";
	// 					$is_success = TRUE;
	// 					$this->auth->set_status_message($message);
	// 				} else {
	// 					$message = "Error into removeing" . $this->performance_allowance_m->cnt["short_title"];
	// 					$this->auth->set_error_message($message);
	// 				}
	// 			} else {
	// 				$message = "Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found";
	// 				$this->auth->set_error_message($message);
	// 			}

	// 			$this->session->set_flashdata($this->auth->get_messages_array());
	// 			redirect($this->performance_allowance_m->cnt["url"]);
	// 		} else {
	// 			$this->auth->set_error_message($this->config->item("access_right_msg"));
	// 			$this->session->set_flashdata($this->auth->get_messages_array());
	// 			redirect(base_url());
	// 		}
	// 	}
	// }

	// public function get_user_salary($id = NULL) {
	// 	$message = NULL;
	// 	$is_success = FALSE;
	// 	$return_data = array();
	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if (isset($id) && !is_null($id)) {
	// 			$modal_data = $this->performance_allowance_m->get_user_salary($id);
	// 			if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
	// 				$return_data = $modal_data;
	// 				$is_success = TRUE;
	// 			} else {
	// 				$message = "Assets attribute not found";
	// 			}
	// 		} else {
	// 			$message = "Something went to wrong";
	// 		}

	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
	// 		return;
	// 	} else {
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }

}
