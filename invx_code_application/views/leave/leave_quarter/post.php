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
$back = base_url() . "leave/leave_quarter/";
$is_admin = $this->auth->is_admin();
$app_settings_8 = $this->config->item("app_settings_8");
$quarter_list = $output_data['quarter_list'];
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : ucwords($cnt["full_title"])); ?>
            </span></h3>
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
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                      <div class="form-group">
                            <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="req_year">Year
                                <span class="required">*</span>
                            </label>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <!-- <input value=""
                                       id="req_year" name="req_year"
                                       type="text" required="required" class="form-control"
                                /> -->
                                <select class="select2_group select form-control has-required" name="req_year" id="req_year" required="required" data-parsley-errors-container="#user-error"  data-parsley-required-message="Please select year" data-placeholder="Select Year">
                                <option value='' selected disabled >Select year</option>
                                <?php
if (isset($quarter_list) && !empty($quarter_list)) {
	foreach ($quarter_list as $val) {
		$selected = '';
		if (trim($_GET['quarter']) == $val) {
			$selected = "selected";
		}
		echo "<option " . $selected . " value=' " . $val . " '>" . ucwords($val) . "</option>";
	}
}?>
                            </select>
                                <?php echo form_error('req_year'); ?>
                                <div id="user-error"></div>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="static-footer-btn sticky">
                            <div class="">
                               <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
                                <a class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                            </div>
                        </div>

                </form>
            </div>
        </div>
    </div>
</div>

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
        // $("#req_year").datetimepicker({
        //     format: 'YYYY',
        // });

    });
</script>
<!-- /for datatable code -->
