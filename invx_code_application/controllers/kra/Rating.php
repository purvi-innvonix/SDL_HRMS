<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Rating extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("kra/rating_m");
		if (!($this->auth->is_privileged($this->rating_m->cnt["privilege_key"], $this->rating_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

	}

	// for KRA sheet
	public function index() {
		$output_data = array();
		$cnt = $this->rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_2_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// List is loaded server-side via ajax_rating_list() for fast response.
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
		$data['main_content'] = "kra/rating/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->rating_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**
	 * Server-side DataTables JSON source for the assign-sheet-for-rating list.
	 * Returns only one page of rows so the page stays fast with many records.
	 */
	public function ajax_rating_list() {
		if (!$this->auth->is_logged_in()) {
			return $this->output->set_content_type('application/json')->set_output(json_encode(array(
				"draw" => 0, "recordsTotal" => 0, "recordsFiltered" => 0, "data" => array(),
			)));
		}

		$draw = intval($this->input->post('draw'));
		$cnt = $this->rating_m->cnt;
		$put_link = $cnt["url"] . "put/";

		$list = $this->rating_m->get_datatables_rating();
		$filtered = $this->rating_m->count_filtered_rating();
		$total = $this->rating_m->count_rating();

		$data = array();
		foreach ($list as $value) {
			$id = $value["user_kra_id"];
			$title = $value["sheet_title"];
			$created_date_data = new DateTime($value["created_date"]);
			$created_date_str = date("j M, Y", strtotime($value["created_date"]));
			$till_user_date = new DateTime($value["till_user_date"]);
			$till_manager_date = new DateTime($value["till_manager_date"]);
			$month_year = new DateTime($value["month_year"]);

			$edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
			}

			if ($value["status"]) {
				$edit_str = '';
			}

			$data[] = array(
				"<td>" . $value["first_name"] . ' ' . $value["last_name"] . "</td>",
				"<td>" . $value["sheet_title"] . "</td>",
				"<td>" . $till_user_date->format('j M, Y') . "</td>",
				"<td>" . $till_manager_date->format('j M, Y') . "</td>",
				"<td>" . $month_year->format('M Y') . "</td>",
				"<td data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_str . "</td>",
				"<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>",
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $total,
			"recordsFiltered" => $filtered,
			"data" => $data,
		);
		return $this->output->set_content_type('application/json')->set_output(json_encode($output));
	}

	public function greterThen($date) {
		$date = DateTime::createFromFormat('d/m/Y H:i:s', $date . " " . "00:00:00");
		$current_date = date('Y-m-d 00:00:00');
		$current_date = new DateTime($current_date);
		if ($date >= $current_date) {
			return True;
		} else {
			$this->form_validation->set_message('greterThen', 'Date should be greater then or equal to current date.');
			return False;
		}
	}

	public function greterThenUserDate($date, $userDate) {
		$date = DateTime::createFromFormat('d/m/Y H:i:s', $date . " " . "00:00:00");
		$userDate = DateTime::createFromFormat('d/m/Y H:i:s', $userDate . " " . "00:00:00");
		// print_r($date);
		// print_r($userDate);exit;
		if ($date >= $userDate) {
			return True;
		} else {
			$this->form_validation->set_message('greterThenUserDate', 'Manager date should be greater then or equal to user date.');
			return False;
		}
	}
	public function check_month_exist($date, $uacc_id, $user_kra_id = NULL) {
		$param = preg_split('/,/', $uacc_id);
		$uacc_id = $param[0];
		if (count($param) > 1) {
			$user_kra_id = $param[1];
		}
		$date = DateTime::createFromFormat('m/Y H:i:s', $date . " " . "00:00:00");
		$current_date = date('Y-m-d 00:00:00');
		$current_date = new DateTime($current_date);
		if ($date >= $current_date) {
			$this->db->select('month_year');
			$this->db->where('is_delete', FALSE);
			$this->db->where('uacc_id', $uacc_id);
			$this->db->where('month(month_year)', $date->format('m'));
			$this->db->where('year(month_year)', $date->format('Y'));
			if (isset($user_kra_id) && !empty($user_kra_id)) {
				$this->db->where('user_kra_id !=', $user_kra_id);
			}
			$this->db->from('user_kra');
			$sql_query = $this->db->get();
			//echo $this->db->last_query();
			if ($sql_query->num_rows() > 0) {
				$this->form_validation->set_message('check_month_exist', 'Already assign sheet for this month');
				return False;
			}
			return True;
		} else {
			$this->form_validation->set_message('check_month_exist', 'Month should be greater then or equal to current date.');
			return False;
		}
	}

	public function post() {
		$output_data = array();
		$cnt = $this->rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_2_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'desg_id', 'label' => 'designation', 'rules' => 'trim|required|integer'),
						array('field' => 'uacc_id', 'label' => 'user', 'rules' => 'trim|required|integer'),
						array('field' => 'till_user_date', 'label' => 'till user date', 'rules' => 'trim|required|callback_greterThen'),
						array('field' => 'till_manager_date', 'label' => 'till manager date', 'rules' => 'trim|required|callback_greterThen|callback_greterThenUserDate[' . $_POST['till_user_date'] . ']'),
						array('field' => 'month_year', 'label' => 'month', 'rules' => 'trim|required|callback_check_month_exist[' . $_POST['uacc_id'] . ']'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$result_desg = get_kra_sheet_id_based_on_designation($_POST["desg_id"]);
						if (isset($result_desg) && empty($result_desg)) {
							$this->auth->set_error_message("Rating Sheet not available for selected designation");
						} else {
							$kra_sheet_id = $result_desg[0]['kra_sheet_id'];
							if (!check_kra_sheet_total_weightage($kra_sheet_id)) {
								$this->auth->set_error_message("Please check weightage and weightage allotment of each section should be 100");
							} else {
								if ($this->rating_m->post($kra_sheet_id)) {
									$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect($cnt["url"]);
								}
							}
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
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
		$data['main_content'] = "kra/rating/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->rating_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_2_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			// $abc = $this->rating_m->is_jr_emp_filled_sheet($id);
			// echo "<pre>";
			// var_dump($abc);exit;

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'desg_id', 'label' => 'designation', 'rules' => 'trim|required|integer'),
						array('field' => 'uacc_id', 'label' => 'user', 'rules' => 'trim|required|integer'),
						array('field' => 'till_user_date', 'label' => 'till user date', 'rules' => 'trim|required'),
						array('field' => 'till_manager_date', 'label' => 'till manager date', 'rules' => 'trim|required|callback_greterThen|callback_greterThenUserDate[' . $_POST['till_user_date'] . ']'),
						array('field' => 'month_year', 'label' => 'month', 'rules' => 'trim|required|callback_check_month_exist[' . $_POST['uacc_id'] . ',' . $id . ']'),
					);

					if (isset($_POST["desg_id"]) && !empty($_POST["desg_id"])) {
						$is_user_not_filled = $this->rating_m->is_jr_emp_filled_sheet($id);
						if ($is_user_not_filled == null) {
							array_push($validation_rules, array('field' => 'till_user_date', 'label' => 'till user date', 'rules' => 'callback_greterThen'));
						}
					}

					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$result_desg = get_kra_sheet_id_based_on_designation($_POST["desg_id"]);
						if (isset($result_desg) && empty($result_desg)) {
							$this->auth->set_error_message("Rating Sheet not available for selected designation");
						} else {
							$kra_sheet_id = $result_desg[0]['kra_sheet_id'];
							if (!check_kra_sheet_total_weightage($kra_sheet_id)) {
								$this->auth->set_error_message("Please check weightage and weightage allotment of each section should be 100");
							} else {
								if ($this->rating_m->put($kra_sheet_id, $id)) {
									$this->auth->set_status_message(ucfirst($child["short_title"]) . " has been added.");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect($cnt["url"]);
								}
							}
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
					}
				}
			}
			if (isset($id) && !empty($id)) {
				$output_data["update_data"] = $this->rating_m->index($id);
				if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
					$output_data["update_data"] = $output_data["update_data"][0];
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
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
		$data['main_content'] = "kra/rating/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->rating_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_2_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					if ($this->rating_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = "Error into removeing " . $child["short_title"];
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

}