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
$aws_file_url = base_url() . "candidate/candidate/get_aws_file/";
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
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" class="form-control has-required" name="email_subject" id="email_subject" placeholder="Enter Subject" required>
                        </div>
                    </div>
                    <div class="form-group" id="Message">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="email_message">Message: *</label>
                        <div class="col-md-9 col-sm-8 col-xs-12">
                            <textarea class="form-control ck-pass-edit" name="email_message" id="email_message" placeholder="Enter Message" required></textarea>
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
                    <li class="can-app-li" id="can-app-li"><a href="#can-list-div" class="letter-home-a text-bold" id="can-list-tab" data-toggle="tab">Applicant </a></li>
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
                            <th class="text-center">Full Name</th>
                            <th class="text-center">Contact Details</th>
                            <th class="text-center">Apply For</th>
                            <th class="text-center">Experience</th>
                            <th class="text-center">Credentials</th>
                            <th class="text-center">Round</th>
                            <th class="text-center">Interview Date</th>
                            <th class="text-center">ACTION</th>
                            <!-- <th class="text-center">Created Date</th> -->
                        </tr>
                    </thead>
                    <tbody id="applicant-tbody">
                        <?php 
                            foreach ($get_candidate_data as $value) {
                                $no++;
                                $row = array();	
                                $id = $value->cand_id;
                                $title = NULL;
                                $file_resume = FALSE;
                                $file_print_form = FALSE;
                                $file_offer_letter = FALSE;
                                $check_cand_as_employee = FALSE;
                                $cand_is_emp = FALSE;
                                $inter_date = NULL;
                                $cand_result = NULL;

                                $title .= ((isset($value->cand_first_name) && !empty($value->cand_first_name)) ? ucfirst($value->cand_first_name) : null);
                                $title .= ((isset($value->cand_middle_name) && !empty($value->cand_middle_name)) ? " " . ucfirst($value->cand_middle_name) : null);
                                $title .= ((isset($value->cand_last_name) && !empty($value->cand_last_name)) ? " " . ucfirst($value->cand_last_name) : null);
                                $td1_str = $title;

                                $date_format = 'd/m/Y H:i';
                                $created_date_data = DateTime::createFromFormat($date_format, $value->cand_created_date);
                                // $created_date_data = new DateTime($value->cand_created_date);
                                // // $created_date_str = $created_date_data->format('d/m/Y g:i A');
                                $created_date_data = new DateTime($value->cand_created_date);
                                $created_date_str = $created_date_data->format('d/m/Y g:i A');

                                $print_str = $resume_cand = $candidate_resume = $cand_offer_letter = $offer_letter_cand = "";
                                $desination_path = $this->config->item("candidate_form_path");
                                $desination_path = base_url().$desination_path;
                                // $desination_path = $desination_path . $value->cand_id . '_candidate' . ".pdf";
                                $cand_result = $value->cand_result;
                                if (file_exists($desination_path)) {
                                    $file_print_form = TRUE;
                                    $print_str = "<li><a href='". base_url() . $desination_path."' target='_blank'><i class='icon-profile theme-color'></i></a></li>";
                                }elseif(!empty($cand_result)){
                                    $aws_file_url = NULL;
                                    $aws_file_url = "candidate/candidate/get_aws_file/".$value->cand_aws_folder.$cand_result;
                                    //$aws_file_url = str_replace(' ', '', $aws_file_url);
                                    $print_str = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Result'><i class='icon-profile theme-color'></i></a>";
                                }

                                $candidate_resume = $value->cand_resume;
                                $applicant_resume = $this->config->item("applicant_resume");
                                if($candidate_resume){
                                    if(file_exists($applicant_resume . $candidate_resume)){
                                        $file_resume = TRUE;
                                        $resume_cand = "<li><a href='".base_url().$applicant_resume . $candidate_resume."' target='_blank' title='Resume'><i class='icon-magazine font-lg theme-color'></i></a>";
                                    }else if(!empty($candidate_resume)){
                                        $aws_file_url = NULL;
                                        $aws_file_url = "candidate/candidate/get_aws_file/".$value->cand_aws_folder.$candidate_resume;
                                        //$aws_file_url = str_replace(' ', '', $aws_file_url);
                                        $resume_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Resume'><i class='icon-magazine font-lg theme-color'></i></a>";
                                    }
                                }

                                $user_letters_path = $this->config->item("user_letters_path");
                                $cand_offer_letter = $value->cand_offer_letter;
                                if($cand_offer_letter){
                                    if(file_exists($user_letters_path . $cand_offer_letter)){
                                        $file_offer_letter = TRUE;
                                        $offer_letter_cand = "<li><a href='".base_url().$user_letters_path . $cand_offer_letter."' target='_blank' title='Offer Letter'><i class='icon-printer font-lg theme-color'></i></a>";
                                    }else {
                                        $aws_file_url = NULL;
                                        $aws_file_url = "get_aws_file/";
                                        $offer_letter_cand = "<li><a href='".site_url($aws_file_url)."' target='_blank' title='Offer Letter'><i class='icon-printer font-lg theme-color'></i></a>";
                                    }
                                }

                                $check_cand_as_employee = $this->candidate_m->check_cand_as_employee($id);
                                if($check_cand_as_employee){
                                    $cand_is_emp = TRUE;
                                }

                                $td2_str = $value->cand_email . "<br/>" . $value->cand_contact_no_1 . ((isset($value->cand_contact_no_2) && !empty($value->cand_contact_no_2)) ? " , " . $value->cand_contact_no_2 : NULL);
                                $td3_str = $value->car_name;
                                $td4_value = $value->cand_level;
                                if ($value->cand_user_name == NULL) {
                                    $td4_str = NULL;
                                } else {
                                    $td4_str = "<label>".$value->cand_user_name."</label>" . " / " . "<label>".$value->random_pwd."</label>";
                                }
                                $td5_str = $value->cand_taken_by_first_name . " " . $value->cand_taken_by_last_name;

                                $td6_data = new DateTime($value->cand_interview_date);
                                // $td6_data = DateTime::createFromFormat($date_format, $value->cand_interview_date);
                                // $td6_str = $td6_data->format('d/m/Y g:i A');
                                $interview_experience = $value->interview_time_experience;
                                $current_experience = $value->current_experience;
                            
                                if(!empty($interview_experience)){
                                    $interview_experience = $interview_experience;
                                }else{
                                    $interview_experience = "0.0";
                                }
                                
                                if(!empty($current_experience)){
                                    $current_experience = $current_experience;
                                }else{
                                    $current_experience = "0.0";
                                }

                                $display_experience = "Interview: ".$interview_experience. "<br/>Current: ".$current_experience;

                                $edit_str = NULL;
                                $delete_str = NULL;
                                $candidate_status_str = NULL;
                                $temp_put_link = "javascript:;";
                                $cfbk_is_written_str = NULL;
                                $cfbk_is_technical_str = NULL;
                                $cfbk_is_practical_str = NULL;
                                $cfbk_is_hr_str = NULL;
                                $candidate_as_employee = NULL;
                                $employee_join_date = NULL;
                                $caret_cand = NULL;
                                $emp_join_record = NULL;
                                $put_link = base_url() . "candidate/candidate/put/";

                                if($value->cand_interview_date != NULL) {
                                    $inter_date =  $td6_data->format('j M, Y');
                                } else {
                                    $inter_date =  "";
                                }

                                if ($value->cfbk_is_written == 5) {
                                    $cfbk_is_written_str = '<span class="color_gray custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>On Hold</b></span></a></span>';
                                }
                                if ($value->cfbk_is_written == 4) {
                                    $cfbk_is_written_str = '<span class="color_gray" data-original-title="Written" data-popup="tooltip"><i class="icon-new" aria-hidden="true"></i></a></span>';

                                }
                                if ($value->cfbk_is_written == 3) {
                                    $cfbk_is_written_str = '<span class="text-success-600 custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>Cleared</b></span></span>';
                                }
                                if ($value->cfbk_is_written == 1) {
                                    $cfbk_is_written_str = '<span class="color_gray" data-original-title="Written" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
                                }
                                if ($value->cfbk_is_written == 2) {
                                    $cfbk_is_written_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Written" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Written Round<br/>Status: <b>Not Cleared</b></span></a></span>';
                                }

                                if ($value->cfbk_is_technical == 3) {
                                    $cfbk_is_technical_str = '<span class="text-success-600 custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"> </i><span class="tooltiptext">Technical Round<br/>Status: <b>Cleared</b></span></span>';
                                }
                                if ($value->cfbk_is_technical == 1) {
                                    $cfbk_is_technical_str = '<span class="color_gray" data-original-title="Technical" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
                                }
                                if ($value->cfbk_is_technical == 2) {
                                    $cfbk_is_technical_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Technical Round<br/>Status: <b>Not Cleared</b></span></a></span>';
                                }
                                if ($value->cfbk_is_technical == 5) {
                                    $cfbk_is_technical_str = '<span class="color_gray custom_tooltip" data-original-title="Technical" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Technical Round<br/>Status: <b>On Hold</b></span></a></span>';
                                }

                                if ($value->cfbk_is_practical == 3) {
                                    $cfbk_is_practical_str = '<span class="text-success-600 custom_tooltip" data-original-title="Practical" data-popup="tooltip"> <i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>Cleared</b></span></span>';
                                }
                                if ($value->cfbk_is_practical == 1 || $value->cfbk_is_practical == 6 ) {
                                    $cfbk_is_practical_str = '<span class="color_gray" data-original-title="Practical" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
                                }
                                if ($value->cfbk_is_practical == 2) {
                                    $cfbk_is_practical_str = '<span class="text-danger-600 custom_tooltip" data-original-title="Practical" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>Not Cleared</b></span></a></span>';
                                }
                                if ($value->cfbk_is_practical == 5) {
                                    $cfbk_is_practical_str = '<span class="color_gray custom_tooltip" data-original-title="Practical" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i><span class="tooltiptext">Practical Round<br/>Status: <b>On Hold</b></span></a></span>';
                                }

                                if ($value->cfbk_is_hr == 3) {
                                    $cfbk_is_hr_str = '<span class="text-success-600 custom_tooltip" data-original-title="HR" data-popup="tooltip"> <i class="icon-checkmark4" aria-hidden="true"></i><span class="tooltiptext">HR Round<br/>Status: <b>Cleared</b></span></span>';
                                }
                                if ($value->cfbk_is_hr == 1) {
                                    $cfbk_is_hr_str = '<span class="color_gray" data-original-title="HR" data-popup="tooltip"><i class="icon-minus3" aria-hidden="true"></i></a></span>';
                                }
                                if ($value->cfbk_is_hr == 2) {
                                    $cfbk_is_hr_str = '<span class="text-danger-600 custom_tooltip" data-original-title="HR" data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i><span class="tooltiptext">HR Round<br/>Status: <b>Not Cleared</b></span></a></span>';
                                }
                                if ($value->cfbk_is_hr == 5) {
                                    $cfbk_is_hr_str = '<span class="color_gray custom_tooltip" data-original-title="HR" data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a><span class="tooltiptext">HR Round<br/>Status: <b>On Hold</b></span></span>';
                                }

                                if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update"))) {
                                    $temp_put_link = $put_link . $id;
                                    $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                                }
                                if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
                                    $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "' ><i class='icon-bin font-lg'></i></a></li>";
                                }

                                $candidate_exam_status = $value->start_or_end;
                                $candidate_written_sta = $value->cfbk_is_written;
                                $candidate_exam_is_attempt = $value->is_attempt;
                                
                                if ($candidate_exam_is_attempt == intval(1) && ($candidate_written_sta == 1 || $candidate_written_sta == 4) ) {
                                    if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_add"))) {
                                        $candidate_status_str = "<li id='" . $id . "'><label class='switch reactive_switch'><input type='checkbox' class='reactive_candidate reactive_".$id."' name='reactive_candidate' id='".$id."' value='1'><span class='slider round slider_reactive' title='Click to Active'></span></label></li>";
                                    }	
                                }

                                $candidate_as_employee = $value->candidate_as_employee;
                                $employee_join_date = $value->uacc_ext_join_date;
                                if($candidate_as_employee){
                                    if($employee_join_date){
                                        $employee_join_date_data = new DateTime($employee_join_date);
                                        $emp_join_record = "<br/>on ". $employee_join_date_data->format('j M, Y');
                                    }
                                    $round_display = "Joined Innvonix,".$emp_join_record;
                                }else{
                                    $round_display = $cfbk_is_written_str . " " . $cfbk_is_technical_str . " " . $cfbk_is_practical_str . " " . $cfbk_is_hr_str;
                                }
                                $temp_result_link = $result_link . $id;

                                if($_GET['offer_applicant'] == 'true'){
                                    if ($print_str || $resume_cand || ($offer_letter_cand && !$cand_is_emp)) {
                                        $caret_cand = "<a  data-id='".$id. "' data-file-r='".$file_resume. "' data-file-p='".$file_print_form. "' data-file-off='".$file_offer_letter. "' class='custom-arrow-link can-off-caret' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22 can-offer-arrow'></i></a>";
                                    }
                                    $row1 = $caret_cand. "<input type='checkbox' class='case' name='case' value='".$id. "' />";
                                    $row2 = "<ul class='icons-list'>".$edit_str.$delete_str. "</ul>";
                                    echo "<tr class='offer-can-list-tr' id='".$id. "'>";
                                    echo "<td>".$row1. "</td>";
                                    echo "<td class='text-center'><a href='".$temp_put_link. "'>".$td1_str. "</a> </td>";
                                    echo "<td class='text-center'>".$td2_str. "</td>";
                                    echo "<td class='text-center'>".$td3_str. "</td>";
                                    echo "<td class='text-center'>".$display_experience. "</td>";
                                    echo "<td class='text-center'>".$td4_str. "</td>";
                                    echo "<td class='text-center'>".$round_display. "</td>";
                                    echo "<td class='text-center'>".$inter_date. "</td>";
                                    // echo "<td class='text-center'>".$created_date_data -> format('j M, Y'). "</td>";
                                    echo "<td class='text-center'>".$row2. "</td>";
                                    echo "</tr>";
                                }else{
                                    $row1 = "<input type='checkbox' class='case' name='case' value='".$id."' />";
                                    $row2 = "<ul class='icons-list'>" . $print_str . $edit_str . $delete_str. $resume_cand . $candidate_status_str."</ul>";
    
                                    echo "<tr id='" . $id . "'>";
                                    echo "<td>" . $row1 . "</td>";
                                    echo "<td class='text-center'><a href='" . $temp_put_link . "'>" . $td1_str . "</a> </td>";
                                    echo "<td class='text-center'>" . $td2_str . "</td>";
                                    echo "<td class='text-center'>" . $td3_str . "</td>";
                                    echo "<td class='text-center'>" . $display_experience . "</td>";
                                    echo "<td class='text-center'>" . $td4_str . "</td>";
                                    echo "<td class='text-center'>" . $round_display . "</td>";
                                    echo "<td class='text-center'>" . $inter_date . "</td>";
                                    // echo "<td class='text-center'>" . $created_date_data->format('j M, Y') . "</td>";
                                    echo "<td class='text-center'>" . $row2 . "</td>";
                                    echo "</tr>";
                                }
                            }
                        ?>    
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
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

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
    var all_user_list;

    var totalRecords = <?php echo json_encode($total_entries); ?>; // Total number of records
    <?php
        $start = isset($start_value) ? $start_value : 1;
        $page_no = isset($page_no) ? $page_no : 1;
        $per_page = isset($per_page) ? $per_page : 50;
    ?>
    var start = <?php echo json_encode($start); ?>;
    var page_no = <?php echo json_encode($page_no); ?> ;
    var per_page = <?php echo json_encode($per_page); ?> ;
    // var page_record_count = <?php echo json_encode($page_record_count); ?>;
    var end  = <?php echo json_encode(($start + $page_record_count)); ?>;

    var apply_for = $('#apply_for').val();
    var round = $('#round').val();
    var assigned_to = $('#assigned_to').val();
    var req_view_from_date = $('#req_view_from_date').val();
    var req_view_to_date = $('#req_view_to_date').val();
    var expe_from = $('#expe_from').val();
    var expe_to = $('#expe_to').val();
    // Parse the current URL
    var urlParams = new URLSearchParams(window.location.search);

    if(urlParams.get('search') == null){
        urlParams.set('search', '');
    }
    // Get the search parameter value
    var search = (urlParams.get('search'));

    // SET ACTIVE TAB CLASS
    if(urlParams.get('offer_applicant') == 'true'){
        $('#can-app-li').removeClass('active');
        $('#can-offer-li').addClass('active');
    } else if(urlParams.get('added_nims') == 'true'){
        $('#can-app-li').removeClass('active');
        $('#can-added-nims-li').addClass('active');
    } else {
        $('#can-app-li').addClass('active');
    }

    if(urlParams.get('order') == null){
        urlParams.set('order', 0);
    }
    if(urlParams.get('sort_direction') == null){
        urlParams.set('sort_direction', 'desc');
    }
    var getColumnIndex = urlParams.get('order');
    var getColumnDirection = urlParams.get('sort_direction');

    $(document).ready(function () {
        load_datatable();
        appendSearch();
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
            search = $('#top-search').val();
            if(current_tab == "can-offer-li"){
                page_no = 1;
                apply_for = $('#apply_for').val();
                round = $('#round').val();
                assigned_to = $('#assigned_to').val();
                req_view_from_date = $('#req_view_from_date').val();
                req_view_to_date = $('#req_view_to_date').val();
                expe_from = $('#expe_from').val();
                expe_to = $('#expe_to').val();
                waitingDialog.show('Loading...');
                var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=";
                window.location.href =url;
            }else if(current_tab == "can-added-nims-li"){
                page_no = 1;
                apply_for = $('#apply_for').val();
                round = $('#round').val();
                assigned_to = $('#assigned_to').val();
                req_view_from_date = $('#req_view_from_date').val();
                req_view_to_date = $('#req_view_to_date').val();
                expe_from = $('#expe_from').val();
                expe_to = $('#expe_to').val();
                waitingDialog.show('Loading...');
                var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
                window.location.href =url;
            }else{
                page_no = 1;
                apply_for = $('#apply_for').val();
                round = $('#round').val();
                assigned_to = $('#assigned_to').val();
                req_view_from_date = $('#req_view_from_date').val();
                req_view_to_date = $('#req_view_to_date').val();
                expe_from = $('#expe_from').val();
                expe_to = $('#expe_to').val();
                waitingDialog.show('Loading...');
                // var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page;
                var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
                window.location.href =url;
            }
        });
    
        $( document ).ready(function() {
            $(".can_fil_reset").click(function(){
                var current_tab = $(".can-nav-tab .active").attr('id');
                clear_filter_data();
                if(current_tab == "can-offer-li"){
                    // load_offer_datatable();
                    page_no = 1;
                    apply_for = $('#apply_for').val();
                    round = $('#round').val();
                    assigned_to = $('#assigned_to').val();
                    req_view_from_date = $('#req_view_from_date').val();
                    req_view_to_date = $('#req_view_to_date').val();
                    expe_from = $('#expe_from').val();
                    expe_to = $('#expe_to').val();
                    waitingDialog.show('Loading...');
                    var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=";
                    window.location.href =url;
                }else if(current_tab == "can-added-nims-li"){
                    page_no = 1;
                    apply_for = $('#apply_for').val();
                    round = $('#round').val();
                    assigned_to = $('#assigned_to').val();
                    req_view_from_date = $('#req_view_from_date').val();
                    req_view_to_date = $('#req_view_to_date').val();
                    expe_from = $('#expe_from').val();
                    expe_to = $('#expe_to').val();
                    waitingDialog.show('Loading...');
                    var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
                    window.location.href =url;
                }else{
                    // load_datatable();
                    page_no = 1;
                    apply_for = $('#apply_for').val();
                    round = $('#round').val();
                    assigned_to = $('#assigned_to').val();
                    req_view_from_date = $('#req_view_from_date').val();
                    req_view_to_date = $('#req_view_to_date').val();
                    expe_from = $('#expe_from').val();
                    expe_to = $('#expe_to').val();
                    waitingDialog.show('Loading...');
                    var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
                    window.location.href =url;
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
                                // load_datatable();
                                show_stack('success',returnData.msg_string);
                                location.reload();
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

    // Delegate the click event to a parent element
    $(document).on('click', '.top-search-btn', function() {
        var getSearchVal = $('#top-search').val();
        search = getSearchVal;
        page_no = 1;
        waitingDialog.show('Loading...');
        var url = '';
        var current_tab = $(".can-nav-tab .active").attr('id');
        if(current_tab == "can-offer-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=";
        }else if(current_tab == "can-added-nims-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
        }else{
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
        }

        window.location.href =url;
    });


    $(document).on('change', '#all_user_list_length select', function() {
        var selectedValue = $(this).val();
        var url = '';
        waitingDialog.show('Loading...');
        var current_tab = $(".can-nav-tab .active").attr('id');
        if(current_tab == "can-offer-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + selectedValue + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=";
        }else if(current_tab == "can-added-nims-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + selectedValue + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
        }else{
            url = "<?php echo $base_url; ?>" + "?per_page=" + selectedValue + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
        }
        window.location.href =url;
    });

    $(document).on('click', '#all_user_list_paginate .paginate_button', function() {
        // Extract the page number from the data attribute
        var page = $(this).data('dt-idx');
        if ($(this).hasClass('next')) {
            // Handle the "Next" button click event here
            page = page_no + 1;
        } else if ($(this).hasClass('previous')) {
            // Handle the "Previous" button click event here
            page = page_no - 1;
        }

        var url = '';
        var current_tab = $(".can-nav-tab .active").attr('id');

        if(current_tab == "can-offer-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=";
        }else if(current_tab == "can-added-nims-li"){
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
        }else{
            url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
        }
        
        // Build the URL with both per_page and page_no parameters
        if (!$(this).hasClass('disabled')) {
            waitingDialog.show('Loading...');
            window.location.href =url;
        }
    });

    // $(document).on('order.dt', '#all_user_list', function() {
    $(document).on('click', '#all_user_list th', function() {
        var order = all_user_list.order(); // Get the current ordering information
        var columnIndex = order[0][0]; // Get the index of the column that was clicked
        var sortingDirection = order[0][1]; // Get the sorting direction ('asc' or 'desc')

        if(columnIndex == 1 ||columnIndex == 7){
            var url = '';
            waitingDialog.show('Loading...');
            page_no = 1;
            var current_tab = $(".can-nav-tab .active").attr('id');
            if(current_tab == "can-offer-li"){
                url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=true" + "&added_nims=" + "&order=" + columnIndex + "&sort_direction=" + sortingDirection;
            }else if(current_tab == "can-added-nims-li"){
                url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true" + "&order=" + columnIndex + "&sort_direction=" + sortingDirection;;
            }else{
                url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + search + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=" + "&order=" + columnIndex + "&sort_direction=" + sortingDirection;;
            }
            window.location.href =url;
        }
    });
    $(document).on('show.bs.modal', '#static_email_modal', function (e) {
        CKEDITOR.instances.email_message.setData('');
        $('#email_subject').val('');

    });

    function load_datatable(){
       $('#expe_to').parent().find('span.text-danger').remove();
        if(parseInt(expe_from) > parseInt(expe_to)){
            $('#expe_to').parent().append('<span class="text-danger">Please select experience to year greater than from year</span>');
            return false;
        }

        all_user_list = $('#all_user_list').DataTable({
            responsive: true,
            dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
            displayLength: per_page, // Set the number of items displayed per page
            lengthMenu: [[-1, 10, 20, 50, 100, 500], ["All", 10, 20, 50, 100, 500]],
            buttons: {         
                dom: {
                    button: {className: 'btn btn-default'}
                },
            },
            searching: false, // Disable default search option
            drawCallback: function(settings) {
                $(".selectall").prop('checked', false);
                $('.selectall').uniform();
                $('.case').uniform();
                
                // Update pagination information
                $('#all_user_list_info').html('Showing ' + (start + 1) + ' to ' + (end) + ' of ' + totalRecords + ' entries'); // Update info text

                var totalPages = Math.ceil(totalRecords/per_page); // Total number of pages
                var maxButtonsToShow = 10; // Maximum number of buttons to show

                // Clear existing page numbers
                $('#all_user_list_paginate .paginate_button:not(.previous, .next)').remove();

                // Calculate the starting and ending page numbers to display
                var startPage = Math.max(1, Math.min(page_no - Math.floor(maxButtonsToShow / 2), totalPages - maxButtonsToShow + 1));
                var endPage = Math.min(startPage + maxButtonsToShow - 1, totalPages);

                // Update pagination buttons with correct page numbers
                for (var i = startPage; i <= endPage; i++) {
                    var $pageButton = $('<a>', {
                        'class': 'paginate_button',
                        'aria-controls': 'all_user_list',
                        'data-dt-idx': i,
                        'tabindex': 0,
                        'text': i
                    });

                    if (i === parseInt(page_no)) {
                        $pageButton.addClass('current');
                    }

                    $('#all_user_list_next').before($pageButton);
                }

                // Add first and last page buttons
                $('#all_user_list_previous').after($('<a>', {
                    'class': 'paginate_button',
                    'aria-controls': 'all_user_list',
                    'data-dt-idx': 1,
                    'tabindex': 0,
                    'text': 'First'
                }));

                $('#all_user_list_next').before($('<a>', {
                    'class': 'paginate_button',
                    'aria-controls': 'all_user_list',
                    'data-dt-idx': totalPages,
                    'tabindex': 0,
                    'text': 'Last'
                }));

                // Disable or enable previous and next buttons
                $('#all_user_list_previous').toggleClass('disabled', parseInt(page_no) === 1);
                $('#all_user_list_next').toggleClass('disabled', parseInt(page_no) === parseInt(totalPages));

                // Disable "First" and "Previous" buttons if on the first page
                if (parseInt(page_no) === 1) {
                    $('#all_user_list_previous, #all_user_list_paginate .paginate_button[data-dt-idx="1"]').addClass('disabled');
                } else {
                    $('#all_user_list_previous, #all_user_list_paginate .paginate_button[data-dt-idx="1"]').removeClass('disabled');
                }

                // Disable "Last" and "Next" buttons if on the last page
                if (parseInt(page_no) === parseInt(totalPages)) {
                    $('#all_user_list_next, #all_user_list_paginate .paginate_button[data-dt-idx="' + totalPages + '"]').addClass('disabled');
                } else {
                    $('#all_user_list_next, #all_user_list_paginate .paginate_button[data-dt-idx="' + totalPages + '"]').removeClass('disabled');
                }
            },
            // Define the info option to customize the pagination information
            info: true,
            columnDefs: [
                {
                    targets: [0, 2, 3, 4, 5,6, 8], // Columns to disable
                    searchable: false,
                    orderable: false,
                }
            ],
            order: [[getColumnIndex, getColumnDirection]] 
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    function appendSearch() {
        // Create the search input element
        var searchInput = $('<input>', {
            'type': 'text',
            'class': 'form-control top-search',
            'id': 'top-search',
            'placeholder': 'Search',
            'style': 'width: 15%;margin-right: 3px;height: 36px;', // Added CSS properties
            'value': search
        });

        // Create the search button element
        var searchButton = $('<button>', {
            'type': 'button',
            'class': 'btn btn-primary top-search-btn',
            'text': 'Search'
        });

        // Append the search input and search button to a div
        var searchDiv = $('<div>', {
            'class': 'align-items-center',
            'style': 'display: flex;' // Added CSS properties
        });

        searchDiv.append(searchInput);
        searchDiv.append(searchButton);

        // Append the search div to the datatable-header class
        $('.datatable-header').append(searchDiv);
    }

    // function load_datatable(){
    //    var apply_for = $('#apply_for').val();
    //    var round = $('#round').val();
    //    var assigned_to = $('#assigned_to').val();
    //    var req_view_from_date = $('#req_view_from_date').val();
    //    var req_view_to_date = $('#req_view_to_date').val();
    //    var expe_from = $('#expe_from').val();
    //    var expe_to = $('#expe_to').val();
    
    //    $('#expe_to').parent().find('span.text-danger').remove();
    //     if(parseInt(expe_from) > parseInt(expe_to)){
    //         $('#expe_to').parent().append('<span class="text-danger">Please select experience to year greater than from year</span>');
    //         return false;
    //     }
    
    //     var all_user_list = $('#all_user_list').DataTable({
    //         responsive:true,
    //         dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
    //         "processing": true,
    //         "serverSide": true,
    //         "order": [[9, "desc"]],
    //         // "displayLength": 50,
    //         "lengthMenu": [[-1,10, 20, 50, 100], ["All",10, 20, 50, 100]],
    //         "destroy":true,

          
    //         // "ajax": {
    //         //     "url": "<?=$filter_link?>",
    //         //     "type": "POST",
    //         //     "data": function(d) {
    //         //         // Pass pagination parameters
    //         //         d.start = d.start || 0;
    //         //         d.length = d.length || 10;

    //         //         // Pass other filter parameters
    //         //         d.offer_applicant = $('#offer_applicant').val();
    //         //         d.added_nims = $('#added_nims').val();
    //         //         // Add other filter parameters as needed
    //         //         d.apply_for = apply_for;
    //         //         d.round = round;
    //         //         d.assigned_to = assigned_to;
    //         //         d.req_view_from_date = req_view_from_date;
    //         //         d.req_view_to_date = req_view_to_date;
    //         //         d.expe_from = expe_from;
    //         //         d.expe_to = expe_to;
    //         //     },
    //         //     // "data":{
    //         //     //     "apply_for": apply_for,
    //         //     //     "round": round,
    //         //     //     "assigned_to": assigned_to,
    //         //     //     "req_view_from_date": req_view_from_date,
    //         //     //     "req_view_to_date": req_view_to_date,
    //         //     //     "expe_from" : expe_from,
    //         //     //     "expe_to" : expe_to,
    //         //     // },
    //         // },
    //         // language: {
    //         //     search: "_INPUT_",
    //         //     searchPlaceholder: "Search",
    //         //     "infoFiltered": "",
    //         //     "deferLoading": 1,
    //         //     //'loadingRecords': '&nbsp;',
    //         //     'processing': waitingDialog.show('Please Wait...'),
    //         // },
    //         "columnDefs": [{"targets": [ 0,4,5,7 ],"orderable": false,className: "text-center"},{"targets": [ 8 ],"orderable": false},{"targets": [ 9 ],visible:false
    //         }],
    //         buttons: {            
    //             dom: {
    //                 button: {className: 'btn btn-default'}
    //             },
    //         },
    //         "drawCallback": function( settings ) {
    //             $(".selectall").prop('checked', false);
    //             $('.selectall').uniform();
    //             $('.case').uniform();
    //             waitingDialog.hide();
    //         }
    //     });
    //     $('#all_user_list').on( 'page.dt', function () {
    //         waitingDialog.show('Please Wait...');
    //     });
    
    //     $('#all_user_list').on( 'length.dt', function ( e, settings, len ) {
    //         waitingDialog.show('Please Wait...');
    //     });
    //     $('.dataTables_length select').select2({
    //         minimumResultsForSearch: Infinity,
    //         width: 'auto'
    //     });
    // }

    // Get URL parameters
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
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
        $('#top-search').val("");
    }

    $(document).on('click', '#can-offer-tab', function(){
        $("#applicant-tbody").empty();
        clear_filter_data();
        waitingDialog.show('Loading...');
        page_no = 1;
        var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to  + "&offer_applicant=true" + "&added_nims=";
        window.location.href = url;
    });

    $(document).on('click', '#can-list-tab', function(){
        $("#offer-cand-tbody").empty();
        clear_filter_data();
        waitingDialog.show('Loading...');
        page_no = 1;
        var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=";
        window.location.href = url;
    });

    $(document).on('click', '#can-added-nims-tab', function(){
        $("#added-nims-cand-tbody").empty();
        clear_filter_data();
        waitingDialog.show('Loading...');
        page_no = 1;
        var url = "<?php echo $base_url; ?>" + "?per_page=" + per_page + "&page_no=" + page_no + "&search=" + "&req_view_from_date=" + req_view_from_date + "&req_view_to_date=" + req_view_to_date + "&expe_from=" + expe_from + "&expe_to=" + expe_to + "&apply_for=" + apply_for + "&round=" + round + "&assigned_to=" + assigned_to + "&offer_applicant=" + "&added_nims=true";
        window.location.href = url;
    });

    $('#all_user_list tbody').on('click', '.can-off-caret', function () {
        $this = $(this);
        var candidate_id = $this.attr("data-id");
        var file_resume = $this.attr("data-file-r");
        var file_print = $this.attr("data-file-p");
        var file_offer = $this.attr("data-file-off");
        var tr = $this.closest('tr');
        var row = all_user_list.row( tr );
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
                            var aws_file_url = "<?php echo $aws_file_url; ?>";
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
    // $(document).on("click", ".selectall", function () {
    //     $(".case").prop('checked', $(this).prop("checked"));
    //     $('.selectall').uniform();
    //     $('.case').uniform();

    // });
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
                                        location.reload();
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
                return false;
            }
        });
    });

    $( document ).ready(function() {
        var store_checked_id = [];
        $(document).on("click", ".selectall", function () {
            $(".case").prop('checked', $(this).prop("checked"));
            $('.selectall').uniform();
            $('.case').uniform();

            var req_view_from_date = getUrlParameter('req_view_from_date');
            var req_view_to_date = getUrlParameter('req_view_to_date');
            var expe_from = getUrlParameter('expe_from');
            var expe_to = getUrlParameter('expe_to');
            var apply_for = getUrlParameter('apply_for');
            var round = getUrlParameter('round');
            var assigned_to = getUrlParameter('assigned_to');
            var offer_applicant = getUrlParameter('offer_applicant');
            var added_nims = getUrlParameter('added_nims');

            
            // Send AJAX request to fetch cand_id
            $.ajax({
                url: '<?php echo $fetch_ids_url; ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    per_page: per_page,
                    page_no: page_no,
                    search: search,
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
            CKEDITOR.instances.email_message.updateElement();
            var message = $("#email_message").val();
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
            CKEDITOR.instances.email_message.setData('');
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
<script>
    var areas = Array('email_message');
$.each(areas, function (i, area) {
  CKEDITOR.replace( area, {
          // Define the toolbar groups as it is a more accessible solution.
          height: '200px',
          toolbarGroups: [
              { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
              { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
              { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
              { name: 'forms', groups: [ 'forms' ] },
              { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
              { name: 'paragraph', groups: [ 'list',  'blocks', 'align', 'bidi', 'paragraph' ] },
              { name: 'links', groups: [ 'links' ] },
              { name: 'insert', groups: [ 'insert' ] },
              { name: 'styles', groups: [ 'styles' ] },
              { name: 'colors', groups: [ 'colors' ] },
              { name: 'tools', groups: [ 'tools' ] },
              { name: 'others', groups: [ 'others' ] },
              { name: 'about', groups: [ 'about' ] }    
          ],
          // Remove the redundant buttons from toolbar groups defined above.
         removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About,Subscript,Superscript,Source,Image,Table,Strike,Styles,indentlist,indentblock',
      });
});
</script>