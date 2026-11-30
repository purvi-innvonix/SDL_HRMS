<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $req_month = "";
    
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
        $appraisal_year = $output_data['appraisal_year'];
        $req_month = (isset($_GET['next_incre_month'])) ? $_GET['next_incre_month'] : "";
    }
    ?>
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/appraisal-style.css';?>">   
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
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="page-header page-header-default">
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
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New  <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></a>
            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="panel-body padding-tb-10 appraisal-main-page-filter">
    <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
        <div class="quarter_filter_div">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 hed-fil-cls">
                    <div class="form-group" id="apl-main-filter-div">
                        <label class="control-label col-lg-1 col-md-2 col-sm-6 col-xs-12 text-right" for="app_type">Type:</label>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <select class="select2_group select form-control has-required" name="app_type" id="app_type" data-placeholder="All">
                                <option value="">All</option>
                                >
                                <option value="1" <?php if( (isset($_GET['app_type']) && $_GET['app_type'] == 1)) echo 'selected';  ?> >Next Increment</option>
                                <option value="2" <?php if(isset($_GET['app_type']) && $_GET['app_type'] == 2) echo 'selected'; ?> >Appraisal Given Month</option>
                            </select>
                        </div>
                        <label class="control-label col-lg-1 col-md-2 col-sm-6 col-xs-12 text-right" for="next_incre_month">Month:</label>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <input type="text" class="form-control mygroup" id="next_incre_month" name="next_incre_month" value="<?php echo $req_month; ?>" placeholder="MM" autocomplete=off ><span style="display: none;" id="closeico"></span>
                        </div>
                        <label class="control-label col-lg-1 col-md-2 col-sm-6 col-xs-12 text-right" for="req_year">Year:</label>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <select class="select2_group select form-control has-required mygroup" name="app_year" id="app_year" data-placeholder="YYYY">
                                <option value=''>Year</option>
                                <?php
                                    if (isset($app_year) && !empty($app_year)) {
                                        foreach ($app_year as $val) {
                                            $selected = '';
                                            if (trim($appraisal_year) == $val) {
                                                $selected = "selected";
                                            }
                                            echo "<option " . $selected . " value=' " . $val . " '>" . ucwords($val) . "</option>";
                                        }
                                    }
                                    ?>  
                            </select>
                        </div>
                        <label class="control-label">&nbsp;</label>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary">View</button>
                            <a href="<?php echo $cnt["url"]; ?>" class="btn btn-danger">Reset</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="clearfix"></div>
</div>
    <div class="row">
        <span id="custom_user_label">All Users:</span>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group" style="padding-left: 0px;margin-left: -5px;"> 
            <div class="clearfix"></div>
            <label class="switch custom-filter-app-div">
                <?php 
                    if((isset($_GET['all_u_list']) && $_GET['all_u_list'] == 1)){
                        $checked = "checked";
                    }else{
                        $checked = "";
                    }
                ?>
              <input type="checkbox" <?= $checked; ?> name="all_users_list" id="all_users_list" value="1">
              <span class="slider round"></span>
            </label>
        </div>
    </div>
<div class="row">
    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 per-appraisal-block">
        <div class="panel panel-white panel-height">
            <table id="all_user_list" class="table datatable-basic per-appraisal-list-tbl" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Current CTC ( ₹ )</th>
                        <th>Designation</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if (isset($output_data, $output_data["view_data"]) && !empty($output_data["view_data"]) && count($output_data["view_data"]) > 0) {
                            foreach ($output_data["view_data"] as $key => $value) {
                                $uacc_id = $title = $desg_name = $uacc_active = $inactive_class = NULL;
                                $uacc_id = $value["uacc_id"];
                                $uacc_active = $value["uacc_active"];
                                $uacc_ext_salary = $value["uacc_ext_salary"];
                                $title = ucfirst($value["first_name"]) . " " . ucfirst($value["last_name"]);
                                $desg_name = $value["desg_name"];
                                $temp_profile_link = $profile_link . $uacc_id."/emp_edit";
                                if(!$uacc_active){
                                    $inactive_class = "app-inac-user-row";
                                }
                                echo '<tr class="appraisal-table-main-list '.$inactive_class.'" data-id="' . $id . '" data-link="'. $edit_put_link .'" '.$edit_class. '>';
                                echo "<td class='list_appraisal_title'><a  data-id='".$uacc_id."' class='custom-arrow-link appraisal-arrow-expand-link' href='javascript:void(0)'><i class='custom-arrow-report appraisal-arrow-exp-icon icon-arrow-right22'></i></a><a target='_blank' href='" . $temp_profile_link . "'>" . $title . "</a></td>";
                                echo "<td >". number_format($uacc_ext_salary) . "</td>";
                                echo "<td>".$desg_name."</td>";
                                echo "<td>".$uacc_active."</td>";
                                echo '</tr>';
                            }
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 current-month-appraisal-block">
        <div class="panel panel-white panel-height">
            <div class="panel-heading app-panel-heading">
                <h6 class="panel-title"><?= $output_data["month_appraisal_user_data"]['month_string_format'] ?> Month Appraisal</h6>
            </div>
            <div class="panel-body app-panel-body">
                <div class="date-title text-center"><strong></strong></div>
                <div class="table-responsive">
                    <table class="table text-nowrap current-month-app-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Current CTC</th>
                                <th>Designation</th>
                            </tr>
                        </thead>    
                        <tbody>
                            <?php
                            unset($output_data["month_appraisal_user_data"]['month_string_format']);
                            if (isset($output_data, $output_data["month_appraisal_user_data"]) && !empty($output_data["month_appraisal_user_data"]) && count($output_data["month_appraisal_user_data"]) > 0) {
                                foreach ($output_data["month_appraisal_user_data"] as $key => $v) {
                                    $uacc_id = $title = $salary = $desg_name = NULL;
                                    $uacc_id = $v["uacc_id"];
                                    $salary = $v["uacc_ext_salary"];
                                    $title = ucfirst($v["first_name"]) . " " . ucfirst($v["last_name"]);
                                    $desg_name = $v["desg_name"];
                                    echo '<tr>';
                                    echo "<td>".$title."</td>";
                                    echo "<td> &#8377; " . number_format($salary) ."</td>";
                                    echo "<td>".$desg_name."</td>";
                                    echo '</tr>';
                                }
                            }else{
                                echo "<td class='text-center' colspan='3'>No any appraisal available</td>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- for datatable code -->
<script type="text/javascript" src="<?php echo base_url() . 'assets/js/validation/additional_methods.min.js'; ?>"></script>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    
    $(document).ready(function () {
        $("#next_incre_month").datetimepicker({
            format: 'MMMM',
            useCurrent: false
        });
    
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            responsive: true,
            "paging":   false,
            /*"scrollY":  "450px",
            "scrollCollapse": true,*/
            //orderable: false,
            "order": [[3, "ASC"]],
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search"
            },
            columnDefs: [{visible: false, targets: [3]}],
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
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

        //On click on caret and expand user appraisal data
        $('.per-appraisal-list-tbl tbody').on('click', '.appraisal-arrow-expand-link', function () {
            var uacc_id = $(this).attr('data-id');
            var tr = $(this).closest('tr');
            var row = all_user_list.row( tr );  
                if ( row.child.isShown() ) {
                    row.child.hide();
                    tr.removeClass('shown');
                }else {// Open this row
                    if (uacc_id) {
                        var url = "<?php echo $cnt["url"]; ?>" + "get_user_appraisal_details/";
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: {uacc_id: uacc_id},
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) {
                                var tr_str = "";
                                var store_record = "";
                                if (returnData) {
                                    if (returnData.is_success) {
                                        if (returnData.response) {
                                            $.each(returnData.response, function (i,v) {
                                                tr_str += v;
                                            });
                                            store_record = '<div class="panel-body appraisal-his-panel"><table class="table table-striped table-bordered dt-responsive all_report_tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th>Appraisal % / Amount</th><th>Old CTC</th><th>New CTC</th><th>Given Month</th><th>Next Appraisal</th><th>Appraisal Comment</th><th class="text-center">Action</th></tr></thead><tbody>'+tr_str+'</tbody></table></div>';
                                            row.child( store_record ).show();
                                            tr.addClass('shown');
                                        }    
                                    }
                                } else {
                                    show_stack('error','Server encounter an error');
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

        $('body').on('change', '#all_users_list', function() {
            var all_users_list_val = ($('#all_users_list').prop("checked") == true) ? (1) : '';
            var originalURL = window.location.href;  
            if(all_users_list_val){  
                if (originalURL.indexOf('?') > -1){
                   originalURL += '&all_u_list=1'
                }else{
                   originalURL += '?all_u_list=1'
                }
                window.location.href = originalURL;
            }else{
                var alteredURL = removeParam("all_u_list", originalURL);
                window.location.href = alteredURL;
            }
        });

        function removeParam(key, sourceURL) {
            var rtn = sourceURL.split("?")[0],
                param,
                params_arr = [],
                queryString = (sourceURL.indexOf("?") !== -1) ? sourceURL.split("?")[1] : "";
            if (queryString !== "") {
                params_arr = queryString.split("&");
                for (var i = params_arr.length - 1; i >= 0; i -= 1) {
                    param = params_arr[i].split("=")[0];
                    if (param === key) {
                        params_arr.splice(i, 1);
                    }
                }
                if (params_arr.length) rtn = rtn + "?" + params_arr.join("&");
            }
            return rtn;
        }

    });
    
    //on click row open new link expect last column, on last column click not work if allow to edit row
    $(document).ready(function(){
        $('#all_user_list tr').each(function(i,e){
            var is_data_link = $(e).attr('data-link');
            if (typeof is_data_link != "undefined" && is_data_link != null && is_data_link.length > 0){
                var is_data_id = $(e).attr('data-id');
                $(e).children('td:not(:last, :first)').click(function(){
                var inner_page_url = $(this).closest('tr').attr("data-link");
                    if(inner_page_url){
                        window.location = inner_page_url;
                    }              
                });
            }
        });
    });
    
    $(function() {
        $("#view_form").validate({
          rules: {
            app_type: "required",
            next_incre_month:{
                require_from_group: [1, '.mygroup'],
            },
            app_year:{
                require_from_group: [1, '.mygroup'],
            },
            groups: {
                mygroup: "next_incre_month app_year",
            },
          },
          messages: {
            app_type: "Please select type",
            next_incre_month: "Please select at least month or year",
            app_year: "Please select at least month or year",
          },
          errorPlacement: function(error, element) {
                /*if(element.attr("name") == "next_incre_month" || element.attr("name") == "app_year" ){
                    error.insertAfter(".hed-fil-cls");
                }else*/ if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                    error.appendTo( element.parent() );
                }else {
                    error.insertAfter(element);
                }
            },
        });
    }); 
    
    $(document).on('change blur', '#app_type', function(){
        var app_type = $('#app_type').val();
        if(app_type) {
            $('#app_type-error').remove();
        }
    });

    $(document).on('change blur', '#app_year', function(){
        var app_year = $('#app_year').val();
        if(app_year) {
            $('#app_year-error').remove();
            $('#next_incre_month-error').remove();
        }
    });

    $(document).on('click', '#closeico', function(){
        $("#next_incre_month").val("");
        $("#closeico").hide();
        //$("#next_incre_month").focus();
    });

    $("#next_incre_month").on("dp.change", function (e) {
        var month_val = $("#next_incre_month").val();
        if(month_val){
            $("#closeico").show();
        }else{
            $("#closeico").hide();
        }
    });
</script>
<!-- /for datatable code -->