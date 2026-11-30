<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Department extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("department_m");

		if (!($this->auth->is_privileged($this->department_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->department_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_19_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		//$department_list = $this->department_m->get_all_department();

		$output_data["department_list"] = $department_list;

		$this->load->vars("active_menu_key", "cnt_19_1");
		$data['output_data'] = $output_data;
		$data['main_content'] = "department/index";
		$data['page_title'] = ucwords($this->department_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

}
