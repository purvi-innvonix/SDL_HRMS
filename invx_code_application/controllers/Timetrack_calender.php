<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Timetrack_calender extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("timetrack_calender_m");
		if (!($this->auth->is_privileged($this->timetrack_calender_m->cnt["privilege_key"], $this->timetrack_calender_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->holidays = $this->weekend = $this->month_leave_detail = array();
	}

	public function index() {
		$output_data = array();
		$cnt = $this->timetrack_calender_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_3_1";
		$child = $cnt_child[$cnt_key];
		$child2 = $cnt_child['cnt_22_3_3'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			//$output_data["get_list"] = $this->timetrack_calender_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		if ($this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"])) {
			$active_user_ids = array();
			$active_users = get_user_active_list();
			foreach ($active_users as $user_data) {
				$active_user_ids[] = $user_data["uacc_id"];
			}

		} else {
			$active_user_ids = NULL;
			$active_user_ids = $this->timetrack_calender_m->current_user["uacc_id"];
		}

		if (isset($_GET['req_view_month'])) {
			$current_data = explode("-", $_GET['req_view_month']);
			$current_month = $current_data[0];
			$current_year = $current_data[1];
			$month_year = $_GET['req_view_month'];
			$start_date = '01-' . $month_year;
			$end = cal_days_in_month(CAL_GREGORIAN, $current_month, $current_year);
			$end_date = $end . '-' . $month_year;
		} else {
			$current_month = date('m');
			$current_year = date('y');
			$month_year = date('m') . '-' . date('Y');
			$start_date = '01-' . $month_year;
			$end = cal_days_in_month(CAL_GREGORIAN, $current_month, $current_year);
			$end_date = $end . '-' . $month_year;
		}

		$user_hours_data = array();

		// Pagination variables
		$pagination_limit = $this->input->get('limit') ? $this->input->get('limit') : 20;
		$pagination_offset = $this->input->get('offset') ? $this->input->get('offset') : 0;

		$output_data['month_year'] = $month_year;
		$output_data['weekend'] = get_weekend_days($month_year);
		$this->weekend = get_weekend_days($month_year);
		$holidays = get_holiday_list(date('Y-m-d', strtotime($start_date)), date('Y-m-d', strtotime($end_date)));

		if (isset($holidays) && !empty($holidays)) {
			foreach ($holidays as $value) {
				$this->holidays[] = $value['hldm_date'];
			}
		}
		$output_data['start_date'] = $start_date;
		$output_data['end_date'] = $end_date;

		$testing_data = getMonthlyAverageTimeUsingParameter($active_user_ids, $output_data['month_year']);
		$this->month_leave_detail = get_month_leave_detail($active_user_ids, $month_year);

		$month_avg = $testing_data['monthly'];

		$user_timetracks_data = array();
		foreach ($testing_data['daily'] as $row) {
			$user_timetracks_data[$row['uacc_id']] = $row;
		}

		foreach ($user_timetracks_data as $userkey => &$date_data) {
			//foreach ($empData as &$date_data) {
			$date_data['monthly'] = $month_avg[$userkey];
			$total_time = '00:00:00';
			foreach ($date_data['date'] as $key => &$dailypunchs) {
				$total_time = $dailypunchs['in_out_total'];
				$dailypunchs['in_out'] = $total_time;
				$dailypunchs['status'];
				unset($dailypunchs['in_out_total']);
			}
			$date_data['date'] = $this->formatAllData($date_data['date'], $month_year, $userkey);
			//}
		}
		$user_timetracks_data = $this->array_msort($user_timetracks_data, array('user_name' => SORT_ASC));
		$total_users = count($user_timetracks_data);
		$paged_users = array_slice($user_timetracks_data, $pagination_offset, $pagination_limit, true);
		$output_data['holidays'] = $holidays;
		$output_data['end'] = $end;
		$output_data['user_timetracks_data'] = $paged_users;
		$output_data['total_users'] = $total_users;
		$output_data['pagination_limit'] = $pagination_limit;
		$output_data['pagination_offset'] = $pagination_offset;
		$output_data['total_pages'] = ceil($total_users / $pagination_limit);
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		// echo "<pre>";
		// //print_r($this->month_leave_detail);
		// print_r($user_timetracks_data);
		// echo "</pre>";exit;
		$data['output_data'] = $output_data;
		$data['main_content'] = "inouttime/timetrack_calender";
		$data['page_title'] = $child["full_title"] . " - " . $this->timetrack_calender_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function formatAllData($data, $month_year, $uacc_id = NULL) {
		$month = explode("-", $month_year);
		$start = '01';
		$allDates = array();
		$end = cal_days_in_month(CAL_GREGORIAN, $month[0], $month[1]);
		$setting_average_hours = getDayHoursSetting();
		$average_monthly_hours = $setting_average_hours->average_month_hours;
		$average_day_hours = $setting_average_hours->average_day_hours;
		$average_halfday_hours = $setting_average_hours->average_halfday_hours;
		$half_hours = date('H:i:s', strtotime($average_day_hours));
		$less_hours = date('H:i:s', strtotime($average_halfday_hours));
		/*$half_hours = date('H:i:s', strtotime('07:00:00'));
		$less_hours = date('H:i:s', strtotime('04:30:00'));*/
		for ($i = 1; $i <= $end; $i++) {
			$current_date = (strlen($i) == 2) ? $i : '0' . $i;
			$full_date = $month[1] . "-" . $month[0] . "-" . $current_date;
			$key = array_search($full_date, array_column($data, 'date'));

			if ($key === false) {
				if (in_array($full_date, $this->weekend)) {
					$allDate = array("date" => $full_date, 'in_out' => "00:00", 'type' => 'WD');
				} else if (in_array($full_date, $this->holidays)) {
					$allDate = array("date" => $full_date, 'in_out' => "00:00", 'type' => 'HD');
				} else {
					$type = 'AB';
					foreach ($this->month_leave_detail as $leave) {
						if ($uacc_id == $leave['leav_uacc_id'] && strtotime($leave['leav_start_date']) <= strtotime($full_date) && strtotime($leave['leav_end_date']) >= strtotime($full_date)) {
							$type = 'FL';
						}
					}
					$allDate = array("date" => $full_date, 'in_out' => "00:00", 'type' => $type);
				}
			} else {
				$temp_data = $data[$key];
				$in_out_total = date('H:i:s', strtotime($temp_data['in_out']));
				$type = '';

				foreach ($this->month_leave_detail as $leave) {
					if ($uacc_id == $leave['leav_uacc_id'] && strtotime($leave['leav_start_date']) <= strtotime($full_date) && strtotime($leave['leav_end_date']) >= strtotime($full_date)) {
						if (strtotime($leave['leav_start_date']) == strtotime($leave['leav_end_date']) && $leave['leav_type'] == 2) {
							$type = 'HL';
							if ($in_out_total < $less_hours) {
								$type = 'HLLS';
							}
							if ($temp_data['status'] == 0) {
								$type = 'HLMP';
							}
						}

						/**Start code for system generated full leave display in red color */	
						if (strtotime($leave['leav_start_date']) == strtotime($leave['leav_end_date']) && $leave['leav_type'] == 1) {
							$type = 'FL';
							if ($in_out_total < $less_hours) {
								$type = 'FLLS';
							}	
						}
						/**End code*/

					}
				}

				if ($type == '') {
					if ((($in_out_total < $half_hours) && ($in_out_total > $less_hours)) || ($in_out_total < $less_hours)) {
						$type = 'LS';
					} else {
						$type = 'PS';
					}
					if ($temp_data['status'] == 0) {
						$type = 'MP';
					}
					if (in_array($full_date, $this->weekend)) {
						$type = 'WD';
					} else if (in_array($full_date, $this->holidays)) {
						$type = 'HD';
					}
				}

				$allDate = array("date" => $full_date, 'in_out' => $temp_data['in_out'], 'type' => $type);
			}
			$allDates[] = $allDate;
		}
		return $allDates;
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
}
?>