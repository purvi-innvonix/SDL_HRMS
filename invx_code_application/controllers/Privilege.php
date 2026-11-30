<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Privilege extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("privilege_m");
		if (!($this->auth->is_privileged($this->privilege_m->cnt["privilege_key"], $this->privilege_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->privilege_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_6_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$privilege_list = array();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$privilege_list = $this->auth->get_all_privileges();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["privilege_list"] = $privilege_list;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "privilege/index";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	/*
		      Insert update into single function
		      public function index() {
		      $output_data = array();

		      if (isset($id) && !is_null($id)) {
		      if (!$this->auth->is_privilege_exits($id)) {
		      $this->auth->set_error_message("Request privilege has been not found");
		      $this->session->set_flashdata($this->auth->get_messages_array());
		      redirect(base_url() . "privilege/");
		      }
		      }
		      if (isset($_POST) && !empty($_POST)) {
		      if (isset($_POST["post_privilege"])) {
		      $validation_rules = array(
		      array('field' => 'upriv_title', 'label' => 'Privilege Title', 'rules' => 'trim|required'),
		      array('field' => 'upriv_desc', 'label' => 'Privilege Description', 'rules' => 'trim|required'),
		      array('field' => 'upriv_name', 'label' => 'Privilege Name', 'rules' => 'trim|required'),
		      );
		      $this->form_validation->set_rules($validation_rules);
		      // Run the validation.
		      if ($this->form_validation->run() === true) {
		      if ($this->privilege_m->post()) {
		      $this->session->set_flashdata($this->auth->get_messages_array());
		      redirect(base_url() . "privilege/");
		      }
		      } else {
		      $this->auth->set_error_message("Correct the form error");
		      }
		      }
		      if (isset($_POST["put_privilege"])) {
		      $validation_rules = array(
		      array('field' => 'upriv_title', 'label' => 'Privilege Title', 'rules' => 'trim|required'),
		      array('field' => 'upriv_desc', 'label' => 'Privilege Description', 'rules' => 'trim|required'),
		      array('field' => 'upriv_name', 'label' => 'Privilege Name', 'rules' => 'trim|required'),
		      );
		      $this->form_validation->set_rules($validation_rules);
		      // Run the validation.
		      if ($this->form_validation->run() === true) {
		      if ($this->privilege_m->put_privilege($id)) {
		      $this->session->set_flashdata($this->auth->get_messages_array());
		      redirect(base_url() . "privilege/");
		      }
		      } else {
		      $this->auth->set_error_message("Correct the form error");
		      }
		      } else {
		      $this->auth->set_error_message("Invalid method");
		      $this->session->set_flashdata($this->auth->get_messages_array());
		      redirect(base_url() . "privilege/");
		      }
		      }

		      if (isset($id) && !is_null($id)) {
		      $query_result = $this->auth->get_privilege($id);
		      if (isset($query_result) && !empty($query_result) && count($query_result) == 1) {
		      $output_data["update_data"] = $query_result[0];
		      } else {
		      $this->auth->set_error_message("Privilege detail has been not found");
		      $this->session->set_flashdata($this->auth->get_messages_array());
		      redirect(base_url() . "privilege/");
		      }
		      }

		      $privilege_list = $this->auth->get_privilege();

		      $output_data["privilege_list"] = $privilege_list;
		      $data['output_data'] = $output_data;
		      $data['main_content'] = "privilege/index";
		      $data['page_title'] = "Dashboard 2";
		      $this->load->view('templates/template', $data);
		      }
	*/

	public function post() {
		$output_data = array();
		$cnt = $this->privilege_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_6_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["post_privilege"])) {
					$validation_rules = array(
						array('field' => 'upriv_title', 'label' => 'Privilege Title', 'rules' => 'trim|required'),
						array('field' => 'upriv_desc', 'label' => 'Privilege Description', 'rules' => 'trim|required'),
						array('field' => 'upriv_name', 'label' => 'Privilege Name', 'rules' => 'trim|required'),
						array('field' => 'upriv_parent_id', 'label' => 'Parent Privilege', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->privilege_m->post()) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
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
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
		));

		$data['output_data'] = $output_data;
		$data['main_content'] = "privilege/post";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->privilege_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_6_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($id) && !is_null($id)) {
				if (!$this->auth->is_privilege_exits($id)) {
					$this->auth->set_error_message("Request privilege has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request privilege has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {
				if (isset($_POST["put_privilege"])) {
					$validation_rules = array(
						array('field' => 'upriv_title', 'label' => 'Privilege Title', 'rules' => 'trim|required'),
						array('field' => 'upriv_desc', 'label' => 'Privilege Description', 'rules' => 'trim|required'),
						array('field' => 'upriv_name', 'label' => 'Privilege Name', 'rules' => 'trim|required'),
						array('field' => 'upriv_parent_id', 'label' => 'Parent Privilege', 'rules' => 'trim|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					// Run the validation.
					if ($this->form_validation->run() === true) {
						if ($this->privilege_m->put_privilege($id)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Correct the form error");
					}
				} else {
					$this->auth->set_error_message("Invalid method");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
			}

			if (isset($id) && !is_null($id)) {
				$query_result = $this->auth->get_privilege($id);
				if (isset($query_result) && !empty($query_result) && count($query_result) == 1) {
					$output_data["update_data"] = $query_result[0];
				} else {
					$this->auth->set_error_message("Privilege detail has been not found");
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
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$data['output_data'] = $output_data;
		$data['main_content'] = "privilege/post";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);

	}

	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->privilege_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_6_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_privilege_exits($id)) {
						$message = ucfirst($child["short_title"]) . " has been not found";
					}
					if ($this->privilege_m->delete_privilege($id)) {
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
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_privilege_exits($id)) {
						$message = ucfirst($child["short_title"]) . " has been not found";
						$this->auth->set_error_message($message);
					}
					if ($this->privilege_m->delete_privilege($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing " . $child["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
					$this->auth->set_error_message($message);
				}
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

}
