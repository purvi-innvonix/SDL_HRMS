<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pro_doc_m extends CI_Model {

	var $table = 'project_master';
	var $column_order = array('project_id', 'project_name', 'project_created_by', 'project_created_date'); //set column field database for datatable orderable
	var $column_search = array('project_id', 'project_name', 'project_created_by', 'project_created_date'); //set column field database for datatable searchable
	var $order = array('project_created_date' => 'desc'); // default order

	var $column_order_docs = array('','','t1.name', 't1.created_by', 't1.created_date', 't1.updated_date', 't1.type');
	var $column_search_docs = array('t1.name');
	var $order_docs = array('t1.name'=> 'desc');

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_26_1";
		$this->cnt = $this->cnt_settings["cnt_26"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	function index($id = NULL) {
		$return_data = array();
		$uacc_id = $this->current_user["uacc_id"];
		$admin_id = get_admin_id();
		$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`');
		$this->db->from($this->table. ' t1');
		$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "inner join");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->group_start();
		$this->db->where('t1.status', TRUE);
        $this->db->where('t1.project_id', $id);
		$this->db->group_end();
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function get_project_data($pro_id=NULL){
		$return_data = array();
		if($pro_id){
			$this->db->select('t1.*');
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.project_id', $pro_id);
			$this->db->where('t1.is_delete', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}
		return $return_data;
	}	
	
	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get(); //print_r($this->db->last_query());exit;
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		return $this->db->count_all_results();
	}

	private function _get_datatables_query() {
		$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$is_fav_page = $_POST['is_fav_page'];
        $pro_id = $_POST['pro_id'];

		$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t5`.`status` as `fav_status`, `t5`.`uacc_id` as `fav_uacc_id`');
		$this->db->from($this->table. ' t1');
		$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "inner join");
		$this->db->where('t1.is_delete', FALSE);
        $this->db->where('t1.project_id', $pro_id);
		$this->db->order_by("t1.project_created_date", "desc");

		if (isset($_POST['pro_status']) && !empty($_POST['pro_status']) && $_POST['pro_status'] != '' && $is_admin) {
			$this->db->where('t1.status', FALSE);
		}else{
			$this->db->group_start();
			$this->db->where('t1.status', TRUE);
			$this->db->or_where('t1.status', NULL);
			$this->db->group_end();
		}
		if(!$is_admin){
			$this->db->join('project_members t3', 't3.pro_id = t1.project_id AND t3.uacc_id ='.$uacc_id, 'inner join');
			$this->db->join('document_masters t6', 't6.pro_id = t1.project_id', 'inner join');
			$this->db->join('document_shares t7', 't7.doc_id = t6.id AND t7.to_uacc_id ='.$uacc_id, 'inner join');
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t6.is_delete', FALSE);
			$this->db->where('t7.is_delete', FALSE);
			$this->db->group_by('t1.project_id');
		}

		if($is_fav_page){
			$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'RIGHT');
			$this->db->where('t5.status', TRUE);
		}else{
			$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'LEFT');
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

	//Get parent folder permission
	public function get_parent_folder_permission($doc_id = NULL, $loc_path = NULL, $pro_id = NULL){
		$return_data = TRUE;
		$get_share_data = NULL;
		if(!empty($loc_path) && !empty($doc_id)){
			$remove_last_slash = rtrim($loc_path, '/');
			$exp_slug = explode("/",$remove_last_slash);
			$total_val = count($exp_slug);
			if($pro_id){
				$loop_count = 3;
			}else{
				$loop_count = 2;
			}
			if($total_val > $loop_count){
				for ($i=$total_val; $i > $loop_count ; $i--) {
					$get_slug = substr(strrchr(rtrim($loc_path, '/'), '/'), 1);
					$loc_path = rtrim($loc_path, '/');
					$loc_path = preg_replace('#[^/]*$#', '', $loc_path);
					$current_user = $this->current_user["uacc_id"];
					$this->db->select('t1.id, t1.is_all_user');
					$this->db->from('document_masters t1');
					if(!empty($pro_id)){
						$this->db->where('t1.pro_id', $pro_id);
					}else{
						$this->db->where('t1.other_doc', TRUE);
					}
					$this->db->where('t1.path', $loc_path);
					$this->db->where('t1.slug', $get_slug);
					$this->db->where('t1.is_delete', FALSE);
					$sql_pre_result = $this->db->get();
					if ($sql_pre_result->num_rows() > 0) {
						$get_id = $sql_pre_result->row();
						if($get_id){
							$get_doc_id = $get_id->id;
							$is_all_user = $get_id->is_all_user;
							$this->db->select('t2.*');
							$this->db->from('document_shares t2');
							$this->db->where('t2.doc_id', $get_doc_id);
							$this->db->where('t2.ref_doc_id', $get_doc_id);
							$this->db->where('t2.is_delete', FALSE);
							$sql_query = $this->db->get();
							if ($sql_query->num_rows() > 0) {
								$get_share_data = $sql_query->result_array();
								if(!empty($get_share_data)){
									foreach ($get_share_data as $key => $share_data) {
										//record insert share user detail in share table
										if(is_array($doc_id)){
											foreach ($doc_id as $key => $va) {
												delete_specific_doc($va, $share_data['to_uacc_id']);
												$share_user_record[] = array(
													'doc_id' => $va,
													'from_uacc_id' => $share_data['from_uacc_id'],
													'to_uacc_id' => $share_data['to_uacc_id'],
													'ref_doc_id' => $get_doc_id,
													'doc_permission' => $share_data['doc_permission'],
													"created_by" => $current_user,
													'updated_by' => $current_user,
													'created_date' => date("Y-m-d H:i:s"),
													'updated_date' => date("Y-m-d H:i:s"),
													"is_delete" => FALSE,
												);
												//Update data master 
												$docDataMaster[] = array(
													'id' => $va,
													"is_all_user" => $is_all_user,
												);
											}
										}else{
											delete_specific_doc($doc_id, $share_data['to_uacc_id']);
											$share_user_record[] = array(
												'doc_id' => $doc_id,
												'ref_doc_id' => $get_doc_id,
												'from_uacc_id' => $share_data['from_uacc_id'],
												'to_uacc_id' => $share_data['to_uacc_id'],
												'doc_permission' => $share_data['doc_permission'],
												"created_by" => $current_user,
												'updated_by' => $current_user,
												'created_date' => date("Y-m-d H:i:s"),
												'updated_date' => date("Y-m-d H:i:s"),
												"is_delete" => FALSE,
											);
											//Update data master 
											$docDataMaster[] = array(
												'id' => $doc_id,
												"is_all_user" => $is_all_user,
											);
										}	
									}
								}
							}
						}
					}
				}
				//Insert all starting from root permission entry
				if(!empty($share_user_record)){
					$this->db->insert_batch('document_shares', $share_user_record);	
				}
				if(!empty($docDataMaster)){
					$this->db->update_batch('document_masters', $docDataMaster, 'id');
				}
			}
		}
		return $return_data;
	}

	function get_datatables_docs() {
		$this->_get_datatables_query_docs();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();//print_r($this->db->last_query());exit;
		return $query->result();
	}

	function count_filtered_docs() {
		$this->_get_datatables_query_docs();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_docs() {
		return $this->db->count_all_results();
	}

	private function _get_datatables_query_docs() {
		$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$page_type = $_POST['page_type'];
		$pro_slug = $_POST['pro_slug'];
		$pro_id = $_POST['pro_id'];
		
		//if(isset($page_type) && ($page_type == "doc_page")){
			if($is_admin){
				$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`');
			}else{
				$this->db->distinct();
				$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t3`.`id` as `share_id`, `doc_permission` ');
			}
			$this->db->from('document_masters t1');
			$this->db->join('user_accounts t2', 't1.created_by = t2.uacc_id', "inner join");
			if(!$is_admin){
				$this->db->join('document_shares t3', 't1.id = t3.doc_id', "inner join");
				$this->db->where('t3.to_uacc_id', $uacc_id);
				$this->db->where('t3.is_delete', FALSE);
			}
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.pro_id', $pro_id);
			if(isset($pro_slug) && !empty($pro_slug)){
				$this->db->where('t1.path', trim($pro_slug));
			}
			if(isset($page_type) && ($page_type == "doc_page")){
				$this->db->where('t1.pro_id is NOT NULL', NULL, FALSE);
			}else if(isset($page_type) && ($page_type == "other_page")){
				$this->db->where('t1.other_doc', TRUE);
			}
			$this->db->order_by('t1.type', 'ASC');
			$this->db->order_by('t1.name', 'ASC');

		$i = 0;
		// loop column
		foreach ($this->column_search_docs as $item) {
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
				if (count($this->column_search_docs) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order_docs[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order_docs)) {
			$order = $this->order_docs;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}
		
}
