<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Candidate_m extends CI_Model {

	var $table = 'candidate_list';
	var $column_order = array('','cand_first_name', 'cand_email', 'car_name','','', 'cand_taken_by_first_name', '', 'cand_interview_date','cand_id');
	var $column_search = array('cand_first_name', 'cand_middle_name', 'cand_last_name', 'cand_email', 'cand_contact_no_1', 'cand_contact_no_2', 'car_name', 'cand_user_name', 'random_pwd', 'cand_taken_by_first_name', 'cand_taken_by_last_name', 'interview_time_experience', 'current_experience', "DATE_FORMAT(cand_created_date, '%d %b, %Y')", 'cand_interview_date',  'cand_created_date', "DATE_FORMAT(concat(cand_interview_date), '%d %b, %Y %h:%i %p')");
	var $order = array('cand_id' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_1_1";
		$this->cnt = $this->cnt_settings["cnt_1"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

	}

	public function get_interview_taken_user_list() {
		$return_data = array();
		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t3.dept_name");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$this->db->order_by('t1.first_name','t1.last_name');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_apply_for_list($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.car_id", "t1.car_name");
		$this->db->select($sql_select);
		$this->db->from('user_career t1');
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.car_is_open', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.car_id', $id);
		}
		//$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('candidate');
			$this->db->where("cand_id", $id);
			$this->db->where("cand_is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function post() {
		//$activate = ((isset($_POST["uacc_active"]) && intval($_POST["uacc_active"]) === intval(1)) ? TRUE : FALSE);
		// echo "<pre>"; print_r($_POST); exit;
		$this->db->trans_begin();
		$cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));

		//$cand_dob = DateTime::createFromFormat('d/m/Y', $this->input->post("cand_dob"));
		// $cfbk_is_practical_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cfbk_is_practical_time"));

		if ($this->input->post("cfbk_is_practical_time") != "") {
			$cfbk_is_practical_time1 = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cfbk_is_practical_time"));
			$cfbk_is_practical_time = $cfbk_is_practical_time1->format("Y-m-d H:i:s");
		} else {
			$cfbk_is_practical_time = NULL;
		}

		$return_value = FALSE;
		$user_data = array(
			"cand_first_name" => $this->input->post("cand_first_name"),
			'cand_last_name' => $this->input->post("cand_last_name"),
			'cand_applied_for' => $this->input->post("cand_applied_for"),
			'cand_level' => $this->input->post("cand_level"),
			'cand_exp_year' => $this->input->post("cand_exp_year"),
			'cand_exp_month' => $this->input->post("cand_exp_month"),
			'cand_ctc' => $this->input->post("cand_ctc"),
			'cand_email' => $this->input->post("cand_email"),
			'cand_contact_no_1' => $this->input->post("cand_contact_no_1"),
			'cand_contact_no_2' => $this->input->post("cand_contact_no_2") ? $this->input->post("cand_contact_no_2") : NULL,
			'cand_expectation' => $this->input->post("cand_expectation"),
			'cand_interview_date' => $cand_interview_date_time->format("Y-m-d H:i:s"),
			'cand_taken_by' => $this->input->post("cand_taken_by") ? $this->input->post("cand_taken_by") : $this->current_user["uacc_id"],
			"cand_comment" => $this->input->post("cand_comment"),
			"created_by" => $this->current_user["uacc_id"],
			"updated_by" => $this->current_user["uacc_id"],
			"cand_created_date" => date("Y-m-d H:i:s"),
			"cand_updated_date" => date("Y-m-d H:i:s"),
			"cand_is_delete" => FALSE,
			'cand_marital_status' => $this->input->post("cand_marital_status"),
			//'cand_dob' => $cand_dob->format("Y-m-d"),
			'cand_address' => $this->input->post("cand_address"),

		);

		$this->db->insert("candidate", $user_data);
		$insert_id = $this->db->insert_id();

		$user_data = array(
			"cfbk_candidate_id" => $insert_id,
			"cfbk_basic_skill" => $this->input->post("cfbk_basic_skill") ? $this->input->post("cfbk_basic_skill") : NULL,
			'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill") ? $this->input->post("cfbk_technical_skill") : NULL,
			'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness") ? $this->input->post("cfbk_knowledge_deepness") : NULL,
			'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill") ? $this->input->post("cfbk_representation_skill") : NULL,
			'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill") ? $this->input->post("cfbk_overall_skill") : NULL,
			'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp") ? $this->input->post("cfbk_relevent_work_exp") : NULL,
			'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill") ? $this->input->post("cfbk_communication_skill") : NULL,
			'cfbk_comment' => $this->input->post("cfbk_comment"),
			'cfbk_is_written' => $this->input->post("cfbk_is_written"),
			'cfbk_is_technical' => $this->input->post("cfbk_is_technical"),
			'cfbk_is_practical_time' => $cfbk_is_practical_time,
			'cfbk_is_practical' => $this->input->post("cfbk_is_practical"),
			'cfbk_is_hr' => $this->input->post("cfbk_is_hr"),
			"cfbk_created_date" => date("Y-m-d H:i:s"),
			"cfbk_updated_date" => date("Y-m-d H:i:s"),
			"cfbk_is_delete" => FALSE,
		);

		$this->db->insert("candidate_feedback", $user_data);
		$insert_id1 = $this->db->last_query();
		//echo "<pre>"; print_r($insert_id1); exit;
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function post_cand($web_applicant = array()) {
		$this->db->trans_begin();
		$cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));
		$return_value = FALSE;

		$random = mt_rand(100, 10000);
		
		$user_data = array(
			"cand_first_name" => trim($this->input->post("cand_first_name")),
			"cand_last_name" => trim($this->input->post("cand_last_name")),
			"random_pwd" => $this->input->post("random_pwd"),
			//"random_pwd" => $random."invx";
			'cand_applied_for' => $this->input->post("apply_for_list"),
			'cand_taken_by' => $this->current_user["uacc_id"],
			"created_by" => $this->current_user["uacc_id"],
			"updated_by" => $this->current_user["uacc_id"],
			"cand_created_date" => date("Y-m-d H:i:s"),
			"cand_updated_date" => date("Y-m-d H:i:s"),
			"cand_is_delete" => FALSE,
			"aptitude" => $this->input->post("aptitude_list") ? $this->input->post("aptitude_list") : NULL,
		);

		if (isset($web_applicant) && !empty($web_applicant)) {
			if(!empty($web_applicant->canda_interview_date) && !empty($web_applicant->canda_interview_time)){
				$web_applicant_interview_date_time = $web_applicant->canda_interview_date . ' ' . $web_applicant->canda_interview_time;
			}else{
				$web_applicant_interview_date_time = NULL;
			}
			$user_data['cand_first_name'] = trim($this->input->post("cand_first_name"));
			$user_data['cand_last_name'] = trim($this->input->post("cand_last_name"));
			$user_data['cand_exp_year'] = $web_applicant->canda_relevant_exp_year;
			$user_data['cand_exp_month'] = $web_applicant->canda_relevant_exp_month;
			$user_data['cand_email'] = $web_applicant->canda_email;
			$user_data['cand_contact_no_1'] = $web_applicant->canda_contact_number;
			$user_data['cand_interview_date'] = $web_applicant_interview_date_time;
			$user_data['cand_address'] = $web_applicant->canda_current_location;

			if($this->input->post("cand_resume")){
				$user_data['cand_aws_folder'] = $this->input->post("cand_aws_folder");
				$user_data['cand_resume'] = $this->input->post("cand_resume");
			}else{
				$web_applicant_created_date = new DateTime($web_applicant->canda_created_date);
				$datetime2 = new DateTime('2020-11-26 02:00:00');//date 26-11-2020
				if ($web_applicant_created_date < $datetime2) {
					$user_data['cand_aws_folder'] = NULL;
					$user_data['cand_resume'] = $web_applicant->canda_resume;
				}else{
					$user_data['cand_aws_folder'] =$web_applicant->canda_aws_folder;
					$user_data['cand_resume'] = $web_applicant->canda_resume;
				}
			}	
		}else{
			$user_data['cand_aws_folder'] = $this->input->post("cand_aws_folder");
			$user_data['cand_resume'] = $this->input->post("cand_resume");
		}

		// if(isset($web_applicant->canda_aws_folder) && !empty($web_applicant->canda_aws_folder)){
		// 	$user_data['cand_aws_folder'] = $web_applicant->canda_aws_folder;
		// }else{
		// 	$user_data['cand_aws_folder'] = $this->input->post("cand_aws_folder");
		// }
		// if(isset($web_applicant->canda_resume) && !empty($web_applicant->canda_resume)){
		// 	$user_data['cand_resume'] = $web_applicant->canda_resume;
		// }else{
		// 	$user_data['cand_resume'] = $this->input->post("cand_resume");
		// }

		$this->db->insert("candidate", $user_data);
		$insert_id = $this->db->insert_id();

		$user_data = array(
			"cfbk_candidate_id" => $insert_id,
			"cfbk_basic_skill" => NULL,
			'cfbk_technical_skill' => NULL,
			'cfbk_knowledge_deepness' => NULL,
			'cfbk_representation_skill' => NULL,
			'cfbk_overall_skill' => NULL,
			'cfbk_relevent_work_exp' => NULL,
			'cfbk_communication_skill' => NULL,
			'cfbk_comment' => NULL,
			'cfbk_is_written' => $this->input->post("category_list") ? 1 : '3',
			//'cfbk_is_technical' => $this->input->post("category_list") ? 1 : '3',
			//'cfbk_is_practical' => $this->input->post("category_list") ? 1 : '3',
			//'cfbk_is_hr' => $this->input->post("category_list") ? 1 : '3',
			'cfbk_is_written' => 1,
			'cfbk_is_technical' => 1,
			'cfbk_is_practical' => 1,
			'cfbk_is_hr' => 1,
			"cfbk_created_date" => date("Y-m-d H:i:s"),
			"cfbk_updated_date" => date("Y-m-d H:i:s"),
			"cfbk_is_delete" => FALSE,
		);
		$this->db->insert("candidate_feedback", $user_data);

		//changes for only Aptitude exam
		if(!empty($_POST['category_list'])){
			$ques_category_id = $this->input->post("category_list");
		}elseif(!empty($_POST['aptitude_list'])){
			$ques_category_id = $this->input->post("aptitude_list");
		}else{
			$ques_category_id = 0;
		}

		$user_data = array(
			"is_invited" => "1",
			//"ques_category_id" => $this->input->post("category_list") ? $this->input->post("category_list") : '0',
			"ques_category_id" => $ques_category_id,
			"cand_id" => $insert_id,
			'is_attempt' => "0",
		);
		$this->db->insert("invite_master", $user_data);

		$cand_user_name = "iuser" . $insert_id;
		$user_data = array(
			"cand_user_name" => $cand_user_name,
		);
		$this->db->where('random_pwd', $this->input->post("random_pwd"));
		$this->db->update('candidate', $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function put($id = NULL) {
		// echo "<pre>";
		// print_r($_POST);exit;
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));

			$cand_dob = DateTime::createFromFormat('d/m/Y', $this->input->post("cand_dob"));
			/*if ($this->input->post("cfbk_is_practical_time") != "") {
					$cfbk_is_practical_time1 = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cfbk_is_practical_time"));
					$cfbk_is_practical_time = $cfbk_is_practical_time1->format("Y-m-d H:i:s");
				} else {
					$cfbk_is_practical_time = NULL;
			*/

			$user_data = array(
				"cand_first_name" => $this->input->post("cand_first_name"),
				"cand_middle_name" => $this->input->post("cand_middle_name"),
				'cand_last_name' => $this->input->post("cand_last_name"),
				'cand_applied_for' => $this->input->post("cand_applied_for"),
				'cand_level' => $this->input->post("cand_level"),
				'cand_exp_year' => $this->input->post("cand_exp_year"),
				'cand_exp_month' => $this->input->post("cand_exp_month"),
				'cand_ctc' => $this->input->post("cand_ctc"),
				'cand_email' => $this->input->post("cand_email"),
				'cand_contact_no_1' => $this->input->post("cand_contact_no_1"),
				'cand_contact_no_2' => $this->input->post("cand_contact_no_2") ? $this->input->post("cand_contact_no_2") : NULL,
				'cand_expectation' => $this->input->post("cand_expectation"),
				'cand_interview_date' => $cand_interview_date_time->format("Y-m-d H:i:s"),
				//'cand_taken_by' => $this->input->post("cand_taken_by") ? $this->input->post("cand_taken_by") : $this->current_user["uacc_id"],
				"cand_comment" => $this->input->post("cand_comment"),
				"created_by" => $this->current_user["uacc_id"],
				"updated_by" => $this->current_user["uacc_id"],
				"cand_created_date" => date("Y-m-d H:i:s"),
				"cand_updated_date" => date("Y-m-d H:i:s"),
				"cand_is_delete" => FALSE,
				'cand_marital_status' => $this->input->post("cand_marital_status"),
				'cand_dob' => $cand_dob->format("Y-m-d"),
				'cand_address' => $this->input->post("cand_address"),
				'cand_per_address' => $this->input->post("cand_per_address"),
				'cand_gender' => $this->input->post("cand_gender"),

			);
			if ($this->input->post("cand_taken_by")) {
				$user_data['cand_taken_by'] = $this->input->post("cand_taken_by");
			}
			// echo "<pre>"; print_r($user_data); exit;
			$this->db->where('cand_id', $id);
			$this->db->update('candidate', $user_data);

			$user_data = array(
				"cfbk_basic_skill" => $this->input->post("cfbk_basic_skill") ? $this->input->post("cfbk_basic_skill") : NULL,
				'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill") ? $this->input->post("cfbk_technical_skill") : NULL,
				'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness") ? $this->input->post("cfbk_knowledge_deepness") : NULL,
				'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill") ? $this->input->post("cfbk_representation_skill") : NULL,
				'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill") ? $this->input->post("cfbk_overall_skill") : NULL,
				'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp") ? $this->input->post("cfbk_relevent_work_exp") : NULL,
				/*'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill") ? $this->input->post("cfbk_communication_skill") : NULL,*/
				'cfbk_is_technical' => $this->input->post("cfbk_is_technical") ? $this->input->post("cfbk_is_technical") : NULL,
				'cfbk_comment' => $this->input->post("cfbk_comment"),
				//'cfbk_is_hr' => ($this->input->post("cfbk_is_hr")) ? '3' : '2',
				"cfbk_updated_date" => date("Y-m-d H:i:s"),
				"cfbk_is_delete" => FALSE,
			);
			if ($this->input->post("cfbk_is_hr")) {
				$user_data['cfbk_is_hr'] = 3;
			} else {
				$user_data['cfbk_is_hr'] = 1;
			}

			$this->db->where('cfbk_candidate_id', $id);
			$this->db->update('candidate_feedback', $user_data);
			// echo "<pre>"; print_r($user_data); exit;
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}

	function put_feedback($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$temp_cfbk_is_technical = $this->input->post("cfbk_is_technical");
			$cfbk_is_technical = ((isset($temp_cfbk_is_technical) && boolval($temp_cfbk_is_technical)) ? TRUE : FALSE);

			$temp_cfbk_is_practical = $this->input->post("cfbk_is_practical");
			$cfbk_is_practical = ((isset($temp_cfbk_is_practical) && boolval($temp_cfbk_is_practical)) ? TRUE : FALSE);

			$user_data = array(
				"cfbk_basic_skill" => $this->input->post("cfbk_basic_skill"),
				'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill"),
				'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness"),
				'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill"),
				'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill"),
				'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp"),
				'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill"),
				'cfbk_comment' => $this->input->post("cfbk_comment"),
				'cfbk_is_technical' => $cfbk_is_technical,
				'cfbk_is_practical' => $cfbk_is_practical,
				"cfbk_updated_date" => date("Y-m-d H:i:s"),
				"cfbk_is_delete" => FALSE,
			);
			$this->db->where('cfbk_candidate_id', $id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}
	public function get_candidate_data($id = NULL, $where_in = array(), $apply_for = NULL, $round = NULL, $assigned_to = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL) {

		$return_data = array();
		$sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");
		//$sql_select = array("t1.*", "t2.*". "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.cand_is_delete', FALSE);
		//$this->db->where('t3.is_delete', FALSE);
		//$this->db->where('t4.uacc_active', TRUE);
		if (isset($id) && !empty($id)) {
			$this->db->where('t1.cand_id', $id);
		}
		if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}


		if (isset($apply_for) && !empty($apply_for)) {
			$this->db->where('t1.cand_applied_for', $apply_for);
		}
		if (isset($round) && !empty($round)) {

			if($round == "written"){
				$rate = array('2', '3', '4', '5');
				$this->db->where_in('t2.cfbk_is_written', $rate);
			}
			if($round == "technical"){
				$rate = "3";
				$this->db->where('t2.cfbk_is_written', $rate);
			}
			if($round == "practicle"){
				$rate = "3";
				$this->db->where('t2.cfbk_is_technical', $rate);
			}
			if($round == "hr"){
				$rate = "3";
				$this->db->where_in('t2.cfbk_is_practical', $rate);
			}
			
		}
		if (isset($assigned_to) && !empty($assigned_to)) {
			$this->db->where('t1.cand_taken_by', $assigned_to);
		}
		if (isset($req_view_from_date) && !empty($req_view_from_date)) {
			$this->db->where('t1.cand_interview_date >=', $req_view_from_date);
			//$this->db->where('t1.cand_interview_date <=', date('Y-m-d', strtotime($req_view_from_date)));
		}
		if (isset($req_view_to_date) && !empty($req_view_to_date)) {
			$this->db->where('t1.cand_interview_date <=', $req_view_to_date);
			//$this->db->where('t1.cand_interview_date <=', date('Y-m-d', strtotime($req_view_to_date)));
		}

		$this->db->from('candidate t1');
		$this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join"); 
		$this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join"); 
		$this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
		$this->db->order_by('t1.cand_created_date', 'desc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}

		return $return_data;
	}
	public function get_candidate_data_filtered($filter = null, $id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");

		$this->db->select($sql_select);
		$this->db->where('t1.cand_is_delete', FALSE);
		//$this->db->where('t1.quiz_test', 1);
		if (isset($id) && !is_null($id)) {
			$this->db->where($filter, $id);
		}
		//$this->db->where('t3.is_delete', FALSE);
		//$this->db->where('t4.uacc_active', TRUE);
		$this->db->from('candidate t1');
		$this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join");
		$this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join");
		$this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
		$this->db->order_by('t1.cand_created_date', 'desc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		// return $this->db->last_query();
		return $return_data;
	}
	public function get_candidate_data_filtered_written($filter = null, $id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");

		$this->db->select($sql_select);
		$this->db->where('t1.cand_is_delete', FALSE);
		//$this->db->where('t1.quiz_test', 1);
		if (isset($id) && !is_null($id)) {
			//$this->db->where($filter, $id);
			$this->db->where_in($filter, $id);
		}
		//$this->db->where('t3.is_delete', FALSE);
		//$this->db->where('t4.uacc_active', TRUE);
		$this->db->from('candidate t1');
		$this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join");
		$this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join");
		$this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
		$this->db->order_by('t1.cand_created_date', 'desc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		// return $this->db->last_query();
		return $return_data;
	}

	function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				"updated_by" => $this->current_user["uacc_id"],
				"cand_updated_date" => date("Y-m-d H:i:s"),
				"cand_is_delete" => TRUE,
			);
			$this->db->where('cand_id', $id);
			$this->db->update('candidate', $user_data);

			$user_data = array(
				"cfbk_updated_date" => date("Y-m-d H:i:s"),
				"cfbk_is_delete" => TRUE,
			);
			$this->db->where('cfbk_candidate_id', $id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting candidate");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing user");
			return FALSE;
		}
	}

	function getResultByCandid($cand_id = NULL) {

		$this->db->select('*');
		$this->db->from('result_master');
		$this->db->where('cand_id', $cand_id);
		$result = $this->db->get()->result_array();
		return $result;

	}

	function get_candidate_qualification($cand_id = NULL) {

		$this->db->select('*');
		$this->db->from('education_qualification_mstr');
		$this->db->where('cand_id', $cand_id);
		$result = $this->db->get()->result_array();
		return $result;

	}

	function get_candidate_work_experience($cand_id = NULL) {

		$this->db->select('*');
		$this->db->from('work_expierance_mstr');
		$this->db->where('cand_id', $cand_id);
		$result = $this->db->get()->result_array();
		return $result;

	}

	function showresult($cand_id = NULL) {

		$this->db->select('*');
		$this->db->from('result_master');
		$this->db->where('cand_id', $cand_id);
		$result = $this->db->get()->result_array();
		return $result;

	}
	function showresult_save($cand_id = NULL, $cand_taken_by = NULL, $cfbk_is_written = NULL) {

		$user_data = array(
			"cfbk_is_written" => $cfbk_is_written,
		);
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);

		if (!empty($cand_taken_by)) {
			$user_data = array(
				"cand_taken_by" => $cand_taken_by,
			);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('candidate', $user_data);
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}

	}

	function takenby_update($cand_id = NULL, $cand_taken_by = NULL) {

		$user_data = array(
			"cand_taken_by" => $cand_taken_by,
		);
		$this->db->where('cand_id', $cand_id);
		$this->db->update('candidate', $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}

	}

	function general_wiz_step_details($cand_id = NULL, $user_data  = NULL){
		//echo "<pre>";print_r($user_data);exit;
		$this->db->where('cand_id', $cand_id);
		$this->db->update('candidate', $user_data);
		//print_r($this->db->last_query());exit;

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function written_tech_step_details($cand_id = NULL, $cand_taken_by = NULL, $cfbk_is_written = NULL) {

		$user_data = array(
			"cfbk_is_written" => $cfbk_is_written,
		);
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);

		if ( $cfbk_is_written == 3) {
			$user_data = array(
				"cand_taken_by" => $cand_taken_by,
			);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('candidate', $user_data);
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}

	}

	function add_practical_time($cand_id = NULL, $date = null) {
		$user_data = array(
			"cfbk_is_practical_time" => $date,
		);
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function add_tech_time($cand_id = NULL, $date = null) {
		$user_data = array(
			"cfbk_is_technical_time" => $date,
		);
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	/*Check for candidate id is employee or Not*/
	public function can_is_employee($cand_id = NULL){
		$this->db->select('*');
		$this->db->from('user_accounts');
		$this->db->where('uacc_cand_id', $cand_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function practical_task_list(){
		$return_data = array();
		$sql_select = array("t1.*", "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->order_by("t1.desg_id", "desc");
		$this->db->from('practical_task t1');
		$this->db->join('user_desg t2', 't1.desg_id = t2.desg_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	/*Start code for Update practical details in step- 4 Practical*/
function update_practical_step_details($cand_id = NULL, $user_data =  NULL, $current_user = NULL) {
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);
		
		$practical_taken = array(
			"practical_taken_by" => $_POST['practical_taken_by'],
		);
		$this->db->where('cand_id', $cand_id);
		$this->db->update('candidate', $practical_taken);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
}
	//End code

/*Start code for Update HR details in step- 5 HR*/
function update_hr_step_details($cand_id = NULL, $user_data = NULL, $current_user = NULL) {

		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);
		//print_r($this->db->last_query());exit;

			$offer_data = array(
				'offer_letter_date' => NULL,
				'document_needed' => NULL,
				'document_submitted_date' => NULL,
				'type_of_document' => NULL
			);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('candidate', $offer_data);
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
}
	//End code

/*Start code for Update Technical details in step- 3 HR*/
function update_tech_step_details($cand_id = NULL, $user_data = NULL, $current_user = NULL) {
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);
		//print_r($this->db->last_query());exit;
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
}
	//End code

	public function edit_blank_technicalRound($cand_id = NULL){

		$return_value = FALSE;
		if (isset($cand_id) && !is_null($cand_id)) {
			$this->db->trans_begin();

			$user_data = array(
				"cfbk_basic_skill" => NULL,
				'cfbk_technical_skill' => NULL,
				'cfbk_knowledge_deepness' => NULL,
				'cfbk_representation_skill' => NULL,
				'cfbk_overall_skill' => NULL,
				'cfbk_comment' => NULL,
				'cfbk_is_technical' => 1,
			);
			$this->db->where('cfbk_candidate_id', $cand_id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}

	public function edit_blank_practicalRound($cand_id = NULL){

		$return_value = FALSE;
		if (isset($cand_id) && !is_null($cand_id)) {
			$this->db->trans_begin();

			$user_data = array(
				"cfbk_need_practical" => 0,
				'cfbk_is_practical_time' => NULL,
				'cfbk_is_practical_task' => NULL,
				'cfbk_practical_complete_status' => NULL,
				'cfbk_practical_coding_std' => NULL,
				'cfbk_practical_time_taken' => NULL,
				'cfbk_practical_comment' => NULL,
				'cfbk_is_practical' => 1,
			);
			$this->db->where('cfbk_candidate_id', $cand_id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}

	public function edit_blank_hrRound($cand_id = NULL){

		$return_value = FALSE;
		if (isset($cand_id) && !is_null($cand_id)) {
			$this->db->trans_begin();

			$user_data = array(
				"cfbk_attitude" => NULL,
				'cfbk_team_lead_ability' => NULL,
				'cfbk_communication_skill' => NULL,
				'cfbk_hr_comment' => NULL,
				'cfbk_is_hr' => 1,
			);
			$this->db->where('cfbk_candidate_id', $cand_id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}


function candi_check_can_status($cand_id = NULL){
	$this->db->select('*');
	$this->db->from('candidate_feedback');
	$this->db->where('cfbk_candidate_id', $cand_id);
	$result = $this->db->get()->row();
	//echo "<pre>";print_r($result);exit;
	return $result;
}

function check_cand_as_employee($cand_id = NULL){
	$this->db->select('uacc_id');
	$this->db->from('user_accounts');
	$this->db->where('uacc_cand_id', $cand_id);
	$result = $this->db->get()->row();
	return $result;
}

	public function reactive_exam_candidate($cand_id = NULL){
		$return_value = FALSE;
		if (isset($cand_id) && !is_null($cand_id)) {
			$this->db->trans_begin();

			$this->db->select('quiz_test,start_or_end');
			$this->db->from('candidate');
			$this->db->where('cand_id', $cand_id);
			$result = $this->db->get()->row();

			$quiz_test = $result->quiz_test;
			$start_or_end = $result->start_or_end;

			if($quiz_test == 0){
				$user_data = array(
					"start_or_end" =>'',
				);
				$this->db->where('cand_id', $cand_id);
				$this->db->update('candidate', $user_data);
			}

			if($quiz_test == 1){

				$user_data = array(
					"start_or_end" =>'start',
				);
				$val1 = array('start','end');
				$this->db->where('cand_id', $cand_id);
				$this->db->where_in('start_or_end',$val1);
				$this->db->update('candidate', $user_data);		
			}


			$user_data = array(
				"is_attempt" => 0,
			);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('invite_master', $user_data);
			
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}

	}

	/*public function get_email_template(){
		$return_data = array();
		$sql_select = array("t1.*", "t2.email_type_title");
		$this->db->select($sql_select);
		$this->db->where('t1.emat_is_active', TRUE);
		$this->db->where('t2.email_type_is_active', TRUE);
		$this->db->where('t2.email_type_is_delete', FALSE);
		$this->db->from('email_template t1');
		$this->db->join('email_type t2', 't1.emat_email_type = t2.email_type_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}*/

	public function get_email_template(){
		$return_data = array();
		$sql_select = array("t1.emat_id","t1.emat_email_subject");
		$this->db->select($sql_select);
		$this->db->where('t1.emat_is_active', TRUE);
		$this->db->where('t2.email_type_key', 'candidate_email');
		//$this->db->where('t1.emat_email_type', 6);
		$this->db->from('email_template t1');
		$this->db->join('email_type t2', 't1.emat_email_type = t2.email_type_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function is_get_email_temps($email_temp_id = NULL){
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.emat_id', $email_temp_id);
		$this->db->where('t1.emat_is_active', TRUE);
		$this->db->from('email_template t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	public function get_candidate_email_data($cand_id = NULL){
		$this->db->select('cand_email');
		$this->db->from('candidate');
		$this->db->where('cand_id', $cand_id);
		$result = $this->db->get()->row();
		return $result;
	}
		/**
	 * Get the selected all click ids with applied filter 
	 */
	function get_selected_candidate() {
		$this->db->select('cand_id');
		
		if (!empty($_POST['apply_for'])) {
			$this->db->where('cand_applied_for', $_POST['apply_for']);
		}
	
		if (!empty($_POST['assigned_to'])) {
			$this->db->where('cand_taken_by_id', $_POST['assigned_to']);
		}
	
		if (!empty($_POST['round']) && $_POST['round'] != NULL) {
			echo "Round and round is not null";exit;
			$round = $_POST['round'];
	
			switch ($round) {
				case "written":
					$this->db->where_in('cfbk_is_written', array('2', '3', '5'));
					$this->db->where('cfbk_is_technical', intval(1));
					$this->db->where('cfbk_is_practical', intval(1));
					$this->db->where('cfbk_is_hr', intval(1));
					// No need to check other fields since they are always true
					break;
				case "technical":
					$this->db->where_in('cfbk_is_technical', array('2','3','5'));
					$this->db->where('cfbk_is_practical', intval(1));
					$this->db->where('cfbk_is_hr', intval(1));
					break;
				case "practical":
					$this->db->where_in('cfbk_is_practical', array('2', '3', '5', '6'));
					$this->db->where('cfbk_is_hr', 1);
					break;
				case "hr":
					$this->db->where_in('cfbk_is_hr', array('2', '3', '5'));
					break;
			}
		}



		if (!empty($_POST['offer_applicant'])) {
			$this->db->where('cfbk_is_hr', 3);
			$this->db->where('candidate_as_employee IS NULL', NULL, FALSE);
		} elseif (!empty($_POST['added_nims'])) {
			$this->db->where('candidate_as_employee is NOT NULL', NULL, FALSE);
		} else {
			$this->db->where_not_in('cfbk_is_hr', 3);
		}



		if (!empty($_POST['expe_from'])) {
			$this->db->where('current_experience >=', $_POST['expe_from']);
		}
		if (!empty($_POST['expe_to'])) {
			$this->db->where('current_experience <=', $_POST['expe_to']);
		}



		if (!empty($_POST['req_view_from_date']) && !empty($_POST['req_view_to_date'])) {
			$from_date = date('Y-m-d', strtotime($_GET['req_view_from_date']));
			$to_date = date('Y-m-d', strtotime($_GET['req_view_to_date']));
			$this->db->where('DATE(cand_interview_date) >= ', $from_date);
			$this->db->where('DATE(cand_interview_date) <= ', $to_date);
		} 
		elseif (!empty($_POST['req_view_from_date'])) {
			$from_date = date('Y-m-d', strtotime($_POST['req_view_from_date']));
			$this->db->where('DATE(cand_interview_date) >= ', $from_date);
		}
		 elseif (!empty($_POST['req_view_to_date'])) {
			$to_date = date('Y-m-d', strtotime($_POST['req_view_to_date']));
			$this->db->where('DATE(cand_interview_date) <= ', $to_date);
		}



		if (!empty($_POST['order']) && !empty($_POST['sort_direction'])) {
			$order = $_POST['order'];
			if($_POST['order'] == 1){
				$order = $_POST['order'];
			}else{
				$order = $_POST['order'] + 1;
			}

			$this->db->order_by($this->column_order[$order], $_POST['sort_direction']);
		}elseif (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	

		$this->db->from('candidate_list');
		$query = $this->db->get();
		return $query->result();

	}

	public function insert_data_send_email($email_temp_id = NULL, $candidate_send_id = NULL){

		if (isset($email_temp_id) && !is_null($email_temp_id) && isset($candidate_send_id) && !is_null($candidate_send_id) ) {

			$this->db->trans_begin();
				foreach ($candidate_send_id as $key => $can_check_id) {
					$user_data = array(
						"email_temp_id" => $email_temp_id,
						"email_can_id" => $can_check_id,
						"email_send_status" => 0,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->insert('candidate_email_send', $user_data);
				}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting record");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into inserting record");
			return FALSE;
		}
	}

	public function cron_candidate_send_email(){
		$return_data = array();
		$sql_select = array("t1.*", "t2.cand_email", "t3.emat_email_subject", "t3.emat_email_message");
		$this->db->select($sql_select);
		$this->db->where('t1.email_send_status', FALSE);
		$this->db->from('candidate_email_send t1');
		$this->db->join('candidate t2', 't1.email_can_id = t2.cand_id', "inner");
		$this->db->join('email_template t3', 't1.email_temp_id = t3.emat_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function cron_candidate_delete_email($cron_email_send_id = NULL){

		if (isset($cron_email_send_id) && !is_null($cron_email_send_id)){
			$this->db->where('can_email_send_id', $cron_email_send_id);
			$this->db->delete('candidate_email_send');
			return;
		}

		/*if (isset($cron_email_send_id) && !is_null($cron_email_send_id)){
			$user_data = array(
				"email_send_status" => 1
			);
			$this->db->where('can_email_send_id', $cron_email_send_id);
			$this->db->update('candidate_email_send', $user_data);
			return;
		}*/
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		//print_r($this->db->last_query());exit;
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		//$this->db->where('cand_is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	// for datatable
	private function _get_datatables_query() {
		$return_data = array();
		// $sql_select = array("*");
		$sql_select = array('cand_id','cand_first_name','cand_middle_name','cand_last_name','cand_email','cand_contact_no_1','cand_contact_no_2','start_or_end','cand_resume','cand_aws_folder','cand_result','cand_offer_letter','car_name','cand_user_name','random_pwd','cand_taken_by_first_name','cand_taken_by_last_name','cfbk_is_written','cfbk_is_technical','cfbk_is_practical','cfbk_is_hr','cand_interview_date','cand_created_date','interview_time_experience','candidate_as_employee','uacc_ext_join_date','is_attempt','current_experience');
		
		$this->db->select($sql_select);
		
		if (isset($_POST['apply_for']) && !empty($_POST['apply_for'])) {
			$this->db->where('cand_applied_for', $_POST['apply_for']);
		}

		if (isset($_POST['assigned_to']) && !empty($_POST['assigned_to'])) {
			$this->db->where('cand_taken_by_id', $_POST['assigned_to']);
		}

		if (isset($_POST['round']) && !empty($_POST['round'])) {
			$round = $_POST['round'];

			if($round == "written"){
				$this->db->where_in('cfbk_is_written', array('2','3','5'));
				$this->db->where('cfbk_is_technical', intval(1));
				$this->db->where('cfbk_is_practical', intval(1));
				$this->db->where('cfbk_is_hr', intval(1));
			}
			if($round == "technical"){
				$this->db->where_in('cfbk_is_technical', array('2','3','5'));
				$this->db->where('cfbk_is_practical', intval(1));
				$this->db->where('cfbk_is_hr', intval(1));
			}
			if($round == "practicle"){
				$this->db->where_in('cfbk_is_practical', array('2','3','5','6'));
				$this->db->where('cfbk_is_hr', intval(1));
			}
			if($round == "hr"){
				$this->db->where_in('cfbk_is_hr', array('2','3','5'));
			}
		}

		if (isset($_POST['req_view_from_date']) && !empty($_POST['req_view_from_date'])) {
			$from_date = DateTime::createFromFormat('d-m-Y', $_POST['req_view_from_date']);
			$from_date = $from_date->format('Y-m-d');
		} else {
			$from_date = NULL;
		}
		if (isset($_POST['req_view_to_date']) && !empty($_POST['req_view_to_date'])) {
			$to_date = DateTime::createFromFormat('d-m-Y', $_POST['req_view_to_date']);
			$to_date = $to_date->format('Y-m-d');
		} else {
			$to_date = NULL;
		}

		if ((isset($from_date) && !empty($from_date)) && (isset($to_date) && !empty($to_date))) {
			$this->db->group_start();
			$this->db->where('DATE(cand_interview_date) >= ', $from_date);
			$this->db->where('DATE(cand_interview_date) <= ', $to_date);
			$this->db->group_end();
		} else if (isset($from_date) && !empty($from_date)) {
			$this->db->group_start();
			$this->db->where('DATE(cand_interview_date) >= ', $from_date);
			$this->db->group_end();
		} else if (isset($to_date) && !empty($to_date)) {
			$this->db->group_start();
			$this->db->where('DATE(cand_interview_date) <= ', $to_date);
			$this->db->group_end();
		}

		/*Filter for experience*/
		if (isset($_POST['expe_from']) && !empty($_POST['expe_from'])) {
			$expe_from = $_POST['expe_from'];
		} else {
			$expe_from = NULL;
		}

		if (isset($_POST['expe_to']) && !empty($_POST['expe_to'])) {
			$expe_to = $_POST['expe_to'];			
		} else {
			$expe_to = NULL;
		}
		
		if ((isset($expe_from) && !empty($expe_from)) && (isset($expe_to) && !empty($expe_to))) {
			$this->db->group_start();
			$this->db->where("current_experience >= ".$expe_from);
			$this->db->where("current_experience <= ".$expe_to);
			$this->db->group_end();
		} else if (isset($expe_from) && !empty($expe_from)) {
			$this->db->group_start();
			$this->db->where("current_experience >= ".$expe_from);
			$this->db->group_end();
		} else if (isset($expe_to) && !empty($expe_to)) {
			$this->db->group_start();
			$this->db->where("current_experience <= ".$expe_to);
			$this->db->group_end();
		}

		//If candidate clear HR round then display in All round clear Applicant tab else display in applicant tab
		if(isset($_POST['offer_applicant']) && !empty($_POST['offer_applicant'])){
			$this->db->where('cfbk_is_hr', intval(3));
			$this->db->where('candidate_as_employee is NULL', NULL, FALSE);
		}else if(isset($_POST['added_nims']) && !empty($_POST['added_nims'])){
			$this->db->where('candidate_as_employee is NOT NULL', NULL, FALSE);
		}else{
			//$this->db->where('cfbk_is_hr !=', 3);
			$this->db->where_not_in('cfbk_is_hr', intval(3)); 
		}

		if (isset($id) && !empty($id)) {
			$this->db->where('cand_id', $id);
		}
		if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}
		
		$this->db->from('candidate_list');

		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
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

	public function get_resume($cand_id = NULL){
		$return_data = "";
		$sql_select = array("t1.cand_resume", "t1.cand_aws_folder");
		$this->db->select($sql_select);
		$this->db->where('t1.cand_id', $cand_id);
		$this->db->from('candidate t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	/**Update Offer Letter Deatils */
	function update_offer_letter() {
		if (isset($_POST['cand_id']) && !empty($_POST['cand_id'])) {
			$this->db->trans_begin();
			$can_id = $_POST['cand_id'];
			if ($_POST['offer_letter_date'] != "") {
				$offer_letter_date_rec = DateTime::createFromFormat('d-m-Y', $this->input->post("offer_letter_date"));
				$offer_letter_date = $offer_letter_date_rec->format("Y-m-d");
			} else {
				$offer_letter_date = NULL;
			}

			if ($_POST['can_joining_date'] != "") {
				$can_joining_date = DateTime::createFromFormat('d-m-Y', $this->input->post("can_joining_date"));
				$can_joining_date = $can_joining_date->format("Y-m-d");
			} else {
				$can_joining_date = NULL;
			}

			if ($_POST['document_submitted_date'] != "") {
				$document_submitted_date_rec = DateTime::createFromFormat('d-m-Y', $this->input->post("document_submitted_date"));
				$document_submitted_date = $document_submitted_date_rec->format("Y-m-d");
			} else {
				$document_submitted_date = NULL;
			}

			if ($_POST['doc_return_date']) {
				$doc_return_date = DateTime::createFromFormat('d-m-Y', $this->input->post("doc_return_date"));
				$doc_return_date = $doc_return_date->format("Y-m-d");
			} else {
				$doc_return_date = NULL;
			}

			if($_POST['document_needed'] == 1){
				$doc_return_after = trim($_POST['doc_return_after']);	
			}else{
				$doc_return_after = NULL;
			}

			$user_data = array(
				"offered_salary" => $_POST['offered_salary'],
				"offered_salary_class" => $_POST['offered_salary_class'],
				"offered_designation" => $_POST['offered_designation'],
				"offered_dept_id" => $_POST['offered_dept_id'],
				"offer_letter_date" => $offer_letter_date,
				"offer_letter_template" => $_POST['offer_letter_template'],
				"can_joining_date" => $can_joining_date,
				"document_needed" => $_POST['document_needed'],
				"document_submitted_date" => $document_submitted_date,
				"type_of_document" => ((isset($_POST['type_of_document']) && !empty($_POST['type_of_document'])) ? $_POST['type_of_document'] : NULL),
				"doc_return_after" => $doc_return_after,
				"doc_return_date" => $doc_return_date,
				"vmonth" => $_POST['vmonth'],
				"vyear" => $_POST['vyear'],
			);
			
			$this->db->where('cand_id', $can_id);
			$this->db->update('candidate', $user_data);
		
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updating offer letter");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("server encounter error");
			return FALSE;
		}
	}

	//update regeneration offer letter data
	public function update_regenerate_data($cand_id = NULL, $update_data = array()){
		$return_data = FALSE;
		if($cand_id && $update_data){
			$this->db->trans_begin();

			$re_offer_data = array(
				"cand_offer_letter" => $update_data['s3_file'],
			);
			$this->db->where('cand_id', $can_id);
			$this->db->update('candidate', $re_offer_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updating offer letter");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		}
		return $return_data;
	}

	//get offer letter templates
	public function offer_letter_templates_list(){
		$return_data = array();
		$sql_select = array("t1.id", "t1.title");
		$this->db->select($sql_select);
		$this->db->from('letter_temp_manages t1');
		$this->db->join('letter_types t2', 't2.id = t1.letter_type', "inner join");
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.status', TRUE);
		$this->db->where('t2.is_delete', FALSE);
		$this->db->where('t2.letter_type_key', $this->offer_letter_key);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

}
?>
