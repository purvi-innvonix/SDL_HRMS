<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Performance_allowance extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("salary/performance_allowance_m");
		if (!($this->auth->is_privileged($this->performance_allowance_m->cnt["privilege_key"], $this->performance_allowance_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->performance_allowance_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_3_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if (isset($_GET) && !empty($_GET)) {
			$app_year = (isset($_GET['bonus_year'])) ? $_GET['bonus_year'] : '';
			$bonus_year = str_replace(' ', '', $app_year);
		} else {
			$current_year = date('Y');
			$bonus_year = str_replace(' ', '', $current_year);
		}

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->performance_allowance_m->index(NULL, NULL, NULL, NULL, NULL, $bonus_year);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		//in year dropdown list display year
		$preference_setting = get_preference_setting();
		$performance_year_limit = $preference_setting['performance_year_limit'];
		$start_year = date('Y', strtotime('-' . $performance_year_limit . ' year', strtotime(date("Y"))));
		//$end_year = date('Y', strtotime('+' . $performance_year_limit . ' year', strtotime(date("Y"))));
		$quarter_array = array_combine(range(date("Y"), $start_year), range(date("Y"), $start_year));
		//$quarter_array2 = array_combine(range(date("Y"), $end_year), range(date("Y"), $end_year));
		//$quarter_array = array_unique(array_merge($quarter_array2, $quarter_array));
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
		$output_data["bonus_year"] = $bonus_year;
		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/performance_allowance/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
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

	//callback validation to check due date is between project start and end date.
	public function checkrange() {
		$spal_uacc_id = trim($this->input->post("spal_uacc_id"));
		$spal_applicable_date = trim($this->input->post("spal_applicable_date"));
		$get_user_active_list = array();
		$get_user_active_list = get_user_active_list($spal_uacc_id);
		$user_join_date = $get_user_active_list[0]['uacc_ext_join_date']; 
		
		$var = '01/'.$spal_applicable_date;
		$date1 = str_replace('/', '-', $var);

		$per_allow_dt = date("d-m-Y", strtotime($date1));
		$uacc_join_dt =  date("d-m-Y", strtotime($user_join_date));

		if((strtotime($per_allow_dt) >= strtotime($uacc_join_dt)) ){
			return TRUE;
		} else {
			$this->form_validation->set_message('checkrange',"Perfomance allowance date is not valid of this user");
			return FALSE; 
		}
	}


	public function post() {
		$cnt = $this->performance_allowance_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($_POST) & !empty($_POST)) {

				$validation_rules = array(
					array('field' => 'spal_uacc_id', 'label' => 'user account', 'rules' => 'trim|required'),
					array('field' => 'spal_applicable_date', 'label' => 'apply date', 'rules' => 'trim|required|callback_date_month_year_check'),
					array('field' => 'spal_old_salary', 'label' => 'current ctc', 'rules' => 'trim|required|numeric'),
					array('field' => 'spal_increment_amount', 'label' => 'bonus amount', 'rules' => 'trim|numeric'),
					array('field' => 'spal_reason', 'label' => 'bonus reason', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if($this->checkrange()){ //check performance added between join date 
						if ($this->performance_allowance_m->post()) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->performance_allowance_m->cnt["url"]);
						}
					}else{
						$this->auth->set_error_message("Perfomance allowance date is not valid of this user");
						$is_register_error = true;
					}
				} else {
					$this->auth->set_error_message("Please correct the form error");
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
		$data['main_content'] = "salary_management/performance_allowance/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->performance_allowance_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL, $spal_uacc_id = NULL) {
		$cnt = $this->performance_allowance_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->performance_allowance_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->performance_allowance_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'spal_uacc_id', 'label' => 'user account', 'rules' => 'trim|required'),
					array('field' => 'spal_applicable_date', 'label' => 'apply date', 'rules' => 'trim|required|callback_date_month_year_check'),
					array('field' => 'spal_old_salary', 'label' => 'current ctc', 'rules' => 'trim|required|numeric'),
					array('field' => 'spal_increment_amount', 'label' => 'bonus amount', 'rules' => 'trim|numeric|greater_than[0]'),
					array('field' => 'spal_reason', 'label' => 'bonus reason', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if($this->checkrange()){ //check performance added between join date
						if ($this->performance_allowance_m->put($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->performance_allowance_m->cnt["url"]);
						}
					}else{
						$this->auth->set_error_message("Perfomance allowance date is not valid of this user");
						$is_register_error = true;
					}
				} else {
					$this->auth->set_error_message("Please correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$tds_data = $this->performance_allowance_m->index($id);
		$output_data["update_data"] = $tds_data[0];

	$output_data['user_allowance_data'] = $this->performance_allowance_m->get_user_all_appraisal($spal_uacc_id);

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
		$data['main_content'] = "salary_management/performance_allowance/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->performance_allowance_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->performance_allowance_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_3_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->performance_allowance_m->is_exits($id)) {
					if ($this->performance_allowance_m->delete($id)) {
						$message = ucfirst($this->performance_allowance_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->performance_allowance_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->performance_allowance_m->is_exits($id)) {
					if ($this->performance_allowance_m->delete($id)) {
						$message = ucfirst($this->performance_allowance_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->performance_allowance_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->performance_allowance_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->performance_allowance_m->cnt["url"]);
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
				$modal_data = $this->performance_allowance_m->get_user_salary($id);
				if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
					$return_data = $modal_data;
					$is_success = TRUE;
				} else {
					$message = "Assets attribute not found";
				}
			} else {
				$message = "Something went to wrong";
			}

			$return_data['appraisal_data'] = $this->performance_allowance_m->get_user_all_appraisal($id);

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}
