<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Rows of the Salary Creation listing (salary/create/ajax_list). */

if (!function_exists('format_currency')) {
	function format_currency($value) {
		$value = number_format((float)$value, 2, '.', '');
		$parts = explode('.', $value);
		$int = $parts[0];
		$last3 = substr($int, -3);
		$rest = substr($int, 0, -3);
		if ($rest != '') {
			$rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
		}
		return $rest . ($rest == '' ? '' : ',') . $last3 . "." . $parts[1];
	}
}

/**
 * Build one table row. $value is the employee with 'salary_data' attached;
 * $links holds 'profile', 'put', 'back' and 'privilege_key'.
 * Returns the cell HTML by column index plus 'DT_RowAttr' and 'row_style'.
 */
function salary_listing_row($value, $links) {
	$CI = &get_instance();
	$profile_link = $links['profile'];
	$put_link = $links['put'];
	$back_link = $links['back'];
	$cnt = array('privilege_key' => $links['privilege_key']);
	$cells = array();

	$id = $value["uacc_id"];
	$title = ucfirst($value["first_name"] . " " . $value["last_name"]);
	$uacc_ext_join_date = NULL;
	if (isset($value["uacc_ext_join_date"]) && !empty($value["uacc_ext_join_date"])) {
	    $uacc_ext_join_date = new DateTime($value["uacc_ext_join_date"]);
	}
	$edit_str = NULL;
	$delete_str = NULL;
	$temp_put_link = "javascript:;";

	$temp_profile_link = $profile_link . $id;

	$is_salary_generate = false;
	$view_link = null;
	$view_link_td = null;
	$edit_link = null;
	$edit_link_td = null;
	$send_email_link = null;
	$send_email_td = null;
	$hold_td = null;
	$desination_path = $aws_path = $sal_id = NULL;
	$salm_aws_folder = $salm_aws_sal_slip = NULL;
	if (isset($value["salary_data"]) && !empty($value["salary_data"])) {
	    $is_salary_generate = true;

	    $sal_id = $value["salary_data"]["id"];
	    $salm_aws_folder = $value["salary_data"]["salm_aws_folder"];
	    $salm_aws_sal_slip = $value["salary_data"]["salm_aws_sal_slip"];
	    $credited_date = $value["salary_data"]["salm_credited"];

	    $desination_path = $CI->config->item("user_documents_path") . $value["salary_data"]["salm_year_id"] . "/" . $value["salary_data"]["salm_month_id"] . "/" . $value["salary_data"]["uacc_id"] . "-" . ucfirst($value["first_name"]) . "-" . ucfirst($value["last_name"]) . ".pdf";

	    $view_link = base_url() . "salary/salary_filter/get_aws_file/" . $sal_id;

	    $view_link_td = "<li><a title='View' data-popup='tooltip' class='pdfUrlPass' data-link='" . $view_link . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
	    $send_email_td = "<li><a title='Send' data-popup='tooltip' class='send_pdf_email' data-user='" . $value["salary_data"]["uacc_id"] . "' data-month='" . $value["salary_data"]["salm_month_id"] . "' data-year='" . $value["salary_data"]["salm_year_id"] . "' data-fname='" . ucfirst($value["first_name"]) . "' data-lname='" . ucfirst($value["last_name"]) . "'  data-id='" . $value["salary_data"]["id"] . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";

	    if ($CI->auth->is_privileged($cnt["privilege_key"], $CI->load->get_var("can_update"))) {
	        $edit_link = $put_link . $value["salary_data"]["id"];
	        $edit_link_td = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $edit_link . $back_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
	        if ($view_link != NULL) {
	            $edit_link_td = NULL;
	        }
	    }
	}

	    $tds_deduction_flag = isset($value['salary_data']['tds_deduction_flag']) ? $value['salary_data']['tds_deduction_flag'] : 0;

	    $employee_info_data = "<table><tr><td>Designation </td><td>: " . $value["desg_name"] . "</td></tr><tr><td>Joining Date </td><td>: " . ((isset($uacc_ext_join_date) && !empty($uacc_ext_join_date)) ? $uacc_ext_join_date->format('j F, Y') : "-") . "</td></tr></table>";

	    $cells[] = '<a href="' . $temp_profile_link . '" data-popup="popover" title="<b>Employee Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $employee_info_data . ' ">' . $title . '</a>';

	    $total_earning = $value["salary_data"]["salm_ear_basic"] + $value["salary_data"]["salm_ear_conveyance"] + $value["salary_data"]["salm_ear_medical"] + $value["salary_data"]["salm_ear_special"] + $value["salary_data"]["salm_ear_perform_allow"] + $value["salary_data"]["salm_ear_perform_bonus"] + $value["salary_data"]["salm_ear_deduction_credit"] + $value["salary_data"]["salm_ear_el_encash_amount"] + $value["salary_data"]["salm_ear_other"] + $value["salary_data"]["salm_ear_hra"] + $value["salary_data"]["salm_ear_lta"];

	    $some_deduction = floatval($value["salary_data"]["salm_ded_provident_fund"] * 2)  + $value["salary_data"]["salm_ded_professional_tax"] + $value["salary_data"]["salm_ded_leave_ded"] + $value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"] + $value["salary_data"]["salm_ded_employer_esic"] + $value["salary_data"]["salm_ded_employee_esic"] + $value["salary_data"]["salm_tds_ded"];

	    $total_salary = round($total_earning + $some_deduction);

	    $total_net_earning = round($value["salary_data"]['salm_gross_earning']);

	    $total_net_payble = ($value["salary_data"]['salm_net_amount']);

	    $total_netpayble = ($total_net_payble < 0) ? '0' : $total_net_payble;

	    $salm_ded_professional_tax = $value["salary_data"]["salm_ded_professional_tax"];
	    $salm_ded_total_ded = $value["salary_data"]["salm_ded_total_ded"];

	    $calculate_difference = ($value["uacc_ext_salary"] + $value["salary_data"]["salm_ear_perform_bonus"])  - ($total_net_payble + $salm_ded_total_ded);
	    $td_color = '';


	    if($value['salary_data']['salm_ear_perform_bonus'] > 0) {
	        $td_color =  'background-color: #d1c44cff;';
	    }else if ($calculate_difference != 0) {
	        $td_color = (!empty($td_color)) 
	            ? 'background: linear-gradient(90deg, #fb7c54 50%, #dc8581 50%);'
	            : 'background-color: #dc8581;';
	    }else if ($tds_deduction_flag == 1) {
	        $td_color = 'background-color: #ffae94;';
	    }

	    $net_amount_data = "<table><tr><td>Basic Salary </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_basic"]) . "</td></tr><tr><td>HRA </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_hra"]) . "</td></tr><tr><td>LTA </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_lta"]) . "</td></tr><tr><td>Conveyance Allowance </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_conveyance"]) . "</td></tr><tr><td>Medical Reimbursement </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_medical"]) . "</td></tr><tr><td>Special Allowance </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_special"]) . "</td></tr><tr><td>Performance Allowance </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_perform_allow"]) . "</td></tr><tr><td>Performance Bonus </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_perform_bonus"]) . "</td></tr><tr><td>Variable </td><td>: " . "$ " . money_format('%!i', ($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td></tr><tr><td>EL Encash Amount </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_el_encash_amount"]) . "</td></tr><tr><td>Other </td><td>: " . "$ " . money_format('%!i', $value["salary_data"]["salm_ear_other"]) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td> Net Pay Amount</td><td>: " . "$ " .  money_format('%!i', $total_netpayble) . "</td></tr><tr><td></td><td class='text-center'>&nbsp;</td></tr><tr><td> Gross Amount</td><td>: " . "$ " . money_format('%!i', $total_net_earning) . "</td></tr></table>";

	    $total_salary_data = "<table><tr><td>Basic Salary </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_basic"]) . "</td></tr><tr><td>HRA </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_hra"]) . "</td></tr><tr><td>LTA </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_lta"]) . "</td></tr><tr><td>Conveyance Allowance </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_conveyance"]) . "</td></tr><tr><td>Medical Reimbursement </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_medical"]) . "</td></tr><tr><td>Special Allowance </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_special"]) . "</td></tr><tr><td>Performance Allowance </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_perform_allow"]) . "</td></tr><tr><td>Performance Bonus </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_perform_bonus"]) . "</td></tr><tr><td>Variable </td><td>: " . "$ " . formatCurrency(($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td></tr><tr><td>EL Encash Amount </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_el_encash_amount"]) . "</td></tr><tr><td>Other </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ear_other"]) . "</td></tr><tr><td>Deduction  </td><td>: " . "$ " .  formatCurrency($some_deduction) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total Salary</td><td>: " . "$ " . formatCurrency($total_salary) . "</td></tr></table>";


	    $total_deduction_data = "<table><tr><td>Employer 401(k) </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ded_provident_fund"]) . "</td></tr><tr><td>Employee 401(k) </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ded_provident_fund"]) . "</td></tr><tr><td>State Tax </td><td>: " . "$ " . formatCurrency($salm_ded_professional_tax) . "</td></tr><tr><td>Unpaid Leave Deduction </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ded_leave_ded"]) . "</td></tr><tr><td>Federal Tax </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_tds_ded"]) . "</td></tr><tr><td>Deduction Details </td><td>: " . "$ " . formatCurrency(($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td><tr><tr><td>Employer Health Insurance </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ded_employer_esic"]) . "</td></tr><tr><td>Employee Health Insurance </td><td>: " . "$ " . formatCurrency($value["salary_data"]["salm_ded_employee_esic"]) . "</td></tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total Employee Deductions</td><td>: " . "$ " . formatCurrency($salm_ded_total_ded) . "</td></tr></table>";
	    $cells[] = '<span data-popup="popover" title="<b>Salary Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $total_salary_data . '">' . "$ " . money_format('%!i', $value["uacc_ext_salary"]) . "<span>";

	    $pf_employee = $value["salary_data"]["salm_ded_provident_fund"];
	    $pf_employer = $value["salary_data"]["salm_ded_employer_provident_fund"];
	    $pf_total = $pf_employee + $pf_employer;
	    $pf_data = "<table><tr><td>Employee 401(k) </td><td>: " . "$ " . format_currency($pf_employee) . "</td></tr><tr><td>Employer 401(k) </td><td>: " . "$ " . format_currency($pf_employer) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total PF </td><td>: " . "$ " . format_currency($pf_total) . "</td></tr></table>";

	    $esic_employee = $value["salary_data"]["salm_ded_employee_esic"];
	    $esic_employer = $value["salary_data"]["salm_ded_employer_esic"];
	    $esic_total = $esic_employee + $esic_employer;
	    $esic_data = "<table><tr><td>Employee Health Insurance </td><td>: " . "$ " . format_currency($esic_employee) . "</td></tr><tr><td>Employer Health Insurance </td><td>: " . "$ " . format_currency($esic_employer) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total ESIC </td><td>: " . "$ " . format_currency($esic_total) . "</td></tr></table>";

	    $deduction_policy_amount = $value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"];

	    $cells[] = '<span data-popup="popover" title="<b>401(k) Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $pf_data . ' ">' . "$ " . format_currency($pf_total) . "</span>";

	    $cells[] = "$ " . format_currency($value["salary_data"]["salm_ded_professional_tax"]);

	    $cells[] = '<span data-popup="popover" title="<b>Health Insurance Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $esic_data . ' ">' . "$ " . format_currency($esic_total) . "</span>";

	    $cells[] = "$ " . format_currency($value["salary_data"]["salm_ded_leave_ded"]);

	    $cells[] = "$ " . format_currency($value["salary_data"]["salm_tds_ded"]);

	    $cells[] = "$ " . format_currency($deduction_policy_amount);

	    $cells[] = '<span data-popup="popover" title="<b>Net Pay Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $net_amount_data . ' ">' . "$ " . money_format('%!i', $value["salary_data"]["salm_net_amount"]) . "<span>";

	    $cells[] = '<span data-popup="popover" title="<b>Deduction Detail</b>" data-html="true" data-trigger="hover" data-placement="left" data-content=" ' . $total_deduction_data . ' ">' . "$ " . money_format('%!i', $salm_ded_total_ded) . "<span>";

	    $cells[] = "<ul class='icons-list'>" . $hold_td . $view_link_td . $edit_link_td . $send_email_td . "</ul>";

	$cells['DT_RowAttr'] = array('data-id' => $id);
	$cells['row_style'] = $td_color;
	return $cells;
}
