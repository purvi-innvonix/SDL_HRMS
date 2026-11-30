<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Resign_reason extends My_CI_controller {
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
		$this->load->model("resign_reason_m");
		if (!($this->auth->is_privileged($this->resign_reason_m->cnt["privilege_key"], $this->resign_reason_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    //Listing all Resignation Reason
	public function index() {
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data = array();
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->resign_reason_m->cnt["privilege_key"], $this->load->get_var("can_view"))) {
            $output_data["reasons_list"] = $this->resign_reason_m->get_reasons();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$this->load->vars("active_menu_key", "cnt_11_7_1");
		$data['output_data'] = $output_data;
		$data['main_content'] = "resignation_reason/index";
		$data['page_title'] = ucwords($this->resign_reason_m->cnt["full_title"]);
		$this->load->view('templates/template', $data);
	}

    //Get Reson details
    public function get_reason_detail(){
        $cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = NULL;

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                $id = trim($this->input->post("reason_id"));
                if($this->resign_reason_m->is_exists($id)){
                    $response = $this->resign_reason_m->get_reasons($id)[0];
                    $is_success = TRUE;
                }else{
                    $message = "Requested data has been not found";
                }
            }else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
            echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
            return;
        }else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }

    /***
     * Insert Resignation Reason
    */
    public function post(){
		$output_data = array();
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->resign_reason_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST["create_reason_submit"])) {
						$validation_rules = array(
							array('field' => 'title', 'label' => 'name', 'rules' => 'trim|required'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							$title = trim($this->input->post("title"));
							if(!$this->resign_reason_m->isExistsReasonTitle($title)){
								if($this->resign_reason_m->post()){
									$is_success = TRUE;
									$message = ucfirst($child["short_title"]) . " has been added.";
								} else {
									$message = $this->auth->set_error_message("Error while inserting record");
								}
							}else{
								$message = $this->auth->set_error_message(ucfirst($child["short_title"]) . " already exists");
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}else {
						$message =  "Invalid request";
					}
				}else {
					$message =  "Invalid method";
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
    *Update Resignation Reason 
    */
    public function put(){
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
                    $id = trim($this->input->post("reason_id"));
					if (isset($id) && !empty($id)) {
						$validation_rules = array(
							array('field' => 'reason_id', 'label' => 'id', 'rules' => 'trim|required|numeric'),
							array('field' => 'title', 'label' => 'name', 'rules' => 'trim|required'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							$title = trim($this->input->post("title"));
							if(!$this->resign_reason_m->isExistsReasonTitle($title, $id)){
								if ($this->resign_reason_m->is_exists($id)) {
									if ($this->resign_reason_m->put()) {
										$is_success = TRUE;
										$message = ucfirst($child["short_title"]) . " has been updated.";
									}else{
										$message = $this->auth->set_error_message("Error while updating record");
									}
								}else{
									$message = ucfirst($child["short_title"]) . " has been not found";
								}
							}else{
								$message = $this->auth->set_error_message(ucfirst($child["short_title"]) . " already exists");
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}
				}else{
                    $message = $this->auth->set_error_message("Invalid method");
                }
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

    /**
    *Delete Resignation reason 
    */
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if ($this->resign_reason_m->is_exists($id)) {
                    if ($this->resign_reason_m->delete($id)) {
                        $message = ucfirst($child["short_title"]) . " has been removed";
                        $is_success = TRUE;
                    } else {
                        $message = "Error into removing " . $child["short_title"];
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

	/**
	*Get sub reasons data 
	*/
	public function get_sub_reasons(){
        $cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = NULL;
		$is_allow_add = FALSE;

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
                $id = trim($this->input->post("res_id"));
                if($this->resign_reason_m->is_exists($id)){
					$is_success = TRUE;
                    $get_subreason_data = $this->resign_reason_m->get_sub_reasons($id);
					if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
						$is_allow_add = TRUE;
					}
					$num=1;
					foreach ($get_subreason_data as $key => $value) {
						$id = $title = $created_date = $created_date_display = NULL;
						$edit_str = $delete_str = NULL;

						$id = $value["id"];
						$title = $value["title"];
						$created_date = $value["created_date"];
						$created_date = new DateTime($created_date);
						$created_date_display = $created_date->format('j M, Y');

						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-sub-reason-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
						}
						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
							$delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#sub_reason_delete_modal' title='Delete' data-popup='tooltip' class='sub_reason_list_delete_btn text-danger'><i class='icon-bin font-lg'></i></a></li>";
						}

						$response[] =  '<tr class="sub-reasons-tr" id="sub-reasons-list-tr-'.$id.'" data-id="' . $id . '">'.
										"<td>".$num."</td>".
										"<td>" . $title . "</td>".
										"<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date_display . "</td>".
										"<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>".
										'</tr>';
										$num++;
					}
                }else{
                    $message = "Requested data has been not found";
                }
            }else {
                $message = $this->config->item("access_right_msg");
            }
            $this->auth->clear_messages();
            echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response, "is_allow_add" => $is_allow_add));
            return;
        }else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
    }

	/**
	*Sub reson get on edit icon click
	*/
	public function sub_reason_get(){
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$sub_res_id = trim($this->input->post("sub_res_id"));
				if($this->resign_reason_m->isExistsSubReason($sub_res_id)){
					$is_success = TRUE;
					$get_subreason_data = $this->resign_reason_m->get_sub_reasons(NULL, $sub_res_id);
					if($get_subreason_data){
						$response = $get_subreason_data[0];
					}
				}else{
                    $message = "Requested data has been not found";
                }
			}else {
                $message = $this->config->item("access_right_msg");
            }
			$this->auth->clear_messages();
            echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
            return;
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**
	*Add Sub Reason in resignation 
	*/
	public function sub_reason_post(){
		$output_data = array();
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		
		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST["create_sub_reason_submit"])) {
						$validation_rules = array(
							array('field' => 'title', 'label' => 'name', 'rules' => 'trim|required'),
							array('field' => 'reason_id', 'label' => 'resignation reason', 'rules' => 'trim|numeric|required'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							$title = trim($this->input->post("title"));
							$reason_id = trim($this->input->post("reason_id"));
							if(!$this->resign_reason_m->isExistsSubReasonTitle($title, NULL, $reason_id)){
								if($this->resign_reason_m->sub_reason_post()){
									$is_success = TRUE;
									$message = "Sub Reason has been added.";
									$get_subreason_data = $this->resign_reason_m->get_sub_reasons($reason_id);
									if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
										$is_allow_add = TRUE;
									}
									$num=1;
									foreach ($get_subreason_data as $key => $value) {
										$id = $title = $created_date = $created_date_display = NULL;
										$edit_str = $delete_str = NULL;

										$id = $value["id"];
										$title = $value["title"];
										$created_date = $value["created_date"];
										$created_date = new DateTime($created_date);
										$created_date_display = $created_date->format('j M, Y');

										if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
											$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-sub-reason-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
										}
										if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
											$delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#sub_reason_delete_modal' title='Delete' data-popup='tooltip' class='sub_reason_list_delete_btn text-danger'><i class='icon-bin font-lg'></i></a></li>";
										}

										$response[] =  '<tr class="sub-reasons-tr" id="sub-reasons-list-tr-'.$id.'" data-id="' . $id . '">'.
														"<td>".$num."</td>".
														"<td>" . $title . "</td>".
														"<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date_display . "</td>".
														"<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>".
														'</tr>'.
														$num++;
									}
								} else {
									$message = $this->auth->set_error_message("Error while inserting record");
								}
							}else{
								$message = $this->auth->set_error_message("Sub reason already exists for this ".$child["short_title"]);
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}else {
						$message =  "Invalid request";
					}
				}else {
					$message =  "Invalid method";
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
	*Sub Reason put 
	*/
	public function sub_reason_put(){
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;

		if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
                    $id = trim($this->input->post("sub_reason_id"));
					if (isset($id) && !empty($id)) {
						$validation_rules = array(
							array('field' => 'sub_reason_id', 'label' => 'sub reason id', 'rules' => 'trim|required|numeric'),
							array('field' => 'resignation_reason_id', 'label' => 'reson id', 'rules' => 'trim|required|numeric'),
							array('field' => 'title', 'label' => 'name', 'rules' => 'trim|required'),
						);
						$this->form_validation->set_rules($validation_rules);

						if ($this->form_validation->run() === true) {
							$title = trim($this->input->post("title"));
							$reason_id = trim($this->input->post("resignation_reason_id"));
							$sub_reason_id = trim($this->input->post("sub_reason_id"));
							if(!$this->resign_reason_m->isExistsSubReasonTitle($title, $sub_reason_id, $reason_id)){
								if ($this->resign_reason_m->isExistsSubReason($id)) {
									if ($this->resign_reason_m->sub_reason_put()) {
										$is_success = TRUE;
										$message = "Sub reason has been updated.";
										$is_success = TRUE;
										$reason_id = trim($this->input->post("resignation_reason_id"));
										$get_subreason_data = $this->resign_reason_m->get_sub_reasons($reason_id);
										if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
											$is_allow_add = TRUE;
										}
										$num=1;
										foreach ($get_subreason_data as $key => $value) {
											$id = $title = $created_date = $created_date_display = NULL;
											$edit_str = $delete_str = NULL;

											$id = $value["id"];
											$title = $value["title"];
											$created_date = $value["created_date"];
											$created_date = new DateTime($created_date);
											$created_date_display = $created_date->format('j M, Y');

											if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
												$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-sub-reason-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
											}
											if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
												$delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#sub_reason_delete_modal' title='Delete' data-popup='tooltip' class='sub_reason_list_delete_btn text-danger'><i class='icon-bin font-lg'></i></a></li>";
											}

											$response[] =  '<tr class="sub-reasons-tr" id="sub-reasons-list-tr-'.$id.'" data-id="' . $id . '">'.
															"<td>".$num."</td>".
															"<td>" . $title . "</td>".
															"<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date_display . "</td>".
															"<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>".
															'</tr>'.
															$num++;
										}
									}else{
										$message = $this->auth->set_error_message("Error while updating record");
									}
								}else{
									$message = "Resignation sub reason has been not found";
								}
							}else{
								$message = $this->auth->set_error_message("Sub reason already exists for this ".$child["short_title"]);
							}
						} else {
							$message = $this->auth->set_error_message("Please Correct the form error");
						}
					}
				}else{
                    $message = $this->auth->set_error_message("Invalid method");
                }
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**
	*Delete Sub Reason 
	*/
	public function sub_reason_delete($id = NULL) {
		$output_data = array();
		$cnt = $this->resign_reason_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_7_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if ($this->resign_reason_m->isExistsSubReason($id)) {
                    if ($this->resign_reason_m->sub_reason_delete($id)) {
                        $message = "Resignation sub reason has been removed";
                        $is_success = TRUE;
                    } else {
                        $message = "Error into removing resignation sub reason";
                    }
				} else {
					$message = "Resignation sub reason has been not found";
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