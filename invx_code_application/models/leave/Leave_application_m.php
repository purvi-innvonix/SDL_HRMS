<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_application_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_1";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
		$this->recursion_leaves_user_list = array();
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('leave_master');
			$this->db->where("leav_id", $id);
			$this->db->where("leav_is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	/**
	 * Check if a user has a specific type of leave on a specific day.
	 */
	private function has_leave($user_id, $day, $primary_type, $exclude_id = NULL) {
		$this->db->from("leave_master");
		$this->db->where("leav_uacc_id", $user_id);
		$this->db->where("leav_start_date <= ", $day . " 00:00:00");
		$this->db->where("leav_end_date >= ", $day . " 00:00:00");
		$this->db->where("leav_primary_type", $primary_type);
		$this->db->where("leav_is_delete", FALSE);
		$this->db->where_in("leav_status", array(1, 2)); // Pending or Approved
		if ($exclude_id) {
			$this->db->where("leav_id !=", $exclude_id);
		}
		return $this->db->count_all_results() > 0;
	}

	private function validate_sick_paid_combination($user_id, $start_date, $end_date, $primary_type, $exclude_id = NULL) {
		$isPrivilegedUser = $this->auth->is_admin() || is_admin_modrater() || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_add")));
		if ($isPrivilegedUser) return TRUE;

		$start_date_obj = (is_string($start_date) ? (DateTime::createFromFormat('d-m-Y', $start_date) ?: DateTime::createFromFormat('Y-m-d', $start_date)) : $start_date);
		$end_date_obj = (is_string($end_date) ? (DateTime::createFromFormat('d-m-Y', $end_date) ?: DateTime::createFromFormat('Y-m-d', $end_date)) : $end_date);
		
		if (!$start_date_obj || !$end_date_obj) return TRUE;

		$start_date_str = $start_date_obj->format('Y-m-d');
		$end_date_str = $end_date_obj->format('Y-m-d');

		// if ($primary_type == LEAVE_PRIMARY_TYPE_SICK) {
		// 	// Case: PL then SL. Check if Previous Working Day was PL.
		// 	$prev_day = date('Y-m-d', strtotime($start_date_str . ' -1 day'));
		// 	while ($this->is_non_working_day_v3($prev_day)) {
		// 		$prev_day = date('Y-m-d', strtotime($prev_day . ' -1 day'));
		// 	}
		// 	// if ($this->has_leave($user_id, $prev_day, LEAVE_PRIMARY_TYPE_PAID, $exclude_id)) {
		// 	// 	$this->auth->set_error_message("System has restricted you from applying for sick leave as you have utilized a paid leave (PL) on the previous working day. Please contact HR or your reporting manager for further assistance.");
		// 	// 	return FALSE;
		// 	// }
		// } elseif ($primary_type == LEAVE_PRIMARY_TYPE_PAID) {
		// 	// Case: PL then SL. Check if Next Working Day is SL.
		// 	$next_day = date('Y-m-d', strtotime($end_date_str . ' +1 day'));
		// 	while ($this->is_non_working_day_v3($next_day)) {
		// 		$next_day = date('Y-m-d', strtotime($next_day . ' +1 day'));
		// 	}
		// 	if ($this->has_leave($user_id, $next_day, LEAVE_PRIMARY_TYPE_SICK, $exclude_id)) {
		// 		$this->auth->set_error_message("System has restricted you from applying for paid leave (PL) as you have a sick leave scheduled for the following working day.");
		// 		return FALSE;
		// 	}
		// }

		return TRUE;
	}

	public function get_users() {
		
		$sql_select = array("uacc_id", "concat(first_name,' ',last_name) as Employeename");
		$this->db->select($sql_select);
		$this->db->from('user_accounts');
		$this->db->where('uacc_active', TRUE);
		$result = $this->db->get()->result_array();
		//var_dump($result);exit;
		return $result;
	}

	/* public function weekOfMonth($date) {

		$firstOfMonth = date("Y-m-01", $date);
		$firstOfMonth = date("Y-m-d", strtotime($firstOfMonth));

		//If Month start from Sunday - start
		$dayOfWeek = date("l", strtotime($firstOfMonth));
		if ($dayOfWeek == 'Sunday') {
			return intval(date("W", $date)) - intval(date("W", strtotime($firstOfMonth)));
			//If Month start from Sunday - end
		} else {
			return intval(date("W", $date)) - intval(date("W", strtotime($firstOfMonth))) + 1;
		}

	} */

	public function weekOfMonth($date) {
		$firstOfMonth = date("Y-m-01", $date);
		$firstOfMonth = date("Y-m-d", strtotime($firstOfMonth));

		$getCurrentYear = date("Y-01-01", strtotime($firstOfMonth));

		//If Month start from Sunday - start
		$dayOfWeek = date("l", strtotime($firstOfMonth));
		if ($dayOfWeek == 'Sunday') {
			if($firstOfMonth == $getCurrentYear){
				return intval(53) - intval(date("W", strtotime($firstOfMonth)));
			}else{
				return intval(date("W", $date)) - intval(date("W", strtotime($firstOfMonth)));
			}
			//If Month start from Sunday - end
		} else {
			if($firstOfMonth == $getCurrentYear){
				return intval(52) - intval(date("W", strtotime($firstOfMonth))) + 1;
			}else{
				return intval(date("W", $date)) - intval(date("W", strtotime($firstOfMonth))) + 1;
			}
		}

	}

	public function leaveDaysCount($startdate, $endDate) {
		$events = array();
		$total = 0;
		$leav_no_of_days = 0;
		$total_no_of_holidays = 0;
		$from_date = date("Y-m-d", strtotime($startdate));
		$to_date = date("Y-m-d", strtotime($endDate));

		$holidays_list = get_holiday_list($from_date, $to_date);
		$working_day = get_working_days_from_table();
		$holidays = array();
		if (isset($holidays_list) && !empty($holidays_list) && count($holidays_list)) {
			foreach ($holidays_list as $value) {
				$hldm_date = new DateTime($value['hldm_date']);
				$holidays[] = $hldm_date->format("Y-m-d");
			}
		}

		for ($j = $from_date; $j <= $to_date;) {
			$leav_no_of_days++;
			$week_day = $this->weekOfMonth(strtotime($j));
			$dates = date('Y-m-d', strtotime($j));
			$dt = new DateTime($dates);
			$daydate = $dt->format('l');

			if ($daydate == 'Sunday') {
				$daydate = 0;
			} else if ($daydate == 'Monday') {
				$daydate = 1;
			} else if ($daydate == 'Tuesday') {
				$daydate = 2;
			} else if ($daydate == 'Wednesday') {
				$daydate = 3;
			} else if ($daydate == 'Thursday') {
				$daydate = 4;
			} else if ($daydate == 'Friday') {
				$daydate = 5;
			} else {
				$daydate = 6;
			}

			//echo $week_day;
			if ($week_day == 1) {
				if ($daydate == 6) {
					$total++;
					$date_details = $dates;
					$e2 = array();
					$e2['title'] = 'First Saturday ';
					$e2['start'] = $date_details;
					array_push($events, $e2);
				}
			}

			if ($week_day == 2) {
				if ($daydate == 6) {
					$total++;
					$date_details = $dates;
					$e12 = array();
					$e12['title'] = 'Second Saturday ';
					$e12['start'] = $date_details;
					array_push($events, $e12);
				}
			}

			if ($week_day == 3) {
				if ($daydate == 6) {
					$total++;
					$date_details = $dates;
					$e3 = array();
					$e3['title'] = 'Third Saturday ';
					$e3['start'] = $date_details;
					array_push($events, $e3);
				}
			}

			/**Count total saturday in specific month */
			$selected_month = date("m", strtotime($startdate));
			$selected_year = date("Y", strtotime($endDate));	
			$count_month_saturday = total_saturdays_month($selected_month, $selected_year);

			/** If fifth saturday of month then count forth saturday holiday */
			if($count_month_saturday == 5){
				if ($week_day == 4) {
					if ($daydate == 6) {
						$total++;
						$date_details = $dates;
						$e13 = array();
						$e13['title'] = 'Fourth Saturday ';
						$e13['start'] = $date_details;
						array_push($events, $e13);
					}
				}
			}	
			/**End code */

			if ($daydate == 0) {
				$total++;
				$date_details = $dates;
				$e4 = array();
				$e4['title'] = 'Sunday';
				$e4['start'] = $date_details;
				array_push($events, $e4);
			}
			// get total holiday between this date
			if (in_array($dates, $holidays)) {
				$total++;
				$date_details = $dates;
				$e4 = array();
				$e4['title'] = 'Holiday';
				$e4['start'] = $date_details;
				array_push($events, $e4);
			}

			// get check working day between this date
			if (in_array($dates, $working_day)) {
				$total--;
				$date_details = $dates;
				$e4 = array();
				$e4['title'] = 'Working Day';
				$e4['start'] = $date_details;
				//array_push($events, $e4);
			}
			$j = date('Y-m-d', strtotime($j . ' +1 day'));
		}

		//echo 'total first saturday, third saturday,sunday and holidays:' . $total;
		$leav_no_of_days = $leav_no_of_days - $total;
		return $leav_no_of_days;
	}

	/**Get total saturday of specific month by passing month and year */
	function total_saturdays_month($month,$year){
		$saturdays=0;
		$total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
		for($i=1;$i<=$total_days;$i++)
		if(date('N',strtotime($year.'-'.$month.'-'.$i))==6)
		$saturdays++;
		return $saturdays;
	}
	/** End code */

	public function post() {
		$paid_leave_in_prob_month = NULL;
		$add_on_leave_flag = FALSE;
		$leav_uacc_id = $this->input->post("leav_uacc_id");

		//  if (is_admin_modrater()) {
		// 	$user_id = intval($this->input->post("leav_uacc_id"));
		// } else {
		// 	$user_id = intval($this->current_user["uacc_id"]);
		// }
		if (isset($leav_uacc_id)) {
			$leav_uacc_id = intval($this->input->post("leav_uacc_id"));
		} else {
			$leav_uacc_id = intval($this->current_user["uacc_id"]);
		}	
			//if employee left organization then not allow to add leave
			if(isset($leav_uacc_id) && !empty($leav_uacc_id) ){
				$this->db->select('uacc_ext_id, uacc_ext_resignation_date, final_good_bye');
				$this->db->from('user_accounts_extrainfo');
				//$this->db->where('uacc_ext_resignation_date !=', NULL);
				$this->db->where('uacc_id', $leav_uacc_id);
				$sql_query = $this->db->get()->row();
				$get_uacc_ext_resignation_date = $sql_query->uacc_ext_resignation_date;
				$get_uacc_final_good_bye = $sql_query->final_good_bye;
				// if ($get_uacc_final_good_bye) {
				// 	$this->auth->set_error_message("Not allow to add leave because user left organization.");
				// 	return FALSE;
				// }
			}
			//end code of resignation date check
		//}
		$user_id = $leav_uacc_id;
		$leav_start_date = $this->input->post("leav_start_date");
		$leav_start_date_format = date('Y-m-d', strtotime($leav_start_date));
		$leav_present_date = $this->input->post("leav_present_date");
		$leav_end_date = $this->input->post("leav_end_date");
		$leav_type = ($this->input->post("leav_type") != null ? 2 : 1);

		// $this->db->select('date');
		// $this->db->from('in_out_time');
		// $this->db->join('leave_master', 'in_out_time.uacc_id = leave_master.leav_uacc_id');
		// $this->db->where('in_out_time.uacc_id', $user_id);
		// $this->db->where('in_out_time.date', $leav_start_date_format);
		// $this->db->where('leave_master.leav_primary_type',1);
		// $query = $this->db->get();
		// if ($query->num_rows() > 0) {
		// 	$this->auth->set_error_message("You can not applied leave for this date please contact HR");
		// 	return FALSE;
		// }

		// Resignation leave rules:
		// - Notice leave only on/after resignation date (not for previous days)
		// - Sick leave allowed for dates before resignation (e.g. previous day if resigned today)
		// - Other leave types blocked after resignation
		$posted_leave_type = intval($this->input->post("leav_primary_type"));
		$posted_leave_start = DateTime::createFromFormat('d-m-Y', $this->input->post("leav_start_date"));
		$posted_leave_end = DateTime::createFromFormat('d-m-Y', $this->input->post("leav_end_date"));
		if ($posted_leave_start) { $posted_leave_start->setTime(0, 0, 0); }
		if ($posted_leave_end) { $posted_leave_end->setTime(0, 0, 0); }

		if($get_uacc_ext_resignation_date){
			$resign_date = new DateTime($get_uacc_ext_resignation_date);
			$resign_date->setTime(0, 0, 0);

			if ($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_SICK)) {
				if (!$posted_leave_start || !$posted_leave_end || $posted_leave_start >= $resign_date || $posted_leave_end >= $resign_date) {
					$this->auth->set_error_message("After resignation, Sick Leave is allowed only for dates before the resignation date.");
					return FALSE;
				}
			} else if ($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_NOTICE)) {
				if (!$posted_leave_start || $posted_leave_start < $resign_date) {
					$this->auth->set_error_message("Notice Period Leave is not permitted for dates before the resignation date.");
					return FALSE;
				}
			} else {
				$this->auth->set_error_message("After resignation, only Notice Leave (from resignation date) or Sick Leave (before resignation date) is allowed.");
				return FALSE;
			}
		}else if($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_NOTICE)){
			$this->auth->set_error_message("Can not add notice leave because resignation date is not added.");
			return FALSE;
		}

		$totalBirthdayLeave = 0;

		/**Check Birthday leave validations */
		if($this->input->post("leav_primary_type") == intval(LEAVE_PRIMARY_TYPE_BIRTHDAY)){
			$getCurrentYear = date('Y', time());
			$getCurrentMonth = date('m', time());
			$getFinancialYear = getFinancialYear($getCurrentMonth, $getCurrentYear);
			$startingYear = $getFinancialYear['start_year']; //start financial year
			$endingYear = $getFinancialYear['end_year']; //end financial year 

			$getUserBirthdayLeave = get_preference_setting(); //get prefereance data
			$totalBirthdayLeave = $getUserBirthdayLeave['birthday_leave']; //total no of birthday leave

			//Get User Data
			$getUserData = get_user_active_list($user_id);

			if($getUserData){
				$userBirthDate = $getUserData[0]['uacc_dob']; //get user birthdate.
				$userBirthDateFormate = date("d-m", strtotime($userBirthDate));
				$userBirthdateFinal = $userBirthDateFormate."-".$getCurrentYear;//User apply birthday leave

				$getBirthDateData = getYearBasedLeaveType($user_id, LEAVE_PRIMARY_TYPE_BIRTHDAY, $startingYear, $endingYear); //check user already apply leave or not	

				//Check User birthdate server side validation
				if($userBirthdateFinal != $this->input->post("leav_start_date")){
					$this->auth->set_error_message("Your birthdate not match");
					return FALSE;
				}

				//Check User birthdate server side validation
				if($userBirthdateFinal != $this->input->post("leav_end_date")){	
					$this->auth->set_error_message("Your birthdate not match");
					return FALSE;
				}

				// Birthday leave can be applied up to the birthday; not available after it
				$birthdayLeaveDate = DateTime::createFromFormat('d-m-Y', $userBirthdateFinal);
				$today = new DateTime('today');
				if ($birthdayLeaveDate && $today > $birthdayLeaveDate) {
					$this->auth->set_error_message("Birthday leave is not available after your birthday.");
					return FALSE;
				}

				//Check User total no of birthday leave in server side validation
				if($totalBirthdayLeave != $this->input->post("leav_no_of_days")){
					$this->auth->set_error_message("You can only apply birthday leave total no of " .$totalBirthdayLeave." day leaves");
					return FALSE;
				}

				//If user apply or approve birthday leave so not apply second time.
				if($getBirthDateData && count($getBirthDateData) > 0){
					if($getBirthDateData[0]['leav_status'] == intval(1)){
						$this->auth->set_error_message("You are already apply for birthday leave");
						return FALSE;
					}else{
						$this->auth->set_error_message("You are already used birthday leave");
						return FALSE;
					}
				}

				//Check Leave Reason
				$leaveBirthdayReason = "Birthday leave.";
				if($leaveBirthdayReason != $this->input->post("leav_reason")){
					$this->auth->set_error_message("Your birthday leave reason not valid");
					return FALSE;
				}
				$add_on_leave_flag = TRUE;
			}else{
				$this->auth->set_error_message("User data not found");
				return FALSE;
			}
		} //End birthday validations

		$totalAnniversaryLeave = 0;
		/**Check Anniversary leave validations */
		if($this->input->post("leav_primary_type") == intval(LEAVE_PRIMARY_TYPE_ANNIVERSARY)){
			$getCurrentYear = date('Y', time());
			$getCurrentMonth = date('m', time());
			$getFinancialYear = getFinancialYear($getCurrentMonth, $getCurrentYear);
			$startingYear = $getFinancialYear['start_year']; //start financial year
			$endingYear = $getFinancialYear['end_year']; //end financial year 

			$getUserBirthdayLeave = get_preference_setting(); //get prefereance data
			$totalAnniversaryLeave = $getUserBirthdayLeave['anniversary_leave']; //total no of birthday leave

			//Get User Data
			$getUserData = get_user_active_list($user_id);

			if($getUserData){
				$userAnniversaryDate = $getUserData[0]['uacc_anniversary_dt']; //get user anniversary leave
				$userAnniversaryFormate = date("d-m", strtotime($userAnniversaryDate));
				$userAnniversaryFinal = $userAnniversaryFormate."-".$getCurrentYear;//User apply anniversary leave

				$getAnniversaryData = getYearBasedLeaveType($user_id, LEAVE_PRIMARY_TYPE_ANNIVERSARY, $startingYear, $endingYear); //check user already apply leave or not	

				//Check User anniversary server side validation
				if($userAnniversaryFinal != $this->input->post("leav_start_date")){
					$this->auth->set_error_message("Your anniversary date not match");
					return FALSE;
				}

				//Check User anniversary server side validation
				if($userAnniversaryFinal != $this->input->post("leav_end_date")){	
					$this->auth->set_error_message("Your anniversary date not match");
					return FALSE;
				}

				// Anniversary leave must be applied at least 2 days before the anniversary
				$anniversaryLeaveDate = DateTime::createFromFormat('d-m-Y', $userAnniversaryFinal);
				$minApplyDate = new DateTime('today');
				$minApplyDate->modify('+2 days');
				if ($anniversaryLeaveDate && $anniversaryLeaveDate < $minApplyDate) {
					$this->auth->set_error_message("You must apply anniversary leave at least 2 days before your anniversary.");
					return FALSE;
				}

				//Check User total no of anniversary leave in server side validation
				if($totalAnniversaryLeave != $this->input->post("leav_no_of_days")){
					$this->auth->set_error_message("You can only apply anniversary leave total no of " .$totalAnniversaryLeave." day leave");
					return FALSE;
				}

				//If user apply or approve anniversary leave so not apply second time.
				if($getAnniversaryData && count($getAnniversaryData) > 0){
					if($getAnniversaryData[0]['leav_status'] == intval(1)){
						$this->auth->set_error_message("You are already apply for anniversary leave");
						return FALSE;
					}else{
						$this->auth->set_error_message("You are already used anniversary leave");
						return FALSE;
					}
				}

				//Check Leave Reason
				$leaveAnniversaryReason = "Anniversary leave.";
				if($leaveAnniversaryReason != $this->input->post("leav_reason")){
					$this->auth->set_error_message("Your Anniversary leave reason not valid");
					return FALSE;
				}
				$add_on_leave_flag = TRUE;
			}else{
				$this->auth->set_error_message("User data not found");
				return FALSE;
			}
		} //End anniversary validations

		/**Check if leave No of days is "0" then not possible to add leave */
		if ($this->input->post("leav_no_of_days") == 0) {
			$this->auth->set_error_message("You can not add leave on non working days.");
			return FALSE;
		}
		/**End code */

		//Check For Leave in confirmation month**********START**********/

		$leav_primary_type = $this->input->post("leav_primary_type");
		$status = get_user_status($user_id);
		$if_confirmed = $status['uacc_ext_join_status'];
		$get_user_status = $status['uacc_ext_join_status'];

		$list = $this->config->item("app_settings_9");
		$confirm_key = array_search("Confirm", array_column($list, 'key'));
		$on_probation_key = array_search("On Probation", array_column($list, 'key'));

		if (intval($if_confirmed) == intval($list[$confirm_key]['key'])) {
			//$valid_leave = FALSE;
			$paid_leave_in_prob_month = leave_aftr_confirmation_inConfMonth($user_id, $leav_start_date, $leav_end_date);
			if ($paid_leave_in_prob_month == 'user_cant_add') {
				$this->auth->set_error_message("You can not add leave in probation month, please contact HR.");
				return FALSE;
			}
			if ($paid_leave_in_prob_month == 'count_its_as_prob') {
				$list = $this->config->item("app_settings_14");
				$prob_leave_key = array_search("probation_leave", array_column($list, 'dev_key'));
				$leav_primary_type = $list[$prob_leave_key]['key'];
			}
		}

		//Check For Leave in confirmation month*********END************/

		/* can not add prob leave for conrmied user start*/
		$list1 = $this->config->item("app_settings_14");
		$prob_leave_key1 = array_search("probation_leave", array_column($list1, 'dev_key'));
		//$leav_primary_type1 = $list1[$prob_leave_key1]['key'];
		$leav_primary_type1 = intval(3);
		$get_leav_primary_type = trim($this->input->post("leav_primary_type"));

		if (($get_leav_primary_type == $leav_primary_type1) && (intval($if_confirmed) == intval($list[$confirm_key]['key']))) {
			$this->auth->set_error_message("You can not add probation leave for confirmed user.");
			return FALSE;
		}
		/* can not add prob leave for conrmied user end*/

		/**Not allow to add paid leave and sick leave for Probation User */
		if (intval($get_user_status) == intval(2)) {
			$get_paid_leave_key1 = intval(2);
			$get_sick_leave_key1 = intval(1);
			if($get_leav_primary_type == $get_paid_leave_key1){
				$this->auth->set_error_message("Can not add paid leave because user is on probation");
				return FALSE;
			}else if($get_leav_primary_type == $get_sick_leave_key1){
				$this->auth->set_error_message("Can not add sick leave because user is on probation");
				return FALSE;
			}
		}
		/**End code*/

		/**Not allow to add paid leave and sick leave for Intern User */
		if (intval($get_user_status) == intval(3)) {
			$get_paid_leave_key1 = intval(2);
			$get_sick_leave_key1 = intval(1);
			if($get_leav_primary_type == $get_paid_leave_key1){
				$this->auth->set_error_message("Can not add paid leave because user status is intern");
				return FALSE;
			}else if($get_leav_primary_type == $get_sick_leave_key1){
				$this->auth->set_error_message("Can not add sick leave because user status is intern");
				return FALSE;
			}
		}
		/**End code*/

		$leav_no_of_days = $this->leaveDaysCount($leav_start_date, $leav_end_date);

		// Long paid leave validation: > 4 days requires 1 month advance notice
		$isPrivilegedUser = $this->auth->is_admin() || is_admin_modrater() || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_add")));
		
		if (!$isPrivilegedUser) {
			// Long paid leave validation: > 4 days requires 1 month advance notice
			if ($this->input->post("leav_primary_type") == LEAVE_PRIMARY_TYPE_PAID && $leav_no_of_days > 4) {
				$leav_start_date_obj = DateTime::createFromFormat('d-m-Y', $leav_start_date);
				$one_month_advance = new DateTime();
				$one_month_advance->modify('+1 month');
				if ($leav_start_date_obj < $one_month_advance) {
					$this->auth->set_error_message("Long paid leave (more than 4 days) must be submitted at least one month in advance.");
					return FALSE;
				}
			}

			// SL/PL Collision Check
			if (!$this->validate_sick_paid_combination($leav_uacc_id, $leav_start_date, $leav_end_date, $leav_primary_type)) {
				return FALSE;
			}
		}
		
		if ($leav_start_date == $leav_end_date && $leav_no_of_days > 0) {
			if ($leav_type == 2) {
				$leav_no_of_days = 0.5;
			}
		}

		if($leav_primary_type == LEAVE_PRIMARY_TYPE_BIRTHDAY){
			$leav_no_of_days = $totalBirthdayLeave;
			$leav_type = 2;
		}
		if($leav_primary_type == LEAVE_PRIMARY_TYPE_ANNIVERSARY){
			$leav_no_of_days = $totalAnniversaryLeave;
			$leav_type = 2;
		}
		$this->db->trans_begin();
		$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_start_date . " " . "00:00:00");
		$leav_end_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_end_date . " " . "00:00:00");
		$is_email_send = FALSE;

		$list = $this->config->item("app_settings_7");
		$foud_key = array_search("status_pending", array_column($list, 'dev_key'));
		$leav_status = intval($list[$foud_key]['key']);

		$leav_no_of_days = floatval($this->input->post("leav_no_of_days")) == floatval($leav_no_of_days) ? floatval($this->input->post("leav_no_of_days")) : floatval($leav_no_of_days);

		$comp_leave_key1 = array_search("comp_leave", array_column($list1, 'dev_key'));
		$leav_primary_type1 = $list1[$comp_leave_key1]['key'];
		if ($leav_present_date != '' && ($leav_primary_type == $leav_primary_type1)) {
			$leav_present_date = DateTime::createFromFormat('d-m-Y', $leav_present_date);
			$leav_present_date = $leav_present_date->format("Y-m-d");
		}

		$return_value = FALSE;
		$user_data = array(
			"leav_primary_type" => $leav_primary_type,
			"leav_type" => $leav_type,
			'leav_reason' => $this->input->post("leav_reason"),
			'leav_no_of_days' => $leav_no_of_days,
			'leav_start_date' => $leav_start_date->format("Y-m-d H:i:s"),
			'leav_end_date' => $leav_end_date->format("Y-m-d H:i:s"),
			"leav_uacc_id" => $leav_uacc_id,
			"leav_status" => $leav_status,
			"leav_created_by" => $this->current_user["uacc_id"],
			"leav_updated_by" => $this->current_user["uacc_id"],
			"leav_created_date" => date("Y-m-d H:i:s"),
			"leav_updated_date" => date("Y-m-d H:i:s"),
			"leav_ip_address" => $this->input->ip_address(),
			"leav_is_delete" => FALSE,
			"leav_present_date" => ((isset($leav_present_date) && !empty($leav_present_date)) ? $leav_present_date : NULL),
			"add_on_leave" => ((isset($add_on_leave_flag) && !empty($add_on_leave_flag)) ? $add_on_leave_flag : NULL),
			"leav_is_pattern_detected" => $this->check_leave_pattern_flag($leav_uacc_id, $leav_start_date->format("Y-m-d"), $leav_end_date->format("Y-m-d"), $leav_primary_type),
			"leave_certificate" => $this->input->post("leave_certificate") ? $this->input->post("leave_certificate") : "",
		);

		$this->db->insert("leave_master", $user_data);
		$insert_id = $this->db->insert_id();

		// Update flags of partner leaves
		if ($insert_id) {
			$p_start = $leav_start_date->format("Y-m-d");
			$p_end = $leav_end_date->format("Y-m-d");
			$partner_ids = array();

			if ($leav_primary_type == LEAVE_PRIMARY_TYPE_SICK) {
				$next_working_day = date('Y-m-d', strtotime($p_end . ' +1 day'));
				while ($this->is_non_working_day_v3($next_working_day)) {
					$next_working_day = date('Y-m-d', strtotime($next_working_day . ' +1 day'));
				}
				$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
				$this->db->where("leav_uacc_id", $leav_uacc_id);
				$this->db->where("leav_start_date <= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PAID);
				$this->db->where("leav_is_delete", FALSE);
				$partners = $this->db->get("leave_master")->result();
				foreach ($partners as $p) { $partner_ids[] = $p; }
			} elseif ($leav_primary_type == LEAVE_PRIMARY_TYPE_PAID) {
				$prev_working_day = date('Y-m-d', strtotime($p_start . ' -1 day'));
				while ($this->is_non_working_day_v3($prev_working_day)) {
					$prev_working_day = date('Y-m-d', strtotime($prev_working_day . ' -1 day'));
				}
				$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
				$this->db->where("leav_uacc_id", $leav_uacc_id);
				$this->db->where("leav_start_date <= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_SICK);
				$this->db->where("leav_is_delete", FALSE);
				$partners = $this->db->get("leave_master")->result();
				foreach ($partners as $p) { $partner_ids[] = $p; }
			}

			foreach ($partner_ids as $p_item) {
				$new_f = $this->check_leave_pattern_flag($leav_uacc_id, $p_item->leav_start_date, $p_item->leav_end_date, $p_item->leav_primary_type);
				$this->db->where("leav_id", $p_item->leav_id);
				$this->db->update("leave_master", array("leav_is_pattern_detected" => $new_f));
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			if($add_on_leave_flag == FALSE){
				$this->update_add_on_leave($leav_uacc_id, $leav_start_date->format("Y-m-d H:i:s"),$leav_end_date->format("Y-m-d H:i:s"));// Update Add on Leave flag.
			}
			$leav_apply_data = $this->get_list($insert_id);

			if (isset($leav_apply_data) && !empty($leav_apply_data)) {
				$leav_apply_data = $leav_apply_data[0];
				$email_data = array();
				$leav_apply_data["pattern_warning"] = '';
				if (intval($leav_apply_data['leav_is_pattern_detected']) == 1) {
					if (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_SICK) {
						$leav_apply_data["pattern_warning"] = 'Warning: User has applied Sick Leave before a holiday/weekend and Paid Leave after it. ';
					} elseif (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_PAID) {
						$leav_apply_data["pattern_warning"] = 'Warning: User has applied Paid Leave after a holiday/weekend with Sick Leave before it.';
					}
				}

				if (isset($list) && !empty($list)) {
					foreach ($list as $list_key => $list_value) {
						if (intval($list_value["key"]) == intval($leav_apply_data["leav_status"])) {
							$leav_apply_data["leav_status_str"] = $list_value["value"];
						}
					}
				}
				$temp = new DateTime($leav_apply_data["leav_start_date"]);
				$leav_apply_data["leav_start_date_str"] = $temp->format("jS F Y");
				$temp = new DateTime($leav_apply_data["leav_end_date"]);
				$leav_apply_data["leav_end_date_str"] = $temp->format("jS F Y");
				$temp = new DateTime($leav_apply_data["leav_created_date"]);
				$leav_apply_data["leav_created_date_str"] = $temp->format("jS F Y");

				/**for leave type*/
				$st_date = new DateTime($leav_apply_data["leav_start_date"]);
				$leave_starting_date = $st_date->format("d-m-Y");
				$en_date = new DateTime($leav_apply_data["leav_end_date"]);
				$leave_ending_date = $en_date->format("d-m-Y");

				//for leave primary type, sick leave, probation leave
				$list_leave_pri = $this->config->item("app_settings_14");
				if (isset($list_leave_pri) && !empty($list_leave_pri)) {
					foreach ($list_leave_pri as $list_key => $list_value) {
						if (intval($list_value["key"]) == intval($leav_apply_data["leav_primary_type"])) {
							$leav_apply_data["leave_primary_type_str"] = $list_value["value"];
						}
					}
				}

				//for leave type, half day leave, full day leave
				$list_leave_type = $this->config->item("app_settings_6");
				if (isset($list_leave_type) && !empty($list_leave_type)) {
					foreach ($list_leave_type as $list_key => $list_value_type) {
						if (intval($list_value_type["key"]) == intval($leav_apply_data["leav_type"])) {
							$leav_apply_data["leave_type_str"] = $list_value_type["value"];
						}
					}
				}

				if($st_date == $en_date){
					$leav_apply_data["leave_date_range_str"] = $leave_starting_date;
				}else{
					$leav_apply_data["leave_date_range_str"] = $leave_starting_date." to ".$leave_ending_date;
				}
				/**End code*/

				$this->db->select("t3.uacc_id,t3.uacc_email,t3.last_name,t3.first_name");
				$this->db->from("user_accounts t1");
				$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
				$this->db->join('user_accounts t3', 't2.uacc_ext_report_to_uacc_fk = t3.uacc_id', "inner");
				$this->db->where('t1.uacc_active', TRUE);
				$this->db->where('t1.uacc_id', $leav_uacc_id);

				$sql_query_set = $this->db->get();
				if ($sql_query_set->num_rows() > 0) {
					$sql_query_result = $sql_query_set->row_array();
					$email_data["to"] = array($sql_query_result["uacc_email"]);
					$email_data["cc"] = array(HR_EMAIL);
					$email_data["bcc"] = array(ADMIN_EMAIL);
					$leav_apply_data["report_to_first_name"] = $sql_query_result["first_name"];
					$leav_apply_data["report_to_last_name"] = $sql_query_result["last_name"];
				} else {
					$leav_apply_data["report_to_first_name"] = HR_FIRST_NAME;
					$leav_apply_data["report_to_last_name"] = HR_LAST_NAME;
					$email_data["to"] = array(HR_EMAIL);
					$email_data["bcc"] = array(ADMIN_EMAIL);
				}

				$this->load->model("administrative/email_temp_m");
				$this->load->library('parser');

				//$email_template = $this->email_temp_m->index(1);
				$email_template = $this->email_temp_m->index(NULL, "leave_application_request");
				$email_template = $email_template[0];
				$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $leav_apply_data, TRUE);
				$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $leav_apply_data, TRUE);
				$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

				if (!send_email_dynamic($email_data)) {
					$this->auth->set_error_message("Something went to wrong in email sending");
				}
			} else {
				$this->auth->set_error_message("Leave applicatoin information not found for email sending");
			}

			$return_value = TRUE;
		}
		return $return_value;
	}

	public function get_list($id = NULL, $where_in = array()) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.uacc_id as leav_apply_by_id", "t2.first_name as leav_apply_by_first_name", "t2.last_name as leav_apply_by_last_name", "t2.uacc_email as leav_apply_by_email");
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

	// function put($id = NULL) {
	// 	$return_value = FALSE;
	// 	$is_admin = $this->auth->is_admin();
	// 	$is_email_send = FALSE;
	// 	$email_send_type = NULL;
	// 	$email_type_key = NULL;

	// 	if (isset($id) && !is_null($id)) {
	// 		$this->db->trans_begin();
	// 		$leav_start_date = $this->input->post("leav_start_date");
	// 		$leav_present_date = $this->input->post("leav_present_date");
	// 		$leav_end_date = $this->input->post("leav_end_date");
	// 		$leav_type = ($this->input->post("leav_type") != null ? 2 : 1);

	// 		//Check For Leave in confirmation month**********START**********/
	// 		$user_id = $this->input->post("leav_uacc_id");
	// 		if (isset($user_id)) {
	// 			$user_id = intval($this->input->post("leav_uacc_id"));
	// 		} else {
	// 			$user_id = intval($this->current_user["uacc_id"]);
	// 		}
	// 		$leav_uacc_id = $user_id;

	// 		//if employee left organization then not allow to add leave
	// 		if(isset($leav_uacc_id) && !empty($leav_uacc_id) ){
	// 			$this->db->select('uacc_ext_id, uacc_ext_resignation_date, final_good_bye');
	// 			$this->db->from('user_accounts_extrainfo');
	// 			$this->db->where('uacc_id', $leav_uacc_id);
	// 			$sql_query = $this->db->get()->row();
	// 			$get_uacc_ext_resignation_date = $sql_query->uacc_ext_resignation_date;
	// 			$get_uacc_final_good_bye = $sql_query->final_good_bye;
	// 			// if ($get_uacc_final_good_bye) {
	// 			// 	$this->auth->set_error_message("Not allow to add leave because user left organization.");
	// 			// 	return FALSE;
	// 			// }
	// 		}
	// 		//end code of resignation date check

	// 		// Resignation leave rules (same as post):
	// 		// - Notice leave only on/after resignation date
	// 		// - Sick leave allowed for dates before resignation
	// 		// - Other leave types blocked after resignation
	// 		$posted_leave_type = intval($this->input->post("leav_primary_type"));
	// 		$posted_leave_start = DateTime::createFromFormat('d-m-Y', $this->input->post("leav_start_date"));
	// 		$posted_leave_end = DateTime::createFromFormat('d-m-Y', $this->input->post("leav_end_date"));
	// 		if ($posted_leave_start) { $posted_leave_start->setTime(0, 0, 0); }
	// 		if ($posted_leave_end) { $posted_leave_end->setTime(0, 0, 0); }

	// 		if($get_uacc_ext_resignation_date){
	// 			$resign_date = new DateTime($get_uacc_ext_resignation_date);
	// 			$resign_date->setTime(0, 0, 0);

	// 			if ($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_SICK)) {
	// 				if (!$posted_leave_start || !$posted_leave_end || $posted_leave_start >= $resign_date || $posted_leave_end >= $resign_date) {
	// 					$this->auth->set_error_message("After resignation, Sick Leave is allowed only for dates before the resignation date.");
	// 					return FALSE;
	// 				}
	// 			} else if ($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_NOTICE)) {
	// 				if (!$posted_leave_start || $posted_leave_start < $resign_date) {
	// 					$this->auth->set_error_message("Notice Period Leave is not permitted for dates before the resignation date.");
	// 					return FALSE;
	// 				}
	// 			} else {
	// 				$this->auth->set_error_message("After resignation, only Notice Leave (from resignation date) or Sick Leave (before resignation date) is allowed.");
	// 				return FALSE;
	// 			}
	// 		}else if($posted_leave_type == intval(LEAVE_PRIMARY_TYPE_NOTICE)){
	// 			$this->auth->set_error_message("Can not add notice leave because resignation date is not added.");
	// 			return FALSE;
	// 		}

	// 		$totalBirthdayLeave = 0;
	// 		/**Check Birthday leave validations */
	// 		if($this->input->post("leav_primary_type") == intval(LEAVE_PRIMARY_TYPE_BIRTHDAY)){
	// 			$getCurrentYear = date('Y', time());
	// 			$getCurrentMonth = date('m', time());
	// 			$getFinancialYear = getFinancialYear($getCurrentMonth, $getCurrentYear);
	// 			$startingYear = $getFinancialYear['start_year']; //start financial year
	// 			$endingYear = $getFinancialYear['end_year']; //end financial year 
	
	// 			$getUserBirthdayLeave = get_preference_setting(); //get prefereance data
	// 			$totalBirthdayLeave = $getUserBirthdayLeave['birthday_leave']; //total no of birthday leave
	
	// 			//Get User Data
	// 			$getUserData = get_user_active_list($user_id);
	
	// 			if($getUserData){
	// 				$userBirthDate = $getUserData[0]['uacc_dob']; //get user birthdate.
	// 				$userBirthDateFormate = date("d-m", strtotime($userBirthDate));
	// 				$userBirthdateFinal = $userBirthDateFormate."-".$getCurrentYear;//User apply birthday leave
	
	// 				$getBirthDateData = getYearBasedLeaveType($user_id, LEAVE_PRIMARY_TYPE_BIRTHDAY, $startingYear, $endingYear); //check user already apply leave or not	
	
	// 				//Check User birthdate server side validation
	// 				if($userBirthdateFinal != $this->input->post("leav_start_date")){
	// 					$this->auth->set_error_message("Your birthdate not match");
	// 					return FALSE;
	// 				}
	
	// 				//Check User birthdate server side validation
	// 				if($userBirthdateFinal != $this->input->post("leav_end_date")){	
	// 					$this->auth->set_error_message("Your birthdate not match");
	// 					return FALSE;
	// 				}

	// 				// Birthday leave can be applied up to the birthday; not available after it
	// 				$birthdayLeaveDate = DateTime::createFromFormat('d-m-Y', $userBirthdateFinal);
	// 				$today = new DateTime('today');
	// 				if ($birthdayLeaveDate && $today > $birthdayLeaveDate) {
	// 					$this->auth->set_error_message("Birthday leave is not available after your birthday.");
	// 					return FALSE;
	// 				}
	
	// 				//Check User total no of birthday leave in server side validation
	// 				if($totalBirthdayLeave != $this->input->post("leav_no_of_days")){
	// 					$this->auth->set_error_message("You can only apply birthday leave total no of " .$totalBirthdayLeave." day leaves");
	// 					return FALSE;
	// 				}
	
	// 				//If user apply or approve birthday leave so not apply second time.
	// 				if($getBirthDateData && count($getBirthDateData) > 0){
	// 					if($getBirthDateData[0]['leav_status'] == intval(1)){
	// 						$this->auth->set_error_message("You are already apply for birthday leave");
	// 						return FALSE;
	// 					}else{
	// 						$this->auth->set_error_message("You are already used birthday leave");
	// 						return FALSE;
	// 					}
	// 				}
	
	// 				//Check Leave Reason
	// 				$leaveBirthdayReason = "Birthday leave.";
	// 				if($leaveBirthdayReason != $this->input->post("leav_reason")){
	// 					$this->auth->set_error_message("Your birthday leave reason not valid");
	// 					return FALSE;
	// 				}
	
	// 			}else{
	// 				$this->auth->set_error_message("User data not found");
	// 				return FALSE;
	// 			}
	// 		} //End birthday validations
			
	// 		$totalAnniversaryLeave = 0;
	// 		/**Check Anniversary leave validations */
	// 		if($this->input->post("leav_primary_type") == intval(LEAVE_PRIMARY_TYPE_ANNIVERSARY)){
	// 			$getCurrentYear = date('Y', time());
	// 			$getCurrentMonth = date('m', time());
	// 			$getFinancialYear = getFinancialYear($getCurrentMonth, $getCurrentYear);
	// 			$startingYear = $getFinancialYear['start_year']; //start financial year
	// 			$endingYear = $getFinancialYear['end_year']; //end financial year 
	
	// 			$getUserBirthdayLeave = get_preference_setting(); //get prefereance data
	// 			$totalAnniversaryLeave = $getUserBirthdayLeave['anniversary_leave']; //total no of birthday leave
	
	// 			//Get User Data
	// 			$getUserData = get_user_active_list($user_id);
	
	// 			if($getUserData){
	// 				$userAnniversaryDate = $getUserData[0]['uacc_anniversary_dt']; //get user anniversary leave
	// 				$userAnniversaryFormate = date("d-m", strtotime($userAnniversaryDate));
	// 				$userAnniversaryFinal = $userAnniversaryFormate."-".$getCurrentYear;//User apply anniversary leave
	
	// 				$getAnniversaryData = getYearBasedLeaveType($user_id, LEAVE_PRIMARY_TYPE_ANNIVERSARY, $startingYear, $endingYear); //check user already apply leave or not	
	
	// 				//Check User anniversary server side validation
	// 				if($userAnniversaryFinal != $this->input->post("leav_start_date")){
	// 					$this->auth->set_error_message("Your anniversary date not match");
	// 					return FALSE;
	// 				}
	
	// 				//Check User anniversary server side validation
	// 				if($userAnniversaryFinal != $this->input->post("leav_end_date")){	
	// 					$this->auth->set_error_message("Your anniversary date not match");
	// 					return FALSE;
	// 				}

	// 				// Anniversary leave must be applied at least 2 days before the anniversary
	// 				$anniversaryLeaveDate = DateTime::createFromFormat('d-m-Y', $userAnniversaryFinal);
	// 				$minApplyDate = new DateTime('today');
	// 				$minApplyDate->modify('+2 days');
	// 				if ($anniversaryLeaveDate && $anniversaryLeaveDate < $minApplyDate) {
	// 					$this->auth->set_error_message("You must apply anniversary leave at least 2 days before your anniversary.");
	// 					return FALSE;
	// 				}
	
	// 				//Check User total no of anniversary leave in server side validation
	// 				if($totalAnniversaryLeave != $this->input->post("leav_no_of_days")){
	// 					$this->auth->set_error_message("You can only apply anniversary leave total no of " .$totalAnniversaryLeave." day leave");
	// 					return FALSE;
	// 				}
	
	// 				//If user apply or approve anniversary leave so not apply second time.
	// 				if($getAnniversaryData && count($getAnniversaryData) > 0){
	// 					if($getAnniversaryData[0]['leav_status'] == intval(1)){
	// 						$this->auth->set_error_message("You are already apply for anniversary leave");
	// 						return FALSE;
	// 					}else{
	// 						$this->auth->set_error_message("You are already used anniversary leave");
	// 						return FALSE;
	// 					}
	// 				}
	
	// 				//Check Leave Reason
	// 				$leaveAnniversaryReason = "Anniversary leave.";
	// 				if($leaveAnniversaryReason != $this->input->post("leav_reason")){
	// 					$this->auth->set_error_message("Your Anniversary leave reason not valid");
	// 					return FALSE;
	// 				}
	// 			}else{
	// 				$this->auth->set_error_message("User data not found");
	// 				return FALSE;
	// 			}
	// 		} //End anniversary validations

	// 		/**Check if leave No of days is "0" then not possible to add leave */
	// 		if ($this->input->post("leav_no_of_days") == 0) {
	// 			$this->auth->set_error_message("You can not add leave on non working days.");
	// 			return FALSE;
	// 		}

	// 		$leav_primary_type = $this->input->post("leav_primary_type");
	// 		$paid_leave_in_prob_month = NULL;
	// 		$status_c = get_user_status($user_id);
	// 		$if_confirmed = $status_c['uacc_ext_join_status'];

	// 		$list = $this->config->item("app_settings_9");
	// 		$confirm_key = array_search("Confirm", array_column($list, 'key'));
	// 		$probation_key = array_search("On Probation", array_column($list, 'key'));

	// 		if (intval($if_confirmed) == intval($list[$confirm_key]['key'])) {
	// 			//$valid_leave = FALSE;
	// 			$paid_leave_in_prob_month = leave_aftr_confirmation_inConfMonth($user_id, $leav_start_date, $leav_end_date);
	// 			if ($paid_leave_in_prob_month == 'user_cant_add') {
	// 				$this->auth->set_error_message("You can not add leave in probation month, please contact HR.");
	// 				return FALSE;
	// 			}
	// 			if ($paid_leave_in_prob_month == 'count_its_as_prob') {

	// 				$list = $this->config->item("app_settings_14");
	// 				$prob_leave_key = array_search("probation_leave", array_column($list, 'dev_key'));
	// 				$leav_primary_type = $list[$prob_leave_key]['key'];
	// 			}
	// 		}

	// 		$leav_no_of_days = $this->leaveDaysCount($leav_start_date, $leav_end_date);

	// 		$isPrivilegedUser = $this->auth->is_admin() || is_admin_modrater() || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_add")));
			
	// 		if (!$isPrivilegedUser) {
	// 			// Long paid leave validation: > 4 days requires 1 month advance notice
	// 			if ($this->input->post("leav_primary_type") == LEAVE_PRIMARY_TYPE_PAID && $leav_no_of_days > 4) {
	// 				$leav_start_date_obj = DateTime::createFromFormat('d-m-Y', $leav_start_date);
	// 				$one_month_advance = new DateTime();
	// 				$one_month_advance->modify('+1 month');
	// 				if ($leav_start_date_obj < $one_month_advance) {
	// 					$this->auth->set_error_message("Long paid leave (more than 4 days) must be submitted at least one month in advance.");
	// 					return FALSE;
	// 				}
	// 			}

	// 			// SL/PL Collision Check
	// 			if (!$this->validate_sick_paid_combination($user_id, $leav_start_date, $leav_end_date, $leav_primary_type, $id)) {
	// 				return FALSE;
	// 			}
	// 		}

	// 		if ($leav_start_date == $leav_end_date && $leav_no_of_days > 0) {
	// 			if ($leav_type == 2) {
	// 				$leav_no_of_days = 0.5;
	// 			}
	// 		}

	// 		$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_start_date . " " . "00:00:00");
	// 		$leav_end_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_end_date . " " . "00:00:00");

	// 		$leav_status = intval($this->input->post("leav_status"));

	// 		$leav_type = ($this->input->post("leav_type") != null ? $this->input->post("leav_type") : 1);

	// 		$return_value = FALSE;
	// 		$user_data = array();

	// 		if($leav_primary_type == LEAVE_PRIMARY_TYPE_BIRTHDAY){
	// 			$leav_no_of_days = $totalBirthdayLeave;
	// 			$leav_type = 2;
	// 		}
	// 		if($leav_primary_type == LEAVE_PRIMARY_TYPE_ANNIVERSARY){
	// 			$leav_no_of_days = $totalAnniversaryLeave;
	// 			$leav_type = 2;
	// 		}

	// 		$leav_no_of_days = ($this->input->post("leav_no_of_days") == $leav_no_of_days) ? floatval($this->input->post("leav_no_of_days")) : floatval($leav_no_of_days);

	// 		$list1 = $this->config->item("app_settings_14");
	// 		$comp_leave_key1 = array_search("comp_leave", array_column($list1, 'dev_key'));
	// 		$leav_primary_type1 = $list1[$comp_leave_key1]['key'];
	// 		if ($leav_present_date != '' && ($leav_primary_type == $leav_primary_type1)) {
	// 			$leav_present_date = DateTime::createFromFormat('d-m-Y', $leav_present_date);
	// 			$leav_present_date = $leav_present_date->format("Y-m-d");
	// 		}

	// 		$user_data = array(
	// 			"leav_primary_type" => $leav_primary_type,
	// 			"leav_type" => $leav_type,
	// 			'leav_reason' => $this->input->post("leav_reason"),
	// 			'leav_no_of_days' => $leav_no_of_days,
	// 			'leav_start_date' => $leav_start_date->format("Y-m-d H:i:s"),
	// 			'leav_end_date' => $leav_end_date->format("Y-m-d H:i:s"),
	// 			"leav_updated_by" => $this->current_user["uacc_id"],
	// 			"leav_updated_date" => date("Y-m-d H:i:s"),
	// 			"leav_present_date" => ((isset($leav_present_date) && !empty($leav_present_date)) ? $leav_present_date : NULL),
	// 			"leav_is_pattern_detected" => $this->check_leave_pattern_flag($leav_uacc_id, $leav_start_date->format("Y-m-d"), $leav_end_date->format("Y-m-d"), $leav_primary_type),
	// 		);

	// 		if ($this->input->post("leave_certificate")) {
	// 			$user_data["leave_certificate"] = $this->input->post("leave_certificate");
	// 		} elseif ($leav_primary_type != LEAVE_PRIMARY_TYPE_SICK || $leav_no_of_days < 2) {
	// 			// Clear certificate if not sick leave or less than 2 days
	// 			$user_data["leave_certificate"] = "";
	// 		}

	// 		$confirmation_date = NULL;

	// 		if (is_admin_modrater()) {

	// 			$this->db->select('leav_status,	leav_created_by, leav_uacc_id');
	// 			$this->db->from('leave_master');
	// 			$this->db->where("leav_id", $id);
	// 			$this->db->where("leav_is_delete", FALSE);
	// 			$previous_leave_data = $this->db->get()->row_array();

	// 			if ($previous_leave_data["leav_status"] != $leav_status) {
	// 				$list = $this->config->item("app_settings_7");
	// 				if (isset($list) && !empty($list)) {
	// 					foreach ($list as $list_key => $list_value) {
	// 						if ((strval($list_value["dev_key"]) == strval("status_approve")) && (intval($list_value["key"]) === intval($leav_status))) {
	// 							$is_email_send = TRUE;
	// 							$email_send_type = 2;
	// 							$email_type_key = "leave_application_approve";

	// 							/* Leave Yearly details update if leave type is paid */
	// 							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PAID) {
	// 								$isSameFinancialYear = TRUE;
	// 								$list_of_month_date = array();

	// 								//Get leave start and end date month and year
	// 								$startDateMonth = intval($leav_start_date->format("m"));
	// 								$startDateYear = intval($leav_start_date->format("Y"));
	// 								$endDateMonth = intval($leav_end_date->format("m"));
	// 								$endDateYear = intval($leav_end_date->format("Y"));

	// 								//Get financial year
	// 								$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
	// 								$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

	// 								$startingStartYear = intval($getStartFinancialYear['start_year']);
	// 								$startingEndYear = intval($getStartFinancialYear['end_year']);

	// 								$endingStartYear = intval($getEndFinancialYear['start_year']);
	// 								$endingEndYear = intval($getEndFinancialYear['end_year']);

	// 								//if financial year is different then go this condition
	// 								if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
	// 									$isSameFinancialYear = FALSE;
	// 									$start = new DateTime($leav_start_date->format("Y-m-d"));
	// 									$start->modify('first day of this month');
	// 									$end = new DateTime($leav_end_date->format("Y-m-d"));
	// 									$end->modify('first day of next month');
	// 									$interval = DateInterval::createFromDateString('1 month');
	// 									$period = new DatePeriod($start, $interval, $end);

	// 									foreach ($period as $dt) {
	// 										$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
	// 									}

	// 								}

	// 								//If all leave is on different financial year
	// 								if (!$isSameFinancialYear) {
	// 									foreach ($list_of_month_date as $list_month) {
	// 										$yearlyLeaveData = array();
	// 										$getMonth = $getYear = NULL;
	// 										$leaveDetailsId = $usedPaidLeave = $newUsedPaidLeave = NULL;

	// 										$getMonth = $list_month['month'];
	// 										$getYear = $list_month['year'];
	// 										$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 										$startYear = $getFinancialYear['start_year'];
	// 										$endYear = $getFinancialYear['end_year'];
	// 										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 										if($getYearlyleaveData){
	// 											$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
	// 											$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

	// 											if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
	// 												$temp_start_date = $leav_start_date->format("Y-m-d");
	// 											}
	// 											if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
	// 												$temp_end_date = $leav_end_date->format("Y-m-d");
	// 											}

	// 											$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
												
	// 											$leaveDetailsId = $getYearlyleaveData->id;
	// 											$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	// 											$newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));

	// 											//Update Yearly leaves details
	// 											$yearlyLeaveData = array(
	// 												"used_paid_leave" => $newUsedPaidLeave,
	// 												"updated_date" => date("Y-m-d H:i:s"),
	// 											);
	// 											$this->db->where("id", $leaveDetailsId);
	// 											if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 											} else {
	// 												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										} else {
	// 											$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 											$this->db->trans_rollback();
	// 											return FALSE;
	// 										}										
	// 									}
	// 								} else {
	// 									//If all leave is on same financial year
	// 									if($leav_start_date){
	// 										$getMonth = intval($leav_start_date->format("m"));
	// 										$getYear = intval($leav_start_date->format("Y"));
	// 										$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 										$startYear = $getFinancialYear['start_year'];
	// 										$endYear = $getFinancialYear['end_year'];
	// 										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 										if($getYearlyleaveData){
	// 											$leaveDetailsId = $getYearlyleaveData->id;
	// 											$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	// 											$newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));

	// 											//Update Yearly leaves details
	// 											$yearlyLeaveData = array(
	// 												"used_paid_leave" => $newUsedPaidLeave,
	// 												"updated_date" => date("Y-m-d H:i:s"),
	// 											);
	// 											$this->db->where("id", $leaveDetailsId);
	// 											if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 											} else {
	// 												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										}else{
	// 											$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 											$this->db->trans_rollback();
	// 											return FALSE;
	// 										}
	// 									}
	// 								}
	// 							} */

	// 							/* Leave Yearly details update if leave type is Sick */
	// 							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_SICK) {
	// 								$isSameFinancialYear = TRUE;
	// 								$list_of_month_date = array();

	// 								//Get leave start and end date month and year
	// 								$startDateMonth = intval($leav_start_date->format("m"));
	// 								$startDateYear = intval($leav_start_date->format("Y"));
	// 								$endDateMonth = intval($leav_end_date->format("m"));
	// 								$endDateYear = intval($leav_end_date->format("Y"));

	// 								//Get financial year
	// 								$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
	// 								$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

	// 								$startingStartYear = intval($getStartFinancialYear['start_year']);
	// 								$startingEndYear = intval($getStartFinancialYear['end_year']);

	// 								$endingStartYear = intval($getEndFinancialYear['start_year']);
	// 								$endingEndYear = intval($getEndFinancialYear['end_year']);

	// 								//if financial year is different then go this condition
	// 								if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
	// 									$isSameFinancialYear = FALSE;
	// 									$start = new DateTime($leav_start_date->format("Y-m-d"));
	// 									$start->modify('first day of this month');
	// 									$end = new DateTime($leav_end_date->format("Y-m-d"));
	// 									$end->modify('first day of next month');
	// 									$interval = DateInterval::createFromDateString('1 month');
	// 									$period = new DatePeriod($start, $interval, $end);

	// 									foreach ($period as $dt) {
	// 										$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
	// 									}

	// 								}

	// 								//If all leave is on different financial year
	// 								if (!$isSameFinancialYear) {
	// 									foreach ($list_of_month_date as $list_month) {
	// 										$yearlyLeaveData = array();
	// 										$getMonth = $getYear = NULL;
	// 										$leaveDetailsId = $usedSickLeave = $newUsedSickLeave = NULL;

	// 										$getMonth = $list_month['month'];
	// 										$getYear = $list_month['year'];
	// 										$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 										$startYear = $getFinancialYear['start_year'];
	// 										$endYear = $getFinancialYear['end_year'];
	// 										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 										if($getYearlyleaveData){
	// 											$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
	// 											$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

	// 											if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
	// 												$temp_start_date = $leav_start_date->format("Y-m-d");
	// 											}
	// 											if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
	// 												$temp_end_date = $leav_end_date->format("Y-m-d");
	// 											}

	// 											$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
												
	// 											$leaveDetailsId = $getYearlyleaveData->id;
	// 											$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
	// 											$newUsedSickLeave = floatval($usedSickLeave + floatval($leav_no_of_days));

	// 											//Update Yearly leaves details
	// 											$yearlyLeaveData = array(
	// 												"used_sick_leave" => $newUsedSickLeave,
	// 												"updated_date" => date("Y-m-d H:i:s"),
	// 											);
	// 											$this->db->where("id", $leaveDetailsId);
	// 											if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 											} else {
	// 												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										} else {
	// 											$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 											$this->db->trans_rollback();
	// 											return FALSE;
	// 										}										
	// 									}
	// 								} else {
	// 									//If all leave is on same financial year
	// 									if($leav_start_date){
	// 										$getMonth = intval($leav_start_date->format("m"));
	// 										$getYear = intval($leav_start_date->format("Y"));
	// 										$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 										$startYear = $getFinancialYear['start_year'];
	// 										$endYear = $getFinancialYear['end_year'];
	// 										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 										if($getYearlyleaveData){
	// 											$leaveDetailsId = $getYearlyleaveData->id;
	// 											$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
	// 											$newUsedSickLeave = floatval($usedSickLeave + floatval($leav_no_of_days));

	// 											//Update Yearly leaves details
	// 											$yearlyLeaveData = array(
	// 												"used_sick_leave" => $newUsedSickLeave,
	// 												"updated_date" => date("Y-m-d H:i:s"),
	// 											);
	// 											$this->db->where("id", $leaveDetailsId);
	// 											if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 											} else {
	// 												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										}else{
	// 											$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 											$this->db->trans_rollback();
	// 											return FALSE;
	// 										}
	// 									}
	// 								}
	// 							} */

	// 							/** Leave Yearly details update if leave type is probation  */
	// 							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PROBATION) {
	// 								$getProbationLeaveData = get_probation_leave($leav_uacc_id);
	// 								if($getProbationLeaveData){
	// 									$leaveDetailsId = $getProbationLeaveData['id'];
	// 									$getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
	// 									$newUsedProbationLeave = floatval(floatval($getUsedProbationLeave) + floatval($leav_no_of_days));

	// 									//Update Yearly leaves details
	// 									$allProbationLeaveData = array(
	// 										"used_probation_leave" => $newUsedProbationLeave,
	// 										"updated_date" => date("Y-m-d H:i:s"),
	// 									);
	// 									$this->db->where("id", $leaveDetailsId);
	// 									if ($this->db->update('leave_details', $allProbationLeaveData)) {
	// 									} else {
	// 										$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 										$this->db->trans_rollback();
	// 										return FALSE;
	// 									}
	// 								}else {
	// 									$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 									$this->db->trans_rollback();
	// 									return FALSE;
	// 								}
	// 							} */
	// 						}
	// 						if (((strval($list_value["dev_key"]) == strval("status_reject")) || (strval($list_value["dev_key"]) == strval("status_cancel"))) && (intval($list_value["key"]) === intval($leav_status))) {

	// 							if (strval($list_value["dev_key"]) == strval("status_reject")) {
	// 								$is_email_send = TRUE;
	// 								$email_send_type = 3;
	// 								$email_type_key = "leave_application_reject";
	// 							}

	// 							$foud_key = array_search("status_approve", array_column($list, 'dev_key'));

	// 							//--------------------------------------------------------------------------------
	// 							if ($previous_leave_data["leav_status"] == intval($list[$foud_key]['key'])) {

	// 								/* Leave Yearly details update if leave type is paid */
	// 								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PAID) {
	// 									$isSameFinancialYear = TRUE;
	// 									$list_of_month_date = array();

	// 									//Get leave start and end date month and year
	// 									$startDateMonth = intval($leav_start_date->format("m"));
	// 									$startDateYear = intval($leav_start_date->format("Y"));
	// 									$endDateMonth = intval($leav_end_date->format("m"));
	// 									$endDateYear = intval($leav_end_date->format("Y"));

	// 									//Get financial year
	// 									$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
	// 									$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

	// 									$startingStartYear = intval($getStartFinancialYear['start_year']);
	// 									$startingEndYear = intval($getStartFinancialYear['end_year']);

	// 									$endingStartYear = intval($getEndFinancialYear['start_year']);
	// 									$endingEndYear = intval($getEndFinancialYear['end_year']);

	// 									//if financial year is different then go this condition
	// 									if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
	// 										$isSameFinancialYear = FALSE;
	// 										$start = new DateTime($leav_start_date->format("Y-m-d"));
	// 										$start->modify('first day of this month');
	// 										$end = new DateTime($leav_end_date->format("Y-m-d"));
	// 										$end->modify('first day of next month');
	// 										$interval = DateInterval::createFromDateString('1 month');
	// 										$period = new DatePeriod($start, $interval, $end);

	// 										foreach ($period as $dt) {
	// 											$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
	// 										}

	// 									}

	// 									//If all leave is on different financial year
	// 									if (!$isSameFinancialYear) {
	// 										foreach ($list_of_month_date as $list_month) {
	// 											$yearlyLeaveData = array();
	// 											$getMonth = $getYear = NULL;
	// 											$leaveDetailsId = $usedPaidLeave = $newUsedPaidLeave = NULL;

	// 											$getMonth = $list_month['month'];
	// 											$getYear = $list_month['year'];
	// 											$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 											$startYear = $getFinancialYear['start_year'];
	// 											$endYear = $getFinancialYear['end_year'];
	// 											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 											if($getYearlyleaveData){
	// 												$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
	// 												$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

	// 												if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
	// 													$temp_start_date = $leav_start_date->format("Y-m-d");
	// 												}
	// 												if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
	// 													$temp_end_date = $leav_end_date->format("Y-m-d");
	// 												}

	// 												$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
													
	// 												$leaveDetailsId = $getYearlyleaveData->id;
	// 												$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	// 												$newUsedPaidLeave = floatval($usedPaidLeave - floatval($leav_no_of_days));

	// 												//Update Yearly leaves details
	// 												$yearlyLeaveData = array(
	// 													"used_paid_leave" => $newUsedPaidLeave,
	// 													"updated_date" => date("Y-m-d H:i:s"),
	// 												);
	// 												$this->db->where("id", $leaveDetailsId);
	// 												if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 												} else {
	// 													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 													$this->db->trans_rollback();
	// 													return FALSE;
	// 												}
	// 											} else {
	// 												$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}										
	// 										}
	// 									} else {
	// 										//If all leave is on same financial year
	// 										if($leav_start_date){
	// 											$getMonth = intval($leav_start_date->format("m"));
	// 											$getYear = intval($leav_start_date->format("Y"));
	// 											$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 											$startYear = $getFinancialYear['start_year'];
	// 											$endYear = $getFinancialYear['end_year'];
	// 											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 											if($getYearlyleaveData){
	// 												$leaveDetailsId = $getYearlyleaveData->id;
	// 												$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	// 												$newUsedPaidLeave = floatval($usedPaidLeave - floatval($leav_no_of_days));

	// 												//Update Yearly leaves details
	// 												$yearlyLeaveData = array(
	// 													"used_paid_leave" => $newUsedPaidLeave,
	// 													"updated_date" => date("Y-m-d H:i:s"),
	// 												);
	// 												$this->db->where("id", $leaveDetailsId);
	// 												if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 												} else {
	// 													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 													$this->db->trans_rollback();
	// 													return FALSE;
	// 												}
	// 											}else{
	// 												$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										}
	// 									}
	// 								} */

	// 								/* Leave Yearly details update if leave type is Sick */
	// 								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_SICK) {
	// 									$isSameFinancialYear = TRUE;
	// 									$list_of_month_date = array();

	// 									//Get leave start and end date month and year
	// 									$startDateMonth = intval($leav_start_date->format("m"));
	// 									$startDateYear = intval($leav_start_date->format("Y"));
	// 									$endDateMonth = intval($leav_end_date->format("m"));
	// 									$endDateYear = intval($leav_end_date->format("Y"));

	// 									//Get financial year
	// 									$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
	// 									$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

	// 									$startingStartYear = intval($getStartFinancialYear['start_year']);
	// 									$startingEndYear = intval($getStartFinancialYear['end_year']);

	// 									$endingStartYear = intval($getEndFinancialYear['start_year']);
	// 									$endingEndYear = intval($getEndFinancialYear['end_year']);

	// 									//if financial year is different then go this condition
	// 									if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
	// 										$isSameFinancialYear = FALSE;
	// 										$start = new DateTime($leav_start_date->format("Y-m-d"));
	// 										$start->modify('first day of this month');
	// 										$end = new DateTime($leav_end_date->format("Y-m-d"));
	// 										$end->modify('first day of next month');
	// 										$interval = DateInterval::createFromDateString('1 month');
	// 										$period = new DatePeriod($start, $interval, $end);

	// 										foreach ($period as $dt) {
	// 											$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
	// 										}

	// 									}

	// 									//If all leave is on different financial year
	// 									if (!$isSameFinancialYear) {
	// 										foreach ($list_of_month_date as $list_month) {
	// 											$yearlyLeaveData = array();
	// 											$getMonth = $getYear = NULL;
	// 											$leaveDetailsId = $usedSickLeave = $newUsedSickLeave = NULL;

	// 											$getMonth = $list_month['month'];
	// 											$getYear = $list_month['year'];
	// 											$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 											$startYear = $getFinancialYear['start_year'];
	// 											$endYear = $getFinancialYear['end_year'];
	// 											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 											if($getYearlyleaveData){
	// 												$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
	// 												$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

	// 												if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
	// 													$temp_start_date = $leav_start_date->format("Y-m-d");
	// 												}
	// 												if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
	// 													$temp_end_date = $leav_end_date->format("Y-m-d");
	// 												}

	// 												$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
													
	// 												$leaveDetailsId = $getYearlyleaveData->id;
	// 												$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
	// 												$newUsedSickLeave = floatval($usedSickLeave - floatval($leav_no_of_days));

	// 												//Update Yearly leaves details
	// 												$yearlyLeaveData = array(
	// 													"used_sick_leave" => $newUsedSickLeave,
	// 													"updated_date" => date("Y-m-d H:i:s"),
	// 												);
	// 												$this->db->where("id", $leaveDetailsId);
	// 												if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 												} else {
	// 													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 													$this->db->trans_rollback();
	// 													return FALSE;
	// 												}
	// 											} else {
	// 												$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}										
	// 										}
	// 									} else {
	// 										//If all leave is on same financial year
	// 										if($leav_start_date){
	// 											$getMonth = intval($leav_start_date->format("m"));
	// 											$getYear = intval($leav_start_date->format("Y"));
	// 											$getFinancialYear = getFinancialYear($getMonth,$getYear);
	// 											$startYear = $getFinancialYear['start_year'];
	// 											$endYear = $getFinancialYear['end_year'];
	// 											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	// 											if($getYearlyleaveData){
	// 												$leaveDetailsId = $getYearlyleaveData->id;
	// 												$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
	// 												$newUsedSickLeave = floatval($usedSickLeave - floatval($leav_no_of_days));

	// 												//Update Yearly leaves details
	// 												$yearlyLeaveData = array(
	// 													"used_sick_leave" => $newUsedSickLeave,
	// 													"updated_date" => date("Y-m-d H:i:s"),
	// 												);
	// 												$this->db->where("id", $leaveDetailsId);
	// 												if ($this->db->update('leave_details', $yearlyLeaveData)) {
	// 												} else {
	// 													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 													$this->db->trans_rollback();
	// 													return FALSE;
	// 												}
	// 											}else{
	// 												$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 												$this->db->trans_rollback();
	// 												return FALSE;
	// 											}
	// 										}
	// 									}
	// 								} */

	// 								/** Leave Yearly details update if leave type is probation  */
	// 								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PROBATION) {
	// 									$getProbationLeaveData = get_probation_leave($leav_uacc_id);
	// 									if($getProbationLeaveData){
	// 										$leaveDetailsId = $getProbationLeaveData['id'];
	// 										$getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
	// 										$newUsedProbationLeave = floatval(floatval($getUsedProbationLeave) - floatval($leav_no_of_days));

	// 										//Update Yearly leaves details
	// 										$allProbationLeaveData = array(
	// 											"used_probation_leave" => $newUsedProbationLeave,
	// 											"updated_date" => date("Y-m-d H:i:s"),
	// 										);
	// 										$this->db->where("id", $leaveDetailsId);
	// 										if ($this->db->update('leave_details', $allProbationLeaveData)) {
	// 										} else {
	// 											$this->auth->set_error_message("Something went to wrong in yearly leave details update");
	// 											$this->db->trans_rollback();
	// 											return FALSE;
	// 										}
	// 									}else {
	// 										$this->auth->set_error_message("User yearly leave details information not found for approve");
	// 										$this->db->trans_rollback();
	// 										return FALSE;
	// 									}
	// 								} */
	// 							}
	// 						}
	// 					}
	// 				}
	// 			}

	// 			$user_data += array(
	// 				'leav_uacc_id' => $leav_uacc_id,
	// 				'leav_status' => $leav_status,
	// 				'leav_is_pattern_detected' => $this->check_leave_pattern_flag($leav_uacc_id, $leav_start_date->format("Y-m-d"), $leav_end_date->format("Y-m-d"), $leav_primary_type),
	// 			);
	// 		}

	// 		// Update flags of partner leaves (neighbors)
	// 		$p_start = $leav_start_date->format("Y-m-d");
	// 		$p_end = $leav_end_date->format("Y-m-d");
	// 		$partner_ids = array();

	// 		// Check forward neighbors
	// 		$next_working_day = date('Y-m-d', strtotime($p_end . ' +1 day'));
	// 		while ($this->is_non_working_day_v3($next_working_day)) {
	// 			$next_working_day = date('Y-m-d', strtotime($next_working_day . ' +1 day'));
	// 		}
	// 		$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
	// 		$this->db->where("leav_uacc_id", $leav_uacc_id);
	// 		$this->db->where("leav_start_date <= ", $next_working_day . " 00:00:00");
	// 		$this->db->where("leav_end_date >= ", $next_working_day . " 00:00:00");
	// 		$this->db->where("leav_id !=", $id);
	// 		$this->db->where("leav_is_delete", FALSE);
	// 		$partners = $this->db->get("leave_master")->result();
	// 		foreach ($partners as $p) { $partner_ids[$p->leav_id] = $p; }

	// 		// Check backward neighbors
	// 		$prev_working_day = date('Y-m-d', strtotime($p_start . ' -1 day'));
	// 		while ($this->is_non_working_day_v3($prev_working_day)) {
	// 			$prev_working_day = date('Y-m-d', strtotime($prev_working_day . ' -1 day'));
	// 		}
	// 		$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
	// 		$this->db->where("leav_uacc_id", $leav_uacc_id);
	// 		$this->db->where("leav_start_date <= ", $prev_working_day . " 00:00:00");
	// 		$this->db->where("leav_end_date >= ", $prev_working_day . " 00:00:00");
	// 		$this->db->where("leav_id !=", $id);
	// 		$this->db->where("leav_is_delete", FALSE);
	// 		$partners = $this->db->get("leave_master")->result();
	// 		foreach ($partners as $p) { $partner_ids[$p->leav_id] = $p; }

	// 		foreach ($partner_ids as $p_item) {
	// 			$new_f = $this->check_leave_pattern_flag($leav_uacc_id, $p_item->leav_start_date, $p_item->leav_end_date, $p_item->leav_primary_type);
	// 			$this->db->where("leav_id", $p_item->leav_id);
	// 			$this->db->update("leave_master", array("leav_is_pattern_detected" => $new_f));
	// 		}

	// 		$this->db->where('leav_id', $id);
	// 		$this->db->update("leave_master", $user_data);
	// 		if ($this->db->trans_status() === FALSE) {
	// 			$this->db->trans_rollback();
	// 			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
	// 			return FALSE;
	// 		} else {
	// 			$this->db->trans_commit();
	// 			if ($is_email_send) {

	// 				$leav_apply_data = $this->get_list($id);

	// 				if (isset($leav_apply_data) && !empty($leav_apply_data)) {
	// 					$leav_apply_data = $leav_apply_data[0];
	// 					$email_data = array();
	// 					$leav_apply_data["pattern_warning"] = '';
	// 					if (intval($leav_apply_data['leav_is_pattern_detected']) == 1) {
	// 						if (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_SICK) {
	// 							$leav_apply_data["pattern_warning"] = 'Warning: User has applied Sick Leave before a holiday/weekend and Paid Leave after it. ';
	// 						} elseif (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_PAID) {
	// 							$leav_apply_data["pattern_warning"] = 'Warning: User has applied Paid Leave after a holiday/weekend with Sick Leave before it. ';
	// 						}
	// 					}

	// 					if (isset($list) && !empty($list)) {
	// 						foreach ($list as $list_key => $list_value) {
	// 							if (intval($list_value["key"]) == intval($leav_apply_data["leav_status"])) {
	// 								$leav_apply_data["leav_status_str"] = $list_value["value"];
	// 							}
	// 						}
	// 					}
	// 					$temp = new DateTime($leav_apply_data["leav_start_date"]);
	// 					$leav_apply_data["leav_start_date_str"] = $temp->format("jS F Y");
	// 					$temp = new DateTime($leav_apply_data["leav_end_date"]);
	// 					$leav_apply_data["leav_end_date_str"] = $temp->format("jS F Y");
	// 					$temp = new DateTime($leav_apply_data["leav_created_date"]);
	// 					$leav_apply_data["leav_created_date_str"] = $temp->format("jS F Y");

	// 					$email_data["to"] = array($leav_apply_data["leav_apply_by_email"]);
	// 					$email_data["cc"] = array(HR_EMAIL);
	// 					$email_data["bcc"] = array(ADMIN_EMAIL);

	// 					$this->load->model("administrative/email_temp_m");
	// 					$this->load->library('parser');

	// 					//$email_template = $this->email_temp_m->index($email_send_type);
	// 					$email_template = $this->email_temp_m->index(NULL, $email_type_key);
	// 					$email_template = $email_template[0];
	// 					$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $leav_apply_data, TRUE);
	// 					$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $leav_apply_data, TRUE);
	// 					$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

	// 					if (!send_email_dynamic($email_data)) {
	// 						$this->auth->set_error_message("Something went to wrong in email sending");
	// 					}
	// 				} else {
	// 					$this->auth->set_error_message("Leave applicatoin information not found for email sending");
	// 				}
	// 			}
	// 			return TRUE;
	// 		}
	// 	} else {
	// 		$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
	// 		return FALSE;
	// 	}
	// }


	function delete($id = NULL, $isAdminSlug = NULL, $delete_reason = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				"leav_updated_by" => $this->current_user["uacc_id"],
				"leav_updated_date" => date("Y-m-d H:i:s"),
				"leav_is_delete" => TRUE,
				"leav_delete_reason" => $delete_reason,
			);
			$this->db->select("leav_uacc_id, leav_start_date, leav_end_date, leav_primary_type");
			$this->db->where("leav_id", $id);
			$deleted_leave = $this->db->get("leave_master")->row();

			if($isAdminSlug == 1){
				$this->db->where('leav_id', $id);
				$this->db->update('leave_master', $user_data);
			}else{
				$this->db->where('leav_uacc_id', $this->current_user["uacc_id"]);
				$this->db->where('leav_id', $id);
				$this->db->update('leave_master', $user_data);
			}

			// Re-evaluate patterns for potential partner leaves
			if ($deleted_leave) {
				$uacc_id = $deleted_leave->leav_uacc_id;
				$p_type = intval($deleted_leave->leav_primary_type);
				$p_start = date('Y-m-d', strtotime($deleted_leave->leav_start_date));
				$p_end = date('Y-m-d', strtotime($deleted_leave->leav_end_date));

				$partner_ids = array();

				if ($p_type == LEAVE_PRIMARY_TYPE_SICK) {
					// find Paid partners
					$next_working_day = date('Y-m-d', strtotime($p_end . ' +1 day'));
					while ($this->is_non_working_day_v3($next_working_day)) {
						$next_working_day = date('Y-m-d', strtotime($next_working_day . ' +1 day'));
					}
					$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
					$this->db->where("leav_uacc_id", $uacc_id);
					$this->db->where("leav_start_date <= ", $next_working_day . " 00:00:00");
					$this->db->where("leav_end_date >= ", $next_working_day . " 00:00:00");
					$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PAID);
					$this->db->where("leav_status !=", 3); // Ignore Rejected
					$this->db->where("leav_is_delete", FALSE);
					$partners = $this->db->get("leave_master")->result();
					foreach ($partners as $p) { $partner_ids[] = $p; }
				} elseif ($p_type == LEAVE_PRIMARY_TYPE_PAID) {
					// find Sick partners
					$prev_working_day = date('Y-m-d', strtotime($p_start . ' -1 day'));
					while ($this->is_non_working_day_v3($prev_working_day)) {
						$prev_working_day = date('Y-m-d', strtotime($prev_working_day . ' -1 day'));
					}
					$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
					$this->db->where("leav_uacc_id", $uacc_id);
					$this->db->where("leav_start_date <= ", $prev_working_day . " 00:00:00");
					$this->db->where("leav_end_date >= ", $prev_working_day . " 00:00:00");
					$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_SICK);
					$this->db->where("leav_status !=", 3); // Ignore Rejected
					$this->db->where("leav_is_delete", FALSE);
					$partners = $this->db->get("leave_master")->result();
					foreach ($partners as $p) { $partner_ids[] = $p; }
				}

				foreach ($partner_ids as $p) {
					$new_flag = $this->check_leave_pattern_flag($uacc_id, $p->leav_start_date, $p->leav_end_date, $p->leav_primary_type);
					$this->db->where("leav_id", $p->leav_id);
					$this->db->update("leave_master", array("leav_is_pattern_detected" => $new_flag));
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	public function get_leaves_list($from_date = NULL, $to_date = NULL) {
		$return_data = array();
		$this->recursion_leaves_user_list = array();

		//Get admin id
		$admin_id = get_admin_id();

		$user_id = $this->current_user["uacc_id"];
		//if (($user_id == $this->config->item('site_admin')) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {
		if (($user_id == $admin_id) || ($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {	
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			//$this->db->where('t1.uacc_active', TRUE);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_leaves_user_list, $temp_user_id);
				}
			}
			$id = $this->recursion_leaves_user_list;
		} else {
			array_push($this->recursion_leaves_user_list, $user_id);
			$id = $this->get_recursion_leaves_user_list($user_id);
		}

		$return_data['users'] = get_user_active_short_list(null, null, null, $id);

		$sql_select = array("t1.*", "t2.uacc_id as leav_apply_by_id", "t2.first_name as leav_apply_by_first_name", "t2.last_name as leav_apply_by_last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.leav_is_delete', FALSE);
		$this->db->where('t2.uacc_active', TRUE);
		if ((isset($from_date) && ($from_date != '')) || (isset($to_date) && ($to_date != ''))) {
			$this->db->group_start();
			if ((isset($from_date) && ($from_date != '')) && (isset($to_date) && ($to_date != ''))) {
				$from_date = date("Y-m-d H:i:s", strtotime($from_date));
				$to_date = date("Y-m-d H:i:s", strtotime($to_date));

				// $this->db->group_start();
				// $this->db->where('t1.leav_start_date >= ', $from_date);
				// $this->db->where('t1.leav_start_date <= ', $to_date);
				// $this->db->group_end();
				// $this->db->or_group_start();
				// $this->db->where('t1.leav_end_date >= ', $from_date);
				// $this->db->where('t1.leav_end_date <= ', $to_date);
				// $this->db->group_end();

				$this->db->group_start();
				$this->db->group_start();

				$this->db->group_start();
				$this->db->where('t1.leav_start_date <= ', $from_date);
				$this->db->where('t1.leav_end_date >= ', $from_date);
				$this->db->group_end();

				$this->db->or_group_start();
				$this->db->where('t1.leav_start_date <= ', $to_date);
				$this->db->where('t1.leav_end_date >= ', $to_date);
				$this->db->group_end();

				$this->db->group_end();

				$this->db->or_group_start();

				$this->db->group_start();
				$this->db->where('t1.leav_start_date >= ', $from_date);
				$this->db->where('t1.leav_start_date <= ', $to_date);
				$this->db->group_end();

				$this->db->or_group_start();
				$this->db->where('t1.leav_end_date >= ', $from_date);
				$this->db->where('t1.leav_end_date <= ', $to_date);
				$this->db->group_end();

				$this->db->group_end();
				$this->db->group_end();

			} else if (isset($from_date) && ($from_date != '')) {
				$from_date = date("Y-m-d H:i:s", strtotime($from_date));
				$this->db->group_start();
				$this->db->where('t1.leav_start_date >= ', $from_date);
				$this->db->or_where('t1.leav_end_date >= ', $from_date);
				$this->db->group_end();
			} else if (isset($to_date) && ($to_date != '')) {
				$to_date = date("Y-m-d H:i:s", strtotime($to_date));
				$this->db->group_start();
				$this->db->where('t1.leav_start_date <= ', $to_date);
				$this->db->or_where('t1.leav_end_date <= ', $to_date);
				$this->db->group_end();
			}
			$this->db->group_end();
		}
		$this->db->where_in('t1.leav_uacc_id', $id);
		$this->db->from('leave_master t1');
		$this->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		//return $this->db->last_query();
		if ($sql_query->num_rows() > 0) {
			$return_data['leave'] = $sql_query->result_array();
		} else {
			$return_data['leave'] = array();
		}

		return $return_data;
	}

	public function get_recursion_leaves_user_list($id = NULL) {
		if (isset($id) && !empty($id)) {
			$this->db->select("t1.uacc_id");
			$this->db->from("user_accounts t1");
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
			$this->db->where('t1.uacc_active', TRUE);
			$this->db->where('t2.uacc_ext_report_to_uacc_fk', $id);
			$sql_query_set = $this->db->get();
			if ($sql_query_set->num_rows() > 0) {
				$sql_query_result = $sql_query_set->result_array();
				foreach ($sql_query_result as $key => $value) {
					$temp_user_id = $value['uacc_id'];
					array_push($this->recursion_leaves_user_list, $temp_user_id);
					if ($id == $temp_user_id) {
						continue;
					}
					$this->get_recursion_leaves_user_list($temp_user_id);
				}
			}
		}
		return $this->recursion_leaves_user_list;
	}

	public function calendar() {
		$output_data = array();
		$message = NULL;
		$is_success = FALSE;

		$this->load->model("leave/holiday_management_m");
		$holiday_data = $this->holiday_management_m->index();

		if (isset($holiday_data) && !empty($holiday_data) && count($holiday_data) > 0) {
			foreach ($holiday_data as $key => $value) {
				$start_date = new DateTime($value["hldm_date"] . " " . "00:00:00");
				$temp = array(
					"title" => $value["hldm_title"],
					"allDay" => TRUE,
					"start" => $start_date->format('c'),
					"className" => "lbl_calender_holiday",
				);
				array_push($output_data, $temp);
			}
		}

		$leave_data = $this->get_list();

		if (isset($leave_data) && !empty($leave_data) && count($leave_data) > 0) {
			foreach ($leave_data as $key => $value) {
				$start_date = new DateTime($value["leav_start_date"]);
				$end_date = new DateTime($value["leav_end_date"]);
				$className = NULL;
				switch (intval($value["leav_status"])) {
				case 1:
					$className = "lbl_leav_status_pending";
					break;
				case 2:
					$className = "lbl_leav_status_approve";
					break;
				case 3:
					$className = "lbl_leav_status_reject";
					break;
				case 4:
					$className = "lbl_leav_status_cancel";
					break;
				default:
					break;
				}

				$temp = array(
					"title" => $value["leav_apply_by_first_name"] . " " . $value["leav_apply_by_last_name"],
					"allDay" => TRUE,
					"start" => $start_date->format('c'),
					"end" => $end_date->format('c'),
					"className" => $className,
				);
				array_push($output_data, $temp);
			}
		}
		/*
			          echo '<pre>';
			          print_r($holiday_data);
			          print_r($leave_data);
			          exit;
		*/

		return $output_data;
	}

	public function approve_reject_leave($id = NULL, $status = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$is_email_send = FALSE;
		$email_send_type = NULL;
		$email_type_key = NULL;

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$sql_select = array("*");
			$this->db->select($sql_select);
			$this->db->from('leave_master');
			$this->db->where('leav_id', $id);
			$result = $this->db->get()->row();

			$leav_start_date = $result->leav_start_date;
			$leav_end_date = $result->leav_end_date;
			$leav_type = $result->leav_type;

			$user_id = intval($result->leav_uacc_id);

			$leav_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $leav_start_date);

			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $leav_end_date);

			$leav_uacc_id = intval($result->leav_uacc_id);

			$leav_primary_type = $result->leav_primary_type;
			$paid_leave_in_prob_month = NULL;
			$status_c = get_user_status($leav_uacc_id);
			$if_confirmed = $status_c['uacc_ext_join_status'];

			$list = $this->config->item("app_settings_9");
			$confirm_key = array_search("Confirm", array_column($list, 'key'));
			$probation_key = array_search("On Probation", array_column($list, 'key'));

			if (intval($if_confirmed) == intval($list[$confirm_key]['key'])) {
				//$valid_leave = FALSE;
				$paid_leave_in_prob_month = leave_aftr_confirmation_inConfMonth($user_id, $leav_start_date->format('d-m-Y'), $leav_end_date->format('d-m-Y'));
				if ($paid_leave_in_prob_month == 'user_cant_add') {
					$this->auth->set_error_message("You can not add leave in probation month, please contact HR.");
					return FALSE;
				}
				if ($paid_leave_in_prob_month == 'count_its_as_prob') {

					$list = $this->config->item("app_settings_14");
					$prob_leave_key = array_search("probation_leave", array_column($list, 'dev_key'));
					$leav_primary_type = $list[$prob_leave_key]['key'];
				}
			}

			//Check For Leave in confirmation month*********END************/

			$leav_no_of_days = $this->leaveDaysCount($leav_start_date->format('Y-m-d'), $leav_end_date->format('Y-m-d'));

			if ($leav_start_date == $leav_end_date && $leav_no_of_days > 0) {
				if ($leav_type == 2) {
					$leav_no_of_days = 0.5;
				}
			}

			$leav_status = intval($status);

			$return_value = FALSE;
			$user_data = array();

			$leav_no_of_days = ($result->leav_no_of_days == $leav_no_of_days) ? floatval($result->leav_no_of_days) : floatval($leav_no_of_days);

			$user_data = array(
				"leav_primary_type" => $leav_primary_type,
				"leav_type" => $leav_type,
				'leav_reason' => $result->leav_reason,
				'leav_no_of_days' => $leav_no_of_days,
				'leav_start_date' => $leav_start_date->format("Y-m-d H:i:s"),
				'leav_end_date' => $leav_end_date->format("Y-m-d H:i:s"),
				"leav_updated_by" => $this->current_user["uacc_id"],
				"leav_updated_date" => date("Y-m-d H:i:s"),
			);

			$confirmation_date = NULL;

			$this->db->select('leav_status,	leav_created_by, leav_uacc_id');
			$this->db->from('leave_master');
			$this->db->where("leav_id", $id);
			$this->db->where("leav_is_delete", FALSE);
			$previous_leave_data = $this->db->get()->row_array();

			if ($previous_leave_data["leav_status"] != $leav_status) {
				$list = $this->config->item("app_settings_7");
				if (isset($list) && !empty($list)) {
					foreach ($list as $list_key => $list_value) {
						/** Status Approve User Leave  */
						if ((strval($list_value["dev_key"]) == strval("status_approve")) && (intval($list_value["key"]) === intval($leav_status))) { 
							$is_email_send = TRUE;
							$email_send_type = 2;
							$email_type_key = "leave_application_approve";

							/* Leave Yearly details update if leave type is paid */
							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PAID) {
								$isSameFinancialYear = TRUE;
								$list_of_month_date = array();

								//Get leave start and end date month and year
								$startDateMonth = intval($leav_start_date->format("m"));
								$startDateYear = intval($leav_start_date->format("Y"));
								$endDateMonth = intval($leav_end_date->format("m"));
								$endDateYear = intval($leav_end_date->format("Y"));

								//Get financial year
								$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
								$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

								$startingStartYear = intval($getStartFinancialYear['start_year']);
								$startingEndYear = intval($getStartFinancialYear['end_year']);

								$endingStartYear = intval($getEndFinancialYear['start_year']);
								$endingEndYear = intval($getEndFinancialYear['end_year']);

								//if financial year is different then go this condition
								if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
									$isSameFinancialYear = FALSE;
									$start = new DateTime($leav_start_date->format("Y-m-d"));
									$start->modify('first day of this month');
									$end = new DateTime($leav_end_date->format("Y-m-d"));
									$end->modify('first day of next month');
									$interval = DateInterval::createFromDateString('1 month');
									$period = new DatePeriod($start, $interval, $end);

									foreach ($period as $dt) {
										$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
									}

								}

								//If all leave is on different financial year
								if (!$isSameFinancialYear) {
									foreach ($list_of_month_date as $list_month) {
										$yearlyLeaveData = array();
										$getMonth = $getYear = NULL;
										$leaveDetailsId = $usedPaidLeave = $newUsedPaidLeave = NULL;

										$getMonth = $list_month['month'];
										$getYear = $list_month['year'];
										$getFinancialYear = getFinancialYear($getMonth,$getYear);
										$startYear = $getFinancialYear['start_year'];
										$endYear = $getFinancialYear['end_year'];
										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
										if($getYearlyleaveData){
											$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
											$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

											if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
												$temp_start_date = $leav_start_date->format("Y-m-d");
											}
											if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
												$temp_end_date = $leav_end_date->format("Y-m-d");
											}

											$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
											
											$leaveDetailsId = $getYearlyleaveData->id;
											$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
											$newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));

											//Update Yearly leaves details
											$yearlyLeaveData = array(
												"used_paid_leave" => $newUsedPaidLeave,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$this->db->where("id", $leaveDetailsId);
											if ($this->db->update('leave_details', $yearlyLeaveData)) {
											} else {
												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
												$this->db->trans_rollback();
												return FALSE;
											}
										} else {
											$this->auth->set_error_message("User yearly leave details information not found for approve");
											$this->db->trans_rollback();
											return FALSE;
										}										
									}
								} else {
									//If all leave is on same financial year
									if($leav_start_date){
										$getMonth = intval($leav_start_date->format("m"));
										$getYear = intval($leav_start_date->format("Y"));
										$getFinancialYear = getFinancialYear($getMonth,$getYear);
										$startYear = $getFinancialYear['start_year'];
										$endYear = $getFinancialYear['end_year'];
										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
										if($getYearlyleaveData){
											$leaveDetailsId = $getYearlyleaveData->id;
											$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
											$newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));

											//Update Yearly leaves details
											$yearlyLeaveData = array(
												"used_paid_leave" => $newUsedPaidLeave,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$this->db->where("id", $leaveDetailsId);
											if ($this->db->update('leave_details', $yearlyLeaveData)) {
											} else {
												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
												$this->db->trans_rollback();
												return FALSE;
											}
										}else{
											$this->auth->set_error_message("User yearly leave details information not found for approve");
											$this->db->trans_rollback();
											return FALSE;
										}
									}
								}
							} */

							/* Leave Yearly details update if leave type is Sick */
							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_SICK) {
								$isSameFinancialYear = TRUE;
								$list_of_month_date = array();

								//Get leave start and end date month and year
								$startDateMonth = intval($leav_start_date->format("m"));
								$startDateYear = intval($leav_start_date->format("Y"));
								$endDateMonth = intval($leav_end_date->format("m"));
								$endDateYear = intval($leav_end_date->format("Y"));

								//Get financial year
								$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
								$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

								$startingStartYear = intval($getStartFinancialYear['start_year']);
								$startingEndYear = intval($getStartFinancialYear['end_year']);

								$endingStartYear = intval($getEndFinancialYear['start_year']);
								$endingEndYear = intval($getEndFinancialYear['end_year']);

								//if financial year is different then go this condition
								if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
									$isSameFinancialYear = FALSE;
									$start = new DateTime($leav_start_date->format("Y-m-d"));
									$start->modify('first day of this month');
									$end = new DateTime($leav_end_date->format("Y-m-d"));
									$end->modify('first day of next month');
									$interval = DateInterval::createFromDateString('1 month');
									$period = new DatePeriod($start, $interval, $end);

									foreach ($period as $dt) {
										$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
									}

								}

								//If all leave is on different financial year
								if (!$isSameFinancialYear) {
									foreach ($list_of_month_date as $list_month) {
										$yearlyLeaveData = array();
										$getMonth = $getYear = NULL;
										$leaveDetailsId = $usedSickLeave = $newUsedSickLeave = NULL;

										$getMonth = $list_month['month'];
										$getYear = $list_month['year'];
										$getFinancialYear = getFinancialYear($getMonth,$getYear);
										$startYear = $getFinancialYear['start_year'];
										$endYear = $getFinancialYear['end_year'];
										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
										if($getYearlyleaveData){
											$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
											$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

											if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
												$temp_start_date = $leav_start_date->format("Y-m-d");
											}
											if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
												$temp_end_date = $leav_end_date->format("Y-m-d");
											}

											$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
											
											$leaveDetailsId = $getYearlyleaveData->id;
											$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
											$newUsedSickLeave = floatval($usedSickLeave + floatval($leav_no_of_days));

											//Update Yearly leaves details
											$yearlyLeaveData = array(
												"used_sick_leave" => $newUsedSickLeave,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$this->db->where("id", $leaveDetailsId);
											if ($this->db->update('leave_details', $yearlyLeaveData)) {
											} else {
												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
												$this->db->trans_rollback();
												return FALSE;
											}
										} else {
											$this->auth->set_error_message("User yearly leave details information not found for approve");
											$this->db->trans_rollback();
											return FALSE;
										}										
									}
								} else {
									//If all leave is on same financial year
									if($leav_start_date){
										$getMonth = intval($leav_start_date->format("m"));
										$getYear = intval($leav_start_date->format("Y"));
										$getFinancialYear = getFinancialYear($getMonth,$getYear);
										$startYear = $getFinancialYear['start_year'];
										$endYear = $getFinancialYear['end_year'];
										$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
										if($getYearlyleaveData){
											$leaveDetailsId = $getYearlyleaveData->id;
											$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
											$newUsedSickLeave = floatval($usedSickLeave + floatval($leav_no_of_days));

											//Update Yearly leaves details
											$yearlyLeaveData = array(
												"used_sick_leave" => $newUsedSickLeave,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$this->db->where("id", $leaveDetailsId);
											if ($this->db->update('leave_details', $yearlyLeaveData)) {
											} else {
												$this->auth->set_error_message("Something went to wrong in yearly leave details update");
												$this->db->trans_rollback();
												return FALSE;
											}
										}else{
											$this->auth->set_error_message("User yearly leave details information not found for approve");
											$this->db->trans_rollback();
											return FALSE;
										}
									}
								}
							} */

							/** Leave Yearly details update if leave type is probation  */
							/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PROBATION) {
								$getProbationLeaveData = get_probation_leave($leav_uacc_id);
								if($getProbationLeaveData){
									$leaveDetailsId = $getProbationLeaveData['id'];
									$getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
									$newUsedProbationLeave = floatval($getUsedProbationLeave) + floatval($leav_no_of_days);

									//Update Yearly leaves details
									$allProbationLeaveData = array(
										"used_probation_leave" => $newUsedProbationLeave,
										"updated_date" => date("Y-m-d H:i:s"),
									);
									$this->db->where("id", $leaveDetailsId);
									if ($this->db->update('leave_details', $allProbationLeaveData)) {
									} else {
										$this->auth->set_error_message("Something went to wrong in yearly leave details update");
										$this->db->trans_rollback();
										return FALSE;
									}
								}else {
									$this->auth->set_error_message("User yearly leave details information not found for approve");
									$this->db->trans_rollback();
									return FALSE;
								}
							} */
						}
						
						/** Approve Status Rejected User Leave  */
						if (((strval($list_value["dev_key"]) == strval("status_reject")) || (strval($list_value["dev_key"]) == strval("status_cancel"))) && (intval($list_value["key"]) === intval($leav_status))) {
							
							if (strval($list_value["dev_key"]) == strval("status_reject")) {
								$is_email_send = TRUE;
								$email_send_type = 3;
								$email_type_key = "leave_application_reject";
							}

							$foud_key = array_search("status_approve", array_column($list, 'dev_key'));

							if ($previous_leave_data["leav_status"] == intval($list[$foud_key]['key'])) {
								
								/* Leave Yearly details update if leave type is paid */
								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PAID) {
									$isSameFinancialYear = TRUE;
									$list_of_month_date = array();

									//Get leave start and end date month and year
									$startDateMonth = intval($leav_start_date->format("m"));
									$startDateYear = intval($leav_start_date->format("Y"));
									$endDateMonth = intval($leav_end_date->format("m"));
									$endDateYear = intval($leav_end_date->format("Y"));

									//Get financial year
									$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
									$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

									$startingStartYear = intval($getStartFinancialYear['start_year']);
									$startingEndYear = intval($getStartFinancialYear['end_year']);

									$endingStartYear = intval($getEndFinancialYear['start_year']);
									$endingEndYear = intval($getEndFinancialYear['end_year']);

									//if financial year is different then go this condition
									if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
										$isSameFinancialYear = FALSE;
										$start = new DateTime($leav_start_date->format("Y-m-d"));
										$start->modify('first day of this month');
										$end = new DateTime($leav_end_date->format("Y-m-d"));
										$end->modify('first day of next month');
										$interval = DateInterval::createFromDateString('1 month');
										$period = new DatePeriod($start, $interval, $end);

										foreach ($period as $dt) {
											$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
										}

									}

									//If all leave is on different financial year
									if (!$isSameFinancialYear) {
										foreach ($list_of_month_date as $list_month) {
											$yearlyLeaveData = array();
											$getMonth = $getYear = NULL;
											$leaveDetailsId = $usedPaidLeave = $newUsedPaidLeave = NULL;

											$getMonth = $list_month['month'];
											$getYear = $list_month['year'];
											$getFinancialYear = getFinancialYear($getMonth,$getYear);
											$startYear = $getFinancialYear['start_year'];
											$endYear = $getFinancialYear['end_year'];
											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
											if($getYearlyleaveData){
												$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
												$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

												if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
													$temp_start_date = $leav_start_date->format("Y-m-d");
												}
												if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
													$temp_end_date = $leav_end_date->format("Y-m-d");
												}

												$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
												
												$leaveDetailsId = $getYearlyleaveData->id;
												$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
												$newUsedPaidLeave = floatval($usedPaidLeave - floatval($leav_no_of_days));

												//Update Yearly leaves details
												$yearlyLeaveData = array(
													"used_paid_leave" => $newUsedPaidLeave,
													"updated_date" => date("Y-m-d H:i:s"),
												);
												$this->db->where("id", $leaveDetailsId);
												if ($this->db->update('leave_details', $yearlyLeaveData)) {
												} else {
													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
													$this->db->trans_rollback();
													return FALSE;
												}
											} else {
												$this->auth->set_error_message("User yearly leave details information not found for approve");
												$this->db->trans_rollback();
												return FALSE;
											}										
										}
									} else {
										//If all leave is on same financial year
										if($leav_start_date){
											$getMonth = intval($leav_start_date->format("m"));
											$getYear = intval($leav_start_date->format("Y"));
											$getFinancialYear = getFinancialYear($getMonth,$getYear);
											$startYear = $getFinancialYear['start_year'];
											$endYear = $getFinancialYear['end_year'];
											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
											if($getYearlyleaveData){
												$leaveDetailsId = $getYearlyleaveData->id;
												$usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
												$newUsedPaidLeave = floatval($usedPaidLeave - floatval($leav_no_of_days));

												//Update Yearly leaves details
												$yearlyLeaveData = array(
													"used_paid_leave" => $newUsedPaidLeave,
													"updated_date" => date("Y-m-d H:i:s"),
												);
												$this->db->where("id", $leaveDetailsId);
												if ($this->db->update('leave_details', $yearlyLeaveData)) {
												} else {
													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
													$this->db->trans_rollback();
													return FALSE;
												}
											}else{
												$this->auth->set_error_message("User yearly leave details information not found for approve");
												$this->db->trans_rollback();
												return FALSE;
											}
										}
									}
								} */

								/* Leave Yearly details update if leave type is Sick */
								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_SICK) {
									$isSameFinancialYear = TRUE;
									$list_of_month_date = array();

									//Get leave start and end date month and year
									$startDateMonth = intval($leav_start_date->format("m"));
									$startDateYear = intval($leav_start_date->format("Y"));
									$endDateMonth = intval($leav_end_date->format("m"));
									$endDateYear = intval($leav_end_date->format("Y"));

									//Get financial year
									$getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
									$getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);

									$startingStartYear = intval($getStartFinancialYear['start_year']);
									$startingEndYear = intval($getStartFinancialYear['end_year']);

									$endingStartYear = intval($getEndFinancialYear['start_year']);
									$endingEndYear = intval($getEndFinancialYear['end_year']);

									//if financial year is different then go this condition
									if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
										$isSameFinancialYear = FALSE;
										$start = new DateTime($leav_start_date->format("Y-m-d"));
										$start->modify('first day of this month');
										$end = new DateTime($leav_end_date->format("Y-m-d"));
										$end->modify('first day of next month');
										$interval = DateInterval::createFromDateString('1 month');
										$period = new DatePeriod($start, $interval, $end);

										foreach ($period as $dt) {
											$list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
										}

									}

									//If all leave is on different financial year
									if (!$isSameFinancialYear) {
										foreach ($list_of_month_date as $list_month) {
											$yearlyLeaveData = array();
											$getMonth = $getYear = NULL;
											$leaveDetailsId = $usedSickLeave = $newUsedSickLeave = NULL;

											$getMonth = $list_month['month'];
											$getYear = $list_month['year'];
											$getFinancialYear = getFinancialYear($getMonth,$getYear);
											$startYear = $getFinancialYear['start_year'];
											$endYear = $getFinancialYear['end_year'];
											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
											if($getYearlyleaveData){
												$temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
												$temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));

												if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
													$temp_start_date = $leav_start_date->format("Y-m-d");
												}
												if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
													$temp_end_date = $leav_end_date->format("Y-m-d");
												}

												$leav_no_of_days = $this->leaveDaysCount($temp_start_date, $temp_end_date);
												
												$leaveDetailsId = $getYearlyleaveData->id;
												$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
												$newUsedSickLeave = floatval($usedSickLeave - floatval($leav_no_of_days));

												//Update Yearly leaves details
												$yearlyLeaveData = array(
													"used_sick_leave" => $newUsedSickLeave,
													"updated_date" => date("Y-m-d H:i:s"),
												);
												$this->db->where("id", $leaveDetailsId);
												if ($this->db->update('leave_details', $yearlyLeaveData)) {
												} else {
													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
													$this->db->trans_rollback();
													return FALSE;
												}
											} else {
												$this->auth->set_error_message("User yearly leave details information not found for approve");
												$this->db->trans_rollback();
												return FALSE;
											}										
										}
									} else {
										//If all leave is on same financial year
										if($leav_start_date){
											$getMonth = intval($leav_start_date->format("m"));
											$getYear = intval($leav_start_date->format("Y"));
											$getFinancialYear = getFinancialYear($getMonth,$getYear);
											$startYear = $getFinancialYear['start_year'];
											$endYear = $getFinancialYear['end_year'];
											$getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
											if($getYearlyleaveData){
												$leaveDetailsId = $getYearlyleaveData->id;
												$usedSickLeave = floatval($getYearlyleaveData->used_sick_leave);
												$newUsedSickLeave = floatval($usedSickLeave - floatval($leav_no_of_days));

												//Update Yearly leaves details
												$yearlyLeaveData = array(
													"used_sick_leave" => $newUsedSickLeave,
													"updated_date" => date("Y-m-d H:i:s"),
												);
												$this->db->where("id", $leaveDetailsId);
												if ($this->db->update('leave_details', $yearlyLeaveData)) {
												} else {
													$this->auth->set_error_message("Something went to wrong in yearly leave details update");
													$this->db->trans_rollback();
													return FALSE;
												}
											}else{
												$this->auth->set_error_message("User yearly leave details information not found for approve");
												$this->db->trans_rollback();
												return FALSE;
											}
										}
									}
								} */

								/** Leave Yearly details update if leave type is probation  */
								/* if (intval($leav_primary_type) === LEAVE_PRIMARY_TYPE_PROBATION) {
									$getProbationLeaveData = get_probation_leave($leav_uacc_id);
									if($getProbationLeaveData){
										$leaveDetailsId = $getProbationLeaveData['id'];
										$getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
										$newUsedProbationLeave = floatval(floatval($getUsedProbationLeave) - floatval($leav_no_of_days));

										//Update Yearly leaves details
										$allProbationLeaveData = array(
											"used_probation_leave" => $newUsedProbationLeave,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										$this->db->where("id", $leaveDetailsId);
										if ($this->db->update('leave_details', $allProbationLeaveData)) {
										} else {
											$this->auth->set_error_message("Something went to wrong in yearly leave details update");
											$this->db->trans_rollback();
											return FALSE;
										}
									}else {
										$this->auth->set_error_message("User yearly leave details information not found for approve");
										$this->db->trans_rollback();
										return FALSE;
									}
								} */
							}
						}
					}
				}
			}
			
			$user_data += array(
				'leav_uacc_id' => $leav_uacc_id,
				'leav_status' => $leav_status,
				'leav_is_pattern_detected' => ($leav_status == 3 ? 0 : $this->check_leave_pattern_flag($leav_uacc_id, $leav_start_date->format("Y-m-d"), $leav_end_date->format("Y-m-d"), $leav_primary_type)),
			);
			
			$this->db->where('leav_id', $id);
			$this->db->update("leave_master", $user_data);

			// Re-evaluate partners after status change
			$partner_ids = array();
			$p_start = $leav_start_date->format("Y-m-d");
			$p_end = $leav_end_date->format("Y-m-d");

			if ($leav_primary_type == LEAVE_PRIMARY_TYPE_SICK) {
				$next_working_day = date('Y-m-d', strtotime($p_end . ' +1 day'));
				while ($this->is_non_working_day_v3($next_working_day)) {
					$next_working_day = date('Y-m-d', strtotime($next_working_day . ' +1 day'));
				}
				$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
				$this->db->where("leav_uacc_id", $leav_uacc_id);
				$this->db->where("leav_start_date <= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PAID);
				$this->db->where("leav_is_delete", FALSE);
				$partners = $this->db->get("leave_master")->result();
				foreach ($partners as $p) { $partner_ids[] = $p; }
			} elseif ($leav_primary_type == LEAVE_PRIMARY_TYPE_PAID) {
				$prev_working_day = date('Y-m-d', strtotime($p_start . ' -1 day'));
				while ($this->is_non_working_day_v3($prev_working_day)) {
					$prev_working_day = date('Y-m-d', strtotime($prev_working_day . ' -1 day'));
				}
				$this->db->select("leav_id, leav_start_date, leav_end_date, leav_primary_type");
				$this->db->where("leav_uacc_id", $leav_uacc_id);
				$this->db->where("leav_start_date <= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_SICK);
				$this->db->where("leav_is_delete", FALSE);
				$partners = $this->db->get("leave_master")->result();
				foreach ($partners as $p) { $partner_ids[] = $p; }
			}

			foreach ($partner_ids as $p) {
				$new_f = $this->check_leave_pattern_flag($leav_uacc_id, $p->leav_start_date, $p->leav_end_date, $p->leav_primary_type);
				$this->db->where("leav_id", $p->leav_id);
				$this->db->update("leave_master", array("leav_is_pattern_detected" => $new_f));
			}
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into updating " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				if ($is_email_send) {

					$leav_apply_data = $this->get_list($id);

					if (isset($leav_apply_data) && !empty($leav_apply_data)) {
						$leav_apply_data = $leav_apply_data[0];
						$email_data = array();
						
if (intval($leav_apply_data['leav_is_pattern_detected']) == 1) {
    if (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_SICK) {
        $leav_apply_data['pattern_warning'] = ' Warning: User has applied Sick Leave before a holiday/weekend and Paid Leave after it. ';
    } elseif (intval($leav_apply_data['leav_primary_type']) == LEAVE_PRIMARY_TYPE_PAID) {
        $leav_apply_data['pattern_warning'] = ' Warning: User has applied Paid Leave after a holiday/weekend with Sick Leave before it. ';
    }
}

						if (isset($list) && !empty($list)) {
							foreach ($list as $list_key => $list_value) {
								if (intval($list_value["key"]) == intval($leav_apply_data["leav_status"])) {
									$leav_apply_data["leav_status_str"] = $list_value["value"];
								}
							}
						}
						$temp = new DateTime($leav_apply_data["leav_start_date"]);
						$leav_apply_data["leav_start_date_str"] = $temp->format("jS F Y");
						$temp = new DateTime($leav_apply_data["leav_end_date"]);
						$leav_apply_data["leav_end_date_str"] = $temp->format("jS F Y");
						$temp = new DateTime($leav_apply_data["leav_created_date"]);
						$leav_apply_data["leav_created_date_str"] = $temp->format("jS F Y");

						$email_data["to"] = array($leav_apply_data["leav_apply_by_email"]);
						$email_data["cc"] = array(HR_EMAIL);
						$email_data["bcc"] = array(ADMIN_EMAIL);

						$this->load->model("administrative/email_temp_m");
						$this->load->library('parser');

						//$email_template = $this->email_temp_m->index($email_send_type);
						$email_template = $this->email_temp_m->index(NULL, $email_type_key);
						$email_template = $email_template[0];
						$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $leav_apply_data, TRUE);
						$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $leav_apply_data, TRUE);
						$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

						if (!send_email_dynamic($email_data)) {
							$this->auth->set_error_message("Something went to wrong in email sending");
						}
					} else {
						$this->auth->set_error_message("Leave applicatoin information not found for email sending");
					}
				}
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	/**Check the add on leave flag */
	public function check_leave_add_on_leave_status($id = NULL, $leav_start_date = NULL, $leav_end_date = NULL) {
		$return_data = FALSE;
		$start_date = date('Y-m-d', strtotime($leav_start_date));
		$end_date = date('Y-m-d', strtotime($leav_end_date));
		$sql_select = array("add_on_leave");
		$this->db->select($sql_select);
		$this->db->from('leave_master');
		$this->db->where('leav_uacc_id', $id);
		$this->db->where('leav_start_date <=', $start_date);
		$this->db->where('leav_end_date >=', $end_date);
		$this->db->where('leav_is_delete !=', 1);
		$result = $this->db->get()->row();

		if(!empty($result)){
			if($result->add_on_leave == 1){
				$return_data = TRUE;
			}else{
				$return_data = FALSE;
			}
		}else{
			$return_data = FALSE;
		}
		return $return_data;
	}
	/**Get existing leave on a specific date for a user */
	public function get_existing_leave_on_date($uacc_id = NULL, $leav_start_date = NULL, $leav_end_date = NULL) {
		$start_date = date('Y-m-d', strtotime($leav_start_date));
		$end_date = date('Y-m-d', strtotime($leav_end_date));
		$this->db->select('leav_id, leav_no_of_days, leav_type, leav_primary_type, add_on_leave');
		$this->db->from('leave_master');
		$this->db->where('leav_uacc_id', $uacc_id);
		$this->db->where('leav_is_delete', FALSE);
		$this->db->group_start();
			$this->db->group_start();
				$this->db->where('leav_start_date <=', $start_date . ' 00:00:00');
				$this->db->where('leav_end_date >=', $start_date . ' 00:00:00');
			$this->db->group_end();
			$this->db->or_group_start();
				$this->db->where('leav_start_date <=', $end_date . ' 00:00:00');
				$this->db->where('leav_end_date >=', $end_date . ' 00:00:00');
			$this->db->group_end();
		$this->db->group_end();
		$result = $this->db->get();
		if ($result->num_rows() > 0) {
			return $result->result();
		}
		return array();
	}

	/**Update the leave master when add on leave is generated */

	public function update_add_on_leave($id = NULL, $leav_start_date = NULL, $leav_end_date = NULL) {
		$start_date = date('Y-m-d', strtotime($leav_start_date));
		$end_date = date('Y-m-d', strtotime($leav_end_date));
		
		$this->db->where('leav_uacc_id', $id);
		$this->db->where('leav_start_date <=', $start_date);
		$this->db->where('leav_end_date >=', $end_date);
		$this->db->update('leave_master', array('add_on_leave' => 0));
	
		return $this->db->affected_rows() > 0; // Return TRUE if at least one row was affected by the update
	}
	

	public function check_prefrences_before_approve_reject($id = NULL) {
		if (isset($id) && !is_null($id)) {

			$sql_select = array("*");
			$this->db->select($sql_select);
			$this->db->from('leave_master');
			$this->db->where('leav_id', $id);
			$result = $this->db->get()->row();

			$leav_start_date = $result->leav_start_date;
			$leav_end_date = $result->leav_end_date;

			$leav_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $leav_start_date);
			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $leav_end_date);

			$preference_setting = get_preference_setting();
			$leave_restrict_after_date = $preference_setting['leave_restrict_after_date'];

			$first_day_this_month = date('01-m-Y');
			$first_day_this_month = DateTime::createFromFormat('d-m-Y', $first_day_this_month);

			$prefrence_date = DateTime::createFromFormat('d-m-Y', $leave_restrict_after_date . '-' . date('m') . '-' . date('Y'));

			$today = DateTime::createFromFormat('d-m-Y', date("d-m-Y"));
			$prev_month = date_create('first day of last month');

			if ($leav_start_date->format('Y-m-d') < $first_day_this_month->format('Y-m-d')) {

				if ($today->format('d') > $prefrence_date->format('d')) {
					//$this->form_validation->set_message('validLeave', 'You can not update leave application for previous month.');
					return False;
				} else {
					if ($leav_start_date->format('m') < $prev_month->format('m')) {
						//$this->form_validation->set_message('validLeave', 'You can not update leave application for past month.');
						return False;
					} else {
						return true;
					}
				}
			} else {
				return true;
			}

		}
	}

	public function check_crediteddate_before_approve_reject($date = NULL) {
		if (isset($date) && !is_null($date)) {
			$result = array();

			$leav_date = DateTime::createFromFormat('Y-m-d', $date);

			$this->db->select('salm_credited');
			$this->db->from('salary_master');
			$this->db->where('salm_year_id', $leav_date->format('Y'));
			$this->db->where('salm_month_id', $leav_date->format('m'));
			$this->db->where('salm_credited !=', NULL);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->result_array();
				return false;
			} else {
				return true;
			}
		} else {
			return false;
		}
	}

	/**
	 * Added condition for the already approved leave not been edited or deleted
	 */
	public function checkBeforeEditLeave($id) {
		if ($id && !is_null($id)) {
			$this->db->select('leav_status');
			$this->db->where('leav_id', $id);
			$this->db->from('leave_master');
			$sql_query = $this->db->get();
	
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->row_array(); // fetch single row
	
				if ($result['leav_status'] == 1) {
					return false; // return false only if status is pending
				} else {
					return true; // return true for any other status
				}
			} else {
				return true; // no record found, return true
			}
		}
	
		return true; // if id is null or invalid
	}	

	/**
	 * Check the self leave before approving the leave (Restrict the user to approve the leave of its own)
	 */

	 public function check_self_leave($id){
		$current_uaccid = $this->current_user["uacc_id"];
	
		// Query the leave_master table
		$query = $this->db->select("leav_id")
						  ->from("leave_master")
						  ->where("leav_id", $id)
						  ->where("leav_uacc_id", $current_uaccid)
						  ->get();
	
		if($query->num_rows() > 0){
			return true;  // leave belongs to current user
		} else {
			return false; // leave belongs to someone else
		}
	}

	// public function checkReportingUser($leave_id){
	// 	$current_uaccid = $this->current_user["uacc_id"];
	// 	$recursiveUser = $this->get_recursion_leaves_user_list($current_uaccid);

	// 	$query = $this->db->select("leav_uacc_id")
	// 					  ->from("leave_master")
	// 					  ->where("leav_id" , $leave_id)
	// 					  ->get();


	// 	if($query->num_rows() > 0){
	// 		$result = $query->result_array();
	// 		// echo "<pre>";
	// 		// print_r($result);
	// 		// die;
	// 	} else {
	// 		return false; // leave belongs to someone else
	// 	}
	// 	echo "out<pre>";
	// 	print_r($recursiveUser);die;


	// }
	public function checkReportingUser($leave_id){
		$current_uaccid = $this->current_user["uacc_id"];
		$recursiveUser = $this->get_recursion_leaves_user_list($current_uaccid);
	
		$query = $this->db->select("leav_uacc_id")
						  ->from("leave_master")
						  ->where("leav_id" , $leave_id)
						  ->get();
	
		if($query->num_rows() > 0){
			$result = $query->row_array(); // get single row as array
			$leaveUserId = $result['leav_uacc_id'];
	
			// Check if leaveUserId exists in recursiveUser list
			if(in_array($leaveUserId, $recursiveUser)){
				return true;   // ✅ leave user is in recursive list
			} else {
				return false;  // ❌ not in recursive list
			}
		} else {
			return false; // no leave found
		}
	}

	/**
	 * Logic to check if a leave should be flagged for pattern detection at application time.
	 */
	private function check_leave_pattern_flag($uacc_id, $start_date, $end_date, $primary_type) {
		$primary_type = intval($primary_type);
		$start_date_str = date('Y-m-d', strtotime($start_date));
		$end_date_str = date('Y-m-d', strtotime($end_date));

		if ($primary_type == LEAVE_PRIMARY_TYPE_SICK) {
			// Look for a Paid Leave after a holiday/weekend gap
			$next_working_day = date('Y-m-d', strtotime($end_date_str . ' +1 day'));
			$has_gap = FALSE;
			
			if ($this->is_non_working_day_v3($end_date_str) || $this->is_non_working_day_v3($next_working_day)) {
				$has_gap = TRUE;
			}
			
			while ($this->is_non_working_day_v3($next_working_day)) {
				$next_working_day = date('Y-m-d', strtotime($next_working_day . ' +1 day'));
				$has_gap = TRUE;
			}
			
			if ($has_gap) {
				// Check if there is a Paid Leave covering this next working day
				$this->db->from("leave_master");
				$this->db->where("leav_uacc_id", $uacc_id);
				$this->db->where("leav_start_date <= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $next_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_PAID);
				$this->db->where("leav_is_delete", FALSE);
				$this->db->where("leav_status !=", 3); // Ignore Rejected
				if ($this->db->count_all_results() > 0) {
					return 1;
				}
			}
		} elseif ($primary_type == LEAVE_PRIMARY_TYPE_PAID) {
			// Look for a Sick Leave before a holiday/weekend gap
			$prev_working_day = date('Y-m-d', strtotime($start_date_str . ' -1 day'));
			$has_gap = FALSE;
			
			if ($this->is_non_working_day_v3($start_date_str) || $this->is_non_working_day_v3($prev_working_day)) {
				$has_gap = TRUE;
			}
			
			while ($this->is_non_working_day_v3($prev_working_day)) {
				$prev_working_day = date('Y-m-d', strtotime($prev_working_day . ' -1 day'));
				$has_gap = TRUE;
			}
			
			if ($has_gap) {
				// Check if there is a Sick Leave covering this previous working day
				$this->db->from("leave_master");
				$this->db->where("leav_uacc_id", $uacc_id);
				$this->db->where("leav_start_date <= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_end_date >= ", $prev_working_day . " 00:00:00");
				$this->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_SICK);
				$this->db->where("leav_is_delete", FALSE);
				$this->db->where("leav_status !=", 3); // Ignore Rejected
				if ($this->db->count_all_results() > 0) {
					return 1;
				}
			}
		}

		return 0;
	}

	/**
	 * Internal helper to check non-working day.
	 */
	private function is_non_working_day_v3($date) {
		$working_day = get_working_days_from_table();
		if (in_array($date, $working_day)) {
			return FALSE;
		}

		$holidays_list = get_holiday_list($date, $date);
		if (!empty($holidays_list)) {
			return TRUE;
		}

		$day_of_week = date('l', strtotime($date));
		if ($day_of_week == 'Sunday') {
			return TRUE;
		}

		if ($day_of_week == 'Saturday') {
			$week_day = $this->weekOfMonth(strtotime($date));
			if ($week_day == 1 || $week_day == 2 || $week_day == 3) {
				return TRUE;
			}
			$month = date("m", strtotime($date));
			$year = date("Y", strtotime($date));
			if ($this->total_saturdays_month($month, $year) == 5 && $week_day == 4) {
				return TRUE;
			}
		}

		return FALSE;
	}
}