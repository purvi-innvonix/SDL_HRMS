<?php
$is_update = FALSE;
if (isset($output_data["profile_data"]) && !empty($output_data["profile_data"])) {
	$profile_data = $output_data["profile_data"];
	$is_update = TRUE;
}

$get_department_designation_list = array();
if (isset($output_data["get_department_designation_list"]) && !empty($output_data["get_department_designation_list"])) {
	$get_department_designation_list = $output_data["get_department_designation_list"];
}
$get_designation_list = get_designation_list();
?>

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>Profile</h3>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Account Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">E-mail <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" readonly="" data-parsley-required-message="Please enter email address" <?php
$field_value = NULL;
$temp_value = set_value('email');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['uacc_email'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('email'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first_name">First Name <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('first_name'); ?>
                                    <input type="text" id="first_name" name="first_name" required="required" data-parsley-required-message="Please enter first name" class="form-control col-md-7 col-xs-12"
                                    <?php
$field_value = NULL;
$temp_value = set_value('first_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['first_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('first_name'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last_name">Last Name <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="last_name" name="last_name" required="required" data-parsley-required-message="Please enter last name" class="form-control col-md-7 col-xs-12"
                                    <?php
$field_value = NULL;
$temp_value = set_value('last_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['last_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('last_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="middle_name">Middle Name <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('middle_name'); ?>
                                    <input type="text" id="middle_name" name="middle_name" required="required" data-parsley-required-message="Please enter middle name" class="form-control col-md-7 col-xs-12"
                                    <?php
$field_value = NULL;
$temp_value = set_value('middle_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['middle_name'] : NULL);
}
?>
                                           value="<?php echo $field_value; ?>"
                                           />
                                           <?php echo form_error('middle_name'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Extra Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_dept_id">Department</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Department" name="uacc_ext_dept_id" id="uacc_ext_dept_id">
                                        <?php
if (isset($get_department_designation_list) && !empty($get_department_designation_list) && count($get_department_designation_list) > 0) {
	$user_group = set_value('uacc_ext_dept_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $profile_data['uacc_ext_dept_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
	}
	foreach ($get_department_designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['dept_id'])) ? "selected='selected'" : "") . "value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
	}
}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_dept_id'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_designation">Designation</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control" data-placeholder="Select Designation" name="uacc_ext_designation" id="uacc_ext_designation">
                                        <?php
if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
	$user_group = set_value('uacc_ext_designation');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $profile_data['uacc_ext_designation'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Designation</option>";
	}
	if ($is_update) {

		foreach ($get_designation_list as $desg_key => $desg_value) {
			echo "<option " . ((isset($profile_data['uacc_ext_designation']) && intval($profile_data['uacc_ext_designation']) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
		}
	}
}
?>
                                    </select>
                                    <?php echo form_error('uacc_ext_designation'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_add1">Permanent Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_add1'); ?>
                                    <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['uacc_ext_add1'] : NULL);
}
?>
                                    <textarea rows="5" id="uacc_ext_add1" name="uacc_ext_add1" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('uacc_ext_add1'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_contact_no1">Contact Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_contact_no1'); ?>
                                     <input type="text" id="uacc_ext_contact_no1" name="uacc_ext_contact_no1" class="form-control col-md-7 col-xs-12" onkeypress="return isNumberCheck(event,'contact_no1')"
                                     <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['uacc_ext_contact_no1'] : NULL);
}
?>
                                            value="<?php echo $field_value; ?>"
                                            />
                                            <?php echo form_error('uacc_ext_contact_no1'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_contact_no2">Alternate Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                     <input type="text" id="uacc_ext_contact_no2" name="uacc_ext_contact_no2" class="form-control col-md-7 col-xs-12" onkeypress="return isNumberCheck(event,'contact_no2')"
                                     <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['uacc_ext_contact_no2'] : NULL);
}
?>
                                            value="<?php echo $field_value; ?>"
                                            />
                                            <?php echo form_error('uacc_ext_contact_no2'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_add2">Local Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_error('uacc_ext_add2'); ?>
                                    <?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $profile_data['uacc_ext_add2'] : NULL);
}
?>
                                    <textarea rows="5" id="uacc_ext_add2" name="uacc_ext_add2" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('uacc_ext_add2'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_default_sign">Upload your signature</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="file" class="file-styled" name="uacc_ext_default_sign" id="uacc_ext_default_sign">
                                    <span class="help-block">Accepted formats: png, jpg, jpeg.</span>
                                    <?php echo form_error('uacc_ext_default_sign'); ?>
                                    <div id="errorImageselected"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-center">
                            <?php if (isset($profile_data['uacc_ext_default_sign']) && !is_null($profile_data['uacc_ext_default_sign'])) {
	$sing_url = base_url() . $this->config->item("signature_path") . $profile_data['uacc_ext_default_sign'];
	?>
                                <img src="<?php echo $sing_url; ?>" alt="" class="sign_img_cls">
                            <?php }?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                            <button type="button" class="btn btn-danger">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_2">
        <div class="x_panel">
            <div class="x_title">
                <h2>Change Password</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <br />
                <form id="basic_detail_part_2_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Old Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="opd" name="opd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter old password"/>
                            <?php echo form_error('opd'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">New Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="npd" name="npd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter new password"/>
                            <?php echo form_error('npd'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Confirm Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="cpd" name="cpd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter confirm password"/>
                            <?php echo form_error('cpd'); ?>

                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <button type="submit" class="btn btn-success" name="change_password">Submit</button>
                            <button type="button" class="btn btn-danger">Cancel</button>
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
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/employee.js?v=20261204"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });
    $('#basic_detail_part_2_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_2 .alert-warning').toggleClass('hidden', ok);
    });
});
$("#uacc_ext_default_sign").change(function(){
    readURL(this);
});
function readURL(element) {
    var permitted = [ 'image/pjpeg','image/jpeg', 'image/jpg', 'image/png'];
    var errorImageselected = $("#errorImageselected");
    errorImageselected.empty();
    if (element.files && element.files[0]) {
        var file = element.files[0];
        if($.inArray(file['type'], permitted ) < 1){
            errorImageselected.append('<span class="text-danger">Accepted formats: png, jpg, jpeg.</span>');
            $("#uacc_ext_default_sign").val('');
        }
        else{
            var img = new Image;
            img.onload = function() {
                // console.log(img.size);
                if(img.width != 300 || img.height != 120){
                    errorImageselected.append('<span class="text-danger">Image should be 300X120</span>');
                    $("#uacc_ext_default_sign").val('');
                }else{
                    $('.sign_img_cls').attr('src',img.src);
                }
            }
            img.src = window.webkitURL.createObjectURL(file);
        }
    }
}
</script>