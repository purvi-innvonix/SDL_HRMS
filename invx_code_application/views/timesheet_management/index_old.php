<?php
    $cnt_settings = array();
    $cnt = NULL;
    $cnt_child = NULL;
    $is_cnt_settings = FALSE;
    $holidays = array();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;

        //Get Holiday List data
        // print_r($output_data["holidays_formatted"]);exit;
        if (isset($output_data["holidays"]) && !empty($output_data["holidays"])) {
            foreach ($output_data["holidays"] as $value) {
                $hldm_date = new DateTime($value['hldm_date']);
                $holidays[] = $hldm_date->format("m/d/Y");
            }
            // print_r($holidays);exit;
        }
    }
    $cnt_url = $cnt["url"];
    $delete_link = $cnt["url"] . "delete/";
    $filter_link = $cnt["url"] . "filter_data/";
    $get_tasks_data = $cnt["url"] . "get_tasks/";
    $get_projects = $cnt["url"] . "get_projects/";
    $start_timer_url = $cnt["url"] . "start_timer/";
    $stop_timer_url = $cnt["url"] . "stop_timer/";
    $get_running_request = $cnt["url"] . "get_running_request/";
    $get_sprint_data = $cnt["url"] . "get_sprint_data/";
    $check_inout_time = $cnt["url"] . "check_in_out_time/";
    $get_projects_details = get_projects_details();
    $is_admin = $this->auth->is_admin();
    $current_user_id = $this->auth->get_user_id();
    $getLastTimesheetWorkingDay = getLastTimesheetEditDay();
    $AfterLastDayDate = date('Y-m-d', strtotime('+1 day', strtotime($getLastTimesheetWorkingDay)));
    ?>
    <style>
            .error-message {
            color: red;
            margin-top: 10px;
        }   
        .modal-backdrop.in{
            display: none;
        }
    </style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a data-popup='tooltip' class='btn theme-bg-color btn-labeled monthly-log-btn'><b><i class="icon-plus3"></i></b>Monthly Log</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<!-- Content area -->
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-white panel-height timesheet-panel">
                <div class="panel-heading timesheet-panel-heading">
                    <h6 class="panel-title">Start Timer</h6>
                </div>
                <div class="panel-body">
                    <form class="timesheet-start-form" id="timesheet-start-form" method="post" autocomplete="off">
                        <div class="form-group" style="display: flex">
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                                <span id="t_h"></span>
                                <label class="control-label" for="project_name">Project</label>
                                <select class="select2_group select form-control has-required" name="project_name" id="project_name" data-placeholder="All" data-label='select'>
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
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                                <span id="s_p"></span>
                                <label class="control-label" for="sprint_name">Sprint Name:</label>
                                <select class="select2_group select form-control has-required" name="sprint_name" id="sprint_name" data-placeholder="All" data-label='select'>
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                                <span id="t_m"></span>
                                <label class="control-label" for="task_name">Task</label>
                                <select class="select2_group select form-control has-required" name="task_name" id="task_name" data-placeholder="All" data-label='select'>
                                </select>
                            </div>
                            <div class="col-lg-5 col-md-4 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="description">Description</label>
                                <input type="text" class="form-control has-required" id="description" name="description" placeholder="Description">
                                <span id="t_s"></span>
                            </div>
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                                <label class="control-label timer-show col-xs-12" id="timer_show">&nbsp;</label>
                                <button type="submit" class="btn btn-primary timer-btn" name="start-timer" id="start-timer">START</button>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label for="out_office">Worked outside office :</label>
                            <label class="switch">&nbsp;
                                <input type="checkbox" name="out_office" id="out_office" value="1" tabindex="1">
                                <span class="slider round"></span>
                            </label>
                            <div id="error-message" class="error-message"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-12 middle-heading">
            <div class="col-md-2 text-left" id="add-list-task">
                <a data-popup='tooltip' data-toggle='modal' data-target='#timesheet_modal' data-backdrop='static' data-keyboard='false' class='btn theme-bg-color btn-labeled add-timesheet-task'><b><i class="icon-plus3"></i></b>Add Time Log</a>   
            </div>

            <?php if($is_admin){  ?>
            <div class="col-md-4 timesheet-datefil-div">
                <div class="form-group col-xs-10 col-md-10 has-feedback1">
                    <input type="text" name="logged_date_filter" value="<?php echo date('j F Y'); ?>" class="form-control date_type" id="logged_date_filter">
                    <div class="form-control-feedback timesheet-filter-icon">
                        <i class="icon-calendar text-muted"></i>
                    </div>
                </div>
            </div>    
            <div class="col-md-4">
                <div class="form-group col-md-10">
                        <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="Users">
                            <?php
                            //$get_user_active_short_list = get_user_active_short_list();
                            $get_user_active_short_list = getTimesheetActiveUserList();
                            if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                                $user_group = ($current_user_id ? $current_user_id : NULL);
                                echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                                foreach ($get_user_active_short_list as $key => $value) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . " </option>";
                                }
                            } else {
                                echo "<option value='' >Select User</option>";
                            }
                            ?>
                        </select>


                </div>
            </div>
        <?php }else{ ?>
            <div class="col-md-8 text-center timesheet-datefil-div">
                <div class="form-group col-xs-4 col-md-4 has-feedback">
                    <input type="text" name="logged_date_filter" value="<?php echo date('j F Y'); ?>" class="form-control date_type" id="logged_date_filter">
                    <div class="form-control-feedback timesheet-filter-icon">
                        <i class="icon-calendar text-muted"></i>
                    </div>
                </div>
            </div>
        <?php } ?> 
            <div class="col-md-2 text-right">
                <h6><label class="text-bold">Office Hours : </label> <label id="office_hours_log_list">00:00</label></h6>
            </div>
        </div>
        <div class="col-md-12">
            <div class="panel panel-white panel-height">
                <div class="panel-body" id="table-timesheet-body">
                    <table id="table_timesheet_list" class="table datatable-basic" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Sr No.</th>
                                <th>Project</th>
                                <th>Task</th>
                                <th>Description</th>
                                <th>Logged Hours</th>
                                <th class="time-list-actionth">Action</th>
                                <th>Logged Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="total-log-list-div">
            <h6><label class="text-bold">Total Log : </label> <label id="total_log_list">00:00:00</label></h6>
        </div>
    </div>
</div>

<?php $this->load->view('timesheet_management/timesheet_modal', $cnt_settings); ?>
<script type="text/javascript" src="<?php echo base_url(). 'assets/js/project/timer.js'; ?>"></script>
<!-- <script type="text/javascript">
    $( document ).ready(function() {
        var taskId;
        var is_admin = "<?php echo $is_admin; ?>";
        var current_user_id = "<?php echo $current_user_id; ?>";
        var getLastTimesheetWorkingDay = "<?php echo $getLastTimesheetWorkingDay; ?>";
        var t_h = 0;
        var t_m = 0;
        var t_s = 0;
        var table_timesheet_list = null;
        var holidays = JSON.parse('<?php echo json_encode($holidays); ?>');
        
        on_load_get_timesheet();//call for check running timer and get running timmer data
        load_table();
    
        //on change project dropdown list
        $('body').on('change', '#timesheet-start-form #project_name', function() {
            $('#timesheet-start-form #task_name').empty();
            var projectId = $(this).val();
            get_tasks_name(projectId);
        });


        //on change project dropdown list change the sprint
        $('body').on('change', '#timesheet-start-form #project_name', function() {
            $('#timesheet-start-form #sprint_name').empty();
            var projectId = $(this).val();
            get_sprint_name(projectId);
        });


        //on selected project name selection display sprint id
        $('body').on('change', '#timesheet-popup-form #project_id', function() {
            $('#timesheet-popup-form #sprint_name').empty();
            var uaccId = $("#timesheet-popup-form #uacc_user_account").val();
            var projectId = $(this).val();
            var popup_modal = true;
            get_sprint_name(projectId, uaccId, popup_modal);
        });
    
        //on popup modal project name selection display task id
        $('body').on('change', '#timesheet-popup-form #project_id', function() {
            $('#timesheet-popup-form #task_id').empty();
            var uaccId = $("#timesheet-popup-form #uacc_user_account").val();
            var projectId = $(this).val();
            var popup_modal = true;
            get_tasks_name(projectId, uaccId, popup_modal);
        });

        //on popup modal on change user name get project names
        $('body').on('change', '#timesheet-popup-form #uacc_user_account', function() {
            $('#timesheet-popup-form #project_id').empty();
            var uaccId = $(this).val();
            var popup_modal = true;
            var add_popup = $(".timesheet_modal .timesheet_submit").attr("name");
            //if(add_popup == "timesheet_submit"){
                get_projects_name(uaccId, popup_modal);
            //}
        });
    
        //on submit button click check validation and start and stop timer
        $(function() {
            $("#timesheet-start-form").validate({
                ignore: '.select2-search__field', // ignore hidden fields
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
                    project_name: "required",
                    task_name: "required",
                    description: "required",
                    sprint_name: "required",
                },
                messages: {
                    project_name: "Please select project name",
                    task_name: "Please select task name",
                    description: "Please enter description",
                    sprint_name: "Please enter sprint name",
                },
                errorPlacement: function(error, element) {
                    if(element.attr("data-label") == "select"){
                        error.insertAfter(element.next('.select2-container'));
                    }else{
                        error.insertAfter(element);
                    }
                },
                submitHandler: function(form) {
                    validate_submit_timer(form);
                }
            });
        });
    
        //remove error
        $(document).on('change', '#project_name', function(){
            var project_val = $(this).val();
            if(project_val) {
                $('#project_name-error').remove();
            }
        });
        $(document).on('change', '#task_name', function(){
            var task_name_val = $(this).val();
            if(task_name_val) {
                $('#task_name-error').remove();
            }
        });
        $(document).on('change', '#timesheet_modal #project_id', function(){
            var project_id = $(this).val();
            if(project_id) {
                $('#project_id-error').remove();
            }
        });
        $(document).on('change', '#timesheet_modal #task_id', function(){
            var task_id = $(this).val();
            if(task_id) {
                $('#task_id-error').remove();
            }
        });
        $(document).on('change', '#sprint_name', function(){
            var project_val = $(this).val();
            if(project_val) {
                $('#sprint_name-error').remove();
            }
        });

        $(".date_type").datetimepicker({
            format: 'DD MMMM YYYY',
        });

        if(is_admin){
            $(".log-date-picker").datetimepicker({
                format: 'DD MMMM YYYY',
                daysOfWeekDisabled: [0],
            });
        }else{
            $(".log-date-picker").datepicker({
                format: 'dd M yyyy',
                endDate: new Date(),
                startDate: new Date("<?php echo $AfterLastDayDate; ?>"),
                autoclose: true,
                beforeShowDay: function (date) {
                    var get_month = date.getMonth();
                    var get_year = date.getFullYear();
                    var saturday_count_month = count_month_saturdays(get_year, get_month);
                    var day = date.getDay();
                    var holidays = JSON.parse('<?php echo json_encode($holidays); ?>');
                    var dates = ("0" + (date.getMonth() + 1)).slice(-2) +'/'+ ("0" + date.getDate()).slice(-2) +'/'+ date.getFullYear();
                    if($.inArray( dates, holidays ) !== -1 ){
                        return false;
                    }
                    if(day == 0){
                        return false;
                    }else if(day == 6){
                        if(Math.ceil(date.getDate() / 7) == 1 || Math.ceil(date.getDate() / 7) == 2 || Math.ceil(date.getDate() / 7) == 3){
                            return false;
                        }else if(Math.ceil(date.getDate() / 7) == 4 && saturday_count_month == 5 ){
                            return false;
                        }else{
                            return true;
                        }
                    }
                    return true;
                }
            });
        }

        $("#timesheet_month").datetimepicker({
            format: 'MMMM YYYY',
            defaultDate: new Date(),
            useCurrent: false,
            maxDate: new Date(),
        });
    
        $('body').on('focus',"#timesheet-popup-form .log-time", function(){
            $(this).datetimepicker({
              //format:'HH:mm A',
              format:'HH:mm',
              useCurrent: false,
              showClose:true,
              widgetPositioning: {
                  horizontal: "auto",
                  vertical: "top",
              },
            });
        });
    });
    
    //on filter logged date change
    $(document).on('blur', '#logged_date_filter', function() {
        load_table();
    });

    $('body').on('change', '#user_account', function() {
        load_table();
    });

    //get task name on change project dropdown
    function get_projects_name(uaccId=null, popup_modal=null){
        var pass_url = "<?php echo $get_projects; ?>";
        $.ajax({
            url: pass_url,
            type: 'POST',
            async:false,
            data: {'uacc_id': uaccId},
            dataType: "json",
            beforeSend: function () {
                if(!popup_modal){
                    waitingDialog.show('Please Wait...');
                }
            },
            success: function(returnData) {
                if (returnData.is_success && returnData.response) {
                    if(popup_modal){
                        var dbSelect = $('#timesheet-popup-form #project_id');
                    }
                    var get_tasks = returnData.response;
                    dbSelect.empty();
                    dbSelect.append($('<option/>', {
                        value: '',
                        text: 'Select Project',
                    }));
                    $.each(get_tasks, function(key, value) {
                        var project_id = value.project_id;
                        var project_name = value.project_name;
                        dbSelect.append($('<option/>', {
                            value: project_id,
                            text: project_name
                        }));
                    });
                }
            },
            complete: function () {
                if(!popup_modal){
                    waitingDialog.hide();
                }
            }
        }); 
    }
    
    //get task name on change project dropdown
    function get_tasks_name(projectId=null, uaccId = null, popup_modal=null){
        if($.isNumeric(projectId)){
            var pass_url = "<?php echo $get_tasks_data; ?>";
            $.ajax({
                url: pass_url,
                type: 'POST',
                async:false,
                data: {'pro_id': projectId, 'uacc_id': uaccId},
                dataType: "json",
                beforeSend: function () {
                    if(!popup_modal){
                        waitingDialog.show('Please Wait...');
                    }
                },
                success: function(returnData) {
                    if (returnData.is_success && returnData.response) {
                        if(popup_modal){
                            var dbSelect = $('#timesheet-popup-form #task_id');
                        }else{
                            var dbSelect = $('#timesheet-start-form #task_name');
                        }
                        var get_tasks = returnData.response;
                        dbSelect.empty();
                        dbSelect.append($('<option/>', {
                            value: '',
                            text: 'Select Task',
                        }));
                        $.each(get_tasks, function(key, value) {
                            var task_id = value.id;
                            var task_name = value.name;
                            dbSelect.append($('<option/>', {
                                value: task_id,
                                text: task_name
                            }));
                        });
                    }
                },
                complete: function () {
                    if(!popup_modal){
                        waitingDialog.hide();
                    }
                }
            }); 
        }
    }
    function get_sprint_name(projectId, uaccId = null){
        if($.isNumeric(projectId)){
            var pass_url = "<?php echo $get_sprint_data; ?>";
            $.ajax({
                url: pass_url,
                type: 'POST',
                async:false,
                data: {'pro_id': projectId, 'uacc_id': uaccId},
                dataType: "json",
                success: function(returnData) {
                    if (returnData.is_success && returnData.response) {
                        var dbSelect = $('#timesheet-start-form #sprint_name');
                        var get_sprints = returnData.response;
                        dbSelect.empty();
                        dbSelect.append($('<option/>', {
                            value: '',
                            text: 'Select Sprint',
                        }));
                        $.each(get_sprints, function(key, value) {
                            var sprint_id = value.id;
                            var sprint_name = value.sprint_name;
                            dbSelect.append($('<option/>', {
                                value: sprint_id,
                                text: sprint_name
                            }));
                        });
                    }
                }
            }); 
        }
    }
    
    //validation check on start button click
    function validate_submit_timer(form){
        var is_start_time = true;
        var is_stop_timer = false;
        var url = "<?php echo $start_timer_url; ?>";
        var stop_url = "<?php echo $stop_timer_url; ?>";
        var pass_data = $(form).serialize();
        var submit_ele = $("#timesheet-start-form :submit").attr('id');
        if(submit_ele == "stop-timer"){
            url = stop_url;
            is_start_time = false;
            is_stop_timer = true;
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: pass_data,
            dataType: "json",
            beforeSend: function () {
            },
            success: function(returnData) {
                if (returnData.is_success) {
                    to_start();//start timer and also stop timer
                    show_stack('success',returnData.msg_string);
                    setTimeout(function() {
                        $('.alert.bg-success').fadeOut();
                    }, 4000);
                    if(is_stop_timer){
                        setTimeout(function () {
                            location.reload(true);
                        }, 2000);
    
                        // setTimeout(function(){
                        //     waitingDialog.show('Please Wait...');
                        //     $("#body").load("<?php echo $cnt_url; ?>", function(data, status, jqXGR) { 
                        //         waitingDialog.hide();
                        //     });
                        //     on_stop_load_page();
                        // },2000);
                    }
                }else{
                    show_stack('error',returnData.msg_string);
                    setTimeout(function() {
                        $('.alert.bg-danger').fadeOut();
                    }, 4000);
                }
            },
            complete: function () {
                if(is_stop_timer){
                    $('.timer-btn').attr("disabled", true);
                }
            }
        });   
    }
    
    //function when load page in body
    function on_stop_load_page(){
        var body_div = $('#body');
        body_div.removeClass();
        body_div.addClass('no-banner  pace-done');
        body_div.removeAttr("style");
    }
    
    //on page load get currently start timesheet data
    function on_load_get_timesheet(){
        var url = "<?php echo $get_running_request; ?>";
        $.ajax({
            url: url,
            type: 'POST',
            dataType: "json",
            beforeSend: function () {
            },
            success: function(returnData) {
                if(returnData.is_success && returnData.response){
                    var data = returnData.response;
                    var pro_id = data.pro_id;
                    var task_id = data.task_id;
                    var description = data.description;
                    var logged_hours = data.logged_hours;
                    var t_h = $.trim(data.t_h);
                    var t_m = $.trim(data.t_m);
                    var t_s = $.trim(data.t_s);
                    $("#t_h").attr("data-t",t_h);
                    $("#t_m").attr("data-t",t_m);
                    $("#t_s").attr("data-t",t_s);
                    //set_timer_val(t_h, t_m, t_s);
                    to_start();
                    $('#timesheet-start-form #project_name').val(pro_id).trigger('change');
                    $("#timesheet-start-form #description").val(description);
                    $('#timesheet-start-form #task_name').val(task_id).trigger('change');
                }
            },
            complete: function () {
            }
        });
    }
    
    //load datatable
    function load_table(){
        var is_working_days_gap;
        var is_working_days_timesheet;
        var pass_data;
        var logged_date_filter = $("#logged_date_filter").val();
        if(is_admin){
            var user_account = $("#user_account").val();
            pass_data = {"logged_date_filter": logged_date_filter, "user_account": user_account }
        }else{
             pass_data = {"logged_date_filter": logged_date_filter};
        }
        table_timesheet_list = $('#table_timesheet_list').DataTable({
            "paging":   false,
            //"ordering": false,
            "searching": false,
            "info": false,
            responsive:true,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[6, "DESC"]],
            "ajax": {
                "url": "<?=$filter_link?>",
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
            "columnDefs": [{"targets": [0,1,2,3,4,5],"orderable": false,className: "text-left"},
                           {"targets": [6],visible: false,className: "text-left"},
                        ],
            "drawCallback": function( settings ) {
                //get day is working days and check date is allow to change
                var get_response = settings.json;
                // console.log(get_response);return false;
                var recordsFil = get_response.recordsFiltered;
                is_working_days_gap = get_response.is_working_days_gap;
                is_working_days_timesheet = get_response.is_working_days_timesheet;
                if(!is_admin){
                    if(is_working_days_timesheet && is_working_days_gap){
                        $("#table_timesheet_list .time-list-actionth").css("display", "block");
                    }else{
                        $("#table_timesheet_list .time-list-actionth").css("display", "none");
                        if(recordsFil > 0){
                            $("#table_timesheet_list td:last-child").css("display", "none");
                        }
                    }
                }
                $("#office_hours_log_list").html(get_response.office_hours);
                $("#total_log_list").html(get_response.day_log_hours);
                waitingDialog.hide();
            }            
        });
    
        $('#table_timesheet_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });
    
        $('#table_timesheet_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
    
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    
        $(document).on("click", ".timesheet-delete-btn", function () {
            $this = $(this);
            var timesheet_id = $this.attr("data-id");
            taskId = $this.attr("data-task-id");
            if($.isNumeric(timesheet_id)){
                delete_task_id = timesheet_id;
                delete_task_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_task_id = null;
                delete_task_row = null;
                delete_table_select = null;
            }
        });
    
        //For delete password script
        $("#timesheet_delete_modal button.confirm").on("click", function () {
          if (delete_task_id && delete_task_row) {
              var url = "<?php echo $delete_link; ?>" + delete_task_id+"/"+taskId;
              $.ajax({
                  url: url,
                  type: "GET",
                  beforeSend: function () {
                      $('.confirm').attr('disabled', 'disabled');
                      $('.delete-pass-btn-loader').show();
                  },
                  success: function (returnData) {
                      if (returnData) {
                          $("#timesheet_delete_modal").modal('hide');
                          $(".modal-backdrop").remove();
                          if (returnData.is_success) {
                              show_stack('success',returnData.msg_string);
                                setTimeout(function () {
                                    location.reload(true);
                                }, 2000);
                          } else {
                              show_stack('error',returnData.msg_string);
                              setTimeout(function() {
                                 $('.alert.bg-danger').fadeOut();
                              }, 7000);
                          }
                      } else {
                           show_stack('error','Server encounter an error');
                      }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                       show_stack('error','Server encounter an error');
                  },
                  complete: function () {
                      $('.confirm').removeAttr("disabled");
                      $('.delete-pass-btn-loader').hide();
                  }
              });
          }
        });
    }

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

    /**This function use for count saturdays of passing month */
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

    //not open dropdown after clear
    $("#user_account").select2({
        allowClear: true
    }).on("select2:unselecting", function(e) {
        $(this).data('state', 'unselected');
    }).on("select2:open", function(e) {
        if ($(this).data('state') === 'unselected') {
            $(this).removeData('state'); 
            var self = $(this);
            setTimeout(function() {
                self.select2('close');
            }, 0);
        }    
    });

    //script for out of office
    $('#out_office').click(function() { 
        if ($(this).is(':checked')) {
            $.ajax({
                url: '<?= $check_inout_time ?>',
                type: 'POST',
                data: {
                    out_office: 1
                },
                success: function(response) {
                    var returnData = JSON.parse(response);
                    if (returnData.is_success) {
                        return true;
                    }else{
                        $('#out_office').prop('checked', false);
                        $('#error-message').text('You can not check in office.');
                    }
                }
            });
        }else{
            $('#error-message').text('');
        }    
    });

    
</script> -->