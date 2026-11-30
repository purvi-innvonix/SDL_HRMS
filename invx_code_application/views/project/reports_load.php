<?php
    $project_detail_data = $label_error = $pro_id = NULL;
    $allow_edit = $allow_add = $allow_delete = $allow_view = FALSE;
    $textCenter = "text-center";
    $pro_id;
    if(isset($project_id) && !empty($project_id)){
        $pro_id = $project_id;
    }
    $currentUserId = $this->load->get_var("current_user")['uacc_id'];

    if($cnt_settings && !empty($cnt_settings)){
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $childs = $child["childs"];
        $is_cnt_settings = TRUE;
        $is_view = $child["cnt_17_1_1"];
        $is_add = $child["cnt_17_1_2"];
        $is_edit = $child["cnt_17_1_3"];
        $is_delete = $child["cnt_17_1_4"];


        if($this->auth->is_privileged($is_view["privilege_key"], $this->load->get_var("can_view"))){
            $allow_view = TRUE;
        }
        if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add"))){
            $allow_add = TRUE;
        }
        if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
            $allow_edit = TRUE;
            $textCenter = "";
            $label_error = '<span class="require-sym">*</span>';
        }
        if($this->auth->is_privileged($is_delete["privilege_key"], $this->load->get_var("can_delete"))){
            $allow_delete = TRUE;
        }
    }
    $reports_base_url = base_url()."projects/reports/";
    $back = $cnt["url"];
    $filter_link = $reports_base_url . "filter_data/";
    $post_reportss =  $reports_base_url . "post/";
    $put_reportss =  $reports_base_url . "put/";
    $delete_reportss =  $reports_base_url . "delete/";
    $reports_name_exists = $reports_base_url . "reports_name_exists/";
    $get_multiple_assignee = $reports_base_url. "get_multiple_assignee/";
    $get_reportss_details = $reports_base_url. "get_reportss_details/";
    $updatereportsAssignStatus = $reports_base_url. "updatereportsAssignStatus/";
    $updatereportsInprogress = $reports_base_url. "updatereportsInprogress/";
    $get_project_members = getProjectMembers($pro_id);
    $get_change_requests = getChangeRequests($pro_id);
    $get_reports_assign_members = get_task_assign_members($pro_id);
    $task_assign_status = $this->config->item("task_assign_status");

    $get_pie_chart_data = $reports_base_url . "get_pie_chart_data/";
    $profit_lose_data = $reports_base_url . "profit_lose_data/";
    $get_hours_est_graf = $reports_base_url . "get_hours_est_graf/";

    /* if($allow_edit){
      $filter_link = $task_base_url . "filter_data/";
      $get_project_tasks = getProjectTasks($pro_id);
    }else{
      $get_project_tasks = get_tasks_details($pro_id, $currentUserId);
    } */
    ?>
<style>
#table_taks_list th:nth-child(2), .sub-task-tbl td:nth-child(2){
  width: 21% !important;
  min-width: 23%;
  max-width: 23%;
  word-break: break-all;
}
</style>

<div class="row">
    <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 report-table-div" id="report-table-contain">
        <div id="report_tab_contain">
            <!-- <div class="clearfix"></div> -->
            <div class="nav-group-tab-btn">
                <div class="page-header page-header-default">
                    <div class="page-header-content">
                        <div class="page-title report-title">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified navbar-tabs ">
                                    <li class="task-report-tab active" id="task_report_tab" data-tab="1"><a href="#solid-tab1" data-toggle="tab" aria-expanded="false"><b>Task Report</b></a>
                                    </li>
                                    <li class="user-report-tab" data-tab="2" id="user_report_tab"><a href="#solid-tab2" data-toggle="tab" aria-expanded="true"><b>User Report</b></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="project_head col-lg-4 col-md-4 col-sm-12 col-xs-12"  id="start_range_div1">
                                <div class="pro_fil_switch has-feedback has-feedback-right" id="report-range">
                                    <input type="text" class="form-control daterange-basic" name="report_date_range" id="report_date_range" placeholder="Start Date Range">
                                    <div class="form-control-feedback">
                                        <i class="icon-calendar text-muted"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="project_head col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="pro_head_check">
                                    <label class="control-label" for="filter-dropdown">Project task:</label>
                                </div>
                            
                                <div class="pro_fil_switch project_task_div">
                                    <select class="select form-control" name="project_task[]" id="project_task">
                                    <option value='' selected='selected' disabled='disabled'>Project task</option>
                                    <option value="1">All</option>
                                    <option value="2">Project Only</option>
                                    <option value="3">Cr Only</option>
                                    </select> 
                                </div>
                                
                            </div>
                            <!-- <div class="project_head">  CR DIV
                                <div class="pro_head_check">
                                    <label class="control-label" for="filter_checkbox">Include CRs:</label>
                                </div>
                                <div class="pro_fil_switch">
                                    <div class="clearfix"></div>
                                    <label class="switch">
                                    <input type="checkbox" name="include_crs" id="include_crs" value="1">
                                    <span class="slider round"></span>
                                    </label>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="taskTab">
            <div class="clearfix"></div>
            <table id="reports_table" class="table datatable-basic" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Task</th>
                        <th>Assignee</th>
                        <th>Status</th>
                        <th>Estimated Hours</th>
                        <th>Actual Hours</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="row" id="userTab">
            <div class="clearfix"></div>
            <table id="user_table" class="table datatable-basic" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Username</th>
                        <th>Estimated Hours</th>
                        <th>Actual Hours</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

    <!-- Pie Chart Div Start -->
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 pie-chart-div">
        <div class='costing-graf'>
            <div class="card-body"> <!-- PIE CHART -->
                <div class="chart-container pie-chart">
                    <canvas id="pie_chart"></canvas>
                </div>
            </div> 
        </div>
    <!-- END PIE CHART -->

        <div class='task-profit-css'> <!-- task completed div -->
            <h6><lable> <b> Profit / Lose </b></lable> <b> <lable class='profit-color' id='profitLoseAmount'>  </lable> </b> </h6>
        </div>
        <div class='task-show-profit'> 
            <b> <lable id='profitLose'>  </lable> </b>
        </div> <!-- End -->

        <div id="report-tab-hours"> 
            <div class='task-hours-css'> <!-- task completed div -->
                <h6><lable> <b>Task completed on time </b></lable>  </h6>
            </div>
            <div class='task-calculation-div'> 
                <b> <lable id='comp_on_time'>  </lable></b> / <b> <lable id='all_comp_task'>  </lable></b>
            </div> <!-- End -->

            <div class='task-overdue-css'> <!--task overdue div -->
                <h6><lable> <b>Task overdue </b></lable>  </h6>
            </div>
            <div class='task-calculation-div'> 
                <b> <lable id='comp_due_time'>  </lable> </b> / <b> <lable id='all_comp_over_task'>  </lable></b>
            </div> <!-- End -->

            <div class='task-totalhours-css'> <!-- task total working hours -->
                <h6><lable> <b> Total hours worked </b></lable></h6>
            </div>
            <div class='task-calculation-div'> 
                <b> <lable id='total_actual_hours'>  </lable></b>
            </div> <!-- End -->

            <div class='task-totalhours-css'> <!-- task total working hours -->
                <h6><lable> <b>Total hours billed </b></lable> </h6>
            </div>
            <div class='task-calculation-div'> 
                <b> <lable id='total_billed_hours'> </lable></b>
            </div> <!-- End -->

            <div class='task-totalhours-css'> <!-- task total working hours -->
                <h6><lable> <b>Total hours estimated </b></lable> </h6>
            </div>
            <div class='task-calculation-div'> 
                <b><lable id='total_est_hours'> </lable></b>
            </div> <!-- End -->
        </div>

        <div id="user-tab-graf" class="user-tab-graf-div">
        <div class="card-body"> <!-- doughnut_chart CHART -->
            <div class="chart-container pie-chart">
                <canvas id="doughnut_chart"></canvas>
            </div>
        </div> <!-- END doughnut_chart CHART -->
        </div>

    </div> <!-- End Pie Chart div -->

    <!-- Costing and Budget amount Div -->
    <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">
        <div class='costing-cal-div'>
            <div> 
                <h6><lable> <b>Costing </b></lable>  </h6>
            </div>
            <div>
                <h6><lable class='lable-consting' id='costingAmount'> </lable> </h6>
            </div>

            <div> 
                <h6><lable> <b>Budget </b></lable>  </h6>
            </div>
            <div>
                <h6><lable class='lable-consting' id='budgetAmount'> </lable> </h6>
            </div>
        </div>
    </div>
    <!-- End Costing and budget amount -->

</div>

<script type="text/javascript">
    var pro_id = "<?php echo $pro_id ?>";
    var task_assign_status = [];
    var projectTask = null;
    task_assign_status = <?php echo json_encode($task_assign_status); ?>;

    $( document ).ready(function() {
        $('#userTab').hide();
        $('#user-tab-graf').hide();
        var reports_table;
        var user_table;
        var passTabPara = 1;
        load_table(passTabPara=1);
        makechart(); //load pie chart data
        getProfitLose(); //load profit and lose data 
        
        //on click task report tab to show all data task related
        $(document).on('click', '#task_report_tab', function(){
            load_table(passTabPara=1); 
            $('#taskTab').show();
            $('#report-tab-hours').show();
            $('#userTab').hide();
            $('#user-tab-graf').hide();
        });

        //on click user report tab to show all data user related
        $(document).on('click', '#user_report_tab', function(){
            load_table(passTabPara=2);   
            $('#userTab').show();
            $('#user-tab-graf').show();
            $('#taskTab').hide();
            $('#report-tab-hours').hide();
            getEstHoursGraf();
        });

        //By change on date Range picker
        $('body').on('click', '.pro-list-date-filter', function(){
            load_table(passTabPara);
        });

        //starting Date Range filter
        $(document).on('focus',"#report_date_range", function(){
            $('.monthselect').addClass("form-control");
            $(this).daterangepicker({
                showDropdowns: true,
                drops: 'left',
                opens: 'center',
                applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear',
                },
            });
            $('.monthselect').addClass("form-control");
            $(this).on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
                $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
                $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
                load_table(passTabPara);
            });
        });

        //month and year dropdown list add class
        $('body').on('click', '#report-range', function() {
            $(".monthselect").addClass("form-control");
            $(".yearselect").addClass("form-control");
        });

        $('#project_task').on('select2:select', function (e) {
            projectTask = $('#project_task').val();
            load_table(passTabPara);
        });

        //load data table
        function load_table(passTabPara){
            var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            var start_range = (start_range_val) ? (start_range_val) : '';
            var end_range = (end_range_val) ? (end_range_val) : '';

            //var include_crs = $('#include_crs').val(); 
            if(passTabPara == 1){
                reports_table = $('#reports_table').DataTable({
                    responsive:true,
                    'iDisplayLength': 10,
                    "processing": true,
                    "serverSide": true,
                    "destroy": true,
                    //"order": [[9, "desc"]],
                    'createdRow': function( row, data, dataIndex ) {
                        $(row).addClass('pro-list-tr');
                    },
                    "ajax": {
                        "url": "<?=$filter_link?>",
                        "type": "POST",
                        "data": {   
                            "passTabPara": passTabPara,
                            "pro_id": pro_id,
                            "start_range": start_range,
                            "end_range": end_range,
                            "projectTask": projectTask,
                        },
                    },
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search",
                        "infoFiltered": "",
                        'loadingRecords': '&nbsp;',
                        'processing': waitingDialog.show('Please Wait...'),
                    },
                    "columnDefs": [{"targets": [ 0, 2],"orderable": false},
                                    // {"targets": [ 6 ],className: "text-center","orderable": false},  
                                    // {"targets": [ 7 ],"orderable": true,className: "text-center",visible:false}, 
                                    ],
                    "drawCallback": function( settings ) {
                        waitingDialog.hide();
                    }                          
                });
                $('#reports_table').on( 'page.dt', function () {
                    waitingDialog.show('Please Wait...');
                });
                $('#reports_table').on( 'length.dt', function ( e, settings, len ) {
                    waitingDialog.show('Please Wait...');
                });
                $('.dataTables_length select').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'auto'
                });
            }else if(passTabPara == 2){
                user_table = $('#user_table').DataTable({
                    responsive:true,
                    'iDisplayLength': 10,
                    "processing": true,
                    "serverSide": true,
                    "destroy": true,
                    //"order": [[9, "desc"]],
                    'createdRow': function( row, data, dataIndex ) {
                        $(row).addClass('pro-list-tr');
                    },
                    "ajax": {
                        "url": "<?=$filter_link?>",
                        "type": "POST",
                        "data": {   
                            "passTabPara": passTabPara,
                            "pro_id": pro_id,
                            "start_range": start_range,
                            "end_range": end_range,
                            "projectTask": projectTask,
                        },
                    },
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search",
                        "infoFiltered": "",
                        'loadingRecords': '&nbsp;',
                        'processing': waitingDialog.show('Please Wait...'),
                    },
                    "columnDefs": [{"targets": [ 0 ],"orderable": false},
                                    // {"targets": [ 6 ],className: "text-center","orderable": false},  
                                    // {"targets": [ 7 ],"orderable": true,className: "text-center",visible:false}, 
                                    ],
                    "drawCallback": function( settings ) {
                        waitingDialog.hide();
                    }                          
                });
                $('#user_table').on( 'page.dt', function () {
                    waitingDialog.show('Please Wait...');
                });
                $('#user_table').on( 'length.dt', function ( e, settings, len ) {
                    waitingDialog.show('Please Wait...');
                });
                $('.dataTables_length select').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'auto'
                });
            }
        }
        //On caret button click get details of multiple members
        $(document).on('click', '.tasks-list-arrow', function () {
            var task_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = reports_table.row( tr );
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else {// Open this row
                if (task_id) {
                    var url = "<?php echo $get_multiple_assignee; ?>";
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {task_id: task_id},
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...')
                        },
                        success: function (returnData) {
                            var store_record;
                            var status_word;
                            var taskId;
                            if (returnData) {
                                if (returnData.is_success) {
                                    var response = returnData.response;
                                    if (response && response.length > 0) {
                                        store_record = "<table class='table datatable-basic sub-task-tbl pro-list-tbl-cls pro-child-tr' id='pro-child-tr'>";
                                        response.forEach(function(e) {
                                            //var billable_hours = "0 h";
                                            var actual_hours = "0 h";
                                            var estimated_hours = "0 h";
                                            var id = null;
                                            var taskStatusIcon;
                                            var id = e.id;
                                            var taskId = e.task_id;
                                            var assign_user_name = e.assign_user_name;
                                            var task_status = e.task_status;
                                            //let amountField = '20 USD';

                                            if(e.billable_hours){
                                                var get_assi_bill = e.billable_hours;
                                                var get_hrs = get_assi_bill.slice(0, get_assi_bill.length - 3);
                                                billable_hours = get_hrs+" h";
                                            }
                                            
                                            if(e.total_actual_hours){
                                                var get_actual_hours = e.total_actual_hours;
                                                var get_act_hrs = get_actual_hours.slice(0, get_actual_hours.length - 3);
                                                actual_hours = get_act_hrs+" h";
                                            }

                                            if(e.estimated_hours){
                                                var get_estimated_hours = e.estimated_hours;
                                                var get_esti_hrs = get_estimated_hours.slice(0, get_estimated_hours.length - 3);
                                                estimated_hours = get_esti_hrs+" h";
                                            }

                                            if(e.billable_hours && e.total_actual_hours){
                                                var billDate = new Date("November 13, 2013 " + e.billable_hours);
                                                var billDateCom = billDate.getTime();
                                                var actDate = new Date("November 13, 2013 " + e.total_actual_hours);
                                                var actDateCom = actDate.getTime();
                                                if(billDateCom < actDateCom) {
                                                actual_hours = "<span class='text-danger'>"+actual_hours+"</span>";
                                                }
                                            }

                                            task_assign_status.forEach(function(e) {
                                                if (e.key == task_status){
                                                    status_word = e.value;
                                                }
                                            });
                                            
                                            store_record += "<tr class='sub-task-tr-list' task-id='"+taskId+"'><td></td><td></td><td align='left'>"+assign_user_name+"</td><td>"+status_word+"</td><td>"+estimated_hours+"</td><td>"+actual_hours+"</td><td></td></tr>";
                                        });
        
                                        store_record += "</table>";
                                    }
                                    row.child( store_record ).show();
                                    tr.addClass('shown');
        
                                    var closet_td = $('.pro-child-tr').closest('td');
                                    $(closet_td).css("padding", "0px 0px 3px 0px");
                                }else{
                                    show_stack('error',returnData.msg_string);
                                    setTimeout(function() {
                                        $('.alert.bg-danger').fadeOut();
                                    }, 4000);  
                                }
                            } else {
                                show_stack('error','Server encounter an error');
                                setTimeout(function() {
                                    $('.alert.bg-danger').fadeOut();
                                }, 4000);
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                            setTimeout(function() {
                                $('.alert.bg-danger').fadeOut();
                            }, 4000);
                        },
                        complete: function () {
                            waitingDialog.hide();
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            }
        });
            
        //Load pie chart data
        function makechart(){
            $.ajax({
                "url": "<?=$get_pie_chart_data?>",
                "type": "POST",
                "data": { "action": 'fetch',
                          "pro_id": pro_id,   
                        },
                dataType:"JSON",
                success:function(data){
                    var language = [];
                    var total = [];
                    var color = [];

                    for(var count = 0; count < data.length; count++)
                    {
                        language.push(data[count].language);
                        total.push(data[count].total);
                        color.push(data[count].color);
                    }

                    var chart_data = {
                        labels:language,
                        datasets:[
                            {
                                label:'Vote',
                                backgroundColor:color,
                                color:'#fff',
                                data:total
                            }
                        ]
                    };

                    var group_chart1 =  $('#pie_chart');
                    
                    var graph1 = new Chart(group_chart1, {
                        type:"pie",
                        data:chart_data,
                        options: {
                            plugins: {
                                needle:false,
                            }
                        }
                    });
                }
            });
        }

        /**get all profit lose data */
        function getProfitLose(){
            var getUrl = "<?=$profit_lose_data?>";
            $.ajax({
                    url: getUrl,
                    type: "POST",
                    data: { "pro_id": pro_id, },
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if(returnData){
                            if(returnData.is_success){
                                let getProfitLoseData = returnData.return_data;
                                let costingVal = getProfitLoseData.costingVal;
                                let budgetVal = getProfitLoseData.projectBudget;
                                let profitLoseAmount = getProfitLoseData.profitAmount;
                                let profitLose = getProfitLoseData.passProfitVal;
                                let getAllCompTask = getProfitLoseData.getAllCompletedTask;
                                let getOnTimeComp = getProfitLoseData.getOnTimeComTask;
                                let getDueTimeComp = getProfitLoseData.getDueTimeComTask;
                                let getTotalWorkedHours = getProfitLoseData.getTotalActualHours;
                                let getTotalBilledHours = getProfitLoseData.getTotalBilledHours;
                                let getTotalEstHours = getProfitLoseData.getTotalEstimatedHours;
                                
                                document.getElementById('costingAmount').innerHTML = costingVal; 
                                document.getElementById('budgetAmount').innerHTML = budgetVal; 
                                document.getElementById('profitLoseAmount').innerHTML = profitLoseAmount; 
                                document.getElementById('profitLose').innerHTML = profitLose; 
                                document.getElementById('all_comp_task').innerHTML = getAllCompTask;
                                document.getElementById('comp_on_time').innerHTML = getOnTimeComp;
                                document.getElementById('all_comp_over_task').innerHTML = getAllCompTask;
                                document.getElementById('comp_due_time').innerHTML = getDueTimeComp;
                                document.getElementById('total_actual_hours').innerHTML = getTotalWorkedHours;
                                document.getElementById('total_billed_hours').innerHTML = getTotalBilledHours;
                                document.getElementById('total_est_hours').innerHTML = getTotalBilledHours;
                                
                            }else{
                                show_stack('error',returnData.msg_string);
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

        /***get all user estimated hours graf */
        function getEstHoursGraf(){
            $.ajax({
                "url": "<?=$get_hours_est_graf?>",
                "type": "POST",
                "data": { "action": 'get_est_data',
                          "pro_id": pro_id,   
                        },
                dataType:"JSON",
                success:function(data){
                    var language = [];
                    var total = [];
                    var color = [];
                    var storeVal = [];

                    for(var count = 0; count < data.length; count++)
                    {
                        language.push(data[count].language);
                        total.push(data[count].total);
                        let hourTotal = data[count].total;
                        let replaceString = hourTotal.replace('.', ':');
                        storeVal.push(replaceString);
                        color.push(data[count].color);
                    }

                    //estimated hours calculation
                    let sum = storeVal.reduce((acc, time) => acc.add(moment.duration(time)), moment.duration());
                    let totalEstimatedHours = [Math.floor(sum.asHours()), sum.minutes()].join(':');

                    //dataset chartdeta
                    var chart_data = {
                        labels:language,
                        datasets:[
                            {
                                label:'Vote',
                                backgroundColor:color,
                                color:'#fff',
                                data:total
                            }
                        ]
                    };

                    Chart.pluginService.register({
                        beforeDraw: function(chart) {
                            chart.clear();
                            var width = chart.chart.width,
                                height = chart.chart.height,
                                ctx = chart.chart.ctx,
                                type = chart.config.type;

                            if (type == 'doughnut'){
                                var percent = Math.round((chart.config.data.datasets[0].data[0] * 100) /
                                                (chart.config.data.datasets[0].data[0] +
                                                chart.config.data.datasets[0].data[1]));
                                var oldFill = ctx.fillStyle;
                                var fontSize = ((height - chart.chartArea.top) / 100).toFixed(2);

                                ctx.restore();
                                ctx.font = fontSize + "em sans-serif";
                                ctx.textBaseline = "middle";

                                var text = totalEstimatedHours+' h',
                                    textX = Math.round((width - ctx.measureText(text).width) / 2),
                                    textY = (height + chart.chartArea.top) / 2;

                                ctx.fillText(text, textX, textY);
                                ctx.save();
                            }
                        }             
                    });

                    var group_chart2 = $('#doughnut_chart');
                
                    var graph2 = new Chart(group_chart2, {
                        type:"doughnut",
                        data:chart_data,
                        options: {
                            tooltips: {
                                callbacks: {
                                    title: function(tooltipItem, data) {
                                        return data['labels'][tooltipItem[0]['index']] +' - '+data['datasets'][0]['data'][tooltipItem[0]['index']].replace(".", ":");
                                    },
                                    label: function(tooltipItem, data) {
                                       // labels: false
                                    },
                                    afterLabel: function(tooltipItem, data) {
                                    }
                                }
                            },
                            legend: {
                                display: false
                            },
                            plugins: {
                                needle:false,
                            }
                            
                        }
                    });
                }
            });
        }


    });

    $(".select").select2();
</script>