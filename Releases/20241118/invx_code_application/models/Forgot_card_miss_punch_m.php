<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Forgot_card_miss_punch_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_22_2";
		$this->cnt = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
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
		/* if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		} */
		if ($sql_query->num_rows() > 0) {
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

	/** Get Time Sheet Data */
	public function timesheet_export($time_uacc_id = NULL, $timeMouth = NULL){
		$mouthData = DateTime::createFromFormat('m-Y', $timeMouth)->format("Y-m");
		$return_data = array();
		if($time_uacc_id && $mouthData){
			$this->db->select('t1.date,t1.total_time');
			$this->db->from("in_out_time t1");
			$this->db->where('t1.uacc_id', $time_uacc_id);
			$this->db->like('t1.date', $mouthData);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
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
		if ($sql_query->num_rows() > 0) {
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

}
