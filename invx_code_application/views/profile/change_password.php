<?php
$is_update = FALSE;
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">Change Password</span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_2">
        <div class="panel-heading"></div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_2_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">Old Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="opd" name="opd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter old password" />
                            <?php echo form_error('opd'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">New Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="npd" name="npd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter new password" />
                            <?php echo form_error('npd'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="">Confirm Password <span class="required">*</span>
                        </label>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <input type="password" id="cpd" name="cpd" required="required" class="form-control col-md-7 col-xs-12" data-parsley-required-message="Please enter confirm password" />
                            <?php echo form_error('cpd'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div>
                            <button type="submit" class="btn btn-success" name="change_password">Change Password</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#basic_detail_part_2_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_2 .alert-warning').toggleClass('hidden', ok);
    });
});
</script>