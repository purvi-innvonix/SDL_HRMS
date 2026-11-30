<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Holiday_management_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_3";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('holiday_master');
			$this->db->where("hldm_id", $id);
			$this->db->where("hldm_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array()) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.hldm_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.hldm_id', $id);
		}
		if (isset($where) && !empty($where)) {
			$this->db->where($where);
		}
		if (isset($or_where) && !empty($or_where)) {
			$this->db->or_where($or_where);
		}
		if (isset($where_in) && !empty($where_in)) {
			$this->db->where_in($where_in);
		}
		if (isset($or_where_in) && !empty($or_where_in)) {
			$this->db->or_where_in($or_where_in);
		}
		$this->db->from('holiday_master t1');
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

		$hldm_date = DateTime::createFromFormat('d-m-Y H:i:s', $this->input->post("hldm_date", TRUE) . " " . "00:00:00");

		$this->db->where('t1.hldm_is_active', TRUE);
		$this->db->where('t1.hldm_date', $hldm_date->format("Y-m-d"));
		$this->db->from('holiday_master t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["short_title"] . " already exist");
			return FALSE;
		}

		/**If date is already inserted as a working day then not allow to as a holiday */
		$this->db->where('t5.wd_date', $hldm_date->format("Y-m-d"));
		$this->db->from('working_day_master t5');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message("This date already exist in working day");
			return FALSE;
		}
		/**End code */

		$user_data = array(
			'hldm_title' => $this->input->post("hldm_title", TRUE),
			'hldm_date' => $hldm_date->format("Y-m-d"),
			'hldm_message' => $this->input->post("hldm_message", TRUE),
			'hldm_created_by' => $user_id,
			'hldm_updated_by' => $user_id,
			"hldm_created_date" => date("Y-m-d H:i:s"),
			"hldm_updated_date" => date("Y-m-d H:i:s"),
			"hldm_is_active" => TRUE,
		);

		$return_value = $this->db->insert("holiday_master", $user_data);
		if ($return_value) {
			$this->auth->set_status_message("Holiday has been added sucessfully");
		}
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$hldm_date = DateTime::createFromFormat('d-m-Y H:i:s', $this->input->post("hldm_date", TRUE) . " " . "00:00:00");

		if (isset($id) && !is_null($id)) {

			$this->db->where('t1.hldm_is_active', TRUE);
			$this->db->where('t1.hldm_date', $hldm_date->format("Y-m-d"));
			$this->db->where_not_in('t1.hldm_id', $id);
			$this->db->from('holiday_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " already exist");
				return FALSE;
			}

			/**If date is already inserted as a working day then not allow to as a holiday */
			$this->db->where('t5.wd_date', $hldm_date->format("Y-m-d"));
			$this->db->from('working_day_master t5');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message("This date already exist in working day");
				return FALSE;
			}
			/**End code */

			$user_data = array(
				'hldm_title' => $this->input->post("hldm_title", TRUE),
				'hldm_date' => $hldm_date->format("Y-m-d"),
				'hldm_message' => $this->input->post("hldm_message", TRUE),
				'hldm_updated_by' => $user_id,
				'hldm_updated_date' => date("Y-m-d H:i:s"),
			);

			$this->db->where('hldm_id', $id);
			$return_value = $this->db->update("holiday_master", $user_data);
			if ($return_value) {
				$this->auth->set_status_message("Holiday has been updated sucessfully");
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
				'hldm_updated_by' => $user_id,
				"hldm_updated_date" => date("Y-m-d H:i:s"),
				"hldm_is_active" => FALSE,
			);

			$this->db->where('hldm_id', $id);
			$this->db->update('holiday_master', $user_data);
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
