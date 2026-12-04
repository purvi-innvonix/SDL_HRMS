<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class User_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_10";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	/* ---- Server-side DataTables support for the user list (avoids rendering
	       1500+ rows client-side; only one page is fetched per request). ---- */

	var $user_dt_column_order = array(
		0 => 't1.first_name',
		1 => 't1.uacc_email',
		2 => 't1.first_name',
		3 => 't4.desg_name',
		4 => 't1.first_name',
		5 => 't2.uacc_ext_join_date',
		6 => 't1.first_name',
	);

	var $user_dt_column_search = array(
		't1.uacc_email',
		't1.first_name',
		't1.last_name',
		't4.desg_name',
		't3.dept_name',
	);

	private function _get_datatables_query_users($user_status_get = NULL, $user_suspend_get = NULL) {
		$this->db->select(
			"t1.*, t2.uacc_ext_join_date, t2.uacc_dob, t2.uacc_anniversary_dt,
			t2.uacc_ext_report_to_uacc_fk, t2.uacc_ext_salary_classes,
			t2.uacc_ext_join_status, t2.uacc_ext_designation_list,
			t3.dept_id, t3.dept_name, t4.desg_id, t4.desg_name,
			t4.updated_date, t5.current_experience",
			FALSE
		);
		$this->db->from("user_accounts t1");
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
		$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
		$this->db->join('user_account_view t5', 't1.uacc_id = t5.uacc_id', "inner");

		/* Active / Inactive filter */
		if (!empty($user_status_get)) {
			$this->db->where('t1.uacc_active', 0);
		} else {
			$this->db->where('t1.uacc_active', 1);
		}

		/* Block / Unblock filter */
		if (!empty($user_suspend_get)) {
			$this->db->group_start();
			$this->db->where('t1.uacc_suspend', 1);
			$this->db->or_where('t1.uacc_suspend', NULL);
			$this->db->group_end();
		} else {
			$this->db->where('t1.uacc_suspend', 0);
		}

		$this->db->where("t1.uacc_id <>", $this->auth->get_user_id());

		/* Global search */
		$search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
		if (!empty($search)) {
			$this->db->group_start();
			$first = TRUE;
			foreach ($this->user_dt_column_search as $item) {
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
		if (isset($_POST['order']) && isset($_POST['order']['0']['column'])) {
			$col_index = intval($_POST['order']['0']['column']);
			$dir = (isset($_POST['order']['0']['dir']) && $_POST['order']['0']['dir'] === 'desc') ? 'desc' : 'asc';
			$order_col = isset($this->user_dt_column_order[$col_index]) ? $this->user_dt_column_order[$col_index] : 'first_name';
			$this->db->order_by($order_col, $dir);
		} else {
			$this->db->order_by('t1.first_name', 'asc');
		}
	}

	function get_datatables_users($user_status_get = NULL, $user_suspend_get = NULL) {
		$this->_get_datatables_query_users($user_status_get, $user_suspend_get);
		if (isset($_POST['length']) && intval($_POST['length']) != -1) {
			$this->db->limit(intval($_POST['length']), intval($_POST['start']));
		}
		return $this->db->get()->result_array();
	}

	function count_filtered_users($user_status_get = NULL, $user_suspend_get = NULL) {
		$this->_get_datatables_query_users($user_status_get, $user_suspend_get);
		return $this->db->get()->num_rows();
	}

	/* Bulk-load groups for a specific set of user ids (one query per page). */
	function get_groups_for_users($user_ids = array()) {
		$return_data = array();
		if (empty($user_ids) || !is_array($user_ids)) {
			return $return_data;
		}
		$this->db->select("t1.ugrp_id, t1.ugrp_name, t1.ugrp_admin, t2.ugrpu_uacc_fk");
		$this->db->from('user_groups t1');
		$this->db->join('user_group_users t2', 't1.ugrp_id = t2.ugrpu_ugrp_fk', 'inner');
		$this->db->where("t1.is_delete", FALSE);
		$this->db->where_in("t2.ugrpu_uacc_fk", $user_ids);
		$this->db->order_by('t1.ugrp_id', 'DESC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $group_value) {
				$return_data[$group_value["ugrpu_uacc_fk"]][$group_value["ugrp_id"]] = array(
					"ugrp_id" => $group_value["ugrp_id"],
					"ugrp_name" => $group_value["ugrp_name"],
					"ugrp_admin" => $group_value["ugrp_admin"],
				);
			}
		}
		return $return_data;
	}

	function post($modal_data = NULL) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];
		if (isset($modal_data) && intval($modal_data)) {
			$email = $this->input->post('uacc_email');
			$email = $email."@innvonix.com";
			$username = $this->input->post('uacc_email');
			$username = $username."@innvonix.com";
			$password = 'G6}yJBTD(W{8Krmn';
			$user_data = FALSE;
			//$group_id = $this->input->post('user_group');
			$group_id = $this->get_user_default_role();
			$activate = ((isset($_POST["uacc_active"]) && intval($_POST["uacc_active"]) === intval(1)) ? TRUE : FALSE);
			$uacc_ext_join_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_join_date"));
			$temp_uacc_ext_resignation_date = $this->input->post("uacc_ext_resignation_date");
			$uacc_ext_join_status = $this->input->post("uacc_ext_join_status");
			$uacc_ext_probation_date = $this->input->post("uacc_ext_probation_date");
			//$uacc_ext_join_status = 2;
			//join status
			if(isset($uacc_ext_join_status) && ($uacc_ext_join_status == 3)){
				$_POST['probation_leave'] = 0;
			}else{
				$uacc_ext_join_status = 2;
			}
			if (isset($temp_uacc_ext_resignation_date) && !empty($temp_uacc_ext_resignation_date)) {
				$uacc_ext_resignation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_resignation_date"));

				if ($uacc_ext_resignation_date < $uacc_ext_join_date) {
					$this->auth->set_error_message("Resignation end date is less then the join date");
					return false;
				}
			}

			//if by default user role is not selected then display error message
			if(empty($group_id)){
				$this->auth->set_error_message("Please select default role from roles in admin setting");
				return false;
			}

			if(isset($uacc_ext_probation_date) && !empty($uacc_ext_probation_date)){
				$uacc_ext_probation_date = DateTime::createFromFormat('d-m-Y', $uacc_ext_probation_date);
				$uacc_ext_probation_date = $uacc_ext_probation_date->format("Y-m-d");
			}/*else{
				$uacc_ext_probation_date = NULL;
			}*/

			$offer_letter_date = $this->input->post("offer_letter_date");
			if(isset($offer_letter_date) && !empty($offer_letter_date)){
				$offer_letter_date = DateTime::createFromFormat('d-m-Y', $offer_letter_date);
				$offer_letter_date = $offer_letter_date->format("Y-m-d");
			}else{
				$offer_letter_date = NULL;
			}

			$document_needed = $this->input->post("document_needed");
			$document_submitted_date = $this->input->post("document_submitted_date");
			if(isset($document_submitted_date) && !empty($document_submitted_date)){
				$document_submitted_date = DateTime::createFromFormat('d-m-Y', $document_submitted_date);
				$document_submitted_date = $document_submitted_date->format("Y-m-d");
			}else{
				$document_submitted_date = NULL;
			}

			$type_of_document_data = $this->input->post("type_of_document");
			if(isset($type_of_document_data) && !empty($type_of_document_data)){
				$type_of_document = $type_of_document_data;
			}else{
				$type_of_document = NULL;
			}

			$committed_doc_return_date = $this->input->post("committed_doc_return_date");
			if(isset($committed_doc_return_date) && !empty($committed_doc_return_date)){
				$committed_doc_return_date = DateTime::createFromFormat('d-m-Y', $committed_doc_return_date);
				$committed_doc_return_date = $committed_doc_return_date->format("Y-m-d");
			}else{
				$committed_doc_return_date = NULL;
			}

			$uacc_dob = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_dob"));
			$uacc_ext_salary = $this->input->post('uacc_ext_salary');

			$temp_uacc_ext_deduction_policy = $this->input->post("uacc_ext_deduction_policy");
			$temp_uacc_ext_deduction_end_date = $this->input->post("uacc_ext_deduction_end_date");
			$temp_uacc_ext_deduction_rate = $this->input->post("uacc_ext_deduction_rate");
			$uacc_ext_deduction_policy = false;
			$uacc_ext_deduction_end_date = null;
			$uacc_ext_deduction_rate = null;
			if (isset($temp_uacc_ext_deduction_end_date) && !empty($temp_uacc_ext_deduction_end_date)) {
				$uacc_ext_deduction_end_date = DateTime::createFromFormat('m-Y', $temp_uacc_ext_deduction_end_date);
				$uacc_ext_deduction_end_date = $uacc_ext_deduction_end_date->format("Y-m-01");
				$uacc_ext_deduction_end_date = DateTime::createFromFormat('Y-m-d', $uacc_ext_deduction_end_date);
			}

			if (isset($temp_uacc_ext_deduction_rate) && !empty($temp_uacc_ext_deduction_rate)) {
				$uacc_ext_deduction_rate = floatval($this->input->post("uacc_ext_deduction_rate"));
			}
			if (isset($temp_uacc_ext_deduction_policy) && boolval($temp_uacc_ext_deduction_policy)) {
				$uacc_ext_deduction_policy = boolval($temp_uacc_ext_deduction_policy);
				if (isset($uacc_ext_deduction_end_date) && !empty($uacc_ext_deduction_end_date)) {
					if (!($uacc_ext_join_date <= $uacc_ext_deduction_end_date)) {
						$this->auth->set_error_message("Deduction end date is greater then the join date");
						return false;
					}
				} else {
					$this->auth->set_error_message("Deduction end date is require for salary deduction policy");
					return false;
				}

				if (!(isset($uacc_ext_deduction_rate) && !empty($uacc_ext_deduction_rate) && floatval($uacc_ext_deduction_rate) > 0)) {
					$this->auth->set_error_message("Enter valid deduction rate");
					return false;
				}
			}

			$assets_list = $modal_data["assets_list"];
			$attribute_list = $modal_data["attribute_list"];
			$is_assets_available = $modal_data["is_assets_available"];

			$attribute_input_data = array();

			//$this->db->trans_begin();

			$response = $this->auth->insert_user($email, $username, $password, $user_data, $group_id, $activate);

			if (isset($response) && !empty($response)) {
				if (isset($modal_data['profile_picture']) && !empty($modal_data['profile_picture'])) {
					$profile_picture = $modal_data['profile_picture']['file_name'];
					$this->db->select('profile_picture');
					$this->db->where('uacc_id', $response);
					$this->db->from('user_accounts');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
						$profile_picture_old = $return_data[0]['profile_picture'];
						if (isset($profile_picture_old) && !empty($profile_picture_old)) {
							if (file_exists(FCPATH . $this->config->item("profile_path") . $profile_picture_old)) {
								unlink(FCPATH . $this->config->item("profile_path") . $profile_picture_old);
							}
						}
					}
				}

				if (isset($modal_data['uacc_ext_default_sign']) && !empty($modal_data['uacc_ext_default_sign'])) {
					$uacc_ext_default_sign = $modal_data['uacc_ext_default_sign']['file_name'];
					$this->db->select('uacc_ext_default_sign');
					$this->db->where('uacc_id', $response);
					$this->db->from('user_accounts_extrainfo');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
						$uacc_ext_default_sign_old = $return_data[0]['uacc_ext_default_sign'];
						if (isset($uacc_ext_default_sign_old) && !empty($uacc_ext_default_sign_old)) {
							if (file_exists(FCPATH . $this->config->item("profile_path") . $uacc_ext_default_sign_old)) {
								unlink(FCPATH . $this->config->item("profile_path") . $uacc_ext_default_sign_old);
							}
						}
					}
				}

				//if ($this->assign_leave_quarter_2($this->input->post("probation_leave"), $uacc_ext_join_date->format("Y-m-d"), $uacc_ext_join_date->format("Y-m-d"), $response)) {
					//$this->db->trans_begin();
				if ($this->probationLeave($this->input->post("probation_leave"),$this->input->post("intern_leave"), $uacc_ext_join_date->format("Y-m-d"), $uacc_ext_join_date->format("Y-m-d"), $response)){
					$this->db->trans_begin();

					if (isset($_POST['emp_id']) && !empty($_POST['emp_id'])) {
						$_POST['emp_id'] = str_replace("_", "", $_POST['emp_id']);
					}
					
					// $generateUUID = uniqid(); //Generate UUID of ADD TO NIMS STEP
					$generateUUID = generate_uuid(); // new generate uuid code added for PMS

					$user_data = array(
						'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? ucfirst($_POST['first_name']) : NULL),
						'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? ucfirst($_POST['last_name']) : NULL),
						'middle_name' => ((isset($_POST['middle_name']) && !is_null($_POST['middle_name'])) ? ucfirst($_POST['middle_name']) : NULL),
						'emp_id' => ((isset($_POST['emp_id']) && !is_null($_POST['emp_id'])) ? $_POST['emp_id'] : NULL),
						'hrm_card_id' => ((isset($_POST['hrm_card_id']) && !is_null($_POST['hrm_card_id'])) ? $_POST['hrm_card_id'] : NULL),
						'uacc_personal_email' => ((isset($_POST['cand_email']) && !is_null($_POST['cand_email'])) ? $_POST['cand_email'] : NULL),
						'uacc_cand_id' => ((isset($_POST['cand_id']) && !is_null($_POST['cand_id'])) ? $_POST['cand_id'] : $response),
						'profile_picture' => ((isset($profile_picture) && !empty($profile_picture)) ? $profile_picture : NULL),
						"uacc_updated_date" => date("Y-m-d H:i:s"),
						"uuid" => $generateUUID, //insert UUID to database
					);
					$this->db->where("uacc_id", $response);
					$this->db->update("user_accounts", $user_data);

					if (isset($attribute_list) && !empty($attribute_list)) {
						foreach ($attribute_list as $attr_key => $attr_value) {
							$field = strval($attr_value["aatb_id"]);
							$field_value = NULL;
							foreach ($_POST as $post_key => $post_value) {
								if (intval($field) === intval($post_key)) {
									$field_value = strval($this->input->post($field));
								}
							}
							array_push($attribute_input_data, array('field' => $field, 'field_value' => $field_value));
						}
					}

					if( isset($_POST['uacc_ext_spouse_dob']) && !is_null($_POST['uacc_ext_spouse_dob']) && !empty($_POST['uacc_ext_spouse_dob']) ){
					    $uacc_ext_spouse_dob = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_spouse_dob"));
					    $uacc_ext_spouse_dob = $uacc_ext_spouse_dob->format("Y-m-d");
					}else{
					    $uacc_ext_spouse_dob = NULL;
					}

					/**Change Date formate in anniversary date */
					if( isset($_POST['uacc_anniversary_dt']) && !is_null($_POST['uacc_anniversary_dt']) && !empty($_POST['uacc_anniversary_dt']) ){
						$uacc_anniversary_dt = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_anniversary_dt"));
						$uacc_anniversary_dt = $uacc_anniversary_dt->format("Y-m-d");
					}else{
						$uacc_anniversary_dt = NULL;
					}

					//convert next increment date 
					$next_increment_date = $this->input->post("next_increment_date");
					if(isset($next_increment_date) && !empty($next_increment_date)){
						$spap_next_increment_date = DateTime::createFromFormat('d-m-Y H:i:s', "1-" . $this->input->post("next_increment_date", TRUE) . " " . "00:00:00");
					}

					$user_data = array(
						"uacc_id" => $response,
						'uuid' => $generateUUID, // This is uuid added while adding new user to NIMS
						'uacc_ext_designation' => $this->input->post("uacc_ext_designation"),
						'uacc_ext_dept_id' => $this->input->post("uacc_ext_dept_id"),
						"uacc_ext_report_to_uacc_fk" => $this->input->post("uacc_ext_report_to_uacc_fk"),
						'uacc_ext_user_exp_year' => $this->input->post("uacc_ext_user_exp_year"),
						'uacc_ext_user_exp_month' => $this->input->post("uacc_ext_user_exp_month"),
						'uacc_ext_contact_no1' => $this->input->post("uacc_ext_contact_no1"),
						"uacc_dob" => ((isset($uacc_dob) && !empty($uacc_dob)) ? $uacc_dob->format("Y-m-d") : NULL),
						'uacc_ext_default_sign' => ((isset($uacc_ext_default_sign) && !empty($uacc_ext_default_sign)) ? $uacc_ext_default_sign : NULL),
						'uacc_ext_join_date' => $uacc_ext_join_date->format("Y-m-d"),
						'uacc_ext_join_status' => $uacc_ext_join_status,
						'uacc_ext_probation_date' => $uacc_ext_probation_date,
						'uacc_ext_offered_salary' => $this->input->post("uacc_ext_offered_salary"),
						'offer_letter_date' => $offer_letter_date,
						'document_needed' => $document_needed,
						'document_submitted_date' => $document_submitted_date,
						'type_of_document' => $type_of_document,
						'doc_return_after' => $this->input->post("doc_return_after"),
						'committed_doc_return_date' => $committed_doc_return_date,
						'offer_note' => htmlspecialchars($this->input->post("offer_note")),
						'uacc_ext_salary_classes' => $this->input->post("uacc_ext_salary_classes"),
						'uacc_ext_salary' => $uacc_ext_salary,
						'uacc_ext_next_increment' => $this->input->post("uacc_ext_next_increment"),
						'uacc_ext_next_increment_date' => $spap_next_increment_date->format("Y-m-d"),
						'uacc_ext_deduction_policy' => $uacc_ext_deduction_policy,
						'uacc_ext_deduction_end_date' => ((isset($uacc_ext_deduction_end_date) && !empty($uacc_ext_deduction_end_date)) ? $uacc_ext_deduction_end_date->format("Y-m-d") : NULL),
						'uacc_ext_deduction_rate' => $uacc_ext_deduction_rate,
						'uacc_ext_assets_attribute_value' => serialize($attribute_input_data),
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->insert("user_accounts_extrainfo", $user_data);
					$user_data = array(
						'spap_uacc_id' => $response,
						'spap_applicable_date' => $uacc_ext_join_date->format("Y-m-d"),
						'spap_old_salary' => $uacc_ext_salary,
						'spap_increment_type' => intval(1),
						'spap_increment_percentage' => intval(0),
						'spap_increment_amount' => intval(0),
						'spap_new_salary' => $uacc_ext_salary,
						'spap_next_increment_date' => $spap_next_increment_date->format("Y-m-d"),
						'spap_created_by' => $user_id,
						'spap_updated_by' => $user_id,
						"spap_created_date" => date("Y-m-d H:i:s"),
						"spap_updated_date" => date("Y-m-d H:i:s"),
						"spap_is_active" => TRUE,
					);

					$return_value = $this->db->insert("salary_performance_appraisal", $user_data);

					//Salary details add
					if($this->userSalaryDetails($response, $uacc_ext_salary, $this->input->post("uacc_ext_salary_classes"))){
					}else{
						$this->auth->set_error_message("Error while inserting salary details");
						return FALSE;
					}

					//Move AWS candidate resume and result folder to employeee folder
					$this->aws_move_candidate_employee($response, $_POST['cand_id']);

					// Federal Tax Withholding data for the new join user 
					$tdsGenerate = GenerateTDSYear(NULL, NULL, NULL , $response);
					if(!$tdsGenerate){
						$this->auth->set_error_message("Error while Generating TDS");
					}

					// Generate user working days of that particular month
					$working_days = generateWorkingDays($response , $generateUUID);
					if(!$working_days){
						$this->auth->set_error_message("Error while Generating User working days");
					}

					// Assign user default role for PMS 
					$assignDefaultRole = assignDefaultRole($generateUUID);
					if(!$assignDefaultRole){
						$this->auth->set_error_message("Error while Assigning Default Role");
					}

					if ($this->db->trans_status() === FALSE) {
						$this->db->trans_rollback();
						$this->auth->set_error_message("Error into inserting data");
					} else {
						$this->db->trans_commit();
						$return_value = TRUE;
					}
				} else {
					$this->db->where('uacc_id', $response);
					$this->db->delete('user_accounts');
					$this->auth->set_error_message("Something went to wrong in leave quarter allocation");
				}
			}
		} else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}
		return $return_value;
	}

	//Move AWS candidate resume and result folder to employeee folder
	function aws_move_candidate_employee($uacc_id = NULL, $uacc_cand_id = NULL){
		$return_data = FALSE;
		//copy and move candidate aws folder to employee aws folder
		if($uacc_id && $uacc_cand_id){
			$letter_docs = array();
			$store_array = array();
			$get_cand_data = get_candidate_data($uacc_cand_id);
			$get_candidate_data = $get_cand_data[0];
			$aws_applicant_folder_name = $this->applicant_folder_name;
			$aws_employee_folder_name = $this->employee_folder_name;
			$cand_aws_folder = $get_candidate_data['cand_aws_folder'];
			$emp_s3_aws_folder = str_replace($aws_applicant_folder_name,$aws_employee_folder_name, $cand_aws_folder);
			$cand_resume = $get_candidate_data['cand_resume'];
			$cand_result = $get_candidate_data['cand_result'];
			$cand_offer_letter = $get_candidate_data['cand_offer_letter'];
			$cand_offer_letterhead = $get_candidate_data['cand_offer_letter_image'];
			
			if(!empty($cand_resume)){
				array_push($letter_docs,$cand_resume);
				array_push($store_array,$get_candidate_data['cand_resume']);
			}

			if(!empty($cand_result)){
				array_push($letter_docs,$cand_result);
				array_push($store_array,$cand_result);
			}

			if(!empty($cand_offer_letter)){
				array_push($store_array,$cand_offer_letter);
			}
			if(!empty($cand_offer_letterhead)){
				array_push($store_array,$cand_offer_letterhead);
			}

			if(!empty($store_array)){
				foreach ($store_array as $key => $aws_doc) {
					$src_s3_file = $dest_s3_file = NULL;
					if($aws_doc){
						if(ENVIRONMENT == "production"){
							//copy candidate aws folder and paste employee aws folder
							$src_s3_file = $cand_aws_folder.$aws_doc;
							$dest_s3_file = $emp_s3_aws_folder.$aws_doc;
							$copy_aws_file = $this->s3_upload->copy_s3_file($src_s3_file, $dest_s3_file);
							if($copy_aws_file){
								//remove aws candidate folder
								$remove_aws_file = $this->s3_upload->delete_s3_file($src_s3_file);
							}
						}else{
							if(!empty($emp_s3_aws_folder)){
								$desination_path = $this->config->item("user_letters_path");
								$src_s3_file = $desination_path.$cand_aws_folder.$aws_doc;
								if (!file_exists($desination_path)) {
									mkdir($desination_path);
								}
								$get_ex_folder = explode("/",$emp_s3_aws_folder);
								$main_folder = $get_ex_folder[0];
								$main_folder = rtrim($main_folder, '/') . '/';
								$desination_path = $desination_path . $main_folder;
								if (!file_exists($desination_path)) {
									mkdir($desination_path);
								}
								$sub_folder = $get_ex_folder[1];
								$sub_folder = rtrim($sub_folder, '/') . '/';
								$desination_path = $desination_path.$sub_folder;
								if (!file_exists($desination_path)) {
									mkdir($desination_path);
								}
								$dest_s3_file = $desination_path.$aws_doc;
								rename($src_s3_file, $dest_s3_file);
							}
						}
					}
				}
			}

			$aws_employee_folder = array(
				"uacc_aws_folder" => $emp_s3_aws_folder,
			);
			$this->db->where("uacc_id", $uacc_id);
			$update_user_acc = $this->db->update('user_accounts', $aws_employee_folder);

			if($update_user_acc){
				//Update folder name in candidate table
				$candidate_aws_folder = array(
					"cand_aws_folder" => $emp_s3_aws_folder,
				);
				$this->db->where("cand_id", $uacc_cand_id);
				$this->db->update('candidate', $candidate_aws_folder);

				//insert Resume and Result, offer letter, offer letterhead docuemnt to user_letters table
				if($letter_docs){
					$this->load->helper('string');
					$uniqString = $uacc_id.'_'.random_string('sha1', 16);
					foreach ($letter_docs as $key => $doc_name) {
						if($doc_name){
							$letter_data[] = array(
								'uacc_id' => $uacc_id,
								'cand_id' => $uacc_cand_id,
								'doc_name' => $doc_name,
								'uniq_letter_id' => $uniqString,
								'created_by' => $this->current_user["uacc_id"],
								'updated_by' => $this->current_user["uacc_id"],
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}
					}
					$this->db->insert_batch('user_letters', $letter_data);
				}

				//Update offer letter documents user_letters table
				$offer_letter_update = array(
					'uacc_id' => $uacc_id,
					'updated_by' => $this->current_user["uacc_id"],
					'updated_date' => date("Y-m-d H:i:s"),
				);
				
				$this->db->where("cand_id", $uacc_cand_id);
				$this->db->where("letter_type_key", $this->offer_letter_key);
				$this->db->update('user_letters', $offer_letter_update);

				//Update folder name in candidate apply table
				$canda_apply_aws_folder = array(
					"canda_aws_folder" => $emp_s3_aws_folder,
				);
				$this->db->where("canda_aws_folder", $cand_aws_folder);
				$this->db->update('candidate_apply', $canda_apply_aws_folder);
			}
			$return_data = TRUE;
		}
		return $return_data;
	}

	function update_basic_detail($modal_data = NULL) {
		if (isset($modal_data) && intval($modal_data)) {
			$is_admin = $this->auth->is_admin();
			$child1 = $this->user_m->child["cnt_10_5"]['childs']['cnt_10_5_3'];

			$user_id = intval($modal_data["user_id"]);
			$uacc_ext_resignation_date = NULL;
			$user_old_data = get_user_profile($user_id);

			$user_status_data = get_user_status($user_id);
			$user_status = $user_status_data['uacc_ext_join_status'];
			if (($user_status == '1') && ($this->input->post("uacc_ext_join_status") == '2')) {
				$this->auth->set_error_message("Confirmed user can not back to probation period");
				return false;
			}elseif(($user_status == '1') && ($this->input->post("uacc_ext_join_status") == '3')){
				$this->auth->set_error_message("Confirmed user can not back to intern period");
				return false;
			}elseif(($user_status == '2') && ($this->input->post("uacc_ext_join_status") == '3')){
				$this->auth->set_error_message("On Probation user can not back to intern period");
				return false;
			}

			//if admin then get field post joining date,else old joining date
			if($is_admin){
				$uacc_ext_join_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_join_date"));
			}elseif(isset($_POST['emp_edit']) && !empty($_POST['emp_edit']) && !$is_admin){
				$uacc_ext_join_date = DateTime::createFromFormat('Y-m-d', $user_old_data['uacc_ext_join_date']);
			}

			$uacc_ext_confirmation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_confirmation_date"));
			$uacc_ext_salary = $this->input->post('uacc_ext_salary');

			$temp_uacc_ext_resignation_date = $this->input->post("uacc_ext_resignation_date");
			if (isset($temp_uacc_ext_resignation_date) && !empty($temp_uacc_ext_resignation_date)) {

				$uacc_ext_resignation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_resignation_date"));
				if (isset($uacc_ext_confirmation_date) && !empty($uacc_ext_confirmation_date)) {
					if ($uacc_ext_resignation_date < $uacc_ext_confirmation_date) {
						$this->auth->set_error_message("Resignation end date is less then the confirmation date");
						return false;
					}
				} else if ($uacc_ext_resignation_date < $uacc_ext_join_date) {
					$this->auth->set_error_message("Resignation end date is less then the join date");
					return false;
				} else {

				}
			}

			$temp_uacc_ext_deduction_policy = $this->input->post("uacc_ext_deduction_policy");
			$temp_uacc_ext_deduction_end_date = $this->input->post("uacc_ext_deduction_end_date");
			$temp_uacc_ext_deduction_rate = $this->input->post("uacc_ext_deduction_rate");
			$uacc_ext_deduction_policy = false;
			$uacc_ext_deduction_end_date = null;
			$uacc_ext_deduction_rate = null;
			if (isset($temp_uacc_ext_deduction_end_date) && !empty($temp_uacc_ext_deduction_end_date)) {
				$uacc_ext_deduction_end_date = DateTime::createFromFormat('m-Y', $temp_uacc_ext_deduction_end_date);
				$uacc_ext_deduction_end_date = $uacc_ext_deduction_end_date->format("Y-m-01");
				$uacc_ext_deduction_end_date = DateTime::createFromFormat('Y-m-d', $uacc_ext_deduction_end_date);
			}
			if (isset($temp_uacc_ext_deduction_rate) && !empty($temp_uacc_ext_deduction_rate)) {
				$uacc_ext_deduction_rate = floatval($this->input->post("uacc_ext_deduction_rate"));
			}

			if (isset($temp_uacc_ext_deduction_policy) && boolval($temp_uacc_ext_deduction_policy)) {
				$uacc_ext_deduction_policy = boolval($temp_uacc_ext_deduction_policy);
				if (isset($uacc_ext_deduction_end_date) && !empty($uacc_ext_deduction_end_date)) {
					if ($uacc_ext_join_date > $uacc_ext_deduction_end_date) {
						$this->auth->set_error_message("Deduction end date is greater then the join date");
						return false;
					}
				} else {
					$this->auth->set_error_message("Deduction end date is require for salary deduction policy");
					return false;
				}

				if (!(isset($uacc_ext_deduction_rate) && !empty($uacc_ext_deduction_rate) && floatval($uacc_ext_deduction_rate) > 0)) {
					$this->auth->set_error_message("Enter valid deduction rate");
					return false;
				}
			}

			if (isset($_POST['emp_edit']) && !is_null($_POST['emp_edit']) && $is_admin ) {
				$user_data = array(
					'uacc_group' => $_POST["user_group"],
					"uacc_updated_date" => date("Y-m-d H:i:s"),
				);
			} else {
				$user_data = array(
					"uacc_updated_date" => date("Y-m-d H:i:s"),
				);
			}

			if ($this->auth->update_user($user_id, $user_data)) {
				$uacc_ext_default_sign = '';
				if (isset($modal_data['uacc_ext_default_sign']) && !empty($modal_data['uacc_ext_default_sign'])) {
					$uacc_ext_default_sign = $modal_data['uacc_ext_default_sign']['file_name'];

					$this->db->select('uacc_ext_default_sign');
					$this->db->where('uacc_id', $user_id);
					$this->db->from('user_accounts_extrainfo');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
						$uacc_ext_default_sign_old = $return_data[0]['uacc_ext_default_sign'];

						if (isset($uacc_ext_default_sign_old) && !empty($uacc_ext_default_sign_old)) {
							if (file_exists(FCPATH . $this->config->item("signature_path") . $uacc_ext_default_sign_old)) {
								unlink(FCPATH . $this->config->item("signature_path") . $uacc_ext_default_sign_old);
							}
						}
					}
				}

				$profile_picture = '';
				if (isset($modal_data['profile_picture']) && !empty($modal_data['profile_picture'])) {
					$profile_picture = $modal_data['profile_picture']['file_name'];

					$this->db->select('profile_picture');
					$this->db->where('uacc_id', $user_id);
					$this->db->from('user_accounts');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->result_array();
						$profile_picture_old = $return_data[0]['profile_picture'];

						if (isset($profile_picture_old) && !empty($profile_picture_old)) {
							if (file_exists(FCPATH . $this->config->item("profile_path") . $profile_picture_old)) {
								unlink(FCPATH . $this->config->item("profile_path") . $profile_picture_old);
							}
						}
					}
				}

				 /**Update Bank details from User side before user unblock */
				 	$this->db->select('uacc_suspend');
					$this->db->where('uacc_id', $user_id);
					$this->db->from('user_accounts');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$return_data = $sql_query->row();
						$uacc_suspend_status = $return_data->uacc_suspend;
					
						//when new user is blocked suspend = null and make user unblocked after field fill up	
						if(is_null($uacc_suspend_status) && !is_numeric($uacc_suspend_status) && $_POST['profile_edit']){
							$bank_data = array(
								'uacc_ext_bank_username' => strtoupper($this->input->post("uacc_ext_bank_username")),
								'uacc_ext_bank_name' => strtoupper($this->input->post("uacc_ext_bank_name")),
								'uacc_ext_bank_branch_name' => strtoupper($this->input->post("uacc_ext_bank_branch_name")),
								'uacc_ext_bank_acc_no' => $this->input->post("uacc_ext_bank_acc_no"),
								'uacc_ext_bank_isfc_code' => strtoupper($this->input->post("uacc_ext_bank_isfc_code")),
								"updated_date" => date("Y-m-d H:i:s"),
							);
								$this->db->where("uacc_id", $user_id);
								$this->db->update("user_accounts_extrainfo", $bank_data);

								$suspend_data = array(
									'uacc_suspend' => 0,
								);
								$this->db->where("uacc_id", $user_id);
								$this->db->update("user_accounts", $suspend_data);
						}
					}
				 /**End code */

				 /** if add employee leaving date then make hrm card id blank*/
				 $emp_leaving_date = NULL;
				if ((!empty($_POST['emp_leaving_date']) && isset($_POST['emp_leaving_date'])) && !isset($_POST['uacc_active']) ) {
					$emp_leaving_date_rec = DateTime::createFromFormat('d-m-Y', $this->input->post("emp_leaving_date"));
					$emp_leaving_date = $emp_leaving_date_rec->format("Y-m-d");
					//$_POST['hrm_card_id'] = NULL;
				}else if((!empty($_POST['other_reason']) && isset($_POST['other_reason'])) &&  !isset($_POST['uacc_active']) ){
					//$_POST['hrm_card_id'] = NULL;
				}
				/**End code of employee leaving date */
				//echo "<pre>";print_r($_POST);exit;

				$this->db->trans_begin();
				if (isset($_POST['emp_id']) && !empty($_POST['emp_id'])) {
					$_POST['emp_id'] = str_replace("_", "", $_POST['emp_id']);
				}
				if (isset($_POST['emp_edit']) && !is_null($_POST['emp_edit']) && $is_admin ) {
					$user_data = array(
						'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? ucfirst($_POST['first_name']) : NULL),
						'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? ucfirst($_POST['last_name']) : NULL),
						'middle_name' => ((isset($_POST['middle_name']) && !is_null($_POST['middle_name'])) ? ucfirst($_POST['middle_name']) : NULL),
						'emp_id' => ((isset($_POST['emp_id']) && !is_null($_POST['emp_id'])) ? $_POST['emp_id'] : NULL),
						//'uacc_active' => ((isset($_POST['uacc_active']) && !is_null($_POST['uacc_active'])) ? $_POST['uacc_active'] : 0),
						//'uacc_suspend' => ((isset($_POST['uacc_suspend'])) ? 0 : 1),
						//'hrm_card_id' => ((isset($_POST['hrm_card_id']) && !is_null($_POST['hrm_card_id'])) ? $_POST['hrm_card_id'] : NULL),
						'uacc_personal_email' => ((isset($_POST['cand_email']) && !is_null($_POST['cand_email'])) ? $_POST['cand_email'] : NULL),
						"uacc_updated_date" => date("Y-m-d H:i:s"),
					);
				} elseif(!isset($_POST['emp_edit']) && empty($_POST['emp_edit'])) {
					$user_data = array(
						'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? ucfirst($_POST['first_name']) : NULL),
						'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? ucfirst($_POST['last_name']) : NULL),
						'middle_name' => ((isset($_POST['middle_name']) && !is_null($_POST['middle_name'])) ? ucfirst($_POST['middle_name']) : NULL),
						'uacc_personal_email' => ((isset($_POST['cand_email']) && !is_null($_POST['cand_email'])) ? $_POST['cand_email'] : NULL),
						"uacc_updated_date" => date("Y-m-d H:i:s"),
					);
				}

				//for status and HRM card updated as per new permission (By Happy)
				$child_status = $this->child["cnt_10_9"];
    			$child_status_edit = $child_status['childs']['cnt_10_9_3'];
				if(isset($_POST['emp_edit']) && !is_null($_POST['emp_edit'])){
					if($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"]) || $is_admin){
						$user_data['uacc_active'] = ((isset($_POST['uacc_active']) && !is_null($_POST['uacc_active'])) ? $_POST['uacc_active'] : 0);
						$user_data['uacc_suspend'] = ((isset($_POST['uacc_suspend'])) ? 0 : 1);
						$user_data['hrm_card_id'] = ((isset($_POST['hrm_card_id']) && !is_null($_POST['hrm_card_id'])) ? $_POST['hrm_card_id'] : NULL);
					}
				}

				if (isset($profile_picture) && !empty($profile_picture)) {
					$user_data['profile_picture'] = $profile_picture;
				}
				$this->db->where("uacc_id", $user_id);
				$this->db->update("user_accounts", $user_data);

				$assets_list = $modal_data["assets_list"];
				$attribute_list = $modal_data["attribute_list"];
				$is_assets_available = $modal_data["is_assets_available"];
				$attribute_input_data = array();

				if (isset($attribute_list) && !empty($attribute_list)) {
					foreach ($attribute_list as $attr_key => $attr_value) {
						$field = strval($attr_value["aatb_id"]);
						$field_value = NULL;
						foreach ($_POST as $post_key => $post_value) {
							if (intval($field) === intval($post_key)) {
								$field_value = strval($this->input->post($field));
							}
						}
						array_push($attribute_input_data, array('field' => $field, 'field_value' => $field_value));
					}
				}
				$uacc_dob = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_dob"));

				if( isset($_POST['uacc_ext_spouse_dob']) && !is_null($_POST['uacc_ext_spouse_dob']) && !empty($_POST['uacc_ext_spouse_dob']) ){
					$uacc_ext_spouse_dob = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_spouse_dob"));
					$uacc_ext_spouse_dob = $uacc_ext_spouse_dob->format("Y-m-d");
				}else{
					$uacc_ext_spouse_dob = NULL;
				}

				/**Change Date formate in anniversary date */
				if( isset($_POST['uacc_anniversary_dt']) && !is_null($_POST['uacc_anniversary_dt']) && !empty($_POST['uacc_anniversary_dt']) ){
					$uacc_anniversary_dt = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_anniversary_dt"));
					$uacc_anniversary_dt = $uacc_anniversary_dt->format("Y-m-d");
				}else{
					$uacc_anniversary_dt = NULL;
				}

				if (isset($_POST['emp_edit']) && !is_null($_POST['emp_edit'])) {
					if($is_admin){
						$user_data = array(
							'uacc_dob' => $uacc_dob->format("Y-m-d"),
							'uacc_ext_designation' => $this->input->post("uacc_ext_designation"),
							'uacc_ext_dept_id' => $this->input->post("uacc_ext_dept_id"),
							'uacc_ext_join_date' => $uacc_ext_join_date->format("Y-m-d"),
							"uacc_ext_report_to_uacc_fk" => $this->input->post("uacc_ext_report_to_uacc_fk"),
							'uacc_ext_contact_no1' => $this->input->post("uacc_ext_contact_no1"),
							'uacc_ext_contact_no2' => $this->input->post("uacc_ext_contact_no2"),
							'uacc_gender' => $this->input->post("uacc_gender"),
							'uacc_ext_add1' => $this->input->post("uacc_ext_add1"),
							'uacc_ext_add2' => $this->input->post("uacc_ext_add2"),
							'uacc_ext_pan_no' => $this->input->post("uacc_ext_pan_no"),
							'uacc_ext_driving_licence' => $this->input->post("uacc_ext_driving_licence"),
							'uacc_ext_passport' => $this->input->post("uacc_ext_passport"),
							'uacc_ext_adhaar_card' => $this->input->post("uacc_ext_adhaar_card"),
							'uacc_ext_election_card' => ((isset($_POST['uacc_ext_election_card']) && !is_null($_POST['uacc_ext_election_card']) && !empty($_POST['uacc_ext_election_card'])) ? $_POST['uacc_ext_election_card'] : NULL),
							'uacc_ext_user_exp_year' => $this->input->post("uacc_ext_user_exp_year"),
							'uacc_ext_user_exp_month' => $this->input->post("uacc_ext_user_exp_month"),
							'uacc_ext_father_name' => $this->input->post("uacc_ext_father_name"),
							'uacc_ext_father_contact_no' => $this->input->post("uacc_ext_father_contact_no"),
							'uacc_ext_mother_name' => $this->input->post("uacc_ext_mother_name"),
							'uacc_ext_mother_contact_no' => ((isset($_POST['uacc_ext_mother_contact_no']) && !is_null($_POST['uacc_ext_mother_contact_no']) && !empty($_POST['uacc_ext_mother_contact_no'])) ? $_POST['uacc_ext_mother_contact_no'] : NULL),
							'uacc_ext_spouse_name' => ((isset($_POST['uacc_ext_spouse_name']) && !is_null($_POST['uacc_ext_spouse_name'])) ? $_POST['uacc_ext_spouse_name'] : NULL),
							'uacc_ext_spouse_dob' => $uacc_ext_spouse_dob,
							'uacc_anniversary_dt' => $uacc_anniversary_dt,
							//'uacc_ext_join_date' => $uacc_ext_join_date->format("Y-m-d"),
							'uacc_ext_confirmation_date' => ((isset($uacc_ext_confirmation_date) && !empty($uacc_ext_confirmation_date)) ? $uacc_ext_confirmation_date->format("Y-m-d") : NULL),
							//"uacc_ext_resignation_date" => ((isset($uacc_ext_resignation_date) && !empty($uacc_ext_resignation_date)) ? $uacc_ext_resignation_date->format("Y-m-d") : NULL),
							'uacc_ext_adhaar_card_name' => $this->input->post("uacc_ext_adhaar_card_name"),
							'uacc_ext_pan_name' => $this->input->post("uacc_ext_pan_name"),
							'uacc_ext_driving_licence_name' => $this->input->post("uacc_ext_driving_licence_name"),
							'uacc_ext_passport_name' => $this->input->post("uacc_ext_passport_name"),
							'uacc_ext_election_card_name' => $this->input->post("uacc_ext_election_card_name"),
							'uacc_ext_uan_number' => $this->input->post("uacc_ext_uan_number"),
							'uacc_esic_no' => $this->input->post("uacc_esic_no"),
							'uacc_ext_bank_username' => strtoupper($this->input->post("uacc_ext_bank_username")),
							'uacc_ext_bank_name' => strtoupper($this->input->post("uacc_ext_bank_name")),
							'uacc_ext_bank_branch_name' => strtoupper($this->input->post("uacc_ext_bank_branch_name")),
							'uacc_ext_bank_acc_no' => $this->input->post("uacc_ext_bank_acc_no"),
							'uacc_ext_bank_isfc_code' => strtoupper($this->input->post("uacc_ext_bank_isfc_code")),
							'uacc_ext_join_status' => $this->input->post("uacc_ext_join_status"),
							//'uacc_ext_probation_date' => $uacc_ext_probation_date,
							'uacc_ext_assets_attribute_value' => serialize($attribute_input_data),
							"updated_date" => date("Y-m-d H:i:s"),
						);
					}else{
						$user_data = array(
							'uacc_ext_designation' => $this->input->post("uacc_ext_designation"),
							'uacc_ext_dept_id' => $this->input->post("uacc_ext_dept_id"),
							"uacc_ext_report_to_uacc_fk" => $this->input->post("uacc_ext_report_to_uacc_fk"),
							'uacc_ext_confirmation_date' => ((isset($uacc_ext_confirmation_date) && !empty($uacc_ext_confirmation_date)) ? $uacc_ext_confirmation_date->format("Y-m-d") : NULL),
							'uacc_ext_bank_username' => strtoupper($this->input->post("uacc_ext_bank_username")),
							'uacc_ext_bank_name' => strtoupper($this->input->post("uacc_ext_bank_name")),
							'uacc_ext_bank_branch_name' => strtoupper($this->input->post("uacc_ext_bank_branch_name")),
							'uacc_ext_bank_acc_no' => $this->input->post("uacc_ext_bank_acc_no"),
							'uacc_ext_bank_isfc_code' => strtoupper($this->input->post("uacc_ext_bank_isfc_code")),
							'uacc_ext_join_status' => $this->input->post("uacc_ext_join_status"),
							//'uacc_ext_probation_date' => $uacc_ext_probation_date,
							'uacc_ext_assets_attribute_value' => serialize($attribute_input_data),
							"updated_date" => date("Y-m-d H:i:s"),
						);
					}

					//for probation status update status and probation leave
					$uacc_ext_probation_date = $this->input->post('uacc_ext_probation_date');
					if(isset($uacc_ext_probation_date) && !empty($uacc_ext_probation_date)){	
						$uacc_ext_probation_date = DateTime::createFromFormat('d-m-Y', $uacc_ext_probation_date);
						$user_data["uacc_ext_probation_date"] = $uacc_ext_probation_date->format("Y-m-d");
					}

					//When user status change from training to On probation then joining date as probation start date
					if($user_status == intval(3) && $this->input->post("uacc_ext_join_status") == intval(2)){
						$user_data['uacc_ext_start_training_date'] = $user_old_data['uacc_ext_join_date'];
						$user_data['uacc_ext_end_training_date'] = date('Y-m-d', strtotime('-1 day', strtotime($user_data["uacc_ext_probation_date"])));
						$user_data["uacc_ext_join_date"] = $uacc_ext_probation_date->format("Y-m-d");
					}

					//When user status change from on probation to confirm then probation end date count as one day before of confirmation date
					if($user_status == intval(2) && $this->input->post("uacc_ext_join_status") == intval(1)){
						$get_confirmation_date = $this->input->post("uacc_ext_confirmation_date");
						$user_data['uacc_ext_probation_end_date'] = date('Y-m-d', strtotime('-1 day', strtotime($get_confirmation_date)));
						if(empty($user_old_data['uacc_ext_probation_date'])){
							$user_data['uacc_ext_probation_date'] = $user_old_data['uacc_ext_join_date'];
						}
						$user_data['is_confirmation_process'] = 0;
					}

					/** if add employee leaving date then make hrm card id blank*/
					if (!empty($_POST['emp_leaving_date']) && isset($_POST['emp_leaving_date']) && !isset($_POST['uacc_active']) ) {
						$admin_id = get_admin_id();
						$user_data["uacc_ext_report_to_uacc_fk"] = $admin_id;
						$user_data["emp_leaving_date"] = $emp_leaving_date;
						$user_data["emp_leaving_reason"] = NULL;

					}else if( !empty($_POST['other_reason']) && isset($_POST['other_reason']) && !isset($_POST['uacc_active']) ){
						$admin_id = get_admin_id();
						$user_data["uacc_ext_report_to_uacc_fk"] = $admin_id;
						$user_data["emp_leaving_date"] = NULL;
						$user_data["emp_leaving_reason"] = $_POST['other_reason'];
					}
					/**End code of employee leaving date */

					//store designation list in json format
					$myDesignAssotiativeArray = $finalStoreDignArray = array();
					$from_designation = intval($user_old_data['uacc_ext_designation']);
					$to_designation = intval($this->input->post("uacc_ext_designation"));
					if($from_designation != $to_designation){	
						$getJsonDignArray = $user_old_data['uacc_ext_designation_list'];
						if($getJsonDignArray && !empty($getJsonDignArray)){
							$dignDecodeList = json_decode($getJsonDignArray, true);
							if($dignDecodeList && !empty($dignDecodeList)){
								foreach ($dignDecodeList as $value) {
									$myDesignAssotiativeArray['desig_from'] = $value['desig_from'];
									$myDesignAssotiativeArray['desig_to'] = $value['desig_to'];
									$myDesignAssotiativeArray['desig_date'] = $value['desig_date'];
									$finalStoreDignArray[] = $myDesignAssotiativeArray;
								}
							}
						}
						$myDesignAssotiativeArray = array(
							"desig_from" => $from_designation,
							"desig_to" => $to_designation,
							"desig_date" => date("Y-m-d"),
						);
						$finalStoreDignArray[] = $myDesignAssotiativeArray;
						$myAssotiativeArrayJsonEncoded = json_encode($finalStoreDignArray);
						$user_data["uacc_ext_designation_list"] = $myAssotiativeArrayJsonEncoded;							
					
					}
					//Update salary changes
					//New ESIC changes Date:-23/02/2022
					if(isset($_POST['uacc_ext_salary']) && !empty($_POST['uacc_ext_salary']) && isset($_POST['uacc_ext_salary_classes']) && !empty($_POST['uacc_ext_salary_classes']) ){
						$oldSalaryClass = $user_old_data['uacc_ext_salary_classes'];
						$oldSalary = $user_old_data['uacc_ext_salary'];
						//if($oldSalaryClass != $_POST['uacc_ext_salary_classes'] || $oldSalary != $_POST['uacc_ext_salary']){
							if($this->userSalaryDetails($user_id, $_POST['uacc_ext_salary'], $_POST['uacc_ext_salary_classes'])){
							}else{
								$this->auth->set_error_message("Error while inserting salary details");
								return FALSE;
							}
						//}
					}
				} else {
					$user_data = array(
						'uacc_dob' => $uacc_dob->format("Y-m-d"),
						'uacc_ext_contact_no1' => $this->input->post("uacc_ext_contact_no1"),
						'uacc_ext_contact_no2' => $this->input->post("uacc_ext_contact_no2"),
						'uacc_gender' => $this->input->post("uacc_gender"),
						'uacc_ext_add1' => $this->input->post("uacc_ext_add1"),
						'uacc_ext_add2' => $this->input->post("uacc_ext_add2"),
						'uacc_ext_pan_no' => $this->input->post("uacc_ext_pan_no"),
						'uacc_ext_driving_licence' => $this->input->post("uacc_ext_driving_licence"),
						'uacc_ext_uan_number' => $this->input->post("uacc_ext_uan_number"),
						'uacc_esic_no' => $this->input->post("uacc_esic_no"),
						'uacc_ext_passport' => $this->input->post("uacc_ext_passport"),
						'uacc_ext_adhaar_card' => $this->input->post("uacc_ext_adhaar_card"),
						'uacc_ext_adhaar_card_name' => $this->input->post("uacc_ext_adhaar_card_name"),
						'uacc_ext_pan_name' => $this->input->post("uacc_ext_pan_name"),
						'uacc_ext_driving_licence_name' => $this->input->post("uacc_ext_driving_licence_name"),
						'uacc_ext_passport_name' => $this->input->post("uacc_ext_passport_name"),
						'uacc_ext_election_card_name' => $this->input->post("uacc_ext_election_card_name"),
						'uacc_ext_election_card' => ((isset($_POST['uacc_ext_election_card']) && !is_null($_POST['uacc_ext_election_card']) && !empty($_POST['uacc_ext_election_card'])) ? $_POST['uacc_ext_election_card'] : NULL),
						'uacc_ext_father_name' => $this->input->post("uacc_ext_father_name"),
						'uacc_ext_father_contact_no' => $this->input->post("uacc_ext_father_contact_no"),
						'uacc_ext_mother_name' => $this->input->post("uacc_ext_mother_name"),
						'uacc_ext_mother_contact_no' => ((isset($_POST['uacc_ext_mother_contact_no']) && !is_null($_POST['uacc_ext_mother_contact_no']) && !empty($_POST['uacc_ext_mother_contact_no'])) ? $_POST['uacc_ext_mother_contact_no'] : NULL),
						'uacc_ext_spouse_name' => ((isset($_POST['uacc_ext_spouse_name']) && !is_null($_POST['uacc_ext_spouse_name'])) ? $_POST['uacc_ext_spouse_name'] : NULL),
						'uacc_ext_spouse_dob' => $uacc_ext_spouse_dob,
						'uacc_anniversary_dt' => $uacc_anniversary_dt,
						"updated_date" => date("Y-m-d H:i:s"),
					);

				}
				if (isset($uacc_ext_default_sign) && !empty($uacc_ext_default_sign)) {
					$user_data['uacc_ext_default_sign'] = $uacc_ext_default_sign;
				}
				//convert next increment date 
				$ua_increment_date = NULL;
				$next_increment_date = $this->input->post("uacc_ext_next_increment_date");
				if(isset($next_increment_date) && !empty($next_increment_date)){
					$spap_next_increment_date = DateTime::createFromFormat('d-m-Y H:i:s', "1-" . $this->input->post("uacc_ext_next_increment_date", TRUE) . " " . "00:00:00");
					$ua_increment_date = $spap_next_increment_date->format("Y-m-d");
				}
				if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
					$user_data['uacc_ext_salary_classes'] = $this->input->post("uacc_ext_salary_classes");
					$user_data['uacc_ext_salary'] = $uacc_ext_salary;
					$user_data['uacc_ext_next_increment'] = $this->input->post("uacc_ext_next_increment");
					$user_data['uacc_ext_next_increment_date'] = $ua_increment_date;
					$user_data['uacc_ext_deduction_policy'] = $uacc_ext_deduction_policy;
					$user_data['uacc_ext_deduction_rate'] = $uacc_ext_deduction_rate;
					$user_data['uacc_ext_deduction_end_date'] = ((isset($uacc_ext_deduction_end_date) && !empty($uacc_ext_deduction_end_date)) ? $uacc_ext_deduction_end_date->format("Y-m-d") : NULL);
				}

				if ($is_admin) {
					//admin section
					$offer_letter_date = $this->input->post("offer_letter_date");
					if(isset($offer_letter_date) && !empty($offer_letter_date)){
						$offer_letter_date = DateTime::createFromFormat('d-m-Y', $offer_letter_date);
						$offer_letter_date = $offer_letter_date->format("Y-m-d");
					}else{
						$offer_letter_date = NULL;
					}

					$uacc_ext_offered_salary = $this->input->post("uacc_ext_offered_salary");
					$document_needed = $this->input->post("document_needed");
					$doc_return_after = $this->input->post("doc_return_after");

					$document_submitted_date = $this->input->post("document_submitted_date");
					if(isset($document_submitted_date) && !empty($document_submitted_date)){
						$document_submitted_date = DateTime::createFromFormat('d-m-Y', $document_submitted_date);
						$document_submitted_date = $document_submitted_date->format("Y-m-d");
					}else{
						$document_submitted_date = NULL;
					}

					$type_of_document_data = $this->input->post("type_of_document");
					if(isset($type_of_document_data) && !empty($type_of_document_data)){
						$type_of_document = $type_of_document_data;
					}else{
						$type_of_document = NULL;
					}

					$committed_doc_return_date = $this->input->post("committed_doc_return_date");
					if(isset($committed_doc_return_date) && !empty($committed_doc_return_date)){
						$committed_doc_return_date = DateTime::createFromFormat('d-m-Y', $committed_doc_return_date);
						$committed_doc_return_date = $committed_doc_return_date->format("Y-m-d");
					}else{
						$committed_doc_return_date = NULL;
					}

					// for allow_to_show_snoflakes entry, if snowflakes unchecked no
					if(isset($_POST['allow_to_show_snoflakes']) && isset($_POST['emp_edit']) ){
						$user_data['allow_to_show_snoflakes'] = 1;
					}elseif(isset($_POST['emp_edit']) && !isset($_POST['allow_to_show_snoflakes']) ){
						$user_data['allow_to_show_snoflakes'] = 0;
					}

					//For allow to access from any IP
					if(isset($_POST['allow_to_access_from_any_ip']) && isset($_POST['emp_edit']) ){
						$user_data['allow_to_access_from_any_ip'] = 1;
					}elseif(isset($_POST['emp_edit']) && !isset($_POST['allow_to_access_from_any_ip']) ){
						$user_data['allow_to_access_from_any_ip'] = 0;
					}
					
					//For allow to access from FirstIn LastOut time calculation
					if(isset($_POST['allow_to_firstin_lastout']) && isset($_POST['emp_edit']) ){
						$user_data['allow_to_firstin_lastout'] = 1;
					}elseif(isset($_POST['emp_edit']) && !isset($_POST['allow_to_firstin_lastout']) ){
						$user_data['allow_to_firstin_lastout'] = 0;
					}

					// for allow to show time entry, if time is  unchecked 
					if(isset($_POST['allow_to_show_time']) && isset($_POST['emp_edit']) ){
						$user_data['allow_to_show_time'] = 1;
					}elseif(isset($_POST['emp_edit']) && !isset($_POST['allow_to_show_time']) ){
						$user_data['allow_to_show_time'] = 0;
					}
					//For PMS leave deduction
					if(isset($_POST['allow_pms_leave_deduction']) && isset($_POST['emp_edit']) ){
						$user_data['allow_pms_leave_deduction'] = 1;
					}else{
						$user_data['allow_pms_leave_deduction'] = 0;
					}
					
					$vmonth = $this->input->post("vmonth");
					$vyear = $this->input->post("vyear");
					
					$user_data['offer_letter_date'] = $offer_letter_date;
					$user_data['uacc_ext_offered_salary'] = $uacc_ext_offered_salary;
					$user_data['document_needed'] = $document_needed;
					$user_data['document_submitted_date'] = $document_submitted_date;
					$user_data['type_of_document'] = $type_of_document;
					$user_data['doc_return_after'] = $doc_return_after;
					$user_data['committed_doc_return_date'] = $committed_doc_return_date;

					$user_data['vmonth'] = $vmonth;
					$user_data['vyear'] = $vyear;
				}	
				
				if(isset($_POST['emp_edit']) && !empty($_POST['emp_edit'])){
					$doc_return_date = $this->input->post("doc_return_date");
					if(isset($doc_return_date) && !empty($doc_return_date)){
						$doc_return_date = DateTime::createFromFormat('d-m-Y', $doc_return_date);
						$doc_return_date = $doc_return_date->format("Y-m-d");
						$user_data['doc_return_date'] = $doc_return_date;
					}
					$user_data['offer_note'] = htmlspecialchars($this->input->post("offer_note"));
				}

				// for allow to show time entry, if time is  unchecked 
				if(isset($_POST['allow_to_show_time']) && isset($_POST['emp_edit']) ){
					$user_data['allow_to_show_time'] = 1;
				}elseif(isset($_POST['emp_edit']) && !isset($_POST['allow_to_show_time']) ){
					$user_data['allow_to_show_time'] = 0;
				}
				
				$this->db->where("uacc_id", $user_id);
				$this->db->update("user_accounts_extrainfo", $user_data);

				if(isset($_POST['probation_leave']) && empty($_POST['uacc_ext_confirmation_date']) && $_POST['uacc_ext_join_status'] == '2'){
					/* Update probation leave */
					
					$uacc_ext_probation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_probation_date"));
					$this->probationLeave($this->input->post("probation_leave"), NULL,NULL , NULL ,$user_id);
					if($user_status == '3'){
						leave_convert_intern_to_probation($uacc_ext_probation_date, $user_id);
					}
				}

				if(isset($_POST['intern_leave']) && empty($_POST['uacc_ext_confirmation_date']) ){
					/* Update Internleave leave */
					$this->probationLeave(NULL,$this->input->post("intern_leave"),NULL , NULL ,$user_id);
				}

				if ($uacc_ext_confirmation_date != '' && isset($_POST['emp_edit']) && !is_null($_POST['emp_edit'])) {
					$prob_leave_0 = NULL;

					$old_uacc_ext_confirmation_date = DateTime::createFromFormat('Y-m-d', $user_old_data['uacc_ext_confirmation_date']);

					$dateTimestamp1 = strtotime($user_old_data['uacc_ext_confirmation_date']);
					$dateTimestamp2 = strtotime($_POST['uacc_ext_confirmation_date']);
					
					if ($dateTimestamp1 != $dateTimestamp2) {
						//$this->assign_leave_quarter_2($prob_leave_0, $uacc_ext_join_date->format("Y-m-d"), $uacc_ext_confirmation_date->format("Y-m-d"), $user_id);
						$this->assign_leaves($prob_leave_0, $uacc_ext_join_date->format("Y-m-d"), $uacc_ext_confirmation_date->format("Y-m-d"), $user_id);

					}

					if ($user_status == '2') {
						leave_convert_after_confirmation($uacc_ext_confirmation_date, $user_id);
					}
				}
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Server encounter an error");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			}
		} else {
			$this->auth->set_error_message("User identity not found");
			return false;
		}
	}

	function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->select('t1.uacc_ext_id');
			$this->db->where('t1.uacc_ext_report_to_uacc_fk', $id);
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->from('user_accounts_extrainfo t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				return FALSE;
			}

			$this->db->where('uacc_id', $id);
			$this->db->delete('user_accounts');

			$update = array('leav_is_delete' => 1);
			$this->db->where('leav_uacc_id', $id);
			$this->db->update('leave_master', $update);

			$this->db->where('uacc_id', $id);
			$this->db->where('status', FALSE);
			$this->db->delete('inout_forgot_mispunch');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing user");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("user has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing user");
			return FALSE;
		}
	}

	function delete_work_exp($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->where('exp_id', $id);
			$this->db->delete('work_expierance_mstr');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing work experience");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Work experience has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing work experience");
			return FALSE;
		}
	}

	function delete_qualification($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->where('edu_id', $id);
			$this->db->delete('education_qualification_mstr');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing education qualification");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Education qualification has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing education qualification");
			return FALSE;
		}
	}

	function delete_Credentials($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$this->db->where('id', $id);
			$this->db->delete('user_credentials');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing Credentials");
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message("Credentials has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing Credentials");
			return FALSE;
		}
	}

	function add_qualification() {

		$this->db->trans_begin();

		$user_data = array(
			'uacc_id' => $this->input->post('uacc_id'),
			'qualification' => $this->input->post('course_name'),
			'university' => $this->input->post('board_name'),
			'passing_year' => $this->input->post('passing_year'),
			'percentage' => $this->input->post('perce'),

		);
		$this->db->insert('education_qualification_mstr', $user_data);
		$id = $this->db->insert_id();

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into adding education qualification");
			return FALSE;
		} else {
			$this->db->trans_commit();
			$this->auth->set_status_message("Education qualification has been added");
			return $id;
		}
	}

	function add_Credentials() {

		$this->db->trans_begin();

		$user_data = array(
			'uacc_id' => $this->input->post('uacc_id'),
			'title' => $this->input->post('title'),
			'user_name' => $this->input->post('user_name'),
			'password' => $this->input->post('password'),
			'description' => $this->input->post('description'),

		);
		$this->db->insert('user_credentials', $user_data);
		$id = $this->db->insert_id();

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into adding Credentials");
			return FALSE;
		} else {
			$this->db->trans_commit();
			$this->auth->set_status_message("Credentials has been added");
			return $id;
		}
	}

	function add_Work_Experience() {

		$this->db->trans_begin();

		$user_data = array(
			'uacc_id' => $this->input->post('uacc_id'),
			'company' => $this->input->post('company'),
			'designation' => $this->input->post('designation'),
			'exp_period' => $this->input->post('exp_period'),
			'salary' => $this->input->post('salary'),
			'reason_for_leave' => $this->input->post('reason_for_leave'),
			'company_contact_details' => $this->input->post('company_contact_details'),
			'hr_email_id' => $this->input->post('hr_email_id'),
			'reporting_manager_name_id' => $this->input->post('reporting_manager_name_id'),

		);
		$this->db->insert('work_expierance_mstr', $user_data);
		$id = $this->db->insert_id();

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into adding work experience");
			return FALSE;
		} else {
			$this->db->trans_commit();
			$this->auth->set_status_message("Work Experience has been added");
			return $id;
		}
	}

	//Start Assign Asset
	function assign_assets() {
		$insertAssetData = $assetsArrayIds = $updateAssets = array();
		$this->db->trans_begin();
		$asset_id = $_POST["ass_id"];
		$user_id = $_POST["user_id"];
		$current_user_id = $this->current_user["uacc_id"];
		$from_date1 = (isset($_POST['from_date'])) ? $_POST['from_date'] : NULL;
		$from_date = DateTime::createFromFormat('d/m/Y H:i:s', $from_date1 . " " . "00:00:00");

		if(!empty($asset_id)){
			foreach($asset_id as $assetID){
				$assetsArrayIds[] = $assetID;
				$insertAssetData[] = array(
					"ass_id" => $assetID,
					"uacc_id" => $user_id,
					"from_date" => $from_date->format("Y-m-d"),
					"created_by" => $current_user_id,
					'updated_by' => $current_user_id,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
				);
			}

			if(!empty($insertAssetData)){
				$this->db->insert_batch('assets_user_masters', $insertAssetData);
			}

			if(!empty($assetsArrayIds)){
				foreach($assetsArrayIds as $assetsId){
					$updateAssets[] = array(
						"id" => $assetsId,
						"is_occupied" => 1,
						'updated_date' => date("Y-m-d H:i:s"),
					);
				}
				if(!empty($updateAssets)){
					$this->db->update_batch('assets_manage_masters', $updateAssets, 'id');
				}
			}

		}
		//$id = $this->db->insert_id();

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into assign asset");
			return FALSE;
		} else {
			$this->db->trans_commit();

			/** Send email logic start here */
			$this->db->select("uacc_email, first_name, last_name");
			$this->db->from("user_accounts");
			$this->db->where("uacc_id", $user_id);
			$query_user = $this->db->get();
			if ($query_user->num_rows() > 0) {
				$user_data_info = $query_user->row_array();
				$to_email = $user_data_info['uacc_email'];
				$employee_name = $user_data_info['first_name'] . " " . $user_data_info['last_name'];
				
				$this->db->select("name, description");
				$this->db->from("assets_main_masters");
				$this->db->where_in("id", $asset_id);
				$query_assets = $this->db->get();
				$assets_info = $query_assets->result_array();

				$this->db->select("company_name");
				$this->db->from("organization");
				$this->db->where("id", 1);
				$org_query = $this->db->get();
				$org_info = $org_query->row();
				
				$this->load->model("administrative/email_temp_m");
				$this->load->library('parser');

				$hardware_items = '';
				if (!empty($assets_info)) {
					foreach ($assets_info as $asset) {
						$hardware_items .= '<div class="hardware-item">' . $asset['name'] . ' <span>' . $asset['description'] . '</span></div>';
					}
				}

				$hardware_mail_data['employee_name'] = ucfirst($user_data_info['first_name']. ' '. $user_data_info['last_name']);
				$hardware_mail_data['company_name'] = (isset($org_info->company_name)) ? $org_info->company_name : "";
				$hardware_mail_data['hardware_items'] = $hardware_items;
				$hardware_mail_data["date_time"] = date("d M,Y h:i A");

				$email_type_key = "new_hardware_assigned";
				$email_data["to"] = $to_email;
				$email_data["cc"] = array(HR_EMAIL);
				$email_template = $this->email_temp_m->index(NULL, $email_type_key);
				$email_template = $email_template[0];
				$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $hardware_mail_data, TRUE);
				$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $hardware_mail_data, TRUE);
				$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);
				// echo "<pre>";
				// print_r(send_email_dynamic($email_data));die;
				
				if (!send_email_dynamic($email_data)) {
					$this->auth->set_error_message("Something went to wrong in email sending");
				}
			}
			/** Send email logic end here */

			$this->auth->set_status_message("Assets have been assigned successfully.");
			return TRUE;
			//return $id;
		}
	}

	//Get assets data
	function getAssetsAvailData(){
		$returnData = array();
		$this->db->select('t1.id ,t1.unique_code,t1.ass_main_master_id, t2.name');
		$this->db->from('assets_manage_masters t1');
		$this->db->join('assets_main_masters t2','t1.ass_main_master_id = t2.id',"left");
		$this->db->where('t2.is_delete', FALSE);
		$this->db->where('t2.status', TRUE);
		$this->db->where('t1.is_occupied',FALSE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.status', TRUE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->result_array();
		}
		return $returnData;
	}

	function getAsset($profile_id){
		$return_data = NULL;
		$this->db->select('t1.*');
		$this->db->from('assets_user_masters t1');
		$this->db->where('t1.uacc_id',$profile_id);
		$this->db->where('t1.is_delete', false);
		$this->db->where('t1.status', true);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Get Assets Data
	function getAssetDisplayData($profile_id){
		$return_data = NULL;
		//$this->db->select('t1.*,t3.name, t2.unique_code');
		$sql_select = array("t1.*", "t2.ass_main_master_id","t2.unique_code", "(SELECT `name` FROM `assets_main_masters` WHERE `id` = `t2`.`ass_main_master_id`) as `assets_name`", "t2.description");
		$this->db->select($sql_select);
		$this->db->from('assets_user_masters t1');
		$this->db->join('assets_manage_masters t2','t1.ass_id = t2.id',"left");
		$this->db->where('t1.uacc_id',$profile_id);
		$this->db->where('t1.is_delete', false);
		$this->db->where('t1.status', true);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Get Assets Data
	function getPreviosAssetDisplayData($profile_id){
		$return_data = NULL;
		$sql_select = array("t1.*", "t2.ass_main_master_id","t2.unique_code", "(SELECT `name` FROM `assets_main_masters` WHERE `id` = `t2`.`ass_main_master_id`) as `assets_name`", "t2.description" , "t2.is_delete as deletedFlage");
		$this->db->select($sql_select);
		$this->db->from('assets_user_masters t1');
		$this->db->join('assets_manage_masters t2','t1.ass_id = t2.id',"left");
		$this->db->where('t1.uacc_id',$profile_id);
		$this->db->where('t1.is_delete', true);
		$this->db->where('t1.status', true);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function delete_assign_asset() {
		$deleteId = $this->input->post('deleteId');
		$assetsId = $this->input->post('assetsId');
		$currentUaccId = $this->current_user["uacc_id"];
		if (!empty($deleteId) && !empty($assetsId)) {
			$this->db->trans_begin();

			$assetUserdata = array(
				"updated_by" => $currentUaccId,
				"updated_date" => date("Y-m-d H:i:s"),
				"to_date" => date("Y-m-d"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $deleteId);
			$this->db->update('assets_user_masters', $assetUserdata);

			$assetMasterData = array(
				"is_occupied" => FALSE,
				"updated_by" => $currentUaccId,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', $assetsId);
			$this->db->update('assets_manage_masters', $assetMasterData);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}

		}else {
			$this->auth->set_error_message("Required data not found");
			return FALSE;
		}
	}
	//End Assets management


	//Start Skill Matrix Module code

	var $skillTable = 'skill_user_masters';
	var $columnSkillOrder = array('name', 'experience','rating','');
	var $columnSkillSearch = array('name', 'experience');
	var $skillOrder = array('created_date' => 'desc');

	function is_skill_exits($uacc_id=NULL, $userMasterId=NULL){ //check inserted value and return array
		$return_data = NULL;
		$this->db->select('t2.skill_id,t2.uacc_id');
		$this->db->from('skill_masters t1');
		$this->db->join('skill_user_masters t2','t1.id = t2.skill_id', "RIGHT");
		if(!empty($uacc_id)){
			$this->db->where('t2.uacc_id', $uacc_id);
		}
		if(!empty($userMasterId)){
			$this->db->where('t2.id', $userMasterId);
		}
		$this->db->where('t1.status', TRUE);
		$this->db->where('t2.is_delete',FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	function getRows($is_exits_skill){ //only awailable skill return not return inserted skill.
		$this->db->select('t1.id, t1.name');
		$this->db->from('skill_masters t1');
		if(!empty($is_exits_skill)){
			$skillVal = [];
			foreach($is_exits_skill as $key => $values) {			
				foreach($values as $key => $value){
					array_push($skillVal, $value);
				}
			}
			$this->db->where_not_in('t1.id',$skillVal);	
		}
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->order_by("t1.name","asc");
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		return $return_data; 
	} 

	function skillAdd(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$user_id = $this->input->post("uacc_id");
			$current_user_id = $this->current_user["uacc_id"];

			foreach ($_POST["skillAllData"] as $key=>$values1) {
				foreach ($values1 as $key=>$values2) {
					$skillInsertId[] = $values2['skillId'];
					$skillDataArr[] = array(
						"skill_id" => $values2['skillId'],
						"uacc_id" => $user_id,
						"experience" => $values2['experience'],
						"rating" => $values2['rating'],
						"description" => ucfirst($values2['description']),
						"created_by" => $current_user_id,
						"updated_by" => $current_user_id,
						"created_date" => date("Y-m-d H:i:s"),
						"updated_date" => date("Y-m-d H:i:s"),
					);
				}
			}
			if(!empty($skillDataArr)){
				$this->db->insert_batch('skill_user_masters', $skillDataArr);
			}

			if(!empty($skillInsertId)){
				foreach($skillInsertId as $skillId){
					$updateSkill[] = array(
						"id" => $skillId,
						"is_skill_added" => 1,
						"updated_date" => date("Y-m-d H:i:s"),
					);
				}
				if(!empty($updateSkill)){
					$this->db->update_batch('skill_masters', $updateSkill, 'id');
				}
			}
			
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	private function _get_datatables_query_skill() {
		$uacc_id = $_POST['uacc_id'];
		$this->db->select('t1.*,t2.name');
		$this->db->from($this->skillTable. ' t1');
		$this->db->join('skill_masters t2', 't1.skill_id = t2.id', "LEFT");
		$this->db->where('t1.uacc_id', $uacc_id);
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$i = 0;
		foreach ($this->columnSkillSearch as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start(); 
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				if (count($this->columnSkillSearch) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->columnSkillOrder[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables_skill() {
		$this->_get_datatables_query_skill();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_skill() {
		$this->_get_datatables_query_skill();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_skill() {
		$this->db->where('is_delete', false);
		$this->db->from($this->skillTable);
		return $this->db->count_all_results();
	}

	//update_skill
	public function getSkillEditedDetails($uaccId = NULL, $skillId = NULL){
		$return_data = array();
		$updateId = $this->input->post('updateId');
		$uacc_id = $this->input->post('uacc_id');

		$sql_select = array("t1.id", "t1.experience", "t1.rating","t1.description","t2.name");
		$this->db->select($sql_select);
		$this->db->from('skill_user_masters t1');
		$this->db->join('skill_masters t2', 't1.skill_id = t2.id', 'inner join');
		if(isset($updateId) && !empty($updateId) && isset($uacc_id) && !empty($uacc_id)){
			$this->db->where('t1.id', $updateId);
			$this->db->where('t1.uacc_id', $uacc_id);
		}
		if(isset($uaccId) && !empty($uaccId) && isset($skillId) && !empty($skillId)){
			$this->db->where('t1.id', $skillId);
			$this->db->where('t1.uacc_id', $uaccId);
		}
		$sql_result_set = $this->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
		return $return_data;
    }

	public function skill_update(){
		$currentUaccId = $this->current_user["uacc_id"];
		$updateId = $_POST['skillAllUpdatedData']['id'];

		if (isset($_POST['skillAllUpdatedData']) && !empty($_POST['skillAllUpdatedData'])) {
			$this->db->trans_begin();
			$SkillUserdata = array(
				"experience" =>$_POST['skillAllUpdatedData']['experience'],
				"rating" =>$_POST['skillAllUpdatedData']['rating'],
				"description"=> $_POST['skillAllUpdatedData']['description'],
				"updated_by" => $currentUaccId,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', $updateId);
			$this->db->update('skill_user_masters', $SkillUserdata);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		}else {
			$this->auth->set_error_message("Required data not found");
			return FALSE;
		}
	}

	public function deleteSkillFun() {
		$deleteId = $this->input->post('deleteId');
		$currentUaccId = $this->current_user["uacc_id"];
		if (!empty($deleteId)) {
			$this->db->trans_begin();
			$SkillUserdata = array(
				"updated_by" => $currentUaccId,
				"updated_date" => date("Y-m-d H:i:s"),
				"deleted_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $deleteId);
			$this->db->update('skill_user_masters', $SkillUserdata);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		}else {
			$this->auth->set_error_message("Required data not found");
			return FALSE;
		}
	}

	public function getExitsSkills($user_id){ //check user exits Skills
		if(!empty($user_id)){
			$this->db->select('count(uacc_id)');
			$this->db->where('uacc_id', $user_id);
			$this->db->where('is_delete', FALSE);
			$query = $this->db->get('skill_user_masters');
			$cnt = $query->row_array();
			return $cnt['count(uacc_id)'];
		}
	}
	
	//End Skill Matrix code

	function put_block($id = NULL) {
		if (isset($id) && intval($id)) {
			$user_id = intval($id);

			$user_data = array(
				'uacc_suspend' => TRUE,
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($this->auth->update_user($user_id, $user_data)) {
				$this->auth->set_error_message("User has been block");
				return TRUE;
			} else {
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("User identity not found");
			return false;
		}
	}

	function put_unblock($id = NULL) {
		if (isset($id) && intval($id)) {
			$user_id = intval($id);

			$user_data = array(
				'uacc_suspend' => FALSE,
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($this->auth->update_user($user_id, $user_data)) {
				$this->auth->set_error_message("User has been Unblock");
				return TRUE;
			} else {
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("User identity not found");
			return false;
		}
	}

	function put_active() {
		if(!empty($_POST['id']) && !empty($_POST['hrm_card_id'])){
			$user_id = intval($_POST['id']);
			$hrm_card_id = trim($_POST['hrm_card_id']);

			$user_data = array(
				'uacc_active' => TRUE,
				'hrm_card_id' => $hrm_card_id,
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('uacc_id', $user_id);

			if ($this->db->update('user_accounts', $user_data)) {
				$this->auth->set_error_message("User has been activate successfully");
				return TRUE;
			} else {
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Required data not found");
			return false;
		}
	}

	function put_inactive($id = NULL) {
		$id = $_POST['id'];
		if (isset($id) && intval($id) && !empty($id)) {
			$user_id = intval($id);

			$this->db->select('t1.uacc_ext_id');
			$this->db->where('t1.uacc_ext_report_to_uacc_fk', $id);
			$this->db->where('t2.uacc_active', true);
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->from('user_accounts_extrainfo t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				return FALSE;
			}

			$user_data = array(
				'uacc_active' => FALSE,
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);

			if ($this->auth->update_user($user_id, $user_data)) {
				//Get admin id
				$admin_id = get_admin_id();

				/**code for HRM card make null if get employee leaving date */
				/*if(!empty($_POST['emp_leaving_date']) || !empty($_POST['other_reason']) ){
					$hrm_update = array('hrm_card_id' => NULL);
					$this->db->where('uacc_id', $id);
					$this->db->update('user_accounts', $hrm_update);
				}*/

				/*start query For inactive user, reporting user change to admin*/
				$empLeavingDate = array('emp_leaving_date' => NULL, 'emp_leaving_reason' => NULL);
				if(!empty($_POST['emp_leaving_date'])){
					$emp_leaving_date_rec = DateTime::createFromFormat('d-m-Y', $this->input->post("emp_leaving_date"));
					$emp_leaving_date = $emp_leaving_date_rec->format("Y-m-d");
					$empLeavingDate = array('emp_leaving_date' => $emp_leaving_date, 'emp_leaving_reason' => NULL);
					$this->db->set('uacc_ext_report_to_uacc_fk', $admin_id);

				}else if(!empty($_POST['other_reason'])){
					$other_reason = $_POST['other_reason'];
					$empLeavingDate = array('emp_leaving_reason' => $other_reason, 'emp_leaving_date' => NULL);
					$this->db->set('uacc_ext_report_to_uacc_fk', $admin_id);
				}
				
				$this->db->where('uacc_id', $id);
				$this->db->update('user_accounts_extrainfo', $empLeavingDate);
				/*End query*/

				$this->auth->set_error_message("User has been inactive successfully");
				return TRUE;
			} else {
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("User identity not found");
			return false;
		}
	}

	/*Check reporting employees for reporting user*/
	function check_reporting_user($id = NULL) {
		$return_data = array();
		$is_success = FALSE;

		if (isset($id) && intval($id)) {
			$user_id = intval($id);
			$sql_query = $this->db->query("SELECT `t1`.`uacc_ext_id`,`t1`.`is_confirmation_process`,`t1`.`uacc_id`, `t2`.`first_name`, `t2`.`last_name` , `t3`.`desg_name` , `t1`.`uacc_ext_confirmation_date` FROM `user_accounts_extrainfo` `t1` JOIN `user_accounts` `t2` ON `t1`.`uacc_id` = `t2`.`uacc_id` JOIN `user_desg` `t3` ON `t1`.`uacc_ext_designation` = `t3`.`desg_id` WHERE `t1`.`uacc_ext_report_to_uacc_fk` = '".$id."' AND `t2`.`uacc_active` = 1 ORDER BY `t2`.`first_name` ASC");

			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
				$this->message = "Please change employees that reporting you";
			}
			return $return_data;
		}
	}

	/*Get previous reporting user of specific user*/
	function pre_report_user($id = NULL) {
		$return_data = array();
		$is_success = FALSE;
		$admin_id = get_admin_id();

		if (isset($id) && intval($id)) {
			$user_id = intval($id);

			$sql_query = $this->db->query("SELECT `t3`.`uacc_id`,`t3`.`first_name`, `t3`.`last_name` FROM `user_accounts` `t1` INNER JOIN `user_accounts_extrainfo` `t2` ON `t2`.`uacc_id` = `t1`.`uacc_id` INNER JOIN `user_accounts` `t3` ON `t3`.`uacc_id` = `t2`.`uacc_ext_report_to_uacc_fk` WHERE `t1`.`uacc_id` = '".$id."' ");
			
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
				$pre_user_id = $return_data->uacc_id;

				if($admin_id == $pre_user_id){
					$return_data = "";
				}
			}
			return $return_data;
		}

	}

	/*Get Admin details*/
	/*function get_admin_details(){
		 $return_data = array();
		 $admin_id = $this->config->item("site_admin");
		 $this->db->select('*');
		 $this->db->from('user_accounts');
		 $this->db->where("uacc_id", $admin_id);
		 $sql_result_set = $this->db->get();

		 if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
		return $return_data;
	}*/

	function get_report_to_user($id = NULL) {
		$return_data = array();
		$is_success = FALSE;

		$is_report_to_found = false;

		$this->db->select('*');
		$this->db->from('user_desg');
		$this->db->where("desg_id", $id);
		$this->db->where("is_delete", FALSE);
		$sql_result_set = $this->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$sql_result = $sql_result_set->result_array();
			$user_desg = $sql_result[0];

			if (intval($user_desg["desg_fk_id"]) != 0) {
				$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.uacc_username");
				$this->db->select($sql_select);
				$this->db->from('user_accounts t1');
				$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
				$this->db->where('t2.uacc_ext_designation', $user_desg["desg_fk_id"]);
				$this->db->where("t1.uacc_active", TRUE);
				$sql_result_set = $this->db->get();
				if ($sql_result_set->num_rows() > 0) {
					$return_data = $sql_result_set->result_array();
					$is_success = $is_report_to_found = TRUE;
				}
			}

			if (!$is_report_to_found) {
				$user_type = array($this->config->item("ugrp_1_id"), $this->config->item("ugrp_2_id"));

				$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.uacc_username");
				$this->db->select($sql_select);
				$this->db->from('user_accounts t1');
				$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
				$this->db->join('user_group_users t3', 't1.uacc_id = t3.ugrpu_uacc_fk', "inner join");
				$this->db->join('user_groups t4', 't3.ugrpu_ugrp_fk = t4.ugrp_id', "inner join");
				$this->db->where("t1.uacc_active", TRUE);
				$this->db->where_in("t3.ugrpu_ugrp_fk", $user_type);
				$this->db->where('t1.is_admin', FALSE);
				$sql_result_set = $this->db->get();
				if ($sql_result_set->num_rows() > 0) {
					$return_data = $sql_result_set->result_array();
					$is_success = TRUE;
				} else {
					$this->message = "User not found in administrative";
				}
			}
		} else {
			$this->message = "Selcted designation not found";
		}

		return array("is_success" => $is_success, "return_data" => $return_data, "message" => $this->message);
	}

	/* public function assign_leave_quarter_2($probation_leave = NULL, $join_date = NULL, $confirmation_date = NULL, $uacc_id = NULL) {
		$is_success = FALSE;
		if (isset($join_date, $confirmation_date, $uacc_id) && !empty($join_date) && !empty($confirmation_date) && !empty($uacc_id)) {
			$this->db->where('leaq_uacc_fk', $uacc_id);
			$this->db->where_in('leaq_quarter', array('1', '2', '3', '4'));
			$this->db->delete('leave_quarter');
			
			$join_dt = new DateTime($confirmation_date);
			$join_d = $join_dt->format("d");
			$join_m = $join_dt->format("m");
			$join_y = $join_dt->format("Y");

			$join_next_year_dt = new DateTime($confirmation_date);
			$join_next_year_dt->add(new DateInterval('P1Y'));
			$join_next_d = $join_next_year_dt->format("d");
			$join_next_m = $join_next_year_dt->format("m");
			$join_next_y = $join_next_year_dt->format("Y");

			$join_prev_year_dt = new DateTime($confirmation_date);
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_prev_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => LEAVE_QUARTER_FULL, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => LEAVE_QUARTER_FULL, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_SECOND, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_THIRD, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
					);
				} else {
					$data = array(
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => $confirmation_date, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q2"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q3"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => 0, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q4"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
						array('leaq_id' => NULL, 'leaq_uacc_fk' => $uacc_id, "leaq_quarter" => $app_settings_8["q1"]["DB_KEY"], 'leaq_sick_leave' => 0, 'leaq_sick_apply_date' => NULL, 'leaq_max_leave' => LEAVE_QUARTER_FULL, 'leaq_used_leave' => 0, "leaq_m1" => 0, "leaq_m2" => 0, "leaq_m3" => 0, "leaq_year" => $join_next_y, "leaq_created_date" => date("Y-m-d H:i:s"), "leaq_updated_date" => date("Y-m-d H:i:s")),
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

			switch (intval($join_m)) {
			case 1:
			case 2:
			case 3:

				$this->db->trans_begin();

				$data = array();
				$data = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_FOUR, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_prev_y);
				$this->db->update('leave_quarter', $data);

				$data1 = array();
				$data1 = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_ONE, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_y);
				$this->db->update('leave_quarter', $data1);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 4:
			case 5:
			case 6:

				$this->db->trans_begin();
				$data = array();
				$data = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_ONE, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_y);
				$this->db->update('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}

				break;
			case 7:
			case 8:
			case 9:
				$this->db->trans_begin();
				$data = array();
				$data = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_TWO, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_y);
				$this->db->update('leave_quarter', $data);
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
				} else {
					$this->db->trans_commit();
					$is_success = TRUE;
				}
				break;
			case 10:
			case 11:
			case 12:
				$this->db->trans_begin();
				$data = array();
				$data = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_THREE, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_y);
				$this->db->update('leave_quarter', $data);

				$data1 = array();
				$data1 = array(
					'leaq_sick_leave' => SICKLEAVE_QUARTER_ONE, 'leaq_sick_apply_date' => $confirmation_date,
				);
				$this->db->where('leaq_uacc_fk', $uacc_id);
				$this->db->where('leaq_quarter', $app_settings_8["q1"]["DB_KEY"]);
				$this->db->where('leaq_year', $join_next_y);
				$this->db->update('leave_quarter', $data1);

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
		if (isset($probation_leave) && !is_null($probation_leave)) {
			$data = array(
				'leaq_uacc_fk' => $uacc_id,
				'leaq_quarter' => 0,
				'leaq_probation_leave' => $probation_leave,
				'leaq_year' => $join_y,
				'leaq_created_date' => date("Y-m-d H:i:s"),
				'leaq_updated_date' => date("Y-m-d H:i:s"),
			);
			$this->db->insert('leave_quarter', $data);

			$data = array(
				'leaq_sick_leave' => '0',
				'leaq_max_leave' => '0',
			);
			$this->db->where('leaq_uacc_fk', $uacc_id);
			$this->db->update('leave_quarter', $data);
		}

		return $is_success;
	} */

	/* on Confirm User to create leaves */
	public function assign_leaves($probation_leave = NULL, $join_date = NULL, $confirmation_date = NULL, $uacc_id = NULL){
		$current_user_id = $this->current_user["uacc_id"];
		$passYear = get_financial_year_leave($confirmation_date);
		$getFinancialYear = explode("-",$passYear);
		$leaveData = getLeaveData1($confirmation_date);
		$totalPaidLeave = $leaveData['paidLeave'];
		$totalSickLeave = $leaveData['sickLeave'];
		$is_success = FALSE;
		
		if(isset($leaveData) && !empty($leaveData)){
			$this->db->from('leave_details');
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('is_probation',FALSE);
			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$data = array(
					'uacc_id' => $uacc_id,
					'start_year' => $getFinancialYear[0],
					'end_year' => $getFinancialYear[1],
					'total_paid_leave' => $totalPaidLeave,
					'total_sick_leave' => $totalSickLeave,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('uacc_id', $uacc_id);
				$this->db->where('is_probation', FALSE);
				$this->db->update('leave_details', $data);
				$is_success = TRUE;
			}else{
				$data = array(
					'uacc_id' => $uacc_id,
					'start_year' => $getFinancialYear[0],
					'end_year' => $getFinancialYear[1],
					'total_paid_leave' => $totalPaidLeave,
					'total_sick_leave' => $totalSickLeave,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				$this->db->insert('leave_details', $data);
				$is_success = TRUE;
			}
		}
	}

	/* on user probation to create leavse */
	public function probationLeave($probation_leave = NULL, $internship_leave = NULL, $join_date = NULL, $confirmation_date = NULL, $uacc_id = NULL){
		$is_success = FALSE;
		$current_user_id = $this->current_user["uacc_id"];
		
		if (isset($probation_leave) && !is_null($probation_leave) && $probation_leave >= 0) {
			$this->db->select('id');
			$this->db->from('leave_details');
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('is_probation', TRUE);
			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$data = array(
					'uacc_id' => $uacc_id,
					'total_probation_leave' => $probation_leave,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('uacc_id', $uacc_id);
				$this->db->update('leave_details', $data);
				$is_success = TRUE;
			} else {
				$data = array(
					'uacc_id' => $uacc_id,
					'total_probation_leave' => $probation_leave,
					'is_probation' => '1',
					'is_intern' => '0',
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				$this->db->insert('leave_details', $data);
				$is_success = TRUE;
			}	
		}elseif(isset($internship_leave) && !is_null($internship_leave)){
			$this->db->select('id');
			$this->db->from('leave_details');
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('is_intern', TRUE);
			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$data = array(
					'uacc_id' => $uacc_id,
					'total_intern_leave' => $internship_leave,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->where('uacc_id', $uacc_id);
				$this->db->update('leave_details', $data);
				$is_success = TRUE;
			} else {
				$data = array(
					'uacc_id' => $uacc_id,
					'total_intern_leave' => $internship_leave,
					'is_intern' => '1',
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				$this->db->insert('leave_details', $data);
				$is_success = TRUE;

			}
		}
		return $is_success;
	} /* END Fun... */

	/**
	 * Get user role from role when create new employee get by default role
	 */
	public function get_user_default_role(){
		$return_data = array();
		$sql_data = array("t1.ugrp_id");
		$this->db->select($sql_data);
		$this->db->where('t1.ugrp_default', TRUE);
		$this->db->where('t1.is_delete',FALSE);
		$this->db->from('user_groups t1');
		$query_result = $this->db->get();
		if ($query_result->num_rows() > 0) {
			$get_data = $query_result->result_array();
			if($get_data){
				foreach ($get_data as $key => $value) {
					$return_data[] = $value['ugrp_id'];
				}
			}
		}
		return $return_data;
	}

	/**function for checking previous month appraisal found for specific user */
	function check_user_appraisal_month($user_id = NULL){
		$return_data = NULL;
		$sql_query = $this->db->query("SELECT * FROM salary_performance_appraisal WHERE MONTH(spap_applicable_date) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH) AND YEAR(spap_applicable_date) = YEAR(CURRENT_DATE - INTERVAL 1 MONTH) AND spap_is_active = 1 AND spap_uacc_id = '".$user_id."' ORDER BY spap_id DESC LIMIT 1");
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	/**function for check month salary is credited or not */
	function check_credited_salary($applicable_date = NULL){
		$return_data = FALSE;
		if($applicable_date){
			$month = date('m', strtotime($applicable_date));
			$year = date('Y', strtotime($applicable_date));
			$sql_data = array("t5.credited_id");
			$this->db->select($sql_data);
			$this->db->where('t5.month', $month);
			$this->db->where('t5.year', $year);
			$this->db->where('t5.is_credited', TRUE);
			$this->db->from('salary_credited t5');
			$get_row = $this->db->get()->num_rows();
			if($get_row > 0){
				$return_data = true;
			}
		}
		return $return_data;
	}

	/**Get user current experience */
	function user_current_year_get($user_id = NULL){
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		if (isset($user_id) && !is_null($user_id)) {
			$this->db->where('t1.uacc_id', $user_id);
		}
		$this->db->from('user_account_view t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	function export_employee_xslx($data = NULL){
		$return_data = array();
		$items = array();
		$salary_view = false;

		$child_salary_info_view = $this->user_m->child["cnt_10_5"]['childs']['cnt_10_5_1'];
			if ($this->auth->is_privileged($child_salary_info_view["privilege_key"], $child_salary_info_view["privilege_require"])){
				$salary_view = true;
			}

		if(isset($_POST['check_list_export']) && !empty($_POST['check_list_export'])){
			$field_filter = $_POST['check_list_export'];

			$t1_table = array("uacc_email", "first_name", "middle_name", "last_name", "uacc_active", "hrm_card_id", "emp_id", "last_name", "uacc_personal_email");

			$t2_table = array("uacc_dob", "uacc_ext_join_date", "uacc_ext_contact_no1", "uacc_ext_contact_no2", "uacc_ext_father_name", "uacc_ext_father_contact_no", "uacc_ext_mother_name", "uacc_ext_mother_contact_no", "uacc_ext_spouse_name", "uacc_ext_spouse_dob", "uacc_anniversary_dt", "uacc_ext_add2", "uacc_ext_add1", "uacc_ext_pan_no", "uacc_ext_driving_licence", "uacc_ext_adhaar_card", "uacc_ext_passport", "uacc_ext_election_card", "uacc_ext_uan_number", "uacc_esic_no","uacc_ext_salary_classes");

			$t3_table = array("uacc_ext_dept_id");

			$t4_table = array("desg_id", "desg_name");
			$t6_table = array("current_experience");
			$t7_table = array("scls_title");
			
			foreach ($field_filter as $key => $value) {
				if(in_array(trim($value),$t1_table)){
					$items[] = "t1.".trim($value);
				}

				if(in_array(trim($value),$t2_table)){
					$items[] = "t2.".trim($value);
				}
				if(in_array(trim($value),$t7_table)){
					$items[] = "t7.".trim($value);
				}
				if(in_array(trim($value),$t6_table)){
					$items[] = "t6.".trim($value);
				}

				if($value == "uacc_ext_dept_id"){
					$items[] = "t3.dept_name";
				}

				if($value == "uacc_ext_designation"){
					$items[] = "t4.desg_name";
				}
				
				if($value == "uacc_ext_report_to_uacc_fk"){
					//$items[] = "t5.first_name as reporting_first_name";
					$items[] = "CONCAT(t5.first_name, ' ', t5.last_name) AS reporting_user_name";
				}
				
				if($salary_view && $value == "uacc_ext_salary"){
					$items[] = "t2.uacc_ext_salary";
				}
				if($value == "total_experience"){
					$items[] = "
					CONCAT(
						TIMESTAMPDIFF(YEAR, t2.uacc_ext_join_date, CURDATE()),
						' Years ',
						LPAD(FLOOR(TIMESTAMPDIFF(MONTH, t2.uacc_ext_join_date, CURDATE()) % 12), 2, '0'),
						' Months'
					) AS total_experience";
				}
				if($value == "uacc_ext_designation_list"){
					$items[] = "
					CASE 
						WHEN t2.uacc_ext_designation_list IS NOT NULL THEN
							CONCAT(
								DATE_FORMAT(JSON_UNQUOTE(JSON_EXTRACT(t2.uacc_ext_designation_list, '$[0].desig_date')), '%d %M, %Y'),
								' / ',
								TIMESTAMPDIFF(MONTH, JSON_UNQUOTE(JSON_EXTRACT(t2.uacc_ext_designation_list, '$[0].desig_date')), CURDATE()),
								' Months'
							)
						ELSE
							CONCAT(
								DATE_FORMAT(t2.uacc_ext_join_date, '%d %M, %Y'),
								' / ',
								TIMESTAMPDIFF(MONTH, t2.uacc_ext_join_date, CURDATE()),
								' Months'
							)
					END AS last_designation_upgrade_date";
					
				}

			}
	
			$this->db->select($items);
			$this->db->from("user_accounts t1");
			$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->join('user_account_view t6', 't1.uacc_id = t6.uacc_id', "inner join");
			$this->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
			$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
			$this->db->join('user_accounts t5', 't5.uacc_id = t2.uacc_ext_report_to_uacc_fk', "left");
			$this->db->join('salary_classes t7', 't7.scls_id = t2.uacc_ext_salary_classes', "left");
			$this->db->where("t1.uacc_active", true);
			$this->db->where("t1.uacc_suspend", false);
			$this->db->where('t1.is_admin', FALSE);
			$this->db->order_by('t1.first_name', 'asc');
			$query_result = $this->db->get();
			if ($query_result->num_rows() > 0) {
				$return_data = $query_result->result_array();
			}
			return $return_data;
		}
	}

	/**
	 * Insert resignation form and send email
	*/
	public function resign_form_insert($uacc_id = NULL){
		$return_value = FALSE;
		$current_user_id = $this->current_user["uacc_id"];
		if($uacc_id){
			try {
				//Resignation Status List
				$resign_status_list = $this->config->item("resignation_status");
				$approved_key = $resign_status_list[0]['key'];
				$reject_key = $resign_status_list[1]['key'];
				$applied_key = $resign_status_list[2]['key'];
				$withdrawal_key = $resign_status_list[3]['key'];
				$left_without_notice_key = $resign_status_list[4]['key'];
				$laid_off_key = $resign_status_list[5]['key'];
				$left_key = $resign_status_list[6]['key'];

				$approved_value = $resign_status_list[0]['value'];
				$reject_value = $resign_status_list[1]['value'];
				$applied_value = $resign_status_list[2]['value'];
				$withdrawal_value = $resign_status_list[3]['value'];
				$left_without_notice_value = $resign_status_list[4]['value'];
				$laid_off_value = $resign_status_list[5]['value'];
				$left_value = $resign_status_list[6]['value'];

				//$system_notice_duration = $this->config->item("system_notice_period_date_duration");

				$this->db->trans_begin();
				if(isset($_POST['resignation_form']) && !empty($_POST['resignation_form'])){
					$get_preference_data = get_preference_setting();
					$system_notice_duration = $get_preference_data['notice_period'];
					
					$emp_resig_date = date("Y-m-d");
					$system_notice_period_date = date('Y-m-d', strtotime('+'.$system_notice_duration.' months'));
					$resign_reason = $this->input->post("resign_reason");
					$resign_reason = json_encode($resign_reason);
					$resign_comment = trim($this->input->post("resign_comment"));
					$sub_reasons_array = $this->input->post("sub_reasons_array");
					$sub_reasons = json_encode($sub_reasons_array);

					$user_data = array(
						'uacc_ext_resignation_date' => $emp_resig_date,
					);
					$this->db->where('uacc_id', $uacc_id);
					$this->db->update('user_accounts_extrainfo', $user_data);

					//insert resignation master data
					$insert_resign_data = array(
						'uacc_id' => $uacc_id,
						'resign_ext_resignation_date' => $emp_resig_date,
						'uacc_ext_resig_status' => $applied_key,
						'uacc_ext_resig_sys_notice_last_date' => $system_notice_period_date,
						'uacc_ext_resign_reason' => $resign_reason,
						'uacc_ext_resign_sub_reasons' => $sub_reasons,
						'uacc_ext_resign_comment' => preg_replace('~>\\s+<~m', '><', $resign_comment),
						'created_by' => $current_user_id,
						'updated_by' => $current_user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
					);

					$this->db->insert("resignation_master", $insert_resign_data);
					$resign_id = $this->db->insert_id();

				}elseif(isset($_POST['withdrawal_form']) && !empty($_POST['withdrawal_form'])){
					$resign_id = trim($this->input->post("resign_id"));
					$withdrawal_date = date("Y-m-d");
					$withdrawal_description = trim($this->input->post("withdrawal_description"));

					$user_data = array(
						'uacc_ext_resignation_date' => NULL,
					);
					$this->db->where('uacc_id', $uacc_id);
					$this->db->update('user_accounts_extrainfo', $user_data);

					//update resignation master table
					$update_resign_data = array(
						'uacc_ext_resig_status' => $withdrawal_key,
						'uacc_ext_withdraw_date' => $withdrawal_date,
						'uacc_ext_withdraw_comment' => preg_replace('~>\\s+<~m', '><', $withdrawal_description),
						'updated_by' => $current_user_id,
						'updated_date' => date("Y-m-d H:i:s"),
					);
					//update resignation record
					$this->db->where('id', $resign_id);
					$this->db->update('resignation_master', $update_resign_data);

				}elseif(isset($_POST['applied_step_form']) && !empty($_POST['applied_step_form'])){
					$resign_reason = trim($this->input->post("resign_reason"));
					$resign_comment = trim($this->input->post("resign_comment"));

					$user_data = array(
						'uacc_ext_resign_reason' => $resign_reason,
						'uacc_ext_resign_comment' => $resign_comment,
					);

				}elseif(isset($_POST['status_step_form']) && !empty($_POST['status_step_form'])){
					$resign_reason = trim($this->input->post("resign_reason"));
					$resign_comment = trim($this->input->post("resign_comment"));

					$user_data = array(
						'uacc_ext_resign_reason' => $resign_reason,
						'uacc_ext_resign_comment' => preg_replace('~>\\s+<~m', '><', $resign_comment),
					);

				}elseif(isset($_POST['without_notice_form']) && !empty($_POST['without_notice_form'])){
					$uacc_ext_without_notice_comment = trim($this->input->post("uacc_ext_without_notice_comment"));
					$without_status = trim($this->input->post("without_status"));
					$stop_coming_date = trim($this->input->post("stop_coming_date"));
					$stop_coming_date = date_create($stop_coming_date);
					$stop_coming_date = date_format($stop_coming_date,"Y-m-d ");

					if($without_status == $left_without_notice_key){
						$without_resign_status = $left_without_notice_key;
					}else{
						$without_resign_status = $laid_off_key;
					}

					//insert resignation master data
					$insert_resign_data = array(
						'uacc_id' => $uacc_id,
						'resign_ext_resignation_date' => $stop_coming_date,
						'stop_coming_date' => $stop_coming_date,
						'uacc_ext_resig_status' => $without_resign_status,
						'uacc_ext_without_notice_comment' => preg_replace('~>\\s+<~m', '><', $uacc_ext_without_notice_comment),
						'uacc_ext_resig_approve_notice_last_date' => $stop_coming_date,
						'uacc_ext_last_date' => $stop_coming_date,
						'created_by' => $current_user_id,
						'updated_by' => $current_user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
					);
					$this->db->insert("resignation_master", $insert_resign_data);
					$resign_id = $this->db->insert_id();
					$return_value = array($resign_id, $uacc_id);

					$user_data = array(
						'uacc_ext_resignation_date' => $stop_coming_date,
						//'uacc_ext_resig_approve_notice_last_date' => $stop_coming_date,
					);
					$this->db->where('uacc_id', $uacc_id);
					$this->db->update('user_accounts_extrainfo', $user_data);

				}elseif(isset($_POST['app_reject_form']) && !empty($_POST['app_reject_form'])){
					$approve_db_notice_period_last_date = NULL;
					$resign_id = trim($this->input->post("resign_id"));
					$resign_status = trim($this->input->post("resign_status"));
					$resign_notice_approve_date = trim($this->input->post("resign_notice_approve_date"));
					$uacc_ext_resig_approved_date = date("Y-m-d");
					$assing_snoflakes_user_id = $this->input->post("assing_snoflakes_user_id");
					$uacc_ext_approve_reject_comment = trim($this->input->post("uacc_ext_approve_reject_comment"));
					$resign_notice_approve_date = ($resign_status == 1)?$resign_notice_approve_date:NULL;
					if($resign_notice_approve_date){
						$approve_notice_last_date = date_create($resign_notice_approve_date);
						$approve_db_notice_period_last_date = date_format($approve_notice_last_date,"Y-m-d ");	
					}

					//update resignation master table
					$update_resign_data = array(
						'uacc_ext_resig_status' => $resign_status,
						'uacc_ext_resig_approve_notice_last_date' => $approve_db_notice_period_last_date,
						'uacc_ext_approve_reject_comment' => preg_replace('~>\\s+<~m', '><', $uacc_ext_approve_reject_comment),
						'uacc_ext_resig_approved_date' => $uacc_ext_resig_approved_date,
						'uacc_ext_resign_approver_uacc_id' => $current_user_id,
						'updated_by' => $current_user_id,
						'updated_date' => date("Y-m-d H:i:s"),
					);
					//update resignation record
					$this->db->where('id', $resign_id);
					$this->db->update('resignation_master', $update_resign_data);

					if($resign_status == $reject_key){
						$user_data = array(
							'uacc_ext_resignation_date' => NULL,
						);
						$this->db->where('uacc_id', $uacc_id);
						$this->db->update('user_accounts_extrainfo', $user_data);
					}

					//Insert Assign Snowflakes User
					if(!empty($assing_snoflakes_user_id)){
					/**
					 * This code is commented while implementation of assign password functionality in the snowflakes module 25/12/2024
					 */
						// $this->db->select('id , resign_uacc_id');
						// $this->db->from('assign_snowflakes_user');
						// $this->db->where("resign_uacc_id", $uacc_id);
						// $get_assign_user = $this->db->get(); //get users to assign snowflakes.
						// if ($get_assign_user->num_rows() > 0) { //already assign to first deleted record after insert record
						// 	$getDataToUpdate = $get_assign_user->result_array();
						// 	foreach ($getDataToUpdate as $getAssignDataTo) {
						// 		//$this->db->select('id , resign_uacc_id');
						// 		$this->db->where('id', $getAssignDataTo['id']);
						// 		$this->db->where('resign_uacc_id', $getAssignDataTo['resign_uacc_id']);
						// 		$this->db->delete('assign_snowflakes_user');
						// 	} 
						// }
						
						foreach($assing_snoflakes_user_id as $assignSnowflakesUaccId){
							$assignId[] = $assignSnowflakesUaccId;
							$insertAssignPassData[] = array(
								"assign_uacc_id" => $assignSnowflakesUaccId,
								"resign_uacc_id" => $uacc_id,
								"resign_id" => $resign_id,
								"status" => intval(0),
								"created_by" => $current_user_id,
								'updated_by' => $current_user_id,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								'is_delete' => intval(1),
							);
						}
						if(!empty($insertAssignPassData)){
							$this->db->insert_batch('assign_snowflakes_user', $insertAssignPassData); //insert assign user data
						}
					}

				}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
					$resign_id = trim($this->input->post("resign_id"));

					$rate_challenges_satisfaction_job = trim($this->input->post("rate_challenges_satisfaction_job"));
					$rate_authority_commensurate = trim($this->input->post("rate_authority_commensurate"));
					$rate_recognition_respect = trim($this->input->post("rate_recognition_respect"));
					$rate_opportunity_growth = trim($this->input->post("rate_opportunity_growth"));
					$rate_compensation_to_job = trim($this->input->post("rate_compensation_to_job"));
					$rate_quality_superior = trim($this->input->post("rate_quality_superior"));
					$rate_employee_welfare = trim($this->input->post("rate_employee_welfare"));
					$rate_training_policy = trim($this->input->post("rate_training_policy"));
					$rate_emp_decision_making = trim($this->input->post("rate_emp_decision_making"));
					$organization_culture = trim($this->input->post("organization_culture"));
					$openness_trust = trim($this->input->post("openness_trust"));
					$working_conditions = trim($this->input->post("working_conditions"));
					$communication_process = trim($this->input->post("communication_process"));
					$team_work = trim($this->input->post("team_work"));
					$hr_personal_policies = trim($this->input->post("hr_personal_policies"));
					$freedom_work_creatively = trim($this->input->post("freedom_work_creatively"));
					$emp_encourage_respo = trim($this->input->post("emp_encourage_respo"));
					$support_from_peers = trim($this->input->post("support_from_peers"));

					$user_data = array(
						'is_exit_form_submit' => 1,
						'organization_treat' => trim($this->input->post("organization_treat")),
						'rejoin_organization' => trim($this->input->post("rejoin_organization")),
						'regarding_appreciation' => trim($this->input->post("regarding_appreciation")),
						'rate_challenges_satisfaction_job' => $rate_challenges_satisfaction_job,
						'rate_challenges_satisfaction_job_reason' => ($rate_challenges_satisfaction_job == intval(4)) ? trim($this->input->post("rate_challenges_satisfaction_job_reason")) : NULL,
						'rate_authority_commensurate' => $rate_authority_commensurate,
						'rate_authority_commensurate_reason' => ($rate_authority_commensurate == intval(4)) ? trim($this->input->post("rate_authority_commensurate_reason")) : NULL,
						'rate_recognition_respect' => $rate_recognition_respect,
						'rate_recognition_respect_reason' => ($rate_recognition_respect == intval(4)) ? trim($this->input->post("rate_recognition_respect_reason")) : NULL,
						'rate_opportunity_growth' => $rate_opportunity_growth,
						'rate_opportunity_growth_reason' => ($rate_opportunity_growth == intval(4)) ? trim($this->input->post("rate_opportunity_growth_reason")) : NULL,
						'rate_compensation_to_job' => $rate_compensation_to_job,
						'rate_compensation_to_job_reason' => ($rate_compensation_to_job == intval(4)) ? trim($this->input->post("rate_compensation_to_job_reason")) : NULL,
						'rate_quality_superior' => $rate_quality_superior,
						'rate_quality_superior_reason' => ($rate_quality_superior == intval(4)) ? trim($this->input->post("rate_quality_superior_reason")) : NULL,
						'rate_employee_welfare' => $rate_employee_welfare,
						'rate_employee_welfare_reason' => ($rate_employee_welfare == intval(4)) ? trim($this->input->post("rate_employee_welfare_reason")) : NULL,
						'rate_training_policy' => $rate_training_policy,
						'rate_training_policy_reason' => ($rate_training_policy == intval(4)) ? trim($this->input->post("rate_training_policy_reason")) : NULL,
						'rate_emp_decision_making' => $rate_emp_decision_making,
						'rate_emp_decision_making_reason' => ($rate_emp_decision_making == intval(4)) ? trim($this->input->post("rate_emp_decision_making_reason")) : NULL,
						'organization_culture' => $organization_culture,
						'organization_culture_reason' => ($organization_culture == intval(4)) ? trim($this->input->post("organization_culture_reason")) : NULL,
						'openness_trust' => $openness_trust,
						'openness_trust_reason' => ($openness_trust == intval(4)) ? trim($this->input->post("openness_trust_reason")) : NULL,
						'working_conditions' => $working_conditions,
						'working_conditions_reason' => ($working_conditions == intval(4)) ? trim($this->input->post("working_conditions_reason")) : NULL,
						'communication_process' => $communication_process,
						'communication_process_reason' => ($communication_process == intval(4)) ? trim($this->input->post("communication_process_reason")) : NULL,
						'team_work' => $team_work,
						'team_work_reason' => ($team_work == intval(4)) ? trim($this->input->post("team_work_reason")) : NULL,
						'hr_personal_policies' => $hr_personal_policies,
						'hr_personal_policies_reason' => ($hr_personal_policies == intval(4)) ? trim($this->input->post("hr_personal_policies_reason")) : NULL,
						'freedom_work_creatively' => $freedom_work_creatively,
						'freedom_work_creatively_reason' => ($freedom_work_creatively == intval(4)) ? trim($this->input->post("freedom_work_creatively_reason")) : NULL,
						'emp_encourage_respo' => $emp_encourage_respo,
						'emp_encourage_respo_reason' => ($emp_encourage_respo == intval(4)) ? trim($this->input->post("emp_encourage_respo_reason")) : NULL,
						'support_from_peers' => $support_from_peers,
						'support_from_peers_reason' => ($support_from_peers == intval(4)) ? trim($this->input->post("support_from_peers_reason")) : NULL,
						'updated_by' => $current_user_id,
						'updated_date' => date("Y-m-d H:i:s"),
					);

					//update resignation record
					$this->db->where('id', $resign_id);
					$this->db->update('resignation_master', $user_data);
				}elseif(isset($_POST['checklist_step_form']) && !empty($_POST['checklist_step_form'])){
					$assets_data = array();
					$resign_id = trim($this->input->post("resign_id"));
					$add_all_pass = trim($this->input->post("add_all_pass"));
					$add_all_pass_date = trim($this->input->post("add_all_pass_date"));
					$add_all_pass_message = trim($this->input->post("add_all_pass_message"));
					$remove_server_access = trim($this->input->post("remove_server_access"));
					$remove_server_access_date = trim($this->input->post("remove_server_access_date"));
					$remove_server_access_message = trim($this->input->post("remove_server_access_message"));
					$committed_in_git = trim($this->input->post("committed_in_git"));
					$committed_in_git_date = trim($this->input->post("committed_in_git_date"));
					$committed_in_git_message = trim($this->input->post("committed_in_git_message"));
					$punch_card_return = trim($this->input->post("punch_card_return"));
					$punch_card_return_date = trim($this->input->post("punch_card_return_date"));
					$punch_card_return_message = trim($this->input->post("punch_card_return_message"));
					$all_hardware_return = trim($this->input->post("all_hardware_return"));
					$all_hardware_return_date = trim($this->input->post("all_hardware_return_date"));
					$all_hardware_return_message = trim($this->input->post("all_hardware_return_message"));
					$assets_data = !empty($_POST['assets_list']) ? $_POST['assets_list'] : NULL; //get assets data

					if($add_all_pass_date && $add_all_pass == 1){
						$add_all_pass_date = date_create($add_all_pass_date);
						$add_all_pass_date = date_format($add_all_pass_date,"Y-m-d ");	
					}else{
						$add_all_pass_date = NULL;	
					}

					if($remove_server_access_date && $remove_server_access == 1){
						$remove_server_access_date = date_create($remove_server_access_date);
						$remove_server_access_date = date_format($remove_server_access_date,"Y-m-d ");	
					}else{
						$remove_server_access_date = NULL;	
					}

					if($committed_in_git_date && $committed_in_git == 1){
						$committed_in_git_date = date_create($committed_in_git_date);
						$committed_in_git_date = date_format($committed_in_git_date,"Y-m-d ");	
					}else{
						$committed_in_git_date = NULL;	
					}

					if($punch_card_return_date && $punch_card_return == 1){
						$punch_card_return_date = date_create($punch_card_return_date);
						$punch_card_return_date = date_format($punch_card_return_date,"Y-m-d ");	
					}else{
						$punch_card_return_date = NULL;	
					}

					if($all_hardware_return_date && $all_hardware_return == 1){
						$all_hardware_return_date = date_create($all_hardware_return_date);
						$all_hardware_return_date = date_format($all_hardware_return_date,"Y-m-d ");	
					}else{
						$all_hardware_return_date = NULL;
					}

					$user_data = array(
						//'uacc_id' => $uacc_id,
						'add_all_pass' => $add_all_pass,
						'add_all_pass_date' => $add_all_pass_date,
						'add_all_pass_message' => preg_replace('~>\\s+<~m', '><', $add_all_pass_message),
						'remove_server_access' => $remove_server_access,
						'remove_server_access_date' => $remove_server_access_date,
						'remove_server_access_message' => preg_replace('~>\\s+<~m', '><', $remove_server_access_message),
						'committed_in_git' => $committed_in_git,
						'committed_in_git_date' => $committed_in_git_date,
						'committed_in_git_message' => preg_replace('~>\\s+<~m', '><', $committed_in_git_message),
						'punch_card_return' => $punch_card_return,
						'punch_card_return_date' => $punch_card_return_date,
						'punch_card_return_message' => preg_replace('~>\\s+<~m', '><', $punch_card_return_message),
						'all_hardware_return' => $all_hardware_return,
						'all_hardware_return_date' => $all_hardware_return_date,
						'all_hardware_return_message' => preg_replace('~>\\s+<~m', '><', $all_hardware_return_message),
						'updated_by' => $current_user_id,
						'updated_date' => date("Y-m-d H:i:s"),
					);

					//update resignation record
					$this->db->where('id', $resign_id);
					$this->db->update('resignation_master', $user_data);

					if(!empty($assets_data)){
						$userId = $_POST['user_id'];
						foreach ($assets_data as $key => $value) {
							$assetId = $value['assetsId'];
							$isAvailable = $value['fieldVal'];
							if($isAvailable == 1){
								//Assets code available
								$assetsData = array();
								$assetsData = assignedAssets($userId);
								if(!empty($assetsData)){
									foreach ($assetsData as $key => $value) {
										$assId = $assetId;
										$assetMasterData = array(
											"is_occupied" => FALSE,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										$this->db->where('id', $assId);
										$this->db->update('assets_manage_masters', $assetMasterData);
									}
								}
								
								$assetUserdata = array(
									"updated_date" => date("Y-m-d H:i:s"),
									"to_date" => date("Y-m-d"),
									"is_delete" => TRUE,
									'is_active_resign' => TRUE,
								);
								$this->db->where('uacc_id', $userId);
								$this->db->where('ass_id', $assId);
								$this->db->where('is_delete', FALSE);
								$this->db->update('assets_user_masters', $assetUserdata);
								//End Assets available code for checklist
							}else{
								$assetUserdata = array(
									"updated_date" => date("Y-m-d H:i:s"),
									'is_active_resign' => TRUE,
								);
								$this->db->where('uacc_id', $userId);
								$this->db->where('ass_id', $assId);
								$this->db->where('is_delete', FALSE);
								$this->db->update('assets_user_masters', $assetUserdata);
							}
						}
					}

				}elseif(isset($_POST['finalgoodbye_step_form']) && !empty($_POST['finalgoodbye_step_form'])){
					$uacc_ext_resig_approve_notice_last_date = NULL;
					$resign_id = trim($this->input->post("resign_id"));
					$leave_taken = trim($this->input->post("leave_taken"));
					//$uacc_ext_last_date = trim($this->input->post("uacc_ext_last_date"));
					$document_provided = trim($this->input->post("document_provided"));
					$notice_period_served = trim($this->input->post("notice_period_served"));
					//$notice_period_served = ((isset($notice_period_served) && !empty($notice_period_served)) ? 1 : 0);
					$document_list = trim($this->input->post("document_list"));
					
					$final_leave_no_days = $extended_notice_period_date = NULL;
					if($leave_taken == 1){
						$final_leave_no_days = trim($this->input->post("final_leave_no_days"));
						$extended_notice_period_date = trim($this->input->post("extended_notice_period_date"));
						if($extended_notice_period_date){
							$extended_notice_period_date = date_create($extended_notice_period_date);
							$extended_notice_period_date = date_format($extended_notice_period_date,"Y-m-d ");	
						}					
					}

					$this->db->select("t1.uacc_ext_resig_approve_notice_last_date");
					$this->db->from("resignation_master t1");
					$this->db->where('t1.id', $resign_id);
					$sql_query_set = $this->db->get();
					if ($sql_query_set->num_rows() > 0) {
						$return_data = $sql_query_set->row();
						$uacc_ext_resig_approve_notice_last_date = $return_data->uacc_ext_resig_approve_notice_last_date;
					}
					$resign_data = array(
						'leave_taken' => $leave_taken,
						//'uacc_ext_resig_status' => $left_key,
						//'uacc_ext_last_date' => $uacc_ext_last_date,
						'final_leave_no_days' => $final_leave_no_days,
						'extended_notice_period_date' => $extended_notice_period_date,
						'notice_period_served' => $notice_period_served,
						'document_provided' => $document_provided,
						'document_list' => preg_replace('~>\\s+<~m', '><', $document_list),
						'updated_by' => $current_user_id,
						'updated_date' => date("Y-m-d H:i:s"),
					);

					if(isset($_POST['left_status']) && !empty($_POST['left_status'])){
						$resign_data['uacc_ext_resig_status'] = $left_key;
					}

					$uacc_ext_last_date = trim($this->input->post("uacc_ext_last_date"));
					if(isset($uacc_ext_last_date) && !empty($uacc_ext_last_date) ){
						$uacc_ext_last_date = date_create($uacc_ext_last_date);
						$uacc_ext_last_date = date_format($uacc_ext_last_date,"Y-m-d ");
						$resign_data['uacc_ext_last_date'] = $uacc_ext_last_date;
					}

					//update resignation record
					$this->db->where('id', $resign_id);
					$this->db->update('resignation_master', $resign_data);

					if(isset($uacc_ext_last_date) && !empty($uacc_ext_last_date) ){
						$uacc_ext_resig_approve_notice_last_date = $uacc_ext_last_date;
					}
					$user_data = array(
						'final_good_bye' => TRUE,
						'uacc_ext_resig_approve_notice_last_date' => $uacc_ext_resig_approve_notice_last_date,
					);
					//update user_accounts_extrainfo
					$this->db->where('uacc_id', $uacc_id);
					$this->db->update('user_accounts_extrainfo', $user_data);

					//on final step good bye make user status blocked
					$block_data = array(
						'uacc_suspend' => TRUE,
					);
					$this->db->where('uacc_id', $uacc_id);
					$this->db->update('user_accounts', $block_data);
				}

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into inserting data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					$this->db->select("t2.*, t3.uacc_id,t3.uacc_email,t3.last_name,t3.first_name");
					$this->db->from("resignation_master t2");
					$this->db->join(' user_accounts t3', 't3.uacc_id = t2.uacc_id', "inner");
					$this->db->where('t2.id', $resign_id);
					$sql_query_set = $this->db->get();
					if ($sql_query_set->num_rows() > 0) {
						$sql_query_result = $sql_query_set->row_array();
						$resignation_status = $sql_query_result['uacc_ext_resig_status'];
						$uacc_email = $sql_query_result['uacc_email'];
						$resignation_date = $sql_query_result['resign_ext_resignation_date'];
						$resign_reason = $sql_query_result['uacc_ext_resign_reason'];
						$sub_reasons = $sql_query_result['uacc_ext_resign_sub_reasons'];
						$resign_comment = $sql_query_result['uacc_ext_resign_comment'];
						$withdraw_date = $sql_query_result['uacc_ext_withdraw_date'];
						$withdraw_comment = $sql_query_result['uacc_ext_withdraw_comment'];
						$system_notice_last_date = $sql_query_result['uacc_ext_resig_sys_notice_last_date'];
						$approve_notice_last_date = $sql_query_result['uacc_ext_resig_approve_notice_last_date'];
						$approve_date = $sql_query_result['uacc_ext_resig_approved_date'];
						$resign_status_message = $sql_query_result['uacc_ext_approve_reject_comment'];
						
						$send_resignation_date = $send_withdraw_date = $send_approve_date = $send_system_notice_last_date = $send_approve_notice_last_date = $send_resign_reason = $send_resignation_status = "";
						if($resignation_date){
							$resignation_date = date_create($resignation_date);
                        	$send_resignation_date = date_format($resignation_date,"d-M-Y");
						}
						if($withdraw_date){
							$withdraw_date = date_create($withdraw_date);
                        	$send_withdraw_date = date_format($withdraw_date,"d-M-Y");
						}
						if($approve_date){
							$approve_date = date_create($approve_date);
                        	$send_approve_date = date_format($approve_date,"d-M-Y");
						}
						if($system_notice_last_date){
							$system_notice_last_date = date_create($system_notice_last_date);
                        	$send_system_notice_last_date = date_format($system_notice_last_date,"d-M-Y");
						}
						
						if($approve_notice_last_date){
							$approve_notice_last_date = date_create($approve_notice_last_date);
                        	$send_approve_notice_last_date = date_format($approve_notice_last_date,"d-M-Y");
						}

						if($resign_reason){
							$send_resign_reason = '';
							$arrayReasonCon = $arraySubReasonCon = $resi_reason_sub_lis = $resi_reason_list = $resi_reason_sub_list = array();
							$arrayReasonCon = json_decode($resign_reason);
							$arraySubReasonCon = json_decode($sub_reasons);
							$resi_reason_list = get_resignation_reasons_list();

							$send_resign_reason .= '<ul>';
							foreach ($resi_reason_list as $desg_key => $desg_value) {
								foreach ($arrayReasonCon as $key => $value) {
									if (isset($value) && intval($value) == intval($desg_value['id'])) {
										$sendData = $desg_value['title'];
										$resi_reason_sub_list = get_resignation_sub_reasons_list($value);

										$send_resign_reason .= '<li>'.$desg_value['title'];
										$send_resign_reason .= '<ul>';

										foreach ($resi_reason_sub_list as $subkey => $subvalue) {
											$dataValue = '';
											$dataValue = $subvalue['title'];
											$dataMainId = $subvalue['resign_reason_id'];
											$dataVariable = '';
											foreach ($arraySubReasonCon as $keysub => $valuesub) {
												if (isset($valuesub) && intval($valuesub) == intval($subvalue['id'])) {
													if (isset($value) && intval($value) == intval($dataMainId)) {
														if($dataVariable){
															$send_resign_reason .=	'<li>'.$dataValue.'</li>';
															$dataVariable .=	'<li>'.$dataValue.'</li>';
														}else{
															$send_resign_reason .=	'<li>'.$dataValue.'</li>';
															$dataVariable .=	'<li>'.$dataValue.'</li>';
														}
													}
												}
											}
										}
										$send_resign_reason .= '</ul></li>';
									}
								} 
							}
							$send_resign_reason .= '</ul>';
						}
						// $this->load->model("administrative/email_temp_m");
						// $this->load->library('parser');
						$resign_mail_data['user_name'] = ucfirst($sql_query_result['first_name']. ' '. $sql_query_result['last_name']);

						if($_POST['resignation_form']){
							$resign_mail_data['email_type'] =  "Apply Resignation";
							$resign_mail_data["resignation_date"] = "Resignation Date: ".$send_resignation_date;
							$resign_mail_data["system_notice_period_last_date"] = "System Notice Period Last Date: ".$send_system_notice_last_date;
							$resign_mail_data["resignation_reason"] = "Resignation Reason: ".$send_resign_reason;
							$resign_mail_data["resignation_message"] = "Resignation Message: ".$resign_comment;

							$resign_mail_data["resignation_status"] = "";
							$resign_mail_data["withdraw_date"] = "";
							$resign_mail_data["withdraw_message"] = "";
							$resign_mail_data["approve_notice_period_last_date"] = "";
							$resign_mail_data["approve_date"] = "";
							$resign_mail_data["status_message"] = "";

						}elseif($_POST['withdrawal_form']){	
							$resign_mail_data['email_type'] =  "Withdraw Resignation";
							$resign_mail_data["withdraw_date"] = "Withdraw Date: ".$send_withdraw_date;
							$resign_mail_data["withdraw_message"] = "Withdraw Mesage: ".$withdraw_comment;
							$resign_mail_data["resignation_date"] = "Resignation Date: ".$send_resignation_date;
							$resign_mail_data["system_notice_period_last_date"] = "System Notice Period Last Date: ".$send_system_notice_last_date;
							$resign_mail_data["resignation_reason"] = "Resignation Reason: ".$send_resign_reason;
							$resign_mail_data["resignation_message"] = "Resignation Message: ".$resign_comment;
							$resign_mail_data["resignation_status"] = "";
							$resign_mail_data["approve_date"] = "";
							$resign_mail_data["approve_notice_period_last_date"] = "";
							$resign_mail_data["status_message"] = "";
							
						}else if($_POST['app_reject_form']){
							if($resignation_status == $reject_key){
								$resign_mail_data['email_type'] =  "Reject Resignation";
								$send_resignation_status = $reject_value;
							}else if($resignation_status == $approved_key){
								$resign_mail_data['email_type'] =  "Approved Resignation";
								$send_resignation_status = $approved_value;
							}

							$resign_mail_data["resignation_date"] = "Resignation Date: ".$send_resignation_date;
							$resign_mail_data["system_notice_period_last_date"] = "System Notice Period Last Date: ".$send_system_notice_last_date;
							$resign_mail_data["resignation_reason"] = "Resignation Reason: ".$send_resign_reason;
							$resign_mail_data["resignation_message"] = "Resignation Message: ".$resign_comment;
							//$resign_mail_data["approve_date"] = "Approve Date: ".$send_approve_date;
							$resign_mail_data["approve_date"] = "";
							$resign_mail_data["resignation_status"] = "";
							//$resign_mail_data["resignation_status"] = "Resignation Status: ".$send_resignation_status;
							$resign_mail_data["status_message"] = "Resignation Status Message: ".$resign_status_message;

							if($send_approve_notice_last_date){
								$resign_mail_data["approve_notice_period_last_date"] = "Approve Notice Period Last Date: ".$send_approve_notice_last_date;
							}else{
								$resign_mail_data["approve_notice_period_last_date"] = "";
							}
							$resign_mail_data["withdraw_date"] = "";
							$resign_mail_data["withdraw_message"] = "";
						}
					
						if($_POST['resignation_form'] || $_POST['withdrawal_form'] || $_POST['app_reject_form']){
							$this->load->model("administrative/email_temp_m");
						 	$this->load->library('parser');
							$resign_mail_data['user_name'] = ucfirst($sql_query_result['first_name']. ' '. $sql_query_result['last_name']);
							$resign_mail_data["date_time"] = date("d M,Y h:i A");
							$email_type_key = "resignation";
							$email_data["to"] = array(HR_EMAIL);
							$email_data["cc"] = array($sql_query_result["uacc_email"]);
							$email_template = $this->email_temp_m->index(NULL, $email_type_key);
							$email_template = $email_template[0];
							$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $resign_mail_data, TRUE);
							$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $resign_mail_data, TRUE);
							$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);
							
							if (!send_email_dynamic($email_data)) {
								$this->auth->set_error_message("Something went to wrong in email sending");
							}
						}
					}

					if(!$_POST['without_notice_form']){
						$return_value = TRUE;
					}
				}
				return $return_value;
			}catch (Exception $e) {
				$this->db->trans_rollback();
			}
		}
	}

	//Generate PDF File
	public function generateExitPdfFile($getPdfGenerateData){
		if(isset($getPdfGenerateData) && !empty($getPdfGenerateData)){
			$this->load->library('Pdf');
			$user_accounts = $getPdfGenerateData['user_accounts'];
			$first_name = $user_accounts['first_name'];
			$last_name = $user_accounts['last_name'];
			$folder_name = $user_accounts['uacc_aws_folder'];
			$pdf_para = "exit-form";
			$is_new_folder_created = FALSE;
			if(empty($folder_name)){
				$is_new_folder_created = TRUE;
				$create_folder_para = $this->employee_folder_name;
				$folder_name=create_candidate_s3_folder($first_name,$last_name, $create_folder_para);
			}
			$desination_path = $this->config->item("user_letters_path");
			if (!file_exists($desination_path)) {
				mkdir($desination_path);
			}

			if(ENVIRONMENT == "development"){
				//explode folder name
				if(!empty($folder_name)){
					$get_ex_folder = explode("/",$folder_name);
					$main_folder = $get_ex_folder[0];
					$main_folder = rtrim($main_folder, '/') . '/';
					$desination_path = $desination_path . $main_folder;
					if (!file_exists($desination_path)) {
						mkdir($desination_path);
					}
					$sub_folder = $get_ex_folder[1];
					$sub_folder = rtrim($sub_folder, '/') . '/';
					$desination_path = $desination_path.$sub_folder;
					if (!file_exists($desination_path)) {
						mkdir($desination_path);
					}
				}
			}
			$s3_file = create_candidate_s3_file($first_name , $last_name, "pdf", $pdf_para);

			$desination_path = $desination_path . $s3_file;
			if (file_exists($desination_path)) {
				unlink($desination_path);
			}

			$this->load->library('Pdfexitform');
			$pdf = new Pdfexitform('P', 'mm', 'A4', true, 'UTF-8', false);
			$pdf->SetMargins(DY_LETTER_LEFT_MARGIN, DY_LETTER_TOP_MARGIN, DY_LETTER_RIGHT_MARGIN);//left,top,right
			$pdf->AddPage();
			$html = $this->load->view('user/print_resign_exit_form', $getPdfGenerateData, TRUE);
			$pdf->writeHTML($html, true, false, true, false, '');
			$pdf->Output(FCPATH . $desination_path, 'F');
			return array('s3_file' => $s3_file, 'desination_path' => $desination_path, "is_new_folder_created" => $is_new_folder_created, "aws_folder_name" => $folder_name);
			return true;
		}
	}

	/**
	*Get resignation user list 
	*/
	public function get_resignation_user_list(){
		$return_data = array();
		$this->db->select("t1.uacc_id, t1.first_name, t1.last_name, t2.uacc_ext_resignation_date, t2.uacc_ext_resign_reason, t2.uacc_ext_resig_status, t2.uacc_ext_resig_approved_date, t2.uacc_ext_resig_sys_notice_last_date, t2.uacc_ext_resig_approve_notice_last_date");
		$this->db->from("user_accounts t1");
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t2.uacc_ext_resignation_date IS NOT NULL', null, false);
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->result_array();
		}
		return $return_data;
	}

	/**
	*Get resignation list of specific user 
	*/
	public function resignation_list_count($uacc_id = NULL){
		$return_data = 0;
		$this->db->from("resignation_master t1");
		if(isset($uacc_id) && !empty($uacc_id)){
			$this->db->where('t1.uacc_id', $uacc_id);
		}
		$sql_query_set = $this->db->get();
		$return_data =  $sql_query_set->num_rows();
		return $return_data;
	}

	/**
	*Get Single Resignation id if user have only single resignation 
	*/
	public function get_single_resign_id($uacc_id=NULL){
		$return_data = "";
		$this->db->select('t1.id');
		$this->db->where('uacc_id', $uacc_id);
		$this->db->from(' resignation_master t1');
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_value = $sql_query->row();
				$return_data = $return_value->id; 
			}
			return $return_data;
	}

	/**
	*Get Resignation Details using specific id
	*/
	public function get_resignation_details($resign_id = NULL){
		$return_data = array();
		$this->db->select("t1.*, t2.first_name, t2.last_name");
		$this->db->from("resignation_master t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		//$this->db->where('t1.is_delete', FALSE);
		if(isset($resign_id) && !empty($resign_id)){
			$this->db->where('t1.id', $resign_id);
		}
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->result_array();
			$return_data = $return_data[0];
		}
		return $return_data;
	}

	/**
	*List of resignation of specific user 
	*/
	public function get_specific_user_resignation_details($uacc_id=NULL){
		$return_data = array();
		$this->db->select("t1.*, t2.first_name, t2.last_name");
		$this->db->from("resignation_master t1");
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner");
		$this->db->where('t1.uacc_id', $uacc_id);
		$this->db->order_by("t1.id", "desc");
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->result_array();
		}
		return $return_data;
	}

	function resign_get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->result();
	}

	function resign_count_filtered() {
		$this->_get_datatables_query();
		$this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function resign_count_all() {
		$this->db->where('is_delete', false);
		$this->db->from($this->table);
		return $this->db->resign_count_all_results();
	}

	private function _get_datatables_query() {
		$this->db->from($this->table);
		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}

				//last loop
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	//On change reasons get sub reasons
	public function getAjaxSubreasons($getReasonsGroup = NULL, $getSubReasonsGroup = NULL){
		$return_data = NULL;
		$sql_select = array("t1.id","t1.resign_reason_id", "t1.title");
		$this->db->select($sql_select);
		if (isset($getReasonsGroup) && !empty($getReasonsGroup)) {
			$this->db->where_in('t1.resign_reason_id', $getReasonsGroup);
		}
		if (isset($getSubReasonsGroup) && !empty($getSubReasonsGroup)) {
			$this->db->where_in('t1.id', $getSubReasonsGroup);
		}
		$this->db->from('resignation_sub_reasons t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
	
	//On change get reasons data
	public function getAjaxReasons($getReasonsGroup){
		$return_data = NULL;
		$sql_select = array("t1.id","t1.title", "(SELECT count(`resign_reason_id`) FROM `resignation_sub_reasons` WHERE `resign_reason_id` = `t1`.`id` AND `is_delete` = FALSE AND `status` = TRUE ) as `total_sub_reasons`");
		$this->db->select($sql_select);
		if (isset($getReasonsGroup) && !empty($getReasonsGroup)) {
			$this->db->where_in('t1.id', $getReasonsGroup);
		}
		$this->db->from('resignation_reasons t1');
		$this->db->order_by('t1.title', 'asc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	/**For update user experience record */
	public function get_uacc_id(){
		$return_data = array();
		$this->db->select('uacc_id');
		$this->db->where('uacc_active', TRUE);
		$this->db->where('uacc_suspend', FALSE);
		$this->db->where('t1.is_admin', FALSE);
		$this->db->order_by('t1.first_name', 'asc');
		$this->db->from('user_accounts t1');
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
	}

	public function get_current_experience($uacc_id = NULL){
		$return_data = "";
		$this->db->select('uacc_ext_join_date, uacc_ext_user_exp_year, uacc_ext_user_exp_month');
		$this->db->where('uacc_id', $uacc_id);
		$this->db->from('user_accounts_extrainfo');
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
			return $return_data;
	}

	public function interview_time_experience_update($uacc_id, $interview_time_exp_year, $interview_time_exp_month){

		$interview_data = array(
			"uacc_ext_user_exp_year" => $interview_time_exp_year,
			"uacc_ext_user_exp_month" => $interview_time_exp_month,
		);

		$this->db->where("uacc_id", $uacc_id);
		$this->db->update('user_accounts_extrainfo', $interview_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into deleting candidate");
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	/**
	* if any date option is selected then after that date daily mail should send to return document
	*/
	public function	get_remind_for_document(){
		$return_data = TRUE;
		$email_data = array();
		$current_date = date("Y-m-d");
		$email_type_key = "remind_for_return_document";
		//$currentDate = date('Y-m-d', strtotime($current_date));

		$email_data["to"] = array(HR_EMAIL);
		$email_data["cc"] = array(ADMIN_EMAIL);
		//$email_data["bcc"] = array(ADMIN_EMAIL);

		$this->load->model("administrative/email_temp_m");
		$this->load->library('parser');

		$this->db->select('user_acc.uacc_email,user_acc.first_name, user_acc.last_name, user_acc.middle_name, user_acc_extra.type_of_document,canda.doc_return_date as can_doc_return_date');
		$this->db->from('user_accounts user_acc');
		$this->db->join('user_accounts_extrainfo user_acc_extra', 'user_acc.uacc_id = user_acc_extra.uacc_id', 'INNER JOIN');
		$this->db->join('candidate canda', 'user_acc.uacc_cand_id = canda.cand_id', 'INNER JOIN');
		$this->db->where('user_acc_extra.doc_return_after', TRUE);
		$this->db->where('user_acc_extra.doc_return_date IS NULL', null, false);
		$this->db->where('canda.doc_return_after', TRUE);
		$this->db->where('canda.doc_return_date IS NOT NULL', null, false);					
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$user_data = $sql_query->result_array();
			if($user_data){
				foreach ($user_data as $key => $v) {
					$can_doc_return_date = $v['can_doc_return_date'];
					if($current_date > $can_doc_return_date){
						$remind_mail_data['user_name'] = ucfirst($v['first_name']. ' '. $v['last_name']);
						$temp = strtotime($can_doc_return_date);
						$remind_mail_data['document_return_date'] = date("d M,Y", $temp);
						$remind_mail_data["date_time"] = date("d M,Y h:i A");
						$remind_mail_data["document_name"] = ucfirst($v['type_of_document']);
						$email_template = $this->email_temp_m->index(NULL, $email_type_key);
						$email_template = $email_template[0];
						$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $remind_mail_data, TRUE);
						$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $remind_mail_data, TRUE);
						$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

						if (!send_email_dynamic($email_data)) {
							$this->auth->set_error_message("Something went to wrong in email sending");
						}
					}	
				}
			}
		}
		return $return_data;
	}

	//Get designation list with key as a id and value as a title
	public function get_user_designation_list(){
		$data = array();
		$return_data = array();
		$this->db->select('t1.*');
		$this->db->order_by('t1.desg_name', 'asc');
		$this->db->from('user_desg t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$desig_data = $sql_query->result_array();
			if($desig_data){
				foreach ($desig_data as $key => $value) {	
					$data[$value['desg_id']] = $value['desg_name'];
					$return_data = $data;
				}
			}
		}
		return $return_data;
	}

	//Get other document list
	public function getOtherDocList($otherDocPath, $uacc_id){
		$returnData = array();
		$this->db->distinct('t1.id');
		$this->db->select('t1.*');
		$this->db->from('document_masters t1');
		$this->db->join('document_shares t2', 't1.id = t2.doc_id', "LEFT");
		$this->db->join('document_shares t3', 't1.id = t3.ref_doc_id AND `t1`.`is_all_user` = 1', "LEFT");
		$this->db->where('t1.path', $otherDocPath);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.to_uacc_id', $uacc_id);
		$this->db->where('t2.is_delete', FALSE);
		$this->db->order_by("t1.type", "asc");
		$this->db->order_by("t1.name", "asc");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->result_array();
		}
		return $returnData;
	}

	public function getDocData($docId){
		$returnData = array();
		$this->db->select('t1.*');
		$this->db->where('t1.id', $docId);
		$this->db->where('t1.other_doc', TRUE);
		$this->db->where('t1.is_all_user', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->from('document_masters t1');
		$this->db->order_by("t1.type", "asc");
		$this->db->order_by("t1.name", "asc");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->row();
		}
		return $returnData;
	}

	//for update user salary details
	public function userSalaryDetails($uacc_id, $uacc_ctc, $salaryClassId){
		$returnData = TRUE;
		if($uacc_id && $uacc_ctc && $salaryClassId){
			$this->db->select('t1.*');
			$this->db->where('t1.scls_is_active', TRUE);
			$this->db->where('t1.scls_id', $salaryClassId);
			$this->db->from('salary_classes t1');
			$temp_salary_classes_data = $this->db->get();
			if ($temp_salary_classes_data->num_rows() > 0) {
				$salary_classes_data = $temp_salary_classes_data->row_array();
				if (isset($salary_classes_data) && !empty($salary_classes_data)) {
					if ($uacc_ctc > 0) {
						$cal_basic = $cal_conveyance = $cal_medical = $cal_special = $cal_hra = $cal_lta = $cal_provident_fund = $cal_professional_tax = $cal_employer_esic = $cal_employee_esic = $cal_perform_allow = 0;

						if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
							if (intval($salary_classes_data["scls_basic_type"]) === 1) {
								$cal_basic = floatval(((floatval($uacc_ctc) ) * floatval($salary_classes_data["scls_basic_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
								$cal_basic = floatval($salary_classes_data["scls_basic_value"]);
							}
						}
				
						if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
							if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
								$cal_conveyance = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
								$cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
							}
						}
				
						if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
							if (intval($salary_classes_data["scls_medical_type"]) === 1) {
								$cal_medical = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_medical_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
								$cal_medical = floatval($salary_classes_data["scls_medical_value"]);
							}
						}
				
						// PF calculation condition changed as per the discussion with the HR Department on 29-09-2026. As per the newly discussed requirements, there is no change in the existing PF contribution for Basic Wage up to ₹15,000; for Basic Wage above ₹15,000 and up to ₹25,000, PF contribution is calculated at 24% of the Basic Wage in total; and for Basic Wage above ₹25,000, the total PF contribution is capped at ₹6,000.
						$temp_cal_basic = $cal_basic;
						if ($cal_basic > 25000) {
							$temp_cal_basic = 25000;
						}
				
						if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])) {
							if (intval($salary_classes_data["scls_special_type"]) === 1) {
								$cal_special = floatval(( (floatval($cal_basic)) * floatval($salary_classes_data["scls_special_value"])) / 100);
								$cal_special = ($cal_special < 0) ? '0' : $cal_special;
							} elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
								$cal_special = floatval($salary_classes_data["scls_special_value"]);
							}
						}
				
						if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
							if (intval($salary_classes_data["scls_hra_type"]) === 1) {
								$cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
								$cal_hra = floatval($salary_classes_data["scls_hra_value"]);
							}
						}
				
						if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
							if (intval($salary_classes_data["scls_lta_type"]) === 1) {
								$cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
								$cal_lta = floatval($salary_classes_data["scls_lta_value"]);
							}
						}
				
						if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
							if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
								$cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
								$cal_provident_fund = floatval($cal_provident_fund / 2);
							} elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
								$cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
								$cal_provident_fund = floatval($cal_provident_fund / 2);
							}
						}
				
						if (isset($salary_classes_data["scls_professional_tax_type"]) && isset($salary_classes_data["scls_professional_tax_value"])) {
							if (intval($salary_classes_data["scls_professional_tax_type"]) === 1) {
								$cal_professional_tax = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_professional_tax_value"])) / 100);
							} elseif (intval($salary_classes_data["scls_professional_tax_type"]) === 2) {
								$cal_professional_tax = floatval($salary_classes_data["scls_professional_tax_value"]);
							}
						}
				
						//ESIC related code
						$epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
						$grossPay1 = ($uacc_ctc - round(floatval($cal_provident_fund))); //Gross1 Amount
						
						if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
							$cal_employer_esic = floatval(0);
							if(!empty($salary_classes_data["scls_esic_employer_value"])){
								if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
									$cal_employer_esic = floatval((floatval($grossPay1) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
								} elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
									$cal_employer_esic = floatval($salary_classes_data["scls_esic_employer_value"]);
								}
							}
						}
						//New Gross Amount Calculation  Date:- 23/02/2022
						$isESIC = NULL;
						$grossPay_ESIC = ($grossPay1 - round(floatval($cal_employer_esic))); //Gross2 Amount
						if($grossPay1 <= $epicSalaryLimit){
							$grossPay = $grossPay_ESIC; //ESIC Flage TRUE
							$isESIC = intval(2);
							if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
								if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
									$cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
								} elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
									$cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
								}
							}
						}else{
							$grossPay = $grossPay1; //Without ESIC user gross
							$isESIC = intval(1); //ESIC Flage FALSE( not esic employee)
							$cal_employer_esic = floatval(0.0); //Not Deducted ESCI
							$cal_employee_esic = floatval(0.0); //NOt Deducted employee side  
						}

						$cal_earning1 = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);

						$cal_total_ded = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_provident_fund) + $cal_employer_esic + $cal_employee_esic);
				
						$totalEarningDeduction = ($cal_earning1 + $cal_total_ded);
						
						//New Special Allowance
						if ($cal_special == 0) {
							if($totalEarningDeduction > $uacc_ctc){
								$cal_special = 0;
							}else{
								$cal_special = ($uacc_ctc - $totalEarningDeduction);
							}
						}else{
							$cal_perform_allow = $uacc_ctc - ($cal_earning1);
							if($uacc_ctc < $cal_perform_allow){
								$cal_perform_allow = floatval($cal_perform_allow - $uacc_ctc);
							}
							if($cal_perform_allow < 0){
								if($cal_special > 0){
									$cal_special = floatval($cal_special - abs($cal_perform_allow));
								}else{
									$cal_special = floatval(abs($cal_perform_allow));
								}
								$cal_perform_allow = 0;
							}
						}
						
						$net_amount = $uacc_ctc - $cal_total_ded;

						$currentUserId = $this->current_user["uacc_id"];
						$salaryData = array(
							'uacc_id' => $uacc_id,
							'uc_ctc' => $uacc_ctc,
							'uc_gross' => $grossPay,
							'uc_basic' => $cal_basic,
							'uc_hra' => $cal_hra,
							'uc_lta' => $cal_lta,
							'uc_conveyance_allowance' => $cal_conveyance,
							'uc_medical_allowance' => $cal_medical,
							'uc_special_allowance' => $cal_special,
							'uc_pt' => $cal_professional_tax,
							'uc_performance_allowance' => $cal_perform_allow,
							'uc_employee_pf' => $cal_provident_fund,
							'uc_employer_pf' => $cal_provident_fund,
							'uc_empolyee_esic' => $cal_employee_esic,
							'uc_employer_esic' => $cal_employer_esic,
							'uc_net_amount' => $net_amount,
							'is_esic_emp' => $isESIC,
							'updated_by' => $currentUserId,
							'updated_date' => date("Y-m-d H:i:s"),
						);						

						//$this->db->trans_begin(); //Comment code transaction started two times so data miss matched

						//Get Record
						$this->db->select('id');
						$this->db->where('uacc_id', $uacc_id);
						$this->db->from('user_account_salary');
						$sql_query = $this->db->get();

						if ($sql_query->num_rows() > 0) {
							$this->db->where("uacc_id", $uacc_id);
							$this->db->update("user_account_salary", $salaryData);
						}else{
							$salaryData['created_by'] = $currentUserId;
							$salaryData['created_date'] = date("Y-m-d H:i:s");
							$salaryData['is_delete'] = 0;
							$this->db->insert('user_account_salary', $salaryData);
						}

						if ($this->db->trans_status() === FALSE) {
							$this->db->trans_rollback();
							$this->auth->set_error_message("Error into adding salary details");
							return FALSE;
						} else {
							//$this->db->trans_commit(); //Comment code transaction commited two times so data miss matched
							$this->auth->set_status_message("Salary details has been added");
						}
					}
				}
			}
		}
		return $returnData;
	}
	/**
	 * To add the questions for confirmation
	 */
	public function addConfirmationQuestions(){
		$returnData = array();
		// echo "<pre>";
		// print_r($_POST);die;
		$current_user_id = $this->current_user["uacc_id"];
		$getEmpReportingUser = getEmpReportingUser($_POST['uacc_id']);
		$reporting_manager_id = $getEmpReportingUser->uacc_id;
		
		$this->db->trans_begin(); // Begin transaction
		
		if (!empty($_POST['confirmationQuestions'])) {
			foreach ($_POST['confirmationQuestions'] as $question) {
				// Check if the question already exists for the user
				$this->db->where('question', $question);
				$this->db->where('to_uaccid', $_POST['uacc_id']);
				$this->db->where('is_confirmation',1);
				$existingQuestion = $this->db->get('confirmation_questions')->row_array();
				
				// Prepare the data to be inserted or updated
				$confirmationQuestionsData = array(
					'question' => $question,
					'is_confirmation' => $this->input->post('is_confirmation', TRUE),
					'is_extension' => $this->input->post('is_extension', TRUE),
					'to_uaccid' => $this->input->post('uacc_id', TRUE),
					'reporting_manager_id' => $reporting_manager_id,
					'updated_at' => date("Y-m-d H:i:s"),
					'updated_by' => $current_user_id
				);
				
				// If the question exists, update it
				if (!empty($existingQuestion)) {
					$this->db->where('id', $existingQuestion['id']);
					$this->db->update('confirmation_questions', $confirmationQuestionsData);
				} 
				// If the question does not exist, insert a new record
				else {
					$confirmationQuestionsData['created_at'] = date("Y-m-d H:i:s");
					$confirmationQuestionsData['created_by'] = $current_user_id;
					$this->db->insert('confirmation_questions', $confirmationQuestionsData);
				}
			}
		}elseif(!empty($_POST['probationQuestions'])){
			foreach ($_POST['probationQuestions'] as $question) {
				// Check if the question already exists for the user
				$this->db->where('question', $question);
				$this->db->where('to_uaccid', $_POST['uacc_id']);
				$this->db->where('is_extension',1);
				$existingQuestion = $this->db->get('confirmation_questions')->row_array();
				
				// Prepare the data to be inserted or updated
				$probationQuestions = array(
					'question' => $question,
					'is_confirmation' => $this->input->post('is_confirmation', TRUE),
					'is_extension' => $this->input->post('is_extension', TRUE),
					'to_uaccid' => $this->input->post('uacc_id', TRUE),
					'reporting_manager_id' => $reporting_manager_id,
					'updated_at' => date("Y-m-d H:i:s"),
					'updated_by' => $current_user_id
				);
				
				// If the question exists, update it
				if (!empty($existingQuestion)) {
					$this->db->where('id', $existingQuestion['id']);
					$this->db->update('confirmation_questions', $probationQuestions);
				} 
				// If the question does not exist, insert a new record
				else {
					$probationQuestions['created_at'] = date("Y-m-d H:i:s");
					$probationQuestions['created_by'] = $current_user_id;
					$this->db->insert('confirmation_questions', $probationQuestions);
				}
			}
		}
		$updateExtrainfo = array(
			'is_confirmation_process' => 1,
		);
		$this->db->where('uacc_id', $_POST['uacc_id']);
		$this->db->update('user_accounts_extrainfo', $updateExtrainfo);
		
		// Check if the transaction was successful
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback(); // Rollback on failure
			$this->auth->set_error_message("Error adding/updating confirmation questions");
			return FALSE;
		} else {
			$this->db->trans_commit(); // Commit on success
			$this->auth->set_status_message("Confirmation questions have been added/updated successfully");
			return TRUE;
		}
	}

	public function getConfirmUserLeves($userData) {
		$startDate = $userData['start_date'];
		$endDate = $userData['end_date'];
		$status = $userData['status'];
		$user = $userData['user'];
		$leav_primary_type = $userData['leave_type'];
	
		// Start a database transaction
		$this->db->trans_start();
	
		// Delete the record from the leave_master table
		$this->db->where('leav_start_date', $startDate);
		$this->db->where('leav_end_date', $endDate);
		$this->db->where('leav_status', $status);
		$this->db->where('leav_uacc_id', $user);
		$this->db->where('leav_primary_type', $leav_primary_type);
		$this->db->delete('leave_master');
	
		// Complete the transaction
		$this->db->trans_complete();
	
		// Check transaction status
		if ($this->db->trans_status() === FALSE) {
			return false; // Deletion failed
		}
		return true; // Successfully deleted
	}
	
	/**
	 * To display the confirmation question to role user side 
	 */
	public function getConfirmationQuestions($uacc_id = NULL){
		$returnData = array();
		$this->db->select('question , id, answer');
		$this->db->where('to_uaccid', $uacc_id);
		$this->db->where('is_extension ', NULL);
		$this->db->from('confirmation_questions');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->result_array();
		}
		return $returnData;
	}
	/**
	 * To get the question answer to display user side
	 */
	public function getUserConfirmationQuestions($uacc_id = NULL){
		$return_data = array();
		$this->db->select('question, answer, id');
		$this->db->where('to_uaccid', $uacc_id);
		$this->db->where('is_confirmation', 1);
		$this->db->from('confirmation_questions');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() != 0) {
			$returnData = $sql_query->result_array();
		}else{
			$this->db->select('question, answer, id');
			$this->db->where('to_uaccid', $uacc_id);
			$this->db->where('is_extension', 1);
			$this->db->from('confirmation_questions');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnData = $sql_query->result_array();
			}
		}
		return $returnData;
	}
	
	/**
	 * To display the extension question to role user side
	 */
	public function getExtensionQuestions($uacc_id = NULL){
		$returnData = array();
		$this->db->select('question ,id, answer');
		$this->db->where('to_uaccid', $uacc_id);
		$this->db->where('is_extension', 1);
		$this->db->where('is_confirmation', NULL);
		$this->db->from('confirmation_questions');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$returnData = $sql_query->result_array();
		}
		return $returnData;
	}

	/**
	 * To save the reporting manager answers for confirmation
	 */
	public function saveUserAnswers() {
		$returnData = FALSE;
		$current_user_id = $this->current_user["uacc_id"];
		$userAnswers = $_POST['userAnswers'];
		$this->db->trans_start();
		foreach ($userAnswers as $answerData) {
			$questionId = $answerData['questionId'];
			$answer = $answerData['answer'];
			$data = array(
				'answer' => $answer,
				'updated_at' => date('Y-m-d H:i:s'), 
				'updated_by' => $current_user_id
			);	
			$this->db->where('id', $questionId);
			$this->db->update('confirmation_questions', $data);
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {	
			$return_data = FALSE;
		} else {
			$return_data = TRUE;
		}
		
		return $return_data;
	}
	
}