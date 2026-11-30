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
	$child = NULL;
	$is_cnt_settings = TRUE;
}

$get_department_list = array();
if (isset($output_data["get_department_list"]) && !empty($output_data["get_department_list"])) {
	$get_department_list = $output_data["get_department_list"];
}
echo '<script type="text/javascript">';
echo 'var get_department_list=' . json_encode($get_department_list) . ';';
if ($is_update) {
	echo 'var update_id="' . $update_data["desg_id"] . '";';
}
echo '</script>';
?>

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php
if ($is_update) {
	echo "<h2>" . "Update " . $cnt["short_title"] . " information" . "</h2>";
} else {
	echo "<h2>" . "Add " . $cnt["short_title"] . " information" . "</h2>";
}
?>
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="dept_fk_id">Department <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select required="required" class="form-control" name="dept_fk_id" id="dept_fk_id">
                                        <?php
if (isset($get_department_list) && !empty($get_department_list) && count($get_department_list) > 0) {
	$user_group = set_value('dept_fk_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['dept_fk_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Department</option>";
	}
	foreach ($get_department_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['dept_id'])) ? "selected='selected'" : "") . "value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
	}
}
?>
                                    </select>
                                    <?php echo form_error('dept_fk_id'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('desg_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['desg_name'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="desg_name"><?php echo ucfirst($cnt["short_title"]); ?> Title <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="desg_name" name="desg_name"  type="text" required="required" class="form-control col-md-7 col-xs-12" />
                                    <?php echo form_error('desg_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('desg_desc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['desg_desc'] : NULL);
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="desg_desc"><?php echo ucfirst($cnt["short_title"]); ?> Description </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea rows="5" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Description Here" id="desg_desc" name="desg_desc" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('desg_desc'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="desg_fk_id">Parent <?php echo ucfirst($cnt["short_title"]); ?></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" name="desg_fk_id" id="desg_fk_id">
                                        <?php
if (isset($get_department_list) && !empty($get_department_list) && count($get_department_list) > 0) {
	$user_group = set_value('desg_fk_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['desg_fk_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Parent " . ucfirst($cnt["short_title"]) . "</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Parent " . ucfirst($cnt["short_title"]) . "</option>";
	}

	if ($is_update) {
		foreach ($get_department_list as $dept_key => $dept_value) {
			if (intval($dept_value["dept_id"]) == intval($update_data['dept_fk_id'])) {
				foreach ($dept_value["desg"] as $desg_key => $desg_value) {
					if (intval($update_data['desg_id']) != intval($desg_value['desg_id'])) {
						echo "<option " . ((isset($update_data['desg_fk_id']) && intval($update_data['desg_fk_id']) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
					}
				}
			}
		}
	}
}
?>
                                    </select>
                                    <?php echo form_error('desg_fk_id'); ?>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="ln_solid"></div>
                            <div class="form-group text-left">
                                <div class="col-md-12 col-sm-12 col-xs-12">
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

        $("#dept_fk_id").change(function () {
            var dept_fk_id = parseFloat($(this).val());

            //waitingDialog.show('Please Wait..', {dialogSize: 'sm'});
            var select_str = '<option selected="" disabled="" value="">Select Parent Designation</option>';
            if (typeof dept_fk_id !== "undefined" && dept_fk_id !== null) {
                if (typeof get_department_list !== "undefined" && get_department_list !== null && get_department_list.length > 0) {
                    get_department_list.forEach(function (item, index) {
                        if (parseInt(item["dept_id"]) === parseInt(dept_fk_id)) {
                            var child = item["desg"];
                            if (typeof child !== "undefined" && child !== null && child.length > 0) {
                                if (typeof update_id !== "undefined" && update_id !== null && update_id.length > 0) {
                                    child.forEach(function (child_item, child_index) {
                                        if (parseInt(update_id) != parseInt(child_item["desg_id"]))
                                        {
                                            select_str += '<option value="' + child_item["desg_id"] + '">' + child_item["desg_name"] + '</option>';
                                        }
                                    });
                                } else {
                                    child.forEach(function (child_item, child_index) {
                                        select_str += '<option value="' + child_item["desg_id"] + '">' + child_item["desg_name"] + '</option>';
                                    });
                                }


                            }
                        }
                        //demoP.innerHTML = demoP.innerHTML + "index[" + index + "]: " + item + "<br />";
                    });
                }
            }
            $("#desg_fk_id").html(select_str);
        });

    });
</script>