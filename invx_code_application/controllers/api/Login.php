<?php
// Created By: Shrungi Sangani
// Date: 06/04/2022

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_controller {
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

    /*
    * Check User Login with email and return user id in get response
    */
    public function login_api() {
        $this->load->library('encryption');
        $this->load->helper('jwt_helper');
    
        $userEmail = $userPass = $dbPass = $uaccId = NULL;
        $return_data = array();
        $userEmail = $this->input->post('useremail');
        $userPass = $this->input->post('password');
    
        // Log received user email
        log_message('info', 'Attempting login for user: ' . $userEmail);
    
        $this->db->select('t1.*');
        $this->db->from('user_accounts t1');
        $this->db->where('t1.uacc_email', $userEmail);
        $this->db->where('t1.uacc_active', TRUE);
        $sql_query = $this->db->get();
    
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
            log_message('info', 'User found in database: ' . $userEmail);
        } else {
            // Log user not found
            log_message('error', 'Login attempt failed: User not found or inactive: ' . $userEmail);
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(array(
                    'text' => 'Unauthorized',
                    "token" => '',
                    'message' => 'Your submitted login details are incorrect.'
                )));
        }
    
        $dbPass = $return_data[0]['uacc_password'];
        $uaccId = $return_data[0]['uacc_id'];
    
        // Attempt to decrypt password
        try {
            $descPass = $this->encryption->decrypt($dbPass);
        } catch (Exception $e) {
            log_message('error', 'Password decryption failed for user: ' . $userEmail . '. Error: ' . $e->getMessage());
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(500)
                ->set_output(json_encode(array(
                    'text' => 'Internal Server Error',
                    "token" => '',
                    'message' => 'An error occurred during login. Please try again later.'
                )));
        }
    
        if ($userPass === $descPass) {
            $jwtData = new JWT();
            $jwtSecrentKey = "eyJSb2xlIjoiQWRtaW4iLCJJc3N1ZXIiOiJJc3N1ZXIiLCJVc2VybmFtZSI6IkphdmFJblVzZSIsImV4cCI6MTczMjE3NjM3MSwiaWF0IjoxNzMyMTc2MzcxfQ";
    
            $data = array(
                'user_id' => $uaccId,
                'email' => $userEmail,
            );
    
            $token = $jwtData->encode($data, $jwtSecrentKey, 'HS256');
    
            // Log successful login
            log_message('info', 'User logged in successfully: ' . $userEmail);
    
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(200)
                ->set_output(json_encode(array(
                    'text' => 'Success',
                    "token" => $token,
                    'message' => 'Logged in successfully.'
                )));
        } else {
            // Log incorrect password attempt
            log_message('error', 'Login failed: Incorrect password for user: ' . $userEmail);
    
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(array(
                    'text' => 'Unauthorized',
                    "token" => '',
                    'message' => 'Your submitted login details are incorrect.'
                )));
        }
    }
    

    /*
    * Get Project of @token this user.
    */
    public function getUserProject() {
        $token = NULL;
    
        // Retrieve the token from headers
        $token = $this->input->get_request_header('Authorization', TRUE);
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        log_message('info', 'Authorization token retrieved: ' . ($token ? 'Token Present' : 'Token Missing'));
    
        try {
            $tokenData = $this->decode_tokan($token);
            $userId = $tokenData->user_id;
            log_message('info', 'Token decoded successfully. User ID: ');
    
            if (isset($userId) && !empty($userId)) {
                $getProjectData = array();
                $this->load->helper('project_helper');
                $getProjectData = get_projects_details($userId);
    
                if (isset($getProjectData) && !empty($getProjectData)) {
                    return $this->output
                        ->set_content_type('application/json')
                        ->set_status_header(200)
                        ->set_output(json_encode(array(
                            'text' => 'Success',
                            "projectlist" => $getProjectData,
                        )));
                } else {
                    return $this->output
                        ->set_content_type('application/json')
                        ->set_status_header(200)
                        ->set_output(json_encode(array(
                            'text' => 'Project not found for this user',
                            "projectlist" => $getProjectData,
                        )));
                }
            } else {
                log_message('error', 'Invalid token: User ID not found');
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(401)
                    ->set_output(json_encode(array(
                        'text' => 'Invalid token',
                    )));
            }
        } catch (Exception $e) {
            log_message('error', 'Token decoding failed. Error: ' . $e->getMessage());
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(array(
                    'text' => 'Invalid token',
                    'error' => $e->getMessage(),
                )));
        }
    }
    

    /*
    *Get Project task of particular user and project based.  
    */
    // public function getProjectTask($token, $sprint_id){
    //     $tokanUserData = $this->decode_tokan($token);
    //     $userId = $tokanUserData->user_id;

    //     if(isset($userId) && !empty($userId)){
    //         $getTaskList = array();
    //         $this->load->helper('project_helper');
    //         $getTaskList = get_tasks_details_timesheet($sprint_id, $userId);
    //         if(isset($getTaskList) && !empty($getTaskList)){
    //            return $this->output
    //             ->set_content_type('application/json')
    //             ->set_status_header(200)
    //             ->set_output(json_encode(array(
    //                 'text' => 'Success',
    //                 "taskList"=>$getTaskList,
    //             )));
    //         }else{
    //             return $this->output
    //             ->set_content_type('application/json')
    //             ->set_status_header(200)
    //             ->set_output(json_encode(array(
    //                 'text' => 'Task not found for this user',
    //                 "taskList"=>$getTaskList,
    //             )));
    //         }
    //     }else{
    //         return $this->output
    //         ->set_content_type('application/json')
    //         ->set_status_header(401)
    //         ->set_output(json_encode(array(
    //             'text' => 'Invalid token',
    //         )));
    //     }
    // }
    public function getProjectTask($projectId){
        $token = NULL;
        // $tokanUserData = $this->decode_tokan($token);
        $token = $this->input->get_request_header('Authorization', TRUE);
        $token = str_replace('Bearer ', '', $token);
        $token = str_replace('"', '', $token);
        $tokenData = $this->decode_tokan($token);
        $userId = $tokenData->user_id;

        if(isset($userId) && !empty($userId)){
            $getTaskList = array();
            $this->load->helper('project_helper');
            $getTaskList = get_tasks_details($projectId, $userId);
            if(isset($getTaskList) && !empty($getTaskList)){
               return $this->output
                ->set_content_type('application/json')
                ->set_status_header(200)
                ->set_output(json_encode(array(
                    'text' => 'Success',
                    "taskList"=>$getTaskList,
                )));
            }else{
                return $this->output
                ->set_content_type('application/json')
                ->set_status_header(200)
                ->set_output(json_encode(array(
                    'text' => 'Task not found for this user',
                    "taskList"=>$getTaskList,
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


    /**
     * Get sprint details of particular user and project based.
     */
    // public function getProjectSprint($token, $projectId){
    //     $tokanUserData = $this->decode_tokan($token);
    //     $userId = $tokanUserData->user_id;

    //     if(isset($projectId) && !empty($projectId)){
    //         $getSprintList = array();
    //         $this->load->helper('project_helper');
    //         $getSprintList = get_sprint_details($projectId, $userId, false);
    //         if(isset($getSprintList) && !empty($getSprintList)){
    //            return $this->output
    //             ->set_content_type('application/json')
    //             ->set_status_header(200)
    //             ->set_output(json_encode(array(
    //                 'text' => 'Success',
    //                 "sprintList"=>$getSprintList,
    //             )));
    //         }else{
    //             return $this->output
    //             ->set_content_type('application/json')
    //             ->set_status_header(200)
    //             ->set_output(json_encode(array(
    //                 'text' => 'Sprint not found for this user',
    //                 "sprintList"=>$getSprintList,
    //             )));
    //         }
    //     }else{
    //         return $this->output
    //         ->set_content_type('application/json')
    //         ->set_status_header(401)
    //         ->set_output(json_encode(array(
    //             'text' => 'Invalid token',
    //         )));
    //     }
    // }
    

    public function decode_tokan($token = NULL){
        $this->load->helper('jwt_helper');
        if(isset($token) && !empty($token)){
            $jwtData = new JWT();
            $jwtSecrentKey = "eyJSb2xlIjoiQWRtaW4iLCJJc3N1ZXIiOiJJc3N1ZXIiLCJVc2VybmFtZSI6IkphdmFJblVzZSIsImV4cCI6MTczMjE3NjM3MSwiaWF0IjoxNzMyMTc2MzcxfQ";

            $decodedTokan = $jwtData->decode($token, $jwtSecrentKey, 'HS256');

            return $decodedTokan;
        }
    }

}

?>