<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $post_link = NULL;
    $put_link = NULL;
    $delete_link = NULL;
    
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
        $filter_link = $cnt["url"] . "filter_data/";
        $get_vendor_detail = $cnt["url"] . "get_vendor_detail/";
    }
    ?>

<style type="text/css">
.ven-sub-row{
    margin-bottom:2px;
}
.ven-det-lbl{
    font-weight:600;
    margin-right:10px;
}
.letter-arrow-exp-icon{
    font-size: 25px;
}
.letter-arrow-expand-link{
    margin-left: -7px;
}
.vendor-list-row.shown i.letter-arrow-exp-icon:before {
    content: '\e9c5' !important;
}
.letter-arrow-expand-link{
    margin-left: -7px;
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

<!-- add Button Popup -->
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

            <a href="<?php echo $post_link; ?>"
             class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Vendor</a>

            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div>
<!-- End  -->

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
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
                <p>Are you sure you want to remove this vendor ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sr. No</th>
                <th>Vendor Name </th> 
                <th>Service</th>
                <th>Contact Number</th>
                <th> Vendor Code </th>
                <th>Create Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
<!-- for datatable code -->
<script type="text/javascript">
    var delete_id = null;
    var delete_row = null;
    var delete_table_select = null;

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            "processing": true,
            "serverSide": true,
            "order": [[5, "desc"]],
            "order": [],
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST"
            },
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('vendor-list-row');
            },
            "columnDefs": [{"targets": [ 6 ],"orderable": false,className: "text-center"}, {"targets": [ 0 ],"orderable": false}, {"targets": [ 2 ],"width": "25%"}, {"targets": [ 3 ],"width": "25%"}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null) || (typeof delete_row1 != "undefined" && delete_row1 != null))
            {
                var url = "<?php echo $delete_link; ?>" + delete_id;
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
                                if((typeof delete_row != "undefined" && delete_row != null)){
                                    all_user_list.row(delete_row).remove().draw(false);
                                }
                                all_user_list.draw();
                                show_stack('success',returnData.msg_string);
                                setTimeout(function(){
                                    $(".alert.bg-success").remove();
                                },3000);
                            } else {
                                show_stack('error',returnData.msg_string);
                                setTimeout(function(){
                                    $(".alert.alert-styled-left").remove();
                                },3000);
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
            var data = $this.attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_id = data;
                delete_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_id = null;
                delete_row = null;
                delete_table_select = null;
            }
        });

        $('#all_user_list tbody').on('click', '.letter-arrow-expand-link', function () {
            var id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_user_list.row( tr );  
            if ( row.child.isShown() ) {
                    row.child.hide();
                    tr.removeClass('shown');
            }else{
                if (id) {
                    var url = "<?php echo $get_vendor_detail ?>";
                    $.ajax({
                            url: url,
                            type: "POST",
                            data: {id: id},
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) {
                                var tr_str = "";
                                var store_record = "";
                                var getRecord = "";
                                
                                if (returnData) {
                                    if (returnData.is_success) {
                                        if (returnData.response) {
                                            var responseData = returnData.response;
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>First Name: </label><label class='ven-det-val'>"+responseData.first_name+"</label></p>";
                                            if(responseData.middle_name){
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Middle Name: </label><label class='ven-det-val'>"+responseData.middle_name+"</label></p>";
                                            }
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Last Name: </label><label class='ven-det-val'>"+responseData.last_name+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Company Name: </label><label class='ven-det-val'>"+responseData.company_name+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Types: </label><label class='ven-det-val'>"+responseData.type+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Email: </label><label class='ven-det-val'>"+responseData.email+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Bank Name: </label><label class='ven-det-val'>"+responseData.bank_name+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Branch Name: </label><label class='ven-det-val'>"+responseData.branch_name+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Beneficiary Name: </label><label class='ven-det-val'>"+responseData.beneficiary_name+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Beneficiary A/c No.: </label><label class='ven-det-val'>"+responseData.beneficiary_no+"</label></p>";
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>IFSC Code: </label><label class='ven-det-val'>"+responseData.ifsc_code+"</label></p>";

                                            if(responseData.contact_number){
                                                var str = responseData.contact_number;
                                                var contact = str.replace(/,/g, ', ');
                                                getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>All Contact Number: </label><label class='ven-det-val'>"+contact+"</label></p>";
			                                }
                                            if(responseData.service){
                                                var str = responseData.service;
                                                var services = str.replace(/,/g, ', ');
                                                getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>All Services: </label><label class='ven-det-val'>"+services+"</label></p>";
                                            }
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Primary Address: </label><label class='ven-det-val'>"+responseData.address+"</label></p>";
                                            if(responseData.description){
                                            getRecord += "<p class='ven-sub-row'><label class='ven-det-lbl'>Description: </label><label class='ven-det-val'>"+responseData.description+"</label></p>";
                                            }
                                        }
                                        store_record = '<div class="panel-body letters-his-panel">'+getRecord+'</div>';
                                        row.child( store_record ).show();
                                        tr.addClass('shown');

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
                }
            }
            
        });

    });
</script>
<!-- /for datatable code -->