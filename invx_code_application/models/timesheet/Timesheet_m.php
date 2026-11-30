<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Timesheet_m extends CI_Model {

	var $table = 'task_timesheets';

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_27";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
		$this->recursion_leaves_user_list = array();
    }
    
    function index($id = NULL) {
	}

	//Delete timesheet task
	function delete($id = NULL) {
		if (isset($id) && !empty($id)) {
			$current_user = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$timesheet_data = array(
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$result_delete = $this->db->update('task_timesheets', $timesheet_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting task");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing task");
			return FALSE;
		}
	}

	//check currently any timer is started or not
	//parameter row_return pass when return get row data
	public function is_start_timer($row_return = NULL, $all_row_data = NULL){
		$return_data = FALSE;
		$uacc_id = $this->current_user["uacc_id"];
		if($uacc_id){
			if($all_row_data){
				$this->db->select("t1.pro_id,t1.out_office ,t1.task_id, t1.sprint_id ,t1.logged_date, t1.start_task_hours, t1.end_task_hours, t1.description");
			}else{
				$this->db->select("t1.id");
			}
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->where('t1.start_task_hours IS NOT NULL', NULL, FALSE);
			$this->db->where('t1.end_task_hours IS NULL', NULL, FALSE);
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() == 1) {
				if($row_return){
					$return_data = $sql_query->row();
					return $return_data;
				}
				$return_data = TRUE;
			}
		}
		return $return_data;
	}

	//check currently all timer is stopped or not
	public function is_stop_timer(){
		$return_data = TRUE;
		$uacc_id = $this->current_user["uacc_id"];
		if($uacc_id){
			$this->db->select("t1.id");
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->where('t1.start_task_hours IS NOT NULL', NULL, FALSE);
			$this->db->where('t1.end_task_hours IS NULL', NULL, FALSE);
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = FALSE;
			}
		}
		return $return_data;
	}
	
	//start Timer
	public function start_timer() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$sprint_id = NULL;
			$approval_status = 1;
			$uacc_id = $this->current_user["uacc_id"];
			$pro_id =  $this->input->post("project_name");
			$task_id = $this->input->post("task_name");
			$description = trim($this->input->post("description"));
			$task_assign_status = $this->config->item("task_assign_status");
			$out_office = isset($_POST['out_office']) ? $_POST['out_office'] : 0;
			$get_sprint_id  = get_sprint_id($task_id);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}
			if($out_office){
				$approval_status = 3;
			}
			$inProgressStatus = $task_assign_status[1]['key'];
			
			$timer_data = array(
				'pro_id' => $pro_id,
				'task_id' => $task_id,
				'uacc_id' => $uacc_id,
				'description' => $description,
				'logged_date' => date('Y-m-d'),
				'start_task_hours' => date("H:i:s"),
				'sprint_id' => $sprint_id,
				'out_office' => $out_office,
				'approved_out_office' => $approval_status,
				'status' => TRUE,
				'created_by' => $uacc_id,
				'updated_by' => $uacc_id,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				'is_delete' => FALSE,
			);
			if($this->db->insert("task_timesheets", $timer_data)){
				//Update user task status
				$assigneeResponse = updateTaskAssigneeStatus($task_id, $uacc_id, $inProgressStatus);
				$taskMasterResponse = updateTaskMasterStatus($task_id, $inProgressStatus);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//stop Timer
	public function stop_timer() {
		try {
			$return_value = FALSE;
			$approval_status = 1;
			$sprint_id = NULL;
			$uacc_id = $this->current_user["uacc_id"];
			$pro_id =  $this->input->post("project_name");
			$task_id = $this->input->post("task_name");
			$out_office = isset($_POST['out_office']) ? $_POST['out_office'] : 0;
			$get_sprint_id  = get_sprint_id($task_id);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}
			if($out_office){
				$approval_status = 3;
			}
			$description = trim($this->input->post("description"));

			//get currently active timer data
			$get_start_timer_data = $this->is_start_timer($row_return = TRUE);
			$current_start_time_id = $get_start_timer_data->id;

			$this->db->trans_begin();
			$timer_data = array(
				'pro_id' => $pro_id,
				'task_id' => $task_id,
				'description' => $description,
				'sprint_id' => $sprint_id,	
				'out_office' => $out_office,
				'approved_out_office' => $approval_status,
				'end_task_hours' => date("H:i:s"),
				'updated_by' => $uacc_id,
				'updated_date' => date("Y-m-d H:i:s"),
			);
			//Update end time hours
			$this->db->where('id', $current_start_time_id);
			$update_timesheet = $this->db->update('task_timesheets', $timer_data);
			
			//for get logged data, that difference between start task hours and end task hours
			if($update_timesheet){
				$get_time_data = get_timesheet_details($current_start_time_id);
				$current_date = date("Y-m-d");
				$logged_date = $get_time_data->logged_date;
				$start_task_hours = $get_time_data->start_task_hours;
				$end_task_hours = $get_time_data->end_task_hours;

				$logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
				$logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
				$decimal_logged_hours = timeToDecimalHours($logged_hours);
				$get_cost = get_cost($uacc_id);
				$current_ideal_rate = $get_cost->ideal_hourly_rate;
				$current_actual_rate = $get_cost->actual_hourly_rate;
				if ($get_cost) {
					$ideal_cost = $decimal_logged_hours * (float) $current_ideal_rate;
					$actual_cost = $decimal_logged_hours * (float) $current_actual_rate;
				}
				$logged_data = array(
					'logged_hours' => $logged_hours,
					'ideal_cost' => $ideal_cost,
					'actual_cost' => $actual_cost,
					'emp_actual_cost' => $current_actual_rate,
					'emp_ideal_cost' => $current_ideal_rate,
					'updated_by' => $uacc_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('id', $current_start_time_id);
				$this->db->update('task_timesheets', $logged_data);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
			
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();//print_r($this->db->last_query());exit;
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
	
	private function _get_datatables_query() {
		$is_admin = $this->auth->is_admin();
		$uacc_id = $this->current_user["uacc_id"];
		$today_date = date("Y-m-d");
		$logged_date_filter = $_POST['logged_date_filter'];
		$out_of_office = $_POST['out_of_office'];
		if(isset($logged_date_filter) && !empty($logged_date_filter)){
			$filter_loggged_date = date("Y-m-d", strtotime($logged_date_filter));
		}

		if($is_admin){
			$user_account = $_POST['user_account'];
			if(isset($user_account) && !empty($user_account)){
				$this->db->where('t1.uacc_id', $user_account);
				$user_pass_id = $user_account;
			}else{
				$this->db->where('t1.uacc_id', $uacc_id);
				$user_pass_id = $uacc_id;
			}
			if(isset($out_of_office) && !empty($out_of_office)){
				$this->db->where('t1.out_office', $out_of_office);
			}
		}else{
			$this->db->where('t1.uacc_id', $uacc_id);
			$user_pass_id = $uacc_id;
		}

		$sql_select = array("`t1`.*, `t2`.`project_name`, `t3`.`name` as task_name, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `uacc_id` = '".$user_pass_id."' AND `logged_date` = '".$filter_loggged_date."' AND `start_task_hours` IS NOT NULL AND `end_task_hours` IS NOT NULL AND `logged_hours` IS NOT NULL AND `status` = TRUE AND `is_delete` = FALSE AND `approved_out_office` != 3 AND `approved_out_office` != 2 ) AS total_logged_hours_day ");
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->join('project_master t2', 't1.pro_id = t2.project_id', "inner join");
		$this->db->join('task_masters t3', 't1.task_id = t3.id', "inner join");
		$this->db->where('t1.logged_date', $filter_loggged_date);
		$this->db->where_not_in('t1.approved_out_office', [2, 3]);
		// $this->db->where('t1.approved_out_office','!=',3);
		// $this->db->where('t1.approved_out_office','!=',2);
		$this->db->where('t1.start_task_hours IS NOT NULL', NULL, FALSE);
		$this->db->where('t1.end_task_hours IS NOT NULL', NULL, FALSE);
		$this->db->where('t1.logged_hours IS NOT NULL', NULL, FALSE);
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->order_by('t1.created_date', 'DESC');
		
		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}

				//last loop
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
		//$sql_select = array("`t1`.*, `t2`.`project_name`, `t3`.`name` as task_name, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `uacc_id` = '".$uacc_id."' AND `logged_date` = '".$filter_loggged_date."' AND `start_task_hours` IS NOT NULL AND `end_task_hours` IS NOT NULL AND `logged_hours` IS NOT NULL AND `status` = TRUE AND `is_delete` = FALSE ) AS total_logged_hours_day, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total_time))) FROM in_out_time WHERE `uacc_id` = '".$uacc_id."' AND `date` = '".$filter_loggged_date."' AND `status` = TRUE ) AS office_hours ");

	}
	/**
	 * Get approval datatable
	 */
	// public function _get_datatables_query_approval() {
	// 	$user_account = $_POST['selectedUser'];
	// 	$req_view_month = $_POST['req_view_month'];
	// 	$approval_status = $_POST['approval_status'];
	// 	$timesheet_month = $_POST['timesheet_month'];
	// 	$out_of_office = $_POST['out_of_office'];

	// 	$this->recursion_leaves_user_list = array();
	// 	$is_admin = $this->auth->is_admin();
	// 	$uacc_id = $this->current_user["uacc_id"];
	// 	$today_date = date("Y-m-d");
	// 	$logged_date_filter = $_POST['logged_date_filter'];
	// 	$admin_id = get_admin_id();
	
	// 	// Base query with join
	// 	$this->db->select('t1.*, CONCAT(t2.first_name, " ", t2.last_name) as name ,`t3`.`name` as task_name');
	// 	$this->db->from('task_timesheets t1');
	// 	$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'left');
	// 	$this->db->join('task_masters t3', 't1.task_id = t3.id', "inner join");
	
	// 	// Check if the user is an admin
	// 	if (($uacc_id == $admin_id)) {	
	// 		// Check if user_account is set and not empty
	// 		if (intval($user_account) && !empty($user_account)) {
	// 			$this->db->where('t1.uacc_id', $user_account);
	// 			$user_pass_id = $user_account;
	// 		} 
	// 	} else {
	// 		// For non-admin users
	// 		$id = $this->get_recursion_leaves_user_list($user_id);
	// 		$this->db->where_in('t1.uacc_id', $id);
	// 		$user_pass_id = $uacc_id;
	// 	}
	// 	// Check if req_view_month is set, not empty, and matches the pattern
	// 	if (isset($req_view_month) && !empty($req_view_month) && preg_match('/^\d{2}-\d{4}$/', $req_view_month)) {
	// 		// Split the req_view_month to get month and year
	// 		list($month, $year) = explode('-', $req_view_month);
	// 		$month = str_pad($month, 2, '0', STR_PAD_LEFT); // Ensure month is two digits

	// 		$start_date = "$year-$month-01";
	// 		$end_date = date("Y-m-t", strtotime($start_date)); // Get the last day of the month

	// 		$this->db->where("DATE(t1.logged_date) >=", $start_date);
	// 		$this->db->where("DATE(t1.logged_date) <=", $end_date);
	// 	}
	// 	if($approval_status != 0){
	// 		$this->db->where('t1.approved_out_office', $approval_status);
	// 	}
	// 	$this->db->where('t1.out_office', $out_of_office);
	// 	$this->db->where('t1.is_delete', 0);
	// }
	public function get_datatables_approval() {
		$user_account = $_POST['selectedUser'];
		$req_view_month = $_POST['req_view_month'];
		$approval_status = $_POST['approval_status'];
		$timesheet_month = $_POST['timesheet_month'];
		$out_of_office = $_POST['out_of_office'];
	
		$this->recursion_leaves_user_list = array();
		$result_data = array();
		$is_admin = $this->auth->is_admin();
		$uacc_id = $this->current_user["uacc_id"];
		$today_date = date("Y-m-d");
		$logged_date_filter = $_POST['logged_date_filter'];
		$admin_id = get_admin_id();
		$reporting_id = array();
		$result_array = array();
		$user_id = array();
		$return_data['users'] = [];
		// Check if the user is an admin
		if ($uacc_id == $admin_id) {	
			$this->db->select("accounts.uacc_id");
			$this->db->from("user_accounts accounts");
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_leaves_user_list, $temp_user_id);
				}
			}
			$reporting_id = $this->recursion_leaves_user_list;
		} else {
			// For non-admin users
			$reporting_id = $this->get_recursion_leaves_user_list($uacc_id);
		}
		if(!empty($reporting_id)){
			// array_push($reporting_id, $uacc_id);
			$return_data['users'] = get_user_active_short_list(null, null, null, $reporting_id);
		}
		
		// Base query with join
		$this->db->select('t1.*, CONCAT(t2.first_name, " ", t2.last_name) as name ,`t3`.`name` as task_name , CONCAT(t4.first_name, " ", t4.last_name) as updated_by_name');
		$this->db->from('task_timesheets t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'left');
		$this->db->join('task_masters t3', 't1.task_id = t3.id', "inner join");
		$this->db->join('user_accounts t4', 't1.updated_by = t4.uacc_id', 'left');
		// if(intval($user_account)){
		// 	$this->db->where_in('t1.uacc_id', $user_account);
		// }elseif(!empty($reporting_id)){
		// 	$this->db->where_in('t1.uacc_id', $reporting_id);
		// }
		if(intval($user_account)){
			$user_id = $user_account;
		}elseif($reporting_id){
			// $user_id = array_push($uacc_id, $reporting_id);
			$user_id = $reporting_id;
		}
		$this->db->where_in('t1.uacc_id', $user_id);
			
	
		// if(intval($user_account)){
		// 	$this->db->where('t1.uacc_id', $user_account);
		// }

		// Check if req_view_month is set, not empty, and matches the pattern
		if (isset($req_view_month) && !empty($req_view_month) && preg_match('/^\d{2}-\d{4}$/', $req_view_month)) {
			// Split the req_view_month to get month and year
			list($month, $year) = explode('-', $req_view_month);
			$month = str_pad($month, 2, '0', STR_PAD_LEFT); // Ensure month is two digits
	
			$start_date = "$year-$month-01";
			$end_date = date("Y-m-t", strtotime($start_date)); // Get the last day of the month
	
			$this->db->where("DATE(t1.logged_date) >=", $start_date);
			$this->db->where("DATE(t1.logged_date) <=", $end_date);
		}
		if ($approval_status != 0) {
			$this->db->where('t1.approved_out_office', $approval_status);
		}
		$this->db->where('t1.out_office', $out_of_office);
		$this->db->where('t1.is_delete', 0);

		
		$this->db->order_by('t1.logged_date', 'desc');


		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		if($query){
			$result_array =  $query->result();
		}
		$return_data['data'] = $result_array;
		return $return_data;
	}
	

	public function get_recursion_leaves_user_list($id = NULL) {
		if (isset($id) && !empty($id)) {
			$this->db->select("user.uacc_id");
			$this->db->from("user_accounts user");
			$this->db->join('user_accounts_extrainfo user_extra', 'user.uacc_id = user_extra.uacc_id', "inner");
			$this->db->where('user.uacc_active', TRUE);
			$this->db->where('user_extra.uacc_ext_report_to_uacc_fk', $id);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_leaves_user_list, $temp_user_id);
					if ($id == $temp_user_id) {
						continue;
					}
					$this->get_recursion_leaves_user_list($temp_user_id);
				}
			}
		}
		return $this->recursion_leaves_user_list;
	}

	/**
	* Approve out of office hours
	*/
	public function approve_out_office($id = NULL) {
		$current_uacc_id = $this->current_user["uacc_id"];
		if ($id !== NULL) {
			$this->db->set('approved_out_office', 1); 
			$this->db->set('updated_by', $current_uacc_id); 
			$this->db->set('updated_date', date('Y-m-d H:i:s'));
			$this->db->where('id', $id);
			$this->db->update('task_timesheets'); 
			
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	* Reject out of office hours
	*/
	public function reject_out_office($id = NULL) {
		if ($id !== NULL) {
			$this->db->set('approved_out_office', 2); 
			$this->db->where('id', $id);
			$this->db->update('task_timesheets'); 
			return TRUE;
		} else {
			return FALSE;
		}
	}
	/**
	 * Delete out of office hours
	 */
	public function delete_out_office($id = NULL) {
		if ($id !== NULL) {
			$this->db->set('is_delete', 1); 
			$this->db->where('id', $id);
			$this->db->update('task_timesheets'); 
			return TRUE;
		} else {
			return FALSE;
		}
	}
	
	//post timesheet task
	public function post_timesheet_task() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$approval_status = 1;
			$sprint_id = NULL;
			$current_uacc_id = $this->current_user["uacc_id"];
			$task_assign_status = $this->config->item("task_assign_status");
			$inProgressStatus = $task_assign_status[1]['key'];
			$pro_id =  $this->input->post("project_id");
			$task_id = $this->input->post("task_id");
			$description = trim($this->input->post("timesheet_description"));
			$time_logged_date = trim($this->input->post("time_logged_date"));
			$logged_date = date("Y-m-d", strtotime($time_logged_date));
			$start_task_hours = trim($this->input->post("start_task_hours"));
			// $sprint_id = trim($this->input->post("sprint_name"));
			$get_sprint_id  = get_sprint_id($task_id);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}
			$end_task_hours = trim($this->input->post("end_task_hours"));
			$out_office = isset($_POST['out_office']) ? $_POST['out_office'] : 0;
			if($out_office){
				$approval_status = 3;
			}

			$uacc_id = (isset($_POST['uacc_user_account']) && !empty($_POST['uacc_user_account']) ? trim($this->input->post("uacc_user_account")) : $current_uacc_id);
			
			$logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
			$decimal_logged_hours = timeToDecimalHours($logged_hours);
			$get_cost = get_cost($uacc_id);
			$current_ideal_rate = $get_cost->ideal_hourly_rate;
			$current_actual_rate = $get_cost->actual_hourly_rate;
			if ($get_cost) {
				$ideal_cost = $decimal_logged_hours * (float) $current_ideal_rate;
				$actual_cost = $decimal_logged_hours * (float) $current_actual_rate;
			}
			$timer_data = array(
				'pro_id' => $pro_id,
				'task_id' => $task_id,
				'uacc_id' => $uacc_id,
				'description' => $description,
				'logged_date' => $logged_date,
				'logged_hours' => $logged_hours,
				'out_office' => $out_office,
				'approved_out_office' => $approval_status,
				'ideal_cost' => $ideal_cost,
				'actual_cost' => $actual_cost,
				'emp_actual_cost' => $current_actual_rate,
				'emp_ideal_cost' => $current_ideal_rate,
				'start_task_hours' => $start_task_hours,
				'sprint_id' => $sprint_id	,
				'end_task_hours' => $end_task_hours,
				'status' => TRUE,
				'created_by' => $current_uacc_id,
				'updated_by' => $current_uacc_id,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				'is_delete' => FALSE,
			);
			if($this->db->insert("task_timesheets", $timer_data)){
				//Update user task status
				$assigneeResponse = updateTaskAssigneeStatus($task_id, $uacc_id, $inProgressStatus);
				$taskMasterResponse = updateTaskMasterStatus($task_id, $inProgressStatus);
			}
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//put timesheet data
	public function put_timesheet_task() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$sprint_id = NULL;
			$approval_status = 1;
			$current_uacc_id = $this->current_user["uacc_id"];
			$timesheet_id = $this->input->post("timesheet_id");;
			$pro_id =  $this->input->post("project_id");
			// $pro_id =  $this->input->post("project_id");
			$task_id = $this->input->post("task_id");
			$description = trim($this->input->post("timesheet_description"));
			$time_logged_date = trim($this->input->post("time_logged_date"));
			$logged_date = date("Y-m-d", strtotime($time_logged_date));
			$start_task_hours = trim($this->input->post("start_task_hours"));
			$end_task_hours = trim($this->input->post("end_task_hours"));
			$get_sprint_id  = get_sprint_id($task_id);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}
			$out_office = $this->input->post("out_office");
			if($out_office){
				$approval_status = 3;
			}

			$uacc_id = (isset($_POST['uacc_user_account']) && !empty($_POST['uacc_user_account']) ? trim($this->input->post("uacc_user_account")) : $current_uacc_id);

			$logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
			$decimal_logged_hours = timeToDecimalHours($logged_hours);
			$get_previous_cost = get_previous_cost($uacc_id,$logged_date , $timesheet_id);
			$current_ideal_rate = $get_previous_cost->emp_actual_cost;
			$current_actual_rate = $get_previous_cost->emp_ideal_cost;

			if($get_previous_cost){
				$emp_actual_cost = $decimal_logged_hours * $current_actual_rate;
				$emp_ideal_cost = $decimal_logged_hours * $current_ideal_rate;
			}

			$timer_data = array(
				'pro_id' => $pro_id,
				'task_id' => $task_id,
				'uacc_id' => $uacc_id,
				'description' => $description,
				'sprint_id' => $sprint_id,
				'logged_date' => $logged_date,
				'logged_hours' => $logged_hours,
				'out_office' => $out_office,
				'approved_out_office' => $approval_status,
				'ideal_cost' => $emp_ideal_cost,
				'actual_cost' => $emp_actual_cost,
				'emp_actual_cost' => $current_actual_rate,
				'emp_ideal_cost' => $current_ideal_rate,
				'start_task_hours' => $start_task_hours,
				'end_task_hours' => $end_task_hours,
				'updated_by' => $current_uacc_id,
				'updated_date' => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', $timesheet_id);
			$this->db->update('task_timesheets', $timer_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	function get_datatables_monthly($uacc_id = NULL, $timesheet = NULL) {
		$this->_get_datatables_query_monthly($uacc_id, $timesheet);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_monthly() {
		$this->_get_datatables_query_monthly();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_monthly() {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
	
	private function _get_datatables_query_monthly($uacc_id = NULL, $timesheet = NULL) {
		$today_date = date("Y-m-d");
		$timesheet_month = $_POST['timesheet_month'];
		if(isset($timesheet_month) && !empty($timesheet_month)){
			$timesheet_month = date("Y-m", strtotime($timesheet_month));
			$timesheet_month_like = $timesheet_month."%";
		}

		if($timesheet){
			$this->db->select('t2.uacc_id, t2.logged_date, t2.logged_hours as timesheet_hours');
			$this->db->from('task_timesheets t2');
			$this->db->where('t2.uacc_id', $uacc_id);
			$this->db->like('t2.logged_date', $timesheet_month, 'after');
			$this->db->where('t2.logged_hours IS NOT NULL', NULL, FALSE);
			$this->db->where_not_in('t2.approved_out_office',[2,3]);
			$this->db->where('t2.status', TRUE);
			$this->db->where('t2.is_delete', FALSE);
			$this->db->order_by('t2.logged_date', 'ASC');
		}else{
			$this->db->select('t1.uacc_id, t1.date, t1.total_time as office_hours');
			$this->db->from('in_out_time t1');
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->like('t1.date', $timesheet_month, 'after');
			$this->db->where('t1.status', TRUE);
			$this->db->order_by('t1.date', 'ASC');
		}
	}
	
	//get office hours
	public function get_office_hours(){
		$return_data;
		$is_admin = $this->auth->is_admin();
		$logged_date_filter = $_POST['logged_date_filter'];
		$uacc_id = $this->current_user["uacc_id"];
		if(isset($logged_date_filter) && !empty($logged_date_filter)){
			//check if logged date is working day or leave
			if(!is_working_days_timesheet($logged_date_filter)){
				$return_data = "Leave";
				return $return_data;
			}
			if($is_admin){
				$user_account = $_POST['user_account'];
				if(isset($user_account) && !empty($user_account)){
					$user_pass_id = $user_account;
				}else{
					$user_pass_id = $uacc_id;
				}
			}else{
				$user_pass_id = $uacc_id;
			}

			$filter_loggged_date = date("Y-m-d", strtotime($logged_date_filter));
			$sql_select = array("(SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total_time))) FROM in_out_time WHERE `uacc_id` = '".$user_pass_id."' AND `date` = '".$filter_loggged_date."' AND `status` = TRUE ) AS office_hours");
			$this->db->select($sql_select);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$get_data = $sql_query->row();
				$office_hours = $get_data->office_hours;
				if($office_hours){
					$office_hours = date("H:i", strtotime($office_hours));
					$return_data = $office_hours;
				}else{
					$return_data = "00:00";
				}
			}
		}
		return $return_data;
	}

}