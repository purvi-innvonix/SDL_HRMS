<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Working_day extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("leave/working_day_m");
		if (!($this->auth->is_privileged($this->working_day_m->cnt["privilege_key"], $this->working_day_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->working_day_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->working_day_m->index();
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
		$data['main_content'] = "leave/working_day/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('-', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function check_date_exists($date, $id = NULL) {
		$date = DateTime::createFromFormat('d-m-Y', $date);
		if ($date > date('d-m-Y')) {
			$this->form_validation->set_message('check_date_exists', 'Working date should be greater than current date.');
			//return false;
		}
		//$first = intval(date('d', strtotime("first sat of " . $date->format("F") . " " . $date->format("Y"))));
		//$third = intval(date('d', strtotime("third sat of " . $date->format("F") . " " . $date->format("Y"))));

		/**All satruday off expect last saturday of month start code*/
		$first = intval(date('d', strtotime("first sat of " . $date->format("F") . " " . $date->format("Y"))));
		$second = intval(date('d', strtotime("second sat of " . $date->format("F") . " " . $date->format("Y"))));
		$third = intval(date('d', strtotime("third sat of " . $date->format("F") . " " . $date->format("Y"))));
		$fourth = intval(date('d', strtotime("fourth sat of " . $date->format("F") . " " . $date->format("Y"))));
		$fifth = intval(date('d', strtotime("fifth sat of " . $date->format("F") . " " . $date->format("Y"))));
		/**End code*/
		
		/**count saturday of month */
		$selected_month = $date->format("m");
		$selected_year = $date->format("Y");
		$count_month_saturday = total_saturdays_month($selected_month, $selected_year);
		/**End code */

		/**Make condition for first, second and third saturday. If fifth saturday found then also use fourth saturday */
		if (intval($date->format('w')) === intval(0) || (intval($date->format('w')) === intval(6) && ((intval($date->format('d')) === $first) || (intval($date->format('d')) === $second)) || (intval($date->format('d')) === $third ) || ( $count_month_saturday == 5 && (intval($date->format('d')) === $fourth)  )  )) {

			/**Start code for check date is already exist in holiday list */
			$this->db->where('t5.hldm_is_active', TRUE);
			$this->db->where('t5.hldm_date', $date->format("Y-m-d"));
			$this->db->from('holiday_master t5');
			if ($this->db->count_all_results() > 0) {
				$this->form_validation->set_message('check_date_exists', 'This working date already exist in holiday');
				return false;
			}
			/**End code */


			$this->db->where('wd_date', $date->format("Y-m-d"));
			if (isset($id) && !is_null($id)) {
				$this->db->where_not_in('wd_id', $id);
			}
			$this->db->from('working_day_master');
			if ($this->db->count_all_results() > 0) {
				$this->form_validation->set_message('check_date_exists', 'This working date already exist');
				return false;
			} else {
				$list = $this->config->item("app_settings_7");
				$approve_key = array_search("status_approve", array_column($list, 'dev_key'));
				$this->db->select($sql_select);
				$this->db->from('leave_master');
				$this->db->group_start();
				$this->db->where('leav_start_date <= ', $date->format("Y-m-d"));
				$this->db->where('leav_end_date >= ', $date->format("Y-m-d"));
				$this->db->group_end();
				$this->db->where("leav_status", $list[$approve_key]['key']);
				$this->db->where('leav_is_delete', FALSE);
				if ($this->db->count_all_results() > 0) {
					$this->form_validation->set_message('check_date_exists', 'Leave already exists for this date, please change status as reject');
					return false;
				} else {

					return true;
				}
			}
		} else {
			$this->form_validation->set_message('check_date_exists', "Can't add working day as working date");
			return false;
		}
	}

	public function post() {
		$cnt = $this->working_day_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_5_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'wd_date', 'label' => 'working date', 'rules' => 'trim|required|callback_date_check|callback_check_date_exists'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->working_day_m->post()) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->working_day_m->cnt["url"]);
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

		// get all holidays
		$holidays = get_holiday_list();
		$output_data['holidays'] = $holidays;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/working_day/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->working_day_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->working_day_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->working_day_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->working_day_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->working_day_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'wd_date', 'label' => 'working date', 'rules' => 'trim|required|callback_date_check|callback_check_date_exists[' . $id . ']'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->working_day_m->put($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->working_day_m->cnt["url"]);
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

		$updata_data = $this->working_day_m->index($id);
		$output_data["update_data"] = $updata_data[0];

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
		));

		// get all holidays
		$holidays = get_holiday_list();
		$output_data['holidays'] = $holidays;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/working_day/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->working_day_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->working_day_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_5_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->working_day_m->is_exits($id)) {
					if ($this->working_day_m->delete($id)) {
						$message = ucfirst($this->working_day_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->working_day_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->working_day_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->working_day_m->is_exits($id)) {
					if ($this->working_day_m->delete($id)) {
						$message = ucfirst($this->working_day_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->working_day_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->working_day_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->working_day_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
