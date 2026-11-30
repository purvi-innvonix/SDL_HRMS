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
    $profile_link = base_url() . "user/newput/";
    
    $app_year = $output_data['app_year'];
    $bonus_year = $output_data['bonus_year'];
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
            <?php echo ($is_cnt_settings) ? ucwords($child["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?=ucwords($cnt["full_title"])?></a>
            </div>
        </div>
        <?php
}
?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="panel-body" style="padding-bottom: 0;">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="quarter_filter_div">
                <div class="row">
                    <div class="form-group">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">

                            <label class="control-label col-lg-1 col-md-1 col-sm-2 col-xs-2" for="req_view_month">Year:</label>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ">
                            <select class="select2_group select form-control has-required" name="bonus_year" id="bonus_year" data-placeholder="">
                                <?php
                                if (isset($app_year) && !empty($app_year)) {
                                    foreach ($app_year as $val) {
                                        $selected = '';
                                        if (trim($bonus_year) == $val) {
                                            $selected = "selected";
                                        }
                                        echo "<option " . $selected . " value=' " . $val . " '>" . ucwords($val) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            </div>

                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 ">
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
                <table id="all_user_list" class="table datatable-basic user_tbl_listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>CTC</th>
                            <th>Bonus Amount</th>
                            <th>Applicable Month</th>
                            <th>Created Date</th>
                            <th>Reason</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
function add3dots($string, $repl, $limit) 
{
  if(strlen($string) > $limit) 
  {
    return substr($string, 0, $limit) . $repl; 
  }
  else 
  {
    return $string;
  }
}

if (isset($output_data, $output_data["view_data"]) && !empty($output_data["view_data"]) && count($output_data["view_data"]) > 0) {
	foreach ($output_data["view_data"] as $key => $value) {
		$id = $value["spal_id"];
		$title = ucfirst($value["first_name"]) . " " . ucfirst($value["last_name"]);
		$created_date = new DateTime($value["spal_created_date"]);
		$update_date = new DateTime($value["spal_updated_date"]);

		$spal_applicable_date = new DateTime($value["spal_applicable_date"]);
        $spal_reason_full = $value["spal_reason"];
        $spal_reason = add3dots($spal_reason_full, "...", 50);

		$td7_str = $edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		$temp_profile_link = $profile_link . $value["spal_uacc_id"];
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id."/".$value["spal_uacc_id"];
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
		}
		//$suspend_str = '<span  class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
		echo '<tr data-id="' . $id . '" data-link="' .$temp_put_link. '">';
		echo "<td class='list_appraisal_title'><a target='_blank' href='" . $temp_profile_link . "'>" . $title . "</a></td>";
		echo "<td>" . "&#8377; " . number_format($value["spal_old_salary"]) . "</td>";
		echo "<td>" . "&#8377; " . number_format($value["spal_increment_amount"]) . "</td>";
		echo "<td class='list_appraisal_title' data-order='" . $spal_applicable_date->getTimestamp() . "'>" . $spal_applicable_date->format('F,Y') . "</td>";
		echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>";
        //echo "<td >" . $spal_reason . "</td>";
        echo "<td >" . '<span data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content=" ' . $spal_reason_full . ' ">' . $spal_reason . "<span></td>";
		echo "<td><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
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
            'iDisplayLength': -1,
            columnDefs: [{orderable: false, targets: [5,6]},{visible : false, targets : [4]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });


        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                // console.log(all_user_list);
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

    //on click row open new link expect last column, on last column click not work
    $(document).ready(function(){
        $('#all_user_list tr').each(function(i,e){
            $(e).children('td:not(:last, :first)').click(function(){
            var inner_page_url = $(this).closest('tr').attr("data-link");
                if(inner_page_url){
                    window.location = inner_page_url;
                }              
            });
        });
    });

</script>
<!-- /for datatable code -->