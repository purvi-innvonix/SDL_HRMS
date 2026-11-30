<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Group extends My_CI_controller {

    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
        }
        $this->load->helper('password');
		$this->load->model("password/group_m");
		if (!($this->auth->is_privileged($this->group_m->cnt["privilege_key"], $this->group_m->cnt["privilege_require"]))){
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	
	//get list of users in group by using group id
	public function get_group_user_list(){
		$output_data = array();
		$message = NULL;
		$is_success = FALSE;
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_5";
		$child = $cnt_child[$cnt_key];
		$all_group_update = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_3'];
		$is_admin = $this->auth->is_admin();
		$current_user = $this->group_m->current_user['uacc_id'];
		$group_user_role =  $this->config->item("group_user_role");
		$group_owner = $group_user_role['is_owner'];

       if ($this->input->is_ajax_request()) {
		    header('Content-Type: application/json');
                if (isset($_POST['group_id']) && !empty($_POST['group_id'])) {
					$group_id = trim($this->input->post("group_id"));
					$group_user_data = get_group_users_details($group_id, $current_user);
					$group_user_role = $group_user_data['user_role'];

					if($group_user_role == $group_owner || $is_admin || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"]) ){
						$response = get_group_user_list($group_id);
						if($response){
							$is_success = TRUE;
						}else{
							$message = $this->auth->set_error_message("Server encounter error");
						}
					}else{
						$message = $this->auth->set_error_message("Server encounter error");
					}
                } else {
					$message =  "Data has been not found";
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
    public function search_user_group(){
        $output_data = array();
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();

        if ($this->input->is_ajax_request()) {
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
            
            $this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message,  "items" => $response));
			return;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		} 
    }

    //search remote ajax sidebar
    function searching_group(){
        $output_data = array();
		$message = NULL;
		$is_success = FALSE;
        $is_admin = $this->auth->is_admin();
        
       	if ($this->input->is_ajax_request()) {
			if (isset($_GET['q']) && !is_null($_GET['q'])) {
				$response = $this->group_m->searching_group($_GET['q']);
				if($response){
					$is_success = TRUE;
				} else {
					$message = $this->auth->set_error_message("Data not found");
				}
			} else {
				$message =  "Data has been not found";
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

    //on validation ajax request check group name exist or not
	public function group_exists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$group_slug = trim($_POST['group_slug']);

			if (isset($group_slug) && !is_null($group_slug) && !empty($group_slug)) {
				if ($this->group_m->group_exists()) {
					$message = "Group name ".$group_slug." already existed";
					$is_success = TRUE;
				}
			}
			//return $is_success;
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}
	
	/*
	check if group name is already exists or not from backend
	*/
	public function groupExists($group_name = NULL, $group_id = NULL) {
		$this->db->select('*');
		$this->db->select('id');
        $this->db->from('password_group');
		$this->db->where("title", $group_name);
		if(!empty($group_id)){
			$this->db->where_not_in('id', $group_id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('groupExists',"Group name ".$group_name." already existed");
			return False;
		} else {
			return true;
		}
	}
    
    //On lazy loading get group details listing
    public function get_loading_group(){
        if ($this->input->is_ajax_request()) {
                if (isset($_POST['load_id']) && !is_null($_POST['load_id'])) {
                    $load_id = $_POST['load_id'];
                    $loading_limit = $this->config->item("password_sidebar_group_limit");
                    $rows_count = $this->group_m->get_num_rows_loading($load_id, NULL, $total_row_count = TRUE);
                    $response = $this->group_m->get_num_rows_loading($load_id, $loading_limit, NULL);
                    if($response){
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Data not found");
					}   
           
                    if(!empty($response)){
                        foreach ($response as $key => $value) {
							$group_link = base_url() . "password/create/group/".$value['id'];
                        $response_data .= "<li class='group-list-li'><a class='group-list-link' href='".$group_link."'><i class='icon-users2 menu-pass-icon'></i>".ucfirst($value['title'])."</a></li>";
                        }
                    }//echo "ROW COUNT ". $rows_count;
                    if($rows_count > 0){
						//$response_data .= "<div class='load-more' lastID='".$value['id']."' style='display: none11;'><img src='".base_url()."assets/images/group_loading.gif'/></div>"; 
						$response_data .= "<div class='load-more spinner-group' lastID='".$value['id']."' style='display: none11;'><i class='icon-spinner9 spinner position-left'></i>   Please Wait...</div>";
                    }else{
                        $response_data .= "<div class='load-more load-complete' lastID=''>That's All!</div>";
                    }
                }else{
                    $message = $this->auth->set_error_message("Data not found");
                }    
            $this->auth->clear_messages();
			echo $response_data;exit;
        } else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }

    //Data display using data table
	public function filter_data() {
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->group_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();

			$updated_date_ts = strtotime($value->updated_date);
			$updated_date = date("d-M-y h:i", $updated_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->id;
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-pass-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color  pass-list-icon'></i></a></li>";
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal11' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin pass-list-icon'></i></a></li>";
				$share_str = "<li><a title='Share' data-id= '".$id."'  data-popup='tooltip' class='share-pass-list' href='javascript:void(0);'><i class='icon-share theme-color pass-list-icon'></i></a></li>";
            	$info_str = "<li><a title='Info'  data-id= '".$id."' class='info-pass-list' href='javascript:void(0);'><i class='icon-info22 theme-color pass-list-icon'></i></a></li>";
			}
			
			$row[] = "<i class='icon-star-empty3 fave-select-pass'>";
			$row[] = $value->name;
			$row[] = $value->user_name;
			$row[] = "<a class='pass-val-list'></a>";
			$row[] = $value->url;
			$row[] = $updated_date;
			$row[] = "<ul class='icons-list'>" . $edit_str. $share_str . $delete_str . $info_str . "</ul>";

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

    //Create New group
    public function post(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_5";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_2'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
        
        if ($this->input->is_ajax_request()) {
            if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
                $this->load->library('form_validation');
                $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

                if (isset($_POST) & !empty($_POST)) {
                    if (isset($_POST["create_group_submit"])) {
                        $validation_rules = array(
                            array('field' => 'group_name', 'label' => 'Group name', 'rules' => 'trim|required|callback_groupExists'),
                            array('field' => 'user_id', 'label' => 'Add user', 'rules' => 'trim|required|xss_clean'),
                        );
                        $this->form_validation->set_rules($validation_rules);

                        if ($this->form_validation->run() === true) {
                            $response = $this->group_m->post();
                            if($response){
                                $is_success = TRUE;
                                $message = "Group has been created successfully";
                            } else {
                                $message = $this->auth->set_error_message("Server encounter error");
                            }
                        } else {
                           $message = $this->auth->set_error_message("Please Correct the form error");
                        }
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

	//Edit update group
	public function put(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_5";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_3'];//Group Edit Permission
		$all_group_update = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_3'];//All Group Edit Permission
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->group_m->current_user['uacc_id'];
		$group_user_role =  $this->config->item("group_user_role");
		$group_owner = $group_user_role['is_owner'];
    
        if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

            if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"]) || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"]) ) {
                $this->load->library('form_validation');
                $this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

                if (isset($_POST) & !empty($_POST)) {
                    if (isset($_POST["group_id"])) {
						$group_id = trim($this->input->post("group_id"));
						$validation_rules = array(
							array('field' => 'group_name', 'label' => 'Group name', 'rules' => 'trim|required|callback_groupExists[' . $group_id . ']'),
                            array('field' => 'group_id', 'label' => 'Group id', 'rules' => 'trim|required'),
                            array('field' => 'user_id', 'label' => 'Add user', 'rules' => 'trim|required|xss_clean'),
                        );
                        $this->form_validation->set_rules($validation_rules);

                        if ($this->form_validation->run() === true) {
							$group_id = trim($this->input->post("group_id"));
							//$group_data = get_group_details($group_id);
							$group_user_data = get_group_users_details($group_id, $current_user);
							$group_user_role = $group_user_data['user_role'];

							if($group_user_role == $group_owner || $is_admin || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"]) ){
								$response = $this->group_m->put();
								if($response){
									$is_success = TRUE;
									$message = "Group has been updated successfully";
								} else {
									$message = $this->auth->set_error_message("Server encounter error");
								}
							}else{
								$message = $this->auth->set_error_message($this->config->item("access_right_msg"));
							}
                        } else {
                            $message =  $this->auth->set_error_message("Please Correct the form error");
                        }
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

	//Remove group member from group
	public function remove_group_member(){
		$output_data = array();
		$cnt = $this->group_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_24_5";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_24_5"]['childs']['cnt_24_5_3'];
		$all_group_update = $cnt_child["cnt_24_7"]['childs']['cnt_24_7_3'];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->group_m->current_user['uacc_id'];
		$group_user_role =  $this->config->item("group_user_role");
		$group_owner = $group_user_role['is_owner'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
				$group_id = $_POST['group_id'];
				$member_id = $_POST['member_id'];
				if (!empty($group_id) && !empty($member_id)) {
					$group_user_data = get_group_users_details($group_id, $current_user);
					$group_user_role = $group_user_data['user_role'];
					if($group_user_role == $group_owner || $is_admin || $this->auth->is_privileged($all_group_update["privilege_key"], $all_group_update["privilege_require"]) ){
						$get_group_member = get_group_member_list($group_id);
						$group_member_number = count($get_group_member);
						if($group_member_number <= 2){
							$message = "Not allow delete all group member from group";
						}else{
							if ($this->group_m->remove_group_member($member_id,$group_id)) {
								$message = "Group member has been removed";
								$is_success = TRUE;
							} else {
								$message = "Error into removing group member";
							}
						}
					}else{
						$message = $this->config->item("access_right_msg");
					}		
				} else {
					$message = "Member user has been not found";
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