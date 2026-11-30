<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Incidents_m extends CI_Model {

	var $table = 'incidents';
	var $column_order = array('title', 'date', 'created_date');
	var $column_search = array('title', 'date', 'created_date');
	var $order = array('created_date' => 'desc'); // default order

	public function __construct() {
		// parent::__construct();
		// $this->current_user = $this->load->get_var("current_user");
		// $this->user_session = $this->session->userdata($this->config->item('session_name'));
		// $this->cnt_settings = get_site_menu();
		// $this->cnt_key = "cnt_17";
		// $this->cnt = $this->cnt_settings[$this->cnt_key];
		// $this->child = $this->cnt["childs"];


        parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_17_1";
		$this->cnt = $this->cnt_settings["cnt_17"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
		$this->recursion_leaves_user_list = array();
    }

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.inci_id', $id);
		}
		$this->db->from('incidents t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Get change request data
	public function get_incident_data(){
		$return_data = array();
		$sql_select = array('t1.*');
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->where('t1.is_delete', false);
		if(isset($_POST['incident_id']) && !empty($_POST['incident_id'])){
			$this->db->where('t1.inci_id', $_POST['incident_id']);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
	
	/*** POST Incident */
	public function post_incident() {
		$current_user_id = $this->current_user["uacc_id"];
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("incident_date"))->format("Y-m-d");
		$type = 1;
		if (isset($_POST["draft_basic_detail"])) {
			$type = 0;
		}
		$data = array(
			"project_id" => $this->input->post("pro_id"), 
			"title" => $this->input->post("title"),
			"date" => $date,
			"comments" => htmlspecialchars($this->input->post("comments")),
			"type" => $type,
			"created_by" => $current_user_id,
			"updated_by" => $current_user_id,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("incidents", $data);
		$insert_id = $this->db->insert_id();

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

	public function put_incident($id = NULL) {
		$current_user_id = $this->current_user["uacc_id"];
		$this->db->trans_begin();
		$return_value = FALSE;

		$type = 1;
		$getOldData = $this->index($id)[0];
		$getType = $getOldData['type'];
		if($getType == intval(0)){
			if (isset($_POST["draft_basic_detail"])) {
				$type = 0;
			}	
		}
		$date = DateTime::createFromFormat('d-m-Y', $this->input->post("incident_date"))->format("Y-m-d");
		$data = array(
			"title" => $this->input->post("title"),
			"date" => $date,
			"comments" => htmlspecialchars($this->input->post("comments")),
			"type" => $type,
			"updated_by" => $current_user_id,
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('inci_id', $id);
		$this->db->update('incidents', $data);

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

	public function delete_incident($id = NULL) {
		$current_user_id = $this->current_user["uacc_id"];
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$data = array(
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('inci_id', $id);
			$this->db->update('incidents', $data);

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
		$this->db->where('project_id', $_POST['pro_id']);
		$this->db->where('is_delete', false);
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
		$this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where('is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function get_stack_holders($inci_id=NULL, $sh_id=NULL ){
		$return_data = array();
		$sql_select = array("t1.*", "t2.first_name", 't2.last_name');
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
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

	public function post_stakeholder() {
		$current_user_id = $this->current_user["uacc_id"];
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = null;
		$type = 1;
		if (!empty($this->input->post("stack_date"))) {
			$date = DateTime::createFromFormat('d-m-Y', $this->input->post("stack_date"))->format("Y-m-d");
		}
		if (isset($_POST["draft_basic_detail"])) {
			$type = 0;
		}
		$data = array(
			//"pg_id" => $pg_id,
			"inci_id" => $this->input->post("incident_id"),
			"uacc_id" => $this->input->post("user_account_uacc_id"),
			"feedback" => htmlspecialchars($this->input->post("feedback")),
			"grade" => $this->input->post("grade"),
			"date" => $date,
			"type" => $type,
			"created_by" => $current_user_id,
			"updated_by" => $current_user_id,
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

	public function put_stack_holder($id = NULL) {
		$current_user_id = $this->current_user["uacc_id"];
		$this->db->trans_begin();
		$return_value = FALSE;
		$date = null;
		$type = 1;
		if (!empty($this->input->post("stack_date"))) {
			$date = DateTime::createFromFormat('d-m-Y', $this->input->post("stack_date"))->format("Y-m-d");
		}

		$getOldData = $this->get_stack_holders(NULL,$id)[0];
		$getType = $getOldData['type'];
		if($getType == intval(0)){
			if (isset($_POST["draft_basic_detail"])) {
				$type = 0;
			}	
		}

		if (isset($_POST["draft_basic_detail"])) {
			$type = 0;
		}
		$data = array(
			"uacc_id" => $this->input->post("user_account_uacc_id"),
			"feedback" => htmlspecialchars($this->input->post("feedback")),
			"grade" => $this->input->post("grade"),
			"date" => $date,
			"type" => $type,
			"updated_by" => $current_user_id,
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('sh_id', $id);
		$this->db->update('stakeholder_master', $data);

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

	public function delete_stack_holder($id = NULL) {
		$current_user_id = $this->current_user["uacc_id"];
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$data = array(
				"updated_by" => $current_user_id,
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
    
}