<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_m extends CI_Model {

	var $table = 'vendor_managements';
	var $column_order = array('','first_name', 'service', 'contact_number', 'vendor_code','created_date');
	var $column_search = array('CONCAT(`first_name`, " ", `last_name` )', 'service', 'contact_number','vendor_code', 'created_date');
	var $order = array('created_date' => 'desc'); 

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_11_8";
		$this->cnt = $this->cnt_settings['cnt_11']['child'][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
		$this->recursion_leaves_user_list = array();

		$this->load->database();	
	}

	//get All vendor 
	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.id', $id);
		}
		$this->db->order_by("t1.id", "desc");
		$this->db->from('vendor_managements t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	//check exits data
	public function is_exits($id = NULL) {
		$return_value=FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('vendor_managements t1');
			$this->db->where("t1.id", $id);
            $this->db->where("t1.status", TRUE);
			$this->db->where("t1.is_delete", FALSE);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	private function _get_datatables_query() {
		$this->db->from($this->table);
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
		$query = $this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$this->db->where('is_delete', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where('is_delete', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function post() {
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
			$current_user_id = $this->current_user["uacc_id"];
			$first_name = trim($this->input->post("first_name"));
			$middle_name = $this->input->post("middle_name");
			$last_name = trim($this->input->post("last_name"));
			$company_name = $this->input->post("company_name");
			$type = $this->input->post("type");
			$email = $this->input->post("email");
			$bank_name = $this->input->post("bank_name");
			$branch_name = $this->input->post("branch_name");

			if(isset($_POST["beneficiary_name_checkbox"])){
				$beneficiary_name = $this->input->post("company_name");
			}else{
				$beneficiary_name=$this->input->post("beneficiary_name");
			}
			$beneficiary_no=$this->input->post("beneficiary_ac_no");
			$ifsc_code=$this->input->post("ifsc_code");
			$contact_number = $this->input->post("contact_number");
			$contact_number = str_replace(' ', '', $contact_number);
			$service =$this->input->post("service");
			$service = str_replace(', ', ',', $service);
			$docName = (isset($_POST['docName'])) ? $_POST['docName'] : NULL;
			$address = $this->input->post("address");
			$description = (isset($_POST['description'])) ? $_POST['description'] : NULL;

			$vendor_data = array(
				"first_name" => $first_name,
				"middle_name" => $middle_name,
				"last_name" => $last_name,
				"company_name" => $company_name,
				"type" => $type,
				"email" => $email,
				"bank_name"=>$bank_name,
				"branch_name" => $branch_name,
				"beneficiary_name"=>$beneficiary_name,
				"beneficiary_no"=>$beneficiary_no,
				"ifsc_code"=>$ifsc_code,
				"contact_number" => $contact_number,
				"service" => $service,
				"doc_file" => $docName,
				"address" => $address,
				"description" => $description,
				"created_by" => $current_user_id,
				"updated_by" => $current_user_id,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
			);
			$this->db->insert("vendor_managements", $vendor_data);

			$insert_id = $this->db->insert_id();
			$updateData = array(
				'vendor_code' => 'VAN'.$insert_id,
			);

			$this->db->where('id', $insert_id);
			$this->db->update('vendor_managements', $updateData);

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

	//Update Vendor Management
	public function put($id) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$current_user_id = $this->current_user['uacc_id'];
	
		if(isset($_POST) && !empty($_POST)){
			$first_name = trim($this->input->post("first_name"));
			$middle_name = $this->input->post("middle_name");
			$last_name = trim($this->input->post("last_name"));
			$company_name = $this->input->post("company_name");
			$type = $this->input->post("type");
			$email = $this->input->post("email");
			$bank_name = $this->input->post("bank_name");
			$branch_name = $this->input->post("branch_name");
			if(isset($_POST["beneficiary_name_checkbox"])){
				$beneficiary_name = $this->input->post("company_name");
			}else{
				$beneficiary_name=$this->input->post("beneficiary_name");
			}
			$beneficiary_no=$this->input->post("beneficiary_ac_no");
			$ifsc_code=$this->input->post("ifsc_code");
			$contact_number = $this->input->post("contact_number");
			$contact_number = str_replace(' ', '', $contact_number);
			$service =$this->input->post("service");
			$service = str_replace(', ', ',', $service);
			$docName = (isset($_POST['docName'])) ? $_POST['docName'] : NULL;
			$address = $this->input->post("address");

            $vendor_data = array(
				"first_name" => $first_name,
				"middle_name" => $middle_name,
				"last_name" => $last_name,
				"company_name" => $company_name,
				"type" => $type,
				"email" => $email,
				"bank_name"=>$bank_name,
				"branch_name" => $branch_name,
				"beneficiary_name"=>$beneficiary_name,
				"beneficiary_no"=>$beneficiary_no,
				"ifsc_code"=>$ifsc_code,
				"contact_number" => $contact_number,
				"service" => $service,
				"address" => $address,
				"updated_by" => $current_user_id,
				"updated_date" => date("Y-m-d H:i:s"),
			);
			if($docName){
				$vendor_data['doc_file'] = $docName;
			}
			
            $this->db->where('id', $id);
			$this->db->update('vendor_managements', $vendor_data);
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

	public function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
		
			$user_data = array(
				"updated_by" => $this->current_user["uacc_id"],
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('id', $id);
			$this->db->update('vendor_managements', $user_data);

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
}

?>