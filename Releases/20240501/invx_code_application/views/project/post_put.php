<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$holidays = array();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$is_update = FALSE;
$Leave_pending = FALSE;

if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();
$back = $cnt["url"];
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
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('project_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['project_name']) && !empty($update_data['project_name'])) {
			$field_value = $update_data['project_name'];
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="project_name">Project Name<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="project_name"
                                           name="project_name" type="text" required="required"
                                           class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter project name"/>
                                    <?php echo form_error('project_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('project_description');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['project_description'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="project_description">Project Description<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea id="project_description" rows="5" name="project_description" type="text" required="" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter project description"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('project_description'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('project_start_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['project_start_date']) && !empty($update_data['project_start_date'])) {
			$project_start_date = new DateTime($update_data['project_start_date']);
			$field_value = $project_start_date->format("m/d/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="project_start_date">Project Start Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="project_start_date" name="project_start_date" type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" data-parsley-required-message="Please enter project start date"/>
                                    <?php echo form_error('project_start_date'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('project_expected_end_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['project_expected_end_date']) && !empty($update_data['project_expected_end_date'])) {
			$project_expected_end_date = new DateTime($update_data['project_expected_end_date']);
			$field_value = $project_expected_end_date->format("m/d/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="project_expected_end_date">Project Expected End Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="project_expected_end_date" name="project_expected_end_date" type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" data-parsley-required-message="Please enter project expected end date"/>
                                    <?php echo form_error('project_expected_end_date'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(".date_type").datetimepicker({
            format: 'MM/DD/YYYY',
        });

        $('#project_start_date').on("dp.change", function (e) {
            $('#project_expected_end_date').data("DateTimePicker").minDate(e.date);
        });
        $('#project_expected_end_date').on("dp.change", function (e) {
            $('#project_start_date').data("DateTimePicker").maxDate(e.date);
        });

        CKEDITOR.replace( 'project_description', {
            // Define the toolbar groups as it is a more accessible solution.
            height: '300px',
            toolbarGroups: [
                { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
                { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
                { name: 'editing', groups: [ 'find', 'selection', 'editing' ] },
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