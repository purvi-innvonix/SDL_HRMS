<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Forgot_card_miss_punch extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("forgot_card_miss_punch_m");
		$this->load->helper('file');
		if (!($this->auth->is_privileged($this->forgot_card_miss_punch_m->cnt["privilege_key"], $this->forgot_card_miss_punch_m->cnt["privilege_require"])) && !($this->auth->is_privileged($this->forgot_card_miss_punch_m->cnt1["privilege_key"], $this->forgot_card_miss_punch_m->cnt1["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt1 = $this->forgot_card_miss_punch_m->cnt1;
		
		// Used for forgot card
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_22_2_2"];
		$child_update = $cnt_child["cnt_22_2_3"];

		// Used for approving time track
		$cnt_child1 = $cnt1["childs"];
		$cnt_key1 = "cnt_22_4_1";
		$child2 = $cnt_child1[$cnt_key1];
		$child3 = $cnt_child1["cnt_22_4_2"];
		$child_update1 = $cnt_child1["cnt_22_4_3"];
		$message = NULL;
		$is_success = FALSE;
		$approved = FALSE;
		$monthly_hours_req = FALSE;
		$tab = '';
		
		
		$user_account = $req_view_month = $department = NULL;
		$less_avg_hour = 0;

		$output_data["get_forgot_card_list"] = $output_data["get_miss_punch_list"] =$output_data["get_approve_time_track_list"] = array();

		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"]) ) {
			
			if (isset($_GET['department']) && !empty($_GET['department'])) {
				$department = $_GET['department'];
			}
			if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
				//$user_account = $_GET['user_account'];
				$user_account = ($_GET['user_account'] == 'All') ? '' : $_GET['user_account'];
			}

			if (isset($_GET['approved']) && !empty($_GET['approved'])) {
				$approved = $_GET['approved'];
			}

			if (isset($_GET['req_view_month']) && !empty($_GET['req_view_month'])) {
				$req_view_month = $_GET['req_view_month'];
			} else {
				$req_view_month = date("m-Y");
			}

			if (isset($_GET['tab']) && !empty($_GET['tab'])) {
				$tab = $_GET['tab'];
			}

			if(isset($_GET['monthly_hours_req'] ) && !empty($_GET['monthly_hours_req'])) {
				$monthly_hours_req = $_GET['monthly_hours_req'];
			}

			$temp_req_view_month = DateTime::createFromFormat('m-Y', $req_view_month);
			$start_date = $temp_req_view_month->format("Y-m-01");
			$end_date = $temp_req_view_month->format("Y-m-t");
			

			if (($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) || ($this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]))) {
				$output_data = $this->forgot_card_miss_punch_m->get_forgot_card_list($user_account, $department, $start_date, $end_date, $approved);
				$output_data["get_miss_punch_list"] = $this->forgot_card_miss_punch_m->get_miss_punch_list($user_account, $department, $start_date, $end_date, $approved);
			} else {
				$department = NULL;
				//$user_account = $this->forgot_card_miss_punch_m->current_user["uacc_id"];
				$output_data = $this->forgot_card_miss_punch_m->get_forgot_card_list($user_account, $department, $start_date, $end_date, $approved);
				$output_data["get_miss_punch_list"] = $this->forgot_card_miss_punch_m->get_miss_punch_list($user_account, $department, $start_date, $end_date, $approved);
			}
			if(($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) || ($this->auth->is_privileged($child_update1["privilege_key"], $child_update1["privilege_require"]))) {
				
				$output_data["get_approve_time_track_list"] = $this->forgot_card_miss_punch_m->get_approve_time_track_list($user_account, $department, $start_date, $end_date,$approved,$monthly_hours_req);
			}else{
				$department = NULL;
				//$user_account = $this->forgot_card_miss_punch_m->current_user["uacc_id"];
				$output_data["get_approve_time_track_list"] = $this->forgot_card_miss_punch_m->get_approve_time_track_list($user_account, $department, $start_date, $end_date,$approved,$monthly_hours_req);
			}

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
			"child1" => $child1,
			"child_update" => $child_update,
			"cnt1" => $cnt1,
			"cnt_child1" => $cnt_child1,
			"cnt_key1" => $cnt_key1,
			"child2" => $child2,
			"child3" => $child3,
			"child_update1" => $child_update1
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data['req_view_month'] = $req_view_month;
		$output_data['user_account'] = $user_account;
		$output_data['department'] = $department;
		$output_data['less_avg_hour'] = $less_avg_hour;
		$output_data['approved'] = $approved;
		$output_data['monthly_hours_req'] = $monthly_hours_req;
		$output_data['tab'] = $tab;

		$data['output_data'] = $output_data;
		$data['main_content'] = "inouttime/forgot_misspunch";
		$data['page_title'] = $child["full_title"] . " - " . $this->forgot_card_miss_punch_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function forgotCardRequestExists($date = NULL, $uacc_id = NULL) {
		$preference = get_preference_setting();
		$forgot_request_days = $preference['forgot_card_days'];
		$date = DateTime::createFromFormat('d/m/Y', $date);
		$forgot_last_date = new DateTime();
		$forgot_last_date->sub(new DateInterval('P' . $forgot_request_days . 'D'));
		$current_date = new DateTime();

		if ($date >= $current_date) {
			$this->form_validation->set_message('forgotCardRequestExists', "Date should be less than current date");
			return False;
		} else {
			if ($date >= $forgot_last_date && $date < $current_date) {
			} else {
				$this->form_validation->set_message('forgotCardRequestExists', "You can not send request after " . $forgot_request_days . " days of forgot card");
				return False;
			}
		}

		$this->db->select('*');
		$this->db->where('t1.date', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('t2.uacc_id', $uacc_id);
		}
		$this->db->from('in_out_time t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('forgotCardRequestExists', "You can't request for forgot card, because entry exists of this date.");
			return False;
		}

		$this->db->select('*');
		$this->db->where('date', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('forgotCardRequestExists', 'Forgot card request already sent for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	}

	public function leaveExists($date = NULL, $uacc_id = NULL) {

		$date = DateTime::createFromFormat('d/m/Y', $date);

		$this->db->select('*');
		$this->db->where('leav_start_date >=', $date->format('Y-m-d'));
		$this->db->where('leav_end_date <=', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('leav_uacc_id', $uacc_id);
		}
		$this->db->where('leav_is_delete', false);
		$this->db->where('leav_type', 1);
		$this->db->from('leave_master');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('leaveExists', 'Leave application already applied for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	}

	public function check_crediteddate($date = NULL) {
		if (isset($date) && !is_null($date)) {
			$result = array();

			$date = DateTime::createFromFormat('d/m/Y', $date);

			$this->db->select('salm_credited');
			$this->db->from('salary_master');
			$this->db->where('salm_year_id', $date->format('Y'));
			$this->db->where('salm_month_id', $date->format('m'));
			$this->db->where('salm_credited !=', NULL);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->result_array();
				$this->form_validation->set_message('check_crediteddate', 'Salary is credited for ' . $date->format('m-Y'));
				return false;
			} else {
				return true;
			}

		} else {
			return false;
		}
	}

	/**
	 * Insert bulk time sheet record
	 */
	public function bulk_sheet_insert(){
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->forgot_card_miss_punch_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$bulk_user_id = trim($this->input->post("bulk_uacc_id"));
					if($bulk_user_id != $current_user_id || $is_admin){
						$this->load->library('form_validation');
						$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

						$validation_rules = array(
							array('field' => 'bulk_uacc_id', 'label' => 'user account', 'rules' => 'trim|required|integer'),
							array('field' => 'bulk_month', 'label' => 'month', 'rules' => 'trim|required'),
							array('field' => 'bulk_csv_file', 'label' => 'CSV file', 'rules' => 'callback_file_check'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							if(is_uploaded_file($_FILES['bulk_csv_file']['tmp_name'])){
								$this->load->library('CSVReader');
								if ($this->forgot_card_miss_punch_m->bulk_sheet_insert()) {
									$message = ucfirst("Request of insert time sheet has been save successfully...");
									$is_success = TRUE;
								} else {
									$message = "Error into request for insert time sheet";
								}
							}else{
								$message = "CSV file not found";
							}
						} else {
							$message = validation_errors();
						}
					}else{
						$message = "Can't allow to add own time sheet data";
					}
				} else {
					$message = "Invalid method";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
	}

	/** Bulk Timesheet Export code */
	// public function timesheet_export(){
	// 	$output_data = array();
	// 	$cnt = $this->forgot_card_miss_punch_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_22_2_2";
	// 	$child = $cnt_child[$cnt_key];
	// 	$is_admin = $this->auth->is_admin();
	// 	$current_user_id = $this->forgot_card_miss_punch_m->current_user['uacc_id'];

	// 	$timeUserId = $_GET['time_uacc_id'];
	// 	$timeMouth = $_GET['timetrack_month'];

	// 	if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 		if($timeUserId != $current_user_id || $is_admin){	
	// 			$listInfo = $this->forgot_card_miss_punch_m->timesheet_export($timeUserId, $timeMouth);
	// 			if($listInfo){
	// 				$file_name = 'timesheet_data.csv'; 
	// 				header("Content-Description: File Transfer"); 
	// 				header("Content-Disposition: attachment; filename=$file_name"); 
	// 				header("Content-Type: application/csv;");
			   
	// 				// file creation 
	// 				$file = fopen('php://output', 'w');
				
	// 				$header = array("Day of Month","Hours"); 
	// 				fputcsv($file, $header);
	// 				foreach ($listInfo as $key => $value){
	// 					$date = $value['date'];
	// 					$timeVal = $value['total_time'];
	// 					$total_time = date("H:i", strtotime($timeVal));
	// 					$dayOfMouths = date("d", strtotime($date)); 
	// 					$allDataPass = array($dayOfMouths, $total_time);
	// 				  	fputcsv($file, $allDataPass); 
	// 				}
	// 				fclose($file); 
	// 			}else{
	// 				$this->auth->set_error_message("Data not found for requested month and year");
	// 				$this->session->set_flashdata($this->auth->get_messages_array());
	// 				redirect($cnt_url);
	// 			}	
	// 		}else{
	// 			$this->auth->set_error_message("Month and year not found for export as excel");
	// 			$this->session->set_flashdata($this->auth->get_messages_array());
	// 			redirect($cnt_url);
	// 		}
	// 	}else {
	// 		$this->auth->set_error_message($this->config->item("access_right_msg"));
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }
	/** END CODE */

	/*
     * Callback function to check file value and type during validation
     */
    public function file_check($str){
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if(isset($_FILES['bulk_csv_file']['name']) && $_FILES['bulk_csv_file']['name'] != ""){
            $mime = get_mime_by_extension($_FILES['bulk_csv_file']['name']);
            $fileAr = explode('.', $_FILES['bulk_csv_file']['name']);
            $ext = end($fileAr);
            if(($ext == 'csv') && in_array($mime, $allowed_mime_types)){
                return true;
            }else{
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        }else{
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }

	public function forgot_card() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->forgot_card_miss_punch_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$this->load->library('form_validation');
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
					$current_user_id = trim($this->input->post("uacc_id"));
					if($current_user != $current_user_id || $is_admin){
						$forgot_date = DateTime::createFromFormat('d/m/Y', $this->input->post("forgot_date"));
						$validation_rules = array(
							array('field' => 'uacc_id', 'label' => 'user account', 'rules' => 'trim|required|integer'),
							array('field' => 'forgot_date', 'label' => 'date', 'rules' => 'trim|required|callback_forgotCardRequestExists[' . $current_user_id . ']|callback_leaveExists[' . $current_user_id . ']|callback_check_crediteddate'),
						);
						$this->form_validation->set_rules($validation_rules);
						$in_out = $this->input->post('in_out');

						if (!empty($in_out)) {
							foreach ($in_out as $id => $data) {
								$this->form_validation->set_rules('in_out[' . $id . '][in]', 'in time', 'required|trim');
								$this->form_validation->set_rules('in_out[' . $id . '][out]', 'out time', 'required|trim');
							}
						}

						if ($this->form_validation->run() === true) {
							if ($this->forgot_card_miss_punch_m->forgot_card()) {
								$message = ucfirst("Request of forgot card has been save successfully...");
								$is_success = TRUE;
							} else {
								$message = "Error into request for forgot card";
							}
						} else {
							$message = validation_errors();
						}
					}else{
						$message = "Can't allow to add own forgot card request";
					}
				} else {
					$message = "Invalid method";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function misspunchRequestExists($date = NULL, $uacc_id = NULL) {
		$preference = get_preference_setting();
		$misspunch_request_days = $preference['miss_puch_days'];
		$date = DateTime::createFromFormat('d/m/Y', $date);
		$forgot_last_date = new DateTime();
		$forgot_last_date->sub(new DateInterval('P' . $misspunch_request_days . 'D'));
		$current_date = new DateTime();

		if ($date >= $current_date) {
			$this->form_validation->set_message('misspunchRequestExists', "Date should be less than current date");
			return False;
		} else {
			if ($date >= $forgot_last_date && $date < $current_date) {
			} else {
				$this->form_validation->set_message('misspunchRequestExists', "You can not send request after " . $misspunch_request_days . " days of miss punch");
				return False;
			}
		}

		$this->db->select('*');
		$this->db->where('date', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('misspunchRequestExists', 'Miss punch request already sent for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	}

	public function miss_punch() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->forgot_card_miss_punch_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$this->load->library('form_validation');
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
					$current_user_id = $this->input->post("uacc_id");

					if($current_user != $current_user_id || $admin){
						$misspunch_date = DateTime::createFromFormat('d-m-Y', $this->input->post("misspunch_date"));
						$validation_rules = array(
							array('field' => 'uacc_id', 'label' => 'user account', 'rules' => 'trim|required|integer'),
							array('field' => 'misspunch_date', 'label' => 'date', 'rules' => 'trim|required|callback_misspunchRequestExists[' . $current_user_id . ']|callback_leaveExists[' . $current_user_id . ']|callback_check_crediteddate'),
						);
						$this->form_validation->set_rules($validation_rules);
						$in_out = $this->input->post('in_out');

						if (!empty($in_out)) {
							foreach ($in_out as $id => $data) {
								$this->form_validation->set_rules('in_out[' . $id . '][in]', 'in time', 'required|trim');
								$this->form_validation->set_rules('in_out[' . $id . '][out]', 'out time', 'required|trim');
							}
						}

						if ($this->form_validation->run() === true) {
							if ($this->forgot_card_miss_punch_m->misspunch_card()) {
								$message = ucfirst("Request of miss punch has been save successfully...");
								$is_success = TRUE;
							} else {
								$message = "Error into request for miss punch";
							}
						} else {
							$message = validation_errors();
						}
					}else{
						$message = "Can't allow to add own miss puch request";
					}
				} else {
					$message = "Invalid method";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function accept_miss_punch_request() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					// Check the self approve condition before approving the request (The user can not approve its own request)
					if(!$is_admin){
						if($current_user === $_POST['uacc_id']){
							$is_success = FALSE;
							$message = "You cannot approve the forgot card request of your own";
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
							return;
						}
						if(!$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
							$checkReportingUser = $this->forgot_card_miss_punch_m->checkReportingUser($_POST['uacc_id']);
							if(!$checkReportingUser){
								$is_success = FALSE;
								$message = "You can approve or reject only those forgot card requests that fall under your reporting.";
								echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
								return;
							}
						}
					}
					if ($this->forgot_card_miss_punch_m->accept_miss_punch_request()) {
						$message = ucfirst("Miss punch request has been accepted");
						$is_success = TRUE;
					} else {
						$message = "Error into accepting miss punch request";
					}
				} else {
					$message = "method not";
				}
			//} else {
				//$message = $this->config->item("access_right_msg");
			//}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function accept_forgot_card_request() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$current_user = $this->forgot_card_miss_punch_m->current_user['uacc_id'];
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					// Check the self approve condition before approving the request (The user can not approve its own request)
					if(!$is_admin){
						if($current_user === $_POST['uacc_id']){
							$is_success = FALSE;
							$message = "You cannot approve the forgot card request of your own";
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
							return;
						}
						if(!$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
							$checkReportingUser = $this->forgot_card_miss_punch_m->checkReportingUser($_POST['uacc_id']);
							if(!$checkReportingUser){
								$is_success = FALSE;
								$message = "You can approve or reject only those forgot card requests that fall under your reporting.";
								echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
								return;
							}
						}
					}
					
					if ($this->forgot_card_miss_punch_m->accept_forgot_card_request()) {
						$message = ucfirst("Forgot card request has been accepted");
						$is_success = TRUE;
					} else {
						$message = "Error into accepting forgot card request";
					}
				} else {
					$message = "method not";
				}
			//} else {
				//$message = $this->config->item("access_right_msg");
			//}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function delete_forgotcard_misspunch_request() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					
					if(!$is_admin){
						$check_already_approved = $this->forgot_card_miss_punch_m->checkAlreadyApprovedForgotCardForDelete();
						if(!$check_already_approved){
							$is_success = FALSE;
							$message = "You cannot delete a forgot card request that has already been approved";
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
							return;
						}

					}
					if ($this->forgot_card_miss_punch_m->delete_forgot_card_misspunch_request($_POST['type'])) {
						$message = ucfirst("Forgot card request has been deleted");
						$is_success = TRUE;
					} else {
						$message = "Error into removing forgot card request";
					}
				} else {
					$message = "method not found";
				}
			//} else {
				//$message = $this->config->item("access_right_msg");
			//}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function get_miss_punch_data() {

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$uacc_id = $_POST['uacc_id'];

			$this->db->select('*');
			$this->db->where('date', $date->format('Y-m-d'));
			$this->db->where('type', '2');
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('inout_forgot_mispunch');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
			}
			$this->auth->clear_messages();

			echo json_encode(array("is_success" => $is_success, "return_data" => $return_data));
			return;
		}
	}

	/**
	 * Returns both old entries (from in_out_time) and new requested entries
	 * (from inout_forgot_mispunch) for a given user and date, so that an
	 * approver can compare them side-by-side before accepting the mispunch request.
	 */
	public function get_mispunch_comparison_data() {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$raw_date = $this->input->post('date');
			$uacc_id  = $this->input->post('uacc_id');

			if (!$raw_date || !$uacc_id) {
				echo json_encode(array("is_success" => FALSE, "message" => "Invalid parameters"));
				exit;
			}

			// Clean the date - some separators might vary
			$re_date = str_replace(['/', '.'], '-', $raw_date);
			$formatted_date = date('Y-m-d', strtotime($re_date));

			// Fetch comparison data from model
			$comparison_data = $this->forgot_card_miss_punch_m->get_mispunch_comparison_data($formatted_date, $uacc_id);

			$is_success = TRUE;
			$this->auth->clear_messages();

			echo json_encode(array(
				"is_success"      => $is_success,
				"old_entries"     => $comparison_data['old_entries'],
				"new_entries"     => $comparison_data['new_entries'],
				"old_total_hours" => $comparison_data['old_total_hours'],
				"new_total_hours" => $comparison_data['new_total_hours']
			));
			exit;
		}
	}

	public function get_forgotcard_data() {

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$uacc_id = $_POST['uacc_id'];

			$this->db->select('*');
			$this->db->where('date', $date->format('Y-m-d'));
			$this->db->where('type', '1');
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('inout_forgot_mispunch');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
			}
			$this->auth->clear_messages();

			echo json_encode(array("is_success" => $is_success, "return_data" => $return_data));
			return;
		}
	}

	public function edit_misspunch() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					if(!$is_admin){
						$check_already_approved = $this->forgot_card_miss_punch_m->checkAlreadyApprovedMissPunch();
						if(!$check_already_approved){
							$is_success = FALSE;
							$message = "You cannot edit a miss-punch card request that has already been approved";
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
							return;
						}
					}
					if ($this->forgot_card_miss_punch_m->edit_misspunch()) {
						$message = ucfirst("Miss punch request has been updated");
						$is_success = TRUE;
					} else {
						$message = "Error into accepting miss punch request";
					}
				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function edit_forgotcard() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {

					if(!$is_admin){
						$check_already_approved = $this->forgot_card_miss_punch_m->checkAlreadyApprovedForgotCard();
						if(!$check_already_approved){
							$is_success = FALSE;
							$message = "You cannot edit a forgot card request that has already been approved";
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
							return;
						}
					}

					$date = DateTime::createFromFormat('d/m/Y', $this->input->post("edit_forgot_date"));
					$old_date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_forgot_old_date"));
					$current_date = new DateTime();

					$preference = get_preference_setting();
					$forgot_request_days = $preference['forgot_card_days'];
					$forgot_last_date = new DateTime();
					$forgot_last_date->sub(new DateInterval('P' . $forgot_request_days . 'D'));

					if ($date >= $current_date) {
						$message = "Date should be less than current date";
					} else {
						if ($old_date != $date) {
							if ($date < $forgot_last_date) {
								$message = "You can not send request after " . $forgot_request_days . " days of forgot card";
							} else {
								if ($this->forgot_card_miss_punch_m->forgotCardRequestExists($this->input->post("edit_forgot_date"), $this->input->post("edit_forgot_uacc_id"), $this->input->post("edit_forgot_old_date"))) {
									if ($this->forgot_card_miss_punch_m->edit_forgotcard()) {
										$message = ucfirst("Forgot card request has been updated");
										$is_success = TRUE;
									} else {
										$message = "Error into accepting forgot card request";
									}
								} else {
									$message = "Request for this date is already exists";
								}
							}
						} else {
							if ($this->forgot_card_miss_punch_m->edit_forgotcard()) {
								$message = ucfirst("Forgot card request has been updated");
								$is_success = TRUE;
							} else {
								$message = "Error into accepting forgot card request";
							}
						}
					}

				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function accept_user_hours_request(){
		$output_data = array();
		$cnt1 = $this->forgot_card_miss_punch_m->cnt1;
		
		$cnt_child = $cnt1["childs"];
		$cnt_key = "cnt_22_4_3";
		$child = $cnt_child[$cnt_key];
		
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($is_admin || ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]))) {
				if (isset($_POST) && !empty($_POST)) {
					

					// $hours_exist = check_existing_hours($_POST['date'], $_POST['uacc_id']);

					// if ($hours_exist && $_POST['monthly_hours_req']== 0) {
					// 	$message = "Hours are already logged for this date. Edit them through the Time Track module or delete the request.";
					// 	$is_success = FALSE; 
					// 	$show_popup = TRUE; 

					// } else {
						if ($this->forgot_card_miss_punch_m->accept_user_hours_request()) {
							$message = ucfirst("Time track request has been accepted");
							$is_success = TRUE;
						} else {
							$message = "Error into accepting time track request";
						}
					// }

				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "show_popup" => $show_popup));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// public function approve_user_hours_request(){
	// 	$output_data = array();
	// 	$cnt1 = $this->forgot_card_miss_punch_m->cnt1;
		
	// 	$cnt_child = $cnt1["childs"];
	// 	$cnt_key = "cnt_22_4_3";
	// 	$child = $cnt_child[$cnt_key];
		
	// 	$message = NULL;
	// 	$is_success = FALSE;

	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');

	// 		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 			if (isset($_POST) && !empty($_POST)) {

	// 					if ($this->forgot_card_miss_punch_m->approve_user_hours_request()) {
	// 						$message = ucfirst("Time track request has been updated");
	// 						$is_success = TRUE;
	// 					} else {
	// 						$message = "Error into accepting time track request";
	// 					}
					
	// 			} else {
	// 				$message = "method not found";
	// 			}
	// 		} else {
	// 			$message = $this->config->item("access_right_msg");
	// 		}
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "show_popup" => $show_popup));
	// 		return;
	// 	} else {
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }
	public function get_user_hours_data() {

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$uacc_id = $_POST['uacc_id'];

			$this->db->select('*');
 			$this->db->where('is_deleted', 0);
			$this->db->where('date', $date->format('Y-m-d'));
			
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('add_user_hours');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
			}
			$this->auth->clear_messages();

			echo json_encode(array("is_success" => $is_success, "return_data" => $return_data));
			return;
		}
	}

	public function edit_user_hours() {
		
		$output_data = array();
		$cnt1 = $this->forgot_card_miss_punch_m->cnt1;
		$cnt_child = $cnt1["childs"];
		$cnt_key = "cnt_22_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($is_admin || ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]))) {
				if (isset($_POST) && !empty($_POST)) {
					
					if ($this->forgot_card_miss_punch_m->edit_user_hours()) {
						$message = ucfirst("User hours request has been updated");
						$is_success = TRUE;
					} else {
						$message = "Error into accepting user hours request";
					}
				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function delete_user_hours_request() {
		$output_data = array();
		$cnt = $this->forgot_card_miss_punch_m->cnt1;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					if ($this->forgot_card_miss_punch_m->delete_user_hours_request()) {
						$message = ucfirst("User hours request has been deleted");
						$is_success = TRUE;
					} else {
						$message = "Error into removing user hours request";
					}
				} else {
					$message = "method not found";
				}
			//} else {
				//$message = $this->config->item("access_right_msg");
			//}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
}
