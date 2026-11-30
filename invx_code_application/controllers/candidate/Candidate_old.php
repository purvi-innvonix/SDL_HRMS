<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Candidate extends My_CI_controller {
	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('letter');
		$this->load->driver('cache');
		$this->load->model("candidate/candidate_m");
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$this->load->library('pagination');

		$s3_config = $this->config->item('s3');

		if (!($this->auth->is_privileged($this->candidate_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->candidate_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		// $child = $this->candidate_m->child["cnt_1_2"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {

			/*  //Just comment added 02/12/2021  
			if (isset($_GET['apply_for']) && !empty($_GET['apply_for'])) {
				$apply_for = $_GET['apply_for'];
			}

			if (isset($_GET['round']) && !empty($_GET['round'])) {
				$round = $_GET['round'];
			}

			if (isset($_GET['assigned_to']) && !empty($_GET['assigned_to'])) {
				$assigned_to = $_GET['assigned_to'];
			}

			if (isset($_GET['req_view_from_date']) && !empty($_GET['req_view_from_date'])) {
				$req_view_from_date = $_GET['req_view_from_date'];
				$req_view_from_date = date("Y-m-d",strtotime($req_view_from_date));
			} else {
				//$req_view_from_date = $prev_date;
			}

			if (isset($_GET['req_view_to_date']) && !empty($_GET['req_view_to_date'])) {
				$req_view_to_date = $_GET['req_view_to_date'];
				$req_view_to_date = date("Y-m-d",strtotime($req_view_to_date));
			} else {
				//$req_view_to_date = $prev_date;
			}  //Just comment added 02/12/2021  */		
		
			//this all function send data in filter dropdown
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();
			
			/* $output_data["get_candidate_data"] = $this->candidate_m->get_candidate_data(NULL,array(),$apply_for, $round, $assigned_to, $req_view_from_date, $req_view_to_date);
			
			$ids = array('2', '3', '4', '5');
			$output_data["get_candidate_data_written"] = $this->candidate_m->get_candidate_data_filtered_written('t2.cfbk_is_written', $ids);

			$output_data["get_candidate_data_technical"] = $this->candidate_m->get_candidate_data_filtered('t2.cfbk_is_written', '3');
			$output_data["get_candidate_data_practical"] = $this->candidate_m->get_candidate_data_filtered('t2.cfbk_is_technical', '3');
			$output_data["get_candidate_data_hr"] = $this->candidate_m->get_candidate_data_filtered('t2.cfbk_is_practical', '3'); 
			//Just comment added 02/12/2021 */

			//End this comment
            // $condition = $this->input->get();
			// echo print_r($condition);
			// die;

			$data['base_url'] = base_url('candidate/candidate/index');

			$page_no = $this->input->get('page_no') ? $this->input->get('page_no') : 1;
			$per_page = $this->input->get('per_page') ? $this->input->get('per_page') : 50;
			$start_value = ($page_no - 1) * $per_page;
			$list = $this->candidate_m->get_datatables($per_page, $start_value);

			$list_count = count($list);
			$data['total_entries'] = $this->candidate_m->count_filtered();
			$data['per_page'] = $per_page;
			$data['page_no'] = $page_no;
			$data['page_record_count'] = $list_count;
			$data['start_value']= $start_value;
			$data['get_candidate_data'] = $list;

			$this->load->vars("active_menu_key", $cnt_key);
			$this->load->model("salary/classes_m");
			$data['get_classes_list'] = $this->classes_m->index();
			$data['offer_letter_templates_list'] = $this->candidate_m->offer_letter_templates_list();
			$output_data['email_template_list'] = $this->candidate_m->get_email_template();
			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate/index";
			$data['page_title'] = ucwords($this->candidate_m->cnt["full_title"]);
			$this->load->view('templates/template', $data);

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function post() {
		$cnt = $this->candidate_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cand_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'cand_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'cand_marital_status', 'label' => 'Marital Status', 'rules' => 'trim|required'),
						array('field' => 'cand_address', 'label' => 'Address', 'rules' => 'trim|required'),
						array('field' => 'cand_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'cand_contact_no_1', 'label' => 'Contact Number', 'rules' => 'trim|numeric|min_length[8]|max_length[13]'),
						array('field' => 'cand_contact_no_2', 'label' => 'Alternate Number', 'rules' => 'trim|numeric|min_length[8]|max_length[13]'),
						array('field' => 'cand_dob', 'label' => 'Date Of Birth', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_applied_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_level', 'label' => 'Level', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_expectation', 'label' => 'Expectation', 'rules' => 'trim|required'),
						array('field' => 'cand_exp_year', 'label' => 'Experience Year', 'rules' => 'trim|numeric'),
						array('field' => 'cand_exp_month', 'label' => 'Experience Month', 'rules' => 'trim|numeric'),
						array('field' => 'cand_ctc', 'label' => 'CTC', 'rules' => 'trim'),
						array('field' => 'cand_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_interview_time', 'label' => 'Interview Time', 'rules' => 'trim|required'),
						array('field' => 'cand_taken_by', 'label' => 'Interview Taken By', 'rules' => 'trim|numeric'),
						array('field' => 'cand_comment', 'label' => 'comment', 'rules' => 'trim'),
						array('field' => 'cfbk_basic_skill', 'label' => 'Basic Skill', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_technical_skill', 'label' => 'Technical Skill', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_knowledge_deepness', 'label' => 'Knowledge Deepness', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_representation_skill', 'label' => 'Representation Skill', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_overall_skill', 'label' => 'Overall Skill', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_relevent_work_exp', 'label' => 'Relevent Work Exp.', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_communication_skill', 'label' => 'Communication Skill', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_comment', 'label' => 'Feedback Comment', 'rules' => 'trim'),
						array('field' => 'cfbk_is_technical', 'label' => 'technical round', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_is_practical', 'label' => 'practical round', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_is_hr', 'label' => 'hr round', 'rules' => 'trim|numeric'),
					);

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->candidate_m->post()) {
							$this->auth->set_status_message("Applicant interview information has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "candidate/candidate");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();
			//set null before
			$output_data['qualification'] = NULL;
			$output_data['work_experience'] = NULL;
			$update_data['cand_iswork_before'] = NULL;
			$data['update_data'] = NULL;
			///////
			$data['output_data'] = $output_data;
			//$data['main_content'] = "candidate_management/post_put";
			$data['main_content'] = "candidate/post_put";
			$data['page_title'] = "Add " . ucwords($this->candidate_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		$cnt = $this->candidate_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_1_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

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
					$this->auth->set_error_message("Request Applicant has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->candidate_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request Applicant has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->candidate_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cand_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'cand_middle_name', 'label' => 'Middle Name', 'rules' => 'trim'),
						array('field' => 'cand_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'cand_address', 'label' => 'Present Address', 'rules' => 'trim|required'),
						array('field' => 'cand_per_address', 'label' => 'Permanent Address', 'rules' => 'trim|required'),
						array('field' => 'cand_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'cand_contact_no_1', 'label' => 'Contact Number', 'rules' => 'trim|numeric|min_length[8]|max_length[13]'),
						array('field' => 'cand_contact_no_2', 'label' => 'Alternate Number', 'rules' => 'trim|numeric|min_length[8]|max_length[13]'),
						array('field' => 'cand_dob', 'label' => 'Date Of Birth', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_applied_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_level', 'label' => 'Level', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_expectation', 'label' => 'Expectation', 'rules' => 'trim|required'),
						array('field' => 'cand_exp_year', 'label' => 'Experience Year', 'rules' => 'trim|numeric'),
						array('field' => 'cand_exp_month', 'label' => 'Experience Month', 'rules' => 'trim|numeric'),
						array('field' => 'cand_ctc', 'label' => 'CTC', 'rules' => 'trim'),
						array('field' => 'cand_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_interview_time', 'label' => 'Interview Time', 'rules' => 'trim|required'),
						array('field' => 'cand_taken_by', 'label' => 'Interview Taken By', 'rules' => 'trim|numeric'),
						array('field' => 'cand_comment', 'label' => 'comment', 'rules' => 'trim'),
						array('field' => 'cfbk_basic_skill', 'label' => 'Basic Skill', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_technical_skill', 'label' => 'Technical Skill', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_knowledge_deepness', 'label' => 'Knowledge Deepness', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_representation_skill', 'label' => 'Representation Skill', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_overall_skill', 'label' => 'Overall Skill', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_relevent_work_exp', 'label' => 'Relevent Work Exp.', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_communication_skill', 'label' => 'Communication Skill', 'rules' => 'trim|numeric|callback_maximumCheck'),
						array('field' => 'cfbk_comment', 'label' => 'Feedback Comment', 'rules' => 'trim'),
						array('field' => 'cfbk_is_technical', 'label' => 'technical round', 'rules' => 'trim|numeric'),
						/*array('field' => 'cfbk_is_practical', 'label' => 'practical round', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_is_hr', 'label' => 'hr round', 'rules' => 'trim|numeric'),*/
					);
					 //echo "<pre>"; print_r($_POST); exit;
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->candidate_m->put($id)) {
							$this->auth->set_status_message("Applicant interview information has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "candidate/candidate");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}
			
			/*Start code for Candidate result get*/
			//$output_data["result_of_candidate"] = $this->candidate_m->result_of_candidate($id);
			/*End code*/
			$output_data["update_data"] = $this->candidate_m->get_candidate_data($id);
			$output_data["qualification"] = $this->candidate_m->get_candidate_qualification($id);
			$output_data["work_experience"] = $this->candidate_m->get_candidate_work_experience($id);
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request candidate information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->candidate_m->cnt["url"]);
			}
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();

		/*Start code for get question and answer*/
			$data = $this->get_question_ans_wizard($id);
			$practical_task_list = $this->candidate_m->practical_task_list();
			$check_cand_employee = $this->candidate_m->check_cand_as_employee($id);
			
			if(!empty($check_cand_employee)){
				$output_data['cand_as_employee'] = $check_cand_employee->uacc_id;
			}else{
				$output_data['cand_as_employee'] = "";
			}
		/*End code*/
			$this->load->vars("active_menu_key", $cnt_key);
			$this->load->model("salary/classes_m");
			$data['get_classes_list'] = $this->classes_m->index();
			$data['practical_task_list'] = $practical_task_list;
			$data['offer_letter_templates_list'] = $this->candidate_m->offer_letter_templates_list();
			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate/post_put";
			$data['page_title'] = "Update " . ucwords($this->candidate_m->cnt["short_title"]);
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

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function delete($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_4";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->candidate_m->is_exits($id)) {
						$message = "Applicant information has been not found";
					}
					if ($this->candidate_m->delete($id)) {
						$message = "Applicant information has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing Applicant";
					}
				} else {
					$message = "User has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function showresult() {
		if ($this->input->is_ajax_request()) {

			$id = $_POST['show_result_id'];
			$resultdata = $this->candidate_m->showresult($id);
			echo json_encode($resultdata[0]);
		}
	}

	public function showresult_save() {
		if ($this->input->is_ajax_request()) {

			$id = $_POST['show_result_id'];
			$cand_taken_by = $_POST['cand_taken_by'];

			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];
			if ($cand_taken_by == NULL) {
				//$cand_taken_by = $current_user;
			}

			$cfbk_is_written = $_POST['cfbk_is_written'];

			$resultdata = $this->candidate_m->showresult_save($id, $cand_taken_by, $cfbk_is_written);
			$this->session->set_userdata('active_tab', "written_cand");
			return $resultdata;
			//echo "data".$id."   ".$cand_taken_by."  ".$cfbk_is_written;
		}
	}

	public function takenby_update() {
		if ($this->input->is_ajax_request()) {

			$id = $_POST['show_result_id'];
			$cand_taken_by = $_POST['cand_taken_by'];
			$resultdata = $this->candidate_m->takenby_update($id, $cand_taken_by);
			$this->session->set_userdata('active_tab', "written_cand");
			return $resultdata;
			//echo "userid".$id."   takenBy".$cand_taken_by;
		}
	}

	public function check_question_exists($technology) {

		if (isset($technology) && !empty($technology)) {
			$this->db->from('questions_mstr');
			$this->db->where("technology", $technology);
			if ($this->db->count_all_results() < 1) {
				$this->form_validation->set_message('check_question_exists', "Exam subject which is select have no any question");
				return false;
			}
		}
		return true;
	}

	public function file_check($str) {
		$allowed_mime_type_arr = array('application/pdf', 'application/msword', 'application/vnd.ms-office', 'application/octet-stream', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/msword', 'application/x-zip', 'application/octet-stream');
		$this->load->helper('file');
		$mime = get_mime_by_extension($_FILES['cand_resume']['name']);
		if (isset($_FILES['cand_resume']['name']) && $_FILES['cand_resume']['name'] != "") {
			if (in_array($mime, $allowed_mime_type_arr)) {
				return true;
			} else {
				$this->form_validation->set_message('file_check', 'Please select only pdf,doc,docx file.');
				return false;
			}
		} else {
			//$this->form_validation->set_message('file_check', 'Please choose a file to upload.');
			return true;
		}
	}

	public function create_cand($wid = NULL) {
		$cnt = $this->candidate_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$web_applicant = array();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
			if (isset($wid) && !is_null($wid)) {
				//$this->db->select("t1.*,t1.canda_id,t1.canda_apply_for,concat(canda_first_name,' ',canda_last_name) as full_name");
				$this->db->select("t1.*,t1.canda_id,t1.canda_apply_for, t1.canda_first_name, t1.canda_last_name");
				$this->db->where('t1.canda_is_delete', FALSE);
				$this->db->where('t1.canda_id', $wid);
				$this->db->from('candidate_apply t1');
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$web_applicant = $sql_query->row();
				}
			}
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cand_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'cand_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'random_pwd', 'label' => 'Password'),
						array('field' => 'apply_for_list', 'label' => 'Position', 'rules' => 'trim|required|numeric'),
						array('field' => 'category_list', 'label' => 'Exam Subject', 'rules' => 'trim|numeric|callback_check_question_exists'),
						array('field' => 'aptitude_list', 'label' => 'Aptitude Type', 'rules' => 'trim|numeric'),
					);

					if (isset($_FILES['cand_resume']) && empty($_FILES['cand_resume']['name'])) {
						array_push($validation_rules, array('field' => 'cand_resume', 'label' => 'resume', 'rules' => 'callback_file_check|required'));
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if (isset($_FILES['cand_resume']) && !empty($_FILES['cand_resume']) && strlen($_FILES['cand_resume']['name']) > 0) {
							$_FILES['file']['name']     = $_FILES['cand_resume']['name']; 
							$_FILES['file']['type']     = $_FILES['cand_resume']['type']; 
							$_FILES['file']['tmp_name'] = $_FILES['cand_resume']['tmp_name']; 
							$_FILES['file']['error']     = $_FILES['cand_resume']['error']; 
							$_FILES['file']['size']     = $_FILES['cand_resume']['size'];

							$dir = dirname($_FILES["file"]["tmp_name"]);
							$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
							rename($_FILES["file"]["tmp_name"], $destination);
							$file = pathinfo($destination);
							$file_extension = $file['extension'];
							$folder_name = create_candidate_s3_folder($_POST['cand_first_name'],$_POST['cand_last_name'], $this->applicant_folder_name);
							$s3_file = create_candidate_s3_file($_POST['cand_first_name'],$_POST['cand_last_name'],$file_extension,"resume");
							$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							
							if($upload){
								$_POST['cand_aws_folder'] = $folder_name;
								$_POST['cand_resume'] = $s3_file;
							}else{
								$this->auth->set_error_message("File not upload");
								$is_register_error = true;
							}
						}

						if ($this->candidate_m->post_cand($web_applicant)) {
							$uname = get_uname_by_randompwd($_POST['random_pwd']);
							if (isset($web_applicant) && !empty($web_applicant)) {
								$this->db->where('canda_id', $wid);
								$this->db->update('candidate_apply', ['canda_added' => true]);
							}
							$this->auth->set_status_message("Applicant interview information has been added. <strong>Username: " . $uname[0]['cand_user_name'] . " Password: " . $_POST['random_pwd'] . "</strong>");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "candidate/candidate");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}

			}
			$output_data['web_applicant'] = $web_applicant;
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['category_list'] = get_specific_que_category(array(), true);
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();
			$output_data['category_list_apt'] = get_apt_que_category('Aptitude', true);
			//echo "<pre>"; print_r($output_data['category_list_apt']); exit;
			$data['output_data'] = $output_data;
			$this->load->vars("active_menu_key", $cnt_key);
			//$data['main_content'] = "candidate_management/post_put";
			$data['main_content'] = "candidate/create_cand";
			$data['page_title'] = "Add " . ucwords($this->candidate_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function admin_result($cand_id = NULL) {

		$question_list = get_question_by_candid($cand_id);
		$correct_ans[] = array();
		foreach ($question_list as $key => $value) {
			$this->db->where('question_id', $value['question_id']);
			$answer_list = $this->db->get('answers_mstr')->result_array();
			//echo $this->db->last_query();   die;
			$correct_ans[] = $answer_list;
		}

		$ans_options[] = array();
		foreach ($question_list as $key => $value) {
			$this->db->where('question_id', $value['question_id']);
			$answer_list = $this->db->get('options')->result_array();
			//echo $this->db->last_query();
			$ans_options[] = $answer_list;

		}

		$output_data['result_data'] = $this->candidate_m->getResultByCandid($cand_id);
		//echo "<pre>"; print_r($output_data['result_data']); die;

		$this->load->vars("active_menu_key", "cnt_1_1_1");
		$data['output_data'] = $output_data;
		$data['question_list'] = $question_list;
		$data['answer_list'] = $correct_ans;
		$data['option_list'] = $ans_options;
		$data['main_content'] = "candidate/admin_result";
		$data['page_title'] = "Result History";

		$this->load->view('templates/template', $data);

	}

	public function add_as_emp($id = NULL) {

		$output_data = get_candidate_data($id);
		// echo "<pre>";
		// print_r($output_data);die;

		$data['output_data'] = $output_data;
		$data['main_content'] = "user/newpost";
		$data['page_title'] = "Employee";

		$this->load->view('templates/template', $data);
	}

	public function add_practical_time() {
		if ($this->input->is_ajax_request()) {

			$id = $_POST['show_result_id'];
			$select_date = $_POST['select_date'];

			if ($select_date != "") {
				$select_date1 = DateTime::createFromFormat('m/d/Y H:i A', $select_date);
				$select_date = $select_date1->format("Y-m-d H:i:s");
			} else {
				$select_date = NULL;
			}

			$resultdata = $this->candidate_m->add_practical_time($id, $select_date);
			$this->session->set_userdata('active_tab', "tech_cand");
			return $resultdata;
			// echo "data  ".$id."   ".$select_date;
		}
	}

	public function add_tech_time() {
		if ($this->input->is_ajax_request()) {

			$id = $_POST['show_result_id'];
			$select_date = $_POST['select_date'];

			if ($select_date != "") {
				$select_date1 = DateTime::createFromFormat('d/m/Y g:i A', $select_date);
				$select_date = $select_date1->format("Y-m-d H:i:s");
			} else {
				$select_date = NULL;
			}

			$resultdata = $this->candidate_m->add_tech_time($id, $select_date);
			return $resultdata;
			//echo "data  ".$id."   ".$select_date;
		}
	}

	/*Start code for Get question and Answer for wizard step:2*/
	public function get_question_ans_wizard($cand_id = NULL) {

		$question_list = get_question_by_candid($cand_id);
		$correct_ans[] = array();
		foreach ($question_list as $key => $value) {
			$this->db->where('question_id', $value['question_id']);
			$answer_list = $this->db->get('answers_mstr')->result_array();
			$correct_ans[] = $answer_list;
		}

		$ans_options[] = array();
		foreach ($question_list as $key => $value) {
			$this->db->where('question_id', $value['question_id']);
			$answer_list = $this->db->get('options')->result_array();
			$ans_options[] = $answer_list;
		}

		$data['question_list'] = $question_list;
		$data['answer_list'] = $correct_ans;
		$data['option_list'] = $ans_options;
		return $data;
	}
	//End code

	public function general_wiz_step_details(){
		if ($this->input->is_ajax_request()) {
			
			$cand_id = $_POST['show_result_id'];
			$cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));

			if(isset($cand_interview_date_time) && !empty($cand_interview_date_time)){
				$cand_interview_dateTime = 	$cand_interview_date_time->format("Y-m-d H:i:s");
			}

			$cand_birth_date = DateTime::createFromFormat('d/m/Y', $this->input->post("cand_dob"));
			if(isset($cand_birth_date) && !empty($cand_birth_date)){
				$cand_dob = $cand_birth_date->format("Y-m-d");
			}
			

			$user_data = array(
				"cand_first_name" => $_POST['cand_first_name'],
				'cand_middle_name' => $_POST['cand_middle_name'] ? $_POST['cand_middle_name'] : NULL,
				'cand_last_name' => $_POST['cand_last_name'],
				'cand_marital_status' => $_POST['cand_marital_status'],
				'cand_gender' => $_POST['cand_gender'],
				'cand_address' => $_POST['cand_address'],
				'cand_email' => $_POST['cand_email'],
				'cand_contact_no_1' => $_POST['cand_contact_no_1'],
				'cand_contact_no_2' => $_POST['cand_contact_no_2'] ? $_POST['cand_contact_no_2'] : NULL,
				'cand_dob' => $cand_dob,
				'cand_per_address' => $_POST['cand_per_address'],
				'past_job_challenging' => $_POST['past_job_challenging'],
				'professional_challenge' => $_POST['professional_challenge'],
				'strength' => $_POST['strength'],
				'weaknesses' => $_POST['weaknesses'],
				'good_fit_position' => $_POST['good_fit_position'],
				'cand_applied_for' => $_POST['cand_applied_for'],
				'cand_level' => $_POST['cand_level'],
				'cand_expectation' => $_POST['cand_expectation'],
				'cand_notice_period' => $_POST['cand_notice_period'],
				'cand_exp_year' => $_POST['cand_exp_year'],
				'cand_exp_month' => $_POST['cand_exp_month'],
				'cand_ctc' => $_POST['cand_ctc'],
				'cand_interview_date' => $cand_interview_dateTime,
				'cand_comment' => $_POST['cand_comment'],
			);
			$file_name = null;
			if (isset($_FILES['cand_resume']) && !empty($_FILES['cand_resume']) && strlen($_FILES['cand_resume']['name']) > 0) {
				$_FILES['file']['name']     = $_FILES['cand_resume']['name']; 
				$_FILES['file']['type']     = $_FILES['cand_resume']['type']; 
				$_FILES['file']['tmp_name'] = $_FILES['cand_resume']['tmp_name']; 
				$_FILES['file']['error']     = $_FILES['cand_resume']['error']; 
				$_FILES['file']['size']     = $_FILES['cand_resume']['size'];

				$dir = dirname($_FILES["file"]["tmp_name"]);
				$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
				rename($_FILES["file"]["tmp_name"], $destination);
				$file = pathinfo($destination);
				$file_extension = $file['extension'];
				$folder_name = create_candidate_s3_folder($_POST['cand_first_name'],$_POST['cand_last_name'], $this->applicant_folder_name);
				$s3_file = create_candidate_s3_file($_POST['cand_first_name'],$_POST['cand_last_name'],$file_extension,"resume");

				//check resume is already uploaded
				$get_already_resume_data = $this->candidate_m->get_resume($cand_id);
				if($get_already_resume_data && !empty($get_already_resume_data)){
					if($get_already_resume_data->cand_aws_folder){
						$folder_name = $get_already_resume_data->cand_aws_folder;
					}
					if($get_already_resume_data->cand_resume){
						$already_file = $get_already_resume_data->cand_resume;
					}
				}
				$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file, $already_file);

				if($upload){
					$user_data['cand_aws_folder'] = $folder_name;
					$user_data['cand_resume'] = $s3_file;
				}else{
					$this->auth->set_error_message("File not upload");
					echo "File not upload";
					exit;
				}
			}
			$resultdata = $this->candidate_m->general_wiz_step_details($cand_id, $user_data);
			echo $resultdata;
			return $is_success;
			return $is_success;
	
		}
	}	


	public function written_tech_step_details() {
		if ($this->input->is_ajax_request()) {

			$write_checking = $_POST['write_checking'];
			$id = $_POST['show_result_id'];
			$cfbk_is_written = $_POST['cfbk_is_written'];
			$cand_taken_by = $_POST['cand_taken_by'];

			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];

			/*if ($cand_taken_by == NULL) {
				$cand_taken_by = $current_user;
			}*/

			/*if($cfbk_is_written == 3){
				$cand_taken_by = $_POST['cand_taken_by'];
			}else if($cfbk_is_written == 2 || $cfbk_is_written == 5 ){
				$cand_taken_by = $current_user;
			}*/
			

			/*$can_status = $this->candidate_m->candi_check_can_status($id);
			$can_written_status = $can_status->cfbk_is_written;

			if($can_written_status == 2 || $can_written_status == 3 || $can_written_status == 5){
				$response = "not";
				echo $response;
				return $response;exit;
			}*/
			$resultdata = $this->candidate_m->written_tech_step_details($id, $cand_taken_by, $cfbk_is_written);

			if(!empty($write_checking) && $write_checking == "edit"){
				$resultdata = $this->candidate_m->edit_blank_technicalRound($id);
				$resultdata = $this->candidate_m->edit_blank_practicalRound($id);
				$resultdata = $this->candidate_m->edit_blank_hrRound($id);
				$is_success = true;
			}	

			if(!empty($write_checking) && $write_checking == "save"){

				$can_status = $this->candidate_m->candi_check_can_status($id);
				if($can_status->cfbk_is_written == 3){
					$is_success = true; 
				}else{
					$is_success = false; 
				}
			}		
			echo $is_success;
			return $is_success;
		}
	}

	/*Start code for Update Technical details in step- 3 Practical*/
	public function update_tech_step_details() {
		//$resultdata = "";
		if ($this->input->is_ajax_request()) {
			$tech_checking = $_POST['tech_checking'];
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

			/*$can_status = $this->candidate_m->candi_check_can_status($cand_id);
			$can_tech_status = $can_status->cfbk_is_technical;

			if($can_tech_status == 2 || $can_tech_status == 3 || $can_tech_status == 5){
				$response = "not";
				echo $response;
				return $response;exit;
			}*/

			$resultdata = $this->candidate_m->update_tech_step_details($cand_id, $user_data, $current_user);

			if(!empty($tech_checking) && $tech_checking == "edit"){
				$resultdata = $this->candidate_m->edit_blank_practicalRound($cand_id);
				$resultdata = $this->candidate_m->edit_blank_hrRound($cand_id);
				$is_success = true;
			}

			if(!empty($tech_checking) && $tech_checking == "save"){

				$can_status = $this->candidate_m->candi_check_can_status($cand_id);
				if($can_status->cfbk_is_technical == 3){
					$is_success = true; 
				}else{
					$is_success = false; 
				}
			}
			echo $is_success;
			return $is_success;
		}
	}
	//End code

	/*Start code for Update practical details in step- 4 Practical*/
	public function update_practical_step_details() {
		//$resultdata = "";
		if ($this->input->is_ajax_request()) {
			$prac_checking = $_POST['prac_checking'];
			$cand_id = $_POST['show_result_id'];
			$cfbk_need_practical = $_POST['cfbk_need_practical'];

			if($cfbk_need_practical == 1){
				$prac_date = $_POST['cfbk_is_practical_time'];
				$prac_time_insert = date("Y-m-d H:i:s", strtotime($prac_date));
				$cfbk_is_practical = $_POST['cfbk_is_practical'];
				
					if(empty($cfbk_is_practical)){
						$cfbk_is_practical = 6;	
					}
				$cfbk_is_practical_task = $_POST['cfbk_is_practical_task'];
				$cfbk_practical_complete_status = $_POST['cfbk_practical_complete_status'];
				$cfbk_practical_coding_std = $_POST['cfbk_practical_coding_std'];
				$cfbk_practical_time_taken = $_POST['cfbk_practical_time_taken'];
				$cfbk_practical_comment = $_POST['cfbk_practical_comment'];
	
			}else{
				$prac_time_insert = NULL;
				$cfbk_is_practical_task = NULL;
				$cfbk_is_practical = 3;
				$cfbk_practical_complete_status = NULL;
				$cfbk_practical_coding_std = NULL;
				$cfbk_practical_time_taken = NULL;
				$cfbk_practical_comment = $_POST['cfbk_practical_comment'];
			}

			$user_data = array(
					"cfbk_need_practical" => $cfbk_need_practical,
					'cfbk_is_practical_time' => $prac_time_insert,
					'cfbk_is_practical_task' => $cfbk_is_practical_task,
					'cfbk_is_practical' => $cfbk_is_practical,
					'cfbk_practical_complete_status' => $cfbk_practical_complete_status,
					'cfbk_practical_coding_std' => $cfbk_practical_coding_std,
					'cfbk_practical_time_taken' => $cfbk_practical_time_taken,
					'cfbk_practical_comment' => $cfbk_practical_comment,
				);
			
			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];
		
			$resultdata = $this->candidate_m->update_practical_step_details($cand_id, $user_data, $current_user);

				if(!empty($prac_checking) && $prac_checking == "edit"){
					$resultdata = $this->candidate_m->edit_blank_hrRound($cand_id);
					$is_success = true;
				}

				if(!empty($prac_checking) && $prac_checking == "save"){

					$can_status = $this->candidate_m->candi_check_can_status($cand_id);
					$is_success = true;

						if($can_status->cfbk_is_practical == 3){
							$is_success = true; 
						}else if($can_status->cfbk_is_practical == 6){
							$is_success = no_next;
						}else if($can_status->cfbk_is_practical == 2 || $can_status->cfbk_is_practical == 5){
							$is_success = not;
						}
				}

			/*$can_status = $this->candidate_m->candi_check_can_status($cand_id);
			$is_success = true;

			if($can_status->cfbk_is_practical == 3){
				$is_success = true; 
			}else if($can_status->cfbk_is_practical == 6){
				$is_success = no_next;
			}else if($can_status->cfbk_is_practical == 2 || $can_status->cfbk_is_practical == 5){
				$is_success = not;
			}*/

			/*if($can_status->cfbk_need_practical == 1){
				if($can_status->cfbk_is_practical == 3){
				$is_success = true; 
				}else{
					$is_success = false; 
				}
			}*/
			//$is_success = true;
			echo $is_success;
			return $is_success;exit;
		}
	}
	//End code

	/*Start code for Update practical details in step- 5 Practical*/
	public function update_hr_step_details() {
		//$resultdata = "";
		if ($this->input->is_ajax_request()) {
			$hr_checking = $_POST['hr_checking'];
			$cand_id = $_POST['show_result_id'];
			$user_data = array(
				"cfbk_is_hr" => $_POST['cfbk_is_hr'],
				'cfbk_attitude' => $_POST['cfbk_attitude'],
				'cfbk_communication_skill' => $_POST['cfbk_communication_skill'],
				'cfbk_team_lead_ability' => $_POST['cfbk_team_lead_ability'],
				'cfbk_hr_comment' => $_POST['cfbk_hr_comment'],
			);
			$uacc_id = $this->session->userdata('user_session');
			$current_user = $uacc_id['user_id'];

			$resultdata = $this->candidate_m->update_hr_step_details($cand_id, $user_data, $current_user);
			/*$can_status = $this->candidate_m->candi_check_can_status($cand_id);

			if($can_status->cfbk_is_hr == 3){
				$is_success = true;
			}else{
				$is_success = false; 
			}*/
			echo $is_success = true;
			return $is_success;
		}
		
	}
	//End code

	public function reactive_exam_candidate($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_2";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->candidate_m->is_exits($id)) {
						$message = "Applicant information has been not found";
					}
					if ($this->candidate_m->reactive_exam_candidate($id)) {
						$message = "Applicant has been reactivated";
						$is_success = TRUE;
					} else {
						$message = "Error into updating Applicant";
					}
				} else {
					$message = "Applicant has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function filter_data() {
		$offer_applicant = $added_nims = FALSE;

		if(isset($_GET['offer_applicant']) && !empty($_GET['offer_applicant'])){
			$offer_applicant = TRUE;
		}else if(isset($_GET['added_nims']) && !empty($_GET['added_nims'])){
			$added_nims = TRUE;
		}
		$cnt = $this->candidate_m->cnt;
	    $cnt_child = $cnt["childs"];
	    $cnt_key = "cnt_1_1_1";
	    $child = $cnt_child[$cnt_key];
	    $result_link = base_url() . "candidate/candidate/admin_result/";

		$list = $this->candidate_m->get_datatables();
		$data = array();
		$no = $_POST['start'];

		foreach ($list as $value) {
			$no++;
			$row = array();	
			$id = $value->cand_id;
			$title = NULL;
			$file_resume = FALSE;
			$file_print_form = FALSE;
			$file_offer_letter = FALSE;
			$check_cand_as_employee = FALSE;
			$cand_is_emp = FALSE;

			$title .= ((isset($value->cand_first_name) && !empty($value->cand_first_name)) ? ucfirst($value->cand_first_name) : null);
			$title .= ((isset($value->cand_middle_name) && !empty($value->cand_middle_name)) ? " " . ucfirst($value->cand_middle_name) : null);
			$title .= ((isset($value->cand_last_name) && !empty($value->cand_last_name)) ? " " . ucfirst($value->cand_last_name) : null);
			$td1_str = $title;

			$date_format = 'd/m/Y H:i';
			$created_date_data = DateTime::createFromFormat($date_format, $value->cand_created_date);
			// $created_date_data = new DateTime($value->cand_created_date);
			// // $created_date_str = $created_date_data->format('d/m/Y g:i A');
			$created_date_data = new DateTime($value->cand_created_date);
			$created_date_str = $created_date_data->format('d/m/Y g:i A');

			$print_str = $resume_cand = $candidate_resume = $cand_offer_letter = $offer_letter_cand = "";
			$desination_path = $this->config->item("candidate_form_path");
			$desination_path = $desination_path . $value->cand_id . '_candidate' . ".pdf";
			$cand_result = $value->cand_result;
			if (file_exists($desination_path)) {
				$file_print_form = TRUE;
				$print_str = "<li><a href='". base_url() . $desination_path."' target='_blank'><i class='icon-profile theme-color'></i></a></li>";
			}elseif(!empty($cand_result)){
				$aws_file_url = "candidate/candidate/get_aws_file/".$value->cand_aws_folder.$cand_result;
				//$aws_file_url = str_replace(' ', '', $aws_file_url);
				$print_str = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Result'><i class='icon-profile theme-color'></i></a>";
			}

			$candidate_resume = $value->cand_resume;
			$applicant_resume = $this->config->item("applicant_resume");
			if($candidate_resume){
				if(file_exists($applicant_resume . $candidate_resume)){
					$file_resume = TRUE;
					$resume_cand = "<li><a href='".base_url().$applicant_resume . $candidate_resume."' target='_blank' title='Resume'><i class='icon-magazine font-lg theme-color'></i></a>";
				}else if(!empty($candidate_resume)){
					$aws_file_url = "candidate/candidate/get_aws_file/".$value->cand_aws_folder.$candidate_resume;
					//$aws_file_url = str_replace(' ', '', $aws_file_url);
					$resume_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Resume'><i class='icon-magazine font-lg theme-color'></i></a>";
				}
			}

			$user_letters_path = $this->config->item("user_letters_path");
			$cand_offer_letter = $value->cand_offer_letter;
			if($cand_offer_letter){
				if(file_exists($user_letters_path . $cand_offer_letter)){
					$file_offer_letter = TRUE;
					$offer_letter_cand = "<li><a href='".base_url().$user_letters_path . $cand_offer_letter."' target='_blank' title='Offer Letter'><i class='icon-printer font-lg theme-color'></i></a>";
				}else {
					$aws_file_url = "candidate/candidate/get_aws_file/".$value->cand_aws_folder.$cand_offer_letter;
					$offer_letter_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Offer Letter'><i class='icon-printer font-lg theme-color'></i></a>";
				}
			}

			$check_cand_as_employee = $this->candidate_m->check_cand_as_employee($id);
			if($check_cand_as_employee){
				$cand_is_emp = TRUE;
			}

			$td2_str = $value->cand_email . "<br/>" . $value->cand_contact_no_1 . ((isset($value->cand_contact_no_2) && !empty($value->cand_contact_no_2)) ? " , " . $value->cand_contact_no_2 : NULL);
			$td3_str = $value->car_name;
			$td4_value = $value->cand_level;
			if ($value->cand_user_name == NULL) {
				$td4_str = NULL;
			} else {
				$td4_str = "<label>".$value->cand_user_name."</label>" . " / " . "<label>".$value->random_pwd."</label>";
			}
			$td5_str = $value->cand_taken_by_first_name . " " . $value->cand_taken_by_last_name;

			$td6_data = new DateTime($value->cand_interview_date);
			// $td6_data = DateTime::createFromFormat($date_format, $value->cand_interview_date);
			// $td6_str = $td6_data->format('d/m/Y g:i A');
			$interview_experience = $value->interview_time_experience;
			$current_experience = $value->current_experience;
		
			if(!empty($interview_experience)){
				$interview_experience = $interview_experience;
			}else{
				$interview_experience = "0.0";
			}
			
			if(!empty($current_experience)){
				$current_experience = $current_experience;
			}else{
				$current_experience = "0.0";
			}

			$display_experience = "Interview: ".$interview_experience. "<br/>Current: ".$current_experience;

			$edit_str = NULL;
			$delete_str = NULL;
			$candidate_status_str = NULL;
			$temp_put_link = "javascript:;";
			$cfbk_is_written_str = NULL;
			$cfbk_is_technical_str = NULL;
			$cfbk_is_practical_str = NULL;
			$cfbk_is_hr_str = NULL;
			$candidate_as_employee = NULL;
			$employee_join_date = NULL;
			$caret_cand = NULL;
			$emp_join_record = NULL;
			$put_link = base_url() . "candidate/candidate/put/";

			if($value->cand_interview_date != NULL) {
				$inter_date =  $td6_data->format('j M, Y');
			} else {
				$inter_date =  "";
			}

			if ($value->cfbk_is_written == 5) {
				$cfbk_is_written_str = '<span class="color_gray custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>On Hold</b></span></a></span>';
			}
			if ($value->cfbk_is_written == 4) {
				$cfbk_is_written_str = '<span class="color_gray" data-original-title="Written" data-popup="tooltip"><i class="icon-new" aria-hidden="true"></i></a></span>';

			}
			if ($value->cfbk_is_written == 3) {
				$cfbk_is_written_str = '<span class="text-success-600 custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>Cleared</b></span></span>';
			}
			if ($value->cfbk_is_written == 1) {
				$cfbk_is_written_str = '<span class="color_gray" data-original-title="Written" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
			}
			if ($value->cfbk_is_written == 2) {
				$cfbk_is_written_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>Not Cleared</b></span></a></span>';
			}

			if ($value->cfbk_is_technical == 3) {
				$cfbk_is_technical_str = '<span class="text-success-600 custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"> </i><span class="tooltiptext">Technical Round<br/>Status: <b>Cleared</b></span></span>';
			}
			if ($value->cfbk_is_technical == 1) {
				$cfbk_is_technical_str = '<span class="color_gray" data-original-title="Technical" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
			}
			if ($value->cfbk_is_technical == 2) {
				$cfbk_is_technical_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Technical Round<br/>Status: <b>Not Cleared</b></span></a></span>';
			}
			if ($value->cfbk_is_technical == 5) {
				$cfbk_is_technical_str = '<span class="color_gray custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Technical Round<br/>Status: <b>On Hold</b></span></a></span>';
			}

			if ($value->cfbk_is_practical == 3) {
				$cfbk_is_practical_str = '<span class="text-success-600 custom_tooltip" data-original-title="Practical" data-popup="tooltip"> <i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>Cleared</b></span></span>';
			}
			if ($value->cfbk_is_practical == 1 || $value->cfbk_is_practical == 6 ) {
				$cfbk_is_practical_str = '<span class="color_gray" data-original-title="Practical" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
			}
			if ($value->cfbk_is_practical == 2) {
				$cfbk_is_practical_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Practical" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>Not Cleared</b></span></a></span>';
			}
			if ($value->cfbk_is_practical == 5) {
				$cfbk_is_practical_str = '<span class="color_gray custom_tooltip" data-original-title="Practical" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>On Hold</b></span></a></span>';
			}

			if ($value->cfbk_is_hr == 3) {
				$cfbk_is_hr_str = '<span class="text-success-600 custom_tooltip" data-original-title="HR" data-popup="tooltip"> <i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">HR Round<br/>Status: <b>Cleared</b></span></span>';
			}
			if ($value->cfbk_is_hr == 1) {
				$cfbk_is_hr_str = '<span class="color_gray" data-original-title="HR" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
			}
			if ($value->cfbk_is_hr == 2) {
				$cfbk_is_hr_str = '<span class="text-danger-600 custom_tooltip" data-original-title="HR" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">HR Round<br/>Status: <b>Not Cleared</b></span></a></span>';
			}
			if ($value->cfbk_is_hr == 5) {
				$cfbk_is_hr_str = '<span class="color_gray custom_tooltip" data-original-title="HR" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a><span class="tooltiptext">HR Round<br/>Status: <b>On Hold</b></span></span>';
			}

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "' ><i class='icon-bin font-lg'></i></a></li>";
			}

			$candidate_exam_status = $value->start_or_end;
			$candidate_written_sta = $value->cfbk_is_written;
			$candidate_exam_is_attempt = $value->is_attempt;
			
			if ($candidate_exam_is_attempt == intval(1) && ($candidate_written_sta == 1 || $candidate_written_sta == 4) ) {
				if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
					$candidate_status_str = "<li id='" . $id . "'><label class='switch reactive_switch'><input type='checkbox' class='reactive_candidate reactive_".$id."' name='reactive_candidate' id='".$id."' value='1'><span class='slider round slider_reactive' title='Click to Active'></span></label></li>";
				}	
			}

			$candidate_as_employee = $value->candidate_as_employee;
			$employee_join_date = $value->uacc_ext_join_date;
			if($candidate_as_employee){
				if($employee_join_date){
					$employee_join_date_data = new DateTime($employee_join_date);
					$emp_join_record = "<br/>on ". $employee_join_date_data->format('j M, Y');
				}
				$round_display = "Joined Innvonix,".$emp_join_record;
			}else{
				$round_display = $cfbk_is_written_str . " " . $cfbk_is_technical_str . " " . $cfbk_is_practical_str . " " . $cfbk_is_hr_str;
			}
			$temp_result_link = $result_link . $id;
			if($offer_applicant){
				if($print_str || $resume_cand || ($offer_letter_cand && !$cand_is_emp)){
					$caret_cand = "<a  data-id='".$id."' data-file-r='".$file_resume."' data-file-p='".$file_print_form."' data-file-off='".$file_offer_letter."' class='custom-arrow-link can-off-caret' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22 can-offer-arrow'></i></a>";
				}
				$row[] = $caret_cand."<input type='checkbox' class='case' name='case' value='".$id."' />";
				$row[] = "<a href='" . $temp_put_link . "'>" . $td1_str . "</a>";
				$row[] = $td2_str;
				$row[] = $td3_str;
				$row[] = $display_experience;
				$row[] = $td4_str;
				$row[] = $round_display;
				$row[] = $inter_date;
				$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str ."</ul>";
				$row[] = $created_date_data->format('j M, Y');
				$data[] = $row;
			}else{
				$row[] = "<input type='checkbox' class='case' name='case' value='".$id."' />";
				$row[] = "<a href='" . $temp_put_link . "'>" . $td1_str . "</a>";
				$row[] = $td2_str;
				$row[] = $td3_str;
				$row[] = $display_experience;
				$row[] = $td4_str;
				$row[] = $round_display;
				$row[] = $inter_date;
				$row[] = "<ul class='icons-list'>" . $print_str . $edit_str . $delete_str. $resume_cand . $candidate_status_str."</ul>";
				$row[] = $created_date_data->format('j M, Y');
				$data[] = $row;
			}
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->candidate_m->count_all(),
			"recordsFiltered" => $this->candidate_m->count_filtered(),
			"data" => $data,
		);


		echo "data<pre>";
		print_r($output);
		die;

		//output to json format
		echo json_encode($output);
	}
	
	//Get offer letter data
	public function get_offer_letter_data(){
		$cnt = $this->candidate_m->cnt;
	    $cnt_child = $cnt["childs"];
	    $cnt_key = "cnt_1_1_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$cand_is_emp = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$cand_id = $_POST['candidate_id'];
				if ($this->candidate_m->is_exits($cand_id)) {
					if (!$this->candidate_m->check_cand_as_employee($cand_id) || $is_admin) {
						$get_can_data = get_candidate_data($cand_id);
						$is_success = TRUE;
						$get_can_response = $get_can_data[0];
						$response['offer_letter_date'] = $get_can_response['offer_letter_date'];
						$response['letter_current_date'] = $get_can_response['letter_current_date'];
						$response['offered_salary'] = $get_can_response['offered_salary'];
						$response['offered_salary_class'] = $get_can_response['offered_salary_class'];
						$response['offer_letter_template'] = $get_can_response['offer_letter_template'];
						$response['can_joining_date'] = $get_can_response['can_joining_date'];
						$response['offered_designation'] = $get_can_response['offered_designation'];
						$response['offered_dept_id'] = $get_can_response['offered_dept_id'];
						$response['document_needed'] = $get_can_response['document_needed'];
						$response['document_submitted_date'] = $get_can_response['document_submitted_date'];
						$response['type_of_document'] = $get_can_response['type_of_document'];
						$response['doc_return_after'] = $get_can_response['doc_return_after'];
						$response['doc_return_date'] = $get_can_response['doc_return_date'];
					}else{
						$message = $this->auth->set_error_message("Candidate already add as employee so not allow to generate offer letter");	
					}
				}else{
					$message = $this->auth->set_error_message("Data not found");
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Get candidate documents list
	public function get_can_doc_list(){
		$cnt = $this->candidate_m->cnt;
	    $cnt_child = $cnt["childs"];
	    $cnt_key = "cnt_1_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$cand_is_emp = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$cand_id = $_POST['candidate_id'];
				if ($this->candidate_m->is_exits($cand_id)) {
					$get_can_data = get_candidate_data($cand_id);
					$check_cand_as_employee = $this->candidate_m->check_cand_as_employee($cand_id);
					if($check_cand_as_employee){
						$cand_is_emp = TRUE;
					}
					$get_can_response = $get_can_data[0];
					$response['cand_aws_folder'] = $get_can_response['cand_aws_folder'];
					$response['cand_resume'] = $get_can_response['cand_resume'];
					$response['cand_result'] = $get_can_response['cand_result'];
					$response['cand_offer_letter'] = $get_can_response['cand_offer_letter'];
					$response['cand_offer_letter_image'] = $get_can_response['cand_offer_letter_image'];
					$response['cand_is_emp'] = $cand_is_emp;
				}else{
					$message = $this->auth->set_error_message("Data not found");
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**Offer Letter Detail Update */
	/*public function update_offer_letter($id = NULL) {
		$parser_data = array();
		if ($this->input->is_ajax_request()) {
			$this->load->model("administrative/letter_temp_m");
			$this->load->model("designation_m");
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;
			$folder_update = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
				if (isset($_POST) && !is_null($_POST) ) {
					$can_id = $_POST['cand_id'];
					$update_offer =  $this->candidate_m->update_offer_letter();
					if($update_offer){
						$get_cand_data = get_candidate_data($can_id);
						if($get_cand_data){
							$is_cand = intval(1);
							$pdf_para = "offerletter";
							$pdf_image_para = "offerletter-l";
							$get_can_records = $get_cand_data[0];
							//Reference no generate
							$get_user_letters_data = get_user_letters_data($this->offer_letter_template,$can_id);
							if($get_user_letters_data){
								$ref_no_count = $get_user_letters_data[0]['reference_no'];
								$u_letter_offer_id = $get_user_letters_data[0]['id'];
								$u_letter_offer_let_pad_id = $get_user_letters_data[1]['id'];
								$_POST['u_letter_offer_id'] = $u_letter_offer_id;
								$_POST['u_letter_offer_let_pad_id'] = $u_letter_offer_let_pad_id;
							}else{
								$ref_no_count = get_letter_ref_count_no();
							}
							$current_fy = get_financial_year();
							$get_interview_date = new DateTime($get_can_records['cand_interview_date']);
							$get_preff_joining_date = new DateTime($get_can_records['can_joining_date']);
							$desig_id = $get_can_records['offered_designation'];
							$desig_response = $this->designation_m->get_list($desig_id);
							$desg_name = $desig_response[0]['desg_name'];
							$offer_letter_id = $get_can_records['offer_letter_template'];
							$parser_data['user_id'] = $get_can_records['cand_id'];
							$parser_data['cand_first_name'] = ucwords($get_can_records['cand_first_name']);
							$parser_data['cand_middle_name'] = ucwords($get_can_records['cand_middle_name']);
							$parser_data['cand_last_name'] = ucwords($get_can_records['cand_last_name']);
							$parser_data['cand_perm_address'] = $get_can_records['cand_per_address'];
							$parser_data['cand_email'] = $get_can_records['cand_email'];
							$parser_data['generate_offered_salary'] = $get_can_records['offered_salary'];
							$parser_data['offered_salary'] = number_format($get_can_records['offered_salary'],2);
							$parser_data['offered_salary_class'] = $get_can_records['offered_salary_class'];
        					$parser_data['cand_interview_date'] = $get_interview_date->format("j<\s\up>S</\s\up> F Y");
							$parser_data['cand_joining_date'] = $get_preff_joining_date->format("j<\s\up>S</\s\up> F Y");
							$parser_data['designation'] = ucwords($desg_name);
							$offered_dept_id = $get_can_records['offered_dept_id'];
							$parser_data['department'] = "";
							$get_department_data = get_department_list($offered_dept_id);
							$dept_name = $get_department_data[0]['dept_name'];
							$parser_data['department'] = ucwords($dept_name);
							$parser_data['current_date'] = date("j<\s\up>S</\s\up> F Y");
							$parser_data['first_name'] = NULL;
							$parser_data['middle_name'] = NULL;
							$parser_data['last_name'] = NULL;
							$parser_data['uacc_email'] = NULL;
							$parser_data['uacc_ext_salary'] = NULL;
							$parser_data['ref_no_count'] = $ref_no_count;
							$parser_data['current_fy'] = $current_fy;
							$_POST['reference_no'] = $ref_no_count;
							//Get offer letter type id
							$get_letter_type_data = get_letter_type_details($this->offer_letter_template);
							$_POST['offer_letter_type_id'] = $get_letter_type_data->id;
							//Get CEO, HR signature stamp sign
							$logo_path_url = base_url() . $this->config->item("salary_logo_path");
							$get_organization_detail = get_organization_detail();
							$ceo_stamp_sign = $get_organization_detail->ceo_stamp_sign;
							$hr_stamp_sign = $get_organization_detail->hr_stamp_sign;
							if($ceo_stamp_sign){
								$parser_data['ceo_stamp_sign'] = '<img src="'.$logo_path_url.$ceo_stamp_sign.'">';
							}else{
								$parser_data['ceo_stamp_sign'] = "";
							}
							
							if($hr_stamp_sign){
								$parser_data['hr_stamp_sign'] = '<img src="'.$logo_path_url.$hr_stamp_sign.'">';
							}else{
								$parser_data['hr_stamp_sign'] = "";
							}

							//Upload offer letter on se bucket
							$get_pdf_file = $this->letter_temp_m->generate_letter_pdf($offer_letter_id, $parser_data, $is_cand, $pdf_para);
							$get_pdf_file_image = $this->letter_temp_m->generate_letter_pdf_with_image($offer_letter_id, $parser_data, $is_cand, $pdf_image_para);
							if($get_pdf_file){
								$destination = $get_pdf_file['desination_path'];
								$s3_file = $get_pdf_file['s3_file'];
								$folder_name = $get_can_records['cand_aws_folder'];
								$destination_image = $get_pdf_file_image['desination_path'];
								$s3_file_image = $get_pdf_file_image['s3_file'];
								if(empty($folder_name) && !$folder_name){
									$folder_update = TRUE;
									$folder_name = create_candidate_s3_folder($get_can_records['cand_first_name'],$get_can_records['cand_last_name'], $this->applicant_folder_name);
								}
								//Offer letter upload on s3 bucket
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
								$upload_image = $this->s3_upload->upload_file($destination_image, $folder_name, $s3_file_image);
								if (file_exists($destination)) {
									unlink($destination);
								}
								if (file_exists($destination_image)) {
									unlink($destination_image);
								}

								if($upload){
									$_POST['cand_offer_letter'] = $s3_file;
									if($folder_update){
										$_POST['is_folder_name'] = $folder_name;
									}
								}else{
									$message = "Offer letter genearation error";
								}

								if($upload_image){
									$_POST['cand_offer_letter_image'] = $s3_file_image;
								}else{
									$message = "Offer letter genearation error";
								}
								$update_offer =  $this->candidate_m->update_offer_letter();
								if($update_offer){
									$is_success = TRUE;
									$message = "Offer letter details saved and Offer Letter generated successfully";
								}else{
									$message = "Offer letter details inserting error";
								}	
							}
						}
					}else{
						$message = "Offer letter details inserting error";
					}
				} else {
					$message = "Data has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}*/

	/**Offer Letter Detail Update */
	public function update_offer_letter($id = NULL) {
		$parser_data = array();
		if ($this->input->is_ajax_request()) {
			$this->load->model("administrative/letter_temp_m");
			$this->load->model("designation_m");
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;
			$folder_update = FALSE;
			$upload = TRUE;
			$upload_image = TRUE;
			$is_admin = $this->auth->is_admin();
			$current_user_id = $this->candidate_m->current_user['uacc_id'];

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
				if (isset($_POST) && !is_null($_POST) ) {
					$can_id = $_POST['cand_id'];
					$letter_template = $_POST['offer_letter_template'];
					$update_offer =  $this->candidate_m->update_offer_letter();
					if($update_offer){
						$letter_path = $this->config->item("user_letters_path");
						$is_cand = intval(1);
						$is_user = $is_cand;
						$pdf_para = "offerletter";
						$pdf_letterhead_para = "offerletter-l";
						$letter_type_key = $this->offer_letter_key;
						$letter_current_date = date("Y-m-d");
						if(isset($_POST['letter_current_date']) && !empty($_POST['letter_current_date'])){
							$letter_current_date = date("Y-m-d", strtotime($_POST['letter_current_date']));
						}
						//Get Letter parse data
						$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($letter_type_key, NULL, $can_id, NULL, $letter_current_date);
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
											if (file_exists($destination)) {
												unlink($destination);
											}
											$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
										}
										if($upload_image){
											if(ENVIRONMENT == "production"){
												if (file_exists($destination_letterhead)) {
													unlink($destination_letterhead);
												}
											}

											//Update record of cand_offer_letter and cand_offer_letter_image 
											$update_candidate_data = array(
												"cand_offer_letter" => $s3_file,
												"letter_current_date" => $letter_current_date,
												"cand_offer_letter_image" => $letter_head_s3_file,
												"updated_by" => $current_user_id,
												"cand_updated_date" => date("Y-m-d H:i:s"),
											);
											$this->db->where("cand_id", $can_id);
											$update_candidate_record = $this->db->update('candidate', $update_candidate_data);

											if($update_candidate_record){
												$get_letter_type_details = get_letter_type_details($letter_type_key);
												$letter_type_id = $get_letter_type_details->id;
												$get_user_letter_data = get_user_letters_data($letter_type_key, $can_id, NULL);
											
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
														$message = "Offer letter generated successfully";
													}else{
														$message = "Error while update offer letter details";
													}
												}else{
													$this->load->helper('string');
													$uniqString = $can_id.'_'.random_string('sha1', 16);
													$insert_letter_data = array(
														"cand_id" => $can_id,
														"letter_type_id" => $letter_type_id,
														"letter_type_key" => $letter_type_key,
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
														$message = "Offer letter generated successfully";
													}else{
														$message = "Error while insert offer letter details";
													}
												}
											}else{
												$message = $this->auth->set_error_message("Error while update offer letter details");
											}
										}else{
											$message = $this->auth->set_error_message("Offer letterhead pdf on s3 bucket uploading error");
										}
									}else{
										$message = $this->auth->set_error_message("Offer letter pdf on s3 bucket uploading error");
									}
								}else{
									$message = $this->auth->set_error_message("Appointment Letter head PDF generating error");
									//Remove uploaded pdf file
									$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
								}
							}else{
								$message = $this->auth->set_error_message("PDF generating error");
							}
						}else{
							$message = $this->auth->set_error_message("Error while getting letter templates data");
						}
					}else{
						$message = "Offer letter details inserting error";
					}
				} else {
					$message = "Data has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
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

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * send static email function for selected candidate
	 */
	public function selected_candidate_send_static_email() {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_1";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;
	
			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
				if (isset($_POST['candidate_send_id']) && !is_null($_POST['candidate_send_id'])) {
					//Send email to candidate when all details are filled
					$candidate_send_ids = explode(",", $_POST['candidate_send_id']);
					foreach ($candidate_send_ids as $candidate_send_id) {
						$send_to_mail = $this->candidate_m->get_candidate_email_data($candidate_send_id);
						$email_data["to"] = $send_to_mail->cand_email;
						$email_data["subject"] = $_POST['subject'];
						$email_data["message"] = $_POST['message']; // Fix: Use 'message' from $_POST
						if (send_email_dynamic($email_data)) {
							$is_success = TRUE;
							$message = "Email sent successfully";
						} else {
							$is_success = FALSE;
							$message = "Failed to send email(s)";
							break; // Stop sending emails if one fails
						}
					}
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	
	public function selected_candidate_send_email($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_1";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
				if (isset($_POST['candidate_send_id']) && !is_null($_POST['candidate_send_id']) && isset($_POST['email_temp_id']) && !is_null($_POST['email_temp_id']) ) {

					$email_temp_id = $_POST['email_temp_id'];
					$candidate_send_id = $_POST['candidate_send_id'];
					$candidate_send_id = explode(",", $candidate_send_id);

					$email_temp_exist =  $this->candidate_m->insert_data_send_email($email_temp_id, $candidate_send_id);

						if($email_temp_exist){
							$is_success = TRUE;
							$message = "Email sent successfully.";
						}else{
							$message = "Email sent error";
						}

					//Code commented for email send 
					/*$email_temp_exist =  $this->candidate_m->is_get_email_temps($email_temp_id);

					if ($email_temp_exist) {
						$emat_email_subject = $email_temp_exist->emat_email_subject;
						$emat_email_message = $email_temp_exist->emat_email_message;

						if($this->send_email_to_candidate($candidate_send_id,$emat_email_subject,$emat_email_message)){
							$is_success = TRUE;
							$message = "Email Send successfully";
						}	
					}else{
						$message = "selected email templates not found";
					}*/
				} else {
					$message = "Data has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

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

	//Temporery function for update technical assign user to practical assign user
	function update_technical_to_practical_assign(){
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$this->db->select('t1.cand_id, t1.cand_taken_by');
			$this->db->from('candidate t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			if($return_data){
				foreach ($return_data as $key => $value) {
					$cand_id = $value['cand_id'];
					$cand_taken_by = $value['cand_taken_by'];
					$update_cand_pract[] = array(
						'cand_id' => $cand_id,
						'practical_taken_by' => $cand_taken_by,
					);
				}
				//Update record of practical user
				if(!empty($update_cand_pract)){
					$response =	 $this->db->update_batch('candidate', $update_cand_pract,'cand_id');
					if($response){
						echo "Success process completed";
					}
				}
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	/**
	 * Get Checked candidate id from table
	 */
	function get_selected_candidate(){
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->candidate_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_1_1";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			$selected_data = $this->candidate_m->get_selected_candidate();	
		}
		echo json_encode($selected_data);
	}

}
?>