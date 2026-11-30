<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
	}

	function update_basic_detail($id = NULL, $model_data = NULL) {
		if (isset($id) && intval($id)) {
			$user_id = intval($id);
			$uacc_ext_default_sign = null;
			if (isset($model_data['uacc_ext_default_sign']) && !empty($model_data['uacc_ext_default_sign'])) {
				$uacc_ext_default_sign = $model_data['uacc_ext_default_sign']['file_name'];

				$this->db->select('uacc_ext_default_sign');
				$this->db->where('uacc_id', $this->current_user['uacc_id']);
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

			$user_data = array(
				//'uacc_username' => ((isset($_POST['uacc_username']) && !is_null($_POST['uacc_username'])) ? $_POST['uacc_username'] : ''),
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($this->auth->update_user($user_id, $user_data)) {
				$user_data = array(
					'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? $_POST['first_name'] : NULL),
					'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? $_POST['last_name'] : NULL),
					'middle_name' => ((isset($_POST['middle_name']) && !is_null($_POST['middle_name'])) ? $_POST['middle_name'] : NULL),
					"uacc_updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where("uacc_id", $id);
				$this->db->update("user_accounts", $user_data);

				$user_data = array(
					'uacc_ext_designation' => $this->input->post("uacc_ext_designation"),
					'uacc_ext_dept_id' => $this->input->post("uacc_ext_dept_id"),
					'uacc_ext_contact_no1' => $this->input->post("uacc_ext_contact_no1"),
					'uacc_ext_contact_no2' => $this->input->post("uacc_ext_contact_no2"),
					'uacc_ext_add1' => $this->input->post("uacc_ext_add1"),
					'uacc_ext_add2' => $this->input->post("uacc_ext_add2"),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				if (isset($uacc_ext_default_sign) && !empty($uacc_ext_default_sign)) {
					$user_data['uacc_ext_default_sign'] = $uacc_ext_default_sign;
				}
				$this->db->where("uacc_id", $user_id);
				$this->db->update("user_accounts_extrainfo", $user_data);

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

	function update_basic_detail_new($modal_data = NULL) {

		if (isset($modal_data) && intval($modal_data)) {

			$user_id = intval($modal_data["user_id"]);
			$uacc_ext_resignation_date = NULL;

			$uacc_ext_join_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_join_date"));
			$uacc_ext_confirmation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_confirmation_date"));
			$uacc_ext_salary = $this->input->post('uacc_ext_salary');

			$temp_uacc_ext_resignation_date = $this->input->post("uacc_ext_resignation_date");
			if (isset($temp_uacc_ext_resignation_date) && !empty($temp_uacc_ext_resignation_date)) {
				$uacc_ext_resignation_date = DateTime::createFromFormat('d-m-Y', $this->input->post("uacc_ext_resignation_date"));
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

			$user_data = array(
				'uacc_group' => $_POST["user_group"],
				//'uacc_username' => ((isset($_POST['uacc_username']) && !is_null($_POST['uacc_username'])) ? $_POST['uacc_username'] : NULL),
				"uacc_updated_date" => date("Y-m-d H:i:s"),
			);
			if ($this->auth->update_user($user_id, $user_data)) {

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

				// echo "<pre>";
				// print_r($profile_picture);exit;

				$this->db->trans_begin();
				$user_data = array(
					'first_name' => ((isset($_POST['first_name']) && !is_null($_POST['first_name'])) ? $_POST['first_name'] : NULL),
					'last_name' => ((isset($_POST['last_name']) && !is_null($_POST['last_name'])) ? $_POST['last_name'] : NULL),
					'middle_name' => ((isset($_POST['middle_name']) && !is_null($_POST['middle_name'])) ? $_POST['middle_name'] : NULL),
					'hrm_card_id' => ((isset($_POST['hrm_card_id']) && !is_null($_POST['hrm_card_id'])) ? $_POST['hrm_card_id'] : NULL),
					// 'profile_picture' => ((isset($profile_picture) && !empty($profile_picture)) ? $profile_picture : NULL),
					'uacc_personal_email' => ((isset($_POST['cand_email']) && !is_null($_POST['cand_email'])) ? $_POST['cand_email'] : NULL),
					"uacc_updated_date" => date("Y-m-d H:i:s"),
				);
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

				$user_data = array(
					'uacc_ext_designation' => $this->input->post("uacc_ext_designation"),
					'uacc_ext_dept_id' => $this->input->post("uacc_ext_dept_id"),
					"uacc_ext_report_to_uacc_fk" => $this->input->post("uacc_ext_report_to_uacc_fk"),
					'uacc_ext_contact_no1' => $this->input->post("uacc_ext_contact_no1"),
					'uacc_ext_contact_no2' => $this->input->post("uacc_ext_contact_no2"),
					'uacc_ext_add1' => $this->input->post("uacc_ext_add1"),
					'uacc_ext_add2' => $this->input->post("uacc_ext_add2"),
					'uacc_ext_pan_no' => $this->input->post("uacc_ext_pan_no"),
					'uacc_ext_driving_licence' => $this->input->post("uacc_ext_driving_licence"),
					'uacc_ext_passport' => $this->input->post("uacc_ext_passport"),
					'uacc_ext_adhaar_card' => $this->input->post("uacc_ext_adhaar_card"),
					'uacc_ext_default_sign' => ((isset($uacc_ext_default_sign) && !empty($uacc_ext_default_sign)) ? $uacc_ext_default_sign : NULL),
					'uacc_ext_join_date' => $uacc_ext_join_date->format("Y-m-d"),
					'uacc_ext_confirmation_date' => ((isset($uacc_ext_confirmation_date) && !empty($uacc_ext_confirmation_date)) ? $uacc_ext_confirmation_date->format("Y-m-d") : NULL),
					"uacc_ext_resignation_date" => ((isset($uacc_ext_resignation_date) && !empty($uacc_ext_resignation_date)) ? $uacc_ext_resignation_date->format("Y-m-d") : NULL),
					'uacc_ext_uan_number' => $this->input->post("uacc_ext_uan_number"),
					'uacc_ext_salary_classes' => $this->input->post("uacc_ext_salary_classes"),
					'uacc_ext_salary' => $uacc_ext_salary,
					'uacc_ext_bank_name' => $this->input->post("uacc_ext_bank_name"),
					'uacc_ext_bank_branch_name' => $this->input->post("uacc_ext_bank_branch_name"),
					'uacc_ext_bank_acc_no' => $this->input->post("uacc_ext_bank_acc_no"),
					'uacc_ext_bank_isfc_code' => $this->input->post("uacc_ext_bank_isfc_code"),
					'uacc_ext_join_status' => $this->input->post("uacc_ext_join_status"),
					'uacc_ext_deduction_policy' => $uacc_ext_deduction_policy,
					'uacc_ext_deduction_end_date' => ((isset($uacc_ext_deduction_end_date) && !empty($uacc_ext_deduction_end_date)) ? $uacc_ext_deduction_end_date->format("Y-m-d") : NULL),
					'uacc_ext_deduction_rate' => $uacc_ext_deduction_rate,
					'uacc_ext_account_open_project_username' => $this->input->post("uacc_ext_account_open_project_username"),
					'uacc_ext_account_open_project_password' => $this->input->post("uacc_ext_account_open_project_password"),
					'uacc_ext_account_spark_username' => $this->input->post("uacc_ext_account_spark_username"),
					'uacc_ext_account_spark_password' => $this->input->post("uacc_ext_account_spark_password"),
					'uacc_ext_account_mentis_username' => $this->input->post("uacc_ext_account_mentis_username"),
					'uacc_ext_account_mentis_password' => $this->input->post("uacc_ext_account_mentis_password"),
					'uacc_ext_account_email_username' => $this->input->post("uacc_ext_account_email_username"),
					'uacc_ext_account_email_password' => $this->input->post("uacc_ext_account_email_password"),
					'uacc_ext_assets_attribute_value' => serialize($attribute_input_data),
					"updated_date" => date("Y-m-d H:i:s"),
				);
				$this->db->where("uacc_id", $user_id);
				$this->db->update("user_accounts_extrainfo", $user_data);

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

	function change_password() {
		$opd = $_POST['opd'];
		$npd = $_POST['npd'];
		$cpd = $_POST['cpd'];

		return $this->auth->change_password($this->auth->get_user_identity(), $opd, $npd);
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

}
