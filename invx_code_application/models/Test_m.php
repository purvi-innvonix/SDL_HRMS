<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Test_m extends CI_Model {

	public function validateCandidate($candiate_no) {
		try {
			$output = array();
			$this->db->select('cand_id,cand_first_name,cand_middle_name,cand_last_name');
			$this->db->from('candidate');
			$this->db->where('cand_id', $candiate_no);
			$result = $this->db->get()->result_array();
			if (count($result) > 0) {
				$returnData = $result[0];
				$returnData["isValid"] = true;
				return $returnData;
			} else {
				return array("isValid" => false);
			}
		} catch (Exception $e) {
			return array("isValid" => false);
		}
	}
	public function getDepartmentIdByCandidateId($cand_id) {
		$this->db->select('cand_id,cand_first_name,cand_middle_name,cand_last_name');
		$this->db->from('candidate');
		$this->db->where('cand_id', $candiate_no);
		$result = $this->db->get()->result_array();
	}

	public function departmentalQuestions($cand_id, $qid = NULL) {
		//$deptId = $this->getDepartmentIdByCandidateId($cand_id);
		//echo $qid;exit;
		$deptId = 3;
		$this->db->select('id,question_text,question_type,technology')
			->from('questions_mstr')
		// ->join('options o', 'q.id = o.question_id AND o.state=1 AND q.technology=' . $deptId, 'LEFT')
			->where('technology', 3)
			->where('state', 1)
			->limit(25, 0);
		$this->db->order_by('q.id', 'RANDOM');
		// if (isset($qid) && !is_null($qid)) {
		// 	$this->db->where('q.id', $qid);
		// }

		$result = $this->db->get()->result_array();
		//echo "<pre>";
		//print_r($result);exit;
		$final_ques = array();
		$index = 0;
		foreach ($result as $key => $question) {
			$this->db->select('option_text,id as optionId')
				->from('options')
				->where('state', 1)
				->where('question_id', $question['id']);
			$option_result = $this->db->get()->result_array();
			$final_ques[$index]['id'] = $question['id'];
			$final_ques[$index]['technology'] = $question['technology'];
			$final_ques[$index]['question_text'] = $question['question_text'];
			$final_ques[$index]['question_type'] = $question['question_type'];
			$final_ques[$index]['options'] = $option_result;

			$index++;
		}
		return $final_ques;
		//echo $this->db->last_query();exit;
		// $questions = array();
		// $opt = 1;
		// $questionId = 0;
		// $i = 0;
		// foreach ($result as $res) {
		// 	if ($questionId != $res["id"]) {
		// 		$questions[$res["id"]]["id"] = $res["id"];
		// 		$questions[$res["id"]]["question_text"] = $res["question_text"]; //question_type
		// 		$questions[$res["id"]]["question_type"] = $res["question_type"];
		// 		$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);

		// 		$questions[$res["id"]]["options"][$opt] = $option;
		// 		$questionId = $res["id"];
		// 	} else {
		// 		$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);
		// 		$questions[$res["id"]]["options"][$opt] = $option;
		// 	}
		// 	$opt++;
		// }
		//return $questions;
	}
	public function getApplitudeQuestions() {

		//SELECT q.id,q.question_text,q.question_type,o.option_text,o.id FROM `questions_mstr` q JOIN options o ON (q.id=o.question_id and q.state=1 and o.state=1)

		//SELECT `q`.`id`, `q`.`question_text`, `q`.`question_type`, `o`.`option_text`, `o`.`id` as `optionId` FROM `questions_mstr` `q` JOIN `options` `o` ON `q`.`id` = `o`.`question_id` AND `o`.`state`=1 WHERE `q`.`question_type` =0 AND `q`.`state` = 1
		$this->db->select('q.id,q.question_text,q.question_type,o.option_text,o.id as optionId')
			->from('questions_mstr q')
			->join('options o', 'q.id = o.question_id AND o.state=1')
			->where('q.technology', 2)
			->where('q.state', 1);
		$result = $this->db->get()->result_array();
		$questions = array();
		$opt = 1;
		$questionId = 0;
		$i = 0;
		foreach ($result as $res) {
			if ($questionId != $res["id"]) {
				$questions[$res["id"]]["id"] = $res["id"];
				$questions[$res["id"]]["question_text"] = $res["question_text"];
				$questions[$res["id"]]["question_type"] = $res["question_type"];
				$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);
				$questions[$res["id"]]["options"][$opt] = $option;
				$questionId = $res["id"];
			} else {
				$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);
				$questions[$res["id"]]["options"][$opt] = $option;
			}
			$opt++;
		}
		return $questions;
	}

	public function getHrQuestions() {

		$this->db->select('q.id,q.question_text,q.question_type,o.option_text,o.id as optionId')
			->from('questions_mstr q')
			->join('options o', 'q.id = o.question_id AND o.state=1')
			->where('q.technology', 1)
			->where('q.state', 1);
		$result = $this->db->get()->result_array();
		$questions = array();
		$opt = 1;
		$questionId = 0;
		$i = 0;
		foreach ($result as $res) {
			if ($questionId != $res["id"]) {
				$questions[$res["id"]]["id"] = $res["id"];
				$questions[$res["id"]]["question_text"] = $res["question_text"];
				$questions[$res["id"]]["question_type"] = $res["question_type"];
				$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);
				$questions[$res["id"]]["options"][$opt] = $option;
				$questionId = $res["id"];
			} else {
				$option = array("optionId" => $res["optionId"], "option_text" => $res["option_text"]);
				$questions[$res["id"]]["options"][$opt] = $option;
			}
			$opt++;
		}
		return $questions;
	}
}
?>