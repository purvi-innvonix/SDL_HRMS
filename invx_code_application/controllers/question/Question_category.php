<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Question_category extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("question/category_m");

		if (!($this->auth->is_privileged($this->category_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->category_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question_category/index";
		$data['page_title'] = ucwords($this->category_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function post() {
		$cnt = $this->category_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_4_2";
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
			if (isset($_POST) && !is_null($_POST) && !empty($_POST)) {

				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'qcat_name', 'label' => 'Category Name', 'rules' => 'trim|required|callback_check_cat_exists'),
				);
				$this->form_validation->set_rules($validation_rules);
				// Run the validation.

				if ($this->form_validation->run() === true) {
					if (isset($_POST['cat_status'])) {
						$cat_status = true;
					} else {
						$cat_status = false;
					}
					if (isset($_POST['cat_type']) && ($_POST['cat_type'] == 'Aptitude')) {
						$cat_type = 'Aptitude';
					} else {
						$cat_type = 'Regular';
					}
					$cat_data = array(
						'category_name' => $_POST['qcat_name'],
						'cat_type' => $cat_type,
						'is_active' => $cat_status,
					);

					$this->db->insert('question_category_mstr', $cat_data);

					$this->auth->set_status_message("Question category added successfully");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url() . 'question/question_category');
				}
			}
		}

		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question_category/category_post";
		$data['page_title'] = ucwords($child["full_title"]);
		$this->load->view('templates/template', $data);
	}

	// Delete Que Category.
	public function delete_question_category($id = NULL) {
		$cnt = $this->category_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_4_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$cat_status = NULL;
		if (isset($id) && !is_null($id) && !empty($id)) {
			$this->db->where('cat_id', $id);
			$this->db->delete('question_category_mstr');
			echo json_encode(array("is_success" => true, "msg_string" => 'Question category has been deleted successfully'));
			return;
		}
	}

	// Edit Que Category.
	public function put($cqid = NULL) {
		$cnt = $this->category_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_1_4_3";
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
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			$profile_data = array();
			$page_title = NULL;
			//print_r($_POST);exit;
			if (isset($_POST) && !empty($_POST)) {

				$validation_rules = array(
					array('field' => 'category_name', 'label' => 'Category Name', 'rules' => 'trim|required|callback_check_cat_exists[' . $_POST['catid'] . ']'),
				);
				$this->form_validation->set_rules($validation_rules);
				// Run the validation.

				if ($this->form_validation->run() === true) {

					if (isset($_POST['cat_status'])) {
						$cat_status = true;
					} else {
						$cat_status = false;
					}
					if (isset($_POST['cat_type']) && ($_POST['cat_type'] == 'Aptitude')) {
						$cat_type = 'Aptitude';
					} else {
						$cat_type = 'Regular';
					}

					// $_POST['is_active'] = ($_POST['is_active'] == 'active') ? true : false;
					$modal_data = array(
						"data" => array('category_name' => $_POST['category_name'], 'is_active' => $cat_status, 'cat_type' => $cat_type),
						"cat_id" => $cqid,
					);
					$this->db->where('cat_id', $modal_data['cat_id']);
					if ($this->db->update('question_category_mstr', $modal_data['data'])) {
						$this->auth->set_status_message("Question category updated successfully");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url() . "question/question_category/");
					}

				} else {
					$this->auth->set_error_message("Question category already exist");
					$this->session->set_flashdata($this->auth->get_messages_array());
				}

			}
		}
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data['selected_que_cat'] = get_specific_que_category($cqid, false);
		$data['output_data'] = $output_data;
		$data['main_content'] = "question/question_category/category_put";
		$data['page_title'] = ucwords($child["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function check_cat_exists($name, $catid = NULL) {

		$this->db->where('category_name', $name);
		if (isset($catid) && !empty($catid)) {
			$this->db->where('cat_id !=', $catid);
		}
		if ($this->db->count_all_results('question_category_mstr') > 0) {
			$this->form_validation->set_message('check_cat_exists', 'Question category is already exist');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	public function checkbycategname() {

		$cname = $_POST['qcat_name'];
		$catid = $_POST['catid'];
		$isexists = checkbycategname1($cname, $catid);
		return $isexists;

	}

}
