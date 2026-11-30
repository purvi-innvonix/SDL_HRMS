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

	$post_link = $cnt["url"] . "post/";
	$put_link = base_url() . "question/question_category/put/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/put/";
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
                <p>Are you sure you want to remove Category?</p>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="deleteid">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary confirm" id="del_user" >Remove</button>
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
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ucwords($cnt["full_title"]) ?></a>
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
        <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
            <thead>
                        <tr>
                            <th>Question Category</th>
                            <th>Status</th>
                            <th class="text-center">ACTION</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$all_user_detail = get_all_question_category();
// echo "<pre>";
// print_r($all_user_detail);
// exit;
if (isset($all_user_detail) && !empty($all_user_detail) && count($all_user_detail) > 0) {
	foreach ($all_user_detail as $key => $value) {
		$value_user_accounts = $value;
		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";
		$active_str = NULL;
		$suspend_str = NULL;

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $value_user_accounts["cat_id"];
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' data-id='" . $value_user_accounts["cat_id"] . "' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}
		echo '<tr data-id="' . $value_user_accounts["cat_id"] . '">';
		echo "<td>" . $value_user_accounts["category_name"] . "</td>";
		if ($value_user_accounts['is_active']) {
			echo "<td>Active</td>";
		} else {
			echo "<td>Inactive</td>";
		}

		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo "<td>" . $value_user_accounts["cat_id"] . "</td>";

		echo '</tr>';
	}
}
?>
                    </tbody>
        </table>
</div>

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
            "order": [[3, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [2]},{visible: false,searchable:false, targets: [3]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });

       $('body').on("click", ".list_delete_btn", function () {
            $('#deleteid').val($(this).attr("data-id"));
        });
        $(document).on("click", "#del_user", function () {
            $this = $(this);
            var selected_id= $('#deleteid').val();
            if (typeof selected_id != "undefined" && selected_id != null)
            {
                var url = "<?php echo $cnt["url"]; ?>" + "delete_question_category/" + selected_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        returnData = $.parseJSON(returnData);
                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {

                                all_user_list.row(delete_user_row).remove().draw(false);

                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('error','Server encounter an error');
                            }
                            $("#priv_delete_modal").modal('hide');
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