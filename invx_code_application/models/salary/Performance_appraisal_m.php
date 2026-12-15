<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Performance_appraisal_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_2";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !is_null($id)) {
			$this->db->from('salary_performance_appraisal');
			$this->db->where("spap_id", $id);
			$this->db->where("spap_is_active", TRUE);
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

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name");
		$this->db->select($sql_select);
		$this->db->where('t1.spap_is_active', TRUE);
		$this->db->where('t2.uacc_active', TRUE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.spap_id', $id);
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
		$this->db->from('salary_performance_appraisal t1');
		$this->db->join('user_accounts t2', 't1.spap_uacc_id = t2.uacc_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function get_data_list($appraisal_month = NULL, $appraisal_year = NULL, $appraisal_type = NULL, $all_u_list = NULL){
		$return_data = array();
		$this->db->select("`t1`.*, `t2`.`uacc_active`, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name`,`t3`.`uacc_ext_salary`, `t3`.`uacc_ext_designation`,`t4`.`desg_name`");
		$this->db->from("`salary_performance_appraisal` `t1`");
		$this->db->join("`user_accounts` `t2`", "`t1`.`spap_uacc_id` = `t2`.`uacc_id`", "INNER JOIN");
		$this->db->join("`user_accounts_extrainfo` `t3`", "`t1`.`spap_uacc_id` = `t3`.`uacc_id`", "INNER JOIN");
		$this->db->join("`user_desg` `t4`", "`t3`.`uacc_ext_designation` = `t4`.`desg_id`", "INNER JOIN");
		$this->db->where("t1.spap_is_active", TRUE);
		$this->db->group_by('t2.uacc_id');
		// Mixed (non-alphabetical) employee order; stable per user id.
		$this->db->order_by(random_user_order_sql('t2'), 'ASC', FALSE);
		if(!$all_u_list){
			$this->db->where('t2.uacc_active', TRUE);
		}
		if($appraisal_type == 1){
			if(!empty($appraisal_month) && !empty($appraisal_year)){
				$this->db->where('MONTH(t1.spap_next_increment_date)', $appraisal_month);
				$this->db->where('YEAR(t1.spap_next_increment_date)', $appraisal_year);
			}elseif(!empty($appraisal_month) && empty($appraisal_year)){
				$this->db->where('MONTH(t1.spap_next_increment_date)', $appraisal_month);
			}elseif(empty($appraisal_month) && !empty($appraisal_year)){
				$this->db->where('YEAR(t1.spap_next_increment_date)', $appraisal_year);
			}
		}elseif ($appraisal_type == 2) {
			if(!empty($appraisal_month) && !empty($appraisal_year)){
				$this->db->where('MONTH(t1.spap_applicable_date)', $appraisal_month);
				$this->db->where('YEAR(t1.spap_applicable_date)', $appraisal_year);
			}elseif(!empty($appraisal_month) && empty($appraisal_year)){
				$this->db->where('MONTH(t1.spap_applicable_date)', $appraisal_month);
			}elseif(empty($appraisal_month) && !empty($appraisal_year)){
				$this->db->where('YEAR(t1.spap_applicable_date)', $appraisal_year);
			}
		}
		$sql_query = $this->db->get();
		//print_r($this->db->last_query());exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function fetch($uacc_id) {
		$return_data = array();
		if($uacc_id){
			$this->db->select("`t1`.*, `t2`.`uacc_id`");
			$this->db->from("`salary_performance_appraisal` `t1`");
			$this->db->join("`user_accounts` `t2`", "`t1`.`spap_uacc_id` = `t2`.`uacc_id`", "INNER JOIN");
			$this->db->where('t1.spap_uacc_id', $uacc_id);
			$this->db->where('t1.spap_is_active', TRUE);
			$this->db->order_by('t1.spap_id', "desc");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}else{
			$this->auth->set_error_message("User id not found");
			return FALSE;
		}
		return $return_data;
	}

	//Check and get current month appraisal data
	function get_month_appraisal_user_data(){
		$get_user_appraisal_data = array();
		$current_month = date("Y-m");
		$previous_month = date("Y-m", strtotime("-1 months"));
		$current_month_string_format = date("F-Y");
		$previous_month_string_format = date("F-Y", strtotime("-1 months"));
		//check previous month salary generated
		$is_salary_credited = $this->is_salary_credeited($previous_month_string_format);
		if(empty($is_salary_credited['salm_credited'])){
			//previous month record
			$get_user_appraisal_data = $this->get_appraisal_user_data($previous_month);
			$pre_month_string = date("F", strtotime($previous_month));
			$get_user_appraisal_data['month_string_format'] = $pre_month_string;
			return $get_user_appraisal_data;
		}else{
			//current month record
			$get_user_appraisal_data = $this->get_appraisal_user_data($current_month);
			$current_month_string = date("F", strtotime($current_month));
			$get_user_appraisal_data['month_string_format'] = $current_month_string;
			return $get_user_appraisal_data;
		}
		return $get_user_appraisal_data;
	}

	//
	function get_appraisal_user_data($month){
		$return_data = array();
		if($month){
			$pass_increment_date = $month."-01";
			$date = DateTime::createFromFormat("Y-m-d", $pass_increment_date);
			$appraisal_month = $date->format("m");
			$appraisal_year = $date->format("Y");

			$this->db->select("`t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name`,`t3`.`uacc_ext_salary`, `t3`.`uacc_ext_designation`,`t4`.`desg_name`");
			$this->db->from("`salary_performance_appraisal` `t1`");
			$this->db->join("`user_accounts` `t2`", "`t1`.`spap_uacc_id` = `t2`.`uacc_id`", "INNER JOIN");
			$this->db->join("`user_accounts_extrainfo` `t3`", "`t1`.`spap_uacc_id` = `t3`.`uacc_id`", "INNER JOIN");
			$this->db->join("`user_desg` `t4`", "`t3`.`uacc_ext_designation` = `t4`.`desg_id`", "INNER JOIN");
			$this->db->where('MONTH(t1.spap_next_increment_date)', $appraisal_month);
			$this->db->where('YEAR(t1.spap_next_increment_date)', $appraisal_year);
			$this->db->where('t1.spap_is_active', TRUE);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->group_by('t2.uacc_id');
			$this->db->order_by('t2.first_name', "ASC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}
	}

	//By passing month check salary credited or not
	public function is_salary_credeited($month_string_format){
		$return_data = FALSE;
		if($month_string_format){
			$this->db->select('salm_credited');
			$this->db->where("salm_month_year_title", $month_string_format);
			$this->db->from('salary_master');
			$temp_salary_master_data = $this->db->get();
			if ($temp_salary_master_data->num_rows() > 0) {
				$return_data = $temp_salary_master_data->row_array();
			}
		}
		return $return_data;
	}

	function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		$spap_applicable_date = DateTime::createFromFormat('d/m/Y H:i:s', "1/" . $this->input->post("spap_applicable_date", TRUE) . " " . "00:00:00");

		$spap_next_increment_date = DateTime::createFromFormat('d/m/Y H:i:s', "1/" . $this->input->post("spap_next_increment_date", TRUE) . " " . "00:00:00");

		if ($spap_applicable_date > $spap_next_increment_date) {
			$this->auth->set_error_message("Next increment of month should be after applicable month");
			return FALSE;
		}

		$this->db->where('t1.spap_is_active', TRUE);
		$this->db->where('month(t1.spap_applicable_date)', $spap_applicable_date->format("m"));
		$this->db->where('year(t1.spap_applicable_date)', $spap_applicable_date->format("Y"));
		$this->db->where('t1.spap_uacc_id', $this->input->post("spap_uacc_id", TRUE));
		$this->db->from('salary_performance_appraisal t1');
		if ($this->db->count_all_results() > 0) {
			$this->auth->set_error_message($this->cnt["short_title"] . " of this month & year all ready exist");
			return FALSE;
		}

		/**Start code for check any appraisal field is in edit state or not */
		$sql_record = array("t6.spap_id");
		$this->db->select($sql_record);
		$this->db->where('t6.spap_is_active', TRUE);
		$this->db->where('t6.is_edit', TRUE);
		$this->db->where('t6.spap_uacc_id', $this->input->post("spap_uacc_id", TRUE));
		$this->db->from('salary_performance_appraisal t6');
		$edit_row = $this->db->get()->num_rows(); 
		if($edit_row >= 1){
			$this->auth->set_error_message("Appraisal is already in edit state,either edit appraisal or wait for next month");
			return FALSE;
		}
		/**End code */
		
		/*Code for check applicable month salary is generated or not*/
		$store_applicable_date = $spap_applicable_date->format("Y-m-d");
		$check_applicable_date = $store_applicable_date." 00:00:00";
		$sql_data = array("t5.credited_id");
		$this->db->select($sql_data);
		$this->db->where('t5.is_credited', TRUE);
		$this->db->where('t5.credited_applicable_date >=',$check_applicable_date);
		$this->db->from('salary_credited t5');
		$this->db->order_by("t5.credited_id", "desc");
		$this->db->limit(1);
		$credited_row = $this->db->get()->num_rows();
		if($credited_row != 0){
			$this->auth->set_error_message("Salary already generated for selected ". $spap_applicable_date->format("F") ." month, please choose future month to add appraisal.");
			return FALSE;
		}
		/*End code*/
		
		$this->db->trans_begin();

		$get_spap_app_letter_date = $this->input->post("spap_app_letter_date");
		$spap_app_letter_date = date("Y-m-d", strtotime($get_spap_app_letter_date));

		$user_data = array(
			'spap_uacc_id' => $this->input->post("spap_uacc_id", TRUE),
			'spap_applicable_date' => $spap_applicable_date->format("Y-m-d"),
			'spap_next_increment_date' => $spap_next_increment_date->format("Y-m-d"),
			'is_edit' => TRUE,
			'spap_old_salary' => $this->input->post("spap_old_salary", TRUE),
			'spap_increment_type' => $this->input->post("spap_increment_type", TRUE),
			'spap_increment_percentage' => $this->input->post("spap_increment_percentage", TRUE),
			'spap_increment_amount' => $this->input->post("spap_increment_amount", TRUE),
			'spap_new_salary' => $this->input->post("spap_new_salary", TRUE),
			'spap_app_letter_temp_id' => $this->input->post("spap_app_letter_temp_id"),
			'spap_app_letter_date' => $spap_app_letter_date,
			'spap_description' => $this->input->post("spap_description", TRUE),
			'spap_created_by' => $user_id,
			'spap_updated_by' => $user_id,
			"spap_created_date" => date("Y-m-d H:i:s"),
			"spap_updated_date" => date("Y-m-d H:i:s"),
			"spap_is_active" => TRUE,
		);
		$return_value = $this->db->insert("salary_performance_appraisal", $user_data);
		$insert_id = $this->db->insert_id();
		

	/*Start code for Update salary in user_accounts_extrainfo  uacc_ext_salary field if appraisal for previous month*/	
		$today_month = date("Y-m");
		$previous_month = $spap_applicable_date->format("Y-m");

			if($previous_month < $today_month){
				$user_data = array(
					'uacc_ext_salary' => $this->input->post("spap_new_salary", TRUE),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where("uacc_id", $this->input->post("spap_uacc_id", TRUE));
				$this->db->update("user_accounts_extrainfo", $user_data);
			}	
	/*End code*/	
		
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went to wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been insert");
			return $insert_id;
		}

		return $return_value;
	}

	function put($id = NULL) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];

		if (isset($id) && !is_null($id)) {

			/*update main salary*/
			$update_user_extra_info = False;
			$sql_select = array("t1.spap_new_salary", "t1.spap_uacc_id");
			$this->db->select($sql_select);
			$this->db->where('spap_id', $id);
			$this->db->from('salary_performance_appraisal t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row_array();
				$spap_new_salary = $return_data['spap_new_salary'];
			}

			$sql_select = array("t1.uacc_ext_salary");
			$this->db->select($sql_select);
			$this->db->where('uacc_id', $return_data['spap_uacc_id']);
			$this->db->from('user_accounts_extrainfo t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data1 = $sql_query->row_array();
				$uacc_ext_salary = $return_data1['uacc_ext_salary'];
			}

			if ($spap_new_salary == $uacc_ext_salary) {
				$update_user_extra_info = TRUE;
			}

			/*update main salary*/

			$spap_applicable_date = DateTime::createFromFormat('d/m/Y H:i:s', "1/" . $this->input->post("spap_applicable_date", TRUE) . " " . "00:00:00");

			$spap_next_increment_date = DateTime::createFromFormat('d/m/Y H:i:s', "1/" . $this->input->post("spap_next_increment_date", TRUE) . " " . "00:00:00");

			if ($spap_applicable_date > $spap_next_increment_date) {
				$this->auth->set_error_message("Next increment month should be after applicable month");
				return FALSE;
			}

			$this->db->where('t1.spap_is_active', TRUE);
			$this->db->where('month(t1.spap_applicable_date)', $spap_applicable_date->format("m"));
			$this->db->where('year(t1.spap_applicable_date)', $spap_applicable_date->format("Y"));
			$this->db->where('t1.spap_uacc_id', $this->input->post("spap_uacc_id", TRUE));
			$this->db->where_not_in('t1.spap_id', $id);
			$this->db->from('salary_performance_appraisal t1');
			if ($this->db->count_all_results() > 0) {
				$this->auth->set_error_message($this->cnt["short_title"] . " of this month & year all ready exist");
				return FALSE;
			}

			/*Code for check applicable month salary is generated or not*/
			$store_applicable_date = $spap_applicable_date->format("Y-m-d");
			$check_applicable_date = $store_applicable_date." 00:00:00";
			$sql_data = array("t5.credited_id");
			$this->db->select($sql_data);
			$this->db->where('t5.is_credited', TRUE);
			$this->db->where('t5.credited_applicable_date >=',$check_applicable_date);
			$this->db->from('salary_credited t5');
			$this->db->order_by("t5.credited_id", "desc");
			$this->db->limit(1);
			$credited_row = $this->db->get()->num_rows();
			if($credited_row != 0){
				$this->auth->set_error_message("Salary already generated for selected ". $spap_applicable_date->format("F") ." month, please choose future month to add appraisal.");
				return FALSE;
			}
			/*End code*/

			$get_spap_app_letter_date = $this->input->post("spap_app_letter_date");
			$spap_app_letter_date = date("Y-m-d", strtotime($get_spap_app_letter_date));
			
			$user_data = array(
				'spap_uacc_id' => $this->input->post("spap_uacc_id", TRUE),
				'spap_applicable_date' => $spap_applicable_date->format("Y-m-d"),
				'spap_next_increment_date' => $spap_next_increment_date->format("Y-m-d"),
				'is_edit' => TRUE,
				'spap_old_salary' => $this->input->post("spap_old_salary", TRUE),
				'spap_increment_type' => $this->input->post("spap_increment_type", TRUE),
				'spap_increment_percentage' => $this->input->post("spap_increment_percentage", TRUE),
				'spap_increment_amount' => $this->input->post("spap_increment_amount", TRUE),
				'spap_app_letter_temp_id' => $this->input->post("spap_app_letter_temp_id"),
				'spap_app_letter_date' => $spap_app_letter_date,
				'spap_new_salary' => $this->input->post("spap_new_salary", TRUE),
				'spap_description' => $this->input->post("spap_description", TRUE),
				'spap_updated_by' => $user_id,
				"spap_updated_date" => date("Y-m-d H:i:s"),
			);

			$this->db->where('spap_id', $id);
			$return_value = $this->db->update("salary_performance_appraisal", $user_data);


			$today_month = date("Y-m");
			$previous_month = $spap_applicable_date->format("Y-m");

			if($previous_month < $today_month){
				$user_data2 = array(
					'uacc_ext_salary' => $this->input->post("spap_new_salary", TRUE),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where("uacc_id", $return_data['spap_uacc_id']);
				$this->db->update("user_accounts_extrainfo", $user_data2);
			}

			/*update into extra info */
			/* if ($update_user_extra_info == TRUE) {
				$user_data2 = array(
					'uacc_ext_salary' => $this->input->post("spap_new_salary", TRUE),
				);
				$this->db->where('uacc_id', $return_data['spap_uacc_id']);
				$this->db->update('user_accounts_extrainfo', $user_data2);
			} */
			/*update into extra info */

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

			$user_data = array(
				'spap_updated_by' => $user_id,
				"spap_updated_date" => date("Y-m-d H:i:s"),
				"spap_is_active" => FALSE,
			);

			$this->db->where('spap_id', $id);
			$this->db->update('salary_performance_appraisal', $user_data);

			/*find highest salary for that user and set that in extra info  start*/
			/*$sql_select = array("t1.spap_uacc_id");
			$this->db->select($sql_select);
			$this->db->where('spap_id', $id);
			$this->db->from('salary_performance_appraisal t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$user_data = $sql_query->result_array();

				$this->db->select_max('spap_new_salary');
				$this->db->where('spap_uacc_id', $user_data[0]['spap_uacc_id']);
				$this->db->where('spap_is_active', TRUE);
				$this->db->from('salary_performance_appraisal');
				$sql_query1 = $this->db->get();
				$max_appraisal = $sql_query1->result_array();

				$user_data2 = array(
					'uacc_ext_salary' => $max_appraisal[0]['spap_new_salary'],
				);
				$this->db->where('uacc_id', $user_data[0]['spap_uacc_id']);
				$this->db->update('user_accounts_extrainfo', $user_data2);

			}*/
			/*find highest salary for that user and set that in extra info  end*/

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

	function get_user_salary($id = NULL) {
		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_select = array("t2.uacc_ext_salary");
			$this->db->select($sql_select);
			$this->db->from('user_accounts t1');
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->where('t1.uacc_id', $id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row_array();
			}
		}
		return $return_data;
	}

	/**Function for get salary from new CTC appraisal if not found from new CTC appraisal then find from user account salary */	
	/* function get_user_salary($id = NULL) {

		$return_data = array();
		if (isset($id) && !empty($id)) {
			
			$sql_data = array("t4.spap_new_salary as uacc_ext_salary");
			$this->db->select($sql_data);
			$this->db->from('user_accounts t3');
			$this->db->join('salary_performance_appraisal t4', 't3.uacc_id = t4.spap_uacc_id', "inner join");
			$this->db->where('t3.uacc_id', $id);
			$this->db->where('t4.spap_is_active', TRUE);
			$this->db->order_by("spap_applicable_date", "desc");
			$this->db->limit(1);
			$sql_data = $this->db->get();
			if ($sql_data->num_rows() > 0) {
				$return_data = $sql_data->row_array();
				return $return_data;
			}else{
				$sql_select = array("t2.uacc_ext_salary");
				$this->db->select($sql_select);
				$this->db->from('user_accounts t1');
				$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
				$this->db->where('t1.uacc_id', $id);
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$return_data = $sql_query->row_array();
					return $return_data;
				}	
			}	
		}
		return $return_data;
	} */

	/*Get specific single all appraisal details*/
	function get_user_all_appraisal($id = NULL) {
		$return_data = array();
		if (isset($id) && !empty($id)) {
			$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_is_active` = 1  AND `t2`.`uacc_active` = 1 AND `t1`.`spap_uacc_id` = '".$id."' ORDER BY `t1`.`spap_applicable_date` DESC ");
			//$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_is_active` = 1 AND `t1`.`spap_id` NOT IN (SELECT MIN(`t3`.`spap_id`) FROM `salary_performance_appraisal` t3 where `t1`.spap_uacc_id = `t3`.spap_uacc_id) AND `t2`.`uacc_active` = 1 AND `t1`.`spap_uacc_id` = '".$id."' ORDER BY `t1`.`spap_applicable_date` DESC ");
			//$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_is_active` = 1 AND `t1`.`spap_id`  AND `t2`.`uacc_active` = 1 AND `t1`.`spap_uacc_id` = '".$id."' ORDER BY `t1`.`spap_applicable_date` DESC ");
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}
	}

	/*For Every month cron run and get current month before data and update salary*/
	function cron_month(){
		$return_data = array();
		//$current_month = date('Y-m');
		$back_month = date("Y-m", strtotime("-1 months"));
		
		if (isset($back_month) && !is_null($back_month)) {
			$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_applicable_date` LIKE '".$back_month."%' ESCAPE '!' AND `t1`.`spap_is_active` = 1 AND `t1`.`spap_id` NOT IN (SELECT MIN(`t3`.`spap_id`) FROM `salary_performance_appraisal` t3 where `t1`.spap_uacc_id = `t3`.spap_uacc_id) AND `t2`.`uacc_active` = 1");
			//$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_applicable_date` LIKE '".$back_month."%' ESCAPE '!' AND `t1`.`spap_is_active` = 1 AND `t1`.`spap_id`  AND `t2`.`uacc_active` = 1");
				if ($sql_query->num_rows() > 0) {
					$return_data = $sql_query->result_array();
				}

				if(!empty($return_data)){
					foreach ($return_data as $key => $app_data) {
						$spap_id = $app_data['spap_id'];
						$spap_uacc_id = $app_data['spap_uacc_id'];
						$spap_new_salary = $app_data['spap_new_salary'];
						$spap_applicable_date = $app_data['spap_applicable_date'];

						$user_appr_data = array(
							'uacc_ext_salary' => $spap_new_salary,
						);
						$this->db->where('uacc_id', $spap_uacc_id);
						$this->db->update('user_accounts_extrainfo', $user_appr_data);
					}
					return true;
				}else{
					return FALSE;
				}			
		}else {
			return FALSE;
		}
	}

/**Cron file run for every day and update if user salary not match*/
	/*function cron_month(){
		$return_data = array();
		
		$current_day = date("d");
		//$current_day = "13";
		//$back_month = "1980-09";
		$performance_appraisal_cron_day = $this->config->item("performance_appraisal_cron_day");
		if(!empty($current_day)){
			if($current_day <= $performance_appraisal_cron_day){
				$back_month = date("Y-m", strtotime("-1 months"));
				$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_applicable_date` LIKE '".$back_month."%' ESCAPE '!' AND `t1`.`spap_is_active` = 1 AND `t1`.`spap_id` NOT IN (SELECT MIN(`t3`.`spap_id`) FROM `salary_performance_appraisal` t3 where `t1`.spap_uacc_id = `t3`.spap_uacc_id) AND `t2`.`uacc_active` = 1");
			}else{
				$current_month = date("Y-m");
				$sql_query = $this->db->query("SELECT `t1`.*, `t2`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` FROM `salary_performance_appraisal` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`spap_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`spap_applicable_date` LIKE '".$current_month."%' ESCAPE '!' AND `t1`.`spap_is_active` = 1 AND `t1`.`spap_id` NOT IN (SELECT MIN(`t3`.`spap_id`) FROM `salary_performance_appraisal` t3 where `t1`.spap_uacc_id = `t3`.spap_uacc_id) AND `t2`.`uacc_active` = 1");
			}

				if ($sql_query->num_rows() > 0) {
					$return_data = $sql_query->result_array();
				}

				if(!empty($return_data)){
					foreach ($return_data as $key => $app_data) {
						$spap_id = $app_data['spap_id'];
						$spap_uacc_id = $app_data['spap_uacc_id'];
						$spap_new_salary = $app_data['spap_new_salary'];
						$spap_applicable_date = $app_data['spap_applicable_date'];

						$this->db->select("t1.uacc_ext_salary");
						$this->db->from('user_accounts_extrainfo t1');
						$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');
						$this->db->where('t1.uacc_id', $spap_uacc_id);
						$this->db->where('t2.uacc_active', TRUE);
						$query = $this->db->get();
						$return_data = $query->row();
						$user_current_ctc = $return_data->uacc_ext_salary;

						if($user_current_ctc != $spap_new_salary){

							$user_appr_data = array(
								'uacc_ext_salary' => $spap_new_salary,
							);
							$this->db->where('uacc_id', $spap_uacc_id);
							$this->db->update('user_accounts_extrainfo', $user_appr_data);
						}	
					}
					return true;
				}else{
					return FALSE;
				}

		}	
	}*/


}
