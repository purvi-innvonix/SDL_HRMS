<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018
// echo "hi";exit;

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$isAllowEdit = $isAllowDelete = false;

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
	$child = $cnt["childs"];
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$details_link = $cnt["url"] . "details/";
	$filter_link = $cnt["url"] . "view_filter_data/";
    $get_project_crs = $cnt["url"]. "get_project_crs/";
    $put_cr =  $cnt["url"] . "put_cr/";
    $delete_cr =  $cnt["url"] . "delete_cr/";
    $load_actual_costs = $cnt["url"] . "load_actual_costs/";
    $load_ideal_costs = $cnt["url"]. "load_ideal_costs/";
    $load_crs_page = $cnt_url;

    //change request permission
    $isUpdate = $child["cnt_17_1_3"];
    $isDelete = $child["cnt_17_1_4"];
    
    if ($this->auth->is_privileged($isUpdate["privilege_key"], $this->load->get_var("can_update"))){        
        $isAllowEdit = true;
        $filter_link = $cnt["url"] . "filter_data/";
    }
    if ($this->auth->is_privileged($isDelete["privilege_key"], $this->load->get_var("can_delete"))) {
        $isAllowDelete = true;
    }
}
?>
<style type="text/css">
.custom_tooltip {
  position: relative;
  display: inline-block;
}
.custom_tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: white;
  border: 1px solid #bbb;
  color: black;
  text-align: left;
  border-radius: 6px;
  padding: 10px;
  position: absolute;
  z-index: 1;
  bottom: 100%;
  left: 50%;
  margin-left: -60px;
}
.custom_tooltip .tooltiptext::after { 
    content: ""; 
    position: absolute; 
    top: 100%; 
    left: 50%; 
    margin-left: -5px; 
    border-width: 6px; 
    border-style: solid; 
    border-color: #bbb transparent transparent 
          transparent; 
} 
.custom_tooltip:hover .tooltiptext {
  visibility: visible;
}
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3 class="project_head">
                <span class="text-semibold">
                    <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?>
                </span>
            </h3>

            <div class="project_head"  id="start_range_div">
                <div class="pro_head_check">
                    <label>Start Date Range:</label>
                </div>
                <div class="pro_fil_switch has-feedback has-feedback-right" id="start_range_field">
                    <input type="text" class="form-control daterange-basic" name="start_date_range" id="start_date_range" placeholder="Start Date Range">
                    <div class="form-control-feedback">
                        <i class="icon-calendar text-muted"></i>
                    </div>
                </div>
            </div>

            <?php if($isAllowEdit){ ?>
            <div class="project_head">
                <div class="pro_head_check">
                    <label class="control-label" for="filter_checkbox">View Archived:</label>
                </div>
                <div class="pro_fil_switch"> 
                    <div class="clearfix"></div>
                    <label class="switch">
                      <input type="checkbox" name="filter_checkbox" id="filter_checkbox" value="1">
                      <span class="slider round"></span>
                    </label>
                </div>
            </div>
        <?php } ?>

            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>

        <?php
        if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
            ?>
            <div class="heading-elements">
                <div class="heading-btn-group">
                    <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Project</a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>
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
                <p>Are you sure you want to remove project.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic pro-list-tbl-cls" cellspacing="0" width="100%">
        <?php if($isAllowEdit){ ?>
        <thead>
            <tr>
                <th>ID</th>
                <th>Project Name</th>
                <th>Start Date</th>
                <th>Client Name</th>
                <th>ETA</th>
                <th>Members</th>
                <th>Project Lead</th>
                <th>Actual Costing</th>
                <th>Ideal Costing</th>
                <th>Budget</th>
                <th>Create Date</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php }else{ ?>
        <thead>
            <tr>
                <th>ID</th>
                <th>Project Name</th>
                <th>Start Date</th>
                <th>Client Name</th>
                <th>ETA</th>
                <th>Members</th>
                <th>Project Lead</th>
                <th>Create Date</th>
                <th>Action</th>
            </tr>
        </thead>

    <?php } ?>
        <tbody></tbody>
    </table>
</div>
<!-- for datatable code -->

<!--Change Request popup modal-->
<div class="modal fade modal_password_cre cost-modal" role="dialog" id="cost_modal">
    <div class="modal-dialog cr-dialog" style="width: 710px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body" style="height: 500px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 cost-modal-body">
                </div>
            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->

<!-- load create member popup modal -->
<?php $this->load->view('project/member_popup'); ?>
<!-- End member popup modal -->

<!-- load create CRS popup modal -->
<?php $this->load->view('project/crs_modal'); ?>
<!-- End CRS popup modal -->
<script type="text/javascript">
var delete_user_id = null;
var delete_user_row = null;
var delete_table_select = null;
var all_user_list;
var isAllowEdit = "<?php echo $isAllowEdit; ?>";
var isAllowDelete = "<?php echo $isAllowDelete; ?>";
var load_actual_costs = "<?php echo $load_actual_costs; ?>";
var load_ideal_costs = "<?php echo $load_ideal_costs; ?>";
var load_crs_page = "<?php echo $load_crs_page; ?>";

$(document).ready(function () {
    (isAllowEdit) ? load_table() : viewLoadTable();
    
    //By clicking change filtering listing in all passwords and group
    $('body').on('change', '#filter_checkbox', function() {
        (isAllowEdit) ? load_table() : viewLoadTable();
    });

    //By change on date Range picker
    $('body').on('click', '.pro-list-date-filter', function() {
        (isAllowEdit) ? load_table() : viewLoadTable();
    });   

    function load_table(){
        var filter_checkbox = ($('#filter_checkbox').prop("checked") == true) ? (1) : '';
        var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val();
        var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val();
        var start_range = (start_range_val) ? (start_range_val) : '';
        var end_range = (end_range_val) ? (end_range_val) : '';
        var all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[9, "desc"]],
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('pro-list-tr');
            },
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                 "data": {"filter_checkbox": filter_checkbox,
                          "start_range": start_range,
                          "end_range": end_range,  
                        },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 10 ],className: "text-center",visible:false},
                           {"targets": [ 11 ],"orderable": false,className: "text-left","width": "8%"},
                           {"targets": [ 5, 7, 8 ],className: "text-center", "orderable": false},
                           {"targets": [ 0 ],className: "pro-list-rad-id"},
                           { "width": "13%", "targets": 0 },
                           { "width": "12%", "targets": 1 },
                           { "width": "10%", "targets": 2 },
                           { "width": "10%", "targets": 3 },
                           { "width": "10%", "targets": 4 },
                           { "width": "12%", "targets": 6, className: "text-center" },
                           { "width": "10%", "targets": 9 }
                          ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }                          
        });
        $('#all_user_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_user_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        //script for get change request details on caret arroe click
        $('#all_user_list tbody').on('click', '.pro-cr-arrow', function () {
            var pro_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_user_list.row( tr );
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else {// Open this row
                if (pro_id) {
                    var url = "<?php echo $get_project_crs; ?>";
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {pro_id: pro_id},
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...')
                        },
                        success: function (returnData) {
                            var store_record;
                            var edit_str;
                            var delete_str;
                            if (returnData) {
                                if (returnData.is_success) {
                                    var response = returnData.response;
                                    if (response && response.length > 0) {
                                        store_record = "<table class='table edit-prj-tble datatable-basic pro-list-tbl-cls pro-child-tr' id='pro-child-tr'>";
                                        response.forEach(function(e) {
                                            var name = e.name;
                                            var approved_date = moment(e.approved_date, "YYYY-MM-DD").format('DD MMM,YYYY');
                                            var expected_end_date = moment(e.expected_end_date, "YYYY-MM-DD").format('DD MMM,YYYY');
                                            var budget = e.budget;
                                            var status = (e.status == 1) ? ("Active") : 'Inactive';

                                            if(isAllowEdit){
                                                edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-cr-list' pro-id='"+e.pro_id+"' data-id= '"+e.id+"' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
                                            }
                                            if(isAllowDelete){
                                                delete_str = $delete_str = "<li><a href='' data-toggle='modal' data-target='#cr_delete_modal' title='Delete' data-popup='tooltip' class='crlist_delete_btn text-danger' data-id='" +e.id+ "'><i class='icon-bin font-lg'></i></a></li>";
                                            }
                                            var action = "<ul class='icons-list'>" +edit_str+delete_str+"</ul>"

                                           store_record += "<tr><td></td><td>"+name+"</td><td>"+approved_date+"</td><td></td><td>"+expected_end_date+"</td><td></td><td></td><td></td><td></td><td>"+budget+"</td><td>"+action+"</td></tr>";
                                        });

                                        store_record += "</table>";
                                    }
                                    row.child( store_record ).show();
                                    tr.addClass('shown');

                                    var closet_td = $('.pro-child-tr').closest('td');
                                    $(closet_td).css("padding", "0px 0px 3px 0px");
                                }else{
                                    show_stack('error',returnData.msg_string);
                                    setTimeout(function() {
                                       $('.alert.bg-danger').fadeOut();
                                    }, 7000);  
                                }
                            } else {
                                show_stack('error','Server encounter an error');
                                setTimeout(function() {
                                   $('.alert.bg-danger').fadeOut();
                                }, 7000);
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                            setTimeout(function() {
                               $('.alert.bg-danger').fadeOut();
                            }, 7000);
                        },
                        complete: function () {
                            waitingDialog.hide();
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            }
        });

        $("#priv_delete_modal button.confirm").on("click", function () {   
            if (typeof delete_user_id != "undefined" && delete_user_id != null && (typeof delete_user_row != "undefined" && delete_user_row != null) || (typeof delete_user_row1 != "undefined" && delete_user_row1 != null))
            {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){

                                if (returnData.is_success){
                                if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                    all_user_list.row(delete_user_row).remove().draw(false);
                                }
                                //all_user_list.draw();
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('error',returnData.msg_string);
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
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });

    }

    function viewLoadTable(){
        var filter_checkbox = ($('#filter_checkbox').prop("checked") == true) ? (1) : '';
        var start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val();
        var end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val();
        var start_range = (start_range_val) ? (start_range_val) : '';
        var end_range = (end_range_val) ? (end_range_val) : '';
        var all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            'iDisplayLength': 10,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[7, "desc"]],
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('pro-list-tr');
            },
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                 "data": {"filter_checkbox": filter_checkbox,
                          "start_range": start_range,
                          "end_range": end_range,  
                        },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 7 ],className: "text-center",visible:false},
                           {"targets": [ 8 ],"orderable": false,className: "text-left"},
                           {"targets": [ 5 ],className: "text-center"},
                           {"targets": [ 0 ],className: "pro-list-rad-id"}  
                          ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }                          
        });
        $('#all_user_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_user_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        //script for get change request details on caret arroe click
        $('#all_user_list tbody').on('click', '.pro-cr-arrow', function () {
            var pro_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_user_list.row( tr );
            if ( row.child.isShown() ) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            }else {// Open this row
                if (pro_id) {
                    var url = "<?php echo $get_project_crs; ?>";
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {pro_id: pro_id},
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...')
                        },
                        success: function (returnData) {
                            var store_record;
                            var edit_str;
                            var delete_str;
                            if (returnData) {
                                if (returnData.is_success) {
                                    var response = returnData.response;
                                    if (response && response.length > 0) {
                                        store_record = "<table class='table view-prj-tble datatable-basic pro-list-tbl-cls pro-child-tr' id='pro-child-tr'>";
                                        response.forEach(function(e) {
                                            var name = e.name;
                                            var approved_date = moment(e.approved_date, "YYYY-MM-DD").format('DD MMM,YYYY');
                                            var expected_end_date = moment(e.expected_end_date, "YYYY-MM-DD").format('DD MMM,YYYY');
                                            var budget = e.budget;
                                            var status = (e.status == 1) ? ("Active") : 'Inactive';

                                            if(isAllowEdit){
                                                edit_str = "<li><a title='Edit' data-popup='tooltip' class='edit-cr-list' pro-id='"+e.pro_id+"' data-id= '"+e.id+"' href='javascript:void(0);'><i class='icon-pencil7 theme-color'></i></a></li>";
                                            }
                                            if(isAllowDelete){
                                                delete_str = $delete_str = "<li><a href='' data-toggle='modal' data-target='#cr_delete_modal' title='Delete' data-popup='tooltip' class='crlist_delete_btn text-danger' data-id='" +e.id+ "'><i class='icon-bin font-lg'></i></a></li>";
                                            }
                                            var action = "<ul class='icons-list'>" +edit_str+delete_str+"</ul>"

                                           store_record += "<tr><td></td><td>"+name+"</td><td>"+approved_date+"</td><td></td><td>"+expected_end_date+"</td><td></td><td></td><td></td><td></td><td></td><td>"+action+"</td></tr>";
                                        });

                                        store_record += "</table>";
                                    }
                                    row.child( store_record ).show();
                                    tr.addClass('shown');

                                    var closet_td = $('.pro-child-tr').closest('td');
                                    $(closet_td).css("padding", "0px 0px 3px 0px");
                                }else{
                                    show_stack('error',returnData.msg_string);
                                    setTimeout(function() {
                                       $('.alert.bg-danger').fadeOut();
                                    }, 7000);  
                                }
                            } else {
                                show_stack('error','Server encounter an error');
                                setTimeout(function() {
                                   $('.alert.bg-danger').fadeOut();
                                }, 7000);
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                            setTimeout(function() {
                               $('.alert.bg-danger').fadeOut();
                            }, 7000);
                        },
                        complete: function () {
                            waitingDialog.hide();
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            }
        });
    }

    //starting Date Range filter
    $(document).on('focus',"#start_date_range", function(){
        $('.monthselect').addClass("form-control");
        $(this).daterangepicker({
            showDropdowns: true,
            drops: 'left',
            opens: 'center',
            applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
            locale: {
                format: 'DD-MM-YYYY',
                cancelLabel: 'Clear',
            },
        });
        $('.monthselect').addClass("form-control");
        $(this).on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
            $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
            $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
            (isAllowEdit) ? load_table() : viewLoadTable();
        });
    });
    //month and year dropdown list add class
    $('body').on('click', '#start_date_range', function() {
        $(".monthselect").addClass("form-control");
        $(".yearselect").addClass("form-control");
    });
});

$( document ).ready(function() {
    $(function() {
        $(".cr-popup-form").validate({
          errorClass: 'validation-error-label',
          successClass: 'validation-valid-label',
          validClass: "validation-valid-label",
          highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
          },
          unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
          },  
          rules: {
            name: "required",
            approved_date: "required",
            expected_end_date: "required",
            budget: {
                required: true,
                digits: true,
            },
          },
          messages: {
            name: "Please enter CR name",
            approved_date: "Please enter approved date",
            expected_end_date: "Please enter expected end date",
            budget: {
                required: "Please enter budget",
                digits: "Enter only numeric value",
            },
          },
          errorPlacement: function(error, element) {
            error.insertAfter(element);
          },
          submitHandler: function(form) {
            var pass_url;
            var pass_data;
            var form_name = $(form).find('#cr_submit').attr('name');
        
            if(form_name == "edir_cr_submit"){
                pass_url = '<?php echo $put_cr; ?>';
                pass_data = new FormData(form);
                pass_data.append('pro_id', project_id);
                pass_data.append('cr_id', cr_id);
                pass_data.append('doc_cr_ids', doc_cr_ids);
            }
            $.ajax({
              url: pass_url,
              type: 'POST',
              data: pass_data,
              dataType: "json",
              contentType:false,
              cache:false,
              processData:false,
                beforeSend: function () {
                  $('#cr_submit').attr('disabled', 'disabled');
                  $('#cr-btn-loader').show();
                },
                success: function(returnData) {
                    $("#body").removeClass("modal-open-custom");
                    $('#cr_create_modal').modal('toggle');
                    $(".modal-backdrop").remove();
                    if (returnData.is_success) {
                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 7000);
                       setTimeout(function(){location.reload();},3000);
                    } else {
                        show_stack('error',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-danger').fadeOut();
                        }, 7000);
                    }
                },
                complete: function () {
                  $("#cr_submit").removeAttr("disabled");
                  $('#cr-btn-loader').hide();
                }           
            });
          }
        });
    });
});

//Actual costing open modal
$('body').on('click', '.act-cost-list', function() {
    waitingDialog.show('Please Wait...');
    var proId = $(this).attr("pro-id");
    var pro_para = {'is_index': true, 'pro_id': proId}
     $(".cost-modal-body").load(load_actual_costs, {'pro_para':pro_para}, function(data, status, jqXGR) { 
        waitingDialog.hide();
        $("#cost_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $("#body").addClass("modal-open-custom");
    }); 
});

//Ideal costing open modal
$('body').on('click', '.ideal-cost-list', function() {
    waitingDialog.show('Please Wait...');
    var proId = $(this).attr("pro-id");
    var pro_para = {'is_index': true, 'pro_id': proId}
     $(".cost-modal-body").load(load_ideal_costs, {'pro_para':pro_para}, function(data, status, jqXGR) { 
        waitingDialog.hide();
        $("#cost_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $("#body").addClass("modal-open-custom");
    }); 
});
</script>
<!-- /for datatable code -->