<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Timesheet lock / deviation helpers (mirrors SDL TimesheetService).
 */
class Timesheet_lock_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function time_to_seconds($time)
	{
		if ($time === null || $time === '') {
			return 0;
		}
		if (is_numeric($time)) {
			return (int) $time;
		}
		if (strpos((string) $time, ':') === false) {
			return 0;
		}
		$parts = explode(':', $time);
		$h = isset($parts[0]) ? (int) $parts[0] : 0;
		$m = isset($parts[1]) ? (int) $parts[1] : 0;
		$s = isset($parts[2]) ? (int) $parts[2] : 0;
		return ($h * 3600) + ($m * 60) + $s;
	}

	public function seconds_to_time($seconds)
	{
		$seconds = max(0, (int) $seconds);
		$h = floor($seconds / 3600);
		$m = floor(($seconds % 3600) / 60);
		$s = $seconds % 60;
		return sprintf('%02d:%02d:%02d', $h, $m, $s);
	}

	/**
	 * Same as SDL Preferences::where('pref_is_active', 1)->value('max_deviation')
	 */
	public function get_max_deviation_percentage()
	{
		$row = $this->db
			->select('max_deviation')
			->from('preferences')
			->where('pref_is_active', 1)
			->limit(1)
			->get()
			->row();

		if (!$row || $row->max_deviation === null || $row->max_deviation === '') {
			return 0.0;
		}
		return (float) $row->max_deviation;
	}

	/**
	 * Same as SDL getTimesheetHoursMonthly — monthly logged seconds from new_task_timesheets.
	 */
	public function get_monthly_logged_seconds($user_uuid, $month)
	{
		if (!$this->db->table_exists('new_task_timesheets')) {
			return 0;
		}

		$month_start = $month . '-01';
		$month_end = date('Y-m-t', strtotime($month_start));

		$row = $this->db
			->select('COALESCE(SUM(TIME_TO_SEC(total_hours)), 0) AS total_seconds', false)
			->from('new_task_timesheets')
			->where('user_uuid', $user_uuid)
			->where('logged_date >=', $month_start)
			->where('logged_date <=', $month_end)
			->where('total_hours IS NOT NULL', null, false)
			->where('is_delete', 0)
			->get()
			->row();

		return $row ? (int) $row->total_seconds : 0;
	}

	/**
	 * Same as SDL getOfficeHoursMonthly — monthly punch seconds from in_out_time.
	 */
	public function get_monthly_office_seconds($uacc_id, $month)
	{
		$month_start = $month . '-01';
		$month_end = date('Y-m-t', strtotime($month_start));

		$row = $this->db
			->select('COALESCE(SUM(TIME_TO_SEC(total_time)), 0) AS total_seconds', false)
			->from('in_out_time')
			->where('uacc_id', $uacc_id)
			->where('date >=', $month_start)
			->where('date <=', $month_end)
			->where('status', 1)
			->get()
			->row();

		return $row ? (int) $row->total_seconds : 0;
	}

	public function get_active_acknowledge_until_date($user_uuid)
	{
		if (!$this->db->table_exists('timesheet_acknowledgements')) {
			return null;
		}

		$row = $this->db
			->select('acknowledge_until_date')
			->from('timesheet_acknowledgements')
			->where('user_uuid', $user_uuid)
			->where('is_delete', 0)
			->order_by('id', 'DESC')
			->limit(1)
			->get()
			->row();

		if (!$row || empty($row->acknowledge_until_date)) {
			return null;
		}
		return date('Y-m-d', strtotime($row->acknowledge_until_date));
	}

	/**
	 * Soft-delete active acknowledgements (same as SDL clearTimesheetAcknowledgements).
	 */
	public function clear_timesheet_acknowledgements($user_uuid)
	{
		if (!$this->db->table_exists('timesheet_acknowledgements')) {
			return;
		}

		$CI = & get_instance();
		$actor_uuid = $user_uuid;
		$current_user = isset($CI->load) ? $CI->load->get_var('current_user') : null;
		if (!empty($current_user['uuid'])) {
			$actor_uuid = $current_user['uuid'];
		}

		$this->db->where('user_uuid', $user_uuid);
		$this->db->where('is_delete', 0);
		$this->db->update('timesheet_acknowledgements', array(
			'is_delete' => 1,
			'updated_by' => $actor_uuid,
			'updated_date' => date('Y-m-d H:i:s'),
		));
	}

	/**
	 * Soft-delete acknowledgements created at/before previous-month salary was generated.
	 * Example: Aug warning snooze "finish by 3 Sep" → cleared when Aug salary is credited.
	 * Acknowledgements created after that salary row stay (current-month snooze).
	 * Same as SDL clearAcknowledgementsBeforeSalaryCredit.
	 *
	 * @param int $prev_month
	 * @param int $prev_year
	 */
	public function clear_acknowledgements_salary_credited($user_uuid, $prev_month, $prev_year)
	{
		if (!$this->db->table_exists('timesheet_acknowledgements')) {
			return;
		}

		$salary_row = $this->get_salary_credited_row($prev_month, $prev_year);
		if (!$salary_row) {
			return;
		}

		$CI = & get_instance();
		$actor_uuid = $user_uuid;
		$current_user = isset($CI->load) ? $CI->load->get_var('current_user') : null;
		if (!empty($current_user['uuid'])) {
			$actor_uuid = $current_user['uuid'];
		}

		$this->db->where('user_uuid', $user_uuid);
		$this->db->where('is_delete', 0);

		if (!empty($salary_row->created_date)) {
			$this->db->where('created_date <=', $salary_row->created_date);
		} else {
			// Fallback: clear deadlines before current month start
			$this->db->where('acknowledge_until_date <', date('Y-m-01'));
		}

		$this->db->update('timesheet_acknowledgements', array(
			'is_delete' => 1,
			'updated_by' => $actor_uuid,
			'updated_date' => date('Y-m-d H:i:s'),
		));
	}

	/**
	 * Same as SDL OverlapTimeSheets::userHasPermission.
	 */
	public function user_has_overlap_permission($user_uuid, $permission_type)
	{
		if (!$user_uuid || !$permission_type || !$this->db->table_exists('overlap_timesheets')) {
			return false;
		}

		// New schema (SDL): permission_type enum rows
		if ($this->db->field_exists('permission_type', 'overlap_timesheets')) {
			return (bool) $this->db
				->from('overlap_timesheets')
				->where('user_uuid', $user_uuid)
				->where('permission_type', $permission_type)
				->where('is_delete', 0)
				->count_all_results();
		}

		// Legacy schema fallback
		if ($permission_type === 'monthly_entries_allow' && $this->db->field_exists('is_allow_monthly_entries', 'overlap_timesheets')) {
			return (bool) $this->db
				->from('overlap_timesheets')
				->where('user_uuid', $user_uuid)
				->where('is_delete', 0)
				->where('is_allow_monthly_entries', 1)
				->count_all_results();
		}

		if ($permission_type === 'overlap_entries_allow' && $this->db->field_exists('is_allow_multiple_entries', 'overlap_timesheets')) {
			return (bool) $this->db
				->from('overlap_timesheets')
				->where('user_uuid', $user_uuid)
				->where('is_delete', 0)
				->where('is_allow_multiple_entries', 1)
				->count_all_results();
		}

		// Legacy had no timelog_warning flag — treat as not granted.
		return false;
	}

	/**
	 * Same as SDL isAllowMonthlyHours.
	 */
	public function is_allow_monthly_hours($user_uuid)
	{
		$CI = & get_instance();
		if (isset($CI->auth) && method_exists($CI->auth, 'is_admin') && $CI->auth->is_admin()) {
			return true;
		}

		return $this->user_has_overlap_permission($user_uuid, 'monthly_entries_allow');
	}

	/**
	 * Same as SDL getSalaryCreditedRow.
	 * Matches month values stored as 8, "8", or "08".
	 */
	public function get_salary_credited_row($month, $year)
	{
		if (!$this->db->table_exists('salary_credited')) {
			return null;
		}

		$month = (int) $month;
		$year = (int) $year;
		$month_padded = str_pad((string) $month, 2, '0', STR_PAD_LEFT);

		return $this->db
			->from('salary_credited')
			->where('is_credited', 1)
			->where('year', $year)
			->group_start()
				->where('month', $month)
				->or_where('month', (string) $month)
				->or_where('month', $month_padded)
			->group_end()
			->order_by('credited_id', 'DESC')
			->limit(1)
			->get()
			->row();
	}

	/**
	 * Same as SDL isSalaryCreditedForMonth.
	 */
	public function is_salary_credited_for_month($month, $year)
	{
		return $this->get_salary_credited_row($month, $year) !== null;
	}

	/**
	 * Same as SDL resolveTimesheetWarningMonth.
	 * Previous month until its salary is credited; otherwise current month.
	 *
	 * @return array{month:int,year:int,ym:string,label:string,is_current:bool}
	 */
	public function resolve_timesheet_warning_month($today = null)
	{
		$today_ts = $today ? strtotime($today) : time();
		$current_month = (int) date('n', $today_ts);
		$current_year = (int) date('Y', $today_ts);

		$prev_ts = strtotime('first day of previous month', $today_ts);
		$prev_month = (int) date('n', $prev_ts);
		$prev_year = (int) date('Y', $prev_ts);

		if (!$this->is_salary_credited_for_month($prev_month, $prev_year)) {
			return array(
				'month' => $prev_month,
				'year' => $prev_year,
				'ym' => date('Y-m', $prev_ts),
				'label' => date('F Y', $prev_ts),
				'is_current' => false,
			);
		}

		return array(
			'month' => $current_month,
			'year' => $current_year,
			'ym' => date('Y-m', $today_ts),
			'label' => date('F Y', $today_ts),
			'is_current' => true,
		);
	}

	/**
	 * Same as SDL buildTimesheetLockStatus.
	 * After previous-month salary credited: soft-delete acks from that warning cycle.
	 * Keep acks created AFTER salary was generated. Current-month lock from day 25.
	 * If previous-month salary is still open, do not show the popup unless a
	 * previous-month completion date was already added.
	 *
	 * @param array|null $warning_month from resolve_timesheet_warning_month()
	 */
	public function build_timesheet_lock_status($user_uuid, $is_high_deviation, $warning_month = null, $uacc_id = null)
	{
		$today = date('Y-m-d');
		$day_of_month = (int) date('d');

		if ($warning_month === null) {
			$warning_month = $this->resolve_timesheet_warning_month($today);
		}

		if (!$this->user_has_overlap_permission($user_uuid, 'timelog_warning')) {
			return array(
				'is_timesheet_locked' => 0,
				'lock_message' => null,
				'acknowledge_until_date' => null,
			);
		}

		$prev_ts = strtotime('first day of previous month', strtotime($today));
		$prev_month = (int) date('n', $prev_ts);
		$prev_year = (int) date('Y', $prev_ts);
		$prev_salary_credited = $this->is_salary_credited_for_month($prev_month, $prev_year);

		// After previous-month salary credited: soft-delete acks from that warning cycle
		// (e.g. "finish by 3 Sep" set for Aug). Keep acks created AFTER salary was generated.
		if ($prev_salary_credited) {
			if ($day_of_month < 25) {
				$this->clear_acknowledgements_salary_credited($user_uuid, $prev_month, $prev_year);

				return array(
					'is_timesheet_locked' => 0,
					'lock_message' => null,
					'acknowledge_until_date' => null,
				);
			}
		}

		// Previous month salary is still open: check if previous month actually has a deviation.
		// If previous month has NO deviation (timesheet was completed), clear any old snooze deadline and do not lock.
		$previous_month_date_added = false;
		if (!$prev_salary_credited) {
			$prev_month_key = sprintf('%04d-%02d', $prev_year, $prev_month);
			$prev_logged_sec = $this->get_monthly_logged_seconds($user_uuid, $prev_month_key);
			$prev_office_sec = $uacc_id ? $this->get_monthly_office_seconds($uacc_id, $prev_month_key) : 0;
			$prev_diff_sec = abs($prev_logged_sec - $prev_office_sec);
			$allowed_pct = $this->get_max_deviation_percentage();
			$prev_allowed_sec = ($allowed_pct / 100) * $prev_office_sec;

			$prev_has_deviation = ($allowed_pct > 0 && $prev_diff_sec > $prev_allowed_sec);

			if (!$prev_has_deviation) {
				// Previous month has no deviation (completed) -> clear old snooze acknowledgement
				$this->clear_timesheet_acknowledgements($user_uuid);
				$previous_month_date_added = false;
				return array(
					'is_timesheet_locked' => 0,
					'lock_message' => null,
					'acknowledge_until_date' => null,
				);
			} else {
				$previous_month_date_added = $this->get_active_acknowledge_until_date($user_uuid) !== null;
				if (!$previous_month_date_added) {
					return array(
						'is_timesheet_locked' => 0,
						'lock_message' => null,
						'acknowledge_until_date' => null,
					);
				}
			}
		}

		if ($this->is_salary_credited_for_month($warning_month['month'], $warning_month['year'])) {
			$this->clear_timesheet_acknowledgements($user_uuid);

			return array(
				'is_timesheet_locked' => 0,
				'lock_message' => null,
				'acknowledge_until_date' => null,
			);
		}

		$is_current_month_warning = !empty($warning_month['is_current']);
		$acknowledge_until_date = $this->get_active_acknowledge_until_date($user_uuid);
		$hasActiveSnooze = $acknowledge_until_date !== null && $today <= $acknowledge_until_date;

		if (!$previous_month_date_added && (($is_current_month_warning && $day_of_month < 25) || !$is_high_deviation)) {
			if (!$is_high_deviation && !$hasActiveSnooze) {
				$this->clear_timesheet_acknowledgements($user_uuid);
			}

			return array(
				'is_timesheet_locked' => 0,
				'lock_message' => null,
				'acknowledge_until_date' => $hasActiveSnooze ? $acknowledge_until_date : null,
			);
		}

		$CI = & get_instance();
		$is_admin = (isset($CI->auth) && method_exists($CI->auth, 'is_admin') && $CI->auth->is_admin());

		if ($is_admin) {
			return array(
				'is_timesheet_locked' => 0,
				'lock_message' => null,
				'acknowledge_until_date' => $acknowledge_until_date,
			);
		}

		// Snoozed: today <= acknowledge_until_date → do not lock.
		if ($acknowledge_until_date !== null && $today <= $acknowledge_until_date) {
			return array(
				'is_timesheet_locked' => 0,
				'lock_message' => null,
				'acknowledge_until_date' => $acknowledge_until_date,
			);
		}

		return array(
			'is_timesheet_locked' => 1,
			'lock_message' => "Your time deviation for this month is above the allowed limit. Please review your monthly logs.",
			'acknowledge_until_date' => $acknowledge_until_date,
		);
	}

	/**
	 * Same as SDL getDayWiseTotals.
	 * Deviation message uses the current calendar month (same as Monthly Logs).
	 * Lock still uses warning month (prev until salary credited) + day-25 rule.
	 * If previous-month salary is still open, the popup is not shown unless a
	 * previous-month completion date was already added.
	 */
	public function get_day_wise_totals($uacc_id, $user_uuid)
	{
		$today = date('Y-m-d');
		$now_ts = time();

		// Today's logged hours (completed entries)
		$timesheet_seconds = 0;
		if ($this->db->table_exists('new_task_timesheets')) {
			$timesheets = $this->db
				->select('total_hours')
				->from('new_task_timesheets')
				->where('user_uuid', $user_uuid)
				->where('logged_date', $today)
				->where('end_hours IS NOT NULL', null, false)
				->where('is_delete', 0)
				->get()
				->result();
			foreach ($timesheets as $row) {
				$timesheet_seconds += $this->time_to_seconds($row->total_hours);
			}
		}

		// Today's punch hours from in/out (active entry counts until now)
		$in_out_records = $this->db
			->select('in_time, out_time')
			->from('in_out_time')
			->where('uacc_id', $uacc_id)
			->where('date', $today)
			->order_by('in_time', 'ASC')
			->get()
			->result();

		$punch_seconds = 0;
		foreach ($in_out_records as $record) {
			if (empty($record->in_time)) {
				continue;
			}
			$in_ts = strtotime($today . ' ' . $record->in_time);
			if (!$in_ts) {
				continue;
			}
			if (!empty($record->out_time)) {
				$out_ts = strtotime($today . ' ' . $record->out_time);
				if ($out_ts && $out_ts > $in_ts) {
					$punch_seconds += ($out_ts - $in_ts);
				}
			} else {
				$punch_seconds += max(0, $now_ts - $in_ts);
			}
		}

		// Deviation message uses current calendar month; lock uses warning month.
		$warning_month = $this->resolve_timesheet_warning_month($today);
		$current_month_key = date('Y-m', $now_ts);

		$total_monthly_logged_seconds = $this->get_monthly_logged_seconds($user_uuid, $current_month_key);
		$total_monthly_office_seconds = $this->get_monthly_office_seconds($uacc_id, $current_month_key);
		$monthly_diff_seconds = abs($total_monthly_logged_seconds - $total_monthly_office_seconds);

		$allowed_deviation_percentage = $this->get_max_deviation_percentage();
		$allowed_deviation_seconds = ($allowed_deviation_percentage / 100) * $total_monthly_office_seconds;

		$message = null;
		$is_high_deviation = false;
		$has_timelog_warning = $this->user_has_overlap_permission($user_uuid, 'timelog_warning');

		if (
			$has_timelog_warning
			&& $allowed_deviation_percentage > 0
			&& $monthly_diff_seconds > $allowed_deviation_seconds
		) {
			$message = 'Your time deviation for this month is above the allowed limit. Please review your monthly logs.';
			$is_high_deviation = true;
		}

		$lock_status = $this->build_timesheet_lock_status(
			$user_uuid,
			$is_high_deviation,
			$warning_month,
			$uacc_id
		);

		return array(
			'timesheet_hours' => $this->seconds_to_time($timesheet_seconds),
			'punch_hours' => $this->seconds_to_time($punch_seconds),
			'date' => $today,
			'deviation_message' => $message,
			'is_allow_monthly_hours' => (int) $this->is_allow_monthly_hours($user_uuid),
			'timelog_warning' => (int) $has_timelog_warning,
			'is_timesheet_locked' => (int) $lock_status['is_timesheet_locked'],
			'lock_message' => $lock_status['lock_message'],
			'acknowledge_until_date' => $lock_status['acknowledge_until_date'],
		);
	}

	public function acknowledge_timesheet_lock($user_uuid, $acknowledge_until_date, $actor_uuid = null)
	{
		if (!$this->db->table_exists('timesheet_acknowledgements')) {
			throw new Exception('timesheet_acknowledgements table not found.');
		}

		$now = date('Y-m-d H:i:s');
		$actor_uuid = $actor_uuid ?: $user_uuid;

		$this->db->where('user_uuid', $user_uuid);
		$this->db->where('is_delete', 0);
		$this->db->update('timesheet_acknowledgements', array(
			'is_delete' => 1,
			'updated_by' => $actor_uuid,
			'updated_date' => $now,
		));

		$this->db->insert('timesheet_acknowledgements', array(
			'user_uuid' => $user_uuid,
			'acknowledge_until_date' => $acknowledge_until_date,
			'created_by' => $actor_uuid,
			'created_date' => $now,
			'is_delete' => 0,
		));

		return array(
			'user_uuid' => $user_uuid,
			'acknowledge_until_date' => $acknowledge_until_date,
			'is_timesheet_locked' => 0,
			'message' => 'Timesheet lock acknowledged until ' . date('d M Y', strtotime($acknowledge_until_date)) . '.',
			'id' => $this->db->insert_id(),
		);
	}
}
