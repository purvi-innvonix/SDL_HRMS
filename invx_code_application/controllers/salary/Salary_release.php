<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Salary_release extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("salary/salary_release_m");
		if (!($this->auth->is_privileged($this->salary_release_m->cnt["privilege_key"], $this->salary_release_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->salary_release_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_8_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_16_8_3"];
		$message = NULL;
		$is_success = FALSE;
		$status = $department = $designation = $user_account = $req_view_month = $req_view_year = NULL;
		// $req_view_month = date("m", strtotime("first day of previous month"));
		// $req_view_year = date("Y", strtotime("first day of previous month"));

		// // echo "<pre>";
		// // print($req_view_month);
		// // print($req_view_year);exit;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($_GET) && !empty($_GET)) {

				if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
					$user_account = $_GET['user_account'];
				}

				if (isset($_GET['req_view_month']) && !empty($_GET['req_view_month'])) {
					$req_view_month = $_GET['req_view_month'];
				}

				if (isset($_GET['req_view_year']) && !empty($_GET['req_view_year'])) {
					$req_view_year = $_GET['req_view_year'];
				}

			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			$output_data["salary_data"] = getHoldedSalaryUsingParameter($user_account, $req_view_month, $req_view_year, "1");
		} else {
			$user_account = $this->salary_filter_m->current_user["uacc_id"];
			$output_data["salary_data"] = getHoldedSalaryUsingParameter($user_account, $req_view_month, $req_view_year, "1");
		}

		// echo "<pre>";
		// print_r($output_data["salary_data"]);exit;

		$output_data["is_success"] = $is_success;
		$output_data["req_view_month"] = $req_view_month;
		$output_data["req_view_year"] = $req_view_year;
		$output_data["user_account"] = $user_account;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/create/release";
		$data['page_title'] = $child["full_title"] . " - " . $this->salary_release_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function release() {
		$output_data = array();
		$cnt = $this->salary_release_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_8_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

				if ($this->salary_release_m->release($_POST['dataids'])) {
					$message = ucfirst("Released successfully");
					//$message = json_encode($_POST['dataids']);
					$is_success = TRUE;

				} else {
					$message = ucfirst("Error in releasing salary");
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
}

?>