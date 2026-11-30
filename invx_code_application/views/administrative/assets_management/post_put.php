<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$child = $cnt_settings['child'];
	$is_cnt_settings = TRUE;
}

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();
$back = base_url() . "administrative/assets/";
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
                <p>Are you sure you want to remove <?php echo "assets attribute information"; ?></p>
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
            <?php echo (($is_update) ? 'Update ' . ucwords($child["short_title"]) : 'Add ' . ucwords($child["short_title"])); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="asst_module_type">Assets For<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="asst_module_type" id="asst_module_type" required="" data-parsley-errors-container="#assetsfor-error" data-placeholder="Select assets for" data-parsley-required-message="Please select assets for">
                                <?php
$designation_list = $this->config->item("app_settings_13");

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('asst_module_type');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['asst_module_type'] : NULL);
	}
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ((isset($_GET) && !empty($_GET) && isset($_GET["amt"])) ? $_GET["amt"] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select assets for</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && $user_group == $value['key']) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . ucfirst($value['value']) . "</option>";
	}
} else {
	echo "<option value='' >Select assets for</option>";
}

?>
                            </select>
                            <?php echo form_error('asst_module_type'); ?>
                            <div id="assetsfor-error"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('asst_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['asst_title'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="asst_title">Assets Title<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="asst_title"  name="asst_title"  type="text" required="required" data-parsley-required-message="Please enter assets title" class="form-control col-md-7 col-xs-12" placeholder="Assets Title"/>
                            <?php echo form_error('asst_title'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>

    <?php
if ($is_update) {

	$post_link = $cnt["url"] . "post_attribute/" . $update_data['asst_id'];
	$put_link = $cnt["url"] . "put_attribute/";
	$delete_link = $cnt["url"] . "delete_attribute/";
	$list_child = $cnt['childs']["cnt_12_2_3"];
	?>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
           <?php echo (($is_cnt_settings) ? ucwords($list_child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
		?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New attribute</a>
            </div>
        </div>
        <?php
}
	?>

    </div>
</div>

<div class="row">
    <div class="clearfix"></div>

        <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>User Key</th>
                                <th>Type</th>
                                <th>Created Date</th>
                                <th class = 'text-center'>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
if (isset($output_data, $output_data["attribute_list"]) && !empty($output_data["attribute_list"]) && count($output_data["attribute_list"]) > 0) {
		$app_settings_11 = $this->config->item("app_settings_11");

		foreach ($output_data["attribute_list"] as $key => $value) {
			$id = $value["aatb_id"];
			$title = $value["aatb_title"];

			$created_date = new DateTime($value["aatb_created_date"]);
			$update_date = new DateTime($value["aatb_updated_date"]);

			$td2_str = NULL;
			if (isset($value["aatb_type"]) && !empty($value["aatb_type"])) {
				if (isset($app_settings_11) && !empty($app_settings_11) && count($app_settings_11) > 0) {
					foreach ($app_settings_11 as $key1 => $value1) {
						if (intval($value1["key"]) == intval($value["aatb_type"])) {
							$td2_str = $value1["value"];
						}
					}
				}
			}
			$td7_str = $edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
				$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
			}

			echo '<tr data-id="' . $id . '">';
			echo "<td>" . $title . "</td>";
			echo "<td>" . $value["aatb_user_key"] . "</td>";
			echo "<td>" . $td2_str . "</td>";
			echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>";
			echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>";
			echo '</tr>';
		}
	}
	?>
                        </tbody>
                    </table>
</div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
        </div>
    </div>
</div>

<?php }?>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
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
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });

    var all_user_list = $('#all_user_list').DataTable({
        keys: true,
        "order": [[3, "desc"]],
        'iDisplayLength': 10,
        columnDefs: [{orderable: false, targets: [4]}],
    });
    $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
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
