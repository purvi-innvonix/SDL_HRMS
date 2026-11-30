<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Deduction_credit_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_5";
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

	function index($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array()) {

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
		$this->db->from('salary_performance_allowance t1');
		$this->db->join('user_accounts t2', 't1.spal_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function getDeductedAmountByUser($id = NULL) {
		$result = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->select('*');
			$this->db->from('salary_master');
			$this->db->where("uacc_id", $id);
			//$this->db->where("deduction_amount_status", 0);
			$this->db->where("salm_ded_deduction_policy_amount!= ", 0, FALSE);
			$result = $this->db->get()->result_array();
		}
		return $result;
	}

	function post() {
		$return_value = FALSE;

		$this->db->trans_begin();

		/*update status for that month in salary master start*/
		$user_data = array(
			'deduction_amount_status' => 1,
		);
		$this->db->where_in('id', array_keys($this->input->post("ded_month[]")));
		$return_value = $this->db->update("salary_master", $user_data);

		/*update status for that month in salary master start*/

		/*get month for credit - if in 10 this this othewise in next month start*/

		$this->db->select('*');
		$this->db->where('uacc_id', $this->input->post("ded_emp"));
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$this->db->from('salary_master');
		$sql_query = $this->db->get();
		$get_last_generated_salary = $sql_query->row();
		$last_generated_salary_m = DateTime::createFromFormat('d/m/Y', "01/" . $get_last_generated_salary->salm_month_id . "/" . $get_last_generated_salary->salm_year_id);
		$last_generated_salary_m->add(new DateInterval('P1M'));
		$bonus_m = $last_generated_salary_m->format("F-Y");

		/*print_r($last_generated_salary_m);
				exit;

				$today = date('d');
				if ($today > 10) {
					$bonus_m = date('F-Y');
				} else {
					$date = date("Y-m-01");
					$date = date('Y-m-d', strtotime('-1 month', strtotime($date)));
					$date = DateTime::createFromFormat('Y-m-d', $date);
					$bonus_m = $date->format('F-Y');
				}
				*/

		//$bonus_m = 'May-2018';

		/*get month for credit - if in 10 this this othewise in next month end*/

		/*fetch prev credit deduction start*/

		$this->db->select('*');
		$this->db->where('uacc_id', $this->input->post("ded_emp"));
		$this->db->from('user_accounts_extrainfo');
		$sql_query = $this->db->get();
		$bonus_month = $sql_query->row();

		$total_deduction_bonus = array_sum(array_values($this->input->post("ded_month[]")));

		$total_deduction = $bonus_month->uacc_ext_deduction_bonus;

		if ($bonus_month->uacc_ext_deduction_bonus_month != $bonus_m) {
			$total_deduction = $total_deduction_bonus;
		} else {
			$total_deduction += $total_deduction_bonus; // that current deduction in prev deduction credit amount
		}

		/*fetch prev credit deduction end*/

		/*store month and amount for add in salary slip start*/{
			$user_data = array(
				'uacc_ext_deduction_bonus' => $total_deduction,
				'uacc_ext_deduction_bonus_month' => $bonus_m,
			);
		}

		$this->db->where('uacc_id', $this->input->post("ded_emp"));
		$return_value = $this->db->update("user_accounts_extrainfo", $user_data);

		/*store month and amount for add in salary slip end*/

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went to wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been updated");
		}

		return $return_value;
	}

}
