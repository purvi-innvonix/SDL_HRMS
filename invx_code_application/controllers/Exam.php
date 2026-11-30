<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Exam extends CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->is_logged_in()) {
			$this->session->set_flashdata($this->session->flashdata());
			//redirect(base_url_cnt());

		}

		$this->load->model("exam/exam_m");
		$this->load->model("candidate/candidate_m");
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	}
	public function is_logged_in() {
		$user = $this->session->userdata('cand_detail');
		//print_r($user);
		if(!$user){
			//echo "IFF";exit;
			return false;
		}else{
			return true;
		}
	}

	public function index() {

		$output_data = array();
		$is_login_error = FALSE;

		if (isset($_POST) & !empty($_POST)) {
			if (isset($_POST["login"])) {

				$is_login_error = true;
				$validation_rules = array(
					array('field' => 'log_username', 'label' => 'Username', 'rules' => 'trim|required'),
					array('field' => 'log_password', 'label' => 'Password', 'rules' => 'required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {

					// if (ip_check($this->input->ip_address()) == FALSE) {
					// 	$this->auth->set_error_message("You are not allowed to access");
					// } else {

						$username = $this->input->post('log_username');
						$password = $this->input->post('log_password');
						$result = user_login($username, $password);
						
						if (isset($result[0]["cand_id"]) && !empty($result[0]["cand_id"])) {
							$data = array('cand_id' => $result[0]["cand_id"],
								'invite_id' => $result[0]["invite_id"],
								'cand_user_name' => $result[0]["cand_user_name"],
								'cand_first_name' => $result[0]["cand_first_name"],
								'random_pwd' => $result[0]["random_pwd"],
								'cand_applied_for' => $result[0]["cand_applied_for"],
								'cand_created_date' => $result[0]["cand_created_date"],
								'ques_category_id' => $result[0]["ques_category_id"],
								'aptitude_id' => $result[0]["aptitude"],
							);

							$this->session->set_userdata('cand_detail', $data);
							$update_ivnite_data = array('is_attempt' => 1);
							$this->db->where('cand_id', $result[0]["cand_id"]);
							//$this->db->where('ques_category_id', $_SESSION['cand_detail']['ques_category_id']);
							$this->db->update('invite_master', $update_ivnite_data);
							
							/*$written_status = $this->exam_m->check_written_status($result[0]["cand_id"]);
							$wrriten_data =  array('2', '3', '5');
							$written_feedback_status = $written_status->cfbk_is_written;
							if (in_array($written_feedback_status, $wrriten_data)){
							echo "found";
							}else{
								echo "not found";
							}*/

							if($result[0]["quiz_test"] == 1 && $result[0]["start_or_end"] == "start"){
								redirect(base_url() . 'exam/startExam/0');
							}

							redirect(base_url() . "exam/user_register/");
							$is_login_error = FALSE;
						} else {
							$this->auth->set_error_message("You cannot re-login, for any further concern or help please contact HR");
						}

					//}

				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
			}

		}

		if ($this->is_logged_in()) {
			if($result[0]["quiz_test"] == 1 && $result[0]["start_or_end"] == "start"){
				redirect(base_url() . 'exam/startExam/0');
			}

			redirect(base_url() . "exam/user_register/");
		}

		//$this->auth->set_status_message("Contact HR for fruther process!!");

		$output_data['is_login_error'] = $is_login_error;
		$data['output_data'] = $output_data;
		$data['main_content'] = "exam/user_login";
		$data['page_title'] = "Login | Sign Up - Account";
		$this->load->view('exam/user_login', $data);
	}

	public function user_register() {
		if ($this->is_logged_in()) {
			$cand_id = $_SESSION['cand_detail']['cand_id'];
			$exam_status = $this->exam_m->get_exam_status($cand_id);
			if ($exam_status[0]['start_or_end'] != NULL) {
				//redirect(base_url() . 'exam/logout');
				redirect(base_url() . 'exam/startExam/0');
			}

			$output_data = array();
			$cand_detail = array();
			$output_data["cand_detail"] = $this->session->userdata('cand_detail');
			$output_data["que_cat_data"] = get_specific_que_category(array(), true);
			$output_data["candidate_info"] = $this->exam_m->get_candidate_data($cand_id);
			$output_data["candidate_educationInfo"] = $this->exam_m->get_candidate_educationData($cand_id);
			$output_data["candidate_experienceInfo"] = $this->exam_m->get_candidate_experienceData($cand_id);
			$data['output_data'] = $output_data;

			$this->load->view('exam/user_register', $data);
		} else {
			redirect(base_url() . 'exam');
		}

	}

	public function getTest() {
		if ($this->is_logged_in()) {
			$output_data = array();
			$cand_id = $_SESSION['cand_detail']['cand_id'];
			$quiz_test = 1;
			$ques_category_id = $_SESSION['cand_detail']['ques_category_id'];
			$ques_category_name = $this->exam_m->get_cat_name_byid($ques_category_id);
			$this->session->set_userdata('ques_category_name', $ques_category_name);
			if ($ques_category_id == 0) {
				$quiz_test = 0;
			}

			// need to uncomment.
			$dob = DateTime::createFromFormat('d/m/Y', $_POST['dob']);

			$data = array(
				'cand_first_name' => trim($_POST['firstName']),
				'cand_middle_name' => trim($_POST['middleName']),
				'cand_last_name' => trim($_POST['lastName']),
				'cand_email' => trim($_POST['email']),
				'cand_contact_no_1' => trim($_POST['contactno']),
				'cand_contact_no_2' => $_POST['alternateno'] ? trim($_POST['alternateno']) : NULL,
				'cand_applied_for' => $_SESSION['cand_detail']['cand_applied_for'],
				'cand_exp_year' => $_POST['exp_year'],
				'cand_exp_month' => $_POST['exp_month'],
				'cand_ctc' => trim($_POST['current_ctc']),
				'cand_level' => $_POST['cand_level'],
				'cand_expectation' => trim($_POST['expected_ctc']),
				'cand_interview_date' => date('Y-m-d H:i:s'),
				'cand_marital_status' => $_POST['mstatus'],
				'cand_dob' => ((isset($dob) && !empty($dob)) ? $dob->format("Y-m-d") : NULL),
				'cand_notice_period' => $_POST['notice_period'],
				'cand_address' => trim($_POST['address']),
				'cand_per_address' => trim($_POST['permanentAddress']),
				'past_job_challenging' => trim($_POST['past_job_challenging']),
				'professional_challenge' => trim($_POST['professional_challenge']),
				'strength' => trim($_POST['strength']),
				'weaknesses' => trim($_POST['weaknesses']),
				'good_fit_position' => $_POST['good_fit_position'],
				'cand_iswork_before' => ((isset($_POST['work_before']) && !empty($_POST['work_before']) && ($_POST['work_before'] == 'yes')) ? true : false),
				'cand_is_friend_relative_compnay' => ((isset($_POST['work_fr']) && !empty($_POST['work_fr']) && ($_POST['work_fr'] == 'yes')) ? true : false),
				'cand_current_company_explanation' => trim($_POST['explain']),
				'cand_friend_relative_names' => $_POST['state_np'],
				//'uacc_id' => $_POST['cand_id'],
				//'invite_id' => $_SESSION['cand_detail']['invite_id'],
				// 'Quiz_Start' => "start",
				'quiz_test' => $quiz_test,
				'cand_gender' => $_POST['gender'],
			);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('candidate', $data);

			//education qualification entry
			$can_web_result=$this->exam_m->candidate_add_web_applicant($cand_id, $data['cand_email']);
			$canda_id = $can_web_result->canda_id;
			if($can_web_result){
				$this->exam_m->update_candidate_to_web_applicant($cand_id, $canda_id);
			}else{
				$this->exam_m->insert_candidate_to_web_applicant($cand_id);
			}

			if(isset($_POST['course_delete_id']) && !empty($_POST['course_delete_id']) ){

				$course_delete = explode(",", $_POST['course_delete_id']);

				foreach ($course_delete as $key => $delete) {
					$this->db->where('edu_id', $delete);
        			$this->db->delete('education_qualification_mstr');
				}
			}

			for ($i = 0; $i < count($_POST['course_name']); $i++) {

				if(isset($_POST['course_edu_id'][$i]) && !empty($_POST['course_edu_id'][$i]) ){
						
					$edu_data = array(
						'cand_id' => $cand_id,
						'qualification' => $_POST['course_name'][$i],
						'university' => strtoupper($_POST['board_name'][$i]),
						'passing_year' => $_POST['year'][$i],
						'Percentage' => $_POST['perce'][$i],
					);
					$this->db->where('edu_id', $_POST['course_edu_id'][$i]);
					$this->db->update('education_qualification_mstr', $edu_data);

				}else{		

					$edu_data = array(
						'cand_id' => $cand_id,
						'qualification' => $_POST['course_name'][$i],
						'university' => strtoupper($_POST['board_name'][$i]),
						'passing_year' => $_POST['year'][$i],
						'Percentage' => $_POST['perce'][$i],
					);
					$this->db->insert('education_qualification_mstr', $edu_data);
			   }
			}
			//expireance entry.
			if(isset($_POST['work_delete_id']) && !empty($_POST['work_delete_id']) ){

				$work_delete = explode(",", $_POST['work_delete_id']);

				foreach ($work_delete as $key => $delete_course_id) {
					$this->db->where('exp_id', $delete_course_id);
        			$this->db->delete('work_expierance_mstr');
				}
			}

			for ($i = 0; $i < count($_POST['comapny']); $i++) {
				//echo $_POST['course_name'][$i];
				$exp_period = null;
				if($_POST['from_date'][$i] != "" && $_POST['to_date'][$i]){
					$exp_period = $_POST['from_date'][$i] . ' - ' .$_POST['to_date'][$i];
				}

				if(isset($_POST['work_exp_id'][$i]) && !empty($_POST['work_exp_id'][$i]) ){

					$work_data = array(
						'cand_id' => $cand_id,
						//'invite_id' => $_SESSION['cand_detail']['invite_id'],
						'company' => $_POST['comapny'][$i],
						'designation' => strtoupper($_POST['designation'][$i]),
						'exp_period' => $exp_period,
						'salary' => $_POST['salary'][$i],
						'in_hand_pm' => $_POST['in_hand_pm'][$i],
						'last_increase_month_year' => $_POST['last_increase_month_year'][$i],
						'reason_for_leave' => $_POST['reason'][$i],
					);
					$this->db->where('exp_id', $_POST['work_exp_id'][$i]);
					$this->db->update('work_expierance_mstr', $work_data);

				}else{
					$work_data = array(
						'cand_id' => $cand_id,
						//'invite_id' => $_SESSION['cand_detail']['invite_id'],
						'company' => $_POST['comapny'][$i],
						'designation' => strtoupper($_POST['designation'][$i]),
						'exp_period' => $exp_period,
						'salary' => $_POST['salary'][$i],
						'in_hand_pm' => $_POST['in_hand_pm'][$i],
						'last_increase_month_year' => $_POST['last_increase_month_year'][$i],
						'reason_for_leave' => $_POST['reason'][$i],
					);
					$this->db->insert('work_expierance_mstr', $work_data);
				}				
			}
			if ($ques_category_id == 0) {

				/* round written clear for exp candidates 14-05-2018*/
				$user_data = array(
					"cfbk_is_written" => 3,
				);
				$this->db->where('cfbk_id', $cand_id);
				$this->db->update('candidate_feedback', $user_data);
				/* round written clear for exp candidates  end*/

				redirect(base_url() . 'exam/reg_success');
			} else {
				$start_quiz = $this->exam_m->quiz_status_change($cand_id, "start");
				$now = new DateTime();
				$now->format('H:i:s');
				$this->session->set_userdata('exam_time', $now);
				redirect(base_url() . 'exam/startExam');
			}
		} else {
			redirect(base_url() . 'exam');
		}

	}

	public function reg_success() {
		if ($this->is_logged_in()) {
			$cand_id = $_SESSION['cand_detail']['cand_id'];
			$this->db->select('t1.*, t2.car_name as cand_applied_for');
			$this->db->from('candidate t1');
			$this->db->where('cand_id', $cand_id);
			$this->db->join('user_career t2', 't1.cand_applied_for = t2.car_id', "inner join");
			$cand_details = $this->db->get()->row_array();

			$cand_level_list = $this->config->item("app_settings_5");
			$key = array_search($cand_details['cand_level'], array_column($cand_level_list, 'key'));
			if ($key !== false) {
				$cand_details['cand_level'] = $cand_level_list[$key]['value'];
			}

			$notice_list = $this->config->item("notice_period");
			$key = array_search($cand_details['cand_notice_period'], array_column($notice_list, 'key'));
			if ($key !== false) {
				$cand_details['cand_notice_period'] = $notice_list[$key]['value'];
			}

			$this->db->where('cand_id', $cand_id);
			$education_details = $this->db->get('education_qualification_mstr')->result_array();

			$this->db->where('cand_id', $cand_id);
			$work_details = $this->db->get('work_expierance_mstr')->result_array();

			$output_data['test'] = false;
			$output_data['candidate'] = $cand_details;
			$output_data['education'] = $education_details;
			$output_data['work'] = $work_details;

			$this->generated_candidate_pdf($output_data);
			setcookie("success_msg", "Congratualation! <br> You have successfully registered.", time()+20);
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url() . 'exam/logout');
		}
	}

	/* Exam Result Session store*/
	public function startExam($query_question = null, $click = null) {
		if ($this->is_logged_in()) {

			$cand_id = $_SESSION['cand_detail']['cand_id'];
			$apt_id = $_SESSION['cand_detail']['aptitude_id'];
			$exam_status = $this->exam_m->get_exam_status($cand_id);
			if ($exam_status[0]['start_or_end'] == "end") {
				redirect(base_url() . 'exam/logout');
			}
			$selected_cat_id = $_SESSION['cand_detail']['ques_category_id'];
			if ($selected_cat_id == 0) {
				$data2 = true;
				$this->load->view('exam/exam2', $data2);
			}

			$cand_id = $_SESSION['cand_detail']['cand_id'];
			$Invite_Id = $_SESSION['cand_detail']['invite_id'];
			$is_success = false;
			$question_list = $question = $answers = $output_data = [];
			$current_question = null;
			$is_valid_question = false;
			$selected_cat_id = $_SESSION['cand_detail']['ques_category_id'];

			if (isset($selected_cat_id)) {
				$quiz_data = boolval($this->session->has_userdata('quiz_data'));
				
				if(!$quiz_data){

					$question_list = $this->exam_m->get_already_deliver_questions($cand_id);

					$ques_category_id = $_SESSION['cand_detail']['ques_category_id'];
					$ques_category_name = $this->exam_m->get_already_deliver_questions_category($ques_category_id);

					/*$aptitude_id = $_SESSION['cand_detail']['aptitude_id'];
					$aptitide_question_count = $this->exam_m->get_already_deliver_aptitudeCount($cand_id,$aptitude_id);*/
					
					if (!empty($question_list)) {
							$total_no_question = count($question_list);
							$this->session->set_userdata('total_no_of_question', $total_no_question);
						
						if ($apt_id != NULL) {
							/*$already_deliver_aptitude = $this->exam_m->get_already_deliver_aptitudequestions($cand_id, $apt_id);*/
							$aptitude_id = $_SESSION['cand_detail']['aptitude_id'];
							$aptitide_question_count = $this->exam_m->get_already_deliver_aptitudeCount($cand_id,$aptitude_id);
							$this->session->set_userdata('total_apptitude_question', $aptitide_question_count);
						}

						//if (!empty($question_list)) {
							$current_question = 0;
							$quiz_data = [
								'question_list' => array_column($question_list, 'question_id'),
								'current_question' => $current_question,
								'answers' => $answers,
							];

							$get_attempted_que = $this->exam_m->get_attempted_que1($cand_id, $Invite_Id);
							
							$this->session->set_userdata(['quiz_data' => $quiz_data]);	
							$this->session->set_userdata('ques_category_name', $ques_category_name);
							$this->session->set_userdata('attemptedQue', $get_attempted_que);

						//}

					}

				//}

				//if (!$quiz_data) {
				if (empty($question_list)) {
					$this->db->order_by('rand()');
					$this->db->limit(25);
					$this->db->where('technology', $selected_cat_id);
					$question_list = $this->db->get('questions_mstr')->result_array();

					if ($apt_id != NULL) {
						$this->db->order_by('rand()');
						$this->db->limit(10);
						$this->db->where('technology', $apt_id);
						$question_list_apt = $this->db->get('questions_mstr')->result_array();
						$question_list = array_merge($question_list_apt, $question_list);
						$this->session->set_userdata('total_apptitude_question', count($question_list_apt));
					}

					$total_no_question = count($question_list);
					$this->session->set_userdata('total_no_of_question', $total_no_question);
 
					if (!empty($question_list)) {
						$current_question = 0;
						$quiz_data = [
							'question_list' => array_column($question_list, 'id'),
							'current_question' => $current_question,
							'answers' => $answers,
						];
						$this->session->set_userdata(['quiz_data' => $quiz_data]);
					}
					$question_ids = $quiz_data['question_list'];

					$total_q = count($question_ids);
					$ans = array();

					/*FOR STORE WHOLE ARRAY**********/
					foreach ($question_list as $value) {

						$this->db->select('answer_id');
						$this->db->where('question_id', $value['id']);
						$query_ans = $this->db->get('answers_mstr')->row_array();
						$ans1 = $query_ans['answer_id'];

						$data1 = array(
							'cand_id' => $cand_id,
							'question_id' => $value['id'],
							//'cat_id' => $selected_cat_id,
							'cat_id' => $value['technology'],
							'correct_answer_id' => $ans1,
							'invite_id' => $Invite_Id,
						);

						$this->db->insert('exam_result', $data1);
					}

					for ($i = 0; $i < $total_no_question; $i++) {
						$this->db->select('answer_id');
						$this->db->where('question_id', $question_ids[$i]);
						$query_ans = $this->db->get('answers_mstr')->row_array();
						$ans[] = $query_ans['answer_id'];
					}

					for ($i = 0; $i < $total_q; $i++) {
						$data = array('cand_id' => $cand_id,
							'question_id' => $question_ids[$i],
							'cat_id' => $selected_cat_id,
							'correct_answer_id' => $ans[$i],
						);
					}
				}//end empty question list if condition
			}//End quiz test check if condition	

				$quiz_data = $this->session->userdata('quiz_data');
				if (isset($quiz_data) && !empty($quiz_data)) {

					$question_list = $quiz_data['question_list'];
					$current_question = $quiz_data['current_question'];

					$answers = $quiz_data['answers'];
					if (!is_null($query_question) && array_key_exists(intval($query_question), $question_list)) {
						$current_question = intval($query_question);
					} else {
						$current_question = $quiz_data['current_question'];
					}

					if (isset($_POST) && !empty($_POST) && !empty($_POST['answer_array'])) {
						$prev_session = ($this->session->userdata('quiz_data'));
						$is_current_que_ava = false;
						if (count($prev_session['answers']) > 0) {
							foreach ($prev_session['answers'] as $preans) {
								if (array_key_exists($_POST['c_hidden_que_id'], $preans)) {
									unset($preans[$_POST['c_hidden_que_id']]);
									$is_current_que_ava = true;
								}
							}
							$quiz_data = [
								'question_list' => $question_list,
								'current_question' => $current_question,
								'answers' => $prev_session['answers'],
								'category' => $selected_cat_id,
							];
							$this->session->set_userdata(['quiz_data' => $quiz_data]);
						}
						if ($quiz_data['current_question'] == (count($question_list) - 1)) {

							$answers[] = [$question_list[$current_question] => $_POST['answer_array']];

							$current_question = intval($quiz_data['current_question']) + 1;

							$quiz_data = [
								'question_list' => $question_list,
								'current_question' => $current_question,
								'answers' => $answers,
								'category' => $selected_cat_id,
							];

							$this->session->set_userdata(['quiz_data' => $quiz_data]);
							$is_valid_question = true;
							redirect(base_url() . 'exam/result');
						} else {
							$answers[] = [$question_list[$current_question] => $_POST['answer_array']];
							$current_question = intval($quiz_data['current_question']) + 1;

							$quiz_data = [
								'question_list' => $question_list,
								'current_question' => $current_question,
								'answers' => $answers,
								'category' => $selected_cat_id,
							];

							$this->session->set_userdata(['quiz_data' => $quiz_data]);

							$is_valid_question = true;

						}
					} else {
						$is_valid_question = true;
					}
				} else {
					//$is_valid_question = true;
				}

				if ($is_valid_question) {

					$this->db->select('*');
					$this->db->where('id', $question_list[$current_question]);
					$query_question = $this->db->get('questions_mstr')->row_array();

					$this->db->select('*');
					$this->db->where('question_id', $query_question['id']);
					$query_options = $this->db->get('options')->result_array();

					$question = [
						'question' => $query_question,
						'question_options' => $query_options,
					];
					$is_success = true;
				}

				$output_data = compact('is_success', 'question_list', 'current_question', 'question');

				//---For store pre selected options - dhrumi
				$this->load->model('exam_m');
				$current_question1 = $query_question['id'];
				$current_usr1 = $cand_id;
				$current_answ = $this->exam_m->get_current_ans($current_usr1, $current_question1, $Invite_Id);
				$get_attempted = $this->exam_m->get_attempted_que_list($current_usr1, $selected_cat_id, $Invite_Id);

				//---For store pre selected options - dhrumi ---//

				$data['output_data'] = $output_data;
				$data['current_answ'] = $current_answ;
				$data['attempted_que'] = $get_attempted;

				$data['page_title'] = "Online Test";

				$this->load->view('exam/exam2', $data);

			}
		} else {
			redirect(base_url() . 'exam');
		}
	}
	/* Exam Result Session store end. */
	public function store_answer() {

		$var = $this->session->userdata;
		$cand_id = $_SESSION['cand_detail']['cand_id'];
		$cat = $_SESSION['cand_detail']['ques_category_id'];
		$Invite_Id = $_SESSION['cand_detail']['invite_id'];

		if ($cat == "") {
			$cat = $_SESSION['cand_detail']['ques_category_id'];
		}
		//echo "<pre>"; print_r($var); die;
		//$cat = $selected_cat_id[0]['ques_category_id'];
		$que_id = $_POST['u_que'];
		$ans_id = $_POST['u_ans'];

		$this->load->model('exam_m');
		$right_ans_of_current_question = $this->exam_m->get_right_ans($que_id);
		if ($right_ans_of_current_question) {
			$correct_answer = $right_ans_of_current_question[0]['answer_id'];
		} else {
			$correct_answer = 0;
		}

		$data1 = array(
			'cand_id' => $cand_id,
			'question_id' => $que_id,
			'cand_ans_id' => $ans_id,
			// 'cat_id' => $cat,
			'correct_answer_id' => $correct_answer,
			'invite_id' => $Invite_Id,
		);

		$current_answ = $this->exam_m->get_current_ans($cand_id, $que_id, $Invite_Id);
		if (empty($current_answ)) {
			$this->db->insert('exam_result', $data1);
		} else {
			$this->db->where('question_id', $que_id);
			$this->db->where('invite_id', $Invite_Id);
			//$this->db->where('cat_id', $cat);
			$this->db->where('cand_id', $cand_id);
			$this->db->update('exam_result', $data1);
		}

		//for attempted
		//$get_attempted_que = $this->exam_m->get_attempted_que($cand_id,$cat,$Invite_Id);
		$get_attempted_que = $this->exam_m->get_attempted_que1($cand_id, $Invite_Id);
		$this->session->set_userdata('attemptedQue', $get_attempted_que);
		return;
		exit;
	}

	public function findKey($array, $keySearch) {
		foreach ($array as $key => $item) {
			if ($key == $keySearch) {
				//echo 'yes, it exists';
				return true;
			} else {
				if (is_array($item) && $this->findKey($item, $keySearch)) {
					return true;
				}
			}
		}

		return false;
	}

	public function result() {
		$this->session->unset_userdata('attemptedQue');
		$this->session->set_userdata('Quiz_End', "true");

		$output_data = array();
		$marks = 0;
		$wrong = 0;

		$cand_id = $_SESSION['cand_detail']['cand_id'];
		$cat = $_SESSION['cand_detail']['ques_category_id'];
		$Invite_Id = $_SESSION['cand_detail']['invite_id'];
		$apt_id = $_SESSION['cand_detail']['aptitude_id'];

		$sessiondata = $this->session->userdata('quiz_data');
		$current_user = $cand_id;
		$category = $cat;
		$end_quiz = $this->exam_m->quiz_status_change($cand_id, "end");
		$total_questions = count($sessiondata['question_list']);
		$result_current_exam = $this->exam_m->get_exam_result($current_user, $category, $apt_id, $Invite_Id);
		$total_attemped_question = count($result_current_exam);
		$correct_answer = 0;
		$wrong_ans = 0;
		$question_total = 0;

		$total_apptitude_question = 0;
		$total_apptitude_correct_ans = 0;
		$total_apptitude_attempted_question = 0;
		$total_technical_attempted_question = 0;

		//if any attempted que, otherwise all are 0
		if ($result_current_exam != "") {
			foreach ($result_current_exam as $ce => $value) {
				$question_total++;
				if ($value['cand_ans_id'] == $value['correct_answer_id']) {
					$correct_answer++;
					if ($apt_id == $value['cat_id']) {
						$total_apptitude_correct_ans++;
					}
				} else {
					$wrong_ans++;
				}

				if ($apt_id == $value['cat_id']) {
					$total_apptitude_question++;
				}

				if ($value['cand_ans_id'] != "") {
					if ($apt_id == $value['cat_id']) {
						$total_apptitude_attempted_question++;
					} else {
						$total_technical_attempted_question++;
					}
				}
			}
		}

		if (isset($sessiondata) && !empty($sessiondata)) {

			foreach ($sessiondata['answers'] as $fillque) {
				foreach ($fillque as $key => $value) {
					if (count($value) > 1) {
						$c = 0;
						$qid = $key;
						$this->db->select('answer_id')
							->from('answers_mstr')
							->where('question_id', $key);
						$result = $this->db->get()->result_array();
						foreach ($value as $key => $signle_chk) {
							if (count($result) > 0) {
								foreach ($result as $key => $res) {
									if ($signle_chk == $res['answer_id']) {
										$c++;
									}
								}
							}
						}
						if ($c == count($result) && count($value) == count($result)) {

							$marks++;

						} else {
							if ($wrong < ($total_questions)) {
								$wrong++;
							}

						}
					} else {
						// multichoice false.
						$this->db->select('answer_id')
							->from('answers_mstr')
							->where('question_id', $key);
						$result = $this->db->get()->result_array();
						if (count($result) > 0) {
							if ($value[0] == $result[0]['answer_id']) {
								$marks++;
							} else if ($value[0] != $result[0]['answer_id']) {
								if ($wrong < ($total_questions)) {
									$wrong++;
								}
							}

						}
					}

				}

			}

			// Not attended question.
			foreach ($sessiondata['question_list'] as $value) {

				if (!$this->findKey($sessiondata['answers'], $value)) {
					if ($wrong < ($total_questions)) {
						$wrong++;
					}

				}
			}

			//Quiz end
			$data11 = array('Quiz_Start' => "end");
			/*ADDED BY PRAGNESH PATEL*/
			$current_user = $cand_id;
			$category_id = $cat;
			$apt_id = $_SESSION['cand_detail']['aptitude_id'];
			if ($apt_id != NULL) {
				$ids = array($category_id, $apt_id);
				$this->db->where_in('technology', $ids);
			} else {
				$this->db->where('technology', $category_id);
			}

			$this->db->join('exam_result',
				'exam_result.cand_id = "' . $current_user . '" and exam_result.invite_id = "' . $Invite_Id . '"  AND questions_mstr.id = exam_result.question_id', "inner join");
			$this->db->join('answers_mstr', 'questions_mstr.id = answers_mstr.question_id', "right");
			$this->db->order_by('exam_result.id');
			$question_list = $this->db->get('questions_mstr')->result_array();

			$correct_ans = array();
			foreach ($question_list as $key => $value) {
				$this->db->where('question_id', $value['id']);
				$answer_list = $this->db->get('exam_result')->result_array();
				$correct_ans = $answer_list;
			}

			$ans_options[] = array();
			foreach ($question_list as $key => $value) {
				$this->db->where('question_id', $value['id']);
				$answer_list_opt = $this->db->get('options')->result_array();
				$ans_options[] = $answer_list_opt;
			}

			$total_no_of_question = $this->session->userdata('total_no_of_question');
			$data['question_list'] = $question_list;
			$data['answer_list'] = $correct_ans;
			$data['option_list'] = $ans_options;
			//$output_data["total_questions"] = $question_total;
			$output_data["total_questions"] = $total_no_of_question;
			$output_data["wrong_total"] = $wrong_ans;
			$output_data["marks"] = $correct_answer;
			$output_data["category_id"] = $category_id;

			$aptitude_id = $_SESSION['cand_detail']['aptitude_id'];
			$output_data['test'] = true;
			$output_data['technical_test'] = $_SESSION['ques_category_name'][0]['category_name'];

			$output_data["que_cat_data"] = get_specific_que_category(array(), true);
			if ($apt_id != null) {
				$key = array_search($apt_id, array_column($output_data["que_cat_data"], 'cat_id'));
				if ($key !== false) {
					$output_data['aptitude_test'] = $output_data["que_cat_data"][$key]['category_name'];
				}
			}

			$output_data['total_apptitude_attempted_question'] = $total_apptitude_attempted_question;
			$output_data['total_technical_attempted_question'] = $total_technical_attempted_question;

			$output_data['total_apptitude_question'] = $total_apptitude_question;
			$output_data['total_technical_question'] = ($total_no_of_question - $total_apptitude_question);

			$output_data['total_apptitude_correct_ans'] = $total_apptitude_correct_ans;
			$output_data['total_technical_correct_ans'] = ($correct_answer - $total_apptitude_correct_ans);

			/*Start code for store candidate results in json formate*/
			$cand_result_json = array('total_apptitude_attempted_question' => $output_data['total_apptitude_attempted_question'], 'total_apptitude_question' => $output_data['total_apptitude_question'], 'total_apptitude_correct_ans' => $output_data['total_apptitude_correct_ans'], 'total_technical_attempted_question' => $output_data['total_technical_attempted_question'], 'total_technical_question' => $output_data['total_technical_question'],'total_technical_correct_ans' => $output_data['total_technical_correct_ans'], 'total_questions' => $output_data["total_questions"], 'marks' => $output_data["marks"], 'technical_test' => $output_data['technical_test'], 'aptitude_test' => $output_data['aptitude_test']);
			$store_json_data = json_encode($cand_result_json);
			$this->exam_m->update_candidate_json_data($cand_id,$store_json_data);
			/*End code*/

			$this->db->select('t1.*, t2.car_name as cand_applied_for');
			$this->db->from('candidate t1');
			$this->db->where('cand_id', $cand_id);
			$this->db->join('user_career t2', 't1.cand_applied_for = t2.car_id', "inner join");
			$cand_details = $this->db->get()->row_array();

			$cand_level_list = $this->config->item("app_settings_5");
			$key = array_search($cand_details['cand_level'], array_column($cand_level_list, 'key'));
			if ($key !== false) {
				$cand_details['cand_level'] = $cand_level_list[$key]['value'];
			}

			$notice_list = $this->config->item("notice_period");
			$key = array_search($cand_details['cand_notice_period'], array_column($notice_list, 'key'));
			if ($key !== false) {
				$cand_details['cand_notice_period'] = $notice_list[$key]['value'];
			}

			$this->db->where('cand_id', $cand_id);
			$education_details = $this->db->get('education_qualification_mstr')->result_array();

			$this->db->where('cand_id', $cand_id);
			$work_details = $this->db->get('work_expierance_mstr')->result_array();

			$output_data['candidate'] = $cand_details;
			$output_data['education'] = $education_details;
			$output_data['work'] = $work_details;

			$this->generated_candidate_pdf($output_data);
			$data['output_data'] = $output_data;
			// echo "<pre>";
			// print_r($data);
			// exit;
			// save result data to db.
			if ($this->exam_m->saveResult($output_data)) {
				$this->load->view('exam/result2', $data);
			} else {

				$this->load->view('exam');
			}
		} else {
			redirect(base_url() . 'exam');
		}
	}

	public function generated_candidate_pdf($data = null) {
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$applicant_folder_name = "applicants/";
		$return_value = FALSE;
		if (isset($data) && !empty($data)) {
			try {
				$this->load->library('Pdf');
				$candidate_form_path = $this->config->item("candidate_form_path");

				$desination_path = $candidate_form_path;
				if (!file_exists($desination_path)) {
					mkdir($desination_path);
				}
				$desination_path = $desination_path . $data['candidate']['cand_id'] . '_candidate' . ".pdf";
				if (file_exists($desination_path)) {
					unlink($desination_path);
				}

				$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
				$pdf->SetPrintHeader(false);
				$pdf->SetPrintFooter(false);
				$pdf->SetTitle('Innvonix Techonology');
				$pdf->SetTopMargin(10);
				$pdf->setFooterMargin(30);
				$pdf->SetAutoPageBreak(true);
				$pdf->SetAuthor("Innvonix Techonology");
				$pdf->SetDisplayMode('real', 'default');
				$pdf->SetFont('helvetica', '', 10);
				$pdf->AddPage();

				$html = $this->load->view('templates/candidate_form', $data, TRUE);
				// output the HTML content
				$pdf->writeHTML($html, true, false, true, false, '');
				$pdf->Output(FCPATH . $desination_path, 'F');
				
				$file_path = FCPATH . $desination_path;
				$file = pathinfo($file_path);
				$file_extension = $file['extension'];
				//check folder is exists or not
				if($data['candidate']['cand_aws_folder']){
					$folder_name = $data['candidate']['cand_aws_folder'];
				}else{
					$folder_name = create_candidate_s3_folder($data['candidate']['cand_first_name'],$data['candidate']['cand_last_name'], $applicant_folder_name);
				}
				$s3_file = create_candidate_s3_file($data['candidate']['cand_first_name'],$data['candidate']['cand_last_name'],$file_extension,"form");
				$upload = $this->s3_upload->upload_file($file_path, $folder_name, $s3_file);

				if($upload){
					$result_data = array(
						'cand_result' => $s3_file,
					);
					if(empty($data['candidate']['cand_aws_folder'])){
						$result_data['cand_aws_folder'] = $folder_name;
					}
					$this->db->where('cand_id', $data['candidate']['cand_id']);
					$this->db->update('candidate', $result_data);
				}
				if (file_exists($desination_path)) {
					unlink($desination_path);
				}
				$return_value = true;
			} catch (Exception $exc) {
				$return_value = false;
				$this->auth->set_error_message($exc->getTraceAsString());
			}
		}
		return $return_value;
	}

	public function logout() {
		$end_quiz = $this->exam_m->quiz_status_change($_SESSION['cand_detail']['cand_id'], "end");
		$this->session->sess_destroy();
		redirect(base_url() . 'exam');
	}

}
