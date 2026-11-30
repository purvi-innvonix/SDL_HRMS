<?php

class MY_Email extends CI_Email {
	public function __construct($config = array()) {
		parent::__construct($config);
	}

	function load_custom_config() {
		$CI = &get_instance();
		$is_success = false;
		$sql_query = $CI->db->get("preferences");
		if ($sql_query->num_rows() > 0) {
			$sql_result = $sql_query->row_array();
			if (empty($sql_result['SMTP_Security']) || empty($sql_result['SMTP_Port']) ||
				empty($sql_result['SMTP_host']) || empty($sql_result['SMTP_username']) ||
				empty($sql_result['SMTP_password']) || empty($sql_result['SMTP_from_name'])
			) {
				return $is_success;
			}
		}

		try {

			$CI->email->clear(TRUE);
			$CI->email->set_newline("\r\n");
			//$CI->email->set_crlf("\r\n");
			$config['smtp_host'] = strval($sql_result['SMTP_host']);
			$config['smtp_user'] = strval($sql_result['SMTP_username']);
			$config['smtp_pass'] = strval($sql_result['SMTP_password']);
			$config['smtp_port'] = strval($sql_result['SMTP_Port']);
			$config['smtp_crypto'] = strtolower(strval($sql_result['SMTP_Security']));
			$CI->email->initialize($config);
			$CI->email->from($sql_result['smtp_reply_mail'], ucfirst($sql_result['SMTP_from_name']));
			$is_success = true;
		} catch (Exception $e) {
			//display custom message
			echo $e->errorMessage();
		}

		return $is_success;

	}
}