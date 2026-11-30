<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Assets_management_m extends CI_Model {
    var $table = 'assets_manage_masters';
	var $column_order = array('name', 'unique_code','CONCAT(`first_name`, " ", `last_name` )','occupier_name','purchase_date','warranty_date');
	var $column_search = array('name', 'unique_code','CONCAT(`first_name`, " ", `last_name` )','CONCAT(`first_name`, " ", `last_name` )','purchase_date','warranty_date');
	var $order = array('created_date' => 'desc'); 

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_9";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;

		$this->load->database();	
	}

    //get all assests
	public function index($id = NULL, $ass_main_master_id = NULL) {
		$return_data = array();
		if(isset($ass_main_master_id) && !empty($ass_main_master_id)){
			$sql_select = array("t1.*", "t2.code");
		}else{
			$sql_select = array("t1.*");
		}
		$this->db->select($sql_select);
		$this->db->from('assets_manage_masters t1');
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.id', $id);
		}
		if(isset($ass_main_master_id) && !empty($ass_main_master_id)){
			$this->db->join('assets_main_masters t2', 't1.ass_main_master_id = t2.id', "LEFT");
			$this->db->where('t1.ass_main_master_id', $ass_main_master_id);
		}
		$this->db->order_by("t1.id", "desc");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('assets_manage_masters t1');
			$this->db->where("t1.id", $id);
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function getLastId(){
		$this->db->select("id");
		$this->db->from('assets_manage_masters');
		$this->db->limit(1);
		$this->db->order_by('id','desc');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//insert asset manage master
	public function post($getAssetCodeVal =NULL) {
		$dataAvailable = $catUniqueId = 0;
		$dataCount = $this->allCountAsset($this->input->post("ass_main_master_id")); //all counted value.
		$dataAvailable = $dataCount[0]['total_assets_count'];  
		$catUniqueId = ($dataAvailable + 1);

		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$ass_main_master_id = trim($this->input->post("ass_main_master_id"));
			//$unique_code = $this->input->post("unique_code");
			$ven_id = $this->input->post("ven_id");
			$warranty_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("warranty_date") . " " . "00:00:00");
			$purchase_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("purchase_date") . " " . "00:00:00");
			$description = (isset($_POST['description'])) ? htmlspecialchars($this->input->post("description")) : NULL;

			$asset_data = array(
				"ass_main_master_id" => $ass_main_master_id,
				"ven_id" => $ven_id,
				"purchase_date" => $purchase_date->format("Y-m-d"),
				"unique_code" => $getAssetCodeVal,
				"cat_unique_id" => $catUniqueId,
				"warranty_date" => $warranty_date->format("Y-m-d"),
				"description" => $description,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
		
			$this->db->insert("assets_manage_masters", $asset_data);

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

	public function allMasterAssetData(){ //all master asset data
		$this->db->select('t1.*');
		$this->db->from('assets_main_masters t1');
		$this->db->order_by("name", "ASC");
		$this->db->where('t1.is_delete', FALSE);
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function allCountAsset($id = NULL){ //Count assets 
		// $sql_select = array("t1.id", "t1.name", "t1.code", "(SELECT count(`id`) FROM `assets_manage_masters` WHERE `ass_main_master_id` = `t1`.`id` AND `is_delete` = FALSE AND `status`=TRUE) as `total_assets_count`" );
		// $this->db->select($sql_select);
		// $this->db->from('assets_main_masters t1');
		// if(isset($id) && !empty($id)){
		// 	$this->db->where('id', $id);
		// }
		// $sql_query = $this->db->get();

		$sql_select = array("t1.id", "t1.name", "t1.code", "(SELECT ass_main_master_id FROM `assets_manage_masters` WHERE `ass_main_master_id` = `t1`.`id` AND `is_delete` = FALSE AND `status`=TRUE GROUP BY `ass_main_master_id` ORDER BY `ass_main_master_id` DESC) as `total_assets_count`" );
		$this->db->select($sql_select);
		$this->db->from('assets_main_masters t1');
		if(isset($id) && !empty($id)){
			$this->db->where('id', $id);
		}
		$sql_query = $this->db->get();
		// echo $this->db->last_query();
		// exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function put($id = NULL, $getAssetCodeVal = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
			$current_user_id = $this->current_user["uacc_id"];
			$ven_id = $this->input->post("ven_id");
			$warranty_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("warranty_date") . " " . "00:00:00");
			$purchase_date = DateTime::createFromFormat('d/m/Y H:i:s', $this->input->post("purchase_date") . " " . "00:00:00");
			$description = (isset($_POST['description'])) ? htmlspecialchars($this->input->post("description")) : NULL;

			$asset_data = array(
				"ven_id" => $ven_id,
				"unique_code" => $getAssetCodeVal,
				"purchase_date" => $purchase_date->format("Y-m-d"),
				"warranty_date" => $warranty_date->format("Y-m-d"),
				"description" => $description,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
            $this->db->where('id', $id);
			$this->db->update('assets_manage_masters', $asset_data);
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

	public function getAllAssignData($id){
		if(!empty($id)){
			$this->db->select('t1.from_date , t1.to_date, (SELECT CONCAT(`first_name`, " ", `last_name`) FROM user_accounts WHERE `uacc_id` = `t1`.`uacc_id`) AS user_name');
			$this->db->from('assets_user_masters t1');
			$this->db->join('assets_manage_masters t2', 't1.ass_id = t2.id', "LEFT");
			$this->db->where('t1.ass_id',$id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
			return $return_data;
		}
	}

	public function delete() {
		$id = $_POST['id'];
		$reason = $_POST['reason'];

		if(!empty($id)){
			$this->db->select('t1.id');
			$this->db->from('assets_manage_masters t1');
			$this->db->where('t1.id', $id);
			$this->db->where('t1.is_occupied', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnId = $sql_query->result();
			}
			if(!empty($returnId)){
				$asset_data = array(
					"updated_by" => $this->current_user["uacc_id"],
					"updated_date" => date("Y-m-d H:i:s"),
					"is_delete" => TRUE,
					"deleted_reason" => $reason,
				);
				$this->db->where('id', $id);
				$this->db->update('assets_manage_masters', $asset_data);
	
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Server encounter an error");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			} else {
				$this->auth->set_error_message("This Asset is Assign from User.");
				return FALSE;
			}
		}
	}

	/** Assigned assets active */
	public function active_assigned_assets(){
		$current_user_id = $this->current_user['uacc_id'];
		$id = $_POST['id'];
		
		if(!empty($id)){
			$this->db->trans_begin();
			/**First user master to delete assets */
			$assetUserdata = array(
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
				"to_date" => date("Y-m-d"),
				"is_delete" => TRUE,
			);
			$this->db->where('ass_id', $id);
			$this->db->where('is_delete', FALSE);
			$this->db->update('assets_user_masters', $assetUserdata);
			
			/** Assets Main master to unoccupied  */
			$assetMasterData = array(
				"is_occupied" => FALSE,
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->where('id', $id);
			$this->db->update('assets_manage_masters', $assetMasterData);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		}else {
			$this->auth->set_error_message("This Asset is Assign from User.");
			return FALSE;
		}
	}

    private function _get_datatables_query() {
		$uaccId = NULL;
		$uaccId = $_POST['selectedUser'];
		
		$passpara = $_POST["passPara"];

		if($passpara == 3){
			//get Occupied user list
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name, (SELECT CONCAT(`first_name`, " ", `last_name`) FROM user_accounts WHERE `uacc_id` = `t3`.`uacc_id`) AS occupier_name');
			$this->db->where('t1.is_occupied', TRUE);
			$this->db->join('assets_user_masters t3', 't1.id = t3.ass_id', "LEFT");
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->from($this->table. ' t1');
			$this->db->join('assets_main_masters t4', 't1.ass_main_master_id = t4.id', "LEFT");
			$this->db->join('vendor_managements t2', 't1.ven_id = t2.id', "LEFT");
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->group_by('t1.id');

		}else if($passpara == 2){
			//get available user list
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name');
			$this->db->where('t1.is_occupied', FALSE);
			$this->db->from($this->table. ' t1');
			$this->db->join('assets_main_masters t4', 't1.ass_main_master_id = t4.id', "LEFT");
			$this->db->join('vendor_managements t2', 't1.ven_id = t2.id', "LEFT");
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->group_by('t1.id');

		}else if($passpara == 4){
			//get all user list and last occupied user name display
			$this->db->group_start();

			$this->db->group_start();
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name','"" AS occupier_name');
			$this->db->where('t1.is_occupied', FALSE);
			$this->db->group_end();

			$this->db->or_group_start();
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name, (SELECT CONCAT(`first_name`, " ", `last_name`) FROM user_accounts WHERE `uacc_id` = `t3`.`uacc_id`) AS occupier_name');
			$this->db->where('t1.is_occupied', TRUE);
			$this->db->join('assets_user_masters t3', 't1.id = t3.ass_id', "LEFT");
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->group_end();

			$this->db->group_end();

			$this->db->from($this->table. ' t1');
			$this->db->join('assets_main_masters t4', 't1.ass_main_master_id = t4.id', "LEFT");
			$this->db->join('vendor_managements t2', 't1.ven_id = t2.id', "LEFT");
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', TRUE);
			$this->db->group_by('t1.id');
		}else{
			//get all user list and last occupied user name display
			$this->db->group_start();

			$this->db->group_start();
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name','"" AS occupier_name');
			$this->db->where('t1.is_occupied', FALSE);
			$this->db->group_end();

			$this->db->or_group_start();
			$this->db->select('t1.*,t4.name,t2.first_name , t2.last_name, (SELECT CONCAT(`first_name`, " ", `last_name`) FROM user_accounts WHERE `uacc_id` = `t3`.`uacc_id`) AS occupier_name');
			$this->db->where('t1.is_occupied', TRUE);
			$this->db->join('assets_user_masters t3', 't1.id = t3.ass_id', "LEFT");
			$this->db->where('t3.status', TRUE);
			$this->db->where('t3.is_delete', FALSE);
			$this->db->group_end();

			$this->db->group_end();

			$this->db->from($this->table. ' t1');
			$this->db->join('assets_main_masters t4', 't1.ass_main_master_id = t4.id', "LEFT");
			$this->db->join('vendor_managements t2', 't1.ven_id = t2.id', "LEFT");
			$this->db->where('t1.status', TRUE);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->group_by('t1.id');
		}		

		if(isset($uaccId) && !empty($uaccId)){
			$this->db->where('t3.uacc_id', $uaccId);
		}

		if(!empty($_POST["warranty_date"])){
			$dataDt = DateTime::createFromFormat('d/m/Y H:i:s', $_POST['warranty_date'] . " " . "00:00:00");
			$dateFr = $dataDt->format("Y-m-d");
			$this->db->where('warranty_date',$dateFr);
		}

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
		$this->db->where('is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	/** Start Master Asset Code */

	var $assetTable = 'assets_main_masters';
	var $columnassetOrder = array('name','code','description','created_date');
	var $columnassetSearch = array('name','code','description','created_date');
	var $assetOrder = array('created_date' => 'desc');

	public function is_exits_master($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('assets_main_masters t1');
			$this->db->where("t1.id", $id);
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	//insert asset user master
	public function add_master_asset(){
		try{
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$name = trim($this->input->post("name"));
			$code = $this->input->post("code");
			$description = (isset($_POST['description'])) ? htmlspecialchars($this->input->post("description")) : NULL;

			$asset_master_data = array(
				"name" => ucfirst($name),
				"code" => $code,
				"description" => ucfirst($description),
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
		
			$this->db->insert("assets_main_masters", $asset_master_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		}catch (Exception $e){
			$this->db->trans_rollback();
		}
	} //Insert Master Asset ENd

	private function _get_datatables_query_asset() {  //Datatable Code Start
		$this->db->from($this->assetTable);
		$this->db->where('is_delete', false);

		$i = 0;
		foreach ($this->columnassetSearch as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start(); 
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				if (count($this->columnassetSearch) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
	
		if (isset($_POST['order'])) {
			$this->db->order_by($this->columnassetOrder[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables_asset() {
		$this->_get_datatables_query_asset();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_asset() {
		$this->_get_datatables_query_asset();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_asset() {
		$this->db->where('is_delete', false);
		$this->db->from($this->assetTable);
		return $this->db->count_all_results();
	} //End Datatable Code

	public function deleteMasterAsset($id = NULL) {
		/* if(!empty($id)){
			$this->db->select('t1.id');
			$this->db->from('assets_manage_masters t1');
			$this->db->where('t1.id', $id);
			$this->db->where('t1.is_occupied', FALSE);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$returnId = $sql_query->result();
			}
			if(!empty($returnId)){
				$asset_data = array(
				"updated_by" => $this->current_user["uacc_id"],
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
				);
				$this->db->where('id', $id);
				$this->db->update('assets_manage_masters', $asset_data);
	
				if ($this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->auth->set_error_message("Server encounter an error");
					return FALSE;
				} else {
					$this->db->trans_commit();
					return TRUE;
				}
			} else {
				$this->auth->set_error_message("This Asset is Assign from User.");
				return FALSE;
			}
		} */

		if (isset($id) && !empty($id)) {

			$assetMasterData = array(
				"updated_by" => $this->current_user["uacc_id"],
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$this->db->update('assets_main_masters', $assetMasterData);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Server encounter an error");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing user");
			return FALSE;
		}
	}

	public function editMasterAsset($id = NULL){
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
			$current_user_id = $this->current_user["uacc_id"];
			$id = $this->input->post("id");
			$name = $this->input->post("name");
			$description = (isset($_POST['description'])) ? htmlspecialchars($this->input->post("description")) : NULL;

			$asset_data = array(
				"id" => $id,
				"name" => ucfirst($name),
				"description" => ucfirst($description),
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
            $this->db->where('id', $id);
			$this->db->update('assets_main_masters', $asset_data);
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


}