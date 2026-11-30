<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Feedback extends My_CI_controller {
	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->driver('cache');
		$this->load->model("candidate/feedback_m");
		$this->load->model("candidate/candidate_m");
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$this->applicant_folder_name = "applicants/";

		if (!($this->auth->is_privileged($this->feedback_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {

		$cnt = $this->feedback_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if (isset($_GET['round'])) {
			$round = $_GET['round'];
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		// $child = $this->candidate_m->child["cnt_1_2"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
			//echo "<pre>"; print_r($_SESSION['user_session']['user_id']);  exit;
			//$where_in = array('1','2','3','5');
			$user_id = null;
			$is_admin = $this->auth->is_admin();
			if (!$is_admin) {
				$user_id = $_SESSION['user_session']['user_id'];
			}
			$where_in = array('3');
			$output_data["get_candidate_data"] = $this->feedback_m->get_candidate_data_forFeedback_tech($user_id, $where_in);
			$output_data["get_candidate_data_prac"] = $this->feedback_m->get_candidate_data_forFeedback_prac($user_id, $where_in);
			$output_data["all_candidate_data"] = array_merge($output_data["get_candidate_data"],$output_data["get_candidate_data_prac"]);

			$this->load->vars("active_menu_key", $cnt_key);
			$output_data['round'] = $round;
			$data['output_data'] = $output_data;
			$data['main_content'] = "feedback/index";
			$data['page_title'] = ucwords($this->feedback_m->cnt["full_title"]);
			$this->load->view('templates/template', $data);

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put_feedback($id = NULL, $round = NULL) {
		$cnt = $this->feedback_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->candidate_m->is_exits($id)) {
					$this->auth->set_error_message("Request candidate has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->feedback_m->cnt["url"]);
				}
				$allow_access_candidate = $this->feedback_m->allow_access_candidate($id);
				if($allow_access_candidate || $is_admin){
				}else{
					$this->auth->set_error_message($this->config->item("access_right_msg"));
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				}
			} else {
				$this->auth->set_error_message("Request candidate has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->feedback_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cfbk_basic_skill', 'label' => 'Basic Skill', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_technical_skill', 'label' => 'Technical Skill', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_knowledge_deepness', 'label' => 'Knowledge Deepness', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_representation_skill', 'label' => 'Representation Skill', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_overall_skill', 'label' => 'Overall Skill', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_relevent_work_exp', 'label' => 'Relevent Work Exp.', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_communication_skill', 'label' => 'Communication Skill', 'rules' => 'trim|required|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_comment', 'label' => 'Feedback Comment', 'rules' => 'trim'),
						array('field' => 'cfbk_is_technical', 'label' => 'technical round clear', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_is_practical', 'label' => 'practical round clear', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->feedback_m->put_feedback($id)) {
							$this->auth->set_status_message("Applicant interview information has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							//redirect(base_url() . "candidate/feedback/?round=" . $round);
							redirect(base_url() . "candidate/feedback/");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->candidate_m->get_candidate_data($id);

			/*Start code for check candiadte id is employee or Not*/
			//$id = 310;
				$output_data["can_is_emp"] = $this->candidate_m->can_is_employee($id);		
			/*End code*/

			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request candidate information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->feedback_m->cnt["url"]);
			}
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$practical_task_list = $this->candidate_m->practical_task_list();
			$data['practical_task_list'] = $practical_task_list;
			$this->load->vars("active_menu_key", $cnt_key);
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();
			$output_data['round'] = $round;
			$data['output_data'] = $output_data;
			$data['main_content'] = "feedback/put_feedback";
			$data['page_title'] = "Update " . ucwords($child["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	function maximumCheck($num) {
		if ($num > 10 || $num < 0) {
			$this->form_validation->set_message(
				'maximumCheck',
				'The {field} field must be less than 10'
			);
			return FALSE;
		} else {
			return TRUE;
		}
	}

	/*Start code for Update Technical details in step- 3 Practical*/
	public function update_tech_step_details() {
		//$resultdata = "";
		if ($this->input->is_ajax_request()) {
			$is_admin = $this->auth->is_admin();
			$cand_id = $_POST['show_result_id'];
			$user_data = array(
				"cfbk_is_technical" => $_POST['cfbk_is_technical'],
				'cfbk_basic_skill' => $_POST['cfbk_basic_skill'],
				'cfbk_technical_skill' => $_POST['cfbk_technical_skill'],
				'cfbk_knowledge_deepness' => $_POST['cfbk_knowledge_deepness'],
				'cfbk_overall_skill' => $_POST['cfbk_overall_skill'],
				'cfbk_representation_skill' => $_POST['cfbk_representation_skill'],
				'cfbk_comment' => $_POST['cfbk_comment']
			);
			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];
			
			$can_status = $this->feedback_m->candi_check_can_status($cand_id);
			$tech_assign_user = $can_status->cand_taken_by;
			if($tech_assign_user == $current_user || $is_admin){
			}else{
				$is_success = "not-allow";
				echo $is_success;
				return $is_success;exit;
			}

				if($can_status->cfbk_is_technical == intval(1)){
					$resultdata = $this->feedback_m->update_tech_step_details($cand_id, $user_data, $current_user);
					$can_status = $this->feedback_m->candi_check_can_status($cand_id);
				}

			$can_tech_status = $can_status->cfbk_is_technical;
			$cfbk_is_practical = $can_status->cfbk_is_practical;
			$cfbk_is_practical_time = $can_status->cfbk_is_practical_time;
			$cfbk_need_practical = $can_status->cfbk_need_practical;

			if($can_tech_status == 3){
				if( ($cfbk_is_practical == 6 && isset($cfbk_is_practical_time)) && !empty($cfbk_is_practical_time) && $cfbk_need_practical == 1 ){
					$is_success = true;
				}else if(($cfbk_need_practical == 0 && $cfbk_is_practical == 3 )){
					$is_success = "no_need";
				}else if(($cfbk_is_practical == 3 || $cfbk_is_practical == 2 || $cfbk_is_practical == 5) && isset($cfbk_is_practical_time) && !empty($cfbk_is_practical_time)){
					$is_success = true;
				}else{
					$is_success = "not";
				}
			}else{
				$is_success = false;
			}

			/*if($can_status->cfbk_is_technical == 3){
				$is_success = true; 
			}else{
				$is_success = false; 
			}*/
			echo $is_success;
			return $is_success;exit;
		}
	}
	/*Start code for Update practical details in step- 4 Practical*/
	public function update_practical_step_details() {
		//$resultdata = "";
		if ($this->input->is_ajax_request()) {
			$is_admin = $this->auth->is_admin();
			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];

			$cand_id = $_POST['show_result_id'];
			$cfbk_is_practical = $_POST['cfbk_is_practical'];
			$cfbk_is_practical_task = $_POST['cfbk_is_practical_task'];
			$cfbk_practical_complete_status = $_POST['cfbk_practical_complete_status'];
			$cfbk_practical_coding_std = $_POST['cfbk_practical_coding_std'];
			$cfbk_practical_time_taken = $_POST['cfbk_practical_time_taken'];
			$cfbk_practical_comment = $_POST['cfbk_practical_comment'];

			$user_data = array(
					'cfbk_is_practical_task' => $cfbk_is_practical_task,
					'cfbk_is_practical' => $cfbk_is_practical,
					'cfbk_practical_complete_status' => $cfbk_practical_complete_status,
					'cfbk_practical_coding_std' => $cfbk_practical_coding_std,
					'cfbk_practical_time_taken' => $cfbk_practical_time_taken,
					'cfbk_practical_comment' => $cfbk_practical_comment,
				);
			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];

			$can_status = $this->feedback_m->candi_check_can_status($cand_id);
			$prac_assign_user = $can_status->practical_taken_by;
			if($prac_assign_user == $current_user || $is_admin){
			}else{
				$is_success = "not-allow";
				echo $is_success;
				return $is_success;exit;
			}

			if($can_status->cfbk_is_practical == intval(1) || $can_status->cfbk_is_practical == intval(6)){
				$resultdata = $this->feedback_m->update_practical_step_details($cand_id, $user_data, $current_user);
				$can_status = $this->feedback_m->candi_check_can_status($cand_id);
			}
			$is_success = true;
			echo $is_success;
			return $is_success;
		}
	}
	//End code

	/**
	*get file from s3 bucket by passing name 
	*/
	function get_aws_file($base_folder = NULL, $applicant_folder = NULL, $applicant_file = NULL){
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
	}
}
?>