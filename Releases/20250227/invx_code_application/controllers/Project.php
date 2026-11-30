<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Project extends My_CI_controller {

	public function __construct() {
		
		parent::__construct();
		if ($this->auth->is_logged_in()) {
			
		} else {
			redirect(base_url());
		}
		$this->current_user = $this->load->get_var("current_user");
		$this->load->driver('cache');
		$this->load->helper('project');
		$this->load->model("project_m");
		$this->load->model("projects/Pms_dashboard_m");			
		$this->load->model("projects/change_request_m");
		$this->load->library('S3_upload');
		$this->load->library('S3', TRUE);
		$s3_config = $this->config->item('s3');
		$this->folder_name = $s3_config['folder_name'];
		$this->document_path = 'documents/';
		$this->pro_doc_path = 'project-documents/';
		$this->other_doc_path = 'ndocs/';
		if (!($this->auth->is_privileged($this->project_m->cnt["privilege_key"], $this->project_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->ids = $this->get_recursion_user_list(true);
	}

	public function index() {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['current_user']= $this->current_user;
		$data['main_content'] = "project/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	/**
	 * Project dashboard
	 */
	public function PMS_dashboard() {
		$output_data = array();
		$data = array();
		$cnt = $this->project_m->cnt2;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_2"; // admin key
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$message = NULL;
		$is_success = FALSE;
		
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/admin_dashboard";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	/**
	 * Employee dashboard
	 */
	public function EmployeeDashboard() {
		$output_data = array();
		$data = array();
		$cnt = $this->project_m->cnt2;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_4"; // user key
		$child = $cnt_child[$cnt_key];

		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/employee_dashboard";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	/**
	 * Manager dashboard
	 */
	public function ManagerDashboard() {
		$output_data = array();
		$data = array();
		$cnt = $this->project_m->cnt2;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_3"; // manager key, replace this with the correct key for the manager
		$child = $cnt_child[$cnt_key];
	
		// Check privilege for the manager
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	
		// Prepare output data
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
	
		// Set active menu key and prepare view data
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/manager_dashboard"; // Pointing to the manager dashboard view
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
	
		// Load the manager dashboard view
		$this->load->view('templates/template', $data);
	}
	
	/**
	 * Load project dashboard
	 */
	public function ProjectDashboard() {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$edit = FALSE;
		$current_project_id = $_POST["pro_para"]["pro_id"];
		
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
			"project_id" => $current_project_id
		);
		
		// $this->load->vars("active_menu_key", $cnt_key);
		// $output_data['edit'] = $edit;
		// $data['output_data'] = $output_data;
		// $this->load->view('project/user_project_dashboard.php', $output_data);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/user_project_dashboard";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('project/user_project_dashboard', $data);

	}
	/**
	 * A description of the entire PHP function.
	 *
	 * @param datatype $paramname description
	 * @throws Some_Exception_Class description of exception
	 * @return Some_Return_Value
	 */

	 public function project_stage_chart() {
		
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$project_id = $_POST['project_id'];
		$get_project_margin = get_project_data($project_id);
		$finalEstimatedHours = $get_project_margin->est_hours;
		$message = NULL;
		$is_success = FALSE;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_success = TRUE;
			
			$get_estimited_hours_total = getTotalProjectEstHours($project_id);
			$get_estimited_hours = number_format($get_estimited_hours_total[0]['total_estimated_hours'], 2, '.', '');
			$get_exhausted_hours_total = totalProjectLoggedHours($project_id,NULL,NULL,NULL,NULL,NULL);
			$get_exhausted_hours = number_format($get_exhausted_hours_total[0]['totalProjectLoggedHours'], 2, '.', '');
			$hours = floor($get_exhausted_hours / 3600);
			$minutes = floor(($get_exhausted_hours % 3600) / 60);
			$totalLoggedHours = sprintf('%d:%02d', $hours, $minutes);
			$color = "";
			$get_estimited_hours = $finalEstimatedHours;
			// echo $get_estimited_hours . " " . $get_exhausted_hours . " " . $totalLoggedHours;die;
			if(doubleval($get_estimited_hours) == 0 &&  doubleval($totalLoggedHours) == 0){
				// echo "inn";die;
				$percentageDifference = 0;
			}elseif(doubleval($get_estimited_hours) > doubleval($totalLoggedHours)){
				$percentageDifference = $totalLoggedHours / $get_estimited_hours * 100;
			}else{
				$percentageDifference = 100;
			}

			$get_admin_setting = get_admin_settings();
			
			// $margin_up_to_thirty = isset($get_project_margin->margin_up_to_thirty) ? $get_project_margin->margin_up_to_thirty : $get_admin_setting->margin_up_to_thirty;
			// $margin_up_to_twenty = isset($get_project_margin->margin_up_to_twenty) ? $get_project_margin->margin_up_to_twenty : $get_admin_setting->margin_up_to_twenty;
			// $margin_up_to_ten = isset($get_project_margin->margin_up_to_ten) ? $get_project_margin->margin_up_to_ten : $get_admin_setting->margin_up_to_ten;
			// $margin_over = isset($get_project_margin->margin_over) ? $get_project_margin->margin_over : $get_admin_setting->margin_over;
			$margin_up_to_thirty = (isset($get_project_margin->margin_up_to_thirty) && $get_project_margin->margin_up_to_thirty != 0) 
				? $get_project_margin->margin_up_to_thirty 
				: $get_admin_setting->margin_up_to_thirty;

			$margin_up_to_twenty = (isset($get_project_margin->margin_up_to_twenty) && $get_project_margin->margin_up_to_twenty != 0) 
				? $get_project_margin->margin_up_to_twenty 
				: $get_admin_setting->margin_up_to_twenty;

			$margin_up_to_ten = (isset($get_project_margin->margin_up_to_ten) && $get_project_margin->margin_up_to_ten != 0) 
				? $get_project_margin->margin_up_to_ten 
				: $get_admin_setting->margin_up_to_ten;

			$margin_over = (isset($get_project_margin->margin_ove) && $get_project_margin->margin_over != 0) 
				? $get_project_margin->margin_over 
				: $get_admin_setting->margin_over;

			if($percentageDifference == 0 ){
				$color = "white";
			}elseif ($percentageDifference > 0 && $percentageDifference <= $margin_up_to_thirty) {
				$color = "green";
			} else if ($percentageDifference > $margin_up_to_thirty && $percentageDifference <= $margin_up_to_twenty) {
				$color = "yellow";
			} else if ($percentageDifference > $margin_up_to_twenty && $percentageDifference <= $margin_up_to_ten) {
				$color = "orange";
			} else {
				$color = "red";
			}

			echo json_encode(array('color' => $color,'percentageDifference' => $percentageDifference , 'margin_up_to_thirty' => $margin_up_to_thirty, 'margin_up_to_twenty' => $margin_up_to_twenty, 'margin_up_to_ten' => $margin_up_to_ten, 'margin_over' => $margin_over));
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Project cost chart
	  */
	 public function project_cost_chart() {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];

		$message = NULL;
		$is_success = FALSE;
		$project_budget = 0;
		$get_actual_costing = 0;
		$get_ideal_costing = 0;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['project_id']) && !empty($_POST['project_id'])){
				$get_Estimated_cost = get_project_data($_POST['project_id'], NULL);
				$project_budget = isset($get_Estimated_cost->project_budget) ? $get_Estimated_cost->project_budget :0;
				if(get_new_actual_cost($_POST['project_id'])){
					$get_actual_costing = get_new_actual_cost($_POST['project_id']);
					$get_actual_costing = sprintf('%0.2f', $get_actual_costing);
				}
				if(get_new_ideal_cost($_POST['project_id'])){
					$get_ideal_costing = get_new_ideal_cost($_POST['project_id']);
					$get_ideal_costing = sprintf('%0.2f', $get_ideal_costing);
				}
				echo json_encode(array('project_budget' => $project_budget,'get_actual_costing' => $get_actual_costing,'get_ideal_costing' => $get_ideal_costing));
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Project profit chart
	  */
	 public function Project_chart_Profit(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];

		$message = NULL;
		$is_success = FALSE;
		$project_budget = 0;
		$get_actual_costing = 0;
		$get_ideal_costing = 0;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($this->input->is_ajax_request()) {
				$get_top_5_margin_projects= get_top_5_project_margins();
				echo json_encode($get_top_5_margin_projects);
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Get projects with least profit
	  */
	 public function Project_chart_Profit_Least(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];

		$message = NULL;
		$is_success = FALSE;
		$project_budget = 0;
		$get_actual_costing = 0;
		$get_ideal_costing = 0;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($this->input->is_ajax_request()) {
				$get_top_5_margin_projects= get_least_5_project_margins();
				echo json_encode($get_top_5_margin_projects);
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Get project with most profit
	  */
	 public function filter_profit_project_most (){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$get_top_5_project_margins = get_top_5_project_margins();
			// echo "<pre>";
			// print_r($get_top_5_project_margins);die;
			if($get_top_5_project_margins){
				foreach ($get_top_5_project_margins as $value) {
					$no++;
					$row = array();	
					$row[] = $value['project_name'];
					$row[] = $value['client_name'];
					$row[] = $value['project_lead_name'];
					$row[] = $value['total_ideal_cost'];
					$row[] = $value['total_actual_cost'];
					$row[] = number_format((float)$value['project_budget'] - $value['total_ideal_cost'] * 100 / $value['project_budget'], 2, '.', ''); // ideal margin 
					$row[] = number_format((float)$value['project_budget'] - $value['total_actual_cost'] * 100 / $value['project_budget'], 2, '.', '');// actual margin
					$row[] = $value['project_id'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				//output to json format
				echo json_encode($output);
			}else{
				$message = "No data found";
				$is_success = FALSE;
				echo json_encode(array('success' => $is_success, 'message' => $message, 'output_data' => $output_data));
			}

		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Get least 5 projects based on profit
	  */
	 public function filter_profit_project_least(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$get_least_5_project_margins = get_least_5_project_margins();
			if($get_least_5_project_margins){
				foreach ($get_least_5_project_margins as $value) {
					$no++;
					$row = array();	
					$row[] =  $value['project_name'];
					$row[] = $value['client_name'];
					$row[] = $value['project_lead_name'];
					$row[] = $value['total_ideal_cost'];
					$row[] = $value['total_actual_cost'];
					$row[] = number_format((float)$value['project_budget'] - $value['total_ideal_cost'] * 100 / $value['project_budget'], 2, '.', ''); // ideal margin 
					$row[] = number_format((float)$value['project_budget'] - $value['total_actual_cost'] * 100 / $value['project_budget'], 2, '.', '');// actual margin
					$row[] = $value['project_id'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				//output to json format
				echo json_encode($output);
			}else{
				$message = "No data found";
				$is_success = FALSE;
				echo json_encode(array('success' => $is_success, 'message' => $message, 'output_data' => $output_data));
			}

		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	 }
	 /**
	  * Get the resource utilization table data
	  */
	 public function filter_work_vs_capacity(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$current_date = date('Y-m-d');
		$message = NULL;
		$is_success = FALSE;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$users = get_report_to_user_list($this->ids);
			if (isset($users) && !empty($users)) {
				$count_user = count($users);
			}
			$leaveData = getLeaveData($current_date, $this->ids);
			if (isset($leaveData) && !empty($leaveData)) {
				$absent = count($leaveData);
			}
			$total_present_employees = count($users) - $absent;
			$get_average_day_hours = get_preference_setting();
			$total_working_capacity = $get_average_day_hours['average_month_hours'];
			list($hours, $minutes, $seconds) = explode(":", $total_working_capacity);
			$totalSeconds = ($hours * 3600) + ($minutes * 60) + $seconds;
			$average_month_hours = $totalSeconds / 3600;
			$total_hours = $average_month_hours * $total_present_employees;
			$get_total_logged_seconds_day = totalProjectLoggedHours(NULL,$current_date,$current_date,NULL,NULL,NULL);
			$total_logged_seconds_day = array_sum(array_filter(array_column($get_total_logged_seconds_day, 'totalUserLoggedHours'), function($value) {
				return is_numeric($value);
			}));
			$logged_hours_day = secondsIntoHours($total_logged_seconds_day);
			if(!empty($logged_hours_day) && !empty($total_working_capacity)){
				foreach ($get_total_logged_seconds_day as $key => $value) {
					$row = array();	
					$row[] = $key+1;
					$row[] = $value['uaccUserName'];
					$row[] = $get_average_day_hours['average_month_hours'];
					$row[] = secondsIntoHours($value['totalUserLoggedHours']);
					$row[] = $total_working_capacity;
					$data[] = $row;
				}
				$is_success = TRUE;
				$output_data = array(
					"draw" => $_POST['draw'],
					"data" => $data,
					"logged_hours_day" => $logged_hours_day,
					"total_working_capacity" => $total_hours,
					"get_average_day_hours" => $get_average_day_hours,
				);
				echo json_encode($output_data);
			}
		}else{
			$message = "No data found";
			$is_success = FALSE;
		}
		// echo json_encode(array('success' => $is_success, 'message' => $message, 'output_data' => $output_data));
	 }
	 /**
	  * Get punch vs logged data
	  */
	public function punchvslogged(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$get_monthly_average_hours = array();
		$get_total_logged_hrs = array();
		$totalUserLoggedseconds = 0;
		$totalUserLoggedHours = 0;
		$total_punch_seconds = 0;
		$total_punch_hours = 0;
		$difference = 0;
		$deviation = 0;
		$deviation_flag = FALSE;
		$employee_id = $this->current_user["uacc_id"];
		$start_date = isset($_POST['start_date']) ? $_POST['start_date'] :'';
		$end_date = isset($_POST['end_date']) ? $_POST['end_date'] :'';

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_success = TRUE;
			$get_monthly_average_hours = getMonthlyAverageTimeUsingParameter($employee_id, NULL, NULL, $start_date, $end_date, false, NULL);
			//Get user monthly punched  average hours

			//Get user total logged hours
			
			$start_date_1 = date('Y-m-d', strtotime($start_date));
			$end_date_1 = date('Y-m-d', strtotime($end_date));
			$get_total_logged_hrs = totalProjectLoggedHours(NULL,$start_date_1,$end_date_1,NULL,$employee_id,NULL);
			$get_total_additional_hrs = gettotalProjectoutofficeHours(NULL,$start_date_1,$end_date_1,$employee_id,NULL);
			$totalUserLoggedseconds = $get_total_logged_hrs[0]['totalUserLoggedHours'];
			$totalUserLoggedHours = secondsIntoHours($totalUserLoggedseconds);	
			//Get user total avg hours
			$total_punch_seconds = $get_monthly_average_hours['monthly'][$employee_id]['total_seconds'];
			$total_punch_hours = secondsIntoHours($total_punch_seconds);
			$user_type = get_user_status($employee_id);// Get the user status to check if the employee is in probation or not 
			$user_type_status = $user_type['uacc_ext_join_status'];
			$is_confirm_employee = check_employee_confirmed($employee_id);
			// echo "total_punch_hours = ".$total_punch_hours." <br>totalUserLoggedHours = ".$totalUserLoggedHours;
			// $difference = $totalUserLoggedHours - $total_punch_hours;

			
			
			// if($total_punch_hours < $totalUserLoggedHours){
				// 	$difference = $totalUserLoggedHours - $total_punch_hours;
				// 	$deviation = $difference / $totalUserLoggedHours * 100 ;
				// }elseif($total_punch_hours > $totalUserLoggedHours){ /** If total punch hours is greater than logged hours */
					// 	// echo "<br>Here";
					// 	$difference = $total_punch_hours - $totalUserLoggedHours;
					// 	$deviation = $difference / $total_punch_hours * 100 ;
					// }else{
						// 	$difference = 0;
						// }
						
			$difference = abs($totalUserLoggedHours - $total_punch_hours);
			$deviation = $difference / $total_punch_hours * 100 ;

			$get_admin_setting = get_admin_settings();
			if(isset($get_admin_setting->max_deviation) && !empty($get_admin_setting->max_deviation)){
				$max_deviation = $get_admin_setting->max_deviation;
				if($deviation > $max_deviation){
					$deviation_flag = TRUE;
				}else{
					$deviation_flag = FALSE;
				}
			}
			$output_data = [
				'difference' => number_format($difference, 2, '.', ''),
				'total_punch_hours' => isset($total_punch_hours) ?  $total_punch_hours :0,
				'totalUserLoggedHours' => isset($totalUserLoggedHours) ? $totalUserLoggedHours :0,
				'additional' => isset($get_total_additional_hrs) ? $get_total_additional_hrs : 0,
				'deviation' => $deviation_flag,
			];
			echo json_encode(array('success' => $is_success, 'message' => $message, 'output_data' => $output_data));
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Filter logged hours based on start and end dates.
	 *
	 * @param None
	 * @throws None
	 * @return None
	 */
	public function filter_logged_hours(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$employee_id = $this->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$start_date = isset($_POST['start_date']) ? $_POST['start_date'] :'';
		$end_date = isset($_POST['end_date']) ? $_POST['end_date'] :'';

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$start_date_1 = date('Y-m-d', strtotime($start_date));
			$end_date_1 = date('Y-m-d', strtotime($end_date));

			$get_timesheet_data = getTotalTimesheetHoursDate($employee_id, $start_date_1, $end_date_1);
			if($get_timesheet_data){
				foreach ($get_timesheet_data as $value) {
					$no++;
					$row = array();	
					$row[] =  $value['start_task_hours'].' - '.$value['end_task_hours'];
					$row[] = $value['project_name'];
					$row[] = $value['task_name'];
					$row[] = $value['logged_hours'];
					$row[] = $value['task_description'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				//output to json format
				echo json_encode($output);
			}else{
				$message = "No data found";
				$is_success = FALSE;
				echo json_encode(array('success' => $is_success, 'message' => $message, 'output_data' => $output_data));
			}

		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		

	}
	/**
	 * Filter Punch hours based on start and end dates.
	 *
	 * @param None
	 * @throws None
	 * @return None
	 */
	public function filter_punch_hours (){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		$cnt_17_1_2 = $chids["cnt_17_1_1"];
		$employee_id = $this->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$start_date = isset($_POST['start_date']) ? $_POST['start_date'] :'';
		$end_date = isset($_POST['end_date']) ? $_POST['end_date'] :'';
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$start_date_1 = date('Y-m-d', strtotime($start_date));
			$end_date_1 = date('Y-m-d', strtotime($end_date));
			$get_punch_hours_data = getInoutTime($employee_id,$start_date_1, $end_date_1);
			if($get_punch_hours_data){
				foreach ($get_punch_hours_data as $value) {
					$no++;
					$row = array();
					$row[] =  date('d-M-Y', strtotime($value['date']));
					$row[] = $value['in_time'];
					$row[] = $value['out_time'];
					$row[] = $value['total_time'];
					$row[] = "";
					// $row[] = $value['created_date'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				//output to json format
				echo json_encode($output);
			}else{
				$message = "No data found";
				$is_success = FALSE;
				$output_data = array(
					"is_success" => $is_success,
					"message" => $message,
				);
				echo json_encode($output_data);
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

	}
	/**
	 * Filters overdue tasks based on the provided start and end dates.
	 *
	 * @return void
	 */
	public function filter_overdue_tasks(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$employee_id = $this->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$current_date = date('Y-m-d');
		$start_date = isset($_POST['start_date']) ? $_POST['start_date'] :'';
		$end_date = isset($_POST['end_date']) ? $_POST['end_date'] :'';
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$start_date_1 = date('Y-m-d', strtotime($start_date));
			$end_date_1 = date('Y-m-d', strtotime($end_date));
			$get_overdue_tasks = get_over_due_task_details($employee_id , $start_date_1, $end_date_1);
			if($get_overdue_tasks){
				foreach ($get_overdue_tasks as $value) {
					$due_date = $value['due_date'];
					$no++;
					$row = array();
					$due_date_time = strtotime($due_date);
					$current_date_time = strtotime($current_date);
					if ($current_date_time > $due_date_time) {
						$overdue_days = floor(($current_date_time - $due_date_time) / (60 * 60 * 24));
						$overdue_days_display = '<span style="color: red;">' . $overdue_days . ' days</span>';
					} else {
						$overdue_days = 0;
						$overdue_days_display = $overdue_days;
					}
					$row[] = $overdue_days_display;
					$row[] = $value['project_name'];
					$row[] = $value['name'];
					$row[] = date('d-M-Y', strtotime($value['due_date']));
					$row[] = $value['id'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				//output to json format
				echo json_encode($output);
			}else{
				$message = "No data found";
				$is_success = FALSE;
				$output_data = array(
					"is_success" => $is_success,
					"message" => $message,
				);
				echo json_encode($output_data);
			}
			
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
/**
	 * Filters overdue tasks based on the provided project ids for the manager.
	 *
	 * @return void
	 */
	public function filter_overdue_tasks_manager(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$employee_id = $this->current_user["uacc_id"];
		$message = NULL;
		$is_success = FALSE;
		$project_ids = array();
		$get_overdue_tasks = array();
		$current_date = date('Y-m-d');
		$overdue_tasks = []; 
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// $project_ids = $_POST['project_ids'];
			// echo "<pre>";
			// print_r($project_ids);die;
			// foreach ($project_ids as $key => $value) {
				$get_overdue_tasks = get_over_due_task_details_manager($_POST['project_ids']);
				$overdue_tasks[] = $get_overdue_tasks;
				if($get_overdue_tasks){
					foreach($get_overdue_tasks as $value) {
						$due_date = $value['due_date'];
						$no++;
						$row = array();
						$due_date_time = strtotime($due_date);
						$current_date_time = strtotime($current_date);
						if ($current_date_time > $due_date_time) {
							$overdue_days = floor(($current_date_time - $due_date_time) / (60 * 60 * 24));
							$overdue_days_display = '<span style="color: red;">' . $overdue_days . ' days</span>';
						} else {
							$overdue_days = 0;
							$overdue_days_display = $overdue_days;
						}
						$row[] = $overdue_days_display;
						$row[] = $value['project_name'];
						$row[] = $value['name'];
						$row[] = date('d-M-Y', strtotime($value['due_date']));
						$row[] = $value['id'];
						$data[] = $row;

						
					}
					$output = array(
						"draw" => $_POST['draw'],
						"data" => $data,
					);
					//output to json format
					echo json_encode($output);
				}else{
					$message = "No data found";
					$is_success = FALSE;
					$output_data = array(
						"is_success" => $is_success,
						"message" => $message,
					);
					echo json_encode($output_data);
				}
			// }
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Get project progress on the basis of task completion percentage
	 */
	public function project_progress(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = NULL;
		$total_tasks = 100;
		$completed_task = 0;
		$uacc_id = $this->current_user["uacc_id"];
		$get_project_data = get_total_projects();

		$return_data = array();
		$return_data_progress = array();
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['project_ids']) && !empty($_POST['project_ids'])) {
				$is_success = TRUE;
				$return_data_progress[] = get_project_progress($_POST['project_ids']);
				foreach ($return_data_progress as $project) {
					foreach ($project as $details) {
						// $details['completed_task_count'] = $details['completed_task_count'] * 100 / $details['task_count'];
						$return_data[] = [
							'project_name' => $details['project_name'],
							'task_count' => intval($details['task_count']),
							'completed_task_count' => intval($details['completed_task_count']),
						];
					}
				}
			}elseif (isset($get_project_data['project_ids'])) {
				$is_success = TRUE;
				$project_ids = explode(',', $get_project_data['project_ids']);
				foreach ($project_ids as $project_id) {
					$return_data_progress[] = get_project_progress($project_id); // Or any data you want to add to the return array
				}
				foreach ($return_data_progress as $project) {
					foreach ($project as $details) {
						// $details['completed_task_count'] = $details['completed_task_count'] * 100 / $details['task_count'];
						$return_data[] = [
							'project_name' => $details['project_name'],
							'task_count' => intval($details['task_count']),
							'completed_task_count' => intval($details['completed_task_count']),
						];
					}
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $return_data));
			return;
		}
		else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	 * Get data for the project stage chart 
	 */
	public function project_stage(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = NULL;
		$uacc_id = $this->current_user["uacc_id"];
		$get_project_data = get_total_projects();
		$return_data = array();
		$margin_array= array();
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($get_project_data['project_ids'])) {
				$is_success = TRUE;
				$project_ids = explode(',', $get_project_data['project_ids']);
				// print_r($project_ids);exit;

				foreach ($project_ids as $project_id) {
					$return_data[] = totalProjectHoursEst($project_id); // Or any data you want to add to the return array
				}
				$get_admin_setting = get_admin_settings();
				$margin_array['margin_up_to_thirty'] = $get_admin_setting->margin_up_to_thirty;
				$margin_array['margin_up_to_twenty'] = $get_admin_setting->margin_up_to_twenty;
				$margin_array['margin_up_to_ten'] = $get_admin_setting->margin_up_to_ten;
				$margin_array['margin_over'] = $get_admin_setting->margin_over;

			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $return_data, "margin_array" => $margin_array));
			return;
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Get project estimate vs actual for bar chart
	 */
	public function get_estimate_vs_actual(){
		$output_data = array();
		$return_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		
		$getEstimated_vs_Actual =  array();
		$uacc_id = NULL;
		$uacc_id = $this->current_user["uacc_id"];
		$start_date = isset($_POST['start_date']) && !empty($_POST['start_date']) ? date('Y-m-d', strtotime($_POST['start_date'])) : null;
		$end_date = isset($_POST['end_date']) && !empty($_POST['end_date']) ? date('Y-m-d', strtotime($_POST['end_date'])) : null;


		if($_POST['project_id']){
			$project_id = $_POST['project_id'];
			$getEstimated_vs_Actual[] = get_est_vs_actual_vs_nonbilled($_POST['project_id']);
		}else{
			$get_project_data = get_project_details_admin($uacc_id);
			if($get_project_data) {
				foreach ($get_project_data as $key => $value) {
					$getEstimated_vs_Actual[] = get_est_vs_actual_vs_nonbilled($value['project_id'] , $start_date, $end_date);
				}
			}
		}
		
		
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			header('Content-Type: application/json');
			if($getEstimated_vs_Actual){
				$is_success = TRUE;
			} else {
				$message = $this->auth->set_error_message("Error while getting data");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $getEstimated_vs_Actual));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Get resource utilization datatable 
	 */
	public function resource_utilization(){
		$output_data = array();
		$return_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = $this->current_user["uacc_id"];
		$project_id = null;
		$get_resource_utilization = array();


		if($_POST['project_id']){
			$project_id = $_POST['project_id'];
			$get_resource_utilization[] = get_resource_utilization($_POST['project_id']);
		}else{
			$get_project_data = get_project_details_admin($uacc_id);
			if($get_project_data) {
				foreach ($get_project_data as $key => $value) {
					$get_resource_utilization[] = get_resource_utilization($value['project_id']);
				}
			}
		}
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			header('Content-Type: application/json');
			$is_success = TRUE;
			if($get_resource_utilization){
				foreach ($get_resource_utilization as $key => $value) {
					$row = array();
					$row[] = $key + 1;
					$row[] = $value['Project_Name'];
					$row[] = number_format($value['getTotalEstimatedHours'], 2) . ' hrs';
					$row[] = number_format($value['getTotalActualHours'], 2) . ' hrs';
					$row[] = $value['ideal_margin'];
					$row[] = $value['actual_margin'];
					$row[] = $value['project_id'];
					$row[] = $value['project_id'];
					$data[] = $row;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				echo json_encode($output);
			}else{
				$is_success = FALSE;
				$message = $this->auth->set_error_message("Error while getting data");
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $get_resource_utilization));
				return;
			}
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	 * get the project details to the user 
	 */
	public function get_project_details(){
		$output_data = array();
		$return_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = NULL;
		$uacc_id = $this->current_user["uacc_id"];
		$get_project_data = get_projects_details($uacc_id);
		$get_admin_setting = get_admin_settings();	
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			header('Content-Type: application/json');
			if($get_project_data){
				$i = 0;
				foreach ($get_project_data as $key => $value) {
					$percentageDifference = 0;
					$due_date = $value['due_date'];
					$no++;
					$row = array();
					$row[] = $key + 1;
					$row[] = $value['project_name'];
					$row[] = date("d-M-Y", strtotime($value['project_expected_end_date']));
					$project_progress = get_project_progress($value['project_id']);
					if($project_progress[0]["task_count"] != 0){		
						$percentageDifference = round(($project_progress[0]["completed_task_count"] / $project_progress[0]["task_count"]) * 100);
					}
					$margin_up_to_thirty = (isset($get_project_margin->margin_up_to_thirty) && $get_project_margin->margin_up_to_thirty != 0) 
					? $get_project_margin->margin_up_to_thirty 
					: $get_admin_setting->margin_up_to_thirty;

					$margin_up_to_twenty = (isset($get_project_margin->margin_up_to_twenty) && $get_project_margin->margin_up_to_twenty != 0) 
					? $get_project_margin->margin_up_to_twenty 
					: $get_admin_setting->margin_up_to_twenty;

					$margin_up_to_ten = (isset($get_project_margin->margin_up_to_ten) && $get_project_margin->margin_up_to_ten != 0) 
					? $get_project_margin->margin_up_to_ten 
					: $get_admin_setting->margin_up_to_ten;

					$margin_over = (isset($get_project_margin->margin_over) && ($get_project_margin->margin_over != 0)) 
					? $get_project_margin->margin_over 
					: $get_admin_setting->margin_over;

					if($percentageDifference == 0 ){
						$color = "white";
					}elseif ($percentageDifference > 0 && $percentageDifference <= $margin_up_to_thirty) {
						$color = "green";
					} else if ($percentageDifference > $margin_up_to_thirty && $percentageDifference <= $margin_up_to_twenty) {
						$color = "yellow";
					} else if ($percentageDifference > $margin_up_to_twenty && $percentageDifference <= $margin_up_to_ten) {
						$color = "orange";
					} else {
						$color = "red";
					}
					// Create progress bar HTML
					$progressBarHtml = '<div class="progress project-stage-bar-progress border-info">
											<div class="progress-bar-inner" role="progressbar" aria-valuenow="'.$percentageDifference.'" aria-valuemin="0" aria-valuemax="100" style="width: '.$percentageDifference.'%;background-color:'.$color.';">
												<span class="progress-bar-span">'.intval($percentageDifference).'%</span>
											</div>
										</div>';

					$row[] = $progressBarHtml;
					$row[] = $value['id'];
					$data[] = $row;
					$i++;
				}
				$output = array(
					"draw" => $_POST['draw'],
					"data" => $data,
				);
				$is_success = TRUE;
			} else {
				$is_success = FALSE;
				$message = "No data available in table";
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				die;
			}
			echo json_encode($output);
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());

		}
	}
	/**
	 * Get the project details for the on going projects
	 */
	// public function get_ongoing_project_details() {
	// 	$output_data = array();
	// 	$return_data = array();
	// 	$cnt = $this->project_m->cnt;
	// 	$cnt_child = $cnt["child"];
	// 	$cnt_key = "cnt_17_1";
	// 	$child = $cnt_child[$cnt_key];
	// 	$chids = $child["childs"];
	// 	$cnt_17_1_2 = $chids["cnt_17_1_1"];
	// 	$message = NULL;
	// 	$is_success = FALSE;
	// 	$row = array();
	// 	$get_project_data = get_total_ongoing_projects();
	// 	if ($this->input->is_ajax_request()) {
	// 	header('Content-Type: application/json');
	// 	if ($get_project_data) {
	// 		$project_ids = explode(',', $get_project_data['project_ids']);
	// 		$project_names = explode(',', $get_project_data['project_names']);
	// 		$project_end_dates = explode(',', $get_project_data['project_end_dates']);
	// 		$data = array();
	// 		foreach ($project_ids as $index => $id) {
	// 			$data[] = array(
	// 				'project_id' => $id,
	// 				'project_name' => $project_names[$index],
	// 				'project_expected_end_date' => $project_end_dates[$index]
	// 			);
	// 		}
	// 		$output = array(
	// 			"draw" => $_POST['draw'],
	// 			"data" => $data,
	// 		);
	// 		//output to json format
	// 		echo json_encode($output);
	// 	}else{
	// 		$this->auth->set_error_message($this->config->item("access_right_msg"));
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }
	/**
	 * Get the project details for the on going projects
	 */
	public function get_ongoing_project_details() {
		$output_data = array();
		$return_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$color = "";
		$row = array();
		$get_project_data = get_total_ongoing_projects();
		// echo "<pre>";
		// print_r($get_project_data);die;
		$get_admin_setting = get_admin_settings();
		
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			header('Content-Type: application/json');
			
			if ($get_project_data['total_ongoing_projects_count'] > 0) {
				$project_ids = explode(',', $get_project_data['project_ids']);
				$project_names = explode(',', $get_project_data['project_names']);
				$project_end_dates = explode(',', $get_project_data['project_end_dates']);
				$data = array();
				$i = 0;
				if($project_ids) {
					foreach ($project_ids as $index => $id) {
						$percentageDifference = 0;
						$row = array();
						$row[] = $index + 1;
						$row[] = $project_names[$index];
						$row[] = date("d-M-Y", strtotime($project_end_dates[$index]));
						$get_project_margin = get_project_data($id);
						$project_progress = get_project_progress($id);
						if($project_progress[0]["task_count"] != 0) {
							$percentageDifference = round(($project_progress[0]["completed_task_count"] / $project_progress[0]["task_count"]) * 100);
						}
						$margin_up_to_thirty = (isset($get_project_margin->margin_up_to_thirty) && $get_project_margin->margin_up_to_thirty != 0) 
						? $get_project_margin->margin_up_to_thirty 
						: $get_admin_setting->margin_up_to_thirty;
	
						$margin_up_to_twenty = (isset($get_project_margin->margin_up_to_twenty) && $get_project_margin->margin_up_to_twenty != 0) 
						? $get_project_margin->margin_up_to_twenty 
						: $get_admin_setting->margin_up_to_twenty;
	
						$margin_up_to_ten = (isset($get_project_margin->margin_up_to_ten) && $get_project_margin->margin_up_to_ten != 0) 
						? $get_project_margin->margin_up_to_ten 
						: $get_admin_setting->margin_up_to_ten;
	
						$margin_over = (isset($get_project_margin->margin_over) && ($get_project_margin->margin_over != 0)) 
						? $get_project_margin->margin_over 
						: $get_admin_setting->margin_over;
	
						if($percentageDifference == 0 ){
							$color = "white";
						}elseif ($percentageDifference > 0 && $percentageDifference <= $margin_up_to_thirty) {
							$color = "green";
						} else if ($percentageDifference > $margin_up_to_thirty && $percentageDifference <= $margin_up_to_twenty) {
							$color = "yellow";
						} else if ($percentageDifference > $margin_up_to_twenty && $percentageDifference <= $margin_up_to_ten) {
							$color = "orange";
						} else {
							$color = "red";
						}
	
						// Create progress bar HTML
						$progressBarHtml = '<div class="progress project-stage-bar-progress border-info" style="height: 10px;">
											<div class="progress-bar-inner" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="width: '.$percentageDifference.'%; background-color: '.$color.';">
											<span class="progress-bar-span">'.$percentageDifference.'%</span>
											</div>
										</div>';
						$row[] = $progressBarHtml;
						$row[] = $id;
						$data[] = $row;
						$i++;
					}
				}
				
				$output = array(
					"draw" => intval($_POST['draw']),  // Ensure draw is an integer
					"recordsTotal" => count($data),
					"recordsFiltered" => count($data),
					"data" => $data,
				);
				
				// Output to json format
				echo json_encode($output);
			} else{
				$message = "No data found";
				$is_success = FALSE;
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			}
				
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Get the daughchart data for the on going projects
	 */
	public function get_daughchart_data(){
		$output_data = array();
		$return_data = array();
		$cnt = $this->report_progress_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_30_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		
		$getTimeLineData = $list_of_month_date = array();
		$weekStartDate = $weekEndingDate = $startDateConvert = $endDateConvert = $daterange = $startPosition = $endPosition = $interval = intval(0);
		$uacc_id = $project_id = $start_range = $end_range = NULL;
		$uacc_id_passed = $_POST["uacc_id"];
		$project_id_passed = $_POST["project_id"];
		$start_range = $_POST["start_range"];
		$end_range = $_POST["end_range"];
		$displayKey = $_POST["displayKey"];
		$currentMonth = date('Y-m');

		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
					$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
					$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
					$weekStartDate = $startDateConvert; //get filter start date
					$weekEndingDate = $endDateConvert; //get filter end date
				}else {
					$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
  					$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
				}

				$getDaughChartData = $this->report_progress_m->get_daughChartData($weekStartDate, $weekEndingDate, $uacc_id_passed, $project_id_passed, $displayKey); //get total logged hours 

				$finalArray = array();
				
				foreach ($getDaughChartData as $value) {
					if($displayKey == 2){ //project data display condition based
						$row = array();
						$uacc_id = $title = $duration = $totalConvertedHours = $amountVal = $totalHours = $proId = $totalLoggedHours = $getActualTotalVal = 0;
						//$uacc_id = $value->uacc_id;
						$title = $value['title'];
						$proId = $value['pro_id'];
						$totalHours = $value['duration'];
						$passUserTotal = intval(1);
						$getCountProject = intval(0);
						$colorCode = 0;
						$colorCode = '#' . rand(100000, 999999) . '';
					
						$getCountProject = get_user_project_list(NULL, $proId, $weekStartDate, $weekEndingDate);
		
						// $amountVal = projectActualCosting($proId, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id=NULL ); //get old actual costing value
						
						$actual_cost_array = array();
						if (!empty($uacc_id_passed) && is_array($uacc_id_passed)) {
							$projectbasedcost = 0;
							foreach ($uacc_id_passed as $keyuserid => $valueuserid) {
								$projectbasedcost = get_new_actual_cost($proId, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $valueuserid ); //get new actual costing value
								if (is_nan($projectbasedcost)) {
									$projectbasedcost = 0;
								}
								$actual_cost_array[] = $projectbasedcost;
							}
							$amountVal = array_sum($actual_cost_array);
						}else{
							$amountVal = get_new_actual_cost($proId, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id=NULL); //get new actual costing value
							if (is_nan($amountVal)) {
								$amountVal = 0;
							}
						}
						
						$totalLoggedHours = secondsIntoHours($totalHours); //convert timestamp to hours formate.
						
						
						$finalArray[] = ['language' => $title, 'total' => $totalLoggedHours, 'color' => $colorCode, 'USD' => round($amountVal, 2)];

					}else { //user data display by default
						
						$row = array();
						$uacc_id = $title = $duration = $totalConvertedHours = $amountVal = $totalHours = $totalLoggedHours = $getActualTotalVal = 0;
						$uacc_id = $value['uacc_id'];
						$proId = $value['pro_id'];
						$totalHours = $value['duration'];
						$passUserTotal = intval(1);
						$getCountProject = intval(0);
						$colorCode = 0;
						$colorCode = '#' . rand(100000, 999999) . '';
		
						$getCountProject = get_user_project_list($uacc_id, NULL, $weekStartDate, $weekEndingDate);
						
						// $amountVal = projectActualCosting($proId, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id , $passUserTotal); //get old actual costing value
						$actual_cost_array = array();
						if (!empty($project_id_passed) && is_array($project_id_passed)) {
							$projectbasedcost = 0;
							foreach ($project_id_passed as $keyprojectid => $valueprojectid) {
								$projectbasedcost = get_new_actual_cost($valueprojectid, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id ); //get new actual costing value
								if (is_nan($projectbasedcost)) {
									$projectbasedcost = 0;
								}
								$actual_cost_array[] = $projectbasedcost;
							}
							$amountVal = array_sum($actual_cost_array);
						}else{
							$amountVal = get_new_actual_cost($proId, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id , $passUserTotal); //get new actual costing value
							if (is_nan($amountVal)) {
								$amountVal = 0;
							}
						}

						$totalLoggedHours = secondsIntoHours($totalHours); //convert timestamp to hours formate.
						
						$finalArray[] = ['language' => ucfirst($value['first_name']), 'total' => $totalLoggedHours, 'color' => $colorCode, 'USD' => round($amountVal, 2)];
					}
				} 

				if($_POST["action"] == 'fetch_doughnut'){
					echo json_encode($finalArray);
				}

			}else {
				$message = $this->config->item("access_right_msg");
			}
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function greterThen($date, $date1) {
		
		$project_start_date = date("d-m-Y", strtotime($date));
		$project_end_date =  date("d-m-Y", strtotime($date1));
		if(strtotime($project_start_date) > strtotime($project_end_date) ){
			return TRUE;
		} else {
			$this->form_validation->set_message('greterThen',"Date should be greater then or equal to project start date.");
			return FALSE; 
		}
	}
	public function projectNameExists($project_name = NULL, $id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where_not_in('project_id', $id);
		}
		$this->db->where('project_name', $project_name);
		$this->db->from('project_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('projectNameExists', 'This project name already exists.');
			return False;
		} else {
			return true;
		}
	}

	/**
	 * Check weather ID already exist or not 
	 */
	public function projectIdExists($project_auto_id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		$this->db->where('project_auto_id', $project_auto_id);
		$this->db->from('project_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('projectIdExists', 'This project ID already exists.');
			return False;
		} else {
			return true;
		}
	}

	//on validation ajax request check project name exist
	public function project_name_exists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$pro_name = trim($_POST['pro_name']);
			$pro_id = trim($_POST['pro_id']);
			if (isset($pro_name) && !empty($pro_name)) {
				$this->db->select('project_id');
				$this->db->from('project_master');
				$this->db->where('project_name', $pro_name);
				if (isset($pro_id) && !empty($pro_id)) {
					$this->db->where_not_in('project_id', $pro_id);
				}
				$this->db->where("is_delete", FALSE);
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$message = "Project name ".$pro_name." already existed";
					$is_success = TRUE;
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}

	/**
	 * Get the project id to check already exists 
	 */
	public function project_id_exists() {
		$message = NULL;
		$is_success = FALSE;
		// Check if the request is an AJAX request
		if ($this->input->is_ajax_request()) {
			// Set Content-Type to JSON
			header('Content-Type: application/json');
	
			$pro_id = trim($this->input->post('pro_id'));
	
			// Validate the input
			if (!empty($pro_id)) {
				$this->db->select('project_id');
				$this->db->from('project_master');
				$this->db->where('project_auto_id', $pro_id);
				$this->db->where('is_delete', FALSE);
				$sql_query = $this->db->get();
	
				// Check if the project ID exists
				if ($sql_query->num_rows() > 0) {
					$message = "Project name ".$pro_id." already existed";
					$is_success = TRUE;
				}
			} else {
				$response['msg_string'] = "Project ID cannot be empty.";
			}
		}
	
		// Output the JSON response
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		exit;
	}
	
	/** validation allow only numeric and decimal val code */
	public function checkFloatVal($val){
        if (preg_match('/^[0-9]+(\\.[0-9]+)?$/', $val)){
            return TRUE;
        } else {
            $this->form_validation->set_message('checkFloatVal', 'This field allow only numeric and decimal value.');
            return FALSE;
        }
    }

	/**
	*Insert project record
	*/
	public function post() {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					if(!$_POST["project_auto_id"]){
						$project_auto_id = generate_new_project_id();//Get auto project id
						$_POST["project_auto_id"] = $project_auto_id;//Auto project id add to post
					}
					$validation_rules = array(
						array('field' => 'project_auto_id', 'label' => 'project auto id', 'rules' => 'trim|required|callback_projectIdExists'),
						array('field' => 'project_name', 'label' => 'project name', 'rules' => 'trim|required|callback_projectNameExists'),
						array('field' => 'project_description', 'label' => 'project description', 'rules' => 'trim|required'),
						array('field' => 'project_start_date', 'label' => 'project start date', 'rules' => 'trim|required'),
						array('field' => 'project_expected_end_date', 'label' => 'project expected end date', 'rules' => 'trim|required|callback_greterThen[' . $_POST['project_start_date'] . ']'),
						array('field' => 'client_name', 'label' => 'client name', 'rules' => 'trim|required'),
						array('field' => 'project_lead[]', 'label' => 'project lead', 'rules' => 'trim|required'),
						array('field' => 'project_budget', 'label' => 'project budget', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'cr_hour_rate', 'label' => 'project cr hours', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'warranty_period', 'label' => 'project warranty period', 'rules' => 'trim|xss_clean|required|callback_checkFloatVal'),
						array('field' => 'uat_period', 'label' => 'project uat period', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'account_manager_id', 'label' => 'project account manager', 'rules' => 'trim|required|numeric'),
						array('field' => 'estimated_hrs', 'label' => 'project estimated hours', 'rules' => 'trim|required|numeric'),
					);
					foreach($this->input->post('sprint_name') as $index=>$sprint_name){ //check sprint name dynamic field validation
						$this->form_validation->set_rules('sprint_name['.$index.']', 'project sprint', 'trim|required');
					}

					foreach($this->input->post('duration') as $index=>$duration){ //check sprint duration dynamic field validation
						$this->form_validation->set_rules('duration['.$index.']', 'project duration', 'trim|required');
					}

					foreach($this->input->post('payment_release') as $index=>$payment_release){ //check sprint payment release dynamic field validation
						$this->form_validation->set_rules('payment_release['.$index.']', 'payment release', 'trim|required');
					}

					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->project_m->post()) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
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
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "project/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/*
	*Update project record
	*/
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_3";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'project_name', 'label' => 'project name', 'rules' => 'trim|required|callback_projectNameExists[' . $id . ']'),
						array('field' => 'project_description', 'label' => 'project description', 'rules' => 'trim|required'),
						array('field' => 'project_start_date', 'label' => 'project start date', 'rules' => 'trim|required'),
						array('field' => 'project_expected_end_date', 'label' => 'project expected end date', 'rules' => 'trim|required|callback_greterThen[' . $_POST['project_start_date'] . ']'),
						array('field' => 'client_name', 'label' => 'client name', 'rules' => 'trim|required'),
						array('field' => 'project_lead[]', 'label' => 'project lead', 'rules' => 'trim|required'),
						array('field' => 'project_budget', 'label' => 'project budget', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'cr_hour_rate', 'label' => 'project cr hours', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'warranty_period', 'label' => 'project warranty period', 'rules' => 'trim|xss_clean|required|callback_checkFloatVal'),
						array('field' => 'uat_period', 'label' => 'project uat period', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'account_manager_id', 'label' => 'project account manager', 'rules' => 'trim|required|numeric'),
						array('field' => 'sprint_name[]', 'label' => 'project sprint', 'rules' => 'trim|required'),
						array('field' => 'estimated_hrs', 'label' => 'project estimated hours', 'rules' => 'trim|required|numeric'),
						
					);
					
					foreach($this->input->post('sprint_name') as $index=>$sprint_name){
						$this->form_validation->set_rules('sprint_name['.$index.']', 'project sprint', 'trim|required');
					}

					foreach($this->input->post('duration') as $index=>$duration){
						$this->form_validation->set_rules('duration['.$index.']', 'project duration', 'trim|required');
					}

					foreach($this->input->post('payment_release') as $index=>$payment_release){
						$this->form_validation->set_rules('payment_release['.$index.']', 'payment release', 'trim|required');
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->project_m->put($id)) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}
			if (isset($id) && !empty($id)) {
				$output_data["update_data"] = $this->project_m->index($id); //get all record
				$output_data['sprint_data'] = $this->project_m->getAllSprintData($id); //Get all inserted sprint with specific id
	
				$output_data["get_project_lead"] = get_project_lead($id);
				if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
					$output_data["update_data"] = $output_data["update_data"][0];
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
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
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "project/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**
	*Delete project
	*/
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_4 = $chids["cnt_17_1_4"];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->project_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						//$message = "Error into removeing " . $child["short_title"];
						$message = $this->auth->set_error_message("Grade exists in " . ucfirst($child['short_title']));
					}
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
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

	/**
	*Get dynamic data for listing page using Datatable
	*/
	public function filter_data() {
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$isAllowEdit = FALSE;
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$isAllowEdit = TRUE;
		}
		$list = $this->project_m->get_datatables($isAllowEdit);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$created_date_ts = strtotime($value->project_created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$view_str = NULL;
			$project_budget = $member_count =  $member_count_display = $project_lead_count = $project_lead_display = $arrow = $cr_count = $actual_costing = $ideal_costing = $actualCostRound = $idealCostRound = NULL;
			$totalActualCost = $displayActualCost = $idealCost = $displayIdealCost = 0;
			$temp_put_link = "javascript:void(0)";
			$put_link = $cnt["url"] . "put/";
			$dashborad_link = $cnt["url"] . "dashboard/";
			$id = $value->project_id;
			$member_count = $value->member_count;
			$project_lead = $value->project_lead_name;
			$project_lead_count = $value->leader_count;
			$cr_count = $value->cr_count;
			$currentMonth = date('Y-m');

			$view_link = $dashborad_link. $id;
			$view_str = "<li><a title='View' data-popup='tooltip' class='' href='".$view_link."'><i class='icon-eye theme-color font-lg'></i></a></li>";

			if ($isAllowEdit) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='main-pro-edit-list' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
				if($cr_count >= 1){
					$arrow = "<a  data-id='".$id."' class='custom-arrow-link pro-cr-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a><a href='".$view_link."'>".$value->project_auto_id."</a>";
				}else{
					$arrow = "<span class='no-pro-arrow'></span><a href='".$view_link."'>".$value->project_auto_id."</a>";
				}
			}else{
				if($cr_count >= 1){
					$arrow = "<a  data-id='".$id."' class='custom-arrow-link pro-cr-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a><label>".$value->project_auto_id."</label>";
				}else{
					$arrow = "<span class='no-pro-arrow'></span><label>".$value->project_auto_id."</label>";
				}
			}
			/*if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}*/
				
			$project_budget = ($value->project_budget) ? $value->project_budget : "0";
			$get_project_member = $this->project_m->get_project_member($id, TRUE);
			$member_array = "";
			$leader_array = "";
			$displayActualCost = 0;	
			$displayIdealCost = 0;
			if($get_project_member){
				$member_array .= "<label style='text-align: center;'><b>MEMBERS</b></label><table>";
				$leader_array .= "<label class='text-center'><b>PROJECT LEAD</b></label><table>";
				foreach ($get_project_member as $key => $all_mem) {
					//$uaccHourlyRate = actualHourlyRate($all_mem['uacc_id'], $currentMonth);
					//$fixedHourlyRate = fixedHourlyRate($all_mem['uacc_id'], $currentMonth);
					
					// $actualCost = projectActualCosting($id, $currentMonth); //get old actual cost calculation

					// CHANGES IN ACTUAL AND IDEAL COST 

					// $actualCost = get_new_actual_cost($id); //get new actual costing value for all months calculation
						$actualCost = $value->Actual_cost;
					if(!empty($actualCost)){
						$actualCostRound = round($actualCost, 2);
						$displayActualCost = ($actualCostRound) ? $actualCostRound : 0;	
					}else{
						$displayActualCost = ($actualCost) ? $actualCost : 0;
					}
					
					// $idealCost = projectIdealCosting($id, $currentMonth); //get old ideal cost calculation
					
					// $idealCost = get_new_ideal_cost($id); //get new ideal cost calculation
						$idealCost = $value->Ideal_cost;
					if(!empty($idealCost)){
						$idealCostRound = round($idealCost, 2);
						$displayIdealCost = ($idealCostRound) ? $idealCostRound : 0;
					}else{
						$displayIdealCost = ($idealCost) ? $idealCost : 0;
					}

					$member_array .= "<tr><td>".$all_mem['member_name']."</td></tr>";
					if($all_mem['user_role'] == 1){
						$leader_array .= "<tr><td>".$all_mem['member_name']."</td></tr>";
					}
				}
				$member_array .= "</table>";
				$leader_array .= "</table>";
			}
			
			if($member_count){
				$member_count_display =  "<a title='Members' pro-id='".$id."' pro-name='".$value->project_name."' pro-count='".$member_count."' data-popup='tooltip' class='blue-cls member-count-listing custom_tooltip'>".$member_count."<span class='tooltiptext'>".$member_array."</span></a>";
			}else{
				$member_count_display = 0;
			}

			if($project_lead_count > 1){
				$project_lead_display = "<span class='custom_tooltip'>".$project_lead." + <span class='blue-cls'>".($project_lead_count-1)."<span class='tooltiptext'>".$leader_array."</span></span></span>";
			}elseif($project_lead_count == 1){
				$project_lead_display = $project_lead;
			}else{
				$project_lead_display = "-";
			}

			/** check if costing value is NAN so set variable is 0 */
			if (is_nan($displayActualCost)) {
				$displayActualCost = 0;
			}
			if (is_nan($displayIdealCost)) {
				$displayIdealCost = 0;
			}

			$actual_costing = "<span title='Actual Costing' pro-id='".$id."' class=''>".$displayActualCost."</span>";
			$ideal_costing = "<span title='Ideal Costing' pro-id='".$id."' class=''>".$displayIdealCost."</span>";
			// $actual_costing = "<a title='Actual Costing' data-popup='tooltip' pro-id='".$id."' class='blue-cls act-cost-list'>".$displayActualCost."</a>";
			// $ideal_costing = "<a title='Ideal Costing' data-popup='tooltip' pro-id='".$id."' class='blue-cls ideal-cost-list'>".$displayIdealCost."</a>";
			
			$row[] = $arrow;
			$row[] = $value->project_name;
			$row[] = date('j M, Y', strtotime($value->project_start_date));
			$row[] = $value->client_name;
			$row[] = date('j M, Y', strtotime($value->project_expected_end_date));
			$row[] = $member_count_display;
			$row[] = $project_lead_display;
			$row[] = $actual_costing;
			$row[] = $ideal_costing;
			$row[] = $project_budget;
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $view_str. $edit_str . $delete_str . "</ul>";
			$data[] = $row;
		}
		

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->project_m->count_all($isAllowEdit),
			"recordsFiltered" => $this->project_m->count_filtered($isAllowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	public function view_filter_data() {
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		$cnt_17_1_2 = $chids["cnt_17_1_1"];
		// $child = $cnt_child[$cnt_key];
		$isAllowEdit = FALSE;
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$isAllowEdit = TRUE;
		}

		$isAllowEdit = FALSE;
		$list = $this->project_m->get_datatables($isAllowEdit);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$project_lead = array();
			$created_date_ts = strtotime($value->project_created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$view_str = NULL;
			$project_budget = $member_count =  $member_count_display = $project_lead_count = $project_lead_display = $arrow = $cr_count = $actual_costing = $ideal_costing = NULL;
			$project_lead_count = 0;
			$temp_put_link = "javascript:void(0)";
			$put_link = $cnt["url"] . "put/";
			$dashborad_link = $cnt["url"] . "dashboard/";
			$id = $value->project_id;
			$member_count = $value->member_count;
			//$project_lead = $value->project_lead_name;
			//$project_lead_count = $value->leader_count;
			$cr_count = $value->cr_count;
			$currentMonth = date('Y-m');

			
			$view_link = $dashborad_link. $id;
			$view_str = "<li><a title='View' data-popup='tooltip' class='' href='".$view_link."'><i class='icon-eye theme-color font-lg'></i></a></li>";

			if($cr_count >= 1){
				$arrow = "<a  data-id='".$id."' class='custom-arrow-link pro-cr-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a><a href='".$view_link."'>".$value->project_auto_id."</a>";
			}else{
				$arrow = "<span class='no-pro-arrow'></span><a href='".$view_link."'>".$value->project_auto_id."</a>";
			}
			//$project_budget = ($value->project_budget) ? "$ ".$value->project_budget : "-";

			//get total members name
			$get_project_member = $this->project_m->get_project_member($id, TRUE);
			$member_array = "";
			$leader_array = "";
			if($get_project_member){
				$member_array .= "<label style='text-align: center;'><b>MEMBERS</b></label><table>";
				$leader_array .= "<label class='text-center'><b>PROJECT LEAD</b></label><table>";
				$project_lead_count = 0;
				foreach ($get_project_member as $key => $all_mem) {
					//$uaccHourlyRate = actualHourlyRate($all_mem['uacc_id'], $currentMonth);
					//$fixedHourlyRate = fixedHourlyRate($all_mem['uacc_id'], $currentMonth);
					$member_array .= "<tr><td>".$all_mem['member_name']."</td></tr>";
					if($all_mem['user_role'] == 1){
						$project_lead[] = $all_mem['member_name'];
						$project_lead_count++;
						$leader_array .= "<tr><td>".$all_mem['member_name']."</td></tr>";
					}
				}
				$member_array .= "</table>";
				$leader_array .= "</table>";
			}

			if($project_lead_count > 1){
				$project_lead_display = "<span class='custom_tooltip'>".$project_lead[0]." + <span class='blue-cls'>".($project_lead_count-1)."<span class='tooltiptext'>".$leader_array."</span></span></span>";
			}elseif($project_lead_count == 1){
				$project_lead_display = $project_lead;
			}else{
				$project_lead_display = "";
			}
			
			if($member_count){
				$member_count_display =  "<a title='Members' pro-id='".$id."' pro-name='".$value->project_name."' pro-count='".$member_count."' data-popup='tooltip' class='blue-cls member-count-listing custom_tooltip'>".$member_count."<span class='tooltiptext'>".$member_array."</span></a>";
			}else{
				$member_count_display = 0;
			}

			
			//$actual_costing = "<a title='Actual Costing' data-popup='tooltip' class='blue-cls act-cost-list'>$ -</a>";
			//$ideal_costing = "<a title='Ideal Costing' data-popup='tooltip' class='blue-cls ideal-cost-list'>$ -</a>";
			
			$row[] = $arrow;
			$row[] = $value->project_name;
			$row[] = date('j M, Y', strtotime($value->project_start_date));
			$row[] = $value->client_name;
			$row[] = date('j M, Y', strtotime($value->project_expected_end_date));
			$row[] = $member_count_display;
			$row[] = $project_lead_display;
			//$row[] = $actual_costing;
			//$row[] = $ideal_costing;
			//$row[] = $project_budget;
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $view_str. $edit_str . $delete_str . "</ul>";
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->project_m->count_all($isAllowEdit),
			"recordsFiltered" => $this->project_m->count_filtered($isAllowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//Get user name and group name by autocomplete while add member in project
    public function search_user_auto(){
        $output_data = array();
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();

        if ($this->input->is_ajax_request()) {
			if (isset($_GET['q']) && !is_null($_GET['q'])) {
				$response = search_user_auto($_GET['q']);
				if($response){
					$is_success = TRUE;
				} else {
					$message = $this->auth->set_error_message("Data not found");
				}
			} else {
				$message =  "Data has been not found";
			}    
            
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		} 
	}
	
	/**
	 * Get Project member details
	 */
	public function get_project_member(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if (isset($_POST['pro_id']) && !empty($_POST['pro_id']) ) {
					$pro_id = $_POST['pro_id'];
					$response = $this->project_m->get_project_member($pro_id);
					if($response){
						$is_success = TRUE;
					}else{
						$message =  "No any project member added yet";	
					}
                } else {
					$message =  "Data has been not found";
				}    
            } else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
	
	/**
	 * Insert project member data
	 */
	public function post_project_member(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $_POST['pro_id']); //get roles permission

		if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
                $this->load->library('form_validation');
                $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

                if (isset($_POST) & !empty($_POST)) {
                        $validation_rules = array(
                            array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required'),
                        );
                        $this->form_validation->set_rules($validation_rules);

                        if ($this->form_validation->run() === true) { 
							$response = $this->project_m->post_project_member();
							if($response){
								$is_success = TRUE;
								$message = "Record has been saved successfully";
							} else {
								$message = $this->auth->set_error_message("Server encounter error");
							}
                        } else {
                            $this->auth->set_error_message("Please Correct the form error");
                        }
                }else {
					$message =  "Server encounter an error";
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

	/**
	 * Project detail page dashboard page
	 */
	public function dashboard($pro_id = NULL) {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->current_user["uacc_id"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(is_numeric($pro_id) && is_exists_project($pro_id)){
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$output_data["get_project_details"] = $this->project_m->index($pro_id);

				if (isset($_POST) & !empty($_POST) && isset($_POST["basic_detail"])) {
					$project_auto_id = generate_new_project_id();//Get auto project id
					$_POST["project_auto_id"] = $project_auto_id;//Auto project id add to post
					$validation_rules = array(
						array('field' => 'project_name', 'label' => 'project name', 'rules' => 'trim|required|callback_projectNameExists'),
						array('field' => 'project_description', 'label' => 'project description', 'rules' => 'trim|required'),
						array('field' => 'project_start_date', 'label' => 'project start date', 'rules' => 'trim|required'),
						array('field' => 'project_expected_end_date', 'label' => 'project expected end date', 'rules' => 'trim|required|callback_greterThen[' . $_POST['project_start_date'] . ']'),
						array('field' => 'client_name', 'label' => 'client name', 'rules' => 'trim|required'),
						array('field' => 'project_lead[]', 'label' => 'project lead', 'rules' => 'trim|required'),
						array('field' => 'project_budget', 'label' => 'project budget', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->project_m->post()) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}else{
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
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
			"child" => $chid,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data['current_user'] = $current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/project_dashboard";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**
	 * Load project details tab
	 */
	public function load_details(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$edit = True;
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
				$output_data["get_list"] = $this->project_m->index($pro_id);
				$output_data["get_cost"] = get_costing($pro_id);
				// $output_data["milestone_data"] = $this->project_m->getAllMilestoneData($pro_id); //Get all inserted sprint with specific id
				$output_data["sprint_data"] = $this->project_m->getAllSprintData($pro_id); //Get all inserted sprint with specific id
				$output_data["get_project_lead"] = get_project_lead($pro_id);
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
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['edit'] = $edit;
		$data['output_data'] = $output_data;
		$this->load->view('project/details_load', $output_data);
	}
	/**
	 * Check task already exist or not
	 */
	public function check_task(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;	
		$sprint_id = $this->input->post('sprint_id');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(!empty($sprint_id)){
				if(check_task_exist($sprint_id)){
					$is_success = TRUE;
					$message = "Sprint deleted successfully";
				}else{
					$is_success = FALSE;
					$message = "You can not delete the sprint because task is exist";
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	}

	/**
	 * Update details tab data
	 */
	// public function put_detail_link() {
	// 	echo "<pre>";
	// 	print_r($_POST);die;
	// 	$output_data = array();
	// 	$cnt = $this->project_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_17_1_1";
	// 	$child = $cnt_child[$cnt_key];
	// 	// $chids = $child["childs"];
	// 	// $cnt_17_1_1 = $chids["cnt_17_1_3"];
	// 	$message = NULL;
	// 	$is_success = FALSE;
	// 	$response = $member_count = NULL;

	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 			$this->load->library('form_validation');
	// 			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

	// 			if (isset($_POST['pro_id']) & !empty($_POST['pro_id']) && isset($_POST['details_submit_button'])) {
	// 				$validation_rules = array(
	// 					array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
	// 					array('field' => 'project_description', 'label' => 'project description', 'rules' => 'trim|required'),
	// 					array('field' => 'project_start_date', 'label' => 'project start date', 'rules' => 'trim|required'),
	// 					array('field' => 'project_expected_end_date', 'label' => 'project expected end date', 'rules' => 'trim|required|callback_greterThen[' . $_POST['project_start_date'] . ']'),
	// 					array('field' => 'client_name', 'label' => 'client name', 'rules' => 'trim|required'),
	// 					array('field' => 'project_lead[]', 'label' => 'project lead', 'rules' => 'trim|required'),
	// 					array('field' => 'project_budget', 'label' => 'project budget', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
	// 					array('field' => 'cr_hour_rate', 'label' => 'project cr hours', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
	// 					array('field' => 'warranty_period', 'label' => 'project warranty period', 'rules' => 'trim|xss_clean|required|callback_checkFloatVal'),
	// 					array('field' => 'uat_period', 'label' => 'project uat period', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
	// 					array('field' => 'account_manager_id', 'label' => 'project account manager', 'rules' => 'trim|required|numeric'),
	// 				);
	// 				// foreach ($this->input->post('milestone_name') as $index => $milestone_name) {
	// 				// 	$this->form_validation->set_rules('milestone_name[' . $index . ']', 'project milestone', 'trim|required');
	// 				// }
	// 				// foreach ($this->input->post('milestone_duration') as $index => $milestone_duration) {
	// 				// 	$this->form_validation->set_rules('milestone_duration[' . $index . ']', 'project milestone duration', 'trim|required|numeric');
	// 				// }
	// 				foreach($this->input->post('sprint_name') as $index=>$sprint_name){ //check sprint name dynamic field validation
	// 					$this->form_validation->set_rules('sprint_name['.$index.']', 'project sprint', 'trim|required');
	// 				}
	// 				foreach ($this->input->post('sprint_start_date') as $index => $sprint_start_date) {
	// 					$this->form_validation->set_rules('sprint_start_date[' . $index . ']', 'project sprint start date', 'trim|required');
	// 				}
	// 				foreach ($this->input->post('sprint_end_date') as $index => $sprint_end_date) {
	// 					$this->form_validation->set_rules('sprint_end_date[' . $index . ']', 'project sprint end date', 'trim|required');
	// 				}

	// 				$this->form_validation->set_rules($validation_rules);
	// 				if ($this->form_validation->run() === true) {
	// 					$pro_id = $_POST['pro_id'];
	// 					if ($this->project_m->put($pro_id)) {
	// 						$is_success = TRUE;
	// 						$message = "Project details has been updated.";
	// 					}else{
	// 						$message = $this->auth->set_error_message("Error while inserting record");
	// 					}
	// 				}else{
	// 					$message = $this->auth->set_error_message("Please Correct the form error");
	// 				}
	// 			}else{
	// 				$message = $this->auth->set_error_message("Required parameter not found");
	// 			}

	// 		}else{
	// 			$message = $this->config->item("access_right_msg");
	// 		}
	// 		$this->auth->clear_messages();
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	// 		return;
	// 	}else{
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }
	public function put_detail_link() {
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = $member_count = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST['pro_id']) & !empty($_POST['pro_id']) && isset($_POST['details_submit_button'])) {
					$validation_rules = array(
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
						array('field' => 'project_description', 'label' => 'project description', 'rules' => 'trim|required'),
						array('field' => 'project_start_date', 'label' => 'project start date', 'rules' => 'trim|required'),
						array('field' => 'project_expected_end_date', 'label' => 'project expected end date', 'rules' => 'trim|required|callback_greterThen[' . $_POST['project_start_date'] . ']'),
						array('field' => 'client_name', 'label' => 'client name', 'rules' => 'trim|required'),
						array('field' => 'project_lead[]', 'label' => 'project lead', 'rules' => 'trim|required'),
						array('field' => 'project_budget', 'label' => 'project budget', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'cr_hour_rate', 'label' => 'project cr hours', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'warranty_period', 'label' => 'project warranty period', 'rules' => 'trim|xss_clean|required|callback_checkFloatVal'),
						array('field' => 'uat_period', 'label' => 'project uat period', 'rules' => 'trim|required|xss_clean|callback_checkFloatVal'),
						array('field' => 'account_manager_id', 'label' => 'project account manager', 'rules' => 'trim|required|numeric'),
						array('field' => 'estimated_hrs', 'label' => 'project estimated hours', 'rules' => 'trim|required|numeric'),
					);
					foreach($this->input->post('sprint_name') as $index=>$sprint_name){ //check sprint name dynamic field validation
						$this->form_validation->set_rules('sprint_name['.$index.']', 'project sprint', 'trim|required');
					}

					foreach($this->input->post('duration') as $index=>$duration){ //check sprint duration dynamic field validation
						$this->form_validation->set_rules('duration['.$index.']', 'project duration', 'trim|required');
					}

					foreach($this->input->post('payment_release') as $index=>$payment_release){ //check sprint payment release dynamic field validation
						$this->form_validation->set_rules('payment_release['.$index.']', 'payment release', 'trim|required');
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$pro_id = $_POST['pro_id'];
						if ($this->project_m->put($pro_id)) {
							$is_success = TRUE;
							$message = "Project details has been updated.";
						}else{
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else{
					$message = $this->auth->set_error_message("Required parameter not found");
				}

			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


	/**
	* Load Members page 
	*/
	public function load_members(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;
		$current_user = $this->current_user["uacc_id"];

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$edit = True;
				if(isset($_POST['pro_para'])){
					$get_para = $_POST['pro_para'];
					$pro_id = $get_para['pro_id'];

					$getPermission = get_user_roles($current_user, $pro_id);

					if(!empty($getPermission)){
						$output_data['roles'] = $getPermission;
					}

					if(is_numeric($pro_id) && is_exists_project($pro_id)){
						$output_data["get_members_list"] = $this->project_m->get_all_members_details($pro_id);
					}else{
						// $this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
						// $this->session->set_flashdata($this->auth->get_messages_array());
						// redirect($cnt["url"]);
					}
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
				"child" => $child,
			);
			$this->load->vars("active_menu_key", $cnt_key);

			$output_data['pro_id'] = $pro_id;
			$output_data['edit'] = $edit;
			$data['output_data'] = $output_data;
			$this->load->view('project/members_load', $output_data);
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	* Update project publish status
	*/
	public function update_publish_status(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($cnt_17_1_3["privilege_key"], $cnt_17_1_3["privilege_require"])) {
                if (is_numeric($_POST['pro_id'])  && is_exists_project($_POST['pro_id'])) {
					if($this->project_m->update_publish_status()){
						$is_success = TRUE;
						$message =  "Project status has been successfully changed";
					}else{
						$message =  "Error while updating project status";	
					}
                } else {
					$message = $this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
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

	//update billable status
	public function update_billable_status(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if (is_numeric($_POST['pro_id'])  && is_exists_project($_POST['pro_id'])) {
					if($this->project_m->update_billable_status()){
						$is_success = TRUE;
						$message =  "Billable status has been successfully changed";
					}else{
						$message =  "Error while updating billable status";	
					}
                } else {
					$message = $this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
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

	/**
	*Remove user from project and make user status inactive 
	*/
	public function inactive_project_member(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $_POST['pro_id']);

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
                if (is_numeric($_POST['pro_id']) && is_numeric($_POST['uacc_id']) && is_exists_member($_POST['pro_id'],$_POST['uacc_id'],TRUE)) {
					if($this->project_m->inactive_project_member()){
						$is_success = TRUE;
						$message =  "User has been removed successfully from list";
					}else{
						$message =  "Error while removing user from list";	
					}
                } else {
					$message = $this->auth->set_error_message("Requested member user has been not found");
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

	/**
	* Add back to active list and make user status Active
	*/
	public function active_project_member(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];

		$message = NULL;
		$is_success = FALSE;
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $_POST['pro_id']);

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
                if (is_numeric($_POST['pro_id']) && is_numeric($_POST['uacc_id']) && is_exists_member($_POST['pro_id'], $_POST['uacc_id'])) {
					if($this->project_m->active_project_member()){
						$is_success = TRUE;
						$message =  "User has been added successfully";
					}else{
						$message =  "Error while inserting user from list";	
					}
                } else {
					$message = $this->auth->set_error_message("Requested member user has been not found");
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

	/**
	* Load Change requests page
	*/
	public function load_crs(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];

		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$edit = True;
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
				$current_user = $this->current_user["uacc_id"];
				$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

				if(!empty($getPermission)){
					$output_data['roles'] = $getPermission;
				}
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
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
		$data['output_data'] = $output_data;
		$this->load->view('project/crs_load', $output_data);
	}

	/**
	*Get dynamic data for listing page using Datatable for change request
	*/
	public function filter_data_cr() {
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$cr_edit = $cnt_child["cnt_17_1_3"];
		$cr_delete = $cnt_child["cnt_17_1_4"];
		$isAllowEdit = $isAllowDelete = FALSE;

		$pro_id = $_POST['pro_id'];
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

		if ($this->auth->is_privileged($cr_edit["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE){
			$isAllowEdit = TRUE;
		}
		if ($this->auth->is_privileged($cr_delete["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
			$isAllowDelete = TRUE;
		}

		$list = $this->change_request_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		$sr_no = 1;
		foreach ($list as $value) {
			$no++;
			$row = array();
			$edit_str = NULL;
			$delete_str = NULL;
			$view_str = NULL;
			$id = $pro_id = $cr_name = $approved_date =  $expected_end_date = $budget = $created_date = NULL;
			$put_link = $cnt["url"] . "put_cr/";
			$id = $value->id;
			$pro_id = $value->pro_id;
			$cr_name = $value->name;
			$approved_date = $value->approved_date;
			$expected_end_date = $value->expected_end_date;
			$budget = $value->budget;
			$created_date = $value->created_date;

			if($isAllowEdit == TRUE){	
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-cr-list' cr-main='true' pro-id='".$pro_id."' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
			}
			if ($isAllowDelete == TRUE) {
				$delete_str = "<li><a href='' data-toggle='modal' data-type='1' data-target='#cr_delete_modal' title='Delete' data-popup='tooltip' class='crlist_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
			
			$row[] = "<span style='padding-left:10px !important;'>".$sr_no."</span>";
			$row[] = $cr_name;
			$row[] = date('j M, Y', strtotime($approved_date));
			$row[] = date('j M, Y', strtotime($expected_end_date));
			$row[] = date('j M, Y', strtotime($created_date));
			if($isAllowEdit == TRUE || $isAllowDelete == TRUE){
				$row[] = $budget;
				$row[] = "<ul class='icons-list'>" . $view_str. $edit_str . $delete_str . "</ul>";
			}
			$data[] = $row;
			$sr_no++;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->change_request_m->count_all(),
			"recordsFiltered" => $this->change_request_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//on validation ajax request check CR name exists or not
	public function cr_name_exists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cr_name = trim($this->input->post("name"));
			$pro_id = trim($this->input->post("pro_id"));
			$cr_id = trim($this->input->post("cr_id"));
			$this->db->select('t1.id');
			$this->db->from('project_crs t1');
			$this->db->where("t1.pro_id", $pro_id);
			$this->db->where("t1.name", $cr_name);
			$this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if(!empty($cr_id) && isset($cr_id)){
				$this->db->where_not_in('t1.id', $cr_id);
			}
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$message = "CR name ".$cr_name." already existed";
				$is_success = TRUE;
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}

	//call back validation check for CR name already exists or not
	public function crnameExists($cr_name=NULL, $pro_id=NULL, $cr_id=NULL) {
		// $cr_name = trim($this->input->post("name"));
		// $pro_id = trim($this->input->post("pro_id"));
		// $cr_id = trim($this->input->post("cr_id"));
		$this->db->select('t1.id');
		$this->db->from('project_crs t1');
		$this->db->where("t1.pro_id", $pro_id);
		$this->db->where("t1.name", $cr_name);
		$this->db->where("t1.status", TRUE);
		$this->db->where("t1.is_delete", FALSE);
		if(!empty($cr_id) && isset($cr_id)){
			$this->db->where_not_in('t1.id', $cr_id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('crnameExists',"Task name ".$cr_name." already existed");
			return False;
		} else {
			return true;
		}
	}


	public function checkDateValidation() {
		$pro_id = trim($this->input->post("pro_id"));
		$approved_date = trim($this->input->post("approved_date"));
		$etaDate = trim($this->input->post("expected_end_date"));

		$apStart = date("d-m-Y", strtotime($approved_date));
		$etaEnd = date("d-m-Y", strtotime($etaDate));

		if(strtotime($etaEnd) > strtotime($apStart) ){
			$get_project_data = array();
			$get_project_data = get_project_data($pro_id); //get all project data
			$convertStartDate = $get_project_data->project_start_date; //get project start date
			$convertEndDate = $get_project_data->project_expected_end_date; //get project end date
			$project_start_date = date("d-m-Y", strtotime($convertStartDate));
			$project_end_date =  date("d-m-Y", strtotime($convertEndDate));
			if(((strtotime($apStart) >= strtotime($project_start_date)) && (strtotime($apStart) <= strtotime($project_end_date))) && ((strtotime($etaEnd) >= strtotime($project_start_date)) && (strtotime($etaEnd) <= strtotime($project_end_date))) ){
				return TRUE;
			} else {
				$this->form_validation->set_message('checkDateValidation',"Approve date or ETA is not between project start and end dates");
				return FALSE; 
			}
		} else {
			$this->form_validation->set_message('checkDateValidation',"Approve date or ETA is not between project start and end dates");
			return FALSE; 
		}
	}


	/**
	*Insert change request data 
	*/
	public function post_cr(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$file_upload = true;
		$upload = true;
		$pro_id = $_POST['pro_id'];
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $pro_id); //get roles permission
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
						array('field' => 'name', 'label' => 'CR name', 'rules' => 'trim|required'),
						array('field' => 'approved_date', 'label' => 'approved date', 'rules' => 'trim|required'),
						array('field' => 'expected_end_date', 'label' => 'expected end date', 'rules' => 'trim|required'),
						array('field' => 'budget', 'label' => 'budget', 'rules' => 'trim|required'),
					);

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$pro_id = trim($this->input->post("pro_id"));
						$crName = trim($this->input->post("name"));
						if($this->crnameExists($crName, $pro_id)){
							$crFolderPath = getSlugBackSlash($crName);
							$get_project_data = get_project_data($pro_id);
							$project_name = $get_project_data->project_name;
							$projectPath = getSlugBackSlash($project_name);
							$crFolderLoc = $this->document_path.$this->pro_doc_path.$projectPath.$this->doc_cr_path;
							$folderFullPath = $crFolderLoc.$crFolderPath;

							$_POST['cr_loc_path'] = $crFolderLoc;

							// If files are selected to upload 
							if(!empty($_FILES['cr_file']['name']) && count(array_filter($_FILES['cr_file']['name'])) > 0){
								$filesCount = count($_FILES['cr_file']['name']);
								for($i = 0; $i < $filesCount; $i++){
									$_FILES['file']['name']     = $_FILES['cr_file']['name'][$i]; 
									$_FILES['file']['type']     = $_FILES['cr_file']['type'][$i]; 
									$_FILES['file']['tmp_name'] = $_FILES['cr_file']['tmp_name'][$i]; 
									$_FILES['file']['error']     = $_FILES['cr_file']['error'][$i]; 
									$_FILES['file']['size']     = $_FILES['cr_file']['size'][$i];

									$dir = dirname($_FILES["file"]["tmp_name"]);
									$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
									rename($_FILES["file"]["tmp_name"], $destination);
									$file = pathinfo($destination);
									$s3_file = $file['filename'].'.'.strtolower($file['extension']);
									$s3_file = str_replace(' ', '', $s3_file);
									if($this->change_request_m->fileExists($s3_file, $pro_id, $folderFullPath)){
										$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
										$s3_file = str_replace(' ', '', $s3_file);
									}

									$getS3Path = $folderFullPath.$s3_file;
									
									// if(ENVIRONMENT == "production"){
										//$upload = $this->s3_upload->upload_file($destination, $folderFullPath, $s3_file);
									$upload = $this->s3_upload->upload_docs_file($destination, $getS3Path);
									// }
									if($upload){
										$_POST['loc_path'] = $folderFullPath;
										$_POST['cr_file'][$i] = $s3_file;
									}else{
										$message = "File not uploaded";
										$this->auth->clear_messages();
										echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
										return;
									}
								}
							}
							if($this->checkDateValidation()){
								if($this->change_request_m->post_cr()){
									$is_success = TRUE;
									$message = "Change request has been added.";
								} else {
									$message = $this->auth->set_error_message("Error while inserting record");
								}
							}else{
								$message = "Approve date or ETA is not between project start and end dates";
							}
						}else{
							$message = $this->auth->set_error_message("CR name ".$_POST['cr_name']." already exists.");
						}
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

	/**
	*Update change request data 
	*/
	public function put_cr(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$upload = TRUE;
		$pro_id = $_POST['pro_id'];
		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $pro_id); //get roles permission
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'cr_id', 'label' => 'change request id', 'rules' => 'trim|required|numeric'),
						array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
						array('field' => 'name', 'label' => 'CR name', 'rules' => 'trim|required'),
						array('field' => 'approved_date', 'label' => 'approved date', 'rules' => 'trim|required'),
						array('field' => 'expected_end_date', 'label' => 'expected end date', 'rules' => 'trim|required'),
						array('field' => 'budget', 'label' => 'budget', 'rules' => 'trim|required'),
					);

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$pro_id = trim($this->input->post("pro_id"));
						$cr_id = trim($this->input->post("cr_id"));
						$crName = trim($this->input->post("name"));
						if($this->crnameExists($crName, $pro_id, $cr_id)){
							$get_project_data = get_project_data($pro_id);
							$project_name = $get_project_data->project_name;
							$projectPath = getSlugBackSlash($project_name);
							$folderFullPath = $this->document_path.$this->pro_doc_path.$projectPath.$this->doc_cr_path;
							$getDocResponse = $this->change_request_m->get_doc_change_request($cr_id, $pro_id, NULL, TRUE);
							if($getDocResponse){
								$getDocRes = $getDocResponse[0];
								$folPath = $getDocRes['path'];
								$folSlug = $getDocRes['slug'];
								$folSlug = rtrim($folSlug, '/') . '/';
								$folderFullPath = $folPath.$folSlug;
							}

							// If files are selected to upload 
							if(!empty($_FILES['cr_file']['name']) && count(array_filter($_FILES['cr_file']['name'])) > 0){
								$filesCount = count($_FILES['cr_file']['name']);
								for($i = 0; $i < $filesCount; $i++){
									$_FILES['file']['name']     = $_FILES['cr_file']['name'][$i]; 
									$_FILES['file']['type']     = $_FILES['cr_file']['type'][$i]; 
									$_FILES['file']['tmp_name'] = $_FILES['cr_file']['tmp_name'][$i]; 
									$_FILES['file']['error']     = $_FILES['cr_file']['error'][$i]; 
									$_FILES['file']['size']     = $_FILES['cr_file']['size'][$i];

									$dir = dirname($_FILES["file"]["tmp_name"]);
									$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
									rename($_FILES["file"]["tmp_name"], $destination);
									$file = pathinfo($destination);
									$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
									$s3_file = str_replace(' ', '', $s3_file);

									if($this->change_request_m->fileExists($s3_file, $pro_id, $folderFullPath)){
										$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
										$s3_file = str_replace(' ', '', $s3_file);
									}
									$getS3Path = $folderFullPath.$s3_file;
									
									// if(ENVIRONMENT == "production"){
										//$upload = $this->s3_upload->upload_file($destination, $folderFullPath, $s3_file);
									$upload = $this->s3_upload->upload_docs_file($destination, $getS3Path);
									// }
									if($upload){
										$_POST['loc_path'] = $folderFullPath;
										$_POST['cr_file'][$i] = $s3_file;
									}else{
										$message = "File not uploaded";
										$this->auth->clear_messages();
										echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
										return;
									}
								}
							}
							
							//On remove button click remove file from s3 bucket
							if(ENVIRONMENT == "production"){
								if(isset($_POST['doc_cr_ids']) && !empty($_POST['doc_cr_ids'])){
									$doc_cr_ids = $_POST['doc_cr_ids'];
									$doc_ids = explode(",",$doc_cr_ids);
									$get_docs_file_list = getCrDoc(NULL,$doc_ids);
									if($get_docs_file_list){
										foreach ($get_docs_file_list as $key => $value) {
											$s3_file = $s3_doc_path.$value['path'].$value['name'];
											$delete_file = $this->s3_upload->delete_s3_file($s3_file);
										}
									}
								}
							}
							if($this->checkDateValidation()){
								if($this->change_request_m->put_cr()){
									$is_success = TRUE;
									$message = "Change request has been updated.";
								} else {
									$message = $this->auth->set_error_message("Error while updating record");
								}
							}else{
								$message = "Approve date or ETA is not between project start and end dates";
							}
						}else{
							$message = $this->auth->set_error_message("CR name ".$_POST['cr_name']." already exists.");
						}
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

	/**
	*Delete Change request data 
	*/
	public function delete_cr($id=NULL, $pro_id=NULL){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$deleteDocList = NULL;

		$current_user = $this->current_user["uacc_id"];
		$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
				if(is_numeric($id) && is_exists_crs($id)){
					$get_docs_file_list = $this->change_request_m->get_folder_docs_list($id);
					if($get_docs_file_list){
						foreach ($get_docs_file_list as $key => $value) {
							$deleteDocList[] = $value['id'];
							$delType = $value['type'];
							if(ENVIRONMENT == "production"){
								if($delType == intval(1)){
									$s3_file = $s3_doc_path.$value['path'].$value['name'];
									$delete_file = $this->s3_upload->delete_s3_file($s3_file);
								}
							}
						}
					}
					if ($this->change_request_m->delete_cr($id, $deleteDocList, $pro_id)) {
						$message = "Change request has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error into removing change request");
					}
				} else {
					$message = "Change request has been not found";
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

	/**
	*Get Change requests data 
	*/
	public function get_crs_data(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];;
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if(is_numeric($_POST['cr_id']) && is_exists_crs($_POST['cr_id'])){	
					$response = $this->change_request_m->get_crs_data();
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error while getting record");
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

	//Get specific project change request
	public function get_project_crs(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		$cnt_17_1_1 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if(is_numeric($_POST['pro_id']) && is_exists_project($_POST['pro_id'])){	
					$response = $this->change_request_m->get_project_crs();
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error while getting change request record");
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

	/**
	* Load costs page
	*/
	public function load_actual_costs(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;
		$isIndex = FALSE;
		$currentMonth = date('Y-m');
		$monthName = date("F", strtotime($currentMonth));

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$edit = True;
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
				$isIndex = $get_para['is_index'];
				$costType = $get_para['costType'];
				$startDate = ($get_para['startDate']) ? $get_para['startDate'] : NULL; 
				$endDate = ($get_para['endDate']) ? $get_para['endDate'] : NULL;
				$getProjectData = $this->project_m->index($pro_id);
				if($getProjectData){
					$output_data['project_data'] = $this->project_m->index($pro_id)[0];
					// $output_data['projectCostData'] = projectActualCosting($pro_id, $currentMonth, $costArray=TRUE, $startDate, $endDate); //old actual cost formula
					$output_data['projectCostData'] = get_new_actual_cost($pro_id, $costArray=TRUE, $startDate, $endDate); // new actual cost formula
				}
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
			"child" => $child,
		);
		if($startDate && $endDate){
			$startMonth = date("F", strtotime($startDate));
			$endMonth = date("F", strtotime($endDate));
			if($startMonth == $endMonth){
				$monthName = $startMonth;
			}else{
				$monthName = $startMonth."-".$endMonth;
			}
		}
		$labelInfo = "Project Actual Cost of ".$monthName. " Month";
		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
		$output_data['labelInfo'] = $labelInfo;
		$output_data['isIndex'] = $isIndex;
		$output_data['getPara'] = $get_para;
		$data['output_data'] = $output_data;
		$this->load->view('project/costs_load', $data);
	}

	/**Load Ideal Cost page */
	public function load_ideal_costs(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;
		$isIndex = FALSE;
		$currentMonth = date('Y-m');
		$monthName = date("F", strtotime($currentMonth));

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$edit = True;
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
				$isIndex = $get_para['is_index'];
				$costType = $get_para['costType'];
				$startDate = ($get_para['startDate']) ? $get_para['startDate'] : NULL; 
				$endDate = ($get_para['endDate']) ? $get_para['endDate'] : NULL;
				$getProjectData = $this->project_m->index($pro_id);
				if($getProjectData){
					$output_data['project_data'] = $this->project_m->index($pro_id)[0];
					// $output_data['projectCostData'] = projectIdealCosting($pro_id, $currentMonth, $costArray=TRUE, $startDate, $endDate);
					$output_data['projectCostData'] = get_new_ideal_cost($pro_id, $costArray=TRUE, $startDate, $endDate); //new ideal costing formula
				}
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
		if($startDate && $endDate){
			$startMonth = date("F", strtotime($startDate));
			$endMonth = date("F", strtotime($endDate));
			if($startMonth == $endMonth){
				$monthName = $startMonth;
			}else{
				$monthName = $startMonth."-".$endMonth;
			}
		}
		$labelInfo = "Project Ideal Cost of ".$monthName. " Month";
		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
		$output_data['labelInfo'] = $labelInfo;
		$output_data['isIndex'] = $isIndex;
		$output_data['getPara'] = $get_para;
		$data['output_data'] = $output_data;
		$this->load->view('project/costs_load', $data);
	}

	/**
	*get file from s3 bucket by passing name 
	*/
	function get_doc_file($doc_id = NULL){
		if(isset($_SERVER['HTTP_REFERER'])){
			if(is_numeric($doc_id) && !empty($doc_id)){
				$getDocData = getCrDoc($doc_id);
				$locPath = $getDocData->path;
				$docName = $getDocData->name;
				$s3_file = $locPath.$docName;
				$object = $this->s3_upload->get_file($s3_file);
				header('Content-Type: */*');
				echo $object->body;exit;
			}else{
				$this->auth->set_error_message("Invalid document id");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}	
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**Load Report page */
	public function load_reports(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$edit = True;
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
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
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
		$data['output_data'] = $output_data;
		$this->load->view('project/reports_load', $output_data);
	}

	public function project_total_estimated_chart(){
		$output_data = array();
		$cnt = $this->project_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$TotalClientApproved = 0;
		$TotalActual = 0;
		$TotalEstimated = 0;
		$project_id = $_POST['project_id'];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// Get total logged hours of project
			$get_total_logged_hrs = totalProjectLoggedHours($project_id,NULL,NULL,NULL,NULL,NULL);
			$totalUserLoggedseconds = $get_total_logged_hrs[0]['totalProjectLoggedHours'];
			$TotalActual = secondsIntoHours($totalUserLoggedseconds);


			// Get total estimated hours of project
			$get_total_estimated_hrs = getProjectExtimatedHours($project_id);
			$TotalClientApproved = $get_total_estimated_hrs[0]['est_hours'];

			$get_estimited_hours_total = getTotalProjectEstHours($project_id);
			$TotalEstimated = $get_estimited_hours_total[0]['total_estimated_hours'];
			
			echo json_encode(array('TotalClientApproved' => $TotalClientApproved ,'TotalActual' => $TotalActual ,'TotalEstimated' => $TotalEstimated));
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	
}