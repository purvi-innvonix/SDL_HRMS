<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Working_day_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_5";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('working_day_master');
			$this->db->where("wd_id", $id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();

		$sql_select = array("*");
		$this->db->select($sql_select);
		if (isset($id) && !is_null($id)) {
			$this->db->where('wd_id', $id);
		}
		$this->db->from('working_day_master');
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
		try {
			$wd_date = DateTime::createFromFormat('d-m-Y', $this->input->post("wd_date"));

			$user_data = array(
				'wd_date' => $wd_date->format("Y-m-d"),
				"wd_created_date" => date("Y-m-d H:i:s"),
				"wd_updated_date" => date("Y-m-d H:i:s"),
			);

			if(isset($_POST['is_same_last_saturday']) && ($_POST['is_same_last_saturday'] == 1)){
				$user_data['is_same_last_saturday'] = 1;
			}

			$return_value = $this->db->insert("working_day_master", $user_data);
			if ($return_value) {
				$this->auth->set_status_message($this->cnt["short_title"] . " has been added successfully");
			}
		} catch (Exception $e) {
			$this->auth->set_error_message($e->getMessage());
		}
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$wd_date = DateTime::createFromFormat('d-m-Y', $this->input->post("wd_date", TRUE));

		if (isset($id) && !is_null($id)) {
			$user_data = array(
				'wd_date' => $wd_date->format("Y-m-d"),
				"wd_updated_date" => date("Y-m-d H:i:s"),
			);

			$user_data['is_same_last_saturday'] = ($_POST['is_same_last_saturday'] == 1) ? 1 : 0;

			$this->db->where('wd_id', $id);
			$return_value = $this->db->update("working_day_master", $user_data);
			if ($return_value) {
				$this->auth->set_status_message($this->cnt["short_title"] . " has been updated successfully");
			}
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$this->db->where('wd_id', $id);
			$this->db->delete('working_day_master');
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
