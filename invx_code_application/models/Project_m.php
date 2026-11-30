<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Project_m extends CI_Model {

	var $table = 'project_master';
	var $column_order = array('project_auto_id', 'project_name', 'project_start_date', 'client_name', 'project_expected_end_date','', 'project_lead', '', 'project_budget', 'project_created_date'); //set column field database for datatable orderable
	var $column_search = array('project_auto_id', 'project_name', 'project_start_date', 'client_name', 'project_expected_end_date', 'project_budget', 'project_created_date'); //set column field database for datatable searchable
	var $order = array('project_created_date' => 'desc'); // default order

	public function __construct() {
		// parent::__construct();
		// $this->current_user = $this->load->get_var("current_user");
		// $this->user_session = $this->session->userdata($this->config->item('session_name'));
		// $this->cnt_settings = get_site_menu();
		// $this->cnt_key = "cnt_17";
		// $this->cnt = $this->cnt_settings[$this->cnt_key];
		// $this->child = $this->cnt["childs"];
		// $this->recursion_leaves_user_list = array();
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_17_1";
		$this->cnt = $this->cnt_settings["cnt_17"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];

		// This configurations are only set for the dashboards of the project module(admin,empoloyee,manager).
		$this->cnt_key2 = "cnt_17";
		$this->cnt2 = $this->cnt_settings["cnt_17"];
		$this->child2 = $this->cnt2;
		$this->message = NULL;

		$this->load->database();
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array('t1.*, CONCAT(t2.first_name, " ", t2.last_name) AS project_lead_name, (SELECT COUNT(*) FROM project_members
        WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE ) AS member_count');
		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->join('user_accounts t2', 't1.project_lead = t2.uacc_id', "LEFT");
		$this->db->group_start();
		$this->db->where('t1.status', TRUE);
		$this->db->or_where('t1.status', FALSE);
		$this->db->group_end();
		$this->db->where('t1.is_delete', false);
		if($id && !empty($id)){
			$this->db->where('t1.project_id', $id);
		}
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function getAllMilestoneData($projectId = NULL){
		$return_data = array();
		$projectId = 4;

		// Select all columns from project_milestone and specific columns from project_sprints
		$this->db->select('t1.*, t2.*');
		if (!empty($projectId)) {
			$this->db->where('t1.project_id', $projectId);
		}
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->join('project_sprints t2', 't1.milestone_id = t2.milestone_id', 'LEFT');
		$this->db->from('project_milestone t1');
		$sql_query = $this->db->get();

		if ($sql_query->num_rows() > 0) {
			// Get the result array
			$result = $sql_query->result_array();

			// Group by milestone_id and aggregate sprints
			$milestones = array();
			foreach ($result as $row) {
				$milestone_id = $row['milestone_id'];
				if (!isset($milestones[$milestone_id])) {
					$milestones[$milestone_id] = array(
						'milestone_id' => $row['milestone_id'],
						'milestone_name' => $row['milestone_name'],
						'milestone_duration' => $row['milestone_duration'],
						'project_id' => $row['project_id'],
						'status' => $row['status'],
						'is_delete' => $row['is_delete'],
						// Add other milestone fields here
						'sprints' => array()
					);
				}
				// Add sprint details to the milestone
				$milestones[$milestone_id]['sprints'][] = array(
					'sprint_id' => $row['sprint_id'],
					'milestone_id' => $row['milestone_id'],
					'sprint_name' => $row['sprint_name'],
					'duration_sprint' => $row['duration'],
					// Add other sprint fields here
				);
			}
			$return_data = array_values($milestones); // Reindex the array to be numeric
		}
		return $return_data;
	}

	public function getAllSprintData($projectId = NULL){
		$return_data = array();
		$this->db->select('t1.*');
		$this->db->from('project_sprints t1');
		if(!empty($projectId)){
			$this->db->where('t1.project_id', $projectId);
		}
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}


	public function post(){
		$this->db->trans_begin();
		$project_folders = $folder_data = array();
		$return_value = FALSE;
		$project_start_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_start_date"))->format("Y-m-d");
		$project_expected_end_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_expected_end_date"))->format("Y-m-d");
		$current_user_id = $this->current_user['uacc_id'];
		$publish_status = ( isset($_POST['publish_status']) && $_POST['publish_status'] == 1) ? TRUE :FALSE;
		$is_billable = ( isset($_POST['is_billable']) && $_POST['is_billable'] == 1) ? TRUE :FALSE;
		$project_lead_get = $this->input->post("project_lead");
		//$project_lead = implode(',',$project_lead_get);

		$project_slug = trim($this->input->post("project_name"));
		$slug = preg_replace('/\s+/', '-', $project_slug);
		$pro_slug = strtolower($slug);

		$docPath = strtolower($this->document_path.$this->pro_doc_path.$pro_slug)."/"; //store all folder path in one variable

		$data = array(
			"project_auto_id" => $this->input->post("project_auto_id"),
			"project_name" => $this->input->post("project_name"),
			"slug" => $pro_slug,
			"project_description" => htmlspecialchars($this->input->post("project_description")),
			"project_start_date" => $project_start_date,
			"project_expected_end_date" => $project_expected_end_date,
			"client_name" => $this->input->post("client_name"),
			//"project_lead" => $project_lead,
			"project_budget" => $this->input->post("project_budget"),
			"est_hours" => $this->input->post("estimated_hrs"),
			"publish_status" => $publish_status,
			"is_billable" => $is_billable,
			"cr_hour_rate" => $this->input->post("cr_hour_rate"),
			"warranty_period" => $this->input->post("warranty_period"),
			"uat_period" => $this->input->post("uat_period"),
			"account_manager_id" => $this->input->post("account_manager_id"),
			"status" => TRUE,
			"project_created_by" => $current_user_id,
			"project_updated_by" => $current_user_id,
			"project_created_date" => date("Y-m-d H:i:s"),
			"project_update_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("project_master", $data);
		$pro_id = $this->db->insert_id();

		//Insert project lead as a project member
		if(!empty($project_lead_get && $pro_id)){
			foreach ($project_lead_get as $key => $pro_lead) {
				$member_data[] = array(
					'pro_id' => $pro_id,
					'uacc_id' => $pro_lead,
					'user_role' => 1,
					'status' => TRUE,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					"is_delete" => FALSE,
				);
			}
			if($member_data){
				$this->db->insert_batch('project_members', $member_data);
			}
		}

		if(!empty($pro_id)){ //insert multiple milestones
			// $milestoneCount = count($_POST['milestone_name']);
			// for ($i= 0; $i < $milestoneCount; $i++) {
			// 	$milestoneDataArry[] = array(
			// 		'project_id' => $pro_id,
			// 		'milestone_name' => $_POST['milestone_name'][$i],
			// 		'milestone_duration' => $_POST['duration'][$i],
			// 		// 'payment_release' => $_POST['payment_release'][$i],
			// 		'status' => TRUE,
			// 		'created_by' => $current_user_id,
			// 		'updated_by' => $current_user_id,
			// 		'created_date' => date("Y-m-d H:i:s"),
			// 		'updated_date' => date("Y-m-d H:i:s"),
			// 		"is_delete" => FALSE,
			// 	);
			// }

			// if($milestoneDataArry){
			// 	$this->db->insert_batch('project_milestone', $milestoneDataArry);
			// }
		

			if(!empty($pro_id) && !empty($_POST['sprint_name'])){ //insert multiple sprints
				$sprintCount = count($_POST['sprint_name']);
				for ($i= 0; $i < $sprintCount; $i++) { 
					$sprintDataArry[] = array(
						'project_id' => $pro_id,
						'sprint_name' => $_POST['sprint_name'][$i],
						'start_date' => $_POST['start_date'][$i],
						'end_date' => $_POST['end_date'][$i],
						'duration' => $_POST['duration'][$i],
						'payment_release' => $_POST['payment_release'][$i],
						'status' => TRUE,
						'created_by' => $current_user_id,
						'updated_by' => $current_user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
				}

				if($sprintDataArry){
					$this->db->insert_batch('project_sprints', $sprintDataArry);
				}
			}	
		}

		//create document array to created by default document
		$project_folders = array(
			array("name" => $project_slug, "slug" => $pro_slug, "path" => 'documents/project-documents/', "type" => intval(0), "other_doc" => intval(0), "is_folder" => intval(1)), //Add main folder slug	
			array("name" => "Commercial", "slug" => "commercial", "path" => $docPath, "type" => intval(0), "other_doc" => intval(0), "is_folder" => intval(0)),
			array("name" => "Scope", "slug" => "scope", "path" => $docPath, "type" => intval(0), "other_doc" => intval(0) , "is_folder" => intval(0)),
			array("name" => "Design", "slug" => "design", "path" => $docPath, "type" => intval(0), "other_doc" => intval(0) , "is_folder" => intval(0)),
			array("name" => "Development", "slug" => "development", "path" => $docPath, "type" => intval(0), "other_doc" => intval(0) , "is_folder" => intval(0)),

			//create folder in sub folders
			array("name" => "CR", "slug" => "cr", "path" => $docPath."commercial/", "type" => intval(0), "other_doc" => intval(0) , "is_folder" => intval(0)),
			array("name" => "Wireframe", "slug" => "wireframe", "path" => $docPath."scope/", "type" => intval(0), "other_doc" => intval(0) , "is_folder" => intval(0)),
			array("name" => "Graphics", "slug" => "graphics", "path" => $docPath."design/", "type" => intval(0), "other_doc" => intval(0), "is_folder" => intval(0)),
			array("name" => "HTML", "slug" => "html", "path" => $docPath."design/", "type" => intval(0), "other_doc" => intval(0), "is_folder" => intval(0)),
		);
		
		//store key with value in folder data array 
		foreach ($project_folders as $key => $pro_folder_data) {
			$folder_data[] = array(
				'pro_id' => $pro_id,
				'name' => $pro_folder_data['name'],
				'slug' => $pro_folder_data['slug'],
				'path' => $pro_folder_data['path'],
				'type' => $pro_folder_data['type'],
				'other_doc' => $pro_folder_data['other_doc'],
				'uacc_id' => $current_user_id,
				"is_folder" => $pro_folder_data['is_folder'],
				'created_by' => $current_user_id,
				'updated_by' => $current_user_id,
				'created_date' => date("Y-m-d H:i:s"),
				'updated_date' => date("Y-m-d H:i:s"),
				"is_delete" => FALSE,
			);
		}

		if($folder_data){
			$response = $this->db->insert_batch('document_masters', $folder_data); //insert multiple project folders
		}
		//End document tab

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	// public function put($id = NULL) {
	// 	$return_value = FALSE;
	// 	$current_user_id = $this->current_user['uacc_id'];

	// 	$this->db->trans_begin();
	// 	$project_start_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_start_date"))->format("Y-m-d");
	// 	$project_expected_end_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_expected_end_date"))->format("Y-m-d");
	// 	$publish_status = ( isset($_POST['publish_status']) && $_POST['publish_status'] == 1) ? TRUE :FALSE;
	// 	$is_billable = ( isset($_POST['is_billable']) && $_POST['is_billable'] == 1) ? TRUE :FALSE;
	// 	$project_lead_get = $this->input->post("project_lead");
	// 	$margin_up_to_thirty = isset($_POST['margin_up_to_thirty']) ? $_POST['margin_up_to_thirty'] : 0;
	// 	$margin_up_to_twenty = isset($_POST['margin_up_to_twenty']) ? $_POST['margin_up_to_twenty'] : 0;
	// 	$margin_up_to_ten = isset($_POST['margin_up_to_ten']) ? $_POST['margin_up_to_ten'] : 0;
	// 	$margin_over = isset($_POST['margin_over']) ? $_POST['margin_over'] : 0;

	// 	//$project_lead = implode(',',$project_lead_get);

	// 	//Update project details
	// 	$data = array(
	// 		"project_description" => htmlspecialchars($this->input->post("project_description")),
	// 		"project_start_date" => $project_start_date,
	// 		"project_expected_end_date" => $project_expected_end_date,
	// 		"client_name" => $this->input->post("client_name"),
	// 		//"project_lead" => $project_lead,
	// 		"project_budget" => $this->input->post("project_budget"),
	// 		"margin_up_to_thirty" => $margin_up_to_thirty,
	// 		"margin_up_to_twenty" => $margin_up_to_twenty,
	// 		"margin_up_to_ten" => $margin_up_to_ten,
	// 		"margin_over" => $margin_over,
	// 		"publish_status" => $publish_status,
	// 		"is_billable" => $is_billable,
	// 		"cr_hour_rate" => $this->input->post("cr_hour_rate"),
	// 		"warranty_period" => $this->input->post("warranty_period"),
	// 		"uat_period" => $this->input->post("uat_period"),
	// 		"account_manager_id" => $this->input->post("account_manager_id"),
	// 		"status" => TRUE,
	// 		"project_updated_by" => $current_user_id,
	// 		"project_update_date" => date("Y-m-d H:i:s"),
	// 	);

	// 	if(!isset($_POST['is_details']) && empty($_POST['is_details'])){
	// 		$data['project_name'] = trim($this->input->post("project_name"));
	// 	}

	// 	$get_project_data = get_project_data($id);
	// 	if($get_project_data){
	// 		$project_slug = $get_project_data->slug;
	// 		if(empty($project_slug)){
	// 			$project_name = trim($get_project_data->project_name);
	// 			$slug = preg_replace('/\s+/', '-', $project_name);
	// 			$pro_slug = strtolower($slug);
	// 			$data['slug'] = $pro_slug;
	// 		}
	// 	}
	// 	$this->db->where('project_id', $id);
	// 	$this->db->update('project_master', $data);

	// 	//Get Project lead user from project
	// 	$all_member = $this->get_project_memberid($id, TRUE);
	// 	if($all_member){
	// 		foreach ($all_member as $key => $all_member_value){
	// 			$all_member_array[] = $all_member_value['uacc_id'];
	// 		}
	// 	}

	// 	//Get only project members form project
	// 	$only_members = $this->get_project_memberid($id, FALSE);
	// 	if($only_members){
	// 		foreach ($only_members as $key => $only_members_value){
	// 			$only_members_array[] = $only_members_value['uacc_id'];
	// 		}
	// 	}

	// 	//delete previous member record
	// 	// $this->db->where('pro_id', $id);
	// 	// $this->db->where('user_role', 1);
	// 	// $this->db->delete('project_members');

	// 	//update project lead as a project member
	// 	if(!empty($project_lead_get && $id)){
	// 		$pro_lead_inactive = array(
	// 			'status' => FALSE,
	// 			"updated_by" => $current_user_id,
	// 			"updated_date" => date("Y-m-d H:i:s"),
	// 		);
	// 		$this->db->where('pro_id', $id);
	// 		$this->db->where('user_role', 1);
	// 		$this->db->update('project_members', $pro_lead_inactive);

	// 		foreach ($project_lead_get as $key => $pro_lead) {
	// 			//if team leader found already then update team leader data
	// 			if (in_array($pro_lead, $all_member_array)){
	// 				$update_leader_data = array(
	// 					'status' => TRUE,
	// 					"updated_by" => $current_user_id,
	// 					"updated_date" => date("Y-m-d H:i:s"),
	// 				);
	// 				$this->db->where('pro_id', $id);
	// 				$this->db->where('user_role', 1);
	// 				$this->db->where('uacc_id', $pro_lead);
	// 				$this->db->update('project_members', $update_leader_data);
	// 			}elseif(in_array($pro_lead, $only_members_array)){
	// 				$update_leader_data = array(
	// 					'status' => TRUE,
	// 					'user_role' => TRUE,
	// 					"updated_by" => $current_user_id,
	// 					"updated_date" => date("Y-m-d H:i:s"),
	// 				);
	// 				$this->db->where('pro_id', $id);
	// 				$this->db->where('user_role', FALSE);
	// 				$this->db->where('uacc_id', $pro_lead);
	// 				$this->db->update('project_members', $update_leader_data);
	// 			}else{
	// 				//If new Team leader then insert new record
	// 				$member_data[] = array(
	// 					'pro_id' => $id,
	// 					'uacc_id' => $pro_lead,
	// 					'user_role' => 1,
	// 					'status' => TRUE,
	// 					'created_by' => $current_user_id,
	// 					'updated_by' => $current_user_id,
	// 					'created_date' => date("Y-m-d H:i:s"),
	// 					'updated_date' => date("Y-m-d H:i:s"),
	// 					"is_delete" => FALSE,
	// 				);
	// 			}
	// 		}
	// 		//Bulk Insert team leader entry
	// 		if($member_data){
	// 			$this->db->insert_batch('project_members', $member_data);
	// 		}
	// 	}
	// 	if(!empty($id) && !empty($_POST['milestone_name'])){ //Update multiple milestones
	// 		// $this->db->where('project_id', $id);
	// 		// $this->db->delete('project_milestones');
						  
	// 		$milestoneCount = count($_POST['milestone_name']); //Count all value.
	// 		for($i= 0; $i < $milestoneCount; $i++) { 
	// 			$milestoneDataArry[] = array(
	// 				'project_id' => $id,
	// 				'milestone_name' => $_POST['milestone_name'][$i],
	// 				'milestone_duration' => $_POST['duration'][$i],
	// 				// 'payment_release' => $_POST['payment_release'][$i],
	// 				'status' => TRUE,
	// 				'created_by' => $current_user_id,
	// 				'updated_by' => $current_user_id,
	// 				'created_date' => date("Y-m-d H:i:s"),
	// 				'updated_date' => date("Y-m-d H:i:s"),
	// 				"is_delete" => FALSE,
	// 			);
	// 		}
	// 		if($milestoneDataArry){
	// 			$this->db->insert_batch('project_milestone', $milestoneDataArry);
	// 		}
	// 		if(!empty($id) && !empty($_POST['sprint_name'])){ //Update multiple sprints
	// 			// $this->db->where('project_id', $id);
	// 			// $this->db->delete('project_sprints');
							
	// 			$sprintCount = count($_POST['sprint_name']); //Count all value.
	// 			for ($i= 0; $i < $sprintCount; $i++) { 
	// 				$sprintDataArry[] = array(
	// 					'project_id' => $id,
	// 					'milestone_id' => $_POST['milestone_id'][$i],
	// 					'sprint_name' => $_POST['sprint_name'][$i],
	// 					'duration' => $_POST['duration'][$i],
	// 					'start_date' => $_POST['start_date'][$i],
	// 					'end_date' => $_POST['end_date'][$i],
	// 					// 'payment_release' => $_POST['payment_release'][$i],
	// 					'status' => TRUE,
	// 					'created_by' => $current_user_id,
	// 					'updated_by' => $current_user_id,
	// 					'created_date' => date("Y-m-d H:i:s"),
	// 					'updated_date' => date("Y-m-d H:i:s"),
	// 					"is_delete" => FALSE,
	// 				);
	// 			}

	// 			/* Bulk insert multiple sprint record */
	// 			if($sprintDataArry){
	// 				$this->db->insert_batch('project_sprints', $sprintDataArry);
	// 			}
	// 		}
	// 	}


	// 	//Insert project lead as a project member
	// 	// if(!empty($project_lead_get && $id)){
	// 	// 	foreach ($project_lead_get as $key => $pro_lead) {
	// 	// 		$member_data[] = array(
	// 	// 			'pro_id' => $id,
	// 	// 			'uacc_id' => $pro_lead,
	// 	// 			'user_role' => 1,
	// 	// 			'status' => TRUE,
	// 	// 			'created_by' => $current_user_id,
	// 	// 			'updated_by' => $current_user_id,
	// 	// 			'created_date' => date("Y-m-d H:i:s"),
	// 	// 			'updated_date' => date("Y-m-d H:i:s"),
	// 	// 			"is_delete" => FALSE,
	// 	// 		);
	// 	// 	}
	// 	// 	if($member_data){
	// 	// 		$this->db->insert_batch('project_members', $member_data);
	// 	// 	}
	// 	// }
	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$this->auth->set_error_message("Error into updating data");
	// 		$return_value = FALSE;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$return_value = TRUE;
	// 	}
	// 	return $return_value;
	// }

	public function put($id = NULL) {
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];

		$this->db->trans_begin();
		$project_start_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_start_date"))->format("Y-m-d");
		$project_expected_end_date = DateTime::createFromFormat('d-m-Y', $this->input->post("project_expected_end_date"))->format("Y-m-d");
		$publish_status = ( isset($_POST['publish_status']) && $_POST['publish_status'] == 1) ? TRUE :FALSE;
		$is_billable = ( isset($_POST['is_billable']) && $_POST['is_billable'] == 1) ? TRUE :FALSE;
		$project_lead_get = $this->input->post("project_lead");
		$margin_up_to_thirty = isset($_POST['margin_up_to_thirty']) ? $_POST['margin_up_to_thirty'] : 0;
		$margin_up_to_twenty = isset($_POST['margin_up_to_twenty']) ? $_POST['margin_up_to_twenty'] : 0;
		$margin_up_to_ten = isset($_POST['margin_up_to_ten']) ? $_POST['margin_up_to_ten'] : 0;
		$project_complete_status = isset($_POST['project_complete_status']) ? $_POST['project_complete_status'] : 0;

		$margin_over = 100;
		$project_lead = implode(',',$project_lead_get);

		//Update project details

		$data = array(
			"project_description" => htmlspecialchars($this->input->post("project_description")),
			"project_start_date" => $project_start_date,
			"project_expected_end_date" => $project_expected_end_date,
			"client_name" => $this->input->post("client_name"),
			"project_lead" => $project_lead,
			"project_budget" => $this->input->post("project_budget"),
			"est_hours" => $this->input->post("estimated_hrs"),
			"margin_up_to_thirty" => $margin_up_to_thirty,
			"margin_up_to_twenty" => $margin_up_to_twenty,
			"margin_up_to_ten" => $margin_up_to_ten,
			"project_completed_status" => $project_complete_status,
			"margin_over" => $margin_over,
			"publish_status" => $publish_status,
			"is_billable" => $is_billable,
			"cr_hour_rate" => $this->input->post("cr_hour_rate"),
			"warranty_period" => $this->input->post("warranty_period"),
			"uat_period" => $this->input->post("uat_period"),
			"account_manager_id" => $this->input->post("account_manager_id"),
			"status" => TRUE,
			"project_updated_by" => $current_user_id,
			"project_update_date" => date("Y-m-d H:i:s"),
		);
		if(!isset($_POST['is_details']) && empty($_POST['is_details'])){
			$data['project_name'] = trim($this->input->post("project_name"));
		}

		$get_project_data = get_project_data($id);
		if($get_project_data){
			$project_slug = $get_project_data->slug;
			if(empty($project_slug)){
				$project_name = trim($get_project_data->project_name);
				$slug = preg_replace('/\s+/', '-', $project_name);
				$pro_slug = strtolower($slug);
				$data['slug'] = $pro_slug;
			}
		}

		$this->db->where('project_id', $id);
		$this->db->update('project_master', $data);

		//Get Project lead user from project
		$all_member = $this->get_project_memberid($id, TRUE);
		if($all_member){
			foreach ($all_member as $key => $all_member_value){
				$all_member_array[] = $all_member_value['uacc_id'];
			}
		}

		//Get only project members form project
		$only_members = $this->get_project_memberid($id, FALSE);
		if($only_members){
			foreach ($only_members as $key => $only_members_value){
				$only_members_array[] = $only_members_value['uacc_id'];
			}
		}

		//delete previous member record
		// $this->db->where('pro_id', $id);
		// $this->db->where('user_role', 1);
		// $this->db->delete('project_members');

		//update project lead as a project member
		if(!empty($project_lead_get && $id)){
			$pro_lead_inactive = array(
				'status' => FALSE,
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('pro_id', $id);
			$this->db->where('user_role', 1);
			$this->db->update('project_members', $pro_lead_inactive);

			foreach ($project_lead_get as $key => $pro_lead) {
				//if team leader found already then update team leader data
				if (in_array($pro_lead, $all_member_array)){
					$update_leader_data = array(
						'status' => TRUE,
						"updated_by" => $current_user_id,
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->where('pro_id', $id);
					$this->db->where('user_role', 1);
					$this->db->where('uacc_id', $pro_lead);
					$this->db->update('project_members', $update_leader_data);
				}elseif(in_array($pro_lead, $only_members_array)){
					$update_leader_data = array(
						'status' => TRUE,
						'user_role' => TRUE,
						"updated_by" => $current_user_id,
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->where('pro_id', $id);
					$this->db->where('user_role', FALSE);
					$this->db->where('uacc_id', $pro_lead);
					$this->db->update('project_members', $update_leader_data);
				}else{
					//If new Team leader then insert new record
					$member_data[] = array(
						'pro_id' => $id,
						'uacc_id' => $pro_lead,
						'user_role' => 1,
						'status' => TRUE,
						'created_by' => $current_user_id,
						'updated_by' => $current_user_id,
						'created_date' => date("Y-m-d H:i:s"),
						'updated_date' => date("Y-m-d H:i:s"),
						"is_delete" => FALSE,
					);
				}
			}
			//Bulk Insert team leader entry
			if($member_data){
				$this->db->insert_batch('project_members', $member_data);
			}
		}
		// if(!empty($id) && !empty($_POST['sprint_name'])){ //Update multiple sprints+
		// 	foreach ($_POST['sprint_name'] as $key => $value) {
		// 			$sprintCount = count($_POST['sprint_name']); // Count all value.
		// 			for ($i= 0; $i < $sprintCount; $i++) { 
		// 				$sprintDataArry[] = array(
		// 					'project_id' => $id,
		// 					'sprint_name' => $_POST['sprint_name'][$i],
		// 					'duration' => $_POST['duration'][$i],
		// 					'payment_release' => $_POST['payment_release'][$i],
		// 					'status' => TRUE,
		// 					'created_by' => $current_user_id,
		// 					'updated_by' => $current_user_id,
		// 					'created_date' => date("Y-m-d H:i:s"),
		// 					'updated_date' => date("Y-m-d H:i:s"),
		// 					'is_delete' => FALSE,
		// 				);
		// 				if(check_sprint_exist($_POST['sprint_id'][$i])){
		// 					// Assuming 'id' is the field to determine which rows to update
		// 					$this->db->update_batch('project_sprints', $sprintDataArry, $_POST['sprint_id'][$i]);
		// 				}else{
		// 					$this->db->insert_batch('project_sprints', $sprintDataArry);
		// 				}
		// 			}
		// 			/* Bulk update multiple sprint records */
					
				
		// 	}
		// }
		if (!empty($id) && !empty($_POST['sprint_name'])) {
			// Initialize the arrays
			$updateData = array();
			$insertData = array();
		
			$sprintCount = count($_POST['sprint_name']); // Count all values
		
			for ($i = 0; $i < $sprintCount; $i++) {
				$sprintData = array(
					'project_id' => $id,
					'sprint_name' => $_POST['sprint_name'][$i],
					'duration' => $_POST['duration'][$i],
					'payment_release' => $_POST['payment_release'][$i],
					'status' => TRUE,
					'created_by' => $current_user_id,
					'updated_by' => $current_user_id,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					'is_delete' => FALSE,
				);
		
				if (check_sprint_exist($_POST['sprint_id'][$i])) {
					$sprintData['id'] = $_POST['sprint_id'][$i];
					$updateData[] = $sprintData;
				} else {
					$insertData[] = $sprintData;
				}
			}
		
			// Bulk update multiple sprint records
			if (!empty($updateData)) {
				$this->db->update_batch('project_sprints', $updateData, 'id');
			}
			if (!empty($insertData)) {
				$this->db->insert_batch('project_sprints', $insertData);
			}
		}
		
		


		//Insert project lead as a project member
		// if(!empty($project_lead_get && $id)){
		// 	foreach ($project_lead_get as $key => $pro_lead) {
		// 		$member_data[] = array(
		// 			'pro_id' => $id,
		// 			'uacc_id' => $pro_lead,
		// 			'user_role' => 1,
		// 			'status' => TRUE,
		// 			'created_by' => $current_user_id,
		// 			'updated_by' => $current_user_id,
		// 			'created_date' => date("Y-m-d H:i:s"),
		// 			'updated_date' => date("Y-m-d H:i:s"),
		// 			"is_delete" => FALSE,
		// 		);
		// 	}
		// 	if($member_data){
		// 		$this->db->insert_batch('project_members', $member_data);
		// 	}
		// }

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
	public function delete($id = NULL) {
		
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$sql_select = array("t1.pg_id");
			$this->db->select($sql_select);
			$this->db->from('project_grading t1');
			$this->db->join('project_master t2', 't1.project_id = t2.project_id');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.project_id', $id);

			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Garde exists in " . $this->cnt["short_title"]);
				return FALSE;
			}

			$data = array(
				"project_update_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('project_id', $id);
			$this->db->update('project_master', $data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Required parameter is not found");
			return FALSE;
		}
	}

	private function _get_datatables_query($isAllowEdit=NULL) {
		$currentUserId = $this->current_user["uacc_id"];
		if($isAllowEdit){
			$sql_select = array('t1.*, CONCAT(t2.first_name, " ", t2.last_name) AS project_lead_name, (SELECT COUNT(*) FROM project_members WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE ) AS member_count, (SELECT COUNT(*) FROM project_members WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE AND `user_role` = TRUE ) AS leader_count, (SELECT COUNT(*) FROM project_crs WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE ) AS cr_count , `t4`.`total_actual_cost` AS Actual_cost , `t4`.`total_ideal_cost` AS Ideal_cost');
			$this->db->join('project_members t3', 't1.project_id = t3.pro_id AND t3.user_role = 1 AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
			$this->db->join('user_accounts t2', 't3.uacc_id = t2.uacc_id', "LEFT");
			$this->db->join('project_ideal_actual_cost t4', 't1.project_id = t4.project_id', "LEFT");
			
		}else{
			$sql_select = array('t1.*, (SELECT COUNT(*) FROM project_members WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE ) AS member_count, (SELECT COUNT(*) FROM project_crs WHERE `pro_id` = `t1`.`project_id` AND `status` = TRUE AND `is_delete` = FALSE ) AS cr_count');
			$this->db->join('project_members t3', 't1.project_id = t3.pro_id', "INNER JOIN");
			$this->db->where('t3.uacc_id', $currentUserId);
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
		}

		$this->db->select($sql_select);
		$this->db->from($this->table. ' t1');
		$this->db->where('t1.is_delete', FALSE);
		
		//on checkbox checked Archived record display
		if(!empty($_POST['filter_checkbox']) && $isAllowEdit){
			$this->db->group_start();
			$this->db->where('t1.status', FALSE);
			//$this->db->or_where('t1.status', FALSE);
			$this->db->group_end();
		}else{
			$this->db->group_start();
			$this->db->where('t1.status', TRUE);
			$this->db->or_where('t1.status', NULL);
			$this->db->group_end();
		}

		//for date range filter
		if(isset($_POST['start_range']) && !empty($_POST['start_range']) && isset($_POST['end_range']) && !empty($_POST['end_range'])){
			$start_range = date("Y-m-d", strtotime($_POST['start_range']));
			$end_range = date("Y-m-d", strtotime($_POST['end_range']));
			$this->db->group_start();
			$this->db->where('t1.project_start_date >=', $start_range);
			$this->db->where('t1.project_start_date <=', $end_range);
			$this->db->group_end();
		}

		$this->db->group_by('t1.project_id');
		
		$i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like('t1.'.$item, $_POST['search']['value']);
				} else {
					$this->db->or_like('t1.'.$item, $_POST['search']['value']);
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
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables($isAllowEdit=NULL) {
		$this->_get_datatables_query($isAllowEdit);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		//print_r($this->db->last_query());
		//exit;
		return $query->result();
	}

	function count_filtered($isAllowEdit=NULL) {
		$this->_get_datatables_query($isAllowEdit);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all($isAllowEdit=NULL) {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	/**
	 * get project member using project id
	 * Get Two paramater first: project id, second user role: True-Project Lead, False-member
	 */
	public function get_project_memberid($pro_id=NULL, $user_role=FALSE){
		$return_data=array();
		if($pro_id){
			$this->db->select('t1.uacc_id');
			$this->db->from('project_members t1');
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.pro_id', $pro_id);
			if($user_role){
				$this->db->where('t1.user_role', TRUE);
			}else{
				$this->db->where('t1.user_role', FALSE);
			}
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	/**
	 * Get Project member details
	 */
	public function get_project_member($pro_id=NULL, $index=NULL){
		$return_data = array();
		if($pro_id){
			$this->db->select('t1.id, t1.uacc_id, t1.user_role, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS member_name, t4.desg_name');
			$this->db->from('project_members t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
			$this->db->join('user_desg t4', 't3.uacc_ext_designation = t4.desg_id', "inner join");
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.pro_id', $pro_id);
			 if($index){
			 	$this->db->order_by('t2.first_name', 'ASC');	
			 }else{
				$this->db->order_by('t1.user_role', 'DESC');
				$this->db->order_by('t4.desg_id', 'ASC');
				$this->db->order_by('t2.first_name', 'ASC');
			}
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	/**
	 * Insert project member data
	 */
	public function post_project_member(){
		$all_member_array = array();
		$get_member_array = array();
		$pro_leads_array = array();
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];
			
			//insert project member
			if(isset($_POST['pro_id']) && !empty($_POST['pro_id'])){
				$user_data = json_decode($this->input->post("store_member_data"));
				$pro_id =  trim($_POST['pro_id']);

				//get all project memebers list using project id from project_members table
				$all_member = $this->get_project_memberid($pro_id, FALSE);
				if($all_member){
					foreach ($all_member as $key => $all_member_value){
						$all_member_array[] = $all_member_value['uacc_id'];
					}
				}

				//Get project lead user from project members
				$get_pro_leads = $this->get_project_memberid($pro_id, TRUE);
				if($get_pro_leads){
					foreach ($get_pro_leads as $key => $leads_value){
						$pro_leads_array[] = $leads_value['uacc_id'];
					}
				}
			
				//Get post data of project member
				if(!empty($user_data)){
					foreach ($user_data as $key => $user_value) {
						//check
						$user_id_get = $user_value->uacc_id;
						$get_member_array[] = $user_id_get;//store post user id
						//check if user is already member then make update user active else insert new project member entry
						if (in_array($user_id_get, $all_member_array)){
							//Update project member and make status Active
							$update_project_member_record[] = array(
								'uacc_id' => $user_id_get,
								'status' => TRUE,
								'updated_by' => $current_user,
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}elseif(in_array($user_id_get, $pro_leads_array)){
							//Update project leaders and make status Active
							$update_project_member_record[] = array(
								'uacc_id' => $user_id_get,
								'status' => TRUE,
								'updated_by' => $current_user,
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}else{
							//record insert share user detail in project member table
							$insert_project_member_record[] = array(
								'pro_id' => $pro_id,
								'uacc_id' => $user_id_get,
								'user_role' => FALSE,
								'status' => TRUE,
								"created_by" => $current_user,
								'updated_by' => $current_user,
								'created_date' => date("Y-m-d H:i:s"),
								'updated_date' => date("Y-m-d H:i:s"),
								"is_delete" => FALSE,
							);
						}
					}
					//insert record of project member
					if(!empty($insert_project_member_record)){
						$this->db->insert_batch('project_members', $insert_project_member_record);	
					}

					//Update record of project master
					if(!empty($update_project_member_record)){
						$this->db->update_batch('project_members', $update_project_member_record,'uacc_id');
					}

					//Make different between user that already user and new user
					$member_diff = array_intersect($all_member_array, $get_member_array);
					$member_inactive_list=array_diff($all_member_array,$member_diff);
					
					//Inactive user when user remove from list
					if($member_inactive_list){
						foreach ($member_inactive_list as $key => $uacc_id_inactive) {
							$inactive_user_record[] = array(
								'uacc_id' => $uacc_id_inactive,
								'status' => FALSE,
								'updated_by' => $current_user,
								'updated_date' => date("Y-m-d H:i:s"),
							);
						}
						//Update user and make user status is inactive
						$this->db->update_batch('project_members', $inactive_user_record,'uacc_id');
					}
				}else{
					$pro_lead_inactive = array(
						'status' => FALSE,
						"updated_by" => $current_user_id,
						"updated_date" => date("Y-m-d H:i:s"),
					);
					$this->db->where('pro_id', $pro_id);
					$this->db->where('user_role', 0);
					$this->db->update('project_members', $pro_lead_inactive);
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
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}

	/**
	 * Get All project members details
	 */
	public function get_all_members_details($pro_id=NULL){
		$return_data = array();
		if($pro_id){
			$this->db->select('t1.*, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS member_name, t4.desg_name, t5.project_name, (SELECT COUNT(*) FROM project_members
			WHERE `pro_id` = '.$pro_id.' AND `status` = TRUE AND `is_delete` = FALSE ) AS member_count');
			$this->db->from('project_members t1');
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
			$this->db->join('user_desg t4', 't3.uacc_ext_designation = t4.desg_id', "inner join");
			$this->db->join('project_master t5', 't1.pro_id = t5.project_id', "inner join");
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t1.pro_id', $pro_id);
			$this->db->order_by('t1.user_role', 'DESC');
			$this->db->order_by('t4.desg_id', 'ASC');
			$this->db->order_by('t2.first_name', 'ASC');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}

	/**
	 * Update project publish status
	 */
	public function update_publish_status(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];

			if(!empty($_POST['pro_id'])){
				$pro_id = $_POST['pro_id'];
				$publish_status = ( isset($_POST['publish_status']) && $_POST['publish_status'] == 1) ? TRUE :FALSE;

				$data = array(
					"publish_status" => $publish_status,
					"project_updated_by" => $current_user,
					"project_update_date" => date("Y-m-d H:i:s"),
				);

				$this->db->where('project_id', $pro_id);
				$this->db->update('project_master', $data);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into updating data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
				return $return_value;
			}
		} catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	//billable status
	public function update_billable_status(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];
			
			if(!empty($_POST['pro_id'])){
				$pro_id = $_POST['pro_id'];
				$is_billable = ( isset($_POST['is_billable']) && $_POST['is_billable'] == 1) ? TRUE :FALSE;

				$data = array(
					"is_billable" => $is_billable,
					"project_updated_by" => $current_user,
					"project_update_date" => date("Y-m-d H:i:s"),
				);

				$this->db->where('project_id', $pro_id);
				$this->db->update('project_master', $data);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into updating data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
				return $return_value;
			}
		} catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	/**
	 * Inactive User, user remove from project list
	 */
	public function inactive_project_member(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];

			if(!empty($_POST['pro_id']) && !empty($_POST['uacc_id'])){
				$pro_id = $_POST['pro_id'];
				$uacc_id = $_POST['uacc_id'];

				$data = array(
					"status" => FALSE,
					"updated_by" => $current_user,
					"updated_date" => date("Y-m-d H:i:s"),
				);

				$this->db->where('pro_id', $pro_id);
				$this->db->where('uacc_id', $uacc_id);
				$user_inactive = $this->db->update('project_members', $data);

				if($user_inactive){
					//Remove all document sharing details from document sharing when user remove from project member
					$get_doc_ids = $this->get_user_share_doc_details($pro_id);
					//Delete user document sharing entry from document sharing
					if($get_doc_ids){
						$this->db->where('to_uacc_id', $uacc_id);
						$this->db->where_in('doc_id', $get_doc_ids);
						$this->db->delete('document_shares');
					}
				}

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into updating data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
				return $return_value;
			}
		} catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	/**
	 * Inactive User, user remove from project list
	 */
	public function active_project_member(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user = $this->current_user["uacc_id"];

			if(!empty($_POST['pro_id']) && !empty($_POST['uacc_id'])){
				$pro_id = $_POST['pro_id'];
				$uacc_id = $_POST['uacc_id'];

				$data = array(
					"status" => TRUE,
					"updated_by" => $current_user,
					"updated_date" => date("Y-m-d H:i:s"),
				);

				$this->db->where('pro_id', $pro_id);
				$this->db->where('uacc_id', $uacc_id);
				$this->db->update('project_members', $data);
				

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into updating data");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
				return $return_value;
			}
		} catch(Exception $e){
			$this->db->trans_rollback();
		}
	}

	//Remove all sharing detail from specific user
	public function get_user_share_doc_details($pro_id = NULL){
		$return_data = array();
		if($pro_id){
			$this->db->select('t1.id');
			$this->db->from('document_masters t1');
			$this->db->where('t1.pro_id', $pro_id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$get_doc_data = $sql_query->result_array();
				foreach ($get_doc_data as $key => $value) {
					$return_data[] = $value['id'];
				}
			}	
		}
		return $return_data;
	}
}
