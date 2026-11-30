<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Pms_role extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->load->helper('project');
		$this->load->model("projects/pms_role_m");
		if (!($this->auth->is_privileged($this->pms_role_m->cnt["privilege_key"], $this->pms_role_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    public function index(){
        $output_data = array();
		$cnt = $this->pms_role_m->cnt;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_1";
		$child = $cnt_child[$cnt_key];
		$chids = $child["childs"];
		$cnt_17_1_1 = $chids["cnt_17_1_1"];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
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
		$this->load->view('project/role_view', $output_data);
    }

    /**Listing Project member with datatable */
    public function filter_data(){
        $cnt = $this->pms_role_m->cnt;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_1";
		$child = $cnt_child[$cnt_key];
		$chids = $child["childs"];
		$is_add = $chids["cnt_17_1_2"];
        $is_edit = $chids["cnt_17_1_3"];
        $is_delete = $chids["cnt_17_1_4"];
		$is_admin = $this->auth->is_admin();
        $allowEdit = $allowDelete = $allowView = FALSE;
		if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
            $allowEdit = TRUE;
        }

        $list = $this->pms_role_m->get_datatables($allowEdit);
		$pro_id = $_POST['pro_id']; //get project master id

        $data = array();
        $sr_no = 1;
		foreach ($list as $value) {
			$view = $insert = $update = $delete = NULL;
            $row = array();
			$userId = $value->uacc_id;
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-user-role' data-id= '".$userId."' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
			}

			// if($value->is_view == 1){
			// 	$view = "<span class='btn btn-success' title='Given'><i class='icon-checkmark-circle2'> </i> </span>";
			// }else{
			// 	$view = "<span class='btn btn-danger' title='Pending'><i class='icon-minus-circle2'> </i> </span>";
			// }

			if($value->is_insert == 2){
				$insert = "<span class='btn btn-success' title='Given'><i class='icon-checkmark-circle2'> </i> </span>";
			}else{
				$insert = "<span class='btn btn-danger' title='Pending'><i class='icon-minus-circle2'> </i> </span>";
			}

			if($value->is_update == 3){
				$update = "<span class='btn btn-success' title='Given'><i class='icon-checkmark-circle2'> </i> </span>";
			}else{
				$update = "<span class='btn btn-danger' title='Pending'><i class='icon-minus-circle2'> </i> </span>";
			}

			if($value->is_delete == 4){
				$delete = "<span class='btn btn-success' title='Given'><i class='icon-checkmark-circle2'> </i> </span>";
			}else{
				$delete = "<span class='btn btn-danger' title='Pending'><i class='icon-minus-circle2'> </i> </span>";
			}

            $row[] = $sr_no;
            $row[] = ucfirst($value->first_name)." ".ucfirst($value->last_name);
            // $row[] = $view;
            $row[] = $insert;
            $row[] = $update;
            $row[] = $delete;
            $row[] = "<ul class='icons-list'>".$edit_str ."</ul>";
            $data[] = $row;
			$sr_no++;
        }

        $output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->pms_role_m->count_filtered($allowEdit),
			"recordsFiltered" => $this->pms_role_m->count_filtered($allowEdit),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
    }

	//get user current roles data
	public function get_roles_details(){
		$output_data = array();
		$cnt = $this->pms_role_m->cnt;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_1";
		$child = $cnt_child[$cnt_key];
		$chids = $child["childs"];
		$cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($cnt_17_1_3["privilege_key"], $cnt_17_1_3["privilege_require"])) {
				if(is_numeric($_POST['uacc_id'])){	
					$uacc_id = $_POST['uacc_id'];
					$pro_id = $_POST['pro_id'];
					$response = $this->pms_role_m->get_user_role_data($uacc_id, $pro_id);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Error while getting data");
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

	//update user role to give permission
	public function update_project_role()
	{
		$output_data = array();
		$cnt = $this->pms_role_m->cnt;
		$cnt_child = $cnt["child"];
		$cnt_key = "cnt_17_1";
		$child = $cnt_child[$cnt_key];
		$chids = $child["childs"];
		$cnt_17_1_3 = $chids["cnt_17_1_3"];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($cnt_17_1_3["privilege_key"], $cnt_17_1_3["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					if(!empty($_POST['roles'])){
						$validation_rules = array(
							array('field' => 'roles[]', 'label' => 'roles', 'rules' => 'trim|required'),
						);
						$this->form_validation->set_rules($validation_rules);
						if ($this->form_validation->run() === true) {
							//Update or insert user roles
							if ($this->pms_role_m->update_user_project_role()) {
								$is_success = TRUE;
								$message = "User roles has been updated of this project.";
							}else{
								$message = $this->auth->set_error_message("Error while inserting record");
							}
						}
					}else{
						if ($this->pms_role_m->update_user_project_role()) {
							$is_success = TRUE;
							$message = "User roles has been updated of this project.";
						}else{
							$message = $this->auth->set_error_message("Error while inserting record");
						}
						// $this->pms_role_m->update_user_project_role();
						// $message = "Please select any roles after add roles.";
					}
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
}