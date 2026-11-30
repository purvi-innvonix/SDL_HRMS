<?php

function getLeaveData($date = NULL, $reoprtToID = NULL) {
	try {
		$CI = &get_instance();
		$list = $CI->config->item("app_settings_7");
		$approve_key = array_search("status_reject", array_column($list, 'dev_key'));

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.profile_picture");
		$CI->db->select($sql_select);
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where("leav_status <>", $list[$approve_key]['key']);
		$CI->db->where('t2.uacc_active', TRUE);
		$CI->db->where('t2.is_admin', FALSE);

		if (isset($reoprtToID) && !empty($reoprtToID)) {
			$CI->db->where_in('t1.leav_uacc_id', $reoprtToID);
		}
		if (isset($date) && !empty($date)) {
			$date = date("Y-m-d H:i:s", strtotime($date));

			//21-08-2018 DHRUMI
			$CI->db->group_start();

			$CI->db->group_start();
			$CI->db->where('t1.leav_start_date', $date);
			$CI->db->group_end();

			$CI->db->or_group_start();
			$CI->db->where('t1.leav_end_date', $date);
			$CI->db->group_end();

			$CI->db->or_group_start();

			$CI->db->group_start();
			$CI->db->where('t1.leav_start_date <', $date);
			$CI->db->group_end();
			$CI->db->group_start();
			$CI->db->where('t1.leav_end_date >', $date);
			$CI->db->group_end();

			$CI->db->group_end();

			$CI->db->group_end();
			//21-08-2018 DHRUMI
		}
		$CI->db->from('leave_master t1');
		$CI->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$CI->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', "inner");
		$sql_query = $CI->db->get();

		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} catch (Exception $e) {

	}
}

function get_report_to_user_list($uacc_id = NULL) {
	$CI = &get_instance();
	$return_data = array();

	$sql_select = array("t1.*", "t2.*",
		"t3.dept_id", "t3.dept_name",
		"t4.desg_id", "t4.desg_name",
	);
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
	$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
	$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
	$CI->db->where('t1.uacc_active', TRUE);
	if (isset($uacc_id) && !empty($uacc_id) && is_array($uacc_id)) {
		$CI->db->where_in('t1.uacc_id', $uacc_id);
	} else if (isset($uacc_id) && !empty($uacc_id)) {
		$CI->db->where('t1.uacc_id', $uacc_id);
	}
	$CI->db->where('t1.is_admin', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function upcomingEmployeeBirthDay($from_date = NULL, $to_date = NULL) {
	try {
		$CI = &get_instance();
		$return_data = array();

		$temp_from_date = strtotime($from_date);
		$temp_to_date = strtotime($to_date);
		$day_arr = $month_arr = [];
		for ($i = $temp_from_date; $i <= $temp_to_date;) {
			$date = date('Y-m-d', $i);
			$day_arr[] = date('d', strtotime($date));
			$month_arr[] = date('m', strtotime($date));
			$i = strtotime($date . ' +1 day');
		}

		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.profile_picture", "t2.uacc_dob", "t3.dept_name", "t4.desg_name");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts t1');
		$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
		$CI->db->where('t1.uacc_active', TRUE);
		$CI->db->where('t1.is_admin', FALSE);
		$CI->db->order_by("DAY(t2.uacc_dob)", "asc");

		// if (isset($day_arr) && !empty($day_arr)) {
		// 	$CI->db->where_in('DAY(t2.uacc_dob)', $day_arr);
		// }
		// if (isset($month_arr) && !empty($month_arr)) {
		// 	$CI->db->where_in('MONTH(t2.uacc_dob)', $month_arr);
		// }

		if (date('m', $temp_from_date) == date('m', $temp_to_date)) {

			$CI->db->group_start();
			$CI->db->where('MONTH(t2.uacc_dob)', date('m', $temp_to_date));
			$CI->db->where_in('DAY(t2.uacc_dob)', $day_arr);
			$CI->db->group_end();
		} else {

			$CI->db->group_start();

			$CI->db->group_start();
			$CI->db->where('MONTH(t2.uacc_dob)', date('m', $temp_from_date));
			$CI->db->where('DAY(t2.uacc_dob) >=', date('d', $temp_from_date));
			$CI->db->group_end();

			$CI->db->or_group_start();
			$CI->db->where('MONTH(t2.uacc_dob)', date('m', $temp_to_date));
			$CI->db->where('DAY(t2.uacc_dob) <=', date('d', $temp_to_date));
			$CI->db->group_end();

			$CI->db->group_end();
		}

		// if (isset($from_date) && !empty($from_date)) {
		// 	$CI->db->group_start();
		// 	$CI->db->where('DAY(t2.uacc_dob) >=', date('d', strtotime($from_date)));
		// 	$CI->db->where('MONTH(t2.uacc_dob) >=', date('m', strtotime($from_date)));
		// 	$CI->db->group_end();
		// }
		// if (isset($to_date) && !empty($to_date)) {
		// 	$CI->db->group_start();
		// 	$CI->db->where('DAY(t2.uacc_dob) <=', date('d', strtotime($to_date)));
		// 	$CI->db->where('MONTH(t2.uacc_dob) <=', date('m', strtotime($to_date)));
		// 	$CI->db->group_end();
		// }
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		//echo $CI->db->last_query();
		return $return_data;
	} catch (Exception $e) {

	}
}

function completedProbationEmployeeList($from_date = NULL, $to_date = NULL) {
	try {
		$CI = &get_instance();
		$return_data = array();

		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.profile_picture", "t2.uacc_ext_join_date", "t3.dept_name", "t4.desg_name");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts t1');
		$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
		$CI->db->where('t1.uacc_active', TRUE);
		$CI->db->where('t2.uacc_ext_join_status', 2);
		$CI->db->where('t1.is_admin', FALSE);
		$CI->db->order_by("DAY(t2.uacc_ext_join_date)", "asc");
		if (isset($from_date) && !empty($from_date)) {
			$CI->db->where('DATE(t2.uacc_ext_join_date) >=', $from_date);
		}
		if (isset($to_date) && !empty($to_date)) {
			$CI->db->where('DATE(t2.uacc_ext_join_date) <=', $to_date);
		}
		$sql_query = $CI->db->get();
		
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} catch (Exception $e) {

	}
}

function completedYearEmployeeList($from_date = NULL, $to_date = NULL) {
	try {
		$CI = &get_instance();
		$return_data = array();

		$temp_from_date = strtotime($from_date);
		$temp_to_date = strtotime($to_date);
		$day_arr = $month_arr = $year_arr = [];
		for ($i = $temp_from_date; $i <= $temp_to_date;) {
			$date = date('Y-m-d', $i);
			$day_arr[] = date('d', strtotime($date));
			$month_arr[] = date('m', strtotime($date));
			$year_arr[] = date('Y', strtotime($date));
			$i = strtotime($date . ' +1 day');
		}

		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.profile_picture", "t2.uacc_ext_join_date", "t3.dept_name", "t4.desg_name");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts t1');
		$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
		$CI->db->where('t1.uacc_active', TRUE);
		$CI->db->where('t1.is_admin', FALSE);
		$CI->db->order_by("DAY(t2.uacc_ext_join_date)", "asc");

		// if (isset($day_arr) && !empty($day_arr)) {
		// 	$CI->db->where_in('DAY(t2.uacc_ext_join_date)', $day_arr);
		// }
		// if (isset($month_arr) && !empty($month_arr)) {
		// 	$CI->db->where_in('MONTH(t2.uacc_ext_join_date)', $month_arr);
		// }
		if (isset($year_arr) && !empty($year_arr)) {
			$CI->db->where_not_in('YEAR(t2.uacc_ext_join_date)', $year_arr);
		}

		if (date('m', $temp_from_date) == date('m', $temp_to_date)) {

			$CI->db->group_start();
			$CI->db->where('MONTH(t2.uacc_ext_join_date)', date('m', $temp_to_date));
			$CI->db->where_in('DAY(t2.uacc_ext_join_date)', $day_arr);
			$CI->db->group_end();
		} else {

			$CI->db->group_start();

			$CI->db->group_start();
			$CI->db->where('MONTH(t2.uacc_ext_join_date)', date('m', $temp_from_date));
			$CI->db->where('DAY(t2.uacc_ext_join_date) >=', date('d', $temp_from_date));
			$CI->db->group_end();

			$CI->db->or_group_start();
			$CI->db->where('MONTH(t2.uacc_ext_join_date)', date('m', $temp_to_date));
			$CI->db->where('DAY(t2.uacc_ext_join_date) <=', date('d', $temp_to_date));
			$CI->db->group_end();

			$CI->db->group_end();
		}

		/*if (isset($from_date) && !empty($from_date)) {
				$CI->db->group_start();
				$CI->db->where('DAY(t2.uacc_ext_join_date) >=', date('d', strtotime($from_date)));
				$CI->db->where('MONTH(t2.uacc_ext_join_date) >=', date('m', strtotime($from_date)));
				$CI->db->where('YEAR(t2.uacc_ext_join_date) <>', date('Y', strtotime($from_date)));
				$CI->db->group_end();
			}
			if (isset($to_date) && !empty($to_date)) {
				$CI->db->group_start();
				$CI->db->where('DAY(t2.uacc_ext_join_date) <=', date('d', strtotime($to_date)));
				$CI->db->where('MONTH(t2.uacc_ext_join_date) <=', date('m', strtotime($to_date)));
				$CI->db->where('YEAR(t2.uacc_ext_join_date) <>', date('Y', strtotime($to_date)));
				$CI->db->group_end();
			}
		*/
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} catch (Exception $e) {

	}
}

function currentOpenings() {
	try {
		$CI = &get_instance();
		$return_data = array();

		$sql_select = array("car_name", "no_of_opening", "car_desc");
		$CI->db->select($sql_select);
		$CI->db->from('user_career');
		$CI->db->where("car_is_open", TRUE);
		$CI->db->where("is_delete", FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		//echo $CI->db->last_query();
		return $return_data;
	} catch (Exception $e) {

	}
}