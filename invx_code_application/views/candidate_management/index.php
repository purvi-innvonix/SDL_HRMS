<?php
$post_link = base_url() . "candidate/post/";
$put_link = base_url() . "candidate/put/";
$delete_link = base_url() . "candidate/delete/";

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = $cnt_child["cnt_1_2"];
	$is_cnt_settings = TRUE;
}
?>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">

                </div>
                <p>Are you sure you want to remove candidate?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php echo ($is_cnt_settings) ? ucwords($child["full_title"]) : NULL; ?>
            </h3>

        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><?php
echo ($is_cnt_settings) ? ucwords($child["short_title"]) : NULL;
?> List</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <?php
if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
	?>
                        <a href="<?php echo $post_link; ?>"
                            class="btn btn-primary btn-circle pull-right"
                            title="Add <?php echo $child["short_title"]; ?>">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                        </a>
                        <?php
}
?>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table id="all_user_list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Full Name</th>
                            <th>Contact Detail</th>
                            <th>Apply For</th>
                            <th>Level</th>
                            <th>Taken By</th>
                            <th>Technical Round</th>
                            <th>Practical Round</th>
                            <th>HR Round</th>
                            <th>Interview Date</th>
                            <th>Created Date</th>
                            <th width="10%">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($output_data, $output_data["get_candidate_data"]) && !empty($output_data["get_candidate_data"]) && count($output_data["get_candidate_data"]) > 0) {
	foreach ($output_data["get_candidate_data"] as $key => $value) {
		$id = $value["cand_id"];
		$title = NULL;

		$title .= ((isset($value["cand_first_name"]) && !empty($value["cand_first_name"])) ? $value["cand_first_name"] : null);
		$title .= ((isset($value["cand_middle_name"]) && !empty($value["cand_middle_name"])) ? " " . $value["cand_middle_name"] : null);
		$title .= ((isset($value["cand_last_name"]) && !empty($value["cand_last_name"])) ? " " . $value["cand_last_name"] : null);
		$td1_str = $title;

		$created_date_data = new DateTime($value["cand_created_date"]);
		$created_date_str = $created_date_data->format('d/m/Y g:i A');

		$td2_str = $value["cand_email"] . "<br/>" . $value["cand_contact_no_1"] . ((isset($value["cand_contact_no_2"]) && !empty($value["cand_contact_no_2"])) ? " , " . $value["cand_contact_no_2"] : NULL);
		$td3_str = $value["car_name"];
		$td4_value = $value["cand_level"];
		$td4_str = NULL;
		$td4_data = $this->config->item("app_settings_5");
		if (isset($td4_data) && !empty($td4_data) && count($td4_data) > 0) {
			foreach ($td4_data as $td_key => $td_value) {
				if (intval($td_value["key"]) == intval($td4_value)) {
					$td4_str = $td_value["value"];
				}
			}
		}
		$td5_str = $value["cand_taken_by_first_name"] . " " . $value["cand_taken_by_last_name"];
		$td6_data = new DateTime($value["cand_interview_date"]);
		$td6_str = $td6_data->format('d/m/Y g:i A');

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		$cfbk_is_technical_str = NULL;
		$cfbk_is_practical_str = NULL;
		$cfbk_is_hr_str = NULL;
		if (isset($value["cfbk_is_technical"]) && boolval($value["cfbk_is_technical"])) {
			$cfbk_is_technical_str = '<span class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
		} else {
			$cfbk_is_technical_str = '<span class="color_red"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
		}

		if (isset($value["cfbk_is_practical"]) && boolval($value["cfbk_is_practical"])) {
			$cfbk_is_practical_str = '<span class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
		} else {
			$cfbk_is_practical_str = '<span class="color_red"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
		}

		if (isset($value["cfbk_is_hr"]) && boolval($value["cfbk_is_hr"])) {
			$cfbk_is_hr_str = '<span class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
		} else {
			$cfbk_is_hr_str = '<span class="color_red"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
		}

		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
			$edit_str = "<a title='Edit " . $title . "' class='btn btn-success btn-circle' href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
		}
		if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
		}
		//$suspend_str = '<span  class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
		echo '<tr data-id="' . $id . '">';
		echo "<td></td>";
		echo "<td><a href='" . $temp_put_link . "'>" . $td1_str . "</a></td>";
		echo "<td>" . $td2_str . "</td>";
		echo "<td>" . $td3_str . "</td>";
		echo "<td>" . $td4_str . "</td>";
		echo "<td>" . $td5_str . "</td>";
		echo "<td width='5%' class='text-center'    data-order='" . boolval($value["cfbk_is_technical"]) . "'>" . $cfbk_is_technical_str . "</td>";
		echo "<td width='5%' class='text-center' data-order='" . boolval($value["cfbk_is_practical"]) . "'>" . $cfbk_is_practical_str . "</td>";
		echo "<td  width='5%' class='text-center' data-order='" . boolval($value["cfbk_is_hr"]) . "'>" . $cfbk_is_hr_str . "</td>";
		echo "<td width='5%' data-order='" . $td6_data->getTimestamp() . "'>" . $td6_str . "</td>";
		echo "<td width='5%' data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_str . "</td>";
		echo "<td class='text-center'>" . $edit_str . $delete_str . "</td>";
		echo '</tr>';
	}
} else {
	echo '<tr>';
	echo '</tr>';
}
?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1");?>
<!-- Page Related script here -->

<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>



<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var user_unblock_btn = '<a href="javascript:;" class="color_green user_unblock"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>';
    var user_block_btn = '<a href="javascript:;" class="color_red user_block"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
    var user_intive_btn = '<a href="javascript:;" class="color_green user_inactive"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>'
    var user_active_btn = '<a href="javascript:;" class="color_red user_active"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[10, "desc"]],
            'iDisplayLength': 30,
            columnDefs: [{orderable: false, targets: [0,11]}],
            "targets": 0,
        });
        all_user_list.on('order.dt search.dt', function () {
            all_user_list.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = base_url + "<?php echo $cnt["url"]; ?>" + "delete/" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                all_user_list.row(delete_user_row).remove().draw(false);
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            display_toast(null, "Server encounter an error", toast_option_error);
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        display_toast(null, "Server encounter an error", toast_option_error);
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
        });
        $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });
    });
</script>
<!-- /for datatable code -->