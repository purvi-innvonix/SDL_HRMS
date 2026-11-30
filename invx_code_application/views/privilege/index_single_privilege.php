<?php
$post_link = base_url() . "privilege/post/";
$put_link = base_url() . "privilege/put/";
$delete_link = base_url() . "privilege/delete/";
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
                <p>Are you sure you want to remove privilege?</p>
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
                <h2>Privilege Management</h2>

                <ul class="nav navbar-right panel_toolbox">                    
                    <?php
                    if ($this->auth->is_privileged($this->config->item("key_privilege_management_"), $this->load->get_var("can_add"))) {
                        ?>
                        <a href="<?php echo $post_link; ?>" class="btn btn-primary btn-circle pull-right" title="Add New Privilege"> <i class="fa fa-plus" aria-hidden="true"></i></a>
                        <?php
                    }
                    ?>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">                
                <table id="all_privilege_list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Created Date</th>
                            <th class='text-center'>Action</th>                            
                        </tr>
                    </thead>
                    <tbody>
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
                                    $edit_str = "<a title='Edit " . $title . "' class='btn btn-success btn-circle' href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
                                    
                                }
                                if ($this->auth->is_privileged($this->config->item("key_privilege_management_"), $this->load->get_var("can_delete"))) {
                                    $delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
                                }

                                echo '<tr data-id="' . $id . '">';
                                echo "<td><a href='" . $temp_put_link . "'>" . $title . "</a></td>";
                                echo "<td>" . $value["upriv_desc"] . "</td>";
                                echo "<td data-order='" . $created_date_ts . "'>" . $created_date . "</td>";
                                echo "<td class='text-center'>";
                                echo $edit_str;
                                echo $delete_str;
                                echo "</td>";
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





<?php $this->load->view("templates/common_footer_1"); ?>
<!-- Page Related script here -->
<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>




<!-- for datatable code -->

<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    $(document).ready(function () {
        var all_privilege_list = $('#all_privilege_list').DataTable({
            keys: true,
            "order": [[2, "desc"]],
            'iDisplayLength': 20,
            columnDefs: [{orderable: false, targets: [3]}],
        });
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = base_url + "privilege/delete/" + delete_user_id;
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
                                if (delete_table_select.attr("id") == "all_privilege_list") {
                                    all_privilege_list.row(delete_user_row).remove().draw(false);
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