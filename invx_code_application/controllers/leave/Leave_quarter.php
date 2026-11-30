<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Leave_quarter extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("leave/leave_quarter_m");
		if (!($this->auth->is_privileged($this->leave_quarter_m->cnt["privilege_key"], $this->leave_quarter_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->leave_quarter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_2_1";
		$child = $cnt_child[$cnt_key];
		$child2 = $cnt_child["cnt_15_2_3"];
		$message = NULL;
		$is_success = FALSE;
		$show_quarter = '';

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			$output_data["get_list"] = $this->leave_quarter_m->index();
			$preference_setting = get_preference_setting();
			$quarter_year_limit = $preference_setting['quarter_year_limit'];

			$start_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));

			$count = 0;
			$temp = 0;
			$quarter_list = array();
			$quarter_temp = array();
			$current_year = date('Y');
			if(in_array(date('m'), [1,2,3])){
				$current_year = $current_year - 1;
			}
			$quarter_array = array_combine(range($current_year, $start_quarter), range($current_year, $start_quarter));

			foreach ($quarter_array as $key => $value) {
				$quarter_temp[$count] = $value;
				$count++;
			}

			foreach ($quarter_temp as $key => $value) {
				$quarter_list[$temp] = $value . ' - ' . ($value + 1);
				$temp++;
			}

			if (isset($_GET) && !empty($_GET)) {
				$quarter = (isset($_GET['quarter'])) ? $_GET['quarter'] : '';
				$show_quarter = str_replace(' ', '', $quarter);
			} else {
				$show_quarter = str_replace(' ', '', $quarter_list[0]);
			}

			$output_data["quarter_list"] = $quarter_list;
			$output_data["show_quarter"] = $show_quarter;

			// echo '<pre>';
			// print_r($output_data["quarter_data"]);
			// exit;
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
		$data['main_content'] = "leave/leave_quarter/index";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$output_data = array();
		$cnt = $this->leave_quarter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'req_year', 'label' => 'year', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {

					$req_year_temp = explode(" - ", $this->input->post("req_year", true));
					$req_year = $req_year_temp[0];

					$year_dt = new DateTime("01-01-" . $req_year);
					$current_year_dt = new DateTime();
					//if ($year_dt->format("Y") >= $current_year_dt->format("Y")) {
					if ($this->leave_quarter_m->post()) {
						$this->auth->set_status_message(ucfirst($child['short_title'] . " has been created"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($cnt["url"]);
					} else {
						$this->auth->set_error_message("Error has been occur in leave quarter creation");
					}
					// } else {
					// 	$this->auth->set_error_message("Please select year greater then current year");
					// }
				} else {
					$this->auth->set_error_message(validation_errors(" ", " "));
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$preference_setting = get_preference_setting();
		$quarter_year_limit = $preference_setting['quarter_year_limit'];

		$start_quarter = date('Y', strtotime('+' . $quarter_year_limit . ' year', strtotime(date("Y"))));
		$past_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));

		$count = 0;
		$temp = 0;

		$quarter_list = array();
		$quarter_temp = array();
		$quarter_array = array_combine(range(date("Y"), $start_quarter), range(date("Y"), $start_quarter));
		$quarter_array2 = array_combine(range(date("Y"), $past_quarter), range(date("Y"), $past_quarter));
		$quarter = array_unique(array_merge($quarter_array2, $quarter_array));
		rsort($quarter);

		// echo "<pre>";
		// print_r($quarter_array);
		// print_r($quarter_array2);
		// print_r($quarter);
		// exit;

		foreach ($quarter as $key => $value) {
			$quarter_temp[$count] = $value;
			$count++;
		}

		foreach ($quarter_temp as $key => $value) {
			$quarter_list[$temp] = $value . ' - ' . ($value + 1);
			$temp++;
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
		));

		$output_data["quarter_list"] = $quarter_list;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_quarter/post";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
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

	public function date_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid year');
		if (checkdate("1", "1", $val)) {
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('year_check', 'The {field} field contain invalid date');

		if (checkdate(1, 1, $val)) {
			$return_value = TRUE;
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
	public function put() {
		$cnt = $this->leave_quarter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_valid_input = false;
			$req_quarter_title = $this->input->get("quarter_title", TRUE);
			$req_uacc_id = $this->input->get("uacc_id", TRUE);
			$app_settings_8 = $this->config->item("app_settings_8");

			if ((isset($req_quarter_title) && !empty($req_quarter_title)) &&
				(isset($req_uacc_id) && !empty($req_uacc_id))
			) {
				$req_quarter_title = explode("-", $req_quarter_title);
				if (count($req_quarter_title) == 2) {
					if ((checkdate(1, 1, $req_quarter_title[0])) && (checkdate(1, 1, $req_quarter_title[1]))) {
						$match_count = 0;

						foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
							switch (intval($app_s8_value["DB_KEY"])) {
							case 1:
							case 2:
							case 3:
								$where = array(
									"t1.leaq_uacc_fk" => $req_uacc_id,
									"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
									"t1.leaq_year" => $req_quarter_title[0],
								);
								$this->db->from('leave_quarter t1');
								$this->db->where($where);
								if ($this->db->count_all_results() > 0) {
									$match_count += 1;
								}
								break;
							case 4:
								$where = array(
									"t1.leaq_uacc_fk" => $req_uacc_id,
									"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
									"t1.leaq_year" => $req_quarter_title[1],
								);
								$this->db->from('leave_quarter t1');
								$this->db->where($where);
								if ($this->db->count_all_results() > 0) {
									$match_count += 1;
								}
								break;
							}
						}
						if ($match_count == 4) {
							$is_valid_input = TRUE;
						}
					}
				}
			}

			if (!$is_valid_input) {
				$this->auth->set_error_message("Request " . $this->leave_quarter_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}

			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array();
				array_push($validation_rules, array('field' => "leaq_sick_leave", 'label' => "quarter year sick leave", 'rules' => 'trim|required|numeric|greater_than_equal_to[0]'));
				array_push($validation_rules, array('field' => "leaq_sick_apply_date", 'label' => "sick leave apply date", 'rules' => 'trim|required|callback_date_month_year_check'));
				foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
					foreach ($app_s8_value["quarter_list"] as $quarter_key => $quarter_value) {
						$input_quarter_key = strval($app_s8_value["DB_KEY"] . "_" . $quarter_value);
						$input_quarter_dt = DateTime::createFromFormat("d/m/Y", "01/" . $quarter_value . "/" . date('Y'));
						$temp_array = array('field' => $input_quarter_key, 'label' => $input_quarter_dt->format("F Y"), 'rules' => 'trim|required|numeric|greater_than_equal_to[0]');
						array_push($validation_rules, $temp_array);
					}
					array_push($validation_rules, array('field' => strval($app_s8_value["DB_KEY"] . "_leaq_max_leave"), 'label' => "available leave", 'rules' => 'trim|required|numeric|greater_than_equal_to[0]'));
					array_push($validation_rules, array('field' => strval($app_s8_value["DB_KEY"] . "_leaq_used_leave"), 'label' => "total used leave", 'rules' => 'trim|required|numeric|greater_than_equal_to[0]'));
				}

				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->leave_quarter_m->put()) {
						$this->auth->set_status_message(ucfirst($child['short_title'] . " has been updated"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->leave_quarter_m->cnt["url"]);
					} else {
						//$this->auth->set_error_message(ucfirst("something went to wrong"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->leave_quarter_m->cnt["url"]);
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

		$update_data = $this->leave_quarter_m->update_data();
		$output_data["update_data"] = $update_data;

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
		$data['main_content'] = "leave/leave_quarter/put";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_quarter_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

}
