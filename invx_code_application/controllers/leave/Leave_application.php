<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Leave_application extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("leave/leave_application_m");
		$this->load->helper('project');
		$this->load->driver('cache');
		$this->load->library('S3');
		$this->load->library('s3_upload');
		if (!($this->auth->is_privileged($this->leave_application_m->cnt["privilege_key"], $this->leave_application_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$status_approved = '';
		$my_leave_status = '';
		$user_account = '';
		$leave_status = $leave_type = '';
		$from_date = date('01-m-Y');
		$to_date = date('t-m-Y');
		$tab = 1;
		$start_date = NULL;
		$end_date = NULL;
		$imidiate_report = 1;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			$where_in = array(
				array("key" => "t1.leav_uacc_id", "value" => $this->leave_application_m->current_user["uacc_id"]),
			);
			$user_id = $this->leave_application_m->current_user["uacc_id"];
			$output_data["get_list"] = $this->leave_application_m->get_leaves_list();
			$output_data["user_id"] = $user_id;

			if (isset($_GET['tab']) && !empty($_GET['tab'])) {
				$tab = $_GET['tab'];
			}
			if (isset($_GET) && !empty($_GET)) {
				if (isset($_GET['status']) && !empty($_GET['status'])) {
					$my_leave_status = ($_GET['status'] == 'All') ? '' : $_GET['status'];
				}
				if (isset($_GET['leave_status']) && !empty($_GET['leave_status'])) {
					$leave_status = ($_GET['leave_status'] == 'All') ? '' : $_GET['leave_status'];
				}
				if (isset($_GET['leave_type']) && !empty($_GET['leave_type'])) {
					$leave_type = ($_GET['leave_type'] == 'All') ? '' : $_GET['leave_type'];
				}
				if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
					//$user_account = $_GET['user_account'];
					$user_account = ($_GET['user_account'] == 'All') ? '' : $_GET['user_account'];
				}
				if (isset($_GET['imidiate_report']) && ($_GET['imidiate_report'] != NULL)) {
					//echo "yy";
					$imidiate_report = $_GET['imidiate_report'];
				} else {
					$imidiate_report = null;
				}
				if (isset($_GET['from_date'])) {
					$start_date = $_GET['from_date'];
				}
				if (isset($_GET['to_date'])) {
					$end_date = $_GET['to_date'];
				}
			}

			if (empty($start_date)) {
				$month_ini = new DateTime("first day of last month");
				$start_date = $month_ini->format('d-m-Y');
			}
			if (empty($end_date)) {
				$month_ini = new DateTime("last day of this month");
				$end_date = $month_ini->format('d-m-Y');
			}
			if (empty($leave_status) && !isset($_GET['leave_status'])) {
				$leave_status = '';
			}

			$return_data = $this->leave_application_m->get_leaves_list($start_date, $end_date);
			$output_data["get_list_filtered"] = $return_data['leave'];
			$output_data["get_user_list"] = $return_data['users'];

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		//echo "<pre>";
		// $return_data1 = $this->leave_application_m->get_leaves_list($start_date, $end_date);
		// if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
		// 	echo "dd";
		// }
		// var_dump($imidiate_report);
		// print_r($_GET);
		// exit;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data["my_leave_status"] = $my_leave_status;
		$output_data["user_account"] = $user_account;
		$output_data["leave_status"] = $leave_status;
		$output_data["leave_type"] = $leave_type;
		$output_data["from_date"] = $start_date;
		$output_data["to_date"] = $end_date;
		$output_data['imidiate_report'] = $imidiate_report;
		$output_data["tab"] = $tab;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_application/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_application_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function testdate($leav_start_date, $leav_uacc_id = NULL) {

		$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_start_date . " " . "00:00:00");

		$user_detail = get_user_profile($leav_uacc_id);
		$uacc_ext_join_date = $user_detail['uacc_ext_join_date'];
		$uacc_ext_join_date = DateTime::createFromFormat('d-m-Y', $uacc_ext_join_date);

		if ($leav_start_date >= $uacc_ext_join_date) {
			return True;
		} else {
			$this->form_validation->set_message('testdate', 'Leave start date should be greater than join date.');
			return False;
		}
	}

	public function greterThen($leav_start_date) {
		$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_start_date . " " . "00:00:00");
		$current_date = date('d-m-Y 00:00:00');
		$current_date = new DateTime($current_date);
		if ($leav_start_date >= $current_date) {
			return True;
		} else {
			$this->form_validation->set_message('greterThen', 'Leave start date should be greater than or equal to current date.');
			return False;
		}
	}

	public function validLeave($leav_start_date) {

		$leav_start_date = DateTime::createFromFormat('d-m-Y', $leav_start_date);

		$preference_setting = get_preference_setting();
		$leave_restrict_after_date = $preference_setting['leave_restrict_after_date'];

		$first_day_this_month = date('01-m-Y');
		$first_day_this_month = DateTime::createFromFormat('d-m-Y', $first_day_this_month);

		$prefrence_date = DateTime::createFromFormat('d-m-Y', $leave_restrict_after_date . '-' . date('m') . '-' . date('Y'));

		$today = DateTime::createFromFormat('d-m-Y', date("d-m-Y"));
		$prev_month = date_create('first day of last month');

		if ($leav_start_date < $first_day_this_month) {
			if ($today->format('d') > $prefrence_date->format('d')) {
				$this->form_validation->set_message('validLeave', 'You can not add leave application for previous month.');
				return False;
			} else {
				if ($leav_start_date->format('m') < $prev_month->format('m')) {
					$this->form_validation->set_message('validLeave', 'You can not add leave application for past month.');
					return False;
				} else {
					return true;
				}
			}
		} else {
			return true;
		}
	}

	public function pastLeave($leav_start_date) {
		$leav_start_date = DateTime::createFromFormat('d-m-Y', $leav_start_date);
		$preference_setting = get_preference_setting();
		$leave_apply_current_gap = $preference_setting['leave_apply_current_gap'];
		$new_date = date('d-m-Y', strtotime(date("d-m-Y") . ' + ' . $leave_apply_current_gap . ' days'));
		$new_date = DateTime::createFromFormat('d-m-Y', $new_date);
		if ($new_date > $leav_start_date) {
			$message = 'You can apply for leave before ' . $leave_apply_current_gap . ' days from your leave date';
			$this->form_validation->set_message('pastLeave', $message);
			return False;
		} else {
			return True;
		}
	}

	public function put_pastLeave($leav_start_date, $leav_created_date) {
		$leav_start_date = DateTime::createFromFormat('d-m-Y', $leav_start_date);
		$leav_created_date = DateTime::createFromFormat('Y-m-d', $leav_created_date);

		$date1 = date_create($leav_start_date->format('Y-m-d'));
		$date2 = date_create($leav_created_date->format('Y-m-d'));
		$diff = date_diff($date1, $date2, TRUE);
		$days = $diff->format("%a");

		$preference_setting = get_preference_setting();
		$leave_apply_current_gap = $preference_setting['leave_apply_current_gap'];

		if ($days < $leave_apply_current_gap) {
			$message = 'You can edit leave before ' . $leave_apply_current_gap . ' days from your leave date';
			$this->form_validation->set_message('put_pastLeave', $message);
			return False;
		} else {
			return True;
		}

	}

	public function check_current_date($leav_start_date_field) {
		// $leav_start_date_field will be the posted form value of 'leav_start_date'
		// Convert leave start date (assuming format is d-m-Y)
		$leav_start_date = DateTime::createFromFormat('d-m-Y', $leav_start_date_field);
	
		if (!$leav_start_date) {
			$this->form_validation->set_message('check_check_current_date', 'Invalid leave start date format.');
			return false;
		}
	
		// Get today's date
		$current_date = new DateTime();
	
		// Calculate difference
		$diff = date_diff($current_date, $leav_start_date, TRUE);
		$days = $diff->format("%a");
	
		// Get preference setting
		$preference_setting = get_preference_setting();
		$leave_apply_current_gap = $preference_setting['leave_apply_current_gap'];
	
		if ($days < $leave_apply_current_gap) {
			$message = 'You can edit leave only if it is at least ' . $leave_apply_current_gap . ' days away from today';
			$this->form_validation->set_message('check_check_current_date', $message);
			return false;
		}
	
		return true;
	}
	
	

	public function get_present_day_hours() {
		$message = NULL;
		$is_success = $is_full_allow = FALSE;
		$data = NULL;
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$child1 = $cnt_child["cnt_15_1_2"];
		$child2 = $cnt_child["cnt_15_1_3"];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$present_date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$working_days = get_working_days($present_date->format('m-Y'));
			if (isset($_POST['uacc_id']) && !empty($_POST['uacc_id'])) {
				$leav_uacc_id = $_POST['uacc_id'];
			} else {
				$leav_uacc_id = $this->leave_application_m->current_user["uacc_id"];
			}
			if (!in_array($present_date->format('Y-m-d'), $working_days)) {
				$present_data = get_employee_present_day_hours($leav_uacc_id, $present_date->format('d-m-Y'));
				if (!empty($present_data)) {
					$data = $present_data['in_out_total'];
					if ($present_data['status'] == 1) {
						if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"]) || $this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"])) {
							$is_success = true;
							$is_full_allow = true;
						} else {
							$setting_average_hours = getDayHoursSetting();
							$average_day_hours = $setting_average_hours->average_day_hours;
							$average_halfday_hours = $setting_average_hours->average_halfday_hours;

							if ($present_data['in_out_total'] < $average_day_hours) {
								if ($present_data['in_out_total'] >= $average_halfday_hours) {

							/*if ($present_data['in_out_total'] < "07:00:00") {
								if ($present_data['in_out_total'] >= "04:30:00") {*/
									$is_success = true;
									$is_full_allow = false;
									$message = "Half leave";
								} else {
									$message = "You can't add leave because your hours is less for this date";
								}
							} else {
								$is_success = true;
								$is_full_allow = true;
							}
						}
					} else {
						$message = "First check you miss punch";
					}
				} else {
					$message = "In-Out time not found for this date";
				}
			} else {
				$message = "Please select non working day";
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'is_full_allow' => $is_full_allow, 'data' => $data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function check_present_day_hours($date, $param) {
		$message = NULL;
		$is_success = $is_full_allow = FALSE;
		$data = NULL;
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$child1 = $cnt_child["cnt_15_1_2"];
		$child2 = $cnt_child["cnt_15_1_3"];
		$param = explode(',', $param);
		$leav_uacc_id = $param[0];
		$leav_type = $param[1];
		$present_date = DateTime::createFromFormat('d-m-Y', $date);
		$working_days = get_working_days($present_date->format('m-Y'));

		if (!in_array($present_date->format('Y-m-d'), $working_days)) {
			$present_data = get_employee_present_day_hours($leav_uacc_id, $present_date->format('d-m-Y'));
			if (!empty($present_data)) {
				$data = $present_data['in_out_total'];
				if ($present_data['status'] == 1) {
					if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"]) || $this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"])) {
						return true;
					} else {
						$setting_average_hours = getDayHoursSetting();
						$average_day_hours = $setting_average_hours->average_day_hours;
						$average_halfday_hours = $setting_average_hours->average_halfday_hours;

						if ($present_data['in_out_total'] < $average_day_hours) {
							if ($present_data['in_out_total'] >= $average_halfday_hours) {
						/*if ($present_data['in_out_total'] < "07:00:00") {
							if ($present_data['in_out_total'] >= "04:30:00") {*/
								if ($leav_type != null && $leav_type == 2) {
									return true;
								} else {
									$this->form_validation->set_message('check_present_day_hours', "You can't add full day leave because your hours is less for this date");
									return false;
								}
							} else {
								$this->form_validation->set_message('check_present_day_hours', "You can't add leave because your hours is less for this date");
								return false;
							}
						} else {
							return true;
						}
					}
				} else {
					$this->form_validation->set_message('check_present_day_hours', 'First check miss punch for this date');
				}
			} else {
				$this->form_validation->set_message('check_present_day_hours', 'In-Out time not found for this date');
			}
		} else {
			$this->form_validation->set_message('check_present_day_hours', 'Please select non working day');
		}
		return false;
	}

	public function check_compensatory_leave_exists($date, $param) {
		$present_date = DateTime::createFromFormat('d-m-Y', $date);
		$param = explode(',', $param);
		$leav_uacc_id = $param[0];
		if (count($param) > 1) {
			$id = $param[1];
		}
		$this->db->from('leave_master');
		$this->db->where("leav_present_date", $present_date->format('Y-m-d'));
		$this->db->where("leav_uacc_id", $leav_uacc_id);
		if (isset($id) && !is_null($id)) {
			$this->db->where("leav_id", $id);
		}
		$this->db->where("leav_is_delete", FALSE);
		if ($this->db->count_all_results() > 0) {
			$this->form_validation->set_message('check_compensatory_leave_exists', "Compensatory leave already applied for this date.");
			return false;
		}
		return true;
	}

	public function post() {
		
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->leave_application_m->current_user["uacc_id"];
		$add_on_leave = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				
				if (isset($_POST["basic_detail"])) {
					if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
						if(isset($_POST['create_for_other_user']) && !empty($_POST['create_for_other_user']) && !empty($_POST["leav_uacc_id"])){
							$leav_uacc_id = intval($_POST["leav_uacc_id"]);
							if($current_user_id == $leav_uacc_id){
								$this->auth->set_error_message(ucfirst("System can't allow to add own leave"));
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect($cnt["url"]."post/");
							}
						}else{
							$leav_uacc_id = $current_user_id;
						}
					} else {
						$leav_uacc_id = $current_user_id;
					}

					$validation_rules = array(
						array('field' => 'leav_type', 'label' => 'leave day', 'rules' => 'trim|numeric'),
						array('field' => 'leav_primary_type', 'label' => 'leave type', 'rules' => 'trim|required|numeric'),
						array('field' => 'leav_reason', 'label' => 'leave reason', 'rules' => 'trim|required'),
						array('field' => 'leav_no_of_days', 'label' => 'no of leave day', 'rules' => 'trim|required'),
						array('field' => 'leav_start_date', 'label' => 'start date', 'rules' => 'trim|required|callback_testdate[' . $leav_uacc_id . ']|callback_validLeave'),
						array('field' => 'leav_end_date', 'label' => 'end Date', 'rules' => 'trim|required'),
					);
					if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
						if(isset($_POST['create_for_other_user']) && !empty($_POST['create_for_other_user'])){
							array_push($validation_rules, array('field' => 'leav_uacc_id', 'label' => 'user account', 'rules' => 'trim|required|numeric'));
						}
						array_push($validation_rules, array('field' => 'leav_status', 'label' => 'Leave Status', 'rules' => 'trim|numeric'));
					}

					//If leave is Paid leave and only view privilege - can not add leave in past and before X prefrence days-----START 20-02-2018 DHRUMI
					$leave_type_list = $this->config->item("app_settings_14");
					$paid_leave_key = array_search("paid_leave", array_column($leave_type_list, 'dev_key'));
					$leav_primary_type = $leave_type_list[$paid_leave_key]['key'];

					if (($_POST["leav_primary_type"] == $leav_primary_type) && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
						array_push($validation_rules, array('field' => 'leav_start_date', 'label' => 'start date', 'rules' => 'callback_pastLeave'));
					}
					if(!$is_admin){
						if(($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))){
							if(!isset($_POST['create_for_other_user']) && !isset($_POST["leav_uacc_id"]) && ($_POST["leav_primary_type"] == $leav_primary_type)){
								array_push($validation_rules, array('field' => 'leav_start_date', 'label' => 'start date', 'rules' => 'callback_pastLeave'));
							}
						}
					}
					//END
					$compo_leave_key = array_search("comp_leave", array_column($leave_type_list, 'dev_key'));
					$leav_primary_type = $leave_type_list[$compo_leave_key]['key'];
					if ($_POST["leav_primary_type"] == $leav_primary_type) {
						array_push($validation_rules, array('field' => 'leav_present_date', 'label' => 'present date', 'rules' => 'trim|required|callback_check_present_day_hours[' . $leav_uacc_id . ',' . $_POST['leav_type'] . ']|callback_check_compensatory_leave_exists[' . $leav_uacc_id . ']'));
					}

					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$this->load->driver('cache');
$this->load->library('S3');
$this->load->library('s3_upload');

						if ($_POST['leav_primary_type'] == LEAVE_PRIMARY_TYPE_SICK && $_POST['leav_no_of_days'] >= 2) {
							
							if (isset($_FILES['leave_certificate']['name']) && !empty($_FILES['leave_certificate']['name'])) {
								$desination_path = FCPATH.'files/leave_certificate/';
								if (!file_exists($desination_path)) {
									mkdir($desination_path, 0777, TRUE);
								}
								@chmod($desination_path, 0777);

								$user_profile = get_user_profile($leav_uacc_id);
								$first_name = isset($user_profile['first_name']) ? $user_profile['first_name'] : $user_profile['uacc_username'];
								$last_name = isset($user_profile['last_name']) ? $user_profile['last_name'] : '';
								$employee_name = trim(str_replace([' ', '.'], '_', $first_name . '_' . $last_name), '_');
								$filename = time() . '_' . $employee_name;

								$config['upload_path'] = $desination_path;
								$config['file_name'] = $filename;
								$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx|xls|xlsx|csv';
								$config['file_ext_tolower'] = true;
								$config['max_size'] = '2048';
														
								$this->load->library('upload');
								$this->upload->initialize($config, true);				
								if (!$this->upload->do_upload('leave_certificate')) {
									$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
									$is_register_error = true;
								} else {
									$file_upload_data = $this->upload->data();
									$s3_file = $file_upload_data['file_name'];
									$_POST['leave_certificate'] = $s3_file;

									if(ENVIRONMENT == "production"){
										$destination = $desination_path . $s3_file;
										$folder_name = 'leave_certificates/'; // S3 folder
										if ($this->s3_upload->upload_file($destination, $folder_name, $s3_file)) {
											unlink($destination);
											$_POST['leave_certificate'] = $folder_name . $s3_file;
										} else {
											$this->auth->set_error_message("Error while uploading medical certificate to S3.");
											$is_register_error = true;
										}
									}
								}
							} else if (!is_admin_modrater() && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
								$this->auth->set_error_message("Medical certificate is required for 2 or more consecutive sick leaves.");
								$is_register_error = true;
							}
						}
						
						if (isset($is_register_error) && $is_register_error == true) {
							// skip processing if upload failed or required file missing
						} else if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
							$leav_uacc_id = intval($leav_uacc_id);
						} else {
							$leav_uacc_id = $this->leave_application_m->current_user["uacc_id"];
						}
						if($this->leave_application_m->check_leave_add_on_leave_status($leav_uacc_id, $_POST["leav_start_date"], $_POST["leav_end_date"])){
							$add_on_leave = TRUE;
						}
					
						/** Code for new leave changes */
						if($add_on_leave == TRUE){ 	
							$leav_start_date = DateTime::createFromFormat('d-m-Y', $_POST["leav_start_date"]);
							if($_POST['leav_primary_type'] == 3 || $_POST['leav_primary_type'] == 2 || $_POST['leav_primary_type'] == 7 || $_POST['leav_primary_type'] == 10){// If the leave type is paid or probation or notice
								if($_POST['leav_no_of_days'] == 0.5){// Can only apply for half day 
									if ($this->leave_application_m->check_crediteddate_before_approve_reject($leav_start_date->format('Y-m-d'))) {
										if ($this->leave_application_m->post()) {
											$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
											$this->session->set_flashdata($this->auth->get_messages_array());
											redirect($cnt["url"]);
										}
									}else{
										$this->auth->set_error_message(ucfirst("Salary credited for this month so you can not add leave application"));
										$is_register_error = true;
									}
								}else{
									$this->auth->set_error_message(ucfirst("You can not apply more than half day on Add on Leave"));
									$is_register_error = true;
									
								}
							}else{
								$this->auth->set_error_message(ucfirst("You can only apply for paid leave or probation leave or notice leave"));
								$is_register_error = true;
							}
						}elseif (checkLeaveDateExists($leav_uacc_id, $_POST["leav_start_date"], $_POST["leav_end_date"])) {/** Check leave date exits or not pass pera leave start date and date */
							$is_special_leave = ($_POST['leav_primary_type'] == LEAVE_PRIMARY_TYPE_BIRTHDAY || $_POST['leav_primary_type'] == LEAVE_PRIMARY_TYPE_ANNIVERSARY);
							if ($is_special_leave) {
								// Check if existing leave(s) on that date are all half-day only
								$existing_leaves = $this->leave_application_m->get_existing_leave_on_date($leav_uacc_id, $_POST["leav_start_date"], $_POST["leav_end_date"]);
								$total_existing_days = 0;
								foreach ($existing_leaves as $el) {
									$total_existing_days += floatval($el->leav_no_of_days);
								}
								// Birthday/anniversary is half day (0.5), so total should not exceed 1 day
								$new_leave_days = floatval($_POST['leav_no_of_days']);
								if (($total_existing_days + $new_leave_days) <= 1) {
									// Allow birthday/anniversary on top of half-day leave
									$leav_start_date = DateTime::createFromFormat('d-m-Y', $_POST["leav_start_date"]);
									if ($this->leave_application_m->check_crediteddate_before_approve_reject($leav_start_date->format('Y-m-d'))) {
										if ($this->leave_application_m->post()) {
											$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
											$this->session->set_flashdata($this->auth->get_messages_array());
											redirect($cnt["url"]);
										}
									} else {
										$this->auth->set_error_message(ucfirst("Salary credited for this month so you can not add leave application"));
										$is_register_error = true;
									}
								} else {
									$this->auth->set_error_message(ucfirst("Leave apply already exist for selected time period."));
									$is_register_error = true;
								}
							} else {
								$this->auth->set_error_message(ucfirst("Leave apply already exist for selected time period."));
								$is_register_error = true;
							}
						} else {
							$leav_start_date = DateTime::createFromFormat('d-m-Y', $_POST["leav_start_date"]);
							/** check_crediteddate_before_approve_reject to check already salary credited so not apply any leave for this month
							 * one Pass Pera User leave start date */
							if ($this->leave_application_m->check_crediteddate_before_approve_reject($leav_start_date->format('Y-m-d'))) {
								
								if ($this->leave_application_m->post()) {
									$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect($cnt["url"]);
								}
							} else {
								$this->auth->set_error_message(ucfirst("Salary credited for this month so you can not add leave application"));
								$is_register_error = true;
							}
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		// get all holidays
		$holidays = get_holiday_list();
		$output_data['holidays'] = $holidays;
		$output_data['working_day'] = get_working_days_from_table();

		//get user type - Create UserType Session
		$user_id = $this->leave_application_m->current_user["uacc_id"];
		$user_type = get_user_profile($user_id);
		if ($user_type != '') {
			$this->session->set_userdata('user_type', $user_type['uacc_ext_join_status']);
		}
		// echo '<pre>';
		// print_r($user_type);

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_application/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_application_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/*
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->leave_application_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}elseif($this->leave_application_m->checkBeforeEditLeave($id)){
					$this->auth->set_error_message("You can not edit already approved/rejected  " . $child["short_title"]);
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
						$leav_uacc_id = intval($_POST["leav_uacc_id"]);
					} else {
						$leav_uacc_id = $this->leave_application_m->current_user["uacc_id"];
					}

					$validation_rules = array(
						array('field' => 'leav_type', 'label' => 'leave day', 'rules' => 'trim|numeric'),
						array('field' => 'leav_primary_type', 'label' => 'leave type', 'rules' => 'trim|required|numeric'),
						array('field' => 'leav_reason', 'label' => 'Leave Reason', 'rules' => 'trim|required'),
						array('field' => 'leav_no_of_days', 'label' => 'No of leave day', 'rules' => 'trim|required'),
						array('field' => 'leav_start_date', 'label' => 'Start Date', 'rules' => 'trim|required|callback_testdate[' . $leav_uacc_id . ']|callback_validLeave'),
						array('field' => 'leav_end_date', 'label' => 'End Date', 'rules' => 'trim|required'),
					);
					if (is_admin_modrater()) {
						array_push($validation_rules, array('field' => 'leav_status', 'label' => 'Leave Status', 'rules' => 'trim|required|numeric'));
						array_push($validation_rules, array('field' => 'leav_uacc_id', 'label' => 'user account', 'rules' => 'trim|required|numeric'));
					}

					$leave_prev_detail = get_leave_detail($id);
					$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $_POST["leav_start_date"] . " " . "00:00:00");
					$leav_start_date_old = DateTime::createFromFormat('Y-m-d H:i:s', $leave_prev_detail->leav_start_date);
					$leav_created_date = $leave_prev_detail->leav_created_date;
					$leav_created_date = DateTime::createFromFormat('Y-m-d H:i:s', $leave_prev_detail->leav_created_date)->format('Y-m-d');
					//($leav_start_date_old != $leav_start_date) &&
					
					$leave_type_list = $this->config->item("app_settings_14");
					$paid_leave_key = array_search("paid_leave", array_column($leave_type_list, 'dev_key'));
					$leav_primary_type = $leave_type_list[$paid_leave_key]['key'];

					//if (($_POST["leav_primary_type"] == $leav_primary_type) && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
						//array_push($validation_rules, array('field' => 'leav_start_date', 'label' => 'start date', 'rules' => 'callback_put_pastLeave[' . $leav_created_date . ']'));
					//}

					if(!$is_admin){
						// echo "comes here";die;
						array_push($validation_rules, array('field' => 'leav_start_date', 'label' => 'start date', 'rules' => 'callback_put_pastLeave[' . $leav_created_date . ']'));
					}

					$compo_leave_key = array_search("comp_leave", array_column($leave_type_list, 'dev_key'));
					$leav_primary_type = $leave_type_list[$compo_leave_key]['key'];
					if ($_POST["leav_primary_type"] == $leav_primary_type) {
						array_push($validation_rules, array('field' => 'leav_present_date', 'label' => 'present date', 'rules' => 'trim|required|callback_check_present_day_hours[' . $leav_uacc_id . ',' . $_POST['leav_type'] . ']'));
					}

					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($_POST['leav_primary_type'] == LEAVE_PRIMARY_TYPE_SICK && $_POST['leav_no_of_days'] >= 2) {
							if (isset($_FILES['leave_certificate']['name']) && !empty($_FILES['leave_certificate']['name'])) {
								$desination_path = FCPATH.'files/leave_certificate/';
								if (!file_exists($desination_path)) {
									mkdir($desination_path, 0777, TRUE);
								}
								@chmod($desination_path, 0777);

								$user_profile = get_user_profile($leav_uacc_id);
								$first_name = isset($user_profile['first_name']) ? $user_profile['first_name'] : $user_profile['uacc_username'];
								$last_name = isset($user_profile['last_name']) ? $user_profile['last_name'] : '';
								$employee_name = trim(str_replace([' ', '.'], '_', $first_name . '_' . $last_name), '_');
								$filename = time() . '_' . $employee_name;

								$config['upload_path'] = $desination_path;
								$config['file_name'] = $filename;
								$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx|xls|xlsx|csv';
								$config['file_ext_tolower'] = true;
								$config['max_size'] = '2048';
														
								$this->load->library('upload');
								$this->upload->initialize($config, true);				
								if (!$this->upload->do_upload('leave_certificate')) {
									$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
									$is_register_error = true;
								} else {
									$oldS3File = NULL;
									$file_upload_data = $this->upload->data();
									$s3_file = $file_upload_data['file_name'];
									$_POST['leave_certificate'] = $s3_file;

									// Remove previous file
									if ($leave_prev_detail && !empty($leave_prev_detail->leave_certificate)) {
										$oldDocName = $leave_prev_detail->leave_certificate;
										if (ENVIRONMENT == "production") {
											$getFullName = explode("/", $oldDocName);
											$oldS3File = isset($getFullName[1]) ? $getFullName[1] : $getFullName[0];
										} else {
											$oldFile = $desination_path . $oldDocName;
											if (file_exists($oldFile)) {
												unlink($oldFile);
											}
										}
									}

									if(ENVIRONMENT == "production"){
										$destination = $desination_path . $s3_file;
										$folder_name = 'leave_certificates/'; // S3 folder
										if ($this->s3_upload->upload_file($destination, $folder_name, $s3_file, $oldS3File)) {
											unlink($destination);
											$_POST['leave_certificate'] = $folder_name . $s3_file;
										} else {
											$this->auth->set_error_message("Error while uploading medical certificate to S3.");
											$is_register_error = true;
										}
									}
								}
							} else if (!is_admin_modrater() && !($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
								$leave_prev_detail = get_leave_detail($id);
								if (empty($leave_prev_detail->leave_certificate)) {
									$this->auth->set_error_message("Medical certificate is required for 2 or more consecutive sick leaves.");
									$is_register_error = true;
								}
							}
						}

						if (isset($is_register_error) && $is_register_error == true) {
							// skip
						} else if (checkLeaveDateExists($leav_uacc_id, $_POST["leav_start_date"], $_POST["leav_end_date"], $id)) {
							$this->auth->set_error_message(ucfirst("Leave apply already exist for selected time periord."));
							$is_register_error = true;
						} elseif(!$is_admin){// This is to check the start date before editing the leave 
							$checkLeaveStartDate = checkLeaveStartDateValidation($_POST["leav_start_date"]);
							
							if (!$checkLeaveStartDate['status']) {
								$this->auth->set_error_message($checkLeaveStartDate['message']);
								$is_register_error = true;
							}elseif ($this->leave_application_m->put($id)) {
								$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been updated.");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect($cnt["url"] . "?tab=" . $_POST["tab"]);
							}
						}else {
							if ($this->leave_application_m->put($id)) {
								$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been updated.");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect($cnt["url"] . "?tab=" . $_POST["tab"]);
							}
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$where_in = array(
				array("key" => "t1.leav_id", "value" => $id),
			);
			$output_data["update_data"] = $this->leave_application_m->get_list(NULL, $where_in);
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		// get all holidays
		$holidays = get_holiday_list();
		$output_data['holidays'] = $holidays;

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
		$data['main_content'] = "leave/leave_application/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_application_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	*/

	public function approve_reject_leave() {
		//emp can not approve leave if date is gone set in prefrence for previous month salary
		// $valid_leave_action = $this->leave_application_m->check_prefrences_before_approve_reject($_GET['id']);
		// if ($valid_leave_action == FALSE) {
		// 	$this->auth->set_error_message("You can not update leave application status for past months");
		// 	$this->session->set_flashdata($this->auth->get_messages_array());
		// 	redirect(base_url() . "leave/leave_application?tab=2");
		// }
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_3";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$checkSelfLeave = FALSE;

		$valid_leave_action = $this->leave_application_m->check_crediteddate_before_approve_reject($_GET['date']);

		if ($valid_leave_action == FALSE) {
			$this->auth->set_error_message("Salary credited for this month so you can not update leave application status");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url() . "leave/leave_application?tab=2");
		}

		if(!$is_admin){
			$checkSelfLeave = $this->leave_application_m->check_self_leave($_GET['id']);
			if($checkSelfLeave == TRUE){
				$this->auth->set_error_message("You cannot approve or reject your own leave application.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . "leave/leave_application?tab=1");
			}
		}

		// Check the condtion for the approve / reject the leave with out reporting user hierarchy
		if(!$is_admin && !$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			$checkReportingUser = $this->leave_application_m->checkReportingUser($_GET['id']);
			if(!$checkReportingUser){
				$this->auth->set_error_message("You can approve or reject only those leave requests that fall under your reporting.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . "leave/leave_application?tab=1");
			}

		}
		$this->load->library('user_agent');

		// $abc = $this->leave_application_m->approve_reject_leave($_GET['id'], $_GET['status']);
		if ($this->leave_application_m->approve_reject_leave($_GET['id'], $_GET['status']) == 1) {
			$this->auth->set_status_message("Leave application status updated successfully");
			$this->session->set_flashdata($this->auth->get_messages_array());
			$back_url = $this->agent->referrer();
			if (strpos($back_url, 'tab') === false) {
				$back_url .= "?tab=2";
			}
			redirect($back_url);
			redirect(base_url() . "leave/leave_application?tab=2");
		} else {
			//$this->auth->set_error_message("Leave application status updatation fail");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect($this->agent->referrer());
			redirect(base_url() . "leave/leave_application?tab=2");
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

	public function year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('year_check', 'The {field} field contain invalid date');

		if (checkdate(1, 1, $val)) {
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function delete($id = NULL, $isAdminSlug = NULL) {
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			// Get delete reason from POST data
			$delete_reason = trim($this->input->post("delete_reason"));

			if (empty($delete_reason)) {
				echo json_encode(array("is_success" => FALSE, "msg_string" => "Please provide a reason for deleting this leave."));
				return;
			}

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->leave_application_m->is_exits($id)) {
						$message = ucfirst($child["short_title"]) . " has been not found";
					}elseif(!$is_admin && $this->leave_application_m->checkBeforeEditLeave($id)){
						$message = ucfirst("You can not delete already approved/rejected " . $child["short_title"]);
					}
					elseif ($this->leave_application_m->delete($id, $isAdminSlug, $delete_reason)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing " . $child["short_title"];
					}
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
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

	public function calendar() {
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_5";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["calendar_data"] = $this->leave_application_m->calendar();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_application/calendar";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_application_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function getLeaveTypeData(){ /**Apply Birthday and anniversary leave */
		$output_data = array();
		$cnt = $this->leave_application_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->leave_application_m->current_user["uacc_id"];
		$return_data = array();
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST['uaccId']) && !empty($_POST['uaccId']) || isset($_POST['leaveType']) && !empty($_POST['leaveType']) ) {
					$uacc_id = $_POST['uaccId'];
					$leaveType = $_POST['leaveType'];

					$getCurrentYear = date('Y', time());
					$getCurrentMonth = date('m', time());
					$getFinancialYear = getFinancialYear($getCurrentMonth, $getCurrentYear);
					$startingYear = $getFinancialYear['start_year'];
					$endingYear = $getFinancialYear['end_year'];
					//Get User Data
					$getUserData = get_user_active_list($uacc_id);
					//Get User Birthday Leave
					$getUserBirthdayLeave = get_preference_setting();
					$totalBirthdayLeave = $getUserBirthdayLeave['birthday_leave']; //total no of birthday leave
					$totalAnniversaryLeave = $getUserBirthdayLeave['anniversary_leave']; //total no of anniversary leave
					
					if($getUserData){
						$userBirthDate = $getUserData[0]['uacc_dob']; //get user birthdate.
						$userBirthDateFormate = date("d-m", strtotime($userBirthDate));
						$userBirthdateFinal = $userBirthDateFormate."-".$getCurrentYear;//User apply birthday leave
						
						$userAnniversaryDate = $getUserData[0]['uacc_anniversary_dt']; //get user anniversary date
						

						//birthday Leave condition
						if(LEAVE_PRIMARY_TYPE_BIRTHDAY == $leaveType){
							$getBirthDateData = getYearBasedLeaveType($uacc_id, LEAVE_PRIMARY_TYPE_BIRTHDAY, $startingYear, $endingYear);

							if($getBirthDateData && count($getBirthDateData) > 0){
								if($getBirthDateData[0]['leav_status'] == intval(1)){
									$message = "You are already apply for birthday leave";
								}else{
									$message = "You are already used birthday leave";
								}
							}else{
								// Birthday leave can be applied up to the birthday; not after it
								$birthdayLeaveDate = DateTime::createFromFormat('d-m-Y', $userBirthdateFinal);
								$today = new DateTime('today');
								if ($birthdayLeaveDate && $today > $birthdayLeaveDate) {
									$message = "Birthday leave is not available after your birthday.";
								} else {
									$is_success = TRUE;
									$return_data['birth_date'] = $userBirthdateFinal;
									$return_data['no_of_day'] = $totalBirthdayLeave;
									$return_data['leave_reason'] = "Birthday leave.";
								}
							}
						}elseif(LEAVE_PRIMARY_TYPE_ANNIVERSARY == $leaveType){
							if($userAnniversaryDate){
								$userAnniversaryDateFormate = date("d-m", strtotime($userAnniversaryDate));
								$userAnniversaryDateFinal = $userAnniversaryDateFormate."-".$getCurrentYear;//User apply anniversary leave

								$getAnniversaryData = getYearBasedLeaveType($uacc_id, LEAVE_PRIMARY_TYPE_ANNIVERSARY, $startingYear, $endingYear);

								if($getAnniversaryData && count($getAnniversaryData) > 0){
									if($getAnniversaryData[0]['leav_status'] == intval(1)){
										$message = "You are already apply for anniversary leave";
									}else{
										$message = "You are already used anniversary leave";
									}
								}else{
									// Must apply anniversary leave at least 2 days before anniversary
									$anniversaryLeaveDate = DateTime::createFromFormat('d-m-Y', $userAnniversaryDateFinal);
									$minApplyDate = new DateTime('today');
									$minApplyDate->modify('+2 days');
									if ($anniversaryLeaveDate && $anniversaryLeaveDate < $minApplyDate) {
										$message = "You must apply anniversary leave at least 2 days before your anniversary.";
									} else {
										$is_success = TRUE;
										$return_data['birth_date'] = $userAnniversaryDateFinal;
										$return_data['no_of_day'] = $totalAnniversaryLeave;
										$return_data['leave_reason'] = "Anniversary leave.";
									}
								}
							}else{
								$message = "Anniversary leave not credited in your account so not added";
							}
						}else{
							$message = "You are selected wrong leave type";
						}
					}else{
						$message = "User Data not found";
					}
				}else{
					$message = "Passed parameter not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function download_certificate($id = NULL) {
		if ($id && is_numeric($id)) {
			// Look up the filename from the database using the leave ID
			$this->db->select('leave_certificate');
			$this->db->from('leave_master');
			$this->db->where('leav_id', $id);
			$this->db->where('leav_is_delete', FALSE);
			$row = $this->db->get()->row();

			if (!$row || empty($row->leave_certificate)) {
				$this->auth->set_error_message("No certificate found for this leave.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url('leave/leave_application'));
			}

			$filename = $row->leave_certificate;
			
			if (ENVIRONMENT == "production") {
				// Try fetching with the path stored in DB
				$object = $this->s3_upload->get_file($filename);
				
				// Fallback: If not found and filename has no prefix, try with 'leave_certificates/'
				if (!$object && strpos($filename, '/') === false) {
					$object = $this->s3_upload->get_file('leave_certificates/' . $filename);
				}

				if ($object) {
					header('Content-Type: ' . (isset($object->headers['type']) ? $object->headers['type'] : 'application/octet-stream'));
					header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
					echo $object->body;
					exit;
				} else {
					$this->auth->set_error_message("File not found on S3.");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url('leave/leave_application'));
				}
			} else {
				// For local development, clean the filename from any S3-style prefixes if present
				$clean_filename = basename($filename);
				$local_path = FCPATH . 'files/leave_certificate/' . $clean_filename;
				if (file_exists($local_path)) {
					header('Content-Description: File Transfer');
					header('Content-Type: ' . mime_content_type($local_path));
					header('Content-Disposition: attachment; filename="' . basename($local_path) . '"');
					header('Expires: 0');
					header('Cache-Control: must-revalidate');
					header('Pragma: public');
					header('Content-Length: ' . filesize($local_path));
					readfile($local_path);
					exit;
				} else {
					$this->auth->set_error_message("File not found locally.");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url('leave/leave_application'));
				}
			}
		} else {
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
}
