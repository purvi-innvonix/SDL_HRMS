<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Create_m extends CI_Model {

	var $table = 'project_master';
	var $column_order = array('project_id', 'project_name', 'project_created_by', 'project_created_date'); //set column field database for datatable orderable
	var $column_search = array('project_id', 'project_name', 'project_created_by', 'project_created_date'); //set column field database for datatable searchable
	var $order = array('project_created_date' => 'desc'); // default order

	var $column_order_docs = array('','t1.name', 't1.created_by', 't1.created_date', 't1.updated_date', 't1.type');
	var $column_search_docs = array('t1.name');
	var $order_docs = array('t1.name'=> 'desc');

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_26_3";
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
		$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "left join");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->group_start();
		$this->db->where('t1.status', TRUE);
		$this->db->or_where('t1.status', NULL);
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
		$query = $this->db->get();//print_r($this->db->last_query());exit;
		return $query->result();
		/*$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$this->_get_datatables_query();
			if ($_POST['length'] != -1) {
				$this->db->limit($_POST['length'], $_POST['start']);
			}
			$query = $this->db->get();
			//print_r($this->db->last_query());exit;
			return $query->result();
		}else{
			$query = $this->_get_datatables_query();
			//return $query;
			//print_r($this->db->last_query());exit;
			return $query->result();
		}*/
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
		/*$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$this->_get_datatables_query();
			$query = $this->db->get();
			return $query->num_rows();
		}else{
			$query = $this->_get_datatables_query();
			return $query->num_rows();
		}*/
	}

	public function count_all() {
		return $this->db->count_all_results();
	}

	private function _get_datatables_query() {
		$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$is_fav_page = $_POST['is_fav_page'];

		$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t5`.`status` as `fav_status`, `t5`.`uacc_id` as `fav_uacc_id`');
		$this->db->from($this->table. ' t1');
		$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "left join");
		$this->db->where('t1.is_delete', FALSE);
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
		//$this->db->order_by("t1.project_created_date", "desc");
		/*if($is_admin){
			$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t5`.`status` as `fav_status`, `t5`.`uacc_id` as `fav_uacc_id`');
			$this->db->from($this->table. ' t1');
			$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "left join");
			$this->db->where('t1.is_delete', FALSE);
			if (isset($_POST['pro_status']) && !empty($_POST['pro_status']) && $_POST['pro_status'] != '') {
				$this->db->where('t1.status', FALSE);
			}else{
				$this->db->group_start();
				$this->db->where('t1.status', TRUE);
				$this->db->or_where('t1.status', NULL);
				$this->db->group_end();
			}
			if($is_fav_page){
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'RIGHT');
				$this->db->where('t5.status', TRUE);
			}else{
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'LEFT');
			}
		}else{
			$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t5`.`status` as `fav_status`, `t5`.`uacc_id` as `fav_uacc_id`');
			$this->db->from($this->table. ' t1');
			$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "left join");
			$this->db->join('project_members t3', 't3.pro_id = t1.project_id AND t3.uacc_id ='.$uacc_id, 'inner join');
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->where('t1.is_delete', FALSE);
			if (isset($_POST['pro_status']) && !empty($_POST['pro_status']) && $_POST['pro_status'] != '') {
				$this->db->where('t1.status', FALSE);
			}else{
				$this->db->group_start();
				$this->db->where('t1.status', TRUE);
				$this->db->or_where('t1.status', NULL);
				$this->db->group_end();
			}
			if($is_fav_page){
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'RIGHT');
				$this->db->where('t5.status', TRUE);
			}else{
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'LEFT');
			}
			$query1 = $this->db->get_compiled_select();

			$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t5`.`status` as `fav_status`, `t5`.`uacc_id` as `fav_uacc_id`');
			$this->db->from($this->table. ' t1');
			$this->db->join('user_accounts t2', 't1.project_created_by = t2.uacc_id', "left join");
			$this->db->join('document_masters t4', 't4.pro_id = t1.project_id', 'inner join');
			$this->db->join('document_shares t6', 't6.doc_id = t4.id AND t6.to_uacc_id ='.$uacc_id, 'inner join');
			$this->db->where('t4.is_delete', FALSE);
			$this->db->where('t6.is_delete', FALSE);
			//$this->db->order_by("t1.project_update_date", "desc");
			if (isset($_POST['pro_status']) && !empty($_POST['pro_status']) && $_POST['pro_status'] != '') {
				$this->db->where('t1.status', FALSE);
			}else{
				$this->db->group_start();
				$this->db->where('t1.status', TRUE);
				$this->db->or_where('t1.status', NULL);
				$this->db->group_end();
			}
			if($is_fav_page){
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'RIGHT');
				$this->db->where('t5.status', TRUE);
			}else{
				$this->db->join('document_favourites t5', 't5.pro_id = t1.project_id AND `t5`.`is_delete` = 0 AND `t5`.`uacc_id` = '.$uacc_id, 'LEFT');
			}
			if ($_POST['length'] != -1) {
				$this->db->limit($_POST['length'], $_POST['start']);
			}
			$query2 = $this->db->get_compiled_select();
			$query = $this->db->query($query1 . ' UNION ALL ' . $query2);
			//$query_result = $query->result();
			return $query;
		}*/
		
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

	//on ajax request check folder already exists or not in selected project
	/*public function folderNameExists(){
		$return_value = FALSE;
        $folder_name = trim($_POST['folder_name']);
		$pro_id = trim($_POST['pro_id']);
		$loc_path = trim($_POST['loc_path']);
		if (isset($folder_name) && !empty($folder_name)) {
			$this->db->select('id');
			$this->db->from('document_masters');
			$this->db->where("name", $folder_name);
			$this->db->where("path", $loc_path);
			$this->db->where("type", FALSE);
			$this->db->where("is_delete", FALSE);
			$this->db->where("pro_id", $pro_id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}*/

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
					$this->db->select('t1.id, t1.is_all_user, t1.uacc_id');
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
							$parent_owner_id = $get_id->uacc_id;

							$this->db->select('t2.*');
							$this->db->from('document_shares t2');
							$this->db->where('t2.doc_id', $get_doc_id);
							$this->db->where('t2.ref_doc_id', $get_doc_id);
							$this->db->where('t2.is_delete', FALSE);
							$sql_query = $this->db->get();
							$get_share_data = array();
							if ($sql_query->num_rows() > 0) {
								$get_share_data = $sql_query->result_array();
							}

							// Check if parent owner is different from current creator
							if ($parent_owner_id != $current_user) {
								// Check if already in share data (to avoid duplicates)
								$is_already_shared = false;
								if (!empty($get_share_data)) {
									foreach ($get_share_data as $share) {
										if ($share['to_uacc_id'] == $parent_owner_id) {
											$is_already_shared = true;
											break;
										}
									}
								}
								if (!$is_already_shared) {
									// Add parent owner to share data with Full access (3)
									$get_share_data[] = array(
										'from_uacc_id' => $parent_owner_id,
										'to_uacc_id' => $parent_owner_id,
										'doc_permission' => 3, // Full Edit/View access
									);
								}
							}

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
				//Insert all starting from root permission entry
				if(!empty($share_user_record)){
					$this->db->insert_batch('document_shares', $share_user_record);	
				}
				if(!empty($docDataMaster)){
					$this->db->update_batch('document_masters', $docDataMaster, 'id');
				}
			}
			//Only one parent check
			/*$get_slug = substr(strrchr(rtrim($loc_path, '/'), '/'), 1);
			$new_loc_path = rtrim($loc_path, '/');
			$new_loc_path = preg_replace('#[^/]*$#', '', $new_loc_path);
			$current_user = $this->current_user["uacc_id"];
			$this->db->select('t1.id');
			$this->db->from('document_masters t1');
			if(!empty($pro_id)){
				$this->db->where('t1.pro_id', $pro_id);
			}
			$this->db->where('t1.path', $new_loc_path);
			$this->db->where('t1.slug', $get_slug);
			$this->db->where('t1.is_delete', FALSE);
			$sql_pre_result = $this->db->get();
			if ($sql_pre_result->num_rows() > 0) {
				$get_id = $sql_pre_result->row();
				if($get_id){
					$get_doc_id = $get_id->id;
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
										$share_user_record[] = array(
											'doc_id' => $va,
											'from_uacc_id' => $share_data['from_uacc_id'],
											'to_uacc_id' => $share_data['to_uacc_id'],
											'ref_doc_id' => $va,
											//'doc_permission' => $share_data['doc_permission'],
											'doc_permission' => NULL,
											"created_by" => $current_user,
											'updated_by' => $current_user,
											'created_date' => date("Y-m-d H:i:s"),
											'updated_date' => date("Y-m-d H:i:s"),
											"is_delete" => FALSE,
										);
									}
								}else{
									$share_user_record[] = array(
										'doc_id' => $doc_id,
										'ref_doc_id' => $doc_id,
										'from_uacc_id' => $share_data['from_uacc_id'],
										'to_uacc_id' => $share_data['to_uacc_id'],
										//'doc_permission' => $share_data['doc_permission'],
										'doc_permission' => NULL,
										"created_by" => $current_user,
										'updated_by' => $current_user,
										'created_date' => date("Y-m-d H:i:s"),
										'updated_date' => date("Y-m-d H:i:s"),
										"is_delete" => FALSE,
									);
								}	
							}
							if(!empty($share_user_record)){
								$this->db->insert_batch('document_shares', $share_user_record);	
							}
						}
					}
				}
			}*/
		}
		return $return_data;
	}

	//Create New folder
	public function folder_post() {
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$return_value = FALSE;
			$pro_id = trim($this->input->post("pro_id"));
			$other_doc = trim($this->input->post("other_doc"));
			$current_user = $this->current_user["uacc_id"];
			$loc_path = trim($this->input->post("loc_path"));
			$loc_path = preg_replace('/\s+/', '-', $loc_path);
			$loc_path = strtolower($loc_path);
			$folder_name = $this->input->post("folder_name");
			$str=rand();
            $slug = md5($str);

			//$full_file_path = $folder_name.$s3_file;
			$folder_data = array(
				'name' => ucwords(trim($this->input->post("folder_name"))),
				'pro_id' => ((isset($pro_id) && !empty($pro_id)) ? $pro_id : NULL),
				'slug' => $slug,
				'path' => $loc_path,
				'type' => intval(0),
				'other_doc' => ((isset($other_doc) && !empty($other_doc)) ? TRUE : FALSE),
				'uacc_id' => $uacc_id,
				"created_by" => $current_user,
				"updated_by" => $current_user,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => FALSE,
			);
			$this->db->insert("document_masters", $folder_data);
			$doc_id = $this->db->insert_id();

			//get permission of parent folder
			if($doc_id){	
				$this->get_parent_folder_permission($doc_id, $loc_path, $pro_id);
				// Log the "created" event so the parent folder's history shows this new folder.
				$this->log_added_document_activity($doc_id, $folder_data['name'], 'folder', $loc_path, $current_user);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//Put folder name
	public function folder_put(){
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$return_value = FALSE;
			$edit_doc_id = trim($this->input->post("edit_doc_id"));
			$current_user = $uacc_id;
			$document = get_pro_doc_details($edit_doc_id);

			$folder_data = array(
				'name' => ucwords(trim($this->input->post("folder_name"))),
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('id', $edit_doc_id);
			$result_delete = $this->db->update('document_masters', $folder_data);
			if ($document) {
				$this->log_renamed_document_activity($document, $document->name, $folder_data['name'], $current_user);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	/**
	 * Rename NDocs file: keep original extension; rename S3 object + DB name.
	 * @return true|string TRUE on success, error message string on failure
	 */
	public function file_put(){
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$edit_doc_id = trim($this->input->post("edit_doc_id"));
			$posted_name = trim($this->input->post("folder_name"));

			if (empty($edit_doc_id) || empty($posted_name)) {
				return "Invalid file details";
			}

			$this->db->select('id, name, path, type, other_doc');
			$this->db->from('document_masters');
			$this->db->where('id', $edit_doc_id);
			$this->db->where('is_delete', FALSE);
			$this->db->where('type', TRUE);
			$this->db->where('other_doc', TRUE);
			$doc = $this->db->get()->row();

			if (!$doc) {
				return "File not found";
			}

			$old_name = $doc->name;
			$path_info = pathinfo($old_name);
			$old_ext = isset($path_info['extension']) ? strtolower($path_info['extension']) : '';

			// Basename only — strip any extension user typed; force original extension
			$base = pathinfo($posted_name, PATHINFO_FILENAME);
			$base = trim($base);
			$base = preg_replace('/\s+/', '_', $base);
			$base = str_replace(' ', '_', $base);
			if ($base === '' || $base === '.' || $base === '..') {
				return "Please enter a valid file name";
			}

			// Block changing file type (e.g. pdf → jpg)
			$posted_ext = pathinfo($posted_name, PATHINFO_EXTENSION);
			if ($posted_ext !== '' && $old_ext !== '' && strtolower($posted_ext) !== $old_ext) {
				return "File type cannot be changed. Extension must remain ." . $old_ext;
			}

			$new_name = $old_ext !== '' ? ($base . '.' . $old_ext) : $base;
			$new_name = trim(strtolower(str_replace(' ', '_', $new_name)));

			if ($new_name === $old_name) {
				return TRUE;
			}

			$loc_path = $doc->path;
			$this->db->select('id');
			$this->db->from('document_masters');
			$this->db->where('name', $new_name);
			$this->db->where('path', $loc_path);
			$this->db->where('other_doc', TRUE);
			$this->db->where('type', TRUE);
			$this->db->where('is_delete', FALSE);
			$this->db->where('id !=', $edit_doc_id);
			if ($this->db->get()->num_rows() > 0) {
				return "File name " . $new_name . " already existed";
			}

			$old_s3_key = $loc_path . $old_name;
			$new_s3_key = $loc_path . $new_name;

			$CI = & get_instance();
			if (!isset($CI->s3_upload)) {
				$CI->load->library('S3_upload');
			}

			$copied = $CI->s3_upload->copy_s3_file($old_s3_key, $new_s3_key);
			if (!$copied) {
				return "Error while renaming file on storage";
			}

			$CI->s3_upload->delete_s3_file($old_s3_key);

			$this->db->trans_begin();
			$this->db->where('id', $edit_doc_id);
			$this->db->update('document_masters', array(
				'name' => $new_name,
				'updated_by' => $uacc_id,
				'updated_date' => date('Y-m-d H:i:s'),
			));
			$this->log_renamed_document_activity($doc, $old_name, $new_name, $uacc_id);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return "Error while updating file name";
			}
			$this->db->trans_commit();
			return TRUE;
		} catch (Exception $e) {
			$this->db->trans_rollback();
			return "Error while updating file name";
		}
	}

	//Upload file
	public function file_upload_post() {
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];
			$pro_id = trim($this->input->post("pro_id"));
			$other_doc = trim($this->input->post("other_doc"));
			$loc_path = trim($this->input->post("loc_path"));

			if(!empty($_POST['doc_file']) && count($_POST['doc_file']) > 0){
				$contain_files = $_POST['doc_file'];
				foreach ($contain_files as $key => $value) {
					$store_files = array(
						"pro_id" => ((isset($pro_id) && !empty($pro_id)) ? $pro_id : NULL),
						"name" => $value,
						"path" => $loc_path,
						"type" => intval(1),
						'other_doc' => ((isset($other_doc) && !empty($other_doc)) ? TRUE : FALSE),
						"uacc_id" => $uacc_id,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
						"is_delete" => FALSE, 
					);
					$this->db->insert("document_masters", $store_files);
					$inserted_id = $this->db->insert_id();
					$doc_id[] = $inserted_id;
					// Log the "created" event so the parent folder's history shows this new file.
					$this->log_added_document_activity($inserted_id, $value, 'file', $loc_path, $current_user);
				}
		
				//get permission of parent folder
				if(!empty($doc_id)){	
					$this->get_parent_folder_permission($doc_id, $loc_path, $pro_id);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//Drag and drop file insert
	public function drag_file_insert(){
		$return_value = FALSE;
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$pro_id = trim($this->input->post("pro_id"));
			$other_doc = trim($this->input->post("other_doc"));
			$loc_path = trim($this->input->post("loc_path"));

			if(isset($_POST['doc_file']) && !empty($_POST['doc_file'])){
				$store_files = array(
					"pro_id" => ((isset($pro_id) && !empty($pro_id)) ? $pro_id : NULL),
					"name" => trim($_POST['doc_file']),
					"path" => $loc_path,
					"type" => intval(1),
					'other_doc' => ((isset($other_doc) && !empty($other_doc)) ? TRUE : FALSE),
					"uacc_id" => $uacc_id,
					"created_by" => $uacc_id,
					"updated_by" => $uacc_id,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => FALSE, 
				);
				$this->db->insert("document_masters", $store_files);
				$doc_id = $this->db->insert_id();
				//get permission of parent folder
				if(!empty($doc_id)){	
					$this->get_parent_folder_permission($doc_id, $loc_path, $pro_id);
					// Log the "created" event so the parent folder's history shows this new file.
					$this->log_added_document_activity($doc_id, trim($_POST['doc_file']), 'file', $loc_path, $uacc_id);
				}
			}
		
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//get_folder_docs_list
	public function get_folder_docs_list($create_path_slug=NULL, $pro_id=NULL, $slug=NULL, $s3_other_doc=NULL){
		$return_data = array();
		if (isset($create_path_slug) && !empty($create_path_slug)) {
			$this->db->select('path, name, slug, id');
			$this->db->from('document_masters');
			$this->db->where("is_delete", FALSE);
			if(isset($pro_id) && !empty($pro_id)){
				$this->db->where("pro_id", $pro_id);
			}
			if(isset($s3_other_doc) && !empty($s3_other_doc)){
				$this->db->where("other_doc", TRUE);
			}
			$this->db->group_start();
			$this->db->where('slug', $slug);
			$this->db->or_like('path', $create_path_slug, 'after');
			$this->db->group_end();
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	//Deleted document Log activity
	private function log_deleted_document_activity($document, $performed_by) {
		if (!$document || !$this->db->table_exists('document_activity_logs')) {
			return;
		}

		// A child file's path equals its parent folder's full path.
		$parent_path = $this->db->escape($document->path);
		$this->db->select('id');
		$this->db->from('document_masters');
		$this->db->where('type', FALSE);
		$this->db->where('is_delete', FALSE);
		$this->db->where("CONCAT(path, slug, '/') = " . $parent_path, NULL, FALSE);
		$parent = $this->db->get()->row();
		if (!$parent) {
			return;
		}

		$this->db->insert('document_activity_logs', array(
			'document_id' => $document->id,
			'parent_document_id' => $parent->id,
			'action' => 'deleted',
			'item_name' => $document->name,
			'item_type' => (int) $document->type === 0 ? 'folder' : 'file',
			'performed_by' => $performed_by,
			'created_date' => date('Y-m-d H:i:s'),
		));
	}

	//Get parent document id by path
	private function get_parent_document_id_by_path($path) {
		$this->db->select('id');
		$this->db->from('document_masters');
		$this->db->where('type', FALSE);
		$this->db->where('is_delete', FALSE);
		$this->db->where("CONCAT(path, slug, '/') = " . $this->db->escape($path), NULL, FALSE);
		$parent = $this->db->get()->row();
		return $parent ? (int) $parent->id : NULL;
	}

	//Moved document Log activity
	private function log_moved_document_activity($document, $source_path, $destination_path, $performed_by) {
		if (!$document || !$this->db->table_exists('document_activity_logs')) {
			return;
		}

		// The moved item's own history uses document_id, so one log row is enough.
		// Prefer the destination parent; use the source parent when moving out of a root location.
		$parent_id = $this->get_parent_document_id_by_path($destination_path);
		if (!$parent_id) {
			$parent_id = $this->get_parent_document_id_by_path($source_path);
		}
		if (!$parent_id) {
			return;
		}

		$this->db->insert('document_activity_logs', array(
			'document_id' => $document->id,
			'parent_document_id' => $parent_id,
			'action' => 'moved',
			'item_name' => $document->name,
			'item_type' => (int) $document->type === 0 ? 'folder' : 'file',
			'source_path' => $source_path,
			'destination_path' => $destination_path,
			'performed_by' => $performed_by,
			'created_date' => date('Y-m-d H:i:s'),
		));
	}

	// Log that a new file or folder was created inside a parent folder.
	private function log_added_document_activity($document_id, $document_name, $item_type, $loc_path, $performed_by) {
		if (!$this->db->table_exists('document_activity_logs')) {
			return;
		}
		// Resolve the parent folder from the path the item was placed in.
		$parent_id = $this->get_parent_document_id_by_path($loc_path);
		if (!$parent_id) {
			return;
		}
		$this->db->insert('document_activity_logs', array(
			'document_id'        => $document_id,
			'parent_document_id' => $parent_id,
			'action'             => 'created',
			'item_name'          => $document_name,
			'item_type'          => $item_type,
			'performed_by'       => $performed_by,
			'created_date'       => date('Y-m-d H:i:s'),
		));
	}

	//Rename document activity
	private function log_renamed_document_activity($document, $old_name, $new_name, $performed_by) {
		if (!$document || !$this->db->table_exists('document_activity_logs') || $old_name === $new_name) {
			return;
		}
		$parent_id = $this->get_parent_document_id_by_path($document->path);
		$activity = array(
			'document_id' => $document->id,
			// Root NDocs folders have no document_masters parent, but still need their own history.
			'parent_document_id' => $parent_id ? $parent_id : 0,
			'action' => 'renamed',
			'item_name' => $new_name,
			'item_type' => (int) $document->type === 0 ? 'folder' : 'file',
			'performed_by' => $performed_by,
			'created_date' => date('Y-m-d H:i:s'),
		);
		// Keep rename operations working until older installations receive the release schema.
		if ($this->db->field_exists('old_item_name', 'document_activity_logs')) {
			$activity['old_item_name'] = $old_name;
		}
		$this->db->insert('document_activity_logs', $activity);
	}

	//Delete documents
	function delete($id = NULL) {
		if (isset($id) && !empty($id)) {
			$current_user = $this->current_user["uacc_id"];
			$get_pro_doc_details = get_pro_doc_details($id);
			$pro_id = $get_pro_doc_details->pro_id;
			$file_type = $get_pro_doc_details->type;
			$other_doc_type = $get_pro_doc_details->other_doc;
			$slug = $get_pro_doc_details->slug;
			$path = $get_pro_doc_details->path;
			$full_path = $path.$slug."/";

			$this->db->trans_begin();
			if($file_type == intval(1)){
				$docs_data = array(
					"updated_by" => $current_user,
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => TRUE,
				);
				$this->db->where('id', $id);
				$result_delete = $this->db->update('document_masters', $docs_data);
			}else{
				if($full_path){
					$docs_data = array(
						"updated_by" => $current_user,
						"updated_date" => date("Y-m-d H:i:s"),
						"is_delete" => TRUE,
					);
					if(isset($pro_id) && !empty($pro_id)){
						$this->db->where('pro_id', $pro_id);
					}
					if(isset($other_doc_type) && !empty($other_doc_type)){
						$this->db->where('other_doc', TRUE);
					}
					$this->db->where('is_delete', FALSE);
					$this->db->group_start();
					$this->db->where('slug', $slug);
					$this->db->or_like('path', $full_path, 'after');
					$this->db->group_end();
					$result_delete = $this->db->update('document_masters', $docs_data);
				}else{
					$this->auth->set_error_message("Error into deleting data");
					return FALSE;
				}
			}

			// Record the deleted item against its direct parent folder before committing.
			$this->log_deleted_document_activity($get_pro_doc_details, $current_user);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	function get_datatables_docs() {
		$this->_get_datatables_query_docs();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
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
		$pro_id = NULL;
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
				$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`, `t3`.`id` as `share_id`, `t3`.`doc_permission` ');
			}
			$this->db->from('document_masters t1');
			$this->db->join('user_accounts t2', 't1.created_by = t2.uacc_id', "left join");
			if(!$is_admin){
				// $this->db->join('document_shares t3', 't1.id = t3.doc_id', "inner join");
				// $this->db->where('t3.to_uacc_id', $uacc_id);
				// $this->db->where('t3.is_delete', FALSE);
				$this->db->join('document_shares t3', 't1.id = t3.doc_id AND t3.to_uacc_id = ' . (int)$uacc_id . ' AND t3.is_delete = 0', "left");
			$this->db->group_start();
			$this->db->where('t3.id IS NOT NULL', NULL, FALSE);
			$this->db->or_where('t1.uacc_id', $uacc_id);
			$this->db->group_end();
			}
			$this->db->where('t1.is_delete', FALSE);
			//$this->db->where('t1.pro_id', $pro_id);
			$employee_uacc_id = isset($_POST['employee_uacc_id']) ? (int) $_POST['employee_uacc_id'] : 0;
			if ($employee_uacc_id > 0) {
				$this->db->join('document_shares t_emp', 't1.id = t_emp.doc_id AND t_emp.to_uacc_id = ' . $employee_uacc_id . ' AND t_emp.is_delete = 0', 'left');
				$this->db->group_start();
				$this->db->where('t1.uacc_id', $employee_uacc_id);
				$this->db->or_where('t1.created_by', $employee_uacc_id);
				$this->db->or_where('t_emp.id IS NOT NULL', NULL, FALSE);
				$this->db->group_end();
			}
			if(isset($pro_slug) && !empty($pro_slug)){
				$this->db->where('t1.path', trim($pro_slug));
			}
			if(isset($page_type) && ($page_type == "doc_page")){
				$this->db->where('t1.pro_id is NOT NULL', NULL, FALSE);
			}else if(isset($page_type) && ($page_type == "other_page")){
				$this->db->where('t1.other_doc', TRUE);
			}
			$this->db->group_by('t1.id');
			
			// Handle sorting from DataTables
			if(isset($_POST['order']) && !empty($_POST['order'])){
				$order_column = intval($_POST['order'][0]['column']);
				$order_dir = ($_POST['order'][0]['dir'] === 'desc') ? 'DESC' : 'ASC';
				
				// Map column index to field name
				$sortable_columns = array('t1.id', 't1.name', 't2.first_name', 't1.created_date', 't1.id', 't1.updated_date');
				
				if(isset($sortable_columns[$order_column])){
					$this->db->order_by($sortable_columns[$order_column], $order_dir);
				}else{
					$this->db->order_by('t1.type', 'ASC');
					$this->db->order_by('t1.name', 'ASC');
				}
			}else{
				$this->db->order_by('t1.type', 'ASC');
				$this->db->order_by('t1.name', 'ASC');
			}
			
		/*}elseif(isset($page_type) && ($page_type == "other_page")){
			$this->db->select('t1.*, CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` ) as `created_by_username`');
			$this->db->from('document_masters t1');
			$this->db->join('user_accounts t2', 't1.created_by = t2.uacc_id', "left join");
			if(!$is_admin){
				$this->db->join('document_shares t3', 't1.id = t3.doc_id', "inner join");
				$this->db->where('t3.to_uacc_id', $uacc_id);
				$this->db->where('t3.is_delete', FALSE);
			}
			$this->db->where('t1.other_doc', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			if(isset($pro_slug) && !empty($pro_slug)){
				$this->db->where('t1.path', trim($pro_slug));
			}
			$this->db->order_by('t1.type', 'ASC');
			$this->db->order_by('t1.name', 'ASC');
		}*/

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

	function favorites_update(){
		$return_value = "";
		try {
			$this->db->trans_begin();
			$current_user = $this->current_user["uacc_id"];
			$fav_doc_id = trim($this->input->post("fav_doc_id"));

			if(!empty($fav_doc_id)){
				$this->db->select('*');
				$this->db->where('pro_id', $fav_doc_id);
				$this->db->where('uacc_id', $current_user);
				$this->db->where('is_delete', FALSE);
				$this->db->from('document_favourites');
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$fav_data = $sql_query->row();
						if(!empty($fav_data)){
							$status = $fav_data->status;
							$update_fav_status = ($status == 1) ? 0 : 1;
							$update_fav_record = array(
								"status" => $update_fav_status,
								"updated_by" => $current_user,
								"updated_date" => date("Y-m-d H:i:s"),
							);
							$this->db->where('uacc_id', $current_user);
							$this->db->where('pro_id', $fav_doc_id);
							$this->db->where('is_delete', FALSE);
							$this->db->update('document_favourites', $update_fav_record);
						}
				}else{
					$fav_record = array(
						"pro_id" => $fav_doc_id,
						"uacc_id" => $current_user,
						"status" => TRUE,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
					$this->db->insert("document_favourites", $fav_record);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;

		} catch (Exception $e) {
			$this->db->trans_rollback();
		}	
	}

	//get parent folders of current selected moved items
	public function get_parent_doc() {
		$pro_id = NULL;
		$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$page_type = $_POST['page_type'];
		$pro_slug = $_POST['doc_slug'];
		$typeFolder = intval(1);
		$pro_id = $_POST['pro_id'];
		$return_data = array();
	
		if($is_admin){
			$this->db->select('t1.*');
		}else{
			$this->db->select('t1.*, `t3`.`id` as `share_id`, `doc_permission` ');
		}
		$this->db->from('document_masters t1');
		$this->db->join('user_accounts t2', 't1.created_by = t2.uacc_id', "left join");
		if(!$is_admin){
			$this->db->join('document_shares t3', 't1.id = t3.doc_id', "inner join");
			$this->db->where('t3.to_uacc_id', $uacc_id);
			$this->db->where('t3.is_delete', FALSE);
		}
		$this->db->where('t1.is_delete', FALSE);
		//$this->db->where('t1.pro_id', $pro_id);
		if(isset($pro_slug) && !empty($pro_slug)){
			$this->db->where('t1.path', trim($pro_slug));
		}
		if(isset($page_type) && ($page_type == "doc_page")){
			$this->db->where('t1.pro_id is NOT NULL', NULL, FALSE);
		}else if(isset($page_type) && ($page_type == "other_page")){
			$this->db->where('t1.other_doc', TRUE);
		}

		if(isset($typeFolder) && !empty($typeFolder)){
			$this->db->where_not_in('t1.type', $typeFolder);
		}

		$this->db->order_by('t1.type', 'ASC');
		$this->db->order_by('t1.name', 'ASC');

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}

		if (!empty($return_data)) {
			$child_paths = array();
			foreach ($return_data as $index => $row) {
				$parent_path = $row['path'];
				if (substr($parent_path, -1) !== '/') {
					$parent_path .= '/';
				}
				$child_path = $parent_path . $row['slug'] . '/';
				$return_data[$index]['child_path'] = $child_path;
				$child_paths[] = $child_path;
			}

			$paths_with_children = array();
			if (!empty($child_paths)) {
				$this->db->select('t1.path');
				$this->db->from('document_masters t1');
				if (!$is_admin) {
					$this->db->join('document_shares t3', 't1.id = t3.doc_id', 'inner');
					$this->db->where('t3.to_uacc_id', $uacc_id);
					$this->db->where('t3.is_delete', FALSE);
				}
				$this->db->where('t1.is_delete', FALSE);
				$this->db->where('t1.type', 0);
				$this->db->where_in('t1.path', $child_paths);
				if (isset($page_type) && ($page_type == "doc_page")) {
					$this->db->where('t1.pro_id is NOT NULL', NULL, FALSE);
				} else if (isset($page_type) && ($page_type == "other_page")) {
					$this->db->where('t1.other_doc', TRUE);
				}
				$this->db->group_by('t1.path');
				$child_query = $this->db->get();
				if ($child_query->num_rows() > 0) {
					foreach ($child_query->result_array() as $child_row) {
						$paths_with_children[$child_row['path']] = TRUE;
					}
				}
			}

			foreach ($return_data as $index => $row) {
				$return_data[$index]['has_children'] = isset($paths_with_children[$row['child_path']]) ? 1 : 0;
				unset($return_data[$index]['child_path']);
			}
		}

		return $return_data;
	}

	// Update one moved document path. Children are updated separately so sibling folders stay siblings.
	public function update_moved_item_path($doc_id, $newPath, $updatedProId){
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$document = get_pro_doc_details(trim($doc_id));
			$old_path = $document ? $document->path : NULL;
			$this->db->trans_begin();
			$updateData = array(
				'path' => trim($newPath),
				"updated_by" => $uacc_id,
				"pro_id" => $updatedProId,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', trim($doc_id));
			$this->db->update('document_masters', $updateData);
			if ($old_path !== NULL && $old_path !== trim($newPath)) {
				$this->log_moved_document_activity($document, $old_path, trim($newPath), $uacc_id);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			}
			$this->db->trans_commit();
			return TRUE;
		} catch (Exception $e) {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	//Update move doc path and replace new path to old path
	public function update_move_doc($doc_id, $newPath, $oldFullPath, $updatedProId){
		try {
			$uacc_id = $this->current_user["uacc_id"];
			$document = get_pro_doc_details(trim($doc_id));
			$this->db->trans_begin();
			$return_value = FALSE;
			$edit_doc_id = trim($doc_id);
			$newPath = trim($newPath);
			$oldFullPath = trim($oldFullPath);

			$updateData = array(
				'path' => $newPath,
				"updated_by" => $uacc_id,
				"pro_id" => $updatedProId,
				"updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('id', $edit_doc_id);
			$result_delete = $this->db->update('document_masters', $updateData);
			if ($document && $document->path !== $newPath) {
				$this->log_moved_document_activity($document, $document->path, $newPath, $uacc_id);
			}
			
			// Update all children whose path starts with the exact full source path.
			// $oldFullPath must be the complete path of the folder being moved
			// (e.g. "documents/ndocs/test2/"), NOT the parent path ("documents/ndocs/").
			// This prevents accidentally moving sibling or parent folders.
			// IMPORTANT: only a FOLDER (type 0) has descendants to re-path. A file (type 1)
			// must never run this bulk prefix rewrite, otherwise moving one file rewrites the
			// path of every sibling/subtree under its old folder and empties the source tree.
			$is_folder = ($document && (int) $document->type === 0);
			if($is_folder && $oldFullPath && $newPath && $oldFullPath !== $newPath){
				$escapedOld = $this->db->escape_like_str($oldFullPath);
				$this->db->set('path', "CONCAT('{$newPath}', SUBSTRING(path, LENGTH('{$oldFullPath}') + 1))", FALSE);
				$this->db->set('updated_by', $uacc_id);
				$this->db->set('updated_date', date("Y-m-d H:i:s"));
				$this->db->where('id !=', $edit_doc_id);
				$this->db->where("path LIKE '{$escapedOld}%'", NULL, FALSE);
				$this->db->update('document_masters');
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}
	
		
}
