<?php
// Created By: Chetan Kukadiya
// Date: 14-09-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Apply extends CI_controller {
	public function __construct() {
		parent::__construct();
	}

	public function index() {
		$is_success = false;
		$message = $file_name = $apply_for = null;
		$return_data = array();
		header('Content-Type: application/json');
		header("Access-Control-Allow-Origin: *");
		if (isset($_POST) && !empty($_POST)) {
			if ($_POST['first_name'] != '' && $_POST['last_name'] != '' && $_POST['email'] != '' && $_POST['contact_number'] != '' && $_POST['current_location'] != '' && $_POST['relevant_exp_year'] != '' && $_POST['relevant_exp_month'] != '' && $_POST['apply_for'] != '' && $_POST['interview_date'] != '' && $_POST['interview_time'] != '' && $_FILES['resume'] != '') {
				$message = "Parameters are found";

				$is_email_exists = $this->is_email_exists($_POST['email']);
				if(!$is_email_exists){
					$file_upload = true;
					if (isset($_FILES['resume']) && !empty($_FILES['resume']) && strlen($_FILES['resume']['name']) > 0) {
						$applicant_resume = $this->config->item("applicant_resume");
						if (!file_exists($applicant_resume)) {
							mkdir($applicant_resume);
						}

						$config['upload_path'] = FCPATH . $applicant_resume;
						$config['allowed_types'] = 'pdf|doc|docx';
						$config['encrypt_name'] = false;
						$config['file_ext_tolower'] = true;
						$config['file_name'] = $_POST['first_name'] . '_' . $_POST['last_name'] . '_' . time();

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('resume')) {
							$message = ucfirst($this->upload->display_errors());
							$file_upload = false;
						} else {
							$file_upload_data = $this->upload->data();
							$file_name = $file_upload_data['file_name'];
							$file_upload = true;
						}
					}

					$this->db->from('user_career');
					$this->db->where("is_delete", FALSE);
					$this->db->where("car_name", $this->input->post("apply_for"));
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
						$apply_for = $return_data[0]['car_id'];
					}

					if ($file_upload) {
						$user_data = array(
							"canda_first_name" => $this->input->post("first_name"),
							'canda_last_name' => $this->input->post("last_name"),
							'canda_email' => $this->input->post("email"),
							'canda_contact_number' => $this->input->post("contact_number"),
							'canda_apply_for' => $apply_for,
							'canda_interview_date' => $this->input->post("interview_date"),
							'canda_interview_time' => $this->input->post("interview_time"),
							'canda_current_location' => $this->input->post("current_location"),
							'canda_relevant_exp_year' => $this->input->post("relevant_exp_year"),
							'canda_relevant_exp_month' => $this->input->post("relevant_exp_month"),
							'canda_message' => $this->input->post("message"),
							'canda_linkedin_profile' => $this->input->post("linkedin_profile"),
							'canda_github_profile' => $this->input->post("github_profile"),
							"canda_resume" => $file_name,
							"canda_added" => FALSE,
							"canda_status" => 1,
							"canda_created_date" => date("Y-m-d H:i:s"),
							"canda_updated_date" => date("Y-m-d H:i:s"),
							"canda_is_delete" => FALSE,
						);

						$this->db->insert("candidate_apply", $user_data);
						$message = "Thanks to show your intrest in applying for job application at Innvonix Techologies";
						$is_success = true;
					}
				}else{
					$message = "Application of this email is already exists in DB, if you still want to apply then either send mail on career@innvonix.com or call us directly on +91 7096499910. Thank you";
				}
			} else {
				$message = "Required parameters are not found";
			}
		} else {
			$message = "Required parameters are not founds";
		}

		$return_data = array("is_success" => $is_success, "msg_string" => $message);
		echo json_encode($return_data);
		exit;
	}

	/**
	* check if candidate email is already exists 
	*/
	public function is_email_exists($canda_email = NULL){
		$return_value = FALSE;
		if (isset($canda_email) && !empty($canda_email)) {
			$this->db->from('candidate_apply');
			$this->db->where("canda_email", $canda_email);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}
}
?>