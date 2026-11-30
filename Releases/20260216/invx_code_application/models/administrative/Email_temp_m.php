<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Email_temp_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_8";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_8"];
		$this->child = $this->cnt["childs"];
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('email_template');
			$this->db->where("emat_id", $id);
			$this->db->where("emat_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function get_email_type_list(){
		$return_value = FALSE;
		$sql_select = array("email_type_id", "email_type_title");
		$this->db->select($sql_select);
		$this->db->from('email_type');
		$this->db->where("email_type_is_active", TRUE);
		$this->db->where('is_visible_pms', 0);
		$sql_query = $this->db->get();

		if ($sql_query->num_rows() > 0) {
			$return_value = $sql_query->result_array();
		}
		return $return_value;
	}

	function index($id = NULL, $email_type_key = NULL) {

		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*", "t3.email_type_id", "t3.email_type_title");
		$this->db->select($sql_select);
		$this->db->where('t1.emat_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.emat_id', $id);
		}
		if (isset($email_type_key) && !is_null($email_type_key)) {
			$this->db->where('t3.email_type_key', $email_type_key);
		}
		$this->db->from('email_template t1');
		$this->db->join('email_type t3', 't1.emat_email_type = t3.email_type_id', "inner");
		$sql_query = $this->db->get();
		//print_r($this->db->last_query());exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		/*For checking email type allow multiple template creation*/
			$this->db->where('t1.emat_is_active', TRUE);
			$this->db->where('t1.emat_email_type', intval($this->input->post("emat_email_type")));
			$this->db->from('email_template t1');

			if ($this->db->count_all_results() > 0) {
				$sql_select = array("t2.allow_multiple_templates");
				$this->db->select($sql_select);
				$this->db->where('t2.email_type_is_active', TRUE);
				$this->db->where('t2.email_type_id', intval($this->input->post("emat_email_type")));
				$this->db->from('email_type t2');
				$sql_query = $this->db->get();
				$get_result = $sql_query->row();
				$get_templates_allow = $get_result->allow_multiple_templates;

					if($get_templates_allow != 1){
						$this->auth->set_error_message("Email type template already exist and not allow to add multiple templates");
						return FALSE;
					}
			}
		/*End code*/

		$user_data = array(
			'emat_email_type' => $this->input->post("emat_email_type"),
			'emat_email_subject' => $this->input->post("emat_email_subject"),
			'emat_email_message' => $this->input->post("emat_email_message"),
			'emat_created_by' => $user_id,
			'emat_updated_by' => $user_id,
			"emat_created_date" => date("Y-m-d H:i:s"),
			"emat_updated_date" => date("Y-m-d H:i:s"),
			"emat_is_active" => TRUE,
		);

		$return_value = $this->db->insert("email_template", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
		/*	$this->db->where('t1.emat_is_active', TRUE);
			$this->db->where('t1.emat_email_type', intval($this->input->post("emat_email_type")));
			$this->db->where_not_in('t1.emat_email_type', $id);
			$this->db->from('email_template t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
				return FALSE;
			} */

			$user_data = array(
				'emat_email_type' => $this->input->post("emat_email_type"),
				'emat_email_subject' => $this->input->post("emat_email_subject"),
				'emat_email_message' => $this->input->post("emat_email_message"),
				'emat_updated_by' => $user_id,
				"emat_updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('emat_id', $id);
			$return_value = $this->db->update("email_template", $user_data);
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'emat_updated_by' => $user_id,
				"emat_updated_date" => date("Y-m-d H:i:s"),
				"emat_is_active" => FALSE,
			);

			$this->db->where('emat_id', $id);
			$this->db->update('email_template', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

	public function is_exits_type($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('email_type');
			$this->db->where("email_type_id", $id);
			$this->db->where("emat_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function emailType_multipleAllow($id = NULL){
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		/*For checking email type allow multiple template creation*/
			$this->db->where('t1.emat_is_active', TRUE);
			$this->db->where('t1.emat_email_type', intval($id));
			$this->db->from('email_template t1');

			if ($this->db->count_all_results() > 0) {
				$sql_select = array("t2.allow_multiple_templates");
				$this->db->select($sql_select);
				$this->db->where('t2.email_type_is_active', TRUE);
				$this->db->where('t2.email_type_id', intval($id));
				$this->db->from('email_type t2');
				$sql_query = $this->db->get();
				$get_result = $sql_query->row();
				$get_templates_allow = $get_result->allow_multiple_templates;

					if($get_templates_allow != 1){
						return true;
					}
			}
		/*End code*/
		return $return_value;

	}

	// query for get data from email_template and store in email_type
	public function get_email_temp($email_type_id){
		$return_data = array();
		if($email_type_id){
			$sql_select = array("t1.emat_id","t1.emat_email_type","t1.emat_email_subject","t1.emat_created_date");
			$this->db->select($sql_select);
			$this->db->from('email_template t1');
			$this->db->where('t1.emat_email_type', $email_type_id);
			$this->db->where('t1.emat_is_active', TRUE);
			$this->db->order_by("t1.emat_created_date", "DESC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}else{
			$this->auth->set_error_message("Requested data id not found");
			return FALSE;
		}
	}


}
