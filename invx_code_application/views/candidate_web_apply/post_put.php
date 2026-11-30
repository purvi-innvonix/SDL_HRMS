<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018
$cnt_settings = $apply_for_list = array();
$is_cnt_settings = FALSE;

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"][0];
	$is_update = TRUE;
}

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$back = $cnt["url"] . "/";
$apply_for_list = get_apply_for_list();
$applicant_resume = $this->config->item("applicant_resume");
$applicant_status = $this->config->item("applicant_status");
?>
<style type="text/css">
    .panel-body{
        padding: 0 20px 93px;
    }
    .table > tbody#Experience > tr > td {
    padding: 3px 0px 3px 3px;
}
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
             <?php echo $child["full_title"] . " Information"; ?></span></h3>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading" style="padding: 0;"></div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
                    <div class="row pt-10">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_first_name">Status:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select required="required" data-parsley-required-message="Please select status" class="select" data-placeholder="Select Status" name="canda_status" id="canda_status" data-parsley-errors-container="#status-error">
                                            <?php
if (isset($applicant_status) && !empty($applicant_status) && count($applicant_status) > 0) {
    $user_group = set_value('canda_status');
    if (!isset($user_group) || empty($user_group)) {
        $user_group = ($is_update ? $update_data['canda_status'] : '2');
    }
    if (!(isset($user_group) && !empty($user_group))) {
        echo "<option value='' selected='selected' disabled='disabled'>Select Status</option>";
    }
    foreach ($applicant_status as $key => $value) {
        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
    }
}
?>
                                    </select>
                                    <?php echo form_error('canda_status'); ?>
                                    <div id="status-error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_apply_for">Apply For:<span class="required">*</span></label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select required="required" data-parsley-required-message="Please select apply for" class="select" data-placeholder="Select Apply For" name="canda_apply_for" id="canda_apply_for" data-parsley-errors-container="#apply_for-error">
                                            <?php
if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
    $user_group = set_value('canda_apply_for');
    if (!isset($user_group) || empty($user_group)) {
        $user_group = ($is_update ? $update_data['canda_apply_for'] : NULL);
    }
    if (!(isset($user_group) && !empty($user_group))) {
        echo "<option value='' selected='selected' disabled='disabled'>Select Apply For</option>";
    }
    foreach ($apply_for_list as $key => $value) {
        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['car_id'])) ? "selected='selected'" : "") . "value='" . $value['car_id'] . "'>" . $value['car_name'] . "</option>";
    }
}
?>
                                        </select>
                                        <?php echo form_error('canda_apply_for'); ?>
                                        <div id="apply_for-error"></div>
                                    </div>
                                </div>
                            </div>
                    </div>
                	<div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h4 class="no-margin">Basic Information</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_first_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_first_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_first_name">First Name:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="canda_first_name" name="canda_first_name"  type="text" required="required" data-parsley-required-message="Please enter first name" class="form-control" onkeypress="return isChar(event)" maxlength="25"/>
                                    <?php echo form_error('canda_first_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_last_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_last_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_last_name">Last Name:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="canda_last_name" name="canda_last_name"  type="text" required="required" data-parsley-required-message="Please enter last name" class="form-control" onkeypress="return isChar(event)" maxlength="25"/>
                                    <?php echo form_error('canda_last_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_email');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_email'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_email">E-mail:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="canda_email" name="canda_email"  type="email" class="form-control"  required="required" data-parsley-required-message="Please enter email address" data-parsley-type-message="Please enter a valid email id"/>
                                    <?php echo form_error('canda_email'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_contact_number');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_contact_number'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_contact_number">Contact Number:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon">+91</span>
                                        <input value="<?php echo $field_value; ?>" id="canda_contact_number" name="canda_contact_number"  type="text"  class="form-control"  required="required" data-parsley-required-message="Please enter contact number" data-parsley-maxlength="10" data-parsley-maxlength-message="Maximum 10 digits allowed" data-parsley-errors-container="#contact-error" onkeypress="return isNumberCheck(event)"/>
                                    </div>
                                    <?php echo form_error('canda_contact_number'); ?>
                                    <div id="contact-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                            <?php
$field_value = NULL;
$temp_value = set_value('canda_gender');
if (isset($temp_value) && !empty($temp_value)) {
    $field_value = $temp_value;
} else {
    $field_value = ($is_update ? $update_data['canda_gender'] : NULL);
}
?>
                                <label for="gender" class="control-label col-md-3 col-sm-3 col-xs-12">Gender:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <label class="radio-inline">
                                        <input type="radio" name="canda_gender" required="required" data-parsley-required-message="Please select gender" data-parsley-errors-container="#gender-error"  class="styled" <?=(strtoupper($field_value)==strtoupper('male') ? 'checked="checked"' : '')?> value="male">
                                        Male
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="canda_gender" required="required" data-parsley-required-message="Please select gender" data-parsley-errors-container="#gender-error"  class="styled" <?=(strtoupper($field_value)==strtoupper('female') ? 'checked="checked"' : '')?> value="female">
                                        Female
                                    </label>
                                    <?php echo form_error('canda_gender'); ?>
                                    <div id="gender-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
								<?php
$field_value = NULL;
$temp_value = set_value('canda_current_location');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_current_location'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_current_location">Current Location:</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
	                                <input value="<?php echo $field_value; ?>" id="canda_current_location" name="canda_current_location"  type="text" data-parsley-required-message="Please enter current location" class="form-control"/>
                                    <?php echo form_error('canda_current_location'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_linkedin_profile');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_linkedin_profile'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_linkedin_profile">Linkedin Profile:</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                	<input value="<?php echo $field_value; ?>" id="canda_linkedin_profile" name="canda_linkedin_profile"  type="text"  class="form-control"/>
                                    <?php echo form_error('canda_linkedin_profile'); ?>
                                </div>
                            </div>
                            <!--<div class="form-group">
                                <?php
// $field_value = NULL;
// $temp_value = set_value('canda_github_profile');
// if (isset($temp_value) && !empty($temp_value)) {
// 	$field_value = $temp_value;
// } else {
// 	$field_value = ($is_update ? $update_data['canda_github_profile'] : NULL);
// }
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_github_profile">Github Profile</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                	<input value="<?php //echo $field_value; ?>" id="canda_github_profile" name="canda_github_profile"  type="text"  class="form-control"/>
                                    <?php //echo form_error('canda_github_profile'); ?>
                                </div>
                            </div>-->
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_message');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_message'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_message">Message:</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                	<textarea id="canda_message" name="canda_message" class="form-control"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('canda_message'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_resume');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['canda_resume'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_resume">Resume:<span class="required">*</span></label>
                                <div class="control-label col-md-8 col-sm-8 col-xs-12">
                                    
                                    <?php if($is_update && (isset($field_value) && !empty($field_value))){
                                            if(file_exists($applicant_resume . $field_value)){?>
                                                <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>
                                                <label class="control-label">Download</label><a href="<?=base_url() .$applicant_resume . $field_value?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a>
                                    <?php   }else{
                                            
                                            $canda_aws_folder = $update_data['canda_aws_folder'];
                                            $aws_file_url = "candidate/web_applicant/get_aws_file/".$canda_aws_folder.$field_value;
                                    ?>          
                                     <input type="file" name="canda_resume" id="canda_resume"  accept=".pdf,.doc,.docx">
                                    <div class="help-block">(Allowed file extentions: pdf,doc,docx)</div>
                                    <div id="resume-errors"></div>
                                    <?php echo form_error('canda_resume'); ?>
                                                <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>
                                                <label class="control-label">Download</label><a href="<?php echo site_url($aws_file_url); ?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a>
                                    <?php   } ?>
                                    <?php }else{ ?>
                                        <input type="file" name="canda_resume" id="canda_resume"  accept=".pdf,.doc,.docx" required="required" data-parsley-required-message="Please select resume" data-parsley-errors-container="#resume-errors">
                                        <div class="help-block">(Allowed file extentions: pdf,doc,docx)</div>
                                        <div id="resume-errors"></div>
                                        <?php echo form_error('canda_resume'); ?>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('canda_comments');
if (isset($temp_value) && !empty($temp_value)) {
 $field_value = $temp_value;
} else {
 $field_value = ($is_update ? $update_data['canda_comments'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_comments">Comments:</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea id="canda_comments" name="canda_comments" class="form-control"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('canda_comments'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    	<div class="col-xs-12">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <h4 class="no-margin">Apply Job Information</h4>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_relevant_exp_year">Experience:<span class="required">*</span></label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-6">
                                                <select class="select" data-parsley-required-message="Please select experience year" required="required" data-placeholder="Year" name="canda_relevant_exp_year" id="canda_relevant_exp_year" data-parsley-errors-container="#exp_year-error">
                                                    <?php
                                                $designation_list = $this->config->item("app_settings_3");
                                                if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                                    $user_group = set_value('canda_relevant_exp_year');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        echo $user_group = ($is_update ? $update_data['canda_relevant_exp_year'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Year</option>";
                                                    foreach ($designation_list as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                                ?>
                                                </select>
                                                <?php echo form_error('canda_relevant_exp_year'); ?>
                                                <div id="exp_year-error"></div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6">
                                                <select class="select" required="required" data-parsley-required-message="Please select experience month" data-placeholder="Month" name="canda_relevant_exp_month" id="canda_relevant_exp_month" data-parsley-errors-container="#exp_month-error">
                                            <?php
                                                $designation_list = $this->config->item("app_settings_4");
                                                if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                                    $user_group = set_value('canda_relevant_exp_month');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['canda_relevant_exp_month'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Month</option>";
                                                    foreach ($designation_list as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                                ?>
                                                </select>
                                                <?php echo form_error('canda_relevant_exp_month'); ?>
                                                <div id="exp_month-error"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('canda_current_ctc');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                     $field_value = $temp_value;
                                    } else {
                                     $field_value = ($is_update ? $update_data['canda_current_ctc'] : NULL);
                                    }
                                    ?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_current_ctc">Current CTC:</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="canda_current_ctc" name="canda_current_ctc"  type="text"  class="form-control"/>
                                        <?php echo form_error('canda_current_ctc'); ?>
                                    </div>
                                </div>   
                                <div class="form-group">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('canda_expected_ctc');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                     $field_value = $temp_value;
                                    } else {
                                     $field_value = ($is_update ? $update_data['canda_expected_ctc'] : NULL);
                                    }
                                    ?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_expected_ctc">Expected CTC:</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="canda_expected_ctc" name="canda_expected_ctc"  type="text"  class="form-control"/>
                                        <?php echo form_error('canda_expected_ctc'); ?>
                                    </div>
                                </div>   
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <h4 class="no-margin">Interview Information</h4>
                                <div class="form-group">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('canda_interview_date');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['canda_interview_date']) && !empty($update_data['canda_interview_date'])) {
                                                $canda_interview_date = new DateTime($update_data['canda_interview_date']);
                                                $field_value = $canda_interview_date->format("d/m/Y");
                                            }
                                        }
                                    }
                                    ?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_interview_date">Interview Date:</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="canda_interview_date" name="canda_interview_date"  type="text"  class="form-control" data-parsley-required-message="Please select interview date"/>
                                        <?php echo form_error('canda_interview_date'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('canda_interview_time');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['canda_interview_time']) && !empty($update_data['canda_interview_time'])) {
                                                $canda_interview_time = new DateTime($update_data['canda_interview_time']);
                                                $field_value = $canda_interview_time->format("g:i A");
                                            }
                                        }
                                    }
                                    ?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_interview_time">Interview Time:</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="canda_interview_time" name="canda_interview_time"  type="text"  class="form-control" data-parsley-required-message="Please select interview time"/>
                                        <?php echo form_error('canda_interview_time'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="canda_notice_period">Notice Period:</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="canda_notice_period" id="canda_notice_period">
                                            <option disabled="true" selected>Select Notice Period</option>
                                    <?php
$field_value = NULL;
$temp_value = set_value('canda_notice_period');
if (isset($temp_value) && !empty($temp_value)) {
$field_value = $temp_value;
} else {
$field_value = ($is_update ? $update_data['canda_notice_period'] : NULL);
}

$data_list = $this->config->item("notice_period");
if (isset($data_list) && !empty($data_list) && count($data_list) > 0) {

foreach ($data_list as $key => $value) {
    echo "<option value='" . $value['key'] . "' ".($field_value == $value['key'] ? 'selected': '').">" . $value['value'] . "</option>";
}
}
?>
                                        </select>
                                        <?php echo form_error('canda_notice_period'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           	<button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });

    var start = new Date();
    start.setFullYear(start.getFullYear() - 70);
    var end = new Date();
    end.setFullYear(end.getFullYear() - 18);

    $("#canda_interview_date").datetimepicker({
        format: 'DD/MM/YYYY',
    });
    $("#canda_interview_time").datetimepicker({
        format: 'LT',
    });
});

$(document).ready(function () {
    $( "#canda_relevant_exp_year" ).change(function() {
        var val = $(this).val();
        if(val != ""){
            $("#exp_year-error").remove();
        }
    });
    $( "#canda_relevant_exp_month" ).change(function() {
        var val = $(this).val();
        if(val != ""){
            $("#exp_month-error").remove();
        }
    });
    $( "#canda_apply_for" ).change(function() {
        var val = $(this).val();
        if(val != ""){
            $("#apply_for-error").remove();
        }
    });
});
//only number allowed to enter
function isNumberCheck(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        $("#contact-no-error").remove();
        $('#contact-error').html('<div class="text-error" id="contact-no-error">Only numeric value allowed</div>');
        return false;
    }
    $("#contact-no-error").remove();
    return true;
}
</script>