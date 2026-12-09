<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Rating_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_20_2";
		$this->cnt = $this->cnt_settings["cnt_20"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.sheet_title", "t2.desg_id", "t3.first_name", "t3.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.user_kra_id', $id);
		}
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		//echo $this->db->last_query();
		return $return_data;
	}

	var $rating_dt_column_search = array(
		't1.user_kra_id',
		't2.sheet_title',
		't3.first_name',
		't3.last_name',
		't1.month_year',
	);

	private function _get_datatables_query_rating() {
		$this->db->select("t1.*, t2.sheet_title, t2.desg_id, t3.first_name, t3.last_name", FALSE);
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);

		/* Global search */
		$search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
		if (!empty($search)) {
			$this->db->group_start();
			$first = TRUE;
			foreach ($this->rating_dt_column_search as $item) {
				if ($first) {
					$this->db->like($item, $search);
					$first = FALSE;
				} else {
					$this->db->or_like($item, $search);
				}
			}
			$this->db->group_end();
		}

		/* Ordering */
		$order_col = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
		$order_dir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
		$order_columns = array('t1.user_kra_id', 't2.sheet_title', 't1.till_user_date', 't1.till_manager_date', 't1.month_year', 't1.created_date');
		$order_column = isset($order_columns[$order_col]) ? $order_columns[$order_col] : 't1.created_date';
		$this->db->order_by($order_column, $order_dir);
	}

	public function get_datatables_rating() {
		$this->_get_datatables_query_rating();
		if (isset($_POST['length']) && intval($_POST['length']) != -1) {
			$this->db->limit(intval($_POST['length']), intval($_POST['start']));
		}
		return $this->db->get()->result_array();
	}

	public function count_filtered_rating() {
		$this->_get_datatables_query_rating();
		return $this->db->get()->num_rows();
	}

	public function count_rating() {
		$this->db->select("t1.user_kra_id", FALSE);
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		return $this->db->get()->num_rows();
	}

	public function post($kra_sheet_id) {
		$this->db->trans_begin();
		$return_value = FALSE;

		$till_user_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("till_user_date") . " " . "00:00:00");
		$till_manager_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("till_manager_date") . " " . "00:00:00");
		$month_year = DateTime::createFromFormat('m/Y H:i:s', $this->input->post("month_year") . " " . "00:00:00");

		$kra_data = array(
			"uacc_id" => $this->input->post("uacc_id"),
			"fk_kra_sheet_id" => $kra_sheet_id,
			"till_user_date" => $till_user_date->format("Y-m-d"),
			"till_manager_date" => $till_manager_date->format("Y-m-d"),
			"month_year" => $month_year->format("Y-m-01"),
			"status" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("user_kra", $kra_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function put($kra_sheet_id = NULL, $id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;

		$till_user_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("till_user_date") . " " . "00:00:00");
		$till_manager_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("till_manager_date") . " " . "00:00:00");
		$month_year = DateTime::createFromFormat('m/Y H:i:s', $this->input->post("month_year") . " " . "00:00:00");

		$kra_data = array(
			"uacc_id" => $this->input->post("uacc_id"),
			"fk_kra_sheet_id" => $kra_sheet_id,
			"till_user_date" => $till_user_date->format("Y-m-d"),
			"till_manager_date" => $till_manager_date->format("Y-m-d"),
			"month_year" => $month_year->format("Y-m-01"),
			"status" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->where('user_kra_id', $id);
		$this->db->update('user_kra', $kra_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$kra_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('user_kra_id', $id);
			$this->db->update('user_kra', $kra_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting ");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing ");
			return FALSE;
		}
	}

	public function is_jr_emp_filled_sheet($kra_sheet_id = NULL) {
		$return_data = array();
		$this->db->select('user_kra_rating_id');
		$this->db->where('is_delete', FALSE);
		$this->db->where('fk_user_kra_id', $kra_sheet_id);
		$this->db->where('your_avg_rating !=', NULL);
		$this->db->from('user_kra_rating');
		$return_data = $this->db->get()->row();
		return $return_data;
	}
}
