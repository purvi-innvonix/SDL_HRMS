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
$app_settings_8 = $this->config->item("app_settings_8");
$back = base_url() . "leave/leave_quarter/";
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : ucwords($cnt["full_title"])); ?>
            </span></h3>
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
                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12">Quarter Year
                                    <span class="required">*</span>
                                </label>
                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $this->input->get('quarter_title'); ?>"
                                           type="text" class="form-control col-md-7 col-xs-12"
                                           readonly="readonly"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hldm_title">User
                                    Account<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo ($is_update ? $update_data[0]['first_name'] . " " . $update_data[0]['last_name'] : NULL); ?>"
                                           id="first_name" name="first_name"
                                           type="text" required="required" class="form-control col-md-7 col-xs-12"
                                           readonly="readonly"/>
                                    <?php echo form_error('first_name'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="leaq_sick_leave">
                                    Quarter Year Sick Leave
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo ($is_update ? $update_data[0]['leaq_sick_leave'] : NULL); ?>"
                                           id="leaq_sick_leave" name="leaq_sick_leave"
                                           type="text" required="required" data-parsley-required-message="Please enter sick leave" class="form-control col-md-7 col-xs-12"
                                    />
                                    <?php echo form_error('leaq_sick_leave'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('leaq_sick_apply_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data[0]['leaq_sick_apply_date']) && !empty($update_data[0]['leaq_sick_apply_date'])) {
			$leaq_sick_apply_date = new DateTime($update_data[0]['leaq_sick_apply_date']);
			$field_value = $leaq_sick_apply_date->format("m/Y");
		}
	}
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="leaq_sick_apply_date">Sick
                                    leave apply
                                    Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="leaq_sick_apply_date"
                                           name="leaq_sick_apply_date" type="text" required="required" data-parsley-required-message="Please enter sick leave apply date"
                                           class="form-control col-md-7 col-xs-12 date_type"/>
                                    <?php echo form_error('leaq_sick_apply_date'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
$i = 0;
foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
	?>
                    <div class="page-header page-header-default">
                        <div class="page-header-content">
                            <div class="page-title">
                                <h3><span class="text-semibold">
                                   <?php echo "Quarter " . ($i + 1); ?>
                                </span></h3>
                         </div>
                        </div>
                    </div>

                        <div class="row">
                            <div class="page-title">

                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <?php
foreach ($app_s8_value["quarter_list"] as $quarter_key => $quarter_value) {
		$update_quarter_key = "leaq_m" . ($quarter_key + 1);
		$input_quarter_key = strval($app_s8_value["DB_KEY"] . "_" . $quarter_value);
		$input_quarter_dt = DateTime::createFromFormat("d/m/Y", "01/" . $quarter_value . "/" . $update_data[$i]["leaq_year"]);
		//$input_quarter_dt = $hldm_date->format("d/m/Y");
		?>
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
		$temp_value = set_value($input_quarter_key);
		if (isset($temp_value) && !empty($temp_value)) {
			$field_value = $temp_value;
		} else {
			$field_value = ($is_update ? $update_data[$i][$update_quarter_key] : NULL);
		}
		?>
                                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12"
                                               for="<?php echo $input_quarter_key; ?>">
                                            <?php echo $input_quarter_dt->format("F Y"); ?>
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>"
                                                   id="<?php echo $input_quarter_key; ?>"
                                                   name="<?php echo $input_quarter_key; ?>"
                                                   type="text" required="required" data-parsley-required-message="This field is required"
                                                   class="form-control col-md-7 col-xs-12"/>
                                            <?php echo form_error($input_quarter_key); ?>
                                        </div>
                                    </div>
                                    <?php
}
	?>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <?php

	$update_quarter_key = "leaq_max_leave";
	$input_quarter_key = strval($app_s8_value["DB_KEY"] . "_" . $update_quarter_key);
	$field_value = NULL;
	$temp_value = set_value($input_quarter_key);
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = ($is_update ? $update_data[$i][$update_quarter_key] : NULL);
	}
	?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="<?php echo $input_quarter_key; ?>">
                                        Available Leave
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>"
                                               id="<?php echo $input_quarter_key; ?>"
                                               name="<?php echo $input_quarter_key; ?>"
                                               type="text" required="required"
                                               data-parsley-required-message="Please enter available leave"
                                               class="form-control col-md-7 col-xs-12"/>
                                        <?php echo form_error($input_quarter_key); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php

	$update_quarter_key = "leaq_used_leave";
	$input_quarter_key = strval($app_s8_value["DB_KEY"] . "_" . $update_quarter_key);
	$field_value = NULL;
	$temp_value = set_value($input_quarter_key);
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = ($is_update ? $update_data[$i][$update_quarter_key] : NULL);
	}
	?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                           for="<?php echo $input_quarter_key; ?>">
                                        Total Used Leave
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>"
                                               id="<?php echo $input_quarter_key; ?>"
                                               name="<?php echo $input_quarter_key; ?>"
                                               type="text" required="required"
                                               data-parsley-required-message="Please enter total used leave"
                                               class="form-control col-md-7 col-xs-12"/>
                                        <?php echo form_error($input_quarter_key); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
$i += 1;
}
?>

                     <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                        </div>
                    </div>

                </form>
</div>


<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<!-- for datatable code -->

<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
        $(".date_type").datetimepicker({
            format: 'MM/YYYY',
        });

    });
</script>
<!-- /for datatable code -->
