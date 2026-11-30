<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Letter_template_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_4";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_4"];
		$this->child = $this->cnt["childs"];
		$this->assets_key = $this->cnt["assets_key"];
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('letter_template');
			$this->db->where("letr_id", $id);
			$this->db->where("letr_is_active", TRUE);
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
		$this->db->where('t1.letr_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.letr_id', $id);
		}
		$this->db->from('letter_template t1');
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

		$this->db->where('t1.letr_is_active', TRUE);
		$this->db->where('t1.letr_title', $this->input->post("letr_title"));
		$this->db->from('letter_template t1');
		if ($this->db->count_all_results() > 0) {
			echo $this->db->last_query();
			$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
			return FALSE;
		}

		$user_data = array(
			'letr_title' => $this->input->post("letr_title"),
			'letr_asst_id' => $this->input->post("letr_asst_id"),
			'letr_message' => $this->input->post("letr_message"),
			'letr_created_by' => $user_id,
			'letr_updated_by' => $user_id,
			"letr_created_date" => date("Y-m-d H:i:s"),
			"letr_updated_date" => date("Y-m-d H:i:s"),
			"letr_is_active" => TRUE,
		);

		$return_value = $this->db->insert("letter_template", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$this->db->where('t1.letr_is_active', TRUE);
			$this->db->where('t1.letr_title', $this->input->post("letr_title"));
			$this->db->where_not_in('t1.letr_id', $id);
			$this->db->from('letter_template t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
				return FALSE;
			}

			$user_data = array(
				'letr_title' => $this->input->post("letr_title"),
				'letr_asst_id' => $this->input->post("letr_asst_id"),
				'letr_message' => $this->input->post("letr_message"),
				'letr_updated_by' => $user_id,
				'letr_updated_date' => date("Y-m-d H:i:s"),
			);

			$this->db->where('letr_id', $id);
			$return_value = $this->db->update("letter_template", $user_data);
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
				'letr_updated_by' => $user_id,
				"letr_updated_date" => date("Y-m-d H:i:s"),
				"letr_is_active" => FALSE,
			);

			$this->db->where('letr_id', $id);
			$this->db->update('letter_template', $user_data);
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
