<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Skill extends My_CI_controller{

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("skill_m");
		
		if (!($this->auth->is_privileged($this->skill_m->cnt["privilege_key"], $this->skill_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }
    
    public function index() {  //main index file on skill masters
		$output_data = array();
		$cnt = $this->skill_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_28_1";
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

		$output_data['allUserData'] = $this->skill_m->getAllUsers();
		$output_data['allSkillData'] = $this->skill_m->getAllSkillList();
		
		$data['output_data'] = $output_data;
		$data['main_content'] = "skill/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->skill_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
    } //END
    
    //insert master skill on click add skill button
    public function post(){	
        $output_data = array();
        $cnt = $this->skill_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_28_2";
        $child = $cnt_child[$cnt_key];
        $message = NULL;
        $is_success = FALSE;
    
        $output_data["cnt_settings"] = array(
            "cnt" => $cnt,
            "cnt_child" => $cnt_child,
            "cnt_key" => $cnt_key,
            "child" => $child,
		);
			
		if ($this->input->is_ajax_request()) {	
			header('Content-Type: application/json');
    
            if ($this->auth->is_privileged($this->skill_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
				$this->load->vars("active_menu_key", $cnt_key);
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) && !is_null($_POST)) {
					if (isset($_POST["skill_detail"])) {
						$validation_rules = array(
							array('field' => 'name', 'label' => 'Skill Name', 'rules' => 'trim|required'),	
							array('field' => 'dep_id', 'label' => 'Department Id', 'rules' => 'required|numeric'),
						);
						$this->form_validation->set_rules($validation_rules);
						if ($this->form_validation->run() === true) {
							if(!empty($this->skill_m->post())){
								$is_success = TRUE;
								$message = "Skill has been added.";
							} else {
								$message = $this->auth->set_error_message("Error while inserting record");
							}
						}else{
							$message = $this->auth->set_error_message("Please fillup required field");
						}
					}
				} else {
					$message = "Skill has been not added";
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				return;
			}else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}	
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "skill/post_put";
		$data['page_title'] = "Add " . ucwords($this->skill_m->cnt["short_title"]);
		$this->load->view('templates/template', $data);	
			
    }// End
	
	//get all master skills
	public function getAllSkills(){		
		$cnt = $this->skill_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_28_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->skill_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {		
			$no++;
			$row = array();

            $created_date_ts = strtotime($value->created_date);
            $created_date = date("j M, Y", $created_date_ts);

			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->id;
			$dep_id = $value->dep_id;
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' class='skill_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#delete_skill_modal' title='Delete' 
				data-popup='tooltip' class='list_remove_skill_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
			//$row[] = "<a href='' data-tr-id='" . $id . "'></a>";
			$row[] = "<span class='skill-span' id='".$id."'>".ucfirst($value->name)."</span>";
            $row[] = "<span id='".$dep_id."'>".$value->dept_name."</span>";
			$row[] = $value->description;	
			$row[] = $created_date;	
			$row[] = "<div class='skill-action-contain'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></div>";

			$data[] = $row;

		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->skill_m->count_filtered(),
			"recordsFiltered" => $this->skill_m->count_filtered(),
			"data" => $data,
		);
		echo json_encode($output);
	} //end

	//get all user skill to display in employee
	public function getAllUserSkill(){
		$cnt = $this->skill_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_28_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->skill_m->get_datatables_userSkill();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {	
			$no++;
			$row = array();
			$id = $value->id;
			$uacc_id = $value->uacc_id;
			
			$dept_id = $value->uacc_ext_dept_id;
			$deptname = $this->skill_m->getUserDeptName($dept_id);
			foreach($deptname as $key => $values){
				$finalDeptValue = $values['dept_name'];
			} 
			$row[] = "<td><a  data-id='".$id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$no."</td>";
			$row[] = "<span id='".$uacc_id."'>".ucfirst($value->first_name)." ".ucfirst($value->last_name)."</span>" ;
			$row[] = $finalDeptValue;
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->skill_m->count_filtered_userSkill(),
			"recordsFiltered" => $this->skill_m->count_filtered_userSkill(),
			"data" => $data,
		);
		echo json_encode($output);	

	} //end

	//get skill and rating on click caret sign show
	public function getSkillAndRating(){
		$cnt = $this->skill_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_28_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$uacc_id = trim($this->input->post("uacc_id"));
				if($this->skill_m->is_exits()){ //return true false.
					$response = $this->skill_m->index(); //get all data to response.
                    $is_success = TRUE;
                }else{
                    $message = "Requested data has been not found";
                }
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else
		{
			$this->auth->set_error_message("Invalid Method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	} //end

	//load master skill records
	public function load_skill_all_record(){
		$output_data = array();
        $cnt = $this->skill_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_28_1";
        $child = $cnt_child[$cnt_key];
        $message = NULL;
        $is_success = FALSE;
    
        $output_data["cnt_settings"] = array(
            "cnt" => $cnt,
            "cnt_child" => $cnt_child,
            "cnt_key" => $cnt_key,
            "child" => $child,
		);

		$data['output_data'] = $output_data;
		$this->load->view("skill/skill_listing", $data);
	} //end

	//update master skills
	public function put($id = NULL){
		$output_data = array();
        $cnt = $this->skill_m->cnt;
        $cnt_child = $cnt["childs"];
        $cnt_key = "cnt_28_3";
        $child = $cnt_child[$cnt_key];
        $message = NULL;
        $is_success = FALSE;
    
        $output_data["cnt_settings"] = array(
            "cnt" => $cnt,
            "cnt_child" => $cnt_child,
            "cnt_key" => $cnt_key,
            "child" => $child,
		);

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->skill_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$id = $this->input->post('id');
				if (isset($_POST) && !is_null($_POST)) {
					$this->load->library('form_validation');
					$validation_rules = array(
						array('field' => 'id', 'label' => 'id', 'rules' => 'required'),
						array('field' => 'name', 'label' => 'Skill Name', 'rules' => 'required'),
						array('field' => 'dep_id', 'label' => 'department', 'rules' => 'required|numeric'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if(!empty($this->skill_m->put($id))){
							$is_success = TRUE;
							$message = "Skill has been updated.";
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				} else {
					$message = "Skill updated Error";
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
		$data['output_data'] = $output_data;

	} //end

	//delete master skill
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->skill_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_28_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				if(!empty($id)){
					if ($this->skill_m->delete($id)) {
						$message ="Skill has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("This skill is already added by user so not deleted");
					}
				} else {
					$message ="Skill has been not found";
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
	} //end

}
?>