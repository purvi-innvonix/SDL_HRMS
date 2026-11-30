<?php
// Created By: Chetan Kukadiya
// Date: 17-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Goal_setting_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_20_4";
		$this->cnt = $this->cnt_settings['cnt_20']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
		$this->recursion_user_list = array();
	}

	public function index($id = NULL, $users_ids = array()) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$this->recursion_user_list = array();
		$current_user_id = $this->current_user['uacc_id'];

		$sql_select = array("t1.*", "t2.first_name", "t2.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.goal_setting_id', $id);
		}
		if (!$is_admin && isset($users_ids) && !empty($users_ids)) {
			$this->db->where_in('t1.uacc_id', $users_ids);
		}
		$this->db->from('goal_setting t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];

		$goal_setting_data = array(
			"uacc_id" => $_POST['uacc_id'],
			"goal_description" => htmlspecialchars($_POST['goal_description']),
			"quater" => $_POST['quater'],
			"goal_year" => $_POST['goal_year'],
			"goal_created_by" => $current_user_id,
			"goal_updated_by" => $current_user_id,
			"goal_created_date" => date("Y-m-d H:i:s"),
			"goal_updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->insert("goal_setting", $goal_setting_data);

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
	public function put($id) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];

		$goal_setting_data = array(
			"uacc_id" => $_POST['uacc_id'],
			"goal_description" => htmlspecialchars($_POST['goal_description']),
			"quater" => $_POST['quater'],
			"goal_year" => $_POST['goal_year'],
			"goal_updated_by" => $current_user_id,
			"goal_updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where("goal_setting_id", $id);
		$this->db->update("goal_setting", $goal_setting_data);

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
			$goal_setting_data = array(
				"goal_updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('goal_setting_id', $id);
			$this->db->update('goal_setting', $goal_setting_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting ");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Required parameter not found.");
			return FALSE;
		}
	}
}
