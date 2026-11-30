<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = $cnt_child["cnt_13_2"];
	$is_cnt_settings = TRUE;
}

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$input_data = unserialize($update_data["assk_value"]);
	$is_update = TRUE;
}
$is_admin = $this->auth->is_admin();

$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"][0] : NULL);
$attribute_list = ((isset($output_data["attribute_list"]) && !empty($output_data["attribute_list"])) ? $output_data["attribute_list"] : NULL);
?>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <?php echo "assets information"; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="page-title">
    <div class="title_left">
        <h3><?php echo (($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL); ?></h3>
    </div>
</div>
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_title">
                <h2><?php echo (($is_cnt_settings) ? ucwords($assets_list["asst_title"]) : NULL); ?></h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                <?php
if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
	$uri_segment_3 = $assets_list["asst_id"];
	?>
                    <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                        <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                        </button>
                        This form seems to be invalid
                    </div>
                    <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                        <div class="row">
                            <?php
foreach ($attribute_list as $attr_key => $attr_value) {

		if (intval($attr_value["aatb_type"]) == 1) {

			$field_value = NULL;
			$temp_value = set_value(strval($attr_value["aatb_id"]));
			if (isset($temp_value) && !empty($temp_value)) {
				$field_value = $temp_value;
			} else {
				if ($is_update) {
					foreach ($input_data as $post_key => $post_value) {
						if (intval($attr_value["aatb_id"]) === intval($post_value["field"])) {
							$field_value = strval($post_value["field_value"]);
						}
					}
				}
			}
			?>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="<?php echo strval($attr_value["aatb_id"]); ?>">
                                                <?php echo $attr_value["aatb_title"]; ?>
                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? '<span class="required">*</span>' : NULL); ?>
                                            </label>

                                            <input
                                                value="<?php echo $field_value; ?>"
                                                id="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                name="<?php echo strval($attr_value["aatb_id"]); ?>"
                                                type="text"
                                                <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? 'required="required"' : NULL); ?>
                                                class="form-control" />
                                                <?php echo form_error(strval($attr_value["aatb_id"])); ?>
                                        </div>
                                    </div>
                                    <?php
}
	}
	?>
                        </div>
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
                    <?php
} else {
	?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <strong>Not Found!</strong> No attributes found.
                    </div>
                    <?php
}
?>


            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1");?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<!-- for datatable code -->

<script type="text/javascript">

    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
    });
</script>
<!-- /for datatable code -->
