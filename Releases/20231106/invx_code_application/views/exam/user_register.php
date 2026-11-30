<?php
//$cand_applied_for_list = $output_data['cand_applied_for_list'];
//echo "<pre>"; print_r($cand_applied_for_list);
//echo "<pre>";print_r($output_data);exit;
//echo "<pre>";print_r($output_data['candidate_educationInfo']);exit;
//echo "<pre>";print_r($output_data['candidate_experienceInfo']);exit;
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Register | Innvonix Tech Solutions</title>

        <!-- Bootstrap -->
        <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">

        <!--        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">                -->
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/CodeSeven-toastr/css/toastr.min.css" rel="stylesheet">
        <!-- iCheck -->
        <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
        <!-- Custom Theme Style -->
        <link href="<?php echo base_url(); ?>assets/css/quiz.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/css/datepicker/bootstrap-datetimepicker.min.css" rel="stylesheet">
        <style type="text/css">
                .nav-md .container.body .right_col{margin-left: 0 !important;}
                .main_container .top_nav{margin-left: 0 !important;}
                .nav_menu1{height: 55px; background: rgb(0, 0, 0) none repeat scroll 0% 0%;}
                .nav_menu1 .title1{color: #fff; line-height: 55px; font-size: larger;}
                .nav_menu1 li{ border-right: 1px solid #fff;padding-right: 10px; }
                .nav_menu1 li.last{border:none;}
                li.active{background: #169F85;}
                .navbar-nav li:hover{
                    background: #000 !important;
                }
                .bootstrap-datetimepicker-widget{
                    position: absolute;
                }
                .capital-letters{text-transform: uppercase;}
                textarea{resize: none;}
                #loading{
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    width: 100%;
                    height: 100%;
                    z-index: 1;
                    background: url(' <?php echo base_url() . 'assets/images/loading.gif'; ?>') 50% 50% no-repeat #f1f1f1;
                    background-size: 40px;
                    opacity: 0.5;
                }
        </style>
    </head>

    <body class="nav-md">
        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
            var base_url_cnt = "<?php echo base_url(); ?>admin/";
            var is_admin = false;
            var current_user = false;
        </script>
        <script type="text/javascript">
            is_admin = true;
        </script>
        <div class="container body registration">
            <div id="loading" style="display: none;"> </div>
            <div class="main_container">
               <div class="top_nav result">
                    <div class="nav_menu col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3>
                        Online Examination
                        </h3>
                    </div>
                </div>
                <div class="top_nav result">
                    <div class="nav_menu_title">
                        <nav class="" role="navigation">
                            <h4>Applicant Registration Form</h4>
                        </nav>
                    </div>
                </div>
                <!-- /top navigation -->
                <!-- page content -->
                <div class="right_col" role="main">
                    <br>
                    <div class="">
                        <div></div>
                        <div id="ajax_response"></div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
                                <form class="form-horizontal" role="form" method="post" autocomplete="off" action="<?php echo base_url() . 'exam/getTest'; ?>" id="basic_detail_part_1_form" onsubmit="return validate(this);" style="margin-top: 5px">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="firstName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label" >First Name<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <?php  
                                                        if (isset($output_data['candidate_info']->cand_first_name) && !empty($output_data['candidate_info']->cand_first_name)) {
                                                            $field_value = $output_data['candidate_info']->cand_first_name;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                        ?>
                                                        <input type="text" name="firstName" class="form-control" id="firstName" placeholder="First Name" value="<?php echo $field_value; ?>" onkeypress="return isChar(event)" maxlength="25" autocomplete="off">
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_middle_name) && !empty($output_data['candidate_info']->cand_middle_name)) {
                                                            $field_value = $output_data['candidate_info']->cand_middle_name;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="middleName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Middle Name</label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="text" name="middleName" class="form-control" id="middleName" placeholder="Middle Name" value="<?php echo $field_value; ?>" onkeypress="return isChar(event)" maxlength="25" autocomplete="off">
                                                    </div>
                                                </div>

                                                     <?php  
                                                        if (isset($output_data['candidate_info']->cand_last_name) && !empty($output_data['candidate_info']->cand_last_name)) {
                                                            $field_value = $output_data['candidate_info']->cand_last_name;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="lastName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Last Name<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Last Name" value="<?php echo $field_value; ?>" onkeypress="return isChar(event)" maxlength="25" autocomplete="off">
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_email) && !empty($output_data['candidate_info']->cand_email)) {
                                                            $field_value = $output_data['candidate_info']->cand_email;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="email" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Email<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="text" name="email" class="form-control" id="email" placeholder="Email" value="<?php echo $field_value; ?>" >
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_contact_no_1) && !empty($output_data['candidate_info']->cand_contact_no_1)) {
                                                            $field_value = $output_data['candidate_info']->cand_contact_no_1;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="contactno" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Contact No<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="number" name="contactno" class="form-control" id="contactno" placeholder="Contact No" value="<?php echo $field_value; ?>" onkeypress="return isNumber(event)">
                                                        <div id="wrong_cont" style="color:red;display: none;">Phone No Not valid.</div>
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_contact_no_2) && !empty($output_data['candidate_info']->cand_contact_no_2)) {
                                                            $field_value = $output_data['candidate_info']->cand_contact_no_2;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="alternateno" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Alternate No</label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="number" name="alternateno" class="form-control" value="<?php echo $field_value; ?>" id="alternateno" placeholder="Alternate No" >
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_address) && !empty($output_data['candidate_info']->cand_address)) {
                                                            $field_value = $output_data['candidate_info']->cand_address;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="address" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Present Address<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <textarea name="address" class="form-control" id="address" placeholder="Present Address"><?php echo $field_value; ?></textarea>
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_per_address) && !empty($output_data['candidate_info']->cand_per_address)) {
                                                            $field_value = $output_data['candidate_info']->cand_per_address;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="permanentAddress" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Permanent Address<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <textarea name="permanentAddress" class="form-control" id="permanentAddress" placeholder="Permanent Address"><?php echo $field_value; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-4 col-lg-4 col-md-4 col-xs-8 control-label">Same as Present Address</label>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <label class="switch">
                                                            <input type="checkbox" name="same_address" id="same_address" value="1">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_marital_status) && !empty($output_data['candidate_info']->cand_marital_status)) {
                                                            $field_value = $output_data['candidate_info']->cand_marital_status;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="mstatus" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Marital Status<span class="required">*</span></label>
                                                    <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 padding-t-10" >
                                                        <label class="label-regular"><input type="radio"  name="mstatus" value="Single" <?=(strtoupper($field_value)==strtoupper('Single') ? 'checked="checked"' : '')?>  checked="checked"><span> Single</span></label>
                                                    </div>
                                                   <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 padding-t-10">
                                                        <label class="label-regular"><input type="radio" name="mstatus" <?=(strtoupper($field_value)==strtoupper('Married') ? 'checked="checked"' : '')?> value="Married"><span> Married</span></label>
                                                       <!-- <input type="text" name="mstatus" id="mstatus" class="form-control" placeholder="Marital Status" value="" onkeypress="return isChar(event)"> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                        <label class="control-label col-sm-4 col-lg-4 col-md-4 col-xs-6" for="cand_level">Profession<span class="required">*</span></label>
                                                        <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">

                                                            <select class="form-control" data-placeholder="Level" name="cand_level" id="cand_level" value="">
                                                            <!-- <option disabled="true" selected>Select Profession</option> -->
                                                            <?php
$designation_list = $this->config->item("app_settings_5");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
    $user_group = $output_data['candidate_info']->cand_level;
    if (!isset($user_group) || empty($user_group)) {
        $user_group = ($is_update ? $output_data['candidate_info']->cand_level : NULL);
    }
    if (!(isset($user_group) && !empty($user_group))) {
        echo "<option value='' selected='selected' disabled='disabled'>Select Profession</option>";
    }

	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                                            </select>

                                                        </div>
                                                </div>

                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_exp_year)) {
                                                            $field_value = $output_data['candidate_info']->cand_exp_year;
                                                        } else {
                                                            $field_value =  NULL;
                                                        } 
                                                    ?>
                                                <div class="form-group">
                                                    <label for="exp_year" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Total Experience<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                <select class="form-control" name="exp_year" id="exp_year" value="">
                                                                    <option value="" <?php if($field_value == NULL) echo "selected='selected'" ?>  disabled="disabled">Year</option>
                                                                    <option value="0" <?php if ( isset($field_value) && $field_value == 0 ) echo 'selected'; ?> >0 Year</option>
                                                                    <option value="1" <?php if ( isset($field_value) && $field_value == 1 ) echo 'selected'; ?> >1 Year</option>
                                                                    <option value="2" <?php if ( isset($field_value) && $field_value == 2 ) echo 'selected'; ?> >2 Year</option>
                                                                    <option value="3" <?php if ( isset($field_value) && $field_value == 3 ) echo 'selected'; ?> >3 Year</option>
                                                                    <option value="4" <?php if ( isset($field_value) && $field_value == 4 ) echo 'selected'; ?> >4 Year</option>
                                                                    <option value="5" <?php if ( isset($field_value) && $field_value == 5 ) echo 'selected'; ?> >5 Year</option>
                                                                    <option value="6" <?php if ( isset($field_value) && $field_value == 6 ) echo 'selected'; ?> >6 Year</option>
                                                                    <option value="7" <?php if ( isset($field_value) && $field_value == 7 ) echo 'selected'; ?>  >7 Year</option>
                                                                    <option value="8" <?php if ( isset($field_value) && $field_value == 8 ) echo 'selected'; ?> >8 Year</option>
                                                                    <option value="9" <?php if ( isset($field_value) && $field_value == 9 ) echo 'selected'; ?> >9 Year</option>
                                                                    <option value="10" <?php if ( isset($field_value) && $field_value == 10 ) echo 'selected'; ?> >10 Year</option>
                                                                    <option value="11" <?php if ( isset($field_value) && $field_value == 11 ) echo 'selected'; ?> >11 Year</option>
                                                                    <option value="12" <?php if ( isset($field_value) && $field_value == 12 ) echo 'selected'; ?> >12 Year</option>
                                                                    <option value="13" <?php if ( isset($field_value) && $field_value == 13 ) echo 'selected'; ?> >13 Year</option>
                                                                    <option value="14" <?php if ( isset($field_value) && $field_value == 14 ) echo 'selected'; ?> >14 Year</option>
                                                                    <option value="15" <?php if ( isset($field_value) && $field_value == 15 ) echo 'selected'; ?> >15 Year</option>
                                                                    <option value="16" <?php if ( isset($field_value) && $field_value == 16 ) echo 'selected'; ?> >16 Year</option>
                                                                    <option value="17" <?php if ( isset($field_value) && $field_value == 17 ) echo 'selected'; ?> >17 Year</option>
                                                                    <option value="18" <?php if ( isset($field_value) && $field_value == 18 ) echo 'selected'; ?> >18 Year</option>
                                                                    <option value="19" <?php if ( isset($field_value) && $field_value == 19 ) echo 'selected'; ?> >19 Year</option>
                                                                    <option value="20" <?php if ( isset($field_value) && $field_value == 20 ) echo 'selected'; ?> >20 Year</option>
                                                                </select>
                                                            </div>
                                                            <div class="padding-top col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                             <?php  
                                                                if (isset($output_data['candidate_info']->cand_exp_month)) {
                                                                    $field_value = $output_data['candidate_info']->cand_exp_month;
                                                                } else {
                                                                    $field_value =  NULL;
                                                                } 
                                                            ?>
                                                                <select class="form-control" name="exp_month" id="exp_month" value="">
                                                                    <option disabled="true" <?php if($field_value == NULL) echo "selected='selected'" ?> >Month</option>
                                                                    <option value="0" <?php if ( isset($field_value) && $field_value == 0 ) echo 'selected'; ?> >0 Month</option>
                                                                    <option value="1" <?php if ( isset($field_value) && $field_value == 1 ) echo 'selected'; ?> >1 Month</option>
                                                                    <option value="2" <?php if ( isset($field_value) && $field_value == 2 ) echo 'selected'; ?> >2 Month</option>
                                                                    <option value="3" <?php if ( isset($field_value) && $field_value == 3 ) echo 'selected'; ?> >3 Month</option>
                                                                    <option value="4" <?php if ( isset($field_value) && $field_value == 4 ) echo 'selected'; ?> >4 Month</option>
                                                                    <option value="5" <?php if ( isset($field_value) && $field_value == 5 ) echo 'selected'; ?> >5 Month</option>
                                                                    <option value="6" <?php if ( isset($field_value) && $field_value == 6 ) echo 'selected'; ?> >6 Month</option>
                                                                    <option value="7" <?php if ( isset($field_value) && $field_value == 7 ) echo 'selected'; ?> >7 Month</option>
                                                                    <option value="8" <?php if ( isset($field_value) && $field_value == 8 ) echo 'selected'; ?> >8 Month</option>
                                                                    <option value="9" <?php if ( isset($field_value) && $field_value == 9 ) echo 'selected'; ?> >9 Month</option>
                                                                    <option value="10" <?php if ( isset($field_value) && $field_value == 10 ) echo 'selected'; ?> >10 Month</option>
                                                                    <option value="11" <?php if ( isset($field_value) && $field_value == 11 ) echo 'selected'; ?> >11 Month</option>
                                                                    <option value="12" <?php if ( isset($field_value) && $field_value == 12 ) echo 'selected'; ?> >12 Month</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_ctc) && !empty($output_data['candidate_info']->cand_ctc)) {
                                                            $field_value = $output_data['candidate_info']->cand_ctc;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="current_ctc" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Current CTC(p.m.)</label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="number" name="current_ctc" class="form-control" id="current_ctc" placeholder="Current CTC" value="<?php echo $field_value; ?>" maxlength="15" autocomplete="off">
                                                    </div>
                                                </div>

                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_expectation) && !empty($output_data['candidate_info']->cand_expectation)) {
                                                            $field_value = $output_data['candidate_info']->cand_expectation;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                <div class="form-group">
                                                    <label for="expected_ctc" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Expected CTC(p.m.)<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input type="number" name="expected_ctc" class="form-control" id="expected_ctc" placeholder="Expected CTC" value="<?php echo $field_value; ?>" maxlength="15" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="notice_period" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Notice Period<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <select class="form-control" name="notice_period" id="notice_period">
                                                            <option disabled="true" selected>Select Notice Period</option>
<?php

if (isset($output_data['candidate_info']->cand_notice_period) && !empty($output_data['candidate_info']->cand_notice_period)) {
    $field_value = $output_data['candidate_info']->cand_notice_period;
} else {
    $field_value =  NULL;
}                                                            
$designation_list = $this->config->item("notice_period");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {

    foreach ($designation_list as $key => $value) {
        echo "<option value='" . $value['key'] . "' ".($field_value == $value['key'] ? 'selected': '')." >" . $value['value'] . "</option>";
    }
}
?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_dob) && !empty($output_data['candidate_info']->cand_dob)) {
                                                            $field_value = $output_data['candidate_info']->cand_dob;
                                                            //$origDate = "15/01/2019";
                                                            $field_value = str_replace('-', '/', $field_value );
                                                            $field_value = date("d/m/Y", strtotime($field_value));
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                                    <label for="dob" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Date of Birth<span class="required">*</span></label>
                                                    <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                                        <input id="dob" name="dob"  type="text" autocomplete="off" class="form-control" value="<?php echo $field_value; ?>" placeholder="Date of Birth">
                                                    </div>
                                                </div>
                                                <?php  
                                                    if (isset($output_data['candidate_info']->cand_gender) && !empty($output_data['candidate_info']->cand_gender)) {
                                                        $field_value = $output_data['candidate_info']->cand_gender;
                                                    } else {
                                                        $field_value =  NULL;
                                                    }
                                                ?>
                                                <div class="form-group">
                                                    <label for="gender" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Gender<span class="required">*</span></label>
                                                    <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 padding-t-10" >
                                                        <label class="label-regular"><input type="radio"  name="gender" value="male" <?=(strtoupper($field_value)==strtoupper('male') ? 'checked="checked"' : '')?> checked="checked"><span> Male</span></label>
                                                    </div>
                                                   <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 padding-t-10">
                                                        <label class="label-regular"><input type="radio" name="gender" value="female" <?=(strtoupper($field_value)==strtoupper('female') ? 'checked="checked"' : '')?> ><span> Female</span></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->past_job_challenging) && !empty($output_data['candidate_info']->past_job_challenging)) {
                                                            $field_value = $output_data['candidate_info']->past_job_challenging;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                    <div class="row">
                                        <div class="col-lg-10 col-md-12 col-xs-12 col-sm-12 col-lg-offset-2 col-md-offset-2">
                                            <div class="form-group">
                                                <label for="past_job_challenging" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">What aspects of your past/present jobs have been most challenging?<span class="required">*</span></label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="past_job_challenging" id="past_job_challenging" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->professional_challenge) && !empty($output_data['candidate_info']->professional_challenge)) {
                                                            $field_value = $output_data['candidate_info']->professional_challenge;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="professional_challenge" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">Tell me about a professional challenge you've faced and how it was resolved?<span class="required">*</span></label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="professional_challenge" id="professional_challenge" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->strength) && !empty($output_data['candidate_info']->strength)) {
                                                            $field_value = $output_data['candidate_info']->strength;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="strength" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">What do you consider to be strength of yours?<span class="required">*</span></label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="strength" id="strength" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->weaknesses) && !empty($output_data['candidate_info']->weaknesses)) {
                                                            $field_value = $output_data['candidate_info']->weaknesses;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="weaknesses" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">What do you consider to be your weaknesses?<span class="required">*</span></label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="weaknesses" id="weaknesses" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->good_fit_position) && !empty($output_data['candidate_info']->good_fit_position)) {
                                                            $field_value = $output_data['candidate_info']->good_fit_position;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="good_fit_position" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">Tell me why you would be a good fit for this position?<span class="required">*</span></label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="good_fit_position" id="good_fit_position" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_iswork_before) && !empty($output_data['candidate_info']->cand_iswork_before)) {
                                                            $field_value = $output_data['candidate_info']->cand_iswork_before;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="work_before" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">Have you ever applied/worked for this company before?<span class="required">*</span></label>
                                                <div class="col-sm-2 col-lg-4 col-md-4 col-xs-12">
                                                    <label class="label-regular"><input type="radio"  name="work_before" value="yes" <?=($field_value == 1 ? 'checked="checked"' : '')?>  class="work_before"> <span> Yes</span></label>
                                                    <label class="label-regular"><input type="radio" name="work_before" value="no" <?=($field_value == 0 ? 'checked="checked"' : '')?> class="work_before" <?=($field_value == NULL ? 'checked="checked"' : '')?> > <span> No</span></label>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_current_company_explanation) && !empty($output_data['candidate_info']->cand_current_company_explanation)) {
                                                            $field_value = $output_data['candidate_info']->cand_current_company_explanation;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group" id="explain" <?php if(($output_data['candidate_info']->cand_iswork_before == 0) && empty($output_data['candidate_info']->cand_current_company_explanation) ){ ?> style="display: none;" <?php } ?> >
                                                <label for="explain" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">Please Explain</label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="explain" id="plz_explain" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_is_friend_relative_compnay) && !empty($output_data['candidate_info']->cand_is_friend_relative_compnay)) {
                                                            $field_value = $output_data['candidate_info']->cand_is_friend_relative_compnay;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group">
                                                <label for="work_fr" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12" >Do you have any friends or relatives working with this company?<span class="required">*</span></label>
                                                <div class="col-sm-2 col-lg-4 col-md-4 col-xs-12">
                                                    <label class="label-regular"><input type="radio"  name="work_fr" class="work_fr"  <?=($field_value==1 ? 'checked="checked"' : '')?> value="yes"> <span> Yes</span></label>
                                                    <label class="label-regular"><input type="radio" name="work_fr" class="work_fr" <?=($field_value==0 ? 'checked="checked"' : '')?>  value="no" <?=($field_value == NULL ? 'checked="checked"' : '')?> > <span> No</span></label>
                                                </div>
                                            </div>
                                                    <?php  
                                                        if (isset($output_data['candidate_info']->cand_friend_relative_names) && !empty($output_data['candidate_info']->cand_friend_relative_names)) {
                                                            $field_value = $output_data['candidate_info']->cand_friend_relative_names;
                                                        } else {
                                                            $field_value =  NULL;
                                                        }
                                                    ?>
                                            <div class="form-group"  id="state_np" <?php if(($output_data['candidate_info']->cand_friend_relative_names == 0) && empty($output_data['candidate_info']->cand_is_friend_relative_compnay) ){ ?> style="display: none;" <?php } ?> > 
                                                <label for="state_np" class="control-label col-sm-6 col-lg-5 col-md-5 col-xs-12">State Name And Position</label>
                                                <div class="col-sm-6 col-lg-4 col-md-4 col-xs-12">
                                                    <textarea name="state_np" id="nameAndPos" class="form-control" rows="4"><?php echo $field_value; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <h4 for="">Educational Qualifications<span class="required">*</span></h4>
                                            <h6>Enter your all qualification detail starting with 10<sup>th</sup></h6>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr class="hide-mobile">
                                                            <th>Qualification/Course/Degree</th>
                                                            <th>Board/University/Institute</th>
                                                            <th>Year</th>
                                                            <th>Percentage(%)</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                        <?php if(empty($output_data['candidate_educationInfo'])){ ?>
                                                    <tbody id="Qualification">
                                                        <tr>
                                                            <td>
                                                                <label class="show-mobile">Qualification/Course/Degree</label>
                                                                <select class="form-control validate_table Degree" name="course_name[]" id="course_name" value="">
                                                                    <option disabled="true" selected>Select Course</option>
                                                                    <option value="SSC">SSC</option>
                                                                    <option value="HSC">HSC</option>
                                                                    <option value="Diploma">Diploma</option>
                                                                    <option value="BE">BE</option>
                                                                    <option value="ME">ME</option>
                                                                    <option value="BCA">BCA</option>
                                                                    <option value="MCA">MCA</option>
                                                                    <option value="BSC-IT">BSC-IT</option>
                                                                    <option value="MSC-IT">MSC-IT</option>
                                                                    <option value="B.com/BSC/BA">B.com/BSC/BA</option>
                                                                    <option value="M.com/MSC/MA">M.com/MSC/MA</option>
                                                                    <option value="PHD">PHD</option>
                                                                    <option value="MBA">MBA</option>
                                                                    <option value="BBA">BBA</option>
                                                                </select>
                                                            </td>
                                                            <td><label class="show-mobile">Board/University/Institute</label><input type="text" name="board_name[]" class="form-control validate_table capital-letters Board" placeholder="Board" id="board_name"></td>
                                                            <td><label class="show-mobile">Year</label><input type="number" name="year[]" onkeypress="return isNumber(event)" class="form-control validate_table Year" placeholder="Year" id="year" autocomplete="off"></td>
                                                            <td><label class="show-mobile">Percentage(%)</label><input type="number" name="perce[]" class="form-control validate_table Percentage" onkeypress="return isPerc(event)" id="perce" placeholder="Percentage(%)" autocomplete="off"></td>
                                                            <td><span class="glyphicon glyphicon-plus-sign add_qua" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>
                                                        </tr>
                                                    </tbody>
                                        <?php  } ?>

                                        <?php if(!empty($output_data['candidate_educationInfo'])){ ?>
                                                    <tbody id="Qualification">
                                                    <input type="hidden" name="course_delete_id" class="course_delete_id">    

                                    <?php  
                                        $course_incre = 0;
                                        foreach ($output_data['candidate_educationInfo'] as $key => $val) {
                                     ?>

                                                        <tr>
                                                            <td>
                                                                <input type="hidden" name="course_edu_id[]" value="<?php echo $val['edu_id']; ?>">
                                                                <label class="show-mobile">Qualification/Course/Degree</label>
                                                                <select class="form-control validate_table Degree" name="course_name[]" id="course_name" value="">
                                                                    <option disabled="true" selected>Select Course</option>
                                                                    <option <?php if ($val['qualification'] == 'SSC' ) echo 'selected'; ?> value="SSC">SSC</option>
                                                                    <option <?php if ($val['qualification'] == 'HSC' ) echo 'selected'; ?> value="HSC">HSC</option>
                                                                    <option <?php if ($val['qualification'] == 'Diploma' ) echo 'selected'; ?>  value="Diploma">Diploma</option>
                                                                    <option <?php if ($val['qualification'] == 'BE' ) echo 'selected'; ?> value="BE">BE</option>
                                                                    <option <?php if ($val['qualification'] == 'ME' ) echo 'selected'; ?> value="ME">ME</option>
                                                                    <option <?php if ($val['qualification'] == 'BCA' ) echo 'selected'; ?> value="BCA">BCA</option>
                                                                    <option <?php if ($val['qualification'] == 'MCA' ) echo 'selected'; ?> value="MCA">MCA</option>
                                                                    <option <?php if ($val['qualification'] == 'BSC-IT' ) echo 'selected'; ?> value="BSC-IT">BSC-IT</option>
                                                                    <option <?php if ($val['qualification'] == 'MSC-IT' ) echo 'selected'; ?> value="MSC-IT">MSC-IT</option>
                                                                    <option <?php if ($val['qualification'] == 'B.com/BSC/BA' ) echo 'selected'; ?> value="B.com/BSC/BA">B.com/BSC/BA</option>
                                                                    <option <?php if ($val['qualification'] == 'M.com/MSC/MA' ) echo 'selected'; ?> value="M.com/MSC/MA">M.com/MSC/MA</option>
                                                                    <option <?php if ($val['qualification'] == 'PHD' ) echo 'selected'; ?> value="PHD">PHD</option>
                                                                    <option <?php if ($val['qualification'] == 'MBA' ) echo 'selected'; ?> value="MBA">MBA</option>
                                                                    <option <?php if ($val['qualification'] == 'BBA' ) echo 'selected'; ?> value="BBA">BBA</option>
                                                                </select>
                                                            </td>
                                                            <td><label class="show-mobile">Board/University/Institute</label><input type="text" name="board_name[]" class="form-control validate_table capital-letters Board" placeholder="Board" value="<?php echo $val['university']; ?>" id="board_name"></td>
                                                            <td><label class="show-mobile">Year</label><input type="number" name="year[]" onkeypress="return isNumber(event)" class="form-control validate_table Year" placeholder="Year" id="year" value="<?php echo $val['passing_year']; ?>" autocomplete="off"></td>
                                                            <td><label class="show-mobile">Percentage(%)</label><input type="number" name="perce[]" class="form-control validate_table Percentage" onkeypress="return isPerc(event)" id="perce" placeholder="Percentage(%)" value="<?php echo $val['percentage']; ?>" autocomplete="off"></td>
                                                            <td><span class="glyphicon glyphicon-plus-sign add_qua" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>
                                                            <?php if($course_incre != 0){ ?>    
                                                              <span class="glyphicon glyphicon-minus-sign delete_qua delete_course" data-id="<?php echo $val['edu_id']; ?>" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span>  
                                                            <?php } ?>  
                                                            </td>
                                                        </tr>

                                                <?php 
                                                 $course_incre++;   
                                                 }//end foreach loop ?>        
                                                    </tbody>
                                            <?php }//End if loop ?>        
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <H4 for="">Work Experience<span class="required">*</span></H4>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr class="hide-mobile">
                                                            <th>Company</th>
                                                            <th>Designation</th>
                                                            <th width="150px">From</th>
                                                            <th width="150px">To</th>
                                                            <th>Salary(p.m.)</th>
                                                            <th>In Hand PM</th>
                                                            <th>Last Increase Month+Year</th>
                                                            <th>Reason For Leave</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                        <?php if(empty($output_data['candidate_experienceInfo'])){  ?>            
                                                    <tbody id="Experience">
                                                        <tr>
                                                            <td><label class="show-mobile">Company</label><input type="text" name="comapny[]" class="form-control Company" placeholder="Company" id="fcompany"></td>
                                                            <td><label class="show-mobile">Designation</label><input type="text" name="designation[]" class="form-control Designation capital-letters" placeholder="Designation"  id="fdesignation"></td>
                                                            <td><label class="show-mobile">From</label><input type="text" name="from_date[]" class="form-control fromto from" placeholder="From"></td>
                                                            <td><label class="show-mobile">To</label><input type="text" name="to_date[]" class="form-control fromto to" placeholder="To"></td>
                                                            <td><label class="show-mobile">Salary(p.m.)</label><input type="number" name="salary[]" class="form-control salary" placeholder="Ex: 25000" onkeypress="return isNumber(event)" id="fsalary" autocomplete="off" maxlength="15" ></td>
                                                            <td><label class="show-mobile">In Hand PM</label><input type="number" name="in_hand_pm[]" class="form-control in_hand_pm" placeholder="Ex: 20000" onkeypress="return isNumber(event)"></td>
                                                            <td><label class="show-mobile">Last Increase Month+Year</label><input type="text" name="last_increase_month_year[]" class="form-control last_increase_month_year" placeholder="MM-YYYY"></td>
                                                            <td><label class="show-mobile">Reason For Leave</label><input type="text" name="reason[]" class="form-control reason" placeholder="Reason For Leave"  id="freason"></td>
                                                            <td><label class="show-mobile hide-on-mobile">&nbsp;</label><span class="glyphicon glyphicon-plus-sign add_exp" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>
                                                        </tr>
                                                    </tbody>
                                            <?php  }//End if condition ?>  

                                            <?php if(!empty($output_data['candidate_experienceInfo'])){  ?>
                                                    <tbody id="Experience">
                                                        <input type="hidden" name="work_delete_id" class="work_delete_id">
                                                <?php  
                                                $work_increment = 0;
                                                foreach ($output_data['candidate_experienceInfo'] as $key => $v) {
                                                    $exp_duration = $v['exp_period'];
                                                    $exp_period = explode(" ",$exp_duration);
                                                    $exp_from_date = $exp_period[0];
                                                    $exp_to_date = $exp_period[2];
                                                ?>        
                                                        <tr>
                                                            <input type="hidden" name="work_exp_id[]" value="<?php echo $v['exp_id']; ?>">
                                                            <td><label class="show-mobile">Company</label><input type="text" name="comapny[]" class="form-control Company" value="<?php echo $v['company']; ?>" placeholder="Company" id="fcompany"></td>
                                                            <td><label class="show-mobile">Designation</label><input type="text" name="designation[]" class="form-control Designation capital-letters" placeholder="Designation" value="<?php echo $v['designation']; ?>"  id="fdesignation"></td>
                                                            <td><label class="show-mobile">From</label><input type="text" name="from_date[]" class="form-control fromto from" value="<?php echo $exp_from_date; ?>" placeholder="From"></td>
                                                            <td><label class="show-mobile">To</label><input type="text" name="to_date[]" value="<?php echo $exp_to_date; ?>" class="form-control fromto to" placeholder="To"></td>
                                                            <td><label class="show-mobile">Salary(p.m.)</label><input type="number" name="salary[]" class="form-control salary" value="<?php echo $v['salary']; ?>" placeholder="Ex: 25000" onkeypress="return isNumber(event)" id="fsalary" autocomplete="off" maxlength="15" ></td>
                                                            <td><label class="show-mobile">In Hand PM</label><input type="number" name="in_hand_pm[]" class="form-control in_hand_pm" value="<?php echo $v['in_hand_pm']; ?>" placeholder="Ex: 20000" onkeypress="return isNumber(event)"></td>
                                                            <td><label class="show-mobile">Last Increase Month+Year</label><input type="text" name="last_increase_month_year[]" value="<?php echo $v['last_increase_month_year']; ?>" class="form-control last_increase_month_year" placeholder="MM-YYYY"></td>
                                                            <td><label class="show-mobile">Reason For Leave</label><input type="text" name="reason[]" class="form-control reason" placeholder="Reason For Leave" value="<?php echo $v['reason_for_leave']; ?>"  id="freason"></td>
                                                            <td><label class="show-mobile hide-on-mobile">&nbsp;</label><span class="glyphicon glyphicon-plus-sign add_exp" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>
                                                            <?php if($work_increment != 0){ ?>    
                                                            <span class="glyphicon glyphicon-minus-sign delete_exp delete_work" data-id="<?php echo $v['exp_id']; ?>" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span>
                                                            <?php } ?>    
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    $work_increment++;
                                                     }//end foreach loop ?>
                                                    </tbody>
                                                <?php }//end if condition ?>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <div class=" pull-right">
                                                <button type="submit" class="btn btn-success basic_detail" id="register" >Register</button>
                                                <a  class='btn btn-danger' href='<?php echo base_url() . "/exam"; ?>'>Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- /page content -->

            <!-- footer content -->
            <footer style="margin-left: 0;">
                <div class="pull-right">
                    Innvonix Tech Solutions   </div>
                <div class="clearfix"></div>
            </footer>
            <!-- /footer content -->
        </div>

        <!-- jQuery -->
        <script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>
        <!-- Bootstrap -->
        <script src="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- FastClick -->
        <script src="<?php echo base_url(); ?>assets/vendors/fastclick/lib/fastclick.js"></script>
        <!-- NProgress -->
        <script src="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.js"></script>
        <!-- iCheck -->
        <script src="<?php echo base_url(); ?>assets/vendors/iCheck/icheck.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/moment/moment.min.js"></script>

        <script src="<?php echo base_url(); ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/CodeSeven-toastr/js/toastr.min.js"></script>

        <script src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8/jquery-ui.min.js" type="text/javascript"></script>
        <link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="Stylesheet" type="text/css"/>

        <script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
        <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />

        <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/js/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css'; ?>">
        <link href="<?php echo base_url() . 'assets/css/datepicker.min.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url() . 'assets/css/datepicker3.min.css'; ?>" rel="stylesheet" type="text/css">
        <!-- Boostrap Datepicker Plugin  -->
        <script type="text/javascript" src="<?php echo base_url() . 'assets/js/bootstrap-datepicker.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/js/plugins/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js'; ?>"></script>
        <!-- Boostrap Datepicker Plugin  -->
        <script src="<?php echo base_url(); ?>assets/js/quiz.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>

        <script type="text/javascript">
        var course_delete_id = [];
        var work_delete_id = [];
        $(document).ready(function () {
            $('.add_qua').click(function(){
                $('#Qualification').append('<tr><td><label class="show-mobile">Qualification/Course/Degree</label><select class="form-control validate_table Degree" name="course_name[]" id="course_name" value=""><option disabled="true" selected>Select Course</option><option value="SSC">SSC</option><option value="HSC">HSC</option><option value="Diploma">Diploma</option><option value="BE">BE</option><option value="ME">ME</option><option value="BCA">BCA</option><option value="MCA">MCA</option><option value="MSC-IT">MSC-IT</option><option value="B.com/BSC/BA">B.com/BSC/BA</option><option value="M.com/MSC/MA">M.com/MSC/MA</option><option value="PHD">PHD</option><option value="MBA">MBA</option><option value="BBA">BBA</option></select></td><td><label class="show-mobile">Board/University/Institute</label><input type="text" name="board_name[]" class="form-control validate_table Board capital-letters"  placeholder="Board"></td><td><label class="show-mobile">Year</label><input type="number" name="year[]" class="form-control validate_table Year" placeholder="Year" onkeypress="return isNumber(event)" autocomplete="off"></td><td><label class="show-mobile">Percentage(%)</label><input type="number" name="perce[]" class="form-control validate_table Percentage" placeholder="Percentage(%)" autocomplete="off" onkeypress="return isPerc(event)"></td><td><span class="glyphicon glyphicon-plus-sign add_qua1" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>    <span class="glyphicon glyphicon-minus-sign delete_qua" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
            });
            $('#Qualification').on('click','.add_qua1',function(){
                $('#Qualification').append('<tr><td><label class="show-mobile">Qualification/Course/Degree</label><select class="form-control validate_table Degree" name="course_name[]" id="course_name" value=""><option disabled="true" selected>Select Course</option><option value="SSC">SSC</option><option value="HSC">HSC</option><option value="Diploma">Diploma</option><option value="BE">BE</option><option value="ME">ME</option><option value="BCA">BCA</option><option value="MCA">MCA</option><option value="MSC-IT">MSC-IT</option><option value="B.com/BSC/BA">B.com/BSC/BA</option><option value="M.com/MSC/MA">M.com/MSC/MA</option><option value="PHD">PHD</option><option value="MBA">MBA</option><option value="BBA">BBA</option></select></td><td><label class="show-mobile">Board/University/Institute</label><input type="text" name="board_name[]" class="form-control validate_table Board capital-letters"  placeholder="Board"></td><td><label class="show-mobile">Year</label><input type="number" name="year[]" class="form-control validate_table Year" placeholder="Year" onkeypress="return isNumber(event)" autocomplete="off"></td><td><label class="show-mobile">Percentage(%)</label><input type="number" name="perce[]" class="form-control validate_table Percentage" placeholder="Percentage(%)" autocomplete="off" onkeypress="return isPerc(event)"></td><td><span class="glyphicon glyphicon-plus-sign add_qua1" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>    <span class="glyphicon glyphicon-minus-sign delete_qua" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
            });

            $('#Qualification').on('click','.delete_qua',function(){
                $(this).parent().parent().html('');
            });
            $('.add_exp').click(function(){
                $('#Experience').append('<tr><td><label class="show-mobile">Company</label><input type="text" name="comapny[]" class="form-control validate_table Company" placeholder="Company" ></td><td><label class="show-mobile">Designation</label><input type="text" name="designation[]" class="form-control validate_table Designation capital-letters" placeholder="Designation"></td><td><label class="show-mobile">From</label><input type="text" name="from_date[]" class="form-control fromto from" placeholder="From"></td><td><label class="show-mobile">To</label><input type="text" name="to_date[]" class="form-control fromto to" placeholder="To"></td><td><label class="show-mobile">Salary(p.m.)</label><input type="number" name="salary[]" class="form-control validate_table salary" placeholder="Ex: 25000" autocomplete="off" maxlength="15" onkeypress="return isNumber(event)"></td><td><label class="show-mobile">In Hand PM</label><input type="number" name="in_hand_pm[]" class="form-control validate_table in_hand_pm" placeholder="Ex: 20000" onkeypress="return isNumber(event)"></td><td><label class="show-mobile">Last Increase Month+Year</label><input type="text" name="last_increase_month_year[]" class="form-control last_increase_month_year" placeholder="MM-YYYY"></td><td><label class="show-mobile">Reason For Leave</label><input type="text" name="reason[]" class="form-control validate_table reason" placeholder="Reason For Leave"></td><td><label class="show-mobile">&nbsp;</label><span class="glyphicon glyphicon-plus-sign add_exp1" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>   <span class="glyphicon glyphicon-minus-sign delete_exp" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
            });
            $('#Experience').on('click','.delete_exp',function(){
                $(this).parent().parent().html('');
            });
            $('#Experience').on('click','.add_exp1',function(){
               $('#Experience').append('<tr><td><label class="show-mobile">Company</label><input type="text" name="comapny[]" class="form-control validate_table Company" placeholder="Company" ></td><td><label class="show-mobile">Designation</label><input type="text" name="designation[]" class="form-control validate_table Designation capital-letters" placeholder="Designation"></td><td><label class="show-mobile">From</label><input type="text" name="from_date[]" class="form-control fromto from" placeholder="From"></td><td><label class="show-mobile">To</label><input type="text" name="to_date[]" class="form-control fromto to" placeholder="To"></td><td><label class="show-mobile">Salary(p.m.)</label><input type="number" name="salary[]" class="form-control validate_table salary" placeholder="Ex: 25000" autocomplete="off" maxlength="15" onkeypress="return isNumber(event)"></td><td><label class="show-mobile">In Hand PM</label><input type="number" name="in_hand_pm[]" class="form-control validate_table in_hand_pm" placeholder="Ex: 20000" onkeypress="return isNumber(event)"></td><td><label class="show-mobile">Last Increase Month+Year</label><input type="text" name="last_increase_month_year[]" class="form-control last_increase_month_year" placeholder="MM-YYYY"></td><td><label class="show-mobile">Reason For Leave</label><input type="text" name="reason[]" class="form-control validate_table reason" placeholder="Reason For Leave"></td><td><label class="show-mobile">&nbsp;</label><span class="glyphicon glyphicon-plus-sign add_exp1" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>    <span class="glyphicon glyphicon-minus-sign delete_exp" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
            });



            $('input[name="work_before"]').change(function(){
                if($(this).val() == 'yes'){
                    $('#explain').slideDown();
                }else{
                    $('#explain').slideUp();
                }
            });

            $('input[name="work_fr"]').change(function(){
                if($(this).val() == 'yes'){
                    $('#state_np').slideDown();
                }else{
                    $('#state_np').slideUp();
                }
            });

            $(document).on('change', '#same_address', function() {
                if ($('#same_address').is(':checked')){
                    $('#permanentAddress').val($('#address').val());
                    $('#permanentAddress').attr('readonly',true);
                }
                else{
                    $('#permanentAddress').val('');
                    $('#permanentAddress').attr('readonly',false);
                }
            });

            $("#address").on('keypress keyup change', function(event) {
                if ($('#same_address').is(':checked')){
                    var data=$(this).val();
                    $("#permanentAddress").val(data);
                }
            });

            /*$('#as_above').change(function(){
                if($(this).prop('checked')){
                    $('textarea[name="per_address"]').val($('textarea[name="address"]').val())
                }else{
                    $('textarea[name="per_address"]').val('');
                }

            })*/
            $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                var ok = $('.parsley-error').length === 0;
                $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
            });

            var start = new Date();
            start.setFullYear(start.getFullYear() - 70);
            var end = new Date();
            end.setFullYear(end.getFullYear() - 18);

            // $(document).on('focus',".fromto", function(){
            //     $(this).daterangepicker({
            //         drops: 'up',
            //         locale: {
            //             format: 'DD/MM/YYYY',
            //             cancelLabel: 'Clear'
            //         }
            //     });
            //     $(this).on('cancel.daterangepicker', function (ev, picker) {
            //         $(this).val('');
            //     });
            // });


            $(document).on('focus',".fromto.from", function(){
                var fromto_to = $(this).parents('tr').find('.fromto.to');
                var d = null;
                // if(fromto_to.val().length > 0){
                //     d = fromto_to.val().split('-');
                //     d = moment(fromto_to.val(),'DD-MM-YYYY').format('MM/DD/YYYY');
                //     d = new Date(d);
                //     $(this).data("DateTimePicker").minDate(d);
                // }
                
                $(this).datetimepicker({
                    format: 'DD-MM-YYYY',
                    //maxDate: d,
                    useCurrent: false
                });

                if(fromto_to.val().length > 0){
                    d = fromto_to.val().split('-');
                    d = moment(fromto_to.val(),'DD-MM-YYYY').format('MM/DD/YYYY');
                    d = new Date(d);
                    $(this).data("DateTimePicker").maxDate(d);
                }
            });

            $(document).on('blur',".fromto.from", function(){
                $(this).datetimepicker('destroy');
            });

            $(document).on('focus',".fromto.to", function(){
                var fromto_from = $(this).parents('tr').find('.fromto.from');
                var d = null;
                // if(fromto_from.val().length > 0){
                //     d = fromto_from.val().split('-');
                //     d = moment(fromto_from.val(),'DD-MM-YYYY').format('MM/DD/YYYY');
                //     d = new Date(d);
                //     $(this).data("DateTimePicker").minDate(d);
                // }
                
                $(this).datetimepicker({
                    format: 'DD-MM-YYYY',
                    //minDate: d,
                    useCurrent: false
                });

                if(fromto_from.val().length > 0){
                    d = fromto_from.val().split('-');
                    d = moment(fromto_from.val(),'DD-MM-YYYY').format('MM/DD/YYYY');
                    d = new Date(d);
                    $(this).data("DateTimePicker").minDate(d);
                }
            });

            $(document).on('blur',".fromto.to", function(){
                $(this).datetimepicker('destroy');
            });

            // $("#dob").datetimepicker({
            //     format: 'DD/MM/YYYY',
            //     maxDate: end,
            //     useCurrent: false
            // });

            $(document).on('click',".delete_qua.delete_course", function(){
                var course_id = $(this).data("id");
                course_delete_id.push(course_id);
                $(".course_delete_id").val(course_delete_id);
            });

            $(document).on('click',".delete_exp.delete_work", function(){
                var work_id = $(this).data("id");
                work_delete_id.push(work_id);
                $(".work_delete_id").val(work_delete_id);
            });

            $(document).on('focus',".last_increase_month_year", function(){
                $(this).datetimepicker({
                    format: 'MM-YYYY',
                    useCurrent: false,
                    maxDate: new Date(),
                });
            });

            var yearold = moment().subtract(18, 'years');
            $("#dob").datetimepicker({
                format: 'DD/MM/YYYY',
                ignoreReadonly: true,
                useCurrent: false,
                maxDate : yearold,
                viewMode: 'decades',
            });
        });
        </script>
    </body>
</html>