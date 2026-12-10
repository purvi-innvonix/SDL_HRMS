<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;

$is_admin = $this->auth->is_admin();
$is_update = FALSE;

$get_generated_salary_detail = array();

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	if (isset($output_data["get_generated_salary_detail"]) && !empty($output_data["get_generated_salary_detail"])) {
        $update_data = $output_data["get_generated_salary_detail"];
		$is_update = TRUE;
	}
	$url_m = (isset($_GET['month'])) ? $_GET['month'] : "";
	$url_y = (isset($_GET['year'])) ? $_GET['year'] : "";
	$url_s = (isset($_GET['status'])) ? $_GET['status'] : '';

	$back_link = base_url() . "salary/create/?month=" . $url_m . "&year=" . $url_y . "&status=created";
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<style type="text/css" media="screen">
 .new_deduct:after {
    position: absolute;
    content: "=";
    right: -10px;
    top: 3px;
    font-size: 20px;
}
.new_deduct:before {
    position: absolute;
    content: "+";
    left: -10px;
    top: 3px;
    font-size: 20px;
}
</style>
<div class="row">
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h3>Basic Information</h3>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_month_year_title">Salary Slip For <span
                                        class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('salm_month_year_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_month_year_title'] : NULL);
}
?>
                                    <input type="text" id="salm_month_year_title" name="salm_month_year_title"
                                           required="required"
                                           class="form-control col-md-7 col-xs-12"
                                           value="<?php echo $field_value; ?>" data-parsley-required-message="Please enter salary slip for"/>
                                           <?php echo form_error('salm_month_year_title'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_employee_code">Employee
                                    Code <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_code');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_code'] : NULL);
}
?>
                                    <input type="text" id="salm_employee_code" name="salm_employee_code"
                                           required="required"
                                           class="form-control col-md-7 col-xs-12"
                                           value="<?php echo $field_value; ?>" data-parsley-required-message="Please enter employee code"/>
                                           <?php echo form_error('salm_employee_code'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_employee_name">Employee
                                    Name <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_name" name="salm_employee_name"
                                           required="required" data-parsley-required-message="Please enter employee name" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_name'); ?>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_department">Department <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_department" name="salm_employee_department"
                                           required="required" data-parsley-required-message="Please enter department"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_department');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_department'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_department'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_designation">Designation <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_designation"
                                           name="salm_employee_designation" required="required" data-parsley-required-message="Please enter designation"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_designation');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_designation'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_designation'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_employee_status">Status
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_status" name="salm_employee_status"
                                           required="required" data-parsley-required-message="Please enter status"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_status');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_status'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_status'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_employee_bank">Name of the Bank</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_bank" name="salm_employee_bank"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_bank');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_bank'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_bank'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_bank_account_no">Bank Account No</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_bank_account_no"
                                           name="salm_employee_bank_account_no"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_bank_account_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_bank_account_no'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_bank_account_no'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_bank_isfc_code">IFSC Code</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_bank_isfc_code"
                                           name="salm_employee_bank_isfc_code"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_bank_isfc_code');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_bank_isfc_code'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_bank_isfc_code'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_pan_no">EIN No <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_pan_no"
                                           name="salm_employee_pan_no" required=""
                                           data-parsley-required-message="Please enter EIN no"
                                           class="form-control col-md-7 col-xs-12 " <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_pan_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_pan_no'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_pan_no'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_employee_date_of_joining">Date of Joining <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_employee_date_of_joining"
                                           name="salm_employee_date_of_joining" required="required"
                                           data-parsley-required-message="Please enter date of joining"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_employee_date_of_joining');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_employee_date_of_joining'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_employee_date_of_joining'); ?>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h3>EL Details</h3>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_el_opening_bal">Opening
                                    Bal. <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_el_opening_bal" required="required" data-parsley-required-message="Please enter opening balance" name="salm_el_opening_bal"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_el_opening_bal');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_el_opening_bal'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_el_opening_bal'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_el_adjusted">Adjusted
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_el_adjusted" required="required" data-parsley-required-message="Please enter adjusted" name="salm_el_adjusted"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_el_adjusted');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_el_adjusted'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_el_adjusted'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_el_encash">EL
                                    Encash <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_el_encash" required="required" data-parsley-required-message="Please enter EL encash" name="salm_el_encash"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_el_encash');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_el_encash'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_el_encash'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_el_balance_c_f">Balance
                                    C/F <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_el_balance_c_f" required="required" data-parsley-required-message="Please enter balance C/F" name="salm_el_balance_c_f"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_el_balance_c_f');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_el_balance_c_f'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_el_balance_c_f'); ?>
                                </div>
                            </div>

                            <!--sick balance display-->
                            <div class="form-group sick-bal-display">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_sick_availed_month">Sick Availed in a Month <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                  <input type="text" id="salm_sick_availed_month" required="required" data-parsley-required-message="Please enter sick availed in a month" name="salm_sick_availed_month"
                                           class="form-control col-md-7 col-xs-12" <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('salm_sick_availed_month');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                              $field_value = $temp_value;
                                            } else {
                                              $field_value = ($is_update ? $update_data['salm_sick_availed_month'] : NULL);
                                            }
                                            ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_sick_availed_month'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                              <?php
                              $field_value = NULL;
                              $temp_value = set_value('salm_sick_opening_bal');
                              if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                              } else {
                                $field_value = ($is_update ? $update_data['salm_sick_opening_bal'] : NULL);
                              }
                              ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_sick_opening_bal">Sick Opening Balance:<p class="sick-opening-lbl"><?php echo $field_value; ?></p> </label>

                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                  <label  for="salm_sick_availed">Total Sick Availed <span class="required">*</span></label>
                                  <input type="text" id="salm_sick_availed" required="required" data-parsley-required-message="Please enter sick availed" name="salm_sick_availed"
                                           class="form-control col-md-7 col-xs-12" <?php
                                  $field_value = NULL;
                                  $temp_value = set_value('salm_sick_availed');
                                  if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                  } else {
                                    $field_value = ($is_update ? $update_data['salm_sick_availed'] : NULL);
                                  }
                                  ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_sick_availed'); ?>
                              </div> 

                              <div class="control-label col-md-1 col-sm-1 col-xs-1"><label><i class="icon-plus3 sick-bal-plus"></i></label></div>  
                                
                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                <label for="salm_sick_balance">Sick Balanced <span class="required">*</span></label>
                                <input type="text" id="salm_sick_balance" required="required" data-parsley-required-message="Please enter sick balance" name="salm_sick_balance"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_sick_balance');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                            $field_value = $temp_value;
                                          } else {
                                            $field_value = ($is_update ? $update_data['salm_sick_balance'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_sick_balance'); ?>
                              </div>  
                            </div>
                            <!-- End sick balance display code -->

                            <!-- Birthday Leave balance display -->
                            <div class="form-group birth-bal-display">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_birth_availed_month">B'day Availed in a Month <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                  <input type="text" id="salm_birth_availed_month" required="required" data-parsley-required-message="Please enter birth availed in a month" name="salm_birth_availed_month"
                                           class="form-control col-md-7 col-xs-12" <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('salm_birth_availed_month');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                              $field_value = $temp_value;
                                            } else {
                                              $field_value = ($is_update ? $update_data['salm_birth_availed_month'] : NULL);
                                            }
                                            ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_birth_availed_month'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                              <?php
                              $field_value = NULL;
                              $temp_value = set_value('salm_birth_opening_bal');
                              if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                              } else {
                                $field_value = ($is_update ? $update_data['salm_birth_opening_bal'] : NULL);
                              }
                              ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_birth_opening_bal">B'day Opening Balance:<p class="birth-opening-lbl"><?php echo $field_value; ?></p> </label>

                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                  <label for="salm_birth_availed">Total B'day Availed <span class="required">*</span></label>
                                  <input type="text" id="salm_birth_availed" required="required" data-parsley-required-message="Please enter birth availed" name="salm_birth_availed"
                                           class="form-control col-md-7 col-xs-12" <?php
                                  $field_value = NULL;
                                  $temp_value = set_value('salm_birth_availed');
                                  if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                  } else {
                                    $field_value = ($is_update ? $update_data['salm_birth_availed'] : NULL);
                                  }
                                  ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_birth_availed'); ?>
                              </div> 

                              <div class="control-label col-md-1 col-sm-1 col-xs-1"><label><i class="icon-plus3 birth-bal-plus"></i></label></div>  
                                
                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                <label for="salm_birth_balance">B'day Balanced <span class="required">*</span></label>
                                <input type="text" id="salm_birth_balance" required="required" data-parsley-required-message="Please enter birth balance" name="salm_birth_balance"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_birth_balance');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                            $field_value = $temp_value;
                                          } else {
                                            $field_value = ($is_update ? $update_data['salm_birth_balance'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_birth_balance'); ?>
                              </div>  
                            </div>
                            <!-- End Birthday Leave balance div -->

                            <!-- Anniversary Leave balance display -->
                            <div class="form-group anni-bal-display">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_anni_availed_month">Anni Availed in a Month <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                  <input type="text" id="salm_anni_availed_month" required="required" data-parsley-required-message="Please enter anni availed in a month" name="salm_anni_availed_month"
                                           class="form-control col-md-7 col-xs-12" <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('salm_anni_availed_month');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                              $field_value = $temp_value;
                                            } else {
                                              $field_value = ($is_update ? $update_data['salm_anni_availed_month'] : NULL);
                                            }
                                            ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_anni_availed_month'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                              <?php
                              $field_value = NULL;
                              $temp_value = set_value('salm_anni_opening_bal');
                              if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                              } else {
                                $field_value = ($is_update ? $update_data['salm_anni_opening_bal'] : NULL);
                              }
                              ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_anni_opening_bal">Anni Opening Balance:<p class="anni-opening-lbl"><?php echo $field_value; ?></p> </label>

                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                  <label for="salm_anni_availed">Total Anni Availed <span class="required">*</span></label>
                                  <input type="text" id="salm_anni_availed" required="required" data-parsley-required-message="Please enter anni availed" name="salm_anni_availed"
                                           class="form-control col-md-7 col-xs-12" <?php
                                  $field_value = NULL;
                                  $temp_value = set_value('salm_anni_availed');
                                  if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                  } else {
                                    $field_value = ($is_update ? $update_data['salm_anni_availed'] : NULL);
                                  }
                                  ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_anni_availed'); ?>
                              </div> 

                              <div class="control-label col-md-1 col-sm-1 col-xs-1"><label><i class="icon-plus3 anni-bal-plus"></i></label></div>  
                                
                              <div class="control-label col-md-4 col-sm-4 col-xs-12">
                                <label for="salm_anni_balance">Anni Balanced <span class="required">*</span></label>
                                <input type="text" id="salm_anni_balance" required="required" data-parsley-required-message="Please enter birth balance" name="salm_anni_balance"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_anni_balance');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                            $field_value = $temp_value;
                                          } else {
                                            $field_value = ($is_update ? $update_data['salm_anni_balance'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_anni_balance'); ?>
                              </div>  
                            </div>
                            <!-- End Anniversary Leave balance div -->

                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h3>Attendance Details</h3>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_atte_working_days">Working Days <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_atte_working_days" required="required" data-parsley-required-message="Please enter working days" name="salm_atte_working_days"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_atte_working_days');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_atte_working_days'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_atte_working_days'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_atte_present_days">Present Days <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_atte_present_days" required="required" data-parsley-required-message="Please enter present days" name="salm_atte_present_days"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_atte_present_days');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_atte_present_days'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_atte_present_days'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_atte_leave_without_pay">Leave Without Pay <span
                                        class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_atte_leave_without_pay" required="required" data-parsley-required-message="Please enter leave without pay"
                                           name="salm_atte_leave_without_pay"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_atte_leave_without_pay');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_atte_leave_without_pay'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_atte_leave_without_pay'); ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h3>Earnings</h3>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_basic">Basic
                                    Salary <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_basic" required="required" data-parsley-required-message="Please enter basic salary" name="salm_ear_basic"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_basic');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_basic'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_basic'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                              <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_hra">HRA</label>
                              <div class="col-md-9 col-sm-9 col-xs-12">
                                  <input type="text" id="salm_ear_hra" name="salm_ear_hra"
                                         class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_ear_hra');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                            $field_value = $temp_value;
                                          } else {
                                            $field_value = ($is_update ? $update_data['salm_ear_hra'] : NULL);
                                          }
                                          ?>
                                         value="<?php echo $field_value; ?>"
                                         />
                                         <?php echo form_error('salm_ear_hra'); ?>
                              </div>
                            </div>
                            <div class="form-group">
                              <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_lta">LTA</label>
                              <div class="col-md-9 col-sm-9 col-xs-12">
                                  <input type="text" id="salm_ear_lta" name="salm_ear_lta"
                                         class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_ear_lta');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                            $field_value = $temp_value;
                                          } else {
                                            $field_value = ($is_update ? $update_data['salm_ear_lta'] : NULL);
                                          }
                                          ?>
                                         value="<?php echo $field_value; ?>"
                                         />
                                         <?php echo form_error('salm_ear_lta'); ?>
                              </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_conveyance">Conveyance
                                    Allowance </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_conveyance" name="salm_ear_conveyance"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_ear_conveyance');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($is_update ? $update_data['salm_ear_conveyance'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_conveyance'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_medical">Medical
                                    Reimbursement </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_medical" name="salm_ear_medical"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_medical');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_medical'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_medical'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_special">Special
                                    Allowance </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_special" name="salm_ear_special"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_special');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_special'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_special'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ear_perform_allow">Performance Allowance </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_perform_allow" name="salm_ear_perform_allow"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_ear_perform_allow');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($is_update ? $update_data['salm_ear_perform_allow'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_perform_allow'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ear_perform_bonus">Performance Bonus </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_perform_bonus" name="salm_ear_perform_bonus"
                                           class="form-control col-md-7 col-xs-12" <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('salm_ear_perform_bonus');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($is_update ? $update_data['salm_ear_perform_bonus'] : NULL);
                                          }
                                          ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_perform_bonus'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ear_deduction_credit">Variable </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_deduction_credit" name="salm_ear_deduction_credit"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_deduction_credit');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_deduction_credit'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_deduction_credit'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ear_other">Other </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_other" name="salm_ear_other"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_other');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_other'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_other'); ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h3>Deduction</h3>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ded_provident_fund">
                                    401(k) Deduction </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_provident_fund" name="salm_ded_provident_fund"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ded_provident_fund');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ded_provident_fund'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_provident_fund'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ded_leave_ded">
                                    Leave Deduction </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_leave_ded" name="salm_ded_leave_ded"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ded_leave_ded');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ded_leave_ded'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_leave_ded'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ded_professional_tax">State Income Tax </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_professional_tax"
                                           name="salm_ded_professional_tax"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ded_professional_tax');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ded_professional_tax'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_professional_tax'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ded_employer_esic">Employer Health Insurance </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_employer_esic"
                                           name="salm_ded_employer_esic"
                                           class="form-control col-md-7 col-xs-12" 
                                  <?php
                                  $field_value = NULL;
                                  $temp_value = set_value('salm_ded_employer_esic');
                                  if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                  } else {
                                    $field_value = ($is_update ? $update_data['salm_ded_employer_esic'] : NULL);
                                  }
                                  ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_employer_esic'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ded_employee_esic">Employee Health Insurance</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_employee_esic"
                                           name="salm_ded_employee_esic"
                                           class="form-control col-md-7 col-xs-12" 
                                  <?php
                                  $field_value = NULL;
                                  $temp_value = set_value('salm_ded_employee_esic');
                                  if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                  } else {
                                    $field_value = ($is_update ? $update_data['salm_ded_employee_esic'] : NULL);
                                  }
                                  ?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_employee_esic'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ded_deduction_policy_amount">Deduction </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <?php
$field_value = NULL;
$temp_value = set_value('salm_ded_deduction_policy_amount');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ded_deduction_policy_amount'] + $update_data['salm_late_join_deduction'] : NULL);
}
?>
                                    <input type="hidden" id="salm_ded_deduction_policy_amount"
                                           name="salm_ded_deduction_policy_amount"
                                           class="form-control col-md-7 col-xs-12"
                                           value="<?php echo $field_value; ?>"
                                           />
                                    <div class="row">
                                      <div class="col-md-4 col-sm-4 col-xs-12 text-center pt-10"><?php echo $field_value; ?></div>
                                      <div class="col-md-4 col-sm-4 col-xs-12 new_deduct">
                                        <input type="text" id="temp_salm_ded_deduction_policy_amount"
                                             name="temp_salm_ded_deduction_policy_amount" class="form-control col-md-5 col-xs-12"
                                             value="0"/>
                                      </div>
                                      <div class="col-md-4 col-sm-4 col-xs-12 text-center pt-10 new_deduction"></div>
                                    </div>
                                    <?php echo form_error('salm_ded_deduction_policy_amount'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ded_deduction_rate">Deduction Rate(%) </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_deduction_rate"
                                           name="salm_ded_deduction_rate"
                                           class="form-control col-md-7 col-xs-12"
                                            <?php
                                                $field_value = NULL;
                                                $temp_value = set_value('salm_ded_deduction_rate');
                                                if (isset($temp_value) && !empty($temp_value)) {
                                                    $field_value = $temp_value;
                                                } else {
                                                    $field_value = ($is_update ? $update_data['salm_ded_deduction_rate'] : NULL);
                                                }
                                                ?>
                                            value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_deduction_rate'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_total_tds_ded">Income Tax </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_total_tds_ded"
                                           name="salm_total_tds_ded"
                                           class="form-control col-md-7 col-xs-12"
                                            <?php
                                                $field_value = NULL;
                                                $temp_value = set_value('salm_total_tds_ded');
                                                if (isset($temp_value) && !empty($temp_value)) {
                                                    $field_value = $temp_value;
                                                } else {
                                                    $field_value = ($is_update ? $update_data['salm_total_tds_ded'] : NULL);
                                                }
                                                ?>
                                            value="<?php echo $field_value; ?>" readonly
                                           />
                                           <small class="help-block">Note: You can change the Income Tax value from the TDS Generation Module only.</small>
                                           <?php echo form_error('salm_total_tds_ded'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_ear_el_encash_amount">EL Encash Amount </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ear_el_encash_amount"
                                           name="salm_ear_el_encash_amount"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ear_el_encash_amount');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ear_el_encash_amount'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ear_el_encash_amount'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="salm_total_earning"><b>Total Earnings</b> </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_total_earning" name="salm_total_earning"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_total_earning');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_total_earning'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_total_earning'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_total_credited_amount">Year to Date Credited Amount </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_total_credited_amount" name="salm_total_credited_amount"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_total_credited_amount');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_total_credited_amount'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_total_credited_amount'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_ded_total_ded">Total
                                    Deduction </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_ded_total_ded" name="salm_ded_total_ded"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_ded_total_ded');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_ded_total_ded'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_ded_total_ded'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="salm_net_amount">Net
                                    Amount </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="salm_net_amount" name="salm_net_amount"
                                           class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('salm_net_amount');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['salm_net_amount'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('salm_net_amount'); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                      <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                      <a href="<?php echo $back_link; ?>" class="btn btn-danger">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script type="text/javascript">
$(document).ready(function () {
  $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
    var ok = $('.parsley-error').length === 0;
    $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
  });

  var salm_ded_deduction_policy_amount = $("#salm_ded_deduction_policy_amount").val();
  var salm_ded_total_ded = $("#salm_ded_total_ded").val();
  var salm_net_amount = $("#salm_net_amount").val();
  var salm_total_credited_amount = $("#salm_total_credited_amount").val();

  $(document).on('blur','#temp_salm_ded_deduction_policy_amount',function(){
    var new_deduction = $(this).val();
    if(new_deduction != ''){
      $('.new_deduction').html((parseFloat(salm_ded_deduction_policy_amount)+parseFloat(new_deduction)));
      $("#salm_ded_total_ded").val((parseFloat(salm_ded_total_ded)+parseFloat(new_deduction)));
      $("#salm_net_amount").val((parseFloat(salm_net_amount)-parseFloat(new_deduction)));
      $("#salm_total_credited_amount").val((parseFloat(salm_total_credited_amount)-parseFloat(new_deduction)));
    }
  });
});
</script>
