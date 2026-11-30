<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Task_m extends CI_Model {
    var $table = 'task_masters';
    var $column_order = array('', 'name', '', 'task_status', 'billable_hours','estimated_hours','total_actual_hours', 'due_date', '', 'created_date'); //set column field database for datatable orderable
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
    
    //Insert tasks data
    public function post() {
        try {
            $this->db->trans_begin();
            $return_value = FALSE;
            $task_type = FALSE;
            $task_assign_status = $this->config->item("task_assign_status");
            $pending_status = $task_assign_status[2]['key'];
			// foreach ($task_assign_status as $list_key => $list_value) {
            //     if (intval($list_value["key"]) == 3) {
            //         $status = ucwords($list_value["value"]);
            //     }
            // }
           
            $current_user = $this->current_user["uacc_id"];
            $get_assignee = $this->input->post("assignee");
            if($_POST['sprint_name']){
                $sprint_name = $this->input->post("sprint_name");
            }
            $assignee_array = json_decode($this->input->post("assignee_array"));
            $is_change_request = trim($this->input->post("is_change_request"));
            $cr_id = trim($this->input->post("cr_id"));
            if($is_change_request && $cr_id){
                $task_type = TRUE;
            }
            $due_date = trim($this->input->post("due_date"));

            $tasks_data = array(
				'pro_id' => trim($this->input->post("pro_id")),
				'name' => trim($this->input->post("name")),
				'billable_hours' => trim($this->input->post("billable_hours")),
                'estimated_hours' => trim($this->input->post("estimated_hours")),
				'start_date' => date("Y-m-d"),
				'due_date' => date('Y-m-d', strtotime($due_date)),
                'task_type' => $task_type,
                'sprint_id' => ((isset($sprint_name) && !empty($sprint_name)) ? $sprint_name : NULL),
                'cr_id' => ((isset($cr_id) && !empty($cr_id)) ? $cr_id : NULL),
                'task_status' => $pending_status,
                'status' => TRUE,
				'created_by' => $current_user,
				'updated_by' => $current_user,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				'is_delete' => FALSE,
            );
           
            $this->db->insert("task_masters", $tasks_data);
            $insert_id = $this->db->insert_id();
            //Insert data into task_assign_users
            if($insert_id && $assignee_array && !empty($assignee_array)){
                foreach ($assignee_array as $key => $value) {
                    $assign_billable_hours = trim($value->assign_billable_hours);
                    $assign_estimated_hours = trim($value->assign_estimated_hours);
                    // if($assign_billable_hours){
                        $task_assign_users_data[] = array(
                            // 'id'=>$insert_id,
                            'task_id' => $insert_id,
                            'from_uacc_id' => $current_user,
                            'to_uacc_id' => $value->to_uacc_id,
                            'billable_hours' => $assign_billable_hours,
                            'estimated_hours' => $assign_estimated_hours,
                            //'actual_hours' => NULL,
                            'task_status' => $pending_status,
                            'status' => TRUE,
                            'created_by' => $current_user,
                            'updated_by' => $current_user,
                            'created_date' => date("Y-m-d H:i:s"),
                            'updated_date' => date("Y-m-d H:i:s"),
                            'is_delete' => FALSE,
                        );
                    // }
                }
                if(!empty($task_assign_users_data)){
                    $this->db->insert_batch('task_assign_users', $task_assign_users_data);
                }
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

    //Update Task data
	public function put() {
        $store_db_assignee = array();
        $task_assign_status = $this->config->item("task_assign_status");
        $pending_status = $task_assign_status[2]['key'];

		$this->db->trans_begin();
		$return_value = FALSE;
        $current_user = $this->current_user['uacc_id'];
        $task_id = trim($this->input->post("task_id_val"));
        $name = trim($this->input->post("name"));
        $sprint_name = $this->input->post("sprint_name");
        $billable_hours = trim($this->input->post("billable_hours"));
        $estimated_hours = trim($this->input->post("estimated_hours"));
        $assignee = $this->input->post("assignee");
        $assignee_array = json_decode($this->input->post("assignee_array"));
        $get_due_date = trim($this->input->post("due_date"));
        $due_date = date("Y-m-d", strtotime($get_due_date));
        $is_change_request = $this->input->post("is_change_request");
        $cr_id = $this->input->post("cr_id");

		//update
        $data = array(
            'name' => $name,
            'billable_hours' => $billable_hours,
            'estimated_hours' => $estimated_hours,
            'due_date' => $due_date,
            'updated_by' => $current_user,
            'sprint_id' => $sprint_name,
            'updated_date' => date("Y-m-d H:i:s"),
        );
        if(isset($is_change_request) && !empty($is_change_request) && isset($cr_id) && !empty($cr_id)){
            $data['task_type'] = $is_change_request;
            $data['cr_id'] = $cr_id;
        }
        
        //update task master record
        $this->db->where('id', $task_id);
        $record_update = $this->db->update('task_masters', $data);
        
        if($assignee_array && !empty($assignee_array)){
            //Get database assignee
            $get_assignee_db_data = $this->get_task_members_data($task_id);
            if($get_assignee_db_data && !empty($get_assignee_db_data)){
                foreach ($get_assignee_db_data as $key => $assign_value) {
                    $store_db_assignee[] = $assign_value['to_uacc_id'];
                }
                //Inactive all assignee
                $inactive_data = array(
                    'status' => FALSE,
                    'updated_by' => $current_user,
                    'updated_date' => date("Y-m-d H:i:s"),
                );
                $this->db->where('task_id', $task_id);
                $inactive_record = $this->db->update('task_assign_users', $inactive_data);
            }
            //Insert or Update Assignee value
            foreach ($assignee_array as $key => $value) {
                $assign_billable_hours = trim($value->assign_billable_hours);
                $assign_estimated_hours = trim($value->assign_estimated_hours);
                // if($assign_billable_hours){
                    //if assignee value get from database
                    if(!empty($store_db_assignee)){
                        $to_uacc_id = $value->to_uacc_id;
                        //if assignee already find then record will be updated
                        if(in_array($to_uacc_id, $store_db_assignee)){
                            $update_assignee_data = array(
                                'billable_hours' => $assign_billable_hours,
                                'estimated_hours' => $assign_estimated_hours,
                                'status' => TRUE,
                                "updated_by" => $current_user,
                                "updated_date" => date("Y-m-d H:i:s"),
                            );
                            $this->db->where('to_uacc_id', $to_uacc_id);
                            $this->db->where('task_id', $task_id);
                            $this->db->where('is_delete', FALSE);
                            $this->db->update('task_assign_users', $update_assignee_data);
                        }else{
                            //if new assignee then record will be inserted
                            $insert_assignee_data[] = array(
                                'task_id' => $task_id,
                                'from_uacc_id' => $current_user,
                                'to_uacc_id' => $to_uacc_id,
                                'billable_hours' => $assign_billable_hours,
                                'estimated_hours' => $assign_estimated_hours,
                                'task_status' => $pending_status,
                                'status' => TRUE,
                                'created_by' => $current_user,
                                'updated_by' => $current_user,
                                'created_date' => date("Y-m-d H:i:s"),
                                'updated_date' => date("Y-m-d H:i:s"),
                                "is_delete" => FALSE,
                            );
                        }
                    }else{
                        //if assignee value empty from database
                        $insert_assignee_data[] = array(
                            'task_id' => $task_id,
                            'from_uacc_id' => $current_user,
                            'to_uacc_id' => $to_uacc_id,
                            'billable_hours' => $assign_billable_hours,
                            'estimated_hours' => $assign_estimated_hours,
                            'task_status' => $pending_status,
                            'status' => TRUE,
                            'created_by' => $current_user,
                            'updated_by' => $current_user,
                            'created_date' => date("Y-m-d H:i:s"),
                            'updated_date' => date("Y-m-d H:i:s"),
                            "is_delete" => FALSE,
                        );
                    }
                // }
            }
            //Bulk Insert assignee record
			if($insert_assignee_data){
				$this->db->insert_batch('task_assign_users', $insert_assignee_data);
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

    //Delete Task
	function delete($id = NULL) {
		if (isset($id) && !empty($id)) {
			$current_user = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$task_data = array(
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$result_delete = $this->db->update('task_masters', $task_data);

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

    function get_datatables($allowEdit) {
		$this->_get_datatables_query($allowEdit);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
        // print_r($this->db->last_query());exit;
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
        if(isset($_POST['pro_id']) && !empty($_POST['pro_id']) ){
            $currentUserId = $this->current_user["uacc_id"];
            $pro_id = $_POST['pro_id'];
            $tasks_status_filter = $_POST['tasks_status_filter'];
            $assignee_filter = $_POST['assignee_filter'];
            $tasks_filter = $_POST['tasks_filter'];
            $cr_filter = $_POST['cr_filter'];
            $sprint_filter = $_POST['sprint_filter'];
            if($allowEdit){
                $sql_select = array(
                    't1.*',
                    'COALESCE(t4.sprint_name, t5.name) as sprintName',
                    '(SELECT COUNT(*) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE AND `status` = TRUE) AS assign_members_count',
                    '(SELECT SUM(billable_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE) AS total_billable_hours',
                    '(SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE AND `status` = TRUE) AS total_actual_hours',
                    '(SELECT SUM(estimated_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE) AS total_estimated_hours'
                );
                
                $this->db->join('project_sprints t4', 't4.id = t1.sprint_id', 'left');
                $this->db->join('project_crs t5', 't5.id = t1.cr_id', 'left'); // Left join with project_crs when sprint_id is NULL
                
            }else{
                $sql_select = array('t1.*, t3.first_name,t3.last_name,COALESCE(t4.sprint_name, t5.name) as sprintName, t2.id as taskAssignId, t2.estimated_hours as userEstimatedHours, t2.task_status as userTaskStatus, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = t1.id AND `uacc_id` = "'.$currentUserId.'"  AND `is_delete` = FALSE AND `status` = TRUE ) AS userLoggedHours');
                $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
                $this->db->join('user_accounts t3', 't2.to_uacc_id = t3.uacc_id', "inner join");
                $this->db->join('project_sprints t4', 't4.id = t1.sprint_id', "inner join");
                $this->db->join('project_crs t5', 't5.id = t1.cr_id', 'left'); // Left join with project_crs when sprint_id is NULL
                $this->db->where('t2.to_uacc_id', $currentUserId);
                $this->db->where('t2.status', TRUE);
                $this->db->where('t2.is_delete', FALSE);

            }
            $this->db->select($sql_select);
            $this->db->from($this->table. ' t1');
            // $this->db->where_not_in('task_timesheets.approved_out_office', [2, 3]);
            $this->db->where('t1.pro_id', $pro_id);
            $this->db->where('t1.status', TRUE);
            $this->db->where('t1.is_delete', FALSE);

            if($tasks_filter){
                $this->db->where('t1.id', $tasks_filter);
            }
            if($cr_filter){
                $this->db->where('t1.cr_id', $cr_filter);
            }
            if($sprint_filter){
                $this->db->where('t1.sprint_id', $sprint_filter);
            }
            if($allowEdit){
                if($assignee_filter){
                    $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
                    $this->db->where('t2.status', TRUE);
                    $this->db->where('t2.to_uacc_id', $assignee_filter);
                }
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
					$this->db->like('t1.'.$item, $_POST['search']['value']);
				} else {
					$this->db->or_like('t1.'.$item, $_POST['search']['value']);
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

    //Get Task Master details
    function get_tasks_data($task_id=NULL){
        $return_data=array();
        $this->db->select("t1.*, t2.from_uacc_id, t2.to_uacc_id, t2.billable_hours as assign_billable_hours, t2.estimated_hours as assign_estimated_hours, t2.task_status as assign_task_status, CONCAT(`t3`.`first_name`, ' ', `t3`.`last_name`) as assign_user_name ");
        $this->db->from('task_masters t1');
        $this->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
        $this->db->join('user_accounts t3', 't2.to_uacc_id = t3.uacc_id', "inner join");
        $this->db->where('t1.id', $task_id);
        $this->db->where('t1.status', TRUE);
        $this->db->where('t1.is_delete', FALSE);
        $this->db->where('t2.status', TRUE);
        $this->db->where('t2.is_delete', FALSE);
        $this->db->order_by("t3.first_name", "ASC");
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    //function get task_members table data
    function get_task_members_data($task_id = NULL){
        $return_data=array();
        $this->db->select("t1.*");
        $this->db->from('task_assign_users t1');
        $this->db->where('t1.task_id', $task_id);
        //$this->db->where('t1.status', TRUE);
        $this->db->where('t1.is_delete', FALSE);
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    //Update task status
    function updateTaskAssignStatus($taskAssignId, $taskStatus){
        if (isset($taskAssignId) && !empty($taskAssignId)) {
			$currentUserId = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$taskAssignData = array(
                "task_status" => $taskStatus,
				"updated_by" => $currentUserId,
				"updated_date" => date("Y-m-d H:i:s")
			);
			$this->db->where('id', $taskAssignId);
			$result_delete = $this->db->update('task_assign_users', $taskAssignData);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error while updating task status");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error while updating task status");
			return FALSE;
		}
    }

}