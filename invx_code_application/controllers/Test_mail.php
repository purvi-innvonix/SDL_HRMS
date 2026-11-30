<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Test_mail extends CI_Controller {
 
        /**
         * load list modal, library and helpers
         */
         function __Construct(){
           parent::__Construct();
           $this->load->database();
           $this->load->helper(array('form', 'url'));
           //$this->load->model('test_model');
           $this->load->library('asynclibrary');
         }
          
        /**
         *  @desc : Function to perform multiple task in background
         *  @param :void
         *  @return : void
         */
         public  function index(){

                    /*$this->load->library('email');
                    $config['protocol']    = 'smtp';
                    $config['smtp_host']    = 'ssl://smtp.gmail.com';
                    $config['smtp_port']    = '465';
                    $config['smtp_timeout'] = '7';
                    $config['smtp_user']    = 'innvonix2016@gmail.com';
                    $config['smtp_pass']    = 'uxuxzcptvhqavbrn';
                    $config['charset']    = 'utf-8';
                    $config['newline']    = "\r\n";
                    $config['mailtype'] = 'text'; // or html
                    $config['validation'] = TRUE; // bool whether to validate email or not      

                    $this->email->initialize($config);

                    $this->email->from('yashpal.modi@innvonix.com', 'Chetan Kukadiya');
                    $this->email->to('yashpal.modi@innvonix.com'); 
                    $this->email->subject('Email');
                    $this->email->message('The email class.');  

                    if($this->email->send()){
                      echo "Email send success";
                    }else{
                      echo $this->email->print_debugger();
                    }*/

               $url = base_url()."test/sendmail";
               //$url1 = base_url()."test/insert";
             
               $param = array('email' => "yashpal@yopmail.com" );
               /*$param1 = array('name' => "Yashpal",
                               'email' => "yashpal@yopmail.com" );*/
 
               $this->asynclibrary->do_in_background($url, $param);
              // $this->asynclibrary->do_in_background($urls, $param1);
             
        }
         
        /**
         *  @desc : Function to send mail
         *  @param :void
         *  @return : void
         */
        public function sendmail(){

            $this->load->library('email');
            $config['protocol']    = 'smtp';
            $config['smtp_host']    = 'ssl://smtp.gmail.com';
            $config['smtp_port']    = '465';
            $config['smtp_timeout'] = '7';
            $config['smtp_user']    = 'innvonix2016@gmail.com';
            $config['smtp_pass']    = 'uxuxzcptvhqavbrn';
            $config['charset']    = 'utf-8';
            $config['newline']    = "\r\n";
            $config['mailtype'] = 'text'; // or html
            $config['validation'] = TRUE; // bool whether to validate email or not      

            $this->email->initialize($config);

            $this->email->from('yashpal.modi@innvonix.com', 'Chetan Kukadiya');
            $this->email->to('yashpal.modi@innvonix.com'); 
            $this->email->subject('Email');
            $this->email->message('The email class.');  

            if($this->email->send()){
              echo "Email send success";
            }else{
              echo $this->email->print_debugger();
            }
        }
         
         /**
         *  @desc : Function to call insert() method
         *  of test_model to insert data in database
         *  @param :void
         *  @return : void
         */
       public function insert(){
 
           $email = $this->input->post('email');
           $name = $this->input->post('name');
           $this->test_model->insert($email, $name);
      }
}