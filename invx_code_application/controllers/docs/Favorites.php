<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Favorites extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
        $this->load->helper('documents');
        $this->load->model("docs/create_m");
		$this->load->model("docs/favorites_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		$this->pro_docs_folder_name = $s3_config['pro_docs_folder_name'];
		if (!($this->auth->is_privileged($this->favorites_m->cnt["privilege_key"], $this->favorites_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    //Favourite listing page
	public function index(){
		$cnt = $this->favorites_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_2_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$is_success = FALSE;
		$message = $pro_id = $project_name = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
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

		$data['page_type'] = "fav_page";
		$data['current_user_data'] = $this->create_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/index";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords("Favorites");
		$data['project_name'] = ucwords($project_name);
		$this->load->view('templates/template', $data);
	}
    
}