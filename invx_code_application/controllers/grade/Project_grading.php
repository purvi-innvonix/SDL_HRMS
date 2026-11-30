<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Project_grading extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("grade/project_grading_m");
		$this->load->model("grade/stakeholder_m");
		if (!($this->auth->is_privileged($this->project_grading_m->cnt["privilege_key"], $this->project_grading_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->project_grading_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["get_list"] = $this->project_grading_m->index();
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
		$data['main_content'] = "grade/project_grading/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_grading_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function greterThen($date, $project_id = NULL) {

		if ($date == '' || $date == NULL) {
			$this->form_validation->set_message('greterThen', 'Project actual end date field is required');
			return False;
		}
		$date = DateTime::createFromFormat('m/d/Y H:i:s', $date . " " . "00:00:00")->format('Y-m-d');
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		$this->db->where('project_id', $project_id);
		$this->db->where('project_start_date >=', $date);
		$this->db->from('project_master');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('greterThen', 'Project actual end date should be greter then project start date');
			return False;
		} else {
			return true;
		}
	}
	public function projectNameExists($project_id = NULL, $id = NULL) {
		$this->db->select('*');
		$this->db->where('is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where_not_in('pg_id', $id);
		}
		$this->db->where('project_id', $project_id);
		$this->db->from('project_grading');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('projectNameExists', 'Already added this project grading.');
			return False;
		} else {
			return true;
		}
	}

	public function post() {
		$output_data = array();
		$cnt = $this->project_grading_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {

				if (isset($_POST["basic_detail"]) || isset($_POST["draft_basic_detail"])) {
					$project_id = (isset($_POST['project_id']) ? $_POST['project_id'] : null);
					$validation_rules = array(
						array('field' => 'project_id', 'label' => 'Project', 'rules' => 'trim|required|numeric|callback_projectNameExists'),
						array('field' => 'project_actual_end_date', 'label' => 'project actual end date', 'rules' => 'trim|required|callback_greterThen[' . $project_id . ']'),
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

					// echo '<pre>';
					// print_r($_POST);
					// var_dump($this->form_validation->run());
					// exit;

					if ($this->form_validation->run() === true) {
						if ($this->project_grading_m->post()) {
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
		$data['main_content'] = "grade/project_grading/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_grading_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->project_grading_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_1_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"]) || isset($_POST["draft_basic_detail"])) {
					$project_id = (isset($_POST['project_id']) ? $_POST['project_id'] : null);
					$validation_rules = array(
						array('field' => 'project_id', 'label' => 'Project', 'rules' => 'trim|required|numeric|callback_projectNameExists[' . $id . ']'),
						array('field' => 'project_actual_end_date', 'label' => 'project actual end date', 'rules' => 'trim|required|callback_greterThen[' . $project_id . ']'),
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
						if ($this->project_grading_m->put($id)) {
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
				$output_data["update_data"] = $this->project_grading_m->index($id);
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
		$data['main_content'] = "grade/project_grading/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->project_grading_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->project_grading_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_1_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->project_grading_m->delete($id)) {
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

			$back_url = base_url() . "grade/project_grading/put/" . $id;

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
						$back_url = base_url() . "grade/project_grading/put/" . $id;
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
		$output_data['type'] = "project_grading";
		$output_data['back_url'] = $back_url;
		$data['output_data'] = $output_data;
		$data['main_content'] = "grade/stakeholder/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->stakeholder_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function filter_data() {
		$cnt = $this->project_grading_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_14_1_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->project_grading_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();

			$created_date_ts = strtotime($value->created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->pg_id;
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
			$row[] = $value->project_name;
			$row[] = date('j M, Y', strtotime($value->project_start_date));
			$row[] = date('j M, Y', strtotime($value->project_expected_end_date));
			$row[] = date('j M, Y', strtotime($value->project_actual_end_date));
			$row[] = htmlspecialchars_decode($value->comments);
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->project_grading_m->count_all(),
			"recordsFiltered" => $this->project_grading_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
}