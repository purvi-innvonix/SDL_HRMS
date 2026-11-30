<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

$is_update = FALSE;
$update_data = array();
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
/*back*/
$link = base_url() . "opening/";
?>
<style>
    .mce-stack-layout-item{
        border-width: 1px 1px 0px !important;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
           <?php
if ($is_update) {
	echo "<h3>" . "Update " . $cnt["short_title"] . " information" . "</h3>";
} else {
	echo "<h3>" . "Add " . $cnt["short_title"] . " information" . "</h3>";
}
?>

</span></h3>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_title">Opening Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="text" placeholder="Opening title"  id="upriv_title" name="car_name" required="required" data-parsley-required-message="Please enter opening name" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('car_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['car_name'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"
                                   />
                                   <?php echo form_error('car_name'); ?>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="no_of_opening">No. Of Opening<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="text" placeholder="No. Of Opening"  id="no_of_opening" name="no_of_opening" required="required" data-parsley-required-message="Please enter no of opening" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('no_of_opening');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['no_of_opening'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"
                                   />
                                   <?php echo form_error('no_of_opening'); ?>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_desc">Opening Description<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <?php
$field_value = NULL;
$temp_value = set_value('car_desc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['car_desc'] : NULL);
}
?>
                            <textarea rows="5" placeholder="Opening Description" id="upriv_desc" name="car_desc" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('car_desc'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('car_is_open');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['car_is_open'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="car_is_open">
                            Status
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label class="switch">
                              <input type="checkbox" name="car_is_open" id="car_is_open" <?php echo ((isset($field_value) && boolval($field_value)) ? "checked='checked'" : NULL); ?> value="1">
                              <span class="slider round"></span>
                            </label>

                            <?php echo form_error('car_is_open'); ?>
                        </div>
                    </div>


                <div class="ln_solid"></div>
                <div class="static-footer-btn sticky">
                    <div class="">
                       <button type="submit" class="btn btn-success" name="<?php echo (($is_update) ? "put_career" : "post_career"); ?>">Save</button>
                        <a class="btn btn-danger" href='<?php echo $link; ?>'>Cancel</a>
                    </div>
                </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
            });
        });

        tinymce.init({
            selector: '.tinymce_basic',
            height: 300,
            theme: 'modern',
            plugins: [
            'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen',
            'insertdatetime media nonbreaking save table contextmenu directionality',
            'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist',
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
</script>