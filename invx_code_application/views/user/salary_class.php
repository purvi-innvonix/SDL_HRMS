<style type="text/css">
    .sal-amount{
        padding-right: 5px;
    }
    .text-left {
        text-align: left;
    }
    .text-center{
        text-align: center;
    }
    .text-right{
        text-align: right;   
    }
    .text-nowrap {
        white-space:nowrap;
    }
    .sal-amount {
        padding-right: 5px;
    }
</style>
<?php
$allowEpicDeduction = FALSE;
$uacc_ctc;
$uacc_salary_classes;
$salary_classes_data = array();
$cal_provident_fund = 0;
$cal_perform_allow = 0;
/* get Salary Class of user from Salary Classes table */
$this->db->select('t1.*');
$this->db->where('t1.scls_is_active', TRUE);
$this->db->where('t1.scls_id', $uacc_salary_classes);
$this->db->from('salary_classes t1');
$temp_salary_classes_data = $this->db->get();
if ($temp_salary_classes_data->num_rows() > 0) {
    $salary_classes_data = $temp_salary_classes_data->row_array();
}

$cal_perform_bonus = $cal_perform_variable = $cal_perform_encashed = 0;
$cal_employer_esic = $cal_employee_esic = 0;

if (isset($salary_classes_data) && !empty($salary_classes_data)) {
    if ($uacc_ctc > 0) {
        if (isset($salary_classes_data["scls_basic_type"]) && isset($salary_classes_data["scls_basic_value"])) {
            if (intval($salary_classes_data["scls_basic_type"]) === 1) {
                $cal_basic = floatval(((floatval($uacc_ctc) ) * floatval($salary_classes_data["scls_basic_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_basic_type"]) === 2) {
                $cal_basic = floatval($salary_classes_data["scls_basic_value"]);
            }
        }

        if (isset($salary_classes_data["scls_conveyance_type"]) && isset($salary_classes_data["scls_conveyance_value"])) {
            if (intval($salary_classes_data["scls_conveyance_type"]) === 1) {
                $cal_conveyance = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_conveyance_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_conveyance_type"]) === 2) {
                $cal_conveyance = floatval($salary_classes_data["scls_conveyance_value"]);
            }
        }

        if (isset($salary_classes_data["scls_medical_type"]) && isset($salary_classes_data["scls_medical_value"])) {
            if (intval($salary_classes_data["scls_medical_type"]) === 1) {
                $cal_medical = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_medical_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_medical_type"]) === 2) {
                $cal_medical = floatval($salary_classes_data["scls_medical_value"]);
            }
        }

        // PF calculation condition changed as per the discussion with the HR Department on 29-09-2026. As per the newly discussed requirements, there is no change in the existing PF contribution for Basic Wage up to ₹15,000; for Basic Wage above ₹15,000 and up to ₹25,000, PF contribution is calculated at 24% of the Basic Wage in total; and for Basic Wage above ₹25,000, the total PF contribution is capped at ₹6,000.
        $temp_cal_basic = $cal_basic;
        if ($cal_basic > 25000) {
            $temp_cal_basic = 25000;
        }

        if (isset($salary_classes_data["scls_special_type"]) && isset($salary_classes_data["scls_special_value"])) {
            if (intval($salary_classes_data["scls_special_type"]) === 1) {
                $cal_special = floatval(( (floatval($cal_basic)) * floatval($salary_classes_data["scls_special_value"])) / 100);
                $cal_special = ($cal_special < 0) ? '0' : $cal_special;
            } elseif (intval($salary_classes_data["scls_special_type"]) === 2) {
                $cal_special = floatval($salary_classes_data["scls_special_value"]);
            }
        }

        if (isset($salary_classes_data["scls_hra_type"]) && isset($salary_classes_data["scls_hra_value"])) {
            if (intval($salary_classes_data["scls_hra_type"]) === 1) {
                $cal_hra = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_hra_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_hra_type"]) === 2) {
                $cal_hra = floatval($salary_classes_data["scls_hra_value"]);
            }
        }

        if (isset($salary_classes_data["scls_lta_type"]) && isset($salary_classes_data["scls_lta_value"])) {
            if (intval($salary_classes_data["scls_lta_type"]) === 1) {
                $cal_lta = floatval((floatval($cal_basic) * floatval($salary_classes_data["scls_lta_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_lta_type"]) === 2) {
                $cal_lta = floatval($salary_classes_data["scls_lta_value"]);
            }
        }

        if (isset($salary_classes_data["scls_provident_fund_type"]) && isset($salary_classes_data["scls_provident_fund_value"])) {
            if (intval($salary_classes_data["scls_provident_fund_type"]) === 1) {
                $cal_provident_fund = floatval((floatval($temp_cal_basic) * floatval($salary_classes_data["scls_provident_fund_value"])) / 100);
                $cal_provident_fund = floatval($cal_provident_fund / 2);
            } elseif (intval($salary_classes_data["scls_provident_fund_type"]) === 2) {
                $cal_provident_fund = floatval($salary_classes_data["scls_provident_fund_value"]);
                $cal_provident_fund = floatval($cal_provident_fund / 2);
            }
        }

        if (isset($salary_classes_data["scls_professional_tax_type"]) && isset($salary_classes_data["scls_professional_tax_value"])) {
            if (intval($salary_classes_data["scls_professional_tax_type"]) === 1) {
                $cal_professional_tax = floatval((floatval($uacc_ctc) * floatval($salary_classes_data["scls_professional_tax_value"])) / 100);
            } elseif (intval($salary_classes_data["scls_professional_tax_type"]) === 2) {
                $cal_professional_tax = floatval($salary_classes_data["scls_professional_tax_value"]);
            }
        }

        //ESIC related code
        $epicSalaryLimit = $salary_classes_data["scls_esic_gross_limit"];
        $grossPay1 = ($uacc_ctc - round(floatval($cal_provident_fund)));

        if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
            $cal_employer_esic = floatval(0);
            if(!empty($salary_classes_data["scls_esic_employer_value"])){
                if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
                    $cal_employer_esic = floatval((floatval($grossPay1) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
                } elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
                    $cal_employer_esic = floatval($salary_classes_data["scls_esic_employer_value"]);
                }
            }
        }

        //New Gross Amount Calculation  Date:- 23/02/2022
        $grossPay_ESIC = round($grossPay1 - floatval($cal_employer_esic)); //Gross2 Amount
        if($grossPay1 <= $epicSalaryLimit){
            $grossPay = $grossPay_ESIC; //ESIC Flage TRUE
            if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
                if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
                    $cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
                } elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
                    $cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
                }
            }
        }else{
            $grossPay = $grossPay1;
            $cal_employer_esic = floatval(0.0);
            $cal_employee_esic = floatval(0.0);
        }
        
        if($grossPay <= $epicSalaryLimit){
            $allowEpicDeduction = TRUE;
        }

        //Comment this code of new EISC calculation date:- 23/02/2022
       /*  if($allowEpicDeduction){
            if (isset($salary_classes_data["scls_esic_employer_type"]) && isset($salary_classes_data["scls_esic_employer_value"])) {
                if (intval($salary_classes_data["scls_esic_employer_type"]) === 1) {
                    $cal_employer_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employer_value"])) / 100);
                } elseif (intval($salary_classes_data["scls_esic_employer_type"]) === 2) {
                    $cal_employer_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employer_value"]));
                }
            }

            if (isset($salary_classes_data["scls_esic_employee_type"]) && isset($salary_classes_data["scls_esic_employee_type"])) {
                if (intval($salary_classes_data["scls_esic_employee_type"]) === 1) {
                    $cal_employee_esic = floatval((floatval($grossPay) * floatval($salary_classes_data["scls_esic_employee_value"])) / 100);
                } elseif (intval($salary_classes_data["scls_esic_employee_type"]) === 2) {
                    $cal_employee_esic = (floatval($grossPay) - floatval($salary_classes_data["scls_esic_employee_value"]));
                }
            }
        } */

        $cal_earning1 = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);
    
        $cal_total_ded = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_provident_fund) + $cal_employer_esic + $cal_employee_esic);

        $totalEarningDeduction = ($cal_earning1 + $cal_total_ded);

        $total_ded_col_display = round(floatval($cal_provident_fund) + floatval($cal_professional_tax) + floatval($cal_employee_esic) );

        // $salm_gross_earning = floatval($uacc_ctc - $cal_provident_fund);
        $salm_gross_earning = round(floatval($grossPay));
        
        //New Special Allowance
        if ($cal_special == 0) {
            if($totalEarningDeduction > $uacc_ctc){
                $cal_special = 0;
            }else{
                $cal_special = ($uacc_ctc - $totalEarningDeduction);
            }
        }else{
            $cal_perform_allow = $uacc_ctc - ($cal_earning1);
            
            if($uacc_ctc < $cal_perform_allow){
                $cal_perform_allow = floatval($cal_perform_allow - $uacc_ctc);
            }

            if($cal_perform_allow < 0){
                if($cal_special > 0){
                    $cal_special = floatval($cal_special - abs($cal_perform_allow));
                }else{
                    $cal_special = floatval(abs($cal_perform_allow));
                }
                $cal_perform_allow = 0;
            }
        }

        $total_earning = ($cal_earning1 + $cal_perform_allow);

        $net_amount = $uacc_ctc - $cal_total_ded;

    }
}

?>
<table border="1" cellpadding="4" width="100%" class="emp_static_salary_display">
    <tbody>
        <tr>
            <td class="text-center" colspan="2">
                <b>Earnings</b>
            </td>
            <td class="text-center" colspan="2">
                <b>Monthly</b>
            </td>
            <td class="text-center" colspan="2">
                <b>Yearly</b>
            </td>
            <td class="text-center" colspan="2">
                <b>Deduction</b>
            </td>
            <td class="text-center" colspan="2">
                <b>Monthly</b>
            </td>
            <td class="text-center" colspan="2">
                <b>Yearly</b>
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">Base Salary</td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_basic); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_basic * 12); ?>
            </td>
            <td class="text-left" colspan="2">State Income Tax</td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_professional_tax); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_professional_tax * 12); ?>
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">Housing Allowance</td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_hra); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_hra * 12); ?>
            </td>
            <?php 
            if($cal_provident_fund > 0){
                 echo '<td class="text-left" colspan="2">401(k) Deduction</td>';
                 echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_provident_fund) .'</td>';
                 echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_provident_fund*12).'</td>';
             }else{
                  if($allowEpicDeduction && $cal_employee_esic > 0){
                     echo '<td class="text-left" colspan="2">Health Insurance </td>';
                    echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_employee_esic).'</td>';
                    echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_employee_esic * 12).'</td>';
                }else{
                    echo '<td class="text-left" colspan="2"></td>';
                    echo '<td class="text-right sal-amount" colspan="2"></td>';
                    echo '<td class="text-left" colspan="2"></td>';
                }
            } 
            ?>
        </tr>
        <tr>
            <td class="text-left" colspan="2">Travel Allowance</td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_lta); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_lta * 12); ?>
            </td>
            <?php   
                if($allowEpicDeduction && $cal_employee_esic > 0 && $cal_provident_fund > 0){
                    echo '<td class="text-left" colspan="2">Health Insurance </td>';
                    echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_employee_esic).'</td>';
                    echo '<td class="text-right sal-amount" colspan="2">'.money_format('%!i', $cal_employee_esic * 12).'</td>';
                }else{
                    echo '<td class="text-left" colspan="2"></td>';
                    echo '<td class="text-right sal-amount" colspan="2"></td>';
                    echo '<td class="text-left" colspan="2"></td>';
                }
            ?>
        </tr>
        <tr>
            <td class="text-left text-nowrap" colspan="2">Transportation Allowance</td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_conveyance); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_conveyance * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>

        <tr>
            <td class="text-left text-nowrap" colspan="2">Medical Reimbursement</td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_medical); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $cal_medical * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">Special Allowance</td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_special); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_special * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
        <tr>
            <td class="text-left text-nowrap" colspan="2">Performance Allowance</td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_perform_allow); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
               <?= money_format('%!i', $cal_perform_allow * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">Performance Bonus</td>
            <td class="text-right sal-amount" colspan="2">
                <?=  money_format('%!i', $cal_perform_bonus); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?=  money_format('%!i', $cal_perform_bonus * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
        <?php /* ?><tr>
            <td class="text-left" colspan="2">Variable</td>
            <td class="text-right sal-amount" colspan="2">
                <?= number_format($cal_perform_variable,2); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= number_format($cal_perform_variable * 12,2); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr><?php */ ?>
        <tr>
            <td class="text-left" colspan="2">Vacation Encash Amount</td>
            <td class="text-right sal-amount" colspan="2">
                <?=  money_format('%!i', $cal_perform_encashed); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?=  money_format('%!i', $cal_perform_encashed * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">
                <b>Total Gross Pay:</b>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $salm_gross_earning); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $salm_gross_earning * 12); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?=  money_format('%!i', $total_ded_col_display); ?>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $total_ded_col_display * 12); ?>
            </td>
        </tr>
        <tr>
            <td class="text-left" colspan="2">
                <b>Net Pay:</b>
            </td>
            <td class="text-right sal-amount" colspan="2">
                <?= money_format('%!i', $net_amount); ?>
            </td>
            <td class="text-left" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
            <td class="text-right sal-amount" colspan="2">
            </td>
        </tr>
    </tbody>
</table>

