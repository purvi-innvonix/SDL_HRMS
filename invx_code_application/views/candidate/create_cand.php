<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
    }
    
    //$is_admin = $this->auth->is_admin();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        //$back = base_url() . "candidate/candidate";
    }
    $back = $cnt["url"] . "/";
    $web_applicant = array();
    $is_web_applicant = false;
    $applicant_resume = $this->config->item("applicant_resume");
    
    $interview_taken_user_list = array();
    $apply_for_list = array();
    if (isset($output_data["interview_taken_user_list"]) && !empty($output_data["interview_taken_user_list"])) {
        $interview_taken_user_list = $output_data["interview_taken_user_list"];
    }
    if (isset($output_data["apply_for_list"]) && !empty($output_data["apply_for_list"])) {
        $apply_for_list = $output_data["apply_for_list"];
    }
    if (isset($output_data["category_list"]) && !empty($output_data["category_list"])) {
        $category_list = $output_data["category_list"];
    }
    if (isset($output_data["category_list_apt"]) && !empty($output_data["category_list_apt"])) {
        $category_apt_list = $output_data["category_list_apt"];
    }
    if (isset($output_data['web_applicant']) && !empty($output_data['web_applicant'])) {
        $web_applicant = $output_data['web_applicant'];
        $is_web_applicant = true;
        $back = base_url() . "candidate/web_applicant";
    }
    ?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
                    <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_first_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_first_name'] : NULL);
                                    $field_value = ($is_web_applicant ? $web_applicant->canda_first_name : NULL);
                                }
                                ?>
                            <label for="cand_first_name" class="control-label col-md-3 col-sm-3 col-xs-12" for="">First Name*
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input value="<?php echo $field_value; ?>" id="cand_first_name" name="cand_first_name"  type="text" placeholder="First Name" class="form-control col-md-7 col-xs-12" required="required" data-parsley-required-message="Please enter first name"/>
                                <?php echo form_error('cand_first_name'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_last_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_last_name'] : NULL);
                                    $field_value = ($is_web_applicant ? $web_applicant->canda_last_name : NULL);
                                }
                                ?>
                            <label for="cand_last_name" class="control-label col-md-3 col-sm-3 col-xs-12" for="">Last Name*
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input value="<?php echo $field_value; ?>" id="cand_last_name" name="cand_last_name"  type="text" placeholder="Last Name" class="form-control col-md-7 col-xs-12" required="required" data-parsley-required-message="Please enter last name"/>
                                <?php echo form_error('cand_last_name'); ?>
                            </div>
                        </div>
                        <div class="form-group" style="display: none;">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_middle_name">Password
                            </label>
                            <?php $random = mt_rand(100, 10000);?>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input value="<?php echo $random . 'invx'; ?>" id="random_pwd" name="random_pwd"  type="text" class="form-control col-md-7 col-xs-12"/>
                                <?php echo form_error('random_pwd'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="apply_for_list">Apply For<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select required="required" class="select" data-placeholder="Select Position" name="apply_for_list" id="apply_for_list" data-parsley-required-message="Please select apply for" data-parsley-errors-container="#select2-error">
                                <?php
                                    if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
                                        $user_group = set_value('apply_for_list');
                                        if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($is_update ? $update_data['apply_for_list'] : NULL);
                                        }
                                        if (!(isset($user_group) && !empty($user_group))) {
                                            echo "<option value='' selected='selected' disabled='disabled'>Select Position</option>";
                                        }
                                        if ($is_web_applicant) {
                                            $user_group = $web_applicant->canda_apply_for;
                                        }
                                        foreach ($apply_for_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['car_id'])) ? "selected='selected'" : "") . "value='" . $value['car_id'] . "'>" . $value['car_name'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('apply_for_list'); ?>
                                <div id="select2-error"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_resume');
                                $padding = "";
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_resume'] : NULL);
                                    $field_value = ($is_web_applicant ? $web_applicant->canda_resume : NULL);
                                    if($is_web_applicant){
                                        $padding = "resume-div-cls";
                                    }
                                }
                                ?>
                            <label for="cand_resume" class="control-label col-md-3 col-sm-3 col-xs-12" for="">Resume*
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12 <?= $padding; ?>">
                                <?php 
                                    if((isset($field_value) && !empty($field_value))){
                                        if(file_exists($applicant_resume . $field_value)){?>
                                <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>
                                <label class="control-label">Download</label><a href="<?=base_url() .$applicant_resume . $field_value?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a>
                                <?php   }else{
                                    $cand_aws_folder = $web_applicant->canda_aws_folder;
                                    $aws_file_url = "candidate/candidate/get_aws_file/".$cand_aws_folder.$field_value; 
                                    ?>      
                                <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>  
                                <label class="control-label">Download</label><a href="<?php echo site_url($aws_file_url); ?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a>
                                <?php } ?>        
                                <?php    
                                    }else{
                                    ?>        
                                <input type="file" name="cand_resume" id="cand_resume" accept=".pdf,.doc,.docx" required="required" data-parsley-required-message="Please select resume" data-parsley-errors-container="#resume-errors">
                                <div class="help-block">(Allowed file extentions: pdf,doc,docx)</div>
                                <div id="resume-errors"></div>
                                <?php echo form_error('cand_resume'); ?>
                                <?php    
                                    }
                                    ?>
                            </div>
                        </div>
                        <div id="quiz_section">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Quiz Test ?
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <label class="switch">
                                    <?php
                                        $quiz_test = NULL;
                                        $temp_value = set_value('quiz_test');
                                        if (isset($temp_value) && !empty($temp_value)) {
                                            $quiz_test = $temp_value;
                                        } else {
                                            $quiz_test = ($is_update ? $update_data['quiz_test'] : NULL);
                                        }
                                        ?>
                                    <input type="checkbox" name="quiz_test" id="quiz_test" <?php echo $quiz_test == 'on' ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                    </label>
                                    <?php echo form_error('quiz_test'); ?>
                                </div>
                            </div>
                            <div class="form-group" id="quiz_sub" style="display: <?=$quiz_test == 'on' ? 'block' : 'none'?>;">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="category_list">Exam Subject <span class="">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="select" data-placeholder="Select Subject" name="category_list" id="category_list" data-parsley-required-message="Please select exam subject" data-parsley-errors-container="#select2-cat-error">
                                    <?php
                                        $user_group = NULL;
                                        if (isset($category_list) && !empty($category_list) && count($category_list) > 0) {
                                            $user_group = set_value('category_list');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['category_list'] : NULL);
                                            }
                                            if (!(isset($user_group) && !empty($user_group))) {
                                                echo "<option value='' selected='selected' disabled='disabled'>Select Subject</option>";
                                            }
                                            foreach ($category_list as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['cat_id'])) ? "selected='selected'" : "") . "value='" . $value['cat_id'] . "'>" . $value['category_name'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('category_list'); ?>
                                    <div id="select2-cat-error"></div>
                                </div>
                            </div>
                        </div>
                        <div id="aptitide_section">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Aptitude Test ?
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <label class="switch">
                                    <?php
                                        $aptitude_test = NULL;
                                        $temp_value = set_value('aptitude_test');
                                        if (isset($temp_value) && !empty($temp_value)) {
                                            $aptitude_test = $temp_value;
                                        } else {
                                            $aptitude_test = ($is_update ? $update_data['aptitude_test'] : NULL);
                                        }
                                        ?>
                                    <input type="checkbox" name="aptitude_test" id="aptitude_test" <?php echo $aptitude_test == 'on' ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                    </label>
                                    <?php echo form_error('aptitude_test'); ?>
                                </div>
                            </div>
                            <div class="form-group" id="apt" style="display: <?=$user_group != '' ? 'block' : 'none'?>;">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="aptitude_list">Aptitude Type <span class="">*</span></label>
                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                    <select class="select" data-placeholder="Select Aptitude" name="aptitude_list" id="category_apt_list" data-parsley-required-message="Please select aptitude type" data-parsley-errors-container="#select2-apt-error">
                                    <?php
                                        if (isset($category_apt_list) && !empty($category_apt_list) && count($category_apt_list) > 0) {
                                            $user_group = set_value('category_apt_list');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['category_apt_list'] : NULL);
                                            }
                                            if (!(isset($user_group) && !empty($user_group))) {
                                                echo "<option value='' selected='selected' disabled='disabled'>Select Aptitude</option>";
                                            }
                                            foreach ($category_apt_list as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['cat_id'])) ? "selected='selected'" : "") . "value='" . $value['cat_id'] . "'>" . $value['category_name'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('aptitude_list'); ?>
                                    <div id="select2-apt-error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="static-footer-btn sticky">
                            <div class="">
                                <button type="submit" class="btn btn-success" name="basic_detail" id="basic_detail">Save</button>
                                <a class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
    
        $("#cand_interview_date").datetimepicker({
            format: 'DD/MM/YYYY',
        });
        $("#cand_interview_time").datetimepicker({
            format: 'LT',
        });
    });
    
    function get_username(){
        var x = Math.floor((Math.random() * 10000) + 1);
        if(x != ""){
            document.getElementById("random_pwd").value = x+"invx";
        }
    }
    
    $('input[name="quiz_test"]').click(function(){
        if($('input[name="quiz_test"]:checked').val() != 'on'){
            $("#quiz_sub").slideUp();
            $('select[name="category_list"]').val("").change();
            $('#quiz_section').removeAttr("class");
            $('#category_list').removeAttr("required");
            $("#aptitide_section").css("margin-top", "0px");
        }
        else{
            $("#quiz_sub").slideDown();
            $("#quiz_section").attr("class", "exam-section-div");
            $("#category_list").attr("required", "required");
            $("#aptitide_section").css("margin-top", "7px");
        }
    });
    
    $('input[name="aptitude_test"]').click(function(){
        if($('input[name="aptitude_test"]:checked').val() != 'on'){
            $("#apt").slideUp();
            $('select[name="aptitude_list"]').val("").change();
            $('#aptitide_section').removeAttr("class");
            $('#category_apt_list').removeAttr("required");
        }
        else{
            $("#apt").slideDown();
            $("#aptitide_section").attr("class", "exam-section-div");
            $("#category_apt_list").attr("required", "required");
        }
    });
    
</script>