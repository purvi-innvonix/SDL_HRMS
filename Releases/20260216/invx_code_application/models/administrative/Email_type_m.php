<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Email_type_m extends CI_Model {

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
			$this->db->from('email_type');
			$this->db->where("email_type_id", $id);
			$this->db->where("email_type_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function is_email_type_used($id = NULL){
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('email_template');
			$this->db->where("emat_email_type", $id);
			$this->db->where("emat_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL) {

		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.email_type_is_active', TRUE);
		$this->db->where('t1.is_visible_pms', 0);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.email_type_id', $id);
		}
		$this->db->from('email_type t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post() {
	
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$this->db->where('t1.email_type_is_active', TRUE);
		$this->db->where('t1.email_type_title', $this->input->post("email_type_title"));
		$this->db->from('email_type t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["short_title"] . " already exist");
			return FALSE;
		}

		if($this->input->post("allow_multiple_templates") == 1){
			$allow_multiple_templates = 1;
		}else{
			$allow_multiple_templates = 0;
		}

		$user_data = array(
			'email_type_title' => $this->input->post("email_type_title"),
			'email_type_key' => $this->input->post("email_type_key"),
			'allow_multiple_templates' => $allow_multiple_templates,
			"email_type_is_active" => TRUE,
			'email_type_created_by' => $user_id,
			'email_type_updated_by' => $user_id,
			"email_type_created_date" => date("Y-m-d H:i:s"),
			"email_type_updated_date" => date("Y-m-d H:i:s"),
		);

		$return_value = $this->db->insert("email_type", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			/*$this->db->where('t1.emat_is_active', TRUE);
			$this->db->where('t1.emat_email_type', intval($this->input->post("emat_email_type")));
			$this->db->where_not_in('t1.emat_email_type', $id);
			$this->db->from('email_template t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
				return FALSE;
			}*/

			/**check if already added multiple templetes then not possible to uncheck checkbox */
			$sql_select = array("t4.email_type_id", "t5.emat_id");
			$this->db->select($sql_select);
			$this->db->where('t4.email_type_is_active', TRUE);
			$this->db->where('t4.allow_multiple_templates', TRUE);
			$this->db->where('t5.emat_is_active', TRUE);
			$this->db->where('t4.email_type_id', $id);
			$this->db->from('email_type t4');
			$this->db->join('email_template t5', 't4.email_type_id = t5.emat_email_type', "inner");
			if ($this->db->count_all_results() > 1) {
				$this->auth->set_error_message("Not allow to uncheck multiple template beacuse already created multiple templates");
				return FALSE;
			}
			/**End code */

			if($this->input->post("allow_multiple_templates") == 1){
				$allow_multiple_templates = 1;
			}else{
				$allow_multiple_templates = 0;
			}

			$user_data = array(
				'email_type_title' => $this->input->post("email_type_title"),
				//'email_type_key' => $this->input->post("email_type_key"),
				'allow_multiple_templates' => $allow_multiple_templates,
				'email_type_updated_by' => $user_id,
				"email_type_updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('email_type_id', $id);
			$return_value = $this->db->update("email_type", $user_data);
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
				'email_type_updated_by' => $user_id,
				"email_type_updated_date" => date("Y-m-d H:i:s"),
				"email_type_is_active" => FALSE,
			);

			$this->db->where('email_type_id', $id);
			$this->db->update('email_type', $user_data);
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

}
