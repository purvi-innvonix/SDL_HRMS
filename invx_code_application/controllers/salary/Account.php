<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Account extends My_CI_controller {
	public function index() {
		redirect(base_url());
	}
}
