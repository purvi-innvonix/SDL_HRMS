<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = $view_type = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["child"];
    $child = $cnt_child["cnt_13_2"];
    $is_cnt_settings = TRUE;


    $post_link = $cnt["url"] . "post/";
}
$is_admin = $this->auth->is_admin();

$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"] : NULL);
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
                <h2><?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></h2>                                                   
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="uacc_ext_dept_id">Select <?php echo $child["short_title"]; ?></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                        <?php
                        $app_settings_13_list = $this->config->item("app_settings_13");
                        ?>
                        <select class="form-control" data-placeholder="Select <?php echo $child["short_title"]; ?>"
                                name="asst_id" id="asst_id">
                            <option value='' selected='selected' disabled='disabled'>Select <?php echo $child["short_title"]; ?></option>
                            <?php
                            if (isset($assets_list) && !empty($assets_list) && count($assets_list) > 0) {
                                foreach ($assets_list as $key => $value) {
                                    $title = "";
                                    if (isset($app_settings_13_list) && !empty($app_settings_13_list) && count($app_settings_13_list) > 0) {
                                        foreach ($app_settings_13_list as $app_settings_13_listkey => $app_settings_13_list_value) {
                                            $title = ((isset($value["asst_module_type"]) && strval($value["asst_module_type"]) == strval($app_settings_13_list_value['key'])) ? ucfirst($app_settings_13_list_value['value']) : "");
                                        }
                                    }

                                    echo "<option " . "value='" . $value['asst_id'] . "'>" . $title . " - " . $value['asst_title'] . "</option>";
                                }
                            }
                            ?>
                        </select>

                    </div>
                </div>
            </div>
        </div>
    </div>     
</div>


<?php $this->load->view("templates/common_footer_1"); ?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<!-- for datatable code -->

<script type="text/javascript">

    $(document).ready(function () {
        $("#asst_id").change(function () {
            var select_value = $(this).val();
            var post_link = "<?php echo $post_link; ?>";
            if (select_value) {
                location.href = post_link + select_value;
            }
        });
    });
</script>
<!-- /for datatable code -->
