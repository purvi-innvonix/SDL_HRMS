<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Salary extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("salary_m");
		if (!($this->auth->is_privileged($this->salary_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->salary_m->cnt,
			"child" => $this->salary_m->child,
		);
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($this->salary_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {

			/*
				              $this->load->library('form_validation');
				              $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				              $validation_rules = array(
				              array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
				              array('field' => 'req_year', 'label' => 'Leave Reason', 'rules' => 'trim|required|numeric'),
				              );
				              $this->form_validation->set_rules($validation_rules);
				              if ($this->form_validation->run() === true) {
				              }
				              else {
				              $this->auth->set_error_message("Please Correct the form error");
				              }
			*/
			if (isset($_GET) && !empty($_GET)) {
				if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->get("req_month") . "/" . $this->input->get("req_year"))) {
					$get_generated_salary_list = $this->salary_m->get_generated_salary_list();
					if ($get_generated_salary_list["is_success"]) {
						$output_data["get_generated_salary_list"] = $get_generated_salary_list["return_data"]["get_user_active_list"];
						$output_data["generate_start_date"] = $get_generated_salary_list["return_data"]["generate_start_date"];
						$is_success = $get_generated_salary_list["is_success"];
					} else {
						$this->auth->set_error_message($get_generated_salary_list["message"]);
					}
				} else {
					$this->auth->set_error_message("Please select valid month and year");
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/index";
		$data['page_title'] = ucwords($this->salary_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->salary_m->cnt,
			"child" => $this->salary_m->child,
		);
		$message = NULL;
		$is_success = true;

		if ($this->auth->is_privileged($this->salary_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {

			if (isset($id) && !is_null($id)) {
				if (!$this->salary_m->is_exits($id)) {
					$this->auth->set_error_message("Request salary information has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . $this->salary_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->leave_application_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->salary_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) && !empty($_POST)) {

					$validation_rules = array(
						array('field' => 'salm_month_year_title', 'label' => 'Salary Slip For', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_code', 'label' => 'Employee Code', 'rules' => 'trim|required|numeric'),
						array('field' => 'salm_employee_name', 'label' => 'Employee Name', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_department', 'label' => 'Department', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_designation', 'label' => 'Designation', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_status', 'label' => 'Designation', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_bank', 'label' => 'Name of the Bank', 'rules' => 'trim'),
						array('field' => 'salm_employee_bank_account_no', 'label' => 'Bank Account No', 'rules' => 'trim'),
						array('field' => 'salm_employee_bank_isfc_code', 'label' => 'IFSC Code', 'rules' => 'trim'),
						array('field' => 'salm_employee_date_of_joining', 'label' => 'Date of Joining', 'rules' => 'trim'),
						array('field' => 'salm_el_opening_bal', 'label' => 'Opening Bal', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_adjusted', 'label' => 'Adjusted', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_encash', 'label' => 'EL Encash', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_balance_c_f', 'label' => 'Balance C/F', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_working_days', 'label' => 'Working Days', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_present_days', 'label' => 'Present Days', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_leave_without_pay', 'label' => 'Leave Without Pay', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_basic', 'label' => 'Basic Salary', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_conveyance', 'label' => 'Conveyance Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_medical', 'label' => 'Medical Reibursement', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_special', 'label' => 'Special Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_variable', 'label' => 'Variable', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_perform_allow', 'label' => 'Performance Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_other', 'label' => 'Other', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_el_encash_amount', 'label' => 'EL Encash Amount', 'rules' => 'trim|numeric'),
						array('field' => 'salm_total_earning', 'label' => 'Total Earnings', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_leave_ded', 'label' => 'Leave Deduction', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_professional_tax', 'label' => 'Professional Tax', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_deduction_policy_amount', 'label' => 'Deduction policy', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_deduction_rate', 'label' => 'Deduction rate', 'rules' => 'trim'),
						array('field' => 'salm_ded_total_ded', 'label' => 'Total Deduction', 'rules' => 'trim|numeric'),
						array('field' => 'salm_net_amount', 'label' => 'Net Amount', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->salary_m->put($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							$get_generated_salary_short_detail = $this->salary_m->get_generated_salary_short_detail($id);
							if (isset($get_generated_salary_short_detail) && !empty($get_generated_salary_short_detail)) {
								$temp = DateTime::createFromFormat('d/n/Y', "1/" . $get_generated_salary_short_detail["salm_month_id"] . "/" . $get_generated_salary_short_detail["salm_year_id"]);
								if ($temp) {
									redirect(base_url() . $this->salary_m->cnt["url"] . "?" . http_build_query(array("req_month" => $temp->format("F"), "req_year" => $temp->format("Y"))));
								}
							}
							redirect(base_url() . $this->salary_m->cnt["url"] . "index/");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$get_generated_salary_detail = $this->salary_m->get_generated_salary_detail($id);

		$output_data["get_generated_salary_detail"] = $get_generated_salary_detail;
		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/put";
		$data['page_title'] = ucwords("Update " . $get_generated_salary_detail["salm_employee_name"] . " salary slip " . "-" . $this->salary_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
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

	public function generate_salary() {
		ini_set('max_execution_time', 0);
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->salary_m->cnt,
			"child" => $this->salary_m->child,
		);
		$child = $this->salary_m->child["cnt_7_1"];

		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["generate_salary"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Leave Reason', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {
							if ($this->salary_m->generate_salary()) {
								//$this->session->set_flashdata($this->auth->get_messages_array());
								//redirect(base_url() . $this->salary_m->cnt["url"]);
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/generate_salary";
		$data['page_title'] = ucwords($child["full_title"]) . " - " . ucwords($this->salary_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function send($id = NULL) {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->salary_m->cnt,
			"child" => $this->salary_m->child,
		);
		$message = NULL;
		$is_success = true;

		if ($this->auth->is_privileged($this->salary_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {

			if (isset($id) && !is_null($id)) {
				if (!$this->salary_m->is_exits($id)) {
					$this->auth->set_error_message("Request salary information has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . $this->salary_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->leave_application_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->salary_m->cnt["url"]);
			}

			if ($this->salary_m->send_salary_pdf($id)) {
				$this->auth->set_status_message("Email sent successfully");
				$this->session->set_flashdata($this->auth->get_messages_array());
				$get_generated_salary_short_detail = $this->salary_m->get_generated_salary_short_detail($id);
				if (isset($get_generated_salary_short_detail) && !empty($get_generated_salary_short_detail)) {
					$temp = DateTime::createFromFormat('d/m/Y', "1/" . $get_generated_salary_short_detail["salm_month_id"] . "/" . $get_generated_salary_short_detail["salm_year_id"]);
					if ($temp) {
						redirect(base_url() . $this->salary_m->cnt["url"] . "index/" . $temp->format("F") . "/" . $temp->format("Y"));
					}
				}
			} else {
				$this->auth->set_status_message("Error in sending email");
			}
			redirect(base_url() . $this->salary_m->cnt["url"] . "index/");
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}
