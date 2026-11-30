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
?>
<div class="row m-15">
    <div class="row">
    <div class="col-lg-4">
    <div class="row heading_chart">
            <div class="col-xx-12">
                <h3>Projects Overview</h3>
            </div>
        </div>
      <div class="row emp_dashboard">
        <div class="col-xs-12 col-lg-6 emp_dashboard_projects m-5 bg-info">
            <div class="number-of-projects">
                <?php $total_project = get_total_projects();
                    $projects_count = get_projects_count();
                    $in_progress_project =$total_project['project_ids'];
                ?>
                <h4 class="text-center">Total Projects</h4>
                <h5 class="text-center"><b><?= $projects_count['total_projects_count'] ?></b></h5>
            </div>
        </div>
        <div class="col-xs-12 col-lg-6 custom_table emp_dashboard_projects bg-success">
            <div class="number-of-in-projects">
                    <h4 class="text-center">In Progress</h4>
                    <h5 class="text-center"><b><?= $projects_count['total_active_projects'] ?></b></h5>
            </div>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
        <div class=" border border-black">
            <div class="row heading_chart">
                <div class="col-xx-12">
                    <h3>Overdue Tasks</h3>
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
        <div class="row heading_chart">
            <div class="col-xx-12">
                <h3>Project Stage</h3>
            </div>
        </div>
        <div>
            <canvas id="ProjectStageChart"></canvas>
        </div>
    </div>
    </div>
    <hr style="margin-top:20px">
    <div class="row">
    <div class="col-lg-6">
        <div class="row heading_chart">
            <div class="col-xx-12">
                <h3>Estimated Vs Utilized Work Hours By Projects</h3>
            </div>
        </div>
        <div>
            <canvas id="ProjectEstimatedChart" class="ProjectEstimatedChartdiv"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class=" border border-black">
            <div class="row heading_chart">
                    <div class="col-xx-12">
                        <h3>Upcoming Deadlines</h3>
                    </div>
                </div>
                <table id="project_details_table" class="table datatable-basic" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>SR NO</th>
                                <th>Project Name</th>
                                <th>Deadine</th>
                                <th>Complate</th>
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
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                var label = context.dataset.label || "";
                                if (label) {
                                    label += ": ";
                                }
                                var value = context.raw.replace(/,/g, '');
                                label += parseFloat(value).toFixed(2);
                                return label;
                            },
                        },
                    },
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
                    label: "Total Tasks",
                    backgroundColor: "rgba(67, 57, 242, 1)", // Blue
                    // data:[156,120,140,460,290]
                    data: taskcountValue,
                    
                },
                {
                    label: "Completed Tasks",
                    backgroundColor: "rgba(205, 233, 144, 1)", // Orange
                    // data:[50,35,90,20,170]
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
                
                var margin = (totalProjectEstHours - loggedHours) / totalProjectEstHours * 100;
                chartLabelsArray.push({"Estimated":totalProjectEstHours,"Logged":loggedHours});
                if (margin > margin_up_to_thirty) {
                    barColors.push('green');
                } else if (margin > margin_up_to_twenty) {
                    barColors.push('yellow');
                } else if (margin > margin_up_to_ten) {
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
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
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
    var project_ids_str = "<?= $in_progress_project['project_ids'] ?>"; 
    var project_ids = project_ids_str.split(','); 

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
            { targets: [0, 1, 2, 3], orderable: true, className: "text-center" },
            { targets: [4], orderable: false },
            { targets: [4], visible: false }            
        ],
        scrollY: '150px',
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
            { targets: [0, 2, 3], className: "text-center" },
            { targets: [0, 1], orderable: true},
            { targets: [4], orderable: false },
            { targets: [4], visible: false }            
        ],
        scrollY: '200px',
        drawCallback: function(settings) {
            waitingDialog.hide();
        },
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollCollapse: true
    });
}
</script>