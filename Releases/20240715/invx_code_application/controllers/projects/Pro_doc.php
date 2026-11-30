<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Pro_doc extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->helper('documents');
		//$this->load->model("docs/pro_doc_m");
        $this->load->model("projects/pro_doc_m");
		//$this->load->model("docs/other_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$this->document_path = 'documents/';
		$this->pro_doc_path = 'project-documents/';
		$this->other_doc_path = 'ndocs/';
		$this->is_view = intval(2);
		$this->is_edit = intval(3);
		$this->is_insert = intval(4);
		$this->canViewArray = array($this->is_view, $this->is_insert, $this->is_edit);
		$this->canInsertArray = array($this->is_insert, $this->is_edit);
		$this->canEditArray = array($this->is_edit);
		$this->pro_docs_folder_name = 'project-documents/';
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		$this->pro_docs_folder_name = $s3_config['pro_docs_folder_name'];
		if (!($this->auth->is_privileged($this->pro_doc_m->cnt["privilege_key"], $this->pro_doc_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Documents Listing Page
	public function index() {
		$cnt = $this->pro_doc_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
            if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$output_data["pro_id"] = $get_para['pro_id'];
			}
			$output_data["docs_data"] = $this->pro_doc_m->index($output_data["pro_id"]);
            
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

		$data['current_user_data'] = $this->pro_doc_m->current_user;
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/all_doc";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords($this->pro_doc_m->cnt["short_title"]);
		//$this->load->view('templates/template', $data);
        $this->load->view('project/all_doc', $data);

        /* $output_data = array();
		$cnt = $this->pro_doc_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$edit = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if(isset($_POST['pro_para'])){
				$get_para = $_POST['pro_para'];
				$pro_id = $get_para['pro_id'];
			}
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

        $output_data['project_id'] = $pro_id;
		$output_data['edit'] = $edit;
        $data['output_data'] = $output_data;
		$this->load->view('project/pro_load', $output_data); */

	}

	//Data display using data table
	public function filter_data() {
		$cnt = $this->pro_doc_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$cnt_url = $cnt["url"];
		$reports_base_url = base_url()."docs/create";
		$list = $this->pro_doc_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {
			$no++;
			$row = array();
			$pro_id = $project_auto_id = $project_name = $get_pro_slug = $project_slug = $project_created_by = $project_created_date = $project_update_date = $pro_folder_url = $fav_status = $fav_star = NULL;
			$current_user = $this->pro_doc_m->current_user["uacc_id"];
			$pro_id = $value->project_id;
			$project_auto_id = $value->project_auto_id;
			$project_name = $value->project_name;
			$get_pro_slug = $value->slug;
			$fav_status = $value->fav_status;
			if($get_pro_slug){
				$project_slug = rtrim($get_pro_slug, '/') . '/';
			}else{
				$project_slug = preg_replace('/\s+/', '-', $project_name);
				$project_slug = strtolower($project_slug)."/";
			}
			if($fav_status == intval(1)){
				$fav_star ="<i class='icon-star-full2 fave-select-pass' data-id='".$pro_id."'>";
			}else{
				$fav_star = "<i class='icon-star-empty3 fave-select-pass' data-id='".$pro_id."'>";
			}

			$project_created_by = $value->created_by_username;
			$created_date_ts = strtotime($value->project_created_date);
			$project_created_date = date("d M, Y", $created_date_ts);
			$project_update_date = $value->project_update_date;
			$prepand_slug = $this->document_path.$this->pro_doc_path;
			$pro_folder_url = $reports_base_url."all_doc/".$pro_id."?slug=".$prepand_slug.$project_slug;

			if($project_auto_id){
				$auto_show = "<a class='doc-all-content-page text-blue' href='".$pro_folder_url."'>".$project_auto_id."</a>";
			}else{
				$auto_show = "<a class='doc-all-content-page text-blue' href='".$pro_folder_url."'>INVX-PRJ-".sprintf('%05u', $pro_id)."</a>";
			}

			$row[] = $fav_star;
			$row[] = $auto_show;
			//$row[] = "<a class='main-docs-click text-blue' href='".$pro_folder_url."'>INVX-PRJ-".$pro_id."</a>";
			$row[] = $project_name;
			$row[] = $project_created_by;
			$row[] = $project_created_date;
			$row[] = $project_update_date;
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->pro_doc_m->count_all(),
			"recordsFiltered" => $this->pro_doc_m->count_filtered(),
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	//Document display folder,sub folder and files
	public function all_doc($pro_id=NULL){
		$cnt = $this->pro_doc_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->pro_doc_m->current_user['uacc_id'];
		$message = NULL;
		$project_name = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$project_data = $this->pro_doc_m->get_project_data($pro_id);
			if($project_data){
				$project_name = $project_data->project_name;
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		//Check valid project id, project permission, valid url for document path
		if(is_numeric($pro_id) && !empty($pro_id) && is_exists_project($pro_id)){
			if( (is_project_permission($pro_id) && is_project_share_permission($pro_id)) || $is_admin){
				$get_slug = $_GET['slug'];
				$get_slug = rtrim($get_slug, '/') . '/';
				if(isset($get_slug) && !empty($get_slug)){
					$remove_last_slash = rtrim($get_slug, '/');
					$exp_slug = explode("/",$remove_last_slash);
					if(count($exp_slug) > 3){
						$full_path = rtrim($get_slug, '/') . '/';
						$specific_slug = end($exp_slug);
						$path_response = isExistsDocUseSlug($full_path, $specific_slug, $pro_id);
						if($path_response){
							//check is file permission
							if(!$is_admin && !is_file_sharing_permission($full_path, $specific_slug, $current_user_id)){
								$this->auth->set_error_message($this->config->item("access_right_msg"));
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect(base_url()."docs/create/");
							}
						}else{
							$this->auth->set_error_message("Invalid url");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}else{
						$get_project_data = $this->pro_doc_m->get_project_data($pro_id);
						$project_name = $get_project_data->project_name;
						$project_slug = preg_replace('/\s+/', '-', $project_name);
						$project_slug = strtolower($project_slug);
						$project_slug = rtrim($project_slug, '/') . '/';
						$page_url_slug = $this->document_path.$this->pro_doc_path.$project_slug;
						if($page_url_slug != $get_slug){
							$this->auth->set_error_message("Invalid url");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect(base_url()."docs/create/");
						}
					}
				}else{
					$this->auth->set_error_message("Invalid url");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect(base_url()."docs/create/");
				}
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."docs/create/");
			}
		}else{
			$this->auth->set_error_message("Project id is invalid");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."docs/create/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['page_type'] = "doc_page";
		$data['current_user_data'] = $this->pro_doc_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "project/all_doc";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords($this->pro_doc_m->cnt["short_title"]);
		$data['project_name'] = ucwords($project_name);
		$data['is_permission'] = get_path_permission($full_path, $current_user_id, $pro_id);
		//$this->load->view('templates/template', $data);
		$this->load->view('project/all_doc');
		
	}

	//Document display folder,sub folder and files
	public function page_filter_data() {
		$output = array();
		$is_view = $this->is_view;
		$is_edit = $this->is_edit;
		$is_insert = $this->is_insert;

		//Document page delete permission
		$cnt = $this->pro_doc_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_1_1";
		$child = $cnt_child[$cnt_key];
		$doc_edit = $cnt_child["cnt_26_1_3"];
		$doc_delete = $cnt_child["cnt_26_1_4"];

		//favorites page permission
		$cnt2 = $this->favorites_m->cnt;
		$cnt_child2 = $cnt2["childs"];
		$cnt_key2 = "cnt_26_2_1";
		$child2 = $cnt_child2[$cnt_key2];
		$favo_doc_edit = $cnt_child2["cnt_26_2_3"];
		$favo_doc_delete = $cnt_child2["cnt_26_2_4"];

		//Other page delete permission
		$cnt3 = $this->other_m->cnt;
		$cnt_child3 = $cnt3["childs"];
		$cnt_key3 = "cnt_26_3_1";
		$child3 = $cnt_child3[$cnt_key3];
		$other_doc_edit = $cnt_child3["cnt_26_3_3"];
		$other_doc_delete = $cnt_child3["cnt_26_3_4"];

		$is_admin = $this->auth->is_admin();
		$current_user = $this->pro_doc_m->current_user['uacc_id'];
		$page_type = trim($_POST['page_type']);

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		$cnt_url = base_url()."docs/create/";
		$list = $this->pro_doc_m->get_datatables_docs();
		
		$data = array();
		$no = $_POST['start'];

		if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
			foreach ($list as $value) {
				$no++;
				$row = array();
				$doc_id = $doc_type = $doc_field = $uacc_id = $pro_id = $doc_name = $doc_path = $doc_slug = $project_created_by = $doc_created_date = $doc_update_date = $pro_folder_url = $download_str = $doc_download_url = $edit_str = $share_str = $delete_str = $view_str = $doc_delete_url = $favourite = $fav_star = $fav_status = $fav_uacc_id = $other_doc = $share_id = $doc_permission = NULL;

				$doc_id = $value->id;
				$doc_type = $value->type;
				$other_doc = $value->other_doc;
				$uacc_id = $value->uacc_id;
				$pro_id = $value->pro_id;
				$doc_name = $value->name;
				$doc_path = $value->path;
				$doc_slug = $value->slug;
				$fav_status = $value->fav_status;
				$fav_uacc_id = $value->fav_uacc_id;
				$share_id = $value->share_id;
				$doc_permission = intval($value->doc_permission);
				$doc_created_by = $value->created_by_username;
				$created_date_ts = strtotime($value->created_date);
				$doc_created_date = date("d-M-Y", $created_date_ts);
				$doc_update_date = $value->updated_date;
				$pro_folder_url = $cnt_url."all/".$doc_id."/";
				$pro_main_url =  $cnt_url."all/".$pro_id."?slug=".$doc_path.$doc_slug."/";
				$doc_download_url = $cnt_url."get_aws_file/".$doc_id;
				$doc_view_url = $cnt_url."aws_file/".$doc_id;

				//On favorite page if user don't have other page permission then not allow to show data if user before add into favourites it
				if($page_type == "fav_page"){
					if($other_doc && !$this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])){
						continue;
					}
				}
				
				if($other_doc){
					$pro_main_url =  $cnt_url."ndocs?slug=".$doc_path.$doc_slug."/";
				}else{
					$pro_main_url =  $cnt_url."all/".$pro_id."?slug=".$doc_path.$doc_slug."/";
				}

				if($doc_type == intval(0)){
					$doc_field = "<a href='".$pro_main_url."' data-id= '".$doc_id."' title='".$doc_name."' class='main-docs-click text-blue doc-title-display' ><i class='icon-folder4' style='padding-right:5px;'></i> ".$doc_name."</a>";

					if ($is_admin || in_array($doc_permission, $this->canEditArray)){
						$edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-doc-listing' data-id= '".$doc_id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color' style='padding-right: 3px;'></i></a></li>";
					}

				}else{
					$doc_field = "<label class='text-blue' style='margin-bottom: 0px;' title='".$doc_name."'><i class='icon-file-text2' style='padding-right:5px;'></i>".$doc_name."</label>";
					
					if ($is_admin || in_array($doc_permission, $this->canViewArray)){
						$download_str = "<li><a download title='Download'  data-id= '".$doc_id."'  data-popup='tooltip'  href='".$doc_download_url."'><i class='icon-download4 theme-color' style='padding-right: 3px;'></i></a></li>";
					}

					if ($is_admin || in_array($doc_permission, $this->canViewArray)){
						$view_str = "<li><a title='View' target='_blank' data-id= '".$doc_id."'  data-popup='tooltip'  href='".$doc_view_url."'><i class='icon-eye theme-color' style='padding-right: 3px;'></i></a></li>";
					}
				}
				
				if($is_admin){
					$share_str = "<li><a title='Share' data-title='".$doc_name."' data-id= '".$doc_id."'  data-popup='tooltip' class='share-docs-list' href='javascript:void(0);'><i class='icon-share3 theme-color' style='padding-right: 3px;'></i></a></li>";
				}

				if($is_admin || $uacc_id == $current_user){
					$delete_str = "<li><a data-id= '".$doc_id."' data-type= '".$doc_type."' data-toggle='modal' data-target='#docs_delete_modal' title='Delete' data-popup='tooltip' class='docslist_delete_btn text-danger' ><i class='icon-bin'></i></a></li>";
				}

				$row[] = "<input type='checkbox' class='case' name='case' value='".$doc_id."' />";
				$row[] = $doc_field;
				$row[] = $doc_created_by;
				$row[] = $doc_created_date;
				$row[] = "<ul class='icons-list'>" .$view_str . $download_str . $share_str . $delete_str . "</ul>";
				$row[] = $doc_type;
				$data[] = $row;
			}
			$output = array(
				"draw" => $_POST['draw'],
				"recordsTotal" => $this->pro_doc_m->count_all_docs(),
				"recordsFiltered" => $this->pro_doc_m->count_filtered_docs(),
				"data" => $data,
			);
		}	
			//output to json format
			echo json_encode($output);
	}

}
