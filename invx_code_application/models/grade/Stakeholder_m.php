<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Stakeholder_m extends CI_Model {
	var $table = 'stakeholder_master';
	var $column_order = array('first_name', 'last_name', 'feedback', 'grade', 'date', 'created_date');
	var $column_search = array('first_name', 'last_name', 'feedback', 'grade', 'date', 'created_date');
	var $order = array('created_date' => 'desc'); // default order

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_14_3";
		$this->cnt = $this->cnt_settings["cnt_14"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
	}

	// For stakeholder
	public function get_stakeholder($sh_id = NULL, $pg_id = NULL, $inci_id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.first_name", 't2.last_name');
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($pg_id) && !is_null($pg_id)) {
			$this->db->where('t1.pg_id', $pg_id);
		}
		if (isset($sh_id) && !is_null($sh_id)) {
			$this->db->where('t1.sh_id', $sh_id);
		}
		if (isset($inci_id) && !is_null($inci_id)) {
			$this->db->where('t1.inci_id', $inci_id);
		}
		$this->db->from('stakeholder_master t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post_stakeholder($id) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = null;
		if (!empty($this->input->post("date"))) {
			$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		}
		$pg_id = $inci_id = null;
		$type = 1;

		if ($_POST['type'] == 'project_grading') {
			$pg_id = $id;
			$this->db->select($sql_select);
			$this->db->where('is_delete', FALSE);
			$this->db->where('pg_id', $id);
			$this->db->from('project_grading');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$return_data = $return_data[0];
				if ($return_data['type'] == FALSE) {
					$type = 0;
				}
			}
		} else if ($_POST['type'] == "incidents") {
			$inci_id = $id;
			$this->db->select($sql_select);
			$this->db->where('is_delete', FALSE);
			$this->db->where('inci_id', $id);
			$this->db->from('incidents');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$return_data = $return_data[0];
				if ($return_data['type'] == FALSE) {
					$type = 0;
				}
			}
		}
		$data = array(
			"pg_id" => $pg_id,
			"inci_id" => $inci_id,
			"uacc_id" => $this->input->post("uacc_id"),
			"feedback" => htmlspecialchars($this->input->post("feedback")),
			"grade" => $this->input->post("grade_points"),
			"date" => $date,
			"type" => $type,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->insert("stakeholder_master", $data);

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

	public function put_stakeholder($sh_id) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = null;
		if (!empty($this->input->post("date"))) {
			$date = DateTime::createFromFormat('d-m-Y', $this->input->post("date"))->format("Y-m-d");
		}
		$data = array(
			"uacc_id" => $this->input->post("uacc_id"),
			"feedback" => htmlspecialchars($this->input->post("feedback")),
			"grade" => $this->input->post("grade_points"),
			"date" => $date,
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('sh_id', $sh_id);
		$this->db->update('stakeholder_master', $data);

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

	public function delete_stakeholder($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('sh_id', $id);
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
		$sql_select = array($this->table . ".*", "CONCAT_WS(' ',t2.first_name,t2.last_name)  AS user_name");
		$this->db->select($sql_select);
		$this->db->join('user_accounts t2', $this->table . '.uacc_id = t2.uacc_id', "left");

		if ($_POST['type'] == 'project_grading') {
			$this->db->where($this->table . '.pg_id', $_POST['pg_id']);
		} else if ($_POST['type'] == "incidents") {
			$this->db->where($this->table . '.inci_id', $_POST['pg_id']);
		}
		$this->db->where($this->table . '.is_delete', false);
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
		$this->db->where('is_delete', false);
		if ($_POST['type'] == 'project_grading') {
			$this->db->where($this->table . '.pg_id', $_POST['pg_id']);
		} else if ($_POST['type'] == "incidents") {
			$this->db->where($this->table . '.inci_id', $_POST['pg_id']);
		}
		$this->db->where($this->table . '.is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	/**get All stackholders data */
	public function getAllStackHolders($sh_id = NULL, $pg_id = NULL, $inci_id = NULL){
		$return_data = array();

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->from('stakeholder_master t1');
		$this->db->where('t1.type', intval(1));
		$this->db->where('t1.is_delete', FALSE);
		if (isset($sh_id) && !empty($sh_id)) {
			$this->db->where('t1.sh_id', $sh_id);
		}
		if (isset($pg_id) && !empty($pg_id)) {
			$this->db->where('t1.pg_id', $pg_id);
		}
		if (isset($inci_id) && !empty($inci_id)) {
			$this->db->where('t1.inci_id', $inci_id);
		}
		$sql_query = $this->db->get();
	
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

}