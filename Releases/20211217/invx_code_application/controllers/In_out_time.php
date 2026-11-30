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
		$output_data = array();
		$cnt = $this->in_out_time_m->cnt;

		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_22_1_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_22_1_2"];

		$message = NULL;
		$is_success = FALSE;
		$defult_view = null;
		$less_avg_hour = 0;
		$req_view_from_date = $req_view_to_date = $user_account = $req_view_month = $department = null;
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

				$output_data["get_month_list"] = getMonthlyAverageTimeUsingParameter($user_account, $req_view_month, $department);
				
				$output_data["get_list"] = getMonthlyAverageTimeUsingParameter($user_account, NULL, $department, $req_view_from_date, $req_view_to_date);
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
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$output_data['req_view_from_date'] = $req_view_from_date;
		$output_data['req_view_to_date'] = $req_view_to_date;
		$output_data['my_view_from_date'] = $my_view_from_date;
		$output_data['my_view_to_date'] = $my_view_to_date;
		$output_data['req_view_month'] = $req_view_month;
		$output_data['user_account'] = $user_account;
		$output_data['department'] = $department;
		$output_data['less_avg_hour'] = $less_avg_hour;
		$output_data['defult_view'] = $defult_view;

		// print($req_view_from_date);
		// print($req_view_to_date);
		// print($user_account);

		$data['output_data'] = $output_data;
		$data['main_content'] = "inouttime/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->in_out_time_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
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
					if($current_user_id != $user_account_id || $is_admin){
						if ($this->in_out_time_m->edit_daily_data()) {
							$message = ucfirst("In-Out details has been updated");
							$is_success = TRUE;
						} else {
							$message = "Error into edit In-Out details";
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
}
