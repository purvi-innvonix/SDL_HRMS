<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Approve_time_entries_m extends CI_Model {

	public function __construct() {
	
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->recursion_forgotcard_user_list = array();

		$this->cnt_key1 = "cnt_22_4";
		$this->cnt1 = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key1];
		$this->child1 = $this->cnt1["childs"];

	}

	function sum_the_time($time1, $time2) {
		$times = array($time1, $time2);
		$seconds = 0;
		foreach ($times as $time)
		{
			list($hour,$minute,$second) = explode(':', $time);
			$seconds += $hour*3600;
			$seconds += $minute*60;
			$seconds += $second;
		}
		$hours = floor($seconds/3600);
		$seconds -= $hours*3600;
		$minutes  = floor($seconds/60);
		$seconds -= $minutes*60;
		// return "{$hours}:{$minutes}:{$seconds}";
		return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
	}

	public function get_approve_time_track_list($user_account = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $approved = NULL,$is_monthly_req = NULL, $target_tab = NULL) {
		/**** Add Block in this perticullar user*/
		$matchUserId = array();
		$id = array();
		$get_user_account = array();
		$get_user_account = array($user_account);
		$return_data = array();
		$this->recursion_time_track_list = array();
		
		//Get admin id
		$admin_id = get_admin_id();

		$user_id = $this->current_user["uacc_id"];
	
		//if (($user_id == $this->config->item('site_admin')) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {
		if (($user_id == $admin_id) || ($this->auth->is_privileged($this->cnt1["privilege_key"], $this->load->get_var("can_update"))) || ($this->auth->is_privileged($this->cnt1["privilege_key"], $this->load->get_var("can_add")))) {	
    
			if ($user_id == $admin_id) {
				$this->db->select("t1.uacc_id");
				$this->db->from("user_accounts t1");
				$sql_query_set = $this->db->get();

				if ($sql_query_set->num_rows() > 0) {
					$sql_query_result = $sql_query_set->result_array();

					foreach ($sql_query_result as $key => $value) {
						$temp_user_id = $value['uacc_id'];
						array_push($this->recursion_time_track_list, $temp_user_id);
					}
				}
				$id = $this->recursion_time_track_list;
			} else {
			
				// $this->db->select("t1.uacc_id");
				// $this->db->from("user_accounts t1");
				// $this->db->join("user_accounts_extrainfo t2", "t2.uacc_id = t1.uacc_id", "left");
				// $this->db->where("t2.uacc_ext_report_to_uacc_fk", $user_id);
				// $sql_query_set = $this->db->get();
				// // echo $this->db->last_query();die;

				// if ($sql_query_set->num_rows() > 0) {
				// 	$sql_query_result = $sql_query_set->result_array();
				// 	foreach ($sql_query_result as $key => $value) {
				// 		$temp_user_id = $value['uacc_id'];
				// 		array_push($this->recursion_time_track_list, $temp_user_id);
				// 	}
				// }
		

				$this->db->select("DISTINCT(uacc_id)");
				$this->db->from("add_user_hours");
				$this->db->where("added_by", $user_id);
				$this->db->where("added_by !=", $admin_id);
				$sql_query_set = $this->db->get();

				if ($sql_query_set->num_rows() > 0) {
					$sql_query_result = $sql_query_set->result_array();

					foreach ($sql_query_result as $key => $value) {
						$temp_user_id = $value['uacc_id'];
						array_push($this->recursion_time_track_list, $temp_user_id);
					}
				}
				array_push($this->recursion_time_track_list, $user_id);
				$id = $this->get_recursion_time_track_list($user_id);
			}

		}else {	
			array_push($this->recursion_time_track_list, $user_id);
			$id = $this->get_recursion_time_track_list($user_id);
			
		}
		$matchUserId = array_intersect($id, $get_user_account);
		

		$sql_select = array(
			't1.hrm_card_id',
			"CONCAT_WS(' ', t1.first_name, t1.last_name) AS user_name",
			"t2.*",
			"CONCAT_WS(' ', t4.first_name, t4.last_name) AS approved_by_name",
			"CONCAT_WS(' ', t5.first_name, t5.last_name) AS added_by_name",
			"CONCAT_WS(' ', t6.first_name, t6.last_name) AS rejected_by_name"
		);

		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->join('add_user_hours t2', 't1.uacc_id = t2.uacc_id', 'left');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', 'inner');
		$this->db->join('user_accounts t4', 't4.uacc_id = t2.approved_by', 'left');
		$this->db->join('user_accounts t5', 't5.uacc_id = t2.added_by', 'left'); 
		$this->db->join('user_accounts t6', 't6.uacc_id = t2.rejected_by', 'left'); 
		$this->db->where('t1.uacc_active', TRUE);
		
		if ($target_tab == 1) {
			$this->db->where('t2.is_entry_edited', NULL);
			$this->db->where('t2.is_deleted', 0);
		} elseif ($target_tab == 2) {
			$this->db->where('t2.is_entry_edited', 1);
		}

		// Status filter (Approved/Rejected)
		if (isset($approved) && (!empty($approved) || $approved === '0')) {
			if ($approved == 1) { // Approved
				$this->db->where('t2.status', 1);
				$this->db->where('t2.is_deleted', 0);
			} elseif ($approved == 2) { // Rejected
				$this->db->where('t2.is_deleted', 1);
			} elseif ($approved === '0') { // Pending
				$this->db->group_start();
					$this->db->where('t2.status', 0);
					$this->db->or_where('t2.status IS NULL', null, false);
				$this->db->group_end();
				$this->db->where('t2.is_deleted', 0);
			}
		}

		// Date filters
		if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
			$this->db->where('t2.date >=', $req_view_from_date);
		}
		if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
			$this->db->where('t2.date <=', $req_view_to_date);
		}

		// User filters
		if(!empty($matchUserId)){
			$this->db->where_in('t1.uacc_id', $matchUserId);
		}else{
			if (isset($user_account) && !is_null($user_account)) {
				$this->db->where_in('t2.uacc_id', $user_account);
			}
		}
		// if (!empty($matchUserId)) {
		// 	$this->db->where_in('t1.uacc_id', $matchUserId);
		// } 
		// elseif (isset($id) && !is_null($id)) {
		// 	$this->db->where_in('t1.uacc_id', $id);
		// }
	
		// Department filter
		if (isset($department) && !is_null($department)) {
			$this->db->where('t3.uacc_ext_dept_id', $department);
		}

		// Privilege checks based on status
		if ($user_id != $admin_id) {
			if (isset($approved) && $approved == 1) { // Approved privilege check
				$this->db->group_start();
					$this->db->where('t2.uacc_id', $user_id);
					$this->db->or_where('t2.approved_by', $user_id);
					$this->db->or_where('t2.added_by', $user_id);
					// $this->db->or_where_in('t2.added_by', $id);
					// $this->db->or_where_in('t2.uacc_id', $id);	
				$this->db->group_end();
			} elseif (isset($approved)) {
				if ($approved === '0') { // Specifically Pending item access
					$this->db->where('t2.approved_by', NULL);
					$this->db->where('t2.approved_date', NULL);
				}
				// All privilege check (uacc_id = user_id OR added_by = user_id OR added_by is in subordinate list OR approved_by = user_id)
				$this->db->group_start();
					$this->db->where("t2.uacc_id", $user_id); 
					$this->db->or_where("t2.added_by", $user_id);
					$this->db->or_where("t2.approved_by", $user_id);
					$this->db->or_where_in("t2.added_by", $id);
					// $this->db->or_where_in("t2.uacc_id", $id);
				$this->db->group_end();
			}
		}

		// Monthly request
		if (isset($is_monthly_req) && $is_monthly_req == 1) {
			$this->db->where('t2.is_monthly_req', 1);
			$this->db->group_by('t1.uacc_id'); // merge multiple rows per user
		} else {
			$this->db->where('t2.is_monthly_req', 0);
		}

		// Sorting
		$this->db->order_by('t2.date', 'desc');
		$this->db->order_by('t2.first_in_time', 'asc');

		$sql_query = $this->db->get();
	
		if ($sql_query && $sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		
		return $return_data;
	}

	public function get_recursion_time_track_list($id = NULL) {
		// if (isset($id) && !empty($id)) {
		// 	$this->db->select("t1.uacc_id");
		// 	$this->db->from("user_accounts t1");
		// 	$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		// 	$this->db->where('t1.uacc_active', TRUE);
		// 	$this->db->where('t2.uacc_ext_report_to_uacc_fk', $id);
		// 	$sql_query_set = $this->db->get();
		// 	if ($sql_query_set->num_rows() > 0) {
		// 		$sql_query_result = $sql_query_set->result_array();
		// 		foreach ($sql_query_result as $key => $value) {
		// 			$temp_user_id = $value['uacc_id'];
		// 			array_push($this->recursion_forgotcard_user_list, $temp_user_id);
		// 			if ($id == $temp_user_id) {
		// 				continue;
		// 			}
		// 			$this->get_recursion_forgotcard_user_list($temp_user_id);
		// 		}
		// 	}
		// }
		
		if (isset($id) && !empty($id)) {
			
			$this->db->distinct();
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts_extrainfo AS t2");
			$this->db->join("user_accounts AS t1", "t2.uacc_id = t1.uacc_id", "inner");
			$this->db->where("t1.uacc_active", 1);
			$this->db->where("t1.uacc_id", $id); 
			$this->db->or_where("t2.uacc_ext_report_to_uacc_fk", $id); 
			
			$sql_query_set = $this->db->get();
			
			if ($sql_query_set && $sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				
				foreach ($sql_query_result as $key => $value) {
					
					$temp_user_id = $value['uacc_id'];
					
					array_push($this->recursion_time_track_list, $temp_user_id);
					if ($id == $temp_user_id) {
						continue;
					}
					$this->get_recursion_time_track_list($temp_user_id);
					
				}
			}
		}
	
		return $this->recursion_time_track_list;
	}

	public function add_user_day_hours() {
		
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d/m/Y', $this->input->post("hours_date"))->format("Y-m-d");

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			
			foreach ($_POST['in_out'] as $value) {
				
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$data = array(
					"uacc_id" => $_POST['user_id'],
					"date" => $date,
					"first_in_time" => $value['in'],
					"last_out_time" => $value['out'],
					"total_time" => $total,
					"added_by" => $this->current_user["uacc_id"],
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					'is_entry_edited_reason' => $this->input->post('reason'),
				);
				$this->db->insert("add_user_hours", $data);
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function accept_user_hours_request() {

		// Convert date from d-m-Y to Y-m-d
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$uacc_id = $this->input->post("uacc_id");

		$this->db->trans_begin();
		$current_uaccid = $this->current_user["uacc_id"];
		$return_value = FALSE;

		// Check if this request is monthly
		$this->db->select('is_monthly_req');
		$this->db->from('add_user_hours');
		$this->db->where('uacc_id', $uacc_id);
		$this->db->where('date', $date);
		// $this->db->where('is_deleted', 0);	
		$is_monthly_req_row = $this->db->get()->row_array();
		$is_monthly_req = isset($is_monthly_req_row['is_monthly_req']) ? $is_monthly_req_row['is_monthly_req'] : 0;

		if ($is_monthly_req == 1) {
			$month_start = date('Y-m-01', strtotime($date));
			$month_end = date('Y-m-t', strtotime($date));
		}
		$this->db->where('date', $date);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->delete('in_out_time');
		//  Fetch all rows to insert into in_out_time
		$this->db->select('t1.uacc_id, t1.hrm_card_id, t2.*');
		$this->db->from('user_accounts t1');
		$this->db->join('add_user_hours t2', 't1.uacc_id = t2.uacc_id', 'left');
		$this->db->where('t2.uacc_id', $uacc_id);
		// $this->db->where('t2.is_deleted', 0);
		// $this->db->where('(t2.status IS NULL OR t2.status = 0)', NULL, FALSE);

		if ($is_monthly_req == 1) {
			$this->db->where('t2.date >=', $month_start);
			$this->db->where('t2.date <=', $month_end);
		} else {
			$this->db->where('t2.date', $date);
		}

		$this->db->order_by('t2.first_in_time', 'asc');
		$sql_query = $this->db->get();

		if ($sql_query && $sql_query->num_rows() > 0) {

			$return_data = $sql_query->result_array();

			// If monthly approval, delete once for the whole month
			if ($is_monthly_req == 1 && !empty($return_data)) {
				$this->db->where('uacc_id', $return_data[0]['uacc_id']);
				$this->db->where('date >=', $month_start);
				$this->db->where('date <=', $month_end);
				$this->db->delete('in_out_time');
			}

			foreach ($return_data as $value) {

				if ($is_monthly_req != 1) {
					// DAILY APPROVAL → remove only for this request
					$this->db->where('reference_id', $value['id']);
					$this->db->delete('in_out_time');
				}

				// Insert fresh record
				$row = [
					'uacc_id'      => $value['uacc_id'],
					'hrm_card_id'  => $value['hrm_card_id'],
					'date'         => $value['date'],
					'in_time'      => $value['first_in_time'],
					'out_time'     => $value['last_out_time'],
					'total_time'   => $value['total_time'],
					'status'       => TRUE,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					'reference_id' => $value['id']
				];

				$this->db->insert("in_out_time", $row);
			}





		}

		//  Update add_user_hours for all relevant rows
		$update_data = [
			"status" => TRUE,
			"is_deleted" => 0,
			"rejected_by" => NULL,
			"rejected_date" => NULL,
			"updated_date" => date("Y-m-d H:i:s"),
			"approved_date" => date("Y-m-d H:i:s"),
			'approved_by' => $current_uaccid
		];

		$this->db->where('uacc_id', $uacc_id);
		if ($is_monthly_req == 1) {
			$this->db->where('date >=', $month_start);
			$this->db->where('date <=', $month_end);
		} else {
			$this->db->where('date', $date);
		}
		$this->db->update('add_user_hours', $update_data);

		// Commit or rollback transaction
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		
		return $return_value;
	}

	public function edit_user_hours() {
		
		$old_date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_user_hours_date"));
		$date = $old_date->format('Y-m-d');
        $user_id= $this->current_user["uacc_id"];
		$uacc_id = $this->input->post("edit_uacc_id");
		$in_out = $this->input->post("in_out");
		$this->db->trans_begin();
		$return_value = FALSE;
		$status = FALSE;
		$hrm_card_id = NULL;

		$where_cond = ['date' => $old_date->format('Y-m-d'), 'uacc_id' => $uacc_id];
		$this->db->where($where_cond);
		$this->db->from('add_user_hours');
		$sql_query = $this->db->get();
	
		if ($sql_query->num_rows() > 0) {
			$result = $sql_query->result_array();
			if ($result[0]['status'] == 1) {
				$status = TRUE;
			}
		}
		$this->db->where($where_cond);
		$this->db->delete('add_user_hours');

		if ($status) {
			$where_cond1 = ['date' => $old_date->format('Y-m-d'), 'uacc_id' => $uacc_id];
			$this->db->where($where_cond1);
			$this->db->from('in_out_time');
			$inout_sql_query = $this->db->get();
			if ($inout_sql_query->num_rows() > 0) {
				$inout_result = $inout_sql_query->result_array();
				$hrm_card_id = $inout_result[0]['hrm_card_id'];
			}

			// Delete old in out time
			$this->db->where($where_cond1);
			$this->db->delete('in_out_time');
		}

		foreach ($in_out as $value) {
			$In_Out_Time = new DateTime($date . $value['out']);
			$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));

			$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
			// Add new in out time request
			$row = [
				'uacc_id' => $uacc_id,
				'date' => $date,
				'first_in_time' => $value['in'],
				'last_out_time' => $value['out'],
				'total_time' => $total,
				'status' => $status,
				'added_by' => $user_id,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				'updated_by' => $user_id,
			];
			$this->db->insert("add_user_hours", $row);

			if ($status) {
				// Add new in out time
				$row = [
					'uacc_id' => $uacc_id,
					'hrm_card_id' => $hrm_card_id,
					'date' => $date,
					'in_time' => $value['in'],
					'out_time' => $value['out'],
					'total_time' => $total,
					'status' => TRUE,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
				];
				$this->db->insert("in_out_time", $row);
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
	
		return $return_value;
	}

	public function delete_user_hours_request() {
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$uacc_id = $this->input->post("uacc_id");

		$this->db->trans_begin();
		$return_value = FALSE;

		// Check if this request is monthly
		$this->db->select('is_monthly_req');
		$this->db->from('add_user_hours');
		$this->db->where('uacc_id', $uacc_id);
		$this->db->where('date', $date);
		$is_monthly_req_row = $this->db->get()->row_array();
		$is_monthly_req = isset($is_monthly_req_row['is_monthly_req']) ? $is_monthly_req_row['is_monthly_req'] : 0;

		if ($is_monthly_req == 1) {
			$month_start = date('Y-m-01', strtotime($date));
			$month_end   = date('Y-m-t', strtotime($date));
		}

		// Fetch all rows for deletion
		$this->db->select('*');
		$this->db->from('add_user_hours');
		$this->db->where('uacc_id', $uacc_id);
		if ($is_monthly_req == 1) {
			$this->db->where('date >=', $month_start);
			$this->db->where('date <=', $month_end);
		} else {
			$this->db->where('date', $date);
		}

		$query = $this->db->get();

		if ($query && $query->num_rows() > 0) {
			$rows = $query->result_array();

			foreach ($rows as $row) {
				// Delete each row date-wise
				$this->db->where('id', $row['id']); // using primary key 'id'
				$this->db->update('add_user_hours', [
					'status' => 2,
					'is_deleted' => 1,
					'rejected_by' => $this->auth->get_user_id(),
					'rejected_date' => date("Y-m-d H:i:s")
				]);
			}
		}

		// Commit or rollback transaction
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error in deleting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}

		return $return_value;
	}

	public function add_min_hours() {
		$this->db->trans_begin();
		    $user_id = $this->current_user["uacc_id"];
			$selected_user_id = $_POST['user_id'];
			$selected_month = $_POST['selected_month'];
			$month = date('m', strtotime($selected_month));
			$year = date('Y', strtotime($selected_month));
			$okay_model = $_POST['okay_model'];
			$start_date_selected_month = date('Y-m-01', strtotime("$year-$month-01"));
			$end_date_selected_month = date('Y-m-t', strtotime("$year-$month-01"));
			$month_year = $month ."-". $year;
			$setting_average_hours = getDayHoursSetting();
			$average_month_hours=$setting_average_hours->average_month_hours;
			$average_saturday_hours = $setting_average_hours->average_day_hours;
			$average_halfday_hours = $setting_average_hours->average_halfday_hours;

			$get_working_days = get_working_days($month_year); //get woerking days in months
			$get_holiday=get_holiday_list($start_date_selected_month, $end_date_selected_month);
			$lastSaturday_holiday=	$get_holiday[0]['hldm_date'];
			$lastSaturday = null;
			foreach (array_reverse($get_working_days) as $workingDay) {
				$dayOfWeek = date('N', strtotime($workingDay));
				if ($dayOfWeek == 6) { // 6 = Saturday
					$lastSaturday = $workingDay;
					break;
				}
			}
			$isHoliday = false;  // Flag to indicate if it is a holiday
			// Check if the last Saturday is a holiday
			if ($lastSaturday === $lastSaturday_holiday) {
				$isHoliday = true;
			}
			if($isHoliday){
				$key = array_search($lastSaturday, $get_working_days);  // Find the key of the last Saturday
				
					if ($key !== false) {
						unset($get_working_days[$key]);  // Remove the last Saturday from the array
					}
			}	
			$half_day_leave = get_half_day_leaves($selected_user_id,$selected_month);
			$get_leave_dates= getLeaveDates($selected_user_id,$start_date_selected_month,$end_date_selected_month);
			foreach ($get_leave_dates as $leave_key => $leave) {
					foreach($half_day_leave as $half_leave){
						if($half_leave['leav_start_date'] ==  $leave['leav_start_date']){
							unset($get_leave_dates[$leave_key]);
						}
					}
			}
			
			foreach ($get_leave_dates as $leave_key => $leave) {

				$start = strtotime(substr($leave['leav_start_date'], 0, 10));
				$s_date = date('Y-m-d', $start);
				$end = strtotime(substr($leave['leav_end_date'], 0, 10));
				$e_date = date('Y-m-d', $end);

				for ($current = $start; $current <= $end; $current = strtotime('+1 day', $current)) {
					$currentDate = date('Y-m-d', $current);
					if (($key = array_search($currentDate, $get_working_days)) !== false) {
						unset($get_working_days[$key]);
					}
				}
				$get_working_days = array_values($get_working_days);
			}
		$half_day_leave = get_half_day_leaves($selected_user_id,$selected_month);
				$get_present_days=$get_working_days;
				$total_day_each_date = array();
				foreach ($get_present_days as $key => $value) {
					if($lastSaturday == $value){
						array_push($total_day_each_date[$value]);
						$total_day_each_date[$value] = $average_saturday_hours;
					} else {
						array_push($total_day_each_date[$value]);
						$total_day_each_date[$value] = $average_month_hours;
					}
					foreach ($half_day_leave as $key_half_day => $date) {
						
						$formattedDate = date('Y-m-d', strtotime($date['leav_start_date']));
						if($formattedDate == date('Y-m-d', strtotime($value))){

							array_push($total_day_each_date[$value]);
							$total_day_each_date[$value] = $average_halfday_hours;
							
						}
					}
							
				}

				if($okay_model == 1){
						$this->db->where('date >=',$start_date_selected_month);
						$this->db->where('date <=',$end_date_selected_month);
						$this->db->where('uacc_id', $selected_user_id);
						$this->db->delete('add_user_hours');
				}
				// Iterate over the total_day_each_date array with inout_time and inout_forgot_mispunch table to insert data 
				foreach ($total_day_each_date as $key => $value) {
					
					$startTime = '10:00';
			
					$total_halfday_hours = $this->addHours($startTime, $average_halfday_hours);
					$total_saturday_hours = $this->addHours($startTime, $average_saturday_hours);
					$total_month_hours = $this->addHours($startTime, $average_month_hours);
					// $this->db->select('*');
					// $this->db->from('in_out_time');
					// $this->db->where('date >=',$start_date_selected_month);
					// $this->db->where('date <=',$end_date_selected_month);
					// $this->db->where('uacc_id', $selected_user_id);
					// $query = $this->db->get();
				
					$this->db->select('hrm_card_id');
					$this->db->from('user_accounts');
					$this->db->where('uacc_id',$selected_user_id);
					$result = $this->db->get();
					$hrm_card_id =$result->result();
				
					if($okay_model == 1)
					{
				
						if($value == '04:30:00')
						{
							$newData = array(
								'first_in_time' => $startTime,
								'last_out_time' =>$total_halfday_hours,
								'total_time'=>$average_halfday_hours,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);
						}
						elseif($value == '07:00:00')
						{
							$newData = array(
								'first_in_time' =>$startTime,
								'last_out_time' =>$total_saturday_hours,
								'total_time'=>$average_saturday_hours ,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);
						}
						else
						{
							$newData = array(
								'first_in_time' => $startTime,
								'last_out_time' =>$total_month_hours,
								'total_time'=>$average_month_hours,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);
						}
							// $this->db->where('date >=',$start_date_selected_month);
							// $this->db->where('date <=',$end_date_selected_month);
							// $this->db->where('uacc_id', $selected_user_id);
							$this->db->insert('add_user_hours', $newData);
					} else {	
						if($value == '04:30:00')
						{
							$newData = array(
								'first_in_time' =>$startTime,
								'last_out_time' =>$total_halfday_hours,
								'total_time'=>$average_halfday_hours,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);

						}elseif($value == '07:00:00')
						{
							$newData = array(
								'first_in_time' => $startTime,
								'last_out_time' =>$total_saturday_hours,
								'total_time'=>$average_saturday_hours,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);
						}else
						{
							$newData = array(
								'first_in_time' =>$startTime,
								'last_out_time' => $total_month_hours,
								'total_time'=>$average_month_hours,
								'date'=>$key,
								'uacc_id'=>$selected_user_id,
								'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
								"status" => FALSE,
								'is_monthly_req'=>1,
								"added_by"=>$user_id,
								'created_date' => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
								'is_entry_edited_reason' => $this->input->post('reason'),
							);
						}
						$this->db->insert('add_user_hours', $newData);
					}
				}
				
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function addHours($startTime, $hours)
	{
		[$h, $m] = explode(':', $hours);
	
		return date(
			'H:i',
			strtotime($startTime) + ($h * 3600) + ($m * 60)
		);
	}

	public function check_existing_hours(){
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");

		$uacc_id = $_POST['uacc_id'];

		$this->db->select('id'); 
		$this->db->from('in_out_time');
		$this->db->where('uacc_id', $uacc_id);
		$this->db->where('date', $date);
		$this->db->where('status', 1); 

		$query = $this->db->get();

		return $query->num_rows() > 0;

	}

	// public function approve_user_hours_request() {
	// 	$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
	// 	$uacc_id = $this->input->post("uacc_id");
	// 	$this->db->trans_begin();
	// 	$return_value = FALSE;

	// 	$current_uaccid = $this->current_user["uacc_id"];

	// 	// Get entries to approve
	// 	$this->db->select('t1.uacc_id, t1.hrm_card_id, t2.*');
	// 	$this->db->from('user_accounts t1');
	// 	$this->db->join('add_user_hours t2', 't1.uacc_id = t2.uacc_id', 'inner');
	// 	$this->db->where('t2.date', $date);
	// 	$this->db->where('t2.uacc_id', $uacc_id);
	// 	$this->db->group_start();
	// 	$this->db->where('t2.status IS NULL', null, false);
	// 	$this->db->or_where('t2.status', 0);
	// 	$this->db->group_end();
	// 	$this->db->order_by('t2.first_in_time', 'ASC');
	// 	$sql_query = $this->db->get();

	// 	if ($sql_query->num_rows() > 0) {
	// 		$return_data = $sql_query->result_array();

	// 		$this->db->where('uacc_id', $uacc_id);
	// 		$this->db->where('date', $date);
	// 		$this->db->delete('in_out_time');

	// 		foreach ($return_data as $value) {
	// 			// Insert all approved entries
	// 			$row = [
	// 				'uacc_id'       => $value['uacc_id'],
	// 				'hrm_card_id'   => $value['hrm_card_id'],
	// 				'date'          => $value['date'],
	// 				'in_time'       => $value['first_in_time'],
	// 				'out_time'      => $value['last_out_time'],
	// 				'total_time'    => $value['total_time'],
	// 				'status'        => 1,
	// 				'created_date'  => date("Y-m-d H:i:s"),
	// 				'updated_date'  => date("Y-m-d H:i:s"),
	// 				'reference_id'  => $value['id']
	// 			];
	// 			$this->db->insert("in_out_time", $row);
	// 		}
	// 	}

	// 	// Update status in add_user_hours table for approved entries
	// 	$data = [
	// 		"status" => 1,
	// 		"updated_date" => date("Y-m-d H:i:s"),
	// 		"approved_date" => date("Y-m-d H:i:s"),
	// 		"approved_by" => $current_uaccid
	// 	];
	// 	$this->db->where('date', $date);
	// 	$this->db->where('uacc_id', $uacc_id);
	// 	$this->db->update('add_user_hours', $data);

	// 	// Final transaction check
	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error while updating data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}

	// 	return $return_value;
	// }

	

	public function checkReportingUser($userId){
		$current_uaccid = $this->current_user["uacc_id"];
		$recursiveUser = $this->get_recursion_forgotcard_user_list($current_uaccid);
	
		// Make sure recursiveUser is an array
		if (!is_array($recursiveUser)) {
			return false;
		}
	
		// Check if userId exists in recursiveUser list
		if (in_array($userId, $recursiveUser)) {
			return true;   // user is in recursive list
		} else {
			return false;  // not in recursive list
		}
	}
	


}
