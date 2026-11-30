<?php
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
        // echo '<pre>';
        // print_r($update_data);
        // var_dump($update_data);
        // foreach ($update_data as $key => $value) {
        //  echo $value->company_name;
        // }
        // exit;
    }
    
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["child"];
        $child = NULL;
        $is_cnt_settings = TRUE;
    }
    /*back*/
    $link = base_url() . "administrative/preference/organization";
    $logo_path_url = base_url() . $this->config->item("salary_logo_path");
    $get_designation_list = get_designation_list();
    
    // echo "<pre>";
    // print_r($output_data);
    foreach ($update_data as $key => $organization) {
        ?>
<style type="text/css">
    .static-footer-btn.sticky {
    width: calc(100% - 440px);
    }
    .control-label{
    text-align: right !important;
    }
    /* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($output_data["title"]) ? ucwords($output_data["title"]) : NULL; ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="preference_organization_form" class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'administrative/preference/organization_put'; ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_logo">Organization Logo<span class="required">*</span></label>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_logo');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_logo : NULL);
                                    }
                                    $logo_img_url = $logo_path_url . $field_value;
                                    ?>
                            <img src="<?php echo $logo_img_url; ?>" class="control-label col-lg-4 col-md-4 col-sm-12 col-xs-12" alt="" style="width: 140px!important;margin-top: 0px; padding-top: 0px;">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <input type='file' name="organization_logo" id="organization_logo" accept="image/*" value="<?php echo $field_value; ?>" title="Aspect Ratio: 326 * 85" placeholder="Logo"/>
                        </div>
                    </div>
                    <div class="help-block" style="margin-top: -7px;margin-bottom: 10px;">(Allowed file extentions: jpg, jpeg, png. Maximum size:1024 Kb, Maximum Ratio: 326 * 85, Minimum Ratio: 320 * 83)</div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="company_name">Company Name<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('company_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->company_name : NULL);
                                    }
                                    ?>
                            <input type="text" name="company_name" placeholder="Company Name" id="company_name" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('company_name'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="street_line_1">Street Line 1<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('street_line_1');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->street_line_1 : NULL);
                                    }
                                    ?>
                            <input type="text" name="street_line_1" placeholder="Street Line 1" id="street_line_1" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('street_line_1'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="street_line_2">Street Line 2<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('street_line_2');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->street_line_2 : NULL);
                                    }
                                    ?>
                            <input type="text" name="street_line_2" placeholder="Street Line 2" id="street_line_2" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('street_line_2'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="city">City<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('city');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->city : NULL);
                                    }
                                    ?>
                            <input type="text" name="city" placeholder="City" id="city" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('city'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="state">State<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('state');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->state : NULL);
                                    }
                                    ?>
                            <input type="text" name="state" placeholder="State" id="state" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('state'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="pin_code">Pin code<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('pin_code');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->pin_code : NULL);
                                    }
                                    ?>
                            <input type="number" name="pin_code" placeholder="Pin code" id="pin_code" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('pin_code'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_website">Website<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_website');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_website : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_website" placeholder="Website" id="organization_website" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_website'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="contact_number">Contact Number<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('contact_number');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->contact_number : NULL);
                                    }
                                    ?>
                            <input type="number" name="contact_number" placeholder="Contact Number" id="contact_number" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('contact_number'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="primary_email">Primary Email<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('primary_email');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->primary_email : NULL);
                                    }
                                    ?>
                            <input type="email" name="primary_email" placeholder="Primary Email" id="primary_email" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('primary_email'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="account_email">Account Email<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('account_email');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->account_email : NULL);
                                    }
                                    ?>
                            <input type="email" name="account_email" placeholder="Account Email" id="account_email" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('account_email'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="pan_card">PAN Card<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('pan_card');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->pan_card : NULL);
                                    }
                                    ?>
                            <input type="text" name="pan_card" placeholder="PAN card" id="pan_card" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('pan_card'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="gst_number">GST Number<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('gst_number');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->gst_number : NULL);
                                    }
                                    ?>
                            <input type="text" name="gst_number" placeholder="GST Number" id="gst_number" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('gst_number'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="service_tax_number">Service Tax Number<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('service_tax_number');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->service_tax_number : NULL);
                                    }
                                    ?>
                            <input type="text" name="service_tax_number" placeholder="Service Tax Number" id="service_tax_number" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('service_tax_number'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="ceo_stamp_sign">CEO Signature with Stamp<span class="required">*</span></label>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('ceo_stamp_sign');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->ceo_stamp_sign : NULL);
                                    }
                                    $ceo_stamp_sign = $logo_path_url . $field_value;
                                    ?>
                            <img src="<?php echo $ceo_stamp_sign; ?>" class="control-label col-lg-4 col-md-4 col-sm-12 col-xs-12" alt="" style="width: 140px!important;margin-top: 0px; padding-top: 0px;">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <input type='file' name="ceo_stamp_sign" id="ceo_stamp_sign" accept="image/*" value="<?php echo $field_value; ?>" title="Aspect Ratio: 170 * 80" placeholder="CEO Stamp Signature"/>
                        </div>
                    </div>
                    <div class="help-block" style="margin-top: -8px;margin-bottom: 10px;">(Allowed file extentions: jpg, jpeg, png. Maximum size:1024 Kb, Maximum Ratio: 170 * 90, Minimum Ratio: 130 * 70)</div>
                    <div class="page-header page-header-default" style="margin-bottom: 22px;">
                        <div class="page-header-content">
                            <div class="page-title">
                                <h3><span class="text-semibold">
                                    Bank Information
                                    </span>
                                </h3>
                                <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_bank_name">Bank Name<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_bank_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_bank_name : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_bank_name" placeholder="Bank Name" id="organization_bank_name" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_bank_name'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_bank_branch">Bank Branch<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_bank_branch');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_bank_branch : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_bank_branch" placeholder="Bank Branch" id="organization_bank_branch" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_bank_branch'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_account_number">Bank Account Number<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_account_number');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_account_number : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_account_number" placeholder="Bank Account Number" id="organization_account_number" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_account_number'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_ifsc_code">Bank IFSC Code<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_ifsc_code');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_ifsc_code : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_ifsc_code" placeholder="Bank IFSC Code" id="organization_ifsc_code" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_ifsc_code'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="organization_swift_code">Bank SWIFT Code<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('organization_swift_code');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->organization_swift_code : NULL);
                                    }
                                    ?>
                            <input type="text" name="organization_swift_code" placeholder="Bank SWIFT Code" id="organization_swift_code" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('organization_swift_code'); ?>
                        </div>
                    </div>

                    <div class="page-header page-header-default" style="margin-bottom: 22px;">
                        <div class="page-header-content">
                            <div class="page-title">
                                <h3><span class="text-semibold">
                                    HR Information
                                    </span>
                                </h3>
                                <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="hr_name">HR Name<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('hr_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->hr_name : NULL);
                                    }
                                    ?>
                            <input type="text" name="hr_name" placeholder="HR Name" id="hr_name" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('hr_name'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="hr_email">HR Email<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('hr_email');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->hr_email : NULL);
                                    }
                                    ?>
                            <input type="email" name="hr_email" placeholder="HR Email" id="hr_email" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('hr_email'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="hr_designation">HR Designation<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <select class="select" data-placeholder="Choose a Designation" name="hr_designation" id="hr_designation" tabindex="5">
                               <?php
                                $field_value = NULL;
                                if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
                                     $user_group = $organization->hr_designation;
                                     if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $organization->hr_designation : NULL);
                                     }
                                     if (!(isset($user_group) && !empty($user_group))) {
                                        echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
                                     } else {
                                        echo "<option value='' disabled='disabled'>Select Designation</option>";
                                     }
                                     foreach ($get_designation_list as $desg_key => $desg_value) {
                                        if (isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) {
                                           $field_value = $desg_value['desg_code'] . " - " . $desg_value['desg_name'];
                                        }
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
                                     }
                                }
                                ?>
                            </select>
                            <?php echo form_error('hr_designation'); ?>
                        </div>
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="hr_contact_no">Contact Number<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('hr_contact_no');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->hr_contact_no : NULL);
                                    }
                                    ?>
                            <input type="number" name="hr_contact_no" placeholder="HR Contact Number" id="hr_contact_no" class="form-control" value = "<?php echo $field_value; ?>">
                            <?php echo form_error('hr_contact_no'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="hr_stamp_sign">HR Signature with Stamp<span class="required">*</span></label>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <?php
                                $field_value = NULL;
                                    $temp_value = set_value('hr_stamp_sign');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $organization->hr_stamp_sign : NULL);
                                    }
                                    $hr_stamp_sign = $logo_path_url . $field_value;
                                    ?>
                            <img src="<?php echo $hr_stamp_sign; ?>" class="control-label col-lg-4 col-md-4 col-sm-12 col-xs-12" alt="" style="width: 140px!important;margin-top: 0px; padding-top: 0px;">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                            <input type='file' name="hr_stamp_sign" id="hr_stamp_sign" accept="image/*" value="<?php echo $field_value; ?>" title="Aspect Ratio: 170 * 80" placeholder="HR Stamp Signature"/>
                        </div>
                    </div>
                    <div class="help-block" style="margin-top: -8px;margin-bottom: 10px;">(Allowed file extentions: jpg, jpeg, png. Maximum size:1024 Kb, Maximum Ratio: 170 * 90, Minimum Ratio: 130 * 70)</div>

                    <div class="last-div" style="margin-bottom: 50px;"></div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php }?>
<script type="text/javascript">
    $(document).ready(function(){
    
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.organization").addClass("active");
    });
</script>