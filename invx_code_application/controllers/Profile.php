<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Profile extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		} 

		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		$this->load->helper('letter');
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$this->load->model("profile_m");
		$this->load->model("user_m");
		$this->load->model("resignation_m");
		$this->load->helper("assets");
	}

	public function index() {
		$output_data = array();
		$user_id = $this->profile_m->current_user["uacc_id"];
		if (isset($_POST) && !empty($_POST)) {
			if (isset($_POST['basic_detail'])) {
				$validation_rules = array(
					array('field' => 'first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
					array('field' => 'last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
					/* Custom fileds */
					array('field' => 'uacc_ext_designation', 'label' => 'Designation', 'rules' => 'trim|numeric'),
					array('field' => 'uacc_ext_dept_id', 'label' => 'Department', 'rules' => 'trim|numeric'),
					array('field' => 'uacc_ext_contact_no1', 'label' => 'Contact Number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
					array('field' => 'uacc_ext_contact_no2', 'label' => 'Alternate Number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
					array('field' => 'uacc_ext_add1', 'label' => 'Permanent Address', 'rules' => 'trim'),
					array('field' => 'uacc_ext_add2', 'label' => 'Local Address', 'rules' => 'trim'),
					//array('field' => 'uacc_ext_default_sign', 'label' => 'signature', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				// Run the validation.
				if ($this->form_validation->run() === true) {
					$model_data = array();
					$file_upload = true;
					if (isset($_FILES['uacc_ext_default_sign']) && !empty($_FILES['uacc_ext_default_sign']) && strlen($_FILES['uacc_ext_default_sign']['name']) > 0) {

						$config['upload_path'] = FCPATH . $this->config->item("signature_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = true;
						$config['file_ext_tolower'] = true;
						$config['max_size'] = '1024';
						$config['min_width'] = '300';
						$config['max_width'] = '300';
						$config['min_height'] = '120';
						$config['max_height'] = '120';

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('uacc_ext_default_sign')) {
							ucfirst($this->upload->display_errors());
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {

							$file_upload_data = $this->upload->data();
							$model_data['uacc_ext_default_sign'] = $file_upload_data;
						}

					}
					if ($file_upload) {
						if ($this->profile_m->update_basic_detail($user_id, $model_data)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "profile/");
						}
					}
				} else {
					$this->auth->set_error_message("Correct the form error");
				}
			} elseif (isset($_POST['change_password'])) {
				$validation_rules = array(
					array('field' => 'opd', 'label' => 'Old Password', 'rules' => 'trim|required|min_length[4]'),
					array('field' => 'npd', 'label' => 'New Password', 'rules' => 'trim|required|min_length[4]|matches[cpd]'),
					array('field' => 'cpd', 'label' => 'Confirm Password', 'rules' => 'trim|required|min_length[4]'),
				);
				$this->form_validation->set_rules($validation_rules);
				// Run the validation.
				if ($this->form_validation->run() == TRUE) {
					$response = $this->profile_m->change_password();
					if (isset($response) && $response) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "profile/");
					}
				} else {
					$this->auth->set_error_message("Correct the form error");
				}
			} else {
				redirect(base_url_cnt());
			}
		}

		$this->load->model("designation_m");
		$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();

		$output_data['profile_data'] = get_user_profile($user_id);
		$data['output_data'] = $output_data;
		$data['main_content'] = "profile/index";
		$data['page_title'] = "Profile";
		$this->load->view('templates/template', $data);
	}

	public function change_password() {
		$output_data = array();
		$user_id = $this->profile_m->current_user["uacc_id"];

		if (isset($_POST) && !empty($_POST)) {
			if (isset($_POST['change_password'])) {
				$validation_rules = array(
					array('field' => 'opd', 'label' => 'Old Password', 'rules' => 'trim|required|min_length[4]'),
					array('field' => 'npd', 'label' => 'New Password', 'rules' => 'trim|required|min_length[4]'),
					array('field' => 'cpd', 'label' => 'Confirm Password', 'rules' => 'trim|required|min_length[4]|matches[npd]'),
				);
				$this->form_validation->set_rules($validation_rules);
				// Run the validation.
				if ($this->form_validation->run() == TRUE) {
					$response = $this->profile_m->change_password();
					if (isset($response) && $response) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url());
					}
				} else {
					$this->auth->set_error_message("Correct the form error");
				}
			} else {
				redirect(base_url_cnt());
			}
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "profile/change_password";
		$data['page_title'] = "Change Password";
		$this->load->view('templates/template', $data);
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

	public function newput($profile_id = NULL, $edit_type = NULL) {
		$this->load->model('user_m');
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		$profile_data = array();
		$page_title = NULL;

		if (!isset($profile_id) || is_null($profile_id) || empty($profile_id)) {
			redirect(base_url_cnt());
		} else if (intval($profile_id) != intval($this->auth->get_user_id())) {
			redirect(base_url_cnt());
		}

		if($edit_type != "profile_edit"){
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		if ($this->auth->is_user_exits($profile_id)) {
			$user_id = $profile_id;
			/*if (intval($user_id) == intval($this->auth->get_user_id())) {
				redirect(base_url() . "profile/");
				}
			*/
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
			// echo "<pre>";
			// print_r($_POST);exit;
			$validation_rules = array(
				array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
				array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
				// /* Custom fileds */
				array('field' => 'cand_email', 'label' => 'email id', 'rules' => 'trim|required|callback_CandEmailIdExists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
				array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
				array('field' => 'uacc_gender', 'label' => 'Gender', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim'),
				array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim'),
				array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|required|callback_checkPAN[' . $profile_id . ']'),
				array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|required|callback_adhar_card_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists[' . $profile_id . ']'),
				array('field' => 'uacc_ext_uan_number', 'label' => 'UAN no', 'rules' => 'trim|numeric|callback_uan_exists[' . $profile_id . ']'),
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
					// $config['max_size'] = '1024';
					// $config['min_width'] = '300';
					// $config['max_width'] = '300';
					// $config['min_height'] = '120';
					// $config['max_height'] = '120';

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
					// $config['min_width'] = '300';
					// $config['max_width'] = '300';
					// $config['min_height'] = '120';
					// $config['max_height'] = '120';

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
						$this->session->set_flashdata($this->auth->get_messages_array());
						//redirect(base_url() . "profile/view/");
						   redirect(base_url()."dashboard");							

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
		$output_data['is_skill_available'] = $this->user_m->getExitsSkills($user_id);

		$cand_id = $output_data['profile_data']['user_accounts']['uacc_cand_id'];

		$output_data["asset_data_display"] = $this->user_m->getAssetDisplayData($profile_id);

		$output_data["candidate_work_exp"] = get_work_exp($user_id);
		$output_data["candidate_qualification"] = get_qualification($user_id);
		$output_data["candidate_cred"] = get_credentials($user_id);
		$output_data["edit_type"] = $edit_type;
		$output_data["user_reporting_user_list"] = $this->user_m->check_reporting_user($user_id);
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

	public function customAlpha($str) {
		if (!preg_match('/^[a-z \-]+$/i', $str)) {
			$this->form_validation->set_message('customAlpha', 'The {field} field contain only alphabets and space.');
			return false;
		}
		return TRUE;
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

	//Load Assets Page
	public function load_assets_page(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
		$assetsAdd = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];

		//if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
			if(isset($_POST['assets_para']) && !empty($_POST['assets_para'])){
				$post_data = $_POST['assets_para'];
				$uacc_id = $post_data['user_id'];
				//$is_edit = $post_data['is_edit'];
				$output_data["getAssetsAvailData"] = $this->user_m->getAssetsAvailData();
				$output_data["asset_data_display"] = $this->user_m->getAssetDisplayData($uacc_id);
				$output_data["is_edit"] = FALSE;
				$this->load->view('user/assets_load', $output_data);
			}
		//}
	}

	//Load Assets Page
	public function load_assets_previos_assets(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
		$assetsAdd = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];

		//if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
			if(isset($_POST['assets_para']) && !empty($_POST['assets_para'])){
				$post_data = $_POST['assets_para'];
				$uacc_id = $post_data['user_id'];
				//$is_edit = $post_data['is_edit'];
				$output_data["asset_data_display"] = $this->user_m->getPreviosAssetDisplayData($uacc_id); //Display on load
				$output_data["is_edit"] = FALSE; 
				$this->load->view('user/previos_assets_load', $output_data);
			}
		//}
	}

	//Load document page
	public function load_document_page(){
		$this->load->model('user_m');
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_1'];

		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			$this->load->model("candidate/candidate_m");
			$this->load->model("salary/classes_m");
			$this->load->model("administrative/letter_type_m");
			if(isset($_POST['doc_pass_para']) && !empty($_POST['doc_pass_para'])){
				$post_data = $_POST['doc_pass_para'];
				$uacc_id = $post_data['uacc_id'];
				$is_edit = $post_data['is_edit'];
				$profile_data = array(
					"user_accounts" => get_user_profile($uacc_id),
					"get_letters_data" => get_user_letter_details($uacc_id),
				);
				$output_data['get_classes_list'] = $this->classes_m->index();
				$output_data['offer_letter_templates_list'] = $this->candidate_m->offer_letter_templates_list();
				$output_data['email_template_list'] = $this->candidate_m->get_email_template();
				$output_data['all_letter_types_list'] = $this->letter_type_m->index();
				$output_data['is_edit'] = $is_edit;
				$output_data['is_emp_edit'] = FALSE;
				$output_data['profile_data'] = $profile_data;
				//$output_data["current_user_id"] = $this->user_m->current_user['uacc_id'];
				//$output_data["is_admin"] = $this->auth->is_admin();
				$this->load->view('user/document', $output_data);
			}
		}
	}

	//Load other document page
	public function load_other_document(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		if(isset($_POST['doc_pass_para']) && !empty($_POST['doc_pass_para'])){
			$post_data = $_POST['doc_pass_para'];
			$uacc_id = $post_data['uacc_id'];
			$otherDocPath = $post_data['other_doc_path'];
			$is_edit = $post_data['is_edit'];
			$output_data['getOtherDocList'] = $this->user_m->getOtherDocList($otherDocPath, $uacc_id);
			$this->load->view('user/other_document', $output_data);
		}
	}
	//Load Skill Matrix Module
	
	public function load_skill_page(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$post_data = $_POST['skill_para'];
		$uacc_id = $post_data['user_id'];
		$is_exits_skill = $this->user_m->is_skill_exits($uacc_id); //check inserted value and get array and pass get row
		$return_data = $this->user_m->getRows($is_exits_skill); //return available skill only not display users skill.
		$child = $cnt_child[$cnt_key];
		if(isset($_POST['skill_para']) && !empty($_POST['skill_para'])){
			$post_data = $_POST['skill_para'];
			$uacc_id = $post_data['user_id'];
			$output_data["is_emp"] = FALSE;
			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			$output_data['skill_auto_data'] = $return_data;//pass skill value in view page

			$this->load->view('user/skill_load', $output_data);
		}
	}

	public function skillAddFun(){  //skill insert code
		$id = NULL;
		$message = NULL;
		$is_success = FALSE;
		$storeSkillData = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($_POST["skillAllData"]) && !is_null($_POST["skillAllData"])) {
				$getUserSkill = $this->user_m->is_skill_exits($_POST['uacc_id']);
				if(!empty($getUserSkill)){
					foreach ($getUserSkill as $key => $value) {
						$storeSkillData[] = $value['skill_id'];
					}
				}
				$isValid = TRUE;
				foreach ($_POST["skillAllData"] as $key=>$values1) {
					foreach ($values1 as $key=>$values2) {
						if((empty($values2['skillName'])) || (empty($values2['skillId']))){
							$isValid = FALSE;
							$message = "Skillname field is Required <br/>";
						}
						if (!in_array($values2['skillId'], $storeSkillData)){
							array_push($storeSkillData, $values2['skillId']);
						}else{
							$isValid = FALSE;
							$message = "Not add dublicate skill this skill already exits <br/>";
						}
						if($values2['experience'] == "" || $values2['experience'] < intval(0)){
							$isValid = FALSE;
							$message .= "Experience no. of year Field is Required <br/>";
						}
						if(($values2['rating'] <= intval(0))){
							$isValid = FALSE;
							$message .= "Rating field is Required <br/>";
						}
					} 
				}
				if ($isValid === TRUE) {
					if(!empty($this->user_m->skillAdd())){
						$is_success = TRUE;
						$message = "Skill has been added.";
					} else {
						$message = $this->auth->set_error_message("Error while inserting record");
					}
				}
			} else {
				$message = "Skill has been not added";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Update User Skill
	public function skillUpdateFun(){
		$id = NULL;
		$message = NULL;
		$is_success = FALSE;
		$resultData = array();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if(isset($_POST['skillAllUpdatedData']) && !empty($_POST['skillAllUpdatedData'])){
				$isValid = TRUE;
				$updateSkillData = $_POST['skillAllUpdatedData'];
				$resultData = $this->user_m->getSkillEditedDetails($updateSkillData['uacc_id'], $updateSkillData['id']);

				if(isset($resultData) && !empty($resultData)){
					if($updateSkillData['experience'] == "" || $updateSkillData['experience'] < intval(0) ||  $updateSkillData['experience'] < $resultData->experience){
						$isValid = FALSE;
						$message .= "Enter Valid Experience Value <br/>";
					}
					if(($updateSkillData['rating'] <= intval(0))){
						$isValid = FALSE;
						$message .= "Rating field is Required <br/>";
					}

					if ($isValid === TRUE) {
						if(!empty($this->user_m->skill_update())){
							$is_success = TRUE;
							$message = "Skill has been updated.";
						} else {
							$message = $this->auth->set_error_message("Error while updating record");
						}
					}
				}
			}else{
				$message = "Skill has not been updated";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


	//update skill data
	public function getSkillEditedDetails(){  //skill update code
		$message = NULL;
		$is_success = FALSE;
		$resultData = array();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$resultData = $this->user_m->getSkillEditedDetails(); 
			if(isset($resultData) && !empty($resultData)){
				$message ="Skill get success";
				$is_success = TRUE;
			}else{
				$message ="Skill is not available";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "result" => $resultData));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//display skill
	public function filterSkillData() {
		$uacc_id = $_POST['uacc_id'];
		$list = $this->user_m->get_datatables_skill();
		$data = array();
		//$no = $_POST['start'];
		foreach ($list as $value) {		
			//$no++;
			$row = array();
			$delete_str = NULL;
			$id = $value->id;

			$edit_str = "<li><span title='Edit' data-popup='tooltip' class='listEditButton' data-id='" . $id . "'><i class='icon-pencil7 theme-color font-lg'></i></span></li>";

			$delete_str = "<li><a href='' data-toggle='modal' data-target='#skillDeleteBtn' title='Delete' 
			data-popup='tooltip' class='listDeleteButton text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
		
			$row[] = "<span class='skill-span' id='".$id."'>".$value->name."</span>";
			$row[] = $value->experience;
			$row[] = "<div class='coloredSliderVal'>".$value->rating."</div>";
			$row[] = $value->description;	
			$row[] = "<ul class='icons-list'>" .$edit_str .  $delete_str .  "</ul>";
			
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->user_m->count_filtered_skill(),
			"recordsFiltered" => $this->user_m->count_filtered_skill(),
			"data" => $data,
		);
		echo json_encode($output);
	}

	//Delete skill by user
	public function deleteSkillFun(){
		$deleteId = $this->input->post('deleteId');
		$uacc_id = $this->input->post('uacc_id');
		$uaccDataId = $this->user_m->is_skill_exits(NULL,$deleteId);
		$deletedUserId = $uaccDataId[0]['uacc_id'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
				if($uacc_id == $deletedUserId){
					if (!empty($deleteId)) {
						if ($this->user_m->deleteSkillFun()) {
							$message ="Skill has been removed";
							$is_success = TRUE;
						} else {
							$message ="Skill not removed";
						}
					} else {
						$message ="Required data not found";
					}
				}else{
					$message = $this->config->item("access_right_msg");
				}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	// End Skill Matrix Module;

	/**
	*get file from s3 bucket by passing name 
	*/
	function get_aws_file($base_folder = NULL, $applicant_folder = NULL, $applicant_file = NULL){
		if(isset($_SERVER['HTTP_REFERER'])){
			$s3_file = $base_folder."/".$applicant_folder."/".$applicant_file;
			$object = $this->s3_upload->get_file($s3_file);
			header('Content-Type: */*');
			echo $object->body;exit;
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Directly Download Aws file
	function aws_file($docId){
		if(isset($_SERVER['HTTP_REFERER'])){
			if(is_numeric($docId) && !empty($docId)){
					$get_doc_data = $this->user_m->getDocData($docId);
					if($get_doc_data){
						$s3_file_path = $get_doc_data->path;
						$s3_file_type = $get_doc_data->type;
						$s3_pro_id = $get_doc_data->pro_id;
						$s3_other_doc = $get_doc_data->other_doc;
						if($s3_file_type == intval(1)){
							$s3_slug_file_name = $get_doc_data->name;
							$s3_file = $s3_file_path.$s3_slug_file_name;
							$object = $this->s3_upload->get_file($s3_file);
							header('Content-Description: File Transfer');
							header('Content-Type: ' . $object->ContentType);
							header('Content-Disposition: attachment; filename=' . $s3_slug_file_name);
							header('Expires: 0');
							header('Cache-Control: must-revalidate');
							header('Pragma: public');
							echo $object->body;exit;
						}else{
							$this->auth->set_error_message("Folder Not allow to Download");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}else{
						$this->auth->set_error_message("File not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."docs/create/");
					}
			}else{
				$this->auth->set_error_message("Invalid document id");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	*load resignation form dynamically 
	*/
	public function load_resign_form(){
		$this->load->model("user_m");
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_25_1"]['childs']['cnt_25_3'];
		$is_admin = $this->auth->is_admin();
		$is_approver = FALSE;
		$user_id = $this->user_m->current_user['uacc_id'];
		$resignation_details = array();
		$single_user_resignation_list = array();

		if($_POST['resign_data_pass']){
			$post_data = $_POST['resign_data_pass'];
			$resign_get_para = $post_data['resign_get_para'];
			$resign_id = $post_data['resign_id'];

			$resign_list_count = $this->user_m->resignation_list_count($user_id);
			if($resign_list_count > 1){
				$single_user_resignation_list = $this->user_m->get_specific_user_resignation_details($user_id);
			}elseif($resign_list_count == 1){
				$resign_id = $this->user_m->get_single_resign_id($user_id);
				$resignation_details = $this->user_m->get_resignation_details($resign_id);
			}

			if(isset($resign_id) && !empty($resign_id)){
				$resignation_details = $this->user_m->get_resignation_details($resign_id);
				$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
				$reasonGroup = json_decode($reasonGroup);
				$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
				$subReasonGroup = json_decode($subReasonGroup);
				$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
				$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
			}

			$profile_data = array(
				"user_accounts" => get_user_profile($user_id),
				"resignation_details" => $resignation_details,
				"resignation_list_count" => $resign_list_count,
			);
			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			$output_data['single_user_resignation_list'] = $single_user_resignation_list;
			$output_data['resign_approver'] = FALSE;
			$output_data['resign_data'] = $_POST['resign_data_pass'];
			$output_data['profile_data'] = $profile_data;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
			$output_data['emp_edit'] = FALSE;
			$this->load->view('user/resign_form', $output_data);
		}else{
			$this->auth->set_error_message("Invalid url");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function getConfirmUserLeves() {
		$userData = array();
		$userData = $_GET;
		$this->load->model("user_m");
		$user = $this->user_m->getConfirmUserLeves($userData);	
		if($user){
			echo "success";
			return true;
		}
		
	}

	/**
	 * Insert resignation form and send email
	 */
	public function resign_form_insert(){
		$this->load->model("user_m");
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];
		$is_admin = $this->auth->is_admin();
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = $this->user_m->current_user['uacc_id'];
		$maximumReasonSelect = intval(2);
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
				//if not approve permission then return back
				if(isset($_POST['app_reject_form']) && !empty($_POST['app_reject_form'])){
					$message = $this->config->item("access_right_msg");
					$this->auth->clear_messages();
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
					return;
				}

				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) && !empty($_POST)) {
					if(isset($_POST['withdrawal_form']) && !empty($_POST['withdrawal_form'])){
						$validation_rules = array(
							array('field' => 'withdrawal_description', 'label' => 'withdrawal description', 'rules' => 'trim|required'),
						);
					}elseif(isset($_POST['resignation_form']) && !empty($_POST['resignation_form'])){
						$validation_rules = array(
							array('field' => 'resign_reason[]', 'label' => 'resignation reason', 'rules' => 'trim|xss_clean|required'),
							array('field' => 'sub_reasons_array[]', 'label' => 'sub reasons', 'rules' => 'trim|xss_clean'),
							array('field' => 'resign_comment', 'label' => 'resignation comment', 'rules' => 'trim|required'),
						);
					}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
						$validation_rules = array(
							array('field' => 'user_id', 'label' => 'User id', 'rules' => 'trim|required|numeric'),
							array('field' => 'resign_id', 'label' => 'Resign id', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_treat', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rejoin_organization', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'regarding_appreciation', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rate_challenges_satisfaction_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_authority_commensurate', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_recognition_respect', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_opportunity_growth', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_compensation_to_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_quality_superior', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_employee_welfare', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_training_policy', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_emp_decision_making', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_culture', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'openness_trust', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'working_conditions', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'communication_process', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'team_work', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'hr_personal_policies', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'freedom_work_creatively', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'emp_encourage_respo', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'support_from_peers', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
						);
						if($_POST['rate_challenges_satisfaction_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_challenges_satisfaction_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_authority_commensurate'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_authority_commensurate_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_opportunity_growth'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_opportunity_growth_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_compensation_to_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_compensation_to_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_quality_superior'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_quality_superior_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_employee_welfare'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_employee_welfare_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_training_policy'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_training_policy_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_emp_decision_making'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_emp_decision_making_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['organization_culture'] == intval(4)){
							array_push($validation_rules, array('field' => 'organization_culture_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['openness_trust'] == intval(4)){
							array_push($validation_rules, array('field' => 'openness_trust_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['working_conditions'] == intval(4)){
							array_push($validation_rules, array('field' => 'working_conditions_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['communication_process'] == intval(4)){
							array_push($validation_rules, array('field' => 'communication_process_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['team_work'] == intval(4)){
							array_push($validation_rules, array('field' => 'team_work_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['hr_personal_policies'] == intval(4)){
							array_push($validation_rules, array('field' => 'hr_personal_policies_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['freedom_work_creatively'] == intval(4)){
							array_push($validation_rules, array('field' => 'freedom_work_creatively_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['emp_encourage_respo'] == intval(4)){
							array_push($validation_rules, array('field' => 'emp_encourage_respo_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['support_from_peers'] == intval(4)){
							array_push($validation_rules, array('field' => 'support_from_peers_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
					}else{
						$message = $this->config->item("access_right_msg");
						$this->auth->clear_messages();
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
						return;
					}
					
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if(isset($_POST['resignation_form']) && !empty($_POST['resignation_form'])){
							$get_resign_reason = $_POST['resign_reason'];
							$get_subreasons = $_POST['sub_reasons_array'];
							if($get_resign_reason && count($get_resign_reason) <= $maximumReasonSelect ){
								if($get_subreasons && count($get_subreasons) > 0 ){
									if ($this->user_m->resign_form_insert($uacc_id)) {
										if($_POST['resignation_form'] || $_POST['applied_step_form'] || $_POST['status_step_form']){
											$message = "Resignation has been added.";
										}elseif($_POST['withdrawal_form']){
											$message = "Resignation withdrawal successfully.";
										}else{
											$message = "Data added successfully.";
										}
										$is_success = TRUE;
									} else {
										$message = $this->auth->set_error_message("Error while inserting record");
									}
								}else{
										$message = $this->auth->set_error_message("Please select resignation sub reason");
									}
							}else{
								$message = $this->auth->set_error_message("Maximum ".$maximumReasonSelect." leaving reason allow for selection");
							}
						}else{
							if ($this->user_m->resign_form_insert($uacc_id)) {
								$is_success = TRUE;
								if($_POST['resignation_form'] || $_POST['applied_step_form'] || $_POST['status_step_form']){
									$message = "Resignation has been added.";
								}elseif($_POST['withdrawal_form']){
									$message = "Resignation withdrawal successfully.";
								}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
									$uacc_id = $_POST['user_id'];
									$resign_id = $_POST['resign_id'];
									$getPdfGenerateData = $this->getResignationDetails($uacc_id, $resign_id);
									if($getPdfGenerateData){
										$getPdfGenerateData = $this->user_m->generateExitPdfFile($getPdfGenerateData);
										if($getPdfGenerateData){
											$destination = $getPdfGenerateData['desination_path'];
											$folder_name = $getPdfGenerateData['aws_folder_name'];
											$s3_file = $getPdfGenerateData['s3_file'];
											$is_new_folder_created = $getPdfGenerateData['is_new_folder_created'];
											$upload = TRUE;
											if(ENVIRONMENT == "production"){
												$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
											}
											if($upload){
												$this->load->helper('string');
												$uniqString = $uacc_id.'_'.random_string('sha1', 16);
												$user_letter_type_key = $this->resign_exit_form;
												$insert_letter_data = array(
													"uacc_id" => $uacc_id,
													"letter_type_key" => $user_letter_type_key,
													"uniq_letter_id" => $uniqString,
													"doc_name" => $s3_file,
													"created_by" => $uacc_id,
													"updated_by" => $uacc_id,
													"created_date" => date("Y-m-d H:i:s"),
													"updated_date" => date("Y-m-d H:i:s"),
												);

												$this->db->where('uacc_id', $uacc_id);
												$this->db->where('letter_type_key', $user_letter_type_key);
												$this->db->delete('user_letters');
												$insert_user_letter = insert_user_letter($insert_letter_data);
												if($insert_user_letter){
													if($is_new_folder_created){
														$update_user_aws_folder = array(
															"uacc_aws_folder" => $folder_name,
															"uacc_updated_date" => date("Y-m-d H:i:s"),
														);
														$this->db->where("uacc_id", $uacc_id);
														$this->db->update("user_accounts", $update_user_aws_folder);
													}
													$resign_file_update = array(
														"exit_form_name" => $s3_file,
														"updated_by" => $uacc_id,
														"updated_date" => date("Y-m-d H:i:s"),
													);
													$this->db->where("id", $resign_id);
													$resign_update_file = $this->db->update("resignation_master", $resign_file_update);
													if($resign_update_file){
														$is_success = TRUE;
														$message = "Resign exit form data inserted successfully and generate pdf file";
													}else{
														$message = "Error while insert resign exit form pdf data";
													}
												}else{
													$message = "Error while insert resign exit form pdf data";
												}
											}else{
												$is_success = FALSE;
												$message = $this->auth->set_error_message("Error while uploading exit form on s3 bucket");
											}
										}else{
											$is_success = FALSE;
											$message = $this->auth->set_error_message("Error while generating pdf file");
										}
									}else{
										$is_success = FALSE;
										$message = $this->auth->set_error_message("Data not found for generating pdf file");
									}
								}else{
									$message = "Data added successfully.";
								}
							} else {
								$message = $this->auth->set_error_message("Error while inserting record");
							}	
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message = "Required paramater not found";
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
				}
				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
				}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**
	*On change reasons get sub reasons 
	*/
	public function getAjaxSubreasons(){
		$this->load->model("user_m");
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$response = NULL;
		$message = NULL;
		$is_success = FALSE;
		$getReasonsData = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if(isset($_POST['getReasonsGroup']) && !empty($_POST['getReasonsGroup'])){
				$getReasonsGroup = $this->input->post("getReasonsGroup");
				$getReasonsData = $this->user_m->getAjaxReasons($getReasonsGroup);
				$getSubreasonsData = $this->user_m->getAjaxSubreasons($getReasonsGroup);
				$documentsArray = array();
				if($getSubreasonsData){
					$is_success = TRUE;
					$response = $getSubreasonsData;
				}else{
					$message = $this->auth->set_error_message("No any sub reasons data found");	
				}
			}else{
				$message = $this->auth->set_error_message("Reason id not found");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "getReasonsData" => $getReasonsData));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Load Exit interview form
	public function load_exit_interview_form(){
		$output_data = array();
		$this->load->model("user_m");
		$this->load->model("resignation_m");
		$uacc_id = trim($this->input->post("uacc_id"));
		$resign_id = trim($this->input->post("resign_id"));
		if($uacc_id && $resign_id){
			$resignation_details = $this->resignation_m->get_resignation_details($resign_id);
			$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
			$reasonGroup = json_decode($reasonGroup);
			$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
			$subReasonGroup = json_decode($subReasonGroup);
			$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
			$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);

			$output_data['user_accounts'] = get_user_profile($uacc_id);
			$output_data['resignation_details'] = $resignation_details;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
			$this->load->view('user/exit_interview_form', $output_data);
		}
	}

	//Get data of require load page
	public function getResignationDetails($uacc_id, $resign_id){
		$output_data = array();
		if($uacc_id && $resign_id){
			$resignation_details = $this->resignation_m->get_resignation_details($resign_id);
			$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
			$reasonGroup = json_decode($reasonGroup);
			$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
			$subReasonGroup = json_decode($subReasonGroup);
			$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
			$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
			$output_data['user_accounts'] = get_user_profile($uacc_id);
			$output_data['resignation_details'] = $resignation_details;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
		}
		return $output_data;
	}

	/**
	 * To get the confirmation questions to display user side 
	 */
	public function getConfirmationQuestions(){
		$is_success = FALSE;
		$message = "";
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($_POST['uacc_id'] && !empty($_POST['uacc_id'])){
				$getConfirmationQuestions = $this->user_m->getUserConfirmationQuestions($_POST['uacc_id']);
				if($getConfirmationQuestions){
					$message ="Confirmation Questions get successfully";
					$is_success = TRUE;
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message , "confirmationQuestions" => $getConfirmationQuestions));
				return;
			}else{
				$message ="Unable to get questions";
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			}
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	 * To save the user answers given by the reporting manager
	 * */
	public function saveUserAnswers(){
		$is_success = FALSE;
		$message = "";
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($_POST['userAnswers'] && !empty($_POST['userAnswers'])){
				$userAnswers = $this->user_m->saveUserAnswers();
				if($userAnswers){
					$message = "Answers are submitted";
					$is_success = TRUE;
				}
			}else{
				$message ="Error in saving answers";
				$is_success = FALSE;
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


}
