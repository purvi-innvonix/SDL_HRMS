<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
	// echo '<pre>';
	// print_r($update_data);exit;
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
$delete_link = $cnt["url"] . "delete/";
$add_ip_link = $cnt["url"] . "add_ip/";
/*back*/
$link = base_url() . "administrative/preference/";

// echo "<pre>";
// print_r($output_data);
?>
<style type="text/css">
    .static-footer-btn.sticky {
        width: calc(100% - 440px);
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
                 <form id="preference_smtp_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'administrative/preference/smtp_put'; ?>">


                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_from_name">From Name<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_from_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_from_name'] : NULL);
}
?>
                        <input type="text" name="SMTP_from_name" placeholder="Ex: Innvonix Technologies" id="SMTP_from_name" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter from name">
                        <?php echo form_error('SMTP_from_name'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_username">Email<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_username'] : NULL);
}
?>
                        <input type="text" name="SMTP_username" placeholder="Email" id="SMTP_username" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter email">
                        <?php echo form_error('SMTP_username'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_password">Password<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_password'] : NULL);
}
?>
                        <input type="password" name="SMTP_password" placeholder="Password" id="SMTP_password" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter password">
                        <?php echo form_error('SMTP_password'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_host">Server<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_host');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_host'] : NULL);
}
?>
                        <input type="text" name="SMTP_host" placeholder="Ex: smtp.gmail.com" id="SMTP_host" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter server">
                        <?php echo form_error('SMTP_host'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_Port">Port<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_Port');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_Port'] : NULL);
}
?>
                        <input type="number" name="SMTP_Port" placeholder="Ex: 587" id="SMTP_Port" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter port">
                        <?php echo form_error('SMTP_Port'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="smtp_reply_mail">Reply Mail<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('smtp_reply_mail');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['smtp_reply_mail'] : NULL);
}
?>
                        <input type="text" name="smtp_reply_mail" placeholder="Ex: support@nims.com" id="smtp_reply_mail" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter reply mail">
                        <?php echo form_error('smtp_reply_mail'); ?>
                    </div>
                </div>



                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="SMTP_Security">Security<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                       <?php
$field_value = NULL;
$temp_value = set_value('SMTP_Security');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['preferences'][0]['SMTP_Security'] : NULL);
}
?>
                        <select name="SMTP_Security" data-placeholder="Ex: tls, ssl" id="SMTP_Security" class="select" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter security">
                            <option value="tls" <?php echo ($field_value == 'tls') ? 'selected' : ''; ?>>TLS</option>
                            <option value="ssl" <?php echo ($field_value == 'ssl') ? 'selected' : ''; ?>>SSL</option>
                        </select>
                        <?php echo form_error('SMTP_Security'); ?>
                    </div>
                </div>

                <input type="hidden" name="pref_type" value="smtp">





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

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){

        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.smtp").addClass("active");
    });
</script>