<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Resource_management_m extends CI_Model {

	//Resource Management Module
	var $resourceTbl = 'resource_management_master';
	var $columnresourceOrder = array('created_date');
	var $columnresourceSearch = array('CONCAT(`first_name`, " ", `last_name` )','created_date');
	var $resourceOrder = array('created_date' => 'desc');

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_29";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;	
	}

    private function _get_datatables_query_resource_image() {
        $is_admin = $this->auth->is_admin();
		$uaccId = array();

		$uaccId = ($_POST['uacc_id']) ? ($_POST['uacc_id']) : array();
		$startDate = ($_POST['start_date']) ? date("Y-m-d 00:00:00", strtotime($_POST['start_date'])) : NULL;
		$endDate = ($_POST['end_date']) ? date("Y-m-d 23:59:59", strtotime($_POST['end_date'])) : NULL;

		$this->db->select('t1.*,t2.first_name, t2.last_name');
		$this->db->from($this->resourceTbl. ' t1');

		// $this->db->join('skill_masters t2', 't1.skill_id = t2.id', "LEFT");
        if($is_admin){
            if(isset($uaccId) && !empty($uaccId)){
                $this->db->where_in('t1.uacc_id', $uaccId);
            }
        }else{
            $user_id = $this->current_user["uacc_id"];
            $this->db->where('t1.uacc_id', $user_id);
        }

		if($startDate && $endDate){
			$this->db->group_start();
			$this->db->where('t1.created_date >=', $startDate);
			$this->db->where('t1.created_date <=', $endDate);
			$this->db->group_end();
		}

		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
		$this->db->where('t1.is_delete', FALSE);

		$i = 0;
		foreach ($this->columnresourceSearch as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start(); 
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				if (count($this->columnresourceSearch) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->columnresourceOrder[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function getImageApiUser() {
		$this->_get_datatables_query_resource_image();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_resource_image() {
		$this->_get_datatables_query_resource_image();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_resource_image() {
		$this->db->where('is_delete', false);
		$this->db->from($this->resourceTbl);
		return $this->db->count_all_results();
	}
    
}