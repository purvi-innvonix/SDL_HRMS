<?php

$cnt_settings = array();
$is_cnt_settings = FALSE;

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
//echo "<pre>"; print_r($output_data);
//$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {

	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

$interview_taken_user_list = array();
$apply_for_list = array();
if (isset($output_data["interview_taken_user_list"]) && !empty($output_data["interview_taken_user_list"])) {
	$interview_taken_user_list = $output_data["interview_taken_user_list"];
}
if (isset($output_data["apply_for_list"]) && !empty($output_data["apply_for_list"])) {
	$apply_for_list = $output_data["apply_for_list"];
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["short_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>

<!--Start Tab code for Technical and Practicle-->
<?php

if(isset($output_data['update_data']['cfbk_is_technical']) && !empty($output_data['update_data']['cfbk_is_technical'])  ){
    $technical_icon = $output_data['update_data']['cfbk_is_technical'];

        if ($technical_icon == 1) {
            $technical_icon_display = '<span class="color_gray list_result_btn"  data-popup="tooltip"><i class="icon-new large" aria-hidden="true"></i></a></span>';
        }

        if ($technical_icon == 3) {
            $technical_icon_display = '<span class="color_gray"  data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true" ></i></span>';
        }
        if ($technical_icon == 2) {
            $technical_icon_display = '<span class="text-danger-600"  data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i></a></span>';
        }
        if ($technical_icon == 5) {
            $technical_icon_display = '<span class="color_gray"  data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a></span>';
        }
}

if(isset($output_data['update_data']['cfbk_is_practical']) && !empty($output_data['update_data']['cfbk_is_practical'])  ){
    $practicle_icon = $output_data['update_data']['cfbk_is_practical'];

        if ($practicle_icon == 1) {
            $practicle_icon_display = '<span class="color_gray list_result_btn"  data-popup="tooltip"><i class="icon-new large" aria-hidden="true"></i></a></span>';
        }

        if ($practicle_icon == 3) {
            $practicle_icon_display = '<span class="color_gray"  data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true" ></i></span>';
        }
        if ($practicle_icon == 2) {
            $practicle_icon_display = '<span class="text-danger-600"  data-popup="tooltip"><i class="icon-cross2" aria-hidden="true"></i></a></span>';
        }
        if ($practicle_icon == 5) {
            $practicle_icon_display = '<span class="color_gray"  data-popup="tooltip"><i class="icon-pause" aria-hidden="true"></i></a></span>';
        }
}
?>
<?php /* ?>    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified" id="feedback_tabbing">
            <li class="active"><a href="#technical_tab2" data-toggle="tab"><i class="icon-cogs position-left"></i>Technical  <?php echo $technical_icon_display; ?></a></li>
            <li class=""><a href="#practicle_tab2" data-toggle="tab"><i class="icon-laptop position-left"></i>Practical <?php echo $practicle_icon_display; ?></a></li>
        </ul>
    </div><?php */ ?>
<!--End Tab code-->   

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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12" >
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12" >
                        <div class="row">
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
        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_basic_skill">Basic Skill *</label>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                <select class="form-control" data-placeholder="Basic Skill" name="cfbk_basic_skill" id="cfbk_basic_skill">
                    <?php
                    $cfbk_basic_skill = $this->config->item("app_settings_16");
                    if (isset($cfbk_basic_skill) && !empty($cfbk_basic_skill) && count($cfbk_basic_skill) > 0) {
                    	$user_group = set_value('cfbk_basic_skill');
                    	if (!isset($user_group) || empty($user_group)) {
                    		$user_group = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
                    	}
                    	echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Basic Skill</option>";
                    	foreach ($cfbk_basic_skill as $key => $value) {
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
                <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_technical_skill">Technical Skill *</label>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <select class="form-control" data-placeholder="Technical Skill" name="cfbk_technical_skill" id="cfbk_technical_skill">
                    <?php
                    $cfbk_technical_skill = $this->config->item("app_settings_16");
                    if (isset($cfbk_technical_skill) && !empty($cfbk_technical_skill) && count($cfbk_technical_skill) > 0) {
                    $user_group = set_value('cfbk_technical_skill');
                    if (!isset($user_group) || empty($user_group)) {
                    $user_group = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
                    }
                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Technical Skill</option>";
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
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_knowledge_deepness">Knowledge Deepness *
                    </label>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                            <select class="form-control" data-placeholder="Knowledge Deepness" name="cfbk_knowledge_deepness" id="cfbk_knowledge_deepness">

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
                                            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_representation_skill">Representation Skill *</label>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">

                                                <select class="form-control" data-placeholder="Representation Skill" name="cfbk_representation_skill" id="cfbk_representation_skill">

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
                                            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_overall_skill">Overall Skill *</label>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <select class="form-control" data-placeholder="Overall Skill" name="cfbk_overall_skill" id="cfbk_overall_skill">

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
$temp_value = set_value('cfbk_relevent_work_exp');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_relevent_work_exp'] : NULL);
}
?>
                                            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_relevent_work_exp">Relevant Work Exp. *</label>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <select class="form-control" data-placeholder="Relevant Work Exp." name="cfbk_relevent_work_exp" id="cfbk_relevent_work_exp">

                                             <?php
$cfbk_relevent_work_exp = $this->config->item("app_settings_16");
if (isset($cfbk_relevent_work_exp) && !empty($cfbk_relevent_work_exp) && count($cfbk_relevent_work_exp) > 0) {
	$user_group = set_value('cfbk_overall_skill');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cfbk_relevent_work_exp'] : NULL);
	}
	echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Work Exp.</option>";
	foreach ($cfbk_relevent_work_exp as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                            </select>
                                                <?php echo form_error('cfbk_relevent_work_exp'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <?php
$field_value = NULL;
$temp_value = set_value('cfbk_communication_skill');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['cfbk_communication_skill'] : NULL);
}
?>
                                            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="cfbk_communication_skill">Communication Skill *</label>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <select class="form-control" data-placeholder="Communication Skill" name="cfbk_communication_skill" id="cfbk_communication_skill">

                                             <?php
$cfbk_communication_skill = $this->config->item("app_settings_16");
if (isset($cfbk_communication_skill) && !empty($cfbk_communication_skill) && count($cfbk_communication_skill) > 0) {
	$user_group = set_value('cfbk_communication_skill');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['cfbk_communication_skill'] : NULL);
	}
	echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Communication Skill</option>";
	foreach ($cfbk_communication_skill as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
	}
}
?>
                                            </select>
                                                <?php echo form_error('cfbk_communication_skill'); ?>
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
                                        <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="cfbk_comment">Feedback Comment</label>
                                        <div class="col-md-10 col-sm-10 col-xs-10 col-lg-10 ">
                                            <textarea style="" id="cfbk_comment" name="cfbk_comment"  type="text" class="form-control" placeholder="Comment"><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cfbk_comment'); ?>
                                        </div>
                                    </div>
                                    </div>

                                </div>

<!--For Tabbing Display-->
<div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12" >
    <div class="form-group tab-content" id="technical_tab2">
<?php
$field_value = NULL;
$temp_value = set_value('cfbk_is_technical');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['cfbk_is_technical'] : NULL);
}
?>
        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12 margin-t-18" for="cfbk_is_technical">Technical Round</label>
            
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
        <div class="checkbox">
            <div class="checkbox">
            <label class="radio-inline">
                <input type="radio" class="" name="cfbk_is_technical" <?php if ($field_value == 3) {
	                       echo "checked='checked'";} ?> value="3"> Cleared
            </label>
            
            <label class="radio-inline">
            <input type="radio" class="" name="cfbk_is_technical" <?php if ($field_value == 2) {echo "checked='checked'";}?> value="2"> Not Cleared
            </label>
            
            <label class="radio-inline">
               <input type="radio" class="" name="cfbk_is_technical" <?php if ($field_value == 5) {echo "checked='checked'";} ?> value="5"> Hold
            </label>
                                            
            <label class="radio-inline" style="display: none;">
                <input type="radio" class="" name="cfbk_is_technical" <?php if ($field_value != 2 && $field_value != 3 && $field_value != 5) {	echo "checked='checked'"; }?> value="1"> Not Appeared
            </label>
    </div>
        <?php echo form_error('cfbk_is_technical'); ?>
            </div>
            <?php echo form_error('cfbk_is_technical'); ?>
        </div>
    </div>
                                      

<div class="form-group tab-content" id="practicle_tab2">
<?php
$field_value = NULL;
$temp_value = set_value('cfbk_is_practical');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['cfbk_is_practical'] : NULL);
}
?>
    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12 margin-t-8" for="cfbk_is_practical">
        Practical Round
    </label>
<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
<div class="checkbox">

<label class="radio-inline">
 <input type="radio" class="" name="cfbk_is_practical" <?php if ($field_value == 3) {echo "checked='checked'";}?> value="3"> Cleared
</label>

<label class="radio-inline">
 <input type="radio" class="" name="cfbk_is_practical" <?php if ($field_value == 2) {
echo "checked='checked'";
}
?> value="2"> Not Cleared
</label>

<label class="radio-inline">
<input type="radio" class="" name="cfbk_is_practical" <?php if ($field_value == 5) {
echo "checked='checked'";
}
?> value="5"> Hold
</label>

<label class="radio-inline" style="display: none;">
<input type="radio" class="" name="cfbk_is_practical" <?php if ($field_value != 2 && $field_value != 3 && $field_value != 5) {
echo "checked='checked'";
}
?> value="1"> Not Appeared
</label>
</div>
<?php echo form_error('cfbk_is_practical'); ?>
</div>
</div>

                            </div>
                        </div>
                    </div>
                </div>
                     <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                        <?php if(empty($output_data["can_is_emp"])){ ?>    
                            <button type="submit" class="btn btn-success" name="basic_detail" id="save_btn">Save</button>
                        <?php } ?>    
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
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
</script>

<!--script for Tabbing-->
<script type="text/javascript">
    $( document ).ready(function() {
    
        $('#feedback_tabbing li:first-child').addClass('active');
        $('.tab-content').hide();
        $('.tab-content:first').show();

        // Click function
          $('#feedback_tabbing li').click(function(){
          $('#feedback_tabbing li').removeClass('active');
          $(this).addClass('active');
          $('.tab-content').hide();
  
          var activeTab = $(this).find('a').attr('href');
          $(activeTab).fadeIn();
          return false;
        });
});
</script>