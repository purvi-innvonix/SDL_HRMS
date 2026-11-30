<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Report_progress_m extends CI_Model {

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_30";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();

		$this->load->database();
	}

	public function index() {
		$return_data = array();
		$uacc_id = $pro_id = $weekStartDate = $weekEndingDate = $start_range = $end_range = NULL;
		$uacc_id = $this->input->post("uacc_id");
		$pro_id = $this->input->post("pro_id");
		$start_range = trim($_POST['start_range']);
		$end_range = trim($_POST['end_range']);
		$display_key = trim($this->input->post("displayKey"));

		if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
			$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
			$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
			$weekStartDate = $startDateConvert; //get filter start date
			$weekEndingDate = $endDateConvert; //get filter end date
		}else {
			$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
			$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
		}


		if($display_key == 2){ //on get project id to display users
			$sql_select = array('t3.project_id',"CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as user_name",'t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
			$this->db->select($sql_select);
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);
			if(!empty($pro_id)){
				$this->db->where('t1.pro_id', $pro_id);
			}
			if (!empty($uacc_id) && is_array($uacc_id)) {
				$this->db->where_in('t2.uacc_id', $uacc_id);
			}
			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $weekStartDate); //date range start
			$this->db->where('t1.logged_date <=', $weekEndingDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.uacc_id');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}else { //on get user id to display project
			$sql_select = array('t3.project_id','t3.project_name','t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
			$this->db->select($sql_select);
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);
			if(!empty($uacc_id)){
				$this->db->where('t1.uacc_id', $uacc_id);
			}
			if (!empty($pro_id) && is_array($pro_id)) {
				$this->db->where_in('t1.pro_id', $pro_id);
			}
			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $weekStartDate); //date range start
			$this->db->where('t1.logged_date <=', $weekEndingDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.pro_id');
			$sql_query = $this->db->get();	
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}
		
	} //End this function


	//check user exist or not
	public function is_exits() {
		$uacc_id = $pro_id = NULL;
		$uacc_id = trim($this->input->post("uacc_id"));
		$pro_id = trim($this->input->post("pro_id"));

		if(!empty($pro_id)){
			$return_value = FALSE;
			$this->db->from('task_timesheets t1');
			$this->db->where("t1.pro_id", $pro_id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
			return $return_value;
		}else {
			$return_value = FALSE;
			$this->db->from('task_timesheets t1');
			$this->db->where("t1.uacc_id", $uacc_id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
			return $return_value;
		}
		
	} //end

	var $table = 'task_timesheets';
	var $column_order = array('','first_name','duration'); //set column field database for datatable orderable
	var $column_search = array('first_name'); //set column field database for datatable searchable
	var $order = ''; //array('project_created_date' => 'desc'); // default order

	private function _get_datatables_query($isAllowEdit=NULL) {
		$currentUserId = $this->current_user["uacc_id"];
		$start_range = $end_range = $uacc_id = $project_id = $displayKey = NULL;
		$uacc_id = $_POST['uacc_id'];
		$project_id = $_POST['pro_id'];
		$start_range = $_POST['start_range'];
		$end_range = $_POST['end_range'];
		$displayKey = $_POST['displayKey'];

		if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
			$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
			$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
			$weekStartDate = $startDateConvert; //get filter start date
			$weekEndingDate = $endDateConvert; //get filter end date
		}else {
			$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
			$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
		}

		if($displayKey == 2){ //on select project to show project data
			$sql_select = array('t1.pro_id','t3.project_name AS title','t1.task_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			
			$this->db->select($sql_select);
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);

			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t3.status', TRUE);

			$this->db->join('user_accounts t2','t1.uacc_id = t2.uacc_id', "LEFT");

			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.uacc_suspend', FALSE);

			if(!empty($uacc_id)){
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if(!empty($project_id)){
				$this->db->where_in('t1.pro_id', $project_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $weekStartDate); //date range start
			$this->db->where('t1.logged_date <=', $weekEndingDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.pro_id');

		}else { //on select user to show user data
			$sql_select = array('t1.pro_id','t2.first_name','t1.task_id','t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->select($sql_select);
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);

			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t3.status', TRUE);

			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.uacc_suspend', FALSE);

			if(!empty($uacc_id)){
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if(!empty($project_id)){
				$this->db->where_in('t1.pro_id', $project_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $weekStartDate); //date range start
			$this->db->where('t1.logged_date <=', $weekEndingDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.uacc_id');
		}
       
		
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
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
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



	public function get_timesheet_data($startDate = NULL, $endDate = NULL, $uacc_id = NULL, $pro_id = NULL, $displayKey = NULL){ //get timesheet data to display diagram filter based
		$returnData = array();

		$sql_select = array("t1.pro_id", "t1.logged_date", "SUM( TIME_TO_SEC( `logged_hours` ) ) AS totalUserLoggedHours");
		$this->db->select($sql_select);
		$this->db->from('task_timesheets t1');
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
		$this->db->join('user_accounts t2','t1.uacc_id = t2.uacc_id', "LEFT");
		if (isset($uacc_id) && !empty($uacc_id)) { //if user id get to filter user id
			$this->db->where_in('t1.uacc_id', $uacc_id);
		}
		if (isset($pro_id) && !empty($pro_id)) { //if project id get to filter project id
			$this->db->where_in('t1.pro_id', $pro_id);
		}

		$this->db->where('t3.is_delete', FALSE);
		$this->db->where('t3.status', TRUE);

		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t2.uacc_suspend', FALSE);
		
		$this->db->group_start();
		$this->db->where('t1.logged_date >=', $startDate);
		$this->db->where('t1.logged_date <=', $endDate);
		$this->db->group_end();
		$this->db->group_by('t1.logged_date');
		$this->db->order_by('t1.logged_date', 'asc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->result_array();
		}
		return $returnData;
	}

	public function get_daughChartData($startDate = NULL, $endDate = NULL, $uacc_id = NULL, $pro_id = NULL, $displayKey = NULL){
		$returnData = array();

		if($displayKey == 2){ //on select project to show project data
			$sql_select = array('t1.pro_id','t3.project_name AS title','t1.task_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			

			$this->db->select($sql_select);
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);

			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t3.status', TRUE);

			$this->db->join('user_accounts t2','t1.uacc_id = t2.uacc_id', "LEFT");

			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.uacc_suspend', FALSE);

			if(!empty($uacc_id)){
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if(!empty($pro_id)){
				$this->db->where_in('t1.pro_id', $pro_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $startDate); //date range start
			$this->db->where('t1.logged_date <=', $endDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.pro_id');

			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnData = $sql_query->result_array();
			}
			return $returnData;

		}else { //on select user to show user data

			$sql_select = array('t1.pro_id','t2.first_name','t1.task_id','t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->select($sql_select);
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);

			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t3.status', TRUE);

			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.uacc_suspend', FALSE);

			if(!empty($uacc_id)){
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if(!empty($pro_id)){
				$this->db->where_in('t1.pro_id', $pro_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $startDate); //date range start
			$this->db->where('t1.logged_date <=', $endDate); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.uacc_id');

			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnData = $sql_query->result_array();
			}
			return $returnData;
		}
	}

	public function get_csv_data($uacc_id= array(), $pro_id= array(), $start_range=NULL, $end_range=NULL, $displayKey=NULL){
		$returnData = array();
		if($displayKey == 2){ //on select project to show project data
			$sql_select = array('t1.pro_id','t3.project_name AS title','t1.task_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->select($sql_select);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);
			$this->db->from('task_timesheets t1');
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->join('user_accounts t2','t1.uacc_id = t2.uacc_id', "LEFT");
			if(!empty($uacc_id)){
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if(!empty($pro_id)){
				$this->db->where_in('t1.pro_id', $pro_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $start_range); //date range start
			$this->db->where('t1.logged_date <=', $end_range); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.pro_id');
			$this->db->order_by('t3.project_name', 'asc');

			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnData = $sql_query->result_array();
			}
			return $returnData;

		}else { //on select user to show user data

			$sql_select = array('t1.pro_id',"CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as title",'t1.task_id','t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
			$this->db->select($sql_select);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.status', TRUE);
			$this->db->from('task_timesheets t1');
			$this->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");

			if (isset($uacc_id) && !empty($uacc_id)) {
				$this->db->where_in('t1.uacc_id', $uacc_id);
			}
			if (isset($pro_id) && !empty($pro_id)) {
				$this->db->where_in('t1.pro_id', $pro_id);
			}

			$this->db->group_start();
			$this->db->where('t1.logged_date >=', $start_range); //date range start
			$this->db->where('t1.logged_date <=', $end_range); //date range End
			$this->db->group_end();
			$this->db->group_by('t1.uacc_id');
			$this->db->order_by('t2.first_name', 'asc');

			$sql_query = $this->db->get();

			if ($sql_query->num_rows() > 0) {
				$returnData = $sql_query->result_array();
			}
			return $returnData;
		}

	}

}

?>