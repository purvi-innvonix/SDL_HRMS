<?php
//print_r($user_suspend_get);exit;
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$export_excel = NULL;
$salary_view = false;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;

    $child_salary_info_view = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_1'];
    if ($this->auth->is_privileged($child_salary_info_view["privilege_key"], $child_salary_info_view["privilege_require"])) {
        $salary_view = true;
    }

    $status_view = $status_edit = false;
    if (isset($cnt_settings["child_status"])) {
        $child_status = $cnt_settings["child_status"];
        $child_status_view = $child_status['childs']['cnt_10_9_1'];
        $child_status_edit = $child_status['childs']['cnt_10_9_3'];
        if ($this->auth->is_privileged($child_status_view["privilege_key"], $child_status_view["privilege_require"])) {
            $status_view = TRUE;
        }
        if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
            $status_edit = TRUE;
        }
    }

    $post_link = $cnt["url"] . "newpost/";
    $put_link = $cnt["url"] . "newput/";
    $delete_link = $cnt["url"] . "delete/";
    $profile_link = base_url() . "user/put/";
}
$export_excel = $cnt["url"] . "export_employee_xslx/";
?>
<!--script for sweet confirm box-->
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/jquery-confirm.min.css'; ?>">
<script src="<?php echo base_url() . 'assets/js/jquery-confirm.min.js'; ?>"></script>
<!--end script-->
<!--Start code For Export CSV and pdf file -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="<?php echo base_url() . 'assets/js/data_table/dataTables.buttons.min.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/data_table/buttons.flash.min.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/data_table/jszip.min.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/data_table/pdfmake.min.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/data_table/vfs_fonts.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/js/data_table/buttons.html5.min.js'; ?>"></script>
<!--End code-->
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/switch.min.js'; ?>"></script>

<style type="text/css">
    /* .user_filter_status{
        margin-top: -10px;
    } */
    .icons-list > li {
    font-size: 10px;
}
    .bootstrap-switch .bootstrap-switch-handle-on, .bootstrap-switch .bootstrap-switch-handle-off, .bootstrap-switch .bootstrap-switch-label{
        padding: 8px 4px !important;
    }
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
    .export_excel_emp{
        display: FLEX;
        align-items: START;
        gap: 0.5REM;
        margin: 0.3REM 0PX;
    }
</style>

<!-- inactive popup modal -->
<?php $this->load->view('user/emp_inactive_popup'); ?>
<!-- End code -->

<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">

                </div>
                <p>Are you sure you want to remove user?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="section-title emp_page_fil d-flex">
        <div class="page-title emp_title_fil">
            <h3><span class="text-semibold">
                            <?php
                            echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
                            ?></span></h3>
                        <a class="heading-elements-toggle"><i class="icon-more"></i></a>

        </div>

<!--Start Toggle Filter-->
<?php

if (isset($user_status_get) && !empty($user_status_get)) {
    $status_checked = "";
    $status_val = "inactive";
} else {
    $status_checked = "checked";
    $status_val = "";
}

if (isset($user_suspend_get) && !empty($user_suspend_get)) {
    $suspend_checked = "";
    $suspend_value = "block";
} else {
    $suspend_checked = "checked";
    $suspend_value = "";
}

?>
<?php if ($is_admin || $status_view || $status_edit) { ?>
<form action="<?php echo current_full_url(); ?>" class="form-horizontal emp_form_fil" id="view_form" method="get" accept-charset="utf-8">
<!-- <form action="<?php echo current_full_url(); ?>" class="mx-auto text-center" id="view_form" method="get" accept-charset="utf-8"> -->
    <div class="user_filter_status">
        
    <label class="checkbox checkbox-switch">

        <input type="checkbox" name="user_status" id="user_status" class="switch user_filter" data-on-text="Active" data-off-text="Inactive" data-on-color="success" data-off-color="default"  <?php echo $status_checked; ?> >
            <!-- <input id='user_stage' type='hidden' value='inactive' name='user_stage'> -->
            <input id='user_stage' type='hidden' value='<?php echo $status_val; ?>' name='user_stage'>

        <input type="checkbox" name="user_suspend_check" id="user_suspend_check" class="switch user_filter" data-on-text="Unblock" data-off-text="Block" data-on-color="success" data-off-color="default" <?php echo $suspend_checked; ?> >
        <!-- <input id='user_suspend' type='hidden' value='block' name='user_suspend'> -->
        <input id='user_suspend' type='hidden' value='<?php echo $suspend_value; ?>' name='user_suspend'>
    </label>
        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12" style="display: none">
            <button type="submit" class="btn btn-primary">View</button>
        </div>
      </div>  
</form> 
<?php } ?>
<!--End Toggle Filter-->
        </div>
    
<!--Email templates modal-->
<div class="modal fade" role="dialog" id="priv_export_excel_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title">Export as Excel</h4></center>
            </div>
            <div class="modal-body">
                <div class="result" id="table_result">

                </div>
                <form id="form_popup_excel_export" method="post" class="form-horizontal steps-validation" action="<?php echo $cnt["url"] . "export_employee_details" ?>" >
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="selectall_check"  id="selectall_check" /> <label for="selectall_check" class="user_export_label" style="margin-left:3px;">Select All</label>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="uacc_email" class="excel_label_checkbox" id="uacc_email" /><label for="uacc_email" class="user_export_label" style="margin-left:3px;">Company Email</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="first_name"  class="excel_label_checkbox" name="check_list_export[]" id="first_name" /><label for="first_name" class="user_export_label" style="margin-left:3px;">First Name</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" name="check_list_export[]" value="middle_name" type="checkbox" id="middle_name" /><label for="middle_name" class="user_export_label" style="margin-left:3px;">Middle Name</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" class="excel_label_checkbox" value="last_name" id="last_name" /><label for="last_name" class="user_export_label" style="margin-left:3px;">Last Name</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" class="excel_label_checkbox" value="uacc_dob" id="uacc_dob" /><label for="uacc_dob" class="user_export_label" style="margin-left:3px;">Date of Birth</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" name="check_list_export[]" value="uacc_active" type="checkbox" id="uacc_active" /><label for="uacc_active" class="user_export_label" style="margin-left:3px;"> Status</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                           <input type="checkbox" name="check_list_export[]" class="excel_label_checkbox" value="emp_id" id="emp_id" /><label for="emp_id" class="user_export_label" style="margin-left:3px;">Employee Code</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_dept_id"  class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_dept_id" /><label for="uacc_ext_dept_id" class="user_export_label" style="margin-left:3px;">Department</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" value="uacc_ext_report_to_uacc_fk" name="check_list_export[]" type="checkbox" id="uacc_ext_report_to_uacc_fk" /><label for="uacc_ext_report_to_uacc_fk" class="user_export_label" style="margin-left:3px;">Reporting To</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_join_date" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_join_date" /><label for="uacc_ext_join_date" class="user_export_label" style="margin-left:3px;">Joining Date</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="uacc_personal_email" class="excel_label_checkbox" id="uacc_personal_email" /><label for="uacc_personal_email" class="user_export_label" style="margin-left:3px;">Personal Email</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                           <input class="excel_label_checkbox" value="uacc_ext_contact_no1"  name="check_list_export[]" type="checkbox" id="uacc_ext_contact_no1" /><label for="uacc_ext_contact_no1" class="user_export_label" style="margin-left:3px;">Contact NO</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_contact_no2" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_contact_no2" /><label for="uacc_ext_contact_no2" class="user_export_label" style="margin-left:3px;">Alternate Contact No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_father_name" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_father_name" /><label for="uacc_ext_father_name" class="user_export_label" style="margin-left:3px;">Father Name</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" value="uacc_ext_father_contact_no" name="check_list_export[]" type="checkbox" id="uacc_ext_father_contact_no" /><label for="uacc_ext_father_contact_no" class="user_export_label" style="margin-left:3px;">Father Contact No</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="uacc_ext_mother_name" class="excel_label_checkbox" id="uacc_ext_mother_name" /><label for="uacc_ext_mother_name" class="user_export_label" style="margin-left:3px;">Mother Name</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_mother_contact_no" name="check_list_export[]" class="excel_label_checkbox" id="uacc_ext_mother_contact_no" /><label for="uacc_ext_mother_contact_no" class="user_export_label" style="margin-left:3px;">Mother Contact No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" value="uacc_ext_spouse_name" name="check_list_export[]" type="checkbox" id="uacc_ext_spouse_name" /><label for="uacc_ext_spouse_name" class="user_export_label" style="margin-left:3px;">Spouse Name</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_spouse_dob" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_spouse_dob" /><label for="uacc_ext_spouse_dob" class="user_export_label" style="margin-left:3px;">Spouse Date of Birth</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_add2" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_add2" /><label for="uacc_ext_add2" class="user_export_label" style="margin-left:3px;">Present Address</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" value="uacc_ext_add1" type="checkbox" name="check_list_export[]" id="uacc_ext_add1" /><label for="uacc_ext_add1" class="user_export_label" style="margin-left:3px;">Permanent Address</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_pan_no" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_pan_no" /><label for="uacc_ext_pan_no" class="user_export_label" style="margin-left:3px;">PAN Card No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_driving_licence"  class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_driving_licence" /><label for="uacc_ext_driving_licence" class="user_export_label" style="margin-left:3px;">Driving License No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input class="excel_label_checkbox" value="uacc_ext_adhaar_card" type="checkbox" name="check_list_export[]" id="uacc_ext_adhaar_card" /><label for="uacc_ext_adhaar_card" class="user_export_label" style="margin-left:3px;">Aadhar Card No</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_passport" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_passport" /><label for="uacc_ext_passport" class="user_export_label" style="margin-left:3px;">Passport No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_election_card" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_election_card" /><label for="uacc_ext_election_card" class="user_export_label" style="margin-left:3px;">Election Card No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                           <input class="excel_label_checkbox" value="uacc_ext_uan_number" name="check_list_export[]" type="checkbox" id="uacc_ext_uan_number" /><label for="uacc_ext_uan_number" class="user_export_label" style="margin-left:3px;">UAN No</label>
                        </div>
                    </div>
    
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="uacc_esic_no" class="excel_label_checkbox" id="uacc_esic_no" /><label for="uacc_esic_no" class="user_export_label" style="margin-left:3px;">ESIC No</label>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="hrm_card_id" class="excel_label_checkbox" id="hrm_card_id" /><label for="hrm_card_id" class="user_export_label" style="margin-left:3px;">HRM Card Id</label>
                        </div>
                        <?php if($salary_view){ ?>
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" name="check_list_export[]" value="uacc_ext_salary" class="excel_label_checkbox" id="uacc_ext_salary" /><label for="uacc_ext_salary" class="user_export_label" style="margin-left:3px;">Salary Per Month</label>
                        </div>
                        <?php  } ?>
                    </div>

                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_anniversary_dt" class="excel_label_checkbox" name="check_list_export[]" id="uacc_anniversary_dt" /><label for="uacc_anniversary_dt" class="user_export_label" style="margin-left:3px;">Anniversary Date</label>
                        </div>

                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="current_experience" class="excel_label_checkbox" name="check_list_export[]" id="current_experience" /><label for="current_experience" class="user_export_label" style="margin-left:3px;">Current Exp</label>
                        </div>

                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="total_experience" class="excel_label_checkbox" name="check_list_export[]" id="total_experience" /><label for="total_experience" class="user_export_label" style="margin-left:3px;">Exp In Organization</label>
                        </div>

                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_designation" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_designation_excel" /><label for="uacc_ext_designation_excel" class="user_export_label" style="margin-left:3px;">Current Designation</label>
                        </div>

                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp ">
                            <input type="checkbox" value="scls_title" class="excel_label_checkbox" name="check_list_export[]" id="scls_title" /><label for="scls_title" class="user_export_label" style="margin-left:3px;">Salary Class</label>
                        </div>

                        <div class="col-md-4 col-sm-4 col-xs-4 export_excel_emp">
                            <input type="checkbox" value="uacc_ext_designation_list" class="excel_label_checkbox" name="check_list_export[]" id="uacc_ext_designation_list" /><label for="uacc_ext_designation_list" class="user_export_label" style="margin-left:3px;">Last Designation Upgrade Date </label>
                        </div>
                        
                    </div>
                    
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn email_temp_close" data-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary Save export_excel_save_btn">Export</button> -->
                        <input type="submit" class="btn btn-primary Save export_excel_save_btn" name="export_dynamic_excel" value="Export">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 

<?php
   $get_classes_list = get_all_salary_class();
?>

<div class="modal fade" role = "dialog" id="priv_export_CTC_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title">Salary Calculation</h4></center>

            </div>
            <div class="modal-body">
                <div class="result" id="table_result">

                </div>
                <form id="form_popup_CTC_calculation" method="post" class="form-horizontal" >
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4">
                            <label for="first_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">Salary Amount:<span class="required" aria-required="true">*</span></label>
                        </div>
                        <div class="col-md-8 col-sm-8 col-xs-8">
                            <input type="text" class="form-control" placeholder="" name="salary_amount" id="salary_amount" value="">
                            <div class="salary_amount_error"><span style="color:red"> Please enter salary amount </span></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4">
                            <!-- <label class="control-label col-lg-1 col-md-1 col-sm-1 col-xs-1" for="offered_salary_class">Offer Salary Class: *</label> -->
                            <label for="Offer_Salary" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">Offer Salary Class:<span class="required" aria-required="true">*</span></label>

                        </div>
                        <div class="col-md-8 col-sm-8 col-xs-8 salary_class_div">
                            <select class="select" data-placeholder="Select offered salary class" name="offered_salary_class" id="offered_salary_class" data-placeholder="Select Salary Classes">
                                <?php
                                if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
                                   $user_group = set_value('offered_salary_class');
                                   if (!isset($user_group) || empty($user_group)) {
                                      $user_group = ($is_update ? $update_data['offered_salary_class'] : NULL);
                                   }
                                   if (!(isset($user_group) && !empty($user_group))) {
                                      echo "<option value='' selected='selected' disabled='disabled'>Select salary classes</option>";
                                   } else {
                                      echo "<option value='' disabled='disabled'>Select salary classes</option>";
                                   }
                                    foreach ($get_classes_list as $key => $value) {
                                      echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['scls_id'])) ? "selected='selected'" : "") . "value='" . $value['scls_id'] . "'>" . $value['scls_title'] . "</option>";
                                    }
                                }
                                ?>
                                
                            </select>
                            <div class="salary_class_error"><span style="color:red"> Please select salary class </span></div>
                            <?php echo form_error('offered_salary'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                         <div class="col-md-4 col-sm-4 col-xs-4">
                            <label for="first_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">Salary Calculation:<span class="required" aria-required="true">*</span></label>
                        </div>
                         <div class="col-md-4 col-sm-4 col-xs-4">
                            <button type="button" id="ctc-status-id" class="btn btn-primary">Net in Hand from CTC</button>
                        </div>
                        
                        <!-- CTC from Net in Hand calculation button -->

                         <!-- <div class="col-md-4 col-sm-4 col-xs-4">
                             <button type="button" id="ctc-status-net-hand-id" class="btn btn-primary">CTC from Net in Hand</button>
                        </div> -->
                        
                    </div>


                    <div class="form-group">
                        <div class="col-md-4 col-sm-4 col-xs-4">
                            <label for="first_name" name="net_amount"  id="net_amount" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row"> Salary calculation Total:</label>
                        </div>
                        <div class="col-md-8 col-sm-8 col-xs-8">

                            <b><div id="net_amount_value" class="salary_calculation_ctc"></div></b>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" id="closeModalBtn_CTC" class="btn btn-default downbtn email_temp_close" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



    <div class="heading-elements">
            <div class="heading-btn-group">
                <?php
                if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_add"))) {
                    ?>
                                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> <?php echo ucwords(' New ' . $cnt["short_title"]); ?></a>
                                 <?php
                }
                if ($is_admin || $this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_add")) || $this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_update"))) {
                    ?>
                    <a href="" class="btn theme-bg-color btn-labeled excel_modal_button" data-toggle="modal" data-target="#priv_export_excel_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip"><b><i class="icon-file-excel"></i></b> Export as Excel</a>
                    <!-- <a href="" class="btn theme-bg-color btn-labeled CTC_modal_button" data-toggle="modal" data-target="#priv_export_CTC_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip"><b><i class="icon-file-excel"></i></b>Net In Hand To CTC</a> -->
                        <?php /* ?>        <a href="<?php echo base_url() . URL_ASSETS_POST . "?amt=" . $cnt["assets_key"]; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> <?php echo ucwords(' New ' . $cnt["short_title"] . ' assets'); ?></a><?php */?>
        <?php } ?>
        </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages"); ?>
<div id="loading" style="display: none;"> </div>
<div class="ajax-alert  "></div>
<div class="row">
<div class="clearfix"></div>
        <table id="all_user_list" class="all_user_list table datatable-basic user_tbl_listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Email/Username</th>
                            <th>Full Name</th>
                            <!-- <th>UUID</th> -->
                            <th>Designation</th>
                            <th>User Role</th>
                            <th>Join Date</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $all_user_detail = $this->auth->get_all_user_detail($user_status_get, $user_suspend_get);

                        if (isset($all_user_detail) && !empty($all_user_detail) && count($all_user_detail) > 0) {
                            $num = 1;
                            foreach ($all_user_detail as $key => $value) {
                                $value_user_accounts = $value["user_accounts"];
                                $value_uacc_group = $value["uacc_group"];
                                $user_group_str = NULL;
                                $id = $value_user_accounts["uacc_id"];
                                $title = implode(' ', [$value_user_accounts["first_name"], $value_user_accounts["last_name"]]);
                                if (isset($value_uacc_group) && !empty($value_uacc_group) && count($value_uacc_group) > 0) {
                                    foreach ($value_uacc_group as $group_key => $group_value) {
                                        $user_group_str .= "<label class='label label-primary margin-tb-0 margin-lr-2'>" . $group_value["ugrp_name"] . "</label>";
                                    }
                                }

                                $edit_str = NULL;
                                $delete_str = NULL;
                                $temp_put_link = "javascript:;";
                                $active_str = NULL;
                                $suspend_str = NULL;

                                if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_update"))) {
                                    $temp_put_link = $put_link . $id . "/emp_edit";
                                    $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                                }

                                if ($is_admin || $status_edit) {
                                    if ($value_user_accounts["uacc_suspend"] || is_null($value_user_accounts["uacc_suspend"])) {
                                        $suspend_str = "<li><input type='checkbox'  class='switch user_unblock' data-on-text='Unblock'  data-off-text='Block' id='user_unblock_" . $id . "' data-on-color='success' data-off-color='default'></li>";
                                    } else {
                                        $suspend_str = "<li><input type='checkbox'  class='switch user_block' data-on-text='Unblock'  data-off-text='Block' id='user_block_" . $id . "' data-on-color='success' data-off-color='default' checked='checked'></li>";
                                    }

                                    if ($value_user_accounts["uacc_active"]) {
                                        $active_str = "<li class='user_status_checkbox'><input type='checkbox'  class='switch user_inactive' data-on-text='Active'  data-off-text='Inactive' id='user_inactive_" . $id . "' data-on-color='success' data-off-color='default' checked='checked'></li>";
                                    } else {
                                        $active_str = "<li class='user_status_checkbox'><input type='checkbox'  class='switch user_active' data-on-text='Active'  data-off-text='Inactive' id='user_active_" . $id . "' data-on-color='success' data-off-color='default'></li>";
                                    }
                                } else if($status_view) {
                                     // Show readonly status or text
                                     if ($value_user_accounts["uacc_suspend"] || is_null($value_user_accounts["uacc_suspend"])) {
                                        $suspend_str = "<li><span class='label label-default' style='min-width: 60px;display: inline-block;'>Block</span></li>";
                                     } else {
                                        $suspend_str = "<li><span class='label label-success' style='min-width: 60px;display: inline-block;'>Unblock</span></li>";
                                     }

                                     if ($value_user_accounts["uacc_active"]) {
                                        $active_str = "<li><span class='label label-success' style='min-width: 60px;display: inline-block;'>Active</span></li>";
                                     } else {
                                        $active_str = "<li><span class='label label-default' style='min-width: 60px;display: inline-block;'>Inactive</span></li>";
                                     }
                                }

                                if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_delete"))) {
                                    $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                                }

                               
                                $app_settings_9 = $this->config->item("app_settings_9");
                                foreach ($app_settings_9 as $key => $value) {
                                    if($value['key'] == $value_user_accounts["uacc_ext_join_status"]){
                                        $getEmpStatus = $value['value'];
                                    }
                                }
                                //get reporting manager id instead of name 
                                // $reporterId = $value['user_accounts']['uacc_ext_report_to_uacc_fk'];
                                $reporterId = $value_user_accounts['uacc_ext_report_to_uacc_fk'];
                                $getReporterName = get_user_active_list($reporterId, true);
                                if($getReporterName){
                                    $reporting_name = implode(' ', [$getReporterName[0]["first_name"], $getReporterName[0]["last_name"]]);
                                }
                                
                                //get salary class id instead of salary_class_name
                                $salary_classId =$value_user_accounts["uacc_ext_salary_classes"];
                                $getSalaryName = get_salary_class_detail($salary_classId , true);
                                if($getSalaryName){
                                    $salary_class =  $getSalaryName["scls_title"];
                                }


                                // Set date between current date to joining date
                                $joining_date = $value_user_accounts["uacc_ext_join_date"];
                                $current_date = date("jS F Y");
                                $ts1 = strtotime($joining_date);
                                $ts2 = strtotime($current_date);

                                $year1 = date('Y', $ts1);
                                $year2 = date('Y', $ts2);

                                $month1 = date('m', $ts1);
                                $month2 = date('m', $ts2);

                                $date_diff = abs(strtotime($joining_date) - strtotime($current_date));
                                $years = floor($date_diff / (365 * 60 * 60 * 24));
                                $months = floor(($date_diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
                                $date_difference = $years . ".$months";

                                // Set AnniversaryDate if exist print date otherwise print N/A.
                                $AnniversaryDate = $value_user_accounts["uacc_anniversary_dt"];
                                if ($AnniversaryDate) {
                                    $Anniversary = date('d F, Y', strtotime($AnniversaryDate));
                                } else {
                                    $Anniversary = "NA";
                                }
                                //birthdate
                                $BirthDate = $value_user_accounts["uacc_dob"];
                                if ($BirthDate) {
                                    $birthdate = date('d F, Y', strtotime($BirthDate));
                                }

                                //set designation date if exist print date otherwise print joining date.
                                $uacc_ext_designation_list = $value_user_accounts['uacc_ext_designation_list'];
                                $dignDecodeList = json_decode($uacc_ext_designation_list, true);
                                if (!empty($dignDecodeList)) {
                                    $get_desig_date = $dignDecodeList[0]['desig_date'];
                                } else {
                                    $get_desig_date = $joining_date;
                                }

                                $CurrenDate = date('Y-m-d');
                                $month = date("d F, Y", strtotime($get_desig_date));
                                $month_1 = new DateTime($get_desig_date);
                                $month_2 = new DateTime($CurrenDate);
                                $interval = $month_1->diff($month_2);
                                $diff_in_months = $interval->y * 12 + $interval->m;

                                $employeeInfo = "<table>
        <tr><td><b> User name <b></td><td>: " . ucwords($title) . "</td></tr>
        <tr><td><b> Reporting Manager </b></td><td>: " . $reporting_name . "</td></tr>
        <tr><td><b> Employee Status </b></td><td>: " . $getEmpStatus . "</td></tr>
        <tr><td><b> Department Name </b></td><td>: " . $value_user_accounts["dept_name"] . "</td></tr>
        <tr><td><b> Current Experience </b></td><td>: " . $value_user_accounts["current_experience"] . " Years" . "</td></tr>
        <tr><td><b> Experience in Org. </b></td><td>: " . $date_difference . " Years" . "</td></tr>
        <tr><td><b> Last Designation Upgrade </b></td><td>: " . $month . "<b> / </b>" . $diff_in_months . " Months" . "</td></tr></tr>
        <tr><td><b> Salary Class </b></td><td>: " . $salary_class . "</td></tr>
        <tr><td><b> HRM Card Id </b></td><td>: " . $value_user_accounts["hrm_card_id"] . "</td></tr>
        <tr><td><b> BirthDate / Marriage Anniversary Date </b></td><td>: " . $birthdate . " <b> / </b> " . $Anniversary . " </td></tr>
        </table>";

                                echo '<tr class="emp_user_tr_cls" data-id="' . $id . '" data-link="' . $temp_put_link . '" >';
                                echo "<td><a  data-id='" . $id . "' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22'></i></a>" . $num . "</td>";
                                //echo "<td>" . $value_user_accounts["uacc_email"] . "</a></td>";
                                echo "<td><a href='" . $temp_put_link . "'>" . $value_user_accounts["uacc_email"] . "</a></td>";
                                // echo "<td>" . ucwords($title) . "</td>";
                        
                                echo "<td>" . '<span data-popup="popover" title="<b>User Detail</b>" data-html="true" data-trigger="hover" data-placement="right"  data-content=" ' . $employeeInfo . ' ">' . ucwords($title) . "<span></td>";
                                // echo "<td><a data-popup='tooltip' class='copy-text ctext uuid' data-type='UUID' data-original-title='Copy UUID'>" . $value_user_accounts['uuid'] . "</a> </td>";
                                /*echo "<td>" . $value_user_accounts['dept_name'] . "</td>";*/
                                echo "<td>" . $value_user_accounts['desg_name'] . "</td>";
                                echo "<td>" . $user_group_str . "</td>";

                                echo "<td class='emp_join_date_display' data-order='" . strtotime($value_user_accounts["uacc_ext_join_date"]) . "'>" . date("M j,Y", strtotime($value_user_accounts["uacc_ext_join_date"])) . "</td>";
                                //echo "<td  class='text-center'><ul class='icons-list'>" . $suspend_str . "</ul></td>";
                                //echo "<td  class='text-center'><ul class='icons-list'>" . $active_str . "</ul></td>";
                                echo "<td class='text-left'><ul class='icons-list list_lcons_emp_list'>" . $active_str . $suspend_str . $edit_str . $delete_str . "</ul></td>";
                                echo '</tr>';
                                $num++;
                            }
                        }
                        ?>
    </tbody>
</table>
</div>


<!--Start Script for on check box check form submit for filter -->
<script type="text/javascript">  
    $(document).ready(function () {
        $("[name='user_status']").bootstrapSwitch({
          onSwitchChange: function(e, state) {
            if(state == false){
                $('#user_stage').val("inactive");
            }
            if(state == true){
                $('#user_stage').val("");   
            }
           $('#view_form').submit();
          }
        });

        $("[name='user_suspend_check']").bootstrapSwitch({
          onSwitchChange: function(e, state) {
           var user_status = $('#user_stage').val();
           if(state == false){
                $('#user_suspend').val("block");
            }
            if(state == true){
                $('#user_suspend').val("");   
            }
            $('#view_form').submit();
          }
        });

    });

    //on click UUID to Copy UUID
    $('body').on('click', '.emp_user_tr_cls .copy-text', function() {
        var copy_text_val = null;
        var data_type = $(this).attr('data-type');
        copy_text_val = $.trim($(this).text());
        var $temp = $('<input/>').attr({ type: 'text', value: copy_text_val, name: 'temp_copy_text', id: 'temp_copy_text', class: 'temp_copy_text' });
        $("#all_user_list").append($temp);
        $('#temp_copy_text').focus();
        $('#temp_copy_text').select();
        var successful = document.execCommand('copy');
        $('#temp_copy_text').remove();
        try {
            if(successful && copy_text_val) {
            show_stack('success',data_type+' Copied !');
            setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }else{ 
            show_stack('error','Unable to copy !');
            } 
        } catch (err) {
            show_stack('error',err);
        }
    });

 </script>
 <!--End script-->



<!-- for datatable code -->
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var user_unblock_btn = '<li><a href="javascript:;" title="Click here for unblock" class="color_green user_unblock"><i class="icon-checkmark4 theme-color font-lg" aria-hidden="true"></i></a></li>';
    var user_block_btn = '<li><a href="javascript:;" title="Click here for block" class="color_red user_block"><i class="icon-cross2 theme-color font-lg" aria-hidden="true"></i></a></li>';
    var user_intive_btn = '<li><a href="javascript:;" title="Click here for inactive" class="color_green user_inactive"><i class="icon-checkmark4 theme-color font-lg" aria-hidden="true"></i></a></li>'
    var user_active_btn = '<li><a href="javascript:;" title="Click here for active" class="color_red user_active"><i class="icon-cross2 theme-color font-lg" aria-hidden="true"></i></a></li>';

    $(document).ready(function () {
        $(".switch").bootstrapSwitch();

        var all_user_list = $('#all_user_list').DataTable({
            dom: '<"datatable-header"flB><"datatable-scroll"rt><"datatable-footer"ip><"clear">',
            buttons: [
            // {
            //     extend: 'excelHtml5',
            //     bom:true,
            //     title: 'Employees List',
            //     text: '<i class="fa fa-file-excel-o"></i>',
            //     titleAttr: 'Excel',
            //     exportOptions: {
            //         columns: [0,1,2,3,4,5],
            //     },
                
            // },
            
            // {
            //     extend: 'pdfHtml5',
            //     bom:true,
            //     title: 'Employees List',
            //     text: '<i class="fa fa-file-pdf-o"></i>',
            //     titleAttr: 'PDF',
            //     exportOptions: {
            //         columns: [0,1,2,3,4,5],
            //     },
            // }
        ],
            keys: true,
            "order": [[2, "asc"]],
            'iDisplayLength': 50,
            columnDefs: [{orderable: false, targets: [0,4,6]},{visible : true, targets : [5]}],
        });

        //Add serial no. to Data table
        /* var i;
            all_user_list.on( 'order.dt search.dt', function () {
            all_user_list.column(0).nodes().each( function (cell, j) {
                cell.innerHTML = j+1;
                all_user_list.cell(cell).invalidate('dom');
            } );
            } ).draw(); */
        //End Code

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                if (delete_table_select.attr("id") == "all_user_list") {
                                    all_user_list.row(delete_user_row).remove().draw(false);
                                }
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
        });
        $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });


//script for get Reporting Employee list
$('#all_user_list tbody').on('click', '.custom-arrow-link', function () {
    var emp_id = $(this).attr('data-id');
    var tr = $(this).closest('tr');
    var row = all_user_list.row( tr );
             
        if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        }else {// Open this row
            if (typeof emp_id != "undefined" && emp_id != null ) {
                var url = "<?php echo $cnt["url"]; ?>" + "getReportingUserList/";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {emp_id: emp_id},
                    beforeSend: function () {
                        $("#loading").show();
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined") {
                            if (returnData.is_success) {
                                if (typeof returnData.reporting_user != "undefined" && returnData.reporting_user != null ) {
                                    //Get reporting user name
                                    var tr_str = "";
                                    var report_user_fname = returnData.reporting_user.first_name;
                                    var report_ufname = report_user_fname.charAt(0).toUpperCase() + report_user_fname.substr(1).toLowerCase();
                                    var report_user_lname = returnData.reporting_user.last_name;
                                    var report_ulname = report_user_lname.charAt(0).toUpperCase() + report_user_lname.substr(1).toLowerCase();  
                                }  

                                if (typeof returnData.response != "undefined" && returnData.response != null && returnData.response.length > 0 ) {
                                    var inc = 1;
                                    $.each(returnData.response, function (i,v) {
                                        var firstName = v.first_name;
                                        var lastName =  v.last_name;
                                        var desg_name =  v.desg_name;
                                        tr_str += '<tr><td class="text-center">'+inc+'</td><td class="text-center">'+firstName.charAt(0).toUpperCase() + firstName.substr(1).toLowerCase() + " "+ lastName.charAt(0).toUpperCase() + lastName.substr(1).toLowerCase() +'</td><td class="text-center">'+desg_name +'</td></tr>';
                                        inc++;
                                    });
                                }else{
                                    var tr_str = '<tr><td colspan="3" class="text-center">As of now no any employees reporting to you</td></tr>';
                                }    
                                var store_record = '<div class="panel-body"><div class="col-lg-offset-3 col-md-offset-3 col-lg-6 col-md-6 col-sm-12 col-xs-12 report_div_cls"><p>You are reporting to: <b>'+ report_ufname +' '+report_ulname+'</b></p><p class="text-left">Employees reporting to you:</p><table class="table table-striped table-bordered dt-responsive report_tbl" cellspacing="0" width="100%"><thead><tr><th class="text-center">Sr No.</th><th class="text-center">Employee Name</th><th class="text-center">Designation</th></tr></thead><tbody>'+tr_str+'</tbody></table></div></div>';
                                //$(".report_tbl").css("border-top", "");
                                    row.child( store_record ).show();
                                    tr.addClass('shown');
                                    //$('div.slider', row.child()).slideDown();
                            } else {
                                /* var no_data = "<b><center>No any emplyee assign for this role</center></b>";
                                row.child( no_data ).show();
                                tr.addClass('shown'); */
                                //show_stack('warning',returnData.msg_string);
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {//return "error";
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {//return "complete";
                        $("#loading").hide();
                        $(this).removeAttr("disabled");
                    }
                });
            }
        }
});        

/*Script for block user*/
$('.user_block').on({
  'switchChange.bootstrapSwitch': function(e, state) {
    if(state == false){    
        $this = $(this);
        var selected_id = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null){

                swal({
                    title: "Are you sure you want to block employee?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                function(param){
                    if(param == false){
                        $("#user_block_"+selected_id).bootstrapSwitch('state', true);
                        return false;
                    }

                    var url = base_url + "user/put_block/" + selected_id;
                    $.ajax({
                        url: url,
                        type: "GET",
                        async:false,
                        beforeSend: function () {
                            //$(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            if (typeof returnData != "undefined"){
                                if (returnData.is_success){
                                    swal({
                                        title: "Employee blocked successfully!",
                                        confirmButtonColor: "#66BB6A",
                                        type: "success"
                                    }, function() {
                                    //location.reload(true);
                                    $("#user_block_"+selected_id).bootstrapSwitch("disabled",true);
                                });
                                   // $(".reactive_"+can_id_reactive).attr("disabled", true);
                                } else {
                                    show_stack('warning',returnData.msg_string);
                                }
                                $("#user_block_"+selected_id).bootstrapSwitch("disabled",true);
                            } else {
                                show_stack('error','Server encounter an error');
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                        },
                        complete: function () {
                            $(this).removeAttr("disabled");
                        }
                    });
                });
            }
    }//if condition end
}, 
});

/*Script for unblock employee*/
$('.user_unblock').on({
  'switchChange.bootstrapSwitch': function(e, state) {
    if(state == true){    
        $this = $(this);
        var selected_id = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null){

                    swal({
                        title: "Are you sure you want to unblock employee?",
                        type: "success",
                        showCancelButton: true,
                        confirmButtonColor: "#28a745",
                        confirmButtonText: "Yes",
                        cancelButtonText: "Cancel",
                        closeOnConfirm: false,
                    },
                        function(param){
                            if(param == false){
                                $("#user_unblock_"+selected_id).bootstrapSwitch('state', false);
                                return false;
                            }

                    var url = base_url + "user/put_unblock/" + selected_id;
                    $.ajax({
                        url: url,
                        type: "GET",
                        async:false,
                        beforeSend: function () {
                            //$(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            if (typeof returnData != "undefined"){
                                if (returnData.is_success){
                                    swal({
                                        title: "Employee unblocked successfully!",
                                        confirmButtonColor: "#66BB6A",
                                        type: "success"
                                    }, function() {
                                    //location.reload(true);
                                   // $("#user_block_"+selected_id).attr("disabled", true);
                                    $("#user_unblock_"+selected_id).bootstrapSwitch("disabled",true);
                                });
                                   // $(".reactive_"+can_id_reactive).attr("disabled", true);
                                } else {
                                    show_stack('warning',returnData.msg_string);
                                }
                                $("#user_unblock_"+selected_id).bootstrapSwitch("disabled",true);
                            } else {
                                show_stack('error','Server encounter an error');
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                        },
                        complete: function () {
                            $(this).removeAttr("disabled");
                        }
                    });
                });
           }
    }//if condition end
  }, //end state
});

/*Script for user active*/
$('.user_active').on({
          'switchChange.bootstrapSwitch': function(e, state) {
        if(state == true){    
            $this = $(this);
            var selected_id = $this.closest("tr").attr("data-id");
            var selected_row = $this.closest("tr");
            if (selected_id && selected_row){
                swal({
                    title: "Are you sure you want to active employee?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                function(param){
                    if(param == false){
                        $("#user_active_"+selected_id).bootstrapSwitch('state', false);
                        return false;
                    }
                    $(".sweet-alert").hide();
                    $(".sweet-alert").remove();
                    $(".sweet-overlay").css("display", "");
                    $("#body").removeClass("stop-scrolling");
                    $("#active_emp_modalbody #str_leave_uid").val( selected_id ); 
                    clearActiveElements();
                    getHrmsCardDetail(selected_id);
                });
            }
        }//if condition end
    }, //end state
});

/*script for user Inactive*/
//code start for index page inactive user with leave application date
var valid_res;
var selected_id_inactive = "";
$('.user_inactive').on({
          'switchChange.bootstrapSwitch': function(e, state) {
    selected_id_inactive = "";          
    if(state == false){
        $this = $(this);
        selected_id_inactive = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
        $(".emp_inactive_btn").attr("disabled", false);
        if (selected_id_inactive && selected_row){
            
               swal({
                    title: "Are you sure you want to inactive employee?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                function(param){
                    if(param == false){
                        $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                        return false;
                    }

                    $(".sweet-alert").hide();
                    $(".sweet-alert").remove();
                    $(".sweet-overlay").css("display", "");
                    $("#body").removeClass("stop-scrolling");
                    waitingDialog.show('Please Wait...');

                    var url = base_url + "user/getUserListofReportingEmp/";
                    var post_data = {
                        "id": selected_id_inactive,
                    };
                     $.ajax({
                        url: url,
                        type: "POST",
                        data: post_data,
                        cache: false,
                        //async: false,
                        beforeSend: function () {
                            //$(".emp_inactive_btn").attr('disabled', 'disabled');
                            waitingDialog.show('Please Wait...');
                        },
                        success: function (returnData) {
                            if (returnData  && returnData.is_success) {
                                if (returnData.data) {
                                    var userNames = [];
                                    $.each(returnData.data, function (i, item) {
                                        userNames.push("<li class='text-capitalize'>" + returnData.data[i].first_name + " " + returnData.data[i].last_name + "</li>");
                                    })
                                    $(".sa-button-container .cancel").click();
                                    $.confirm({
                                        title: 'First you have to change below employee reporting user',
                                        content: '<h3>Employees Names: </h3><ol type="1"> ' + userNames.join("") + "</ol>",
                                        type: 'red',
                                        typeAnimated: true,
                                        buttons: {
                                            ok: function () {
                                                $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                                            }
                                        }
                                    });
                                } else {
                                    clearInactiveElements();
                                    $(".sweet-alert").hide();
                                    $(".sweet-alert").remove();
                                    $(".sweet-overlay").css("display", "");
                                    $("#body").removeClass("stop-scrolling");
                                    $(".modal-body #str_leave_uid").val( selected_id_inactive ); 
                                    $('#user_inactive_popup').modal('show');
                                }
                            } else {
                                show_stack('error', 'Server encounter an error');
                                $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                                return false;
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error', 'Server encounter an error');
                        },
                        complete: function () {
                            waitingDialog.hide();
                            //$(".emp_inactive_btn").removeAttr("disabled");
                        }
                    });   


                });     
            }
         }//if condition end
          }, //end state
        });//on click checkbox
    });
//code start for index page inactive user with leave application date
    //inactive employee status
    $(".emp_inactive_btn").click(function () {
        $(this).prop('disabled', true);
        var valid_res = true;
        var next_inactive = false;
        var emp_leaving_date;
        var other_reason = null;
        var selected_id_inactive = $(".str_leave_uid").val();
        if (selected_id_inactive ){
            valid_res = checkInactiveValidation();
            if(valid_res){

                $("#user_inactive_popup").modal("hide");
                waitingDialog.show('Please Wait...');

                next_inactive = true;
                var url = base_url + "user/put_inactive/";
                emp_leaving_date = $('#emp_leaving_date').val();
                other_reason = $('#other_reason').val();
                var post_data = {
                    "id": selected_id_inactive,
                    "emp_leaving_date": emp_leaving_date,
                    "other_reason": other_reason,
                };
    
                $.ajax({
                    url: url,
                    type: "POST",
                    data: post_data,
                    cache: false,
                    //async:false,
                    beforeSend: function () {
                        $(".emp_inactive_btn").attr('disabled', 'disabled');
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined") {
                            if(typeof returnData.data !== "undefined" && returnData.data !== null){
                                // code here
                                var userNames = [];
                                $.each(returnData.data, function(i, item) {
                                    userNames.push("<li class='text-capitalize'>"+returnData.data[i].first_name+" "+returnData.data[i].last_name+"</li>");
                                })
                                $(".sa-button-container .cancel").click();
                                $.confirm({
                                    title: 'First you have to change below employee reporting user',
                                    content: '<h3>Employees Names: </h3><ol type="1"> '+userNames.join("")+"</ol>",
                                    type: 'red',
                                    typeAnimated: true,
                                    buttons: {
                                        ok: function () {
                                        $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                                        }
                                    }
                                });

                            } else{
                                if (returnData.is_success){

                                    if(returnData.pre_report_user == ""){
                                        //show_stack('success',returnData.msg_string);
                                        //window.setTimeout(function(){window.location.reload()}, 1000);
                                        swal({
                                            title: "Employee inactivated successfully!",
                                            confirmButtonColor: "#66BB6A",
                                            type: "success"
                                            }, function() {
                                            //location.reload(true);
                                            $("#user_inactive_"+selected_id_inactive).bootstrapSwitch("disabled",true);
                                        });
                                    }else{  

                                        var pre_first_name = returnData.pre_report_user.first_name;
                                        var pre_first_name = pre_first_name.charAt(0).toUpperCase() + pre_first_name.slice(1);

                                        var pre_last_name = returnData.pre_report_user.last_name;
                                        var pre_last_name = pre_last_name.charAt(0).toUpperCase() + pre_last_name.slice(1);

                                        var pre_report_fullname = pre_first_name + " "+pre_last_name;
                                        var s = "'s";
                                        $(".sa-button-container .cancel").click();
                                        $.confirm({
                                            title: 'Information!',
                                            content: 'This employee'+s+' reporting person is changed from '+pre_report_fullname+' to Admin !!!',
                                            buttons: {
                                                Ok: function () {
                                                    //show_stack('success',returnData.msg_string);
                                                    //window.setTimeout(function(){window.location.reload()}, 1000);
                                                    swal({
                                                            title: "Employee inactivated successfully!",
                                                            confirmButtonColor: "#66BB6A",
                                                            type: "success"
                                                        }, function() {
                                                        //location.reload(true);
                                                        $("#user_inactive_"+selected_id_inactive).bootstrapSwitch("disabled",true);
                                                    });
                                                },
                                            }
                                        });
                                        //window.setTimeout(function(){location.reload()},3000)
                                    }
                                    //End
                                    $this.hide();
                                    $this.remove();
                                } else {
                                    show_stack('error',returnData.msg_string);
                                    $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                                    return false;
                                }
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                            $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                            return false;
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                        //$(".emp_inactive_btn").removeAttr("disabled");
                    }
                });
            }else{
                //$("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
                return false;
            }
        }
    });

    $(document).ready(function(){
        var uri = window.location.toString();
        if (uri.indexOf("?") > 0) {
            var clean_uri = uri.substring(0, uri.indexOf("?"));
            window.history.replaceState({}, document.title, clean_uri);
        }
    });
</script>
<!-- /for datatable code -->
<script type="text/javascript" >
$("#selectall_check").uniform();
$(".excel_label_checkbox").uniform();  
$(document).on("click", "#selectall_check", function () {
    $(".excel_label_checkbox").prop('checked', $(this).prop("checked"));
    $('#selectall_check').uniform();
    $('.excel_label_checkbox').uniform();
    console.log($(".excel_label_checkbox").prop('checked', $(this).prop("checked")));
});

$(document).on("click", ".excel_label_checkbox", function () {
    if(false == $(this).prop("checked")){
        $("#selectall_check").prop('checked', false); 
        $('#selectall_check').uniform();
        $('.excel_label_checkbox').uniform();
    }
    if ($('.excel_label_checkbox:checked').length == $('.excel_label_checkbox').length ){
        $("#selectall_check").prop('checked', true);
        $('#selectall_check').uniform();
        $('.excel_label_checkbox').uniform();
    }
});

//dom ready handler
jQuery(function ($) {
    //form submit handler
    $('#form_popup_excel_export').submit(function (e) {
        //check atleat 1 checkbox is checked
        if (!$('.excel_label_checkbox').is(':checked')) {
            //prevent the default form submit if it is not checked
            $(".alert.bg-danger").remove();
            show_stack('error','Please select any field');
            return false;
            e.preventDefault();
        }else{
            $("#priv_export_excel_modal").modal('hide');
        }
    })
});


$( document ).ready(function() {
    $('#priv_export_excel_modal').on('hidden.bs.modal', function () {
        $("#selectall_check").prop('checked', false);
        $(".excel_label_checkbox").prop('checked', false);
        $('.selectall_check').uniform();
        $('.excel_label_checkbox').uniform();
    });
});

$(document).on("click", ".excel_modal_button", function () {
    $("#selectall_check").prop('checked', false);
    $(".excel_label_checkbox").prop('checked', false);
    $('#selectall_check').uniform();
    $('.excel_label_checkbox').uniform();
});
</script>

<script>
//code start for index page inactive user with leave application date
var is_submit_inactive_btn = false;
$("#emp_leaving_date").datetimepicker({
    format: 'DD-MM-YYYY',
    widgetPositioning: {
        horizontal: "auto",
        vertical: "bottom"
    }
});
//for inactive modal
$('input[name="emp_leave_check"]').change(function () {
    if ($('input[name="emp_leave_check"]:checked').val() == '1') {
        $('#emp_leave_check_error').remove();
        $('#emp_leaving_date_error').remove();
        $('.leaving_date_div').slideDown();
        $('.other_reason_div').slideUp();
    }
    else {
        $('.leaving_date_div').slideUp();
        $('.other_reason_div').slideDown();
        $('#other_reason_error').remove();
        $('#emp_leave_check_error').remove();
        $("#emp_leaving_date").val("");
    }
});

$(document).on('change keyup blur', '#emp_leaving_date', function(){
    var date_val = $('#emp_leaving_date').val();
    if(date_val) {
        $('#emp_leaving_date_error').remove();
    }
});

$(document).on('change keyup blur', '#other_reason', function(){
    var other_val = $('#other_reason').val();
    if(other_val) {
        $('#other_reason_error').remove();
    }
});

/**Employee inactive jquery validation */
function checkInactiveValidation(){
    var currentIndex_valid = true;
    var docuemp_leave_checkment_needed = $('#emp_leave_check:checked').val();
    if (!$('#emp_leave_check:checked').val()) {
        $("#emp_leave_check_error").remove();
        $('#err_conta').after('<label id="emp_leave_check_error" class="validation-error-label">Please select employee leaving reason </label>');
        currentIndex_valid = false;
    }
    if ($('#emp_leave_check:checked').val() == 1) {
        if (!$('#emp_leaving_date').val()) {
            $("#emp_leave_check_error").remove();
            $("#emp_leaving_date_error").remove();
            $('#emp_leaving_date').after(' <label id="emp_leaving_date_error" class="validation-error-label">Please enter leaving date</label>');
            currentIndex_valid = false;
        }
    }else if($('#emp_leave_check:checked').val() == 2){
        if (!$('#other_reason').val()) {
            $("#other_reason_error").remove();
            $('#other_reason').after(' <label id="other_reason_error" class="validation-error-label">Please enter reason</label>');
            currentIndex_valid = false;
        }
    }
    if (currentIndex_valid == true){
        is_submit_inactive_btn = true;
        $(".emp_inactive_btn").attr("disabled", true);
    }else{
        $(".emp_inactive_btn").attr("disabled", false);
    }
    return currentIndex_valid;
}

//inactive employee status
function clearInactiveElements(){
    $('.validation-error-label').remove();
    $("#emp_leave_check").prop('checked', false);
    $(".styled1").prop('checked', false);
    $("#uniform-emp_leave_check .checked").addClass('').removeClass("checked");
    $('#emp_leaving_date').val("");
    $('#other_reason').val("");
    $('.leaving_date_div').slideUp();
    $('.other_reason_div').slideUp();
}

//inactive employee status
function clearActiveElements(){
    $('.validation-error-label').remove();
    $('#emp_hrmcard_id').val('');
}

$(".styled1").uniform({
    radioClass: 'choice'
});

//inactive employee status
$('#user_inactive_popup').on('hidden.bs.modal', function () {
    var selected_id_inactive = $(".str_leave_uid").val();
    if (is_submit_inactive_btn == true){
        $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', false);
        return false;
    }else{
        $("#user_inactive_"+selected_id_inactive).bootstrapSwitch('state', true);
        return false;
    }
});

//on click row open new link expect last column, on last column click not work
$(document).ready(function(){
   $('#all_user_list tr').each(function(i,e){
      $(e).children('td:not(:last, :first)').click(function(){
      var inner_page_url = $(this).closest('tr').attr("data-link");
         if(inner_page_url){
            window.location = inner_page_url;
         }              
      });
   });
});
</script>
<script>
    $(document).ready(function(){
        $('.salary_amount_error').hide();
        $('.salary_class_error').hide();
    
        $('#ctc-status-id').click(function(){
            $('.salary_amount_error').hide();
            $('.salary_class_error').hide();
            var salaryAmountValue = $("#salary_amount").val();
            var offeredSalaryClassId = $("#offered_salary_class").attr("id");
            var offeredSalaryClassValue = $("#offered_salary_class").val();

            if(salaryAmountValue === '' && offeredSalaryClassValue === null){
                $('.salary_class_error').show();
                $('.salary_amount_error').show();
                return false;
            }
            if (salaryAmountValue === '') {
                $('.salary_amount_error').show();
                return false;
            } else {
                $('.salary_amount_error').hide();
            }
            if (offeredSalaryClassValue === null) {
                $('.salary_class_error').show();
                return false;
            } else {
                $('.salary_class_error').hide();
            }
            var selectedValue = $(this).val();
            var url = base_url + "user/ctc_onhand_ctc/";
            document.getElementById("net_amount_value").innerHTML = '';
            $.ajax({
                url: url, 
                type: 'POST', 
                data:{
                    salaryAmount: salaryAmountValue,
                    offeredSalaryClassValue: offeredSalaryClassValue, 
                },
                success: function(response){
                    response = JSON.parse(response);
                    document.getElementById("net_amount_value").innerHTML = response.net_amount;
                    
                },
                error: function(xhr, status, error){
                    console.error(xhr.responseText);
                }
            });
        });
        // $('#ctc-status-net-hand-id').click(function(){

        //     var salaryAmountValue = $("#salary_amount").val();
        //     var offeredSalaryClassId = $("#offered_salary_class").attr("id");
        //     var offeredSalaryClassValue = $("#offered_salary_class").val();


        //     if(salaryAmountValue === '' && offeredSalaryClassValue === null){
        //         $('.salary_class_error').show();
        //         $('.salary_amount_error').show();
        //         return false;
        //     }
        //     if (salaryAmountValue === '') {
        //         $('.salary_amount_error').show();
        //         return false;
        //     } else {
        //         $('.salary_amount_error').hide();
        //     }
        //     if (offeredSalaryClassValue === null) {
        //         $('.salary_class_error').show();
        //         return false;
        //     } else {
        //         $('.salary_class_error').hide();
        //     }

        //     var selectedValue = $(this).val();
        //     var url = base_url + "user/ctc_from_net_in_hand/";
        //     document.getElementById("net_amount_value").innerHTML = '';
        //     $.ajax({
        //         url: url, 
        //         type: 'POST', 
        //         data:{
        //             salaryAmount: salaryAmountValue,
        //             offeredSalaryClassValue: offeredSalaryClassValue, 
        //         },
        //         success: function(response){
        //             console.log('Received response:', response);
        //             response = JSON.parse(response);
        //             document.getElementById("net_amount_value").innerHTML = response.net_amount;
        //         },
        //         error: function(xhr, status, error){
        //             console.error(xhr.responseText);
        //         }
        //     });
        // });

        $('#offered_salary_class').on('select2:select', function (e) {
            $('.salary_class_error').hide();
        });

        $( "#salary_amount" ).on( "keyup keypress blur chang", function() {
            $('.salary_amount_error').hide();
        });

        $("#closeModalBtn_CTC").on("click", function() {
            $("#net_amount_value").empty();   
            $('#offered_salary_class').val(null).trigger('change');
            $("#form_popup_CTC_calculation")[0].reset();
        });
    });
</script>