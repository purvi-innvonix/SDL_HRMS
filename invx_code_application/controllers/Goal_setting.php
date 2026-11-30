<?php
// Created By: Chetan Kukadiya
// Date: 17-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Goal_setting extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("goal_setting_m");
		if (!($this->auth->is_privileged($this->goal_setting_m->cnt["privilege_key"], $this->goal_setting_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->ids = $this->get_recursion_user_list(true);
	}

	// for KRA sheet
	public function index() {
		$output_data = array();
		$cnt = $this->goal_setting_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_4_1";
		$cnt_key2 = "cnt_20_4_2";
		$cnt_key3 = "cnt_20_4_3";
		$child = $cnt_child[$cnt_key];
		$child2 = $cnt_child[$cnt_key2];
		$child3 = $cnt_child[$cnt_key3];
		$message = NULL;
		$is_success = FALSE;
		$user_account = array($this->goal_setting_m->current_user["uacc_id"]);
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
				$output_data["get_list"] = $this->goal_setting_m->index(null, NULL);
			} else if ($this->auth->is_privileged($child2["privilege_key"], $child2["privilege_require"])) {
				$output_data["get_list"] = $this->goal_setting_m->index(null, $this->ids);
			} else {
				$output_data["get_list"] = $this->goal_setting_m->index(null, $user_account);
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
		$data['main_content'] = "goal/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->goal_setting_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$output_data = array();
		$cnt = $this->goal_setting_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_4_2";
		$child = $cnt_child[$cnt_key];
		$cnt_key3 = "cnt_20_4_3";
		$child3 = $cnt_child[$cnt_key3];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_account = $this->goal_setting_m->current_user["uacc_id"];
		$valid_quater_month = $this->config->item('goal_setting_valid_month');
		$valid_date = $this->config->item('goal_setting_valid_date');

		if ($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
			$output_data['users'] = $this->get_recursion_user_list(false, true);
		} else {
			$output_data['users'] = $this->get_recursion_user_list();
		}
		$key = array_search($user_account, array_column($output_data['users'], 'uacc_id'));

		if ($key !== FALSE) {
			unset($output_data['users'][$key]);
		}

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'uacc_id', 'label' => 'user', 'rules' => 'trim|required|integer'),
						array('field' => 'goal_description', 'label' => 'user', 'rules' => 'trim|required'),
						array('field' => 'quater', 'label' => 'user', 'rules' => 'trim|required|integer'),
						array('field' => 'goal_year', 'label' => 'year', 'rules' => 'trim|required|callback_check_quater_exist[' . $_POST['uacc_id'] . ',' . $_POST['quater'] . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->goal_setting_m->post()) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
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
		$data['main_content'] = "goal/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->goal_setting_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function check_quater_exist($year, $uacc_id) {
		$param = preg_split('/,/', $uacc_id);
		$uacc_id = $param[0];
		$quater = $param[1];
		$goal_setting_id = NULL;
		if (count($param) > 2) {
			$goal_setting_id = $param[2];
		}

		$current_year = date('Y');
		if ($year >= $current_year) {
			$this->db->select('goal_year');
			$this->db->where('is_delete', FALSE);
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('quater', $quater);
			$this->db->where('goal_year', $year);
			if (isset($goal_setting_id) && !empty($goal_setting_id)) {
				$this->db->where('goal_setting_id !=', $goal_setting_id);
			}
			$this->db->from('goal_setting');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('check_quater_exist', 'Already setting goal for this quater');
				return False;
			}
			return True;
		} else {
			$this->form_validation->set_message('check_quater_exist', 'Year should be greater then or equal to current year.');
			return False;
		}
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->goal_setting_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_4_2";
		$child = $cnt_child[$cnt_key];
		$cnt_key3 = "cnt_20_4_3";
		$child3 = $cnt_child[$cnt_key3];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$valid_quater_month = $this->config->item('goal_setting_valid_month');
		$valid_date = $this->config->item('goal_setting_valid_date');

		if ($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
			$output_data['users'] = $this->get_recursion_user_list(false, true);
		} else {
			$output_data['users'] = $this->get_recursion_user_list();
		}

		//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]))
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'uacc_id', 'label' => 'user', 'rules' => 'trim|required|integer'),
						array('field' => 'goal_description', 'label' => 'description', 'rules' => 'trim|required|max_length[1500]'),
						array('field' => 'quater', 'label' => 'quater', 'rules' => 'trim|required|integer'),
						array('field' => 'goal_year', 'label' => 'year', 'rules' => 'trim|required|callback_check_quater_exist[' . $_POST['uacc_id'] . ',' . $_POST['quater'] . ',' . $id . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->goal_setting_m->put($id)) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}
			if (isset($id) && !empty($id)) {
				$output_data["update_data"] = $this->goal_setting_m->index($id);
				if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
					$output_data["update_data"] = $output_data["update_data"][0];
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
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
		$data['main_content'] = "goal/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->goal_setting_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->goal_setting_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_4_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->goal_setting_m->delete($id)) {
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
}