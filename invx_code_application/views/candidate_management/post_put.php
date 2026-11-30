<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = $cnt_child["cnt_1_2"];
	$is_cnt_settings = TRUE;
}

$interview_taken_user_list = array();
$apply_for_list = array();
if (isset($output_data["interview_taken_user_list"]) && !empty($output_data["interview_taken_user_list"])) {
	$interview_taken_user_list = $output_data["interview_taken_user_list"];
}
if (isset($output_data["apply_for_list"]) && !empty($output_data["apply_for_list"])) {
	$apply_for_list = $output_data["apply_for_list"];
}
?>



<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php
echo ($is_cnt_settings) ? ucwords($child["full_title"]) : NULL;
?>
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_title">
                <?php
if ($is_update) {
	echo "<h2>" . "Update " . $child["short_title"] . " information" . "</h2>";
} else {
	echo "<h2>" . "Add " . $child["short_title"] . " information" . "</h2>";
}
?>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Basic Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_first_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_first_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_first_name">First Name <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_first_name" name="cand_first_name"  type="text" required="required" data-parsley-required-message="Please enter first name" class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_first_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_middle_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_middle_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_middle_name">Middle Name
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_middle_name" name="cand_middle_name"  type="text" class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_middle_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_last_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_last_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_last_name">Last Name <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_last_name" name="cand_last_name"  type="text" required="required" data-parsley-required-message="Please enter last name" class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_last_name'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_email');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_email'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_email">E-mail</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_email" name="cand_email"  type="email" class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_email'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_contact_no_1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_contact_no_1'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_contact_no_1">Contact Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_contact_no_1" name="cand_contact_no_1"  type="text"  class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_contact_no_1'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('cand_contact_no_2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_contact_no_2'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_contact_no_2">Alternate Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_contact_no_2" name="cand_contact_no_2"  type="text"  class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('cand_contact_no_2'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h2>Apply Job Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_applied_for">Apply For <span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select required="required" class="form-control" data-placeholder="Select Apply For" data-parsley-required-message="Please select apply for" name="cand_applied_for" id="cand_applied_for">
                                                <?php
if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
	$user_group = set_value('cand_applied_for');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cand_applied_for'] : NULL);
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
                                            <?php echo form_error('cand_applied_for'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_level">Level <span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select required="required" data-parsley-required-message="Please select level" class="form-control" data-placeholder="Select Level" name="cand_level" id="cand_level">
                                                <?php
$designation_list = $this->config->item("app_settings_5");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('cand_level');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cand_level'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Level</option>";
	}
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                            </select>
                                            <?php echo form_error('cand_level'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cand_expectation');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_expectation'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_expectation">Expectation <span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input required="required" data-parsley-required-message="Please enter expectation" value="<?php echo $field_value; ?>" id="cand_expectation" name="cand_expectation"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cand_expectation'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h2>Past Job Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_exp_year">Experience Year</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control" data-placeholder="Select Experience Year" name="cand_exp_year" id="cand_exp_year">
                                                <?php
$designation_list = $this->config->item("app_settings_3");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('cand_exp_year');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cand_exp_year'] : NULL);
	}
	echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Year</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                            </select>
                                            <?php echo form_error('cand_exp_year'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_exp_month">Experience Month</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control" data-placeholder="Select Experience Month" name="cand_exp_month" id="cand_exp_month">
                                                <?php
$designation_list = $this->config->item("app_settings_4");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('cand_exp_month');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cand_exp_month'] : NULL);
	}
	echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Month</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                            </select>
                                            <?php echo form_error('cand_exp_month'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cand_ctc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_ctc'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_ctc">CTC</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cand_ctc" name="cand_ctc"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cand_ctc'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Interview Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cand_interview_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
			$cand_interview_date = new DateTime($update_data['cand_interview_date']);
			$field_value = $cand_interview_date->format("d/m/Y");
		}
	}
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_interview_date">Interview Date <span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cand_interview_date" name="cand_interview_date"  type="text" required="required" data-parsley-required-message="Please enter interview date" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cand_interview_date'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cand_interview_time');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
			$cand_interview_date = new DateTime($update_data['cand_interview_date']);
			$field_value = $cand_interview_date->format("g:i A");
		}
	}
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_interview_time">Interview Time <span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cand_interview_time" name="cand_interview_time"  type="text" required="required" data-parsley-required-message="Please enter interview time" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cand_interview_time'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cand_comment');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cand_comment'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_comment">Interview Comment</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <textarea id="cand_comment" name="cand_comment"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Comment"><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cand_comment'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_taken_by">Interview Taken By <span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select required="required" data-parsley-required-message="Please select interview taken by" class="form-control" data-placeholder="Select Interview Taken By" name="cand_taken_by" id="cand_taken_by">
                                                <?php
if (isset($interview_taken_user_list) && !empty($interview_taken_user_list) && count($interview_taken_user_list) > 0) {
	$user_group = set_value('cand_taken_by');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cand_taken_by'] : NULL);
	}
	echo "<option value='' disabled='disabled'  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Interview Taken By</option>";
	foreach ($interview_taken_user_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . $value['first_name'] . " " . $value['last_name'] . (isset($value['dept_name']) ? " - " . $value['dept_name'] : NULL) . "</option>";
	}
}
?>
                                            </select>
                                            <?php echo form_error('cand_taken_by'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2><?php echo ucfirst($child["short_title"]) . " Feedback"; ?></h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_basic_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_basic_skill">Basic Skill</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_basic_skill" name="cfbk_basic_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_basic_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_technical_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_technical_skill">Technical Skill</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_technical_skill" name="cfbk_technical_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_technical_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_knowledge_deepness');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_knowledge_deepness'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_knowledge_deepness">Knowledge Deepness
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_knowledge_deepness" name="cfbk_knowledge_deepness"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_knowledge_deepness'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_representation_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_representation_skill'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_representation_skill">Representation Skill</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_representation_skill" name="cfbk_representation_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_representation_skill'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_overall_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_overall_skill'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_overall_skill">Overall Skill</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_overall_skill" name="cfbk_overall_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_overall_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_relevent_work_exp');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_relevent_work_exp'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_relevent_work_exp">Relevent Work Exp.</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_relevent_work_exp" name="cfbk_relevent_work_exp"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_relevent_work_exp'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_communication_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_communication_skill'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_communication_skill">Communication Skill</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cfbk_communication_skill" name="cfbk_communication_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cfbk_communication_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_comment');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_comment'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_comment">Feedback Comment</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <textarea id="cfbk_comment" name="cfbk_comment"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Comment"><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cfbk_comment'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_is_technical');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['cfbk_is_technical'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_technical">
                                            Technical round
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <div class="checkbox">
                                                <input
                                                    type="checkbox"
                                                    name="cfbk_is_technical"
                                                    id="cfbk_is_technical"
                                                    class="flat"
                                                    <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?>
                                                    value="1" />
                                            </div>
                                            <?php echo form_error('cfbk_is_technical'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_is_practical');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['cfbk_is_practical'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical">
                                            Practical round
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <div class="checkbox">
                                                <input
                                                    type="checkbox"
                                                    name="cfbk_is_practical"
                                                    id="cfbk_is_practical"
                                                    class="flat"
                                                    <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?>
                                                    value="1" />
                                            </div>
                                            <?php echo form_error('cfbk_is_practical'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('cfbk_is_hr');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['cfbk_is_hr'] : NULL);
}
?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_hr">
                                            HR round
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <div class="checkbox">
                                                <input
                                                    type="checkbox"
                                                    name="cfbk_is_hr"
                                                    id="cfbk_is_hr"
                                                    class="flat"
                                                    <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?>
                                                    value="1" />
                                            </div>
                                            <?php echo form_error('cfbk_is_hr'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="ln_solid"></div>
                            <div class="static-footer-btn">
                                <div class="">
                                    <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                                    <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1");?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>

<script type="text/javascript">
                                        $(document).ready(function () {
                                            $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                                                var ok = $('.parsley-error').length === 0;
                                                $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                                            });

                                            $("#cand_interview_date").datetimepicker({
                                                format: 'DD/MM/YYYY',
                                            });
                                            $("#cand_interview_time").datetimepicker({
                                                format: 'LT',
                                            });


                                        });
</script>