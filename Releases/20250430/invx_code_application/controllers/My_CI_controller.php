<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class My_CI_controller extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model("auth_m");
		/* if (!$this->auth->is_ip_allowed()) {
			$this->auth_m->logout();
		} */
		
		$session_user_record = $this->session->userdata('user_session');
		$session_user_id = $session_user_record['user_id'];
		if( (!$this->auth->is_admin()) && $this->auth->is_logged_in() && !$this->auth->is_user_profile_verified()){
			$edit_user_profile_link = base_url()."profile_verify/newput/".$session_user_id."/profile_edit";
			redirect($edit_user_profile_link);
		}

		//Check skill, if user have required skill then allow to access
		if(!$this->auth->is_admin() && $this->auth->is_logged_in() && $this->auth->is_user_profile_verified()){
			$session_user_record = $this->session->userdata('user_session');
			$session_user_id = $session_user_record['user_id'];
			$userProfileRedirect = base_url()."profile/newput/".$session_user_id."/profile_edit";
			if(!isSkillValid($session_user_id)){
				$getController = $this->router->fetch_class();
				if($getController != 'profile' && $getController != 'home'){
					redirect($userProfileRedirect);
				}
			}
		}  //End Condition
		
		//When session automatically destroy and use remember me checkbox then redirect on click url
		if(!$this->auth->is_logged_in() && isset($_COOKIE['autologin']) && $_COOKIE['autologin'] != ''){
			$cookie_redirect_url = current_url();
			$cookie = array('name' => 'autocurrenturl','value' => $cookie_redirect_url,'expire' => '60','path' => '/');
			$this->input->set_cookie($cookie);
		}
		$this->recursion_user_list = array();
		$this->letter_head_value = intval(0);
		$this->print_letter_value = intval(1);
		$this->applicant_folder_name = "applicants/";
		$this->employee_folder_name = "employees/";
		$this->vendor_folder_name = "vendors/";
		$this->salary_folder_name = "salary/";
		$this->offer_letter_key = "offer_letter";
		$this->appointment_letter_key = "appointment_letter";
		$this->probation_from_training = "training_completion";
		$this->confirmation_letter_key = "confirmation_letter";
		$this->desingation_upgrade_letter_key = "designation_upgrade";
		$this->appraisal_letter_key = "appraisal_letter";
		$this->experience_letter_key = "experience_letter";
		$this->relieving_letter_key = "relieving_letter";
		$this->termination_letter_key = "termination_letter";
		$this->not_letter_key = "not_letter";
		$this->resign_exit_form = "resign_exit_form";
		$this->payment_folder_name = "Payment/";

		$this->document_path = 'documents/';
		$this->pro_doc_path = 'project-documents/';
		$this->other_doc_path = 'ndocs/';
		$this->doc_cr_path = "commercial/cr/";
		$this->is_view = intval(2);
		$this->is_edit = intval(3);
		$this->is_insert = intval(4);

		$this->canViewArray = array($this->is_view, $this->is_insert, $this->is_edit);
		$this->canInsertArray = array($this->is_insert, $this->is_edit);
		$this->canEditArray = array($this->is_edit);
	}

	public function put_log($errorfilename, $function, $line) {
		$filename = "logs.txt";
		$file = fopen($filename, "a");
		if ($file == false) {
			echo ("Error in opening new file");
			exit();
		}
		fwrite($file, "<br />Log Stored for " . $errorfilename . " for Method " . $function . " Line " . $line);
		fclose($file);
	}

	public function get_recursion_user_list($id = FALSE, $all = False) {
		$this->recursion_user_list = $ids = array();
		$user_id = $this->auth->get_user_id();
		$is_admin = $this->auth->is_admin();
		if ($is_admin || $all) {
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			$this->db->where('t1.uacc_active', TRUE);
			$this->db->where('t1.is_admin', FALSE);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_user_list, $temp_user_id);
				}
			}
			$ids = $this->recursion_user_list;
		} else {
			array_push($this->recursion_user_list, $user_id);
			$ids = $this->get_recursion_user_IDs($user_id);
		}
		if ($id) {
			return $ids;
		}
		$users = get_user_active_short_list(null, null, null, $ids);
		return $users;
	}

	public function get_recursion_user_IDs($id = NULL) {
		if (isset($id) && !empty($id)) {
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
			$this->db->where('t1.uacc_active', TRUE);
			$this->db->where('t2.uacc_ext_report_to_uacc_fk', $id);
			$this->db->where('t1.is_admin', FALSE);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_user_list, $temp_user_id);
					if ($id == $temp_user_id) {
						continue;
					}
					$this->get_recursion_user_IDs($temp_user_id);
				}
			}
		}
		return $this->recursion_user_list;
	}

}
?>