<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_1_2";
		$this->cnt = $this->cnt_settings["cnt_1"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

	}

	public function get_candidate_data_forFeedback_tech($id = NULL, $where_in) {

		$return_data = array();
		$sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.cand_is_delete', FALSE);
		$this->db->where_in('t2.cfbk_is_written', $where_in);
		//$this->db->where('t3.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t4.uacc_id', $id);
		}
		//$this->db->where('t4.uacc_active', TRUE);

		$this->db->from('candidate t1');
		$this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join");
		$this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join");
		$this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
	public function get_candidate_data_forFeedback_prac($id = NULL, $where_in) {

		$return_data = array();
		$sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.cand_is_delete', FALSE);
		$this->db->where_in('t2.cfbk_is_technical', $where_in);
		//$this->db->where('t3.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t4.uacc_id', $id);
		}
		//$this->db->where('t4.uacc_active', TRUE);

		$this->db->from('candidate t1');
		$this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join");
		$this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join");
		$this->db->join('user_accounts t4', 't1.practical_taken_by = t4.uacc_id', "inner join");
		//$this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function put_feedback($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			//$temp_cfbk_is_technical = $this->input->post("cfbk_is_technical");
			//$cfbk_is_technical = ((isset($temp_cfbk_is_technical) && boolval($temp_cfbk_is_technical)) ? TRUE : FALSE);

			/// $temp_cfbk_is_practical = $this->input->post("cfbk_is_practical");
			// $cfbk_is_practical = ((isset($temp_cfbk_is_practical) && boolval($temp_cfbk_is_practical)) ? TRUE : FALSE);

			$user_data = array(
				"cfbk_basic_skill" => $this->input->post("cfbk_basic_skill"),
				'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill"),
				'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness"),
				'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill"),
				'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill"),
				'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp"),
				'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill"),
				'cfbk_comment' => $this->input->post("cfbk_comment"),
				'cfbk_is_technical' => $this->input->post("cfbk_is_technical"),
				'cfbk_is_practical' => $this->input->post("cfbk_is_practical"),
				"cfbk_updated_date" => date("Y-m-d H:i:s"),
				"cfbk_is_delete" => FALSE,
			);
			//echo "<pre>"; print_r($user_data); exit;
			$this->db->where('cfbk_candidate_id', $id);
			$this->db->update('candidate_feedback', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing candidate information");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing candidate");
			return FALSE;
		}
	}

	/*Start code for Update Technical details in step- 3 HR*/
	function update_tech_step_details($cand_id = NULL, $user_data = NULL, $current_user = NULL) {
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);
		//print_r($this->db->last_query());exit;
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	/*Start code for Update practical details in step- 4 Practical*/
	function update_practical_step_details($cand_id = NULL, $user_data =  NULL, $current_user = NULL) {
	
		$this->db->where('cfbk_candidate_id', $cand_id);
		$this->db->update('candidate_feedback', $user_data);
		//print_r($this->db->last_query());exit;
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating candidate information");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	//End code

	function candi_check_can_status($cand_id = NULL){
		$this->db->select('t1.*, t2.cand_taken_by, t2.practical_taken_by');
		$this->db->from('candidate_feedback t1');
		$this->db->join('candidate t2', 't1.cfbk_candidate_id = t2.cand_id', "inner join");
		$this->db->where('t1.cfbk_candidate_id', $cand_id);
		$result = $this->db->get()->row();
		return $result;
	}

	function allow_access_candidate($cand_id = NULL){
		$return_data = FALSE;
		if($cand_id){
			$current_user_id = $this->feedback_m->current_user['uacc_id'];
			$this->db->select('cand_id');
			$this->db->from('candidate');
			$this->db->where('cand_id', $cand_id);
			$this->db->group_start();
			$this->db->where('cand_taken_by', $current_user_id);
			$this->db->or_where('practical_taken_by', $current_user_id);
			$this->db->group_end();
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = TRUE;
			}
		}
		return $return_data;
	}

}
?>