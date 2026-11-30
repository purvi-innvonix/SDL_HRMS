<?php
$post_cr =  base_url()."project/post_cr/";
$put_cr =  base_url()."project/put_cr/";
$delete_cr =  base_url()."project/delete_cr/";
$get_crs_data = base_url()."project/get_crs_data/";
$baseUrlPass = base_url()."project/";
$change_request_path = $this->config->item("project_change_request");
$change_request_path = base_url().$change_request_path;
$get_file_path = base_url()."project/get_doc_file/";
?>

<!-- Delete change request modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="cr_delete_modal">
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
                <p>Are you sure you want to remove CR ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div><!--End Change request Modal-->

<!--Change Request popup modal-->
<div class="modal fade modal_password_cre cr_create_modal" role="dialog" id="cr_create_modal">
    <div class="modal-dialog cr-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-cr-title text-bold">Add CR Details</h4></center>
            </div>
            <hr>
            <div class="modal-body cr-modal-body">
                <form id="cr-popup-form" method="post" class="form-horizontal cr-popup-form" enctype="multipart/form-data" autocomplete="off" action="">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="name" class="control-label text-bold">Name<span class="require-sym">*</span> </label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Name">
                        <?php echo form_error('name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="approved_date" class="control-label text-bold">Approved Date<span class="require-sym">*</span> </label>
                        <input type="text" name="approved_date" class="form-control date_type" id="approved_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('approved_date'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="expected_end_date" class="control-label text-bold">ETA<span class="require-sym">*</span> </label>
                        <input type="text" name="expected_end_date" class="form-control date_type" id="expected_end_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('expected_end_date'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="budget" class="control-label text-bold">Budget<span class="require-sym">*</span> </label>
                        <input type="text" name="budget" class="form-control" onkeypress="return isNumberCheck(event)" id="budget" placeholder="Budget">
                        <?php echo form_error('budget'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="cr_file" class="control-label text-bold">Upload Multiple Documents</label>
                        <!-- <div class="col-lg-10">
                            <input type="file" name="cr_file[]" id="cr_file" multiple class="file-styled">
                        </div> -->

                        <div class="dropzone" id="myDropzone"></div>
                        <?php echo form_error('cr_file'); ?>
                        
                        <div class="form-group panel-body col-xs-12 col-md-12 display-crs-files">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="cr_submit" name="cr_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="cr-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->

<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/uploaders/dropzone.min.js'; ?>"></script>
<script type="text/javascript">
var crMain = true;
var pro_id;
var cr_id;
var del_type;
var doc_cr_ids = [];
var cr_doc_path = "<?php echo $change_request_path; ?>";
var get_file_path = "<?php echo $get_file_path; ?>";
var post_cr = "<?php echo $post_cr; ?>";
var put_cr = "<?php echo $put_cr; ?>";
var dropzoneUrl=post_cr;

$( document ).ready(function() {    
    $(".date_type").datetimepicker({
        format: 'DD-MM-YYYY',
        useCurrent: false,
    });
    $('#approved_date').on("dp.change", function (e) {
        $('#expected_end_date').data("DateTimePicker").minDate(e.date);
    });
    $('#expected_end_date').on("dp.change", function (e) {
        $('#approved_date').data("DateTimePicker").maxDate(e.date);
    });

    //on Add CR button click
    $('body').on('click', '#add_cr_btn', function() {
        $('.modal-cr-title').text("Add CR Details");
    });

    $(document).on('hidden.bs.modal', '#cr_create_modal', function (e) {
      $("#cr_submit").attr('name','cr_submit');
      $("#body").removeClass("modal-open-custom");
      $("#body").css("padding-right", "0px");
      form_remove_error();
    });

    //on edit modal get data of specific password id
    $('body').on('click', '.edit-cr-list', function() {
      $this = $(this);
      form_remove_error();
      cr_id = $this.attr("data-id");
      pro_id = $this.attr("pro-id");
      crMain = $this.attr("cr-main");
      if ($.isNumeric(cr_id)) {
        var url = "<?php echo $get_crs_data; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {cr_id: cr_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                    var doc_display = "";
                    doc_cr_ids = [];
                    var get_data = returnData.response;
                    var data = get_data[0];
                    var request_id = data.id;
                    $('#name').val(data.name);
                    $('#approved_date').val(moment(data.approved_date, "YYYY-MM-DD").format('DD-MM-YYYY'));
                    $('#expected_end_date').val(moment(data.expected_end_date, "YYYY-MM-DD").format('DD-MM-YYYY'));
                    $('#budget').val(data.budget);
                    $("#cr_submit").attr('name','edir_cr_submit');
                    $('.modal-cr-title').text("Edit CR Details");

                    var cr_doc_id = data.cr_doc_id;
                    if (get_data && cr_doc_id) {
                        doc_display += "<label class='control-label text-bold'>CR Documnets:</label><table class='table table-bordered' id='cr-modal-doc-list'>";
                        get_data.forEach(function(e) {
                            if(e.doc_name){
                                var cr_doc_id = e.cr_doc_id;
                                var loc_path = e.loc_path;
                                var file_name = e.doc_name;
                                var doc_file_path = get_file_path+cr_doc_id;
                                //var doc_file_path = get_file_path+loc_path+file_name;
                                doc_display += "<tr data-id='"+e.cr_doc_id+"'><td class='cr-path-td'><a target='_blank' href='"+doc_file_path+"'>"+e.doc_name+"</a></td><td><i class='icon-cancel-circle2 remove-cr-list-doc' title='Remove'></i></td></tr>";
                            }
                        });
                        $(".display-crs-files").html(doc_display);
                    }

                    $("#cr_create_modal").modal({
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

    //Remove row on close button click of change request document list
    $('body').on('click', '.remove-cr-list-doc', function() {
        $this = $(this);
        var doc_cr_id = $this.closest("tr").attr("data-id");
        var selected_row = $this.closest("tr");
        if (doc_cr_id){
            swal({
                title: "Are you sure you want to remove documnet ?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    return false;
                }

                doc_cr_ids.push(doc_cr_id);
                selected_row.remove();
                swal({
                    title: "Document removed successfully!",
                    confirmButtonColor: "#66BB6A",
                    type: "success"
                }, function() {
                });
            });
        }
    });

    //Delete change Request
    $("#cr_delete_modal button.confirm").on("click", function () {
        if (delete_cr_id && delete_cr_row) {
            var url = "<?php echo $delete_cr; ?>" + delete_cr_id+"/"+pro_id;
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
                        $("#cr_delete_modal").modal('hide');
                        $(".modal-backdrop").remove();
                        if(del_type){
                            waitingDialog.show('Please Wait...');
                            var pro_para = {'pro_id': pro_id}
                            $("#cr-tab-content").load(load_crs_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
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

    $(document).on("click", ".crlist_delete_btn", function () {
        $this = $(this);
        var del_id = $this.attr("data-id");
        del_type = $this.attr("data-type");
        if($.isNumeric(del_id)){
            delete_cr_id = del_id;
            delete_cr_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
            del_type = del_type;
        } else {
            delete_cr_id = null;
            delete_cr_row = null;
            delete_table_select = null;
            del_type = null;
        }
    });
});

//in dropzone add drop and put document upload
$( document ).ready(function() {   
    //Drag and drop file upload using submit button
    Dropzone.autoDiscover = false;
    var myDropzone = new Dropzone('#myDropzone', {
        url: dropzoneUrl,    
        paramName: "cr_file",
        dictDefaultMessage: 'Drop files here or CLICK to upload',
        maxFilesize: 1000.0, 
        maxFiles: 1000,
        parallelUploads: 10000,
        uploadMultiple: true,
        clickable: true,
        autoProcessQueue: false,
        addRemoveLinks: true,
        createImageThumbnails: true,
        thumbnailWidth: 80,
        thumbnailHeight: 80,
        init: function () {
           var _this=this;
            this.on("processing", function (file) {
                _this.options.url = dropzoneUrl;
            });
        },
        success: function(file, response){
          //var response = jQuery.parseJSON(response);
            if(response.is_success){
              $('#cr_create_modal').modal('toggle');
                show_stack('success',response.msg_string);
                if(crMain){
                    load_table();//load data table
                }else{
                    setTimeout(function () {
                      location.reload();
                    }, 2000);
                }
                setTimeout(function () {
                  $(".alert.bg-success.alert-styled-left").remove();
                }, 4000);
            }else{
              show_stack('error',response.msg_string);
            }

            $('#myModal').modal('toggle');
            $('#cr_create_modal #cr_submit').removeAttr("disabled");
            $("#cr_create_modal .downbtn").removeAttr("disabled");
            $('#cr_create_modal .spinner').hide();
            waitingDialog.hide();
        },
    });

    //Before form submit add form data
    myDropzone.on("sending", function (file, xhr, formData) {
      formData.append('name', $("#cr-popup-form #name").val());
      formData.append('approved_date', $("#cr-popup-form #approved_date").val());
      formData.append('expected_end_date', $("#cr-popup-form #expected_end_date").val());
      formData.append('budget', $("#cr-popup-form #budget").val());
      formData.append('pro_id', pro_id);
      formData.append('cr_id', cr_id);
      formData.append('doc_cr_ids', doc_cr_ids);
    });

    myDropzone.on("error", function(file, response) {
      show_stack('error',response);
    });

    //On submit button click upload multiple files
    $('#cr-popup-form #cr_submit').on('click', function (e) {
      e.preventDefault();
      var form = $(this).closest('#cr-popup-form');
      if(form.valid()){
          var formRecord = new FormData();
          var formBtnName = $(this).attr('name');
          var isEdit = false;
          if(formBtnName == "edir_cr_submit"){
            dropzoneUrl = put_cr;
            isEdit = true;
          }
          if (myDropzone.files != "") {
            $('#cr_create_modal #cr_submit').attr('disabled', 'disabled');
            $("#cr_create_modal .downbtn").attr('disabled', 'disabled');
            $('#cr_create_modal .spinner').show();
            waitingDialog.show('Please Wait...');
            myDropzone.processQueue();
          }else{
            ajaxPostPut(dropzoneUrl, isEdit);
          }
      }
      return false;
    });

    //On close drag and drop modal
    $(document).on('hidden.bs.modal', '#cr_create_modal', function (e) {
        myDropzone.removeAllFiles();
    });
});

function form_remove_error(){
  //$('.cr_create_modal').find('form')[0].reset();
  cr_id = null;
  $('.cr-popup-form').trigger("reset");
  $(".cr-popup-form").validate().resetForm();
  $('.cr-popup-form input[type="text"]').val('');
  $(".form-control").removeClass("error");
  $(".validation-error-label").remove();
  $("#name-error").remove();
  $("#approved_date-error").remove();
  $("#expected_end_date-error").remove();
  $("#budget-error").remove();
  $('.cr-popup-form').find("input[type=text], textarea").val("");
  $('.cr-popup-form').find("input[type=file]").val("");
  $('.cr-popup-form').find(".display-crs-files").empty();
}

//only number allowed to enter
function isNumberCheck(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        $("#budget-no-error").remove();
        $('#budget').after('<label class="validation-error-label" id="budget-no-error">Only numeric value allowed</label>');
        return false;
    }
    $("#budget-no-error").remove();
    return true;
} 

//If file is not available then call this function
function ajaxPostPut(dropzoneUrl, isEdit){
    var formRecord = $("#cr-popup-form").serialize();
    formRecord = formRecord+"&pro_id="+pro_id;
    if(isEdit){
    formRecord = formRecord+"&cr_id="+cr_id+"&doc_cr_ids="+doc_cr_ids;
    }
    if(load_crs_page){
        load_crs_page = load_crs_page;
        load_hide = 0;
    }else{
        load_crs_page = "<?php echo $baseUrlPass; ?>";
        load_hide = 1;
    }
    $.ajax({
        url: dropzoneUrl,
        type: 'POST',
        data: formRecord,
        dataType: "json",
        beforeSend: function () {
            $('#cr_submit').attr('disabled', 'disabled');
            $('.downbtn').attr('disabled', 'disabled');
            $('#cr-btn-loader').show();
        },
        success: function(returnData) {
            if (returnData.is_success) {
                $("#body").removeClass("modal-open-custom");
                $('#cr_create_modal').modal('toggle');
                $(".modal-backdrop").remove();
                waitingDialog.show('Please Wait...');
                var pro_para = {'pro_id': pro_id}
                $("#cr-tab-content").load(load_crs_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                    waitingDialog.hide();
                });
                if(load_hide == 1){
                    window.location.replace(load_crs_page);
                    waitingDialog.hide();
                }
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
            $("#cr_submit").removeAttr("disabled");
            $(".downbtn").removeAttr("disabled");
            $('#cr-btn-loader').hide();
        }           
    });
}   
</script>