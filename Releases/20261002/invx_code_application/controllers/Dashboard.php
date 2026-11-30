<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Dashboard extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('dashboard');
		$this->recursion_user_list = array();
		$this->ids = $this->get_recursion_user_list(true);
	}

	public function index() {
		$output_data = $id = array();
		$count_user = $absent = 0;
		$current_date = date('Y-m-d 00:00:00');
		$cnt_settings = get_site_menu();
		$cnt_key = "cnt_5";
		$cnt = $cnt_settings[$cnt_key];
		$cnt_child = $cnt["child"];
		$child = $cnt_child[$cnt_key];
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$leaveData = getLeaveData($current_date, $this->ids);
		if (isset($leaveData) && !empty($leaveData)) {
			$absent = count($leaveData);
		}
		$users = get_report_to_user_list($this->ids);
		if (isset($users) && !empty($users)) {
			$count_user = count($users);
		}

		$week_from_date = date('Y-m-d', strtotime('-3 days', strtotime(date('Y-m-d'))));
		$week_to_date = date('Y-m-d', strtotime('+3 days', strtotime(date('Y-m-d'))));

		//$output_data['users'] = $users;
		$output_data['leave']['data'] = $leaveData;
		$output_data['leave']['total'] = $count_user;
		$output_data['leave']['present'] = ($count_user - $absent);
		$output_data['leave']['absent'] = $absent;
		$output_data['current_date'] = $current_date;
		$output_data['week_from_date'] = $week_from_date;
		$output_data['week_to_date'] = $week_to_date;

		$current_date_temp = date('Y-m-d', strtotime('-6 months', strtotime(date('Y-m-d'))));
		$temp_week_from_date = date('Y-m-d', strtotime('-3 days', strtotime($current_date_temp)));
		$temp_week_to_date = date('Y-m-d', strtotime('+3 days', strtotime($current_date_temp)));
		$output_data['upcomingBirthday'] = upcomingEmployeeBirthDay($week_from_date, $week_to_date);
		$output_data['completedYear'] = completedYearEmployeeList($week_from_date, $week_to_date);
		$output_data['completedProbation'] = completedProbationEmployeeList($temp_week_from_date, $temp_week_to_date);
		$output_data['currentOpenings'] = currentOpenings();
		// ECHO "<pre>";
		// print_r($output_data['completedProbation']);
		// exit;
		$data['output_data'] = $output_data;
		$data['main_content'] = "common_views/dashboard_index1";
		$data['page_title'] = "Dashboard";
		$this->load->view('templates/template', $data);
	}

	public function getLeaveData() {
		try {
			$output_data = $id = array();
			$profile_path = base_url() . $this->config->item('profile_path');
			$leave_primary_type_list = $this->config->item("app_settings_14");
			$leave_status_list = $this->config->item("app_settings_7");

			if ($this->input->is_ajax_request()) {
				header('Content-Type: application/json');
				$count_user = $absent = 0;
				$absentEmp = $employee = array();

				$date = date('Y-m-d 00:00:00');
				$leaveData = getLeaveData($date, $this->ids);
				if (isset($leaveData) && !empty($leaveData)) {
					$absent = count($leaveData);
					foreach ($leaveData as $user) {
						$absentEmp[$user['uacc_id']] = $user;
						$date = "";
						$url = base_url() . 'assets/images/profile_placeholer.png';
						$name = ucwords($user['first_name'] . ' ' . $user['last_name']);
						if (isset($user['profile_picture']) && !empty($user['profile_picture'])) {
							$url = $profile_path . $user['profile_picture'];
						}

						$status = '';
						$date = date('d-m-Y', strtotime($user['leav_start_date'])) . ' To ' . date('d-m-Y', strtotime($user['leav_end_date']));

						$leave_primary_type_key = array_search($user['leav_primary_type'], array_column($leave_primary_type_list, 'key'));
						$leave_status_key = array_search($user['leav_status'], array_column($leave_status_list, 'key'));
						$status = $leave_status_list[$leave_status_key]['value'];

						if ($leave_primary_type_key !== false) {
							$date .= " (" . $leave_primary_type_list[$leave_primary_type_key]['value'] . ")";
						}

						$employee[] = array('name' => $name, 'url' => $url, 'status' => $status, 'date' => $date, 'lstatus' => $user['leav_status']);
					}
				}
				$users = get_report_to_user_list($this->ids);
				if (isset($users) && !empty($users)) {
					$count_user = count($users);
				}
				$output_data['users'] = $employee;
				$output_data['leave']['total'] = $count_user;
				$output_data['leave']['present'] = ($count_user - $absent);
				$output_data['leave']['absent'] = $absent;

				echo json_encode($output_data);
				return;
			} else {

			}
		} catch (Exception $e) {

		}
	}

	/**
	 * Day totals + timesheet lock flags (same payload as PMS timer/get-day-vise-totals).
	 */
	public function get_day_wise_totals()
	{
		header('Content-Type: application/json');

		try {
			$current_user = $this->load->get_var('current_user');
			if (empty($current_user) || !is_array($current_user)) {
				// Fallback: load from session user id
				$session = $this->session->userdata($this->config->item('session_name'));
				$user_id = isset($session['user_id']) ? $session['user_id'] : null;
				if ($user_id) {
					$current_user = $this->db->where('uacc_id', $user_id)->get('user_accounts')->row_array();
				}
			}

			if (empty($current_user['uacc_id']) || empty($current_user['uuid'])) {
				echo json_encode(array('success' => false, 'message' => 'User not found'));
				return;
			}

			$this->load->model('timesheet_lock_m');
			$data = $this->timesheet_lock_m->get_day_wise_totals($current_user['uacc_id'], $current_user['uuid']);
			echo json_encode(array('success' => true, 'data' => $data));
		} catch (Throwable $e) {
			log_message('error', 'get_day_wise_totals: ' . $e->getMessage());
			echo json_encode(array(
				'success' => false,
				'message' => 'Failed to fetch timesheet status',
				'error' => $e->getMessage(),
			));
		}
	}

	/**
	 * Save acknowledge-until date so lock is snoozed until that day (PMS acknowledge-timesheet-lock).
	 */
	public function acknowledge_timesheet_lock()
	{
		header('Content-Type: application/json');

		try {
			$current_user = $this->load->get_var('current_user');
			if (empty($current_user) || !is_array($current_user)) {
				$session = $this->session->userdata($this->config->item('session_name'));
				$user_id = isset($session['user_id']) ? $session['user_id'] : null;
				if ($user_id) {
					$current_user = $this->db->where('uacc_id', $user_id)->get('user_accounts')->row_array();
				}
			}

			if (empty($current_user['uacc_id']) || empty($current_user['uuid'])) {
				echo json_encode(array('success' => false, 'message' => 'User not found'));
				return;
			}

			$acknowledge_until_date = trim((string) $this->input->post('acknowledge_until_date'));
			if ($acknowledge_until_date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $acknowledge_until_date)) {
				echo json_encode(array('success' => false, 'message' => 'Please select a valid date (Y-m-d).'));
				return;
			}

			if ($acknowledge_until_date < date('Y-m-d')) {
				echo json_encode(array('success' => false, 'message' => 'Date cannot be in the past.'));
				return;
			}

			// Allow up to 3rd of next month only
			$max_acknowledge_date = date('Y-m-03', strtotime('first day of next month'));
			if ($acknowledge_until_date > $max_acknowledge_date) {
				echo json_encode(array(
					'success' => false,
					'message' => 'Date cannot be after ' . date('d M Y', strtotime($max_acknowledge_date)) . '.'
				));
				return;
			}

			$user_uuid = $this->input->post('user_uuid');
			if (empty($user_uuid)) {
				$user_uuid = $current_user['uuid'];
			}

			if (!$this->auth->is_admin() && $user_uuid !== $current_user['uuid']) {
				echo json_encode(array('success' => false, 'message' => 'You can only acknowledge the lock for your own account.'));
				return;
			}

			$this->load->model('timesheet_lock_m');
			$result = $this->timesheet_lock_m->acknowledge_timesheet_lock(
				$user_uuid,
				$acknowledge_until_date,
				$current_user['uuid']
			);

			echo json_encode(array(
				'success' => true,
				'message' => 'Timesheet completion deadline saved successfully.',
				'data' => $result,
			));
		} catch (Throwable $e) {
			log_message('error', 'acknowledge_timesheet_lock: ' . $e->getMessage());
			echo json_encode(array(
				'success' => false,
				'message' => 'Failed to save timesheet completion deadline',
				'error' => $e->getMessage(),
			));
		}
	}
}
