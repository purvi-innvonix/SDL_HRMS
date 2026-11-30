<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Performance_allowance_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_3";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('salary_performance_allowance');
			$this->db->where("spal_id", $id);
			$this->db->where("spal_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array(), $bonus_year = NULL) {

		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.spal_is_active', TRUE);
		$this->db->where('t2.uacc_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.spal_id', $id);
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
		if (!$is_admin) {
			$this->db->where('t1.spal_uacc_id', $this->current_user["uacc_id"]); // 10-01-18
		}
		if (isset($bonus_year) && !empty($bonus_year)) {
			$this->db->where('YEAR(t1.spal_applicable_date)', $bonus_year);
		}
		$this->db->from('salary_performance_allowance t1');
		$this->db->join('user_accounts t2', 't1.spal_uacc_id = t2.uacc_id', "inner");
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

		$spal_applicable_date = DateTime::createFromFormat('d/m/Y H:i:s', "1/" . $this->input->post("spal_applicable_date", TRUE) . " " . "00:00:00");

		$this->db->where('t1.spal_is_active', TRUE);
		$this->db->where('month(t1.spal_applicable_date)', $spal_applicable_date->format("m"));
		$this->db->where('year(t1.spal_applicable_date)', $spal_applicable_date->format("Y"));
		$this->db->where('t1.spal_uacc_id', $this->input->post("spal_uacc_id", TRUE));
		$this->db->from('salary_performance_allowance t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["short_title"] . " of this month & year all ready exist");
			return FALSE;
		}

		$this->db->trans_begin();

		$user_data = array(
			'spal_uacc_id' => $this->input->post("spal_uacc_id", TRUE),
			'spal_applicable_date' => $spal_applicable_date->format("Y-m-d"),
			'spal_old_salary' => $this->input->post("spal_old_salary", TRUE),
			'spal_increment_amount' => $this->input->post("spal_increment_amount", TRUE),
			'spal_reason' => $this->input->post("spal_reason", TRUE),
			'spal_created_by' => $user_id,
			'spal_updated_by' => $user_id,
			"spal_created_date" => date("Y-m-d H:i:s"),
			"spal_updated_date" => date("Y-m-d H:i:s"),
			"spal_is_active" => TRUE,
		);
		$return_value = $this->db->insert("salary_performance_allowance", $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went to wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been insert");
		}

		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$spal_applicable_date = DateTime::createFromFormat('d/m/Y H:i:s', "01/" . $this->input->post("spal_applicable_date", TRUE) . " " . "00:00:00");

			$this->db->where('t1.spal_is_active', TRUE);
			$this->db->where('month(t1.spal_applicable_date)', $spal_applicable_date->format("m"));
			$this->db->where('year(t1.spal_applicable_date)', $spal_applicable_date->format("Y"));
			$this->db->where('t1.spal_uacc_id', $this->input->post("spal_uacc_id", TRUE));
			$this->db->where_not_in('t1.spal_id', $id);
			$this->db->from('salary_performance_allowance t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " of this month & year all ready exist");
				return FALSE;
			}

			$user_data = array(
				'spal_uacc_id' => $this->input->post("spal_uacc_id", TRUE),
				'spal_applicable_date' => $spal_applicable_date->format("Y-m-d"),
				'spal_old_salary' => $this->input->post("spal_old_salary", TRUE),
				'spal_increment_amount' => $this->input->post("spal_increment_amount", TRUE),
				'spal_reason' => $this->input->post("spal_reason", TRUE),
				'spal_updated_by' => $user_id,
				"spal_updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('spal_id', $id);
			$return_value = $this->db->update("salary_performance_allowance", $user_data);
			if ($return_value) {
				$this->auth->set_status_message($this->cnt["short_title"] . " has been updated");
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
				'spal_updated_by' => $user_id,
				"spal_updated_date" => date("Y-m-d H:i:s"),
				"spal_is_active" => FALSE,
			);

			$this->db->where('spal_id', $id);
			$this->db->update('salary_performance_allowance', $user_data);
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

	function get_user_salary($id = NULL) {

		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_select = array("t2.uacc_ext_salary");
			$this->db->select($sql_select);
			$this->db->from('user_accounts t1');
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->where('t1.uacc_id', $id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row_array();
			}
		}
		return $return_data;
	}

/*Get specific single all appraisal details*/
	function get_user_all_appraisal($id = NULL) {
		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_allowance` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spal_uacc_id` = `t2`.`uacc_id` WHERE  `t2`.`uacc_active` = 1 AND `t1`.`spal_uacc_id` = '".$id."' ORDER BY `t1`.`spal_applicable_date` DESC");
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}
	}

}
