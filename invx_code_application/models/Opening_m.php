<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Opening_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_4";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function post() {
		$temp_car_is_open = $this->input->post("car_is_open");
		$car_is_open = ((isset($temp_car_is_open) && boolval($temp_car_is_open)) ? TRUE : FALSE);
		$user_data = array(
			'car_name' => $_POST["car_name"],
			'car_desc' => $_POST['car_desc'],
			'no_of_opening' => $_POST['no_of_opening'],
			"car_is_open" => $car_is_open,
			"is_delete" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"created_by" => $this->current_user["uacc_id"],
		);
		if ($this->db->insert("user_career", $user_data)) {
			$this->auth->set_status_message("Opening has been inserted");
			return TRUE;
		} else {
			$this->auth->set_error_message("Error into inseting Opening");
			return FALSE;
		}
	}

	function put_career($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$temp_car_is_open = $this->input->post("car_is_open");
			$car_is_open = ((isset($temp_car_is_open) && boolval($temp_car_is_open)) ? TRUE : FALSE);
			$user_data = array(
				'car_name' => $_POST["car_name"],
				'car_desc' => $_POST['car_desc'],
				'no_of_opening' => $_POST['no_of_opening'],
				"car_is_open" => $car_is_open,
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where('car_id', $id);
			$this->db->update('user_career', $user_data);
			if ($this->db->affected_rows() == 1) {
				$this->auth->set_status_message("Opening has been updated");
				return TRUE;
			} else {
				$this->auth->set_error_message("Error into updateing Opening");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing Opening");
			return FALSE;
		}
	}

	function delete_career($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
				"is_delete" => TRUE,
			);
			$this->db->where('car_id', $id);
			$this->db->update('user_career', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removing Opening");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Opening has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing Opening");
			return FALSE;
		}
	}

	public function get_all_career() {
		$return_data = array();

		$this->db->from('user_career');
		$this->db->where("is_delete", FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_career_profile($id = NULL) {
		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_select = array("*");
			$this->db->select($sql_select);
			$this->db->from('user_career');
			$this->db->where('car_id', $id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$return_data = $return_data[0];
			}
		}
		return $return_data;
	}

	public function is_career_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_career');
			$this->db->where("car_id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

}
