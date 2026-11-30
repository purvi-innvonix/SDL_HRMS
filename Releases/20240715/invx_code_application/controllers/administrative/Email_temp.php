<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Email_temp extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url()."administrative/email_type/");
		}
		$this->load->model("administrative/email_temp_m");
		if (!($this->auth->is_privileged($this->email_temp_m->cnt["privilege_key"], $this->email_temp_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."administrative/email_type/");
		}
	}

	public function index() {
		$cnt = $this->email_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_8_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->email_temp_m->index();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."administrative/email_type/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/email_template_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	//Get email templetes by using email type
	public function get_email_temps(){
		$cnt = $this->email_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_8_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_allow_add = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
				$email_type_id = trim($this->input->post("email_type_id"));
				$expand_email_temps = $this->email_temp_m->get_email_temp($email_type_id);
				$is_success = TRUE;
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
					$is_allow_add = TRUE;
				}
				if($expand_email_temps && !empty($expand_email_temps)){
					$num=1;
					foreach ($expand_email_temps as $key => $value) {
						$delete_str = $edit_str = $id = $title  = $created_date = $update_date = NULL;
						$temp_put_link = "javascript:;";
						$put_link = base_url()."administrative/email_temp/put/";
						$id = $value['emat_id'];
						$email_sub = $value['emat_email_subject'];
						$email_type = $value['emat_email_type'];
						$created_date = new DateTime($value["emat_created_date"]);
						$update_date = new DateTime($value["emat_updated_date"]);

						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
							$temp_put_link = $put_link . $id;
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
						}

						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
							$delete_str = "<li><a href='' data-toggle='modal' data-target='#email_temp_delete_modal' title='Delete' data-popup='tooltip' class='email-temp-dl-btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
						}

						$response[] = '<tr class="email-temp-list-tr" id="email-temp-list-tr-'.$id.'" data-id="' . $id . '">'. 
										"<td>".$num."</td>".
										"<td>".$email_type."</td>". 
										"<td>".$email_sub."</td>". 
										"<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>".
										"<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>".
										'</tr>';
										$num++;
					}
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response,"is_allow_add" => $is_allow_add));
		}else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url()."administrative/email_type/");
		}
	}

	public function date_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 3) {
			if (checkdate($test_date_array[1], $test_date_array[0], $test_date_array[2])) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function date_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid year');
		if (checkdate("1", "1", $val)) {
			$return_value = TRUE;
		}
		return $return_value;
	}

	// post method for email template 
	public function post($id=null) {
		$cnt = $this->email_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_8_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'emat_email_type', 'label' => 'email type', 'rules' => 'trim|xss_clean|required'),
					array('field' => 'emat_email_subject', 'label' => 'email subject', 'rules' => 'trim|required'),
					array('field' => 'emat_email_message', 'label' => 'email message', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->email_temp_m->post()) {
						$this->auth->set_status_message("Templete has been added");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."administrative/email_type/");
					} else {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."administrative/email_type/");
						$is_register_error = true;
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$this->session->set_flashdata($this->auth->get_messages_array());
					$is_register_error = true;
				}
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."administrative/email_type/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
			"email_type_id"=> $id,
		);
		$this->load->vars("active_menu_key", $cnt_key);
		$data['email_type_list'] = $this->email_temp_m->get_email_type_list();
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/email_template_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->email_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	// put method for email template
	public function put($id = NULL) {
		$cnt = $this->email_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_8_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->email_temp_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->email_temp_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."administrative/email_type/");
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'emat_email_type', 'label' => 'email type', 'rules' => 'trim|xss_clean|required'),
					array('field' => 'emat_email_subject', 'label' => 'email subject', 'rules' => 'trim|required'),
					array('field' => 'emat_email_message', 'label' => 'email message', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->email_temp_m->put($id)) {
						$this->auth->set_status_message("Template has been updated");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url()."administrative/email_type/");
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."administrative/email_type/");
		}

		$tds_data = $this->email_temp_m->index($id);
		$output_data["update_data"] = $tds_data[0];

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
			"email_type_id"=> $id,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$data['email_type_list'] = $this->email_temp_m->get_email_type_list();
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/email_template_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->email_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	// delete method for email template
	public function delete($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->email_temp_m->cnt,
			"child" => $this->email_temp_m->child,
		);
		$child = $this->email_temp_m->child["cnt_12_8_2"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->email_temp_m->is_exits($id)) {
					if ($this->email_temp_m->delete($id)) {
						$message = ucfirst("Email template has been removed");
						$is_success = TRUE;
					} else {
						$message = "Error into removeing email template" ;
					}
				} else {
					$message = "Request " . $this->email_temp_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->email_temp_m->is_exits($id)) {
					if ($this->email_temp_m->delete($id)) {
						$message = ucfirst($this->email_temp_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->email_temp_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->email_temp_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->email_temp_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."administrative/email_type/");
			}
		}
	}

	public function post_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->email_temp_m->cnt,
			"child" => $this->email_temp_m->child,
		);
		$child = $this->email_temp_m->child["cnt_12_8_3"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');

			if (!$this->email_temp_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->email_temp_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->email_temp_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->email_temp_m->post_attribute($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->email_temp_m->cnt["url"] . "put/" . $id);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/email_template_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->email_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->email_temp_m->cnt,
			"child" => $this->email_temp_m->child,
		);
		$child = $this->email_temp_m->child["cnt_12_8_3"];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->email_temp_m->is_attribute_exits($id)) {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->email_temp_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'aatb_title', 'label' => 'attribute title', 'rules' => 'trim|required'),
					array('field' => 'aatb_type', 'label' => 'attribute type', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->email_temp_m->put_attribute($id)) {
						$orginal_data = $this->email_temp_m->index_attribute($id);
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->email_temp_m->cnt["url"] . "put/" . $orginal_data[0]["aatb_asst_id"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."administrative/email_type/");
		}

		$update_data = $this->email_temp_m->index_attribute($id);
		$output_data["update_data"] = $update_data[0];

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/email_template_management/attribute_post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->email_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete_attribute($id = NULL) {
		$output_data["cnt_settings"] = array(
			"cnt" => $this->email_temp_m->cnt,
			"child" => $this->email_temp_m->child,
		);
		$child = $this->email_temp_m->child["cnt_12_8_3"];

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->email_temp_m->is_attribute_exits($id)) {
					if ($this->email_temp_m->delete_attribute($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing" . $child["short_title"];
					}
				} else {
					$message = "Request " . $child["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->email_temp_m->is_exits($id)) {
					if ($this->email_temp_m->delete($id)) {
						$message = ucfirst($this->email_temp_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->email_temp_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->email_temp_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->email_temp_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."administrative/email_type/");
			}
		}
	}

	public function emailType_multipleAllow($id = NULL){
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$cnt = $this->email_temp_m->cnt;
			$cnt_child = $cnt["childs"];
			$cnt_key = "cnt_12_8_2";
			$child = $cnt_child[$cnt_key];
			$message = NULL;
			$is_success = FALSE;

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if (!$this->email_temp_m->is_exits($id)) {
						$message = "Email type has been not found";
					}
					if ($this->email_temp_m->emailType_multipleAllow($id)) {
						$message = "Email type template already exist and not allow to add multiple templates";
						$is_success = TRUE;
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
			redirect(base_url()."administrative/email_type/");
		}
	}

}
