<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Tds extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("tds_m");
		if (!($this->auth->is_privileged($this->tds_m->cnt["privilege_key"], $this->tds_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->tds_m->index();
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
		$data['main_content'] = "tds_management/index";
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

	public function financial_year_exists($year, $param) {

		$param = explode(',', $param);
		$tds_uacc_id = $param[0];
		if (count($param) > 1) {
			$id = $param[1];
		}
		$this->db->from('user_tds_info');
		$this->db->where("tds_financial_year", $year);
		$this->db->where("tds_uacc_id", $tds_uacc_id);
		if (isset($id) && !is_null($id)) {
			$this->db->where("tds_id <>", $id);
		}
		$this->db->where("tds_is_active", TRUE);
		if ($this->db->count_all_results() > 0) {
			$this->form_validation->set_message('financial_year_exists', "TDS Information already exist for this financial year.");
			return false;
		}
		return true;

	}

	public function post() {
		$cnt = $this->tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();

			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$user_id = $this->current_user["uacc_id"];
				if ($is_admin) {
					$user_id = $this->input->post("tds_uacc_id");
				}
				$validation_rules = array(
					array('field' => 'tds_financial_year', 'label' => 'financial year', 'rules' => 'trim|required|numeric|callback_financial_year_exists[' . $user_id . ']'),
					array('field' => 'tds_section1_80C', 'label' => 'section 80C', 'rules' => 'trim|numeric|greater_than_equal_to[0]'),
					array('field' => 'tds_section2_80ccc', 'label' => 'section 80CCC', 'rules' => 'trim|numeric|greater_than_equal_to[0]'),
					array('field' => 'tds_section3_80d', 'label' => 'section 80D', 'rules' => 'trim|numeric|greater_than_equal_to[0]'),
					array('field' => 'tds_section4_hlp', 'label' => 'home loan premium', 'rules' => 'trim|numeric|greater_than_equal_to[0]'),
					array('field' => 'tds_section5_hli', 'label' => 'home loan interest', 'rules' => 'trim|numeric|greater_than_equal_to[0]'),
					array('field' => 'tds_section6_other', 'label' => 'other', 'rules' => 'trim'),
				);
				if ($is_admin) {
					$validation_rules += array('field' => 'tds_uacc_id', 'label' => 'user', 'rules' => 'trim|required|numeric');
				}
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->tds_m->post()) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->tds_m->cnt["url"]);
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

		$output_data['tds_financial_year'] = $this->tds_m->tds_financial_year();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "tds_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->tds_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_1_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();

			if (!$this->tds_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->tds_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->tds_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$user_id = $this->current_user["uacc_id"];
				if ($is_admin) {
					$user_id = $this->input->post("tds_uacc_id");
				}
				$validation_rules = array(
					array('field' => 'tds_financial_year', 'label' => 'financial year', 'rules' => 'trim|required|numeric|callback_financial_year_exists[' . $user_id . ',' . $id . ']'),
					array('field' => 'tds_section1_80C', 'label' => 'section 80C', 'rules' => 'trim|numeric'),
					array('field' => 'tds_section2_80ccc', 'label' => 'section 80CCC', 'rules' => 'trim|numeric'),
					array('field' => 'tds_section3_80d', 'label' => 'section 80D', 'rules' => 'trim|numeric'),
					array('field' => 'tds_section4_hlp', 'label' => 'home loan premium', 'rules' => 'trim|numeric'),
					array('field' => 'tds_section5_hli', 'label' => 'home loan interest', 'rules' => 'trim|numeric'),
					array('field' => 'tds_section6_other', 'label' => 'other', 'rules' => 'trim'),
				);
				if ($is_admin) {
					$validation_rules += array('field' => 'tds_uacc_id', 'label' => 'user', 'rules' => 'trim|required|numeric');
				}
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->tds_m->put($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "tds/");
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

		$tds_data = $this->tds_m->index($id);
		$output_data["update_data"] = $tds_data[0];
		$output_data['tds_financial_year'] = $this->tds_m->tds_financial_year();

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
		$data['main_content'] = "tds_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->tds_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->tds_m->cnt,
			"childs" => $this->tds_m->child,
		);
		$child = $this->tds_m->child["cnt_11_1_4"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->tds_m->is_exits($id)) {
					if ($this->tds_m->delete($id)) {
						$message = ucfirst($this->tds_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->tds_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->tds_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->tds_m->is_exits($id)) {
					if ($this->tds_m->delete($id)) {
						$message = ucfirst($this->tds_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->tds_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->tds_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->tds_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
