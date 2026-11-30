<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pms_role_m extends CI_Model {
    var $table = 'project_members';
    var $column_order = array('','first_name', 'is_insert', 'is_update', 'is_delete'); //set column field database for datatable orderable
    var $column_search = array('CONCAT(`first_name`, " ", `last_name` )');

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_17";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();
    }

	/**Start Data table code get records */
    function get_datatables($allowEdit) {
		$this->_get_datatables_query($allowEdit);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		
		return $query->result();
	}

	//Count filtered records
	function count_filtered($allowEdit=NULL) {
		$this->_get_datatables_query($allowEdit);
		$query = $this->db->get();
		return $query->num_rows();
	}

	//query to select fields
    private function _get_datatables_query($allowEdit=NULL) {
        $currentUserId = $this->current_user["uacc_id"];
        $pro_id = $_POST['pro_id'];

        $sql_select = array('t2.first_name','t2.uacc_id', 't2.last_name', 't3.is_view', 't3.is_insert', 't3.is_update', 't3.is_delete');
        $this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "left");
		$this->db->join('project_user_role_master t3', 't1.uacc_id = t3.to_uacc_id AND t1.pro_id = t3.pro_id',  "left outer");
		//$this->db->join('project_user_role_master t3', 't1.pro_id = t3.pro_id', "left outer");
        $this->db->select($sql_select);
        $this->db->from($this->table. ' t1');
        $this->db->where('t1.pro_id', $pro_id);
        $this->db->where('t1.status', TRUE);
        $this->db->where('t1.is_delete', FALSE);
		$this->db->where_not_in('t1.uacc_id', $currentUserId);

        $i = 0;
		// loop column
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
			$this->db->order_by(key($order), $order[key($order)]);
		}
    }
	/**End Datatable code */

	/** Get Current user roles of current project */
	public function get_user_role_data($uacc_id = NULL, $pro_id = NULL){
		$return_data = array();
	
		$sql_select = array('t1.*');
		$this->db->select($sql_select);
		$this->db->from('project_user_role_master t1');

		if(isset($uacc_id) && !empty($uacc_id)){
			$this->db->where('t1.to_uacc_id', $uacc_id);
		}

		if(isset($pro_id) && !empty($pro_id)){
			$this->db->where('t1.pro_id', $pro_id);
		}

		$this->db->where('t1.is_deleted', FALSE); 
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
		
	} 
	/** End */

	/** If any roles exits to update roles else insert roles of current project and selected user */
	public function update_user_project_role(){
		try {
			$this->db->trans_begin();
			$return_value = FALSE;

			$userId = $this->input->post("uacc_id");
			$proId = $this->input->post("pro_id");
			$rolesArr = $this->input->post("roles");
			$current_user = $this->current_user["uacc_id"];

			$getData = array();
			//get project data found to update and not found to insert
			$getData = $this->get_user_role_data($userId, $proId);
			$isView = $isInsert = $isUpdate = $isDelete = NULL;

			//Assign roles
			foreach ($rolesArr as $key => $value) {
				if ($value == 2) {
					$isInsert = 2;
				}elseif ($value == 3) {
					$isUpdate = 3;
				}elseif ($value == 4) {
					$isDelete = 4;
				}	
			}

			if(isset($getData) && !empty($getData)){
				$updateDataArr = array(
					'pro_id' => $proId,
					'to_uacc_id' => $userId,
					'from_uacc_id' => $current_user,
					// 'is_view' => intval($isView),
					'is_insert' => intval($isInsert),
					'is_update' => intval($isUpdate),
					'is_delete' => intval($isDelete),
					'updated_by' => intval($current_user),
					'updated_date' => date("Y-m-d H:i:s"),
					'is_deleted' => FALSE,
				);
				$this->db->where('pro_id', $proId);
				$this->db->where('to_uacc_id', $userId);
				$this->db->update('project_user_role_master', $updateDataArr);
			}else{
				$insertArr = array(
					'pro_id' => $proId,
					'to_uacc_id' => $userId,
					'from_uacc_id' => $current_user,
					// 'is_view' => intval($isView),
					'is_insert' => intval($isInsert),
					'is_update' => intval($isUpdate),
					'is_delete' => intval($isDelete),
					'created_by' => $current_user,
					'updated_by' => $current_user,
					'created_date' => date("Y-m-d H:i:s"),
					'updated_date' => date("Y-m-d H:i:s"),
					'is_deleted' => FALSE,
				);
				$this->db->insert('project_user_role_master', $insertArr);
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

		}catch (Exception $e) {
			$this->db->trans_rollback();
		}

	}
	/** End */

}

?>