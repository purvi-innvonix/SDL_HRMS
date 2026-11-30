<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Tds_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_6";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_6"];
		$this->child = $this->cnt["childs"];
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('ads_tds_info');
			$this->db->where("tds_id", $id);
			$this->db->where("tds_is_active", TRUE);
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

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.tds_is_active', TRUE);
		$this->db->where('t2.uacc_active', TRUE);
		if (!$is_admin) {
			$this->db->where('t1.tds_uacc_id', $user_id);
		}
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.tds_id', $id);
		}
		$this->db->from('ads_tds_info t1');
		$this->db->join('user_accounts t2', 't1.tds_uacc_id = t2.uacc_id', "inner");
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

		$tds_financial_year_start = DateTime::createFromFormat('d/m/Y', "01/01/" . $this->input->post("tds_financial_year_start"));
		$tds_financial_year_end = DateTime::createFromFormat('d/m/Y', "01/01/" . $this->input->post("tds_financial_year_end"));
		$diff = $tds_financial_year_start->diff($tds_financial_year_end);

		if ($diff->y != 1) {
			$this->auth->set_error_message("Select valid year range for " . $this->cnt["short_title"]);
			return FALSE;
		}

		$this->db->where('t1.tds_is_active', TRUE);
		$this->db->where('t1.tds_financial_year_start', $tds_financial_year_start->format("Y"));
		$this->db->where('t1.tds_financial_year_end', $tds_financial_year_end->format("Y"));
		$this->db->from('ads_tds_info t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message("financial year information already exist");
			return FALSE;
		}

		$user_data = array(
			"tds_uacc_id" => $user_id,
			'tds_financial_year_start' => $tds_financial_year_start->format("Y"),
			'tds_financial_year_end' => $tds_financial_year_end->format("Y"),
			'tds_created_by' => $user_id,
			'tds_updated_by' => $user_id,
			"tds_created_date" => date("Y-m-d H:i:s"),
			"tds_updated_date" => date("Y-m-d H:i:s"),
			"tds_is_active" => TRUE,
		);

		$return_value = $this->db->insert("ads_tds_info", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$tds_financial_year_start = DateTime::createFromFormat('d/m/Y', "01/01/" . $this->input->post("tds_financial_year_start"));
			$tds_financial_year_end = DateTime::createFromFormat('d/m/Y', "01/01/" . $this->input->post("tds_financial_year_end"));
			$diff = $tds_financial_year_start->diff($tds_financial_year_end);

			if ($diff->y != 1) {
				$this->auth->set_error_message("Select valid year range for " . $this->cnt["short_title"]);
				return FALSE;
			}

			$user_data = array(
				"tds_uacc_id" => $user_id,
				'tds_financial_year_start' => $tds_financial_year_start->format("Y"),
				'tds_financial_year_end' => $tds_financial_year_end->format("Y"),
				'tds_updated_by' => $user_id,
				"tds_updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('tds_id', $id);
			$return_value = $this->db->update("ads_tds_info", $user_data);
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
				'tds_updated_by' => $user_id,
				"tds_updated_date" => date("Y-m-d H:i:s"),
				"tds_is_active" => FALSE,
			);
			$this->db->where('tds_id', $id);
			$this->db->update('ads_tds_info', $user_data);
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
