<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Generate_tds_m extends CI_Model {


	// var $table = 'payment_sheet_details';
	// var $column_order = array('s3_bucket_path','', 'beneficiary_name', '' , 'payment_date' ,'' , 'status');
	// var $column_search = array('s3_bucket_path', 'beneficiary_name', 'payment_date');
	// var $order = array('created_at' => 'desc'); 


	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_10";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_10"];
		$this->child = $this->cnt["childs"];
	}

	/**
	 * user_stage: 1 = Active (uacc_active = 1), 0 = Inactive (uacc_active = 0).
	 * user_suspend: 0 = Unblock (uacc_suspend = 0), 1 = Block (uacc_suspend = 1 or never set).
	 */
	private function apply_user_listing_filters($alias, $user_stage = NULL, $user_suspend = NULL)
	{
		if ((string) $user_stage === '0') {
			$this->db->where($alias . '.uacc_active', 0);
		} else {
			$this->db->where($alias . '.uacc_active', 1);
		}

		if ((string) $user_suspend === '1') {
			$this->db->group_start();
			$this->db->where($alias . '.uacc_suspend', 1);
			$this->db->or_where($alias . '.uacc_suspend', NULL);
			$this->db->group_end();
		} else {
			$this->db->where($alias . '.uacc_suspend', 0);
		}
	}

	/* SQL condition for the months of a financial year (April to March). */
	private function financial_year_sql($startYear, $endYear, $alias = '')
	{
		return "((" . $alias . "tds_year_id = " . (int) $startYear . " AND " . $alias . "tds_month_id >= 4) OR ("
			. $alias . "tds_year_id = " . (int) $endYear . " AND " . $alias . "tds_month_id <= 3))";
	}

	/* FROM/WHERE for employees matching the filters who have TDS in the financial year. */
	private function listing_users_query($id = NULL, $user_stage = NULL, $user_suspend = NULL, $startYear = NULL, $endYear = NULL)
	{
		$this->db->from('user_accounts t1');
		$year_sql = (!empty($startYear) && !empty($endYear)) ? ' AND ' . $this->financial_year_sql($startYear, $endYear) : '';
		$this->db->where('t1.uacc_id IN (SELECT uacc_id FROM tds_deduction WHERE deleted_by IS NULL AND is_delete = 0' . $year_sql . ')', NULL, FALSE);
		$this->db->where('EXISTS (SELECT 1 FROM user_accounts_extrainfo t2 WHERE t2.uacc_id = t1.uacc_id)', NULL, FALSE);
		$this->apply_user_listing_filters('t1', $user_stage, $user_suspend);

		$current_user_id = $this->auth->get_user_id();
		if (!empty($current_user_id)) {
			$this->db->where('t1.uacc_id <>', $current_user_id);
		}

		if (!empty($id)) {
			if (is_array($id)) {
				$this->db->where_in('t1.uacc_id', $id);
			} else {
				$this->db->where('t1.uacc_id', $id);
			}
		}
	}

	/**
	 * Employees who match the listing filters and have TDS for the selected financial year.
	 */
	private function get_listing_users($id = NULL, $user_stage = NULL, $user_suspend = NULL, $startYear = NULL, $endYear = NULL, $limit = NULL, $offset = 0)
	{
		$this->db->select(array('t1.uacc_id', 't1.first_name', 't1.last_name'));
		$this->listing_users_query($id, $user_stage, $user_suspend, $startYear, $endYear);
		$this->db->order_by('t1.first_name', 'asc');
		$this->db->order_by('t1.last_name', 'asc');
		$this->db->order_by('t1.uacc_id', 'asc');
		if ($limit) {
			$this->db->limit($limit, $offset);
		}
		return $this->db->get()->result_array();
	}

	public function count_listing_users($id = NULL, $startYear = NULL, $endYear = NULL, $user_stage = NULL, $user_suspend = NULL)
	{
		$this->listing_users_query($id, $user_stage, $user_suspend, $startYear, $endYear);
		return $this->db->count_all_results();
	}

	/**
	 * TDS per month (April..March) summed over every employee matching the
	 * filters, so the "Overall Monthly Total" row is not limited to one page.
	 */
	public function get_tds_month_totals($id = NULL, $startYear = NULL, $endYear = NULL, $user_stage = NULL, $user_suspend = NULL)
	{
		$totals = array_fill_keys(array(4, 5, 6, 7, 8, 9, 10, 11, 12, 1, 2, 3), 0);
		if (empty($startYear) || empty($endYear)) {
			return $totals;
		}
		$this->db->select('t1.uacc_id');
		$this->listing_users_query($id, $user_stage, $user_suspend, $startYear, $endYear);
		$users_sql = $this->db->get_compiled_select();

		$query = $this->db->query('SELECT tds_month_id, SUM(tds_amount) AS total FROM tds_deduction
			WHERE deleted_by IS NULL AND is_delete = 0 AND ' . $this->financial_year_sql($startYear, $endYear) . '
			AND uacc_id IN (' . $users_sql . ') GROUP BY tds_month_id');
		foreach ($query->result_array() as $row) {
			$totals[(int) $row['tds_month_id']] = (float) $row['total'];
		}
		return $totals;
	}

	public function get_tds_employee_list($user_stage = NULL, $user_suspend = NULL, $startYear = NULL, $endYear = NULL)
	{
		return $this->get_listing_users(NULL, $user_stage, $user_suspend, $startYear, $endYear);
	}

	public function get_all_tds_user_detail($id = NULL, $startYear = NULL, $endYear = NULL, $user_stage = NULL, $user_suspend = NULL, $limit = NULL, $offset = 0) {
		$users = $this->get_listing_users($id, $user_stage, $user_suspend, $startYear, $endYear, $limit, $offset);
		if (empty($users)) {
			return array();
		}

		$user_ids = array_column($users, 'uacc_id');
		$tds_result = array();
		$this->db->select('t1.*');
		$this->db->from('tds_deduction t1');
		$this->db->where('t1.deleted_by', NULL);
		$this->db->where('t1.is_delete', 0);
		$this->db->where_in('t1.uacc_id', $user_ids);

		if (!empty($startYear) && !empty($endYear)) {
			$this->db->group_start();
				$this->db->group_start();
					$this->db->where('t1.tds_year_id', $startYear);
					$this->db->where('t1.tds_month_id >=', 4);
				$this->db->group_end();
				$this->db->or_group_start();
					$this->db->where('t1.tds_year_id', $endYear);
					$this->db->where('t1.tds_month_id <=', 3);
				$this->db->group_end();
			$this->db->group_end();
		}

		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$tds_result = $query->result_array();
		}

		$tds_by_user_month = array();
		foreach ($tds_result as $row) {
			$tds_by_user_month[$row['uacc_id']][intval($row['tds_month_id'])] = $row;
		}

		$salary_result = array();
		$this->db->select('month, year, is_credited');
		$this->db->from('salary_credited');

		if (!empty($startYear) && !empty($endYear)) {
			$this->db->group_start();
				$this->db->group_start();
					$this->db->where('year', $startYear);
					$this->db->where('month >=', 4);
				$this->db->group_end();
				$this->db->or_group_start();
					$this->db->where('year', $endYear);
					$this->db->where('month <=', 3);
				$this->db->group_end();
			$this->db->group_end();
		}
	     
		$query_salary = $this->db->get();
		if($query_salary->num_rows() > 0) {
			$salary_result = $query_salary->result_array();
		}

		$salary_lookup = array();
		foreach ($salary_result as $s) {
			if (!empty($s['is_credited'])) {
				$key =  intval($s['year']) . '_' . intval($s['month']);
				$salary_lookup[$key] = true;
			}
		}

		$tds_locked_result = array();
		$this->db->select('tds_month, tds_year');
		$this->db->from('tds_locked');

		if (!empty($startYear) && !empty($endYear)) {
			$this->db->group_start();
				$this->db->group_start();
					$this->db->where('tds_year', $startYear);
					$this->db->where('tds_month >=', 4);
				$this->db->group_end();
				$this->db->or_group_start();
					$this->db->where('tds_year', $endYear);
					$this->db->where('tds_month <=', 3);
				$this->db->group_end();
			$this->db->group_end();
		}

		$query_tds = $this->db->get();
		if($query_tds->num_rows() > 0){
			$tds_locked_result = $query_tds->result_array();
		}

		$locked_lookup = array();
		foreach ($tds_locked_result as $s) {
			$key = intval($s['tds_year']) . '_' . intval($s['tds_month']);
			$locked_lookup[$key] = true;
		}

		$fy_months = array();
		if (!empty($startYear) && !empty($endYear)) {
			for ($month = 4; $month <= 12; $month++) {
				$fy_months[] = array('month' => $month, 'year' => intval($startYear));
			}
			for ($month = 1; $month <= 3; $month++) {
				$fy_months[] = array('month' => $month, 'year' => intval($endYear));
			}
		}

		$return_data = array();
		foreach ($users as $user) {
			$uacc_id = $user['uacc_id'];
			if (!isset($tds_by_user_month[$uacc_id])) {
				continue;
			}
			$monthly_data = array();

			foreach ($fy_months as $slot) {
				$month = $slot['month'];
				$year = $slot['year'];
				$key = $year . '_' . $month;

				if (isset($tds_by_user_month[$uacc_id][$month])) {
					$row = $tds_by_user_month[$uacc_id][$month];
				} else {
					$row = array(
						'id' => '',
						'uacc_id' => $uacc_id,
						'tds_amount' => 0,
						'tds_month_id' => $month,
						'tds_year_id' => $year,
						'is_updated' => 0,
					);
				}

				$row['is_editable'] = isset($salary_lookup[$key]) ? false : true;
				$row['is_locked'] = isset($locked_lookup[$key]) ? true : false;
				$monthly_data[$month] = array($row);
			}

			$return_data[] = array(
				'uacc_id' => $uacc_id,
				'first_name' => $user['first_name'],
				'last_name' => $user['last_name'],
				'monthly_data' => $monthly_data,
			);
		}

		return $return_data;
	}
		
	// public function update_amount($uacc_id = NULL, $editid = NULL, $amount = NULL, $startYear = NULL, $endYear = NULL, $editableData = NULL) {
		
	// 	$return_value = FALSE;
	// 	$this->db->trans_begin();
		
	// 	if (empty($editid)) {
		
	// 		// Loop through editableData array
	// 		if (!empty($editableData) && is_array($editableData)) {
			
	// 			foreach ($editableData as $data) {
								
	// 				if (isset($data['editable']) && $data['editable'] === "true" && isset($data['data_id'])) {
	// 					$data_id = $data['data_id'];
	
	// 					// Make sure this record is within the financial year range
	// 					$this->db->group_start();
	// 						$this->db->group_start(); // Start year: April to Dec
	// 							$this->db->where('tds_year_id', $startYear);
	// 							$this->db->where('tds_month_id >=', 4);
	// 						$this->db->group_end();
					
	// 						$this->db->or_group_start(); // End year: Jan to March
	// 							$this->db->where('tds_year_id', $endYear);
	// 							$this->db->where('tds_month_id <=', 3);
	// 						$this->db->group_end();
	// 					$this->db->group_end();
	
	// 					$this->db->where('uacc_id', $uacc_id);
	// 					$this->db->where('id', $data_id);
	
	// 					$res = $this->db->update('tds_deduction', ['tds_amount' => $amount]);
	
	// 					if (!$res) {
	// 						break; // stop the loop if any update fails
	// 					}
	// 				}
	// 			}
	// 		} else {
	// 			$res = false;
	// 		}
	// 	} else {
	// 		$this->db->set('tds_amount', $amount);
	// 		$this->db->set('is_updated', 1);
	// 		$this->db->where('uacc_id', $uacc_id);
	// 		$this->db->where('id', $editid);
	// 		$res = $this->db->update('tds_deduction');
	// 	}
		
	// 	// Transaction finalization
	// 	if ($this->db->trans_status() === FALSE || !$res) {
	// 		$this->db->trans_rollback();
	// 		$return_value = FALSE;
	// 		$this->auth->set_error_message("Something went wrong");
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 		$this->auth->set_status_message("TDS has been Updated successfully.");
	// 	}
	
	// 	return $return_value;
	// }

	public function update_amount($uacc_id = NULL, $editid = NULL, $amount = NULL, $startYear = NULL, $endYear = NULL, $editableData = NULL) {

	$is_admin = $this->auth->is_admin();
	$user_id= $this->current_user['uacc_id'];
    $return_value = FALSE;
    $this->db->trans_begin();

    // --- Salary credited lookup ---
    $this->db->select('month, year, is_credited');
    $this->db->from('salary_credited');

    if (!empty($startYear) && !empty($endYear)) {
        $this->db->group_start();
            $this->db->group_start();
                $this->db->where('year', $startYear);
                $this->db->where('month >=', 4);
            $this->db->group_end();
            $this->db->or_group_start();
                $this->db->where('year', $endYear);
                $this->db->where('month <=', 3);
            $this->db->group_end();
        $this->db->group_end();
    }

    $query_salary = $this->db->get();
    $salary_result = [];
    if ($query_salary->num_rows() > 0) {
        $salary_result = $query_salary->result_array();
    }

    // Build lookup: "year_month" => true (credited)
    $salary_lookup = [];
    foreach ($salary_result as $s) {
        if (!empty($s['is_credited'])) {
            $key = intval($s['year']) . '_' . intval($s['month']);
            $salary_lookup[$key] = true;
        }
    }

    // --- TDS locked lookup ---
    $this->db->select('tds_month, tds_year');
    $this->db->from('tds_locked');

    if (!empty($startYear) && !empty($endYear)) {
        $this->db->group_start();
            $this->db->group_start();
                $this->db->where('tds_year', $startYear);
                $this->db->where('tds_month >=', 4);
            $this->db->group_end();
            $this->db->or_group_start();
                $this->db->where('tds_year', $endYear);
                $this->db->where('tds_month <=', 3);
            $this->db->group_end();
        $this->db->group_end();
    }

    $query_tds = $this->db->get();
    $tds_locked_result = [];
    if ($query_tds->num_rows() > 0) {
        $tds_locked_result = $query_tds->result_array();
    }

    // Build lookup: "year_month" => true (locked)
    $locked_lookup = [];
    foreach ($tds_locked_result as $s) {
        $key = intval($s['tds_year']) . '_' . intval($s['tds_month']);
        $locked_lookup[$key] = true;
    }

    // --- Main update logic ---
    // $res will be set true when at least one update succeeds.
    $res = false;
    $updated_count = 0;
    $skipped_count = 0;

    if (empty($editid)) {

        // Loop through editableData array
        if (!empty($editableData) && is_array($editableData)) {
            foreach ($editableData as $data) {
                // require data_id; accept boolean or string true for editable
                if (!empty($data['data_id']) && ($data['editable'] === true || $data['editable'] === "true")) {
                    $data_id = $data['data_id'];

                    // Fetch the canonical tds_deduction row from DB (server-side authoritative)
                    $row = $this->db->get_where('tds_deduction', [
                        'id' => $data_id,
                        'uacc_id' => $uacc_id
                    ])->row_array();

                    if (empty($row)) {
                        // record not found — skip and count as skipped
                        $skipped_count++;
                        continue;
                    }

                    $year_id = isset($row['tds_year_id']) ? intval($row['tds_year_id']) : 0;
                    $month_id = isset($row['tds_month_id']) ? intval($row['tds_month_id']) : 0;
                    $key = $year_id . '_' . $month_id;

                    // Server-side check: skip if salary credited or TDS locked
                    if (isset($salary_lookup[$key])) {
                        $skipped_count++;
                        continue;
                    }
					if(!$is_admin) {
						if (isset($locked_lookup[$key]) ) {
						// TDS locked → block for non-admins
						$skipped_count++;
						continue;
					}
					}

                    // Additional financial-year safety check (same as before)
                    $this->db->group_start();
                        $this->db->group_start(); // Start year: April to Dec
                            $this->db->where('tds_year_id', $startYear);
                            $this->db->where('tds_month_id >=', 4);
                        $this->db->group_end();

                        $this->db->or_group_start(); // End year: Jan to March
                            $this->db->where('tds_year_id', $endYear);
                            $this->db->where('tds_month_id <=', 3);
                        $this->db->group_end();
                    $this->db->group_end();

                    $this->db->where('uacc_id', $uacc_id);
                    $this->db->where('id', $data_id);

                    $update_data = [
                        'tds_amount' => $amount,
                        'is_updated' => 1
                    ];

                    $update_res = $this->db->update('tds_deduction', $update_data);

                    if ($update_res === FALSE) {
                        // permanent failure → break and rollback
                        $res = false;
                        break;
                    } else {
                        // at least one success
                        $updated_count++;
                        $res = true;
                    }
                }
            }
        } else {
            $res = false; // no data to update
        }
    } else {
        // Single record update path (editid provided)
        // First fetch canonical record
        $row = $this->db->get_where('tds_deduction', [
            'id' => $editid,
            'uacc_id' => $uacc_id
        ])->row_array();

        if (empty($row)) {
            $res = false;
        } else {
            $year_id = isset($row['tds_year_id']) ? intval($row['tds_year_id']) : 0;
            $month_id = isset($row['tds_month_id']) ? intval($row['tds_month_id']) : 0;
            $key = $year_id . '_' . $month_id;

            // Server-side check: block update if salary credited or TDS locked
           	if (isset($salary_lookup[$key])) {
				// Salary credited → always block
				$res = false;
				$skipped_count++;
			} elseif (isset($locked_lookup[$key]) && !$is_admin) {
				// TDS locked → block only for non-admins
				$res = false;
				$skipped_count++;
			}else {
                // allowed — perform update
                $this->db->set('tds_amount', $amount);
                $this->db->set('is_updated', 1);
                $this->db->where('uacc_id', $uacc_id);
                $this->db->where('id', $editid);
                $update_res = $this->db->update('tds_deduction');

                if ($update_res === FALSE) {
                    $res = false;
                } else {
                    $res = true;
                    $updated_count++;
                }
            }
        }
    }

    // Transaction finalization
    if ($this->db->trans_status() === FALSE || !$res) {
        $this->db->trans_rollback();
        $return_value = FALSE;

        // Give a clearer message if nothing was updated due to locks/credited
        if ($updated_count === 0 && $skipped_count > 0) {
            $this->auth->set_error_message("No updates applied — records are salary-credited or TDS-locked.");
        } else {
            $this->auth->set_error_message("Something went wrong while updating TDS.");
        }
    } else {
        $this->db->trans_commit();
        $return_value = TRUE;

        if ($updated_count > 0 && $skipped_count > 0) {
            $this->auth->set_status_message("TDS updated for {$updated_count} record(s). Skipped {$skipped_count} locked/credited record(s).");
        } elseif ($updated_count > 0) {
            $this->auth->set_status_message("TDS has been Updated successfully.");
        } else {
            // Should not normally reach here because $res would be false if nothing updated.
            $this->auth->set_status_message("No records needed update.");
        }
    }

    return $return_value;
}

	
	public function lock_tds($year, $month) {
		if (!empty($year) && !empty($month)) {

			//  Check if already locked
			$this->db->where('tds_year', $year);
			$this->db->where('tds_month', $month);
			$query = $this->db->get('tds_locked');

			if ($query->num_rows() > 0) {
				// Already exists → return special flag
				return "already_locked";
			}

			// Begin transaction only if not exists
			$this->db->trans_begin();

			$this->db->set('tds_year', $year);
			$this->db->set('tds_month', $month);
			$this->db->insert('tds_locked');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE; // generic DB error
			} else {
				$this->db->trans_commit();
				return TRUE; // success
			}
		}

		return FALSE; // invalid params
	}

	
	

}