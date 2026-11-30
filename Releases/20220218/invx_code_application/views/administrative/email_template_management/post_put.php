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
$is_admin = $this->auth->is_admin();
$back = $cnt["url"];
$email_type_multiple = $cnt["url"]."emailType_multipleAllow/";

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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="emat_email_type">Email Type<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="emat_email_type" id="emat_email_type" required="" data-parsley-errors-container="#type-error" data-placeholder="Select email type" data-parsley-required-message="Please select email type">
                                <?php
//$designation_list = $this->config->item("app_settings_12");
$designation_list = $email_type_list;

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('emat_email_type');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['emat_email_type'] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select email type</option>";
	foreach ($designation_list as $key => $value) {
		//echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . ucfirst($value['value']) . "</option>";
        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['email_type_id'])) ? "selected='selected'" : "") . "value='" . $value['email_type_id'] . "'>" . ucfirst($value['email_type_title']) . "</option>";
	}
} else {
	echo "<option value='' >Select email type</option>";
}
?>
                            </select>
                            <?php echo form_error('emat_email_type'); ?>
                            <div id="type-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('emat_email_subject');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['emat_email_subject'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="emat_email_subject">Email Subject<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="emat_email_subject"  name="emat_email_subject"  type="text" required="required" data-parsley-required-message="Please enter email subject" class="form-control" placeholder="Email Subject"/>
                            <?php echo form_error('emat_email_subject'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('emat_email_message');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['emat_email_message'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="emat_email_message">Email Message<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <textarea id="emat_email_message"  name="emat_email_message" class="form-control tinymce_basic">
                                <?php echo $field_value; ?>
                            </textarea>
                            <?php echo form_error('emat_email_message'); ?>
                        </div>
                    </div>
                     <div class="form-group">
                     <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="emat_email_subject">
                        </label>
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
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<!-- for datatable code -->

<script type="text/javascript">

    $(document).ready(function () {
        tinymce.init({
            selector: '.tinymce_basic',
            height: 500,
            theme: 'modern',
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
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
    });

$("#emat_email_type").on("change", function () {
    var email_type_id = this.value;
        if (typeof email_type_id != "undefined" && email_type_id != null){
            var url = "<?php echo $email_type_multiple; ?>" + email_type_id;
            $.ajax({
                url: url,
                type: "GET",
                success: function (returnData) {
                    if (typeof returnData != "undefined"){
                        if (returnData.is_success){
                            $(".alert.bg-danger").remove();
                            $(".alert.bg-warning").remove();
                            show_stack('error',returnData.msg_string);
                        }
                    } 
                },
            });
        }
    });

</script>
<!-- /for datatable code -->
