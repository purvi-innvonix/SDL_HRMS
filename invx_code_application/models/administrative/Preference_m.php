<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Preference_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_5";
		$this->cnt = $this->cnt_settings["cnt_12"]["child"]["cnt_12_5"];
		$this->child = $this->cnt["childs"];
	}

	function index($id = NULL) {

		$return_data = array();

		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('pref_is_active', TRUE);
		$this->db->where('pref_id', 1);
		$this->db->from('preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data['preferences'] = $sql_query->result_array();
		}

		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->from('IP_address');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data['IP_address'] = $sql_query->result_array();
		}

		return $return_data;
	}

	function organization($id = NULL) {

		$return_data = array();

		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('id', 1);
		$this->db->from('organization');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data['organization'] = $sql_query->row();
		}
		return $return_data;
	}

	function cron_setting($id = NULL) {

		$return_data = array();

		$sql_select = array("cron_code");
		$this->db->select($sql_select);
		$this->db->where('pref_is_active', TRUE);
		$this->db->where('pref_id', 1);
		$this->db->from('preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data['preferences'] = $sql_query->row();
		}
		return $return_data;
	}

	function put() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$pref_type = '';

		$pref_select = $this->input->post("pref_select");
		$pref_select = (isset($pref_select) && $pref_select != null ? $pref_select : false);

		$goal_setting_status = $this->input->post("goal_setting_status");
		$goal_setting_status = (isset($goal_setting_status) && $goal_setting_status != null ? $goal_setting_status : false);

		$seminar_link_status = $this->input->post("seminar_link_status");
		$seminar_link_status = (isset($seminar_link_status) && $seminar_link_status != null ? $seminar_link_status : false);
		$any_ip_allowed_access = $this->input->post("any_ip_allowed_access");
		$any_ip_allowed_access = (isset($any_ip_allowed_access) && $any_ip_allowed_access != null ? $any_ip_allowed_access : false);	

		$pref_type = $this->input->post("pref_type");
		$table_empty = FALSE;

		$this->db->select('*');
		$this->db->from('preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() <= 0) {
			$table_empty = TRUE;
		}

		if ($pref_type == "smtp") {
			$pref_data = array(
				'SMTP_from_name' => $this->input->post("SMTP_from_name"),
				'SMTP_username' => $this->input->post("SMTP_username"),
				'SMTP_password' => $this->input->post("SMTP_password"),
				'smtp_reply_mail' => $this->input->post("smtp_reply_mail"),
				'SMTP_Port' => $this->input->post("SMTP_Port"),
				'SMTP_host' => $this->input->post("SMTP_host"),
				'SMTP_Security' => $this->input->post("SMTP_Security"),
				'pref_updated_by' => $user_id,
				'pref_updated_date' => date("Y-m-d H:i:s"),
			);
		} else {
			$pref_data = array(
				'pref_select' => $pref_select,
				'pref_date' => $this->input->post("pref_date"),
				'average_month_hours' => $this->input->post("average_month_hours"),
				'average_day_hours' => $this->input->post("average_day_hours"),
				'average_halfday_hours' => $this->input->post("average_halfday_hours"),
				'miss_puch_days' => $this->input->post("miss_puch_days"),
				'forgot_card_days' => $this->input->post("forgot_card_days"),
				'miss_puch_requests' => $this->input->post("miss_puch_requests"),
				'forgot_card_requests' => $this->input->post("forgot_card_requests"),
				'pref_updated_by' => $user_id,
				'pref_updated_date' => date("Y-m-d H:i:s"),
				'quarter_year_limit' => $this->input->post("quarter_year_limit"),
				'performance_year_limit' => $this->input->post("performance_year_limit"),
				'leave_restrict_after_date' => $this->input->post("leave_restrict_after_date"),
				'leave_apply_current_gap' => $this->input->post("leave_apply_current_gap"),
				'timesheet_log_current_gap' => $this->input->post("timesheet_log_current_gap"),
				'goal_setting_status' => $goal_setting_status,
				'seminar_link_status' => $seminar_link_status,
				'any_ip_allowed_access' => $any_ip_allowed_access,
				'notice_period' => $this->input->post("notice_period"),
				'required_skill' => $this->input->post("required_skill"),
			);
		}

		if ($table_empty == TRUE) {
			$return_value = $this->db->insert("preferences", $pref_data);
		} else {
			$this->db->where('pref_id', 1);
			$return_value = $this->db->update("preferences", $pref_data);
		}

		return $return_value;
	}

	function cron_put() {

		$return_value = FALSE;
		$pref_data = array(
			'cron_code' => $this->input->post("cron_code"),
		);
		$this->db->where('pref_id', 1);
		$return_value = $this->db->update("preferences", $pref_data);
		return $return_value;
	}

	function organization_put($model_data = NULL) {

		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$pref_type = '';

		$organization_logo = null;
		$ceo_stamp_sign = null;
		$hr_stamp_sign = null;
		if (isset($model_data['organization_logo']) && !empty($model_data['organization_logo'])) {
			$organization_logo = $model_data['organization_logo']['file_name'];

			$this->db->select('organization_logo');
			$this->db->where('id', 1);
			$this->db->from('organization');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$organization_logo_old = $return_data[0]['organization_logo'];

				//return $organization_logo_old;

				if (isset($organization_logo_old) && !empty($organization_logo_old)) {
					//return "abc";
					if (file_exists(FCPATH . $this->config->item("salary_logo_path") . $organization_logo_old)) {
						unlink(FCPATH . $this->config->item("salary_logo_path") . $organization_logo_old);
					}
				}
			}
		}
		if (isset($model_data['ceo_stamp_sign']) && !empty($model_data['ceo_stamp_sign'])) {
			$ceo_stamp_sign = $model_data['ceo_stamp_sign']['file_name'];
			$this->db->select('ceo_stamp_sign');
			$this->db->where('id', 1);
			$this->db->from('organization');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$ceo_stamp_sign_old = $return_data[0]['ceo_stamp_sign'];
				if (isset($ceo_stamp_sign_old) && !empty($ceo_stamp_sign_old)) {
					//return "abc";
					if (file_exists(FCPATH . $this->config->item("salary_logo_path") . $ceo_stamp_sign_old)) {
						unlink(FCPATH . $this->config->item("salary_logo_path") . $ceo_stamp_sign_old);
					}
				}
			}
		}
		if (isset($model_data['hr_stamp_sign']) && !empty($model_data['hr_stamp_sign'])) {
			$hr_stamp_sign = $model_data['hr_stamp_sign']['file_name'];
			$this->db->select('hr_stamp_sign');
			$this->db->where('id', 1);
			$this->db->from('organization');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$hr_stamp_sign_old = $return_data[0]['hr_stamp_sign'];
				if (isset($hr_stamp_sign_old) && !empty($hr_stamp_sign_old)) {
					if (file_exists(FCPATH . $this->config->item("salary_logo_path") . $hr_stamp_sign_old)) {
						unlink(FCPATH . $this->config->item("salary_logo_path") . $hr_stamp_sign_old);
					}
				}
			}
		}

		$pref_data = array(
			'company_name' => $this->input->post("company_name"),
			'street_line_1' => $this->input->post("street_line_1"),
			'street_line_2' => $this->input->post("street_line_2"),
			'city' => $this->input->post("city"),
			'state' => $this->input->post("state"),
			'pin_code' => $this->input->post("pin_code"),
			'organization_website' => $this->input->post("organization_website"),
			'contact_number' => $this->input->post("contact_number"),
			'primary_email' => $this->input->post("primary_email"),
			'account_email' => $this->input->post("account_email"),
			'pan_card' => $this->input->post("pan_card"),
			'gst_number' => $this->input->post("gst_number"),
			'service_tax_number' => $this->input->post("service_tax_number"),
			'organization_bank_name' => $this->input->post("organization_bank_name"),
			'organization_bank_branch' => $this->input->post("organization_bank_branch"),
			'organization_account_number' => $this->input->post("organization_account_number"),
			'organization_ifsc_code' => $this->input->post("organization_ifsc_code"),
			'organization_swift_code' => $this->input->post("organization_swift_code"),
			'hr_email' => $this->input->post("hr_email"),
			'hr_name' => $this->input->post("hr_name"),
			'hr_designation' => $this->input->post("hr_designation"),
			'hr_contact_no' => $this->input->post("hr_contact_no"),
		);

		if (isset($organization_logo) && !empty($organization_logo)) {
			$pref_data['organization_logo'] = $organization_logo;
		}
		if (isset($ceo_stamp_sign) && !empty($ceo_stamp_sign)) {
			$pref_data['ceo_stamp_sign'] = $ceo_stamp_sign;
		}
		if (isset($hr_stamp_sign) && !empty($hr_stamp_sign)) {
			$pref_data['hr_stamp_sign'] = $hr_stamp_sign;
		}

		//return $pref_data;

		$return_value = $this->db->update("organization", $pref_data);

		return $return_value;
	}

	function leave_manage($id = NULL){ /* Get All leave data */
		$return_data = array();
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->from('leave_preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function punch_machine(){ /* Get All punch machine data */
		$return_data = array();
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->from('punch_machine_tokens');
		$sql_query = $this->db->get();
		
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();			
		}
		return $return_data;
	}
	
	function leave_put(){ /* Update Leave Data */
		$return_data = FALSE;
		$user_id = $this->current_user["uacc_id"];
		try {
			$this->db->trans_begin();
			if(isset($_POST) && !empty($_POST)){
				$leaveCount = count($_POST['paid_leave_before']);

				for ($i= 0; $i < $leaveCount; $i++) {
					$leaveId = $i + 1;
					$leaveDataArry[] = array(
						'id' => $leaveId,
						'paid_leave_before' => $_POST['paid_leave_before'][$i],
						'paid_leave_after' => $_POST['paid_leave_after'][$i],
						'sick_leave_before' => $_POST['sick_leave_before'][$i],
						'sick_leave_after' => $_POST['sick_leave_after'][$i],
						'created_by' => $user_id,
						'updated_by' => $user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
				}

				if($leaveDataArry){
					$this->db->update_batch('leave_preferences',$leaveDataArry, 'id');
				}

				$pref_data = array(
					'birthday_leave' => $this->input->post("birthday_leave"),
					'anniversary_leave' => $this->input->post("anniversary_leave"),
				);

				if($pref_data){
					$this->db->update("preferences", $pref_data);
				}

			}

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
		return $return_data;
	}

	function put_aws_bucket(){
		$return_data = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		try {
			$this->db->trans_begin();

			$update_aws_data = array(
				'access_key' => $this->input->post("access_key"),
				'secret_key' => $this->input->post("secret_key"),
				'bucket_name' => $this->input->post("bucket_name"),
				'region' => $this->input->post("region"),
				'pref_updated_by' => $user_id,
				'pref_updated_date' => date("Y-m-d H:i:s"),
			);
			$this->db->where('pref_id', 1);
			$this->db->update("preferences", $update_aws_data);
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
		return $return_data;
	}

	function delete($ip = NULL) {
		$return_value = FALSE;

		if (isset($ip) && !is_null($ip)) {
			$this->db->trans_begin();

			$this->db->where('IP_address', $ip);
			$this->db->delete('IP_address');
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

	function add_ip($ip = NULL) {
		$return_value = FALSE;

		if (isset($ip) && !is_null($ip)) {
			$this->db->trans_begin();

			$this->db->select('*');
			$this->db->where('IP_address', $ip);
			$this->db->from('IP_address');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				return FALSE;
			}

			$arrayName = array('IP_address' => $ip);
			$this->db->insert('IP_address', $arrayName);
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

	//Get cost setting data
	function getCostSetting($date=NULL){
		$return_data = array();
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('is_delete', FALSE);
		$this->db->from('cost_settings');
		if(isset($date) && !empty($date)){
			$date = date("Y-m-d", strtotime($date));
			$this->db->where('date', $date);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Save cost setting data
	function putCostSetting(){
		$return_value = FALSE;
		$current_user_id = $this->current_user["uacc_id"];
		// $usd_exchange_rate = trim($this->input->post("usd_exchange_rate"));
		$expense_per_head = trim($this->input->post("expense_per_head"));
		$get_date = $this->input->post("cost_month");
		$new_date = "01-".$get_date;
		$date = date("Y-m-d", strtotime($new_date));
		$returnResponse = $this->getCostSetting($date);

		try {
			$this->db->trans_begin();

			//Update data
			if($returnResponse){
				$costData = array(
					// "usd_exchange_rate" => $usd_exchange_rate,
					"expense_per_head" => $expense_per_head,
					"date" => $date,
					"updated_by" => $current_user_id,
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where('date', $date);
				$this->db->update('cost_settings', $costData);
			}else{
				//Insert data
				$costData = array(
					// "usd_exchange_rate" => $usd_exchange_rate,
					"expense_per_head" => $expense_per_head,
					"date" => $date,
					"created_by" => $current_user_id,
					"updated_by" => $current_user_id,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("cost_settings", $costData);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		}catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	function pms_setting_put(){
		$return_value = FALSE;
		$current_user_id = $this->current_user["uacc_id"];
		$max_deviation = trim($this->input->post("max_deviation"));
		$logged_hrs_days = trim($this->input->post("logged_hrs_days"));
		$deviation_0_to_5 = trim($this->input->post("deviation_0_to_5"));
		$deviation_5_to_10 = trim($this->input->post("deviation_5_to_10"));
		$devation_more_then_10 = trim($this->input->post("devation_more_then_10"));
		$allow_pms_leave_deduction = trim($this->input->post("allow_pms_leave_deduction"));
		$margin_up_to_thirty = trim($this->input->post("margin_up_to_thirty"));
		$margin_up_to_twenty = trim($this->input->post("margin_up_to_twenty"));
		$margin_up_to_ten = trim($this->input->post("margin_up_to_ten"));
		$margin_over = 100;

		try {
			$this->db->trans_begin();

			//Update data
			$pms_data = array(
				"max_deviation" => $max_deviation,
				"logged_hrs_days" => $logged_hrs_days,
				"deviation_0_to_5" => $deviation_0_to_5,
				"deviation_5_to_10" => $deviation_5_to_10,
				"devation_more_then_10" => $devation_more_then_10,
				"pref_updated_by" => $current_user_id,
				"allow_pms_leave_deduction" => $allow_pms_leave_deduction,
				"margin_up_to_thirty" => $margin_up_to_thirty,
				"margin_up_to_twenty" => $margin_up_to_twenty,
				"margin_up_to_ten" => $margin_up_to_ten,
				"margin_over" => $margin_over,
				"pref_updated_date" => date("Y-m-d H:i:s"),
			);

				$this->db->where('pref_id', 1);
				$this->db->update('preferences', $pms_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		}catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	function pms_data($id = NULL) {

		$return_data = array();

		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('pref_is_active', TRUE);
		$this->db->where('pref_id', 1);
		$this->db->from('preferences');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}


}
