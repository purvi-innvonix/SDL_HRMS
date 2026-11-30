<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Share_m extends CI_Model {

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_24";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
	}
	
	//Store share data information
    public function post() {
		$user_data = $group_data = array();
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
            $current_user = $this->current_user["uacc_id"];

			//insert record in shared password
			if(isset($_POST['password_creation_id']) && !empty($_POST['password_creation_id'])){
				$user_data = json_decode($this->input->post("share_user_data"));
				$group_data = json_decode($this->input->post("share_group_data"));

				$groupSharedId = NULL;
				if(isset($group_data) && !empty($group_data)){
					$groupSharedId = $group_data[0]->password_group_id;
				}

				$password_creation_id = $_POST['password_creation_id'];

				//delete previous share record
				$this->db->where('password_creation_id', $password_creation_id);
				$this->db->delete('password_shares');

				//for send email get templates id
				$this->load->model("administrative/email_temp_m");
				$password_shared = $this->config->item('password_email_key')['password_share'];
				$email_template = $this->email_temp_m->index(NULL, $password_shared);
				$email_template_id = $email_template[0]['emat_id'];

				//Insert user record
				if(isset($user_data) && !empty($user_data)){
					//insert password shared details in password_archives as a history
					$history_data = array(
						'password_id' => trim($this->input->post("password_creation_id")),
						'uacc_id' => $current_user,
						'status' => $this->config->item('password_archive_status')['Share'],
						'created_by' => $current_user,
						'updated_by' => $current_user,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
					$this->db->insert("password_archives", $history_data);
					$history_archive_id = $this->db->insert_id();

					foreach ($user_data as $key => $user_value) {
						if(!empty($user_value->password_permission)  && ($user_value->password_permission != 1 || $user_value->password_permission != 0) ){

							//record insert share user detail in share table
							$share_user_record[] = array(
								'password_creation_id' => trim($this->input->post("password_creation_id")),
								'password_group_id' => $groupSharedId,
								'from_uacc_id' => $current_user,
								'to_uacc_id' => $user_value->uacc_id,
								'password_permission' => $user_value->password_permission,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);

							//record insert in archive share table for share details
							$archive_share_user_record[] = array(
								'archive_id' => $history_archive_id,
								//'password_id' => trim($this->input->post("password_creation_id")),
								'from_uacc_id' => $current_user,
								'to_uacc_id' => $user_value->uacc_id,
								'password_permission' => $user_value->password_permission,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);

							//for send email data of shared User
							$share_send_email_data[] = array(
								'password_id' => trim($this->input->post("password_creation_id")),
								'email_temp_id' => $email_template_id,
								'is_group_id' => NULL,
								'from_uacc_id' => $current_user,
								'to_uacc_id' => $user_value->uacc_id,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}	
					}
					if(!empty($share_user_record)){
						$this->db->insert_batch('password_shares', $share_user_record);	
					}

					if(!empty($archive_share_user_record)){
						$this->db->insert_batch(' password_archive_shares', $archive_share_user_record);	
					}
				}
				
				//Insert group record
				if(isset($group_data) && !empty($group_data)){
					foreach ($group_data as $key => $group_value) {
						if(!empty($group_value->password_permission) && ($group_value->password_permission != 1 || $group_value->password_permission != 0)){
							$history_data = array(
								'password_id' => trim($this->input->post("password_creation_id")),
								'uacc_id' => $current_user,
								'status' => $this->config->item('password_archive_status')['Share'],
								'created_by' => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);
							$this->db->insert("password_archives", $history_data);
							$history_archive_id = $this->db->insert_id();

							$share_group_record[] = array(
								'password_creation_id' => trim($this->input->post("password_creation_id")),
								'password_group_id' => $group_value->password_group_id,
								'from_uacc_id' => $current_user,
								'password_permission' => $group_value->password_permission,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);

							//archive group share record insert
							$archive_share_group_record[] = array(
								'archive_id' => $history_archive_id,
								//'password_id' => trim($this->input->post("password_creation_id")),
								'to_group_id' => $group_value->password_group_id,
								'from_uacc_id' => $current_user,
								'password_permission' => $group_value->password_permission,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);

							//get all group users list from group
							$group_user_list = get_group_member_list($group_value->password_group_id);
							
							//insert all group users for send email
							foreach ($group_user_list as $key => $group_data) {
								$group_user_id = $group_data['uacc_id'];
								$share_send_email_data[] = array(
									'password_id' => trim($this->input->post("password_creation_id")),
									'is_group_id' => $group_value->password_group_id,
									'email_temp_id' => $email_template_id,
									'from_uacc_id' => $current_user,
									'to_uacc_id' => $group_user_id,
									"created_by" => $current_user,
									'updated_by' => $current_user,
									'created_date' => date("Y-m-d H:i:s"),
									'updated_date' => date("Y-m-d H:i:s"),
								);
							}
						}	
					}
					if(!empty($share_group_record)){
						$this->db->insert_batch('password_shares', $share_group_record);
					}

					if(!empty($archive_share_group_record)){
						$this->db->insert_batch('password_archive_shares', $archive_share_group_record);
					}
				}
				//$email_data_share =  unique_array($share_send_email_data, "to_uacc_id");
				//Insert all users records for send email users and group users list
				if(!empty($share_send_email_data)){
					$this->db->insert_batch('password_send_emails', $share_send_email_data);
				}

			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}
    
}