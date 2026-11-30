<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";
?>


<div class="modal fade" tabindex="-1" role="dialog" id="dpt_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">

                </div>
                <p>Are you sure you want to remove career?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm del_confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Opening</a>
            </div>
        </div>
        <?php
}
?>

    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <table id = "career_privilege_list" class = "table datatable-basic" cellspacing = "0" width = "100%">
                    <thead>
                        <tr >
                            <th>Opening Title</th>
                            <th>Description</th>
                            <th>Opening Status</th>
                            <th>No. Of Opening</th>
                            <th>Created Date</th>
                            <th class='text-center'>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($output_data['career_list']) && !empty($output_data['career_list']) && count($output_data['career_list']) > 0) {
	$department_list = $output_data['career_list'];
	foreach ($department_list as $key => $value) {

		$id = $value["car_id"];
		$title = $value["car_name"];
		$created_date_ts = strtotime($value["created_date"]);
		$created_date = date("M j, Y", $created_date_ts);
		$is_open_str = NULL;

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		if (boolval($value["car_is_open"])) {
			$is_open_str = '<span class="label label-success">OPEN</span>';
		} else {
			$is_open_str = '<span class="label label-danger">CLOSE</span>';
		}

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#dpt_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}

		echo '<tr data-id="' . $id . '">';
		echo "<td><a href='" . $temp_put_link . "'>" . $title . "</a></td>";
		echo "<td>" . $value["car_desc"] . "</td>";
		echo "<td >" . $is_open_str . "</td>";
		echo "<td >" . $value["no_of_opening"] . "</td>";
		echo "<td data-order='" . $created_date_ts . "'>" . $created_date . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
                    </tbody>
                </table>

</div>

<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>

<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    $(document).ready(function () {

        var career_privilege_list = $('#career_privilege_list').DataTable({
            keys: true,
            "order": [[4, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [5]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });


        $("#dpt_delete_modal button.del_confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {

                var url = "<?php echo $delete_link; ?>" +  delete_user_id;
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
                                if (delete_table_select.attr("id") == "career_privilege_list") {
                                    career_privilege_list.row(delete_user_row).remove().draw(false);
                                }
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                            $("#dpt_delete_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                         show_stack('error','Server encounter an error');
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