<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Kra extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("kra/kra_m");
		if (!($this->auth->is_privileged($this->kra_m->cnt["privilege_key"], $this->kra_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// for KRA sheet
	public function index() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["get_list"] = $this->kra_m->index();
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
		$data['main_content'] = "kra/kra/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->kra_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function check_sheet_exist_on_designation() {
		$return_data = array();
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.desg_id', $_POST['desg_id']);
		if (isset($_POST['kra_sheet_id']) && !empty($_POST['kra_sheet_id'])) {
			$this->db->where('t1.kra_sheet_id', $_POST['kra_sheet_id']);
		}
		$this->db->from('kra_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			echo json_encode(FALSE);
		} else {
			echo json_encode(TRUE);
		}
		exit;
	}

	public function post() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				// if (isset($_POST["basic_detail"])) {
				// 	$validation_rules = array(
				// 		array('field' => 'desg_id', 'label' => 'designation', 'rules' => 'trim|required|numeric|is_unique[kra_master.desg_id]'),
				// 		array('field' => 'sheet_title', 'label' => 'sheet title', 'rules' => 'trim|required'),
				// 	);
				// 	$this->form_validation->set_rules($validation_rules);

				// 	if ($this->form_validation->run() === true) {
				// 		if ($this->kra_m->post()) {
				// 			$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
				// 			$this->session->set_flashdata($this->auth->get_messages_array());
				// 			redirect($cnt["url"]);
				// 		}
				// 	} else {
				// 		$this->auth->set_error_message("Please Correct the form error");
				// 	}
				// }
				$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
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
		$data['main_content'] = "kra/kra/post";
		$data['page_title'] = $child["full_title"] . " - " . $this->kra_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function check_sheet_exist_on_designation_update($desg_id, $kra_sheet_id = NULL) {
		$return_data = array();
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.desg_id', $desg_id);
		if (isset($kra_sheet_id) && !empty($kra_sheet_id)) {
			$this->db->where('t1.kra_sheet_id !=', $kra_sheet_id);
		}
		$this->db->from('kra_master t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('check_sheet_exist_on_designation_update', 'Sheet already exists for this designation');
			return FALSE;
		}
		return TRUE;
	}

	public function post_sheet() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				//$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'desg_id', 'label' => 'designation', 'rules' => 'trim|required|numeric|callback_check_sheet_exist_on_designation_update[' . $_POST['kra_sheet_id'] . ']'),
						array('field' => 'sheet_title', 'label' => 'sheet title', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if (isset($_POST['kra_sheet_id']) && !empty($_POST['kra_sheet_id']) && intval($_POST['kra_sheet_id'])) {
							$id = $_POST['kra_sheet_id'];
							if ($this->kra_m->put($id)) {
								$is_success = TRUE;
								$message = "Sheet information updated successfully...";
							}
						} else {
							if ($id = $this->kra_m->post()) {
								$is_success = TRUE;
								$message = "Sheet information added successfully...";
							}
						}
					} else {
						$message = validation_errors();
					}
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'id' => $id));
		return;
	}

	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($id) && !empty($id)) {
				$output_data["update_data"] = $this->kra_m->index($id);
				if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
					$output_data["update_data"] = $output_data["update_data"][0];
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
				$output_data["get_details"] = get_kra_sheet_details($id);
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
		$data['main_content'] = "kra/kra/post";
		$data['page_title'] = $child["full_title"] . " - " . $this->kra_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put_step2() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'functions', 'label' => 'functions', 'rules' => 'trim|required'),
						//array('field' => 'objective', 'label' => 'objective', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($id = $this->kra_m->put_step2($_POST['kra_details_id'])) {
							$result = $this->kra_m->details_functions($_POST['fk_kra_sheet_id']);
							if (isset($result) && !empty($result)) {
								$response_data = $result;
							$is_success = TRUE;
							$message = "details has been updated.";
						}
						}else{
							$message = "Error in update record.";
						}
					} else {
						$message = validation_errors();
					}
				} else {
					$message = "Method not allowed";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'response_data' => $response_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
	}

	public function put_step3() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						//array('field' => 'kra_details_id', 'label' => 'function', 'rules' => 'trim|required|integer'),
						array('field' => 'content', 'label' => 'content', 'rules' => 'trim|required'),
						array('field' => 'critical_competencies', 'label' => 'critical competencies', 'rules' => 'trim|required'),
						array('field' => 'supportive_competencies', 'label' => 'supportive competencies', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($id = $this->kra_m->put_step3($_POST['kra_content_id'])) {
							$kra_sheet_id = $_POST['kra_sheet_id'];
							$kra_details_id = $_POST['kra_details_id'];
							$result = $this->kra_m->filter_functions($kra_sheet_id, $kra_details_id);
							if (isset($result) && !empty($result)) {
								$response_data = $result;
							$is_success = TRUE;
							$message = "details has been updated.";
						}
						}else{
							$message = "Error in update record.";
						}
					} else {
						$message = validation_errors();
					}
				} else {
					$message = "Method not allowed";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'response_data' => $response_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
	}

	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->kra_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "This sheet is not allowed to delete as it has been assigned to few users";
						//$message = $child["short_title"] . " is assigned to employee";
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

	// for KRA sheet Details
	public function details($kra_sheet_id = NULL) {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_kra = $user_kra_sheet = $kra_sheet_weightage_details = $user_kra_ratings = array();
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($kra_sheet_id) && !empty($kra_sheet_id)) {
				$user_kra = $this->kra_m->index($kra_sheet_id);
				if (isset($user_kra) && !empty($user_kra) && count($user_kra) > 0) {
					$user_kra = $user_kra[0];
					$user_kra_sheet = get_kra_sheet_details($user_kra['kra_sheet_id']);
					$user_kra_ratings = get_user_kra_rating($kra_sheet_id);
					if (empty($user_kra_sheet)) {
						$this->auth->set_error_message("KRA sheet info has been not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Require parameter is not found.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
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
		$output_data["user_kra"] = $user_kra;
		$output_data["user_kra_sheet"] = $user_kra_sheet;
		$output_data["user_kra_ratings"] = $user_kra_ratings;

		$data['output_data'] = $output_data;
		$data['main_content'] = "kra/kra/sheet_details";
		$data['page_title'] = "Sheet Info";
		$this->load->view('templates/template', $data);
	}

	public function details_post() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'functions', 'label' => 'functions', 'rules' => 'trim|required'),
						//array('field' => 'objective', 'label' => 'objective', 'rules' => 'trim|required'),
						array('field' => 'weightage', 'label' => 'weightage', 'rules' => 'trim|required|numeric|greater_than[0]|less_than_equal_to[100]|callback_check_total_weightage[' . $_POST['kra_sheet_id'] . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($id = $this->kra_m->post_details($_POST['kra_sheet_id'])) {
							$is_success = TRUE;
							$message = "details has been added.";
						}
					} else {
						$message = validation_errors();
					}
				} else {
					$message = "Method not allowed";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'id' => $id));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// get all functions of sheet id
	public function details_functions($kra_sheet_id = NULL) {
		$output_data = [];
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$result = $this->kra_m->details_functions($_POST['kra_sheet_id']);
				if (isset($result) && !empty($result)) {
					foreach ($result as $key => $details_value) {
						$output_data[] = ['id' => $details_value['kra_details_id'], 'value' => $details_value['functions']];
					}
					$is_success = TRUE;
					$message = "Sheet information detail function list";
				} else {
					$message = "Sheet information detail function not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'output_data' => $output_data));
		return;
	}

	public function details_functions_get_step2_data($kra_details_id = NULL) {
		$output_data = [];
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$result = $this->kra_m->details_functions_step2($kra_details_id);
				if (isset($result) && !empty($result)) {
					/* foreach ($result as $key => $details_value) {
						$output_data[] = ['id' => $details_value['kra_details_id'], 'value' => $details_value['functions']];
					} */
					$output_data = $result;
					$is_success = TRUE;
					$message = "Sheet information detail function list";
				} else {
					$message = "Sheet information detail function not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'output_data' => $output_data));
		return;
	}

	public function details_functions_get_step3_data($kra_content_id = NULL) {
		$output_data = [];
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$result = $this->kra_m->details_functions_get_step3_Singledata($kra_content_id);
				if (isset($result) && !empty($result)) {
					$output_data = $result;
					$is_success = TRUE;
					$message = "Sheet information detail function list";
				} else {
					$message = "Sheet information detail function not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
		}
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'output_data' => $output_data));
		return;
	}

	public function content_post() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'kra_details_id', 'label' => 'function', 'rules' => 'trim|required|integer'),
						array('field' => 'content', 'label' => 'content', 'rules' => 'trim|required'),
						//array('field' => 'description', 'label' => 'description', 'rules' => 'trim|required'),
						//array('field' => 'check_point', 'label' => 'check point', 'rules' => 'trim|required'),
						//array('field' => 'methodology', 'label' => 'methodology', 'rules' => 'trim|required'),
						array('field' => 'critical_competencies', 'label' => 'critical competencies', 'rules' => 'trim|required'),
						array('field' => 'supportive_competencies', 'label' => 'supportive competencies', 'rules' => 'trim|required'),
						array('field' => 'weightage_allotment', 'label' => 'weightage allotment', 'rules' => 'trim|required|numeric|greater_than[0]|less_than_equal_to[100]|callback_check_total_weightage_allotment[' . $_POST['kra_details_id'] . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($id = $this->kra_m->post_contents()) {
							$is_success = TRUE;
							$message = "Contents has been added.";
						}
					} else {
						$message = validation_errors();
					}
				} else {
					$message = "Method not allowed";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'id' => $id));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function check_total_weightage($weightage, $kra_sheet_id = NULL) {
		$return_data = array();
		$sql_select = array("sum(t1.weightage) as weightage");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.fk_kra_sheet_id', $kra_sheet_id);
		$this->db->from('kra_details t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$weightage = $weightage + $return_data[0]['weightage'];
			if ($weightage > 100) {
				$this->form_validation->set_message('check_total_weightage', $return_data[0]['weightage'] . '% total weightage used , please enter ' . (100 - $return_data[0]['weightage']) . '% or less.');
				//$this->form_validation->set_message('check_total_weightage', 'Do not enter weightage more than 100,please check total weightage.');
				return FALSE;
			}
		}
		return TRUE;
	}

	public function check_total_weightage_allotment($weightage_allotment, $kra_details_id = NULL) {
		$return_data = array();
		$sql_select = array("sum(t1.weightage_allotment) as weightage_allotment");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t1.fk_kra_details_id', $kra_details_id);
		$this->db->from('kra_contents t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$weightage_allotment = $weightage_allotment + $return_data[0]['weightage_allotment'];
			if ($weightage_allotment > 100) {
				$this->form_validation->set_message('check_total_weightage_allotment', $return_data[0]['weightage_allotment'] . '% total weightage allotment used , please enter ' . (100 - $return_data[0]['weightage_allotment']) . '% or less.');
				//$this->form_validation->set_message('check_total_weightage_allotment', 'Do not enter weightage allotment more than 100,please check total weightage allotment.');
				return FALSE;
			}
		}
		return TRUE;
	}

	public function details_delete($id = NULL) {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->kra_m->details_delete($id)) {
						$message = ucfirst("Detail has been removed successfully");
						$is_success = TRUE;
					} else {
						$message = "Error into removing " . $child["short_title"];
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

	public function content_delete($id = NULL) {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->kra_m->content_delete($id)) {
						$message = ucfirst("Content has been removed successfully");
						$is_success = TRUE;
					} else {
						$message = "Error into removing " . $child["short_title"];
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

	public function details1($id = NULL) {
		$output_data = $get_details = $details_arr = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_details"])) {
					$validation_rules = array(
						array('field' => 'functions', 'label' => 'functions', 'rules' => 'trim|required'),
						array('field' => 'objective', 'label' => 'objective', 'rules' => 'trim|required'),
						array('field' => 'weightage', 'label' => 'weightage', 'rules' => 'trim|required|numeric|greater_than[0]|less_than_equal_to[100]|callback_check_total_weightage[' . $id . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->kra_m->post_details($id)) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " details has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"] . 'details/' . $id);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}

				if (isset($_POST["basic_contents"])) {
					$validation_rules = array(
						array('field' => 'kra_details_id', 'label' => 'function', 'rules' => 'trim|required|integer'),
						array('field' => 'content', 'label' => 'content', 'rules' => 'trim|required'),
						//array('field' => 'description', 'label' => 'description', 'rules' => 'trim|required'),
						//array('field' => 'check_point', 'label' => 'check point', 'rules' => 'trim|required'),
						//array('field' => 'methodology', 'label' => 'methodology', 'rules' => 'trim|required'),
						array('field' => 'critical_competencies', 'label' => 'critical competencies', 'rules' => 'trim|required'),
						array('field' => 'supportive_competencies', 'label' => 'supportive competencies', 'rules' => 'trim|required'),
						array('field' => 'weightage_allotment', 'label' => 'weightage allotment', 'rules' => 'trim|required|numeric|greater_than[0]|less_than_equal_to[100]|callback_check_total_weightage_allotment[' . $_POST['kra_details_id'] . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						if ($this->kra_m->post_contents($id)) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " contents has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt["url"] . 'details/' . $id);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}

			if (isset($id) && !empty($id)) {
				$output_data["get_data"] = $this->kra_m->index($id);
				if (isset($output_data["get_data"]) && !empty($output_data["get_data"]) && count($output_data["get_data"]) > 0) {
					$output_data["get_data"] = $output_data["get_data"][0];
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}

				$output_data["get_details"] = get_kra_sheet_details($id);
			} else {
				$this->auth->set_error_message("Require parameter is not found.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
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
		$data['main_content'] = "kra/kra/post_put_details";
		$data['page_title'] = $child["full_title"] . " - " . $this->kra_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function filter_functions() {
		$output_data = array();
		$cnt = $this->kra_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$id = 0;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'kra_details_id', 'label' => 'function', 'rules' => 'trim|required|integer'),
						array('field' => 'kra_sheet_id', 'label' => 'sheet id', 'rules' => 'trim|required|integer'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$kra_sheet_id = $_POST['kra_sheet_id'];
						$kra_details_id = $_POST['kra_details_id'];
						if ($id = $this->kra_m->filter_functions($kra_sheet_id, $kra_details_id)) {
							$is_success = TRUE;
							$message = "Contents has been added.";
						}
					} else {
						$message = validation_errors();
					}
				} else {
					$message = "Method not allowed";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'id' => $id));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}