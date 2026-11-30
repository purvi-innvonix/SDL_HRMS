<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Excel_payment_sheet_m extends CI_Model {


	var $table = 'payment_sheet_details';
	var $column_order = array('s3_bucket_path','', 'beneficiary_name', '' , 'payment_date' ,'' , 'status');
	var $column_search = array('s3_bucket_path', 'beneficiary_name', 'payment_date');
	var $order = array('created_at' => 'desc'); 


	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_9";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_9"];
		$this->child = $this->cnt["childs"];
	}
	public function index($id = null) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$view_data = null;

		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->from('payment_sheet_details t1');
		$this->db->where('t1.is_deleted', 0);
		if($id != null) {
			$this->db->where('t1.id', $id);
		}
		$this->db->order_by('t1.created_at', 'desc');
		$sql_query = $this->db->get();
		// echo "<pre>"; print_r($sql_query->result_array()); exit;
		if ($sql_query->num_rows() > 0) {
			$return_value = $sql_query->result_array();
		}
		return $return_value;
	}

	/**
	 * Insert payment details data into database
	 */
	public function post() {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
	
		$this->db->trans_begin();
		$payment_date_input = $this->input->post('payment_date', TRUE);

		// Convert from DD/MM/YYYY to YYYY-MM-DD
		$date_parts = explode('/', $payment_date_input);
		if (count($date_parts) === 3) {
			$payment_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
		} else {
			$payment_date = null; // or handle the error as needed
		}

		$paymentData = array(
			'debit_account'             => $this->input->post('debit_ac', TRUE),
			'beneficiary_account_number'=> $this->input->post('beneficiary_ac_number', TRUE),
			'beneficiary_name'     => $this->input->post('beneficiary_name', TRUE),
			'amount'               => $this->input->post('amount', TRUE),
			'payment_type'         => $this->input->post('payment_type', TRUE),
			'payment_date'         => $payment_date,
			'ifsc_code'            => strtoupper($this->input->post('ifsc_code', TRUE)),
			's3_bucket_path'       => $this->input->post('file_name', TRUE),
			'invoice_number'       => $this->input->post('invoice_number', TRUE),
			'beneficiary_email_id'    => $this->input->post('beneficiary_email', TRUE),
			'status'       => $this->input->post('payment_status', TRUE),
			'beneficiary_mobile_no'   => $this->input->post('beneficiary_mobile', TRUE),
			'remarks'              => $this->input->post('remarks', TRUE),
			'created_by'           => $user_id,
			'created_at'           => date('Y-m-d H:i:s')
		);
	
		// INSERT INTO payment_sheet_details
		$return_value = $this->db->insert('payment_sheet_details', $paymentData);
		// echo "<pre>"; print_r($this->db->last_query()); exit;
	
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been added successfully.");
		}
	
		return $return_value;
	}

	public function delete($id) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];
	
		$this->db->trans_begin();
	
		// Instead of deleting, update is_deleted = 1
		$this->db->where('id', $id);
		$return_value = $this->db->update('payment_sheet_details', ['is_deleted' => 1]);
	
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been deleted successfully.");
		}
	
		return $return_value;
	}

	public function put($id) {
		$return_value = FALSE;
		$is_admin = $this->auth->is_admin();
		$user_id = $this->current_user["uacc_id"];
		$postData = $this->input->post();
		
		$this->db->trans_begin();
		$payment_date_input = $postData['payment_date'];

		// Convert from DD/MM/YYYY to YYYY-MM-DD
		$date_parts = explode('/', $payment_date_input);
		if (count($date_parts) === 3) {
			$payment_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
		} else {
			$payment_date = null; // or handle the error as needed
		}
	
		$paymentData = array(
			'debit_account'             => $postData['debit_ac'],
			'beneficiary_account_number'=> $postData['beneficiary_ac_number'],
			'beneficiary_name'          => $postData['beneficiary_name'],
			'amount'                    => $postData['amount'],
			'payment_type'              => $postData['payment_type'],
			'payment_date'              => $payment_date,
			'ifsc_code'                 => strtoupper($postData['ifsc_code']),
			's3_bucket_path'       => $this->input->post('file_name', TRUE),
			'invoice_number'            => $postData['invoice_number'],
			'beneficiary_email_id'      => $postData['beneficiary_email'],
			'status'                    => $postData['payment_status'],
			'beneficiary_mobile_no'     => $postData['beneficiary_mobile'],
			'remarks'                   => $postData['remarks'],
			'updated_by'                => $user_id,
			'updated_at'                => date('Y-m-d H:i:s')
		);
	
		// UPDATE payment_sheet_details WHERE id = ?
		$this->db->where('id', $id);
		$return_value = $this->db->update('payment_sheet_details', $paymentData);
	
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " has been updated successfully.");
		}
	
		return $return_value;
	}

	public function get_aws_file_name($id) {
		$return_value = FALSE;
		$query = $this->db->get_where('payment_sheet_details', array('id' => $id));
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$return_value = $row->s3_bucket_path;
		}

		return $return_value;
	}

	public function update_status($id, $status) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];
		$query = $this->db->get_where('payment_sheet_details', array('id' => $id));
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$paymentData = array(
				'status' => $status,
				'updated_by' => $user_id,
				'updated_at' => date('Y-m-d H:i:s')
			);
		
			// UPDATE payment_sheet_details WHERE id = ?
			$this->db->where('id', $id);
			$return_value = $this->db->update('payment_sheet_details', $paymentData);
		
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$return_value = FALSE;
				$this->auth->set_error_message("Something went wrong");
			} else {
				$this->db->trans_commit();
				$return_value = TRUE;
				$this->auth->set_status_message($this->cnt["short_title"] . " has been updated successfully.");
			}
		
			return $return_value;
		}

		return $return_value;
	}


	private function _get_datatables_query() {
		$this->db->from('payment_sheet_details');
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
		$query = $this->db->where('is_deleted', false);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$this->db->where('is_deleted', false);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->where('is_deleted', false);
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}
}
