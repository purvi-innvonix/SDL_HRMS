<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Admin extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in() && $this->auth->is_admin()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("admin_m");
		redirect(base_url_cnt());
	}

	public function index() {
		$output_data = array();
		$data['output_data'] = $output_data;
		$data['main_content'] = "common_views/dashboard_index1";
		$data['page_title'] = "Dashboard";
		$this->load->view('templates/template', $data);
	}
}
