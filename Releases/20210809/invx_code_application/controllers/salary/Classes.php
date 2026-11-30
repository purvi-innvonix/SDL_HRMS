<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Classes extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("salary/classes_m");
		if (!($this->auth->is_privileged($this->classes_m->cnt["privilege_key"], $this->classes_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->classes_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_4_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$output_data["view_data"] = $this->classes_m->index();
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
		$data['main_content'] = "salary_management/classes/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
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

	public function date_month_year_check($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('date_check', 'The {field} field contain invalid date');

		$test_date_array = explode('/', $val);
		if (isset($test_date_array) && count($test_date_array) == 2) {
			if (checkdate($test_date_array[0], intval(1), $test_date_array[1])) {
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

	public function check_basic_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_basic_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_basic_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_basic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_basic_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_basic_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_basic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_basic_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_hra_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_hra_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_hra_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('scls_hra_value_1', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('scls_hra_value_1', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_hra_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_hra_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_hra_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_lta_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_lta_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_lta_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_lta_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_lta_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_lta_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_lta_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_lta_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_conveyance_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_conveyance_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_conveyance_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_conveyance_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_conveyance_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_conveyance_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_conveyance_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_conveyance_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_medical_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_medical_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_medical_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_medical_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_medical_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_medical_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_medical_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_medical_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_special_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_special_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_special_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_special_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_special_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_special_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_special_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_special_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_professional_tax_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_professional_tax_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_professional_tax_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_professional_tax_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_professional_tax_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_professional_tax_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_professional_tax_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_professional_tax_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_provident_fund_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_provident_fund_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_provident_fund_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_provident_fund_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_provident_fund_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_provident_fund_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_provident_fund_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_provident_fund_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_esic_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_esic_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_basic_value_1 = $this->input->post("scls_esic_value_1", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_esic_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_basic_value_1 = $this->input->post("scls_esic_value_2", true);
				if (isset($scls_basic_value_1) && !is_null($scls_basic_value_1) && strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_basic_value_1) > 0 && floatval($scls_basic_value_1) <= 0) {
					$this->form_validation->set_message('check_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_esic_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_employer_esic_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_employer_esic_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_esic_employer_value_1 = $this->input->post("scls_esic_employer_value_1", true);
				if (isset($scls_esic_employer_value_1) && !is_null($scls_esic_employer_value_1) && strlen($scls_esic_employer_value_1) > 0 && floatval($scls_esic_employer_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_esic_employer_value_1) > 0 && floatval($scls_esic_employer_value_1) <= 0) {
					$this->form_validation->set_message('check_employer_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_employer_esic_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_esic_employer_value_2 = $this->input->post("scls_esic_employer_value_2", true);
				if (isset($scls_esic_employer_value_2) && !is_null($scls_esic_employer_value_2) && strlen($scls_esic_employer_value_2) > 0 && floatval($scls_esic_employer_value_2) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_esic_employer_value_2) > 0 && floatval($scls_esic_employer_value_2) <= 0) {
					$this->form_validation->set_message('check_employer_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_employer_esic_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function check_employee_esic_allowance($val) {
		$return_value = FALSE;
		$this->form_validation->set_message('check_employee_esic_allowance', 'The {field} field contain invalid value');

		if (isset($val) && !is_null($val)) {
			if (intval($val) === 1) {
				$scls_esic_employee_value_1 = $this->input->post("scls_esic_employee_value_1", true);
				if (isset($scls_esic_employee_value_1) && !is_null($scls_esic_employee_value_1) && strlen($scls_esic_employee_value_1) > 0 && floatval($scls_esic_employee_value_1) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_esic_employee_value_1) > 0 && floatval($scls_esic_employee_value_1) <= 0) {
					$this->form_validation->set_message('check_employee_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_employee_esic_allowance', 'The {field} field required');
				}
			}
			if (intval($val) === 2) {
				$scls_esic_employee_value_2 = $this->input->post("scls_esic_employee_value_2", true);
				if (isset($scls_esic_employee_value_2) && !is_null($scls_esic_employee_value_2) && strlen($scls_esic_employee_value_2) > 0 && floatval($scls_esic_employee_value_2) >= 0) {
					$return_value = TRUE;
				} else if (strlen($scls_esic_employee_value_2) > 0 && floatval($scls_esic_employee_value_2) <= 0) {
					$this->form_validation->set_message('check_employee_esic_allowance', 'The {field} field contain invalid value');
				} else {
					$this->form_validation->set_message('check_employee_esic_allowance', 'The {field} field required');
				}
			}
		}
		return $return_value;
	}

	public function post() {
		$cnt = $this->classes_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_4_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($_POST) & !empty($_POST)) {

				$validation_rules = array(
					array('field' => 'scls_basic_type', 'label' => 'basic allowance', 'rules' => 'trim|required|numeric|callback_check_basic_allowance'),
					array('field' => 'scls_basic_value_1', 'label' => 'basic allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_basic_value_2', 'label' => 'basic allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_hra_type', 'label' => 'HRA', 'rules' => 'trim|required|numeric|callback_check_hra_allowance'),
					array('field' => 'scls_hra_value_1', 'label' => 'HRA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_hra_value_2', 'label' => 'HRA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_lta_type', 'label' => 'LTA', 'rules' => 'trim|required|numeric|callback_check_lta_allowance'),
					array('field' => 'scls_lta_value_1', 'label' => 'LTA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_lta_value_2', 'label' => 'LTA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_conveyance_type', 'label' => 'conveyance allowance', 'rules' => 'trim|required|numeric|callback_check_conveyance_allowance'),
					array('field' => 'scls_conveyance_value_1', 'label' => 'conveyance allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_conveyance_value_2', 'label' => 'conveyance allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_medical_type', 'label' => 'medical allowance', 'rules' => 'trim|required|numeric|callback_check_medical_allowance'),
					array('field' => 'scls_medical_value_1', 'label' => 'medical allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_medical_value_2', 'label' => 'medical allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_special_type', 'label' => 'special allowance', 'rules' => 'trim|required|numeric|callback_check_special_allowance'),
					array('field' => 'scls_special_value_1', 'label' => 'special allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_special_value_2', 'label' => 'special allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_professional_tax_type', 'label' => 'professional tax', 'rules' => 'trim|required|numeric|callback_check_professional_tax_allowance'),
					array('field' => 'scls_professional_tax_value_1', 'label' => 'professional tax', 'rules' => 'trim|numeric'),
					array('field' => 'scls_professional_tax_value_2', 'label' => 'professional tax', 'rules' => 'trim|numeric'),
					array('field' => 'scls_provident_fund_type', 'label' => 'provident fund', 'rules' => 'trim|required|numeric|callback_check_provident_fund_allowance'),
					array('field' => 'scls_provident_fund_value_1', 'label' => 'provident fund', 'rules' => 'trim|numeric'),
					array('field' => 'scls_provident_fund_value_2', 'label' => 'provident fund', 'rules' => 'trim|numeric'),
					//array('field' => 'scls_esic_type', 'label' => 'ESIC', 'rules' => 'trim|required|numeric|callback_check_esic_allowance'),
					//array('field' => 'scls_esic_value_1', 'label' => 'ESIC', 'rules' => 'trim|numeric'),
					//array('field' => 'scls_esic_value_2', 'label' => 'ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employer_type', 'label' => 'Employer ESIC', 'rules' => 'trim|required|numeric|callback_check_employer_esic_allowance'),
					array('field' => 'scls_esic_employer_value_1', 'label' => 'Employer ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employer_value_2', 'label' => 'Employer ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employee_type', 'label' => 'Employee ESIC', 'rules' => 'trim|required|numeric|callback_check_employee_esic_allowance'),
					array('field' => 'scls_esic_employee_value_1', 'label' => 'Employee ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employee_value_2', 'label' => 'Employee ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_gross_limit', 'label' => 'Esic gross limit', 'rules' => 'trim|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->classes_m->post()) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->classes_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/classes/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->classes_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->classes_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_4_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$is_admin = $this->auth->is_admin();
			$this->load->library('form_validation');
			if (!$this->classes_m->is_exits($id)) {
				$this->auth->set_error_message("Request " . $this->classes_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->classes_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {

				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'scls_basic_type', 'label' => 'basic allowance', 'rules' => 'trim|required|numeric|callback_check_basic_allowance'),
					array('field' => 'scls_basic_value_1', 'label' => 'basic allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_basic_value_2', 'label' => 'basic allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_hra_type', 'label' => 'HRA', 'rules' => 'trim|required|numeric|callback_check_hra_allowance'),
					array('field' => 'scls_hra_value_1', 'label' => 'HRA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_hra_value_2', 'label' => 'HRA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_lta_type', 'label' => 'LTA', 'rules' => 'trim|required|numeric|callback_check_lta_allowance'),
					array('field' => 'scls_lta_value_1', 'label' => 'LTA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_lta_value_2', 'label' => 'LTA', 'rules' => 'trim|numeric'),
					array('field' => 'scls_conveyance_type', 'label' => 'conveyance allowance', 'rules' => 'trim|required|numeric|callback_check_conveyance_allowance'),
					array('field' => 'scls_conveyance_value_1', 'label' => 'conveyance allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_conveyance_value_2', 'label' => 'conveyance allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_medical_type', 'label' => 'medical allowance', 'rules' => 'trim|required|numeric|callback_check_medical_allowance'),
					array('field' => 'scls_medical_value_1', 'label' => 'medical allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_medical_value_2', 'label' => 'medical allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_special_type', 'label' => 'special allowance', 'rules' => 'trim|required|numeric|callback_check_special_allowance'),
					array('field' => 'scls_special_value_1', 'label' => 'special allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_special_value_2', 'label' => 'special allowance', 'rules' => 'trim|numeric'),
					array('field' => 'scls_professional_tax_type', 'label' => 'professional tax', 'rules' => 'trim|required|numeric|callback_check_professional_tax_allowance'),
					array('field' => 'scls_professional_tax_value_1', 'label' => 'professional tax', 'rules' => 'trim|numeric'),
					array('field' => 'scls_professional_tax_value_2', 'label' => 'professional tax', 'rules' => 'trim|numeric'),
					array('field' => 'scls_provident_fund_type', 'label' => 'provident fund', 'rules' => 'trim|required|numeric|callback_check_provident_fund_allowance'),
					array('field' => 'scls_provident_fund_value_1', 'label' => 'provident fund', 'rules' => 'trim|numeric'),
					array('field' => 'scls_provident_fund_value_2', 'label' => 'provident fund', 'rules' => 'trim|numeric'),
					// array('field' => 'scls_esic_type', 'label' => 'ESIC', 'rules' => 'trim|required|numeric|callback_check_esic_allowance'),
					// array('field' => 'scls_esic_value_1', 'label' => 'ESIC', 'rules' => 'trim|numeric'),
					// array('field' => 'scls_esic_value_2', 'label' => 'ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employer_type', 'label' => 'Employer ESIC', 'rules' => 'trim|required|numeric|callback_check_employer_esic_allowance'),
					array('field' => 'scls_esic_employer_value_1', 'label' => 'Employer ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employer_value_2', 'label' => 'Employer ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employee_type', 'label' => 'Employee ESIC', 'rules' => 'trim|required|numeric|callback_check_employee_esic_allowance'),
					array('field' => 'scls_esic_employee_value_1', 'label' => 'Employee ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_employee_value_2', 'label' => 'Employee ESIC', 'rules' => 'trim|numeric'),
					array('field' => 'scls_esic_gross_limit', 'label' => 'Esic gross limit', 'rules' => 'trim|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->classes_m->put($id)) {
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->classes_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Please Correct the form error");
					$is_register_error = true;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$tds_data = $this->classes_m->index($id);
		$output_data["update_data"] = $tds_data[0];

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
		$data['main_content'] = "salary_management/classes/post_put";
		$data['page_title'] = $child["full_title"] . " - " . $this->classes_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function delete($id = NULL) {
		$cnt = $this->classes_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_4_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				if ($this->classes_m->is_exits($id)) {
					if ($this->classes_m->delete($id)) {
						$message = ucfirst($this->classes_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->classes_m->cnt["short_title"] . " assigned to employee";
					}
				} else {
					$message = "Request " . $this->classes_m->cnt["short_title"] . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {

				if ($this->classes_m->is_exits($id)) {
					if ($this->classes_m->delete($id)) {
						$message = ucfirst($this->classes_m->cnt["short_title"]) . " has been removed";
						$is_success = TRUE;
						$this->auth->set_status_message($message);
					} else {
						$message = "Error into removeing" . $this->classes_m->cnt["short_title"];
						$this->auth->set_error_message($message);
					}
				} else {
					$message = "Request " . $this->classes_m->cnt["short_title"] . " has been not found";
					$this->auth->set_error_message($message);
				}

				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->classes_m->cnt["url"]);
			} else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}
	}

	public function get_classes_user($id = NULL) {
		$message = NULL;
		$is_success = FALSE;
		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');

			$modal_data = $this->classes_m->get_classes_user($id);
			if (isset($modal_data) && !empty($modal_data) && count($modal_data) > 0) {
				$return_data = $modal_data;
				$is_success = TRUE;
			} else {
				$message = "User accounts has been not found";
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function update_classes_user() {
		$cnt = $this->classes_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_4_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$return_data = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$validation_rules = array(
					array('field' => 'uacc_id[]', 'label' => 'User account', 'rules' => 'trim|required|numeric'),
					array('field' => 'scls_id', 'label' => 'Class identity', 'rules' => 'trim|required|numeric'),
				);
				$this->form_validation->set_rules($validation_rules);
				if ($this->form_validation->run() === true) {
					if ($this->classes_m->update_classes_user()) {
						$is_success = TRUE;
					}
					$message = get_msg();
				} else {
					$this->auth->set_error_message(validation_errors(" ", " "));
					$message = get_msg();
				}
			} else {
				$message = $this->config->item("access_right_msg");
			}

			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}
