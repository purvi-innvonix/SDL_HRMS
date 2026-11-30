<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Letter extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("letter_m");
		if (!($this->auth->is_privileged($this->letter_m->cnt["privilege_key"], $this->letter_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->load->helper("assets");
		$this->load->model("administrative/letter_template_m");
	}

	public function index() {
		$cnt = $this->letter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_5_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->letter_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["letter_template_list"] = $this->letter_template_m->index();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "letter_management/index";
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

	public function date_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid year');
		if (checkdate("1", "1", $val)) {
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function post($id = NULL) {
		$cnt = $this->letter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_5_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		$assets_key = ((isset($this->letter_m->cnt["assets_key"]) && !empty($this->letter_m->cnt["assets_key"])) ? $this->letter_m->cnt["assets_key"] : NULL);
		$is_assets_available = FALSE;
		$assets_list = $attribute_list = array();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			if (isset($id) && !empty($id)) {
				$letter_template = $this->letter_template_m->index($id);
				if (isset($letter_template) && !empty($letter_template)) {
					$letter_template = $letter_template[0];
					$output_data["letter_template_data"] = $letter_template;
					$assets_list = assets_index($letter_template["letr_asst_id"], $assets_key);
					if (isset($assets_list) && !empty($assets_list)) {
						$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
						$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
						if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
							$is_assets_available = TRUE;
						}
					}
				}
			}

			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'letm_letr_id', 'label' => 'letter type', 'rules' => 'trim|required'),
					array('field' => 'letm_title', 'label' => 'letter title', 'rules' => 'trim|required'),
					array('field' => 'letm_uacc_id', 'label' => 'user account', 'rules' => 'trim'),
				);
				if ($is_assets_available && isset($attribute_list) && !empty($attribute_list)) {
					foreach ($attribute_list as $attr_key => $attr_value) {
						$field = strval($attr_value["aatb_id"]);
						$label = strval($attr_value["aatb_title"]);
						$rules = strval("trim");
						array_push($validation_rules, array('field' => $field, 'label' => $label, 'rules' => $rules));
					}
				}
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$modal_data = array(
						"assets_list" => $assets_list,
						"attribute_list" => $attribute_list,
						"is_assets_available" => $is_assets_available,
						"letter_template" => $letter_template,
					);
					if ($this->letter_m->post($modal_data)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->letter_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$output_data["letter_template_list"] = $this->letter_template_m->index();
		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "letter_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->letter_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->letter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_5_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$assets_key = ((isset($this->letter_m->cnt["assets_key"]) && !empty($this->letter_m->cnt["assets_key"])) ? $this->letter_m->cnt["assets_key"] : NULL);
		$is_assets_available = FALSE;
		$assets_list = $attribute_list = array();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			if (!$this->letter_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->letter_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->letter_m->cnt["url"]);
			}

			$tds_data = $this->letter_m->index($id);
			$output_data["update_data"] = $tds_data[0];

			$letter_template = $this->letter_template_m->index($tds_data[0]["letm_letr_id"]);
			if (isset($letter_template) && !empty($letter_template)) {
				$letter_template = $letter_template[0];
				$output_data["letter_template_data"] = $letter_template;
				$assets_list = assets_index($letter_template["letr_asst_id"], $assets_key);
				if (isset($assets_list) && !empty($assets_list)) {
					$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
					$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
					if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
						$is_assets_available = TRUE;
					}
				}
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'letm_title', 'label' => 'letter title', 'rules' => 'trim|required'),
					array('field' => 'letm_uacc_id', 'label' => 'user account', 'rules' => 'trim'),
				);
				if ($is_assets_available && isset($attribute_list) && !empty($attribute_list)) {
					foreach ($attribute_list as $attr_key => $attr_value) {
						$field = strval($attr_value["aatb_id"]);
						$label = strval($attr_value["aatb_title"]);
						$rules = strval("trim");
						array_push($validation_rules, array('field' => $field, 'label' => $label, 'rules' => $rules));
					}
				}
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$modal_data = array(
						"assets_list" => $assets_list,
						"attribute_list" => $attribute_list,
						"is_assets_available" => $is_assets_available,
						"put_id" => $id,
						"letter_template" => $letter_template,
					);
					if ($this->letter_m->put($modal_data)) {
						$this->auth->set_status_message($child["short_title"] . " has been updated");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->letter_m->cnt["url"]);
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

		$output_data["letter_template_list"] = $this->letter_template_m->index();
		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;

		$output_data["assets_list"] = assets_index(NULL, $this->letter_m->assets_key);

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
		$data['main_content'] = "letter_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->letter_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->letter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_5_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if ($this->letter_m->is_exits($id)) {
					if ($this->letter_m->delete($id)) {
						$message = ucfirst($this->letter_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->letter_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->letter_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->letter_m->is_exits($id)) {
					if ($this->letter_m->delete($id)) {
						$message = ucfirst($this->letter_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->letter_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->letter_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->letter_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function get_letr_asst_attribute($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($id) && !is_null($id)) {
				$modal_data = assets_attribute(NULL, $id);
				if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
					$return_data = $modal_data;
					$is_success = TRUE;
				} else {
					$message = "Assets attribute not found";
				}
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

}
