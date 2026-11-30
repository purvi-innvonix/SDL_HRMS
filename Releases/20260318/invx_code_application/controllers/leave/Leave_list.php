<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Leave_list extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("leave/leave_list_m");
		if (!($this->auth->is_privileged($this->leave_list_m->cnt["privilege_key"], $this->leave_list_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {

		$output_data = array();
		$cnt = $this->leave_list_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$user_account = $leave_status = $leave_type = $my_leave_status = NULL;
		$from_date = date('01-m-Y');
		$to_date = date('t-m-Y');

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

		if (isset($_GET) && !empty($_GET)) {
			if (isset($_GET['leave_status']) && !empty($_GET['leave_status'])) {
				$leave_status = ($_GET['leave_status'] == 'All') ? NULL : $_GET['leave_status'];
			}
			if (isset($_GET['leave_type']) && !empty($_GET['leave_type'])) {
				$leave_type = ($_GET['leave_type'] == 'All') ? NULL : $_GET['leave_type'];
			}
			if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
				$user_account = $_GET['user_account'];
			}

			if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
				$from_date = $_GET['from_date'];
			}
			if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
				$to_date = $_GET['to_date'];
			}
		}

		$return_data = $this->leave_list_m->get_leaves_list($from_date, $to_date, $user_account, $leave_status, $leave_type);
		//print_r($return_data);exit;
		$output_data["get_list_filtered"] = $return_data['leave'];

		$output_data["my_leave_status"] = $my_leave_status;
		$output_data["user_account"] = $user_account;
		$output_data["leave_status"] = $leave_status;
		$output_data["leave_type"] = $leave_type;
		$output_data["from_date"] = $from_date;
		$output_data["to_date"] = $to_date;
		// $output_data["tab"] = $tab;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_all_list/leave_list";
		$data['page_title'] = $child["full_title"] . " - " . $this->leave_list_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function filter_data() {
		$cnt = $this->leave_list_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_4_1";
		$child = $cnt_child[$cnt_key];

		$ids = $this->get_recursion_user_list(true);
		$_POST['ids'] = $ids;

		$list = $this->leave_list_m->get_datatables();
		$data = array();

		$leave_status_array = $this->config->item("app_settings_7");

		foreach ($list as $value) {

			$row = array();

			$created_date_ts = strtotime($value->leav_created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$leave_type_status = '';
			$test = '';

			$id = $value->leav_id;

			$td12_str = '';
			if (isset($value->leav_present_date) && !empty($value->leav_present_date)) {
				$td12_str = new DateTime($value->leav_present_date);
				$td12_str = $td12_str->format('j M, Y');
			}
			$td_leav_primary_type_data = $value->leav_primary_type;

			$is_pattern_detected = (isset($value->leav_is_pattern_detected) && $value->leav_is_pattern_detected == 1);
			$warning_str = '';
			if ($is_pattern_detected) {
				$warning_str = ' <i class="icon-warning22 text-danger" data-popup="tooltip" title="User applied Sick Leave before the holiday/weekend and Paid Leave after it."></i>';
			}

			$row[] = $value->full_name . $warning_str;
			$row[] = $value->leav_primary_type_name;
			$row[] = $value->leav_day_type;
			$row[] = $value->leav_no_of_days;
			$row[] = date('j M, Y', strtotime($value->leav_start_date));
			$row[] = date('j M, Y', strtotime($value->leav_end_date));

			if (isset($leave_status_array) && !empty($leave_status_array)) {
				foreach ($leave_status_array as $list_key => $list_value) {
					if (intval($list_value["key"]) == intval($value->leav_status)) {
						if (strval($list_value["dev_key"]) == "status_pending") {
							$leave_type_status = '<span class="label label-info">' . $list_value["value"] . '</span>';
						} elseif (strval($list_value["dev_key"]) == "status_approve") {
							$leave_type_status = '<span class="label label-success">' . $list_value["value"] . '</span>';
						} elseif (strval($list_value["dev_key"]) == "status_reject") {
							$leave_type_status = '<span class="label label-danger">' . $list_value["value"] . '</span>';
						} elseif (strval($list_value["dev_key"]) == "status_cancel") {
							$leave_type_status = '<span class="label label-default">' . $list_value["value"] . '</span>';
						} else {
							$leave_type_status = '<span class="label label-danger">Something went to wrong</span>';
						}
					}
				}
			}

			$row[] = $leave_type_status;
			$row[] = $value->leav_created_date;

			$leave_reason = substr($value->leav_reason, 0, 20);
			$leave_reason_2 = (substr($value->leav_reason, 21, 100) != '') ? '...' : '';

			$row[] = '<span data-popup="tooltip" class="tool-tp" title="' . $value->leav_reason . '">' . $leave_reason . $leave_reason_2 . '</span>';
			$certificate_str = '';
			if (isset($value->leave_certificate) && !empty($value->leave_certificate)) {
				$certificate_url = base_url('leave/leave_application/download_certificate/' . $id);
				$certificate_str = "<li><a title='Download Medical Certificate' data-popup='tooltip' href='" . $certificate_url . "' target='_blank'><i class='icon-download4 theme-color font-lg'></i></a></li>";
			}

			$row[] = "<span title='View' data-popup='tooltip' data-toggle='modal' class='mymodal'
				data-target='#myModal'
				data-id='" . $id . "'
				data-warning='" . ($is_pattern_detected ? '1' : '0') . "'
				data-name='" . $value->full_name . "'
				data-leaveday='" . $value->leav_day_type . "'
				data-start='" . date('j M, Y', strtotime($value->leav_start_date)) . "'
				data-end='" . date('j M, Y', strtotime($value->leav_end_date)) . "'
				data-status='" . $leave_type_status . "'
				data-reason='" . str_replace("'","`",$value->leav_reason) . "'
				data-leavetype='" . $value->leav_primary_type_name . "'
				data-present='" . $td12_str . "'
				data-certificate='" . $value->leave_certificate . "'
				data-leaveprtype='" . $td_leav_primary_type_data . "'
				><i class='icon-eye theme-color font-lg'></i></span> " . $certificate_str;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->leave_list_m->count_all(),
			"recordsFiltered" => $this->leave_list_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}
}
