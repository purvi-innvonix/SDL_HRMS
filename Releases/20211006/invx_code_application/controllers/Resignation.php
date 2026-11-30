<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Resignation extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('letter');
		$this->load->model("user_m");
		$this->load->model("resignation_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		if (!($this->auth->is_privileged($this->resignation_m->cnt["privilege_key"], $this->resignation_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }
    
    //Resignation employee list
	public function index() {
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["resignation_user_list"] = $this->resignation_m->index();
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
		$this->load->vars("active_menu_key", "cnt_25_1");

		$data['output_data'] = $output_data;
		$data['main_content'] = "resignation/index";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function resign_filter_data() {
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$resign_status_list = $this->config->item("resignation_status");
		$approved_key = $resign_status_list[0]['key'];
		$approved_value = $resign_status_list[0]['value'];
		$reject_key = $resign_status_list[1]['key'];
		$reject_value = $resign_status_list[1]['value'];
		$applied_key = $resign_status_list[2]['key'];
		$applied_value = $resign_status_list[2]['value'];
		$withdrawal_key = $resign_status_list[3]['key'];
		$withdrawal_value = $resign_status_list[3]['value'];
		$left_without_notice_key = $resign_status_list[4]['key'];
		$left_without_notice_value = $resign_status_list[4]['value'];
		$laid_off_key = $resign_status_list[5]['key'];
		$laid_off_value = $resign_status_list[5]['value'];
		$left_key = $resign_status_list[6]['key'];
		$left_value = $resign_status_list[6]['value'];
		$status_array = array($approved_key, $reject_key, $withdrawal_key, $left_key);

		$list = $this->resignation_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$row = array();
			$disp_resign_date = $resign_id = $app_resign_reason = $app_resign_date = $app_resign_approve_date = $app_resign_approve_last_notice_date = $app_resign_last_working_date = $uacc_id = $created_date = $disp_resign_reason = NULL;
			$resign_id = $value->id;
			$uacc_id = $value->uacc_id;
			$first_name = $value->first_name;
			$last_name = $value->last_name;
			$full_name = ucfirst($first_name)." ".ucfirst($last_name);
			$app_resign_reason = $value->uacc_ext_resign_reason;
			$resign_status = $value->uacc_ext_resig_status;
			$app_resign_date = $value->resign_ext_resignation_date;
			$app_resign_approve_date = $value->uacc_ext_resig_approved_date; //Resign approve date
			$app_resign_approve_last_notice_date = $value->uacc_ext_resig_approve_notice_last_date; //Resign approve notice date
			$app_resign_last_working_date = $value->uacc_ext_last_date; //last working day date
			$created_date = $value->created_date;
			$disp_resign_reason = "NA";

			if($app_resign_reason){
				$resi_reason_list = $this->config->item("resign_leaving_reason");   
				foreach ($resi_reason_list as $desg_key => $desg_value) {
					if (isset($app_resign_reason) && intval($app_resign_reason) == intval($desg_value['key'])) {
						$disp_resign_reason = $desg_value['value'];
					}
				}
			}

			if($resign_status){  
				foreach ($resign_status_list as $desg_key => $desg_value) {
				   if (isset($resign_status) && intval($resign_status) == intval($desg_value['key'])) {
					  $resignation_tble_status = $desg_value['value'];
					  if (in_array($resign_status, $status_array)){
						$redirect_resign_status = 2;
					  }elseif($resign_status == $applied_key){
						$redirect_resign_status = 1;
					  }elseif($resign_status == $left_without_notice_key){
						$redirect_resign_status = 3;
					  }elseif($resign_status == $laid_off_key){
						$redirect_resign_status = 4;
					  }else{
						$redirect_resign_status = NULL;
					  }
				   }
				}
			}else{
				$resignation_tble_status = NULL;
			}

			if($app_resign_date){
				$data_is_resign = true;
				$app_resign_date = strtotime($app_resign_date);
				$disp_resign_date = date("d-M-Y", $app_resign_date);
			}

			if($app_resign_approve_date){ //resign approve date
				$app_resign_app_date = strtotime($app_resign_approve_date);
				$app_resign_approve_date = date("d-M-Y", $app_resign_app_date);
			}

			if($app_resign_approve_last_notice_date){ //resign approve last notice date
				$app_resign_last_day_date = strtotime($app_resign_approve_last_notice_date);
				$app_resign_approve_last_notice_date = date("d-M-Y", $app_resign_last_day_date);
			}

			if($app_resign_last_working_date){ //resign approve last working date
				$app_resign_last_work_day_date = strtotime($app_resign_last_working_date);
				$app_resign_last_working_date = date("d-M-Y", $app_resign_last_work_day_date);
			}

			$row[] = "<span class='resign_user_td' redirect-data-status='".$redirect_resign_status."' resign-id='".$resign_id."' data-id='".$uacc_id."'>".$full_name."</span>";
			$row[] = $disp_resign_date;
			$row[] = $disp_resign_reason;
			$row[] = $app_resign_approve_date; //resign approve date
			$row[] = $app_resign_approve_last_notice_date; //resign approve last notice date
			$row[] = $app_resign_last_working_date;  //resign approve last working date
			$row[] = $resignation_tble_status;
			$row[] = $created_date;
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->resignation_m->count_all(),
			"recordsFiltered" => $this->resignation_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	public function load_resign_form(){
		$resignation_details = array();
		$this->load->model("user_m");
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_25_1"]['childs']['cnt_25_3'];
		$is_admin = $this->auth->is_admin();
		$is_approver = TRUE;
		
		if($_POST['resign_data_pass']){
			$post_data = $_POST['resign_data_pass'];
			$resign_get_para = $post_data['resign_get_para'];
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $resign_get_para == "approve_resig_btn_click" ) {
				//$resign_get_para = $post_data['resign_get_para'];
				$user_id = $post_data['user_id'];
				
				if(isset($post_data['resign_id']) && !empty($post_data['resign_id'])){
					$resign_id = $post_data['resign_id'];
					$resignation_details = $this->resignation_m->get_resignation_details($resign_id);
					$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
					$reasonGroup = json_decode($reasonGroup);
					$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
					$subReasonGroup = json_decode($subReasonGroup);
					$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
					$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
				}

				$profile_data = array(
					"user_accounts" => get_user_profile($user_id),
					"uacc_group" => $this->auth_m->get_user_groups($user_id),
					"probation_leave" => get_probation_leave($user_id),
					"resignation_details" => $resignation_details,
				);
				$output_data["cnt_settings"] = array(
					"cnt" => $cnt,
					"cnt_child" => $cnt_child,
					"cnt_key" => $cnt_key,
					"child" => $child,
				);

				$output_data['resign_approver'] = $is_approver;
				$output_data['resignation_user_list'] = $this->resignation_m->index();
				$output_data['resign_data'] = $_POST['resign_data_pass'];
				$output_data['profile_data'] = $profile_data;
				$output_data['reasonsList'] = $reasonsList;
			    $output_data['subReasonsList'] = $subReasonsList;
				$output_data['emp_edit'] = FALSE;
				$this->load->view('user/resign_form', $output_data);
			}else {
				$message = $this->config->item("access_right_msg");
			}
		}else{
			$this->auth->set_error_message("Invalid url");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function load_exit_interview_form(){
		$output_data = array();
		$uacc_id = trim($this->input->post("uacc_id"));
		$resign_id = trim($this->input->post("resign_id"));
		if($uacc_id && $resign_id){
			$resignation_details = $this->resignation_m->get_resignation_details($resign_id);
			$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
			$reasonGroup = json_decode($reasonGroup);
			$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
			$subReasonGroup = json_decode($subReasonGroup);
			$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
			$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);

			$output_data['user_accounts'] = get_user_profile($uacc_id);
			$output_data['resignation_details'] = $resignation_details;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
			$this->load->view('user/exit_interview_form', $output_data);
		}
	}

	/**
	 * Insert resignation form and send email
	 */
	public function resign_form_insert(){
		$this->load->model("user_m");
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_25_1"]['childs']['cnt_25_3'];
		$is_admin = $this->auth->is_admin();
		//$current_user_id = $this->user_m->current_user['uacc_id'];
		$message = NULL;
		$get_response = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) && !empty($_POST) && !empty($_POST['user_id'])) {
					$uacc_id = $_POST['user_id'];

					if((isset($_POST['app_reject_form']) && !empty($_POST['app_reject_form']))){
						$validation_rules = array(
							array('field' => 'resign_id', 'label' => 'resignation id', 'rules' => 'trim|required|numeric'),
							array('field' => 'resign_status', 'label' => 'resignation status', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_approve_reject_comment', 'label' => 'status message', 'rules' => 'trim|required'),
						);
						if(isset($_POST['resign_status']) && ($_POST['resign_status'] == 1)  ){
							array_push($validation_rules, array('field' => 'resign_notice_approve_date', 'label' => 'resignation notice period date', 'rules' => 'trim|required'));
						}
					}elseif(isset($_POST['checklist_step_form']) && !empty($_POST['checklist_step_form'])){
						$validation_rules = array(
							array('field' => 'add_all_pass', 'label' => 'Add all password', 'rules' => 'trim|required'),
							//array('field' => 'add_all_pass_date', 'label' => 'Add all password date', 'rules' => 'trim|required'),
							array('field' => 'remove_server_access', 'label' => 'Remove server access', 'rules' => 'trim|required'),
							//array('field' => 'remove_server_access_date', 'label' => 'Remove server access date', 'rules' => 'trim|required'),
							array('field' => 'committed_in_git', 'label' => 'committed in git', 'rules' => 'trim|required'),
							//array('field' => 'committed_in_git_date', 'label' => 'committed in git date', 'rules' => 'trim|required'),
							array('field' => 'punch_card_return', 'label' => 'punch card return', 'rules' => 'trim|required'),
							//array('field' => 'punch_card_return_date', 'label' => 'punch card return date', 'rules' => 'trim|required'),
							array('field' => 'all_hardware_return', 'label' => 'all hardware return', 'rules' => 'trim|required'),
							//array('field' => 'all_hardware_return_date', 'label' => 'all hardware return date', 'rules' => 'trim|required'),
							array('field' => 'resign_id', 'label' => 'resign id', 'rules' => 'trim|required'),
						);

						if(($_POST['add_all_pass'] == 1)){
							array_push($validation_rules, array('field' => 'add_all_pass_date', 'label' => 'Add all password date', 'rules' => 'trim|required'));
						}
						if(($_POST['remove_server_access'] == 1)){
							array_push($validation_rules, array('field' => 'remove_server_access_date', 'label' => 'Remove server access date', 'rules' => 'trim|required'));
						}
						if(($_POST['committed_in_git'] == 1)){
							array_push($validation_rules, array('field' => 'committed_in_git_date', 'label' => 'committed in git date', 'rules' => 'trim|required'));
						}
						if(($_POST['punch_card_return'] == 1)){
							array_push($validation_rules, array('field' => 'punch_card_return_date', 'label' => 'punch card return date', 'rules' => 'trim|required'));
						}
						if(($_POST['all_hardware_return'] == 1)){
							array_push($validation_rules, array('field' => 'all_hardware_return_date', 'label' => 'all hardware return date', 'rules' => 'trim|required'));
						}

					}elseif(isset($_POST['finalgoodbye_step_form']) && !empty($_POST['finalgoodbye_step_form'])){
						$validation_rules = array(
							array('field' => 'user_id', 'label' => 'User id', 'rules' => 'trim|required'),
							array('field' => 'resign_id', 'label' => 'Resign id', 'rules' => 'trim|required'),
							array('field' => 'document_list', 'label' => 'description', 'rules' => 'trim|required'),
							//array('field' => 'experience_letter_temp', 'label' => 'experience letter template', 'rules' => 'trim|required'),
							//array('field' => 'experience_to_date_letter', 'label' => 'experience letter date', 'rules' => 'trim|required'),
							//array('field' => 'relieving_letter_temp', 'label' => 'relieving letter template', 'rules' => 'trim|required'),
							//array('field' => 'relieving_to_date_letter', 'label' => 'relieving letter date', 'rules' => 'trim|required'),
						);

						if(isset($_POST['leave_taken']) && ($_POST['leave_taken'] == 1)){
							array_push($validation_rules, array('field' => 'final_leave_no_days', 'label' => 'no of days', 'rules' => 'trim|required'));
							array_push($validation_rules, array('field' => 'extended_notice_period_date', 'label' => 'extended notice period date', 'rules' => 'trim|required'));
						}

						if(isset($_POST['uacc_ext_last_date'])){
							array_push($validation_rules, array('field' => 'uacc_ext_last_date', 'label' => 'last date', 'rules' => 'trim|required'));
						}

					}elseif(isset($_POST['without_notice_form']) && !empty($_POST['without_notice_form'])){
						$validation_rules = array(
							array('field' => 'without_status', 'label' => 'resignation status', 'rules' => 'trim|required|numeric'),
							array('field' => 'user_id', 'label' => 'User id', 'rules' => 'trim|required|numeric'),
							array('field' => 'stop_coming_date', 'label' => 'stop coming date', 'rules' => 'trim|required'),
							array('field' => 'uacc_ext_without_notice_comment', 'label' => 'message', 'rules' => 'trim|required'),
						);
					}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
						$validation_rules = array(
							array('field' => 'user_id', 'label' => 'User id', 'rules' => 'trim|required|numeric'),
							array('field' => 'resign_id', 'label' => 'Resign id', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_treat', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rejoin_organization', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'regarding_appreciation', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rate_challenges_satisfaction_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_authority_commensurate', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_recognition_respect', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_opportunity_growth', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_compensation_to_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_quality_superior', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_employee_welfare', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_training_policy', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_emp_decision_making', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_culture', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'openness_trust', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'working_conditions', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'communication_process', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'team_work', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'hr_personal_policies', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'freedom_work_creatively', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'emp_encourage_respo', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'support_from_peers', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
						);
						if($_POST['rate_challenges_satisfaction_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_challenges_satisfaction_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_authority_commensurate'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_authority_commensurate_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_opportunity_growth'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_opportunity_growth_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_compensation_to_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_compensation_to_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_quality_superior'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_quality_superior_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_employee_welfare'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_employee_welfare_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_training_policy'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_training_policy_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_emp_decision_making'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_emp_decision_making_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['organization_culture'] == intval(4)){
							array_push($validation_rules, array('field' => 'organization_culture_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['openness_trust'] == intval(4)){
							array_push($validation_rules, array('field' => 'openness_trust_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['working_conditions'] == intval(4)){
							array_push($validation_rules, array('field' => 'working_conditions_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['communication_process'] == intval(4)){
							array_push($validation_rules, array('field' => 'communication_process_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['team_work'] == intval(4)){
							array_push($validation_rules, array('field' => 'team_work_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['hr_personal_policies'] == intval(4)){
							array_push($validation_rules, array('field' => 'hr_personal_policies_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['freedom_work_creatively'] == intval(4)){
							array_push($validation_rules, array('field' => 'freedom_work_creatively_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['emp_encourage_respo'] == intval(4)){
							array_push($validation_rules, array('field' => 'emp_encourage_respo_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['support_from_peers'] == intval(4)){
							array_push($validation_rules, array('field' => 'support_from_peers_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if($_POST['resign_status'] == 1){
							$status = "approved";
						}else{
							$status = "rejected";
						}	
						
						$get_response = $this->user_m->resign_form_insert($uacc_id);
						if ($get_response) {
							$is_success = TRUE;
							if($_POST['app_reject_form']){
								$message = "Resignation status has been ".$status;
							}elseif($_POST['checklist_step_form']){
								$message = "Checklist step data has been inserted successfully";
							}elseif($_POST['finalgoodbye_step_form']){
								$experience_letter_temp = trim($this->input->post("experience_letter_temp"));
								$experience_to_date_letter = trim($this->input->post("experience_to_date_letter"));
								$relieving_letter_temp = trim($this->input->post("relieving_letter_temp"));
								$relieving_to_date_letter = trim($this->input->post("relieving_to_date_letter"));
								$experience_res = $this->experience_letter_generate($uacc_id, $experience_letter_temp, $experience_to_date_letter);

								$relieving_res = $this->relieving_letter_generate($uacc_id, $relieving_letter_temp, $relieving_to_date_letter);

								if($experience_res['is_success'] && $relieving_res['is_success']){
									$message = "Resignation form completed successfully, Experience and relieving letter generated successfully";
								}else if(!$experience_res['is_success'] || !$relieving_res['is_success']){
									$message = "Resignation form completed successfully, but experience and relieving letter not generated";
								}

							}elseif($_POST['without_notice_form']){
								$message = "Data has been successfully inserted";
							}elseif($_POST['is_exit_form']){
								$uacc_id = $_POST['user_id'];
								$resign_id = $_POST['resign_id'];
								$getPdfGenerateData = $this->getResignationDetails($uacc_id, $resign_id);
								if($getPdfGenerateData){
									if($this->user_m->generateExitPdfFile($getPdfGenerateData)){
										$message = "Data successfully addded";
									}else{
										$is_success = FALSE;
										$message = $this->auth->set_error_message("Error while generating pdf file");
									}
								}else{
									$is_success = FALSE;
									$message = $this->auth->set_error_message("Data not found for generating pdf file");
								}
							}
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message = "Required paramater not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $get_response));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**
	 * Get left user leave data
	 */
	function get_leave_left_user(){
		$message = NULL;
		$get_response = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$uacc_id = $_POST['user_id'];
			$resign_id = $_POST['resign_id'];
			//get user leave data for last step final good bye
			$user_leave_no = "";
			$leave_extended_date = "";
			//Get User Leave apply, count all user leave after resignation
			$get_user_leave = get_resignation_user_leave($uacc_id);
			if($get_user_leave){
				$user_leave_no = $get_user_leave->total_leave;
				if($user_leave_no){
					$round_user_leave_no = round($user_leave_no);

					$this->db->select("t1.uacc_ext_resig_approve_notice_last_date");
					$this->db->from("resignation_master t1");
					$this->db->where('t1.id', $resign_id);
					$sql_query_set = $this->db->get();
					if ($sql_query_set->num_rows() > 0) {
						$return_data = $sql_query_set->row();
						$leave_resign_notice_last_date = $return_data->uacc_ext_resig_approve_notice_last_date;

						if($leave_resign_notice_last_date){
							$temp_generate_start_date = DateTime::createFromFormat('Y-m-d', $leave_resign_notice_last_date);
							$generate_m = $temp_generate_start_date->format("m");
							$generate_y = $temp_generate_start_date->format("Y");
							$pass_data = $generate_m."-".$generate_y;
							$for_next_month = $generate_y."-".$generate_m."-01";
					
							$dt = strtotime($for_next_month);
							$next_month_pass = date("m-Y", strtotime("+1 month", $dt));
					
							$working_days = get_working_days($pass_data);
							$next_month_working_days = get_working_days($next_month_pass);
							$merge_month = array_merge($working_days,$next_month_working_days);
							$key = array_search($leave_resign_notice_last_date, $merge_month);
							$get_specific_key = ($key+$round_user_leave_no);
							$leave_extended_date = $merge_month[$get_specific_key];
						}
					}	
				}
			}
			$this->auth->clear_messages();
			$get_response = array("user_leave_no" => $user_leave_no,"leave_extended_date" => $leave_extended_date, "resign_id" => $resign_id);
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $get_response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	public function activate_exit_form(){
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$get_response = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$resign_id = trim($this->input->post("resign_id"));
				if(is_numeric($resign_id)){
					if($this->resignation_m->activate_exit_form($resign_id)){
						$is_success = TRUE;
						$message = "Exit form activated successfully";
					}else{
						$message = $this->config->item("Error while activating exit form");		
					}
				}else{
					$message = $this->config->item("Data requested not found");	
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $get_response));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Get data of require load page
	public function getResignationDetails($uacc_id, $resign_id){
		$output_data = array();
		if($uacc_id && $resign_id){
			$resignation_details = $this->resignation_m->get_resignation_details($resign_id);
			$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
			$reasonGroup = json_decode($reasonGroup);
			$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
			$subReasonGroup = json_decode($subReasonGroup);
			$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
			$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
			$output_data['user_accounts'] = get_user_profile($uacc_id);
			$output_data['resignation_details'] = $resignation_details;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
		}
		return $output_data;
	}

	function get_aws_file_new($base_folder = NULL, $applicant_folder = NULL, $applicant_file = NULL){
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			if(isset($_SERVER['HTTP_REFERER'])){
				$s3_file = $base_folder."/".$applicant_folder."/".$applicant_file;
				$object = $this->s3_upload->get_file($s3_file);
				header('Content-Type: */*');
				echo $object->body;exit;
			}else{
				$this->auth->set_error_message("You can't access link directly");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate experience letter
	public function experience_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL){
		$output_data = array();
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->experience_letter_key;
				$pdf_para = "experience-letter";
				$pdf_letterhead_para = "experience-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = "Experience letter generated successfully";
										}else{
											$message = "Error while update experience letter details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = "Experience letter generated successfully";
										}else{
											$message = "Error while insert experience letter details";
										}
									}
								}else{
									$message = $this->auth->set_error_message("Experience letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("Experience pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("Experience letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Generate experience letter
	public function relieving_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL){
		$output_data = array();
		$cnt = $this->resignation_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->relieving_letter_key;
				$pdf_para = "relieving-letter";
				$pdf_letterhead_para = "relieving-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = "Relieving letter generated successfully";
										}else{
											$message = "Error while update relieving letter details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = "Relieving letter generated successfully";
										}else{
											$message = "Error while insert relieving letter details";
										}
									}
								}else{
									$message = $this->auth->set_error_message("Relieving letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("Relieving pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("Relieving letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Temporery function for Updating Resignation date
	function update_resign_date(){
		$returnData = array();
		$getUData = array();
		$getResignArray = array();
		$this->db->select("t2.uacc_id, t1.emp_leaving_date, t1.uacc_ext_resignation_date, CONCAT(`t2`.`first_name`, ' ',`t2`.`last_name`) as Employee");
		$this->db->from("user_accounts_extrainfo t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t1.emp_leaving_date IS NOT NULL', null, false);
		$this->db->where('t1.uacc_ext_resignation_date IS NULL', NULL, FALSE);
		$sql_query_set = $this->db->get();
		//print_r($this->db->last_query());echo "<br/>";
		if ($sql_query_set->num_rows() > 0) {
			$getUserData = $sql_query_set->result_array();
			if($getUserData){
				foreach ($getUserData as $key => $value) {
					$getLeavingDate = $createResignationDate = $userId = NULL;
					$getLeavingDate = $value['emp_leaving_date'];
					$userId = $value['uacc_id'];
					$createResignationDate = date('Y-m-d', strtotime($getLeavingDate. ' -2 months')); 
					$getUData[] = array(
						'uacc_id' => $userId,
						'uacc_ext_resignation_date' => $createResignationDate,
					);
					if(!empty($getUData)){
						$this->db->update_batch('user_accounts_extrainfo', $getUData,'uacc_id');
					}
					echo $value['uacc_id']." " .$value['Employee']." <br/>";
				}
				echo "---------- Based On Leaving Date<br/>";
			}
		}

		$this->db->select("t2.uacc_id,t1.resign_ext_resignation_date, t3.uacc_ext_resignation_date, CONCAT(`t2`.`first_name`, ' ',`t2`.`last_name`) as Employee");
		$this->db->distinct('t1.uacc_id');
		$this->db->from("resignation_master t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner");
		$this->db->where('t3.uacc_ext_resignation_date IS NULL', NULL, FALSE);
		$this->db->where('t1.is_delete',FALSE);
		$sqlData = $this->db->get();
		//print_r($this->db->last_query());echo "<br/>";
		if ($sqlData->num_rows() > 0) {
			$getResignData = $sqlData->result_array();
			if($getResignData){
				foreach ($getResignData as $key => $val) {
					$getResignationDate = $userResignId = NULL;
					$getResignationDate = $val['resign_ext_resignation_date'];
					$userResignId = $val['uacc_id'];
					$getResignArray[] = array(
						'uacc_id' => $userResignId,
						'uacc_ext_resignation_date' => $getResignationDate,
					);
					if(!empty($getResignArray)){
						$this->db->update_batch('user_accounts_extrainfo', $getResignArray,'uacc_id');
					}
					echo $val['uacc_id']." " . $val['Employee']." <br/>";
				}
				echo "----------Based on Resignation Date<br/>";
			}
		}


	}
}