<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Register extends My_CI_controller {

	public function index() {

		$cand_id = $this->session->userdata('cand_id');
		$this->load->model('candidate_m');
		$applied_for = $this->candidate_m->get_apply_for_list();
		$output_data = array();
		$output_data['applied_for'] = $applied_for;
		$data['output_data'] = $output_data;
		$this->load->view('test_view/register', $data);
	}
	public function getTest($que_id = NULL) {

		$output_data = array();
		$this->load->model('test_m');
		if (isset($_POST['dob'])) {
			$dob = DateTime::createFromFormat('d/m/Y', $_POST['dob']);
		}
		// echo "<pre>";
		// print_r($_POST);exit;

		$data = array(
			'cand_first_name' => (isset($_POST['dob'])) ? $_POST['firstName'] : NULL,
			'cand_last_name' => (isset($_POST['lastName'])) ? $_POST['lastName'] : NULL,
			'cand_email' => (isset($_POST['email'])) ? $_POST['email'] : NULL,
			'cand_contact_no_1' => (isset($_POST['contactno'])) ? $_POST['contactno'] : NULL,
			'cand_contact_no_2' => (isset($_POST['alternateno'])) ? $_POST['alternateno'] : NULL,
			'cand_applied_for' => (isset($_POST['Applied_for'])) ? $_POST['Applied_for'] : NULL,
			'cand_exp_year' => (isset($_POST['exp_year'])) ? $_POST['exp_year'] : NULL,
			'cand_exp_month' => (isset($_POST['exp_month'])) ? $_POST['exp_month'] : NULL,
			'cand_ctc' => (isset($_POST['current_ctc'])) ? $_POST['current_ctc'] : NULL,
			'cand_level' => (isset($_POST['cand_level'])) ? $_POST['cand_level'] : NULL,
			'cand_expectation' => (isset($_POST['expected_ctc'])) ? $_POST['expected_ctc'] : NULL,
			'cand_interview_date' => date('Y-m-d h:m:s'),
			'cand_marital_status' => (isset($_POST['mstatus'])) ? $_POST['mstatus'] : NULL,
			'cand_dob' => ((isset($dob) && !empty($dob)) ? $dob->format("Y-m-d") : NULL),
			'cand_notice_period' => (isset($_POST['notice_period'])) ? $_POST['notice_period'] : NULL,
			'cand_address' => (isset($_POST['address'])) ? $_POST['address'] : NULL,
			'cand_per_address' => (isset($_POST['per_address'])) ? $_POST['per_address'] : NULL,
			'cand_iswork_before' => ((isset($_POST['work_before']) && !empty($_POST['work_before']) && ($_POST['work_before'] == 'yes')) ? true : false),
			'cand_is_friend_relative_compnay' => ((isset($_POST['work_fr']) && !empty($_POST['work_fr']) && ($_POST['work_fr'] == 'yes')) ? true : false),
			'cand_current_company_explanation' => (isset($_POST['explain'])) ? $_POST['explain'] : NULL,
			'cand_friend_relative_names' => (isset($_POST['state_np'])) ? $_POST['state_np'] : NULL,
		);
		$this->db->insert('candidate', $data);
		$sql_query = $this->db->select('cand_id')->from('candidate')->where('cand_email', $_POST['email']);
		$sql_query = $this->db->get();

		$cand_id = $sql_query->result_array();

//education qualification entry

		for ($i = 0; $i < count($_POST['course_name']); $i++) {
			//echo $_POST['course_name'][$i];
			$edu_data = array(
				'cand_id' => $cand_id[0]['cand_id'],
				'qualification' => $_POST['course_name'][$i],
				'university' => $_POST['board_name'][$i],
				'passing_year' => $_POST['year'][$i],
				'Percentage' => $_POST['perce'][$i],
			);
			$this->db->insert('education_qualification_mstr', $edu_data);
		}
//expireance entry.
		for ($i = 0; $i < count($_POST['comapny']); $i++) {
			//echo $_POST['course_name'][$i];
			$work_data = array(
				'cand_id' => $cand_id[0]['cand_id'],
				'company' => $_POST['comapny'][$i],
				'designation' => $_POST['designation'][$i],
				'exp_period' => $_POST['fromto'][$i],
				'salary' => $_POST['salary'][$i],
				'reason_for_leave' => $_POST['reason'][$i],

			);
			$this->db->insert('work_expierance_mstr', $work_data);
		}

		//$applitudeQuestions = $this->test_m->getApplitudeQuestions();
		//$departmentalQuestions = $this->test_m->departmentalQuestions($cand_id[0]['cand_id']);
		// echo "<pre>";
		// print_r($departmentalQuestions);exit;
		// $getHrQuestions = $this->test_m->getHrQuestions($cand_id[0]['cand_id']);
		// $output_data = array();
		// $output_data['cand_id'] = $cand_id[0]['cand_id'];
		// $output_data['cand_first_name'] = $_POST['firstName'];
		// $output_data['cand_last_name'] = $_POST['lastName'];
		// $output_data['applitudeQuestions'] = $applitudeQuestions;

		//$output_data['getHrQuestions'] = $getHrQuestions;

		if (isset($que_id) && !is_null($que_id)) {

			$departmentalQuestions = $this->test_m->departmentalQuestions(8, $que_id);
			$output_data['departmentalQuestions'] = $departmentalQuestions;

		} else {
			$departmentalQuestions = $this->test_m->departmentalQuestions(8);
			$output_data['departmentalQuestions'] = $departmentalQuestions;
		}
		$data['output_data'] = $output_data;
		$data['main_content'] = "test_view/test";
		$data['page_title'] = "Online Test";
		$this->load->view('test_view/test', $data);
		// } else {
		// 	$this->auth->set_error_message("Please Correct the form error");
		// 	$is_register_error = true;
		// }

		// } else {
		// 	redirect(base_url_cnt());
		// }
	}
}
