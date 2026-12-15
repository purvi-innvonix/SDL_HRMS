<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class User_rating extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("kra/user_rating_m");
		if (!($this->auth->is_privileged($this->user_rating_m->cnt["privilege_key"], $this->user_rating_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

	}

	// for KRA sheet
	public function index() {
		$output_data = array();
		$cnt = $this->user_rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_3_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// List is loaded server-side via ajax_user_rating_list() for fast response.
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
		$data['main_content'] = "kra/user_rating/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->user_rating_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**
	 * Server-side DataTables JSON source for the user rating list.
	 * Returns only one page of rows so the page stays fast with many records.
	 */
	public function ajax_user_rating_list() {
		if (!$this->auth->is_logged_in()) {
			return $this->output->set_content_type('application/json')->set_output(json_encode(array(
				"draw" => 0, "recordsTotal" => 0, "recordsFiltered" => 0, "data" => array(),
			)));
		}

		$draw = intval($this->input->post('draw'));
		$cnt = $this->user_rating_m->cnt;
		$details_link = $cnt["url"] . "details/";

		$list = $this->user_rating_m->get_datatables_user_rating();
		$filtered = $this->user_rating_m->count_filtered_user_rating();
		$total = $this->user_rating_m->count_user_rating();

		$data = array();
		foreach ($list as $value) {
			$id = $value["user_kra_id"];
			$title = $value["sheet_title"];
			$created_date_data = new DateTime($value["created_date"]);
			$created_date_str = date("j M, Y", strtotime($value["created_date"]));
			$till_user_date = new DateTime($value["till_user_date"]);
			$till_manager_date = new DateTime($value["till_manager_date"]);
			$month_year = new DateTime($value["month_year"]);

			$details_str = NULL;
			$temp_put_link = "javascript:;";

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
				$temp_put_link = $details_link . $id;
				$details_str = "<li><a title='View' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-eye theme-color font-lg'></i></a></li>";
			}

			$data[] = array(
				"<td>" . $value["first_name"] . ' ' . $value["last_name"] . "</td>",
				"<td>" . $value["sheet_title"] . "</td>",
				"<td>" . $till_user_date->format('j M, Y') . "</td>",
				"<td>" . $till_manager_date->format('j M, Y') . "</td>",
				"<td>" . $month_year->format('M Y') . "</td>",
				"<td data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_str . "</td>",
				"<td class='text-center'><ul class='icons-list'>" . $details_str . "</ul></td>",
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

	// for details and rating
	public function details($user_kra_id = NULL) {
		$output_data = array();
		$cnt = $this->user_rating_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_20_3_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_kra = $user_kra_sheet = $kra_sheet_weightage_details = $user_kra_ratings = array();
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($user_kra_id) && !empty($user_kra_id)) {
				$user_kra = $this->user_rating_m->index($user_kra_id);
				if (isset($user_kra) && !empty($user_kra) && count($user_kra) > 0) {
					$user_kra = $user_kra[0];
					$user_kra_sheet = get_kra_sheet_details($user_kra['fk_kra_sheet_id']);
					$user_kra_ratings = get_user_kra_rating($user_kra_id);
					if (empty($user_kra_sheet)) {
						$this->auth->set_error_message("KRA rating sheet has been not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt["url"]);
				}

				if (isset($_POST) & !empty($_POST)) {
					if (isset($_POST['basic_details'])) {
						if (!check_kra_sheet_total_weightage($user_kra['fk_kra_sheet_id'])) {
							$this->auth->set_error_message("You can not give rating now because weightage or weightage allotment of each row total not 100.");
						} else {
							if ($user_kra_rating = $this->user_rating_m->user_kra_rating($user_kra_id, $user_kra['fk_kra_sheet_id'])) {
								$this->auth->set_status_message("KRA rating saved successfully");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect($cnt["url"]);
							}
						}
					}
				}
			} else {
				$this->auth->set_error_message("Require parameter is not found.");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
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
		$output_data["user_kra"] = $user_kra;
		$output_data["user_kra_sheet"] = $user_kra_sheet;
		$output_data["user_kra_ratings"] = $user_kra_ratings;

		$data['output_data'] = $output_data;
		$data['main_content'] = "kra/user_rating/details";
		$data['page_title'] = $child["full_title"] . " - " . $this->user_rating_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

}