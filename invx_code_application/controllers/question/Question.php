<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Question extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("question/question_m");

		if (!($this->auth->is_privileged($this->question_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->question_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_3_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$this->load->vars("active_menu_key", "cnt_1_3_1");
		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question/index";
		$data['page_title'] = ucwords($this->question_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function post() {

		$cnt = $this->question_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($_POST) && !is_null($_POST) && !empty($_POST)) {

				if ($_POST['que_type'] == 'MCQ Multi Choice') {
					array_shift($_POST['answer_options']);
				} else {
					array_pop($_POST['answer_options']);
				}

				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) && !is_null($_POST)) {
					$input = $this->input->post();
					if ($_POST['que_type'] == 'MCQ Multi Choice') {

						if (isset($_POST['answer_select_chk']) && !empty($_POST['answer_select_chk'])) {
							if (isset($_POST['answer_options'])) {

								//$this->form_validation->set_rules('answer_options[]', "Options", "trim|required");
								//$this->form_validation->set_rules('answer_select', "answer", "trim|required");

								//if ($this->form_validation->run() === true) {
								$flag1 = "addNewQ";
								$is_added = $this->question_m->postnew($input, $flag1);

								if ($is_added) {
									$this->auth->set_status_message("Question Added successfully");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect(base_url() . "question/question");
								} else {
									$this->auth->set_error_message("Unsuccessfully Add operation. Something went wrong");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect(base_url() . "question/question/post");
								}
								// } else {
								// 	$this->auth->set_error_message("Please Correct the form error");
								// }

							} else {
								//$this->auth->set_error_message("Answer is required.");
								$this->auth->set_error_message("Options are required.");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect(base_url() . "question/question/post");
							}

						} else {
							$this->auth->set_error_message("Answer is not selected.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "question/question/post");
						}

					} else {

						if ((isset($_POST['answer_select']) && $_POST['answer_select'] != '')) {

							if (!empty($_POST['answer_options']) && $_POST['answer_options'][0] != '') {

								$this->form_validation->set_rules('answer_options[]', "Options", "trim|required");

								if ($this->form_validation->run() === true) {
									$flag1 = "addNewQ";

									$is_added = $this->question_m->postnew($input, $flag1);

									if ($is_added) {
										$this->auth->set_status_message("Question added successfully");
										$this->session->set_flashdata($this->auth->get_messages_array());
										redirect(base_url() . "question/question");
									} else {
										$this->auth->set_error_message("Unsuccessfully Add operation. Something went wrong");
										$this->session->set_flashdata($this->auth->get_messages_array());
										redirect(base_url() . "question/question/post");
									}
								} else {
									$this->auth->set_error_message("Please Correct the form error");
								}

							} else {
								$this->auth->set_error_message("Options are required.");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect(base_url() . "question/question/post");
							}
						} else {

							$this->auth->set_error_message("Answer is not selected.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "question/question/post");

						}
					}

				}

			}
		}

		$output_data['message'] = '';
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question/post";
		$data['page_title'] = 'Add new Question';
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {

		if (isset($id) && !is_null($id)) {
			$this->db->where('id', $id);
			$this->db->delete('questions_mstr');
			echo json_encode(array("is_success" => true, "msg_string" => 'Question deleted successfully'));
			return;
		} else {
			return false;
		}

	}

	public function put($qid = NULL) {

		$cnt = $this->question_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$profile_data = array();
		$page_title = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) && !is_null($_POST) && !empty($_POST)) {

				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				//$this->form_validation->set_rules('answer_options[]', "Options", "trim|required");
				//$this->form_validation->set_rules('answer_select', "answer", "trim|required");

				//if ($this->form_validation->run() === true) {
				$input = $this->input->post();
				$is_added = $this->question_m->put($input);
				//echo $is_added;exit;
				if ($is_added) {
					$this->auth->set_status_message("Question updated successfully");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . "question/question");
				}
				//} else {
				//	$this->auth->set_error_message("Please Correct the form error");
				//}

			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->load->vars("active_menu_key", $cnt_key);
		$output_data['selected_que'] = get_all_question_detail($qid);

		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question/put";
		$data['page_title'] = ucwords($child["full_title"]);
		$this->load->view('templates/template', $data);

	}

	public function getQuestionByCategory($isFilter = NULL) {
		if (isset($isFilter) && !is_null($isFilter) && !empty($isFilter)) {
			$selected_que = get_question_by_category($_POST['selected_qcat']);
			echo json_encode($selected_que);exit;
		}
	}

	public function Upload_Que_img() {

	}

}
