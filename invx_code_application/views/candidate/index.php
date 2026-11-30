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
        $post_invite_link = base_url() . "candidate/candidate/create_cand/";
        $post_link = base_url() . "candidate/candidate/post/";
        $put_link = base_url() . "candidate/candidate/put/";
        $add_link = base_url() . "user/post/";
        $result_link = base_url() . "candidate/candidate/admin_result/";
        $delete_link = base_url() . "candidate/candidate/delete/";
        $profile_link = base_url() . "user/put/";
        $put_time_link = base_url() . "candidate/candidate/add_practical_time/";
        $post_web_appli_link = base_url() . "candidate/web_applicant/post";
        $filter_link = $cnt["url"] . "/filter_data/";
        $get_can_doc_list = $cnt["url"] . "/get_can_doc_list/";
        $reactive_exam_candidate = $cnt["url"] . "/reactive_exam_candidate/";
        $candidate_send_email = $cnt["url"] . "/selected_candidate_send_email/";
        $candidate_send_cronMail = base_url() . "candidate/can_email";
        $regenerate_offer_letter = $cnt["url"] . "/regenerate_offer_letter/";
        $candidate_send_static_email = $cnt["url"] . "/selected_candidate_send_static_email/";
        $fetch_ids_url = $cnt["url"] . "/get_selected_candidate/"; 
    }
$desination_path = $this->config->item("candidate_form_path");
$desination_path = base_url().$desination_path;
$applicant_resume = $this->config->item("applicant_resume");
$applicant_resume = base_url().$applicant_resume;
$static_aws_file_url = base_url() . "candidate/candidate/get_aws_file/";
$user_letters_path = $this->config->item("user_letters_path");
$user_letters_path = base_url().$user_letters_path;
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
    text-align: center;
    border-radius: 6px;
    padding: 5px 0;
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

    .tabbable .nav.nav-tabs .active a {
        color: #333333;
        border-right: 1px solid transparent;
        border-bottom: none !important;
    }
    .tabbable .nav.nav-tabs .active{
        background-color: transparent !important;
        border-bottom: 0px !important;

    }
    .tabbable .nav.nav-tabs li:nth-child(even), .tabbable .nav.nav-tabs li:nth-child(odd) {
        border-bottom: 0px;
    }
    .panel.panel-flat{
        border-bottom: none !important;
        margin-bottom: 0px !important;
    }
    .letter-home-a{
        border-top-color: #eeeeee !important;
        font-size: larger;
    }
    .can-nav-tab .active a{
         border-bottom: none !important;
    }
    .nav-tabs > li > a{
        border: none !important; 
    }
    .can-doc-pan-body{
        padding-top: 5px !important;
        padding-bottom: 12px !important;
    }
    .offer-can-list-tr.shown i.custom-arrow-report:before {
        content: '\e9c5' !important;
    }
    .can-offer-arrow{
        font-size: 28px !important;
    }
    .can-off-caret{
        margin-left: -28px !important;
    }
    .can-nav-tab .active li:nth-child(2) {
      background: red;
    }
    .can-offer-li.active, .can-added-nims-li.active{
        border-right: 1px solid #ddd !important;
    }
    .offer_give_frm_btn {
        padding: 0px 5px;
        margin-left: 5px;
    }
    .offer-caret-label{
        font-size: 16px;
    }
    .offer-caret-value{
        margin-left: 6px;
    }
    .font-offer-lg{
        font-size: 30px;
    }
    .off-result-dis{
       margin-right: 100px;
    }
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

    .header-scroll-css {
        margin-top: -2px;
    }
    /* End slider */
</style>
<script type="text/javascript">
    $('body').addClass('sidebar-xs');
</script>
<?php $this->load->view('candidate/modal'); ?>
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
                <p>Are you sure you want to remove applicant?</p>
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
<!--Email templates modal-->
<div class="modal fade" role="dialog" id="priv_email_temp_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title">Send Email</h4>
                </center>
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
<!-- Static email modal -->
<div class="modal fade" role="dialog" id="static_email_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title">Send Static Email</h4>
                </center>
            </div>
            <div class="modal-body">
                <div class="result" id="table_result">
                </div>
                <form id="form_popup_email_static" method="post" class="form-horizontal steps-validation_static">
                    <div class="form-group" id="Assign">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="email_subject">Subject: *</label>
                        <div class="col-md-12 col-sm-12 col-xs-12 ">
                            <input type="text" class="form-control has-required" name="email_subject" id="email_subject" placeholder="Enter Subject" required>
                        </div>
                    </div>
                    <div class="form-group" id="Message">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="email_message">Message: *</label>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <textarea class="form-control tinymce_basic" name="email_message" id="email_message" placeholder="Enter Message" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn email_temp_close" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary Save static_email_send">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Static email modal ends -->
<div class="modal fade" tabindex="-1" role="dialog" id="add_time_practical">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add Time For Practical</h4>
            </div>
            <div class="modal-body">
                <form id="" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="cfbk_is_written"> Name: </label>
                        <div class="col-md-10 col-sm-10 col-xs-10">
                            <input type="text" name="cand_name" id="cand_name" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="cfbk_is_written"> Add: </label>
                        <div class="col-md-10 col-sm-10 col-xs-10">
                            <input type="text" name="select_time" id="select_date" class="form-control">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default downbtn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary Add_Time">Add</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="add_time_tech">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Time For Technical Round</h4>
            </div>
            <div class="modal-body">
                <form id="" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="cfbk_is_written"> Time: </label>
                        <div class="col-md-10 col-sm-10 col-xs-10">
                            <input type="text" name="select_date_tech" id="select_date_tech" class="form-control">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default downbtn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary Add_Time_Tech">Add</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="modal fade" role="dialog" id="show_result">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title">RESULT</h4>
                </center>
            </div>
            <div class="modal-body">
                <div class="result" id="table_result">
                </div>
                <form id="form_popup" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="cfbk_is_written"> Written round*</label>
                        <div class="col-md-3 col-sm-3 col-xs-3 control-label">
                            <input type="radio" name="cfbk_is_written" class="rButton" value="3"> <span class="convText">Cleared </span>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-3 control-label">
                            <input type="radio" name="cfbk_is_written" class="rButton" value="2"><span class="convText"> Not Cleared </span>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2 control-label">
                            <input type="radio" name="cfbk_is_written" class="rButton" value="5"><span class="convText"> On Hold </span>
                        </div>
                    </div>
                    <div class="form-group" id="Assign" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="cand_taken_by">Assign To *</label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <select class="form-control select1" data-placeholder="Select Interview Assign To" name="cand_taken_by" id="cand_taken_by">
                            <?php
                                $interview_taken_user_list = $output_data["interview_taken_user_list"];
                                if (isset($interview_taken_user_list) && !empty($interview_taken_user_list) && count($interview_taken_user_list) > 0) {
                                    $user_group = set_value('cand_taken_by');
                                    echo "<option value='' disabled='disabled'  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Interview Assign To</option>";
                                    foreach ($interview_taken_user_list as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . $value['first_name'] . " " . $value['last_name'] . (isset($value['dept_name']) ? " - " . $value['dept_name'] : NULL) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary Save" disabled>Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- model-->
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div style="display: block; margin-bottom: 10px; border-bottom: 1px solid #ddd;">
    <div class="panel panel-flat" style="display: block; border-left: none; border-right: none;margin-right: 10px;">
        <div class="panel-body1">
            <div class="tabbable">
                <ul class="nav nav-tabs nav-tabs-highlight can-nav-tab" style="margin-bottom: 0px; display: inline-block; border-bottom: none;">
                    <li class="active can-app-li" id="can-app-li"><a href="#can-list-div" class="letter-home-a text-bold" id="can-list-tab" data-toggle="tab">Applicant </a></li>
                    <li class="can-offer-li" id="can-offer-li"><a href="#can-offer-list-div" class="letter-home-a text-bold" data-toggle="tab" id="can-offer-tab">All Round Clear</a></li>
                    <li class="can-added-nims-li" id="can-added-nims-li"><a href="#can-added-nims" class="letter-home-a text-bold" data-toggle="tab" id="can-added-nims-tab">Added Into NIMS</a></li>
                </ul>
                <div class="page-header page-header-default" style="display: inline-block; position: relative; box-shadow: none !important; float: right;">
                        <?php
                            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
                                ?>
                            <div class="heading-btn-group text-right">
                                <button id="filter_status" class="user_filter can_btn" title="FILTER" type="button"><i class="glyphicon glyphicon-filter can_fil"></i></button>
                                <a href="<?php echo $post_invite_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Exam</a>
                                <a href="<?php echo $post_web_appli_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Web Applicant</a>
                                <a href="" class="btn theme-bg-color btn-labeled send_email_btn" data-toggle="modal" data-target="#priv_email_temp_modal"  data-popup="tooltip"><b><i class="icon-mail5"></i></b> Send Mail</a>
                                <a href="" class="btn theme-bg-color btn-labeled static_email_btn" data-toggle="modal" data-target="#static_email_modal"  data-popup="tooltip"><b><i class="icon-mail5"></i></b> Static Email</a>
                            </div>
                        <?php
                            }
                            ?>
                </div>
            </div>
        </div>
    </div>
    
</div>
<?php
    if(isset($_GET['apply_for']) && !empty($_GET['apply_for']) ){
        $get_apply_for = $_GET['apply_for'];
    }else{
        $get_apply_for = "";
    }
    
    if(isset($_GET['round']) && !empty($_GET['round']) ){
        $get_round = $_GET['round'];
    }else{
        $get_round = "";
    }
    
    if(isset($_GET['assigned_to']) && !empty($_GET['assigned_to']) ){
        $get_assigned_to = $_GET['assigned_to'];
    }else{
        $get_assigned_to = "";
    }
    
    if(isset($_GET['req_view_from_date']) && !empty($_GET['req_view_from_date']) ){
        $get_req_view_from_date = $_GET['req_view_from_date'];
    }else{
        $get_req_view_from_date = "";
    }
    
    if(isset($_GET['req_view_to_date']) && !empty($_GET['req_view_to_date']) ){
        $get_req_view_to_date = $_GET['req_view_to_date'];
    }else{
        $get_req_view_to_date = "";
    }
?>
<div class="row">
    <div class="tabbable">
        <!--Start code Filter For candidate-->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 candidate_filter">
            <ul class="nav">
                <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                    <div class="salary_generate_div">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="department">Apply For:</label>
                                    <select class="select2_group select form-control has-required" name="apply_for" id="apply_for" data-placeholder="All">
                                        <option value='' selected='selected'>All</option>
                                        <?php  
                                            if (isset($output_data['apply_for_list']) && !empty($output_data['apply_for_list'])) {
                                            
                                            foreach($output_data['apply_for_list'] as $carr) { ?>
                                        <option value="<?php echo $carr['car_id'] ?>"<?php 
                                            if($carr['car_id'] == $get_apply_for) { 
                                            echo " selected"; 
                                            } ?>><?php echo ucwords($carr['car_name']); ?></option>
                                        <?php } 
                                            }
                                                    ?>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="department">Round Appeared:</label>
                                    <select class="select2_group select form-control has-required" name="round" id="round" data-placeholder="All">
                                        <option value='' selected='selected'>All</option>
                                        <option value="written" <?php if ($_GET['round'] == "written") echo ' selected="selected"'?> >Written</option>
                                        <option value="technical" <?php if ($_GET['round'] == "technical") echo ' selected="selected"'?> >Technical</option>
                                        <option value="practicle" <?php if ($_GET['round'] == "practicle") echo ' selected="selected"'?> >Practicle</option>
                                        <option value="hr" <?php if ($_GET['round'] == "hr") echo ' selected="selected"'?> >HR</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="user_account">Assigned To:</label>
                                    <select class="select2_group select form-control has-required" name="assigned_to" id="assigned_to" data-placeholder="All">
                                        <option value='' selected='selected'>All</option>
                                        <?php  
                                            if (isset($interview_taken_user_list) && !empty($interview_taken_user_list)) {
                                                foreach($interview_taken_user_list as $user) { ?>
                                        <option value="<?php echo $user['uacc_id'] ?>"<?php 
                                            if($user['uacc_id'] == $get_assigned_to) { 
                                            echo " selected"; 
                                            } ?>><?php echo ucwords($user['first_name'].' '. $user['last_name']); ?></option>
                                        <?php } 
                                            } ?>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="req_view_from_date">From:</label>
                                    <input type="text" class="form-control has-required" id="req_view_from_date" name="req_view_from_date" value="<?php echo $get_req_view_from_date; ?>" placeholder="DD-MM-YYYY"  autocomplete="off">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="req_view_to_date">To:</label>
                                    <input type="text" class="form-control has-required" id="req_view_to_date" name="req_view_to_date" value="<?php echo $get_req_view_to_date; ?>" placeholder="DD-MM-YYYY"  autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row fil_can_below">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="department">Current Experience From:</label>
                                    <select class="select2_group select form-control has-required" name="expe_from" id="expe_from" data-placeholder="All">
                                        <option value='' selected='selected'>All</option>
                                        <?php 
                                            for($i=0; $i<=20; $i++){
                                                echo "<option value=".$i.">".$i."</option>";
                                            }
                                            ?> 
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                    <label class="control-label" for="department">Current Experience To:</label>
                                    <select class="select2_group select form-control has-required" name="expe_to" id="expe_to" data-placeholder="All">
                                        <option value='' selected='selected'>All</option>
                                        <?php 
                                            for($i=1; $i<=20; $i++){
                                                echo "<option value=".$i.">".$i."</option>";
                                            }
                                            ?> 
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mb-10">
                                    <label class="control-label hidden-xs" for="status">&nbsp;</label>
                                    <div class="clearfix"></div>
                                    <label class="btn btn-primary" id="apply_filter">View</label>
                                    <a href="javascript:void(0);" class="btn btn-danger can_fil_reset">Reset</a>
                                </div>
                            </div>
                        </div>
                        <!-- </div> -->
                        <!-- </div> -->
                    </div>
                </form>
            </ul>
            <div class="clearfix"></div>
        </div>
        <!--End code of Filter-->
        <div class="tab-content">
            <div class="tab-pane animated bounceIn active" id="can-list-div">
                <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectall" class="selectall" /></th>
                            <th>Full Name</th>
                            <th>Contact Details</th>
                            <th>Apply For</th>
                            <th>Experience</th>
                            <th>Credentials</th>
                            <th>Round</th>
                            <th>Interview Date</th>
                            <th>HR Name</th>
                            <th>ACTION</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody id="applicant-tbody">
                    </tbody>
                </table>
            </div>
            <div class="tab-pane animated fadeInUp" id="can-offer-list-div">
                <table id="all_offer_can_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectall-offer" class="selectall" /></th>
                            <th>Full Name</th>
                            <th>Contact Details</th>
                            <th>Apply For</th>
                            <th>Experience</th>
                            <th>Credentials</th>
                            <th>Round</th>
                            <th>Interview Date</th>
                            <th>ACTION</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody id="offer-cand-tbody">
                    </tbody>
                </table>
            </div>
            <div class="tab-pane animated fadeInUp" id="can-added-nims">
                <table id="all_added_nims_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectall-offer" class="selectall" /></th>
                            <th>Full Name</th>
                            <th>Contact Details</th>
                            <th>Apply For</th>
                            <th>Experience</th>
                            <th>Credentials</th>
                            <th>Round</th>
                            <th>Interview Date</th>
                            <th>ACTION</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody id="added-nims-cand-tbody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<!-- /for datatable code -->
<!--Start Date Picker code-->
<script type="text/javascript">
    $(document).ready(function () {
        // Initialize multiple switches
        $("#req_view_from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            defaultDate: false,
            useCurrent: false
        });
        $("#req_view_to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            defaultDate: false,
            useCurrent: false
        });
    });
</script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/switchery.min.js';?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<!--End code -->
<!--Start script for filter hide and show -->
<script type="text/javascript">
    var elems = Array.prototype.slice.call(document.querySelectorAll('.switchery'));
    $(".user_filter").click(function() {
        $(".candidate_filter").toggle();
    });
</script>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var all_offer_can_list;
    var all_added_nims_list;
    
    $(document).ready(function () {
        //$('.select2').select2({allowClear:true});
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
            var current_tab = $(".can-nav-tab .active").attr('id');
            if(current_tab == "can-offer-li"){
                load_offer_datatable();
            }else if(current_tab == "can-added-nims-li"){
                load_added_nims_datatable();
            }else{
                load_datatable();
            }
        });
    
        $( document ).ready(function() {
            $(".can_fil_reset").click(function(){
                var current_tab = $(".can-nav-tab .active").attr('id');
                clear_filter_data();
                if(current_tab == "can-offer-li"){
                    load_offer_datatable();
                }else if(current_tab == "can-added-nims-li"){
                    load_added_nims_datatable();
                }else{
                    load_datatable();
                }
            });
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
    });
    $(document).on('show.bs.modal', '#static_email_modal', function (e) {
        $('#email_message').val('');
        $('#email_subject').val('');
        tinymce.get('email_message').setContent('');

    });
    
    function load_datatable(){
       var apply_for = $('#apply_for').val();
       var round = $('#round').val();
       var assigned_to = $('#assigned_to').val();
       var req_view_from_date = $('#req_view_from_date').val();
       var req_view_to_date = $('#req_view_to_date').val();
       var expe_from = $('#expe_from').val();
       var expe_to = $('#expe_to').val();
    
       $('#expe_to').parent().find('span.text-danger').remove();
        if(parseInt(expe_from) > parseInt(expe_to)){
            $('#expe_to').parent().append('<span class="text-danger">Please select experience to year greater than from year</span>');
            return false;
        }
    
        var all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
            "processing": true,
            "serverSide": true,
            "order": [[10, "desc"]],
            "displayLength": 50,
            "lengthMenu": [[-1,10, 20, 50, 100], ["All",10, 20, 50, 100]],
            "destroy":true,

          
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data":{
                    "apply_for": apply_for,
                    "round": round,
                    "assigned_to": assigned_to,
                    "req_view_from_date": req_view_from_date,
                    "req_view_to_date": req_view_to_date,
                    "expe_from" : expe_from,
                    "expe_to" : expe_to,
                },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                "deferLoading": 1,
                //'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 0,4,5,7 ],"orderable": false,className: "text-center"},{"targets": [ 8 ],"orderable": false},{"targets": [ 10 ],visible:false
        }],
            buttons: {            
                dom: {
                    button: {className: 'btn btn-default'}
                },
            },
            "drawCallback": function( settings ) {
                $(".selectall").prop('checked', false);
                $('.selectall').uniform();
                $('.case').uniform();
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
    }

    //Get offer letter candidate data
    function load_offer_datatable(){
       var offer_applicant = true; 
       var apply_for = $('#apply_for').val();
       var round = $('#round').val();
       var assigned_to = $('#assigned_to').val();
       var req_view_from_date = $('#req_view_from_date').val();
       var req_view_to_date = $('#req_view_to_date').val();
       var expe_from = $('#expe_from').val();
       var expe_to = $('#expe_to').val();
    
       $('#expe_to').parent().find('span.text-danger').remove();
        if(parseInt(expe_from) > parseInt(expe_to)){
            $('#expe_to').parent().append('<span class="text-danger">Please select experience to year greater than from year</span>');
            return false;
        }
    
        all_offer_can_list = $('#all_offer_can_list').DataTable({
            responsive:true,
            dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
            "processing": true,
            "serverSide": true,
            "order": [[9, "desc"]],
            "displayLength": 50,
            "lengthMenu": [[-1,10, 20, 50, 100], ["All",10, 20, 50, 100]],
            "destroy":true,
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('offer-can-list-tr');
            },
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data":{
                    "apply_for": apply_for,
                    "round": round,
                    "assigned_to": assigned_to,
                    "req_view_from_date": req_view_from_date,
                    "req_view_to_date": req_view_to_date,
                    "expe_from" : expe_from,
                    "expe_to" : expe_to,
                    "offer_applicant" : offer_applicant,
                },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 0,4,5,7 ],"orderable": false,className: "text-center"},{"targets": [ 8 ],"orderable": false},{"targets": [ 9 ],visible:false
        }],
            buttons: {            
                dom: {
                    button: {className: 'btn btn-default'}
                },
            },
            "drawCallback": function( settings ) {
                $(".selectall").prop('checked', false);
                $('.selectall').uniform();
                $('.case').uniform();
                waitingDialog.hide();
            }
        });
        $('#all_offer_can_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });
    
        $('#all_offer_can_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    //Get offer letter candidate data
    function load_added_nims_datatable(){
       var added_nims = true; 
       var apply_for = $('#apply_for').val();
       var round = $('#round').val();
       var assigned_to = $('#assigned_to').val();
       var req_view_from_date = $('#req_view_from_date').val();
       var req_view_to_date = $('#req_view_to_date').val();
       var expe_from = $('#expe_from').val();
       var expe_to = $('#expe_to').val();
    
       $('#expe_to').parent().find('span.text-danger').remove();
        if(parseInt(expe_from) > parseInt(expe_to)){
            $('#expe_to').parent().append('<span class="text-danger">Please select experience to year greater than from year</span>');
            return false;
        }
    
        all_added_nims_list = $('#all_added_nims_list').DataTable({
            responsive:true,
            dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
            "processing": true,
            "serverSide": true,
            "order": [[10, "desc"]],
            "displayLength": 50,
            "lengthMenu": [[-1,10, 20, 50, 100], ["All",10, 20, 50, 100]],
            "destroy":true,
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('offer-can-list-tr');
            },
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data":{
                    "apply_for": apply_for,
                    "round": round,
                    "assigned_to": assigned_to,
                    "req_view_from_date": req_view_from_date,
                    "req_view_to_date": req_view_to_date,
                    "expe_from" : expe_from,
                    "expe_to" : expe_to,
                    "added_nims" : added_nims,
                },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 0,4,5,7 ],"orderable": false,className: "text-center"},{"targets": [ 8 ],"orderable": false},{"targets": [ 8,10 ],visible:false
        }],
            buttons: {            
                dom: {
                    button: {className: 'btn btn-default'}
                },
            },
            "drawCallback": function( settings ) {
                $(".selectall").prop('checked', false);
                $('.selectall').uniform();
                $('.case').uniform();
                waitingDialog.hide();
            }
        });
        $('#all_added_nims_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });
    
        $('#all_added_nims_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    function isNumberCheck(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            $("#offered_salary_error").remove();
            $('#offered_salary').after(' <label id="offered_salary_error" class="validation-error-label">Only number allow</label>');
            return false;
        }
        return true;
    }

    function clear_filter_data(){
        $("#apply_for").val("").trigger('change');
        $("#round").val("").trigger('change');
        $("#assigned_to").val("").trigger('change');
        $("#expe_from").val("").trigger('change');
        $("#expe_to").val("").trigger('change');
        $("#req_view_from_date").val("");
        $("#req_view_to_date").val("");
    }

    $(document).on('click', '#can-offer-tab', function(){
        $("#applicant-tbody").empty();
        clear_filter_data();
        load_offer_datatable();
    });

    $(document).on('click', '#can-list-tab', function(){
        $("#offer-cand-tbody").empty();
        clear_filter_data();
        load_datatable();
    });

    $(document).on('click', '#can-added-nims-tab', function(){
        $("#added-nims-cand-tbody").empty();
        clear_filter_data();
        load_added_nims_datatable();
    });

    $('#all_offer_can_list tbody').on('click', '.can-off-caret', function () {
        $this = $(this);
        var candidate_id = $this.attr("data-id");
        var file_resume = $this.attr("data-file-r");
        var file_print = $this.attr("data-file-p");
        var file_offer = $this.attr("data-file-off");
        var tr = $this.closest('tr');
        var row = all_offer_can_list.row( tr );
        if ( row.child.isShown()){
            row.child.hide();
            tr.removeClass('shown');
        }else{
            if (candidate_id ) {
                var url = "<?php echo $get_can_doc_list; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {candidate_id: candidate_id},
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if(returnData){
                            var resume_display = "";
                            var result_display= "";
                            var offer_display = "";
                            var rege_offer = "";
                            var offer_letter_i_down = "";
                            var response = returnData.response;
                            var aws_file_url = "<?php echo $static_aws_file_url; ?>";
                            var cand_is_emp = response.cand_is_emp;
                            var aws_folder = response.cand_aws_folder;
                            var aws_cand_resume = response.cand_resume;
                            var aws_cand_result = response.cand_result;
                            var aws_cand_offer_letter = response.cand_offer_letter;
                            var aws_cand_offer_letter_i = response.cand_offer_letter_image;
                            var resume_url = aws_file_url+aws_folder+aws_cand_resume;
                            var result_url = aws_file_url+aws_folder+aws_cand_result;
                            var offer_url = aws_file_url+aws_folder+aws_cand_offer_letter;
                            var offer_i_url = aws_file_url+aws_folder+aws_cand_offer_letter_i;

                            if(file_resume){
                                var applicant_resume = "<?php echo $applicant_resume; ?>";
                                resume_url = applicant_resume+aws_cand_resume;
                                var resume_down = "<a href='"+resume_url+"' class='offer-caret-value' target='_blank' title='Resume'><i class='icon-magazine font-offer-lg theme-color'></i></a>";
                                resume_display = '<label class="offer-caret-label">Resume:  '+resume_down+'</label>';
                            }else if(aws_cand_resume){
                                var resume_down = "<a href='"+resume_url+"' class='offer-caret-value' target='_blank' title='Resume'><i class='icon-magazine font-offer-lg theme-color'></i></a>";
                                resume_display = '<label class="offer-caret-label">Resume:  '+resume_down+'</label>';
                            }

                            if(file_print){
                                var desination_path = "<?php echo $desination_path; ?>";
                                var result_url  = desination_path+candidate_id+"_candidate.pdf";
                                var result_down = "<a href='"+result_url+"' class='offer-caret-value' target='_blank' title='Result'><i class='icon-profile font-offer-lg theme-color'></i></a>";
                                result_display = '<label class="off-result-dis offer-caret-label">Innvonix Form:  '+result_down+'</label>';
                            }else if(aws_cand_result){
                                var result_down = "<a href='"+result_url+"' class='offer-caret-value' target='_blank' title='Result'><i class='icon-profile font-offer-lg theme-color'></i></a>";
                                result_display = '<label class="off-result-dis offer-caret-label">Innvonix Form:  '+result_down+'</label>';
                            }

                            if(aws_cand_offer_letter && !cand_is_emp){
                                rege_offer = "<a data-can-id='"+candidate_id+"'  title='Re-Generate Offer Letter' data-popup='tooltip' class='btn btn-primary btn-sm offer_give_frm_btn offer-caret-value'> Re-Generate Offer Letter</a>";
                                var offer_le_label = "<label style='margin-right:6px;' class='offer-caret-label'>Offer Letter:</label>";
                                if(file_offer){
                                    var file_offer_path = "<?php echo $user_letters_path; ?>";
                                    offer_url = file_offer_path + aws_cand_offer_letter;
                                    offer_i_url = file_offer_path + aws_cand_offer_letter_i;
                                }

                                var offer_down = "<a class='offer-caret-value' href='"+offer_url+"' target='_blank' title='Offer Letter'><i class='icon-printer font-offer-lg theme-color'></i></a>";
                                if(aws_cand_offer_letter_i){
                                    offer_letter_i_down = "<a class='offer-caret-value' href='"+offer_i_url+"' target='_blank' title='Offer Letter with letter pad'><i class='icon-file-pdf font-offer-lg theme-color'></i></a>";
                                }
                                offer_display = offer_le_label+offer_letter_i_down+offer_down+rege_offer;
                            }

                            var store_record = '<div class="panel-body can-doc-pan-body"><div><h5 class="text-left text-bold"><u>Documents:</u></h5>'+result_display+resume_display+"<br/><br/>"+offer_display+'</div></div>';
                                row.child( store_record ).show();
                                tr.addClass('shown');
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        waitingDialog.hide();
                        $(this).removeAttr("disabled");
                    }
                });
            }
        }
    });

</script>
<!-- /for datatable code -->
<!--For checkbox select all or deselect all-->
<script type="text/javascript" >
    $(document).on("click", ".selectall", function () {
        $(".case").prop('checked', $(this).prop("checked"));
        $('.selectall').uniform();
        $('.case').uniform();
    });
    $(document).on("click", ".case", function () {
        if(false == $(this).prop("checked")){
            $(".selectall").prop('checked', false); 
            $('.selectall').uniform();
            $('.case').uniform();
        }
        if ($('.case:checked').length == $('.case').length ){
            $(".selectall").prop('checked', true);
            $('.selectall').uniform();
            $('.case').uniform();
        }
    });
</script>
<script type="text/javascript">
    $(document).on('change', '.reactive_candidate', function(){
        if($(this).prop("checked") == true){
            $(".slider_reactive").removeAttr("title");
            var can_id_reactive = $(this).attr('id');
            if (typeof can_id_reactive != "undefined" && can_id_reactive != null ){
                swal({
                    title: "Are you sure you want to reactivate applicant?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                    customClass: "can_reactive_modal",
                },
                    function(param){
                        if(param == false){
                            $(".reactive_"+can_id_reactive).prop('checked', false);
                            return false;
                        }
    
                        var url = "<?php echo $reactive_exam_candidate; ?>" + can_id_reactive;
                        $.ajax({
                            url: url,
                            type: "GET",
                            async:false,
                            beforeSend: function () {
                                //$(this).attr('disabled', 'disabled');
                            },
                            success: function (returnData) {
                                if (typeof returnData != "undefined"){
                                    if (returnData.is_success){
                                        swal({
                                            title: "Applicant reactivated successfully!",
                                            confirmButtonColor: "#66BB6A",
                                            type: "success"
                                        }, function() {
                                        //location.reload(true);
                                        $(".reactive_"+can_id_reactive).attr("disabled", true);
                                    });
                                       // $(".reactive_"+can_id_reactive).attr("disabled", true);
                                    } else {
                                        $(".can_reactive_modal button.cancel").trigger("click");
                                        show_stack('error',returnData.msg_string);
                                    }
                                    $(".reactive_"+can_id_reactive).attr("disabled", false);
                                } else {
                                    $(".can_reactive_modal button.cancel").trigger("click");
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
                });
            }
         }//End if condition     
    });
</script>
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
                setTimeout(function(){
                     $('.alert.alert-styled-left').fadeOut();
                    }, 3000);
                return false;
             }
        });
    });
    
    //Static email button clicked event
    $( document ).ready(function() {
        $(".static_email_btn").click(function(){
            var get_checked_id = [];
            var store_checked_id = [];
            $.each($("input[name='case']:checked"), function(){            
                get_checked_id.push($(this).val());
            });
            store_checked_id = get_checked_id.join(", ");
    
            if(store_checked_id.length === 0){
                show_stack('error','Please select row before click send email');
                setTimeout(function(){
                     $('.alert.alert-styled-left').fadeOut();
                    }, 3000);
                return false;
            }
        });
    });

    $( document ).ready(function() {
        var store_checked_id = [];
        var offer_applicant = 0;
        var added_nims = 0;
        $(document).on("click", ".selectall", function () {
            if ($('#can-offer-li').hasClass('active')) {
                var offer_applicant = 1;
            }
            if($('#can-added-nims-li').hasClass('active')) {
                var added_nims = 1;
            }else{
                var offer_applicant = 0;
                var added_nims = 0;
            }
            $(".case").prop('checked', $(this).prop("checked"));
            $('.selectall').uniform();
            $('.case').uniform();

            var apply_for = $('#apply_for').val();
            var round = $('#round').val();
            var assigned_to = $('#assigned_to').val();
            var req_view_from_date = $('#req_view_from_date').val();
            var req_view_to_date = $('#req_view_to_date').val();
            var expe_from = $('#expe_from').val();
            var expe_to = $('#expe_to').val();

            // Send AJAX request to fetch cand_id
            $.ajax({
                url: '<?php echo $fetch_ids_url; ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    req_view_from_date: req_view_from_date,
                    req_view_to_date: req_view_to_date,
                    expe_from: expe_from,
                    expe_to: expe_to,
                    apply_for: apply_for,
                    round: round,
                    assigned_to: assigned_to,
                    offer_applicant: offer_applicant,
                    added_nims: added_nims
                },
                success: function(response) {
                    if (response.length > 0) {
                        var ids = [];
                        $.each(response, function(index, item) {
                            ids.push(item.cand_id);
                        });
                        store_checked_id = ids.join(", ");
                    } else {
                        console.error('Failed to fetch IDs');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Failed to fetch IDs:', error);
                }
            });
        });

        //send email button click event
        $(".static_email_send").click(function(){
            var subject = $("#email_subject").val();
            var message = tinymce.get('email_message').getContent();
            var currentIndex_valid = $(".steps-validation_static").valid();

            if(currentIndex_valid){
                var get_checked_id = [];
                $.each($("input[name='case']:checked"), function(){            
                    get_checked_id.push($(this).val());
                }); 
                if (!$(".selectall").prop("checked")) {

                    store_checked_id = get_checked_id.join(", ");
                }
                    if (typeof store_checked_id != "undefined" && store_checked_id != null){
                        var url = "<?php echo $candidate_send_static_email; ?>";
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {candidate_send_id: store_checked_id, subject: subject, message: message},
                            beforeSend: function(){
                                waitingDialog.show('Loading...');
                            },
                            success: function(returnData) {
                                if (typeof returnData != "undefined"){
                                    if (returnData.is_success){
                                        show_stack('success',returnData.msg_string);
                                            setTimeout(function() {
                                                $('.alert.bg-success').fadeOut('slow', function() {
                                                    $(this).remove();
                                                });
                                            }, 3000);
                                    } else {
                                        show_stack('warning',returnData.msg_string);
                                    }
                                    $("#static_email_modal").modal('hide');
                                    $("#email_temp_select").val("").trigger('change');
                                } else {
                                    show_stack('error','Server encounter an error');
                                }
                                $(".case").prop('checked', false);
                                $(".selectall").prop('checked', false);
                                $('.selectall').uniform();
                                $('.case').uniform();
                            },
                            error: function(xhr){
                                show_stack('error','Server encounter an error');
                                console.error('Error:', error);
                            },
                            complete: function(){
                                waitingDialog.hide();
                                $(this).removeAttr("disabled");
                                $("#static_email_modal").modal('hide');
                            }
                        });
                    }else{
                        show_stack('error','Please select row before click send email');
                        setTimeout(function(){
                            $('.alert.alert-styled-left').fadeOut();
                        }, 3000);
                        return false;   
                    }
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
                        var url = "<?php echo $candidate_send_email; ?>";
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: { candidate_send_id: store_checked_id, email_temp_id:email_temp_id} ,
                            async:false,
                            beforeSend: function(){
                            },
                            success: function(returnData) {
                                if (typeof returnData != "undefined"){
                                    if (returnData.is_success){
                                        show_stack('success',returnData.msg_string);
                                            $.ajax({
                                                url: "<?php echo $candidate_send_cronMail; ?>",
                                                type: 'POST',
                                                async:false,
                                            });
                                            setTimeout(function() {
                                                $('.alert.bg-success').fadeOut('slow', function() {
                                                    // Remove the success message from the DOM after fading out
                                                    $(this).remove();
                                                });
                                            }, 3000);
                                    } else {
                                        show_stack('warning',returnData.msg_string);
                                    }
                                    $("#priv_email_temp_modal").modal('hide');
                                    $("#email_temp_select").val("").trigger('change');
                                } else {
                                    show_stack('error','Server encounter an error');
                                }
                                $(".case").prop('checked', false);
                                $(".selectall").prop('checked', false);
                                $('.selectall').uniform();
                                $('.case').uniform();
                            },
                            error: function(xhr){
                                show_stack('error','Server encounter an error');
                            },
                            complete: function(){
                            }
                        });
                    }else{
                        show_stack('error','Please select row before click send email');
                        setTimeout(function(){
                            $('.alert.alert-styled-left').fadeOut();
                         }, 3000);
                        return false;   
                    }
            }       
        });
    });
    $( document ).ready(function() {
        $('#priv_email_temp_modal').on('hidden.bs.modal', function () {
             $("#email_temp_select").val("").trigger('change');
             $("#email_temp_select-error").html("");
        });
        $('#static_email_modal').on('hidden.bs.modal', function () {
            $("#email_subject").val("");
            $("#email_message").html("");
            tinymce.get('email_message').setContent('');
        });

        tinymce.init({
            selector: '#email_message',
            height: 300,
            menubar: false,
            theme: 'modern',
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar: 'styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist',
            image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });
    });
</script>
<!--End checkbox code-->
<script type="text/javascript">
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
            }else {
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
</script>