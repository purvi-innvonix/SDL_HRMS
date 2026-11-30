<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Question_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_1_3";
		$this->cnt = $this->cnt_settings["cnt_1"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

	}
	public function index() {
		return true;
	}

	public function put($modal_data = NULL) {
		if (isset($modal_data) && intval($modal_data)) {

			$this->db->trans_begin();

			$this->db->where('question_id', $modal_data['ques_id']);
			$this->db->delete('options');

			$this->db->where('question_id', $modal_data['ques_id']);
			$this->db->delete('answers_mstr');

			// question update
			if (isset($modal_data['question_text']) && !is_null($modal_data['question_text'])) {
				$modal_data['question_text'] = htmlspecialchars($modal_data['question_text']);
			}
			$que_data = array(
				'question_type' => ((isset($modal_data['que_type']) && !is_null($modal_data['que_type'])) ? $modal_data['que_type'] : NULL),
				'question_text' => ((isset($modal_data['question_text']) && !is_null($modal_data['question_text'])) ? $modal_data['question_text'] : NULL),
				"technology" => $modal_data['dept'],
				'state' => 1,

			);
			$this->db->where("id", $modal_data['ques_id']);
			$this->db->update("questions_mstr", $que_data);
			$que_id = $modal_data['ques_id'];

			// option adding.
			if ($modal_data['que_type'] == 'MCQ Single Choice') {
				$i = 0;
				foreach ($modal_data['answer_options'] as $key => $answer_option) {
					$ans_data = array(
						'question_id' => $que_id,
						'option_text' => htmlentities($answer_option, ENT_QUOTES),
						'state' => 1,
					);
					$this->db->insert("options", $ans_data);
					if ($answer_option == $modal_data['answer_select']) {
						$ans_select_id = $this->db->insert_id();
					}
				}
				// fetach correct answer data
				$ans_data = array(
					'question_id' => $que_id,
					'answer_id' => $ans_select_id,
				);
				$this->db->insert("answers_mstr", $ans_data);

				// update correct answer into question master
				$ans_data1 = array(
					'true_ans' => $ans_select_id,
				);
				$this->db->where('id', $que_id);
				$this->db->update("questions_mstr", $ans_data1);

				// update correct answer into exam result
				/*$ans_data1 = array(
					'correct_answer_id' => $ans_select_id,
				);
				$this->db->where('question_id', $que_id);
				$this->db->update("exam_result", $ans_data1);*/

			} else {
				$i = 0;
				$array_ans1 = array();
				foreach ($modal_data['answer_options'] as $key => $answer_option) {
					$ans_data = array(
						'question_id' => $que_id,
						'option_text' => htmlentities($answer_option, ENT_QUOTES),
						'state' => 1,
					);
					$this->db->insert("options", $ans_data);
					if (in_array($answer_option, $modal_data['answer_select_chk'])) {
						$array_ans1[] = $this->db->insert_id();
					}
				}
				$ans_data = array(
					'question_id' => $que_id,
					'answer_id' => implode(",", $array_ans1),
				);
				$this->db->insert("answers_mstr", $ans_data);

				// update correct answer into question master
				$ans_data1 = array(
					'true_ans' => implode(",", $array_ans1),
				);
				$this->db->where('id', $que_id);
				$this->db->update("questions_mstr", $ans_data1);

				// update correct answer into exam result
				/*$ans_data1 = array(
					'correct_answer_id' => implode(",", $array_ans1),
				);
				$this->db->where('question_id', $que_id);
				$this->db->update("exam_result", $ans_data1);*/
			}
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
			} else {
				$this->db->trans_commit();
				$return_value = TRUE;
			}
		} else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}
		return $return_value;

	}

	// adding question.
	public function postnew($modal_data = NULL, $flag1) {
		if (isset($modal_data) && intval($modal_data)) {
			$this->db->trans_begin();
			// question adding
			if (isset($modal_data['question_text']) && !is_null($modal_data['question_text'])) {
				$modal_data['question_text'] = htmlspecialchars($modal_data['question_text']);
			}
			$que_data = array(
				'question_type' => ((isset($modal_data['que_type']) && !is_null($modal_data['que_type'])) ? $modal_data['que_type'] : NULL),
				'question_text' => ((isset($modal_data['question_text']) && !is_null($modal_data['question_text'])) ? $modal_data['question_text'] : NULL),
				"technology" => $modal_data['dept'],
				'state' => 1,

			);
			$this->db->insert("questions_mstr", $que_data);
			$que_id = $this->db->insert_id();

			// option adding.
			if ($modal_data['que_type'] == 'MCQ Single Choice') {
				$i = 0;
				foreach ($modal_data['answer_options'] as $key => $answer_option) {
					$ans_data = array(
						'question_id' => $que_id,
						'option_text' => htmlentities($answer_option, ENT_QUOTES),
						'state' => 1,
					);
					$this->db->insert("options", $ans_data);
					if ($answer_option == $modal_data['answer_select']) {
						$ans_select_id = $this->db->insert_id();
					}
				}
				//echo '<pre>';
				//print_r($modal_data['answer_options']);exit;
				// fetach correct answer data
				$ans_data = array(
					'question_id' => $que_id,
					'answer_id' => $ans_select_id,
				);
				$this->db->insert("answers_mstr", $ans_data);
				$ans_data1 = array(
					'true_ans' => $ans_select_id,
				);
				$this->db->where('id', $que_id);
				$this->db->update("questions_mstr", $ans_data1);
			} else {
				$i = 0;
				$array_ans1 = array();
				foreach ($modal_data['answer_options'] as $key => $answer_option) {
					$ans_data = array(
						'question_id' => $que_id,
						'option_text' => htmlentities($answer_option, ENT_QUOTES),
						'state' => 1,
					);
					$this->db->insert("options", $ans_data);
					if (in_array($answer_option, $modal_data['answer_select_chk'])) {
						$array_ans1[] = $this->db->insert_id();
					}
				}
				$ans_data = array(
					'question_id' => $que_id,
					'answer_id' => implode(",", $array_ans1),
				);

				$this->db->insert("answers_mstr", $ans_data);
				$ans_data1 = array(
					'true_ans' => implode(",", $array_ans1),
				);

				$this->db->where('id', $que_id);
				$this->db->update("questions_mstr", $ans_data1);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
			} else {
				$this->db->trans_commit();
				$return_value = TRUE;
			}
		} else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}
		return $return_value;
	}

}
