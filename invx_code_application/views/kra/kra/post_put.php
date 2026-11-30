<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = array();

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

$designation_list = get_designation_list();
?>

<?php //echo validation_errors();?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading"></div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id">Designation<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="select2_group select form-control" name="desg_id" id="desg_id" required="" data-parsley-required-message="Please select designation" data-placeholder="Select Designation">
                                                <?php
if (isset($designation_list) && !empty($designation_list)) {
	$user_group = set_value('desg_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['desg_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Designation</option>";
	}
	foreach ($designation_list as $designation) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($designation['desg_id'])) ? "selected='selected'" : "") . "value='" . $designation['desg_id'] . "'>" . $designation['desg_name'] . "</option>";
	}
}?>
                                    </select>
                                    <?php echo form_error('desg_id'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="sheet_title">Sheet Title<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <?php
$field_value = NULL;
$temp_value = set_value('sheet_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['sheet_title'] : NULL);
}
?>
                                    <input type="text" class="form-control" name="sheet_title" id="sheet_title" value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter sheet title">
                                    <?php echo form_error('sheet_title'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <button type="submit" class="btn btn-success" name="basic_detail" id="save_btn">Save</button>
                        <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });
});
</script>