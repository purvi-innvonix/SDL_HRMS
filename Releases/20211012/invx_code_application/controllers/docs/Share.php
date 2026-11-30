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
        $this->load->helper('documents');
		$this->load->model("docs/share_m");
		if (!($this->auth->is_privileged($this->share_m->cnt["privilege_key"], $this->share_m->cnt["privilege_require"]))){
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    //Get user name and group name by autocomplete when creating new group
    public function search_username(){
        $output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
        $child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $all_group_search = FALSE;

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if (isset($_GET['q']) && !empty($_GET['q'])) {
                    $pro_id = $_GET['pro_id'];
                    $other_doc = $_GET['other_doc'];
                    if(!empty($pro_id)){
                        if(isset($pro_id) && is_numeric($pro_id) && is_exists_project($pro_id)){
                            $response = search_doc_share_username($_GET['q'], $pro_id);
                            if($response){
                                $is_success = TRUE;
                            } else {
                                $message = $this->auth->set_error_message("No any project memeber available");
                            }
                        }else{
                            $message = $this->auth->set_error_message("Project id is invalid");
                        }
                    } else if(isset($other_doc) && !empty($other_doc)){
                        $response = search_doc_share_username($_GET['q']);
                        if($response){
                            $is_success = TRUE;
                        }
                    }else{
                        $message = $this->auth->set_error_message("Server encounter an error");
                    }
                }else if(isset($_POST['all_user']) && !empty($_POST['all_user'])){
                    $pro_id = $_POST['pro_id'];
                    $other_doc = $_POST['other_doc'];
                    if(!empty($pro_id)){
                        if(isset($pro_id) && is_numeric($pro_id) && is_exists_project($pro_id)){
                            $response = search_doc_share_username(NULL, $pro_id);
                            if($response){
                                $is_success = TRUE;
                            } else {
                                $message = $this->auth->set_error_message("No any project member available");
                            }
                        }else{
                            $message = $this->auth->set_error_message("Project id is invalid");
                        }
                    }else if(isset($other_doc) && !empty($other_doc)){
                        $response = search_doc_share_username();
                        if($response){
                            $is_success = TRUE;
                        }
                    }else{
                        $message = $this->auth->set_error_message("Server encounter an error");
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
		$cnt_key = "cnt_26_1_1";
        $child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $current_user = $this->share_m->current_user['uacc_id'];
        $pro_id = NULL;
        $count_members = NULL;
        $totalActiveUserCount = 0;

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                $docs_id = $_POST['share_docs_id'];
                if (isset($docs_id) && !empty($docs_id) && isExistsDocs($docs_id)) {
                    $get_pro_doc_details = get_pro_doc_details($docs_id);
                    $doc_create_user = $get_pro_doc_details->uacc_id;
                    $doc_name = $get_pro_doc_details->name;
                    $doc_path = $get_pro_doc_details->path;
                    $doc_slug = $get_pro_doc_details->slug;
                    $doc_type = $get_pro_doc_details->type;
                    $other_doc = $get_pro_doc_details->other_doc;
                    $pro_id = $get_pro_doc_details->pro_id;
                    $is_all_user = $get_pro_doc_details->is_all_user;
                    $total_members = count_project_members($pro_id);
                    if($other_doc){
                        $getDocActiveUserList = docUserActiveList();
                        $totalActiveUserCount = count($getDocActiveUserList);
                    }
                    if($doc_create_user == $current_user || $is_admin){
                        $creation_user = get_docs_create_user_details($docs_id);
                        $shared_username = get_shared_doc_details_username($docs_id);
                        $response = array_merge($creation_user, $shared_username);
                        if($response){
                            $is_success = TRUE;
                        }
                    }else{
                        $message = $this->config->item("access_right_msg");
                    }
                } else {
					$message =  "Data has been not found";
				}    
            } else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response, "pro_id" => $pro_id, "total_members" => $total_members, "other_doc" => $other_doc, "is_all_user" => $is_all_user, "totalActiveUserCount" => $totalActiveUserCount));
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
		$cnt_key = "cnt_26_1_1";
        $child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $current_user = $this->share_m->current_user['uacc_id'];
    
        if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                $this->load->library('form_validation');
                $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

                if (isset($_POST) & !empty($_POST)) {
                    $validation_rules = array(
                        array('field' => 'doc_id', 'label' => 'document id', 'rules' => 'trim|required|numeric'),
                        //array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'),                          
                    );
                    if($_POST['other_doc'] == intval(1)){
                    }else{
                        array_push($validation_rules, array('field' => 'pro_id', 'label' => 'project id', 'rules' => 'trim|required|numeric'));
                    }
                    $this->form_validation->set_rules($validation_rules);
                    if ($this->form_validation->run() === true) {
                        $doc_id = $_POST['doc_id'];
                        if(isExistsDocs($doc_id)){
                            $get_pro_doc_details = get_pro_doc_details($doc_id);
                            $doc_create_user = $get_pro_doc_details->uacc_id;
                            if($doc_create_user == $current_user || $is_admin){
                                $path = $get_pro_doc_details->path;
                                $current_slug = $get_pro_doc_details->slug;
                                $doc_type = $get_pro_doc_details->type;
                                $other_doc = $get_pro_doc_details->other_doc;
                                $_POST['doc_type'] = $doc_type;
                                $_POST['other_doc'] = $other_doc;
                                $response = $this->share_m->post($path, $current_slug);
                                if($response){
                                    $is_success = TRUE;
                                    $message = "Document shared successfully";
                                } else {
                                    $message = $this->auth->set_error_message("Server encounter error");
                                }
                            }else{
                                $message = $this->config->item("access_right_msg");
                            }
                        }else{
                            $message =  $this->auth->set_error_message("Data has been not found");
                        }
                    } else {
                        $message =  $this->auth->set_error_message("Please Correct the form error");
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
    
    //get all sub folder and files
    public function get_all_subdetails($path = NULL, $current_slug = NULL){
        $output_data = array();
		$cnt = $this->share_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
        $child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        $current_user = $this->share_m->current_user['uacc_id'];

        if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                if(!empty($path) && !empty($current_slug)){
                    $response = $this->share_m->insert_all_sub_details($path, $current_slug);
                }
            }else {
                $message = $this->config->item("access_right_msg");
            }
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }

}