<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Incidents extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("grade/incidents_m");
		$this->load->model("grade/stakeholder_m");
		if (!($this->auth->is_privileged($this->incidents_m->cnt["privilege_key"], $this->incidents_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->incidents_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["get_list"] = $this->incidents_m->index();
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
		$data['main_content'] = "grade/incidents/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->incidents_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$output_data = array();
		$cnt = $this->incidents_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"]) || isset($_POST["draft_basic_detail"])) {
					$validation_rules = array(
						array('field' => 'title', 'label' => 'title', 'rules' => 'trim|required'),
						array('field' => 'date', 'label' => 'date', 'rules' => 'trim|required'),
						array('field' => 'comments', 'label' => 'comments', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					$stakeholder = $this->input->post('stakeholder');
					if (!empty($stakeholder)) {
						foreach ($stakeholder as $id => $data) {
							$this->form_validation->set_rules('stakeholder[' . $id . '][uacc_id]', 'user account', 'required|trim|integer');
							$this->form_validation->set_rules('stakeholder[' . $id . '][grade]', 'rating', 'required|trim');
							$this->form_validation->set_rules('stakeholder[' . $id . '][feedback]', 'feedback', 'required|trim');
						}
					}

					if ($this->form_validation->run() === true) {
						if ($this->incidents_m->post()) {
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
		$data['main_content'] = "grade/incidents/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->incidents_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->incidents_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"]) || isset($_POST["draft_basic_detail"])) {
					$validation_rules = array(
						array('field' => 'title', 'label' => 'title', 'rules' => 'trim|required'),
						array('field' => 'date', 'label' => 'date', 'rules' => 'trim|required'),
						array('field' => 'comments', 'label' => 'comments', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					$stakeholder = $this->input->post('stakeholder');
					if (!empty($stakeholder)) {
						foreach ($stakeholder as $id => $data) {
							$this->form_validation->set_rules('stakeholder[' . $id . '][uacc_id]', 'user account', 'required|trim|integer');
							$this->form_validation->set_rules('stakeholder[' . $id . '][grade]', 'rating', 'required|trim');
							$this->form_validation->set_rules('stakeholder[' . $id . '][feedback]', 'feedback', 'required|trim');
						}
					}

					if ($this->form_validation->run() === true) {
						if ($this->incidents_m->put($id)) {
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
				$output_data["update_data"] = $this->incidents_m->index($id);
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
		$data['main_content'] = "grade/incidents/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->incidents_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->incidents_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_2_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->incidents_m->delete($id)) {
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

	public function post_stakeholder($id = NULL) {
		$output_data = array();
		$cnt = $this->stakeholder_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$back_url = base_url();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			$back_url = base_url() . "grade/incidents/put/" . $id;

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'uacc_id', 'label' => 'user account', 'rules' => 'trim|required|integer'),
						array('field' => 'feedback', 'label' => 'feedback', 'rules' => 'trim|required'),
						array('field' => 'grade_points', 'label' => 'grade', 'rules' => 'trim|required|integer'),
						//array('field' => 'date', 'label' => 'date', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {

						if ($this->stakeholder_m->post_stakeholder($id)) {
							$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($back_url);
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
		$output_data['type'] = "incidents";
		$output_data['back_url'] = $back_url;
		$data['output_data'] = $output_data;
		$data['main_content'] = "grade/stakeholder/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->stakeholder_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function filter_data() {
		$cnt = $this->incidents_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_2_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->incidents_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();

			$created_date_ts = strtotime($value->created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$date_ts = strtotime($value->date);
			$date1 = date("j M, Y", $date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->inci_id;
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				//$edit_str = "<a title='Edit' class='' href='" . $temp_put_link . "'><i class='fa fa-edit fa-2x color_green icon_center' aria-hidden='true'></i></a>";
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				//$delete_str = "<span data-toggle='modal' data-target='#priv_delete_modal' title='Delete' class='list_delete_btn' data-id='" . $id . "'><i class='fa fa-close fa-2x color_red icon_center' aria-hidden='true'></i></span>";
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}

			//$row[] = $no;
			$row[] = $value->title;
			$row[] = $date1;
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->incidents_m->count_all(),
			"recordsFiltered" => $this->incidents_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
}