<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Assets extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("administrative/assets_m");
		if (!($this->auth->is_privileged($this->assets_m->cnt["privilege_key"], $this->assets_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->assets_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/index";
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

	public function post() {
		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			$app_settings_13 = $this->config->item("app_settings_13");

			if (isset($_POST) & !empty($_POST)) {
				$app_settings_13_column_key = array_column($app_settings_13, 'key');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'asst_module_type', 'label' => 'assets for', 'rules' => 'trim|required|in_list[' . implode(",", $app_settings_13_column_key) . ']'),
					array('field' => 'asst_title', 'label' => 'assets title', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_message('in_list', 'Please select valid option');
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_m->post()) {
						$this->auth->set_status_message("Assets has been added");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$app_settings_13 = $this->config->item("app_settings_13");
			if (!$this->assets_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->assets_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {
				$app_settings_13_column_key = array_column($app_settings_13, 'key');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'asst_module_type', 'label' => 'assets for', 'rules' => 'trim|required|in_list[' . implode(",", $app_settings_13_column_key) . ']'),
					array('field' => 'asst_title', 'label' => 'assets title', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_message('in_list', 'Please select valid option');
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_m->put($id)) {
						$this->auth->set_status_message("Assets has been updated");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_m->cnt["url"]);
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

		$tds_data = $this->assets_m->index($id);
		$output_data["update_data"] = $tds_data[0];
		$output_data["attribute_list"] = $this->assets_m->index_attribute(NULL, $id);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->assets_m->is_exits($id)) {
					if ($this->assets_m->delete($id)) {
						$message = ucfirst($this->assets_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->assets_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->assets_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->assets_m->is_exits($id)) {
					if ($this->assets_m->delete($id)) {
						$message = ucfirst($this->assets_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->assets_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->assets_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function post_attribute($id = NULL) {
		// $output_data["cnt_settings"] = array(
		// 	"cnt" => $this->assets_m->cnt,
		// 	"child" => $this->assets_m->child,
		// );
		// $child = $this->assets_m->child["cnt_12_2_3"];

		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			if (!$this->assets_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->assets_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
					array('field' => 'aatb_user_key', 'label' => 'attribute user key', 'rules' => 'trim|alpha_dash'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_m->post_attribute($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_m->cnt["url"] . "put/" . $id);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}
		$output_data["back_url"] = $this->assets_m->cnt["url"] . "put/" . $id;
		$output_data["pg_id"] = $id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put_attribute($id = NULL) {

		$cnt = $this->assets_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->assets_m->is_attribute_exits($id)) {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_m->put_attribute($id)) {
						$orginal_data = $this->assets_m->index_attribute($id);
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_m->cnt["url"] . "put/" . $orginal_data[0]["aatb_asst_id"]);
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

		$update_data = $this->assets_m->index_attribute($id);
		$output_data["update_data"] = $update_data[0];
		$output_data["back_url"] = $this->assets_m->cnt["url"] . "put/" . $update_data[0]['aatb_asst_id'];
		// echo "<pre>";
		// print_r($output_data["update_data"]);
		// print_r($output_data["back_url"]);
		// exit;

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_m->cnt,
			"child" => $this->assets_m->child,
		);
		$child = $this->assets_m->child["cnt_12_2_4"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->assets_m->is_attribute_exits($id)) {
					if ($this->assets_m->delete_attribute($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $child["short_title"];
					}
				} else {
					$message = "Request " . $child["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->assets_m->is_exits($id)) {
					if ($this->assets_m->delete($id)) {
						$message = ucfirst($this->assets_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->assets_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->assets_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
