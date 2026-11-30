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
$back = base_url() . "administrative/letter_template/";
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('letr_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['letr_title'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="letr_title">Letter Title<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="letr_title"  name="letr_title"  type="text" required="required" data-parsley-required-message="Please enter letter title" class="form-control col-md-7 col-xs-12" />
                            <?php echo form_error('letr_title'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="letr_asst_id">Asset Type<span class="required">*</span></label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select" name="letr_asst_id" id="letr_asst_id" required="" data-parsley-required-message="Please select assets type" data-placeholder="Select assets type" data-parsley-errors-container="#user-error">
                                <?php
$designation_list = (isset($output_data["assets_list"]) ? $output_data["assets_list"] : NULL);

if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	$user_group = set_value('letr_asst_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['letr_asst_id'] : NULL);
	}
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select assets type</option>";
	foreach ($designation_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['asst_id'])) ? "selected='selected'" : "") . "value='" . $value['asst_id'] . "'>" . ucfirst($value['asst_title']) . "</option>";
	}
} else {
	echo "<option value='' >Select assets type</option>";
}
?>
                            </select>
                            <?php echo form_error('letr_asst_id'); ?>
                            <div id="user-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="assets_attb_list">Assets Attributes
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <textarea id="assets_attb_list"  name="assets_attb_list" class="form-control" rows="4" readonly="">
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('letr_message');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['letr_message'] : NULL);
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="letr_message">Letter Content
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <textarea id="letr_message"  name="letr_message" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('letr_message'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" >
                        </label>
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
function get_letr_asst_attribute(event) {
    var uacc_ext_designation = parseFloat($("#letr_asst_id").val());

    if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null) {
        var select_str = '';
        $.ajax({
            url: "<?php echo $cnt["url"]; ?>" + "get_letr_asst_attribute/" + uacc_ext_designation,
            data: $("#select_branch_form").serialize(),
            type: "GET",
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (typeof returnData !== "undefined" && returnData !== null) {
                    if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null) {
                        if (returnData.is_success === true) {
                            if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null && returnData.return_data.length > 0) {
                                var user_list = returnData.return_data;
                                user_list.forEach(function (item, index) {
                                    select_str += '{' + String(item["aatb_user_key"]) + '}  ';
                                });
                                // console.log(select_str);
                                $("#assets_attb_list").val(select_str);
                            }
                        } else {
                             show_stack('warning',returnData.msg_string);
                        }
                    } else {
                         show_stack('warning',returnData.msg_string);
                    }
                } else {
                     show_stack('warning',returnData.msg_string);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                 show_stack('warning',returnData.msg_string);
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    } else {
        show_stack('error','Designation not found');
    }
}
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
        content_css: [
            '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
        ]
    });
    $("#letr_asst_id").change(function (event) {
        get_letr_asst_attribute(event);
    });

<?php
if ($is_update) {
	?>
get_letr_asst_attribute();
    <?php
}
?>
});
</script>
<!-- /for datatable code -->
