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

	public function get_all_tds_user_detail($id = NULL, $startYear = NULL, $endYear = NULL) {
		$return_data = array();
	
		// 1. Get TDS records
		$sql_select = array("t1.*", "t2.first_name", "t2.last_name");
		$this->db->select($sql_select);
		$this->db->from("tds_deduction t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t1.deleted_by', NULL);
		$this->db->where('t1.is_delete', 0);
		
	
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
	
		if (!empty($id)) {
			$this->db->where('t1.uacc_id', $id);
		}
	
		$query= $this->db->get();
		if($query->num_rows() > 0){
			$tds_result = $query->result_array();
		}
	
		if (empty($tds_result)) return [];
	
		// 2. Get salary credited status
		$user_ids = array_unique(array_column($tds_result, 'uacc_id'));
	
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
	  
		// 3. Build lookup: "year_month" => true
		$salary_lookup = [];
		foreach ($salary_result as $s) {
			if (!empty($s['is_credited'])) {
				$key =  intval($s['year']) . '_' . intval($s['month']);
				$salary_lookup[$key] = true;
			}
		}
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

		// 3. Build lookup: "year_month" => true if locked
		$locked_lookup = [];
		foreach ($tds_locked_result as $s) {
			$key = intval($s['tds_year']) . '_' . intval($s['tds_month']);
			$locked_lookup[$key] = true;
		}

	
		// 4. Group & build final array
		$grouped = [];
		foreach ($tds_result as $row) {
			$uacc_id = $row['uacc_id'];
			$year = intval($row['tds_year_id']);
			$month = intval($row['tds_month_id']);
			$key = $year . '_' . $month;
			
			if (!isset($grouped[$uacc_id])) {
				$grouped[$uacc_id] = [
					'uacc_id' => $uacc_id,
					'first_name' => $row['first_name'],
					'last_name' => $row['last_name'],
					'monthly_data' => array_fill(4, 3, [])
				];
			}
	
			$row['is_editable'] = isset($salary_lookup[$key]) ? false : true;
			$row['is_locked'] = isset($locked_lookup[$key]) ? true : false;
	
			$grouped[$uacc_id]['monthly_data'][$month][] = $row;
		}
	
		$return_data = array_values($grouped);
		usort($return_data, function($a, $b) {
			$nameA = strtolower($a['first_name'] . ' ' . $a['last_name']);
			$nameB = strtolower($b['first_name'] . ' ' . $b['last_name']);
			return strcmp($nameA, $nameB);
		});
		return $return_data;
	}
	
	
	public function update_amount($uacc_id = NULL, $editid = NULL, $amount = NULL, $startYear = NULL, $endYear = NULL, $editableData = NULL) {
		
		$return_value = FALSE;
		$this->db->trans_begin();
	
		if (empty($editid)) {
		
			// Loop through editableData array
			if (!empty($editableData) && is_array($editableData)) {
			
				foreach ($editableData as $data) {
								
					if (isset($data['editable']) && $data['editable'] === "true" && isset($data['data_id'])) {
						$data_id = $data['data_id'];
	
						// Make sure this record is within the financial year range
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
	
						$res = $this->db->update('tds_deduction', ['tds_amount' => $amount]);
	
						if (!$res) {
							break; // stop the loop if any update fails
						}
					}
				}
			} else {
				$res = false;
			}
		} else {
			$this->db->set('tds_amount', $amount);
			$this->db->set('is_updated', 1);
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('id', $editid);
			$res = $this->db->update('tds_deduction');
		}
		
	
		// Transaction finalization
		if ($this->db->trans_status() === FALSE || !$res) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message("TDS has been Updated successfully.");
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