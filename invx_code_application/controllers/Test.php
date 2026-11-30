<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Test extends My_CI_controller {

	public function index() {

		//$cand_id = $this->session->userdata('cand_id');

		if (isset($_POST) & !empty($_POST)) {
			$c = 0;
			$total = 0;
			$totalchk = 0;
			// echo "<pre>";
			// print_r($_POST);
			foreach ($_POST as $key => $ans_data) {
				if (is_array($ans_data)) {
					$c = 0;
					foreach ($ans_data as $key => $ans) {

						if (strpos($ans, ',') !== FALSE) {
							$val = explode(",", $ans);
							$this->db->select('answer_id')
								->from('answers_mstr')
								->where('question_id', $val[1]);
							$result = $this->db->get()->result_array();

							if (count($result) > 0) {

								foreach ($result as $key => $res) {
									//print_r($res);
									if ($val[0] == $res['answer_id']) {
										$c++;
									}
								}
							}

						}
						if ($c == count($result) && count($ans_data) == count($result)) {
							$totalchk++;
						}
					}

				} else {

					if (strpos($ans_data, ',') !== FALSE) {
						$val = explode(",", $ans_data);
						$this->db->select('answer_id')
							->from('answers_mstr')
							->where('question_id', $val[1]);
						$result = $this->db->get()->result_array();
						//print_r($val[1]);exit;
						if (count($result) > 0) {
							if ($val[0] == $result[0]['answer_id']) {
								$total++;
							}
						}

					} else {

					}

				}
			}
			echo "<center><h3 style='color:green;text-align:cener;'>Test Submitted successfully..!</h3><div style='margin-bottom: 15px;'>Your Score is : " . ($total + $totalchk) . "</div>";
			echo "<a href='" . base_url() . "question'><button style='background: rgb(0, 119, 204) none repeat scroll 0% 0%; color: rgb(255, 255, 255); border-radius: 12px; border: medium none; padding: 11px; width: 10%; cursor: pointer;'>Go Back</button></a></center>";
			// $addtotal = array('candidate_score' => $total);
			// $this->db->where('cand_id', $_POST['userid']);
			// $this->db->update('candidate', $addtotal);

			exit;

		}
		if (isset($cand_id) && strlen($cand_id) > 0) {
			$this->load->model('test_m');
			$applitudeQuestions = $this->test_m->getApplitudeQuestions();
			$departmentalQuestions = $this->test_m->departmentalQuestions($cand_id);
			$output_data = array();
			$output_data['applitudeQuestions'] = $applitudeQuestions;
			$output_data['departmentalQuestions'] = $departmentalQuestions;
			$data['output_data'] = $output_data;
			$data['main_content'] = "test_view/test";
			$data['page_title'] = "Online Test";
			$this->load->view('test_view/test', $data);

		} else {
			redirect(base_url_cnt());
		}
	}
}
