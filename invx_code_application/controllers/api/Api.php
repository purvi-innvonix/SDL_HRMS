<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{
    public function __construct(){
        parent::__construct();
        $this->load->model('In_out_time_m');
    }

    public function index()
    {
        echo "Welcome to the API";
    }

    public function inout(){
        $token = $this->input->get_request_header('Token');
        $isValidToken = '';
        // Query the database to check if the token exists and matches the user's token
        $isValidToken = $this->validateToken($token);

        if (isset($isValidToken) && !empty($isValidToken)) {
            $json_data = $this->input->raw_input_stream;
            $get_timesheet_data = json_decode($json_data, true);

            foreach($get_timesheet_data as $data ){
                $id = $data['id'];
                $cardNo = $data['CardNO'];
                $dateTimeString = $data['In_Out_Time'];
                $dateTime = new DateTime($dateTimeString);
                $inOutTime = $dateTime->format("H:i:s");
                $attnDt = $data['Attn_Dt'];
                $mode = $data['Mode'];
                $dateTime = new DateTime($attnDt);
                $api_given_date = $dateTime->format("Y-m-d");
                $currentDate = new DateTime(); // Get current date and time

                if($dateTime > $currentDate){
                    $message = "Future date not allow to insert data";
                    return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(400)
                    ->set_output(json_encode(array(
                        'error' => $message,
                        'is_success' => FALSE,
                    )));
                }
            }

            /** Transaction start */
            $this->db->trans_begin();
            foreach($get_timesheet_data as $data ){
                $id = $data['id'];
                $cardNo = $data['CardNO'];
                $dateTimeString = $data['In_Out_Time'];
                $dateTime = new DateTime($dateTimeString);
                $inOutTime = $dateTime->format("H:i:s");
                $attnDt = $data['Attn_Dt'];
                $mode = $data['Mode'];
                $dateTime = new DateTime($attnDt);
                $api_given_date = $dateTime->format("Y-m-d");
                $currentDate = new DateTime(); // Get current date and time
                $this->db->select('uacc_id');
                $this->db->from(' user_accounts');
                $this->db->where('uacc_active', TRUE);
                $this->db->where('hrm_card_id',$cardNo);
                $sql_query = $this->db->get();
                if ($sql_query->num_rows() > 0) {
                    $user_id = $sql_query->result();

                    /** Check the user entry is already exist then skip it */
                    if($mode == 'IN'){
                        $this->db->select('id');
                        $this->db->from('in_out_time');
                        $this->db->where('uacc_id', $user_id[0]->uacc_id);
                        $this->db->where('hrm_card_id', $cardNo);
                        $this->db->where('date', $api_given_date);
                        $this->db->where('in_time', $inOutTime);
                        $getInTimeExistResult = $this->db->get();
                        $getInTimeExistData = $getInTimeExistResult->result_array();
                        if (isset($getInTimeExistData) && !empty($getInTimeExistData)) {
                           continue;
                        }
                    }elseif ($mode == 'OUT') {
                        $this->db->select('id');
                        $this->db->from('in_out_time');
                        $this->db->where('uacc_id', $user_id[0]->uacc_id);
                        $this->db->where('hrm_card_id', $cardNo);
                        $this->db->where('date', $api_given_date);
                        $this->db->where('out_time', $inOutTime);
                        $getInTimeExistResult = $this->db->get();
                        $getInTimeExistData = $getInTimeExistResult->result_array();
                        if (isset($getInTimeExistData) && !empty($getInTimeExistData)) {
                           continue;
                        }
                    }
                    /** End */

                    $this->db->select('*');
                    $this->db->from('in_out_time');
                    $this->db->where('uacc_id', $user_id[0]->uacc_id);
                    $this->db->where('hrm_card_id', $cardNo);
                    $this->db->order_by('id', 'desc');
                    $this->db->where('date', $api_given_date);
                    $result=$this->db->get();
                    $get_inout_data = $result->result_array();

                    if (isset($get_inout_data) && !empty($get_inout_data)) {
                        try {
                            if($get_inout_data[0]['out_time'] == NULL){
                                if($mode == 'OUT'){
                                    $in_time_past_value = $get_inout_data[0]['in_time'];
                                    $dateTimeIn = DateTime::createFromFormat("H:i:s", $in_time_past_value);
                                    $dateTimeOut = DateTime::createFromFormat("H:i:s", $inOutTime);

                                    $interval = $dateTimeIn->diff($dateTimeOut);
                                    $totalTime = $interval->format("%H:%I:%S");

                                    $in_out_update_array = array(
                                        'uacc_id' => $user_id[0]->uacc_id,
                                        'hrm_card_id' => $cardNo,
                                        'date' => $attnDt,
                                        'out_time' => $inOutTime,
                                        'total_time' => $totalTime,
                                        'status'=> 1,
                                        'created_date'=>date('Y-m-d H:i:s'),
                                        'updated_date'=>date('Y-m-d H:i:s')
                                    );
                                    $this->db->where('id',$get_inout_data[0]['id']);
                                    $this->db->update('in_out_time',$in_out_update_array);
                                    if ($this->db->trans_status() === FALSE) {
                                        $this->db->trans_rollback();
                                        $message = "Error into updating out data";
                                        return $this->output
                                        ->set_content_type('application/json')
                                        ->set_status_header(400)
                                        ->set_output(json_encode(array(
                                            'error' => $message,
                                            'is_success'=> FALSE,
                                        )));
                                    }
                                } else {
                                    $in_out_insert_array = array(
                                        'uacc_id' => $user_id[0]->uacc_id,
                                        'hrm_card_id' => $cardNo,
                                        'date' => $attnDt,
                                        'in_time' => $inOutTime,
                                        'status'=> 0,
                                        'created_date'=>date('Y-m-d H:i:s'),
                                        'updated_date'=>date('Y-m-d H:i:s')
                                    );
                                    $this->db->insert('in_out_time',$in_out_insert_array);
                                    if ($this->db->trans_status() === FALSE) {
                                        $this->db->trans_rollback();
                                        $message = "Error into inserting in out data";
                                        return $this->output
                                        ->set_content_type('application/json')
                                        ->set_status_header(400)
                                        ->set_output(json_encode(array(
                                            'error' => $message,
                                            'is_success'=> FALSE,
                                        )));
                                    }
                                }
                            }else{
                                if($mode == 'OUT'){
                                    $in_out_update_array = array(
                                        'uacc_id' => $user_id[0]->uacc_id,
                                        'hrm_card_id' => $cardNo,
                                        'date' => $attnDt,
                                        'out_time' => $inOutTime,
                                        'status'=> 0,
                                        'created_date'=>date('Y-m-d H:i:s'),
                                        'updated_date'=>date('Y-m-d H:i:s')
                                    );
                                    $this->db->insert('in_out_time',$in_out_update_array);
                                    if ($this->db->trans_status() === FALSE) {
                                        $this->db->trans_rollback();
                                        $message = "Error into inserting in out data";
                                        return $this->output
                                        ->set_content_type('application/json')
                                        ->set_status_header(400)
                                        ->set_output(json_encode(array(
                                            'error' => $message,
                                            'is_success'=> FALSE,
                                        )));
                                    }
                                }else {
                                    $in_out_insert_array = array(
                                        'uacc_id' => $user_id[0]->uacc_id,
                                        'hrm_card_id' => $cardNo,
                                        'date' => $attnDt,
                                        'in_time' => $inOutTime,
                                        'status'=> 0,
                                        'created_date'=>date('Y-m-d H:i:s'),
                                        'updated_date'=>date('Y-m-d H:i:s')
                                    );
                                    $this->db->insert('in_out_time',$in_out_insert_array);
                                    if ($this->db->trans_status() === FALSE) {
                                        $this->db->trans_rollback();
                                        $message = "Error into inserting in out data";
                                        return $this->output
                                        ->set_content_type('application/json')
                                        ->set_status_header(400)
                                        ->set_output(json_encode(array(
                                            'error' => $message,
                                            'is_success'=> FALSE,
                                        )));
                                    }
                                }
                            }
                        }catch (Exception $e) {
                            $this->db->trans_rollback();
                            $message = "Error into inserting data";
                            return $this->output
                            ->set_content_type('application/json')
                            ->set_status_header(400)
                            ->set_output(json_encode(array(
                                'error' => $message,
                                'is_success'=> FALSE,
                            )));
                        }
                    } else {
                        try {
                            if($mode == 'IN'){
                                $in_out_insert_array = array(
                                    'uacc_id' => $user_id[0]->uacc_id,
                                    'hrm_card_id' => $cardNo,
                                    'date' => $attnDt,
                                    'in_time' => $inOutTime,
                                    'status'=> 0,
                                    'created_date'=>date('Y-m-d H:i:s'),
                                    'updated_date'=>date('Y-m-d H:i:s')
                                );
                                $this->db->insert('in_out_time',$in_out_insert_array);
                                if ($this->db->trans_status() === FALSE) {
                                    $this->db->trans_rollback();
                                    $message = "Error into inserting in out data";
                                    return $this->output
                                    ->set_content_type('application/json')
                                    ->set_status_header(400)
                                    ->set_output(json_encode(array(
                                        'error' => $message,
                                        'is_success'=> FALSE,
                                    )));
                                }
                            }elseif($mode == 'OUT'){
                                $in_out_update_array = array(
                                    'uacc_id' => $user_id[0]->uacc_id,
                                    'hrm_card_id' => $cardNo,
                                    'date' => $attnDt,
                                    'out_time' => $inOutTime,
                                    'status'=> 0,
                                    'created_date'=>date('Y-m-d H:i:s'),
                                    'updated_date'=>date('Y-m-d H:i:s')
                                );
                                $this->db->insert('in_out_time',$in_out_update_array);
                                if ($this->db->trans_status() === FALSE) {
                                    $this->db->trans_rollback();
                                    $message = "Error into inserting in out data";
                                    return $this->output
                                    ->set_content_type('application/json')
                                    ->set_status_header(400)
                                    ->set_output(json_encode(array(
                                        'error' => $message,
                                        'is_success'=> FALSE,
                                    )));
                                }
                            }else{
                                $this->db->trans_rollback();
                                $message = "Inserting Data Formate is not valid";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(400)
                                ->set_output(json_encode(array(
                                    'error' => $message,
                                    'is_success'=> FALSE,
                                )));
                            }
                        }catch (Exception $e) {
                            $this->db->trans_rollback();
                            $message = "Error into inserting data";
                            return $this->output
                            ->set_content_type('application/json')
                            ->set_status_header(400)
                            ->set_output(json_encode(array(
                                'error' => $message,
                                'is_success'=> FALSE,
                            )));
                        }
                    }
                }
            }
            $this->db->trans_commit();
            $message =  "User In Out Time Data successfully inserted";
            return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode(array(
                'message' => $message,
                'is_success' => TRUE,
            )));            
        } else {
            return $this->output
            ->set_content_type('application/json')
            ->set_status_header(401)
            ->set_output(json_encode(array(
                'error' => 'Invalid token',
                'is_success' => FALSE
            )));
        }
    }

    public function validateToken($token = null){
		$return_data = array();
		$this->db->select('token_id');
		$this->db->from('punch_machine_tokens');
		$this->db->where('token_id',$token);
		$sql_query = $this->db->get();
		
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();			
		}
		return $return_data;
	}

}
