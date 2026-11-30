<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Vendor extends My_CI_controller{

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("vendor_m");
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		if (!($this->auth->is_privileged($this->vendor_m->cnt["privilege_key"], $this->vendor_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	/** Check Mobile No */
	public function customMobileCheck($contactNo) {
		$contactNo = str_replace(' ', '', $contactNo);
		$expContact = explode(",",$contactNo);
		foreach ($expContact as $key => $value) {
			if (!preg_match("/^[6-9][0-9]{9}$/", $value)) {
				$this->form_validation->set_message('customMobileCheck', 'The {field} should be 10 digit and start from 6 to 9 only');
				return false;
			}
		}
		return TRUE;
	}

	public function index() {
		$output_data = array();
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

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

		$data['output_data'] = $output_data;
		$data['main_content'] = "vendor_management/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->vendor_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}
	
	//insert vendor
    public function post(){
		$output_data = array();
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		// echo "<pre>";
		// print_r($_POST);
		// die;

		if ($this->auth->is_privileged($this->vendor_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'first_name', 'label' => 'first name', 'rules' => 'trim|required'),	
						array('field' => 'last_name', 'label' => 'last_name', 'rules' => 'trim|required'),
						array('field' => 'company_name', 'label' => 'company_name', 'rules' => 'required'),
						array('field' => 'type', 'label' => 'type', 'rules' => 'required'),
						array('field' => 'email', 'label' => 'email', 'rules' => 'required|valid_email'),
						array('field' => 'bank_name', 'label' => 'bank_name', 'rules' => 'required'),
						array('field' => 'branch_name', 'label' => 'branch_name', 'rules' => 'required'),
						array('field'=>'beneficiary_ac_no','label'=>'Beneficiary Account Number','rules'=>'trim|required|numeric'),
						array('field'=>'ifsc_code','label'=>'IFSC Code','rules'=>'required|trim'),
						array('field' => 'contact_number', 'label' => 'contact number', 'rules' => 'trim|required|callback_customMobileCheck'),
						array('field' => 'service', 'label' => 'service', 'rules' => 'trim|required'),
						array('field' => 'address', 'label' => 'address', 'rules' => 'required'),
					);
					if (empty($_POST['beneficiary_name_checkbox'])) {
						array_push($validation_rules, array(
							'field' => 'beneficiary_name',
							'label' => 'Beneficiary Name',
							'rules' => 'trim|required'
						));
					}
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {

							$file_upload = true;
							if (!empty($_FILES['doc_file']['name'])) {
								$desination_path = FCPATH.'files/vendor_doc/';
								$getImageName = $this->createImageName($_POST['company_name']);
								if (!file_exists($desination_path)) {
									mkdir($desination_path, 0777, TRUE);
								}
								@chmod($desination_path, 0777);
								$config['upload_path'] = $desination_path;
								$config['file_name'] = $getImageName;
								$config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF';
								//$config['encrypt_name'] = true;
								$config['file_ext_tolower'] = true;
								$config['max_size'] = '1024';
														
								$this->load->library('upload');
								$this->upload->initialize($config, true);				
								if (!$this->upload->do_upload('doc_file')) {
									$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
									$file_upload = false;
								} else {
									$file_upload_data = $this->upload->data();
									$s3_file = $file_upload_data['file_name'];
									$_POST['docName'] = $s3_file;
									//Upload s3 file
									if(ENVIRONMENT == "production"){
										$destination = $desination_path.$s3_file;
										$folder_name = $this->vendor_folder_name;//s3 folder vendor folder name
										$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file);
										if($upload){
											unlink($destination);
										}
									}
									$_POST['docName'] = $folder_name.$s3_file;
								}
							}
							
							if($file_upload){
								if ($this->vendor_m->post()) {
									$this->auth->set_status_message(ucfirst($this->vendor_m->cnt["short_title"]) . " has been added.");
									$this->session->set_flashdata($this->auth->get_messages_array());
									redirect($this->vendor_m->cnt["url"]);
								}
							}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['output_data'] = $output_data;
			$data['main_content'] = "vendor_management/post_put";
			$data['page_title'] = "Add " . ucwords($this->vendor_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	// End Insert form

	//update Form
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->auth->is_privileged($this->vendor_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($id) && !is_null($id)) {
				if (!$this->vendor_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $this->vendor_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->vendor_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->vendor_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->vendor_m->cnt["url"]);
			}

			if (isset($_POST) && !empty($_POST)) {		
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'first_name', 'label' => 'first name', 'rules' => 'trim|required'),	
						array('field' => 'last_name', 'label' => 'last_name', 'rules' => 'trim|required'),
						array('field' => 'company_name', 'label' => 'company_name', 'rules' => 'required'),
						array('field' => 'type', 'label' => 'type', 'rules' => 'required'),
						array('field' => 'email', 'label' => 'email', 'rules' => 'required|valid_email'),
						array('field' => 'bank_name', 'label' => 'bank_name', 'rules' => 'required'),
						array('field' => 'branch_name', 'label' => 'branch_name', 'rules' => 'required'),
						array('field'=>'beneficiary_ac_no','label'=>'Beneficiary Account Number','rules'=>'trim|required|numeric'),
						array('field'=>'ifsc_code','label'=>'IFSC Code','rules'=>'required|trim'),
						array('field' => 'contact_number', 'label' => 'contact number', 'rules' => 'trim|required|callback_customMobileCheck'),
						array('field' => 'service', 'label' => 'service', 'rules' => 'trim|required'),
						array('field' => 'address', 'label' => 'address', 'rules' => 'required'),
					);
					if (empty($_POST['beneficiary_name_checkbox'])) {
						array_push($validation_rules, array(
							'field' => 'beneficiary_name',
							'label' => 'Beneficiary Name',
							'rules' => 'trim|required'
						));
					}
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {

						$file_upload = true;
						if (!empty($_FILES['doc_file']['name'])) {
							$desination_path = FCPATH.'files/vendor_doc/';
							$getImageName = $this->createImageName($_POST['company_name']);
							if (!file_exists($desination_path)) {
								mkdir($desination_path, 0777, TRUE);
							}
							//@chmod($desination_path, 0777);
							$config['upload_path'] = $desination_path;
							$config['file_name'] = $getImageName;
							$config['allowed_types'] = 'gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF';
							//$config['encrypt_name'] = true;
							$config['file_ext_tolower'] = true;
							$config['max_size'] = '5000';
														
							$this->load->library('upload');
							$this->upload->initialize($config, true);
				
							if (!$this->upload->do_upload('doc_file')) {
								$this->auth->set_error_message(ucfirst($this->upload->display_errors()));
								$file_upload = false;
							} else {
								$oldS3File = NULL;
								$file_upload_data = $this->upload->data();
								$s3_file = $file_upload_data['file_name'];
								$_POST['docName'] = $s3_file;
								$oldVendorData = $this->vendor_m->index($id);
								//Remove previous file
								if($oldVendorData){
									$oldDocName = $oldVendorData[0]['doc_file'];
									if($oldDocName){
										if(ENVIRONMENT == "production"){
											$getFullName = explode("/",$oldDocName);
											$oldS3File = $getFullName[1];
										}else{
											$oldFile = $desination_path.$oldDocName;
											if (file_exists($oldFile)) {
												unlink($oldFile);
											}
										}
									}
								}
								//Upload file on s3 Server
								if(ENVIRONMENT == "production"){
									$destination = $desination_path.$s3_file;
									$folder_name = $this->vendor_folder_name;//s3 folder vendor folder name
									$upload = $this->s3_upload->upload_file($destination, $folder_name, $s3_file, $oldS3File);
									if($upload){
										unlink($destination);
									}
									$_POST['docName'] = $folder_name.$s3_file;
								}
							}
						}
						
						if($file_upload){
							if ($this->vendor_m->put($id)) {
								$this->auth->set_status_message($this->vendor_m->cnt["short_title"] . " has been updated.");
								$this->session->set_flashdata($this->auth->get_messages_array());
								redirect($this->vendor_m->cnt["url"]);
							}
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$output_data["update_data"] = $this->vendor_m->index($id);

			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request " . $this->vendor_m->cnt["privilege_key"] . " information has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->vendor_m->cnt["url"]);
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['output_data'] = $output_data;
			$data['main_content'] = "vendor_management/post_put";
			$data['page_title'] = "Update " . ucwords($this->vendor_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	//end Update	   

	public function get_vendor_detail(){
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
        $response = NULL;

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				$id = trim($this->input->post("id"));
				if($this->vendor_m->is_exits($id)){
                    $response = $this->vendor_m->index($id)[0];
                    $is_success = TRUE;
                }else{
                    $message = "Requested data has been not found";
                }
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else
		{
			$this->auth->set_error_message("Invalid Method");
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}

	}
	
	//delete data
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					$getVendorData = $this->vendor_m->index($id);
					$getDocFile = $getVendorData[0]['doc_file'];
					if(!empty($getDocFile)){
						if(ENVIRONMENT == "production"){
							$deleteS3 = $this->s3_upload->delete_s3_file($getDocFile);
						}else{
							$desination_path = FCPATH.'files/vendor_doc/';
							$destination = $desination_path.$getDocFile;
							unlink($destination);
						}
					}
					if ($this->vendor_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("Grade exists in " . ucfirst($child['short_title']));
					}
				} else {
					$message = ucfirst($child["short_title"]) . " has been not found";
				}
			} else {
				$message = $this->config->item("access_right_msg");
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

	//display Record
	public function filter_data() {
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_1";
		$child = $cnt_child[$cnt_key];

		$list = $this->vendor_m->get_datatables();

		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {		
			$no++;
			$row = array();
			
			$created_date_ts = strtotime($value->created_date);
			$created_date = date("j M, Y", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->id;
			$contactNo = $value->contact_number;
			$service = $value->service;
		
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' 
				data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}

			if($contactNo){
				$contactNo = str_replace(',', ', ', $contactNo);
				$contactNo = substr($contactNo, 0,50);
			}
			
			if($service){
				$service = str_replace(',', ', ', $service);
				$service = substr($service, 0,50);
			}
	
			$row[] = "<td><a  data-id='".$id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$no."</td>";
			$row[] = $value->first_name." ".$value->last_name;
			$row[] = $service;
			$row[] = $contactNo;
			$row[] = $value->vendor_code;	
			$row[] = $created_date;
			$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->vendor_m->count_all(),
			"recordsFiltered" => $this->vendor_m->count_filtered(),
			"data" => $data,
		);
		echo json_encode($output);
	}

	//Get S3 File download
	function get_aws_file($venId=NULL){
		$cnt = $this->vendor_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_8_3";
		$child = $cnt_child[$cnt_key];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			if(isset($_SERVER['HTTP_REFERER'])){
				$getVendorData = $this->vendor_m->index($venId);
				if($getVendorData){
					$s3FullPath = $getVendorData[0]['doc_file'];
					$object = $this->s3_upload->get_file($s3FullPath);
					header('Content-Type: */*');
					echo $object->body;exit;
				}else{
					$this->auth->set_error_message("Data not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
				}				
			}else{
				$this->auth->set_error_message("You can't access link directly");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	public function createImageName($companyName){
		$dateVal = date("YmdGi");
		$imageName = $companyName."-".$dateVal;
		$imageName = trim(strtolower(str_replace(' ', '-', $imageName)));
		return $imageName;
	}

	/**script to enter code  */
	public function  vendor_code_insert(){
		$data = $this->vendor_m->index();
		foreach ($data as $key => $value) {
			$id = $value['id'];
			$newCode = "VAN".$id;

			$updateData = array(
				'vendor_code' => $newCode
			);
			
			$this->db->where('id', $id);
			$this->db->update('vendor_managements', $updateData);

			echo "Updated this id :   ". $id;
			echo "<br/>";
		} exit;
	}

}

?>