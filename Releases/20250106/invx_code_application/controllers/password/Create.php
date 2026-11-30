<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Create extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('password');
		$this->load->model("password/create_m");
		if (!($this->auth->is_privileged($this->create_m->cnt["privilege_key"], $this->create_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Password Listing Page All items
	public function index() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "All Items";
		$data['sub_page_title'] = NULL;
		$data['pass_list_type'] = $this->config->item('password_list_type')['all_items'];//parameter pass: 1
		//$data['sub_page_url'] = $cnt["url"]."favorites/";
		$this->load->view('templates/template', $data);
	}

	//All passwords List access only By Admin
	public function all(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$all_password_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$all_group_view = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_1'];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($all_password_view["privilege_key"], $all_password_view["privilege_require"]) || $this->auth->is_privileged($all_group_view["privilege_key"], $all_group_view["privilege_require"])) {
			//$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Passwords";
		}else {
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/all";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "All Passwords";
		$data['sub_page_title'] = "All Passwords";
		$data['sub_page_url'] = $cnt["url"]."all/";
		$data['pass_list_type'] = $this->config->item('password_list_type')['all_passwords'];//parameter pass: 6
		$this->load->view('templates/template', $data);
	}

	//Data display using data table
	public function filter_data() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$all_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$all_edit = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_3'];
		$all_delete = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_4'];

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$password_listing = $_POST['pass_list_type'];
		$all_passwords_page = $this->config->item('password_list_type')['all_passwords'];
		$all_groups_passwords = $this->config->item('password_list_type')['all_groups_passwords'];
		$i_shared = $this->config->item('password_list_type')['i_shared'];
		$assign_me = $this->config->item('password_list_type')['assign_me']; //get assign user data perameter
		//$current_user = $this->create_m->current_user["uacc_id"];

		$list = $this->create_m->get_datatables();
				
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$pass_share_id = "";
			$current_user = "";
			$created_by_user = "";
			$created_by_username = "";
			$id = "";
			$pass_name = "";
			$favourite = "";
			$share_id = "";
			$share_permission = "";
			
			//$is_group_permission = "";
			$current_user = $this->create_m->current_user["uacc_id"];

			$updated_date_ts = strtotime($value->up_date);
			$updated_date = date("d-M-y h:i A", $updated_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$share_str = NULL;
			$info_str = NULL;
			$icon_share = NULL;
			$icon_heart = NULL;
			$user_share_img = NULL;
			$user_heart_img = NULL;
			$to_uacc_id = NULL;
			$group_share_group_id = NULL;
			$group_share_id = NULL;
			$group_password_share_permission = NULL;
			$is_delete = NULL;
			$is_delete_class = NULL;
			$icon_delete = NULL;
			$created_with_icon = NULL;
			$pass_copy_alllow = NULL;
			$arrow = NULL;
			$pass_copy_alllow = "pa-c-v";
			$user_share_img = base_url()."assets/images/user_share.png";
			$user_heart_img = base_url()."assets/images/user_heart.png";
			$put_link = $cnt["url"] . "put/";
			$id = trim($value->id);
			$pass_name = trim($value->name);
			$favourite = trim($value->fav_status);
			$share_id = trim($value->share_id);
			$share_permission = trim($value->password_permission);
			$created_by_user = trim($value->uacc_id);
			$created_by_username = trim($value->created_by_username);
			//$is_group_permission = trim($value->is_group_permission);

			$to_uacc_id = $value->to_uacc_id;	
			//group permission
			$group_share_group_id = $value->password_group_id;
			$group_share_id = $value->group_share_id;
			$group_password_share_permission = $value->group_password_permission;

			if(isset($value->is_delete) && $value->is_delete == 1 ){
				$is_delete_class = "class='delete-pass-class'";
				$icon_delete = "delete-icon-clr";
			}

			if(isset($value->share_id) && !empty($value->share_id)){
				$pass_share_id = "data-share='".$value->share_id."'";
				$created_with_icon = $user_share_img;

			}elseif(isset($value->group_share_id) && !empty($value->group_share_id) &&  $current_user != $created_by_user ){
				$pass_share_id = "data-share='".$value->group_share_id."'";
				$created_with_icon = $user_share_img;
			}elseif($current_user == $created_by_user){
				$created_with_icon = $user_heart_img;
			}else{
				$created_with_icon = $user_share_img;
			}
			if($is_admin && $password_listing == $all_passwords_page && $value->is_delete != 1 ){//Only admin can see the ownership change icon
				$owner_ship = "<li><a data-id='".$id."' data-created-by='".$created_by_user."' data-toggle='modal' data-target='#change_ownership_modal' title='Change Ownership' data-popup='tooltip' id='change_ownership' class='changeOwnership'><i class='icon-user-check theme-color font-lg ownershipIcon'></i></a></li>";

			}
			if( $value->is_delete != 1 && ($current_user == $created_by_user || $is_admin) ){
				$share_str = "<li><a title='Share' data-title='".$pass_name."' data-id= '".$id."'  data-popup='tooltip' class='share-pass-list' href='javascript:void(0);'><i class='icon-share3 theme-color pass-list-icon ".$icon_delete."'></i></a></li>";
			}elseif($password_listing == $assign_me){ //assign user to show share icon
				$share_str = "<li><a title='Share' data-title='".$pass_name."' data-id= '".$id."'  data-popup='tooltip' class='share-pass-list' href='javascript:void(0);'><i class='icon-share3 theme-color pass-list-icon ".$icon_delete."'></i></a></li>";
			}

			if($value->is_delete != 1){
				if(($current_user == $created_by_user) || $is_admin || ($current_user != $created_by_user && !empty($to_uacc_id) &&  $share_permission == 3) || ($current_user != $created_by_user && !empty($group_share_group_id) && $group_password_share_permission == 3) || ($this->auth->is_privileged($all_edit["privilege_key"], $all_edit["privilege_require"]) && $admin_id != $created_by_user && allow_show_my_snowflakes($created_by_user)) ){
					if($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update")) || $this->auth->is_privileged($all_edit["privilege_key"], $all_edit["privilege_require"]) ){
						$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon ".$icon_delete."'></i></a></li>";
					}
				}elseif($password_listing == $assign_me){//assign user to show edit icon
					$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$id."' data-pass-key= '".$assign_me."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon ".$icon_delete."'></i></a></li>";
				}
			}

			if($value->is_delete != 1){
				if(($current_user == $created_by_user && $this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) || $is_admin || ($this->auth->is_privileged($all_delete["privilege_key"], $all_delete["privilege_require"]) && $admin_id != $created_by_user && allow_show_my_snowflakes($created_by_user)) ){	
					$delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#pass_delete_modal' title='Delete' data-popup='tooltip' class='passlist_delete_btn text-danger' ><i class='icon-bin pass-list-icon'></i></a></li>";
				}
			}	

				$info_str = "<li><a title='Info' ".$pass_share_id." data-id= '".$id."' class='info-pass-list' href='javascript:void(0);'><i class='icon-info22 theme-color pass-list-icon ".$icon_delete."'></i></a></li>";
				
				//if all password listing page then not display icon
				if($password_listing == $all_passwords_page ){
					$created_by_field = ucwords($created_by_username);		
				}else{
					$created_by_field = "<img src='".$created_with_icon."' alt='Created By' width='18' height='18'>". " " .ucwords($created_by_username);
				}

				if($password_listing == $all_passwords_page){
					if(!$is_admin && $this->auth->is_privileged($all_view["privilege_key"], $all_view["privilege_require"])){
						if($this->auth->is_privileged($all_edit["privilege_key"], $all_edit["privilege_require"]) || $group_password_share_permission || $share_permission ){
							$pass_copy_alllow = "pa-c-v";
						}else{
							$pass_copy_alllow = "";
						}
					}
				}

				if($password_listing == $i_shared){
					$arrow = "<a  data-id='".$id."' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a>";
				}

			if($favourite == 1){
				$row[] = $arrow."<i class='icon-star-full2 fave-select-pass' data-id='".$id."'>";
			}else{
				$row[] = $arrow."<i class='icon-star-empty3 fave-select-pass' data-id='".$id."'>";
			}
			$row[] = "<span ".$is_delete_class." >".trim($value->name)."</span>";
			$row[] = "<a class='copy-text ctext uname' data-type='Username'>".trim($value->user_name)."</a>";
			$row[] = "<a class='pass-val-list copy-text pass-copy-val ".$pass_copy_alllow."' data-type='Password' data-id='".$id."'></a><span  id='pass_cpy_".$id."'></span>";
			$row[] = "<a class='copy-text url ctext' data-type='URI'>".trim($value->url)."</a>";
			$row[] = $created_by_field;
			$row[] = $updated_date;
			//$row[] = "<ul class='icons-list'>" . $icon_share. $icon_heart . "</ul>";
			$row[] = "<ul class='icons-list'>" . $edit_str. $share_str . $delete_str . $info_str . $owner_ship . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->create_m->count_all(),
			"recordsFiltered" => $this->create_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//Members listing filter function
	public function members_filter_data() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_3'];
		$all_group_update = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_3'];
		$current_user = $this->create_m->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$password_listing = $_POST['pass_list_type'];
		$all_groups_passwords = $this->config->item('password_list_type')['all_groups_passwords'];

		$list = $this->create_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		$count = 1;
		foreach ($list as $value) {
			$no++;
			$row = array();

			$updated_date_ts = strtotime($value->up_date);
			$updated_date = date("d-M-y h:i A", $updated_date_ts);
			$user_id = $value->id;
			$edit_str = NULL;
			$delete_str = NULL;
			$user_role = NULL;
			$member_role = NULL;
			$group_created_by = NULL;
			
			$group_created_by = $value->group_created_by;
			$user_role = $value->user_role;
			$member_role = ($user_role) ? "Owner" : "Member";
			if( $user_role != 1){
				if(($group_created_by == $current_user && $this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) ||  $is_admin || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"]) ){
					$delete_str = "<li><a data-id= '".$user_id."' data-toggle='modal' data-target='#pass_delete_modal' title='Delete' data-popup='tooltip' class='memberlist_delete_btn text-danger' ><i class='icon-bin pass-list-icon'></i></a></li>";
				}
			}	

			$row[] = $count;
			$row[] = $value->user_name;
			$row[] = $value->uacc_email;
			$row[] = $member_role;
			$row[] = "<ul class='icons-list'>" . $delete_str . "</ul>";

			$data[] = $row;
			$count++;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->create_m->count_all(),
			"recordsFiltered" => $this->create_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//Groups listing filter function
	public function groups_filter_data() {
		$this->load->model("password/group_m");
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$all_group_view = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_1'];
		$all_group_update = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_3'];
		$group_update = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_3'];
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user["uacc_id"];
		$group_url = $cnt["url"]."group/";
		
		$list = $this->group_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$id = NULL;
			$title = NULL;
			$created_by = NULL;
			$created_by_user = NULL;
			$update = NULL;
			$updated_date = NULL;
			$edit_str = NULL;
			$delete_str = NULL;
			$share_str = NULL;
			$info_str = NULL;
			$is_delete = NULL;
			$is_delete_class = NULL;
			$icon_delete = NULL;
			$favourite = NULL;
			$group_title = NULL;

			$id = $value->id;
			$title = $value->title;
			$created_by = $value->created_by;
			$created_by_user = $value->created_by_user;
			$update = $value->updated_date;
			$updated_date_ts = strtotime($update);
			$updated_date = date("d-M-y h:i A", $updated_date_ts);
			$favourite = $value->fav_status;

			if(isset($value->is_delete) && $value->is_delete == 1 ){
				$is_delete_class = "class='delete-pass-class'";
				$icon_delete = "delete-icon-clr";
			}

			if($value->is_delete != 1){
				if( ($created_by == $current_user &&  $this->auth->is_privileged($group_update["privilege_key"], $group_update["privilege_require"]) ) || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"])){
					$edit_str = "<li><a href='javascript:void(0);' data-id='".$id."'  data-title='".trim(ucfirst($title))."' title='Edit' data-popup='tooltip' class='edit-group-list-btn'  id='edit_group_btn'><i class='icon-pencil7 theme-color  pass-list-icon ".$icon_delete."'></i></a></li>";
				}
			}

			if($this->auth->is_privileged($all_group_view["privilege_key"], $all_group_view["privilege_require"])){
				$group_link = $group_url.$id;
				$group_title = "<a  href='".$group_link."' <span ".$is_delete_class." class='all_pass_group_name' >".trim(ucfirst($title))."</span></a>";
			}

			if($favourite == 1){
				$row[] = "<i class='icon-star-full2 fave-select-pass' data-id='".$id."' data-title='group'>";
			}else{
				$row[] = "<i class='icon-star-empty3 fave-select-pass' data-id='".$id."' data-title='group'>";
			}
			
			$row[] = $group_title;
			$row[] = $created_by_user;
			$row[] = $updated_date;
			$row[] = "<ul class='icons-list'>" . $edit_str.  $info_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->group_m->count_all(),
			"recordsFiltered" => $this->group_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//password Insert
	public function post(){
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_2";
		$child = $cnt_child[$cnt_key];
		$all_password_insert = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST["create_password_submit"]) || isset($_POST["create_password_group_submit"])){
						$validation_rules = array(
							array('field' => 'name', 'label' => 'name', 'rules' => 'trim|required'),
							array('field' => 'url', 'label' => 'url', 'rules' => 'trim|required'),
							array('field' => 'user_name', 'label' => 'user name', 'rules' => 'trim|required'),
							array('field' => 'password', 'label' => 'password', 'rules' => 'trim|required'),
						);

						// if(isset($_POST['group_id'])){
						// 	array_push($validation_rules, array('field' => 'group_id', 'label' => 'Group id', 'rules' => 'trim|required|numeric'));
						// 	array_push($validation_rules, array('field' => 'is_group_permission', 'label' => 'Group permission', 'rules' => 'trim|required|numeric'));
						// }

						if($this->auth->is_privileged($all_password_insert["privilege_key"], $all_password_insert["privilege_require"]) && ($_POST['create_pass_other'])){
							array_push($validation_rules, array('field' => 'uacc_user_account', 'label' => 'User account', 'rules' => 'trim|required|numeric'));
						}


						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							if(isset($_POST['group_id']) && !empty($_POST['group_id'])){
								$user_involved_group_list = get_user_groups_list($current_user);
								if (in_array($_POST['group_id'], $user_involved_group_list) || $is_admin ){
								}else{
									$message = $this->config->item("access_right_msg");
									$this->auth->clear_messages();
									echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
									return;
								}
							}

							if($this->create_m->post()){
								$is_success = TRUE;
								$message = ucfirst($child["short_title"]) . " has been added.";
							} else {
								$message = $this->auth->set_error_message("Error while inserting record");
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}else {
						$message =  "Server encounter an error";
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

	//Password Update
	public function put(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_3";
		$child = $cnt_child[$cnt_key];
		$all_password_edit = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_3'];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$assign_me_data = intval(0);
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user = $this->create_m->current_user['uacc_id'];
		$config_share_permisssion = $this->config->item("password_share_status");
		$not_is_deleted = TRUE;
		$assign_me = $this->config->item('password_list_type')['assign_me']; //get perameter in config
		$assign_me_data = $_POST['assign_me']; //get perameter to assign data
		
	
		if ($this->input->is_ajax_request()) {
			if($assign_me_data == $assign_me){ //start assign user password edit block
				if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
					/* if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
						$not_is_deleted = FALSE;
					} */
					$this->load->library('form_validation');
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	
					if (isset($_POST) & !empty($_POST)) {
						if (isset($_POST["edit_password_submit"])) {
							$validation_rules = array(
								array('field' => 'pass_id_val', 'label' => 'name', 'rules' => 'trim|required|numeric'),
								array('field' => 'name', 'label' => 'name', 'rules' => 'trim|required'),
								array('field' => 'url', 'label' => 'url', 'rules' => 'trim|required'),
								array('field' => 'user_name', 'label' => 'user name', 'rules' => 'trim|required'),
							);
	
							if (isset($_POST['password'])) {
								array_push($validation_rules, array('field' => 'password', 'label' => 'Password', 'rules' => 'trim|required'));
							}
	
							if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
								array_push($validation_rules, array('field' => 'uacc_user_account', 'label' => 'User account', 'rules' => 'trim|required|numeric'));
							}
	
							$this->form_validation->set_rules($validation_rules);
	
							if ($this->form_validation->run() === true) {
								$pass_id = $_POST['pass_id_val'];
	
								if (isset($pass_id) && !empty($pass_id) && is_exits_password($pass_id, $not_is_deleted) ) {
									$get_password_data = get_password_details($pass_id, $not_is_deleted);
									$pass_create_user = $get_password_data->uacc_id;
									$get_user_group_list = get_user_groups_list($current_user);
									$share_permission = array(
													$config_share_permisssion['can_update']
												);
									$edit_share_permission = allow_password_permission($share_permission, $current_user, $pass_id, $get_user_group_list);
	
									if( $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ){
										if ($this->create_m->put($pass_id)) {
											$is_success = TRUE;
											$message = ucfirst($child["short_title"]) . " has been updated.";
										}else{
											$message = $this->auth->set_error_message("Error while inserting record");
										}
									}else{
										$message = $this->config->item("access_right_msg");
									}
								}else{
									$message = ucfirst($child["short_title"]) . " has been not found";
								}
							} else {
								$message = $this->auth->set_error_message("Please Correct the form error");
							}
						}
					}
				} else {
					$message = $this->config->item("access_right_msg");
				} //end assign user password edit block
			}else {
				if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"]) ) {
					if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
						$not_is_deleted = FALSE;
					}
	
					$this->load->library('form_validation');
					$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	
					if (isset($_POST) & !empty($_POST)) {
						if (isset($_POST["edit_password_submit"])) {
							$validation_rules = array(
								array('field' => 'pass_id_val', 'label' => 'name', 'rules' => 'trim|required|numeric'),
								array('field' => 'name', 'label' => 'name', 'rules' => 'trim|required'),
								array('field' => 'url', 'label' => 'url', 'rules' => 'trim|required'),
								array('field' => 'user_name', 'label' => 'user name', 'rules' => 'trim|required'),
							);
	
							if (isset($_POST['password'])) {
								array_push($validation_rules, array('field' => 'password', 'label' => 'Password', 'rules' => 'trim|required'));
							}
	
							if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
								array_push($validation_rules, array('field' => 'uacc_user_account', 'label' => 'User account', 'rules' => 'trim|required|numeric'));
							}
	
							$this->form_validation->set_rules($validation_rules);
	
							if ($this->form_validation->run() === true) {
								$pass_id = $_POST['pass_id_val'];
	
								if (isset($pass_id) && !empty($pass_id) && is_exits_password($pass_id, $not_is_deleted) ) {
									$get_password_data = get_password_details($pass_id, $not_is_deleted);
									$pass_create_user = $get_password_data->uacc_id;
									$get_user_group_list = get_user_groups_list($current_user);
									$share_permission = array(
													$config_share_permisssion['can_update']
												);
									$edit_share_permission = allow_password_permission($share_permission, $current_user, $pass_id, $get_user_group_list);
	
									if($pass_create_user == $current_user || $is_admin || !empty($edit_share_permission) || ($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"]) && $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) ){
										if ($this->create_m->put($pass_id)) {
											$is_success = TRUE;
											$message = ucfirst($child["short_title"]) . " has been updated.";
										}else{
											$message = $this->auth->set_error_message("Error while inserting record");
										}
									}else{
										$message = $this->config->item("access_right_msg");
									}
								}else{
									$message = ucfirst($child["short_title"]) . " has been not found";
								}
							} else {
								$message = $this->auth->set_error_message("Please Correct the form error");
							}
						}
					}
				} else {
					$message = $this->config->item("access_right_msg");
				}	
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Delete password
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_4";
		$child = $cnt_child[$cnt_key];
		$all_password_delete = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_4'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user_id = $this->create_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($all_password_delete["privilege_key"], $all_password_delete["privilege_require"]) ) {
				if (isset($id) && !empty($id) && is_exits_password($id) ) {
					$get_password_data = get_password_details($id);
					$pass_create_user = $get_password_data->uacc_id;
					if($pass_create_user == $current_user_id || $is_admin || ($this->auth->is_privileged($all_password_delete["privilege_key"], $all_password_delete["privilege_require"]) && $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) ){
						if ($this->create_m->delete($id)) {
							$message = ucfirst($child["short_title"]) . " has been removed";
							$is_success = TRUE;
						} else {
							$message = "Error into removing " . $child["short_title"];
						}
					}else{
						$message = $this->config->item("access_right_msg");
					}		
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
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

	//get password all details
	public function get_pass_detail() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$all_password_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$all_password_edit = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_3'];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user = $this->create_m->current_user['uacc_id'];
		$get_user_group_list = array();
		$config_share_permisssion = $this->config->item("password_share_status");
		$not_is_deleted = TRUE;
		$assign_me_data = intval(0);
		$assign_me = $this->config->item('password_list_type')['assign_me']; //assign user data perameter get to config
		$favourite_type = $this->config->item('password_list_type')['favourite']; //fav user data perameter get to config
		$favourite_flage = $_POST['favorites_flag']; //fav user flag
		$assign_me_data = $_POST['assign_me']; //get passed perameter 

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$pass_id = $_POST['pass_id'];
					
				if($this->auth->is_privileged($all_password_view["privilege_key"], $all_password_view["privilege_require"])){
					$not_is_deleted = FALSE;
				}
				//check condition for edit password
				if (is_exits_password($pass_id, $not_is_deleted) && isset($pass_id)) {
					$get_password_data = get_password_details($pass_id, $not_is_deleted);
					$pass_create_user = $get_password_data->uacc_id;
					$get_user_group_list = get_user_groups_list($current_user);
					$share_permission = array(
											$config_share_permisssion['can_update']
										);
					$edit_share_permission = allow_password_permission($share_permission, $current_user, $pass_id, $get_user_group_list);
					//start assign me data block
					if($assign_me_data == $assign_me){ //assign me data not empty to run if block
						if($assign_me_data == $assign_me){
							$not_is_deleted = TRUE;
							if (isset($_POST['pass_id']) && !empty($_POST['pass_id'])) {
								$selected_data_display = true;
								$response = $this->create_m->get_pass_detail($_POST['pass_id'], $selected_data_display, $not_is_deleted);
								if($response){
									$is_success = TRUE;
								} else {
									$message = $this->auth->set_error_message("Data not found");
								}
							}
						}else {
							$message = $this->config->item("access_right_msg");
						}
						//end this assign me block
					}else{
						if($pass_create_user == $current_user || $is_admin || !empty($edit_share_permission) || 
						($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"]) && ($pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user)) ) ){
							if (isset($_POST['pass_id']) && !empty($_POST['pass_id'])) {
								$selected_data_display = true;
								$response = $this->create_m->get_pass_detail($_POST['pass_id'], $selected_data_display, $not_is_deleted);
								if($response){
									$is_success = TRUE;
								} else {
									$message = $this->auth->set_error_message("Data not found");
								}
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					}
					//condition for info popup view
				} else if(isset($_POST['pass_info_id']) && !empty($_POST['pass_info_id']) && is_exits_password($_POST['pass_info_id'], $not_is_deleted)){
						$password_id = $_POST['pass_info_id'];
						$get_password_data = get_password_details($password_id, $not_is_deleted);
						$pass_create_user = $get_password_data->uacc_id;
						$get_user_group_list = get_user_groups_list($current_user);
						$share_permission = array(
												$config_share_permisssion['can_read'],
												$config_share_permisssion['can_update']
											);													
						$view_share_permission = allow_password_permission($share_permission, $current_user, $password_id, $get_user_group_list);
						if($assign_me_data == $assign_me){ //asign to user start in if block
							$not_is_deleted = TRUE;
							if($pass_create_user && allow_show_my_snowflakes($pass_create_user) ) {
								$response = $this->create_m->get_pass_detail($_POST['pass_info_id'], NULL, $not_is_deleted);
								if($response){
									$is_success = TRUE;
								} else {
									$message = $this->auth->set_error_message("Data not found");
								}
							}else{
								$message = $this->config->item("access_right_msg");
							} //asign to user end in if block
						}else if($favourite_flage == $favourite_type){
							if($pass_create_user == $current_user || $is_admin 	|| $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) {
								$response = $this->create_m->get_pass_detail($_POST['pass_info_id'], NULL, $not_is_deleted);
								if($response){
									$is_success = TRUE;
								} else {
									$message = $this->auth->set_error_message("Data not found");
								}
							}else{
								$message = $this->config->item("access_right_msg");
							}
						}else{
							if($pass_create_user == $current_user || $is_admin 	|| !empty($view_share_permission) || ($this->auth->is_privileged($all_password_view["privilege_key"], $all_password_view["privilege_require"]) && $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) ){
								$response = $this->create_m->get_pass_detail($_POST['pass_info_id'], NULL, $not_is_deleted);
								if($response){
									$is_success = TRUE;
								} else {
									$message = $this->auth->set_error_message("Data not found");
								}
							}else{
								$message = $this->config->item("access_right_msg");
							}
						}
				}else{
					$message = ucfirst($child["short_title"]) . " has been not found";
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

	//get Password value
	public function get_password_value(){
		$return_data = NULL;
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$all_password_edit = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_3'];//All password update permission
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$assign_me_data = intval(0);
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user = $this->create_m->current_user['uacc_id'];
		$get_user_group_list = array();
		$config_share_permisssion = $this->config->item("password_share_status");
		$not_is_deleted = TRUE;
		$assign_me = $this->config->item('password_list_type')['assign_me']; //get perameter in config file
		$assign_me_data = $_POST['getAssignMe'];//get passed perameter of assign user


		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if($assign_me_data == $assign_me){ //start assign user get pass
				if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $assign_me_data == $assign_me ) {  //assign user block start
					// if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
					// 	$not_is_deleted = FALSE;
					// }
	
					if (isset($_POST['password_id']) && !empty($_POST['password_id']) && is_exits_password($_POST['password_id'], $not_is_deleted) ) {
						$password_id = $_POST['password_id'];
						$get_password_data = get_password_details($password_id, $not_is_deleted);
						$pass_create_user = $get_password_data->uacc_id;
						$get_user_group_list = get_user_groups_list($current_user);
						$share_permission = array(
												$config_share_permisssion['can_read'],
												$config_share_permisssion['can_update']
											);													
						$view_share_permission = allow_password_permission($share_permission, $current_user, $password_id, $get_user_group_list);
						if($pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ){
							$response = $this->create_m->get_password_value($_POST['password_id'], $not_is_deleted);
							if($response){
								$is_success = TRUE;
							} else {
								$message = $this->auth->set_error_message("Data not found");
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					} else {
						$message =  "Password has been not found";
					}
				} else {
					$message = $this->config->item("access_right_msg");
				} //end assign user block 
			}else{
				if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"]) ) {

					if($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"])){
						$not_is_deleted = FALSE;
					}
	
					if (isset($_POST['password_id']) && !empty($_POST['password_id']) && is_exits_password($_POST['password_id'], $not_is_deleted) ) {
						$password_id = $_POST['password_id'];
						$get_password_data = get_password_details($password_id, $not_is_deleted);
						$pass_create_user = $get_password_data->uacc_id;
						$get_user_group_list = get_user_groups_list($current_user);
						$share_permission = array(
												$config_share_permisssion['can_read'],
												$config_share_permisssion['can_update']
											);													
						$view_share_permission = allow_password_permission($share_permission, $current_user, $password_id, $get_user_group_list);
						if($pass_create_user == $current_user || $is_admin || !empty($view_share_permission) || ($this->auth->is_privileged($all_password_edit["privilege_key"], $all_password_edit["privilege_require"]) && $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) ){
							$response = $this->create_m->get_password_value($_POST['password_id'], $not_is_deleted);
							if($response){
								$is_success = TRUE;
							} else {
								$message = $this->auth->set_error_message("Data not found");
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					} else {
						$message =  "Password has been not found";
					}
				} else {
					$message = $this->config->item("access_right_msg");
				}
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

	//On info modal popup open get information
	public function info_model(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST['pass_id']) && !is_null($_POST['pass_id'])) {
					$response = $this->create_m->info_model($_POST['pass_id']);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
				} else {
					$message = "Password has been not found";
				}
			/*} else {
				$message = $this->config->item("access_right_msg");
			}*/
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//On Info popup model share with tab click display list of shared users list
	public function shared_info(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$all_password_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user = $this->create_m->current_user['uacc_id'];
		$not_is_deleted = TRUE;
		$get_user_group_list = array();
		$assign_me_data = intval(0);
		$config_share_permisssion = $this->config->item("password_share_status");
		$assign_me_data = trim($this->input->post("getAssignMe")); //get Assign Pass data 
		$assign_me = $this->config->item('password_list_type')['assign_me'];  //get assign pass key to confing
		$favourite_type = $this->config->item('password_list_type')['favourite']; //fav user data perameter get to config
		$favourite_flage = $_POST['favorites_flag']; //fav user flag

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($all_password_view["privilege_key"], $all_password_view["privilege_require"])){
				$not_is_deleted = FALSE;
			}
				$pass_id = trim($this->input->post("pass_id"));
				if (isset($pass_id) && !empty($pass_id) && is_exits_password($pass_id, $not_is_deleted) ) {
					$get_password_data = get_password_details($pass_id, $not_is_deleted);
					$pass_create_user = $get_password_data->uacc_id;
					$get_user_group_list = get_user_groups_list($current_user);
					$share_permission = array(
                        $config_share_permisssion['can_read'],
                        $config_share_permisssion['can_update']
					);
					$view_share_permission = allow_password_permission($share_permission, $current_user, $pass_id, $get_user_group_list);
					if($assign_me_data == $assign_me){ //add block to assign user
						$not_is_deleted = TRUE;
						if($pass_create_user && allow_show_my_snowflakes($pass_create_user) ) {

							$creation_user = get_password_create_user_details($pass_id, $not_is_deleted);
							$username = get_shared_password_details_username($pass_id, $not_is_deleted);
							$group = get_shared_password_details_group($pass_id, $not_is_deleted);
							$response = array_merge($creation_user, $username, $group);
	
							if ($response) {
								$is_success = TRUE;
							} else {
								$message = "Error while getting shared data";
							}
						}else{
							$message = $this->config->item("access_right_msg");
						} //end assign block
					}else if($favourite_flage == $favourite_type){
						if($pass_create_user == $current_user || $is_admin 	|| $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) {
							$creation_user = get_password_create_user_details($pass_id, $not_is_deleted);
							$username = get_shared_password_details_username($pass_id, $not_is_deleted);
							$group = get_shared_password_details_group($pass_id, $not_is_deleted);
							$response = array_merge($creation_user, $username, $group);
	
							if ($response) {
								$is_success = TRUE;
							} else {
								$message = "Error while getting shared data";
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
					}else{
						if($pass_create_user == $current_user || $is_admin || !empty($view_share_permission) || ($this->auth->is_privileged($all_password_view["privilege_key"], $all_password_view["privilege_require"]) && $pass_create_user != $admin_id && allow_show_my_snowflakes($pass_create_user) ) ){

							$creation_user = get_password_create_user_details($pass_id, $not_is_deleted);
							$username = get_shared_password_details_username($pass_id, $not_is_deleted);
							$group = get_shared_password_details_group($pass_id, $not_is_deleted);
							$response = array_merge($creation_user, $username, $group);
	
							if ($response) {
								$is_success = TRUE;
							} else {
								$message = "Error while getting shared data";
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}	
					}
				} else {
					$message = "Shared data has been not found";
				}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "items" => $response));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}	
	}
	
	//get edit view record that can only view by admin only
	public function edit_view_detail(){
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$is_admin = $this->auth->is_admin();
			if ($is_admin) {
				if (isset($_POST['history_id']) && !is_null($_POST['history_id'])) {
					$response = $this->create_m->edit_view_detail($_POST['history_id']);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
				}else if(isset($_POST['history_pass_id']) && !is_null($_POST['history_pass_id'])){
					$pass_val_response = TRUE;
					$response = $this->create_m->edit_view_detail($_POST['history_pass_id'], $pass_val_response);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
				} else {
					$message = "Data has been not found";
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

	//get shared details in history for Admin
	public function shared_view_detail(){
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$is_admin = $this->auth->is_admin();
			if ($is_admin) {
				if (isset($_POST['history_id']) && !empty($_POST['history_id'])) {
					$shared_username = $this->create_m->shared_view_detail_username($_POST['history_id']);
					$shared_groupname = $this->create_m->shared_view_detail_groupname($_POST['history_id']);
					$response = array_merge($shared_username , $shared_groupname);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
				} else {
					$message = "Data has been not found";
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

	//item i owm pahe listing
	public function own(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "Items I Own";
		$data['sub_page_title'] = "Items I Own";
		$data['sub_page_url'] = $cnt["url"]."own/";
		$data['pass_list_type'] = $this->config->item('password_list_type')['items_i_own'];//parameter pass: 2 
		$this->load->view('templates/template', $data);
	}

	//Shared with me page listing
	public function shared(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "Shared with me";
		$data['sub_page_title'] = "Shared with me";
		$data['sub_page_url'] = $cnt["url"]."shared/";
		$data['pass_list_type'] = $this->config->item('password_list_type')['shared_with_me'];//parameter pass: 3
		$this->load->view('templates/template', $data);
	}

	//Password share by current user
	public function ishared(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "Items I've Shared";
		$data['sub_page_title'] = "Items I've Shared";
		$data['sub_page_url'] = $cnt["url"]."share/";
		$data['pass_list_type'] = $this->config->item('password_list_type')['i_shared'];//parameter pass: 9
		$this->load->view('templates/template', $data);
	}

	//Password assign by current user
	public function assignBy(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "Assign with me";
		$data['sub_page_title'] = "Assign with me";
		$data['sub_page_url'] = $cnt["url"]."assignBy";
		$data['pass_list_type'] = $this->config->item('password_list_type')['assign_me'];//parameter pass: 10
		$this->load->view('templates/template', $data);
	}
	
	//Favourite page listing
	public function favorites(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["password_data"] = $this->create_m->index();
			$output_data["title"] = "All Items";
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

		$data['current_user_data'] = $this->create_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "password_management/index";
		$data['page_title'] = $child["full_title"];
		$data['display_title'] = "Favorites";
		$data['sub_page_title'] = "Favorites";
		$data['sub_page_url'] = $cnt["url"]."favorites/";
		$data['pass_list_type'] = $this->config->item('password_list_type')['favourite'];//parameter pass: 4
		$this->load->view('templates/template', $data);
	}

	//favourite update value
	public function favorites_update(){
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST['fav_pass_id']) && !empty($_POST['fav_pass_id'])) {
					$response = $this->create_m->favorites_update($_POST['fav_pass_id']);
					if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
				} else {
					$message =  "Password has been not found";
				}
			/* } else {
				$message = $this->config->item("access_right_msg");
			} */
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//display group listing page
    public function group($group_id = NULL, $all = NULL){
        $cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$all_group_view = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_1'];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = NULL;
		$is_success = FALSE;

		if(is_numeric($group_id) && is_exits_group($group_id)){ 
			if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"]) || $this->auth->is_privileged($all_group_view["privilege_key"], $all_group_view["privilege_require"])  ) {
				$user_involve_groups = get_user_groups_list($current_user_id);
				if (in_array($group_id, $user_involve_groups)  || $is_admin ){
					$output_data["group_data"] = get_group_details($group_id);
					$output_data["group_user_data"] = get_group_users_details($group_id, $current_user_id);
					$output_data["title"] = "Groups";
				}elseif(all_groups_access($group_id, $current_user_id) && $this->auth->is_privileged($all_group_view["privilege_key"], $all_group_view["privilege_require"]) || $is_admin){
					$output_data["group_data"] = get_group_details($group_id);
					$output_data["group_user_data"] = get_group_users_details($group_id, $current_user_id);
					$output_data["title"] = "Groups";
				}else{
					$this->auth->set_error_message($this->config->item("access_right_msg"));
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url());
				}
			}else {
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

			$data['current_user_data'] = $this->create_m->current_user;
			$data['output_data'] = $output_data;
			$data['main_content'] = "password_management/group";
			$data['page_title'] = $child["full_title"];
			$data['display_title'] = "Groups";
			$data['sub_page_title'] = $output_data["group_data"]['title'];
			if($all){
				$data['pass_list_type'] = $this->config->item('password_list_type')['all_groups_passwords'];//parameter pass: 7
			}else{
				$data['pass_list_type'] = $this->config->item('password_list_type')['groups'];//parameter pass: 1
			}
			$data['group_id'] = $group_id; 
			$this->load->view('templates/template', $data);
		}else{
			$this->auth->set_error_message("Url is not valid");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}	
	/**
	 * Code for Change password ownership
	 */
	public function change_ownership() {
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
		
				if (isset($_POST) && !empty($_POST)) {
					$fromSelect = $this->input->post('fromSelect');
					$toSelect = $this->input->post('toSelect');
					$pass_id = $this->input->post('pass_id');
					$actionType = $this->input->post('actionType');
					
					if($fromSelect != $toSelect){
						$validation_rules = array(
							array('field' => 'fromSelect', 'label' => 'fromSelect', 'rules' => 'trim|required|numeric|callback_user_exists[fromSelect]|callback_check_password_exist'),
							array('field' => 'toSelect', 'label' => 'toSelect', 'rules' => 'trim|required|numeric|callback_user_exists[toSelect]'),
						);
						$this->form_validation->set_rules($validation_rules);
			
						if ($this->form_validation->run() === true) {
							// Call the model function to change ownership
							$this->create_m->change_ownership($fromSelect, $toSelect,$pass_id,$actionType);
							
							$is_success = true;
							$message = "Ownership changed successfully";
						} else {
							// Form validation failed, construct error messages
							$is_success = false;
							$message = $this->form_validation->error_array();
						}
					}else{
						$is_success = false;
						$message = "From user and to user can not be same";
					}
				} else {
					// No POST data received
					$is_success = false;
					$message = "Server encountered an error";
				}
			} else {
				// User does not have sufficient privileges
				$is_success = false;
				$message = $this->config->item("access_right_msg");
			}
			// Clear any previous messages
			$this->auth->clear_messages();
			// Return JSON response
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}	
	}
	/**callback function to check wheather user exists */
	public function user_exists($value, $field) {
		// Get the list of active users
		$userList = get_password_user_active_list();
		// Check if the selected user exists in the user list
		$userExists = false;
        $userName = '';
        foreach ($userList as $user) {
			if ($user['uacc_id'] == $value) {
				$userExists = true;
                $userName = $user['first_name'] . ' ' . $user['last_name'];
				break;
			}
		}
		if(!$userExists){
			$this->form_validation->set_message('user_exists', 'The user ' . $userName . ' does not exist in the system.');
			return false;
		}
        return true;
	}
	/**
	 * callback function to check wheather password exists
	 */
	public function check_password_exist($value){
		$userList = get_password_user_active_list();
		$userName = '';
        foreach ($userList as $user) {
            if ($user['uacc_id'] == $value) {
                $userExists = true;
                $userName = $user['first_name'] . ' ' . $user['last_name'];
                // Check if the user has any passwords
                if ($user['total_passwords'] == 0) {
                    $this->form_validation->set_message('check_password_exist', 'The user ' . $userName . ' does not own any passwords.');
					return false;
                }
                break;
            }
		}
        return true;
	}	

	/**
	 * Get assigned users for a given user id
	 * 
	 * @param int $user_id User ID
	 * 
	 * @return array
	 */
	public function get_assigned_users(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;
		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			$user_id = $this->input->post('from_user_id');
			$response = get_assigned_users($user_id);
			if($response){
				$is_success = TRUE;
				$message = "Data found";
			} else {
				$message = $this->auth->set_error_message("Data not found");
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	}

	/**
	 * Delete the assigned passowrds from the selected user 
	 */
	public function delete_assigned_password(){
		$cnt = $this->create_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_1'];
		$message = NULL;
		$is_success = FALSE;
		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			$toUserId = $this->input->post('toUserId');
			$fromUserId = $this->input->post('fromUserId');
			$response = deleteAssignedPasswords($toUserId, $fromUserId);
			if($response){
				$is_success = TRUE;
				$message = "User assigned passwords deleted successfully";
			} else {
				$message = $this->auth->set_error_message("Data not found");
			}
		} else {
			$message = $this->config->item("access_right_msg");
		}
		$this->auth->clear_messages();
		echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		return;
	}
}
