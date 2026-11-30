<?php
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
}
?>


<?php
$total_project = array();
$in_progress_project = array();
$filter_overdue_tasks_link = $cnt["url"] . "filter_overdue_tasks_manager/";
$project_progress_link = $cnt["url"] . "project_progress/";
$project_stage_link = $cnt["url"] . "project_stage/";
$get_estimate_vs_actual_link = $cnt["url"] . "get_estimate_vs_actual/";
$get_project_details = $cnt["url"] . "get_ongoing_project_details/";
$get_projects_details = get_projects_details_manager();
?>
<style>
    .panel-heading{
    padding: 7px 16px;
}   
.project-stage-bar-progress {
    height: 22px !important;
    width: 115px;
}
.progress-bar-span {
    font-size: 12px !important;
    left: 41% !important;
    bottom: 0px;

}
.card-icon{
    font-size: 40px;
    margin-top: 22px !important; 
}
.card-number {
    font-size: 24px;
}
</style>
<div class="row m-15">
    <div class="row">
    <div class="col-lg-5">
        <div class=" border border-black projects-overview-class">
            <div class="row heading_chart">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Projects Overview<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                        </div>
                    </div>
                </div>             
            </div>
            <div class="" style="margin:5px;"></div>
            <div class="row emp_dashboard">
                <div class="col-xs-12 col-lg-6 emp_dashboard_projects m-5 bg-info">
                <div class="col-xs-4 col-lg-4">
                    <i class="icon-list card-icon"></i>
                </div>
                <div class="col-xs-8 col-lg-8">
                    <div class="number-of-projects">
                        <?php $total_project = get_total_projects();
                            $projects_count = get_projects_count();
                            $in_progress_project =$total_project['project_ids'];
                        ?>
                        <h5 class="text-center card-number"><b><?= $projects_count['total_projects_count'] ?></b></h5>
                        <h4 class="text-center">Total Projects</h4>
                    </div>
                </div>
                </div>
                <div class="col-xs-12 col-lg-6 custom_table emp_dashboard_projects bg-success">
                <div class="col-xs-4 col-lg-4">
                    <i class="icon-alarm card-icon"></i>
                </div>
                <div class="col-xs-8 col-lg-8">
                    <div class="number-of-in-projects">
                        <h5 class="text-center card-number"><b><?= $projects_count['total_active_projects'] ?></b></h5>
                        <h4 class="text-center">In Progress</h4>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class=" border border-black">
             <div class="row heading_chart">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                        <h6 class="panel-title">Overdue Tasks<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="" style="margin:5px;"></div>
            <div class="row">
                    <div class="col-md-3">
                    <select class="select2_group select form-control has-required" name="project_name" id="project_name" data-placeholder="All" data-label='select' style = "width: 50px;">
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
                </div>
            <table id="Task_overdue_table" class="table datatable-basic" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Overdue</th>
                        <th>Project Name</th>
                        <th>Task</th>
                        <th>Deadine</th>
                        <th>Lead</th>
                    </tr>
                </thead>
                <tbody>
                        <tr>
                            <td colspan="4" style="align:center">No data available in table</td>
                        </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <hr style="margin-top:20px">
    <div class="row">
    <div class="col-lg-6">
        <div class=" border border-black manager-second-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Projects Progress<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>    
                <div class="row">
                    <div class="col-md-3">
                    <select class="select2_group select form-control has-required" name="project_progress_name" id="project_progress_name" data-placeholder="All" data-label='select' style = "width: 50px;">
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
                </div>
            <div>
                <canvas id="ProjectProgressChart" class="ProjectProgressChartdiv"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class=" border border-black manager-second-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Projects Stage<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
            <div>
                <canvas id="ProjectStageChart"></canvas>
            </div>
        </div>
    </div>
    </div>
    <hr style="margin-top:20px">
    <div class="row">
    <div class="col-lg-6">
        <div class=" border border-black manager-third-class">
            <div class="row heading_chart">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Estimated Vs Utilized Work Hours By Projects<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="" style="margin:5px;"></div>
            <div class="row">
                    <div class="col-md-3">
                    <select class="select2_group select form-control has-required" name="project_hours" id="project_hours" data-placeholder="All" data-label='select' style = "width: 50px;">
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
                </div>

            <div>
                <canvas id="ProjectEstimatedChart" class="ProjectEstimatedChartdiv"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class=" border border-black manager-third-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Upcoming Deadlines<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
                <table id="project_details_table" class="table datatable-basic" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>SR NO</th>
                                <th>Project Name</th>
                                <th>Deadine</th>
                                <th>Complete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" style="align:center">No data available in table</td>
                            </tr>
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script>
$( document ).ready(function() {
    loadProjectEstimatedChart();
    loadProjectProgressChart();
    loadProjectStageChart();
    OverdueTasks();
    loadProjectDetails();
});
$(document).on('change', '#project_name', function(){
    var project_val = $(this).val();
    OverdueTasks();
});
$(document).on('change', '#project_progress_name', function(){
    var project_val = $(this).val();
    loadProjectProgressChart();
});
$(document).on('change', '#project_hours', function(){
    var project_val = $(this).val();
    loadProjectEstimatedChart();
});
// Load doughnut chart
function loadProjectEstimatedChart() {
    var project_id = $("#project_hours").val();
    var url = "<?=$get_estimate_vs_actual_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {
            project_id: project_id
		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            // Extract the response data
            var responseData = data.response;

            // Initialize arrays to store project names, estimated hours, actual hours, and non-billable hours
            var projectNames = [];
            var totalEstimatedHours = [];
            var totalActualHours = [];
            var totalNonBilledHours = [];

            // Iterate through the response data to populate the arrays
            for (var i = 0; i < responseData.length; i++) {
                if(responseData[i].length == 0){continue;}
                var projectName = responseData[i].Project_Name;
                projectNames.push(projectName);

                var estimatedHours = responseData[i].getTotalEstimatedHours;
                totalEstimatedHours.push(estimatedHours);

                var actualHours = responseData[i].getTotalActualHours;
                totalActualHours.push(actualHours);

                var nonBilledHours = responseData[i].getTotalNonbilledHours;
                totalNonBilledHours.push(nonBilledHours);
            }

            // Data for the chart
            var chartData = {
                labels: projectNames,
                datasets: [
                    {
                        label: "Estimated Hours",
                        backgroundColor: "rgba(255, 143, 0, 1)", // Orange
                        data: totalEstimatedHours,
                    },
                    {
                        label: "Actual Hours",
                        backgroundColor: "rgba(60, 207, 78, 1)", // Green
                        data: totalActualHours,
                    },
                    {
                        label: "Non Billable Hours",
                        backgroundColor: "rgba(0, 99, 245, 1)", // Blue
                        data: totalNonBilledHours,
                    }
                ],
            };

            // Options for the chart
            var chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                barThickness: 15,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: 0,
                            min: 0
                        }
                    }],
                    xAxes: [{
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
                    }]
                    // yAxes: [{
                    //     stacked: true,   
                    //     beginAtZero: true
                    // }],
                },
                tooltips: {
                    callbacks: {
                        title: function(tooltipItem){
                            return this._data.labels[tooltipItem[0].index];
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                var label = context.dataset.label || "";
                                if (label) {
                                    label += ": ";
                                }
                                var value = context.raw;
                                label += parseFloat(value).toFixed(2); // Format the value to 2 decimal places
                                return label;
                            },
                        },
                    },
                },
            };

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("ProjectEstimatedChart").getContext("2d");

            // Destroy existing chart instance if it exists to avoid duplication
            if (window.myProjectEstimatedChart) {
                window.myProjectEstimatedChart.destroy();
            }

            // Create the bar chart using the Chart.js library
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
// Load bar chart
function loadProjectProgressChart() {
    var project_ids = $("#project_progress_name").val();
    var url = "<?=$project_progress_link?> ";
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {
            project_ids: project_ids
		},
		beforeSend: function () {
			waitingDialog.show("Please Wait...");
		},
		success: function (data) {
            // Extract the response data
            var responseData = data.response;

            // Initialize arrays to store project names, completed tasks, and total task counts
            var projectNames = [];
            var completedTasks = [];
            var totalTaskCounts = [];

            // Iterate through the response data to populate the arrays
            for (var i = 0; i < responseData.length; i++) {
                var projectName = responseData[i].project_name;
                projectNames.push(projectName);

                var completedTaskCount = responseData[i].completed_task_count;
                completedTasks.push(completedTaskCount);

                var taskCount = responseData[i].task_count;
                totalTaskCounts.push(taskCount);
            }

            // Data for the chart
            var chartData = {
                labels: projectNames,
                datasets: [
                    {
                        label: "Total Tasks",
                        backgroundColor: "rgba(67, 57, 242, 1)", // Blue
                        data: totalTaskCounts,
                    },
                    {
                        label: "Completed Tasks",
                        backgroundColor: "rgba(205, 233, 144, 1)", // Light Green
                        data: completedTasks,
                    }
                ],
            };

            // Options for the chart
            var chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y', // This makes the chart horizontal
                barThickness: 15,
                scales: {
                    xAxes: [{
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
                    x: {
                        beginAtZero: true, // Start the bars from the zero position
                    },
                    y: {},
                },
                tooltips: {
                    callbacks: {
                        title: function(tooltipItem){
                            return this._data.labels[tooltipItem[0].index];
                        }
                    }
                },
            };

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("ProjectProgressChart").getContext("2d");

            // Destroy existing chart instance if it exists to avoid duplication
            if (window.myChart) {
                window.myChart.destroy();
            }

            // Create the horizontal bar chart using the Chart.js library
            window.myChart = new Chart(ctx, {
                type: 'bar', // Use 'bar' instead of 'horizontalBar' as Chart.js v3 and later uses 'bar'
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

// Project Stage chart function
function loadProjectStageChart() {
    var url = "<?=$project_stage_link?> ";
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
            var totalProjectLoggedHours = [];
            var barColors = [];
            var totalProjectEstHoursarray = [];
            var chartLabelsArray=[];
            var margin_up_to_twenty = data.margin_array['margin_up_to_twenty'];
            var margin_up_to_thirty = data.margin_array['margin_up_to_thirty'];
            var margin_up_to_ten = data.margin_array['margin_up_to_ten'];
            var margin_over = data.margin_array['margin_over'];

            for (var i = 0; i < responsedata.length; i++) {
                var projectName = responsedata[i][0].project_name;
                var loggedHours = responsedata[i][0].totalProjectLoggedHours;
                var totalProjectEstHours = responsedata[i][0][0].totalProjectEstHours;
                
                projectname.push(projectName);
                totalProjectLoggedHours.push(loggedHours);
                totalProjectEstHoursarray.push(totalProjectEstHours);
                
                var margin = ( loggedHours) / totalProjectEstHours * 100;
                chartLabelsArray.push({"Estimated":totalProjectEstHours,"Logged":loggedHours});
                if (margin > 0 && margin <= margin_up_to_thirty) {
                    barColors.push('green');
                } else if (margin > margin_up_to_thirty && margin <= margin_up_to_twenty) {
                    barColors.push('yellow');
                } else if (margin > margin_up_to_twenty && margin <= margin_up_to_ten) {
                    barColors.push('orange');
                } else {
                    barColors.push('red');
                }
            }
            var ctx = document.getElementById('ProjectStageChart').getContext('2d');
            var chartdata = {
                labels: projectname,
                datasets: [
                    {
                        label: "Estimated Hours",
                        data: totalProjectEstHoursarray,
                        // data:chartLabelsArray,
                        backgroundColor: barColors,
                        borderColor: barColors,
                        borderWidth: 1
                        
                    },

            ]
            };
            var options = {
                responsive: true,
                legend: {
                    display: true,
                    labels: {
                        generateLabels: function(chart) {
                            var labels = [];
                            var colors = ['green', 'yellow', 'orange', 'red'];
                            var margins = ['On Track', 'Attention', 'At Risk', 'Overdue'];
                            for (var i = 0; i < colors.length; i++) {
                                labels.push({
                                    text: 'Margin ' + margins[i],
                                    fillStyle: colors[i],
                                    hidden: false,
                                    lineCap: 'butt',
                                    lineDash: [],
                                    lineDashOffset: 0,
                                    lineJoin: 'miter',
                                    lineWidth: 0,
                                    strokeStyle: 'transparent',
                                    pointStyle: 'circle'
                                });
                            }
                            return labels;
                        }
                    }
                },
                // tooltips: {
                //     callbacks: {
                //         afterLabel: function(tooltipItem) {
                //             var returnData = [];
                //             chartLabelsArray.forEach(function(labels,i){

                //                 returnData.push(labels.Estimated + '\n' + labels.Logged);
                //             });
                //             // label+= chartLabelsArray[tooltipItem[0].datasetIndex].Estimated +' / '+ chartLabelsArray[tooltipItem[0].datasetIndex].Logged
            
                //             return returnData;
                //         }
                //         }
                    
                // },

                scales: {
                    xAxes: [{
                        barThickness: 30,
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
                tooltips: {
                    callbacks: {
                        title: function(tooltipItem){
                            return this._data.labels[tooltipItem[0].index];
                        }
                    }
                },
            };
            var barChart = new Chart(ctx, {
                type: 'bar',
                data: chartdata,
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
/**
 * script for the datatable 
 */
function OverdueTasks(){
    var project_ids = $("#project_name").val();

    var table_logged_hours_list = $('#Task_overdue_table').DataTable({
        responsive: true,
        deferRender: true,
        order: [[3, "asc"]],
        iDisplayLength: 5,
        destroy: true,
        destroy: true,
        searching: true, // Disable search
        paging: false, // Disable pagination
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        ajax: {
            url: "<?=$filter_overdue_tasks_link?>",
            type: "POST",
            data: {
                project_ids: project_ids
            },
            dataSrc: function(json) {
                    if (!json || !json.data || json.data.length === 0) {
                        $('#Task_overdue_table').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                        return [];
                    }
                    return json.data;
            },
            error: function() {
                $('#Task_overdue_table').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
            }
        },
        language: {
            emptyTable: "No data available in table",
            loadingRecords: '&nbsp;',
        },
        columnDefs: [
            { targets: [0, 1, 2, 3], orderable: true, className: "text-left" },
            { targets: [4], orderable: false },
            { targets: [4], visible: false }            
        ],
        scrollY: '137px',
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollCollapse: true
    }); 
}

function loadProjectDetails() {
    var project_ids_str = "<?= $in_progress_project['project_ids'] ?>"; 
    var project_ids = project_ids_str.split(','); // Convert string to array

    var project_details_table = $('#project_details_table').DataTable({
        responsive: true,
        deferRender: true,
        order: [[0, "asc"]],
        iDisplayLength: 4,
        destroy: true,
        destroy: true,
        searching: false, 
        paging: false, 
        scrollY: '50vh',
        scrollCollapse: true,
        ajax: {
            url: "<?=$get_project_details?>",
            type: "POST",
            data: {
            },
            dataSrc: function(json) {
                    if (!json || !json.data || json.data.length === 0) {
                        $('#project_details_table').find('tbody').html('<tr><td colspan="5" class="text-center">No data available in table</td></tr>');
                        return [];
                    }
                    return json.data;
            },
            error: function() {
                $('#project_details_table').find('tbody').html('<tr><td colspan="5" class="text-center">Failed to load data</td></tr>');
            }
        },
        language: {
            emptyTable: "No data available in table",
            loadingRecords: '&nbsp;',
        },
        columnDefs: [
            { targets: [0, 2, 3], className: "text-left" },
            { targets: [0, 1], orderable: true},
            { targets: [4], orderable: false },
            { targets: [4], visible: false }            
        ],
        scrollY: '350px',
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollCollapse: true
    });
}
</script>