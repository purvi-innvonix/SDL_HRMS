<?php
// Created By: Dhrumi Suthar
// Date: 17-07-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_list_m extends CI_Model {

	var $table = 'leave_list';
	var $column_order = array('full_name', 'leav_primary_type_name', 'leav_day_type', 'leav_no_of_days', 'leav_created_date', 'leav_start_date', 'leav_end_date', 'leav_status', null, 'leav_reason', null); //set column field database for datatable orderable
	var $column_search = array('full_name', 'leav_primary_type_name', 'leav_day_type', 'leav_no_of_days', 'leav_created_date', 'leav_start_date', 'leav_end_date', 'leav_status', 'leav_reason'); //set column field database for datatable searchable
	var $order = array('leav_created_date' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_4";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
		$this->recursion_leaves_user_list = array();
	}

	public function get_leaves_list($from_date = NULL, $to_date = NULL, $uacc_id = NULL, $leave_status = NULL, $leave_type = NULL) {
		$return_data = array();
		$this->recursion_leaves_user_list = array();
		$list = $this->config->item("app_settings_14");
		$system_leave = array_search("system_leave", array_column($list, 'dev_key'));
		$comp_leave = array_search("comp_leave", array_column($list, 'dev_key'));
		$leav_system_type = $list[$system_leave]['key'];
		$leav_comp_type = $list[$comp_leave]['key'];

		$sql_select = array("t1.*", "t2.uacc_id as leav_apply_by_id", "t2.first_name as leav_apply_by_first_name", "t2.last_name as leav_apply_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.leav_is_delete', FALSE);
		$this->db->where('t2.uacc_active', TRUE);

		if (isset($from_date) && !is_null($from_date) && isset($to_date) && !is_null($to_date)) {
			$from_date = DateTime::createFromFormat('d-m-Y', $from_date);
			$to_date = DateTime::createFromFormat('d-m-Y', $to_date);
			$from_date = $from_date->format('Y-m-d');
			$to_date = $to_date->format('Y-m-d');

			$this->db->group_start();
			if ((isset($from_date) && ($from_date != '')) && (isset($to_date) && ($to_date != ''))) {
				$this->db->group_start();
				$this->db->where('t1.leav_start_date >= ', $from_date);
				$this->db->where('t1.leav_start_date <= ', $to_date);
				$this->db->group_end();

				$this->db->or_group_start();
				$this->db->where('t1.leav_end_date >= ', $from_date);
				$this->db->where('t1.leav_end_date <= ', $to_date);
				$this->db->group_end();

			} else if (isset($from_date) && ($from_date != '')) {

				$this->db->group_start();
				$this->db->where('t1.leav_start_date >= ', $from_date);
				$this->db->or_where('t1.leav_end_date >= ', $from_date);
				$this->db->group_end();
			} else if (isset($to_date) && ($to_date != '')) {

				$this->db->group_start();
				$this->db->where('t1.leav_start_date <= ', $to_date);
				$this->db->or_where('t1.leav_end_date <= ', $to_date);
				$this->db->group_end();
			}
			$this->db->group_end();

		}

		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('t1.leav_uacc_id', $uacc_id);
		}
		if (isset($leave_status) && !is_null($leave_status)) {
			$this->db->where('t1.leav_status', $leave_status);
		}
		if (isset($leave_type) && !is_null($leave_type)) {
			$this->db->where('t1.leav_primary_type', $leave_type);
		}

		$this->db->where('t1.leav_primary_type !=', $leav_system_type);
		$this->db->where('t1.leav_primary_type !=', $leav_comp_type);
		$this->db->from('leave_master t1');
		$this->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		//return $this->db->last_query();
		if ($sql_query->num_rows() > 0) {
			$return_data['leave'] = $sql_query->result_array();
		} else {
			$return_data['leave'] = array();
		}

		return $return_data;
	}

	private function _get_datatables_query() {
		$this->db->from($this->table);

		if (isset($_POST['user_account']) && !empty($_POST['user_account']) && ($_POST['user_account'] != '')) {
			$this->db->where('leav_uacc_id', $_POST['user_account']);
		}

		if (isset($_POST['leave_type']) && !empty($_POST['leave_type']) && ($_POST['leave_type'] != '')) {
			$this->db->where('leav_primary_type', $_POST['leave_type']);
		}

		if (isset($_POST['leave_status']) && !empty($_POST['leave_status']) && ($_POST['leave_status'] != '')) {
			$this->db->where('leav_status', $_POST['leave_status']);
		}

		if (isset($_POST['from_date']) && !is_null($_POST['from_date']) && ($_POST['from_date'] != '')) {
			$from_date = DateTime::createFromFormat('d-m-Y', $_POST['from_date']);
			$from_date = $from_date->format('Y-m-d');
		} else {
			$from_date = NULL;
		}
		if (isset($_POST['to_date']) && !is_null($_POST['to_date']) && ($_POST['to_date'] != '')) {
			$to_date = DateTime::createFromFormat('d-m-Y', $_POST['to_date']);
			$to_date = $to_date->format('Y-m-d');
		} else {
			$to_date = NULL;
		}

		$user_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		if ($is_admin || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {

		} else {
			$this->db->group_start();
			$this->db->where('leav_uacc_id', intval($this->current_user["uacc_id"]));
			if (isset($_POST['ids']) && !empty($_POST['ids'])) {
				$this->db->or_where_in('leav_uacc_id', $_POST['ids']);
			}
			$this->db->group_end();
		}

		if ((isset($from_date) && ($from_date != '')) && (isset($to_date) && ($to_date != ''))) {
			$this->db->group_start();
			$this->db->group_start();
			$this->db->where('leav_start_date >= ', $from_date);
			$this->db->where('leav_start_date <= ', $to_date);
			$this->db->group_end();
			$this->db->or_group_start();
			$this->db->where('leav_end_date >= ', $from_date);
			$this->db->where('leav_end_date <= ', $to_date);
			$this->db->group_end();
			$this->db->group_end();

		} else if (isset($from_date) && ($from_date != '')) {

			$this->db->group_start();
			$this->db->where('leav_start_date >= ', $from_date);
			$this->db->or_where('leav_end_date >= ', $from_date);
			$this->db->group_end();
		} else if (isset($to_date) && ($to_date != '')) {

			$this->db->group_start();
			$this->db->where('leav_start_date <= ', $to_date);
			$this->db->or_where('leav_end_date <= ', $to_date);
			$this->db->group_end();
		}

		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}

				//last loop
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}

		$query = $this->db->get();
		//echo $this->db->last_query();exit;
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

}

?>