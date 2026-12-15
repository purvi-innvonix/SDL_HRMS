<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$data = get_organization_detail();

$txt = function ($v) {
    $v = trim((string) $v);
    return ($v === '') ? '' : htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
};
$num = function ($v) {
    return ($v === null || $v === '') ? 0.0 : (float) $v;
};
/* Missing or empty amounts always print as $0.00 */
$m = function ($v) {
    $amount = ($v === null || $v === '') ? 0.0 : (float) $v;
    return '$' . number_format($amount, 2, '.', ',');
};

$month = (int) (isset($salm_month_id) ? $salm_month_id : date('n'));
$year  = (int) (isset($salm_year_id) ? $salm_year_id : date('Y'));
if ($month < 1 || $month > 12) {
    $month = (int) date('n');
}
$periodStartDate = new DateTime(sprintf('%04d-%02d-01', $year, $month));
$periodEndDate = clone $periodStartDate;
$periodEndDate->modify('last day of this month');

$period_start = $periodStartDate->format('M j, Y');
$period_end = $periodEndDate->format('M j, Y');
$pay_date = (isset($salm_pay_date) && $salm_pay_date !== '') ? $salm_pay_date : $period_end;
$payday_freq = 'Monthly';
$statement_no = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
if (!empty($salm_employee_code)) {
    $statement_no .= '-' . $salm_employee_code;
}

$company_name = '';
if (isset($data->company_name) && $data->company_name !== '') {
    $company_name = $data->company_name;
} elseif (isset($data->organization_name) && $data->organization_name !== '') {
    $company_name = $data->organization_name;
}
$employer_addr = trim(implode(', ', array_filter(array(
    isset($data->street_line_1) ? $data->street_line_1 : '',
    isset($data->street_line_2) ? $data->street_line_2 : '',
    isset($data->city) ? $data->city : '',
    isset($data->state) ? $data->state : '',
    isset($data->zip_code) ? $data->zip_code : (isset($data->pin_code) ? $data->pin_code : ''),
    isset($data->country) ? $data->country : ''
))));
$employer_phone = '';
if (isset($data->contact_number) && $data->contact_number !== '') {
    $employer_phone = $data->contact_number;
} elseif (isset($data->phone) && $data->phone !== '') {
    $employer_phone = $data->phone;
} elseif (isset($data->hr_contact_no) && $data->hr_contact_no !== '') {
    $employer_phone = $data->hr_contact_no;
}

$employee_name = isset($salm_employee_name) ? $salm_employee_name : '';
$employee_id = isset($salm_employee_code) ? $salm_employee_code : '';
$job_title = isset($salm_employee_designation) ? $salm_employee_designation : '';
$department = isset($salm_employee_department) ? $salm_employee_department : '';
$job_line = trim($job_title . ($department !== '' ? ' / ' . $department : ''));

$basic_current = $num(isset($salm_ear_basic) ? $salm_ear_basic : 0);
$basic_ytd = $num(isset($salm_total_basic) ? $salm_total_basic : 0);
$bonus_current = $num(isset($salm_ear_perform_bonus) ? $salm_ear_perform_bonus : 0)
    + $num(isset($salm_ear_deduction_credit) ? $salm_ear_deduction_credit : 0);
$bonus_ytd = $num(isset($salm_total_perform_bonus) ? $salm_total_perform_bonus : 0)
    + $num(isset($salm_total_deduction_credit) ? $salm_total_deduction_credit : 0);

$allow_parts = array();
$allow_map = array(
    'HRA' => array('salm_ear_hra', 'salm_total_hra'),
    'LTA' => array('salm_ear_lta', 'salm_total_lta'),
    'Conveyance' => array('salm_ear_conveyance', 'salm_total_conveyance'),
    'Medical' => array('salm_ear_medical', 'salm_total_medical'),
    'Special' => array('salm_ear_special', 'salm_total_special'),
    'Performance' => array('salm_ear_perform_allow', 'salm_total_perform_allow'),
    'Leave encashment' => array('salm_ear_el_encash_amount', 'salm_total_encash_amount'),
    'Other' => array('salm_ear_other', null),
);
$allowance_current = 0.0;
$allowance_ytd = 0.0;
foreach ($allow_map as $label => $keys) {
    $cur = $num(isset(${$keys[0]}) ? ${$keys[0]} : 0);
    $ytd = ($keys[1] !== null) ? $num(isset(${$keys[1]}) ? ${$keys[1]} : 0) : 0.0;
    $allowance_current += $cur;
    $allowance_ytd += $ytd;
    if ($cur != 0.0 || $ytd != 0.0) {
        $allow_parts[] = $label;
    }
}
$allow_details = $allow_parts ? implode(', ', $allow_parts) : '';

$overtime_current = 0.0;
$overtime_ytd = 0.0;

$gross_current = $basic_current + $overtime_current + $bonus_current + $allowance_current;
$gross_ytd = $basic_ytd + $overtime_ytd + $bonus_ytd + $allowance_ytd;

/* US statement rows. Amounts we do not store stay at $ 0.00. */
$federal_current = $num(isset($salm_tds_ded) ? $salm_tds_ded : 0);
$federal_ytd = $num(isset($salm_total_tds_ded) ? $salm_total_tds_ded : 0);
$state_current = 0.0;
$state_ytd = 0.0;
$local_current = 0.0;
$local_ytd = 0.0;
$ss_current = 0.0;
$ss_ytd = 0.0;
$medicare_current = 0.0;
$medicare_ytd = 0.0;
$disability_current = 0.0;
$disability_ytd = 0.0;

$other_ded_current = $num(isset($salm_ded_provident_fund) ? $salm_ded_provident_fund : 0)
    + $num(isset($salm_ded_employee_esic) ? $salm_ded_employee_esic : 0)
    + $num(isset($salm_ded_professional_tax) ? $salm_ded_professional_tax : 0)
    + $num(isset($salm_ded_leave_ded) ? $salm_ded_leave_ded : 0);
$other_ded_ytd = $num(isset($salm_total_provident_fund) ? $salm_total_provident_fund : 0)
    + $num(isset($salm_total_employee_esic_ded) ? $salm_total_employee_esic_ded : 0)
    + $num(isset($salm_total_professional_tax) ? $salm_total_professional_tax : 0)
    + $num(isset($salm_total_leave_ded) ? $salm_total_leave_ded : 0);

$other_bits = array();
if ($num(isset($salm_ded_provident_fund) ? $salm_ded_provident_fund : 0) != 0 || $num(isset($salm_total_provident_fund) ? $salm_total_provident_fund : 0) != 0) {
    $other_bits[] = 'Retirement';
}
if ($num(isset($salm_ded_employee_esic) ? $salm_ded_employee_esic : 0) != 0 || $num(isset($salm_total_employee_esic_ded) ? $salm_total_employee_esic_ded : 0) != 0) {
    $other_bits[] = 'Insurance';
}
if ($num(isset($salm_ded_professional_tax) ? $salm_ded_professional_tax : 0) != 0 || $num(isset($salm_total_professional_tax) ? $salm_total_professional_tax : 0) != 0) {
    $other_bits[] = 'Professional tax';
}
if ($num(isset($salm_ded_leave_ded) ? $salm_ded_leave_ded : 0) != 0 || $num(isset($salm_total_leave_ded) ? $salm_total_leave_ded : 0) != 0) {
    $other_bits[] = 'Leave';
}

$total_deductions = $federal_current + $state_current + $local_current + $ss_current + $medicare_current + $disability_current + $other_ded_current;
$total_deductions_ytd = $federal_ytd + $state_ytd + $local_ytd + $ss_ytd + $medicare_ytd + $disability_ytd + $other_ded_ytd;

$net_pay = isset($salm_net_amount) && $salm_net_amount !== '' && $salm_net_amount !== null
    ? (float) $salm_net_amount
    : ($gross_current - $total_deductions);

$leave_bits = array();
if (isset($salm_el_balance_c_f) && $salm_el_balance_c_f !== '' && $salm_el_balance_c_f !== null) {
    $leave_bits[] = 'Vacation ' . $salm_el_balance_c_f;
}
if (isset($salm_sick_balance) && $salm_sick_balance !== '' && $salm_sick_balance !== null) {
    $leave_bits[] = 'Sick ' . $salm_sick_balance;
}
$leave_balance = $leave_bits ? implode(' / ', $leave_bits) : '0';

$pay_method = (!empty($salm_employee_bank_account_no)) ? 'Direct deposit' : '';
$basis_value = 'Salary';
$classification_value = 'Exempt';

$show = function ($v) use ($txt) {
    $safe = $txt($v);
    return $safe === '' ? '&nbsp;' : $safe;
};
?>
<style>
body { font-family: helvetica, arial, sans-serif; font-size: 8px; color: #1c1c1c; }
table { width: 100%; border-collapse: collapse; }
.company { font-size: 16px; font-weight: bold; color: #0c3d5c; }
.doc-title { font-size: 16px; font-weight: bold; color: #0c3d5c; }
.muted { font-size: 7px; color: #4d5963; }
.kicker { font-size: 7px; color: #0c3d5c; font-weight: bold; }
.bar { background-color: #0c3d5c; color: #ffffff; font-weight: bold; font-size: 8.5px; }
.cell { border: 0.4px solid #c5d0d8; }
.lbl { font-size: 6.2px; font-weight: bold; color: #24323c; }
.val { font-size: 8px; color: #111111; }
.hint { font-size: 6.5px; color: #3d4a54; }
th { background-color: #f4f7f9; font-size: 6.2px; font-weight: bold; color: #24323c; text-align: left; border: 0.4px solid #c5d0d8; }
td.g { border: 0.4px solid #c5d0d8; font-size: 8px; }
.r { text-align: right; }
.c { text-align: center; }
.b { font-weight: bold; }
.netlbl { color: #0c3d5c; font-weight: bold; font-size: 10px; }
.netamt { color: #0c3d5c; font-weight: bold; font-size: 13px; }
.note { font-size: 6.5px; color: #5c6872; }
</style>

<table cellpadding="1" cellspacing="0">
<tr>
<td width="62%" valign="top">
    <span class="company"><?= $show(strtoupper($company_name)) ?></span><br/>
    <span class="muted"><?= $employer_addr !== '' ? $txt($employer_addr) : 'Employer legal name, address and phone number' ?></span><br/>
    <span class="kicker">WAGE STATEMENT</span>
</td>
<td width="38%" valign="top" align="left">
    <span class="doc-title">PAY STATEMENT</span><br/>
    <span class="muted">Currency: USD</span><br/>
    <span class="muted">Pay statement number: <?= $txt($statement_no) ?></span>
</td>
</tr>
</table>
<div style="font-size:3px;line-height:4px;">&nbsp;</div>

<table cellpadding="0" cellspacing="0">
<tr><td class="bar" style="padding:4px 6px;">EMPLOYER &amp; EMPLOYEE DETAILS</td></tr>
</table>
<table cellpadding="4" cellspacing="0">
<tr>
<td width="34%" class="cell" valign="top">
    <span class="lbl">EMPLOYER LEGAL NAME</span><br/>
    <span class="val"><?= $show($company_name) ?></span>
</td>
<td width="40%" class="cell" valign="top">
    <span class="lbl">EMPLOYER ADDRESS</span><br/>
    <span class="val"><?= $show($employer_addr) ?></span>
</td>
<td width="26%" class="cell" valign="top">
    <span class="lbl">EMPLOYER PHONE</span><br/>
    <span class="val"><?= $show($employer_phone) ?></span>
</td>
</tr>
<tr>
<td class="cell" valign="top">
    <span class="lbl">EMPLOYEE NAME</span><br/>
    <span class="val"><?= $show($employee_name) ?></span>
</td>
<td class="cell" valign="top">
    <span class="lbl">EMPLOYEE ID (OPTIONAL)</span><br/>
    <span class="val"><?= $show($employee_id) ?></span>
</td>
<td class="cell" valign="top">
    <span class="lbl">JOB TITLE / DEPARTMENT</span><br/>
    <span class="val"><?= $show($job_line) ?></span>
</td>
</tr>
</table>
<div style="font-size:3px;line-height:5px;">&nbsp;</div>

<table cellpadding="0" cellspacing="0">
<tr><td class="bar" style="padding:4px 6px;">PAY PERIOD &amp; PAY BASIS</td></tr>
</table>
<table cellpadding="4" cellspacing="0">
<tr>
<td width="25%" class="cell" valign="top">
    <span class="lbl">PAY PERIOD START</span><br/>
    <span class="val"><?= $txt($period_start) ?></span>
</td>
<td width="25%" class="cell" valign="top">
    <span class="lbl">PAY PERIOD END</span><br/>
    <span class="val"><?= $txt($period_end) ?></span>
</td>
<td width="25%" class="cell" valign="top">
    <span class="lbl">PAY DATE</span><br/>
    <span class="val"><?= $txt($pay_date) ?></span>
</td>
<td width="25%" class="cell" valign="top">
    <span class="lbl">REGULAR PAYDAY / FREQUENCY</span><br/>
    <span class="val"><?= $txt($payday_freq) ?></span>
</td>
</tr>
<tr>
<td class="cell" valign="top">
    <span class="lbl">BASIS OF PAYMENT</span><br/>
    <span class="hint">Hourly / Salary / Other:</span><br/>
    <span class="val"><?= $txt($basis_value) ?></span>
</td>
<td class="cell" valign="top">
    <span class="lbl">PAY RATE / SALARY</span><br/>
    <span class="val"><?= $m($basic_current) ?></span>
</td>
<td class="cell" valign="top">
    <span class="lbl">PAY CLASSIFICATION</span><br/>
    <span class="hint">Exempt / Non-exempt:</span><br/>
    <span class="val"><?= $txt($classification_value) ?></span>
</td>
<td class="cell" valign="top">
    <span class="lbl">PAY METHOD (OPTIONAL)</span><br/>
    <span class="val"><?= $show($pay_method) ?></span>
</td>
</tr>
</table>
<div style="font-size:3px;line-height:5px;">&nbsp;</div>

<table cellpadding="0" cellspacing="0">
<tr><td class="bar" style="padding:4px 6px;">HOURS &amp; EARNINGS</td></tr>
</table>
<table cellpadding="3" cellspacing="0">
<tr>
<th width="28%">EARNING / RATE TYPE</th>
<th width="14%">RATE (USD)</th>
<th width="13%">REGULAR HOURS</th>
<th width="13%">OVERTIME HOURS</th>
<th width="16%">CURRENT GROSS (USD)</th>
<th width="16%">YTD GROSS (USD)</th>
</tr>
<tr>
<td class="g">Regular pay</td>
<td class="g r"><?= $m($basic_current) ?></td>
<td class="g c">&mdash;</td>
<td class="g c">&mdash;</td>
<td class="g r"><?= $m($basic_current) ?></td>
<td class="g r"><?= $m($basic_ytd) ?></td>
</tr>
<tr>
<td class="g">Overtime pay (if applicable)</td>
<td class="g r"><?= $m($overtime_current) ?></td>
<td class="g c">&mdash;</td>
<td class="g c">&mdash;</td>
<td class="g r"><?= $m($overtime_current) ?></td>
<td class="g r"><?= $m($overtime_ytd) ?></td>
</tr>
<tr>
<td class="g">Bonus / commission / other</td>
<td class="g r"><?= $m($bonus_current) ?></td>
<td class="g c">&mdash;</td>
<td class="g c">&mdash;</td>
<td class="g r"><?= $m($bonus_current) ?></td>
<td class="g r"><?= $m($bonus_ytd) ?></td>
</tr>
<tr>
<td class="g">Allowances / credits (if any)<?php if ($allow_details !== ''): ?><br/><span class="hint">Details: <?= $txt($allow_details) ?></span><?php else: ?><br/><span class="hint">Details:</span><?php endif; ?></td>
<td class="g r"><?= $m($allowance_current) ?></td>
<td class="g c">&mdash;</td>
<td class="g c">&mdash;</td>
<td class="g r"><?= $m($allowance_current) ?></td>
<td class="g r"><?= $m($allowance_ytd) ?></td>
</tr>
<tr>
<td class="g b">GROSS WAGES</td>
<td class="g"></td>
<td class="g"></td>
<td class="g"></td>
<td class="g r b"><?= $m($gross_current) ?></td>
<td class="g r b"><?= $m($gross_ytd) ?></td>
</tr>
</table>
<div style="font-size:3px;line-height:5px;">&nbsp;</div>

<table cellpadding="0" cellspacing="0">
<tr><td class="bar" style="padding:4px 6px;">DEDUCTIONS</td></tr>
</table>
<table cellpadding="3" cellspacing="0">
<tr>
<th width="50%">DEDUCTION DESCRIPTION</th>
<th width="25%">CURRENT PERIOD (USD)</th>
<th width="25%">YEAR TO DATE (USD)</th>
</tr>
<tr>
<td class="g">Federal income tax withholding</td>
<td class="g r"><?= $m($federal_current) ?></td>
<td class="g r"><?= $m($federal_ytd) ?></td>
</tr>
<tr>
<td class="g">New York State income tax withholding</td>
<td class="g r"><?= $m($state_current) ?></td>
<td class="g r"><?= $m($state_ytd) ?></td>
</tr>
<tr>
<td class="g">Local income tax (if applicable)</td>
<td class="g r"><?= $m($local_current) ?></td>
<td class="g r"><?= $m($local_ytd) ?></td>
</tr>
<tr>
<td class="g">Social Security tax</td>
<td class="g r"><?= $m($ss_current) ?></td>
<td class="g r"><?= $m($ss_ytd) ?></td>
</tr>
<tr>
<td class="g">Medicare tax</td>
<td class="g r"><?= $m($medicare_current) ?></td>
<td class="g r"><?= $m($medicare_ytd) ?></td>
</tr>
<tr>
<td class="g">NY disability / Paid Family Leave (if applicable)</td>
<td class="g r"><?= $m($disability_current) ?></td>
<td class="g r"><?= $m($disability_ytd) ?></td>
</tr>
<tr>
<td class="g">Retirement / insurance / other authorized deductions<?php if ($other_bits): ?><br/><span class="hint"><?= $txt(implode(', ', $other_bits)) ?></span><?php endif; ?></td>
<td class="g r"><?= $m($other_ded_current) ?></td>
<td class="g r"><?= $m($other_ded_ytd) ?></td>
</tr>
<tr>
<td class="g b">TOTAL DEDUCTIONS</td>
<td class="g r b"><?= $m($total_deductions) ?></td>
<td class="g r b"><?= $m($total_deductions_ytd) ?></td>
</tr>
</table>
<div style="font-size:3px;line-height:5px;">&nbsp;</div>

<table cellpadding="6" cellspacing="0">
<tr>
<td width="58%" bgcolor="#e7eef3" valign="middle">
    <span class="netlbl">NET WAGES / TAKE-HOME PAY</span><br/>
    <span class="note">Gross wages minus total deductions</span>
</td>
<td width="42%" bgcolor="#e7eef3" align="right" valign="middle">
    <span class="netamt">USD <?= $m($net_pay) ?></span>
</td>
</tr>
<tr>
<td colspan="2" bgcolor="#e7eef3">
    <span class="note">Vacation / sick leave balance (optional): <?= $txt($leave_balance) ?></span>
</td>
</tr>
</table>
<div style="font-size:3px;line-height:6px;">&nbsp;</div>
<table cellpadding="1" cellspacing="0">
<tr>
<td class="note">This pay statement is computer generated and does not require a signature.</td>
</tr>
</table>
