<?php
// Created By: Shrungi Sangani
// Date: 01/12/2022

defined('BASEPATH') OR exit('No direct script access allowed');

class Upload_image extends CI_controller {
	public function __construct() {
		parent::__construct();
	}

    public function index(){
        # code...
    }

    public function upload_images() {
        $this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
        $this->load->helper('helper1_helper');
        $userExits = array();
        $uuid =  NULL;        
        $uuid = $_POST['uuid']; //get UUID to post request
        $photoPath = NULL;

        if(isset($uuid) && !empty($uuid)){
            $userExits = get_user_active_list(NULL, $uuid);
        }else{
            $message = 'Please Enter UUID.';
            return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                'message' => $message,
                'is_success' => FALSE,
            )));
        }

        if(isset($userExits) && !empty($userExits)){
            $uaccId = $userExits[0]['uacc_id'];
            if (!empty($_FILES['photo']['name'])) {
                $finfo = @finfo_open(FILEINFO_MIME);
                $mime = @finfo_file($finfo, $_FILES["photo"]['tmp_name']);
                $wordJpeg = "image/jpeg";
                $wordPng = "image/png";
                $wordWebp = "image/webp";
                $wordGif = "image/gif";
                $mystring = $mime;

                // Check Image Type is valid or not 
                if((strpos($mystring, $wordPng) !== false) || (strpos($mystring, $wordJpeg) !== false) || (strpos($mystring, $wordWebp) !== false) || (strpos($mystring, $wordGif) !== false)){
                    $upload = FALSE;
                    $dir = dirname($_FILES["photo"]["tmp_name"]);
                    $destination = $dir . DIRECTORY_SEPARATOR . $_FILES["photo"]["name"];
                    rename($_FILES["photo"]["tmp_name"], $destination);
                    $file = pathinfo($destination);
                    $s3_file = $file['filename'].'.'.strtolower($file['extension']);
                    $s3_file = str_replace(' ', '', $s3_file);            
                    $s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
                    $s3_file = str_replace(' ', '', $s3_file);
                    $s3_file = trim(strtolower(str_replace(' ', '', $s3_file)));

                    $loc_path = 'resource_management/'; //Upload image to resource_management folder
                    $s3_file_path = $loc_path.$s3_file;
                    $s3_file_path = trim(strtolower(str_replace(' ', '', $s3_file_path)));

                    $upload = $this->s3_upload->upload_docs_file($destination, $s3_file_path); //Uploading file in S3 Bucket
                    
                    if($upload == TRUE){
                        //Insert Value in table
                        try {
                            $this->db->trans_begin();
                            $image_data_insert = array(
                                'uuid' => $uuid,
                                'path' => $s3_file,
                                'uacc_id' => $uaccId,
                                'created_date' => date("Y-m-d H:i:s"),
                                'updated_date' => date("Y-m-d H:i:s"),
                                'is_delete' => FALSE,
                            );

                            $this->db->insert("resource_management_master", $image_data_insert); //Insert data to resource_management_master table

                            if ($this->db->trans_status() === FALSE) {
                                $this->db->trans_rollback();
                                $message = "Error into inserting data";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(400)
                                ->set_output(json_encode(array(
                                    'message' => $message,
                                    'is_success'=> FALSE,
                                )));
                            } else {
                                $this->db->trans_commit();
                                $message = "Image uploaded successfully";
                                return $this->output
                                ->set_content_type('application/json')
                                ->set_status_header(200)
                                ->set_output(json_encode(array(
                                    'message' => $message,
                                    'is_success' => TRUE,
                                    'uuid' =>$uuid,
                                )));
                            }
                        }catch (Exception $e) {
                            $this->db->trans_rollback();
                        }                        
                    }else{
                        $message = 'Uploaded image not valid, please check your image size and type.';
                        return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                            'message' => $message,
                            'is_success' => FALSE,
                        )));
                    }
                } else{
                    $message = 'Uploaded image not valid, please check your image size and type.';
                    return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                        'message' => $message,
                        'is_success' => FALSE,
                    )));
                }
            }else{
                $message = 'Photo Field is required.';
                return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                    'message' => $message,
                    'is_success' => FALSE,
                )));
            }
        }else{
            $message = 'Please Enter valid UUID, entered UUID not exits.';
            return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(array(
                'message' => $message,
                'is_success' => FALSE,
            )));
        }
    }
}

?>