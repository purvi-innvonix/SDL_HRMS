<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Resignation_m extends CI_Model {

	var $table = 'resignation_master t1';
	var $column_order = array('id', 'resign_ext_resignation_date','uacc_ext_resign_reason', 'uacc_ext_resig_approved_date','uacc_ext_resig_approve_notice_last_date','uacc_ext_last_date', 'uacc_ext_resig_status'); //set column field database for datatable orderable
	var $column_search = array('CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` )','id', 'resign_ext_resignation_date', 'uacc_ext_resign_reason', 'uacc_ext_resig_status'); //set column field database for datatable searchable
	var $order = array('id' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_25";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	function index() {
		$return_data = array();
		//Resignation Status List
		$resign_status_list = $this->config->item("resignation_status");
		$approved_key = $resign_status_list[0]['key'];
		$reject_key = $resign_status_list[1]['key'];
		$applied_key = $resign_status_list[2]['key'];
		$withdrawal_key = $resign_status_list[3]['key'];

		/*$this->db->select("t1.uacc_id, t1.first_name, t1.last_name, t2.uacc_ext_resignation_date, t2.uacc_ext_resign_reason, t2.uacc_ext_resig_status, t2.uacc_ext_resig_approved_date, t2.uacc_ext_resig_sys_notice_last_date, t2.uacc_ext_resig_approve_notice_last_date, t2.copy_uacc_ext_resignation_date");
		$this->db->from("user_accounts t1");
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		//$this->db->join('resignation_master t3', 't1.uacc_id = t3.uacc_id',"LEFT");
		$this->db->group_start();
		$this->db->where('t2.uacc_ext_resignation_date IS NOT NULL', null, false);
		$this->db->or_where('t2.uacc_ext_resig_status IS NOT NULL', null, false);
		$this->db->group_end();
		$this->db->order_by("t2.uacc_ext_resignation_date", "desc");*/

		$this->db->select("t1.*, t2.first_name, t2.last_name");
		$this->db->from("resignation_master t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->group_start();
		$this->db->where('t1.uacc_ext_resig_status', $approved_key);
		$this->db->or_where('t1.uacc_ext_resig_status', $applied_key);
		$this->db->group_end();
		$this->db->order_by("t1.id", "desc");
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->result_array();
		}
		return $return_data;
	}

	/**
	*Get specific resignation detail using resign id 
	*/
	function get_resignation_details($resign_id=NULL){
		$return_data = array();
		$this->db->select("t1.*, t2.first_name, t2.last_name");
		$this->db->from("resignation_master t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		//$this->db->where('t1.is_delete', FALSE);
		if(isset($resign_id) && !empty($resign_id)){
			$this->db->where('t1.id', $resign_id);
		}
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->result_array();
			$return_data = $return_data[0];
		}
		return $return_data;
	}

	private function _get_datatables_query() {
		//Resignation Status List
		$resign_status_list = $this->config->item("resignation_status");
		$approved_key = $resign_status_list[0]['key'];
		$reject_key = $resign_status_list[1]['key'];
		$applied_key = $resign_status_list[2]['key'];
		$withdrawal_key = $resign_status_list[3]['key'];
		$left_without_notice_key = $resign_status_list[4]['key'];
		$resign_status_array = $_POST['resignation_status_filter'];

		$this->db->select("t1.*, t2.first_name, t2.last_name");
		$this->db->group_start();
		$this->db->where_in('uacc_ext_resig_status', $resign_status_array);
		//$this->db->where('uacc_ext_resig_status', $approved_key);
		//$this->db->or_where('uacc_ext_resig_status', $applied_key);
		//$this->db->or_where('uacc_ext_resig_status', $left_without_notice_key);
		/*if(isset($_POST['withdraw_filter']) &&  !empty($_POST['withdraw_filter'])){
			$this->db->or_where('uacc_ext_resig_status', $withdrawal_key);
		}
		if(isset($_POST['reject_filter']) && !empty($_POST['reject_filter'])){	
			$this->db->or_where('uacc_ext_resig_status', $reject_key);
		}
		if(isset($_POST['without_notice_filter']) && !empty($_POST['without_notice_filter'])){	
			$this->db->or_where('uacc_ext_resig_status', $left_without_notice_key);
		}*/
		$this->db->group_end();
		$this->db->from($this->table);
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");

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
		$this->db->order_by("t1.id", "desc");
		$query = $this->db->get();
		//print_r($this->db->last_query());exit;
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

	public function activate_exit_form($resign_id){
		$return_data = FALSE;
		if($resign_id){
			$resign_data = array(
				"is_activated_exit_form" => TRUE,
				"updated_by" => $current_user_id = $this->current_user["uacc_id"],
				"updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('id', $resign_id);
			$this->db->update('resignation_master', $resign_data);
			$return_data = TRUE; 
		}
		return $return_data;
	}
	
}
