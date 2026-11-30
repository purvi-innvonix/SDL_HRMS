<?php
$cnt_url = $cnt["url"];
$post_timesheet_task = $cnt_url . "post_timesheet_task/";
$put_timesheet_task = $cnt_url . "put_timesheet_task/";
$get_timesheet_data = $cnt_url . "get_timesheet_data/";
$monthly_timesheet_log = $cnt_url . "monthly_timesheet_log/";
$get_projects_details = get_projects_details();
$is_admin = $this->auth->is_admin();
$current_user_id = $this->load->get_var("current_user")['uacc_id'];
$monthlyDateTimesheet = "monthly-date-timesheet";
if($is_admin){
    $monthlyDateTimesheet = "monthly-ad-timesheet";
}
?>
<!--Timesheet Modal popup modal-->
<div class="modal fade modal_password_cre timesheet_modal" role="dialog" id="timesheet_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-task-title text-bold">Add Time Log</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body" id="timesheet-modal-body">
                <form id="timesheet-popup-form" method="post" class="form-horizontal tasks-popup-form" action="" autocomplete="off">
                <?php 
                if($is_admin){ ?>
                    <div class="form-group col-xs-6 col-md-11" id="create_log_other_div">
                        <label for="create_log_other" class="control-label text-bold col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-left: 0px;text-align: left" for="leav_primary_type">Create for other user:</label>
                        <label class="switch col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="checkbox" name="create_log_other" id="create_log_other" value="1">
                            <span class="slider round"></span>
                        </label>
                    </div>
                    <?php }?>
                    <div class="form-group col-xs-6 col-md-11" id="create_log_other_div">
                        <label for="out_office" class="control-label text-bold col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-left: 0px;text-align: left" for="out_office">Worked outside office :</label>
                        <label class="switch col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="checkbox" name="out_office" id="out_office" value="1" tabindex="1">
                            <span class="slider round"></span>
                        </label>
                    </div>
                    <?php  if($is_admin){   ?>
                    <div class="form-group col-xs-12 col-md-12 user_account_div" id="user_account_div" style="display: none;">
                        <label for="uacc_user_account" class="control-label text-bold">User Account<span class="require-sym">*</span> </label>
                        <select class="select" name="uacc_user_account" id="uacc_user_account"  data-placeholder="Select User Account">
                                <?php
                                  $get_user_active_short_list = getTimesheetActiveUserList();

                                    if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                                      $user_group = set_value('uacc_user_account');
                                      if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['uacc_user_account'] : NULL);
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
                        <?php echo form_error('uacc_user_account'); ?>
                    </div>

                <?php 
                } ?>

                    <div class="form-group col-xs-12 col-md-12">
                        <label for="project_id" class="control-label text-bold">Select Project<span class="require-sym">*</span></label>
                        <select class="select2_group select form-control has-required" name="project_id" id="project_id" data-placeholder="Select Project" data-label='select'>
                        <?php
                            if (isset($get_projects_details) && !empty($get_projects_details) && count($get_projects_details) > 0) {
                              echo "<option  value=''>Select Project</option>";
                              foreach ($get_projects_details as $key => $value) {
                                  echo "<option value='" . $value['project_id'] . "'>" . $value['project_name']."  </option>";
                              }
                            } else {
                              echo "<option value='' >Select Project</option>";
                            }
                        ?>
                        </select>
                        <?php echo form_error('project_id'); ?>
                    </div>
                    <input type="hidden" name="timesheet_id" class="form-control" id="timesheet_id">
                    <!-- <div class="form-group col-xs-12 col-md-12">
                        <span id="s_p"></span>
                        <label class="control-label text-bold" for="sprint_name">Sprint Name<span class="require-sym">*</span></label>
                        <select class="select2_group select form-control has-required" name="sprint_name" id="sprint_name" data-placeholder="All" data-label='select'>
                        </select>
                        <?php echo form_error('sprint_name'); ?>
                    </div> -->
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="task_id" class="control-label text-bold">Select Task<span class="require-sym">*</span> </label>
                        <select class="select2_group select form-control has-required" name="task_id" id="task_id" data-placeholder="Select Task" data-label='select'>
                        </select>
                        <?php echo form_error('task_id'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="timesheet_description" class="control-label text-bold">Description<span class="require-sym">*</span></label>
                        <textarea name="timesheet_description" id="timesheet_description" class="form-control" rows="3"></textarea>
                        <?php echo form_error('timesheet_description'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="time_logged_date" class="control-label text-bold">Date<span class="require-sym">*</span> </label>
                        <input type="text" name="time_logged_date" class="form-control log-date-picker" id="time_logged_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback" style="right: 12px;">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('time_logged_date'); ?>
                    </div>
                    <div class="in-out-time form-group col-lg-12">
                        <div class="row  in-out-time-inner form-group">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label for="start_task_hours" class="control-label text-bold">Start Time<span class="require-sym">*</span></label>
                                <input type="text" class="form-control start-log log-time" name="start_task_hours" id="start_task_hours" value="" placeholder="Start Time">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label for="end_task_hours" class="control-label text-bold">End Time<span class="require-sym">*</span></label>
                                <input type="text" class="form-control end-log log-time" name="end_task_hours" id="end_task_hours" value="" placeholder="End Time">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label class="control-label text-bold">Total Time</label>
                                <label class="form-control total_time_display">00:00</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success timesheet_submit" id="timesheet_submit" name="timesheet_submit"><i style="display:none;" class="icon-spinner4 spinner position-left tasks-btn-loader" id="timesheet-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End Timesheet popup modal-->

<!--Timesheet Modal popup modal-->
<div class="modal fade modal_password_cre monthly_timesheet_modal" role="dialog" id="monthly_timesheet_modal">
    <div class="modal-dialog" id="monthly-timesheet-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-task-title text-bold">Monthly Log</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body" id="timesheet-modal-body">
                <div class="form-group col-xs-12 col-md-12" id="<?= $monthlyDateTimesheet; ?>">
                        <div class="col-md-4">
                            <input class="form-control" id="timesheet_month" name="timesheet_month" placeholder="MM-YYYY" autocomplete="off" type="text">
                            <div class="form-control-feedback" style="right: 12px;">
                                <i class="icon-calendar text-muted"></i>
                            </div>
                        </div>
                        <?php if(!$is_admin){ ?>
                        <div class="col-md-4">
                            <button class="btn theme-bg-color btn-labeled" id="reset_filter"><b><i class="icon-reset"></i></b>Refresh list</button>
                        </div> 
                        <?php } ?>
                    </div>
                    <?php if($is_admin){ ?>    
                        <div class="col-md-4">
                            <select class="select" name="uacc_user_account" id="monthly_user_account"  data-placeholder="Select User Account">
                                <?php
                                  $get_user_active_short_list = getTimesheetActiveUserList();

                                    if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                                        $user_group = set_value('uacc_user_account');
                                          if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($current_user_id ? $current_user_id : NULL);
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
                        </div>
                    <?php } ?>    
                </div>
                <div class="col-md-12">
                    <div class="panel panel-white panel-height">
                        <div class="panel-body" id="table-monthly-timesheet-body">
                            <table id="table_monthly_timesheet_list" class="table datatable-basic" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Office Hours</th>
                                        <th>Timesheet Hours</th>
                                        <th>Total Difference</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Total</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Timesheet popup modal-->

<!-- Delete Timesheet modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="timesheet_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove task ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div>
<!-- End Delete timesheet modal -->

<script type="text/javascript"> 
    var is_admin = "<?php echo $is_admin; ?>";
    var current_user_id = "<?php echo $current_user_id; ?>";

//on submit button click check validation and start and stop timer
$(function() {
    $("#timesheet-popup-form").validate({
        //ignore: '.select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
            if($(element).parents('div').hasClass('tab-pane')){
                var ids = $(element).parents('div.tab-pane').attr('id');
            }else{
                var ids = $(element).parents('div.tab-pane').attr('id');
            }            
        },
        unhighlight: function (element, errorClass) {
           $(element).removeClass(errorClass);
           var ids = $(element).parents('div.tab-pane').attr('id');
        },
        rules: {
            uacc_user_account: "required",
            project_id: "required",
            task_id: "required",
            // sprint_name : "required",
            timesheet_description: "required",
            time_logged_date: "required",
            start_task_hours: "required",
            end_task_hours: "required",
        },
        messages: {
            uacc_user_account: "Please select user account",
            project_id: "Please select project name",
            task_id: "Please select task name",
            // sprint_name : "Please enter sprint name",   
            timesheet_description: "Please enter description",
            time_logged_date: "Please select date",
            start_task_hours: "Select start hours",
            end_task_hours: "Select end hours",
        },
        errorPlacement: function(error, element) {
            if(element.attr("data-label") == "select"){
                error.insertAfter(element.next('.select2-container'));
            }else if(element.attr("name") == "uacc_user_account"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                    error.insertAfter(element);
                }
            },
        submitHandler: function(form) {
            submit_timesheet_form(form);
        }
    });
});

//on close popup modal
$(document).on('hidden.bs.modal', '.timesheet_modal', function (e) {
    $("#body").removeClass("modal-open-custom");
    $("#body").css("padding-right", "0px");
    reset_form_fileds();
});

$(document).on('hidden.bs.modal', '.monthly_timesheet_modal', function (e) {
    //$(this).find("input,textarea,select").val('').end();
    $("#body").removeClass("modal-open-custom");
    $("#body").css("padding-right", "0px");
    //$('.monthly_timesheet_modal #timesheet_month').val('');
});

//on blur calculate total time
$('body').on('blur', '.timesheet_modal .log-time', function() {
    var start_hours = $('.timesheet_modal .start-log').val();
    var end_hours = $('.timesheet_modal .end-log').val();
    var diff_total = diff_start_end_hours(start_hours,end_hours);
    $('.total_time_display').text(diff_total);
});

//on blur monthly time get data
$('body').on('blur', '.monthly_timesheet_modal #timesheet_month', function() {
    load_monthly_table();
});

$('body').on('change', '.monthly_timesheet_modal #monthly_user_account', function() {
    load_monthly_table();
});

//on edit task open and get data
$('body').on('click', '.edit-timesheet-list', function() {
    $this = $(this);
    var timesheet_id = $this.attr("data-id");
    reset_form_fileds();
    if ($.isNumeric(timesheet_id)) {
        timesheet_modal_data(timesheet_id);
    }else{
        show_stack('error','Server encounter an error');
    }
});

//on click on monthly timesheet button
$('body').on('click', '.monthly-log-btn', function() {
    var timesheet_month = $("#timesheet_month").val(moment().format('MMMM YYYY'));
    get_monthly_log(timesheet_month);
});

//on check checkbox of other user
$("#timesheet_modal #create_log_other").change(function () {
    if ($(this).prop("checked") == true) {
        $("#timesheet_modal .user_account_div").slideDown();
        $('#timesheet_modal #project_id').val('').trigger('change');
        $('#timesheet_modal #project_id').empty('').trigger('change');
        $('#timesheet_modal #task_id').val('').trigger('change');
        $('#timesheet_modal #task_id').empty('').trigger('change');
        // $('#timesheet_modal #sprint_name').val('').trigger('change');
        // $('#timesheet_modal #sprint_name').empty('').trigger('change');
    } else {
        $("#timesheet_modal .user_account_div").slideUp();
        $('#timesheet_modal #uacc_user_account').val('').trigger('change');
        $("#timesheet_modal #uacc_user_account-error").remove();
    }
});

//validation check on start button click
function submit_timesheet_form(form){
    var url = "<?php echo $post_timesheet_task; ?>";
    var pass_data = $(form).serialize();
    var start_task_hours = $(".timesheet_modal #start_task_hours").val();
    var end_task_hours = $(".timesheet_modal #end_task_hours").val();
    if(start_task_hours >= end_task_hours){
        $(".timesheet_modal #start_task_hours").focus();
        show_stack('error','Please select end time greater than start time');
        setTimeout(function() {
            $('.alert.bg-danger').fadeOut();
        }, 4000);
        return false;
    }
    var submit_ele = $("#timesheet-popup-form :submit").attr('id');
    if(submit_ele == "edit_timesheet_submit"){
        url = "<?php echo $put_timesheet_task; ?>";
    }
    $.ajax({
        url: url,
        type: 'POST',
        data: pass_data,
        dataType: "json",
        beforeSend: function () {
            $('.timesheet_submit').attr('disabled', 'disabled');
            $('#timesheet_id .downbtn').attr('disabled', 'disabled');
            $('#timesheet-btn-loader').show();
        },
        success: function(returnData) {
            if (returnData.is_success) {
                $("#body").removeClass("modal-open-custom");
                $('.timesheet_modal').modal('toggle');
                $(".modal-backdrop").remove();
                $("#body").css("padding-right", "0px");
                show_stack('success',returnData.msg_string);
                load_table();//Update log table
                setTimeout(function () {
                    $('.alert.bg-success').fadeOut();
                }, 4000);
            }else{
                show_stack('error',returnData.msg_string);
                setTimeout(function() {
                    $('.alert.bg-danger').fadeOut();
                }, 4000);
            }
        },
        complete: function () {
            $(".timesheet_submit").removeAttr("disabled");
            $("#timesheet_id .downbtn").removeAttr("disabled");
            $('#timesheet-btn-loader').hide();
        }
    });   
}

//on edit button click get form data
function timesheet_modal_data(timesheet_id){
    if(timesheet_id){
        var url = "<?php echo $get_timesheet_data; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {timesheet_id: timesheet_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                    $(".timesheet_modal #create_log_other_div").hide();
                    $(".timesheet_modal #user_account_div").show();
                    $(".timesheet_modal .timesheet_submit").attr('name','edit_timesheet_submit');
                    $(".timesheet_modal .timesheet_submit").attr('id','edit_timesheet_submit');
                    $('.timesheet_modal .modal-task-title').text("Edit Time Log");
                    var data = returnData.response;
                    var id = data.id;
                    var uacc_id = data.uacc_id;
                    var pro_id = data.pro_id;
                    var task_id = data.task_id;
                    var sprint_id = data.sprint_id;
                    var description = data.description;
                    var logged_date = data.logged_date;
                    var logged_hours = data.logged_hours;
                    var logg_date = moment(logged_date, "YYYY-MM-DD").format('D MMMM YYYY');
                    var start_task_hours = data.start_task_hours;
                    var start_hours = start_task_hours.slice(0, start_task_hours.length - 3);
                    var end_task_hours = data.end_task_hours;
                    var end_hours = end_task_hours.slice(0, end_task_hours.length - 3);
                    $('.timesheet_modal #timesheet_id').val(id);
                    $('.timesheet_modal #uacc_user_account').val(uacc_id).trigger('change');
                    $('.timesheet_modal #project_id').val(pro_id).trigger('change');
                    // $('.timesheet_modal #sprint_name').val(sprint_id).trigger('change');
                    $('.timesheet_modal #task_id').val(task_id).trigger('change');
                    $('.timesheet_modal #timesheet_description').val(description);
                    $('.timesheet_modal #time_logged_date').val(logg_date);
                    $('.timesheet_modal #start_task_hours').val(start_hours);
                    $('.timesheet_modal #end_task_hours').val(end_hours);
                    //var diff_total = diff_start_end_hours(start_hours,end_hours);
                    $('.timesheet_modal .total_time_display').text(logged_hours);
                    $(".timesheet_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                    $("#body").addClass("modal-open-custom");
                    $(".timesheet_modal").css("overflow-x", "hidden");
                    $(".timesheet_modal").css("overflow-y", "auto");
                }else{
                  show_stack('error',returnData.msg_string);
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
}

//before popup modal open form field clear
function reset_form_fileds(){
  $('#timesheet-popup-form').trigger("reset");
  $("#timesheet-popup-form").validate().resetForm();
  $(".timesheet_modal #create_log_other_div").show();
  $('.timesheet_modal #uacc_user_account').trigger('change');
  $(".timesheet_modal #user_account_div").css("display", "none");
  $(".timesheet_modal #create_log_other").prop("checked", false);
  $('.timesheet_modal input[type="text"]').val('');
  $('.timesheet_modal input[type="hidden"]').val('');
  $(".timesheet_modal .total_time_display").html('00:00');
  $(".timesheet_modal .modal-task-title").text('Add Time Log');
  $(".timesheet_modal .timesheet_submit").attr('name','timesheet_submit');
  $(".timesheet_modal .timesheet_submit").attr('id','timesheet_submit');
  $('.timesheet_modal #project_id').val('').trigger('change');
  $('.timesheet_modal #task_id').val('').trigger('change');
//   $('.timesheet_modal #sprint_name').val('').trigger('change');
  $(".timesheet_modal #uacc_user_account-error").remove();
  //get_projects_name(null, true);
}

//for difference between start hours and end hours
function diff_start_end_hours(start_hours, end_hours){
    var startTime=moment(start_hours, "HH:mm:ss");
    var endTime=moment(end_hours, "HH:mm:ss");
    var duration = moment.duration(endTime.diff(startTime));
    var hours = parseInt(duration.asHours());
    var minutes = parseInt(duration.asMinutes())-hours*60;
    var disp_hours = ("0" + hours).slice(-2);
    var minutes = minutes;
    var disp_mins = ("0" + minutes).slice(-2);
    return disp_hours+":"+disp_mins;
}

//for monthly button click get data
function get_monthly_log(timesheet_month){
    $('.monthly_timesheet_modal #monthly_user_account').val(current_user_id).trigger('change');
    load_monthly_table();
    $(".monthly_timesheet_modal").modal({
        backdrop: 'static',
        keyboard: false,
        show: true
    });
    //$("#body").addClass("modal-open-custom");
    $(".monthly_timesheet_modal").css("overflow-x", "hidden");
    $(".monthly_timesheet_modal").css("overflow-y", "auto");
}

//load datatable
function load_monthly_table(){
    var timesheet_month = $("#timesheet_month").val();
    var pass_data = {"timesheet_month": timesheet_month};
    if(is_admin){
        var monthly_user_account = $("#monthly_timesheet_modal #monthly_user_account").val();
        var pass_data = {"timesheet_month": timesheet_month, "monthly_user_account": monthly_user_account};
    }
    table_monthly_timesheet_list = $('#table_monthly_timesheet_list').DataTable({
    "paging": false,
    "searching": false,
    "info": false,
    "ordering": false,
    "responsive": true,
    "processing": true,
    "serverSide": true,
    "destroy": true,
    "ajax": {
        "url": "<?=$monthly_timesheet_log?>",
        "data": pass_data,
        "type": "POST"
    },
    language: {
        search: "_INPUT_",
        searchPlaceholder: "Search",
        "infoFiltered": "",
        'loadingRecords': '&nbsp;',
        'processing': waitingDialog.show('Please Wait...'),
    },
    'createdRow': function(row, data, dataIndex) {
        var value = $(row).find("td:eq(1)").find("span").hasClass('off-less-hours');
        if (value) {
            $(row).addClass('off-less-hours');
        }
    },
    "columnDefs": [
        {
            "targets": [0, 1, 2, 3],
            "orderable": false,
            "className": "text-left"
        },
    ],
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();
        // console.log(data);

        // Function to convert time string to total seconds
        function timeToSeconds(timeStr) {
            var time = timeStr.split(':');
            if (time.length === 3) {
                var hours = parseFloat(time[0]);
                var minutes = parseFloat(time[1]);
                var seconds = parseFloat(time[2]);
                return (hours * 3600) + (minutes * 60) + seconds;
            }
            return 0;
        }

        // Calculate the total for columns 1, 2, and 3
        var total1Seconds = api.column(1, { page: 'current' }).data().reduce(function(a, b) {
            var text = $('<div>').html(b).text(); // Extract text from HTML
            return a + timeToSeconds(text);
        }, 0);

        var total2Seconds = api.column(2, { page: 'current' }).data().reduce(function(a, b) {
            var text = $('<div>').html(b).text();
            return a + timeToSeconds(text);
        }, 0);

        var total3Seconds = api.column(3, { page: 'current' }).data().reduce(function(a, b) {
            var text = $('<div>').html(b).text();
            return a + timeToSeconds(text);
        }, 0);

        // Convert total seconds to Hours : Minutes : Seconds format
        function secondsToHMS(seconds) {
            var h = Math.floor(seconds / 3600);
            var m = Math.floor((seconds % 3600) / 60);
            var s = Math.floor(seconds % 60);

            return [h, m, s].map(v => v < 10 ? '0' + v : v).join(':');
        }

        // Update the footer
        $(api.column(1).footer()).html(secondsToHMS(total1Seconds));
        $(api.column(2).footer()).html(secondsToHMS(total2Seconds));
        $(api.column(3).footer()).html(secondsToHMS(total3Seconds));
    },
    "drawCallback": function(settings) {
        waitingDialog.hide();
    }
});



    $('#table_monthly_timesheet_list').on( 'page.dt', function () {
        waitingDialog.show('Please Wait...');
    });

    $('#table_monthly_timesheet_list').on( 'length.dt', function ( e, settings, len ) {
        waitingDialog.show('Please Wait...');
    });

    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        width: 'auto'
    });
}

// function get_sprint_name(projectId, uaccId = null){
//     if($.isNumeric(projectId)){
//         var pass_url = "<?php echo $get_sprint_data; ?>";
//         $.ajax({
//             url: pass_url,
//             type: 'POST',
//             async:false,
//             data: {'pro_id': projectId, 'uacc_id': uaccId},
//             dataType: "json",
//             success: function(returnData) {
//                 if (returnData.is_success && returnData.response) {
//                     var dbSelect = $('#timesheet-start-form #sprint_name');
//                     var get_sprints = returnData.response;
//                     dbSelect.empty();
//                     dbSelect.append($('<option/>', {
//                         value: '',
//                         text: 'Select Sprint',
//                     }));
//                     $.each(get_sprints, function(key, value) {
//                         var sprint_id = value.id;
//                         var sprint_name = value.sprint_name;
//                         dbSelect.append($('<option/>', {
//                             value: sprint_id,
//                             text: sprint_name
//                         }));
//                     });
//                 }
//             }
//         }); 
//     }
// }


// Refresh Filter code for monthly table 
$('#reset_filter').click(function(){
   load_monthly_table();
})
</script>