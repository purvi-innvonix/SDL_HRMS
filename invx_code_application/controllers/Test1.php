<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/My_CI_controller.php';

class Test1 extends My_CI_controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {

		$this->load->library("excel");
		//$this->load->helper("download");

		$object = new PHPExcel();
		$object->setActiveSheetIndex(0);

		$table_columns = array("Name", "Address", "Gender", "Designation", "Age");

		$column = 0;

		foreach ($table_columns as $field) {
			$object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
			$column++;
		}

		$excel_row = 2;

		$object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, 'name');
		$object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, 'address');
		$object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, 'name');
		$object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, 'name');
		$object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, 'name');

		$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Employee_Data.xls"');
		// header('Cache-Control: max-age=1');

		$object_writer->save('php://output');

	}

	public function exports_data() {
		$data[] = array("SR.NO", "UAN", "MEMBER NAME", "GROSS WAGES", "EPF WAGES", "EPS WAGES", "EDLI WAGES", "EPF CONTRI REMMITED", "EPS_CONTRI REMMITED", "EPF_EPS_DIFF_REMMITED", "NCP DAYS", "REFUND OF ADVANCES", "DOL");
		$data1[] = array("Name1", "Address1", "Gender1", "Designation1", "Age1");
		header("Content-type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"employee_PF_detail" . ".xls\"");
		header("Pragma: no-cache");
		header("Expires: 0");

		$handle = fopen('php://output', 'w');

		foreach ($data as $data) {
			fputcsv($handle, $data);
		}
		foreach ($data1 as $data) {
			fputcsv($handle, $data);
		}
		fclose($handle);
		exit;
	}
}