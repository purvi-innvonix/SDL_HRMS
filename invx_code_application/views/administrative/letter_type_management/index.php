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
        $letter_temp_base_url = base_url() . "administrative/letter_temp/";
        $get_letter_temps = $letter_temp_base_url."get_letter_temps/";
        $post_templates = $letter_temp_base_url."post/";
        $delete_templates = $letter_temp_base_url."delete/";
    }
    ?>
<style type="text/css">
.letter-arrow-exp-icon{
    font-size: 25px;
}
.letter-arrow-expand-link{
    margin-left: -7px;
}
.letter-list-row.shown i.letter-arrow-exp-icon:before {
    content: '\e9c5' !important;
}
.letter-temp-tbl{
    border-top: 1px solid #ddd !important;
}
.letter-temp-btn{
    float: right;
    padding: 0px 5px;
}
.letters-his-panel{
    padding-top: 10px !important;
}
</style>  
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
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="letter_temp_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove letter templates information ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="page-header page-header-default page-letter-m-heading">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php //echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; 
                       echo "Letter Settings"; 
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
    <table id="all_temp_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Letter Title</th>
                <th>Front End Title</th>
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
                    $id = $value["id"];
                    $title = $value["title"];
                    $front_end_text = $value['front_end_text'];
                    $created_date = $value["created_date"];
                    $created_date_ts = strtotime($created_date);
                    $created_date_display = date("d-M-Y", $created_date_ts);
            
                    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                        $temp_put_link = $put_link . $id;
                        $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                    }
                    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
                        $temp_put_link = $put_link . $id;
                        $delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                    }
                    echo '<tr class="letter-list-row" data-id="' . $id . '">';
                    echo "<td><a  data-id='".$id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$num."</td>";
                    echo "<td>" . $title . "</td>";
                    echo "<td>" . $front_end_text . "</td>";
                    echo "<td data-order='" . $created_date_ts . "'>" . $created_date_display . "</td>";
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
        var all_temp_list = $('#all_temp_list').DataTable({
            keys: true,
            "destroy": true,
            "order": [[1, "asc"]],
            'iDisplayLength': 20,
            columnDefs: [{orderable: false, targets: [4]}, {orderable: false, targets: [0]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
        $('#all_temp_list tbody').on('click', '.letter-arrow-expand-link', function () {
            var let_type_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_temp_list.row( tr );  
                if ( row.child.isShown() ) {
                    row.child.hide();
                    tr.removeClass('shown');
                }else {// Open this row
                    if (let_type_id) {
                        var url = "<?php echo $get_letter_temps ?>";
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: {let_type_id: let_type_id},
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
                                        var data_title = "Letter Templates";
                                        var post_templates = "<?php echo $post_templates; ?>"+let_type_id;
                                        if(returnData.is_allow_add){
                                            add_button = '<a href="'+post_templates+'" class="btn btn-primary btn-sm letter-temp-btn"></b>New Letter Template </a>';
                                        }

                                        store_record = '<div class="panel-body letters-his-panel"><div><label><b>'+data_title+'</b></label>'+add_button+'</div><table class="table table-striped table-bordered dt-responsive letter-temp-tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th>Sr No.</th><th>Title</th><th>Created Date</th><th class="text-center">Action</th></tr></thead><tbody>'+tr_str+'</tbody></table></div>';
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
                                all_temp_list.row(delete_user_row).remove().draw(false);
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
            if (data && data.length > 0){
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

    $(document).on("click", ".letter-temp-dl-btn", function () {
        $this = $(this);
        var data = $this.closest("tr").attr("data-id");
        if (data && data.length > 0){
            delete_user_id = data;
            delete_user_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
        } else {
            delete_user_id = null;
            delete_user_row = null;
            delete_table_select = null;
        }
    });
    $("#letter_temp_delete_modal button.confirm").on("click", function () {
        if (delete_user_id && delete_user_row){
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
                            $("#letter-temp-list-tr-"+delete_user_id).remove();
                            show_stack('success',returnData.msg_string);
                            setTimeout(function(){
                               location.reload();
                            }, 4000);
                        } else {
                           show_stack('warning',returnData.msg_string);
                        }
                        $("#letter_temp_delete_modal").modal('hide');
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
</script>
<!-- /for datatable code -->