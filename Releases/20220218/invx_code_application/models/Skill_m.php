<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Skill_m extends CI_Model {

    public function __construct() {
        parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_28";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
        $this->message = NULL;
        
        $this->load->database();
    }
	
	//click caret sign get all data
    public function index() {
		$uacc_id = trim($this->input->post("uacc_id"));
		$return_data = array();
		$this->db->select("t2.name, t1.experience, t1.rating, t1.deleted_date");
		$this->db->from('skill_user_masters t1');
		$this->db->join('skill_masters t2', 't1.skill_id = t2.id', "LEFT");
		$this->db->where("t1.status", TRUE);
		$this->db->where('t1.uacc_id', $uacc_id);
		$this->db->where("t2.is_delete", FALSE);
		$sql_query = $this->db->get();	
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;	
	} //End this function

	//check user exist or not
	public function is_exits() {
		$uacc_id = trim($this->input->post("uacc_id"));
		$return_value = FALSE;
		$this->db->from('skill_user_masters t1');
		$this->db->where("t1.uacc_id", $uacc_id);
		$this->db->where("t1.status", TRUE);
		if ($this->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
		return $return_value;
	} //end

	//insert master skill
	public function post() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$name = trim($this->input->post("name"));
			$dep_id = $this->input->post("dep_id");
			$description = (isset($_POST['description'])) ? $_POST['description'] : NULL;

			$skill_data = array(
				"name" => ucfirst($name),
				"dep_id" => $dep_id,
				"description" => ucfirst($description),
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->insert("skill_masters", $skill_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		}catch (Exception $e) {
			$this->db->trans_rollback();
		}
	}//end

	//get all skill listing
	public function get_skill_listing($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.id', $id);
		}
		$this->db->order_by("t1.id", "desc");
		$this->db->from('skill_masters t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} //end

	//update master skill
	public function put($id = NULL){
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
			$current_user_id = $this->current_user["uacc_id"];
			$name = trim($this->input->post("name"));
			$dep_id = $this->input->post("dep_id");
			$description = (isset($_POST['description'])) ? trim($_POST['description']) : NULL;

			$skill_data = array(
				"name" => ucfirst($name),
				"dep_id" => $dep_id,
				"description" => ucfirst($description),
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			
            $this->db->where('id', $id);
			$this->db->update('skill_masters', $skill_data);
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
	} //end

	//delete master skill 
	public function delete($id = NULL) {
		if(!empty($id)){
			$this->db->select('t1.id');
			$this->db->from('skill_masters t1');
			$this->db->where('t1.id', $id);
			$this->db->where('t1.is_skill_added', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnId = $sql_query->result();
			}
			if(!empty($returnId)){
				$skill_data = array(
					"updated_by" => $this->current_user["uacc_id"],
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => TRUE,
				);
				$this->db->where('id', $id);
				$this->db->update('skill_masters', $skill_data);

				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Server encounter an error");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			} else {
				$this->auth->set_error_message("This skill is already added by user so not deleted");
				return FALSE;
			}
		}
	} //end

	//datatable master code start
	var $table = 'skill_masters';
	var $column_order = array('name', 'dept_name','','created_date');
	var $column_search = array('name', 'dept_name');
	var $order = array('created_date' => 'desc'); 

	private function _get_datatables_query() {
		$this->db->select('t1.*,t2.dept_name');
		$this->db->join('user_dept t2', 't1.dep_id = t2.dept_id', "left");
		$this->db->from($this->table. ' t1');
		$this->db->where('t1.is_delete', false);
		$this->db->where('t1.status', true);
		
		$i = 0;
		foreach ($this->column_search as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start(); 
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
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

	function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	} //end

	//START USER MODULE CODE.
	var $tableUserSkill = 'skill_user_masters';
	var $column_order_UserSkill = array('','first_name','name','finalDeptValue');
	var $column_search_UserSkill = array('CONCAT(`first_name`, " ", `last_name` )','name','rating');
	var $orderUserSkill = array('created_date' => 'desc'); 

	private function _get_datatables_query_userSkill() {
		$this->db->select('t1.*, t2.name, t3.first_name, t3.last_name, t4.uacc_ext_dept_id');
		$this->db->join('user_accounts_extrainfo t4', 't1.uacc_id = t4.uacc_id', "LEFT");
		$this->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "LEFT");
		$this->db->where('t3.uacc_active', TRUE);
		$this->db->where('t3.uacc_suspend', FALSE);
		$this->db->from($this->tableUserSkill. ' t1');
		$this->db->join('skill_masters t2', 't1.skill_id = t2.id', "LEFT");
		$this->db->where('t2.status', TRUE);
		$this->db->where('t2.is_delete', FALSE);
		$this->db->where('t1.status', TRUE);
		$this->db->group_by('t1.uacc_id');
		
		if(!empty($_POST["user_id"]) || !empty($_POST["skill_id"]) || !empty($_POST["rating"])){ //get all filtered record
			$user_id = $_POST['user_id'];
			$skill_id = $_POST['skill_id'];
			$rating = $_POST['rating'];

			if(!empty($user_id)){ 	//only Users Filtered
				$this->db->where_in('t1.uacc_id', $user_id);
			}
			
			if(!empty($skill_id)){	//only skills Filtered
				$this->db->where_in('t1.skill_id', $skill_id);
			} 

			if(!empty($rating)) { //only rating filtered
				// $ratingVal = [];
				// foreach($rating as $key => $value) {
				// 	$ratingUser = $value / 2 ;
				// 	array_push($ratingVal, $ratingUser);
				// }
				$this->db->where_in('t1.rating',$rating);
			} 
		}

		$i = 0;
		foreach ($this->column_search_UserSkill as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start(); 
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				if (count($this->column_search_UserSkill) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order_UserSkill[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables_userSkill() {
		$this->_get_datatables_query_userSkill();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_userSkill() {
		$this->_get_datatables_query_userSkill();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_userSkill() {
		$this->db->from($this->tableUserSkill);
		return $this->db->count_all_results();
	} //end datatable code end

	//get all Department of user
	public function getUserDeptName($dept_id){
		$this->db->select('t1.dept_name');
		$this->db->from('user_dept t1');
		$this->db->where('t1.dept_id', $dept_id);
		$this->db->where('t1.is_delete', FALSE);
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		return $return_data;
	} //End

	//get All Users list to show all users in masters
	public function getAllUsers(){
		$this->db->select('t1.uacc_id, t1.first_name, t1.last_name');
		$this->db->from('user_accounts t1');
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.uacc_suspend', FALSE);
		$this->db->order_by("t1.first_name","asc");
		$this->db->order_by("t1.last_name","asc");
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		return $return_data;
	} //End

	//get All Skills list in dropdown on filter data
	public function getAllSkillList(){
		$this->db->select('t1.id, t1.name');
		$this->db->from('skill_masters t1');
		$this->db->where('t1.status', TRUE);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->order_by("t1.name","asc");
		$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		return $return_data;
	} //End

}
?>