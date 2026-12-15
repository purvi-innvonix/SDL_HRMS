<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class In_out_time_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		
		$this->cnt_key = "cnt_22_1";
		$this->cnt = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

		$this->cnt_key2 = "cnt_22_4";
		$this->cnt2 = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key2];
		$this->child2 = $this->cnt2["childs"];
	}

	public function index($id = NULL, $uacc_id = NULL) {
		$return_data = array();
		$sql_select = array('t1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.uacc_id !=', null);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t2.id', $id);
		}
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('t1.uacc_id', $uacc_id);
		}
		$this->db->from('user_accounts t1');
		$this->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

public function daily_report($user_account = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $limit = 50, $offset = 0) {
    $return_data = array();
    $sql_select = array('t1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
    $this->db->select($sql_select);
    $this->db->where('t1.uacc_active', TRUE);
    $this->db->where('t1.uacc_id !=', null);

    if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
        $this->db->where('t2.date >=', $req_view_from_date);
    }
    if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
        $this->db->where('t2.date <=', $req_view_to_date);
    }
    if (isset($user_account) && !is_null($user_account)) {
        $this->db->where('t1.uacc_id', $user_account);
    }
    if (isset($department) && !is_null($department)) {
        $this->db->where('t3.uacc_ext_dept_id', $department);
    }

    $this->db->order_by('t2.date', 'desc');
    $this->db->order_by('t2.in_time', 'asc');
    $this->db->from('user_accounts t1');
    $this->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
    $this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");

    $this->db->limit($limit, $offset);

    $sql_query = $this->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }

    return array(
        'data' => $return_data,
        'limit' => $limit,
        'offset' => $offset
    );
}

public function monthly_report($user_account = NULL, $department = NULL, $req_view_month = NULL, $limit = 50, $offset = 0) {
    $return_data = array();
    $sql_select = array('t1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
    $this->db->select($sql_select);
    $this->db->where('t1.uacc_active', TRUE);
    $this->db->where('t1.uacc_id !=', null);

    if (isset($req_view_month) && !is_null($req_view_month)) {
        $start_date = date('Y-m-d', strtotime($req_view_month));
        $end_date = date('Y-m-t', strtotime($req_view_month));
        $this->db->where('t2.date >=', $start_date);
        $this->db->where('t2.date <=', $end_date);
    }
    if (isset($user_account) && !is_null($user_account)) {
        $this->db->where('t1.uacc_id', $user_account);
    }
    if (isset($department) && !is_null($department)) {
        $this->db->where('t3.uacc_ext_dept_id', $department);
    }

    $this->db->order_by('t2.date', 'desc');
    $this->db->order_by('t2.in_time', 'asc');
    $this->db->from('user_accounts t1');
    $this->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
    $this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");

    $this->db->limit($limit, $offset);

    $sql_query = $this->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }

    return array(
        'data' => $return_data,
        'limit' => $limit,
        'offset' => $offset
    );
}

	public function forgot_card() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d/m/Y', $this->input->post("forgot_date"))->format("Y-m-d");

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			foreach ($_POST['in_out'] as $value) {
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$data = array(
					"uacc_id" => $this->current_user["uacc_id"],
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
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

	public function misspunch_card() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("misspunch_date"))->format("Y-m-d");

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			foreach ($_POST['in_out'] as $value) {
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$data = array(
					"uacc_id" => $this->current_user["uacc_id"],
					"date" => $date,
					"in_time" => $value['in'],
					"out_time" => $value['out'],
					"total_time" => $total,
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

	public function accept_miss_punch_request() {
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		$this->db->trans_begin();
		$return_value = FALSE;

		$sql_select = array('t1.uacc_id', "t2.*");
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
			$this->db->where('status', FALSE);
			$this->db->where('uacc_id', $return_data[0]['uacc_id']);
			$this->db->delete('in_out_time');

			foreach ($return_data as $value) {
				$row = [
					'uacc_id' => $value['uacc_id'],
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

		$sql_select = array('t1.uacc_id', "t2.*");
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

	public function edit_misspunch() {
		$date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_misspunch_date"));
		$uacc_id = $this->auth->get_user_id();
		$in_out = $this->input->post("in_out");
		$this->db->trans_begin();
		$return_value = FALSE;

		$this->db->where('date', $date->format('Y-m-d'));
		$this->db->where('status', FALSE);
		$this->db->where('type', 2);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->delete('inout_forgot_mispunch');

		foreach ($in_out as $value) {

			$In_Out_Time = new DateTime($date . $value['out']);
			$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
			$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));

			$row = [
				'uacc_id' => $uacc_id,
				'date' => $date->format('Y-m-d'),
				'in_time' => $value['in'],
				'out_time' => $value['out'],
				'total_time' => $total,
				'status' => FALSE,
				'type' => 2,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
			];
			$this->db->insert("inout_forgot_mispunch", $row);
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

	public function edit_daily_data() {
	
		$date = DateTime::createFromFormat('Y-m-d', $this->input->post("edit_daily_date"))->format("Y-m-d");
		$uacc_id = $this->input->post("edit_uacc_id");
		$in_out = $this->input->post("in_out");
		$this->db->trans_begin();
		$return_value = FALSE;

		$this->db->where('date', $date);
		$this->db->where('uacc_id', $uacc_id);
		$this->db->delete('add_user_hours');

		if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			foreach ($_POST['in_out'] as $value) {
				$In_Out_Time = new DateTime($date . $value['out']);
				$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
				$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
				$row = [
					'uacc_id' => $uacc_id,
					'date' => $date,
					'first_in_time' => $value['in'],
					'last_out_time' => $value['out'],
					'total_time' => $total,
					'status' => FALSE,
					'added_by' => $this->auth->get_user_id(),
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					'is_entry_edited' => TRUE,
					'is_entry_edited_reason'=>$_POST['reason'],
				];           
				$this->db->insert("add_user_hours", $row);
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

	/** in out insert data happy function */
	public function in_out_insertdata(){
		$this->db->insert('in_out_time',$data);
	}
	
	/** approve before time  approve function */
	public function approve_department_time(){
		$this->db->trans_begin();
		$return_value = false;
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
			$this->db->where('date', $date);
			$this->db->where('uacc_id', $_POST['userId']);
			$this->db->where('in_time', $_POST['in_time']);
			$this->db->update('in_out_time', array('is_dept_time' => 1));
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = false;
		} else {
				$this->db->trans_commit();
				$return_value = true;
		}
		return $return_value;
	}

	// public function add_min_hours() {
	// 	$this->db->trans_begin();
	// 	    $user_id = $this->current_user["uacc_id"];
	// 		$selected_user_id = $_POST['user_id'];
	// 		$selected_month = $_POST['selected_month'];
	// 		$month = date('m', strtotime($selected_month));
	// 		$year = date('Y', strtotime($selected_month));
	// 		$okay_model = $_POST['okay_model'];
	// 		$start_date_selected_month = date('Y-m-01', strtotime("$year-$month-01"));
	// 		$end_date_selected_month = date('Y-m-t', strtotime("$year-$month-01"));
	// 		$month_year = $month ."-". $year;
	// 		$setting_average_hours = getDayHoursSetting();
	// 		$average_month_hours=$setting_average_hours->average_month_hours;
	// 		$average_saturday_hours = $setting_average_hours->average_day_hours;
	// 		$average_halfday_hours = $setting_average_hours->average_halfday_hours;

	// 		$get_working_days = get_working_days($month_year); //get woerking days in months
	// 		$get_holiday=get_holiday_list($start_date_selected_month, $end_date_selected_month);
	// 		$lastSaturday_holiday=	$get_holiday[0]['hldm_date'];
	// 		$lastSaturday = null;
	// 		foreach (array_reverse($get_working_days) as $workingDay) {
	// 			$dayOfWeek = date('N', strtotime($workingDay));
	// 			if ($dayOfWeek == 6) { // 6 = Saturday
	// 				$lastSaturday = $workingDay;
	// 				break;
	// 			}
	// 		}
	// 		$isHoliday = false;  // Flag to indicate if it is a holiday
	// 		// Check if the last Saturday is a holiday
	// 		if ($lastSaturday === $lastSaturday_holiday) {
	// 			$isHoliday = true;
	// 		}
	// 		if($isHoliday){
	// 			$key = array_search($lastSaturday, $get_working_days);  // Find the key of the last Saturday
				
	// 				if ($key !== false) {
	// 					unset($get_working_days[$key]);  // Remove the last Saturday from the array
	// 				}
	// 		}	
	// 		$half_day_leave = get_half_day_leaves($selected_user_id,$selected_month);
	// 		$get_leave_dates= getLeaveDates($selected_user_id,$start_date_selected_month,$end_date_selected_month);
	// 		foreach ($get_leave_dates as $leave_key => $leave) {
	// 				foreach($half_day_leave as $half_leave){
	// 					if($half_leave['leav_start_date'] ==  $leave['leav_start_date']){
	// 						unset($get_leave_dates[$leave_key]);
	// 					}
	// 				}
	// 		}
			
	// 		foreach ($get_leave_dates as $leave_key => $leave) {

	// 			$start = strtotime(substr($leave['leav_start_date'], 0, 10));
	// 			$s_date = date('Y-m-d', $start);
	// 			$end = strtotime(substr($leave['leav_end_date'], 0, 10));
	// 			$e_date = date('Y-m-d', $end);

	// 			for ($current = $start; $current <= $end; $current = strtotime('+1 day', $current)) {
	// 				$currentDate = date('Y-m-d', $current);
	// 				if (($key = array_search($currentDate, $get_working_days)) !== false) {
	// 					unset($get_working_days[$key]);
	// 				}
	// 			}
	// 			$get_working_days = array_values($get_working_days);
	// 		}
	// 		$half_day_leave = get_half_day_leaves($selected_user_id,$selected_month);
	// 			$get_present_days=$get_working_days;
	// 			$total_day_each_date = array();
	// 			foreach ($get_present_days as $key => $value) {
	// 				if($lastSaturday == $value){
	// 					array_push($total_day_each_date[$value]);
	// 					$total_day_each_date[$value] = $average_saturday_hours;
	// 				} else {
	// 					array_push($total_day_each_date[$value]);
	// 					$total_day_each_date[$value] = $average_month_hours;
	// 				}
	// 				foreach ($half_day_leave as $key_half_day => $date) {
						
	// 					$formattedDate = date('Y-m-d', strtotime($date['leav_start_date']));
	// 					if($formattedDate == date('Y-m-d', strtotime($value))){

	// 						array_push($total_day_each_date[$value]);
	// 						$total_day_each_date[$value] = $average_halfday_hours;
							
	// 					}
	// 				}
							
	// 			}

	// 			if($okay_model == 1){
	// 					$this->db->where('date >=',$start_date_selected_month);
	// 					$this->db->where('date <=',$end_date_selected_month);
	// 					$this->db->where('uacc_id', $selected_user_id);
	// 					$this->db->delete('add_user_hours');
	// 			}
	// 			// Iterate over the total_day_each_date array with inout_time and inout_forgot_mispunch table to insert data 
	// 			foreach ($total_day_each_date as $key => $value) {
					
	// 				$startTime = '10:00';
	// 				// $this->db->select('*');
	// 				// $this->db->from('in_out_time');
	// 				// $this->db->where('date >=',$start_date_selected_month);
	// 				// $this->db->where('date <=',$end_date_selected_month);
	// 				// $this->db->where('uacc_id', $selected_user_id);
	// 				// $query = $this->db->get();
				
	// 				$this->db->select('hrm_card_id');
	// 				$this->db->from('user_accounts');
	// 				$this->db->where('uacc_id',$selected_user_id);
	// 				$result = $this->db->get();
	// 				$hrm_card_id =$result->result();
				
	// 				if($okay_model == 1)
	// 				{
				
	// 					if($value == '04:30:00')
	// 					{
	// 						$newData = array(
	// 							'first_in_time' => $startTime,
	// 							'last_out_time' =>'14:30',
	// 							'total_time'=>$average_halfday_hours,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);
	// 					}
	// 					elseif($value == '07:00:00')
	// 					{
	// 						$newData = array(
	// 							'first_in_time' =>$startTime,
	// 							'last_out_time' =>'17:00',
	// 							'total_time'=>$average_saturday_hours ,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);
	// 					}
	// 					else
	// 					{
	// 						$newData = array(
	// 							'first_in_time' => $startTime,
	// 							'last_out_time' =>"18:40",
	// 							'total_time'=>$average_month_hours,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);
	// 					}
	// 						// $this->db->where('date >=',$start_date_selected_month);
	// 						// $this->db->where('date <=',$end_date_selected_month);
	// 						// $this->db->where('uacc_id', $selected_user_id);
	// 						$this->db->insert('add_user_hours', $newData);
	// 				} else {	
	// 					if($value == '04:30:00')
	// 					{
	// 						$newData = array(
	// 							'first_in_time' =>$startTime,
	// 							'last_out_time' =>'14:30',
	// 							'total_time'=>$average_halfday_hours,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);

	// 					}elseif($value == '07:00:00')
	// 					{
	// 						$newData = array(
	// 							'first_in_time' => $startTime,
	// 							'last_out_time' =>'17:00',
	// 							'total_time'=>$average_saturday_hours,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);
	// 					}else
	// 					{
	// 						$newData = array(
	// 							'first_in_time' =>$startTime,
	// 							'last_out_time' => "18:40" ,
	// 							'total_time'=>$average_month_hours,
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	// 							'hrm_card_id'=>$hrm_card_id[0]->hrm_card_id,
	// 							"status" => FALSE,
	// 							'is_monthly_req'=>1,
	// 							"added_by"=>$user_id,
	// 							"created_date" => date("Y-m-d H:i:s"),
	// 							"updated_date" => date("Y-m-d H:i:s"),
	// 						);
	// 					}
	// 					$this->db->insert('add_user_hours', $newData);
	// 				}
	// 			}
				
	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error into inserting data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}
	// 	return $return_value;
	// }

	// public function add_user_day_hours() {
		
	// 	$this->db->trans_begin();
	// 	$return_value = FALSE;
	// 	$date = DateTime::createFromFormat('d/m/Y', $this->input->post("hours_date"))->format("Y-m-d");

	// 	if (isset($_POST['in_out']) && !empty($_POST['in_out'])) {
			
	// 		foreach ($_POST['in_out'] as $value) {
				
	// 			$In_Out_Time = new DateTime($date . $value['out']);
	// 			$since_start = $In_Out_Time->diff(new DateTime($date . $value['in']));
	// 			$total = date("H:i:s", strtotime($since_start->h . ':' . $since_start->i . ':' . $since_start->s));
	// 			$data = array(
	// 				"uacc_id" => $_POST['user_id'],
	// 				"date" => $date,
	// 				"first_in_time" => $value['in'],
	// 				"last_out_time" => $value['out'],
	// 				"total_time" => $total,
	// 				"added_by" => $this->current_user["uacc_id"],
	// 				"created_date" => date("Y-m-d H:i:s"),
	// 				"updated_date" => date("Y-m-d H:i:s"),
	// 			);
	// 			$this->db->insert("add_user_hours", $data);
	// 		}
	// 	}

	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error into inserting data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}
	// 	return $return_value;
	// }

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
}
