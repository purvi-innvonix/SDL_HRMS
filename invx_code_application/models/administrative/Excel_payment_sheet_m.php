<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Excel_payment_sheet_m extends CI_Model {


	var $table = 'payment_sheet_details';
	var $column_order = array('s3_bucket_path','', 'beneficiary_name', '' , 'payment_date' ,'' , 'status');
	var $column_search = array('s3_bucket_path', 'beneficiary_name', 'payment_date' ,'contact_name');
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
	
		$this->db->select([
			't1.*',
			'IF(t1.vendor_id IS NOT NULL AND t1.vendor_id != 0, t2.company_name, NULL) AS company_name'
		]);
		$this->db->from('payment_sheet_details t1');
		$this->db->where('t1.is_deleted', 0);
		$this->db->join('vendor_managements t2', 't1.vendor_id = t2.id', 'left');
		
		if ($id !== null) {
			$this->db->where('t1.batch_slug', $id);
		}
		
		$this->db->order_by('t1.created_at', 'desc');
	
		$sql_query = $this->db->get();
	
		if ($sql_query->num_rows() > 0) {
			$return_value = $sql_query->result_array();
		}
	
		return $return_value;
	}
	

	/**
	 * Insert payment details data into database
	 */
	public function post($postDataArray , $actionType) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];
	
		if (empty($postDataArray) || !is_array($postDataArray)) {
			return FALSE;
		}
	
		$this->db->trans_begin();
	
		$batchData = [];
		// Generate slug from file name
		$file_name = $postDataArray[0]['file_path'] ?? '';
		
		$batch_slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $file_name));
		$batch_slug = trim($batch_slug, '-');
		
		// Append a random number to ensure uniqueness
		$random_suffix = rand(1000, 9999); // or use uniqid() for more uniqueness
		$batch_slug .= '-' . $random_suffix;
		
	
		foreach ($postDataArray as $postData) {
			
			if($actionType === 'save_and_download'){
				$postData['paymentDate'] = date('Y-m-d');// always add the current date as payment date when file downloaded.
			}

			// Format payment_date
			$payment_date_input = $postData['payment_date'] ?? '';
			if (strpos($payment_date_input, '/') !== false) {
				// DD/MM/YYYY -> YYYY-MM-DD
				$date_parts = explode('/', $payment_date_input);
				$payment_date = (count($date_parts) === 3)
					? $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0]
					: null;
			} else {
				$payment_date = $payment_date_input;
			}
			if($actionType === 'save_as_draft'){
				$postData['payment_status'] = 2; // Default status drafted.
			}
			if($actioType === 'save_only'){
				$postData['payment_status'] = 0; // Status as unpaid & file not generated.
			}
			
	
			$batchData[] = [
				'batch_slug'                => $batch_slug,
				'debit_account'              => $postData['debit_ac'] ?? null,
				'beneficiary_account_number'=> $postData['beneficiary_ac_number'] ?? null,
				'beneficiary_name'          => $postData['beneficiary_name'] ?? null,
				'amount'                    => $postData['amount'] ?? null,
				'payment_type'              => $postData['payment_type'] ?? null,
				'payment_date'              => $payment_date,
				'ifsc_code'                 => strtoupper($postData['ifsc_code'] ?? ''),
				's3_bucket_path'            => $postData['file_path'] ?? '',
				'invoice_number'            => $postData['invoice_number'] ?? '',
				'beneficiary_email_id'      => $postData['beneficiary_email'] ?? '',
				'status'                    => $postData['payment_status'] ?? '',
				'beneficiary_mobile_no'     => $postData['beneficiary_mobile'] ?? '',
				'remarks'                   => $postData['remarks'] ?? '',
				'created_by'                => $user_id,
				'created_at'                => date('Y-m-d H:i:s'),
				'vendor_id'                 => $postData['vendor_id'] ?? '',
				'contact_name'              => $postData['contact_name'] ?? '',
				'payment_year'      	   	=> $postData['payment_year'] ?? '',
				'parent_clone_name'         => $postData['parent_clone_name']
			];
		}
	
		$return_value = $this->db->insert_batch('payment_sheet_details', $batchData);
		if (!$return_value) {
			log_message('error', 'Insert batch failed. Error: ' . $this->db->last_query());
		}
	
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$return_value = FALSE;
			$this->auth->set_error_message("Something went wrong");
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
			$this->auth->set_status_message($this->cnt["short_title"] . " records have been added successfully.");
		}
	
		return $return_value;
	}
	

	public function delete($id) {
		$return_value = FALSE;
		$user_id = $this->current_user["uacc_id"];
	
		$this->db->trans_begin();
	
		// Instead of deleting, update is_deleted = 1
		$this->db->where('batch_slug', $id);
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

	public function put($batch_slug, $payments ,$action) {
		$return_value = false;
		$user_id = $this->current_user["uacc_id"];
	
		// Start transaction
		$this->db->trans_begin();
		
		// Get the old created details of the payment file 
		$this->db->select('created_at, created_by');
		$this->db->where('batch_slug', $batch_slug);
		$oldBatchRow = $this->db->get('payment_sheet_details')->row_array();

		// Delete existing records for this batch
		$this->db->where('batch_slug', $batch_slug);
		$this->db->delete('payment_sheet_details');
	
		$batchInsertData = [];
		$total_amount = 0; // Initialize total amount
	
		foreach ($payments as $postData) {

			if($action === 'save_and_download'){
				$postData['paymentDate'] = date('Y-m-d'); // always add the current date as payment date when file downloaded.  
			}

			$payment_date_input = $postData['payment_date'] ?? '';
			$payment_date = null;
	
			// Check if input is already in YYYY-MM-DD format or try to parse if needed
			if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $payment_date_input)) {
				$payment_date = $payment_date_input;
			} elseif (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $payment_date_input)) {
				$date_parts = explode('/', $payment_date_input);
				$payment_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
			}
			if($action === 'save_as_draft'){
				$postData['payment_status'] = 2; // Default status drafted.
			}
			if($actioType === 'save_only'){
				$postData['payment_status'] = 0; // Status as unpaid & file not generated.
			}
			$amount = floatval($postData['amount'] ?? 0); // Ensure numeric conversion
			$total_amount += $amount;

	
			$batchInsertData[] = [
				'batch_slug'                 => $batch_slug,
				'debit_account'              => $postData['debit_ac'] ?? '',
				'beneficiary_account_number' => $postData['beneficiary_ac_number'] ?? '',
				'beneficiary_name'           => $postData['beneficiary_name'] ?? '',
				'amount'                     => $postData['amount'] ?? '',
				'payment_type'               => $postData['payment_type'] ?? '',
				'payment_date'               => $payment_date,
				'ifsc_code'                  => strtoupper($postData['ifsc_code'] ?? ''),
				's3_bucket_path'             => $postData['file_path'] ?? '',
				'invoice_number'             => $postData['invoice_number'] ?? '',
				'beneficiary_email_id'       => $postData['beneficiary_email'] ?? '',
				'status'                     => $postData['payment_status'] ?? '',
				'beneficiary_mobile_no'      => $postData['beneficiary_mobile'] ?? '',
				'remarks'                    => $postData['remarks'] ?? '',
				'updated_by'                 => $user_id,
				'updated_at'                 => date('Y-m-d H:i:s'),
				'vendor_id'                  => $postData['vendor_id'] ?? '',
				'contact_name'               => $postData['contact_name'] ?? '',
				'created_by'                 => $oldBatchRow['created_by'] ?? $user_id,
            	'created_at'                 => $oldBatchRow['created_at'] ?? date('Y-m-d H:i:s'),
				'payment_year' 				 => $postData['payment_year'] ?? '',
			];
		}
	
		// Batch insert
		if (!empty($batchInsertData)) {
			$return_value = $this->db->insert_batch('payment_sheet_details', $batchInsertData);
		}

		$this->db->where('batch_slug', $batch_slug);
		$this->db->update('payment_sheet_details', [
			'total_amount' => $total_amount,
			'updated_by'   => $user_id,
			'updated_at'   => date('Y-m-d H:i:s')
		]);
	
		// Commit or rollback
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Something went wrong during update.");
			$return_value = false;
		} else {
			$this->db->trans_commit();
			$this->auth->set_status_message($this->cnt["short_title"] . " has been updated successfully.");
			$return_value = true;
		}
	
		return $return_value;
	}
	
	
	
	

	public function get_aws_file_name($id) {
		$return_value = FALSE;
		$query = $this->db->get_where('payment_sheet_details', array('batch_slug' => $id));
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$return_value = $row->s3_bucket_path;
		}

		return $return_value;
	}

	public function update_status($id, $status, $paidDate) {
		$return_value = FALSE;
		$paidDate = DateTime::createFromFormat("d-M-Y", $paidDate);
		$newDate = $paidDate->format("Y-m-d");
		$user_id = $this->current_user["uacc_id"];
		$query = $this->db->get_where('payment_sheet_details', array('batch_slug' => $id));
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$paymentData = array(
				'status' => $status,
				'updated_by' => $user_id,
				'updated_at' => date('Y-m-d H:i:s')
			);
		
			// UPDATE payment_sheet_details WHERE id = ?
			$this->db->where('batch_slug', $id);
			// If status is 1, add paid_date
			if ($status == 1) {
				$paymentData['paid_date'] = $newDate;
			}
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
		$this->db->select('s3_bucket_path , payment_date , id , batch_slug , status , paid_date, amount , created_by');
		$this->db->from('payment_sheet_details');
		
		if (!empty($_POST['vendor_id'])) {
			$this->db->where('vendor_id', $_POST['vendor_id']);
		}
		
		$payment_year = $_POST['payment_year'];

		if (empty($payment_year)) {
			// If no year set, take the current on going financial year
			$currentMonth = date('n');
			$currentYear = date('Y');
			if ($currentMonth >= 4) {
				$start_year = $currentYear;
				$end_year = $currentYear + 1;
			} else {
				$start_year = $currentYear - 1;
				$end_year = $currentYear;
			}
			$payment_year = $start_year . '-' . $end_year;
		}

		if (!empty($payment_year)) {
			// Check if we have a range like "2023-2024"
			if (strpos($payment_year, '-') !== false) {
				$years = explode('-', $payment_year);
				if (count($years) == 2) {
					$start_year = trim($years[0]);
					$end_year = trim($years[1]);
					
					$start_date = $start_year . '-04-01';
					$end_date = $end_year . '-03-31';

					// Filter by payment_date within range (Using payment_date to cover both Paid and Unpaid records)
					$this->db->group_start()
						->where("payment_date >= '$start_date' AND payment_date <= '$end_date'")
						->group_end();
				}
			} else {
				// Fallback for single year inputs - filter by payment_date year
				$this->db->group_start()
						->where('YEAR(payment_date)', $payment_year)
						->group_end();
			}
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
		$this->db->select('SUM(amount) as total_amount');
		$this->db->group_by('batch_slug');
		$this->db->where('is_deleted', false);
		
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		
		$query = $this->db->get();
		// echo $this->db->last_query();die;
		
		// Safe check to avoid error on failure
		if ($query === false) {
			log_message('error', 'Query failed: ' . $this->db->last_query());
			return []; // or handle error gracefully
		}
	
		return $query->result();
	}

	function count_filtered() {
		$this->_get_datatables_query();
		$this->db->where('is_deleted', false);
		$this->db->group_by('batch_slug');
		$query = $this->db->get();
	
		if ($query === false) {
			log_message('error', 'count_filtered() query failed: ' . $this->db->last_query());
			return 0; // or handle the error as needed
		}
	
		return $query->num_rows();
	}

	public function count_all() {
		$this->db->select('COUNT(DISTINCT batch_slug) as total');
		$this->db->where('is_deleted', false);
		$this->db->from($this->table);
		
		$query = $this->db->get();
		if ($query === false) {
			log_message('error', 'count_all() query failed: ' . $this->db->last_query());
			return 0;
		}
	
		$result = $query->row();
		return $result ? $result->total : 0;
	}

	public function get_batch_details($batch_slug) {
		$this->db->select('
			psd.*, 
			vm.company_name
		');
		$this->db->from('payment_sheet_details psd');
		$this->db->join('vendor_managements vm', 'psd.vendor_id = vm.id', 'left');
		$this->db->where('psd.batch_slug', $batch_slug);
		$this->db->order_by('psd.id','ASC');
		
		$query = $this->db->get();
		// echo $this->db->last_query();die;
	
		if ($query->num_rows() > 0) {
			return $query->result_array();
		}
	
		return NULL;
	}

	public function updatePaymentDate($batchSlug)
	{
		$currentDate = date('Y-m-d');
	
		$this->db->set('paid_date', $currentDate);
		$this->db->set('payment_date', $currentDate);
		$this->db->like('batch_slug', $batchSlug);
		$this->db->update('payment_sheet_details');
		// $this->db->last_query();die;
		if($this->db->affected_rows() > 0){
			return TRUE;
		}else{
			return FALSE;
		}
	}

	public function getPaidDate($batchSlug){
		$this->db->from('payment_sheet_details');
		$this->db->select('payment_date');
		$this->db->where('batch_slug' , $batchSlug);
		$this->db->limit('1');
		$query = $this->db->get();
		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return NULL;
		}
	}

}
