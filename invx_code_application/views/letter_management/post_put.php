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
$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"] : NULL);
$attribute_list = ((isset($output_data["attribute_list"]) && !empty($output_data["attribute_list"])) ? $output_data["attribute_list"] : NULL);
$is_assets_available = ((isset($output_data["is_assets_available"]) && !empty($output_data["is_assets_available"])) ? $output_data["is_assets_available"] : FALSE);
$attribute_input_data = (($is_update && isset($update_data["letm_assets_attribute_value"]) && !empty($update_data["letm_assets_attribute_value"])) ? unserialize($update_data["letm_assets_attribute_value"]) : array());
$link = '';
if (isset($_SERVER['HTTP_REFERER'])) {
	$link = $_SERVER['HTTP_REFERER'];
}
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
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="letm_letr_id">Letter type<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select" name="letm_letr_id" id="letm_letr_id" required=""  data-parsley-errors-container="#user-error" data-parsley-required-message="Please select letter type"  <?php echo (($is_update) ? 'disabled=""' : NULL); ?> data-placeholder="Select Letter Type">
                                        <?php
$designation_list = (isset($output_data["letter_template_list"]) ? $output_data["letter_template_list"] : NULL);

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('letm_letr_id');

	if (!isset($user_group) || empty($user_group)) {
		if (isset($output_data["letter_template_data"]) && !empty($output_data["letter_template_data"])) {
			$user_group = $output_data["letter_template_data"]["letr_id"];
		}
	}
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['letm_letr_id'] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select letter type</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['letr_id'])) ? "selected='selected'" : "") . "value='" . $value['letr_id'] . "'>" . ucfirst($value['letr_title']) . "</option>";
	}
} else {
	echo "<option value='' >Select letter type</option>";
}
?>
                                    </select>
                                    <?php echo form_error('letm_letr_id'); ?>
                                    <div id="user-error"></div>
                                </div>
                            </div>
                            <?php
if (isset($output_data["letter_template_data"]) && !empty($output_data["letter_template_data"])) {
	?>
                                <div class="form-group">
                                    <?php
$field_value = NULL;
	$temp_value = set_value('letm_title');
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = ($is_update ? $update_data['letm_title'] : NULL);
	}
	?>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="letm_title">Letter title<span class="required">*</span>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="letm_title"  name="letm_title"  type="text" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter letter title"/>
                                        <?php echo form_error('letm_title'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="letm_uacc_id">User Account<span class="required">*</span></label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control select" name="letm_uacc_id" id="letm_uacc_id" required="required" data-parsley-required-message="Please select user account" data-placeholder="Select User Account">
                                            <?php
$get_user_active_short_list = get_user_active_short_list();

	if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
		$user_group = set_value('letm_uacc_id');
		if (!isset($user_group) || empty($user_group)) {
			$user_group = ($is_update ? $update_data['letm_uacc_id'] : NULL);
		}
		echo "<option  value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select attribute type</option>";
		foreach ($get_user_active_short_list as $key => $value) {
			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
		}
	} else {
		echo "<option value='' >Select attribute type</option>";
	}
	?>
                                        </select>
                                        <?php echo form_error('letm_uacc_id'); ?>
                                    </div>
                                </div>
                                <?php
}
?>
                        </div>
                    </div>
                    <?php
if ($is_assets_available && isset($assets_list) && !empty($assets_list) && count($assets_list) > 0) {
	if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
		$attribute_list_column_aatb_asst_id = array_column($attribute_list, "aatb_asst_id");
		foreach ($assets_list as $assets_list_key => $assets_list_value) {
			if (in_array($assets_list_value["asst_id"], $attribute_list_column_aatb_asst_id)) {
				?>
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="x_title">
                                                <h2><?php echo $assets_list_value["asst_title"]; ?></h2>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <?php
foreach ($attribute_list as $attr_key => $attr_value) {
					if (intval($assets_list_value["asst_id"]) === intval($attr_value["aatb_asst_id"])) {

						if (intval($attr_value["aatb_type"]) == 1) {

							$field_value = NULL;
							$temp_value = set_value(strval($attr_value["aatb_id"]));
							if (isset($temp_value) && !empty($temp_value)) {
								$field_value = $temp_value;
							} else {
								if ($is_update && isset($attribute_input_data) && !empty($attribute_input_data)) {
									foreach ($attribute_input_data as $post_key => $post_value) {
										if (intval($attr_value["aatb_id"]) === intval($post_value["field"])) {
											$field_value = strval($post_value["field_value"]);
										}
									}
								}
							}
							?>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="<?php echo strval($attr_value["aatb_id"]); ?>">
                                                                <?php echo $attr_value["aatb_title"]; ?>
                                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? '<span class="required">*</span>' : NULL); ?>
                                                            </label>

                                                            <input
                                                                value="<?php echo $field_value; ?>"
                                                                id="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                                name="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                                type="text"
                                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? 'required="required"' : NULL); ?>
                                                                class="form-control" />
                                                                <?php echo form_error(strval($attr_value["aatb_id"])); ?>
                                                        </div>
                                                    </div>
                                                    <?php
}
					}
				}
				?>
                                    </div>
                                    <?php
}
		}
	}
}
?>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $link; ?>'">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>

<!-- for datatable code -->

<script type="text/javascript">

$(document).ready(function () {

    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });
    $("#letm_letr_id").change(function (event) {
        location.href = "<?php echo $child["url"]; ?>" + $("#letm_letr_id").val();
    });
});
</script>
<!-- /for datatable code -->
