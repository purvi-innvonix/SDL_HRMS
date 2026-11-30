<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Seminar extends CI_controller {

    public function __construct(){
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->model("seminar/seminar_m");
    }

    public function index() {
        if($this->seminar_m->seminar_status()){
            if (isset($_POST) & !empty($_POST)) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
                if (isset($_POST["register"])) {
					$validation_rules = array(
						array('field' => 'firstName', 'label' => 'First Name', 'rules' => 'trim|required'),
						array('field' => 'lastName', 'label' => 'Last Name', 'rules' => 'trim|required'),
						array('field' => 'email', 'label' => 'E-mail', 'rules' => 'trim|required|valid_email'),
						array('field' => 'contactno', 'label' => 'Contact Number', 'rules' => 'trim|required|numeric|min_length[8]|max_length[10]'),
						array('field' => 'gender', 'label' => 'Gender', 'rules' => 'trim|required'),
						array('field' => 'canda_apply_for', 'label' => 'Interested For', 'rules' => 'trim|required|numeric'),
						array('field' => 'exp_year', 'label' => 'Experience Year', 'rules' => 'trim|required'),
						array('field' => 'exp_month', 'label' => 'Experience Month', 'rules' => 'trim|required'),
                    );
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->seminar_m->post()) {
                            $this->auth->set_status_message("Information has been saved.");
                            return $this->load->view('seminar/thank_you');
							//redirect(base_url() . "powerups-seminar/thanks");
						}
					} else {
                        $this->auth->set_error_message("Please Correct the form error");
                    }
                }
			}
            $this->load->view('seminar/user_register');
        }else{
            $this->load->view('seminar/thank_you_demo');
        }
    }

    public function thank_you() {
            $this->load->view('seminar/thank_you_demo');
    }

}


?>