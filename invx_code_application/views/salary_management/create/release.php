<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
	$release_url = $cnt["url"] . "release";
}

$req_view_month = $output_data['req_view_month'];
$req_view_year = $output_data['req_view_year'];
$user_account = $output_data['user_account'];

$user_list = get_user_active_short_list();

?>


<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="panel-body padding-tb-10">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="salary_generate_div">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                    <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
	?>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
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
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="req_view_month">Month:</label>
                            <input type="text" class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM" autocomplete="off">
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="req_view_month">Year:</label>
                            <input type="text" class="form-control has-required" id="req_view_year" name="req_view_year" value="<?php echo $req_view_year; ?>" placeholder="YYYY" autocomplete="off">
                        </div>

                        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <div class="clearfix"></div>
</div>

<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Amount</th>
                            <th>id</th>
                            <th class="text-center" width="6%">Action</th>
                        </tr>
                    </thead>
                     <tbody>
                    <?php
if (isset($output_data, $output_data["salary_data"]) && !empty($output_data["salary_data"]) && count($output_data["salary_data"]) > 0) {

	foreach ($output_data["salary_data"] as $key => $value) {
		$view_link_td = '<input type="checkbox" class="styled" checked="checked">';
		//$send_email_link = $cnt["url"] . "send/" . $value["id"];
		//$send_email_td = "<li><a title='Send' data-popup='tooltip' class='' href='" . $send_email_link . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";
		$release_td = "<a title='Release' data-popup='tooltip' class='release_salary' data-id='" . $value["id"] . "'><i class='icon-unlocked2 theme-color font-lg'></i></a>";

		echo '<tr data-id="' . $value["id"] . '">';
		echo "<td>" . $value["salm_employee_name"] . "</td>";
		echo "<td>" . $value["salm_month_id"] . "</td>";
		echo "<td>" . $value["salm_year_id"] . "</td>";
		echo "<td>" . $value["salm_net_amount"] . "</td>";
		echo "<td>" . $value["id"] . "</td>";
		echo "<td class='text-center' width='6%'>" . $release_td . "</td>";
		echo '</tr>';
	}
}
?>
                    </tbody>
                </table>
</div>
<div class="ln_solid"></div>
<div class="static-footer-btn sticky">
       <button type="submit" id="button" class="btn btn-success" name="basic_detail">Release</button>
</div>

<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var release_url = "<?php echo $release_url; ?>";

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[0, "desc"]],
            'iDisplayLength': 100,
            columnDefs: [{orderable: false,visible:false ,targets: [4]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
        // $('#button').click( function () {
        //     var data_rows = all_user_list.rows('.selected').data();
        //     $.each(data, function(index, value){
        //         console.log( value[4] );
        //     })
        //     all_user_list.rows('.selected').remove().draw();
        // } );

        $('#all_user_list tbody').on( 'click', 'tr', function () {
            $(this).toggleClass('selected');
        } );

        $('#all_user_list tbody').on( 'click', 'a.release_salary', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var $link = $(this);
            var id = $link.data('id');
            var $row = $link.closest('tr');
            swal({
            title: "Are you sure you want to release this salary?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#EF5350",
            confirmButtonText: "Yes, release it!",
            cancelButtonText: "No, cancel pls!",
            closeOnConfirm: false
            }, function(){
                $.ajax({
                    url: release_url,
                    type: "POST",
                    data: {
                       dataids : [id]
                    },
                    beforeSend: function () {
                        waitingDialog.show('Loading please wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success){
                                all_user_list.row($row).remove().draw(false);
                                swal({
                                title: returnData.msg_string,
                                confirmButtonColor: "#66BB6A",
                                type: "success",
                                });
                            }else{
                                swal({
                                title: returnData.msg_string,
                                confirmButtonColor: "#F44336",
                                type: "error",
                                });
                            }
                        }
                        else{
                            swal({
                                title: "Please try again ! Server encounter an error while releasing salary",
                                confirmButtonColor: "#F44336",
                                type: "error",
                                });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        waitingDialog.hide();
                        show_stack('error','Server encounter an error while releasing salary');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            });
        });

        $("#req_view_month").datetimepicker({
            format: 'MM',
            useCurrent: false
        });
        $("#req_view_year").datetimepicker({
            format: 'YYYY',
            useCurrent: false
        });

        $("#button").on("click", function () {
            var datarow = [];
            var data = all_user_list.rows('.selected').data();
            $.each(data, function(index, value){
                datarow.push(value[4]);
            })
            if (data === 'undefined' || data.length == 0) {
                swal({
                    title: "Please select any row for release!",
                    confirmButtonColor: "#F44336",
                    type: "error",
                    });
            }else{
                swal({
                title: "Are you sure you want to release?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, release it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false
            }, function(){
                $.ajax({
                    url: release_url,
                    type: "POST",
                    data: {
                       dataids : datarow
                    },
                    beforeSend: function () {
                        waitingDialog.show('Loading please wait...');
                    },
                    success: function (returnData) {
                        //console.log(returnData);
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success){
                                all_user_list.rows('.selected').remove().draw();
                                swal({
                                title: returnData.msg_string,
                                confirmButtonColor: "#66BB6A",
                                type: "success",
                                });
                            }else{
                                swal({
                                title: returnData.msg_string,
                                confirmButtonColor: "#F44336",
                                type: "error",
                                });
                            }
                        }
                        else{
                            swal({
                                title: "Please try again ! Server encounter an error while releasing salary",
                                confirmButtonColor: "#F44336",
                                type: "error",
                                });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        waitingDialog.hide();
                        show_stack('error','Server encounter an error while releasing salary');
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            });
            }

        });


    });
</script>
<!-- /for datatable code -->