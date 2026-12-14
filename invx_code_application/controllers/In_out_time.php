<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class In_out_time extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("in_out_time_m");
		if (!($this->auth->is_privileged($this->in_out_time_m->cnt["privilege_key"], $this->in_out_time_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$this->load->helper("listing");
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
        $cnt2 = $this->in_out_time_m->cnt2;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_22_1_2"];

		$cnt_child2 = $cnt2["childs"];
		$cnt_key1 = "cnt_22_4_1";
		$child2 = $cnt_child2[$cnt_key1];
		$child3 = $cnt_child2["cnt_22_4_2"];

		$message = NULL;
		$is_success = FALSE;
		$defult_view = null;
		$less_avg_hour = 0;
		$req_view_from_date = $req_view_to_date = $user_account = $req_view_month = $department = $no_break_emp = null;
		$output_data["get_list"] = $output_data["get_month_list"] = array();
		$my_view_from_date = $my_view_to_date = NULL;
		$prev_date = date('d-m-Y', strtotime(' -1 day'));

		$is_admin = $this->auth->is_admin();

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($_GET['view']) && !empty($_GET['view'])) {
				$defult_view = $_GET['view'];
			}
			if (isset($_GET['department']) && !empty($_GET['department'])) {
				$department = $_GET['department'];
			}
			if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
				$user_account = $_GET['user_account'];
			}
			if (isset($_GET['no_break_emp']) && !empty($_GET['no_break_emp'])) {
				$no_break_emp = $_GET['no_break_emp'];
			}

			if (isset($_GET['less_avg_hour']) && !empty($_GET['less_avg_hour'])) {
				$less_avg_hour = $_GET['less_avg_hour'];
			}

			if (isset($_GET['req_view_from_date']) && !empty($_GET['req_view_from_date'])) {
				$req_view_from_date = $_GET['req_view_from_date'];
			} else {
				$req_view_from_date = $prev_date;
			}

			if (isset($_GET['req_view_to_date']) && !empty($_GET['req_view_to_date'])) {
				$req_view_to_date = $_GET['req_view_to_date'];
			} else {
				$req_view_to_date = $prev_date;
			}

			if (isset($_GET['my_view_from_date']) && !empty($_GET['my_view_from_date'])) {
				$my_view_from_date = $_GET['my_view_from_date'];
			} else {
				$my_view_from_date = date('01-m-Y');
			}

			if (isset($_GET['my_view_to_date']) && !empty($_GET['my_view_to_date'])) {
				$my_view_to_date = $_GET['my_view_to_date'];
			} else {
				$my_view_to_date = date('t-m-Y');
			}

			if (isset($_GET['req_view_month']) && !empty($_GET['req_view_month'])) {
				$req_view_month = $_GET['req_view_month'];
			} else {
				$req_view_month = date("m-Y");
			}

			// if not admin then only get current user details
			if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
				if ($defult_view == null) {
					$defult_view = 'MyTimeTrack';
				}

				$my_account = $this->in_out_time_m->current_user["uacc_id"];

				$output_data["get_my_list"] = getMonthlyAverageTimeUsingParameter($my_account, NULL, NULL, $my_view_from_date, $my_view_to_date);
				
				$this->load_monthly_page($output_data, $user_account, $req_view_month, $department, $no_break_emp, $less_avg_hour, $defult_view);
				$this->load_daily_page($output_data, $user_account, $req_view_from_date, $req_view_to_date, $department, $no_break_emp, $defult_view);
			} else {
				$user_account = $this->in_out_time_m->current_user["uacc_id"];
				$department = $req_view_month = null;

				//code add by Yashpal
				/* $from_date_start = DateTime::createFromFormat('d-m-Y',$my_view_from_date)->format("m-Y");
				$to_date_end = DateTime::createFromFormat('d-m-Y',$my_view_to_date)->format("m-Y");

				if($from_date_start == $to_date_end){
					$req_view_month = $from_date_start;
				} */
				//End code

				$output_data["get_my_list"] = getMonthlyAverageTimeUsingParameter($user_account, $req_view_month, $department, $my_view_from_date, $my_view_to_date);
			}

			if ($user_account == NULL) {
				$user_account1 = $this->in_out_time_m->current_user["uacc_id"];
			} else {
				$user_account1 = $user_account;
			}
			$output_data["get_forgot_request_left"] = forgotCardRequestAllowed($user_account1, 1);
			$output_data["get_misspunch_request_left"] = forgotCardRequestAllowed($user_account1, 2);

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
			"cnt2" => $cnt2,
			"cnt_child2" => $cnt_child2,
			"cnt_key1" => $cnt_key1,
			"child2" => $child2,
		);

		$this->load->vars("active_menu_key", $cnt_key);

		$output_data['req_view_from_date'] = $req_view_from_date;
		$output_data['req_view_to_date'] = $req_view_to_date;
		$output_data['my_view_from_date'] = $my_view_from_date;
		$output_data['my_view_to_date'] = $my_view_to_date;
		$output_data['req_view_month'] = $req_view_month;
		$output_data['user_account'] = $user_account;
		$output_data['no_break_emp'] = $no_break_emp;
		$output_data['department'] = $department;
		$output_data['less_avg_hour'] = $less_avg_hour;
		$output_data['defult_view'] = $defult_view;

		$data['output_data'] = $output_data;
		$data['main_content'] = "inouttime/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->in_out_time_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/* Monthly tab: one record per employee, only the current page is calculated. */
	private function load_monthly_page(&$output_data, $user_account, $req_view_month, $department, $no_break_emp, $less_avg_hour, $view) {
		$offset = ($view == 'monthly') ? $this->input->get('offset') : 0;
		$output_data['get_month_list'] = array();
		$output_data['monthly_total'] = $output_data['monthly_offset'] = 0;

		$month = DateTime::createFromFormat('!m-Y', $req_view_month);
		if (!$month) {
			return;
		}

		if ($less_avg_hour == 1) {
			// The average only exists after calculation, so every matching
			// employee has to be calculated before this filter can be paged.
			$list = getMonthlyAverageTimeUsingParameter($user_account, $req_view_month, $department, NULL, NULL, NULL, $no_break_emp, NULL, 0, NULL, NULL, TRUE);
			$average_hours = getDayHoursSetting()->average_month_hours;
			$rows = array_filter(isset($list['monthly']) ? $list['monthly'] : array(), function ($row) use ($average_hours) {
				return strtotime($row['average_hours']) < strtotime($average_hours);
			});
			$total = count($rows);
			$offset = listing_offset($offset, $total);
			if ($total) {
				$output_data['get_month_list'] = array('monthly' => array_slice($rows, $offset, LISTING_PAGE_SIZE, TRUE));
			}
		} else {
			$page = get_timetrack_user_page($month->format('Y-m-01'), $month->format('Y-m-t'), $offset, $user_account, $department, $no_break_emp);
			$total = $page['total'];
			$offset = $page['offset'];
			if ($page['ids']) {
				$output_data['get_month_list'] = getMonthlyAverageTimeUsingParameter($page['ids'], $req_view_month, $department, NULL, NULL, NULL, $no_break_emp, NULL, 0, NULL, NULL, TRUE);
			}
		}
		$output_data['monthly_total'] = $total;
		$output_data['monthly_offset'] = $offset;
	}

	/* Daily tab: one record per employee per date. */
	private function load_daily_page(&$output_data, $user_account, $from_date, $to_date, $department, $no_break_emp, $view) {
		$offset = ($view == 'daily') ? $this->input->get('offset') : 0;
		$output_data['get_list'] = array();
		$output_data['daily_total'] = $output_data['daily_offset'] = 0;

		$from = DateTime::createFromFormat('!d-m-Y', $from_date);
		$to = DateTime::createFromFormat('!d-m-Y', $to_date);
		if (!$from || !$to) {
			return;
		}

		$page = get_timetrack_day_page($from->format('Y-m-d'), $to->format('Y-m-d'), $offset, $user_account, $department, $no_break_emp);
		if ($page['pairs']) {
			$ids = array_values(array_unique(array_column($page['pairs'], 'uacc_id')));
			$output_data['get_list'] = getMonthlyAverageTimeUsingParameter($ids, NULL, $department, $from_date, $to_date, NULL, $no_break_emp, TRUE, 0, NULL, $page['pairs'], TRUE);
		}
		$output_data['daily_total'] = $page['total'];
		$output_data['daily_offset'] = $page['offset'];
	}

	public function forgotCardRequestExists($date = NULL, $uacc_id = NULL) {
		$preference = get_preference_setting();
		$forgot_request_days = $preference['forgot_card_days'];
		$date = DateTime::createFromFormat('d/m/Y', $date);
		$forgot_last_date = new DateTime();
		$forgot_last_date->sub(new DateInterval('P' . $forgot_request_days . 'D'));
		$current_date = new DateTime();

		if ($date >= $current_date) {
			$this->form_validation->set_message('forgotCardRequestExists', "Date should be less than current date");
			return False;
		} else {
			if ($date >= $forgot_last_date && $date < $current_date) {
			} else {
				$this->form_validation->set_message('forgotCardRequestExists', "You can not send request after " . $forgot_request_days . " days of forgot card");
				return False;
			}
		}

		$this->db->select('*');
		$this->db->where('t1.date', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('t2.uacc_id', $uacc_id);
		}
		$this->db->from('in_out_time t1');
		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');

		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('forgotCardRequestExists', "You can't request for forgot card, because entry exists of this date.");
			return False;
		}

		$this->db->select('*');
		$this->db->where('date', $date->format('Y-m-d'));
		//$this->db->where('type', 1);
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('forgotCardRequestExists', 'Forgot card request already sent for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	 }

	public function leaveExists($date = NULL, $uacc_id = NULL) {

		$date = DateTime::createFromFormat('d/m/Y', $date);

		$this->db->select('*');
		$this->db->where('leav_start_date >=', $date->format('Y-m-d'));
		$this->db->where('leav_end_date <=', $date->format('Y-m-d'));
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('leav_uacc_id', $uacc_id);
		}
		$this->db->where('leav_is_delete', false);
		$this->db->where('leav_type', 1);
		$this->db->from('leave_master');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('leaveExists', 'Leave application already applied for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	}

	public function check_crediteddate($date = NULL) {
		if (isset($date) && !is_null($date)) {
			$result = array();

			$date = DateTime::createFromFormat('d/m/Y', $date);

			$this->db->select('salm_credited');
			$this->db->from('salary_master');
			$this->db->where('salm_year_id', $date->format('Y'));
			$this->db->where('salm_month_id', $date->format('m'));
			$this->db->where('salm_credited !=', NULL);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->result_array();
				$this->form_validation->set_message('check_crediteddate', 'Salary is credited for ' . $date->format('m-Y'));
				return false;
			} else {
				return true;
			}

		} else {
			return false;
		}
	}

	public function check_crediteddate2($date = NULL) {
		if (isset($date) && !is_null($date)) {
			$result = array();

			$date = DateTime::createFromFormat('d-m-Y', $date);

			$this->db->select('salm_credited');
			$this->db->from('salary_master');
			$this->db->where('salm_year_id', $date->format('Y'));
			$this->db->where('salm_month_id', $date->format('m'));
			$this->db->where('salm_credited !=', NULL);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$result = $sql_query->result_array();
				$this->form_validation->set_message('check_crediteddate2', 'Salary is credited for ' . $date->format('m-Y'));
				return false;
			} else {
				return true;
			}

		} else {
			return false;
		}
	}

	public function forgot_card() {
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$forgot_date = DateTime::createFromFormat('d/m/Y', $this->input->post("forgot_date"));

				$current_user_id = $this->in_out_time_m->current_user["uacc_id"];
				$validation_rules = array(
					array('field' => 'forgot_date', 'label' => 'date', 'rules' => 'trim|required|callback_forgotCardRequestExists[' . $current_user_id . ']|callback_leaveExists[' . $current_user_id . ']|callback_check_crediteddate'),
				);
				$this->form_validation->set_rules($validation_rules);
				$in_out = $this->input->post('in_out');

				if (!empty($in_out)) {
					foreach ($in_out as $id => $data) {
						$this->form_validation->set_rules('in_out[' . $id . '][in]', 'in time', 'required|trim');
						$this->form_validation->set_rules('in_out[' . $id . '][out]', 'out time', 'required|trim');
					}
				}

				if ($this->form_validation->run() === true) {

					if (forgotCardRequestAllowed($this->in_out_time_m->current_user["uacc_id"], 1, $forgot_date->format('Y-m-d')) <= 0) {
						$message = "You can not request for forgot card because you exhausted limit";
					} else {
						if ($this->in_out_time_m->forgot_card()) {
							$message = ucfirst("Request of forgot card has been sent successfully");
							$is_success = TRUE;
						} else {
							$message = "Error into request for forgot card";
						}
					}
				} else {
					$message = validation_errors();
				}
			} else {
				$message = "Invalid method";
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function misspunchRequestExists($date = NULL, $uacc_id = NULL) {
		$preference = get_preference_setting();
		$misspunch_request_days = $preference['miss_puch_days'];
		$date = DateTime::createFromFormat('d-m-Y', $date);
		$forgot_last_date = new DateTime();
		$forgot_last_date->sub(new DateInterval('P' . $misspunch_request_days . 'D'));
		$current_date = new DateTime();
		$month = $date->format('m-Y');
		$is_working_day =  get_working_days($month);
		$date_str = $date->format('Y-m-d');
		
		if (!in_array($date_str, $is_working_day)) {
			$this->form_validation->set_message('misspunchRequestExists', "You cannot apply because it is a non-working day");
			return False;
		}
		if ($date >= $current_date) {
			$this->form_validation->set_message('misspunchRequestExists', "Date should be less than current date");
			return False;
		} else {
			if ($date >= $forgot_last_date && $date < $current_date) {
			} else {
				$this->form_validation->set_message('misspunchRequestExists', "You can not send request after " . $misspunch_request_days . " days of miss punch");
				return False;
			}
		}

		$this->db->select('*');
		$this->db->where('date', $date->format('Y-m-d'));
		//$this->db->where('type', 2);
		if (isset($uacc_id) && !is_null($uacc_id)) {
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->from('inout_forgot_mispunch');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('misspunchRequestExists', 'Mispunch / Forgot card request already sent for ' . $date->format('d-m-Y'));
			return False;
		} else {
			return true;
		}
	}

	public function miss_punch() {
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$misspunch_date = DateTime::createFromFormat('d-m-Y', $this->input->post("misspunch_date"));

				$current_user_id = $this->in_out_time_m->current_user["uacc_id"];
				$validation_rules = array(
					array('field' => 'misspunch_date', 'label' => 'date', 'rules' => 'trim|required|callback_misspunchRequestExists[' . $current_user_id . ']|callback_check_crediteddate2'),
				);
				$this->form_validation->set_rules($validation_rules);
				$in_out = $this->input->post('in_out');

				if (!empty($in_out)) {
					foreach ($in_out as $id => $data) {
						$this->form_validation->set_rules('in_out[' . $id . '][in]', 'in time', 'required|trim');
						$this->form_validation->set_rules('in_out[' . $id . '][out]', 'out time', 'required|trim');
					}
				}

				if ($this->form_validation->run() === true) {
					if (forgotCardRequestAllowed($this->in_out_time_m->current_user["uacc_id"], 2, $misspunch_date->format('Y-m-d')) <= 0) {
						$message = "You can not request for miss punch because you exhausted limit";
					} else {
						if ($this->in_out_time_m->misspunch_card()) {
							$message = ucfirst("Request of miss punch has been sent successfully");
							$is_success = TRUE;
						} else {
							$message = "Error into request for miss punch";
						}
					}
				} else {
					$message = validation_errors();
				}
			} else {
				$message = "Invalid method";
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function get_miss_punch_data() {

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$uacc_id = $this->auth->get_user_id();

			$this->db->select('*');
			$this->db->where('date', $date->format('Y-m-d'));
			$this->db->where('type', '2');
			$this->db->where('status', '0');
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('inout_forgot_mispunch');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
			}
			$this->auth->clear_messages();

			echo json_encode(array("is_success" => $is_success, "return_data" => $return_data));
			return;
		}
	}

	public function edit_misspunch() {
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					if ($this->in_out_time_m->edit_misspunch()) {
						$message = ucfirst("Miss punch request has been updated");
						$is_success = TRUE;
					} else {
						$message = "Error into accepting miss punch request";
					}
				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function get_daily_data() {

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$date = DateTime::createFromFormat('d-m-Y', $_POST['date']);
			$uacc_id = $_POST['uacc_id'];

			$this->db->select('*');
			$this->db->where('date', $date->format('Y-m-d'));
			if (isset($uacc_id) && !is_null($uacc_id)) {
				$this->db->where('uacc_id', $uacc_id);
			}
			$this->db->from('in_out_time');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
				$is_success = TRUE;
			}
			$this->auth->clear_messages();

			echo json_encode(array("is_success" => $is_success, "return_data" => $return_data));
			return;
		}
	}

	public function edit_daily_data() {
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->in_out_time_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					$user_account_id = trim($this->input->post("edit_uacc_id"));
                    $reason = trim($this->input->post("reason"));
					if($current_user_id != $user_account_id || $is_admin){
                        if (empty($reason)) {
                            $message = "Please enter reason";
                        } else {
                            if ($this->in_out_time_m->edit_daily_data()) {
                                $message = ucfirst("In-Out details has been updated");
                                $is_success = TRUE;
                            } else {
                                $message = "Error into edit In-Out details";
                            }
                        }
					}else{
						$message = "Can't allow to add own In-Out details";
					}
				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	// public function add_min_hours(){
		
	// 	if ($this->input->is_ajax_request()) {
	// 		header('Content-Type: application/json');
	// 		if (isset($_POST) & !empty($_POST)) {
	// 			$this->load->library('form_validation');
	// 			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
	// 			$current_user_id = $this->in_out_time_m->current_user["uacc_id"];

	// 			$selected_user_id = $_POST['user_id'];
	// 			$selected_month = $_POST['selected_month'];
	// 			$month = date('m', strtotime($selected_month));
	// 			$year = date('Y', strtotime($selected_month));
	// 			$start_date_selected_month = date('Y-m-01', strtotime("$year-$month-01"));
	// 			$end_date_selected_month = date('Y-m-t', strtotime("$year-$month-01"));
	// 			$month_year = $month ."-". $year;
	// 			$get_leave_data = get_month_leave_detail($selected_user_id, $month_year); //get user leave details
				
	// 			// get user half day leave start date and end date. 
	// 			foreach ($get_leave_data as $leave) {
	// 				if ($leave['leav_no_of_days'] == '0.5') {
	// 					// do something with the half day leave data
	// 					$leave_start_date = $leave['leav_start_date'];
	// 					$leave_end_date = $leave['leav_end_date'];
	// 				}
	// 			}
				
	// 			$total_leave = get_leave_days_sum($selected_user_id,$start_date_selected_month,$end_date_selected_month);

	// 			if (preg_match('/^-?\d+$/', $total_leave)) {
	// 				$isHalfDay = false;
	// 			} elseif (preg_match('/^-?\d+\.\d+$/', $total_leave)) {
	// 				$isHalfDay = true;
	// 			} else {
	// 				echo "The string is neither an integer nor a float.";
	// 			}

	// 			$get_working_days = get_working_days($month_year); //get woerking days in months
				
	// 			$get_working_days_in_no = sizeof($get_working_days);
	// 			// $present_days= $get_working_days_in_no - $total_leave;
				
	// 			$get_present_days=(array_slice($get_working_days,$total_leave));

	// 			$lastSaturday = null;
	// 			foreach (array_reverse($get_working_days) as $workingDay) {
	// 				$dayOfWeek = date('N', strtotime($workingDay));
	// 				if ($dayOfWeek == 6) { // 6 = Saturday
	// 					$lastSaturday = $workingDay;
	// 					break;
	// 				}
	// 			}
	// 			$total_day_each_date = array();
	// 			foreach ($get_present_days as $key => $value) {
	// 				if($isHalfDay && $key == 1){
	// 					array_push($total_day_each_date[$value]);
	// 					$total_day_each_date[$value] = '4.30';
	// 				} else{
	// 					if($lastSaturday == $value){
	// 						array_push($total_day_each_date[$value]);
	// 						$total_day_each_date[$value] = '7.00';
	// 					} else {
	// 						array_push($total_day_each_date[$value]);
	// 						$total_day_each_date[$value] = '8.40';
	// 					}
	// 				}
	// 			}
	// 			// Iterate over the total_day_each_date array with inout_time and inout_forgot_mispunch table to insert data 
	// 			foreach ($total_day_each_date as $key => $value) {
					
	// 				$this->db->select('*');
	// 				$this->db->from('in_out_time');
	// 				$this->db->where('date', $key);
	// 				$this->db->where('uacc_id', $selected_user_id);
	// 				$query = $this->db->get();

	// 				$this->db->select('*');
	// 				$this->db->from('inout_forgot_mispunch');
	// 				$this->db->where('date', $key);
	// 				$this->db->where('uacc_id', $selected_user_id);
	// 				$query1 = $this->db->get();
					
	// 				if(count($query) && count($query1) > 1)
	// 				{
	// 					$this->db->where('date', $key);
	// 					$this->db->where('uacc_id', $selected_user_id);
	// 					$this->db->delete('in_out_time');

	// 					if($value == '4:30')
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'2:30',
	// 							'total_time'=>'4:30',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);

	// 					}
	// 					elseif($value == '7:00')
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'5:00',
	// 							'total_time'=>'7:00',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);
	// 					}
	// 					else
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'6:40',
	// 							'total_time'=>'8:40',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);
	// 					}
	// 					$this->db->insert('in_out_time', $newData);
	// 					$this->db->insert('inout_forgot_mispunch', $newData);
	// 				}
	// 				else
	// 				{	
	// 					if($value == '4:30')
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'2:30',
	// 							'total_time'=>'4:30',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);

	// 					}
	// 					elseif($value == '7:00')
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'5:00',
	// 							'total_time'=>'7:00',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);
	// 					}
	// 					else
	// 					{
	// 						$newData = array(
	// 							'in_time' => '10:00',
	// 							'out_time' =>'6:40',
	// 							'total_time'=>'8:40',
	// 							'date'=>$key,
	// 							'uacc_id'=>$selected_user_id,
	
	// 						);
	// 					}
						
	// 					$this->db->insert('in_out_time', $newData);
	// 					$this->db->insert('inout_forgot_mispunch', $newData);
	// 				}
	// 			}
	// 		}
	// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
	// 		return;
	// 	} else {
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());	
	// 	}	
	// }

	// public function add_min_hours() {

	// 	$message = NULL;
	// 	$is_success = FALSE;

	// 	$cnt = $this->in_out_time_m->cnt2;
		
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_22_4_2";
	// 	$child = $cnt_child[$cnt_key];		

	// 	if ($this->input->is_ajax_request()) {
	// 		if ($_POST['selected_month'] == '') {
	// 			header('Content-Type: application/json');
	// 			$selected_user_id = $_POST['user_id'];
	// 			$okay_model = $_POST['okay_model'];
	// 			$this->load->library('form_validation');
	// 			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

	// 			$hours_date = DateTime::createFromFormat('d/m/Y', $this->input->post("hours_date"));
	// 			$selected_day =implode("-", array_reverse(explode("/", $this->input->post('hours_date'))));
				

	// 			$current_user_id = $this->in_out_time_m->current_user["uacc_id"];
	// 			$validation_rules = array(
	// 				array('field' => 'hours_date', 'label' => 'date', 'rules' => 'trim|required'),
	// 			);
	// 			$this->form_validation->set_rules($validation_rules);
	// 			$in_out = $this->input->post('in_out');

	// 			if (!empty($in_out)) {
	// 				foreach ($in_out as $id => $data) {
	// 					$this->form_validation->set_rules('in_out[' . $id . '][in]', 'in time', 'required|trim');
	// 					$this->form_validation->set_rules('in_out[' . $id . '][out]', 'out time', 'required|trim');
	// 				}
	// 			}

	// 			if ($this->form_validation->run() === true) {
					
	// 				$list = $this->config->item("app_settings_7");
	// 				$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

	// 				$sql_select = array("leave_master.*", "user_accounts.uacc_id", "user_accounts.uacc_active");
	// 				$where = "('$selected_day' BETWEEN leave_master.leav_start_date AND leave_master.leav_end_date)";
	// 				$this->db->where($where);
	// 				$this->db->where('leave_master.leav_is_delete', FALSE);
	// 				$this->db->where('leave_master.leav_uacc_id', $selected_user_id);
	// 				$this->db->where('leave_master.leav_status', $list[$pending_key]['key']);
	// 				$this->db->where('user_accounts.uacc_active', TRUE);
					
	// 				$this->db->from('leave_master leave_master');
	// 				$this->db->join('user_accounts user_accounts', 'leave_master.leav_uacc_id = user_accounts.uacc_id', "inner");
	// 				$sql_query = $this->db->get();
					
	// 				$this->db->select("t1.id, t2.uacc_active");
	// 				if (isset($type) && !empty($type)) {
	// 					$this->db->where('t1.type', $type);
	// 				}
	// 				$this->db->where('t1.status', FALSE);
	// 				$this->db->where('t2.uacc_active', TRUE);
	// 				$this->db->where('t1.uacc_id', $selected_user_id);
	// 				$this->db->where('t1.date', $selected_day);
	// 				$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
	// 				$this->db->from('inout_forgot_mispunch t1');
	// 				$sql_query1 = $this->db->get();
					
	// 				$this->db->select('*');
	// 				$this->db->from('add_user_hours t1');
	// 				$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
	// 				$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
	// 				$this->db->where('t1.uacc_id', $selected_user_id);
	// 				$this->db->where('t1.is_deleted', FALSE);
	// 				$this->db->where('t1.date', $selected_day);
	// 				$sql_query2 = $this->db->get();
					
	// 				if ($sql_query->num_rows() > 0 || $sql_query1->num_rows() > 0 || $sql_query2->num_rows() > 0) {
	// 					echo json_encode(array("is_success" => false, "msg_string" => "User's leave, forgot card, mispunch or time track request is pending", "response" => ""));
	// 					return;
	// 				}else{
					
	// 					$this->db->select('uacc_id');
	// 					$this->db->from('in_out_time');
	// 					$this->db->where('uacc_id', $selected_user_id);
	// 					$this->db->where('date', $selected_day);
	// 					$query = $this->db->get();
						
	// 					$count = count($query->result());

	// 					if ($count > 0) {
	// 					        $message=ucfirst("Hours already logged for this selected date");
	// 							$is_success = false;
	// 							echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => ""));
	// 							return;
											
	// 					} else {
	// 						// Allow add since no record found for the date
	// 						$response = $this->in_out_time_m->add_user_day_hours($this->input->post());
	// 						if ($response) {
	// 							$message = ucfirst("Successfully added hours for selected date");
	// 							$is_success = true;
	// 						}
	// 						echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
	// 						return;
							
	// 					}

	// 					// $response = $this->in_out_time_m->add_user_day_hours($this->input->post());
	// 					// if($response){
	// 					// 	$message = ucfirst("Request of add min hours has been sent successfully");
	// 					// 	$is_success = TRUE;
	// 					// } 
					
	// 				}
	// 			}else{
	// 				$message = validation_errors();
	// 				echo json_encode(array(
	// 					"is_success" => FALSE,
	// 					"msg_string" => $message,
	// 					"response" => null
	// 				));
	// 				return;
	// 			}
				
	// 		} else {
			
	// 		header('Content-Type: application/json');
	// 		$current_user_id = $this->in_out_time_m->current_user["uacc_id"];
	// 		$selected_user_id = $_POST['user_id'];
	// 		$selected_month = $_POST['selected_month'];
	// 		$okay_model = $_POST['okay_model'];
	// 		$generate_m = date('m', strtotime($selected_month));
	// 		$generate_y = date('Y', strtotime($selected_month));
	// 		$month_year = $month ."-". $year;
	// 		$start_date_selected_month = date('Y-m-01', strtotime("$generate_y-$generate_m-01"));
	// 		$end_date_selected_month = date('Y-m-t', strtotime("$generate_y-$generate_m-01"));

	// 		$list = $this->config->item("app_settings_7");
	// 		$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

	// 		$sql_select = array("leave_master.*", "user_accounts.uacc_id", "user_accounts.uacc_active");
	// 		$where = '(((year(leave_master.leav_start_date) <= ' . $generate_y . ' and month(leave_master.leav_start_date) <= ' . $generate_m . ') AND (year(leave_master.leav_end_date) >= ' . $generate_y . ' and month(leave_master.leav_end_date) >= ' . $generate_m . ')))';
	// 		$this->db->where($where);
	// 		$this->db->where('leave_master.leav_is_delete', FALSE);
	// 		$this->db->where('leave_master.leav_uacc_id', $selected_user_id);
	// 		$this->db->where('leave_master.leav_status', $list[$pending_key]['key']);
	// 		$this->db->where('user_accounts.uacc_active', TRUE);
	// 		$this->db->from('leave_master leave_master');
	// 		$this->db->join('user_accounts user_accounts', 'leave_master.leav_uacc_id = user_accounts.uacc_id', "inner");
	// 		$sql_query = $this->db->get();

	// 		$this->db->select("t1.id", "t2.uacc_active");
	// 		$this->db->where('month(t1.date)', $generate_m);
	// 		$this->db->where('year(t1.date)', $generate_y);
	// 		if (isset($type) && !empty($type)) {
	// 			$this->db->where('t1.type', $type);
	// 		}
	// 		$this->db->where('t1.status', FALSE);
	// 		$this->db->where('t2.uacc_active', TRUE);
	// 		$this->db->where('t1.uacc_id', $selected_user_id);
	// 		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
	// 		$this->db->from('inout_forgot_mispunch t1');
	// 		$sql_query1 = $this->db->get();

	// 		$this->db->select('*');
	// 		$this->db->from('add_user_hours t1');
	// 		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
	// 		$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
	// 		$this->db->where('t1.uacc_id', $selected_user_id);
	// 		$this->db->where('t1.is_deleted', FALSE);
	// 		$this->db->where('t1.date >=',$start_date_selected_month);
	// 		$this->db->where('t1.date <=',$end_date_selected_month);
	// 		$this->db->where('t1.is_monthly_req',1);
	// 		$sql_query2 = $this->db->get();

	// 		$this->db->select('*');
	// 		$this->db->from('add_user_hours t1');
	// 		$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id AND t2.uacc_active = 1', 'left');
	// 		$this->db->where('IFNULL(t1.status, 0) =', 0, false); // false = don't escape
	// 		$this->db->where('t1.uacc_id', $selected_user_id);
	// 		$this->db->where('t1.is_deleted', FALSE);
	// 		$this->db->where('t1.date >=',$start_date_selected_month);
	// 		$this->db->where('t1.date <=',$end_date_selected_month);
	// 		$sql_query3 = $this->db->get();

	// 		if ($sql_query->num_rows() > 0 || $sql_query1->num_rows() > 0 ) {
	// 			echo json_encode(array("is_success" => false, "msg_string" => "User's leave, forgot card or mispunch request is pending", "response" => ""));
	// 			return;
	// 		}
	// 		if($sql_query2->num_rows() > 0){
	// 			echo json_encode(array("is_success" => false, "msg_string" => "User's monthly time track request is pending", "response" => ""));
	// 			return;
	// 		}
	// 		if($sql_query3->num_rows() > 0){
	// 			echo json_encode(array("is_success" => false, "msg_string" => "User's daily time track request is pending", "response" => ""));
	// 			return;
	// 		}
	// 		else{
	// 			$selected_user_id = $_POST['user_id'];
	// 			$selected_month = $_POST['selected_month'];
	// 			$generate_m = date('m', strtotime($selected_month));
	// 			$generate_y = date('Y', strtotime($selected_month));
	// 			$month_year = $month ."-". $year;
	// 			$start_date_selected_month = date('Y-m-01', strtotime("$generate_y-$generate_m-01"));
	// 			$end_date_selected_month = date('Y-m-t', strtotime("$generate_y-$generate_m-01"));

	// 			$this->db->select('uacc_id');
	// 			$this->db->from(' add_user_hours');
	// 			$this->db->where('uacc_id',$selected_user_id);
	// 			$this->db->where('date >=', $start_date_selected_month);
	// 			$this->db->where('date <=', $end_date_selected_month);
	// 			$this->db->where('status', 1);
	// 			$this->db->where('is_deleted', 0);
	// 			$this->db->where('is_monthly_req',1);
	// 			$query1 =$this->db->get();
	// 			if($query1->num_rows() > 0){
	// 				echo json_encode(array("is_success" => false, "msg_string" => "User's monthly time track has been already logged.", "response" => ""));
	// 				return;
	// 			}
				
	// 			$this->db->select('uacc_id');
	// 			$this->db->from(' in_out_time');
	// 			$this->db->where('uacc_id',$selected_user_id);
	// 			$this->db->where('date >=', $start_date_selected_month);
	// 			$this->db->where('date <=', $end_date_selected_month);
	// 			$query =$this->db->get();
	// 			$count=count($query->result());
				
	// 			if($count > 0){ 
					
	// 				if($okay_model){
	// 					$response =$this->in_out_time_m->add_min_hours();
	// 					if ($response) {
	// 						$message = ucfirst("successfully replaced old data with new data");
	// 						$is_success = TRUE;
	// 					} 
	// 					echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
	// 					return;
	// 				}else{
	// 					echo json_encode(array("is_success" => false, "response" =>$count));
	// 					return;
	// 				}
					
	// 			}else{
	// 				$response =$this->in_out_time_m->add_min_hours();

	// 				if ($response) {
	// 					$message = ucfirst("Request of add min hours has been sent successfully");
	// 					$is_success = TRUE;
	// 				} 
	// 				echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
	// 				return;
	// 			}
	// 		}
	// 	}
	// 	}else{
	// 		$this->auth->set_error_message("Invalid method");
	// 		$this->session->set_flashdata($this->auth->get_messages_array());
	// 		redirect(base_url());
	// 	}
	// }

	public function approve_department_time() {
		// echo "POST: " . print_r($_POST);die();
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_2";
		$child = $cnt_child[$cnt_key];
		$message = null;
		$is_success = false;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($_POST) && !empty($_POST)) {
					if ($this->in_out_time_m->approve_department_time()) {
						$message = ucfirst("Department time is approved successfully");
						$is_success = true;
					} else {
						$message = "Error into approving department time";
					}
				} else {
					$message = "method not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function timesheet_export(){
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;
	
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_2";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->in_out_time_m->current_user['uacc_id'];
	
		$timeUserId = $_GET['time_uacc_id'];
		$timeMouth = $_GET['timetrack_month'];

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($timeUserId != $current_user_id || $is_admin){	
				$listInfo = $this->in_out_time_m->timesheet_export($timeUserId, $timeMouth);
				if($listInfo){
					$file_name = 'timesheet_data.csv'; 
					header("Content-Description: File Transfer"); 
					header("Content-Disposition: attachment; filename=$file_name"); 
					header("Content-Type: application/csv;");

					usort($listInfo, function($a, $b) {
						return strtotime($a['date']) - strtotime($b['date']);
					});
							
					// file creation 
					$file = fopen('php://output', 'w');
				
					$header = array("Day of Month","Hours"); 
					fputcsv($file, $header);
					foreach ($listInfo as $key => $value){
						$date = $value['date'];
						$timeVal = $value['total_time'];
						$total_time = date("H:i", strtotime($timeVal));
						$dayOfMouths = date("d", strtotime($date)); 
						$allDataPass = array($dayOfMouths, $total_time);
					  	fputcsv($file, $allDataPass); 
					}
					fclose($file);
				}else{
					$this->auth->set_error_message("Data not found for requested month and year");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
				}	
			}else{
				$this->auth->set_error_message("Month and year not found for export as excel");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

		// public function add_daily_user_hours(){
		// 	$output_data = array();
		// 	$cnt = $this->in_out_time_m->cnt;
		// 	$cnt_child = $cnt["childs"];
		// 	$cnt_key = "cnt_22_1_2";
		// 	$child = $cnt_child[$cnt_key];
		// 	$message = NULL;
		// 	$is_success = FALSE;
		// 	$is_admin = $this->auth->is_admin();
		// 	$current_user_id = $this->in_out_time_m->current_user['uacc_id'];

		// 	if ($this->input->is_ajax_request()) {
		// 		header('Content-Type: application/json');
		// 		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		// 			if (isset($_POST) && !empty($_POST)) {
		// 				$user_account_id = trim($this->input->post("edit_uacc_id"));
		// 				if($current_user_id != $user_account_id || $is_admin){
		// 					if ($this->in_out_time_m->add_daily_user_hours()) {
		// 						$message = ucfirst("In-Out details has been updated");
		// 						$is_success = TRUE;
		// 					} else {
		// 						$message = "Error into edit In-Out details";
		// 					}
		// 				}else{
		// 					$message = "Can't allow to add own In-Out details";
		// 				}
		// 			} else {
		// 				$message = "method not found";
		// 			}
		// 		} else {
		// 			$message = $this->config->item("access_right_msg");
		// 		}
		// 		echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		// 		return;
		// 	} else {
		// 		$this->auth->set_error_message("Invalid method");
		// 		$this->session->set_flashdata($this->auth->get_messages_array());
		// 		redirect(base_url());
		// 	}
		// }
}
