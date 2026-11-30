<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
 
class Password_email extends My_CI_controller {
 
        /**
         * load list modal, library and helpers
         */
         function __Construct(){
           parent::__Construct();
           $this->load->helper(array('form', 'url'));
           $this->load->model("password/create_m");
           $this->load->library('mylibrary');
         }
          
        /**
         *  @desc : Function to perform multiple task in background
         *  @param :void
         *  @return : void
         */
         public  function index(){
               $url = base_url()."password/password_email/sendmail";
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
            $this->load->library('parser');

            $user_email_get =  $this->create_m->get_password_email_data();
              if($user_email_get){
                foreach ($user_email_get as $key => $receive_data) {
                  $send_email_id = $receive_data['id'];
                  $password_id = $receive_data['password_id'];
                  $group_id = $receive_data['is_group_id'];
                  $share_data['group_name'] = ucfirst($receive_data['group_name']);
                  $share_data['password_name'] = $receive_data['password_name'];
                  $share_data['password_user_name'] = $receive_data['password_user_name'];
                  $share_data['url'] = $receive_data['url'];
                  $share_data['description'] = $receive_data['description'];
                  $share_data['from_first_name'] = ucfirst($receive_data['from_first_name']);
                  $share_data['from_last_name'] = ucfirst($receive_data['from_last_name']);
                  $share_data['from_user_email'] = $receive_data['from_user_email'];
                  $share_data['to_first_name'] = ucfirst($receive_data['to_first_name']);
                  $share_data['to_last_name'] = ucfirst($receive_data['to_last_name']);
                  $share_data['to_user_email'] = $receive_data['to_user_email'];
                  $temp = strtotime($receive_data["created_date"]);
                  $share_data["date_time"] = date("d M,Y h:i A", $temp);

                  if(!empty($group_id) && !empty($password_id)){
                    $share_data['shared_with'] = "<b>".ucfirst($receive_data['group_name'])."</b> group";
                  }elseif(empty($group_id) && !empty($password_id)){
                    $share_data['shared_with'] = "you";
                  }

                  $email_data["to"] = array($receive_data['to_user_email']);
                  $email_data["subject"] = $this->parser->parse_string($receive_data["emat_email_subject"], $share_data, TRUE);
			          	$email_message_string = $this->parser->parse_string($receive_data["emat_email_message"], $share_data, TRUE);
				          $email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

                    if (send_email_dynamic($email_data)) {
                      $this->create_m->send_email_delete($send_email_id);
                    } 
                }
              }
        }

}