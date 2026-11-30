<?php
$tab1_active = "active";
$tab_1_2_active = "active";

$project_progress_link = $cnt["url"] . "project_progress/";
$get_estimate_vs_actual_link = $cnt["url"] . "get_estimate_vs_actual/";
$Project_chart_Profit_link = $cnt["url"] . "Project_chart_Profit/";
$Project_chart_Profit_Least_link = $cnt["url"] . "Project_chart_Profit_Least/";
$filter_profit_project_most_link = $cnt["url"] . "filter_profit_project_most/";
$filter_profit_project_least_link = $cnt["url"] . "filter_profit_project_least/";

$get_project_revenue = get_project_revenue();


?>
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
    <div class="col-lg-6 admin_first_div">
        <div class="col-xs-12 col-lg-6 admin_dashboard_projects m-5">
            <div class="number-of-projects">
            <?php $total_project = get_total_projects(); ?>
                <h4 class="text-center">Total Project</h4>
                <h5 class="text-center"><b><?= $total_project['total_projects_count'] ?></b></h5>
            </div>
        </div>
        <div class="col-xs-12 col-lg-6 custom_table admin_dashboard_projects">
            <div class="number-of-in-projects">
                    <h4 class="text-center">Total Revenue</h4>
                    <h6 class="text-center"><b><?php echo $get_project_revenue; ?></b></h6>
            </div>
        </div>
    </div>
    <div class="col-lg-6 admin_first_div">
        <div class="col-xs-12 col-lg-6 admin_dashboard_projects m-5">
            <div class="number-of-projects">
                <h4 class="text-center">Total Profit</h4>
                <h6 class="text-center">0</h6>
            </div>
        </div>
        <div class="col-xs-12 col-lg-6 custom_table admin_dashboard_projects">
            <div class="number-of-in-projects">
                    <h4 class="text-center">Avg Profit Margin</h4>
                    <h6 class="text-center">0</h6>
            </div>
        </div>
    </div>
</div>
<hr style="margin-top:20px">
<div class="row">
    <div class="col-lg-6">
        <div class="row heading_chart">
            <div class="col-xx-12">
                <h3>Project Progress</h3>
            </div>
        </div>
        <div>
            <canvas id="ProjectProgressChart" class="ProjectProgressChartdiv"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class=" border border-black">
            <div class="row heading_chart">
                <div class="col-xx-12">
                    <p><h3>Profitable Projects</h3></p>
                </div>
            </div>
                <label for="filter" class="switch_profitable" aria-label="Toggle Filter">
                <input type="checkbox" id="filter" onclick="profitable_filter()">
                <span>Chart</span>
                <span>List</span>
                </label>
                    <div class="chart_div">
                        <div class="tabbable">
                            <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
                                <li class="<?php echo $tab1_active; ?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-credit-card position-left"></i>Most</a></li>
                                <li class="<?php echo $tab2_active; ?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-align-left position-left"></i>Least</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane <?php echo $tab1_active; ?>" id="colored-justified-tab1">
                                    <div class="panel-heading padding-tb-0">
                                        <ul class="nav">
                                            <!-- Time sheet tab -->
                                            <div class="content">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                    <canvas id="Project_chart_Profit" class="dough_chart"></canvas>
                                                    </div>
                                                </div>
                                            </div>  
                                        </ul>
                                    </div>
                                </div>
                                <div class="tab-pane <?php echo $tab2_active; ?>" id="colored-justified-tab2">
                                    <div class="panel-heading padding-tb-0">
                                        <ul class="nav">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <canvas id="Project_chart_Profit_least" class="dough_chart_least"></canvas>
                                                    </div>                         
                                                </div>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                    <div class="project_list_div">
                    <div class="tabbable">
                            <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
                                <li class="<?php echo $tab_1_2_active; ?>"><a href="#colored-justified-tab3" data-toggle="tab"><i class="icon-credit-card position-left"></i>Most</a></li>
                                <li class="<?php echo $tab_2_2_active; ?>"><a href="#colored-justified-tab4" data-toggle="tab"><i class="icon-align-left position-left"></i>Least</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane <?php echo $tab_1_2_active; ?>" id="colored-justified-tab3">
                                    <div class="panel-heading padding-tb-0">
                                        <ul class="nav">
                                            <!-- Time sheet tab -->
                                            <div class="content">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="panel panel-white panel-height">
                                                            <div class="panel-body" id="table-timesheet-body">
                                                                <table id="table_profit_project_most_list" class="table datatable-basic" cellspacing="0" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Project Name</th>
                                                                            <th>Clint Name</th>
                                                                            <th>Project Lead</th>
                                                                            <th>Cost</th>
                                                                            <th>Actual</th>
                                                                            <th>Actual Margin</th>
                                                                            <th>Ideal Margin</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="table_profit_project_most_list_body">
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>  
                                        </ul>
                                    </div>
                                </div>
                                <div class="tab-pane <?php echo $tab_2_2_active; ?>" id="colored-justified-tab4">
                                    <div class="panel-heading padding-tb-0">
                                        <ul class="nav">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                    <div class="panel panel-white panel-height">
                                                            <div class="panel-body" id="table-timesheet-body">
                                                                <table id="table_profit_project_least_list" class="table datatable-basic" cellspacing="0" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Project Names</th>
                                                                            <th>Clint Name</th>
                                                                            <th>Project Lead</th>
                                                                            <th>Cost</th>
                                                                            <th>Actual</th>
                                                                            <th>Actual Margin</th>
                                                                            <th>Ideal Margin</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="table_profit_project_least_list_body">
                                                                    </tbody>
                                                                </table>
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
</div>

<hr style="margin-top:20px"> 
<div class="row">
    <div class="col-lg-6">
        <div class=" border border-black">
                <div class="row heading_chart">
                    <div class="col-xx-12">
                        <h3>Resource Utilization</h3>
                    </div>
                </div>
                <label for="resource_filter" class="switch_resource_utilization" aria-label="Toggle Filter">
                    <input type="checkbox" id="resource_filter" onclick="resource_filter()">
                     <span>Chart</span>
                     <span>Table</span>
                </label>
                <div class="chart_div_resource">
                    <div class="">
                        <canvas id="ProjectEstimatedChart" class="ProjectEstimatedChartdiv"></canvas>
                    </div>
                </div>
                <div class="table_div_resource">
                    <div class="content">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-white panel-height">
                                    <div class="panel-body" id="table-timesheet-body">
                                        <table id="table_logged_hours_list" class="table datatable-basic" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Project Name</th>
                                                    <th>Expected Billable Hours</th>
                                                    <th>Actual Billable Hours</th>
                                                    <th>Actual Margin</th>
                                                    <th>Ideal Margin</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table_logged_hours_list_body">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    <div class="col-lg-6 work_vs_capacity">
        <div class=" border border-black">
            <div class="row heading_chart">
                <div class="col-xx-12">
                    <h3>Work vs. Capacity</h3>
                </div>
            </div>
                 <label for="work_vs_capacity" class="switch_resource_utilization" aria-label="Toggle Filter">
                    <input type="checkbox" id="work_vs_capacity" onclick="work_vs_capacity_filter()">
                     <span>Total</span>
                     <span>Name</span>
                </label>
            <div class="chart_div_work_vs_capacity">
                <div>
                    <canvas id="ProjectProgress" class="ProjectProgressprofitChartdiv"></canvas>
                </div>
            </div>
            <div class="table_div_work_vs_capacity">
                <div class="content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-white panel-height">
                                <div class="panel-body" id="table-timesheet-body">
                                    <table id="table_logged_hours_list" class="table datatable-basic" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Capacity</th>
                                                <th>Utilization</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table_logged_hours_list_body">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>


<script>
 $( document ).ready(function() {   
     // Get the current date
     var today = new Date();
    var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    $('.table_div_resource').hide();
    $('.table_div_work_vs_capacity').hide();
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

    loadProjectProgressChart();
    ProjectProfitChart();
    loadProjectEstimatedChart();
    ProjectProgress();
    ProjectProfitChartLeast();
    profitable_filter();
    ProfitProjectmostList();
    ProfitProjectleastList();

});

function work_vs_capacity_filter(){
    if ($('#work_vs_capacity').is(':checked')) {
        $('.chart_div_work_vs_capacity').hide();
        $('.table_div_work_vs_capacity').show();
    } else {
        $('.table_div_work_vs_capacity').hide();
        $('.chart_div_work_vs_capacity').show();
    }
}
function resource_filter (){
    if ($('#resource_filter').is(':checked')) {
        $('.chart_div_resource').hide();
        $('.table_div_resource').show();
    } else {
        $('.chart_div_resource').show();
        $('.table_div_resource').hide();
    }
}
function profitable_filter(){
    if ($('#filter').is(':checked')) {
        $('.chart_div').hide();
        $('.project_list_div').show();
    } else {
        $('.project_list_div').hide();
        $('.chart_div').show();
    }
}
function ProfitProjectmostList(){
    var table_logged_hours_list = $('#table_profit_project_most_list').DataTable({
        responsive: true,
        deferRender: true,
        order: [[6, "asc"]],
        iDisplayLength: 7,
        destroy: true,
        destroy: true,
        searching: true, // Disable search
        paging: false, // Disable pagination
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        ajax: {
            url: "<?=$filter_profit_project_most_link?>",
            type: "POST",
            data: {
            },
        },
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6], orderable: true, className: "text-center" },
            { targets: [6], orderable: false },
            { targets: [6], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollY: '150px',
        scrollCollapse: true
    }); 
}
function ProfitProjectleastList(){
    var table_logged_hours_list = $('#table_profit_project_least_list').DataTable({
        responsive: true,
        deferRender: true,
        order: [[6, "asc"]],
        iDisplayLength: 7,
        destroy: true,
        destroy: true,
        searching: true, // Disable search
        paging: false, // Disable pagination
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        ajax: {
            url: "<?=$filter_profit_project_least_link?>",
            type: "POST",
            data: {
            },
        },
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6], orderable: true, className: "text-center" },
            { targets: [6], orderable: false },
            { targets: [6], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollY: '150px',
        scrollCollapse: true
    }); 
}
// Load bar chart
function loadProjectProgressChart() {
    var url = "<?=$project_progress_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {

		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            var responsedata = data.response;
            var projectname = [];
            var complatedtask = [];
            var taskcount = [];
            for (var i = 0;i < responsedata.length;i++) {
				var projectName =responsedata[i].project_name;
				projectname.push(projectName);

				var complated_task =
                responsedata[i].completed_task_count;
				complatedtask.push(complated_task);

				var task_count =
                responsedata[i].task_count;
				taskcount.push(task_count);
			}

        
        var projectNameLabel = projectname;
        var complatedtaskValue = complatedtask;
        var taskcountValue = taskcount;

        var ctx = document.getElementById("ProjectProgressChart").getContext("2d");
        if (window.myChart) {
            window.myChart.destroy();
        }
        var chartData = {
            labels: projectNameLabel,
            datasets: [
                {
                    label: "Total Projects",
                    backgroundColor: "rgba(67, 57, 242, 1)", // Blue
                    data: taskcountValue,
                    
                },
                {
                    label: "Completed",
                    backgroundColor: "rgba(218, 215, 254, 1)", // Orange
                    data: complatedtaskValue,
                }
            ],
        };
        var chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y', // This makes the chart horizontal
            scales: {
                x: {
                    beginAtZero: true, // Start the bars from zero position
                },
                y: {},
            },

            plugins: {
                needle:false,
                legend: {
                    display: false,
                },
            },
            
        };
        window.myChart = new Chart(ctx, {
            type: 'horizontalBar', // Bar chart type
            data: chartData,
            options: chartOptions,
        });
        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function () {
            waitingDialog.hide();
        },
    });

}


function ProjectProfitChart(){
    var url = "<?=$Project_chart_Profit_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {

		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            var responsedata = data;

            var projectname = [];
            var project_margin = [];
            for (var i = 0;i < responsedata.length;i++) {
                
                var projectName =responsedata[i].project_name;
                projectname.push(projectName);

                var projectmargin =responsedata[i].project_margin;
                project_margin.push(projectmargin);
            }
         var data = {
                labels: projectname,
                datasets: [
                    {
                        data: project_margin,
                        backgroundColor: [
                            "#FF6384",
                            "#36A2EB",
                            "#FFCE56",
                            "#2ECC71",
                            "#FF6384",
                        ]
                    }]
            };

            // Options for the chart
            var options = {
                responsive: true,
                cutoutPercentage: 50, // This is to create a doughnut instead of a pie chart
                plugins: {
                    needle:false,
                },
            };

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("Project_chart_Profit").getContext('2d');

            // Create the doughnut chart using the Chart.js library
            var myDoughnutChart = new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: options
            });

        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function () {
            waitingDialog.hide();
        },
    });
}
function ProjectProfitChartLeast(){
    var url = "<?=$Project_chart_Profit_Least_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {

		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            var responsedata = data;

            var projectname = [];
            var project_margin = [];
            for (var i = 0;i < responsedata.length;i++) {
                
                var projectName =responsedata[i].project_name;
                projectname.push(projectName);

                var projectmargin =responsedata[i].project_margin;
                project_margin.push(projectmargin);
            }
        var data = {
                labels: projectname,
                datasets: [
                    {
                        data: project_margin,
                        backgroundColor: [
                            "#FF6384",
                            "#36A2EB",
                            "#FFCE56",
                            "#2ECC71",
                            "#FF6384",
                        ]
                    },
                ]
            };
            // Options for the chart
            var options = {
                responsive: true,
                cutoutPercentage: 50, // This is to create a doughnut instead of a pie chart
                plugins: {
                    needle:false,
                },

            };
            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("Project_chart_Profit_least").getContext('2d');

            // Create the doughnut chart using the Chart.js library
            var myDoughnutChart = new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: options
            });

        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function () {
            waitingDialog.hide();
        },
    });
}



// Load doughnut chart
function loadProjectEstimatedChart() {
    var url = "<?=$get_estimate_vs_actual_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {

		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            var returnData = data.response;
            var projectname = [];
            var getTotalEstimatedHours = [];
            var getTotalActualHours = [];
            var getTotalNonbilledHours = [];
            for (var i = 0;i < returnData.length;i++) {
				var projectName =returnData[i].Project_Name;
				projectname.push(projectName);

				var getTotalEstimated_Hours =returnData[i].getTotalEstimatedHours;
				getTotalEstimatedHours.push(getTotalEstimated_Hours);

                var getTotalActual_Hours =returnData[i].getTotalActualHours;
				getTotalActualHours.push(getTotalActual_Hours);

				var getTotalNonbilled_Hours =returnData[i].getTotalNonbilledHours;
				getTotalNonbilledHours.push(getTotalNonbilled_Hours);
			}

            var projectNameLabel = projectname;
            var getTotalEstimated = getTotalEstimatedHours;
            var getTotalNonbilled = getTotalNonbilledHours;
            var getTotalActual = getTotalActualHours;


            var ctx = document.getElementById("ProjectEstimatedChart").getContext("2d");
            if (window.myProjectEstimatedChart) {
                window.myProjectEstimatedChart.destroy();
            }
            var chartData = {
                labels: projectNameLabel,
                datasets: [
                    {
                        label: "Estimated Hours",
                        backgroundColor: "rgba(255, 143, 0, 1)", // Blue
                        data: getTotalEstimated,
                    },
                    {
                        label: "Actual Hours",
                        backgroundColor: "rgba(60, 207, 78, 1)", // Orange
                        data: getTotalActual,
                    },
                    {
                        label: "Non Billable Hours",
                        backgroundColor: "rgba(0, 99, 245, 1)", // Green
                        data: getTotalNonbilled,
                    }
                ],
            };
            var chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true, // Set to true to start the bars from the zero position
                    },
                    y: {},
                },
                plugins: {
                    needle:false,
                },
                
            };
            window.myProjectEstimatedChart = new Chart(ctx, {
                type: "bar",
                data: chartData,
                options: chartOptions,
            });
        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function (xhr, status, error) {
            alert(xhr.responseText);
        },
    });
}

function ProjectProgress() {
            var backgroundColor = "";
            var percentageDifference = 50;
            var remainingPercentage = 100 - percentageDifference;

            var chartdata = [70,10,10,10];
            backgroundColor = ['green', 'yellow', 'orange', 'red']; // Red
            
            var ctx = document.getElementById('ProjectProgress').getContext('2d');
            var speedometerChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['>30%', 'Upto 20%', 'Upto 10%', 'Below 10%'],
                    datasets: [{
                        data: chartdata,
                        backgroundColor: backgroundColor,
                        borderWidth: 1
                    }]
                },
                options: {
                    circumference: Math.PI,
                    rotation: Math.PI,
                    cutoutPercentage: 70,
                    plugins: {
                        
                        datalabels: {
                            display: false
                        }
                    },
                    tooltips: {
                        enabled: true
                    },
                    animation: {
                        animateRotate: true
                    }
                }
            });

            // Update the chart value dynamically
            function updateSpeedometer(value) {
                var needleValue = value / 100 * 180; // Convert percentage value to degrees
                var needle = {
                    id: 'needle',
                    beforeDraw: function(chart) {
                        var ctx = chart.ctx;
                        var width = chart.width;
                        var height = chart.height;
                        var needleLength = width / 2.5;
                        var centerX = width / 2;
                        var centerY = height;
                        var endX = centerX + needleLength * Math.cos(Math.PI + Math.PI / 180 * needleValue);
                        var endY = centerY + needleLength * Math.sin(Math.PI + Math.PI / 180 * needleValue);

                        ctx.save();
                        ctx.beginPath();
                        ctx.lineWidth = 5;
                        ctx.strokeStyle = '#444';
                        ctx.moveTo(centerX, centerY);
                        ctx.lineTo(endX, endY);
                        ctx.stroke();
                        ctx.restore();
                    }
                };

                Chart.plugins.register(needle);

                
                speedometerChart.update();
            }
            // Initial speedometer value based on percentageDifference
            updateSpeedometer(percentageDifference);
}
</script>