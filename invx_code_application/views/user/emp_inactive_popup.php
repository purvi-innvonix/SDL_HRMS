<?php
$probation_from_training_key = $this->probation_from_training;
$confirmation_letter_key = $this->confirmation_letter_key;
$desingation_upgrade_letter_key = $this->desingation_upgrade_letter_key;
if($user_account_data){
    $uacc_ext_designation = $user_account_data['uacc_ext_designation'];
}
?>
<!--Employee Inactive Modal-->
<div class="modal fade" role="dialog" id="user_inactive_popup">
    <div class="modal-dialog">
        <div class="modal-content user_inactive_leave">
            <div class="modal-header">
                <button type="button" class="close text-bold close-inactive" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title text-bold">Reason for Inactive</h4></center>
            </div>
            <hr>
            <div class="modal-body inactive-emp-modalbody" style="padding-top: 0px;">
                <input type="hidden" class="err_conta" id="err_conta">
                <input type="hidden" class="str_leave_uid" id="str_leave_uid">
                    <div class="form-group" style="margin-bottom:0px;margin-bottom:0px;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-12 col-sm-12 col-xs-12 control-label">
                            <label class="radio-inline11 new_drop" style="padding-top: 0px;">
                                <input type="radio" name="emp_leave_check" id="emp_leave_check" class="styled1" value="1"> <span class="convText text-bold">Employee Leaving Permanently </span>
                            </label>
                       </div>    
                    </div>

                    <div class="form-group leaving_date_div" id="leaving_date_div" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="emp_leaving_date" placeholder="Employee Leaving Date" id="emp_leaving_date" value="" class="form-control" >
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom:0px;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-12 col-sm-12 col-xs-12 control-label">
                            <label class="radio-inline11 new_drop" style="padding-top: 0px;">
                                <input type="radio" name="emp_leave_check" id="emp_leave_check" class="styled1" value="2"> <span class="convText text-bold">Other </span>
                            </label>
                            <input type="hidden" class="err_conta" id="err_conta">
                            <?php echo form_error('emp_leave_check'); ?>
                       </div>    
                    </div>

                    <div class="form-group other_reason_div" id="other_reason_div" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="other_reason" placeholder="Reason" id="other_reason"  class="form-control" >
                        </div>
                    </div>
 
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn email_temp_close" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success Save emp_inactive_btn">Ok</button>
                    </div>
            </div>
        </div>
    </div>
</div>
<!--End Employee Inactive Modal code  --> 

<!--Employee Active Modal-->
<div class="modal fade" role="dialog" id="user_active_popup">
    <div class="modal-dialog">
        <div class="modal-content user_inactive_leave">
            <div class="modal-header">
                <button type="button" class="close text-bold close-inactive" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title text-bold">Activate User</h4></center>
            </div>
            <hr>
            <div class="modal-body inactive-emp-modalbody" id="active_emp_modalbody" style="padding-top: 0px;">
                <input type="hidden" class="err_conta" id="err_conta">
                <input type="hidden" class="str_leave_uid" id="str_leave_uid">
                    <div class="form-group" style="margin-bottom:0px;margin-bottom:0px;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-3 col-sm-12 col-xs-12 control-label">
                            <label class="control-label text-bold" style="padding-top: 0px;">HRM card id: <span class="require-label" style="color:red;">*</span></label>
                       </div>    
                    </div>
                    <div class="form-group leaving_date_div" id="leaving_date_div">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="emp_hrmcard_id" placeholder="HRM card id" id="emp_hrmcard_id" value="" class="form-control emp_hrmcard_id" >
                            <label class="hrm_error red_color"></label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success emp_active_btn">Ok</button>
                    </div>
            </div>
        </div>
    </div>
</div>
<!--End Employee Inactive Modal code  --> 

<!-- Probation training letter template selection modal -->
<div class="modal fade modal_password_cre" role="dialog" id="training_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold training-close-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='training-front-title'>Training Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <div class="form-group col-xs-12 col-md-12 training-letter-div" id="training-letter-div">
                    <label for="name" class="control-label text-bold"><span class='training-front-title'>Training Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="training_letter_temp" id="training_letter_temp" data-placeholder="">
                            <?php 
                              $get_training_temps = get_letter_templates($probation_from_training_key);
                                if (isset($get_training_temps) && !empty($get_training_temps) && count($get_training_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . "></option>";
                                  foreach ($get_training_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' ></option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="training_to_date_letter" class="form-control to_date_letter" value="<?= date('d-m-Y'); ?>" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn training-close-modal" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="training_letter_submit" name="training_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End  training letter Generation Modal  -->

<!-- Confirmation letter from Probation period template selection modal -->
<div class="modal fade modal_password_cre" role="dialog" id="confirm_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold confirm-close-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='confirmation-front-title'>Confirmation Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <div class="form-group col-xs-12 col-md-12 confirmation-letter-div" id="confirmation-letter-div">
                    <label for="name" class="control-label text-bold"><span class='confirmation-front-title'>Confirmation Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="confirmation_letter_temp" id="confirmation_letter_temp" data-placeholder="">
                            <?php 
                              $get_confirmation_temps = get_letter_templates($confirmation_letter_key);
                                if (isset($get_confirmation_temps) && !empty($get_confirmation_temps) && count($get_confirmation_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . "></option>";
                                  foreach ($get_confirmation_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' ></option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="confirmation_to_date_letter" class="form-control to_date_letter" value="<?= date('d-m-Y'); ?>" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn confirm-close-modal" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="confirm_letter_submit" name="confirm_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Confirmation letter from Probation period Modal-->

<!-- Confirmation letter from Probation period template selection modal -->
<div class="modal fade modal_password_cre" role="dialog" id="designation_upgrade_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold designation-upgrade-close-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='designation-upgrade-front-title'>Designation Upgrade Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <div class="form-group col-xs-12 col-md-12 designation-upgrade-letter-div" id="designation-upgrade-letter-div">
                    <label for="name" class="control-label text-bold"><span class='designation-upgrade-front-title'>Designation Upgrade Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="designation_upgrade_letter_temp" id="designation_upgrade_letter_temp" data-placeholder="">
                            <?php 
                              $get_desingation_upgrade_temps = get_letter_templates($desingation_upgrade_letter_key);
                                if (isset($get_desingation_upgrade_temps) && !empty($get_desingation_upgrade_temps) && count($get_desingation_upgrade_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . "></option>";
                                  foreach ($get_desingation_upgrade_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' ></option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="designation_to_date_letter" class="form-control to_date_letter" value="<?= date('d-m-Y'); ?>" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn designation-upgrade-close-modal" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="designation_upgrade_letter_submit" name="designation_upgrade_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Confirmation letter from Probation period Modal  -->

<!-- for activate user -->
<script type="text/javascript">
var is_submit_active_btn = false;
var current_designation = "<?php echo $uacc_ext_designation; ?>";

$(document).on('change keyup blur', '#emp_hrmcard_id', function(){
    var hrm_val = $('#emp_hrmcard_id').val();
    if(hrm_val) {
        $('#hrm_card_error').remove();
    }
});

$(".emp_active_btn").click(function () {
    //$(this).prop('disabled', true);
    var valid_res = true;
    var selected_id_active = $("#user_active_popup .str_leave_uid").val();
    if(selected_id_active){
        valid_res = checkActiveValidation();
        if(valid_res){
            var url = base_url + "user/put_active/";
            var hrm_card_id = $('#emp_hrmcard_id').val();
            var post_data = {
                "id": selected_id_active,
                "hrm_card_id": hrm_card_id,
            };
            //$("#user_active_popup").modal("hide");
            $.ajax({
                url: url,
                type: "POST",
                data: post_data,
                //async:false,
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                    $(".emp_active_btn").attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    if (returnData){
                        if (returnData.is_success){
                            $("#user_active_popup").modal("hide");
                            swal({
                                title: "Employee activated successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {
                                $("#user_active_"+selected_id_active).bootstrapSwitch("disabled",true);
                            });
                        } else {
                            $("#hrm_card_error").remove();
                            $(".validation-error-label").remove();
                            if(returnData.msg_string){
                                $('#emp_hrmcard_id').after(' <label id="hrm_card_error" class="validation-error-label">'+returnData.msg_string+'</label>');
                            }
                            return false;
                        }
                        $("#user_active_"+selected_id_active).bootstrapSwitch("disabled",true);
                    } else {
                        show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                    $(".emp_active_btn").removeAttr("disabled");
                }
            });    
        }
    }else{
        show_stack('error','Server encounter an error');
    }
});

//inactive employee status
$('#user_active_popup').on('hidden.bs.modal', function () {
    var selected_id_active = $("#user_active_popup .str_leave_uid").val();
    if (is_submit_active_btn == true){
        $("#user_active_"+selected_id_active).bootstrapSwitch('state', true);
        return false;
    }else{
        $("#user_active_"+selected_id_active).bootstrapSwitch('state', false);
        return false;
    }
});    


/**Employee active jquery validation */
function checkActiveValidation(){
    var currentIndex_valid = true;
    var hrm_card_val = $('#emp_hrmcard_id').val();

    if (!hrm_card_val){
        $("#hrm_card_error").remove();
        $(".validation-error-label").remove();
        $('#emp_hrmcard_id').after(' <label id="hrm_card_error" class="validation-error-label">Please enter HRM card id</label>');
        currentIndex_valid = false;
    }

    if (currentIndex_valid == true){
        is_submit_active_btn = true;
        $(".emp_active_btn").attr("disabled", true);
    }else{
        $(".emp_active_btn").attr("disabled", false);
    }
    return currentIndex_valid;
}

//Get HRM card details
function getHrmsCardDetail(uacc_id){
    if(uacc_id){
        var url = base_url + "user/get_hrm_card/";
        $.ajax({
            url: url,
            type: "POST",
            data: {'uacc_id' : uacc_id},
            cache: false,
            async: false,
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                $("#user_active_popup .emp_hrmcard_id").val(returnData.hrm_card_id);
                $("#hrm_card_error").remove();
                $(".validation-error-label").remove();
                if(returnData.msg_string){
                    $('#emp_hrmcard_id').after(' <label id="hrm_card_error" class="validation-error-label">'+returnData.msg_string+'</label>');
                }
                $("#user_active_popup").modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error', 'Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        }); 
    }else{
        show_stack('error', 'User id not found');
        return false;
    }
}

//on intern to probation user letter
async function confirmProbationStatus(){
    var response = false;
    var training_letter_key = "<?php echo $this->probation_from_training; ?>";
    swal({
        title: "Are you sure you want to change user status intern to on probation ?",
        type: "success",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        cancelButtonText: "Cancel",
        closeOnConfirm: false,
    },
    function(param){
        if(param == false){
            $("#uacc_ext_join_status").val("3").trigger('change');
            return false;
        }

        $(".sweet-alert").hide();
        $(".sweet-alert").remove();
        $(".sweet-overlay").css("display", "");
        $("#body").removeClass("stop-scrolling");
        waitingDialog.show('Please Wait...');

        var url = base_url + "user/count_user_letter_template/";
        var post_data = {
            "letter_type_key": training_letter_key,
        };
        $.ajax({
            url: url,
            type: "POST",
            data: post_data,
            cache: false,
            async: true,
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success) {
                    if(returnData.letter_template){
                        var letter_front_text = (returnData.letter_front_text) ? returnData.letter_front_text :"training letter";
                        $('#training_letter_template_modal #training_letter_temp').val(returnData.letter_template);
                        show_stack('success', 'By default '+letter_front_text+' templete selected for generate pdf');
                        setTimeout(function(){$('.alert.bg-success').remove();},5000);
                        response = true;
                    }else{
                        $("#training_letter_template_modal").modal({
                            backdrop: 'static',
                            keyboard: false,
                            show: true
                        });
                        $("#training_letter_template_modal .training-front-title").text(returnData.letter_front_text);
                        $("#training_letter_template_modal .select2-selection__placeholder").text("Select "+ returnData.letter_front_text+" Template");
                    }
                } else {
                    show_stack('error', returnData.msg_string);
                    $("#uacc_ext_join_status").val("3").trigger('change');
                    return false;
                }
                $(".sweet-alert").hide();
                $(".sweet-alert").remove();
                $(".sweet-overlay").css("display", "");
                $("#body").removeClass("stop-scrolling");
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error', 'Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        }); 
    });
    return response; 
}

//on training letter submit button click
$(document).on('click', '#training_letter_template_modal #training_letter_submit', function(){
    var error = false;
    var training_letter_temp_val = $("#training_letter_template_modal #training_letter_temp").val();
    var training_to_date_letter_val = $("#training_letter_template_modal .to_date_letter").val();
    if(!training_letter_temp_val){
        $("#training_letter_template_modal #training_letter_temp_error").remove();
        $('#training_letter_template_modal .training-letter-div .select2-container.select2-container--default').after('<div class="letter-error" id="training_letter_temp_error">Please select template</div>');
        error = true;
    }

    if(!training_to_date_letter_val){
        $("#training_letter_template_modal #training_to_date_letter_error").remove();
        $('#training_letter_template_modal .to_date_letter').after('<div class="letter-error" id="training_to_date_letter_error">Please select date</div>');
        error = true;
    }
    if(error){
        return false;
    }

    if(!error){
        $('#training_letter_template_modal').modal('hide');
        show_stack('success','User status changed to Intern to On probation and On Probation from Training letter template selected successfully');
        setTimeout(function(){$('.alert.bg-success').remove();},5000);
    }else{
        $("#uacc_ext_join_status").val("3").trigger('change');
    }
});

$(document).on('hidden.bs.modal', '#training_letter_template_modal', function (e) {
    $("#body").css("padding-right", "0px");
    $("#training_letter_template_modal .letter-error").remove();
});

//on close change status intern to probation
$(document).on('click', '.training-close-modal', function (e) {
    $("#uacc_ext_join_status").val("3").trigger('change');
});

$("#training_letter_template_modal #training_letter_temp").on("change", function (e) {
    var value = $(this).val();
    if(value){
        $("#training_letter_template_modal #training_letter_temp_error").remove();
    }                
});

$("#training_letter_template_modal .to_date_letter").on("click", function (e) {
    var value = $(this).val();
    if(value){
        $("#training_letter_template_modal #training_to_date_letter_error").remove();
    }                
});

//On confirmation letter code start

//on select confirmation user status
async function selectConfirmStatus(){
    var response = false;
    var confirmation_letter_key = "<?php echo $confirmation_letter_key; ?>";
    swal({
        title: "Are you sure you want to change user status On Probation to Confirm ?",
        type: "success",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        cancelButtonText: "Cancel",
        closeOnConfirm: false,
    },
    function(param){
        if(param == false){
            $("#uacc_ext_join_status").val("2").trigger('change');
            return false;
        }

        $(".sweet-alert").hide();
        $(".sweet-alert").remove();
        $(".sweet-overlay").css("display", "");
        $("#body").removeClass("stop-scrolling");
        waitingDialog.show('Please Wait...');

        var url = base_url + "user/count_user_letter_template/";
        var post_data = {
            "letter_type_key": confirmation_letter_key,
        };
        $.ajax({
            url: url,
            type: "POST",
            data: post_data,
            cache: false,
            async: true,
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success) {
                    if(returnData.letter_template){
                        var letter_front_text = (returnData.letter_front_text) ? returnData.letter_front_text :"confirmation letter";
                        $('#confirm_letter_template_modal #confirmation_letter_temp').val(returnData.letter_template);
                        show_stack('success', 'By default '+letter_front_text+' templete selected for generate pdf');
                        setTimeout(function(){$('.alert.bg-success').remove();},5000);
                        response = true;
                    }else{
                        $("#confirm_letter_template_modal").modal({
                            backdrop: 'static',
                            keyboard: false,
                            show: true
                        });
                        $("#confirm_letter_template_modal .confirmation-front-title").text(returnData.letter_front_text);
                        $("#confirm_letter_template_modal .select2-selection__placeholder").text("Select "+ returnData.letter_front_text+" Template");
                    }
                } else {
                    show_stack('error', returnData.msg_string);
                    $("#uacc_ext_join_status").val("3").trigger('change');
                    return false;
                }
                $(".sweet-alert").hide();
                $(".sweet-alert").remove();
                $(".sweet-overlay").css("display", "");
                $("#body").removeClass("stop-scrolling");
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error', 'Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        }); 
    });
    return response; 
}

//on confirmation letter submit button click
$(document).on('click', '#confirm_letter_template_modal #confirm_letter_submit', function(){
    var error = false;
    var confirmation_letter_temp_val = $("#confirm_letter_template_modal #confirmation_letter_temp").val();
    var confirmation_to_date_letter_val = $("#confirm_letter_template_modal .to_date_letter").val();
    if(!confirmation_letter_temp_val){
        $("#confirm_letter_template_modal #confirmation_letter_temp_error").remove();
        $('#confirm_letter_template_modal .confirmation-letter-div .select2-container.select2-container--default').after('<div class="letter-error" id="confirmation_letter_temp_error">Please select template</div>');
        error = true;
    }
    if(!confirmation_to_date_letter_val){
        $("#confirm_letter_template_modal #confirmation_to_date_letter_error").remove();
        $('#confirm_letter_template_modal .to_date_letter').after('<div class="letter-error" id="confirmation_to_date_letter_error">Please select date</div>');
        error = true;
    }

    if(error){
        return false;   
    }

    if(!error){
        $('#confirm_letter_template_modal').modal('hide');
        show_stack('success','User status changed to On Probation to Confirmation and Confirmation letter template selected successfully');
        setTimeout(function(){$('.alert.bg-success').remove();},5000);
    }else{
        $("#uacc_ext_join_status").val("2").trigger('change');
    }
});

//on close confirmation popup modal
$(document).on('click', '.confirm-close-modal', function (e) {
    $("#uacc_ext_join_status").attr("data-nopop",true);
    $("#uacc_ext_join_status").val("2").trigger('change');
});

//On close popup modal
$(document).on('hidden.bs.modal', '#confirm_letter_template_modal', function (e) {
    $("#body").css("padding-right", "0px");
    $("#confirm_letter_template_modal .letter-error").remove();
});

//on change confirmation templete remove error
$("#confirm_letter_template_modal #confirmation_letter_temp").on("change", function (e) {
    var value = $(this).val();
    if(value){
        $("#confirm_letter_template_modal #confirmation_letter_temp_error").remove();
    }                
});

$("#confirm_letter_template_modal .to_date_letter").on("click", function (e) {
    var value = $(this).val();
    if(value){
        $("#confirm_letter_template_modal #confirmation_to_date_letter_error").remove();
    }                
});

//On designation on change open popup modal
$(document).on('change','#uacc_ext_designation',function(){
    var uacc_ext_designation = $(this).val();
    designationUpgrade(uacc_ext_designation);
});

async function designationUpgrade(uacc_ext_designation){
    var response = false;
    var data_popup = false;
    var desingation_upgrade_letter_key = "<?php echo $this->desingation_upgrade_letter_key; ?>";
    data_popup = $('[name="uacc_ext_designation"]').attr('data-nopop');
    if(!data_popup){
        swal({
            title: "Are you sure you want to upgrade designation ?",
            type: "success",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
            cancelButtonText: "Cancel",
            closeOnConfirm: false,
        },
        function(param){
            if(param == false){
                $('[name="uacc_ext_designation"]').val(current_designation).trigger('change');
                return false;
            }

            $(".sweet-alert").hide();
            $(".sweet-alert").remove();
            $(".sweet-overlay").css("display", "");
            $("#body").removeClass("stop-scrolling");
            waitingDialog.show('Please Wait...');

            var url = base_url + "user/count_user_letter_template/";
            var post_data = {
                "letter_type_key": desingation_upgrade_letter_key,
            };
            $.ajax({
                url: url,
                type: "POST",
                data: post_data,
                cache: false,
                async: true,
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (returnData.is_success) {
                        //if(returnData.letter_template){
                            var letter_front_text = (returnData.letter_front_text) ? returnData.letter_front_text :"Designation Upgrade";
                            //$('#designation_upgrade_template_modal #designation_upgrade_letter_temp').val(returnData.letter_template);
                            //show_stack('success', 'By default '+letter_front_text+' templete selected for generate pdf');
                            //setTimeout(function(){$('.alert.bg-success').remove();},5000);
                            //response = true;
                        //}else{
                            $("#designation_upgrade_template_modal").modal({
                                backdrop: 'static',
                                keyboard: false,
                                show: true
                            });
                            $("#designation_upgrade_template_modal .designation-upgrade-front-title").text(returnData.letter_front_text);
                            $("#designation_upgrade_template_modal .select2-selection__placeholder").text("Select "+ returnData.letter_front_text+" Template");
                            $('#designation_upgrade_template_modal #designation_upgrade_letter_temp').val(returnData.letter_template).trigger('change');
                        //}
                    } else {
                        show_stack('error', returnData.msg_string);
                        $('[name="uacc_ext_designation"]').val(current_designation).trigger('change');
                        return false;
                    }
                    $(".sweet-alert").hide();
                    $(".sweet-alert").remove();
                    $(".sweet-overlay").css("display", "");
                    $("#body").removeClass("stop-scrolling");
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error', 'Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            }); 
        });
    }
    $('[name="uacc_ext_designation"]').removeAttr("data-nopop");
    return response;
}

//on training letter submit button click
$(document).on('click', '#designation_upgrade_template_modal #designation_upgrade_letter_submit', function(){
    var error = false;
    var training_letter_temp_val = $("#designation_upgrade_template_modal #designation_upgrade_letter_temp").val();
    var training_to_date_letter = $("#designation_upgrade_template_modal .to_date_letter").val();
    if(!training_letter_temp_val){
        $("#designation_upgrade_template_modal #designation_upgrade_letter_temp_error").remove();
        $('#designation_upgrade_template_modal .designation-upgrade-letter-div .select2-container.select2-container--default').after('<div class="letter-error" id="designation_upgrade_letter_temp_error">Please select template</div>');
        error = true;
    }
    if(!training_to_date_letter){
        $("#designation_upgrade_template_modal #designation_upgrade_training_to_date_letter_error").remove();
        $('#designation_upgrade_template_modal .to_date_letter').after('<div class="letter-error" id="designation_upgrade_training_to_date_letter_error">Please select date</div>');
        error = true;
    }

    if(error){
        return false;
    }

    if(!error){
        $('#designation_upgrade_template_modal').modal('hide');
        show_stack('success','User designation changed and designation upgrade letter selected successfully');
        setTimeout(function(){$('.alert.bg-success').remove();},5000);
    }else{
        $('[name="uacc_ext_designation"]').val(current_designation).trigger('change');
    }
});

//remove error on select Designation upgrade letter
$("#designation_upgrade_template_modal #designation_upgrade_letter_temp").on("change", function (e) {
    var value = $(this).val();
    if(value){
        $("#designation_upgrade_template_modal #designation_upgrade_letter_temp_error").remove();
    }                
});

$("#designation_upgrade_template_modal .to_date_letter").on("click", function (e) {
    var value = $(this).val();
    if(value){
        $("#designation_upgrade_template_modal #designation_upgrade_training_to_date_letter_error").remove();
    }                
});

//On close popup modal
$(document).on('hidden.bs.modal', '#designation_upgrade_template_modal', function (e) {
    $("#body").css("padding-right", "0px");
    $("#designation_upgrade_template_modal .letter-error").remove();
});

//on close designation upgrade popup modal
$(document).on('click', '.designation-upgrade-close-modal', function (e) {
    $('[name="uacc_ext_designation"]').attr("data-nopop",true);
    $('[name="uacc_ext_designation"]').val(current_designation).trigger('change');
});

//on designation history caret click
//script for get Reporting Employee list
$('#desig-his-a').on('click', function() {   
    var emp_id = $(this).attr('data-id');
    var get_class = $(this).attr('class');
    if (get_class) {
        $(".append-desig-history").hide();
        $(this).removeClass('shown');
    }else {// Open this row
        if (emp_id) {
            var url = "<?php echo base_url(); ?>" + "user/get_designation_history/";
            $.ajax({
                url: url,
                type: "POST",
                data: {uacc_id: emp_id},
                beforeSend: function () {
                   waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    var tr_str = " ";
                    $(".append-desig-history").empty();
                    if (returnData.is_success) {
                        if (returnData.response){
                            var inc = 1;
                            $.each(returnData.response, function (i,v) {
                                var desig_from_title = v.desig_from_title;
                                var desig_to_title =  v.desig_to_title;
                                var desig_date =  v.desig_date;
                                tr_str += '<tr><td class="text-center">'+inc+'</td><td class="text-center">'+ desig_from_title +'</td><td class="text-center">'+desig_to_title +'</td><td class="text-center">'+desig_date +'</td></tr>';
                                inc++;
                            });
                            
                        }else{
                            var tr_str = '<tr><td colspan="4" class="text-center">As of now no any designation history</td></tr>';
                        }    
                        var store_record = '<div class="panel-body desig-his-panel"><table class="table table-striped table-bordered dt-responsive report_tbl" cellspacing="0" width="100%"><thead><tr><th class="text-center">Sr No.</th><th class="text-center">Designation From</th><th class="text-center">Designation To</th><th class="text-center">Change Date</th></tr></thead><tbody>'+tr_str+'</tbody></table></div>';
                            $(".append-desig-history").append(store_record);
                            $(".append-desig-history").show();
                            $("#desig-his-a").addClass('shown');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        }
    }
});
</script>