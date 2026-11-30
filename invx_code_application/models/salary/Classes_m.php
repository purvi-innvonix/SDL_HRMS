<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Classes_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_4";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('salary_classes');
			$this->db->where("scls_id", $id);
			$this->db->where("scls_is_active", TRUE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	function index($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array()) {
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.scls_is_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.scls_id', $id);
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
		$this->db->from('salary_classes t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$this->db->where('t1.scls_is_active', TRUE);
		$this->db->where('t1.scls_title', $this->input->post("scls_title", TRUE));
		$this->db->from('salary_classes t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
			return FALSE;
		}

		$this->db->trans_begin();

		$scls_basic_type = $this->input->post("scls_basic_type", TRUE);
		$scls_basic_value = ((intval($scls_basic_type) === 1) ? $this->input->post("scls_basic_value_1", true) : $this->input->post("scls_basic_value_2", true));
		$scls_hra_type = $this->input->post("scls_hra_type", TRUE);
		$scls_hra_value = ((intval($scls_hra_type) === 1) ? $this->input->post("scls_hra_value_1", true) : $this->input->post("scls_hra_value_2", true));
		$scls_lta_type = $this->input->post("scls_lta_type", TRUE);
		$scls_lta_value = ((intval($scls_lta_type) === 1) ? $this->input->post("scls_lta_value_1", true) : $this->input->post("scls_lta_value_2", true));
		$scls_conveyance_type = $this->input->post("scls_conveyance_type", TRUE);
		$scls_conveyance_value = ((intval($scls_conveyance_type) === 1) ? $this->input->post("scls_conveyance_value_1", true) : $this->input->post("scls_conveyance_value_2", true));
		$scls_medical_type = $this->input->post("scls_medical_type", TRUE);
		$scls_medical_value = ((intval($scls_medical_type) === 1) ? $this->input->post("scls_medical_value_1", true) : $this->input->post("scls_medical_value_2", true));
		$scls_special_type = $this->input->post("scls_special_type", TRUE);
		$scls_special_value = ((intval($scls_special_type) === 1) ? $this->input->post("scls_special_value_1", true) : $this->input->post("scls_special_value_2", true));
		$scls_professional_tax_type = $this->input->post("scls_professional_tax_type", TRUE);
		$scls_professional_tax_value = ((intval($scls_professional_tax_type) === 1) ? $this->input->post("scls_professional_tax_value_1", true) : $this->input->post("scls_professional_tax_value_2", true));
		$scls_provident_fund_type = $this->input->post("scls_provident_fund_type", TRUE);
		$scls_provident_fund_value = ((intval($scls_provident_fund_type) === 1) ? $this->input->post("scls_provident_fund_value_1", true) : $this->input->post("scls_provident_fund_value_2", true));
		//$scls_esic_type = $this->input->post("scls_esic_type", TRUE);
		//$scls_esic_value = ((intval($scls_esic_type) === 1) ? $this->input->post("scls_esic_value_1", true) : $this->input->post("scls_esic_value_2", true));
		$scls_esic_employer_type = $this->input->post("scls_esic_employer_type", TRUE);
		$scls_esic_employer_value = ((intval($scls_esic_employer_type) === 1) ? $this->input->post("scls_esic_employer_value_1", true) : $this->input->post("scls_esic_employer_value_2", true));
		$scls_esic_employee_type = $this->input->post("scls_esic_employee_type", TRUE);
		$scls_esic_employee_value = ((intval($scls_esic_employee_type) === 1) ? $this->input->post("scls_esic_employee_value_1", true) : $this->input->post("scls_esic_employee_value_2", true));
		$scls_esic_gross_limit = $this->input->post("scls_esic_gross_limit");

		$user_data = array(
			'scls_title' => $this->input->post("scls_title", TRUE),
			'scls_basic_type' => $scls_basic_type,
			'scls_basic_value' => $scls_basic_value,
			'scls_hra_type' => $scls_hra_type,
			'scls_hra_value' => $scls_hra_value,
			'scls_lta_type' => $scls_lta_type,
			'scls_lta_value' => $scls_lta_value,
			'scls_conveyance_type' => $scls_conveyance_type,
			'scls_conveyance_value' => $scls_conveyance_value,
			'scls_medical_type' => $scls_medical_type,
			'scls_medical_value' => $scls_medical_value,
			'scls_special_type' => $scls_special_type,
			'scls_special_value' => $scls_special_value,
			'scls_professional_tax_type' => $scls_professional_tax_type,
			'scls_professional_tax_value' => $scls_professional_tax_value,
			'scls_provident_fund_type' => $scls_provident_fund_type,
			'scls_provident_fund_value' => $scls_provident_fund_value,
			// 'scls_esic_type' => $scls_esic_type,
			// 'scls_esic_value' => $scls_esic_value,
			'scls_esic_employer_type' => $scls_esic_employer_type,
			'scls_esic_employer_value' => $scls_esic_employer_value,
			'scls_esic_employee_type' => $scls_esic_employee_type,
			'scls_esic_employee_value' => $scls_esic_employee_value,
			'scls_esic_gross_limit' => $scls_esic_gross_limit,
			'scls_is_acid' => $this->input->post("scls_is_acid") ? 1 : 0,
			'scls_created_by' => $user_id,
			'scls_updated_by' => $user_id,
			"scls_created_date" => date("Y-m-d H:i:s"),
			"scls_updated_date" => date("Y-m-d H:i:s"),
			"scls_is_active" => TRUE,
		);
		$return_value = $this->db->insert("salary_classes", $user_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went to wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been added");
		}

		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			$this->db->where('t1.scls_is_active', TRUE);
			$this->db->where('t1.scls_title', $this->input->post("scls_title", TRUE));
			$this->db->where_not_in('t1.scls_id', $id);
			$this->db->from('salary_classes t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " all ready exist");
				return FALSE;
			}

			$this->db->trans_begin();

			$scls_basic_type = $this->input->post("scls_basic_type", TRUE);
			$scls_basic_value = ((intval($scls_basic_type) === 1) ? $this->input->post("scls_basic_value_1", true) : $this->input->post("scls_basic_value_2", true));
			$scls_hra_type = $this->input->post("scls_hra_type", TRUE);
			$scls_hra_value = ((intval($scls_hra_type) === 1) ? $this->input->post("scls_hra_value_1", true) : $this->input->post("scls_hra_value_2", true));
			$scls_lta_type = $this->input->post("scls_lta_type", TRUE);
			$scls_lta_value = ((intval($scls_lta_type) === 1) ? $this->input->post("scls_lta_value_1", true) : $this->input->post("scls_lta_value_2", true));
			$scls_conveyance_type = $this->input->post("scls_conveyance_type", TRUE);
			$scls_conveyance_value = ((intval($scls_conveyance_type) === 1) ? $this->input->post("scls_conveyance_value_1", true) : $this->input->post("scls_conveyance_value_2", true));
			$scls_medical_type = $this->input->post("scls_medical_type", TRUE);
			$scls_medical_value = ((intval($scls_medical_type) === 1) ? $this->input->post("scls_medical_value_1", true) : $this->input->post("scls_medical_value_2", true));
			$scls_special_type = $this->input->post("scls_special_type", TRUE);
			$scls_special_value = ((intval($scls_special_type) === 1) ? $this->input->post("scls_special_value_1", true) : $this->input->post("scls_special_value_2", true));
			$scls_professional_tax_type = $this->input->post("scls_professional_tax_type", TRUE);
			$scls_professional_tax_value = ((intval($scls_professional_tax_type) === 1) ? $this->input->post("scls_professional_tax_value_1", true) : $this->input->post("scls_professional_tax_value_2", true));
			$scls_provident_fund_type = $this->input->post("scls_provident_fund_type", TRUE);
			$scls_provident_fund_value = ((intval($scls_provident_fund_type) === 1) ? $this->input->post("scls_provident_fund_value_1", true) : $this->input->post("scls_provident_fund_value_2", true));
			//$scls_esic_type = $this->input->post("scls_esic_type", TRUE);
			//$scls_esic_value = ((intval($scls_esic_type) === 1) ? $this->input->post("scls_esic_value_1", true) : $this->input->post("scls_esic_value_2", true));
			$scls_esic_employer_type = $this->input->post("scls_esic_employer_type", TRUE);
			$scls_esic_employer_value = ((intval($scls_esic_employer_type) === 1) ? $this->input->post("scls_esic_employer_value_1", true) : $this->input->post("scls_esic_employer_value_2", true));
			$scls_esic_employee_type = $this->input->post("scls_esic_employee_type", TRUE);
			$scls_esic_employee_value = ((intval($scls_esic_employee_type) === 1) ? $this->input->post("scls_esic_employee_value_1", true) : $this->input->post("scls_esic_employee_value_2", true));
			$scls_esic_gross_limit = $this->input->post("scls_esic_gross_limit");

			$user_data = array(
				'scls_title' => $this->input->post("scls_title", TRUE),
				'scls_basic_type' => $scls_basic_type,
				'scls_basic_value' => $scls_basic_value,
				'scls_hra_type' => $scls_hra_type,
				'scls_hra_value' => $scls_hra_value,
				'scls_lta_type' => $scls_lta_type,
				'scls_lta_value' => $scls_lta_value,
				'scls_conveyance_type' => $scls_conveyance_type,
				'scls_conveyance_value' => $scls_conveyance_value,
				'scls_medical_type' => $scls_medical_type,
				'scls_medical_value' => $scls_medical_value,
				'scls_special_type' => $scls_special_type,
				'scls_special_value' => $scls_special_value,
				'scls_professional_tax_type' => $scls_professional_tax_type,
				'scls_professional_tax_value' => $scls_professional_tax_value,
				'scls_provident_fund_type' => $scls_provident_fund_type,
				'scls_provident_fund_value' => $scls_provident_fund_value,
				// 'scls_esic_type' => $scls_esic_type,
				// 'scls_esic_value' => $scls_esic_value,
				'scls_esic_employer_type' => $scls_esic_employer_type,
				'scls_esic_employer_value' => $scls_esic_employer_value,
				'scls_esic_employee_type' => $scls_esic_employee_type,
				'scls_esic_employee_value' => $scls_esic_employee_value,
				'scls_esic_gross_limit' => $scls_esic_gross_limit,
				'scls_is_acid' => $this->input->post("scls_is_acid") ? 1 : 0,
				'scls_updated_by' => $user_id,
				"scls_updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('scls_id', $id);
			$this->db->update("salary_classes", $user_data);

			$this->updateActualSalary($id);//Update Actual salary

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$return_value = FALSE;
				$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			} else {
				$this->db->trans_commit();
				$return_value = TRUE;
				$this->auth->set_status_message($this->cnt["short_title"] . " has been updated");
			}

			return $return_value;
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}

		return $return_value;
	}

	function delete($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->select('t1.scls_id');
			$this->db->where('t1.scls_id', $id);
			$this->db->where('t3.uacc_active', TRUE);
			$this->db->where('t3.uacc_suspend', 0);
			$this->db->where('t3.is_admin', 0);
			$this->db->join('user_accounts_extrainfo t2', 't1.scls_id = t2.uacc_ext_salary_classes', "left");
			$this->db->join('user_accounts t3', 't2.uacc_id = t3.uacc_id', "left");
			$this->db->from('salary_classes t1');
			if ($this->db->count_all_results() > 0) {
				return FALSE;
			}

			$user_data = array(
				'scls_updated_by' => $user_id,
				"scls_updated_date" => date("Y-m-d H:i:s"),
				"scls_is_active" => FALSE,
			);

			$this->db->where('scls_id', $id);
			$this->db->update('salary_classes', $user_data);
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

	function get_classes_user($id = NULL) {

		$return_data = array();

		$sql_select = array("t1.*", "t2.*", "t3.scls_id", "t3.scls_title", "t3.scls_basic_type", "t3.scls_basic_value");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->join('salary_classes t3', 't2.uacc_ext_salary_classes = t3.scls_id', "left");
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.is_admin', FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			foreach ($return_data as $index => $row) {
				$return_data[$index]["basic_salary"] = $this->calculate_user_basic_salary($row);
			}
		}
		return $return_data;
	}

	function calculate_user_basic_salary($row) {
		$basic_salary = 0;
		$ctc = (isset($row["uacc_ext_salary"])) ? floatval($row["uacc_ext_salary"]) : 0;
		if ($ctc > 0 && isset($row["scls_basic_type"], $row["scls_basic_value"]) && $row["scls_basic_type"] !== NULL && $row["scls_basic_type"] !== "") {
			if (intval($row["scls_basic_type"]) === 1) {
				$basic_salary = ($ctc * floatval($row["scls_basic_value"])) / 100;
			} elseif (intval($row["scls_basic_type"]) === 2) {
				$basic_salary = floatval($row["scls_basic_value"]);
			}
		}
		return $basic_salary;
	}

	function update_classes_user() {
		$return_value = FALSE;
		$scls_id = $this->input->post("scls_id", TRUE);
		$uacc_id_list = $this->input->post("uacc_id[]", TRUE);

		if (isset($uacc_id_list) && !empty($uacc_id_list) && count($uacc_id_list) > 0) {
			$this->db->trans_begin();
			$update_data = array();
			foreach ($uacc_id_list as $index => $index_value) {
				$temp_data = array(
					'uacc_id' => $index_value,
					'uacc_ext_salary_classes' => $scls_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				array_push($update_data, $temp_data);
			}
			$this->db->update_batch('user_accounts_extrainfo', $update_data, 'uacc_id');
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$return_value = FALSE;
				$this->auth->set_error_message("Something went to wrong");
			} else {
				$this->db->trans_commit();
				$return_value = TRUE;
				$this->auth->set_status_message("User account updated with salary class");
			}
		}

		return $return_value;
	}

	//Update user_account_salary table for Actual salary record
	function updateActualSalary($salaryClassId){
		$returnData = FALSE;
		if($salaryClassId){
			$this->db->select('t1.uacc_id, t2.uacc_ext_salary');
			$this->db->from('user_accounts t1');
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "left");
			$this->db->where('t1.uacc_active', TRUE);
			$this->db->where('t2.uacc_ext_salary_classes', $salaryClassId);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$getUaccId = $sql_query->result_array();
				$this->load->model("user_m");
				foreach ($getUaccId as $key => $userVal) {
					$uacc_id = $userVal['uacc_id'];
					$uacc_ctc = $userVal['uacc_ext_salary'];
					$this->user_m->userSalaryDetails($uacc_id, $uacc_ctc, $salaryClassId);
				}
			}
		}
		return $returnData;
	}

}
