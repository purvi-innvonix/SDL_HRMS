<?php
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
    
}
$percentageDifference = 0;
$tab1_active = "active";
$project_id = $output_data['cnt_settings']['project_id'];
$get_project_progress = get_project_progress($project_id);
$finalEstimatedHours = $get_project_progress[0]['est_hours'];
$get_over_due_task = get_over_due_task_details_manager($project_id);
$get_estimited_hours_total = getTotalProjectEstHours($project_id);
$get_estimited_hours = number_format($get_estimited_hours_total[0]['total_estimated_hours'], 2, ':', '');
$get_exhausted_hours_total = totalProjectLoggedHours($project_id,NULL,NULL,NULL,NULL,NULL);
$get_exhausted_hours = number_format($get_exhausted_hours_total[0]['totalProjectLoggedHours'], 2, ':', '');
$hours = floor($get_exhausted_hours / 3600);
$minutes = floor(($get_exhausted_hours % 3600) / 60);
$totalLoggedHours = sprintf('%d:%02d', $hours, $minutes);
$color = "";
$get_estimited_hours = $finalEstimatedHours;
if($get_estimited_hours == 0 &&  $totalLoggedHours == 0){
    $percentageDifference = 0;
}elseif(doubleval($get_estimited_hours) > doubleval($totalLoggedHours)){
    $percentageDifference =  $totalLoggedHours / $get_estimited_hours * 100;
}else{
    $percentageDifference = 100;
}

$get_admin_setting = get_admin_settings();
$get_project_margin = get_project_data($project_id);
$margin_up_to_thirty = (isset($get_project_margin->margin_up_to_thirty) && $get_project_margin->margin_up_to_thirty != 0) 
? $get_project_margin->margin_up_to_thirty 
: $get_admin_setting->margin_up_to_thirty;

$margin_up_to_twenty = (isset($get_project_margin->margin_up_to_twenty) && $get_project_margin->margin_up_to_twenty != 0) 
? $get_project_margin->margin_up_to_twenty 
: $get_admin_setting->margin_up_to_twenty;

$margin_up_to_ten = (isset($get_project_margin->margin_up_to_ten) && $get_project_margin->margin_up_to_ten != 0) 
? $get_project_margin->margin_up_to_ten 
: $get_admin_setting->margin_up_to_ten;

$margin_over = (isset($get_project_margin->margin_over) && ($get_project_margin->margin_over != 0)) 
? $get_project_margin->margin_over 
: $get_admin_setting->margin_over;

if($percentageDifference == 0 ){
    $color = "white";
}elseif ($percentageDifference > 0 && $percentageDifference <= $margin_up_to_thirty) {
    $color = "green";
} else if ($percentageDifference > $margin_up_to_thirty && $percentageDifference <= $margin_up_to_twenty) {
    $color = "yellow";
} else if ($percentageDifference > $margin_up_to_twenty && $percentageDifference <= $margin_up_to_ten) {
    $color = "orange";
} else {
    $color = "red";
}
// print_r($color);exit;
$project_stage_chart_link = $cnt["url"] . "project_stage_chart/";
$project_cost_chart_link = $cnt["url"] . "project_cost_chart/";
$project_total_estimated_chart_link = $cnt["url"] . "project_total_estimated_chart/";
?>
<style>
    .panel-heading{
    padding: 7px 16px;
}   
.border-10{
    border-radius:20px;
}
.card-icon{
    font-size: 70px;
    margin-top: 20px;
}
.card-number{
    font-size: 30px;
}
.project-stage-bar-progress{
    border-radius:25px;
}
</style>

<!-- <div class="row m-5">
 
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
</div> -->
<div class="row m-15">
    <div class="col-lg-6">
        <div class=" border border-black project-dashboard-fist-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Project Stage<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
            <div class="progress project-stage-bar-progress border-info">
                    <div class="progress-bar-inner " role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $percentageDifference; ?>%;background-color:<?php echo $color; ?>;">
                        <span class="progress-bar-span"><?php echo intval($percentageDifference); ?>%</span>
                    </div>
            </div>
            <hr style="margin-top:20px">
            <div class="col-xs-12 col-lg-6 manager_dashboard_projects m-5 bg-primary border-10 ">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="icon-alarm card-icon"></i>
                    </div>
                    <div class="col-xs-8">
                    <h3 class="text-center card-number"><b><?php echo $get_estimited_hours; ?></b></h3>
                    <h4 class="text-center">&nbsp;Estimated Hours</h4>

                    </div>
                </div>

            </div>
            <div class="col-xs-12 col-lg-6 custom_table manager_dashboard_projects m-5 bg-success border-10">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="icon-history card-icon"></i>
                    </div>
                    <div class="col-xs-8">
                    <h3 class="text-center card-number"><b><?php echo $totalLoggedHours; ?></b></h3>
                    <h4 class="text-center">&nbsp; Exhausted Hours</h4>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-lg-6 custom_table manager_dashboard_projects m-5 bg-info border-10">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="icon-task card-icon"></i>
                    </div>
                    <div class="col-xs-8">
                    <h3 class="text-center card-number"><b><?php echo $get_project_progress[0]['task_count']; ; ?></b></h3>
                    <h4 class="text-center">&nbsp; Total Tasks</h4>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-lg-6 custom_table manager_dashboard_projects m-5 bg-warning border-10">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="icon-history card-icon"></i>
                    </div>
                    <div class="col-xs-8">
                    <h3 class="text-center card-number"><b><?php echo count($get_over_due_task); ?></b></h3>
                    <h4 class="text-center">&nbsp; Overdue Tasks</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 ProjectProgressDiv">
        <div class=" border border-black project-dashboard-fist-class">
            <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Project Progress : <?php echo intval($percentageDifference); ?>% of estimated hours are exhausted.</h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
            <div>
            <canvas id="ProjectProgress" class="ProjectProgressChart"></canvas>
            <h2 class="text-center mt-5"><?php echo intval($percentageDifference); ?>%</h2>
            </div>
        </div>
    </div>
</div>

<hr style="margin-top:20px">

<div class="row m-15">
    <div class="col-lg-6">
        <div class=" border border-black project-dashboard-fist-class">
                <div class="row heading_chart">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title"> Estimated Vs Ideal Vs Actual Cost ( In USD )<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="" style="margin:5px;"></div>
                <div>
                    <div>

                        <canvas id="ProjectCostChart" class="ProjectEstimatedChartdiv"></canvas>
                    </div>
                </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class=" border border-black project-dashboard-fist-class">
            <div class="row heading_chart">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Total Estimated vs Actual Hours<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="" style="margin:5px;"></div>
            <canvas id="ProjectTotalEstimatedChart" width="400" height="235"></canvas>
        </div>
    </div>
</div>

<script>

$(document).ready(function() {
    // Get the current date
    ProjectCost();
    ProjectProgress();
    ProjectTotalEstimated();
});
function ProjectCost() {
    var url = "<?=$project_cost_chart_link?>";
    var project_id = "<?=$project_id?> ";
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
            // console.log(data);
            var get_actual_costing = data.get_actual_costing;
            var get_ideal_costing = data.get_ideal_costing;
            var get_estimated_costing = data.project_budget;

        var ctx = document.getElementById("ProjectCostChart").getContext("2d");
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Estimated Cost', 'Ideal Cost', 'Actual Cost'],
                datasets: [
                    {
                        label: 'Estimated Cost',
                        data: [get_estimated_costing, 0, 0], // Estimated cost value
                        backgroundColor: '#2196f3', // Blue color for estimated cost
                        stack: 'Stack 0'
                    },
                    {
                        label: 'Ideal Cost',
                        data: [0, get_ideal_costing, 0], // Ideal cost value
                        backgroundColor: '#4caf50', // Green color for ideal cost
                        stack: 'Stack 0'
                    },
                    {
                        label: 'Actual Cost',
                        data: [0, 0, get_actual_costing], // Actual cost value
                        backgroundColor: '#FF5722', // Orange color for actual cost
                        stack: 'Stack 0'
                    }
                ]
            },
            options: {
                barThickness: 15,
                scales: {
                    xAxes: [{
                        barThickness: 60,
                        maxBarThickness:30,
                        minBarLength: 2,
                        gridLines: {
                            offsetGridLines: true
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            // Include a dollar sign in the ticks
                            callback: function(value, index, values) {
                                return '$' + value;
                            }
                        },
                        stacked: true,   
                        beginAtZero: true
                    }],
                },
                plugins: {
                    needle:false,
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.raw + '%'; // Show percentage in tooltip
                            }
                        }
                    }
                }
            }
        });
    },
        complete: function () {
            waitingDialog.hide();
        },
        error: function () {
            waitingDialog.hide();
        }
    });
}

function ProjectProgress() {
    var url = "<?=$project_stage_chart_link?>";
    var project_id = "<?=$project_id?> ";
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
            var backgroundColor = data.color;
            var percentageDifference = data.percentageDifference;
           
        //    if(percentageDifference == 0){
        //          remainingPercentage = 0
        //    }else if(percentageDifference < 100) {
        //          remainingPercentage = 100 - percentageDifference;
        //     }else{
        //          remainingPercentage = 100;
        //     }
            var firstStage = data.margin_up_to_thirty;
            var secondStage = data.margin_up_to_twenty - data.margin_up_to_thirty;
            var thirdStage = data.margin_up_to_ten - data.margin_up_to_twenty;
            var fourthStage = 100 - (parseFloat(firstStage) + parseFloat(secondStage) + parseFloat(thirdStage));
            var chartdata = [firstStage, secondStage, thirdStage, fourthStage];
            backgroundColor = ['green', 'yellow', 'orange', 'red']; // Red
            
            var ctx = document.getElementById('ProjectProgress').getContext('2d');
            // ctx.canvas.width  = 200;
            // ctx.canvas.height = 200;
            var speedometerChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                     labels: ['Upto '+data.margin_up_to_thirty+ '%', 'Upto '+data.margin_up_to_twenty+ '%', 'Upto '+data.margin_up_to_ten+ '%', 'Above '+data.margin_up_to_ten+ '%'],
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
                        enabled: false
                    },
                    animation: {
                        animateRotate: true
                    },
                    legend: {
                        onClick: (e) => e.stopPropagation()
                    }
                }
            });

            // Update the chart value dynamically
            function updateSpeedometer(value) {
                var needleValue = value * 180 / 100 ; // Convert percentage value to degrees
                var needle = {
                    id: 'needle',
                    afterDraw: function(chart) {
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
                        ctx.moveTo(centerX, centerY);
                        ctx.arc(centerX,centerY,10,0,2*Math.PI,false);
                        ctx.fillStyle = 'black';
                        ctx.fill();
                        ctx.stroke();
                        ctx.restore();
                    }
                };

                Chart.plugins.register(needle);
                speedometerChart.update();
            }
            // Initial speedometer value based on percentageDifference
            setTimeout(()=>{
                updateSpeedometer(parseInt(percentageDifference));                
            },1000)
            // Example of updating the speedometer value after 2 seconds
        },
        complete: function () {
            waitingDialog.hide();
        }
    });
}

// For the project total extimated vs actual hours 
function ProjectTotalEstimated() {
    var url = "<?=$project_total_estimated_chart_link?>";
    var project_id = "<?=$project_id?> ";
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

            var TotalClientApproved = data.TotalClientApproved;
            var TotalActual = data.TotalActual;
            var TotalEstimated = data.TotalEstimated;
            

            var ctx = document.getElementById("ProjectTotalEstimatedChart").getContext("2d");
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Total Estimated Hours','Project Actual Hours'],
                    datasets: [
                        {
                            label: 'Total Client Approved Hours',
                            data: [TotalClientApproved, 0], // Client approved hours
                            backgroundColor: '#2196f3', // Blue color for estimated     
                        },
                        // {
                        //     label: 'Total Estimated hours',
                        //     data: [0, TotalEstimated, 0], // Project Estimated Hours
                        //     backgroundColor: '#4caf50', // green color for estimated     
                        // },
                        {
                            label: 'Project Actual Hours',
                            data: [0, TotalActual], //Project Actual Hours
                            backgroundColor: '#FF5722', // Orange color for actual 
                        }
                    ]    
                },
                options: {
                    barThickness: 15,
                    scales: {
                        xAxes: [{
                            barThickness: 60,
                            maxBarThickness:30,
                            minBarLength: 2,
                            gridLines: {
                                offsetGridLines: true
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                // Include a dollar sign in the ticks
                                callback: function(value, index, values) {
                                    return  value;
                                }
                            },
                            stacked: true,
                            beginAtZero: true
                        }],
                    },
                    plugins: {
                        needle:false,
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    return tooltipItem.raw + '%'; // Show percentage in tooltip
                                }
                            }
                        }
                    }
                }
            });
        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function () {
            waitingDialog.hide();
        }
    });
}
</script>