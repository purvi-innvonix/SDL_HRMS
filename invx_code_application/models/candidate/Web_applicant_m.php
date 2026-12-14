<?php
// Created By: Chetan Kukadiya
// Date: 21-09-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Web_applicant_m extends CI_Model {

	var $table = 'candidate_apply';
	var $column_order = array('full_name', 'canda_email', 'car_name','canda_created_date', 'canda_current_location', 'canda_relevant_exp_year', 'canda_interview_date', '', '','canda_id');
	var $column_search = array();
	var $interview_time_experience_expr = "concat_ws('.', canda_relevant_exp_year, canda_relevant_exp_month)";
	var $current_experience_expr = "CASE WHEN ((TIMESTAMPDIFF(MONTH, canda_created_date, NOW()) % 12) + canda_relevant_exp_month) > 11 THEN concat_ws('.', (TIMESTAMPDIFF(YEAR, canda_created_date, NOW()) + canda_relevant_exp_year) + 1, ((TIMESTAMPDIFF(MONTH, canda_created_date, NOW()) % 12) + canda_relevant_exp_month) - 12) ELSE concat_ws('.', TIMESTAMPDIFF(YEAR, canda_created_date, NOW()) + canda_relevant_exp_year, (TIMESTAMPDIFF(MONTH, canda_created_date, NOW()) % 12) + canda_relevant_exp_month) END";
	var $order = array('canda_id' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_1_5";
		$this->cnt = $this->cnt_settings["cnt_1"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->column_search = array('canda_first_name', 'canda_last_name', 'canda_email', 'canda_contact_number', 'canda_apply_for',"DATE_FORMAT(canda_created_date, '%d %b, %Y')", 'canda_interview_date', 'canda_interview_time',  'canda_current_location', $this->interview_time_experience_expr, $this->current_experience_expr, 'canda_relevant_exp_year', 'canda_relevant_exp_month', 'canda_created_date', "DATE_FORMAT(concat(canda_interview_date,' ',canda_interview_time), '%d %b, %Y %h:%i %p')", "concat(canda_relevant_exp_year,'.',canda_relevant_exp_month)");
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.canda_is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.canda_id', $id);
		}
		$this->db->from('candidate_apply t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post($file_name = NULL) {
		try {
			$return_value = FALSE;
			$this->db->trans_begin();

			$canda_interview_date = $this->input->post("canda_interview_date");
			$canda_interview_date = ((isset($canda_interview_date) && $canda_interview_date != "") ? DateTime::createFromFormat('d/m/Y', $canda_interview_date)->format('Y-m-d') : NULL);

			$canda_interview_time = $this->input->post("canda_interview_time");
			$canda_interview_time = ((isset($canda_interview_time) && $canda_interview_time != "") ? DateTime::createFromFormat('h:i A', $canda_interview_time)->format('H:i:s') : NULL);

			$user_data = array(
				"canda_first_name" => $this->input->post("canda_first_name"),
				'canda_last_name' => $this->input->post("canda_last_name"),
				'canda_email' => $this->input->post("canda_email"),
				'canda_contact_number' => $this->input->post("canda_contact_number"),
				'canda_gender' => $this->input->post("canda_gender"),
				'canda_notice_period' => $this->input->post("canda_notice_period"),
				'canda_apply_for' => $this->input->post("canda_apply_for"),
				'canda_interview_date' => $canda_interview_date,
				'canda_interview_time' => $canda_interview_time,
				'canda_current_location' => $this->input->post("canda_current_location"),
				'canda_relevant_exp_year' => ($this->input->post("canda_relevant_exp_year") != "" ? $this->input->post("canda_relevant_exp_year") : NULL),
				'canda_relevant_exp_month' => ($this->input->post("canda_relevant_exp_month") != "" ? $this->input->post("canda_relevant_exp_month") : NULL),
				'canda_current_ctc' => (!empty($this->input->post("canda_current_ctc")) ? $this->input->post("canda_current_ctc") : NULL),
				'canda_expected_ctc' => (!empty($this->input->post("canda_expected_ctc")) ? $this->input->post("canda_expected_ctc") : NULL),
				'canda_message' => $this->input->post("canda_message"),
				'canda_linkedin_profile' => $this->input->post("canda_linkedin_profile"),
				'canda_github_profile' => $this->input->post("canda_github_profile"),
				'canda_comments' => $this->input->post("canda_comments"),
				"canda_resume" => (!empty($this->input->post("canda_resume")) ? $this->input->post("canda_resume") : NULL),
				"canda_aws_folder" => (!empty($this->input->post("canda_aws_folder")) ? $this->input->post("canda_aws_folder") : NULL),
				"canda_status" => $this->input->post("canda_status"),
				"canda_created_date" => date("Y-m-d H:i:s"),
				"canda_updated_date" => date("Y-m-d H:i:s"),
				"canda_is_delete" => FALSE,
				"canda_is_website" => FALSE,
			);

			$this->db->insert("candidate_apply", $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into saving");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} catch (Exception $e) {
			echo $e->getMessage();
		}
	}

	public function put($id = NULL, $file_name = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$canda_interview_date = $this->input->post("canda_interview_date");
			$canda_interview_date = ((isset($canda_interview_date) && $canda_interview_date != "") ? DateTime::createFromFormat('d/m/Y', $canda_interview_date)->format('Y-m-d') : NULL);

			$canda_interview_time = $this->input->post("canda_interview_time");
			$canda_interview_time = ((isset($canda_interview_time) && $canda_interview_time != "") ? DateTime::createFromFormat('h:i A', $canda_interview_time)->format('H:i:s') : NULL);

			$user_data = array(
				"canda_first_name" => $this->input->post("canda_first_name"),
				'canda_last_name' => $this->input->post("canda_last_name"),
				'canda_email' => $this->input->post("canda_email"),
				'canda_contact_number' => $this->input->post("canda_contact_number"),
				'canda_gender' => $this->input->post("canda_gender"),
				'canda_notice_period' => $this->input->post("canda_notice_period"),
				'canda_apply_for' => $this->input->post("canda_apply_for"),
				'canda_interview_date' => $canda_interview_date,
				'canda_interview_time' => $canda_interview_time,
				'canda_current_location' => $this->input->post("canda_current_location"),
				'canda_relevant_exp_year' => ($this->input->post("canda_relevant_exp_year") != "" ? $this->input->post("canda_relevant_exp_year") : NULL),
				'canda_relevant_exp_month' => ($this->input->post("canda_relevant_exp_month") != "" ? $this->input->post("canda_relevant_exp_month") : NULL),
				'canda_current_ctc' => (!empty($this->input->post("canda_current_ctc")) ? $this->input->post("canda_current_ctc") : NULL),
				'canda_expected_ctc' => (!empty($this->input->post("canda_expected_ctc")) ? $this->input->post("canda_expected_ctc") : NULL),
				//"canda_resume" => (!empty($this->input->post("canda_resume")) ? $this->input->post("canda_resume") : NULL),
				//"canda_aws_folder" => (!empty($this->input->post("canda_aws_folder")) ? $this->input->post("canda_aws_folder") : NULL),
				'canda_message' => $this->input->post("canda_message"),
				'canda_linkedin_profile' => $this->input->post("canda_linkedin_profile"),
				'canda_github_profile' => $this->input->post("canda_github_profile"),
				'canda_comments' => $this->input->post("canda_comments"),
				"canda_status" => $this->input->post("canda_status"),
				"canda_updated_date" => date("Y-m-d H:i:s"),
			);

			if(!empty($this->input->post("canda_resume"))){
				$user_data['canda_resume'] = $this->input->post("canda_resume");
			}

			if(!empty($this->input->post("canda_aws_folder"))){
				$user_data['canda_aws_folder'] = $this->input->post("canda_aws_folder");
			}

			// if ($file_name != null) {
			// 	$user_data["canda_resume"] = $file_name;
			// }

			$this->db->where('canda_id', $id);
			$this->db->update('candidate_apply', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing");
			return FALSE;
		}
	}

	public function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$data = array(
				"canda_updated_date" => date("Y-m-d H:i:s"),
				"canda_is_delete" => TRUE,
			);
			$this->db->where('canda_id', $id);
			$this->db->update('candidate_apply', $data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Required parameter is not found");
			return FALSE;
		}
	}

	// for datatable
	private function _get_datatables_query() {
		//$this->db->select($this->table . ".*,t2.car_name,concat(canda_first_name,' ',canda_last_name) as full_name,DATE_FORMAT(concat(COALESCE(canda_interview_date,''),' ',COALESCE(canda_interview_time,'')), '%d %b, %Y %h:%i %p') as interview_date, concat(concat(COALESCE(canda_relevant_exp_year,''),' Year ',COALESCE(canda_relevant_exp_month,'')),' ','Month') as experience");
		$this->db->select(array($this->table . ".*", "t2.car_id", "t2.car_name", "concat(canda_first_name,' ',canda_last_name) as full_name", "DATE_FORMAT(concat(canda_interview_date,' ',canda_interview_time), '%d %b, %Y %h:%i %p') as interview_date", "concat(concat(canda_relevant_exp_year,' Year ',canda_relevant_exp_month),' ','Month') as experience", $this->interview_time_experience_expr . " as interview_time_experience", $this->current_experience_expr . " as current_experience"));
		$this->db->from($this->table);
		if (isset($_POST['canda_apply_for']) && !is_null($_POST['canda_apply_for']) && $_POST['canda_apply_for'] != '' && $_POST['canda_apply_for'] != 'All') {
			$this->db->where('canda_apply_for', $_POST['canda_apply_for']);
		}
		if (isset($_POST['canda_relevant_exp_year_from']) && !is_null($_POST['canda_relevant_exp_year_from']) && $_POST['canda_relevant_exp_year_from'] != '' && $_POST['canda_relevant_exp_year_from'] != 'Year' && $_POST['canda_relevant_exp_year_from'] != 'All') {
			$from_relevant_exp_year = $_POST['canda_relevant_exp_year_from'];
		} else {
			$from_relevant_exp_year = NULL;
		}

		if (isset($_POST['canda_relevant_exp_year_to']) && !is_null($_POST['canda_relevant_exp_year_to']) && $_POST['canda_relevant_exp_year_to'] != '' && $_POST['canda_relevant_exp_year_to'] != 'Year' && $_POST['canda_relevant_exp_year_to'] != 'All') {
			$to_relevant_exp_year = $_POST['canda_relevant_exp_year_to'];
		} else {
			$to_relevant_exp_year = NULL;
		}

		if (isset($_POST['from_date']) && !is_null($_POST['from_date']) && ($_POST['from_date'] != '')) {
			$from_date = DateTime::createFromFormat('d-m-Y', $_POST['from_date']);
			$from_date = $from_date->format('Y-m-d');
		} else {
			$from_date = NULL;
		}
		if (isset($_POST['to_date']) && !is_null($_POST['to_date']) && ($_POST['to_date'] != '')) {
			$to_date = DateTime::createFromFormat('d-m-Y', $_POST['to_date']);
			$to_date = $to_date->format('Y-m-d');
		} else {
			$to_date = NULL;
		}

		if ((isset($from_relevant_exp_year) && ($from_relevant_exp_year != '')) && (isset($to_relevant_exp_year) && ($to_relevant_exp_year != ''))) {
			$this->db->group_start();
			/*$this->db->where('canda_relevant_exp_year >= ', $from_relevant_exp_year);
			$this->db->where('canda_relevant_exp_year <= ', $to_relevant_exp_year);*/

			$this->db->where($this->interview_time_experience_expr . " >= " . (float)$from_relevant_exp_year);
			$this->db->where($this->interview_time_experience_expr . " <= " . (float)$to_relevant_exp_year);
			$this->db->group_end();
		} else if (isset($from_relevant_exp_year) && ($from_relevant_exp_year != '')) {
			$this->db->group_start();
			//$this->db->where('canda_relevant_exp_year >= ', $from_relevant_exp_year);
			$this->db->where($this->interview_time_experience_expr . " >= " . (float)$from_relevant_exp_year);
			$this->db->group_end();
		} else if (isset($to_relevant_exp_year) && ($to_relevant_exp_year != '')) {
			$this->db->group_start();
			//$this->db->where('canda_relevant_exp_year <= ', $to_relevant_exp_year);
			$this->db->where($this->interview_time_experience_expr . " <= " . (float)$to_relevant_exp_year);
			$this->db->group_end();
		}

		if ((isset($from_date) && ($from_date != '')) && (isset($to_date) && ($to_date != ''))) {
			$this->db->group_start();
			$this->db->where('canda_interview_date >= ', $from_date);
			$this->db->where('canda_interview_date <= ', $to_date);
			$this->db->group_end();
		} else if (isset($from_date) && ($from_date != '')) {
			$this->db->group_start();
			$this->db->where('canda_interview_date >= ', $from_date);
			//$this->db->or_where('canda_interview_date >= ', $from_date);
			$this->db->group_end();
		} else if (isset($to_date) && ($to_date != '')) {
			$this->db->group_start();
			$this->db->where('canda_interview_date <= ', $to_date);
			//$this->db->or_where('canda_interview_date <= ', $to_date);
			$this->db->group_end();
		}

		if (isset($_POST['canda_is_website']) && !is_null($_POST['canda_is_website']) && $_POST['canda_is_website'] != '') {
			$this->db->where_in('canda_is_website', $_POST['canda_is_website']);
		}

		if (isset($_POST['canda_status']) && !is_null($_POST['canda_status']) && $_POST['canda_status'] != '' && $_POST['canda_status'] != 'Status') {
			$this->db->where('canda_status', $_POST['canda_status']);
		}

		if (isset($_POST['canda_now_exp_year_from']) && !is_null($_POST['canda_now_exp_year_from']) && $_POST['canda_now_exp_year_from'] != '' && $_POST['canda_now_exp_year_from'] != 'Year' && $_POST['canda_now_exp_year_from'] != 'All') {
			$canda_now_exp_year_from = $_POST['canda_now_exp_year_from'];
		} else {
			$canda_now_exp_year_from = NULL;
		}

		if (isset($_POST['canda_now_exp_year_to']) && !is_null($_POST['canda_now_exp_year_to']) && $_POST['canda_now_exp_year_to'] != '' && $_POST['canda_now_exp_year_to'] != 'Year' && $_POST['canda_now_exp_year_to'] != 'All') {
			$canda_now_exp_year_to = $_POST['canda_now_exp_year_to'];
		} else {
			$canda_now_exp_year_to = NULL;
		}

		if ((isset($canda_now_exp_year_from) && ($canda_now_exp_year_from != '')) && (isset($canda_now_exp_year_to) && ($canda_now_exp_year_to != ''))) {
			$this->db->group_start();
			/*$this->db->where('current_experience >= ', $canda_now_exp_year_from);
			$this->db->where('current_experience <= ', $canda_now_exp_year_to);*/
			$this->db->where($this->current_experience_expr . " >= " . (float)$canda_now_exp_year_from);
			$this->db->where($this->current_experience_expr . " <= " . (float)$canda_now_exp_year_to);
			$this->db->group_end();
		} else if (isset($canda_now_exp_year_from) && ($canda_now_exp_year_from != '')) {
			$this->db->group_start();
			/*$this->db->where('current_experience >= ', $canda_now_exp_year_from);*/
			$this->db->where($this->current_experience_expr . " >= " . (float)$canda_now_exp_year_from);
			$this->db->group_end();
		} else if (isset($canda_now_exp_year_to) && ($canda_now_exp_year_to != '')) {
			$this->db->group_start();
			/*$this->db->where('current_experience <= ', $canda_now_exp_year_to);*/
			$this->db->where($this->current_experience_expr . " <= " . (float)$canda_now_exp_year_to);
			$this->db->group_end();
		}

		$this->db->where('canda_is_delete', false);
		$this->db->join('user_career t2', $this->table . '.canda_apply_for = t2.car_id', "left");
		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				//last loop
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		//print_r($this->db->last_query());exit;
		//return $this->db->last_query();
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		//print_r($this->db->last_query());exit;
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where('canda_is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function get_resume($canda_id = NULL){
		$return_data = "";
		$sql_select = array("t1.canda_resume", "t1.canda_aws_folder");
		$this->db->select($sql_select);
		$this->db->where('t1.canda_id', $canda_id);
		$this->db->from('candidate_apply t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	public function get_email_template(){
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.emat_is_active', TRUE);
		$this->db->where('t2.email_type_key', 'candidate_email');
		//$this->db->where('t1.emat_email_type', 6);
		$this->db->from('email_template t1');
		$this->db->join('email_type t2', 't1.emat_email_type = t2.email_type_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

		public function insert_data_send_email($email_temp_id = NULL, $candidate_send_id = NULL){

		if (isset($email_temp_id) && !is_null($email_temp_id) && isset($candidate_send_id) && !is_null($candidate_send_id) ) {

			$this->db->trans_begin();
				foreach ($candidate_send_id as $key => $can_check_id) {
					$user_data = array(
						"email_temp_id" => $email_temp_id,
						"email_can_id" => $can_check_id,
						"email_send_status" => 0,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->insert('candidate_web_email_send', $user_data);
				}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting record");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into inserting record");
			return FALSE;
		}
	}

	public function cron_web_applicant_send_email(){
		$return_data = array();
		$sql_select = array("t1.*", "t2.canda_email", "t3.emat_email_subject", "t3.emat_email_message");
		$this->db->select($sql_select);
		$this->db->where('t1.email_send_status', FALSE);
		$this->db->from('candidate_web_email_send t1');
		$this->db->join('candidate_apply t2', 't1.email_can_id = t2.canda_id', "inner");
		$this->db->join('email_template t3', 't1.email_temp_id = t3.emat_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function cron_candidate_delete_email($cron_email_send_id = NULL){

		if (isset($cron_email_send_id) && !is_null($cron_email_send_id)){
			$this->db->where('can_web_email_send_id', $cron_email_send_id);
			$this->db->delete('candidate_web_email_send');
			return;
		}

		/*if (isset($cron_email_send_id) && !is_null($cron_email_send_id)){
			$user_data = array(
				"email_send_status" => 1
			);
			$this->db->where('can_email_send_id', $cron_email_send_id);
			$this->db->update('candidate_email_send', $user_data);
			return;
		}*/
	}
}
