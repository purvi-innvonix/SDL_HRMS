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

        $email_key = $this->config->item('monthly_hr_reminder_email_key');
        $email_template = $this->email_temp_m->index(NULL, $email_key); 
        $email_template = $email_template[0]; // get the first template from the array
        
        //Define dynamic variables
        $prevMonthData = new DateTime('first day of last month');

        $prev_month = $prevMonthData->format('F'); 
        $current_month = date('F'); 
        $prev_month_year  = $prevMonthData->format('Y');
        $current_year = date('Y'); 
        $final_date     = date('jS', strtotime(date('Y-m-05'))); // e.g., 5th
        $dayOf_final_date = date("l", strtotime(date("Y-m") . "-05"));
       
        $parser_vars = array(
            'current_month' => $current_month,
            'prev_month'=> $prev_month,
            'prev_month_year'  => $prev_month_year,
            'final_date'     => $final_date,        
            'dayOf_final_date' => $dayOf_final_date,
            'current_year'  => $current_year,
        );

        $email_data["to"] = $this->config->item('reminder_email_to');
        $email_data["subject"] = $this->parser->parse_string($email_template["emat_email_subject"], $parser_vars, TRUE);
        $email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $parser_vars, TRUE);
        $email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

        $email_data["email_type"] = $email_template["emat_email_type"]; // optional tracking if needed

        if (send_email_dynamic($email_data)) {
            log_message('info', "Email sent successfully to : " . $email_data['to']);
        } else {
            log_message('error', 'Email sending failed to : ' . $email_data['to']);
        }
    }
}