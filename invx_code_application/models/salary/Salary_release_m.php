<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Salary_release_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_8";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_8"];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	function release($ids = NULL) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];

		if (isset($ids) && !is_null($ids)) {
			$this->db->trans_begin();

			$this->db->select('*');
			$this->db->order_by('id', 'DESC');
			$this->db->limit(1);
			$this->db->from('salary_master');
			$sql_query = $this->db->get();
			$get_last_generated_salary = $sql_query->row();
			$last_generated_salary_m = DateTime::createFromFormat('d/m/Y', "01/" . $get_last_generated_salary->salm_month_id . "/" . $get_last_generated_salary->salm_year_id);
			$last_generated_salary_m->add(new DateInterval('P1M'));
			$add_m = $last_generated_salary_m->format("m");
			$add_Y = $last_generated_salary_m->format("Y");

			$user_data = array(
				'hold_id' => 2,
				'salm_release_month_id' => $add_m,
				'salm_release_year_id' => $add_Y,
			);
			$this->db->where_in('id', $ids);
			$this->db->update('salary_master', $user_data);

			// get join month release

			$this->db->select('salm_employee_date_of_joining,salm_month_id, salm_year_id, uacc_id');
			$this->db->from('salary_master');
			$this->db->where_in('id', $ids);
			$sql_query = $this->db->get();
			$get_release_salary = $sql_query->result_array();

			if (!empty($get_release_salary)) {
				foreach ($get_release_salary as $key => $value) {

					$lead_to_next_month_dt = new DateTime($value['salm_year_id'] . "-" . $value['salm_month_id'] . "-" . "01");
					$lead_to_next_month_dt->sub(new DateInterval('P1M'));

					if (isset($value["salm_employee_date_of_joining"]) && !empty($value["salm_employee_date_of_joining"])) {
						$employee_date_of_joining_dt = new DateTime($value['salm_employee_date_of_joining']);
						$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
						$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

						$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
						$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");

						if ($employee_date_of_joining_dt_m == $lead_to_next_month_dt_m && $employee_date_of_joining_dt_y == $lead_to_next_month_dt_y) {
							$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("m");
							$this->db->select('id');
							$this->db->from('salary_master');
							$this->db->where("uacc_id", $value['uacc_id']);
							$this->db->where("salm_year_id", $lead_to_next_month_dt_y);
							$this->db->where("salm_month_id", $lead_to_next_month_dt_m);
							$leade_to_prev_month = $this->db->get()->row();
							if (!empty($leade_to_prev_month)) {
								$this->db->where('id', $leade_to_prev_month->id);
								$this->db->update('salary_master', $user_data);
							}

						}
					}
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return TRUE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
		return TRUE;
	}
}

?>