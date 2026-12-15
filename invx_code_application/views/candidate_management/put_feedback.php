<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = $cnt_child["cnt_1_1"];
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

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php
echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
?>
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_title">
                <?php
if ($is_update) {
	echo "<h2>" . "Update " . $child["short_title"] . " information" . "</h2>";
} else {
	echo "<h2>" . "Add " . $child["short_title"] . " information" . "</h2>";
}
?>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Basic Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <dl class="dl-horizontal">
                                <dt>First Name</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_first_name'] : NULL); ?></dd>
                                <dt>Middle Name</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_middle_name'] : NULL); ?></dd>
                                <dt>Last Name</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_last_name'] : NULL); ?></dd>
                            </dl>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <dl class="dl-horizontal">
                                <dt>E-mail</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_email'] : NULL); ?></dd>
                                <dt>Contact Number</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_contact_no_1'] : NULL); ?></dd>
                                <dt>Alternate Number</dt>
                                <dd><?php echo ($is_update ? $update_data['cand_contact_no_2'] : NULL); ?></dd>
                            </dl>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h2>Apply Job Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <dl class="dl-horizontal">
                                        <dt>Apply For</dt>
                                        <dd><?php echo ($is_update ? $update_data['car_name'] : NULL); ?></dd>
                                        <dt>Level</dt>
                                        <?php
$designation_list = $this->config->item("app_settings_5");
$td_val = null;
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = ($is_update ? $update_data['cand_level'] : NULL);
	foreach ($designation_list as $key => $value) {
		if (isset($user_group) && intval($user_group) == intval($value['key'])) {
			$td_val = $value['value'];
		}
	}
}
?>
                                        <dd><?php echo $td_val; ?></dd>
                                        <dt>Expectation</dt>
                                        <dd><?php echo ($is_update ? formatCurrency($update_data['cand_expectation']) : NULL); ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h2>Past Job Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <dl class="dl-horizontal">
                                            <dt>Experience Year</dt>
                                            <?php
$designation_list = $this->config->item("app_settings_5");
$td_val = null;
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = ($is_update ? $update_data['cand_exp_year'] : NULL);
	foreach ($designation_list as $key => $value) {
		if (isset($user_group) && intval($user_group) == intval($value['key'])) {
			$td_val = $value['value'];
		}
	}
}
?>
                                            <dd><?php echo $td_val; ?></dd>
                                            <dt>Experience Month</dt>
                                            <?php
$designation_list = $this->config->item("app_settings_4");
$td_val = null;
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = ($is_update ? $update_data['cand_exp_month'] : NULL);
	foreach ($designation_list as $key => $value) {
		if (isset($user_group) && intval($user_group) == intval($value['key'])) {
			$td_val = $value['value'];
		}
	}
}
?>
                                            <dd><?php echo $td_val; ?></dd>
                                            <dt>CTC</dt>
                                            <dd><?php echo ($is_update ? formatCurrency($update_data['cand_ctc']) : NULL); ?></dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h2>Interview Information</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <dl class="dl-horizontal">
                                        <dt>Interview Time</dt>
                                        <?php
$value = NULL;
if ($is_update) {
	if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
		$cand_interview_date = new DateTime($update_data['cand_interview_date']);
		$value = $cand_interview_date->format("d/m/Y");
	}
}
?>
                                        <dd><?php echo $value; ?></dd>
                                        <dt>Interview Date</dt>
                                        <?php
$value = NULL;
if ($is_update) {
	if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
		$cand_interview_date = new DateTime($update_data['cand_interview_date']);
		$value = $cand_interview_date->format("g:i A");
	}
}
?>
                                        <dd><?php echo $value; ?></dd>
                                        <dt>Interview Comment</dt>
                                        <dd><?php echo ($is_update ? $update_data['cand_comment'] : NULL); ?></dd>
                                    </dl>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <dl class="dl-horizontal">
                                        <dt>Interview Taken By</dt>
                                        <?php
$designation_list = $interview_taken_user_list;
$td_val = null;
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = ($is_update ? $update_data['cand_taken_by'] : NULL);
	foreach ($designation_list as $key => $value) {
		if (isset($user_group) && intval($user_group) == intval($value['uacc_id'])) {
			$td_val = $value['first_name'] . " " . $value['last_name'] . (isset($value['dept_name']) ? " - " . $value['dept_name'] : NULL);
		}
	}
}
?>
                                        <dd><?php echo $td_val; ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
if ($is_update) {
	?>
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12" >
                                <div class="x_title">
                                    <h2><?php echo ucfirst($cnt["short_title"]) . " Feedback"; ?></h2>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12" >
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-xs-12" >
                                        <?php
/*
	 * To change this license header, choose License Headers in Project Properties.
	 * To change this template file, choose Tools | Templates
	 * and open the template in the editor.
	 */
	?>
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_basic_skill">Basic Skill</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter basic skill" id="cfbk_basic_skill" name="cfbk_basic_skill"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_technical_skill">Technical Skill</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter technical skill" id="cfbk_technical_skill" name="cfbk_technical_skill"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_knowledge_deepness">Knowledge Deepness
                                            </label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter knowledge deepness" id="cfbk_knowledge_deepness" name="cfbk_knowledge_deepness"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_representation_skill">Representation Skill</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter representation skill" id="cfbk_representation_skill" name="cfbk_representation_skill"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_overall_skill">Overall Skill</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter overall skill" id="cfbk_overall_skill" name="cfbk_overall_skill"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_relevent_work_exp">Relevant Work Exp.</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter relevant work exp." id="cfbk_relevent_work_exp" name="cfbk_relevent_work_exp"  type="text" class="form-control col-md-7 col-xs-12" />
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_communication_skill">Communication Skill</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <input value="<?php echo $field_value; ?>" required="" data-parsley-required-message="Please enter communication skill" id="cfbk_communication_skill" name="cfbk_communication_skill"  type="text" class="form-control col-md-7 col-xs-12" />
                                                <?php echo form_error('cfbk_communication_skill'); ?>
                                            </div>
                                        </div>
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_comment">Feedback Comment</label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <textarea id="cfbk_comment" name="cfbk_comment"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Comment"><?php echo $field_value; ?></textarea>
                                                <?php echo form_error('cfbk_comment'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-xs-12" >
                                        <div class="form-group">
                                            <?php
$field_value = NULL;
	$temp_value = set_value('cfbk_is_technical');
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = (($is_update) ? $update_data['cfbk_is_technical'] : NULL);
	}
	?>
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_technical">
                                                Technical round
                                            </label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <div class="checkbox">
                                                    <input
                                                        type="checkbox"
                                                        name="cfbk_is_technical"
                                                        id="cfbk_is_technical"
                                                        class="flat"
                                                        <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?>
                                                        value="1" />
                                                </div>
                                                <?php echo form_error('cfbk_is_technical'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <?php
$field_value = NULL;
	$temp_value = set_value('cfbk_is_practical');
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = (($is_update) ? $update_data['cfbk_is_practical'] : NULL);
	}
	?>
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical">
                                                Practical round
                                            </label>
                                            <div class="col-md-9 col-sm-9 col-xs-12">
                                                <div class="checkbox">
                                                    <input
                                                        type="checkbox"
                                                        name="cfbk_is_practical"
                                                        id="cfbk_is_practical"
                                                        class="flat"
                                                        <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?>
                                                        value="1" />
                                                </div>
                                                <?php echo form_error('cfbk_is_practical'); ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
}
?>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-5">
                                    <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                                    <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1");?>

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