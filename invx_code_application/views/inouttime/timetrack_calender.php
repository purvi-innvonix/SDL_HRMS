<?php
$attd_data = array();
$req_view_from_date = $req_view_to_date = $user_account = $department = null;
$is_admin = $this->auth->is_admin();
$current_uacc_id = $this->auth->get_user_id();

$req_view_from_date = $output_data['req_view_from_date'];
$req_view_to_date = $output_data['req_view_to_date'];
$user_account = $output_data['user_account'];
$department = $output_data['department'];

$in_out_total_avgd = "00:00:00";
$present_day = 0;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

$month = explode("-", $output_data['month_year']);
$end = cal_days_in_month(CAL_GREGORIAN, $month[0], $month[1]);
$misspunch_link = $cnt["url"] . "timetrack_calender/";
$req_view_month = $output_data['month_year'];
$holiday = 0;
$diff_holidays_data = 0;
$total_count_holidays_data = 0;
$weekend = get_weekend_days($output_data['month_year']);
 
if (isset($output_data['holidays']) && !empty($output_data['holidays'])) {
    $holidays = [];
    foreach ($output_data['holidays'] as $hk => $hv) {
        $holidays[] = $hv['hldm_date'];
    }
    $diff_holidays_data = array_diff($holidays,$weekend);
    $total_count_holidays_data = count($diff_holidays_data);
}
/* if (isset($output_data['holidays']) && !empty($output_data['holidays'])) {
	$holiday = count($output_data['holidays']);
} */
//$calc_working_days = floatval(cal_days_in_month(CAL_GREGORIAN, $month[0], $month[1]) - count($output_data['weekend']) - $holiday);

/* $working_days = count(get_working_days($output_data['month_year']));
$calc_working_days = $working_days - $holiday;echo $calc_working_days; */

/**this code display all saturday off. All saturday count as a holiday */
$working_days = count(get_working_days_timeTrack($output_data['month_year']));
$calc_working_days = floatval(floatval($working_days) - floatval($total_count_holidays_data));
//for check last saturday date in holiday table or not
$last_saturday = 1;
/* $last_sat_holiday_table = get_last_saturday_date($output_data['month_year']);
if($last_sat_holiday_table){
    $last_saturday = 0;
} */

/**End code */
?>
<style>
.page-header-default.time-calendar{
    margin-left: 10px;
    margin-right: 10px;
}    
.timetrack_data,.timetrack .inner1,.timetrack .inner2 {
    max-width: 100%;
    overflow-x: auto!important;
    margin-left: 225px;
    border-right: 1px solid #eee;
}
.timetrack table{
    min-width: 100%;
    white-space: nowrap;
}
.timetrack_calender_filters {
    padding-bottom: 10px;
}
.timetrack table td, .timetrack table th {
    border: 1px solid transparent;
    padding: 7px 10px;
    min-width: 70px;
}
.timetrack table td{height: 50px;}
.timetrack table th{text-align: center;border-bottom: 1px solid #eee;}
.absent{
    background-color: #ffdf98;
}
.not-available{
    background-color: #bbddea;
}
.holiday{
    background-color: #ffa0f2;
}
.present{
    background-color: #dff9dd;
}
.weekend{
    background-color: #adffe8;
}
.miss-punch{
    background-color: #dfdfdf;
}
.full-leave{
    background-color: #ff7f84;
}
.less-hour{
    background-color: #2ee3ff;
}
.half-leave{
    background-color: #d1cf00;
}
.timetrack{
    position: relative;
    border: 1px solid #eee;
}
.timetrack table td.col2, .timetrack table th.col2 {
    position: absolute;
    left: 0px;
    width: 225px;
    border-right: 1px solid #eee;
}
.timetrack table td.col2 span {
    padding: 0 5px;
}
.color-panel{
    list-style: none;
    padding: 0;
    width: 100%;
    float: left;
    margin: 0;
}
.color-panel li{
    width: auto;
    float: left;
    padding: 5px;
}
.color-panel li h6{
    font-size: 13px;
}
.time-calendar .page-title{
    display: flex;
    align-items: center;
}
.total-present-days{
    font-size: 13px;
    color: #999999;
}
.timetrack .inner1 .extra-scroll{height: 0.5px;}

@media (min-width: 768px){
    .page-header-default:not(.fixed) .timetrack {
        margin: 0 -10px;border-bottom: 0;
    }
    .page-header-default.fixed {
        margin-bottom: 0;
        position: fixed;
        top: 0;
        display: block;
        width: calc(100% - 220px);
        z-index: 1;
        background: #fff;
        margin-left: 0px;
        /*margin-left: -10px;*/
    }
    body.sidebar-xs .page-header-default.fixed{width: calc(100% - 56px);}
}

@media (max-width: 768px){
    .time-calendar .page-title {
        display: block;
        align-items: center;
        width: 100%;
        float: left;
    }
    .timetrack_calender_filters div[class*=col-xs-] {
        padding-bottom: 10px;
        text-align: left;
    }
    .time-calendar.x_content{
        display: block;
        width: 100%;
        float: left;
    }
}
</style>
<div class="page-header page-header-default time-calendar">
    <div class="page-header-content">
        <div class="page-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h3>
                    <span class="text-semibold"><?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span><br>
                    <div class='total-present-days'>Total working days in month: <?php echo $calc_working_days." + ".$last_saturday; ?></div>
                </h3>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <form action="<?php echo current_full_url(); ?>" class="form-horizontal timetrack_calender_filters" id="view_form" method="get" accept-charset="utf-8">
                    <div class="salary_generate_div">
                        <div class="row">
                            <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="req_view_month">Month:</label>
                            <div class="col-lg-4 col-md-5 col-sm-5 col-xs-12">
                                <input class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required="" autocomplete="off" type="text">
                            </div>
                            <div class="col-lg-4 col-md-3 col-sm-4 col-xs-12">
                                <button type="submit" class="btn btn-primary">View</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <ul class="color-panel">
                    <!-- <li><h6 class="text-semibold no-margin"><span class="present">&nbsp;&nbsp;</span> Present</h6></li> -->
                    <li><h6 class="text-semibold no-margin"><span class="full-leave">&nbsp;&nbsp;&nbsp;</span> FD Leave</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="half-leave">&nbsp;&nbsp;&nbsp;</span> HD Leave</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="less-hour">&nbsp;&nbsp;&nbsp;</span> Less Hour</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="miss-punch">&nbsp;&nbsp;&nbsp;</span> Miss Punch</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="absent">&nbsp;&nbsp;&nbsp;</span> Absent</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="holiday">&nbsp;&nbsp;&nbsp;</span> Holiday</h6></li>
                    <li><h6 class="text-semibold no-margin"><span class="weekend">&nbsp;&nbsp;&nbsp;</span> Weekend</h6></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="timetrack">
        <div class="inner2">
            <table id="timetrack_table_header">
                <tr>
                    <th class="col2">Name</th>
                    <?php for ($i = 1; $i <= $end; $i++) {echo '<th> ' . $i . '.' . date('D',strtotime($i.'-'.$req_view_month)). '</th>';}?>
                </tr>
            </table>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="time-calendar row x_content">
    <div class="accordion title" role="tablist" aria-multiselectable="true">
        <div class="timetrack">

<!--             <div class="inner1">
                <div class="extra-scroll"></div>
            </div> -->
            <div class="timetrack_data inner">
                <table id="timetrack_table">
                    <!-- <tr>
                        <th class="col2">Name</th>
                        <?php for ($i = 1; $i <= $end; $i++) {echo '<th> ' . $i . '</th>';}?>
                    </tr> -->
    <?php
$no = 0;
$j = 1;
if (isset($output_data['user_timetracks_data']) && !empty($output_data['user_timetracks_data'])) {
	foreach ($output_data['user_timetracks_data'] as $users) {
		echo '<tr>';
		//<td class="text-center col1">' . $j++ . '</td>';
		//foreach ($users as $user) {
		$total_hours = 0;
		list($hour, $minute, $second) = explode(':', $users['monthly']['average_hours']);
		$hour = $hour * $users['monthly']['present_day'];
		$total_hours += $hour;
        $total_hours += floor(($minute / 60) * $users['monthly']['present_day']);
        
        /**Add code for seconds display in time track */
        $average = $users['monthly']['total_seconds'] / $users['monthly']['present_day'];
        $finalHours =  total_hours_count_with_seconds($users['monthly']['total_seconds']);
        $avg_hours =  total_hours_count_with_seconds($average);
        /**end code */    

        echo '<td class="col2">' . ucwords($users["user_name"]) . '<div><span>PD: ' . $users['monthly']['present_day'] . '</span><span>Avg: ' . $avg_hours . '</span><span>Hrs: ' . $finalHours . '</span></div></td>';
        //echo '<td class="col2">' . ucwords($users["user_name"]) . '<div><span>PD: ' . $users['monthly']['present_day'] . '</span><span>Avg: ' . substr($users['monthly']['average_hours'], 0, 5) . '</span><span>Hrs: ' . $total_hours . '</span></div></td>';
		foreach ($users['date'] as $dailyData) {

			if ($dailyData["type"] == "MP") {
				echo '<td class="text-center miss-punch">00:00</td>';
			} elseif ($dailyData["type"] == "HD") {
				echo '<td class="text-center holiday">' . substr($dailyData["in_out"], 0, 5) . '</td>';
			} elseif ($dailyData["type"] == "WD") {
				echo '<td class="text-center weekend">' . substr($dailyData["in_out"], 0, 5) . '</td>';
			} elseif ($dailyData["type"] == "AB") {
				echo '<td class="text-center absent">00:00</td>';
			} elseif ($dailyData["type"] == "LS") {
				echo '<td class="text-center less-hour">' . substr($dailyData["in_out"], 0, 5) . '</td>';
			} elseif ($dailyData["type"] == "HL") {
				echo '<td class="text-center half-leave">' . substr($dailyData["in_out"], 0, 5) . ' <sub><b>HD</b></sub></td>';
			} elseif ($dailyData["type"] == "HLLS") {
				echo '<td class="text-center less-hour">' . substr($dailyData["in_out"], 0, 5) . ' <sub><b>HD</b></sub></td>';
			} elseif ($dailyData["type"] == "FL") {
				echo '<td class="text-center full-leave">00:00</td>';
			}elseif ($dailyData["type"] == "FLLS") {
				echo '<td class="text-center full-leave">' . substr($dailyData["in_out"], 0, 5) . '</td>';
			} elseif ($dailyData["type"] == "PS") {
				echo '<td class="text-center">' . substr($dailyData["in_out"], 0, 5) . '</td>';
			}

		}
		//}
		echo '</tr>';
	}
	?>
                </table>
            </div>
<?php
}
?>
        </div>
    </div>
</div>

<style>
#hourly-pagination .paginate_button {display:inline-block;padding:6px 12px;margin:0 2px;text-decoration:none;color:#333;background:#f5f5f5;border:1px solid #ddd;border-radius:4px;min-width:30px;text-align:center;font-size:13px}
#hourly-pagination .paginate_button.current {background:#2196F3!important;color:#fff!important;border-color:#2196F3!important}
#hourly-pagination .paginate_button.disabled {color:#ccc;border-color:#ccc;background:#f5f5f5;cursor:not-allowed}
#hourly-pagination .paginate_button:hover:not(.disabled):not(.current) {background:#e0e0e0;border-color:#999}
#hourly-pagination .ellipsis {display:inline-block;padding:6px 8px;margin:0 2px;color:#666}
#hourly-info {font-size:13px;color:#666;margin-top:10px;float:left}
#hourly-pagination {float:right;margin-top:10px}
</style>

<div class="dataTables_paginate paging_full_numbers" id="hourly-pagination" style="float: right; margin-top: 10px;">
    <a href="?<?= http_build_query(array_merge($_GET, ['offset' => $pagination_offset - $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button previous <?php echo $pagination_offset > 0 ? '' : 'disabled'; ?>">Prev</a>
    
    <?php
    $total_records = isset($output_data['total_users']) ? (int)$output_data['total_users'] : 0;
    $pagination_limit = isset($output_data['pagination_limit']) ? (int)$output_data['pagination_limit'] : 20;
    $pagination_offset = isset($output_data['pagination_offset']) ? (int)$output_data['pagination_offset'] : 0;
    $total_pages = ceil($total_records / $pagination_limit);
    $current_page = floor($pagination_offset / $pagination_limit) + 1;
    
    $range = 2;
    $start = max(1, $current_page - $range);
    $end = min($total_pages, $current_page + $range);
    
    if ($start > 1) {
        echo '<a href="?'.http_build_query(array_merge($_GET, ['offset' => 0, 'limit' => $pagination_limit])).'" class="paginate_button">1</a>';
        if ($start > 2) echo '<span class="ellipsis">...</span>';
    }
    
    for ($i = $start; $i <= $end; $i++):
        $active = ($i == $current_page) ? 'current' : '';
    ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['offset' => ($i - 1) * $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button <?php echo $active; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
    
    <?php if ($end < $total_pages) {
        if ($end < $total_pages - 1) echo '<span class="ellipsis">...</span>';
        echo '<a href="?'.http_build_query(array_merge($_GET, ['offset' => ($total_pages - 1) * $pagination_limit, 'limit' => $pagination_limit])).'" class="paginate_button">'.$total_pages.'</a>';
    }
    ?>
    
    <a href="?<?= http_build_query(array_merge($_GET, ['offset' => $pagination_offset + $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button next <?php echo ($pagination_offset + $pagination_limit >= $total_records) ? 'disabled' : ''; ?>">Next</a>
</div>

<div class="dataTables_info" id="hourly-info" style="float: left; margin-top: 10px; color: #666;">
    Showing <?php echo min(($pagination_offset + 1), $total_records); ?> to <?php echo min(($pagination_offset + $pagination_limit), $total_records); ?> of <?php echo $total_records; ?> entries
</div>

<script type="text/javascript">
    $(document).ready(function(){
        // console.log($('#timetrack_table').width())
        $(".extra-scroll").css('width',$('#timetrack_table').width()+53);
        $("#timetrack_table_header").css('width',$('#timetrack_table').width()+53);
        setTimeout(function(){
            $(".extra-scroll").css('width',$('#timetrack_table').width());
            $("#timetrack_table_header").css('width',$('#timetrack_table').width());
        }, 10);

        // $(".inner1").scroll(function(){
        //     $(".inner").scrollLeft($(".inner1").scrollLeft());
        // });
        // $(".inner").scroll(function(){
        //     $(".inner1").scrollLeft($(".inner").scrollLeft());
        //     $("#timetrack_table_header").scrollLeft($(".inner").scrollLeft());
        // });
        $(".inner,.inner2").scroll(function(){
            $(".inner2,.inner")
                .scrollLeft($(this).scrollLeft());
        });

        $("#req_view_month").datetimepicker({
            format: 'MM-YYYY',
            defaultDate: new Date(),
            useCurrent: false
        });

        $(window).scroll(function() {
            var scroll = $(window).scrollTop();
            // console.log($(window).height());
            // console.log(scroll);
            if (scroll >= 60) {
                $(".page-header-default").addClass("fixed");
            } else {
                $(".page-header-default").removeClass("fixed");
            }
        });
    });
</script>