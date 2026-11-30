<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$get_amount_link = NULL;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/put/";
	$get_amount_link = $cnt["url"] . "getDeductedAmountByUser/";
}
$back = base_url() . "salary/deduction_credit/";
?>
<style type="text/css">
	.mt-0{
		margin-top: 0 !important;
	}
</style>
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
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
    <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="deduction_credit_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo $post_link; ?>">
                	<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                		<div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">User Account*
                                </label>
                                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                                     <select class="select ded_emp" name="ded_emp" id="ded_emp" required="" data-parsley-errors-container="#user-error" data-placeholder="Select User Account" data-parsley-required-message="Please select user account">
                                        <?php
$get_user_active_short_list = get_user_active_short_list();

if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
	$user_group = NULL;
	echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select user account</option>";
	foreach ($get_user_active_short_list as $key => $value) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
	}
} else {
	echo "<option value='' >Select user account</option>";
}
?>
                                    </select>
                                    <div id="user-error"></div>
                                     <?php echo form_error('ded_emp'); ?>
                                </div>
                     </div>
                     <div class="form-group">
                        <div class="ln_solid"></div>
                            <div class="">
                                <table class="table table-hover">
                                	<thead>
								      <tr>
								        <th>Year</th>
								        <th>Month</th>
								        <th>Amount</th>
								        <th width="10%"></th>
								      </tr>
								    </thead>
								    <tbody>
								      <tr>
								      <td colspan="3" style="text-align: center;">No any deduction amount found.</td><td></td></tr>
								    </tbody>
                                </table>
                            </div>
                            <?php //echo form_error('ded_month[]'); ?>
                     </div>
                     <input type="hidden" name="year" id="year" value="">
                     <input type="hidden" name="month" id="month" value="">
                     <input type="hidden" name="amount" id="amount" value="">

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail" >Pay</button>
                        </div>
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

         $('#deduction_credit_form').parsley().on('field:validated', function () {
                        var ok = $('.parsley-error').length === 0;
                        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                    });


    	$(document).on('click','input:checkbox',function(){
           if ($(this).is(':checked')){
            $(this).parent('span').addClass("checked");
           }
           else
           {
             $(this).parent('span').removeClass('checked');
           }
        });

        $('#deduction_credit_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(document).on("change", ".ded_emp", function () {
        	$("tbody").html("");
        	var ded_emp = $('.ded_emp option:selected').val();
        	  var url = "<?php echo $get_amount_link; ?>" + ded_emp;
                $.ajax({
                    url: url,
                    type: "GET",
                    data : {
                    	id : ded_emp
                    },
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {

                    	//console.log(returnData);

                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                            	var user_list = returnData.return_data;
                            	 $.each(user_list, function(key, value) {
                            	 	if(value.deduction_amount_status == 1){
                            	 		$('tbody').append('<tr><td>'+value.salm_year_id+'</td><td>'+value.salm_month_id+'</td><td>'+'&#8377; ' +value.salm_ded_deduction_policy_amount+'</td><td><label class="label label-success">PAID</label></td></tr>');
                            	 	}
                            	 	else{
                            	 		$('tbody').append('<tr><td>'+value.salm_year_id+'</td><td>'+value.salm_month_id+'</td><td>'+'&#8377; '+value.salm_ded_deduction_policy_amount+'</td><td><span class="radio-btn checkbox mt-0"><input type="checkbox" name="ded_month['+value.id+']" value="'+value.salm_ded_deduction_policy_amount+'" class="form-control answer_select"></span></td></tr>');
                            	 	}

									});

                                //display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                            	$('tbody').append('<tr> <td colspan="3" style="text-align: center;">No any deduction amount found.</td><td></td></tr>');
                                 show_stack('error','No data found');
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                             show_stack('error','Server encounter an error');
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                         show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
        });
    });
</script>
<!-- /for datatable code -->