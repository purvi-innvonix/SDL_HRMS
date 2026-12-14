<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Salary_filter_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_16_7";
		$this->cnt = $this->cnt_settings["cnt_16"]["child"]["cnt_16_7"];
		$this->child = $this->cnt["childs"];
		$this->assets_key = ((isset($this->cnt["assets_key"]) && !empty($this->cnt["assets_key"])) ? $this->cnt["assets_key"] : NULL);
	}

	/* ---- Payslip listing (server-side DataTables) ---- */
	private function _payslip_query($filters, $search) {
		$this->db->from('salary_master t3');
		$this->db->join('user_accounts t1', 't1.uacc_id = t3.uacc_id', 'inner');
		$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'left');
		$this->db->join('user_dept t4', 't4.dept_id = t2.uacc_ext_dept_id', 'left');
		$this->db->join('user_desg t5', 't5.desg_id = t2.uacc_ext_designation', 'left');

		$columns = array('month' => 't3.salm_month_id', 'year' => 't3.salm_year_id', 'user_account' => 't1.uacc_id', 'department' => 't4.dept_id', 'designation' => 't5.desg_id');
		foreach ($columns as $key => $column) {
			if (!empty($filters[$key])) {
				$this->db->where($column, $filters[$key]);
			}
		}
		// "1" = yes, "2" = no, empty = not filtered
		if (!empty($filters['is_active'])) {
			$this->db->where('t1.uacc_active', $filters['is_active'] == '1' ? 1 : 0);
		}
		if (!empty($filters['is_block'])) {
			$this->db->where('t1.uacc_suspend', $filters['is_block'] == '1' ? 1 : 0);
		}

		if ($search !== '') {
			$this->db->group_start();
			$this->db->like('t3.salm_employee_name', $search);
			$this->db->or_like('t4.dept_name', $search);
			$this->db->or_like('t5.desg_name', $search);
			$this->db->or_like('t3.salm_month_year_title', $search);
			$this->db->group_end();
		}
	}

	public function get_payslip_page($filters, $search, $order_column, $order_dir, $start, $length) {
		$order = array(
			0 => array('t3.salm_employee_name'),
			1 => array('t4.dept_name'),
			2 => array('t5.desg_name'),
			3 => array('t3.salm_year_id', 't3.salm_month_id'),
		);
		$this->db->select('t1.uacc_id, t3.id, t3.salm_employee_name, t3.salm_month_year_title, t4.dept_name, t5.desg_name');
		$this->_payslip_query($filters, $search);
		if (isset($order[$order_column])) {
			foreach ($order[$order_column] as $column) {
				$this->db->order_by($column, $order_dir);
			}
		} else {
			// No column chosen (default view): mixed, non-alphabetical employee order.
			$this->db->order_by(random_user_order_sql('t1'), 'asc', FALSE);
		}
		$this->db->order_by('t3.id', 'asc');
		if ($length > 0) {
			$this->db->limit($length, $start);
		}
		return $this->db->get()->result_array();
	}

	public function count_payslips($filters, $search) {
		$this->_payslip_query($filters, $search);
		return $this->db->count_all_results();
	}

	public function get_excel_data(){
		$return_data = array();
		$message = NULL;
		$return_value = FALSE;
		$get_preference_setting = get_preference_setting();
		$req_month = $this->input->get("req_view_month");
		$req_month = date("F", mktime(0, 0, 0, $req_month, 10));
		$req_year = $this->input->get("req_view_year");

		$temp_generate_start_date = DateTime::createFromFormat('d/F/Y', "01/" . $req_month . "/" . $req_year);
		$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");

		$lead_to_next_month_dt = new DateTime($req_year . "-" . $req_month . "-" . "01");
		$lead_to_next_month_dt->sub(new DateInterval('P1M'));

		$this->db->select('t1.uacc_id, t2.*, t3.uacc_ext_join_date, t1.uacc_personal_email, t1.last_name, t3.uacc_ext_father_name, t3.uacc_dob, t3.uacc_ext_contact_no1, t3.uacc_ext_adhaar_card, t3.uacc_ext_adhaar_card_name, t3.uacc_ext_pan_no, t3.uacc_ext_pan_name, t3.uacc_ext_bank_username, t3.final_good_bye, t3.uacc_ext_resig_approve_notice_last_date');
		$this->db->from('user_accounts t1');
		$this->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$this->db->join('salary_master t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$this->db->where("salm_year_id", $generate_y);
		$this->db->where("salm_month_id", $generate_m);
		$this->db->where('t1.uacc_active', TRUE);
		$this->db->order_by("t1.first_name", "asc");
		$temp_salary_master_data = $this->db->get();

		if ($temp_salary_master_data->num_rows() > 0) {
			$salary_master_data = $temp_salary_master_data->result_array();
			$get_user_active_list = array();
			foreach ($salary_master_data as $salm_key => $salm_value) {
				$lead_to_next_month = 0;
				if (isset($salm_value["uacc_ext_join_date"]) && !empty($salm_value["uacc_ext_join_date"])) {
					$employee_date_of_joining_dt = new DateTime($salm_value['uacc_ext_join_date']);
					$employee_date_of_joining_dt_m = $employee_date_of_joining_dt->format("F");
					$employee_date_of_joining_dt_y = $employee_date_of_joining_dt->format("Y");

					$lead_to_next_month_dt_m = $lead_to_next_month_dt->format("F");
					$lead_to_next_month_dt_y = $lead_to_next_month_dt->format("Y");
					$get_user_active_list[] = $salm_value;
				}
			}
			$return_data["get_user_active_list"] = $get_user_active_list;
			$return_data["generate_start_date"] = $generate_start_date;
			if (count($return_data["get_user_active_list"])) {
				if ($this->generated_salary_pf_excel($return_data)) {
					$return_value = true;
					$this->auth->set_status_message("PF sheet generated successfully");
				} else {
					$return_value = false;
					$this->auth->set_error_message("Error occur during generete file");
				}
			} else {
				$return_value = false;
				$this->auth->set_error_message("Salary has been not generated of selected month year");
			}
		} else {
			$return_value = false;
			$this->auth->set_error_message("Salary has been not generated of selected month year");
		}
		return $return_value;
	}

	//Get user account details
	public function get_user_details($uacc_id){
		$return_data = FALSE;
		if($uacc_id){
			$this->db->select("t1.uacc_email,t1.uacc_personal_email,t1.uacc_active, t1.uacc_suspend, t1.first_name, t1.last_name");
			$this->db->from('user_accounts t1');
			$this->db->where('t1.uacc_id', $uacc_id);
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->row();
			}
		}else{
			$this->auth->set_error_message("User id not found");
			return FALSE;
		}
		return $return_data;
	}

	public function is_exits($id = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$this->db->from('salary_master');
			$this->db->where("id", $id);
			if ($this->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
	}

	public function get_generated_salary_short_detail($id = NULL) {
		$return_data = array();
		$message = NULL;
		$is_success = FALSE;
		$this->db->select('id,uacc_id,salm_month_id,salm_year_id, salm_aws_folder,salm_aws_sal_slip');
		$this->db->from('salary_master');
		$this->db->where("id", $id);
		$temp_salary_master_data = $this->db->get();
		if ($temp_salary_master_data->num_rows() > 0) {
			$return_data = $temp_salary_master_data->row_array();
			$is_success = true;
		} else {
			$message = "Salary has been not generated of selected month year";
		}
		return $return_data;
	}

	/**
	 * Return a locally stored payslip, creating it from the immutable
	 * salary_master record when it has not been rendered yet.  This keeps the
	 * Payslip module usable on installations that do not use S3.
	 */
	public function get_or_create_local_salary_pdf($id = NULL) {
		if (!is_numeric($id) || (int) $id <= 0) {
			return FALSE;
		}

		$this->db->select('*');
		$this->db->from('salary_master');
		$this->db->where('id', (int) $id);
		$salary_query = $this->db->get();
		if ($salary_query->num_rows() !== 1) {
			return FALSE;
		}

		$salary = $salary_query->row_array();
		$name_parts = preg_split('/\\s+/', trim($salary['salm_employee_name']));
		$first_name = isset($name_parts[0]) ? $name_parts[0] : 'Employee';
		$last_name = isset($name_parts[1]) ? $name_parts[1] : '';
		$file_part = function ($value) {
			return trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $value), '-');
		};
		$filename = (int) $salary['uacc_id'] . '-' . $file_part($first_name);
		if ($file_part($last_name) !== '') {
			$filename .= '-' . $file_part($last_name);
		}
		$filename .= '.pdf';

		$relative_dir = rtrim($this->config->item('user_documents_path'), '/') . '/'
			. $salary['salm_year_id'] . '/' . $salary['salm_month_id'] . '/';
		$relative_path = $relative_dir . $filename;
		$absolute_dir = FCPATH . $relative_dir;
		$absolute_path = FCPATH . $relative_path;
		if (is_file($absolute_path)) {
			return array('path' => $absolute_path, 'filename' => $filename);
		}

		try {
			if (!is_dir($absolute_dir) && !mkdir($absolute_dir, 0775, TRUE) && !is_dir($absolute_dir)) {
				return FALSE;
			}
			$this->load->library('Pdf');
			$this->load->library('numbertowords');
			$defaults = array(
				'salm_total_leave_ded' => 0, 'salm_total_employee_esic_ded' => 0,
				'salm_tds_ded' => 0, 'salm_total_tds_ded' => 0,
				'salm_ear_deduction_credit' => 0, 'salm_total_deduction_credit' => 0,
				'salm_ear_el_encash_amount' => 0, 'salm_total_encash_amount' => 0,
				'salm_birth_opening_bal' => 0, 'salm_birth_availed' => 0,
				'salm_birth_balance' => 0, 'salm_anni_opening_bal' => 0,
				'salm_anni_availed' => 0, 'salm_anni_balance' => 0,
			);
			foreach ($defaults as $field => $value) {
				if (!isset($salary[$field]) || $salary[$field] === NULL) {
					$salary[$field] = $value;
				}
			}
			// Older salary_master schemas call income tax the deduction-policy
			// amount, while the bundled template uses the shorter FT aliases.
			// Map those values at render time so the PDF never hides a deduction.
			if (empty($salary['salm_tds_ded'])) {
				$salary['salm_tds_ded'] = isset($salary['salm_ded_deduction_policy_amount']) ? $salary['salm_ded_deduction_policy_amount'] : 0;
			}
			if (empty($salary['salm_total_tds_ded'])) {
				$salary['salm_total_tds_ded'] = isset($salary['salm_total_tds_deduction_policy_amount']) ? $salary['salm_total_tds_deduction_policy_amount'] : 0;
			}
			$salary['salm_net_amount_word'] = $this->numbertowords->convert_number($salary['salm_net_amount']);

			$template = $this->config->item('salary_template') ? $this->config->item('salary_template') : 'salary_tpl';
			$pdf = new Pdf('P', 'mm', 'A4', TRUE, 'UTF-8', FALSE);
			$pdf->SetPrintHeader(FALSE);
			$pdf->SetPrintFooter(FALSE);
			$pdf->SetTitle('Salary Slip');
			$pdf->SetTopMargin(10);
			$pdf->setFooterMargin(20);
			$pdf->SetAutoPageBreak(TRUE);
			$pdf->SetAuthor('Salary slip ' . $salary['salm_month_year_title']);
			$pdf->SetDisplayMode('real', 'default');
			$pdf->SetFont('helvetica', '', 10);
			$pdf->AddPage();
			$html = $this->load->view('templates/' . $template, $salary, TRUE);
			$pdf->writeHTML($html, TRUE, FALSE, TRUE, FALSE, '');
			$pdf->Output($absolute_path, 'F');
		} catch (Exception $exception) {
			log_message('error', 'Unable to generate local salary PDF for salary_master id ' . $id . ': ' . $exception->getMessage());
			return FALSE;
		}

		return is_file($absolute_path) ? array('path' => $absolute_path, 'filename' => $filename) : FALSE;
	}

	//Send Pay slip salary slip on email id
	public function send_salary_pdf($id = NULL, $company_email = NULL, $personal_email = NULL) {
		$return_value = FALSE;
		if (isset($id) && !empty($id)) {
			$salary_master_data = $this->get_generated_salary_short_detail($id);
			if (isset($salary_master_data) && !empty($salary_master_data)) {
				$user_documents_path = $this->config->item("user_documents_path");
				$generate_y = $salary_master_data["salm_year_id"];
				$generate_m = $salary_master_data["salm_month_id"];
				$uacc_id = $salary_master_data["uacc_id"];
				$salm_aws_folder = $salary_master_data["salm_aws_folder"];
				$salm_aws_sal_slip = $salary_master_data["salm_aws_sal_slip"];
				$email_setting = $this->config->item("email");
				$get_user_profile = $this->get_user_details($uacc_id);
				$first_name = ucfirst($get_user_profile->first_name);
				$last_name = ucfirst($get_user_profile->last_name);
				$desination_path = $user_documents_path . $generate_y . "/" . $generate_m . "/" . $uacc_id . "-" . $first_name . "-" . $last_name . ".pdf";

				//Get salary slip from s3 bucket and save it
				if(ENVIRONMENT == "production"){
					if($salm_aws_folder && $salm_aws_sal_slip){
						$s3FullPath = $salm_aws_folder.$salm_aws_sal_slip;
						$desination_path = FCPATH."files/".$salm_aws_sal_slip;
						$object = $this->s3_upload->getSaveFileLocation($s3FullPath, $desination_path);
					}
				}
				
				if (file_exists($desination_path)) {
					$email_data = array();
					$to_send_email = array();
					if($personal_email){
						$to_send_email[] = $personal_email;
					}
					if($company_email){
						$to_send_email[] = $company_email;
					}
					$month_name = date("F", mktime(0, 0, 0, $generate_m, 10));
					$message = "Dear ".$first_name. " ". $last_name. ",<br/><br/> Please find your Pay Slip of month ".$month_name."-".$generate_y;
					$email_data["to"] = $to_send_email;
					$email_data["subject"] = "Salary Slip " . $month_name . "-" . $generate_y;
					$email_data["message"] = $message;
					$email_data["attach"] = $desination_path;
					//Send email
					if (!send_email_dynamic($email_data)) {
						$return_value = false;
					} else {
						$return_value = true;
					}					
				}
				//Unlink file from s3 file
				if(ENVIRONMENT == "production"){
					if (file_exists($desination_path)) {
						unlink($desination_path);
					}
				}
			}
		}
		//return $email_data;
		return $return_value;
	}

	/**
	 * Generate PF sheet as Excel format
	 */
	public function generated_salary_pf_excel($get_user_active_list) {
		$return_value = FALSE;
		if (isset($get_user_active_list) && !empty($get_user_active_list)) {
			try {
				$salary_master_data["get_user_active_list"] = $get_user_active_list["get_user_active_list"];
				$pf_pdf_path = $this->config->item("pf_pdf_path");
				$temp_generate_start_date = $get_user_active_list["generate_start_date"];
				$generate_start_date = new DateTime($temp_generate_start_date->format("Y-m-d") . "00:00:00");
				$generate_y = $generate_start_date->format("Y");
				$generate_m = $generate_start_date->format("F");
				$salary_master_data["salm_month_year_title"] = strtoupper($generate_m) . "-" . $generate_y;
				$Working_days = $salary_master_data["salm_month_year_title"] . " : " . $salary_master_data["get_user_active_list"]['1']['salm_atte_working_days'] . " WORKING DAYS";
				$company_name = 'COMPANY NAME : SDL';
				$count = 1;

				/*start code for get salary month and year*/
				$salary_month = $generate_start_date->format("m");
				$salary_year =  $generate_start_date->format("Y");
				/*End code*/

				if($salary_master_data["get_user_active_list"]){
					$this->load->helper('download');  
					$this->load->library('excel');
					//$filename = "pay_slip_". $salary_month."-".$salary_year.".xlsx";
					$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					$default_worksheet_title = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]);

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
					$styleNewJoining = array(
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
					$objPHPExcel->setActiveSheetIndex(0);
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:G1');
					$objPHPExcel->setActiveSheetIndex(0)->mergeCells('H1:M1');
					$objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->getStyle('H1:M1')->applyFromArray($styleArray);
					$objPHPExcel->getActiveSheet()->setTitle($default_worksheet_title);
					//set Header first row
					$objPHPExcel->getActiveSheet()->SetCellValue('A1', $company_name);
					$objPHPExcel->getActiveSheet()->SetCellValue('H1', $Working_days);
					// set Header second row
					$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'SR.NO')->getStyle('A2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'UAN')->getStyle('B2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'MEMBER NAME')->getStyle('C2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'GROSS WAGES')->getStyle('D2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'EPF WAGES')->getStyle('E2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'EPS WAGES')->getStyle('F2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('G2', 'EDLI WAGES')->getStyle('G2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('H2', 'EPF CONTRI REMMITED')->getStyle('H2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('I2', 'EPS_CONTRI REMMITED')->getStyle('I2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('J2', 'EPF_EPS_DIFF_REMMITED')->getStyle('J2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('K2', 'NCP DAYS')->getStyle('K2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('L2', 'REFUND OF ADVANCES')->getStyle('L2')->applyFromArray($styleArrayData);
					$objPHPExcel->getActiveSheet()->SetCellValue('M2', 'DOL')->getStyle('M2')->applyFromArray($styleArrayData);

					$new_user_store = array();
					$resign_user_store = array();
					$rowCount = 3;
					//Loop for current employee
					foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
						$data1 = array();
						/*If condition for check providend fund 0 or not*/	
						if(!empty($value['salm_ded_provident_fund']) && $value['salm_ded_provident_fund'] != 0 ){

							if ($value['salm_ded_leave_ded'] < $value['salm_current_ctc']) {
								$salm_GROSS_WAGES = $value['salm_current_ctc'] - $value['salm_ded_leave_ded'] - $value['salm_late_join_deduction'];
							} else {
								$salm_GROSS_WAGES = 0;
							}
							$salm_EPF_WAGES = $salm_GROSS_WAGES * 0.30;
							$salm_EDLI_WAGES = $salm_EPS_WAGES = $salm_EPF_WAGES;
							if ($salm_EPF_WAGES > 15000) {
								$salm_EPF_WAGES = 15000;
								$salm_EPS_WAGES = 15000;
								$salm_EDLI_WAGES = 15000;
							}
							$total_leave = $value['salm_atte_working_days'] - $value['salm_atte_present_days'];
							$total_leave = ($total_leave < 0) ? 0 : $total_leave;

							/*Start code for new Joining Leave issue*/
							$joining_month = date('m', strtotime($value['salm_employee_date_of_joining']));
							$joining_year = date('Y', strtotime($value['salm_employee_date_of_joining']));

								if($salary_month == $joining_month && $salary_year == $joining_year){
									$join_date = $value['salm_employee_date_of_joining'];
									$join_pass_date = date('Y-m-d', strtotime($join_date));
									$join_date =  date('d-m-Y', strtotime($join_date));
									$present_date = DateTime::createFromFormat('d-m-Y', $join_date);
									$working_days = get_working_days($present_date->format('m-Y'));
									$before_join_day = array_search($join_pass_date, $working_days);
									$total_leave = $value['salm_atte_working_days'] - ($value['salm_atte_present_days'] + $before_join_day);
									$total_leave = ($total_leave < 0) ? 0 : $total_leave;	
								}
							/*End code*/

							//if user have no UAN no then count
							if(empty($value['salm_uan_no'])){
								$new_user_store[] = $value['uacc_id'];
							}
							//check if user have same month and year of salary and resignation
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$resign_user_store[] = $value['uacc_id'];
								}
							}

							$salm_EPF_Cont = round($salm_EPF_WAGES * 0.12);
							$salm_EPS_Cont = round($salm_EPF_WAGES * 0.0833);
							$salm_EPF_EPS_DIFF = $salm_EPF_Cont - $salm_EPS_Cont;
							
							$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : ("NEW JOINEE");
						
							$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $salm_GROSS_WAGES)->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $salm_EPF_WAGES)->getStyle('E' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $salm_EPS_WAGES)->getStyle('F' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $salm_EDLI_WAGES)->getStyle('G' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $salm_EPF_Cont)->getStyle('H' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $salm_EPS_Cont)->getStyle('I' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $salm_EPF_EPS_DIFF)->getStyle('J' . $rowCount)->applyFromArray($styleArrayRecord);
							$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $total_leave)->getStyle('K' . $rowCount)->applyFromArray($styleArrayRecord);
							$rowCount++;
							$count++;
							empty($data1);
							/*$data1[] = array(
								$count,
								$value['salm_uan_no'],
								ucwords($value['salm_employee_name']),
								$salm_GROSS_WAGES,
								$salm_EPF_WAGES,
								$salm_EPS_WAGES,
								$salm_EDLI_WAGES,
								$salm_EPF_Cont,
								$salm_EPS_Cont,
								$salm_EPF_EPS_DIFF,
								$total_leave,
							);*/
						}	//End Provident fund condition		
					}
					
					//If user make resignation and final goodbye from company,display data of salary month
					if(!empty($resign_user_store)){
						$rowCount++;
						$rowCount++;
						// set Header second row
						$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, 'SR.NO')->getStyle('A' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, 'UAN')->getStyle('B' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, 'Name')->getStyle('C' . $rowCount)->applyFromArray($styleArrayData);
						$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, 'DOL')->getStyle('D' . $rowCount)->applyFromArray($styleArrayData);
				
						//Loop for Resignation employee of salary month
						$rowCount++;
						$resig_count = 1;
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$uan_field_value = $employee_approve_last_date = $resign_approve_last_date = "";
							if(!empty($value['final_good_bye']) && !empty($value['uacc_ext_resig_approve_notice_last_date']) ){
								$employee_approve_last_date = $value['uacc_ext_resig_approve_notice_last_date'];
								$resign_approve_month = date('m', strtotime($employee_approve_last_date));
								$resign_approve_year = date('Y', strtotime($employee_approve_last_date));
								
								if($salary_month == $resign_approve_month && $salary_year == $resign_approve_year){
									$uan_field_value = (!empty($value['salm_uan_no'])) ? ($value['salm_uan_no']) : "";

									if(!empty($employee_approve_last_date)){
										$resign_last_date = DateTime::createFromFormat('Y-m-d', $employee_approve_last_date);
										$last_date = $resign_last_date->format("d-m-Y");
										$resign_approve_date = date("d M Y", strtotime($last_date));
										$resign_approve_last_date = date("dS M'y", strtotime($resign_approve_date));
									}

									$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $resig_count)->getStyle('A' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowCount, $uan_field_value, PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('B' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount)->applyFromArray($styleArrayRecord);
									$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ucwords($resign_approve_last_date))->getStyle('D' . $rowCount)->applyFromArray($styleArrayRecord);
								}
								$rowCount++;
								$resig_count++;
							}
						}
					}
					
					//if any New employee join and not UAN no then create new worksheet
					/*if(!empty($new_user_store)){	
						//Second worksheet code
						$sheet = $objPHPExcel->getActiveSheet();
						$objWorkSheet = $objPHPExcel->createSheet(1);
						$objWorkSheet->setTitle("new joinee");
						// set Header second row
						$objWorkSheet->SetCellValue('A1', 'SR.NO')->getStyle('A1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('B1', 'UAN No.')->getStyle('B1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('C1', 'Name')->getStyle('C1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('D1', 'Surname')->getStyle('D1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('E1', "Father's Name")->getStyle('E1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('F1', 'Mail ID')->getStyle('F1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('G1', 'Mobile No.')->getStyle('G1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('H1', 'birthdate')->getStyle('H1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('I1', 'Joinig date')->getStyle('I1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('J1', 'Bank account No.')->getStyle('J1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('K1', 'IFSC Code')->getStyle('K1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('L1', 'Name on bank document')->getStyle('L1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('M1', 'Aadhar Card No.')->getStyle('M1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('N1', 'Name on Aadhar Card')->getStyle('N1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('O1', 'PAN Card Number')->getStyle('O1')->applyFromArray($styleNewJoining);
						$objWorkSheet->SetCellValue('P1', 'Name on PAN Card')->getStyle('P1')->applyFromArray($styleNewJoining);

						//Write cells
						$rowCount_second = 2;
						$sr_no = 1;
						//Loop for new employee, if user have no UAN no
						foreach ($salary_master_data["get_user_active_list"] as $key => $value) {
							$birth_date = $joining_date = "";
							if(empty($value['salm_uan_no'])){
								if(!empty($value['uacc_dob'])){
									$uacc_dob = DateTime::createFromFormat('Y-m-d', $value['uacc_dob']);
									$mydate = $uacc_dob->format("d-m-Y");
									$newDate = date("d M Y", strtotime($mydate));
									$birth_date = date("dS M'Y", strtotime($newDate));
								}
								if(!empty($value['uacc_ext_join_date'])){
									$uacc_joining = DateTime::createFromFormat('Y-m-d', $value['uacc_ext_join_date']);
									$uacc_joining_date = $uacc_joining->format("d-m-Y");
									$joinDate = date("d M Y", strtotime($uacc_joining_date));
									$joining_date = date("dS M'Y", strtotime($joinDate));
								}

								$objWorkSheet->SetCellValue('A' . $rowCount_second, $sr_no)->getStyle('A' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('B' . $rowCount_second, "NEW")->getStyle('B' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('C' . $rowCount_second, ucwords($value['salm_employee_name']))->getStyle('C' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('D' . $rowCount_second, ucwords($value['last_name']))->getStyle('D' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('E' . $rowCount_second, ucwords($value['uacc_ext_father_name']))->getStyle('E' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('F' . $rowCount_second, $value['uacc_personal_email'])->getStyle('F' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->setCellValueExplicit('G' . $rowCount_second, $value['uacc_ext_contact_no1'], PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('G' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('H' . $rowCount_second, $birth_date)->getStyle('H' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('I' . $rowCount_second, $joining_date)->getStyle('I' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->setCellValueExplicit('J' . $rowCount_second, $value['salm_employee_bank_account_no'], PHPExcel_Cell_DataType::TYPE_STRING)->getStyle('J' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('K' . $rowCount_second, $value['salm_employee_bank_isfc_code'])->getStyle('K' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('L' . $rowCount_second, $value['uacc_ext_bank_username'])->getStyle('L' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('M' . $rowCount_second, $value['uacc_ext_adhaar_card'])->getStyle('M' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('N' . $rowCount_second, $value['uacc_ext_adhaar_card_name'])->getStyle('N' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('O' . $rowCount_second, $value['uacc_ext_pan_no'])->getStyle('O' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$objWorkSheet->SetCellValue('P' . $rowCount_second, $value['uacc_ext_pan_name'])->getStyle('P' . $rowCount_second)->applyFromArray($styleArrayRecord);
								$rowCount_second++;
								$sr_no++;
							}
						}
					}*/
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
					$objPHPExcel->setActiveSheetIndex(0);

					// download file
					//$filename = "EPF_". str_replace('-', '_', $salary_master_data["salm_month_year_title"]). ".xlsx";
					ob_end_clean();
					header('Content-Type: application/vnd.ms-excel'); 
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0'); 
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
					$objWriter->save('php://output');
				}	
				$return_value = true;
			} catch (Exception $exc) {

			}
		}
		return $return_value;
	}

	public function export_excel($month=NULL, $year=NULL){
		$return_data = array();
		if($month && $year){
			//$this->db->select('CONCAT(UCASE(LEFT(`t2`.`first_name`, 1)),LCASE(SUBSTRING(`t2`.`first_name`, 2))) AS first_name, CONCAT(UCASE(LEFT(`t2`.`last_name`, 1)),LCASE(SUBSTRING(`t2`.`last_name`, 2))) AS last_name, `t1`.`id`, `t1`.`salm_total_earning` as `sal_ctc`, `t1`.`salm_ear_basic` as `sal_basic`, `t1`.`salm_ded_professional_tax` as `sal_prof_tax`, `t1.`salm_ded_provident_fund` as `sal_pf`, `t1`.`salm_ear_deduction_credit` as `sal_deduction`');
			$this->db->select('t1.*,CONCAT(`t2`.`first_name`, " ", `t2`.`middle_name`, " ", `t2`.`last_name`) AS full_name');
			$this->db->from("salary_master t1");
			$this->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
			$this->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', 'left');
			$this->db->join('salary_classes t4', 't3.uacc_ext_salary_classes = t4.scls_id', 'left');
			$this->db->where('t4.scls_is_acid', 0);
			$this->db->where('t1.salm_month_id', $month);
			$this->db->where('t1.salm_year_id', $year);
			$this->db->order_by("t2.first_name", "ASC");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_data = $sql_query->result_array();
			}
		}
		return $return_data;
	}
}

?>
