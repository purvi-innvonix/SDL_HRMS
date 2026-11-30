<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
	// echo '<pre>';
	// print_r($update_data);
	// var_dump($update_data);
	// foreach ($update_data as $key => $value) {
	// 	echo $value->company_name;
	// }
	// exit;
}

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = NULL;
	$is_cnt_settings = TRUE;
}
/*back*/
$link = base_url() . "administrative/preference/cron_setting";

// echo "<pre>";
// print_r($update_data);
// exit;
foreach ($update_data as $key => $preference) {
	?>
<style type="text/css">
    .static-footer-btn.sticky {
        width: calc(100% - 440px);
    }
    .control-label{
        text-align: right !important;
    }
    /* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($output_data["title"]) ? ucwords($output_data["title"]) : NULL; ?>
            </span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                 <form id="preference_organization_form" class="form-horizontal form-label-left form-validate" method="post" action="<?php echo base_url() . 'administrative/preference/cron_put'; ?>">


                <div class="form-group">
                    <label class="control-label col-lg-2 col-md-4 col-sm-12 col-xs-12" for="cron_code">Cron Code<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-7 col-sm-12 col-xs-12">
                       <?php
$field_value = NULL;
	$temp_value = set_value('cron_code');
	if (isset($temp_value) && !empty($temp_value)) {
		$field_value = $temp_value;
	} else {
		$field_value = ($is_update ? $preference->cron_code : NULL);
	}
	?>
                        <input type="text" name="cron_code" placeholder="Cron Code" id="cron_code" class="form-control" value = "<?php echo $field_value; ?>" required>
                        <?php echo form_error('cron_code'); ?>
                    </div>
                </div>


                <div class="ln_solid"></div>
                <div class="static-footer-btn sticky">
                    <div class="">
                       <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
                    </div>
                </div>


                 </form>
            </div>
        </div>
    </div>
</div>
<?php }?>

<script type="text/javascript">
    $(document).ready(function(){

        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.cron").addClass("active");

        $(function () {


    $(".form-validate").validate({
        ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);


        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
        },

        // Different components require proper error label placement
        errorPlacement: function (error, element) {

            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container')) {
                if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo(element.parent().parent().parent().parent());
                }
                else {
                    error.appendTo(element.parent().parent().parent());
                }
            }

            else {
                error.insertAfter(element);
            }
        },
        validClass: "validation-valid-label",
        success: function (label) {
            label.remove();
        },
        rules: {
            cron_code:{
                required: true,
            }
        },
        messages: {
            cron_code: {
                required: "Please enter a cron code"
            }
        },
        submitHandler: function (form) {
            $(form).find('button[type="submit"]').attr('disabled', 'disabled');
            form.submit();
        }
    });

});

    });
</script>