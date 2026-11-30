<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Resource_management extends My_CI_controller{
    public function __construct() {
		parent::__construct();

		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}

		$this->load->model("resource_management_m");
        $this->load->model("skill_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		if (!($this->auth->is_privileged($this->resource_management_m->cnt["privilege_key"], $this->resource_management_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


    public function index() {
		$output_data = array();
		$cnt = $this->resource_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_29_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
        $output_data['allUserData'] = $this->skill_m->getAllUsers();

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "resource_management/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->resource_management_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}


	public function get_user_images(){
		$output_data = array();
		$cnt = $this->resource_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_29_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$list = $data = array();
		$list = $this->resource_management_m->getImageApiUser();
				
		foreach ($list as $value) {		
			$row = array();
			$id = $value->id;
			$imagePath = $value->path;

			$created_date_ts = strtotime($value->created_date);
			$createdDate = date("j M, Y", $created_date_ts);

			$getAwsImagePath = $cnt["url"]."get_aws_file/".$imagePath;

			$imageLink = "<img height='100px' width='100px' src='". $getAwsImagePath."' alt='Your Image'> <a href='".$getAwsImagePath."' target='_blank' title='View Image' class='image-view-icon'> <i class='icon-eye font-offer-lg theme-color'></i></a>";

			// $imageLink = "<a href='".$getAwsImagePath."' target='_blank' title='View Image'> <i class=' icon-image5 font-offer-lg theme-color'></i> $imagePath</a>";

			$row[] = $imageLink;
			$row[] = ucfirst($value->first_name)." ".ucfirst($value->last_name);
			$row[] = $createdDate;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->resource_management_m->count_filtered_resource_image(),
			"recordsFiltered" => $this->resource_management_m->count_filtered_resource_image(),
			"data" => $data,
		);
		echo json_encode($output);
	}

	/**
	*get resource image file from s3 bucket by passing name 
	*/
	//Open Aws file
	function get_aws_file($path){
		$cnt = $this->resource_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_29_1";
		$child = $cnt_child[$cnt_key];

		if(isset($_SERVER['HTTP_REFERER'])){
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if($path){
					$s3Folder = 'resource_management/';
					$s3File = $s3Folder.$path;
					$object = $this->s3_upload->get_file($s3File);
					header('Content-Type: */*');
					echo $object->body;exit;
				}else{
					$this->auth->set_error_message("Folder Not allow to view");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url()."resource_management/");
				}
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."resource_management/");
			}
			
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}


}