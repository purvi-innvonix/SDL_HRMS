<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Incidents extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->load->helper('project');
		$this->load->model("projects/incidents_m");
		$this->current_user = $this->load->get_var("current_user");
		if (!($this->auth->is_privileged($this->incidents_m->cnt["privilege_key"], $this->incidents_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

	
/**
 * Load Incident page
 */
public function index(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_1 = $chids["cnt_17_1_1"];
	$message = NULL;
	$is_success = FALSE;
	$edit = FALSE;

	if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		$edit = True;
		if(isset($_POST['pro_para'])){
			$get_para = $_POST['pro_para'];
			$pro_id = $get_para['pro_id'];
			$current_user = $this->current_user["uacc_id"];
			$getPermission = get_user_roles($current_user, $pro_id); //get roles permission
			$output_data['roles'] = $getPermission;
		}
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
	$output_data['project_id'] = $pro_id;
	$output_data['edit'] = $edit;
	$data['output_data'] = $output_data;
	$this->load->view('project/incident_load', $output_data);	
}

/**
*Get dynamic data for listing page using Datatable for Incident page
*/
public function filter_data_incidents() {
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];

	$allow_edit = $cnt_child["cnt_17_1_3"];
	$allow_delete = $cnt_child["cnt_17_1_4"];

	$pro_id = $_POST['pro_id'];

	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

	$list = $this->incidents_m->get_datatables();
	$data = array();
	$no = $_POST['start'];
	$sr_no = 1;
	foreach ($list as $value) {
		$no++;
		$row = array();
		$edit_str = NULL;
		$delete_str = NULL;
		$view_str = NULL;
		$id = $title = $incident_date = $type = $created_date = $typeStore = $arrow = NULL;
		$put_link = $cnt["url"] . "put_incident/";
		$id = $value->inci_id;
		$title = $value->title;
		$incident_date = $value->date;
		$type = $value->type;
		$created_date = $value->created_date;

		$typeStore = ($type) ? "Saved" : "Draft";

		$arrow = "<a  data-id='".$id."' class='custom-arrow-link incidents-list-arrow' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i>".$sr_no."</a>";

		if ($this->auth->is_privileged($allow_edit["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE){	
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-incident-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
		}
		if ($this->auth->is_privileged($allow_delete["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
			$delete_str = "<li><a href='' data-toggle='modal' data-type='1' data-backdrop='static' data-keyboard='false' data-target='#incident_delete_modal' title='Delete' data-popup='tooltip' class='incident_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
		}
		
		$row[] = $arrow;
		$row[] = $title;
		$row[] = $typeStore;
		$row[] = date('j M, Y', strtotime($incident_date));
		$row[] = date('j M, Y', strtotime($created_date));
		$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";
		$data[] = $row;
		$sr_no++;
	}

	$output = array(
		"draw" => $_POST['draw'],
		"recordsTotal" => $this->incidents_m->count_all(),
		"recordsFiltered" => $this->incidents_m->count_filtered(),
		"data" => $data,
	);
	//output to json format
	echo json_encode($output);
}

/**
*Get incident data 
*/
public function get_incident_data(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_1 = $chids["cnt_17_1_1"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;

	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(is_numeric($_POST['incident_id']) && is_exists_incidents($_POST['incident_id'])){	
				$response = $this->incidents_m->get_incident_data();
				if($response){
					$is_success = TRUE;
				} else {
					$message = $this->auth->set_error_message("Error while getting record");
				}
			}else {
				$message =  "Requested data has been not found";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}
}

//callback validation to check due date is between project start and end date.
public function checkIncidentDate() {
	$pro_id = $incident_id = $getProjectId = $incidentDate = $stackDate = NULL;
	$pro_id = trim($this->input->post("pro_id"));
	$incidentDate = trim($this->input->post("incident_date"));

	$stackDate = trim($this->input->post("stack_date"));
	
	$incident_id = trim($this->input->post("incident_id"));
	$getProjectId = is_exists_incidents(NULL, $incident_id);
	if($pro_id){
		$pro_id = $pro_id;
	}else{
		$pro_id = $getProjectId;
	}

	if($incidentDate){
		$incidentDate = $incidentDate;
	}else{
		$incidentDate = $stackDate;
	}

	$get_project_data = array();
	$get_project_data = get_project_data($pro_id); //get all project data
	$convertStartDate = $get_project_data->project_start_date; //get project start date
	$convertEndDate = $get_project_data->project_expected_end_date; //get project end date
	$project_start_date = date("d-m-Y", strtotime($convertStartDate));
	$project_end_date =  date("d-m-Y", strtotime($convertEndDate));
	if((strtotime($incidentDate) >= strtotime($project_start_date)) && (strtotime($incidentDate) <= strtotime($project_end_date)) ){
		return TRUE;
	} else {
		$this->form_validation->set_message('checkIncidentDate',"Incident date is not between project start and end dates");
		return FALSE; 
	}
}

/**
*Insert incident data 
*/
public function post_incident(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_2";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	$file_upload = true;
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $_POST['pro_id']); //get roles permission
			
	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
					array('field' => 'title', 'label' => 'title', 'rules' => 'trim|required'),
					array('field' => 'incident_date', 'label' => 'incident date', 'rules' => 'trim|required'),
					array('field' => 'comments', 'label' => 'budget', 'rules' => 'trim|required'),
				);

				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if($this->checkIncidentDate()){ //check task added between project start and end date
						if($this->incidents_m->post_incident()){
							$is_success = TRUE;
							$message = "Incident has been added.";
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}else{
						$message = "Incident date is not between project start and end dates";
					}	
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			}else {
				$message =  "Server encounter an error";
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

/**
*Update incident data 
*/
public function put_incident(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_3 = $chids["cnt_17_1_3"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $_POST['pro_id']); //get roles permission

	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'incident_id', 'label' => 'incident id', 'rules' => 'trim|required|numeric'),
					//array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),
					array('field' => 'title', 'label' => 'title', 'rules' => 'trim|required'),
					array('field' => 'incident_date', 'label' => 'incident date', 'rules' => 'trim|required'),
					array('field' => 'comments', 'label' => 'comment', 'rules' => 'trim|required'),
				);

				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$incident_id = trim($this->input->post("incident_id"));
					if($this->checkIncidentDate()){ //check task added between project start and end date
						if($this->incidents_m->put_incident($incident_id)){
							$is_success = TRUE;
							$message = "Incident has been updated.";
						} else {
							$message = $this->auth->set_error_message("Error while updating record");
						}
					}else{
						$message = "Incident date is not between project start and end dates";
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			}else {
				$message =  "Server encounter an error";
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

/**
 * Delete incident request
 */
public function delete_incident($id=NULL, $pro_id = NULL){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_4 = $chids["cnt_17_1_4"];
	$message = NULL;
	$is_success = FALSE;
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
			if(is_numeric($id) && is_exists_incidents($id)){
				if ($this->incidents_m->delete_incident($id)) {
					$message = "Incident has been removed";
					$is_success = TRUE;
				} else {
					$message = $this->auth->set_error_message("Error into removing incident");
				}
			} else {
				$message = "Incident has been not found";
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

/**
*Get incident data 
*/
public function get_stack_holders(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_1 = $chids["cnt_17_1_1"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	
	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$incident_id = trim($this->input->post('incident_id'));
			if(is_numeric($incident_id) && is_exists_incidents($incident_id)){	
				$get_stack = $this->incidents_m->get_stack_holders($incident_id);
				$is_success = TRUE;
				if(!empty($get_stack)){
					$response = $this->getStackRowData($get_stack);
				}
			}else {
				$message =  "Requested data has been not found";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}
}

//get stack holder table data
public function getStackRowData($get_stack){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_1 = $chids["cnt_17_1_1"];
	$return_data = array();

	$pro_id = $_POST['pro_id'];
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

	if(!empty($get_stack)){
		$num=1;
		foreach ($get_stack as $key => $value) {
			$id = $incident_id = $full_name = $created_date = $created_date_display = $grade = $type = $typeStore = NULL;
			$edit_str = $delete_str = NULL;

			$id = $value["sh_id"];
			$incident_id = $value["inci_id"];
			$full_name = $value["first_name"]. " ".$value["last_name"];
			$grade = $value["grade"];
			$type = $value["type"];
			$typeStore = ($type == intval(1)) ? "Saved" : "Draft";
			$stack_date = $value["date"];
			$stack_date = new DateTime($stack_date);
			$stack_date_display = $stack_date->format('j M, Y');
			$created_date = $value["created_date"];
			$created_date = new DateTime($created_date);
			$created_date_display = $created_date->format('j M, Y');

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-stack-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
				$delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#stack_delete_modal' title='Delete' data-popup='tooltip' class='stack_list_delete_btn text-danger'><i class='icon-bin font-lg'></i></a></li>";
			}

			$return_data[] =  '<tr class="sub-reasons-tr" data-id="' . $id . '">'.
							"<td>".$num."</td>".
							"<td>" . $full_name . "</td>".
							"<td>" . $grade . "</td>".
							"<td>" . $typeStore . "</td>".
							"<td data-order='" . $created_date->getTimestamp() . "'>" . $stack_date_display . "</td>".
							"<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>".
							'</tr>';
							$num++;
		}
	}
	return $return_data;
}

//get stack
public function get_stack(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_1 = $chids["cnt_17_1_1"];
	// $child = $cnt_child[$cnt_key];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	
	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$stack_id = trim($this->input->post('stack_id'));
			if(is_numeric($stack_id) && is_exists_stack_holders($stack_id)){	
				$response = $this->incidents_m->get_stack_holders(NULL, $stack_id);
				if($response){
					$is_success = TRUE;
				}else{
					$message =  "Error while get stack holder data";
				}
			}else {
				$message =  "Requested data has been not found";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}
}

/**
*Insert stack holder data 
*/
public function post_stack_holder(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	// $child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	
	$pro_id = $_POST['pro_id'];
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission
		
	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'user_account_uacc_id', 'label' => 'user account', 'rules' => 'trim|required|numeric'),
					array('field' => 'grade', 'label' => 'grade', 'rules' => 'trim|required|numeric'),
					array('field' => 'incident_id', 'label' => 'incident id', 'rules' => 'trim|required|numeric'),
					array('field' => 'stack_date', 'label' => 'date', 'rules' => 'trim|required'),
					array('field' => 'feedback', 'label' => 'feedback', 'rules' => 'trim|required'),
				);

				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if($this->checkIncidentDate()){ //check task added between project start and end date
						if($this->incidents_m->post_stakeholder()){
							$incident_id = $this->input->post("incident_id");
							$is_success = TRUE;
							$message = "Stack holder has been added.";
							$get_stack = $this->incidents_m->get_stack_holders($incident_id);
							if(!empty($get_stack)){
								$response = $this->getStackRowData($get_stack);
							}
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}	
					}else{
						$message = "Incident date is not between project start and end dates";
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			}else {
				$message =  "Server encounter an error";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}	
}

/**
*Update stack holder data 
*/
public function put_stack_holder(){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_3 = $chids["cnt_17_1_3"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	$file_upload = true;

	$pro_id = $_POST['pro_id'];
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission
	
	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_update'] == IS_PROJECT_UPDATE) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				$validation_rules = array(
					array('field' => 'user_account_uacc_id', 'label' => 'user account', 'rules' => 'trim|required|numeric'),
					array('field' => 'grade', 'label' => 'grade', 'rules' => 'trim|required|numeric'),
					array('field' => 'incident_id', 'label' => 'incident id', 'rules' => 'trim|required|numeric'),
					array('field' => 'stack_id', 'label' => 'stack id', 'rules' => 'trim|required|numeric'),
					array('field' => 'stack_date', 'label' => 'date', 'rules' => 'trim|required'),
					array('field' => 'feedback', 'label' => 'feedback', 'rules' => 'trim|required'),
				);

				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					$stack_id = $this->input->post("stack_id");
					$incident_id = $this->input->post("incident_id");
					if($this->checkIncidentDate()){ //check task added between project start and end date
						if($this->incidents_m->put_stack_holder($stack_id)){
							$is_success = TRUE;
							$message = "Stack holder has been added.";
							$get_stack = $this->incidents_m->get_stack_holders($incident_id);
							if(!empty($get_stack)){
								$response = $this->getStackRowData($get_stack);
							}
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}	
					}else{
						$message = "Incident date is not between project start and end dates";
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			}else {
				$message =  "Server encounter an error";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}	
}

/**
 * Delete incident request
 */
public function delete_stack_holder($id=NULL, $incident_id = NULL, $pro_id = NULL){
	$output_data = array();
	$cnt = $this->incidents_m->cnt;
	$cnt_child = $cnt["childs"];
	$cnt_key = "cnt_17_1_1";
	$child = $cnt_child[$cnt_key];
	// $chids = $child["childs"];
	// $cnt_17_1_4 = $chids["cnt_17_1_4"];
	$message = NULL;
	$is_success = FALSE;
	$response = NULL;
	$current_user = $this->current_user["uacc_id"];
	$getPermission = get_user_roles($current_user, $pro_id); //get roles permission

	if ($this->input->is_ajax_request()) {
		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE) {
			if(is_numeric($id) && is_exists_stack_holders($id)){
				if ($this->incidents_m->delete_stack_holder($id)) {
					$message = "Stack holder has been removed";
					$is_success = TRUE;
					$get_stack = $this->incidents_m->get_stack_holders($incident_id);
					if(!empty($get_stack)){
						$response = $this->getStackRowData($get_stack);
					}
				} else {
					$message = $this->auth->set_error_message("Error into removing stack holder");
				}
			} else {
				$message = "Stack holder has been not found";
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	} else {
		$this->auth->set_error_message("Invalid method");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url());
	}
}

}