<?php
// Created By: Chetan Kukadiya
// Date: 24-04-2018
// echo "<pre>";print_r($output_data);exit;
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$is_admin = $this->auth->is_admin();
$cron_code_data = "";
$add_user_hours = FALSE;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$all_user_list = get_user_active_short_list();
$display_user_list = $all_user_list;
$defult_view = $output_data['defult_view'];
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];

    //misspunch and forgot card permissions
	$cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];

    //Approving time track permissions
    $cnt2 = $cnt_settings["cnt2"];
    $cnt_child2 = $cnt_settings["cnt_child2"];
    $cnt_key1 = $cnt_settings["cnt_key1"];
    $child2 = $cnt_settings["child2"];
    
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";

	$forgot_card_link = $cnt["url"] . "forgot_card/";
	$add_min_hours_link = $cnt["url"] . "add_min_hours/";
	$misspunch_link = $cnt["url"] . "miss_punch/";
	$accept_misspunch_link = $cnt["url"] . "accept_miss_punch_request/";
	$accept_forgot_card_link = $cnt["url"] . "accept_forgot_card_request/";
    $approve_department_time_link = $cnt["url"] . "approve_department_time";

    $edit_misspunch_link = $cnt["url"] . "edit_misspunch/";
    $edit_fetch_miss_punch_link = $cnt["url"] . "get_miss_punch_data/";
    $edit_fetch_daily_link = $cnt["url"] . "get_daily_data/";
	$edit_daily_data_link = $cnt["url"] . "edit_daily_data/";

    $timesheet_export_link = $cnt["url"] . "timesheet_export/";

}
$cnt_key1 = "cnt_22_4_2";
$child3 = $cnt_child2[$cnt_key1];

if ($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
    $add_user_hours = TRUE;
}
$get_forgot_request_left = 0;
$get_mispunch_request_left = 0;
if (isset($output_data, $output_data["get_forgot_request_left"]) && !empty($output_data["get_forgot_request_left"])) {
	$get_forgot_request_left = $output_data["get_forgot_request_left"];
}
if (isset($output_data, $output_data["get_misspunch_request_left"]) && !empty($output_data["get_misspunch_request_left"])) {
	$get_mispunch_request_left = $output_data["get_misspunch_request_left"];
}

$weekend = get_weekend_days(date('m-Y'));
$holidays = get_holiday_list(date('Y-m-01'), date('Y-m-t'));
$holiday = 0;
$diff_holidays_data = 0;
$total_count_holidays_data = 0;
if (isset($holidays) && !empty($holidays)) {
    $get_holidays = [];
    foreach ($holidays as $hk => $hv) {
        $dayAsLastSaturday = getWorkingDaysFromTable($hv['hldm_date']);
        if($dayAsLastSaturday){
            continue;
        }
        $get_holidays[] = $hv['hldm_date'];
    }
    $diff_holidays_data = array_diff($get_holidays,$weekend);
    $total_count_holidays_data = count($diff_holidays_data);
}
/* $working_days = count(get_working_days(date('m-Y')));
$calc_working_days = $working_days - $holiday; */

/**this code display all saturday off. All saturday count as a holiday */
$working_days = count(get_working_days_timeTrack(date('m-Y')));
$calc_working_days = floatval(floatval($working_days) - floatval($total_count_holidays_data));
//$calc_working_days = $working_days - $holiday;
/**End code */

?>
<style type="text/css" media="screen">
.total-present-days{
    font-size: 13px;
    color: #999999;
}
.new_drop .choice{
        top: 0px !important;
}
.required{
        color: red;
}
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3>
               
                <span class="text-semibold"><?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span><br>
                <div class='total-present-days'>Total working days in current month: <?php echo $calc_working_days; ?> + 1</div>
           </h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <div class="display-text"><span><?php echo $get_forgot_request_left; ?> Requests left</span></div>
                <label class="btn theme-bg-color btn-labeled open_forgot_modal" data-toggle='modal' data-target='#forgot_card_modal'><b><i class="icon-plus3"></i></b> Forgot Card</label>
              
              
            <?php 
                //Get cron data
                if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
                    $get_cron_code_data = get_cron_code();
                    $cron_code_data = $get_cron_code_data->cron_code;
            ?>    
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#timesheet_export'><b><i class="icon-plus3"></i></b> Timesheet Export</a>
                <label class="btn theme-bg-color btn-labeled process_inout_btn"><b><i class="icon-plus3"></i></b> Process Data</label>
            <?php
                }
            ?>    
            <?php if ($is_admin || $add_user_hours) { ?>     
                    <label class="btn theme-bg-color btn-labeled open_add_min_hours_modal" data-toggle='modal' data-target='#add_min_hours_modal'><b><i class="icon-plus3"></i></b>Add User Hours</label>
                <?php } ?>
                
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <div class="in-out-times">
        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="tabbable">
            <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified" id="myTab">
                <li class="<?=($defult_view == 'MyTimeTrack' ? 'active' : '')?>"><a href="#my-tab" data-toggle="tab"><i class="icon-calendar position-left"></i>My Time Track</a></li>
                <li class="<?=($defult_view == 'monthly' ? 'active' : '')?>"><a href="#monthly-tab" data-toggle="tab"><i class="icon-calendar52 position-left"></i>Monthly</a></li>
                <li class="<?=($defult_view == 'daily' ? 'active' : '')?>"><a href="#daily-tab" data-toggle="tab"><i class=" icon-calendar position-left"></i>Daily</a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane <?=($defult_view == 'MyTimeTrack' ? 'active' : '')?>" id="my-tab">
                    <?php $this->load->view('inouttime/mytrack', compact('output_data', 'cnt'));?>
                </div>
                <div class="tab-pane <?=($defult_view == 'monthly' ? 'active' : '')?>" id="monthly-tab">
                    <?php $this->load->view('inouttime/monthly', compact('output_data', 'cnt'));?>
                </div>
                <div class="tab-pane <?=($defult_view == 'daily' ? 'active' : '')?>" id="daily-tab">
                    <?php $this->load->view('inouttime/daily', compact('output_data', 'cnt'));?>
                </div>
            </div>
        </div>
        <?php } else {?>
            <?php $this->load->view('inouttime/mytrack', compact('output_data', 'cnt'));?>
        <?php }?>
    </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" id="forgot_card_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Forgot Card</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $forgot_card_link; ?>" class="form-horizontal" id="forgot_card_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="forgot_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Date</label>
                            <input type="text" class="form-control dates" id="forgot_date" name="forgot_date" value="" placeholder="Date">
                        </div>
                        <div class="in-out-time">
                            <div class="row form-group in-out-time-inner">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">IN Time</label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time</label>
                                    <input type="text" class="form-control out_time in-out" name="in_out[1][out]" value="" placeholder="OUT Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">Total Time</label>
                                    <label class="form-control total_time_display">00:00</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label class="control-label">&nbsp;</label>
                                    <div class="clearfix"></div>
                                    <button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>
                                </div>
                            </div>
                        </div>  
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">00:00</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php
    $all_user_detail = $this->auth->get_all_user_detail($user_status_get, $user_suspend_get);
    
    $current_month= date("F Y");
    $last_month= date('F Y', strtotime('-1 month', strtotime($current_month)));

    $last_month_data= date('m', strtotime('-1 month', strtotime($current_month)));
    $last_year_data=date('Y', strtotime('-1 month', strtotime($current_month)));
    // $start_date_selected_month = date('Y-m-01', strtotime("$last_year_data-$last_month_data-01"));
	// $end_date_selected_month = date('Y-m-t', strtotime("$last_year_data-$last_month_data-01"));
    $get_salary_credit_data = get_salary_credited_data( $last_month_data, $last_year_data);
    // $working_days=get_working_days($current_month);
    $this->db->select('*');
    $this->db->from('preferences');
    $query = $this->db->get();
    $data = $query->result_array();
?>

<!-- Timesheet export modal -->
<div class="modal fade" role="dialog" id="timesheet_export"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Timesheet Export</h4>
            </div>
            <div class="modal-body">
                <form action="<?php //echo $timesheet_export_link; ?>" method="post" class="form-horizontal" id="timesheet_form">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="bult_timesheet_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-lg-12">
                            <label class="control-label" for="">User Account:<span>*</span></label>
                            <select class="select2_group select form-control uacc_id has-required" name="time_uacc_id" id="time_uacc_id" data-placeholder="Users">
                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                            <?php
                            if (isset($display_user_list) && !empty($display_user_list)) {
                                $get_current_user_index = array_search($current_uacc_id, array_column($display_user_list, 'uacc_id'));
                                if(!$admin){
                                    unset($display_user_list[$get_current_user_index]);
                                }
                                foreach ($display_user_list as $user) {
                                    echo "<option value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                }
                            }?>
                            </select>
                            <?php echo form_error('time_uacc_id'); ?>
                        </div>
                        <div class="form-group col-lg-12">
                            <label class="control-label">Month:<span>*</span></label>
                            <input type="text" class="form-control dates" id="timetrack_month" name="timetrack_month" value="" placeholder="MM-YYYY" autocomplete="off">
                            <?php echo form_error('timetrack_month'); ?>
                        </div>
                        
                    </div>
                <!-- </form> -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Export</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- Timetrack Modal End -->

<!-- Add Minimum hours model -->
<div class="modal fade" tabindex="-1" role="dialog" id="add_min_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close add_min_hours_close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add User Hours</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $add_min_hours_link; ?>" class="form-horizontal" id="add_min_hours_form" method="get" accept-charset="utf-8">
                     <div class="col-md-12 error_msg_log alert alert-danger no-border" id="add_min_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="color">Select User</label>
                        <select class="select2_group select form-control user_id has-required" name="user_id" id="user_id">

                            <!-- <select class="form-control" name="user_id" id="user_id" > -->
                                <option value="">---Select User---</option>
                                <?php
                                    foreach ($all_user_detail as $key => $value) { 
                                    $value_user_accounts = $value["user_accounts"];
                                    $emp_id =$value_user_accounts["uacc_id"];
                                ?>
                                    <option value="<?php echo $value_user_accounts["uacc_id"];?>"><?php echo $value_user_accounts["first_name"].' '.$value_user_accounts["last_name"];?></option>
                                <?php } ?>
                            </select>
                            <div id="err_conta_user"></div>

                        </div>
                        <div class="form-group">
                                <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="day_month_needed" style="padding-left: 0px;"> For Day / Month : <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                                    <label class="radio-inline new_drop " style="padding-top: 0px;">
                                        <input type="radio" name="day_month_needed" id="day_month_needed_1" class="styled1" value="1"> <span class="convText"> For Day </span>
                                    </label>
                    
                                    <label class="radio-inline new_drop " style="padding-top: 0px;">
                                        <input type="radio" name="day_month_needed" id="day_month_needed_2" class="styled1" value="0"><span class="convText"> For Month </span>
                                    </label>
                                    <div id="err_conta"></div>
                                    <?php echo form_error('day_month_needed'); ?>
                                </div>    
                        </div>
                        <div class="form-group day_require" id="day_require" style="display: none;">
                        <div class="form-group">
                            <label class="control-label ">Date<span class="required">*</span></label>
                            <input type="text" class="form-control dates" id="hours_date" name="hours_date" value="" placeholder="Date">
                        </div>  
                        <div class="in-out-time">
                            <div class="row form-group in-out-time-inner">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label ">IN Time<span class="required">*</span></label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time<span class="required">*</span></label>
                                    <input type="text" class="form-control out_time in-out" name="in_out[1][out]" value="" placeholder="OUT Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">Total Time</label>
                                    <label class="form-control total_time_display">00:00</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label class="control-label">&nbsp;</label>
                                    <div class="clearfix"></div>
                                    <button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>
                                </div>
                            </div>
                        </div>  
                        </div>
                        <div class="form-group month_require" id="month_require" style="display: none;">
                            <div class="form-group">
                                <label for="month">Month</label>
                                <?php if($get_salary_credit_data){ ?>       
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option>    
                                    <option value="<?=$current_month?>"><?php echo $current_month; ?></option>                         
                                    </select>
                                    <div id="err_conta_month"></div>

                                <?php    }  else{ ?>
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option>    
                                    <option value="<?=$current_month?>"><?php echo $current_month; ?></option> 
                                    <option value="<?=$last_month?>"><?php echo $last_month; ?></option>                            
                                    </select>                         
                                    <div id="err_conta_month"></div>

                                <?php    } ?>
                            </div>
                            <div class="form-group">
                                <label for="month_ave_hours">Monthly average hours</label>
                                <input type="text" class="form-control" id="month_ave_hours" name="month_ave_hours"  value="<?php print_r($data[0]['average_month_hours']); ?>" Disabled>
                            </div>
                        </div>
                        
                        <!-- <div class="form-group">
                            <label for="month">Month</label>
                            <?php if($get_salary_credit_data){ ?>       
                                <select class="form-control" name="month" id="month" > 
                                <option value="">---Select month---</option>    
                                <option value="<?=$current_month?>"><?php echo $current_month; ?></option>                         
                                </select>
                            <?php    }  else{ ?>
                                <select class="form-control" name="month" id="month" > 
                                <option value="">---Select month---</option>    
                                <option value="<?=$current_month?>"><?php echo $current_month; ?></option> 
                                <option value="<?=$last_month?>"><?php echo $last_month; ?></option>                            
                                </select>
                            <?php    } ?>
                        </div>
                        <div class="form-group">
                            <label for="month_ave_hours">Monthly average hours</label>
                       
                            <input type="text" class="form-control" id="month_ave_hours" name="month_ave_hours"  value="<?php print_r($data[0]['average_month_hours']); ?>" Disabled>
                        </div> -->
                    </div>
                    <div class="modal-footer">
                          <label class="total_time_container" style="display: none;">Total Time:  </label>
                            <label class="all_total_time total_time_container" style="margin-right: 50px; display: none;">00:00</label>


                        <button type="button" class="btn btn-default add_min_hours_close" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary confirm" >Save</button>
                    </div>
                </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- Confirm Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Average Hours Update</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <p style="font-size: 14px; margin-bottom: 12px;">
          Average working hours for this employee already exist for the selected month.
          You can choose to replace them with the new entry or keep the existing hours unchanged.
        </p>
        
        <div style="font-size: 13px; padding-left: 10px;">
          <p><strong>➤ Replace with New Hours:</strong> This will replace the previously recorded hours with the new entry.</p>
          <p><strong>➤ Keep Existing Hours:</strong> This will ignore the new entry and retain the existing hours without any change.</p>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="okayBtn">Yes, Replace with New Hours</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cancelBtn">No, Keep Existing Hours</button>
      </div>
    
    </div>
  </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="misspunch_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Request for Mispunch</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $misspunch_link; ?>" class="form-horizontal" id="misspunch_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="misspunch_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <input type="hidden" name="misspunch_date" id="misspunch_date" value="">
                        <div class="in-out-time">
                            <div class="row form-group in-out-time-inner">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">IN Time</label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time</label>
                                    <input type="text" class="form-control out_time in-out" name="in_out[1][out]" value="" placeholder="OUT Time">
                                </div>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">Total Time</label>
                                    <label class="form-control total_time_display">00:00</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label class="control-label">&nbsp;</label>
                                    <div class="clearfix"></div>
                                    <button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">00:00</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" tabindex="-1" role="dialog" id="edit_misspunch_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit Mispunch Request</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $edit_misspunch_link; ?>" class="form-horizontal"
                id="edit_misspunch_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="misspunch_msg_log" style="display: none;">
                    </div>
                    <input type="hidden" name="edit_misspunch_date" id="edit_misspunch_date">
                    <div class="col-md-12">

                        <div class="in-out-time">

                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" tabindex="-1" role="dialog" id="edit_daily_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit In-Out Details</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $edit_daily_data_link; ?>" class="form-horizontal"
                    id="edit_daily_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="misspunch_msg_log" style="display: none;">
                    </div>
                    <input type="hidden" name="edit_uacc_id" id="edit_uacc_id">
                    <input type="hidden" name="edit_daily_date" id="edit_daily_date">
                    <div class="col-md-12">
                        <div class="in-out-time"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">00:00</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script >
    var accept_misspunch_link = "<?=$accept_misspunch_link?>";
    var accept_forgot_card_link = "<?=$accept_forgot_card_link?>";

    var edit_fetch_miss_punch_link = "<?=$edit_fetch_miss_punch_link?>";
    var edit_fetch_daily_link = "<?=$edit_fetch_daily_link?>";
    var forgot_req_left = "<?=$get_forgot_request_left?>";
    var mispunch_req_left = "<?=$get_mispunch_request_left?>";
</script>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<!-- for datatable code -->
<script type="text/javascript">

    var inoutcount = 2;
    var edit_inoutcount = 0;
    var misspunch_date = null;
    var misspunch_date1 = null;
    var request_date = null;
    var request_uacc_id = null;
    var request_id = null;

    $(document).ready(function () {
        $("#timetrack_month").datetimepicker({
            format: 'MM-YYYY',
        });
        // Initialize multiple switches
        $("#req_view_from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            //defaultDate: new Date(),
            defaultDate: moment().subtract(1, 'days'),
            useCurrent: false
        });
        $("#req_view_to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            //defaultDate: new Date(),
            defaultDate: moment().subtract(1, 'days'),
            useCurrent: false
        });
        $("#my_view_from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            //minDate:new Date(),
        });
        $("#my_view_to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            //minDate:new Date(),
        });
        $('#my_view_from_date').on("dp.change", function (e) {
            $('#my_view_to_date').data("DateTimePicker").minDate(e.date);
        });
        $('#my_view_to_date').on("dp.change", function (e) {
            $('#my_view_from_date').data("DateTimePicker").maxDate(e.date);
        });

        $('#req_view_from_date').on("dp.change", function (e) {
            $('#req_view_to_date').data("DateTimePicker").minDate(e.date);
        });
        $('#req_view_to_date').on("dp.change", function (e) {
            $('#req_view_from_date').data("DateTimePicker").maxDate(e.date);
        });

        $("#req_view_month").datetimepicker({
            format: 'MM-YYYY',
            defaultDate: new Date(),
            useCurrent: false
        });

        $("#forgot_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
        });

        $("#hours_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
            minDate: moment().subtract(40, 'days'),   // 40 days ago
            useCurrent: false
        });
        
        $(document).on('focus','.in-out',function(){
            $(".in-out").datetimepicker({
                format: 'HH:mm',
            });
        });
        $(document).on('click','.remove-inout',function(){
            var parent_modal = $(this).parents(".modal").attr('id');
            $(this).parents('.in-out-time-inner').remove();
            calculate_total_time("#"+parent_modal);
        });
        $('#forgot_card_modal').on('hidden.bs.modal', function () {
            $("#forgot_card_modal #forgot_date").val('');
            $('#forgot_card_modal .in-out-time input').val('');
            $('#forgot_card_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#forgot_card_modal .error_msg_log").empty().html('').hide();
            $("#forgot_card_modal .total_time_display").html('00:00');
            $("#forgot_card_modal .all_total_time").html('00:00');
            inoutcount = 2;
        });
        $('#misspunch_modal').on('hidden.bs.modal', function () {
            misspunch_date = null;
            $("#misspunch_modal #misspunch_date").val('');
            $('#misspunch_modal .in-out-time input').val('');
            $('#misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#misspunch_modal .error_msg_log").empty().html('').hide();
            $("#misspunch_modal .total_time_display").html('00:00');
            $("#misspunch_modal .all_total_time").html('00:00');
            inoutcount = 2;
        });
        $('#edit_misspunch_modal').on('hidden.bs.modal', function () {
            misspunch_date = null;
            $("#edit_misspunch_modal #edit_misspunch_date").val('').change();
            $('#edit_misspunch_modal .in-out-time input').val('');
            $('#edit_misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#edit_misspunch_modal .error_msg_log").empty().html('').hide();
            //$("#edit_misspunch_modal .total_time_display").html('00:00');
            edit_inoutcount = 0;
        });

        $('#edit_daily_modal').on('hidden.bs.modal', function () {
            misspunch_date = null;
            $("#edit_daily_modal #edit_daily_date").val('').change();
            $('#edit_daily_modal .in-out-time input').val('');
            $('#edit_daily_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#edit_daily_modal .error_msg_log").empty().html('').hide();
            //$("#edit_daily_modal .total_time_display").html('00:00');
            edit_inoutcount = 0;
        });

        $('#add_min_hours_modal').on('hidden.bs.modal', function () {
            $("#add_min_hours_modal .error_msg_log").empty().html('').hide();
            $('#add_min_hours_modal .day_require').val('').hide();
            $('#add_min_hours_modal .month_require').val('').hide();
            $('#add_min_hours_modal input[name="day_month_needed"]').prop('checked', false);
            $.uniform.update('#add_min_hours_modal input[name="day_month_needed"]'); 
            $("#add_min_hours_modal .total_time_display").html('00:00');
            $("#add_min_hours_modal .all_total_time").html('00:00');
            $("#add_min_hours_modal .total_time_container").hide();
            $('#add_min_hours_modal .in-out-time input').val('');
            $('#add_min_hours_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            // $('#add_min_hours_modal #user_id').val('').change();
            $('#add_min_hours_modal #hours_date').val('');
            $('#add_min_hours_modal #err_conta_user').empty().html('');
            $('#add_min_hours_modal #err_conta_month').empty().html('');
            $('#add_min_hours_modal #err_conta').empty().html('');
            // $('#add_min_hours_modal #month').val('').change();
        });

        $('#timesheet_export').on('hidden.bs.modal', function () {
            $("#bult_timesheet_msg_log").empty().html('').hide();
            $('#time_uacc_id').val('').trigger('change'); 
            $('#timesheet_export input[name="timetrack_month"]').val('');
        });

        $('.add_min_hours_close').on('click', function () {
            $('#add_min_hours_modal #user_id').val('').change();
            $('#add_min_hours_modal #month').val('').change();
        });

        $(document).on("click", ".edit-dayily", function () {
            $('#edit_daily_form .in-out-time').html('');

            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            if (typeof date != "undefined" && date != null && date.length > 0 && typeof uacc_id != "undefined" && uacc_id != null && uacc_id.length > 0){
                request_date = date;
                request_uacc_id = uacc_id;
            }else{
                request_date = null;
                request_uacc_id = null;
            }

            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){

                var edit_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                };
                inouteditcount = 0;
                var btn = '';

                $.ajax({
                    url: edit_fetch_daily_link,
                    type: 'POST',
                    data: edit_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){
                                inoutcount = returnData.return_data.length;
                                $.each(returnData.return_data, function (k,v){

                                    $("#edit_uacc_id").val(v.uacc_id);
                                    $("#edit_daily_date").val(v.date);

                                    var cross_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                            '<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                        '</div>';

                                    var add_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+'<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>'+
                                        '</div>';

                                    if(inouteditcount == 0){
                                        btn = add_button;
                                    }else{
                                        btn = cross_button;
                                    }

                                    var in_t = v.in_time;
                                    var in_res = (typeof in_t !== "undefined" && in_t !== null) ? in_t.substring(0, 5) : "00:00";

                                    var out_t = v.out_time;
                                    var out_res = (typeof out_t !== "undefined" && out_t !== null) ? out_t.substring(0, 5) : "00:00";

                                    var total_t = v.total_time;
                                    var total_res = (typeof total_t !== "undefined" && total_t !== null) ? total_t.substring(0, 5) : "00:00";

                                    var Datastr = '<div class="row form-group in-out-time-inner">'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">IN Time</label>'+
                                            '<input type="text" class="form-control in_time in-out" name="in_out['+inouteditcount+'][in]" value="'+in_res+'" placeholder="IN Time">'+
                                        '</div>'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">OUT Time</label>'+
                                            '<input type="text" class="form-control out_time in-out" name="in_out['+inouteditcount+'][out]" value="'+out_res+'" placeholder="OUT Time">'+
                                        '</div>'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">Total Time</label>'+
                                            '<label class="form-control total_time_display">'+total_res+'</label>'+
                                        '</div>'
                                        + btn +
                                    '</div>';
                                $('#edit_daily_form .in-out-time').append(Datastr);
                                calculate_total_time("#edit_daily_modal");
                                inouteditcount++;

                                });
                            } else {
                                show_stack('error','Request not found');
                            }
                            //$("#accept_forgotcard_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });

            }
            else {
                show_stack('error','Required parameters are not found.');
            }
        });

        $(document).on('click','#edit_daily_modal .confirm',function(){
            var url = $("#edit_daily_form").attr('action');
            var data = $('#edit_daily_form').serialize();

            if(check_in_out_val('#edit_daily_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#edit_daily_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $('#edit_daily_form .in-out-time').html('');
                                $("#edit_daily_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#edit_daily_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on('click','.add-inout',function(){
            var flag = true;
            var error_message = '';
            var modal_id = $(this).parents('.modal').attr('id');
            flag = check_in_out_val('#'+modal_id);
            if(flag == true){
                var Datastr = '<div class="row form-group in-out-time-inner">'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                    '<label class="control-label">IN Time</label>'+
                                    '<input type="text" class="form-control in_time in-out" name="in_out['+inoutcount+'][in]" value="" placeholder="IN Time">'+
                                '</div>'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                    '<label class="control-label">OUT Time</label>'+
                                    '<input type="text" class="form-control out_time in-out" name="in_out['+inoutcount+'][out]" value="" placeholder="OUT Time">'+
                                '</div>'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">Total Time</label>'+
                                            '<label class="form-control total_time_display">00:00</label>'+
                                        '</div>'+
                                '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                    '<label class="control-label">&nbsp;</label>'+
                                    '<div class="clearfix"></div>'+
                                    '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                '</div>'+
                            '</div>';
                $('.in-out-time').append(Datastr);
                inoutcount++;
            }
        });

        $('.open_forgot_modal').on('click', function(e) {
            if(forgot_req_left == '0'){
                e.stopPropagation();
                swal({
                    title: "You can not request for forgot card because you exhausted limit",
                    confirmButtonColor: "#FF7043",
                    type: "warning",
                    });
                }
        });
        // $('.open_add_min_hours_modal').on('click', function(e) {
        //     if(forgot_req_left == '0'){
        //         e.stopPropagation();
        //         swal({
        //             title: "You can not request for forgot card because you exhausted limit",
        //             confirmButtonColor: "#FF7043",
        //             type: "warning",
        //             });
        //         }
        // });
        
        $('input[name="day_month_needed"]').change(function(){
            if($('input[name="day_month_needed"]:checked').val() == '1'){
                $('#day_month_needed_error').hide();
                $('.day_require').slideDown();
                $('.month_require').hide();
                $('.total_time_container').show();

            }
            else if($('input[name="day_month_needed"]:checked').val() == '0'){
                $('.error_msg_log').empty().hide();
                $('#day_month_needed_error').hide();
                $('.month_require').slideDown();
                $('.day_require').hide();
                $('.total_time_container').hide();

            }
        });

        $('.send-misspunch').on('click', function(e) {
            if(mispunch_req_left == '0'){
                e.stopPropagation();
                swal({
                    title: "You can not request for mispunch because you exhausted limit",
                    confirmButtonColor: "#FF7043",
                    type: "warning",
                    });
                }
        });

        $(document).on('click','#forgot_card_modal .confirm',function(){
            var url = $("#forgot_card_form").attr('action');
            var data = $('#forgot_card_form').serialize();
            var block_el = $("#forgot_card_modal");
            if(check_in_out_val('#forgot_card_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#forgot_card_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $("#forgot_card_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 5000);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#forgot_card_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".send-misspunch", function () {
            $this = $(this);
            var data = $this.attr("data-date");
            if (typeof data != "undefined" && data != null && data.length > 0){
                misspunch_date = data;
                $("#misspunch_modal #misspunch_date").val(data);
                $("#misspunch_modal").modal({show: true});
            } else {
                misspunch_date = null;
            }
        });

        $(document).on('click','#misspunch_modal .confirm',function(){
            var url = $("#misspunch_form").attr('action');
            var data = $('#misspunch_form').serialize();

            if (typeof misspunch_date != "undefined" && misspunch_date != null && check_in_out_val('#misspunch_modal'))
                {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#misspunch_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $("#misspunch_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 5000);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#misspunch_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".edit-misspunch", function () {
            $('#edit_misspunch_form .in-out-time').html('');

            $this = $(this);
            var data = $this.attr("data-date");
            if (typeof data != "undefined" && data != null && data.length > 0){
                misspunch_date1 = data;
                $("#edit_misspunch_modal #edit_misspunch_date").val(data);
                $("#edit_misspunch_modal").modal({show: true});
            } else {
                misspunch_date1 = null;
            }

             if (typeof misspunch_date1 != "undefined" && misspunch_date1 != null && misspunch_date1.length > 0){
                var edit_data = {
                    "date": misspunch_date1
                };
                var edit_inoutcount = 0;
                var btn = '';

                $.ajax({
                    url: edit_fetch_miss_punch_link,
                    type: 'POST',
                    data: edit_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){

                                $.each(returnData.return_data, function (k,v){
                                    $("#edit_misspunch_date").val(v.date);

                                    var cross_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                            '<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                        '</div>';

                                    var add_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+'<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>'+
                                        '</div>';

                                    if(edit_inoutcount == 0){
                                        btn = add_button;
                                    }else{
                                        btn = cross_button;
                                    }

                                    var in_t = v.in_time;
                                    var in_res = (typeof in_t !== "undefined" && in_t !== null ) ? in_t.substring(0, 5) : "00:00";

                                    var out_t = v.out_time;
                                    var out_res = (typeof out_t !== "undefined" && out_t !== null ) ? out_t.substring(0, 5) : "00:00";

                                    var total_t = v.total_time;
                                    var total_res = ( typeof total_t !== "undefined" && total_t !== null) ? total_t.substring(0, 5) : "00:00";

                                    var Datastr = '<div class="row form-group in-out-time-inner">'+
                                        '<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">'+
                                            '<label class="control-label">IN Time</label>'+
                                            '<input type="text" class="form-control in_time in-out" name="in_out['+edit_inoutcount+'][in]" value="'+in_res+'" placeholder="IN Time">'+
                                        '</div>'+
                                        '<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">'+
                                            '<label class="control-label">OUT Time</label>'+
                                            '<input type="text" class="form-control out_time in-out" name="in_out['+edit_inoutcount+'][out]" value="'+out_res+'" placeholder="OUT Time">'+
                                        '</div>'+ btn +
                                    '</div>';
                                $('#edit_misspunch_form .in-out-time').append(Datastr);
                                calculate_total_time("#edit_misspunch_modal");
                                edit_inoutcount++;

                                });
                            } else {
                                show_stack('error','Request not found');
                            }
                            //$("#accept_forgotcard_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });

             }
             else {
                show_stack('error','Required parameters are not found.');
            }
        });

        $(document).on('click','#edit_misspunch_modal .confirm',function(){
            var currentIndex_valid = true;
            var url = $("#edit_misspunch_form").attr('action');
            var data = $('#edit_misspunch_form').serialize();

            



            if(check_in_out_val('#edit_misspunch_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#edit_misspunch_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $('#edit_misspunch_form .in-out-time').html('');
                                $("#edit_misspunch_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#edit_misspunch_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });
  
        $(document).ready(function() {
            $('#add_min_hours_modal #month').on('change', function() {
                var selectedMonth = $(this).val();
                if (selectedMonth !== '') {
                    $('#err_conta_month').text(''); // clear error text
                }
            });
            $('#add_min_hours_modal #user_id').on('change', function() {
                var selectedUser = $(this).val();
                if (selectedUser !== '') {
                    $('#err_conta_user').text(''); // clear error text
                }
            })
        });

        $(document).on('click','#add_min_hours_modal .confirm',function(){
            var url = $("#add_min_hours_form").attr('action');
            var id =$('#user_id').find(":selected").val();
            var selected_month = $('#month').find(':selected').val();
            var block_el = $("#add_min_hours_modal");
            $("#day_month_needed_error").remove();
            $("#user_needed_error").remove();


            if (!$('input[name="day_month_needed"]:checked').val()) {
                $('#err_conta').html('<label id="day_month_needed_error" class="validation-error-label" style="color:red;">Please select option for day or month</label>');
                currentIndex_valid = false;
            }

            if($('#user_id').find(":selected").val() == ""){
                $('#err_conta_user').html('<label id="user_needed_error" class="validation-error-label" style="color:red;">Please select user</label>');
                currentIndex_valid = false;
            }

            if ($('input[name="day_month_needed"]:checked').val() == 1) {
                var data = $('#add_min_hours_form').serialize();

                if(check_in_out_val('#add_min_hours_modal')){
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data:data,
                        cache: false,
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...');
                        },
                        success: function (response) {
                            if(response != ""){
                                if(response.is_success == false){
                                    show_stack('error',response.msg_string);
                                            setTimeout(function () {
                                            location.reload();
                                        }, 2000);              
                                }
                                if(response.is_success == true){
                                    show_stack('success',response.msg_string);
                                    $("#add_min_hours_modal").modal('hide');
                                    setTimeout(function () {
                                        location.reload();
                                    }, 2000);
                                }
                            }
                        },
                        error: function (xhr, status, response) {
                            if (xhr.status === 422) {
                                var returnData = xhr.responseJSON;
                                $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                            }
                        },
                        complete: function () {
                            waitingDialog.hide();
                        }

                    });
                
                }
            }else if($('input[name="day_month_needed"]:checked').val() == 0){
                   if(!selected_month){
                       $('#err_conta_month').html('<label id="day_month_needed_error" class="validation-error-label" style="color:red;">Please select month</label>');
                       currentIndex_valid = false;
                   }
                   else{
                       $('#err_conta_month').empty();
                       currentIndex_valid = true;
                   }
                    if(currentIndex_valid){
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                "user_id" : id,
                                "selected_month" : selected_month,
                            },
                            cache: false,
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (response) {
                                if(response != ""){
                                    if(response.is_success == false){
                                        if(!response.response == ""){
                                            $("#confirmModal").modal("show");
                                        }
                                        else
                                        {
                                            show_stack('error',response.msg_string);
                                            setTimeout(function () {
                                            location.reload();
                                        }, 2000);
                                        }
                                    $("#add_min_hours_modal .error_msg_log").empty().html(response.msg_string).show();
                                    $("#add_min_hours_modal").modal('hide');
                                    }
                                    if(response.is_success == true){
                                        show_stack('success',response.msg_string);  
                                        $("#add_min_hours_modal").modal('hide');
                                        $("#user_id").val('');
                                        // $("#month").val('');

                                        setTimeout(function () {
                                            location.reload();
                                        }, 2000);
                                    }
                                }
                            },
                            error: function (xhr, status, response) {
                                if (xhr.status === 422) {
                                    var returnData = xhr.responseJSON;
                                    $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                                }
                            },
                            complete: function () {
                                waitingDialog.hide();
                            }
                        });
                    }
            }

        }); 

        function check_in_out_val(modal_id){
            var is_success = true;
            var dt = new Date();
            var error_message = '';

            if($(modal_id + ' .dates').val() == ''){
                is_success = false;
                error_message += "<div class='filed_error'>Please select date</div>";
            }

            $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
                var current_element_from = $(element).find('input.in_time').val();
                var current_element_to = $(element).find('input.out_time').val();

                if(current_element_from == ''){
                    is_success = false;
                    error_message += "<div class='filed_error'>Please select IN time</div>";
                }
                if(current_element_to == ''){
                    is_success = false;
                    error_message += "<div class='filed_error'>Please select OUT time</div>";
                }

                current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
                current_element_from = current_element_from.getTime();
                current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
                current_element_to = current_element_to.getTime();

                if(is_success && current_element_from >= current_element_to){
                    is_success = false;
                    error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
                }
            });

            if(is_success){
                var count_availibility = $(modal_id + ' .in-out-time').find('.in-out-time-inner').length;
                if(count_availibility > 0){
                    var flag = true;
                    $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
                        var current_element_from = $(element).find('input.in_time').val();
                        var current_element_to = $(element).find('input.out_time').val();
                        $current_element_in_time = $(element).find('input.in_time');
                        $current_element_out_time = $(element).find('input.out_time');

                        if(current_element_from == ''){
                            is_success = false;
                            flag = false;
                            error_message += "<div class='filed_error'>Please select IN time</div>";
                        }
                        if(current_element_to == ''){
                            is_success = false;
                            flag = false;
                            error_message += "<div class='filed_error'>Please select OUT time</div>";
                        }

                        //convert both time into timestamp
                        current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
                        current_element_from = current_element_from.getTime();
                        current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
                        current_element_to = current_element_to.getTime();

                        if(is_success && current_element_from >= current_element_to){
                            is_success = false;
                            flag = false;
                            error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
                        }

                        if(flag){
                            $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index1,element1){
                                temp_element_from = $(element1).find('input.in_time').val();
                                temp_element_to = $(element1).find('input.out_time').val();

                                $temp_element_in_time = $(element1).find('input.in_time');
                                $temp_element_out_time = $(element1).find('input.out_time');

                                temp_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_from);
                                temp_element_from = temp_element_from.getTime();
                                temp_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_to);
                                temp_element_to = temp_element_to.getTime();

                                if($current_element_in_time.prop('name') != $temp_element_in_time.prop('name')){
                                    if((current_element_from >= temp_element_from && current_element_from <= temp_element_to) || (current_element_to >= temp_element_from && current_element_to <= temp_element_to)){
                                        error_message = "<div class='filed_error'>Please check overlapping of time</div>";
                                        is_success = false;
                                    }
                                }
                            });
                        }
                    });
                }
            }
            if(!is_success){
                $(modal_id + " .error_msg_log").empty().html(error_message).show();
            }else{
                $(modal_id + " .error_msg_log").empty().hide();
            }
            return is_success;
        }

    });
</script>
<!-- /for datatable code -->

<!--Script for count time on blur event-->
<script type="text/javascript">
//on blur event work for Start Time
$(document).on('blur','.in-out',function(){
    var parent_modal = $(this).parents(".modal").attr('id');
    var parent = $(this).parents(".in-out-time-inner");
    var in_time_blur = $(parent).find('.in_time').val();
    var out_time_blur = $(parent).find('.out_time').val();
    var startTime=moment(in_time_blur, "HH:mm:ss");
    var endTime=moment(out_time_blur, "HH:mm:ss");
    var duration = moment.duration(endTime.diff(startTime));
    var hours = parseInt(duration.asHours());
    var minutes = parseInt(duration.asMinutes())-hours*60;
    var disp_hours = ("0" + hours).slice(-2);
    var minutes = minutes;
    var disp_mins = ("0" + minutes).slice(-2);
    $(parent).find('.total_time_display').text(disp_hours+":"+disp_mins);
    calculate_total_time("#"+parent_modal);
});

//calculate total time Start Script function
function calculate_total_time(modal_id){
    Number.prototype.padDigit = function () {
         return (this < 10) ? '0' + this : this;
    }
    var t1 = "00:00";
    var mins = 0;
    var hrs = 0;
    $(modal_id +' .total_time_display').each(function () {
        t1 = t1.split(':');
        var t2 = $(this).html().split(':');//console.log(t2);
        Number(t1[1]) + Number(t2[1]);
        mins = Number(t1[1]) + Number(t2[1]);
        minhrs = Math.floor(parseInt(mins / 60));
        hrs = Number(t1[0]) + Number(t2[0]) + minhrs;
        mins = mins % 60;
        t1 = hrs.padDigit() + ':' + mins.padDigit()
        //console.log(t1)
        $(modal_id +' .all_total_time').text(t1); 
    });  
} 
//End Function

$(document).on('click','.btn-labeled',function(){
    $('#forgot_card_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#edit_forgotcard_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#edit_misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
});

//on click process data button click
$(document).on("click", ".process_inout_btn", function () {
    process_inout_data();
});
function process_inout_data(){
    swal({
        title: "Are you sure you want to process data?",
        type: "success",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        cancelButtonText: "Cancel",
        closeOnConfirm: false,
    },
    function(param){
        if(param == false){
            return false;
        }
        var url = base_url + "cron/inout/";
        var code = "<?php echo $cron_code_data; ?>";
        $.ajax({
            url: url,
            type: "GET",
            data: {code: code},
            //async:false,
            beforeSend: function () {
                $('.confirm').attr('disabled', 'disabled');
                $('.cancel').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData){
                    swal({
                        title: returnData,
                        confirmButtonColor: "#66BB6A",
                        type: "info",
                    }, function() {
                    
                    });
                } else {
                    show_stack('error','Server encounter an error');
                    $( ".cancel" ).trigger( "click" );
                    $('.confirm').attr('disabled', 'disabled');
                    $('.cancel').attr('disabled', 'disabled');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter an error');
                $( ".cancel" ).trigger( "click" );
                $('.confirm').attr('disabled', 'disabled');
                $('.cancel').attr('disabled', 'disabled');
            },
            complete: function () {
                $(".confirm").removeAttr("disabled");
                $(".cancel").removeAttr("disabled");
            }
        });
    });
}



$(document).ready(function() {

    $("#okayBtn").click(function() {
        // Perform AJAX request
        $("#confirmModal").modal('hide');
        var url = $("#add_min_hours_form").attr('action');
        var id =$('#user_id').find(":selected").val();
        var selected_month = $('#month').find(':selected').val();
        var block_el = $("#add_min_hours_modal");
        var okay_model = 1;
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                "user_id" : id,
                "selected_month" : selected_month,
                "okay_model": okay_model
            },
            cache: false,
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (response) {
                if(response != ""){
                    if(response.is_success == false){
                        
                       $("#add_min_hours_modal .error_msg_log").empty().html(response.msg_string).show();
                       $("#add_min_hours_modal").modal('hide');
                    }
                    if(response.is_success == true){
                        show_stack('success',response.msg_string);  
                        $("#add_min_hours_modal").modal('hide');
                        $("#user_id").val('');
                        $("#month").val('');

                        setTimeout(function () {
                            location.reload();
                        }, 2000);
                    }
                }
            },
            error: function (xhr, status, response) {
                if (xhr.status === 422) {
                    var returnData = xhr.responseJSON;
                    $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                }
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    });
    //code for approve department time
    // $(".approve_dept_time").click(function() {
    //    var date = $(this).find('i').data('date');
    //     console.log(date);
    // });
  
    $('.approve_dept_time').click(function() {
        var date = $(this).find('i').data('date');
        var userId = $(this).find('i').data('id');
        var in_time = $(this).find('i').data('in_time');
        var url = "<?= $approve_department_time_link ?>";
        // Show SweetAlert dialog box
        swal({
                title: "Are you sure you want to approve this request?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
        },
        function(param){
            if(param == false){
                return false;
            }
            $(".sweet-alert").hide();
            $(".sweet-alert").remove();
            $(".sweet-overlay").css("display", "");
             $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        date: date,
                        userId: userId,
                        in_time: in_time
                    },
                    success: function(response) {
                        // Handle success response
                        show_stack('success',response.msg_string);  
                        setTimeout(function () {
                            location.reload();
                        }, 2000);
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error', 'Server encounter an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                })
            });
        });
});
$(".styled1").uniform({
        radioClass: 'choice'
});

 $('body').on('click', '#timesheet_export .confirm', function() {
        var uacc_id = $("#time_uacc_id").val();
        var month = $("#timetrack_month").val();

        if($("#timesheet_form").valid()){
            var link =  "<?php echo $timesheet_export_link; ?>";
            var export_link = link+"?time_uacc_id="+uacc_id+"&timetrack_month="+month;
            location.href = export_link;
            $('#time_uacc_id').val(null).trigger('change');
            $('#timetrack_month').val("");
            $('#timesheet_export').modal('toggle');
        }
    });

    $("#timesheet_form").validate({
      rules: {
        time_uacc_id: "required",
        timetrack_month: "required",
      },
      messages: {
        time_uacc_id: "Please select user account",
        timetrack_month: "Please enter month",
      },
      errorPlacement: function(error, element) {
        if(element.attr("name") == "time_uacc_id"){
            error.insertAfter(element.next('.select2-container'));
        }else{
            error.insertAfter(element);
        }
      },
    });


$('#add_min_hours_modal').on('shown.bs.modal', function () {
    $('#user_id').select2({
        dropdownParent: $('#add_min_hours_modal'), 
        placeholder: "---Select User---",
        allowClear: true,
        width: '100%' 
    });
});



$('#add_min_hours_modal').on('shown.bs.modal', function () {
    $('#month').select2({
        dropdownParent: $('#add_min_hours_modal'),
        placeholder: "---Select Month---",
        allowClear: true,
        minimumResultsForSearch: Infinity
    });
});

</script>
