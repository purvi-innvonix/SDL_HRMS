<?php
$post_link = base_url() . "leave/leave_application/add_appreciation/";
$put_link = base_url() . "user/put/";
$delete_link = base_url() . "leave/leave_application/remove_appreciation/";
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
                <p>Are you sure you want to remove this appreciation?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Appreciate Employee List</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <?php
                    if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_add"))) {
                        ?>
                        <a href="<?php echo $post_link; ?>" class="btn btn-primary btn-circle pull-right" title="Add New Appreciation"> <i class="fa fa-plus" aria-hidden="true"></i></a>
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
                            <th>ID</th>
							<th>Employee Name</th>
                            <th>Month</th>
                            <th>Year</th>                                                 
                            <th>Amount</th> 
                            <th>Add Date</th> 
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //appreciation
                        $i=1;
                        $months=array("","JAN","FEB","MARCH","APR","MAY","JUNE","JULY","AUG","SEPT","OCT","NOV","DEC");
                        $appreciation = $output_data["appreciation_list"];
                            foreach ($appreciation as $record) {
                                $id=$record["id"];
                                $uid =$record["uacc_id"];
                                $user_id =$record["Employeename"];
                                $month_id=$months[$record["month_id"]];
                                $year_id = $record["year_id"];
                                $amount  = $record["amount"];
                                $date    = $record["add_date"];
                                $temp_put_link = "javascript:;"; 
                               // $delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' data-id=".$id." title='Delete " . $user_id . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
								$delete_str = "<a data-id=".$id." title='Delete " . $user_id . "' class='btn btn-danger btn-circle list_delete_btn' href='".$delete_link.$id."'><i class='fa fa-close' aria-hidden='true'></i></a>";
                                $edit_str = "<a title='Edit ".$user_id."' class='btn btn-success btn-circle' href='" . $post_link.$id."'><i class='fa fa-edit' aria-hidden='true'></i></a>";
                                echo '<tr data-id="'.$id.'"><td>'.$id.'</td>';
                                echo "<td>". $user_id."</td>";
                                echo "<td>". $month_id."</td>";
                                echo "<td>". $year_id ."</td>";
                                echo "<td>". $amount . "</td>";
                                echo "<td>". $date . "</td>";
                                echo "<td class='text-center'>" . $edit_str . $delete_str . "</td>";
                                echo '</tr>';                         
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1"); ?>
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
            "order": [[4, "desc"]],
            'iDisplayLength': 20,
            columnDefs: [{orderable: false, targets: [5, 6, 7]}],
        });
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = base_url + "leave/leave_application/remove_appreciation/" + delete_user_id;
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
                                if (delete_table_select.attr("id") == "all_user_list") {
                                    all_user_list.row(delete_user_row).remove().draw(false);
                                }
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
			alert($(this).attr('data-id'));
			return false;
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
        $(document).on("click", ".user_block", function () {
            $this = $(this);
            var selected_id = $this.closest("tr").attr("data-id");
            var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null)
            {
                var url = base_url + "user/put_block/" + selected_id;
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
                                $this.hide();
                                $(user_unblock_btn).insertAfter($this);
                                $this.remove();
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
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
        $(document).on("click", ".user_unblock", function () {
            $this = $(this);
            var selected_id = $this.closest("tr").attr("data-id");
            var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null)
            {
                var url = base_url + "user/put_unblock/" + selected_id;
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
                                $this.hide();
                                $(user_block_btn).insertAfter($this);
                                $this.remove();
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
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

        $(document).on("click", ".user_active", function () {
            $this = $(this);
            var selected_id = $this.closest("tr").attr("data-id");
            var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null)
            {
                var url = base_url + "user/put_active/" + selected_id;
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
                                $this.hide();
                                $(user_intive_btn).insertAfter($this);
                                $this.remove();
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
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
        $(document).on("click", ".user_inactive", function () {
            $this = $(this);
            var selected_id = $this.closest("tr").attr("data-id");
            var selected_row = $this.closest("tr");
            if (typeof selected_id != "undefined" && selected_id != null && typeof selected_row != "undefined" && selected_row != null)
            {
                var url = base_url + "user/put_inactive/" + selected_id;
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
                                $this.hide();
                                $(user_active_btn).insertAfter($this);
                                $this.remove();
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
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

    });
</script>
<!-- /for datatable code -->