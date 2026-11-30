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
?>
<form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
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
        <div class="panel-heading border-bottom">
            <h4>Financial Information</h4>
        </div>
        <div class="panel">
            <div class="panel-body">
                                                <?php
if ($is_admin) {
	?>
                                <div class="form-group">
                                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="tds_uacc_id">User account <span class="required">*</span></label>
                                    <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="tds_uacc_id" id="tds_uacc_id" required="" data-placeholder="Select User Account" data-parsley-required-message="Please select user account">
                                            <?php
$designation_list = get_user_active_short_list();

	if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
		$user_group = set_value('tds_uacc_id');
		if (!isset($user_group) || empty($user_group)) {
			$user_group = ($is_update ? $update_data['tds_uacc_id'] : NULL);
		}
		if (!(isset($user_group) && !empty($user_group))) {
			echo "<option value='' selected='selected' disabled='disabled'>Select user account</option>";
		} else {
			echo "<option value='' disabled='disabled'>Select user account</option>";
		}
		foreach ($designation_list as $key => $value) {
			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . $value['first_name'] . " " . $value['last_name'] . "</option>";
		}
	}
	?>
                                        </select>
                                        <?php echo form_error('tds_uacc_id'); ?>
                                    </div>
                                </div>
                                <?php
}
?>
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="tds_financial_year">Financial year <span class="required">*</span></label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" name="tds_financial_year" id="tds_financial_year" required="" data-placeholder="Select Financial Year" data-parsley-required-message="Please select financial year">
                                        <?php
$designation_list = $output_data["tds_financial_year"];

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('tds_financial_year');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['tds_financial_year'] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select financial year</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['tds_id'])) ? "selected='selected'" : "") . "value='" . $value['tds_id'] . "'>" . $value['tds_financial_year_start'] . " - " . $value['tds_financial_year_end'] . "</option>";
	}
} else {
	echo "<option value='' >Select financial year</option>";
}
?>
                                    </select>
                                    <?php echo form_error('tds_financial_year'); ?>
                                </div>
                            </div>

            </div>
        </div>

<div class="panel-heading border-bottom">
    <h4>Deducted At Source</h4>
</div>
        <div class="panel">
            <div class="panel-body">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('tds_section1_80C');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section1_80C'] : NULL);
}
?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section1_80C">Section 80C
                    </label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="tds_section1_80C" name="tds_section1_80C"  type="text" class="form-control col-md-7 col-xs-12" />
                        <?php echo form_error('tds_section1_80C'); ?>
                    </div>
                </div>
                <div class="form-group">
                <?php
$field_value = NULL;
$temp_value = set_value('tds_section2_80ccc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section2_80ccc'] : NULL);
}
?>
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section2_80ccc">Section 80CCC
                </label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <input value="<?php echo $field_value; ?>" id="tds_section2_80ccc" name="tds_section2_80ccc"  type="text" class="form-control col-md-7 col-xs-12" />
                    <?php echo form_error('tds_section2_80ccc'); ?>
                </div>
            </div>
            <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('tds_section3_80d');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section3_80d'] : NULL);
}
?>
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section3_80d">Section 80D
                    </label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="tds_section3_80d" name="tds_section3_80d"  type="text" class="form-control col-md-7 col-xs-12" />
                        <?php echo form_error('tds_section3_80d'); ?>
                    </div>
                </div>

            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('tds_section4_hlp');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section4_hlp'] : NULL);
}
?>
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section4_hlp">Home loan premium
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="tds_section4_hlp" name="tds_section4_hlp"  type="text" class="form-control col-md-7 col-xs-12" />
                            <?php echo form_error('tds_section4_hlp'); ?>
                        </div>
                    </div>

                <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('tds_section5_hli');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section5_hli'] : NULL);
}
?>
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section5_hli">Home loan interest
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="tds_section5_hli" name="tds_section5_hli"  type="text" class="form-control col-md-7 col-xs-12" />
                            <?php echo form_error('tds_section5_hli'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('tds_section6_other');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['tds_section6_other'] : NULL);
}
?>
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tds_section6_other">Other </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea id="tds_section6_other" rows="3" name="tds_section6_other"  type="text" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('tds_section6_other'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
                    </div>

            </div>
            </div>
        </div>
 </form>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>

<script type="text/javascript">
                                        function cal_no_of_days() {
                                            var no_of_days = 0;
                                            var leav_start_date = $("#leav_start_date").val();
                                            var leav_end_date = $("#leav_end_date").val();
                                            var leav_type = $("#leav_type").val();
                                            if (typeof leav_start_date != "undefined" && leav_start_date != null && leav_start_date.length > 0 &&
                                                    typeof leav_end_date != "undefined" && leav_end_date != null && leav_end_date.length > 0) {
                                                leav_start_date = moment(leav_start_date, "DD/MM/YYYY");
                                                leav_end_date = moment(leav_end_date, "DD/MM/YYYY");
                                                var diff = leav_end_date.diff(leav_start_date, 'days', true);
                                                if (parseFloat(diff) > 0) {
                                                    no_of_days = diff;
                                                } else {
                                                    if (parseFloat(diff) == 0 && moment(leav_start_date).isSame(leav_end_date)) {
                                                        if (typeof leav_type != "undefined" && leav_type != null && leav_type.length > 0) {
                                                            if (parseInt(leav_type) == 1 || parseInt(leav_type) == 2) {
                                                                if (parseInt(leav_type) == 1) {
                                                                    no_of_days = 1;
                                                                } else {
                                                                    no_of_days = 0.5;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            $("#leav_no_of_days").val(no_of_days);
                                        }


                                        $(document).ready(function () {
                                            $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                                                var ok = $('.parsley-error').length === 0;
                                                $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                                            });

                                            $(".date_type").datetimepicker({
                                                format: 'DD/MM/YYYY',
                                            });
                                        });
</script>
