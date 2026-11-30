<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$holidays = array();
$working_day = array();
$uacc_ext_resignation_date = $uacc_final_good_bye = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	if (isset($output_data["holidays"]) && !empty($output_data["holidays"])) {
		foreach ($output_data["holidays"] as $value) {
			$hldm_date = new DateTime($value['hldm_date']);
			$holidays[] = $hldm_date->format("m/d/Y");

		}
	}
	if (isset($output_data["working_day"]) && !empty($output_data["working_day"])) {
		foreach ($output_data["working_day"] as $value) {
			$wd_date = new DateTime($value);
			$working_day[] = $wd_date->format("m/d/Y");
		}
	}
    $hour_url = $cnt["url"] . "get_present_day_hours";
    $getLeaveTypeData = $cnt["url"] . "getLeaveTypeData";
}
$is_update = FALSE;
$Leave_pending = FALSE;
$tab = '';
if (isset($_GET['tab']) && !empty($_GET['tab'])) {
	$tab = $_GET['tab'];
}
$back = $cnt["url"] . "index?tab=" . $tab;

if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];

	$list = $this->config->item("app_settings_7");
	$foud_key = array_search("status_pending", array_column($list, 'dev_key'));
	if ($update_data["leav_status"] != intval($list[$foud_key]['key'])) {
		$Leave_pending = TRUE;
	}
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();
$user_type = NULL;
if (isset($_SESSION['user_type'])) {
	$user_type = $_SESSION['user_type'];
}
$current_uacc_id = $current_user['uacc_id'];
$current_user_data = get_user_profile($current_uacc_id);
if($current_user_data){
    $uacc_ext_resignation_date = $current_user_data['uacc_ext_resignation_date'];
}
$is_add_leave = false;
if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
	$is_add_leave = true;
}
$preference_setting = get_preference_setting();
$leave_apply_current_gap = $preference_setting['leave_apply_current_gap'];
$leaveTypeList = $this->config->item("app_settings_14");
$birthdayLeaveType = LEAVE_PRIMARY_TYPE_BIRTHDAY;
$anniversaryLeaveType = LEAVE_PRIMARY_TYPE_ANNIVERSARY;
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">

            <?php
                if ((is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) && !$is_update) {
	        ?>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="create_for_other_user">Leave for other User</label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <?php
                        $field_value = NULL;
                        $temp_value = set_value('create_for_other_user');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['create_for_other_user'] : NULL);
                        }
                        ?>
                        <label class="switch">
                          <input type="checkbox" name="create_for_other_user" id="create_for_other_user" value="1" <?php echo (isset($field_value) && $field_value == 1 ? "checked='checked'" : ''); ?>>
                          <span class="slider round"></span>
                        </label>
                            <?php echo form_error('create_for_other_user'); ?>
                        </div>
                    </div>
                    <div class="form-group" id="user_account_div" style="display: none;">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_uacc_id">User
                            Account<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="leav_uacc_id" id="leav_uacc_id"  data-parsley-errors-container="#user-error"  data-parsley-required-message="Please select user account" data-placeholder="Select User Account">
                            <?php
                                $get_user_active_short_list = get_user_active_short_list();
                                $get_current_user_index = array_search($current_uacc_id, array_column($get_user_active_short_list, 'uacc_id'));
                                if(!$admin){
                                    unset($get_user_active_short_list[$get_current_user_index]);
                                }
                            	if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                            		$user_group = set_value('leav_uacc_id');
                            		if (!isset($user_group) || empty($user_group)) {
                            			$user_group = ($is_update ? $update_data['leav_uacc_id'] : NULL);
                            		}
                            		echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                            		foreach ($get_user_active_short_list as $key => $value) {
                            			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
                            		}
                            	} else {
                            		echo "<option value='' >Select User</option>";
                            	}
	                        ?>
                            </select>
                            <?php echo form_error('leav_uacc_id'); ?>
                            <div id="user-error"></div>
                        </div>
                    </div>
        <?php
                }
        ?>
                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_primary_type">Leave Type
                        <span class="required">*</span></label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <select class="select" name="leav_primary_type" id="leav_primary_type" required="" <?php if (($is_admin == TRUE) && $is_update && ($update_data['leav_status'] != 1)) {echo 'readonly';}?>   data-parsley-errors-container="#type-error" data-placeholder="Select Leave Type"  data-parsley-required-message="Please select leave type">
                            <?php
                                $designation_list = $this->config->item("app_settings_14");
                                unset($designation_list[3]);
                                unset($designation_list[4]);
                                unset($designation_list[5]);

                                if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {

                                } else {
                                    if($uacc_ext_resignation_date == null){
                                        unset($designation_list[6]);
                                    }
                                	if ($user_type == 1) {
                                		unset($designation_list[2]);
                                        unset($designation_list[9]);
                                	} else if ($user_type == 2) {
                                		unset($designation_list[0]);
                                		unset($designation_list[1]);
                                		unset($designation_list[9]);
                                	} else if ($user_type == 3) {
                                        unset($designation_list[0]);
                                		unset($designation_list[1]);
                                		unset($designation_list[2]);
                                    } else {}
                                }

                                //if apply resignation then display only Notice period leave and Sick leave (for dates before resignation)
                                if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")))) {
                                }elseif($uacc_ext_resignation_date){
                                    for ($a=1; $a <= 5 ; $a++) { 
                                        unset($designation_list[$a]);
                                    }
                                }

                                if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                	$user_group = set_value('leav_primary_type');
                                	if (!isset($user_group) || empty($user_group)) {
                                		$user_group = ($is_update ? $update_data['leav_primary_type'] : NULL);
                                	}
                                	if (!(isset($user_group) && !empty($user_group))) {
                                		echo "<option value='' selected='selected' disabled='disabled'>Select Leave Type</option>";
                                	} else {
                                		echo "<option value='' disabled='disabled'>Select Leave Type</option>";
                                	}
                                	foreach ($designation_list as $key => $value) {
                                		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                	}
                                }
                            ?>
                        </select>
                        <?php echo form_error('leav_primary_type'); ?>
                        <small class="help-block">(Against each day compensatory leave can be applied once)</small>
                        <div id="type-error"></div>
                    </div>
                    <?php //echo "<pre>"; print_r($designation_list);  ?>
                </div>
                <div class="form-group halfday-div" <?php if ($Leave_pending) {echo 'style="display:none;"';}?>>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_type">Is half day</label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <?php
$field_value = NULL;
$temp_value = set_value('leav_type');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['leav_type'] : NULL);
}
?>
                    <label class="switch">
                      <input type="checkbox" name="leav_type" id="leav_type" value="2" <?php echo (isset($field_value) && $field_value == 2 ? "checked='checked'" : ''); ?>>
                      <span class="slider round"></span>
                    </label>
                        <?php echo form_error('leav_type'); ?>
                    </div>
                </div>
                <div class="form-group compo-leave" style="display: none;">
                    <?php
$field_value = NULL;
$temp_value = set_value('leav_present_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['leav_present_date']) && !empty($update_data['leav_present_date'])) {
			$leav_present_date = new DateTime($update_data['leav_present_date']);
			$field_value = $leav_present_date->format("d-m-Y");
		}
	}
}
?>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_present_date">Present Date<span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="leav_present_date"
                               name="leav_present_date" type="text" autocomplete="off"
                               class="form-control col-md-7 col-xs-12 date_type"  data-parsley-required-message="Please enter present date" <?php if ($Leave_pending) {echo 'readonly';}?>/>
                        <?php echo form_error('leav_present_date'); ?>
                        <div class="filed_error perror" style="display: none;"></div>
                    </div>
                    <div class="hours help-block"></div>
                </div>
                <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('leav_start_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['leav_start_date']) && !empty($update_data['leav_start_date'])) {
			$leav_start_date = new DateTime($update_data['leav_start_date']);
			$field_value = $leav_start_date->format("d-m-Y");
		}
	}
}
?>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_start_date">Start
                        Date<span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="leav_start_date"
                               name="leav_start_date" type="text" required="required"  data-parsley-required-message="Please enter start date" autocomplete="off"
                               class="form-control col-md-7 col-xs-12 date_type" <?php if ($Leave_pending) {echo 'readonly';}?>/>
                        <?php echo form_error('leav_start_date'); ?>
                    </div>
                    <div class="col-lg-offset-2 col-lg-10" style="line-height: 1;">
                    <small class="help-block">You can apply for leave before <?=$leave_apply_current_gap?> days from the leave date.</small>
                    </div>

                </div>
                <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('leav_end_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['leav_end_date']) && !empty($update_data['leav_end_date'])) {
			$leav_end_date = new DateTime($update_data['leav_end_date']);
			$field_value = $leav_end_date->format("d-m-Y");
		}
	}
}
?>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_end_date">End
                        Date<span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input value="<?php echo $field_value; ?>" id="leav_end_date" name="leav_end_date" type="text" required="required"  data-parsley-required-message="Please enter end date" class="form-control col-md-7 col-xs-12 date_type"  autocomplete="off" <?php if ($Leave_pending) {echo 'readonly';}?>/>
                        <?php echo form_error('leav_end_date'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('leav_no_of_days');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['leav_no_of_days'] : NULL);
}
?>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_no_of_days">No of days<span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input required="" value="<?php echo $field_value; ?>" id="leav_no_of_days"
                               name="leav_no_of_days" type="text" required="required"  data-parsley-required-message="Please enter no of days"
                               class="form-control col-md-7 col-xs-12" readonly=""/>
                        <?php echo form_error('leav_no_of_days'); ?>
                    </div>
                </div>
                <?php 
               
                if (!(is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))))) { ?>
                <div class="form-group" id="medical_certificate_div" style="display: none;">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leave_certificate">Medical Certificate<span class="required" data-parsley-required-message="Please upload medical certificate" id="cert_req">*</span></label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <?php if ($is_update && !empty($update_data['leave_certificate'])) { ?>
                            <div class="well well-sm">
                                <i class="icon-file-text2"></i> <strong>Current file:</strong> 
                                <a href="<?php echo base_url('leave/leave_application/download_certificate/' . $update_data['leav_id']); ?>" target="_blank" class="text-info">
                                    <?php echo $update_data['leave_certificate']; ?>
                                </a>
                                <br><small class="text-muted">(Upload new to replace)</small>
                            </div>
                            <input type="hidden" id="has_existing_cert" value="1">
                        <?php } ?>
                        <input type="file" name="leave_certificate" id="leave_certificate" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please upload medical certificate" id="cert_req">
                        <!-- <small class="help-block">Required for 2 or more consecutive sick leaves.</small> -->
                    </div>
                </div>
                <?php } ?>
                <div class="form-group">
                    <?php
$field_value = NULL;
$temp_value = set_value('leav_reason');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['leav_reason'] : NULL);
}
?>
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_reason">Leave Reason<span class="required">*</span></label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <textarea id="leav_reason" rows="5" name="leav_reason" type="text"
                         data-parsley-required-message="Please enter leave reason"
                                  class="form-control"
                                  placeholder="Comment"><?php echo $field_value; ?></textarea>
                        <?php echo form_error('leav_reason'); ?>
                    </div>
                </div>
                <?php
$list = $this->config->item("app_settings_7");
if (isset($list) && !empty($list)) {
	if (is_admin_modrater()) {
		if ($is_update) {
			?>
                        <div class="form-group">
                            <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_status">Leave Status <span class="required">*</span></label>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <select class="form-control" name="leav_status" id="leav_status"
                                        required=""  data-placeholder="Select Leave Status">
                                    <?php
$user_group = set_value('leav_status');
			if (!isset($user_group) || empty($user_group)) {
				$user_group = ($is_update ? $update_data['leav_status'] : NULL);
			}
			if (!(isset($user_group) && !empty($user_group))) {
				echo "<option value='' selected='selected' disabled='disabled'>Select Leave Status</option>";
			} else {
				echo "<option value='' disabled='disabled'>Select Leave Status</option>";
			}
			foreach ($list as $key => $value) {
				echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
			}
			?>
                                </select>
                                <?php echo form_error('leav_status'); ?>
                            </div>
                        </div>

                        <?php
}
	} elseif ($is_update) {
		$td6_str = NULL;

		foreach ($list as $list_key => $list_value) {
			if (intval($list_value["key"]) == intval($update_data['leav_status'])) {
				if (strval($list_value["dev_key"]) == "status_pending") {
					$td6_str = '<span class="label label-warning">' . $list_value["value"] . '</span>';
				} elseif (strval($list_value["dev_key"]) == "status_approve") {
					$td6_str = '<span class="label label-success">' . $list_value["value"] . '</span>';
				} elseif (strval($list_value["dev_key"]) == "status_reject") {
					$td6_str = '<span class="label label-danger">' . $list_value["value"] . '</span>';
				} elseif (strval($list_value["dev_key"]) == "status_cancel") {
					$td6_str = '<span class="label label-default">' . $list_value["value"] . '</span>';
				} else {
					$td6_str = '<span class="label label-danger">Something went to wrong</span>';
				}
			}
		}
		?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="leav_reason">Leave Status</label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label class="control-label"> <?php echo $td6_str; ?></label>
                        </div>
                        <?php
}
}
?>
                <div class="ln_solid"></div>
                <input type="hidden" name="tab" value="<?php echo $tab; ?>">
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
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script type="text/javascript">
    var holidays = JSON.parse('<?php echo json_encode($holidays); ?>');
    var working_day = JSON.parse('<?php echo json_encode($working_day); ?>');
    var get_hour_url = '<?=$hour_url?>';
    var is_allow= true;
</script>
<script type="text/javascript">
    if($("#leav_primary_type").val() == 5){
        $(".compo-leave").show();
        $("#leav_end_date").attr('readonly',true);
        //$("#leav_present_date").attr('required',true);
    }
    if($("#leav_primary_type").val() == 1){
        let today = new Date().toISOString().split('T')[0];
    $("#leav_end_date").attr('max', today);
        //$("#leav_present_date").attr('required',true);
    }
    function cal_no_of_days() {
        var no_of_days = null;
        var leav_start_date = $("#leav_start_date").val();
        var leav_end_date = $("#leav_end_date").val();
        var leav_type = ($("#leav_type:checked").val() ? 2 : 1);

        if (typeof leav_start_date != "undefined" && leav_start_date != null && leav_start_date.length > 0 &&
            typeof leav_end_date != "undefined" && leav_end_date != null && leav_end_date.length > 0) {
            leav_start_date = moment(leav_start_date, "DD-MM-YYYY");
            leav_end_date = moment(leav_end_date, "DD-MM-YYYY");


            if (leav_end_date.isSameOrAfter(leav_start_date)) {
                no_of_days = workingDaysBetweenDates(new Date(leav_start_date.format('MM/DD/YYYY')), new Date(leav_end_date.format('MM/DD/YYYY')));
                if (leav_end_date.isSame(leav_start_date) && no_of_days > 0) {
                    if (typeof leav_type != "undefined" && leav_type != null) {
                        if (parseInt(leav_type) == 1 || parseInt(leav_type) == 2) {
                            if (parseInt(leav_type) == 1) {
                                no_of_days = 1;
                            } else {
                                no_of_days = 0.5;
                            }
                        }
                    }
                }
            } else {
                show_stack('error',"Please select end date greater than or equal to start date");
            }
        }
        $("#leav_no_of_days").val(no_of_days);
        //if leave no of days is 0 then button disabled and display error message
        if(no_of_days == 0){
            $("button[name='basic_detail']").attr('disabled',true);
            show_stack('error',"You can not apply leave on non working days");
        }else{
            $("button[name='basic_detail']").attr('disabled',false);
        }
        check_medical_certificate();
    }

    function check_medical_certificate() {
        var leave_type = $("#leav_primary_type").val();
        var no_of_days = parseFloat($("#leav_no_of_days").val());
        var has_existing = $("#has_existing_cert").val() == "1";
        if (leave_type == 1 && no_of_days >= 2) {
            $("#medical_certificate_div").slideDown();
            <?php if (!is_admin_modrater()) { ?>
            if (has_existing) {
                $("#leave_certificate").attr('required', false);
                $("#cert_req").hide();
            } else {
                $("#leave_certificate").attr('required', true);
                $("#cert_req").show();
            }
            <?php } else { ?>
            $("#leave_certificate").attr('required', false);
            $("#cert_req").hide();
            <?php } ?>
        } else {
            $("#medical_certificate_div").slideUp();
            $("#leave_certificate").attr('required', false);
        }
    }

/**This function use for count number saturdays of passing month */
function count_month_saturdays(year, month) {
    var day, counter, date;
    day = 1;
    counter = 0;
    date = new Date(year, month, day);
    while (date.getMonth() === month) {
        if (date.getDay() === 6) { // Sun=0, Mon=1, Tue=2, etc.
            counter += 1;
        }
        day += 1;
        date = new Date(year, month, day);
    }
    return counter;
}
/**End code*/

    // all sunday and first and third saturday Subtract from total
    function workingDaysBetweenDates(startDate, endDate) {
        // Validate input
        if (endDate < startDate){
            return 0;
        }

        // Calculate days between dates
        var millisecondsPerDay = 86400 * 1000; // Day in milliseconds
        startDate.setHours(0,0,0,1);  // Start just after midnight
        endDate.setHours(23,59,59,999);  // End just before midnight
        var diff = endDate - startDate;  // Milliseconds between datetime objects
        var days = Math.ceil(diff / millisecondsPerDay);
        
        // if Subtract two weekend days for every week in between then (weeks * 2)
        var weeks = Math.floor(days / 7);
        days = days - (weeks * 1);

        // Handle special cases
        var startDay = startDate.getDay();
        var endDay = endDate.getDay();

        // Remove weekend not previously removed.
        if (startDay - endDay > 1)
            days = days - 1;
            //days = days - 2; // if remove saturday and sunday both

        // Remove start day if span starts on Sunday but ends before Saturday
        if (startDay == 0 && endDay != 6) {
            days = days - 1;
        }

        // Remove end day if span ends on Saturday but starts after Sunday
        /*if (endDay == 6 && startDay != 0) {
            days = days - 1;
        }*/

        /**for saturday count of specific month */
        var get_month = startDate.getMonth();
        var get_year = startDate.getFullYear();
        var saturday_count_month = count_month_saturdays(get_year, get_month);
        /**End code */


        var totalSaturDays = 0;
        var totalHolidays = 0;
        var sat = new Array();

        for (var i = startDate; i <= endDate; ){

            //first, second and third saturday Subtract from total
            if (i.getDay() == 6){
                sat.push(i.getDate());
                if(Math.ceil(i.getDate() / 7) == 1 || Math.ceil(i.getDate() / 7) == 2 || Math.ceil(i.getDate() / 7) == 3 ){
                    totalSaturDays++;
                }

                //If fifth saturday find in month then fourth saturday substract from total
                if(Math.ceil(i.getDate() / 7) == 4 && saturday_count_month == 5 ){
                    totalSaturDays++;
                }
            }

            //if any date holiday then Subtract from total
            dates = ("0" + (i.getMonth() + 1)).slice(-2) +'/'+ ("0" + i.getDate()).slice(-2) +'/'+ i.getFullYear();

            if($.inArray( dates, holidays ) !== -1 ){
                totalHolidays++;
            }
            if($.inArray( dates, working_day ) !== -1 ){
                days = days + 1;
            }
            i.setTime(i.getTime() + 1000*60*60*24);
        }
        days = days - totalSaturDays;
        days = days - totalHolidays;
        //console.log("Total Saturdays= "+totalSaturDays);
        //console.log("Total Holidays= "+totalHolidays);
        return days;
    }

    function get_hours(){
        $('.filed_error.perror').empty().hide();
        var leav_present_date = $("#leav_present_date").val();
        var uacc_id = $("#leav_uacc_id").val();
        if(typeof leav_present_date !== 'undefined' && leav_present_date != '' && leav_present_date.length > 0){
            var block_el = $('body');
            var post_data = {
                'date':leav_present_date,
                'uacc_id':uacc_id,
            };
            $.ajax({
                url: get_hour_url,
                type: "POST",
                data:post_data,
                beforeSend: function () {
                    $(block_el).block({
                        message: '<i class="icon-spinner4 spinner"></i><br>Please wait...',
                        overlayCSS: {
                            backgroundColor: '#000',
                            opacity: 0.8,
                            cursor: 'wait'
                        },
                        css: {
                            border: 0,
                            padding: 0,
                            backgroundColor: 'transparent'
                        }
                    });
                },
                success: function (returnData) {
                    //$("#leav_type").attr('disabled',false);
                    is_allow= true;
                    if(typeof returnData !== 'undefined' && returnData != ""){
                        if(returnData.is_success == true){
                            $('.hours.help-block').html(returnData.data);
                            if(returnData.is_full_allow == false){
                                is_allow= false;
                                $("#leav_type").trigger('click');
                                $("#leav_type").attr('readonly',true);
                            }
                            $("button[name='basic_detail']").attr('disabled',false);
                        }else{
                            $('.filed_error.perror').show().html(returnData.msg_string);
                            $("button[name='basic_detail']").attr('disabled',true);
                        }
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                   //console.log(xhr);
                },
                complete: function () {
                    $(block_el).unblock();
                }
            });
        }
    }

    $(document).ready(function () {
        var actualDate = new Date();
        var newDate = new Date(actualDate.getFullYear()+1, actualDate.getMonth(), actualDate.getDate());
        //console.log(newDate);

        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(".date_type").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent:false,
        });
        $("#cand_interview_time").datetimepicker({
            format: 'LT',
        });

        // Allow future dates by default (will be restricted for sick leave only)
        $('#leav_start_date').data("DateTimePicker").maxDate(newDate);
        $('#leav_end_date').data("DateTimePicker").maxDate(newDate);
        $('#leav_present_date').data("DateTimePicker").maxDate(new Date());
        // Check if sick leave is pre-selected on page load
        if($('#leav_primary_type').val() == 1){
            $('#leav_start_date').data("DateTimePicker").maxDate(new Date());
            $('#leav_end_date').data("DateTimePicker").maxDate(new Date());
        }
        // $("#leav_present_date").datetimepicker({
        //     format: 'DD-MM-YYYY',
        //     useCurrent:false,
        // });

        $('#leav_start_date').on("dp.change", function (e) {
            $('#leav_end_date').data("DateTimePicker").minDate(e.date);
        });
        $('#leav_end_date').on("dp.change", function (e) {
            var currentLeaveType = $('#leav_primary_type').val();
            // Keep start date restriction based on current leave type
            if(currentLeaveType == 1){
                $('#leav_start_date').data("DateTimePicker").maxDate(new Date());
                $('#leav_end_date').data("DateTimePicker").maxDate(new Date());
            }else{
                $('#leav_start_date').data("DateTimePicker").maxDate(newDate);
                $('#leav_end_date').data("DateTimePicker").maxDate(newDate);
            }
        });

        $("#leav_start_date").change(function () {
            var leav_type = ($("#leav_type:checked").val() ? 2 : 1);
            if(parseInt(leav_type) == 2){
                $("#leav_end_date").val($("#leav_start_date").val());
            }
            if(parseInt($("#leav_primary_type").val()) == 5){
                $("#leav_end_date").val($("#leav_start_date").val());
            }
            cal_no_of_days();
        });
        $("#leav_start_date").blur(function () {
            var leav_type = ($("#leav_type:checked").val() ? 2 : 1);
            if(parseInt(leav_type) == 2){
                $("#leav_end_date").val($("#leav_start_date").val());
            }
            if(parseInt($("#leav_primary_type").val()) == 5){
                $("#leav_end_date").val($("#leav_start_date").val());
            }
            cal_no_of_days();
        });
        $("#leav_end_date").change(function () {
            cal_no_of_days();
        });
        $("#leav_end_date").blur(function () {
            cal_no_of_days();
        });
        $("#leav_type").change(function () {
            cal_no_of_days();
        });

        //$("#leav_primary_type").change(function () {
        $(document).on('change blur',"#leav_primary_type",function(){
            if($(this).val() == 5){
                $(".compo-leave").show();
                $("#leav_end_date").attr('readonly',true);
                $("#leav_present_date").attr('required',true);
                $("#leav_end_date").val($("#leav_start_date").val());
            }else{
                $(".compo-leave").hide();
                $("#leav_end_date").attr('readonly',false);
                $("#leav_present_date").attr('required',false);
                $("#leav_end_date").val($("#leav_start_date").val());
                $("#leav_present_date").val('');
                $("button[name='basic_detail']").attr('disabled',false);
                is_allow = true;
                //$("#leav_type").attr('disabled',false);
            }
            
            // Disable future dates only for sick leave (type 1)
            if($(this).val() == 1){
                $('#leav_start_date').data("DateTimePicker").maxDate(new Date());
                $('#leav_end_date').data("DateTimePicker").maxDate(new Date());
            }else{
                // Allow future dates for other leave types
                $('#leav_start_date').data("DateTimePicker").maxDate(newDate);
                $('#leav_end_date').data("DateTimePicker").maxDate(newDate);
            }
            
            check_medical_certificate();
        });
        $('#leav_present_date').on("dp.change", function (e) {
            get_hours();
        });

        // $("#leav_type").on("click", function(){
        //     check = $("#leav_type").is(":checked");
        //     if(check) {
        //         $('#leav_start_date').data("DateTimePicker").maxDate(newDate);
        //         $("#leav_end_date").attr('readonly',true);
        //         $("#leav_end_date").val($("#leav_start_date").val());
        //     cal_no_of_days();
        //     } else {
        //         $("#leav_end_date").attr('readonly',false);
        //         $("#leav_end_date").val($("#leav_start_date").val());
        //         cal_no_of_days();
        //     }
        // });

        $(document).on('click','#leav_type',function(){
            if($(this). prop("checked") == true){
                // Half day must still respect sick-leave restriction (no future dates)
                if($('#leav_primary_type').val() == 1){
                    $('#leav_start_date').data("DateTimePicker").maxDate(new Date());
                    $('#leav_end_date').data("DateTimePicker").maxDate(new Date());
                }else{
                    $('#leav_start_date').data("DateTimePicker").maxDate(newDate);
                }
                $("#leav_end_date").attr('readonly',true);
                $("#leav_end_date").val($("#leav_start_date").val());
                cal_no_of_days();
            }else{
                if($('#leav_primary_type').val() == 1){
                    $('#leav_start_date').data("DateTimePicker").maxDate(new Date());
                    $('#leav_end_date').data("DateTimePicker").maxDate(new Date());
                }
                $("#leav_end_date").attr('readonly',false);
                $("#leav_end_date").val($("#leav_start_date").val());
                cal_no_of_days();
            }

            if(is_allow == false){
                $("#leav_end_date").attr('readonly',true);
                $("#leav_end_date").val($("#leav_start_date").val());
                cal_no_of_days();
            }
        });
        check_medical_certificate();

        //checkbox on change display user account textbox
        $("#create_for_other_user").change(function () {
            if ($(this).prop("checked") == true) {
                $("#user_account_div").slideDown();
                $('#basic_detail_part_1_form [name="leav_uacc_id"]').prop('required',true);
            } else {
                $("#user_account_div").slideUp();
                $('#basic_detail_part_1_form [name="leav_uacc_id"]').prop('required',false);
                $('#basic_detail_part_1_form [name="leav_uacc_id"]').val('').trigger('change');
                $("#basic_detail_part_1_form #user-error").empty();
            }
        });  
    });

    $(document).ready(function () {
        if ($("#create_for_other_user").prop("checked") == true) {
            $("#user_account_div").slideDown();
            $('#basic_detail_part_1_form [name="leav_uacc_id"]').prop('required',true);
        }
    });   
    
    /**Select primary type leave to get selected id and call this fucntion */
    $('#leav_primary_type').on("select2:select", function(e) {
        var getUaccId;
        var birthdayLeaveType = '<?=$birthdayLeaveType?>';
        var anniversaryLeaveType = '<?=$anniversaryLeaveType?>'; 
        var selectedId = $("#leav_primary_type").val();
        if($("#create_for_other_user").prop('checked') == true){
            getUaccId = $("#leav_uacc_id").val();
        }else{
            getUaccId = "<?= $current_uacc_id; ?>";
        }
        
        //Selected Val 8 Means Birthday Leave
        if(parseInt(selectedId) == birthdayLeaveType){
            getSpeciifcTypeData(birthdayLeaveType, getUaccId); //call function and ajax request get birthday data
        }else if(parseInt(selectedId) == anniversaryLeaveType){
            getSpeciifcTypeData(anniversaryLeaveType, getUaccId); //call function and ajax request get anniversary data
        }else{
            enabaledAllField();
        }
    });

    /**Leave Ajax Call  */
    function getSpeciifcTypeData(leaveType, uaccId){
        var getUrl = "<?=$getLeaveTypeData?>";
        $.ajax({
                url: getUrl,
                type: "POST",
                data: { leaveType, uaccId },
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if(returnData){
                        if(returnData.is_success){
                            var getLeaveData = returnData.return_data;
                            var startDate = getLeaveData.birth_date;
                            var no_of_day = getLeaveData.no_of_day;
                            var leave_reason = getLeaveData.leave_reason;
                            $("#leav_start_date").val(startDate);
                            $('#leav_start_date').attr('readonly',true);

                            $("#leav_end_date").val(startDate);
                            $('#leav_end_date').attr('readonly',true);

                            $("#leav_no_of_days").val(no_of_day);
                            $('#leav_no_of_days').attr('readonly',true);
                            //$('#leav_type').attr('readonly',true);
                            $(".halfday-div").hide();

                            $("#leav_reason").val(leave_reason);
                            $('#leav_reason').attr('readonly',true);

                            /* if(no_of_day == 0.5){
                                $("#leav_type").prop( "checked", true);
                                $("#leav_type").attr('readonly', true);
                            } */
                        }else{
                            show_stack('error',returnData.msg_string);
                            $('#leav_primary_type').val('').trigger('change');
                        } 
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                   
                },
            complete: function () {
                waitingDialog.hide();
                //$(block_el).unblock();
            }
        });
    }

    $('#leav_primary_type').on("select2:unselect", function (e) {
        enabaledAllField();
    });  

    function enabaledAllField(){
        $("#leav_start_date").val('');
        $('#leav_start_date').attr('readonly',false);

        $("#leav_end_date").val('');
        $('#leav_end_date').attr('readonly',false);

        $("#leav_no_of_days").val('');
        $(".halfday-div").show();

        $("#leav_reason").val('');
        $('#leav_reason').attr('readonly',false);

        $('#leav_type').attr('readonly',false);
        $("#leav_type").prop( "checked", false);
        
    }
</script>
<script type="text/javascript">

    $(document).ready(function () {
        tinymce.init({
            selector: '.tinymce_basic',
            height: 200,
            theme: 'modern',
            // plugins: [
            //     'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            //     'searchreplace wordcount visualblocks visualchars code fullscreen',
            //     'insertdatetime media nonbreaking save table contextmenu directionality',
            //     'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            // ],
            toolbar1: 'bold italic underline| alignleft aligncenter alignright alignjustify | bullist numlist',
            // toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
            image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });
     });
</script>  