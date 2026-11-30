<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Tds_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_1";
		$this->cnt = $this->cnt_settings["cnt_11"]['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_tds_info');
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

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t3.tds_financial_year_start", "t3.tds_financial_year_end");
		$this->db->select($sql_select);
		$this->db->where('t1.tds_is_active', TRUE);
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t3.tds_is_active', TRUE);
		if (!$is_admin) {
			$this->db->where('t1.tds_uacc_id', $user_id);
		}
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.tds_id', $id);
		}
		$this->db->from('user_tds_info t1');
		$this->db->join('user_accounts t2', 't1.tds_uacc_id = t2.uacc_id', "inner");
		$this->db->join('ads_tds_info t3', 't1.tds_financial_year = t3.tds_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function tds_financial_year() {

		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.tds_id", "t1.tds_financial_year_start", "t1.tds_financial_year_end");
		$this->db->select($sql_select);
		$this->db->where('t1.tds_is_active', TRUE);
		$this->db->order_by('t1.tds_financial_year_start', "asc");
		$this->db->from('ads_tds_info t1');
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

		$user_data = array(
			"tds_uacc_id" => $user_id,
			'tds_financial_year' => $this->input->post("tds_financial_year"),
			'tds_section1_80C' => $this->input->post("tds_section1_80C"),
			'tds_section2_80ccc' => $this->input->post("tds_section2_80ccc"),
			'tds_section3_80d' => $this->input->post("tds_section3_80d"),
			'tds_section4_hlp' => $this->input->post("tds_section4_hlp"),
			'tds_section5_hli' => $this->input->post("tds_section5_hli"),
			'tds_section6_other' => $this->input->post("tds_section6_other"),
			'tds_created_by' => $user_id,
			'tds_updated_by' => $user_id,
			"tds_created_date" => date("Y-m-d H:i:s"),
			"tds_updated_date" => date("Y-m-d H:i:s"),
			"tds_is_active" => TRUE,
		);
		if ($is_admin) {
			$user_data["tds_uacc_id"] = $this->input->post("tds_uacc_id");
		}

		$return_value = $this->db->insert("user_tds_info", $user_data);
		if ($return_value) {
			$this->auth->set_status_message("TDS Information has been inserted");
		}
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$user_data = array(
				'tds_financial_year' => $this->input->post("tds_financial_year"),
				'tds_section1_80C' => $this->input->post("tds_section1_80C"),
				'tds_section2_80ccc' => $this->input->post("tds_section2_80ccc"),
				'tds_section3_80d' => $this->input->post("tds_section3_80d"),
				'tds_section4_hlp' => $this->input->post("tds_section4_hlp"),
				'tds_section5_hli' => $this->input->post("tds_section5_hli"),
				'tds_section6_other' => $this->input->post("tds_section6_other"),
				'tds_updated_by' => $user_id,
				"tds_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($is_admin) {
				$user_data["tds_uacc_id"] = $this->input->post("tds_uacc_id");
			}
			$this->db->where('tds_id', $id);
			$return_value = $this->db->update("user_tds_info", $user_data);
			if ($return_value) {
				$this->auth->set_status_message("TDS Information has been updated");
			}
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
			$this->db->update('user_tds_info', $user_data);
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
