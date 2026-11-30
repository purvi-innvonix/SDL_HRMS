<?php  
$emp_edit = FALSE;
$edit_type = $output_data["edit_type"];
if ($edit_type == 'emp_edit') {
    $emp_edit = TRUE;
}
$user_id = $output_data['profile_data']['user_accounts']['uacc_id'];
$cnt_settings = $output_data["cnt_settings"];
$cnt_url = $cnt_settings['cnt']['url'];
$resignation_form_url = $cnt_url."load_resign_form";
?>

<?php /* ?>
<!--Resignation popup Start-->
<div class="modal fade modal_resign" role="dialog" id="modal_resign">
    <div class="modal-dialog resign-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title modal-password-title text-bold">Resignation Request</h4>
            </div>
            <hr>
            <div class="modal-body resign-modal-body">
                <form id="resign_form_modal" method="post" class="form-horizontal resign_form">
                    <div class="form-group">
                        <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 text-bold">Date Of Resignation:<span class="require-sym">*</span> </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                            <input type="text" name="modal_resign_date" placeholder="DD-MM-YYYY" class="form-control" id="modal_resign_date" required="required">
                            <?php echo form_error('resign_date'); ?>
                        </div>    
                    </div>
                    <div class="form-group">
                        <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 text-bold">Reason For Leaving:<span class="require-sym">*</span> </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                            <select class="select2_group select form-control has-required" name="resign_reason" id="resign_reason" data-placeholder="Reason for leaving">
                                <option value=''>Reason for leaving</option>
                                <option value='1'>Better Opprtunity</option>
                            </select>
                            <?php echo form_error('resign_reason'); ?>
                        </div>    
                    </div>
                    <div class="form-group">
                        <label for="resign_comment" class="control-label text-bold">Comments:</label>
                        <textarea name="resign_comment" id="resign_comment" class="form-control ck-pass-edit" rows="10"></textarea>
                    </div>    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="resign_submit_button" name="resign_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i>Save</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
<!--Resignation Popup End-->
<?php  */ ?>
<script type="text/javascript">
var modal_resign_date = modal_leaving_reason = null;

$( document ).ready(function() {
    //resign datepicker
    $("#modal_resign_date").datetimepicker({
        format: 'DD/MM/YYYY',
    });  
});

$(document).ready(function() {
    /*jQuery.validator.addMethod('ckEditorResComment', function (value, element, param) {
        CKEDITOR.instances.resign_comment.updateElement();
        var resign_comment = $('#resign_comment').val();
        return (resign_comment.length > 0 );
    }, 'Please enter comment');*/

   /* $("#resign_form_modal").validate({
        ignore: 'input[type=hidden]:not(.hidden), .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
            if($(element).parents('div').hasClass('tab-pane')){
                var ids = $(element).parents('div.tab-pane').attr('id');
            }else{
                var ids = $(element).parents('div.tab-pane').attr('id');
            }
            
        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
        },

        // Different components require proper error label placement
        errorPlacement: function (error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container')) {
                if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo(element.parent().parent().parent().parent());
                }
                else {
                    error.appendTo(element.parent().parent().parent());
                }
            }
            // Unstyled checkboxes, radios
            else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
                error.appendTo(element.parent().parent().parent());
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo(element.parent());
            }
            else if (element.parents('div').hasClass('multi-select-full')) {
                error.appendTo(element.parent());
            }
            // Inline checkboxes, radios
            else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                error.appendTo(element.parent().parent());
            }
            // Input group, styled file input
            else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
                error.appendTo(element.parent().parent());
            }
            //ckeditor
            else if (element.attr("name") == "resign_comment"){
               error.insertAfter("#modal_resign #cke_resign_comment"); 
            }
            else {
                error.insertAfter(element);
            }
        },
        rules: {
            modal_resign_date: "required",
            resign_reason: "required",
            resign_comment:{
                required:false,
                ckEditorResComment:true,
            }
        },
        messages: {
            modal_resign_date: "Please enter resignation date",
            resign_reason: "Please select leaving reason",
        }
    })*/

    /*$('#resign_submit_button').click(function() {
        if(resign_valid()){
            $(".regisnation-form-contain").hide();
            $(".resign-form-div").show();
            var withdraw_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='withdraw_resig_btn'><b><i class='icon-plus3'></i></b> Withdraw Resignation</a>";
            $(".res-btn-contain").prepend(withdraw_button);
            var user_uacc_id = "<?php echo $user_id; ?>";
        }
    });*/

//function for check resignation validation
/*function resign_valid(){
    var resign_valid = true;

    CKEDITOR.instances.resign_comment.updateElement();
    var resign_comment = $('#resign_comment').val();
    
    if(!$('#resign_reason').val()) {
       $("#resign_reason-error").remove();
       $('.reg-leave-div .select2.select2-container--default').after(' <label id="resign_reason-error" class="validation-error-label">Please enter leaving reason</label>');
        resign_valid =  false;   
    }

    if(!resign_comment){
        $("#resign_comment-error").remove();
        $('#cke_resign_comment').after(' <label id="resign_comment-error" class="validation-error-label">Please enter comment</label>');
        resign_valid =  false;
    }

    return resign_valid;
} */   

    $('#modal_resign').on('hidden.bs.modal', function () {
        $('.validation-error-label').remove();
        $(this).find('form')[0].reset();
        $('#modal_resign #resign_reason').val('').trigger('change');
        CKEDITOR.instances.resign_comment.setData('');
    });
});

//save button hide and show, when resign tab open save hide else show
$('body').on('click', 'ul.emp-tab-list-side li', function() {
    var active_tab = $(this).attr("class");
    if(active_tab == "resign-tab-user" || active_tab ==  "resign-tab-user active"){
      $('.user-edit-div').hide();
    }else{
      $('.user-edit-div').show();
    }
});

//for user side view, when click on employment information tab remove apply resignation line with button
$('body').on('click', 'ul.emp-tab-list-side .employment-info-header1', function() {
    if(modal_resign_date){
        $('.self_res_p').empty();
        //$('.self_res_p').html("You are on <strong>Notice period</strong>");
    }
});

//for admin side view, when click on employment information tab remove apply resignation line with button
$('body').on('click', 'ul.emp-tab-list-side .employment-info-header', function(){
    if(modal_resign_date){
        $('.other_res_p').empty();
        //$('.other_res_p').html("You are on <strong>Notice period</strong>");
    }
});

//Step Wizards form
$(document).ready(function() {
    var currentIndex_valid = false;
    $(".resign-form-div").steps({
        headerTag: "h6",
        bodyTag: "fieldset",
        transitionEffect: "fade",
        //titleTemplate: '#title#',
        titleTemplate: '<span class="number">#index#</span> #title#',
        autoFocus: true,
        submitButtonClass: 'btn btn-primary',
        //enableAllSteps: is_update,
        startIndex: 0,
        //startIndex: page_load_page,
        labels: {
          next: "Save & Next",
        },
        onStepChanging: function(event, currentIndex, newIndex) {
            if(currentIndex == 0){
                currentIndex_valid = validFirstStep();
                return currentIndex_valid;
            }
          return currentIndex_valid;
        },
        onStepChanged: function(event, currentIndex, priorIndex) {
          return true;
        },
        onFinishing: function(event, currentIndex) {
          return true;
        },
        onFinished: function(event, currentIndex) {
          $('.emp-tab-list-side .general-header a').trigger('click');
          show_stack("success", "Resignation data successfully inserted");
          return true;
        }
    });

    //first step validation and call ajax for submit data
    function validFirstStep(){
        var response = true;
        $('.res-wi-err').remove();
        var notice_last_date = $('#notice_period_last_date').val();
            if(!notice_last_date){
                $('#notice_period_last_date').after('<div class="validation-error-label res-wi-err" id="notice_period_last_date-error">Please enter notice period last date</div>');
                response = false;
            }
        return response;    
    }

    /*//Remove error label
    $(document).on('change keyup blur', '#notice_period_last_date', function(){
        var notice_val = $('#notice_period_last_date').val();
        if(notice_val) {
            $('#notice_period_last_date-error').remove();
        }
    });

    $(document).on('change blur', '#resign_reason', function(){
        var resign_reason = $('#resign_reason').val();
        if(resign_reason) {
            $('#resign_reason-error').remove();
        }
    });

    CKEDITOR.instances.resign_comment.on('key', function () {
        CKEDITOR.instances.resign_comment.updateElement();
        var resign_comment = $('#resign_comment').val();
        if(resign_comment.length > 0 ){
            $('#resign_comment-error').remove();   
        }
    });*/    

});



$('body').on('click', '#apply_resig_btn', function(){
    $(".regisnation-form-contain").load("<?php echo $resignation_form_url; ?>");
    $(this).remove();
});
</script>