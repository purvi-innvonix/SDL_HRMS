<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Practical_task_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_6";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}


	public function get_list($id = NULL, $where_in = array()) {

		$return_data = array();
		$sql_select = array("t1.*", "t2.desg_name");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
	
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.pract_id', $id);
		}
		if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}
		$this->db->order_by("t1.desg_id", "desc");
		$this->db->from('practical_task t1');
		$this->db->join('user_desg t2', 't1.desg_id = t2.desg_id', "left");
		$sql_query = $this->db->get();
		//print_r($this->db->last_query());exit;

		if ($sql_query->num_rows() > 0) {
			$sql_data = $sql_query->result_array();
			$return_data = $sql_data;
		}
		return $return_data;
	}


	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('practical_task');
			$this->db->where("pract_id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}


	public function post() {

		$this->db->trans_begin();
		$return_value = FALSE;

		$desg_fk_id = 0;
		$temp_desg_fk_id = $this->input->post("desg_fk_id");
		if (isset($temp_desg_fk_id) && !empty($temp_desg_fk_id)) {
			$desg_fk_id = intval($temp_desg_fk_id);
		}

		$user_data = array(
			'desg_id' => $this->input->post("desg_id"),
			'pract_name' => $this->input->post("pract_name"),
			'pract_desc' => $this->input->post("pract_desc"),
			'pract_duration' => $this->input->post("pract_duration"),
			"created_by" => $this->current_user["uacc_id"],
			"updated_by" => $this->current_user["uacc_id"],
			"created_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);
		$this->db->insert("practical_task", $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}


	function put($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'desg_id' => $this->input->post("desg_id"),
				'pract_name' => $this->input->post("pract_name"),
				'pract_desc' => $this->input->post("pract_desc"),
				'pract_duration' => $this->input->post("pract_duration"),
				"updated_by" => $this->current_user["uacc_id"],
				"is_delete" => FALSE,
			);
			$this->db->where('pract_id', $id);
			$this->db->update('practical_task', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updating Designation");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updating Designation");
			return FALSE;
		}
	}

	function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				"updated_by" => $this->current_user["uacc_id"],
				"is_delete" => TRUE,
			);
			$this->db->where('pract_id', $id);
			$this->db->update('practical_task', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing user");
			return FALSE;
		}
	}

	public function get_designation_list(){

		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
	
		/*if (isset($id) && !is_null($id)) {
			$this->db->where('t1.pract_id', $id);
		}*/
		/*if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}*/
		$this->db->from('user_desg t1');
		$sql_query = $this->db->get();

		if ($sql_query->num_rows() > 0) {
			$sql_data = $sql_query->result_array();
			$return_data = $sql_data;
		}
		return $return_data;
	}



}
?>