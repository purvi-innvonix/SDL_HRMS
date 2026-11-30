<?php
$incident_base_url = base_url()."projects/incidents/";
$load_incidents_page = $incident_base_url."load_incidents/";
$post_incident = $incident_base_url."post_incident/";
$put_incident = $incident_base_url. "put_incident/";
$delete_incident = $incident_base_url . "delete_incident/";
$get_incident_data = $incident_base_url."get_incident_data/";
$post_stack_holder = $incident_base_url."post_stack_holder/";
$put_stack_holder = $incident_base_url. "put_stack_holder/";
$delete_stack_holder = $incident_base_url . "delete_stack_holder/";
$get_stack_holders = $incident_base_url . "get_stack_holders/";
$get_stack = $incident_base_url. "get_stack/";
$user_list = get_user_active_short_list();
$grade_points = $this->config->item('grade');
$grade_points = $grade_points['points'];
?>

<!-- Delete Incident modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="incident_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">

                </div>
                <p>Are you sure you want to remove Incident ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div><!--End Change request Modal-->

<!--incident popup modal-->
<div class="modal fade modal_password_cre cr_create_modal" role="dialog" id="incident_create_modal">
    <div class="modal-dialog cr-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-incident-title text-bold">Add Incident Details</h4></center>
            </div>
            <hr>
            <div class="modal-body cr-modal-body">
                <form id="incident-popup-form" method="post" class="form-horizontal incident-popup-form" enctype="multipart/form-data" autocomplete="off" action="">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="title" class="control-label text-bold">Title<span class="require-sym">*</span> </label>
                        <input type="text" name="title" class="form-control" id="title" placeholder="Title">
                        <?php echo form_error('title'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="approved_date" class="control-label text-bold">Incident Date<span class="require-sym">*</span> </label>
                        <input type="text" name="incident_date" class="form-control date_type" id="incident_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('incident_date'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="comments" class="control-label text-bold">Comments/Summary<span class="require-sym">*</span> </label>
                         <textarea rows="5" name="comments" id="comments" type="text" id="comments" class="form-control comments ck-textarea"><?php echo $field_value; ?></textarea>
                        <?php echo form_error('comments'); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success success-btn-click" id="incident_submit" name="incident_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="incident-save-loader"></i>Save</button>
                        <button type="submit" id="incident-draft-btn" class="btn btn-success success-btn-click" name="draft_basic_detail"><i style="display:none;" class="icon-spinner4 spinner position-left" id="incident-draft-loader"></i>Save as Draft</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create incident popup modal-->


<!--incident popup modal-->
<div class="modal fade modal_password_cre cr_create_modal" role="dialog" id="stack_holder_create_modal">
    <div class="modal-dialog cr-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-stack-title text-bold">Add Stack Holder Details</h4></center>
            </div>
            <hr>
            <div class="modal-body cr-modal-body">
                <form id="stack-popup-form" method="post" class="form-horizontal stack-popup-form" enctype="multipart/form-data" autocomplete="off" action="">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="title" class="control-label text-bold">User Account<span class="require-sym">*</span> </label>
                        <select class="select2_group select form-control has-required" name="user_account_uacc_id" id="user_account_uacc_id" data-placeholder="Select User Account">
                        <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                        <?php
                            if (isset($user_list) && !empty($user_list)) {
                                foreach ($user_list as $user) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                }
                            }?>
                        </select>
                        <?php echo form_error('user_account_uacc_id'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="grade" class="control-label text-bold">Rating<span class="require-sym">*</span> </label>
                        <select name='grade' class="select2_group select form-control has-required" id="grade" data-placeholder="Rate User">
                        <option value='' selected='selected' disabled='disabled'>Rate User</option>
                        <?php
                        $count = 1;
                        $length = count($grade_points);
                        foreach ($grade_points as $points) {
                            echo "<option value='" . $points . "'>" . $points . ($count == 1 ? ' - Very Poor' : '') . ($count == $length ? ' - Excellent' : '') . "</option>";
                            $count++;
                        }
                        ?>
                        </select>
                        <?php echo form_error('grade'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="stack_date" class="control-label text-bold">Date<span class="require-sym">*</span> </label>
                        <input type="text" name="stack_date" class="form-control date_type" id="stack_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('stack_date'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="feedback" class="control-label text-bold">Feedback<span class="require-sym">*</span> </label>
                         <textarea rows="5" name="feedback" type="text" id="feedback" class="form-control ck-textarea"><?php echo $field_value; ?></textarea>
                        <?php echo form_error('feedback'); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success success-btn-click" id="stack_submit" name="stack_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="stack-save-loader"></i>Save</button>
                        <button type="submit" class="btn btn-success success-btn-click" id="stack-draft-btn" name="draft_basic_detail"><i style="display:none;" class="icon-spinner4 spinner position-left" id="stack-draft-loader"></i>Save as Draft</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create incident popup modal-->

<!-- Delete Stack holder modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="stack_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">

                </div>
                <p>Are you sure you want to remove stack holder ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div><!--End Change request Modal-->

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

<script type="text/javascript">
var project_id;
var cr_id;
var incident_id;
var stack_id;
var del_type;
var cr_doc_path = "<?php echo $change_request_path; ?>";
var get_file_path = "<?php echo $get_file_path; ?>";

$( document ).ready(function() {    
    $(".date_type").datetimepicker({
        format: 'DD-MM-YYYY',
        useCurrent: false,
    });

    $('.select').select2({
      allowClear: true,
    });

    //on Add CR button click
    $('body').on('click', '#add_cr_btn', function() {
        $('.modal-cr-title').text("Add CR Details");
    });

    $(document).on('hidden.bs.modal', '#incident_create_modal, #stack_holder_create_modal', function (e) {
      $("#cr_submit").attr('name','cr_submit');
      $("#body").removeClass("modal-open-custom");
      $("#body").css("padding-right", "0px");
      form_remove_error();
    });

    //on edit modal get data of specific password id
    $('body').on('click', '.edit-incident-list', function() {
      $this = $(this);
      form_remove_error();
      incident_id = $this.attr("data-id");
      //project_id = $this.attr("pro-id");
      if ($.isNumeric(incident_id)) {
        var url = "<?php echo $get_incident_data; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {incident_id: incident_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                    var get_data = returnData.response;
                    var data = get_data[0];
                    incident_id = data.inci_id;
                    var saveType  = data.type;
                    $('#title').val(data.title);
                    $('#incident_date').val(moment(data.date, "YYYY-MM-DD").format('DD-MM-YYYY'));
                    var decoded = $('<textarea/>').html(data.comments).text();
                    CKEDITOR.instances['comments'].setData(decoded);
                    $("#incident_submit").attr('name','edit_incident_submit');
                    $('.modal-incident-title').text("Edit Incident Details");
                    if(saveType == 1){
                        $("#incident_create_modal #incident-draft-btn").hide();
                    }
        
                    $("#incident_create_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                    $("#body").addClass("modal-open-custom");
                }else{
                  show_stack('error',returnData.msg_string);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                 show_stack('error','Server encounter an error');
            },
            complete: function () {
              waitingDialog.hide();
            }
        });
      }else{
        show_stack('error','Server encounter an error');
      }
    });

    $(function() {
        $(".incident-popup-form").validate({
          ignore: [],
          debug: false,
          onkeyup: false,
          errorClass: 'validation-error-label',
          successClass: 'validation-valid-label',
          validClass: "validation-valid-label",
          
          highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
          },
          unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
          },  
          rules: {
            title:{
               required: true,
            },
            incident_date: "required",
            comments: {
                required: function(textarea){
                    CKEDITOR.instances[textarea.id].updateElement(); // update textarea
                    var editorcontent = textarea.value.replace(/<[^>]*>/gi, ''); // strip tags
                    return editorcontent.length === 0;
                },
            },
          },
          messages: {
            title:{
               required: "Please enter title",
            },
            incident_date: "Please enter incident date",
            comments: {
                required: "Please enter comment",
            }
          },
          errorPlacement: function(error, element) {
            if (element.attr("name") == "comments"){
                error.insertBefore("textarea#comments");       
            }else if(element.attr("name") == "user_account_uacc_id" || element.attr("name") == "grade"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                error.insertAfter(element);
            }
          },
          submitHandler: function(form) {
            CKEDITOR.instances.comments.updateElement();
            var pass_url;
            var pass_data;
            var form_name = $(form).find('#incident_submit').attr('name');
            if(form_name == "edit_incident_submit"){
                pass_url = '<?php echo $put_incident; ?>';
                pass_data = new FormData(form);
                pass_data.append('incident_id', incident_id);
                pass_data.append('pro_id', pro_id);
            }else{
                pass_url = '<?php echo $post_incident; ?>';
                pass_data = new FormData(form);
                pass_data.append('pro_id', pro_id);
            }

            $.ajax({
              url: pass_url,
              type: 'POST',
              data: pass_data,
              dataType: "json",
              contentType:false,
              cache:false,
              processData:false,
                beforeSend: function () {
                  $('.success-btn-click').attr('disabled', 'disabled');
                  //$('.incident-btn-loader').show();
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $("#body").removeClass("modal-open-custom");
                        $('#incident_create_modal').modal('toggle');
                        $(".modal-backdrop").remove();
                        waitingDialog.show('Please Wait...');
                        var pro_para = {'pro_id': pro_id}
                        $("#incident-tab-content").load(load_incidents_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                            waitingDialog.hide();
                        });
                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 7000);
                    } else {
                        show_stack('error',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-danger').fadeOut();
                        }, 7000);
                    }
                },
                complete: function () {
                  $(".success-btn-click").removeAttr("disabled");
                }           
            });
          }
        });
    }); 

    //Delete Incident
    $("#incident_delete_modal button.confirm").on("click", function () {
        if (delete_incident_id && delete_incident_row) {
            var url = "<?php echo $delete_incident; ?>" + delete_incident_id + "/" + pro_id;
            $.ajax({
                url: url,
                type: "GET",
                async: false,
                beforeSend: function () {
                    $('.confirm').attr('disabled', 'disabled');
                    $('.delete-pass-btn-loader').show();
                },
                success: function (returnData) {
                    if (returnData) {
                        $("#incident_delete_modal").modal('hide');
                        $(".modal-backdrop").remove();
                        if(del_type){
                            waitingDialog.show('Please Wait...');
                            var pro_para = {'pro_id': pro_id}
                            $("#incident-tab-content").load(load_incidents_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                waitingDialog.hide();
                            });
                        }
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function() {
                               $('.alert.bg-success').fadeOut();
                            }, 7000);
                        } else {
                            show_stack('error',returnData.msg_string);
                            setTimeout(function() {
                               $('.alert.bg-danger').fadeOut();
                            }, 7000);
                        }
                        if(!del_type){
                            setTimeout(function(){location.reload();},3000);
                        }
                    } else {
                         show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $('.confirm').removeAttr("disabled");
                    $('.delete-pass-btn-loader').hide();
                }
            });
        }
    });

    $(document).on("click", ".incident_delete_btn", function () {
        $this = $(this);
        var del_id = $this.attr("data-id");
        del_type = $this.attr("data-type");
        if($.isNumeric(del_id)){
            delete_incident_id = del_id;
            delete_incident_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
            del_type = del_type;
        } else {
            delete_incident_id = null;
            delete_incident_row = null;
            delete_table_select = null;
            del_type = null;
        }
    });

    var config = {
        // Define the toolbar groups as it is a more accessible solution.
        height: '150px',
        toolbarGroups: [
            { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
            { name: 'forms', groups: [ 'forms' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
            { name: 'links', groups: [ 'links' ] },
            { name: 'insert', groups: [ 'insert' ] },
            { name: 'styles', groups: [ 'styles' ] },
            { name: 'colors', groups: [ 'colors' ] },
            { name: 'tools', groups: [ 'tools' ] },
            { name: 'others', groups: [ 'others' ] },
            { name: 'about', groups: [ 'about' ] }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
       removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    };

    CKEDITOR.replace( 'comments', config);
    CKEDITOR.replace( 'feedback', config);

    $(document).on("click", ".stack-hol-btn, .incidents-list-arrow", function () {
        incident_id = $(this).data("id");
    });

    $(function() {
        $(".stack-popup-form").validate({
          ignore: [],
          debug: false,
          onkeyup: false,
          errorClass: 'validation-error-label',
          successClass: 'validation-valid-label',
          validClass: "validation-valid-label",
          
          highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
          },
          unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
          },  
          rules: {
            user_account_uacc_id: "required",
            grade: "required",
            stack_date: "required",
            feedback: {
                required: function(textarea) 
                {
                    CKEDITOR.instances[textarea.id].updateElement(); // update textarea
                    var editorcontent = textarea.value.replace(/<[^>]*>/gi, ''); // strip tags
                    return editorcontent.length === 0;
                },
            },
          },
          messages: {
            user_account_uacc_id: "Please select user account",
            grade: "Please select grade",
            stack_date: "Please enter date",
            feedback: {
                required: "Please enter comment",
            }
          },
          errorPlacement: function(error, element) {
            if (element.attr("name") == "feedback"){
                error.insertBefore("textarea#feedback");       
            }else if(element.attr("name") == "user_account_uacc_id" || element.attr("name") == "grade"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                error.insertAfter(element);
            }
          },
          submitHandler: function(form) {
            CKEDITOR.instances.feedback.updateElement();
            var pass_url;
            var pass_data;
            var form_name = $(form).find('#stack_submit').attr('name');
            if(form_name == "edit_stack_submit"){
                pass_url = '<?php echo $put_stack_holder; ?>';
                pass_data = new FormData(form);
                pass_data.append('stack_id', stack_id);
                pass_data.append('pro_id', pro_id);
            }else{
                pass_url = '<?php echo $post_stack_holder; ?>';
                pass_data = new FormData(form);
                pass_data.append('pro_id', pro_id);
            }
            pass_data.append('incident_id', incident_id);

            $.ajax({
              url: pass_url,
              type: 'POST',
              data: pass_data,
              dataType: "json",
              contentType:false,
              cache:false,
              processData:false,
                beforeSend: function () {
                  $('.success-btn-click').attr('disabled', 'disabled');
                  //$('.incident-btn-loader').show();
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $("#body").removeClass("modal-open-custom");
                        $('#stack_holder_create_modal').modal('toggle');
                        $(".modal-backdrop").remove();
                         waitingDialog.show('Please Wait...');
                        var tr_str = "";
                        var store_record = "";
                        var add_button = "";

                        if (returnData.response) {
                              $.each(returnData.response, function (i,v) {
                                  tr_str += v;
                              });
                        }else{
                              tr_str = "<tr><td colspan='6' class='text-center'><b>No Stack Holder created yet</b></td></tr>";
                          }        
                          $(".stack-holder-tbody-"+incident_id).empty();
                          $(".stack-holder-tbody-"+incident_id).append(tr_str);

                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 7000);
                    } else {
                        show_stack('error',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-danger').fadeOut();
                        }, 7000);
                    }
                },
                complete: function () {
                    waitingDialog.hide();
                  $(".success-btn-click").removeAttr("disabled");
                  //$('.incident-btn-loader').hide();
                }           
            });
          }
        });
    }); 

    //on edit modal stack holder
    $('body').on('click', '.edit-stack-list', function() {
      $this = $(this);
      form_remove_error();
      stack_id = $this.attr("data-id");
      if ($.isNumeric(stack_id)) {
        var url = "<?php echo $get_stack; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {stack_id: stack_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                    var get_data = returnData.response;
                    var data = get_data[0];
                    stack_id = data.sh_id;
                    var saveType = data.type;
                    incident_id = data.inci_id;
                    $('#user_account_uacc_id').val(data.uacc_id).trigger('change');
                    $('#grade').val(data.grade).trigger('change');
                    $('#stack_date').val(moment(data.date, "YYYY-MM-DD").format('DD-MM-YYYY'));
                    var decoded = $('<textarea/>').html(data.feedback).text();
                    CKEDITOR.instances['feedback'].setData(decoded);
                    $("#stack_submit").attr('name','edit_stack_submit');
                    $('.modal-stack-title').text("Edit Stack Details");

                    if(saveType == 1){
                        $("#stack_holder_create_modal #stack-draft-btn").hide();
                    }
        
                    $("#stack_holder_create_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                    $("#body").addClass("modal-open-custom");
                }else{
                  show_stack('error',returnData.msg_string);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                 show_stack('error','Server encounter an error');
            },
            complete: function () {
              waitingDialog.hide();
            }
        });
      }else{
        show_stack('error','Server encounter an error');
      }
    });

        //Delete change Request
    $("#stack_delete_modal button.confirm").on("click", function () {
        if (delete_stack_id && delete_stack_row) {
            var url = "<?php echo $delete_stack_holder; ?>" + delete_stack_id+ "/"+incident_id+ "/"+pro_id;
            $.ajax({
                url: url,
                type: "GET",
                async: false,
                beforeSend: function () {
                    $('#stack_delete_modal .confirm').attr('disabled', 'disabled');
                    $('.delete-pass-btn-loader').show();
                },
                success: function (returnData) {
                    if (returnData) {
                        $("#stack_delete_modal").modal('hide');
                        $(".modal-backdrop").remove();

                        var tr_str = "";
                        var store_record = "";
                        var add_button = "";
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function() {
                               $('.alert.bg-success').fadeOut();
                            }, 7000);

                            if (returnData.response) {
                                  $.each(returnData.response, function (i,v) {
                                      tr_str += v;
                                  });
                            }else{
                                  tr_str = "<tr><td colspan='6' class='text-center'><b>No Stack Holder created yet</b></td></tr>";
                            }        
                        $(".stack-holder-tbody-"+incident_id).empty();
                        $(".stack-holder-tbody-"+incident_id).append(tr_str);
                        } else {
                            show_stack('error',returnData.msg_string);
                            setTimeout(function() {
                               $('.alert.bg-danger').fadeOut();
                            }, 7000);
                        }
                        if(!del_type){
                            //setTimeout(function(){location.reload();},3000);
                        }
                    } else {
                         show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $('.confirm').removeAttr("disabled");
                    $('.delete-pass-btn-loader').hide();
                }
            });
        }
    });

    $(document).on("click", ".stack_list_delete_btn", function () {
        $this = $(this);
        var stack_del_id = $this.attr("data-id");
        incident_id = $this.closest(".stack-tbody").attr("incident-id");
        del_type = $this.attr("data-type");
        if($.isNumeric(stack_del_id)){
            delete_stack_id = stack_del_id;
            delete_stack_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
            del_type = del_type;
        } else {
            delete_stack_id = null;
            delete_stack_row = null;
            delete_table_select = null;
            del_type = null;
        }
    });


});

function form_remove_error(){
  incident_id = null; 
  stack_id = null;
  $('.incident-popup-form').trigger("reset");
  $(".incident-popup-form").validate().resetForm();
  $('.incident-popup-form input[type="text"]').val('');
  $(".form-control").removeClass("error");
  $(".validation-error-label").remove();
  $("#name-error").remove();
  $("#incident_date-error").remove();
  $('.incident-popup-form').find("input[type=text], textarea").val("");
  CKEDITOR.instances['comments'].setData('');
  $("#incident_create_modal #incident-draft-btn").show();
  $("#incident_submit").attr('name','incident_submit');
  $('.incident-popup-form .select').val('').trigger('change');

  $('.stack-popup-form').trigger("reset");
  $(".stack-popup-form").validate().resetForm();
  $('.stack-popup-form input[type="text"]').val('');
  $(".form-control").removeClass("error");
  $(".validation-error-label").remove();
  $("#name-error").remove();
  $("#stack_date-error").remove();
  $('.stack-popup-form').find("input[type=text], textarea").val("");
  CKEDITOR.instances['feedback'].setData('');
  $("#stack_holder_create_modal #stack-draft-btn").show();
  $("#stack_submit").attr('name','stack_submit');
  $('.stack-popup-form .select').val('').trigger('change');
}

$(document).on('change keyup blur', '#stack_holder_create_modal #user_account_uacc_id', function(){
  var user_account_uacc_id = $(this).val();
  if(user_account_uacc_id) {
      $('#stack_holder_create_modal #user_account_uacc_id-error').remove();
  }
}); 

$(document).on('change keyup blur', '#stack_holder_create_modal #grade', function(){
  var grade = $(this).val();
  if(grade) {
      $('#stack_holder_create_modal #grade-error').remove();
  }
});

CKEDITOR.instances.feedback.on('key', function () {
   CKEDITOR.instances.feedback.updateElement();
   var feedback = $('#feedback').val();
   if(feedback.length > 0 ){
       $('#stack_holder_create_modal #feedback-error').remove();
   }
});
</script>
