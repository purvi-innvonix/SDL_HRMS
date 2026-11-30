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
        $email_temp_base_url = base_url() . "administrative/email_temp/";
        $get_email_temps = base_url() ."administrative/email_temp/get_email_temps";
        $post_templates = $email_temp_base_url."post/";
        $delete_templates = $email_temp_base_url."delete/";
        $profile_link = base_url() . "user/put/";
    }
    ?>
<style type="text/css">
.email-arrow-exp-icon{
    font-size: 25px;
}
.email-arrow-expand-link{
    margin-left: -7px;
}
.email-list-row.shown i.email-arrow-exp-icon:before {
    content: '\e9c5' !important;
}
.email-temp-tbl{
    border-top: 1px solid #ddd !important;
}
.email-temp-btn{
    float: right;
    padding: 0px 5px;
}
.emails-his-panel{
    padding-top: 10px !important;
}
</style> 

<!-- delete conformation for email type information -->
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
                <p>Are you sure you want to remove <?php echo $cnt["short_title"] . " information"; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- delete conformation of email_template information -->
<div class="modal fade" tabindex="-1" role="dialog" id="email_temp_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove email template information ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="page-header page-header-default page-email-m-heading">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; 

                ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	        ?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ($is_cnt_settings) ? ucwords($cnt["short_title"]) : NULL; ?></a>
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
                <th>Sr No.</th>
                <th>Email Title</th>
                <th>Created Date</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
    <tbody>
        <?php
            if (isset($output_data, $output_data["view_data"]) && !empty($output_data["view_data"]) && count($output_data["view_data"]) > 0) {
                $num=1;
                foreach ($output_data["view_data"] as $key => $value) {
                    $edit_str = $delete_str = $id = $title = $front_end_text = $temp_put_link = NULL;
                    $id = $value["email_type_id"];
                    $title = NULL;

                    $created_date = new DateTime($value["email_type_created_date"]);
                    $update_date = new DateTime($value["email_type_updated_date"]);

                    $emat_email_type_str = NULL;
                    $list = $this->config->item("app_settings_12");
                    if (isset($list) && !empty($list)) {
                        foreach ($list as $list_key => $list_value) {
                            if (intval($list_value["key"]) == intval($value["emat_email_type"])) {
                                $title = $emat_email_type_str = ucfirst($list_value["value"]);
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
                        $temp_put_link = $put_link . $id;
                        $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                    }

                    echo '<tr class="email-list-row" id="email-list-row'.$id.'" data-id="' . $id . '">';
                    echo "<td><a  data-id='".$id."' class='custom-arrow-link email-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report email-arrow-exp-icon icon-arrow-right22'></i></a>".$num."</td>";
                    echo "<td>" . $value["email_type_title"] . "</td>";
                    echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>";
                    echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>";
                    echo '</tr>';
                    $num++;
                }
            }
                ?>
        </tbody>
    </table>
</div>
<!-- for datatable code -->
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "destroy": true,
            "order": [[2, "asc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [3]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        // ajax call for data fetch in email type child 
        $('#all_user_list tbody').on('click', '.email-arrow-expand-link', function () {
            var email_type_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_user_list.row( tr );  
                if ( row.child.isShown() ) {
                    row.child.hide();
                    tr.removeClass('shown');
                }else {// Open this row
                    if (email_type_id) {
                        var url = "<?php echo $get_email_temps ?>";
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: {email_type_id: email_type_id},
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) {
                                var tr_str = "";
                                var store_record = "";
                                var add_button = "";
                                if (returnData) {
                                    if (returnData.is_success) {
                                        if (returnData.response) {
                                            $.each(returnData.response, function (i,v) {
                                                tr_str += v;
                                            });
                                        }else{
                                            tr_str = "<tr><td colspan='4' class='text-center'><b>No template created yet</b></td></tr>";
                                        }
                                        var data_title = "Email Templates";
                                        var post_templates = "<?php echo $post_templates; ?>"+email_type_id;
                                        if(returnData.is_allow_add){
                                            add_button = '<a href="'+post_templates+'" class="btn btn-primary btn-sm email-temp-btn"></b>New Email Template </a>';
                                        }

                                        store_record = '<div class="panel-body emails-his-panel"><div><label><b>'+data_title+'</b></label>'+add_button+'</div><table class="table table-striped table-bordered dt-responsive email-temp-tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th>Sr No.</th><th>Email Type</th><th>Email Subject</th><th>Created Date</th><th class="text-center">Action</th></tr></thead><tbody>'+tr_str+'</tbody></table></div>';
                                        row.child( store_record ).show();
                                        tr.addClass('shown');
                                    }
                                } else {
                                    if(returnData.msg_string){
                                        show_stack('error',eturnData.msg_string);    
                                    }else{
                                        show_stack('error','Server encounter an error');
                                    }
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                show_stack('error','Server encounter an error');
                            },
                            complete: function () {
                                waitingDialog.hide();
                            }
                        });
                    }else{
                        show_stack('error','User id not found');
                    }
                }
        });

        // Ajax call for delate email type 
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (delete_user_id && delete_user_row){
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        if (returnData){
                            if (returnData.is_success){
                                all_user_list.row(delete_user_row).remove().draw(false);
                                show_stack('success',returnData.msg_string);
                                setTimeout(function(){
                                    $('.bg-success').hide();
                                    location.reload();
                                }, 2000);
                            } else {
                                show_stack('warning',returnData.msg_string);
                                setTimeout(function(){
                                    $('.bg-warning').hide();
                                }, 2000);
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
            if ( data && data.length > 0)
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

    // Ajax call for delate email template from email type
        $(document).on("click", ".email-temp-dl-btn", function () {
                $this = $(this);
                var data = $this.closest("tr").attr("data-id");
                if (data && data.length > 0)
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

        $("#email_temp_delete_modal button.confirm").on("click", function () {
            if (delete_user_id && delete_user_row)
            {
                var url = "<?php echo $delete_templates; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                        if (returnData){
                            if (returnData.is_success){
                                $("#email-temp-list-tr-"+delete_user_id).remove();
                                show_stack('success',returnData.msg_string);
                                setTimeout(function(){
                                    location.reload();
                                }, 2000);
                            } else {
                               show_stack('warning',returnData.msg_string);
                            }
                            $("#email_temp_delete_modal").modal('hide');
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

        setTimeout(function(){
            var classes = document.getElementsByClassName('sr-only');
            var Rate = classes[0];
            Rate.click();
        }, 2000);
       
// </script>
<!-- /for datatable code -->