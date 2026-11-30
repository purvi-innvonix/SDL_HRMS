<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Timesheet extends My_CI_controller {

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->load->helper('project');
		$this->load->model("timesheet/timesheet_m");
		$this->current_user = $this->load->get_var("current_user");
		if (!($this->auth->is_privileged($this->timesheet_m->cnt["privilege_key"], $this->timesheet_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }
    
    public function index() {
        $cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
        $is_success = FALSE;
		
        $output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		
        if ($this->auth->is_privileged($this->timesheet_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
        }
		$holidays = get_holiday_list();
		$output_data['holidays'] = $holidays;
        $this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "timesheet_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	//Display listing data
	public function filter_data() {
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$employee_id = $_POST['user_account'];
		}else{
			$employee_id = $this->current_user["uacc_id"];
		}

		$list = $this->timesheet_m->get_datatables();
		$data = array();
		$logged_date_filter = $_POST['logged_date_filter'];
		$no = $_POST['start'];
		// echo "<pre>";print_r($list);exit;
		$sr_no = 1;
		foreach ($list as $value) {
			$no++;
			$row = array();
			$edit_str = NULL;
			$delete_str = NULL;
			$id = $taskId = $project_name = $task_name = $description = $logged_hours = $created_date = $updated_date = $logged_date = $office_hours = $total_logged_hours_day = NULL;
			$is_working_days_timesheet = FALSE;

			$id = $value->id;
			$taskId = $value->task_id;
			$project_name = $value->project_name;
			$task_name = $value->task_name;
			$description = $value->description;
			$logged_date = $value->logged_date;
			$logged_hours = $value->logged_hours;
			$created_date = $value->created_date;
			$updated_date = $value->updated_date;
			$total_logged_hours_day = $value->total_logged_hours_day;
			$office_hours = $value->office_hours;
			$start_time = $value->start_task_hours;
			$end_time = $value->end_task_hours;

			//check timesheet x working days
			if(is_timesheet_log_current_gap($logged_date) || $is_admin){
				$is_working_days_timesheet = TRUE;

				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-timesheet-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";

				$delete_str = "<li><a href='' data-toggle='modal' data-task-id='".$taskId."' data-target='#timesheet_delete_modal' title='Delete' data-popup='tooltip' class='timesheet-delete-btn text-danger' data-id='" . $id . "'><i class='icon-bin'></i></a></li>";
			}

			$row[] = $sr_no;
			$row[] = $project_name;
			$row[] = $task_name;
			$row[] = $description;
			$row[] = $start_time;
			$row[] = $end_time;
			$row[] = $logged_hours." h";
			$row[] = "<ul class='icons-list timesheet-icon-list' data-allow='".$is_working_days_timesheet."'>" . $edit_str . $delete_str . "</ul>";
			$row[] = $created_date;
			$data[] = $row;
			
			$sr_no++;
		}
		if($total_logged_hours_day){
			$log_hours = $total_logged_hours_day." hours";
		}else{
			$log_hours = "00:00";
		}

		if(isset($logged_date_filter) && !empty($logged_date_filter)){
			$filter_loggged_date = date("d-m-Y", strtotime($logged_date_filter));
		}
		$officeHours = getMonthlyAverageTimeUsingParameter($employee_id, NULL, NULL, $filter_loggged_date, $filter_loggged_date, false, NULL);
          
		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->timesheet_m->count_all(),
			"recordsFiltered" => $this->timesheet_m->count_filtered(),
			"data" => $data,
			"office_hours" => $officeHours['monthly'][$employee_id]['average_hours'],
			"day_log_hours" => $log_hours,
			"is_working_days_gap" => is_timesheet_log_current_gap($logged_date_filter),
			"is_working_days_timesheet" => is_working_days_timesheet($logged_date_filter),
		);
		//output to json format
		echo json_encode($output);
	}
		/**
	 * Get dynamic load data for the approval of timesheet hours 
	 */

	 public function filter_data_approval() {
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$list = $this->timesheet_m->get_datatables_approval();
		$list1 = $list["data"];
		$data = array();
		$current_uacc_id = $this->current_user["uacc_id"];
		$no = $_POST['start'];
		$sr_no = 1;
		foreach ($list1 as $value) {
			$no++;
			$row = array();
			$edit_str = NULL;
			$delete_str = NULL;
			$approve_str = NULL;
			$reject_str = NULL;
			$id = $taskId = $project_name = $task_name = $description = $logged_hours = $created_date = $updated_date = $logged_date = $office_hours = $total_logged_hours_day = NULL;
			$is_working_days_timesheet = FALSE;
			$td6_str = NULL;


			
			$taskId = $value->task_id;
			$task_name = $value->task_name;
			$description = $value->description;
			$logged_date = $value->logged_date;
			$employee_name = $value->name;
			$is_approved = $value->approved_out_office;
			$logged_hours = $value->logged_hours;
			$id = $value->id;
			$uacc_id = $value->uacc_id;
			$updated_by = strtoupper($value->updated_by_name);

			

			if($is_approved == 2){
				$approve_str = "<li><a title='Approve' data-popup='tooltip'  class='approve_out_office' data-id='" . $id . "' href='javascript:;'><i class='icon-checkmark4 theme-color font-lg'></i></a></li>";	
				$td6_str = '<span class="label label-danger">Rejected</span>';
			}
			
			if($is_approved == 3){
				$td6_str = '<span class="label label-info">pending</span>';
				$reject_str = "<li><a title='Reject' data-popup='tooltip' class='reject_out_office' href='javascript:;' data-id='" . $id . "'><i class='icon-cross2 theme-color font-lg'></i></a></li>";
				$approve_str = "<li><a title='Approve' data-popup='tooltip'  class='approve_out_office' data-id='" . $id . "' href='javascript:;'><i class='icon-checkmark4 theme-color font-lg'></i></a></li>";
				$updated_by = "-";
			}
			$delete_str = "<li><a href='javascript:;' title='Delete' data-popup='tooltip' class='approval_delete_button text-danger' data-id='" . $id . "'><i class='icon-bin'></i></a></li>";
			if($is_approved == 1){
				$reject_str = "<li><a title='Reject' data-popup='tooltip' class='reject_out_office' href='javascript:;' data-id='" . $id . "'><i class='icon-cross2 theme-color font-lg'></i></a></li>";
				$td6_str = '<span class="label label-success">approved</span>';
				$delete_str = NULL;
			}
			if($uacc_id	== $current_uacc_id){
				$approve_str = NULL;
				$reject_str = NULL;
				$reject_str = NULL;
				if($is_approved == 1){
					$delete_str = NULL;
				}
			}

			$row[] = $sr_no;
			$row[] = $employee_name;
			$row[] = $logged_date;
			$row[] = $task_name;
			$row[] = $description;
			$row[] = $logged_hours." h";
			$row[] = $updated_by;
			$row[] = $td6_str;
			$row[] = "<ul class='icons-list'>". $approve_str . $reject_str . $delete_str .  "</ul>";
			$row[] = $created_date;
			$data[] = $row;
			
			$sr_no++;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"data" => $data,
		);
		$output["users"] = $list["users"];
		echo json_encode($output);
	 }

	/**
	 * Function for the approval of out office timesheet
	*/
	function approve_hours(){
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$message = $response = NULL;
		$is_success = FALSE;
		$current_uacc_id = $this->auth->get_user_id();
		$id = $this->input->post("data_id");
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$response = $this->timesheet_m->approve_out_office($id);
					if($response){
						$is_success = TRUE;
						$message = "Out of office hours approved successfully";
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
		}
		else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		exit;
	
	}
	/**
	 * Reject out office timesheet hours
	 */
	function reject_hours(){
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$message = $response = NULL;
		$is_success = FALSE;
		$current_uacc_id = $this->auth->get_user_id();
		$id = $this->input->post("data_id");
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$response = $this->timesheet_m->reject_out_office($id);
					if($response){
						$is_success = TRUE;
						$message = "Out of office hours rejected successfully";
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		exit;
	}

	/**
	 * Delete out office timesheet hours
	*/
	function delete_hours(){
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$message = $response = NULL;
		$is_success = FALSE;
		$current_uacc_id = $this->auth->get_user_id();
		$id = $this->input->post("data_id");
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$response = $this->timesheet_m->delete_out_office($id);
					if($response){
						$is_success = TRUE;
						$message = "Out of office hours deleted successfully";
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		exit;
	}

	//get projects
	public function get_projects(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = $response = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$uacc_id = trim($this->input->post("uacc_id"));
					$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
					$response = get_projects_details($uacc_id);
					if($response){
						$is_success = TRUE;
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
	
	//get tasks
	// public function get_tasks(){
	// 	$output_data = array();
	// 	$cnt = $this->timesheet_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_27_1";
	// 	$child = $cnt_child[$cnt_key];
	// 	$message = $response = NULL;
	// 	$is_success = FALSE;
	// 	$is_admin = $this->auth->is_admin();
	// 	$current_uacc_id = $this->auth->get_user_id();

	// 	if ($this->input->is_ajax_request()) {
	// 		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 			if (isset($_POST) & !empty($_POST)) {
					
	// 				$sprint_id = trim($this->input->post("sprint_id"));
	// 				$uacc_id = trim($this->input->post("uacc_id"));
	// 				$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
	// 				if(isset($sprint_id) && !empty($sprint_id) && is_numeric($sprint_id)){
	// 					$isTimeSheet = false;
	// 					$response = get_tasks_details_timesheet($sprint_id, $uacc_id, $isTimeSheet);
	// 					if($response){
	// 						$is_success = TRUE;
	// 					}
	// 				}else{
	// 					$message =  "Invalid project id";	
	// 				}
	// 			}else {
	// 				$message =  "Server encounter an error";
	// 			}
	// 		}else {
	// 			$message = $this->config->item("access_right_msg");
	// 		}
	// 		$this->auth->clear_messages();
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
	// 	} else {
    //         $this->auth->set_error_message("Invalid method");
    //         $this->session->set_flashdata($this->auth->get_messages_array());
    //         redirect(base_url());
	// 	}
	// }
	public function get_tasks(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = $response = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$pro_id = trim($this->input->post("pro_id"));
					$uacc_id = trim($this->input->post("uacc_id"));
					$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
					if(isset($pro_id) && !empty($pro_id) && is_numeric($pro_id)){
						$isTimeSheet = false;
						$response = get_tasks_details($pro_id, $uacc_id, $isTimeSheet);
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


	// Get sprints based on project
	public function get_sprint_data(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = $response = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$pro_id = trim($this->input->post("pro_id"));
					$uacc_id = trim($this->input->post("uacc_id"));
					$uacc_id = (!empty($uacc_id) ? $uacc_id : NULL);
					if(isset($pro_id) && !empty($pro_id) && is_numeric($pro_id)){
						$isTimeSheet = false;
						$response = get_sprint_details($pro_id, $uacc_id, $isTimeSheet);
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

	//callback to check logged date is between project strat or end date
	public function checkStartTimeDate() {
		$pro_id = $timeLoggedDate = NULL;
		$pro_id = trim($this->input->post("project_name"));
		$timeLoggedDate = date('d-m-Y');
	
		$get_project_data = array();
		$get_project_data = get_project_data($pro_id); //get all project data
		$convertStartDate = $get_project_data->project_start_date; //get project start date
		$convertEndDate = $get_project_data->project_expected_end_date; //get project end date
		$project_start_date = date("d-m-Y", strtotime($convertStartDate));
		$project_end_date =  date("d-m-Y", strtotime($convertEndDate));
		if((strtotime($timeLoggedDate) >= strtotime($project_start_date)) && (strtotime($timeLoggedDate) <= strtotime($project_end_date)) ){
			return TRUE;
		} else {
			$this->form_validation->set_message('checkStartTimeDate',"Logged date is not between project start and end dates");
			return FALSE; 
		}
	}

	//Start timer
	public function start_timer(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST['start-timer'])) {
					$validation_rules = array(
						array('field' => 'project_name', 'label' => 'project name', 'rules' => 'trim|required'),
						// array('field' => 'sprint_name', 'label' => 'sprint name', 'rules' => 'trim|required'),
						array('field' => 'task_name', 'label' => 'task name', 'rules' => 'trim|required'),
						array('field' => 'description', 'label' => 'description', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$taskId = $this->input->post("task_name");
						if($this->timesheet_m->is_stop_timer()){
							if(isTaskNotCompleted($taskId)){
								$logged_date = date('Y-m-d');
								// if(is_working_days_timesheet($logged_date)){
									/** Removed the condition for the project end date -- Parth */
									// if($this->checkStartTimeDate()){ //check task added between project start and end date
										if($this->timesheet_m->start_timer()){
											$is_success = TRUE;
											$message =  "Timer is started";
										} else {
											$message = $this->auth->set_error_message("Error while starting timer");
										}
									// }else{
									// 	$message = "Logged date is not between project start and end dates";
									// }
								// }else{
								// 	$message = $this->auth->set_error_message("Not allow to start timer on leave");
								// }
							}else{
								$message = $this->auth->set_error_message("Completed task not allow to add in timesheet");
							}
						}else{
							$message = $this->auth->set_error_message("Timer is already started");
						}
					}else {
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

	//Stop timer
	public function stop_timer(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST['stop-timer'])) {
					$validation_rules = array(
						array('field' => 'project_name', 'label' => 'project name', 'rules' => 'trim|required'),
						// array('field' => 'sprint_name', 'label' => 'sprint name', 'rules' => 'trim|required'),
						array('field' => 'task_name', 'label' => 'task name', 'rules' => 'trim|required'),
						array('field' => 'description', 'label' => 'description', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if($this->timesheet_m->is_start_timer()){
							/** Removed the condition for the project end date -- Parth */
							// if($this->checkStartTimeDate()){ //check task added between project start and end date
								if($this->timesheet_m->stop_timer()){
									$is_success = TRUE;
									$message =  "Timer is stopped";
								} else {
									$message = $this->auth->set_error_message("Error while stopping timer");
								}
							// }else{
							// 	$message = "Logged date is not between project start and end dates";
							// }
						}else{
							$message = $this->auth->set_error_message("No any timer is started");
						}
					}else {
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

	//Get currently started timesheet data
	public function get_running_request(){
		
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$response = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$get_current_request = $this->timesheet_m->is_start_timer($row_return = TRUE, $all_row_data = TRUE);
				if($get_current_request){
					$logged_date = $get_current_request->logged_date;
					$start_task_hours = $get_current_request->start_task_hours;
					$end_task_hours = $get_current_request->end_task_hours;
					$pro_id = $get_current_request->pro_id;
					$task_id = $get_current_request->task_id;
					$description = $get_current_request->description;
					$sprint_id = $get_current_request->sprint_id;
					$out_office = $get_current_request->out_office;
					if(empty($end_task_hours)){
						$end_task_hours = date("H:i:s");
					}
					$logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
					if($logged_hours){
						$is_success = TRUE;
						$ex_log_hours = explode(":",$logged_hours);
						$response['t_h'] = trim($ex_log_hours[0]);
						$response['t_m'] = trim($ex_log_hours[1]);
						$response['t_s'] = trim($ex_log_hours[2]);
						$response['logged_hours'] = trim($logged_hours);
						$response['pro_id'] = trim($pro_id);
						$response['task_id'] = trim($task_id);
						$response['sprint_id'] = trim($sprint_id);
						$response['description'] = strip_tags(trim(str_replace('&nbsp;', '', $description)));
						$response['out_office'] = trim($out_office);
					}else{	
						$this->auth->set_error_message("Current start timer getting data error");
					}
				}
			}else {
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

	//Get timesheet data
	public function get_timesheet_data(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->timesheet_m->current_user['uacc_id'];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$timesheet_id = $_POST['timesheet_id'];
				if ($timesheet_id && !empty($timesheet_id) && is_numeric($timesheet_id)) {
					$get_timesheet_data = get_timesheet_details($timesheet_id);
					if($get_timesheet_data){
						$uacc_id = $get_timesheet_data->uacc_id;
						if($is_admin || $uacc_id == $current_user_id ){
							$response = $get_timesheet_data;
							$is_success = TRUE;
						}else{
							$message = $this->config->item("access_right_msg");
						}
					}else{
						$message = $this->auth->set_error_message("Error while getting data");
					}
				}else{
					$message = $this->auth->set_error_message("Requested data has been not found");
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

	public function checkLoggedDate() {
		$pro_id = $timeLoggedDate = NULL;
		$pro_id = trim($this->input->post("project_id"));
		$timeLoggedDate = trim($this->input->post("time_logged_date"));
	
		$get_project_data = array();
		$get_project_data = get_project_data($pro_id); //get all project data
		$convertStartDate = $get_project_data->project_start_date; //get project start date
		$convertEndDate = $get_project_data->project_expected_end_date; //get project end date
		$project_start_date = date("d-m-Y", strtotime($convertStartDate));
		$project_end_date =  date("d-m-Y", strtotime($convertEndDate));
		if((strtotime($timeLoggedDate) >= strtotime($project_start_date)) && (strtotime($timeLoggedDate) <= strtotime($project_end_date)) ){
			return TRUE;
		} else {
			$this->form_validation->set_message('checkLoggedDate',"Logged date is not between project start and end dates");
			return FALSE; 
		}
	}


	//Add task in timesheet
	public function post_timesheet_task(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$current_user_id = $this->timesheet_m->current_user['uacc_id'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST['timesheet_submit'])) {
					$validation_rules = array(
						array('field' => 'project_id', 'label' => 'project name', 'rules' => 'trim|required|numeric'),
						array('field' => 'task_id', 'label' => 'task name', 'rules' => 'trim|required|numeric'),
						array('field' => 'timesheet_description', 'label' => 'description', 'rules' => 'trim|required'),
						array('field' => 'time_logged_date', 'label' => 'date', 'rules' => 'trim|required'),
						array('field' => 'start_task_hours', 'label' => 'start hours', 'rules' => 'trim|required'),
						array('field' => 'end_task_hours', 'label' => 'end hours', 'rules' => 'trim|required'),
					);

					if(isset($_POST['create_log_other']) && !empty($_POST['create_log_other'])){
						array_push($validation_rules, array('field' => 'uacc_user_account', 'label' => 'User account', 'rules' => 'trim|required|numeric'));
					}
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$logged_date = $_POST['time_logged_date'];
						$taskId = $_POST['task_id'];
						$start_task_hours = $_POST['start_task_hours'];
						$end_task_hours = $_POST['end_task_hours'];
						$uacc_id = isset($_POST['create_log_other']) ? $_POST['create_log_other'] : $current_user_id ;
						if(isTaskNotCompleted($taskId)){
							// if(is_working_days_timesheet($logged_date)){
								if($is_admin || is_timesheet_log_current_gap($logged_date)){
									if($this->checkLoggedDate()){ //check task added between project start and end date
										if(is_timesheet_log_hours_exists($logged_date,$start_task_hours,$end_task_hours,$uacc_id)){ // check whether log already exists
											if($this->timesheet_m->post_timesheet_task()){
												$is_success = TRUE;
												$message =  "Timesheet has been added";
											} else {
												$message = $this->auth->set_error_message("Error while inserting record");
											}
										}else{
											$message = "Time already Logged";
										}
									}else{
										$message = "Logged date is not between project start and end dates";
									}
								}else{
									$preference = get_preference_setting();
									$timesheet_log_current_gap = $preference['timesheet_log_current_gap'];
									$message = $this->auth->set_error_message("You can add time log before ".$timesheet_log_current_gap." working days from today");
								}
							// }else{
							// 	$message = $this->auth->set_error_message("Not allow to add time log on leave");
							// }
						}else{
							$message = $this->auth->set_error_message("Completed task not allow to add in timesheet");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else{
					$message = $this->auth->set_error_message("Server encounter an error");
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

	//put tasks in timesheet
	public function put_timesheet_task(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST['edit_timesheet_submit'])) {
					$validation_rules = array(
						array('field' => 'timesheet_id', 'label' => 'timesheet id', 'rules' => 'trim|required|numeric'),
						array('field' => 'project_id', 'label' => 'project name', 'rules' => 'trim|required|numeric'),
						array('field' => 'task_id', 'label' => 'task name', 'rules' => 'trim|required|numeric'),
						// array('field' => 'sprint_name', 'label' => 'sprint name', 'rules' => 'trim|required'),
						array('field' => 'timesheet_description', 'label' => 'description', 'rules' => 'trim|required'),
						array('field' => 'time_logged_date', 'label' => 'date', 'rules' => 'trim|required'),
						array('field' => 'start_task_hours', 'label' => 'start hours', 'rules' => 'trim|required'),
						array('field' => 'end_task_hours', 'label' => 'end hours', 'rules' => 'trim|required'),
					);

					if($is_admin){
						array_push($validation_rules, array('field' => 'uacc_user_account', 'label' => 'User account', 'rules' => 'trim|required|numeric'));
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$timesheet_id = $_POST['timesheet_id'];
						$logged_date = $_POST['time_logged_date'];
						$taskId = $_POST['task_id'];
						if(isTaskNotCompleted($taskId)){
							// if(is_working_days_timesheet($logged_date)){
								if($is_admin || is_timesheet_log_current_gap($logged_date)){
									if ($timesheet_id && !empty($timesheet_id) && is_numeric($timesheet_id)) {
										if($this->checkLoggedDate()){ //check task added between project start and end date
											if($this->timesheet_m->put_timesheet_task()){
												$is_success = TRUE;
												$message =  "Timesheet has been updated";
											} else {
												$message = $this->auth->set_error_message("Error while inserting record");
											}
										}else{
											$message = "Logged date is not between project start and end dates";
										}
									}else{
										$message = $this->auth->set_error_message("Requested data has been not found");
									}
								}else{
									$preference = get_preference_setting();
									$timesheet_log_current_gap = $preference['timesheet_log_current_gap'];
									$message = $this->auth->set_error_message("You can edit time log before ".$timesheet_log_current_gap." working days from today");
								}
							// }else{
							// 	$message = $this->auth->set_error_message("Not allow to add time log on leave");
							// }
						}else{
							$message = $this->auth->set_error_message("Completed task not allow to add in timesheet");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else{
					$message = $this->auth->set_error_message("Server encounter an error");
				}
			}else {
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

	//delete timesheet task
	public function delete($id = NULL, $taskId = NULL){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && isExistsTimesheetTask($id)) {
					if($taskId){
						$getTimesheetData = get_timesheet_details($id);
						$logged_date = $getTimesheetData->logged_date;
						$toUaccId = $getTimesheetData->uacc_id;
						if($is_admin || is_timesheet_log_current_gap($logged_date)){
							if($is_admin || isAllowTimesheetTask($id)){
								if ($this->timesheet_m->delete($id)) {
									$message = ucfirst($child["short_title"]) . " has been removed";
									$is_success = TRUE;
									//Update assign user in task assignee
									$task_assign_status = $this->config->item("task_assign_status");
									$completedTask = $task_assign_status[0]['key'];
									$inProgressTask = $task_assign_status[1]['key'];
									$pendingTask = $task_assign_status[2]['key'];

									$assigneeResponse = updateTaskAssigneeStatus($taskId, $toUaccId, $inProgressTask);

									//check that, Update Task status in task master
									$getTaskAssignee = getTaskAssigneeDetails(NULL, $taskId);
									if(!empty($getTaskAssignee)){
										foreach ($getTaskAssignee as $key => $value) {
											$storeStatus[] = $value['task_status'];
										}
										if(!empty($storeStatus)){
											if(in_array($inProgressTask, $storeStatus)){
												updateTaskMasterStatus($taskId, $inProgressTask);
											}else if(in_array($pendingTask, $storeStatus)){
												updateTaskMasterStatus($taskId, $inProgressTask);
											}
										}			
									}
								} else {
									$message = $this->auth->set_error_message("Error while removing task from timesheet");
								}
							}else{
								$message = $this->config->item("access_right_msg");
							}
						}else{
							$preference = get_admin_settings();
							$timesheet_log_current_gap = $preference['logged_hrs_days'];
							$message = $this->auth->set_error_message("You can delete time log before ".$timesheet_log_current_gap." working days from today");
						}
					}else{
						$message = ucfirst("Task id not found");
					}
				} else {
					$message = ucfirst($child["short_title"]) . " task has been not found";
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

	//Get monthly log
	public function monthly_timesheet_log(){
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->timesheet_m->current_user['uacc_id'];
		$data = array();
		$req_month = $_POST["timesheet_month"];
		list($month, $year) = explode(' ', $req_month);
		//$attd_data = array();
		$no = $_POST['start'];
		
		$sr_no = 1;
		$zero_time = "00:00:00";

		$uacc_id = ($is_admin) ? trim($this->input->post("monthly_user_account")) : $current_user_id;
		$office_hours_list = $this->timesheet_m->get_datatables_monthly($uacc_id);
		$timesheet_hours_list = $this->timesheet_m->get_datatables_monthly($uacc_id, $timesheet = TRUE);
		
		$is_last_saturday = getLastSaturday($year, $month);
		//Office hours timing hours loop
		foreach ($office_hours_list as $value) {
			$date = $display_date = $office_hours = $timesheet_hours = $found_key = NULL;
			$date = $value->date;
			if($date == $is_last_saturday){
				continue;
			}
				$office_hours = ($value->office_hours) ? $value->office_hours : $zero_time;
				$timesheet_hours = ($value->timesheet_hours) ? $value->timesheet_hours : $zero_time;
				if (in_array($date, array_column($attd_data, 'date'))) {
					$found_key = array_search($date, array_column($attd_data, 'date'));
					if ($found_key !== false) {
						$total_office_hours = $attd_data[$found_key]['total_office_hours'];
						if ($total_office_hours != null) {
							$got_total_office_hours = date('H:i:s', strtotime(sum_of_multiple_time([$total_office_hours, $office_hours])));
							$attd_data[$found_key]['total_office_hours'] = $got_total_office_hours;
						}
					}
				}else{
					$attd_data[] = array('date' => $date, 'office_hours' => $office_hours, 'timesheet_hours' => $timesheet_hours, 'total_office_hours' => $office_hours, 'total_timesheet_hours' => $timesheet_hours);
				}
		}
		
		
		//Timesheet hours timing hours loop
		foreach ($timesheet_hours_list as $v) {
			$logged_date = $found_t_key = $total_timesheet_hours = $timesheet_hours = NULL;
			$logged_date = $v->logged_date;
			$timesheet_hours = $v->timesheet_hours;
			if (in_array($logged_date, array_column($attd_data, 'date'))) {
				$found_t_key = array_search($logged_date, array_column($attd_data, 'date'));
				if ($found_t_key !== false) {
					$total_timesheet_hours = $attd_data[$found_t_key]['total_timesheet_hours'];
					if ($total_timesheet_hours != null) {
						//$got_total_timesheet_hours = date('H:i:s', strtotime(calculate_total_timesheet_time([$total_timesheet_hours, $timesheet_hours])));
						$got_total_timesheet_hours = date('H:i:s', strtotime(calculate_total_timesheet_time($total_timesheet_hours, $timesheet_hours)));
						$attd_data[$found_t_key]['total_timesheet_hours'] = $got_total_timesheet_hours;
					}
				}
			}else{
				$attd_data[] = array('date' => $logged_date, 'office_hours' => $zero_time, 'timesheet_hours' =>  $timesheet_hours, 'total_office_hours' => $zero_time, 'total_timesheet_hours' =>  $timesheet_hours);
			}
		}
		
		asort($attd_data);
		foreach ($attd_data as $val) {
			$no++;
			$row = array();
			$get_date = $display_date = $get_total_office_hours = $get_total_timesheet_hours = $dis_total_office_hours = NULL;

			$get_date = $val['date'];
			$display_date = date("d-m-Y", strtotime($get_date));
			$get_total_office_hours = $val['total_office_hours'];
			$get_total_timesheet_hours = $val['total_timesheet_hours'];
			$total_diff = 0;
			$interval = NULL;
			$office_hours = DateTime::createFromFormat('H:i:s', $get_total_office_hours);
			$timesheet_hours = DateTime::createFromFormat('H:i:s', $get_total_timesheet_hours);

			if($get_total_office_hours < $get_total_timesheet_hours){
				$dis_total_office_hours = "<span class='off-less-hours'>".$get_total_office_hours."</span>";
				$interval = $timesheet_hours->diff($office_hours);
			}else{
				$dis_total_office_hours = "<span>".$get_total_office_hours."</span>";
				$interval = $office_hours->diff($timesheet_hours);
			}

			$total_diff = $interval->format('%H:%I:%S');
			$row[] = $display_date;
			$row[] = $dis_total_office_hours;
			$row[] = $get_total_timesheet_hours;
			$row[] = $total_diff;
			$data[] = $row;
			$sr_no++;
		}
		$output = array(
			"draw" => $_POST['draw'],
			// "recordsTotal" => $this->timesheet_m->count_all(),
			// "recordsFiltered" => $this->timesheet_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
	/** 
	 * Check if in out time exist or not for timsheet to add out of office
	 */
	public function check_in_out_time(){
		$output_data = array();
		$cnt = $this->timesheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_27_1";
		$child = $cnt_child[$cnt_key];
		$message = $response = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_uacc_id = $this->auth->get_user_id();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) & !empty($_POST)) {
					$out_office = trim($this->input->post("out_office"));
					$current_date = date("Y-m-d");
					if(isset($out_office) && !empty($out_office)){
						$response = get_in_out_time($current_date);
						if($response){
							$is_success = TRUE;
						}
					}else{
						$message =  "Invalid data";	
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(["is_success" => $is_success, "msg_string" => $message, "response" => $response]);
			// echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	//created for add less hours leave, this function data need to add in salary generate model
	/*public function add_timesheet_leave(){
		$less_timesheet_hours_array = array();
		$timesheet_hrs_more = array();
		$setting_average_hours = getDayHoursSetting();
		$average_day_hours = $setting_average_hours->average_day_hours;
		$req_view_month = "01-2021";
		$generate_m = "01";
		$generate_y = "2021";
		$more_time = 0;
		$count_time = 0;
		//get timesheet daily total hours
		$get_user_avg_hours_array = getTimesheetAvgHours($req_view_month);

		foreach ($get_user_avg_hours_array['daily'] as $key => $value) {
			foreach ($value['date'] as $key1 => $value1) {
				//total time sheet hours is less than average day hours
				if ($value1['total_timesheet_hours'] < $average_day_hours) {	
					$less_timesheet_hours_array[$count_time]['uacc_id'] = $value['uacc_id'];
					$less_timesheet_hours_array[$count_time]['date'] = $value1['date'];
					$less_timesheet_hours_array[$count_time]['in_out_total'] = $value1['total_timesheet_hours'];
					$count_time++;
				}else{
					//office hours is less than timesheet hours
					$date_log = date("d-m-Y", strtotime($value1['date']));
					$get_office_hr = get_employee_present_day_hours($value['uacc_id'], $date_log);
					if($get_office_hr['in_out_total'] < $value1['total_timesheet_hours']){
						$timesheet_hrs_more[$more_time]['uacc_id'] = $value['uacc_id'];
						$timesheet_hrs_more[$more_time]['date'] = $value1['date'];
						$timesheet_hrs_more[$more_time]['in_out_total'] = $value1['total_timesheet_hours'];
						$more_time++;
					}
				}
			}
		}
		
		//if time sheet hours is more then office hours then add half day leave
		if($timesheet_hrs_more){
			$addTimesheetLeave = addMoreTimesheetHrsLeave($timesheet_hrs_more,$generate_m, $generate_y);
		}

		//add half day and full day leave based on time sheet hours
		if($less_timesheet_hours_array){
			$addLessTimesheetHoursLeave = addLessHoursLeave($less_timesheet_hours_array, $generate_m, $generate_y);
			if (!isset($addLessTimesheetHoursLeave)) {
				$this->auth->set_error_message("Error while adding system leave for " . $this->input->post("req_month") . " month salary");
				return FALSE;
			}else{
				echo "SUCCESS";exit;
			}
		}
	}*/

}