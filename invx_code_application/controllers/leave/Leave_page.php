<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Leave_page extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("leave/leave_page_m");
		if (!($this->auth->is_privileged($this->leave_page_m->cnt["privilege_key"], $this->leave_page_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }
    

    public function index() {
		$output_data = array();
		$cnt = $this->leave_page_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_6_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$show_quarter = '';
		$startYear = NULL;
		$endYear = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$preference_setting = get_preference_setting();
			$quarter_year_limit = $preference_setting['quarter_year_limit'];

			$start_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));

			$count = 0;
			$temp = 0;
			$year_list = array();
			$quarter_temp = array();
			$current_year = date('Y');
			if(in_array(date('m'), [1,2,3])){
				$current_year = $current_year - 1;
			}
			$quarter_array = array_combine(range($current_year, $start_quarter), range($current_year, $start_quarter));

			foreach ($quarter_array as $key => $value) {
				$quarter_temp[$count] = $value;
				$count++;
			}

			foreach ($quarter_temp as $key => $value) {
				$year_list[$temp] = $value . ' - ' . ($value + 1);
				$temp++;
			}

			if (isset($_GET) && !empty($_GET)) {
				$quarter = (isset($_GET['leaveyear'])) ? $_GET['leaveyear'] : '';
				$show_quarter = str_replace(' ', '', $quarter);
			} else {
				$show_quarter = str_replace(' ', '', $year_list[0]);
			}
			
			if($show_quarter){
				$getYear = explode("-",$show_quarter);
				if($getYear){
					$startYear = $getYear[0];
					$endYear = $getYear[1];
				}
			}

			$output_data["get_leave_list"] = $this->leave_page_m->index(NULL,$startYear, $endYear);
			$output_data["year_list"] = $year_list;
			$output_data["show_quarter"] = $show_quarter;
			$output_data["cnt_settings"] = array(
				"cnt" => $cnt,
				"cnt_child" => $cnt_child,
				"cnt_key" => $cnt_key,
				"child" => $child,
			);
			$this->load->vars("active_menu_key", $cnt_key);
	
			$data['output_data'] = $output_data;
			$data['main_content'] = "leave/leave_page/index";
			$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
			$this->load->view('templates/template', $data);
			
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function post(){ /** Insert Year based leaves in selected year */
		$output_data = array();
		$cnt = $this->leave_page_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_6_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'req_year', 'label' => 'year', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {

					$req_year_temp = explode(" - ", $this->input->post("req_year", true));
					$req_year = $req_year_temp[0];

					$year_dt = new DateTime("01-01-" . $req_year);
					$current_year_dt = new DateTime();
					if ($this->leave_page_m->post()) {
						$this->auth->set_status_message(ucfirst($child['short_title'] . " has been created"));
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($cnt["url"]);
					} else {
						$this->auth->set_error_message("Error has been occur in leave year creation");
					}
				} else {
					$this->auth->set_error_message(validation_errors(" ", " "));
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}


		$preference_setting = get_preference_setting();
		$quarter_year_limit = $preference_setting['quarter_year_limit'];

		$start_quarter = date('Y', strtotime('+' . $quarter_year_limit . ' year', strtotime(date("Y"))));
		$past_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));

		$count = 0;
		$temp = 0;

		$year_list = array();
		$quarter_temp = array();
		$quarter_array = array_combine(range(date("Y"), $start_quarter), range(date("Y"), $start_quarter));
		$quarter_array2 = array_combine(range(date("Y"), $past_quarter), range(date("Y"), $past_quarter));
		$quarter = array_unique(array_merge($quarter_array2, $quarter_array));
		rsort($quarter);

		// echo "<pre>";
		// print_r($quarter_array);
		// print_r($quarter_array2);
		// print_r($quarter);
		// exit;

		foreach ($quarter as $key => $value) {
			$quarter_temp[$count] = $value;
			$count++;
		}

		foreach ($quarter_temp as $key => $value) {
			$year_list[$temp] = $value . ' - ' . ($value + 1);
			$temp++;
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
		));

		$output_data["year_list"] = $year_list;

		$data['output_data'] = $output_data;
		$data['main_content'] = "leave/leave_page/post";
		$data['page_title'] = ucwords($child["full_title"] . " - " . $cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL){  /**Update Leaves */
		$cnt = $this->leave_page_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_15_6_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		$output_data["cnt_settings"] = array(
            "cnt" => $cnt,
            "cnt_child" => $cnt_child,
            "cnt_key" => $cnt_key,
            "child" => $child,
		);

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->leave_page_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$id = $this->input->post('id');
				if (isset($id) && !empty($id)) {
					if (!$this->leave_page_m->is_exits($id)) {
						$this->auth->set_error_message("Request " . $this->leave_page_m->cnt["short_title"] . " has been not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->leave_page_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Request " . $this->leave_page_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->leave_page_m->cnt["url"]);
				}

				if (isset($_POST) && !empty($_POST)) {
					$this->load->library('form_validation');
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
					$validation_rules = array(
						array('field' => 'id', 'label' => 'id', 'rules' => 'required'),
						array('field' => 'total_paid_leave', 'label' => 'Total Paid Leave', 'rules' => 'trim|required|numeric'),
						array('field' => 'total_sick_leave', 'label' => 'Total Sick Leave', 'rules' => 'trim|required|numeric'),
						array('field' => 'total_probation_leave', 'label' => 'Total Probation Leave', 'rules' => 'trim|required|numeric'),
						array('field' => 'total_intern_leave', 'label' => 'Total  Leave', 'rules' => 'trim|required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						$reason = trim($this->input->post('reason'));
						if(!empty($this->leave_page_m->put($id, $reason))){ /**Update All on call model */
							$is_success = TRUE;
							$message = "Leaves has been updated.";
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				} else {
					$message = "Leave updated Error";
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
		$data['output_data'] = $output_data;

	}

	public function get_audit_history($id = NULL) { /** Return audit history as JSON for a leave_details record */
		header('Content-Type: application/json');
		if (!$this->input->is_ajax_request()) {
			echo json_encode(array('is_success' => FALSE, 'msg_string' => 'Invalid request'));
			return;
		}
		$id = $this->input->post('id');
		if (empty($id)) {
			echo json_encode(array('is_success' => FALSE, 'msg_string' => 'Missing ID', 'data' => array()));
			return;
		}
		$history = $this->leave_page_m->get_audit_history($id);
		echo json_encode(array('is_success' => TRUE, 'data' => $history));
		return;
	}


	//Temparary created script to get all probation data in leave qurter to leave detail
	public function run_probation(){
		$return_data = array();
		$quarterUpdateArray = array();
		$quarterInsertArray = array();
		$adminId = get_admin_id();
		$count = 1;
		$allUserData = get_user_active_list();
		if($allUserData){
			foreach ($allUserData as $key => $value) {
				$activeUSerId = $value['uacc_id'];
				$this->db->select('t1.leaq_uacc_fk , t1.leaq_probation_leave');
				$this->db->from('leave_quarter t1');
				$this->db->where('t1.leaq_uacc_fk', $activeUSerId);
				$this->db->where('t1.leaq_quarter', 0);

				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$getLeaveQuarterData = $sql_query->result_array();
					if($getLeaveQuarterData){
						foreach ($getLeaveQuarterData as $key => $quarterData) {
							$qUaccId = $leaq_probation_leave = $action = NULL;

							$qUaccId = $quarterData['leaq_uacc_fk'];
							$leaq_probation_leave = $quarterData['leaq_probation_leave'];

							$this->db->select('t2.id');
							$this->db->from('leave_details t2');
							$this->db->where('t2.uacc_id', $qUaccId);
							$this->db->where('t2.is_probation', 1);
							$this->db->where('t2.is_delete', FALSE);
							$getDataQuery = $this->db->get();
							if ($getDataQuery->num_rows() > 0) {
								$resultData = $getDataQuery->result_array();
								if($resultData){
									foreach ($resultData as $key => $getLeaveDataId) {
										$getLeaveDetailId = $getLeaveDataId['id'];
										$quarterUpdateArray[] = array(
											'id' => $getLeaveDetailId,
											'uacc_id' => $qUaccId,
											'total_probation_leave' => $leaq_probation_leave,
											"updated_date" => date("Y-m-d H:i:s"),
										);
									}
									$action = "<b>updated</b>";
								}
							}else{
								$quarterInsertArray[] = array(
									'uacc_id' => $qUaccId,
									'total_probation_leave' => $leaq_probation_leave,
									'is_probation' => 1,
									"created_by" => $adminId,
									"updated_by" => $adminId,
									"created_date" => date("Y-m-d H:i:s"),
									"updated_date" => date("Y-m-d H:i:s"),
									"is_delete" => 0,
								);
								$action = "Inserted";
							}
							echo "<br/>". $count."-".$value['first_name']. " ".$value['last_name']. " Record ".$action;
						}
					}
				}
				$count++;
			}

			if($quarterUpdateArray){
				$this->db->update_batch('leave_details', $quarterUpdateArray,'id');
			}

			if($quarterInsertArray){
				$this->db->insert_batch('leave_details', $quarterInsertArray);
			}

		}
	}
	//End Temparary Fun.

}
?>