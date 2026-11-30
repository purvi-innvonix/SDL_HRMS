<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Privilege_m extends CI_Model {

	public function __construct() {

		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_6";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
		$this->parent_child_delete_privilege = array();
	}

	public function post() {

		$user_data = array(
			'upriv_title' => $_POST["upriv_title"],
			'upriv_desc' => $_POST['upriv_desc'],
			'upriv_name' => $_POST['upriv_name'],
			"upriv_parent_id" => ((isset($_POST['upriv_parent_id']) && intval($_POST['upriv_parent_id']) > 0) ? $_POST['upriv_parent_id'] : 0),
			"is_delete" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"created_by" => $this->current_user["uacc_id"],
		);
		if ($this->db->insert("user_privileges", $user_data)) {
			$this->auth->set_status_message("Privilege has been inserted");
			return TRUE;
		} else {
			$this->auth->set_error_message("Error into inseting privilege");
			return FALSE;
		}
	}

	function put_privilege($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$user_data = array(
				'upriv_title' => $_POST["upriv_title"],
				'upriv_desc' => $_POST['upriv_desc'],
				'upriv_name' => $_POST['upriv_name'],
				"upriv_parent_id" => ((isset($_POST['upriv_parent_id']) && intval($_POST['upriv_parent_id']) > 0) ? $_POST['upriv_parent_id'] : 0),
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where('upriv_id', $id);
			$this->db->update('user_privileges', $user_data);
			if ($this->db->affected_rows() == 1) {
				$this->auth->set_status_message("Privilege has been updated");
				return TRUE;
			} else {
				$this->auth->set_error_message("Error into updateing privilege");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing privilege");
			return FALSE;
		}
	}

	function delete_privilege($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$this->parent_child_delete_privilege[] = $id;
			$this->get_all_parent_child_delete_privilege($id);

			$update_data = array();
			foreach ($this->parent_child_delete_privilege as $key => $value) {
				$update_data[] = array(
					"upriv_id" => $value,
					'is_delete' => TRUE,
					"updated_date" => date("Y-m-d H:i:s"),
					"updated_by" => $this->current_user["uacc_id"],
				);
			}

			$this->db->update_batch('user_privileges', $update_data, 'upriv_id');

			$this->db->where_in('upriv_groups_upriv_fk', $this->parent_child_delete_privilege);
			$this->db->delete('user_privilege_groups');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing privilege");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Privilege has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing privilege");
			return FALSE;
		}
	}

	public function get_all_parent_child_delete_privilege($privilege_id = NULL) {

		if (isset($privilege_id) && !empty($privilege_id)) {

			$this->db->select('upriv_id');
			$this->db->from('user_privileges');
			$this->db->where("is_delete", FALSE);
			$this->db->where("upriv_parent_id", $privilege_id);
			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				$query = $query->result_array();
				foreach ($query as $key => $value) {
					$this->parent_child_delete_privilege[] = $value["upriv_id"];
					$this->get_all_parent_child_delete_privilege($value["upriv_id"]);
				}
			}
		}
	}

}
