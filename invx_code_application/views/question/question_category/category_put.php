<?php

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$back = base_url() . "question/question_category/";
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'question/question_category/put/' . $output_data['selected_que_cat'][0]['cat_id']; ?>">

                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="category_name">Question Category <span
                                class="required">*</span>
                    </label>
                    <div class="col-md-6 col-md-9 col-sm-9 col-xs-12">
                        <?php
$field_value = NULL;
$temp_value = set_value('category_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
}
?>

                        <input type="hidden" name="catid" id="catid" value="<?php echo $output_data['selected_que_cat'][0]['cat_id']; ?>">
                        <input type="text" id="category_name" name="category_name"
                               class="form-control col-md-7 col-xs-12"
                               value="<?php echo $output_data['selected_que_cat'][0]['category_name']; ?>" required
                               onkeyup="return testcatname();" data-parsley-required-message="Please enter category name"/>
                                <?php echo form_error('category_name'); ?>
                               <?php //echo "<pre>"; print_r($output_data); ?>

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="cat_type">Aptitude Type<span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label class="switch">
                          <input type="checkbox" name="cat_type" id="cat_type" value="Aptitude" <?php if ($output_data['selected_que_cat'][0]['cat_type'] == 'Aptitude') {echo 'checked="checked"';}?> >
                          <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="cat_status">Status
                        <span class="required">*</span>
                    </label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label class="switch">
                          <input type="checkbox" name="cat_status" id="cat_status" <?php if ($output_data['selected_que_cat'][0]['is_active'] == '1') {echo 'checked="checked"';}?> value="active">
                          <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="static-footer-btn sticky">
                    <div class="">
                       <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn" onclick="return testcatname();">Save</button>
                         <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                    </div>
                </div>

                </form>
            </div>
        </div>
    </div>
</div>


<script src="<?php echo base_url() . "assets/js/"; ?>quiz.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>

