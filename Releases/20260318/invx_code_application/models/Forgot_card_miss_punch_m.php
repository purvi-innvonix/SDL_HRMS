<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Forgot_card_miss_punch_m extends CI_Model {

	public function __construct() {
	
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->recursion_forgotcard_user_list = array();
		
		$this->cnt_key = "cnt_22_2";
		$this->cnt = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

		$this->cnt_key1 = "cnt_22_4";
		$this->cnt1 = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key1];
		$this->child1 = $this->cnt1["childs"];

	}

	public function get_mispunch_comparison_data($formatted_date, $uacc_id) {
		$old_entries = array();
		$new_entries = array();
		$old_times_to_sum = array();
		$new_times_to_sum = array();

		// --- Old Entries: from in_out_time ---
		$this->db->select('in_time, out_time, total_time');
		$this->db->where('date', $formatted_date);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->order_by('in_time', 'ASC');
		$this->db->from('in_out_time');
		$old_query = $this->db->get();
		if ($old_query && $old_query->num_rows() > 0) {
			$old_entries = $old_query->result_array();
			foreach ($old_entries as $entry) {
				if ($entry['total_time']) $old_times_to_sum[] = $entry['total_time'];
			}
		}

		// --- New Entries: from inout_forgot_mispunch (type=2, status=0 = pending mispunch) ---
		$this->db->select('in_time, out_time, total_time');
		$this->db->where('date', $formatted_date);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->where('type', 2);
		$this->db->where('status', 0);
		$this->db->order_by('in_time', 'ASC');
		$this->db->from('inout_forgot_mispunch');
		$new_query = $this->db->get();
		if ($new_query && $new_query->num_rows() > 0) {
			$new_entries = $new_query->result_array();
			foreach ($new_entries as $entry) {
				if ($entry['total_time']) $new_times_to_sum[] = $entry['total_time'];
			}
		}

		$old_total = !empty($old_times_to_sum) ? sum_of_multiple_time($old_times_to_sum) : '00:00:00';
		$new_total = !empty($new_times_to_sum) ? sum_of_multiple_time($new_times_to_sum) : '00:00:00';

		return array(
			"old_entries"     => $old_entries,
			"new_entries"     => $new_entries,
			"old_total_hours" => $old_total,
			"new_total_hours" => $new_total
		);
	}

	/***Add This fun */
	public function get_recursion_forgotcard_user_list($id = NULL) {
		if (isset($id) && !empty($id)) {
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
			$this->db->where('t1.uacc_active', TRUE);
			$this->db->where('t2.uacc_ext_report_to_uacc_fk', $id);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_forgotcard_user_list, $temp_user_id);
					if ($id == $temp_user_id) {
						continue;
					}
					$this->get_recursion_forgotcard_user_list($temp_user_id);
				}
			}
		}
		return $this->recursion_forgotcard_user_list;
	}
	/*** End  */

	public function get_forgot_card_list($user_account = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $approved = false) {
		/**** Add Block in this perticullar user*/
		$matchUserId = array();
		$id = array();
		$get_user_account = array();
		$get_user_account = array($user_account); /**Store get user id */
		
		$return_data = array();
		$this->recursion_forgotcard_user_list = array();
		//Get admin id
		$admin_id = get_admin_id();
	
		$user_id = $this->current_user["uacc_id"];
	
		//if (($user_id == $this->config->item('site_admin')) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {
		if (($user_id == $admin_id) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {	
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			//$this->db->where('t1.uacc_active', TRUE);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_forgotcard_user_list, $temp_user_id);
				}
			}
			$id = $this->recursion_forgotcard_user_list;
		} else {
			array_push($this->recursion_forgotcard_user_list, $user_id);
			$id = $this->get_recursion_forgotcard_user_list($user_id);
		}
		
		$matchUserId = array_intersect($id, $get_user_account); /**Match get user id */ 
	
		$return_data['users'] = get_user_active_short_list(null, null, null, $id);
		/**** End Add Block in this perticullar user*/
	
		
		$sql_select = array('t1.hrm_card_id', "CONCAT_WS(' ',t1.first_name,t1.last_name)  AS user_name", "t2.*" , "CONCAT_WS(' ', t4.first_name, t4.last_name) AS approved_by_name");
		$this->db->select($sql_select);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.hrm_card_id !=', null);
		$this->db->where('t2.type', 1);
	
		if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
			$this->db->where('t2.date >=', $req_view_from_date);
		}
		if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
			$this->db->where('t2.date <=', $req_view_to_date);
		}
		if(!empty($matchUserId)){
			$this->db->where_in('t1.uacc_id', $matchUserId);
		}else{
			if (isset($id) && !is_null($id)) {
				$this->db->where_in('t1.uacc_id', $id);
			}
		}
		if (isset($department) && !is_null($department)) {
			$this->db->where('t3.uacc_ext_dept_id', $department);
		}
		if (isset($approved) && !is_null($approved) && ($approved == TRUE)) {
			$this->db->where('t2.status', true);
		} else {
			$this->db->where('t2.status', False);
		}
	
		$this->db->order_by('t2.date', 'desc');
		$this->db->order_by('t2.in_time', 'asc');
		$this->db->from('user_accounts t1');
		$this->db->join('inout_forgot_mispunch t2', 't1.uacc_id = t2.uacc_id', "left join");
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('user_accounts t4', 't4.uacc_id = t2.approved_by', 'left');
	
		$sql_query = $this->db->get();
		
		if ($sql_query && $sql_query->num_rows() > 0) {
			$return_data['get_forgot_card_list'] = $sql_query->result_array();
		} else {
			$return_data['get_forgot_card_list'] = array();
		}
	
		return $return_data;
	}

	public function forgot_card() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d/m/Y', $this->input->post("forgot_date"))->format("Y-m-d");
		$uacc_id = $this->input->post("uacc_id");

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			foreach ($_POST['in_out'] as $value) {
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$data = array(
					"uacc_id" => $uacc_id,
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
					"status" => TRUE,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("in_out_time", $data);

				$data = array(
					"uacc_id" => $uacc_id,
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
					"status" => TRUE,
					"type" => 1,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("inout_forgot_mispunch", $data);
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

	/**
	 * Insert bulk record in timesheet using csv file
	 */
	public function bulk_sheet_insert(){
		$this->db->trans_begin();
		$return_value = FALSE;
		$csvData = $this->csvreader->parse_csv($_FILES['bulk_csv_file']['tmp_name']);
		$uacc_id = $this->input->post("bulk_uacc_id");
		//$get_date = DateTime::createFromFormat('d-F-Y', "01-" .$this->input->post("bulk_month"))->format("Y-m");
		$temp_generate_start_date = DateTime::createFromFormat('d-m-Y', "01-" . $this->input->post("bulk_month"));
		$generate_m = $temp_generate_start_date->format("m");
		$generate_y = $temp_generate_start_date->format("Y");
		$in_time = "09:00:00";
		$zero_time = strtotime("0:00");

		// Insert/update CSV data into database
		if(!empty($csvData)){
			foreach($csvData as $key => $row){
				$get_keys = array_keys($row);
				$date_key = $get_keys[0];
				$time_key = $get_keys[1];
				//$first_date_key = array_key_first($row);
				$total_time = $row[$time_key];
				$total_time_str = strtotime($row[$time_key]);
				
				//if($total_time_str > $zero_time){
					$new_date = $generate_y."-".$generate_m."-".$row[$date_key];
					$out_time = $this->sum_the_time($in_time,$total_time);
					// Delete forgotcard request
					$where_cond = ['date' => $new_date, 'type' => 1, 'uacc_id' => $uacc_id];
					$this->db->where($where_cond);
					$this->db->delete('inout_forgot_mispunch');

					// Delete old in out time
					$where_cond1 = ['date' => $new_date, 'uacc_id' => $uacc_id];
					$this->db->where($where_cond1);
					$this->db->delete('in_out_time');

				if($total_time_str > $zero_time){
					$in_out_data[] = array(
						"uacc_id" => $uacc_id,
						"date" => $new_date,
						"in_time" => $in_time,
						"out_time" => $out_time,
						"total_time" => $total_time,
						"status" => TRUE,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
					);

					$forgot_data[] = array(
						"uacc_id" => $uacc_id,
						"date" => $new_date,
						"in_time" => $in_time,
						"out_time" => $out_time,
						"total_time" => $total_time,
						"status" => TRUE,
						"type" => 1,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
					);					
				}
			}
			$this->db->insert_batch('in_out_time', $in_out_data);
			$this->db->insert_batch("inout_forgot_mispunch", $forgot_data);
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

	

	public function misspunch_card() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d/m/Y', $this->input->post("misspunch_date"))->format("Y-m-d");
		$uacc_id = $this->input->post("uacc_id");

		$this->db->where('date', $date);
		$this->db->where('status', FALSE);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->delete('in_out_time');

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			foreach ($_POST['in_out'] as $value) {
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$data = array(
					"uacc_id" => $uacc_id,
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
					"status" => TRUE,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("in_out_time", $data);

				$data = array(
					"uacc_id" => $uacc_id,
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
					"status" => TRUE,
					"type" => 2,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("inout_forgot_mispunch", $data);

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

	public function get_miss_punch_list($user_account = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $approved = NULL) {
		/**** Add Block in this perticullar user*/
		$matchUserId = array();
		$id = array();
		$get_user_account = array();
		$get_user_account = array($user_account);
		$return_data = array();
		$this->recursion_misspunch_user_list = array();
		//Get admin id
		$admin_id = get_admin_id();

		$user_id = $this->current_user["uacc_id"];

		//if (($user_id == $this->config->item('site_admin')) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {
		if (($user_id == $admin_id) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {	
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			//$this->db->where('t1.uacc_active', TRUE);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_misspunch_user_list, $temp_user_id);
				}
			}
			$id = $this->recursion_misspunch_user_list;
		} else {
			array_push($this->recursion_misspunch_user_list, $user_id);
			$id = $this->get_recursion_forgotcard_user_list($user_id);
		}

		$matchUserId = array_intersect($id, $get_user_account);

		$sql_select = array('t1.hrm_card_id', "CONCAT_WS(' ',t1.first_name,t1.last_name)  AS user_name", "t2.*","CONCAT_WS(' ', t4.first_name, t4.last_name) AS approved_by_name");
		$this->db->select($sql_select);
		$this->db->where('t1.uacc_active', TRUE);
		//$this->db->where('t1.hrm_card_id !=', null);
		$this->db->where('t2.type', 2);

		if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
			$this->db->where('t2.date >=', $req_view_from_date);
		}
		if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
			$this->db->where('t2.date <=', $req_view_to_date);
		}
		if(!empty($matchUserId)){ /**When user get request to run this where */
			$this->db->where_in('t1.uacc_id', $matchUserId);
		}else{
			if (isset($id) && !is_null($id)) { /** show all reporting id and get only reporting users data */
				$this->db->where_in('t1.uacc_id', $id);
			}
		}

		if (isset($department) && !is_null($department)) {
			$this->db->where('t3.uacc_ext_dept_id', $department);
		}
		if (isset($approved) && !is_null($approved) && ($approved == TRUE)) {
			$this->db->where('t2.status', true);
		} else {
			$this->db->where('t2.status', False);
		}

		$this->db->order_by('t2.date', 'desc');
		$this->db->order_by('t2.in_time', 'asc');
		$this->db->from('user_accounts t1');
		$this->db->join('inout_forgot_mispunch t2', 't1.uacc_id = t2.uacc_id', "left join");
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('user_accounts t4', 't4.uacc_id = t2.approved_by', 'left');

		$sql_query = $this->db->get();
		if ($sql_query && $sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function accept_miss_punch_request() {
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_uaccid = $this->current_user["uacc_id"];

		$sql_select = array('t1.uacc_id', 't1.hrm_card_id', "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t2.status', False);
		$this->db->where('t2.date', $date);
		$this->db->where('t2.uacc_id', $_POST['uacc_id']);
		$this->db->order_by('t2.in_time', 'asc');
		$this->db->from('user_accounts t1');
		$this->db->join('inout_forgot_mispunch t2', 't1.uacc_id = t2.uacc_id', "left join");

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();

			$this->db->where('date', $date);
			// $this->db->where('status', FALSE);
			$this->db->where('uacc_id', $return_data[0]['uacc_id']);
			$this->db->delete('in_out_time');

			foreach ($return_data as $value) {
				$row = [
					'uacc_id' => $value['uacc_id'],
					'hrm_card_id' => $return_data[0]['hrm_card_id'],
					'date' => $value['date'],
					'in_time' => $value['in_time'],
					'out_time' => $value['out_time'],
					'total_time' => $value['total_time'],
					'status' => TRUE,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
				];
				$this->db->insert("in_out_time", $row);
			}
		}

		$data = array(
			"status" => TRUE,
			"updated_date" => date("Y-m-d H:i:s"),
			"approved_by" => $current_uaccid
		);

		$this->db->where('date', $date);
		$this->db->where('uacc_id', $_POST['uacc_id']);
		$this->db->update('inout_forgot_mispunch', $data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			// Increase the working day count for the user in user_vise_working_days
			// increaseWorkingDays($_POST['uacc_id'], $date);
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function accept_forgot_card_request() {
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_uaccid = $this->current_user["uacc_id"];
		$sql_select = array('t1.hrm_card_id', "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t2.status', False);
		$this->db->where('t2.date', $date);
		$this->db->where('t2.uacc_id', $_POST['uacc_id']);
		$this->db->order_by('t2.in_time', 'asc');
		$this->db->from('user_accounts t1');
		$this->db->join('inout_forgot_mispunch t2', 't1.uacc_id = t2.uacc_id', "left join");

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();

			foreach ($return_data as $value) {
				$row = [
					'uacc_id' => $value['uacc_id'],
					'hrm_card_id' => $value['hrm_card_id'],
					'date' => $value['date'],
					'in_time' => $value['in_time'],
					'out_time' => $value['out_time'],
					'total_time' => $value['total_time'],
					'status' => TRUE,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
				];
				$this->db->insert("in_out_time", $row);
			}
		}

		$data = array(
			"status" => TRUE,
			"updated_date" => date("Y-m-d H:i:s"),
			'approved_by' => $current_uaccid
		);

		$this->db->where('date', $date);
		$this->db->where('uacc_id', $_POST['uacc_id']);
		$this->db->update('inout_forgot_mispunch', $data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			// Increase the working day count for the user in user_vise_working_days
			// increaseWorkingDays($_POST['uacc_id'], $date);
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function delete_forgot_card_misspunch_request($type = NULL) {
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$this->db->trans_begin();
		$return_value = FALSE;

		$this->db->where('date', $date);
		$this->db->where('uacc_id', $_POST['uacc_id']);
		$this->db->where('type', $type);
		$this->db->delete('inout_forgot_mispunch');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into removing data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function edit_misspunch() {
		$old_date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_misspunch_date"));
		$date = $old_date->format('Y-m-d');

		$uacc_id = $this->input->post("edit_uacc_id");
		$in_out = $this->input->post("in_out");
		$this->db->trans_begin();
		$return_value = FALSE;
		$status = FALSE;
		$hrm_card_id = NULL;

		$where_cond = ['date' => $old_date->format('Y-m-d'), 'type' => 2, 'uacc_id' => $uacc_id];
		$this->db->where($where_cond);
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$result = $sql_query->result_array();
			if ($result[0]['status'] == 1) {
				$status = TRUE;
			}
		}
		// Delete misspunch request
		$this->db->where($where_cond);
		$this->db->delete('inout_forgot_mispunch');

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
				'in_time' => $value['in'],
				'out_time' => $value['out'],
				'total_time' => $total,
				'status' => $status,
				'type' => 2,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
			];
			$this->db->insert("inout_forgot_mispunch", $row);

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

	public function edit_forgotcard() {
		$old_date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_forgot_old_date"));
		$date = DateTime::createFromFormat('d/m/Y', $this->input->post("edit_forgot_date"));
		$date = $date->format('Y-m-d');
		$uacc_id = $this->input->post("edit_forgot_uacc_id");
		$in_out = $this->input->post("in_out");
		$this->db->trans_begin();
		$return_value = FALSE;
		$status = FALSE;
		$hrm_card_id = NULL;

		$where_cond = ['date' => $old_date->format('Y-m-d'), 'type' => 1, 'uacc_id' => $uacc_id];
		$this->db->where($where_cond);
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$result = $sql_query->result_array();
			if ($result[0]['status'] == 1) {
				$status = TRUE;
			}
		}
		// Delete forgotcard request
		$this->db->where($where_cond);
		$this->db->delete('inout_forgot_mispunch');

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

			$row = [
				'uacc_id' => $uacc_id,
				'date' => $date,
				'in_time' => $value['in'],
				'out_time' => $value['out'],
				'total_time' => $total,
				'status' => $status,
				'type' => 1,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
			];
			$this->db->insert("inout_forgot_mispunch", $row);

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

	public function forgotCardRequestExists($date = NULL, $uacc_id = NULL, $old_date = NULL) {

		$return_value = false;
		$date = DateTime::createFromFormat('d/m/Y', $date);
		$old_date = DateTime::createFromFormat('Y-m-d', $old_date);

		$this->db->select('*');
		$this->db->where('date', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		$return_value = $sql_query->result_array();
		//return $return_value;
		if ($sql_query->num_rows() > 0) {
			return false;
		} else {
			return true;
		}
	}


	public function get_approve_time_track_list($user_account = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $approved = NULL,$is_monthly_req = NULL) {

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
			"CONCAT_WS(' ', t5.first_name, t5.last_name) AS added_by_name"
		);

		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->join('add_user_hours t2', 't1.uacc_id = t2.uacc_id', 'left');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', 'inner');
		$this->db->join('user_accounts t4', 't4.uacc_id = t2.approved_by', 'left');
		$this->db->join('user_accounts t5', 't5.uacc_id = t2.added_by', 'left'); 

		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t2.is_deleted', 0);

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

		// Approved status
		if (isset($approved) && !is_null($approved) && $approved == TRUE) {
			$this->db->where('t2.status', 1); 

			if ($user_id != $admin_id) {
				// GROUP: (approved_by = user_id OR uacc_id = user_id)
				$this->db->group_start();
					$this->db->where('t2.uacc_id', $user_id);
					$this->db->or_where('t2.approved_by', $user_id);
					$this->db->or_where('t2.added_by', $user_id);
					// $this->db->or_where_in('t2.added_by', $id);
					// $this->db->or_where_in('t2.uacc_id', $id);	
				$this->db->group_end();
			}

		} else {
			// WHERE (status = 0 OR status IS NULL)
			$this->db->group_start();
				$this->db->where('t2.status', 0);
				$this->db->or_where('t2.status IS NULL', null, false); 
			$this->db->group_end();

			if ($user_id != $admin_id) {
				// WHERE approved_by IS NULL AND approved_date IS NULL
				$this->db->where('t2.approved_by', NULL);
				$this->db->where('t2.approved_date', NULL);

				// GROUP: (uacc_id = user_id OR added_by = user_id OR added_by is in subordinate list)
				$this->db->group_start();
					$this->db->where("t2.uacc_id", $user_id); 
					$this->db->or_where("t2.added_by", $user_id);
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

	// public function accept_user_hours_request(){
		
	// 	$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		
	// 	$this->db->trans_begin();
	// 	$return_value = FALSE;
		
	// 	$current_uaccid = $this->current_user["uacc_id"];
		
	// 	$sql_select = array('t1.uacc_id', 't1.hrm_card_id', "t2.*");
	// 	$this->db->select($sql_select);
	// 	$this->db->where("(t2.status IS NULL OR t2.status = 0)", NULL, FALSE);
	// 	$this->db->where('t2.date', $date);
	// 	$this->db->where('t2.uacc_id', $_POST['uacc_id']);
	// 	$this->db->order_by('t2.first_in_time', 'asc');
	// 	$this->db->from('user_accounts t1');
	// 	$this->db->join('add_user_hours t2', 't1.uacc_id = t2.uacc_id', "left join");
	// 	$sql_query = $this->db->get();
		
	// 	if ($sql_query->num_rows() > 0) {
			
	// 		$return_data = $sql_query->result_array();
		
	// 		foreach ($return_data as $value) {
				
	// 			$row = [
	// 				'uacc_id' => $value['uacc_id'],
	// 				'hrm_card_id' => $value['hrm_card_id'],
	// 				'date' => $value['date'],
	// 				'in_time' => $value['first_in_time'],
	// 				'out_time' => $value['last_out_time'],
	// 				'total_time' => $value['total_time'],
	// 				'status' => TRUE,
	// 				'created_date' => date("Y-m-d H:i:s"),
	// 				'updated_date' => date("Y-m-d H:i:s"),
	// 				'reference_id'=>$value['id']
	// 			];
				
	// 			$this->db->insert("in_out_time",$row);
				
	// 		}
	// 	}
		
	// 	$data = array(
	// 		"status" => TRUE,
	// 		"updated_date" => date("Y-m-d H:i:s"),
	// 		"approved_date" => date ("Y-m-d H:i:s"),
	// 		'approved_by' => $current_uaccid
	// 	);

	// 	$this->db->where('date', $date);
	// 	$this->db->where('uacc_id', $_POST['uacc_id']);
	// 	$this->db->update('add_user_hours', $data);
		
	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error into updating data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}
		
	// 	return $return_value;
	// }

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
		$this->db->where('is_deleted', 0);	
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
		$this->db->where('t2.is_deleted', 0);
		$this->db->where('(t2.status IS NULL OR t2.status = 0)', NULL, FALSE);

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


	
	// public function delete_user_hours_request() {
	// 	$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
	// 	$this->db->trans_begin();
	// 	$return_value = FALSE;

	// 	$update_data = [
	// 		'is_deleted'    => 1,
	// 		'rejected_by'   => $this->auth->get_user_id(), // or $_POST['uacc_id'] if that's the rejecting user
	// 		'rejected_date' => date("Y-m-d H:i:s")
	// 	];

	// 	$this->db->where('date', $date);
	// 	$this->db->where('uacc_id', $_POST['uacc_id']);
	// 	$this->db->update('add_user_hours', $update_data);

	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error in deleting data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}
	// 	return $return_value;
	// }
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

	/**
	 * Condition to check wheather the request is already approved before editing
	 */

	public function checkAlreadyApprovedForgotCard() {
		$userId = $this->input->post('edit_forgot_uacc_id');
		$appliedDate = $this->input->post('edit_forgot_old_date');
	
		$query = $this->db->select('status')
						  ->from('inout_forgot_mispunch')
						  ->where('uacc_id', $userId)
						  ->where('date', $appliedDate)
						  ->get();
	
		if ($query && $query->num_rows() > 0) {
			$result = $query->row_array(); // get single row
			if ($result['status'] == 1) {
				return false; // status is 1 → return false
			} else if ($result['status'] == 0) {
				return true; // status is 0 → return true
			}
		}
	
		return true; // or false, depending on what you want when no record exists
	}
	public function checkAlreadyApprovedMissPunch() {
		$userId = $this->input->post('edit_uacc_id');
		$appliedDate = $this->input->post('edit_misspunch_date');
	
		$query = $this->db->select('status')
						  ->from('inout_forgot_mispunch')
						  ->where('uacc_id', $userId)
						  ->where('date', $appliedDate)
						  ->get();

		if ($query && $query->num_rows() > 0) {
			$result = $query->row_array(); // get single row
			if ($result['status'] == 1) {
				return false; // status is 1 → return false
			} else if ($result['status'] == 0) {
				return true; // status is 0 → return true
			}
		}
	
		return true; // or false, depending on what you want when no record exists
	}

	public function checkAlreadyApprovedForgotCardForDelete(){
		$userId = $this->input->post('uacc_id');
		$appliedDate = $this->input->post('date');
		$type = $this->input->post('type');
	
		//  Convert appliedDate to required format (Y-m-d → 2025-09-15)
		$appliedDate = date('Y-m-d', strtotime($appliedDate));
		$query = $this->db->select('status')
						  ->from('inout_forgot_mispunch')
						  ->where('uacc_id', $userId)
						  ->where('date', $appliedDate)
						  ->where('type', $type)
						  ->get();
	
		if ($query->num_rows() > 0) {
			$result =  $query->row_array(); 
			if ($result['status'] == 1) {
				return false; // status is 1 → return false
			} else if ($result['status'] == 0) {
				return true; // status is 0 → return true
			}
		}
	
		return true; // or false, depending on what you want when no record exists
	}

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
