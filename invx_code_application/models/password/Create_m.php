<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Create_m extends CI_Model {

	var $table = 'passwords';
	var $column_order = array('favourite', 'name', 'user_name', 'password', 'url', 'created_by_username', 'up_date'); //set column field database for datatable orderable
	var $column_search = array('name', 'user_name', 'url', 'CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` )', 't1.updated_date'); //set column field database for datatable searchable
	var $order = array('t1.updated_date' => 'desc'); // default order: newest first, interleaves users so each row shows a different user

	//for member listing
	var $column_order_member = array('user_role', 'user_name', 't7.uacc_email'); //set column field database for datatable orderable
	var $column_search_member = array('user_role', 'CONCAT(`t7`.`first_name`, " ", `t7`.`last_name` )', 't7.uacc_email'); //set column field database for datatable searchable
	var $order_member = array('user_role' => 'asc'); // default order
	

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

	function index($id = NULL) {
		$return_data = array();
		$uacc_id = $this->current_user["uacc_id"];
		$admin_id = get_admin_id();
		
		$sql_select = array("*");
		$this->db->select($sql_select);
		$this->db->where('is_delete', 0);

		if(!empty($uacc_id)){
			$this->db->where('uacc_id', $uacc_id);
		}
		$this->db->order_by("id", "desc");
		$this->db->from('passwords');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//Insert password
	public function post() {
		$userArray = array();
		$userArray = json_decode($_POST["userArrray"]);
		$config_share_permisssion = $this->config->item("password_share_status");
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];
			$create_pass_other = $this->input->post("create_pass_other");
			$uacc_user_account = $this->input->post("uacc_user_account");

			if(isset($uacc_user_account) &&  $create_pass_other){
				$uscc_id = intval($this->input->post("uacc_user_account"));
			}else{
				$uscc_id = $this->current_user["uacc_id"];
			}

			$user_data = array(
				'name' => trim($this->input->post("name")),
				'user_name' => trim($this->input->post("user_name")),
				'password' => trim($this->input->post("password")),
				'url' => trim($this->input->post("url")),
				'description' => trim($this->input->post("description")),
				'uacc_id' => $uscc_id,
				"created_by" => $current_user,
				"updated_by" => $current_user,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => FALSE,
			);
			
			//for group create password if password id then insert 
			if(isset($_POST['group_id']) && !empty($_POST['group_id'])){
				$user_data['is_group_id'] = trim($this->input->post("group_id"));	
			}

			$this->db->insert("passwords", $user_data);
			$insert_id = $this->db->insert_id();

			//if group id set then insert group password permission entry in share password table
			if(isset($_POST['group_id']) && !empty($_POST['group_id']) &&  $insert_id ){
				if($_POST['is_group_permission'] == $config_share_permisssion['can_update']){
					$password_permission = $config_share_permisssion['can_update'];
				}else{
					$password_permission = $config_share_permisssion['can_read'];
				}

				// $shared_data = array(
				// 	'password_creation_id' => $insert_id,
				// 	'password_group_id' => trim($this->input->post("group_id")),
				// 	'from_uacc_id' => $current_user,
				// 	'password_permission' => $password_permission,
				// 	"created_by" => $current_user,
				// 	'updated_by' => $current_user,
				// 	'created_date' => date("Y-m-d H:i:s"),
				// 	'updated_date' => date("Y-m-d H:i:s"),
				// 	"is_delete" => FALSE,
				// );
				// $this->db->insert("password_shares", $shared_data);

				// For sharing the new passwords to the group members 
				if(!empty($userArray)){					
					foreach ($userArray as $user) {
						$shared_data = array(
							'password_creation_id' => $insert_id,
							'password_group_id' => trim($this->input->post("group_id")),
							'from_uacc_id' => $current_user,
							'to_uacc_id' => $user->user_id, // Map user_id to to_uacc_id
							'password_permission' => $password_permission,
							"created_by" => $current_user,
							'updated_by' => $current_user,
							'created_date' => date("Y-m-d H:i:s"),
							'updated_date' => date("Y-m-d H:i:s"),
							"is_delete" => FALSE,
						);
						// Insert into the table
						$this->db->insert("password_shares", $shared_data);
					}
				}elseif(!empty($insert_id)){
					$shared_data = array(
						'password_creation_id' => $insert_id,
						'password_group_id' => trim($this->input->post("group_id")),
						'from_uacc_id' => $current_user,
						'password_permission' => $password_permission,
						"created_by" => $current_user,
						'updated_by' => $current_user,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
					$this->db->insert("password_shares", $shared_data);
				}
			}

			//insert record as password history
			if(isset($insert_id) && !empty($insert_id) ){
				$history_data = array(
					'password_id' => $insert_id,
					'uacc_id' => $uscc_id,
					'new_name' => trim($this->input->post("name")),
					'new_user_name' => trim($this->input->post("user_name")),
					'new_password' => trim($this->input->post("password")),
					'new_url' => trim($this->input->post("url")),
					'new_description' => trim($this->input->post("description")),
					'status' => $this->config->item('password_archive_status')['create'],
					'created_by' => $current_user,
					'updated_by' => $current_user,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);

				if(isset($_POST['group_id']) && !empty($_POST['group_id'])){
					$history_data['is_group_id'] = trim($this->input->post("group_id"));	
				}

				password_history_insert($history_data);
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

	//Update password
	public function put($id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$previous_password = NULL;
		$password = NULL;
		$data = array();
		$is_admin = $this->auth->is_admin();
		$current_user = $this->current_user['uacc_id'];
		$config_share_permisssion = $this->config->item("password_share_status");

		//Get previous password details
		$previous_detail = $this->get_single_value($id);
		if(!empty($previous_detail)){
			$pre_name = trim($previous_detail->name);
			$pre_user_name = trim($previous_detail->user_name);
			$pre_password = trim($previous_detail->password);
			$pre_url = trim($previous_detail->url);
			$pre_description = trim($previous_detail->description);
			$pre_group_id = $previous_detail->is_group_id;
			$pre_group_password_permission = $previous_detail->is_group_permission;
			$created_user = $previous_detail->uacc_id;
		}

		//current password details
		if(isset($_POST) && !empty($_POST)){
			$name = trim($this->input->post("name"));
			$url = trim($this->input->post("url"));
			$user_name = trim($this->input->post("user_name"));
			$description = trim($this->input->post("description"));
		}

		//compare all fields except password field if find different then update data
		if($name != $pre_name || $url != $pre_url || $user_name != $pre_user_name || $description != $pre_description ){
			$data = array(
				'name' => $name,
				'user_name' => $user_name,
				'url' => $url,
				'description' => $description,
			);
		}

		//compare password if find different then update field
		if(isset($_POST['password']) && !empty($_POST['password'] )){
			$password = trim($this->input->post("password"));
			if($password != $pre_password){
				$data['password'] = $password;
			}
		}

		//compare uacc_id, if find different then update it
		if(isset($_POST['uacc_user_account']) && !empty($_POST['uacc_user_account'] )){
			$new_created_user = trim($this->input->post("uacc_user_account"));
			if($new_created_user != $created_user){
				$data['uacc_id'] = $new_created_user;
			}
		}
		
		//update common field
		if(!empty($data)){
			$data['updated_by'] = $current_user;
			$data['updated_date'] = date("Y-m-d H:i:s");

			//update password record
			$this->db->where('id', $id);
			$record_update = $this->db->update('passwords', $data);

			//insert new record in password archives if any changes created 
			if($record_update && isset($id) && !empty($id)){
				$history_data = array(
					'password_id' => $id,
					'uacc_id' => $current_user,
					//'is_group_id' => $pre_group_id,
					'previous_name' => $pre_name,
					'previous_user_name' => $pre_user_name,
					'previous_password' => $pre_password,
					'previous_url' => $pre_url,
					'previous_description' => $pre_description,
					//'previous_group_permission' => $pre_group_password_permission,
					'new_name' => $name,
					'new_user_name' => $user_name,
					'new_password' => ((isset($password) && !empty($password)) ? $password : $pre_password),
					'new_url' => $url,
					'new_description' => $description,
					//'new_group_permission' => ((isset($group_permission) && !empty($group_permission)) ? $group_permission : $pre_group_password_permission),
					'status' => $this->config->item('password_archive_status')['edit'],
					'created_by' => $current_user,
					'updated_by' => $current_user,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				password_history_insert($history_data);

				//for send email get templates id
				$this->load->model("administrative/email_temp_m");
				$password_edit = $this->config->item('password_email_key')['password_edit'];
				$email_template = $this->email_temp_m->index(NULL, $password_edit);
				$email_template_id = $email_template[0]['emat_id'];

				//For send email get shared password all users and all passwords
				$get_all_shared_data = get_all_user_list_using_password($id);
				foreach ($get_all_shared_data as $key => $shared_data) {
					if($shared_data['to_uacc_id']){
						//Store user list that password shared personal
						$user_id = $shared_data['to_uacc_id'];
						$share_send_email_data[] = array(
							'password_id' => $id,
							'email_temp_id' => $email_template_id,
							'from_uacc_id' => $current_user,
							'to_uacc_id' => $user_id,
							"created_by" => $current_user,
							'updated_by' => $current_user,
							'created_date' => date("Y-m-d H:i:s"),
							'updated_date' => date("Y-m-d H:i:s"),
						);
					}elseif($shared_data['password_group_id']){	
						//store user list that password shared in group
						$group_id = $shared_data['password_group_id'];
						$get_group_user = get_group_member_list($group_id);
						foreach ($get_group_user as $key => $group) {
							$user_id = $group['uacc_id'];
							$share_send_email_data[] = array(
								'password_id' => $id,
								'email_temp_id' => $email_template_id,
								'from_uacc_id' => $current_user,
								'to_uacc_id' => $user_id,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}
					}
				}
				
				//Insert all user id that shared password to all users for send email
					if(!empty($share_send_email_data)){
						$this->db->insert_batch('password_send_emails', $share_send_email_data);
					}
			}
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	//Delete password
	function delete($id = NULL) {
		$this->load->library('email');
        $this->load->library('parser');
		if (isset($id) && !empty($id)) {
			$current_user = $this->current_user["uacc_id"];
			$this->db->trans_begin();

			$pass_data = array(
				"updated_by" => $current_user,
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);

			$this->db->where('id', $id);
			$result_delete = $this->db->update('passwords', $pass_data);

			//insert record as password history
			if($result_delete){
				$history_data = array(
					'password_id' => $id,
					'uacc_id' => $current_user,
					'status' => $this->config->item('password_archive_status')['Delete'],
					'created_by' => $current_user,
					'updated_by' => $current_user,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				password_history_insert($history_data);

				//Get password details using password id
				$receive_data = get_password_details($id);
				$share_data['password_name'] = $receive_data->name;
				$share_data['password_user_name'] = $receive_data->user_name;
				$share_data['url'] = $receive_data->url;
				$share_data['description'] = $receive_data->description;

				//Insert data for Email send to admin when any password delete
				//for send email get templates id
				$this->load->model("administrative/email_temp_m");
				$password_delete = $this->config->item('password_email_key')['password_delete'];
				$email_template = $this->email_temp_m->index(NULL, $password_delete);
				$email_template_id = $email_template[0]['emat_id'];
				$emat_email_subject = $email_template[0]['emat_email_subject'];
				$emat_email_message = $email_template[0]['emat_email_message'];
				$admin_id = get_admin_id();

			/*	$get_admin_data = get_admin_email();
				$admin_email = $get_admin_data->uacc_email;

				$email_data["to"] = array($admin_email);
                $email_data["subject"] = $this->parser->parse_string($emat_email_subject, $share_data, TRUE);
			    $email_message_string = $this->parser->parse_string($emat_email_message, $share_data, TRUE);
				$email_data["message"] = $this->load->view("email/email_tpl", array("mail_body" => $email_message_string), TRUE);

				send_email_dynamic($email_data); */
				$share_send_email_data = array(
					'password_id' => $id,
					'email_temp_id' => $email_template_id,
					'from_uacc_id' => $current_user,
					'to_uacc_id' => $admin_id,
					"created_by" => $current_user,
					'updated_by' => $current_user,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
				);
				$this->db->insert("password_send_emails", $share_send_email_data);
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	//Get password details
	public function get_pass_detail($pass_id = NULL, $selected_data_display = NULL, $not_is_deleted = TRUE){
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$current_user_id = $this->current_user["uacc_id"];

		if (isset($pass_id) && !is_null($pass_id)) {
			if(isset($selected_data_display) && !empty($selected_data_display)){
				$this->db->select('t1.id, t1.name, t1.user_name, t1.url, t1.description, is_group_id, uacc_id');
				$this->db->from('passwords t1');
			}elseif(isset($_POST['share_id']) && !empty($_POST['share_id'])){
				$share_id = $_POST['share_id'];
				$this->db->select('t1.id, t1.name, t1.user_name, t1.url, t1.description, t1.uacc_id, t1.updated_by, t1.created_date, t1.updated_date, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS created_user_by, CONCAT(CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))), " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2)))) AS updated_user_by, CONCAT(CONCAT(UCASE(LEFT(t5.first_name,1)),LCASE(SUBSTRING(t5.first_name,2))), " ", CONCAT(UCASE(LEFT(t5.last_name,1)),LCASE(SUBSTRING(t5.last_name,2)))) AS shared_user_by' );

				$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
				$this->db->join('user_accounts t3', 't1.updated_by = t3.uacc_id', "inner join");
				$this->db->join('password_shares t4', 't1.id = t4.password_creation_id AND t4.share_id ='.$share_id);
				$this->db->join('user_accounts t5', 't4.from_uacc_id = t5.uacc_id');
				$this->db->from('passwords t1');
			}else{
				$this->db->select('t1.id, t1.name, t1.user_name, t1.url, t1.description, t1.uacc_id, t1.updated_by, t1.created_date, t1.updated_date, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS created_user_by, CONCAT(CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))), " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2)))) AS updated_user_by' );
				$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
				$this->db->join('user_accounts t3', 't1.updated_by = t3.uacc_id', "inner join");
				$this->db->from('passwords t1');
			}
			if(!$is_admin && $not_is_deleted){
				$this->db->where('t1.is_delete', FALSE);
			}
			/*if($admin_id != $current_user_id){
				$this->db->where("t1.uacc_id !=", $admin_id);
			}*/
			$this->db->where('t1.id', $pass_id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}
		return $return_data;
	}

	public function get_password_value($password_id = NULL, $not_is_deleted = TRUE){
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		if (isset($password_id) && !is_null($password_id)) {
			$this->db->select('password');
			if(!$is_admin && $not_is_deleted){
				$this->db->where('is_delete', FALSE);
			}
			$this->db->where('id', $password_id);
			$this->db->from('passwords');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}
		return $return_data;
	}

	public function get_single_value($password_id = NULL){
		$return_data = array();
		$is_admin = $this->auth->is_admin();
		if (isset($password_id) && !is_null($password_id)) {
			$this->db->select('*');
			$this->db->where('id', $password_id);
			$this->db->from('passwords');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}
		return $return_data;
	}

	//Get info modal details when open time
	public function info_model($pass_id = NULL){
		$is_admin = $this->auth->is_admin();
		$return_data = array();
		if (isset($pass_id) && !is_null($pass_id)) {
			$this->db->select('t1.name, t2.id, t2.password_id, t2.status, t2.uacc_id, t2.share_with, t2.share_permission, t2.updated_date,  CONCAT(t3.first_name, " ", t3.last_name) AS update_user_by' );
			$this->db->where('t1.id', $pass_id);
			if(!$is_admin){
				$this->db->where('t1.is_delete', FALSE);
			}
			$this->db->join('password_archives t2', 't1.id = t2.password_id', "inner join");
			$this->db->join('user_accounts t3', 't2.uacc_id = t3.uacc_id', "inner join");
			$this->db->order_by("t2.updated_date", "DESC");
			$this->db->from('passwords t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	//get edit view record that can only view by admin only
	public function edit_view_detail($history_id = NULL, $pass_val_response = NULL){
		$is_admin = $this->auth->is_admin();
		$return_data = array();
		$status = $this->config->item('password_archive_status')['edit'];
		if(isset($history_id) && !is_null($history_id)){
			if(isset($pass_val_response) && !empty($pass_val_response)){
				$this->db->select('t1.previous_password, t1.new_password');
			}else{
				$this->db->select('t1.previous_name, t1.previous_user_name, t1.previous_url, t1.previous_description, t1.previous_group_permission, t1.new_name, t1.new_user_name, t1.new_url, t1.new_description, t1.new_group_permission, t1.status');
			}
			$this->db->where('t1.id', $history_id);
			$this->db->where('t1.status', $status);
			if(!$is_admin){
				$this->db->where('t1.is_delete', FALSE);
			}
			$this->db->from('password_archives t1');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}
		return $return_data;
	}

	//get password shared details for history Admin only access
	public function shared_view_detail_username($history_id = NULL){
		$return_data = array();
		$status = $this->config->item('password_archive_status')['share'];
		if(isset($history_id) && !empty($history_id) ){
			$this->db->select('t1.password_permission, CONCAT( CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))) , " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2))) ) AS shared_user_name, t3.uacc_email as shared_user_email, t1.to_uacc_id as user_id');
			$this->db->join('password_archives t2', 't1.archive_id = t2.id', "inner join");
			$this->db->join('user_accounts t3', 't1.to_uacc_id = t3.uacc_id', "inner join");
			$this->db->from(' password_archive_shares t1');
			$this->db->where('t1.archive_id', $history_id);
			$this->db->where('t1.is_delete', false);
			$this->db->order_by("shared_user_name", "ASC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	//get password shared details for history Admin only access
	public function shared_view_detail_groupname($history_id = NULL){
		$return_data = array();
		$status = $this->config->item('password_archive_status')['share'];
		if(isset($history_id) && !empty($history_id) ){
			$this->db->select('t1.password_permission, CONCAT( CONCAT(UCASE(LEFT(t3.title,1)),LCASE(SUBSTRING(t3.title,2))) ) AS shared_user_name,  t1.to_group_id as group_id' );
			$this->db->join('password_archives t2', 't1.archive_id = t2.id', "inner join");
			$this->db->join('password_group t3', 't1.to_group_id = t3.id', "inner join");
			$this->db->from(' password_archive_shares t1');
			$this->db->where('t1.archive_id', $history_id);
			$this->db->where('t1.is_delete', false);
			$this->db->order_by("shared_user_name", "ASC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		 $query = $this->db->get();
		// print_r($this->db->last_query());exit;
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		//$this->db->from($this->table. ' t1');
		return $this->db->count_all_results();
	}

	// for datatable
	private function _get_datatables_query() {
		$return_data = array();
		$group_id = $isGroupOwner = NULL;
		$uacc_id = $this->current_user["uacc_id"];
		$is_admin = $this->auth->is_admin();
		$admin_id = get_admin_id();
		$res_get_group_list = get_user_groups_list($uacc_id);//get current user group list
		//$group_list_array = (!empty($res_get_group_list) ? $res_get_group_list : array(''));

		//start assign snowflakes changes module.
		if(!empty($is_admin)){
			$get_assign_user_id = get_assign_user_id(); //get assign user data
		}else{
			$get_assign_user_id = get_assign_user_id($uacc_id); //get assign user data
		}	
		$storeGetData = array(); //store assign user id in black array
		$get_assign_user_list = intval(0); //set this id record show in assign me page
		$get_assign_filtered_uaccId = array(); //store filtered id in this array
		$finalUserIdData = array(); //pass this id to show only this data in assign me page
		$$finalArrayVal = array();

		if(!empty($get_assign_user_id)){
			$get_assign_filtered_uaccId[] = trim($this->input->post("assign_with_me")); //get assign with me user id

			foreach ($get_assign_user_id as $key => $value) { //all assign user value array in foreach to get only assign user id
				array_push($storeGetData , $value['resign_uacc_id']);
			}

			if(!empty($get_assign_filtered_uaccId)){ //in filter id is set to run if
				$finalUserIdData = array_intersect($get_assign_filtered_uaccId, $storeGetData);
				if(!empty($finalUserIdData)){
					$get_assign_user_list = implode(",",$finalUserIdData); //get assign user id 
				}else{
					$finalUserIdData = $storeGetData;
					if(!empty($finalUserIdData)){
						$get_assign_user_list = implode(",",$finalUserIdData); //get assign user id 
					}
				}
			}else{ //filter id blank to run else block
				$finalUserIdData = $storeGetData;
				if(!empty($finalUserIdData)){
					$get_assign_user_list = implode(",",$finalUserIdData); //get assign user id 
				}
			}
			$finalArrayVal = array_unique($finalUserIdData); //array converted in unique value
			$get_assign_user_list = implode(',',array_unique(explode(',', $get_assign_user_list))); //get unique string assign user list
		}else{ //user id not getting to pass '' value to set in variable.
			$get_assign_user_list = "''";
			$finalArrayVal = "''";
		}
		//End assign snowflakes changes module.

		if(!empty($res_get_group_list)){
			$get_group_list = implode(",",$res_get_group_list);
		}else{
			$get_group_list = "''";
		}
		//get post data
		$pass_list_type = trim($this->input->post("pass_list_type"));
		$group_id = trim($this->input->post("group_id"));


		/**Get is owner or not if is group owner to show all password */
		if(isset($group_id) && !empty($group_id)){
			if($is_admin){
				$isGroupOwner = TRUE;
			}else{
				$getDataMember = get_group_users_details($group_id, $uacc_id); 
				$isGroupOwner = $getDataMember['user_role'];	
			}
		} /**End */
		
		//get data from config file
		$all_items_page = $this->config->item('password_list_type')['all_items'];
		$items_i_own_page = $this->config->item('password_list_type')['items_i_own'];
		$i_shared = $this->config->item('password_list_type')['i_shared'];
		$shared_with_me_page = $this->config->item('password_list_type')['shared_with_me'];
		$assign_me = $this->config->item('password_list_type')['assign_me'];
		$favourite_page = $this->config->item('password_list_type')['favourite'];
		$group_page = $this->config->item('password_list_type')['groups'];
		$all_passwords = $this->config->item('password_list_type')['all_passwords'];
		$all_groups_passwords = $this->config->item('password_list_type')['all_groups_passwords'];

		//for All items page listing
		if(!empty($uacc_id) && ($pass_list_type == $all_items_page)){
			$this->db->select('`t1`.`id`,`t1`.`name`,`t1`.`user_name`,`t1`.`url`,`t1`.`uacc_id`,`t2`.`to_uacc_id`,`t2`.`password_group_id`,`t1`.`is_group_permission`,`t1`.`updated_date`,`t3`.`fav_status`,`t2`.`share_id`,`t2`.`password_permission`,`t2`.`password_group_id`, `t2`.`share_id` as `group_share_id`, `t2`.`password_permission` as `group_password_permission`,`t1`.`updated_date` as `up_date`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			$this->db->group_start();
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->or_where('t2.to_uacc_id', $uacc_id);

			// if(!empty($get_group_list)){
			// 	$this->db->or_where_in('t4.password_group_id', $get_group_list, FALSE);
			// }else{
			// 	$this->db->or_where_in('t4.password_group_id', $get_group_list);
			// }
			$this->db->group_end();
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
			$this->db->join('password_shares t2', 't1.id = t2.password_creation_id AND t2.to_uacc_id ='.$uacc_id. ' AND `t2`.`is_delete` = 0' , 'LEFT');
			// $this->db->join('password_shares t4', 't1.id = t4.password_creation_id AND t4.password_group_id  IN('.$get_group_list.') AND `t4`.`is_delete` = 0' , 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', false);
			$this->db->group_by('t1.id');

			//for items i own page listing		
		}elseif(!empty($uacc_id) && ($pass_list_type == $items_i_own_page)){
			$this->db->select('t1.*, t3.favo_id, t3.fav_status, t1.updated_date as up_date, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', false);
			$this->db->group_by('t1.id');

		}elseif($pass_list_type == $i_shared){//for i have shared password
			$this->db->select('t1.*, t3.favo_id, t3.fav_status, t1.updated_date as up_date, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			$this->db->join('password_shares t2', 't1.id = t2.password_creation_id', 'RIGHT');
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id', 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.uacc_id', $uacc_id);
			$this->db->where('t2.is_delete', false);
			$this->db->where('t1.is_delete', false);
			if (isset($_POST['shared_user_account']) && !empty($_POST['shared_user_account']) && $_POST['shared_user_account'] != '') {
				if(isset($_POST['shared_user_type']) && $_POST['shared_user_type'] == 1 ){
					$this->db->where('t2.to_uacc_id', $_POST['shared_user_account']);
				}else{
					$this->db->where('t2.password_group_id', $_POST['shared_user_account']);
				}
			}
			$this->db->group_by('t1.id');
			
			//for share with me page listing	
		}elseif(!empty($uacc_id) && ($pass_list_type == $shared_with_me_page)){
			$this->db->select('`t1`.`id`,`t1`.`name`,`t1`.`user_name`,`t1`.`url`,`t1`.`uacc_id`,`t2`.`to_uacc_id`,`t2`.`password_group_id`,`t1`.`is_group_permission`,`t1`.`updated_date`,`t3`.`fav_status`,`t2`.`share_id`,`t2`.`password_permission`,`t2`.`password_group_id`, `t2`.`share_id` as `group_share_id`, `t2`.`password_permission` as `group_password_permission`,`t1`.`updated_date` as `up_date`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			$this->db->group_start();
			$this->db->where('t2.to_uacc_id', $uacc_id);
			// if(!empty($get_group_list)){
			// 	$this->db->or_where_in('t4.password_group_id', $get_group_list, FALSE);
			// }else{
			// 	$this->db->or_where_in('t4.password_group_id', $get_group_list);
			// }
			$this->db->group_end();
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
			$this->db->join('password_shares t2', 't1.id = t2.password_creation_id AND t2.to_uacc_id ='.$uacc_id. ' AND `t2`.`is_delete` = 0' , 'LEFT');
			// $this->db->join('password_shares t4', 't1.id = t4.password_creation_id AND t4.password_group_id  IN('.$get_group_list.') AND `t4`.`is_delete` = 0' , 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', false);
			$this->db->where("t1.uacc_id !=",$uacc_id);
			$this->db->group_by('t1.id');

			if (isset($_POST['shared_with_me_user']) && !empty($_POST['shared_with_me_user']) && $_POST['shared_with_me_user'] != '') {
				$this->db->where('t1.uacc_id', $_POST['shared_with_me_user']);
			}
		}elseif(!empty($uacc_id) && ($pass_list_type == $assign_me)){ //for assign user page listing
			if(!empty($get_assign_user_list)){
				$this->db->select('t1.*, t3.favo_id, t3.fav_status, t1.updated_date as up_date, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
				$this->db->where_in('t1.uacc_id', $finalArrayVal);
				$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
				//$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id  IN('.$get_assign_user_list.')' , 'LEFT');
				$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
				$this->db->from($this->table. ' t1');
				$this->db->where('t1.is_delete', false);
				$this->db->group_by('t1.id');
			}
		}elseif(!empty($uacc_id) && ($pass_list_type == $favourite_page)){//for favourite page listing
			//$this->db->select('DISTINCT(`t1`.`id`), t1.*, t3.favo_id, t3.fav_status, t1.updated_date as up_date, t2.share_id, t2.password_permission');
			$this->db->select('`t1`.`id`,`t1`.`name`,`t1`.`user_name`,`t1`.`url`,`t1`.`uacc_id`,`t2`.`to_uacc_id`,`t4`.`password_group_id`,`t1`.`is_group_permission`,`t1`.`updated_date`,`t3`.`fav_status`,`t2`.`share_id`,`t2`.`password_permission`,`t4`.`password_group_id`, `t4`.`share_id` as `group_share_id`, `t4`.`password_permission` as `group_password_permission`,`t1`.`updated_date` as `up_date`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');	
			$this->db->where('t3.fav_status', TRUE);
			$this->db->where('t3.fav_uacc_id', $uacc_id);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->group_start();
			$this->db->where('t1.uacc_id', $uacc_id);
			if(!empty($get_assign_user_list)){
				$this->db->or_where_in('t1.uacc_id', $finalArrayVal);
			}
			$this->db->or_where('t2.to_uacc_id', $uacc_id);

			if(!empty($get_group_list)){
				$this->db->or_where_in('t4.password_group_id', $get_group_list, FALSE);
			}else{
				$this->db->or_where_in('t4.password_group_id', $get_group_list);
			}
			$this->db->group_end();
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id', 'RIGHT');
			$this->db->join('password_shares t2', 't1.id = t2.password_creation_id AND t2.to_uacc_id ='.$uacc_id. ' AND `t2`.`is_delete` = 0' , 'LEFT');
			$this->db->join('password_shares t4', 't1.id = t4.password_creation_id AND t4.password_group_id  IN('.$get_group_list.') AND `t4`.`is_delete` = 0' , 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->where('t1.is_delete', false);
			$this->db->group_by('t1.id');
			
			//for in group, password listing page	
		}elseif(($pass_list_type == $group_page) && (isset($group_id) && !empty($group_id)) && empty($_POST['members'])){
			//$this->db->select('t1.*, t1.updated_date as up_date, t2.share_id, t2.password_permission');
			$this->db->select('DISTINCT(`t1`.`id`), t1.*, t1.updated_date as up_date, t2.password_group_id, t2.share_id as group_share_id, t2.password_permission as group_password_permission, `t3`.`fav_status`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			
			if($is_admin || $isGroupOwner){
				$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
				$this->db->join('password_shares t2', 't1.id = t2.password_creation_id', 'LEFT');
				$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
				$this->db->where('t2.password_group_id', $group_id);
				$this->db->where('t1.is_delete', false);
				$this->db->from($this->table. ' t1');
				$this->db->group_by('t1.id');
			}else{
				$this->db->group_start();
				$this->db->where('t1.uacc_id', $uacc_id);
				$this->db->or_where('t2.to_uacc_id', $uacc_id);
				$this->db->group_end();
				$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
				$this->db->join('password_shares t2', 't1.id = t2.password_creation_id', 'LEFT');
				$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
				$this->db->where('t2.password_group_id', $group_id);
				$this->db->where('t1.is_delete', false);
				$this->db->from($this->table. ' t1');
				$this->db->group_by('t1.id');
			}
			//for in group, group listing page
		}elseif(($pass_list_type == $group_page || $pass_list_type == $all_groups_passwords) && $group_id && (isset($_POST['members']) && !empty($_POST['members']))){
			$this->db->select('t6.id, t6.user_role, t7.uacc_id, t7.uacc_email as uacc_email, CONCAT(CONCAT(UCASE(LEFT(t7.first_name,1)),LCASE(SUBSTRING(t7.first_name,2))), " ", CONCAT(UCASE(LEFT(t7.last_name,1)),LCASE(SUBSTRING(t7.last_name,2)))) AS user_name, t9.created_by as group_created_by');
			$this->db->where('t6.password_group_id', $group_id);
			$this->db->where('t6.is_delete', false);
			$this->db->from('password_group_users t6');
			$this->db->join('user_accounts t7', 't6.uacc_id = t7.uacc_id', "inner join");
			$this->db->join('password_group t9', 't6.password_group_id = t9.id', "inner join");
			$this->db->where('t7.uacc_active', TRUE);
			$this->db->where('t7.uacc_suspend', FALSE);	

		}elseif ($pass_list_type == $all_passwords) {//for all passwords list page

			if($is_admin){
				$this->db->select('`t1`.`id`, `t1`.`is_delete`, `t1`.`name`,`t1`.`user_name`,`t1`.`url`,`t1`.`uacc_id`,`t1`.`updated_date` as `up_date`,`t3`.`fav_status`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username`');
			}else{
				$this->db->select('`t1`.`id`, `t1`.`is_delete`, `t1`.`name`,`t1`.`user_name`,`t1`.`url`,`t1`.`uacc_id`,`t2`.`to_uacc_id`,`t4`.`password_group_id`,`t1`.`is_group_permission`,`t1`.`updated_date`,`t3`.`fav_status`,`t2`.`share_id`,`t2`.`password_permission`,`t4`.`password_group_id`, `t4`.`share_id` as `group_share_id`, `t4`.`password_permission` as `group_password_permission`,`t1`.`updated_date` as `up_date`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');

				$this->db->join('password_shares t2', 't1.id = t2.password_creation_id AND t2.to_uacc_id ='.$uacc_id. ' AND `t2`.`is_delete` = 0' , 'LEFT');
				$this->db->join('password_shares t4', 't1.id = t4.password_creation_id AND t4.password_group_id  IN('.$get_group_list.') AND `t4`.`is_delete` = 0' , 'LEFT');
				$this->db->join('user_accounts_extrainfo t9', 't1.uacc_id = t9.uacc_id', "inner join");
				$this->db->where('t9.allow_to_show_snoflakes', TRUE);
				$this->db->where('t1.uacc_id !=', $uacc_id);
				$this->db->where('t5.is_admin', FALSE);
			}
		
			
			if (isset($_POST['user_account']) && !empty($_POST['user_account']) && $_POST['user_account'] != '') {
				$this->db->where('t1.uacc_id', $_POST['user_account']);
			}
			if (isset($_POST['deleted']) && !empty($_POST['deleted']) && $_POST['deleted'] != '') {
				$array_of_ordered_ids = array(1,0);
				$order = sprintf('FIELD(t1.is_delete, %s)', implode(', ', $array_of_ordered_ids));
				$this->db->group_start();
				$this->db->where_in('t1.is_delete', array(TRUE,FALSE));
				$this->db->order_by($order);
				$this->db->group_end();
			}else{
				$this->db->where('t1.is_delete', FALSE);
			}

			//by default get active user when set all_users_list then get all user list
			if(empty($_POST['all_users_list'])){
				$this->db->where('t5.uacc_active', TRUE);
			}

			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->from($this->table. ' t1');
			$this->db->group_by('t1.id');

		}elseif ($pass_list_type == $all_groups_passwords &&  empty($_POST['members'])) {
			$this->db->select('DISTINCT(`t1`.`id`), t1.*, t1.updated_date as up_date, t2.password_group_id, t2.share_id as group_share_id, t2.password_permission as group_password_permission, `t3`.`fav_status`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username` ');
			$this->db->join('password_favourites t3', 't3.fav_password_creation_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
			$this->db->join('password_shares t2', 't1.id = t2.password_creation_id', 'LEFT');
			$this->db->join('user_accounts t5', 't1.uacc_id = t5.uacc_id', "inner join");
			$this->db->where('t2.password_group_id', $group_id);
			$this->db->where('t1.is_delete', false);
			$this->db->from($this->table. ' t1');
			$this->db->group_by('t1.id');
		}

		$i = 0;
		// loop column
		if((!isset($_POST['members']) && empty($_POST['members']))){
			foreach ($this->column_search as $item) {
				// if datatable send POST for search
				if ($_POST['search']['value']) {
					// first loop
					if ($i === 0) {
						$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
						$this->db->like($item, $_POST['search']['value']);
					} else {
						$this->db->or_like($item, $_POST['search']['value']);
					}
					//last loop
					if (count($this->column_search) - 1 == $i) {
						$this->db->group_end();
					}
				}
				$i++;
			}
			// here order processing
			if (isset($_POST['order'])) {
				$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
			} else if (isset($this->order)) {
				$order = $this->order;
				foreach ($order as $col => $dir) {
					$this->db->order_by($col, $dir);
				}
			}
		}elseif(isset($_POST['members']) && !empty($_POST['members'])){
			foreach ($this->column_search_member as $item) {
				// if datatable send POST for search
				if ($_POST['search']['value']) {
					// first loop
					if ($i === 0) {
						$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
						$this->db->like($item, $_POST['search']['value']);
					} else {
						$this->db->or_like($item, $_POST['search']['value']);
					}
					//last loop
					if (count($this->column_search_member) - 1 == $i) {
						$this->db->group_end();
					}
				}
				$i++;
			}
			// here order processing
			if (isset($_POST['order'])) {
				$this->db->order_by($this->column_order_member[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
			} else if (isset($this->order_member)) {
				$order = $this->order_member;
				foreach ($order as $col => $dir) {
					$this->db->order_by($col, $dir);
				}
			}
		}
	}
	
	//Change favourite status
	function favorites_update(){
		$return_value = "";
		try {
			$this->db->trans_begin();
			$current_user = $this->current_user["uacc_id"];
			
			if(isset($_POST['is_group'])){
				$fav_password_group_id = trim($this->input->post("fav_pass_id"));
				$this->db->where('fav_password_group_id', $fav_password_group_id);
			}else{
				$fav_pass_id = trim($this->input->post("fav_pass_id"));
				$this->db->where('fav_password_creation_id', $fav_pass_id);
			}

			$this->db->select('*');
			$this->db->where('fav_uacc_id', $current_user);
			$this->db->where('is_delete', FALSE);
			$this->db->from('password_favourites');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$fav_data = $sql_query->row();
				
					if(!empty($fav_data)){
						$fav_status = $fav_data->fav_status;
						$update_fav_status = ($fav_status == 1) ? 2 : 1;

						$update_fav_record = array(
							"fav_status" => $update_fav_status,
							"updated_by" => $current_user,
							"updated_date" => date("Y-m-d H:i:s"),
						);
						if($fav_password_group_id){
							$this->db->where('fav_password_group_id', $fav_password_group_id);
						}else{
							$this->db->where('fav_password_creation_id', $fav_pass_id);
						}
						$this->db->where('fav_uacc_id', $current_user);
						$this->db->where('is_delete', 0);
						$this->db->update('password_favourites', $update_fav_record);
						return $update_fav_status;
					}
			}else{
				$fav_record = array(
					//'fav_password_creation_id' => $fav_pass_id,
					"fav_uacc_id" => $current_user,
					"fav_status" => 1,
					"created_by" => $current_user,
					"updated_by" => $current_user,
					"created_date" => date("Y-m-d H:i:s"),
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
				if($fav_password_group_id){
					$fav_record['fav_password_group_id'] = $fav_password_group_id;
				}else{
					$fav_record['fav_password_creation_id'] = $fav_pass_id;
				}

				$this->db->insert("password_favourites", $fav_record);
				return $insert_fav_status = 1;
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

	//send Email Data
	public function get_password_email_data(){
		$return_data = array();
		$this->db->select('t2.name as password_name, t2.user_name as password_user_name, t2.url, t2.description, t3.first_name as from_first_name,  t3.last_name as from_last_name, t3.uacc_email as from_user_email, t4.first_name as to_first_name, t4.last_name as to_last_name, t4.uacc_email as to_user_email, t5.emat_email_subject, t5.emat_email_message, t1.id, t1.password_id, t1.is_group_id, t1.created_date, t6.title as group_name');
		$this->db->from('password_send_emails t1');
		$this->db->join('passwords t2', 't1.password_id = t2.id' , 'LEFT');
		$this->db->join('user_accounts t3', 't1.from_uacc_id = t3.uacc_id' , 'LEFT');
		$this->db->join('user_accounts t4', 't1.to_uacc_id = t4.uacc_id' , 'LEFT');
		$this->db->join(' email_template t5', 't1.email_temp_id = t5.emat_id' , 'LEFT');
		$this->db->join(' password_group t6', 't6.id = t1.is_group_id' , 'LEFT');
		//$this->db->where('t1.to_uacc_id is NOT NULL', NULL, FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} 

	//Delete Email record after send email
	public function send_email_delete($send_email_id = NULL){
		$this->db->where('id', $send_email_id);
		$result = $this->db->delete('password_send_emails');
		return;
	}
	// /**Change the ownership from one user to another */
	public function change_ownership($fromSelect = NULL, $toSelect = NULL, $pass_id = NULL, $actionType = NULL) {
		$current_user_id = $this->current_user["uacc_id"];
		if ($actionType === 'change_ownership') {
			// Handle change_ownership logic
			$this->db->select('uacc_id as created_by, CONCAT(first_name, " ", last_name) as user_name');
			$this->db->where('uacc_id', $toSelect);
			$query = $this->db->get('user_accounts');
			$destination_user = $query->row();
	
			if (!$destination_user) {
				return array('success' => false, 'error' => 'Destination user not found');
			}
	
			if ($pass_id) {
				update_passwords($toSelect, $fromSelect, $pass_id); // Update password table
			} else {
				update_passwords($toSelect, $fromSelect); // Update password table
	
				// Check if there are shared passwords
				$this->db->where('to_uacc_id', $fromSelect);
				$query = $this->db->get('password_shares');
	
				if ($query->num_rows() > 0) {
					update_password_shares($toSelect, $fromSelect); // Update password_shares table
				}
	
				// Update password_group_users table
				$this->db->where('uacc_id', $fromSelect);
				$query = $this->db->get('password_group_users');
	
				if ($query->num_rows() > 0) {
					update_password_shares_group($toSelect, $fromSelect);
				}
			}
	
			return array('success' => true);
	
		} elseif ($actionType === 'assign_to_user') {
			// Handle assign_to_user logic
			if (!empty($toSelect)) {
				$this->db->select('id, resign_uacc_id');
				$this->db->from('assign_snowflakes_user');
				$this->db->where("resign_uacc_id", $toSelect);
				$get_assign_user = $this->db->get(); // Get users to assign snowflakes
	
				if ($get_assign_user->num_rows() > 0) {
					// Already assigned, delete the records
					$getDataToUpdate = $get_assign_user->result_array();
					foreach ($getDataToUpdate as $getAssignDataTo) {
						$this->db->where('id', $getAssignDataTo['id']);
						$this->db->where('resign_uacc_id', $getAssignDataTo['resign_uacc_id']);
						$this->db->delete('assign_snowflakes_user');
					}
				}
	
				if (!empty($toSelect)) {
					$insertAssignPassData = array(
						"assign_uacc_id" => $toSelect, // Use the single value directly
						"resign_uacc_id" => $fromSelect,
						// "resign_id" => $resign_id,
						"status" => intval(0),
						"created_by" => $current_user_id,
						'updated_by' => $current_user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						'is_delete' => intval(1),
					);
				
					$this->db->insert('assign_snowflakes_user', $insertAssignPassData); // Insert single assign user data
				}
				
			}
	
			return array('success' => true, 'message' => 'Assign to user logic executed');
		} else {
			// Invalid or missing actionType
			return array('success' => false, 'error' => 'Invalid action type');
		}
	}
	
	

	/**
	 * Sharing group password while adding the password 
	 */
	public function share_password_group($group_id, $password_id){
		$this->db->select('id');
		$this->db->where('password_group_id', $group_id);
		$this->db->where('password_creation_id', $password_id);
		$this->db->from('password_shares');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
}

