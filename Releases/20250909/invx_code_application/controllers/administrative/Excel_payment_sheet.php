<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Excel_payment_sheet extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("administrative/excel_payment_sheet_m");
		$this->load->library('form_validation');
		// $this->load->library('S3_upload');
		// $this->load->library('S3');

		$s3_config = $this->config->item('s3');
		$this->load->library('excel');
		if (!($this->auth->is_privileged($this->excel_payment_sheet_m->cnt["privilege_key"], $this->excel_payment_sheet_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// $output_data["view_data"] = $this->excel_payment_sheet_m->index();
			
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/payment_sheet/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	// public function filter_data() {
	// 	$cnt = $this->excel_payment_sheet_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_16_9_3";
	// 	$child = $cnt_child[$cnt_key];
	// 	$view_link = base_url() . 'administrative/Excel_payment_sheet/view_aws_file';

	// 	$list = $this->excel_payment_sheet_m->get_datatables();
	// 	echo "<pre>";
	// 	print_r($list);
	// 	die;

	// 	$data = array();
	// 	$no = $_POST['start'];
	// 	foreach ($list as $value) {		
	// 		$no++;
	// 		$row = array();
		
	// 		$edit_str = NULL;
	// 		$delete_str = NULL;
	// 		$put_link = $cnt["url"] . "put";
	// 		$id = $value->id;
	// 		$status = $value->status;
	// 		$status = ($status == 1) ? "Paid" : "Unpaid"; 
	// 		$status_str = ($status == "Paid") ? "<span class='label label-success  status-label' data-id='{$value->id}'>" . $status . "</span>" : "<span class='label label-info status-label' data-id='{$value->id}'>" . $status . "</span>";

		
	// 		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
	// 			$temp_put_link = $put_link . $id;
	// 			$edit_str = "<li><a href='$put_link/$id' class='list_edit_btn' data-id='$id'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
	// 		}

	// 		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
	// 			$delete_str = "<li><a id='list_delete_btn' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
	// 		}
	// 		$view_str = "<li><a href='javascript:void(0);' onclick='downloadFile(\"" . $view_link . '/' . $id . "\")' class='list_view_btn'><i class='icon-download4 theme-color'></i></a></li>";
	
	// 		$row[] = "<td><a  data-id='".$id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$no."</td>";
	// 		$row[] = $value->s3_bucket_path;
	// 		$row[] = $value->beneficiary_account_number;
	// 		$row[] = $value->beneficiary_name;
	// 		$row[] = $value->amount;
	// 		$row[] = $value->payment_date;
	// 		$row[] = $value->invoice_number;
	// 		$row[] = $status_str;
	// 		$row[] = "<span data-container='body' data-html='true' data-trigger='hover' data-toggle='popover' data-placement='top' data-content='". $value->remarks ."'>". $value->remarks ."</span>";
	// 		$row[] = "<ul class='icons-list'>" . $view_str . $edit_str . $delete_str . "</ul>";

	// 		$data[] = $row;
	// 	}

	// 	$output = array(
	// 		"draw" => $_POST['draw'],
	// 		"recordsTotal" => $this->excel_payment_sheet_m->count_all(),
	// 		"recordsFiltered" => $this->excel_payment_sheet_m->count_filtered(),
	// 		"data" => $data,
	// 	);
	// 	echo json_encode($output);
	// }


	public function filter_data() {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_3";
		$child = $cnt_child[$cnt_key];
		$view_link = base_url() . 'administrative/Excel_payment_sheet/view_aws_file';
		$put_link = $cnt["url"] . "put";
		$list = $this->excel_payment_sheet_m->get_datatables();
		$current_user = $this->current_user["uacc_id"];

		$data = array();
		$no = $_POST['start'];

		foreach ($list as $value) {
			$no++;
			$row = array();
			$id = $value->batch_slug;
			// $id = $value->id;
			
			// $status = $value->status;
			// $status = ($status == 1) ? "Paid" : "Unpaid"; 
			// $status_str = ($status == "Paid") ? "<span class='label label-success  status-label' data-id='{$value->batch_slug}'>" . $status . "</span>" : "<span class='label label-info status-label' data-id='{$value->batch_slug}'>" . $status . "</span>";
			// if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			// 	$delete_str = "<li><a id='list_delete_btn' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			// }
			// $view_str = "<li><a href='javascript:void(0);' class='list_view_btn' data-id = '". $id ."' id = 'view_and_download'><i class='icon-download4 theme-color'></i></a></li>";
		
			// if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			// 	$temp_put_link = $put_link . $id;
			// 	$edit_str = "<li><a href='$put_link/$id' class='list_edit_btn' data-id='$id'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			// }

			// Default buttons
			$delete_str = "";
			$edit_str   = "";
			$view_str   = "<li><a href='javascript:void(0);' class='list_view_btn' data-id='". $id ."' id='view_and_download'><i class='icon-download4 theme-color'></i></a></li>";
		
			// DELETE CONDITION (3)
			if (
				$this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete")) 
				|| (!empty($value->created_by) && $value->created_by == $current_user)
			) {
				$delete_str = "<li><a id='list_delete_btn' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
		
			// EDIT CONDITION (1 & 2)
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				// User has edit privilege → can edit all
				$edit_str = "<li><a href='$put_link/$id' class='list_edit_btn' data-id='$id'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			} elseif (
				$this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")) 
				&& !empty($value->created_by)   // ensure not null/empty
				&& $value->created_by == $current_user
			) {
				// User has add privilege AND is the creator → allow edit
				$edit_str = "<li><a href='$put_link/$id' class='list_edit_btn' data-id='$id'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			$status = $value->status;

			if ($status == 1) {
				$status_label = "Paid";
				$label_class = "label-success";
				$edit_str = "";
				$delete_str = "";
			} elseif ($status == 0) {
				$status_label = "Unpaid";
				$label_class = "label-info";
			} elseif ($status == 2) {
				$status_label = "Draft";
				$label_class = "label-default"; // grey label
				$view_str = "";
			} else {
				$status_label = "Unknown";
				$label_class = "label-warning"; // fallback for undefined status
			}

			$status_str = "<span class='label {$label_class} status-label' data-id='{$value->batch_slug}'>" . $status_label . "</span>";
		
			// Set batch_slug in data attribute
			$row[] = "<td>
				<a data-batch-slug='{$value->batch_slug}' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'>
					<i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i>
				</a>{$no}
			</td>";
		
			$row[] = $value->s3_bucket_path ?? '';
			$row[] = $value->payment_date ?? '';
			// $row[] = isset($value->paid_date) ? date('d-M-Y', strtotime($value->paid_date)) : '-';
			$amount = isset($value->total_amount) ? number_format((float)$value->total_amount, 2, '.', ',') : '0.00';
			$row[] = '₹ ' . $amount;
			
			$row[] = $status_str;
			$row[] = "<ul class='icons-list'>" . $view_str . $edit_str . $delete_str . "</ul>";
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->excel_payment_sheet_m->count_all(),
			"recordsFiltered" => $this->excel_payment_sheet_m->count_filtered(),
			"data" => $data,
		);
		echo json_encode($output);
	}
	public function post() {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
	
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			// $output_data["view_data"] = $this->excel_payment_sheet_m->post();
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	
		$output_data["cnt_settings"] = [
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		];
	
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/payment_sheet/put_post_payment_sheet";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put($id = NULL) {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
		$payments = [];
	
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
	
		$payment_id = $id;
	
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($_POST || $this->input->raw_input_stream) {
	
				$org_bank_details = get_organization_detail();
				$raw_input = $this->input->raw_input_stream;
				$json_input = json_decode($raw_input, true);
	
				if (!empty($json_input) && is_array($json_input)) {
					$payments = $json_input['payments'];
					$action = $json_input['action_type'] ?? 'save_and_download';  // Default action
				} else {
					$payments = $this->input->post('payments');
					$action = $this->input->post('action_type') ?? 'save_and_download';
				}
	
				if (!is_array($payments)) {
					$this->auth->set_error_message("Invalid or missing input data.");
					redirect(current_url());
					return;
				}
	
				$filename = str_replace(' ', '_', $payments[0]['fileName']) . '.xls';
				$folder_name = 'Payment/' . date('Y') . '-' . (date('m') <= 3 ? date('Y') - 1 : date('Y') + 1) . '/';
				$file_path = $folder_name . $filename;
	
				$batchUpdateData = [];
	
				foreach ($payments as $payment) {
					$payment['file_path'] = $file_path;
					$payment['file_name'] = $filename;
	
					if($action === 'save_and_download'){
						$payment['paymentDate'] = date('Y-m-d');
					}
					
					$batchUpdateData[] = [
						'id'                    => $payment['id'] ?? $id,
						'debit_ac'              => $org_bank_details->organization_account_number,
						'beneficiary_ac_number' => $payment['beneficiaryAcNo'] ?? '',
						'beneficiary_name'      => $payment['beneficiaryName'] ?? '',
						'amount'                => $payment['amount'] ?? '',
						'payment_type'          => 'N',
						'payment_date'          => $payment['paymentDate'] ?? '',
						'ifsc_code'             => $payment['ifsc_code'] ?? '',
						'file_path'             => $filename,
						'invoice_number'        => $payment['invoiceNumber'] ?? '',
						'beneficiary_email'     => $payment['beneficiaryEmail'] ?? '',
						'payment_status'        => $payment['payment_status'] ?? '',
						'beneficiary_mobile'    => $payment['beneficiaryMobile'] ?? '',
						'remarks'               => $payment['remarks'] ?? '',
						'vendor_id'             => $payment['vendor_id'] ?? '',
						'contact_name'          => $payment['contact_name'] ?? '',
					];
				}
	
				// 🔄 Update DB
				$updated = $this->excel_payment_sheet_m->put($id, $batchUpdateData ,$action);
				if (!$updated) {
					echo json_encode(["is_success" => false, "message" => "Database update failed."]);
					return;
				}
	
				// ✅ If only draft, stop here
				if ($action === 'save_as_draft') {
					echo json_encode(["is_success" => true, "message" => "Draft saved successfully."]);
					return;
				}
	

				// ✅ If it's a save only, stop here
				if ($action === 'save_only') {
					echo json_encode([
						"is_success" => true,
						"message" => "File saved successfully."
					]);
					return;
				}
	
				// ✅ Otherwise proceed to generate Excel
				$objPHPExcel = new PHPExcel();
				$sheet = $objPHPExcel->setActiveSheetIndex(0);
	
				$headers = [
					'Debit A/c Number', 'Beneficiary A/c Number', 'Beneficiary Name', 'Amount',
					'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location',
					'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2',
					'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3',
					'Add detail 4', 'Add detail 5', 'Remarks',
				];
	
				foreach ($headers as $col => $header) {
					$sheet->setCellValueByColumnAndRow($col, 1, $header);
				}
	
				$row = 2;
				foreach ($payments as $payment) {

					if($action === 'save_and_download'){
						$payment['paymentDate'] = date('Y-m-d');// always add the current date as payment date when file downloaded. 
					}

					$paymentDate = $payment['paymentDate'] ?? '';
					if (strpos($paymentDate, '/') !== false) {
						$parts = explode('/', $paymentDate);
						if (count($parts) === 3) {
							$paymentDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
						}
					}
					$formattedDate = strtoupper(date('d-M-Y', strtotime($paymentDate)));
	
					$excelData = [
						$org_bank_details->organization_account_number,
						$payment['beneficiaryAcNo'] ?? '',
						$payment['beneficiaryName'] ?? '',
						$payment['amount'] ?? '',
						'N',
						$formattedDate,
						strtoupper($payment['ifsc_code'] ?? ''),
						'', '', // Payable Location, Print Location
						$payment['beneficiaryMobile'] ?? '',
						$payment['beneficiaryEmail'] ?? '',
						'', '', '', '', '', '', '', '', '',
						$payment['remarks'] ?? '',
					];
	
					foreach ($excelData as $col => $value) {
						if ($col === 3 && is_numeric($value)) {
							$sheet->setCellValueByColumnAndRow($col, $row, (float) $value);
						} else {
							$sheet->setCellValueExplicitByColumnAndRow($col, $row, $value, PHPExcel_Cell_DataType::TYPE_STRING);
						}
					}
					$row++;
				}
	
				// Save and upload
				ob_end_clean();
				$tmpFilePath = tempnam(sys_get_temp_dir(), 'excel_') . '.xls';
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
				$objWriter->save($tmpFilePath);
	
				$upload_success = $this->s3_upload->upload_file($tmpFilePath, $folder_name, $filename);
				@unlink($tmpFilePath);
	
				if (!$upload_success) {
					$this->auth->set_error_message("S3 upload failed.");
					redirect($this->excel_payment_sheet_m->cnt["url"]);
				} else {
					echo json_encode([
						"is_success" => true,
						"message" => "Excel file updated and uploaded successfully!",
						"filename" => $filename
					]);
					return;
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	
		// Load fallback view
		$paymentData = $this->excel_payment_sheet_m->index($id);
	
		$output_data["update_data"] = [
			'full_batch_slug' => $paymentData[0]['batch_slug'],
			'payment_data' => $paymentData
		];
	
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
	
		$this->load->vars("active_menu_key", $cnt_key);
		$data['output_data'] = $output_data;
		$data['main_content'] = "administrative/payment_sheet/put_post_payment_sheet";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}
	
	
	
	

	
	public function generate_excel_sheet() {
		$rawData = file_get_contents("php://input");
		$data = json_decode($rawData, true);
		$org_bank_details = get_organization_detail();
	
		if (empty($data) || !isset($data['payments']) || !is_array($data['payments'])) {
			echo json_encode(["is_success" => false, "message" => "No payment data received"]);
			return;
		}
	
		$payments = $data['payments'];
		$actionType = $data['action_type'] ?? 'save_and_download'; // default action
		
		log_message('debug', 'generate_excel_sheet called with action_type: ' . $actionType);
	
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
	
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
	
		if (!$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			echo json_encode(["is_success" => false, "message" => $this->config->item("access_right_msg")]);
			return;
		}
	
		$filename = str_replace(' ', '_', $payments[0]['fileName']) . '.xls'; // use filename from first record
		$folder_name = 'Payment/' . date('Y') . '-' . (date('m') <= 3 ? date('Y') - 1 : date('Y') + 1) . '/';
		$file_path = $folder_name . $filename;
	
		$batchInsertData = [];
	
		foreach ($payments as $payment) {
			$payment['file_path'] = $file_path;
			$payment['file_name'] = $filename;

			if($actionType === 'save_and_download'){
				$payment['paymentDate'] = date('Y-m-d');
			}

			$batchInsertData[] = [
				'debit_ac'              => $org_bank_details->organization_account_number,
				'beneficiary_ac_number' => $payment['beneficiaryAcNo'] ?? '',
				'beneficiary_name'      => $payment['beneficiaryName'] ?? '',
				'amount'                => $payment['amount'] ?? '',
				'payment_type'          => 'N',
				'payment_date'          => $payment['paymentDate'] ?? '',
				'ifsc_code'             => $payment['ifsc_code'] ?? '',
				'file_path'             => $filename,
				'invoice_number'        => $payment['invoiceNumber'] ?? '',
				'beneficiary_email'     => $payment['beneficiaryEmail'] ?? '',
				'payment_status'        => $payment['payment_status'] ?? '',
				'beneficiary_mobile'    => $payment['beneficiaryMobile'] ?? '',
				'remarks'               => $payment['remarks'] ?? '',
				'vendor_id'             => $payment['vendor_id'] ?? '',
				'contact_name'          => $payment['contact_name'] ?? '',
			];
		}
	
		// Save to DB
		$inserted = $this->excel_payment_sheet_m->post($batchInsertData , $actionType);
		if (!$inserted) {
			echo json_encode(["is_success" => false, "message" => "Database batch insertion failed."]);
			return;
		}
	
		// ✅ If it's a draft, stop here
		if ($actionType === 'save_as_draft') {
			echo json_encode([
				"is_success" => true,
				"message" => "Draft saved successfully."
			]);
			return;
		}

		// ✅ If it's a draft, stop here
		if ($actionType === 'save_only') {
			echo json_encode([
				"is_success" => true,
				"message" => "File saved successfully."
			]);
			return;
		}
	
		// ✅ Continue only if action is save_and_download
		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->setActiveSheetIndex(0);
	
		$headers = [
			'Debit A/c Number', 'Beneficiary A/c Number', 'Beneficiary Name', 'Amount',
			'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location',
			'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2',
			'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3',
			'Add detail 4', 'Add detail 5', 'Remarks',
		];
	
		foreach ($headers as $col => $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header);
		}
	
		$row = 2;
		foreach ($payments as $payment) {

			if($actionType === 'save_and_download'){
				$payment['paymentDate'] = date('Y-m-d');// always add the current date as payment date when file downloaded. 
			}

			$paymentDate = $payment['paymentDate'] ?? '';
			if (strpos($paymentDate, '/') !== false) {
				$parts = explode('/', $paymentDate);
				if (count($parts) === 3) {
					$paymentDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
				}
			}
			$formattedDate = strtoupper(date('d-M-Y', strtotime($paymentDate)));
	
			$excelData = [
				$org_bank_details->organization_account_number,
				$payment['beneficiaryAcNo'] ?? '',
				$payment['beneficiaryName'] ?? '',
				$payment['amount'] ?? '',
				'N',
				$formattedDate,
				strtoupper($payment['ifsc_code'] ?? ''),
				'', '', // Payable Location, Print Location
				$payment['beneficiaryMobile'] ?? '',
				$payment['beneficiaryEmail'] ?? '',
				'', '', '', '', '', '', '', '', '', // Address fields
				$payment['remarks'] ?? '',
			];
	
			foreach ($excelData as $col => $value) {
				if ($col === 3 && is_numeric($value)) {
					$sheet->setCellValueByColumnAndRow($col, $row, (float) $value);
				} else {
					$sheet->setCellValueExplicitByColumnAndRow($col, $row, $value, PHPExcel_Cell_DataType::TYPE_STRING);
				}
			}
			$row++;
		}
	
		// Save Excel and upload to S3
		ob_end_clean();
		$tmpFilePath = tempnam(sys_get_temp_dir(), 'excel_') . '.xls';
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save($tmpFilePath);
	
		$upload_success = $this->s3_upload->upload_file($tmpFilePath, $folder_name, $filename);
		@unlink($tmpFilePath);
	
		if (!$upload_success) {
			log_message('debug', 'S3 upload failed.');
			echo json_encode(["is_success" => false, "message" => "S3 upload failed."]);
		} else {
			echo json_encode([
				"is_success" => true,
				"message" => "Excel file generated successfully!",
				"filename" => $filename
			]);
		}
	}
	
	
	
	public function get_aws_file() {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_1";
		$child = $cnt_child[$cnt_key];
	
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$year = date('Y');
		$month = date('n'); // 1-12
		$financialYear = ($month <= 3) ? ($year - 1) . '-' . $year : $year . '-' . ($year + 1);

	
		$filename = $this->input->post('filename');
		if ($filename) {
			$filePath = $this->payment_folder_name . $financialYear . '/' . $filename;
			$object = $this->s3_upload->get_file($filePath);
	
			if ($object && isset($object->body)) {
				// Set download headers
				header('Content-Description: File Transfer');
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename="' . $filename . '"');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . strlen($object->body));
				
				echo $object->body;
				exit;
			} else {
				show_error('File not found or failed to load from S3.', 404);
			}
		} else {
			show_error('Invalid filename.', 400);
		}
	}

	// public function view_aws_file($id = NULL) {
	// 	$cnt = $this->excel_payment_sheet_m->cnt;
	// 	$cnt_child = $cnt["childs"];
	// 	$cnt_key = "cnt_16_9_1";
	// 	$child = $cnt_child[$cnt_key];
	
	// 	$this->load->driver('cache');
	// 	$this->load->library('S3_upload');
	// 	$this->load->library('S3');
	// 	$year = date('Y');
	// 	$month = date('n'); // 1-12
	// 	$financialYear = ($month <= 3) ? ($year - 1) . '-' . $year : $year . '-' . ($year + 1);
	// 	$filename = $this->excel_payment_sheet_m->index($id);

	// 	if ($filename) {
	// 		$filePath = $this->payment_folder_name . $financialYear . '/' . $filename;
	// 		// echo "<pre>";
	// 		// print_r($filePath);
	// 		// die;
	
	// 		$object = $this->s3_upload->get_file($filePath);
	
	// 		if ($object && isset($object->body)) {
	// 			$download_filename = $filename; // Ensure extension is present
			
	// 			header('Content-Description: File Transfer');
	// 			header('Content-Type: application/vnd.ms-excel');
	// 			header('Content-Disposition: attachment; filename="' . $download_filename . '"');
	// 			header('Content-Transfer-Encoding: binary');
	// 			header('Expires: 0');
	// 			header('Cache-Control: must-revalidate');
	// 			header('Pragma: public');
	// 			header('Content-Length: ' . strlen($object->body));
	// 			ob_clean(); // Clean output buffer
	// 			flush();
	// 			echo $object->body;
	// 			exit;
	// 		} else {
	// 			show_error('File not found or failed to load from S3.', 404);
	// 		}
	// 	} else {
	// 		show_error('Invalid filename.', 400);
	// 	}
	// }
	public function view_aws_file(){
		$id = $_POST['batchId'];

		log_message('debug', 'view_aws_file started. Batch ID: ' . $id);
		
		$fileData = [];
		$filename = '';
		$org_bank_details = get_organization_detail();
		$updatePaymentDate = NULL;
		log_message('debug', 'Organization details fetched successfully.');

		// Check for the payment status (if paid then only download the file and if not then update the payment date as current date)
		$checkPaymentStatus = getPaymentSheetStatus($id);

		// update payment date as current date 
		if($checkPaymentStatus['status'] == 0){
			$updatePaymentDate = $this->excel_payment_sheet_m->updatePaymentDate($id);
		}

		if(!$updatePaymentDate){
			echo json_encode(["is_success" => false, "message" => "Payment date not updated."]);
		}
		
		$payments = $this->excel_payment_sheet_m->index($id);

		log_message('debug', 'Payments fetched: ' . count($payments));

		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');

		$filename = $payments[0]['s3_bucket_path'] ?? '';
		$folder_name = 'Payment/' . date('Y') . '-' . (date('m') <= 3 ? date('Y') - 1 : date('Y') + 1) . '/';
		log_message('debug', 'S3 folder path: ' . $folder_name);

		$objPHPExcel = new PHPExcel();
		$sheet = $objPHPExcel->setActiveSheetIndex(0);
	
		$headers = [
			'Debit A/c Number', 'Beneficiary A/c Number', 'Beneficiary Name', 'Amount',
			'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location',
			'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2',
			'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3',
			'Add detail 4', 'Add detail 5', 'Remarks',
		];
		foreach ($headers as $col => $header) {
			$sheet->setCellValueByColumnAndRow($col, 1, $header);
		}
		
		log_message('debug', 'headers: ' . $headers);
		$row = 2;


		foreach ($payments as $payment) {
			$paymentDate = $payment['payment_date'] ?? '';
			if (strpos($paymentDate, '/') !== false) {
				$parts = explode('/', $paymentDate);
				if (count($parts) === 3) {
					$paymentDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
				}
			}
			$formattedDate = strtoupper(date('d-M-Y', strtotime($paymentDate)));
	
			$excelData = [
				$org_bank_details->organization_account_number,
				$payment['beneficiary_account_number'] ?? '',
				$payment['beneficiary_name'] ?? '',
				$payment['amount'] ?? '',
				'N',
				$formattedDate,
				strtoupper($payment['ifsc_code'] ?? ''),
				'', '', // Payable Location, Print Location
				$payment['beneficiary_mobile_no'] ?? '',
				$payment['beneficiary_email_id'] ?? '',
				'', '', '', '', '', '', '', '', '', // Address fields
				$payment['remarks'] ?? '',
			];
	
			foreach ($excelData as $col => $value) {
				if ($col === 3 && is_numeric($value)) {
					$sheet->setCellValueByColumnAndRow($col, $row, (float) $value);
				} else {
					$sheet->setCellValueExplicitByColumnAndRow($col, $row, $value, PHPExcel_Cell_DataType::TYPE_STRING);
				}
			}
			$row++;
		}
	
		// Save Excel and upload to S3
		ob_end_clean();
		$tmpFilePath = tempnam(sys_get_temp_dir(), 'excel_') . '.xls';
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save($tmpFilePath);

		$upload_success = $this->s3_upload->upload_file($tmpFilePath, $folder_name, $filename);
		log_message('debug', 'upload_file getting file data: ' . $id);
		@unlink($tmpFilePath);
	
		if (!$upload_success) {
			log_message('debug', 'S3 upload failed.');
			echo json_encode(["is_success" => false, "message" => "S3 upload failed."]);
		} else {
			log_message('debug', 'S3 upload successful. Filename: ' . $filename);
			echo json_encode([
				"is_success" => true,
				"message" => "Excel file generated successfully!",
				"filename" => $filename
			]);
		}
	}

	public function delete(){
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_1";
		$child = $cnt_child[$cnt_key];
		$id = $this->input->post('id');
		$message = NULL;
		$is_success = FALSE;


		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$result = $this->excel_payment_sheet_m->delete($id);
			if ($result) {
				$message = "Excel payment sheet deleted successfully!";
				$is_success = TRUE;
			} else {
				$message = "Failed to delete excel payment sheet!";
			}
		} else {
			$message = $this->auth->get_error_message();
		}

		echo json_encode(array("is_success" => $is_success, "message" => $message));
		return;

	}

	public function update_status(){
		$id = $this->input->post('id');
		$status = $this->input->post('status');
		$paidDate = $this->input->post('paid_date');
		$message = NULL;
		$is_success = FALSE;
		$getStatus = getPaymentSheetStatus($id);

		if($getStatus->status == 2 && $status == 1){
			$message = "The Status can only be changes once the file is generated.";
			echo json_encode(array("is_success" => $is_success, "message" => $message));
			return;
		}

		$result = $this->excel_payment_sheet_m->update_status($id, $status, $paidDate);
		if ($result) {
			$message = "Excel payment sheet status updated successfully!";
			$is_success = TRUE;
		} else {
			$message = "Failed to update excel payment sheet status!";
		}

		echo json_encode(array("is_success" => $is_success, "message" => $message));
		return;
	}
	

	public function get_batch_details(){
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$success = NULL;
		$data = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($_POST){
				$batch_slug = $this->input->post('batch_slug');
				$data = $this->excel_payment_sheet_m->get_batch_details($batch_slug);
				$success = TRUE;
			}
		} else {
			$message = $this->auth->get_error_message();
			$success = FALSE;
		}

		echo json_encode(array("success" => $success, "message" => $message, "data" => $data));
		return;
	}

	public function getPaidDate(){
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$success = NULL;
		$data = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if($_POST){
				$batchSlug = $_POST['batchSlug'];
				$paidDate = $this->excel_payment_sheet_m->getPaidDate($batchSlug);
				$paidDate = $paidDate[0]['payment_date'];
			}
		} else {
			$message = $this->auth->get_error_message();
			$success = FALSE;
		}

		echo json_encode(array("success" => $success, "message" => $message, "paidDate" => $paidDate));
		return;
	}
	
}



