<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Department_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_2";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function post() {
		$user_data = array(
			'dept_name' => $_POST["dept_name"],
			'dept_time' => $_POST["dept_time"],
			'dept_desc' => $_POST['dept_desc'],
			"is_delete" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"created_by" => $this->current_user["uacc_id"],
		);
		if ($this->db->insert("user_dept", $user_data)) {
			$this->auth->set_status_message("Department has been inserted");
			return TRUE;
		} else {
			$this->auth->set_error_message("Error into inseting Department");
			return FALSE;
		}
	}

	function put_department($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$user_data = array(
				'dept_name' => $_POST["dept_name"],
				'dept_time' => $_POST["dept_time"],
				'dept_desc' => $_POST['dept_desc'],
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where('dept_id', $id);
			$this->db->update('user_dept', $user_data);
			if ($this->db->affected_rows() == 1) {
				$this->auth->set_status_message("Department has been updated");
				return TRUE;
			} else {
				$this->auth->set_error_message("Error into updateing Department");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing Department");
			return FALSE;
		}
	}

	function delete_department($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
				"is_delete" => TRUE,
			);
			$this->db->where('dept_id', $id);
			$this->db->update('user_dept', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removing Department");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Department has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing Department");
			return FALSE;
		}
	}

	public function get_all_department() {
		$return_data = array();

		$this->db->from('user_dept');
		$this->db->where("is_delete", FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_department_profile($id = NULL) {
		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_select = array("*");
			$this->db->select($sql_select);
			$this->db->from('user_dept');
			$this->db->where('dept_id', $id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$sql_data = $sql_query->result_array();
				$department_data = $sql_data[0];

				/*$designation_data = array();
					$sql_select = array("t1.*", "t3.dept_id", "t3.dept_name");
					$this->db->select($sql_select);
					$this->db->from('user_desg t1');
					$this->db->join('user_dept t3', 't1.dept_fk_id = t3.dept_id', "inner");
					$this->db->where("t1.dept_fk_id", $department_data["dept_id"]);
					$this->db->where("t1.is_delete", FALSE);
					$this->db->where('t3.is_delete', FALSE);

					$this->db->order_by('t1.desg_fk_id', 'ASC');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$designation_data = $sql_query->result_array();
						foreach ($designation_data as $key => $value) {
							$parent["parent_designation"] = array();
							if (intval($value["desg_fk_id"]) != 0) {
								$sql_select = array("t1.desg_id", "t1.dept_fk_id", "t1.desg_fk_id", "t1.desg_name");
								$this->db->select($sql_select);
								$this->db->from('user_desg t1');
								$this->db->where("t1.is_delete", FALSE);
								$this->db->where("t1.desg_id", $value["desg_fk_id"]);
								$sql_query = $this->db->get();
								if ($sql_query->num_rows() > 0) {
									$parent["parent_designation"] = $sql_query->result_array();
								}
							}
							$designation_data[$key] += $parent;
						}
					}

					$department_data += array("desg" => $designation_data);
				*/
				$return_data = $department_data;
			}
		}
		return $return_data;
	}

	public function is_department_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_dept');
			$this->db->where("dept_id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

}
