<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Letter_type_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_9_5";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_9"]['childs'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('letter_types');
			$this->db->where("status", TRUE);
			$this->db->where("is_delete", FALSE);
			$this->db->where("id", $id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function is_exits_title(){
		$return_data = FALSE;
		$title = trim($this->input->post("title"));
		$letter_type_key = trim($this->input->post("letter_type_key"));
		if($title && $letter_type_key){
			$this->db->from('letter_types');
			$this->db->where("status", TRUE);
			$this->db->where("is_delete", FALSE);
			if(isset($title) && !empty($title)){
				$this->db->where("title", $title);
			}
			if(isset($letter_type_key) && !empty($letter_type_key)){
				$this->db->where("letter_type_key", $letter_type_key);
			}
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_data;
	}
	
	function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !empty($id)) {
			$this->db->where('t1.id', $id);
		}
		$this->db->from('letter_types t1');
		$this->db->order_by("t1.title", "ASC");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post() {
		$return_value = FALSE;
		try {
			$is_admin = $this->auth->is_admin();
			$user_id = $this->current_user["uacc_id"];
			$title = trim($this->input->post("title"));
			$front_end_text = trim($this->input->post("front_end_text"));
			$letter_type_key = trim($this->input->post("letter_type_key"));

			$this->db->trans_begin();

			$letter_data = array(
				'title' => $title,
				'front_end_text' => $front_end_text,
				'letter_type_key' => $letter_type_key,
				'status' => TRUE,
				'created_by' => $user_id,
				'updated_by' => $user_id,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				'is_delete' => FALSE,
			);
			$this->db->insert("letter_types", $letter_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		try {
			if($id){
				$is_admin = $this->auth->is_admin();
				$user_id = $this->current_user["uacc_id"];
				$title = trim($this->input->post("title"));
				$front_end_text = trim($this->input->post("front_end_text"));

				$this->db->trans_begin();

				$letter_data = array(
					'title' => $title,
					'front_end_text' => $front_end_text,
					'updated_by' => $user_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);

				$this->db->where('id', $id);
				$return_value = $this->db->update("letter_types", $letter_data);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into inserting data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !empty($id)) {
			$this->db->trans_begin();

			$letter_data = array(
				'updated_by' => $user_id,
				'updated_date' => date("Y-m-d H:i:s"),
				'is_delete' => TRUE,
			);

			$this->db->where('id', $id);
			$this->db->update('letter_types', $letter_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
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
