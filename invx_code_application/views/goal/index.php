<?php
// Created By: Chetan Kukadiya
// Date: 17-04-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;

$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();
$quater_list = $this->config->item('app_settings_8');
// $valid_quater_month = $this->config->item('goal_setting_valid_month');
// $valid_date = $this->config->item('goal_setting_valid_date');

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
}
$preference = get_preference_setting();
$goal_setting_status = $preference['goal_setting_status'];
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
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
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
if (($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
	if (($is_admin) || ($goal_setting_status != '0')) {
		?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> <?php echo ucwords($cnt["full_title"]) ?></a>
            </div>
        </div>
        <?php
}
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
                                <th>User Name</th>
                                <th>Description</th>
                                <th>Quater - (Month)</th>
                                <th>Year</th>
                                <th>Create Date</th>
                                <th class = 'text-center'>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
if (isset($output_data["get_list"]) && !empty($output_data["get_list"]) && count($output_data["get_list"]) > 0) {
	foreach ($output_data["get_list"] as $key => $value) {
		$edit_str = NULL;
		$delete_str = NULL;
		$view_str = NULL;
		$temp_put_link = "javascript:;";
		$id = $value["goal_setting_id"];
		$created_date_data = new DateTime($value["goal_created_date"]);
		$created_date_str = $created_date_data->format('d/m/Y g:i A');
		$quater_key = array_search($value['quater'], array_column($quater_list, 'DB_KEY'));
		$quater_list_key = array_keys($quater_list);
		$quater_key = $quater_list_key[$quater_key];
		$quater = $value["quater"] . ' - (' . implode(',', $quater_list[$quater_key]['quarter_list']) . ')';

		if (($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) || ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update")))) {
			$temp_put_link = $put_link . $id;
			if (($is_admin) || ($goal_setting_status != '0')) {
				if ($current_user_id != $value["uacc_id"]) {
					$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
				}
			}

		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			if ($current_user_id != $value["uacc_id"]) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
			}
		}

		echo '<tr data-id="' . $id . '">';
		echo "<td>" . $value["first_name"] . ' ' . $value["last_name"] . "</td>";
		echo "<td>" . htmlspecialchars_decode($value["goal_description"]) . "</td>";
		echo "<td>" . $quater . "</td>";
		echo "<td>" . $value["goal_year"] . "</td>";
		echo "<td data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_data->format('j M, Y') . "</td>";
		if (($is_admin) || ($goal_setting_status != '0')) {
			echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>";
		} else {
			echo "<td></td>";
		}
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

        $(document).ready(function () {

            var all_user_list = $('#all_user_list').DataTable({
                keys: true,
                "order": [[4, "desc"]],
                'iDisplayLength': 10,
                columnDefs: [{orderable: false, targets: [5]}],
            });
            $('.dataTables_length select').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'auto'
                });

            $("#priv_delete_modal button.confirm").on("click", function () {
                if (typeof delete_user_id != "undefined" && delete_user_id != null && (typeof delete_user_row != "undefined" && delete_user_row != null) || (typeof delete_user_row1 != "undefined" && delete_user_row1 != null))
                {
                    var url = "<?php echo $delete_link; ?>" + delete_user_id;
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
                                    if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                        all_user_list.row(delete_user_row).remove().draw(false);
                                    }
                                    if((typeof delete_user_row1 != "undefined" && delete_user_row1 != null)){
                                        all_user_list1.row(delete_user_row1).remove().draw(false);
                                    }
                                    show_stack('success',returnData.msg_string);
                                } else {
                                    show_stack('warning',returnData.msg_string);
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