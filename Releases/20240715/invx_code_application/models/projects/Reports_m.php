<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_m extends CI_Model {
	var $table = 'task_masters';
    var $column_order = array('', 'name', '', 'task_status', 'billable_hours','estimated_hours','total_actual_hours','amountFieldVal'); //set column field database for datatable orderable
    var $column_search = array('name');
	//var $column_search = array('', 'name', '', 'task_status', 'billable_hours','', 'due_date', '', 'created_date'); //set column field database for datatable searchable
	//var $order = array('created_date' => 'desc'); // default order

    public function __construct() {
		// parent::__construct();
		// $this->current_user = $this->load->get_var("current_user");
		// $this->user_session = $this->session->userdata($this->config->item('session_name'));
		// $this->cnt_settings = get_site_menu();
		// $this->cnt_key = "cnt_17";
		// $this->cnt = $this->cnt_settings[$this->cnt_key];
		// $this->child = $this->cnt["childs"];

        parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_17_1";
		$this->cnt = $this->cnt_settings["cnt_17"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
		$this->recursion_leaves_user_list = array();
    }

    function get_datatables($allowEdit) {
		$this->_get_datatables_query($allowEdit);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered($allowEdit=NULL) {
		$this->_get_datatables_query($allowEdit);
		$query = $this->db->get();        
		return $query->num_rows();
	}

	public function count_all($allowEdit=NULL) {
		$this->db->from($this->table);
		return $this->db->count_all_results();
    }
    
    private function _get_datatables_query($allowEdit=NULL) {
        $pro_id = $tasks_status_filter = $assignee_filter = $tasks_filter = $task_type = $passTabPara = NULL;
        if(isset($_POST['pro_id']) && !empty($_POST['pro_id']) ){
            $currentUserId = $this->current_user["uacc_id"];
            $pro_id = $_POST['pro_id'];
            $tasks_status_filter = $_POST['tasks_status_filter'];
            $assignee_filter = $_POST['assignee_filter'];
            $tasks_filter = $_POST['tasks_filter'];
            $task_type = $_POST['projectTask'];
            $passTabPara = $_POST['passTabPara']; //get tab pera
            
            if($allowEdit){
                if($passTabPara == intval(1)){
                    $sql_select = array('t1.*, (SELECT COUNT(*) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS assign_members_count, (SELECT SUM(billable_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS total_billable_hours, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE AND `status` = TRUE ) AS total_actual_hours, (SELECT SUM(estimated_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS total_estimated_hours');
                }elseif ($passTabPara == intval(2)) {
                    // $sql_select = array('t1.id,t3.uacc_id,t3.first_name,t3.last_name, t2.id as taskAssignId, t2.estimated_hours as userEstimatedHours, t2.task_status as userTaskStatus, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = t1.id AND `is_delete` = FALSE AND `status` = TRUE ) AS userLoggedHours');
                    $sql_select = array('t1.id,t3.uacc_id,t3.first_name,t3.last_name, t2.id as taskAssignId, SUM(t2.estimated_hours) as userEstimatedHours, t2.task_status as userTaskStatus, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `pro_id` = "'.$pro_id.'" AND uacc_id = `t3`.`uacc_id` AND `is_delete` = FALSE AND `status` = TRUE ) AS userLoggedHours');
                    $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
                    $this->db->join('user_accounts t3', 't2.to_uacc_id = t3.uacc_id', "inner join");
                    $this->db->group_by('t3.uacc_id'); 
                    $this->db->where('t2.status', TRUE);
                    $this->db->where('t2.is_delete', FALSE);
                }
            }else{
                $sql_select = array('t1.*, t3.first_name,t3.last_name, t2.id as taskAssignId, t2.estimated_hours as userEstimatedHours, t2.task_status as userTaskStatus, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = t1.id AND `uacc_id` = "'.$currentUserId.'"  AND `is_delete` = FALSE AND `status` = TRUE ) AS userLoggedHours');
                $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
                $this->db->join('user_accounts t3', 't2.to_uacc_id = t3.uacc_id', "inner join");
                $this->db->where('t2.to_uacc_id', $currentUserId);
                $this->db->where('t2.status', TRUE);
                $this->db->where('t2.is_delete', FALSE);
            }
            $this->db->select($sql_select);
            $this->db->from($this->table. ' t1');
            $this->db->where('t1.pro_id', $pro_id);
            $this->db->where('t1.status', TRUE);
            // $this->db->where('t1.is_delete', FALSE);

            if($task_type == intval(2)){ //get only project task 
                $this->db->where_not_in('t1.task_type', intval(1));
            }elseif($task_type == intval(3)){ //get only cr task
                $this->db->where_in('t1.task_type', intval(1));
            }else {
                //get all task
            }

            if($tasks_filter){
                $this->db->where('t1.id', $tasks_filter);
            }
            if($allowEdit){
                if($assignee_filter){
                    $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
                    $this->db->where('t2.status', TRUE);
                    $this->db->where('t2.to_uacc_id', $assignee_filter);
                }
            }

			//for date range filter
			if(isset($_POST['start_range']) && !empty($_POST['start_range']) && isset($_POST['end_range']) && !empty($_POST['end_range'])){
				$start_range = date("Y-m-d", strtotime($_POST['start_range']));
				$end_range = date("Y-m-d", strtotime($_POST['end_range']));
				$this->db->group_start();
				$this->db->where('t1.start_date >=', $start_range);
				$this->db->where('t1.start_date <=', $end_range);
				$this->db->group_end();
			}

            if($tasks_status_filter){
                $this->db->group_start();
                if($allowEdit){
                    $this->db->where_in('t1.task_status', $tasks_status_filter);
                }else{
                    $this->db->where_in('t2.task_status', $tasks_status_filter);
                }
                $this->db->group_end();
                $this->db->group_by('t1.id'); 
            }            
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

	//Get Task details by using task id
    function get_task_details($task_id=NULL, $single_row=NULL){
        $return_data=array();
        
        if($task_id){
            $sql_select = array("t1.*, CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as assign_user_name, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = ".$task_id." AND `uacc_id` = `t1`.`to_uacc_id`  AND `is_delete` = FALSE AND `status` = TRUE ) AS total_actual_hours");
            $this->db->where('t1.task_id', $task_id);
        }else{
            $sql_select = array("t1.*, CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as assign_user_name");
        }
        $this->db->select($sql_select);
        $this->db->from('task_assign_users t1');
        $this->db->join('user_accounts t2', 't1.to_uacc_id = t2.uacc_id', "inner join");
        $this->db->where('t1.is_delete', FALSE);
        $this->db->where('t1.status', TRUE);
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            if($single_row){
                $return_data = $sql_query->row();
            }else{
                $return_data = $sql_query->result_array();
            }
        }
		return $return_data;
    }
}

?>