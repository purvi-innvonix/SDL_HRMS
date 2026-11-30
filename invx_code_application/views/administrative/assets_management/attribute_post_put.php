<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$child = $cnt_settings['child'];
	$is_cnt_settings = TRUE;
}

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();

$back = $output_data["back_url"];
?>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('aatb_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['aatb_title'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="aatb_title">Attribute Title<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="aatb_title"  name="aatb_title"  type="text" required="required" data-parsley-required-message="Please enter attribute title" class="form-control col-md-7 col-xs-12" placeholder="Attribute Title" />
                            <?php echo form_error('aatb_title'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('aatb_user_key');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['aatb_user_key'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="aatb_user_key">Attribute User Key
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="aatb_user_key"  name="aatb_user_key"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Attribute User Key"/>
                            <?php echo form_error('aatb_user_key'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="aatb_type">Attribute Type<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="aatb_type" id="aatb_type" required="" data-placeholder="Select Attribute Type" data-parsley-required-message="Please enter attribute type">
                                <?php
$designation_list = $this->config->item("app_settings_11");

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('aatb_type');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['aatb_type'] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Attribute Type</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
} else {
	echo "<option value='' >Select attribute type</option>";
}
?>
                            </select>
                            <?php echo form_error('aatb_type'); ?>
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

    });
</script>
