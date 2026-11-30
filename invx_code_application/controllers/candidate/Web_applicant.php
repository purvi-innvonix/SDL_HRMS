<?php
// Created By: Chetan Kukadiya
// Date: 21-09-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Web_applicant extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->driver('cache');
		$this->load->model("candidate/web_applicant_m");
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$this->applicant_folder_name = "applicants/";

		if (!($this->auth->is_privileged($this->web_applicant_m->cnt["privilege_key"], $this->web_applicant_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index($id = NULL) {
		$output_data = array();
		$cnt = $this->web_applicant_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["get_list"] = $this->web_applicant_m->index();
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

		$output_data['email_template_list'] = $this->web_applicant_m->get_email_template();
		$data['output_data'] = $output_data;
		$data['main_content'] = "candidate_web_apply/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->web_applicant_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');
		if ($val == "") {
			$return_value = TRUE;
		} else {
			$test_date_array = explode('/', $val);
			if (isset($test_date_array) && count($test_date_array) == 3) {
				if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
					$return_value = TRUE;
				}
			}
		}
		return $return_value;
	}

	public function post() {
		$output_data = array();
		$cnt = $this->web_applicant_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_5_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'canda_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'canda_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'canda_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'canda_contact_number', 'label' => 'Contact Number', 'rules' => 'trim|numeric|min_length[8]|max_length[10]'),
						array('field' => 'canda_apply_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'canda_current_location', 'label' => 'Current Location', 'rules' => 'trim'),
						array('field' => 'canda_relevant_exp_year', 'label' => 'Experience Year', 'rules' => 'trim|required'),
						array('field' => 'canda_relevant_exp_month', 'label' => 'Experience Month', 'rules' => 'trim|required'),
						array('field' => 'canda_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|callback_date_check'),
						array('field' => 'canda_interview_time', 'label' => 'Interview Time', 'rules' => 'trim'),
						array('field' => 'canda_status', 'label' => 'Status', 'rules' => 'trim|required'),
						array('field' => 'canda_current_ctc', 'label' => 'Current CTC', 'rules' => 'trim|numeric|greater_than[0]'),
						array('field' => 'canda_expected_ctc', 'label' => 'Expected CTC', 'rules' => 'trim|numeric|greater_than[0]'),
					);

					if (isset($_FILES['canda_resume']) && !empty($_FILES['canda_resume']) && strlen($_FILES['canda_resume']['name']) > 0) {
						array_push($validation_rules, array('field' => 'canda_resume', 'label' => 'resume', 'rules' => 'callback_file_check'));
					}
					

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$file_name = null;
						if (isset($_FILES['canda_resume']) && !empty($_FILES['canda_resume']) && strlen($_FILES['canda_resume']['name']) > 0) {
							$_FILES['file']['name']     = $_FILES['canda_resume']['name']; 
							$_FILES['file']['type']     = $_FILES['canda_resume']['type']; 
							$_FILES['file']['tmp_name'] = $_FILES['canda_resume']['tmp_name']; 
							$_FILES['file']['error']     = $_FILES['canda_resume']['error']; 
							$_FILES['file']['size']     = $_FILES['canda_resume']['size'];

							$dir = dirname($_FILES["file"]["tmp_name"]);
							$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
							rename($_FILES["file"]["tmp_name"], $destination);
							$file = pathinfo($destination);
							$file_extension = $file['extension'];
							$folder_name = create_candidate_s3_folder($_POST['canda_first_name'],$_POST['canda_last_name'], $this->applicant_folder_name);
							$s3_file = create_candidate_s3_file($_POST['canda_first_name'],$_POST['canda_last_name'],$file_extension,"resume");
							$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							
							if($upload){
								$_POST['canda_aws_folder'] = $folder_name;
								$_POST['canda_resume'] = $s3_file;
							}else{
								$this->auth->set_error_message("File not upload");
								$is_register_error = true;
							}
						}

						if ($this->web_applicant_m->post($file_name)) {
							$this->auth->set_status_message("Web applicant information has been saved.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "candidate/web_applicant");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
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

		$data['output_data'] = $output_data;
		$data['main_content'] = "candidate_web_apply/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->web_applicant_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function file_check($str) {
		$allowed_mime_type_arr = array('application/pdf', 'application/msword', 'application/vnd.ms-office', 'application/octet-stream', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/msword', 'application/x-zip', 'application/octet-stream');
		$this->load->helper('file');
		$mime = get_mime_by_extension($_FILES['canda_resume']['name']);
		if (isset($_FILES['canda_resume']['name']) && $_FILES['canda_resume']['name'] != "") {
			if (in_array($mime, $allowed_mime_type_arr)) {
				return true;
			} else {
				$this->form_validation->set_message('file_check', 'Please select only pdf,doc,docx file.');
				return false;
			}
		} else {
			//$this->form_validation->set_message('file_check', 'Please choose a file to upload.');
			return true;
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->web_applicant_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["update_data"] = $this->web_applicant_m->index($id);

			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'canda_first_name', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'canda_last_name', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'canda_email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'canda_contact_number', 'label' => 'Contact Number', 'rules' => 'trim|numeric|min_length[8]|max_length[10]'),
						array('field' => 'canda_apply_for', 'label' => 'Apply For', 'rules' => 'trim|required|numeric'),
						array('field' => 'canda_current_location', 'label' => 'Current Location', 'rules' => 'trim'),
						array('field' => 'canda_relevant_exp_year', 'label' => 'Experience Year', 'rules' => 'trim'),
						array('field' => 'canda_relevant_exp_month', 'label' => 'Experience Month', 'rules' => 'trim'),
						array('field' => 'canda_interview_date', 'label' => 'Interview Date', 'rules' => 'trim|callback_date_check'),
						array('field' => 'canda_interview_time', 'label' => 'Interview Time', 'rules' => 'trim'),
						array('field' => 'canda_status', 'label' => 'Status', 'rules' => 'trim|required'),
						array('field' => 'canda_current_ctc', 'label' => 'Current CTC', 'rules' => 'trim|numeric|greater_than[0]'),
						array('field' => 'canda_expected_ctc', 'label' => 'Expected CTC', 'rules' => 'trim|numeric|greater_than[0]'),
					);

					if (isset($_FILES['canda_resume']) && !empty($_FILES['canda_resume']) && strlen($_FILES['canda_resume']['name']) > 0) {	
						array_push($validation_rules, array('field' => 'canda_resume', 'label' => 'resume', 'rules' => 'callback_file_check'));
					}

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$file_name = null;
						if (isset($_FILES['canda_resume']) && !empty($_FILES['canda_resume']) && strlen($_FILES['canda_resume']['name']) > 0) {
							$_FILES['file']['name']     = $_FILES['canda_resume']['name']; 
							$_FILES['file']['type']     = $_FILES['canda_resume']['type']; 
							$_FILES['file']['tmp_name'] = $_FILES['canda_resume']['tmp_name']; 
							$_FILES['file']['error']     = $_FILES['canda_resume']['error']; 
							$_FILES['file']['size']     = $_FILES['canda_resume']['size'];

							$dir = dirname($_FILES["file"]["tmp_name"]);
							$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
							rename($_FILES["file"]["tmp_name"], $destination);
							$file = pathinfo($destination);
							$file_extension = $file['extension'];
							$folder_name = create_candidate_s3_folder($_POST['canda_first_name'],$_POST['canda_last_name'], $this->applicant_folder_name);
							$s3_file = create_candidate_s3_file($_POST['canda_first_name'],$_POST['canda_last_name'],$file_extension,"resume");
							
							//check resume is already uploaded
							$get_already_resume_data = $this->web_applicant_m->get_resume($id);
							if($get_already_resume_data && !empty($get_already_resume_data)){
								if($get_already_resume_data->canda_aws_folder){
									$folder_name = $get_already_resume_data->canda_aws_folder;
								}
								if($get_already_resume_data->canda_resume){
									$already_file = $get_already_resume_data->canda_resume;
								}
							}
							$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file, $already_file);

							if($upload){
								$_POST['canda_aws_folder'] = $folder_name;
								$_POST['canda_resume'] = $s3_file;
							}else{
								$this->auth->set_error_message("File not upload");
								$is_register_error = true;
							}
						}

						if ($this->web_applicant_m->put($id, $file_name)) {
							$this->auth->set_status_message("Web applicant information has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "candidate/web_applicant");
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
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

		$data['output_data'] = $output_data;
		$data['main_content'] = "candidate_web_apply/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->web_applicant_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->web_applicant_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_5_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->web_applicant_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing " . $child["short_title"];
					}
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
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

	public function filter_data() {
		$cnt = $this->web_applicant_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_5_1";
		$child = $cnt_child[$cnt_key];
		$applicant_resume = $this->config->item("applicant_resume");
		$applicant_status = $this->config->item("applicant_status");
		$notice_period_list = $this->config->item("notice_period");

		$list = $this->web_applicant_m->get_datatables();
		 /*echo "<pre>";
		 print_r($list);exit;*/
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$download_str = null;

			$created_date_ts = strtotime($value->canda_created_date);
			$created_date = date("m/d/Y H:i:s", $created_date_ts);
			$edit_str = $add_str = $delete_str = NULL;
			$put_link = $cnt["url"] . "/put/";
			$details_link = $cnt["url"] . "/details/";
			$id = $value->canda_id;

			$status_key = array_search($value->canda_status, array_column($applicant_status, 'key'));
			$status = null;
			if ($status_key !== false) {
				$status = $applicant_status[$status_key]['value'];
			}

			$notice_period_key = array_search($value->canda_notice_period, array_column($notice_period_list, 'key'));
			$notice_period = null;
			if ($notice_period_key !== false) {
				$notice_period = $notice_period_list[$notice_period_key]['value'];
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
			$details_link = $details_link . $id;
			$details_str = "<li><span title='View' data-popup='tooltip' data-toggle='modal' class='mymodal'
				data-target='#myModal'
				data-full_name='" . ucwords($value->full_name) . "'
				data-email='" . $value->canda_email . "'
				data-contact_number='" . $value->canda_contact_number . "'
				data-gender='" . $value->canda_gender . "'
				data-apply_for='" . ucwords($value->car_name) . "'
				data-interview_date='" . date("j M, Y", strtotime($value->canda_interview_date)) . "'
				data-interview_time='" . date("h:i A", strtotime($value->canda_interview_time)) . "'
				data-current_location='" . ucwords($value->canda_current_location) . "'
				data-experience='" . $value->experience . "'
				data-notice_period='" . $notice_period . "'
				data-message='" . $value->canda_message . "'
				data-linkedin_profile='" . $value->canda_linkedin_profile . "'
				data-github_profile='" . $value->canda_github_profile . "'
				data-current_ctc='&#8377;" . money_format('%!i', $value->canda_current_ctc) . "'
				data-expected_ctc='&#8377;" . money_format('%!i', $value->canda_expected_ctc) . "'
				data-comments='" . $value->canda_comments . "'
				data-status='" . $status . "'
				data-apply_date='" . date("j M, Y h:i A", $created_date_ts) . "'
				><i class='icon-eye theme-color font-lg'></i></span></li>";

			// if (isset($value->canda_resume) && !empty($value->canda_resume) && file_exists($applicant_resume . $value->canda_resume)) {
			// 	$download_str = "<li><a href='" . base_url() . $applicant_resume . $value->canda_resume . "' target='_blank' title='View resume'><i class='icon-download text-success font-lg'></i></a></li>";
			// }
			$resume_cand = "";
			$applicant_resume_path = $this->config->item("applicant_resume");
			$candidate_resume = $value->canda_resume;
			if(!empty($candidate_resume)){
				if(file_exists($applicant_resume_path . $candidate_resume)){
					$resume_cand = "<li><a href='".base_url() .$applicant_resume_path . $candidate_resume."' target='_blank' title='Resume'><i class='icon-profile font-lg theme-color'></i></a></li>";
				}else{
					$aws_file_url = "candidate/web_applicant/get_aws_file/".$value->canda_aws_folder.$candidate_resume;
					$resume_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Resume'><i class='icon-profile font-lg theme-color'></i></a>";
				}
			}

			if ($value->canda_added == false) {
				$add_str = "<li><a href='" . base_url() . "candidate/candidate/create_cand/" . $id . "' title='Generate Username/Password'><i class='icon-user-plus text-info font-lg'></i></a></li>";
			}

			$interview_experience = $value->interview_time_experience;
			$current_experience = $value->current_experience;
		
			if(!empty($interview_experience)){
				$interview_experience = $interview_experience;
			}else{
				$interview_experience = "0.0";
			}
			
			if(!empty($current_experience)){
				$current_experience = $current_experience;
			}else{
				$current_experience = "0.0";
			}

			$display_experience = "Receive: ".$interview_experience. "<br/>Now: ".$current_experience;

			$exp = $display_experience;
			$row[] = "<input type='checkbox' class='case' name='case' value='".$id."' />";
			$row[] = "<a href='" . $temp_put_link . "'>" . ucwords($value->full_name) . "</a>";
			$row[] = $value->canda_email . ' <br>' . $value->canda_contact_number;
			$row[] = ucwords($value->car_name);
			$row[] = date("j M, Y", $created_date_ts);
			//$row[] = ucwords($value->canda_current_location);
			$row[] = $exp;
			$row[] = $value->interview_date;
			$row[] = $status;
			$row[] = "<ul class='icons-list'>" . $add_str . $details_str . $edit_str . $delete_str . $resume_cand . "</ul>";
			$row[] = $value->canda_id;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->web_applicant_m->count_all(),
			"recordsFiltered" => $this->web_applicant_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}


	public function selected_candidate_send_email($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->web_applicant_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_1_5_1";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {
				if (isset($_POST['candidate_send_id']) && !is_null($_POST['candidate_send_id']) && isset($_POST['email_temp_id']) && !is_null($_POST['email_temp_id']) ) {

					$email_temp_id = $_POST['email_temp_id'];
					$candidate_send_id = $_POST['candidate_send_id'];
					$candidate_send_id = explode(",", $candidate_send_id);

					$email_temp_exist =  $this->web_applicant_m->insert_data_send_email($email_temp_id, $candidate_send_id);

						if($email_temp_exist){
							$is_success = TRUE;
							$message = "Email sent successfully.";
						}else{
							$message = "Email sent error";
						}

					//Code commented for email send 
					/*$email_temp_exist =  $this->candidate_m->is_get_email_temps($email_temp_id);

					if ($email_temp_exist) {
						$emat_email_subject = $email_temp_exist->emat_email_subject;
						$emat_email_message = $email_temp_exist->emat_email_message;

						if($this->send_email_to_candidate($candidate_send_id,$emat_email_subject,$emat_email_message)){
							$is_success = TRUE;
							$message = "Email Send successfully";
						}	
					}else{
						$message = "selected email templates not found";
					}*/
				} else {
					$message = "Data has been not found";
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

	public function send_email_to_candidate($candidate_send_id,$emat_email_subject, $emat_email_message){

		foreach ($candidate_send_id as $key => $can_id) {
			$can_email_get =  $this->web_applicant_m->get_candidate_email_data($can_id);
			$email_data["to"] = $can_email_get->cand_email;
			$email_data["subject"] = $emat_email_subject;
			$email_data["message"] = $emat_email_message;
			send_email_dynamic($email_data);
		}
		return true;

	}

	public function cron_send_email(){
		$can_email_get =  $this->web_applicant_m->cron_web_applicant_send_email();
		if($can_email_get){
			foreach ($can_email_get as $key => $cron_data) {
				$cron_email_send_id = $cron_data['can_web_email_send_id'];
				$email_data["to"] = $cron_data['canda_email'];
				$email_data["subject"] = $cron_data['emat_email_subject'];
				$email_data["message"] = $cron_data['emat_email_message'];

				if (send_email_dynamic($email_data)) {
					$this->web_applicant_m->cron_candidate_delete_email($cron_email_send_id);
				}
			}
			echo "Succss";
		}else{
			echo "No any email found";
		}
	}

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

}