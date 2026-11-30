<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$leave_status = '';
$user_account = '';
$leave_of_type = '';
$get_list = $get_my_leave_list = array();
$from_date = $to_date = '';
$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$user_list = get_user_active_short_list();
$list_leave = $this->config->item("app_settings_7");
$leave_type_array = $this->config->item("app_settings_14");
//unset($leave_type_array[3]);
$list = $this->config->item("app_settings_14");
$leave_day_type = $this->config->item("app_settings_6");
$leave_status_array = $this->config->item("app_settings_7");

if (isset($output_data, $output_data["get_list_filtered"]) && !empty($output_data["get_list_filtered"]) && count($output_data["get_list_filtered"]) > 0) {
	// foreach ($output_data["get_list_filtered"] as $key => $value) {
	// 	$get_list[] = $value;
	// }
	$get_list = $output_data["get_list_filtered"];
}
// echo "<pre>";
// print_r($get_list);

$user_account = $output_data["user_account"];
$leave_status = $output_data["leave_status"];
$leave_of_type = $output_data["leave_type"];
$from_date = $output_data["from_date"];
$to_date = $output_data["to_date"];

$filter_link = $cnt["url"] . "filter_data/";
?>


<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : ucwords($cnt["full_title"])); ?>
            </span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>


<!-- Modal -->
<div class="modal fade" id="myModal" class="my-leave-modal" role="dialog">
    <div class="modal-dialog modal-sm">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title" style="text-transform: capitalize;">Leave application of <span id="modal_from"></span></h4>
            </div>
            <hr style="margin-bottom: 0;">
            <div class="alert alert-warning alert-styled-left alert-arrow-left alert-bordered" id="modal_warning_div" style="display:none;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span><span class="sr-only">Close</span></button>
                <span class="text-semibold">Warning!</span> User applied Sick Leave before the holiday/weekend and Paid Leave after it.
            </div>
            <div class="modal-body">
                <div class="content">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12">
                            <div class="content-group">
                                <div class="panel panel-body no-border-top no-border-radius-top">

                                    <div class="form-group">
                                        <label class="text-semibold">Leave Type:</label>
                                        <span class="pull-right-sm" id="modal_type"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">Leave Day:</label>
                                        <span class="pull-right-sm" id="modal_day"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">Applied By:</label>
                                        <span class="pull-right-sm" id="modal_applied_by"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">Apply Date & Time:</label>
                                        <span class="pull-right-sm" id="modal_apply_date"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">User IP Address:</label>
                                        <span class="pull-right-sm" id="modal_ip_address"></span>
                                    </div>

                                    <div class="form-group present-date" style="display: none;">
                                        <label class="text-semibold">Present Date:</label>
                                        <span class="pull-right-sm" id="modal_present"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">Start Date:</label>
                                        <span class="pull-right-sm" id="modal_start"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">End Date:</label>
                                        <span class="pull-right-sm" id="modal_end"></span>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-semibold">Status:</label>
                                        <span class="pull-right-sm" id="modal_status"></span>
                                    </div>

                                    <div class="form-group approved-info" style="display: none;">
                                        <label class="text-semibold">Approved By:</label>
                                        <span class="pull-right-sm" id="modal_approved_by"></span>
                                    </div>

                                    <div class="form-group approved-info" style="display: none;">
                                        <label class="text-semibold">Approved Date & Time:</label>
                                        <span class="pull-right-sm" id="modal_approved_date"></span>
                                    </div>

                                    <div class="form-group rejected-info" style="display: none;">
                                        <label class="text-semibold">Rejected By:</label>
                                        <span class="pull-right-sm" id="modal_rejected_by"></span>
                                    </div>

                                    <div class="form-group rejected-info" style="display: none;">
                                        <label class="text-semibold">Rejected Date & Time:</label>
                                        <span class="pull-right-sm" id="modal_rejected_date"></span>
                                    </div>

                                    <div class="form-group no-margin-bottom">
                                        <label class="text-semibold">Reason:</label>
                                        <span class="pull-right-sm" id="modal_reason"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="panel-body">
    <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
    <div class="salary_generate_div">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
            <?php
if (is_admin_modrater() || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
	?>
                <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 form-group">
                    <label class="control-label" for="user_account">User Account:</label>
                    <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                        <option value='' selected='selected'>All</option>
                        <?php
if (isset($user_list) && !empty($user_list)) {
		foreach ($user_list as $user) {
			echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
		}
	}?>
                    </select>
                </div>
                <?php }?>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                    <label class="control-label" for="req_view_month">From:</label>
                    <input type="text" class="form-control has-required" id="from_date" name="from_date" value="<?php echo $from_date; ?>" placeholder="DD-MM-YYYY" required autocomplete="off">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                    <label class="control-label" for="req_view_month">To:</label>
                    <input type="text" class="form-control has-required" id="to_date" name="to_date" value="<?php echo $to_date; ?>" value="" placeholder="DD-MM-YYYY" required autocomplete="off">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                <label class="control-label" for="status">Status:</label>
                    <select class="select2_group select form-control has-required" name="leave_status" id="leave_status" data-placeholder="All">
                    <option selected value="">All</option>
                    <?php
foreach ($list_leave as $key => $value) {
	echo "<option " . ((isset($leave_status) && intval($leave_status) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
}
?>
                </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                <label class="control-label" for="status">Type Of Leave:</label>
                    <select class="select2_group select form-control has-required" name="leave_type"  id="leave_type" data-placeholder="All">
                    <option  selected value="">All</option>
                    <?php
foreach ($leave_type_array as $key => $value) {
	echo "<option " . ((isset($leave_of_type) && intval($leave_of_type) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
}
?>
                </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                    <label class="control-label">&nbsp;</label>
                    <div class="clearfix"></div>
                    <label class="btn btn-primary" id="apply_filter">View</label>
                </div>
            </div>
        </div>
    </div>
    </form>
     <div class="clearfix"></div>
</div>
<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list_test" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>From</th>
                <th>Leave Type</th>
                <th>Leave Day</th>
                <th>No of day's</th>
                <th>Apply Date</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Approved / Rejected By</th>
                <th>Reason</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var user_account= '';
    var from_date= '';
    var to_date= '';
    var leave_type= '';
    var leave_status= '';

    $(document).ready(function () {

        load_datatable();

        $("#from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
        });
        $("#to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
        });

        $(document).on('click', '#apply_filter', function(){
            load_datatable();
        });

        $(document).on('click', '.mymodal', function(){

            var status = $(this).attr("data-status");
            $("#modal_status").empty();
            $("#myModal .present-date").hide();
            if($(this).attr("data-leaveprtype") == 5){
                $("#myModal .present-date").show();
            }

            $("#modal_from").text($(this).attr("data-name"));
            $("#modal_type").text($(this).attr("data-leavetype"));
            $("#modal_day").text($(this).attr("data-leaveday"));
            $("#modal_applied_by").text($(this).attr("data-appliedby") || '-');
            $("#modal_apply_date").text($(this).attr("data-applydate") || '-');
            $("#modal_ip_address").text($(this).attr("data-ip") || '-');
            $("#modal_present").text($(this).attr("data-present"));
            $("#modal_start").text($(this).attr("data-start"));
            $("#modal_end").text($(this).attr("data-end"));
            $("#modal_status").append(status);
            $("#modal_approved_by").text($(this).attr("data-approvedby") || '-');
            $("#modal_approved_date").text($(this).attr("data-approved") || '-');
            $("#modal_rejected_by").text($(this).attr("data-rejectedby") || '-');
            $("#modal_rejected_date").text($(this).attr("data-rejected") || '-');
            $("#modal_reason").text($(this).attr("data-reason").replace("`","'"));

            $("#myModal .approved-info").hide();
            $("#myModal .rejected-info").hide();
            var leave_status = $(this).attr("data-leavstatus");
            if(leave_status == '2'){
                $("#myModal .approved-info").show();
            } else if(leave_status == '3'){
                $("#myModal .rejected-info").show();
            }

            if($(this).attr("data-warning") == '1'){
                $("#modal_warning_div").show();
            } else {
                $("#modal_warning_div").hide();
            }
        });


    });

    function load_datatable(){

        user_account = $('#user_account').val();
        from_date = $('#from_date').val();
        to_date = $('#to_date').val();
        leave_type = $('#leave_type').val();
        leave_status = $('#leave_status').val();
        // console.log(leave_status);

        var all_user_list_test = $('#all_user_list_test').DataTable({
            responsive:true,
            "processing": true,
            "serverSide": true,
            "order": [[5, "desc"]],
            "destroy":true,
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data":
                    {"user_account":user_account,
                    "from_date":from_date,
                    "to_date":to_date,
                    "leave_status":leave_status,
                    "leave_type":leave_type
                },

            },
            "columnDefs": [{"targets": [ 7 ],"orderable": false,className: "text-center"},
                            {"targets": [ 2 ],"orderable": false,"visible":false},
                            {"targets": [ 8,9,10 ],"orderable": false}
                            ],

        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

    }
</script>
<!-- /for datatable code -->