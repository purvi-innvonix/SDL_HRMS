<?php
$data = get_organization_detail();
?>
<table border="1" cellpadding="4">
    <tbody>
        <tr>
            <td colspan="3" style="border-right-color:#fff;">
                <?php $logo = base_url() . $this->config->item("salary_logo_path") . $data->organization_logo;?>
                <img src="<?php echo $logo; ?>" alt="" />
            </td>

            <td colspan="4" style="border-left-color:#fff;"><b style="font-size:10pt;" ><?php echo $data->company_name; ?></b><br/>
                <?php echo $data->street_line_1; ?><br/>
                <?php echo $data->street_line_2; ?>, <?php echo $data->city; ?> - <?php echo $data->pin_code; ?><br/>
                <b>Website:</b> <?php echo $data->organization_website; ?> | <b>E-mail:</b> <?php echo $data->primary_email; ?>
            </td>
        </tr>
        <tr>
            <td align="center" colspan="8" style="font-size:12pt;">
                Salary Slip For The Month Of <?php echo $salm_month_year_title; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2" width="25%">
                <b>Employee Code:</b>
            </td>
            <td align="left" colspan="2" width="25%">
                <?php echo $salm_employee_code; ?>
            </td>
            <td align="left" colspan="2" width="25%">
                <b>Name of the Bank:</b>
            </td>
            <td align="left" colspan="2" width="25%">
                <?php echo $salm_employee_bank; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Employee Name:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_name; ?>
            </td>
            <td align="left" colspan="2">
                <b>Bank Account No:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_bank_account_no; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Department:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_department; ?>
            </td>
            <td align="left" colspan="2">
                <b>IFSC Code:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_bank_isfc_code; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Designation:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_designation; ?>
            </td>

             <td align="left" colspan="2">
                    <b>PAN No:</b>
                </td>
                <td align="left" colspan="2">
                    <?php echo $salm_employee_pan_no; ?>
                </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Status:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_status; ?>
            </td>
                <td align="left" colspan="2">
                <b>Date of Joining:</b>
            </td>
            <td align="left" colspan="2">
                <?php echo $salm_employee_date_of_joining; ?>
            </td>
        </tr>
        <tr>
            <td align="center" colspan="4" width="50%">
                <b>Leave Details</b>
            </td>
            <td align="center" colspan="2" width="30%">
                <b>Attendence Details</b>
            </td>
            <td align="center" colspan="2" width="20%">
                <b>Days</b>
            </td>

        </tr>
        <tr>
            <td align="left" colspan="2">
                Opening Bal.
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_el_opening_bal; ?>
            </td>
            <td align="left" colspan="2">
                Working Days
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_atte_working_days; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Adjusted
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_el_adjusted; ?>
            </td>
            <td align="left" colspan="2">
                Present Days
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_atte_present_days; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                EL Encash
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_el_encash; ?>
            </td>
            <td align="left" colspan="2">
                Leave Without Pay
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_atte_leave_without_pay; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Balance C/F
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_el_balance_c_f; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td align="left" colspan="4">
                Sick Balance <?php echo $salm_sick_balance; ?>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                Availed <?php echo $salm_sick_availed; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td colspan="8">
                &nbsp;
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Earnings</b>
            </td>
            <td align="center" colspan="2">
                <b>CTC Amount</b>
            </td>
            <td align="left" colspan="2">
                <b>Deduction</b>
            </td>
            <td align="center" colspan="2">
                <b>Amount</b>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Basic Salary
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_basic; ?>
            </td>
            <?php
/* "ded_provident_fund" => $ded_provident_fund,
"ded_esic" => $ded_esic, */
?>
            <td align="left" colspan="2">
                Provident Fund (EPF)
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_provident_fund; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Conveyance Allowance
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_conveyance; ?>
            </td>
           <!-- <td align="left" colspan="2">
                ESIC
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_esic; ?>
            </td> -->
            <td align="left" colspan="2">
                Professional Tax
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_professional_tax; ?>
            </td>
        </tr>

        <tr>
            <td align="left" colspan="2">
                Medical Reimbursement
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_medical; ?>
            </td>
            <td align="left" colspan="2">
                Leave Deduction
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_leave_ded; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Special Allowance
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_special; ?>
            </td>
            <td align="left" colspan="2">
                Deduction <?php echo ((isset($salm_ded_deduction_rate) && floatval($salm_ded_deduction_rate) > 0) ? " (" . $salm_ded_deduction_rate . "%)" : NULL); ?>
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_deduction_policy_amount + $salm_late_join_deduction; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Variable
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_variable; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Performance Bonus
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_perform_allow; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Performance Allowance
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_deduction_credit; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                Other
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_other; ?>
            </td>
            <td align="left" colspan="2">

            </td>
            <td align="right" colspan="2">

            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                EL Encash Amount
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_ear_el_encash_amount; ?>
            </td>
            <td align="left" colspan="2">
                Total Deduction
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_ded_total_ded; ?>
            </td>
        </tr>
        <tr>
            <td align="left" colspan="2">
                <b>Total Earnings:</b>
            </td>
            <td align="center" colspan="2">
                <?php echo $salm_total_earning; ?>
            </td>
            <td align="left" colspan="2">
                <b>Net Amount:</b>
            </td>
            <td align="right" colspan="2">
                <?php echo $salm_net_amount; ?>
            </td>
        </tr>
        <tr>
            <td colspan="8" align="left">
                <b>Year to Date Credited Amount:  </b><?php echo $salm_total_credited_amount; ?>
            </td>
        </tr>
        <tr>
            <td colspan="8" align="center">
                This Salary slip is auto genearated by computer which does not require signature.
            </td>
        </tr>
    </tbody>
</table>

