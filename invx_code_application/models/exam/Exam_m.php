<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		//$this->cnt_settings = get_site_menu();
		//$this->cnt_key = "cnt_1_1";
		//$this->cnt = $this->cnt_settings["cnt_1"]["child"][$this->cnt_key];
		//$this->child = $this->cnt["childs"];

	}
	public function get_current_ans($current_usr1, $current_question1, $invite_Id) {
		$return_data = FALSE;

		$this->db->from('exam_result');
		$this->db->where("cand_id", $current_usr1);
		$this->db->where("question_id", $current_question1);
		$this->db->where("invite_id", $invite_Id);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}

		return $return_data;
	}
	public function get_right_ans($current_question1) {
		$correct_ans = FALSE;
		$this->db->from('answers_mstr');
		//$this->db->where("cand_id", $current_usr1);
		$this->db->where("question_id", $current_question1);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$correct_ans = $sql_query->result_array();
		}
		return $correct_ans;
	}

	public function get_attempted_que($cand_id, $cat, $invite_id) {
		$return_data = FALSE;
		$this->db->from('exam_result');
		$this->db->where("cand_id", $cand_id);
		$this->db->where("cat_id", $cat);
		$this->db->where("invite_id", $invite_id);
		$this->db->where("cand_ans_id !=", '');
		$sql_query = $this->db->get();

		$rows = $sql_query->num_rows();
		return $rows;
	}

	public function get_attempted_que_list($cand_id, $cat, $invite_id) {
		$return_data = array();
		$sql_select = array("question_id");
		$this->db->select($sql_select);
		$this->db->from('exam_result');
		$this->db->where("cand_id", $cand_id);
		$this->db->where("invite_id", $invite_id);
		$this->db->where("cand_ans_id !=", '');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
		//return $this->db->last_query();
	}

	public function get_attempted_que1($cand_id, $invite_id) {
		$return_data = FALSE;
		//echo "OKK".$current_question1;
		//$current_usr1 = "260";
		//$current_question1 = "304";
		$this->db->from('exam_result');
		$this->db->where("cand_id", $cand_id);
		$this->db->where("invite_id", $invite_id);
		$this->db->where("cand_ans_id !=", '');
		$sql_query = $this->db->get();

		$rows = $sql_query->num_rows();
		//return $this->db->last_query();
		// die;

		return $rows;
	}

	public function saveResult($data) {

		$Invite_Id = $_SESSION['cand_detail']['invite_id'];
		$cand_id = $_SESSION['cand_detail']['cand_id'];
		$cat = $_SESSION['cand_detail']['ques_category_id'];
		//$aptitude_status = $this->session->userdata('aptitude_status');

		$resultData = array(
			'total' => $data['total_questions'],
			'wrong_ans' => $data['wrong_total'],
			'true_ans' => $data['marks'],
			'cand_id' => $cand_id,
			'invite_id' => $Invite_Id,
			'created_date' => date("Y-m-d H:i:s"),
			'category_id' => $data['category_id'],

		);
		//echo "<pre>"; print_r($data);exit;
		$this->db->insert('result_master', $resultData);
		$sessiondata = $this->session->userdata('quiz_data');
		//print_r($sessiondata['category']);exit;
		$up_user_data = array(
			'is_attempt' => true,
		);
		$this->db->where('cand_id', $cand_id);
		$this->db->where('ques_category_id', $cat);
		if ($this->db->update('invite_master', $up_user_data)) {
			return true;
		} else {
			return false;
		}

	}

	public function get_exam_result($candid, $category, $apt_id = NULL, $Invite_Id) {
		$correct_ans = FALSE;

		$this->db->from('exam_result');
		$this->db->where("cand_id", $candid);
		if ($apt_id != NULL) {
			$ids = array($category, $apt_id);
			$this->db->where_in('cat_id', $ids);
		} else {
			$this->db->where("cat_id", $category);
		}
		$this->db->where("invite_id", $Invite_Id);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$correct_ans = $sql_query->result_array();
		}
		return $correct_ans;
		//$str = $this->db->last_query();
		//return $str;
	}
	public function quiz_status_change($candid, $status) {
		$resultData = array(
			'start_or_end' => $status,
		);
		$this->db->where('cand_id', $candid);
		$this->db->update('candidate', $resultData);

		$resultData1 = array(
			'cfbk_is_written' => 4,
		);
		$this->db->where('cfbk_candidate_id', $candid);
		$this->db->update('candidate_feedback', $resultData1);

		return true;
	}
	public function get_exam_status($candid) {
		//$candid = FALSE;
		$result = FALSE;
		$this->db->select('start_or_end');
		$this->db->from('candidate');
		$this->db->where("cand_id", $candid);
		$sql_query = $this->db->get();
		$result = $sql_query->result_array();

		//$result1 = $this->db->last_query();
		return $result;
	}
	public function get_cat_name_byid($catid = NULL) {
		//$candid = FALSE;
		$result = FALSE;
		$this->db->select('category_name');
		$this->db->from('question_category_mstr');
		$this->db->where("cat_id", $catid);
		$sql_query = $this->db->get();
		$result = $sql_query->result_array();
		return $result;
	}
	public function get_aptitude_status($candid) {
		//$candid = FALSE;
		$result = FALSE;
		$this->db->select('aptitude');
		$this->db->from('candidate');
		$this->db->where("cand_id", $candid);
		$sql_query = $this->db->get();
		$result = $sql_query->result_array();

		//$result1 = $this->db->last_query();
		return $result;
	}

	public function get_candidate_data($cand_id = NULL){
		if (isset($cand_id) && !is_null($cand_id)) {
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.cand_id', $cand_id);
			$this->db->from('candidate t1');
			$sql_query = $this->db->get();
			$return = $sql_query->row();
			//echo "<pre>";print_r($return);exit;
			return $return;
		}	
	}

	public function get_candidate_educationData($cand_id = NULL){
		if (isset($cand_id) && !is_null($cand_id)) {
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.cand_id', $cand_id);
			$this->db->from('education_qualification_mstr t1');
			$sql_query = $this->db->get();
			$result = $sql_query->result_array();
			//echo "<pre>";print_r($result);exit;
			return $result;
		}
	}

	public function get_candidate_experienceData($cand_id = NULL){
		if (isset($cand_id) && !is_null($cand_id)) {
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.cand_id', $cand_id);
			$this->db->from('work_expierance_mstr t1');
			$sql_query = $this->db->get();
			$result = $sql_query->result_array();
			return $result;
		}
	}

	public function get_already_deliver_questions($cand_id = NULL){
		if (isset($cand_id) && !is_null($cand_id)) {
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.cand_id', $cand_id);
			$this->db->from('exam_result t1');
			$sql_query = $this->db->get();
			$result = $sql_query->result_array();
			//echo "<pre>";print_r($result);exit;
			return $result;
		}
	}

	public function get_already_deliver_aptitudequestions($cand_id = NULL, $apt_id = NULL){
		if (isset($cand_id) && !is_null($cand_id) && isset($apt_id) && !is_null($apt_id) ) {
			$return_data = array();
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->where('t1.cand_id', $cand_id);
			$this->db->where('t1.cat_id', $apt_id);
			$this->db->from('exam_result t1');
			$sql_query = $this->db->get();
			$result = $sql_query->result_array();
			//echo "<pre>";print_r($result);exit;
			return $result;
		}
	}

	public function get_already_deliver_questions_category($ques_category_id = NULL){
		if (isset($ques_category_id) && !is_null($ques_category_id)) {
			$this->db->select('category_name');
			$this->db->where('cat_id', $ques_category_id);
			$q = $this->db->get('question_category_mstr');
			$ques_category_name = $q->result_array();
			return $ques_category_name;
		}
	}

	public function get_already_deliver_aptitudeCount($cand_id = NULL, $aptitude_id = NULL){

		$this->db->from('exam_result');
		$this->db->where("cand_id", $cand_id);
		$this->db->where("cat_id", $aptitude_id);
		//$this->db->where("invite_id", $invite_Id);
		$sql_query = $this->db->get();
		return $sql_query->num_rows();
	}

	/*Start code for update json data of candidate result in canidate field*/
	public function update_candidate_json_data($cand_id = NULL, $store_json_data = NULL){
		$can_data = array(
				'json_candidate_result' => $store_json_data
	        );

		$this->db->where('cand_id', $cand_id);
		$this->db->update('candidate',$can_data);
		return true;
	}
	/*End code*/

	public function check_written_status($cand_id){
		$this->db->select('cfbk_is_written');
		$this->db->from('candidate_feedback');
		$this->db->where("cfbk_id", $cand_id);
		$sql_query = $this->db->get();
		return $sql_query->row();
	}

	public function candidate_add_web_applicant($cand_id, $cand_email){
		$this->db->select('canda_id');
		$this->db->where('canda_email', $cand_email);
		$this->db->from('candidate_apply');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$result = $sql_query->row();
			return $result;
		}else{
			return false;
		}
	}

	public function insert_candidate_to_web_applicant($cand_id=NULL){
		if($cand_id){
			try {
				$this->db->trans_begin();
				$return_value = FALSE;
				$get_candidate_data = get_candidate_data($cand_id);
				$candidate_data = $get_candidate_data[0];
				$get_interview_date = $candidate_data['cand_interview_date'];
				$date = new DateTime($get_interview_date);
				$cand_interview_date = $date->format('Y-m-d');
				$cand_interview_time = $date->format('H:i:s');

				$user_data = array(
					'canda_first_name' => $candidate_data['cand_first_name'],
					'canda_last_name' => $candidate_data['cand_last_name'],
					'canda_email' => $candidate_data['cand_email'],
					'canda_contact_number' => $candidate_data['cand_contact_no_1'],
					'canda_gender' => $candidate_data['cand_gender'],
					'canda_apply_for' => $candidate_data['cand_applied_for'],
					'canda_interview_date' => $cand_interview_date,
					'canda_interview_time' => $cand_interview_time,
					//'canda_current_location' => $data['cand_address'],
					'canda_relevant_exp_year' => $candidate_data['cand_exp_year'],
					'canda_relevant_exp_month' => $candidate_data['cand_exp_month'],
					'canda_current_ctc' => $candidate_data['cand_ctc'] ? $candidate_data['cand_ctc'] : NULL,
					'canda_expected_ctc' => $candidate_data['cand_expectation'],
					'canda_resume' => $candidate_data['cand_resume'],
					'canda_aws_folder' => $candidate_data['cand_aws_folder'],
					'canda_notice_period' => $candidate_data['cand_notice_period'],
					'canda_status' => 11,//Exam Appeared status
					'canda_added' => true,
					'canda_is_website' => 0,
					'canda_created_date' => date("Y-m-d H:i:s"),
					'canda_updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->insert('candidate_apply', $user_data);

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
	}

	public function update_candidate_to_web_applicant($cand_id = NULL,$canda_id = NULL){
		if($cand_id){
			try {
				$this->db->trans_begin();
				$return_value = FALSE;
				$get_candidate_data = get_candidate_data($cand_id);
				$candidate_data = $get_candidate_data[0];
				$get_interview_date = $candidate_data['cand_interview_date'];
				$date = new DateTime($get_interview_date);
				$cand_interview_date = $date->format('Y-m-d');
				$cand_interview_time = $date->format('H:i:s');

				$user_data = array(
					'canda_first_name' => $candidate_data['cand_first_name'],
					'canda_last_name' => $candidate_data['cand_last_name'],
					'canda_email' => $candidate_data['cand_email'],
					'canda_contact_number' => $candidate_data['cand_contact_no_1'],
					'canda_gender' => $candidate_data['cand_gender'],
					'canda_apply_for' => $candidate_data['cand_applied_for'],
					'canda_interview_date' => $cand_interview_date,
					'canda_interview_time' => $cand_interview_time,
					//'canda_current_location' => $data['cand_address'],
					'canda_relevant_exp_year' => $candidate_data['cand_exp_year'],
					'canda_relevant_exp_month' => $candidate_data['cand_exp_month'],
					'canda_current_ctc' => $candidate_data['cand_ctc'] ? $candidate_data['cand_ctc'] : NULL,
					'canda_expected_ctc' => $candidate_data['cand_expectation'],
					'canda_resume' => $candidate_data['cand_resume'],
					'canda_aws_folder' => $candidate_data['cand_aws_folder'],
					'canda_notice_period' => $candidate_data['cand_notice_period'],
					'canda_status' => 11,//Exam Appeared status
					'canda_added' => true,
					'canda_is_website' => 0,
					'canda_created_date' => date("Y-m-d H:i:s"),
					'canda_updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('canda_id',$canda_id);
				$this->db->update('candidate_apply', $user_data);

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
	}

	public function check_written_round_candidate($canda_id){

	 	if (isset($canda_id) && !empty($canda_id)) {		
			$return_data = array();
			$round_status = array(2,3,5);
			$sql_select = array("t1.cfbk_id");
			$this->db->select($sql_select);
			$this->db->from('candidate_feedback t1');
			$this->db->where_in('t1.cfbk_is_written', $round_status);
			$this->db->where('t1.cfbk_id', $canda_id);
			$sql_query = $this->db->get();
			$return_data = $sql_query->row();
			return $return_data;
		}
  }	

}
?>