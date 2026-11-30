<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Assets_stock extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("assets_stock_m");
		if (!($this->auth->is_privileged($this->assets_stock_m->cnt["privilege_key"], $this->assets_stock_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_13_1"];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->model("administrative/assets_m");
			$output_data["view_data"] = $this->assets_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "asset_stock_management/index";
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
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_13_2"];
		$view_page = "post_put";
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$this->load->model("administrative/assets_m");
			$assets_list = $attribute_list = array();
			if (isset($id) && !empty($id)) {
				if (!$this->assets_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->assets_stock_m->cnt["url"]);
				}
				$assets_list = $this->assets_m->index($id);
				$attribute_list = $this->assets_m->index_attribute(NULL, $id);

				if (isset($_POST) & !empty($_POST)) {

					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
					$validation_rules = array();
					if (isset($attribute_list) && !empty($attribute_list)) {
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
							"asst_id" => $id,
							"attribute_list" => $attribute_list,
						);
						if ($this->assets_stock_m->post($modal_data)) {
							$this->auth->set_status_message($this->assets_stock_m->cnt["short_title"] . " has been added");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->assets_stock_m->cnt["url"] . "put/" . $id);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			} else {
				$assets_list = $this->assets_m->index();
				$view_page = "post_assets_list";
			}

			$output_data["assets_list"] = $assets_list;
			$output_data["attribute_list"] = $attribute_list;
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "asset_stock_management/" . $view_page;
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_stock_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL, $assk_id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_13_2"];
		$view_page = "stock_list";

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			$this->load->model("administrative/assets_m");
			if (!$this->assets_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_stock_m->cnt["url"]);
			}
			$assets_list = $this->assets_m->index($id);
			$attribute_list = $this->assets_m->index_attribute(NULL, $id);

			if (isset($assk_id) && !empty($assk_id)) {

				if (!$this->assets_stock_m->is_exits($assk_id)) {
					$this->auth->set_error_message("Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->assets_stock_m->cnt["url"] . "put/" . $id);
				}

				if (isset($_POST) & !empty($_POST)) {

					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
					$validation_rules = array();
					if (isset($attribute_list) && !empty($attribute_list)) {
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
							"asst_id" => $id,
							"assk_id" => $assk_id,
							"attribute_list" => $attribute_list,
						);
						if ($this->assets_stock_m->put($modal_data)) {
							$this->auth->set_status_message($this->assets_stock_m->cnt["short_title"] . " has been updated");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->assets_stock_m->cnt["url"] . "put/" . $id);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}

				$assets_stock_list = $this->assets_stock_m->index($assk_id);
				$output_data["update_data"] = $assets_stock_list[0];
				$view_page = "post_put";
			} else {
				$assets_stock_list = $this->assets_stock_m->index(NULL, $id);
				$output_data["assets_stock_list"] = $assets_stock_list;
			}

			$output_data["assets_list"] = $assets_list;
			$output_data["attribute_list"] = $attribute_list;
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "asset_stock_management/" . $view_page;
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_stock_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_13_2"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->assets_stock_m->is_exits($id)) {
					if ($this->assets_stock_m->delete($id)) {
						$message = ucfirst($this->assets_stock_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $this->assets_stock_m->cnt["short_title"];
					}
				} else {
					$message = "Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->assets_stock_m->is_exits($id)) {
					if ($this->assets_stock_m->delete($id)) {
						$message = ucfirst($this->assets_stock_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->assets_stock_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_stock_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function post_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_12_2_3"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			if (!$this->assets_stock_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_stock_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_stock_m->post_attribute($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_stock_m->cnt["url"] . "put/" . $id);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_stock_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_12_2_3"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->assets_stock_m->is_attribute_exits($id)) {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_stock_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->assets_stock_m->put_attribute($id)) {
						$orginal_data = $this->assets_stock_m->index_attribute($id);
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_stock_m->cnt["url"] . "put/" . $orginal_data[0]["aatb_asst_id"]);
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

		$update_data = $this->assets_stock_m->index_attribute($id);
		$output_data["update_data"] = $update_data[0];

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/assets_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_stock_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->assets_stock_m->cnt,
			"child" => $this->assets_stock_m->child,
		);
		$child = $this->assets_stock_m->child["cnt_12_2_3"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->assets_stock_m->is_attribute_exits($id)) {
					if ($this->assets_stock_m->delete_attribute($id)) {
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

				if ($this->assets_stock_m->is_exits($id)) {
					if ($this->assets_stock_m->delete($id)) {
						$message = ucfirst($this->assets_stock_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->assets_stock_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->assets_stock_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_stock_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
