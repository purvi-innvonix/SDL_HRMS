<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Group_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		// $this->cnt_settings = $this->config->item("cnt_settings");
		// $this->cnt = $this->cnt_settings["cnt_4"];
		// $this->child = $this->cnt["child"];

		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_12_7";
		$this->cnt = $this->cnt_settings['cnt_12']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
	}

	public function post() {
		$this->db->trans_begin();
		$user_data = array(
			'ugrp_desc' => $_POST['ugrp_desc'],
			'ugrp_name' => $_POST['ugrp_name'],
			"ugrp_admin" => ((isset($_POST["ugrp_admin"]) && intval($_POST["ugrp_admin"]) === intval(1) ? TRUE : FALSE)),
			"ugrp_default" => ((isset($_POST["ugrp_default"]) && intval($_POST["ugrp_default"]) === intval(1) ? TRUE : FALSE)),
			"is_delete" => FALSE,
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"created_by" => $this->current_user["uacc_id"],
		);
		if ($this->db->insert("user_groups", $user_data)) {
			$group_id = $this->db->insert_id();
			$upriv_groups = array();
			if (isset($_POST['upriv_groups']) && !empty($_POST['upriv_groups']) && count($_POST['upriv_groups']) > 0) {
				foreach ($_POST['upriv_groups'] as $key => $value) {
					$can_view = FALSE;
					$can_add = FALSE;
					$can_update = FALSE;
					$can_delete = FALSE;
					if ($this->auth->is_privilege_exits($key)) {
						if (is_array($value) && !empty($value) && count($value) > 0) {
							foreach ($value as $upriv_key => $upriv_value) {
								if (intval($upriv_value) === $this->load->get_var("can_view")) {
									$can_view = TRUE;
								}
								if (intval($upriv_value) === $this->load->get_var("can_add")) {
									$can_add = TRUE;
								}
								if (intval($upriv_value) === $this->load->get_var("can_update")) {
									$can_update = TRUE;
								}
								if (intval($upriv_value) === $this->load->get_var("can_delete")) {
									$can_delete = TRUE;
								}
							}
							$upriv_groups[] = array(
								"upriv_groups_ugrp_fk" => $group_id,
								"upriv_groups_upriv_fk" => $key,
								"can_view" => $can_view,
								"can_add" => $can_add,
								"can_update" => $can_update,
								"can_delete" => $can_delete,
								"created_by" => $this->current_user["uacc_id"],
								"is_delete" => FALSE,
								"created_date" => date("Y-m-d H:i:s"),
								"updated_date" => date("Y-m-d H:i:s"),
							);
						}
					}
				}

				if (isset($upriv_groups) && !empty($upriv_groups) && count($upriv_groups) > 0) {
					$this->db->insert_batch('user_privilege_groups', $upriv_groups);
				}
			}

			//Update default role
			if(intval($_POST["ugrp_default"]) === intval(1)){
				//make all default value make 0
				$default_data = array(
					"ugrp_default" => FALSE,
					"updated_date" => date("Y-m-d H:i:s"),
					"updated_by" => $this->current_user["uacc_id"],
				);
				$this->db->where("ugrp_default", TRUE);
				if ($this->db->update("user_groups", $default_data)) {
					$active_default_data = array(
						"ugrp_default" => TRUE,
						"updated_date" => date("Y-m-d H:i:s"),
						"updated_by" => $this->current_user["uacc_id"],
					);
					$this->db->where("ugrp_id", $group_id);
					$this->db->update("user_groups", $user_data);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inseting " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message($this->cnt["short_title"] . " has been inserted");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into inseting " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	function put($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();
			$user_data = array(
				'ugrp_desc' => $_POST['ugrp_desc'],
				'ugrp_name' => $_POST['ugrp_name'],
				"ugrp_admin" => ((isset($_POST["ugrp_admin"]) && intval($_POST["ugrp_admin"]) === intval(1) ? TRUE : FALSE)),
				"ugrp_default" => ((isset($_POST["ugrp_default"]) && intval($_POST["ugrp_default"]) === intval(1) ? TRUE : FALSE)),
				"is_delete" => FALSE,
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where("ugrp_id", $id);
			if ($this->db->update("user_groups", $user_data)) {
				$upriv_groups = array();
				$this->db->delete('user_privilege_groups', array('upriv_groups_ugrp_fk' => $id));
				if (isset($_POST['upriv_groups']) && !empty($_POST['upriv_groups']) && count($_POST['upriv_groups']) > 0) {
					foreach ($_POST['upriv_groups'] as $key => $value) {
						$can_view = FALSE;
						$can_add = FALSE;
						$can_update = FALSE;
						$can_delete = FALSE;
						if ($this->auth->is_privilege_exits($key)) {
							if (is_array($value) && !empty($value) && count($value) > 0) {
								foreach ($value as $upriv_key => $upriv_value) {
									if (intval($upriv_value) === $this->load->get_var("can_view")) {
										$can_view = TRUE;
									}
									if (intval($upriv_value) === $this->load->get_var("can_add")) {
										$can_add = TRUE;
									}
									if (intval($upriv_value) === $this->load->get_var("can_update")) {
										$can_update = TRUE;
									}
									if (intval($upriv_value) === $this->load->get_var("can_delete")) {
										$can_delete = TRUE;
									}
								}
								$upriv_groups[] = array(
									"upriv_groups_ugrp_fk" => $id,
									"upriv_groups_upriv_fk" => $key,
									"can_view" => $can_view,
									"can_add" => $can_add,
									"can_update" => $can_update,
									"can_delete" => $can_delete,
									"created_by" => $this->current_user["uacc_id"],
									"updated_by" => $this->current_user["uacc_id"],
									"is_delete" => FALSE,
									"created_date" => date("Y-m-d H:i:s"),
									"updated_date" => date("Y-m-d H:i:s"),
								);
							}
						}
					}

					if (isset($upriv_groups) && !empty($upriv_groups) && count($upriv_groups) > 0) {
						$this->db->insert_batch('user_privilege_groups', $upriv_groups);
					}
				}

				//Update default role
				if(intval($_POST["ugrp_default"]) === intval(1)){
					//make all default value make 0
					$default_data = array(
						"ugrp_default" => FALSE,
						"updated_date" => date("Y-m-d H:i:s"),
						"updated_by" => $this->current_user["uacc_id"],
					);
					$this->db->where("ugrp_default", TRUE);
					if ($this->db->update("user_groups", $default_data)) {
						$active_default_data = array(
							"ugrp_default" => TRUE,
							"updated_date" => date("Y-m-d H:i:s"),
							"updated_by" => $this->current_user["uacc_id"],
						);
						$this->db->where("ugrp_id", $id);
						$this->db->update("user_groups", $user_data);
					}
				}

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Error into updating " . $this->cnt["short_title"]);
					return FALSE;
				} else {
					$this->db->trans_commit();
					$this->auth->set_status_message($this->cnt["short_title"] . " has been updated");
					return TRUE;
				}
			} else {
				$this->auth->set_error_message("Error into inseting " . $this->cnt["short_title"]);
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$sql_select = array("t1.ugrp_id");
			$this->db->select($sql_select);
			$this->db->from('user_groups t1');
			$this->db->join('user_group_users t2', 't1.ugrp_id = t2.ugrpu_ugrp_fk');
			$this->db->join('user_accounts t3', 't2.ugrpu_uacc_fk = t3.uacc_id');
			$this->db->where('t3.uacc_active', TRUE);
			$this->db->where('t1.ugrp_id', $id);

			$sql_result_set = $this->db->get();
			if ($sql_result_set->num_rows() > 0) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Employee exists in " . $this->cnt["short_title"]);
				return FALSE;
			}
			//return $this->db->last_query();

			$user_data = array(
				'is_delete' => TRUE,
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where('ugrp_id', $id);
			$this->db->update('user_groups', $user_data);

			$user_data = array(
				'is_delete' => TRUE,
				"updated_date" => date("Y-m-d H:i:s"),
				"updated_by" => $this->current_user["uacc_id"],
			);
			$this->db->where('upriv_groups_ugrp_fk', $id);
			$this->db->update('user_privilege_groups', $user_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into removeing " . $this->cnt["short_title"]);
				return FALSE;
			} else {
				$this->db->trans_commit();
				$this->auth->set_status_message($this->cnt["short_title"] . " has been removed");
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing " . $this->cnt["short_title"]);
			return FALSE;
		}
	}

	function get_user_by_role($group_id){
		if (isset($group_id) && !is_null($group_id)) {
			$sql_select = array("t1.*","t3.*","t4.*");
			$this->db->select($sql_select);
			$this->db->from('user_group_users t1');
			$this->db->join('user_accounts t3', 't1.ugrpu_uacc_fk = t3.uacc_id', "inner join");
			$this->db->join('user_accounts_extrainfo t2', 't3.uacc_id = t2.uacc_id', "inner join");
			$this->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "inner join");
			$this->db->where('t1.ugrpu_ugrp_fk', $group_id);
			$this->db->where('t3.uacc_active', TRUE);
			$this->db->order_by("t3.first_name", "asc");
			$sql_result_set = $this->db->get();
			//print_r($this->db->last_query());exit;
			return $sql_result_set->result_array();
		}
	}

	function get_default_role($id=NULL){
		$return_data = NULL;
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->from('user_groups t1');
		$this->db->where('t1.ugrp_default', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		if($id){
			$this->db->where_not_in('t1.ugrp_id', $id);
		}
		$sql_query_set = $this->db->get();
		if ($sql_query_set->num_rows() > 0) {
			$return_data = $sql_query_set->row();
		}
		return $return_data;
	}

	function removeRole_count($uaccId = NULL)
	{
		$this->db->select('ugrpu_id');
		$this->db->from('user_group_users');
		$this->db->where('ugrpu_uacc_fk', $uaccId);
		$this->db->where('is_delete', FALSE);
		return $this->db->count_all_results();
	}

	function romoveRole_delete($uaccId = NULL,$ugrpId = NULL)
	{
		$this->db->where('ugrpu_uacc_fk', $uaccId);
		$this->db->where('ugrpu_ugrp_fk', $ugrpId);
		return $this->db->delete('user_group_users');
		//return TRUE;
	}

	function put_attribute_privilege($id = NULL,$user_data) {
		if (isset($id) && !is_null($id)) {
			$this->db->where('upriv_id', $id);
			$this->db->update('user_privileges', $user_data);
			if ($this->db->affected_rows() == 1) {
				$this->auth->set_status_message("Privilege has been updated");
				return TRUE;
			} else {
				$this->auth->set_error_message("Error into updateing privilege");
				return FALSE;
			}
		} else {
			$this->auth->set_error_message("Error into updateing privilege");
			return FALSE;
		}
	}


	function put_privilage_data() {
		if (isset($_POST['data_id']) && !empty($_POST['data_id'])) {
			$id = NULL;
			$user_data = array();
			$id = $_POST['data_id'];
			$user_data = array(
				'view_info' => $_POST['view_info'],
				'delete_info' => $_POST['delete_info'],
				'update_info' => $_POST['update_info'],
				'insert_info' => $_POST['insert_info']
			);
			$this->db->where('upriv_id', $id);
			$this->db->update('user_privileges', $user_data);
			$this->auth->set_status_message("Privilege has been updated");
			return TRUE;
		}	
	}
	public function get_privilage_data(){
		$data_id = $_POST['data_id'];
		$output_data = array();
		$this->db->select('*');
		$this->db->from('user_privileges');
		$this->db->where('upriv_id', $data_id);
		$sql_query_set = $this->db->get();
		if($sql_query_set->num_rows() > 0){
			$return_data = $sql_query_set->row();
			return $return_data;
		}else{
			return FALSE;
		}
	}		
}
