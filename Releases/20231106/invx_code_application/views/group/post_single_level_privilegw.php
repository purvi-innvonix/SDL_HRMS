<?php
$is_update = FALSE;
$update_data = array();

if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$privilege_data = $output_data["privilege_data"];
	$is_update = TRUE;
}
?>


<div class="page-title">
    <div class="title_left">
        <h3>Group Management</h3>
    </div>
</div>
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_title">
                <h2>Group Information</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <?php
if ($is_update) {
	echo "<a class='btn btn-danger' href='" . base_url() . "group/delete/" . $update_data["ugrp_id"] . "'>Remove</a>";
}
?>

                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <br />
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ugrp_name">Group Name<span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" placeholder="Group Name"  id="ugrp_name" name="ugrp_name" required="required" data-parsley-required-message="Please enter group name" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('ugrp_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['ugrp_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('ugrp_name'); ?>

                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ugrp_desc">Group Description<span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('ugrp_desc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['ugrp_desc'] : NULL);
}
?>
                                    <textarea rows="5" placeholder="Group Description" id="ugrp_desc" name="ugrp_desc" required="required" data-parsley-required-message="Please enter group description" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('ugrp_desc'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ugrp_admin">Group Admin</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <div class="checkbox">
                                        <?php
$field_value = FALSE;
$temp_value = set_value('ugrp_admin');
if (isset($temp_value) && !empty($temp_value) && intval($temp_value) === intval(1)) {
	$field_value = TRUE;
} else {
	$field_value = (($is_update) ? $update_data['ugrp_admin'] : FALSE);
}
?>
                                        <input type="checkbox" value="1" placeholder="Group Admin"  id="ugrp_admin" name="ugrp_admin"  class="flat" <?php echo ((isset($field_value) && $field_value) ? "checked='checked'" : NULL); ?> />
                                    </div>
                                    <?php echo form_error('ugrp_admin'); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h2>Group Privilege Information</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped jambo_table">
                                    <thead>
                                        <tr class="headings">
                                            <th class="column-title">Privilege Name </th>
                                            <th class="column-title">Privilege Description</th>
                                            <th class="column-title">View</th>
                                            <th class="column-title">Insert </th>
                                            <th class="column-title">Update </th>
                                            <th class="column-title">Delete</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
echo form_error('upriv_groups[]');
$privilege_list = $this->auth->get_privilege();
//                                        echo '<pre>';
//                                        print_r($privilege_list);
//                                        exit;

if (isset($privilege_list) && !empty($privilege_list) && count($privilege_list) > 0) {
	$i = 0;
	foreach ($privilege_list as $key => $value) {
		$upriv_id = $value["upriv_id"];
		$upriv_title = $value["upriv_title"];
		$upriv_desc = $value["upriv_desc"];
		$is_selected = ($is_update && isset($privilege_data) &&
			!empty($privilege_data) && count($privilege_data) > 0 &&
			array_key_exists(intval($upriv_id), $privilege_data)) ? TRUE : FALSE;
		?>
                                                <tr class="<?php
echo ($i % 2 == 0) ? "even " : "odd ";
		echo ($is_selected) ? "selected " : NULL;
		?> pointer">
                                                    <td class=""><?php echo $upriv_title; ?></td>
                                                    <td class=""><?php echo $upriv_desc; ?></td>
                                                    <td class="a-center ">
                                                        <input type="checkbox" class="flat" name="upriv_groups[<?php echo $upriv_id; ?>][]" value="<?php echo $can_view; ?>"
                                                               <?php echo (($is_selected && $privilege_data[$upriv_id][$can_view]) ? "checked='checked'" : NULL); ?>>
                                                    </td>
                                                    <td class="a-center ">
                                                        <input type="checkbox" class="flat" name="upriv_groups[<?php echo $upriv_id; ?>][]" value="<?php echo $can_add; ?>"
                                                               <?php echo (($is_selected && $privilege_data[$upriv_id][$can_add]) ? "checked='checked'" : NULL); ?>>
                                                    </td>
                                                    <td class="a-center ">
                                                        <input type="checkbox" class="flat" name="upriv_groups[<?php echo $upriv_id; ?>][]" value="<?php echo $can_update; ?>"
                                                               <?php echo (($is_selected && $privilege_data[$upriv_id][$can_update]) ? "checked='checked'" : NULL); ?>>
                                                    </td>
                                                    <td class="a-center ">
                                                        <input type="checkbox" class="flat" name="upriv_groups[<?php echo $upriv_id; ?>][]" value="<?php echo $can_delete; ?>"
                                                               <?php echo (($is_selected && $privilege_data[$upriv_id][$can_delete]) ? "checked='checked'" : NULL); ?>>
                                                    </td>
                                                </tr>

                                                <?php
$i = $i + 1;
	}
} else {
	echo "<tr>";
	echo "</tr>";
}
?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                            <button type="submit" class="btn btn-success" name="<?php echo (($is_update) ? "put" : "post"); ?>">Submit</button>
                            <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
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

<script type="text/javascript">
                                $(document).ready(function () {
                                    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                                        var ok = $('.parsley-error').length === 0;
                                        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                                    });
                                });
</script>