<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
	}

	function update_basic_detail($id = NULL) {
		if (isset($id) && intval($id)) {
			$user_id = intval($id);

			$user_data = array(
				'uacc_group' => $_POST["user_group"],
				'uacc_username' => ((isset($_POST['uacc_username']) && !is_null($_POST['uacc_username'])) ? $_POST['uacc_username'] : ''),
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($this->auth->update_user($user_id, $user_data)) {
				$user_data = array(
					'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? $_POST['first_name'] : NULL),
					'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? $_POST['last_name'] : NULL),
					"uacc_updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where("uacc_id", $user_id);
				if ($this->db->update("user_accounts", $user_data)) {
					return TRUE;
				} else {
					$this->auth->set_error_message("Server encounter an error");
					return FALSE;
				}
			}
		} else {
			$this->auth->set_error_message("User identity not found");
			return false;
		}
	}

}
