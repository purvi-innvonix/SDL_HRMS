<?php 

defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'controllers/My_CI_controller.php';

class Generate_tds extends My_CI_controller{

    public function __construct(){
        parent::__construct();
        if ($this->auth->is_logged_in()) {

		} else {
			redirect(base_url());
		}
		$this->load->model("administrative/generate_tds_m");

		$this->load->library('form_validation');
	
		if (!($this->auth->is_privileged($this->generate_tds_m->cnt["privilege_key"], $this->generate_tds_m->cnt["privilege_require"]))) {

			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
    }

    public function index() {
			
		$cnt = $this->generate_tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_1";
		$child = $cnt_child[$cnt_key];
		$message = NULL;
		$is_success = FALSE;
		$uacc_id = NULL;
      
		if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
			$preference_setting = get_preference_setting();
			$quarter_year_limit = $preference_setting['quarter_year_limit'];
			$start_quarter = date('Y', strtotime('-' . $quarter_year_limit . ' year', strtotime(date("Y"))));
			$count = 0;
			$temp = 0;
			$year_list = array();
			$quarter_temp = array();
			$current_year = date('Y');
			if(in_array(date('m'), [1,2,3])){
				$current_year = $current_year - 1;
			}
			$quarter_array = array_combine(range($current_year, $start_quarter), range($current_year, $start_quarter));

			foreach ($quarter_array as $key => $value) {
				$quarter_temp[$count] = $value;
				$count++;
			}

			foreach ($quarter_temp as $key => $value) {
				$year_list[$temp] = $value . ' - ' . ($value + 1);
				$temp++;
			}
			$quarter = !empty($_GET['financialyear']) ? $_GET['financialyear'] : $year_list[0];
			$show_quarter = str_replace(' ', '', $quarter);

			if($show_quarter){
				$getYear = explode("-",$show_quarter);
				
				if($getYear){
					$startYear = $getYear[0];
					$endYear = $getYear[1];
				}
			}
			$user_stage = (isset($_GET['user_stage']) && (string) $_GET['user_stage'] === '0') ? '0' : '1';
			$user_suspend = (isset($_GET['user_suspend']) && (string) $_GET['user_suspend'] === '1') ? '1' : '0';

			// Only the 20 employees of the requested page are loaded.
			$this->load->helper('listing');
			$uacc_id = !empty($_GET["tds_uacc_id"]) ? $_GET["tds_uacc_id"] : NULL;
			$startYear = isset($startYear) ? $startYear : NULL;
			$endYear = isset($endYear) ? $endYear : NULL;
			$total_records = $this->generate_tds_m->count_listing_users($uacc_id, $startYear, $endYear, $user_stage, $user_suspend);
			$offset = listing_offset($this->input->get('offset'), $total_records);
			$output_data["view_data"] = $this->generate_tds_m->get_all_tds_user_detail($uacc_id, $startYear, $endYear, $user_stage, $user_suspend, LISTING_PAGE_SIZE, $offset);
			$output_data["month_totals"] = $this->generate_tds_m->get_tds_month_totals($uacc_id, $startYear, $endYear, $user_stage, $user_suspend);
			$output_data["total_records"] = $total_records;
			$output_data["offset"] = $offset;
			// echo "<pre>";
			// print_r($output_data["view_data"]);die;
		
		} else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
		
		$output_data["year_list"] = $year_list;
		$output_data["tds_uacc_id"] = $uacc_id;
		$output_data["user_stage"] = isset($user_stage) ? $user_stage : NULL;
		$output_data["user_suspend"] = isset($user_suspend) ? $user_suspend : NULL;
		$output_data["cnt_settings"] = array(
			"cnt" => $cnt,
			"cnt_child" => $cnt_child,
			"cnt_key" => $cnt_key,
			"child" => $child,
		);

		// Page changes only need the rows and the pager.
		if ($this->input->is_ajax_request()) {
			$this->load->view('administrative/generate_tds_management/list', array('output_data' => $output_data));
			return;
		}

		$output_data["employee_list"] = $this->generate_tds_m->get_tds_employee_list(
			$output_data["user_stage"],
			$output_data["user_suspend"],
			isset($startYear) ? $startYear : NULL,
			isset($endYear) ? $endYear : NULL
		);

		
		$this->load->vars("active_menu_key", $cnt_key);

		$data['output_data'] = $output_data;
		
		$data['main_content'] = "administrative/generate_tds_management/index";
		$data['page_title'] = $child["full_title"];
		$this->load->view('templates/template', $data);
	}

	public function put() {
		
		$cnt = $this->generate_tds_m->cnt;
        $cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_2";
		$child = $cnt_child[$cnt_key];
		$cnt_key3 = "cnt_16_10_3";
		$child3 = $cnt_child[$cnt_key3];
		$message = NULL;
		$success = NULL;  
		$is_success = FALSE;
		$editableData = array();
		if ($this->input->is_ajax_request()) {
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
			  $amount = isset($_POST['tds_amount']) ? $_POST['tds_amount'] :'';
			  $uacc_id= isset($_POST['uacc_id']) ?  $_POST['uacc_id'] :'';
			  $editid= isset($_POST['editid']) ? $_POST['editid'] :'';
			  $startYear= isset($_POST['tds_startyear_id']) ? $_POST['tds_startyear_id'] :'';
			  $endYear= isset($_POST['tds_endyear_id']) ? $_POST['tds_endyear_id'] :'';
			  $editableData= isset($_POST['editableData']) ? $_POST['editableData'] :'';
			  $message = NULL;
			  $is_success = FALSE;
			  if (empty($editid)) {
					$result = $this->generate_tds_m->update_amount($uacc_id, NULL, $amount, $startYear, $endYear , $editableData);
					if ($result) {
						$message = "All months TDS has been created.";
						$is_success = TRUE;
					} else {
						$message = "Failed to update All months TDS!";				
					}
					$this->auth->clear_messages();
					echo json_encode(array("is_success" => $is_success, "message" => $message));
					return;   
			  }else{
					$result = $this->generate_tds_m->update_amount($uacc_id, $editid ,$amount);
					if ($result) {
						$is_success = TRUE;
						$message = "TDS amount updated successfully!";
					} else {
						$message = "Failed to update TDS amount!";
					}
				
					$this->auth->clear_messages();
					echo json_encode(array("is_success" =>$is_success, "message" => $message));
					return;
			  }
			}else{
				echo json_encode(array("is_success" => $is_success, "message" => $message));
				return;  
			}
		}else{
			echo json_encode(["is_success" => false, "message" => "Unauthorized access"]);
			return;
		}

	}

	public function generteTDSData(){

		$start_year = $_GET['start'];
		$endYear = $_GET['end'];
		$return = FALSE;

		$sql_select = array("t1.uacc_id");
		$this->db->select($sql_select);
		$this->db->from('user_accounts t1');
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->where('t1.is_admin', FALSE);
		$user_list = $this->db->get()->result_array();

		if($user_list){
			$return = GenerateTDSYear($start_year, $endYear , $user_list , NULL);
		}else{
			echo "Failed to generate data";die;
		}

		if($return == TRUE){
			echo "TDS data generated succesfully";die;
		}
	}
	public function export_excel(){
		
		$output_data = array();
		$cnt = $this->generate_tds_m->cnt;
		$cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_1";
		$child = $cnt_child[$cnt_key];
		$cnt_url = $cnt['url'];

		if($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])){
			
			if(isset($_GET['uacc_id']) && isset($_GET['financialyear']) && !empty($_GET['financialyear'])){
				
				$year = trim($_GET['financialyear']); 
				$year = str_replace(' ', '', $year);   

				$yearParts = explode('-', $year);
				if (count($yearParts) !== 2) {
					show_error("Invalid financial year format", 400);
				}

				$startYear = $yearParts[0];
				$endYear = $yearParts[1];   
				$pageTitle = strtoupper('INCOME TAX REPORT FOR THE FINANCIAL YEAR OF' . ' ' . $startYear . ' - ' . $endYear); //set first row of sheet page title

				$filename = "TDS_report_".$year.".xlsx";

				$this->load->helper('download');  
				$this->load->library('excel');	

				$user_stage = (isset($_GET['user_stage']) && (string) $_GET['user_stage'] === '0') ? '0' : '1';
				$user_suspend = (isset($_GET['user_suspend']) && (string) $_GET['user_suspend'] === '1') ? '1' : '0';

				if(isset($_GET['uacc_id']) && !empty($_GET['uacc_id'])){
					$uacc_id = $_GET["uacc_id"];
					$listInfo = $this->generate_tds_m->get_all_tds_user_detail($uacc_id ,$startYear, $endYear, $user_stage, $user_suspend);
				}else{
					$listInfo = $this->generate_tds_m->get_all_tds_user_detail(NULL,$startYear, $endYear, $user_stage, $user_suspend);
				}
            
				if ($listInfo) {
					
					$objPHPExcel = new PHPExcel();

					$objPHPExcel->setActiveSheetIndex(0);

					$sheet = $objPHPExcel->getActiveSheet()->setTitle('TDS Report');

					$styleHeader = [
						'font'  => array(
							'bold'  => true,
							'size'  => 10,
						),
						'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
						'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
						 'fill' => [
							'type' => PHPExcel_Style_Fill::FILL_SOLID,
							'color' => ['rgb' => 'D9EAD3'] // Light green background
						]
					];
					$styleData = [
						'font'  => array(
							'bold'  => false,
							'size'  => 10,
						),
						'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
						'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
					];
					
					$header = ['Sr. No.', 'Employee Name'];
					
					for ($m = 4; $m <= 12; $m++) {
						$header[] = date('M-y', mktime(0, 0, 0, $m, 1, $startYear));
					}
					for ($m = 1; $m <= 3; $m++) {
						$header[] = date('M-y', mktime(0, 0, 0, $m, 1, $endYear));
					}
					$header[] = 'Yearly Total';

					$colCount = count($header);
					$endCol = PHPExcel_Cell::stringFromColumnIndex($colCount - 1);

					// Set Page Title in Row 1
					$sheet->getRowDimension('1')->setRowHeight(20);
					$sheet->mergeCells("A1:{$endCol}1");
					$sheet->setCellValue("A1", $pageTitle);
					$sheet->getStyle("A1:{$endCol}1")->applyFromArray([
						'font' => ['bold' => true, 'size' => 12],
						'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
					]);

					// Set Header in Row 3
					$sheet->fromArray($header, NULL, 'A3');
					$sheet->getStyle('A3:' . $endCol . '3')->applyFromArray($styleHeader);

					// Start Data from Row 4
					$row = 4;
					$srNo = 1;

					foreach ($listInfo as $element) {
						$monthly_data = isset($element['monthly_data']) ? $element['monthly_data'] : [];
						$full_name = ucwords($element['first_name'] . ' ' . $element['last_name']);

						$rowData = [$srNo++, $full_name];					
						$total = 0;

						// Loop April to March
						for ($m = 4; $m <= 12; $m++) {
							$tds = isset($monthly_data[$m][0]['tds_amount']) ? $monthly_data[$m][0]['tds_amount'] : 0.00;
							$rowData[] = (float) $tds;
							$total += $tds;
						}
						for ($m = 1; $m <= 3; $m++) {
							$tds = isset($monthly_data[$m][0]['tds_amount']) ? $monthly_data[$m][0]['tds_amount'] : 0.00;
							$rowData[] = (float) $tds;
							$total += $tds;
						}

						$rowData[] = (float) $total;
						// Add to column totals (start at 2, as 0 and 1 are Sr. No. and Name)
						for ($i = 2; $i < $colCount; $i++) {
							$totals[$i] += isset($rowData[$i]) ? $rowData[$i] : 0;
						}

						$sheet->fromArray($rowData, NULL, 'A' . $row);
						// $colIndex = 2; 
						for ($i = 0; $i < count($rowData); $i++) {
							$cell = PHPExcel_Cell::stringFromColumnIndex($i) . $row;
							$value = $rowData[$i];

							if (is_numeric($value)) {
								$sheet->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_NUMERIC);
								
								//  Sr. No. column (index 0) should not have decimals
								if ($i == 0) {
									$sheet->getStyle($cell)->getNumberFormat()->setFormatCode('0'); // Integer only
								} else {
									$sheet->getStyle($cell)->getNumberFormat()->setFormatCode('0.00'); // Two decimal places
								}
								
							} else {
								$sheet->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
							}
							
						}

						$sheet->getStyle('A' . $row . ':' . $sheet->getHighestColumn() . $row)->applyFromArray($styleData);
						$row++;
					}

					
					// Set fixed width for April to March columns (C to N)
					for ($colIndex = 2; $colIndex < 14; $colIndex++) {
						$colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
						$sheet->getColumnDimension($colLetter)->setAutoSize(false); // IMPORTANT
						$sheet->getColumnDimension($colLetter)->setWidth(11);       // Fixed width
					}

					// Auto-size all other columns except C to N
					foreach (range('A', $sheet->getHighestColumn()) as $col) {
						if (in_array($col, range('C', 'N'))) continue;
						$sheet->getColumnDimension($col)->setAutoSize(true);
					}


					// Write overall total row
					$sheet->setCellValue("A{$row}", 'Overall Monthly Total');
					$sheet->mergeCells("A{$row}:B{$row}");
					$sheet->getStyle("A{$row}:B{$row}")->applyFromArray($styleHeader);

					for ($colIndex = 2; $colIndex < $colCount; $colIndex++) {
						$colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
						$cell = $colLetter . $row;
						$sheet->setCellValue($cell, $totals[$colIndex]);
						$sheet->getStyle($cell)->applyFromArray($styleHeader);
						$sheet->getStyle($cell)->getNumberFormat()->setFormatCode('0.00');
					}

					// Sr No column format integer for total row
					$sheet->getStyle('A' . $row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);

					// Output file
					$filename = "TDS_Report_{$startYear}_{$endYear}.xlsx";
					header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); 
					header("Content-Disposition: attachment;filename=\"{$filename}\"");
					header('Cache-Control: max-age=0'); 
					$writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$writer->save('php://output');
					
				} else {
					$this->auth->set_error_message("Data not found for requested year");
					$this->session->set_flashdata($this->auth->get_messages_array());
					redirect($cnt_url);
			 	} 

			}else{
				$this->auth->set_error_message("Year not found for export as excel");
				$this->session->set_flashdata($this->auth->get_messages_array());
				redirect($cnt_url);
			}
		}else {
			$this->auth->set_error_message($this->config->item("access_right_msg"));
			$this->session->set_flashdata($this->auth->get_messages_array());
			redirect(base_url());
		}
	}

	public function lock_tds(){
	   
		$cnt = $this->generate_tds_m->cnt;
        $cnt_child = $cnt["childs"];
		$cnt_key = "cnt_16_10_2";
		$child = $cnt_child[$cnt_key];
		$cnt_key3 = "cnt_16_10_3";
		$child3 = $cnt_child[$cnt_key3];
		
		if ($this->input->is_ajax_request()) {
			
			header('Content-Type: application/json');
			if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"]) || $this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
				$year = isset($_POST['year']) ? $_POST['year'] :'';
				$message = NULL;
				$is_success = FALSE;
				$month = isset($_POST['month']) ? $_POST['month'] :'';
				$monthName = DateTime::createFromFormat('!m', $month)->format('F');
                   
				$result = $this->generate_tds_m->lock_tds($year, $month);
				if ($result === TRUE) {
					$message = "TDS for the month of ${monthName} has been successfully locked.";
					$is_success = TRUE;
				} elseif ($result === "already_locked") {
					$message = "TDS for the month of ${monthName} has been already locked.";
					$is_success = FALSE;
				} else {
					$message = "Failed to lock ${monthName} month TDS!";
					$is_success = FALSE;
				}
				$this->auth->clear_messages();
				echo json_encode(array("is_success" =>$is_success, "message" => $message));
				return;   
			}else{
				echo json_encode(array("is_success" =>$is_success, "message" => $message));
				return;  
			}
		}else{
			echo json_encode(["is_success" => false, "message" => "Unauthorized access"]);
			return;
		}
	}

	
}
?>