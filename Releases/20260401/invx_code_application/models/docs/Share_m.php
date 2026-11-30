<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Share_m extends CI_Model {

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_26_3";
		$this->cnt = $this->cnt_settings["cnt_26"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}

	public function get_share_data($doc_id = NULL, $uacc_id = NULL){
		$return_data = FALSE;
		if(!empty($doc_id) && !empty($uacc_id)){
			$this->db->select('t1.id');
			$this->db->from('document_shares t1');
			$this->db->where('t1.doc_id', $doc_id);
			$this->db->where('t1.to_uacc_id', $uacc_id);
			$this->db->where('t1.is_delete', FALSE);
			$sql_pre_result = $this->db->get();
			if ($sql_pre_result->num_rows() > 0) {
				$return_data = TRUE;
			}
		}
		return $return_data;
	}

	//Get share details
	public function get_shared_details($doc_id = NULL, $uacc_id = NULL , $shared_id = NULL, $isMoveFlag = NULL){
		$return_data = NULL;
		$this->db->select('t1.*');
		$this->db->from('document_shares t1');
		if(!empty($doc_id)){
			$this->db->where('t1.doc_id', $doc_id);
		}
		if(!empty($uacc_id)){
			$this->db->where('t1.to_uacc_id', $uacc_id);
		}
		$this->db->where('t1.is_delete', FALSE);
		$sql_pre_result = $this->db->get();
		if ($sql_pre_result->num_rows() > 0) {
			if($isMoveFlag == 1){
				$return_data = $sql_pre_result->result_array();
			}else{
				$return_data = $sql_pre_result->row();
			}
		}
		return $return_data;
	}

	//Delete pre-pand folder if not any folder and sub folder permission
	public function delete_folder_sub($doc_id = NULL, $to_uacc_id = NULL){
		if($doc_id && $to_uacc_id){
			$this->db->where('doc_id', $doc_id);
			$this->db->where('to_uacc_id', $to_uacc_id);
			$this->db->where('doc_permission is NULL', NULL, FALSE);
			$this->db->delete('document_shares');
		}
	}

	//Update all user data permission
	public function updateAllUsersPer($updateAllUserPerData){
		$this->db->update_batch('document_masters', $updateAllUserPerData, 'id'); 
	}

	//check prepand document have document folder-sub folder
	public function check_prepand_folder_is_subfolder($doc_id = NULL, $to_uacc_id = NULL, $pro_id = NULL){
		$return_data = FALSE;
		if($doc_id && $to_uacc_id){
			$this->db->select('t1.*');
			$this->db->from('document_masters t1');
			$this->db->where('t1.id', $doc_id);
			$this->db->where('t1.is_delete', FALSE);
			$sql_pre_result = $this->db->get();
			if ($sql_pre_result->num_rows() > 0) {
				$get_data = $sql_pre_result->row();
				if($get_data){
					$current_slug = $get_data->slug;
					$path = $get_data->path;
					$full_path = $path.$current_slug;
					$this->db->select('t2.id');
					$this->db->from('document_masters t2');
					$this->db->join('document_shares t3', 't3.doc_id = t2.id', 'inner join');
					if(isset($pro_id) && !empty($pro_id)){
						$this->db->where('t2.pro_id', $pro_id);
					}else{
						$this->db->where('t2.other_doc', TRUE);
					}
					$this->db->where('t2.is_delete', FALSE);
					$this->db->like('t2.path', $full_path, 'after');
					$this->db->where('t3.to_uacc_id', $to_uacc_id);
					$this->db->where('t3.doc_permission is NOT NULL', NULL, FALSE);
					$this->db->where('t3.is_delete', FALSE);
					$sql_result_set = $this->db->get();
					if ($sql_result_set->num_rows() > 0) {
						$return_data = TRUE;
					}
				}
			}
		}
		return $return_data;

	}
	
	//Store share data information
    public function post($path = NULL, $current_slug = NULL, $pro_doc = NULL) {
		$get_all_sub_ids = array();
		$store_all_pre_ids = array();
		$store_all_post_ids = array();
		$store_all_current_ids = array();
		$store_pre_path = array();
		$delete_pre_ids = array();
		$shareUpdateAllUser = array();
		$docDataMasterDelete = array();
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];
			$doc_id = $_POST['doc_id'];
			$ref_doc_id = $doc_id;
			$pro_id = $_POST['pro_id'];
			$doc_type = $_POST['doc_type'];
			$share_delete_ids = $_POST['share_del_record'];
			$other_doc = $_POST['other_doc'];
			if($pro_id){
				$loop_count = 3;
			}else{
				$loop_count = 2;
			}
			$allUserCheck = $this->input->post("allUserCheck");
			$shareDeletePre = $_POST['shareDeletePre'];

			//insert record in shared documents
			if(!empty($doc_id)){
				$user_data = json_decode($this->input->post("share_user_data"));
				if(!empty($path)){
					$store_pre_path[] = $path;
					$remove_last_slash = rtrim($path, '/');
					$exp_slug = explode("/",$remove_last_slash);
					$total_val = count($exp_slug);
					if($total_val >= $loop_count){
						for ($i=$total_val; $i >= $loop_count ; $i--) {
							$get_slug = substr(strrchr(rtrim($remove_last_slash, '/'), '/'), 1);
							$remove_last_slash = rtrim($remove_last_slash, '/');
							$remove_last_slash = preg_replace('#[^/]*$#', '', $remove_last_slash);
							$this->db->select('t1.id');
							$this->db->from('document_masters t1');
							if(!empty($pro_id)){
								$this->db->where('t1.pro_id', $pro_id);
							}else{
								$this->db->where('t1.other_doc', TRUE);
							}
							$this->db->where('t1.path', $remove_last_slash);
							$this->db->where('t1.slug', $get_slug);
							$this->db->where('t1.is_delete', FALSE);
							$sql_pre_result = $this->db->get();
							if ($sql_pre_result->num_rows() > 0) {
								$get_pre_id = $sql_pre_result->result_array();
								foreach ($get_pre_id as $key => $v) {
									$store_all_pre_ids[$v['id']] = $v;
									$store_all_pre_ids[$v['id']]['is_permission'] = FALSE;
								}
							}
						}
					}
					
					//Get all post folder and sub folders ids
					if($doc_type == intval(1)){
					}else{
						$full_path = $path.$current_slug;
						$full_path = rtrim($full_path, '/') . '/';
						$this->db->select('t2.id');
						$this->db->from('document_masters t2');
						if(!empty($pro_id)){
							$this->db->where('t2.pro_id', $pro_id);
						}else{
							$this->db->where('t2.other_doc', TRUE);
						}
						$this->db->where('t2.is_delete', FALSE);
						$this->db->group_start();
						$this->db->or_like('t2.path', $full_path, 'after');
						$this->db->group_end();
						$sql_result_set = $this->db->get();
						if ($sql_result_set->num_rows() > 0) {
							$get_all_sub_ids = $sql_result_set->result_array();
							foreach ($get_all_sub_ids as $key => $value) {
								$store_all_post_ids[$value['id']] = $value;
								$store_all_post_ids[$value['id']]['is_permission'] = TRUE;
							}

							if(!empty($store_all_post_ids)){
								foreach ($store_all_post_ids as $key => $value) {
									$docMasterPostRemove[] = array(
										'id' => $key,
										"is_all_user" => 0,
									);	
								}
								//Update data master all user record
								if(!empty($docMasterPostRemove)){
									$this->updateAllUsersPer($docMasterPostRemove);
								}
							}
						}
					}
				}
				
				//store current document id in all post data
				$store_all_post_ids[$doc_id] = array( "id" => $doc_id, "is_permission" => TRUE);
				
				//For current and post documents
				if(!empty($doc_id)){
					//delete current document id, current parent document id
					$this->db->where('doc_id', $doc_id);
					$this->db->delete('document_shares');
					$this->db->group_start();
					$this->db->where('ref_doc_id', $ref_doc_id);
					$this->db->where('doc_permission is NOT NULL', NULL, FALSE);
					$this->db->group_end();
					$delete_query = $this->db->delete('document_shares');
					//Insert user record
					if(!empty($user_data) && !empty($store_all_post_ids)){
						foreach ($store_all_post_ids as $key => $doc_val) {
							foreach ($user_data as $key => $user_value) {
								$doc_id_v = $doc_val['id'];
								$to_uacc_id = $user_value->uacc_id;
								$delete_pre_ids[] = $doc_id_v;
								//delete records
								$this->db->where('doc_id', $doc_id_v);
								$this->db->where('to_uacc_id', $to_uacc_id);
								$this->db->delete('document_shares');

								//Update document master, is_all_user field
								if(array_search($doc_id_v, array_column($docDataMasterDelete, 'id')) !== False) {
								}else{
									$docDataMasterDelete[] = array(
										'id' => $doc_id_v,
										"is_all_user" => 0,
									);
								}
								
								$user_permission = $user_value->doc_permission;
								if(!empty($user_permission)  && ($user_permission != 1 || $user_permission != 0) ){
									//record insert share user detail in share table
									$share_post_doc_record[] = array(
										'doc_id' => $doc_id_v,
										'ref_doc_id' => $ref_doc_id,
										'from_uacc_id' => $current_user,
										'to_uacc_id' => $to_uacc_id,
										'doc_permission' => $user_permission,
										"created_by" => $current_user,
										'updated_by' => $current_user,
										'created_date' => date("Y-m-d H:i:s"),
										'updated_date' => date("Y-m-d H:i:s"),
										"is_delete" => FALSE,
									);

									$docMasterPostInsert[] = array(
										"id" => $doc_id_v,
										"is_all_user" => $allUserCheck,
									);
								}	
							}
						}

						//insert all records
						if(!empty($share_post_doc_record)){
							$this->db->insert_batch('document_shares', $share_post_doc_record);
						}
						//Update data master all user record
						if(!empty($docDataMasterDelete)){
							$this->updateAllUsersPer($docDataMasterDelete);
						}
						//Update data master all user record
						if(!empty($docMasterPostInsert)){
							$this->updateAllUsersPer($docMasterPostInsert); 
						}
					}
				}

				//Remove when user id removed from  document sharing list
				if(!empty($share_delete_ids) && !empty($store_all_post_ids)){
					foreach ($share_delete_ids as $key => $delete_u_id) {
						//for post folder and file
						foreach ($store_all_post_ids as $key => $do) {
							$doc_v_id = $do['id'];
							$this->db->where('doc_id', $doc_v_id);
							$this->db->where('to_uacc_id', $delete_u_id);
							$this->db->delete('document_shares');
						}
					}
				}

				//For insert record for all previous documents path
				if($store_all_pre_ids){
					if(!empty($user_data)){
						foreach ($store_all_pre_ids as $key => $doc_data) {
							$pre_doc_id = $doc_data['id'];
							foreach ($user_data as $key => $user_value) {
								$user_uacc_id = $user_value->uacc_id;
								if(!$this->share_m->get_share_data($pre_doc_id, $user_uacc_id)){
									$pre_doc_record[] = array(
										'doc_id' => $pre_doc_id,
										'ref_doc_id' => $doc_id,
										'from_uacc_id' => $current_user,
										'to_uacc_id' => $user_value->uacc_id,
										'doc_permission' => NULL,
										"created_by" => $current_user,
										'updated_by' => $current_user,
										'created_date' => date("Y-m-d H:i:s"),
										'updated_date' => date("Y-m-d H:i:s"),
										"is_delete" => FALSE,
									);

									/*$docMasterPreRemove[] = array(
										"id" => $pre_doc_id,
										"is_all_user" => 0,
									);*/

									/*$docMasterPreInsert[] = array(
										"id" => $pre_doc_id,
										"is_all_user" => $allUserCheck,
									);*/
								}
							}
						}
					}
					if(!empty($pre_doc_record)){
						$this->db->insert_batch('document_shares', $pre_doc_record);
					}
					/*if(!empty($docMasterPreRemove)){
						$this->db->update_batch('document_masters', $docMasterPreRemove, 'id'); 
					}*/
					/*if(!empty($docMasterPreInsert)){
						$this->db->update_batch('document_masters', $docMasterPreInsert, 'id'); 
					}*/
				}

				//Remove prepand folder if not have folder and sub folder
				//this loop is for delete user
				if(!empty($share_delete_ids) && !empty($store_all_pre_ids)){
					foreach ($share_delete_ids as $key => $delete_u_id) {
						foreach ($store_all_pre_ids as $key => $pre_ids) {
							$pre_id = $pre_ids['id'];
							if(!$this->check_prepand_folder_is_subfolder($pre_id, $delete_u_id, $pro_id)){
								$this->delete_folder_sub($pre_id, $delete_u_id);
							}
						}
					}
				}
				//Remove prepand from store 
				if(!empty($user_data) && $store_all_pre_ids){
					foreach ($store_all_pre_ids as $key => $doc_data) {
						$pre_doc_id = $doc_data['id'];
						foreach ($user_data as $key => $user_value) {
							$user_uacc_id = $user_value->uacc_id;
							if(!$this->check_prepand_folder_is_subfolder($pre_doc_id, $user_uacc_id, $pro_id)){
								$this->delete_folder_sub($pre_doc_id, $user_uacc_id);
							}
						}
					}
				}

				//Remove previous prepand folder if all user select checkbox is unchecked after checked
				if($shareDeletePre && !empty($store_all_pre_ids)){
					$docUserActiveList = docUserActiveList();
					foreach ($store_all_pre_ids as $key => $doc_data) {
						$pre_doc_id = $doc_data['id'];
						foreach ($docUserActiveList as $key => $user_value) {
							$user_uacc_id = $user_value['uacc_id'];
							if(!$this->check_prepand_folder_is_subfolder($pre_doc_id, $user_uacc_id, $pro_id)){
								$this->delete_folder_sub($pre_doc_id, $user_uacc_id);
							}
						}
					}
				} 
			}

			//Update data master 
			$docData = array(
				"is_all_user" => $allUserCheck,
			);
			$this->db->where('id', $doc_id);
			$this->db->update('document_masters', $docData);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();

				/** Send Email Logic Start */
				$user_data = json_decode($this->input->post("share_user_data"));
				if(!empty($doc_id) && !empty($user_data)){
					$this->db->select("name, path");
					$this->db->from("document_masters");
					$this->db->where("id", $doc_id);
					$query_doc = $this->db->get();
					if ($query_doc->num_rows() > 0) {
						$doc_details = $query_doc->row_array();
						$doc_name = $doc_details['name'];
						$doc_path = $doc_details['path'];
						
						// Determine actual folder name from database instead of slug
						$path_parts = explode('/', trim($doc_path, '/'));
						$folder_slug = end($path_parts);
						$folder_name = "Ndocs";
						
						if (!empty($folder_slug) && $folder_slug != "Ndocs") {
							$this->db->select("name");
							$this->db->from("document_masters");
							$this->db->where("slug", $folder_slug);
							$query_folder = $this->db->get();
							if ($query_folder->num_rows() > 0) {
								$folder_name = $query_folder->row()->name;
							} else {
								$folder_name = $folder_slug;
							}
						}

						$this->load->model("administrative/email_temp_m");
						$this->load->library('parser');
						$email_type_key = "document_share_email";
						$email_template = $this->email_temp_m->index(NULL, $email_type_key);
						
						if (!empty($email_template)) {
							$email_template = $email_template[0];
							$shared_user_name = $this->current_user['first_name'] . ' ' . $this->current_user['last_name'];
							
							foreach ($user_data as $user_val) {
								$to_uacc_id = $user_val->uacc_id;
								
								// Fetch user email
								$this->db->select("uacc_email");
								$this->db->from("user_accounts");
								$this->db->where("uacc_id", $to_uacc_id);
								$query_user = $this->db->get();
								if ($query_user->num_rows() > 0) {
									$user_info = $query_user->row_array();
									$to_email = $user_info['uacc_email'];
									
									if (!empty($to_email)) {
										$template_data = array(
											'doc_name' => $doc_name,
											'shared_user' => $shared_user_name,
											'folder_name' => $folder_name
										);
										
										$email_data = array();
										$email_data["to"] = array($to_email);
										$subject_template = !empty($email_template["emat_email_subject"]) ? $email_template["emat_email_subject"] : "New Document Shared: {doc_name}";
										$email_data["subject"] = $this->parser->parse_string($subject_template, $template_data, TRUE);
										
										// Parse the message template from the database
										$email_message_string = $this->parser->parse_string($email_template["emat_email_message"], $template_data, TRUE);
										$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);
										
										send_email_dynamic($email_data);
									}
								}
							}
						}
					}
				}
				/** Send Email Logic End */

				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	//insert all sub folders and files sharing entry
	public function insert_all_sub_details($path = NULL, $current_slug = NULL){
		$return_data = array();
		if(!empty($path) && !empty($current_slug)){
			$full_path = $path.$current_slug;
			$this->db->select('t1.id');
			$this->db->from('document_masters t1');
			$this->db->where('is_delete', FALSE);
			$this->db->group_start();
			$this->db->or_like('path', $full_path, 'after');
			$this->db->group_end();
			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$return_data = $sql_result_set->result_array();
			}
		}
		return $return_data;
	}

	//Delete old folders all permissions
	public function deletePermissions($doc_id = NULL){
		$result = NULL;
		if($doc_id){
			$this->db->where('doc_id', $doc_id);
			$result = $this->db->delete('document_shares');
			return $result;
		}
	}
    
	public function insertNewDestinationPermission($postArray = array()){
		$result = NULL;
		if(isset($postArray) && !empty($postArray)){
			$result = $this->db->insert('document_shares', $postArray);
			return $result;
		}
	}
}