<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
 
class Can_email extends My_CI_controller {
 
        /**
         * load list modal, library and helpers
         */
         function __Construct(){
           parent::__Construct();
           $this->load->helper(array('form', 'url'));
           $this->load->model("candidate/candidate_m");
           $this->load->library('mylibrary');
         }
          
        /**
         *  @desc : Function to perform multiple task in background
         *  @param :void
         *  @return : void
         */
         public  function index(){
 
               $url = base_url()."candidate/can_email/sendmail";
               $param = array('email' => "success" );
               $this->mylibrary->do_in_background($url, $param);
             
        }
         
        /**
         *  @desc : Function to send mail 
         *  @param :void
         *  @return : void
         */
        public function sendmail(){
 
            $this->load->library('email');
            $can_email_get =  $this->candidate_m->cron_candidate_send_email();
              if($can_email_get){
                foreach ($can_email_get as $key => $cron_data) {
                  $cron_email_send_id = $cron_data['can_email_send_id'];
                  $email_data["to"] = $cron_data['cand_email'];
                  $email_data["subject"] = $cron_data['emat_email_subject'];
                  $email_data["message"] = $cron_data['emat_email_message'];

                  if (send_email_dynamic($email_data)) {
                    $this->candidate_m->cron_candidate_delete_email($cron_email_send_id);
                  }
                }
              }
        }

}