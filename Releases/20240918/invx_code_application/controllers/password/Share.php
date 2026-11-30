<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Share extends My_CI_controller {

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
        }
        $this->load->helper('password');
		$this->load->model("password/share_m");
		if (!($this->auth->is_privileged($this->share_m->cnt["privilege_key"], $this->share_m->cnt["privilege_require"]))){
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    //Get user name and group name by autocomplete when creating new group
    public function search_username_group(){
        $output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
        $child = $cnt_child[$cnt_key];
        $all_group_view = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_1'];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $all_group_search = FALSE;
        $getGroupId = NULL;
        $get_all_user = NULL;
        $getGroupId = $_GET['get_group_segment']; //get Group id of slug
        $get_all_user = $_GET['all_user'];

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if($this->auth->is_privileged($all_group_view["privilege_key"], $all_group_view["privilege_require"])){
                    $all_group_search = TRUE;
                }
                if (isset($_GET['q']) && !is_null($_GET['q'])) {
                    $search_group_name = search_share_groupname($_GET['q'], $all_group_search);
                    $search_username = search_share_username($_GET['q'], $getGroupId);
                    $response = array_merge($search_group_name , $search_username);
                    
                    if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
                }else if(isset($_GET['all_user']) && !empty($_GET['all_user'])){    
                    $response = search_share_username(NULL,$getGroupId);
                    if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
                }else {
					$message =  "Data has been not found";
				}    
            } else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		} 
    }

    //Get user name and group name by autocomplete when creating new group
    public function sharelist_user_group(){
        $output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();

        if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if (isset($_GET['q']) && !is_null($_GET['q'])) {
                    $response = $this->group_m->search_user_group($_GET['q']);
                    if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}
                } else {
					$message =  "Data has been not found";
				}    
            } else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		} 
    }

    //Get shared password details using password id when popup modal open
    public function get_shared_details(){
        $output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
        $child = $cnt_child[$cnt_key];
        //$all_password_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $assignMeData = intval(0);
        $current_user = $this->share_m->current_user['uacc_id'];
        $assign_me = $this->config->item('password_list_type')['assign_me']; //get assign perameter to config file
        $assignMeData = $_POST['assignMeData']; //get passed perameter
        
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if (isset($_POST['share_pass_id']) && !is_null($_POST['share_pass_id']) && is_exits_password($_POST['share_pass_id']) ) {
                    $get_password_data = get_password_details($_POST['share_pass_id']);
                    $pass_create_user = $get_password_data->uacc_id;
                    if($assignMeData == $assign_me){
                        if($pass_create_user || $is_admin){
                            $pass_id = $_POST['share_pass_id'];
                            $creation_user = get_password_create_user_details($pass_id);
                            $username = get_shared_password_details_username($pass_id);
                            $group = get_shared_password_details_group($pass_id);
                            $response = array_merge($creation_user, $username , $group);
    
                            if($response){
                                $is_success = TRUE;
                            }
                        }else{
                            $message = $this->config->item("access_right_msg");
                        }
                    }else{
                        if($pass_create_user == $current_user || $is_admin){
                            $pass_id = $_POST['share_pass_id'];
                            $creation_user = get_password_create_user_details($pass_id);
                            $username = get_shared_password_details_username($pass_id);
                            $group = get_shared_password_details_group($pass_id);
                            $response = array_merge($creation_user, $username , $group);
                            
                            if($response){
                                $is_success = TRUE;
                            }
                        }else{
                            $message = $this->config->item("access_right_msg");
                        }
                    }
                } else {
					$message =  "Data has been not found";
				}    
            } else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }

    //Store password share data
    public function post(){
		$output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
        $child = $cnt_child[$cnt_key];
        //$all_password_view = $cnt_child["cnt_24_6"]['childs']['cnt_24_6_1'];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $assign_me_data = intval(0);
        $current_user = $this->share_m->current_user['uacc_id'];
        $assign_me = $this->config->item('password_list_type')['assign_me']; //get perameter into config file
		$assign_me_data = $_POST['getAssignMe']; //get passed peramater
    
        if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                $this->load->library('form_validation');
                $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

                if (isset($_POST) & !empty($_POST)) {
                        $validation_rules = array(
                            array('field' => 'password_creation_id', 'label' => 'Password create id', 'rules' => 'trim|required'),
                            //array('field' => 'share_user_id', 'label' => 'Select user', 'rules' => 'trim|required|xss_clean'),
                            
                        );
                        $this->form_validation->set_rules($validation_rules);

                        if ($this->form_validation->run() === true) {
                            $password_creation_id = $_POST['password_creation_id'];
                            $get_password_data = get_password_details($password_creation_id);
                            $pass_create_user = $get_password_data->uacc_id;
                            
                            if($assign_me_data == $assign_me){ //assign user shared password saved
                                if($pass_create_user || $is_admin){
                                    $response = $this->share_m->post();
                                    if($response){
                                        $is_success = TRUE;
                                        $message = "Password shared successfully";
                                    } else {
                                        $message = $this->auth->set_error_message("Server encounter error");
                                    }
                                }else{
                                    $message = $this->config->item("access_right_msg");
                                } //end assign user shared password
                            }else{
                                if($pass_create_user == $current_user || $is_admin){
                                    $response = $this->share_m->post();
                                    if($response){
                                        $is_success = TRUE;
                                        $message = "Password shared successfully";
                                    } else {
                                        $message = $this->auth->set_error_message("Server encounter error");
                                    }
                                }else{
                                    $message = $this->config->item("access_right_msg");
                                }
                            }
                        } else {
                            $this->auth->set_error_message("Please Correct the form error");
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

}