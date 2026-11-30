<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = $user_list = array();

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}

$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();
if ($is_admin) {
	$current_user_id = NULL;
}
//$user_list = get_report_to_uacc($current_user_id);
$quater_list = $this->config->item('app_settings_8');
if (isset($output_data, $output_data["users"]) && !empty($output_data["users"])) {
	$user_list = $output_data["users"];
}
$back = base_url() . "goal_setting";
?>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" autocomplete="off">
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="uacc_id">User Account<span class="required">*</span></label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <select class="select form-control" name="uacc_id" id="uacc_id" required="" data-parsley-required-message="Please select user account" tabindex="1" data-parsley-errors-container="#user-error" data-placeholder="Select User Account">
                                    <?php
if (isset($user_list) && !empty($user_list)) {
	$user_group = set_value('uacc_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select User Account</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select User Account</option>";
	}
	foreach ($user_list as $user) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
	}
}?>
                                    </select>
                                    <div id="user-error"></div>
                                    <?php echo form_error('uacc_id'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="quater">Quater<span class="required">*</span></label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <select class="select2_group form-control" name="quater" id="quater" required="" data-parsley-required-message="Please select quater" data-placeholder="Select Quater">
                                  <?php
$field_value = NULL;
if (isset($quater_list) && !empty($quater_list)) {
	$field_value = set_value('quater');
	if (!isset($field_value) || empty($field_value)) {
		$field_value = ($is_update ? $update_data['quater'] : NULL);
	}
	if (!(isset($field_value) && !empty($field_value))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Quater</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Quater</option>";
	}
	foreach ($quater_list as $quater) {
		echo "<option " . (intval($field_value) == intval($quater['DB_KEY']) ? "selected='selected'" : "") . "value='" . $quater['DB_KEY'] . "'>" . $quater['DB_KEY'] . ' - (' . implode(',', $quater['quarter_list']) . ')' . "</option>";
	}
}?>
                                    </select>
                                    <?php echo form_error('quater'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('goal_year');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['goal_year']) && !empty($update_data['goal_year'])) {
			$field_value = $update_data['goal_year'];
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_start_date">Year<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="goal_year"
                                           name="goal_year" type="text" required="required" data-parsley-required-message="Please select year"
                                           class="form-control col-md-7 col-xs-12 goal_year"/>
                                    <?php echo form_error('goal_year'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                            <?php
$field_value = NULL;
$temp_value = set_value('goal_description');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['goal_description']) && !empty($update_data['goal_description'])) {
			$field_value = $update_data['goal_description'];
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="goal_description">Description<span class="">*</span></label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <textarea name="goal_description" id="goal_description" class="form-control" rows="10"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('goal_description'); ?>
                                </div>
                            </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail" id="save_btn">Save</button>
                            <a  class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

<script type="text/javascript">
$(document).ready(function(){
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });
    $(".date_type").datetimepicker({
        format: 'MM/DD/YYYY',
    });
    var year = (new Date).getFullYear();
    $(".goal_year").datetimepicker({
        format: 'YYYY',
        useCurrent: false,
        minDate: new Date(year, 0, 1),
    });

    CKEDITOR.replace( 'goal_description', {
        // Define the toolbar groups as it is a more accessible solution.
        height: '300px',
        toolbarGroups: [
            { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
            { name: 'forms', groups: [ 'forms' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
            { name: 'links', groups: [ 'links' ] },
            { name: 'insert', groups: [ 'insert' ] },
            { name: 'styles', groups: [ 'styles' ] },
            { name: 'colors', groups: [ 'colors' ] },
            { name: 'tools', groups: [ 'tools' ] },
            { name: 'others', groups: [ 'others' ] },
            { name: 'about', groups: [ 'about' ] }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
       removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    });
});
</script>