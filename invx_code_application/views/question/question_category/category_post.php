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

$is_update = FALSE;
$uacc_ext_report_to_uacc_fk = NULL;
if (isset($output_data["profile_data"]) && !empty($output_data["profile_data"])) {
	$controller_data = $output_data["profile_data"];
	if (isset($controller_data["user_accounts"]) && !empty($controller_data["user_accounts"])) {
		$update_data = $controller_data["user_accounts"];
		$is_update = TRUE;
	} else {
		$this->auth->set_error_message("User Information has been not found");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url_cnt());
	}
}
$back = base_url() . "question/question_category/";
//echo "come";exit;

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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'question/question_category/post'; ?>">
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="qcat_name">Question Category <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-md-9 col-sm-9 col-xs-12">
                            <?php
$field_value = NULL;
$temp_value = set_value('qcat_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['uacc_email'] : NULL);
}
?>

                            <input type="text" id="qcat_name" required="required" data-parsley-required-message="Please enter category name" name="qcat_name"
                                   class="form-control" value="<?php echo $field_value; ?>" <?php echo ($is_update ? 'readonly=""' : NULL); ?> />
                            <?php echo form_error('qcat_name'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="cat_type">Aptitude Type<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label class="switch">
                              <input type="checkbox" name="cat_type" id="cat_type" value="Aptitude">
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
                              <input type="checkbox" name="cat_status" id="cat_status" checked="checked" value="active">
                              <span class="slider round"></span>
                            </label>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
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
<script type="text/javascript">

    $(document).ready(function () {
        var c = 0;

$( "#submit_btn" ).one( "click", function() {
  $(this).trigger('click');
});
        $('#submit_btn').click(function(){

            if($('.parsley-errors-list')){
                $('.parsley-errors-list').remove();
            }

            if (!$("input[name='cat_status']:checked").val())
            {
            $('#active_div').append('<ul class="parsley-errors-list filled" id="parsley-id-multiple-cat_status" style="float:left;width:100%;"><li class="parsley-required">This value is required.</li></ul>');
            }
        });





    });
</script>
<script type="text/javascript">

    $('#basic_detail_part_1_form').submit(function(e){
    // console.log("Submit");
     e.preventDefault();
    this.submit();
     $("#submit_btn").prop("disabled",true);

});

</script>