<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Project_grading_m extends CI_Model {
	var $table = 'project_grading';
	var $column_order = array('project_name', 'project_start_date', 'project_expected_end_date', 'project_actual_end_date', 'comments', 'created_date');
	var $column_search = array('project_name', 'project_start_date', 'project_expected_end_date', 'project_actual_end_date', 'comments', 'created_date');
	var $order = array('created_date' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_14_1";
		$this->cnt = $this->cnt_settings["cnt_14"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.pg_id', $id);
		}
		$this->db->from('project_grading t1');
		$this->db->join('project_master t2', 't1.project_id = t2.project_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$project_actual_end_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_actual_end_date"))->format("Y-m-d");
		$type = 1;
		if (isset($_POST["draft_basic_detail"])) {
			$type = 0;
		}
		$data = array(
			"project_id" => $this->input->post("project_id"),
			"project_actual_end_date" => $project_actual_end_date,
			"comments" => htmlspecialchars($this->input->post("comments")),
			"type" => $type,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("project_grading", $data);
		$insert_id = $this->db->insert_id();

		if (isset($_POST['stakeholder']) && !empty($_POST['stakeholder'])) {
			foreach ($_POST['stakeholder'] as $value) {
				$date = null;
				if (isset($value['date']) && !empty($value['date'])) {
					$date = DateTime::createFromFormat('m/d/Y', $value["date"])->format("Y-m-d");
				}
				$data = array(
					"pg_id" => $insert_id,
					"uacc_id" => $value["uacc_id"],
					"feedback" => htmlspecialchars($value["feedback"]),
					"grade" => $value["grade"],
					"date" => $date,
					"type" => $type,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("stakeholder_master", $data);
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
		$project_actual_end_date = DateTime::createFromFormat('m/d/Y', $this->input->post("project_actual_end_date"))->format("Y-m-d");
		$type = 1;
		if (isset($_POST["draft_basic_detail"])) {
			$type = 0;
		} else {
			$this->db->where('pg_id', $id);
			$this->db->update('stakeholder_master', ['type' => $type]);
		}
		$data = array(
			"project_id" => $this->input->post("project_id"),
			"project_actual_end_date" => $project_actual_end_date,
			"comments" => htmlspecialchars($this->input->post("comments")),
			"type" => $type,
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('pg_id', $id);
		$this->db->update('project_grading', $data);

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
			$data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('pg_id', $id);
			$this->db->update('project_grading', $data);

			$data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('pg_id', $id);
			$this->db->update('stakeholder_master', $data);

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

	// for datatable
	private function _get_datatables_query() {

		$this->db->from($this->table);

		$query = $this->db->where($this->table . '.is_delete', false);
		$query = $this->db->where('t2.is_delete', FALSE);
		$query = $this->db->join('project_master t2', $this->table . '.project_id = t2.project_id', "left");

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
		$this->db->where($this->table . '.is_delete', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where($this->table . '.is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
}
