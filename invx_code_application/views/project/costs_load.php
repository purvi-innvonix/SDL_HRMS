<?php
$isIndex = FALSE;
$totalProjectLoggedHours = $totalProjectCost = $proBudget = 0;
$profitLossPercentage = $profitLossAmount = 0;
$profitLossLabel = $labelLineClass = "";
$start_date = $end_date = $costType = "";
$actualCost = intval(1);
$idealCost = intval(2);
$billableHours = intval(1);
$pieChartLabel = "Project Actual Cost";
if(isset($output_data) && !empty($output_data)){
    $isIndex = $output_data['isIndex'];
    $pro_id = $output_data['project_id'];
    $pieChartLabel = $output_data['labelInfo'];
    if(!$isIndex){
        $labelLineClass = "label-line-cust";
    }
    if(isset($output_data['project_data']) && !empty($output_data['project_data'])){
        $projectData = $output_data['project_data'];
        $proBudget = $projectData['project_budget'];
    }
    if(isset($output_data['projectCostData']) && !empty($output_data['projectCostData'])){
        $projectCostData = $output_data['projectCostData'];
        $totalProjectLoggedHours = $projectCostData['totalProjectLoggedHours'];
        $totalProjectCost = $projectCostData['totalProjectCost'];
    }

    if(isset($output_data['getPara']) && !empty($output_data['getPara'])){
        $getPara = $output_data['getPara'];
        $costType = $getPara['costType'];
        $startDate = (isset($getPara['startDate'])) ? $getPara['startDate'] : NULL;
        $endDate = (isset($getPara['endDate'])) ? $getPara['endDate'] : NULL;
        if($startDate && $endDate){
            $start_date = date("d-m-Y", strtotime($startDate));
            $end_date = date("d-m-Y", strtotime($endDate));
        }
    }

    if($totalProjectCost && $proBudget){
        //For Profit
        if($proBudget > $totalProjectCost){
            $proProfit = $proBudget-$totalProjectCost;
            $profitPercentage = ($proProfit*100)/$totalProjectCost;
            $proProfit = number_format($proProfit, 2);
            $profitPercentage = number_format($profitPercentage, 2);
            $profitLossAmount = $proProfit;
            $profitLossPercentage = $profitPercentage;
            $profitLossLabel = "Profit";
            $lblClass = "text-success";
        }else if($proBudget == $totalProjectCost){
            //for Equal to
            $profitLossPercentage = 0;
            $profitLossAmount = 0;
            $profitLossLabel = "No Loss/Profit";
        }else{
            //For Loss
            $proLoss = $totalProjectCost-$proBudget;
            $lossPercentage = ($proLoss*100)/$totalProjectCost;
            $proLoss = number_format($proLoss, 2);
            $lossPercentage = number_format($lossPercentage, 2);
            $profitLossAmount = $proLoss;
            $profitLossPercentage = $lossPercentage;
            $profitLossLabel = "Loss";
            $lblClass = "text-danger";
        }
    }
}

/*if($costType == $idealCost){
    $pieChartLabel = "Project Ideal Cost";
}*/

//if(isset($isIndex) && !empty($isIndex)){
    $chart_contain_class = "col-xs-12 col-md-12 cost-chart-contain";
    $chart_detail_class = "col-xs-3 col-md-3 cost-pie-details";
/*}else{
    $chart_contain_class = "col-xs-6 col-md-6 cost-chart-contain";
    $chart_detail_class = "col-xs-3 col-md-3 cost-pie-details";
}*/
?>
<div class="form-group col-xs-12 col-md-12">
    <div class="project_head" id="cost_range_div">
        <div class="pro_head_check">
            <label>Date Range:</label>
        </div>
        <div class="pro_fil_switch form-group has-feedback has-feedback-right" id="cost_range_field">
            <input type="text" class="form-control daterange-basic" name="cost_date_range" id="cost_date_range" placeholder="Date Range">
            <div class="form-control-feedback cr-frm-icon">
                <i class="icon-calendar text-muted"></i>
            </div>
        </div>
    </div>
    <?php
     if(!$isIndex){ ?>
    <div class="project_head"  id="cost_range_div">
        <div class="pro_head_check">
            <label>Cost Type:</label>
        </div>
        <div class="pro_fil_switch cost-type-filter-div form-group has-feedback has-feedback-right">
            <select class="select2_group select form-control has-required" id="cost-type-filter" name="cost-type-filter" data-placeholder="Cost Type">
               <option value='' disabled='disabled'>Cost Type</option>
                <option value="<?= $actualCost; ?>" <?php echo (($costType==$actualCost)?"selected":"") ?>>Actual Cost </option>
                <option value="<?= $idealCost; ?>" <?php echo (($costType==$idealCost)?"selected":"") ?>>Ideal Cost</option> 
            </select>
        </div>
    </div>
    <!-- <div class="project_head"  id="cost_range_div">
        <div class="pro_head_check">
            <label>Hour Type:</label>
        </div>
        <div class="pro_fil_switch cost-type-filter-div form-group has-feedback has-feedback-right">
            <select class="select2_group select form-control has-required" id="cost-hours-filter" name="cost-type-filter" data-placeholder="Cost Type">
               <option value='' disabled='disabled'>Hour Type</option>
                <option value="<?= $billableHours; ?>" <?php echo (($costType==$billableHours)?"selected":"") ?>>Billable</option>
            </select>
        </div>
    </div> -->
<?php } ?>
</div>
<div class="form-group col-xs-12 col-md-12">
    <div class="<?= $chart_contain_class; ?>">
        <div class="col-md-8 col-sm-8 col-xs-8">
            <label class="costing-chart-label text-success"><?= $pieChartLabel; ?></label>
            <div class="chart-container text-center">
                <div class="display-inline-block" id="c3-pie-chart"></div>
            </div>
        </div>
        <div class="<?= $chart_detail_class; ?>">
            <label class="text-bold label-line-cust"><strong>Costing</strong></label><br/>
            <label class="blue-cls text-bold cost-font"><?= number_format($totalProjectCost,2); ?></label><br/>
            <label class="text-bold label-line-cust"><strong>Budget</strong></label><br/>
            <label class="blue-cls text-bold cost-font"><?= number_format($proBudget,2);; ?></label><br/>
            <label class="text-bold label-line-cust"><strong>Profit / Loss</strong></label><br/>
            <label class="<?= $labelLineClass; ?>"><span class="text-bold cost-font <?= $lblClass; ?>"><?= $profitLossAmount; ?> </span> <?= $profitLossLabel; ?></label><br/>
            <label class="<?= $labelLineClass; ?>"><span class="text-bold cost-font <?= $lblClass; ?>"> ( <?= $profitLossPercentage; ?> % </span> <?= $profitLossLabel; ?> )</label>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/visualization/d3/d3.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/visualization/c3/c3.min.js'; ?>"></script>
<script type="text/javascript">
   //var storeSingleUserArray = [];
   let mainArrayData = [];
   var subArrayData = [];
   var pro_id = "<?= $pro_id; ?>";
   var projectCostData = <?php echo json_encode($projectCostData); ?>;
   //var holidays = JSON.parse('<?php echo json_encode($holidays); ?>');
   var start_date = "<?= $start_date; ?>";
   var end_date = "<?= $end_date; ?>";
   var costType = "<?= $costType; ?>";
   var actualCost = "<?= $actualCost; ?>";
   var idealCost = "<?= $idealCost; ?>";
    if(projectCostData){
        $.each( projectCostData, function( key, value ) {
            if($.isNumeric( key )){
                subArrayData = [];
                subArrayData = [`${value.uaccUserName} ${value.totalUserCost}`, value.userIndividualPercentage];
                mainArrayData.push(subArrayData);
            }
        });
    }else{
        $(".costing-chart-label").text("No data found in chart");
        show_stack('success','No data found');
        setTimeout(function() {
            $('.alert-styled-left').fadeOut('slow');
        }, 2000);
    }

    // Generate chart
    var pie_chart = c3.generate({
        bindto: '#c3-pie-chart',
        size: { width: 200 },
        color: {
            pattern: ['#3F51B5', '#FF9800', '#4CAF50', '#00BCD4', '#F44336']
            //pattern: ['#1f77b4', '#aec7e8', '#ff7f0e', '#ffbb78', '#2ca02c', '#98df8a', '#d62728', '#ff9896', '#9467bd', '#c5b0d5', '#8c564b', '#c49c94', '#e377c2', '#f7b6d2', '#7f7f7f', '#c7c7c7', '#bcbd22', '#dbdb8d', '#17becf', '#9edae5']
        },
        data: {
            /*columns: [
                ['Chandani Jha  400', 40],
                ['Kaushik Solanki  600', 60],
            ],*/
            columns: mainArrayData,
            type : 'pie',
            empty: { label: { text: "No Data Available" }   },
        }
    });
    //starting Date Range filter
    $(document).on('focus',"#cost_date_range", function(){
        $('.monthselect').addClass("form-control");
        $(this).daterangepicker({
            showDropdowns: true,
            drops: 'left',
            opens: 'center',
            applyClass: 'bg-slate-600',
            cancelClass: 'btn-default',
            locale: {
                format: 'DD-MM-YYYY',
                cancelLabel: 'Clear'
            },
        });
        $('.monthselect').addClass("form-control");

        //on click on cancel button
        $(this).on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
            $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
            $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
            loadData();
        });

        //on click on apply button
        $(this).on('apply.daterangepicker', function (ev, picker) {
            loadData();
        });
    });
    //month and year dropdown list add class
    $('body').on('click', '#cost_date_range', function() {
        $(".monthselect").addClass("form-control");
        $(".yearselect").addClass("form-control");
    });
    //On close cost modal
    $(document).on('hidden.bs.modal', '#cost_modal', function (e) {
      $("#body").removeClass("modal-open-custom");
      $("#body").css("padding-right", "0px");
      $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
      $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
    });

    $( document ).ready(function() {
        if(start_date && end_date){
            $("#cost_date_range").val(start_date+" - "+end_date);
        }
    });

    $("#cost-type-filter, #cost-hours-filter").select2({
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

    $("#cost-type-filter").bind("change", function(){
        loadData();
    });

    function loadData(){
        startDate = null;
        endDate = null;
        var url = load_actual_costs;
        var costType = $("#cost-type-filter").val();
        var costDateRange = $('#cost_date_range').val();
        if(costType == idealCost){
            url = load_ideal_costs;
        }
        if(costDateRange){
            var result = costDateRange.split(' - ');
            startDate = result[0];
            endDate =  result[1];
        }
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id, 'costType': costType, 'startDate' : startDate, 'endDate': endDate};
        $("#costs-tab-content").load(url, {'pro_para':pro_para}, function(data, status, jqXGR) {
            waitingDialog.hide();
        });
    }
</script>