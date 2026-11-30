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
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$back = base_url() . "leave/holiday_management/";
$is_admin = $this->auth->is_admin();
?>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
    <div class="panel-heading">
    </div>

        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('hldm_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['hldm_date']) && !empty($update_data['hldm_date'])) {
			$hldm_date = new DateTime($update_data['hldm_date']);
			$field_value = $hldm_date->format("d-m-Y");
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="hldm_date">Holiday Date<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="hldm_date"  name="hldm_date"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" placeholder="Holiday Date"  data-parsley-required-message="Please enter holiday date"/>
                                    <?php echo form_error('hldm_date'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('hldm_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['hldm_title'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="hldm_title">Holiday Title<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="hldm_title"  name="hldm_title"  type="text" required="required"  data-parsley-required-message="Please enter holiday title" class="form-control col-md-7 col-xs-12" placeholder="Holiday Title"/>
                                    <?php echo form_error('hldm_title'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('hldm_message');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['hldm_message'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="hldm_message">Holiday Message
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <textarea id="hldm_message"  name="hldm_message" class="form-control tinymce_basic" placeholder="Holiday Message"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('hldm_message'); ?>
                                </div>
                            </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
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
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<!-- for datatable code -->

<script type="text/javascript">
                                        $(document).ready(function () {
                                            $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                                                var ok = $('.parsley-error').length === 0;
                                                $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                                            });
                                            $(".date_type").datetimepicker({
                                                format: 'DD-MM-YYYY',
                                            });

                                        });
</script>
<!-- /for datatable code -->
<script type="text/javascript">

    $(document).ready(function () {
        tinymce.init({
            selector: '.tinymce_basic',
            height: 200,
            theme: 'modern',
            // plugins: [
            //     'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            //     'searchreplace wordcount visualblocks visualchars code fullscreen',
            //     'insertdatetime media nonbreaking save table contextmenu directionality',
            //     'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            // ],
            toolbar1: 'bold italic underline| alignleft aligncenter alignright alignjustify | bullist numlist',
            // toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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
