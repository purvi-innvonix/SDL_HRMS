<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Performance_appraisal extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		ob_start();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('letter');
		$this->load->model("salary/performance_appraisal_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		if (!($this->auth->is_privileged($this->performance_appraisal_m->cnt["privilege_key"], $this->performance_appraisal_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$year_range = array();
		$current_year = date('Y');
		$current_month = date('m');
		//$app_month = date('m');
		$app_month = "";
		$appraisal_month = "";
		$appraisal_year = "";
		$appraisal_type = "";

		if (isset($_GET) && !empty($_GET)) {
			$appraisal_year = (isset($_GET['app_year'])) ? $_GET['app_year'] : "";
			$month = (isset($_GET['next_incre_month'])) ? $_GET['next_incre_month'] : "";
			if(!empty($_GET['next_incre_month'])){
				$appraisal_month = date('m', strtotime($month));
			}
			if(!empty($_GET['app_type'])){
				$appraisal_type = trim($_GET['app_type']);	
			}
			
			$all_u_list = (!empty($_GET['all_u_list'])) ? TRUE : FALSE;
		} 

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->performance_appraisal_m->get_data_list($appraisal_month, $appraisal_year, $appraisal_type, $all_u_list);
			$output_data["month_appraisal_user_data"] = $this->performance_appraisal_m->get_month_appraisal_user_data();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		//in year dropdown list display year
		$preference_setting = get_preference_setting();
		$performance_year_limit = $preference_setting['performance_year_limit'];
		$start_year = date('Y', strtotime('-' . $performance_year_limit . ' year', strtotime(date("Y"))));
		$quarter_array = array_combine(range(date('Y', strtotime('+1 years')), $start_year), range(date('Y', strtotime('+1 years')), $start_year));
		rsort($quarter_array);
		//end dropdown year

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data["app_year"] = $quarter_array;
		$output_data["appraisal_year"] = $appraisal_year;
		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/performance_appraisal/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	//On user row expand get appraisal data
	public function get_user_appraisal_details(){
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$response = NULL;
		$is_success = FALSE;
		$put_link = $cnt["url"] . "put/";
        $delete_link = $cnt["url"] . "delete/";
        $profile_link = base_url() . "user/newput/";
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$uacc_id = trim($this->input->post("uacc_id"));
				if($uacc_id){
					$expand_user_data = $this->performance_appraisal_m->fetch($uacc_id);
					$is_success = TRUE;
					if($expand_user_data && !empty($expand_user_data)){
						foreach ($expand_user_data as $key => $value) {
							$spap_applicable_date = $applicable_time_stamp = $applicable_date_display = $spap_next_increment_date = $increment_time_stamp = $increment_date_display = $spap_description = $spap_limit_description = NULL;
							$td7_str = $edit_str = $delete_str = $edit_put_link = $edit_class = NULL;    
                            $temp_put_link = "javascript:;";

							$id = $value["spap_id"];
							$spap_description = $value["spap_description"];
							$created_date = new DateTime($value["spap_created_date"]);
                            $update_date = new DateTime($value["spap_updated_date"]);
							// Trim spaces / &nbsp; / blank lines from start and end
						$spap_description = preg_replace('/^(?:\s|&nbsp;|<br\s*\/?>|<p>\s*<\/p>)+/iu', '', $spap_description);
						$spap_description = preg_replace('/(?:\s|&nbsp;|<br\s*\/?>|<p>\s*<\/p>)+$/iu', '', $spap_description);

						// Calculate plain text length to decide if we need to truncate
						$plain_text = trim(strip_tags($spap_description));

						if (mb_strlen($plain_text) > 15) {

							// Truncate HTML while keeping tags intact
							$count = 0;
							$spap_limit_description = '';
							$open_tags = [];

							preg_match_all('/(<[^>]+>|[^<]+)/u', $spap_description, $parts);
							foreach ($parts[0] as $part) {
								if ($part[0] === '<') {
									// Handle HTML tags
									if (preg_match('/^<\s*\/([^\s>]+)>$/u', $part, $tagClose)) {
										array_pop($open_tags);
										$spap_limit_description .= $part;
									} elseif (preg_match('/^<\s*([^\s>]+)[^>]*>$/u', $part, $tagOpen)) {
										$open_tags[] = $tagOpen[1];
										$spap_limit_description .= $part;
									} else {
										$spap_limit_description .= $part;
									}
								} else {
									// Handle text content
									$needed = 15 - $count;
									$spap_limit_description .= mb_substr($part, 0, $needed);
									$count += mb_strlen($part);
									if ($count >= 15) {
										$spap_limit_description .= '...';
										break;
									}
								}
							}

							// Close any open tags
							foreach (array_reverse($open_tags) as $tag) {
								$spap_limit_description .= "</$tag>";
							}

						} else {
							// No truncation needed — keep full HTML
							$spap_limit_description = $spap_description;
						}

							if($value["spap_applicable_date"] && !empty($value["spap_applicable_date"])){
								$spap_applicable_date = new DateTime($value["spap_applicable_date"]);
								$applicable_time_stamp = $spap_applicable_date->getTimestamp();
								$applicable_date_display =   $spap_applicable_date->format('F,Y');
							}

							if($value["spap_next_increment_date"] && !empty($value["spap_next_increment_date"]) && !is_null($value["spap_next_increment_date"])){
								$spap_next_increment_date = new DateTime($value["spap_next_increment_date"]);
								$increment_time_stamp = $spap_next_increment_date->getTimestamp();
								$increment_date_display =  $spap_next_increment_date->format('F,Y');
							}

							if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
								$temp_put_link = $put_link . $id."/".$value["spap_uacc_id"];
								if ($value["is_edit"] == 1) {
									$edit_put_link = $temp_put_link;
									$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
									//$edit_class = "class= 'allow_tr_display' ";
								}
							}

							$disabled_date = date('Y-m-d', strtotime('+1 month', strtotime($value["spap_applicable_date"])));
							$disabled_date = date('Y/m/d', strtotime("+10 days", strtotime($disabled_date)));
							$today = date("Y/m/d");

							$response[] = '<tr data-id="' . $id . '" data-link="'. $edit_put_link .'" '.$edit_class. '>'. 
										  "<td >" . number_format($value["spap_increment_percentage"]). "% / " . "&#8377; " . number_format($value["spap_increment_amount"]) . "</td>". 
										  "<td >" . "&#8377; " . number_format($value["spap_old_salary"]) . "</td>".
										  "<td >" . "&#8377; " . number_format($value["spap_new_salary"]) . "</td>". 
										  "<td class='list_appraisal_title'>" . $applicable_date_display . "</td>". 
										  "<td class='list_appraisal_title'>" . $increment_date_display . "</td>".  
										  "<td><span class='custom_tooltip ' data-popup='tooltip'><label>".$spap_limit_description."</label><span class='tooltiptext'>".$spap_description."</span></span></td>".
										  "<td class='text-center'><ul class='icons-list'>" . $edit_str . "</ul></td>".
										  '</tr>';
						}
					}else{
						$response = "<tr><td colspan='7' class='text-center'>No any appraisal record found for user</td></tr>";
					}
				}else{
					$message = "User id not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}
	public function date_month_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 2) {
			if (checkdate($test_date_array[0], intval(1), $test_date_array[1])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function date_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid year');
		if (checkdate("1", "1", $val)) {
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function post() {
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($_POST) & !empty($_POST)) {

				$validation_rules = array(
					array('field' => 'spap_uacc_id', 'label' => 'user account', 'rules' => 'trim|required'),
					array('field' => 'spap_applicable_date', 'label' => 'apply date', 'rules' => 'trim|required|callback_date_month_year_check'),
					array('field' => 'spap_old_salary', 'label' => 'current ctc', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_increment_type', 'label' => 'appraisal by', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_increment_percentage', 'label' => 'appraisal percentage', 'rules' => 'trim|regex_match[/^[\-+]?[0-9]*\.?[0-9]+$/]'),
					array('field' => 'spap_increment_amount', 'label' => 'appraisal amount', 'rules' => 'trim|regex_match[/^[\-+]?[0-9]*\.?[0-9]+$/]'),
					array('field' => 'spap_new_salary', 'label' => 'new ctc', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_app_letter_temp_id', 'label' => 'appraisal letter template', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_app_letter_date', 'label' => 'appraisal letter date', 'rules' => 'trim|required'),
					array('field' => 'spap_next_increment_date', 'label' => 'next increment date', 'rules' => 'trim|required|callback_date_month_year_check'),
					array('field' => 'spap_description', 'label' => 'description', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$insert_id = $this->performance_appraisal_m->post();
					if ($insert_id) {
						$uacc_id = trim($this->input->post("spap_uacc_id"));
						$appraisal_letter_temp = trim($this->input->post("spap_app_letter_temp_id"));
						$to_date_letter = trim($this->input->post("spap_app_letter_date"));
						$appraisal_spap_applicable_date = trim($this->input->post("spap_applicable_date"));
						$appraisal_letter_response = $this->appraisal_letter_generate($uacc_id, $appraisal_letter_temp, $appraisal_spap_applicable_date, $insert_id, NULL, $to_date_letter);
						$appraisal_letter_success = $appraisal_letter_response['is_success'];
						$appraisal_letter_message = $appraisal_letter_response['message'];
						if($appraisal_letter_success){
							$this->auth->set_status_message($appraisal_letter_message);
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->performance_appraisal_m->cnt["url"]);
						}
						//$this->session->set_flashdata($this->auth->get_messages_array());
						//redirect($this->performance_appraisal_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/performance_appraisal/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->performance_appraisal_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL, $spap_uacc_id = NULL) {
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->performance_appraisal_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->performance_appraisal_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->performance_appraisal_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'spap_uacc_id', 'label' => 'user account', 'rules' => 'trim|required'),
					array('field' => 'spap_applicable_date', 'label' => 'apply date', 'rules' => 'trim|required|callback_date_month_year_check'),
					array('field' => 'spap_old_salary', 'label' => 'current ctc', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_increment_type', 'label' => 'appraisal by', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_increment_percentage', 'label' => 'appraisal percentage', 'rules' => 'trim|regex_match[/^[\-+]?[0-9]*\.?[0-9]+$/]'),
					array('field' => 'spap_increment_amount', 'label' => 'appraisal amount', 'rules' => 'trim|regex_match[/^[\-+]?[0-9]*\.?[0-9]+$/]'),
					array('field' => 'spap_app_letter_temp_id', 'label' => 'appraisal letter template', 'rules' => 'trim|required|numeric'),
					array('field' => 'spap_app_letter_date', 'label' => 'appraisal letter date', 'rules' => 'trim|required'),
					array('field' => 'spap_new_salary', 'label' => 'new ctc', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->performance_appraisal_m->put($id)) {
						$uacc_id = trim($this->input->post("spap_uacc_id"));
						$appraisal_letter_temp = trim($this->input->post("spap_app_letter_temp_id"));
						$to_date_letter = trim($this->input->post("spap_app_letter_date"));
						$appraisal_spap_applicable_date = trim($this->input->post("spap_applicable_date"));
						$appraisal_update_id = $id;
						$appraisal_letter_response = $this->appraisal_letter_generate($uacc_id, $appraisal_letter_temp, $appraisal_spap_applicable_date, $insert_id, $appraisal_update_id, $to_date_letter);
						$appraisal_letter_success = $appraisal_letter_response['is_success'];
						$appraisal_letter_message = $appraisal_letter_response['message'];
						if($appraisal_letter_success){
							$this->auth->set_status_message($appraisal_letter_message);
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->performance_appraisal_m->cnt["url"]);
						}
						//$this->session->set_flashdata($this->auth->get_messages_array());
						//redirect($this->performance_appraisal_m->cnt["url"]);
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

		$tds_data = $this->performance_appraisal_m->index($id);
		$output_data["update_data"] = $tds_data[0];

		$output_data['appraisal_data'] = $this->performance_appraisal_m->get_user_all_appraisal($spap_uacc_id);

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

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/performance_appraisal/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->performance_appraisal_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->performance_appraisal_m->is_exits($id)) {
					if ($this->performance_appraisal_m->delete($id)) {
						$message = ucfirst($this->performance_appraisal_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->performance_appraisal_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->performance_appraisal_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->performance_appraisal_m->is_exits($id)) {
					/*$a = $this->performance_appraisal_m->delete($id);
						echo '<pre>';
					*/
					if ($this->performance_appraisal_m->delete($id)) {
						$message = ucfirst($this->performance_appraisal_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->performance_appraisal_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->performance_appraisal_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->performance_appraisal_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function get_user_salary($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($id) && !is_null($id)) {
				$modal_data = $this->performance_appraisal_m->get_user_salary($id);
				if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
					$return_data = $modal_data;
					$is_success = TRUE;
				} else {
					$message = "Assets attribute not found";
				}

			$return_data['appraisal_data'] = $this->performance_appraisal_m->get_user_all_appraisal($id);
				/*if (isset($appraisal_data) && !empty($appraisal_data) && count($appraisal_data) > 0) {
					$appraisal_return_data = $appraisal_data;
					$is_success = TRUE;
				} else {
					$message = "Appraisal attribute not found";
				}*/

			} else {
				$message = "Something went to wrong";
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/*For Every month get current month before data and update salary*/
	public function cron_month(){
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$cron_data = $this->performance_appraisal_m->cron_month();

				if($cron_data){
					echo "Success";exit;
				}else{
					echo "No any Performance appraisal for current month";exit;
				}
		}
	}

	//Generate Appraisal letter
	public function appraisal_letter_generate($uacc_id, $letter_template, $appraisal_spap_applicable_date, $insert_id = NULL, $appraisal_update_id = NULL, $to_date_letter = NULL){
		$cnt = $this->performance_appraisal_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_2_2";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->performance_appraisal_m->current_user['uacc_id'];
		$message = NULL;
		$is_success = FALSE;
		$output_data = array();
		$upload = TRUE;
		$upload_image = TRUE;
		$letter_front_end_text = "Appraisal letter";
		$display_status_msg = ($insert_id) ? "inserted" : "updated";
		$pdf_para = "appraisal-letter";
		$pdf_letterhead_para = "appraisal-letter-l";
		$user_letter_id = NULL;
		$letter_current_date = date("Y-m-d");
		if(isset($to_date_letter) && !empty($to_date_letter)){
			$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
		}

		//create applicable date to pdf parameter
		if($appraisal_spap_applicable_date){
			$ex_date = explode("/",$appraisal_spap_applicable_date);
			$pdf_para = $pdf_para. "-". $ex_date[1].$ex_date[0];
			$pdf_letterhead_para = $pdf_letterhead_para. "-". $ex_date[1].$ex_date[0];
		}

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->appraisal_letter_key;
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");

				//if letter update request then
				if($appraisal_update_id){
					$get_appraisal_letter_data = get_appraisal_letter_data($appraisal_update_id);
					if($get_appraisal_letter_data){
						$user_letter_id = $get_appraisal_letter_data->spap_app_letter_id;
						$user_letterhead_id = $get_appraisal_letter_data->spap_app_letterhead_id;
						$del_letter_name = $get_appraisal_letter_data->letter_name;
						$del_letter_head_name = $get_appraisal_letter_data->letter_head_name;
					}
				}

				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, $user_letter_id, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];

					//if appraisal update then remove s3 file 
					if($appraisal_update_id){
						if($get_appraisal_letter_data){
							$del_letter_s3_file = $folder_name.$del_letter_name;
							$del_letter_head_s3_file = $folder_name.$del_letter_head_name;
							$remove_letter_file = $this->s3_upload->delete_s3_file($del_letter_s3_file);
							$remove_letter_head_file = $this->s3_upload->delete_s3_file($del_letter_head_s3_file);
						}
					}
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$letter_front_end_text = $get_letter_type_details->front_end_text;

									//For update Appraisal Letter head
									if($appraisal_update_id){
										$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, NULL, $user_letter_id);
										$get_user_letterhead_data = get_user_letters_data($user_letter_type_key, NULL, NULL, $user_letterhead_id);
										
										if($get_user_letter_data){
											$update_letter_data = array(
												"doc_name" => $s3_file,
												"letter_temp_id" => $letter_template,
												"letter_current_date" => $letter_current_date,
												"updated_by" => $current_user_id,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
										}

										if($get_user_letterhead_data){
											$update_letterhead_data = array(
												"doc_name" => $letter_head_s3_file,
												"letter_temp_id" => $letter_template,
												"letter_current_date" => $letter_current_date,
												"updated_by" => $current_user_id,
												"updated_date" => date("Y-m-d H:i:s"),
											);
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letterhead_data);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = $this->performance_appraisal_m->cnt["short_title"] ." has been ". $display_status_msg." and " . $letter_front_end_text." generated successfully";
										}else{
											$message = "Error while update ".$letter_front_end_text." details";
										}
									}

									//Insert Appraisal Letter
									if($insert_id){
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);

										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter_id = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letterhead_id = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letterhead_id){
											$update_appraisal_data = array(
												"spap_app_letter_id" => $insert_user_letter_id,
												"spap_app_letterhead_id" => $insert_user_letterhead_id,
												"spap_updated_by" => $current_user_id,
												"spap_updated_by" => date("Y-m-d H:i:s"),
											);

											$this->db->where("spap_id", $insert_id);
		    								$this->db->update('salary_performance_appraisal', $update_appraisal_data);
											$is_success = TRUE;
											$message = $letter_front_end_text." letter generated successfully";
										}else{
											$message = "Error while insert ".$letter_front_end_text." details";
										}
									}									
								}else{
									$message = $this->auth->set_error_message($letter_front_end_text." letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message($letter_front_end_text." letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message($letter_front_end_text." head PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

}