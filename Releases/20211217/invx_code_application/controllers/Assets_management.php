<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Assets_management extends My_CI_controller{
   
    public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("assets_management_m");
		
		if (!($this->auth->is_privileged($this->assets_management_m->cnt["privilege_key"], $this->assets_management_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

    public function index() {
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$storeSelectedId = $this->input->post("ass_main_master_id");

		$output_data["master_asset_data"] = $this->assets_management_m->allMasterAssetData(); //All master asset data to display in dropdown
		$output_data["all_count_asset"] = $this->assets_management_m->allCountAsset($storeSelectedId ? $storeSelectedId : NULL); //all counted value.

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
		$data['main_content'] = "assets_management/index";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_management_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function greterThen($date) {
		$date = DateTime::createFromFormat('d/m/Y H:i:s', $date . " " . "00:00:00");
		$current_date = date('Y-m-d 00:00:00');
		$current_date = new DateTime($current_date);
		if ($date >= $current_date) {
			return True;
		} else {
			$this->form_validation->set_message('greterThen', 'Date should be greater then or equal to current date.');
			return False;
		}
	}

	//Load Master Asset code
	public function load_master_asset(){
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_1";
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
		$data['main_content'] = "assets_management/master_asset";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_management_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
		
	} //End Load Master Asset code

	public function master_asset_list(){ /**Display Master Skill */
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_1";
		$child = $cnt_child[$cnt_key];
		$list = $this->assets_management_m->get_datatables_asset();
		$data = array();
		foreach ($list as $value) {		
			$row = array();
			
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/"; //Edit Link
			$id = $value->id;

			$created_date_ts = strtotime($value->created_date);
			$created_date = date("j M, Y", $created_date_ts);

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' class='asset_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
				/* $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>"; */
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#master_asset_del_model' title='Delete' 
				data-popup='tooltip' class='list_remove_asset_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}

			$row[] ="<span class='asset-span' id='".$id."'>".$value->name."</span>";
			$row[] = $value->code;
			$row[] = $value->description;
			$row[] = $created_date;
			$row[] = "<div class='asset-action-contain'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></div>";

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->assets_management_m->count_filtered_asset(),
			"recordsFiltered" => $this->assets_management_m->count_filtered_asset(),
			"data" => $data,
		);
		echo json_encode($output);

	} /** End Display Master Skill */

	public function add_master_asset(){ //Insert Master Asset
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
					
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->assets_management_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

				if (isset($_POST) && !empty($_POST)) {
					if (isset($_POST["add_master_asset"])) {
						$validation_rules = array(
							array('field' => 'name', 'label' => 'Asset Name', 'rules' => 'trim|required'),
							array('field' => 'code', 'label' => 'Asset Code', 'rules' => 'trim|required'),
						);
						$this->form_validation->set_rules($validation_rules);
						if ($this->form_validation->run() === true) {
							if(!empty($this->assets_management_m->add_master_asset())){
								$is_success = TRUE;
								$message = "Asset has been added.";
							} else {
								$message = $this->auth->set_error_message("Error while inserting record");
							}
						}else{
							$message = $this->auth->set_error_message("Please fillup required field");
						}
					}
				} else {
					$message = "Asset has been not added";
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
				return;
			}else {
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}	

			$data['output_data'] = $output_data;
			$data['main_content'] = "assets_management/master_asset";
			$data['page_title'] = "Add Master " . ucwords($this->asset_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);	
		}				
	} //End Insert Master Asset

	public function editMasterAsset($id = NULL){ //edit master asset
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($this->assets_management_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$this->load->library('form_validation');
				$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
				$id = $this->input->post('id');
				if (isset($id) && !empty($id)) {
					if (!$this->assets_management_m->is_exits_master($id)) {
						$this->auth->set_error_message("Request " . $this->assets_management_m->cnt["short_title"] . " has been not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect($this->assets_management_m->cnt["url"]);
					}
				} else {
					$this->auth->set_error_message("Request " . $this->assets_management_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->assets_management_m->cnt["url"]);
				}

				if (isset($_POST) && !empty($_POST)) {
					$this->load->library('form_validation');
					$validation_rules = array(
						array('field' => 'id', 'label' => 'id', 'rules' => 'required|numeric'),
						array('field' => 'name', 'label' => 'Asset Name', 'rules' => 'required'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if(!empty($this->assets_management_m->editMasterAsset($id))){
							$is_success = TRUE;
							$message = "Assets has been updated.";
						} else {
							$message = $this->auth->set_error_message("Error while inserting record");
						}
					}else{
						$message = $this->auth->set_error_message("Please Correct the form error");
					}
				} else {
					$message = "Assets updated Error";
				}
			}else {
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		$data['output_data'] = $output_data;

	} //End edit master asset

	public function deleteMasterAsset($id = NULL){ /** Delete Master asset */
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();
		$totalCountAsset = intval(0);

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !empty($id)) {
					$getCountAsset = $this->assets_management_m->allCountAsset($id);
					if($getCountAsset){
						$totalCountAsset = $getCountAsset[0]['total_assets_count'];
					}
					
					if($totalCountAsset == intval(0)){
						if ($this->assets_management_m->deleteMasterAsset($id)) {
							$message = ucfirst($child["short_title"]) . " has been removed";
							$is_success = TRUE;
						} else {
							$message = $this->auth->set_error_message("Error on delete asset");
						}
					}else{
						$message = $this->auth->set_error_message("This asset has been already added, so not allow to delete");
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
	} /** End Delete Master asset */

	//insert asset
    public function post(){
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$getAssetCodeVal = NULL;
		$storeSelectedId = $this->input->post("ass_main_master_id");

		$output_data["master_asset_data"] = $this->assets_management_m->allMasterAssetData(); //All master asset data to display in dropdown
		$output_data["all_count_asset"] = $this->assets_management_m->allCountAsset($storeSelectedId ? $storeSelectedId : NULL); //all counted value.
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$result = $this->assets_management_m->getLastId();
		$resultId = $result[0]["id"];
		$finalId = $resultId + 1;

		
		if ($this->auth->is_privileged($this->assets_management_m->cnt["privilege_key"], $this->load->get_var("can_add"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));

			if (isset($_POST) & !empty($_POST)) {

				$getSelectedAssetData = $output_data["all_count_asset"];
				if(!empty($getSelectedAssetData)){ //Generate Unique Code
					//$selectedAssetName = $getSelectedAssetData[0]['name'];
					$selectedAssetCode = $getSelectedAssetData[0]['code'];
					$selectedCountId = $getSelectedAssetData[0]['total_assets_count'];
					$totalCountedVal = $selectedCountId + 1;
	
					$staticVal = "IASST/";
					$cuurentYear = date('Y');
					//$getAssetCodeVal = $staticVal.$cuurentYear."/".strtoupper($selectedAssetName)."/".strtoupper($selectedAssetCode)."/".$totalCountedVal;
					$getAssetCodeVal = $staticVal.$cuurentYear."/".strtoupper($selectedAssetCode)."/".$totalCountedVal;
				}

				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'ass_main_master_id', 'label' => 'Asset ID', 'rules' => 'trim|required|integer'),
						array('field' => 'ven_id', 'label' => 'Vendor', 'rules' => 'trim|required|integer'),
						array('field' => 'warranty_date', 'label' => 'warranty till date', 'rules' => 'trim|required|callback_greterThen'),
					);
					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->assets_management_m->post($getAssetCodeVal)) {
							$this->auth->set_status_message(ucfirst($this->assets_management_m->cnt["short_title"]) . " has been added.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->assets_management_m->cnt["url"]);
						}		
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$data['output_data'] = $output_data;
			$data['id'] = $finalId;
			$data['main_content'] = "assets_management/index";
			$data['page_title'] = "Add " . ucwords($this->assets_management_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}
	// End Insert form

	//update asset
	public function put($id = NULL) {
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_3";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		$output_data["master_asset_data"] = $this->assets_management_m->allMasterAssetData(); //All master asset data to display in dropdown
		$output_data["all_count_asset"] = $this->assets_management_m->allCountAsset(); //all counted value.
		
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		
		if ($this->auth->is_privileged($this->assets_management_m->cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$this->load->library('form_validation');
			$this->form_validation->set_error_delimiters($this->config->item("form_field_error_prefix"), $this->config->item("form_field_error_suffix"));
			if (isset($id) && !is_null($id)) {
				if (!$this->assets_management_m->is_exits($id)) {
					$this->auth->set_error_message("Request " . $this->assets_management_m->cnt["short_title"] . " has been not found");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($this->assets_management_m->cnt["url"]);
				}
			} else {
				$this->auth->set_error_message("Request " . $this->assets_management_m->cnt["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($this->assets_management_m->cnt["url"]);
			}

			if (isset($_POST) & !empty($_POST)) {
				if (isset($_POST["basic_detail"])) {
					$validation_rules = array(
						array('field' => 'ven_id', 'label' => 'Vendor', 'rules' => 'trim|required|integer'),
						array('field' => 'warranty_date', 'label' => 'warranty till date', 'rules' => 'trim|required'),
					);

					$this->form_validation->set_rules($validation_rules);
					if ($this->form_validation->run() === true) {
						if ($this->assets_management_m->put($id)) {
							$this->auth->set_status_message($this->assets_management_m->cnt["short_title"] . " has been updated.");
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($this->assets_management_m->cnt["url"]);
						}
					} else {
						$this->auth->set_error_message("Please Correct the form error");
						$is_register_error = true;
					}
				}
			}
			$output_data["update_data"] = $this->assets_management_m->index($id);
			
			if (isset($output_data["update_data"]) && !empty($output_data["update_data"]) && count($output_data["update_data"]) > 0) {
				$output_data["update_data"] = $output_data["update_data"][0];
			} else {
				$this->auth->set_error_message("Request " . $child["short_title"] . " has been not found");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt["url"]);
			}

			$this->load->vars("active_menu_key", $cnt_key);
			$output_data["assetsAllData"] = $this->assets_management_m->getAllAssignData($id);

			$data['output_data'] = $output_data;
			$data['main_content'] = "assets_management/index";
			$data['page_title'] = "Update " . ucwords($this->assets_management_m->cnt["short_title"]);
			$this->load->view('templates/template', $data);

		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//delete asset
	public function delete($id = NULL) {
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_4";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$is_admin = $this->auth->is_admin();

		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
				if (isset($id) && !is_null($id)) {
					
					if ($this->assets_management_m->delete($id)) {
						$message = ucfirst($child["short_title"]) . " has been removed";
						$is_success = TRUE;
					} else {
						$message = $this->auth->set_error_message("This asset has been already assigned, so not allow to delete");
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
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_1";
		$child = $cnt_child[$cnt_key];
		$passpara = $_POST["passPara"];
		$list = $this->assets_management_m->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {	
			$no++;
			$row = array();
            $warranty_date_ts = strtotime($value->warranty_date);
			$warranty_date = date("j M, Y", $warranty_date_ts);
			$descriptionValue = $value->description;
			$descriptionFinalValue = htmlspecialchars_decode($descriptionValue);
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put/";
			$id = $value->id;
		
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' 
				data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}

			$occupierName = (isset($value->occupier_name)) ? $value->occupier_name : "----"; //last Occupier Name.

			$row[] = $value->name;
            $row[] = $value->unique_code;
			$row[] = ucfirst($value->first_name)." ".ucfirst($value->last_name);
			$row[] = $occupierName;
			$row[] = $warranty_date;	
            //$row[] = $descriptionFinalValue;	
			$row[] = "<ul class='icons-list'>" . $edit_str . $delete_str . "</ul>";

			$data[] = $row;
		} 

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->assets_management_m->count_filtered(),
			"recordsFiltered" => $this->assets_management_m->count_filtered(),
			"data" => $data,
		);
		echo json_encode($output);
	}

	//Run User assets page
	public function user_assets(){
		$output_data = array();
		$cnt = $this->assets_management_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_11_9_1";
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

		$data['is_asset_page'] = intval(1);
		$data['output_data'] = $output_data;
		$data['main_content'] = "assets_management/post_user";
		$data['page_title'] = $child["full_title"] . " - " . $this->assets_management_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

}