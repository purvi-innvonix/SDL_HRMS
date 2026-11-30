<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
    }
    
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
    }
    $is_admin = $this->auth->is_admin();
    $current_user_id = $this->auth->get_user_id();
    $interview_taken_user_list = array();
    $apply_for_list = array();
    if (isset($output_data["interview_taken_user_list"]) && !empty($output_data["interview_taken_user_list"])) {
        $interview_taken_user_list = $output_data["interview_taken_user_list"];
    }
    if (isset($output_data["apply_for_list"]) && !empty($output_data["apply_for_list"])) {
        $apply_for_list = $output_data["apply_for_list"];
    }
    ?>
<?php
    // $round_display_array = array(1,3, 2, 5, 6);
    // if($update_data['cfbk_is_technical'] == 3 && (in_array($update_data['cfbk_is_practical'],$round_display_array)) && isset($update_data['cfbk_is_practical_time']) ){
    //     $display_current_tab = 1;
    // }else if($update_data['cfbk_is_technical'] == 3 && ($update_data['cfbk_is_practical'] == 3 && !isset($update_data['cfbk_is_practical_time'] ))) {
    //     $display_current_tab = 1;
    // }
    // else{
    //     $display_current_tab = 0;
    // }
    
    //Display Tab on page Load
    $cand_taken_by = $update_data['cand_taken_by'];
    $practical_taken_by = $update_data['practical_taken_by'];
    $round_display_array = array(1,3, 2, 5, 6);
    if($is_admin || ($cand_taken_by == $practical_taken_by) ){
        if($update_data['cfbk_is_technical'] == 3 && (in_array($update_data['cfbk_is_practical'],$round_display_array)) && isset($update_data['cfbk_is_practical_time']) ){
            $display_current_tab = 1;
        }else if($update_data['cfbk_is_technical'] == 3 && ($update_data['cfbk_is_practical'] == 3 && !isset($update_data['cfbk_is_practical_time'] ))) {
            $display_current_tab = 1;
        }else{
            $display_current_tab = 0;
        }  
    }else{
        if($current_user_id == $practical_taken_by){
            $display_current_tab = 1;
        }else{
           $display_current_tab = 0; 
        }
    }
    
    
    $round_value = array(3, 2, 5);
    $tech_sta = $update_data['cfbk_is_technical'];
    $prac_sta = $update_data['cfbk_is_practical'];
    
    if (in_array($tech_sta,$round_value)){
      $tech_radio_cls =  " radio_dis";
    }else{
      $tech_radio_cls = "";  
    }
    
    if (in_array($prac_sta,$round_value)){
      $prac_radio_cls =  " radio_dis";
    }else{
      $prac_radio_cls = "";  
    }
    
    
    if (in_array($tech_sta,$round_value)){
      $tech_read =  "disabled='disabled'";
    }else{
      $tech_read = "";  
    }
    
    if (in_array($prac_sta,$round_value)){
      $prac_read =  "disabled='disabled'";
    }else{
      $prac_read = "";  
    }
    
    ?>
<style type="text/css">
    .form-horizontal .radio .choice, .form-horizontal .radio-inline .choice{
    top: 0px;
    }
    .wizard > .steps > ul > li a {
    margin-bottom: 0px;
    }
    .custom_feed_textarea{
    opacity: 0;
    position: absolute;
    top: 33px;
    z-index: -1;
    display: block !important;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["short_title"]) : NULL); ?></span><span class="can_dis_name"><?php echo (($update_data['cand_first_name']) ? ucwords($update_data['cand_first_name']) : NULL) ." ".(($update_data['cand_last_name']) ? ucwords($update_data['cand_last_name']) : NULL).", ".(($update_data['car_name']) ? ucwords($update_data['car_name']) : NULL) ; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="ajax-alert"></div>
<!-- <div class="row theme-wizard"> -->
<div class="row">
    <div class="panel-body">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal form-label-left steps-basic steps-validation can_wiz_form" id="basic_detail_part_1_form" method="post" accept-charset="utf-8">
            <div class="error_can_step validation-error-label"></div>
            <div class="success_can_step alert-success"></div>
            <?php $get_result_id = $this->uri->segment(4); ?>
            <input type="hidden" name="store_result_id" value="<?php echo $get_result_id; ?>" id="store_result_id">                           
            <h6><small>Technical</small></h6>
            <fieldset>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12" >
                        <div class="x_title">
                            <h4>Technical Information</h4>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                <?php if($is_admin || ($cand_taken_by == $current_user_id) ){ ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-md-6 col-sm-6 col-xs-12" >
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_basic_skill');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
                                    }
                                    ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_basic_skill">Basic Skill:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select2" <?php echo $tech_read; ?> data-placeholder="Basic Skill" name="cfbk_basic_skill" id="cfbk_basic_skill" required>
                                    <?php
                                        $basicskill_list = $this->config->item("app_settings_16");
                                        if (isset($basicskill_list) && !empty($basicskill_list) && count($basicskill_list) > 0) {
                                            $user_group = set_value('cfbk_basic_skill');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
                                            }
                                            echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Basic skill</option>";
                                            foreach ($basicskill_list as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('cfbk_basic_skill'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_technical_skill');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
                                    }
                                    ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_technical_skill">Technical Skill:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select2 required" <?php echo $tech_read; ?> data-placeholder="Technical Skill" name="cfbk_technical_skill" id="cfbk_technical_skill" required>
                                    <?php
                                        $cfbk_technical_skill = $this->config->item("app_settings_16");
                                        if (isset($cfbk_technical_skill) && !empty($cfbk_technical_skill) && count($cfbk_technical_skill) > 0) {
                                            $user_group = set_value('cfbk_technical_skill');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
                                            }
                                            echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Technical skill</option>";
                                            foreach ($cfbk_technical_skill as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('cfbk_technical_skill'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_knowledge_deepness');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_knowledge_deepness'] : NULL);
                                    }
                                    ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_knowledge_deepness">Knowledge Deepness:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select2" <?php echo $tech_read; ?> data-placeholder="Knowledge Deepness" name="cfbk_knowledge_deepness" id="cfbk_knowledge_deepness" required>
                                    <?php
                                        $cfbk_knowledge_deepness = $this->config->item("app_settings_16");
                                        if (isset($cfbk_knowledge_deepness) && !empty($cfbk_knowledge_deepness) && count($cfbk_knowledge_deepness) > 0) {
                                            $user_group = set_value('cfbk_knowledge_deepness');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['cfbk_knowledge_deepness'] : NULL);
                                            }
                                            echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Knowledge Deepness</option>";
                                            foreach ($cfbk_knowledge_deepness as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('cfbk_knowledge_deepness'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12" >
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_overall_skill');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_overall_skill'] : NULL);
                                    }
                                    ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_overall_skill">Overall Skill:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select2" <?php echo $tech_read; ?> data-placeholder="Overall Skill" name="cfbk_overall_skill" id="cfbk_overall_skill" required>
                                    <?php
                                        $cfbk_overall_skill = $this->config->item("app_settings_16");
                                        if (isset($cfbk_overall_skill) && !empty($cfbk_overall_skill) && count($cfbk_overall_skill) > 0) {
                                            $user_group = set_value('cfbk_overall_skill');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['cfbk_overall_skill'] : NULL);
                                            }
                                            echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Overall Skill</option>";
                                            foreach ($cfbk_overall_skill as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('cfbk_overall_skill'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_representation_skill');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_representation_skill'] : NULL);
                                    }
                                    ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_representation_skill">Representation Skill:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <select class="form-control select2" <?php echo $tech_read; ?> data-placeholder="Representation Skill" name="cfbk_representation_skill" id="cfbk_representation_skill" required>
                                    <?php
                                        $cfbk_representation_skill = $this->config->item("app_settings_16");
                                        if (isset($cfbk_representation_skill) && !empty($cfbk_representation_skill) && count($cfbk_representation_skill) > 0) {
                                            $user_group = set_value('cfbk_representation_skill');
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['cfbk_representation_skill'] : NULL);
                                            }
                                            echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Representation Skill</option>";
                                            foreach ($cfbk_representation_skill as $key => $value) {
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php echo form_error('cfbk_representation_skill'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_comment');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_comment'] : NULL);
                                    }
                                    ?>
                                <label class="control-label" style="" for="cfbk_comment">Feedback Comment:<span class="required">*</span></label>
                                <div class="technical_comment_div">
                                    <textarea style="width: 100%;" <?php echo $tech_read; ?> id="cfbk_comment" name="cfbk_comment"  type="text"  class="form-control tinymce_basic_technical custom_feed_textarea"  placeholder="Comment" required><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('cfbk_comment'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-md-6 col-sm-6 col-xs-12" >
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12" for="cfbk_is_technical">Technical Round:<span class="required">*</span></label>
                                    <div class="col-md-8 col-sm-8 col-xs-12 control-label">
                                        <label class="radio-inline new_drop" style="padding-top: 0px;">
                                        <input type="radio" name="cfbk_is_technical" <?php echo $tech_read; ?> value="3" id="cfbk_is_technical"  class="styled1" value="3" <?=($update_data['cfbk_is_technical'] == 3 ? 'checked="checked"' : '') ?>  required> <span class="convText tech_radio<?php echo $tech_radio_cls; ?>">Cleared </span>
                                        </label>
                                        <label class="radio-inline new_drop" style="padding-top: 0px;">
                                        <input type="radio" value="2" <?php echo $tech_read; ?> name="cfbk_is_technical" id="cfbk_is_technical" class="styled1" value="2" <?=($update_data['cfbk_is_technical'] == 2 ? 'checked="checked"' : '') ?>  required><span class="convText tech_radio<?php echo $tech_radio_cls; ?>"> Not Cleared </span>
                                        </label>
                                        <label class="radio-inline new_drop" style="padding-top: 0px;">
                                        <input type="radio" value="5" <?php echo $tech_read; ?> name="cfbk_is_technical" id="cfbk_is_technical" class="styled1" value="5" <?=($update_data['cfbk_is_technical'] == 5 ? 'checked="checked"' : '') ?> required ><span class="convText tech_radio<?php echo $tech_radio_cls; ?>"> On Hold </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12"></div>
                        </div>
                    </div>
                <?php } ?>    
                </div>
                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
            </fieldset>
            <h6><small>Practical</small></h6>
            <fieldset>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h4>Practical Information</h4>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php if($is_admin || ($practical_taken_by == $current_user_id) ){ ?>
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_need_practical"> Need Practical:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <label class="switch">
                                <input type="checkbox" disabled id="cfbk_need_practical" <?php echo $prac_read; ?> name="cfbk_need_practical" <?php if (isset($update_data['cfbk_need_practical']) && !empty($update_data['cfbk_need_practical'])) {echo 'checked="checked"';}?>>
                                <span class="slider round"></span>
                                </label>
                                <?php echo form_error('cfbk_need_practical'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    if (isset($update_data['cfbk_is_practical_time']) && !empty($update_data['cfbk_is_practical_time'])) {
                        $cand_dob = new DateTime($update_data['cfbk_is_practical_time']);
                        $prac_time = $cand_dob->format("d-m-Y H:i");
                    }else{
                        $prac_time = "";
                    }
                    ?>   
                <div class="row pract_detail_display" style="display: <?=$update_data['cfbk_need_practical'] == '1' ? 'block' : 'none'?>;">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical_time"> Practical Time:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" <?php echo $prac_read; ?> name="cfbk_is_practical_time" placeholder="Practical Time" id="cfbk_is_practical_time" disabled value="<?php echo $prac_time; ?>" class="form-control" required>
                                <?php echo form_error('cfbk_is_practical_time'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_prac_complete_status"> Completed status:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Completed status" name="cfbk_practical_complete_status" required id="cfbk_practical_complete_status">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_practical_complete_status');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_practical_complete_status'] : NULL);
                                    }
                                    
                                    $complete_status_list = $this->config->item("app_settings_16");
                                    if (isset($complete_status_list) && !empty($complete_status_list) && count($complete_status_list) > 0) {
                                        $user_group = set_value('cfbk_practical_complete_status');
                                        if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($is_update ? $update_data['cfbk_practical_complete_status'] : NULL);
                                        }
                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Complete Status</option>";
                                        foreach ($complete_status_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('cfbk_practical_complete_status'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_practical_coding_std"> Coding Standard:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Coding Standard" required name="cfbk_practical_coding_std" id="cfbk_practical_coding_std">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cfbk_practical_coding_std');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cfbk_practical_coding_std'] : NULL);
                                    }
                                    
                                    $coding_std = $this->config->item("app_settings_16");
                                    if (isset($coding_std) && !empty($coding_std) && count($coding_std) > 0) {
                                        $user_group = set_value('cfbk_practical_coding_std');
                                        if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($is_update ? $update_data['cfbk_practical_coding_std'] : NULL);
                                        }
                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Coding Standard</option>";
                                        foreach ($coding_std as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('cfbk_practical_coding_std'); ?>
                            </div>
                        </div>
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('cfbk_practical_time_taken');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_practical_time_taken'] : NULL);
                            }
                            ?>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical_task"> Practical Task:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Select Practical Task" required name="cfbk_is_practical_task" id="cfbk_is_practical_task">
                                <?php
                                    if (isset($practical_task_list) && !empty($practical_task_list) && count($practical_task_list) > 0) {
                                            $user_group = $update_data['cfbk_is_practical_task'];
                                            if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($user_group ? $user_group : NULL);
                                            }
                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Practical Task</option>";
                                        foreach ($practical_task_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['pract_id'])) ? "selected='selected'" : "") . "value='" . $value['pract_id'] . "'>". $value['desg_name'] . " - "  . $value['pract_name'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('cfbk_is_practical_task'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_practical_time_taken"> Time Taken:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" <?php echo $prac_read; ?> name="cfbk_practical_time_taken" placeholder="Practical Time" required id="cfbk_practical_time_taken" value="<?php echo $field_value; ?>" class="form-control">
                                <?php echo form_error('cfbk_practical_time_taken'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('cfbk_practical_comment');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_practical_comment'] : NULL);
                            }
                            ?>
                        <label class="control-label" for="cfbk_practical_comment">Feedback Comment:<span class="required">*</span></label>
                        <div class="">
                            <textarea style="width: 100%;" id="cfbk_practical_comment" name="cfbk_practical_comment"  type="text" class="form-control tinymce_basic_practical custom_feed_textarea" placeholder="Comment" required><?php echo $field_value; ?></textarea>
                            <?php echo form_error('cfbk_practical_comment'); ?>
                        </div>
                    </div>
                </div>
                <div class="row pract_detail_display" style="display: <?=$update_data['cfbk_need_practical'] == '1' ? 'block' : 'none'?>;">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical">Practical Round:<span class="required">*</span></label>
                            <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                                <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="cfbk_is_practical" <?php echo $prac_read; ?> id="cfbk_is_practical" required class="styled1" value="3" <?=($update_data['cfbk_is_practical'] == 3 ? 'checked="checked"' : '') ?>  > <span class="convText prac_radio<?php echo $prac_radio_cls; ?>">Cleared </span>
                                </label>
                                <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="cfbk_is_practical" <?php echo $prac_read; ?> id="cfbk_is_practical" required class="styled1" value="2" <?=($update_data['cfbk_is_practical'] == 2 ? 'checked="checked"' : '') ?>  ><span class="convText prac_radio<?php echo $prac_radio_cls; ?>"> Not Cleared </span>
                                </label>
                                <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" <?php echo $prac_read; ?> name="cfbk_is_practical" id="cfbk_is_practical" required class="styled1" value="5" <?=($update_data['cfbk_is_practical'] == 5 ? 'checked="checked"' : '') ?>  ><span class="convText prac_radio<?php echo $prac_radio_cls; ?>"> On Hold </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
            <?php } ?>
            </fieldset>
        </form>
    </div>
    </span>
</div>
</div>
<div class="panel-heading"></div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
     var latest_index = parseInt("<?php echo $display_current_tab; ?>");
    
    var is_admin = "<?php echo $is_admin; ?>";
    var current_user_id = "<?php echo $current_user_id; ?>";
    var cand_taken_by = "<?php echo $cand_taken_by; ?>";
    var practical_taken_by = "<?php echo $practical_taken_by; ?>";
    
        $(".steps-validation").steps({
          headerTag: "h6",
          bodyTag: "fieldset",
          transitionEffect: "fade",
          //titleTemplate: '#title#',
          titleTemplate: '<span class="number">#index#</span> #title#',
          autoFocus: true,
          submitButtonClass:'btn btn-primary',
          //enableAllSteps: is_update,
          startIndex: parseInt("<?php echo $display_current_tab; ?>"),
    
        onStepChanging: function (event, currentIndex, newIndex) {
            var res_written = parseInt("<?php echo $restrict_written; ?>");
            var res_technical = parseInt("<?php echo $restrict_technical; ?>");
            var res_practical = parseInt("<?php echo $restrict_practical; ?>");
            var res_hr = parseInt("<?php echo $restrict_hr; ?>");
    
              var currentIndex_valid = true;
              if (currentIndex > newIndex){
                if(is_admin || (cand_taken_by == practical_taken_by)){
                  return true;
                }else{
                    show_stack('error',"You have not assign Technical round");
                    setTimeout(function(){$('.alert.bg-danger').remove();},5000);
                    return false;
                }
              }
    
              var form = $(this);
              // Clean up if user went backward before
              if (currentIndex < newIndex){
                  // To remove error styles
                  $(".body:eq(" + newIndex + ") label.error", form).remove();
                  $(".body:eq(" + newIndex + ") .error", form).removeClass("error");
              }
    
              // Disable validation on fields that are disabled or hidden.
              form.validate().settings.ignore = ":disabled,:hidden";
    
              // Start validation; Prevent going forward if false
              $(".error_can_step").empty();
              $(".success_can_step").empty();
              $("#cfbk_comment_error_display").hide();
    
              //For Technical wizard
              if(currentIndex == 0){
                if(newIndex <= latest_index){//for latest index check for non ajax call
                    currentIndex_valid = true;
                    if(is_admin || (cand_taken_by == practical_taken_by)){
                      currentIndex_valid = true;
                    }else{
                        show_stack('error',"You have not assign Practical round");
                        setTimeout(function(){$('.alert.bg-danger').remove();},5000);
                        return false;
                    }
                  }else{
                    currentIndex_valid = form.valid();
                    if(currentIndex_valid){
                        var show_result_id = $("#store_result_id").val();
                        var cfbk_is_technical = $('#cfbk_is_technical:checked').val();
                        var cfbk_basic_skill = $("#cfbk_basic_skill").val();
                        var cfbk_technical_skill = $("#cfbk_technical_skill").val();
                        var cfbk_knowledge_deepness = $("#cfbk_knowledge_deepness").val();
                        var cfbk_overall_skill = $("#cfbk_overall_skill").val();
                        var cfbk_representation_skill = $("#cfbk_representation_skill").val();
    
                        tinyMCE.triggerSave();
                        var cfbk_comment =$('#cfbk_comment').val();
                        currentIndex_valid = false;
                        var post_link = "<?php echo $cnt["url"]; ?>" + "update_tech_step_details";
                        $.ajax({
                            url: post_link,
                            type: 'POST',
                            data:{
                                show_result_id: show_result_id,
                                cfbk_is_technical: cfbk_is_technical,
                                cfbk_basic_skill: cfbk_basic_skill,
                                cfbk_technical_skill: cfbk_technical_skill,
                                cfbk_knowledge_deepness: cfbk_knowledge_deepness,
                                cfbk_overall_skill: cfbk_overall_skill,
                                cfbk_representation_skill: cfbk_representation_skill,
                                cfbk_comment: cfbk_comment
                            },
                            async:false,
                            beforeSend: function(){   
                            },
                            success: function(response) {
                               
                                if(response !== 'undefined' && response == true){
                                    if(is_admin || (cand_taken_by == practical_taken_by)){
                                        currentIndex_valid = true;
                                        latest_index++;
                                    }else{
                                        show_stack('error',"You have not assign Practical round");
                                        setTimeout(function(){$('.alert.bg-danger').remove();},5000);
                                    }
    
                                }else if(response !== 'undefined' && response == "not"){
                                    var err_msg = "Feedback recorded for candidate, system will open feedback for next round when practical scheduled with candidate.";
                                    show_stack('success',err_msg);
                                    currentIndex_valid = false;
                                }else if(response !== 'undefined' && response == "no_need"){
                                    var err_msg = "Practical task is not assign to this candidate.";
                                    show_stack('success',err_msg);
                                    currentIndex_valid = false;
                                }else if(response !== 'undefined' && response == "not-allow"){
                                    show_stack('error',"You have not permission to feedback on Technical round");
                                    setTimeout(function(){$('.alert.bg-danger').remove();},5000);
                                    currentIndex_valid = false;
                                }else{
                                    var err_msg = "Record saved successfully, but system is not allowing to go next round as candidate's current round is not clear";
                                    show_stack('success',err_msg);
                                    currentIndex_valid = false;
                                }
                                $("input[type=radio][name=cfbk_is_technical]").attr("disabled",true);
                                $("#cfbk_basic_skill").prop("disabled", true);
                                $("#cfbk_technical_skill").prop("disabled", true);
                                $("#cfbk_knowledge_deepness").prop("disabled", true);
                                $("#cfbk_overall_skill").prop("disabled", true);
                                $("#cfbk_representation_skill").prop("disabled", true);
                                $('input[type=radio][name=cfbk_is_technical]').css( 'cursor', 'not-allowed' );
                                $('.tech_radio').css( 'cursor', 'not-allowed' );
                                tinyMCE.get('cfbk_comment').setMode('readonly');
                                //tinyMCE.get('cfbk_comment').getBody().setAttribute('contenteditable', false);
                                $('#technical_comment_div').css( 'cursor', 'not-allowed' );
                            },
                            error: function(xhr){
                                currentIndex_valid = false;
                            },
                            complete: function(){
                            }
                        });
                    }
                  }//latest index check for not ajax call
                }         
                return currentIndex_valid;
          },
    
          onStepChanged: function (event, currentIndex, priorIndex) {
          },
    
          onFinishing: function (event, currentIndex) {
              currentIndex_valid = true;
              var form = $(this);
              form.validate().settings.ignore = ":disabled";
              var srno = $("#contents_table tbody tr").length;
              if(srno > 0){
                  currentIndex_valid = true;
                  getallFunction();
              }else{
                  currentIndex_valid = form.valid();
                  if(currentIndex_valid && srno > 0){
                      currentIndex_valid = true;
                      getallFunction();
                  }else{
                      $(".contents-form-error").empty().html("<p>Please add at least one content</p>");
                      currentIndex_valid =false;
                  }
              }
              return true;
          },
    
              onFinished: function (event, currentIndex) {
               //For HR wizard
                var form = $(this);
                form.validate().settings.ignore = ":disabled,:hidden";
                $(".error_can_step").empty();
                //For Practical wizard
                if(currentIndex == 1){
                    currentIndex_valid = form.valid();
                    if(currentIndex_valid){
    
                            var show_result_id = $("#store_result_id").val();
                            tinyMCE.triggerSave();
                            var cfbk_practical_comment =$('#cfbk_practical_comment').val();
                            var post_data = {
                                "show_result_id": show_result_id,
                                "cfbk_is_practical": $('#cfbk_is_practical:checked').val(),
                                "cfbk_is_practical_task": $('#cfbk_is_practical_task').val(),
                                "cfbk_practical_complete_status": $("#cfbk_practical_complete_status").val(),
                                "cfbk_practical_coding_std": $("#cfbk_practical_coding_std").val(),
                                "cfbk_practical_time_taken": $("#cfbk_practical_time_taken").val(),
                                "cfbk_practical_comment": $("#cfbk_practical_comment").val()
                            };                          
                        currentIndex_valid = false;
                        var post_link = "<?php echo $cnt["url"]; ?>" + "update_practical_step_details";
    
                        $.ajax({
                            url: post_link,
                            type: 'POST',
                            data: post_data,
                            async:false,
                            beforeSend: function(){
                                //console.log("beforeSend");
                            },
                            success: function(response) {
                                //console.log(response);
                                if(response !== 'undefined' && response == true){
                                    var succ_msg = "Record saved successfully";
                                    show_stack('success',succ_msg);
                                    currentIndex_valid = true;
                                }else if(response == "not-allow"){
                                    show_stack('error',"You have not permission to feedback on Practical round");
                                    setTimeout(function(){$('.alert.bg-danger').remove();},5000);
                                    currentIndex_valid = false;
                                }
                                $("#cfbk_is_practical_time").attr("disabled", "disabled");
                                $("#cfbk_is_practical_task").attr("disabled", "disabled");
                                $("#cfbk_practical_complete_status").prop("disabled", true);
                                $("#cfbk_practical_coding_std").prop("disabled", true);
                                $("#cfbk_practical_time_taken").prop("disabled", true);
                                $("input[type=radio][name=cfbk_is_practical]").attr("disabled",true);
                                $('input[type=radio][name=cfbk_is_practical]').css( 'cursor', 'not-allowed' );
                                $('.prac_radio').css( 'cursor', 'not-allowed' );
                                tinyMCE.get('cfbk_practical_comment').setMode('readonly');
                                //tinyMCE.get('cfbk_practical_comment').getBody().setAttribute('contenteditable', false);
                                $('#cfbk_practical_comment').css( 'cursor', 'not-allowed' );
                               var page_url = "<?php echo $cnt["url"]; ?>";
                               setTimeout(function(){
                                    window.location.href = page_url;
                                 }, 3000);
                            },
                            error: function(xhr){
                                currentIndex_valid = false;
                            },
                            complete: function(){
                                //console.log("comlete");
                            }
                        });
                    }
                   // }//for latest index check for non ajax call
                } 
          }
    
    
    
        });
    
        jQuery.validator.addMethod('checkPracticalDate', function (value, element, param) {
            var practical_timestamp_check = "<?php echo $update_data['cfbk_is_practical_time']; ?>";
            var db_date = new Date(practical_timestamp_check);
            var now = moment();
            var pra_date = moment(db_date);
            return (pra_date < now );
        }, 'Please enter feedback after practical time');
    
        jQuery.validator.addMethod('checkEditorTechContent', function (value, element, param) {
            tinyMCE.triggerSave();
            var cfbk_comment =$('#cfbk_comment').val();
            return (cfbk_comment.length > 0 );
        }, 'Please enter feedback comment');
    
        jQuery.validator.addMethod('checkEditorPracContent', function (value, element, param) {
            tinyMCE.triggerSave();
            var cfbk_prac_comment = $('#cfbk_practical_comment').val();
            return (cfbk_prac_comment.length > 0 );
        }, 'Please enter feedback comment');
    
       /* jQuery.validator.addMethod('checkPracticalComment', function (value, element, param) {
            tinyMCE.triggerSave();
            tinyMCE.get('cfbk_practical_comment').getBody().getContent() != 0;
        }, 'Please enter feedback after practical time');*/
    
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
                else if (element.parent().hasClass('ckeditor')) {
                    error.appendTo( element.parent() );
                }
                else if (element.parent().hasClass('technical_comment_div')) {
                    error.appendTo( element.parent() );
                }
                else {
                    error.insertAfter(element);
                }
            },
            rules: {
                cfbk_is_technical:{
                    required: true, 
                },
                cfbk_basic_skill:{
                    required: true,
                },
                cfbk_technical_skill:{
                    required:true,
                },
                cfbk_knowledge_deepness:{
                    required:true,
                },
                cfbk_overall_skill:{
                    required:true,
                },
                cfbk_representation_skill:{
                    required:true,
                },
                cfbk_comment:{
                    required:false,
                    checkEditorTechContent:true
                },
                /*cfbk_is_practical_time:{
                    required:true,
                },*/
                cfbk_is_practical_task:{
                    required:true,
                    checkPracticalDate: true
                },
                cfbk_is_practical:{
                    required:true,
                    checkPracticalDate: true
                },
                cfbk_practical_complete_status:{
                    required:true,
                    checkPracticalDate: true
                },
                cfbk_practical_coding_std:{
                    required:true,
                    checkPracticalDate: true
                },
                cfbk_practical_time_taken:{
                    required:true,
                    checkPracticalDate: true,
                },
                cfbk_practical_comment:{
                    required:false,
                    checkEditorPracContent:true,
                    checkPracticalDate: true
                    
                },
            },
            messages: {
                cfbk_is_technical:{
                    required: "Please select technical status",
                },
                cfbk_basic_skill: {
                    required: "Please select basic skill",
                },
                cfbk_technical_skill: {
                    required: "Please select technical skill",
                },
                cfbk_knowledge_deepness: {
                    required: "Please select knowledge deepness",
                },
                cfbk_overall_skill: {
                    required: "Please select overall skill",
                },
                cfbk_representation_skill: {
                    required: "Please select representation skill",
                },
                cfbk_comment: {
                    required: "Please enter comment",
                },
                /*cfbk_is_practical_time: {
                    required: "Please enter practical time",
                },*/
                cfbk_is_practical_task: {
                    required: "Please select practical task",
                },
                cfbk_is_practical: {
                    required: "Please select practical status",
                },
                cfbk_practical_complete_status: {
                    required: "Please select complete status",
                },
                cfbk_practical_coding_std: {
                    required: "Please select coding standard",
                },
                cfbk_practical_time_taken: {
                    required: "Please select time taken",
                },
                cfbk_practical_comment: {
                   // required: "Please enter comment",
                },
            },
        });
        $(".styled1").uniform({
            radioClass: 'choice'
       });
       $('.select2').select2({allowClear:true});
    
    });
    
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('input[name="cfbk_need_practical"]').click(function(){
            if($(this).prop("checked") == true){
                $(".pract_detail_display").slideDown();
            }else if($(this).prop("checked") == false){
                $(".pract_detail_display").slideUp();
            }          
        });
    
    var tech_status =  "<?php echo $update_data['cfbk_is_technical']; ?>";
    var prac_status = "<?php echo $update_data['cfbk_is_practical']; ?>";       
    
    var tech_read_only;
    var prac_read_only;
    if(tech_status == 2 || tech_status == 3 || tech_status == 5 ){
    tech_read_only = 1;
    }else{
    tech_read_only = 0;
    }
    
    if(prac_status == 2 || prac_status == 3 || prac_status == 5 ){
    prac_read_only = 1;
    }else{
    prac_read_only = 0;
    }
    
    /*Editor for Technical*/
        tinymce.init({
            selector: '.tinymce_basic_technical',
            height: 200,
            theme: 'modern',
            readonly : tech_read_only,
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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
    
    /*Editor for Practical*/
        tinymce.init({
            selector: '.tinymce_basic_practical',
            height: 200,
            theme: 'modern',
            readonly : prac_read_only,
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
    
        $("#cfbk_is_practical_time").datetimepicker({
            format:'DD-MM-YYYY HH:mm',
            stepping: 15,
        });
    
            //For date picker cfbk_practical_time_taken
        $("#cfbk_practical_time_taken").datetimepicker({
            format:'HH:mm',
            //stepping: 15,
        });
    });
    
    $(document).ready(function () {
        waitingDialog.show('Please Wait...');
        setTimeout(function(){
            waitingDialog.hide();
        }, 1500);
    });

//validation
$(document).on('change blur', '#cfbk_basic_skill', function(){
   var cfbk_basic_skill = $('#cfbk_basic_skill').val();
   if(cfbk_basic_skill) {
       $('#cfbk_basic_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_technical_skill', function(){
   var cfbk_technical_skill = $('#cfbk_technical_skill').val();
   if(cfbk_technical_skill) {
       $('#cfbk_technical_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_knowledge_deepness', function(){
   var cfbk_knowledge_deepness = $('#cfbk_knowledge_deepness').val();
   if(cfbk_knowledge_deepness) {
       $('#cfbk_knowledge_deepness-error').remove();
   }
});
$(document).on('change blur', '#cfbk_overall_skill', function(){
   var cfbk_overall_skill = $('#cfbk_overall_skill').val();
   if(cfbk_overall_skill) {
       $('#cfbk_overall_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_representation_skill', function(){
   var cfbk_representation_skill = $('#cfbk_representation_skill').val();
   if(cfbk_representation_skill) {
       $('#cfbk_representation_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_practical_complete_status', function(){
   var cfbk_practical_complete_status = $('#cfbk_practical_complete_status').val();
   if(cfbk_practical_complete_status) {
       $('#cfbk_practical_complete_status-error').remove();
   }
});
$(document).on('change blur', '#cfbk_practical_coding_std', function(){
   var cfbk_practical_coding_std = $('#cfbk_practical_coding_std').val();
   if(cfbk_practical_coding_std) {
       $('#cfbk_practical_coding_std-error').remove();
   }
});
$(document).on('change blur', '#cfbk_is_practical_task', function(){
   var cfbk_is_practical_task = $('#cfbk_is_practical_task').val();
   if(cfbk_is_practical_task) {
       $('#cfbk_is_practical_task-error').remove();
   }
});   
</script>