<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Assets_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_2"];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('assets_master');
			$this->db->where("asst_id", $id);
			$this->db->where("asst_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.asst_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.asst_id', $id);
		}
		$this->db->from('assets_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$this->db->where('t1.asst_is_active', TRUE);
		$this->db->where('t1.asst_module_type', $this->input->post("asst_module_type"));
		$this->db->where('t1.asst_title', $this->input->post("asst_title"));
		$this->db->from('assets_master t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["full_title"] . " title all ready exist");
			return FALSE;
		}

		$user_data = array(
			'asst_module_type' => $this->input->post("asst_module_type"),
			'asst_title' => $this->input->post("asst_title"),
			'asst_created_by' => $user_id,
			'asst_updated_by' => $user_id,
			"asst_created_date" => date("Y-m-d H:i:s"),
			"asst_updated_date" => date("Y-m-d H:i:s"),
			"asst_is_active" => TRUE,
		);

		$return_value = $this->db->insert("assets_master", $user_data);
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$this->db->where('t1.asst_is_active', TRUE);
			$this->db->where('t1.asst_module_type', $this->input->post("asst_module_type"));
			$this->db->where('t1.asst_title', $this->input->post("asst_title"));
			$this->db->where_not_in('t1.asst_id', $id);
			$this->db->from('assets_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["full_title"] . " all ready exist");
				return FALSE;
			}

			$user_data = array(
				'asst_module_type' => $this->input->post("asst_module_type"),
				'asst_title' => $this->input->post("asst_title"),
				'asst_updated_by' => $user_id,
				"asst_updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('asst_id', $id);
			$return_value = $this->db->update("assets_master", $user_data);
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'asst_updated_by' => $user_id,
				"asst_updated_date" => date("Y-m-d H:i:s"),
				"asst_is_active" => FALSE,
			);

			$this->db->where('asst_id', $id);
			$this->db->update('assets_master', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

	public function is_attribute_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('assets_attribute_master');
			$this->db->where("aatb_id", $id);
			$this->db->where("aatb_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index_attribute($id = NULL, $aatb_asst_id = NULL) {

		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.aatb_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.aatb_id', $id);
		}
		if (isset($aatb_asst_id) && !is_null($aatb_asst_id)) {
			$this->db->where('t1.aatb_asst_id', $aatb_asst_id);
		}
		$this->db->from('assets_attribute_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post_attribute($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$child = $this->child["cnt_12_2_3"];

		if (isset($id) && !is_null($id)) {
			$where = array(
				't1.aatb_is_active' => TRUE,
				't1.aatb_asst_id' => $id,
				't1.aatb_title' => $this->input->post("aatb_title"),
			);
			$this->db->where($where);
			$this->db->from('assets_attribute_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($child["full_title"] . " title all ready exist");
				return FALSE;
			}

			$where = array(
				't1.aatb_is_active' => TRUE,
				't1.aatb_asst_id' => $id,
				't1.aatb_user_key' => $this->input->post("aatb_user_key"),
			);
			$this->db->where($where);
			$this->db->from('assets_attribute_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($child["full_title"] . " user key title all ready exist");
				return FALSE;
			}

			$user_data = array(
				"aatb_asst_id" => $id,
				'aatb_title' => $this->input->post("aatb_title"),
				"aatb_type" => $this->input->post("aatb_type"),
				"aatb_is_require" => NULL,
				'aatb_user_key' => $this->input->post("aatb_user_key"),
				'aatb_created_by' => $user_id,
				'aatb_updated_by' => $user_id,
				"aatb_created_date" => date("Y-m-d H:i:s"),
				"aatb_updated_date" => date("Y-m-d H:i:s"),
				"aatb_is_active" => TRUE,
			);

			$return_value = $this->db->insert("assets_attribute_master", $user_data);
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function put_attribute($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$child = $this->child["cnt_12_2_3"];

		if (isset($id) && !is_null($id)) {
			$orginal_data = $this->index_attribute($id);
			$where = array(
				't1.aatb_is_active' => TRUE,
				't1.aatb_title' => $this->input->post("aatb_title"),
				't1.aatb_asst_id' => $orginal_data[0]["aatb_asst_id"],
			);
			$this->db->where($where);
			$this->db->where_not_in('t1.aatb_id', $id);
			$this->db->from('assets_attribute_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($child["full_title"] . " title all ready exist");
				return FALSE;
			}

			$where = array(
				't1.aatb_is_active' => TRUE,
				't1.aatb_user_key' => $this->input->post("aatb_user_key"),
				't1.aatb_asst_id' => $orginal_data[0]["aatb_asst_id"],
			);
			$this->db->where($where);
			$this->db->where_not_in('t1.aatb_id', $id);
			$this->db->from('assets_attribute_master t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($child["full_title"] . " user key title all ready exist");
				return FALSE;
			}

			$user_data = array(
				'aatb_title' => $this->input->post("aatb_title"),
				"aatb_type" => $this->input->post("aatb_type"),
				'aatb_user_key' => $this->input->post("aatb_user_key"),
				'aatb_updated_by' => $user_id,
				"aatb_updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('aatb_id', $id);
			$return_value = $this->db->update("assets_attribute_master", $user_data);
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function delete_attribute($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'aatb_updated_by' => $user_id,
				"aatb_updated_date" => date("Y-m-d H:i:s"),
				"aatb_is_active" => FALSE,
			);

			$this->db->where('aatb_id', $id);
			$this->db->update('assets_attribute_master', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

}
