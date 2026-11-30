<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pms_dashboard_m extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_user = $this->load->get_var("current_user");
        $this->user_session = $this->session->userdata($this->config->item('session_name'));
        $this->cnt_settings = get_site_menu();
        $this->cnt_key = "cnt_17_2";
        $this->cnt = $this->cnt_settings["cnt_17"]["child"];
        $this->message = NULL;
    }

}