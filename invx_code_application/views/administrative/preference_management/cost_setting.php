<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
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
$link = base_url() . "administrative/preference/";
?>
<style type="text/css">
    .static-footer-btn.sticky {
        width: calc(100% - 440px);
    }
    #date-div{
        margin-bottom: 60px;
    }
    .panel-heading{
        padding-top: 0px;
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
                <form id="cost-setting-frm" data-parsley-validate class="form-horizontal form-label-left" method="post">
                    <div class="form-group" id="date-div">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-md-offset-4">
                            <input class="form-control date-month" id="cost_month" name="cost_month" placeholder="MM-YYYY" type="text">
                            <div class="form-control-feedback" style="right: 12px;">
                                <i class="icon-calendar text-muted"></i>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12">Working Days: <b><span id="working-days-count"><?= $output_data['total_working_days']; ?></span></b></label>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="usd_exchange_rate">USD Exchange Rate<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('usd_exchange_rate');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['usd_exchange_rate'] : NULL);
                            }
                            ?>
                            <input type="text" name="usd_exchange_rate" placeholder="" id="usd_exchange_rate" class="form-control decimal" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter exchange rate">
                            <?php echo form_error('usd_exchange_rate'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="expense_per_head">Expenses (Per Head) in INR<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('expense_per_head');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['expense_per_head'] : NULL);
                            }
                            ?>
                            <input type="text" name="expense_per_head" placeholder="" id="expense_per_head" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter expenses">
                            <?php echo form_error('expense_per_head'); ?>
                        </div>
                        <label class="url-lbl control-label col-lg-4 col-md-4 col-sm-4">(US $ 100)</label>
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

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        var link = "<?php echo $cnt['url']; ?>";
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.cost-setting").addClass("active");

        $(".date-month").datetimepicker({
            format: 'MMMM YYYY',
            defaultDate: new Date(),
        });

        //On change date time, get response
        $('#cost_month').on('dp.change', function(e){
            $("#working-days-count").text("");
            $("#usd_exchange_rate").val("");
            $("#expense_per_head").val("");
            $("#cost-setting-frm").parsley().reset();
            var url = link+"get_cost_setting/";
            var date = $(this).val();
            var pass_data = {"date": date};         
            if(date){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: pass_data,
                    dataType: "json",
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...')
                    },
                    success: function(returnData) {
                        if (returnData.is_success) {
                            if(returnData.workingDays){
                                $("#working-days-count").text(returnData.workingDays);
                            }
                            if(returnData.response){
                                var responseData = returnData.response;
                                if(responseData && responseData.length > 0){
                                    var getData = responseData[0];
                                    $("#usd_exchange_rate").val(getData.usd_exchange_rate);
                                    $("#expense_per_head").val(getData.expense_per_head);
                                } 
                            }
                        }else{
                            show_stack('error',returnData.msg_string);
                            setTimeout(function() {
                                $('.alert.bg-danger').fadeOut();
                            }, 4000);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }else{
                show_stack('error',"Please select date");
            }
        });

        /**Commend added divide by 100 */
        // $("#usd_exchange_rate").on('change', function(e){    
        //     var multiVal = ( parseFloat($(this).val()) * parseFloat(100));
        //     $("#expense_per_head").val(multiVal);
        // });

        //Prevent to add other value, only price format allow to add
        $('#usd_exchange_rate').bind('paste', function () {
            var self = this;
            setTimeout(function () {
                if (!/^\d*(\.\d{1,2})+$/.test($(self).val())) $(self).val('');
            }, 0);
        });
        $('.decimal').keypress(function (e) {
            var character = String.fromCharCode(e.keyCode)
            var newValue = this.value + character;
            if (isNaN(newValue) || parseFloat(newValue) * 100 % 1 > 0) {
                e.preventDefault();
                show_stack('error',"Only numeric value allow to add with maximum two decimal digits");
                setTimeout(function() {
                    $('.alert.bg-danger').fadeOut();
                }, 3000);
                return false;
            }
        });

        //On submit form save record
        $("#cost-setting-frm").on('submit', function(e){
            e.preventDefault();
            var form = $(this);
            form.parsley().validate();
            if (form.parsley().isValid()){
                var url = link+"cost_setting_put/";
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: form.serialize(),
                    dataType: "json",
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...')
                    },
                    success: function(returnData) {
                        // console.log("returnData ", returnData);
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function() {
                                $('.alert.bg-success').fadeOut();
                            }, 4000);
                        }else{
                            show_stack('error',returnData.msg_string);
                            setTimeout(function() {
                                $('.alert.bg-danger').fadeOut();
                            }, 4000);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

    });
</script>