<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$calendar_data = array();
if (isset($output_data, $output_data["calendar_data"]) && !empty($output_data["calendar_data"])) {
	$calendar_data = json_encode($output_data["calendar_data"]);
}
?>
<link href="<?php echo base_url(); ?>assets/css/fullcalendar/fullcalendar.min.css" rel="stylesheet" />
<link href="<?php echo base_url(); ?>assets/css/fullcalendar/fullcalendar.print.css" rel="stylesheet" media="print"/>

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php
echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
?>
            </h3>

        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><?php
echo ($is_cnt_settings) ? ucwords($child["short_title"]) : NULL;
?></h2>
                <ul class="nav navbar-right panel_toolbox list-inline">
                    <li><label class="lbl_calender_holiday">Holiday</label></li>
                    <li><label class="lbl_leav_status_pending">Pending</label></li>
                    <li><label class="lbl_leav_status_approve">Approve</label></li>
                    <li><label class="lbl_leav_status_reject">Reject</label></li>
                    <li><label class="lbl_leav_status_cancel">Cancel</label></li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div id='calendar'></div>

            </div>
        </div>
    </div>
</div>


<!-- Custom Theme Scripts -->
<script src="<?php echo base_url(); ?>assets/js/fullcalendar/fullcalendar.min.js" rel="stylesheet" ></script>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>


<!-- for datatable code -->

<script type="text/javascript">


    $(document).ready(function () {
        /*
         $('#calendar').fullCalendar({
         // put your options and callbacks here
         });
         */
        // console.log(moment());
        $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,listDay,listWeek'
            },
            // customize the button names,
            // otherwise they'd all just say "list"
            views: {
                listDay: {buttonText: 'list day'},
                listWeek: {buttonText: 'list week'}
            },
            defaultView: 'month',
            defaultDate: moment(),
            navLinks: true, // can click day/week names to navigate views
            editable: false,
            eventLimit: true, // allow "more" link when too many events
            events: <?php echo $calendar_data; ?>,
        });
    });
</script>
<!-- /for datatable code -->