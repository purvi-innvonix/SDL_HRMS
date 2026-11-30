<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
	// echo '<pre>';
	// print_r($update_data);exit;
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
$delete_link = $cnt["url"] . "delete/";
$add_ip_link = $cnt["url"] . "add_ip/";
/*back*/
$link = base_url() . "administrative/preference/";

// echo "<pre>";
// print_r($output_data);
?>
<style type="text/css">
    .static-footer-btn.sticky {
        width: calc(100% - 440px);
    }
    /* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($output_data["title"]) ? ucwords($output_data["title"]) : NULL; ?>
            </span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                 <form id="preference_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url() . '/put'; ?>">

                <div class="form-group">
<?php
$field_value = NULL;
$temp_value = set_value('pref_select');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['pref_select'] : NULL);
}
?>
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="pref_select">Would you like to enable lead to next Month?
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                         <label class="switch">
                          <input type="checkbox" name="pref_select" id="pref_select" value="1" <?php echo (isset($field_value) && $field_value == 1 ? "checked='checked'" : ''); ?>>
                          <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <div class="form-group cut_of_date" style="display:<?php echo (isset($field_value) && $field_value == 1 ? 'block' : 'none'); ?>">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="pref_date">Cut Of Date</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
$field_value = NULL;
$temp_value = set_value('pref_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['pref_date'] : NULL);
}
?>
                        <select name="pref_date" id="pref_date" class="select" data-placeholder="Cute Of Date">
                                <?php for ($i = 1; $i <= 28; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('pref_date'); ?>
                    </div>
                        <span 
                            id="sal_cut_of_date"
                            class="icon-info22" 
                            data-bs-toggle="popover" 
                            data-bs-trigger="hover focus" 
                            title="Salary cut off date for new join employee">
                        </span>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="average_month_hours">Monthly Average</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('average_month_hours');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['average_month_hours'] : NULL);
                        }
                     ?>
                        <input id="average_month_hours"  name="average_month_hours" required="required" data-parsley-required-message="Please enter average hours of month" value="<?php echo $field_value; ?>"  type="text" class="form-control" />
                        <?php echo form_error('average_month_hours'); ?>
                    </div>
                </div>

                 <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="average_day_hours">Daily minimum hours</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('average_day_hours');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['average_day_hours'] : NULL);
                        }
                        ?>
                        <input id="average_day_hours"  name="average_day_hours" required="required" data-parsley-required-message="Please enter day hours" value="<?php echo $field_value; ?>" type="text" class="form-control" />
                        <?php echo form_error('average_day_hours'); ?>
                    </div>
                </div>

                 <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="average_halfday_hours">Minimum half day hours</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                            $field_value = NULL;
                            $temp_value = set_value('average_halfday_hours');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['preferences'][0]['average_halfday_hours'] : NULL);
                            }
                        ?>
                        <input id="average_halfday_hours"  name="average_halfday_hours" required="required" data-parsley-required-message="Please enter half day hours" value="<?php echo $field_value; ?>" type="text" class="form-control" />
                        <?php echo form_error('average_halfday_hours'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="miss_puch_days">Can do misspunch request in Days</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('miss_puch_days');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['miss_puch_days'] : NULL);
}
?>
                        <select name="miss_puch_days" id="miss_puch_days" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 28; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('miss_puch_days'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="miss_puch_days">Can do forgot card request in Days</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('forgot_card_days');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['forgot_card_days'] : NULL);
}
?>
                        <select name="forgot_card_days" id="forgot_card_days" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 28; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('forgot_card_days'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="miss_puch_requests">How many misspunch request(s) allowed in a Month</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('miss_puch_requests');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['miss_puch_requests'] : NULL);
}
?>
                        <select name="miss_puch_requests" id="miss_puch_requests" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 28; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('miss_puch_requests'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="forgot_card_requests">How many forgot card request(s) allowed in a Month</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('forgot_card_requests');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['forgot_card_requests'] : NULL);
}
?>
                        <select name="forgot_card_requests" id="forgot_card_requests" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 28; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('forgot_card_requests'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="quarter_year_limit">How many previous year allowed for leave quarter data display in table</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('quarter_year_limit');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['quarter_year_limit'] : NULL);
}
?>
                        <select name="quarter_year_limit" id="quarter_year_limit" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 10; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('quarter_year_limit'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="performance_year_limit">How many previous year allowed for performance data display in table</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('performance_year_limit');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['performance_year_limit'] : NULL);
}
?>
                        <select name="performance_year_limit" id="performance_year_limit" class="select" data-placeholder="">
                                <?php for ($i = 1; $i <= 10; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('performance_year_limit'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="leave_restrict_after_date">Employee can not add leave after this date of month</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('leave_restrict_after_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['leave_restrict_after_date'] : NULL);
}
?>
                        <select name="leave_restrict_after_date" id="leave_restrict_after_date" class="select" data-placeholder="Choose a Date">
                        <option value="" selected="selected" disabled="disabled">Choose a Date</option>
                                <?php for ($i = 1; $i <= 20; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('leave_restrict_after_date'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="leave_apply_current_gap">Employee have to apply for leave before X days</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('leave_apply_current_gap');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['leave_apply_current_gap'] : NULL);
}
?>
                        <select name="leave_apply_current_gap" id="leave_apply_current_gap" class="select" data-placeholder="Choose Days">
                        <option value="" selected="selected" disabled="disabled">Choose Days</option>
                                <?php for ($i = 1; $i <= 20; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('leave_apply_current_gap'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="timesheet_log_current_gap">Employee have to apply for timesheet log before X working days</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('timesheet_log_current_gap');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['timesheet_log_current_gap'] : NULL);
                        }
                        ?>
                        <select name="timesheet_log_current_gap" id="timesheet_log_current_gap" class="select" data-placeholder="Choose Days">
                        <option value="" selected="selected" disabled="disabled">Choose Days</option>
                                <?php for ($i = 1; $i <= 20; $i++) {?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($field_value) && $field_value == $i ? "selected='selected'" : ''); ?>><?php echo $i; ?></option>
                                <?php }?>
                            </select>
                        <?php echo form_error('timesheet_log_current_gap'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="notice_period">Notice period in Month</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('notice_period');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['notice_period'] : NULL);
                        }
                     ?>
                        <input id="notice_period"  name="notice_period" required="required" data-parsley-required-message="Please enter notice period" value="<?php echo $field_value; ?>" onkeypress="return isNumberCheck(event)" type="text" class="form-control" />
                        <?php echo form_error('notice_period'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="required_skill">Required Skills </label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('required_skill');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['required_skill'] : NULL);
                        }
                     ?>
                        <input id="required_skill"  name="required_skill" required="required" data-parsley-required-message="Please enter required skills" value="<?php echo $field_value; ?>" onkeypress="return isNumberChecks(event)" type="text" class="form-control" />
                        <?php echo form_error('required_skill'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="goal_setting_status">Can employee set goal setting</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
$field_value = NULL;
$temp_value = set_value('goal_setting_status');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['goal_setting_status'] : NULL);
}
?>
                        <label class="switch">
                          <input type="checkbox" name="goal_setting_status" id="goal_setting_status" value="1" <?php echo (isset($field_value) && $field_value == 1 ? "checked='checked'" : ''); ?>>
                          <span class="slider round"></span>
                        </label>
                        <?php echo form_error('goal_setting_status'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="seminar_link_status">Seminar Link</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                        $field_value = NULL;
                        $temp_value = set_value('seminar_link_status');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['seminar_link_status'] : NULL);
                        }
                        ?>
                        <label class="switch">
                          <input type="checkbox" name="seminar_link_status" id="seminar_link_status" value="1" <?php echo (isset($field_value) && $field_value == 1 ? "checked='checked'" : ''); ?>>
                          <span class="slider round"></span>
                        </label>
                        <?php echo form_error('seminar_link_status'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="any_ip_allowed_access">Any IP is allowed to access</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <?php
                      $any_can_access_ip = $update_data['preferences'][0]['any_ip_allowed_access'];
                        $field_value = NULL;
                        $temp_value = set_value('any_ip_allowed_access');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['preferences'][0]['any_ip_allowed_access'] : NULL);
                        }
                        ?>
                        <label class="switch">
                          <input type="checkbox" name="any_ip_allowed_access" id="any_ip_allowed_access" value="1" <?php echo (isset($field_value) && $field_value == 1 ? "checked='checked'" : ''); ?>>
                          <span class="slider round"></span>
                        </label>
                        <?php echo form_error('any_ip_allowed_access'); ?>
                    </div>
                </div>

                <div class="form-group ip_group_pre" style="display: <?php echo ($any_can_access_ip) ? 'none' : ''; ?>">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="IP_address">IP Address</label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                        <input id="IP_address"  name="IP_address"  type="text" class="form-control" />
                        <?php echo form_error('IP_address'); ?>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                        <button type="button" class="btn btn-primary btn-icon add-ip"><i class="icon-plus3"></i></button>
                    </div>
                </div>
                <div class="form-group ip_group_pre" style="display: <?php echo ($any_can_access_ip) ? 'none' : ''; ?>">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="IP_address"></label>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 ips" >
                      <?php
$count = 0;
$assigned_ids = array();
if (isset($update_data["IP_address"]) && !empty($update_data["IP_address"])) {
	foreach ($update_data['IP_address'] as $key => $value) {
		array_push($assigned_ids, $value['id']);
		?>
       <label class="btn btn-assign">
        <i class="icon-cross2 remove"></i>&nbsp; <?php echo $value['IP_address'] ?>
        <input type="hidden" name="ip" value="<?php echo $value['IP_address'] ?>">
       </label>

    <?php
$count++;
	}
}
?>
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="static-footer-btn sticky">
                    <div class="">
                       <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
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
<script type="text/javascript">
    $(document).ready(function(){
        $(document).on('click','#pref_select',function(){
            if($(this). prop("checked") == true){
                $(".cut_of_date").show();
            }else{
                $(".cut_of_date").hide();
                $("#pref_date").val(1).change();
            }
        });

        $(document).on('click','#any_ip_allowed_access',function(){
            if($(this). prop("checked") == true){
                $(".ip_group_pre").slideUp();
                $("#IP_address").val('');
            }else{
                $(".ip_group_pre").slideDown();
            }
        });

        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.general").addClass("active");

        //$(".ip-mask").inputmask({"mask": "999.999.999.999"});

        $(".add-ip").on("click", function () {

             var ip = $('#IP_address').val();
             var ipformat = /^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
              if(!ip.match(ipformat)){
                 show_stack('warning','incorrect IP address');
                 return false;
              }
                var url = "<?php echo $add_ip_link; ?>" +  ip;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                $('.ips').prepend($('<label class="btn btn-assign"><i class="icon-cross2 remove"></i> '+ip+' <input type="hidden" name="ip" value=" '+ip+' "></label>'));
                                $('#IP_address').val("");
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                         show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        //$(this).removeAttr("disabled");
                    }
                });

        });


        $(".remove").on("click", function () {

             var ip = $(this).parents('.btn-assign').find('input').val();

             $this = $(this);
                var url = "<?php echo $delete_link; ?>" +  ip;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                $this.parent().remove();
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                         show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        //$(this).removeAttr("disabled");
                    }
                });

        });

        $("#average_month_hours").datetimepicker({
            format: 'LT',
            format: 'HH:mm'
        });

        $("#average_day_hours").datetimepicker({
            format: 'LT',
            format: 'HH:mm'
        });

        $("#average_halfday_hours").datetimepicker({
            format: 'LT',
            format: 'HH:mm'
        });
    });

//function for allow only digits
function isNumberCheck(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        $("#notice_period-error").remove();
        $('#notice_period').after('<div class="text-error" id="notice_period-error">Only numeric value allowed</div>');
        return false;
    }
    $("#notice_period-error").remove();
    return true;
}

function isNumberChecks(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        $("#required_skill-error").remove();
        $('#required_skill').after('<div class="text-error" id="required_skill-error">Only numeric value allowed</div>');
        return false;
    }
    $("#required_skill-error").remove();
    return true;
}
</script>