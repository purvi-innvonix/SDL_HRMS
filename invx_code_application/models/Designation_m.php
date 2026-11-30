<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Designation_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_3";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function get_department_list() {
		$return_data = array();

		$sql_select = array("t1.dept_name", "t1.dept_id");
		$this->db->select($sql_select);
		$this->db->from('user_dept t1');
		$this->db->where("t1.is_delete", FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_department_designation_list() {
		$return_data = array();

		$sql_select = array("t1.dept_id", "t1.dept_name");
		$this->db->select($sql_select);
		$this->db->from('user_dept t1');
		$this->db->where("is_delete", FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$department_data = $sql_query->result_array();
			foreach ($department_data as $dept_key => $dept_value) {
				$designation_data = array();
				$sql_select = array("t1.desg_id", "t1.dept_fk_id", "t1.desg_fk_id", "t1.desg_name");
				$this->db->select($sql_select);
				$this->db->from('user_desg t1');
				$this->db->where("t1.dept_fk_id", $dept_value["dept_id"]);
				$this->db->where("t1.is_delete", FALSE);
				$this->db->order_by('t1.desg_fk_id', 'ASC');
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$designation_data = $sql_query->result_array();
				}
				$return_data[] = array(
					"dept_id" => $dept_value["dept_id"],
					"dept_name" => $dept_value["dept_name"],
					"desg" => $designation_data,
				);
			}
		}
		return $return_data;
	}

	public function get_list($id = NULL, $where_in = array()) {

		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		//$this->db->where('t3.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.desg_id', $id);
		}
		if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}
		$this->db->from('user_desg t1');
		//$this->db->join('user_dept t3', 't1.dept_fk_id = t3.dept_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$sql_data = $sql_query->result_array();

			// foreach ($sql_data as $key => $value) {
			// 	$parent["parent_designation"] = array();
			// 	if (intval($value["desg_fk_id"]) != 0) {
			// 		$sql_select = array("t1.desg_id", "t1.dept_fk_id", "t1.desg_fk_id", "t1.desg_name");
			// 		$this->db->select($sql_select);
			// 		$this->db->from('user_desg t1');
			// 		$this->db->where("t1.is_delete", FALSE);
			// 		$this->db->where("t1.desg_id", $value["desg_fk_id"]);
			// 		$sql_query = $this->db->get();
			// 		if ($sql_query->num_rows() > 0) {
			// 			$parent["parent_designation"] = $sql_query->result_array();
			// 		}
			// 	}
			// 	$sql_data[$key] += $parent;
			// }
			$return_data = $sql_data;
		}
		return $return_data;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_desg');
			$this->db->where("desg_id", $id);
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
			//"dept_fk_id" => $this->input->post("dept_fk_id"),
			'desg_name' => $this->input->post("desg_name"),
			'desg_desc' => $this->input->post("desg_desc"),
			'desg_code' => $this->input->post("desg_code"),
			//'desg_fk_id' => $desg_fk_id,
			"created_by" => $this->current_user["uacc_id"],
			"updated_by" => $this->current_user["uacc_id"],
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);
		$this->db->insert("user_desg", $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			return FALSE;
		} else {
			//$this->auth->set_status_message("Designation has been inserted");
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function put($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$desg_fk_id = 0;
			$temp_desg_fk_id = $this->input->post("desg_fk_id");
			if (isset($temp_desg_fk_id) && !empty($temp_desg_fk_id)) {
				$desg_fk_id = intval($temp_desg_fk_id);
			}

			$user_data = array(
				//"dept_fk_id" => $this->input->post("dept_fk_id"),
				'desg_name' => $this->input->post("desg_name"),
				'desg_desc' => $this->input->post("desg_desc"),
				'desg_code' => $this->input->post("desg_code"),
				//'desg_fk_id' => $desg_fk_id,
				"updated_by" => $this->current_user["uacc_id"],
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => FALSE,
			);
			$this->db->where('desg_id', $id);
			$this->db->update('user_desg', $user_data);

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
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('desg_id', $id);
			$this->db->update('user_desg', $user_data);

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

}
