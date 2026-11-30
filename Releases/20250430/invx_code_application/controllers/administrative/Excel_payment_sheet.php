<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Excel_payment_sheet extends My_CI_controller {

	public function __construct() {
		parent::__construct();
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

	public function filter_data() {
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_3";
		$child = $cnt_child[$cnt_key];
		$view_link = base_url() . 'administrative/Excel_payment_sheet/view_aws_file';

		$list = $this->excel_payment_sheet_m->get_datatables();
		// echo "<pre>";
		// print_r($list);
		// die;

		$data = array();
		$no = $_POST['start'];
		foreach ($list as $value) {		
			$no++;
			$row = array();
		
			$edit_str = NULL;
			$delete_str = NULL;
			$put_link = $cnt["url"] . "put";
			$id = $value->id;
			$status = $value->status;
			$status = ($status == 1) ? "Paid" : "Unpaid"; 
			$status_str = ($status == "Paid") ? "<span class='label label-success  status-label' data-id='{$value->id}'>" . $status . "</span>" : "<span class='label label-info status-label' data-id='{$value->id}'>" . $status . "</span>";

		
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a href='$put_link/$id' class='list_edit_btn' data-id='$id'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a id='list_delete_btn' class='list_delete_btn text-danger' data-id='" . $id . "'><i class='icon-bin font-lg'></i></a></li>";
			}
			$view_str = "<li><a href='javascript:void(0);' onclick='downloadFile(\"" . $view_link . '/' . $id . "\")' class='list_view_btn'><i class='icon-download4 theme-color'></i></a></li>";
	
			$row[] = $value->s3_bucket_path;
			$row[] = $value->beneficiary_account_number;
			$row[] = $value->beneficiary_name;
			$row[] = $value->amount;
			$row[] = $value->payment_date;
			$row[] = $value->invoice_number;
			$row[] = $status_str;
			$row[] = "<span data-container='body' data-html='true' data-trigger='hover' data-toggle='popover' data-placement='top' data-content='". $value->remarks ."'>". $value->remarks ."</span>";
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
		$message = NULL;
		$success = NULL;
		$is_success = FALSE;
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$payment_id = $id;
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($_POST) {
				$validation_rules = [
					['field' => 'debit_ac', 'label' => 'Debit Account', 'rules' => 'trim|required|numeric'],
					['field' => 'beneficiary_ac_number', 'label' => 'Beneficiary Account Number', 'rules' => 'trim|required|numeric'],
					['field' => 'beneficiary_name', 'label' => 'Beneficiary Name', 'rules' => 'trim|required'],
					['field' => 'amount', 'label' => 'Amount', 'rules' => 'trim|required|numeric|greater_than[0]'],
					['field' => 'payment_type', 'label' => 'Payment Type', 'rules' => 'trim|required|in_list[N]'],
					['field' => 'payment_date', 'label' => 'Payment Date', 'rules' => 'trim|required'],
					['field' => 'ifsc_code', 'label' => 'IFSC Code', 'rules' => 'trim|required'],
					['field' => 'payment_status', 'label' => 'Payment Status', 'rules' => 'trim|required|in_list[0,1]'],
					['field' => 'beneficiary_email', 'label' => 'Beneficiary Email', 'rules' => 'trim'],
					['field' => 'file_name', 'label' => 'File Name', 'rules' => 'trim|required'],
					['field' => 'beneficiary_mobile', 'label' => 'Beneficiary Mobile', 'rules' => 'trim|numeric|min_length[10]|max_length[15]'],
					['field' => 'remarks', 'label' => 'Remarks', 'rules' => 'trim'],
				];
				$this->form_validation->set_rules($validation_rules);
				log_message('debug', 'form_validation - ' . $this->form_validation->run());

				if ($this->form_validation->run() === true) {
					$postData = $this->input->post();
	
					// 1. Save to DB
					$filename = $postData['file_name'] . '.xls';
					$folder_name = 'Payment/' . date('Y') . '-' . (date('m') <= 3 ? date('Y') - 1 : date('Y') + 1) . '/';
					$postData['file_path'] = $folder_name . $filename;
					log_message('debug', 'file_path - ' . $postData['file_path']);
					$inserted = $this->excel_payment_sheet_m->put($payment_id);
					if (!$inserted) {
						$this->auth->set_error_message("Database insertion failed.");
						redirect(current_url());
						return;
					}
	
					// 2. Prepare Excel
					$headers = [
						'Debit A/c Number', 'Beneficiary A/c Number', 'Beneficiary Name', 'Amount',
						'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location',
						'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2',
						'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3',
						'Add detail 4', 'Add detail 5', 'Remarks',
					];
					$fieldToHeaderMap = [
						'debit_ac' => 'Debit A/c Number',
						'beneficiary_ac_number' => 'Beneficiary A/c Number',
						'beneficiary_name' => 'Beneficiary Name',
						'amount' => 'Amount',
						'payment_type' => 'Payment Type',
						'payment_date' => 'Payment date',
						'ifsc_code' => 'IFSC Code',
						'beneficiary_mobile' => 'Beneficiary.Mobile No.',
						'beneficiary_email' => 'Beneficiary email-id',
						'remarks' => 'Remarks',
					];
	
					$objPHPExcel = new PHPExcel();
					$sheet = $objPHPExcel->setActiveSheetIndex(0);
	
					foreach ($headers as $col => $header) {
						$sheet->setCellValueByColumnAndRow($col, 1, $header);
					}
	
					foreach ($fieldToHeaderMap as $field => $headerName) {
						$col = array_search($headerName, $headers);
						$value = $postData[$field] ?? '';
						if ($field == 'payment_date') {
							$value = strtoupper(date('d-M-Y', strtotime($value)));
						}
						$sheet->setCellValueExplicitByColumnAndRow($col, 2, $value, PHPExcel_Cell_DataType::TYPE_STRING);
					}
	
					// 3. Save to temp file
					$tmpFilePath = tempnam(sys_get_temp_dir(), 'excel_') . '.xls';
					log_message('debug', 'tmpFilePath - ' . $tmpFilePath);
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
					$objWriter->save($tmpFilePath);
					log_message('debug', 'tmpFilePath - ' . $tmpFilePath);
	
					// 4. Upload to S3
					$upload_success = $this->s3_upload->upload_file($tmpFilePath, $folder_name, $filename);
					log_message('debug', 'upload_success - ' . $upload_success);
					@unlink($tmpFilePath);
	
					if (!$upload_success) {
						log_message('debug', 'S3 upload failed.');
						$this->auth->set_error_message("S3 upload failed.");
						redirect($this->excel_payment_sheet_m->cnt["url"]);
					}else{
						// $s3_file_url =$this->s3_upload->get_aws_file($filename);
						echo json_encode(array("is_success" => true, "message" => "Excel file updated successfully!", "filename" => $filename));
			            return;
					}
	
				} else {
					$this->auth->set_error_message("Please correct the form errors.");
				}
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		$tds_data = $this->excel_payment_sheet_m->index($id);
		$output_data["update_data"] = $tds_data[0];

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
		log_message('debug', 'generate_excel_sheet');
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$cnt = $this->excel_payment_sheet_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_9_2";
		$child = $cnt_child[$cnt_key];
	
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if ($_POST) {
				$validation_rules = [
					['field' => 'debit_ac', 'label' => 'Debit Account', 'rules' => 'trim|required|numeric'],
					['field' => 'beneficiary_ac_number', 'label' => 'Beneficiary Account Number', 'rules' => 'trim|required|numeric'],
					['field' => 'beneficiary_name', 'label' => 'Beneficiary Name', 'rules' => 'trim|required'],
					['field' => 'amount', 'label' => 'Amount', 'rules' => 'trim|required|numeric|greater_than[0]'],
					['field' => 'payment_type', 'label' => 'Payment Type', 'rules' => 'trim|required|in_list[N]'],
					['field' => 'payment_date', 'label' => 'Payment Date', 'rules' => 'trim|required'],
					['field' => 'ifsc_code', 'label' => 'IFSC Code', 'rules' => 'trim|required'],
					['field' => 'payment_status', 'label' => 'Payment Status', 'rules' => 'trim|required|in_list[0,1]'],
					['field' => 'beneficiary_email', 'label' => 'Beneficiary Email', 'rules' => 'trim'],
					['field' => 'file_name', 'label' => 'File Name', 'rules' => 'trim|required'],
					['field' => 'beneficiary_mobile', 'label' => 'Beneficiary Mobile', 'rules' => 'trim|numeric|min_length[10]|max_length[15]'],
					['field' => 'remarks', 'label' => 'Remarks', 'rules' => 'trim'],
				];
				$this->form_validation->set_rules($validation_rules);
				log_message('debug', 'form_validation - ' . $this->form_validation->run());

				if ($this->form_validation->run() === true) {
					$postData = $this->input->post();
	
					// 1. Save to DB
					$filename = $postData['file_name'] . '.xls';
					$folder_name = 'Payment/' . date('Y') . '-' . (date('m') <= 3 ? date('Y') - 1 : date('Y') + 1) . '/';
					$postData['file_path'] = $folder_name . $filename;
					log_message('debug', 'file_path - ' . $postData['file_path']);
					$inserted = $this->excel_payment_sheet_m->post();
					if (!$inserted) {
						$this->auth->set_error_message("Database insertion failed.");
						redirect(current_url());
						return;
					}
	
					// 2. Prepare Excel
					$headers = [
						'Debit A/c Number', 'Beneficiary A/c Number', 'Beneficiary Name', 'Amount',
						'Payment Type', 'Payment date', 'IFSC Code', 'Payable Location', 'Print Location',
						'Beneficiary.Mobile No.', 'Beneficiary email-id', 'Bene Address 1', 'Bene Address 2',
						'Bene Address 3', 'Bene Address 4', 'Add detail 1', 'Add detail 2', 'Add detail 3',
						'Add detail 4', 'Add detail 5', 'Remarks',
					];
					$fieldToHeaderMap = [
						'debit_ac' => 'Debit A/c Number',
						'beneficiary_ac_number' => 'Beneficiary A/c Number',
						'beneficiary_name' => 'Beneficiary Name',
						'amount' => 'Amount',
						'payment_type' => 'Payment Type',
						'payment_date' => 'Payment date',
						'ifsc_code' => 'IFSC Code',
						'beneficiary_mobile' => 'Beneficiary.Mobile No.',
						'beneficiary_email' => 'Beneficiary email-id',
						'remarks' => 'Remarks',
					];
	
					$objPHPExcel = new PHPExcel();
					$sheet = $objPHPExcel->setActiveSheetIndex(0);
	
					foreach ($headers as $col => $header) {
						$sheet->setCellValueByColumnAndRow($col, 1, $header);
					}
	
					foreach ($fieldToHeaderMap as $field => $headerName) {
						$col = array_search($headerName, $headers);
						$value = $postData[$field] ?? '';
						if ($field == 'payment_date') {
							$value = strtoupper(date('d-M-Y', strtotime($value)));
						}
						$sheet->setCellValueExplicitByColumnAndRow($col, 2, $value, PHPExcel_Cell_DataType::TYPE_STRING);
					}
	
					// 3. Save to temp file
					$tmpFilePath = tempnam(sys_get_temp_dir(), 'excel_') . '.xls';
					log_message('debug', 'tmpFilePath - ' . $tmpFilePath);
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
					$objWriter->save($tmpFilePath);
					log_message('debug', 'tmpFilePath - ' . $tmpFilePath);
	
					// 4. Upload to S3
					$upload_success = $this->s3_upload->upload_file($tmpFilePath, $folder_name, $filename);
					log_message('debug', 'upload_success - ' . $upload_success);
					@unlink($tmpFilePath); // Clean up
	
					if (!$upload_success) {
						log_message('debug', 'S3 upload failed.');
						$this->auth->set_error_message("S3 upload failed.");
						redirect($this->excel_payment_sheet_m->cnt["url"]);
					}else{
						// $s3_file_url =$this->s3_upload->get_aws_file($filename);
						echo json_encode(array("is_success" => true, "message" => "Excel file generated successfully!", "filename" => $filename));
			            return;
					}
	
				} else {
					$this->auth->set_error_message("Please correct the form errors.");
				}
			}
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
		$data['main_content'] = "administrative/payment_sheet/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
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

	public function view_aws_file($id = NULL) {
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
		$filename = $this->excel_payment_sheet_m->get_aws_file_name($id);

		if ($filename) {
			$filePath = $this->payment_folder_name . $financialYear . '/' . $filename . '.xls';
			// echo "<pre>";
			// print_r($filePath);
			// die;
	
			$object = $this->s3_upload->get_file($filePath);
	
			if ($object && isset($object->body)) {
				$download_filename = $filename . '.xls'; // Ensure extension is present
			
				header('Content-Description: File Transfer');
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment; filename="' . $download_filename . '"');
				header('Content-Transfer-Encoding: binary');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . strlen($object->body));
				ob_clean(); // Clean output buffer
				flush();
				echo $object->body;
				exit;
			} else {
				show_error('File not found or failed to load from S3.', 404);
			}
		} else {
			show_error('Invalid filename.', 400);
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
		$message = NULL;
		$is_success = FALSE;


		$result = $this->excel_payment_sheet_m->update_status($id, $status);
		if ($result) {
			$message = "Excel payment sheet status updated successfully!";
			$is_success = TRUE;
		} else {
			$message = "Failed to update excel payment sheet status!";
		}

		echo json_encode(array("is_success" => $is_success, "message" => $message));
		return;
	}
	
	
}



