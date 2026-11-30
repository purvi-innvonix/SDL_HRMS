<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Task extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->current_user = $this->load->get_var("current_user");
		$this->load->helper('project');
		$this->load->model("projects/task_m");
		if (!($this->auth->is_privileged($this->task_m->cnt["privilege_key"], $this->task_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    public function index(){
        $output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;
		$current_user = $this->current_user["uacc_id"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
				$getPermission = get_user_roles($current_user, $pro_id);
				$responsesprint = get_sprint_details($pro_id, $current_user, false);

				if(!empty($getPermission)){
					$output_data['roles'] = $getPermission;
				}
				if(!empty($responsesprint)){
					$output_data['sprint'] = $responsesprint;
				}

				//$output_data["get_list"] = $this->project_m->index($pro_id);
				//$output_data["get_project_lead"] = get_project_lead($pro_id);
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
			"child" => $chids,
		);
		$this->load->vars("active_menu_key", $cnt_key);

        $output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
        $data['output_data'] = $output_data;
		$this->load->view('project/tasks_load', $output_data);
    }

    /**
	*Get dynamic data for listing page Tasks listing
	*/
	public function filter_data() {
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$is_add = $cnt_child["cnt_17_1_2"];
        $is_edit = $cnt_child["cnt_17_1_3"];
        $is_delete = $cnt_child["cnt_17_1_4"];
		$is_admin = $this->auth->is_admin();
		$current_user = $this->current_user["uacc_id"];
		$current_project = $_POST['pro_id'];

		$allowEdit = $allowDelete = $allowView = FALSE;
		$getPermission = get_user_roles($current_user, $current_project);

		if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE){
            $allowEdit = TRUE;
        }

		if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE){
            $allowEdit = TRUE;
        }

		$list = $this->task_m->get_datatables($allowEdit);
		$data = array();
		$no = $_POST['start'];
		$task_assign_status = $this->config->item("task_assign_status");
		$completedTask = $task_assign_status[0]['key'];
		$inProgressTask = $task_assign_status[1]['key'];
		$sr_no = 1;
		foreach ($list as $value) {
			$no++;
			$row = array();
			$edit_str = $delete_str = $arrow_link = $taskStatusIcon = NULL;
			$task_id = $pro_id = $name = $start_date = $due_date = $task_type = $cr_id = $task_status = $created_date = $updated_date = $assign_members_count = $multiple_label = $status_word = NULL;
			$arrow = $assign_user_name = $actualField = NULL;
			$billable_hours = $estimated_hours = $total_billable_hours = $total_estimated_hours = $total_actual_hours = 0;
			$task_id = $value->id;
			$pro_id = $value->pro_id;
			$name = $value->name;
			$sprintName = $value->sprintName;
			$billable_hours = substr($value->billable_hours, 0, -3);
			$estimated_hours = substr($value->estimated_hours, 0, -3);
			$start_date = $value->start_date;
			$due_date = $value->due_date;
			$task_type = $value->task_type;
			$cr_id = $value->cr_id;
			$task_status = $value->task_status;
			$created_date = $value->created_date;
			$updated_date = $value->updated_date;
			$total_billable_hours = $value->total_billable_hours;
			$total_estimated_hours = $value->total_estimated_hours;
			$assign_members_count = $value->assign_members_count;
			$arrow_link = "javascript:void(0)";

			if($value->total_actual_hours){
				$total_actual_hours = substr($value->total_actual_hours, 0, -3);
			}

			if($assign_members_count > 1){
				$arrow = "<a  data-id='".$task_id."' class='custom-arrow-link tasks-list-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a><a href='".$arrow_link."'>".$sr_no."</a>";
				$assign_user_name = "Multiple";
			}else if($assign_members_count <= 1){
				$arrow = "<span class='no-pro-arrow'></span>".$sr_no;
				$get_data = $this->task_m->get_task_details($task_id, $single_row=TRUE);
				if($get_data){
					$taskAssignId = $get_data->id;
					$assign_user_name = $get_data->assign_user_name;
					$total_billable_hours = ($get_data->billable_hours) ? substr($get_data->billable_hours, 0, -3) : 0;
					$total_estimated_hours = ($get_data->estimated_hours) ? substr($get_data->estimated_hours, 0, -3) : 0;
					$total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
					$task_status = $get_data->task_status;
					if($is_admin || $allowEdit){
						if($task_status == $inProgressTask){
							if($total_actual_hours){
								$taskStatusIcon = "<li><a title='Mark as completed' data-index='true' class='mark-completed-task' task-id='".$task_id."' data-id= '".$taskAssignId."' href='javascript:void(0);'><i class='icon-task theme-color'></i></a></li>";
							}
						}else if($task_status == $completedTask){
							$taskStatusIcon = "<li><a title='Mark as In progress' data-index='true' class='mark-progress-task' task-id='".$task_id."' data-id= '".$taskAssignId."' href='javascript:void(0);'><i class='icon-rotate-ccw3 theme-color'></i></a></li>";
						}
					}
				}
			}

			foreach ($task_assign_status as $list_key => $list_value) {
                if (intval($list_value["key"]) == $task_status) {
                    $status_word = ucwords($list_value["value"]);
                }
            }
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-task-list' data-id= '".$task_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
				$delete_str = "<li><a data-id= '".$task_id."' data-toggle='modal' data-target='#tasks_delete_modal' title='Delete' data-popup='tooltip' class='tasklist_delete_btn text-danger' ><i class='icon-bin'></i></a></li>";
			}

			//compare two times
			$actualField = $total_actual_hours." h";
			$comBillingHours =  strtotime($billable_hours);
			$comActualHours = strtotime($total_actual_hours);
			if($comActualHours > $comBillingHours){
				$actualField = "<span class='text-danger'>". $total_actual_hours." h" ."</span>";
			}

			$dueDateField = date('j M, Y', strtotime($due_date));
			$comDueDate = strtotime($due_date);
			$comCurrentDate = strtotime(date('Y-m-d'));
			if($comDueDate < $comCurrentDate && $task_status != $completedTask){
				$dueDateField = "<span class='text-danger'>". $dueDateField ."</span>";
			}

			$row[] = $arrow;
			$row[] = $name;
			$row[] = $assign_user_name;
			$row[] = $sprintName;
			$row[] = $status_word;
			$row[] = $billable_hours." h";
			$row[] = $estimated_hours." h";
			$row[] = $actualField;
			$row[] = $dueDateField;
			$row[] = "<ul class='icons-list'>" . $taskStatusIcon.  $edit_str . $delete_str . "</ul>";
			$row[] = $created_date;
			$data[] = $row;
			$sr_no++;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->task_m->count_all($allowEdit),
			"recordsFiltered" => $this->task_m->count_filtered($allowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
	/**
	 * Get base task for sprint
	 */
	public function getSprintBaseTask($sprint_id = NULL , $user_id = NULL) {
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$sprint_id = trim($this->input->post("sprint_id"));
					$uacc_id = trim($this->input->post("uacc_id"));
					$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
					if(isset($sprint_id) && !empty($sprint_id) && is_numeric($sprint_id)){
						$isTimeSheet = false;
						$response = get_tasks_details_timesheet($sprint_id, $uacc_id, $isTimeSheet);
						if($response){
							$is_success = TRUE;
						}
					}else{
						$message =  "Invalid project id";	
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
	/**
	 * Get CR Base Task
	 */
	public function getCRBaseTask($cr_id = NULL , $user_id = NULL) {
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$cr_id = trim($this->input->post("cr_id"));
					$uacc_id = trim($this->input->post("uacc_id"));
					$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
					if(isset($cr_id) && !empty($cr_id) && is_numeric($cr_id)){
						$isTimeSheet = false;
						$response = get_cr_tasks_details($cr_id, $uacc_id, $isTimeSheet);
						if($response){
							$is_success = TRUE;
						}
					}else{
						$message =  "Invalid project id";	
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//User have view permission call function
	public function view_filter_data() {
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_2"];
		$allowEdit = $allowDelete = $allowView = FALSE;

		$list = $this->task_m->get_datatables($allowEdit);
		$data = array();
		$no = $_POST['start'];
		$task_assign_status = $this->config->item("task_assign_status");
		$completedTask = $task_assign_status[0]['key'];
		$inProgressTask = $task_assign_status[1]['key'];
		$sr_no = 1;
		foreach ($list as $value) {
			$no++;
			$row = array();
			$edit_str = $delete_str = $arrow_link = $taskStatusIcon = NULL;
			$task_id = $pro_id = $name = $start_date = $due_date = $task_type = $cr_id = $task_status = $created_date = $updated_date = $assign_members_count = $multiple_label = $status_word = NULL;
			$arrow = $assign_user_name = $actualField = NULL;
			$billable_hours = $estimated_hours = $total_billable_hours = $total_estimated_hours = $total_actual_hours = $actual_hours = 0;
			$dueDateField = NULL;

			$task_id = $value->id;
			$pro_id = $value->pro_id;
			$taskAssignId = $value->taskAssignId;
			$firstName = $value->first_name;
			$lastName = $value->last_name;
			$assign_user_name = $firstName." ".$lastName;
			$name = $value->name;
			$estimated_hours = $value->userEstimatedHours;
			$actual_hours = $value->userLoggedHours;
			$start_date = $value->start_date;
			$due_date = $value->due_date;
			$task_type = $value->task_type;
			$task_status = $value->userTaskStatus;
			$created_date = $value->created_date;
			$updated_date = $value->updated_date;
			$arrow_link = "javascript:void(0)";

			foreach ($task_assign_status as $list_key => $list_value) {
                if (intval($list_value["key"]) == $task_status) {
                    $status_word = ucwords($list_value["value"]);
                }
            }

			$total_estimated_hours = ($estimated_hours) ? substr($estimated_hours, 0, -3) : 0 ;
			$total_actual_hours = ($actual_hours) ? substr($actual_hours, 0, -3) : 0 ;

			if($task_status == $inProgressTask){
				$taskStatusIcon = "<li><a title='Mark as completed' class='mark-completed-task' task-id='".$task_id."' data-id= '".$taskAssignId."' href='javascript:void(0);'><i class='icon-task theme-color'></i></a></li>";
			}
		
			//compare two times
			$actualField = $total_actual_hours." h";
			if($estimated_hours && $actual_hours){
				$comEstimatedHours =  strtotime($estimated_hours);
				$comActualHours = strtotime($actual_hours);
				if($comActualHours > $comEstimatedHours){
					$actualField = "<span class='text-danger'>". $total_actual_hours." h" ."</span>";
				}
			}

			$dueDateField = date('j M, Y', strtotime($due_date));
			$comDueDate = strtotime($due_date);
			$comCurrentDate = strtotime(date('Y-m-d'));
			if($comDueDate < $comCurrentDate && $task_status != $completedTask){
				$dueDateField = "<span class='text-danger'>". $dueDateField ."</span>";
			}

			$row[] = $sr_no;
			$row[] = $name;
			$row[] = $status_word;
			$row[] = $total_estimated_hours. " h";
			$row[] = $actualField;
			$row[] = $dueDateField;
			$row[] = "<ul class='icons-list'>" . $taskStatusIcon. "</ul>";
			$row[] = $created_date;
			$data[] = $row;
			$sr_no++;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->task_m->count_all($allowEdit),
			"recordsFiltered" => $this->task_m->count_filtered($allowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//on validation ajax request check task name exists or not
	public function task_name_exists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$task_name = trim($this->input->post("task_name"));
			$pro_id = trim($this->input->post("pro_id"));
			$task_id_val = trim($this->input->post("task_id_val"));
			$this->db->select('t1.id');
			$this->db->from('task_masters t1');
			$this->db->where("t1.pro_id", $pro_id);
			$this->db->where("t1.name", $task_name);
			$this->db->where("t1.is_delete", FALSE);
			if(!empty($task_id_val) && isset($task_id_val)){
				$this->db->where_not_in('t1.id', $task_id_val);
			}
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$message = "Task name ".$task_name." already existed";
				$is_success = TRUE;
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}
	
	//call back validation check for task name already exists or not
	public function tasknameExists() {
		$task_name = trim($this->input->post("name"));
		$pro_id = trim($this->input->post("pro_id"));
		$task_id_val = trim($this->input->post("task_id_val"));
		$this->db->select('t1.id');
        $this->db->from('task_masters t1');
		$this->db->where("t1.pro_id", $pro_id);
		$this->db->where("t1.name", $task_name);
		$this->db->where("t1.is_delete", FALSE);
		if(!empty($task_id_val) && isset($task_id_val)){
			$this->db->where_not_in('t1.id', $task_id_val);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('tasknameExists',"Task name ".$task_name." already existed");
			return False;
		} else {
			return true;
		}
	}

	//check if any empty fields of assignee billable hours
	public function assigneeBillableHours(){
		$return_data = TRUE;
		$assignee_array = json_decode($this->input->post("assignee_array"));
		foreach ($assignee_array as $key => $value) {
			$assign_billable_hours = trim($value->assign_billable_hours);
			if(empty($assign_billable_hours)){
				$return_data = FALSE;
			}
		}
		return $return_data;
	}
    
    //callback validation to check due date is between project start and end date.
	public function checkrange() {
		$pro_id = trim($this->input->post("pro_id"));
		$dueDate = trim($this->input->post("due_date"));
		$get_project_data = array();
		$get_project_data = get_project_data($pro_id); //get all project data
		$convertStartDate = $get_project_data->project_start_date; //get project start date
		$convertEndDate = $get_project_data->project_expected_end_date; //get project end date
		$project_start_date = date("d-m-Y", strtotime($convertStartDate));
		$project_end_date =  date("d-m-Y", strtotime($convertEndDate));
		if((strtotime($dueDate) >= strtotime($project_start_date)) && (strtotime($dueDate) <= strtotime($project_end_date)) ){
			return TRUE;
		} else {
			$this->form_validation->set_message('checkrange',"Due date is not between project start and end dates");
			return FALSE; 
		}
	}

    public function post(){
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_2"];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->current_user["uacc_id"];
		$current_project = $_POST['pro_id'];
		$getPermission = get_user_roles($current_user, $current_project); //get roles permission
		
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				//Add validation for billable and estimated hours not allowed 0 hours to inset record
				// removed validations to by forget the estimated hours by parth
				// if($_POST['assi_bill_hours'] == '00:00' || $_POST['assi_estimated_hours'] == '00:00' ){
				// 	$message = "Please enter valid hours in billable and estimated hours field";
				// 	$this->auth->clear_messages();
				// 	echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				// 	return;
				// }
				if (isset($_POST) & !empty($_POST)) {
                    $validation_rules = array(
                        array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
                        array('field' => 'name', 'label' => 'name', 'rules' => 'trim|required'),
                        array('field' => 'assignee[]', 'label' => 'assignee', 'rules' => 'trim|required'),
                        // array('field' => 'billable_hours', 'label' => 'billable hours', 'rules' => 'trim|required'),
						// array('field' => 'estimated_hours', 'label' => 'estimated hours', 'rules' => 'trim|required'),
						array('field' => 'due_date', 'label' => 'due date', 'rules' => 'trim|required'),
						// array('field' => 'assignee_total_hrs', 'label' => 'assignee total hours', 'rules' => 'trim|required'),
                    );
                    if(isset($_POST['is_change_request']) && ($_POST['is_change_request'] == "on") ){
                        array_push($validation_rules, array('field' => 'cr_id', 'label' => 'change request id', 'rules' => 'trim|required|numeric'));
					}
					if(!isset($_POST['is_change_request'])){
						array_push($validation_rules, array('field' => 'sprint_name', 'label' => 'sprint_name', 'rules' => 'trim|required'));
					}
        
					// $assignee_array = json_decode($this->input->post("assignee_array"));
					// if (!empty($assignee_array)) {
					// 	foreach ($stakeholder as $id => $data) {
					// 		$this->form_validation->set_rules('stakeholder[' . $id . '][uacc_id]', 'user account', 'required|trim');
					// 	}
					// }

                    $this->form_validation->set_rules($validation_rules);
                    if ($this->form_validation->run() === true) {
						$task_name = trim($this->input->post("name"));
						$task_billable_hours = trim($this->input->post("billable_hours") ?? "00:00:00");
						$assignee_total_hrs = trim($this->input->post("assignee_total_hrs") ?? "00:00:00");						
						// if($this->tasknameExists()){
							if($this->checkrange()){ //check task added between project start and end date
								// if(compare_task_assignee_hours($task_billable_hours, $assignee_total_hrs)){
									if($this->task_m->post()){
										$is_success = TRUE;
										$message = "Task has been added.";
									} else {
										$message = $this->auth->set_error_message("Error while inserting record");
									}
								// }else{
								// 	$message = "Assignee billable hours not more than task billable hours";
								// }
							}else{
								$message = "Due date is not between project start and end dates";
							}
						// }else{
						// 	$message = "Task name ".$task_name." already existed";
						// }
                    } else {
                        $message = $this->auth->set_error_message("Please Correct the form error");
                    }	
				}else {
					$message =  "Server encounter an error";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}

	//Task Update
	public function put(){
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		$current_user = $this->current_user["uacc_id"];
		$current_project = $_POST['pro_id'];
		$getPermission = get_user_roles($current_user, $current_project); //get roles permission

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST["edit_task_submit"])) {
						$validation_rules = array(
							array('field' => 'task_id_val', 'label' => 'task id', 'rules' => 'trim|required|numeric'),
							array('field' => 'name', 'label' => 'name', 'rules' => 'trim|required'),
							array('field' => 'assignee[]', 'label' => 'assignee', 'rules' => 'trim|required'),
							array('field' => 'sprint_name', 'label' => 'sprint_name', 'rules' => 'trim|required'),
							// array('field' => 'billable_hours', 'label' => 'billable hours', 'rules' => 'trim|required'),
							// array('field' => 'estimated_hours', 'label' => 'estimated hours', 'rules' => 'trim|required'),
							array('field' => 'due_date', 'label' => 'due date', 'rules' => 'trim|required'),
							// array('field' => 'assignee_total_hrs', 'label' => 'assignee total hours', 'rules' => 'trim|required'),
						);
						if (isset($_POST['is_change_request']) && !empty($_POST['is_change_request'])) {
							array_push($validation_rules, array('field' => 'cr_id', 'label' => 'change request', 'rules' => 'trim|required'));
						}

						$this->form_validation->set_rules($validation_rules);
						if ($this->form_validation->run() === true) {
							$task_id = $_POST['task_id_val'];
							$task_name = trim($this->input->post("name"));
							$task_billable_hours = trim($this->input->post("billable_hours") ?? "00:00:00");
							$assignee_total_hrs = trim($this->input->post("assignee_total_hrs") ?? "00:00:00");							
							if (is_numeric($task_id) && !empty($task_id) && isExistsTaskId($task_id)) {
								//if($this->assigneeBillableHours()){
								// code commented for by forgeting the estimated hours and billable hours by parth
									// if($this->tasknameExists()){
										// if(compare_task_assignee_hours($task_billable_hours, $assignee_total_hrs)){
											if ($this->task_m->put($task_id)) {
												$is_success = TRUE;
												$message = "Task has been updated.";
											}else{
												$message = $this->auth->set_error_message("Error while inserting record");
											}
										// }else{
										// 	$message = "Assignee billable hours not more than task billable hours";
										// }
									// }else{
									// 	$message = "Task name ".$task_name." already existed";
									// }
								// }else{
								// 	$message = "Please enter assignee billable hours";
								// }
							}else{
								$message = "Task has been not found";
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					} else {
						$message = $this->auth->set_error_message("Invalid request");
					}
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Delete task
	public function delete($id = NULL, $pro_id = NULL) {
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_4 = $chids["cnt_17_1_4"];
		$message = NULL;
		$is_success = FALSE;

		$current_user = $this->current_user["uacc_id"]; //current user
		$getPermission = get_user_roles($current_user, $pro_id); //get permission of selected project

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
				if (isset($id) && !empty($id)) {
					if ($this->task_m->delete($id)) {
						$message = "Task has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removing task";
					}		
				} else {
					$message = "Task has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//get multiple assignee users
	public function get_multiple_assignee(){
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$chids = $child["childs"];
		$cnt_17_1_1 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if(is_numeric($_POST['task_id'])){	
					$task_id = $_POST['task_id'];
					$response = $this->task_m->get_task_details($task_id);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error while getting data");
					}
				}else {
					$message =  "Requested data has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
    
	//get task details
	public function get_tasks_details(){
		$output_data = array();
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_1 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if(is_numeric($_POST['task_id'])){	
					$task_id = $_POST['task_id'];
					$response = $this->task_m->get_tasks_data($task_id);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error while getting data");
					}
				}else {
					$message =  "Requested data has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//update task status as mark completed
	public function updateTaskAssignStatus(){
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_1 = $chids["cnt_17_1_1"];
		$is_admin = $this->auth->is_admin();
		$currentUserId = $this->task_m->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$storeStatus = array();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$taskAssignId = trim($this->input->post("taskAssignId"));
			$taskId = trim($this->input->post("taskId"));
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || isTaskAssignUser($taskAssignId, $currentUserId)) {
				if($taskAssignId && $taskId){
					$task_assign_status = $this->config->item("task_assign_status");
            		$completedTask = $task_assign_status[0]['key'];
					if($this->task_m->updateTaskAssignStatus($taskAssignId, $completedTask)){
						$is_success = TRUE;
						$message = "Task status completed successfully";
						//check that, if array contain all task is completed then make task status is completed
						$getTaskAssignee = getTaskAssigneeDetails(NULL, $taskId);
						if(!empty($getTaskAssignee)){
							foreach ($getTaskAssignee as $key => $value) {
								$storeStatus[] = $value['task_status'];
							}
							if(!empty($storeStatus)){
								if(count(array_count_values($storeStatus)) == 1 && $storeStatus[0] == $completedTask){
									updateTaskMasterStatus($taskId, $completedTask);
								}
							}
						}
					}else{
						$message = $this->auth->set_error_message("Error while update task status");
					}
				}else{
					$message = $this->auth->set_error_message("Required parameter not found");
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Update task status
	public function updateTaskInprogress(){
		$cnt = $this->task_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$is_admin = $this->auth->is_admin();
		$currentUserId = $this->task_m->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$storeStatus = array();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$taskAssignId = trim($this->input->post("taskAssignId"));
			$pro_id = trim($this->input->post("pro_id"));
			$taskId = trim($this->input->post("taskId"));
			$getPermission = get_user_roles($currentUserId, $pro_id); //get permission of selected project

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
				if($taskAssignId && $pro_id && $taskId){
					$getProjectData = get_project_data($pro_id);
					if($getProjectData->status){
						$task_assign_status = $this->config->item("task_assign_status");
						$completedTask = $task_assign_status[0]['key'];
						$inProgressTask = $task_assign_status[1]['key'];
						$getAssignData = getTaskAssigneeDetails($taskAssignId);
						if($getAssignData){
							$assignData = $getAssignData[0];
							$taskStatus = $assignData['task_status'];
							if($taskStatus == $completedTask){
								if($this->task_m->updateTaskAssignStatus($taskAssignId, $inProgressTask)){
									$is_success = TRUE;
									$message = "Task status in-progress successfully";
									//check that, if array contain any one task is in-progress then make task status is in-progress
									$getTaskAssignee = getTaskAssigneeDetails(NULL, $taskId);
									if(!empty($getTaskAssignee)){
										foreach ($getTaskAssignee as $key => $value) {
											$storeStatus[] = $value['task_status'];
										}
										if(!empty($storeStatus)){
											if (in_array($inProgressTask, $storeStatus)){
												updateTaskMasterStatus($taskId, $inProgressTask);
											}
										}
									}
								}else{
									$message = $this->auth->set_error_message("Error while update task status");
								}
							}else{
								$message = $this->auth->set_error_message("Only completed task allow to add in-progress status");
							}
						}else{
							$message = $this->auth->set_error_message("Data not found");
						}
					}else{
						$message = $this->auth->set_error_message("Project is archived,so not allow to change task status");
					}
				}else{
					$message = $this->auth->set_error_message("Required parameter not found");
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

}