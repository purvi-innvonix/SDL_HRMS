<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Temp_c extends My_CI_controller {

	public function index() {
		$this->load->view('welcome_message');
	}

	public function salary_create() {
		$this->load->library('form_validation');
		$this->load->view('temp/salary_create');
	}

	public function salary_table() {
		$this->load->view('temp/salary_table');
	}

	public function assign_leave_quarter($join_date = NULL, $uacc_id = NULL) {
		$is_success = FALSE;
		//$join_date = "2016-01-1 00:00:00";
		//$uacc_id = 1;
		if (isset($join_date, $uacc_id) && !empty($join_date) && !empty($uacc_id)) {
			$join_dt = new DateTime($join_date);
			$join_d = $join_dt->format("d");
			$join_m = $join_dt->format("m");
			$join_y = $join_dt->format("Y");

			$join_next_year_dt = new DateTime($join_date);
			$join_next_year_dt->add(new DateInterval('P1Y'));
			$join_next_d = $join_next_year_dt->format("d");
			$join_next_m = $join_next_year_dt->format("m");
			$join_next_y = $join_next_year_dt->format("Y");

			$join_prev_year_dt = new DateTime($join_date);
			$join_prev_year_dt->sub(new DateInterval('P1Y'));
			$join_prev_d = $join_prev_year_dt->format("d");
			$join_prev_m = $join_prev_year_dt->format("m");
			$join_prev_y = $join_prev_year_dt->format("Y");

			$app_settings_8 = $this->config->item("app_settings_8");

			switch (intval($join_m)) {
			case 1:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 2:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 3:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 4:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 5:

				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 6:

				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 7:

				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 8:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 9:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 10:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 11:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 12:
				$this->db->trans_begin();
				$data = array();
				if ($join_d >= 1 && $join_d <= 10) {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				}
				$this->db->insert_batch('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			default:
				break;
			}
		}
		return $is_success;
	}

	public function print_pdf() {
		$this->load->library('Pdf');
		$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);

		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);
		$pdf->SetTitle('My Title');

		//$pdf->SetHeaderMargin(30);

		$pdf->SetTopMargin(10);
		$pdf->setFooterMargin(20);
		$pdf->SetAutoPageBreak(true);
		$pdf->SetAuthor('Innvonix Techonology');
		$pdf->SetDisplayMode('real', 'default');
		$pdf->SetFont('helvetica', '', 8);
		$pdf->AddPage();

		$html = $this->load->view('temp/salary_tpl', array(), TRUE);

		// output the HTML content
		$pdf->writeHTML($html, true, false, true, false, '');

		//ob_flush();
		ob_end_clean();
		$pdf->Output('MyFileName.pdf', 'I');
	}

	public function print_email_temp() {
		//$this->load->view("email/temp");
		$this->load->model("administrative/email_temp_m");
		$this->load->model("leave/leave_application_m");
		$this->load->library('parser');

		$email_data = $this->email_temp_m->index(NULL, "leave_application_request");
		$email_data = $email_data[0];
		$where_in = array(
			array("key" => "t1.leav_id", "value" => 16),
		);
		$leave_data = $this->leave_application_m->get_list(NULL, $where_in);
		$leave_data = $leave_data["0"];

		$email_to = array("kartik.patel@innvonix.com", "kartik.patel@innvonix.com");
		$subject = $this->parser->parse_string($email_data["emat_email_subject"], $leave_data, TRUE);
		$email_body_string = $this->parser->parse_string($email_data["emat_email_message"], $leave_data, TRUE);
		$data = array("mail_body" => $email_body_string);
		$template = "email/temp";
		/*
			          echo '<pre>';
			          print_r($email_data);
			          print_r($leave_data);
			          echo $message;
			          exit;
		*/
		$this->load->view($template, $data);
		//var_dump(send_email_dynamic($email_to, $subject, $data, $template));
	}

}
