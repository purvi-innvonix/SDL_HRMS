<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->lang->load('message', 'english');
		// Get the current auth session, else get the default values
		$this->status_messages = array();
		$this->error_messages = array();
		$this->db_settings = $this->config->item("database");
		$this->security_settings = $this->config->item("security");
		$this->auth_settings = $this->config->item("settings");
		$this->email_settings = $this->config->item("email");
		$this->privilege_rights = $this->auth_settings['privilege_rights'];
		$this->load->vars($this->privilege_rights);
		$this->parent_child_privilege_value = array();
		$this->all_privilege_detail_value = array();
		$this->is_privileged_value = FALSE;
		$this->is_group_right_privileged_value = FALSE;

		if ($this->session->has_userdata($this->config->item('session_name')) &&
			$this->session->userdata($this->config->item('session_name')) !== FALSE &&
			$this->session->userdata($this->config->item('session_name')) !== NULL
		) {
			$this->session_data = $this->session->userdata($this->config->item('session_name'));
			if (isset($this->session_data) && !empty($this->session_data) && $this->session_data["logged_in"]) {
				if (!$this->update_session()) {
					$this->logout();
					redirect(base_url());
				}
				if(!$this->refresh_jwt_expiry()){
					$this->logout();
					redirect(base_url());
				}
			}
		} else {
			$this->session_data = $this->session->userdata($this->config->item('session_name'));
		}
	}

	public function set_error_message($error_message = FALSE, $overwrite_existing = FALSE) {
		return $this->set_message('error', $error_message, $overwrite_existing);
	}

	public function set_status_message($status_message = FALSE, $overwrite_existing = FALSE) {
		return $this->set_message('status', $status_message, $overwrite_existing);
	}

	private function set_message($message_type = FALSE, $message = FALSE, $overwrite_existing = FALSE) {
		if (in_array($message_type, array('status', 'error')) && $message) {

			if ($message_type == 'status') {
				// Check whether to overwrite existing messages.
				if ($overwrite_existing) {
					$this->status_messages = array();
				}

				// Check message is not already in array to avoid displaying duplicates.
				if (!in_array($message, $this->status_messages)) {
					$this->status_messages[] = $message;
				}
			}
			if ($message_type == 'error') {
				// Check whether to overwrite existing messages.
				if ($overwrite_existing) {
					$this->error_messages = array();
				}
				// Check message is not already in array to avoid displaying duplicates.
				if (!in_array($message, $this->error_messages)) {
					$this->error_messages[] = $message;
				}
			}
		}

		return $message;
	}

	private function get_messages($message_type = FALSE, $target_user = 'public', $prefix_delimiter = FALSE, $suffix_delimiter = FALSE) {
		if (in_array($message_type, array('status', 'error'))) {

			// Set message delimiters, by checking they do not exactly equal FALSE, we can allow NULL or empty '' delimiter values.
			if (!$prefix_delimiter) {
				$prefix_delimiter = ($message_type == 'status') ?
				$this->config->item('status_prefix') : $this->config->item('error_prefix');
			}
			if (!$suffix_delimiter) {
				$suffix_delimiter = ($message_type == 'status') ?
				$this->config->item('status_suffix') : $this->config->item('error_suffix');
			}

			// Get all messages for public users, or both public AND admin users.
			if ($message_type == 'status') {
				$messages = $this->status_messages;
			} else {
				$messages = $this->error_messages;
			}

			$statuses = FALSE;
			foreach ($messages as $message) {
				$message = ($this->lang->line($message)) ? $this->lang->line($message) : $message;
				$statuses .= $prefix_delimiter . $message . $suffix_delimiter;
			}

			return $statuses;
		}

		return FALSE;
	}

	public function status_messages($prefix_delimiter = FALSE, $suffix_delimiter = FALSE) {
		return $this->get_messages('status', $prefix_delimiter, $suffix_delimiter);
	}

	public function error_messages($prefix_delimiter = FALSE, $suffix_delimiter = FALSE) {
		return $this->get_messages('error', $prefix_delimiter, $suffix_delimiter);
	}

	public function insert_user($email, $username, $password, $custom_data = FALSE, $group_id = FALSE) {
		$this->load->library('encryption');
		// Check that an email address and password have been set.
		if (empty($email) || empty($password) || (empty($username) && in_array("uacc_username", $this->db_settings['identity_cols']))) {
			$this->set_error_message('account_creation_insufficient_data');
			return FALSE;
		}

		// Check email is unique.
		if (!$this->identity_available($email)) {
			$this->set_error_message('account_creation_duplicate_email');
			return FALSE;
		}
		// If username is the primary identity column, check it is unique.
		// If it isn't unique, auto incrementing the username (See next 'if' condition) cannot be used, as user must know their new username to login.
		if ($this->db_settings['primary_identity_col'] == "uacc_username" && !$this->identity_available($username)) {
			$this->set_error_message('account_creation_duplicate_username');
			return FALSE;
		}

		$ip_address = $this->input->ip_address();
		$hash_password = $this->encryption->encrypt($password);
		$activation_token = do_hash($email);
		$suspend_account = NULL;

		###+++++++++++++++++++++++++++++++++###
		// Start SQL transaction.
		$this->db->trans_start();

		// Main user account table.
		$sql_insert = array(
			'uacc_email' => $email,
			'uacc_username' => ($username) ? $username : '',
			'uacc_password' => $hash_password,
			'uacc_ip_address' => $ip_address,
			'uacc_date_last_login' => date('Y-m-d H:i:s'),
			'uacc_date_added' => date('Y-m-d H:i:s'),
			'uacc_updated_date' => date('Y-m-d H:i:s'),
			'uacc_activation_token' => $activation_token,
			'uacc_active' => 0,
			'uacc_suspend' => $suspend_account,
		);

		$this->db->insert("user_accounts", $sql_insert);

		###+++++++++++++++++++++++++++++++++###
		// Custom user data table(s).
		// Get newly created User Account id for join with custom user data table(s).
		$user_id = $this->db->insert_id();

		if ($user_id > 0) {
			$sql_insert = array();
			if (isset($group_id) && !empty($group_id) && is_array($group_id)) {
				foreach ($group_id as $key => $value) {
					$sql_insert[] = array(
						'ugrpu_uacc_fk' => $user_id,
						'ugrpu_ugrp_fk' => $value,
						'created_date' => $this->database_date_time(),
						'updated_date' => $this->database_date_time(),
					);
				}
			} else {
				$sql_insert[] = array(
					'ugrpu_uacc_fk' => $user_id,
					'ugrpu_ugrp_fk' => $this->config->item('default_group_id'),
					'created_date' => $this->database_date_time(),
					'updated_date' => $this->database_date_time(),
				);
			}
			$this->db->insert_batch('user_group_users', $sql_insert);
		}

		###+++++++++++++++++++++++++++++++++###
		// Complete SQL transaction.
		$this->db->trans_complete();

		return is_numeric($user_id) ? $user_id : FALSE;
	}

	public function update_user($user_id, $user_data) {
		if (!is_array($user_data) || empty($user_id)) {
			return FALSE;
		}

		// Check if users identity is being updated.
		// Loop through database identity columns to validate new identity is available.
		$identity_cols = $this->db_settings['identity_cols'];
		for ($i = 0; count($identity_cols) > $i; $i++) {
			// Check if identity column exists within $user_data keys.
			if (array_key_exists($identity_cols[$i], $user_data)) {
				// Get identity value from $user_data and check if identity is available.
				if (!$this->identity_available($user_data[$identity_cols[$i]], $user_id)) {
					// Identity already exists
					// Note: If using an identity other than email or username, this needs to be added to the language file.
					if ($identity_cols[$i] == "uacc_username") {
						$this->set_error_message('account_creation_duplicate_username');
					}
					if ($identity_cols[$i] == "uacc_email") {
						$this->set_error_message('account_creation_duplicate_email');
					}
					return FALSE;
				}
			}
		}

		###+++++++++++++++++++++++++++++++++###
		// Start SQL transaction.
		$this->db->trans_start();

		// Create an array of updatable columns.
		// Note: The global var $this->auth->tbl_col_user_account is not used as it prepend column names with the table name.

		$user_account_cols = array("uacc_group", "uacc_email", "uacc_username", "uacc_updated_date", "uacc_suspend", "uacc_active");

		$sql_update = array();
		foreach ($user_account_cols as $key => $column) {
			if (isset($user_data[$column])) {
				// If data is a new password, hash it.
				if ($column == $this->db_settings['primary_identity_col']) {
					$this->update_session_identifier($user_id, $user_data[$column], $column);
				}

				if ($column == "uacc_group") {
					$sql_insert = array();
					if (isset($user_data[$column]) && !empty($user_data[$column]) && is_array($user_data[$column]) && count($user_data[$column]) > 0) {
						foreach ($user_data[$column] as $key => $value) {
							$sql_insert[] = array(
								'ugrpu_uacc_fk' => $user_id,
								'ugrpu_ugrp_fk' => $value,
								'created_date' => $this->database_date_time(),
								'updated_date' => $this->database_date_time(),
							);
						}
						$this->db->delete('user_group_users', array('ugrpu_uacc_fk' => $user_id));
						$this->db->insert_batch('user_group_users', $sql_insert);
						$this->update_session_identifier($user_id, $user_data[$column], $column);
					}
				}
				if (!($column == "uacc_group")) {
					$sql_update[$column] = $user_data[$column];
				}
				unset($user_data[$column]);
			}
		}

		if (count($sql_update) > 0) {
			$sql_where = array("uacc_id" => $user_id);

			$this->db->update("user_accounts", $sql_update, $sql_where);
		}

		###+++++++++++++++++++++++++++++++++###
		// Complete SQL transaction.
		$this->db->trans_complete();

		return $this->db->trans_status();
	}

	public function change_password($identity, $current_password, $new_password) {
		// Verify current password matches
		if ($this->verify_password($identity, $current_password)) {
			// Remove 'Remember me' database sessions so all remembered instances have to re-login, whilst maintaining current login session
			$this->load->library('encryption');

			$hashed_new_password = $this->encryption->encrypt($new_password);
			$sql_update = array(
				"uacc_password" => $hashed_new_password,
			);

			$sql_where = array(
				$this->db_settings['primary_identity_col'] => $identity,
			);

			$this->db->update("user_accounts", $sql_update, $sql_where);
			return $this->db->affected_rows() == 1;
		}

		return FALSE;
	}

	public function update_new_password($user_id, $new_password) {

		// Remove 'Remember me' database sessions so all remembered instances have to re-login, whilst maintaining current login session
		$this->load->library('encryption');

		$hashed_new_password = $this->encryption->encrypt($new_password);
		$sql_update = array(
			"uacc_password" => $hashed_new_password,
		);

		$sql_where = array(
			'uacc_id' => $user_id,
		);

		$this->db->update("user_accounts", $sql_update, $sql_where);
		return $this->db->affected_rows() == 1;
	}

	public function verify_password($identity, $verify_password) {
		if (empty($identity) || empty($verify_password)) {
			return FALSE;
		}
		$this->load->library('encryption');
		$sql_select = array(
			'uacc_password',
		);

		$query = $this->db->select($sql_select)
			->where($this->db_settings['primary_identity_col'], $identity)
			->limit(1)
			->get("user_accounts");

		$result = $query->row();

		if ($query->num_rows() !== 1) {
			return FALSE;
		}
		$database_password = $this->encryption->decrypt($result->{"uacc_password"});

		return $database_password == $verify_password;
	}

	public function login($identity = FALSE, $password = FALSE, $remember_user = FALSE) {
		$this->load->library('encryption');
		if (empty($identity) || empty($password) || (!$identity = $this->get_primary_identity($identity))) {
			return FALSE;
		}

		// Check if login attempts are being counted.
		if ($this->security_settings['login_attempt_limit'] > 0) {
			// Check user has not exceeded login attempts.
			if ($this->login_attempts_exceeded($identity)) {
				$this->set_error_message('login_attempts_exceeded');
				return FALSE;
			}
		}

		$sql_select = array(
			$this->db_settings['primary_identity_col'],
			"uacc_id", "uacc_password", "uacc_activation_token", "uacc_active", "uacc_suspend",
			"uacc_date_last_login", "uacc_fail_login_attempts",
		);

		$sql_where = array($this->db_settings['primary_identity_col'] => $identity);

		$query = $this->db->select($sql_select)
			->where($sql_where)
			->get("user_accounts");

		###+++++++++++++++++++++++++++++++++###
		// User exists, now validate credentials.
		if ($query->num_rows() == 1) {
			$user = $query->row();

			// Check whether account has been activated.
			if ($user->{"uacc_active"} == 0) {
				$this->set_error_message('account_requires_activation');
				return FALSE;
			}

			// Check if account has been suspended.
			/* if ($user->{"uacc_suspend"} == 1) {
				$this->set_error_message('account_suspended');
				return FALSE;
			} */

			// Verify submitted password matches database.
			if (strval($this->encryption->decrypt($user->{"uacc_password"})) === strval($password)) {

				// Reset failed login attempts.
				if ($user->{"uacc_fail_login_attempts"} > 0) {
					$this->reset_login_attempts($identity);
				}
			

				// Set user login sessions.
				if ($this->set_login_sessions($user, TRUE, FALSE, $remember_user)) {
					/*
						                      // Set 'Remember me' cookie and database record if checked by user.
						                      if ($remember_user) {
						                      $this->remember_user($user->{$this->auth->database_config['user_acc']['columns']['id']});
						                      }
						                      // Else, ensure any existing 'Remember me' cookies are deleted.
						                      // This can occur if the user logs in via password, whilst already logged in via a "Remember me" cookie.
						                      else {
						                      $this->flexi_auth_lite_model->delete_remember_me_cookies();
						                      }
					*/
					
                  
					return TRUE;
				}
			} // Password does not match, log the failed login attempt if defined via the config file.
			else if ($this->security_settings['login_attempt_limit'] > 0) {
				$attempts = $user->{"uacc_fail_login_attempts"};
				// Increment failed login attempts.
				$this->increment_login_attempts($identity, $attempts);
			}
			
		}

		return FALSE;
	}

	// public function logout() {
	// 	$this->session->unset_userdata($this->config->item('session_name'));
	// 	if (isset($_COOKIE['autologin']) && $_COOKIE['autologin'] != '') {
	// 		delete_cookie("autologin");
	// 	}
	// 	$this->set_auth_defaults();
	// 	return TRUE;
	// }
	public function logout() {

		// Get user ID from session before destroying it
		$user_data = $this->session->userdata($this->config->item('session_name'));
		$user_id = isset($user_data['user_id']) ? $user_data['user_id'] : null;

		// Clear session data
		$this->session->unset_userdata($this->config->item('session_name'));

		// Clear auto-login cookie
		if (isset($_COOKIE['autologin']) && $_COOKIE['autologin'] != '') {
			delete_cookie("autologin");
			$_COOKIE['autologin'] = NULL;
		}
		delete_cookie("jwt_access_token");

		// Clear JWT access token and expiry from DB
		if ($user_id) {
			$this->db->where('uacc_id', $user_id);
			$this->db->update('user_accounts', [
				'remember_me_token' => null,
				'uacc_jwt_access_token' => null,
				'uacc_jwt_token_expiry' => null
			]);
		}
		// echo "<pre>";
		// print_r($this->db->last_query());
		// die;
		// Reset internal auth defaults (your custom function)
		$this->set_auth_defaults();

		return TRUE;
	}


	public function forgotten_password($identity) {
		if (empty($identity)) {
			return FALSE;
		}

		// Generate forgotten password token.
		$hash_token = do_hash($this->generate_token());

		// Set forgotten password token expiry time if defined by config file.
		if ($this->security_settings['expire_forgotten_password'] > 0) {
			$expire_time = (60 * $this->security_settings['expire_forgotten_password']); // 60 Secs * expire minutes.
			$this->db->set("uacc_forgotten_password_expire", $this->database_date_time($expire_time));
		}

		$this->db->set("uacc_forgotten_password_token", $hash_token)
			->where($this->db_settings['primary_identity_col'], $identity)
			->update("user_accounts");
		return $this->db->affected_rows() == 1;
	}

	public function validate_forgotten_password_token($user_id, $token) {
		// Confirm token is 40 characters long (length of sha1).
		if (!is_numeric($user_id) || !isset($token)) {
			return FALSE;
		}

		$sql_where = array(
			"uacc_id" => $user_id,
			"uacc_forgotten_password_token" => $token,
		);

		// Check Forgotten Password Token hasn't expired, defined via config file.
		if ($this->security_settings['expire_forgotten_password'] > 0) {
			$sql_where["uacc_forgotten_password_expire" . ' > '] = $this->database_date_time();
		}

		$this->db->where($sql_where);

		return $this->db->count_all_results("user_accounts") > 0;
	}

	public function activate_user($user_id, $activation_token = FALSE, $verify_token = TRUE, $clear_token = TRUE) {
		if ($activation_token) {
			// Confirm activation token is 40 characters long (length of sha1).
			if ($verify_token && strlen($activation_token) <= 10) {
				return FALSE;
			} // Verify that $activation_token matches database record.
			else if ($verify_token && strlen($activation_token) >= 10) {
				$sql_where = array(
					"uacc_id" => $user_id,
					'uacc_activation_token' => $activation_token,
				);

				$query = $this->db->where($sql_where)
					->get("user_accounts");

				if ($query->num_rows() !== 1) {
					return FALSE;
				}
			}
		}

		if ($clear_token) {
			$sql_update["uacc_activation_token"] = '';
		}
		$sql_update["uacc_active"] = 1;

		$this->db->update("user_accounts", $sql_update, array("uacc_id" => $user_id));

		return $this->db->affected_rows() == 1;
	}

	private function set_login_sessions($user, $logged_in_via_password = FALSE, $social_login = FALSE, $remember_user = FALSE) {
		$this->load->library('encryption');
        $this->load->helper('jwt_helper');
		if (!$user) {
			return FALSE;
		}

		$user_id = $user->{"uacc_id"};

		// Update users last login date.
		$this->update_last_login($user_id);

		$privilege_sources = $this->auth_settings['privilege_sources'];
		$group_privilege = array();
		$group_privilege1 = array();
		$user_privilege = array();
		$privileges = array();
		

		$session_data['user_id'] = (int) $user->{"uacc_id"};
		$session_data['user_identifier'] = (string) $user->{$this->db_settings['primary_identity_col']};
		$session_data['logged_in'] = (bool) TRUE;
		$session_data['is_admin'] = (bool) FALSE;
		$session_data['group'] = array();
		$group = $this->get_user_groups($user_id);

		$is_admin = (bool) FALSE;
		if (isset($group) && !empty($group) && count($group) > 0) {
			foreach ($group as $key => $value) {
				if (intval($value["ugrp_admin"]) === intval(1)) {
					$is_admin = (bool) TRUE;
				}
				$session_data['group'][$key] = array("ugrp_id" => $key, "ugrp_name" => $value["ugrp_name"], "ugrp_admin" => $value["ugrp_admin"]);
				//$group_privilege = $this->get_group_privilege($key);
				$group_privilege1[] = $key;
			}
		}
		if (isset($group_privilege1) && !empty($group_privilege1) && count($group_privilege1)) {
			$group_privilege = $this->get_group_privilege($group_privilege1);
		}
		// Set admin status to session.
		$session_data['is_admin'] = $is_admin;

		###+++++++++++++++++++++++++++++++++###
		// If 'group' privileges have been defined within the config 'privilege_sources'.
		if (in_array('group', $privilege_sources)) {
			$privileges += $group_privilege;
		}

		// If 'user' privileges have been defined within the config 'privilege_sources'.
		if (in_array('user', $privilege_sources)) {
			// Get user privileges.
			$privileges += $user_privilege;
		}
		// Set user privileges to session.
		$session_data['privileges'] = $privileges;

		###+++++++++++++++++++++++++++++++++###
		/*
	          echo '<pre>';
	          print_r($session_data);
	          exit;*/
		$this->session_data = $session_data;
		$this->session->set_userdata(array($this->config->item('session_name') => $this->session_data));
	
		// === JWT Token Generation Using Existing encode() === //
		
		$jwtData = new JWT();

		$key = getenv('JWT_SECRET_KEY'); // ideally from ENV
		$issuedAt = time();
		$expireAt = $issuedAt + getenv('JWT_EXPIRATION_TIME'); // 1 hour expiry

		$access_payload = [
			'user_id' => (int) $user->{"uacc_id"},
			'user_name' => (string) $user->{"uacc_email"},
		];

		$access_token = $jwtData->encode($access_payload, $key, 'HS256');
       
		// Save access token and expiry to user_accounts table
		$this->db->where('uacc_id', $session_data['user_id']);
		$this->db->update('user_accounts', [
			'uacc_jwt_access_token' => $access_token,	
			'uacc_jwt_token_expiry' => ($remember_user || (isset($_COOKIE['autologin']) && $_COOKIE['autologin'])) ? NULL :date('Y-m-d H:i:s', $expireAt) 
		]);
		
		return TRUE;
	}

	public function update_session_identifier($user_id, $identity, $column) {
		if ($user_id == $this->session_data["user_id"]) {

			if ($column == $this->db_settings['primary_identity_col']) {
				$this->session_data["user_identifier"] = $identity;
			}
			if ($column == "uacc_group") {

				$group = $this->get_user_groups($user_id);

				$is_admin = (bool) FALSE;
				if (isset($group) && !empty($group) && count($group) > 0) {
					foreach ($group as $key => $value) {
						if (intval($value["ugrp_admin"]) === intval(1)) {
							$is_admin = (bool) TRUE;
						}
						$this->session_data['group'][$key] = array("ugrp_id" => $key, "ugrp_name" => $value["ugrp_name"], "ugrp_admin" => $value["ugrp_admin"]);
					}
				}
				// Set admin status to session.
				$this->session_data['is_admin'] = $is_admin;
			}

			$this->session->set_userdata(array($this->config->item('session_name') => $this->session_data));
			return TRUE;
		}
		return FALSE;
	}

	private function update_session() {
		$current_session_data = $this->session->userdata($this->config->item('session_name'));
		if (isset($current_session_data) && !empty($current_session_data) && isset($current_session_data["logged_in"]) && $current_session_data["logged_in"]) {

			$sql_where = array("uacc_id" => $current_session_data["user_id"]);
			$query = $this->db->where($sql_where)->get("user_accounts");
			if ($query->num_rows() > 0) {
				$user = $query->row_array();

				if ($user["uacc_active"] == 0) {
					$this->set_error_message('account_requires_activation');
					return FALSE;
				}
				// Check if account has been suspended.
				/* if ($user["uacc_suspend"] == 1) {
					$this->set_error_message('account_suspended');
					return FALSE;
				} */

				$user_id = $user["uacc_id"];

				$privilege_sources = $this->auth_settings['privilege_sources'];
				$group_privilege = array();
				$group_privilege1 = array();
				$user_privilege = array();
				$privileges = array();

				$session_data['user_id'] = (int) $user["uacc_id"];
				$session_data['user_identifier'] = (string) $user[$this->db_settings['primary_identity_col']];
				$session_data['logged_in'] = (bool) TRUE;
				$session_data['is_admin'] = (bool) FALSE;
				$session_data['group'] = array();
				$group = $this->get_user_groups($user_id);

				$is_admin = (bool) FALSE;
				if (isset($group) && !empty($group) && count($group) > 0) {
					foreach ($group as $key => $value) {
						if (intval($value["ugrp_admin"]) === intval(1)) {
							$is_admin = (bool) TRUE;
						}
						$session_data['group'][$key] = array("ugrp_id" => $key, "ugrp_name" => $value["ugrp_name"], "ugrp_admin" => $value["ugrp_admin"]);
						//$group_privilege = $this->get_group_privilege($key);

						$group_privilege1[] = $key;
					}
				}
				if (count($group_privilege1)) {
					$group_privilege = $this->get_group_privilege($group_privilege1);
				}
				//print_r($group_privilege);
				// Set admin status to session.
				$session_data['is_admin'] = $is_admin;

				###+++++++++++++++++++++++++++++++++###
				// If 'group' privileges have been defined within the config 'privilege_sources'.
				if (in_array('group', $privilege_sources)) {
					$privileges += $group_privilege;
				}

				// If 'user' privileges have been defined within the config 'privilege_sources'.
				if (in_array('user', $privilege_sources)) {
					// Get user privileges.
					$privileges += $user_privilege;
				}

				// Set user privileges to session.
				$session_data['privileges'] = $privileges;

				$this->session_data = $session_data;
				$this->session->unset_userdata($this->config->item('session_name'));
				$this->load->vars(array("current_user" => $user));
				$this->session->set_userdata(array($this->config->item('session_name') => $this->session_data));
				return TRUE;
			}
		}
		return FALSE;
	}

	public function set_auth_defaults() {

		$session_data['user_id'] = (int) NULL;
		$session_data['username'] = (string) NULL;
		$session_data['email'] = (string) NULL;
		$session_data['logged_in'] = (bool) FALSE;
		$session_data['is_admin'] = (bool) FALSE;

		$this->session->set_userdata(array($this->config->item('session_name') => $session_data));
	}

	private function login_attempts_exceeded($identity) {
		if (empty($identity)) {
			return TRUE;
		}

		$sql_select = array(
			"uacc_fail_login_attempts",
			"uacc_date_fail_login_ban",
		);

		$query = $this->db->select($sql_select)
			->where($this->db_settings['primary_identity_col'], $identity)
			->get("user_accounts");

		if ($query->num_rows() == 1) {
			$user = $query->row();

			$attempts = $user->{'uacc_fail_login_attempts'};
			$failed_login_date = $user->{"uacc_date_fail_login_ban"};

			// Check if login attempts are acceptable.
			if ($attempts < $this->security_settings['login_attempt_limit']) {
				return FALSE;
			} // Login attempts exceed limit, now check if user has waited beyond time ban limit to attempt another login.
			else if ($this->database_date_time($this->security_settings['login_attempt_time_ban'], $failed_login_date, TRUE) < $this->database_date_time(FALSE, FALSE, TRUE)) {
				return FALSE;
			}
		}

		return TRUE;
	}

	private function reset_login_attempts($identity) {
		if (empty($identity)) {
			return FALSE;
		}

		$login_data = array(
			"uacc_fail_login_ip_address" => '',
			"uacc_fail_login_attempts" => 0,
			"uacc_date_fail_login_ban" => 0,
		);

		$this->db->update("user_accounts", $login_data, array($this->db_settings['primary_identity_col'] => $identity));

		return $this->db->affected_rows() == 1;
	}

	private function increment_login_attempts($identity, $attempts) {
		if (empty($identity) || !is_numeric($attempts)) {
			return FALSE;
		}

		$attempts++;
		$time_ban = 0;

		// Length of time ban in seconds.
		if ($attempts >= $this->security_settings['login_attempt_limit']) {
			// Set time ban message.
			$this->set_error_message('login_attempts_exceeded');

			$time_ban = $this->security_settings['login_attempt_time_ban'];

			// If failed attempts continue for more than 3 times the limit, increase the time ban by a factor of 2.
			if ($attempts >= ($this->security_settings['login_attempt_limit'] * 3)) {
				$time_ban = ($time_ban * 2);
			}

			// Set time ban as a date.
			$time_ban = $this->database_date_time($time_ban);
		}

		// Record users ip address to compare future login attempts.
		$login_data = array(
			"uacc_fail_login_ip_address" => $this->input->ip_address(),
			"uacc_fail_login_attempts" => $attempts,
			"uacc_date_fail_login_ban" => $time_ban,
		);

		$this->db->update("user_accounts", $login_data, array($this->db_settings['primary_identity_col'] => $identity));

		return $this->db->affected_rows() == 1;
	}

	public function update_last_login($user_id) {
		// Update user IP address and last login date.
		$login_data = array(
			"uacc_ip_address" => $this->input->ip_address(),
			"uacc_date_last_login" => $this->database_date_time(),
		);

		$this->db->update("user_accounts", $login_data, array("uacc_id" => $user_id));

		return $this->db->affected_rows() == 1;
	}

	public function database_date_time($apply_time = 0, $time = FALSE, $force_unix = FALSE) {
		// Get timestamp of either submitted time or current time.
		if ($time) {
			$time = (is_numeric($time) && strlen($time) == 10) ? $time : strtotime($time);
		} else {
			$time = time();
		}

		// Add or subtract any submitted apply time.
		$time += $apply_time;

		// If database time is set as UNIX via config file, or if a unix time has been requested.
		if ((is_numeric($this->db_settings['date_time']) && strlen($this->db_settings['date_time']) == 10) || $force_unix) {
			return $time;
		} else if (is_string($this->db_settings['date_time']) && strtotime($this->db_settings['date_time'])) {
			// MySQL datetime.
			return date('Y-m-d H:i:s', $time);
		} else {
			// Return time set via config file.
			return $this->db_settings['date_time'];
		}
	}

	public function identity_available($identity = FALSE, $user_id = FALSE) {
		if (empty($identity)) {
			return FALSE;
		}

		/*
			          // Try and get the $user_id from the users current session if not passed to function.
			          if (!is_numeric($user_id) && $this->session_data["user_id"]) {
			          $user_id = $this->session_data["user_id"];
			          }
		*/

		// If $user_id is set, remove user from query so their current identity values are not found during the duplicate identity check.
		if (is_numeric($user_id)) {
			$this->db->where("uacc_id" . ' != ', $user_id);
		}

		// Get identity columns.
		$identity_cols = $this->db_settings['identity_cols'];

		// Loop through identity columns to try and find any duplicates in any of the columns.
		$sql_where = '(';
		for ($i = 0; count($identity_cols) > $i; $i++) {
			$sql_where .= $identity_cols[$i] . ' = ' . $this->db->escape($identity) . ' OR ';
		}
		$sql_where = rtrim($sql_where, ' OR ') . ')';

		$this->db->where($sql_where, NULL, FALSE);

		return $this->db->count_all_results("user_accounts") == 0;
	}

	public function send_email($email_to = NULL, $email_title = NULL, $data = NULL, $template = NULL) {

		$this->load->library('email');

		if (empty($email_to) || empty($data) || empty($template) || !$this->email->load_custom_config()) {
			return FALSE;
		}

		$message = $this->load->view($template, $data, TRUE);
		$email_setting = $this->config->item("email");

		$preference = get_preference_setting();
		$SMTP_from_name = $preference['SMTP_from_name'];

		// $this->email->initialize(array('mailtype' => $email_setting['email_type']));
		// $this->email->set_newline("\r\n");
		// //$this->email->set_crlf("\r\n");
		// $this->email->from($email_setting['reply_email'], $SMTP_from_name);
		$this->email->to($email_to);
		$this->email->subject($email_title . " - " . $SMTP_from_name);
		$this->email->message($message);
		return $this->email->send();
	}

	public function get_primary_identity($identity) {
		if (empty($identity) || !is_string($identity)) {
			return FALSE;
		}

		$identity_cols = $this->db_settings['identity_cols'];

		// Loop through database identity columns.
		for ($i = 0; count($identity_cols) > $i; $i++) {
			$this->db->or_where($identity_cols[$i], $identity);
		}

		$query = $this->db->select($this->db_settings['primary_identity_col'])
			->get('user_accounts');

		// Return users primary identity.
		if ($query->num_rows() == 1) {
			return $query->row()->{$this->db_settings['primary_identity_col']};
		}
		return FALSE;
	}

	public function get_groups() {
		$return_data = array();
		$select_column = array("t1.ugrp_id", "t1.ugrp_name", "t1.ugrp_admin");
		$this->db->select($select_column);
		$this->db->from('user_groups t1');
		$this->db->where("t1.is_delete", FALSE);
		return $this->db->get()->result_array();
	}

	public function get_user_groups($user_id = NULL) {
		$return_data = array();
		if (isset($user_id) && !is_null($user_id)) {
			$select_column = array("t1.ugrp_id", "t1.ugrp_name", "t1.ugrp_admin");
			$this->db->select($select_column);
			$this->db->from('user_groups t1');
			$this->db->join('user_group_users t2', 't1.ugrp_id = t2.ugrpu_ugrp_fk', 'inner');
			$this->db->where("t2.ugrpu_uacc_fk", $user_id);
			$this->db->where("t1.is_delete", FALSE);
			$this->db->order_by('t1.ugrp_id', 'DESC');
			$result = $this->db->get();
			if ($result->num_rows() > 0) {
				$result = $result->result_array();
				foreach ($result as $key => $value) {
					$return_data[$value["ugrp_id"]] = array(
						"ugrp_id" => $value["ugrp_id"],
						"ugrp_name" => $value["ugrp_name"],
						"ugrp_admin" => $value["ugrp_admin"],
					);
				}
			}
		}
		return $return_data;
	}

	public function get_privilege($id = NULL) {
		$return_data = array();
		//$select_column = array("t1.upriv_title", "t1.ugrp_name", "t1.ugrp_admin");
		//$this->db->select($select_column);
		$this->db->from('user_privileges t1');
		if (isset($id) && !is_null($id)) {
			$this->db->where("t1.upriv_id", $id);
		}
		$this->db->where("t1.is_delete", FALSE);
		return $this->db->get()->result_array();
	}

	public function get_group_detail($id = NULL) {
		$return_data = array();
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_groups');
			$this->db->where("ugrp_id", $id);
			$this->db->where("is_delete", FALSE);
			$return_data = $this->db->get()->result_array();
		}
		return $return_data;
	}

	public function get_group_with_privilege_detail() {
		$return_data = array();

		$this->db->from('user_groups');
		$this->db->where("is_delete", FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$sql_result = $sql_query->result_array();
			foreach ($sql_result as $key => $value) {
				$value += array("privilege" => $this->get_group_privilege($value["ugrp_id"]));
				$return_data[] = $value;
			}
		}

		return $return_data;
	}

	public function add_child_to_parent($parent_id = null, &$total_data = null, $children_data = null) {
		if (isset($parent_id, $children_data, $total_data) && !empty($total_data) && !empty($parent_id) && !empty($children_data)) {
			foreach ($total_data as $key => $value) {
				if (intval($key) === intval($parent_id)) {
					$total_data[$key]["children"] += $children_data;
				} else {
					if (isset($total_data[$key]["children"]) && !empty($total_data[$key]["children"])) {
						$this->add_child_to_parent($parent_id, $total_data[$key]["children"], $children_data);
					}
				}
			}
		}
	}

	public function is_group_right_privileged($privilege_data = null, $upriv_id = null, $right = NULL) {
		if (isset($privilege_data, $upriv_id, $right) && !empty($privilege_data) && !empty($upriv_id)) {
			foreach ($privilege_data as $key => $value) {
				if (intval($key) === intval($upriv_id)) {
					if (isset($privilege_data[$key][$right]) && $privilege_data[$key][$right]) {
						$this->is_group_right_privileged_value = TRUE;
						return TRUE;
					} else {
						return FALSE;
					}
				} else {
					if (isset($privilege_data[$key]["children"]) && !empty($privilege_data[$key]["children"])) {
						$this->is_group_right_privileged($privilege_data[$key]["children"], $upriv_id, $right);
					}
				}
			}
		}
		return FALSE;
	}

	public function parent_child_privilege($privilege_id = NULL, $group_id = NULL) {
		$children_data = array();

		if (isset($privilege_id, $group_id) && !empty($privilege_id) && !empty($group_id)) {

			$sql_select = array("t1.upriv_id", "t1.upriv_name", "t1.upriv_title");
			$this->db->select($sql_select);
			$this->db->from('user_privileges t1');
			$this->db->where("t1.upriv_parent_id", $privilege_id);
			$this->db->where("t1.is_delete", FALSE);
			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				$query = $query->result_array();
				foreach ($query as $key => $value) {
					$temp_can_view = FALSE;
					$temp_can_add = FALSE;
					$temp_can_update = FALSE;
					$temp_can_delete = FALSE;

					$sql_select = array("max(t2.can_add) as can_add", "max(t2.can_update) as can_update", "max(t2.can_delete) as can_delete", "max(t2.can_view) as can_view");
					$this->db->select($sql_select);
					$this->db->from('user_groups t1');
					$this->db->join("user_privilege_groups t2", "t1.ugrp_id=t2.upriv_groups_ugrp_fk", "inner");
					$this->db->join("user_privileges t3", "t2.upriv_groups_upriv_fk=t3.upriv_id", "inner");
					$this->db->where_in("t1.ugrp_id", $group_id);
					$this->db->where("t3.upriv_id", $value["upriv_id"]);
					$this->db->where("t1.is_delete", FALSE);
					$this->db->where("t3.is_delete", FALSE);
					$this->db->group_by("t3.upriv_id");
					$sql_query = $this->db->get();

					if ($sql_query->num_rows() > 0) {
						$sql_query = $sql_query->row_array();
						$temp_can_view = boolval($sql_query["can_view"]);
						$temp_can_add = boolval($sql_query["can_add"]);
						$temp_can_update = boolval($sql_query["can_update"]);
						$temp_can_delete = boolval($sql_query["can_delete"]);
					}
					$children_data[$value["upriv_id"]] = array(
						"upriv_name" => $value["upriv_name"],
						"upriv_title" => $value["upriv_title"],
						$this->load->get_var("can_view") => $temp_can_view,
						$this->load->get_var("can_add") => $temp_can_add,
						$this->load->get_var("can_update") => $temp_can_update,
						$this->load->get_var("can_delete") => $temp_can_delete,
						"children" => array(),
					);
					$this->add_child_to_parent($privilege_id, $this->parent_child_privilege_value, $children_data);
					$this->parent_child_privilege($value["upriv_id"], $group_id);
				}
			}
		}
	}

	public function get_group_privilege($id = NULL) {
		$return_data = array();
		$this->parent_child_privilege_value = array();
		if (is_array($id)) {
			sort($id);
			//$id = implode(',', $id);
		}
		if (isset($id) && !is_null($id)) {
			$sql_select = array("t3.upriv_id", "t3.upriv_name", "t3.upriv_title", "max(t2.can_add) as can_add", "max(t2.can_update) as can_update", "max(t2.can_delete) as can_delete", "max(t2.can_view) as can_view");
			$this->db->select($sql_select);
			$this->db->from('user_groups t1');
			$this->db->join("user_privilege_groups t2", "t1.ugrp_id=t2.upriv_groups_ugrp_fk", "inner");
			$this->db->join("user_privileges t3", "t2.upriv_groups_upriv_fk=t3.upriv_id", "inner");
			$this->db->where_in("t1.ugrp_id", $id);
			$this->db->where("t1.is_delete", FALSE);
			$this->db->where("t3.is_delete", FALSE);
			$this->db->where("t3.upriv_parent_id", 0);
			$this->db->group_by("t3.upriv_id");
			$sql_query = $this->db->get();
			//print_r($this->db->last_query());
			if ($sql_query->num_rows() > 0) {
				$sql_query_result = $sql_query->result_array();
				if (isset($sql_query_result) && !empty($sql_query_result) && count($sql_query_result) > 0) {
					foreach ($sql_query_result as $key => $value) {
						$this->parent_child_privilege_value[$value["upriv_id"]] = array(
							"upriv_name" => $value["upriv_name"],
							"upriv_title" => $value["upriv_title"],
							$this->load->get_var("can_view") => boolval($value["can_view"]),
							$this->load->get_var("can_add") => boolval($value["can_add"]),
							$this->load->get_var("can_update") => boolval($value["can_update"]),
							$this->load->get_var("can_delete") => boolval($value["can_delete"]),
							"children" => array(),
						);
						$this->parent_child_privilege($value["upriv_id"], $id);
					}
				}
			}
		}
		return $this->parent_child_privilege_value;
	}

	public function get_group_privilege_old($id = NULL) {
		$return_data = array();
		if (isset($id) && !is_null($id)) {
			$sql_select = array("t3.upriv_id", "t3.upriv_name", "t3.upriv_title", "t2.can_add", "t2.can_update", "t2.can_delete", "t2.can_view");
			$this->db->select($sql_select);
			$this->db->from('user_groups t1');
			$this->db->join("user_privilege_groups t2", "t1.ugrp_id=t2.upriv_groups_ugrp_fk", "inner");
			$this->db->join("user_privileges t3", "t2.upriv_groups_upriv_fk=t3.upriv_id", "inner");
			$this->db->where("t1.ugrp_id", $id);
			$this->db->where("t1.is_delete", FALSE);
			$this->db->where("t3.is_delete", FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$sql_query_result = $sql_query->result_array();
				if (isset($sql_query_result) && !empty($sql_query_result) && count($sql_query_result) > 0) {
					foreach ($sql_query_result as $key => $value) {
						$return_data[$value["upriv_id"]] = array(
							"upriv_name" => $value["upriv_name"],
							"upriv_title" => $value["upriv_title"],
							$this->load->get_var("can_view") => boolval($value["can_view"]),
							$this->load->get_var("can_add") => boolval($value["can_add"]),
							$this->load->get_var("can_update") => boolval($value["can_update"]),
							$this->load->get_var("can_delete") => boolval($value["can_delete"]),
						);
					}
				}
			}
		}
		return $return_data;
	}

	public function get_all_parent_child_privilege($privilege_id = NULL) {

		if (isset($privilege_id) && !empty($privilege_id)) {

			$this->db->from('user_privileges');
			$this->db->where("is_delete", FALSE);
			$this->db->where("upriv_parent_id", $privilege_id);
			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				$query = $query->result_array();
				foreach ($query as $key => $value) {
					$value += array("children" => array());
					$children_data[$value["upriv_id"]] = $value;
					$this->add_child_to_parent($privilege_id, $this->all_privilege_detail_value, $children_data);
					$this->get_all_parent_child_privilege($value["upriv_id"]);
				}
			}
		}
	}

	public function get_all_privileges() {
		$return_data = array();
		$this->all_privilege_detail_value = array();

		$this->db->from('user_privileges');
		$this->db->where("is_delete", FALSE);
		$this->db->where("upriv_parent_id", 0);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$sql_query_result = $sql_query->result_array();
			foreach ($sql_query_result as $key => $value) {
				$value += array("children" => array());
				$this->all_privilege_detail_value[$value["upriv_id"]] = $value;
				$this->get_all_parent_child_privilege($value["upriv_id"]);
			}
		}

		return $this->all_privilege_detail_value;
	}

	public function is_privileged($privilege = FALSE, $right = FALSE, $user_privileges = FALSE) {
		if ($privilege && $right && $user_privileges) {
			if (!empty($user_privileges) && is_array($user_privileges)) {
				foreach ($user_privileges as $key => $value) {
					if ((is_numeric($privilege) && intval($privilege) === intval($key)) || strval(strtolower($privilege)) === strval(strtolower($value["upriv_name"]))) {
						if ((intval($right) === $this->load->get_var("can_view")) && $value[$this->load->get_var("can_view")]) {
							$this->is_privileged_value = TRUE;
							return;
						}
						if ((intval($right) === $this->load->get_var("can_add")) && $value[$this->load->get_var("can_add")]) {
							$this->is_privileged_value = TRUE;
							return;
						}
						if ((intval($right) === $this->load->get_var("can_update")) && $value[$this->load->get_var("can_update")]) {
							$this->is_privileged_value = TRUE;
							return;
						}
						if ((intval($right) === $this->load->get_var("can_delete")) && $value[$this->load->get_var("can_delete")]) {
							$this->is_privileged_value = TRUE;
							return;
						}
					} else {
						if (isset($value["children"]) && !empty($value["children"])) {
							$this->is_privileged($privilege, $right, $value["children"]);
						}
					}
				}
			}
		}
	}

	public function is_privilege_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_privileges');
			$this->db->where("upriv_id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function is_group_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('user_groups');
			$this->db->where("ugrp_id", $id);
			$this->db->where("is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function generate_token($length = 8) {
		$characters = '23456789BbCcDdFfGgHhJjKkMmNnPpQqRrSsTtVvWwXxYyZz';
		$count = mb_strlen($characters);

		for ($i = 0, $token = ''; $i < $length; $i++) {
			$index = rand(0, $count - 1);
			$token .= mb_substr($characters, $index, 1);
		}
		return $token;
	}

	public function get_all_user_detail($user_status_get = NULL, $user_suspend_get = NULL, $fetch_laid_off_users = FALSE) {

		$return_data = array();
		$sql_select = array("t1.*","t2.uacc_ext_join_date","t2.uacc_dob","t2.uacc_anniversary_dt","t2.uacc_ext_report_to_uacc_fk",	
		"t2.uacc_ext_salary_classes","t2.uacc_ext_join_status","t2.uacc_ext_designation_list",
			"t3.dept_id", "t3.dept_name",
			"t4.desg_id", "t4.desg_name","t4.updated_date","t5.current_experience","t2.uacc_ext_join_date",
		);
		$this->db->select($sql_select);
		$this->db->from("user_accounts t1");

		//$this->db->join('user_groups t2', 't1.uacc_group_fk = t2.ugrp_id', 'inner');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
		$this->db->join('user_account_view t5', 't1.uacc_id = t5.uacc_id', "inner join");

		/*chek user status Active or Inactive*/
		if (isset($user_status_get) || !is_null($user_status_get) || !empty($user_status_get) ) {
		  $this->db->where('t1.uacc_active',0);	
		}else{
			$this->db->where('t1.uacc_active',1);
		}

		/*check user suspend status Block or Unblock*/
		/* When fetching laid-off users, skip the suspend filter entirely so blocked
			(laid-off / final-goodbye) users are still returned. */
		if (isset($fetch_laid_off_users) && $fetch_laid_off_users === true) {
			/* no suspend condition, so blocked laid-off users are returned too */
		} else if (isset($user_suspend_get) || !is_null($user_suspend_get) || !empty($user_suspend_get)) {
			$this->db->group_start();
			$this->db->where('t1.uacc_suspend',1);
			$this->db->or_where('t1.uacc_suspend', NULL);
			$this->db->group_end();	
		}else{
			$this->db->where('t1.uacc_suspend',0);
		}

		/*Check for user is Active and Not block*/
		if(empty($user_status_get) && empty($user_suspend_get) && is_null($user_status_get) && is_null($user_suspend_get) && !(isset($fetch_laid_off_users) && $fetch_laid_off_users === true) ){
		
			$this->db->where('t1.uacc_active',1);
			$this->db->where('t1.uacc_suspend',0);
		}

		$this->db->where("t1.uacc_id <>", $this->auth->get_user_id());
		$this->db->order_by('t1.first_name', 'asc');
		$query_result = $this->db->get();

		if ($query_result->num_rows() > 0) {
			$query_result = $query_result->result_array();

			/* Bulk-load all user groups in a single query and index them by user id,
			   instead of running one get_user_groups() query per user (N+1). */
			$groups_map = array();
			$group_query = $this->db->select("t1.ugrp_id", "t1.ugrp_name", "t1.ugrp_admin", "t2.ugrpu_uacc_fk")
				->from('user_groups t1')
				->join('user_group_users t2', 't1.ugrp_id = t2.ugrpu_ugrp_fk', 'inner')
				->where("t1.is_delete", FALSE)
				->order_by('t1.ugrp_id', 'DESC')
				->get();
			if ($group_query->num_rows() > 0) {
				foreach ($group_query->result_array() as $group_value) {
					$groups_map[$group_value["ugrpu_uacc_fk"]][$group_value["ugrp_id"]] = array(
						"ugrp_id" => $group_value["ugrp_id"],
						"ugrp_name" => $group_value["ugrp_name"],
						"ugrp_admin" => $group_value["ugrp_admin"],
					);
				}
			}

			foreach ($query_result as $key => $value) {
				$return_data[] = array(
					"user_accounts" => $value,
					"uacc_group" => isset($groups_map[$value["uacc_id"]]) ? $groups_map[$value["uacc_id"]] : array(),
				);
			}
		}
		return $return_data;
	}

	function is_user_exits($user_id = NULL) {
		if (!isset($user_id) || is_null($user_id) || empty($user_id)) {
			return FALSE;
		}
		$this->db->where('uacc_id', intval($user_id));
		return $this->db->count_all_results('user_accounts') == 1;
	}

	/**
	* Check ip allow or not on every page
	*/
	function ip_check() {
		$is_success = FALSE;
		$result = array();
		
		//If admin then login	
		if($this->auth->is_admin()){
			$is_success = TRUE;
			return $is_success;
		}else if(allow_access_from_anyIP()){
			$is_success = TRUE;
			return $is_success;
		}else{
			if(isset($_POST['log_username']) && !empty($_POST['log_username'])){
				$username = $_POST['log_username'];
				$sql_select = array("t1.uacc_id");
				$this->db->select($sql_select);
				$this->db->or_where('t2.allow_to_access_from_any_ip', TRUE);
				$this->db->group_start();
				$this->db->where('t1.uacc_email', $username);
				$this->db->or_where('t1.uacc_username', $username);
				$this->db->group_end();
				$this->db->from('user_accounts t1');
				$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'LEFT');
				$sql_record = $this->db->get();
				if ($sql_record->num_rows() > 0) {
					$is_success = TRUE;
					return $is_success;
				}
			}
		}
		
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('IP_address', $_SERVER['REMOTE_ADDR']);
		$this->db->from('IP_address');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$is_success = TRUE;
		}
		return $is_success;
	}

	/*check if user verify profile*/
	function is_user_profile_verified() {
		$is_success = FALSE;
		$result = array();
		$session_user_record = $this->session->userdata('user_session');
		$session_user_id = $session_user_record['user_id'];
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('uacc_id', $session_user_id);
		$this->db->where('uacc_suspend', 0);
		//$this->db->where('is_verify_profile', 1);
		$this->db->from('user_accounts');

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$is_success = TRUE;
		}
		return $is_success;
	}


	/**
	 * Refresh JWT token expiry on user activity
	 * @return bool
	 */
	public function refresh_jwt_expiry() {
		$jwt_token = get_cookie('jwt_access_token');
		
		if (!$jwt_token) {
			return FALSE;
		}
		
		$user = $this->db->select('uacc_id, uacc_jwt_token_expiry')
						 ->where('uacc_jwt_access_token', $jwt_token)
						 ->get('user_accounts')
						 ->row();
		
		if (!$user) {
			return FALSE;
		}
		
		// If expiry is NULL, token never expires (remember_me)
		if ($user->uacc_jwt_token_expiry === NULL) {
			return TRUE;
		}
		
		$current_expiry = strtotime($user->uacc_jwt_token_expiry);
		$current_time = time();
		
		// Check if token has already expired
		if ($current_time > $current_expiry) {
			return FALSE;
		}
		
		// Get JWT expiration time and cast to integer
		$jwt_env_exp = getenv('JWT_EXPIRATION_TIME');
		$jwt_expiration = ($jwt_env_exp !== false) ? (int)$jwt_env_exp : (int)$this->config->item('sess_expiration');
		
		// $time_until_expiry = $current_expiry - $current_time;
		
		// // Refresh if less than 50% of time remaining (or minimum 10 seconds)
		// $refresh_threshold = max(10, $jwt_expiration * 0.5);
		
		// if ($time_until_expiry > $refresh_threshold) {
		// 	return TRUE;
		// }
		
		// Always refresh JWT on every page load (synchronized with session)
		$new_expiry = $current_time + $jwt_expiration;
		
		// Update database
		$this->db->where('uacc_id', $user->uacc_id);
		$this->db->update('user_accounts', [
			'uacc_jwt_token_expiry' => date('Y-m-d H:i:s', $new_expiry)
		]);
		
		// Update cookie
		$cookie = array(
			'name' => 'jwt_access_token',
			'value' => $jwt_token,
			'expire' => $jwt_expiration,
		);
		$this->input->set_cookie($cookie);
		
		return TRUE;
	}



}


