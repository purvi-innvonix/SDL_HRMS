<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Letter_temp_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_9_6";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_9"]['childs'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = $this->cnt["assets_key"];
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('letter_temp_manages');
			$this->db->where("id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function get_letter_type_list(){
		$return_value = FALSE;
		$sql_select = array("id", "title");
		$this->db->select($sql_select);
		$this->db->from('letter_types');
		$this->db->where("status", TRUE);
		$this->db->where("is_delete", FALSE);
		$this->db->order_by('title', 'asc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_value = $sql_query->result_array();
		}
		return $return_value;
	}

	function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$sql_select = array("t1.*", "t2.title as letter_type_title");
		$this->db->select($sql_select);
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.id', $id);
		}
		$this->db->from('letter_temp_manages t1');
		$this->db->join('letter_types t2', 't1.letter_type = t2.id', "inner join");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_letter_temp($letter_type_id){
		$return_data = array();
		if($letter_type_id){
			$sql_select = array("t1.id","t1.title","t1.created_date");
			$this->db->select($sql_select);
			$this->db->from('letter_temp_manages t1');
			$this->db->where('t1.letter_type', $letter_type_id);
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->order_by("t1.created_date", "DESC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}else{
			$this->auth->set_error_message("Requested data id not found");
			return FALSE;
		}
	}

	function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.title', $this->input->post("title"));
		$this->db->from('letter_temp_manages t1');
		if ($this->db->count_all_results() > 0) {
			echo $this->db->last_query();
			$this->auth->set_error_message($title . " already exist");
			return FALSE;
		}

		$user_data = array(
			'title' => trim($this->input->post("title")),
			'message' => $this->input->post("message"),
			'letter_type' => trim($this->input->post("letter_type")),
			'status' => TRUE,
			'created_by' => $user_id,
			'updated_by' => $user_id,
			'created_date' => date("Y-m-d H:i:s"),
			'updated_date' => date("Y-m-d H:i:s"),
			'is_delete' => FALSE,
		);
		$return_value = $this->db->insert("letter_temp_manages", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$title = trim($this->input->post("title"));
		$message = $this->input->post("message");
		$letter_type = trim($this->input->post("letter_type"));

		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.title', $title);
			$this->db->where_not_in('t1.id', $id);
			$this->db->from('letter_temp_manages t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($title . " already exist");
				return FALSE;
			}
			$user_data = array(
				'title' => $title,
				'message' => $message,
				'letter_type' => $letter_type,
				'updated_by' => $user_id,
				'updated_date' => date("Y-m-d H:i:s"),
			);

			$this->db->where('id', $id);
			$return_value = $this->db->update("letter_temp_manages", $user_data);
		} else {
			$this->auth->set_error_message("Error into updating " . $this->cnt["short_title"]);
			return FALSE;
		}
		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$user_data = array(
				'updated_by' => $user_id,
				'updated_date' => date("Y-m-d H:i:s"),
				'status' => FALSE,
				'is_delete' => TRUE,
			);
			$this->db->where('id', $id);
			$this->db->update('letter_temp_manages', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

	//Get Joining time salary data
	function getJoiningTimeSalaryData($uacc_id){
		$return_data = array();
		$this->db->select("`t1`.*");
		$this->db->from("`salary_performance_appraisal` `t1`");
		$this->db->where('t1.spap_uacc_id', $uacc_id);
		$this->db->where('t1.spap_is_active', 1);
		$this->db->order_by("t1.spap_id", "ASC");
		$this->db->limit(1);
		$getData = $this->db->get();
		if ($getData->num_rows() > 0) {
			$return_data = $getData->row();
		}
		return $return_data;
	}

	//Get all parse data
	function get_letter_parse_data($letter_type_key, $uacc_id = NULL, $cand_id = NULL, $user_letter_id = NULL, $to_date_letter = NULL){
		$getJoiningTimeSalaryData = NULL;
		$parser_data['letter_type_key'] = $letter_type_key;
		if($letter_type_key){
			$this->load->model("designation_m");
			if($uacc_id){
				//Get user Attaributes
				$get_user_data = get_user_profile($uacc_id);

				//Get Joining Time salary data
				$getJoiningTimeSalaryData = $this->getJoiningTimeSalaryData($uacc_id);

				$uacc_cand_id = $get_user_data['uacc_cand_id'];
				$uacc_desig_id = $get_user_data['uacc_ext_designation'];
				$uacc_depart_id = $get_user_data['uacc_ext_dept_id'];
				$uacc_desig_response = $this->designation_m->get_list($uacc_desig_id);
				$uacc_desg_name = $uacc_desig_response[0]['desg_name'];
				$get_uacc_department = get_department_list($uacc_depart_id);
				$uacc_dept_name = $get_uacc_department[0]['dept_name'];
				$receive_uacc_join_date = $get_user_data['uacc_ext_join_date'];
				$receive_uacc_leaving_date = $get_user_data['uacc_ext_resig_approve_notice_last_date'];
				$receive_uacc_next_increment_date = $get_user_data['uacc_ext_next_increment_date'];
				$uacc_ext_probation_date = $get_user_data['uacc_ext_probation_date'];
				$uacc_ext_confirmation_date = $get_user_data['uacc_ext_confirmation_date'];
				$uacc_ext_start_training_date = $get_user_data['uacc_ext_start_training_date'];
				$uacc_ext_end_training_date = $get_user_data['uacc_ext_end_training_date'];
				
				//Pass User Attribute
				$parser_data['emp_first_name'] = $get_user_data['first_name'];
				$parser_data['emp_middle_name'] = $get_user_data['middle_name'];
				$parser_data['emp_last_name'] = $get_user_data['last_name'];
				$parser_data['emp_email'] = $get_user_data['uacc_email'];
				$parser_data['emp_code'] = $get_user_data['emp_id'];
				$parser_data['emp_perm_address'] = $get_user_data['uacc_ext_add1'];
				$parser_data['emp_ctc_pm'] = number_format($get_user_data['uacc_ext_salary'], 2);
				$parser_data['emp_ctc_pa'] = number_format($get_user_data['uacc_ext_salary'] * 12,2);
				$parser_data['emp_designation'] = ucwords($uacc_desg_name);
				$parser_data['emp_department'] = ucwords($uacc_dept_name);
				$parser_data['emp_generate_offered_salary'] = $get_user_data['uacc_ext_salary'];
				$parser_data['emp_offered_salary_class'] = $get_user_data['uacc_ext_salary_classes'];


				if($receive_uacc_join_date){
					$get_uacc_joining_date = new DateTime($receive_uacc_join_date);
					$parser_data['emp_join_date'] = $get_uacc_joining_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_join_date'] = "";
				}

				if($receive_uacc_leaving_date){
					$get_uacc_leaving_date = new DateTime($receive_uacc_leaving_date);
					$parser_data['emp_leaving_date'] = $get_uacc_leaving_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_leaving_date'] = "";
				}

				if($receive_uacc_next_increment_date){
					$get_uacc_next_increment_date = new DateTime($receive_uacc_next_increment_date);
					$parser_data['emp_next_appraisal_date'] = $get_uacc_next_increment_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_next_appraisal_date'] = "";
				}

				//Resignation Date, Get Resignation Approve Date
				$getResignationDate = $this->getResignationDate($uacc_id);
				if($getResignationDate){
					$emp_resign_date = new DateTime($getResignationDate);
					$parser_data['emp_resign_date'] = $emp_resign_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_resign_date'] = "";
				}

				//Probation Date From Training
				if($uacc_ext_probation_date){
					$get_uacc_ext_probation_date = new DateTime($uacc_ext_probation_date);
					$parser_data['emp_probation_date'] = $get_uacc_ext_probation_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_probation_date'] = "";
				}

				//Confirmation Date From Probation
				if($uacc_ext_confirmation_date){
					$get_uacc_ext_confirmation_date = new DateTime($uacc_ext_confirmation_date);
					$parser_data['emp_confirmation_date'] = $get_uacc_ext_confirmation_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_confirmation_date'] = "";
				}

				//start training date
				if($uacc_ext_start_training_date){
					$get_uacc_ext_start_training_date = new DateTime($uacc_ext_start_training_date);
					$parser_data['emp_training_start_date'] = $get_uacc_ext_start_training_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_training_start_date'] = "";
				}

				//End training date
				if($uacc_ext_end_training_date){
					$get_uacc_ext_end_training_date = new DateTime($uacc_ext_end_training_date);
					$parser_data['emp_training_end_date'] = $get_uacc_ext_end_training_date->format("j<\s\up>S</\s\up> F Y");
				}else{
					$parser_data['emp_training_end_date'] = "";
				}

			}else{
				$parser_data['emp_first_name'] = "";
				$parser_data['emp_middle_name'] = "";
				$parser_data['emp_last_name'] = "";
				$parser_data['emp_email'] = "";
				$parser_data['emp_code'] = "";
				$parser_data['emp_perm_address'] = "";
				$parser_data['emp_ctc_pm'] = "";
				$parser_data['emp_ctc_pa'] = "";
				$parser_data['emp_joining_ctc_pm'] = "";
				$parser_data['emp_joining_ctc_pa'] = "";
				$parser_data['emp_designation'] = "";
				$parser_data['emp_department'] = "";
				$parser_data['emp_join_date'] = "";
				$parser_data['emp_leaving_date'] = "";
				$parser_data['emp_resignation_date'] = "";
				$parser_data['emp_next_appraisal_date'] = "";
				$parser_data['emp_probation_date'] = "";
				$parser_data['emp_confirmation_date'] = "";
				$parser_data['emp_salary_breakup'] = "";
				$parser_data['emp_generate_offered_salary'] = "";
				$parser_data['emp_offered_salary_class'] = "";
				$parser_data['emp_joiningtime_generate_offered_salary'] = "";
				$parser_data['emp_joiningtime_offered_salary_class'] = "";
			}

			//for candidate data get
			if(isset($cand_id) && !empty($cand_id)){
				$pass_cand_id = $cand_id;
			}else{
				$pass_cand_id = $uacc_cand_id;
			}

			//Get Candidate Attributes
			$get_candidate_data = get_candidate_data($pass_cand_id);
			$get_cand_data = $get_candidate_data[0];
			$desig_id = $get_cand_data['offered_designation'];
			$desig_response = $this->designation_m->get_list($desig_id);
			$desg_name = $desig_response[0]['desg_name'];
			$offered_dept_id = $get_cand_data['offered_dept_id'];
			$get_department_data = get_department_list($offered_dept_id);
			$dept_name = $get_department_data[0]['dept_name'];
			$receive_can_interview_date = $get_cand_data['cand_interview_date'];
			$receive_can_joining_date = $get_cand_data['can_joining_date'];
			$cand_gender = $get_cand_data['cand_gender'];

			//Pass Candidate Attributes
			$parser_data['cand_first_name'] = $get_cand_data['cand_first_name'];
			$parser_data['cand_middle_name'] = $get_cand_data['cand_middle_name'];
			$parser_data['cand_last_name'] = $get_cand_data['cand_last_name'];
			$parser_data['cand_perm_address'] = $get_cand_data['cand_per_address'];
			$parser_data['cand_email'] = $get_cand_data['cand_email'];
			$parser_data['cand_offered_salary'] = number_format($get_cand_data['offered_salary'], 2);
			$parser_data['cand_generate_offered_salary'] = $get_cand_data['offered_salary'];
			$parser_data['cand_offered_salary_class'] = $get_cand_data['offered_salary_class'];
			$parser_data['cand_designation'] = ucwords($desg_name);
			$parser_data['cand_department'] = ucwords($dept_name);
			$parser_data['cand_ctc_pa'] = number_format($get_cand_data['offered_salary'] * 12,2);


			//Get Joining Time salary data
			if($getJoiningTimeSalaryData){
				$joiningTimeSalary = $getJoiningTimeSalaryData->spap_old_salary;
				$parser_data['emp_joining_ctc_pm'] = number_format($joiningTimeSalary, 2);
				$parser_data['emp_joining_ctc_pa'] = number_format($joiningTimeSalary * 12,2);
				$parser_data['emp_joiningtime_generate_offered_salary'] = $joiningTimeSalary;
				$parser_data['emp_joiningtime_offered_salary_class'] = $get_cand_data['offered_salary_class'];
			}else{
				$parser_data['emp_joining_ctc_pm'] = "";
				$parser_data['emp_joining_ctc_pa'] = "";
				$parser_data['emp_joiningtime_generate_offered_salary'] = "";
				$parser_data['emp_joiningtime_offered_salary_class'] = "";
			}

			if($receive_can_interview_date){
				$get_can_interview_date = new DateTime($receive_can_interview_date);
				$parser_data['cand_interview_date'] = $get_can_interview_date->format("j<\s\up>S</\s\up> F Y");
			}else{
				$parser_data['cand_interview_date'] = "";
			}
			if($receive_can_joining_date){
				$get_can_joining_date = new DateTime($receive_can_joining_date);
				$parser_data['cand_joining_date'] = $get_can_joining_date->format("j<\s\up>S</\s\up> F Y");
			}else{
				$parser_data['cand_joining_date'] = "";
			}

			//Title prefix of Employee and candidate
			if($cand_gender == "male"){
				$title_prefix = "Mr.";
				$user_formal_title = "him";
				$user_formal_title1 = "his";
			}else{
				$title_prefix = "Ms.";
				$user_formal_title = "her";
				$user_formal_title1 = "her";
			}

			//Get Common Attributes
			$logo_path_url = base_url() . $this->config->item("salary_logo_path");
			$get_organization_detail = get_organization_detail();
			$organization_name = $get_organization_detail->company_name;
			$organization_address_line1 = $get_organization_detail->street_line_1;
			$organization_address_line2 = $get_organization_detail->street_line_2;
			$organization_city = $get_organization_detail->city;
			$organization_state = $get_organization_detail->state;
			$organization_pincode = $get_organization_detail->pin_code;
			$organization_address = $organization_address_line1."<br/>".$organization_address_line2."<br/>".$organization_city." - ".$organization_pincode;
			$ceo_stamp_sign = $get_organization_detail->ceo_stamp_sign;
			$hr_stamp_sign = $get_organization_detail->hr_stamp_sign;
			$hr_name = $get_organization_detail->hr_name;
			$hr_email = $get_organization_detail->hr_email;
			$hr_designation_id = $get_organization_detail->hr_designation;
			$hr_desig_response = $this->designation_m->get_list($hr_designation_id);
			$hr_designation = ucwords($hr_desig_response[0]['desg_name']);

			log_message('error', '[TCPDF Letter Image] get_letter_parse_data letter_type_key='.$letter_type_key.' uacc_id='.$uacc_id.' env='.ENVIRONMENT.' base_url='.base_url().' allow_url_fopen='.ini_get('allow_url_fopen').' logo_path_url='.$logo_path_url.' ceo_stamp_sign='.$ceo_stamp_sign.' hr_stamp_sign='.$hr_stamp_sign.' ceo_exists='.(file_exists(FCPATH.$this->config->item("salary_logo_path").$ceo_stamp_sign) ? '1' : '0').' hr_exists='.(file_exists(FCPATH.$this->config->item("salary_logo_path").$hr_stamp_sign) ? '1' : '0').' ceo_remote_getimagesize='.(@getimagesize($logo_path_url.$ceo_stamp_sign) ? 'ok' : 'fail').' hr_remote_getimagesize='.(@getimagesize($logo_path_url.$hr_stamp_sign) ? 'ok' : 'fail'));

			//Generate Reference no
			if(isset($cand_id) && !empty($cand_id)){
				$get_user_letters_data = get_user_letters_data($letter_type_key, $cand_id, NULL);
			}else if(isset($user_letter_id) && !empty($user_letter_id)){
				$get_user_letters_data = get_user_letters_data($letter_type_key, NULL, NULL, $user_letter_id);
			}else{
				$get_user_letters_data = get_user_letters_data($letter_type_key, NULL, $uacc_id);
			}
			
			if($get_user_letters_data){
				$ref_no_count = $get_user_letters_data[0]['reference_no'];
			}else{
				$ref_no_count = get_letter_ref_count_no();
			}

			//Add current date
			if(isset($to_date_letter) && !empty($to_date_letter)){
				$letter_current_date = date("j<\s\up>S</\s\up> F Y", strtotime($to_date_letter));
			}else{
				$letter_current_date = date("j<\s\up>S</\s\up> F Y");
				$to_date_letter = date('d-m-Y');
			}
			$letterYear = date("Y", strtotime($to_date_letter));
			$current_fy = get_financial_year($letterYear);

			//Pass Common Attributes
			$parser_data['ref_no_count'] = $ref_no_count;
			$parser_data['selected_date'] = $letter_current_date;
			$parser_data['current_fy'] = $current_fy;
			$parser_data['current_date'] = date("j<\s\up>S</\s\up> F Y");
			$parser_data['ceo_stamp_sign'] = ($ceo_stamp_sign) ? '<img src="'.$logo_path_url.$ceo_stamp_sign.'">' : "";
			$parser_data['hr_stamp_sign'] = ($hr_stamp_sign) ? '<img src="'.$logo_path_url.$hr_stamp_sign.'">' : "";
			$parser_data['organization_name'] = $organization_name;
			$parser_data['organization_address'] = $organization_address;
			$parser_data['hr_name'] = $hr_name;
			$parser_data['hr_designation'] = $hr_designation;
			$parser_data['user_title_prefix'] = $title_prefix;
			$parser_data['user_formal_title'] = $user_formal_title;
			$parser_data['user_formal_title1'] = $user_formal_title1;

			if(isset($cand_id) && !empty($cand_id)){
				$create_folder_para = $this->applicant_folder_name;
				$folder_name = $get_cand_data['cand_aws_folder'];
				$first_name = $get_cand_data['cand_first_name'];
				$last_name = $get_cand_data['cand_last_name'];
			}else{
				$create_folder_para = $this->employee_folder_name;
				$folder_name = $get_user_data['uacc_aws_folder'];
				$first_name = $get_user_data['first_name'];
				$last_name = $get_user_data['last_name'];
			}
			if(empty($folder_name)){
				$folder_name=create_candidate_s3_folder($first_name,$last_name, $create_folder_para);
				if($folder_name){
					if(isset($cand_id) && !empty($cand_id)){
						$cand_folder_data = array("cand_aws_folder" => $folder_name);
						$this->db->where("cand_id", $cand_id);
						$this->db->update('candidate', $cand_folder_data);
					}else{
						$user_folder_data = array("uacc_aws_folder" => $folder_name);
						$this->db->where("uacc_id", $uacc_id);
						$this->db->update('user_accounts', $user_folder_data);
					}
				}
			}
			return array("parser_data" => $parser_data, "folder_name" => $folder_name);
		}else{
			return FALSE;
		}
	}

	//Get Resignation Date
	public function getResignationDate($uacc_id){
		$returnData = NULL;
		$sql_select = array("uacc_ext_resig_approved_date");
		$this->db->select($sql_select);
		$this->db->from('resignation_master');
		$this->db->where("uacc_id", $uacc_id);
		$this->db->where("is_delete", FALSE);
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
			return $return_data->uacc_ext_resig_approved_date;
		}
	}

	//Generate pdf letter
	function generate_letter_pdf($letter_template_id, $parser_data, $is_user, $pdf_para, $folder_name = NULL, $is_s3_file = NULL) {
		$return_value = FALSE;
		if(!empty($letter_template_id)){
			$get_letter_data = $this->index($letter_template_id);
			$letter_type_key = $parser_data['letter_type_key'];
			if (isset($get_letter_data) && !empty($get_letter_data)) {
				try {
					$letter_template_data = $get_letter_data[0];
					$this->load->library('Pdf');
					$this->load->library('parser');
					$desination_path = $this->config->item("user_letters_path");
					$find_can_sal_breakup = "{cand_salary_breakup}";
					$find_emp_sal_breakup = "{emp_salary_breakup}";
					$find_joining_time_emp_sal_breakup = "{emp_joining_salary_breakup}";
					
					$let_tem_message = $letter_template_data["message"];
					$let_templates_message = str_replace("<!-- pagebreak -->",'<p style="page-break-after: always;"></p>',$let_tem_message);
					
					if($letter_type_key != $this->offer_letter_key){
						$parser_data['ceo_stamp_sign'] = '<p style="height: 170px;"></p>';
					}
					$parser_data['hr_stamp_sign'] = '<p style="height: 170px;"></p>';

					if(strpos($let_templates_message, $find_can_sal_breakup) !== false){
						$cand_offered_salary = $parser_data["cand_generate_offered_salary"];
						$cand_offered_salary_class = $parser_data["cand_offered_salary_class"];
						$salary_data['uacc_ctc'] = $cand_offered_salary;
						$salary_data['uacc_salary_classes'] = $cand_offered_salary_class;
						$salary_data['not_display_net_amount'] = TRUE;
						$parser_data['cand_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
					}
					if(strpos($let_templates_message, $find_emp_sal_breakup) !== false){
						$emp_generate_offered_salary = $parser_data["emp_generate_offered_salary"];
						$emp_offered_salary_class = $parser_data["emp_offered_salary_class"];
						if($emp_generate_offered_salary && $emp_offered_salary_class){
							$salary_data['uacc_ctc'] = $emp_generate_offered_salary;
							$salary_data['uacc_salary_classes'] = $emp_offered_salary_class;
							$salary_data['not_display_net_amount'] = TRUE;
							$parser_data['emp_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
						}
					}
					if(strpos($let_templates_message, $find_joining_time_emp_sal_breakup) !== false){
						$emp_generate_offered_salary = $parser_data["emp_joiningtime_generate_offered_salary"];
						$emp_offered_salary_class = $parser_data["emp_joiningtime_offered_salary_class"];
						if($emp_generate_offered_salary && $emp_offered_salary_class){
							$salary_data['uacc_ctc'] = $emp_generate_offered_salary;
							$salary_data['uacc_salary_classes'] = $emp_offered_salary_class;
							$salary_data['not_display_net_amount'] = TRUE;
							$parser_data['emp_joining_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
						}
					}

					$message_string = $this->parser->parse_string($let_templates_message, $parser_data, TRUE);
					$first_name = ($is_user) ? $parser_data["cand_first_name"] : $parser_data["emp_first_name"];
					$last_name = ($is_user) ? $parser_data["cand_last_name"] : $parser_data["emp_last_name"];
					
					if (!file_exists($desination_path)) {
						mkdir($desination_path);
					}
					
					if(ENVIRONMENT == "development"){
						//explode folder name
						if(!empty($folder_name)){
							$get_ex_folder = explode("/",$folder_name);
							$main_folder = $get_ex_folder[0];
							$main_folder = rtrim($main_folder, '/') . '/';
							$desination_path = $desination_path . $main_folder;
							if (!file_exists($desination_path)) {
								mkdir($desination_path);
							}
							$sub_folder = $get_ex_folder[1];
							$sub_folder = rtrim($sub_folder, '/') . '/';
							$desination_path = $desination_path.$sub_folder;
							if (!file_exists($desination_path)) {
								mkdir($desination_path);
							}
						}
					}

					//create s3 file name
					if($is_s3_file){
						$s3_file = $is_s3_file;
					}else{
						$s3_file = create_candidate_s3_file($first_name , $last_name, "pdf", $pdf_para);
					}

					$desination_path = $desination_path . $s3_file;
					if (file_exists($desination_path)) {
						unlink($desination_path);
					}
				
					$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
					$pdf->SetPrintHeader(false);
					$pdf->SetPrintFooter(false);					
					$pdf->SetTitle($letter_template_data["letm_title"] . ' - ' . $smtp_name);
					$pdf->SetAuthor($smtp_name);
					$pdf->SetDisplayMode('real', 'default');
					$pdf->SetMargins(DY_LETTER_LEFT_MARGIN, DY_LETTER_TOP_MARGIN, DY_LETTER_RIGHT_MARGIN);//left,top,right
					$pdf->setFooterMargin(DY_LETTER_BOTTOM_MARGIN);
					$pdf->AddPage();
					$pdf->writeHTML($message_string, true, false, true, false, '');
					$pdf->Output(FCPATH . $desination_path, 'F');
					return array('s3_file' => $s3_file, 'desination_path' => $desination_path, 'reference_no' => $parser_data['ref_no_count']);
					$return_value = true;
				} catch (Exception $exc) {
					$return_value = FALSE;
				}
			}
		}
		return $return_value;
	}

	//offer letter pdf generation with letter pad
	function generate_letter_pdf_with_image($letter_template_id, $parser_data, $is_user, $pdf_para, $folder_name = NULL, $is_s3_file = NULL){
		if(!empty($letter_template_id)){
			$get_letter_data = $this->index($letter_template_id);
			if (isset($get_letter_data) && !empty($get_letter_data)) {
				try {
					$letter_template_data = $get_letter_data[0];
					$this->load->library('Pdf');
					$this->load->library('parser');
					$desination_path = $this->config->item("user_letters_path");
					$find_can_sal_breakup = "{cand_salary_breakup}";
					$find_emp_sal_breakup = "{emp_salary_breakup}";
					$find_joining_time_emp_sal_breakup = "{emp_joining_salary_breakup}";
					
					$let_tem_message = $letter_template_data["message"];
					$let_templates_message = str_replace("<!-- pagebreak -->",'<p style="page-break-after: always;"></p>',$let_tem_message);

					if(strpos($let_templates_message, $find_can_sal_breakup) !== false){
						$cand_offered_salary = $parser_data["cand_generate_offered_salary"];
						$cand_offered_salary_class = $parser_data["cand_offered_salary_class"];
						$salary_data['uacc_ctc'] = $cand_offered_salary;
						$salary_data['uacc_salary_classes'] = $cand_offered_salary_class;
						$salary_data['not_display_net_amount'] = TRUE;
						$parser_data['cand_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
					}
					if(strpos($let_templates_message, $find_emp_sal_breakup) !== false){
						$emp_generate_offered_salary = $parser_data["emp_generate_offered_salary"];
						$emp_offered_salary_class = $parser_data["emp_offered_salary_class"];
						if($emp_generate_offered_salary && $emp_offered_salary_class){
							$salary_data['uacc_ctc'] = $emp_generate_offered_salary;
							$salary_data['uacc_salary_classes'] = $emp_offered_salary_class;
							$salary_data['not_display_net_amount'] = TRUE;
							$parser_data['emp_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
						}
					}
					if(strpos($let_templates_message, $find_joining_time_emp_sal_breakup) !== false){
						$emp_generate_offered_salary = $parser_data["emp_joiningtime_generate_offered_salary"];
						$emp_offered_salary_class = $parser_data["emp_joiningtime_offered_salary_class"];
						if($emp_generate_offered_salary && $emp_offered_salary_class){
							$salary_data['uacc_ctc'] = $emp_generate_offered_salary;
							$salary_data['uacc_salary_classes'] = $emp_offered_salary_class;
							$salary_data['not_display_net_amount'] = TRUE;
							$parser_data['emp_joining_salary_breakup'] = $this->load->view('user/pdf_salary_class', $salary_data, TRUE);
						}
					}
					$message_string = $this->parser->parse_string($let_templates_message, $parser_data, TRUE);
					$first_name = ($is_user) ? $parser_data["cand_first_name"] : $parser_data["emp_first_name"];
					$last_name = ($is_user) ? $parser_data["cand_last_name"] : $parser_data["emp_last_name"];

					//create s3 file name
					if($is_s3_file){
						$s3_file = $is_s3_file;
					}else{
						$s3_file = create_candidate_s3_file($first_name , $last_name, "pdf", $pdf_para);
					}
					
					if(ENVIRONMENT == "development"){
						$desination_path = $desination_path . $folder_name . $s3_file;
					}else{
						$desination_path = $desination_path . $s3_file;
					}
					
					if (file_exists($desination_path)) {
						unlink($desination_path);
					}
				
					$this->load->library('pdfdata');
					log_message('error', '[TCPDF Letter Image] generate_letter_pdf_with_image template='.$letter_template_id.' pdf_para='.$pdf_para.' s3_file='.$s3_file.' allow_url_fopen='.ini_get('allow_url_fopen').' base_url='.base_url().' letterhead_exists='.(file_exists(FCPATH.'assets/images/invx-let-3.jpg') ? '1' : '0').' letterhead_remote_getimagesize='.(@getimagesize(base_url().'assets/images/invx-let-3.jpg') ? 'ok' : 'fail').' ceo_stamp_sign='.(isset($parser_data['ceo_stamp_sign']) ? $parser_data['ceo_stamp_sign'] : '').' hr_stamp_sign='.(isset($parser_data['hr_stamp_sign']) ? $parser_data['hr_stamp_sign'] : ''));

					$pdf = new Pdfdata('P', 'mm', 'A4', true, 'UTF-8', false);
					$pdf->SetMargins(DY_LETTER_LEFT_MARGIN, DY_LETTER_TOP_MARGIN, DY_LETTER_RIGHT_MARGIN);//left,top,right
					$pdf->AddPage();
					$pdf->writeHTML($message_string, true, false, true, false, '');
					$pdf->Output(FCPATH . $desination_path, 'F');
					return array('s3_file' => $s3_file, 'desination_path' => $desination_path);
					$return_value = true;
				} catch (Exception $exc) {
					log_message('error', '[TCPDF Letter Image] generate_letter_pdf_with_image exception: '.$exc->getMessage());
					$return_value = FALSE;
				}
			}
		}
	}

}
