<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $allow_update = FALSE;
    $allow_insert = FALSE;
    $allow_view = FALSE;
    
    $post_link = NULL;
    $put_link = NULL;
    $delete_link = NULL;
    $profile_link = NULL;
    $filter_sal_btn = "";
    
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
        $export_excel = $cnt["url"] . "export_excel/";
        $get_user_details = $cnt["url"] . "get_user_details/";
        $send_email_url = $cnt["url"] . "send_email/";
        $get_aws_file = $cnt["url"] . "get_sal_slip/";
    }
    
    $req_view_month = $output_data['req_view_month'];
    $req_view_year = $output_data['req_view_year'];
    $department = $output_data['department'];
    $user_group = $output_data['designation'];
    $user_account = $output_data['user_account'];
    $user_is_active = $output_data['is_active'];
    $user_is_block = $output_data['is_block'];
    
    $user_list = get_user_active_short_list();
    $department_list = get_department_list();
    $get_designation_list = get_designation_list();
    $current_session = $this->session->userdata('user_session');
    $current_user_id = $current_session['user_id'];
    ?>
<style type="text/css">
    .sal-radio-filter{
        margin-top: 10px;
        border: 1px solid #ddd;
        border-radius: 3px;
        padding: 7px 12px;
        margin-left: 10px;
        margin-right: 10px;
        width: 20% !important;
    }
    .pay-slip-filter-panel{
        padding-top: 7px;
        padding-bottom: 0px;
    }
    .filter-sal-btn{
        margin-top: -16px;
    }
    .sal-fil-reset{
        color: #1E88E5;
        font-size: 11px;
        display: block;
        text-align: right;
        padding-right: 7px;
        margin-top: -11px;
    }
    #email-list-ol{
        width: fit-content;
        margin: 0 auto;
        display: block;
    }
</style>
<?php 
    if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
        $allow_update = TRUE;
        $filter_sal_btn = "filter-sal-btn";
        $get_aws_file = $cnt["url"] . "get_aws_file/";
    }
    if($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))){
        $allow_insert = TRUE;
        $filter_sal_btn = "filter-sal-btn";
    }
    if($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))){
        $allow_view = TRUE;
    }    
    ?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) { ?>     
            <button class="btn theme-bg-color btn-labeled export-btn-slip" style="float: right;"><b><i class="icon-file-excel"></i></b> Export as Excel</button>
            <?php } ?>
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>    
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="panel-body pay-slip-filter-panel">
    <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
        <div class="salary_generate_div">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <?php if ($is_admin || $allow_update || $allow_insert) {
                            ?>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="user_account">User Account:</label>
                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                <option value='' selected='selected'>All</option>
                                <?php
                                    if (isset($user_list) && !empty($user_list)) {
                                            foreach ($user_list as $user) {
                                                echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                            }
                                        }?>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="department">Department:</label>
                            <select class="select2_group select form-control has-required" name="department" id="department" data-placeholder="All">
                                <option value='' selected='selected'>All</option>
                                <?php
                                    if (isset($department_list) && !empty($department_list)) {
                                            foreach ($department_list as $dept) {
                                                echo "<option " . ((isset($department) && intval($department) == intval($dept['dept_id'])) ? "selected='selected'" : "") . "value='" . $dept['dept_id'] . "'>" . ucwords($dept['dept_name']) . "</option>";
                                            }
                                        }?>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="department">Designation:</label>
                            <select class="select2_group select form-control has-required" name="designation" id="designation" data-placeholder="All">
                                <option value='' selected='selected' >All</option>
                                <?php
                                    if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
                                            foreach ($get_designation_list as $desg_key => $desg_value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
                                            }
                                    
                                        }
                                        ?>
                            </select>
                        </div>
                        <?php }?>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="req_view_month">Month:</label>
                            <input type="text" class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM" autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="req_view_month">Year:</label>
                            <input type="text" class="form-control has-required" id="req_view_year" name="req_view_year" value="<?php echo $req_view_year; ?>" placeholder="YYYY" autocomplete="off">
                        </div>
                        <?php    
                            if ($allow_view && !$allow_update && !$allow_insert) {
                            ?>    
                        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12 <?php echo $filter_sal_btn; ?>" style="margin-top:-4px;">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary sal-fil-submit" >View</button>
                        </div>
                        <?php  } ?>
                    </div>
                    <?php if ($is_admin || $allow_update || $allow_insert) { ?> 
                    <div class="form-group" style="margin-top: -10px;">
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 sal-radio-filter">
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                            <input type="radio" <?=($_GET['is_active']=="1" ? 'checked="checked"' : '')?> name="is_active" id="is_active" class="styled1" value="1"> <span class="convText">Active </span>
                            </label>
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                            <input type="radio" <?=($_GET['is_active']=="0" ? 'checked="checked"' : '')?> name="is_active" id="is_active" class="styled1" value="0"><span class="convText"> Inactive </span>
                            </label>
                            <a href="javascript:void(0);" class="sal-fil-reset" id="ac-in-reset">Clear</a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 sal-radio-filter">
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                            <input type="radio" <?=($_GET['is_block']=="1" ? 'checked="checked"' : '')?> name="is_block" id="is_block" class="styled1" value="1"> <span class="convText">Block </span>
                            </label>
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                            <input type="radio"  <?=($_GET['is_block']=="0" ? 'checked="checked"' : '')?> name="is_block" id="is_block" class="styled1" value="0"><span class="convText"> Unblock </span>
                            </label>
                            <a href="javascript:void(0);" class="sal-fil-reset" id="bl-unbl-reset">Clear</a>
                        </div>
                        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12 <?php echo $filter_sal_btn; ?>">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary sal-fil-submit" >View</button>
                        </div>
                    </div>
                    <?php  } ?>    
                </div>
            </div>
        </div>
    </form>
    <div class="clearfix"></div>
</div>
<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>User Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Month</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if (isset($output_data, $output_data["salary_data"]) && !empty($output_data["salary_data"]) && count($output_data["salary_data"]) > 0) {


                    foreach ($output_data["salary_data"] as $key => $value) {
                        $sal_id = $send_email_link = $send_email_td = $current_user_id = $view_link_td = $salm_aws_folder = $salm_aws_sal_slip = NULL;
                        $desination_path = $aws_path = NULL;

                        $current_user_id = $current_session['user_id'];
                        $name = explode(" ", $value["salm_employee_name"]);
                        $first_name = ucfirst($name[0]);
                        $last_name = ucfirst($name[1]);
                        $sal_id = $value["id"];
                        $salm_aws_folder = $value["salm_aws_folder"];
                        $salm_aws_sal_slip = $value["salm_aws_sal_slip"];
                
                        $desination_path = $this->config->item("user_documents_path") . $value["salm_year_id"] . "/" . $value["salm_month_id"] . "/" . $value["uacc_id"] . "-" . $first_name . "-" . $last_name . ".pdf";

                        if($salm_aws_folder && $salm_aws_sal_slip){
                            $aws_path = $get_aws_file.$sal_id;
                        }

                        if (file_exists($desination_path) || $aws_path) {

                            if($is_admin || !$allow_insert || ($allow_insert && $value["uacc_id"] == $current_user_id)){

                                if($aws_path){
                                    $view_link_td = "<li><a title='View' data-popup='tooltip' class='pdfUrlPass' data-link='" . $aws_path . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
                                }else{
                                    
                                    $view_link = base_url() . $desination_path;
                                    $view_link_td = "<li><a title='View' data-popup='tooltip' class='pdfUrlPass' data-link='" . $view_link . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
                                }
                            }

                            if($allow_insert || $allow_update){
                                $send_email_td = "<li><a title='Send' data-popup='tooltip' class='send_pdf_email' data-user='" . $value["uacc_id"] . "' data-id='" . $value["id"] . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";
                            }
                            echo '<tr data-id="' . $value["uacc_id"] . '">';
                            echo "<td>" . $value["salm_employee_name"] . "</td>";
                            echo "<td>" . $value["dept_name"] . "</td>";
                            echo "<td>" . $value["desg_name"] . "</td>";
                            echo "<td>" . $value["salm_month_year_title"] . "</td>";
                            echo "<td class='text-center'><ul class='icons-list'>" . $view_link_td . $send_email_td. "</ul></td>";
                            echo '</tr>';
                        }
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
            "order": [[0, "asc"]],
            'iDisplayLength': -1,
            columnDefs: [{orderable: false, targets: [4]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
    
        $("#req_view_month").datetimepicker({
            format: 'MM',
            useCurrent: false
        });
        $("#req_view_year").datetimepicker({
            format: 'YYYY',
            useCurrent: false
        });
    
    });
    
    //Open pdf file to new tab
    $('body').on('click', '.pdfUrlPass', function() {
        var url = $(this).attr("data-link");
        if(url){
            window.open(url, "_blank");
        }else{
            show_stack('error','Pdf file not found');
        }
    });
    
    //on click add attribute to export button
    $('body').on('click', '.export-btn-slip', function() {
        var month = $("#req_view_month").val();
        var year = $("#req_view_year").val();
        var link = "<?php echo $export_excel; ?>";
        var export_link = link+"?req_view_month="+month+"&req_view_year="+year;
        location.href = export_link;
    });
    
    //Click on Reset button of Active-Inactive Button
    $('body').on('click', '#ac-in-reset', function() {
        $("[name='is_active']").prop("checked", false);
    });
    //Click on Reset button of block-unblock Button
    $('body').on('click', '#bl-unbl-reset', function() {
        $("[name='is_block']").prop("checked", false);
    });

    //On click send email icon email send
    $(".send_pdf_email").on("click", function () {
        var pdf_uacc_id = $(this).attr("data-user");
        var salary_id = $(this).attr("data-id");
        if(pdf_uacc_id && salary_id){
            get_user_email_details(pdf_uacc_id, salary_id);
        }else{
            show_stack('error', "Required parameter not found");
        }
    });

    //Send pay slip on email
    async function get_user_email_details(pdf_uacc_id, salary_id){
        if(pdf_uacc_id){
            $.ajax({
                url: "<?php echo $get_user_details; ?>",
                type: "POST",
                data: {uacc_id: pdf_uacc_id},
                cache: false,
                async: true,
                beforeSend: function () {
                    //waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if(returnData.is_success){
                        var company_email = personal_email = company_email_data = personal_email_data = "";
                        var get_response = returnData.response;
                        company_email = get_response.uacc_email;
                        personal_email = get_response.uacc_personal_email;
                        if(company_email){
                            company_email_data = "<li class='text-bold'>"+get_response.uacc_email+"</li>";
                        }
                        if(personal_email){
                            personal_email_data = "<li class='text-bold'>"+get_response.uacc_personal_email+"</li>";
                        }

                        swal({
                            title: "Are you sure send pay slip on email ?",
                            text: "This pay slip send on below email id<br/><ol id='email-list-ol' type='i'>"+company_email_data+personal_email_data+"</ol>",
                            html: true,
                            type: "success",
                            showCancelButton: true,
                            confirmButtonColor: "#28a745",
                            confirmButtonText: "Yes",
                            cancelButtonText: "Cancel",
                            closeOnConfirm: false,
                        },
                        function(param){
                            if(param == false){
                                return false;
                            }

                            $(".sweet-alert").hide();
                            $(".sweet-alert").remove();
                            $(".sweet-overlay").css("display", "");
                            $("#body").removeClass("stop-scrolling");
                            waitingDialog.show('Please Wait...');

                            var pageURL = $(location).attr("href");
                            pageURL =  encodeURIComponent(pageURL);
                            var send_email_url = "<?php echo $send_email_url; ?>";
                            var email_url = send_email_url+"?sal_id="+salary_id+"&company_email="+company_email+"&personal_email="+personal_email+"&redirect_url="+pageURL;
                            location.href = email_url;
                        });
                    }else{
                        show_stack('error', returnData.msg_string);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error', 'Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        }
    }
</script>
<!-- /for datatable code -->