<?php
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
    $get_daughchart_data = $cnt["url"]. "get_daughchart_data/";

}
$tab1_active = "active";
?>

<?php
$punchvslogged_link = $cnt["url"] . "punchvslogged/";
$filter_logged_hours_link = $cnt["url"] . "filter_logged_hours/";
$filter_punch_hours_link = $cnt["url"] . "filter_punch_hours/";
$filter_overdue_tasks_link = $cnt["url"] . "filter_overdue_tasks/";
$get_estimate_vs_actual_link = $cnt["url"] . "get_estimate_vs_actual/";
$get_project_details = $cnt["url"] . "get_project_details/";
$get_projects_details = get_projects_details();
?>
<style>
    .panel-heading{
    padding: 7px 16px;
}   
.table>tbody>tr>td{
    padding: 3px 0px 3px 15px;
}

.overdue_task_class{
    width: -webkit-fill-available;
    margin: 0px 10px;
}
.project-stage-bar-progress {
    height: 27px !important;
    
}
.select2-container--default{
    width: 50% !important;
}
.dataTables_scrollHeadInner{
    width: 100% !important;
}
</style>
<div class="row m-5">
    <div class="col-lg-12 emp_dashboard_date">
        <div class="project_head" id="range_date_div">
            <div class="pro_fil_switch has-feedback has-feedback-right" id="report-range">
                <input type="text" class="form-control daterange-basic" name="start_date_range" id="start_date_range" placeholder="Date Range">
                <div class="form-control-feedback">
                    <i class="icon-calendar text-muted"></i>
                </div>
            </div>
        </div>
        <label class="btn btn-primary m-5" id="applydashboardFilter">Apply</label>
    </div>
</div>
<div class="row m-15">
    <div class=" border border-black overdue_task_class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Overdue Task<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
        <div class="col-lg-12">
            <table id="table_overdue_task_list" class="table datatable-basic">
                <thead>
                    <tr>
                        <th>Overdue</th>
                        <th>Project Name</th>
                        <th>Task</th>
                        <th>Deadine</th>
                        <th>Lead</th>
                    </tr>
                </thead>
                <tbody id="table_overdue_task_list_body">
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="row m-15 emp_first_div">   
    <div class="col-lg-6 emp_first_chart_div">
        <div class=" border border-black" style="height:100%;">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Punch Vs Logged Hours<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                                <div class="heading-elements">
                                <ul class="icons-list">
                                    <li class="refresh-Project_chart_Profit"><i class="icon-sync"></i></li>
                                    <li class="list list_profitable_active" onclick="profitable_filter('chart')" ><i class="icon-pie-chart3"></i></li>
                                    <li class="graph graph_profitable_active" onclick="profitable_filter('list')" ><i class="icon-list-unordered"></i></li>
                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
            <div class="row project_chart">
                <div class="">
                    <div class="chart-container dough_chart_user">
                        <canvas id="doughnut_chart_user" ></canvas>
                        <div id="total_hours_display"></div>
                    </div>
                </div>
            </div>
            <div class="row" style = "height: 100%;">
                <div class="col-xs-12 col-lg-5 custom_table employee_table">
                    <table id="dashboard_table" class="dashboard_table display" border = "1">
                        <thead>
                            <tr style = " height: 43px;">
                                <th class = "text-center">SR</th>
                                <th class = "text-center">Subject</th>
                                <th class = "text-center">Hours</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td class = "text-left">Punched Hours</td>
                                <td><p id="punched_hours"></p></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td class = "text-left">Logged Hours</td>
                                <td><p id="logged_hours"></p></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td class = "text-left">Difference Hours</td>
                                <td><p id="difference_hours"></p></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td class = "text-left">Additional Hours</td>
                                <td><p id="additional_hours"></p></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 emp_first_table_div">
        <div class=" border border-black" style = "height: 100%;">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Logged Vs Punched Hours<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
                <div class="row" id="deviation_div">
                    <div class="col-lg-12 deviation_div">
                        <h6>Your Punched Hours and logged hours have deviation more than allowed limit</h6>
                    </div>
                </div>
                <div class="tabbable">
                        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
                            <li class="<?php echo $tab1_active; ?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-credit-card position-left"></i>Logged Hours</a></li>
                            <li class="<?php echo $tab2_active; ?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-align-left position-left"></i>Punched Hours </a></li>
                        </ul>
                        <div class="tab-content">
                        <div class="tab-pane <?php echo $tab1_active; ?>" id="colored-justified-tab1">
                            <div class="panel-heading padding-tb-0">
                                <ul class="nav">
                                <div>
                                    <!-- Time sheet tab -->
                                    <div class="tab-pane">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-white panel-height">
                                                    <div class="panel-body" id="table-timesheet-body">
                                                        <table id="table_logged_hours_list" class="table datatable-basic table_logged_hours_list" cellspacing="0" width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th class="table_logged_hours_list_th">From - To Time</th>
                                                                    <th>Project Name</th>
                                                                    <th>Task</th>
                                                                    <th>Logged Hours</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody >
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                    </div>  
                                </ul>
                            </div>
                            </div>
                            <div class="tab-pane <?php echo $tab2_active; ?>" id="colored-justified-tab2">
                                <div class="panel-heading padding-tb-0">
                                    <ul class="nav">
                                        <div>
                                            <div class="tab-pane <?php echo $tab2_active; ?>" id="colored-justified-tab2">
                                                <div class="panel-heading padding-tb-0">
                                                    <ul class="nav">
                                                    </ul>
                                                </div>
                                            
                                            <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-white panel-height">
                                                    <div class="panel-body" id="table-timesheet-body">
                                                        <table id="table_pushed_hours_list" class="table datatable-basic table_pushed_hours_list" cellspacing="0" width="100%">
                                                            <thead>
                                                                <tr>
                                                                <th class="table_pushed_hours_list_th">Date</th>
                                                                <th>In Time</th>
                                                                <th>Out Time</th>
                                                                <th>Total Hours</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="table_pushed_hours_list_body">
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                         
                                            </div>
                                        </div>
                                    </ul>
                                </div>
                            </div>
                        </div>
                </div>
        </div>
    </div>
</div>
<!-- <hr style="margin-top:20px">
<hr style="margin-top:20px"> -->
<div class="row">
    <div class="col-lg-6">
        <div class=" border border-black">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Estimated Vs Actual Hours Taken<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                            <div class="col-md-8 mt-5">
                                <select class="select2_group select form-control has-required" name="project_name" id="project_name" data-placeholder="All" data-label='select' style = "width: 50% !important; ">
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
                            <div class="" style="margin:5px;"></div>
                            <div class="col-md-4">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active custom-active-tab" id="mine-tab" data-toggle="tab" href="#mine" role="tab" aria-controls="mine" aria-selected="true">Mine</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="team-tab" data-toggle="tab" href="#team" role="tab" aria-controls="team" aria-selected="false">Team</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        </div>                
                    </div>
            <div>
                <canvas id="ProjectComparisonChart" class="ProjectComparisonChartdiv" style="marging:auto; height: 367px;"></canvas>
            </div>
        </div>
        </div>
    <div class="col-lg-6">
        <div class=" border border-black project-upcoming-release-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Upcoming Release<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                        </div>                
                    </div>
                    <div class="" style="margin:5px;"></div>
            <table id="table_project_details" class="table datatable-basic" cellspacing="0" width="100%">
                <thead>
                    <tr>
                    <th>SR</th>
                    <th>Project Name</th>
                    <th>Deadine</th>
                    <th>Complete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" class="text-center">No data available in table</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    
    // Get the current date
    var today = new Date();
    var mine_tab = false;
    var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    // Initialize daterangepicker on page load
    $("#start_date_range").daterangepicker({
        showDropdowns: true,
        drops: 'left',
        opens: 'center',
        applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
        startDate: moment(firstDay).format('DD-MM-YYYY'),
        endDate: moment(lastDay).format('DD-MM-YYYY'),
        locale: {
            format: 'DD-MM-YYYY',
            cancelLabel: 'Clear',
        },
    });
    $('.monthselect').addClass("form-control");
    // Reinitialize daterangepicker on focus
    $(document).on('focus', "#start_date_range", function() {
        $('.monthselect').addClass("form-control");
        
        // Get the current date
        var today = new Date();
        var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        
        $(this).daterangepicker({
            showDropdowns: true,
            drops: 'left',
            opens: 'center',
            applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
            startDate: moment(firstDay).format('DD-MM-YYYY'),
            endDate: moment(lastDay).format('DD-MM-YYYY'),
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
    $("#deviation_div").hide();
    // Load doughnut chart
    load_doughnut_chart(); //load pie chart data
    mine_tab = true;
    ProjectCompareBarChart(mine_tab);
    PunchvsLoggedHours();
    LoggedHours();
    PunchHours();
    OverdueTasks();
    getProjectDetails();
    $('.graph_profitable_active').show();
    $('.list_profitable_active').hide();
    $('.dashboard_table').hide();

    // Set the initial active tab color
    $('#myTab .nav-link.active').css({
        'background-color': '#007bffdb',
        'color': 'white'
    });

    // Change the tab color when clicked
    $('#myTab .nav-link').on('click', function() {
        // Reset the color of all tabs
        $('#myTab .nav-link').css({
            'background-color': '',
            'color': 'black'
        });

        // Set the clicked tab as active
        $(this).css({
            'background-color': '#007bffdb',
            'color': 'white'
        });
    });
});


$('#myTab .nav-link').on('click', function() {
    var tabId = $(this).attr('id');
    if (tabId === 'mine-tab') {
        mine_tab = true;
    } else if (tabId === 'team-tab') {
        mine_tab = false;
    }
    ProjectCompareBarChart(mine_tab);
});

$(document).on('change', '#project_name', function(){
    var project_val = $(this).val();
    ProjectCompareBarChart(mine_tab);
});


function profitable_filter(data){
    if (data == 'chart') {
        $('.project_chart').show();
        $('.dashboard_table').hide();
        $('.graph_profitable_active').show();
        $('.list_profitable_active').hide();
    } if (data == 'list') {
        $('.dashboard_table').show();
        $('.project_chart').hide();
        $('.list_profitable_active').show();
        $('.graph_profitable_active').hide();
    }
}
$('.refresh-Project_chart_Profit').on('click', function() {
    PunchvsLoggedHours();
});

// Load doughnut chart
// function load_doughnut_chart(){
//     let displayKey =""; //get dropdown selected user id 
//     var userList = ""; //get dropdown selected user id 
//     var projectList = ""; //get dropdown selected project id
//     var start_range_val = 01-12-2023; //start date range filter val
//     var end_range_val = 08-08-2024; //ending date range filter val
//     // var start_range = (start_range_val) ? (start_range_val) : '';
//     // var end_range = (end_range_val) ? (end_range_val) : '';
//     let graph1;
    
//     $.ajax({
//         "url": "<?=$get_daughchart_data?>",
//         "type": "POST",
//         "data": { 
//             "action": 'fetch_doughnut',
//             "uacc_id": userList,
//             "project_id": projectList,
//             "start_range": start_range_val,
//             "end_range": end_range_val,
//             "displayKey": 1,
//         },
//         dataType:"JSON",
//         success:function(data){
//             var language = [];
//             var total = [];
//             var color = [];
//             var usdVal = 0;
//             let totalHours = [];
//             let totalActualHours;
            
//             for(var count = 0; count < data.length; count++){
//                 language.push(data[count]['language']);
//                 total.push(data[count]['total']);
//                 color.push(data[count]['color']);
//                 usdVal = usdVal + data[count]['USD'];

//                 let allHoursVal = data[count]['total'];
//                 let replaceString = allHoursVal.replace('.', ':');
//                 totalHours.push(replaceString);
//             }

//             $("#total_actual_cost").text(parseFloat(usdVal).toFixed(2)); //to set total actual costing in lable

//             //total actual hours calculation
//             sum = totalHours.reduce((acc, time) => acc.add(moment.duration(time)), moment.duration());
//             totalActualHours = [Math.floor(sum.asHours()), sum.minutes()].join(':');

//             chart_data = {
//                 labels:language,
//                 datasets:[
//                     {
//                         label:'Hours',
//                         backgroundColor:color,
//                         color:'#fff',
//                         data:total
//                     }
//                 ]
//             };

//             registerPlugin(totalActualHours);
//             if(totalActualHours){
//                 let totalHoursDisplay = totalActualHours+' Hours';
//                 document.getElementById('total_actual_hours').innerHTML = totalHoursDisplay; //set total hours in lable
//             }

//             group_chart1 =  $('#doughnut_chart_user');
        
//             graph2 = new Chart(group_chart1, {
//                 type:"doughnut",
//                 data:chart_data,                    
//                 options: {
//                     tooltips: {
//                         callbacks: {
//                             title: function(tooltipItem, data) {
//                                 return data['labels'][tooltipItem[0]['index']] +' - '+data['datasets'][0]['data'][tooltipItem[0]['index']].replace(".", ":");
//                             },
//                             label: function(tooltipItem, data) {
//                             // labels: false
//                             },
//                             afterLabel: function(tooltipItem, data) {
//                             }
//                         }
//                     },
//                     legend: {
//                         display: false
//                     },
//                 }
//             });
//         }
//     });
// }
function load_doughnut_chart(){
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];
    $.ajax({
        "url": "<?=$punchvslogged_link?>",
        "type": "POST",
        "data": { 
            "action": 'fetch_doughnut',
            "start_date": start_date,
            "end_date": end_date,
        },
        dataType: "JSON",
        success: function(data) {
             // Doughnut chart data
             if(data){

                 var data = {
                    labels: [
                        "Difference Hours",
                        "Punched Hours",
                        "Logged Hours",
                        "Additional Hours"
                    ],
                    datasets: [
                        {
                            // data: [300, 50, 100, 80],
                                    data: [
                            parseFloat(data.output_data.difference),
                            parseFloat(data.output_data.total_punch_hours),
                            parseFloat(data.output_data.totalUserLoggedHours),
                            parseFloat(data.output_data.additional)
                        ],
                            backgroundColor: [
                                "#FF6384",
                                "#36A2EB",
                                "#FFCE56",
                                "#2ECC71"
                            ]
                        }]
                    };
                // Options for the chart
                var options = {
                    responsive: true,
                    cutoutPercentage: 50 // This is to create a doughnut instead of a pie chart
                };
    
                // Get the context of the canvas element we want to select
                var ctx = document
                    .getElementById("doughnut_chart_user")
                    .getContext("2d");
    
                // Create the doughnut chart using the Chart.js library
                var myDoughnutChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: data,
                    options: options
                });
             }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Error fetching data: ", textStatus, errorThrown);
        }
    });
}

// Project Comparison chart
function ProjectCompareBarChart( mine_tab = false ) {
	$("#ProjectComparisonChart").empty();
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];
    var project_id = $("#project_name").val();
	
	var url = "<?=$get_estimate_vs_actual_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {
            start_date: start_date,
            end_date: end_date,
            project_id: project_id,
            mine: mine_tab
		},
		beforeSend: function () {
			// waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            var responseData =  data.response;
            var Project_Names = [];
            var EstimateHours = [];
            var ActualHours = [];
            var firstYearDropdown = "Actual Hours";  // Label for the first year's data
            var secondYearDropdown = "Estimate Hours"; // Label for the second year's data
       
			// firstYearData = data.yearly_data[0];
			// secondYearData = data.yearly_data[1];
			//Here start graph
			var ctx = document
				.getElementById("ProjectComparisonChart")
				.getContext("2d");

                for (var i = 0; i < responseData.length; i++) {
                    if(responseData[i].length == 0){continue;}
                    var Project_Name = responseData[i].Project_Name;
                    Project_Names.push(Project_Name);

                    var Estimate_Hours = parseFloat(responseData[i].getTotalEstimatedHours); // Ensure numeric
                    EstimateHours.push(Estimate_Hours);

                    var Actual_Hours = parseFloat(responseData[i].getTotalActualHours); // Ensure numeric
                    ActualHours.push(Actual_Hours);
                }
                var projectLabels = Project_Names;
                var EstimateHours_data = EstimateHours;
                var ActualHours_data = ActualHours;

                var firstYearDropdown = "Estimate Hours";  // Label for first dataset
                var secondYearDropdown = "Actual Hours";   // Label for second dataset

                var ctx = document.getElementById("ProjectComparisonChart").getContext("2d");

                // Check if there's an existing chart instance and destroy it
                if (window.myProjectComparisonChart) {
                    window.myProjectComparisonChart.destroy();
                }

                var chartData = {
                    labels: projectLabels,
                    datasets: [
                        {
                            label: firstYearDropdown,
                            backgroundColor: "rgba(67, 57, 242, 1)",
                            data: EstimateHours_data,
                        },
                        {
                            label: secondYearDropdown,
                            backgroundColor: "rgba(205, 233, 144, 1)",
                            data: ActualHours_data,
                        },
                    ],
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        xAxes: [{
                            barThickness: 60,
                            maxBarThickness:30,
                            minBarLength: 2,
                            gridLines: {
                                offsetGridLines: true
                            },
                            ticks: {
                            // Show all labels
                            autoSkip: false,
                            callback: function(tick) {
                                var characterLimit = 10;
                                if (tick.length >= characterLimit) {
                                    return tick.slice(0, tick.length).substring(0, characterLimit - 1).trim() + '...';;
                                }
                                return tick;
                            }
                        }
                        }],
                        yAxes: [{
                                ticks: {
                                    beginAtZero: 0,
                                    min: 0
                                }
                        }],
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    var label = context.dataset.label || "";
                                    if (label) {
                                        label += ": ";
                                    }
                                    label += context.parsed.y.toFixed(2); // Display as fixed decimals if needed
                                    return label;
                                },
                            },
                            callbacks: {
                                title: function(tooltipItem){
                                    return this._data.labels[tooltipItem[0].index];
                                }
                            },
                        },
                    },
                };

                // Create the chart
                window.myProjectComparisonChart = new Chart(ctx, {
                    type: "bar",
                    data: chartData,
                    options: chartOptions,
                });
            },

	});
}

function PunchvsLoggedHours(){
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];
    $.ajax({
    url: '<?= $punchvslogged_link ?>',
    method: "POST",
    dataType: "json",
    data: {
        start_date: start_date,
        end_date: end_date
    },
    success: function (data) {
        $("#punched_hours").html(data.output_data.total_punch_hours);
        $("#logged_hours").html(data.output_data.totalUserLoggedHours);
        $("#difference_hours").html(data.output_data.difference);
        $("#additional_hours").html(data.output_data.additional);
        if(data.output_data.deviation == true){
            $("#deviation_div").show();
        }else{
            $("#deviation_div").hide();
        }
    }
    })
}
function LoggedHours(){
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];

    var table_logged_hours_list = $('#table_logged_hours_list').DataTable({
    paging: false,
    info: false,
    scrollX: true,
    responsive: true,
    deferRender: true,
    order : [],
    iDisplayLength: 5,
    destroy: true,
    ajax: {
        url: "<?=$filter_logged_hours_link?>",
        type: "POST",
        data: {
            start_date: start_date,
            end_date: end_date,
        },
        dataSrc: function(json) {
            if (!json || !json.data || json.data.length === 0) {
                $('#table_logged_hours_list').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                return [];
            }
            return json.data;
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown); // Debugging: Log AJAX errors
            $('#table_logged_hours_list').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
        }
    },
    language: {
        emptyTable: "No data available in table",
        loadingRecords: '&nbsp;',
        processing: waitingDialog.show('Please Wait...'),
    },
    columnDefs: [
        { targets: "_all", orderable: false , className: "text-left"},
        // { targets: [0, 1, 2, 3, 4], orderable: false, className: "text-center" },
    ],
    scrollY: '150px',
    drawCallback: function(settings) {
        waitingDialog.hide();
    },
    dom: '<"datatable-scroll-wrap"t>',
    scrollCollapse: false,
});


}

function PunchHours(){
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];

    var table_logged_hours_list = $('#table_pushed_hours_list').DataTable({
        responsive: true,
        deferRender: true,
        scrollX: true,
        scrollX: true,
        order : [],
        iDisplayLength: 5,
        destroy: true,
        ajax: {
            url: "<?=$filter_punch_hours_link?>",
            type: "POST",
            data: {
                start_date: start_date,
                end_date: end_date,
            },
            dataSrc: function(json) {
                    if (!json || !json.data || json.data.length === 0) {
                        $('#table_pushed_hours_list').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                        return [];
                    }
                    return json.data;
            },
            error: function() {
                $('#table_pushed_hours_list').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
            }
        },
        language: {
            emptyTable: "No data available in table",
            loadingRecords: '&nbsp;',
        },
        columnDefs: [
            // { targets: [0, 1, 2, 3], orderable: true, className: "text-center" },
            { targets: "_all", orderable: false,className: "text-left"},
            { targets: [4], orderable: false },
            { targets: [4], visible: false }
        ],
        scrollY: '30svh',
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollCollapse: true
    });

}

// function PunchHours(){
//     var date_range = $("#start_date_range").val();
//     var dates = date_range.split(" - ");
//     var start_date = dates[0];
//     var end_date = dates[1];

//     var table_logged_hours_list = $('#table_pushed_hours_list').DataTable({
//         responsive: true,
//         deferRender: true,
//         order: [[4, "desc"]],
//         iDisplayLength: 5,
//         destroy: true,
//         ajax: {
//             url: "<?=$filter_punch_hours_link?>",
//             type: "POST",
//             data: {
//                 start_date: start_date,
//                 end_date: end_date,
//             },
//         },
//         columnDefs: [
//             { targets: [0, 1, 2, 3], orderable: true, className: "text-center" },
//             { targets: [3], searchable: false }, // Adjust columnDefs
//             { targets: [4], visible: false, searchable: false }, // Adjust columnDefs
//         ],
//         dom: '<"datatable-scroll-wrap"t>',
//         paging: false,
//         scrollY: '130px',
//         scrollCollapse: true
//     });
// }
function OverdueTasks(){
    var date_range = $("#start_date_range").val();
    var dates = date_range.split(" - ");
    var start_date = dates[0];
    var end_date = dates[1];    

    var table_logged_hours_list = $('#table_overdue_task_list').DataTable({
        responsive: true,
        deferRender: true,
        order: [], // Disable initial ordering
        iDisplayLength: 5,
        destroy: true,
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        info: false,
        paging: true, // Enable pagination
        pageLength: 5, // Number of rows per page
        lengthChange: false, // Hide the option to change page length
        ajax: {
            url: "<?=$filter_overdue_tasks_link?>",
            type: "POST",
            data: {
                start_date: start_date,
                end_date: end_date,
            },
            dataSrc: function(json) {
                if (!json || !json.data || json.data.length === 0) {
                    $('#table_overdue_task_list').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                    return [];
                }
                return json.data;
            },
            error: function() {
                $('#table_overdue_task_list').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
            }
        },
        language: {
            emptyTable: "No data available in table",
            loadingRecords: '&nbsp;',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        },
        columnDefs: [
            { targets: "_all", orderable: false, className: "text-center" },
            { targets: [4], visible: false }
        ],
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t<"datatable-paging"p>>', // Position pagination controls
    }); 
}

function getProjectDetails(){
    var table_logged_hours_list = $('#table_project_details').DataTable({
        responsive: true,
        deferRender: true,
        order: [[4, "desc"]],
        iDisplayLength: 4,
        destroy: true,
        ajax: {
            url: "<?=$get_project_details?>",
            type: "POST",
            data: {
            },
            dataSrc: function(json) {
                    if (!json || !json.data || json.data.length === 0) {
                        $('#table_project_details').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                        return [];
                    }
                    return json.data;
            },
            error: function() {
                $('#table_project_details').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
            }
        },
        language: {
            emptyTable: "No data available in table",
            loadingRecords: '&nbsp;',
        },
        columnDefs: [
            { targets: [0, 2, 3], className: "text-center" },
            { targets: [0, 1], orderable: true},
            { targets: [4], orderable: false },
            { targets: [4], visible: false }
        ],
        scrollY: '300px',
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollCollapse: true
    });

}
$(document).on('click', '#applydashboardFilter', function(){
    PunchvsLoggedHours();
    LoggedHours();
    OverdueTasks();
    getProjectDetails();
    load_doughnut_chart();
    ProjectCompareBarChart(mine_tab);
    PunchHours();
});

</script>