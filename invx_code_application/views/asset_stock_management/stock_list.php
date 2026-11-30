<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = $cnt_child["cnt_13_2"];
	$is_cnt_settings = TRUE;
}

$is_admin = $this->auth->is_admin();

$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"][0] : NULL);
$attribute_list = ((isset($output_data["attribute_list"]) && !empty($output_data["attribute_list"])) ? $output_data["attribute_list"] : NULL);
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
                <p>Are you sure you want to remove <?php echo "assets information"; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="page-title">
    <div class="title_left">
        <h3><?php echo (($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL); ?></h3>
    </div>
</div>
<div class="clearfix"></div>
<div class="row">
    <?php
$post_link = $cnt["url"] . "post/" . $assets_list['asst_id'];
$put_link = $cnt["url"] . "put/" . $assets_list['asst_id'] . "/";
$delete_link = $cnt["url"] . "delete/";
$list_child = $child;
?>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_2">
        <div class="x_panel">
            <div class="x_title">
                <h2><?php echo (($is_cnt_settings) ? ucwords($assets_list["asst_title"] . " list") : NULL); ?></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
                        <a href="<?php echo $post_link; ?>" class="btn btn-primary btn-circle pull-right" title="Add New attribute"> <i class="fa fa-plus" aria-hidden="true"></i></a>
                        <?php
}
?>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <?php
if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
	?>
                    <table id="all_user_list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <?php
echo '<th width="1%">No</th>';
	foreach ($attribute_list as $attr_key => $attr_value) {
		echo '<th>' . ucfirst($attr_value["aatb_title"]) . '</th>';
	}
	echo '<th width="5%">Created Date</th>';
	echo '<th width="10%">ACTION</th>';
	?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
if (isset($output_data["assets_stock_list"]) && !empty($output_data["assets_stock_list"]) && count($output_data["assets_stock_list"]) > 0) {
		$assets_stock_list = $output_data["assets_stock_list"];
		$attribute_list_count = count($attribute_list);
		$i = 0;
		foreach ($assets_stock_list as $key => $value) {
			$j = 0;
			$id = $value["assk_id"];
			$title = NULL;

			$created_date = new DateTime($value["assk_created_date"]);
			$update_date = new DateTime($value["assk_updated_date"]);
			$input_data = unserialize($value["assk_value"]);

			$td7_str = $edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";

			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<a title='Edit " . $title . "' class='btn btn-success btn-circle' href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
			}
			if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
			}
			echo '<tr data-id="' . $id . '">';
			echo '<td class="text-center"></td>';
			foreach ($attribute_list as $attr_key => $attr_value) {
				$field = strval($attr_value["aatb_id"]);
				$field_value = NULL;
				foreach ($input_data as $post_key => $post_value) {
					if (intval($field) === intval($post_value["field"])) {
						$field_value = strval($post_value["field_value"]);
					}
				}
				echo '<td>' . $field_value . '</td>';
				$j += 1;
			}
			echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('d/m/Y g:i A') . "</td>";
			echo "<td class='text-center'>" . $edit_str . $delete_str . "</td>";
			echo '</tr>';
		}
	} else {
		echo '<td></td>';
		foreach ($attribute_list as $attr_key => $attr_value) {
			echo '<td></td>';
		}
		echo '<td></td>';
	}
	?>
                        </tbody>
                    </table>
                    <?php
} else {
	?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <strong>Not Found!</strong> No attributes found.
                    </div>
                    <?php
}
?>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1");?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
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
        var action_column = $('#all_user_list').find("thead tr th").length;
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[(action_column - 2), "desc"]],
            'iDisplayLength': 30,
            columnDefs: [{orderable: false, targets: [(action_column - 1)]}],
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
