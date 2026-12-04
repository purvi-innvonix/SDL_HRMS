<?php
    $data = get_organization_detail();
    $dateObj = DateTime::createFromFormat('!m', $salm_month_id);
    $monthName = $dateObj->format('F');

    if(in_array($salm_month_id, [01,02,03])){
        $current_fin_year = $salm_year_id - 1;
    }else{
        $current_fin_year = $salm_year_id;
    }
    $dt = DateTime::createFromFormat('Y', $current_fin_year);//2020
    $short_year = $dt->format('y'); //20
    $short_next_year = ($short_year + 1); 
    $YTD_year = $current_fin_year."-".$short_next_year;
    ?>
<style type="text/css">
    .center-text{text-align: center;}
    .bold-font{font-weight: bold;}
    .left-text{text-align: left;}
    .right-text{text-align: right;}
    .emp-same-td{width: 33.33%;}
    .emp-lbl{width: 40%;}
    .emp-last-column{width: 30%;}
    .main-sal-table{
    font-family: 'Helvetica', 'Arial', sans-serif;
    font-weight: lighter;
    font-size: 6.5px;
    }
    .org-detail-tbl,.emp-info-tbl, .sal-month-tbl, .sal-earning-tbl, .sal-leave-tbl{
    border-collapse: collapse;
    }
    .org-detail-tbl, .sal-notes-tbl, .sal-month-tbl{
    border: 0.3px solid black;
    }
    .sal-earning-tbl td, .sal-leave-tbl td{
    border: 0.3px solid black;
    }
    .emp-info-td{
    border-right: 0.3px solid black;
    }
</style>
<table class="main-sal-table">
    <tbody>
        <tr>
            <table class="org-detail-tbl" cellpadding="4">
                <tbody>
                    <tr>
                        <td style="width: 2%;"></td>
                        <td colspan="1" cellpadding="4" class="title-section" style="width: 25%;">
                            <?php $logo = base_url() . $this->config->item("salary_logo_path") . $data->organization_logo;?>
                            <img class="text-center" style="line-height: 0.0;" src="<?php echo $logo; ?>" alt="Innvonix Tech Solution" />
                        </td>
                        <td style="width: 43%;"></td>
                        <td class="title-section" id="company-info" colspan="2" style="line-height: 1.6;width: 30%;"><b><?php echo $data->company_name; ?></b><br/>
                            <?php echo $data->street_line_1; ?><br/>
                            <?php echo $data->street_line_2; ?>,<br/>
                            <?php echo $data->city; ?> - <?php echo $data->pin_code; ?>
                        </td>
                    </tr> 
                </tbody>
            </table>
        </tr>
        <tr>
            <table class="sal-month-tbl" cellpadding="4">
                <tbody>
                    <tr>
                        <td align="center"><b>Payslip for the Month of <?= $monthName; ?>, <?= $salm_year_id; ?></b></td>
                    </tr>
                </tbody>
            </table>
        </tr>
        <tr>
            <table class="emp-info-tbl" cellpadding="2" style="border-left: 0.3px solid black;">
                <tbody>
                    <tr>
                        <td class="emp-info-td">
                            <table cellpadding="2">
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Employee Code:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_code; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Employee Name:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_name; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Designation:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_designation; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Department:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_department; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Status</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_status; ?></label>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="emp-info-td">
                            <table cellpadding="2">
                                <?php /* ?><tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>CTC Pay:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= number_format($salm_current_ctc,2); ?></label>
                                    </td>
                                </tr><?php */ ?>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>Date Of Joining:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_date_of_joining; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>PAN:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_pan_no; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-lbl">
                                        <label>UAN No.:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_uan_no; ?></label>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="emp-info-td">
                            <table cellpadding="2">
                                <tr>
                                    <td class="left-text bold-font emp-last-column">
                                        <label>Bank Name:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_bank; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-last-column">
                                        <label>A/C No.:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_bank_account_no; ?></label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="left-text bold-font emp-last-column">
                                        <label>IFSC Code:</label>
                                    </td>
                                    <td class="left-text">
                                        <label><?= $salm_employee_bank_isfc_code; ?></label>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </tr>
        <tr>
            <table class="sal-earning-tbl" cellpadding="4">
                <tbody>
                    <tr>
                        <td class="bold-font center-text earning-tbl-cls">Earnings</td>
                        <td class="bold-font center-text earning-tbl-cls">Current Month</td>
                        <td class="bold-font center-text earning-tbl-cls">YTD <?= $YTD_year; ?></td>
                        <td class="bold-font center-text earning-tbl-cls">Deduction</td>
                        <td class="bold-font center-text earning-tbl-cls">Current Month</td>
                        <td class="bold-font center-text earning-tbl-cls">YTD <?= $YTD_year; ?></td>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Basic Salary</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_basic,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_basic,2); ?></td>
                        <td class="left-text earning-tbl-cls">State Federal Income Tax</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ded_professional_tax,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_professional_tax,2); ?></td>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">HRA</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_hra,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_hra,2); ?></td>
                        <td class="left-text earning-tbl-cls">Unpaid Leave Deduction</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ded_leave_ded,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_leave_ded,2); ?></td>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">LTA</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_lta,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_lta,2); ?></td>
                        <?php
                            if($salm_ded_provident_fund > 0){
                                echo '<td class="left-text earning-tbl-cls">401(k) Contribution</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_ded_provident_fund,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_provident_fund,2).'</td>';
                            }else if(!empty($salm_ded_employee_esic) && $salm_ded_employee_esic > 0 ){
                                echo '<td class="left-text earning-tbl-cls">Health Insurance</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_ded_employee_esic,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_employee_esic_ded,2).'</td>';
                            }else if($salm_tds_ded > 0){
                                echo '<td class="left-text earning-tbl-cls">Federal Income Tax</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_tds_ded,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_tds_ded,2).'</td>';
                            }else{
                                echo '<td class="left-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                            }

                        ?>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Conveyance Allowance</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_conveyance,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_conveyance,2); ?></td>

                        <?php
                            if(!empty($salm_ded_employee_esic) && $salm_ded_employee_esic > 0 && $salm_ded_provident_fund > 0){
                                echo '<td class="left-text earning-tbl-cls">Health Insurance</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_ded_employee_esic,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_employee_esic_ded,2).'</td>';
                            }elseif($salm_tds_ded > 0 && $salm_ded_provident_fund > 0){
                                echo '<td class="left-text earning-tbl-cls">Federal Income Tax</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_tds_ded,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_tds_ded,2).'</td>';
                            }else{
                                echo '<td class="left-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                            } 
                        ?>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Medical Allowance</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_medical,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_medical,2); ?></td>
                        <?php 
                            if($salm_ded_provident_fund > 0 && $salm_tds_ded > 0 && $salm_ded_employee_esic > 0){
                                
                                echo '<td class="left-text earning-tbl-cls">Federal Income Tax</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_tds_ded,2).'</td>';
                                echo '<td class="right-text earning-tbl-cls">'.number_format($salm_total_tds_ded,2).'</td>';
                            }else{
                                echo '<td class="left-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                                echo '<td class="right-text earning-tbl-cls"></td>';
                            }
                        ?>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Special Allowance</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_special,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_special,2); ?></td>
                        <td class="left-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Performance Allowance</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_perform_allow,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_perform_allow,2); ?></td>
                        <td class="left-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                    </tr>
                    <tr>
                        <td class="left-text earning-tbl-cls">Performance Bonus</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_perform_bonus,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_perform_bonus,2); ?></td>
                        <td class="left-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                    </tr>
                    <?php /* ?><tr>
                        <td class="left-text earning-tbl-cls">Variable</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_deduction_credit,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_deduction_credit,2); ?></td>
                        <td class="left-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                    </tr><?php */ ?>
                    <tr>
                        <td class="left-text earning-tbl-cls">EL Encash Amount</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_ear_el_encash_amount,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($salm_total_encash_amount,2); ?></td>
                        <td class="left-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                        <td class="right-text earning-tbl-cls"></td>
                    </tr>
                    <tr>
                        <?php
                        $salm_ded_employee_esic = ($salm_ded_employee_esic > 0) ? $salm_ded_employee_esic : 0;
                        $first_col_total = ($salm_ear_basic + $salm_ear_hra + $salm_ear_lta + $salm_ear_conveyance + $salm_ear_medical + $salm_ear_special + $salm_ear_perform_allow + $salm_ear_perform_bonus + $salm_ear_deduction_credit + $salm_ear_el_encash_amount + $salm_ded_professional_tax + $salm_ded_provident_fund);
                        $second_col_total = ( $salm_total_basic + $salm_total_hra + $salm_total_lta + $salm_total_conveyance + $salm_total_medical + $salm_total_special + $salm_total_perform_allow + $salm_total_perform_bonus + $salm_total_deduction_credit + $salm_total_encash_amount + $salm_total_provident_fund);
                        $third_col_total = ( $salm_ded_professional_tax + $salm_ded_provident_fund + $salm_ded_leave_ded + $salm_ded_employee_esic + $salm_tds_ded);
                        $fourth_col_total = ( $salm_total_professional_tax + $salm_total_provident_fund + $salm_total_leave_ded + $salm_total_tds_ded + $salm_total_employee_esic_ded);
                        ?>
                        <td class="left-text earning-tbl-cls bold-font">Total Earning</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($first_col_total,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($second_col_total,2); ?></td>
                        <td class="left-text earning-tbl-cls bold-font">Total Deductions</td>
                        <td class="right-text earning-tbl-cls"><?= number_format($third_col_total,2); ?></td>
                        <td class="right-text earning-tbl-cls"><?= number_format($fourth_col_total,2); ?> </td>
                    </tr>
                    <tr>
                        <td class="bold-font earning-tbl-cls" colspan="6">Net Pay <?= number_format($salm_net_amount,2); ?> (Dollars <?= $salm_net_amount_word; ?> Only) for the Month of <?= $monthName; ?>, <?= $salm_year_id; ?></td>
                    </tr>
                </tbody>
            </table>
        </tr>
        <tr>
            <table class="sal-leave-tbl" cellpadding="4">
                <tbody>
                    <tr>
                        <td class="bold-font center-text earning-tbl-cls" colspan="5">Leave Details</td>
                        <td class="bold-font center-text earning-tbl-cls" colspan="2">Attendance Details</td>
                    </tr>
                    <tr>
                        <td class="bold-font center-text earning-tbl-cls">Leaves Type</td>
                        <td class="bold-font center-text earning-tbl-cls">Opening</td>
                        <td class="bold-font center-text earning-tbl-cls">Availed</td>
                        <td class="bold-font center-text earning-tbl-cls">EL Encashed</td>
                        <td class="bold-font center-text earning-tbl-cls">Balance C/F</td>
                        <td class="bold-font center-text earning-tbl-cls"></td>
                        <td class="bold-font center-text earning-tbl-cls">Days</td>
                    </tr>
                    <tr>
                        <td class="center-text earning-tbl-cls">Earned</td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? $salm_el_opening_bal : "-"); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? $salm_el_adjusted : "-"); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? $salm_el_encash : "-"); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? $salm_el_balance_c_f : "-"); ?></td>
                        <td class="center-text earning-tbl-cls">Working Days</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_atte_working_days; ?></td>
                    </tr>
                    <tr>
                        <td class="center-text earning-tbl-cls">Sick</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_sick_opening_bal; ?></td>
                        <td class="center-text earning-tbl-cls"><?= $salm_sick_availed; ?></td>
                        <td class="center-text earning-tbl-cls">NA</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_sick_balance; ?></td>
                        <td class="center-text earning-tbl-cls">Present Days</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_atte_present_days; ?></td>
                    </tr>
                    <tr>
                        <td class="center-text earning-tbl-cls">Probation</td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? "-" : $salm_el_opening_bal); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? "-" : $salm_el_adjusted); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? "-" : $salm_el_encash); ?></td>
                        <td class="center-text earning-tbl-cls"><?= ($salm_employee_status == "Confirm" ? "-" : $salm_el_balance_c_f); ?></td>
                        <td class="center-text earning-tbl-cls">Leave Without Pay</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_atte_leave_without_pay; ?></td>
                    </tr>
                    <tr>
                        <td class="center-text earning-tbl-cls">B'day / Anniversary</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_birth_opening_bal; ?> / <?= $salm_anni_opening_bal; ?> </td>
                        <td class="center-text earning-tbl-cls"><?= $salm_birth_availed; ?> / <?= $salm_anni_availed; ?> </td>
                        <td class="center-text earning-tbl-cls">NA</td>
                        <td class="center-text earning-tbl-cls"><?= $salm_birth_balance; ?> / <?= $salm_anni_balance; ?></td>
                    </tr>

                </tbody>
            </table>
        </tr>
        <tr>
            <table class="sal-notes-tbl" style="border-spacing:0 6px;">
                <tbody>
                    <tr>
                        <td>1. This Payslip is auto generated by computer which does not require signature or stamp.</td>
                    </tr>
                    <tr>
                        <td>2. As part of our policy of privacy you are requested not to discuss your renumeration with any person other than your close family members.</td>
                    </tr>
                </tbody>
            </table>
        </tr>
    </tbody>
</table>