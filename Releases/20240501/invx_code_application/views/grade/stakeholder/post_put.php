<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$holidays = array();
$type = null;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	if (isset($output_data['type']) && !empty($output_data['type'])) {
		$type = $output_data['type'];
	}
}
$is_update = FALSE;
$Leave_pending = FALSE;
$back = base_url();

if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
if (isset($output_data['back_url']) && !empty($output_data['back_url'])) {
	$back = $output_data['back_url'];
}
$is_admin = $this->auth->is_admin();
$user_list = get_user_active_short_list();
$grade_points = $this->config->item('grade');
$grade_points = $grade_points['points'];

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
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                    <?php if (!$is_update) {
	?>
                        <input type="hidden" name="type" value="<?=$type?>">
                        <?php
}?>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">User Account<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select2_group select form-control has-required" data-parsley-required-message="Please select user account" name="uacc_id" id="uacc_id" data-placeholder="Select User Account">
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
                            <?php echo form_error('uacc_id'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('grade_points');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['grade'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">Rating<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select name='grade_points' class="select2_group select form-control" data-placeholder="Rate User" data-parsley-required-message="Please select rate user">
                                <option value=''>Rate User</option>
                            <?php
$count = 1;
$length = count($grade_points);
foreach ($grade_points as $points) {
	echo "<option value='" . $points . "'" . ($points == $field_value ? 'selected' : '') . ">" . $points . ($count == 1 ? ' - Very Poor' : '') . ($count == $length ? ' - Excellent' : '') . "</option>";
	$count++;
}
?>
                            </select>
                            <?php echo form_error('grade_points'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['date']) && !empty($update_data['date'])) {
			$date = new DateTime($update_data['date']);
			$field_value = $date->format("d-m-Y");
		}
	}
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">Date</label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="date" name="date" type="text" class="form-control col-md-7 col-xs-12 date_type" placeholder="Date"/>
                            <?php echo form_error('date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('feedback');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['feedback'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="feedback">Feedback<span class="required">*</span></label>
                        <div class="col-md-6 col-sm-9 col-xs-12">
                            <textarea id="feedback" rows="5" name="feedback" type="text" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('feedback'); ?>
                        </div>
                    </div>
                    <div class="static-footer-btn sticky">
                        <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                        <a  class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(".date_type").datetimepicker({
            format: 'DD-MM-YYYY',
            //minDate:new Date(),
        });

        CKEDITOR.replace( 'feedback', {
            // Define the toolbar groups as it is a more accessible solution.
            height: '150px',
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