<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Letter_temp extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
        $this->load->model("administrative/letter_m");
		$this->load->model("administrative/letter_temp_m");
		if (!($this->auth->is_privileged($this->letter_temp_m->cnt["privilege_key"], $this->letter_temp_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$this->load->helper("assets");
	}

	public function index() {
		$cnt = $this->letter_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_6_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->letter_temp_m->index();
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

		$data['output_data'] = $output_data;
		$data['page_title'] = $child["full_title"];
		$this->load->view('administrative/letter_management/index', $data);
	}

	//Get letter templetes by using letter type
	public function get_letter_temps(){
		$cnt = $this->letter_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_6_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$response = NULL;
		$is_allow_add = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
				$let_type_id = trim($this->input->post("let_type_id"));
				$expand_letter_temps = $this->letter_temp_m->get_letter_temp($let_type_id);
				$is_success = TRUE;
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
					$is_allow_add = TRUE;
				}
				if($expand_letter_temps && !empty($expand_letter_temps)){
					$num=1;
					foreach ($expand_letter_temps as $key => $value) {
						$delete_str = $edit_str = $id = $title  = $created_date = $update_date = NULL;
						$temp_put_link = "javascript:;";
						$put_link = $cnt["url"] . "put/";
						$id = $value['id'];
						$title = $value['title'];
						$created_date = new DateTime($value["created_date"]);
						$update_date = new DateTime($value["updated_date"]);

						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
							$temp_put_link = $put_link . $id;
							$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
						}

						if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
							$delete_str = "<li><a href='' data-toggle='modal' data-target='#letter_temp_delete_modal' title='Delete' data-popup='tooltip' class='letter-temp-dl-btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
						}

						$response[] = '<tr class="letter-temp-list-tr" id="letter-temp-list-tr-'.$id.'" data-id="' . $id . '">'. 
										"<td>".$num."</td>".
										"<td>".$title."</td>". 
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
            redirect(base_url());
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

	public function post($le_type_id = NULL) {
		$cnt = $this->letter_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_6_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'letter_type', 'label' => 'letter type', 'rules' => 'trim|required|numeric'),
					array('field' => 'title', 'label' => 'letter title', 'rules' => 'trim|required'),
					array('field' => 'message', 'label' => 'letter content', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->letter_temp_m->post()) {
						$this->auth->set_status_message("Letter has been created");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->letter_m->cnt["url"]);
					}else{
						$this->auth->set_status_message("Error while inserting letter");
						$this->session->set_flashdata($this->auth->get_messages_array());
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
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

		$data['output_data'] = $output_data;
		$data['get_letter_type_id'] = $le_type_id;
		$data['letter_type_list'] = $this->letter_temp_m->get_letter_type_list();
		$data['main_content'] = "administrative/letter_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->letter_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->letter_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_6_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->letter_temp_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->letter_temp_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->letter_temp_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'letter_type', 'label' => 'letter type', 'rules' => 'trim|required|numeric'),
					array('field' => 'title', 'label' => 'letter title', 'rules' => 'trim|required'),
					array('field' => 'message', 'label' => 'letter content', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->letter_temp_m->put($id)) {
						$this->auth->set_status_message("Templete has been updated");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->letter_m->cnt["url"]);
					} else{
						$this->auth->set_status_message("Error while updating letter");
						$this->session->set_flashdata($this->auth->get_messages_array());
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$get_data = $this->letter_temp_m->index($id);
		$output_data["update_data"] = $get_data[0];

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars(array(
			"active_menu_key" => $cnt_key,
			"is_active_menu_update" => TRUE,
		));

		$data['output_data'] = $output_data;
		$data['letter_type_list'] = $this->letter_temp_m->get_letter_type_list();
		$data['main_content'] = "administrative/letter_management/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->letter_temp_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->letter_temp_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_12_9_6_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->letter_temp_m->is_exits($id)) {
					if ($this->letter_temp_m->delete($id)) {
						$message = ucfirst($this->letter_temp_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removing" . $this->letter_temp_m->cnt["short_title"];
					}
				} else {
					$message = "Request has been not found";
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
