<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';
class Salary_filter extends My_CI_controller {

	public function __construct() {
		parent::__construct();
		if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->driver('cache');
		$this->load->library('S3_upload');
		$this->load->library('S3');
		$s3_config = $this->config->item('s3');
		$this->load->model("salary/salary_filter_m");
		if (!($this->auth->is_privileged($this->salary_filter_m->cnt["privilege_key"], $this->salary_filter_m->cnt["privilege_require"]))) {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function index() {
		$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$child_insert = $cnt_child["cnt_16_7_2"];
		$child_update = $cnt_child["cnt_16_7_3"];
		$message = NULL;
		$is_success = FALSE;
		$status = $department = $designation = $user_account = $req_view_month = $req_view_year = NULL;

		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			if (isset($_GET) && !empty($_GET)) {

				if (isset($_GET['department']) && !empty($_GET['department'])) {
					$department = $_GET['department'];
				}
				if (isset($_GET['designation']) && !empty($_GET['designation'])) {
					$designation = $_GET['designation'];
				}
				if (isset($_GET['user_account']) && !empty($_GET['user_account'])) {
					$user_account = $_GET['user_account'];
				}

				if (isset($_GET['req_view_month']) && !empty($_GET['req_view_month'])) {
					$req_view_month = $_GET['req_view_month'];
				}

				if (isset($_GET['req_view_year']) && !empty($_GET['req_view_year'])) {
					$req_view_year = $_GET['req_view_year'];
				}

				if (isset($_GET['is_active']) && !empty($_GET['is_active'])) {
					$is_active = "1";
				}elseif(isset($_GET['is_active']) && empty($_GET['is_active'])){
					$is_active = "2";
				}else{
					$is_active = "";
				}

				if (isset($_GET['is_block']) && !empty($_GET['is_block'])) {
					$is_block = "1";
				}elseif(isset($_GET['is_block']) && empty($_GET['is_block'])){
					$is_block = "2";
				}else{
					$is_block = "";
				}

			} else {
				$last_month = date('Y-m-d', strtotime('first day of last month'));
				$req_view_month = date('m', strtotime($last_month));
				$req_view_year = date('Y', strtotime($last_month));
			}
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}

		// Users who can neither add nor update only ever see their own slips.
		// The rows themselves are loaded page by page from ajax_list().
		if (!$this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]) && !$this->auth->is_privileged($child_insert["privilege_key"], $child_insert["privilege_require"])) {
			$user_account = $this->salary_filter_m->current_user["uacc_id"];
		}

		$output_data["is_success"] = $is_success;
		$output_data["message"] = $message;
		$output_data["req_view_month"] = $req_view_month;
		$output_data["req_view_year"] = $req_view_year;
		$output_data["department"] = $department;
		$output_data["designation"] = $designation;
		$output_data["user_account"] = $user_account;
		$output_data["status"] = $status;
		$output_data["is_active"] = $is_active;
		$output_data["is_block"] = $is_block;

		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		$data['main_content'] = "salary_management/create/filter";
		$data['page_title'] = $child["full_title"] . " - " . $this->salary_filter_m->cnt["full_title"];
		$this->load->view('templates/template', $data);
	}

	/**
	 * Server-side DataTables JSON source for the Payslip listing.
	 */
	public function ajax_list() {
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$child = $cnt_child["cnt_16_7_1"];
		$child_insert = $cnt_child["cnt_16_7_2"];
		$child_update = $cnt_child["cnt_16_7_3"];

		if (!$this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			return $this->output->set_status_header(403)->set_content_type('application/json')->set_output(json_encode(array("error" => $this->config->item("access_right_msg"))));
		}

		$filters = array();
		foreach (array('month', 'year', 'user_account', 'department', 'designation', 'is_active', 'is_block') as $key) {
			$filters[$key] = $this->input->post($key);
		}
		$current_user_id = $this->salary_filter_m->current_user["uacc_id"];
		if (!$this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]) && !$this->auth->is_privileged($child_insert["privilege_key"], $child_insert["privilege_require"])) {
			$filters['user_account'] = $current_user_id;
			$filters['is_active'] = $filters['is_block'] = '';
		}

		$is_admin = $this->auth->is_admin();
		$allow_update = $is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"));
		$allow_insert = $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"));
		$file_link = $cnt["url"] . ($allow_update ? "get_aws_file/" : "get_sal_slip/");

		$search = $this->input->post('search');
		$search = isset($search['value']) ? trim($search['value']) : '';
		$order = $this->input->post('order');
		$order_column = isset($order[0]['column']) ? (int) $order[0]['column'] : -1; // -1 = no column sort chosen
		$order_dir = (isset($order[0]['dir']) && $order[0]['dir'] === 'desc') ? 'desc' : 'asc';
		$start = max(0, (int) $this->input->post('start'));
		$length = $this->input->post('length') === NULL ? 20 : (int) $this->input->post('length');

		$total = $this->salary_filter_m->count_payslips($filters, $search);
		$rows = $this->salary_filter_m->get_payslip_page($filters, $search, $order_column, $order_dir, $start, $length);

		$data = array();
		foreach ($rows as $value) {
			$actions = NULL;
			if ($is_admin || !$allow_insert || ($allow_insert && $value["uacc_id"] == $current_user_id)) {
				$actions .= "<li><a title='View / Download' data-popup='tooltip' class='pdfUrlPass' data-link='" . $file_link . $value["id"] . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
			}
			if ($allow_insert || $allow_update) {
				$actions .= "<li><a title='Send' data-popup='tooltip' class='send_pdf_email' data-user='" . $value["uacc_id"] . "' data-id='" . $value["id"] . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";
			}
			$data[] = array(
				html_escape($value["salm_employee_name"]),
				html_escape($value["dept_name"]),
				html_escape($value["desg_name"]),
				html_escape($value["salm_month_year_title"]),
				"<ul class='icons-list'>" . $actions . "</ul>",
			);
		}

		return $this->output->set_content_type('application/json')->set_output(json_encode(array(
			"draw" => (int) $this->input->post("draw"),
			"recordsTotal" => $total,
			"recordsFiltered" => $total,
			"data" => $data,
		)));
	}

	public function export_excel(){
		$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_16_7_3"];
		$cnt_url = $cnt['url'];

		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			if(isset($_GET['req_view_month']) && !empty($_GET['req_view_month']) && isset($_GET['req_view_year']) && !empty($_GET['req_view_year'])){
				$month = $_GET['req_view_month'];
				$year = $_GET['req_view_year'];
				$filename = "pay_slip_". $month."-".$year.".xlsx";

				 $this->load->helper('download');  
				 $this->load->library('excel');	
				 $listInfo = $this->salary_filter_m->export_excel($month, $year);

				if($listInfo){
					$objPHPExcel = new PHPExcel();
					$styleArray = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayData = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'font'  => array(
							'bold'  => true,
							//'size'  => 16,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);
					$styleArrayRecord = array(
						'alignment' => array(
							'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
						),
						'borders' => array(
							'allborders' => array(
							  'style' => PHPExcel_Style_Border::BORDER_THIN
							)
						  )
					);

					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:A1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('B1:B1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('C1:E1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('F1:F1');
					$objPHPExcel->getActiveSheet()->getStyle("C1:E1")->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Deduction');
					// set Header
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'MEMBER NAME')->getStyle('A2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'GROSS WAGES')->getStyle('B2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'EPF CONTRI REMMITED')->getStyle('C2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'EPS_CONTRI REMMITED')->getStyle('D2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'PT')->getStyle('E2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'NET PAYABLE')->getStyle('F2')->applyFromArray($styleArrayData);
					// set Row
					$rowCount = 3;
					foreach ($listInfo as $element) {
						// if(!empty($element['salm_ded_provident_fund']) && $element['salm_ded_provident_fund'] != 0 ){
							//find gross wages
							if ($element['salm_ded_leave_ded'] < $element['salm_current_ctc']) {
								$salm_GROSS_WAGES = $element['salm_current_ctc'] - $element['salm_ded_leave_ded'] - $element['salm_late_join_deduction'];
							} else {
								$salm_GROSS_WAGES = 0;
							}
							$salm_full_name = ucwords($element['full_name']);
							$salm_pt = $element['salm_ded_professional_tax'];
							$salm_epf = round($element['salm_ded_provident_fund']);
							$salm_net_amount = $element['salm_net_amount'];

							/*$salm_EPF_WAGES = $salm_GROSS_WAGES * 0.30;
							if ($salm_EPF_WAGES > 15000) {
								$salm_EPF_WAGES = 15000;
							}
							$salm_EPF_Cont = round($salm_EPF_WAGES * 0.12);
							$salm_pt = $element['salm_ded_professional_tax'];
							$net_amount = $salm_GROSS_WAGES - ($salm_EPF_Cont + $salm_EPF_Cont + $salm_pt);*/
							$net_amount = $salm_GROSS_WAGES - ($salm_epf + $salm_epf + $salm_pt);

							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $salm_full_name)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $salm_GROSS_WAGES)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $salm_epf)->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $salm_epf)->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $salm_pt)->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $salm_net_amount)->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							//$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $net_amount)->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							//$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, round($salm_EPF_Cont))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							//$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, round($element['salm_ded_provident_fund']))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							//$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['sal_deduction'])->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
						// }
					}
					
					// Auto size columns for each worksheet
					foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
						$objPHPExcel->setActiveSheetIndex($objPHPExcel->getIndex($worksheet));
						//$objPHPExcel->setActiveSheetIndex(0);
						$sheet = $objPHPExcel->getActiveSheet();
						$cellIterator = $sheet->getRowIterator()->current()->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(true);
						foreach ($cellIterator as $cell) {
							$sheet->getColumnDimension($cell->getColumn())->setAutoSize(true);
						}
					}

					// download file
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
				}else{
					$this->auth->set_error_message("Data not found for requested month and year");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
				}	
			}else{
				$this->auth->set_error_message("Month and year not found for export as excel");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function export_excel_epf(){
		$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$child1 = $cnt_child["cnt_16_7_3"];
		$cnt_url = $cnt['url'];

		if ($this->auth->is_privileged($child1["privilege_key"], $child1["privilege_require"])) {
			if(isset($_GET['req_view_month']) && !empty($_GET['req_view_month']) && isset($_GET['req_view_year']) && !empty($_GET['req_view_year'])){
				$month = $_GET['req_view_month'];
				$year = $_GET['req_view_year'];
				$filename = "pay_slip_". $month."-".$year.".xlsx";

				// $this->load->helper('download');  
				// $this->load->library('excel');	
				$listInfo = $this->salary_filter_m->get_excel_data($month, $year);

				if($listInfo){
					/*$objPHPExcel = new PHPExcel();
					$objPHPExcel->setActiveSheetIndex(0);
					// set Header
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'First Name');
					$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Last Name');
					$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'CTC');
					$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Basic');
					$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PT');
					$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'PF');
					$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Deduction');
					// set Row
					$rowCount = 2;
					foreach ($listInfo as $element) {
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element['first_name']);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element['last_name']);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element['sal_ctc']);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element['sal_basic']);
						$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element['sal_prof_tax']);
						$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element['sal_pf']);
						$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element['sal_deduction']);
						$rowCount++;
					}

					// download file
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');*/
				}else{
					//$this->auth->set_error_message("Data not found for requested month and year");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
				}	
			}else{
				$this->auth->set_error_message("Month and year not found for export as excel");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function get_user_details(){
		$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$child_insert = $cnt_child["cnt_16_7_2"];
		$child_update = $cnt_child["cnt_16_7_3"];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;
		$response = $message = NULL;

		if ($this->input->is_ajax_request()) {
			if ($this->auth->is_privileged($child_insert["privilege_key"], $child_insert["privilege_require"]) || $this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]) ) {
				header('Content-Type: application/json');
				$uacc_id = trim($this->input->post("uacc_id"));
				if(is_numeric($uacc_id)){
					$get_response = $this->salary_filter_m->get_user_details($uacc_id);
					if($get_response){
						$uacc_active = $get_response->uacc_active;
						$response['uacc_personal_email'] = $get_response->uacc_personal_email;
						$response['uacc_active'] = $uacc_active;
						if($uacc_active){	
							$response['uacc_email'] = $get_response->uacc_email;
						}
						$is_success = TRUE;
					}
				}else{
					$message = $this->auth->set_error_message("Invalid method");
				}
			}else{
				$message = $this->config->item("access_right_msg");
			}
			$this->auth->clear_messages();
			echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "response" => $response));
			return;
		}else {
			$this->auth->set_error_message("Invalid method");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	//Send email
	public function send_email() {
		$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$child_insert = $cnt_child["cnt_16_7_2"];
		$child_update = $cnt_child["cnt_16_7_3"];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;
		$response = $message = NULL;

		header('Content-Type: application/json');
		if ($this->auth->is_privileged($child_insert["privilege_key"], $child_insert["privilege_require"]) || $this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]) ) {
			$salary_id = trim($_GET['sal_id']);
			$company_email = trim($_GET['company_email']);
			$personal_email = trim($_GET['personal_email']);
			//$pageURL = urldecode($_GET['redirect_url']);
			$pageURL = $_GET['redirect_url'];

			if (isset($salary_id) && !empty($salary_id)) {
				if (!$this->salary_filter_m->is_exits($salary_id)) {
					$message = ucfirst("Request salary information has been not found");
					$this->auth->set_error_message($message);
				}else{
					if ($this->salary_filter_m->send_salary_pdf($salary_id, $company_email, $personal_email)) {
						$message = ucfirst("Email sent successfully");
						$this->auth->set_status_message($message);
					} else {
						$message = ucfirst("Error in sending email");
						$this->auth->set_error_message($message);
					}
				}
			} else {
				$message = ucfirst("Request has been not found");
				$this->auth->set_error_message($message);
			}
		} else {
			$message = $this->config->item("access_right_msg");
			$this->auth->set_error_message($message);
		}
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect($pageURL);
	}

	//Get Aws s3 bucket file, for Update permission user
	function get_aws_file($sal_id = NULL){
		$$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_3";
		$child = $cnt_child[$cnt_key];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;
		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			if(isset($_SERVER['HTTP_REFERER'])){
				$local_pdf = $this->salary_filter_m->get_or_create_local_salary_pdf($sal_id);
				if ($local_pdf) {
					header('Content-Type: application/pdf');
					header('Content-Length: ' . filesize($local_pdf['path']));
					header('Content-Disposition: inline; filename="' . $local_pdf['filename'] . '"');
					readfile($local_pdf['path']);
					exit;
				}
				$this->auth->set_error_message('Unable to create the local payslip PDF. Please contact the administrator to check the salary folder permissions.');
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
				return;
			}else{
				$this->auth->set_error_message("You can't access link directly");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else{
			$this->auth->set_error_message($this->config->item("access_right_msg"));
            $this->session->set_flashdata($this->auth->get_messages_array());
            redirect(base_url());
		}
	}

	//Get Aws s3 bucket file for view user permission
	function get_sal_slip($sal_id=NULL){
		$$output_data = array();
		$cnt = $this->salary_filter_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_7_1";
		$child = $cnt_child[$cnt_key];
		$cnt_url = $cnt['url'];
		$is_success = FALSE;

		$is_admin = $this->auth->is_admin();
		$current_user_id = $this->salary_filter_m->current_user['uacc_id'];
		if(isset($_SERVER['HTTP_REFERER'])){
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) ) {
				if(is_numeric($sal_id) && !empty($sal_id)){
					$getSalaryAwsData = $this->salary_filter_m->get_generated_salary_short_detail($sal_id);
					if($getSalaryAwsData){
						$uacc_id = $getSalaryAwsData['uacc_id'];
						if($uacc_id == $current_user_id || $is_admin){
							$local_pdf = $this->salary_filter_m->get_or_create_local_salary_pdf($sal_id);
							if ($local_pdf) {
								header('Content-Description: File Transfer');
								header('Content-Type: application/pdf');
								header('Content-Length: ' . filesize($local_pdf['path']));
								header('Content-Disposition: inline; filename="' . $local_pdf['filename'] . '"');
								header('Expires: 0');
								header('Cache-Control: must-revalidate');
								header('Pragma: public');
								readfile($local_pdf['path']);
								exit;
							}
							$this->auth->set_error_message('Unable to create the local payslip PDF. Please contact the administrator to check the salary folder permissions.');
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt_url);
							return;
						}else{
							$this->auth->set_error_message($this->config->item("access_right_msg"));
							$this->session->set_flashdata($this->auth->get_messages_array());
							redirect($cnt_url);
						}
					}else{
						$this->auth->set_error_message("Data not found");
						$this->session->set_flashdata($this->auth->get_messages_array());
						redirect(base_url());
					}
				}else{
					$this->auth->set_error_message("Invalid parameter");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
				}
			}else{
				$this->auth->set_error_message($this->config->item("access_right_msg"));
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect(base_url());
			}
		}else{
			$this->auth->set_error_message("You can't access link directly");
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

}

?>
