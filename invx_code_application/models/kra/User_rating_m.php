<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class User_rating_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_20_3";
		$this->cnt = $this->cnt_settings["cnt_20"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();
	}

	public function index($id = NULL) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->current_user['uacc_id'];
		if (!$is_admin) {
			$users = get_report_to_uacc($current_user_id);
			$users_ids = array_column($users, 'uacc_id');
			array_push($users_ids, $current_user_id);
		}

		$sql_select = array("t1.*", "t2.sheet_title", "t3.first_name", "t3.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.user_kra_id', $id);
		}
		if (!$is_admin) {
			$this->db->where_in('t1.uacc_id', $users_ids);
		}
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	var $user_rating_dt_column_search = array(
		't1.user_kra_id',
		't2.sheet_title',
		't3.first_name',
		't3.last_name',
		't1.month_year',
	);

	private function _get_datatables_query_user_rating() {
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->current_user['uacc_id'];
		if (!$is_admin) {
			$users = get_report_to_uacc($current_user_id);
			$users_ids = array_column($users, 'uacc_id');
			array_push($users_ids, $current_user_id);
			$this->db->where_in('t1.uacc_id', $users_ids);
		}

		$this->db->select("t1.*, t2.sheet_title, t3.first_name, t3.last_name", FALSE);
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);

		/* Global search */
		$search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
		if (!empty($search)) {
			$this->db->group_start();
			$first = TRUE;
			foreach ($this->user_rating_dt_column_search as $item) {
				if ($first) {
					$this->db->like($item, $search);
					$first = FALSE;
				} else {
					$this->db->or_like($item, $search);
				}
			}
			$this->db->group_end();
		}

		/* Ordering */
		$order_col = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
		$order_dir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
		$order_columns = array('t1.user_kra_id', 't2.sheet_title', 't1.till_user_date', 't1.till_manager_date', 't1.month_year', 't1.created_date');
		$order_column = isset($order_columns[$order_col]) ? $order_columns[$order_col] : 't1.created_date';
		$this->db->order_by($order_column, $order_dir);
	}

	public function get_datatables_user_rating() {
		$this->_get_datatables_query_user_rating();
		if (isset($_POST['length']) && intval($_POST['length']) != -1) {
			$this->db->limit(intval($_POST['length']), intval($_POST['start']));
		}
		return $this->db->get()->result_array();
	}

	public function count_filtered_user_rating() {
		$this->_get_datatables_query_user_rating();
		return $this->db->get()->num_rows();
	}

	public function count_user_rating() {
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->current_user['uacc_id'];
		if (!$is_admin) {
			$users = get_report_to_uacc($current_user_id);
			$users_ids = array_column($users, 'uacc_id');
			array_push($users_ids, $current_user_id);
			$this->db->where_in('t1.uacc_id', $users_ids);
		}
		$this->db->select("t1.user_kra_id", FALSE);
		$this->db->from('user_kra t1');
		$this->db->join('kra_master t2', 't1.fk_kra_sheet_id = t2.kra_sheet_id', "left");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "left");
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		return $this->db->get()->num_rows();
	}


	public function user_kra_rating($user_kra_id = NULL, $kra_sheet_id = NULL) {
		$rating_value = null;
		$is_success = $your_rating = $senior_rating = false;
		$this->db->trans_begin();
		$old_user_kra_rating = $user_kra_rating_list = $user_kra_rating_result = array();
		$old_user_kra_rating = get_user_kra_rating($user_kra_id);

		if (isset($_POST['your_rating']) && $_POST['your_rating']) {
			$rating_value = $_POST['your_rating'];
			$your_rating = true;
		}
		if (isset($_POST['senior_rating']) && $_POST['senior_rating']) {
			$rating_value = $_POST['senior_rating'];
			$senior_rating = true;
		}

		if (isset($_POST['senior_rating']) && $_POST['senior_rating'] && !count($old_user_kra_rating)) {
			$this->auth->set_error_message("You can not rating before junior rating");
			return false;
		}
		if (count($old_user_kra_rating)) {
			foreach ($old_user_kra_rating as $value) {
				$user_kra_rating_list[$value['fk_kra_content_id']] = $value['user_kra_rating_id'];
			}
		}
		$old_user_kra_rating = array_diff_key($rating_value, $user_kra_rating_list);

		$kra_sheet_weightage_details = get_kra_sheet_weightage_details($kra_sheet_id);

		foreach ($kra_sheet_weightage_details as $key => $contents) {
			$total_content = count($contents["contents"]);
			if (isset($contents["contents"]) && !empty($contents["contents"]) && count($contents["contents"]) > 0) {
				foreach ($contents["contents"] as $key => $value) {
					$your_avg_rating = $senior_avg_rating = null;

					if ($your_rating) {
						$your_rating_value = $rating_value[$value['kra_content_id']];
						$your_rating_value = ($your_rating_value < 1 ? 1 : $your_rating_value);
						$your_rating_value = ($your_rating_value > 5 ? 5 : $your_rating_value);
						//$your_avg_rating = ((($your_rating_value * 100 / 5) * $value['weightage_allotment'] / 100) * $contents['weightage'] / 100);
						$your_avg_rating = ($contents['weightage'] / 100) * (($value['weightage_allotment'] / 100) * $your_rating_value);
						$temp_insert_data = array("fk_user_kra_id" => $user_kra_id, 'fk_kra_content_id' => $value['kra_content_id'], "your_rating" => $your_rating_value, 'your_avg_rating' => $your_avg_rating);

					} elseif ($senior_rating) {
						$senior_rating_value = $rating_value[$value['kra_content_id']];
						$senior_rating_value = ($senior_rating_value < 1 ? 1 : $senior_rating_value);
						$senior_rating_value = ($senior_rating_value > 5 ? 5 : $senior_rating_value);
						//$senior_avg_rating = ((($senior_rating_value * 100 / 5) * $value['weightage_allotment'] / 100) * $contents['weightage'] / 100);
						$senior_avg_rating = ($contents['weightage'] / 100) * (($value['weightage_allotment'] / 100) * $senior_rating_value);
						$temp_insert_data = array("fk_user_kra_id" => $user_kra_id, 'fk_kra_content_id' => $value['kra_content_id'], 'senior_rating' => $senior_rating_value, 'senior_avg_rating' => $senior_avg_rating);
					}

					if (array_key_exists($value['kra_content_id'], $old_user_kra_rating)) {
						$this->db->insert('user_kra_rating', $temp_insert_data);
					} else {
						$this->db->where('user_kra_rating_id', $user_kra_rating_list[$value['kra_content_id']]);
						$this->db->update('user_kra_rating', $temp_insert_data);
					}
				}
			}
		}
		if ($senior_rating) {
			$updated_date = ['status' => true];
			$this->db->where('user_kra_id', $user_kra_id);
			$this->db->update('user_kra', $updated_date);
		}

		if ($this->db->trans_status() === FALSE) {
			$this->flexi_auth->set_error_message("Server encounter an error in user rating", 'public', FALSE);
			$this->db->trans_rollback();
		} else {
			$is_success = TRUE;
			$this->db->trans_commit();
		}
		return $is_success;
	}

	public function post_put_attendance() {
		$is_success = false;
		$msg = "";
		$this->db->trans_begin();
		$attendance_type = $_POST['attendance_type'];
		$date = $_POST['attenance_date'];
		$attendance_list = array();
		$late_arrivals = $_POST['late_arrivals']; // 31-03-18

		$attendance_type_list = $this->config->item('attendance_type');
		$attendance_data = $this->db->select('user_id,attd_id')
			->from('attendance_master')
			->where('date', $date)
			->get()->result_array();

		if (count($attendance_data)) {
			foreach ($attendance_data as $value) {
				$attendance_list[$value['user_id']] = $value['attd_id'];
			}
		}
		$attendance_result = array_diff_key($attendance_type, $attendance_list);

		foreach ($attendance_type as $key => $value) {
			$present_days = null;
			$status = null;
			if (isset($value) && !empty($value)) {
				$found_key = array_search($value, array_column($attendance_type_list, 'key'));
				$present_days = $attendance_type_list[$found_key]['value'];
				$status = $attendance_type_list[$found_key]['key'];
			}
			// 31-03-18
			$latearrivals = 0;
			if (!empty($late_arrivals) && array_key_exists($key, $late_arrivals)) {
				$latearrivals = 1;
			}
			$temp_insert_data = array("user_id" => $key, 'date' => $date, "status" => $status, 'present_days' => $present_days, 'late_arrivals' => $latearrivals, 'created_date' => date('Y-m-d H:i:s'), 'updated_date' => date('Y-m-d H:i:s'));

			if (array_key_exists($key, $attendance_result)) {
				$this->db->insert('attendance_master', $temp_insert_data);
			} else {
				if (array_key_exists('created_date', $temp_insert_data)) {
					unset($temp_insert_data['created_date']);
				}
				$this->db->where('attd_id', $attendance_list[$key]);
				$this->db->update('attendance_master', $temp_insert_data);
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->flexi_auth->set_error_message("Server encounter an error in attendance", 'public', FALSE);
			$this->db->trans_rollback();
		} else {
			$is_success = TRUE;
			$this->db->trans_commit();
		}
		return $is_success;
	}
}
