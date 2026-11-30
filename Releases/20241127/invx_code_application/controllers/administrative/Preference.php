<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Preference extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->driver('cache');
		$this->load->model("administrative/preference_m");
		if (!($this->auth->is_privileged($this->preference_m->cnt["privilege_key"], $this->preference_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->index();
			$output_data["title"] = "General";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function smtp() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->index();
			$output_data["title"] = "SMTP";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		//print_r($output_data);exit;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/smtp";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function organization() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->organization();
			$output_data["title"] = "organization";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		//print_r($output_data);exit;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/organization";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function cron_setting() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->cron_setting();
			$output_data["title"] = "cron setting";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		//print_r($output_data);exit;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/cron_setting";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function aws_bucket() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->index();
			$output_data["title"] = "AWS S3 Bucket";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		//print_r($output_data);exit;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/aws_bucket";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	//Load cost setting page
	// public function cost_setting() {
	// 	$cnt = $this->preference_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_12_5_1";
	// 	$child = $cnt_child[$cnt_key];
	// 	$message = NULL;
	// 	$is_success = FALSE;

	// 	if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
	// 		$currentDate = date('m-Y');
	// 		$currentDate = "01-".$currentDate;
	// 		$output_data["update_data"] = $this->preference_m->getCostSetting($currentDate);
	// 		$output_data["title"] = "Cost Setting";
	// 		$output_data["title_2"] = "PMS Settings";
	// 	} else {
	// 		$this->auth->set_error_message($this->config->item("access_right_msg"));
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
		
	// 	$output_data["cnt_settings"] = array(
	// 		"cnt" => $cnt,
	// 		"cnt_child" => $cnt_child,
	// 		"cnt_key" => $cnt_key,
	// 		"child" => $child,
	// 	);
	// 	$this->load->vars("active_menu_key", $cnt_key);

	// 	$currentDate = date('d-m-Y');
	// 	$output_data['total_working_days'] = countTotalWorkingDays($currentDate);
	// 	$data['output_data'] = $output_data;
	// 	$data['main_content'] = "administrative/preference_management/pms_setting";
	// 	$data['page_title'] = $child["full_title"];
	// 	$this->load->view('templates/template', $data);
	// }

	//On ajax call get cost setting data
	public function get_cost_setting(){
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$workingDays = NULL;

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$date = trim($this->input->post("date"));
				$datetime = DateTime::createFromFormat('d F Y', $date);
				$date = $datetime->format('Y-m-d');
				if(isset($date) && !empty($date)){
					$workingDays = countTotalWorkingDays($date);
					$response = $this->preference_m->getCostSetting($date);

					$is_success = TRUE;
				}else{
					$message = "Date not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "workingDays" => $workingDays));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }
    
    public function leave_manage() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->leave_manage();
			$output_data["update_pref_data"] = $this->preference_m->index();
			$output_data["pref_leave"] = $output_data["update_pref_data"]['preferences'][0];
			$output_data["title"] = "Leave Manage";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		//print_r($output_data);exit;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/leave_manage";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function punch_machine() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->preference_m->punch_machine();
			$output_data["title"] = "Punch Machine";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		// $this->load->view('punch_machine', array('data' => $output_data));
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/punch_machine";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function generate_token() {
		
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			
			$id = $this->input->post('id');
			$this->load->helper('string');
		
			$token = random_string('alnum', 200);
			if (isset($id) && !empty($id)) {
				$data = array(
					'token_id' => $token,
					'date'=> date('Y-m-d')
				);
				$this->db->where('id',$id);
				$response = $this->db->update('punch_machine_tokens', $data);
			} else {
				$data = array(
					'token_id' => $token,
					'date'=> date('Y-m-d')
				);
				$response = $this->db->insert('punch_machine_tokens', $data);
			}	
			
			if($response == 1){
				$message = "Token Created!";
				$is_success = TRUE;
			}
			echo json_encode(array( "message"=>$message,"response" => $response,"is_success"=>true));
			return; 
		}
		else
		{
			$this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
	public function copyValue()
	{
	// Get the copied value from the AJAX request
	$copiedValue = $this->input->post('value');

	echo $copiedValue;
	}
	
	public function leave_put(){
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			
			if (isset($_POST) & !empty($_POST)) {
			
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'birthday_leave', 'label' => 'Birthday Leave', 'rules' => 'trim|required'),
					array('field' => 'anniversary_leave', 'label' => 'Anniversary Leave', 'rules' => 'trim|required'),
				);

				foreach($this->input->post('paid_leave_before') as $index=>$paid_leave_before){ //check all paid leave validation before paid			
					$this->form_validation->set_rules('paid_leave_before['.$index.']', 'paid leave', 'trim|required');
				}

				foreach($this->input->post('paid_leave_after') as $index=>$paid_leave_after){ //check all paid leave validation after paid
					$this->form_validation->set_rules('paid_leave_after['.$index.']', 'paid leave', 'trim|required');
				}

				foreach($this->input->post('sick_leave_before') as $index=>$sick_leave_before){ //check all sick leave validation before sick
					$this->form_validation->set_rules('sick_leave_before['.$index.']', 'sick leave', 'trim|required');
				}

				foreach($this->input->post('sick_leave_after') as $index=>$sick_leave_after){ //check all sick leave validation after sick
					$this->form_validation->set_rules('sick_leave_after['.$index.']', 'sick leave', 'trim|required');
				}
				//$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					if ($this->preference_m->leave_put()) {
						$this->auth->set_status_message("Leaves updated successfully.");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($cnt["url"]."leave_manage");
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data["update_data"] = $this->preference_m->leave_manage();
		$output_data["title"] = "Leave Manage";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/leave_manage";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'pref_date', 'label' => 'cut of date', 'rules' => 'trim|number_format'),
					array('field' => 'average_month_hours', 'label' => '', 'rules' => 'trim'),
					array('field' => 'average_day_hours', 'label' => '', 'rules' => 'trim'),
					array('field' => 'average_halfday_hours', 'label' => '', 'rules' => 'trim'),
					array('field' => 'miss_puch_days', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'forgot_card_days', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'miss_puch_requests', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'forgot_card_requests', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'quarter_year_limit', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'performance_year_limit', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'leave_restrict_after_date', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'leave_apply_current_gap', 'label' => '', 'rules' => 'trim|number_format'),
					array('field' => 'timesheet_log_current_gap', 'label' => 'timesheet log working days', 'rules' => 'trim|required|number_format'),
					array('field' => 'notice_period', 'label' => 'notice period', 'rules' => 'trim|required|numeric'),
					array('field' => 'required_skill', 'label' => 'required skill', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					if ($this->preference_m->put()) {
						$this->auth->set_status_message(ucfirst("preference updated successfully"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->preference_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "General";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function checkPAN($str = NULL) {
		if ($str != '') {
			if (!preg_match('/^([a-zA-Z]{5})(\d{4})([a-zA-Z]{1})$/', $str)) {
				$this->form_validation->set_message('checkPAN', 'The {field} field is invalid');
				return false;
			}
		}
		return TRUE;
	}

	public function organization_put() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'company_name', 'label' => 'company name', 'rules' => 'trim|required'),
					array('field' => 'street_line_1', 'label' => 'street line 1', 'rules' => 'trim|required'),
					array('field' => 'street_line_2', 'label' => 'street line 2', 'rules' => 'trim|required'),
					array('field' => 'city', 'label' => 'city', 'rules' => 'trim|required'),
					array('field' => 'state', 'label' => 'state', 'rules' => 'trim|required'),
					array('field' => 'pin_code', 'label' => 'pin code', 'rules' => 'trim|required'),
					array('field' => 'organization_website', 'label' => 'website', 'rules' => 'trim|required'),
					array('field' => 'contact_number', 'label' => 'name', 'contact number' => 'trim|required|numeric'),
					array('field' => 'primary_email', 'label' => 'primary email', 'rules' => 'trim|required|valid_email'),
					array('field' => 'account_email', 'label' => 'account email', 'rules' => 'trim|required|valid_email'),
					array('field' => 'pan_card', 'label' => 'PAN card', 'rules' => 'trim|required|callback_checkPAN'),
					array('field' => 'gst_number', 'label' => 'GST number', 'rules' => 'trim|required'),
					array('field' => 'service_tax_number', 'label' => 'service tax number', 'rules' => 'trim|required'),
					array('field' => 'organization_bank_name', 'label' => 'bank name', 'rules' => 'trim|required'),
					array('field' => 'organization_bank_branch', 'label' => 'bank branch', 'rules' => 'trim|required'),
					array('field' => 'organization_account_number', 'label' => 'bank account number', 'rules' => 'trim|required'),
					array('field' => 'organization_ifsc_code', 'label' => 'bank IFSC code', 'rules' => 'trim|required'),
					array('field' => 'organization_swift_code', 'label' => 'swift code', 'rules' => 'trim|required'),
					array('field' => 'hr_name', 'label' => 'hr name', 'rules' => 'trim|required'),
					array('field' => 'hr_email', 'label' => 'hr email', 'rules' => 'trim|required|valid_email'),
					array('field' => 'hr_designation', 'label' => 'hr designation', 'rules' => 'trim|required'),
					array('field' => 'hr_contact_no', 'label' => 'hr contact number', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {

					$model_data = array();
					$file_upload = true;
					if (isset($_FILES['organization_logo']) && !empty($_FILES['organization_logo']) && strlen($_FILES['organization_logo']['name']) > 0) {
						$config['upload_path'] = FCPATH . $this->config->item("salary_logo_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = true;
						$config['file_ext_tolower'] = true;
						$config['max_size'] = '1024';
						$config['min_width'] = '320';
						$config['max_width'] = '326';
						$config['min_height'] = '83';
						$config['max_height'] = '85';

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('organization_logo')) {
							//ucfirst($this->upload->display_errors());
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {
							$file_upload_data = $this->upload->data();
							$model_data['organization_logo'] = $file_upload_data;
						}

					}
					if (isset($_FILES['ceo_stamp_sign']) && !empty($_FILES['ceo_stamp_sign']) && strlen($_FILES['ceo_stamp_sign']['name']) > 0) {
						$config['upload_path'] = FCPATH . $this->config->item("salary_logo_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = true;
						$config['file_ext_tolower'] = true;
						$config['max_size'] = '1024';
						$config['min_width'] = '130';
						$config['max_width'] = '170';
						$config['min_height'] = '70';
						$config['max_height'] = '90';

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('ceo_stamp_sign')) {
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {
							$ceo_sign_upload_data = $this->upload->data();
							$model_data['ceo_stamp_sign'] = $ceo_sign_upload_data;
						}
					}
					if (isset($_FILES['hr_stamp_sign']) && !empty($_FILES['hr_stamp_sign']) && strlen($_FILES['hr_stamp_sign']['name']) > 0) {
						$config['upload_path'] = FCPATH . $this->config->item("salary_logo_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = true;
						$config['file_ext_tolower'] = true;
						$config['max_size'] = '1024';
						$config['min_width'] = '130';
						$config['max_width'] = '170';
						$config['min_height'] = '70';
						$config['max_height'] = '90';

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('hr_stamp_sign')) {
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {
							$hr_stamp_sign_data = $this->upload->data();
							$model_data['hr_stamp_sign'] = $hr_stamp_sign_data;
						}
					}

					if ($file_upload) {
						if ($this->preference_m->organization_put($model_data)) {
							$this->auth->set_status_message(ucfirst("preference updated successfully"));
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "administrative/preference/organization");
						}
					}

				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->organization();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "organization";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/organization";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function smtp_put() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'SMTP_from_name', 'label' => 'name', 'rules' => 'trim|required'),
					array('field' => 'SMTP_username', 'label' => 'email', 'rules' => 'trim|required|valid_email'),
					array('field' => 'SMTP_password', 'label' => 'password', 'rules' => 'trim|required|min_length[6]'),
					array('field' => 'smtp_reply_mail', 'label' => 'reply email', 'rules' => 'trim|required|valid_email'),
					array('field' => 'SMTP_Port', 'label' => 'port', 'rules' => 'trim|required|number_format'),
					array('field' => 'SMTP_Security', 'label' => 'server', 'rules' => 'trim|required'),
					array('field' => 'SMTP_host', 'label' => 'server', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {

					$email_data = array();
					$email_data["to"] = ADMIN_EMAIL;
					$email_data["cc"] = HR_EMAIL;
					$email_data["subject"] = 'Test mail of SMTP settings';
					$email_data["message"] = 'This is Testing';

					$email_data["SMTP_from_name"] = $_POST['SMTP_from_name'];
					$email_data["SMTP_username"] = $_POST['SMTP_username'];
					$email_data["SMTP_password"] = $_POST['SMTP_password'];
					$email_data["smtp_reply_mail"] = $_POST['smtp_reply_mail'];
					$email_data["SMTP_Port"] = $_POST['SMTP_Port'];
					$email_data["SMTP_Security"] = $_POST['SMTP_Security'];
					$email_data["SMTP_host"] = $_POST['SMTP_host'];

					// echo "<pre>";
					// print_r($email_data);exit;

					if (send_email_test($email_data)) {
						if ($this->preference_m->put()) {
							$this->auth->set_status_message(ucfirst("preference updated successfully"));
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "administrative/preference/smtp");
						}
					} else {
						$this->auth->set_error_message("Please Correct SMTP configaration setting. This SMTP setting is not working");
						$is_register_error = true;
					}

				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "General";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/smtp";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function aws_bucket_put() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'access_key', 'label' => 'access key', 'rules' => 'trim|required'),
					array('field' => 'secret_key', 'label' => 'secret key', 'rules' => 'trim|required'),
					array('field' => 'bucket_name', 'label' => 'bucket name', 'rules' => 'trim|required'),
					array('field' => 'region', 'label' => 'region', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					if ($this->preference_m->put_aws_bucket()) {
						//$cache_folder_path = FCPATH ."invx_code_application/cache/";
						//@chmod($cache_folder_path, 0777);
						$this->cache->file->delete('aws_cache_file');//this line used for delete aws s3 cache file
						//$this->output->clear_all_cache();
						//$this->output->delete_cache('aws_cache_file');
						$this->auth->set_status_message(ucfirst("preference updated successfully"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "administrative/preference/aws_bucket");
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "AWS S3 Bucket";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/aws_bucket";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	//Save cost setting record
	public function cost_setting_put(){
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$is_admin = $this->auth->is_admin();
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

					$validation_rules = array(
						array('field' => 'cost_month', 'label' => 'cost month', 'rules' => 'trim|required'),
						array('field' => 'usd_exchange_rate', 'label' => 'usd exchange rate', 'rules' => 'trim|required'),
						array('field' => 'expense_per_head', 'label' => 'expense per head', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->preference_m->putCostSetting()) {
							$message = ucfirst("Cost Setting saved data successfully");
							$is_success = TRUE;
						}else{
							$message = ucfirst("Error while saving record");
						}
					} else {
						$message = "Please Correct the form error";
					}
				}
			} else {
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

	public function cron_put() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'cron_code', 'label' => 'cron_code', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					if ($this->preference_m->cron_put()) {
						$this->auth->set_status_message(ucfirst("Cron Setting updated successfully"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "administrative/preference/cron_setting");
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->cron_setting();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "Cron Setting";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/cron_setting";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function add_ip($ip = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->preference_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_12_5_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($ip) && !is_null($ip)) {
					if ($this->preference_m->add_ip($ip)) {
						$message = "IP address has been added";
						$is_success = TRUE;
					} else {
						$message = "IP address already added";
					}
				} else {
					$message = "IP address has been not added";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}
	}

	public function delete($ip = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->preference_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_12_5_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($ip) && !is_null($ip)) {
					if ($this->preference_m->delete($ip)) {
						$message = "IP address has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removing IP address";
					}
				} else {
					$message = "IP address has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}
	}

	/**PMS-settings methods */
	public function PMS_settings() {
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$currentDate = date('d-m-Y');
			$output_data["update_data"] = $this->preference_m->pms_data();
			$output_data["update_data_2"] = $this->preference_m->getCostSetting($currentDate);
			$output_data["title"] = "Cost Settings";
			$output_data["title_2"] = "PMS Settings";
			$output_data["title_3"] = "Projects Margin Settings";
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$currentDate = date('d-m-Y');
		$output_data['total_working_days'] = countTotalWorkingDays($currentDate);
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/pms_setting";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function pms_setting_put(){
		$cnt = $this->preference_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'max_deviation', 'label' => 'Max-deviation Limit', 'rules' => 'trim|required'),
					array('field' => 'logged_hrs_days', 'label' => 'Logged hours editable days', 'rules' => 'trim|required'),
					array('field' => 'deviation_0_to_5', 'label' => 'Enter number of leave days', 'rules' => 'trim|required'),
					array('field' => 'deviation_5_to_10', 'label' => 'Enter number of leave days', 'rules' => 'trim|required'),
					array('field' => 'devation_more_then_10', 'label' => 'Enter number of leave days', 'rules' => 'trim|required'),
					array('field' => 'cost_month', 'label' => 'cost month', 'rules' => 'trim|required'),
					// array('field' => 'usd_exchange_rate', 'label' => 'usd exchange rate', 'rules' => 'trim|required'),
					array('field' => 'expense_per_head', 'label' => 'expense per head', 'rules' => 'trim|required'),
					array('field' => 'allow_pms_leave_deduction', 'label' => 'Please Select Leave Deduction', 'rules' => 'required'),

					array('field' => 'margin_up_to_thirty', 'label' => 'Please Percentage margin up to 30', 'rules' => 'required'),
					array('field' => 'margin_up_to_twenty', 'label' => 'Please Percentage margin up to 20', 'rules' => 'required'),
					array('field' => 'margin_up_to_ten', 'label' => 'Please Percentage margin up to 10', 'rules' => 'required'),

				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					if ($this->preference_m->pms_setting_put() && $this->preference_m->putCostSetting()) {
						$this->auth->set_status_message(ucfirst("PMS settings saved successfully"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "administrative/preference/pms_settings");
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["update_data"] = $this->preference_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$output_data["title"] = "PMS Setting";
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/preference_management/pms_setting";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}
}
