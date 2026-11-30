<?php

defined('BASEPATH') OR exit('No direct script access allowed');

error_reporting(E_ERROR | E_PARSE);

class Auth {

	public function __construct() {
		$this->CI = &get_instance();
		$this->CI->load->model('auth_m');

		$this->CI->load->model("administrative/email_temp_m");
		$this->CI->load->library('parser');

	}

	public function set_status_message($status_message = FALSE, $overwrite_existing = FALSE) {
		return $this->CI->auth_m->set_status_message($status_message, $overwrite_existing);
	}

	public function set_error_message($error_message, $overwrite_existing = FALSE) {
		return $this->CI->auth_m->set_error_message($error_message, $overwrite_existing);
	}

	public function get_messages($prefix_delimiter = FALSE, $suffix_delimiter = FALSE) {
		$messages = $this->get_messages_array($prefix_delimiter, $suffix_delimiter);
		return ($messages) ? $messages['status'] . $messages['errors'] : FALSE;
	}

	public function get_messages_array($prefix_delimiter = FALSE, $suffix_delimiter = FALSE) {
		$messages['status'] = $this->CI->auth_m->status_messages($prefix_delimiter, $suffix_delimiter);
		$messages['errors'] = $this->CI->auth_m->error_messages($prefix_delimiter, $suffix_delimiter);

		// Set a message type identifier to state whether they are either status, error or mixed messages.
		if (!empty($messages['status']) && empty($messages['errors'])) {
			$messages['type'] = 'status';
		} else if (empty($messages['status']) && !empty($messages['errors'])) {
			$messages['type'] = 'error';
		} else if (!empty($messages['status']) && !empty($messages['errors'])) {
			$messages['type'] = 'mixed';
		} else {
			$messages['type'] = FALSE;
		}
		// If message type is FALSE, no messages are set, so return FALSE.
		return ($messages['type']) ? $messages : FALSE;
	}

	public function clear_error_messages() {
		$this->CI->auth_m->error_messages = array();
		return TRUE;
	}

	public function clear_status_messages() {
		$this->CI->auth_m->status_messages = array();
		return TRUE;
	}

	public function clear_messages() {
		$this->CI->auth_m->status_messages = array();
		$this->CI->auth_m->error_messages = array();
		return TRUE;
	}

	public function insert_user($email, $username = FALSE, $password, $user_data, $group_id = FALSE, $activate = FALSE) {
		$user_id = $this->CI->auth_m->insert_user($email, $username, $password, $user_data, $group_id);

		if ($user_id) {
			// Check whether to auto activate the user.
			if ($activate) {
				// If an account activation time limit is set by the config file, retain activation token.
				$clear_token = TRUE;
				$this->CI->auth_m->activate_user($user_id, FALSE, FALSE, $clear_token);
			}

			$sql_select = array("uacc_id", "uacc_email", "uacc_username", "uacc_activation_token");
			$sql_where["uacc_id"] = $user_id;
			$this->CI->db->select($sql_select);
			$this->CI->db->where($sql_where);
			$user = $this->CI->db->get("user_accounts")->result_array();

			if (isset($user) && !empty($user) && count($user) > 0) {
				$user = $user[0];
			} else {
				$this->CI->auth_m->set_error_message('Unable to create account.');
				return FALSE;
			}

			$identity = $user['uacc_username'];
			$activation_token = $user["uacc_activation_token"];

// Prepare account activation email.
			// If the $activation_token is not empty, the account must be activated via email before the user can login.
			if (!empty($activation_token)) {
				$this->CI->auth_m->set_status_message('account_creation_successful');


			//Code comment of User account activation email when user created
				/*$email_setting = $this->CI->config->item("email");
				$email_to = $user["uacc_email"];
				$email_title = " - Account Activation";
				$user_data = array('user_data' => $user);

				$email_data = array();
				$email_var_data = array();
				$email_data["to"] = array($user["uacc_email"]);
				$email_data["cc"] = array(HR_EMAIL);

				$email_var_data["uacc_email"] = $user["uacc_email"];
				$email_var_data["activation_link"] = base_url() . 'home/set_new_password/' . $user_id . '/' . $activation_token;

				//$email_template = $this->CI->email_temp_m->index(5);
				$email_template = $this->CI->email_temp_m->index(NULL, "account_activation");
				$email_template = $email_template[0];
				$email_data["subject"] = $this->CI->parser->parse_string($email_template["emat_email_subject"], TRUE);
				$email_message_string = $this->CI->parser->parse_string($email_template["emat_email_message"], $email_var_data, TRUE);
				$email_data["message"] = $this->CI->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

				if (send_email_dynamic($email_data)) {
					$this->CI->auth_m->set_status_message('activation_email_successful');
					return $user_id;
				}

				$this->CI->auth_m->set_error_message('activation_email_unsuccessful');
				return FALSE;*/
			}
			$this->CI->auth_m->set_status_message('account_creation_successful');
			return $user_id;
		} else {
			$this->CI->auth_m->set_error_message('account_creation_unsuccessful');
			return FALSE;
		}
	}

	public function update_user($user_id, $user_data) {
		if ($this->CI->auth_m->update_user($user_id, $user_data)) {
			$this->CI->auth_m->set_status_message('update_successful');
			return TRUE;
		}

		$this->CI->auth_m->set_error_message('update_unsuccessful');
		return FALSE;
	}

	public function change_password($identity, $current_password, $new_password) {
		if ($this->CI->auth_m->change_password($identity, $current_password, $new_password)) {
			$this->CI->auth_m->set_status_message('password_change_successful');
			return TRUE;
		}
		$this->CI->auth_m->set_error_message('password_change_unsuccessful');
		return FALSE;
	}

	public function update_new_password($user_id, $new_password) {
		if ($this->CI->auth_m->update_new_password($user_id, $new_password)) {
			$this->CI->auth_m->set_status_message('password_set_successful');
			return TRUE;
		}
		$this->CI->auth_m->set_error_message('password_change_unsuccessful');
		return FALSE;
	}

	public function login($identity = FALSE, $password = FALSE, $remember_user = FALSE) {
		if ($this->CI->auth_m->login($identity, $password, $remember_user)) {
			$this->CI->auth_m->set_status_message('login_successful');
			return TRUE;
		}

		// If no specific error message has been set, set a generic error.
		if (!$this->CI->auth_m->error_messages()) {
			$this->CI->auth_m->set_error_message('login_unsuccessful');
		}

		return FALSE;
	}

	public function logout() {
		$this->CI->auth_m->logout();
		$this->CI->auth_m->set_status_message('logout_successful');
		return TRUE;
	}

	public function forgotten_password($identifier = NULL) {
		// Get users primary identity.
		if (!$identity = $this->CI->auth_m->get_primary_identity($identifier)) {
			$this->CI->auth_m->set_error_message('email_forgot_password_unsuccessful');
			return FALSE;
		}

		if ($this->CI->auth_m->forgotten_password($identity)) {
			// Get user information.
			$sql_select = array(
				"uacc_id",
				"uacc_email",
				"first_name",
				"last_name",
				"uacc_forgotten_password_token",
			);
			$sql_where[$this->CI->auth_m->db_settings['primary_identity_col']] = $identity;

			$this->CI->db->select($sql_select);
			$this->CI->db->where($sql_where);
			$user = $this->CI->db->get("user_accounts")->row();
			$user_id = $user->{"uacc_id"};
			$forgotten_password_token = $user->{"uacc_forgotten_password_token"};

			// Set email data.
			$email_to = $user->{"uacc_email"};
			$email_title = ' - Forgot Password Verification';

			$user_data = array(
				'user_id' => $user_id,
				'user_name' => $user->{"first_name"} . ' ' . $user->{"last_name"},
				'identity' => $identity,
				'forgotten_password_token' => $forgotten_password_token,
			);
			// $template = $this->CI->auth_m->email_settings["email_template_directory"] . $this->CI->auth_m->email_settings['email_template_forgot_password'];

			// if ($this->CI->auth_m->send_email($email_to, $email_title, $user_data, $template)) {
			// 	$this->CI->auth_m->set_status_message('email_forgot_password_successful');
			// 	return TRUE;
			// }

			$email_data = array();
			$email_var_data = array();
			$email_data["to"] = array($user->{"uacc_email"});

			$email_var_data["first_name"] = $user->{"first_name"};
			$email_var_data["last_name"] = $user->{"last_name"};
			$email_var_data["forgotten_password_token"] = base_url() . 'home/reset_forgotten_password/' . $user_id . '/' . $forgotten_password_token;

			//$email_template = $this->CI->email_temp_m->index(4);
			$email_template = $this->CI->email_temp_m->index(NULL, "forgot_password");
			$email_template = $email_template[0];
			$email_data["subject"] = $this->CI->parser->parse_string($email_template["emat_email_subject"], TRUE);
			$email_message_string = $this->CI->parser->parse_string($email_template["emat_email_message"], $email_var_data, TRUE);
			$email_data["message"] = $this->CI->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

			if (send_email_dynamic($email_data)) {
				$this->CI->auth_m->set_status_message('email_forgot_password_successful');
				return TRUE;
			}

		}
		$this->CI->auth_m->set_error_message('email_forgot_password_unsuccessful');
		return FALSE;
	}

	public function validate_forgotten_password($user_id, $token) {
		return $this->CI->auth_m->validate_forgotten_password_token($user_id, $token);
	}

	public function forgotten_password_complete($user_id, $forgot_password_token, $new_password = FALSE, $send_email = FALSE) {
		if ($this->CI->auth_m->validate_forgotten_password_token($user_id, $forgot_password_token)) {
			$this->CI->load->library('encryption');

			$hashed_new_password = $this->CI->encryption->encrypt($new_password);
			$sql_update = array(
				"uacc_password" => $hashed_new_password,
				"uacc_forgotten_password_token" => '',
				"uacc_forgotten_password_expire" => 0,
			);

			$sql_where = array(
				'uacc_id' => $user_id,
				'uacc_forgotten_password_token' => $forgot_password_token,
			);

			$this->CI->db->update("user_accounts", $sql_update, $sql_where);
			if ($this->CI->db->affected_rows() == 1) {
				$this->CI->auth_m->set_status_message('password_change_successful');
				return TRUE;
			}
			$this->CI->auth_m->set_error_message('password_change_unsuccessful');
			return FALSE;
		}

		$this->CI->auth_m->set_error_message('password_token_invalid');
		return FALSE;
	}

	public function activate_user($user_id, $activation_token = FALSE, $verify_token = TRUE) {
		if ($this->CI->auth_m->activate_user($user_id, $activation_token, $verify_token)) {
			$this->CI->auth_m->set_status_message('activate_successful');
			return TRUE;
		}

		$this->CI->auth_m->set_error_message('activate_unsuccessful');
		return FALSE;
	}

	public function is_logged_in() {
		return (bool) $this->CI->auth_m->session_data["logged_in"];
	}

	public function is_admin() {
		return (bool) $this->CI->auth_m->session_data["is_admin"];
	}

	public function is_ip_allowed() {
		//return (bool) $this->CI->auth_m->update_new_password($user_id, $new_password);
		return (bool) $this->CI->auth_m->ip_check();

	}

	/*Check if user verify profile*/
	public function is_user_profile_verified() {
		//return (bool) $this->CI->auth_m->update_new_password($user_id, $new_password);
		return (bool) $this->CI->auth_m->is_user_profile_verified();

	}
	/*End code*/

	public function in_group($groups = FALSE) {
		// Get users group and convert group name to lowercase for comparison.
		$user_group = array();

		if (!empty($this->CI->auth_m->session_data["group"]) && is_array($this->CI->auth_m->session_data["group"])) {
			$session_group = $this->CI->auth_m->session_data["group"];
			foreach ($session_group as $key => $value) {
				$user_group[intval($key)] = strtolower($value["ugrp_name"]);
			}
		} else {
			return FALSE;
		}

		// If multiple groups submitted as an array, loop through each.
		if (is_array($groups)) {
			foreach ($groups as $group) {
				foreach ($user_group as $master_key => $master_value) {
					if ((is_numeric($group) && intval($group) === intval($master_key)) ||
						strtolower($group) == strtolower($master_value)
					) {
						return TRUE;
					}
				}
			}
			return FALSE;
		}

		foreach ($user_group as $master_key => $master_value) {
			if ((is_numeric($groups) && intval($groups) === intval($master_key)) ||
				strtolower($groups) == strtolower($master_value)
			) {
				return TRUE;
			}
		}

		return FALSE;
	}

	public function is_privileged($privilege = FALSE, $right = FALSE) {
		// Get users privileges and convert names to lowercase for comparison.
		$this->CI->auth_m->is_privileged_value = FALSE;

		if ($privilege && $right) {
			if ($this->is_admin()) {
				return TRUE;
			}
			$user_privileges = $this->CI->auth_m->session_data['privileges'];
			// echo "<pre>";
			// echo "user privileges <br>";
			// print_r($user_privileges[69]);
			// echo "privilege <br>";
			// print_r($privilege);
			// echo "right <br>";
			// print_r($right);
			// exit;

			$this->CI->auth_m->is_privileged($privilege, $right, $user_privileges);
			if ($this->CI->auth_m->is_privileged_value) {
				return TRUE;
			} else {
				return FALSE;
			}
		}
		return FALSE;
	}

	public function get_user_identity() {
		return ($this->CI->auth_m->session_data["user_identifier"] !== FALSE) ?
		$this->CI->auth_m->session_data["user_identifier"] : FALSE;
	}

	public function get_user_by_id($user_id = FALSE) {
		if (!is_numeric($user_id)) {
			$user_id = ($this->get_user_id()) ? $this->get_user_id() : NULL;
		}
		$sql_where = array("uacc_id" => $user_id);
		$this->CI->db->where($sql_where);
		return $this->CI->db->get("user_accounts");
	}

	public function get_user_id() {
		return ($this->CI->auth_m->session_data["user_id"] !== FALSE) ? $this->CI->auth_m->session_data["user_id"] : FALSE;
	}

	public function get_all_user_detail($user_status_get = NULL, $user_suspend_get = NULL, $fetch_laid_off_users = FALSE) {
		return $this->CI->auth_m->get_all_user_detail($user_status_get, $user_suspend_get, $fetch_laid_off_users);
	}

	public function is_user_exits($user_id = NULL) {
		return $this->CI->auth_m->is_user_exits($user_id);
	}

	public function get_groups() {
		// Set any custom defined SQL statements.
		return $this->CI->auth_m->get_groups();
	}

	public function get_user_groups($user_id = NULL) {
		// Set any custom defined SQL statements.
		return $this->CI->auth_m->get_user_groups($user_id);
	}

	public function get_privilege($id = NULL) {
		return $this->CI->auth_m->get_privilege($id);
	}

	public function get_all_privileges() {
		return $this->CI->auth_m->get_all_privileges();
	}

	public function is_privilege_exits($id = NULL) {
		return $this->CI->auth_m->is_privilege_exits($id);
	}

	public function is_group_exits($id = NULL) {
		return $this->CI->auth_m->is_group_exits($id);
	}

	public function get_group_detail($id = NULL) {
		return $this->CI->auth_m->get_group_detail($id);
	}

	public function get_group_with_privilege_detail() {
		return $this->CI->auth_m->get_group_with_privilege_detail();
	}

	public function is_group_right_privileged($privilege_data = null, $upriv_id = null, $right = NULL) {
		$this->CI->auth_m->is_group_right_privileged_value = FALSE;
		$this->CI->auth_m->is_group_right_privileged($privilege_data, $upriv_id, $right);
		if ($this->CI->auth_m->is_group_right_privileged_value) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

}
