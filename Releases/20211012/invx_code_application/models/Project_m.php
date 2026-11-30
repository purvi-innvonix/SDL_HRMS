<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Project_m extends CI_Model {

	var $table = 'project_master';
	var $column_order = array('project_name', 'project_description', 'project_start_date', 'project_expected_end_date', 'project_created_date'); //set column field database for datatable orderable
	var $column_search = array('project_name', 'project_description', 'project_start_date', 'project_expected_end_date', 'project_created_date'); //set column field database for datatable searchable
	var $order = array('project_created_date' => 'desc'); // default order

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

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.project_id', $id);
		}
		$this->db->from('project_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$project_start_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_start_date"))->format("Y-m-d");
		$project_expected_end_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_expected_end_date"))->format("Y-m-d");
		$current_user_id = $this->current_user['uacc_id'];
		$data = array(
			"project_name" => trim($this->input->post("project_name")),
			"project_description" => htmlspecialchars($this->input->post("project_description")),
			"project_start_date" => $project_start_date,
			"project_expected_end_date" => $project_expected_end_date,
			"project_created_by" => $current_user_id,
			"project_updated_by" => $current_user_id,
			"project_created_date" => date("Y-m-d H:i:s"),
			"project_update_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		 $this->db->insert("project_master", $data);
		 $pro_id = $this->db->insert_id();

		if($pro_id){
			$admin_id = get_admin_id();
			$project_name = trim($this->input->post("project_name"));
			$project_slug = preg_replace('/\s+/', '-', $project_name);
			$project_slug = strtolower($project_slug)."/";
			$doc_pro_folder_path = $this->document_path.$this->pro_doc_path.$project_slug;
			$project_folders = array(
				array("name" => "Commercial", "slug" => "commercial", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "Scope", "slug" => "scope", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "Design", "slug" => "design", "path" => $doc_pro_folder_path,  "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "Development", "slug" => "development", "path" => $doc_pro_folder_path, "type" => intval(0), "other_doc" => intval(0)),

				 array("name" => "CR", "slug" => "cr", "path" => $doc_pro_folder_path."commercial/", "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "Wireframe", "slug" => "wireframe", "path" => $doc_pro_folder_path."scope/", "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "Graphics", "slug" => "graphics", "path" => $doc_pro_folder_path."design/", "type" => intval(0), "other_doc" => intval(0)),
				 array("name" => "HTML", "slug" => "html", "path" => $doc_pro_folder_path."design/", "type" => intval(0), "other_doc" => intval(0)),
			);
			
			foreach ($project_folders as $key => $pro_folder_data) {
				$folder_data[] = array(
					'pro_id' => $pro_id,
					'name' => $pro_folder_data['name'],
					'slug' => $pro_folder_data['slug'],
					'path' => $pro_folder_data['path'],
					'type' => $pro_folder_data['type'],
					'other_doc' => $pro_folder_data['other_doc'],
					'uacc_id' => $admin_id,
					'created_by' => $admin_id,
					'updated_by' => $admin_id,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
			}
			if($folder_data){
				$this->db->insert_batch('document_masters', $folder_data);
			}
		}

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

	public function put($id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$project_start_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_start_date"))->format("Y-m-d");
		$project_expected_end_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_expected_end_date"))->format("Y-m-d");
		$current_user_id = $this->current_user['uacc_id'];
		$data = array(
			"project_name" => $this->input->post("project_name"),
			"project_description" => htmlspecialchars($this->input->post("project_description")),
			"project_start_date" => $project_start_date,
			"project_expected_end_date" => $project_expected_end_date,
			"project_updated_by" => $current_user_id,
			"project_update_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('project_id', $id);
		$this->db->update('project_master', $data);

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

			$sql_select = array("t1.pg_id");
			$this->db->select($sql_select);
			$this->db->from('project_grading t1');
			$this->db->join('project_master t2', 't1.project_id = t2.project_id');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.project_id', $id);

			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Garde exists in " . $this->cnt["short_title"]);
				return FALSE;
			}

			$data = array(
				"project_update_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('project_id', $id);
			$this->db->update('project_master', $data);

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

	private function _get_datatables_query() {
		$this->db->from($this->table);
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
		$query = $this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where('is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
}
