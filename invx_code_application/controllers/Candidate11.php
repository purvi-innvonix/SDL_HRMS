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
		$this->load->model("candidate_m");

		if (!($this->auth->is_privileged($this->candidate_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->candidate_m->cnt,
			"child" => $this->candidate_m->child,
		);
		$child = $this->candidate_m->child["cnt_1_2"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
			$output_data["get_candidate_data"] = $this->candidate_m->get_candidate_data();
//        echo '<pre>';
			//        print_r($output_data);
			//        exit;

			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate_management/index";
			$data['page_title'] = ucwords($this->candidate_m->cnt["full_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function post() {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->candidate_m->cnt,
			"child" => $this->candidate_m->child,
		);
		$child = $this->candidate_m->child["cnt_1_2"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				/* echo '<pre>';
					                  print_r($_POST);
				*/
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cand_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'cand_middle_name', 'label' => 'Middle Name', 'rules' => 'trim'),
						array('field' => 'cand_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'cand_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'cand_contact_no_1', 'label' => 'Contact Number', 'rules' => 'trim|numeric'),
						array('field' => 'cand_contact_no_2', 'label' => 'Alternate Number', 'rules' => 'trim|numeric'),
						array('field' => 'cand_applied_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_level', 'label' => 'Level', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_expectation', 'label' => 'Expectation', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_exp_year', 'label' => 'Experience Year', 'rules' => 'trim|numeric'),
						array('field' => 'cand_exp_month', 'label' => 'Experience Month', 'rules' => 'trim|numeric'),
						array('field' => 'cand_ctc', 'label' => 'CTC', 'rules' => 'trim|numeric'),
						array('field' => 'cand_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_interview_time', 'label' => 'Interview Time', 'rules' => 'trim|required'),
						array('field' => 'cand_taken_by', 'label' => 'Interview Taken By', 'rules' => 'trim|required|numeric'),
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
							$this->auth->set_status_message("Candidate interview information has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . $this->candidate_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();

			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate_management/post_put";
			$data['page_title'] = "Add " . ucwords($this->candidate_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->candidate_m->cnt,
			"child" => $this->candidate_m->child,
		);
		$child = $this->candidate_m->child["cnt_1_2"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->candidate_m->is_exits($id)) {
					$this->auth->set_error_message("Request candidate has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . $this->candidate_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request candidate has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->candidate_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cand_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'cand_middle_name', 'label' => 'Middle Name', 'rules' => 'trim'),
						array('field' => 'cand_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'cand_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'cand_contact_no_1', 'label' => 'Contact Number', 'rules' => 'trim|numeric'),
						array('field' => 'cand_contact_no_2', 'label' => 'Alternate Number', 'rules' => 'trim|numeric'),
						array('field' => 'cand_applied_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_level', 'label' => 'Level', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_expectation', 'label' => 'Expectation', 'rules' => 'trim|required|numeric'),
						array('field' => 'cand_exp_year', 'label' => 'Experience Year', 'rules' => 'trim|numeric'),
						array('field' => 'cand_exp_month', 'label' => 'Experience Month', 'rules' => 'trim|numeric'),
						array('field' => 'cand_ctc', 'label' => 'CTC', 'rules' => 'trim|numeric'),
						array('field' => 'cand_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|required|callback_date_check'),
						array('field' => 'cand_interview_time', 'label' => 'Interview Time', 'rules' => 'trim|required'),
						array('field' => 'cand_taken_by', 'label' => 'Interview Taken By', 'rules' => 'trim|required|numeric'),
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
						if ($this->candidate_m->put($id)) {
							$this->auth->set_status_message("Candidate interview information has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . $this->candidate_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->candidate_m->get_candidate_data($id);
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request candidate information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->candidate_m->cnt["url"]);
			}
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();

			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate_management/post_put";
			$data['page_title'] = "Update " . ucwords($this->candidate_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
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
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$output_data = array();
			$output_data["cnt_settings"] = array(
				"cnt" => $this->candidate_m->cnt,
				"child" => $this->candidate_m->child,
			);
			$child = $this->candidate_m->child["cnt_1_2"];
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->candidate_m->is_exits($id)) {
						$message = "candidate information has been not found";
					}
					if ($this->candidate_m->delete($id)) {
						$message = "candidate information has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing candidate";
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

	public function feedback() {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->candidate_m->cnt,
			"child" => $this->candidate_m->child,
		);
		$child = $this->candidate_m->child["cnt_1_1"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
			$user_id = $this->candidate_m->current_user["uacc_id"];
			$where_in = array(
				array("key" => "t1.cand_taken_by", "value" => $user_id),
			);
			$output_data["get_candidate_data"] = $this->candidate_m->get_candidate_data(NULL, $where_in);

			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate_management/index_feedback";
			$data['page_title'] = ucwords($child["full_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put_feedback($id = NULL) {
		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $this->candidate_m->cnt,
			"child" => $this->candidate_m->child,
		);
		$child = $this->candidate_m->child["cnt_1_1"];
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->candidate_m->is_exits($id)) {
					$this->auth->set_error_message("Request candidate has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . $this->candidate_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request candidate has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->candidate_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'cfbk_basic_skill', 'label' => 'Basic Skill', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_technical_skill', 'label' => 'Technical Skill', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_knowledge_deepness', 'label' => 'Knowledge Deepness', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_representation_skill', 'label' => 'Representation Skill', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_overall_skill', 'label' => 'Overall Skill', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_relevent_work_exp', 'label' => 'Relevent Work Exp.', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_communication_skill', 'label' => 'Communication Skill', 'rules' => 'trim|required|numeric'),
						array('field' => 'cfbk_comment', 'label' => 'Feedback Comment', 'rules' => 'trim'),
						array('field' => 'cfbk_is_technical', 'label' => 'technical round clear', 'rules' => 'trim|numeric'),
						array('field' => 'cfbk_is_practical', 'label' => 'practical round clear', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->candidate_m->put_feedback($id)) {
							$this->auth->set_status_message("Candidate interview information has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . $this->candidate_m->cnt["url"] . "feedback/");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->candidate_m->get_candidate_data($id);
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request candidate information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . $this->candidate_m->cnt["url"]);
			}
			$output_data['interview_taken_user_list'] = $this->candidate_m->get_interview_taken_user_list();
			$output_data['apply_for_list'] = $this->candidate_m->get_apply_for_list();

			$data['output_data'] = $output_data;
			$data['main_content'] = "candidate_management/put_feedback";
			$data['page_title'] = "Update " . ucwords($child["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}
