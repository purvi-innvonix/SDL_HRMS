<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_page_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_6";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
    }

	public function index($id = NULL, $startYear = NULL, $endYear = NULL) {
		$return_data = array();

		if (!empty($startYear) && !empty($endYear)) {

			// --- Step 1: Get user status FIRST (clean separate query) ---
			$this->db->select('t3.uacc_ext_join_status');
			$this->db->from('user_accounts t2');
			$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.is_admin', FALSE);

			if (isset($id) && !is_null($id)) {
				$this->db->where('t2.uacc_id', $id);
			}

			$status_query = $this->db->get(); 
			$user_statuses = $status_query->result_array();
			$statuses = array_unique(array_column($user_statuses, 'uacc_ext_join_status'));

			// --- Step 2: Build main query fresh ---
			$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email", "t3.uacc_ext_join_status", "t3.uacc_ext_join_date");
			$this->db->select($sql_select);
			$this->db->from('leave_details t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'inner');
			$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.is_admin', FALSE);
			$this->db->order_by('t2.first_name', 'asc');

			if (isset($id) && !is_null($id)) {
				$this->db->where('t1.leaq_id', $id);
			}

			// --- Step 3: Apply status-based conditions ---
			if (!empty($statuses)) {
				$this->db->group_start();

				foreach ($statuses as $status) {
					if ($status == 1) {
						$this->db->or_group_start();
						$this->db->where('t3.uacc_ext_join_status', 1);
						$this->db->where('t1.start_year', $startYear);
						$this->db->where('t1.end_year', $endYear);
						$this->db->where('t1.is_intern', 0);
						$this->db->where('t1.is_probation', 0);
						$this->db->group_end();

					} elseif ($status == 2) {
						$this->db->or_group_start();
						$this->db->where('t3.uacc_ext_join_status', 2);
						$this->db->where('t1.is_probation', 1);
						$this->db->where('t1.is_intern', 0);
						$this->db->group_end();

					} elseif ($status == 3) {
						$this->db->or_group_start();
						$this->db->where('t3.uacc_ext_join_status', 3);
						$this->db->where('t1.is_intern', 1);
						$this->db->where('t1.is_probation', 0);
						$this->db->group_end();
					}
				}

				$this->db->group_end();
			}

		} else {
			// --- No year filter: run plain query ---
			$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email", "t3.uacc_ext_join_status", "t3.uacc_ext_join_date");
			$this->db->select($sql_select);
			$this->db->from('leave_details t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'inner');
			$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->where('t2.is_admin', FALSE);
			$this->db->order_by('t2.first_name', 'asc');

			if (isset($id) && !is_null($id)) {
				$this->db->where('t1.leaq_id', $id);
			}
		}

		// --- Step 4: Execute and return ---
		$sql_query = $this->db->get();
		// echo $this->db->last_query();die;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}


		return $return_data;
	}

	/**
	 * Build the leave balance DataTables query (shared by list + count methods).
	 */
	private function _build_leave_balance_datatables_query($startYear = NULL, $endYear = NULL) {
		// Get user statuses for status-based filtering
		$this->db->select('t3.uacc_ext_join_status');
		$this->db->from('user_accounts t2');
		$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t2.is_admin', FALSE);
		$status_query = $this->db->get();
		$user_statuses = $status_query->result_array();
		$statuses = array_unique(array_column($user_statuses, 'uacc_ext_join_status'));

		// Main query
		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email", "t3.uacc_ext_join_status", "t3.uacc_ext_join_date");
		$this->db->select($sql_select);
		$this->db->from('leave_details t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t2.is_admin', FALSE);
		$this->db->order_by('t2.first_name', 'asc');

		if (!empty($startYear) && !empty($endYear)) {
			$this->db->where('t1.start_year', $startYear);
			$this->db->where('t1.end_year', $endYear);
		}

		// Apply status-based conditions
		if (!empty($statuses)) {
			$this->db->group_start();
			foreach ($statuses as $status) {
				if ($status == 1) {
					$this->db->or_group_start();
					$this->db->where('t3.uacc_ext_join_status', 1);
					$this->db->where('t1.is_intern', 0);
					$this->db->where('t1.is_probation', 0);
					$this->db->group_end();
				} elseif ($status == 2) {
					$this->db->or_group_start();
					$this->db->where('t3.uacc_ext_join_status', 2);
					$this->db->where('t1.is_probation', 1);
					$this->db->where('t1.is_intern', 0);
					$this->db->group_end();
				} elseif ($status == 3) {
					$this->db->or_group_start();
					$this->db->where('t3.uacc_ext_join_status', 3);
					$this->db->where('t1.is_intern', 1);
					$this->db->where('t1.is_probation', 0);
					$this->db->group_end();
				}
			}
			$this->db->group_end();
		}
	}

	public function get_datatables_leave_balance($startYear = NULL, $endYear = NULL) {
		$this->_build_leave_balance_datatables_query($startYear, $endYear);
		if (isset($_POST['length']) && intval($_POST['length']) != -1) {
			$this->db->limit(intval($_POST['length']), intval($_POST['start']));
		}
		return $this->db->get()->result_array();
	}

	public function count_filtered_leave_balance($startYear = NULL, $endYear = NULL) {
		$this->_build_leave_balance_datatables_query($startYear, $endYear);
		return $this->db->get()->num_rows();
	}

	public function count_all_leave_balance($startYear = NULL, $endYear = NULL) {
		$this->db->from('leave_details t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'inner');
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t2.is_admin', FALSE);
		if (!empty($startYear) && !empty($endYear)) {
			$this->db->where('t1.start_year', $startYear);
			$this->db->where('t1.end_year', $endYear);
		}
		return $this->db->count_all_results();
	}
	
	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('leave_details t1');
			$this->db->where("t1.id", $id);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function post(){ /** Insert Year based leaves in selected year */
		$is_success = FALSE;
		$req_year_temp = explode(" - ", $this->input->post("req_year", true));
		$req_year = $req_year_temp[0];

		$year_dt = new DateTime("01-01-" . $req_year);
		$current_user_id = $this->current_user["uacc_id"];
		
		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.uacc_username", "t1.uacc_email", "t2.uacc_ext_join_status", "t2.uacc_ext_confirmation_date");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.is_admin', FALSE);
		$user_list = $this->db->get()->result_array();

		if (isset($user_list) && !empty($user_list) && count($user_list) > 0) {
			$join_date = $year_dt->format("Y-m-d");
			$join_dt = new DateTime($join_date);
			$join_d = $join_dt->format("d");
			$join_m = $join_dt->format("m");
			$join_y = $join_dt->format("Y");
			$join_next_year_dt = new DateTime($join_date);
			$join_next_year_dt->add(new DateInterval('P1Y'));
			$join_next_d = $join_next_year_dt->format("d");
			$join_next_m = $join_next_year_dt->format("m");
			$join_next_y = $join_next_year_dt->format("Y");
			
			$curent_month = date("m", strtotime('m'));
			$passDate = "01";
			$currentDate = $join_y."-".$curent_month."-".$passDate; //Create Dynamic Date to pass helper
			$leaveData = getLeaveData1($currentDate); //pass dynamic date and fetch current month leaves

			$this->db->trans_begin();
			foreach ($user_list as $user_key => $user_value) {
				$uacc_id = $user_value["uacc_id"];
				
				if ($user_value["uacc_ext_join_status"] == 1) {
					$this->db->from('leave_details');
					$this->db->where('uacc_id', $uacc_id);
					$this->db->where('start_year', $join_y);
					$this->db->where('end_year', $join_next_y);
					
					if ($this->db->count_all_results() == 0) {
						$data = array(
							'uacc_id' => $uacc_id,
							'start_year' => $join_y,
							'end_year' => $join_next_y,
							'total_paid_leave' => $leaveData["paidLeave"],
							'total_sick_leave' => $leaveData["sickLeave"],
							'created_by' => $current_user_id,
							'updated_by' => $current_user_id,
							"created_date" => date("Y-m-d H:i:s"),
							"updated_date" => date("Y-m-d H:i:s"),
							"is_delete" => FALSE,
						);
						$this->db->insert('leave_details', $data);
					}
				}
			}
			// Generate working days for the selected year
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$is_success = false;
			} else {
				$this->db->trans_commit();
				$is_success = TRUE;
				/** Generate the month records for the all employees for PMS calculations */
				calculateWorkingDaysPerMonth($join_y, $join_next_y);
				//**Generate the TDS data for all active employees */
				GenerateTDSYear($join_y, $join_next_y , $user_list , NULL);
			}
		}
		return $is_success;
	}

	public function put($id = NULL, $reason = NULL){ /** Update Leave Data */
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
			$total_paid_leave = $this->input->post("total_paid_leave");
			$total_sick_leave = $this->input->post("total_sick_leave");
			$total_probation_leave = $this->input->post("total_probation_leave");
			$total_intern_leave = $this->input->post("total_intern_leave");

			/* Fetch the current (previous) leave balance before update */
			$this->db->select('uacc_id, start_year, end_year, total_paid_leave, total_sick_leave, total_probation_leave, total_intern_leave');
			$this->db->from('leave_details');
			$this->db->where('id', $id);
			$prev_row = $this->db->get()->row_array();

			$leave_data = array(
				"total_paid_leave" => $total_paid_leave,
				"total_sick_leave" => $total_sick_leave,
				"total_probation_leave" => $total_probation_leave,
				"total_intern_leave" => $total_intern_leave,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', $id);
			$this->db->update('leave_details', $leave_data);

			/* Insert audit rows ONLY for leave types where balance actually changed */
			if (!empty($prev_row)) {
				$audit_reason = (!empty($reason)) ? $reason : 'Balance updated';
				$audit_start_year = $prev_row['start_year'];
				$audit_end_year = $prev_row['end_year'];
				if (empty($audit_start_year) || empty($audit_end_year)) {
					$current_fy = getFinancialYear(date('m'), date('Y'));
					if (!empty($current_fy['start_year']) && !empty($current_fy['end_year'])) {
						$audit_start_year = $current_fy['start_year'];
						$audit_end_year = $current_fy['end_year'];
					}
				}
				$leave_types = array(
					2  => array('prev' => $prev_row['total_paid_leave'],      'new' => $total_paid_leave),
					1  => array('prev' => $prev_row['total_sick_leave'],      'new' => $total_sick_leave),
					3  => array('prev' => $prev_row['total_probation_leave'], 'new' => $total_probation_leave),
					10 => array('prev' => $prev_row['total_intern_leave'],    'new' => $total_intern_leave),
				);
				foreach ($leave_types as $leave_type_id => $balances) {
					/* Skip types that were never set on this row (NULL) — avoid fake 0→N audit history. */
					if ($balances['prev'] === NULL || $balances['prev'] === '') {
						continue;
					}
					$new_balance = $balances['new'];
					/* Skip if balance did not change */
					if ((float)$balances['prev'] === (float)$new_balance) {
						continue;
					}
					$audit_data = array(
						'uacc_id'               => $prev_row['uacc_id'],
						'start_year'            => $audit_start_year,
						'end_year'              => $audit_end_year,
						'reason'                => $audit_reason,
						'leave_type'            => $leave_type_id,
						'prev_leave_balance'    => $balances['prev'],
						'updated_leave_balance' => $new_balance,
						'created_by'            => $current_user_id,
						'created_at'            => date("Y-m-d H:i:s"),
					);
					$this->db->insert('leave_balance_audit', $audit_data);
				}
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	} /**End */

	public function get_audit_history($leave_detail_id = NULL) { /** Fetch audit history for a leave_details record */
		$return_data = array();
		if (empty($leave_detail_id)) {
			return $return_data;
		}
		/* Resolve uacc_id from leave_details */
		$this->db->select('uacc_id, start_year, end_year');
		$this->db->from('leave_details');
		$this->db->where('id', $leave_detail_id);
		$row = $this->db->get()->row_array();
		if (empty($row)) {
			return $return_data;
		}
		$history_start_year = $row['start_year'];
		$history_end_year = $row['end_year'];
		if (empty($history_start_year) || empty($history_end_year)) {
			$current_fy = getFinancialYear(date('m'), date('Y'));
			if (!empty($current_fy['start_year']) && !empty($current_fy['end_year'])) {
				$history_start_year = $current_fy['start_year'];
				$history_end_year = $current_fy['end_year'];
			}
		}
		$this->db->select('lba.*, CONCAT(ua.first_name, " ", ua.last_name) AS updated_by_name, CONCAT(target_ua.first_name, " ", target_ua.last_name) AS target_user_name');
		$this->db->from('leave_balance_audit lba');
		$this->db->join('user_accounts ua', 'ua.uacc_id = lba.created_by', 'left');
		$this->db->join('user_accounts target_ua', 'target_ua.uacc_id = lba.uacc_id', 'left');
		$this->db->where('lba.uacc_id', $row['uacc_id']);
		$this->db->where('lba.start_year', $history_start_year);
		$this->db->where('lba.end_year', $history_end_year);
		$this->db->order_by('lba.created_at', 'DESC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$return_data = $query->result_array();
		}
		return $return_data;
	} /** End */

}