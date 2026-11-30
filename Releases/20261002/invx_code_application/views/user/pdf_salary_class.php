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
    .col-zero{
        width: 6%;
    }
    .col-one{
        width: 40%;
    }
    .col-two{
        width: 27%;
    }
    .col-three{
        width: 27%;
    }
</style>
<?php
$uacc_ctc;
$uacc_salary_classes;
$salary_classes_data = array();
$allowEpicDeduction = FALSE;
$cal_employer_esic = $cal_employee_esic = $cal_provident_fund = 0;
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
                $cal_special = floatval(( (floatval($cal_basic) - floatval($cal_leave_ded)) * floatval($salary_classes_data["scls_special_value"])) / 100);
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
        $grossPay = ($uacc_ctc - round(floatval($cal_provident_fund)));
        if($grossPay <= $epicSalaryLimit){
            $allowEpicDeduction = TRUE;
        }

        if($allowEpicDeduction){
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
        }

        $total_deduction = round(floatval($cal_provident_fund) + floatval($cal_employer_esic));

        $totalEarning1 =  round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta);
        
        //Calculate Special Allowance and Performance Allowance
        if ($cal_special == 0) {

            $cal_perform_allow = 0;

            $cal_special = $uacc_ctc - $totalEarning1;

            $cal_special = floatval($cal_special - $total_deduction);

            $total_earning = ($totalEarning1 + $cal_special );
            
        }else{
            //$cal_special = $cal_special + $cal_professional_tax;
            
            $cal_perform_allow = $uacc_ctc - $totalEarning1;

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

            $cal_perform_allow = floatval($cal_perform_allow - $total_deduction);

            $total_earning = round($cal_basic + $cal_conveyance + $cal_medical + $cal_special + $cal_hra + $cal_lta + $cal_perform_allow);
        }

        $net_amount = $uacc_ctc - $total_deduction;
    }
}

?>
<table border="1" cellpadding="4" width="70%" class="emp_static_salary_display">
    <tbody>
        <tr style="color: white; background-color:#333;">
            <td class="text-center col-zero">
                <b>A</b>
            </td>
            <td class="text-center col-one">
                <b>Earnings</b>
            </td>
            <td class="text-center col-two">
                <b>Monthly</b>
            </td>
            <td class="text-center col-three">
                <b>Yearly</b>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left">Basic Salary</td>
            <td class="text-right sal-amount">
                <?= number_format($cal_basic,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($cal_basic * 12,2); ?>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left">HRA</td>
            <td class="text-right sal-amount">
                <?= number_format($cal_hra,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($cal_hra * 12,2); ?>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left">LTA</td>
            <td class="text-right sal-amount">
                <?= number_format($cal_lta,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($cal_lta * 12,2); ?>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left text-nowrap">Conveyance Allowance</td>
            <td class="text-right sal-amount">
                <?= number_format($cal_conveyance,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($cal_conveyance * 12,2); ?>
            </td>
        </tr>

        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left text-nowrap">Medical Reimbursement</td>
            <td class="text-right sal-amount">
                <?= number_format($cal_medical,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($cal_medical * 12,2); ?>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left">Special Allowance</td>
            <td class="text-right sal-amount">
               <?= number_format($cal_special,2); ?>
            </td>
            <td class="text-right sal-amount">
               <?= number_format( ($cal_special) * 12,2); ?>
            </td>
        </tr>
        <tr>
            <td class="text-center col-zero"></td>
            <td class="text-left text-nowrap">Performance Allowance</td>
            <td class="text-right sal-amount">
               <?= number_format($cal_perform_allow,2); ?>
            </td>
            <td class="text-right sal-amount">
               <?= number_format($cal_perform_allow * 12,2); ?>
            </td>
        </tr>
        <tr style="background-color: #DCDCDC; color: black;">
            <td class="text-center col-zero"></td>
            <td class="text-left">
                <b>Total:</b>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($total_earning,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($total_earning * 12,2); ?>
            </td>
        </tr>

    <?php 
    if($cal_provident_fund > 0 || $cal_employer_esic > 0){
        echo '<tr style="color: white; background-color:#333;">';
        echo '<td class="text-center col-zero"><b>B</b></td>';
        echo '<td class="text-center col-one"><b>Deduction</b></td>';
        echo '<td class="text-center col-two"><b>Monthly</b></td>';
        echo '<td class="text-center col-three"><b>Yearly</b></td>';
        echo '</tr>';
        if($cal_provident_fund > 0){
            echo '<tr>';
            echo '<td class="text-center col-zero"></td>';
            echo '<td class="text-left text-nowrap">Employer PF</td>';
            echo '<td class="text-right sal-amount">'.number_format($cal_provident_fund,2).'</td>';
            echo '<td class="text-right sal-amount">'.number_format($cal_provident_fund*12,2).'</td>';
            echo '</tr>';
        }
        if($cal_employer_esic > 0){
            echo '<tr>';
            echo '<td class="text-center col-zero"></td>';
            echo '<td class="text-left text-nowrap">Employer ESIC</td>';
            echo '<td class="text-right sal-amount">'.number_format($cal_employer_esic,2).'</td>';
            echo '<td class="text-right sal-amount">'.number_format($cal_employer_esic*12,2).'</td>';
            echo '</tr>';
        }
    ?>
        <tr style="background-color: #DCDCDC; color: black;">
            <td class="text-center col-zero"></td>
            <td class="text-left">
                <b>Total:</b>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($total_deduction,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($total_deduction * 12,2); ?>
            </td>
        </tr>
         <tr style="background-color: #DCDCDC; color: black;">
            <td class="text-center col-zero"></td>
            <td class="text-left">
                <b>Total (A+B) :</b>
            </td>
            <td class="text-right sal-amount">
                <?php
                $totalFinal = ($total_earning + $total_deduction);
                ?>
                <?= number_format($totalFinal,2); ?>
            </td>
            <td class="text-right sal-amount">
                <?= number_format($totalFinal * 12,2); ?>
            </td>
         </tr>
<?php
    }
?>          
    </tbody>
</table>

