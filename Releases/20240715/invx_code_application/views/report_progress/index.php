<?php

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$isAllowEdit = $isAllowDelete = false;

// $post_link = NULL;
// $put_link = NULL;
// $delete_link = NULL;
// $profile_link = NULL;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
    $get_timeline_chart_data = $cnt["url"]. "get_timeline_chart_data/"; //get timeline chart data 
    $get_daughchart_data = $cnt["url"]. "get_daughchart_data/";
    $filter_link = $cnt["url"] . "filter_data/";
    $getUserProject = $cnt["url"] . "getUserProject/";
    $report_export_link = $cnt["url"] . "report_export_link/";;
}
$getActiveUser = get_user_list_of_all(); //get all user list
$getAllProjectName = get_project_data(NULL, $reportArray=TRUE); //get all project name

?>

<style>
/* Multiselect css */
.multiselect-filtering + .btn-group,
.multiselect-filtering + .btn-group .multiselect-container.dropdown-menu{
    width:100%;
}

</style>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3 class="project_head">
                <span class="text-semibold">
                    <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?>
                </span>
            </h3>
        </div>
    </div>
</div>


<div class="row"> <!-- All multiple filter div row -->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
       
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 user-dropdown-div user-border-css"> <!-- User Filter Div -->
            <select class="multiselect-filtering" multiple="multiple" name="userList[]" id="userList" data-placeholder="Team">
                <option value="" disabled="disabled"> Team </option>
                <?php 
                $field_value = "";
                if(!empty($getActiveUser && count($getActiveUser) > 0)){               
                    foreach ($getActiveUser as $key => $value) {
                        echo "<option value='" . $value['uacc_id'] . "' ".($field_value == $value['uacc_id'] ? 'selected': '').">" .ucfirst($value['first_name']).' '.ucfirst($value['last_name']). "</option>";
                    }
                }
                ?>
            </select>
        </div> <!-- End -->
                
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 user-dropdown-div project-dropdown-div"> <!-- Project Filter Div -->
            <select class="multiselect-filtering" multiple="multiple" name="projectList[]" id="projectList" data-placeholder="Project">
                <option value="" disabled="disabled"> Project </option>
                <?php 
                $field_value = "";
                if(!empty($getAllProjectName && count($getAllProjectName) > 0)){               
                    foreach ($getAllProjectName as $key => $value) {
                        echo "<option value='" . $value['project_id'] . "' ".($field_value == $value['project_id'] ? 'selected': '').">" .ucfirst($value['project_name']). "</option>";
                    }
                }
                ?>
            </select>
        </div> <!-- End -->

        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 user-dropdown-div date-filter-css"> <!-- Date Filter Div -->
            <div class="project_head" id="range_date_div">
                <div class="pro_fil_switch has-feedback has-feedback-right" id="report-range">
                    <input type="text" class="form-control daterange-basic" name="start_date_range" id="start_date_range" placeholder="Date Range">
                    <div class="form-control-feedback">
                        <i class="icon-calendar text-muted"></i>
                    </div>
                </div>
            </div>
        </div> <!-- End -->

        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 apply-div"> <!-- Apply and cancel button div -->
            <div class="clearfix"></div>
            <label class="btn btn-primary" id="applyUserFilter">Apply</label>
            <label class="btn btn-danger" id="clearUserFilter">Clear</label>
        </div> <!-- End -->
 
    </div>
</div>

<div class="container-fluid"><!-- Display graf div -->
    <div class="row"> 
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 apply-div">
            <div class="col-md-12 border-bar-chart">
                <div class="card mt-4 mb-4">
                    <div class="panel-heading">
                       
                        <span class="total-hours-class"><label for="total_hours">Total : </label> 
                        <label id='total_actual_hours'> 0 Hours</label> 
                        
                       <label for="amount" class='amount-label'>Amount : </label>
                        <label > <span id='total_actual_cost'>0</span> USD</label> 
                        
                        <button class='btn btn-primary export-csv'> Export CSV </button> </span> 

                    </div>
                    <div class="card-body bar_chart_border">
                        <div class="chart-container pie-chart timeline_chart custom-height">
                            <canvas id="time_line_chart" style="height:80vh !important; width:80vw !important"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- End -->

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 apply-div display-user">
        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 border-lg-8">
            <div class="clearfix"></div>
            <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 dropdown-project absolute-table-dropdown">
                <div>
                    <select class="select" name="pid" id="pid" data-placeholder="Project">
                        <option value="1"> User </option>
                        <option value="2"> Project </option>
                    </select>
                </div>
            </div>

            <div class="clearfix"></div>
            <table id="reports_table" class="table datatable-basic" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th></th>
                        <th>Title</th>
                        <th>Duration</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 graftimeline"><!-- doughnut_chart CHART -->
            <div class="chart-container dough_chart_user">
                <canvas id="doughnut_chart_user" class="dough_chart"></canvas>
            </div>
        </div><!-- END doughnut_chart CHART -->

    </div>
</div>

<link href="<?php echo base_url() . 'assets/css/project.css'; ?>"  rel="stylesheet" type="text/css"> 
<script type="text/javascript" src="<?php echo base_url() .'assets/daterangepicker/daterangepicker.js'; ?>"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/daterangepicker/daterangepicker.css'; ?>">
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/select2.min.js'; ?>"></script>

<script type="text/javascript">
    let graph2 = null;
    let dognoutOldValue="";
    
    $(document).ready(function() {
        var storeData = []; //store user or project data
        localStorage.clear();
        localStorage.removeItem("storeTableVal"); //remove local storage item
        timeline_chart(); //timeline chart load
        load_datatable(); //display data
        $('#clearUserFilter').hide();
        
        //clear graf and lable value
        $('#doughnut_chart_user').remove(); // this is my <canvas> element
        $('.dough_chart_user').append('<canvas id="doughnut_chart_user" class="dough_chart"><canvas>');

        document.getElementById("total_actual_hours").innerHTML = "0";
        document.getElementById("total_actual_cost").innerHTML = "0";

        $(document).on('click', '#applyUserFilter', function(){ /* On Click Apply button to load filer data time */
            localStorage.clear();
            localStorage.removeItem("storeTableVal");
            storeData = [];

            $('#doughnut_chart_user').remove(); // this is my <canvas> element
            $('.dough_chart_user').append('<canvas id="doughnut_chart_user" class="dough_chart"><canvas>');
            document.getElementById("total_actual_hours").innerHTML = "0";
            document.getElementById("total_actual_cost").innerHTML = "0";

            timeline_chart();
            $('#clearUserFilter').show();
            load_datatable();
        }); /* End On Click Apply button to load datatable */

        $(document).on('click', '#clearUserFilter', function(){ /* On Click Clear button to load datatable */
            
            document.getElementById("total_actual_hours").innerHTML = "0";
            document.getElementById("total_actual_cost").innerHTML = "0";

            $('#clearUserFilter').hide();
            $('.multiselect-filtering').multiselect("deselectAll", false).multiselect("refresh"); //clear multiselect dropdown val
            $('.multiselect-container li span').removeClass('checked');

            $('.daterangepicker_input').val(''); //clear daterangepucker val
            $('#start_date_range').val('');
            $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
            $(".right .daterangepicker_input [name='daterangepicker_end']").val("");

            localStorage.clear();
            localStorage.removeItem("storeTableVal");
            storeData = [];
            $('#doughnut_chart_user').remove(); // this is my <canvas> element
            $('.dough_chart_user').append('<canvas id="doughnut_chart_user" class="dough_chart"><canvas>');

            timeline_chart();
            load_datatable();
            
        }); /* End On Click Clear button to load datatable */

        //starting Date Range filter
        $(document).on('focus',"#start_date_range", function(){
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
            });
        });

        //month and year dropdown list add class
        $('body').on('click', '#report-range', function() {
            $(".monthselect").addClass("form-control");
            $(".yearselect").addClass("form-control");
        });
        //End Date range filter

        $('#pid').on('select2:select', function (e) {
            
            document.getElementById("total_actual_hours").innerHTML = "0";
            document.getElementById("total_actual_cost").innerHTML = "0";
            
            localStorage.clear();
            localStorage.removeItem("storeTableVal");
            storeData = [];
            // localStorage.clear();
            $('#doughnut_chart_user').remove(); // this is my <canvas> element
            $('.dough_chart_user').append('<canvas id="doughnut_chart_user" class="dough_chart"><canvas>');

            timeline_chart();
            load_datatable();
        });

        //Export Csv File for data 
        $( ".export-csv" ).click(function() {
            let displayKey = null;
            let start_range_val = null;
            let end_range_val = null;
            let start_range = null;
            let end_range = null;
            let link = null;
            let export_link = null;
            let userList = [];
            let projectList = [];

            displayKey = $('#pid').val(); //get dropdown selected user id 

            userList = $('#userList').val(); //get dropdown selected user id 
            if(userList != null){
                userList = userList;
            }else{
                userList = 0;
            }

            projectList = $('#projectList').val(); //get dropdown selected project id
            if(projectList != null){
                projectList = projectList;
            }else{
                projectList = 0;
            }

            start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            start_range = (start_range_val) ? (start_range_val) : '';
            end_range = (end_range_val) ? (end_range_val) : '';

            link =  "<?php echo $report_export_link; ?>"; //pass url

            export_link = link+"?uacc_id="+userList+"&pro_id="+projectList+"&start_range="+start_range+"&end_range="+end_range+"&displayKey="+displayKey;
            location.href = export_link;
        });

        //load data table
        function load_datatable(){
            
            load_doughnut_chart();    
            
            $("#total_actual_cost").val(''); //total actual cost null

            let total = 0; //total calculation of amount.
            let usdValue = 0; //usd val

            var displayKey = $('#pid').val(); //get dropdown selected user id 

            var userList = $('#userList').val(); //get dropdown selected user id 
            var projectList = $('#projectList').val(); //get dropdown selected project id
            var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            var start_range = (start_range_val) ? (start_range_val) : '';
            var end_range = (end_range_val) ? (end_range_val) : '';

            reports_table = $('#reports_table').DataTable({
                responsive:true,
                'iDisplayLength': 10,
                "processing": true,
                "serverSide": true,
                "destroy": true,
                "ajax": {
                    "url": "<?=$filter_link?>",
                    "type": "POST",
                    "data": {   
                        "uacc_id": userList,
                        "pro_id": projectList,
                        "start_range": start_range,
                        "end_range": end_range,
                        "displayKey": displayKey,
                    },
                },
                "columnDefs": [{"targets": [ 0,3 ],"orderable": false},
                                {"targets": [ 1,2 ],"orderable": true}, 
                ],

                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search",
                    "infoFiltered": "",
                    'loadingRecords': '&nbsp;',
                    'processing': waitingDialog.show('Please Wait...'),
                },
                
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
        }

        $(document).on('click', '.letter-arrow-expand-link', function () { /* ON CLICK caret sing to display per user data */            
            let pro_id = null;
            let uacc_id = null;
            var id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = reports_table.row(tr);
            var userList = $('#userList').val(); //get dropdown selected user id 
            var projectList = $('#projectList').val(); //get dropdown selected project id

            let displayKey = $('#pid').val(); //get dropdown selected user id 
            if(displayKey == 2){
                // pro_id = $( this ).closest( 'tr' ).attr('data-uacc-id');
                pro_id = id;
                uacc_id = userList;
            }else{
                // uacc_id =  $( this ).closest( 'tr' ).attr('data-uacc-id');
                uacc_id = id;
                pro_id = projectList;
            }

            var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            var start_range = (start_range_val) ? (start_range_val) : '';
            var end_range = (end_range_val) ? (end_range_val) : '';

            
            if (tr.hasClass('shown')) {
                row.child.hide();
                tr.removeClass('shown');
            }else{
                if(displayKey) {
                    var url = "<?php echo $getUserProject ?>";
                    $.ajax({
                            url: url,
                            type: "POST",
                            data: {
                                id: id,
                                uacc_id : uacc_id,
                                pro_id : pro_id,
                                start_range: start_range,
                                end_range: end_range,
                                displayKey: displayKey
                            },
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) {
                                var store_record = "";
                                var getRecord = "";
                        
                                if (returnData) {
                                    if (returnData.is_success) {
                                        if (returnData.response) {                                            
                                            var responseData = returnData.response;
                                            $.each(responseData, function(i, item) {
                                                getRecord += "<tr>";
                                                getRecord += "<td>"+item.project_name+"</td>";
                                                getRecord += "<td>"+item.totalLoggedHoursDur+"</td>";
                                                getRecord += "<td>"+item.totalAmount+"</td>";
                                                getRecord += "</tr>";
                                            }); 
                                        }else{
                                            getRecord = "<tr><td colspan='3' class='text-center'><b> No Record Found</b></td></tr>";
                                        }

                                        store_record = '<div class="panel-body letters-his-panel"><table class="table table-striped table-bordered dt-responsive letter-temp-tbl" cellspacing="0" width="100%"><thead></thead><tbody class="expand_report">'+getRecord+'</tbody></table></div>';
                                        
                                        row.child( store_record ).show();
                                        tr.addClass('shown');
                                    }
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
        }); /* End ON CLICK caret sing to display per user data */


        //Load timeline chart data
        function timeline_chart(){
            let displayKey = $('#pid').val(); //get dropdown selected user id 
            var userList = $('#userList').val(); //get dropdown selected user id 
            var projectList = $('#projectList').val(); //get dropdown selected project id
            var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            var start_range = (start_range_val) ? (start_range_val) : '';
            var end_range = (end_range_val) ? (end_range_val) : '';
            let graph1;

            $.ajax({
                "url": "<?=$get_timeline_chart_data?>",
                "type": "POST",
                "data": { 
                    "action": 'fetch_timeline',
                    "uacc_id": userList,
                    "project_id": projectList,
                    "start_range": start_range,
                    "end_range": end_range,
                    "displayKey": displayKey,
                },
                dataType:"JSON",
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success:function(data){
                    waitingDialog.hide();
                    var language = [];
                    var total = [];
                    var color = [];
                    var storeHoursVal = [];

                    for(var count = 0; count < data.length; count++){
                        var date = new Date(data[count].language);
                        language.push(moment(date).format('D MMM, Y')); //language data
                        total.push(data[count].total); //total data push
                        let hourTotal = data[count].total;
                        let replaceString = hourTotal.replace('.', ':');
                        storeHoursVal.push(replaceString); //store data push
                        color.push(data[count].color); //color data push
                    }


                    /* let sum = storeHoursVal.reduce((acc, time) => acc.add(moment.duration(time)), moment.duration());
                    let totalActualHours = [Math.floor(sum.asHours()), sum.minutes()].join(':');

                    if(totalActualHours){
                        let totalHoursDisplay = totalActualHours+' Hours';
                        document.getElementById('total_actual_hours').innerHTML = totalHoursDisplay; //set total hours in lable
                    } */

                    var chart_data = {
                        labels:language,
                        datasets:[
                            {
                                label:'Hours',
                                backgroundColor:color,
                                color:'#fff',
                                data:total
                            }
                        ]
                    };
                    //  chart.canvas.parentNode.style.height = '128px';
                    $('#time_line_chart').remove(); // remove chart
                    $('.timeline_chart').append('<canvas id="time_line_chart"><canvas>'); //apend new chart

                    var group_chart1 =  $('#time_line_chart');

                    graph1 = new Chart(group_chart1, {
                        type:"bar",
                        data:chart_data,
                        options: {
                            responsive:true,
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
                        }
                    });
                }
            });
        }

        //chart plugin to display middle text
        function registerPlugin(inputText){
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

                        var text = inputText+' h',
                            textX = Math.round((width - ctx.measureText(text).width) / 2),
                            textY = (height + chart.chartArea.top) / 2;

                        ctx.fillText(text, textX, textY);
                        ctx.save();
                    }
                }             
            });
        }

        //Load user or project hours doughnut chart data
        function load_doughnut_chart(){
            let displayKey = $('#pid').val(); //get dropdown selected user id 
            var userList = $('#userList').val(); //get dropdown selected user id 
            var projectList = $('#projectList').val(); //get dropdown selected project id
            var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
            var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
            var start_range = (start_range_val) ? (start_range_val) : '';
            var end_range = (end_range_val) ? (end_range_val) : '';
            let graph1;
            
            $.ajax({
                "url": "<?=$get_daughchart_data?>",
                "type": "POST",
                "data": { 
                    "action": 'fetch_doughnut',
                    "uacc_id": userList,
                    "project_id": projectList,
                    "start_range": start_range,
                    "end_range": end_range,
                    "displayKey": displayKey,
                },
                dataType:"JSON",
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success:function(data){
                    waitingDialog.hide();
            
                    var language = [];
                    var total = [];
                    var color = [];
                    var usdVal = 0;
                    let totalHours = [];
                    let totalActualHours;
                    
                    for(var count = 0; count < data.length; count++){
                        language.push(data[count]['language']);
                        total.push(data[count]['total']);
                        color.push(data[count]['color']);
                        usdVal = usdVal + data[count]['USD'];

                        let allHoursVal = data[count]['total'];
                        let replaceString = allHoursVal.replace('.', ':');
                        totalHours.push(replaceString);
                    }

                    $("#total_actual_cost").text(parseFloat(usdVal).toFixed(2)); //to set total actual costing in lable

                    //total actual hours calculation
                    sum = totalHours.reduce((acc, time) => acc.add(moment.duration(time)), moment.duration());
                    totalActualHours = [Math.floor(sum.asHours()), sum.minutes()].join(':');

                    chart_data = {
                        labels:language,
                        datasets:[
                            {
                                label:'Hours',
                                backgroundColor:color,
                                color:'#fff',
                                data:total
                            }
                        ]
                    };

                    registerPlugin(totalActualHours);
                    if(totalActualHours){
                        let totalHoursDisplay = totalActualHours+' Hours';
                        document.getElementById('total_actual_hours').innerHTML = totalHoursDisplay; //set total hours in lable
                    }

                    group_chart1 =  $('#doughnut_chart_user');
                
                    graph2 = new Chart(group_chart1, {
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
                        }
                    });
                }
            });
        }

    });

</script>