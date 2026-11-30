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
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/put/";
}
?>
<style type="text/css">
  .panel-group{
        margin-bottom:0;
    }
</style>

<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm">Remove</button>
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
if ($this->auth->is_privileged($this->config->item("key_privilege_management_"), $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Privilege</a>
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
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 panel-bg">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <?php
$privilege_list = $output_data["privilege_list"];
if (isset($privilege_list) && !empty($privilege_list) && count($privilege_list) > 0) {
	foreach ($privilege_list as $key => $value) {
		$id = $value["upriv_id"];
		$title = $value["upriv_title"];
		$temp_delete_link = $delete_link . $id;
		$created_date_ts = strtotime($value["created_date"]);
		$created_date = date("M j,Y h:iA", $created_date_ts);
		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";
		if ($this->auth->is_privileged($this->config->item("key_privilege_management_"), $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
			//$edit_str = "<a class='margin_rl_10 pull-right' title='Edit " . $title . "'  href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($this->config->item("key_privilege_management_"), $this->load->get_var("can_delete"))) {
			//$delete_str = "<a href='javascript:;' class='list_delete_btn margin_rl_10 pull-right' data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' ><i class='fa fa-close' aria-hidden='true'></i></a>";
			$delete_str = "<li><a href='javascript:;' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}
		if (isset($value["children"]) && !empty($value["children"])) {
			?>
            <div class="panel-group panel-group-control" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                    <h5 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" href="#<?php echo $id; ?>">
                                            <!-- <i class='icon-plus3' aria-hidden='true'></i>&nbsp; -->
                                            <?php echo $title; ?>
                                        </a>
                                        <!-- <a href="<?php echo $temp_put_link; ?>">
                                            <?php echo $title; ?>
                                        </a> -->
                                    </h5>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 text-right">
                                <ul class='icons-list'>
                                    <?php
echo $edit_str;
			echo $delete_str;
			?>
                                </ul></div>
                            </div>
                        </div>
                        <div id="<?php echo $id; ?>" class="panel-collapse collapse">
                            <div class="panel-body">
                                <?php display_child_node($value["children"]);?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
} else {
			?>
                <div class="panel-group" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                    <h5 class="panel-title">
                                        <?php echo $title; ?>
                                    </h5>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 text-right">
                                <ul class='icons-list'>
                                    <?php
echo $edit_str;
			echo $delete_str;
			?>
                </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
}
	}
} else {
	?>
        <div class="panel panel-default">
            <div class="panel-body">
                privilege has been not found.
            </div>
        </div>
        <?php
}
?>

    </div>
</div>



<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    $(document).ready(function () {
        /*
         var all_privilege_list = $('#all_privilege_list').DataTable({
         keys: true,
         "order": [[2, "desc"]],
         'iDisplayLength': 20,
         columnDefs: [{orderable: false, targets: [3]}],
         });
         */
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null) {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (typeof returnData != "undefined") {
                            if (returnData.is_success) {
                                show_stack('success',returnData.msg_string);
                                setTimeout(function () {
                                    location.href = location.href;
                                }, 2000);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            show_stack('error',"Server encounter an error");
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error',"Server encounter an error");
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
        });
        $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest(".panel-group").attr("data-id");
            // console.log(data);
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id = data;
            } else {
                delete_user_id = null;
            }

        });

        $('.collapse').on('shown.bs.collapse', function (event) {
            event.stopPropagation();
            $selected = $(this).parents(".panel-group:first").find(".fa-plus:first");
            $selected.removeClass("fa-plus").addClass("fa-minus");
        }).on('hidden.bs.collapse', function (event) {
            event.stopPropagation();
            $selected = $(this).parents(".panel:first").find(".fa-minus:first");
            $selected.removeClass("fa-minus").addClass("fa-plus");
        });

    });
</script>
<!-- /for datatable code -->
