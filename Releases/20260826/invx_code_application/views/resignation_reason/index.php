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
        $sub_reason_delete = $cnt["url"] . "sub_reason_delete/";
        $get_sub_reasons = $cnt["url"] . "get_sub_reasons/";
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
<div class="page-header page-header-default page-letter-m-heading">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
                ?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="#" class="btn theme-bg-color btn-labeled" data-toggle="modal" data-target="#reason_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip"><b><i class="icon-plus3"></i></b> New <?php echo ($is_cnt_settings) ? ucwords($cnt["short_title"]) : NULL; ?></a>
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
                <th>Reason Title</th>
                <th>Created Date</th>
                <th class='text-center'>ACTION</th>
                <th>id</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (isset($output_data, $output_data["reasons_list"]) && !empty($output_data["reasons_list"]) && count($output_data["reasons_list"]) > 0) {
                $num=1;
                foreach ($output_data["reasons_list"] as $key => $value) {
                    $edit_str = $delete_str = $id = $title = $front_end_text = $temp_put_link = NULL;
                    $id = $value["id"];
                    $title = $value["title"];
                    $created_date = $value["created_date"];
                    $created_date = new DateTime($created_date);
                    $created_date_display = $created_date->format('j M, Y');
            
                    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                        $edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-reason-list' data-id= '".$id."' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                    }
                    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
                        $delete_str = "<li><a data-id= '".$id."' data-toggle='modal' data-target='#reason_delete_modal' title='Delete' data-popup='tooltip' class='reason_list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                    }
                    echo '<tr class="letter-list-row resign-reason-tbl-rw" data-id="' . $id . '">';
                    echo "<td><a  data-id='".$id."' class='custom-arrow-link letter-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report letter-arrow-exp-icon icon-arrow-right22'></i></a>".$num."</td>";
                    echo "<td>" . $title . "</td>";
                    echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date_display . "</td>";
                    echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "   " . $delete_str . "</ul></td>";
                    echo "<td>" . $id . "</td>";
                    echo '</tr>';
                    $num++;
                }
            }
                ?>
        </tbody>
    </table>
</div>
<!-- create password popup modal -->
<?php $this->load->view('resignation_reason/modal', $output_data); ?>
<!-- End code -->
<!-- for datatable code -->
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var delete_subreason_id = null;
    var delete_subreason_row = null;
    var delete_subreason_table = null;
    
    $(document).ready(function () {
        var all_temp_list = $('#all_temp_list').DataTable({
            keys: true,
            "destroy": true,
            "order": [[4, "desc"]],
            'iDisplayLength': 20,
            columnDefs: [{visible: false, targets: [4]}, {orderable: false, targets: [3]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $('#all_temp_list tbody').on('click', '.letter-arrow-expand-link', function () {
            var res_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_temp_list.row( tr );  
                if ( row.child.isShown() ) {
                    row.child.hide();
                    tr.removeClass('shown');
                }else {// Open this row
                    if (res_id) {
                        var url = "<?php echo $get_sub_reasons ?>";
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: {res_id: res_id},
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
                                            tr_str = "<tr><td colspan='4' class='text-center'><b>No sub reason created yet</b></td></tr>";
                                        }
                                        var data_title = "Resignation Sub Reasons";
                                    
                                        if(returnData.is_allow_add){
                                            add_button = '<a href="#" class="btn btn-primary btn-sm letter-temp-btn sub_reason_add_btn" data-id="'+res_id+'" data-toggle="modal" data-popup="tooltip"></b>New Sub Reason </a>';
                                        }

                                        store_record = '<div class="panel-body letters-his-panel"><div><label><b>'+data_title+'</b></label>'+add_button+'</div><table class="table table-striped table-bordered dt-responsive letter-temp-tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th>Sr No.</th><th>Title</th><th>Created Date</th><th class="text-center">Action</th></tr></thead><tbody class="sub-reason-tbody-'+res_id+'">'+tr_str+'</tbody></table></div>';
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

        $("#reason_delete_modal button.confirm").on("click", function () {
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
                                 //setTimeout(function(){location.reload();},2000);
                            } else {
                               show_stack('warning',returnData.msg_string);
                            }
                            $("#reason_delete_modal").modal('hide');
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
        $(document).on("click", ".reason_list_delete_btn", function () {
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

    $(document).on("click", ".sub_reason_list_delete_btn", function () {
        $this = $(this);
        var reason_data = $this.closest("tr").attr("data-id");
        if (reason_data && reason_data.length > 0){
            delete_subreason_id = reason_data;
            delete_subreason_row = $this.closest("tr");
            delete_subreason_table = $this.closest("table");
        } else {
            delete_subreason_id = null;
            delete_subreason_row = null;
            delete_subreason_table = null;
        }
    });
    $("#sub_reason_delete_modal button.confirm").on("click", function () {
        if (delete_subreason_id && delete_subreason_row){
            var url = "<?php echo $sub_reason_delete; ?>" + delete_subreason_id;
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    if (returnData){
                        if (returnData.is_success){
                            $("#sub-reasons-list-tr-"+delete_subreason_id).remove();
                            show_stack('success',returnData.msg_string);
                            setTimeout(function(){
                               location.reload();
                            }, 4000);
                        } else {
                           show_stack('warning',returnData.msg_string);
                        }
                        $("#sub_reason_delete_modal").modal('hide');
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