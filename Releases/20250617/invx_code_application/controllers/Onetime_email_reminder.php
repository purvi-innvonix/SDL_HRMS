<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Onetime_email_reminder extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("administrative/Email_temp_m");
        $this->load->helper("email_helper");
        $this->load->library('parser');
    }

   
    public function send_monthly_email() {

        if (date('j') != '1') {
            log_message('info', 'Cron skipped: Today is not the 1st date of the month.');
            return;
        }

        $email_key = $this->config->item('onetime_reminder_email')['onetime_reminder'];
        $email_template = $this->email_temp_m->index(NULL, $email_key)[0]; // fetch the first template

        //Define dynamic variables
        $current_month = date('F'); // e.g., June
        $current_year  = date('Y'); // e.g., 2025
        $final_date     = date('jS', strtotime(date('Y-m-05'))); // e.g., 5th
        $dayOf_final_date = date("l", strtotime(date("Y-m") . "-05"));


        $parser_vars = array(
            'current_month' => $current_month,
            'current_year'  => $current_year,
            'final_date'     => $final_date,        
            'dayOf_final_date' => $dayOf_final_date
        );

        $email_data["to"] = $this->config->item('reminder_email_to');
        $email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $parser_vars, TRUE);
        $email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $parser_vars, TRUE);
        $email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

        $email_data["email_type"] = $email_template["emat_email_type"]; // optional tracking if needed

        if (send_email_dynamic($email_data)) {
            log_message('info', "Email sent successfully to " . $email_data['to']);
        } else {
            log_message('error', 'Email sending failed to: ' . $email_data['to']);
        }
    }
}