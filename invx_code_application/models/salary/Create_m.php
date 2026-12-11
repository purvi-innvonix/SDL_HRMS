<?php

defined('BASEPATH') OR die('No direct script access allowed');

class Create_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_1";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_1"];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
		$this->load->helper('project');
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('salary_master');
			$this->db->where("id", $id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function get_users() {
		$sql_select = array("uacc_id", "concat(first_name,' ',last_name) as Employeename");
		$this->db->select($sql_select);
		$this->db->from('user_accounts');
		$this->db->where('uacc_active', 1);
		$result = $this->db->get()->result_array();
		//var_dump($result);exit;
		return $result;
	}

	public function get_list($id = NULL, $where_in = array()) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.uacc_id as leav_apply_by_id", "t2.first_name as leav_apply_by_first_name", "t2.last_name as leav_apply_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.leav_is_delete', FALSE);
		$this->db->where('t2.uacc_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.leav_id', $id);
		}
		if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
			foreach ($where_in as $key => $value) {
				$this->db->where($value["key"], $value["value"]);
			}
		}
		$this->db->from('leave_master t1');
		$this->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function get_pending_leavs_bymonth($generate_m = NULL, $generate_y = NULL) {

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $generate_m . "/" . $generate_y);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$list = $this->config->item("app_settings_7");
		$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

		$sql_select = array("t1.*", "t2.uacc_id", "t2.uacc_active");
		$where = '(((year(t1.leav_start_date) <= ' . $generate_y . ' and month(t1.leav_start_date) <= ' . $generate_m . ') AND (year(t1.leav_end_date) >= ' . $generate_y . ' and month(t1.leav_end_date) >= ' . $generate_m . ')))';
		$this->db->where($where);
		$this->db->where('t1.leav_is_delete', FALSE);
		$this->db->where('t1.leav_status', $list[$pending_key]['key']);
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->from('leave_master t1');
		$this->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		}
		return FALSE;
	}

	public function get_pending_forgot_misspunch_request_bymonth($generate_m = NULL, $generate_y = NULL, $type = NULL) {

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $generate_m . "/" . $generate_y);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$this->db->select("t1.id", "t2.uacc_active");
		$this->db->where('month(t1.date)', $generate_m);
		$this->db->where('year(t1.date)', $generate_y);
		if (isset($type) && !empty($type)) {
			$this->db->where('t1.type', $type);
		}
		$this->db->where('t1.status', FALSE);
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
		$this->db->from('inout_forgot_mispunch t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		}
		//return $this->db->last_query();
		return FALSE;
	}

	public function get_pending_time_track_request_bymonth($generate_m = NULL, $generate_y = NULL) {

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $generate_m . "/" . $generate_y);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$this->db->select("t1.id", "t2.uacc_active");
		$this->db->where('month(t1.date)', $generate_m);
		$this->db->where('year(t1.date)', $generate_y);
		$this->db->where('t1.is_deleted', 0);
	
		$this->db->group_start()
             ->where("t1.status", 0)
             ->or_where("t1.status IS NULL", null, false)
             ->group_end();
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
		$this->db->from('add_user_hours t1');
		$sql_query = $this->db->get();

		if ($sql_query->num_rows() > 0) {
			return TRUE;
		}
		return FALSE;
	}

	public function lock_tds($year = NULL, $month = NULL) {
		$month = date("m", strtotime($month));

		$this->db->where('tds_year', $year);
		$this->db->where('tds_month', $month);
		$query = $this->db->get('tds_locked');
		
		if ($query->num_rows() > 0) {
			return TRUE;
		}
		return FALSE;
	}

	public function check_existing_salary($generate_m = NULL, $generate_y = NULL) {

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $generate_m . "/" . $generate_y);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$list = $this->config->item("app_settings_7");
		$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

		$this->db->select('id');
		$this->db->where('salm_month_id', $generate_m);
		$this->db->where('salm_year_id', $generate_y);
		$this->db->from('salary_master');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		}
		return FALSE;
	}

	public function generate_salary() {

		$pending_status = $this->get_pending_leavs_bymonth($this->input->post("req_month"), $this->input->post("req_year"));
		if ($pending_status) {
			$this->auth->set_error_message("Update pending leaves before generate " . $this->input->post("req_month") . " month salary");
			return FALSE;
		}

		$forgot_pending_status = $this->get_pending_forgot_misspunch_request_bymonth($this->input->post("req_month"), $this->input->post("req_year"), '1');
		if ($forgot_pending_status) {
			$this->auth->set_error_message("Update pending forgot card request before generate " . $this->input->post("req_month") . " month salary");
			return FALSE;
		}

		$misspunch_pending_status = $this->get_pending_forgot_misspunch_request_bymonth($this->input->post("req_month"), $this->input->post("req_year"), '2');
		if ($misspunch_pending_status) {
			$this->auth->set_error_message("Update pending miss punch request before generate " . $this->input->post("req_month") . " month salary");
			return FALSE;
		}

		$approve_time_track_status = $this->get_pending_time_track_request_bymonth($this->input->post("req_month"), $this->input->post("req_year"));
		if($approve_time_track_status) {
			$this->auth->set_error_message("Update pending time track request before generate " . $this->input->post("req_month") . " month salary");
			return FALSE;
		}
		$tds_locked_status = $this->lock_tds($this->input->post("req_year"), $this->input->post("req_month"));
		if(!$tds_locked_status) {
			$this->auth->set_error_message("Please lock TDS for the " . $this->input->post("req_month") . "  month before generating the salary.");
			return FALSE;
		}
		$return_value = true;
		$get_user_active_list = get_user_active_list();
		$get_preference_setting = get_preference_setting();

		if (isset($get_user_active_list) && !empty($get_user_active_list) && count($get_user_active_list) > 0) {

			$user_documents_path = $this->config->item("user_documents_path");
			$email_setting = $this->config->item("email");
			$app_settings_7 = $this->config->item("app_settings_7");
			$app_settings_8 = $this->config->item("app_settings_8");
			$app_settings_9 = $this->config->item("app_settings_9");
			$req_month = $this->input->post("req_month");
			$req_year = $this->input->post("req_year");

			$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $this->input->post("req_month") . "/" . $this->input->post("req_year"));
			$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
			$generate_end_date = new Datetime($generate_start_date->format("Y-m-t") . " 23:59:59");
			$generate_m = $generate_start_date->format("m");
			$generate_y = $generate_start_date->format("Y");

			$generate_prev_month = new DateTime($generate_start_date->format("Y-m-d H:i:s"));
			$generate_prev_month->sub(new DateInterval('P1M'));
			$generate_prev_month_d = $generate_prev_month->format("d");
			$generate_prev_month_m = $generate_prev_month->format("m");
			$generate_prev_month_y = $generate_prev_month->format("Y");

			$req_next_year_dt = new DateTime($generate_start_date->format("Y-m-d H:i:s"));
			$req_next_year_dt->add(new DateInterval('P1Y'));
			$req_next_d = $req_next_year_dt->format("d");
			$req_next_m = $req_next_year_dt->format("m");
			$req_next_y = $req_next_year_dt->format("Y");

			$req_prev_year_dt = new DateTime($generate_start_date->format("Y-m-d H:i:s"));
			$req_prev_year_dt->sub(new DateInterval('P1Y'));
			$req_prev_d = $req_prev_year_dt->format("d");
			$req_prev_m = $req_prev_year_dt->format("m");
			$req_prev_y = $req_prev_year_dt->format("Y");

			$less_hour_leave_count = array();
			$startFinancialYear = $endFinancialYear = NULL;

			$getFinancialYear = getFinancialYear($generate_m, $generate_y);
			if($getFinancialYear){
				$startFinancialYear = intval($getFinancialYear['start_year']);
				$endFinancialYear = intval($getFinancialYear['end_year']);
			}

			/*get avg hour start dhrumi 01-05-18*/

			$get_time_by_month_dt = $generate_start_date->format("m-Y");
			//for timesheet log hours leave add
			$less_timesheet_hours_array = array();
			$timesheet_hrs_more = array();
			$setting_average_hours = getDayHoursSetting();
			$average_day_hours = $setting_average_hours->average_day_hours;
			$more_time = 0;
			$count_time = 0;

			$get_user_avg_hours_array = getMonthlyAverageTimeUsingParameter_salary(NULL, $get_time_by_month_dt, NULL, NULL, NULL, true);
			//$get_user_avg_hours_array = getMonthlyAverageTimeUsingParameter(NULL, $get_time_by_month_dt, NULL, NULL, NULL, true);
			//Add leave if user have less hours for any particular days

			$less_hours_array = array();
			$count = 0;
			$getUserData = array();
			$setting_average_hours = getDayHoursSetting();
			$average_day_hours = $setting_average_hours->average_day_hours;
			foreach ($get_user_avg_hours_array['daily'] as $key => $value) {
				foreach ($value['date'] as $key1 => $value1) {
					//if ($value1['in_out_total'] < '07:00:00') {
					if ($value1['in_out_total'] < $average_day_hours) {	
						$less_hours_array[$count]['uacc_id'] = $value['uacc_id'];
						$less_hours_array[$count]['date'] = $value1['date'];
						$less_hours_array[$count]['in_out_total'] = $value1['in_out_total'];
						$count++;
					}
				}
			}
			
			$addLessHoursLeave = addLessHoursLeave($less_hours_array, $generate_m, $generate_y); //Add Less hour leave 

			if (!isset($addLessHoursLeave)) {
				$this->auth->set_error_message("Error while adding system leave for " . $this->input->post("req_month") . " month salary");
				return FALSE;
			}

			if (isset($get_user_avg_hours_array['monthly']) && !empty($get_user_avg_hours_array['monthly'])) {
				foreach ($get_user_avg_hours_array['monthly'] as $key => $value) {

					$less_hour_leave_count[$key] = getLessMinutes($value['average_hours']);
					
				}
			}

			//return $less_hour_leave_count;

			/*get avg hour End dhrumi 01-05-18*/

			/* calculate Working Days */
			$calc_working_days = floatval(cal_days_in_month(CAL_GREGORIAN, $generate_m, $generate_y) - get_weekend($generate_start_date->format("Y-m-d"), $generate_end_date->format("Y-m-d")));

			/* get holiday list */

			$sql_select = array("t1.hldm_id","t1.hldm_date");
			$this->db->select($sql_select);
			$this->db->where('t1.hldm_is_active', TRUE);
			$this->db->where('t1.hldm_date >=', $generate_start_date->format("Y-m-d"));
			$this->db->where('t1.hldm_date <=', $generate_end_date->format("Y-m-d"));
			$this->db->from('holiday_master t1');

			$sql_query = $this->db->get();

			/*start-11112019*/
			if ($sql_query->num_rows() > 0) {
				$holiday_data = $sql_query->result_array();

				$diff_holidays_data = 0;
				if(count($holiday_data) > 0){
					$month_year = $generate_m.'-'.$generate_y;
					$weekend = get_weekend_days($month_year);
					
					$holidays = [];
					foreach ($holiday_data as $hk => $hv) {
						$holidays[] = $hv['hldm_date'];
					}
					$diff_holidays_data = array_diff($holidays,$weekend);
				}
					
			}

			/*end-11112019*/


			// $total_count_holidays_data = count($holiday_data);
			$total_count_holidays_data = count($diff_holidays_data);
			if ($sql_query->num_rows() > 0) {
				$holiday_data = $sql_query->result_array();
				if ($diff_holidays_data > 0) {
					$calc_working_days = floatval(floatval($calc_working_days) - floatval($total_count_holidays_data));
				}
			}


			// Add non working day as working day into working day module
			$non_working_day = get_working_days_from_table($get_time_by_month_dt);
			if (count($non_working_day) > 0) {
				$calc_working_days += count($non_working_day);
			}
			
			$current_DB_KEY = NULL;
			$current_quarter_list = array();
			$current_month_index_in_quarter = FALSE;

			foreach ($app_settings_8 as $sq_key => $sq_value) {
				if (in_array(intval($generate_m), $sq_value["quarter_list"])) {
					$current_DB_KEY = $sq_value["DB_KEY"];
					$current_quarter_list = $sq_value["quarter_list"];
					$current_month_index_in_quarter = array_search($generate_m, $current_quarter_list);
				}
			}

			// 28-10-17 start
			$lead_to_next_month_dt = DateTime::createFromFormat('d/F/Y', $get_preference_setting["pref_date"] . "/" . $req_month . "/" . $req_year);
			$lead_to_next_month_dt = $lead_to_next_month_dt->format("Y-m-d");
			$lead_to_next_month_select = $get_preference_setting["pref_select"];
			// 28-10-17 end
			
			try {
				foreach ($get_user_active_list as $user_active_key => $user_active_value) {

					$removeBirthLwp = removeBirthLwp($user_active_value['uacc_id'], $generate_m, $generate_y); //Remove Birthday/Anniversary after insert.

					$is_past_month_user = FALSE;
					$is_current_month_user = FALSE;
					$is_email_send = TRUE;
					$is_salary_change = FALSE;
					$is_salary_created = FALSE;

					$gen_start_date = NULL;
					$gen_end_date = NULL;
					$gen_month_day = 0;
					$joining_dt_aftr_6month = NULL;

					$employee_date_of_joining_dt = NULL;
					$employee_date_of_resignation = NULL;
					$employee_date_of_joining_dt_for_lead = NULL; // 28-10-17
					$uacc_ext_confirmation_dt = NULL;

					$joining_Y_aftr_6month = NULL;
					$joining_m_aftr_6month = NULL;
					$uacc_ext_deduction_bonus_month = NULL;

					if (isset($user_active_value['uacc_ext_join_date']) && !empty($user_active_value['uacc_ext_join_date'])) {
						$employee_date_of_joining_dt = new DateTime($user_active_value['uacc_ext_join_date'] . "00:00:00");
						$employee_date_of_joining_dt_for_lead = $employee_date_of_joining_dt; // 28-10-17
					}

					if (isset($user_active_value['uacc_ext_resignation_date']) && !empty($user_active_value['uacc_ext_resignation_date'])) {
						$employee_date_of_resignation = new DateTime($user_active_value['uacc_ext_resignation_date'] . " 23:59:59");
					}

					if (isset($user_active_value['uacc_ext_confirmation_date']) && !empty($user_active_value['uacc_ext_confirmation_date'])) {
						$uacc_ext_confirmation_dt = new DateTime($user_active_value['uacc_ext_confirmation_date'] . "00:00:00");
					}

					if ((isset($employee_date_of_joining_dt) && !empty($employee_date_of_joining_dt)) &&
						((!isset($employee_date_of_resignation) || empty($employee_date_of_resignation)) || (isset($employee_date_of_resignation) && !empty($employee_date_of_resignation) && $gen_start_date <= $employee_date_of_resignation)) &&
						($employee_date_of_joining_dt <= $generate_end_date)
					) {

						$sick_balance = 0;
						$availed = 0;

						$el_opening_bal = 0;
						$el_adjusted = 0;
						$el_el_encash = 0;
						$el_balance_c_f = 0;

						$calc_opening_bal = 0;
						$calc_adjusted = 0;
						$calc_el_encash = 0;
						$calc_balance_c_f = 0;

						$temp_m_used_leave = 0;
						$current_month_paidleave = 0;
						$previous_month_paidleave = 0;
						$available_leave = 0;
						$tempCalOpeningBal = 0;
						$current_month_SickLeave = 0;
						$used_prev_month_sick_leave = 0;
						$calc_opening_sick_balance = 0;

						$atte_working_days = 0;
						$atte_present_days = 0;
						$atte_leave_without_pay = 0;

						$calc_present_days = 0;
						$calc_leave_without_pay = 0;
						$calc_deduction_policy_amount = 0;

						$holiday = 0;

						$ear_basic = 0;
						$ear_conveyance = 0;
						$ear_hra = 0;
						$ear_lta = 0;
						$ear_medical = 0;
						$ear_special = 0;
						$ear_variable = 0;
						$ear_perform_allow = 0;
						$ear_perform_bonus = 0;
						$ear_other = 0;
						$ear_el_encash_amount = 0;
						$balance_temp = 0;
						$ear_deduction_credit = 0;
						$ear_spe_perform = 0;
						$earningValue = 0;

						$ded_leave_ded = 0;
						$ded_tds_ded = 0;
						$ded_total_tds_ded = 0;
						$ded_professional_tax = 0;
						$ded_deduction_policy_amount = 0;
						$ded_total_ded = 0;

						$total_probation_leave = 0;
						$total_used_probation_leave = 0;
						$total_internship_leave = $total_used_internship_leave = 0;
						$leaves_data1 = NULL;
						$temp_quarter_data1 = NULL;
						$used_prob_leaves_data = array();
						$used_prob_prev_leaves_data = array();
						$used_intern_leave_data = array();
						$used_intern_prev_leave_data = array();
						$sick_leaves_prev_month_data = array();
						$prob_leave_strt_dt = NULL;
						$prob_end_strt_dt = NULL;
						$current_month_probLeave = 0;
						$current_month_internLeave = 0;
						$temp_negative_balance_cf = 0;
						$remaining_prob_leave = 0;
						$remaning_intern_leave = 0;
						$current_prev_month_probLeave = 0;
						$current_prev_month_internLeave = 0;

						$current_monthSick_leave = 0;
						$sick_leaves_prev_month_data = array();
						$total_sick_leaqes = 0;
						$used_total_sick_leave = 0;

						$birthday_leave_previous_month_data = 0;  //get birthday leave data in financial year based.
						$birthday_leave_used_no_of_day = 0; //get no of day used birthday leave in financial yeae based.

						$anniversary_leave_previous_month_data = 0;  //get Anniversary leave data in financial year based.
						$anniversary_leave_used_no_of_day = 0; //get no of day used Anniversary leave in financial yeae based.

						$join_month = NULL;
						$join_year = NULL;
						$employee_date_of_probation_Y = NULL;
						$employee_date_of_probation_d = NULL;
						$employee_date_of_probation_m = NULL;
						$employee_date_of_probation_dt = NULL;

						$net_amount = 0;
						$lead_to_next_month = 0; // 28-10-17
						$total_earning = 0;
						$current_ctc = 0;
						$uan_number = '';
						$pms_leave_deduction = 0;

						$calc_lwp_sick_leave = floatval(0);
						$calc_used_sick_leave = floatval(0);
						$calc_sick_adjusted = floatval(0);
						$calc_current_adjusted = floatval(0);
						$used_prev_month_sick_leave = floatval(0);
						$temp_current_adjusted = floatval(0);

						$current_month_SickLeave = floatval(0);

						$uacc_ext_confirmation_date = NULL;
						if ($user_active_value['uacc_ext_confirmation_date'] != '') {
							$uacc_ext_confirmation_date = new DateTime($user_active_value['uacc_ext_confirmation_date'] . "00:00:00");
						}

						$employee_code = $user_active_value["uacc_id"];
						$employee_user_code = str_replace("_", "", $user_active_value["emp_id"]);
						$current_ctc = $user_active_value["uacc_ext_salary"];
						$uan_number = $user_active_value["uacc_ext_uan_number"];
						$employee_name = $user_active_value["first_name"] . " " . $user_active_value["last_name"];
						$employee_department = $user_active_value["dept_name"];
						$employee_designation = $user_active_value["desg_name"];
						$employee_salary = NULL;

						/**Commented to not convert birthday leave to lwp */
						// $userConvertBdayInPaid = userConvertBdayInPaid($employee_code, $generate_m, $generate_y); //Convert Birthday less hours leave to lwp added by shrungi.
						// $userConvertAnniInPaid = userConvertAnniInPaid($employee_code, $generate_m, $generate_y); //Convert Anniversary less hours leave to lwp added by shrungi.

						$salary_classes_data = array();
						/* get Salary Class of user from Salary Classes table */
						$this->db->select('t1.*');
						$this->db->where('t1.scls_is_active', TRUE);
						$this->db->where('t1.scls_id', $user_active_value["uacc_ext_salary_classes"]);
						$this->db->from('salary_classes t1');
						$temp_salary_classes_data = $this->db->get();
						if ($temp_salary_classes_data->num_rows() > 0) {
							$salary_classes_data = $temp_salary_classes_data->row_array();
						}

						if (isset($salary_classes_data) && !empty($salary_classes_data)) {

							/* calculate and get appraisal salary from applicable_date */
							$this->db->select('t1.spap_new_salary');
							$this->db->where('t1.spap_is_active', TRUE);
							$this->db->where('DATE(t1.spap_applicable_date) <=', $generate_end_date->format("Y-m-d"));
							$this->db->where('t1.spap_uacc_id', $user_active_value["uacc_id"]);
							$this->db->order_by('DATE(t1.spap_applicable_date)', 'DESC');
							$this->db->limit(1);
							$this->db->from('salary_performance_appraisal t1');
							$temp_appraisal_data = $this->db->get();
							if ($temp_appraisal_data->num_rows() > 0) {
								$appraisal_data = $temp_appraisal_data->row_array();
								$employee_salary = $appraisal_data["spap_new_salary"];
							}
							if (isset($employee_salary) && !empty($employee_salary)) {

								$employee_salary = floatval($employee_salary);

								$employee_bank = $user_active_value["uacc_ext_bank_name"];
								$employee_bank_account_no = $user_active_value["uacc_ext_bank_acc_no"];
								$employee_bank_isfc_code = $user_active_value["uacc_ext_bank_isfc_code"];
								$employee_pan_no = $user_active_value["uacc_ext_pan_no"];

								$employee_deduction_policy = boolval($user_active_value["uacc_ext_deduction_policy"]);
								$employee_deduction_end_date = $user_active_value["uacc_ext_deduction_end_date"];
								$employee_deduction_end_date_dt = null;
								$employee_deduction_rate = floatval($user_active_value["uacc_ext_deduction_rate"]);

								$employee_date_of_joining_dt_d = $employee_date_of_joining_dt->format("d");
								$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("m");
								$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");
								$employee_date_of_joining = $employee_date_of_joining_dt->format("j-M-y");

								if ($user_active_value['uacc_ext_confirmation_date'] != '') {
									$employee_date_of_probation_dt = new DateTime($uacc_ext_confirmation_dt->format("Y-m-d") . " 00:00:00");

									//update 8-January-2018---------------------
									if ($uacc_ext_confirmation_dt) {
										$uacc_ext_confirmation_dt_d = $uacc_ext_confirmation_dt->format("d");

										//if (intval($employee_date_of_joining_dt_d) < 10) {
										if (intval($uacc_ext_confirmation_dt_d) < 10) {
											//$employee_date_of_probation_dt->add(new DateInterval('P6M'));
										} else {
											$employee_date_of_probation_dt->add(new DateInterval('P1M'));

										}

									} else {
										if (intval($employee_date_of_joining_dt_d) < 10) {
											//$employee_date_of_probation_dt->add(new DateInterval('P6M'));
										} else {
											$employee_date_of_probation_dt->add(new DateInterval('P1M'));

										}

									}
									//update close 8-January-2018---------------------

									$employee_date_of_probation_Y = $employee_date_of_probation_dt->format("Y");
									$employee_date_of_probation_d = $employee_date_of_probation_dt->format("d");
									$employee_date_of_probation_m = $employee_date_of_probation_dt->format("m");
								}

								$less_hours_leave_added = 0;
								$less_hours_lwp = 0;

								/*add leave for less average hour get by IN OUT START 02-05-2018*/
								foreach ($less_hour_leave_count as $key => $value) {
									//$less_hours_leave_added = true;
									if (($key == $employee_code) && ($value > 0)) {
										$less_hours_lwp = $value;

										$leav_primary_type_config = $this->config->item("app_settings_14");

										$system_key = array_search("system_leave", array_column($leav_primary_type_config, 'dev_key'));

										$leave_type = $leav_primary_type_config[$system_key]['key'];
										$month_end_date = new Datetime($generate_start_date->format("Y-m-t"));

										$less_hours_leave_added = $this->addLessHoursLeave($employee_code, $leave_type, $month_end_date, $value);
										if ($less_hours_leave_added == false) {
											return false;
										}
									}
								}

								/*add leave for less average hour get by IN OUT END 02-05-2018*/

								if (intval($generate_m) === intval($employee_date_of_joining_dt_m) && intval($generate_y) === intval($employee_date_of_joining_dt_y)) {
									$is_salary_change = TRUE;
									$is_current_month_user = TRUE;
									if (intval($employee_date_of_joining_dt_d) > 10) {
										$is_email_send = FALSE;
									}
									$gen_start_date = new DateTime($employee_date_of_joining_dt->format("Y-m-d") . " 00:00:00");
								} elseif (intval($generate_prev_month_m) === intval($employee_date_of_joining_dt_m) && intval($generate_prev_month_y) === intval($employee_date_of_joining_dt_y)) {
									if (intval($employee_date_of_joining_dt_d) > 10) {
										$is_past_month_user = TRUE;
									}
									$gen_start_date = new DateTime($generate_start_date->format("Y-m-d") . "00:00:00");
								} else {
									$gen_start_date = new DateTime($generate_start_date->format("Y-m-d") . "00:00:00");
								}

								if (isset($employee_date_of_resignation) && !empty($employee_date_of_resignation)) {
									if ($generate_start_date <= $employee_date_of_resignation && $employee_date_of_resignation <= $generate_end_date) {
										$gen_end_date = new Datetime($employee_date_of_resignation->format("Y-m-d") . " 23:59:59");
										$is_current_month_user = TRUE;
									} else {
										$gen_end_date = new Datetime($gen_start_date->format("Y-m-t") . " 23:59:59");
									}
								} else {
									$gen_end_date = new Datetime($gen_start_date->format("Y-m-t") . " 23:59:59");
								}
								$gen_month_day = floatval(floatval(get_days_between_dates($gen_start_date->format("Y-m-d"), $gen_end_date->format("Y-m-d"))) - get_weekend($gen_start_date->format("Y-m-d"), $gen_end_date->format("Y-m-d")));

								if (isset($employee_deduction_end_date) && !empty($employee_deduction_end_date)) {
									$employee_deduction_end_date_dt = new DateTime($employee_deduction_end_date . " 23:59:59");
								}

								$status = NULL;
								$uacc_ext_join_status = intval($user_active_value["uacc_ext_join_status"]);
								foreach ($app_settings_9 as $list_key => $list_value) {
									if (intval($list_value["key"]) == $uacc_ext_join_status) {
										$status = ucwords($list_value["value"]);
									}
								}

								$current_quarter_leaves_data = array();
								$current_month_leave = 0;
								$leaves_data = array();
								$sick_leaves_data = array();
								$getCurrentMonthPaidLeave = array();
								$total_paid_leave_data = array();
								$paidLeavePreviousMonthData = array();
								$used_leave = 0;

								//Get Financial Year
								$gen_month_value = $generate_start_date->format("m");
								if(in_array($gen_month_value, [01,02,03])){
									$financial_current_year = $generate_y - 1;
								}else{
									$financial_current_year = $generate_y;
								}

								//Get current Month paid Leave
								$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
								$this->db->select($sql_select);
								$this->db->where('t1.leav_is_delete', FALSE);
								$this->db->where('t1.leav_uacc_id', $employee_code);
								$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
								$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
								$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
								$this->db->where($where);
								$this->db->from('leave_master t1');
								$sql_query = $this->db->get();
								if ($sql_query->num_rows() > 0) {
									$getCurrentMonthPaidLeave = $sql_query->result_array();
								}

								//Get Total Paid Leave Availbable based on financial Year
								$sql_select = array("t1.total_paid_leave");
								$this->db->select($sql_select);
								$this->db->where('t1.uacc_id', $employee_code);
								$this->db->where('t1.is_probation', FALSE);
								$this->db->where('t1.start_year', $startFinancialYear);
								$this->db->where('t1.end_year', $endFinancialYear);
								$this->db->from('leave_details t1');
								$sql_query = $this->db->get();
								if ($sql_query->num_rows() > 0) {
									$total_paid_leave_data = $sql_query->result_array();
									// foreach ($total_paid_leave_data as $key => $value) {
									// 	$totalProvidePaidLeave = $value['total_paid_leave'];
									// }
								}

								//Start code of Get current month sick leave
								$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
								$this->db->select($sql_select);
								$this->db->where('t1.leav_is_delete', FALSE);
								$this->db->where('t1.leav_uacc_id', $employee_code);
								$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
								$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
								$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
								$this->db->where($where);
								$this->db->from('leave_master t1');
								$sql_query = $this->db->get();
								if ($sql_query->num_rows() > 0) {
									$sick_leaves_data = $sql_query->result_array();
								}
								//End code of current month sick leave

								//Get Total provide Sick Leave based on Financial year
								$sql_select = array("t1.total_sick_leave");
								$this->db->select($sql_select);
								$this->db->where('t1.uacc_id', $employee_code);
								$this->db->where('t1.is_probation', FALSE);
								$this->db->where('t1.start_year', $startFinancialYear);
								$this->db->where('t1.end_year', $endFinancialYear);
								$this->db->from('leave_details t1');
								$sql_query = $this->db->get();
								$total_sick_leave = $sql_query->result_array();
								foreach ($total_sick_leave as $key => $value) {
									$total_sick_leaqes = $value['total_sick_leave'];
								}
								//End code of Get total sick leave based on Financial Year
								
								//Fetch sick leave Paid Leave from financial month April month to current month sick leave data
								//if month is april no need to get previous all sick leave
								if($gen_month_value != 04){

									//Get All Financial Year wise Paid Leave Data
									$gener_start_date = $financial_current_year.'-04-01 00:00:00';//financial year start date from april
									$gener_ended_date = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
									$gener_end_date = $gener_ended_date." 23:59:59";
									$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
									$this->db->select($sql_select);
									$this->db->where('t1.leav_is_delete', FALSE);
									$this->db->where('t1.leav_uacc_id', $employee_code);
									$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
									$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
									$this->db->group_start();
									$this->db->where('DATE(leav_start_date) >= ', $gener_start_date);
									$this->db->where('DATE(leav_end_date) <= ', $gener_end_date);
									$this->db->group_end();
									$this->db->from('leave_master t1');
									$sql_query = $this->db->get();
									if ($sql_query->num_rows() > 0) {
										$paidLeavePreviousMonthData = $sql_query->result_array();
									}
									
									//Get All Financial Year Wise Sick Leave Data
									$gener_start_date = $financial_current_year.'-04-01 00:00:00';//financial year start date from april
									$gener_ended_date = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
									$gener_end_date = $gener_ended_date." 23:59:59";
									$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
									$this->db->select($sql_select);
									$this->db->where('t1.leav_is_delete', FALSE);
									$this->db->where('t1.leav_uacc_id', $employee_code);
									$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
									$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
									$this->db->group_start();
									$this->db->where('DATE(leav_start_date) >= ', $gener_start_date);
									$this->db->where('DATE(leav_end_date) <= ', $gener_end_date);
									$this->db->group_end();
									$this->db->from('leave_master t1');
									$sql_query = $this->db->get();
									if ($sql_query->num_rows() > 0) {
										$sick_leaves_prev_month_data = $sql_query->result_array();
									}

									//Get All Financial Year Wise Birthday Leave Data
									$gener_start_date = $financial_current_year.'-04-01 00:00:00';//financial year start date from april
									$gener_ended_date = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
									$gener_end_date = $gener_ended_date." 23:59:59";
									$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
									$this->db->select($sql_select);
									$this->db->where('t1.leav_is_delete', FALSE);
									$this->db->where('t1.leav_uacc_id', $employee_code);
									$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_BIRTHDAY);
									$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
									$this->db->group_start();
									$this->db->where('DATE(leav_start_date) >= ', $gener_start_date);
									$this->db->where('DATE(leav_end_date) <= ', $gener_end_date);
									$this->db->group_end();
									$this->db->from('leave_master t1');
									$sql_query = $this->db->get();
									if ($sql_query->num_rows() > 0) {
										$birthday_leave_previous_month_data = $sql_query->row();
										$birthday_leave_used_no_of_day = $birthday_leave_previous_month_data->leav_no_of_days;
									}

									//Get All Financial Year Wise Anniversary Leave Data
									$gener_start_date = $financial_current_year.'-04-01 00:00:00';//financial year start date from april
									$gener_ended_date = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
									$gener_end_date = $gener_ended_date." 23:59:59";
									$sql_select = array("t1.leav_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days");
									$this->db->select($sql_select);
									$this->db->where('t1.leav_is_delete', FALSE);
									$this->db->where('t1.leav_uacc_id', $employee_code);
									$this->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_ANNIVERSARY);
									$this->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
									$this->db->group_start();
									$this->db->where('DATE(leav_start_date) >= ', $gener_start_date);
									$this->db->where('DATE(leav_end_date) <= ', $gener_end_date);
									$this->db->group_end();
									$this->db->from('leave_master t1');
									$sql_query = $this->db->get();
									if ($sql_query->num_rows() > 0) {
										$anniversary_leave_previous_month_data = $sql_query->row();
										$anniversary_leave_used_no_of_day = $anniversary_leave_previous_month_data->leav_no_of_days;
									}
								}	
								//End code of financial month to current leave data

								$user_type = get_user_status($user_active_value["uacc_id"]);
								$user_type_status = $user_type['uacc_ext_join_status'];
								$years = array($generate_y, $req_prev_y);

								/**
								 * When the user is in probation calculate probation leave
								 */
								if (($user_type_status == 2) || ($employee_date_of_probation_m > $generate_m && $employee_date_of_probation_Y == $generate_y)) {
									//Get Total provide Probation Leave
									$this->db->from('leave_details');
									$this->db->where("is_probation", TRUE);
									$this->db->where("uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("is_delete", FALSE);
									$temp_quarter_data1 = $this->db->get();
									if ($temp_quarter_data1->num_rows() > 0) {
										$temp_quarter_data1 = $temp_quarter_data1->result_array();
										foreach ($temp_quarter_data1 as $key => $value) {
											$leaves_data1 = $value;
										}
									}

									$total_probation_leave = floatval($leaves_data1['total_probation_leave']);

									//Get Total Used Probation Leave from all months
									$generate_last_date = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
									$temp_totalused_leave_data = 0;
									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PROBATION);
									$this->db->where('leav_start_date <= ', $generate_last_date);

									$totalused_probleave_data = 0;
									$temp_totalused_leave_data = $this->db->get();
									if ($temp_totalused_leave_data->num_rows() > 0) {
										$temp_totalused_leave_data = $temp_totalused_leave_data->result_array();
										foreach ($temp_totalused_leave_data as $key => $value) {
											$leave_end_date = date('Y-m', strtotime($value['leav_end_date']));
											if ($leave_end_date != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')) && $value['leav_end_date'] > $generate_last_date) {
												$totalused_probleave_data += leaveDaysCount($value['leav_start_date'], date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));

											} else {
												$totalused_probleave_data += $value['leav_no_of_days'];
											}
										}
									}
									
									$total_used_probation_leave = $totalused_probleave_data;
									
									//Get Current Month Used Probation Leave
									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PROBATION);
									$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
									$this->db->where($where);
									$temp_leave_data1 = $this->db->get();
									if ($temp_leave_data1->num_rows() > 0) {
										$temp_leave_data1 = $temp_leave_data1->result_array();
										foreach ($temp_leave_data1 as $key => $value) {
											$used_prob_leaves_data[] = $value;
										}
									}

									if (count($used_prob_leaves_data)) {
										foreach ($used_prob_leaves_data as $key => $used_prob_leave) {
											$prob_leave_strt_dt = $used_prob_leave['leav_start_date'];
											$prob_leave_end_dt = $used_prob_leave['leav_end_date'];
											$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');
											if (date('Y-m', strtotime($prob_leave_strt_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$prob_leave_strt_dt = date('Y-m-d', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
											}

											if (date('Y-m', strtotime($prob_leave_end_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$prob_leave_end_dt = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
											}
											if ($used_prob_leave['leav_no_of_days'] == 0.5) {
												$current_month_probLeave += 0.5;
											} else {
												/* if leave is generated by system (leav_type_system) than dont count holidiays and weeken days 03-05-2018 */
												if ($used_prob_leave['leav_type_system'] != 1) {
													$current_month_probLeave += leaveDaysCount($prob_leave_strt_dt, $prob_leave_end_dt);
												} else {
													$current_month_probLeave = $used_prob_leave['leav_no_of_days'];
												}
											}
										}
									}

									$generate_date = $generate_y . '-' . $generate_m . '-01 00:00:00';

									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PROBATION);
									$this->db->where('leav_start_date < ', $generate_date);
									$temp_prev_leave_data = $this->db->get();
									if ($temp_prev_leave_data->num_rows() > 0) {
										$temp_prev_leave_data = $temp_prev_leave_data->result_array();
										foreach ($temp_prev_leave_data as $key => $value) {
											$used_prob_prev_leaves_data[] = $value;
										}
									}

									//Fetch Previous month leaves fro count availbale balance of generate month
									if (count($used_prob_prev_leaves_data)) {
										foreach ($used_prob_prev_leaves_data as $key => $used_prob_prev_leave) {
											$prob_prev_leave_strt_dt = $used_prob_prev_leave['leav_start_date'];
											$prob_prev_leave_end_dt = $used_prob_prev_leave['leav_end_date'];

											if (date('Y-m', strtotime($prob_prev_leave_end_dt)) == date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$prob_prev_leave_end_dt = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
											}

											if ($used_prob_prev_leave['leav_no_of_days'] == 0.5) {
												$current_prev_month_probLeave += 0.5;
											} else {
												$current_prev_month_probLeave += leaveDaysCount($prob_prev_leave_strt_dt, $prob_prev_leave_end_dt);
											}
										}
									}
								}
								/**
								 * When user is in internship calculate intership leave added by parth 14-11-2024
								 */
								if($user_type_status == 3 ){
									$this->db->from('leave_details');
									$this->db->where("is_intern", TRUE);
									$this->db->where("uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("is_delete", FALSE);
									$temp_quarter_data1 = $this->db->get();
									if ($temp_quarter_data1->num_rows() > 0) {
										$temp_quarter_data1 = $temp_quarter_data1->result_array();
										foreach ($temp_quarter_data1 as $key => $value) {
											$leaves_data1 = $value;
										}
									}

									$total_intern_leave = floatval($leaves_data1['total_intern_leave']);

									//Get Total Used internship Leave from all months
									$generate_last_date = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
									$temp_totalused_internleave_data = 0;
									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_INTERNSHIP);
									$this->db->where('leav_start_date <= ', $generate_last_date);

									$totalused_internleave_data = 0;
									$temp_totalused_internleave_data = $this->db->get();

									if ($temp_totalused_internleave_data->num_rows() > 0) {
										$temp_totalused_internleave_data = $temp_totalused_internleave_data->result_array();
										foreach ($temp_totalused_internleave_data as $key => $value) {
											$leave_end_date = date('Y-m', strtotime($value['leav_end_date']));
											if ($leave_end_date != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')) && $value['leav_end_date'] > $generate_last_date) {
												$totalused_internleave_data += leaveDaysCount($value['leav_start_date'], date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
											} else {
												$totalused_internleave_data += $value['leav_no_of_days'];
											}
										}
									}
									
									$total_used_internship_leave = $totalused_internleave_data;
									
									//Get Current Month Used Internship Leave
									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_INTERNSHIP);
									$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
									$this->db->where($where);
									$temp_leave_data1 = $this->db->get();
									if ($temp_leave_data1->num_rows() > 0) {
										$temp_leave_data1 = $temp_leave_data1->result_array();
										foreach ($temp_leave_data1 as $key => $value) {
											$used_intern_leave_data[] = $value;
										}
									}

									if (count($used_intern_leave_data)) {
										foreach ($used_intern_leave_data as $key => $used_intern_leave) {
											$intern_leave_strt_dt = $used_intern_leave['leav_start_date'];
											$intern_leave_end_dt = $used_intern_leave['leav_end_date'];
											$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');
											if (date('Y-m', strtotime($intern_leave_strt_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$intern_leave_strt_dt = date('Y-m-d', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
											}

											if (date('Y-m', strtotime($intern_leave_end_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$intern_leave_end_dt = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
											}
											if ($used_intern_leave['leav_no_of_days'] == 0.5) {
												$current_month_internLeave += 0.5;
											} else {
												/* if leave is generated by system (leav_type_system) than dont count holidiays and weeken days 03-05-2018 */
												if ($used_intern_leave['leav_type_system'] != 1) {
													$current_month_internLeave += leaveDaysCount($intern_leave_strt_dt, $intern_leave_end_dt);
												} else {
													$current_month_internLeave = $used_intern_leave['leav_no_of_days'];
												}
											}
										}
									}

									$generate_date = $generate_y . '-' . $generate_m . '-01 00:00:00';

									$this->db->from('leave_master');
									$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
									$this->db->where("leav_status", LEAVE_STATUS_APPROVE);
									$this->db->where('leav_is_delete', FALSE);
									$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_INTERNSHIP);
									$this->db->where('leav_start_date < ', $generate_date);
									$temp_prev_leave_data = $this->db->get();
									if ($temp_prev_leave_data->num_rows() > 0) {
										$temp_prev_leave_data = $temp_prev_leave_data->result_array();
										foreach ($temp_prev_leave_data as $key => $value) {
											$used_intern_leave_data[] = $value;
										}
									}

									//Fetch Previous month leaves fro count availbale balance of generate month
									if (count($used_intern_leave_data)) {
										foreach ($used_intern_leave_data as $key => $used_intern_leave) {
											$intern_leave_strt_dt = $used_intern_leave['leav_start_date'];
											$intern_leave_end_dt = $used_intern_leave['leav_end_date'];

											if (date('Y-m', strtotime($intern_leave_end_dt)) == date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
												$intern_leave_end_dt = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
											}

											if ($used_intern_leave['leav_no_of_days'] == 0.5) {
												$current_prev_month_internLeave += 0.5;
											} else {
												$current_prev_month_internLeave += leaveDaysCount($intern_leave_strt_dt, $intern_leave_end_dt);
											}
										}
									}
								}

								//Count Previous Month Paid Leave count
								//$previous_month_paidleave = 0;
								if (count($paidLeavePreviousMonthData)) {
									foreach ($paidLeavePreviousMonthData as $key => $pre_used_paid_leaves) {
										$pre_paid_leave_strt_dt = $pre_used_paid_leaves['leav_start_date'];
										$pre_paid_leave_end_dt = $pre_used_paid_leaves['leav_end_date'];
										$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');

										if (date('Y-m', strtotime($pre_paid_leave_end_dt)) == date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$pre_paid_leave_end_dt = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
										}

										if ($pre_used_paid_leaves['leav_no_of_days'] == 0.5) {
											$previous_month_paidleave += 0.5;
										} else {
											$previous_month_paidleave += leaveDaysCount($pre_paid_leave_strt_dt, $pre_paid_leave_end_dt);
										}
									}
								}

								//Current Month paid Leave Count
								//$current_month_paidleave = 0;
								if (count($getCurrentMonthPaidLeave)) {
									foreach ($getCurrentMonthPaidLeave as $key => $used_paid_leaves) {
										$paid_leave_strt_dt = $used_paid_leaves['leav_start_date'];
										$paid_leave_end_dt = $used_paid_leaves['leav_end_date'];
										$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');
										if (date('Y-m', strtotime($paid_leave_strt_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$paid_leave_strt_dt = date('Y-m-d', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
										}

										if (date('Y-m', strtotime($paid_leave_end_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$paid_leave_end_dt = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
										}

										if ($used_paid_leaves['leav_no_of_days'] == 0.5) {
											$current_month_paidleave += 0.5;
										} else {
											$current_month_paidleave += leaveDaysCount($paid_leave_strt_dt, $paid_leave_end_dt);
										}
									}
								}

								
								//Paid Leave Calculation
								if (isset($total_paid_leave_data) && count($total_paid_leave_data) > 0) {

									if ($generate_end_date >= $employee_date_of_probation_dt) {
										$available_leave = floatval($total_paid_leave_data[0]["total_paid_leave"]);
									} else {
										$available_leave = $total_probation_leave;
										// FETCH HERE TOTAL PROB LEAVE
									}

									$used_leave = floatval(floatval($previous_month_paidleave) + floatval($current_month_paidleave));//Total Full Quarter Used Leave

									/* Get Current month leave & calculate opening balance for month by loop and check previous months leave */
									$current_month_leave = $current_month_paidleave;
									
									if ($available_leave > 0) {
										$tempCalOpeningBal = floatval(floatval($available_leave) - floatval($previous_month_paidleave));
										if($tempCalOpeningBal > 0){
											$calc_opening_bal = $tempCalOpeningBal;
										}
									}
				
									$temp_m_used_leave = $current_month_leave;

									if ($calc_opening_bal > 0) {
										if ($temp_m_used_leave > $calc_opening_bal) {
											$calc_leave_without_pay = floatval($temp_m_used_leave - $calc_opening_bal);
											$calc_adjusted = $calc_opening_bal;
										} else {
											$calc_leave_without_pay = 0;
											$calc_adjusted = $calc_opening_bal - $temp_m_used_leave;
											
											if ($calc_adjusted < 0) {
												$calc_adjusted = $calc_opening_bal;
											} else {
												$calc_adjusted = $temp_m_used_leave;
											}
										}
									} else {
										$calc_leave_without_pay = $temp_m_used_leave;
										$calc_adjusted = 0;
									}

									$calc_current_adjusted = $calc_adjusted;

									$calc_lwp_sick_leave = floatval(0);
									$calc_used_sick_leave = floatval(0);
									$calc_sick_adjusted = floatval(0);
									$used_prev_month_sick_leave = floatval(0);

									$current_month_SickLeave = floatval(0);

									$calc_el_encash = 0;
									$calc_balance_c_f = 0;

									if ($generate_end_date >= $employee_date_of_probation_dt) {
										
										if($used_leave < floatval($total_paid_leave_data[0]["total_paid_leave"])){
											$calc_balance_c_f = (floatval($total_paid_leave_data[0]["total_paid_leave"]) - floatval($used_leave));
											if(intval($generate_m) === 03){
												$calc_el_encash = $calc_balance_c_f;
												$calc_balance_c_f = 0;
											}
										}										
									}
								}

								//Fetch current month sick leave--- START
								//$current_month_SickLeave = 0;
								if (count($sick_leaves_data)) {
									foreach ($sick_leaves_data as $key => $used_sick_leaves) {
										$sick_leave_strt_dt = $used_sick_leaves['leav_start_date'];
										$sick_leave_end_dt = $used_sick_leaves['leav_end_date'];
										$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');
										if (date('Y-m', strtotime($sick_leave_strt_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$sick_leave_strt_dt = date('Y-m-d', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
										}

										if (date('Y-m', strtotime($sick_leave_end_dt)) != date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$sick_leave_end_dt = date('Y-m-t', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'));
										}

										if ($used_sick_leaves['leav_no_of_days'] == 0.5) {
											$current_month_SickLeave += 0.5;
										} else {

											$current_month_SickLeave += leaveDaysCount($sick_leave_strt_dt, $sick_leave_end_dt);
										}
									}
								}

								//Fetch current month sick leave--- END

								//Fetch previous all month sick leave--- START
								if (count($sick_leaves_prev_month_data)) {
									foreach ($sick_leaves_prev_month_data as $key => $used_prev_month_sick_leaves) {
										$sick_prev_leave_strt_dt = $used_prev_month_sick_leaves['leav_start_date'];
										$sick_prev_leave_end_dt = $used_prev_month_sick_leaves['leav_end_date'];
										$generate_date = date_create($generate_y . '-' . $generate_m . '-01 00:00:00');

										if (date('Y-m', strtotime($sick_prev_leave_end_dt)) == date('Y-m', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00'))) {
											$sick_prev_leave_end_dt = date('Y-m-d', strtotime('-1 day', strtotime($generate_y . '-' . $generate_m . '-01 00:00:00')));
										}

										if ($used_prev_month_sick_leaves['leav_no_of_days'] == 0.5) {
											$used_prev_month_sick_leave += 0.5;
										} else {
											$used_prev_month_sick_leave += leaveDaysCount($sick_prev_leave_strt_dt, $sick_prev_leave_end_dt);
										}
									}
								}
								//Fetch previous all month sick leave--- END

								// Get probation user - calculate opening,adjust etc....
								if (($user_type_status == 2) || ($employee_date_of_probation_m > $generate_m && $employee_date_of_probation_Y == $generate_y)) {

									$calc_opening_bal = $total_probation_leave;
									$current_month_leave = $current_month_probLeave;

									$calc_balance_c_f = $total_probation_leave - $total_used_probation_leave;

									$curr_plus_prev_leave = $current_prev_month_probLeave - $current_month_probLeave;

									//$remaining_prob_leave = $total_probation_leave - abs($curr_plus_prev_leave);
									$remaining_prob_leave = $total_probation_leave - $current_prev_month_probLeave;

									$calc_adjusted = $current_month_probLeave;

									if ($is_current_month_user) {
										$calc_opening_bal = $total_probation_leave;
									} else {
										if ($calc_balance_c_f < 0) {
											$balance_temp = $total_used_probation_leave - $current_month_probLeave;
											$calc_opening_bal = $total_probation_leave - $balance_temp;

											if ($calc_opening_bal < 0) {
												$calc_opening_bal = 0;
												$calc_leave_without_pay = $current_month_probLeave;
											} else {
												if ($calc_opening_bal < $current_month_probLeave) {
													$calc_leave_without_pay = $current_month_probLeave - $calc_opening_bal;
												}
											}
										} else {
											if ($current_month_probLeave == 0) {
												$remaining_prob_leave = $calc_balance_c_f;
											}
											$calc_opening_bal = $remaining_prob_leave;

										}
									}

									if ($calc_balance_c_f > 0) {
										$remaining_prob_leave = ($total_used_probation_leave - $current_month_probLeave);
										if ($current_month_probLeave == 0) {
											$remaining_prob_leave = $calc_opening_bal;
										}
									} else {
										$remaining_prob_leave = 0;
									}

									if ($remaining_prob_leave < 0) {

										//Add this temp_negative_balance_cf to leave without pay
										$temp_negative_balance_cf = abs($calc_balance_c_f);
										$calc_balance_c_f = 0.0;
										//Cut extra used leave for probation user - show in leave without pay
										$calc_leave_without_pay = $temp_negative_balance_cf;

									}

									if ($is_current_month_user) {
										if ($calc_adjusted > $calc_opening_bal) {
											$calc_leave_without_pay = $calc_adjusted - $calc_opening_bal;
										}
									}

									if ($calc_opening_bal > 0) {
										if ($current_month_probLeave > 0) {
											$temp_current_adjusted = $calc_opening_bal - $current_month_probLeave;
											if ($temp_current_adjusted < 0) {
												$calc_current_adjusted = $calc_opening_bal;
											} else {
												$calc_current_adjusted = $current_month_probLeave; // chetan edit by temp_current_adjusted to current_month_probLeave
											}
										}
									}
								}

								// Get Itern user - calculate opening,adjust etc....
								if ($user_type_status == 3) {

									$calc_opening_bal = $total_intern_leave;
									$current_month_leave = $current_month_internLeave;
									
									$calc_balance_c_f = $total_intern_leave - $total_used_internship_leave;
									
									$curr_plus_prev_leave = $current_prev_month_internLeave - $current_month_internLeave;

									
									//$remaining_prob_leave = $total_intern_leave - abs($curr_plus_prev_leave);
									$remaning_intern_leave = $total_intern_leave - $current_prev_month_internLeave;
									
									$calc_adjusted = $current_month_internLeave;
									
									if ($is_current_month_user) {
										$calc_opening_bal = $total_intern_leave;
									} else {
										if ($calc_balance_c_f < 0) {
											$balance_temp = $total_used_internship_leave - $current_month_internLeave;
											$calc_opening_bal = $total_intern_leave - $balance_temp;
											
											if ($calc_opening_bal < 0) {
												$calc_opening_bal = 0;
												$calc_leave_without_pay = $current_month_internLeave;
											} else {
												if ($calc_opening_bal < $current_month_internLeave) {
													$calc_leave_without_pay = $current_month_internLeave - $calc_opening_bal;
												}
											}
										} else {
											if ($current_month_internLeave == 0) {
												$remaning_intern_leave = $calc_balance_c_f;
											}
											$calc_opening_bal = $remaning_intern_leave;
											
										}
									}
									
									if ($calc_balance_c_f > 0) {
										$remaning_intern_leave = ($total_used_internship_leave - $current_month_internLeave);
										if ($current_month_internLeave == 0) {
											$remaning_intern_leave = $calc_opening_bal;
										}
									} else {
										$remaning_intern_leave = 0;
									}

									if ($remaning_intern_leave < 0) {

										//Add this temp_negative_balance_cf to leave without pay
										$temp_negative_balance_cf = abs($calc_balance_c_f);
										$calc_balance_c_f = 0.0;
										//Cut extra used leave for probation user - show in leave without pay
										$calc_leave_without_pay = $temp_negative_balance_cf;

									}

									if ($is_current_month_user) {
										if ($calc_adjusted > $calc_opening_bal) {
											$calc_leave_without_pay = $calc_adjusted - $calc_opening_bal;
										}
									}

									if ($calc_opening_bal > 0) {
										if ($current_month_internLeave > 0) {
											$temp_current_adjusted = $calc_opening_bal - $current_month_internLeave;
											if ($temp_current_adjusted < 0) {
												$calc_current_adjusted = $calc_opening_bal;
											} else {
												$calc_current_adjusted = $current_month_internLeave; // chetan edit by temp_current_adjusted to current_month_probLeave
											}
										}
									}
								}


								//FETCH USER COMPOSITION LEAVE FOR GENRATE MONTH //17-08-2018 DHRUMI
								$month_comp_leave = 0;
								$month_comp_leave = get_user_used_comp_leave($user_active_value["uacc_id"], $generate_m, $generate_y);

								/*FOR SAME MONTH JOIN USER- COUNT NOT PRESENT DAYS---*/
								$leave_without_pay = 0;

								$join_month = $employee_date_of_joining_dt->format("m");
								$join_year = $employee_date_of_joining_dt->format("Y");

								if (($employee_date_of_joining_dt > $generate_start_date) && ($generate_m == $employee_date_of_joining_dt_m) && ($generate_y == $employee_date_of_joining_dt_y)) {

									$join_day_minus = $employee_date_of_joining_dt->format("d");

									$not_present_day = $join_day_minus - 1;
									$last_date = $employee_date_of_joining_dt->format("Y-m-d");

									$days_total1 = cal_days_in_month(CAL_GREGORIAN, $join_month, $join_year);

									$last_day_ofmonth = date("Y-m-t", strtotime($last_date));
									$strt_date = $join_year . '-' . $join_month . '-01';
									$end_date = $join_year . '-' . $join_month . '-' . $days_total1;
									//$calc_working_days = leaveDaysCount($strt_date, $end_date);
									$total_working_day_presnt = leaveDaysCount($last_date, $last_day_ofmonth);
									$leave_without_pay = $calc_working_days - $total_working_day_presnt;
									$calc_present_days = floatval($total_working_day_presnt) - (floatval($current_month_probLeave));

								} else {
									$calc_present_days = floatval($calc_working_days) - (floatval($current_month_leave));
								}

								$calc_balance_c_f = $calc_opening_bal - $calc_adjusted;
								if ($calc_balance_c_f < 0) {
									//$calc_leave_without_pay = abs($calc_balance_c_f);
									$calc_balance_c_f = 0;
								}
								
								//---START--if user take any sick leave - showing in present day
								if ($current_month_SickLeave > 0) {
									$calc_present_days = floatval($calc_present_days) - floatval($current_month_SickLeave);
								}
								//---END--

								//Calculate balance of sick leave--START
								$lwp = 0;
								$sick_balance_temp = 0;
								$used_total_sick_leave = $current_month_SickLeave + $used_prev_month_sick_leave;


								if($total_sick_leaqes > 0){
									$tempCalcOpeningSick = floatval(floatval($total_sick_leaqes) - floatval($used_prev_month_sick_leave));
									if($tempCalcOpeningSick > 0){
										$calc_opening_sick_balance = $tempCalcOpeningSick;
									}
								}

								if($calc_opening_sick_balance > 0){
									if($current_month_SickLeave > $calc_opening_sick_balance){
										$availed = $calc_opening_sick_balance;
										$lwp = floatval($current_month_SickLeave - $calc_opening_sick_balance);
										$sick_balance = 0;
									}else{
										$lwp = 0;
										$sick_balance = $calc_opening_sick_balance - $current_month_SickLeave;
										$availed = $current_month_SickLeave;
									}
								}else{
									$lwp = $current_month_SickLeave;
        							$availed = 0;	
								}
								

								/* if ($used_total_sick_leave > $total_sick_leaqes) {
									$availed = $total_sick_leaqes;
									$sick_balance = 0;
									$lwp = $used_total_sick_leave - $total_sick_leaqes;
									if($lwp > $current_month_SickLeave){
										$lwp = $current_month_SickLeave;
									}
								} else {
									$availed = $used_total_sick_leave;
									$sick_balance = $total_sick_leaqes - $used_total_sick_leave;
									$lwp = 0;
								} */

								if ($current_month_SickLeave > 0) {
									$calc_leave_without_pay += $lwp;
								}
								
								//If user is confirmed after 10th then sick leave will not show in probation months -- start
								if ($user_active_value['uacc_ext_confirmation_date'] != '') {
									$confirmation_dt_aftr_10 = $employee_date_of_probation_dt->format("Y-m");
									$generate_date = $generate_y . '-' . $generate_m . '-01 00:00:00';
									$generate_date = date("Y-m", strtotime($generate_date));
									if ($confirmation_dt_aftr_10 > $generate_date) {
										$availed = 0;
										$sick_balance = 0;
									} else {
										//calc sick leaves data as it is
									}
								}
								//If user is confirmed after 10th then sick leave will not show in probation months -- end

								/*IN OUT LESS PRESANT DAYS COUNT - ADD TO LWP DAYS start--04-05-2018----*/
								$getUserAllData = array();
								$getUserBirthdate = 0;
								$getUserAnniversaryDate = 0;

								$total_used_bir_leave_days = 0; //total used in month and total availed birthday leave
								$getUserBirthdayLeave = 0;
								$total_no_of_opening_bir = 0; //total opening birthday leave balance
								$total_birthday_leave = 0;
								$birthday_leave_balance = 0; //total birthday leave balance

								
								$getUserAllData = get_user_active_list($user_active_value["uacc_id"]); //Get user Data based on uacc id.
								$getUserBirthdate = $getUserAllData[0]['uacc_dob']; //get user birthdate is exits or not
								$getUserAnniversaryDate = $getUserAllData[0]['uacc_anniversary_dt']; //get user birthdate is exits or not
								
								$getUserBirthdayLeave = get_preference_setting();
								$total_birthday_leave = $getUserBirthdayLeave['birthday_leave']; //get total no of birthday leave into prefereace.

								if($getUserBirthdate){
									$total_no_of_opening_bir = $total_birthday_leave - $birthday_leave_used_no_of_day; //Opening Birthday leave Balance.
									$birthday_leave_balance = $total_birthday_leave - $birthday_leave_used_no_of_day; //Balance Birthday Leave
								}

								$total_used_ani_leave_days = 0;
								$total_anniversary_leave = 0; 
								$total_no_of_opening_anni = 0; //total opening anniversary leave balance
								$anniversary_leave_balance = 0; //total anniversary leave balance
								$total_anniversary_leave = $getUserBirthdayLeave['anniversary_leave']; //get total no of anni leave into prefereace.

								if($getUserAnniversaryDate){
									$total_no_of_opening_anni = $total_anniversary_leave - $anniversary_leave_used_no_of_day;
									$anniversary_leave_balance = $total_anniversary_leave - $anniversary_leave_used_no_of_day;
								}
								
								if (isset($get_user_avg_hours_array['monthly'])) {
									foreach ($get_user_avg_hours_array['monthly'] as $key => $value) {
										if (($user_active_value["uacc_id"] == $key) && ($calc_present_days != $value['present_day'])) {
											if ($calc_present_days > $value['present_day']) {
												/**Start birthday leave calculation */
												$this->db->select('leav_no_of_days'); 
												$this->db->from('leave_master');
												$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
												$this->db->where("leav_status", 2);
												$this->db->where('leav_is_delete', FALSE);
												$this->db->where("leav_primary_type", 8);
												$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
												$this->db->where($where);
												$temp_leave_data1 = $this->db->get();
												if ($temp_leave_data1->num_rows() > 0) {
													$return_data = $temp_leave_data1->row();
													$total_used_bir_leave_days = $return_data->leav_no_of_days; //get no of birthday leave used in month
													$birthday_leave_balance = 0;
													if($total_used_bir_leave_days){  //no of birthday leave to this condition true.
														$leave_cut = $calc_present_days - $value['present_day'];
														$calc_leave_without_pay += $leave_cut - $total_used_bir_leave_days;
														$calc_present_days = $value['present_day'];
														$birthday_leave_balance = $total_birthday_leave - $total_used_bir_leave_days; //Balance Birthday Leave
													}
												}else{
													$leave_cut = $calc_present_days - $value['present_day'];
													$calc_leave_without_pay += $leave_cut;
													$calc_present_days = $value['present_day'];
												}

												/* End Calculation Birthday leave */

												/**Start anniversary leave calculation */
												$this->db->select('leav_no_of_days'); 
												$this->db->from('leave_master');
												$this->db->where("leav_uacc_id", $user_active_value["uacc_id"]);
												$this->db->where("leav_status", 2);
												$this->db->where('leav_is_delete', FALSE);
												$this->db->where("leav_primary_type", 9);
												$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
												$this->db->where($where);
												$temp_leave_data1 = $this->db->get();
												if ($temp_leave_data1->num_rows() > 0) {
													$return_data = $temp_leave_data1->row();
													$total_used_ani_leave_days = $return_data->leav_no_of_days; //get no of anniversary leave
													$anniversary_leave_balance = 0;
													if($total_used_ani_leave_days){  //no of anniversary leave to this condition true.
														$leave_cut = $calc_present_days - $value['present_day'];
														$calc_leave_without_pay += $leave_cut - $total_used_ani_leave_days;
														$calc_present_days = $value['present_day'];
														$anniversary_leave_balance = $total_anniversary_leave - $total_used_ani_leave_days;
													}
												}else{
													$leave_cut = $calc_present_days - $value['present_day'];
													$calc_leave_without_pay += $leave_cut;
													$calc_present_days = $value['present_day'];
												}
												/* End Calculation Anniversary leave */
											}
										}
									}
								}

								/**Leave deduction on the basis of deviation in the total punched hours and PMS timesheet hours  */
								$get_admin_setting = get_admin_settings();//Check wheather pms leave deduciton is on or
								if($get_admin_setting->allow_pms_leave_deduction && $get_admin_setting->allow_pms_leave_deduction == 1){
									$pms_leave_deduction = pms_leave_deduction($employee_code, $startFinancialYear,$endFinancialYear, $generate_m ,$get_time_by_month_dt, $generate_end_date , $employee_date_of_probation_m);
								}elseif($user_active_value["allow_pms_leave_deduction"] == 1){   // check for the particular user allow_pms_leave_deduction
									$pms_leave_deduction = pms_leave_deduction($employee_code, $startFinancialYear,$endFinancialYear, $generate_m ,$get_time_by_month_dt, $generate_end_date , $employee_date_of_probation_m);
								}
								
								/*IN OUT LESS PRESANT DAYS COUNT - ADD TO LWP DAYS end------*/

								//hrm card not exists

								/*if hrm card not exists 14-08-2018*/

								if (!array_key_exists($employee_code, $less_hour_leave_count)) {
									$less_hours_lwp = floatval($calc_working_days);
								}

								/*IN OUT LESS HOURS COUNT - ADD TO LWP DAYS start--26-06-2018----*/

								if ($month_comp_leave > 0) {
									$less_hours_lwp -= $month_comp_leave;
								}
								
								$calc_leave_without_pay += floatval($less_hours_lwp);

								//if lwp is more then working days

								if (floatval($calc_leave_without_pay) > floatval($calc_working_days)) {
									$calc_leave_without_pay = $calc_working_days;
								}

								///
								if (($less_hours_lwp > 0) && (isset($less_hours_lwp))) {
									$calc_present_days = floatval($calc_present_days) - floatval($less_hours_lwp);
								}

								if ($calc_present_days < 0) {
									$calc_present_days = 0;
								}

								/*IN OUT LESS HOURS COUNT - ADD TO LWP DAYS start--26-06-2018----*/

								//Calculate balance of sick leave--END

								// If leave adjust greater than 0 then minus into leave without pay Added by chetan 12-09-2018
								if ($calc_current_adjusted > 0 && $calc_present_days == 0) {
									$calc_leave_without_pay = $calc_leave_without_pay - $calc_current_adjusted;
								}

								// If employee take sick leave then minus inot leave without pay Added by chetan 19-09-2018
								if ($current_month_SickLeave > 0 && $calc_present_days == 0) {
									$calc_leave_without_pay = $calc_leave_without_pay - $current_month_SickLeave;
								}
								if($pms_leave_deduction > 0){
									$calc_leave_without_pay += floatval($pms_leave_deduction);			
								}
								$el_opening_bal = $calc_opening_bal;
								//$el_adjusted = $calc_adjusted;
								$el_adjusted = $calc_current_adjusted;
								$el_el_encash = $calc_el_encash;
								$el_balance_c_f = $calc_balance_c_f;

								$atte_working_days = $calc_working_days;
								$atte_present_days = $calc_present_days;
								$atte_leave_without_pay = $calc_leave_without_pay;

								$cal_perform_allow = $cal_perform_bonus = $cal_other = $cal_professional_tax = $cal_provident_fund = $cal_esic = 0;
								$cal_basic = $cal_conveyance = $cal_medical = $cal_special = $cal_variable = $cal_leave_ded = 0;
								$cal_hra = $cal_lta = $cal_employer_esic = $cal_employee_esic = $salm_gross_earning = 0;
								$calc_tds_deduction = $calc_total_tds_deduction =  0;
								
								/* calculate appreciation */
								$this->db->select('t1.spal_increment_amount');
								$this->db->where('t1.spal_is_active', TRUE);
								$this->db->where('month(t1.spal_applicable_date)', $generate_m);
								$this->db->where('year(t1.spal_applicable_date)', $generate_y);
								$this->db->where('t1.spal_uacc_id', $user_active_value["uacc_id"]);
								$this->db->from('salary_performance_allowance t1');
								$temp_appreciation_data = $this->db->get();
								if ($temp_appreciation_data->num_rows() > 0) {
									$appreciation_data = $temp_appreciation_data->row_array();
									$cal_perform_bonus = $appreciation_data["spal_increment_amount"];
								}

								/* Leave without Pay minus from salary*/
								if ($atte_leave_without_pay > 0) {
									$cal_leave_ded = round((floatval($employee_salary) / (floatval($atte_working_days))) * $atte_leave_without_pay);
								}

								//Insert LWP leave in leave master table, Add by Yashpal
								if($atte_leave_without_pay > 0){
									$add_lwp_leave = addLwpLeave($user_active_value["uacc_id"], $get_time_by_month_dt, $generate_start_date->format("Y-m-d"), $generate_end_date->format("Y-m-d") ,$atte_leave_without_pay);
								}

								$join_late_deduct_amount = 0;
								$allowEpicDeduction = FALSE;

								if ($employee_salary > 0) {

									if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
										if (intval($salary_classes_data["scls_basic_type"]) === 1) {

											//If user join on 5th then first 4 days salary cut and count while basic

											$join_late_deduct_amount = round((floatval($employee_salary) / (floatval($atte_working_days))) * $leave_without_pay);

											//07-08-2018 calc basic salary on (total-lwp)*basic perc%
											$cal_basic = floatval(((floatval($employee_salary) - floatval($cal_leave_ded) - floatval($join_late_deduct_amount)) * floatval($salary_classes_data["scls_basic_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
											$cal_basic = floatval($salary_classes_data["scls_basic_value"]);
										}
									}

									$earningValue = floatval(floatval($employee_salary) - floatval($cal_leave_ded) - floatval($join_late_deduct_amount));

									if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
										if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
											$cal_conveyance = floatval((floatval($employee_salary) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
											$cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
										}
									}

									if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
										if (intval($salary_classes_data["scls_medical_type"]) === 1) {
											$cal_medical = floatval((floatval($employee_salary) * floatval($salary_classes_data["scls_medical_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
											$cal_medical = floatval($salary_classes_data["scls_medical_value"]);
										}
									}

									// PF calculation condition changed as per the discussion with the HR Department on 29-09-2026. As per the newly discussed requirements, there is no change in the existing PF contribution for Basic Wage up to $15,000; for Basic Wage above $15,000 and up to $25,000, PF contribution is calculated at 24% of the Basic Wage in total; and for Basic Wage above $25,000, the total PF contribution is capped at $6,000.
									$temp_cal_basic = $cal_basic;
									
									if ($cal_basic > 25000) {
										$temp_cal_basic = 25000;
									} 
									
									if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])){
										if (intval($salary_classes_data["scls_special_type"]) === 1) {
											$cal_special = floatval(( (floatval($cal_basic) - floatval($cal_leave_ded)) * floatval($salary_classes_data["scls_special_value"])) / 100);
											$cal_special = ($cal_special < 0) ? '0' : $cal_special;
											//$cal_special = floatval((floatval($employee_salary) * floatval($salary_classes_data["scls_special_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
											$cal_special = floatval($salary_classes_data["scls_special_value"]);
										}
									}

									if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
										if (intval($salary_classes_data["scls_hra_type"]) === 1) {
											$cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
											$cal_hra = floatval($salary_classes_data["scls_hra_value"]);
										}
									}

									if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
										if (intval($salary_classes_data["scls_lta_type"]) === 1) {
											$cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
											$cal_lta = floatval($salary_classes_data["scls_lta_value"]);
										}
									}
									
									if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
										if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
											//$cal_provident_fund = floatval((floatval($employee_salary) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
											$cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
											$cal_provident_fund = floatval($cal_provident_fund / 2);
										} elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
											$cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
											$cal_provident_fund = floatval($cal_provident_fund / 2);
										}
									}

									//ESIC related code
									$allowEpicDeduction = FALSE;

									//We are considering scls_esic_gross_limit values as a basic salary limit.
									$epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
									//Salary for ESIC chages from Gross salary to basic salary as per discussion with management on 05-04-2026. So, now we are calculating ESIC on basic salary instead of gross salary. Hence, we are passing basic salary in below condition for checking ESIC deduction eligibility.
									// $defaultGrossPay = ($employee_salary - round(floatval($cal_provident_fund)));
									if($cal_basic <= $epicSalaryLimit){
										$allowEpicDeduction = TRUE;
									}

									if (isset($salary_classes_data["scls_esic_type"]) && isset($salary_classes_data["scls_esic_value"])) {
										if (intval($salary_classes_data["scls_esic_type"]) === 1) {
											$cal_esic = floatval((floatval($employee_salary) * floatval($salary_classes_data["scls_esic_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_esic_type"]) === 2) {
											$cal_esic = floatval($salary_classes_data["scls_esic_value"]);
										}
									}

									if (floatval($el_el_encash) > 0) {
										//$ear_el_encash_amount = (floatval($employee_salary) / (floatval($atte_working_days))) * $el_el_encash;
										$ear_el_encash_amount = (floatval($cal_basic) / (floatval($atte_working_days))) * $el_el_encash;
										$ear_el_encash_amount = round($ear_el_encash_amount);
									}
								}

								/*check and add deduction credited - 27 april start*/
								if ($user_active_value['uacc_ext_deduction_bonus_month'] != NULL) {
									$uacc_ext_deduction_bonus_month = DateTime::createFromFormat('d-F-Y', "01-" . $user_active_value['uacc_ext_deduction_bonus_month']);

									$uacc_ext_deduction_bonus_month = $uacc_ext_deduction_bonus_month->format('Y-m-d');
									$temp_generate_start_date1 = $temp_generate_start_date->format('Y-m-d');

									if ($uacc_ext_deduction_bonus_month == $temp_generate_start_date1) {
										$ear_deduction_credit = $user_active_value['uacc_ext_deduction_bonus'];
									}
								}
								/*check and add deduction credited - 27 april end*/

								//calculation performance allowance
								//$cal_perform_allow = $employee_salary - ($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);

								/**Start calculation salm_gross_earning Total Gross */
								$salm_gross_earning = floatval($employee_salary - floatval($cal_leave_ded) - floatval($join_late_deduct_amount) - $cal_provident_fund);
								$salm_gross_earning = round($salm_gross_earning);

								/** End salm_gross_earning Total Gross count */

								//PASS Uacc_id Flage
								if($allowEpicDeduction === TRUE){
									if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
										if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
											$cal_employer_esic = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
											$cal_employer_esic = (floatval($cal_basic) - floatval($salary_classes_data["scls_esic_employer_value"]));
										}
									}
									$esicUSerGross = round($salm_gross_earning - floatval($cal_employer_esic));
									$salm_gross_earning = 0;
									$salm_gross_earning = round(floatval($esicUSerGross));
									if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_value"])) {
										if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
											$cal_employee_esic = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
											$cal_employee_esic = (floatval($cal_basic) - floatval($salary_classes_data["scls_esic_employee_value"]));
										}
									}
								}else{
									$cal_employer_esic = floatval(0.0);
									$cal_employee_esic = floatval(0.0);
								}
								//End ESIC calculation

								/**Start calculation professional tax */
								$professionalTaxArray = $this->config->item("professionalTaxArray");
								if(!empty($professionalTaxArray)){
									foreach ($professionalTaxArray as $key => $ptValue) {
										$startSalary = $endSalary = NULL;
										$startSalary = $ptValue['startSalary'];
										$endSalary = $ptValue['endSalary'];
										if( ($salm_gross_earning > $startSalary && $salm_gross_earning < $endSalary) || ($salm_gross_earning == $startSalary || $salm_gross_earning == $endSalary) ){
											$cal_professional_tax = floatval($ptValue['value']);
											break;
										}
									}
								}
								/** End professional tax count */

								/** START TDS DEDUCTION */

								// Get the user tds amount to deduct

								$getTdsDeduction = getTDSDeduction($employee_code, $generate_y , $generate_m);
								$calc_tds_deduction = isset($getTdsDeduction['month_tds_amount']) ? $getTdsDeduction['month_tds_amount'] : 0;
								$calc_total_tds_deduction = isset($getTdsDeduction['total_tds_amount']) ? $getTdsDeduction['total_tds_amount'] : 0;
								/** END TDS DEDUCTION */

								// $cal_professional_tax = $salary_classes_data["scls_professional_tax_value"];
								// $salary_classes_data["scls_esic_employee_type"]

								$ear_basic = $cal_basic;
								$ear_conveyance = $cal_conveyance;
								$ear_hra = $cal_hra;
								$ear_lta = $cal_lta;
								$ear_medical = $cal_medical;
								$ear_special = $cal_special;
								$ear_perform_allow = $cal_perform_allow;
								$ear_perform_bonus = $cal_perform_bonus;
								$ear_other = $cal_other;

								$totalEarningCal = ($ear_basic + $ear_conveyance + $ear_hra + $ear_lta + $ear_medical + $ear_special);
								
								/* calculate salary deduction policy amount */
								if ($employee_deduction_policy && ($generate_start_date <= $employee_deduction_end_date_dt)) {
									/* EL cash amount not included into deduction policy */
									$calc_deduction_policy_amount = round((($employee_salary) * $employee_deduction_rate) / 100);
								}

								/*calculate same month join user add in deduction amount - ex: join date:08-08-2018  09-08-2018*/
								$calc_late_join_deduction = 0;
								if ($leave_without_pay && ($leave_without_pay > 0)) {
									$calc_late_join_deduction = $join_late_deduct_amount;
								}

								$ded_leave_ded = $cal_leave_ded;
								$ded_professional_tax = $cal_professional_tax;
								$ded_provident_fund = $cal_provident_fund;
								$ded_employer_esic = $cal_employer_esic;
								$ded_employee_esic = $cal_employee_esic;
								$ded_tds_ded = $calc_tds_deduction;
								$ded_total_tds_ded = $calc_total_tds_deduction;
								//$ded_esic = $cal_esic;
								$ded_esic = 0;
								$salm_late_join_deduction = 0;
								$ded_deduction_policy_amount = $calc_deduction_policy_amount;
								$salm_late_join_deduction = $calc_late_join_deduction;

								$cal_total_ded = round(floatval($ded_leave_ded) + floatval($ded_professional_tax) + floatval($ded_deduction_policy_amount) + floatval($ded_provident_fund * 2) + floatval($ded_employer_esic) + floatval($ded_employee_esic) + floatval($ded_esic)) + floatval($calc_late_join_deduction);  // $calc_late_join_deduction added by chetan
				
								// $totalEarningDeductionCal = round($totalEarningCal + $cal_total_ded); // removed the this for the calculation of the Income tax deduction
								$totalEarningDeductionCal = round($totalEarningCal + $cal_total_ded);
								$cal_total_ded +=  floatval($ded_tds_ded);
								
								//Calculate Special Allowance and Performance Allowance
								if ($ear_special == 0) {
									if($totalEarningDeductionCal > $employee_salary){
										$ear_special = 0;
									}else{
										$ear_special = ($employee_salary - $totalEarningDeductionCal);
									}
									$ear_spe_perform = $ear_special;
								}else{
									if($employee_salary > $totalEarningDeductionCal){
										$ear_perform_allow = ($employee_salary - $totalEarningDeductionCal);
									}
									$ear_spe_perform = $ear_perform_allow;
								}
								
								//$cal_total_earning = $ear_basic + $ear_conveyance + $ear_hra + $ear_lta + $ear_medical + $ear_special + $ear_perform_allow;

								$cal_total_earning = $totalEarningDeductionCal + $ear_spe_perform;
								
								/**Calculate Conveyance Allowance and Medical Allowance if total Earning amount is more than employee salary */
								if($cal_total_earning > $employee_salary){
									$percentCount = 70;
									$cal_total_earning = ($cal_total_earning - $ear_medical - $ear_conveyance);
									$cal_total_earning = round($cal_total_earning, 2);
									$getRemainingAmount = floatval($employee_salary - $cal_total_earning);
									$getRemainingAmount = round($getRemainingAmount, 2);
									$ear_medical = floatval($getRemainingAmount) * floatval($percentCount / 100);
									$ear_medical = round($ear_medical, 2);
									$ear_conveyance = floatval($getRemainingAmount - $ear_medical);
									$ear_conveyance = round($ear_conveyance, 2);
									$cal_total_earning = round( ($cal_total_earning + $getRemainingAmount));

									//in showing nagative value to appy this condition for trainee class 
									if($ear_conveyance < 0){
										$ear_conveyance = 0;
									}
									if($ear_medical < 0){
										$ear_medical = 0;
									}
								}
								
								$cal_total_earning_with_addition = $cal_total_earning + $ear_perform_bonus + $ear_deduction_credit + $ear_other + $ear_el_encash_amount;

								$cal_total_earning_addition_without_basic = $ear_perform_bonus + $ear_deduction_credit + $ear_other + $ear_el_encash_amount;

								if ($cal_total_earning >= $cal_total_ded) {
									$cal_net_amount = floatval($cal_total_earning_with_addition - ($cal_total_ded));
								} else {
									$cal_net_amount = 0;
								}
								
								$ded_total_ded = $cal_total_ded;
								$net_amount = $cal_net_amount;
								$total_earning = $cal_total_earning;
								$total_earning_with_addition = $cal_total_earning_with_addition;

								// 28-10-17 start count lead to next month
								if (isset($lead_to_next_month_select) && !empty($lead_to_next_month_select) && $lead_to_next_month_select == 1) {
									if (isset($employee_date_of_joining_dt_for_lead) && !empty($employee_date_of_joining_dt_for_lead)) {
										$employee_date_of_joining_dt_for_lead_d = $employee_date_of_joining_dt_for_lead->format("d");
										$employee_date_of_joining_dt_for_lead_m = $employee_date_of_joining_dt_for_lead->format("F");
										$employee_date_of_joining_dt_for_lead_y = $employee_date_of_joining_dt_for_lead->format("Y");
										$employee_date_of_joining_dt_for_lead = $employee_date_of_joining_dt_for_lead->format("Y-m-d");
										if ($employee_date_of_joining_dt_for_lead_m == $req_month && $employee_date_of_joining_dt_for_lead_y == $req_year) {
											if ($employee_date_of_joining_dt_for_lead_d > $get_preference_setting["pref_date"]) {
												$lead_to_next_month = $net_amount;
											}
										}
									}
								}
								// 28-10-17 end

								/************16 April - credited amount till generated month -- START*/

								$credited_amount = NULL;
								$get_ear_basic = $get_ear_conveyance = $get_ear_hra = $get_ear_lta = $get_ear_medical = $get_ear_special = $get_ear_perform_allow = $get_ear_perform_bonus = $get_ear_deduction_credit = $get_ear_el_encash_amount = $get_ear_professional_tax = $get_ear_provident_fund = $get_ear_leave_ded = $get_salm_ded_employer_esic = $get_salm_ded_employee_esic = 0;

								$generate_salary_for_current_month = false;
								if ($generate_m >= 1 && $generate_m <= 3) {
									$generate_salary_for_current_month = true;
								}

								//calc total prev credited amount
								$this->db->select('*');
								$this->db->from('salary_master');
								$this->db->where("uacc_id", $user_active_value["uacc_id"]);

								if ($generate_salary_for_current_month == true) {
									$where = '((salm_year_id = ' . $generate_y . ' and salm_month_id < ' . $generate_m . ') or (salm_year_id = ' . $req_prev_y . ' and salm_month_id >= 4))';
								} else {
									$where = '(salm_year_id = ' . $generate_y . ' and salm_month_id < ' . $generate_m . ' and salm_month_id > 3)';
								}

								$this->db->where($where);
								$temp_total_credited_amount = $this->db->get();
								if ($temp_total_credited_amount->num_rows() > 0) {
									$total_credited_amount = $temp_total_credited_amount->result_array();
									foreach ($total_credited_amount as $key => $value) {
										$credited_amount += $value['salm_net_amount'];
										$get_ear_basic += $value['salm_ear_basic'];
										$get_ear_conveyance += $value['salm_ear_conveyance'];
										$get_ear_hra += $value['salm_ear_hra'];
										$get_ear_lta += $value['salm_ear_lta'];
										$get_ear_medical += $value['salm_ear_medical'];
										$get_ear_special += $value['salm_ear_special'];
										$get_ear_perform_allow += $value['salm_ear_perform_allow'];
										$get_ear_perform_bonus += $value['salm_ear_perform_bonus'];
										$get_ear_deduction_credit += $value['salm_ear_deduction_credit'];
										$get_ear_el_encash_amount += $value['salm_ear_el_encash_amount'];
										$get_ear_leave_ded += $value['salm_ded_leave_ded'];
										$get_ear_professional_tax += $value['salm_ded_professional_tax'];
										$get_ear_provident_fund += $value['salm_ded_provident_fund'];
										$get_salm_ded_employer_esic += $value['salm_ded_employer_esic'];
										$get_salm_ded_employee_esic += $value['salm_ded_employee_esic'];
									}
								}

								//Add current month net amount
								$credited_amount += $net_amount;
								$get_ear_basic += $ear_basic;
								$get_ear_conveyance += $ear_conveyance;
								$get_ear_hra += $ear_hra;
								$get_ear_lta += $ear_lta;
								$get_ear_medical += $ear_medical;
								$get_ear_special += $ear_special;
								$get_ear_perform_allow += $ear_perform_allow;
								$get_ear_perform_bonus += $ear_perform_bonus;
								$get_ear_deduction_credit += $ear_deduction_credit;
								$get_ear_el_encash_amount += $ear_el_encash_amount;
								$get_ear_professional_tax += $ded_professional_tax;
								$get_ear_provident_fund += $ded_provident_fund;
								$get_ear_leave_ded += $ded_leave_ded;
								$get_salm_ded_employer_esic += $ded_employer_esic;
								$get_salm_ded_employee_esic += $ded_employee_esic;

								$salm_total_credited_amount = $credited_amount;
								$salm_total_basic = $get_ear_basic;
								$salm_total_conveyance = $get_ear_conveyance;
								$salm_total_hra = $get_ear_hra;
								$salm_total_lta = $get_ear_lta;
								$salm_total_medical = $get_ear_medical;
								$salm_total_special = $get_ear_special;
								$salm_total_perform_allow = $get_ear_perform_allow;
								$salm_total_perform_bonus = $get_ear_perform_bonus;
								$salm_total_deduction_credit = $get_ear_deduction_credit;
								$salm_total_encash_amount = $get_ear_el_encash_amount;
								$salm_total_professional_tax = $get_ear_professional_tax;
								$salm_total_provident_fund = $get_ear_provident_fund;
								$salm_total_leave_ded = $get_ear_leave_ded;
								$salm_total_employer_esic_ded = $get_salm_ded_employer_esic;
								$salm_total_employee_esic_ded = $get_salm_ded_employee_esic;

								//16-08-2018 if HRM id wrong and leave deduction goes high
								if ($total_earning_with_addition < $ded_total_ded) {
									$ded_total_ded = $total_earning_with_addition;
								}

								$ear_basic = ($ear_basic < 0) ? '0' : $ear_basic;
								$ded_provident_fund = ($ded_provident_fund < 0) ? '0' : $ded_provident_fund;

								/************16 April - credited amount till generated month -- END*/

								$generated_salary_data = array(
									"user" => $user_active_value,
									"generate_start_date" => $generate_start_date,
									"generate_m" => $generate_m,
									"generate_y" => $generate_y,
									"req_next_year_dt" => $req_next_year_dt,
									"req_next_d" => $req_next_d,
									"req_next_m" => $req_next_m,
									"req_next_y" => $req_next_y,
									"req_prev_year_dt" => $req_prev_year_dt,
									"req_prev_year_dt" => $req_prev_d,
									"req_prev_year_dt" => $req_prev_m,
									"req_prev_year_dt" => $req_prev_y,
									"current_DB_KEY" => $current_DB_KEY,
									"current_quarter_list" => $current_quarter_list,
									"current_month_index_in_quarter" => $current_month_index_in_quarter,
									"employee_code" => $employee_user_code,
									"employee_name" => $employee_name,
									"employee_department" => $employee_department,
									"employee_designation" => $employee_designation,
									"employee_bank" => $employee_bank,
									"employee_bank_account_no" => $employee_bank_account_no,
									"employee_bank_isfc_code" => $employee_bank_isfc_code,
									"employee_date_of_joining_dt" => $employee_date_of_joining_dt,
									"employee_date_of_joining" => $employee_date_of_joining,
									"employee_salary" => $employee_salary,
									"status" => $status,
									"uacc_ext_join_status" => $uacc_ext_join_status,
									"el_opening_bal" => $el_opening_bal,
									"el_adjusted" => $el_adjusted,
									"el_el_encash" => $el_el_encash,
									"el_balance_c_f" => $el_balance_c_f,
									"atte_working_days" => $atte_working_days,
									"atte_present_days" => $atte_present_days,
									"atte_leave_without_pay" => $atte_leave_without_pay,
									"ear_basic" => $ear_basic,
									"ear_conveyance" => $ear_conveyance,
									"ear_hra" => $ear_hra,
									"ear_lta" => $ear_lta,
									"ear_medical" => $ear_medical,
									"ear_special" => $ear_special,
									"ear_perform_allow" => $ear_perform_allow,
									"ear_perform_bonus" => $ear_perform_bonus,
									"ear_other" => $ear_other,
									"ear_el_encash_amount" => $ear_el_encash_amount,
									"ded_leave_ded" => $ded_leave_ded,
									"ded_tds_ded" => $ded_tds_ded,
									"ded_professional_tax" => $ded_professional_tax,
									"ded_provident_fund" => $ded_provident_fund,
									"ded_employer_esic" => $ded_employer_esic,
									"ded_employee_esic" => $ded_employee_esic,
									"ded_esic" => $ded_esic,
									"ded_deduction_policy_amount" => $ded_deduction_policy_amount,
									"deduction_rate" => $employee_deduction_rate,
									"ded_total_ded" => $ded_total_ded,
									"net_amount" => $net_amount,
									"ear_total_basic" => $salm_total_basic,
									"ear_total_conveyance" => $salm_total_conveyance,
									"ear_total_hra" => $salm_total_hra,
									"ear_total_lta" => $salm_total_lta,
									"ear_total_medical" => $salm_total_medical,
									"ear_total_special" => $salm_total_special,
									"ear_total_perform_allow" => $salm_total_perform_allow,
									"ear_total_perform_bonus" => $salm_total_perform_bonus,
									"ear_total_deduction_credit" => $salm_total_deduction_credit,
									"ear_total_encash_basic" => $salm_total_encash_amount,
									"ded_total_professional_tax" => $salm_total_professional_tax,
									"ded_total_provident_fund" => $salm_total_provident_fund,
									"ded_total_leave_ded" => $salm_total_leave_ded,
									"ded_total_tds_ded" => $ded_total_tds_ded,
									"ded_total_employer_esic_ded" => $salm_total_employer_esic_ded,
									"ded_total_employee_esic_ded" => $salm_total_employee_esic_ded,
									"total_earning" => $total_earning_with_addition,
									"gross_earning" => $salm_gross_earning,
								);
								$db_salm_data = array(
									"salm_month_id" => $generate_m,
									"salm_year_id" => $generate_y,
									"salm_month_year_title" => $generate_start_date->format("F") . "-" . $generate_start_date->format("Y"),
									"salm_employee_code" => $employee_user_code,
									"salm_employee_name" => $employee_name,
									"salm_employee_department" => $employee_department,
									"salm_employee_designation" => $employee_designation,
									"salm_employee_status" => $status,
									"salm_employee_bank" => $employee_bank,
									"salm_employee_bank_account_no" => $employee_bank_account_no,
									"salm_employee_bank_isfc_code" => $employee_bank_isfc_code,
									"salm_employee_date_of_joining" => $employee_date_of_joining,
									"salm_employee_pan_no" => $employee_pan_no,
									"salm_el_opening_bal" => $el_opening_bal,
									"salm_el_adjusted" => $el_adjusted,
									"salm_el_encash" => $el_el_encash,
									"salm_el_balance_c_f" => $el_balance_c_f,
									"salm_sick_balance" => $sick_balance,
									"salm_sick_availed" => $availed,
									"salm_sick_availed_month" => $current_month_SickLeave,
									"salm_sick_opening_bal" => $calc_opening_sick_balance,
									"salm_birth_balance" => $birthday_leave_balance,
									"salm_birth_availed" => $total_used_bir_leave_days,
									"salm_birth_availed_month" => $total_used_bir_leave_days,
									"salm_birth_opening_bal" => $total_no_of_opening_bir,
									"salm_anni_balance" => $anniversary_leave_balance,
									"salm_anni_availed" => $total_used_ani_leave_days,
									"salm_anni_availed_month" => $total_used_ani_leave_days,
									"salm_anni_opening_bal" => $total_no_of_opening_anni,
									"salm_atte_working_days" => $atte_working_days,
									"salm_atte_present_days" => $atte_present_days,
									"salm_atte_leave_without_pay" => $atte_leave_without_pay,
									"salm_ear_basic" => $ear_basic,
									"salm_ear_conveyance" => $ear_conveyance,
									"salm_ear_hra" => $ear_hra,
									"salm_ear_lta" => $ear_lta,
									"salm_ear_medical" => $ear_medical,
									"salm_ear_special" => $ear_special,
									"salm_ear_perform_allow" => $ear_perform_allow,
									"salm_ear_perform_bonus" => $ear_perform_bonus,
									"salm_ear_deduction_credit" => $ear_deduction_credit,
									"salm_ear_other" => $ear_other,
									"salm_ear_el_encash_amount" => $ear_el_encash_amount,
									"salm_ded_leave_ded" => $ded_leave_ded,
									"salm_tds_ded" => $ded_tds_ded,
									"salm_total_tds_ded" => $ded_total_tds_ded,
									"salm_ded_professional_tax" => $ded_professional_tax,
									"salm_ded_provident_fund" => $ded_provident_fund,
									"salm_ded_employer_provident_fund" => $ded_provident_fund,
									"salm_ded_employer_esic" => $ded_employer_esic,
									"salm_ded_employee_esic" => $ded_employee_esic,
									"salm_ded_esic" => $ded_esic,
									"salm_ded_deduction_policy_amount" => $ded_deduction_policy_amount,
									"salm_ded_deduction_rate" => $employee_deduction_rate,
									"salm_ded_total_ded" => $ded_total_ded,
									"salm_net_amount" => $net_amount,
									//"salm_total_earning" => $total_earning,
									"salm_earning_val" => $earningValue,
									"salm_total_earning" => $total_earning_with_addition,
									"salm_gross_earning" => $salm_gross_earning,
									"salm_total_credited_amount" => $salm_total_credited_amount,
									"salm_total_basic" => $salm_total_basic,
									"salm_total_conveyance" => $salm_total_conveyance,
									"salm_total_hra" => $salm_total_hra,
									"salm_total_lta" => $salm_total_lta,
									"salm_total_medical" => $salm_total_medical,
									"salm_total_special" => $salm_total_special,
									"salm_total_perform_allow" => $salm_total_perform_allow,
									"salm_total_perform_bonus" => $salm_total_perform_bonus,
									"salm_total_deduction_credit" => $salm_total_deduction_credit,
									"salm_total_encash_amount" => $salm_total_encash_amount,
									"salm_total_professional_tax" => $salm_total_professional_tax,
									"salm_total_provident_fund" => $salm_total_provident_fund,
									"salm_total_leave_ded" => $salm_total_leave_ded,
									"salm_total_employer_esic_ded" => $salm_total_employer_esic_ded,
									"salm_total_employee_esic_ded" => $salm_total_employee_esic_ded,
									"salm_updated_date" => date("Y-m-d H:i:s"),
									"salm_automated_data" => serialize($generated_salary_data),
									"lead_to_next_month" => $lead_to_next_month, // 28-10-17
									"salm_uan_no" => $uan_number, // 21-6-18
									"salm_current_ctc" => $current_ctc, // 21-6-18
									"salm_late_join_deduction" => $salm_late_join_deduction, // 05-09-18

								);

								/* save salary information in database */
								$salary_master_id = null;
								$this->db->select('id');
								$this->db->from('salary_master');
								$this->db->where("salm_year_id", $generate_y);
								$this->db->where("salm_month_id", $generate_m);
								$this->db->where("uacc_id", $user_active_value["uacc_id"]);
								$temp_salary_master_data = $this->db->get();
								if ($temp_salary_master_data->num_rows() > 0) {
									$salary_master_data = $temp_salary_master_data->row_array();
									$salary_master_id = $salary_master_data["id"];
									$this->db->where("id", $salary_master_id);
									if ($this->db->update('salary_master', $db_salm_data)) {
										$is_salary_created = true;
										/*if ($this->generated_salary_pdf($salary_master_id)) {
											$is_salary_created = true;
										}*/
									}
								} else {
									$db_salm_data += array(
										"uacc_id" => $user_active_value["uacc_id"],
										"salm_created_date" => date("Y-m-d H:i:s"),
									);
									if ($this->db->insert('salary_master', $db_salm_data)) {
										$salary_master_id = $this->db->insert_id();
										$is_salary_created = true;
										/*if ($this->generated_salary_pdf($salary_master_id)) {
											$is_salary_created = true;
										}*/
									}
								}

								if ($is_salary_created) {

								} else {
									//$return_value = false;
									$this->auth->set_error_message("Error in " . $employee_name . " salary generate");
								}
							} else {
								//$return_value = false;
								$this->auth->set_error_message("Employee " . $employee_name . " appraisal salary has been not found");
							}
						} else {
							//$return_value = false;
							$this->auth->set_error_message("Employee " . $employee_name . " salary class has been not found");
						}
					}
				}
				if ($return_value) {
					$this->auth->set_status_message("Salary has been created");
				} else {
					$this->auth->set_error_message("Error has been encounter in salary generate");
				}
			} catch (Exception $exc) {
				$return_value = false;
				$this->auth->set_error_message($exc->getTraceAsString());
			}
		} else {
			$return_value = false;
			$this->auth->set_error_message("No active user list found");
		}
		return $return_value;
	}

	public function generated_salary_pdf1($id = null) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->select('*');
			$this->db->from('salary_master');
			$this->db->where("id", $id);
			$temp_salary_master_data = $this->db->get();
			if ($temp_salary_master_data->num_rows() > 0) {
				try {
					$salm_aws_folder = $salm_aws_sal_slip = $awsSalRecord = NULL;
					$this->load->library('Pdf');
					$this->load->library('numbertowords');
					$salary_master_data = $temp_salary_master_data->row_array();
					$user_documents_path = $this->config->item("user_documents_path");
					$name = explode(" ", $salary_master_data["salm_employee_name"]);
					$first_name = ucfirst($name[0]);
					$last_name = ucfirst($name[1]);
					
					$generate_y = $salary_master_data["salm_year_id"];
					$generate_m = $salary_master_data["salm_month_id"];
					$uacc_id = $salary_master_data["uacc_id"];
					$salm_aws_folder = $user_value["salm_aws_folder"];
					$salm_aws_sal_slip = $user_value["salm_aws_sal_slip"];

					$salm_aws_folder = (empty($salm_aws_folder)) ? $this->employee_folder_name.$this->salary_folder_name.$generate_y."/".$generate_m."/" : $salm_aws_folder;
					
					$salm_aws_sal_slip = (empty($salm_aws_sal_slip)) ? $uacc_id . "-" . $first_name . "-" . $last_name . ".pdf" : $salm_aws_sal_slip;

					$desination_path = $user_documents_path . $generate_y . "/";
					if (!file_exists($desination_path)) {
						mkdir($desination_path);
					}
					$desination_path = $desination_path . $generate_m . "/";
					if (!file_exists($desination_path)) {
						mkdir($desination_path);
					}
					$desination_path = $desination_path . $uacc_id . "-" . $first_name . "-" . $last_name . ".pdf";
					if (file_exists($desination_path)) {
						unlink($desination_path);
					}

					$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
					$pdf->SetPrintHeader(false);
					$pdf->SetPrintFooter(false);
					$pdf->SetTitle('SDL');
					//$pdf->SetHeaderMargin(30);
					$pdf->SetTopMargin(10);
					$pdf->setFooterMargin(20);
					$pdf->SetAutoPageBreak(true);
					$pdf->SetAuthor("Salary slip " . $salary_master_data["salm_month_year_title"] . ' - SDL');
					$pdf->SetDisplayMode('real', 'default');
					$pdf->SetFont('helvetica', '', 10);
					$pdf->AddPage();

					$salary_master_data['salm_net_amount_word'] = $this->numbertowords->convert_number($salary_master_data['salm_net_amount']);
					$html = $this->load->view('templates/salary_tpl', $salary_master_data, TRUE);
					// output the HTML content
					$pdf->writeHTML($html, true, false, true, false, '');
					$pdf->Output(FCPATH . $desination_path, 'F');
					$return_value = true;

					//If ENVIRONMENT is production, then upload on Aws s3 bucket
					if(ENVIRONMENT == "production"){
						$aws_s3_response = $this->uploadSalSlipAwsBucket($salm_aws_folder, $salm_aws_sal_slip, $desination_path);
						if($aws_s3_response){
							//Update aws folder and file name
							$awsSalRecord = array(
								"salm_aws_folder" => $salm_aws_folder,
								"salm_aws_sal_slip" => $salm_aws_sal_slip,
							);
							$this->db->where('uacc_id', $uacc_id);
							$this->db->where('salm_year_id', $generate_y);
							$this->db->where('salm_month_id', $generate_m);
							$this->db->update("salary_master", $awsSalRecord);
							if (file_exists($desination_path)) {
								unlink($desination_path);
							}
						}else{
							$this->auth->set_error_message("Salary slip uploading failed on Aws s3 bucket " . $generate_m ."-". $generate_y);
							//Update aws folder and file name as NULL
							$awsSalRecord = array(
								"salm_aws_folder" => NULL,
								"salm_aws_sal_slip" => NULL,
							);
							$this->db->where('salm_year_id', $generate_y);
							$this->db->where('salm_month_id', $generate_m);
							$this->db->update("salary_master", $awsSalRecord);
							//Remove all uploading file
							//$removeS3File = $this->s3_upload->delete_s3_file($salm_aws_folder);
							return FALSE;
						}
					}
				} catch (Exception $exc) {
					$return_value = false;
					$this->auth->set_error_message($exc->getTraceAsString());
				}
			}
		}
		return $return_value;
	}

	//Upload salary slip on s3 bucket
	public function uploadSalSlipAwsBucket($s3_folder_name, $s3_file, $destination){
		$return_data = FALSE;
		//Remove previous file from s3 bucket
		/*$delS3File = $s3_folder_name.$s3_file;
		$removeS3File = $this->s3_upload->delete_s3_file($delS3File);*/
		//Upload s3 file, para1 = file destination, para2 = s3 folder name, para3 = s3 file, para4 = s3 file for remove first
		$upload = $this->s3_upload->upload_file($destination, $s3_folder_name, $s3_file, $s3_file);
		if($upload){
			$return_data = TRUE;
		}
		return $return_data;
	}

	public function generated_salary_pdf_for_all_emp() {
		$this->load->library('numbertowords');
		$return_value = FALSE;
		try {
			$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $this->input->post("req_view_month") . "/" . $this->input->post("req_view_year"));
			$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
			$generate_end_date = new Datetime($generate_start_date->format("Y-m-t") . " 23:59:59");
			$generate_m = $generate_start_date->format("m");
			$generate_y = $generate_start_date->format("Y");
	
			$this->db->select('id');
			$this->db->from('salary_master');
			$this->db->where("salm_year_id", $generate_y);
			$this->db->where("salm_month_id", $generate_m);
			$temp_salary_master_data = $this->db->get();
			if ($temp_salary_master_data->num_rows() == 0) {
				$this->auth->set_error_message("Salary has been not generated of selected month year");
			} else {
				$get_salary_generated_list = $this->get_salary_generated_list($generate_m,$generate_y);
				//$number = 1;
				foreach ($get_salary_generated_list as $user_key => $user_value) {
					$uacc_id = $first_name = $last_name = $salm_aws_folder = $salm_aws_sal_slip = $awsSalRecord = NULL;
					$uacc_id = $user_value["uacc_id"];
					$first_name = ucfirst($user_value["first_name"]);
					$last_name = ucfirst($user_value["last_name"]);
					$salm_aws_folder = $user_value["salm_aws_folder"];
					$salm_aws_sal_slip = $user_value["salm_aws_sal_slip"];

					$salm_aws_folder = (empty($salm_aws_folder)) ? $this->employee_folder_name.$this->salary_folder_name.$generate_y."/".$generate_m."/" : $salm_aws_folder;
					
					$salm_aws_sal_slip = (empty($salm_aws_sal_slip)) ? $uacc_id . "-" . $first_name . "-" . $last_name . ".pdf" : $salm_aws_sal_slip;
	
					$this->db->select('*');
					$this->db->from('salary_master');
					$this->db->where("uacc_id", $user_value["uacc_id"]);
					$this->db->where("salm_year_id", $generate_y);
					$this->db->where("salm_month_id", $generate_m);
					$this->db->where("hold_id", NULL); //17-08-2018 DHRUMI
					$temp_salary_master_data1 = $this->db->get();
					if ($temp_salary_master_data1->num_rows() > 0) {
						$this->load->library('Pdf');
						$salary_master_data = $temp_salary_master_data1->row_array();
						$user_documents_path = $this->config->item("user_documents_path");
	
						// Always use an absolute local path.  The old code created the
						// directory relative to PHP's working directory but asked TCPDF
						// to write under FCPATH, which caused "Unable to create output file".
						$relative_dir = rtrim($user_documents_path, '/') . '/' . $generate_y . '/' . $generate_m . '/';
						$absolute_dir = FCPATH . $relative_dir;
						if (!is_dir($absolute_dir) && !mkdir($absolute_dir, 0775, TRUE) && !is_dir($absolute_dir)) {
							throw new RuntimeException('Unable to create salary PDF directory: ' . $absolute_dir);
						}
						if (!is_writable($absolute_dir)) {
							throw new RuntimeException('Salary PDF directory is not writable: ' . $absolute_dir);
						}
						$desination_path = $absolute_dir . $salm_aws_sal_slip;
						if (file_exists($desination_path) && !unlink($desination_path)) {
							throw new RuntimeException('Unable to replace salary PDF: ' . $desination_path);
						}
						$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
						$pdf->SetPrintHeader(false);
						$pdf->SetPrintFooter(false);
						$pdf->SetTitle('SDL');
						//$pdf->SetHeaderMargin(30);
						$pdf->SetTopMargin(10);
						$pdf->setFooterMargin(20);
						$pdf->SetAutoPageBreak(true);
						$pdf->SetAuthor("Salary slip " . $salary_master_data["salm_month_year_title"] . ' - SDL');
						$pdf->SetDisplayMode('real', 'default');
						$pdf->SetFont('helvetica', '', 10);
						$pdf->AddPage();
						$salary_master_data['salm_net_amount_word'] = $this->numbertowords->convert_number($salary_master_data['salm_net_amount']);
						$html = $this->load->view('templates/salary_tpl', $salary_master_data, TRUE);
						// output the HTML content
						$pdf->writeHTML($html, true, false, true, false, '');
						$pdf->Output($desination_path, 'F');
						$return_value = true;

						// Local HRMS mode deliberately retains the PDF; no S3 upload is
						// required for Pay Slip view or download.
					}
					//$number++;
				}

				$this->db->select('id');
				$this->db->from('salary_master');
				$this->db->where("hold_id", 2); //20-08-2018 DHRUMI
				$temp_salary_master_data1 = $this->db->get();
				if ($temp_salary_master_data1->num_rows() > 0) {
					$salary_master_data_array = $temp_salary_master_data1->result_array();
					foreach ($salary_master_data_array as $key => $value) {
						$pdf_g = $this->generated_salary_pdf1($value['id']);
					}
					if ($pdf_g) {
						$return_value = true;
					} else {
						$return_value = false;
					}
				}
			}
			if ($return_value) {
				$this->auth->set_status_message("Salary slip has been generated");
	
				/*Insert salary creadited table with credited month and year*/
				$credited_applicable_date = $generate_y."-".$generate_m."-01 00:00:00";
				$credited_data = array(
					'month' => $generate_m,
					'year' => $generate_y,
					'credited_applicable_date' => $credited_applicable_date,
					"is_credited" => TRUE,
					"created_date" => date("Y-m-d H:i:s"),
				);
				$this->db->insert("salary_credited", $credited_data);
	
				/**Update salary performance appraisal is edit field make flase */
				$appraisal_edit = array(
					'is_edit' => FALSE,
					"spap_updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where('spap_applicable_date', $credited_applicable_date);
				$return_value = $this->db->update("salary_performance_appraisal", $appraisal_edit);
				/*End credited code*/
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error into generating salary");
			}
		} catch (Exception $exc) {
			$return_value = false;
			$this->auth->set_error_message($exc->getTraceAsString());
		}
		return $return_value;
	}

	//Get salary ganerated list
	public function get_salary_generated_list($generate_m, $generate_y){
		$return_data = array();
		$this->db->select('t1.*, t2.first_name, t2.last_name');
		$this->db->from('salary_master t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->where("t1.salm_year_id", $generate_y);
		$this->db->where("t1.salm_month_id", $generate_m);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	/* ---- Salary Creation listing: one page of rows, totals over the month ---- */

	/* Reads ("November", "2026") as a date, or returns NULL. */
	private function salary_period($month, $year) {
		$date = DateTime::createFromFormat('!d/F/Y', "01/" . $month . "/" . $year);
		return $date ? $date : NULL;
	}

	/* Active, non-admin employees that have salary in the month. Non-admins see only their own. */
	private function _salary_listing_query($m, $y, $search = '') {
		$this->db->from('salary_master s');
		$this->db->join('user_accounts t1', 't1.uacc_id = s.uacc_id', 'inner');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', 'left');
		$this->db->where('s.salm_month_id', $m);
		$this->db->where('s.salm_year_id', $y);
		$this->db->where('s.id IN (SELECT MIN(id) FROM salary_master WHERE salm_month_id = ' . $this->db->escape($m) . ' AND salm_year_id = ' . $this->db->escape($y) . ' GROUP BY uacc_id)', NULL, FALSE);
		$this->db->where('t1.uacc_active', 1);
		$this->db->where('t1.is_admin', 0);
		if (!$this->auth->is_admin()) {
			$this->db->where('s.uacc_id', $this->current_user["uacc_id"]);
			$this->db->where('s.salm_slip_status', 1);
		}
		if ($search !== '') {
			$this->db->group_start();
			$this->db->like('t1.first_name', $search);
			$this->db->or_like('t1.last_name', $search);
			$this->db->or_like("CONCAT(t1.first_name, ' ', t1.last_name)", $search);
			$this->db->or_like('t1.emp_id', $search);
			$this->db->or_like('t4.desg_name', $search);
			$this->db->or_like('s.salm_net_amount', $search);
			$this->db->group_end();
		}
	}

	public function get_generated_salary_list() {
		$return_data = array();
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		$start = $this->salary_period($this->input->get("month"), $this->input->get("year"));
		if (!$start) {
			return compact("return_data", "message", "is_success");
		}
		$m = $start->format("m");
		$y = $start->format("Y");

		if ($is_admin) {
			$this->db->where("salm_year_id", $y);
			$this->db->where("salm_month_id", $m);
			$this->db->update("salary_master", array('salm_slip_status' => 1));
		}

		$this->db->from('salary_master');
		$this->db->where("salm_year_id", $y);
		$this->db->where("salm_month_id", $m);
		if (!$is_admin) {
			$this->db->where('uacc_id', $this->current_user["uacc_id"]);
			$this->db->where('salm_slip_status', 1);
		}
		if ($this->db->count_all_results() > 0) {
			$return_data["totals"] = $this->get_salary_listing_totals($start->format('F'), $y);
			$return_data["generate_start_date"] = $start;
			$is_success = TRUE;
		}

		return compact("return_data", "message", "is_success");
	}

	public function get_salary_listing_totals($month, $year) {
		$start = $this->salary_period($month, $year);
		if (!$start) {
			return array();
		}
		$sums = array(
			'net_amount' => 's.salm_net_amount',
			'unheld_net_amount' => 'CASE WHEN s.hold_id IS NULL THEN s.salm_net_amount ELSE 0 END',
			'current_ctc' => 's.salm_current_ctc',
			'tds_ded' => 's.salm_tds_ded',
			'professional_tax' => 's.salm_ded_professional_tax',
			'employer_esic' => 's.salm_ded_employer_esic',
			'employee_esic' => 's.salm_ded_employee_esic',
			'provident_fund' => 's.salm_ded_provident_fund',
			'employer_provident_fund' => 's.salm_ded_employer_provident_fund',
			'leave_ded' => 's.salm_ded_leave_ded',
			'perform_bonus' => 's.salm_ear_perform_bonus',
			'total_ded' => 's.salm_ded_total_ded',
			'deduction_policy' => 'COALESCE(s.salm_ded_deduction_policy_amount, 0) + COALESCE(s.salm_late_join_deduction, 0)',
		);
		$select = array('MAX(s.salm_credited) AS credited_date');
		foreach ($sums as $alias => $expression) {
			$select[] = 'COALESCE(SUM(' . $expression . '), 0) AS ' . $alias;
		}
		$this->db->select(implode(', ', $select), FALSE);
		$this->_salary_listing_query($start->format('m'), $start->format('Y'));
		return $this->db->get()->row_array();
	}

	public function count_salary_listing($month, $year, $search) {
		$start = $this->salary_period($month, $year);
		if (!$start) {
			return 0;
		}
		$this->_salary_listing_query($start->format('m'), $start->format('Y'), $search);
		return $this->db->count_all_results();
	}

	/* One page of employees, each with its salary row under 'salary_data'. */
	public function get_salary_listing_page($month, $year, $search, $order_column, $order_dir, $start_row, $length) {
		$start = $this->salary_period($month, $year);
		if (!$start) {
			return array();
		}
		$order = array(
			1 => 't2.uacc_ext_salary + 0',
			2 => 's.salm_ded_provident_fund + s.salm_ded_employer_provident_fund',
			3 => 's.salm_ded_professional_tax + 0',
			4 => 's.salm_ded_employee_esic + s.salm_ded_employer_esic',
			5 => 's.salm_ded_leave_ded + 0',
			6 => 's.salm_tds_ded + 0',
			7 => 'COALESCE(s.salm_ded_deduction_policy_amount, 0) + COALESCE(s.salm_late_join_deduction, 0)',
			8 => 's.salm_net_amount + 0',
			9 => 's.salm_ded_total_ded + 0',
		);

		$this->db->select('s.id');
		$this->_salary_listing_query($start->format('m'), $start->format('Y'), $search);
		if (isset($order[$order_column])) {
			$this->db->order_by($order[$order_column], $order_dir, FALSE);
		} else {
			$this->db->order_by('t1.first_name', $order_dir);
			$this->db->order_by('t1.last_name', $order_dir);
		}
		$this->db->order_by('t1.uacc_id', 'asc');
		if ($length > 0) {
			$this->db->limit($length, $start_row);
		}
		$ids = array_column($this->db->get()->result_array(), 'id');
		if (!$ids) {
			return array();
		}

		// Full columns only for the rows of this page.
		$this->db->where_in('id', $ids);
		$salaries = array_column($this->db->get('salary_master')->result_array(), NULL, 'id');

		$this->db->select('t1.uacc_id, t1.first_name, t1.last_name, t2.uacc_ext_join_date, t2.uacc_ext_salary, t4.desg_name, s.id AS salary_id');
		$this->db->from('salary_master s');
		$this->db->join('user_accounts t1', 't1.uacc_id = s.uacc_id', 'inner');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', 'left');
		$this->db->where_in('s.id', $ids);
		$users = array_column($this->db->get()->result_array(), NULL, 'salary_id');

		$return_data = array();
		foreach ($ids as $id) {
			$return_data[] = $users[$id] + array('salary_data' => $salaries[$id]);
		}
		return $return_data;
	}

	public function get_generated_salary_detail($id = NULL) {
		$return_data = array();
		$message = NULL;
		$is_success = FALSE;

		$this->db->select('*');
		$this->db->from('salary_master');
		$this->db->where("id", $id);
		$temp_salary_master_data = $this->db->get();
		if ($temp_salary_master_data->num_rows() > 0) {
			$return_data = $temp_salary_master_data->row_array();
			$is_success = true;
		} else {
			$message = "Salary has been not generated of selected month year";
		}

		return $return_data;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->from('salary_master');
			$this->db->where("id", $id);
			$old_data = $this->db->get()->row_array();
			$salm_late_join_deduction = ($old_data['salm_late_join_deduction'] + $_POST["temp_salm_ded_deduction_policy_amount"]);

			$update_data = array(
				"salm_month_year_title" => $this->input->post("salm_month_year_title"),
				'salm_employee_code' => $this->input->post("salm_employee_code"),
				'salm_employee_name' => $this->input->post("salm_employee_name"),
				'salm_employee_department' => $this->input->post("salm_employee_department"),
				'salm_employee_designation' => $this->input->post("salm_employee_designation"),
				'salm_employee_status' => $this->input->post("salm_employee_status"),
				'salm_employee_bank' => $this->input->post("salm_employee_bank"),
				'salm_employee_bank_account_no' => $this->input->post("salm_employee_bank_account_no"),
				'salm_employee_bank_isfc_code' => $this->input->post("salm_employee_bank_isfc_code"),
				'salm_employee_date_of_joining' => $this->input->post("salm_employee_date_of_joining"),
				'salm_el_opening_bal' => $this->input->post("salm_el_opening_bal"),
				'salm_el_adjusted' => $this->input->post("salm_el_adjusted"),
				'salm_el_encash' => $this->input->post("salm_el_encash"),
				'salm_el_balance_c_f' => $this->input->post("salm_el_balance_c_f"),
				'salm_sick_balance' => $this->input->post("salm_sick_balance"),
				'salm_sick_availed' => $this->input->post("salm_sick_availed"),
				'salm_sick_availed_month' => $this->input->post("salm_sick_availed_month"),
				//'salm_sick_opening_bal' => $this->input->post("salm_sick_opening_bal"),
				'salm_birth_balance' => $this->input->post("salm_birth_balance"),
				'salm_birth_availed' => $this->input->post("salm_birth_availed"),
				'salm_birth_availed_month' => $this->input->post("salm_birth_availed_month"),
				'salm_anni_balance' => $this->input->post("salm_anni_balance"),
				'salm_anni_availed' => $this->input->post("salm_anni_availed"),
				'salm_anni_availed_month' => $this->input->post("salm_anni_availed_month"),
				'salm_atte_working_days' => $this->input->post("salm_atte_working_days"),
				'salm_atte_present_days' => $this->input->post("salm_atte_present_days"),
				'salm_atte_leave_without_pay' => $this->input->post("salm_atte_leave_without_pay"),
				'salm_ear_basic' => $this->input->post("salm_ear_basic"),
				'salm_ear_conveyance' => $this->input->post("salm_ear_conveyance"),
				'salm_ear_hra' => $this->input->post("salm_ear_hra"),
				'salm_ear_lta' => $this->input->post("salm_ear_lta"),
				'salm_ear_medical' => $this->input->post("salm_ear_medical"),
				//'salm_ear_special' => $this->input->post("salm_ear_special"),
				//'salm_ear_perform_allow' => $this->input->post("salm_ear_perform_allow"),
				'salm_ear_perform_bonus' => $this->input->post("salm_ear_perform_bonus"),
				//'salm_ear_other' => $this->input->post("salm_ear_other"),
				'salm_ear_el_encash_amount' => $this->input->post("salm_ear_el_encash_amount"),
				'salm_total_earning' => $this->input->post("salm_total_earning"),
				'salm_ded_leave_ded' => $this->input->post("salm_ded_leave_ded"),
				'salm_ded_professional_tax' => $this->input->post("salm_ded_professional_tax"),
				'salm_ded_employer_esic' => $this->input->post("salm_ded_employer_esic"),
				'salm_ded_employee_esic' => $this->input->post("salm_ded_employee_esic"),
				//'salm_ded_deduction_policy_amount' => $this->input->post("salm_ded_deduction_policy_amount"),
				'salm_ded_deduction_rate' => $this->input->post("salm_ded_deduction_rate"),
				'salm_ded_total_ded' => $this->input->post("salm_ded_total_ded"),
				'salm_net_amount' => $this->input->post("salm_net_amount"),
				'salm_total_credited_amount' => $this->input->post("salm_total_credited_amount"),
				"salm_updated_date" => date("Y-m-d H:i:s"),
				"salm_late_join_deduction" => $salm_late_join_deduction,
			);
			$this->db->where("id", $id);
			$this->db->update("salary_master", $update_data);
			if ($this->db->trans_status() === true) {
				//if ($this->generated_salary_pdf($id)) {
				$this->db->trans_commit();
				$this->auth->set_status_message("Salary information updated");
				return TRUE;
				/*} else {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into generating salary slip");
					return FALSE;
				}*/
			} else {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updateing salary information");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	public function send_salary_pdf($id = null) {
		$return_value = FALSE;

		if (isset($id) && !is_null($id)) {
			$salary_master_data = $this->get_generated_salary_short_detail($id);
			if (isset($salary_master_data) && !empty($salary_master_data)) {

				$user_documents_path = $this->config->item("user_documents_path");
				$generate_y = $salary_master_data["salm_year_id"];
				$generate_m = $salary_master_data["salm_month_id"];
				$uacc_id = $salary_master_data["uacc_id"];
				$email_setting = $this->config->item("email");

				$desination_path = $user_documents_path . $generate_y . "/" . $generate_m . "/" . $uacc_id . "-" . $_POST['fname'] . "-" . $_POST['lname'] . ".pdf";

				if (file_exists($desination_path)) {
					$get_user_profile = get_user_profile($uacc_id);
					if (isset($get_user_profile) && !empty($get_user_profile)) {

						$email_data = array();
						$email_data["to"] = array($get_user_profile["uacc_email"]);
						//$email_data["cc"] = array('dhrumi.suthar@gmail.com');
						$email_data["subject"] = "Salary Slip " . $generate_m . "/" . $generate_y;
						$email_data["message"] = 'PFA';
						$email_data["attach"] = $desination_path;

						if (!send_email_dynamic($email_data)) {
							$return_value = false;
						} else {
							$return_value = true;
						}

					}
				}
			}
		}
		//return $email_data;
		return $return_value;
	}

	public function hold($id = null) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$salary_master_data = $this->get_generated_salary_short_detail($id);
			if (isset($salary_master_data) && !empty($salary_master_data)) {

				$generate_y = $salary_master_data["salm_year_id"];
				$generate_m = $salary_master_data["salm_month_id"];
				$uacc_id = $salary_master_data["uacc_id"];

				$update_data = array(
					'hold_id' => 1,
				);
				$this->db->where('id', $id);
				$this->db->update('salary_master', $update_data);

			}

			if ($this->db->trans_status() === true) {
				$this->db->trans_commit();
				return TRUE;
			} else {
				$this->db->trans_rollback();
				return FALSE;
			}

		}
		return FALSE;
	}

	public function salary_credited_save() {

		$this->db->trans_begin();

		$date = $this->input->post("final_date");
		$date = DateTime::createFromFormat('d-m-Y', $date);
		$date = $date->format("Y-m-d");

		$update_data = array(
			'salm_credited' => $date,
		);
		$this->db->where('salm_month_year_title', $this->input->post("month"));
		$this->db->update('salary_master', $update_data);

		if ($this->db->trans_status() === true) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function get_generated_salary_short_detail($id = NULL) {
		$return_data = array();
		$message = NULL;
		$is_success = FALSE;

		$this->db->select('id,uacc_id,salm_month_id,salm_year_id,salm_aws_folder,salm_aws_sal_slip');
		$this->db->from('salary_master');
		$this->db->where("id", $id);
		$temp_salary_master_data = $this->db->get();
		if ($temp_salary_master_data->num_rows() > 0) {
			$return_data = $temp_salary_master_data->row_array();
			$is_success = true;
		} else {
			$message = "Salary has been not generated of selected month year";
		}

		return $return_data;
	}

	public function get_generated_salary_download_exel() {
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$get_preference_setting = get_preference_setting();
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t2.salm_employee_name, t2.salm_month_id, t2.salm_year_id, t3.uacc_ext_join_date ,t2.salm_net_amount, t2.lead_to_next_month,t3.uacc_ext_bank_username,t3.uacc_ext_bank_name, t3.uacc_ext_bank_acc_no');
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t2.hold_id', NULL); // 17-08-2018 DHRUMI
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");

					$lead_to_next_month = $salm_value["lead_to_next_month"];
					if ($employee_date_of_joining_dt_m == $lead_to_next_month_dt_m && $employee_date_of_joining_dt_y == $lead_to_next_month_dt_y) {
						$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("m");
						$this->db->select('lead_to_next_month');
						$this->db->from('salary_master');
						$this->db->where("uacc_id", $salm_value['uacc_id']);
						$this->db->where("salm_year_id", $lead_to_next_month_dt_y);
						$this->db->where("salm_month_id", $lead_to_next_month_dt_m);
						$leade_to_prev_month = $this->db->get()->result_array();
						if (!empty($leade_to_prev_month)) {
							$salm_value['salm_net_amount'] += $leade_to_prev_month[0]['lead_to_next_month'];
						}

					}
					if ($lead_to_next_month == 0) {
						$get_user_active_list[] = $salm_value;
					}
				}
			}
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			if (count($return_data["get_user_active_list"])) {
				if ($this->generated_salary_netamount_pdf($return_data)) {
					$return_value = true;
					$this->auth->set_status_message("Net balance pdf generated successfully");
				} else {
					$return_value = false;
					$this->auth->set_error_message("Error occur during generete file");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Salary has been not generated of selected month year");
			}
		} else {
			$return_value = false;
			$this->auth->set_error_message("Salary has been not generated of selected month year");
		}
		return $return_value;
	}

	public function generated_salary_netamount_pdf($get_user_active_list) {
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$this->load->library('Pdf');
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$netbalance_pdf_path = $this->config->item("netbalance_pdf_path");

				$generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_m = $generate_start_date->format("m");
				$generate_y = $generate_start_date->format("Y");

				$salary_master_data["get_user_release_list"] = getHoldedSalaryUsingParameter(NULL, NULL, NULL, "2", $generate_m, $generate_y);

				// echo "<pre>";
				// print_r($salary_master_data["get_user_active_list"]);
				// print_r($salary_master_data["get_user_release_list"]);
				// print_r($generate_m);
				// print_r($holded_prev_month_uacc_id);
				// exit;

				// Added by chetan 12-11-18
				$holded_prev_month_uacc_id = array_diff_assoc(array_column($salary_master_data["get_user_release_list"], 'uacc_id'), array_column($salary_master_data["get_user_active_list"], 'uacc_id'));
				$holded_prev_month_uacc_id = array_unique($holded_prev_month_uacc_id);
				$salary_master_data["holded_prev_month_uacc_id"] = array();
				if (!empty($holded_prev_month_uacc_id)) {
					foreach ($holded_prev_month_uacc_id as $value) {
						if (($key = array_search($value, array_column($salary_master_data["get_user_release_list"], 'uacc_id'))) !== false) {
							$user = $salary_master_data["get_user_release_list"][$key];
							$salary_master_data["get_user_active_list"][] = ['uacc_id' => $user['uacc_id'], 'salm_employee_name' => $user['salm_employee_name'], 'salm_net_amount' => 0, 'uacc_ext_bank_name' => $user['uacc_ext_bank_name'],'uacc_ext_bank_acc_no' => $user['uacc_ext_bank_acc_no'],'uacc_ext_bank_username' => $user['uacc_ext_bank_username']];
						}
					}
				}

				$salary_master_data["get_user_active_list"] = $this->array_msort($salary_master_data["get_user_active_list"], array('salm_employee_name' => SORT_ASC));

				// echo "<pre>";
				// print_r($salary_master_data["get_user_active_list"]);
				// exit;

				$desination_path = $netbalance_pdf_path . $generate_y . "/";
				if (!file_exists($desination_path)) {
					mkdir($desination_path);
				}
				$desination_path = $desination_path . $generate_m . ".pdf";
				if (file_exists($desination_path)) {
					unlink($desination_path);
				}

				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = $generate_m . "-" . $generate_y;

				$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
				$pdf->SetPrintHeader(false);
				$pdf->SetPrintFooter(false);
				$pdf->SetTitle('SDL');
				//$pdf->SetHeaderMargin(30);
				$pdf->SetTopMargin(10);
				$pdf->setFooterMargin(20);
				$pdf->SetAutoPageBreak(true);
				$pdf->SetAuthor("Salary slip " . $salary_master_data["salm_month_year_title"] . ' - SDL');
				$pdf->SetDisplayMode('real', 'default');
				$pdf->SetFont('helvetica', '', 10);
				$pdf->AddPage();

				$html = $this->load->view('templates/netbalance_pdf', $salary_master_data, TRUE);
				// output the HTML content
				$pdf->writeHTML($html, true, false, true, false, '');
				//ob_flush();
				//ob_end_clean();
				//$pdf->Output('example_001.pdf', 'I');
				$pdf->Output(FCPATH . $desination_path, 'F');
				$return_value = true;
			} catch (Exception $exc) {

			}
		}
		return $return_value;
	}

	public function array_msort($array, $cols) {
		$colarr = array();
		foreach ($cols as $col => $order) {
			$colarr[$col] = array();
			foreach ($array as $k => $row) {$colarr[$col]['_' . $k] = ucwords($row[$col]);}
		}
		$eval = 'array_multisort(';
		foreach ($cols as $col => $order) {
			$eval .= '$colarr[\'' . $col . '\'],' . $order . ',';
		}
		$eval = substr($eval, 0, -1) . ');';
		eval($eval);
		$ret = array();
		foreach ($colarr as $col => $arr) {
			foreach ($arr as $k => $v) {
				$k = substr($k, 1);
				if (!isset($ret[$k])) {
					$ret[$k] = $array[$k];
				}

				$ret[$k][$col] = $array[$k][$col];
			}
		}
		return $ret;
	}

	//Generate New PF sheet Download
	public function getNewPfSheetExcelDownload() {
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t1.first_name, t1.middle_name, t1.last_name, t2.*, t3.uacc_esic_no, t3.uacc_ext_join_date, t3.final_good_bye, t3.uacc_ext_resig_approve_notice_last_date, t6.uc_basic, t6.uc_hra, t6.uc_lta, t6.uc_conveyance_allowance, t6.uc_medical_allowance, t6.uc_special_allowance,t6.uc_performance_allowance, uc_gross');	
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('user_account_salary t6', 't1.uacc_id = t6.uacc_id', "inner join");
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();
		
		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");
					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");
					$get_user_active_list[] = $salm_value;
				}
			}
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			if (count($return_data["get_user_active_list"])) {
				if ($this->generatedNewPfSheet($return_data)) {
					$return_value = true;
					$this->auth->set_status_message("PF sheet generated successfully");
				} else {
					$return_value = false;
					$this->auth->set_error_message("Error occur during generete file");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Salary has been not generated of selected month year");
			}
		} else {
			$return_value = false;
			$this->auth->set_error_message("Salary has been not generated of selected month year");
		}
		return $return_value;
	}

	//Generate New PF Sheet Download
	public function generatedNewPfSheet($get_user_active_list) {
		$return_value = FALSE;
		
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$get_organization_detail = get_organization_detail();
				$company_name = $get_organization_detail->company_name;
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$pf_pdf_path = $this->config->item("pf_pdf_path");
				$temp_generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
				$generate_y = $generate_start_date->format("Y");
				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = strtoupper($generate_m) . "-" . $generate_y;
				$Working_days = $salary_master_data["salm_month_year_title"] . " : " . $salary_master_data["get_user_active_list"]['1']['salm_atte_working_days'] . " WORKING DAYS";
				$count = 1;

				/*start code for get salary month and year*/
				$salary_month = $generate_start_date->format("m");
				$salary_year =  $generate_start_date->format("Y");
				/*End code*/

				if($salary_master_data["get_user_active_list"]){
					$this->load->helper('download');  
					$this->load->library('excel');
					$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					$default_worksheet_title = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]);

					$objPHPExcel = new PHPExcel();

					$mergeStyle = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font' => array(
							'bold' => true
						),
						'fill' => array(
							'type' => PHPExcel_Style_Fill::FILL_SOLID,
							'color' => array('rgb' => '32CD32')
						),
					);
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
							)
					);
					$styleArrayData = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						),
						'fill' => array(
							'type' => PHPExcel_Style_Fill::FILL_SOLID,
							'color' => array('rgb' => 'ffff00')
						),	
					);
					$styleArrayRecord = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
							)
					);
					$styleNewJoining = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
							)
					);

					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:I1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('J1:Q1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('R1:X1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('Y1:AD1');
					$objPHPExcel->getActiveSheet()->getStyle("A1:I1");
					$objPHPExcel->getActiveSheet()->getStyle("J1:Q1")->applyFromArray($mergeStyle);
					$objPHPExcel->getActiveSheet()->getStyle('R1:X1')->applyFromArray($mergeStyle);
					$objPHPExcel->getActiveSheet()->getStyle('Y1:AD1')->applyFromArray($mergeStyle);
					$objPHPExcel->getActiveSheet()->setTitle($default_worksheet_title);

					//set Header first row
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Actual');
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Payable');
					$objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Deduction');

					// set Header second row
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'SR')->getStyle('A2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'First Name')->getStyle('B2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Middle Name')->getStyle('C2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'Last Name')->getStyle('D2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'ESIC No')->getStyle('E2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'UAN No')->getStyle('F2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'CTC')->getStyle('G2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'Earning')->getStyle('H2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'GROSS')->getStyle('I2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'PR DAYS')->getStyle('J2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'BASIC')->getStyle('K2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'HRA')->getStyle('L2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('M2', 'LTA')->getStyle('M2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('N2', 'Conv. Allow')->getStyle('N2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('O2', 'Med. Allow')->getStyle('O2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('P2', 'Special Allow')->getStyle('P2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q2', 'Perf Allow')->getStyle('Q2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('R2', 'Basic')->getStyle('R2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('S2', 'HRA')->getStyle('S2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('T2', 'LTA')->getStyle('T2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('U2', 'Conv. Allow')->getStyle('U2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('V2', 'Med. Allow')->getStyle('V2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('W2', 'Special Allow')->getStyle('W2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('X2', 'Perf allow')->getStyle('X2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('Y2', 'PT')->getStyle('Y2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('Z2', 'Employer PF')->getStyle('Z2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('AA2', 'Employee PF')->getStyle('AA2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('AB2', 'Employer ESIC')->getStyle('AB2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('AC2', 'Employeee ESIC')->getStyle('AC2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('AD2', 'Leave Without Pay')->getStyle('AD2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('AE2', 'Net Payable')->getStyle('AE2')->applyFromArray($styleArrayData);

					$new_user_store = array();
					$resign_user_store = array();
					$esicUserList = array();
					$rowCount = 3;
					//Loop for current employee
					foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
						$data1 = array();
						/*If condition for check providend fund 0 or not*/	
						if(!empty($value['salm_ded_provident_fund']) && $value['salm_ded_provident_fund'] != 0 ){

							$countPresentDay = 0;

							$empCtc = $value['salm_current_ctc'];

							//Earning Section
							$salm_ear_basic = $value['salm_ear_basic'];
							$salm_ear_hra = $value['salm_ear_hra'];
							$salm_ear_lta = $value['salm_ear_lta'];
							$salm_ear_conveyance = $value['salm_ear_conveyance'];
							$salm_ear_medical = $value['salm_ear_medical'];
							$salm_ear_special = $value['salm_ear_special'];
							$salm_ear_perform_allow = $value['salm_ear_perform_allow'];

							//Actual section
							$actual_ear_basic = $value['uc_basic'];
							$actual_ear_hra = $value['uc_hra'];
							$actual_ear_lta = $value['uc_lta'];
							$actual_ear_conveyance = $value['uc_conveyance_allowance'];
							$actual_ear_medical = $value['uc_medical_allowance'];
							$actual_ear_special = $value['uc_special_allowance'];
							$actual_ear_perform_allow = $value['uc_performance_allowance'];

							//Deduction Section
							$salm_ded_leave_ded = $value['salm_ded_leave_ded'];
							$salm_ded_professional_tax = $value['salm_ded_professional_tax'];
							$employer_pf = $value['salm_ded_employer_provident_fund'];
							$employee_pf = $value['salm_ded_provident_fund'];
							$employer_esic = $value['salm_ded_employer_esic'];
							$employee_esic = $value['salm_ded_employee_esic'];

							//Gross Earning
							$salm_earning_val = $value['salm_earning_val'];
							$salm_gross_earning = $value['salm_gross_earning'];
							$salm_net_amount = $value['salm_net_amount'];

							//Days
							$salm_atte_working_days = $value['salm_atte_working_days'];
							$salm_atte_present_days = $value['salm_atte_present_days'];
							$salm_atte_leave_without_pay = $value['salm_atte_leave_without_pay'];
							$countPresentDay = floatval(floatval($value['salm_atte_working_days']) - floatval($value['salm_atte_leave_without_pay']));

							//Net Payable
							$deductVal = ($employer_pf + $employee_pf + $employer_esic + $employee_esic + $salm_ded_professional_tax);
							$empNetPayable = ($salm_earning_val -$deductVal);

							/*Start code for new Joining Leave issue*/
							$joining_month = date('m', strtotime($value['salm_employee_date_of_joining']));
							$joining_year = date('Y', strtotime($value['salm_employee_date_of_joining']));
							/*End code*/

							//if user have no UAN no then count
							if(empty($value['salm_uan_no'])){
								$new_user_store[] = $value['uacc_id'];
							}
							//check if user have same month and year of salary and resignation
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$resign_user_store[] = $value['uacc_id'];
								}
							}

							//Get ESIC data in Esic Array
							if($employer_esic && $employer_esic > 0 ){
								$esicUserList[] = $value['uacc_id'];
							}
							
							$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : ("NEW JOINEE");
							$uacc_esic_no = $value['uacc_esic_no'];
						
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, ucwords($value['first_name']), PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['middle_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ucwords($value['last_name']))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							// $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $uacc_esic_no_val)->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $uacc_esic_no.' ')->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $uan_field_value.' ')->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, number_format($empCtc, 2,'.',''))->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, number_format($salm_earning_val, 2,'.',''))->getStyle('H' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, number_format($salm_gross_earning, 2,'.',''))->getStyle('I' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $countPresentDay)->getStyle('J' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, number_format($actual_ear_basic, 2,'.',''))->getStyle('K' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, number_format($actual_ear_hra, 2,'.',''))->getStyle('L' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, number_format($actual_ear_lta, 2,'.',''))->getStyle('M' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, number_format($actual_ear_conveyance, 2,'.',''))->getStyle('N' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, number_format($actual_ear_medical, 2,'.',''))->getStyle('O' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, number_format($actual_ear_special, 2,'.',''))->getStyle('P' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, number_format($actual_ear_perform_allow, 2,'.',''))->getStyle('Q' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, number_format($salm_ear_basic, 2,'.',''))->getStyle('R' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, number_format($salm_ear_hra, 2,'.',''))->getStyle('S' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, number_format($salm_ear_lta, 2,'.',''))->getStyle('T' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, number_format($salm_ear_conveyance, 2,'.',''))->getStyle('U' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, number_format($salm_ear_medical, 2,'.',''))->getStyle('V' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, number_format($salm_ear_special, 2,'.',''))->getStyle('W' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, number_format($salm_ear_perform_allow, 2,'.',''))->getStyle('X' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, number_format($salm_ded_professional_tax, 2,'.',''))->getStyle('Y' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, number_format($employer_pf, 2,'.',''))->getStyle('Z' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, number_format($employee_pf, 2,'.',''))->getStyle('AA' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, number_format($employer_esic, 2,'.',''))->getStyle('AB' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, number_format($employee_esic, 2,'.',''))->getStyle('AC' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $salm_atte_leave_without_pay)->getStyle('AD' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, number_format($empNetPayable,2,'.',''))->getStyle('AE' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
							$count++;
							empty($data1);
						}	//End Provident fund condition		
					}
					
					//If user make resignation and final goodbye from company,display data of salary month
					if(!empty($resign_user_store)){
						$rowCount++;
						$rowCount++;
						// set Header second row
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, 'SR.NO')->getStyle('A' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, 'UAN')->getStyle('B' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, 'Name')->getStyle('C' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, 'DOL')->getStyle('D' . $rowCount)->applyFromArray($styleArrayData);
						
						$rowCount++;
						//Loop for Resignation employee of salary month
						$resig_count = 1;
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$uan_field_value = $employee_approve_last_date = $resign_approve_last_date = "";
							if(in_array($value['uacc_id'], $resign_user_store)){
								if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
									$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
									$resign_approve_month = date('m', strtotime($employee_approve_last_date));
									$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
									
									if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
										$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : "";

										if(!empty($employee_approve_last_date)){
											$resign_last_date = DateTime::createFromFormat('Y-m-d', $employee_approve_last_date);
											$last_date = $resign_last_date->format("d-m-Y");
											$resign_approve_date = date("d M Y", strtotime($last_date));
											$resign_approve_last_date = date("dS M'y", strtotime($resign_approve_date));
										}

										$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $resig_count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ucwords($resign_approve_last_date))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
									}
									$rowCount++;
									$resig_count++;
								}
							}
						}
					}

					if(!empty($esicUserList) && count($esicUserList) > 0){	
						//Second worksheet code
						$sheet = $objPHPExcel->getActiveSheet();
						$objWorkSheet = $objPHPExcel->createSheet(1);
						$objWorkSheet->setTitle("ESIC EMPLOYEES");
						// set Header second row
						$objWorkSheet->SetCellValue('A1', 'SR.NO')->getStyle('A1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('B1', 'First Name')->getStyle('B1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('C1', 'Middle Name')->getStyle('C1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('D1', 'Last Name')->getStyle('D1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('E1', 'Present Days')->getStyle('E1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('F1', 'Earning')->getStyle('F1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('G1', 'Actual Gross')->getStyle('G1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('H1', 'Pay Gross')->getStyle('H1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('I1', 'Employer ESIC')->getStyle('I1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('J1', 'Employee ESIC')->getStyle('J1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('K1', 'Total ESIC')->getStyle('K1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('L1', 'ESIC No')->getStyle('L1')->applyFromArray($styleNewJoining);

						//Write cells
						$rowCount_second = 2;
						$sr_no = 1;
						//Loop for ESIC USER
						foreach ($salary_master_data["get_user_active_list"] as $key => $esicValue) {
							if(!empty($esicValue['salm_ded_employer_esic']) && $esicValue['salm_ded_employer_esic'] > 0 ){

								$countGetPresentDay = floatval(floatval($esicValue['salm_atte_working_days']) - floatval($esicValue['salm_atte_leave_without_pay']));
								$totalEsic = floatval(floatval($esicValue['salm_ded_employer_esic']) + floatval($esicValue['salm_ded_employee_esic']));

								$objWorkSheet->SetCellValue('A' . $rowCount_second,$sr_no)->getStyle('A' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('B' . $rowCount_second, ucwords($esicValue['first_name']))->getStyle('B' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('C' . $rowCount_second, ucwords($esicValue['middle_name']))->getStyle('C' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('D' . $rowCount_second, ucwords($esicValue['last_name']))->getStyle('D' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('E' . $rowCount_second, ucwords($countGetPresentDay))->getStyle('E' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('F' . $rowCount_second, number_format($esicValue['salm_earning_val'], 2,'.',''))->getStyle('F' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('G' . $rowCount_second, number_format($esicValue['uc_gross'], 2,'.',''))->getStyle('G' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('H' . $rowCount_second, number_format($esicValue['salm_gross_earning'], 2,'.',''))->getStyle('H' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('I' . $rowCount_second, number_format($esicValue['salm_ded_employer_esic'], 2,'.',''))->getStyle('I' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('J' . $rowCount_second, number_format($esicValue['salm_ded_employee_esic'], 2,'.',''))->getStyle('J' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('K' . $rowCount_second, number_format($totalEsic, 2,'.',''))->getStyle('K' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('L' . $rowCount_second, $esicValue['uacc_esic_no'])->getStyle('L' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$rowCount_second++;
								$sr_no++;
							}
						}
					}
					
					// Auto size columns for each worksheet
					foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
						$objPHPExcel->setActiveSheetIndex($objPHPExcel->getIndex($worksheet));
						$sheet = $objPHPExcel->getActiveSheet();
						$cellIterator = $sheet->getRowIterator()->current()->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(true);
						foreach ($cellIterator as $cell) {
							$sheet->getColumnDimension($cell->getColumn())->setAutoSize(true);
						}
					}
					$sheet->getColumnDimension('X')->setAutoSize(true);
					$sheet->getColumnDimension('Y')->setAutoSize(true);
					$sheet->getColumnDimension('Z')->setAutoSize(true);
					$sheet->getColumnDimension('AA')->setAutoSize(true);
					$sheet->getColumnDimension('AB')->setAutoSize(true);
					$sheet->getColumnDimension('AC')->setAutoSize(true);
					$sheet->getColumnDimension('AD')->setAutoSize(true);
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
					$objWriter->save('php://output');
				}	
				$return_value = true;
			} catch (Exception $exc) {
			}
		}
		return $return_value;
	}

	//Generate New PF Sheet Download
	public function generatedNewPfSheet1($get_user_active_list) {
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$get_organization_detail = get_organization_detail();
				$company_name = $get_organization_detail->company_name;
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$pf_pdf_path = $this->config->item("pf_pdf_path");
				$temp_generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
				$generate_y = $generate_start_date->format("Y");
				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = strtoupper($generate_m) . "-" . $generate_y;
				$Working_days = $salary_master_data["salm_month_year_title"] . " : " . $salary_master_data["get_user_active_list"]['1']['salm_atte_working_days'] . " WORKING DAYS";
				$count = 1;

				/*start code for get salary month and year*/
				$salary_month = $generate_start_date->format("m");
				$salary_year =  $generate_start_date->format("Y");
				/*End code*/

				if($salary_master_data["get_user_active_list"]){
					$this->load->helper('download');  
					$this->load->library('excel');
					$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					$default_worksheet_title = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]);

					$objPHPExcel = new PHPExcel();
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayData = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayRecord = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleNewJoining = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:G1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('H1:U1');
					$objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->getStyle('H1:U1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->setTitle($default_worksheet_title);
					//set Header first row
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', $company_name);
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', $Working_days);
					// set Header second row
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'SR.NO')->getStyle('A2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'UAN')->getStyle('B2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'MEMBER NAME')->getStyle('C2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'GROSS')->getStyle('D2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'BASIC')->getStyle('E2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'HRA')->getStyle('F2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'LTA')->getStyle('G2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'Conveyance ALLOWANCE')->getStyle('H2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'MEDICAL ALLOWANCE')->getStyle('I2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'SPECIAL ALLOWANCE')->getStyle('J2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'PERFORMANCE ALLOWANCE')->getStyle('K2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'PROFESSIONAL TAX')->getStyle('L2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('M2', 'EMPLOYER PF')->getStyle('M2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('N2', 'EMPLOYEE PF')->getStyle('N2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('O2', 'LEAVE DEDUCTION')->getStyle('O2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('P2', 'EMPLOYER ESIC')->getStyle('P2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q2', 'EMPLOYEE ESIC')->getStyle('Q2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('R2', 'WORKING DAYS')->getStyle('R2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('S2', 'PRESENT DAYS')->getStyle('S2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('T2', 'LEAVE WITHOUT PAY')->getStyle('T2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('U2', 'NET PAY AMOUNT')->getStyle('U2')->applyFromArray($styleArrayData);

					$new_user_store = array();
					$resign_user_store = array();
					$rowCount = 3;
					//Loop for current employee
					foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
						$data1 = array();
						/*If condition for check providend fund 0 or not*/	
						if(!empty($value['salm_ded_provident_fund']) && $value['salm_ded_provident_fund'] != 0 ){

							//Earning Section
							$salm_ear_basic = $value['salm_ear_basic'];
							$salm_ear_hra = $value['salm_ear_hra'];
							$salm_ear_lta = $value['salm_ear_lta'];
							$salm_ear_conveyance = $value['salm_ear_conveyance'];
							$salm_ear_medical = $value['salm_ear_medical'];
							$salm_ear_special = $value['salm_ear_special'];
							$salm_ear_perform_allow = $value['salm_ear_perform_allow'];

							//Deduction Section
							$salm_ded_leave_ded = $value['salm_ded_leave_ded'];
							$salm_ded_professional_tax = $value['salm_ded_professional_tax'];
							$employer_pf = $value['salm_ded_employer_esic'];
							$employee_pf = $value['salm_ded_provident_fund'];
							$employer_esic = $value['salm_ded_employer_esic'];
							$employee_esic = $value['salm_ded_employee_esic'];

							//Gross Earning
							$salm_gross_earning = $value['salm_gross_earning'];
							$salm_net_amount = $value['salm_net_amount'];

							//Days
							$salm_atte_working_days = $value['salm_atte_working_days'];
							$salm_atte_present_days = $value['salm_atte_present_days'];
							$salm_atte_leave_without_pay = $value['salm_atte_leave_without_pay'];

							/*Start code for new Joining Leave issue*/
							$joining_month = date('m', strtotime($value['salm_employee_date_of_joining']));
							$joining_year = date('Y', strtotime($value['salm_employee_date_of_joining']));
							/*End code*/

							//if user have no UAN no then count
							if(empty($value['salm_uan_no'])){
								$new_user_store[] = $value['uacc_id'];
							}
							//check if user have same month and year of salary and resignation
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$resign_user_store[] = $value['uacc_id'];
								}
							}
							
							$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : ("NEW JOINEE");
						
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $salm_gross_earning)->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $salm_ear_basic)->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $salm_ear_hra)->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $salm_ear_lta)->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $salm_ear_conveyance)->getStyle('H' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $salm_ear_medical)->getStyle('I' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $salm_ear_special)->getStyle('J' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $salm_ear_perform_allow)->getStyle('K' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $salm_ded_professional_tax)->getStyle('L' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $employer_pf)->getStyle('M' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $employee_pf)->getStyle('N' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $salm_ded_leave_ded)->getStyle('O' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $employer_esic)->getStyle('P' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $employee_esic)->getStyle('Q' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $salm_atte_working_days)->getStyle('R' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $salm_atte_present_days)->getStyle('S' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $salm_atte_leave_without_pay)->getStyle('T' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $salm_net_amount)->getStyle('U' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
							$count++;
							empty($data1);
						}	//End Provident fund condition		
					}
					
					//If user make resignation and final goodbye from company,display data of salary month
					if(!empty($resign_user_store)){
						$rowCount++;
						$rowCount++;
						// set Header second row
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, 'SR.NO')->getStyle('A' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, 'UAN')->getStyle('B' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, 'Name')->getStyle('C' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, 'DOL')->getStyle('D' . $rowCount)->applyFromArray($styleArrayData);
						
						$rowCount++;
						//Loop for Resignation employee of salary month
						$resig_count = 1;
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$uan_field_value = $employee_approve_last_date = $resign_approve_last_date = "";
							if(in_array($value['uacc_id'], $resign_user_store)){
								if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
									$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
									$resign_approve_month = date('m', strtotime($employee_approve_last_date));
									$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
									
									if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
										$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : "";

										if(!empty($employee_approve_last_date)){
											$resign_last_date = DateTime::createFromFormat('Y-m-d', $employee_approve_last_date);
											$last_date = $resign_last_date->format("d-m-Y");
											$resign_approve_date = date("d M Y", strtotime($last_date));
											$resign_approve_last_date = date("dS M'y", strtotime($resign_approve_date));
										}

										$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $resig_count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
										$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ucwords($resign_approve_last_date))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
									}
									$rowCount++;
									$resig_count++;
								}
							}
						}
					}
					
					// Auto size columns for each worksheet
					foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
						$objPHPExcel->setActiveSheetIndex($objPHPExcel->getIndex($worksheet));
						$sheet = $objPHPExcel->getActiveSheet();
						$cellIterator = $sheet->getRowIterator()->current()->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(true);
						foreach ($cellIterator as $cell) {
							$sheet->getColumnDimension($cell->getColumn())->setAutoSize(true);
						}
					}
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
				}	
				$return_value = true;
			} catch (Exception $exc) {
			}
		}
		return $return_value;
	}

	public function get_generated_salary_download_pf_exel() {
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$get_preference_setting = get_preference_setting();
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t2.*, t3.uacc_ext_join_date, t3.final_good_bye, t3.uacc_ext_resig_approve_notice_last_date');
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");

					$get_user_active_list[] = $salm_value;
				}
			}
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			if (count($return_data["get_user_active_list"])) {
				if ($this->generated_salary_pf_pdf($return_data)) {
					$return_value = true;
					$this->auth->set_status_message("PF sheet generated successfully");
				} else {
					$return_value = false;
					$this->auth->set_error_message("Error occur during generete file");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Salary has been not generated of selected month year");
			}
		} else {
			$return_value = false;
			$this->auth->set_error_message("Salary has been not generated of selected month year");
		}
		return $return_value;
	}

	public function generated_salary_pf_pdf11($get_user_active_list) {
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$pf_pdf_path = $this->config->item("pf_pdf_path");

				$temp_generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
				$generate_y = $generate_start_date->format("Y");

				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = strtoupper($generate_m) . "-" . $generate_y;

				$header[] = array("SR.NO", "UAN", "MEMBER NAME", "GROSS WAGES", "EPF WAGES", "EPS WAGES", "EDLI WAGES", "EPF CONTRI REMMITED", "EPS_CONTRI REMMITED", "EPF_EPS_DIFF_REMMITED", "NCP DAYS", "REFUND OF ADVANCES", "DOL");

				header("Content-type: text/csv");
				header("Content-Disposition: attachment; filename=EPF_" . str_replace('-', '_', $salary_master_data["salm_month_year_title"]) . ".csv");
				header("Pragma: no-cache");
				header("Expires: 0");

				$handle = fopen('php://output', 'w');
				$delimiter = '|';

				$Working_days = $salary_master_data["salm_month_year_title"] . " : " . $salary_master_data["get_user_active_list"]['1']['salm_atte_working_days'] . " WORKING DAYS";
				$title_data[] = array('', '', '', 'COMPANY NAME : SDL', '', '', '', '', $Working_days);

				foreach ($title_data as $data_title) {
					fputcsv($handle, $data_title);
				}

				foreach ($header as $data) {
					fputcsv($handle, $data);
				}

				$count = 1;

				/*start code for get salary month and year*/
				$salary_month = $generate_start_date->format("m");
				$salary_year =  $generate_start_date->format("Y");
				/*End code*/

				foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
					$data1 = array();
					//$salm_GROSS_WAGES = $value['salm_ded_leave_ded'];

			/*If condition for check providend fund 0 or not*/	
				if(!empty($value['salm_ded_provident_fund']) && $value['salm_ded_provident_fund'] != 0 ){

					if ($value['salm_ded_leave_ded'] < $value['salm_current_ctc']) {
						$salm_GROSS_WAGES = $value['salm_current_ctc'] - $value['salm_ded_leave_ded'] - $value['salm_late_join_deduction'];
					} else {
						$salm_GROSS_WAGES = 0;
					}
					$salm_EPF_WAGES = $salm_GROSS_WAGES * 0.30;
					$salm_EDLI_WAGES = $salm_EPS_WAGES = $salm_EPF_WAGES;
					if ($salm_EPF_WAGES > 15000) {
						$salm_EPF_WAGES = 15000;
						$salm_EPS_WAGES = 15000;
						$salm_EDLI_WAGES = 15000;
					}
					$total_leave = $value['salm_atte_working_days'] - $value['salm_atte_present_days'];
					$total_leave = ($total_leave < 0) ? 0 : $total_leave;

					/*Start code for new Joining Leave issue*/
					$joining_month = date('m', strtotime($value['salm_employee_date_of_joining']));
					$joining_year = date('Y', strtotime($value['salm_employee_date_of_joining']));

						if($salary_month == $joining_month && $salary_year == $joining_year){

							$join_date = $value['salm_employee_date_of_joining'];
							$join_pass_date = date('Y-m-d', strtotime($join_date));
							$join_date =  date('d-m-Y', strtotime($join_date));
							$present_date = DateTime::createFromFormat('d-m-Y', $join_date);
							$working_days = get_working_days($present_date->format('m-Y'));
							$before_join_day = array_search($join_pass_date, $working_days);
							$total_leave = $value['salm_atte_working_days'] - ($value['salm_atte_present_days'] + $before_join_day);
							$total_leave = ($total_leave < 0) ? 0 : $total_leave;	
						}
					/*End code*/

					$salm_EPF_Cont = round($salm_EPF_WAGES * 0.12);
					$salm_EPS_Cont = round($salm_EPF_WAGES * 0.0833);
					$salm_EPF_EPS_DIFF = $salm_EPF_Cont - $salm_EPS_Cont;
					$data1[] = array(
						$count,
						$value['salm_uan_no'],
						ucwords($value['salm_employee_name']),
						$salm_GROSS_WAGES,
						$salm_EPF_WAGES,
						$salm_EPS_WAGES,
						$salm_EDLI_WAGES,
						$salm_EPF_Cont,
						$salm_EPS_Cont,
						$salm_EPF_EPS_DIFF,
						$total_leave,
					);
					foreach ($data1 as $data) {
						fputcsv($handle, $data);
					}
					$count++;
					empty($data1);
				  }	//End Provident fund condition		
				}
				fclose($handle);
				exit;
				$return_value = true;

			} catch (Exception $exc) {

			}
		}
		return $return_value;
	}

	/**
	 * Generate PF sheet as Excel format
	 */
	public function generated_salary_pf_pdf($get_user_active_list) {
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$pf_pdf_path = $this->config->item("pf_pdf_path");
				$temp_generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
				$generate_y = $generate_start_date->format("Y");
				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = strtoupper($generate_m) . "-" . $generate_y;
				$Working_days = $salary_master_data["salm_month_year_title"] . " : " . $salary_master_data["get_user_active_list"]['1']['salm_atte_working_days'] . " WORKING DAYS";
				$company_name = 'COMPANY NAME : SDL';
				$count = 1;

				/*start code for get salary month and year*/
				$salary_month = $generate_start_date->format("m");
				$salary_year =  $generate_start_date->format("Y");
				/*End code*/

				if($salary_master_data["get_user_active_list"]){
					$this->load->helper('download');  
					$this->load->library('excel');
					//$filename = "pay_slip_". $salary_month."-".$salary_year.".xlsx";
					$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					$default_worksheet_title = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]);

					$objPHPExcel = new PHPExcel();
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayData = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayRecord = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleNewJoining = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:G1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('H1:M1');
					$objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->getStyle('H1:M1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->setTitle($default_worksheet_title);
					//set Header first row
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', $company_name);
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', $Working_days);
					// set Header second row
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'SR.NO')->getStyle('A2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'UAN')->getStyle('B2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'MEMBER NAME')->getStyle('C2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'GROSS WAGES')->getStyle('D2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'EPF WAGES')->getStyle('E2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'EPS WAGES')->getStyle('F2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'EDLI WAGES')->getStyle('G2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'EPF CONTRI REMMITED')->getStyle('H2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'EPS_CONTRI REMMITED')->getStyle('I2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'EPF_EPS_DIFF_REMMITED')->getStyle('J2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'NCP DAYS')->getStyle('K2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'REFUND OF ADVANCES')->getStyle('L2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('M2', 'DOL')->getStyle('M2')->applyFromArray($styleArrayData);

					$new_user_store = array();
					$resign_user_store = array();
					$rowCount = 3;
					//Loop for current employee
					foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
						$data1 = array();
						/*If condition for check providend fund 0 or not*/	
						if(!empty($value['salm_ded_provident_fund']) && $value['salm_ded_provident_fund'] != 0 ){

							if ($value['salm_ded_leave_ded'] < $value['salm_current_ctc']) {
								$salm_GROSS_WAGES = $value['salm_current_ctc'] - $value['salm_ded_leave_ded'] - $value['salm_late_join_deduction'];
							} else {
								$salm_GROSS_WAGES = 0;
							}
							$salm_EPF_WAGES = $salm_GROSS_WAGES * 0.30;
							$salm_EDLI_WAGES = $salm_EPS_WAGES = $salm_EPF_WAGES;
							if ($salm_EPF_WAGES > 15000) {
								$salm_EPF_WAGES = 15000;
								$salm_EPS_WAGES = 15000;
								$salm_EDLI_WAGES = 15000;
							}
							$total_leave = $value['salm_atte_working_days'] - $value['salm_atte_present_days'];
							$total_leave = ($total_leave < 0) ? 0 : $total_leave;

							/*Start code for new Joining Leave issue*/
							$joining_month = date('m', strtotime($value['salm_employee_date_of_joining']));
							$joining_year = date('Y', strtotime($value['salm_employee_date_of_joining']));

								if($salary_month == $joining_month && $salary_year == $joining_year){
									$join_date = $value['salm_employee_date_of_joining'];
									$join_pass_date = date('Y-m-d', strtotime($join_date));
									$join_date =  date('d-m-Y', strtotime($join_date));
									$present_date = DateTime::createFromFormat('d-m-Y', $join_date);
									$working_days = get_working_days($present_date->format('m-Y'));
									$before_join_day = array_search($join_pass_date, $working_days);
									$total_leave = $value['salm_atte_working_days'] - ($value['salm_atte_present_days'] + $before_join_day);
									$total_leave = ($total_leave < 0) ? 0 : $total_leave;	
								}
							/*End code*/

							//if user have no UAN no then count
							if(empty($value['salm_uan_no'])){
								$new_user_store[] = $value['uacc_id'];
							}
							//check if user have same month and year of salary and resignation
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$resign_user_store[] = $value['uacc_id'];
								}
							}

							$salm_EPF_Cont = round($salm_EPF_WAGES * 0.12);
							$salm_EPS_Cont = round($salm_EPF_WAGES * 0.0833);
							$salm_EPF_EPS_DIFF = $salm_EPF_Cont - $salm_EPS_Cont;
							
							$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : ("NEW JOINEE");
						
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $salm_GROSS_WAGES)->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $salm_EPF_WAGES)->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $salm_EPS_WAGES)->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $salm_EDLI_WAGES)->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $salm_EPF_Cont)->getStyle('H' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $salm_EPS_Cont)->getStyle('I' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $salm_EPF_EPS_DIFF)->getStyle('J' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $total_leave)->getStyle('K' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
							$count++;
							empty($data1);
							/*$data1[] = array(
								$count,
								$value['salm_uan_no'],
								ucwords($value['salm_employee_name']),
								$salm_GROSS_WAGES,
								$salm_EPF_WAGES,
								$salm_EPS_WAGES,
								$salm_EDLI_WAGES,
								$salm_EPF_Cont,
								$salm_EPS_Cont,
								$salm_EPF_EPS_DIFF,
								$total_leave,
							);*/
						}	//End Provident fund condition		
					}
					
					//If user make resignation and final goodbye from company,display data of salary month
					if(!empty($resign_user_store)){
						$rowCount++;
						$rowCount++;
						// set Header second row
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, 'SR.NO')->getStyle('A' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, 'UAN')->getStyle('B' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, 'Name')->getStyle('C' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, 'DOL')->getStyle('D' . $rowCount)->applyFromArray($styleArrayData);
				
						//Loop for Resignation employee of salary month
						//$rowCount++;
						$resig_count = 0;
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$uan_field_value = $employee_approve_last_date = $resign_approve_last_date = "";
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : "";

									if(!empty($employee_approve_last_date)){
										$resign_last_date = DateTime::createFromFormat('Y-m-d', $employee_approve_last_date);
										$last_date = $resign_last_date->format("d-m-Y");
										$resign_approve_date = date("d M Y", strtotime($last_date));
										$resign_approve_last_date = date("dS M'y", strtotime($resign_approve_date));
									}

									$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $resig_count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ucwords($resign_approve_last_date))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
								}
								$rowCount++;
								$resig_count++;
							}
						}
					}
					
					//if any New employee join and not UAN no then create new worksheet
					/*if(!empty($new_user_store)){	
						//Second worksheet code
						$sheet = $objPHPExcel->getActiveSheet();
						$objWorkSheet = $objPHPExcel->createSheet(1);
						$objWorkSheet->setTitle("new joinee");
						// set Header second row
						$objWorkSheet->SetCellValue('A1', 'SR.NO')->getStyle('A1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('B1', 'UAN No.')->getStyle('B1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('C1', 'Name')->getStyle('C1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('D1', 'Surname')->getStyle('D1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('E1', "Father's Name")->getStyle('E1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('F1', 'Mail ID')->getStyle('F1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('G1', 'Mobile No.')->getStyle('G1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('H1', 'birthdate')->getStyle('H1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('I1', 'Joinig date')->getStyle('I1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('J1', 'Bank account No.')->getStyle('J1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('K1', 'IFSC Code')->getStyle('K1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('L1', 'Name on bank document')->getStyle('L1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('M1', 'Aadhar Card No.')->getStyle('M1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('N1', 'Name on Aadhar Card')->getStyle('N1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('O1', 'PAN Card Number')->getStyle('O1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('P1', 'Name on PAN Card')->getStyle('P1')->applyFromArray($styleNewJoining);

						//Write cells
						$rowCount_second = 2;
						$sr_no = 1;
						//Loop for new employee, if user have no UAN no
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$birth_date = $joining_date = "";
							if(empty($value['salm_uan_no'])){
								if(!empty($value['uacc_dob'])){
									$uacc_dob = DateTime::createFromFormat('Y-m-d', $value['uacc_dob']);
									$mydate = $uacc_dob->format("d-m-Y");
									$newDate = date("d M Y", strtotime($mydate));
									$birth_date = date("dS M'Y", strtotime($newDate));
								}
								if(!empty($value['uacc_ext_join_date'])){
									$uacc_joining = DateTime::createFromFormat('Y-m-d', $value['uacc_ext_join_date']);
									$uacc_joining_date = $uacc_joining->format("d-m-Y");
									$joinDate = date("d M Y", strtotime($uacc_joining_date));
									$joining_date = date("dS M'Y", strtotime($joinDate));
								}

								$objWorkSheet->SetCellValue('A' . $rowCount_second, $sr_no)->getStyle('A' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('B' . $rowCount_second, "NEW")->getStyle('B' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('C' . $rowCount_second, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('D' . $rowCount_second, ucwords($value['last_name']))->getStyle('D' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('E' . $rowCount_second, ucwords($value['uacc_ext_father_name']))->getStyle('E' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('F' . $rowCount_second, $value['uacc_personal_email'])->getStyle('F' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->setCellValueExplicit('G' . $rowCount_second, $value['uacc_ext_contact_no1'], PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('G' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('H' . $rowCount_second, $birth_date)->getStyle('H' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('I' . $rowCount_second, $joining_date)->getStyle('I' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->setCellValueExplicit('J' . $rowCount_second, $value['salm_employee_bank_account_no'], PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('J' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('K' . $rowCount_second, $value['salm_employee_bank_isfc_code'])->getStyle('K' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('L' . $rowCount_second, $value['uacc_ext_bank_username'])->getStyle('L' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('M' . $rowCount_second, $value['uacc_ext_adhaar_card'])->getStyle('M' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('N' . $rowCount_second, $value['uacc_ext_adhaar_card_name'])->getStyle('N' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('O' . $rowCount_second, $value['uacc_ext_pan_no'])->getStyle('O' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('P' . $rowCount_second, $value['uacc_ext_pan_name'])->getStyle('P' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$rowCount_second++;
								$sr_no++;
							}
						}
					}*/
					// Auto size columns for each worksheet
					foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
						$objPHPExcel->setActiveSheetIndex($objPHPExcel->getIndex($worksheet));
						//$objPHPExcel->setActiveSheetIndex(0);
						$sheet = $objPHPExcel->getActiveSheet();
						$cellIterator = $sheet->getRowIterator()->current()->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(true);
						foreach ($cellIterator as $cell) {
							$sheet->getColumnDimension($cell->getColumn())->setAutoSize(true);
						}
					}
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					//$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					ob_end_clean();					
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
				}	
				$return_value = true;
			} catch (Exception $exc) {

			}
		}
		return $return_value;
	}

	/** PF sheet download */
	public function get_generated_salary_download_pt_exel() {
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");
		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$this->db->select('t1.salm_month_id, t1.salm_year_id, t1.salm_ded_professional_tax, t1.salm_month_year_title');
		$this->db->from('salary_master t1');
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$temp_salary_master_data = $this->db->get();

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			if ($this->generated_salary_pt_excel($salary_master_data)) {
				$return_value = TRUE;
				$this->auth->set_status_message("PF sheet generated successfully");
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error occur during genereting PT file");
			}
		} else {
			$this->auth->set_error_message("Salary has been not generated of selected month year");
		}
		return $return_value;
	}

	/** Generate PT Sheet */
	public function generated_salary_pt_excel($salary_master_data) {
		$return_value = FALSE;
			$count = 1;
			if($salary_master_data){
				try {
					$this->load->helper('download');  
					$this->load->library('excel');
					$filename = "PT_". str_replace('-', '_', $salary_master_data[0]["salm_month_year_title"]). ".xlsx";

					$objPHPExcel = new PHPExcel();
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayBorder = array(
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->getActiveSheet()->setTitle($filename);
					//set Header first row
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Sr#')->getStyle('A1')->applyFromArray($styleArray);		
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Range')->getStyle('B1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Amount')->getStyle('C1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'No of Employee')->getStyle('D1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Total')->getStyle('E1')->applyFromArray($styleArray);

					$professionalTaxArray = $this->config->item("professionalTaxArray");
					$ptArrayCount = count($professionalTaxArray);
					$storePtRecord = array();
					$storeTotal = array();
					$loopCount = 1;
					foreach ($professionalTaxArray as $key => $ptValue) {
						$ptIndex = $professionalTaxValue = $startSalary = $endSalary = $numberOfEmployee = $totalAmount = $rangeLabel = 0;

						$ptIndex = $ptValue['ptIndex'];
						$startSalary = formatCurrency( $ptValue['startSalary']);
						$endSalary = formatCurrency( $ptValue['endSalary']);
						$professionalTaxValue = $ptValue['value'];
						$numberOfEmployee = array_count_values(array_column($salary_master_data, 'salm_ded_professional_tax'))[$professionalTaxValue];
						$numberOfEmployee = ($numberOfEmployee) ? $numberOfEmployee : 0;
						$totalAmount = ($professionalTaxValue * $numberOfEmployee);
						
						if($ptIndex == intval(1)){
							$rangeLabel = "No Of Employee in Up to ".$endSalary;
						}else if($ptArrayCount == $loopCount){
							$rangeLabel = "No Of Employee in Above ".$startSalary;
						}else{
							$rangeLabel = "No Of Employee in From ".$startSalary." to ".$endSalary;
						}

						$storePtRecord[$loopCount]['amount'] = $professionalTaxValue;
						$storePtRecord[$loopCount]['no_of_employee'] = $numberOfEmployee;
						$storePtRecord[$loopCount]['total_amount'] = $totalAmount;
						$storePtRecord[$loopCount]['range_label'] = $rangeLabel;
						$storeTotal[] = $totalAmount;
						$loopCount++;
					}

					if(!empty($storePtRecord)){
						$totalCal = array_sum($storeTotal);
						$rowCount = 2;
						foreach ($storePtRecord as $key => $ptRecordVal) {
							
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount, $count)->applyFromArray($styleArrayBorder);

							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $ptRecordVal['range_label'])->getStyle('B' . $rowCount)->applyFromArray($styleArrayBorder);

							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $ptRecordVal['amount'])->getStyle('C' . $rowCount)->applyFromArray($styleArrayBorder);

							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $ptRecordVal['no_of_employee'])->getStyle('D' . $rowCount)->applyFromArray($styleArrayBorder);

							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $ptRecordVal['total_amount'])->getStyle('E' . $rowCount)->applyFromArray($styleArrayBorder);
							$rowCount++;
							$count++;
						}
					}

					$objPHPExcel->getActiveSheet()->getStyle('A' . $rowCount)->applyFromArray($styleArrayBorder);
					$objPHPExcel->getActiveSheet()->getStyle('B' . $rowCount)->applyFromArray($styleArrayBorder);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('C'.$rowCount.':D'.$rowCount);
					$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, 'Total')->getStyle('C'.$rowCount)->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $totalCal)->getStyle('E' . $rowCount)->applyFromArray($styleArray);

					// Auto size columns for each worksheet
					foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
						$objPHPExcel->setActiveSheetIndex($objPHPExcel->getIndex($worksheet));
						//$objPHPExcel->setActiveSheetIndex(0);
						$sheet = $objPHPExcel->getActiveSheet();
						$cellIterator = $sheet->getRowIterator()->current()->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(true);
						foreach ($cellIterator as $cell) {
							$sheet->getColumnDimension($cell->getColumn())->setAutoSize(true);
						}
					}
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
					$return_value = true;
				} catch (Exception $exc) {
				}	
			}	
		return $return_value;
	}

	public function addLessHoursLeave($id = NULL, $leave_type = NULL, $leave_date = NULL, $value = NULL) {
		$this->db->trans_begin();
		$leave_start_date = $leave_date;
		$leave_end_date = $leave_date;
		if ($value == '0.5') {
			$half_or_full_leave = 2;
		} else {
			$half_or_full_leave = 1;
			if ($value == 2) {
				$leave_start_date->sub(new DateInterval('P1D'));
			}
			if ($value == 3) {
				$leave_start_date->sub(new DateInterval('P2D'));
			}
			if ($value == 4) {
				$leave_start_date->sub(new DateInterval('P3D'));
			}
			if ($value == 5) {
				$leave_start_date->sub(new DateInterval('P4D'));
			}
		}

		$leav_no_of_days = $value;

		$list = $this->config->item("app_settings_7");
		$approve_key = array_search("status_approve", array_column($list, 'dev_key'));

		$this->db->where('leav_type_system', 1);
		$this->db->where('leav_uacc_id', $id);
		$this->db->where('leav_end_date', $leave_end_date->format("Y-m-d H:i:s"));
		$this->db->delete('leave_master');

		$user_data = array(
			"leav_primary_type" => $leave_type,
			"leav_type" => $half_or_full_leave,
			'leav_reason' => 'Monthly less average hours leave added by '.$this->config->item('system_name').' for month of  ' . $leave_end_date->format("M Y"),
			'leav_no_of_days' => $leav_no_of_days,
			'leav_start_date' => $leave_end_date->format("Y-m-d H:i:s"),
			'leav_end_date' => $leave_end_date->format("Y-m-d H:i:s"),
			"leav_uacc_id" => $id,
			"leav_status" => $list[$approve_key]['key'],
			"leav_type_system" => '1',
			"leav_created_by" => $this->current_user["uacc_id"],
			"leav_updated_by" => $this->current_user["uacc_id"],
			"leav_created_date" => date("Y-m-d H:i:s"),
			"leav_updated_date" => date("Y-m-d H:i:s"),
			"leav_is_delete" => FALSE,
		);

		$data = $this->db->insert("leave_master", $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("System leave adding fail. Please try again");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function finalized_salary() {
		$return = false;
		$month = $this->input->post("req_month") . '-' . $this->input->post("req_year");

		$this->db->select('salm_credited');
		$this->db->where("salm_month_year_title", $month);
		$this->db->from('salary_master');
		$temp_salary_master_data = $this->db->get();
		if ($temp_salary_master_data->num_rows() > 0) {
			$return_data = $temp_salary_master_data->row_array();
			if ($return_data['salm_credited'] != '') {
				$return = true;
			}

		}
		return $return;

	}

	public function get_generated_salary_download_csv(){
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$get_preference_setting = get_preference_setting();
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t1.uacc_email, t1.first_name, t1.last_name, t2.salm_employee_name, t2.salm_month_id, t2.salm_year_id, t3.uacc_ext_join_date ,t2.salm_net_amount, t2.lead_to_next_month,t3.uacc_ext_bank_username,t3.uacc_ext_bank_name, t3.uacc_ext_bank_acc_no, t3.uacc_ext_bank_isfc_code');
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('salary_classes t4', 't3.uacc_ext_salary_classes = t4.scls_id', 'left');
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t4.scls_is_acid', 1);  // Only ACID users for HDFC file (scls_is_acid must be 1)
		$this->db->where('t4.scls_id IS NOT NULL', NULL, FALSE);  // Ensure salary_classes exists
		$this->db->where('t2.hold_id', NULL); // 17-08-2018 DHRUMI
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");

					$lead_to_next_month = $salm_value["lead_to_next_month"];
					if ($employee_date_of_joining_dt_m == $lead_to_next_month_dt_m && $employee_date_of_joining_dt_y == $lead_to_next_month_dt_y) {
						$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("m");
						$this->db->select('lead_to_next_month');
						$this->db->from('salary_master');
						$this->db->where("uacc_id", $salm_value['uacc_id']);
						$this->db->where("salm_year_id", $lead_to_next_month_dt_y);
						$this->db->where("salm_month_id", $lead_to_next_month_dt_m);
						$leade_to_prev_month = $this->db->get()->result_array();
						if (!empty($leade_to_prev_month)) {
							$salm_value['salm_net_amount'] += $leade_to_prev_month[0]['lead_to_next_month'];
						}

					}
					if ($lead_to_next_month == 0) {
						$get_user_active_list[] = $salm_value;
					}
				}
			}
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			// Always generate CSV file, even if empty (no ACID users)
			if ($this->generated_salary_netamount_csv($return_data)) {
				$return_value = true;
				if (count($return_data["get_user_active_list"]) > 0) {
					$this->auth->set_status_message("Net balance csv generated successfully");
				} else {
					$this->auth->set_status_message("Net balance csv generated (no ACID users for this period)");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error occur during generete file");
			}
		} else {
			// No results from query - generate empty CSV file
			$return_data["get_user_active_list"] = array();
			$return_data["generate_start_date"] = $generate_start_date;
			if ($this->generated_salary_netamount_csv($return_data)) {
				$return_value = true;
				$this->auth->set_status_message("Net balance csv generated (no ACID users for this period)");
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error occur during generete file");
			}
		}
		return $return_value;	
	}

	public function generated_salary_netamount_csv($get_user_active_list) {
		$this->load->helper('download');
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];

				$netbalance_pdf_path = $this->config->item("netbalance_csv_path");

				$generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_m = $generate_start_date->format("m");
				$generate_y = $generate_start_date->format("Y");
				$current_date = date('d/m/Y');
				$generated_month = $generate_start_date->format("F");

				$salary_master_data["get_user_release_list"] = getHoldedSalaryUsingParameter(NULL, NULL, NULL, "2", $generate_m, $generate_y);

				// echo "<pre>";
				// print_r($salary_master_data["get_user_active_list"]);
				// print_r($salary_master_data["get_user_release_list"]);
				// print_r($generate_m);
				// print_r($holded_prev_month_uacc_id);
				// exit;

				// Added by chetan 12-11-18
				$holded_prev_month_uacc_id = array_diff_assoc(array_column($salary_master_data["get_user_release_list"], 'uacc_id'), array_column($salary_master_data["get_user_active_list"], 'uacc_id'));
				$holded_prev_month_uacc_id = array_unique($holded_prev_month_uacc_id);
				$salary_master_data["holded_prev_month_uacc_id"] = array();
				if (!empty($holded_prev_month_uacc_id)) {
					foreach ($holded_prev_month_uacc_id as $value) {
						if (($key = array_search($value, array_column($salary_master_data["get_user_release_list"], 'uacc_id'))) !== false) {
							$user = $salary_master_data["get_user_release_list"][$key];
							$salary_master_data["get_user_active_list"][] = ['uacc_id' => $user['uacc_id'], 'salm_employee_name' => $user['salm_employee_name'], 'salm_net_amount' => 0, 'uacc_ext_bank_name' => $user['uacc_ext_bank_name'],'uacc_ext_bank_acc_no' => $user['uacc_ext_bank_acc_no'],'uacc_ext_bank_username' => $user['uacc_ext_bank_username']];
						}
					}
				}

				$salary_master_data = $this->array_msort($salary_master_data["get_user_active_list"], array('salm_employee_name' => SORT_ASC));

				
				foreach ($salary_master_data as $key => $value) {

					$month_generate_digit = $generate_start_date->format("m");
					$month_generate = $generate_start_date->format("M");
					$year_generate = $generate_start_date->format("y");

					$emp_first_name =  strtoupper($value['first_name']);
					$emp_la_name = substr($value['last_name'], 0, 2);
					$emp_last_name =  strtoupper($emp_la_name);
					$display_salary_field = "SALARY-".strtoupper($month_generate)." ".$emp_first_name."-".$emp_last_name;
					
					$display_first_static_field = substr($display_salary_field, 0, 20);
					$display_second_static_field = "SALARY ".$month_generate."-".$year_generate;
				
					$salary_data[$key]['decalaration'] = "I";
					$salary_data[$key]['uacc_ext_bank_acc_no'] = $value['uacc_ext_bank_acc_no'];
					$salary_data[$key]['uacc_ext_bank_acc_no_second'] = $value['uacc_ext_bank_acc_no'];
					$salary_data[$key]['salm_net_amount'] = $value['salm_net_amount'];
					$salary_data[$key]['uacc_ext_bank_username'] = $value['uacc_ext_bank_username'];
					$salary_data[$key]['space_one'] = "";
					$salary_data[$key]['space_two'] = "";
					$salary_data[$key]['space_three'] = "";
					$salary_data[$key]['space_four'] = "";
					$salary_data[$key]['space_five'] = "";
					$salary_data[$key]['space_six'] = "";
					$salary_data[$key]['space_seven'] = "";
					//$salary_data[$key]['static_one'] = "SDL Salary"." ".$generated_month;
					//$salary_data[$key]['static_two'] = "SDL Salary"." ".$generated_month;
					$salary_data[$key]['static_one'] = $display_first_static_field;
					$salary_data[$key]['static_two'] = $display_first_static_field;
					$salary_data[$key]['space_eight'] = "";
					$salary_data[$key]['space_nine'] = "";
					$salary_data[$key]['space_ten'] = "";
					$salary_data[$key]['space_eleven'] = "";
					$salary_data[$key]['space_twelve'] = "";
					$salary_data[$key]['space_thirteen'] = "";
					$salary_data[$key]['space_fourteen'] = "";
					$salary_data[$key]['space_fifteen'] = "";
					$salary_data[$key]['current_date'] = $current_date;
					$salary_data[$key]['space_sixteen'] = "";
					$salary_data[$key]['uacc_ext_bank_isfc_code'] = $value['uacc_ext_bank_isfc_code'];
					$salary_data[$key]['uacc_ext_bank_name'] = $value['uacc_ext_bank_name'];
					$salary_data[$key]['space_seventeen'] = "";
					$salary_data[$key]['uacc_email'] = $value['uacc_email'];

				}

				$desination_path = $netbalance_pdf_path . $generate_y . "/";
				/*if (!file_exists($desination_path)) {
					mkdir($desination_path);
				}*/
				
				$generate_m = $generate_start_date->format("F");
				$generate_y = $generate_start_date->format("y");
				$generate_day_digit = date('d');
				$generate_month_digit = date('m');
				$salary_master_data["salm_month_year_title"] = $generate_m . "-" . $generate_y;
				$filename = "ITSPL_Salary_".$generate_m.'_'.$generate_y.".csv";
				//$filename = "netbalance_csv_".$generate_m.".csv"; 
				//$filename = $file_temp_name . $generate_m . ".csv";
				if (file_exists($filename)) {
					unlink($filename);
				}
			  	header("Content-Description: File Transfer"); 
			   	header("Content-Disposition: attachment; filename=$filename"); 
			   	header("Content-Type: application/csv; ");

			   	// file creation 
   				$file = fopen('php://output', 'w');

   				//$header = array("Employee Name as per Bank","Bank Name","Account No.","Net Payable"); 
			    //fputcsv($file, $header);
			    foreach ($salary_data as $key=>$line){ 
			      fputs($file, implode($line, ',')."\n"); 
			    }
			    fclose($file); 
   				exit;
			} catch (Exception $exc) {

			}
		}
		return $return_value;
	}

	/**
	*Download Net balance csv file for ICICI Bank 
	*/
	public function get_generated_salary_download_csv_icici(){
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$get_preference_setting = get_preference_setting();
		$req_month = $this->input->post("req_month");
		$req_year = $this->input->post("req_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t1.uacc_email, t1.first_name, t1.last_name, t2.salm_employee_name, t2.salm_month_id, t2.salm_year_id, t3.uacc_ext_join_date ,t2.salm_net_amount, t2.lead_to_next_month,t3.uacc_ext_bank_username,t3.uacc_ext_bank_name, t3.uacc_ext_bank_acc_no, t3.uacc_ext_bank_isfc_code, t3.uacc_ext_contact_no1');
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('salary_classes t4', 't3.uacc_ext_salary_classes = t4.scls_id', 'left');
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t2.hold_id', NULL); // 17-08-2018 DHRUMI
		$this->db->where('(t4.scls_is_acid IS NULL OR t4.scls_is_acid = 0)', NULL, FALSE);  // Exclude ACID users for ICICI file
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();
		//print_r($this->db->last_query());exit;

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
		
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");

					$lead_to_next_month = $salm_value["lead_to_next_month"];
					if ($employee_date_of_joining_dt_m == $lead_to_next_month_dt_m && $employee_date_of_joining_dt_y == $lead_to_next_month_dt_y) {
						$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("m");
						$this->db->select('lead_to_next_month');
						$this->db->from('salary_master');
						$this->db->where("uacc_id", $salm_value['uacc_id']);
						$this->db->where("salm_year_id", $lead_to_next_month_dt_y);
						$this->db->where("salm_month_id", $lead_to_next_month_dt_m);
						$leade_to_prev_month = $this->db->get()->result_array();
						if (!empty($leade_to_prev_month)) {
							$salm_value['salm_net_amount'] += $leade_to_prev_month[0]['lead_to_next_month'];
						}
					}
					if ($lead_to_next_month == 0) {
						$get_user_active_list[] = $salm_value;
					}
				}
			}
			
				
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			// Always generate CSV file, even if empty (no non-ACID users)
			if ($this->generated_salary_netamount_csv_icici($return_data)) {
				$return_value = true;
				if (count($return_data["get_user_active_list"]) > 0) {
					$this->auth->set_status_message("Net balance csv generated successfully");
				} else {
					$this->auth->set_status_message("Net balance csv generated (no non-ACID users for this period)");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error occur during generete file");
			}
		} else {
			// No results from query - generate empty CSV file
			$return_data["get_user_active_list"] = array();
			$return_data["generate_start_date"] = $generate_start_date;
			if ($this->generated_salary_netamount_csv_icici($return_data)) {
				$return_value = true;
				$this->auth->set_status_message("Net balance csv generated (no non-ACID users for this period)");
			} else {
				$return_value = false;
				$this->auth->set_error_message("Error occur during generete file");
			}
		}
		
		return $return_value;	
	}

	/**OLD CSV for ICICI dowload fun */
	/* public function generated_salary_netamount_csv_icici2($get_user_active_list) {
		$this->load->helper('download');
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$netbalance_pdf_path = $this->config->item("netbalance_csv_path");
				$generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_m = $generate_start_date->format("m");
				$generate_y = $generate_start_date->format("Y");
				//$current_date = date('d/m/Y');
				$current_date = strtoupper(date('d-M-Y'));
				$generated_month = $generate_start_date->format("F");

				$salary_master_data["get_user_release_list"] = getHoldedSalaryUsingParameter(NULL, NULL, NULL, "2", $generate_m, $generate_y);
				$holded_prev_month_uacc_id = array_diff_assoc(array_column($salary_master_data["get_user_release_list"], 'uacc_id'), array_column($salary_master_data["get_user_active_list"], 'uacc_id'));
				$holded_prev_month_uacc_id = array_unique($holded_prev_month_uacc_id);
				$salary_master_data["holded_prev_month_uacc_id"] = array();
				if (!empty($holded_prev_month_uacc_id)) {
					foreach ($holded_prev_month_uacc_id as $value) {
						if (($key = array_search($value, array_column($salary_master_data["get_user_release_list"], 'uacc_id'))) !== false) {
							$user = $salary_master_data["get_user_release_list"][$key];
							$salary_master_data["get_user_active_list"][] = ['uacc_id' => $user['uacc_id'], 'salm_employee_name' => $user['salm_employee_name'], 'salm_net_amount' => 0, 'uacc_ext_bank_name' => $user['uacc_ext_bank_name'],'uacc_ext_bank_acc_no' => $user['uacc_ext_bank_acc_no'],'uacc_ext_bank_username' => $user['uacc_ext_bank_username']];
						}
					}
				}

				$salary_master_data = $this->array_msort($salary_master_data["get_user_active_list"], array('salm_employee_name' => SORT_ASC));

				//get organization account number
				$this->db->select('organization_account_number');
				$this->db->from('organization');
				$this->db->where("id", 1);
				$get_organization_row = $this->db->get()->row();
				if($get_organization_row){
					$organization_account_number = $get_organization_row->organization_account_number;
				}

				foreach ($salary_master_data as $key => $value) {
					$month_generate_digit = $generate_start_date->format("m");
					$month_generate = $generate_start_date->format("M");
					$year_generate = $generate_start_date->format("y");

					$emp_first_name =  strtoupper($value['first_name']);
					$emp_la_name = substr($value['last_name'], 0, 2);
					$emp_last_name =  strtoupper($emp_la_name);
					$display_salary_field = "SALARY-".strtoupper($month_generate)." ".$emp_first_name."-".$emp_last_name;
					
					$display_first_static_field = substr($display_salary_field, 0, 20);
					$display_second_static_field = "SALARY ".$month_generate."-".$year_generate;
				
					$salary_data[$key]['organization_account_number'] = $organization_account_number;
					//$salary_data[$key]['organization_account_number'] = (string)'00000587198545885247';
					$salary_data[$key]['uacc_ext_bank_acc_no'] = $value['uacc_ext_bank_acc_no'];
					$salary_data[$key]['uacc_ext_bank_username'] = ucwords($value['uacc_ext_bank_username']);
					$salary_data[$key]['salm_net_amount'] = number_format((float)$value['salm_net_amount'], 2, '.', '');
					$salary_data[$key]['static_n'] = "N";
					$salary_data[$key]['current_date'] = $current_date;
					$salary_data[$key]['uacc_ext_bank_isfc_code'] = ucwords($value['uacc_ext_bank_isfc_code']);
					$salary_data[$key]['space_one'] = "";
					$salary_data[$key]['space_two'] = "";
					$salary_data[$key]['uacc_ext_contact_no1'] = $value['uacc_ext_contact_no1'];
					$salary_data[$key]['uacc_email'] = $value['uacc_email'];
					$salary_data[$key]['space_three'] = "";
					$salary_data[$key]['space_four'] = "";
					$salary_data[$key]['space_five'] = "";
					$salary_data[$key]['space_six'] = "";
					$salary_data[$key]['space_seven'] = "";
					$salary_data[$key]['space_eight'] = "";
					$salary_data[$key]['space_nine'] = "";
					$salary_data[$key]['space_ten'] = "";
					$salary_data[$key]['space_eleven'] = "";
					$salary_data[$key]['static_one'] = $display_first_static_field;
				}

				$desination_path = $netbalance_pdf_path . $generate_y . "/";
				// if (!file_exists($desination_path)) {
				// 	mkdir($desination_path);
				// }
				
				$generate_m = $generate_start_date->format("F");
				$generate_day_digit = date('d');
				$generate_month_digit = date('m');
				$salary_master_data["salm_month_year_title"] = $generate_m . "-" . $generate_y;
				$filename = "INN18R".$generate_day_digit.$generate_month_digit.".001.csv";
				//$filename = "netbalance_csv_".$generate_m.".csv"; 
				//$filename = $file_temp_name . $generate_m . ".csv";
				if (file_exists($filename)) {
					unlink($filename);
				}
			  	header("Content-Description: File Transfer"); 
			   	header("Content-Disposition: attachment; filename=$filename"); 
			   	header("Content-Type: text/csv; ");

			   	// file creation 
   				$file = fopen('php://output', 'w');
   				$header = array('Debit A/c Number','Beneficiary A/c Number','Beneficiary Name','Amount', 'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location', 'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2', 'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3', 'Add detail 4', 'Add detail 5', 'Remarks'); 
			    fputcsv($file, $header);
			    foreach ($salary_data as $key=>$line){ 
			      fputs($file, implode($line, ',')."\n"); 
			    }
			    fclose($file); 
   				exit;
			} catch (Exception $exc) {

			}
		}
		return $return_value;
	} */

	//NEW ICICI for csv dowload
	public function generated_salary_netamount_csv_icici($get_user_active_list) {
		$return_value = FALSE;
		
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$netbalance_pdf_path = $this->config->item("netbalance_csv_path");
				$generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_m = $generate_start_date->format("m");
				$generate_y = $generate_start_date->format("Y");
				//$current_date = date('d/m/Y');
				$current_date = strtoupper(date('d-M-Y'));
				$generated_month = $generate_start_date->format("F");

				$salary_master_data["get_user_release_list"] = getHoldedSalaryUsingParameter(NULL, NULL, NULL, "2", $generate_m, $generate_y);
				$holded_prev_month_uacc_id = array_diff_assoc(array_column($salary_master_data["get_user_release_list"], 'uacc_id'), array_column($salary_master_data["get_user_active_list"], 'uacc_id'));
				$holded_prev_month_uacc_id = array_unique($holded_prev_month_uacc_id);
				$salary_master_data["holded_prev_month_uacc_id"] = array();
				if (!empty($holded_prev_month_uacc_id)) {
					foreach ($holded_prev_month_uacc_id as $value) {
						if (($key = array_search($value, array_column($salary_master_data["get_user_release_list"], 'uacc_id'))) !== false) {
							$user = $salary_master_data["get_user_release_list"][$key];
							$salary_master_data["get_user_active_list"][] = ['uacc_id' => $user['uacc_id'], 'salm_employee_name' => $user['salm_employee_name'], 'salm_net_amount' => 0, 'uacc_ext_bank_name' => $user['uacc_ext_bank_name'],'uacc_ext_bank_acc_no' => $user['uacc_ext_bank_acc_no'],'uacc_ext_bank_username' => $user['uacc_ext_bank_username']];
						}
					}
				}

				$salary_master_data = $this->array_msort($salary_master_data["get_user_active_list"], array('uacc_ext_bank_username' => SORT_ASC));

				//get organization account number
				$this->db->select('organization_account_number');
				$this->db->from('organization');
				$this->db->where("id", 1);
				$get_organization_row = $this->db->get()->row();
				if($get_organization_row){
					$organization_account_number = $get_organization_row->organization_account_number;
				}
				
				if($salary_master_data){
					$salary_data = array();
					foreach ($salary_master_data as $key => $value) {
						$month_generate_digit = $generate_start_date->format("m");
						$month_generate = $generate_start_date->format("M");
						$year_generate = $generate_start_date->format("y");
	
						$emp_first_name =  strtoupper($value['first_name']);
						$emp_la_name = substr($value['last_name'], 0, 2);
						$emp_last_name =  strtoupper($emp_la_name);
						$display_salary_field = "SALARY-".strtoupper($month_generate)." ".$emp_first_name."-".$emp_last_name;
						
						$display_first_static_field = substr($display_salary_field, 0, 20);
						$display_second_static_field = "SALARY ".$month_generate."-".$year_generate;
					
						$salary_data[$key]['organization_account_number'] = $organization_account_number;
						//$salary_data[$key]['organization_account_number'] = (string)'00000587198545885247';
						$salary_data[$key]['uacc_ext_bank_acc_no'] = $value['uacc_ext_bank_acc_no'];
						$salary_data[$key]['uacc_ext_bank_username'] = ucwords($value['uacc_ext_bank_username']);
						$salary_data[$key]['salm_net_amount'] = number_format((float)$value['salm_net_amount'], 2, '.', '');
						$salary_data[$key]['static_n'] = "N";
						$salary_data[$key]['current_date'] = $current_date;
						$salary_data[$key]['uacc_ext_bank_isfc_code'] = ucwords($value['uacc_ext_bank_isfc_code']);
						$salary_data[$key]['space_one'] = "";
						$salary_data[$key]['space_two'] = "";
						$salary_data[$key]['uacc_ext_contact_no1'] = $value['uacc_ext_contact_no1'];
						$salary_data[$key]['uacc_email'] = $value['uacc_email'];
						$salary_data[$key]['space_three'] = "";
						$salary_data[$key]['space_four'] = "";
						$salary_data[$key]['space_five'] = "";
						$salary_data[$key]['space_six'] = "";
						$salary_data[$key]['space_seven'] = "";
						$salary_data[$key]['space_eight'] = "";
						$salary_data[$key]['space_nine'] = "";
						$salary_data[$key]['space_ten'] = "";
						$salary_data[$key]['space_eleven'] = "";
						$salary_data[$key]['static_one'] = $display_first_static_field;
					}

					
					$this->load->helper('download');  
					$this->load->library('excel');
					$generate_m = $generate_start_date->format("F");
					$generate_y = $generate_start_date->format("y");
					$generate_day_digit = date('d');
					$generate_month_digit = date('m');
					$salary_master_data["salm_month_year_title"] = $generate_m . "-" . $generate_y;
					$filename = "ITSPL_Salary_".$generate_m.'_'.$generate_y.".xls";

					$objPHPExcel = new PHPExcel();

					
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						)
					);
					$styleArrayData = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						// 'font'  => array(
						// 	'bold'  => true,
						// ),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						),
						// 'fill' => array(
						// 	'type' => PHPExcel_Style_Fill::FILL_SOLID,
						// 	'color' => array('rgb' => 'ffff00')
						// ),	
					);
					$styleArrayRecord = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
							)
					);
					$styleNewJoining = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
						),
						'borders' => array(
							'allborders' => array(
								'style' => PHPExcel_Style_Border::BORDER_THIN
							)
							)
					);

					// set Header second row
					//$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Sr No')->getStyle('A1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Debit A/c Number')->getStyle('A1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Beneficiary A/c Number')->getStyle('B1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Beneficiary Name')->getStyle('C1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Amount')->getStyle('D1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Payment Type')->getStyle('E1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Payment date')->getStyle('F1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'IFSC Code')->getStyle('G1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Payable Location')->getStyle('H1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Print Location')->getStyle('I1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Beneficiary.Mobile No.')->getStyle('J1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Beneficiary email-id')->getStyle('K1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Bene Address 1')->getStyle('L1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Bene Address 2')->getStyle('M1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Bene Address 3')->getStyle('N1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Bene Address 4')->getStyle('O1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Add detail 1')->getStyle('P1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Add detail 2')->getStyle('Q1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Add detail 3')->getStyle('R1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Add detail 4')->getStyle('S1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Add detail 5')->getStyle('T1')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Remarks')->getStyle('U1')->applyFromArray($styleArrayData);
					

					$new_user_store = array();
					$resign_user_store = array();
					$esicUserList = array();
					$rowCount = 2;
					$count = 1;

					//Loop for current employee
					foreach ($salary_data as $key => $value) {

							$organization_account_number = $value['organization_account_number'];
							$uacc_ext_bank_acc_no = $value['uacc_ext_bank_acc_no'];
							$user_dis_name = $value['uacc_ext_bank_username'];
							$salm_net_amount = $value['salm_net_amount'];
							$static_payment_type = $value['static_n'];
							$cureentDate = $value['current_date'];
							
							
							//$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $organization_account_number.' ', PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $value['uacc_ext_bank_acc_no'].' ')->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['uacc_ext_bank_username']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $value['salm_net_amount'])->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $value['static_n'])->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $value['current_date'])->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $value['uacc_ext_bank_isfc_code'])->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $value['space_one'])->getStyle('H' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $value['space_two'])->getStyle('I' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $value['uacc_ext_contact_no1'].' ')->getStyle('J' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $value['uacc_email'])->getStyle('K' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $value['space_three'])->getStyle('L' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $value['space_four'])->getStyle('M' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $value['space_five'])->getStyle('N' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $value['space_six'])->getStyle('O' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $value['space_seven'])->getStyle('P' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $value['space_eight'])->getStyle('Q' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $value['space_nine'])->getStyle('R' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $value['space_ten'])->getStyle('S' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $value['space_eleven'])->getStyle('T' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $value['static_one'])->getStyle('U' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
							$count++;
							empty($data1);
							//End Provident fund condition		
					}

				
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');  
					$objWriter->save('php://output');
					$return_value = true;
				}	
			} catch (Exception $exc) {
			}
		}
		return $return_value;
	}

	public function get_bonus_incometax($month = NULL, $year = NULL) {
		if ($month === NULL || $year === NULL) {
			return ['increment_total' => 0, 'tds_total' => 0];
		}

		// Convert month name to month number (e.g., April -> 04)
		$month_num = date('m', strtotime($month));

		// Start & end date of that month
		$month_start = date("Y-m-01", strtotime("$year-$month_num-01"));
		$month_end   = date("Y-m-t", strtotime("$year-$month_num-01"));

		// 1st query: increment total
		$this->db->select_sum('spal_increment_amount', 'increment_total');
		$this->db->from('salary_performance_allowance');
		$this->db->where('spal_applicable_date >=', $month_start);
		$this->db->where('spal_applicable_date <=', $month_end);
		$query1 = $this->db->get();
		$row1   = $query1->row();

		// 2nd query: TDS total

		$this->db->select_sum('t1.tds_amount', 'tds_total');
		$this->db->from('tds_deduction t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$this->db->where('t2.uacc_active', 1);  // check your real column name
		$this->db->where('t1.tds_month_id', $month_num);
		$this->db->where('t1.tds_year_id', $year);

		$query2 = $this->db->get();
		$row2   = $query2->row();
		$tds_total = $row2 ? ($row2->tds_total ?? 0) : 0;

		return [
			'increment_total' => $row1->increment_total ?? 0,
			'tds_total'       => $tds_total
		];
	}
}



