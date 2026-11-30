<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Report_progress extends My_CI_controller {

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
        
        $this->load->model("report_progress_m");
        $this->load->driver('cache');
		$this->load->helper('project');
		$this->load->helper('file');
        
		if (!($this->auth->is_privileged($this->report_progress_m->cnt["privilege_key"], $this->report_progress_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**by default load index page */
    public function index() {
		$output_data = array();
		$cnt = $this->report_progress_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_30_1";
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
		$data['main_content'] = "report_progress/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->report_progress_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**filter data table */
	   /**
	*Get dynamic data for listing page Report Listing
	*/
	public function filter_data() {
		$cnt = $this->report_progress_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_30_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();

		$list = $this->report_progress_m->get_datatables();//get data from datatable in modal
		$displayKey = NULL;
		$displayKey = $_POST['displayKey'];
		$data = array();
		$no = $_POST['start'];
		$currentMonth = date('Y-m');

		$start_range = trim($_POST['start_range']);
		$end_range = trim($_POST['end_range']);

		$user_project_id = !empty($_POST['pro_id']) ? $_POST['pro_id'] : NULL;
		$user_uacc_id = !empty($_POST['uacc_id']) ? $_POST['uacc_id'] : NULL;
		
		$sr_no = 1;
		foreach ($list as $value) {
			if($displayKey == 2){ //project data display condition based
				$no++;
				$row = array();
				$uacc_id = $title = $duration = $totalConvertedHours = $amountVal = $totalHours = $weekStartDate = $weekEndingDate =  $proId = $totalLoggedHours = $getActualTotalVal = 0;
				//$uacc_id = $value->uacc_id;
				$title = $value->title;
				$proId = $value->pro_id;
				$totalHours = $value->duration;
				$passUserTotal = intval(1);
				$getCountProject = intval(0);
				$colorCode = 0;
				$colorCode = '#' . rand(100000, 999999) . '';
				
				//$title = $value->first_name ." ". $value->last_name;

				if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
					$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
					$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
					$weekStartDate = $startDateConvert; //get filter start date
					$weekEndingDate = $endDateConvert; //get filter end date
				}else {
					$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
					$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
				}

				$getCountProject = get_user_project_list(NULL, $proId, $weekStartDate, $weekEndingDate);

				// $amountVal = projectActualCosting($proId, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id=NULL ); //old get actual costing value
				$actual_cost_array = array();
				if (!empty($user_uacc_id) && is_array($user_uacc_id)) {
					$projectbasedcost = 0;
					foreach ($user_uacc_id as $keyuserid => $valueuserid) {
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
				$duration = str_replace('.',':', $totalLoggedHours); //replace string . to : in hours formate

				if ($getCountProject > 0) {
					$row[] = "<span id='".$proId."'> <td><a  data-id='".$proId."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$getCountProject."</td> </span>";
				}else{
					$row[] = "<td> </td>";
				}
				$row[] = $title;
				$row[] = $duration;
				$row[] = round($amountVal, 2)." USD";
				
				$data[] = $row;

				$sr_no++;	

			}else { //user data display by default
				$no++;
				$row = array();
				$uacc_id = $title = $duration = $totalConvertedHours = $amountVal = $totalHours = $weekStartDate = $weekEndingDate = $totalLoggedHours = $getActualTotalVal = 0;
				$uacc_id = $value->uacc_id;
				if (!empty($user_project_id) && is_array($user_project_id)) {
					$proId = $user_project_id;
				}else{
					$proId = $value->pro_id;
				}
				// $proId = $value->pro_id;
				$totalHours = $value->duration;
				$passUserTotal = intval(1);
				$getCountProject = intval(0);
				$colorCode = 0;
				$colorCode = '#' . rand(100000, 999999) . '';
				//$title = $value->first_name ." ". $value->last_name;

				if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
					$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
					$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
					$weekStartDate = $startDateConvert; //get filter start date
					$weekEndingDate = $endDateConvert; //get filter end date
				}else {
					$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
					$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
				}

				$getCountProject = get_user_project_list($uacc_id, NULL, $weekStartDate, $weekEndingDate);

				// $amountVal = projectActualCosting($proId, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id , $passUserTotal); //get old actual costing value
				$actual_cost_array = array();
				if (!empty($proId) && is_array($proId)) {
					$projectbasedcost = 0;
					foreach ($proId as $keyprojectid => $valueprojectid) {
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
				$duration = str_replace('.',':', $totalLoggedHours); //replace string . to : in hours formate

				if ($getCountProject > 0) {
					$row[] = "<span id='".$uacc_id."'> <td><a  data-id='".$uacc_id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$getCountProject."</td> </span>";
				}else{
					$row[] = "<td> </td>";
				}
				$row[] = ucfirst($value->first_name);
				$row[] = $duration;
				$row[] = round($amountVal, 2)." USD";
				
				$data[] = $row;

				$sr_no++;	
			}
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->report_progress_m->count_all($allowEdit),
			"recordsFiltered" => $this->report_progress_m->count_filtered($allowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	/*** get all timeline related data  */
	public function get_timeline_chart_data(){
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
		$uacc_id = $_POST["uacc_id"];
		$project_id = $_POST["project_id"];
		$start_range = $_POST["start_range"];
		$end_range = $_POST["end_range"];
		$displayKey = $_POST["displayKey"];
		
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
				$getTimeLineData = $this->report_progress_m->get_timesheet_data($weekStartDate, $weekEndingDate, $uacc_id, $project_id, $displayKey); //get total logged hours 
				$startPosition = new DateTime( $weekStartDate );
				$endPosition = new DateTime( $weekEndingDate );
				$endPosition = $endPosition->modify( '+1 day' ); 
				$interval = new DateInterval('P1D');
				$daterange = new DatePeriod($startPosition, $interval ,$endPosition); //convert date range
				
				foreach($daterange as $date){
					$list_of_month_date[] = array('language' => $date->format("Y-m-d"),'total'=>'0.0','color' => '#'); //get all start to end date in array
				}

				$finalArray = array();
				$finalArray = $list_of_month_date; 

				foreach ($getTimeLineData as $key => $value) {
					$totalLoggedHours = $totalConvertedHours = $dateValue = intval(0);
					$totalLoggedHours = secondsIntoHours($value['totalUserLoggedHours']);
					$totalConvertedHours = str_replace(':','.', $totalLoggedHours);
					$dateValue = date('Y-m-d', strtotime($value['logged_date']));
					$colorCode = '#52BB09';
					foreach ($list_of_month_date as $key2 => $values) {
						$listDtVal = intval(0);
						$listDtVal = $values['language'];
						if($listDtVal == $dateValue){
							$finalArray[$key2] = ['language' => $values['language'], 'total' => $totalConvertedHours, 'color' => $colorCode]; //apend language key with val
						}
					}
				}

				if($_POST["action"] == 'fetch_timeline'){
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


	/**get user data or project data pie chart */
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

	//get skill and rating on click caret sign show
	public function getUserProject(){
		$cnt = $this->report_progress_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_30_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = $uacc_id = $pro_id = NULL;
		$dataStore = array();
		$currentMonth = date('Y-m');
		$start_range = $_POST["start_range"];
		$end_range = $_POST["end_range"];
		$weekStartDate = $weekEndingDate = NULL;
		$amountVal = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$uacc_id = trim($this->input->post("uacc_id"));
				$pro_id = trim($this->input->post("pro_id"));

				if($this->report_progress_m->is_exits()){ //return true false.
					$response = $this->report_progress_m->index(); //get all data to response.
					if (isset($start_range) && !empty($start_range) || isset($end_range) && !empty($end_range)) {
						$startDateConvert = date('Y-m-d', strtotime($start_range)); //start date formate converted 
						$endDateConvert = date('Y-m-d', strtotime($end_range)); //end date formate converted 
						$weekStartDate = $startDateConvert; //get filter start date
						$weekEndingDate = $endDateConvert; //get filter end date
					}else {
						$weekStartDate = (date('D') != 'Mon') ? date('Y-m-d', strtotime('last Monday')) : date('Y-m-d'); //get week startig date
						$weekEndingDate = (date('D') != 'Sun') ? date('Y-m-d', strtotime('next Sunday')) : date('Y-m-d'); //get week ending date
					}

					if(!empty($pro_id)){ //project id to display user
						foreach ($response as $key => $value) {
							$project_id = $value['project_id'];
							$user_name = $value['user_name'];
							$uacc_id = $value['uacc_id'];
							$totalDuration = $value['duration'];
							$totalConvertedHours = secondsIntoHours($value['duration']); //total project hours
							$totalLoggedHoursDur = str_replace('.',':', $totalConvertedHours);
	
							// $amountVal = projectActualCosting($project_id, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , NULL, $uacc_id); //get old actual costing amount
							$amountVal = get_new_actual_cost($project_id, $costArray=NULL, $weekStartDate, $weekEndingDate , NULL, $uacc_id); //get new actual costing amount
							if (is_nan($amountVal)) {
								$amountVal = 0;
							}
							$finalAmountVal = round($amountVal, 2); //total usd value
	
							$dataStore[] = ['project_name' => $user_name, 'totalLoggedHoursDur' => $totalLoggedHoursDur, 'totalAmount' => $finalAmountVal." USD"]; //apend language key
						}
						$is_success = TRUE;
					}else { //user id to display project
						foreach ($response as $key => $value) {
							$project_id = $value['project_id'];
							$project_name = $value['project_name'];
							$uacc_id = $value['uacc_id'];
							$totalDuration = $value['duration'];
							$totalConvertedHours = secondsIntoHours($value['duration']); //total project hours
							$totalLoggedHoursDur = str_replace('.',':', $totalConvertedHours); //replce string . to : 
							// $amountVal = projectActualCosting($project_id, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , NULL, $uacc_id); //get old actual cost amount
							$amountVal = get_new_actual_cost($project_id, $costArray=NULL, $weekStartDate, $weekEndingDate , NULL, $uacc_id); //get new actual cost amont
							if (is_nan($amountVal)) {
								$amountVal = 0;
							}
							$finalAmountVal = round($amountVal, 2); //total usd value
	
							$dataStore[] = ['project_name' => $project_name, 'totalLoggedHoursDur' => $totalLoggedHoursDur, 'totalAmount' => $finalAmountVal." USD"]; //apend language key
						}
						$is_success = TRUE;
					}
                }else{
                    $message = "Requested data has been not found";
                }
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $dataStore));
			return;
		}else{
			$this->auth->set_error_message("Invalid Method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	} //end

	public function report_export_link(){
		$output_data = array();
		$cnt = $this->report_progress_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_30_1";
		$child = $cnt_child[$cnt_key];
		$start_range = $end_range = $displayKey = $weekStartDate = $weekEndingDate = $startDateConvert = $endDateConvert = NULL;
		$userVal = $proVal = array();
		$uacc_id = $pro_id = 0;

		$uacc_id = $_GET['uacc_id'];
		$pro_id = $_GET['pro_id'];
		if(!empty($uacc_id)){
			$userVal = explode(",",$uacc_id);
		}
		if(!empty($pro_id)){
			$proVal = explode(",",$pro_id);
		}

		$start_range = $_GET['start_range'];
		$end_range = $_GET['end_range'];
		$displayKey = $_GET['displayKey'];
		$currentMonth = date('Y-m');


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

			$getAllRecord = $this->report_progress_m->get_csv_data($userVal, $proVal, $weekStartDate, $weekEndingDate, $displayKey); //get excel sheet data 

			if($getAllRecord){
				$file_name = 'timesheet_report.csv'; 
				header("Content-Description: File Transfer"); 
				header("Content-Disposition: attachment; filename=$file_name"); 
				header("Content-Type: application/csv;");
			
				// file creation 
				$file = fopen('php://output', 'w');

				$header = array("Title","Hours","Amount"); 
				fputcsv($file, $header);

				foreach ($getAllRecord as $key => $value){

					if($displayKey == 2){
						$passUserTotal = NULL; //project selected in dropdown
					}else{
						$passUserTotal = intval(1); //user selected in dropdown
					}
					
					$title = $value['title'];
					$uacc_id = $value['uacc_id'];
					$proId = $value['pro_id'];
					$totalHours = $value['duration'];

					// $amountVal = projectActualCosting($proId, $currentMonth, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id , $passUserTotal); //get old actual costing value
					$amountVal = get_new_actual_cost($proId, $costArray=NULL, $weekStartDate, $weekEndingDate , $task_id=NULL, $uacc_id , $passUserTotal); //get new actual costing value
				
					$totalLoggedHours = secondsIntoHours($totalHours); //convert timestamp to hours formate.
					$duration = str_replace('.',':', $totalLoggedHours); //replace string . to : in hours formate

					$allDataPass = array($title, $duration." h", round($amountVal, 2)." USD");
					fputcsv($file, $allDataPass); 
				}

				fclose($file); 
			}else{
				$this->auth->set_error_message("Data not found for requested month and year");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}	

		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}

?>