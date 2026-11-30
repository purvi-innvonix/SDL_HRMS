<?php
$tab1_active = "active";
$tab_1_2_active = "active";

$project_progress_link = $cnt["url"] . "project_progress/";
$get_estimate_vs_actual_link = $cnt["url"] . "get_estimate_vs_actual/";
$Project_chart_Profit_link = $cnt["url"] . "Project_chart_Profit/";
$Project_chart_Profit_Least_link = $cnt["url"] . "Project_chart_Profit_Least/";
$filter_profit_project_most_link = $cnt["url"] . "filter_profit_project_most/";
$filter_profit_project_least_link = $cnt["url"] . "filter_profit_project_least/";
$filter_work_vs_capacity = $cnt["url"] . "filter_work_vs_capacity/";
$filter_resource_utilization = $cnt["url"] . "resource_utilization/";
$get_project_revenue = get_project_revenue();
$Totalacualcost = ProjectProfitCaculation ();
$get_projects_details = get_projects_details();

$totalActualCost = array_sum(array_filter(array_column($Totalacualcost['results'], 'project_profit'), function($value) {
    return is_numeric($value);
}));

?>
<style>
#table_profit_project_most_list_wrapper .dataTables_scrollBody {
    overflow: auto;
}
.panel-heading{
    padding: 7px 16px;
}
.border{
    height : 45rem !important;
}
.project_icon{
    font-size: 56px !important;
    top: 3px !important;
    left: 15px;
}
.border-10{
    border-radius:20px;
}
.card-icon{
    font-size: 46px;
    margin-top: 24px;
}
.card-number{
    font-size: 20px;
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
    <div class="col-lg-6 admin_first_div">
        <div class="col-xs-12 col-lg-6 admin_dashboard_projects m-5 bg-primary border-10">
            <div class="col-xs-4 col-lg-4">
                <i class="icon-delicious card-icon"></i>
            </div>
            <div class="col-xs-8 col-lg-8">
                <div class="number-of-projects">
                    <?php $total_project = get_total_projects(); 
                    $projects_count = get_projects_count();
                    ?>
                    <h5 class="text-center card-number"><b style = "margin: 46px;"> <?= $projects_count['total_projects_count'] ?></b></h5>
                    <h4 class="text-center ">Total Projects</h4>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-lg-6 custom_table admin_dashboard_projects bg-warning border-10">
            <div class="number-of-in-projects">
                <div class="col-xs-4 col-lg-3 project_icon">$</div>
                <div class="col-xs-8 col-lg-9">
                    <h4 class="text-center card-number"><b> <?php echo isset($get_project_revenue) ? number_format($get_project_revenue,2) : number_format(0, 2)  ?></b></h4>
                    <h5 class="text-center ">Total Revenue</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 admin_first_div">
        <div class="col-xs-12 col-lg-6 admin_dashboard_projects m-5 bg-success border-10">
            <div class="number-of-projects">
                <div class="col-xs-4 col-lg-3 project_icon">$
                    <!-- <i class="icon-cash2 card-icon"></i> -->
                </div>
                <div class="col-xs-8 col-lg-9">
                    <h4 class="text-center card-number"><b> <?php echo number_format($totalActualCost,2); ?></b></h4>
                    <h5 class="text-center">Total Profit</h5>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-lg-6 custom_table admin_dashboard_projects avg_profit_margin border-10">
            <div class="number-of-in-projects">
                <div class="col-xs-4 col-lg-4">
                <i class="icon-stats-growth card-icon"></i>
                </div>
                <div class="col-xs-8 col-lg-8">
                <h4 class="text-center card-number"><b><?php echo number_format($Totalacualcost['average_margin'],2);?>%</b></h4>
                    <h5 class="text-center">Avg Profit Margin</h5>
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
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                        <div class="panel panel-white" style="margin-bottom:0px !important">
                            <div class="panel-heading">
                                <h6 class="panel-title">Project Progress<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            </div>
                        </div>
                    </div>                
                </div>
            <div>
                <canvas id="ProjectProgressChart" class="ProjectProgressChartdiv"></canvas>
            </div>
        </div> 
    </div>
    <div class="col-lg-6">
        <div class=" border border-black">
            <div class="row heading_chart">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Profitable Projects<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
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
                                                    <div class="col-md-12 profitable-projects-most">
                                                        <div class="panel panel-white panel-height">
                                                            <div class="panel-body" id="table-timesheet-body">
                                                                <table id="table_profit_project_most_list" class="table datatable-basic" cellspacing="0" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Project Name</th>
                                                                            <th>Client Name</th>
                                                                            <th>Project Lead</th>
                                                                            <th>Ideal Cost</th>
                                                                            <th>Actual Cost</th>
                                                                            <th>Ideal Margin</th>
                                                                            <th>Actual Margin</th>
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
                                                    <div class="col-md-12 profitable-projects-least">
                                                    <div class="panel panel-white panel-height">
                                                            <div class="panel-body" id="table-timesheet-body">
                                                                <table id="table_profit_project_least_list" class="table datatable-basic" cellspacing="0" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Project Name</th>
                                                                            <th>Client Name</th>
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Resource Utilization<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            <div class="heading-elements">
                                <ul class="icons-list">
                                    <li class="refresh-ProjectEstimatedChart"><i class="icon-sync"></i></li>
                                    <li class="list list_resource_utilization_active" onclick="resource_filter('chart')" ><i class="icon-pie-chart3"></i></li>
                                    <li class="graph graph_resource_utilization_active" onclick="resource_filter('list')" ><i class="icon-list-unordered"></i></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="" style="margin:5px;"></div>
                <div class="row">
                    <div class="col-md-3">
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
                </div>
            <div class="" style="margin:5px;"></div>
                <div class="chart_div_resource">
                    <div class="">
                        <canvas id="ProjectEstimatedChart" class="ProjectEstimatedChartdiv"></canvas>
                    </div>
                </div>
                <div class="table_div_resource">
                    <div class="content">
                        <div class="row">
                            <div class="col-md-12 resource-utilization-table">
                                <div class="panel panel-white panel-height">
                                    <div class="panel-body" id="table-timesheet-body">
                                        <table id="resource_utilization_table" class="table datatable-basic" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Sr No.</th>
                                                    <th>Project Name</th>
                                                    <th>Expected Billable Hours</th>
                                                    <th>Actual Billable Hours</th>
                                                    <th>Ideal Margin</th>
                                                    <th>Actual Margin</th>
                                                </tr>
                                            </thead>
                                            <tbody id="resource_utilization_table_body">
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px !important;padding-right:0px !important;">
                    <div class="panel panel-white" style="margin-bottom:0px !important">
                        <div class="panel-heading">
                            <h6 class="panel-title">Work vs. Capacity<a class="heading-elements-toggle"><i class="icon-more"></i></a></h6>
                            <div class="heading-elements">
                                <ul class="icons-list">
                                    <li class="refresh-work_vs_capacity"><i class="icon-sync"></i></li>
                                    <li class="list list_work_vs_capacity_active" onclick="work_vs_capacity_filter('chart')" ><i class="icon-pie-chart3"></i></li>
                                    <li class="graph graph_work_vs_capacity_active" onclick="work_vs_capacity_filter('list')" ><i class="icon-list-unordered"></i></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>                
        </div>
            <div class="chart_div_work_vs_capacity">
                <div>
                    <canvas id="WorkCapacityChart" class="ProjectProgressprofitChartdiv"></canvas>
                </div>
            </div>
            <div class="table_div_work_vs_capacity">
                <div class="content">
                    <div class="row">
                        <div class="col-md-12 work-vs-capacity-table">
                            <div class="panel panel-white panel-height">
                                <div class="panel-body" id="table-timesheet-body">
                                    <table id="work_vs_capacity_table" class="table datatable-basic work_vs_capacity_table_class" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Sr No.</th>
                                                <th>Name</th>
                                                <th>Capacity</th>
                                                <th>Utilization</th>
                                            </tr>
                                        </thead>
                                        <tbody id="work_vs_capacity_table_body">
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
    // $("#start_date_range").daterangepicker({
    //     showDropdowns: true,
    //     drops: 'left',
    //     opens: 'center',
    //     applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
    //     startDate: moment(firstDay).format('DD-MM-YYYY'),
    //     endDate: moment(lastDay).format('DD-MM-YYYY'),
    //     locale: {
    //         format: 'DD-MM-YYYY',
    //         cancelLabel: 'Clear',
    //     },
    // });
    $('.monthselect').addClass("form-control");
    // Reinitialize daterangepicker on focus
    // $(document).on('focus', "#start_date_range", function() {
    //     $('.monthselect').addClass("form-control");
        
    //     // Get the current date
    //     var today = new Date();
    //     var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    //     var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        
    //     $(this).daterangepicker({
    //         showDropdowns: true,
    //         drops: 'left',
    //         opens: 'center',
    //         applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
    //         startDate: moment(firstDay).format('DD-MM-YYYY'),
    //         endDate: moment(lastDay).format('DD-MM-YYYY'),
    //         locale: {
    //             format: 'DD-MM-YYYY',
    //             cancelLabel: 'Clear',
    //         },
    //     });
        
    //     $('.monthselect').addClass("form-control");
        
    //     $(this).on('cancel.daterangepicker', function (ev, picker) {
    //         $(this).val('');
    //         $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
    //         $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
    //     });
    // });

    $('.graph_profitable_active').show();
    $('.list_profitable_active').hide();
    $('.graph_resource_utilization_active').show();
    $('.list_resource_utilization_active').hide();
    $('.graph_work_vs_capacity_active').show();
    $('.list_work_vs_capacity_active').hide();
    $('.project_list_div').hide();
    $('.table_div_resource').hide();
    $('.table_div_work_vs_capacity').hide();

    loadProjectProgressChart();
    ProjectProfitChart();
    loadProjectEstimatedChart();
    WorkCapacityChart();
    ProjectProfitChartLeast();
    ProfitProjectmostList();
    ProfitProjectleastList();
    WorkVsCapacityTable();
    ResourceUtilizationTable();

    //Refresh charts on button click 
    $('.refresh-Project_chart_Profit').on('click', function() {
        ProjectProfitChart();
        ProjectProfitChartLeast();
        $('#table_profit_project_most_list').DataTable().ajax.reload();
        $('#table_profit_project_least_list').DataTable().ajax.reload();
    });
    $('.refresh-work_vs_capacity').on('click', function() {
        WorkCapacityChart();
        $('#work_vs_capacity_table').DataTable().ajax.reload();
    });
    $('.refresh-ProjectEstimatedChart').on('click', function() {
        loadProjectEstimatedChart();
        $('#resource_utilization_table').DataTable().ajax.reload();
    });


});
$(document).on('change', '#project_name', function(){
    var project_val = $(this).val();
    loadProjectEstimatedChart()
    ResourceUtilizationTable();
    
});

function work_vs_capacity_filter(data){
    if (data == 'chart') {
        $('.chart_div_work_vs_capacity').show();
        $('.table_div_work_vs_capacity').hide();
        $('.graph_work_vs_capacity_active').show();
        $('.list_work_vs_capacity_active').hide();
    } if (data == 'list') {
        $('.table_div_work_vs_capacity').show();
        $('.chart_div_work_vs_capacity').hide();
        $('.list_work_vs_capacity_active').show();
        $('.graph_work_vs_capacity_active').hide();
    }
}
function resource_filter (data){
    if (data == 'chart') {
        $('.chart_div_resource').show();
        $('.table_div_resource').hide();
        $('.graph_resource_utilization_active').show();
        $('.list_resource_utilization_active').hide();
    } if (data == 'list') {
        $('.table_div_resource').show();
        $('.chart_div_resource').hide();
        $('.list_resource_utilization_active').show();
        $('.graph_resource_utilization_active').hide();
    }
}

function profitable_filter(data){
    if (data == 'chart') {
        $('.chart_div').show();
        $('.project_list_div').hide();
        $('.graph_profitable_active').show();
        $('.list_profitable_active').hide();
    } if (data == 'list') {
        $('.project_list_div').show();
        $('.chart_div').hide();
        $('.list_profitable_active').show();
        $('.graph_profitable_active').hide();
    }
}

// load most Profitable project chart
function ProfitProjectmostList(){
    var table_logged_hours_list = $('#table_profit_project_most_list').DataTable({
        responsive: true,
        deferRender: true,
        order: [[7, "asc"]],
        iDisplayLength: 7,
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
        },
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6,7], orderable: true, className: "text-left" },
            { targets: [7], orderable: false },
            { targets: [7], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        fixedHeader: false,
        sScrollX: "100%",

    }); 
}

//Least profitable project table
function ProfitProjectleastList(){
    var table_logged_hours_list = $('#table_profit_project_least_list').DataTable({
        responsive: true,
        deferRender: true,
        order: [[7, "asc"]],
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
        },
        columnDefs: [
            { targets: [0, 1, 2, 3, 4, 5, 6,7], orderable: true, className: "text-left" },
            { targets: [7], orderable: false },
            { targets: [7], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        scrollY: '150px',
        sScrollX: "100%",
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
            // Extract the response data
            var responseData = data.response;
            
            // Initialize arrays to store project names, completed tasks, and total task counts
            var projectNames = [];
            var completedTasks = [];
            var taskCounts = [];
            
            // Iterate through the response data to populate the arrays
            for (var i = 0; i < responseData.length; i++) {
                var projectName = responseData[i].project_name;
                projectNames.push(projectName);

                var completedTask = responseData[i].completed_task_count;
                completedTasks.push(completedTask);

                var taskCount = responseData[i].task_count;
                taskCounts.push(taskCount);
            }

            // Labels and data for the chart
            var projectNameLabels = projectNames;
            var completedTaskValues = completedTasks;
            var taskCountValues = taskCounts;

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("ProjectProgressChart").getContext("2d");

            // Destroy existing chart instance if it exists to avoid duplication
            if (window.myChart) {
                window.myChart.destroy();
            }
            // Data for the chart
            var chartData = {
                labels: projectNameLabels,
                datasets: [
                    {
                        label: "Total Tasks",
                        backgroundColor: "rgba(67, 57, 242, 1)", // Blue
                        data: taskCountValues,
                    },
                    {
                        label: "Completed Tasks",
                        backgroundColor: "rgba(218, 215, 254, 1)", // Light Blue
                        data: completedTaskValues,
                    }
                ],
            };
            // Options for the chart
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
                    needle: false,
                    legend: {
                        display: false, // Hide the legend
                    },
                },
            };
            // Create the chart with the specified type, data, and options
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
// load profitable project chart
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
            // Extract the response data
            var responseData = data;

            // Initialize arrays to store project names and project margins
            var projectNames = [];
            var projectMargins = [];
            
            // Iterate through the response data to populate the arrays
            for (var i = 0; i < responseData.length; i++) {
                var projectName = responseData[i].project_name;
                projectNames.push(projectName);

                var projectMargin = responseData[i].project_profit;
                projectMargins.push(projectMargin);
            }

            // Data for the chart
            var chartData = {
                labels: projectNames,
                datasets: [
                    {
                        data: projectMargins,
                        backgroundColor: [
                            "#FF6384", // Red
                            "#36A2EB", // Blue
                            "#FFCE56", // Yellow
                            "#2ECC71", // Green
                            "#FF6384", // Red
                        ]
                    }
                ]
            };

            // Options for the chart
            var chartOptions = {
                responsive: true,
                cutoutPercentage: 50, // This creates a doughnut instead of a pie chart
                plugins: {
                    needle: false,
                },
            };

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("Project_chart_Profit").getContext('2d');

            // Create the doughnut chart using the Chart.js library
            var myDoughnutChart = new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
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
            // Extract the response data
            var responseData = data;

            // Initialize arrays to store project names and project margins
            var projectNames = [];
            var projectMargins = [];
            
            // Iterate through the response data to populate the arrays
            for (var i = 0; i < responseData.length; i++) {
                var projectName = responseData[i].project_name;
                projectNames.push(projectName);

                var projectMargin = responseData[i].project_profit;
                projectMargins.push(projectMargin);
            }

            // Data for the chart
            var chartData = {
                labels: projectNames,
                datasets: [
                    {
                        data: projectMargins,
                        backgroundColor: [
                            "#FF6384", // Red
                            "#36A2EB", // Blue
                            "#FFCE56", // Yellow
                            "#2ECC71", // Green
                            "#FF6384", // Red (repeated)
                        ]
                    },
                ]
            };

            // Options for the chart
            var chartOptions = {
                responsive: true,
                cutoutPercentage: 50, // This creates a doughnut instead of a pie chart
                plugins: {
                    needle: false,
                },
            };

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById("Project_chart_Profit_least").getContext('2d');

            // Create the doughnut chart using the Chart.js library
            var myDoughnutChart = new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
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
    var project_val = $("#project_name").val();
	$.ajax({
		url: url,
		method: "POST",
		dataType: "json",
		data: {
            'project_id': project_val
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
                    xAxes: [{
                            barThickness: 60,
                            maxBarThickness:30,
                            minBarLength: 2,
                            gridLines: {
                                offsetGridLines: true
                            },
                            beginAtZero: true,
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
                plugins: {
                    needle: false,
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
// Resource utilization table
function ResourceUtilizationTable(){
    var project_val = $("#project_name").val();
    var table_logged_hours_list = $('#resource_utilization_table').DataTable({
        responsive: true,
        deferRender: true,
        order: [[7, "asc"]],
        iDisplayLength: 7,
        destroy: true,
        destroy: true,
        searching: true, // Disable search
        paging: false, // Disable pagination
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        ajax: {
            url: "<?=$filter_resource_utilization?>",
            type: "POST",
            data: {
                'project_id': project_val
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
        },
        columnDefs: [
            { targets: [0, 1, 2, 3, 4,5,6 ,7], orderable: true, className: "text-left" },
            { targets: [7], orderable: false },
            { targets: [7], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        fixedHeader: false,
        sScrollX: "100%",
        //scrollY: '150px',
    }); 
}

// Load work vs capacity chart 
function WorkCapacityChart() {
    var url = "<?=$filter_work_vs_capacity?> ";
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
            // Extract the total working capacity and logged hours for the day from the response data
            var totalWorkingCapacity = data.total_working_capacity;
            var loggedHoursDay = data.logged_hours_day;
            
            // Initialize variables for background color and percentage difference
            var backgroundColor = ['#0063f5', '#cfcfcf'];
            var percentageDifference = 100;
            var difference = totalWorkingCapacity - loggedHoursDay;

            // Data for the chart
            var chartData = [loggedHoursDay , totalWorkingCapacity];

            // Get the context of the canvas element we want to select
            var ctx = document.getElementById('WorkCapacityChart').getContext('2d');

            // Create the doughnut chart using the Chart.js library
            var speedometerChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Work', 'Capacity'],
                    datasets: [{
                        data: chartData,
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
        },
        complete: function () {
            waitingDialog.hide();
        },
        error: function (xhr, status, error) {
            alert(xhr.responseText);
        },
    });
}

// Load work vs capacity table 
function WorkVsCapacityTable(){
    var table_logged_hours_list = $('#work_vs_capacity_table').DataTable({
        responsive: true,
        deferRender: true,
        order: [[4, "asc"]],
        iDisplayLength: 4,
        destroy: true,
        destroy: true,
        searching: true, // Disable search
        paging: false, // Disable pagination
        scrollY: '50vh', // Enable vertical scrolling and set height
        scrollCollapse: true,
        ajax: {
            url: "<?=$filter_work_vs_capacity?>",
            type: "POST",
            data: {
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
            { targets: [0, 1, 2, 3], orderable: true, className: "text-left" },
            { targets: [4], orderable: false },
            { targets: [4], visible: false }            
        ],
        dom: '<"datatable-scroll-wrap"t>',
        paging: false,
        fixedHeader: false,
        sScrollX: "100%",
        //scrollY: '150px',
    }); 
}
</script>