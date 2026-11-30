<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_verify extends CI_controller {

	public function __construct() {
		parent::__construct();
		//$this->load->model('profile_verify_m');
		$this->load->helper('letter');
		$this->letter_head_value = intval(0);
		$this->print_letter_value = intval(1);
		$this->applicant_folder_name = "applicants/";
		$this->employee_folder_name = "employees/";
		$this->offer_letter_key = "offer_letter";
		$this->appointment_letter_key = "appointment_letter";
		$this->probation_from_training = "training_completion";
		$this->confirmation_letter_key = "confirmation_letter";
		$this->desingation_upgrade_letter_key = "designation_upgrade";
		$this->appraisal_letter_key = "appraisal_letter";
		$this->experience_letter_key = "experience_letter";
		$this->relieving_letter_key = "relieving_letter";
		$this->termination_letter_key = "termination_letter";
		$this->not_letter_key = "not_letter";
		$this->resign_exit_form = "resign_exit_form";
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$this->load->model("profile_m");
		$this->load->helper("assets");
	}

	public function newput($profile_id = NULL, $edit_type = NULL) {
		$this->load->model('user_m');
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$uacc_suspend = $this->profile_m->current_user["uacc_suspend"];

		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$profile_data = array();
		$page_title = NULL;

		if (!isset($profile_id) || is_null($profile_id) || empty($profile_id)) {
			redirect(base_url_cnt());
		} else if (intval($profile_id) != intval($this->auth->get_user_id())) {
			redirect(base_url_cnt());
		}

		if($uacc_suspend == 1 || is_null($uacc_suspend)){
		}else{
			redirect(base_url()."profile/newput/".$profile_id."/profile_edit");
		}

		if ($this->auth->is_user_exits($profile_id)) {
			$user_id = $profile_id;
		} else {
			$this->auth->set_error_message("A Request user not found");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url_cnt());
		}

		$assets_key = 'cnt_10';
		$is_assets_available = FALSE;
		$assets_list = $attribute_list = array();

		$assets_list = assets_index(NULL, $assets_key);
		if (isset($assets_list) && !empty($assets_list)) {
			$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
			$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
			if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
				$is_assets_available = TRUE;
			}
		}

		if (isset($_POST) && !empty($_POST)) {
			if($uacc_suspend == 1){
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
			
			$validation_rules = array(
				array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
				array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
				// /* Custom fileds */
				array('field' => 'cand_email', 'label' => 'email id', 'rules' => 'trim|required|callback_CandEmailIdExists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_bank_username', 'label' => 'name', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_bank_name', 'label' => 'bank name', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_bank_branch_name', 'label' => 'branch name', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_bank_acc_no', 'label' => 'a/c no', 'rules' => 'trim|required|numeric'),
				array('field' => 'uacc_ext_bank_isfc_code', 'label' => 'isfc code', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|numeric|required'),
				array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|numeric'),
				array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|required|callback_checkPAN[' . $profile_id . ']'),
				array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|required|callback_adhar_card_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_uan_number', 'label' => 'UAN no', 'rules' => 'trim|callback_uan_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_adhaar_card_name', 'label' => 'aadhar card name', 'rules' => 'trim|required|callback_customAlpha'),
				array('field' => 'uacc_ext_pan_name', 'label' => 'pan card name', 'rules' => 'trim|required|callback_customAlpha'),
			);

			if(isset($_POST['uacc_anniversary_dt']) && $_POST['anniversaty_dt'] == 1 ){ /**Validation For Added Anniversary Date */
				array_push($validation_rules, array('field' => 'uacc_anniversary_dt', 'label' => 'Anniversary Date', 'rules' => 'trim|required'));
			} /**End This Function */

			$this->form_validation->set_rules($validation_rules);
			
			if ($this->form_validation->run() === true) {

				$modal_data = array(
					"assets_list" => $assets_list,
					"attribute_list" => $attribute_list,
					"is_assets_available" => $is_assets_available,
					"user_id" => $user_id,
				);

				/*img upload*/
				$file_upload = true;
				if (isset($_FILES['uacc_ext_default_sign']) && !empty($_FILES['uacc_ext_default_sign']) && strlen($_FILES['uacc_ext_default_sign']['name']) > 0) {

					$config['upload_path'] = FCPATH . $this->config->item("signature_path");
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['encrypt_name'] = false;
					$config['file_ext_tolower'] = true;
					$config['file_name'] = $user_id . '_' . time();

					$this->load->library('upload');
					$this->upload->initialize($config, true);

					if (!$this->upload->do_upload('uacc_ext_default_sign')) {
						ucfirst($this->upload->display_errors());
						$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
						$file_upload = false;
					} else {

						$file_upload_data = $this->upload->data();
						$modal_data['uacc_ext_default_sign'] = $file_upload_data;
					}

				}
				if (isset($_FILES['profile_picture']) && !empty($_FILES['profile_picture']) && strlen($_FILES['profile_picture']['name']) > 0) {

					$config['upload_path'] = FCPATH . $this->config->item("profile_path");
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['encrypt_name'] = true;
					$config['file_ext_tolower'] = true;
					$config['max_size'] = '1024';

					$this->load->library('upload');
					$this->upload->initialize($config, true);

					if (!$this->upload->do_upload('profile_picture')) {
						ucfirst($this->upload->display_errors());
						$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
						$file_upload = false;
					} else {

						$file_upload_data = $this->upload->data();
						$modal_data['profile_picture'] = $file_upload_data;
					}

				}

				if ($file_upload) {

					if ($this->user_m->update_basic_detail($modal_data)) {
						if($this->update_user_verify_details($user_id)){
							$this->session->set_flashdata($this->auth->get_messages_array());
							//redirect(base_url() . "profile_verify/view/");
							redirect(base_url()."dashboard");
						}	
					}
				}

			} else {
				$this->auth->set_error_message("Correct the form error");
			}
		}

		$profile_data = array(
			"user_accounts" => get_user_profile($user_id),
			"uacc_group" => $this->auth_m->get_user_groups($user_id),
			"probation_leave" => get_probation_leave($user_id),
		);

		/*Check performance_appraisal applicable in current month*/
		$credited_salary;
		$current_appraisal_month_details;
		$current_appraisal_month_details = $this->user_m->check_user_appraisal_month($user_id);
		$output_data["current_appraisal_month_details"] = $current_appraisal_month_details;
		if(!empty($current_appraisal_month_details)){
			$credited_salary = $this->user_m->check_credited_salary($current_appraisal_month_details->spap_applicable_date);
		}
		$output_data["credited_salary"] = $credited_salary;
		/*End code*/
		
		$this->load->model("designation_m");
		$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();
		$this->load->model("salary/classes_m");
		$output_data['get_classes_list'] = $this->classes_m->index();

		$output_data['profile_data'] = $profile_data;

		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;

		$cand_id = $output_data['profile_data']['user_accounts']['uacc_cand_id'];

		$output_data["candidate_work_exp"] = get_work_exp($user_id);
		$output_data["candidate_qualification"] = get_qualification($user_id);
		$output_data["candidate_cred"] = get_credentials($user_id);
		$output_data["edit_type"] = $edit_type;
		$output_data["current_user_id"] = $this->user_m->current_user['uacc_id'];

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => "cnt_10_3",
			"is_active_menu_update" => TRUE,
		));
		$data['output_data'] = $output_data;
		$data['main_content'] = "user/newputemp2";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function update_user_verify_details($user_id){
		if(isset($user_id) && !is_null($user_id)){
			$user_data = array('is_verify_profile' => 1);
			$this->db->where("uacc_id", $user_id);
			$this->db->update("user_accounts", $user_data);
			return TRUE;
		}else {
			$this->auth->set_error_message("Something went to wrong");
			return false;
		}
	}

	public function customAlpha($str) {
		if (!preg_match('/^[a-z \-]+$/i', $str)) {
			$this->form_validation->set_message('customAlpha', 'The {field} field contain only alphabets and space.');
			return false;
		}
		return TRUE;
	}

	public function CandEmailIdExists($email = NULL, $uacc_id = NULL) {
		$this->db->select('*');
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where_not_in('uacc_id', $uacc_id);
		}
		$this->db->where('uacc_personal_email', $email);
		$this->db->where('uacc_active', TRUE);
		$this->db->from('user_accounts');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('CandEmailIdExists', "This email id is used by another employee");
			return False;
		} else {
			return true;
		}
	}

	public function checkPAN($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			if (!preg_match('/^([a-zA-Z]{5})(\d{4})([a-zA-Z]{1})$/', $str)) {
				$this->form_validation->set_message('checkPAN', 'The {field} field is invalid');
				return false;
			}
		}
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_pan_no', $str);
			$this->db->where('t2.uacc_active ', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('checkPAN', "This pan card no is already used by another employee");
				return False;
			} else {
				return true;
			}
		}
	}

	public function driving_licence_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_driving_licence', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('driving_licence_exists', "This driving licence  no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function adhar_card_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_adhaar_card', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('adhar_card_exists', "This adhaar card no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function passport_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			$this->db->where_not_in('t1.uacc_id', $uacc_id);
			$this->db->where('t1.uacc_ext_passport', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('passport_exists', "This passport no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function uan_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_uan_number', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('uan_exists', "This UAN no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function deleteWorkExp($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$is_success = false;
			if (isset($id) && !is_null($id)) {
				if ($this->profile_m->delete_work_exp($id)) {
					$message = "Work experience has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing work experience";
				}
			} else {
				$message = "work experience has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function deleteQualification($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($id) && !is_null($id)) {
				if ($this->profile_m->delete_qualification($id)) {
					$message = "Education qualification has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing education qualification";
				}
			} else {
				$message = "Education qualification has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function addQualification() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->profile_m->add_qualification();
				if ($id) {
					$message = "Education qualification has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding education qualification";
				}
			} else {
				$message = "Education qualification has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	public function deleteCredentials($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($id) && !is_null($id)) {
				if ($this->profile_m->delete_Credentials($id)) {
					$message = "Credentials has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing Credentials";
				}
			} else {
				$message = "Credentials has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function addCredentials() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->profile_m->add_Credentials();
				if ($id) {
					$message = "Credentials has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding Credentials";
				}
			} else {
				$message = "Credentials has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	public function addWorkExp() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->profile_m->add_Work_Experience();
				if ($id) {
					$message = "Work Experience has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding work experience";
				}
			} else {
				$message = "Work Experience has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	public function logout() {
		if ($this->auth->is_logged_in()) {
			$this->auth->logout();
			$this->session->set_flashdata($this->auth->get_messages_array());
		}
		redirect(base_url());
	}


}