<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Mssql extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in() && $this->auth->is_admin()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("mssql_m");
	}

	public function index() {
		//phpinfo();exit;
		$data = $this->mssql_m->getSomething();
		echo "<pre>";
		print_r($data);
	}

}