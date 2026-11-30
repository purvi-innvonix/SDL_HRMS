<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_quarter_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_15_2";
		$this->cnt = $this->cnt_settings["cnt_15"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('holiday_master');
			$this->db->where("hldm_id", $id);
			$this->db->where("hldm_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function index($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array()) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email", "t3.uacc_ext_join_status", "t3.uacc_ext_join_date");
		$this->db->select($sql_select);
		$this->db->where('t2.uacc_active', TRUE);
		$this->db->where('t2.is_admin', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.leaq_id', $id);
		}
		if (isset($where) && !empty($where)) {
			$this->db->where($where);
		}
		if (isset($or_where) && !empty($or_where)) {
			$this->db->or_where($or_where);
		}
		if (isset($where_in) && !empty($where_in)) {
			$this->db->where_in($where_in);
		}
		if (isset($or_where_in) && !empty($or_where_in)) {
			$this->db->or_where_in($or_where_in);
		}
		if (!($this->auth->is_privileged($this->cnt["privilege_key"], $this->load->get_var("can_update")))) {
			$this->db->where('t1.leaq_uacc_fk', $this->current_user["uacc_id"]); // 10-01-18
		}
		$this->db->from('leave_quarter t1');
		$this->db->join('user_accounts t2', 't1.leaq_uacc_fk = t2.uacc_id', "inner");
		$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post() {
		$is_success = FALSE;
		$req_year_temp = explode(" - ", $this->input->post("req_year", true));
		$req_year = $req_year_temp[0];

		$year_dt = new DateTime("01-01-" . $req_year);

		$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.uacc_username", "t1.uacc_email", "t2.uacc_ext_join_status", "t2.uacc_ext_confirmation_date");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.is_admin', FALSE);
		$user_list = $this->db->get()->result_array();

		//echo '<pre>';
		//print_r($user_list);exit;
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

			$app_settings_8 = $this->config->item("app_settings_8");
			$this->db->trans_begin();
			foreach ($user_list as $user_key => $user_value) {
				$uacc_id = $user_value["uacc_id"];
				// if ($uacc_id == 270) {
				// 	print_r($year_dt);
				// 	exit;
				// }
				if ($user_value["uacc_ext_join_status"] == 1) {
					foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {

						switch (intval($app_s8_value["DB_KEY"])) {
						case 1:
							$this->db->from('leave_quarter');
							$this->db->where('leaq_uacc_fk', $uacc_id);
							$this->db->where('leaq_quarter', $app_s8_value["DB_KEY"]);
							$this->db->where('leaq_year', $join_y);
							if ($this->db->count_all_results() == 0) {
								$data = array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_s8_value["DB_KEY"], 'leaq_sick_leave' => SICKLEAVE_QUARTER_ONE, 'leaq_sick_apply_date' => $user_value["uacc_ext_confirmation_date"], 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s"));
								// if ($uacc_id == 289) {
								// 	//print_r($data);
								// }

								$this->db->insert('leave_quarter', $data);
							}
							break;
						case 2:
						case 3:
							$this->db->from('leave_quarter');
							$this->db->where('leaq_uacc_fk', $uacc_id);
							$this->db->where('leaq_quarter', $app_s8_value["DB_KEY"]);
							$this->db->where('leaq_year', $join_y);
							if ($this->db->count_all_results() == 0) {
								$data = array('leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_s8_value["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s"));
								$this->db->insert('leave_quarter', $data);
							}
							break;
						case 4:
							$this->db->from('leave_quarter');
							$this->db->where('leaq_uacc_fk', $uacc_id);
							$this->db->where('leaq_quarter', $app_s8_value["DB_KEY"]);
							$this->db->where('leaq_year', $join_next_y);
							if ($this->db->count_all_results() == 0) {
								$data = array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_s8_value["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s"));
								$this->db->insert('leave_quarter', $data);
							}
							break;
						}
					}
				}
			}
			//exit;
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$is_success = false;
			} else {
				$this->db->trans_commit();
				$is_success = TRUE;
			}
		}

		return $is_success;
	}

	public function update_data() {
		$return_data = array();

		$req_quarter_title = $this->input->get("quarter_title", TRUE);
		$req_uacc_id = $this->input->get("uacc_id", TRUE);
		$req_quarter_title = explode("-", $req_quarter_title);
		$app_settings_8 = $this->config->item("app_settings_8");

		foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
			switch (intval($app_s8_value["DB_KEY"])) {
			case 1:
			case 2:
			case 3:
				$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email");
				$this->db->select($sql_select);
				$where = array(
					"t1.leaq_uacc_fk" => $req_uacc_id,
					"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
					"t1.leaq_year" => $req_quarter_title[0],
				);
				$this->db->from('leave_quarter t1');
				$this->db->join('user_accounts t2', 't1.leaq_uacc_fk = t2.uacc_id', "inner");
				$this->db->where($where);
				$return_data[] = $this->db->get()->row_array();
				break;
			case 4:
				$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email");
				$this->db->select($sql_select);
				$where = array(
					"t1.leaq_uacc_fk" => $req_uacc_id,
					"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
					"t1.leaq_year" => $req_quarter_title[1],
				);
				$this->db->from('leave_quarter t1');
				$this->db->join('user_accounts t2', 't1.leaq_uacc_fk = t2.uacc_id', "inner");
				$this->db->where($where);
				$return_data[] = $this->db->get()->row_array();
				break;
			}
		}
		return $return_data;
	}

	function put() {

		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$req_quarter_title = $this->input->get("quarter_title", TRUE);
		$req_uacc_id = $this->input->get("uacc_id", TRUE);
		$req_quarter_title = explode("-", $req_quarter_title);
		$app_settings_8 = $this->config->item("app_settings_8");

		$leaq_sick_apply_date = DateTime::createFromFormat('d/m/Y H:i:s', '01/' . $this->input->post("leaq_sick_apply_date") . " " . "00:00:00");
		$leaq_quarter_start = DateTime::createFromFormat('d/m/Y H:i:s', '01/04/' . $req_quarter_title[0] . " " . "00:00:00");
		$leaq_quarter_end = DateTime::createFromFormat('d/m/Y H:i:s', '31/03/' . $req_quarter_title[1] . " " . "00:00:00");

		//if (!($leaq_quarter_start <= $leaq_sick_apply_date && $leaq_sick_apply_date <= $leaq_quarter_end))
		if (!($leaq_sick_apply_date <= $leaq_quarter_end)) {
			$this->auth->set_error_message(ucfirst("Please select date between " . $leaq_quarter_start->format('F Y') . " and " . $leaq_quarter_end->format('F Y')));
			return false;
		}

		$this->db->trans_begin();

		foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
			$update_data = array();
			foreach ($app_s8_value["quarter_list"] as $quarter_key => $quarter_value) {
				$update_quarter_key = "leaq_m" . ($quarter_key + 1);
				$input_quarter_key = strval($app_s8_value["DB_KEY"] . "_" . $quarter_value);
				$update_data[$update_quarter_key] = $this->input->post($input_quarter_key, TRUE);
			}
			$update_data["leaq_max_leave"] = $this->input->post(strval($app_s8_value["DB_KEY"] . "_leaq_max_leave"), TRUE);
			$update_data["leaq_used_leave"] = $this->input->post(strval($app_s8_value["DB_KEY"] . "_leaq_used_leave"), TRUE);
			$update_data["leaq_sick_leave"] = ((intval($app_s8_value["DB_KEY"]) === 1) ? $this->input->post('leaq_sick_leave') : null);
			$update_data["leaq_sick_apply_date"] = ((intval($app_s8_value["DB_KEY"]) === 1) ? $leaq_sick_apply_date->format("Y-m-d H:i:s") : null);
			switch (intval($app_s8_value["DB_KEY"])) {
			case 1:
			case 2:
			case 3:
				$where = array(
					"leaq_uacc_fk" => $req_uacc_id,
					"leaq_quarter" => $app_s8_value["DB_KEY"],
					"leaq_year" => $req_quarter_title[0],
				);
				$this->db->where($where);
				$this->db->update('leave_quarter', $update_data);
				break;
			case 4:
				$where = array(
					"leaq_uacc_fk" => $req_uacc_id,
					"leaq_quarter" => $app_s8_value["DB_KEY"],
					"leaq_year" => $req_quarter_title[1],
				);
				$this->db->where($where);
				$this->db->update('leave_quarter', $update_data);
				break;
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = false;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array(
				'hldm_updated_by' => $user_id,
				"hldm_updated_date" => date("Y-m-d H:i:s"),
				"hldm_is_active" => FALSE,
			);

			$this->db->where('hldm_id', $id);
			$this->db->update('holiday_master', $user_data);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

}
