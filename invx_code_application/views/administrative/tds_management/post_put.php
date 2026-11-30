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
$back = base_url() . "administrative/tds/";
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();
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
$temp_value = set_value('tds_financial_year_start');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['tds_financial_year_start']) && !empty($update_data['tds_financial_year_start'])) {
			$tds_financial_year_start = new DateTime("1/1/" . $update_data['tds_financial_year_start']);
			$field_value = $tds_financial_year_start->format("Y");
		}
	}
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="tds_financial_year_start">Financial year start<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="tds_financial_year_start"  name="tds_financial_year_start"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" placeholder="Financial year start" data-parsley-required-message="Please select financial year start"/>
                            <?php echo form_error('tds_financial_year_start'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
$field_value = NULL;
$temp_value = set_value('tds_financial_year_end');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['tds_financial_year_end']) && !empty($update_data['tds_financial_year_end'])) {
			$tds_financial_year_end = new DateTime("1/1/" . $update_data['tds_financial_year_end']);
			$field_value = $tds_financial_year_end->format("Y");
		}
	}
}
?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="tds_financial_year_end">Financial year end<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="tds_financial_year_end"  name="tds_financial_year_end"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" placeholder="Financial year end" data-parsley-required-message="Please select financial year end"/>
                            <?php echo form_error('tds_financial_year_end'); ?>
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


<script type="text/javascript">


    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(".date_type").datetimepicker({
            format: 'YYYY',
            useCurrent:false,
        });
    });
</script>
