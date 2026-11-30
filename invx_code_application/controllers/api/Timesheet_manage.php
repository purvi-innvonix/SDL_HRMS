<?php
// Created By: Shrungi Sangani
// Date: 06/04/2022

defined('BASEPATH') OR exit('No direct script access allowed');

class Timesheet_manage extends CI_controller {
	public function __construct() {
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        $method = $_SERVER['REQUEST_METHOD'];
        if($method == "OPTIONS") {
            die();
        }
		parent::__construct();
	}

    public function index(){
        # code...
    }

    /**
     * Get Current running timer
    */
    //Get currently started timesheet data
	public function get_running_request(){
        $this->load->helper('project_helper');
        $token = NULL;
    
        log_message('info', 'get_running_request API called.');
    
        $token = $this->input->get_request_header('Authorization', TRUE);
        log_message('debug', 'Authorization Header: ' . $token);
    
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
    
        $tokenData = $this->decode_tokan($token);
        log_message('debug', 'Decoded Token Data: ' . json_encode($tokenData));
    
        $userId = $tokenData->user_id;
    
        if (isset($userId) && !empty($userId)) {
    
            $get_current_request = $this->is_start_timer($row_return = TRUE, $userId);
            log_message('debug', 'Current Timer Request Data: ' . json_encode($get_current_request));
    
            if (isset($get_current_request) && !empty($get_current_request)) {
                $message = "Timer already started";
                $logged_date = $get_current_request->logged_date;
                $start_task_hours = $get_current_request->start_task_hours;
                $end_task_hours = $get_current_request->end_task_hours;
                $pro_id = $get_current_request->pro_id;
                $task_id = $get_current_request->task_id;
                $description = $get_current_request->description;
    
    
                if (empty($end_task_hours)) {
                    $end_task_hours = date("H:i:s");
                }
    
                $logged_hours = generate_logged_hours($logged_date, $start_task_hours, $end_task_hours);
    
                if ($logged_hours) {
                    $is_success = TRUE;
                    $ex_log_hours = explode(":", $logged_hours);
                    $response['t_h'] = trim($ex_log_hours[0]);
                    $response['t_m'] = trim($ex_log_hours[1]);
                    $response['t_s'] = trim($ex_log_hours[2]);
                    $response['logged_hours'] = trim($logged_hours);
                    $response['pro_id'] = trim($pro_id);
                    $response['task_id'] = trim($task_id);
                    $response['description'] = trim($description);
                    $response['start_task_hours'] = trim($start_task_hours);
    
    
                    return $this->output->set_content_type('application/json')->set_status_header(200)->set_output(json_encode(array(
                        'text' => $message,
                        'is_success' => TRUE,
                        'response' => $response,
                    )));
                } else {
                    $message = "Current start timer getting data error";
    
                    return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                        'text' => $message,
                        'is_success' => FALSE,
                        'response' => $response,
                    )));
                }
            } else {
                $message = "Now not started timer";
                return $this->output->set_content_type('application/json')->set_status_header(200)->set_output(json_encode(array(
                    'text' => $message,
                    'is_success' => FALSE,
                    'response' => $response,
                )));
            }
        } else {
            log_message('error', 'Invalid token received.' , $token);
    
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(array(
                    'text' => 'Invalid token',
                )));
        }
    }
    
    
    /*
    * Start Timer Fun: Post start timer expected pera userid proid taskid 
    * Start timer both sides website and extension
    */
	public function start_timer() {
		$this->load->helper('project_helper');
		$this->load->helper('jwt_helper');
		// $token = !empty($_POST['token']) ? $_POST['token'] : NULL; //get user token
		// $tokenData = $this->decode_tokan($token);
		// $userId = $tokenData->user_id;
        $token = $this->input->get_request_header('Authorization', TRUE);  
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        $tokenData = $this->decode_tokan($token);
        $userId = $tokenData->user_id;

		if(isset($userId) && !empty($userId)){
			$proId = $taskId = $description = NULL;
            $approval_status = 1;
            $sprint_id = NULL;
            $proId = $this->input->post("projectid");
            $taskId = $this->input->post("taskid");
            $description = $this->input->post("description"); 
            // $sprint_id = $this->input->post("sprint_name");
            $get_sprint_id  = get_sprint_id($taskId);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}

            $out_office = isset($_POST['out_office']) ? $_POST['out_office'] : 0;
            if($out_office){
                $out_office = 1;
				$approval_status = 3;
			}
            $task_assign_status = $this->config->item("task_assign_status");
			$inProgressStatus = $task_assign_status[1]['key'];
            if($this->is_stop_timer($userId)){
                if(isTaskNotCompleted($taskId)){
                    if($this->checkProjectStartEndDate($proId)){
                        try {
                            $this->db->trans_begin();
                            $timer_data = array(
                                'pro_id' => $proId,
                                'task_id' => $taskId,
                                'uacc_id' => $userId,
                                'description' => $description,
                                'logged_date' => date('Y-m-d'),
                                'start_task_hours' => date("H:i:s"),
                                'sprint_id' => $sprint_id,
                                'out_office' => $out_office,
				                'approved_out_office' => $approval_status,
                                'status' => TRUE,
                                'created_by' => $userId,
                                'updated_by' => $userId,
                                'created_date' => date("Y-m-d H:i:s"),
                                'updated_date' => date("Y-m-d H:i:s"),
                                'is_delete' => FALSE,
                            );
                            if($this->db->insert("task_timesheets", $timer_data)){
                                //Update user task status
                                $assigneeResponse = updateTaskAssigneeStatus($taskId, $userId, $inProgressStatus);
                                $taskMasterResponse = updateTaskMasterStatus($taskId, $inProgressStatus);
                            }
                            if ($this->db->trans_status() === FALSE) {
                                $this->db->trans_rollback();
                                $message = "Error into inserting data";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(400)
                                ->set_output(json_encode(array(
                                    'text' => $message,
                                    'is_success'=> FALSE,
                                )));
                            } else {
                                $this->db->trans_commit();
                                $message =  "Timer is started";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(200)
                                ->set_output(json_encode(array(
                                    'text' => $message,
                                    'is_success' => TRUE,
                                )));
                            }
                        }catch (Exception $e) {
                            $this->db->trans_rollback();
                        }
                    }else{
                        $message = "Logged date is not between project start and end dates";
                        return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                            'text' => $message,
                            'is_sucess' => FALSE,
                        )));
                    }
                }else{
                    $message = "Completed task not allow to add in timesheet";
					return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
						'text' => $message,
						'is_sucess' => FALSE,
					)));
                }
            }else{
                $message =  "Timer is already started";
                return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
					'text' => $message,
					'is_sucess' => FALSE,
				)));
            }
		}else{
			return $this->output
            ->set_content_type('application/json')
            ->set_status_header(401)
            ->set_output(json_encode(array(
                'text' => 'Invalid token',
            )));
		}
	}
    //End Start Timmer

    /*
    * Stop Timer Fun: Post stop timer expected pera userid proid taskid 
    * Stop timer both sides website and extension
    */
    public function stop_timer(){
        $userId = $proId = $taskId = $description = NULL;
        $approval_status = 1;
        $sprint_id = NULL;
        $this->load->helper('project_helper');
		$this->load->helper('jwt_helper');
        $token = $this->input->get_request_header('Authorization', TRUE);  
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        $tokenData = $this->decode_tokan($token);
        $userId = $tokenData->user_id;
        $out_office = isset($_POST['out_office']) ? $_POST['out_office'] : 0;
        if($out_office){
            $out_office = 1;
            $approval_status = 3;
        }
        
        if(isset($userId) && !empty($userId)){
            // $sprint_id = $this->input->post("sprint_name");
            $proId = $this->input->post("projectid");
            $taskId = $this->input->post("taskid");
            $get_sprint_id  = get_sprint_id($taskId);
			if($get_sprint_id){
				$sprint_id = $get_sprint_id->sprint_id;
			}
            $description = $this->input->post("description");
            
			$get_start_timer_data = $this->is_start_timer($row_return = TRUE, $userId);
			$current_start_time_id = $get_start_timer_data->id; //Get current started timmer id
			if(isset($get_start_timer_data) && !empty($get_start_timer_data)){
                if($this->checkProjectStartEndDate($proId)){
                    try{
                        $this->db->trans_begin();
                        $timer_data = array(
                            'pro_id' => $proId,
                            'task_id' => $taskId,
                            'sprint_id' => $sprint_id,	
                            'description' => $description,
                            'out_office' => $out_office,
                            'approved_out_office' => $approval_status,
                            'end_task_hours' => date("H:i:s"),
                            'updated_by' => $userId,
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
                            $decimal_logged_hours = timeToDecimalHours($logged_hours);
                            $get_cost = get_cost($userId);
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
                                'updated_by' => $userId,
                                'updated_date' => date("Y-m-d H:i:s"),
                            );
                            $this->db->where('id', $current_start_time_id);
                            $this->db->update('task_timesheets', $logged_data);
                        }

                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            $this->db->trans_rollback();
                                $message = "Error into inserting data";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(400)
                                ->set_output(json_encode(array(
                                    'text' => $message,
                                    'is_success'=> FALSE,
                                )));
                        } else {
                            $this->db->trans_commit();
                            $message = "Timer is stopped";
                            return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(200)
                                ->set_output(json_encode(array(
                                    'text' => $message,
                                    'is_success' => TRUE,
                            )));
                        }
                    } catch (Exception $e) {
                        $this->db->trans_rollback();
                    }
                }else{
                    $message = "Logged date is not between project start and end dates";
                    return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                        'text' => $message,
                        'is_sucess' => FALSE,
                    )));
                }
			}else{
				$message = "No any timer is started";
				return $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(array(
                    'text' => $message,
                    'is_success'=> FALSE,
                )));
			}
        }else{
            return $this->output
            ->set_content_type('application/json')
            ->set_status_header(401)
            ->set_output(json_encode(array(
                'text' => 'Invalid token',
            )));
        }
    }
    //End Stop Timer

    //check currently all timer is stopped or not of specific user
	public function is_stop_timer($userId){
		$return_data = TRUE;
		if(isset($userId)){
			$this->db->select("t1.id");
			$this->db->from('task_timesheets t1');
			$this->db->where('t1.uacc_id', $userId);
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

    //check currently any timer is started or not
	//parameter row_return pass when return get row data
	public function is_start_timer($row_return = NULL, $uacc_id = NULL){
		$return_data = FALSE;
		if(isset($uacc_id) && !empty($uacc_id)){
			$this->db->select("t1.id, t1.pro_id, t1.task_id, t1.logged_date, t1.start_task_hours, t1.end_task_hours, t1.description");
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

	public function decode_tokan($token = NULL){
        $this->load->helper('jwt_helper');
        if(isset($token) && !empty($token)){
            $jwtData = new JWT();
            $jwtSecrentKey = "eyJSb2xlIjoiQWRtaW4iLCJJc3N1ZXIiOiJJc3N1ZXIiLCJVc2VybmFtZSI6IkphdmFJblVzZSIsImV4cCI6MTczMjE3NjM3MSwiaWF0IjoxNzMyMTc2MzcxfQ";

            $decodedTokan = $jwtData->decode($token, $jwtSecrentKey, 'HS256');

            return $decodedTokan;
        }
    }

    //callback to check logged date is between project strat or end date
	public function checkProjectStartEndDate($proId) {
		$pro_id = $timeLoggedDate = NULL;
		$pro_id = trim($proId);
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
			return FALSE; 
		}
	}
    // Display timesheet log hours and punch hours in extension 
    public function getPunchHours(){
        $this->load->helper('project_helper');
        $this->load->helper('jwt_helper');
        $token = $this->input->get_request_header('Authorization', TRUE);  
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        $tokenData = $this->decode_tokan($token);
        $userId = $tokenData->user_id;
        $current_date = date('Y-m-d');
        $get_punch_hours = "00:00:00";

        if(isset($userId) && !empty($userId)){
            $select = ("(SELECT CASE WHEN COUNT(*) = 1 AND MAX(out_time) IS NULL THEN MIN(in_time) ELSE SEC_TO_TIME(SUM(TIME_TO_SEC(total_time))) END FROM in_out_time WHERE uacc_id = '".$userId."' AND date = '".$current_date."' AND status = TRUE) AS office_hours");
            $this->db->select($select);
            $sql_query = $this->db->get();
            if ($sql_query->num_rows() > 0) {
                $get_data = $sql_query->row();
                $get_punch_hours = $get_data->office_hours;
            }
            if(isset($get_punch_hours) && !empty($get_punch_hours)){
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode(array(
                        'text' => 'Success',
                        "punch_hours"=>$get_punch_hours,
                    )));
                }else{
                    return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode(array(
                        'text' => 'No data found',
                        "punch_hours"=>$get_punch_hours,
                    )));
                }
        }else{
            return $this->output
            ->set_content_type('application/json')
            ->set_status_header(401)
            ->set_output(json_encode(array(
                'text' => 'Invalid token',
            )));
        }   
    }
    public function getLoggedHours(){
        $this->load->helper('project_helper');
        $this->load->helper('jwt_helper');
        $token = $this->input->get_request_header('Authorization', TRUE);  
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        $tokenData = $this->decode_tokan($token);
        $userId = $tokenData->user_id;
        $current_date = date('Y-m-d');
        $get_logged_hours = "00:00:00";
        if(isset($userId) && !empty($userId)){
            $select = ("(SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `uacc_id` = '".$userId."' AND `logged_date` = '".$current_date."' AND `start_task_hours` IS NOT NULL AND `end_task_hours` IS NOT NULL AND `logged_hours` IS NOT NULL AND `status` = TRUE AND `is_delete` = FALSE AND `approved_out_office` != 3 AND `approved_out_office` != 2 ) AS total_logged_hours_day");
            $this->db->select($select);
            $sql_query = $this->db->get();
            if ($sql_query->num_rows() > 0) {
                $get_data = $sql_query->row();
                $get_logged_hours = $get_data->total_logged_hours_day;
            }
            if(isset($get_logged_hours) && !empty($get_logged_hours)){
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode(array(
                        'text' => 'Success',
                        "logged_hours"=>$get_logged_hours,
                    )));
            }else{
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(200)
                    ->set_output(json_encode(array(
                        'text' => 'No data found',
                        "logged_hours"=>$get_logged_hours,
                    )));
            }
        }else{
            return $this->output
            ->set_content_type('application/json')
            ->set_status_header(401)
            ->set_output(json_encode(array(
                'text' => 'Invalid token',
            )));
        }   
    }

}
?>