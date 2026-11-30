<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Ndocs extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {
		} else {
			redirect(base_url());
		}
        $this->load->helper('documents');
        $this->load->model("docs/create_m");
		$this->load->model("docs/other_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$this->document_path = 'documents/';
		$this->pro_doc_path = 'project-documents/';
		$this->other_doc_path = 'ndocs/';
		$s3_config = $this->config->item('s3');
		
		if (!($this->auth->is_privileged($this->other_m->cnt["privilege_key"], $this->other_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    	public function index(){
			
        $cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = $pro_id = $project_name = $specific_slug = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$get_slug = $this->input->get('slug');
		if(isset($get_slug) && !empty($get_slug)){
			$other_slug = rtrim($get_slug, '/') . '/';
			$get_specific_slug = rtrim($other_slug, '/');
			$exp_slug = explode("/",$get_specific_slug);
			$specific_slug = end($exp_slug);
		}else{
			$other_slug = $this->document_path.$this->other_doc_path;
		}
		
		// if(isExistsDocUseSlug($other_slug, $specific_slug, NULL, $is_other_documents=TRUE)){
		// 	//check is file permission
		// 	// echo "<pre>";
		// 	// print_r($other_slug);
		// 	// print_r($specific_slug);
		// 	// print_r($current_user_id);
		// 	// die;
		// 	if(!$is_admin && !is_file_sharing_permission($other_slug, $specific_slug, $current_user_id)){
		// 		$this->auth->set_error_message($this->config->item("access_right_msg"));
		// 		$this->session->set_flashdata($this->auth->get_messages_array());
		// 		redirect(base_url()."docs/ndocs/");
		// 		exit;
		// 	}
		// }

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['page_type'] = "other_page";
		$data['current_user_data'] = $this->create_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/all";
		$data['page_title'] = "Documents";
		$data['other_page_url'] = $this->document_path.$this->other_doc_path;
		$data['sub_page_title'] = ucwords("NDocs");
		$data['project_name'] = ucwords($project_name);
		$data['is_permission'] = get_path_permission($other_slug, $current_user_id, NULL, TRUE);
		
		$this->load->view('templates/template', $data);
	}

	/*public function other(){
		$cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_1";
		$child = $cnt_child[$cnt_key];
		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->create_m->current_user['uacc_id'];
		$message = NULL;
		$project_name = $specific_slug = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$project_data = $this->create_m->get_project_data($pro_id);
			if($project_data){
				$project_name = $project_data->project_name;
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$get_slug = $_GET['slug'];
		if(isset($get_slug) && !empty($get_slug)){
			$other_slug = rtrim($get_slug, '/') . '/';
			$get_specific_slug = rtrim($other_slug, '/');
			$exp_slug = explode("/",$get_specific_slug);
			$specific_slug = end($exp_slug);
		}else{
			$other_slug = "ndocs/";
		}

		if(isExistsDocUseSlug($other_slug, $specific_slug, NULL, $is_other_documents=TRUE)){
			//check is file permission
			if(!$is_admin && !is_file_sharing_permission($other_slug, $specific_slug, $current_user_id)){
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url()."docs/ndocs/");
			}
		}else{
			$this->auth->set_error_message("Invalid url");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url()."docs/ndocs/");
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['page_type'] = "other_page";
		$data['current_user_data'] = $this->create_m->current_user;
		$data['pro_id'] = $pro_id;
		$data['output_data'] = $output_data;
		$data['main_content'] = "documents_management/all";
		$data['page_title'] = "Documents";
		$data['sub_page_title'] = ucwords("NDocs");
		$data['project_name'] = ucwords($project_name);
		$data['is_permission'] = get_path_permission($other_slug, $current_user_id, NULL, TRUE);
		$this->load->view('templates/template', $data);
	}*/

	//on validation ajax request check folder name exist in selected path
	public function folderNameExists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$folder_name = trim($this->input->post('folder_name'));
			$loc_path = trim($this->input->post('loc_path'));
			$doc_id = trim($_POST['doc_id']);
			if (isset($folder_name) && !empty($folder_name) && isset($loc_path) && !empty($loc_path) ) {
				$this->db->select('id');
				$this->db->from('document_masters');
				$this->db->where("name", $folder_name);
				$this->db->where('other_doc', TRUE);
				$this->db->where("path", $loc_path);
				$this->db->where("is_delete", FALSE);
				if(!empty($doc_id)){
					$this->db->where_not_in('id', $doc_id);
				}
				$this->db->where("type", FALSE);
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$message = "Folder name ".$folder_name." already existed";
					$is_success = TRUE;	
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		}else{
			redirect(base_url());
		}
	}

	//Folder already exists or not on selected path
	public function folderExists() {
		$folder_name = trim($this->input->post('folder_name'));
		$loc_path = trim($this->input->post('loc_path'));
		$doc_id = trim($_POST['edit_doc_id']);
		$this->db->select('id');
        $this->db->from('document_masters');
		$this->db->where("name", $folder_name);
		$this->db->where('other_doc', TRUE);
		$this->db->where("path", $loc_path);
		$this->db->where("is_delete", FALSE);
		$this->db->where("type", FALSE);
		if(!empty($doc_id)){
			$this->db->where_not_in('id', $doc_id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$this->form_validation->set_message('folderExists',"Folder name ".$folder_name." already existed");
			return False;
		} else {
			return true;
		}
	}

	//File already exists or not on selected path
	public function fileExists($s3_file=NULL) {
		$loc_path = trim($this->input->post('loc_path'));
		$doc_id = trim($this->input->post('edit_doc_id'));
		$this->db->select('id');
        $this->db->from('document_masters');
		$this->db->where("name", $s3_file);
		$this->db->where('other_doc', TRUE);
		$this->db->where("path", $loc_path);
		$this->db->where("is_delete", FALSE);
		$this->db->where("type", TRUE);
		if (!empty($doc_id)) {
			$this->db->where_not_in('id', $doc_id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	// AJAX: file name already exists on selected path (for rename validation)
	public function fileNameExists(){
		$message = NULL;
		$is_success = FALSE;
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			$file_name = trim($this->input->post('folder_name'));
			$loc_path = trim($this->input->post('loc_path'));
			$doc_id = trim($this->input->post('doc_id'));
			$extension = trim($this->input->post('extension'));
			if (!empty($file_name) && !empty($loc_path)) {
				$full_name = $file_name;
				if ($extension !== '') {
					$full_name = $file_name . '.' . ltrim($extension, '.');
				}
				$full_name = trim(strtolower(str_replace(' ', '_', $full_name)));
				$this->db->select('id');
				$this->db->from('document_masters');
				$this->db->where("name", $full_name);
				$this->db->where('other_doc', TRUE);
				$this->db->where("path", $loc_path);
				$this->db->where("is_delete", FALSE);
				$this->db->where("type", TRUE);
				if (!empty($doc_id)) {
					$this->db->where_not_in('id', $doc_id);
				}
				$sql_query = $this->db->get();
				if ($sql_query->num_rows() > 0) {
					$message = "File name ".$full_name." already existed";
					$is_success = TRUE;
				}
			}
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
		} else {
			redirect(base_url());
		}
	}
	
	//create new folder
	public function folder_post(){
		$output_data = array();
		$cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		// echo "<pre>";
		// print_r($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]));
		// die;
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'folder_name', 'label' => 'folder name', 'rules' => 'trim|required|callback_folderExists'),
					array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
				);
				$this->form_validation->set_rules($validation_rules);

				if ($this->form_validation->run() === true) {
					$loc_path = trim($this->input->post("loc_path"));
					$is_permission = get_path_permission($loc_path, $current_user, NULL, TRUE);
					
					$allow_create = FALSE;
					if ($is_admin) {
						$allow_create = TRUE;
					} elseif ($is_permission !== FALSE) {
						$allow_create = in_array(intval($is_permission), $this->canInsertArray);
					} else {
						$allow_create = $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]);
					}

					if ($allow_create){
						if($this->create_m->folder_post()){
							$is_success = TRUE;
							$message = "Folder has been successfully created";
						} else {
							$message = $this->auth->set_error_message("Error while creating folder");
						}
					}else{
						$message = $this->config->item("access_right_msg");
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
				
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}	
	}

	//Update folder name
	public function folder_put(){
		$output_data = array();
		$cnt = $this->other_m->cnt;
	
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				$validation_rules = array(
					array('field' => 'edit_doc_id', 'label' => 'document id', 'rules' => 'trim|required|numeric'),
					array('field' => 'folder_name', 'label' => 'folder name', 'rules' => 'trim|required|callback_folderExists'),
				);
				$this->form_validation->set_rules($validation_rules);
				
				if ($this->form_validation->run() === true) {
					$doc_id = trim($this->input->post("edit_doc_id"));
					$doc_details = get_pro_doc_details($doc_id);
					$is_owner = ($doc_details && $doc_details->uacc_id == $current_user);
					$is_permission = is_document_permission($doc_id, $current_user);
					if ($is_admin || $is_owner || in_array(intval($is_permission), $this->canEditArray) || $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ){
						if($this->create_m->folder_put()){
							$is_success = TRUE;
							$message = "Folder name has been successfully updated";
						} else {
							$message = $this->auth->set_error_message("Error while updating folder name");
						}
					}else{
						$message = $this->config->item("access_right_msg");
					}
				} else {
					$message = $this->auth->set_error_message("Please Correct the form error");
				}
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	/**
	 * Rename NDocs file (basename only). Extension cannot be changed (e.g. pdf → jpg blocked).
	 */
	public function file_put(){
		$cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];

		if ($this->input->is_ajax_request()) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			$validation_rules = array(
				array('field' => 'edit_doc_id', 'label' => 'document id', 'rules' => 'trim|required|numeric'),
				array('field' => 'folder_name', 'label' => 'file name', 'rules' => 'trim|required'),
			);
			$this->form_validation->set_rules($validation_rules);

			if ($this->form_validation->run() === true) {
				$doc_id = trim($this->input->post("edit_doc_id"));
				$doc_details = get_pro_doc_details($doc_id);
				$is_owner = ($doc_details && $doc_details->uacc_id == $current_user);
				$is_permission = is_document_permission($doc_id, $current_user);
				if ($is_admin || $is_owner || in_array(intval($is_permission), $this->canEditArray) || $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
					$result = $this->create_m->file_put();
					if ($result === TRUE) {
						$is_success = TRUE;
						$message = "File name has been successfully updated";
					} else {
						$message = is_string($result) ? $result : "Error while updating file name";
					}
				} else {
					$message = $this->config->item("access_right_msg");
				}
			} else {
				$message = "Please Correct the form error";
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Upload file
	function file_upload_post(){
		$output_data = array();
		$cnt = $this->other_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_26_3_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$current_user = $this->create_m->current_user['uacc_id'];
		
		if ($this->input->is_ajax_request()) {
			//if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) & !empty($_POST)) {
					$validation_rules = array(
						array('field' => 'loc_path', 'label' => 'location path', 'rules' => 'trim|required'),
					);
					$this->form_validation->set_rules($validation_rules);

					if ($this->form_validation->run() === true) {
						$loc_path = trim($this->input->post("loc_path"));
						//check permission of parent folder permission
						$is_permission = get_path_permission($loc_path, $current_user, NULL, TRUE);
						
						$allow_upload = FALSE;
						if ($is_admin) {
							$allow_upload = TRUE;
						} elseif ($is_permission !== FALSE) {
							$allow_upload = in_array(intval($is_permission), $this->canInsertArray);
						} else {
							$allow_upload = $this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]);
						}

						if ($allow_upload){
							if(!empty($_FILES['doc_file']['name']) && count(array_filter($_FILES['doc_file']['name'])) > 0){
								$filesCount = count($_FILES['doc_file']['name']);
								for($i = 0; $i < $filesCount; $i++){
									$_FILES['file']['name']     = $_FILES['doc_file']['name'][$i]; 
									$_FILES['file']['type']     = $_FILES['doc_file']['type'][$i]; 
									$_FILES['file']['tmp_name'] = $_FILES['doc_file']['tmp_name'][$i]; 
									$_FILES['file']['error']     = $_FILES['doc_file']['error'][$i]; 
									$_FILES['file']['size']     = $_FILES['doc_file']['size'][$i];
				
									$dir = dirname($_FILES["file"]["tmp_name"]);
									$destination = $dir . DIRECTORY_SEPARATOR . $_FILES["file"]["name"];
									rename($_FILES["file"]["tmp_name"], $destination);
									$file = pathinfo($destination);
									$s3_file = $file['filename'].'.'.strtolower($file['extension']);
									$s3_file = str_replace(' ', '_', $s3_file);
									//Check file already existed or not
									if($this->fileExists($s3_file)){
										$s3_file = $file['filename'].'-'.rand(1000,1).'.'.strtolower($file['extension']);
										$s3_file = str_replace(' ', '', $s3_file);
										// $message = "File name ".$s3_file." already existed in current folder";
										// $this->auth->clear_messages();
										// echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
										// return;
									}
									$s3_file = trim(strtolower(str_replace(' ', '_', $s3_file)));
									$loc_path = trim($this->input->post("loc_path"));
									$loc_path = preg_replace('/\s+/', '-', $loc_path);
									$loc_path = trim(strtolower(str_replace(' ', '_', $loc_path)));
									$s3_file_path = $loc_path.$s3_file;
									$s3_file_path = trim(strtolower(str_replace(' ', '_', $s3_file_path)));
									$upload = $this->s3_upload->upload_docs_file($destination, $s3_file_path);
									if($upload){
										$_POST['doc_file'][$i] = $s3_file;
										$_POST['loc_path'] = $loc_path;
									}else{
										$message = "File not uploaded";
										$this->auth->clear_messages();
										echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
										return;
									}
								}
							}
						}else{
							$message = $this->config->item("access_right_msg");
						}
						if($this->create_m->file_upload_post()){
							$is_success = TRUE;
							$message = "File has been successfully uploaded";
						} else {
							$message = $this->auth->set_error_message("Error while creating folder");
						}
					} else {
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				}else {
					$message =  "Server encounter an error";
				}
			// } else {
			// 	$message = $this->config->item("access_right_msg");
			// }
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		} else {
            $this->auth->set_error_message("Invalid method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}
}