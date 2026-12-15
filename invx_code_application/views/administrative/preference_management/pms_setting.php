<?php
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $update_data_2 = $output_data["update_data_2"];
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
    /*back*/    
    $link = base_url() . "administrative/preference/pms_setting";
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
    .url-lbl , .total_working_days{
        display: flex;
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
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="preference_pms_setting" class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'administrative/preference/pms_setting_put'; ?>" enctype="multipart/form-data">
                    <div class="form-group" id="date-div">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-md-offset-4">
                                <input class="form-control date-month" id="cost_month" name="cost_month" placeholder="MM-YYYY" type="text">
                                <div class="form-control-feedback" style="right: 12px;">
                                    <i class="icon-calendar text-muted"></i>
                                </div>
                            </div>
                    </div>
                    <div class="form-group">
                            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12">Working Days: </label><label class="control-label total_working_days  col-lg-4 col-md-4 col-sm-4 col-xs-12" for="total_working_days"><b><span id="working-days-count"><?= $output_data['total_working_days']; ?></span></b></label>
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
                                    $field_value = ($is_update ? $update_data_2[0]['usd_exchange_rate'] : NULL);
                                }
                                ?>
                                 <label id="usd_exchange_rate" class="form-control">
                                    <?php echo number_format((float)$field_value, 2, '.', ''); ?>
                                </label>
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
                                    $field_value = ($is_update ? $update_data_2[0]['expense_per_head'] : NULL);
                                }
                                ?>
                                <input type="text" name="expense_per_head" placeholder="" id="expense_per_head" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter expenses">
                                <?php echo form_error('expense_per_head'); ?>
                            </div>
                            <!-- <label class="url-lbl d-flex control-label col-lg-4 col-md-4 col-sm-4">(US $ 100)</label> -->
                    </div>                    <div class="page-header page-header-default" style="margin-bottom: 22px;">
                        <div class="page-header-content">
                            <div class="page-title">
                            <h3><span class="text-semibold">
                            <?php echo ($output_data["title_2"]) ? ucwords($output_data["title_2"]) : NULL; ?>
                            </span></h3>
                                <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="max_deviation">Max-deviation Limit :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
                        	$temp_value = set_value('max_deviation');
                        	if (isset($temp_value) && !empty($temp_value)) {
                        		$field_value = $temp_value;
                        	} else {
                        		$field_value = ($is_update ? $update_data[0]['max_deviation'] : NULL);
                        	}
                        	?>
                        <input type="text" name="max_deviation" placeholder="Max-deviation Limit" id="max_deviation" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter max-deviation limit">
                        <?php echo form_error('max_deviation'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="logged_hrs_days">Logged hours editable(in days) :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
	                    $temp_value = set_value('logged_hrs_days');
	                    if (isset($temp_value) && !empty($temp_value)) {
	                    	$field_value = $temp_value;
	                    } else {
	                    	$field_value = ($is_update ? $update_data[0]['logged_hrs_days'] : NULL);
	                    }
	                    ?>
                        <input type="text" name="logged_hrs_days" placeholder="Logged hours editable days" id="logged_hrs_days" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter logged hours editable days">
                        <?php echo form_error('logged_hrs_days'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="deviation_0_to_5">Leave to deduct if deviation is 0 to 5%  :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
                    	$temp_value = set_value('deviation_0_to_5');
                    	if (isset($temp_value) && !empty($temp_value)) {
                    		$field_value = $temp_value;
                    	} else {
                    		$field_value = ($is_update ? $update_data[0]['deviation_0_to_5'] : NULL);
                    	}
                    	?>
                        <input type="text" name="deviation_0_to_5" placeholder="Enter number of leave days" id="deviation_0_to_5" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter number of leave days">
                        <?php echo form_error('deviation_0_to_5'); ?>
                </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="deviation_5_to_10">Leave to deduct if deviation is 5% to 10%  :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
                    	$temp_value = set_value('deviation_5_to_10');
                    	if (isset($temp_value) && !empty($temp_value)) {
                    		$field_value = $temp_value;
                    	} else {
                    		$field_value = ($is_update ? $update_data[0]['deviation_5_to_10'] : NULL);
                    	}
                    	?>
                        <input type="text" name="deviation_5_to_10" placeholder="Enter number of leave days" id="deviation_5_to_10" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter number of leave days">
                        <?php echo form_error('deviation_5_to_10'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="devation_more_then_10">Leave to deduct if deviation is more then 10%  :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
                    	$temp_value = set_value('devation_more_then_10');
                    	if (isset($temp_value) && !empty($temp_value)) {
                    		$field_value = $temp_value;
                    	} else {
                    		$field_value = ($is_update ? $update_data[0]['devation_more_then_10'] : NULL);
                    	}
                    	?>
                        <input type="text" name="devation_more_then_10" placeholder="Enter number of leave days" id="devation_more_then_10" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter number of leave days">
                        <?php echo form_error('devation_more_then_10'); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="allow_pms_leave_deduction">Allow SDL Salary Deduction  :<span class="required">*</span></label>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <?php
                        $field_value = NULL;
                    	$temp_value = set_value('allow_pms_leave_deduction');
                    	if (isset($temp_value) && !empty($temp_value)) {
                    		$field_value = $temp_value;
                    	} else {
                    		$field_value = ($is_update ? $update_data[0]['allow_pms_leave_deduction'] : NULL);
                    	}
                    	?>
                        <select id="allow_pms_leave_deduction" name="allow_pms_leave_deduction" class="form-control">
                            <option value="1" <?php echo ($field_value === '1' ? 'selected' : ''); ?>>Yes</option>
                            <option value="0" <?php echo ($field_value === '0' ? 'selected' : ''); ?>>No</option>
                        </select>
                        <?php echo form_error('allow_pms_leave_deduction'); ?>
                    </div>
                </div>
                <div class="page-header page-header-default" style="margin-bottom: 22px;">
                        <div class="page-header-content">
                            <div class="page-title">
                            <h3><span class="text-semibold">
                            <?php echo ($output_data["title_3"]) ? ucwords($output_data["title_3"]) : NULL; ?>
                            </span></h3>
                                <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                            </div>
                        </div>
                </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="allow_pms_leave_deduction">Green :<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('margin_up_to_thirty');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['margin_up_to_thirty'] : NULL);
                            }
                            ?>
                           <input name="margin_up_to_thirty" id="margin_up_to_thirty" placeholder="Enter  Upto 30% Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter Upto 30% Margin">
                            <?php echo form_error('margin_up_to_thirty'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="margin_up_to_twenty">Amber :<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('margin_up_to_twenty');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['margin_up_to_twenty'] : NULL);
                            }
                            ?>
                           <input name="margin_up_to_twenty" id="margin_up_to_twenty" placeholder="Enter  20% Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter 20% Margin">
                            <?php echo form_error('margin_up_to_twenty'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="margin_up_to_ten">Orange :<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('margin_up_to_ten');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['margin_up_to_ten'] : NULL);
                            }
                            ?>
                           <input name="margin_up_to_ten" id="margin_up_to_ten" placeholder="Enter  10% Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter 10% Margin">
                            <?php echo form_error('margin_up_to_ten'); ?>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="margin_over">Red :<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('margin_over');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data[0]['margin_over'] : NULL);
                            }
                            ?>
                           <input name="margin_over" id="margin_over" placeholder="Enter  Over run Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter Over run Margin">
                            <?php echo form_error('margin_over'); ?>
                        </div>
                    </div> -->
                    <div class="last-div" style="margin-bottom: 50px;"></div>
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
        $(".sidebar.sidebar-secondary.sidebar-default li.PMS_settings").addClass("active");

        $(".date-month").datetimepicker({
            format: 'DD MMMM YYYY',
            defaultDate: new Date(),
        });

        //On change date time, get response
        $('#cost_month').on('dp.change', function(e){
            $("#working-days-count").text("");
            $("#usd_exchange_rate").text("");
            $("#expense_per_head").val("");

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
                        console.log(returnData);
                        if (returnData.is_success) {
                            if(returnData.workingDays){
                                $("#working-days-count").text(returnData.workingDays);
                            }
                            if(returnData.response){
                                var responseData = returnData.response;
                                if(responseData && responseData.length > 0){
                                    var getData = responseData[0];
                                    var usd_exchange_rate = parseFloat(getData.usd_exchange_rate).toFixed(2);
                                    $("#usd_exchange_rate").text(getData.usd_exchange_rate);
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


    });
</script>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>