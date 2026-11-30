<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Reports extends My_CI_controller {

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->load->helper('project');
		$this->load->model("projects/reports_m");
		if (!($this->auth->is_privileged($this->reports_m->cnt["privilege_key"], $this->reports_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    public function index(){
        $output_data = array();
		$cnt = $this->reports_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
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

        /**
	*Get dynamic data for listing page Report Listing
	*/
	public function filter_data() {
		$cnt = $this->reports_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["childs"];
		$is_add = $cnt_child["cnt_17_1_2"];
        $is_edit = $cnt_child["cnt_17_1_3"];
        $is_delete = $cnt_child["cnt_17_1_4"];
		$is_admin = $this->auth->is_admin();
		$passTabPara = $pro_id = $currentMonth = NULL;

		$allowEdit = $allowDelete = $allowView = TRUE;
		if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
            $allowEdit = TRUE;
        }

		$list = $this->reports_m->get_datatables($allowEdit);

		$passTabPara = $_POST['passTabPara']; //get tab pera to task tab or user tab
		$pro_id = $_POST['pro_id']; //get project uid

		$data = array();
		$no = $_POST['start'];
		$task_assign_status = $this->config->item("task_assign_status");
		$completedTask = $task_assign_status[0]['key'];
		$inProgressTask = $task_assign_status[1]['key'];
		$currentMonth = date('Y-m');

		$sr_no = 1;
		foreach ($list as $value) {
			if($passTabPara == intval(1)){  //on task tab data display
				$no++;
				$row = array();
				$edit_str = $delete_str = $arrow_link = $taskStatusIcon = NULL;
				$task_id = $pro_id = $name = $start_date = $due_date = $task_type = $cr_id = $task_status = $created_date = $updated_date = $assign_members_count = $multiple_label = $status_word = NULL;
				$arrow = $assign_user_name = $actualField = NULL;
				$billable_hours = $estimated_hours = $total_billable_hours = $total_estimated_hours = $total_actual_hours = 0;

				$task_id = $value->id;
				$pro_id = $value->pro_id;
				$name = $value->name;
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
				
				
				// $get_actual_cost = projectActualCosting($pro_id, $currentMonth, NULL, NULL, NULL, $task_id); //old actual cost formula
				$get_actual_cost = get_new_actual_cost($pro_id, NULL, NULL, NULL, $task_id, NULL, NULL); //new actual cost formula
				if (is_nan($get_actual_cost)) {
					$get_actual_cost = 0;
				}

				$amountFieldVal = round($get_actual_cost, 2);
				
				if($value->total_actual_hours){
					$total_actual_hours = substr($value->total_actual_hours, 0, -3);
				}

				if($assign_members_count > 1){
					$arrow = "<a  data-id='".$task_id."' class='custom-arrow-link tasks-list-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a><a href='".$arrow_link."'>".$sr_no."</a>";
					$assign_user_name = "Multiple";
				}else if($assign_members_count <= 1){
					$arrow = "<span class='no-pro-arrow'></span>".$sr_no;
					$get_data = $this->reports_m->get_task_details($task_id, $single_row=TRUE);
					if($get_data){
						$taskAssignId = $get_data->id;
						$assign_user_name = $get_data->assign_user_name;
						$total_billable_hours = ($get_data->billable_hours) ? substr($get_data->billable_hours, 0, -3) : 0;
						$total_estimated_hours = ($get_data->estimated_hours) ? substr($get_data->estimated_hours, 0, -3) : 0;
						$total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
						$task_status = $get_data->task_status;
						if($is_admin || $allowEdit){
							if($task_status == $inProgressTask){
								$taskStatusIcon = "<li><a title='Mark as completed' data-index='true' class='mark-completed-task' task-id='".$task_id."' data-id= '".$taskAssignId."' href='javascript:void(0);'><i class='icon-task theme-color'></i></a></li>";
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
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
					$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-task-list' data-id= '".$task_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
				}
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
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
				$row[] = $status_word;
				//$row[] = $billable_hours." h";
				$row[] = $estimated_hours." h";
				$row[] = $actualField;
				$row[] = $amountFieldVal." USD";
				//$row[] = $dueDateField;
				//$row[] = "<ul class='icons-list'>" . $taskStatusIcon.  $edit_str . $delete_str . "</ul>";
				//$row[] = $created_date;
				$data[] = $row;
				$sr_no++;
			}elseif ($passTabPara == intval(2)) {     //on task tab data display
				$no++;
				$row = $user_task_id = $getUserTotalEstimation = $getEstUserHours = $getActualCostVal = array();
				$uacc_id = $startDate = $endDate = $userFullName = $totalUserActualCosting = $totalEstHours = $getTotalNoOfTime = $totalHours = 0;
				$uacc_id = $value->uacc_id;

				// $startDate = $currentMonth."-01";
				// if (empty($month)) {
				// 	$month = date('m');
				// }
				// if (empty($year)) {
				// $year = date('Y');
				// }
				// $result = strtotime("{$year}-{$month}-01");
				// $result = strtotime('-1 second', strtotime('+1 month', $result));
				// $endDate =  date('Y-m-d', $result);
				
				$userFullName = $value->first_name ." ". $value->last_name;
				if(isset($_POST['start_range']) && !empty($_POST['start_range']) && isset($_POST['end_range']) && !empty($_POST['end_range'])){
					$start_range = date("Y-m-d", strtotime($_POST['start_range']));
					$end_range = date("Y-m-d", strtotime($_POST['end_range']));
					//get total specific user actual hours
					$getActualTotalHours = totalProjectLoggedHours($pro_id, $start_range, $end_range, NULL, $uacc_id );
				}else{
					//get total specific user actual hours
					$getActualTotalHours = totalProjectLoggedHours($pro_id, NULL, NULL, NULL, $uacc_id );
				}
				
				//get total specific user actual hours
				// $getActualTotalHours = totalProjectLoggedHours($pro_id, $startDate, $endDate, NULL, $uacc_id );
				$conActualHours = $getActualTotalHours[0]['totalUserLoggedHours'];
				$totalActualHours = secondsIntoHours($conActualHours);

				//get total specific user estimated hours
				$getEstUserHours = totalEstUserHours($pro_id, $uacc_id );
				
				foreach($getEstUserHours as $value){
					$getTotalNoOfTime = $value['total_estimated_hours'];
					$getUserTotalEstimation[] = secondsIntoHours($getTotalNoOfTime);
				}
				
				foreach ($getUserTotalEstimation as $time) {
					$components = explode('.', $time);
					$hours = (int)$components[0]; // Extracting hours
					$minutes = (isset($components[1]) ? $components[1] : 0); // Extracting minutes (if available)
					$totalHours += $hours + ($minutes / 100); // Dividing minutes by 100 to represent in decimal
				}
				
				// Formatting the total hours to display trailing zeros
				$totalEstHours = number_format($totalHours, 2);

				// $totalEstHours = sum_of_multiple_time($getUserTotalEstimation);

				if(isset($_POST['start_range']) && !empty($_POST['start_range']) && isset($_POST['end_range']) && !empty($_POST['end_range'])){
					$start_range = date("Y-m-d", strtotime($_POST['start_range']));
					$end_range = date("Y-m-d", strtotime($_POST['end_range']));
					//get per user amount - actual costing based on user.
					$getActualCostVal = get_new_actual_cost($pro_id, NULL, $start_range, $end_range, NULL, $uacc_id); //new actual cost formula
				}else{
					//get per user amount - actual costing based on user.
					$getActualCostVal = get_new_actual_cost($pro_id, NULL, NULL, NULL , NULL, $uacc_id); //new actual cost formula
				}

				//get per user amount - actual costing based on user.
				// $getActualCostVal = projectActualCosting($pro_id, $currentMonth, NULL, $startDate, $endDate , NULL, $uacc_id); //old actual cost formula
				// $getActualCostVal = get_new_actual_cost($pro_id, NULL, $startDate, $endDate , NULL, $uacc_id); //new actual cost formula
				// $getActualCostVal = get_new_actual_cost($pro_id, NULL, NULL, NULL , NULL, $uacc_id); //new actual cost formula
				if(is_nan($getActualCostVal)) {
					$getActualCostVal = 0;
				}

				$totalUserActualCosting = round($getActualCostVal, 2); 

				$row[] = "<span class='no-pro-arrow'></span>".$sr_no;
				$row[] = $userFullName;
				$row[] = $totalEstHours." h";
				$row[] = $totalActualHours." h";
				$row[] = $totalUserActualCosting." USD";
				
				$data[] = $row;

				$sr_no++;
			}
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->reports_m->count_all($allowEdit),
			"recordsFiltered" => $this->reports_m->count_filtered($allowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//get multiple assignee users
	public function get_multiple_assignee(){
		$output_data = array();
		$cnt = $this->reports_m->cnt;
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
					$task_id = $_POST['task_id']; //store task id
					$response = $this->reports_m->get_task_details($task_id); //get task details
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

	//pie chart display value.
	public function get_pie_chart_data(){
		$proId = $_POST['pro_id']; 
		$currentMonth = date('Y-m');
		$getActualTotalVal = $getActualTotalValRound = $getProData = $getProBudget = $totalCountAmountProfit = $totalProfitInPer = $totalProfitRound = $passLoseVal = NULL;

		// $getActualTotalVal = projectActualCosting($proId, $currentMonth); //old actual cost formula
		$getActualTotalVal = get_new_actual_cost($proId); //new actual cost formula
		if (is_nan($getActualTotalVal)) {
			$getActualTotalVal = 0;
		}

		$getActualTotalValRound = round($getActualTotalVal, 2); //get total current month consting
		$getProData = get_project_data($proId);
		$getProBudget = round($getProData->project_budget, 2); //get total budget

		$totalCountAmountProfit = (floatval($getProBudget) - floatval($getActualTotalValRound)); //get total value of profit.
		$totalProfitInPer = ((floatval($totalCountAmountProfit) * intval(100)) / floatval($getProBudget) ); //total percantage value of profit.
		$totalProfitRound = (round($totalProfitInPer, 2))." %"; //total profit or lose val.

		//tested lose $totalProfitInPer = floatval(-25.50);
		//test Zero $totalProfitInPer = floatval(0.0);
		 
		//return profit val
		if($totalProfitInPer > 0){ 
			if($_POST["action"] == 'fetch'){
				$demoResult[] = array(
					'language' => 'Costing',
					'total'  => $getActualTotalValRound,
					'color'  => '#789929'
				);
		
				$demoResult[] = array(
					'language' => 'Profit',
					'total'  => round($totalProfitInPer, 2),
					'color'  => '#518186'
				);
	
				echo json_encode($demoResult);
			}
		} //return lose val
		elseif($totalProfitInPer < 0){
			$passLoseVal = round($totalProfitInPer, 2);
			if($_POST["action"] == 'fetch'){
				$demoResult[] = array(
					'language' => 'Budget',
					'total'  => $getProBudget,
					'color'  => '#789929'
				);
		
				$demoResult[] = array(
					'language' => 'Lose',
					'total'  => abs($passLoseVal),
					'color'  => '#518186'
				);
	
				echo json_encode($demoResult);
			}
		} //retun Zero Val
		else{
			if($_POST["action"] == 'fetch'){
				$demoResult[] = array(
					'language' => 'Stage',
					'total'  => '100',
					'color'  => '#789929'
				);
				echo json_encode($demoResult);
			}
		}
	}

	/** Project Task profit and lose calculation based on project id */
	public function profit_lose_data(){
		$output_data = array();
		$return_data = array();
		$cnt = $this->reports_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_17_1_1";
		$child = $cnt_child[$cnt_key];
		// $chids = $child["child"];
		// $cnt_17_1_2 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		
		$getActualTotalVal = $proId = $getActualTotalValRound = $getProData = $getProBudget = $totalCountAmountProfit = $totalProfitInPer = $totalProfitRound = $passLoseVal = $currentMonth = $getTotalBilledHours = NULL;
		$task_assign_status = $this->config->item("task_assign_status");
		$completedTask = $task_assign_status[0]['key'];
		$get_timeline_data = array();
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST['pro_id']) && !empty($_POST['pro_id']) ) {
					$proId = $_POST['pro_id']; 
					$currentMonth = date('Y-m');

					// $getActualTotalVal = projectActualCosting($proId, $currentMonth);  //old actual cost formula
					$getActualTotalVal = get_new_actual_cost($proId);  //new actual cost formula
					if (is_nan($getActualTotalVal)) {
						$getActualTotalVal = 0;
					}

					$getActualTotalValRound = round($getActualTotalVal, 2); //get total current month consting
					$getProData = get_project_data($proId);
					$getProBudget = round($getProData->project_budget, 2); //get total budget

					$totalCountAmountProfit = (floatval($getProBudget) - floatval($getActualTotalValRound)); //get total value of profit.
					$totalProfitInPer = ((floatval($totalCountAmountProfit) * intval(100)) / floatval($getProBudget) ); //total percantage value of profit.
					$totalProfitRound = (round($totalProfitInPer, 2))." %"; //total profit or lose val.

					$billable_hours = $estimated_hours = $total_billable_hours = $total_estimated_hours = $total_actual_hours = NULL;

					$total_billable_hours = $total_estimated_hours = $total_actual_hours = $getTotalBilledHours = $getTotalEstimatedHours = $getTotalActualHours = array();

					$completedAllTask = intval(0);
					$overTimeDiu = intval(0);
					$onTimeCom = intval(0);

					$get_timeline_data = get_timeline_data($proId ,NULL); //hours calculation to  get all task data
				
					foreach ($get_timeline_data as $key => $value) {
						$assign_members_count = $value['assign_members_count'];
						$task_id = $value['id'];
						$due_date = $value['due_date'];
						$task_status = $value['task_status'];

						$billable_hours = substr($value['billable_hours'], 0, -3);
						$total_billable_hours[] = $billable_hours; 

						$estimated_hours = substr($value['estimated_hours'], 0, -3);
						$total_estimated_hours[] = $estimated_hours;

						if($assign_members_count > 1){
							$get_total_actual_hours = substr($value['total_actual_hours'], 0, -3);
							$total_actual_hours[] = $get_total_actual_hours;
						}elseif($assign_members_count <= 1){
							$get_data = $this->reports_m->get_task_details($task_id, $single_row=TRUE);
							if($get_data){
								$get_total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
								$total_actual_hours[] = $get_total_actual_hours;
							}
						}

						if($completedTask == $value['task_status']){  //get all completed task value
							$completedAllTask++;

							$comBillingHours =  strtotime($billable_hours);
							$comActualHours = strtotime($get_total_actual_hours);

							//$dueDateField = date('j M, Y', strtotime($due_date));
							$comDueDate = strtotime($due_date);
							$comCurrentDate = strtotime(date('Y-m-d'));

							if($comActualHours > $comBillingHours){
								$overTimeDiu++ ;
							}elseif ($comDueDate < $comCurrentDate && $task_status != $completedTask) {
								$overTimeDiu++ ;
							}else {
								$onTimeCom++ ;
							}
						}
					}

					$return_data['getTotalActualHours'] = sum_of_multiple_time($total_actual_hours)." hours";  //pass total actual hours
					$return_data['getTotalBilledHours'] = sum_of_multiple_time($total_billable_hours)." hours";  //pass total billed hours
					$return_data['getTotalEstimatedHours'] = sum_of_multiple_time($total_estimated_hours)." hours"; //pass total estimated hours

					$return_data['getAllCompletedTask'] = $completedAllTask;
					$return_data['getOnTimeComTask'] = $onTimeCom;
					$return_data['getDueTimeComTask'] = $overTimeDiu;

					//return profit val
					if($totalProfitInPer > 0){ 
						$return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
						$return_data['projectBudget'] = "$ ".floatval($getProBudget);
						$return_data['passProfitVal'] = "( ".round($totalProfitInPer, 2)." % Profit )";
						$return_data['profitAmount'] =  "$ ".$totalCountAmountProfit." Profit";
						//return lose val
					}elseif($totalProfitInPer < 0){
						$passLoseVal = round($totalProfitInPer, 2);
						$return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
						$return_data['projectBudget'] = "$ ".floatval($getProBudget);
						$return_data['passProfitVal'] = "( ".abs($passLoseVal)." % Lose )";
						$return_data['profitAmount'] =  "$ ". abs($totalCountAmountProfit)." Lose";
						//retun Zero Val
					}else{
						$return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
						$return_data['projectBudget'] = "$ ".floatval($getProBudget);
						$return_data['passProfitVal'] = "( ".abs(0)." % Stage )";
						$return_data['profitAmount'] =  "$ ". abs(0)." Stage";
					}

					$is_success = TRUE;

				}else{
					$message = "Passed parameter not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//pie chart display value.
	public function get_hours_est_graf(){
		$proId = $_POST['pro_id']; 
		$currentMonth = date('Y-m');

		$getAllData = $getProjectMembers = $getJsonData = $totalEstHoursArray = array();
		$totalConvertedHours = 0 ;
		$getProjectMembers = getProjectMembers($proId);
		

		foreach ($getProjectMembers as $value) {
			$uacc_id = $first_name = $getEstUserHours = $getTotalNoOfTime = $totalEstHours = $totalUserEstimatedHours = $totalHours = 0;
			$getUserTotalEstimation = $totalEstHoursArray = array();
			$uacc_id = $value['uacc_id'];
			$first_name = $value['first_name'];
			
			$getEstUserHours = totalEstUserHours($proId, $uacc_id );
			
			if(!empty($getEstUserHours)){
				foreach($getEstUserHours as $value){
					$getTotalNoOfTime = $value['total_estimated_hours'];
					$getUserTotalEstimation[] = secondsIntoHours($getTotalNoOfTime);
				}
				
				foreach ($getUserTotalEstimation as $time) {
					$components = explode('.', $time);
					$hours = (int)$components[0]; // Extracting hours
					$minutes = (isset($components[1]) ? $components[1] : 0); // Extracting minutes (if available)
					$totalHours += $hours + ($minutes / 100); // Dividing minutes by 100 to represent in decimal
				}
				
				// Formatting the total hours to display trailing zeros
				$totalEstHours = number_format($totalHours, 2);

				// $totalEstHours = sum_of_multiple_time($getUserTotalEstimation);
				if(!empty($totalEstHours)){
					$getAllData[] = ["first_name"=>$first_name,"totalEstHours"=>$totalEstHours];
				}
			}
		}

		foreach ($getAllData as $key=>$value) {
			$estimated_hours = 0;
			$estimated_hours = $value['totalEstHours'];
			//$totalEstHoursArray[] = $value['totalEstHours'];
			$totalConvertedHours = str_replace(':','.', $estimated_hours);
		
			$getJsonData[] = array(
				'language' => $value['first_name'],
				'total'  => $totalConvertedHours,
				'color'  => '#' . rand(100000, 999999) . ''
			);
		}
		
		// $totalUserEstimatedHours = sum_of_multiple_time($totalEstHoursArray);
		// $getJsonData[] = array('totalUserEstimatedHours' => $totalUserEstimatedHours);

		if($_POST["action"] == 'get_est_data'){
			echo json_encode($getJsonData);
		}
		
	}

}

?>