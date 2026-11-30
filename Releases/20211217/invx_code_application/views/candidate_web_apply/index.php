<?php
// Created By: Chetan Kukadiya
// Date: 21-09-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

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

    $post_link = $cnt["url"] . "/post";
	$delete_link = $cnt["url"] . "/delete/";
	$filter_link = $cnt["url"] . "/filter_data/";
    $web_applicant_send_email = $cnt["url"] . "/selected_candidate_send_email/";
    $web_send_cronMail = base_url() . "candidate/web_email";
}
$apply_for_list = get_apply_for_list();
?>
<style>
/* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }

    /* End slider */
</style>
<!-- Modal -->
<div class="modal fade" id="myModal" class="my-leave-modal" role="dialog">
    <div class="modal-dialog modal-sm">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title" style="text-transform: capitalize;">Applicant Information</h4>
            </div>
            <hr style="margin-bottom: 0;">
            <div class="modal-body">
                <div class="panel panel-body no-border no-padding">
                    <div class="form-group">
                        <span class="text-semibold">Status:</span>
                        <span class="pull-right-sm" id="modal_canda_status"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Full Name:</span>
                        <span class="pull-right-sm" id="modal_full_name"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Position Applied For:</span>
                        <span class="pull-right-sm" id="modal_apply_for"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Email:</span>
                        <span class="pull-right-sm" id="modal_email"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Contact Number:</span>
                        <span class="pull-right-sm" id="modal_contact_number"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Interview Date:</span>
                        <span class="pull-right-sm" id="modal_interview_date"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Interview Time:</span>
                        <span class="pull-right-sm" id="modal_interview_time"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Current Location:</span>
                        <span class="pull-right-sm" id="modal_current_location"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Experience:</span>
                        <span class="pull-right-sm" id="modal_experience"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Current CTC:</span>
                        <span class="pull-right-sm" id="modal_canda_current_ctc"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Expected CTC:</span>
                        <span class="pull-right-sm" id="modal_canda_expected_ctc"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Notice Period:</span>
                        <span class="pull-right-sm" id="modal_notice_period"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Linkedin Profile:</span>
                        <span class="pull-right-sm" id="modal_linkedin_profile"></span>
                    </div>
                    <!-- <div class="form-group">
                        <span class="text-semibold">Github Profile:</span>
                        <span class="pull-right-sm" id="modal_github_profile"></span>
                    </div> -->
                    <div class="form-group media">
                        <span class="text-semibold media-left">Message:</span>
                        <span class="media-body text-right" id="modal_message"></span>
                    </div>
                    <div class="form-group media">
                        <span class="text-semibold media-left">Comments:</span>
                        <span class="media-body text-right" id="modal_canda_comments"></span>
                    </div>
                    <div class="form-group">
                        <span class="text-semibold">Apply Date:</span>
                        <span class="pull-right-sm" id="modal_apply_date"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('body').addClass('sidebar-xs');
</script>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <?php //if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) { ?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <button id="filter_status" class="user_filter can_btn" title="FILTER" type="button"><i class="glyphicon glyphicon-filter can_fil"></i></button>
        <?php if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) { ?>        
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ucwords($cnt["full_title"]) ?></a>
                <a href="" class="btn theme-bg-color btn-labeled send_email_btn"data-toggle="modal" data-target="#priv_email_temp_modal"  data-popup="tooltip"><b><i class="icon-mail5"></i></b>Send Mail</a>
        <?php } ?>        
            </div>
        </div>
        <?php //} ?>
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
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!--Email templates modal-->
<div class="modal fade" role="dialog" id="priv_email_temp_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title">Send Email</h4></center>
            </div>
            <div class="modal-body">
                <div class="result" id="table_result">

                </div>
                <form id="form_popup_email_temp" method="post" class="form-horizontal steps-validation">
                    <div class="form-group" id="Assign">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="email_temp_select">Email Template: *</label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <select class="select2_group select form-control has-required" name="email_temp_select" id="email_temp_select" data-placeholder="Select Email Template" required>
                                <option value='' selected='selected'>Select Email Template</option>
                                <?php  
                            if (isset($output_data['email_template_list']) && !empty($output_data['email_template_list'])) {

                            foreach($output_data['email_template_list'] as $carr) { ?>
                                <option value="<?php echo $carr['emat_id'] ?>"<?php 
                                    if($carr['emat_id'] == $get_apply_for) { 
                                    echo " selected"; 
                                    } ?>><?php echo ucwords($carr['emat_email_subject']); ?></option>
                            <?php } 

                            }
                                    ?>
                            </select>
                            <?php echo form_error('email_temp_select'); ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn email_temp_close" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary Save email_temp_send">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="clearfix"></div>
    <div class="panel-body no-padding pt-10 web_applicant_filter_div">
        <div class="panel-heading padding-tb-0" >
            <ul class="nav">
                <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                            <input type="hidden" name="tab" value="2">
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="canda_apply_for">Position Applied For:</label>
                                <select required="required" class="select" data-placeholder="All" name="canda_apply_for" id="canda_apply_for">
                                <option selected='selected'>All</option>
                                <?php
                                if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
                                	$user_group = set_value('canda_apply_for');
                                	if (!isset($user_group) || empty($user_group)) {
                                		$user_group = ($is_update ? $update_data['canda_apply_for'] : NULL);
                                	}
                                	foreach ($apply_for_list as $key => $value) {
                                		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['car_id'])) ? "selected='selected'" : "") . "value='" . $value['car_id'] . "'>" . $value['car_name'] . "</option>";
                                	}
                                }
                                ?>
                                </select>
                            </div>

                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="req_view_month">Schedule Interview From Date:</label>
                                <input type="text" class="form-control has-required" id="from_date" name="from_date" value="" placeholder="DD-MM-YYYY" autocomplete="off">
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="req_view_month">Schedule Interview To Date:</label>
                                <input type="text" class="form-control has-required" id="to_date" name="to_date" value="" value="" placeholder="DD-MM-YYYY" autocomplete="off">
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="status">Receive Experience From Year:</label>
                                <select class="select" data-parsley-required-message="Please select experience year" data-placeholder="Year" name="canda_relevant_exp_year_from" id="canda_relevant_exp_year_from">
                                    <option selected='selected'>Year</option>
                                    <?php
                                    $designation_list = $this->config->item("app_settings_3");
                                    if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                    	$user_group = set_value('canda_relevant_exp_year_from');
                                    	if (!isset($user_group) || empty($user_group)) {
                                    		echo $user_group = ($is_update ? $update_data['canda_relevant_exp_year_from'] : NULL);
                                    	}
                                    	foreach ($designation_list as $key => $value) {
                                    		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                    	}
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="status">Receive Experience To Year:</label>
                                <select class="select" data-parsley-required-message="Please select experience month" data-placeholder="Year" name="canda_relevant_exp_year_to" id="canda_relevant_exp_year_to">
                                    <option selected='selected'>Year</option>
                                    <?php
                                    $designation_list = $this->config->item("app_settings_3");
                                    if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                    	$user_group = set_value('canda_relevant_exp_year_to');
                                    	if (!isset($user_group) || empty($user_group)) {
                                    		$user_group = ($is_update ? $update_data['canda_relevant_exp_year_to'] : NULL);
                                    	}
                                    	foreach ($designation_list as $key => $value) {
                                    		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                    	}
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group">
                                <label class="control-label" for="status">Status:</label>
                                <select class="select" data-parsley-required-message="Please select status" data-placeholder="Status" name="canda_status" id="canda_status">
                                    <option selected='selected'>Status</option>
                                    <?php
                                    $applicant_status_list = $this->config->item("applicant_status");
                                    if (isset($applicant_status_list) && !empty($applicant_status_list) && count($applicant_status_list) > 0) {
                                        $user_group = set_value('canda_status');
                                        if (!isset($user_group) || empty($user_group)) {
                                            echo $user_group = ($is_update ? $update_data['canda_status'] : NULL);
                                        }
                                        foreach ($applicant_status_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group web_applicant_sub_filter">
                                <label class="control-label" for="status">From:</label>
                                <div class="clearfix"></div>
                                <div class="multi-select-full">
                                    <select class="multiselect" data-placeholder="All" name="canda_is_website" id="canda_is_website" multiple>
                                        <option value="1" selected>From Website</option>
                                        <option value="0" selected>From NIMS</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group web_applicant_sub_filter">
                                <label class="control-label" for="status">Now Experience From Year:</label>
                                <select class="select" data-parsley-required-message="Please select experience year" data-placeholder="Year" name="canda_now_exp_year_from" id="canda_now_exp_year_from">
                                    <option selected='selected'>Year</option>
                                <?php 
                                    for($i=0; $i<=20; $i++){
                                        echo "<option value=".$i.">".$i."</option>";
                                    }
                                ?> 
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 form-group web_applicant_sub_filter">
                                <label class="control-label" for="status">Now Experience To Year:</label>
                                <select class="select" data-parsley-required-message="Please select experience month" data-placeholder="Year" name="canda_now_exp_year_to" id="canda_now_exp_year_to">
                                    <option selected='selected'>Year</option>
                                <?php 
                                    for($i=1; $i<=20; $i++){
                                        echo "<option value=".$i.">".$i."</option>";
                                    }
                                ?> 
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mb-10 web_applicant_sub_filter">
                                <label class="control-label hidden-xs" for="status">&nbsp;</label>
                                <div class="clearfix"></div>
                                <label class="btn btn-primary" id="apply_filter">View</label>
                                <a href="javascript:void(0);" class="btn btn-danger can_fil_reset">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>
            </ul>
        </div>
    </div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th><input type="checkbox" id="selectall" /></th>
                <th>Full Name</th>
                <th>Contact Details</th>
                <th>Apply For</th>
                <th>Apply Date</th>
                <th>Experience</th>
                <th>Interview Date/Time</th>
                <th>Status</th>
                <th>Action</th>
                <th>Create Date</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
<script type="text/javascript" src="<?php echo base_url() . '/assets/limitless_1/js/plugins/tables/datatables/extensions/jszip/jszip.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . '/assets/limitless_1/js/plugins/tables/datatables/extensions/pdfmake/pdfmake.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . '/assets/limitless_1/js/plugins/tables/datatables/extensions/pdfmake/vfs_fonts.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . '/assets/limitless_1/js/plugins/tables/datatables/extensions/buttons.min.js'; ?>"></script>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;

    $(document).ready(function () {
        load_datatable();

        $("#from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            useCurrent:false,
        });
        $("#to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            useCurrent:false,
        });

        $('#from_date').on("dp.change", function (e) {
            if($.trim($(this).val()) != ""){
                $('#to_date').data("DateTimePicker").minDate(e.date);
            }
        });
        $('#to_date').on("dp.change", function (e) {
            if($.trim($(this).val()) != ""){
                $('#from_date').data("DateTimePicker").maxDate(e.date);
            }
        });

        $(document).on('click', '#apply_filter', function(){
            load_datatable();
        });
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && (typeof delete_user_row != "undefined" && delete_user_row != null) || (typeof delete_user_row1 != "undefined" && delete_user_row1 != null)){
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
                                load_datatable();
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
            var data = $this.attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0){
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });

        $(document).on('click', '.mymodal', function(){
            $("#modal_full_name").text($(this).attr("data-full_name"));
            $("#modal_email").text($(this).attr("data-email"));
            $("#modal_contact_number").text("+91"+$(this).attr("data-contact_number"));
            $("#modal_apply_for").text($(this).attr("data-apply_for"));
            $("#modal_gender").text($(this).attr("data-gender"));
            $("#modal_interview_date").text($(this).attr("data-interview_date"));
            $("#modal_interview_time").text($(this).attr("data-interview_time"));
            $("#modal_current_location").text($(this).attr("data-current_location"));
            $("#modal_experience").text($(this).attr("data-experience"));
            $("#modal_notice_period").text($(this).attr("data-notice_period"));
            $("#modal_message").text($(this).attr("data-message"));
            $("#modal_linkedin_profile").text($(this).attr("data-linkedin_profile"));
            $("#modal_github_profile").text($(this).attr("data-github_profile"));
            $("#modal_apply_date").text($(this).attr("data-apply_date"));
            $("#modal_canda_current_ctc").text($(this).attr("data-current_ctc"));
            $("#modal_canda_expected_ctc").text($(this).attr("data-expected_ctc"));
            $("#modal_canda_comments").text($(this).attr("data-comments"));
            $("#modal_canda_status").text($(this).attr("data-status"));

        });
    });

$(document).on("click", "#selectall", function () {
    $(".case").prop('checked', $(this).prop("checked"));
    $('#selectall').uniform();
    $('.case').uniform();
});

$(document).on("click", ".case", function () {
    if(false == $(this).prop("checked")){
        $("#selectall").prop('checked', false); 
        $('#selectall').uniform();
        $('.case').uniform();
    }
    if ($('.case:checked').length == $('.case').length ){
        $("#selectall").prop('checked', true);
        $('#selectall').uniform();
        $('.case').uniform();
    }
});

    function load_datatable(){
        canda_apply_for = $('#canda_apply_for').val();
        from_date = $('#from_date').val();
        to_date = $('#to_date').val();
        canda_relevant_exp_year_from = $('#canda_relevant_exp_year_from').val();
        canda_relevant_exp_year_to = $('#canda_relevant_exp_year_to').val();
        canda_status = $('#canda_status').val();
        canda_is_website = $('#canda_is_website').val();
        canda_now_exp_year_from = $('#canda_now_exp_year_from').val();
        canda_now_exp_year_to = $('#canda_now_exp_year_to').val();

        $('#canda_relevant_exp_year_to').parent().find('span.text-danger').remove();
        if(parseInt(canda_relevant_exp_year_from) > parseInt(canda_relevant_exp_year_to)){
            $('#canda_relevant_exp_year_to').parent().append('<span class="text-danger">Please select experience to year greater than or equal to from year</span>');
            return false;
        }

        $('#canda_now_exp_year_to').parent().find('span.text-danger').remove();
        if(parseInt(canda_now_exp_year_from) > parseInt(canda_now_exp_year_to)){
            $('#canda_now_exp_year_to').parent().append('<span class="text-danger">Please select experience to year greater than or equal to from year</span>');
            return false;
        }

        var all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
            "processing": true,
            "serverSide": true,
            "order": [[9, "desc"]],
            "displayLength": 50,
            "lengthMenu": [[10, 20, 50, 100, 500, -1], [10, 20, 50, 100, 500, "All"]],
            "destroy":true,
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data":{
                    "canda_apply_for": canda_apply_for,
                    "from_date": from_date,
                    "to_date": to_date,
                    "canda_relevant_exp_year_from": canda_relevant_exp_year_from,
                    "canda_relevant_exp_year_to": canda_relevant_exp_year_to,
                    "canda_status": canda_status,
                    "canda_is_website": canda_is_website,
                    "canda_now_exp_year_from": canda_now_exp_year_from,
                    "canda_now_exp_year_to": canda_now_exp_year_to,
                },
            },
            "columnDefs": [{"targets": [ 0,3,5,7],"orderable": false,className: "text-center"},{"targets": [ 8 ],"orderable": false},{"targets": [ 9 ],visible:false},{"targets": [ 4,7 ],className: "web_interview_date_display"},{"targets": [ 8 ],className: "web_table_action_td"}],
            buttons: {            
                dom: {
                    button: {className: 'btn btn-default'}
                },
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: 'Applicant',
                        text: 'Excel',
                        exportOptions: { columns: [ 1,2,3,4,5,6] },
                    },
                    {
                        extend: 'csvHtml5',
                        title: 'Applicant',
                        text: 'CSV',
                        exportOptions: { columns: [ 1,2,3,4,5,6] },
                    },
                    {
                        extend: 'pdfHtml5',
                        title: 'Applicant',
                        text: 'PDF',
                        //orientation: 'landscape', // portrait or landscape
                        //pageSize: 'LEGAL', // A4, LEGAL
                        exportOptions: { columns: [ 1,2,3,4,5,6] },
                    },
                ]
            },
            "drawCallback": function( settings ) {
                $("#selectall").prop('checked', false);
                $('#selectall').uniform();
                $('.case').uniform();
            }
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }
</script>
<!-- /for datatable code -->

<script type="text/javascript">

    $( document ).ready(function() {
        $(".send_email_btn").click(function(){
            var get_checked_id = [];
            var store_checked_id = [];
            $.each($("input[name='case']:checked"), function(){            
                get_checked_id.push($(this).val());
            });
            store_checked_id = get_checked_id.join(", ");

            if(store_checked_id.length === 0){
                show_stack('error','Please select row before click send email');
                return false;
            }
        });
    });

    $( document ).ready(function() {
        $(".email_temp_send").click(function(){
            var currentIndex_valid = $(".steps-validation").valid();
            if(currentIndex_valid){
                var get_checked_id = [];
                var store_checked_id = [];
                $.each($("input[name='case']:checked"), function(){            
                    get_checked_id.push($(this).val());
                }); 
                store_checked_id = get_checked_id.join(", ");
                var email_temp_id = $( "#email_temp_select option:selected" ).val();

                    if (typeof store_checked_id != "undefined" && store_checked_id != null && typeof email_temp_id != "undefined" && email_temp_id != null ){
                        var url = "<?php echo $web_applicant_send_email; ?>";
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: { candidate_send_id: store_checked_id, email_temp_id:email_temp_id} ,
                            async:false,
                            beforeSend: function(){
                                //console.log("beforeSend");
                            },
                            success: function(returnData) {console.log(returnData)
                                if (typeof returnData != "undefined"){
                                    if (returnData.is_success){
                                        show_stack('success',returnData.msg_string);

                                            $.ajax({
                                                url: "<?php echo $web_send_cronMail; ?>",
                                                type: 'POST',
                                                async:false,
                                            });

                                    } else {
                                        show_stack('warning',returnData.msg_string);
                                    }
                                    $("#priv_email_temp_modal").modal('hide');
                                    $("#email_temp_select").val("").trigger('change');
                                } else {
                                    show_stack('error','Server encounter an error');
                                }
                                $(".case").prop('checked', false);
                                $("#selectall").prop('checked', false);
                                $('#selectall').uniform();
                                $('.case').uniform();
                            },
                            error: function(xhr){
                                show_stack('error','Server encounter an error');
                            },
                            complete: function(){
                                //console.log("comlete");
                            }
                            
                        });
                    }else{
                        show_stack('error','Please select row before click send email');
                        return false;   
                    }

            }       
        });
    });
</script>
<script type="text/javascript">
$( document ).ready(function() {
    $('#priv_email_temp_modal').on('hidden.bs.modal', function () {
         $("#email_temp_select").val("").trigger('change');
         $("#email_temp_select-error").html("");
    });

    $(".user_filter").click(function() {
        $(".web_applicant_filter_div").toggle();
    });

    $(".can_fil_reset").click(function(){
        $("#canda_apply_for").val("").trigger('change');
        $("#from_date").val("");
        $("#to_date").val("");
        $("#canda_relevant_exp_year_from").val("").trigger('change');
        $("#canda_relevant_exp_year_to").val("").trigger('change');
        $("#canda_status").val("").trigger('change');
        $("#canda_now_exp_year_from").val("").trigger('change');
        $("#canda_now_exp_year_to").val("").trigger('change');
        //$('#canda_is_website option').prop('selected', true);
        //$('#canda_is_website').prop("checked");
        //$("#expe_to").val("").trigger('change');
        load_datatable();
    });

});

    var validator = $(".steps-validation").validate({
        ignore: 'input[type=hidden].hidden, .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        errorPlacement: function(error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
                if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo( element.parent().parent().parent().parent() );
                }
                 else {
                    error.appendTo( element.parent().parent().parent().parent().parent() );
                }
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo( element.parent() );
            }
            else if (element.parents('div').hasClass('input-group')) {
                error.appendTo( element.parent().parent() );
            }
            else if (element.parent().hasClass('ckeditor')) {
                error.appendTo( element.parent() );
            }
           /* else if (element.is("mce-tinymce")) {
                    label.insertAfter(element.next());
            }*/
            else {
                error.insertAfter(element);
            }
        },
        rules: {
            email_temp_select:{
                required: true, 
            },
        },
        messages: {
            email_temp_select:{
                required: "Please select email templates",
            },
        },
    });

/*$('#selectall').uniform();*/  
</script>  