<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Approve_time_entries extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("Approve_time_entries_m");
		$this->load->helper('file');
		if (!($this->auth->is_privileged($this->Approve_time_entries_m->cnt1["privilege_key"], $this->Approve_time_entries_m->cnt1["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt1 = $this->Approve_time_entries_m->cnt1;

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

		$output_data["get_approve_time_track_list"] = array();

		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"]) ) {
			
			if (isset($_GET['department']) && !empty($_GET['department'])) {
				$department = $_GET['department'];
			}
			if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
				//$user_account = $_GET['user_account'];
				$user_account = ($_GET['user_account'] == 'All') ? '' : $_GET['user_account'];
			}

			$request_status = "0"; // Default to Pending
			if (isset($_GET['request_status']) && $_GET['request_status'] !== '') {
				$request_status = $_GET['request_status'];
			} elseif (isset($_GET['approved'])) {
				$request_status = $_GET['approved'];
			}

			if (isset($_GET['req_view_month']) && !empty($_GET['req_view_month'])) {
				$req_view_month = $_GET['req_view_month'];
			} else {
				$req_view_month = date("m-Y");
			}
			$tab = 1;
			if (isset($_GET['tab']) && !empty($_GET['tab'])) {
				$tab = $_GET['tab'];
			}

			if(isset($_GET['monthly_hours_req'] ) && !empty($_GET['monthly_hours_req'])) {
				$monthly_hours_req = $_GET['monthly_hours_req'];
			}
			$temp_req_view_month = DateTime::createFromFormat('m-Y', $req_view_month);
			$start_date = $temp_req_view_month->format("Y-m-01");
			$end_date = $temp_req_view_month->format("Y-m-t");
			

			// if (($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) || ($this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]))) {
			// 	$output_data = $this->Approve_time_entries_m->get_forgot_card_list($user_account, $department, $start_date, $end_date, $approved);
			// 	$output_data["get_miss_punch_list"] = $this->Approve_time_entries_m->get_miss_punch_list($user_account, $department, $start_date, $end_date, $approved);
			// } else {
			// 	$department = NULL;
			// 	//$user_account = $this->Approve_time_entries_m->current_user["uacc_id"];
			// 	$output_data = $this->Approve_time_entries_m->get_forgot_card_list($user_account, $department, $start_date, $end_date, $approved);
			// 	$output_data["get_miss_punch_list"] = $this->Approve_time_entries_m->get_miss_punch_list($user_account, $department, $start_date, $end_date, $approved);
			// }
			if(($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) || ($this->auth->is_privileged($child_update1["privilege_key"], $child_update1["privilege_require"]))) {
				$output_data["get_approve_time_track_list"] = $this->Approve_time_entries_m->get_approve_time_track_list($user_account, $department, $start_date, $end_date,$request_status,$monthly_hours_req, $tab);
			}else{
				$department = NULL;
				//$user_account = $this->Approve_time_entries_m->current_user["uacc_id"];
				$output_data["get_approve_time_track_list"] = $this->Approve_time_entries_m->get_approve_time_track_list($user_account, $department, $start_date, $end_date,$request_status,$monthly_hours_req, $tab);
			}

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
       
		$output_data["cnt_settings"] = array(
			"cnt1" => $cnt1,
			"cnt_child1" => $cnt_child1,
			"cnt_key1" => $cnt_key1,
			"child2" => $child2,
			"child3" => $child3,
			"child_update1" => $child_update1
		);
		$this->load->vars("active_menu_key", $cnt_key1);

		$output_data['req_view_month'] = $req_view_month;
		$output_data['user_account'] = $user_account;
		$output_data['department'] = $department;
		$output_data['less_avg_hour'] = $less_avg_hour;
		$output_data['approved'] = $request_status;
		$output_data['request_status'] = $request_status;
		$output_data['monthly_hours_req'] = $monthly_hours_req;
		$output_data['tab'] = $tab;

		$data['output_data'] = $output_data;
		$data['main_content'] = "approve_time_entries/index";
		$data['page_title'] = $child2["full_title"] . " - " . $this->Approve_time_entries_m->cnt1["full_title"];
		$this->load->view('templates/template', $data);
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

	public function add_min_hours() {

		$message = NULL;
		$is_success = FALSE;

		$cnt = $this->Approve_time_entries_m->cnt1;
		
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_4_2";
		$child = $cnt_child[$cnt_key];		

		if ($this->input->is_ajax_request()) {
			if ($_POST['selected_month'] == '') {
				header('Content-Type: application/json');
				$selected_user_id = $_POST['user_id'];
				$okay_model = $_POST['okay_model'];
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$hours_date = DateTime::createFromFormat('d/m/Y', $this->input->post("hours_date"));
				$selected_day =implode("-", array_reverse(explode("/", $this->input->post('hours_date'))));
				

				$current_user_id = $this->Approve_time_entries_m->current_user["uacc_id"];
				$validation_rules = array(
					array('field' => 'hours_date', 'label' => 'date', 'rules' => 'trim|required'),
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
					
					$list = $this->config->item("app_settings_7");
					$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

					$sql_select = array("leave_master.*", "user_accounts.uacc_id", "user_accounts.uacc_active");
					$where = "('$selected_day' BETWEEN leave_master.leav_start_date AND leave_master.leav_end_date)";
					$this->db->where($where);
					$this->db->where('leave_master.leav_is_delete', FALSE);
					$this->db->where('leave_master.leav_uacc_id', $selected_user_id);
					$this->db->where('leave_master.leav_status', $list[$pending_key]['key']);
					$this->db->where('user_accounts.uacc_active', TRUE);
					
					$this->db->from('leave_master leave_master');
					$this->db->join('user_accounts user_accounts', 'leave_master.leav_uacc_id = user_accounts.uacc_id', "inner");
					$sql_query = $this->db->get();
					
					$this->db->select("t1.id, t2.uacc_active");
					if (isset($type) && !empty($type)) {
						$this->db->where('t1.type', $type);
					}
					$this->db->where('t1.status', FALSE);
					$this->db->where('t2.uacc_active', TRUE);
					$this->db->where('t1.uacc_id', $selected_user_id);
					$this->db->where('t1.date', $selected_day);
					$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
					$this->db->from('inout_forgot_mispunch t1');
					$sql_query1 = $this->db->get();
					
					$this->db->select('*');
					$this->db->from('add_user_hours t1');
					$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
					$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
					$this->db->where('t1.uacc_id', $selected_user_id);
					$this->db->where('t1.is_deleted', FALSE);
					$this->db->where('t1.date', $selected_day);
					$sql_query2 = $this->db->get();
					
					if ($sql_query->num_rows() > 0 || $sql_query1->num_rows() > 0 || $sql_query2->num_rows() > 0) {
						echo json_encode(array("is_success" => false, "msg_string" => "User's leave, forgot card, mispunch or time track request is pending", "response" => ""));
						return;
					}else{
					
						$this->db->select('uacc_id');
						$this->db->from('in_out_time');
						$this->db->where('uacc_id', $selected_user_id);
						$this->db->where('date', $selected_day);
						$query = $this->db->get();
						
						$count = count($query->result());

						if ($count > 0) {
						        $message=ucfirst("Hours already logged for this selected date");
								$is_success = false;
								echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => ""));
								return;
											
						} else {
							// Allow add since no record found for the date
							$response = $this->Approve_time_entries_m->add_user_day_hours($this->input->post());
							if ($response) {
								$message = ucfirst("Successfully added hours for selected date");
								$is_success = true;
							}
							echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
							return;
							
						}

					}
				}else{
					$message = validation_errors();
					echo json_encode(array(
						"is_success" => FALSE,
						"msg_string" => $message,
						"response" => null
					));
					return;
				}
				
			} else {
			
			header('Content-Type: application/json');
			$current_user_id = $this->Approve_time_entries_m->current_user["uacc_id"];
			$selected_user_id = $_POST['user_id'];
			$selected_month = $_POST['selected_month'];
			$okay_model = $_POST['okay_model'];
			$generate_m = date('m', strtotime($selected_month));
			$generate_y = date('Y', strtotime($selected_month));
			$month_year = $month ."-". $year;
			$start_date_selected_month = date('Y-m-01', strtotime("$generate_y-$generate_m-01"));
			$end_date_selected_month = date('Y-m-t', strtotime("$generate_y-$generate_m-01"));

			$list = $this->config->item("app_settings_7");
			$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

			$sql_select = array("leave_master.*", "user_accounts.uacc_id", "user_accounts.uacc_active");
			$where = '(((year(leave_master.leav_start_date) <= ' . $generate_y . ' and month(leave_master.leav_start_date) <= ' . $generate_m . ') AND (year(leave_master.leav_end_date) >= ' . $generate_y . ' and month(leave_master.leav_end_date) >= ' . $generate_m . ')))';
			$this->db->where($where);
			$this->db->where('leave_master.leav_is_delete', FALSE);
			$this->db->where('leave_master.leav_uacc_id', $selected_user_id);
			$this->db->where('leave_master.leav_status', $list[$pending_key]['key']);
			$this->db->where('user_accounts.uacc_active', TRUE);
			$this->db->from('leave_master leave_master');
			$this->db->join('user_accounts user_accounts', 'leave_master.leav_uacc_id = user_accounts.uacc_id', "inner");
			$sql_query = $this->db->get();

			$this->db->select("t1.id", "t2.uacc_active");
			$this->db->where('month(t1.date)', $generate_m);
			$this->db->where('year(t1.date)', $generate_y);
			if (isset($type) && !empty($type)) {
				$this->db->where('t1.type', $type);
			}
			$this->db->where('t1.status', FALSE);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t1.uacc_id', $selected_user_id);
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
			$this->db->from('inout_forgot_mispunch t1');
			$sql_query1 = $this->db->get();

			$this->db->select('*');
			$this->db->from('add_user_hours t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
			$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
			$this->db->where('t1.uacc_id', $selected_user_id);
			$this->db->where('t1.is_deleted', FALSE);
			$this->db->where('t1.date >=',$start_date_selected_month);
			$this->db->where('t1.date <=',$end_date_selected_month);
			$this->db->where('t1.is_monthly_req',1);
			$sql_query2 = $this->db->get();

			$this->db->select('*');
			$this->db->from('add_user_hours t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
			$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
			$this->db->where('t1.uacc_id', $selected_user_id);
			$this->db->where('t1.is_deleted', FALSE);
			$this->db->where('t1.date >=',$start_date_selected_month);
			$this->db->where('t1.date <=',$end_date_selected_month);
			$sql_query3 = $this->db->get();

			if ($sql_query->num_rows() > 0 || $sql_query1->num_rows() > 0 ) {
				echo json_encode(array("is_success" => false, "msg_string" => "User's leave, forgot card or mispunch request is pending", "response" => ""));
				return;
			}
			if($sql_query2->num_rows() > 0){
				echo json_encode(array("is_success" => false, "msg_string" => "User's monthly time track request is pending", "response" => ""));
				return;
			}
			if($sql_query3->num_rows() > 0){
				echo json_encode(array("is_success" => false, "msg_string" => "User's daily time track request is pending", "response" => ""));
				return;
			}
			else{
				$selected_user_id = $_POST['user_id'];
				$selected_month = $_POST['selected_month'];
				$generate_m = date('m', strtotime($selected_month));
				$generate_y = date('Y', strtotime($selected_month));
				$month_year = $month ."-". $year;
				$start_date_selected_month = date('Y-m-01', strtotime("$generate_y-$generate_m-01"));
				$end_date_selected_month = date('Y-m-t', strtotime("$generate_y-$generate_m-01"));

				$this->db->select('uacc_id');
				$this->db->from(' add_user_hours');
				$this->db->where('uacc_id',$selected_user_id);
				$this->db->where('date >=', $start_date_selected_month);
				$this->db->where('date <=', $end_date_selected_month);
				$this->db->where('status', 1);
				$this->db->where('is_deleted', 0);
				$this->db->where('is_monthly_req',1);
				$query1 =$this->db->get();
				if($query1->num_rows() > 0){
					echo json_encode(array("is_success" => false, "msg_string" => "User's monthly time track has been already logged.", "response" => ""));
					return;
				}
				
				$this->db->select('uacc_id');
				$this->db->from(' in_out_time');
				$this->db->where('uacc_id',$selected_user_id);
				$this->db->where('date >=', $start_date_selected_month);
				$this->db->where('date <=', $end_date_selected_month);
				$query =$this->db->get();
				$count=count($query->result());
				
				if($count > 0){ 
					
					if($okay_model){
						$response =$this->Approve_time_entries_m->add_min_hours();
						if ($response) {
							$message = ucfirst("successfully replaced old data with new data");
							$is_success = TRUE;
						} 
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
						return;
					}else{
						echo json_encode(array("is_success" => false, "response" =>$count));
						return;
					}
					
				}else{
					$response =$this->Approve_time_entries_m->add_min_hours();

					if ($response) {
						$message = ucfirst("Request of add min hours has been sent successfully");
						$is_success = TRUE;
					} 
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
					return;
				}
			}
		}
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function accept_user_hours_request(){
		$output_data = array();
		$cnt1 = $this->Approve_time_entries_m->cnt1;
		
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
					
						if ($this->Approve_time_entries_m->accept_user_hours_request()) {
							$message = ucfirst("Time track request has been accepted");
							$is_success = TRUE;
						} else {
							$message = "Error into accepting time track request";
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

	public function get_user_hours_data() {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		$old_data = array();
		$old_total = '00:00:00';
		$new_total = '00:00:00';

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date_str = $_POST['date'];
			$date = DateTime::createFromFormat('d-m-Y', $date_str);
			$uacc_id = $_POST['uacc_id'];

			// Fetch New/Requested Data
			$this->db->select('*');
			// $this->db->where('is_deleted', 0);
			$this->db->where('date', $date->format('Y-m-d'));
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('add_user_hours');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
				
				$new_times = array_column($return_data, 'total_time');
				if (!empty($new_times)) {
					$new_total = sum_of_multiple_time($new_times);
				}
			}

			// Fetch Old/Existing Data
			$this->db->select('in_time, out_time, total_time');
			$this->db->where('date', $date->format('Y-m-d'));
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('in_out_time');
			$old_query = $this->db->get();
			if ($old_query->num_rows() > 0) {
				$old_data = $old_query->result_array();
				
				$old_times = array_column($old_data, 'total_time');
				if (!empty($old_times)) {
					$old_total = sum_of_multiple_time($old_times);
				}
			}

			$this->auth->clear_messages();

			echo json_encode(array(
				"is_success" => $is_success, 
				"return_data" => $return_data, 
				"old_data" => $old_data,
				"old_total" => $old_total,
				"new_total" => $new_total
			));
			return;
		}
	}

	public function edit_user_hours() {
		
		$output_data = array();
		$cnt1 = $this->Approve_time_entries_m->cnt1;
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
					
					if ($this->Approve_time_entries_m->edit_user_hours()) {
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
		$cnt = $this->Approve_time_entries_m->cnt1;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					if ($this->Approve_time_entries_m->delete_user_hours_request()) {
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

	public function bulk_accept_user_hours_request() {
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		$cnt1 = $this->Approve_time_entries_m->cnt1;
		$cnt_child = $cnt1["childs"];
		$cnt_key = "cnt_22_4_3";
		$child = $cnt_child[$cnt_key];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($is_admin || ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]))) {
				$items_json = $this->input->post('items');
				$monthly_hours_req = $this->input->post('monthly_hours_req');
				$items = json_decode($items_json, true);

				if (!empty($items) && is_array($items)) {
					$success_count = 0;
					$fail_count = 0;
					foreach ($items as $item) {
						$date = isset($item['date']) ? $item['date'] : null;
						$uacc_id = isset($item['uacc_id']) ? $item['uacc_id'] : null;
						if ($date && $uacc_id) {
							// Temporarily override POST for model
							$_POST['date'] = $date;
							$_POST['uacc_id'] = $uacc_id;
							$_POST['monthly_hours_req'] = $monthly_hours_req;
							if ($this->Approve_time_entries_m->accept_user_hours_request()) {
								$success_count++;
							} else {
								$fail_count++;
							}
						}
					}
					if ($success_count > 0) {
						$is_success = TRUE;
						$message = ucfirst("$success_count time track request(s) approved successfully.");
						if ($fail_count > 0) {
							$message .= " $fail_count request(s) failed.";
						}
					} else {
						$message = "Failed to approve the selected time track requests.";
					}
				} else {
					$message = "No items provided for bulk approval.";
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

	public function bulk_delete_user_hours_request() {
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$items_json = $this->input->post('items');
			$items = json_decode($items_json, true);

			if (!empty($items) && is_array($items)) {
				$success_count = 0;
				$fail_count = 0;
				foreach ($items as $item) {
					$date = isset($item['date']) ? $item['date'] : null;
					$uacc_id = isset($item['uacc_id']) ? $item['uacc_id'] : null;
					if ($date && $uacc_id) {
						$_POST['date'] = $date;
						$_POST['uacc_id'] = $uacc_id;
						if ($this->Approve_time_entries_m->delete_user_hours_request()) {
							$success_count++;
						} else {
							$fail_count++;
						}
					}
				}
				if ($success_count > 0) {
					$is_success = TRUE;
					$message = ucfirst("$success_count time track request(s) deleted successfully.");
					if ($fail_count > 0) {
						$message .= " $fail_count request(s) failed.";
					}
				} else {
					$message = "Failed to delete the selected time track requests.";
				}
			} else {
				$message = "No items provided for bulk deletion.";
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
