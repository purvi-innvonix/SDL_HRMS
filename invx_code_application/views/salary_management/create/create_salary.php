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
z
<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php
echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
?>
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><?php
echo ($is_cnt_settings) ? ucwords($child["full_title"]) : NULL;
?>
                </h2>
                <ul class="nav navbar-right panel_toolbox">
                    <?php
$attributes = array('class' => 'form-inline', 'id' => 'generate_salary_form');
echo form_open('', $attributes);
?>

                    <div class="form-group">
                        <label for="req_month">Month:</label>
                        <input type="text" class="form-control" id="req_month" name="req_month" required="" value="<?php echo set_value('req_month'); ?>">
                        <?php echo form_error('req_month'); ?>
                    </div>
                    <div class="form-group">
                        <label for="req_year">Year:</label>
                        <input type="text" class="form-control" id="req_year" name="req_year" required="" value="<?php echo set_value('req_year'); ?>">
                        <?php echo form_error('req_year'); ?>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" name="generate_salary">Generate</button>
                    </div>

                    <?php echo form_close(); ?>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table id="all_user_list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Full name</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Department</th>
                            <th class="text-center">Designation</th>
                            <th class="text-center">Salary</th>
                            <th class="text-center">Join Date</th>
                            <th class="text-center">Join Status</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$get_user_active_list = get_user_active_list();
/*
print_r($get_user_active_list);
exit;
 */
if (isset($get_user_active_list) && !empty($get_user_active_list) && count($get_user_active_list) > 0) {
	$i = 0;
	$app_settings_9 = $this->config->item("app_settings_9");
	foreach ($get_user_active_list as $key => $value) {
		$i = $i + 1;
		$id = $value["uacc_id"];
		$title = ucfirst($value["first_name"] . " " . $value["last_name"]);
		$uacc_ext_join_date = NULL;
		if (isset($value["uacc_ext_join_date"]) && !empty($value["uacc_ext_join_date"])) {
			$uacc_ext_join_date = new DateTime($value["uacc_ext_join_date"]);
		}
		$uacc_ext_join_status = $value["uacc_ext_join_status"];
		$uacc_ext_join_status_str = NULL;
		foreach ($app_settings_9 as $list_key => $list_value) {
			if (intval($list_value["key"]) == intval($uacc_ext_join_status)) {
				$uacc_ext_join_status_str = $list_value["value"];
			}
		}

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		$temp_profile_link = $profile_link . $id;

		/*
			                                  if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			                                  $temp_put_link = $put_link . $id;
			                                  $edit_str = "<a title='Edit " . $title . "' class='btn btn-success btn-circle' href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
			                                  }
			                                  if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			                                  $delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
			                                  }
			                                 *
		*/
		echo '<tr data-id="' . $id . '">';
		echo "<td class='text-center'></td>";
		echo "<td><a href='" . $temp_profile_link . "'>" . $title . "</a></td>";
		echo "<td>" . $value["uacc_email"] . "</td>";
		echo "<td>" . $value["dept_name"] . "</td>";
		echo "<td>" . $value["desg_name"] . "</td>";
		echo "<td>" . number_format($value["uacc_ext_salary"]) . "</td>";
		if (isset($value["uacc_ext_join_date"]) && !empty($value["uacc_ext_join_date"])) {
			echo "<td data-order='" . $uacc_ext_join_date->getTimestamp() . "'>" . $uacc_ext_join_date->format('jS,F Y') . "</td>";
		} else {
			echo "<td data-order='" . NULL . "'>" . NULL . "</td>";
		}
		echo "<td>" . $uacc_ext_join_status_str . "</td>";
		echo "<td class='text-center'>" . $edit_str . $delete_str . "</td>";
		echo '</tr>';
	}
} else {
	echo '<tr>';
	echo '<td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td ></td>
                                    <td></td>
                                    <td ></td>';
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
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>


<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[3, "asc"]],
            'iDisplayLength': 50,
            columnDefs: [
                {
                    orderable: false,
                    targets: [8]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": 0
                }],
        });
        all_user_list.on('order.dt search.dt', function () {
            all_user_list.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        $("#req_month").datetimepicker({
            format: 'MMMM',
        });
        $("#req_year").datetimepicker({
            format: 'YYYY',
        });
    });
</script>
<!-- /for datatable code -->