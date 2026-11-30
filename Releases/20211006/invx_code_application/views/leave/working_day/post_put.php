<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $child = NULL;
    $holidays = array();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    	$cnt_settings = $output_data["cnt_settings"];
    	$cnt = $cnt_settings["cnt"];
    	$cnt_child = $cnt_settings["cnt_child"];
    	$cnt_key = $cnt_settings["cnt_key"];
    	$child = $cnt_settings["child"];
    	$is_cnt_settings = TRUE;
    
    	if (isset($output_data["holidays"]) && !empty($output_data["holidays"])) {
    		foreach ($output_data["holidays"] as $value) {
    			$hldm_date = new DateTime($value['hldm_date']);
    			$holidays[] = $hldm_date->format("m/d/Y");
    
    		}
    	}
    }
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    	$update_data = $output_data["update_data"];
    	$is_update = TRUE;
    }
    $back = base_url() . "leave/working_day";
    $is_admin = $this->auth->is_admin();
    ?>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" autocomplete="off">
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('wd_date');
                            if (isset($temp_value) && !empty($temp_value)) {
                            	$field_value = $temp_value;
                            } else {
                            	if ($is_update) {
                            		if (isset($update_data['wd_date']) && !empty($update_data['wd_date'])) {
                            			$wd_date = new DateTime($update_data['wd_date']);
                            			$field_value = $wd_date->format("d-m-Y");
                            		}
                            	}
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="wd_date">Working Date<span class="required">*</span>
                        </label>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="wd_date"  name="wd_date"  type="text" required="required" data-parsley-required-message="Please select working date" class="form-control col-md-7 col-xs-12 date_type" placeholder="DD-MM-YYYY"/>
                            <?php echo form_error('wd_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('is_same_last_saturday');
                            if (isset($temp_value) && !empty($temp_value)) {
                            	$field_value = $temp_value;
                            } else {
                            	if ($is_update) {
                            		if (isset($update_data['is_same_last_saturday']) && !empty($update_data['is_same_last_saturday'])) {
                            			$field_value = $update_data['is_same_last_saturday'];
                            		}
                            	}
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="is_same_last_saturday">Day Same as last Saturday</label>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <label class="switch">
                            <input type="checkbox" name="is_same_last_saturday" id="is_same_last_saturday" value="1" <?php echo $field_value; ?> <?=($field_value) ? 'checked' : ''?>>
                            <span class="slider round"></span>
                        </label>
                            <?php echo form_error('is_same_last_saturday'); ?>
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
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<!-- for datatable code -->
<script type="text/javascript">
    var holidays = JSON.parse('<?php echo json_encode($holidays); ?>');
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
        $(".date_type").datepicker({
            format: 'dd-mm-yyyy',
            //startDate: '+1d',
            autoclose: true,
            beforeShowDay: function (date) {
                var get_month = date.getMonth();
                var get_year = date.getFullYear();
                var saturday_count_month = count_month_saturdays(get_year, get_month);
    
                var day = date.getDay();
                var dates = ("0" + (date.getMonth() + 1)).slice(-2) +'/'+ ("0" + date.getDate()).slice(-2) +'/'+ date.getFullYear();
                if($.inArray( dates, holidays ) !== -1 ){
                    return false;
                }
                if(day == 0){
                    return true;
                }else if(day == 6){
                    if(Math.ceil(date.getDate() / 7) == 1 || Math.ceil(date.getDate() / 7) == 2 || Math.ceil(date.getDate() / 7) == 3){
                        return true;
                    }else if(Math.ceil(date.getDate() / 7) == 4 && saturday_count_month == 5 ){
                        return true;
                    }else{
                        return false;
                    }
                }
                return false;
            }
        });
    });
    
    /**This function use for count saturdays of passing month */
    function count_month_saturdays(year, month) {
    var day, counter, date;
    day = 1;
    counter = 0;
    date = new Date(year, month, day);
    while (date.getMonth() === month) {
        if (date.getDay() === 6) { // Sun=0, Mon=1, Tue=2, etc.
            counter += 1;
        }
        day += 1;
        date = new Date(year, month, day);
    }
    return counter;
    }
    /**End code*/    
</script>
<!-- /for datatable code -->