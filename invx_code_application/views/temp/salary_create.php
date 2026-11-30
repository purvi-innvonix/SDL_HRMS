<?php
/*
  echo "<pre>";
  print_r($_POST);
  echo "</pre>";
  //exit;
  // */



$employee_code = NULL;
$employee_name = NULL;
$employee_department = NULL;
$employee_designation = NULL;

$employee_bank = NULL;
$employee_bank_account_no = NULL;
$employee_bank_isfc_code = NULL;
$employee_bank_date_of_joining = NULL;


$el_opening_bal = 0;
$el_adjusted = 0;
$el_el_encash = 0;
$el_balance_c_f = 0;

$atte_working_days = 0;
$atte_present_days = 0;
$atte_leave_without_pay = 0;

$holiday = 0;

$ear_basic = 0;
$ear_conveyance = 0;
$ear_medical = 0;
$ear_special = 0;
$ear_variable = 0;
$ear_perform_allow = 0;
$ear_other = 0;
$ear_el_encash_amount = 0;

$ded_leave_ded = 0;
$ded_professional_tax = 0;
$ded_total_ded = 0;

$net_amount = 0;
$total_earning = 0;
$generate_start_date = new DateTime();
$generate_end_date = new DateTime();
if (isset($_POST) && !empty($_POST)) {
    $basic = $_POST["gross_basic_salary"];
    $conveyance = $_POST["gross_conveyance_allowance"];
    $medical = $_POST["gross_medical_reibursement"];
    $special = $_POST["gross_special_allowance"];
    $pf_tax = $_POST["gross_px_tax"];


    $employee_code = $_POST["employee_code"];
    $employee_name = $_POST["employee_name"];
    $employee_department = $_POST["employee_department"];
    $employee_designation = $_POST["employee_designation"];

    $employee_bank = $_POST["employee_bank"];
    $employee_bank_account_no = $_POST["employee_bank_account_no"];
    $employee_bank_isfc_code = $_POST["employee_bank_isfc_code"];
    $employee_bank_date_of_joining = $_POST["employee_bank_date_of_joining"];


    $employee_salary = $_POST["employee_salary"];
    $employee_salary_generate_month = $_POST["employee_salary_generate_month"];
    $holiday = $_POST["employee_salary_generate_month_holiday"];

    $status = "On Probation";


    $req_month = date($employee_salary_generate_month);
    $req_year = date("Y");

    $generate_start_date = new Datetime("$req_year-$req_month-01");    //2016-08-08 14:36:17 echo "<br/>" . $generate_start_date->format("Y-m-d H:i:s");
    $generate_end_date = new Datetime($generate_start_date->format("Y-m-t"));    //2016-08-08 14:36:17 echo "<br/>" . $generate_end_date->format("Y-m-d H:i:s");
    /*
      echo '<br/> $generate_start_date = ' . $generate_start_date->format("Y-m-d H:i:s");
      echo '<br/> $generate_end_date = ' . $generate_end_date->format("Y-m-d H:i:s");
     */

    $generate_m = $generate_start_date->format("m");
    $generate_y = $generate_start_date->format("Y");

    /*
      echo '<br/> $generate_m = ' . $generate_m;
      echo '<br/> $generate_y = ' . $generate_y;

      $leaves_data = array(
      array("empl_id" => "1", "user_id" => "89", "quarter" => "1", "max_leave" => "5", "used_leave" => "3", "m1" => "2", "m2" => "0", "m3" => "1", "year" => "2016"),
      array("empl_id" => "2", "user_id" => "89", "quarter" => "2", "max_leave" => "5", "used_leave" => "4", "m1" => "0", "m2" => "2", "m3" => "2", "year" => "2016"),
      array("empl_id" => "3", "user_id" => "89", "quarter" => "3", "max_leave" => "5", "used_leave" => "5", "m1" => "1.5", "m2" => "2", "m3" => "1.5", "year" => "2016"),
      array("empl_id" => "4", "user_id" => "89", "quarter" => "4", "max_leave" => "5", "used_leave" => "4.5", "m1" => "2", "m2" => "1.5", "m3" => "1", "year" => "2017"),
      );
     */

    $static_quarter = array(
        "q1" => array("DB_KEY" => "1", "quarter_list" => array("04", "05", "06")),
        "q2" => array("DB_KEY" => "2", "quarter_list" => array("07", "08", "09")),
        "q3" => array("DB_KEY" => "3", "quarter_list" => array("10", "11", "12")),
        "q4" => array("DB_KEY" => "4", "quarter_list" => array("01", "02", "03")),
    );


    $leaves_data = array(
        array("empl_id" => "1", "user_id" => "89", "quarter" => "1", "max_leave" => $_POST["q1_leave_max"], "used_leave" => $_POST["q1_leave_used"], "m1" => $_POST["q1_leave_m1"], "m2" => $_POST["q1_leave_m2"], "m3" => $_POST["q1_leave_m3"], "year" => "2016"),
        array("empl_id" => "2", "user_id" => "89", "quarter" => "2", "max_leave" => $_POST["q2_leave_max"], "used_leave" => $_POST["q2_leave_used"], "m1" => $_POST["q2_leave_m1"], "m2" => $_POST["q2_leave_m2"], "m3" => $_POST["q2_leave_m3"], "year" => "2016"),
        array("empl_id" => "3", "user_id" => "89", "quarter" => "3", "max_leave" => $_POST["q3_leave_max"], "used_leave" => $_POST["q3_leave_used"], "m1" => $_POST["q3_leave_m1"], "m2" => $_POST["q3_leave_m2"], "m3" => $_POST["q3_leave_m3"], "year" => "2016"),
        array("empl_id" => "4", "user_id" => "89", "quarter" => "4", "max_leave" => $_POST["q4_leave_max"], "used_leave" => $_POST["q4_leave_used"], "m1" => $_POST["q4_leave_m1"], "m2" => $_POST["q4_leave_m2"], "m3" => $_POST["q4_leave_m3"], "year" => "2016"),
    );


    if (isset($leaves_data) && !empty($leaves_data) && count($leaves_data) > 0) {

        $calc_opening_bal = 0;
        $calc_adjusted = 0;
        $calc_el_encash = 0;
        $calc_balance_c_f = 0;

        $calc_working_days = 0;
        $calc_present_days = 0;
        $calc_leave_without_pay = 0;


        $current_quarter_leaves_data = array();
        $current_quarter_list = array();
        $current_DB_KEY = NULL;
        $current_month_index_in_quarter = FALSE;
        $current_month_leave = 0;

        foreach ($static_quarter as $sq_key => $sq_value) {
            if (in_array(intval($generate_m), $sq_value["quarter_list"])) {
                $current_DB_KEY = $sq_value["DB_KEY"];
                $current_quarter_list = $sq_value["quarter_list"];
                $current_month_index_in_quarter = array_search($generate_m, $current_quarter_list);

                foreach ($leaves_data as $ld_key => $ld_value) {
                    if (intval($ld_value["quarter"]) == intval($current_DB_KEY)) {
                        $current_quarter_leaves_data = $ld_value;
                    }
                }
            }
        }

        if (isset($current_DB_KEY, $current_quarter_list, $current_quarter_leaves_data) && !empty($current_DB_KEY) && !empty($current_quarter_leaves_data)) {

            $available_leave = floatval($current_quarter_leaves_data["max_leave"]);
            $used_leave = floatval($current_quarter_leaves_data["used_leave"]);

            $m1 = floatval($current_quarter_leaves_data["m1"]);
            $m2 = floatval($current_quarter_leaves_data["m2"]);
            $m3 = floatval($current_quarter_leaves_data["m3"]);

            /*
              echo '<br/> $available_leave = ' . $available_leave;
              echo '<br/> $used_leave = ' . $used_leave;
              echo '<br/> $m1 = ' . $m1;
              echo '<br/> $m2 = ' . $m2;
              echo '<br/> $m3 = ' . $m3;
              // */


            if ($current_month_index_in_quarter == 0) {
                $current_month_leave = $m1;
                /* calculate Opening Bal */
                if ($available_leave > 0) {
                    $calc_opening_bal = $available_leave;
                }
            } else if ($current_month_index_in_quarter == 1) {
                $current_month_leave = $m2;
                /* calculate Opening Bal */
                if ($available_leave > 0) {
                    if ($available_leave > ($m1)) {
                        $calc_opening_bal = ($available_leave - ($m1));
                    }
                }
            } else if ($current_month_index_in_quarter == 2) {
                $current_month_leave = $m3;
                /* calculate Opening Bal */
                if ($available_leave > 0) {
                    if ($available_leave > ($m1 + $m2)) {
                        $calc_opening_bal = ($available_leave - ($m1 + $m2));
                    }
                }
            }

            /*
              echo '<br/> $current_month_index_in_quarter = ' . $current_month_index_in_quarter;
              echo '<br/> $calc_opening_bal = ' . $calc_opening_bal;
              echo '<br/> $current_month_leave = ' . $current_month_leave;
              // */


            /* calculate Adjusted and Leave Without Pay */

            $temp_m_used_leave = $current_month_leave;
            if ($calc_opening_bal > 0) {
                if ($temp_m_used_leave > $calc_opening_bal) {
                    $calc_leave_without_pay = floatval($temp_m_used_leave - $calc_opening_bal);
                    $calc_adjusted = $calc_opening_bal;
                } else {
                    $calc_leave_without_pay = 0;
                    $calc_adjusted = $temp_m_used_leave;
                }
            } else {
                $calc_leave_without_pay = $temp_m_used_leave;
                $calc_adjusted = 0;
            }


            /*

              echo '<br/> $calc_opening_bal = ' . $calc_opening_bal;
              echo '<br/> $calc_adjusted = ' . $calc_adjusted;
              echo '<br/> $calc_leave_without_pay = ' . $calc_leave_without_pay;
              //exit;
              // */

            $calc_el_encash = 0;
            $calc_balance_c_f = 0;
            foreach ($leaves_data as $ld_key => $ld_value) {
                if ((intval($ld_value["quarter"]) <= intval($current_DB_KEY)) || ((intval($current_DB_KEY) === 4) && (intval($generate_m) === 03 ))) {
                    if ($ld_value["used_leave"] < $ld_value["max_leave"]) {
                        $calc_balance_c_f += (floatval($ld_value["max_leave"]) - floatval($ld_value["used_leave"]));
                        if ((intval($ld_value["quarter"]) === 4) && (intval($current_DB_KEY) === 4) && (intval($generate_m) === 03 )) {
                            $calc_el_encash = $calc_balance_c_f;
                            $calc_balance_c_f = 0;
                        }
                    }
                }
            }

            /*
              echo '<br/> $calc_balance_c_f = ' . $calc_balance_c_f;
              echo '<br/> $calc_el_encash = ' . $calc_el_encash;
              //exit;
              // */

            /* calculate Working Days */
            $calc_working_days = floatval(cal_days_in_month(CAL_GREGORIAN, $generate_m, $generate_y) - (countWeekendDays($generate_start_date->getTimestamp(), $generate_end_date->getTimestamp()) + 2));

            /* calculate Present Days */
            $calc_present_days = floatval($calc_working_days) - (floatval($current_month_leave) + floatval($holiday));
        }




        $el_opening_bal = $calc_opening_bal;
        $el_adjusted = $calc_adjusted;
        $el_el_encash = $calc_el_encash;
        $el_balance_c_f = $calc_balance_c_f;

        $atte_working_days = $calc_working_days;
        $atte_present_days = $calc_present_days;
        $atte_leave_without_pay = $calc_leave_without_pay;

        $cal_basic = floatval((floatval($employee_salary) * floatval($basic)) / 100);
        $cal_conveyance = floatval($conveyance);
        $cal_medical = floatval($medical);
        $cal_special = floatval((floatval($employee_salary) * floatval($special)) / 100);
        $cal_variable = $employee_salary - ($cal_basic + $cal_conveyance + $cal_medical + $cal_special);

        $cal_perform_allow = $_POST["gross_performance_allowanc"];
        $cal_other = $_POST["gross_Other"];


        if ($atte_leave_without_pay > 0) {
            $cal_leave_ded = (floatval($employee_salary) / (floatval($atte_working_days))) * $atte_leave_without_pay;
        } else {
            $cal_leave_ded = 0;
        }
        $cal_professional_tax = $pf_tax;
        $cal_total_ded = floatval($cal_leave_ded) + floatval($cal_professional_tax);


        $ear_basic = $cal_basic;
        $ear_conveyance = $cal_conveyance;
        $ear_medical = $cal_medical;
        $ear_special = $cal_special;
        $ear_variable = $cal_variable;
        $ear_perform_allow = $cal_perform_allow;
        $ear_other = $cal_other;

        if (floatval($el_el_encash) > 0) {
            $ear_el_encash_amount = (floatval($employee_salary) / (floatval($atte_working_days))) * $el_el_encash;
        }


        $ded_leave_ded = $cal_leave_ded;
        $ded_professional_tax = $cal_professional_tax;
        $ded_total_ded = $cal_total_ded;


        $cal_total_earning = $ear_basic + $ear_conveyance + $ear_medical + $ear_special + $ear_variable + $ear_perform_allow + $ear_other + $ear_el_encash_amount;
        $cal_net_amount = ($cal_total_earning - ($cal_total_ded));

        $net_amount = $cal_net_amount;
        $total_earning = $cal_total_earning;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Salary</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Bootstrap -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="col-md-12" style="margin-top: 50px;">
            <form name="salary_form" id="salary_form" method="post" action="" class="form-horizontal">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">Employee Information</div>
                                            <div class="panel-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_code">Employee Code:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_code');
if (!isset($value) || empty($value)) {
    $value = "00001";
}
?>
                                                                <input type="text" class="form-control" id="employee_code" placeholder="Enter Employee Code" name="employee_code" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_name">Employee Name:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_name');
if (!isset($value) || empty($value)) {
    $value = "Test Employee";
}
?>
                                                                <input type="text" class="form-control" id="employee_name" placeholder="Enter Employee Name" name="employee_name" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_department">Employee Department:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_department');
if (!isset($value) || empty($value)) {
    $value = "Test Department";
}
?>
                                                                <input type="text" class="form-control" id="employee_department" placeholder="Enter Department" name="employee_department" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_designation">Employee Designation:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_designation');
if (!isset($value) || empty($value)) {
    $value = "Test Designation";
}
?>
                                                                <input type="text" class="form-control" id="employee_designation" placeholder="Enter Employee Designation" name="employee_designation" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_salary">Employee Salary:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_salary');
if (!isset($value) || empty($value)) {
    $value = "10000";
}
?>
                                                                <input type="text" class="form-control" id="employee_salary" placeholder="Employee Salary" name="employee_salary" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>


                                                    </div>    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank">Name of the Bank:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_bank');
if (!isset($value) || empty($value)) {
    $value = "Test Bank";
}
?>
                                                                <input type="text" class="form-control" id="employee_bank" placeholder="Name of the Bank" name="employee_bank" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_account_no">Bank Account No:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_bank_account_no');
if (!isset($value) || empty($value)) {
    $value = "123568790";
}
?>
                                                                <input type="text" class="form-control" id="employee_bank_account_no" placeholder="Bank Account No" name="employee_bank_account_no" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>                                                                                               
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_isfc_code">IFSC code:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_bank_isfc_code');
if (!isset($value) || empty($value)) {
    $value = "1234";
}
?>
                                                                <input type="text" class="form-control" id="employee_bank_isfc_code" placeholder="IFSC code" name="employee_bank_isfc_code" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label col-sm-3" for="employee_bank_date_of_joining">Date of Joining:</label>
                                                            <div class="col-sm-9">
<?php
$value = set_value('employee_bank_date_of_joining');
if (!isset($value) || empty($value)) {
    $value = "15-02-2015";
}
?>
                                                                <input type="text" class="form-control" id="employee_bank_date_of_joining" placeholder="Date of Joining" name="employee_bank_date_of_joining" value="<?php echo $value; ?>">
                                                            </div>
                                                        </div>
                                                    </div>    
                                                </div>
                                            </div>
                                        </div>                                
                                    </div>
                                    <div class="col-md-12">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">Generate Month Information</div>
                                            <div class="panel-body">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="employee_salary_generate_month">Salary Generate Month:</label>
                                                        <div class="col-sm-9">
                                                            <select class="form-control" id="employee_salary_generate_month" placeholder="Employee Generate Month" name="employee_salary_generate_month">
                                                                <option value="0">Employee Generate Month</option>  
                                                                <option value="1">January</option>  
                                                                <option value="2">February</option>  
                                                                <option value="3">March</option>  
                                                                <option value="4">April</option>  
                                                                <option value="5">May</option>  
                                                                <option value="6">June</option>  
                                                                <option value="7">July</option>  
                                                                <option value="8">August</option>  
                                                                <option value="9">September</option>  
                                                                <option value="10">October</option>  
                                                                <option value="11">November</option>  
                                                                <option value="12">December</option>                                                              
                                                            </select>                                                        
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="employee_salary_generate_month_holiday">Holiday:</label>
                                                        <div class="col-sm-9">
<?php
$value = set_value('employee_salary_generate_month_holiday');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                            <input type="text" class="form-control" id="employee_salary_generate_month_holiday" placeholder="Holiday" name="employee_salary_generate_month_holiday" value="<?php echo $value; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="gross_performance_allowanc">Performance Allowanc:</label>
                                                        <div class="col-sm-9">
<?php
$value = set_value('gross_performance_allowanc');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                            <div class="input-group">                                                               
                                                                <input type="text" class="form-control" id="gross_performance_allowanc" placeholder="Performance Allowanc"  name="gross_performance_allowanc" value="<?php echo $value; ?>">
                                                                <span class="input-group-addon"><b>Rs</b></span>
                                                            </div>                                                
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="control-label col-sm-3" for="gross_Other">Other:</label>
                                                        <div class="col-sm-9">
<?php
$value = set_value('gross_Other');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="gross_Other" placeholder="Other" name="gross_Other" value="<?php echo $value; ?>">
                                                                <span class="input-group-addon"><b>Rs</b></span>
                                                            </div>                                                
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>        
                            </div>    
                            <div class="col-md-4">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Basics Information</div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_basic_salary">Basic Salary:</label>
                                            <div class="col-sm-9">
<?php
$value = set_value('gross_basic_salary');
if (!isset($value) || empty($value)) {
    $value = "48";
}
?>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_basic_salary" placeholder="Basic Salary" value="48" name="gross_basic_salary" value="<?php echo $value; ?>">
                                                    <span class="input-group-addon"><b>%</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_conveyance_allowance">Conveyance Allowance:</label>
                                            <div class="col-sm-9">
<?php
$value = set_value('gross_conveyance_allowance');
if (!isset($value) || empty($value)) {
    $value = "800";
}
?>
                                                <div class="input-group">                                                    
                                                    <input type="text" class="form-control" id="gross_conveyance_allowance" placeholder="Conveyance Allowance"  name="gross_conveyance_allowance" value="<?php echo $value; ?>">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_medical_reibursement">Medical Reibursement:</label>
                                            <div class="col-sm-9">
<?php
$value = set_value('gross_medical_reibursement');
if (!isset($value) || empty($value)) {
    $value = "1250";
}
?>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_medical_reibursement" placeholder="Medical Reibursement" name="gross_medical_reibursement" value="<?php echo $value; ?>">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_special_allowance">Special Allowance:</label>
                                            <div class="col-sm-9">
<?php
$value = set_value('gross_special_allowance');
if (!isset($value) || empty($value)) {
    $value = "24";
}
?>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_special_allowance" placeholder="Special Allowance" name="gross_special_allowance" value="<?php echo $value; ?>">
                                                    <span class="input-group-addon"><b>%</b></span>
                                                </div>                                                
                                            </div>
                                        </div>                                      
                                        <div class="form-group">
                                            <label class="control-label col-sm-3" for="gross_px_tax">Professional Tax:</label>
                                            <div class="col-sm-9">
<?php
$value = set_value('gross_px_tax');
if (!isset($value) || empty($value)) {
    $value = "200";
}
?>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="gross_px_tax" placeholder="Professional Tax" name="gross_px_tax" value="<?php echo $value; ?>">
                                                    <span class="input-group-addon"><b>Rs</b></span>
                                                </div>                                                
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Leave Information</div>
                                    <div class="panel-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Quarter</th>
                                                    <th>Max leave</th>
                                                    <th>M1</th>
                                                    <th>M2</th>
                                                    <th>M3</th>
                                                    <th>Used Leave</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Q1 (April,May,June)</td>
<?php
$value = set_value('q1_leave_max');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                    <td><input type="text" class="form-control"  name="q1_leave_max" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q1_leave_m1');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q1_leave_m1" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q1_leave_m2');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q1_leave_m2" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q1_leave_m3');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q1_leave_m3" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q1_leave_used');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q1_leave_used" value="<?php echo $value; ?>"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q2 (July,August,September)</td>
<?php
$value = set_value('q2_leave_max');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                    <td><input type="text" class="form-control"  name="q2_leave_max" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q2_leave_m1');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"   name="q2_leave_m1" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q2_leave_m2');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q2_leave_m2" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q2_leave_m3');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"   name="q2_leave_m3" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q2_leave_used');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q2_leave_used" value="<?php echo $value; ?>"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q3 (October,November,December)</td>
<?php
$value = set_value('q3_leave_max');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                    <td><input type="text" class="form-control"   name="q3_leave_max" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q3_leave_m1');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q3_leave_m1" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q3_leave_m2');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q3_leave_m2" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q3_leave_m3');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q3_leave_m3" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q3_leave_used');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q3_leave_used" value="<?php echo $value; ?>"></td>
                                                </tr> 
                                                <tr>
                                                    <td>Q4 (January,February,March)</td>
<?php
$value = set_value('q4_leave_max');
if (!isset($value) || empty($value)) {
    $value = "0";
}
?>
                                                    <td><input type="text" class="form-control"  name="q4_leave_max" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q4_leave_m1');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q4_leave_m1" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q4_leave_m2');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q4_leave_m2" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q4_leave_m3');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q4_leave_m3" value="<?php echo $value; ?>"></td>
                                                    <?php
                                                    $value = set_value('q4_leave_used');
                                                    if (!isset($value) || empty($value)) {
                                                        $value = "0";
                                                    }
                                                    ?>
                                                    <td><input type="text" class="form-control"  name="q4_leave_used" value="<?php echo $value; ?>"></td>
                                                </tr> 
                                            </tbody>
                                        </table>
                                    </div>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <input type="submit" class="btn btn-primary" name="" id="" value="Submit" > 
                    </div>   
                </div>
        </div>

        <div class="col-md-12" style="margin-top: 50px; max-width: 70%;margin-left:15%;">            

            <div class="header" style="border:2px solid #000; padding:5px 0px;; width:100%;box-sizing: border-box;border-bottom: none;">
                <div class="logo" style="width:35%; float:left;">
                    <img src="<?php echo base_url() . "assets/images/logo.png"; ?>"/>
                </div>
                <div class="address" style="width:60%; margin-left:40%; ">
                    <b>Innvonix Technologies LLP,</b></br>
                    210 Atlantis Enclave,Opp Maruti Row House,Subhash Chowk,</br>
                    Memnagar, Ahmedabad-380052</br>
                    Website:www.innvonix.com |E-mail: info@innvonix.com 
                </div>
            </div>
            <div class="table_heading" style="text-align:center; border:2px solid #000;border-bottom-color:#fff;"><h2>Salary Slip For The Month Of <?php echo $generate_start_date->format("F") . "-" . $generate_start_date->format("Y"); ?></h2></div>

            <table border="2" style="width:100%;  border-collapse: collapse;">

                <tr style=" width:100%; border:2px solid #000; height:30px; ">
                    <td style="font-weight:700;">Employee Code:</td>
                    <td><?php echo $employee_code; ?></td>
                    <td style="font-weight:700;">Name of the Bank:</td>
                    <td><?php echo $employee_bank; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td style="font-weight:700;">Employee Name:</td>
                    <td><?php echo $employee_name; ?></td>
                    <td style="font-weight:700;">Bank Account No:</td>
                    <td><?php echo $employee_bank_account_no; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td style="font-weight:700;">Department:</td>
                    <td><?php echo $employee_department; ?></td>
                    <td style="font-weight:700;">IFSC code:</td>
                    <td><?php echo $employee_bank_isfc_code; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td style="font-weight:700;">Designation:</td>
                    <td><?php echo $employee_designation; ?></td>
                    <td style="font-weight:700;">Date of Joining:</td>
                    <td><?php echo $employee_bank_date_of_joining; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td style="font-weight:700;">Status:</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td colspan="2" style="font-weight:700;">EL Details</td>
                    <td style="font-weight:700;">Attendence Details</td>
                    <td style="font-weight:700;">Days</td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Opening Bal.</td>
                    <td><?php echo $el_opening_bal; ?></td>
                    <td>Working Days</td>
                    <td><?php echo $atte_working_days; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Adjusted</td>
                    <td><?php echo $el_adjusted; ?></td>
                    <td>Present Days</td>
                    <td><?php echo $atte_present_days; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td>EL Encash</td>
                    <td><?php echo $el_el_encash; ?> </td>
                    <td>Leave Without Pay</td>
                    <td><?php echo $atte_leave_without_pay; ?></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Balance C/F</td>
                    <td><?php echo $el_balance_c_f; ?></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td colspan="4">&nbsp;</td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td style="font-weight:700;">Earnings </td>
                    <td style="font-weight:700;">CTC Amount</td>
                    <td style="font-weight:700;">Deduction</td>
                    <td style="font-weight:700;">Amount</td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td>Basic Salary</td>
                    <td> <?php echo $ear_basic; ?> </td>
                    <td>Leave Deduction</td>
                    <td> <?php echo $ded_leave_ded; ?> </td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td>Conveyance Allowance</td>
                    <td> <?php echo $ear_conveyance; ?> </td>
                    <td>Professional Tax</td>
                    <td> <?php echo $ded_professional_tax; ?> </td>
                </tr>

                <tr style="width:100%; border:2px solid #000;  height:28px; ">
                    <td>Medical Reibursement</td>
                    <td> <?php echo $ear_medical; ?> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Special Allowance</td>
                    <td> <?php echo $ear_special; ?> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Variable</td>
                    <td> <?php echo $ear_variable; ?> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Performance Allowanc</td>
                    <td> <?php echo $ear_perform_allow; ?> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Other</td>
                    <td> <?php echo $ear_other; ?> </td>
                    <td></td>
                    <td></td>
                </tr>

                <tr style="width:100%; border:1px solid #000; height:28px; ">
                    <td>EL Encash Amount</td>
                    <td> <?php echo $ear_el_encash_amount; ?> </td>
                    <td>Total Deduction</td>
                    <td> <?php echo $ded_total_ded; ?> </td>
                </tr>

                <tr style="width:100%; border:2px solid #000; height:28px; ">
                    <td>Total Earnings:</td>
                    <td> <?php echo $total_earning; ?> </td>
                    <td>Net Amount:</td>
                    <td> <?php echo $net_amount; ?> </td>
                </tr>
            </table>
            <div class="footer" style="text-align:center; padding:30px 0px; border:2px solid #000; border-top:none;">
                This Salary slip is auto genearated by computer which does not require signature
            </div>
        </div>


        <!-- jQuery -->
        <script src="<?php echo base_url() . "assets/vendors/"; ?>jquery/dist/jquery.min.js"></script>
        <!-- Bootstrap -->
        <script src="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
