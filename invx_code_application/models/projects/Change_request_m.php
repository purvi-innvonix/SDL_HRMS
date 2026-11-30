<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Change_request_m extends CI_Model {

	var $table = 'project_crs';
	var $column_order = array('name', 'approved_date', 'expected_end_date', 'created_date', 'budget'); //set column field database for datatable orderable
	var $column_search = array('name', 'approved_date', 'expected_end_date', 'created_date', 'budget'); //set column field database for datatable searchable
	var $order = array('updated_date' => 'desc');

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_17";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();

		$this->load->database();
    }

    private function _get_datatables_query() {
        if(isset($_POST['pro_id']) && !empty($_POST['pro_id']) ){
            $pro_id = $_POST['pro_id'];
            $sql_select = array('t1.*');
            $this->db->select($sql_select);
            $this->db->from($this->table. ' t1');
            $this->db->where('t1.pro_id', $pro_id);
			$this->db->where('t1.is_delete', false);
			//$this->db->order_by("t1.updated_date", "DESC");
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
    
    //Insert create request data
	public function post_cr() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
            $current_user = $this->current_user["uacc_id"];
            $approved_date = DateTime::createFromFormat('d-m-Y', $this->input->post("approved_date"))->format("Y-m-d");
            $expected_end_date = DateTime::createFromFormat('d-m-Y', $this->input->post("expected_end_date"))->format("Y-m-d");
			$crBudget = trim($this->input->post("budget"));
			$pro_id = trim($this->input->post("pro_id"));
			$loc_path = trim($this->input->post("loc_path"));
			$crLocPath = trim($this->input->post("cr_loc_path"));
			$crName = trim($this->input->post("name"));
			$crSlug = generateSlug($crName);

            //insert create request
			$project_crs_data = array(
                'pro_id' => $pro_id,
				'name' => $crName,
				'approved_date' => $approved_date,
				'expected_end_date' => $expected_end_date,
				'budget' => $crBudget,
				"created_by" => $current_user,
				"updated_by" => $current_user,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			); 
			$this->db->insert("project_crs", $project_crs_data);
			$insert_id = $this->db->insert_id();

			//Update project budget cost
			updateProjectBudget($pro_id, $crBudget);

			$storeCrFolderFiles = array(
				"pro_id" => $pro_id,
				"cr_id" => $insert_id,
				"name" => $crName,
				"slug" => $crSlug,
				"path" => $crLocPath,
				"type" => intval(0),
				'other_doc' => FALSE,
				"uacc_id" => $current_user,
				"created_by" => $current_user,
				"updated_by" => $current_user,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => FALSE, 
			);
			$this->db->insert("document_masters", $storeCrFolderFiles);
			$docIds[] = $this->db->insert_id();

			//Insert files name
			if(!empty($_POST['cr_file']) && count($_POST['cr_file']) > 0 && $insert_id){
				$contain_files = $_POST['cr_file'];
				foreach ($contain_files as $key => $value) {
					/*$store_files[] = array(
						"cr_id" => $insert_id,
						"pro_id" => $pro_id,
						"doc_name" => $value,
						"loc_path" => $loc_path,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"), 
					);*/
					
					$storeDocsFiles = array(
						"pro_id" => $pro_id,
						"cr_id" => $insert_id,
						"name" => $value,
						"path" => $crLocPath,
						"type" => intval(1),
						'other_doc' => FALSE,
						"uacc_id" => $current_user,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
						"is_delete" => FALSE, 
					);
					$this->db->insert("document_masters", $storeDocsFiles);
					$docIds[] = $this->db->insert_id();
				}
				//$this->db->insert_batch('project_cr_documents', $store_files);
			}

			//get permission of parent folder in document management
			if(!empty($docIds)){	
				get_parent_folder_permission($docIds, $loc_path, $pro_id);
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
	
	//Update change request data
	public function put_cr(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
            $current_user = $this->current_user["uacc_id"];
            $approved_date = DateTime::createFromFormat('d-m-Y', $this->input->post("approved_date"))->format("Y-m-d");
			$expected_end_date = DateTime::createFromFormat('d-m-Y', $this->input->post("expected_end_date"))->format("Y-m-d");
			$cr_id = trim($this->input->post("cr_id"));
			$crName = trim($this->input->post("name"));
			$crBudget = trim($this->input->post("budget"));
			$pro_id = trim($this->input->post("pro_id"));
			$loc_path = trim($this->input->post("loc_path"));

			$getCrData = getChangeRequestData($cr_id);
			$oldCrBudget = $getCrData->budget;

			//Update create request
			$project_crs_data = array(
                'pro_id' => $pro_id,
				'name' => $crName,
				'approved_date' => $approved_date,
				'expected_end_date' => $expected_end_date,
				'budget' => $crBudget,
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
			); 
			$this->db->where('id', $cr_id);
			$this->db->update('project_crs', $project_crs_data);
			updateProjectBudget($pro_id, $crBudget, $oldCrBudget);

			//Insert files name
			if(!empty($_POST['cr_file']) && count($_POST['cr_file']) > 0){
				$contain_files = $_POST['cr_file'];
				foreach ($contain_files as $key => $value) {
					/*$store_files[] = array(
						"cr_id" => $cr_id,
						"pro_id" => $pro_id,
						"doc_name" => $value,
						"loc_path" => $loc_path,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"), 
					);*/
					
					$storeDocsFiles = array(
						"pro_id" => $pro_id,
						"cr_id" => $cr_id,
						"name" => $value,
						"path" => $loc_path,
						"type" => intval(1),
						'other_doc' => FALSE,
						"uacc_id" => $current_user,
						"created_by" => $current_user,
						"updated_by" => $current_user,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
						"is_delete" => FALSE, 
					);
					$this->db->insert("document_masters", $storeDocsFiles);
					$docIds[] = $this->db->insert_id();
				}
				//$this->db->insert_batch('project_cr_documents', $store_files);
			}
			
			if(isset($_POST['doc_cr_ids']) && !empty($_POST['doc_cr_ids'])){
				$doc_cr_ids = $_POST['doc_cr_ids'];
				$doc_ids = explode(",",$doc_cr_ids);
				foreach ($doc_ids as $key => $doc_id) {
					$crs_doc_data = array(
						"is_delete" => TRUE,
						"updated_by" => $current_user,
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->where('id', $doc_id);
					$this->db->where('cr_id', $cr_id);
					$this->db->update('document_masters', $crs_doc_data);
				}
			}

			//get permission of parent folder in document management
			if(!empty($docIds)){	
				get_parent_folder_permission($docIds, $loc_path, $pro_id);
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
	public function get_folder_docs_list($cr_id){
		$return_data = array();
		if (isset($cr_id) && !empty($cr_id)) {
			$this->db->select('path, name, slug');
			$this->db->from('document_masters');
			$this->db->where("cr_id", $cr_id);
			$this->db->where("type", FALSE);
			$this->db->where("is_delete", FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$getDocRow = $sql_query->row();
				if($getDocRow){
					$loc_path = $getDocRow->path;
					$slug = $getDocRow->slug;
					$this->db->select('path, name, id, type');
					$this->db->from('document_masters');
					$this->db->where("cr_id", $cr_id);
					$this->db->where("is_delete", FALSE);
					$this->db->group_start();
					$this->db->where('slug', $slug);
					$this->db->or_like('path', $loc_path, 'after');
					$this->db->group_end();
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
					}
				}
			}
		}
		return $return_data;
	}

	//Delete change request
	public function delete_cr($id = NULL, $deleteDocListId = NULL, $pro_id = NULL) {
		if (isset($id) && !is_null($id)) {
			$current_user = $this->current_user["uacc_id"];
			$this->db->trans_begin();
			$getCrData = getChangeRequestData($id);
			$crBudget = $getCrData->budget;

			$data = array(
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$this->db->update('project_crs', $data);

			//Update project cost
			updateProjectBudget($pro_id, $crBudget, NULL, $minus=TRUE);

			if(!empty($deleteDocListId)){
				$this->db->where_in('id', $deleteDocListId);
				$this->db->update('document_masters', $data);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Required parameter is not found");
			return FALSE;
		}
	}
    
    //Get change request data
    /*public function get_crs_data(){
        $return_data = array();
		$sql_select = array('t1.*', 't2.doc_name', 't2.loc_path', 't2.id as cr_doc_id');
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->join('project_cr_documents t2', 't1.id = t2.cr_id AND `t2`.`is_delete` = 0','LEFT');
		$this->db->where('t1.is_delete', false);
		if(isset($_POST['cr_id']) && !empty($_POST['cr_id'])){
			$this->db->where('t1.id', $_POST['cr_id']);
		}
		if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
			$this->db->where('t1.pro_id', $_POST['pro_id']);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}*/

	//Get change request data
    public function get_crs_data(){
        $return_data = array();
		$sql_select = array('t1.*', 't2.name as doc_name', 't2.path as loc_path', 't2.id as cr_doc_id');
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->join('document_masters t2', 't1.id = t2.cr_id AND `t2`.`is_delete` = 0 AND `t2`.`type` = 1','LEFT');
		$this->db->where('t1.is_delete', false);
		if(isset($_POST['cr_id']) && !empty($_POST['cr_id'])){
			$this->db->where('t1.id', $_POST['cr_id']);
		}
		if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
			$this->db->where('t1.pro_id', $_POST['pro_id']);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Get project listing get change request data
	public function get_project_crs(){
		$return_data = array();
		$sql_select = array('t1.*');
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->where('t1.is_delete', false);
		if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
			$this->db->where('t1.pro_id', $_POST['pro_id']);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//File already exists or not on selected path
	public function fileExists($s3_file=NULL, $pro_id=NULL, $loc_path=NULL) {
		$this->db->select('id');
		$this->db->from('document_masters');
		$this->db->where("name", $s3_file);
		$this->db->where('other_doc', FALSE);
		$this->db->where("path", $loc_path);
		$this->db->where("is_delete", FALSE);
		$this->db->where("type", TRUE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//get change request document details
	public function get_doc_change_request($cr_id=NULL, $pro_id=NULL, $doc_id = NULL, $is_folder = NULL){
		$return_data = array();
		$sql_select = array('t1.*');
		$this->db->select($sql_select);
		$this->db->from('document_masters t1');
		$this->db->where('t1.is_delete', false);
		if(isset($cr_id) && !empty($cr_id)){
			$this->db->where('t1.cr_id', $cr_id);
		}
		if(isset($pro_id) && !empty($pro_id)){
			$this->db->where('t1.pro_id', $pro_id);
		}
		if(isset($doc_id) && !empty($doc_id)){
			$this->db->where('t1.id', $id);
		}
		if(isset($is_folder) && !empty($is_folder)){
			$this->db->where('t1.type', FALSE);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
    
}