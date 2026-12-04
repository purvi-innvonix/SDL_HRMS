<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class User extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('letter');
		$this->load->model("user_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');

		if (!($this->auth->is_privileged($this->user_m->cnt["privilege_key"], $this->load->get_var("can_view")))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->load->helper("assets");
	}

	public function index() {
		
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
			"child_status" => $cnt_child["cnt_10_9"],
		);

		if (isset($_GET['user_stage']) && !empty($_GET['user_stage']) && $_GET['user_stage'] != "on" ) {
			$data['user_status_get'] = "inactive";
		}

		if (isset($_GET['user_suspend']) && !empty($_GET['user_suspend']) && $_GET['user_suspend'] != "on"  ) {
			$data['user_suspend_get'] = "block";
		}

		$this->load->vars("active_menu_key", "cnt_10_1");
		$data['output_data'] = $output_data;
		$data['main_content'] = "user/index";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	/**
	 * Server-side DataTables JSON source for the user list.
	 * Returns only one page of rows so the page stays fast even with
	 * 1500+ employees (no client-side rendering of the full table).
	 */
	public function ajax_user_list() {
		if (!$this->auth->is_logged_in()) {
			return $this->output->set_content_type('application/json')->set_output(json_encode(array(
				"draw" => 0, "recordsTotal" => 0, "recordsFiltered" => 0, "data" => array(),
			)));
		}

		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$is_admin = $this->auth->is_admin();

		$can_update = $this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_update"));
		$can_delete = $this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"));

		$status_view = $status_edit = false;
		if (isset($cnt_child["cnt_10_9"])) {
			$child_status = $cnt_child["cnt_10_9"];
			$child_status_view = $child_status['childs']['cnt_10_9_1'];
			$child_status_edit = $child_status['childs']['cnt_10_9_3'];
			$status_view = $this->auth->is_privileged($child_status_view["privilege_key"], $child_status_view["privilege_require"]);
			$status_edit = $this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"]);
		}

		$user_status_get = ($this->input->post("user_status") == "inactive") ? "inactive" : NULL;
		$user_suspend_get = ($this->input->post("user_suspend") == "block") ? "block" : NULL;

		$put_link = $cnt["url"] . "newput/";

		$list = $this->user_m->get_datatables_users($user_status_get, $user_suspend_get);
		$filtered = $this->user_m->count_filtered_users($user_status_get, $user_suspend_get);

		/* Preload lookup maps once per request (no per-row queries). */
		$reporting_name_map = get_all_active_users_name_map();
		$salary_class_map = get_all_salary_class_name_map();
		$app_settings_9 = $this->config->item("app_settings_9");

		/* Bulk-load groups only for the users on this page. */
		$page_ids = array();
		foreach ($list as $row) {
			$page_ids[] = $row["uacc_id"];
		}
		$groups_map = $this->user_m->get_groups_for_users($page_ids);

		$data = array();
		$no = intval($this->input->post("start"));

		foreach ($list as $value) {
			$no++;
			$id = $value["uacc_id"];
			$title = implode(' ', array($value["first_name"], $value["last_name"]));

			$user_group_str = NULL;
			if (!empty($groups_map[$id])) {
				foreach ($groups_map[$id] as $group_value) {
					$user_group_str .= "<label class='label label-primary margin-tb-0 margin-lr-2'>" . $group_value["ugrp_name"] . "</label>";
				}
			}

			$edit_str = NULL;
			$delete_str = NULL;
			$active_str = NULL;
			$suspend_str = NULL;
			$temp_put_link = "javascript:;";

			if ($can_update) {
				$temp_put_link = $put_link . $id . "/emp_edit";
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			if ($is_admin || $status_edit) {
				if ($value["uacc_suspend"] || is_null($value["uacc_suspend"])) {
					$suspend_str = "<li><input type='checkbox' class='switch user_unblock' data-on-text='Unblock' data-off-text='Block' id='user_unblock_" . $id . "' data-on-color='success' data-off-color='default'></li>";
				} else {
					$suspend_str = "<li><input type='checkbox' class='switch user_block' data-on-text='Unblock' data-off-text='Block' id='user_block_" . $id . "' data-on-color='success' data-off-color='default' checked='checked'></li>";
				}

				if ($value["uacc_active"]) {
					$active_str = "<li class='user_status_checkbox'><input type='checkbox' class='switch user_inactive' data-on-text='Active' data-off-text='Inactive' id='user_inactive_" . $id . "' data-on-color='success' data-off-color='default' checked='checked'></li>";
				} else {
					$active_str = "<li class='user_status_checkbox'><input type='checkbox' class='switch user_active' data-on-text='Active' data-off-text='Inactive' id='user_active_" . $id . "' data-on-color='success' data-off-color='default'></li>";
				}
			} else if ($status_view) {
				if ($value["uacc_suspend"] || is_null($value["uacc_suspend"])) {
					$suspend_str = "<li><span class='label label-default' style='min-width: 60px;display: inline-block;'>Block</span></li>";
				} else {
					$suspend_str = "<li><span class='label label-success' style='min-width: 60px;display: inline-block;'>Unblock</span></li>";
				}

				if ($value["uacc_active"]) {
					$active_str = "<li><span class='label label-success' style='min-width: 60px;display: inline-block;'>Active</span></li>";
				} else {
					$active_str = "<li><span class='label label-default' style='min-width: 60px;display: inline-block;'>Inactive</span></li>";
				}
			}

			if ($can_delete) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger'><i class='icon-bin font-lg'></i></a></li>";
			}

			$getEmpStatus = NULL;
			if (!empty($app_settings_9)) {
				foreach ($app_settings_9 as $setting_value) {
					if ($setting_value['key'] == $value["uacc_ext_join_status"]) {
						$getEmpStatus = $setting_value['value'];
					}
				}
			}

			$reporting_name = isset($reporting_name_map[$value["uacc_ext_report_to_uacc_fk"]]) ? $reporting_name_map[$value["uacc_ext_report_to_uacc_fk"]] : NULL;
			$salary_class = isset($salary_class_map[$value["uacc_ext_salary_classes"]]) ? $salary_class_map[$value["uacc_ext_salary_classes"]] : NULL;

			$joining_date = $value["uacc_ext_join_date"];
			$current_date = date("jS F Y");
			$date_diff = abs(strtotime($joining_date) - strtotime($current_date));
			$years = floor($date_diff / (365 * 60 * 60 * 24));
			$months = floor(($date_diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
			$date_difference = $years . ".$months";

			$AnniversaryDate = $value["uacc_anniversary_dt"];
			$Anniversary = $AnniversaryDate ? date('d F, Y', strtotime($AnniversaryDate)) : "NA";

			$BirthDate = $value["uacc_dob"];
			$birthdate = $BirthDate ? date('d F, Y', strtotime($BirthDate)) : NULL;

			$uacc_ext_designation_list = $value['uacc_ext_designation_list'];
			$dignDecodeList = json_decode($uacc_ext_designation_list, true);
			$get_desig_date = !empty($dignDecodeList) ? $dignDecodeList[0]['desig_date'] : $joining_date;

			$CurrenDate = date('Y-m-d');
			$month = date("d F, Y", strtotime($get_desig_date));
			$month_1 = new DateTime($get_desig_date);
			$month_2 = new DateTime($CurrenDate);
			$interval = $month_1->diff($month_2);
			$diff_in_months = $interval->y * 12 + $interval->m;

			$employeeInfo = "<table>
<tr><td><b> User name <b></td><td>: " . ucwords($title) . "</td></tr>
<tr><td><b> Reporting Manager </b></td><td>: " . $reporting_name . "</td></tr>
<tr><td><b> Employee Status </b></td><td>: " . $getEmpStatus . "</td></tr>
<tr><td><b> Department Name </b></td><td>: " . $value["dept_name"] . "</td></tr>
<tr><td><b> Current Experience </b></td><td>: " . $value["current_experience"] . " Years" . "</td></tr>
<tr><td><b> Experience in Org. </b></td><td>: " . $date_difference . " Years" . "</td></tr>
<tr><td><b> Last Designation Upgrade </b></td><td>: " . $month . "<b> / </b>" . $diff_in_months . " Months" . "</td></tr></tr>
<tr><td><b> Salary Class </b></td><td>: " . $salary_class . "</td></tr>
<tr><td><b> HRM Card Id </b></td><td>: " . $value["hrm_card_id"] . "</td></tr>
<tr><td><b> BirthDate / Marriage Anniversary Date </b></td><td>: " . $birthdate . " <b> / </b> " . $Anniversary . " </td></tr>
</table>";

			$row = array();
			$row[] = "<td><a data-id='" . $id . "' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a>" . $no . "</td>";
			$row[] = "<td><a href='" . $temp_put_link . "'>" . $value["uacc_email"] . "</a></td>";
			$row[] = "<td><span data-popup='popover' title='<b>User Detail</b>' data-html='true' data-trigger='hover' data-placement='right' data-content=' " . $employeeInfo . " '>" . ucwords($title) . "<span></td>";
			$row[] = "<td>" . $value['desg_name'] . "</td>";
			$row[] = "<td>" . $user_group_str . "</td>";
			$row[] = "<td class='emp_join_date_display' data-order='" . strtotime($value["uacc_ext_join_date"]) . "'>" . date("M j,Y", strtotime($value["uacc_ext_join_date"])) . "</td>";
			$row[] = "<td class='text-left'><ul class='icons-list list_lcons_emp_list'>" . $active_str . $suspend_str . $edit_str . $delete_str . "</ul></td>";

			$data[] = $row;
		}

		$output = array(
			"draw" => intval($this->input->post("draw")),
			"recordsTotal" => $filtered,
			"recordsFiltered" => $filtered,
			"data" => $data,
		);

		return $this->output->set_content_type('application/json')->set_output(json_encode($output));
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('-', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function customAlpha($str) {
		if (!preg_match('/^[a-z \-]+$/i', $str)) {
			$this->form_validation->set_message('customAlpha', 'The {field} field contain only alphabets and space.');
			return false;
		}
		return TRUE;
	}

	public function checkPAN($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			if (!preg_match('/^([a-zA-Z]{5})(\d{4})([a-zA-Z]{1})$/', $str)) {
				$this->form_validation->set_message('checkPAN', 'The {field} field is invalid');
				return false;
			}
		}
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_pan_no', $str);
			$this->db->where('t2.uacc_active ', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('checkPAN', "This pan card no is already used by another employee");
				return False;
			} else {
				return true;
			}
		}
	}

	public function driving_licence_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_driving_licence', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('driving_licence_exists', "This driving licence  no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function uan_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_uan_number', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('uan_exists', "This UAN no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function adhar_card_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			if ($uacc_id != '') {
				$this->db->where_not_in('t1.uacc_id', $uacc_id);
			}
			$this->db->where('t1.uacc_ext_adhaar_card', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('adhar_card_exists', "This adhaar card no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function passport_exists($str = NULL, $uacc_id = NULL) {
		if ($str != '') {
			$this->db->select('t1.*', 't2.*');
			$this->db->where_not_in('t1.uacc_id', $uacc_id);
			$this->db->where('t1.uacc_ext_passport', $str);
			$this->db->where('t2.uacc_active', TRUE);
			$this->db->from('user_accounts_extrainfo t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left join");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('passport_exists', "This passport no is already used by another employee");
				return False;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}

	public function hrmCardIdExists($hrm_card_id = NULL, $uacc_id = NULL, $is_ajax = FALSE) {
		$this->db->select('*');
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where_not_in('uacc_id', $uacc_id);
		}
		$this->db->where('hrm_card_id', $hrm_card_id);
		$this->db->where('uacc_active', TRUE);
		$this->db->from('user_accounts');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
			$first_name = $return_data->first_name;
			$last_name = $return_data->last_name;
			//$this->form_validation->set_message('hrmCardIdExists', "This card id is already assigned to another employee");
			if($is_ajax){
				return "This card id is already in used by ".$first_name." ".$last_name;
			}else{
				$this->form_validation->set_message('hrmCardIdExists', "This card id is already in used by ".$first_name." ".$last_name);
				return False;
			}
		} else {
			if($is_ajax){
				return NULL;
			}
			return true;
		}
	}

	public function EmpIdExists($emp_id = NULL, $uacc_id = NULL) {
		//$emp_id = str_replace("_","",$emp_id);
		$this->db->select('*');
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where_not_in('uacc_id', $uacc_id);
		}
		$this->db->where('emp_id', $emp_id);
		$this->db->where('uacc_active', TRUE);
		$this->db->from('user_accounts');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('EmpIdExists', "This employee id is already assigned to another employee");
			return False;
		} else {
			return true;
		}
	}

	/*
	*get last emp id and check exists or not if exist then increment by one
	*/	
	public function get_new_emp_code(){
		$return_new_emp_code = "";
		$this->db->select("emp_id");
		$this->db->from("user_accounts");
		$this->db->limit(1);
		$this->db->order_by('uacc_id',"DESC");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$result = $sql_query->row();
			$last_emp_id = $result->emp_id;
			$only_last_code = str_replace("EMP-","",$last_emp_id);

			for ($i=1; $i <100 ; $i++) { 
				$new_increment_code = $only_last_code+$i;
				$new_emp_code = "EMP-".$new_increment_code;
				$this->db->select('uacc_id');
				$this->db->where('emp_id', $new_emp_code);
				$this->db->where('uacc_active', TRUE);
				$this->db->from('user_accounts');
				$sql_qu = $this->db->get();
				if($sql_qu->num_rows() == 0){
					break;
				}	
			}
			$return_new_emp_code = $new_emp_code;
		}
		return $return_new_emp_code;
	} 

	public function CandEmailIdExists($email = NULL, $uacc_id = NULL) {
		$this->db->select('*');
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where_not_in('uacc_id', $uacc_id);
		}
		$this->db->where('uacc_personal_email', $email);
		$this->db->where('uacc_active', TRUE);
		$this->db->from('user_accounts');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('CandEmailIdExists', "This email id is used by another employee");
			return False;
		} else {
			return true;
		}
	}

	public function post($id = NULL, $add = NULL) {		
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

		$assets_key = ((isset($this->user_m->cnt["assets_key"]) && !empty($this->user_m->cnt["assets_key"])) ? $this->user_m->cnt["assets_key"] : NULL);
		$is_assets_available = FALSE;
		$assets_list = $attribute_list = array();

		$assets_list = assets_index(NULL, $assets_key);
		if (isset($assets_list) && !empty($assets_list)) {
			$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
			$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
			if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
				$is_assets_available = TRUE;
			}
		}

		if (isset($_POST) & !empty($_POST)) {
			$validation_rules = array(
				array('field' => 'uacc_email', 'label' => 'email address', 'rules' => 'trim|required|callback_CandEmailIdExists'),
				//array('field' => 'user_group[]', 'label' => 'user role', 'rules' => 'trim|required|numeric'),
				array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
				array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
				array('field' => 'emp_id', 'label' => 'employee id', 'rules' => 'trim|required|callback_EmpIdExists'),
				array('field' => 'hrm_card_id', 'label' => 'HRM card id', 'rules' => 'trim|required|callback_hrmCardIdExists'),
				array('field' => 'uacc_active', 'label' => 'user active', 'rules' => 'trim|numeric'),
				array('field' => 'uacc_dob', 'label' => 'date of birth', 'rules' => 'trim|callback_date_check'),
				/* Custom fileds */
				array('field' => 'uacc_ext_designation', 'label' => 'designation', 'rules' => 'trim|required|numeric'),
				array('field' => 'uacc_ext_dept_id', 'label' => 'department', 'rules' => 'trim|required|numeric'),
				array('field' => 'uacc_ext_report_to_uacc_fk', 'label' => 'report to', 'rules' => 'trim|required|numeric'),
				array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|required|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
				array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
				array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim'),
				array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim'),
				array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|callback_checkPAN'),
				array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists'),
				array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|callback_adhar_card_exists'),
				array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists'),
				array('field' => 'uacc_ext_join_date', 'label' => 'join date', 'rules' => 'trim|required|callback_date_check'),
				array('field' => 'uacc_ext_resignation_date', 'label' => 'resignation date', 'rules' => 'trim'),
				array('field' => 'uacc_ext_uan_number', 'label' => 'UAN no', 'rules' => 'trim|numeric|callback_uan_exists'),
				array('field' => 'uacc_ext_salary_classes', 'label' => 'salary class', 'rules' => 'trim|required|numeric'),
				array('field' => 'uacc_ext_salary', 'label' => 'salary(ctc)', 'rules' => 'trim|required|numeric|greater_than[0]'),
				array('field' => 'uacc_ext_next_increment', 'label' => 'next increment', 'rules' => 'trim|required'),
				array('field' => 'next_increment_date', 'label' => 'Next increment date', 'rules' => 'trim|required'),
				array('field' => 'uacc_ext_bank_username', 'label' => 'name', 'rules' => 'trim'),
				array('field' => 'uacc_ext_bank_name', 'label' => 'bank name', 'rules' => 'trim'),
				array('field' => 'uacc_ext_bank_branch_name', 'label' => 'branch name', 'rules' => 'trim'),
				array('field' => 'uacc_ext_bank_acc_no', 'label' => 'a/c no', 'rules' => 'trim|numeric'),
				array('field' => 'uacc_ext_bank_isfc_code', 'label' => 'ifsc code', 'rules' => 'trim'),
				array('field' => 'uacc_ext_join_status', 'label' => 'join status', 'rules' => 'trim|numeric'),
				//array('field' => 'probation_leave', 'label' => 'Leaves', 'rules' => 'trim|required|numeric|callback_lessthanzero'),
				array('field' => 'uacc_ext_deduction_policy', 'label' => 'salary deduction policy', 'rules' => 'trim|numeric'),
				array('field' => 'uacc_ext_deduction_end_date', 'label' => 'deduction end date', 'rules' => 'trim'),
				array('field' => 'uacc_ext_deduction_rate', 'label' => 'deduction rate', 'rules' => 'trim'),
				array('field' => 'uacc_ext_offered_salary', 'label' => 'Offer salary', 'rules' => 'trim|required|numeric'),
				array('field' => 'offer_letter_date', 'label' => 'Offer letter date', 'rules' => 'trim|required'),
				array('field' => 'document_needed', 'label' => 'Document needed', 'rules' => 'trim|required'),

				/* array('field' => '41', 'label' => 'Computer Id', 'rules' => 'trim|required'),
				array('field' => '42', 'label' => 'Keyboard Id', 'rules' => 'trim|required'),
				array('field' => '44', 'label' => 'Mouse Id', 'rules' => 'trim|required'),
				array('field' => '45', 'label' => 'Headphone Id', 'rules' => 'trim|required'),
				array('field' => '46', 'label' => 'HRM Card No', 'rules' => 'trim|required'),
				array('field' => '52', 'label' => 'Computer Name', 'rules' => 'trim|required'),
				array('field' => '53', 'label' => 'Laptop Name', 'rules' => 'trim|required'), */
			);

			if(isset($_POST['uacc_anniversary_dt']) && $_POST['anniversaty_dt'] == 1 ){ /**Validation For Added Anniversary Date */
				array_push($validation_rules, array('field' => 'uacc_anniversary_dt', 'label' => 'Anniversary Date', 'rules' => 'trim|required'));
			} /**End This Function */

			if(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 2 ){
				array_push($validation_rules, array('field' => 'probation_leave', 'label' => 'Leaves', 'rules' => 'trim|required|numeric|callback_lessthanzero'));
			}

			if (!empty($_POST['document_needed']) && ($_POST['document_needed'] == 1) ) {
				array_push($validation_rules, array('field' => 'document_submitted_date', 'label' => 'document submitted date', 'rules' => 'trim|required'));
				array_push($validation_rules, array('field' => 'type_of_document', 'label' => 'type of document', 'rules' => 'trim|required'));
			}

			if (isset($_POST['doc_return_after']) && !empty($_POST['doc_return_after']) && ($_POST['doc_return_after'] == 1) ) {
				array_push($validation_rules, array('field' => 'committed_doc_return_date', 'label' => 'committed document return date', 'rules' => 'trim|required'));
			}

			if ($is_assets_available && isset($attribute_list) && !empty($attribute_list)) {
				foreach ($attribute_list as $attr_key => $attr_value) {
					$field = strval($attr_value["aatb_id"]);
					$label = strval($attr_value["aatb_title"]);
					$rules = strval("trim");
					array_push($validation_rules, array('field' => $field, 'label' => $label, 'rules' => $rules));
				}
			}	
			$this->form_validation->set_rules($validation_rules);
			if ($this->form_validation->run() === true) {

				$modal_data = array(
					"assets_list" => $assets_list,
					"attribute_list" => $attribute_list,
					"is_assets_available" => $is_assets_available,
				);

				/*img upload*/
				$file_upload = true;
				if (isset($_FILES['uacc_ext_default_sign']) && !empty($_FILES['uacc_ext_default_sign']) && strlen($_FILES['uacc_ext_default_sign']['name']) > 0) {

					$config['upload_path'] = FCPATH . $this->config->item("signature_path");
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['encrypt_name'] = false;
					$config['file_ext_tolower'] = true;
					$config['file_name'] = $id . '_' . time();
					// $config['max_size'] = '1024';
					// $config['min_width'] = '300';
					// $config['max_width'] = '300';
					// $config['min_height'] = '120';
					// $config['max_height'] = '120';

					$this->load->library('upload');
					$this->upload->initialize($config, true);

					if (!$this->upload->do_upload('uacc_ext_default_sign')) {
						ucfirst($this->upload->display_errors());
						$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
						$file_upload = false;
					} else {

						$file_upload_data = $this->upload->data();
						$modal_data['uacc_ext_default_sign'] = $file_upload_data;
					}

				}
				if (isset($_FILES['profile_picture']) && !empty($_FILES['profile_picture']) && strlen($_FILES['profile_picture']['name']) > 0) {

					$config['upload_path'] = FCPATH . $this->config->item("profile_path");
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['encrypt_name'] = false;
					$config['file_name'] = $id . '_' . time();
					$config['file_ext_tolower'] = true;
					// $config['max_size'] = '1024';
					// $config['min_width'] = '300';
					// $config['max_width'] = '300';
					// $config['min_height'] = '120';
					// $config['max_height'] = '120';

					$this->load->library('upload');
					$this->upload->initialize($config, true);

					if (!$this->upload->do_upload('profile_picture')) {
						ucfirst($this->upload->display_errors());
						$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
						$file_upload = false;
					} else {

						$file_upload_data = $this->upload->data();
						$modal_data['profile_picture'] = $file_upload_data;
					}

				}

				if ($file_upload) {					
					if ($this->user_m->post($modal_data)) {
						$this->load->model("administrative/email_temp_m");
						$this->load->library('parser');
						// $this->session->set_flashdata($this->auth->get_messages_array());
						$email_template = $this->email_temp_m->index(NULL, "on_boarding_candidate_email");
						$email_template = $email_template[0];
						$email_data["to"] = array($_POST["uacc_email"]. "@innvonix.com");
						$email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], TRUE);
						$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], TRUE);
						$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

						if (!send_email_dynamic($email_data)) {
							$this->auth->set_error_message("Something went to wrong in email sending");
							$is_register_error = true;
						}
						redirect(base_url() . "user/");
					} else {
						$is_register_error = TRUE;
						$email_template = NULL ;
					}
				}
			} else {
				$this->auth->set_error_message("Please Correct the form error");
				$is_register_error = true;
			}
		}

		$this->load->model("designation_m");
		$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();
		$this->load->model("salary/classes_m");
		$output_data['get_classes_list'] = $this->classes_m->index();

		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;
		$output_data["candidate_data"] = get_candidate_data($id);
		$output_data["new_emp_code"] = $this->get_new_emp_code();

		if (!isset($add) && empty($add)) {
			$output_data["profile_data"] = array(
				"user_accounts" => get_user_profile($id),
				"uacc_group" => $this->auth_m->get_user_groups($id),
				"probation_leave" => get_probation_leave($id),

			);
		}

		$output_data["candidate_work_exp"] = get_work_exp($id);
		$output_data["candidate_qualification"] = get_qualification($id);
		$output_data["cand_id"] = $id;

		if (isset($output_data["profile_data"]['user_accounts']['uacc_cand_id'])) {
			$output_data['candidate_work_exp'] = get_work_exp($output_data["profile_data"]['user_accounts']['uacc_cand_id']);
			$output_data['candidate_qualification'] = get_qualification($output_data["profile_data"]['user_accounts']['uacc_cand_id']);
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$this->load->vars("active_menu_key", "cnt_10_2");
		$data['output_data'] = $output_data;
		$data['main_content'] = "user/newpost";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function newpost() {
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			$assets_key = ((isset($this->user_m->cnt["assets_key"]) && !empty($this->user_m->cnt["assets_key"])) ? $this->user_m->cnt["assets_key"] : NULL);
			$is_assets_available = FALSE;
			$assets_list = $attribute_list = array();

			$assets_list = assets_index(NULL, $assets_key);
			if (isset($assets_list) && !empty($assets_list)) {
				$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
				$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
				if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
					$is_assets_available = TRUE;
				}
			}
			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'uacc_email', 'label' => 'email address', 'rules' => 'trim|required'),
					array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
					array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
					array('field' => 'emp_id', 'label' => 'employee id', 'rules' => 'trim|required|callback_EmpIdExists'),
					array('field' => 'hrm_card_id', 'label' => 'HRM card id', 'rules' => 'trim|required|callback_hrmCardIdExists'),
					array('field' => 'uacc_active', 'label' => 'user active', 'rules' => 'trim|numeric'),
					/* Custom fileds */
					array('field' => 'uacc_ext_designation', 'label' => 'designation', 'rules' => 'trim|required|numeric'),
					array('field' => 'uacc_ext_dept_id', 'label' => 'department', 'rules' => 'trim|required|numeric'),
					array('field' => 'uacc_ext_report_to_uacc_fk', 'label' => 'report to', 'rules' => 'trim|required|numeric'),
					array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
					array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
					array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim'),
					array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim'),
					array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|callback_checkPAN'),
					array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists'),
					array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|callback_adhar_card_exists'),
					array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists'),
					array('field' => 'uacc_ext_join_date', 'label' => 'join date', 'rules' => 'trim|required|callback_date_check'),
					array('field' => 'uacc_ext_resignation_date', 'label' => 'resignation date', 'rules' => 'trim'),
					array('field' => 'uacc_ext_uan_number', 'label' => 'UAN no', 'rules' => 'trim|numeric|callback_uan_exists'),
					array('field' => 'uacc_ext_salary_classes', 'label' => 'salary class', 'rules' => 'trim|required|numeric'),
					array('field' => 'uacc_ext_salary', 'label' => 'salary(ctc)', 'rules' => 'trim|required|numeric|greater_than[0]'),
					array('field' => 'uacc_ext_next_increment', 'label' => 'next increment', 'rules' => 'trim|required'),
					array('field' => 'next_increment_date', 'label' => 'Next increment date', 'rules' => 'trim|required'),
					array('field' => 'uacc_ext_bank_username', 'label' => 'name', 'rules' => 'trim'),
					array('field' => 'uacc_ext_bank_name', 'label' => 'bank name', 'rules' => 'trim'),
					array('field' => 'uacc_ext_bank_branch_name', 'label' => 'branch name', 'rules' => 'trim'),
					array('field' => 'uacc_ext_bank_acc_no', 'label' => 'a/c no', 'rules' => 'trim|numeric'),
					array('field' => 'uacc_ext_bank_isfc_code', 'label' => 'ifsc code', 'rules' => 'trim'),
					array('field' => 'uacc_ext_join_status', 'label' => 'join status', 'rules' => 'trim|numeric'),
					//array('field' => 'probation_leave', 'label' => 'Leaves', 'rules' => 'trim|required|numeric|callback_lessthanzero'),
					array('field' => 'uacc_ext_deduction_policy', 'label' => 'salary deduction policy', 'rules' => 'trim|numeric'),
					array('field' => 'uacc_ext_deduction_end_date', 'label' => 'deduction end date', 'rules' => 'trim'),
					array('field' => 'uacc_ext_deduction_rate', 'label' => 'deduction rate', 'rules' => 'trim'),
					array('field' => 'uacc_ext_offered_salary', 'label' => 'Offer salary', 'rules' => 'trim|required|numeric'),
					array('field' => 'offer_letter_date', 'label' => 'Offer letter date', 'rules' => 'trim|required'),
					array('field' => 'document_needed', 'label' => 'Document needed', 'rules' => 'trim|required'),
				);

				if(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 2 ){
					array_push($validation_rules, array('field' => 'probation_leave', 'label' => 'Leaves', 'rules' => 'trim|required|numeric|callback_lessthanzero'));
				}
				if(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 3 ){
					array_push($validation_rules, array('field' => 'intern_leave', 'label' => 'Leaves', 'rules' => 'trim|required|numeric|callback_lessthanzero'));
				}

				if(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 1 ){
					array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'Confirmation Date', 'rules' => 'trim|required|numeric'));
				}
	
				if (!empty($_POST['document_needed']) && ($_POST['document_needed'] == 1) ) {
					array_push($validation_rules, array('field' => 'document_submitted_date', 'label' => 'document submitted date', 'rules' => 'trim|required'));
					array_push($validation_rules, array('field' => 'type_of_document', 'label' => 'type of document', 'rules' => 'trim|required'));
				}
	
				if (isset($_POST['doc_return_after']) && !empty($_POST['doc_return_after']) && ($_POST['doc_return_after'] == 1) ) {
					array_push($validation_rules, array('field' => 'committed_doc_return_date', 'label' => 'committed document return date', 'rules' => 'trim|required'));
				}

				/**Added to nims step to not check this validation */
				if(isset($_POST['vyear']) && !empty($_POST['vyear'])){
					array_push($validation_rules, array('field' => 'vyear', 'label' => 'Year', 'rules' => 'trim|required'));
				}

				if(isset($_POST['vmonth']) && !empty($_POST['vmonth'])){
					array_push($validation_rules, array('field' => 'vmonth', 'label' => 'Month', 'rules' => 'trim|required'));
				}

				if ($is_assets_available && isset($attribute_list) && !empty($attribute_list)) {
					foreach ($attribute_list as $attr_key => $attr_value) {
						$field = strval($attr_value["aatb_id"]);
						$label = strval($attr_value["aatb_title"]);
						$rules = strval("trim");
						array_push($validation_rules, array('field' => $field, 'label' => $label, 'rules' => $rules));
					}
				}
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {

					$modal_data = array(
						"assets_list" => $assets_list,
						"attribute_list" => $attribute_list,
						"is_assets_available" => $is_assets_available,
					);

					/*img upload*/
					$file_upload = true;

					if (isset($_FILES['profile_picture']) && !empty($_FILES['profile_picture']) && strlen($_FILES['profile_picture']['name']) > 0) {

						$config['upload_path'] = FCPATH . $this->config->item("profile_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = true;
						$config['file_ext_tolower'] = true;
						// $config['max_size'] = '1024';
						// $config['min_width'] = '300';
						// $config['max_width'] = '300';
						// $config['min_height'] = '120';
						// $config['max_height'] = '120';

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('profile_picture')) {
							ucfirst($this->upload->display_errors());
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {

							$file_upload_data = $this->upload->data();
							$modal_data['profile_picture'] = $file_upload_data;
						}
					}

					if ($file_upload) {
						if ($this->user_m->post($modal_data)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url() . "user/");
						} else {
							$is_register_error = true;
						}
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->load->model("designation_m");
		$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();
		$this->load->model("salary/classes_m");
		$output_data['get_classes_list'] = $this->classes_m->index();

		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;
		$output_data["new_emp_code"] = $this->get_new_emp_code();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$this->load->vars("active_menu_key", "cnt_10_2");
		$data['output_data'] = $output_data;
		$data['main_content'] = "user/newpostemp";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function newput($profile_id = NULL, $edit_type = NULL) {
		// echo "designation_upgrade_letter_temp : <pre>";print_r($_POST);exit;
		// uacc_ext_report_to_uacc_fk
		// cand_email


		$UserEmail = $_POST['uacc_ext_report_to_uacc_fk'];
		$Reporting_userid = $_POST['uacc_ext_report_to_uacc_fk'];
		
		// if($Reporting_userid){
		// 	$_SESSION['uacc_email']=$_POST['uacc_email'];
		// }
		$uacc_id = $_POST['user_id'];

		$this->db->select('*');
		$this->db->from('user_accounts_extrainfo');
		$this->db->where('uacc_id',$uacc_id);
		$this->db->where('uacc_ext_report_to_uacc_fk',$Reporting_userid);
		$query= $this->db->get();
		
		// $this->db->select('uacc_email');
		// $this->db->from('user_accounts');
		// $this->db->where('uacc_id',$Reporting_userid);
		// $query= $this->db->get();

		if(count($query->result()) > 0){
		}
		else
		{
			if(isset($UserEmail) && !empty($UserEmail))
			{
				// // use mail happy 
					  $email_data["to"] = $UserEmail;
					  $email_data["subject"] = 'Reporting Manager Change Notification';
					  $email_data["message"] = "Hello Reporting Manager has been change ";
					  // commented code parth for mail sending
					//   if (!send_email_dynamic($email_data)) {
					// 	  $this->auth->set_error_message("Something went to wrong in email sending");
					//   }

					  $this->load->model("administrative/email_temp_m");
					  $this->load->library('parser');

					  //$email_template = $this->email_temp_m->index($email_send_type);
					  $email_template = $this->email_temp_m->index(NULL, $email_type_key);
					  $email_template = $email_template[0];
					  $email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $leav_apply_data, TRUE);
					  $email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $leav_apply_data, TRUE);
					  $email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);
					  
					$this->db->select('uacc_email');
					$this->db->from('user_accounts');
					$this->db->where('uacc_id',$Reporting_userid);
					$query= $this->db->get();
					$query_result=$query->result();
					// $user= $query_result->uacc_email;

		
                   // reporting manager akshay
					$email_data["to"] = array($query_result["uacc_email"]);
					$email_data["subject"] = 'Reporting Manager Change Notification';
					$email_data["message"] = "Hello Reporting Manager has been change ";
					// if (!send_email_dynamic($email_data)) {
					// 	$this->auth->set_error_message("Something went to wrong in email sending");
					// }
						
					$email_data["to"] = array($query_result["uacc_email"]);
					$email_data["subject"] = 'Reporting Manager change ';
					$email_data["message"] = "Hello Reporting Manager has been change this is your new reporting manager ";
					// if (!send_email_dynamic($email_data)) {
					// 	$this->auth->set_error_message("Something went to wrong in email sending");
					// }
			}
			// $this->session->unset_userdata($_SESSION['uacc_email']);
		}
		
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];
		$is_admin = $this->auth->is_admin();

		$message = NULL;
		$is_success = FALSE;
		$designUpgrade = FALSE;
		$trainingLetter = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			$profile_data = array();
			$page_title = NULL;

			if (!isset($profile_id) || is_null($profile_id) || empty($profile_id)) {
				redirect(base_url_cnt());
			}
			if ($this->auth->is_user_exits($profile_id)) {
				$user_id = $profile_id;
			} else {
				$this->auth->set_error_message("A Request user not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url_cnt());
			}

			$assets_key = 'cnt_10';
			$is_assets_available = FALSE;
			$assets_list = $attribute_list = array();

			$assets_list = assets_index(NULL, $assets_key);
			if (isset($assets_list) && !empty($assets_list)) {
				$assets_list_column_asst_module_type = array_column($assets_list, "asst_id");
				$attribute_list = assets_attribute(NULL, $assets_list_column_asst_module_type);
				if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
					$is_assets_available = TRUE;
				}
			}

			if (isset($_POST) && !empty($_POST)) {

				if (isset($_POST['emp_edit']) && $_POST['emp_edit'] == 1) {
					if($is_admin){
						$validation_rules = array(
							array('field' => 'user_group[]', 'label' => 'user role', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_join_date', 'label' => 'join date', 'rules' => 'trim|required'),
							array('field' => 'emp_id', 'label' => 'employee id', 'rules' => 'trim|required|callback_EmpIdExists[' . $profile_id . ']'),
							array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
							array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
							array('field' => 'cand_email', 'label' => 'email id', 'rules' => 'trim|required|callback_CandEmailIdExists[' . $profile_id . ']'),
							array('field' => 'uacc_ext_designation', 'label' => 'designation', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_dept_id', 'label' => 'department', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_report_to_uacc_fk', 'label' => 'report to', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
							array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
							array('field' => 'uacc_gender', 'label' => 'Gender', 'rules' => 'trim|required'),
							array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim'),
							array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim'),
							array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|callback_checkPAN[' . $profile_id . ']'),
							array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists[' . $profile_id . ']'),
							array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|required|callback_adhar_card_exists[' . $profile_id . ']'),
							array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists[' . $profile_id . ']'),
							array('field' => 'uacc_ext_resignation_date', 'label' => 'resignation date', 'rules' => 'trim'),
							array('field' => 'uacc_ext_uan_number', 'label' => 'UAN no', 'rules' => 'trim|numeric|callback_uan_exists[' . $profile_id . ']'),
							array('field' => 'uacc_ext_bank_username', 'label' => 'name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_name', 'label' => 'bank name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_branch_name', 'label' => 'branch name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_acc_no', 'label' => 'a/c no', 'rules' => 'trim|numeric'),
							array('field' => 'uacc_ext_bank_isfc_code', 'label' => 'isfc code', 'rules' => 'trim'),
							array('field' => 'uacc_ext_join_status', 'label' => 'join status', 'rules' => 'trim|numeric'),
						);
					}else{
						$validation_rules = array(
							array('field' => 'uacc_ext_designation', 'label' => 'designation', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_dept_id', 'label' => 'department', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_report_to_uacc_fk', 'label' => 'report to', 'rules' => 'trim|required|numeric'),
							array('field' => 'uacc_ext_bank_username', 'label' => 'name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_name', 'label' => 'bank name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_branch_name', 'label' => 'branch name', 'rules' => 'trim'),
							array('field' => 'uacc_ext_bank_acc_no', 'label' => 'a/c no', 'rules' => 'trim|numeric'),
							array('field' => 'uacc_ext_bank_isfc_code', 'label' => 'isfc code', 'rules' => 'trim'),
							array('field' => 'uacc_ext_join_status', 'label' => 'join status', 'rules' => 'trim|numeric'),
						);
					}
					
					if(isset($_POST['uacc_anniversary_dt']) && $_POST['anniversaty_dt'] == 1 ){ /**Validation For Added Anniversary Date */
						array_push($validation_rules, array('field' => 'uacc_anniversary_dt', 'label' => 'Anniversary Date', 'rules' => 'trim|required'));
					} /**End This Function */

					if ( isset($_POST['uacc_active']) && !empty($_POST['uacc_active'])) {
						array_push($validation_rules, array('field' => 'hrm_card_id', 'label' => 'HRM card id', 'rules' => 'trim|required|callback_hrmCardIdExists[' . $profile_id . ']'));
					}else{
						array_push($validation_rules, array('field' => 'hrm_card_id', 'label' => 'HRM card id', 'rules' => 'trim|required'));
					}

					if (isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 1) {
						array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'confirmation date', 'rules' => 'trim|required'));
					}elseif(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 2){
						//array_push($validation_rules, array('field' => 'uacc_ext_probation_date', 'label' => 'probation date', 'rules' => 'trim|required'));
						array_push($validation_rules, array('field' => 'probation_leave', 'label' => 'probation leave', 'rules' => 'trim|required'));
					}

					/* if(isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 1 && empty($_POST['doc_return_after']) && is_numeric($_POST['doc_return_after'])){
						array_push($validation_rules, array('field' => 'doc_return_date', 'label' => 'document return date', 'rules' => 'trim|required'));
					} */
					if ($_POST['probation_leave'] != '') {
						array_push($validation_rules, array('field' => 'probation_leave', 'label' => 'Leave', 'rules' => 'trim|required|numeric|callback_lessthanzero'));
					}

					if($is_admin){
						if (isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 1) {
							$join_date = $_POST['uacc_ext_join_date'];
							if(isset($_POST['uacc_ext_confirmation_date']) && !empty($_POST['uacc_ext_confirmation_date'])){
								array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'confirmation date', 'rules' => 'trim|required|callback_compareDate[' . $join_date . ']'));
							}else{
								array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'confirmation date', 'rules' => 'trim|required'));
							}
						}
					}else{
						if (isset($_POST['uacc_ext_join_status']) && $_POST['uacc_ext_join_status'] == 1) {
							$user_old_data = get_user_profile($profile_id);
							$user_join_date = $user_old_data['uacc_ext_join_date'];
							$user_join_date = DateTime::createFromFormat('Y-m-d', $user_join_date);
							$user_join_date = $user_join_date->format("d-m-Y");
							if(isset($_POST['uacc_ext_confirmation_date']) && !empty($_POST['uacc_ext_confirmation_date'])){
								array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'confirmation date', 'rules' => 'trim|required|callback_compareDate[' . $user_join_date . ']'));
							}else{
								array_push($validation_rules, array('field' => 'uacc_ext_confirmation_date', 'label' => 'confirmation date', 'rules' => 'trim|required'));
							}
						}
					}
				} else {
					$validation_rules = array(
						array('field' => 'first_name', 'label' => 'first Name', 'rules' => 'trim|required|callback_customAlpha'),
						array('field' => 'last_name', 'label' => 'last Name', 'rules' => 'trim|required|callback_customAlpha'),
						// /* Custom fileds */
						array('field' => 'cand_email', 'label' => 'email id', 'rules' => 'trim|required|callback_CandEmailIdExists[' . $profile_id . ']'),
						array('field' => 'uacc_ext_contact_no1', 'label' => 'contact number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
						array('field' => 'uacc_ext_contact_no2', 'label' => 'alternate number', 'rules' => 'trim|regex_match[/^\+?1?[\s\-]?\(?[0-9]{3}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{4}$/]'),
						array('field' => 'uacc_ext_add1', 'label' => 'permanent address', 'rules' => 'trim'),
						array('field' => 'uacc_ext_add2', 'label' => 'local address', 'rules' => 'trim'),
						array('field' => 'uacc_ext_pan_no', 'label' => 'PAN number', 'rules' => 'trim|required|callback_checkPAN[' . $profile_id . ']'),
						array('field' => 'uacc_ext_driving_licence', 'label' => 'driving licence', 'rules' => 'trim|callback_driving_licence_exists[' . $profile_id . ']'),
						array('field' => 'uacc_ext_adhaar_card', 'label' => 'aadhar card no', 'rules' => 'trim|requiredcallback_adhar_card_exists[' . $profile_id . ']'),
						array('field' => 'uacc_ext_passport', 'label' => 'passport no', 'rules' => 'trim|callback_passport_exists[' . $profile_id . ']'),
					);
				}

				if (isset($_POST['emp_edit']) && $_POST['emp_edit'] == 1) {
					if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
						array_push($validation_rules, array('field' => 'uacc_ext_salary_classes', 'label' => 'salary class', 'rules' => 'trim|required|numeric'));
						array_push($validation_rules, array('field' => 'uacc_ext_salary', 'label' => 'salary(ctc)', 'rules' => 'trim|required|numeric'));
						array_push($validation_rules, array('field' => 'uacc_ext_next_increment', 'label' => 'next increment', 'rules' => 'trim|required'));
						array_push($validation_rules, array('field' => 'uacc_ext_deduction_rate', 'label' => 'deduction rate', 'rules' => 'trim'));
						array_push($validation_rules, array('field' => 'uacc_ext_deduction_policy', 'label' => 'salary deduction policy', 'rules' => 'trim|numeric'));
						array_push($validation_rules, array('field' => 'uacc_ext_deduction_end_date', 'label' => 'deduction end date', 'rules' => 'trim'));
					}
				}

				if ($is_assets_available && isset($attribute_list) && !empty($attribute_list)) {
					foreach ($attribute_list as $attr_key => $attr_value) {
						$field = strval($attr_value["aatb_id"]);
						$label = strval($attr_value["aatb_title"]);
						$rules = strval("trim");
						array_push($validation_rules, array('field' => $field, 'label' => $label, 'rules' => $rules));
					}
				}
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					$modal_data = array(
						"assets_list" => $assets_list,
						"attribute_list" => $attribute_list,
						"is_assets_available" => $is_assets_available,
						"user_id" => $user_id,
					);

					/*img upload*/
					$file_upload = true;
					if (isset($_FILES['uacc_ext_default_sign']) && !empty($_FILES['uacc_ext_default_sign']) && strlen($_FILES['uacc_ext_default_sign']['name']) > 0) {

						$config['upload_path'] = FCPATH . $this->config->item("signature_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = false;
						$config['file_ext_tolower'] = true;
						$config['file_name'] = $user_id . '_' . time();

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('uacc_ext_default_sign')) {
							ucfirst($this->upload->display_errors());
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {

							$file_upload_data = $this->upload->data();
							$modal_data['uacc_ext_default_sign'] = $file_upload_data;
						}

					}
					if (isset($_FILES['profile_picture']) && !empty($_FILES['profile_picture']) && strlen($_FILES['profile_picture']['name']) > 0) {

						$config['upload_path'] = FCPATH . $this->config->item("profile_path");
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['encrypt_name'] = false;
						$config['file_ext_tolower'] = true;
						$config['file_name'] = $user_id . '_' . time();

						$this->load->library('upload');
						$this->upload->initialize($config, true);

						if (!$this->upload->do_upload('profile_picture')) {
							ucfirst($this->upload->display_errors());
							$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
							$file_upload = false;
						} else {

							$file_upload_data = $this->upload->data();
							$modal_data['profile_picture'] = $file_upload_data;
						}

					}

					//Letter generate
					//For Training Letter Generate, Get Old Data
					if (isset($_POST['emp_edit']) && $_POST['emp_edit'] == 1) {
						if( (isset($_POST['training_letter_temp']) && !empty($_POST['training_letter_temp'])) || (isset($_POST['confirmation_letter_temp']) && !empty($_POST['confirmation_letter_temp'])) ){
							$trainingLetter = TRUE;
							$get_user_status_data = get_user_status($profile_id);
						}

						//For Designation Upgrade letter, Get Old Data
						if((isset($_POST['designation_upgrade_letter_temp']) && !empty($_POST['designation_upgrade_letter_temp']))){
							$designUpgrade = TRUE;
							$get_old_data = get_user_profile($profile_id);
						}
					}

					if ($file_upload) {
						if ($this->user_m->update_basic_detail($modal_data)) {
							$this->session->set_flashdata($this->auth->get_messages_array());
							if (isset($_POST['emp_edit']) && $_POST['emp_edit'] == 1) {
								//For Training Letter Generate
								if($trainingLetter){
									$user_status_data = $get_user_status_data['uacc_ext_join_status'];
									$post_uacc_ext_join_status = $this->input->post("uacc_ext_join_status");
				
									//On Probation from Training letter generation 
									if($user_status_data == intval(3) && $post_uacc_ext_join_status == intval(2) && isset($_POST['training_letter_temp']) && !empty($_POST['training_letter_temp'])){
										$training_letter_temp = $this->input->post("training_letter_temp");
										$to_date_letter = $this->input->post("training_to_date_letter");
										$traing_letter_response = $this->training_letter_generate($profile_id, $training_letter_temp, $to_date_letter);
										$training_success = $traing_letter_response['is_success'];
										$training_message = $traing_letter_response['message'];
										if(!$training_success){
											$this->auth->set_error_message($training_message);
											$this->session->set_flashdata($this->auth->get_messages_array());
											redirect(base_url() . "user/newput/".$profile_id."/emp_edit");
											return false;
										}
									}else if($user_status_data == intval(2) && $post_uacc_ext_join_status == intval(1) && isset($_POST['confirmation_letter_temp']) && !empty($_POST['confirmation_letter_temp'])){
										$confirmation_letter_temp = $this->input->post("confirmation_letter_temp");
										$to_date_letter = $this->input->post("confirmation_to_date_letter");
										$confirmation_letter_response = $this->confirmation_letter_generate($profile_id, $confirmation_letter_temp, $to_date_letter);
										$confirmation_success = $confirmation_letter_response['is_success'];
										$confirmation_message = $confirmation_letter_response['message'];
										if(!$confirmation_success){
											$this->auth->set_error_message($confirmation_message);
											$this->session->set_flashdata($this->auth->get_messages_array());
											redirect(base_url() . "user/newput/".$profile_id."/emp_edit");
											return false;
										}
									}
								}

								//For Designation letter generate
								if($designUpgrade){
									$old_uacc_ext_designation = intval($get_old_data['uacc_ext_designation']);
									$current_uacc_ext_designation = intval($this->input->post("uacc_ext_designation"));
									if($old_uacc_ext_designation != $current_uacc_ext_designation){
										$desig_upgrade_temp = $this->input->post("designation_upgrade_letter_temp");
										$to_date_letter = $this->input->post("designation_to_date_letter");
										$desig_upgrade_letter_response = $this->designation_upgrade_letter_generate($profile_id, $desig_upgrade_temp, NULL, NULL, $to_date_letter);
										$desig_upgrade_success = $desig_upgrade_letter_response['is_success'];
										$desig_upgrade_message = $desig_upgrade_letter_response['message'];
										if(!$desig_upgrade_success){
											$this->auth->set_error_message($desig_upgrade_message);
											$this->session->set_flashdata($this->auth->get_messages_array());
											redirect(base_url() . "user/newput/".$profile_id."/emp_edit");
											return false;
										}
									}
								}
								redirect(base_url() . "user/");
							} else {
								redirect(base_url() . "profile/view/");
							}

						}
					}

				} else {
					$this->auth->set_error_message("Correct the form error");
				}
			}

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$profile_data = array(
			"user_accounts" => get_user_profile($user_id),
			"uacc_group" => $this->auth_m->get_user_groups($user_id),
			"probation_leave" => get_probation_leave($user_id),
			"intern_leave" => get_intern_leave($user_id),
		);

		/*Check performance_appraisal applicable in current month*/
		$credited_salary;
		$current_appraisal_month_details;
		$current_appraisal_month_details = $this->user_m->check_user_appraisal_month($user_id);
		$output_data["current_appraisal_month_details"] = $current_appraisal_month_details;
		if(!empty($current_appraisal_month_details)){
			$credited_salary = $this->user_m->check_credited_salary($current_appraisal_month_details->spap_applicable_date);
		}
		$output_data["credited_salary"] = $credited_salary;
		/*End code*/

		$this->load->model("designation_m");
		$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();
		$this->load->model("salary/classes_m");
		$output_data['get_classes_list'] = $this->classes_m->index();
		$this->load->model("candidate/candidate_m");
		$output_data['offer_letter_templates_list'] = $this->candidate_m->offer_letter_templates_list();
		$output_data['profile_data'] = $profile_data;
		$output_data["assets_list"] = $assets_list;
		$output_data["attribute_list"] = $attribute_list;
		$output_data["is_assets_available"] = $is_assets_available;
		$output_data['is_skill_available'] = $this->user_m->getExitsSkills($user_id);

		$cand_id = $output_data['profile_data']['user_accounts']['uacc_cand_id'];
		/*$output_data["assign_asset_data"] = get_asset_list($id ,$profile_id);
		$output_data["asset_data_user"] = $this->user_m->getAsset($profile_id);
		$output_data["asset_data_display"] = $this->user_m->getAssetDisplayData($profile_id);*/

		$output_data["candidate_work_exp"] = get_work_exp($user_id);
		$output_data["candidate_qualification"] = get_qualification($user_id);
		$output_data["candidate_cred"] = get_credentials($user_id);
		$output_data["user_current_year_get"] = $this->user_m->user_current_year_get($user_id);
		$output_data["edit_type"] = $edit_type;
		$output_data["user_reporting_user_list"] = $this->user_m->check_reporting_user($user_id);
		$output_data["current_user_id"] = $this->user_m->current_user['uacc_id'];
		$output_data["getConfirmationQuestions"] = $this->user_m->getConfirmationQuestions($user_id);
		$output_data["getExtensionQuestions"] = $this->user_m->getExtensionQuestions($user_id);
		// echo '<pre>';
		// print_r($output_data);exit;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
			"child_status" => $cnt_child["cnt_10_9"],
		);
		$this->load->vars(array(
			"active_menu_key" => "cnt_10_3",
			"is_active_menu_update" => TRUE,
		));
		$data['output_data'] = $output_data;
		$data['main_content'] = "user/newputemp2";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function compareDate($uacc_ext_confirmation_date, $uacc_ext_join_date) {
		$uacc_ext_join_date_end = DateTime::createFromFormat('d-m-Y', $uacc_ext_join_date);
		$uacc_ext_join_date_end->modify('+5 month');
		$uacc_ext_confirmation_date = DateTime::createFromFormat('d-m-Y', $uacc_ext_confirmation_date);

		if ($uacc_ext_confirmation_date->format('Y-m-d') >= $uacc_ext_join_date_end->format('Y-m-d')) {
			return True;
		} else {
			$this->form_validation->set_message('compareDate', 'Confirmation date should be more than 5 month of join date.');
			return False;
		}
		// $this->form_validation->set_message('compareDate', var_dump($uacc_ext_join_date_end));
		// return false;
	}

	public function lessthanzero($str) {
		if ($str < 0) {
			$this->form_validation->set_message('lessthanzero', 'The {field} field should not be less than zero.');
			return false;
		}
		return TRUE;
	}

	public function deleteWorkExp($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($id) && !is_null($id)) {
				if ($this->user_m->delete_work_exp($id)) {
					$message = "Work experience has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing work experience";
				}
			} else {
				$message = "work experience has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function deleteQualification($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($id) && !is_null($id)) {
				if ($this->user_m->delete_qualification($id)) {
					$message = "Education qualification has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing education qualification";
				}
			} else {
				$message = "Education qualification has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function addQualification() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->user_m->add_qualification();
				if ($id) {
					$message = "Education qualification has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding education qualification";
				}
			} else {
				$message = "Education qualification has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	public function deleteCredentials($id = NULL) {
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($id) && !is_null($id)) {
				if ($this->user_m->delete_Credentials($id)) {
					$message = "Credentials has been removed";
					$is_success = TRUE;
				} else {
					$message = "Error into removeing Credentials";
				}
			} else {
				$message = "Credentials has been not found";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
	}

	public function addCredentials() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->user_m->add_Credentials();
				if ($id) {
					$message = "Credentials has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding Credentials";
				}
			} else {
				$message = "Credentials has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	public function addWorkExp() {
		$id = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if (isset($_POST) && !is_null($_POST)) {
				$id = $this->user_m->add_Work_Experience();
				if ($id) {
					$message = "Work Experience has been added";
					$is_success = TRUE;
				} else {
					$message = "Error into adding work experience";
				}
			} else {
				$message = "Work Experience has been not added";
			}
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "id" => $id));
		return;
	}

	
	public function delete($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					if ($this->user_m->delete($id)) {
						$message = "User has been removed";
						$is_success = TRUE;
					} else {
						$message = "User is the reporting person for other employes, please update them first.";
					}
				} else {
					$message = "User has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"))) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
						$this->auth->set_error_message($message);
					}
					$this->user_m->delete($id);
				} else {
					$message = "User has been not found";
					$this->auth->set_error_message($message);
				}
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url() . "user/");
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function put_block($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$child_status_edit = $this->user_m->child["cnt_10_9"]["childs"]["cnt_10_9_3"];
			if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					if ($this->user_m->put_block($id)) {
						$message = "User has been blocked successfully";
						$is_success = TRUE;
					} else {
						$message = "Error into blocking user";
					}
				} else {
					$message = "User has been not found";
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

	public function put_unblock($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$child_status_edit = $this->user_m->child["cnt_10_9"]["childs"]["cnt_10_9_3"];
			if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					if ($this->user_m->put_unblock($id)) {
						$message = "User has been unblocked successfully";
						$is_success = TRUE;
					} else {
						$message = "Error into blocking user";
					}
				} else {
					$message = "User has been not found";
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

	public function put_active() {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$child_status_edit = $this->user_m->child["cnt_10_9"]["childs"]["cnt_10_9_3"];
			if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
				$id = intval($_POST['id']);
			    $hrm_card_id = trim($_POST['hrm_card_id']);
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					$already_entry = $this->hrmCardIdExists($hrm_card_id, $id, TRUE);	
					if($already_entry){
						$message = $already_entry;
					}else{
						if ($this->user_m->put_active($id)) {
							$message = "User has been activated successfully";
							$is_success = TRUE;
						} else {
							$message = "Error into activating user";
						}
					}
				} else {
					$message = "User has been not found";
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

	public function getUserListofReportingEmp() {
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$child_status_edit = $this->user_m->child["cnt_10_9"]["childs"]["cnt_10_9_3"];
			if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
				if (isset($_POST['id']) && !is_null($_POST['id']) && !empty($_POST['id'])) {
					$id = $_POST['id'];
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					/*Check and get reporting employee*/
					$return_data = $this->user_m->check_reporting_user($id);
					if (!empty($return_data)) {
						$is_success = TRUE;
						$message = "Please first change reporting employees";
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message,'data' => $return_data));
						return;
						exit;
					}else{
						$is_success = TRUE;
					}
					/*End reporting employee*/
				} else {
					$message = "User has been not found";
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

	public function put_inactive() {
		$message = NULL;
		$is_success = FALSE;
		$pre_report_user = "";
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$child_status_edit = $this->user_m->child["cnt_10_9"]["childs"]["cnt_10_9_3"];
			if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
				if (isset($_POST['id']) && !is_null($_POST['id']) && !empty($_POST['id'])) {
					$id = $_POST['id'];
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					/*Check and get reporting employee*/
					$return_data = $this->user_m->check_reporting_user($id);
					if (!empty($return_data)) {
						$message = "Please first change reporting employees";
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message,'data' => $return_data));
						return;
						exit;
					}
					/*End reporting employee*/

					//if pass leaving date then find for reporting person
					if(!empty($_POST['emp_leaving_date']) || !empty($_POST['other_reason']) ){
						$pre_report_user = $this->user_m->pre_report_user($id);
					}	
					//$get_admin_details = $this->user_m->get_admin_details();

					if ($this->user_m->put_inactive($id)) {
						$message = "User has been inactivated successfully";
						$is_success = TRUE;
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message, 'pre_report_user' => $pre_report_user));
						exit;
					} else {
						$message = "User is the reporting person for other employes, please update them first.";
					}
				} else {
					$message = "User has been not found";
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

	public function get_report_to_user($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($id) && !is_null($id)) {
				$modal_data = $this->user_m->get_report_to_user($id);
				if (isset($modal_data) && !empty($modal_data)) {
					if (isset($modal_data["is_success"]) && $modal_data["is_success"]) {
						$return_data = $modal_data["return_data"];
						$is_success = TRUE;
					} else {
						$message = $this->user_m->message;
					}
				} else {
					$message = "Server encounter an error";
				}
			} else {
				$message = "Designation information not found";
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function generate_employeeForm_pdf($user_id = NULL) {
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];

		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {

			$assets_key = 'cnt_10';
			$is_assets_available = FALSE;
			$assets_list = $attribute_list = array();

			if (isset($user_id) && !is_null($user_id)) {
			
				$profile_data = array(
					"user_accounts" => get_user_profile($user_id),
					"uacc_group" => $this->auth_m->get_user_groups($user_id),
					"probation_leave" => get_probation_leave($user_id),
				);

				if($profile_data['user_accounts']['uacc_suspend'] == 0){
					$this->load->helper('download');
					$this->load->model("designation_m");
					$output_data['get_department_designation_list'] = $this->designation_m->get_department_designation_list();
					$this->load->model("salary/classes_m");
					$output_data['get_classes_list'] = $this->classes_m->index();

					$output_data['profile_data'] = $profile_data;

					$output_data["assets_list"] = $assets_list;
					$output_data["attribute_list"] = $attribute_list;
					$output_data["is_assets_available"] = $is_assets_available;

					$cand_id = $output_data['profile_data']['user_accounts']['uacc_cand_id'];

					$output_data["candidate_work_exp"] = get_work_exp($user_id);
					$output_data["candidate_qualification"] = get_qualification($user_id);
					$output_data["candidate_cred"] = get_credentials($user_id);
					$output_data["user_current_year_get"] = $this->user_m->user_current_year_get($user_id);

					if ($this->generate_pdf_print($output_data)) {
						$file = realpath($this->config->item("employee_form_pdf_path")) . "/" .$output_data['profile_data']['user_accounts']['uacc_id'] . '_employee' . ".pdf";
						$fileName = $output_data['profile_data']['user_accounts']['uacc_id'] . '_employee' . ".pdf";
						if (file_exists($file)) {
							$data = file_get_contents($file);
							force_download($fileName, $data);
						}
						$this->auth->set_status_message("Employee form generated successfully");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."user/newput/".$user_id."/emp_edit");
					} else {
						$return_value = false;
						$this->auth->set_error_message("Error occur during generete file");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."user/newput/".$user_id."/emp_edit");
					}

				}else{
					$this->auth->set_error_message("Employee account is blocked, not allow to print employee form");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				}
			}else{
				$this->session->set_flashdata("Employee details not find");
			}	
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function generate_pdf_print($output_data = null){
		$return_value = FALSE;
		if (isset($output_data) && !empty($output_data)) {
			try {
				$this->load->library('Pdf');
				$candidate_form_path = $this->config->item("employee_form_pdf_path");
				$desination_path = $candidate_form_path;
				if (!file_exists($desination_path)) {
					mkdir($desination_path);
				}
				$desination_path = $desination_path . $output_data['profile_data']['user_accounts']['uacc_id'] . '_employee' . ".pdf";
				if (file_exists($desination_path)) {
					unlink($desination_path);
				}

				$pdf = new Pdf('P', 'mm', 'A4', true, 'UTF-8', false);
				$pdf->SetPrintHeader(false);
				$pdf->SetPrintFooter(false);
				$pdf->SetTitle('Innvonix Techonology');
				//$pdf->SetHeaderMargin(30);
				$pdf->SetTopMargin(10);
				$pdf->setFooterMargin(20);
				$pdf->SetAutoPageBreak(true);
				$pdf->SetAuthor("Innvonix Techonology");
				$pdf->SetDisplayMode('real', 'default');
				$pdf->SetFont('helvetica', '', 10);
				$pdf->AddPage();
				//ob_start();
				$html = $this->load->view('templates/employee_form', $output_data, TRUE);
				//print_r($html);exit;
				// output the HTML content
				$pdf->writeHTML($html, true, false, true, false, '');
				//ob_end_clean();
				$pdf->Output(FCPATH . $desination_path, 'F');
				$return_value = true;
			} catch (Exception $exc) {
				$return_value = false;
				$this->auth->set_error_message($exc->getTraceAsString());
			}
		}
		return $return_value;
	}

	public function export_employee_details(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_view"))) {

			if (isset($_POST) && !is_null($_POST)) {

				$this->load->helper('download');
				// load excel library
				$this->load->library('excel');
				$this->load->helper("file");
				// $path = "C:/xampp/htdocs/NIMS/files/user_excel/2.xlsx";
				// if (file_exists($path)) {

				// 	// last resort setting
				// 	// chmod($oldPicture, 0777);
				// 	// chmod($path, 0644);
				// 		unlink($path);
				// 		echo 'Deleted old image';
				// 	} 
				// 	else {
				// 		echo 'Image file does not exist';
				// 	}exit;
				// delete_files($path);exit;
				$field_filter = $_POST['check_list_export'];
				$selected_column_count = count($field_filter);	
				$listInfo = $this->user_m->export_employee_xslx();

				//Get Key of array
				$key_store =  array();
				foreach ($listInfo as $key => $v) {
					foreach ($v as $keyv => $vinner) {
						$key_store[] = $keyv;
					}
					break;
				}

				$key_store_count = count($key_store);
				$t1_table = array("Company Email" => "uacc_email", "First Name" => "first_name", "Middle Name" => "middle_name", "Last Name" => "last_name", "Date of Birth" => "uacc_dob", "Status" => "uacc_active", "HRM Card Id" => "hrm_card_id", "Employee Code" => "emp_id","Department" => "dept_name", "Personal Email" => "uacc_personal_email", "Reporting To" => "reporting_user_name",  "Joining Date" => "uacc_ext_join_date", "Contact Number" => "uacc_ext_contact_no1", "Alternate Contact No" => "uacc_ext_contact_no2", "Father Name" => "uacc_ext_father_name", "Father Contact Number" => "uacc_ext_father_contact_no", "Mother Name" => "uacc_ext_mother_name", "Mother Contact Number" => "uacc_ext_mother_contact_no", "Spouse Name" => "uacc_ext_spouse_name", "Spouse Date of Birth" => "uacc_ext_spouse_dob", "Present Address" => "uacc_ext_add2", "Permanent Address" => "uacc_ext_add1", "PAN Card No" =>  "uacc_ext_pan_no", "Driving License No" => "uacc_ext_driving_licence", "Aadhar Card No" =>  "uacc_ext_adhaar_card", "Passport No" => "uacc_ext_passport", "Election Card Number" => "uacc_ext_election_card", "UAN No" => "uacc_ext_uan_number", "Salary Per Month" => "uacc_ext_salary", "Anniversary Date"=>"uacc_anniversary_dt" ,"Current Experience"=> "current_experience","Current Designation"=> "desg_name","Salary Class"=>"scls_title","Exp In Organization"=>"total_experience","Last Designation Upgrade Date"=> "last_designation_upgrade_date");

				$objPHPExcel = new PHPExcel();
				$objPHPExcel->setActiveSheetIndex(0);

				// set Header
				$col = 'A';
				foreach ($key_store as $key => $v) {
					$title = array_search($v, $t1_table);
					$cell = $col.'1';
					$objPHPExcel->getActiveSheet()->SetCellValue($cell, $title);
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getFont()->setBold(true);
					$col++;
				}

				// set Row
				$rowCount = 2;
				foreach ($listInfo as $key =>  $element) {
					$col = 'A';
					foreach ($element as $key => $val) {
						if($key == "uacc_dob"){
							if(!empty($element['uacc_dob'])){
								$uacc_dob = DateTime::createFromFormat('Y-m-d', $element['uacc_dob']);
								$emp_dob = $uacc_dob->format("d-m-Y");
							}else{
								$emp_dob = "";
							}	
								$objPHPExcel->getActiveSheet()->SetCellValue($col++ . $rowCount, $emp_dob );

						}else if($key == "uacc_ext_join_date"){
							if(!empty($element['uacc_ext_join_date'])){
								$uacc_join = DateTime::createFromFormat('Y-m-d', $element['uacc_ext_join_date']);
								$join_date = $uacc_join->format("d-m-Y");
							}else{
								$join_date = "";
							}	
								$objPHPExcel->getActiveSheet()->SetCellValue($col++ . $rowCount, $join_date );

						}else if($key == "uacc_ext_contact_no1"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_contact_no1'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_contact_no2"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_contact_no2'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_father_contact_no"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_father_contact_no'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_mother_contact_no"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_mother_contact_no'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_driving_licence"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_driving_licence'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_passport"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_passport'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_election_card"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_election_card'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_uan_number"){
							$objPHPExcel->getActiveSheet()->setCellValueExplicit($col++ . $rowCount,  $element['uacc_ext_uan_number'],PHPExcel_Cell_DataType::TYPE_STRING );
						}else if($key == "uacc_ext_spouse_dob"){
							if(!empty($element['uacc_ext_spouse_dob'])){
								$uacc_spouse = DateTime::createFromFormat('Y-m-d', $element['uacc_ext_spouse_dob']);
								$spouse_dob = $uacc_spouse->format("d-m-Y");
							}else{
								$spouse_dob = "";
							}
								$objPHPExcel->getActiveSheet()->SetCellValue($col++ . $rowCount, $spouse_dob );
								
						}else if($key == "uacc_active"){
							if($element['uacc_active'] == 1){
								$user_status = "Active";
							}else{
									$user_status = "Inactive";
								}
									$objPHPExcel->getActiveSheet()->SetCellValue($col++ . $rowCount, $user_status );
							}else{
								$objPHPExcel->getActiveSheet()->SetCellValue($col++ . $rowCount, $element[$key] );
							}
						}
						$rowCount++;
					}
					//error_reporting(E_ALL);
					//ini_set('display_errors', 1);
					/*$fileName = "employee_detail_list_". date("d_m_Y_h_i_s_A").".xlsx";
					$file_path = FCPATH . "files" . DIRECTORY_SEPARATOR . "user_excel" . DIRECTORY_SEPARATOR . $fileName; 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
					$objWriter->save($file_path);
					ob_clean();
					$data = file_get_contents($file_path); // Read the file's contents
					force_download($fileName, $data);
					delete_files($file_path);*/
					$filename = "employee_detail_list_". date("d-m-Y").".xlsx";
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
				}else{
					$this->auth->set_error_message("Data Not Found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				}	
			}else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
	}

	/**
	* Insert resignation form and send email
	*/
	public function resign_form_insert(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];
		$is_admin = $this->auth->is_admin();
		$message = NULL;
		$is_success = FALSE;
		$is_approver = TRUE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
				//if not approve permission then return back
				if(isset($_POST['app_reject_form']) && !empty($_POST['app_reject_form']) ){
					$message = $this->config->item("access_right_msg");
					$this->auth->clear_messages();
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
					return;
				}
				$allCount = count($_POST['resign_reason']);
				if(isset($_POST['resignation_form']) && !empty($_POST['resignation_form'])){
					if($allCount < 2){
						$message = "Please select two reason for leaving";
						$this->auth->clear_messages();
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
						return;
					}
				}
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) && !empty($_POST) && !empty($_POST['user_id'])) {
					$uacc_id = $_POST['user_id'];
					if(isset($_POST['withdrawal_form']) && !empty($_POST['withdrawal_form'])){
						$validation_rules = array(
							array('field' => 'withdrawal_description', 'label' => 'withdrawal description', 'rules' => 'trim|required'),
							array('field' => 'user_id', 'label' => 'user id', 'rules' => 'trim|required|numeric'),
						);

					}elseif(isset($_POST['resignation_form']) && !empty($_POST['resignation_form'])){
						$validation_rules = array(
							array('field' => 'resign_reason[]', 'label' => 'resignation reason', 'rules' => 'trim|xss_clean|required'),
							array('field' => 'sub_reasons_array[]', 'label' => 'sub reasons', 'rules' => 'trim|xss_clean'),
							array('field' => 'resign_comment', 'label' => 'resignation comment', 'rules' => 'trim|required'),
							array('field' => 'user_id', 'label' => 'user id', 'rules' => 'trim|required|numeric'),
						);
					}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
						$validation_rules = array(
							array('field' => 'user_id', 'label' => 'User id', 'rules' => 'trim|required|numeric'),
							array('field' => 'resign_id', 'label' => 'Resign id', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_treat', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rejoin_organization', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'regarding_appreciation', 'label' => 'field value', 'rules' => 'trim|required'),
							array('field' => 'rate_challenges_satisfaction_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_authority_commensurate', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_recognition_respect', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_opportunity_growth', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_compensation_to_job', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_quality_superior', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_employee_welfare', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_training_policy', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'rate_emp_decision_making', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'organization_culture', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'openness_trust', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'working_conditions', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'communication_process', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'team_work', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'hr_personal_policies', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'freedom_work_creatively', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'emp_encourage_respo', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
							array('field' => 'support_from_peers', 'label' => 'field value', 'rules' => 'trim|required|numeric'),
						);
						if($_POST['rate_challenges_satisfaction_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_challenges_satisfaction_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_authority_commensurate'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_authority_commensurate_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_opportunity_growth'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_opportunity_growth_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_compensation_to_job'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_compensation_to_job_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_quality_superior'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_quality_superior_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_employee_welfare'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_employee_welfare_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_training_policy'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_training_policy_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['rate_emp_decision_making'] == intval(4)){
							array_push($validation_rules, array('field' => 'rate_emp_decision_making_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['organization_culture'] == intval(4)){
							array_push($validation_rules, array('field' => 'organization_culture_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['openness_trust'] == intval(4)){
							array_push($validation_rules, array('field' => 'openness_trust_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['working_conditions'] == intval(4)){
							array_push($validation_rules, array('field' => 'working_conditions_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['communication_process'] == intval(4)){
							array_push($validation_rules, array('field' => 'communication_process_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['team_work'] == intval(4)){
							array_push($validation_rules, array('field' => 'team_work_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['hr_personal_policies'] == intval(4)){
							array_push($validation_rules, array('field' => 'hr_personal_policies_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['freedom_work_creatively'] == intval(4)){
							array_push($validation_rules, array('field' => 'freedom_work_creatively_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['emp_encourage_respo'] == intval(4)){
							array_push($validation_rules, array('field' => 'emp_encourage_respo_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
						if($_POST['support_from_peers'] == intval(4)){
							array_push($validation_rules, array('field' => 'support_from_peers_reason', 'label' => 'field value', 'rules' => 'trim|required'));
						}
					}else{
						$message = $this->config->item("access_right_msg");
						$this->auth->clear_messages();
						echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
						return;
					}
					
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->user_m->resign_form_insert($uacc_id)) {
							if($_POST['resignation_form']){
								$message = "Resignation has been added.";
							}elseif($_POST['withdrawal_form']){
								$message = "Resignation withdrawal successfully.";
							}elseif(isset($_POST['is_exit_form']) && !empty($_POST['is_exit_form'])){
								$uacc_id = $_POST['user_id'];
								$resign_id = $_POST['resign_id'];
								$getPdfGenerateData = $this->getResignationDetails($uacc_id, $resign_id);
								if($getPdfGenerateData){
									if($this->user_m->generateExitPdfFile($getPdfGenerateData)){
										$message = "Data successfully addded";
									}else{
										$is_success = FALSE;
										$message = $this->auth->set_error_message("Error while generating pdf file");
									}
								}else{
									$is_success = FALSE;
									$message = $this->auth->set_error_message("Data not found for generating pdf file");
								}
							}else{
								$message = "Data added successfully.";
							}
							$is_success = TRUE;
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message = "Required paramater not found";
				}
			/*}else {
				$message = $this->config->item("access_right_msg");
			}*/
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Get data of require load page
	public function getResignationDetails($uacc_id, $resign_id){
		$output_data = array();
		if($uacc_id && $resign_id){
			$resignation_details = $this->user_m->get_resignation_details($resign_id);
			$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
			$reasonGroup = json_decode($reasonGroup);
			$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
			$subReasonGroup = json_decode($subReasonGroup);
			$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
			$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
			$output_data['user_accounts'] = get_user_profile($uacc_id);
			$output_data['resignation_details'] = $resignation_details;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
		}
		return $output_data;
	}

	/**
	*On change reasons get sub reasons 
	*/
	public function getAjaxSubreasons(){
		$this->load->model("user_m");
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_25_1";
		$child = $cnt_child[$cnt_key];
		$response = NULL;
		$message = NULL;
		$is_success = FALSE;
		$getReasonsData = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if(isset($_POST['getReasonsGroup']) && !empty($_POST['getReasonsGroup'])){
				$getReasonsGroup = $this->input->post("getReasonsGroup");
				$getReasonsData = $this->user_m->getAjaxReasons($getReasonsGroup);
				$getSubreasonsData = $this->user_m->getAjaxSubreasons($getReasonsGroup);
				$documentsArray = array();
				if($getSubreasonsData){
					$is_success = TRUE;
					$response = $getSubreasonsData;
				}else{
					$message = $this->auth->set_error_message("No any sub reasons data found");	
				}
			}else{
				$message = $this->auth->set_error_message("Reason id not found");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "getReasonsData" => $getReasonsData));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	public function getReportingUserList() {
		$message = NULL;
		$is_success = FALSE;
		$response = array();
		$reporting_user = "";
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_view"))) {
				$id = $_POST['emp_id'];
				if (isset($id) && !is_null($id)) {
					if (!$this->auth->is_user_exits($id)) {
						$message = "User has been not found";
					}
					$reporting_user = getEmpReportingUser($id);
					$response = $this->user_m->check_reporting_user($id);
					if ($response) {
						$message = "Get user reporting list successfully";
						$is_success = TRUE;
					} else {
						$is_success = TRUE;
						$message = "No any employee reporting to user";
					}
				} else {
					$message = "User has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "reporting_user" => $reporting_user));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//get designation history data
	public function get_designation_history(){
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$uacc_id = trim($this->input->post("uacc_id"));
			if (isset($uacc_id) && !empty($uacc_id)) {
				$response = get_user_profile($uacc_id);
				$uacc_ext_designation_list = $response['uacc_ext_designation_list'];
				if($uacc_ext_designation_list){
					$dignDecodeList = json_decode($uacc_ext_designation_list, true);
					$getUserDesigNameList = $this->user_m->get_user_designation_list();
					if($dignDecodeList && !empty($dignDecodeList)){
						foreach ($dignDecodeList as $value) {
							$desig_from = $desig_from_title = $desig_to = $desig_to_title = $get_desig_date = $desig_date = NULL;
							$desig_from = $value['desig_from'];
							$desig_from_title = $getUserDesigNameList[$value['desig_from']];
							$desig_to = $value['desig_to'];
							$desig_to_title = $getUserDesigNameList[$value['desig_to']];
							$get_desig_date = $value['desig_date'];
							if($get_desig_date){
								$get_desig_date = new DateTime($get_desig_date);
								$desig_date = $get_desig_date->format("j<\s\up>S</\s\up> F Y");
							}
							//$myDesignAssotiativeArray['desig_from'] = $desig_from;
							$myDesignAssotiativeArray['desig_from_title'] = $desig_from_title;
							//$myDesignAssotiativeArray['desig_to'] = $desig_to;
							$myDesignAssotiativeArray['desig_to_title'] = $desig_to_title;
							$myDesignAssotiativeArray['desig_date'] = $desig_date;
							$finalStoreDignArray[] = $myDesignAssotiativeArray;
						}
					}
					
				}
				$is_success = TRUE;
			} else {
				$message = "User has been not found";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $finalStoreDignArray));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	* if any date option is selected then after that date daily mail should send to return document
	*/
	public function remind_for_document(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$get_data = $this->user_m->get_remind_for_document();
	}

	public function load_resign_form(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_1'];
		$is_admin = $this->auth->is_admin();
		$is_approver = TRUE;
		$resignation_details = array();
		$single_user_resignation_list = array();
		
		if($_POST['resign_data_pass']){
			$post_data = $_POST['resign_data_pass'];
			$resign_get_para = $post_data['resign_get_para'];
			$user_id = $post_data['user_id'];
			$resign_id = $post_data['resign_id'];

			$resign_list_count = $this->user_m->resignation_list_count($user_id);
			if($resign_list_count > 1){
				$single_user_resignation_list = $this->user_m->get_specific_user_resignation_details($user_id);
			}elseif($resign_list_count == 1){
				$resign_id = $this->user_m->get_single_resign_id($user_id);
				$resignation_details = $this->user_m->get_resignation_details($resign_id);
			}

			if(isset($resign_id) && !empty($resign_id)){
				$resignation_details = $this->user_m->get_resignation_details($resign_id);
				$reasonGroup = $resignation_details["uacc_ext_resign_reason"];
				$reasonGroup = json_decode($reasonGroup);
				$subReasonGroup = $resignation_details["uacc_ext_resign_sub_reasons"];
				$subReasonGroup = json_decode($subReasonGroup);
				$reasonsList = $this->user_m->getAjaxReasons($reasonGroup);
				$subReasonsList = $this->user_m->getAjaxSubreasons(NULL, $subReasonGroup);
			}

			$profile_data = array(
				"user_accounts" => get_user_profile($user_id),
				"resignation_details" => $resignation_details,
				"resignation_list_count" => $resign_list_count,
			);
			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);

			$output_data['single_user_resignation_list'] = $single_user_resignation_list;
			$output_data['resign_approver'] = FALSE;
			$output_data['resign_data'] = $_POST['resign_data_pass'];
			$output_data['profile_data'] = $profile_data;
			$output_data['reasonsList'] = $reasonsList;
			$output_data['subReasonsList'] = $subReasonsList;
			$output_data['emp_edit'] = TRUE;
			$this->load->view('user/resign_form', $output_data);
		}else{
			$this->auth->set_error_message("Invalid url");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function load_exit_interview_form(){
		$this->load->view('user/exit_interview_form');
	}

	/**
	*get resignation user list 
	*/
	public function resign_filter_data() {
		// $cnt = $this->user_m->cnt;
		// $cnt_child = $cnt["childs"];
		// $cnt_key = "cnt_17_1";
		// $child = $cnt_child[$cnt_key];

		$list = $this->user_m->resign_get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();

			/*$created_date_ts = strtotime($value->project_created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->project_id;*/
			
			//$row[] = $no;
			$row[] = $value->project_name;
			$row[] = htmlspecialchars_decode($value->project_description);
			$row[] = date('j M, Y', strtotime($value->project_start_date));
			$row[] = date('j M, Y', strtotime($value->project_expected_end_date));
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->user_m->resign_count_all(),
			"recordsFiltered" => $this->user_m->resign_count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	public function get_salary_report(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
				$get_para = $_POST['send_data'];
				$output_data['uacc_ctc'] = $get_para['uacc_salary'];
				$output_data['uacc_salary_classes'] = $get_para['uacc_ext_salary_classes'];
				$this->load->view('user/salary_class', $output_data);
			}/*else{
				$message = $this->config->item("access_right_msg");
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
				return;
			}*/
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Get HRM card id
	public function get_hrm_card(){
		$message = NULL;
		$is_success = FALSE;
		$response = array();
		$return_data = FALSE;
		$hrm_card_id = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$uacc_id = trim($this->input->post("uacc_id"));
			if (isset($uacc_id) && !empty($uacc_id)) {
				$response = get_user_profile($uacc_id);
				$hrm_card_id = $response['hrm_card_id'];
				$message = $this->hrmCardIdExists($hrm_card_id, $uacc_id, TRUE);
			} else {
				$message = "User has been not found";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "hrm_card_id" => $hrm_card_id));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

	}

	//get user letter data
	public function get_user_letters_data(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = $getNewLetterPera = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_type_key = trim($this->input->post("letter_type_key"));
				$getNewLetterPera = trim($this->input->post("getStatusCode"));
				$getNewDocKey = trim($this->input->post("getDocNewKey"));
				if($letter_type_key && $uacc_id){
					$get_user_letter_data = get_user_letters_data($letter_type_key, NULL, $uacc_id, NULL, $getNewLetterPera, $getNewDocKey);
					if($get_user_letter_data){
						$response = $get_user_letter_data[0];
					}
				}else{
					$message = $this->auth->set_error_message("Required parameter not found");
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "items" => $response));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate Appoinment Letter
	public function appoinment_letter_generate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		$to_date_letter = date('d-m-Y');

		$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;

		if ($this->input->is_ajax_request()) {
			$this->load->model("administrative/letter_temp_m");
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					$letter_template = trim($this->input->post("letter_template"));
					if(isset($letter_template) && !empty($letter_template)){
						$letter_template = trim($this->input->post("letter_template"));
						$validation_rules = array(
							array('field' => 'letter_template', 'label' => 'letter template', 'rules' => 'trim|numeric|required'),
							array('field' => 'uacc_id', 'label' => 'user id', 'rules' => 'trim|numeric|required'),
						);
					}else{
						$letter_template = trim($this->input->post("letter_temp"));
						$validation_rules = array(
							array('field' => 'letter_temp', 'label' => 'letter template', 'rules' => 'trim|numeric|required'),
							array('field' => 'uacc_id', 'label' => 'user id', 'rules' => 'trim|numeric|required'),
						);
					}
					
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$uacc_id = trim($this->input->post("uacc_id"));
						
						$letter_current_date = date("Y-m-d");
						if(isset($_POST['to_date_letter']) && !empty($_POST['to_date_letter'])){
							$to_date_letter = trim($this->input->post("to_date_letter"));
							$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
						}
						$pdf_para = "appointment-letter";
						$pdf_letterhead_para = "appointment-letter-l";
						$is_user = NULL;
						$letter_path = $this->config->item("user_letters_path");
						//Get Letter parse data
						$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($this->appointment_letter_key, $uacc_id, NULL, NULL, $to_date_letter);
						if($get_letter_parse_data){
							$parser_data = $get_letter_parse_data["parser_data"];
							$folder_name = $get_letter_parse_data["folder_name"];
							//Generate PDF file
							$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
							if($generate_letter_pdf){
								//Generate PDF file with letter Head
								$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
								if($generate_letterhead_image_pdf){
									$destination = $generate_letter_pdf['desination_path'];
									$s3_file = $generate_letter_pdf['s3_file'];
									$reference_no = $generate_letter_pdf['reference_no'];
									$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
									$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
									//Upload s3 file
									if(ENVIRONMENT == "production"){
										$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
									}
									if($upload){
										if(ENVIRONMENT == "production"){
											$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
										}
										if($upload_image){
											$get_letter_type_details = get_letter_type_details($this->appointment_letter_key);
											$letter_type_id = $get_letter_type_details->id;
											$get_user_letter_data = get_user_letters_data($this->appointment_letter_key, NULL, $uacc_id);
											
											//if get user letter data then update else insert
											if($get_user_letter_data){
												foreach ($get_user_letter_data as $key => $user_letter_val) {
													if($user_letter_val['is_letter_type'] == $this->print_letter_value){
														$user_letter_id = $user_letter_val['id'];
													}else{
														$user_letterhead_id = $user_letter_val['id'];
													}
												}
												$update_letter_data = array(
													"letter_temp_id" => $letter_template,
													"letter_current_date" => $letter_current_date,
													"updated_by" => $current_user_id,
													"updated_date" => date("Y-m-d H:i:s"),
												);
												if($s3_file){
													$update_letter_data['doc_name'] = $s3_file;
													$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
												}
												if($letter_head_s3_file){
													$update_letter_data['doc_name'] = $letter_head_s3_file;
													$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
												}
												
												if($update_user_letter){
													$is_success = TRUE;
													$message = "Appointment letter generated successfully";
												}else{
													$message = "Error while update appoinment letter details";
												}
											}else{
												$this->load->helper('string');
												$uniqString = $uacc_id.'_'.random_string('sha1', 16);
												$insert_letter_data = array(
													"uacc_id" => $uacc_id,
													"letter_type_id" => $letter_type_id,
													"letter_type_key" => $this->appointment_letter_key,
													"letter_temp_id" => $letter_template,
													"reference_no" => $reference_no,
													"uniq_letter_id" => $uniqString,
													"letter_current_date" => $letter_current_date,
													"created_by" => $current_user_id,
													"updated_by" => $current_user_id,
													"created_date" => date("Y-m-d H:i:s"),
													"updated_date" => date("Y-m-d H:i:s"),
												);
												if($s3_file){
													$insert_letter_data['doc_name'] = $s3_file;
													$insert_letter_data['is_letter_type'] = $this->print_letter_value;
													$insert_user_letter = insert_user_letter($insert_letter_data);
												}

												if($letter_head_s3_file){
													$insert_letter_data['doc_name'] = $letter_head_s3_file;
													$insert_letter_data['is_letter_type'] = $this->letter_head_value;
													$insert_user_letter = insert_user_letter($insert_letter_data);
												}
											
												if($insert_user_letter){
													$is_success = TRUE;
													$message = "Appointment letter generated successfully";
												}else{
													$message = "Error while insert appoinment letter details";
												}
											}
										}else{
											$message = $this->auth->set_error_message("Appoinment letterhead pdf on s3 bucket uploading error");
										}
									}else{
										$message = $this->auth->set_error_message("Appoinment pdf letter on s3 bucket uploading error");
									}
								}else{
									$message = $this->auth->set_error_message("Appointment Letter head PDF generating error");
									//Remove uploaded pdf file
									$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
								}
							}else{
								$message = $this->auth->set_error_message("PDF generating error");
							}
						}else{
							$message = $this->auth->set_error_message("Error while getting letter templates data");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message =  "Server encounter an error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}

			//if found error after uploading on s3 file remove file
			if(!$is_success){
				//Remove uploaded pdf file
				if($destination){
					$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
				}
				if($destination_letterhead){
					$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
				}
			}

			if(ENVIRONMENT == "production"){
				if (file_exists($destination)) {
					unlink($destination);
				}
				if (file_exists($destination_letterhead)) {
					unlink($destination_letterhead);
				}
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

	//Generate training letter by admin
	public function ajaxTrainingLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("training_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("training_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				$traing_letter_response = $this->training_letter_generate($uacc_id, $letter_template, $to_date_letter, $newDocAppintKey);
				$is_success = $traing_letter_response['is_success'];
				$message = $traing_letter_response['message'];
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate training letter
	public function training_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL, $newDocAppintKey = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->probation_from_training;
				$pdf_para = "training-letter";
				$pdf_letterhead_para = "training-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = "Training letter generated successfully";
										}else{
											$message = "Error while update training letter details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = "Training letter generated successfully";
										}else{
											$message = "Error while insert training letter details";
										}
									}
								}else{
									$message = $this->auth->set_error_message("Training letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("Training pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("Training letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Re-generate confirmation Letter
	public function ajaxConfirmationLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("confirmation_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("confirmation_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				$confirmation_letter_response = $this->confirmation_letter_generate($uacc_id, $letter_template, $to_date_letter, $newDocAppintKey);
				$is_success = $confirmation_letter_response['is_success'];
				$message = $confirmation_letter_response['message'];
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate Confirmation letter from Probation period
	public function confirmation_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL, $newDocAppintKey = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		$letter_front_end_text = "Confirmation letter";

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->confirmation_letter_key;
				$pdf_para = "confirmation-letter";
				$pdf_letterhead_para = "confirmation-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$letter_front_end_text = $get_letter_type_details->front_end_text;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = $letter_front_end_text." generated successfully";
										}else{
											$message = "Error while update ".$letter_front_end_text." details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = $letter_front_end_text." letter generated successfully";
										}else{
											$message = "Error while insert ".$letter_front_end_text." details";
										}
									}
								}else{
									$message = $this->auth->set_error_message($letter_front_end_text." letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message($letter_front_end_text." letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message($letter_front_end_text." head PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Regenerate designation Upgrade letter
	public function ajaxDesignationUpgradeLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("designation_upgrade_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("designation_upgrade_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$user_letter_id = trim($this->input->post("desig_upgrade_user_letter_id"));
				$user_letterhead_id = trim($this->input->post("desig_upgrade_user_letterhead_id"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				if($uacc_id && $letter_template && $user_letter_id && $user_letterhead_id){
					$confirmation_letter_response = $this->designation_upgrade_letter_generate($uacc_id, $letter_template, $user_letter_id, $user_letterhead_id, $to_date_letter, $newDocAppintKey);
					$is_success = $confirmation_letter_response['is_success'];
					$message = $confirmation_letter_response['message'];
				}else{
					$message = "Required form parameter not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate Confirmation letter from Probation period
	public function designation_upgrade_letter_generate($uacc_id, $letter_template, $user_letter_id = NULL, $user_letterhead_id = NULL, $to_date_letter = NULL, $newDocAppintKey = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		$letter_front_end_text = "Designation Upgrade letter";

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id && $letter_template){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->desingation_upgrade_letter_key;
				$year_pass = date("Y");
				$month_pass = date("m");
				$add_para = $year_pass.$month_pass;
				$pdf_para = "desingation-upgrade-letter-".$add_para;
				$pdf_letterhead_para = "desingation-upgrade-letter-l-".$add_para;
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");

				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}

				//On update time get user letter data
				if($user_letter_id && $user_letterhead_id){
					$get_print_letter_data = get_user_letter_record($user_letter_id);
            		$get_letterhead_data = get_user_letter_record($user_letterhead_id);
					if($get_print_letter_data){
						$s3_file = $get_print_letter_data->doc_name;
					}
					if($get_letterhead_data){
						$letter_head_s3_file = $get_letterhead_data->doc_name;
					}
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];

					if($user_letter_id && $user_letterhead_id){
						//Remove previous file from s3 bucket
						$del_letter_s3_file = $folder_name.$s3_file;
						$del_letter_head_s3_file = $folder_name.$letter_head_s3_file;
						$remove_letter_file = $this->s3_upload->delete_s3_file($del_letter_s3_file);
						$remove_letter_head_file = $this->s3_upload->delete_s3_file($del_letter_head_s3_file);
					}

					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name, $is_s3_file = $s3_file);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name, $is_s3_file = $letter_head_s3_file);
						if($generate_letterhead_image_pdf){
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination = $generate_letter_pdf['desination_path'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$letter_front_end_text = $get_letter_type_details->front_end_text;

									//if get user letter data then update else insert
									if($user_letter_id && $user_letterhead_id){
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = $letter_front_end_text." generated successfully";
										}else{
											$message = "Error while update ".$letter_front_end_text." details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"created_by" => $current_user_id,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = $letter_front_end_text." letter generated successfully";
										}else{
											$message = "Error while insert ".$letter_front_end_text." details";
										}
									}
								}else{
									$message = $this->auth->set_error_message($letter_front_end_text." letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message($letter_front_end_text." letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message($letter_front_end_text." head PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Regenerate designation Upgrade letter
	public function ajaxAppraisalLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("appraisal_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("appraisal_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$appraisal_user_letter_id = trim($this->input->post("apprai_user_letter_id"));
				$appraisal_user_letterhead_id = trim($this->input->post("apprai_user_letterhead_id"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				if($uacc_id && $letter_template && $appraisal_user_letter_id && $appraisal_user_letterhead_id){
					$appraisal_letter_response = $this->appraisal_letter_generate($uacc_id, $letter_template, $appraisal_user_letter_id, $appraisal_user_letterhead_id, $to_date_letter, $newDocAppintKey);
					$is_success = $appraisal_letter_response['is_success'];
					$message = $appraisal_letter_response['message'];
				}else{
					$message = "Required form parameter not found";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate Appraisal letter
	public function appraisal_letter_generate($uacc_id, $letter_template, $user_letter_id, $user_letterhead_id, $to_date_letter = NULL, $newDocAppintKey = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = $update_user_letter = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		$letter_front_end_text = "Appraisal letter";

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id && $user_letter_id && $letter_template){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->appraisal_letter_key;
				$pdf_para = "appraisal-letter";
				$pdf_letterhead_para = "appraisal-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}

				//using letter id and letter head id get data
				$get_print_letter_data = get_user_letter_record($user_letter_id);
				$get_letterhead_data = get_user_letter_record($user_letterhead_id);
				if($get_print_letter_data){
					$s3_file = $get_print_letter_data->doc_name;
				}
				if($get_letterhead_data){
					$letter_head_s3_file = $get_letterhead_data->doc_name;
				}
				
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, $user_letter_id, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];

					//Remove previous file from s3 bucket
					$del_letter_s3_file = $folder_name.$s3_file;
					$del_letter_head_s3_file = $folder_name.$letter_head_s3_file;
					$remove_letter_file = $this->s3_upload->delete_s3_file($del_letter_s3_file);
					$remove_letter_head_file = $this->s3_upload->delete_s3_file($del_letter_head_s3_file);

					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name, $is_s3_file = $s3_file);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name, $is_s3_file = $letter_head_s3_file);
						if($generate_letterhead_image_pdf){
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination = $generate_letter_pdf['desination_path'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$letter_front_end_text = $get_letter_type_details->front_end_text;
									
									//Update user letter data
									$update_letter_data = array(
										"letter_temp_id" => $letter_template,
										"letter_current_date" => $letter_current_date,
										"updated_by" => $current_user_id,
										"updated_date" => date("Y-m-d H:i:s"),
									);
									
									if($s3_file){
										$update_letter_data['doc_name'] = $s3_file;
										// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
										$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
									}
									if($letter_head_s3_file){
										$update_letter_data['doc_name'] = $letter_head_s3_file;
										// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
										$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
									}
									
									if($update_user_letter){
										//update templates in appraisal table also
										$update_appraisal_data = array(
											"spap_app_letter_temp_id" => $letter_template,
											"spap_updated_by" => $current_user_id,
											"spap_updated_date" => date("Y-m-d H:i:s"),
										);
										$this->db->where("spap_uacc_id", $uacc_id);
										$this->db->where("spap_app_letter_id", $user_letter_id);
										$this->db->where("spap_app_letterhead_id", $user_letterhead_id);
		    							$this->db->update('salary_performance_appraisal', $update_appraisal_data);
										$is_success = TRUE;
										$message = $letter_front_end_text." generated successfully";
									}else{
										$message = "Error while update ".$letter_front_end_text." details";
									}	
								}else{
									$message = $this->auth->set_error_message($letter_front_end_text." letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message($letter_front_end_text." letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message($letter_front_end_text." head PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}else{
				$message = $this->config->item("Required form parameter not found");
			}
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Generate Experience letter
	public function ajaxExperienceLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("experience_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("experience_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				$experience_letter_response = $this->experience_letter_generate($uacc_id, $letter_template, $to_date_letter, $newDocAppintKey);
				$is_success = $experience_letter_response['is_success'];
				$message = $experience_letter_response['message'];
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Generate training letter
	public function experience_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL, $newDocAppintKey = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->experience_letter_key;
				$pdf_para = "experience-letter";
				$pdf_letterhead_para = "experience-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					log_message('error', '[TCPDF Letter Image] experience_letter_generate start uacc_id=' . $uacc_id . ' template=' . $letter_template . ' to_date=' . $to_date_letter . ' env=' . ENVIRONMENT . ' base_url=' . base_url());
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						log_message('error', '[TCPDF Letter Image] experience_letter_generate calling generate_letter_pdf_with_image for uacc_id=' . $uacc_id);
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = "Experience letter generated successfully";
										}else{
											$message = "Error while update experience letter details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = "Experience letter generated successfully";
										}else{
											$message = "Error while insert experience letter details";
										}
									}
								}else{
									$message = $this->auth->set_error_message("Experience letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("Experience pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("Experience letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//Generate Relieving letter
	public function ajaxRelievingLetterGenerate(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"])){
				$uacc_id = trim($this->input->post("uacc_id"));
				$letter_template = trim($this->input->post("relieving_letter_temp"));
				if(isset($letter_template) && !empty($letter_template)){
					$letter_template = trim($this->input->post("relieving_letter_temp"));
				}else{
					$letter_template = trim($this->input->post("letter_temp"));
				}
				$to_date_letter = trim($this->input->post("to_date_letter"));
				$newDocAppintKey = !empty($_POST['newDocApointKey']) ? $_POST['newDocApointKey'] : NULL;
				$relieving_letter_response = $this->relieving_letter_generate($uacc_id, $letter_template, $to_date_letter, $newDocAppintKey);
				$is_success = $relieving_letter_response['is_success'];
				$message = $relieving_letter_response['message'];
			}else {
				$message = $this->config->item("access_right_msg");
			}

			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Generate Relieving letter
	public function relieving_letter_generate($uacc_id = NULL, $letter_template, $to_date_letter = NULL, $newDocAppintKey=NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($uacc_id){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $this->relieving_letter_key;
				$pdf_para = "relieving-letter";
				$pdf_letterhead_para = "relieving-letter-l";
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $uacc_id, NULL, NULL, $to_date_letter);
				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name);
					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);
						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									$get_user_letter_data = get_user_letters_data($user_letter_type_key, NULL, $uacc_id);
									
									//if get user letter data then update else insert
									if($get_user_letter_data){
										foreach ($get_user_letter_data as $key => $user_letter_val) {
											if($user_letter_val['is_letter_type'] == $this->print_letter_value){
												$user_letter_id = $user_letter_val['id'];
											}else{
												$user_letterhead_id = $user_letter_val['id'];
											}
										}
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$update_letter_data['doc_name'] = $s3_file;
											// $update_user_letter = update_user_letter($user_letter_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letter_id, $update_letter_data, $newDocAppintKey);
										}
										if($letter_head_s3_file){
											$update_letter_data['doc_name'] = $letter_head_s3_file;
											// $update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data);
											$update_user_letter = update_user_letter($user_letterhead_id, $update_letter_data, $newDocAppintKey);
										}
										
										if($update_user_letter){
											$is_success = TRUE;
											$message = "Relieving letter generated successfully";
										}else{
											$message = "Error while update relieving letter details";
										}
									}else{
										$this->load->helper('string');
										$uniqString = $uacc_id.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $uacc_id,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									
										if($insert_user_letter){
											$is_success = TRUE;
											$message = "Relieving letter generated successfully";
										}else{
											$message = "Error while insert relieving letter details";
										}
									}
								}else{
									$message = $this->auth->set_error_message("Relieving letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("Relieving pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("Relieving letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		return array("is_success" => $is_success, "message" => $message);
	}

	//generate create document new letter 
	public function generate_create_document_letter($uacc_id = NULL, $letter_template = NULL, $to_date_letter = NULL){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->user_m->current_user['uacc_id'];
		$upload = TRUE;
		$upload_image = TRUE;
		$ltUserId = $_POST['uacc_id'];
		$letterMainId = $_POST['letter_main_template'];
		$createLetterKey = get_letter_type_main_letter($letterMainId);
		$to_date_letter = $_POST['to_date_letter'];
		$letter_template = $_POST['letter_sub_template'];
		
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($ltUserId){
				$this->load->model("administrative/letter_temp_m");
				$user_letter_type_key = $createLetterKey[0]['letter_type_key'];
				// $pdf_para = "relieving-letter";
				$create_name = strtolower($createLetterKey[0]['front_end_text']);
				$pdf_para = str_replace(' ', '-', $create_name);
				$pdf_letterhead_para = $pdf_para."-l";
				
				$is_user = NULL;
				$letter_path = $this->config->item("user_letters_path");
				$letter_current_date = date("Y-m-d");
				if(isset($to_date_letter) && !empty($to_date_letter)){
					$letter_current_date = date("Y-m-d", strtotime($to_date_letter));
				}
				//Get Letter parse data
				$get_letter_parse_data = $this->letter_temp_m->get_letter_parse_data($user_letter_type_key, $ltUserId, NULL, NULL, $to_date_letter);

				if($get_letter_parse_data){
					$parser_data = $get_letter_parse_data["parser_data"];
					$folder_name = $get_letter_parse_data["folder_name"];
					$randomNum = rand ( 10000 , 99999 );
					$letter_new_key = $letter_template."_".$ltUserId."_letter_".$randomNum;
					$pdf_para = $pdf_para."-new-".$letter_template;
					$pdf_letterhead_para = $pdf_letterhead_para."-new-".$letter_template;

					//Generate PDF file
					$generate_letter_pdf = $this->letter_temp_m->generate_letter_pdf($letter_template, $parser_data, $is_user, $pdf_para, $folder_name,NULL);

					if($generate_letter_pdf){
						//Generate PDF file with letter Head
						$generate_letterhead_image_pdf = $this->letter_temp_m->generate_letter_pdf_with_image($letter_template, $parser_data, $is_user, $pdf_letterhead_para, $folder_name);

						if($generate_letterhead_image_pdf){
							$destination = $generate_letter_pdf['desination_path'];
							$s3_file = $generate_letter_pdf['s3_file'];
							$reference_no = $generate_letter_pdf['reference_no'];
							$destination_letterhead = $generate_letterhead_image_pdf['desination_path'];
							$letter_head_s3_file = $generate_letterhead_image_pdf['s3_file'];
							//Upload s3 file
							if(ENVIRONMENT == "production"){
								$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
							}
							if($upload){
								if(ENVIRONMENT == "production"){
									$upload_image = $this->s3_upload->upload_file($destination_letterhead, $folder_name, $letter_head_s3_file);
								}
								if($upload_image){
									$get_letter_type_details = get_letter_type_details($user_letter_type_key);
									$letter_type_id = $get_letter_type_details->id;
									
									$insert_user_letter = NULL;

									//Get user letter exits or not
									$getResult = get_user_letter_exits($ltUserId, $letter_type_id, $letter_template); //get letter is exist or not
									if(isset($getResult) && !empty($getResult)){
										//exits to update 
										$update_letter_data = array(
											"letter_temp_id" => $letter_template,
											"letter_current_date" => $letter_current_date,
											"updated_by" => $current_user_id,
											"updated_date" => date("Y-m-d H:i:s"),
											"is_new_doc_letter" => intval(2),
										);

										foreach ($getResult as $key => $value) {
											$mainLetterId = $value['id'];
											if($s3_file){
												$update_letter_data['doc_name'] = $s3_file;
												$insert_user_letter = update_user_letter($mainLetterId, $update_letter_data);
											}
										}
									}else{
										$this->load->helper('string');
										$uniqString = $ltUserId.'_'.random_string('sha1', 16);
										$insert_letter_data = array(
											"uacc_id" => $ltUserId,
											"letter_type_id" => $letter_type_id,
											"letter_type_key" => $user_letter_type_key,
											"letter_temp_id" => $letter_template,
											"reference_no" => $reference_no,
											"uniq_letter_id" => $uniqString,
											"letter_current_date" => $letter_current_date,
											"is_new_doc_letter" => intval(2),
											"new_letter_key" => $letter_new_key,
											"created_by" => $current_user_id,
											"updated_by" => $current_user_id,
											"created_date" => date("Y-m-d H:i:s"),
											"updated_date" => date("Y-m-d H:i:s"),
										);
										if($s3_file){
											$insert_letter_data['doc_name'] = $s3_file;
											$insert_letter_data['is_letter_type'] = $this->print_letter_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}

										if($letter_head_s3_file){
											$insert_letter_data['doc_name'] = $letter_head_s3_file;
											$insert_letter_data['is_letter_type'] = $this->letter_head_value;
											$insert_user_letter = insert_user_letter($insert_letter_data);
										}
									}

									if($insert_user_letter){
										$is_success = TRUE;
										$message = "New letter generated successfully";
									}else{
										$message = "Error while insert new letter details";
									}

								}else{
									$message = $this->auth->set_error_message("New letterhead pdf on s3 bucket uploading error");
								}
							}else{
								$message = $this->auth->set_error_message("New pdf letter on s3 bucket uploading error");
							}
						}else{
							$message = $this->auth->set_error_message("New letterhead PDF generating error");
							//Remove uploaded pdf file
							$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
						}
					}else{
						$message = $this->auth->set_error_message("PDF generating error");
					}
				}else{
					$message = $this->auth->set_error_message("Error while getting letter templates data");
				}

				//if found error after uploading on s3 file remove file
				if(!$is_success){
					//Remove uploaded pdf file
					if($destination){
						$remove_pdf_file = $this->s3_upload->delete_s3_file($destination);
					}
					if($destination_letterhead){
						$destination_letterhead = $this->s3_upload->delete_s3_file($destination_letterhead);
					}
				}

				if(ENVIRONMENT == "production"){
					if (file_exists($destination)) {
						unlink($destination);
					}
					if (file_exists($destination_letterhead)) {
						unlink($destination_letterhead);
					}
				}
			}
			
		}else{
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		return;
		//return array("is_success" => $is_success, "message" => $message);
	}

	//count letter templates
	public function count_user_letter_template(){
		$is_success = FALSE;
		$message = NULL;
		$response = intval(0);
		$letter_template = NULL;
		$letter_front_text = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$letter_type_key = trim($this->input->post("letter_type_key"));
			$get_letter_type_details = get_letter_type_details($letter_type_key);
			if($get_letter_type_details){
				$letter_front_text = $get_letter_type_details->front_end_text;
			}
			if($letter_type_key){
				$get_num_letter_templates = count_letter_templates($letter_type_key);
				if($get_num_letter_templates == intval(1)){	
					$is_success = TRUE;
					$response = intval(1);
					$letter = get_letter_templates($letter_type_key);
					$letter_template = $letter[0]["id"];
				}else if($get_num_letter_templates > intval(1)){
					$is_success = TRUE;
					$response = intval(2);
				}else{
					$message =  $letter_front_text." template not found, please create first template for ".$letter_front_text." for generate pdf";
				}
			}else{
				$message = $this->auth->set_error_message("Required parameter not found");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "letter_template" => $letter_template, "letter_front_text" => $letter_front_text));
			return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//get letters sub templates
	public function get_user_sub_templetes(){
		$subData = array();
		$mainId = NULL;
		$mainId = $_POST['mainLetterId'];
		$subData = get_letter_templates(NULL, $mainId);	
		echo json_encode($subData);exit;
	}

	//Load document page
	public function load_document_page(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_add = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
		$doc_update = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_3'];

		if ($this->auth->is_privileged($doc_add["privilege_key"], $doc_add["privilege_require"]) || $this->auth->is_privileged($doc_update["privilege_key"], $doc_update["privilege_require"])) {
			$this->load->model("candidate/candidate_m");
			$this->load->model("salary/classes_m");
			$this->load->model("administrative/letter_type_m");
			if(isset($_POST['doc_pass_para']) && !empty($_POST['doc_pass_para'])){
				$post_data = $_POST['doc_pass_para'];
				$uacc_id = $post_data['uacc_id'];
				$is_edit = $post_data['is_edit'];
				$profile_data = array(
					"user_accounts" => get_user_profile($uacc_id),
					"get_letters_data" => get_user_letter_details($uacc_id),
				);
				$output_data["cnt_settings"] = array(
					"cnt" => $cnt,
					"cnt_child" => $cnt_child,
					"cnt_key" => $cnt_key,
					"child" => $child,
				);
				$output_data['get_classes_list'] = $this->classes_m->index();
				$output_data['offer_letter_templates_list'] = $this->candidate_m->offer_letter_templates_list();
				$output_data['email_template_list'] = $this->candidate_m->get_email_template();
				$output_data['all_letter_types_list'] = $this->letter_type_m->index();
				$output_data['is_edit'] = $is_edit;
				$output_data['is_emp_edit'] = TRUE;
				$output_data['profile_data'] = $profile_data;
				//$output_data["current_user_id"] = $this->user_m->current_user['uacc_id'];
				//$output_data["is_admin"] = $this->auth->is_admin();
				$this->load->view('user/document', $output_data);
			}
		}
	}
	function get_aws_file($base_folder = NULL, $applicant_folder = NULL, $applicant_file = NULL){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$doc_update = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_3'];
		if($this->auth->is_privileged($doc_update["privilege_key"], $doc_update["privilege_require"])){
			if(isset($_SERVER['HTTP_REFERER'])){
				$s3_file = $base_folder."/".$applicant_folder."/".$applicant_file;
				$object = $this->s3_upload->get_file($s3_file);
				header('Content-Type: */*');
				echo $object->body;exit;
			}else{
				$this->auth->set_error_message("You can't access link directly");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

    //Load Assets Page
    public function load_assets_page(){
        $output_data = array();
        $cnt = $this->user_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_10_3";
        $child = $cnt_child[$cnt_key];
        $assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
        $assetsAdd = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];

        if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
            if(isset($_POST['assets_para']) && !empty($_POST['assets_para'])){
                $post_data = $_POST['assets_para'];
                $uacc_id = $post_data['user_id'];
                //$is_edit = $post_data['is_edit'];
                $output_data["getAssetsAvailData"] = $this->user_m->getAssetsAvailData(); //All Available asset to display in dropdown
                $output_data["asset_data_display"] = $this->user_m->getAssetDisplayData($uacc_id); //Display on load
                $output_data["is_asset_page"] = $post_data["is_asset_page"];
                $output_data["user_id"] = $uacc_id;
                $output_data["is_edit"] = TRUE; 
                $output_data["cnt_settings"] = array(
                    "cnt" => $cnt,
                    "cnt_child" => $cnt_child,
                    "cnt_key" => $cnt_key,
                    "child" => $child,
                );
                $this->load->view('user/assets_load', $output_data);
            }
        }
    }

	//Load Assets Page
	public function load_assets_previos_assets(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
		$assetsAdd = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];

		if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
			if(isset($_POST['assets_para']) && !empty($_POST['assets_para'])){
				$post_data = $_POST['assets_para'];
				$uacc_id = $post_data['user_id'];
				//$is_edit = $post_data['is_edit'];
				$output_data["asset_data_display"] = $this->user_m->getPreviosAssetDisplayData($uacc_id); //Display on load
				$output_data["user_id"] = $uacc_id;
				$output_data["is_edit"] = TRUE; 
				$output_data["cnt_settings"] = array(
					"cnt" => $cnt,
					"cnt_child" => $cnt_child,
					"cnt_key" => $cnt_key,
					"child" => $child,
				);
				$this->load->view('user/previos_assets_load', $output_data);
			}
		}
	}

    //Add Assets
    public function assignAsset() {
        $cnt = $this->user_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_10_3";
        $child = $cnt_child[$cnt_key];
        $empAssetsInsert = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];
        $id = NULL;
        $message = NULL;
        $is_success = FALSE;
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if($this->auth->is_privileged($empAssetsInsert["privilege_key"], $empAssetsInsert["privilege_require"])){
                if (isset($_POST) && !is_null($_POST)) {
                    $this->load->library('form_validation');

                    $validation_rules = array(
                        array('field' => 'user_id', 'label' => 'User name', 'rules' => 'required|numeric'),
                        array('field' => 'ass_id[]', 'label' => 'Asset name', 'rules' => 'required'),
                        array('field' => 'from_date', 'label' => 'From Date', 'rules' => 'required'),
                    );
                    $this->form_validation->set_rules($validation_rules);
                    if ($this->form_validation->run() === true) {
                        if($this->user_m->assign_assets()){
                            $is_success = TRUE;
                            $message = $this->auth->get_messages('', ' ');
                        } else {
                            $message = $this->auth->get_messages('', ' ');
                            if(!$message) $message = "Error while inserting record";
                        }
                    }else{
                        $message = $this->auth->set_error_message("Please Correct the form error");
                    }
                } else {
                    $message = "asset has been not assign";
                }
            }else{
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
            echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
            return;
        }else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
        }
    }

    //Delete Assets
    public function delete_assign_asset(){
        $cnt = $this->user_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_10_3";
        $child = $cnt_child[$cnt_key];
        $empAssetsInsert = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];
        $message = NULL;
        $is_success = FALSE;
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if($this->auth->is_privileged($empAssetsInsert["privilege_key"], $empAssetsInsert["privilege_require"])){
                $deleteId = $this->input->post('deleteId');
                $assetsId = $this->input->post('assetsId');
                if (!empty($deleteId) && !empty($assetsId)) {
                    if ($this->user_m->delete_assign_asset()) {
                        $message ="Assign asset has been removed";
                        $is_success = TRUE;
                    } else {
                        $message = $this->auth->set_error_message("Grade exists in " . ucfirst($child['short_title']));
                    }
                } else {
                    $message ="Required data not found";
                }
            }else{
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

	//Load other document page
	public function load_other_document(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['doc_pass_para']) && !empty($_POST['doc_pass_para'])){
				$post_data = $_POST['doc_pass_para'];
				$uacc_id = $post_data['uacc_id'];
				$otherDocPath = $post_data['other_doc_path'];
				$is_edit = $post_data['is_edit'];
				$output_data['getOtherDocList'] = $this->user_m->getOtherDocList($otherDocPath, $uacc_id);
				$this->load->view('user/other_document', $output_data);
			}
		}
	}

	//Load Skill page start
	public function load_skill_page(){
		$output_data = array();
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$post_data = $_POST['skill_para'];
		$uacc_id = $post_data['user_id'];
		$is_exits_skill = $this->user_m->is_skill_exits($uacc_id); //check inserted value and get array and pass get row
		$return_data = $this->user_m->getRows($is_exits_skill); //return available skill only not display users skill.
		
		$skillView = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_1'];
		//$skillAdd = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_2'];

		if ($this->auth->is_privileged($skillView["privilege_key"], $skillView["privilege_require"])) {	
			if(isset($_POST['skill_para']) && !empty($_POST['skill_para'])){
				$post_data = $_POST['skill_para'];
				$uacc_id = $post_data['user_id'];
				$output_data["is_emp"] = TRUE;
				$output_data["cnt_settings"] = array(
					"cnt" => $cnt,
					"cnt_child" => $cnt_child,
					"cnt_key" => $cnt_key,
					"child" => $child,
				);
				$output_data['skill_auto_data'] = $return_data; //pass skill value in view page

				$this->load->view('user/skill_load', $output_data);
			}
		}
	}

	public function skillAddFun(){ //skill insert code
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$empSkillsInsert = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_2'];
		$id = NULL;
		$message = NULL;
		$is_success = FALSE;
		$storeSkillData = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($empSkillsInsert["privilege_key"], $empSkillsInsert["privilege_require"])){
				if (isset($_POST["skillAllData"]) && !is_null($_POST["skillAllData"])) {
					$getUserSkill = $this->user_m->is_skill_exits($_POST['uacc_id']);
					if(!empty($getUserSkill)){
						foreach ($getUserSkill as $key => $value) {
							$storeSkillData[] = $value['skill_id'];
						}
					}
					$isValid = TRUE;
					foreach ($_POST["skillAllData"] as $key=>$values1) {
						foreach ($values1 as $key=>$values2) {
							if((empty($values2['skillName'])) || (empty($values2['skillId']))){
								$isValid = FALSE;
								$message = "Skillname field is Required <br/>";
							}
							if (!in_array($values2['skillId'], $storeSkillData)){
								array_push($storeSkillData, $values2['skillId']);
							}else{
								$isValid = FALSE;
								$message = "Not add dublicate skill this skill already exits <br/>";
							}
							if($values2['experience'] == "" || $values2['experience'] < intval(0)){
								$isValid = FALSE;
								$message .= "Experience no. of year Field is Required <br/>";
							}
							if(($values2['rating'] <= intval(0))){
								$isValid = FALSE;
								$message .= "Rating field is Required <br/>";
							}
						} 
					}
					if ($isValid === TRUE) {
						if(!empty($this->user_m->skillAdd())){
							$is_success = TRUE;
							$message = "Skill has been added.";
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}
				} else {
					$message = "Skill has been not added";
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	//Update User Skill
	public function skillUpdateFun(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$empSkillUpdate = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_3'];
		$id = NULL;
		$message = NULL;
		$is_success = FALSE;
		$storeSkillData = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($empSkillUpdate["privilege_key"], $empSkillUpdate["privilege_require"])){
				if(isset($_POST['skillAllUpdatedData']) && !empty($_POST['skillAllUpdatedData'])){
					$isValid = TRUE;
					$updateSkillData = $_POST['skillAllUpdatedData'];
					$resultData = $this->user_m->getSkillEditedDetails($updateSkillData['uacc_id'], $updateSkillData['id']);
	
					if(isset($resultData) && !empty($resultData)){
						if($updateSkillData['experience'] == "" || $updateSkillData['experience'] < intval(0) || $updateSkillData['experience'] < $resultData->experience){
							$isValid = FALSE;
							$message .= "Enter Valid Experience Value <br/>";
						}
						if(($updateSkillData['rating'] <= intval(0))){
							$isValid = FALSE;
							$message .= "Rating field is Required <br/>";
						}
	
						if ($isValid === TRUE) {
							if(!empty($this->user_m->skill_update())){
								$is_success = TRUE;
								$message = "Skill has been updated.";
							} else {
								$message = $this->auth->set_error_message("Error while updating record");
							}
						}
					}
				}else{
					$message = "Skill has not been updated";
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				return;
			}else {
				$this->auth->set_error_message("Invalid method");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
			
		
	}
	//update skill data
	public function getSkillEditedDetails(){	
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$empSkillUpdate = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_3'];
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($empSkillUpdate["privilege_key"], $empSkillUpdate["privilege_require"])){
				$resultData = $this->user_m->getSkillEditedDetails(); 
			if(isset($resultData) && !empty($resultData)){
				$message ="Skill get success";
				$is_success = TRUE;
			}else{
				$message ="Skill is not available";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "result" => $resultData));
			return;
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
}
	//display skill
	public function filterSkillData() {
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_8";
		$child = $cnt_child[$cnt_key];
		$uacc_id = $_POST['uacc_id'];
		$list = $this->user_m->get_datatables_skill();
		$data = array();
		//$no = $_POST['start'];
		foreach ($list as $value) {		
			//$no++;
			$row = array();
			$edit_str = NULL;
			$delete_str = NULL;
			$id = $value->id;

			//$rangedata = "<li><a title='Edit' class='skill_range_btn' href='javascript:void(0);'><i class='icon-plus-circle2 theme-color font-lg'></i></a></li>";

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#skillDeleteBtn' title='Delete' 
				data-popup='tooltip' class='listDeleteButton text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
			if($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))){
				$edit_str = "<li><span title='Edit' data-popup='tooltip' class='listEditButton' data-id='" . $id . "'><i class='icon-pencil7 theme-color font-lg'></i></span></li>";
			}

			$row[] = "<span class='skill-span' id='".$id."'>".$value->name."</span>";
			$row[] = $value->experience;
			$row[] = $value->rating;
			$row[] = $value->description;
			$row[] = "<ul class='icons-list'>" . $rangedata . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->user_m->count_filtered_skill(),
			"recordsFiltered" => $this->user_m->count_filtered_skill(),
			"data" => $data,
		);
		echo json_encode($output);
	}

	//Delete Skills by user
	public function deleteSkillFun(){
		$cnt = $this->user_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_10_3";
		$child = $cnt_child[$cnt_key];
		$empSkillDelete = $cnt_child["cnt_10_8"]['childs']['cnt_10_8_4'];
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($empSkillDelete["privilege_key"], $empSkillDelete["privilege_require"])){
				$deleteId = $this->input->post('deleteId');
				if (!empty($deleteId)) {
					if ($this->user_m->deleteSkillFun()) {
						$message ="Skill has been removed";
						$is_success = TRUE;
					} else {
						$message ="Skill not removed";
					}
				} else {
					$message ="Required data not found";
				}
			}else{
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
	//end skill load code

	//Directly Download Aws file
	function aws_file($docId){
		if(isset($_SERVER['HTTP_REFERER'])){
			if(is_numeric($docId) && !empty($docId)){
					$get_doc_data = $this->user_m->getDocData($docId);
					if($get_doc_data){
						$s3_file_path = $get_doc_data->path;
						$s3_file_type = $get_doc_data->type;
						$s3_pro_id = $get_doc_data->pro_id;
						$s3_other_doc = $get_doc_data->other_doc;
						if($s3_file_type == intval(1)){
							$s3_slug_file_name = $get_doc_data->name;
							$s3_file = $s3_file_path.$s3_slug_file_name;
							$object = $this->s3_upload->get_file($s3_file);
							header('Content-Description: File Transfer');
							header('Content-Type: ' . $object->ContentType);
							header('Content-Disposition: attachment; filename=' . $s3_slug_file_name);
							header('Expires: 0');
							header('Cache-Control: must-revalidate');
							header('Pragma: public');
							echo $object->body;exit;
						}else{
							$this->auth->set_error_message("Folder Not allow to Download");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}else{
						$this->auth->set_error_message("File not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."docs/create/");
					}
			}else{
				$this->auth->set_error_message("Invalid document id");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	function user_acc_script_to_run() {
		$uacc_id = $_GET['uacc_id'];
	
		// Perform the delete operation
		$this->db->where('uacc_id', $uacc_id);
		if ($this->db->delete('user_accounts')) {
			echo "Record deleted successfully";
		} else {
			echo "Problem in deleting record";
		}
	}

	//Temporery run for insert user related data
	/* public function run_salary(){
		$salaryData = array();
		$getSalaryTempData = array();
		$salaryDataInsert = array();
		$salaryDataUpdate = array();
		$userActiveList = get_user_active_list();
		$currentUserId = $this->current_user["uacc_id"];
		$sr_no = 1;
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			if(!empty($userActiveList)){
				$this->db->select('t9.uacc_id');
				$this->db->from('user_account_salary t9');
				$dataGet = $this->db->get();
				if ($dataGet->num_rows() > 0) {
					$getTempData = $dataGet->result_array();
					foreach ($getTempData as $key => $val) {
						$getSalaryTempData[] =  $val['uacc_id'];
					}
				}

				foreach ($userActiveList as $key => $activeRec) {

					$uacc_id = $uacc_ctc = $salaryClassId = NULL;
					$cal_basic = $cal_conveyance = $cal_medical = $cal_special = $cal_hra = $cal_lta = $cal_provident_fund = $cal_professional_tax = $cal_employer_esic = $cal_employee_esic = $cal_perform_allow = $net_amount = $grossPay = 0;

					$uacc_id = $activeRec['uacc_id'];
					$uacc_ctc = $activeRec['uacc_ext_salary'];
					$salaryClassId = $activeRec['uacc_ext_salary_classes'];

					if($uacc_id && $uacc_ctc && $salaryClassId){
						
						$this->db->select('t1.*');
						$this->db->where('t1.scls_is_active', TRUE);
						$this->db->where('t1.scls_id', $salaryClassId);
						$this->db->from('salary_classes t1');
						$temp_salary_classes_data = $this->db->get();
						if ($temp_salary_classes_data->num_rows() > 0) {
							$salary_classes_data = $temp_salary_classes_data->row_array();
							if (isset($salary_classes_data) && !empty($salary_classes_data)) {
								if ($uacc_ctc > 0) {
									$cal_basic = $cal_conveyance = $cal_medical = $cal_special = $cal_hra = $cal_lta = $cal_provident_fund = $cal_professional_tax = $cal_employer_esic = $cal_employee_esic = $cal_perform_allow = 0;
			
									if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
										if (intval($salary_classes_data["scls_basic_type"]) === 1) {
											$cal_basic = floatval(((floatval($uacc_ctc) ) * floatval($salary_classes_data["scls_basic_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
											$cal_basic = floatval($salary_classes_data["scls_basic_value"]);
										}
									}
							
									if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
										if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
											$cal_conveyance = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
											$cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
										}
									}
							
									if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
										if (intval($salary_classes_data["scls_medical_type"]) === 1) {
											$cal_medical = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_medical_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
											$cal_medical = floatval($salary_classes_data["scls_medical_value"]);
										}
									}
							
									$temp_cal_basic = $cal_basic;
									if ($cal_basic > 15000) {
										$temp_cal_basic = 15000;
									}
							
									if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])) {
										if (intval($salary_classes_data["scls_special_type"]) === 1) {
											$cal_special = floatval(( (floatval($cal_basic)) * floatval($salary_classes_data["scls_special_value"])) / 100);
											$cal_special = ($cal_special < 0) ? '0' : $cal_special;
										} elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
											$cal_special = floatval($salary_classes_data["scls_special_value"]);
										}
									}
							
									if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
										if (intval($salary_classes_data["scls_hra_type"]) === 1) {
											$cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
											$cal_hra = floatval($salary_classes_data["scls_hra_value"]);
										}
									}
							
									if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
										if (intval($salary_classes_data["scls_lta_type"]) === 1) {
											$cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
											$cal_lta = floatval($salary_classes_data["scls_lta_value"]);
										}
									}
							
									if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
										if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
											$cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
											$cal_provident_fund = floatval($cal_provident_fund / 2);
										} elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
											$cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
											$cal_provident_fund = floatval($cal_provident_fund / 2);
										}
									}
							
									if (isset($salary_classes_data["scls_professional_tax_type"]) && isset($salary_classes_data["scls_professional_tax_value"])) {
										if (intval($salary_classes_data["scls_professional_tax_type"]) === 1) {
											$cal_professional_tax = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_professional_tax_value"])) / 100);
										} elseif (intval($salary_classes_data["scls_professional_tax_type"]) === 2) {
											$cal_professional_tax = floatval($salary_classes_data["scls_professional_tax_value"]);
										}
									}
							
									//ESIC related code
									$epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
									$grossPay = ($uacc_ctc - round(floatval($cal_provident_fund)));
									if($grossPay <= $epicSalaryLimit){
										$allowEpicDeduction = TRUE;
									}
							
									if($allowEpicDeduction){
										if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
											if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
												$cal_employer_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
											} elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
												$cal_employer_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employer_value"]));
											}
										}
							
										if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
											if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
												$cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
											} elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
												$cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
											}
										}
									}
			
									$cal_earning1 = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);
			
									$cal_total_ded = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_provident_fund) + $cal_employer_esic + $cal_employee_esic);
							
									$totalEarningDeduction = ($cal_earning1 + $cal_total_ded);
									
									//New Special Allowance
									if ($cal_special == 0) {
										if($totalEarningDeduction > $uacc_ctc){
											$cal_special = 0;
										}else{
											$cal_special = ($uacc_ctc - $totalEarningDeduction);
										}
									}else{
										$cal_perform_allow = $uacc_ctc - ($cal_earning1);
										if($uacc_ctc < $cal_perform_allow){
											$cal_perform_allow = floatval($cal_perform_allow - $uacc_ctc);
										}
										if($cal_perform_allow < 0){
											if($cal_special > 0){
												$cal_special = floatval($cal_special - abs($cal_perform_allow));
											}else{
												$cal_special = floatval(abs($cal_perform_allow));
											}
											$cal_perform_allow = 0;
										}
									}
									
									$net_amount = $uacc_ctc - $cal_total_ded;

									if (in_array($uacc_id, $getSalaryTempData)){
										$salaryDataUpdate[] = array(
											'uacc_id' => $uacc_id,
											'uc_ctc' => $uacc_ctc,
											'uc_gross' => $grossPay,
											'uc_basic' => $cal_basic,
											'uc_hra' => $cal_hra,
											'uc_lta' => $cal_lta,
											'uc_conveyance_allowance' => $cal_conveyance,
											'uc_medical_allowance' => $cal_medical,
											'uc_special_allowance' => $cal_special,
											'uc_pt' => $cal_professional_tax,
											'uc_performance_allowance' => $cal_perform_allow,
											'uc_employee_pf' => $cal_provident_fund,
											'uc_employer_pf' => $cal_provident_fund,
											'uc_empolyee_esic' => $cal_employee_esic,
											'uc_employer_esic' => $cal_employer_esic,
											'uc_net_amount' => $net_amount,
											'created_by' => $currentUserId,
											'updated_by' => $currentUserId,
											'created_date' => date("Y-m-d H:i:s"),
											'updated_date' => date("Y-m-d H:i:s"),
											'is_delete' => 0,
										);
										echo "<br/> sr no: ". $sr_no ."  uacc_id: ".$uacc_id." Name: ".$activeRec['first_name']." ".$activeRec['last_name'];
									}else{
										$salaryDataInsert[] = array(
											'uacc_id' => $uacc_id,
											'uc_ctc' => $uacc_ctc,
											'uc_gross' => $grossPay,
											'uc_basic' => $cal_basic,
											'uc_hra' => $cal_hra,
											'uc_lta' => $cal_lta,
											'uc_conveyance_allowance' => $cal_conveyance,
											'uc_medical_allowance' => $cal_medical,
											'uc_special_allowance' => $cal_special,
											'uc_pt' => $cal_professional_tax,
											'uc_performance_allowance' => $cal_perform_allow,
											'uc_employee_pf' => $cal_provident_fund,
											'uc_employer_pf' => $cal_provident_fund,
											'uc_empolyee_esic' => $cal_employee_esic,
											'uc_employer_esic' => $cal_employer_esic,
											'uc_net_amount' => $net_amount,
											'created_by' => $currentUserId,
											'updated_by' => $currentUserId,
											'created_date' => date("Y-m-d H:i:s"),
											'updated_date' => date("Y-m-d H:i:s"),
											'is_delete' => 0,
										);
										echo "<br/> sr no: ". $sr_no ."  uacc_id: ".$uacc_id." Name: ".$activeRec['first_name']." ".$activeRec['last_name'];
									}
								}
							}
						}
					}
					$sr_no++;
				}

				if(!empty($salaryDataInsert)){
					$result = $this->db->insert_batch('user_account_salary', $salaryDataInsert);
					echo "<br/><br/><br/> Operation is successfully completed.  affected_rows: ".$result;
				}

				if(!empty($salaryDataUpdate)){
					$result1 = $this->db->update_batch('user_account_salary', $salaryDataUpdate, 'uacc_id');
					echo "<br/><br/><br/> Operation is successfully completed.  affected_rows: ".$result1;
				}
				
			}
		}
	} */

	//This function created temporery need to delete
	/*function update_user_letters_key(){
		$documentsArray = array();
		$is_admin = $this->auth->is_admin();
		if($is_admin){
			$sql_select = array("t1.*");
			$this->db->select($sql_select);
			$this->db->from('user_letters t1');
			$this->db->order_by('t1.id', 'DESC');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$get_letters_data = $sql_query->result_array();
				if($get_letters_data && !empty($get_letters_data)){
					echo "get_letters_data: <pre>";print_r($get_letters_data);exit;
					foreach ($get_letters_data as $key => $letter_value) {
						$get_letter_type_key = $letter_value['letter_type_key'];
						$uacc_id = $letter_value['uacc_id'];
						$id = $letter_value['id'];
						if(!isset($documentsArray[$get_letter_type_key])){
							$documentsArray[$get_letter_type_key] = $letter_value;
						}
					}
				}
			}
		}
	}*/

	/**For update user experience record, this function created temporery for updating user experience */
	/* public function update_experience(){
		$response = $this->user_m->get_uacc_id();
		$current_date =  date("Y-m-d");
		$company_exp_year = $company_exp_month = 0;
		$i = 1;

			foreach ($response as $key => $value) {
				$uacc_id = $value['uacc_id'];
				$current_response = $this->user_m->get_current_experience($uacc_id);

					if($current_response){
						//Total Experience
						$uacc_ext_join_date = $current_response->uacc_ext_join_date;
						$current_year_exp = $current_response->uacc_ext_user_exp_year;
						$current_month_exp = $current_response->uacc_ext_user_exp_month;
						$current_total_experience = $current_year_exp.".".$current_month_exp;

						$current_total_month_exp = (($current_year_exp*12)+$current_month_exp);
						//echo "Total Experience: " .$current_total_month_exp;echo "<br/>";exit;

						if($current_year_exp == 0 && $current_month_exp == 0){
							$interview_time_exp_year = 0;
							$interview_time_exp_month = 0;
						}else{
							//Company Experience
							$joining_date = $uacc_ext_join_date;
							$current_date = date("Y-m-d");
							$diff = abs(strtotime($current_date) - strtotime($joining_date));
							$company_exp_year = floor($diff / (365*60*60*24));
							$company_exp_month = floor(($diff - $company_exp_year * 365*60*60*24) / (30*60*60*24));
							$company_total_experience = $company_exp_year.".".$company_exp_month;

							$company_total_month_exp = ( ($company_exp_year*12) + $company_exp_month);

							if($joining_date <= "2020-01-10"){
								$company_total_month_exp = ($company_total_month_exp)+ 2;
							}

								//Substraction process and get Interview time Experience
								$interview_total_month = ($current_total_month_exp-$company_total_month_exp);
								$interview_time_exp_year = intval($interview_total_month/12);
								$interview_time_exp_month = ($interview_total_month % 12);
						}
							//Update experience with interview time experience
							$update_interview_time_exp = $this->user_m->interview_time_experience_update($uacc_id, $interview_time_exp_year, $interview_time_exp_month );

								if($update_interview_time_exp){
									echo $uacc_id." Success ".$i."<br/>";
								}else{
									echo $uacc_id." False ".$i."<br/>";
								}
					}
					$i++;
			}
	} */


	/* public function getShiftGender(){
		//PATH : http://nims.innvonixtech.com/user/getShiftGender
		$get_user_data = get_user_active_list();
		
		foreach ($get_user_data as $key => $value) {
			$getGender = NULL;
			$getCandId = $value['uacc_cand_id']; 
			$getUserId = $value['uacc_id'];
			$getCandData = get_candidate_data($getCandId);
			$getGender = $getCandData[0]['cand_gender'];
			
			$data = array("uacc_gender" => $getGender);
			$this->db->where('uacc_id', $getUserId);
			$this->db->update('user_accounts_extrainfo', $data);
		}
		
	} */

	//One time script to generate UUIDS of all the users
	public function EnterUserUuid(){
		$getUserList = get_user_active_list(); //get Active User List
		foreach ($getUserList as $key => $value) {
			$userId = $value['uacc_id'];
			$useremail = $value['uacc_email'];

			$generateUUID = uniqid(); //UUID generator

			$data = array("uuid" => $generateUUID);
			$this->db->where('uacc_id', $userId);
			$isStatus = $this->db->update('user_accounts', $data);

			if($isStatus == 1){
				echo "Updated :-  ". $useremail ." UUID !. <br />";
			}
		}
		exit;
	}
	/** END SCRIPT */
	/** Run script to give view permission of all the users */
	public function give_group_permission_script(){
		$where = "t1.password_group_id is  NOT NULL";
		$this->load->helper('password_helper');
		$this->db->select('t1.*');
		$this->db->from('password_shares t1');
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where($where);
		$this->db->group_by('t1.password_creation_id');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$get_password_data = $sql_query->result_array();
			foreach ($get_password_data as $key => $value) {
				$group_id = $value['password_group_id'];
				$creater_user_id = $value['from_uacc_id'];
				$get_group_user_list = get_group_user_active_list($get_password_data[0]['password_group_id'], $creater_user_id);
				foreach ($get_group_user_list as $key => $userValue) {
					$this->db->select('t1.to_uacc_id');
					$this->db->from('password_shares t1');
					$this->db->where('t1.is_delete', FALSE);
					$this->db->where('t1.password_group_id', $group_id);
					$this->db->where('t1.to_uacc_id', $userValue['uacc_id']);
					$this->db->where('t1.from_uacc_id', $creater_user_id);
					$this->db->where('t1.password_creation_id', $value['password_creation_id']);
					$sql_query_get_password_exits = $this->db->get();
					if($sql_query_get_password_exits->num_rows() > 0){

					}else{
						$insert_password_with_permission = array(
							"password_creation_id" => $value['password_creation_id'],
							"password_group_id" => $value['password_group_id'],
							"to_uacc_id" => $userValue['uacc_id'],
							"from_uacc_id" => $creater_user_id,
							"password_permission" => intval(2),
							"created_by" => $creater_user_id,
							"updated_by" => $creater_user_id,
							"created_date" => date("Y-m-d H:i:s"),
							"updated_date" =>date("Y-m-d H:i:s"), 
							"is_delete" => FALSE,
						);
	
						$this->db->insert('password_shares', $insert_password_with_permission); //insert read permission
						echo "sucess this passworrd >>>>>>>> ".$creater_user_id. "this password >>>>>>>>". $value['password_creation_id'];
						echo "<br>";
					}
				}
			}
		}
	}

	public function send_invitation_mail(){
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
				$this->load->library('email');
				$uacc_id = $_POST['uacc_id'];

				$this->db->select('uacc_email');
				$this->db->from('user_accounts');
				$this->db->where('uacc_id',$uacc_id);
				$query = $this->db->get();
				
			if(count($query->result()) > 0){
				if(isset($uacc_id) && !empty($uacc_id)){

					$email_data["to"] = 'happy.chaudhari@innvonix.com';
					$email_data["subject"] = 'Invitation mail';
					$email_data["message"] = "welcome to Nixtner Family";
					if (!send_email_dynamic($email_data)) {
						$this->auth->set_error_message("Something went to wrong in email sending");
					}
						
					if(isset($response) && !empty($response)){
						$message ="Mail sent successfully";
						$is_success = TRUE;
					}
					$this->auth->clear_messages();
					echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "result" => $response));
					return;
				}
			
			}else{
				$this->auth->set_error_message("Invalid method");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}		
		}	

	}

	public function sendBirthdayAnniversaryEmails(){
		$this->load->library('email');
	
		$today = date('m-d');  // Get current date without the year part (MM-DD)
		
		// Query the database to get users with matching birthdate or anniversary
		$this->db->select('emp_id,first_name,uacc_email');
		$this->db->from('user_accounts');
		$this->db->group_start();
		$this->db->where("DATE_FORMAT(uacc_dob, '%m-%d')", $today);
		$this->db->or_where("DATE_FORMAT(uacc_anniversary_dt, '%m-%d')", $today);
		$this->db->group_end();
		$query = $this->db->get();
		$users = $query->result();
		
		// Send emails to the identified users
		foreach ($users as $user) {
			$email_data["to"] = $user->uacc_email;
			$email_data["subject"] = 'Birthday / Anniversary Greetings';
			$email_data["message"] = "Dear {$user->first_name},\n\nHappy Birthday or Anniversary! We wish you a joyous day filled with happiness and celebration.\n\nBest regards,\nYour Company";
			
			// Send the email
			if (!send_email_dynamic($email_data)) {
				// Handle email sending failure, if necessary
				$this->auth->set_error_message("Something went wrong in email sending");
			}
		}
		
		// Clear any error messages
		$this->auth->clear_messages();
		
		// Return response
		echo json_encode(array("is_success" => TRUE, "msg_string" => "Emails sent successfully"));
	}

	/** NET IN HAND FROM CTC TASK */
	public function ctc_onhand_ctc() {	
		$allowEpicDeduction = FALSE;
		$uacc_ctc = $_POST['salaryAmount'];
		$uacc_salary_classes = $_POST['offeredSalaryClassValue'];
		$salary_classes_data = array();
		$cal_provident_fund = 0;
		$cal_perform_allow = 0;
		/* get Salary Class of user from Salary Classes table */
		$this->db->select('t1.*');
		$this->db->where('t1.scls_is_active', TRUE);
		$this->db->where('t1.scls_id', $uacc_salary_classes);
		$this->db->from('salary_classes t1');
		$temp_salary_classes_data = $this->db->get();
		if ($temp_salary_classes_data->num_rows() > 0) {
			$salary_classes_data = $temp_salary_classes_data->row_array();
		}

		$cal_perform_bonus = $cal_perform_variable = $cal_perform_encashed = 0;
		$cal_employer_esic = $cal_employee_esic = 0;

		if (isset($salary_classes_data) && !empty($salary_classes_data)) {
			if ($uacc_ctc > 0) {
				if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
					if (intval($salary_classes_data["scls_basic_type"]) === 1) {
						$cal_basic = floatval(((floatval($uacc_ctc) ) * floatval($salary_classes_data["scls_basic_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
						$cal_basic = floatval($salary_classes_data["scls_basic_value"]);
					}
				}
				

				if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
					if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
						$cal_conveyance = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
						$cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
					}
				}

				if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
					if (intval($salary_classes_data["scls_medical_type"]) === 1) {
						$cal_medical = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_medical_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
						$cal_medical = floatval($salary_classes_data["scls_medical_value"]);
					}
				}

				//PF calculation condition changed as per the discussion with the HR Department on 29-09-2026. As per the newly discussed requirements, there is no change in the existing PF contribution for Basic Wage up to ₹15,000; for Basic Wage above ₹15,000 and up to ₹25,000, PF contribution is calculated at 24% of the Basic Wage in total; and for Basic Wage above ₹25,000, the total PF contribution is capped at ₹6,000.
				$temp_cal_basic = $cal_basic;
				if ($cal_basic > 25000) {
					$temp_cal_basic = 25000;
				}

				if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])) {
					if (intval($salary_classes_data["scls_special_type"]) === 1) {
						$cal_special = floatval(( (floatval($cal_basic)) * floatval($salary_classes_data["scls_special_value"])) / 100);
						$cal_special = ($cal_special < 0) ? '0' : $cal_special;
					} elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
						$cal_special = floatval($salary_classes_data["scls_special_value"]);
					}
				}


				

				if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
					if (intval($salary_classes_data["scls_hra_type"]) === 1) {
						$cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
						$cal_hra = floatval($salary_classes_data["scls_hra_value"]);
					}
				}

				if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
					if (intval($salary_classes_data["scls_lta_type"]) === 1) {
						$cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
						$cal_lta = floatval($salary_classes_data["scls_lta_value"]);
					}
				}

				if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
					if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
						$cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
						$cal_provident_fund = floatval($cal_provident_fund / 2);
					} elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
						$cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
						$cal_provident_fund = floatval($cal_provident_fund / 2);
					}

					
				}

				if (isset($salary_classes_data["scls_professional_tax_type"]) && isset($salary_classes_data["scls_professional_tax_value"])) {
					if (intval($salary_classes_data["scls_professional_tax_type"]) === 1) {
						$cal_professional_tax = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_professional_tax_value"])) / 100);
					} elseif (intval($salary_classes_data["scls_professional_tax_type"]) === 2) {
						$cal_professional_tax = floatval($salary_classes_data["scls_professional_tax_value"]);
					}
				}

				//ESIC related code
				$epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
				$grossPay1 = ($uacc_ctc - round(floatval($cal_provident_fund)));

				if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
					$cal_employer_esic = floatval(0);
					if(!empty($salary_classes_data["scls_esic_employer_value"])){
						if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
							$cal_employer_esic = floatval((floatval($grossPay1) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
						} elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
							$cal_employer_esic = floatval($salary_classes_data["scls_esic_employer_value"]);
						}
					}
				}

				//New Gross Amount Calculation  Date:- 23/02/2022
				$grossPay_ESIC = round($grossPay1 - floatval($cal_employer_esic)); //Gross2 Amount
				if($grossPay1 <= $epicSalaryLimit){
					$grossPay = $grossPay_ESIC; //ESIC Flage TRUE
					if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
						if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
							$cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
						} elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
							$cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
						}
					}
				}else{
					$grossPay = $grossPay1;
					$cal_employer_esic = floatval(0.0);
					$cal_employee_esic = floatval(0.0);
				}
				
				if($grossPay <= $epicSalaryLimit){
					$allowEpicDeduction = TRUE;
				}



				$cal_earning1 = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);
			
				$cal_total_ded = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_provident_fund) + $cal_employer_esic + $cal_employee_esic);

				$totalEarningDeduction = ($cal_earning1 + $cal_total_ded);

				$total_ded_col_display = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_employee_esic) );

				// $salm_gross_earning = floatval($uacc_ctc - $cal_provident_fund);
				$salm_gross_earning = round(floatval($grossPay));
				
				//New Special Allowance
				if ($cal_special == 0) {
					if($totalEarningDeduction > $uacc_ctc){
						$cal_special = 0;
					}else{
						$cal_special = ($uacc_ctc - $totalEarningDeduction);
					}
				}else{
					$cal_perform_allow = $uacc_ctc - ($cal_earning1);
					
					if($uacc_ctc < $cal_perform_allow){
						$cal_perform_allow = floatval($cal_perform_allow - $uacc_ctc);
					}

					if($cal_perform_allow < 0){
						if($cal_special > 0){
							$cal_special = floatval($cal_special - abs($cal_perform_allow));
						}else{
							$cal_special = floatval(abs($cal_perform_allow));
						}
						$cal_perform_allow = 0;
					}
				}

				$total_earning = ($cal_earning1 + $cal_perform_allow);

				$net_amount = $uacc_ctc - $cal_total_ded;
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "net_amount" => $net_amount));
				return;
			}
			
		}
	}
	/**
	* For adding the confirmation questions
	*/
	public function addConfirmationQuestions(){
		$is_success = FALSE;
		$message = "";
		if ($this->input->is_ajax_request()) {
			if($_POST['confirmationQuestions'] || $_POST['probationQuestions']){
				$addquestions = $this->user_m->addConfirmationQuestions();

				if($addquestions){
					$message ="Confirmation Questions added successfully";
					$is_success = TRUE;
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				return;
			}else{
				$message ="Please provide confirmation questions";
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			}
		}else{
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/**
	 * To get the confirmation questions to display user side 
	 */
	// public function getConfirmationQuestions(){
	// 	$is_success = FALSE;
	// 	$message = "";
	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if($_POST['uacc_id'] && !empty($_POST['uacc_id'])){
	// 			$getConfirmationQuestions = $this->user_m->getConfirmationQuestions($_POST['uacc_id']);

	// 			if($getConfirmationQuestions){
	// 				$message ="Confirmation Questions get successfully";
	// 				$is_success = TRUE;
	// 			}
	// 			$this->auth->clear_messages();
	// 			echo json_encode(array("is_success" => $is_success, "msg_string" => $message , "confirmationQuestions" => $getConfirmationQuestions));
	// 			return;
	// 		}else{
	// 			$message ="Unable to get questions";
	// 			$this->auth->clear_messages();
	// 			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	// 		}
	// 	}else{
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }
	// /**
	//  * To save the user answers given by the reporting manager
	//  * */
	// public function saveUserAnswers(){
	// 	$is_success = FALSE;
	// 	$message = "";
	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if($_POST['userAnswers'] && !empty($_POST['userAnswers'])){
	// 			$userAnswers = $this->user_m->saveUserAnswers();
	// 			if($userAnswers){
	// 				$message = "Answers are submitted";
	// 				$is_success = TRUE;
	// 			}
	// 		}else{
	// 			$message ="Error in saving answers";
	// 			$is_success = FALSE;
	// 		}
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	// 	}else{
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }

	/** ctc from net in hand task */ 

	// public function ctc_from_net_in_hand(){
	// 	$allowEpicDeduction = FALSE;
	// 	$uacc_ctc = $_POST['salaryAmount'];
	// 	$uacc_salary_classes = $_POST['offeredSalaryClassValue'];
	// 	$salary_classes_data = array();
	// 	$cal_provident_fund = 0;
	// 	$cal_perform_allow = 0;
	// 	/* get Salary Class of user from Salary Classes table */
	// 	$this->db->select('t1.*');
	// 	$this->db->where('t1.scls_is_active', TRUE);
	// 	$this->db->where('t1.scls_id', $uacc_salary_classes);
	// 	$this->db->from('salary_classes t1');
	// 	$temp_salary_classes_data = $this->db->get();
	// 	if ($temp_salary_classes_data->num_rows() > 0) {
	// 		$salary_classes_data = $temp_salary_classes_data->row_array();
	// 	}

	// 	$cal_perform_bonus = $cal_perform_variable = $cal_perform_encashed = 0;
	// 	$cal_employer_esic = $cal_employee_esic = 0;

	// 	if (isset($salary_classes_data) && !empty($salary_classes_data)) {
	// 		if ($uacc_ctc > 0) {
	// 			if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
	// 				if (intval($salary_classes_data["scls_basic_type"]) === 1) {
	// 					$cal_basic = floatval(((floatval($uacc_ctc) ) * floatval($salary_classes_data["scls_basic_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
	// 					$cal_basic = floatval($salary_classes_data["scls_basic_value"]);
	// 				}
	// 			}


	// 			if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
	// 				if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
	// 					$cal_conveyance = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
	// 					$cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
	// 				}
	// 			}

	// 			if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
	// 				if (intval($salary_classes_data["scls_medical_type"]) === 1) {
	// 					$cal_medical = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_medical_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
	// 					$cal_medical = floatval($salary_classes_data["scls_medical_value"]);
	// 				}
	// 			}

	// 			$temp_cal_basic = $cal_basic;
	// 			if ($cal_basic > 15000) {
	// 				$temp_cal_basic = 15000;
	// 			}

	// 			if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])) {
	// 				if (intval($salary_classes_data["scls_special_type"]) === 1) {
	// 					$cal_special = floatval(( (floatval($cal_basic)) * floatval($salary_classes_data["scls_special_value"])) / 100);
	// 					$cal_special = ($cal_special < 0) ? '0' : $cal_special;
	// 				} elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
	// 					$cal_special = floatval($salary_classes_data["scls_special_value"]);
	// 				}
	// 			}
				

	// 			if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
	// 				if (intval($salary_classes_data["scls_hra_type"]) === 1) {
	// 					$cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
	// 					$cal_hra = floatval($salary_classes_data["scls_hra_value"]);
	// 				}
	// 			}

	// 			echo "scls_hra_type \n";
	// 			print_r($cal_hra);
	// 			exit;

	// 			if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
	// 				if (intval($salary_classes_data["scls_lta_type"]) === 1) {
	// 					$cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
	// 					$cal_lta = floatval($salary_classes_data["scls_lta_value"]);
	// 				}
	// 			}


				

	// 			if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
	// 				if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
	// 					$cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
	// 					$cal_provident_fund = floatval($cal_provident_fund / 2);
	// 				} elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
	// 					$cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
	// 					$cal_provident_fund = floatval($cal_provident_fund / 2);
	// 				}

					
	// 			}

	// 			if (isset($salary_classes_data["scls_professional_tax_type"]) && isset($salary_classes_data["scls_professional_tax_value"])) {
	// 				if (intval($salary_classes_data["scls_professional_tax_type"]) === 1) {
	// 					$cal_professional_tax = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_professional_tax_value"])) / 100);
	// 				} elseif (intval($salary_classes_data["scls_professional_tax_type"]) === 2) {
	// 					$cal_professional_tax = floatval($salary_classes_data["scls_professional_tax_value"]);
	// 				}
	// 			}

	// 			//ESIC related code
	// 			$epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
	// 			$grossPay1 = ($uacc_ctc - round(floatval($cal_provident_fund)));

	// 			if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
	// 				$cal_employer_esic = floatval(0);
	// 				if(!empty($salary_classes_data["scls_esic_employer_value"])){
	// 					if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
	// 						$cal_employer_esic = floatval((floatval($grossPay1) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
	// 					} elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
	// 						$cal_employer_esic = floatval($salary_classes_data["scls_esic_employer_value"]);
	// 					}
	// 				}
	// 			}

	// 			//New Gross Amount Calculation  Date:- 23/02/2022
	// 			$grossPay_ESIC = round($grossPay1 - floatval($cal_employer_esic)); //Gross2 Amount
	// 			if($grossPay1 <= $epicSalaryLimit){
	// 				$grossPay = $grossPay_ESIC; //ESIC Flage TRUE
	// 				if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
	// 					if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
	// 						$cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
	// 					} elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
	// 						$cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
	// 					}
	// 				}
	// 			}else{
	// 				$grossPay = $grossPay1;
	// 				$cal_employer_esic = floatval(0.0);
	// 				$cal_employee_esic = floatval(0.0);
	// 			}
				
	// 			if($grossPay <= $epicSalaryLimit){
	// 				$allowEpicDeduction = TRUE;
	// 			}


				
	// 			$cal_earning1 = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);
			
	// 			$cal_total_ded = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_provident_fund) + $cal_employer_esic + $cal_employee_esic);

	// 			$totalEarningDeduction = ($cal_earning1 + $cal_total_ded);

				


	// 			$total_ded_col_display = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_employee_esic) );

				
	// 			// echo "total_ded_col_display \n";
	// 			// print_r($total_ded_col_display);
	// 			// exit;

	// 			// $salm_gross_earning = floatval($uacc_ctc - $cal_provident_fund);
	// 			$salm_gross_earning = round(floatval($grossPay));


				
				
	// 			//New Special Allowance
	// 			if ($cal_special == 0) {
	// 				if($totalEarningDeduction > $uacc_ctc){
	// 					$cal_special = 0;
	// 				}else{
	// 					$cal_special = ($uacc_ctc - $totalEarningDeduction);
	// 				}
	// 			}else{
	// 				$cal_perform_allow = $uacc_ctc - ($cal_earning1);
					
	// 				if($uacc_ctc < $cal_perform_allow){
	// 					$cal_perform_allow = floatval($cal_perform_allow - $uacc_ctc);
	// 				}

	// 				if($cal_perform_allow < 0){
	// 					if($cal_special > 0){
	// 						$cal_special = floatval($cal_special - abs($cal_perform_allow));
	// 					}else{
	// 						$cal_special = floatval(abs($cal_perform_allow));
	// 					}
	// 					$cal_perform_allow = 0;
	// 				}
	// 			}

	// 			$total_earning = ($cal_earning1 + $cal_perform_allow);

	// 			$net_amount = $uacc_ctc + $cal_total_ded ;

	// 			// echo "net_amount \n";
	// 			// print_r($net_amount);
	// 			// exit;
	// 			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "net_amount" => $net_amount));
	// 			return;
	// 		}
	
	// 	}
		
	// }	
}
