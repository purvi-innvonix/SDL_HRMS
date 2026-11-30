<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;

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

$designation_list = get_designation_list();
$user_list = get_user_active_short_list();
$back = base_url() . "kra/rating/";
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
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading"></div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="desg_id">Designation<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="select2_group select form-control" name="desg_id" id="desg_id" required=""  data-parsley-required-message="Please select designation" data-parsley-errors-container="#desg-error" data-placeholder="Select Designation">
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
                                    <div id="desg-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="uacc_id">User Account<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="select2_group select form-control" name="uacc_id" id="uacc_id" required=""  data-parsley-required-message="Please select user account" data-parsley-errors-container="#user-error" data-placeholder="Select User Account">
                                    <?php
if (isset($user_list) && !empty($user_list)) {
	$user_group = set_value('uacc_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select User</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select User</option>";
	}
	foreach ($user_list as $user) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
	}
}?>
                                    </select>
                                    <?php echo form_error('uacc_id'); ?>
                                     <div id="user-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('till_user_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['till_user_date']) && !empty($update_data['till_user_date'])) {
			$till_user_date = new DateTime($update_data['till_user_date']);
			$field_value = $till_user_date->format("d/m/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="leav_start_date">Till User Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="till_user_date"
                                           name="till_user_date" type="text" required="required" data-parsley-required-message="Please select till user date"
                                           class="form-control col-md-7 col-xs-12 date_type"  placeholder="Till User Date"/>
                                    <?php echo form_error('till_user_date'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('till_manager_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['till_manager_date']) && !empty($update_data['till_manager_date'])) {
			$till_manager_date = new DateTime($update_data['till_manager_date']);
			$field_value = $till_manager_date->format("d/m/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="leav_start_date">Till Manager Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="till_manager_date"
                                           name="till_manager_date" type="text" required="required" data-parsley-required-message="Please till manager date"
                                           class="form-control col-md-7 col-xs-12 date_type" placeholder="Till Manager Date"/>
                                    <?php echo form_error('till_manager_date'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('month_year');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['month_year']) && !empty($update_data['month_year'])) {
			$month_year = new DateTime($update_data['month_year']);
			$field_value = $month_year->format("m/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="leav_start_date">Month<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="month_year"
                                           name="month_year" type="text" required="required" data-parsley-required-message="Please select month"
                                           class="form-control col-md-7 col-xs-12 month_year" placeholder="Month"/>
                                    <?php echo form_error('month_year'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <button type="submit" class="btn btn-success" name="basic_detail" id="save_btn">Save</button>
                        <a class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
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
    $(".date_type").datetimepicker({
        format: 'DD/MM/YYYY',
    });
    $(".month_year").datetimepicker({
        format: 'MM/YYYY',
    });
});
</script>