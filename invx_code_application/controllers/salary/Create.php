<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Create extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		$this->load->model("salary/create_m");
		if (!($this->auth->is_privileged($this->create_m->cnt["privilege_key"], $this->create_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function generate_pdf() {
		if (isset($_POST) && !empty($_POST)) {
			$generated_salary_pdf_for_all_emp = $this->create_m->generated_salary_pdf_for_all_emp();
			if ($generated_salary_pdf_for_all_emp) {
				$this->updateAppraisalIntoEmpSalary();
				echo 'generated';
			}
		}
	}

	//After salary generating update user salary in employee module
	public function updateAppraisalIntoEmpSalary(){
		if(isset($_POST)){
			$req_view_month = $_POST['req_view_month'];
			$req_view_year = $_POST['req_view_year'];
			$salaryMonthYear = $req_view_month." ".$req_view_year;
			$salaryMonth = date('Y-m', strtotime($salaryMonthYear));
			$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_applicable_date` LIKE '".$salaryMonth."%' ESCAPE '!' AND `t1`.`spap_is_active` = 1 AND `t1`.`spap_id` NOT IN (SELECT MIN(`t3`.`spap_id`) FROM `salary_performance_appraisal` t3 where `t1`.spap_uacc_id = `t3`.spap_uacc_id) AND `t2`.`uacc_active` = 1");
			if ($sql_query->num_rows() > 0) {
				$getAppraisalData = $sql_query->result_array();
				if(!empty($getAppraisalData)){
					foreach ($getAppraisalData as $key => $app_data) {
						$spap_id = $app_data['spap_id'];
						$spap_uacc_id = $app_data['spap_uacc_id'];
						$spap_new_salary = $app_data['spap_new_salary'];
						$spap_applicable_date = $app_data['spap_applicable_date'];
						$user_appr_data = array(
							'uacc_ext_salary' => $spap_new_salary,
							'updated_date' => date("Y-m-d H:i:s"),
						);
						$this->db->where('uacc_id', $spap_uacc_id);
						$this->db->update('user_accounts_extrainfo', $user_appr_data);
					}
					return true;
				}
			}
		}else{
			$this->auth->set_error_message("Salary month and year not found");
		}
	}

	public function send_email_salary() {

		$email_data = array();

		$data = get_organization_detail();

		$account_dept_email = $data->account_email;

		$email_data["to"] = array($account_dept_email);
		$email_data["subject"] = 'Testing Mail Of Salary Module';
		$email_data["message"] = 'You got mail for testing salary module - This message will sent to prefrences account email';
		if (!send_email_dynamic($email_data)) {
			echo 'fail';
		}
		echo 'sent';
	}

	public function index() {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$req_month = $req_year = $status = $salary_status = "";
		$step1 = 'on';
		$step2 = $step3 = 'off';
		$datestring = 'first day of last month';
		$dt = date_create($datestring);
		$req_month = $dt->format('F');
		$req_year = $dt->format('Y');

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			$_GET['month'] = (isset($_GET['month'])) ? $_GET['month'] : $req_month;
			$_GET['year'] = (isset($_GET['year'])) ? $_GET['year'] : $req_year;
			$req_month = (isset($_GET['month'])) ? $_GET['month'] : '';
			$req_year = (isset($_GET['year'])) ? $_GET['year'] : '';
			$status = (isset($_GET['status'])) ? $_GET['status'] : '';
			$salary_status = (isset($_GET['salary_status'])) ? $_GET['salary_status'] : '';

			if ($salary_status == 'finalized') {
				//$this->auth->set_error_message('This month of salary is already credited');
				$this->session->set_flashdata($this->auth->get_messages_array());
				$step1 = $step2 = $step3 = 'on';
			}

			$this->load->helper('salary_listing');
			$get_generated_salary_list = $this->create_m->get_generated_salary_list();
			$total_net_amount = 0;
			if ($get_generated_salary_list["is_success"]) {
				$output_data["totals"] = $get_generated_salary_list["return_data"]["totals"];
				$total_net_amount = $output_data["totals"]["unheld_net_amount"];
				$output_data["generate_start_date"] = $get_generated_salary_list["return_data"]["generate_start_date"];
				$output_data["prev_holded_salary"] = getHoldedSalaryUsingParameter($user_account, $req_view_month, $req_view_year, "1");
				$is_success = $get_generated_salary_list["is_success"];
			} else {
				$this->auth->set_error_message($get_generated_salary_list["message"]);
			}
			// echo "<pre>";
			// print_r($output_data["prev_holded_salary"]);
			// exit;

			if (isset($_GET['generate'])) {
				if ($_GET['generate'] == '1') {
					$generated_salary_pdf_for_all_emp = $this->create_m->generated_salary_pdf_for_all_emp();
				}
			}

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;
		$output_data["req_month"] = $req_month;
		$output_data["req_year"] = $req_year;
		$output_data["status"] = $status;
		$output_data["step1"] = $step1;
		$output_data["step2"] = $step2;
		$output_data["step3"] = $step3;
		$output_data["total_net_amount"] = $total_net_amount;
		// echo '<pre>';
		// print_r($output_data["prev_holded_salary"]);
		// exit;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/create/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->create_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function footer_refresh() {
		$totals = $this->create_m->get_salary_listing_totals($this->input->get("month"), $this->input->get("year"));
		$total_net_amount = $totals ? (float) $totals["unheld_net_amount"] : 0;
		$salary__user_release_list = getHoldedSalaryUsingParameter(NULL, NULL, NULL, "2", $_POST['month'], $_POST['year']);
		if (isset($salary__user_release_list) && !empty($salary__user_release_list)) {
			foreach ($salary__user_release_list as $key => $value) {
				$total_net_amount += $value["salm_net_amount"];
			}
		}
		echo number_format((float) $total_net_amount, 2, '.', '');
	}

	/**
	 * Server-side DataTables JSON source for the Salary Creation listing.
	 */
	public function ajax_list() {
		$cnt = $this->create_m->cnt;
		$child = $cnt["childs"]["cnt_16_1_1"];
		if (!$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			return $this->output->set_status_header(403)->set_content_type('application/json')->set_output(json_encode(array("error" => $this->config->item("access_right_msg"))));
		}
		$this->load->helper('salary_listing');

		$month = (string) $this->input->post('month');
		$year = (string) $this->input->post('year');
		$search = $this->input->post('search');
		$search = isset($search['value']) ? trim($search['value']) : '';
		$order = $this->input->post('order');
		$order_column = isset($order[0]['column']) ? (int) $order[0]['column'] : 0;
		$order_dir = (isset($order[0]['dir']) && $order[0]['dir'] === 'desc') ? 'desc' : 'asc';
		$start = max(0, (int) $this->input->post('start'));
		$length = $this->input->post('length') === NULL ? 20 : (int) $this->input->post('length');

		$total = $this->create_m->count_salary_listing($month, $year, $search);
		$links = array(
			'profile' => base_url() . "user/newput/",
			'put' => $cnt["url"] . "put/",
			'back' => "?" . http_build_query(array('month' => $month, 'year' => $year, 'status' => 'created')),
			'privilege_key' => $cnt["privilege_key"],
		);
		$data = array();
		foreach ($this->create_m->get_salary_listing_page($month, $year, $search, $order_column, $order_dir, $start, $length) as $value) {
			$data[] = salary_listing_row($value, $links);
		}

		return $this->output->set_content_type('application/json')->set_output(json_encode(array(
			"draw" => (int) $this->input->post("draw"),
			"recordsTotal" => $total,
			"recordsFiltered" => $total,
			"data" => $data,
		)));
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->create_m->is_exits($id)) {
					$this->auth->set_error_message("Request salary information has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->create_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST) && !empty($_POST)) {

					// echo "<pre>";
					// print_r($_POST);exit;

					$validation_rules = array(
						array('field' => 'salm_month_year_title', 'label' => 'Salary Slip For', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_code', 'label' => 'Employee Code', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_name', 'label' => 'Employee Name', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_department', 'label' => 'Department', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_designation', 'label' => 'Designation', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_status', 'label' => 'Designation', 'rules' => 'trim|required'),
						array('field' => 'salm_employee_bank', 'label' => 'Name of the Bank', 'rules' => 'trim'),
						array('field' => 'salm_employee_bank_account_no', 'label' => 'Bank Account No', 'rules' => 'trim'),
						array('field' => 'salm_employee_bank_isfc_code', 'label' => 'IFSC Code', 'rules' => 'trim'),
						array('field' => 'salm_employee_pan_no', 'label' => 'EIN No', 'rules' => 'trim|required|callback_checkPAN'),
						array('field' => 'salm_employee_date_of_joining', 'label' => 'Date of Joining', 'rules' => 'trim'),
						array('field' => 'salm_el_opening_bal', 'label' => 'Opening Bal', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_adjusted', 'label' => 'Adjusted', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_encash', 'label' => 'EL Encash', 'rules' => 'trim|numeric'),
						array('field' => 'salm_el_balance_c_f', 'label' => 'Balance C/F', 'rules' => 'trim|numeric'),
						array('field' => 'salm_sick_balance', 'label' => 'Sick balance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_sick_availed', 'label' => 'Availed', 'rules' => 'trim|numeric'),
						array('field' => 'salm_sick_availed_month', 'label' => 'Sick Availed in a month', 'rules' => 'trim|numeric'),
						array('field' => 'salm_birth_balance', 'label' => 'Birth balance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_birth_availed', 'label' => 'Availed', 'rules' => 'trim|numeric'),
						array('field' => 'salm_birth_availed_month', 'label' => 'Birth Availed in a month', 'rules' => 'trim|numeric'),
						array('field' => 'salm_anni_balance', 'label' => 'Anni balance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_anni_availed', 'label' => 'Availed', 'rules' => 'trim|numeric'),
						array('field' => 'salm_anni_availed_month', 'label' => 'Anni Availed in a month', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_working_days', 'label' => 'Working Days', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_present_days', 'label' => 'Present Days', 'rules' => 'trim|numeric'),
						array('field' => 'salm_atte_leave_without_pay', 'label' => 'Leave Without Pay', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_basic', 'label' => 'Basic Salary', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_conveyance', 'label' => 'Conveyance Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_hra', 'label' => 'HRA', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_lta', 'label' => 'LTA', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_medical', 'label' => 'Medical Reimbursement', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_special', 'label' => 'Special Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_perform_allow', 'label' => 'Performance Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_perform_bonus', 'label' => 'Performance Bonus', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_deduction_credit', 'label' => 'Performance Allowance', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_other', 'label' => 'Other', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ear_el_encash_amount', 'label' => 'EL Encash Amount', 'rules' => 'trim|numeric'),
						array('field' => 'salm_total_earning', 'label' => 'Total Earnings', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_provident_fund', 'label' => 'Provident Fund (EPF)', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_leave_ded', 'label' => 'Leave Deduction', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_professional_tax', 'label' => 'Professional Tax', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_deduction_policy_amount', 'label' => 'Deduction policy', 'rules' => 'trim|numeric'),
						array('field' => 'salm_ded_deduction_rate', 'label' => 'Deduction rate', 'rules' => 'trim'),
						array('field' => 'salm_ded_total_ded', 'label' => 'Total Deduction', 'rules' => 'trim|numeric'),
						array('field' => 'salm_net_amount', 'label' => 'Net Amount', 'rules' => 'trim|numeric'),
						array('field' => 'salm_total_credited_amount', 'label' => 'Total credited amount', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->create_m->put($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							$get_generated_salary_short_detail = $this->create_m->get_generated_salary_short_detail($id);
							if (isset($get_generated_salary_short_detail) && !empty($get_generated_salary_short_detail)) {
								$temp = DateTime::createFromFormat('d/n/Y', "1/" . $get_generated_salary_short_detail["salm_month_id"] . "/" . $get_generated_salary_short_detail["salm_year_id"]);
								if ($temp) {
									redirect($cnt["url"] . "?" . http_build_query(array("month" => $temp->format("F"), "year" => $temp->format("Y"), "status" => "info_updated")));
								}
							}
							redirect($cnt["url"]);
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

		$get_generated_salary_detail = $this->create_m->get_generated_salary_detail($id);
		$output_data["get_generated_salary_detail"] = $get_generated_salary_detail;
		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/create/put";
		$data['page_title'] = ucwords("Update " . $get_generated_salary_detail["salm_employee_name"] . " salary slip " . "-" . $this->create_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function checkPAN($str) {
		if ($str != '') {
			if (!preg_match('/^([a-zA-Z]{5})(\d{4})([a-zA-Z]{1})$/', $str)) {
				$this->form_validation->set_message('checkPAN', 'The {field} field is invalid');
				return false;
			}
		}
		return TRUE;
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

	public function create_salary() {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$month = $year = $status = '';

		ini_set('max_execution_time', 0);
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["generate_salary"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'year', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {

						$month = $this->input->post("req_month");
						$year = $this->input->post("req_year");

						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {

							$finalized_salary = $this->create_m->finalized_salary();
							if ($finalized_salary == TRUE) {
								redirect(base_url() . "salary/create?month=" . $month . "&year=" . $year . "&salary_status=finalized");
							}
							//$is_exists = $this->create_m->check_existing_salary($this->input->post("req_month"), $this->input->post("req_year"));
							// if ($is_exists) {
							// 	$this->auth->set_status_message("You have already generated salary for " . $this->input->post("req_month") . "-" . $this->input->post("req_year"));
							// 	$this->session->set_flashdata($this->auth->get_messages_array());
							// 	$status = "already_created";
							// 	redirect(base_url() . "salary/create?month=" . $month . "&year=" . $year . "&status=" . $status);
							// }

							// $abc = $this->create_m->generate_salary();
							// echo '<pre>';
							// print_r($abc);exit;

							if ($this->create_m->generate_salary()) {
								$this->session->set_flashdata($this->auth->get_messages_array());
								$status = "created";
								redirect(base_url() . "salary/create?month=" . $month . "&year=" . $year . "&status=" . $status);
							} else {
								$this->session->set_flashdata($this->auth->get_messages_array());
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				} else if (isset($_POST["download_pdf"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {
							if (!$this->create_m->get_pending_leavs_bymonth($this->input->post("req_month"), $this->input->post("req_year"))) {
								if ($this->create_m->get_generated_salary_download_exel()) {
									$this->load->helper('download');
									$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"));
									$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
									$generate_m = $generate_start_date->format("m");
									$generate_y = $generate_start_date->format("Y");
									$netbalance_pdf_path = $this->config->item("netbalance_pdf_path");
									$file = realpath($this->config->item("netbalance_pdf_path")) . "/" . $generate_y . "/" . $generate_m . ".pdf";
									$fileName = $this->input->post("req_month") . "-" . $generate_y . ".pdf";
									if (file_exists($file)) {
										$data = file_get_contents($file);
										force_download($fileName, $data);
									}
									$this->session->set_flashdata($this->auth->get_messages_array());
								}
							} else {
								$this->session->set_flashdata("Update pending leaves before download and create salary");
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}else if (isset($_POST["download_csv_net_bal"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {
							if (!$this->create_m->get_pending_leavs_bymonth($this->input->post("req_month"), $this->input->post("req_year"))) {
								if ($this->create_m->get_generated_salary_download_csv()) {
									$this->load->helper('download');
									$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"));
									$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
									$generate_m = $generate_start_date->format("m");
									$generate_y = $generate_start_date->format("Y");
									$netbalance_pdf_path = $this->config->item("netbalance_pdf_path");
									$file = realpath($this->config->item("netbalance_pdf_path")) . "/" . $generate_y . "/" . $generate_m . ".pdf";
									$fileName = $this->input->post("req_month") . "-" . $generate_y . ".pdf";
									if (file_exists($file)) {
										$data = file_get_contents($file);
										force_download($fileName, $data);
									}
									$this->session->set_flashdata($this->auth->get_messages_array());
								}
							} else {
								$this->session->set_flashdata("Update pending leaves before download and create salary");
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}else if (isset($_POST["download_csv_net_bal_icici"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {
							if (!$this->create_m->get_pending_leavs_bymonth($this->input->post("req_month"), $this->input->post("req_year"))) {
								if ($this->create_m->get_generated_salary_download_csv_icici()) {
									$this->load->helper('download');
									$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"));
									$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
									$generate_m = $generate_start_date->format("m");
									$generate_y = $generate_start_date->format("Y");
									$netbalance_pdf_path = $this->config->item("netbalance_pdf_path");
									$file = realpath($this->config->item("netbalance_pdf_path")) . "/" . $generate_y . "/" . $generate_m . ".pdf";
									$fileName = $this->input->post("req_month") . "-" . $generate_y . ".pdf";
									if (file_exists($file)) {
										$data = file_get_contents($file);
										force_download($fileName, $data);
									}
									$this->session->set_flashdata($this->auth->get_messages_array());
								}
							} else {
								$this->session->set_flashdata("Update pending leaves before download and create salary");
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}else if (isset($_POST["download_pf"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {

							if ($this->create_m->get_generated_salary_download_pf_exel()) {
								$this->auth->set_status_message("PF sheet generated successfully");
								$this->session->set_flashdata($this->auth->get_messages_array());
							} else {
								$this->session->set_flashdata($this->auth->get_messages_array());
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}else if (isset($_POST["download_new_pf"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {

							if ($this->create_m->getNewPfSheetExcelDownload()) {
								$this->auth->set_status_message("PF sheet generated successfully");
								$this->session->set_flashdata($this->auth->get_messages_array());
							} else {
								$this->session->set_flashdata($this->auth->get_messages_array());
							}
						} else {
							$this->auth->set_error_message("Please select valid month and year");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}else if (isset($_POST["download_pt"])) {
					$validation_rules = array(
						array('field' => 'req_month', 'label' => 'month', 'rules' => 'trim|required'),
						array('field' => 'req_year', 'label' => 'Year', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (DateTime::createFromFormat('d/F/Y', "1/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"))) {
							if ($this->create_m->get_generated_salary_download_pt_exel()) {
								$this->auth->clear_messages();
								$this->auth->set_status_message("PT sheet generated successfully");
								$this->session->set_flashdata($this->auth->get_messages_array());
							} else {
								$this->session->set_flashdata($this->auth->get_messages_array());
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

		redirect(base_url() . "salary/create?month=" . $month . "&year=" . $year . "&status=" . $status);

		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/create/create_salary";
		$data['page_title'] = ucwords($child["full_title"]) . " - " . ucwords($this->create_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function send() {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

				if (isset($_POST['salary_id']) && !is_null($_POST['salary_id'])) {
					if (!$this->create_m->is_exits($_POST['salary_id'])) {
						$message = ucfirst("Request salary information has been not found");
					}
				} else {
					$message = ucfirst("Request has been not found");
				}

				if ($this->create_m->send_salary_pdf($_POST['salary_id'])) {
					$message = ucfirst("Email sent successfully");
					$is_success = TRUE;

				} else {
					$message = ucfirst("Error in sending email");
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

	public function hold() {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

				if (isset($_POST['id']) && !is_null($_POST['id'])) {
					if (!$this->create_m->is_exits($_POST['id'])) {
						$message = ucfirst("Request salary information has been not found");
					}
				} else {
					$message = ucfirst("Request has been not found");
				}

				if ($this->create_m->hold($_POST['id'])) {
					$message = ucfirst("Holded successfully");
					$is_success = TRUE;

				} else {
					$message = ucfirst("Error in holding salary");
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

	public function salary_credited_save() {

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$return = $this->create_m->salary_credited_save();
			if ($return == TRUE) {
				$is_success = TRUE;
			} else {
				$is_success = false;
			}
			echo json_encode(array("is_success" => $is_success));
			return;

		}

	}
	
	public function salary_breakdown(){

		if ($this->input->is_ajax_request()) {

			header('Content-Type: application/json');
			$month = $this->input->post('month');
			$year  = $this->input->post('year');
			
			$return = $this->create_m->get_bonus_incometax($month,$year);

			if (!empty($return)) {
				$response = [
					"is_success"       => true,
					"increment_total"  => $return['increment_total'],
					"tds_total"        => $return['tds_total']
				];
			} else {
				$response = [
					"is_success" => false,
					"increment_total" => 0,
					"tds_total" => 0
				];
			}

			echo json_encode($response);
			return;
		}
	}


	//Get Aws s3 bucket file salary slip
	function get_aws_file($sal_id = NULL){
		$$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_1_1";
		$child = $cnt_child[$cnt_key];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			if(isset($_SERVER['HTTP_REFERER'])){
				$getSalaryAwsData = $this->create_m->get_generated_salary_short_detail($sal_id);
				$salm_aws_folder = $getSalaryAwsData['salm_aws_folder'];
				$s3File = $getSalaryAwsData['salm_aws_sal_slip'];
				$s3FullPath = $salm_aws_folder.$s3File;
				$object = $this->s3_upload->get_file($s3FullPath);
				header('Content-Type: */*');
				echo $object->body;exit;
			}else{
				$this->auth->set_error_message("You can't access link directly");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

}
