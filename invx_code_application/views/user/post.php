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
$uacc_ext_report_to_uacc_fk = NULL;
if (isset($output_data["profile_data"]) && !empty($output_data["profile_data"])) {
	$controller_data = $output_data["profile_data"];
	if (isset($controller_data["user_accounts"], $controller_data["uacc_group"]) && !empty($controller_data["user_accounts"])) {
		$update_data = $controller_data["user_accounts"];
		$uacc_group = $controller_data["uacc_group"];
		$is_update = TRUE;
		if (!empty($controller_data["probation_leave"])) {
			$probation_leave = $controller_data['probation_leave']['leaq_probation_leave'];
			$update_data += array('probation_leave' => $probation_leave);
		}
	} else {
		$this->auth->set_error_message("User Information has been not found");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url_cnt());
	}
}
$get_department_designation_list = array();
if (isset($output_data["get_department_designation_list"]) && !empty($output_data["get_department_designation_list"])) {
	$get_department_designation_list = $output_data["get_department_designation_list"];
}
$get_designation_list = get_designation_list();
if ($is_update) {
	$user_active_list = get_user_active_short_list(null, array(), array(), array(), array(), array($update_data['uacc_id']));
} else {
	$user_active_list = get_user_active_short_list();
}

$get_classes_list = array();
if (isset($output_data["get_classes_list"]) && !empty($output_data["get_classes_list"])) {
	$get_classes_list = $output_data["get_classes_list"];
}

$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"] : NULL);
$attribute_list = ((isset($output_data["attribute_list"]) && !empty($output_data["attribute_list"])) ? $output_data["attribute_list"] : NULL);
$is_assets_available = ((isset($output_data["is_assets_available"]) && !empty($output_data["is_assets_available"])) ? $output_data["is_assets_available"] : FALSE);
$attribute_input_data = (($is_update && isset($update_data["uacc_ext_assets_attribute_value"]) && !empty($update_data["uacc_ext_assets_attribute_value"])) ? unserialize($update_data["uacc_ext_assets_attribute_value"]) : array());
/*echo '<pre>';
print_r($update_data);exit;*/
?>

<link href="<?php echo base_url() . "assets/"; ?>css/select/select2.min.css" rel="stylesheet">
<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3><?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span
                                aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h2>Basic Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">E-mail <span
                                            class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('email');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_email'] : NULL);
}
?>
                                    <input type="email" id="email" name="email" required="required"
                                           class="form-control col-md-7 col-xs-12"
                                           value="<?php echo $field_value; ?>" <?php echo ($is_update ? 'readonly=""' : NULL); ?> />
                                    <?php echo form_error('email'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first_name">First Name
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="first_name" name="first_name" required="required"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('first_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['first_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('first_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="middle_name">Middle Name
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="middle_name" name="middle_name"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('middle_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['middle_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last_name">Last Name
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="last_name" name="last_name" required="required"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('last_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['last_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('last_name'); ?>
                                </div>
                            </div>
                            <?php
if (!$is_update) {
	?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="reg_password">Password
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="password" id="reg_password" name="reg_password"
                                               required="required" class="form-control col-md-7 col-xs-12"/>
                                        <?php echo form_error('reg_password'); ?>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="reg_c_password">Confirm
                                        Password <span class="required">*</span>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="password" id="reg_c_password" name="reg_c_password"
                                               required="required" class="form-control col-md-7 col-xs-12"/>
                                        <?php echo form_error('reg_c_password'); ?>
                                    </div>
                                </div>
                                <?php
}
?>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="user_group">User Role <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">

                                    <?php

function sort_by_id($a, $b) {
	return $a['ugrp_id'] < $b['ugrp_id'];
}

$user_group_list = $this->auth->get_groups();

if (isset($user_group_list) && !empty($user_group_list) && count($user_group_list) > 0) {
	usort($user_group_list, 'sort_by_id');
	$selected_user_group = array();
	$user_group = set_value('user_group');
	if (!isset($user_group) || empty($user_group)) {
		if (isset($uacc_group) && !empty($uacc_group) && is_array($uacc_group) && count($uacc_group) > 0) {
			foreach ($uacc_group as $key => $value) {
				array_push($selected_user_group, $key);
			}
		}
	} else {
		if (is_array($user_group) && count($user_group) > 0) {
			foreach ($user_group as $key => $value) {
				array_push($selected_user_group, $value);
			}
		}
	}
	?>
                                    <select class="select2_multiple form-control" multiple="multiple" name="user_group[]" id="user_group" data-placeholder="Select User Roleo">
                                        <option value="" disabled="disabled">Choose user role</option>
                                        <?php foreach ($user_group_list as $key => $value) {?>
                                        <option value="<?=$value['ugrp_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>>
                                                <?=$value['ugrp_name']?>
                                        </option>
                                        <?php }?>
                                    </select>
<?php
// foreach ($user_group_list as $key => $value) {
	// 	echo '<div class="checkbox checkbox-inline"><input type="checkbox" name="user_group[]" value="' . $value['ugrp_id'] . '"'
	// 		. ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) ? "checked='checked'" : "")
	// 		. ' class="flat"> ' . $value['ugrp_name'] . '</div>';
	// }
}
?>
                                    <?php echo form_error('user_group[]'); ?>
                                </div>
                            </div>
                            <?php
if (!$is_update) {
	?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_active">User Active
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <div class="checkbox">
                                            <input type="checkbox" name="uacc_active" id="uacc_active" class="flat" value="1"/>
                                        </div>
                                    </div>
                                </div>
                                <?php
}
?>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hrm_card_id">HRM Card Id
                                    <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <?php
$field_value = NULL;
$temp_value = set_value('hrm_card_id');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['hrm_card_id'] : NULL);
}
?>
                                    <input type="text" id="hrm_card_id" name="hrm_card_id" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $field_value; ?>" />
                                    <?php echo form_error('hrm_card_id'); ?>
                                    <span class="help-text">Change card id after 3pm.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h2>Department Information</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_dept_id">Department
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Department"
                                            name="uacc_ext_dept_id" id="uacc_ext_dept_id" required="">
                                        <?php
if (isset($get_department_designation_list) && !empty($get_department_designation_list) && count($get_department_designation_list) > 0) {
	$uacc_ext_dept_id = set_value('uacc_ext_dept_id');
	if (!isset($uacc_ext_dept_id) || empty($uacc_ext_dept_id)) {
		$uacc_ext_dept_id = ($is_update ? $update_data['uacc_ext_dept_id'] : NULL);
	}
	if (!(isset($uacc_ext_dept_id) && !empty($uacc_ext_dept_id))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
	}
	foreach ($get_department_designation_list as $key => $value) {
		echo "<option " . ((isset($uacc_ext_dept_id) && intval($uacc_ext_dept_id) == intval($value['dept_id'])) ? "selected='selected'" : "") . "value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
	}
}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_dept_id'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_designation">Designation
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Designation"
                                            name="uacc_ext_designation" id="uacc_ext_designation" required="">
                                        <?php
if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
	$user_group = set_value('uacc_ext_designation');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_designation'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Designation</option>";
	}
	foreach ($get_designation_list as $desg_key => $desg_value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
	}

}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_designation'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_report_to_uacc_fk">Report To
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" name="uacc_ext_report_to_uacc_fk"
                                            id="uacc_ext_report_to_uacc_fk"
                                            required="" data-placeholder="Select Report To">
                                        <?php
if (isset($user_active_list) && !empty($user_active_list) && count($user_active_list) > 0) {
	$user_group = set_value('uacc_ext_report_to_uacc_fk');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_report_to_uacc_fk'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Report To</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Report To</option>";
	}
	foreach ($user_active_list as $user_value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($user_value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user_value['uacc_id'] . "'>" . $user_value['first_name'] . ' ' . $user_value['last_name'] . "</option>";
	}
}
?>
                                    </select>
                                    <?php echo '<script type="text/javascript"> var uacc_ext_report_to_uacc_fk="' . $user_group . '";</script>'; ?>
                                    <?php echo form_error('uacc_ext_report_to_uacc_fk'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h2>Joining Information</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_join_status">Join Status
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Join Status"
                                            name="uacc_ext_join_status" id="uacc_ext_join_status" required="" <?php if (!$is_update) {echo 'disabled';}?>>
                                        <?php
$app_settings_9 = $this->config->item("app_settings_9");
if (isset($app_settings_9) && !empty($app_settings_9) && count($app_settings_9) > 0) {
	$user_group = set_value('uacc_ext_join_status');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_join_status'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Choose a join status</option>";
	}
	foreach ($app_settings_9 as $key => $value) {
		if (!(isset($user_group) && !empty($user_group))) {
			echo "<option " . ((intval($value['key']) == 2) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
		} else {
			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
		}
	}
}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_join_status'); ?>
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 1 ? 'none' : 'block')?>">
<?php
$field_value = NULL;
$temp_value = set_value('probation_leave');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? (isset($update_data['probation_leave']) ? $update_data['probation_leave'] : NULL) : NULL);
}
?>
                                    <input type="text" id="probation_leave" placeholder="Probation Leave *" name="probation_leave"  class="form-control col-md-6 col-sm-6 col-xs-12" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('probation_leave'); ?>
                                    </div>

                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_join_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['uacc_ext_join_date']) && !empty($update_data['uacc_ext_join_date'])) {
			$uacc_ext_join_date = new DateTime($update_data['uacc_ext_join_date']);
			$field_value = $uacc_ext_join_date->format("d/m/Y");
		}
	}
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_join_date">Join
                                    Date <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="uacc_ext_join_date"
                                           name="uacc_ext_join_date" type="text" required="required"
                                           class="form-control col-md-7 col-xs-12" <?php echo (($is_update) ? "readonly='readonly'" : NULL); ?> />
                                    <?php echo form_error('uacc_ext_join_date'); ?>
                                </div>
                            </div>
                            <?php if ($is_update) {
	?>
                            <div class="form-group confirmationDateDiv" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 1 ? 'block' : 'none')?>">
                                <?php
$field_value = NULL;
	$temp_value = set_value('uacc_ext_confirmation_date');
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		if ($is_update) {
			if (isset($update_data['uacc_ext_confirmation_date']) && !empty($update_data['uacc_ext_confirmation_date'])) {
				$uacc_ext_confirmation_date = new DateTime($update_data['uacc_ext_confirmation_date']);
				$field_value = $uacc_ext_confirmation_date->format("d/m/Y");
			}
		}
	}
	?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_confirmation_date">Confirmation Date <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="uacc_ext_confirmation_date" name="uacc_ext_confirmation_date" type="text" class="form-control col-md-7 col-xs-12"/>
                                    <div class="calc_days"></div>
                                    <?php echo form_error('uacc_ext_confirmation_date'); ?>
                                </div>
                            </div>
                            <?php }?>

                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_resignation_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['uacc_ext_resignation_date']) && !empty($update_data['uacc_ext_resignation_date'])) {
			$uacc_ext_resignation_date = new DateTime($update_data['uacc_ext_resignation_date']);
			$field_value = $uacc_ext_resignation_date->format("d/m/Y");
		}
	}
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_resignation_date">Resignation Date
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="uacc_ext_resignation_date"
                                           name="uacc_ext_resignation_date" type="text"
                                           class="form-control col-md-7 col-xs-12"/>
                                    <?php echo form_error('uacc_ext_resignation_date'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h2>Salary Management</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_salary_classes">Salary Class <span
                                            class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Department"
                                            name="uacc_ext_salary_classes" id="uacc_ext_salary_classes"
                                            required="required">
                                        <?php
if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
	$user_group = set_value('uacc_ext_salary_classes');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_salary_classes'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select salary classes</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select salary classes</option>";
	}
	foreach ($get_classes_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['scls_id'])) ? "selected='selected'" : "") . "value='" . $value['scls_id'] . "'>" . $value['scls_title'] . "</option>";
	}
}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_salary_classes'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_salary">Salary(CTC)
                                    <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">

                                    <input type="text" id="uacc_ext_salary" name="uacc_ext_salary"
                                           class="form-control col-md-7 col-xs-12" required="required"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_salary');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_salary'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>" <?php if ($is_update) {echo 'readonly';}?> />

                                    <?php echo form_error('uacc_ext_salary'); ?>
                                    <div class="help-text"><?php if (!$is_update) {echo 'Please enter salary(CTC) carefully';}?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label class="control-label col-md-9 col-sm-9 col-xs-12"
                                               for="uacc_ext_deduction_policy">
                                            Salary Deduction Policy
                                        </label>
                                        <div class="col-md-3 col-sm-3 col-xs-12">
                                            <div class="checkbox">
                                                <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_deduction_policy');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? ((isset($update_data['uacc_ext_deduction_policy']) && $update_data['uacc_ext_deduction_policy']) ? boolval($update_data['uacc_ext_deduction_policy']) : false) : NULL);
}

if (isset($field_value) && $field_value) {
	$field_value = "checked='checked'";
} else {
	$field_value = NULL;
}
?>
                                                <input type="checkbox" name="uacc_ext_deduction_policy"
                                                       id="uacc_ext_deduction_policy" class="flat"
                                                       value="1" <?php echo $field_value; ?>/>
                                            </div>
                                            <?php echo form_error('uacc_ext_deduction_policy'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_deduction_end_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['uacc_ext_deduction_end_date']) && !empty($update_data['uacc_ext_deduction_end_date'])) {
			$uacc_ext_resignation_date = new DateTime($update_data['uacc_ext_deduction_end_date']);
			$field_value = $uacc_ext_resignation_date->format("d/m/Y");
		}
	}
}
?>
                                        <label class="control-label col-md-6 col-sm-6 col-xs-12"
                                               for="uacc_ext_deduction_end_date">Deduction End Date
                                        </label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <input value="<?php echo $field_value; ?>"
                                                   id="uacc_ext_deduction_end_date"
                                                   name="uacc_ext_deduction_end_date" type="text"
                                                   class="form-control col-md-7 col-xs-12"/>
                                            <?php echo form_error('uacc_ext_deduction_end_date'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_deduction_rate">Deduction Rate(%)</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_deduction_rate'); ?>
                                    <input type="text" id="uacc_ext_deduction_rate" name="uacc_ext_deduction_rate"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_deduction_rate');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_deduction_rate'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_deduction_rate'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h2>Openproject</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_open_project_username">Username<span
                                            class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_open_project_username'); ?>
                                    <input type="text" id="uacc_ext_account_open_project_username"
                                           name="uacc_ext_account_open_project_username"
                                           class="form-control col-md-7 col-xs-12" required="required"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_open_project_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_open_project_username'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_open_project_username'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_open_project_password">Password<span
                                            class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_open_project_password'); ?>
                                    <input type="text" id="uacc_ext_account_open_project_password"
                                           name="uacc_ext_account_open_project_password"
                                           class="form-control col-md-7 col-xs-12" required="required"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_open_project_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_open_project_password'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_open_project_password'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h2>Spark</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_spark_username">Username<span
                                            class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_spark_username'); ?>
                                    <input type="text" id="uacc_ext_account_spark_username"
                                           name="uacc_ext_account_spark_username"
                                           class="form-control col-md-7 col-xs-12" required="required"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_spark_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_spark_username'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_spark_username'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_spark_password">Password<span
                                            class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_spark_password'); ?>
                                    <input type="text" id="uacc_ext_account_spark_password"
                                           name="uacc_ext_account_spark_password"
                                           class="form-control col-md-7 col-xs-12" required="required"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_spark_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_spark_password'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_spark_password'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="x_title">
                                <h2>Mantis Bug Tracker</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_mentis_username">Username</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_mentis_username'); ?>
                                    <input type="text" id="uacc_ext_account_mentis_username"
                                           name="uacc_ext_account_mentis_username"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_mentis_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_mentis_username'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_mentis_username'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_account_mentis_password">Password</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_account_mentis_password'); ?>
                                    <input type="text" id="uacc_ext_account_mentis_password"
                                           name="uacc_ext_account_mentis_password"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_mentis_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_account_mentis_password'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_account_mentis_password'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h2>Bank Account Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_bank_name">Bank
                                    Name</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_bank_name'); ?>
                                    <input type="text" id="uacc_ext_bank_name" name="uacc_ext_bank_name"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_bank_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_bank_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_bank_branch_name">Branch Name</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_bank_branch_name'); ?>
                                    <input type="text" id="uacc_ext_bank_branch_name"
                                           name="uacc_ext_bank_branch_name" class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_branch_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_bank_branch_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_bank_branch_name'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_bank_acc_no">A/C
                                    No</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_bank_acc_no'); ?>
                                    <input type="text" id="uacc_ext_bank_acc_no" name="uacc_ext_bank_acc_no"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_acc_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_bank_acc_no'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_bank_acc_no'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12"
                                       for="uacc_ext_bank_isfc_code">IFSC Code</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_bank_isfc_code'); ?>
                                    <input type="text" id="uacc_ext_bank_isfc_code" name="uacc_ext_bank_isfc_code"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_isfc_code');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_bank_isfc_code'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_bank_isfc_code'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_title">
                                <h2>Contact Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_add2">Local
                                    Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_add2'] : NULL);
}
?>
                                    <textarea rows="3" id="uacc_ext_add2" name="uacc_ext_add2"
                                              class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('uacc_ext_add2'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_add1">Permanent
                                    Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_add1'] : NULL);
}
?>
                                    <textarea rows="3" id="uacc_ext_add1" name="uacc_ext_add1"
                                              class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('uacc_ext_add1'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_contact_no1">Contact
                                    Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="uacc_ext_contact_no1" name="uacc_ext_contact_no1"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_contact_no1'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_contact_no1'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_contact_no2">Alternate
                                    Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="uacc_ext_contact_no2" name="uacc_ext_contact_no2"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_contact_no2'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_contact_no2'); ?>
                                </div>
                            </div>

                             <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_pan_no">PAN
                                    Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="uacc_ext_pan_no" name="uacc_ext_pan_no"
                                           class="form-control col-md-7 col-xs-12"
                                        <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_pan_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_ext_pan_no'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                    />
                                    <?php echo form_error('uacc_ext_pan_no'); ?>
                                </div>
                            </div>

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
                                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="<?php echo strval($attr_value["aatb_id"]); ?>">
                                                                <?php echo $attr_value["aatb_title"]; ?>
                                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? '<span class="required">*</span>' : NULL); ?>
                                                            </label>
                                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                            <input
                                                                    value="<?php echo $field_value; ?>"
                                                                    id="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                                    name="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                                    type="text"
                                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? 'required="required"' : NULL); ?>
                                                                    class="form-control"/>
                                                            <?php echo form_error(strval($attr_value["aatb_id"])); ?>
                                                            </div>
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
                    <div class="static-footer-btn">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                            <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>


<?php $this->load->view("templates/common_footer_1");
?>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<script type="text/javascript">
    // function get_report_to_user(event) {
    //     var uacc_ext_designation = parseFloat($("#uacc_ext_designation").val());

    //     if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null) {
    //         var select_str = '';
    //         $.ajax({
    //             url: base_url + "user/get_report_to_user/" + uacc_ext_designation,
    //             data: $("#select_branch_form").serialize(),
    //             type: "GET",
    //             beforeSend: function () {
    //                 waitingDialog.show('Please Wait...');
    //             },
    //             success: function (returnData) {
    //                 if (typeof returnData !== "undefined" && returnData !== null) {
    //                     if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null) {
    //                         if (returnData.is_success === true) {
    //                             if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null && returnData.return_data.length > 0) {
    //                                 var user_list = returnData.return_data;

    //                                 if (typeof uacc_ext_report_to_uacc_fk !== "undefined" && uacc_ext_report_to_uacc_fk !== null && String(uacc_ext_report_to_uacc_fk).length > 0) {
    //                                     select_str = '<option disabled="" value="">Select Reporting user</option>';
    //                                     user_list.forEach(function (item, index) {
    //                                         if (parseInt(item["uacc_id"]) == parseInt(uacc_ext_report_to_uacc_fk)) {
    //                                             select_str += '<option selected="" value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
    //                                         } else {
    //                                             select_str += '<option value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
    //                                         }
    //                                     });
    //                                 } else {
    //                                     select_str = '<option selected="" disabled="" value="">Select Reporting user</option>';
    //                                     user_list.forEach(function (item, index) {
    //                                         select_str += '<option value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
    //                                     });
    //                                 }
    //                                 $("#uacc_ext_report_to_uacc_fk").html(select_str);
    //                             }
    //                         } else {
    //                             display_toast(null, returnData.msg_string, toast_option_error);
    //                         }
    //                     } else {
    //                         display_toast(null, "Server response not found", toast_option_error);
    //                     }
    //                 } else {
    //                     display_toast(null, "Server response not found", toast_option_error);
    //                 }
    //             },
    //             error: function (xhr, ajaxOptions, thrownError) {
    //                 display_toast(null, "Server encounter an error..", toast_option_error);
    //             },
    //             complete: function () {
    //                 waitingDialog.hide();
    //             }
    //         });
    //     } else {
    //         display_toast(null, "Designation not found", toast_option_error);
    //     }
    // }

    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        // $("#uacc_ext_dept_id").change(function () {
        //     set_department_designation();
        // });

        // $("#uacc_ext_designation").change(function (event) {
        //     get_report_to_user(event);
        // });

        // if (typeof uacc_ext_report_to_uacc_fk !== "undefined" && uacc_ext_report_to_uacc_fk !== null && String(uacc_ext_report_to_uacc_fk).length > 0) {
        //     get_report_to_user();
        // }

        $("#uacc_ext_join_date,#uacc_ext_resignation_date,#uacc_ext_deduction_end_date").datetimepicker({
            format: 'DD/MM/YYYY',
        });
        $("#uacc_ext_confirmation_date").datetimepicker({
            format: 'DD/MM/YYYY',
        });

        var next_html = $('#uacc_ext_confirmation_date').next('div.calc_days');
        $('#uacc_ext_confirmation_date').on("dp.change", function (e) {
            $(next_html).html('');
            date1 = $('#uacc_ext_join_date').val();
            date2 = $(this).val();

            if(date1 != ""){
                date1 = date1.split(/[\/\- ]/g);
                date1 = date1[1] + '/' + date1[0] + '/' + date1[2];
            }
            if(date2 != ""){
                date2 = date2.split(/[\/\- ]/g);
                date2 = date2[1] + '/' + date2[0] + '/' + date2[2];
            }

            if(date1 != "" && date2 != ""){
                var resultdays = monthDiff(date1,date2);
                $(next_html).html(resultdays);
            }
        });

        $(".select2_multiple").select2({
            allowClear: true
        });

        //Restrict Probation leave like 2.4 is restrict - 25 DEC
        $('#probation_leave').blur(function(){
            //console.log($(this).val());
            var prob_leave = $(this).val();
            var float_val = Math.floor(prob_leave * 2) / 2;
            $(this).val(float_val);
            if(isNaN($(this).val()))
            {
                $(this).val(' ');
                // console.log($(this).val());
            }
        });


        $(document).on('change','#uacc_ext_join_status',function(){
            $(".confirmationDateDiv").hide();
            $(".confirmationDateDiv input").val('');
            if($(this).val() == 1){
                $(".confirmationDateDiv").show();
                 $("#probation_leave").hide();
            }
            if($(this).val() == 2){
                $("#probation_leave").show();
            }
        });

        $('#basic_detail_part_1_form').submit(function() {
            $('#uacc_ext_join_status').removeAttr('disabled');
        });

        if($('#uacc_ext_join_status').val() == 2)
        {
            $("#probation_leave").prop('required',true);
        }
        if($('#uacc_ext_join_status').val() == 1)
        {
            $("#uacc_ext_join_status").prop('disabled',true);
            $("#probation_leave").hide();
        }
    });
    function monthDiff(From_date, To_date) {
        var From_date = new Date(From_date);
        var To_date = new Date(To_date);
        var diff_date =  To_date - From_date;

        var years = Math.floor(diff_date/31536000000);
        var months = Math.floor((diff_date % 31536000000)/2628000000);
        var days = Math.floor(((diff_date % 31536000000) % 2628000000)/86400000);
        return years+" year(s) "+months+" month(s) and "+days+" day(s)";
    }


</script>