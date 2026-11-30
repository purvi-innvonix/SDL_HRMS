<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    $update_data = $output_data["update_data"];
    $pref_data = $output_data["pref_leave"];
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
$delete_link = $cnt["url"] . "delete/";
$add_ip_link = $cnt["url"] . "add_ip/";
/*back*/
$link = base_url() . "administrative/preference/";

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
        <div class="panel-heading panel-leave-heading">
        </div>
        <div class="panel">
            <div class="panel-body pannelbody">
                <form id="preference_leave_manage_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'administrative/preference/leave_put'; ?>">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 div-leave"> <!-- Start Dynamic field div -->
                        <div class="main-leave-div pannalclass">
                            <div class="leave-container">
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                        <label class="control-label"><b>Birthday Leave:</b><span class="require-sym">*</span></label> 
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                        <input type="text" value="<?php echo $pref_data['birthday_leave']; ?>" class="form-control" name="birthday_leave" id="birthday_leave" placeholder="Birthday Leave" onkeypress="return isNumberCheck(event,'birthday_leave')">
                                        <div id="bir-leave-err" class="leave-error"></div>
                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                        <label class="control-label"><b>Anniversary Leave:</b><span class="require-sym">*</span></label> 
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                        <input type="text" value="<?php echo $pref_data['anniversary_leave']; ?>" class="form-control" name="anniversary_leave" id="anniversary_leave" placeholder="Anniversary Leave" onkeypress="return isNumberCheck(event,'anniversary_leave')">
                                        <div id="ann-leave-err" class="leave-error"></div>
                                    </div>

                                </div>  
                            <?php
                                $monthArray= array("April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March");

                                if($is_update){
                                    $allCountVal = count($update_data);
                                }else{
                                    $arrayVal = array(0);
                                    $allCountVal = count($arrayVal);
                                }

                                for ($i=0; $i < $allCountVal; $i++) { ?>

                                <div class="row leave-contain" data-id="<?= $i; ?>"> <!-- Div row Start -->
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <?php if($i == 0){ ?>
                                        <label><b>Month</b></label> 
                                    <?php } ?>
                                        <label class="div-css"><b> <?= $monthArray[$i]; ?>: </b></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <?php if($i == 0){ ?>
                                        <label><b>Paid (1-15) :</b><span class="require-sym">*</span></label>
                                    <?php } ?>
                                        <input type="text" value="<?php echo $update_data[$i]['paid_leave_before']; ?>" id="paid_leave_before-<?= $i; ?>" data-id="<?= $i; ?>" name="paid_leave_before[]" class="form-control pl-before" onkeypress="return isNumberCheck(event,'paid_leave_before','<?= $i; ?>')" placeholder="Paid Leave" minlength="1" maxlength="4">
                                        <?php echo form_error('paid_leave_before['.$i.']'); ?>
                                        <div id="pl-before-err-<?= $i; ?>" class="leave-error"></div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <?php if($i == 0){ ?>
                                        <label><b>Paid (15-30/31) :</b><span class="require-sym">*</span></label>
                                    <?php } ?>
                                        <input type="text" value="<?php echo $update_data[$i]['paid_leave_after']; ?>" id="paid_leave_after-<?= $i; ?>" data-id="<?= $i; ?>" name="paid_leave_after[]" class="form-control pl-after" onkeypress="return isNumberCheck(event,'paid_leave_after','<?= $i; ?>')" placeholder="Paid Leave" minlength="1" maxlength="4">
                                        <?php echo form_error('paid_leave_after['.$i.']'); ?>
                                        <div id="pl-after-err-<?= $i; ?>" class="leave-error"></div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <?php if($i == 0){ ?>
                                        <label><b>Sick (1-15) :</b><span class="require-sym">*</span></label>
                                    <?php } ?>
                                        <input type="text" value="<?php echo $update_data[$i]['sick_leave_before']; ?>" id="sick_leave_before-<?= $i; ?>" data-id="<?= $i; ?>" name="sick_leave_before[]" class="form-control sk-before" onkeypress="return isNumberCheck(event,'sick_leave_before','<?= $i; ?>')" placeholder="Sick Leave" minlength="1" maxlength="4">
                                        <?php echo form_error('sick_leave_before['.$i.']'); ?>
                                        <div id="sk-before-err-<?= $i; ?>" class="leave-error"></div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                                    <?php if($i == 0){ ?>
                                        <label><b>Sick (15-30/31) :</b><span class="require-sym">*</span></label>
                                    <?php } ?>
                                        <input type="text" value="<?php echo $update_data[$i]['sick_leave_after']; ?>" id="sick_leave_after-<?= $i; ?>" data-id="<?= $i; ?>" name="sick_leave_after[]" class="form-control sk-after" onkeypress="return isNumberCheck(event,'sick_leave_after','<?= $i; ?>')" placeholder="Sick Leave" minlength="1" maxlength="4">
                                        <?php echo form_error('sick_leave_after['.$i.']'); ?>
                                        <div id="sk-after-err-<?= $i; ?>" class="leave-error"></div>
                                    </div>
                                </div>  <!-- Div row End -->
                        <?php  }?>
                            </div>
                        </div>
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


<script type="text/javascript">
    $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
    $(".sidebar.sidebar-secondary.sidebar-default li.leaves_manage").addClass("active");
//only numeric and decimal value allowed to enter
function isNumberCheck(evt ,para=null,rowId=null) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (event.which != 46 && (event.which < 47 || event.which > 59)) { //allow only numeric and decimal value condition
        if(para == "paid_leave_before"){    
            $('#pl-before-err-'+rowId).remove();
            $('#paid_leave_before-'+rowId).after('<div class="validation-error-label" id="pl-before-err-'+rowId+'">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#pl-before-err-"+rowId).html("");
            },4000);
            return false;
        }else if(para == "paid_leave_after"){
            $('#pl-after-err-'+rowId).remove();
            $('#paid_leave_after-'+rowId).after('<div class="validation-error-label" id="pl-after-err-'+rowId+'">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#pl-after-err-"+rowId).html("");
            },4000);
            return false;
        }else if(para == "sick_leave_before"){
            $('#sk-before-err-'+rowId).remove();
            $('#sick_leave_before-'+rowId).after('<div class="validation-error-label" id="sk-before-err-'+rowId+'">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#sk-before-err-"+rowId).html("");
            },4000);
            return false;
        }else if(para == "sick_leave_after"){
            $('#sk-after-err-'+rowId).remove();
            $('#sick_leave_after-'+rowId).after('<div class="validation-error-label" id="sk-after-err-'+rowId+'">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#sk-after-err-"+rowId).html("");
            },4000);
            return false;
        }else if(para == "birthday_leave"){
            $('#bir-leave-err').remove();
            $('#birthday_leave').after('<div class="validation-error-label" id="bir-leave-err">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#bir-leave-err").html("");
            },4000);
            return false;
        }else if(para == "anniversary_leave"){
            $('#ann-leave-err').remove();
            $('#anniversary_leave').after('<div class="validation-error-label" id="ann-leave-err">Only numeric value allowed</div>');
            setTimeout(function(e){
                $("#ann-leave-err").html("");
            },4000);
            return false;
        }
    }
    return true; 
} //END THIS FUNCTION


$('#submit_btn').on('click', function( e  ) { //on click save button to check validation

    var sprintErrorStatus = false;
    $(".pl-before").each(function(){
        var dataId = $(this).closest(".leave-contain").attr("data-id");
        var paidLeaveBefore = $(this).val();         
        if (!paidLeaveBefore) {
            sprintErrorStatus = true;
            $("#pl-before-err-"+dataId).html("Please enter paid leave");
        }
    });

    $(".pl-after").each(function(){
        var dataId = $(this).closest(".leave-contain").attr("data-id");
        var paidLeaveAfter = $(this).val();         
        if (!paidLeaveAfter) {
            sprintErrorStatus = true;
            $("#pl-after-err-"+dataId).html("Please enter paid leave");
        }
    });

    $(".sk-before").each(function(){
        var dataId = $(this).closest(".leave-contain").attr("data-id");
        var sickLeaveBefore = $(this).val();         
        if (!sickLeaveBefore) {
            sprintErrorStatus = true;
            $("#sk-before-err-"+dataId).html("Please enter sick leave");
        }
    });

    $(".sk-after").each(function(){
        var dataId = $(this).closest(".leave-contain").attr("data-id");
        var sickLeaveAfter = $(this).val();         
        if (!sickLeaveAfter) {
            sprintErrorStatus = true;
            $("#sk-after-err-"+dataId).html("Please enter sick leave");
        }
    });

    var birthday_leave = $('#birthday_leave').val();
    var anniversary_leave = $('#anniversary_leave').val();

    if(!birthday_leave){
        $("#bir-leave-err").html("Please enter birthday leave");
        sprintErrorStatus = true;
    }

    if(!anniversary_leave){
        $("#ann-leave-err").html("Please enter anniversary leave");
        sprintErrorStatus = true;
    }

    if(sprintErrorStatus){
        return false;
    } //end validation code.

});


$(document).on("keypress keyup keydown", ".pl-before", function () { // paid_leave_before remove error.
    var getDataIndex = $(this).closest(".leave-contain").attr("data-id");

    var paid_leave_before = $('#paid_leave_before-'+getDataIndex).val(); 

    if(paid_leave_before){
        $('#pl-before-err-'+getDataIndex).hide();
    }else{
        $('#pl-before-err-'+getDataIndex).show();
    } 
}); //End this code


$(document).on("keypress keyup keydown", ".pl-after", function () { // paid_leave_after remove error.
    var getDataIndex = $(this).closest(".leave-contain").attr("data-id");

    var paid_leave_after = $('#paid_leave_after-'+getDataIndex).val(); 

    if(paid_leave_after){
        $('#pl-after-err-'+getDataIndex).hide();
    }else{
        $('#pl-after-err-'+getDataIndex).show();
    } 
}); //End this code


$(document).on("keypress keyup keydown", ".sk-before", function () { // sick_leave_before remove error.
    var getDataIndex = $(this).closest(".leave-contain").attr("data-id");

    var sick_leave_before = $('#sick_leave_before-'+getDataIndex).val(); 

    if(sick_leave_before){
        $('#sk-before-err-'+getDataIndex).hide();
    }else{
        $('#sk-before-err-'+getDataIndex).show();
    } 
}); //End this code


$(document).on("keypress keyup keydown", ".sk-after", function () { // sick_leave_after remove error.
    var getDataIndex = $(this).closest(".leave-contain").attr("data-id");

    var sick_leave_after = $('#sick_leave_after-'+getDataIndex).val(); 

    if(sick_leave_after){
        $('#sk-after-err-'+getDataIndex).hide();
    }else{
        $('#sk-after-err-'+getDataIndex).show();
    } 
}); //End this code

</script>