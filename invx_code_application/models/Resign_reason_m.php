<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Resign_reason_m extends CI_Model {
    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_7";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

    /**
     * Get All reasons
     */
    public function get_reasons($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
        $this->db->where('t1.status', TRUE);
		if (isset($id) && !empty($id)) {
			$this->db->where('t1.id', $id);
		}
		$this->db->order_by("t1.id", "desc");
		$this->db->from('resignation_reasons t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

    //Check exist data
    public function is_exists($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('resignation_reasons t1');
			$this->db->where("t1.id", $id);
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	//check is exists sub reason or not
	public function isExistsSubReason($id = NULL){
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('resignation_sub_reasons t1');
			$this->db->where("t1.id", $id);
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	//Already Exists Reason title or not
	public function isExistsReasonTitle($title = NULL, $reason_id = NULL){
		$return_value = FALSE;
		if (isset($title) && !empty($title)) {
			$this->db->from('resignation_reasons t1');
			$this->db->where("t1.title", $title);
			if(isset($reason_id) && !empty($reason_id)){
				$this->db->where_not_in('t1.id', $reason_id);
			}
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	//Already Exists sub Reason title or not
	public function isExistsSubReasonTitle($title = NULL, $sub_reason_id = NULL, $reason_id = NULL){
		$return_value = FALSE;
		if (isset($title) && !empty($title)) {
			$this->db->from('resignation_sub_reasons t1');
			$this->db->where("t1.title", $title);
			if(isset($reason_id) && !empty($reason_id) && !isset($sub_reason_id) && empty($sub_reason_id)){
				$this->db->where('t1.resign_reason_id', $reason_id);
			}
			if(isset($sub_reason_id) && !empty($sub_reason_id)){
				$this->db->where_not_in('t1.id', $sub_reason_id);
				$this->db->where_not_in('t1.resign_reason_id', $reason_id);
			}
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			//$sql_query = $this->db->get();
			//print_r($this->db->last_query());exit;
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

    //Insert resignation reason
    public function post() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$title = trim($this->input->post("title"));

			$reason_data = array(
				"title" => $title,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->insert("resignation_reasons", $reason_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

    //Update Resignation Reason
	public function put() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
            $id = trim($this->input->post("reason_id"));
			$title = trim($this->input->post("title"));
            $reason_data = array(
				"title" => $title,
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
			);
            $this->db->where('id', $id);
			$this->db->update('resignation_reasons', $reason_data);
		}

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

    //Delete resignation reason
	function delete($id = NULL) {
		if (isset($id) && !empty($id)) {
			$current_user_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();

			$reason_data = array(
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$result_delete = $this->db->update('resignation_reasons', $reason_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	//Get sub reasons data
	public function get_sub_reasons($reason_id = NULL, $sub_reason_id = NULL){
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
        $this->db->where('t1.status', TRUE);
		if (isset($reason_id) && !empty($reason_id)) {
			$this->db->where('t1.resign_reason_id', $reason_id);
		}
		if(isset($sub_reason_id) && !empty($sub_reason_id)){
			$this->db->where('t1.id', $sub_reason_id);
		}
		$this->db->order_by("t1.id", "desc");
		$this->db->from('resignation_sub_reasons t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Insert resignation sub reason data
	public function sub_reason_post() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$title = trim($this->input->post("title"));
			$reason_id = trim($this->input->post("reason_id"));

			$sub_reason_data = array(
				"resign_reason_id" => $reason_id,
				"title" => $title,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->insert("resignation_sub_reasons", $sub_reason_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//Update Resignation sub Reason
	public function sub_reason_put() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
            $id = trim($this->input->post("sub_reason_id"));
			$resignation_reason_id = trim($this->input->post("resignation_reason_id"));
			$title = trim($this->input->post("title"));
            $sub_reason_data = array(
				"resign_reason_id" => $resignation_reason_id,
				"title" => $title,
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
			);
            $this->db->where('id', $id);
			$this->db->update('resignation_sub_reasons', $sub_reason_data);
		}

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

	//Delete resignation reason
	function sub_reason_delete($id = NULL) {
		if (isset($id) && !empty($id)) {
			$current_user_id = $this->current_user["uacc_id"];
			$this->db->trans_begin();

			$sub_reason_data = array(
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$result_delete = $this->db->update('resignation_sub_reasons', $sub_reason_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting resignation sub reason");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing resignation sub reason");
			return FALSE;
		}
	}
}