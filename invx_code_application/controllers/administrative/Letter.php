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
		$this->load->model("administrative/letter_m");
		if (!($this->auth->is_privileged($this->letter_m->cnt["privilege_key"], $this->letter_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->load->helper("assets");
	}

	public function index() {
		$cnt = $this->letter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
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
		$data['main_content'] = "administrative/letter_management/home";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}
}
