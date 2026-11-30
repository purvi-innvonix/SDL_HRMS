<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';
class Opening extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("opening_m");

		if (!($this->auth->is_privileged($this->opening_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->opening_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->opening_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["career_list"] = $this->opening_m->get_all_career();

		$this->load->vars("active_menu_key", "cnt_11_4_1");
		$data['output_data'] = $output_data;
		$data['main_content'] = "career/index";
		$data['page_title'] = ucwords($this->opening_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function post() {
		if ($this->auth->is_privileged($this->opening_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {

			$output_data = array();
			$cnt = $this->opening_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_11_4_2";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["post_career"])) {
					$validation_rules = array(
						array('field' => 'car_name', 'label' => 'Opening Name', 'rules' => 'trim|required'),
						array('field' => 'car_desc', 'label' => 'Opening Description', 'rules' => 'trim|required'),
						array('field' => 'no_of_opening', 'label' => 'No. Of Opening', 'rules' => 'trim|required|is_natural'));
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->opening_m->post()) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->opening_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->opening_m->cnt["url"]);
				}
			}

			$this->load->vars("active_menu_key", "cnt_11_4_2");
			$data['output_data'] = $output_data;
			$data['main_content'] = "career/post";
			$data['page_title'] = "Add " . ucwords($this->opening_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function put($id = NULL) {
		if ($this->auth->is_privileged($this->opening_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$output_data = array();
			$cnt = $this->opening_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_11_4_3";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->opening_m->is_career_exits($id)) {
					$this->auth->set_error_message("Request career has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->opening_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request career has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->opening_m->cnt["url"]);
			}
			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["put_career"])) {
					$validation_rules = array(
						array('field' => 'car_name', 'label' => 'Opening Name', 'rules' => 'trim|required'),
						array('field' => 'car_desc', 'label' => 'Opening Description', 'rules' => 'trim|required'),
						array('field' => 'no_of_opening', 'label' => 'No. Of Opening', 'rules' => 'trim|required|is_natural'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->opening_m->put_career($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->opening_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->opening_m->cnt["url"]);
				}
			}
			$career_list = $this->opening_m->get_career_profile($id);

			$output_data["update_data"] = $career_list;
			$this->load->vars("active_menu_key", "cnt_11_4_3");

			$data['output_data'] = $output_data;
			$data['main_content'] = "career/post";
			$data['page_title'] = "Update " . ucwords($this->opening_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function delete($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->opening_m->cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->opening_m->is_career_exits($id)) {
						$message = "Opening has been not found";
					}
					if ($this->opening_m->delete_career($id)) {
						$message = "Opening has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removing Opening";
					}
				} else {
					$message = "Opening has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->opening_m->is_career_exits($id)) {
						$message = "Opening has been not found";
						$this->auth->set_error_message($message);
					}
					$this->opening_m->delete_career($id);
				} else {
					$message = "Opening has been not found";
					$this->auth->set_error_message($message);
				}
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->opening_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
