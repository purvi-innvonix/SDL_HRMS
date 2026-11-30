<?php
$cnt_settings = array();
$cnt = $cnt_child = NULL;
$is_cnt_settings = FALSE;
$is_doc_view = $is_other_doc_view = FALSE;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;

    $cnt_base_url = $output_data['cnt_settings']['cnt']['url'];
    $folder_post = $cnt_base_url."folder_post/";
    $folder_put = $cnt_base_url."folder_put/";
    $file_upload_post = $cnt_base_url."file_upload_post/";
    $drag_file_upload = $cnt_base_url."drag_file_upload/";
    $drag_file_upload_button = $cnt_base_url."drag_file_upload_button/";
    $folderNameExists = $cnt_base_url."folderNameExists/";
    //$delete_link = $cnt_base_url."delete/";
    $loc_path;

    $doc_page_view = $cnt_child["cnt_26_1_1"];
    $other_doc_page_view = $cnt_child["cnt_26_3_1"];
    if($this->auth->is_privileged($doc_page_view["privilege_key"], $this->load->get_var("can_delete") )){
        $is_doc_view = TRUE;
    }
    if($this->auth->is_privileged($other_doc_page_view["privilege_key"], $this->load->get_var("can_delete") )){
        $is_other_doc_view = TRUE;
    }
}
$document_page_url = base_url()."docs/create/";
$delete_link = $document_page_url."delete/";
$delete_selected_files = $document_page_url."delete_selected_files/";
$move_selected_files = $document_page_url."move_selected_files/";
$get_folder_name = $document_page_url."get_folder_name/";
$move_doc_url = $document_page_url."get_parent_folder/"; //move document get parent document
$loc_path;
$page_type;

if(isset($_GET['slug']) && !empty($_GET['slug'])){
  $getSlug = $_GET['slug'];
  $loc_path = str_replace(' ', '-', strtolower($getSlug));
}
?>

<!--Create New Folder popup modal-->
<div class="modal fade modal_password_cre" tabindex="-1" role="dialog" id="new_folder_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Create New Folder</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="form_modal_create_folder" method="post" class="form-horizontal form_modal_create_folder" autocomplete="off">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="name" class="control-label text-bold">Folder Name<span class="require-sym">*</span> </label>
                        <input type="text" name="folder_name" class="form-control" id="folder_name" placeholder="Folder Name" autofocus>
                        <?php echo form_error('folder_name'); ?>
                    </div>    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="create_folder_submit" name="create_folder_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i><i class="icon-plus3 new-fol-icon"></i>Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create new Folder popup modal-->

<!--Upload files-->
<div class="modal fade modal_password_cre" role="dialog" id="doc_file_upload_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Upload File</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="form_modal_upload_file" method="post" class="form-horizontal form_modal_upload_file" autocomplete="off" enctype="multipart/form-data">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="doc_file" class="control-label text-bold">Upload Multiple Documents<span class="require-sym">*</span> </label>
                        <input type="file" name="doc_file[]" id="doc_file" multiple class="file-styled">
                        <?php echo form_error('doc_file'); ?>
                    </div>    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="upload_file_submit" name="upload_file_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-file-btn-loader"></i><i class="icon-plus3 new-fol-icon"></i>Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End Upload files popup modal-->

<!--Upload files with drag and drop -->
<div class="modal fade modal_password_cre" role="dialog" id="doc_file_drag_drop_upload_modal">
    <div class="modal-dialog create-pass-dialog" style="width: 650px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Upload File</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <?php /*
              //for without submit button drag and drop upload directly
                <label for="doc_file" class="control-label text-bold">Upload Multiple Documents<span class="require-sym">*</span> </label>
                  <form id="form_modal_upload_file" action="<?php echo $drag_file_upload; ?>" method="post" class="form-horizontal form_modal_upload_file dropzone" enctype="multipart/form-data">
                    <input type="hidden" name="pro_id" value="<?= $pro_id; ?>">
                    <input type="hidden" name="loc_path" value="<?= $loc_path; ?>">
                  </form> 

              */ ?>      
                  <label class="control-label text-bold">Upload Multiple Documents<span class="require-sym">*</span> </label>
                    <form action="<?php echo $file_upload_post; ?>" class="dropzone" id="upload-drag-files" method="POST">
                      <input type="hidden" name="pro_id" value="<?= $pro_id; ?>">
                      <input type="hidden" name="loc_path" value="<?= $loc_path; ?>">
                      <input type="hidden" name="upload_file_submit" value="1">
                      <?php
                        if($page_type === "other_page"){
                          echo '<input type="hidden" name="other_doc" value="1">';
                        }
                      ?>
                    </form>
                    <div class="modal-footer" style="margin-top: 12px;padding-right: 5px;">
                      <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-success" id="upload_drag_file_submit" name="upload_drag_file_submit"><i style="display:none;" class="icon-spinner4 spinner position-left"></i><i class="icon-plus3 new-fol-icon"></i>Upload</button>
                    </div>
            </div>
        </div>
    </div>
</div> <!--End Upload files popup modal-->

<!-- Delete document modal-->
<div class="modal fade" tabindex="-1" role="dialog" id="docs_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <label id="delete-doc-type">document</label> ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger delete-close" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-docs-btn-loader"></i>Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Delete selected document modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="docs_selected_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove selected documents ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger delete-close" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-docs-btn-loader"></i>Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Move selected document modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="docs_selected_move_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Move Document</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to move selected documents ?</p>
                <div class="col-md-6" id="dropdown_menu_move">
                        
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger move-close" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-docs-btn-loader"></i>Move</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/uploaders/dropzone.min.js'; ?>"></script>

<script type="text/javascript">
var get_slug = pro_slug = null;
var other_doc_delete="";
var get_checked_id = [];
var store_checked_id = [];
let get_move_checked_id = [];
let store_move_cheked_id = [];
var is_doc_view = "<?php echo $is_doc_view; ?>";
var is_other_doc_view = "<?php echo $is_other_doc_view; ?>";
var pro_id = "<?php echo $pro_id; ?>";
var loc_path = "<?php echo $loc_path; ?>";
var get_slug = "<?php echo $_GET['slug']; ?>";
var page_type = "<?php echo $page_type; ?>";

if(get_slug){
  loc_path = get_slug;
}
loc_path = loc_path.replace(/\s/g, '-');
loc_path = loc_path.toLowerCase();


$( document ).ready(function() { 

    var passId = null;
    var pastId = null;
    //On new folder popup modal open event
    $('#new_folder_modal').on('shown.bs.modal', function () {
      $('#new_folder_modal #folder_name').focus();
    });

    //check Folder name is already exists in selected project
    $.validator.addMethod("folderNameExists", function (value, element) {
         let success = null;
         var pass_valid_data = null;
         var doc_id = $("#form_modal_create_folder #edit_doc_id").val();
         if(page_type == "doc_page"){
            pass_valid_data = {"folder_name": value, "pro_id": pro_id, "loc_path": loc_path, "doc_id": doc_id};
         }else if(page_type === "other_page"){
            pass_valid_data = {"folder_name": value, "loc_path": loc_path, "doc_id": doc_id};
         }
         $.ajax({
            url: "<?php echo $folderNameExists; ?>",
            data: pass_valid_data,
            type: "POST",
            async:false,
            success: function (returnData) {
                if (returnData){
                   if (returnData.is_success){
                      success = false
                     }else{
                        success = true;
                     }
                  }
               },
            });
            return success;
        }, function(params, element) {
            return 'Folder name ' + $(element).val() + ' already exists'
    });

    //Create new folder script with validation
    $(function() {
        $(".form_modal_create_folder").validate({
          onkeyup: false,
          rules: {
            folder_name:{
               required: true,
               folderNameExists: true,
            },
          },
          messages: {
            folder_name:{
               required: "Please enter folder name",
            },
          },
          errorPlacement: function(error, element) {
            error.insertAfter(element);
          },
          submitHandler: function(form) {
            var form_submit_name = $(form).find('#create_folder_submit').attr('name');
            var doc_id = $("#form_modal_create_folder #edit_doc_id").val();
              if(form_submit_name == "edit_folder_submit"){
                  pass_url = '<?php echo $folder_put; ?>';
              }else{
                  pass_url = '<?php echo $folder_post; ?>';   
              }
              if(page_type == "doc_page"){
                pass_post_data = $(form).serialize()+ "&pro_id=" + pro_id + "&loc_path=" + loc_path;
              }else if(page_type === "other_page"){
                pass_post_data = $(form).serialize()+ "&other_doc=" + true + "&loc_path=" + loc_path;
              }
              $.ajax({
                  url: pass_url,
                  type: 'POST',
                  data: pass_post_data,
                  dataType: "json",
                  beforeSend: function () {
                      $('#create_folder_submit').attr('disabled', 'disabled');
                      $("#new_folder_modal .downbtn").attr('disabled', 'disabled');
                      $('#crt-pass-btn-loader').show();
                  },
                  success: function(returnData) {
                      if (returnData.is_success) {
                          $('#new_folder_modal').modal('toggle');
                          show_stack('success',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                            }, 2000);
                      } else {
                          //$('#new_folder_modal').modal('toggle');
                          show_stack('error',returnData.msg_string);
                      }
                  },
                  complete: function () {
                      $("#create_folder_submit").removeAttr("disabled");
                      $("#new_folder_modal .downbtn").removeAttr("disabled");
                      $('#crt-pass-btn-loader').hide();
                  }           
              });
          }
        });
    });

    //Upload new file script with validation
    $(function() {
        $(".form_modal_upload_file").validate({
          rules: {
            "doc_file[]": "required",
          },
          messages: {
            "doc_file[]": "Please select file",
          },
          errorPlacement: function(error, element) {
            error.insertAfter(element);
          },
          submitHandler: function(form) {
            var pass_data;
            pass_data = new FormData(form);
            if(page_type == "doc_page"){
              pass_data.append('pro_id', pro_id);
            }else if(page_type === "other_page"){
                pass_data.append('other_doc', true);
             }
             pass_data.append('loc_path', loc_path);

              $.ajax({
                  url: '<?php echo $file_upload_post; ?>',
                  type: 'POST',
                  data: pass_data,
                  dataType: "json",
                  contentType:false,
                  cache:false,
                  processData:false,
                  beforeSend: function () {
                      $('#upload_file_submit').attr('disabled', 'disabled');
                      $('#crt-file-btn-loader').show();
                      $("#doc_file_upload_modal .downbtn").attr('disabled', 'disabled');
                      waitingDialog.show('Please Wait...');
                  },
                  success: function(returnData) {
                      if (returnData.is_success) {
                          $('#doc_file_upload_modal').modal('toggle');
                          show_stack('success',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                            }, 2000);
                      } else {
                          $('#doc_file_upload_modal').modal('toggle');
                          show_stack('error',returnData.msg_string);
                      }
                  },
                  complete: function () {
                      $("#upload_file_submit").removeAttr("disabled");
                      $('#crt-file-btn-loader').hide();
                      $("#doc_file_upload_modal .downbtn").removeAttr("disabled");
                      waitingDialog.hide();
                  }           
              });
          }
        });
    });

    //On click Add new folder link
    $('body').on('click', '.add-new-folder-link', function() {
      $("#form_modal_create_folder")[0].reset();
      $(".form_modal_create_folder #folder_name-error").remove();
      $("#form_modal_create_folder").find('#folder_name').focus();
    });

    //On click Upload new file link
    $('body').on('click', '.add-upload-file-link', function() {
      $("#form_modal_upload_file")[0].reset();
      $("#form_modal_upload_file #doc_file-error").remove();
      $("#form_modal_upload_file .file-styled").removeClass("error");
    });

    //For delete document script
    $("#docs_delete_modal button.confirm").on("click", function () {
        if (delete_docs_id && delete_docs_row) {
            if(is_other_doc_view){
              other_doc_delete = delete_docs_id +"/"+3;
            }else{
              other_doc_delete = delete_docs_id;
            }
            var url = "<?php echo $delete_link; ?>" + other_doc_delete;
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function () {
                    $('#docs_delete_modal .confirm').attr('disabled', 'disabled');
                    $('#docs_delete_modal .delete-docs-btn-loader').show();
                    $('#docs_delete_modal .delete-close').attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    if (returnData) {
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                            }, 2000);
                        } else {
                            show_stack('error',returnData.msg_string);
                        }
                        $("#docs_delete_modal").modal('hide');
                    } else {
                         show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $('#docs_delete_modal .confirm').removeAttr("disabled");
                    $('#docs_delete_modal .delete-docs-btn-loader').hide();
                    $('#docs_delete_modal .delete-close').removeAttr("disabled");
                }
            });
        }
    });

    $(document).on("click", ".docslist_delete_btn", function () {
        $this = $(this);
        var docs_id = $this.attr("data-id");
        var docs_delete_doc = $this.attr("data-type");
        var doc_type_result = (docs_delete_doc == 0) ? 'folder' : 'document';
        $("#delete-doc-type").text(doc_type_result);
        if($.isNumeric(docs_id)){
            delete_docs_id = docs_id;
            delete_docs_row = $this.closest("tr");
            delete_table_select = $this.closest("table");
        } else {
            delete_docs_id = null;
            delete_docs_row = null;
            delete_table_select = null;
        }
    });

    //remove modal-open-custom class from body tag
    $(document).on('hidden.bs.modal', '#share_documents_modal', function (e) {
      $("#body").removeClass("modal-open-custom");
    });

    //on folder name popup modal close
    $(document).on('hidden.bs.modal', '#new_folder_modal', function (e) {
      $("#body").removeClass("modal-open-custom");
      $("#body").css("padding-right", "0px");
      reset_field_val();
    });

    $(document).on('hidden.bs.modal', '#docs_selected_delete_modal', function (e) {
        get_checked_id = [];
        store_checked_id = [];
    });

    //on delete all button click
    $("#delete-all-docs").click(function(){
        $.each($("input[name='case']:checked"), function(){            
            get_checked_id.push($(this).val());
        });
        store_checked_id = get_checked_id.join(", ");
        if(store_checked_id.length === 0){
            show_stack('error','Please select documents');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }else if(store_checked_id.length > 0){
          $("#docs_selected_delete_modal").modal({
              backdrop: 'static',
              keyboard: false,
              show: true
          });
        }
    });

    //For delete document script
    $("#docs_selected_delete_modal button.confirm").on("click", function () {
        if(store_checked_id) {
            if(is_other_doc_view){
              var page_type_no = 3;
            }else{
              var page_type_no = 1;
            }
            var url = "<?php echo $delete_selected_files; ?>";
        
            $.ajax({
                url: url,
                type: "POST",
                data: { docs_ids: store_checked_id, page_type_no:page_type_no} ,
                beforeSend: function () {
                    $('#docs_selected_delete_modal .confirm').attr('disabled', 'disabled');
                    $('#docs_selected_delete_modal .delete-docs-btn-loader').show();
                    $("#docs_selected_delete_modal .delete-close").attr('disabled', 'disabled');
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (returnData) {
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                            }, 1500);
                        } else {
                            show_stack('error',returnData.msg_string);
                        }
                        $("#docs_selected_delete_modal").modal('hide');
                    } else {
                         show_stack('error','Server encounter an error');
                    }

                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $('#docs_selected_delete_modal .confirm').removeAttr("disabled");
                    $('#docs_selected_delete_modal .delete-docs-btn-loader').hide();
                    $('#docs_selected_delete_modal .delete-close').removeAttr("disabled");
                    waitingDialog.hide();
                }
            });
        }else{
            show_stack('error','Please select documents');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }
    });

    //on edit icon click on folder listing
    $('body').on('click', '.edit-doc-listing', function() {
      $this = $(this);
      var doc_id = $this.attr("data-id");
      if($.isNumeric(doc_id)){
          get_edit_details(doc_id);
      }else{
        show_stack('error','Invalid document id');
      }
      
    });

    //on edit folder icon click get folder details
    function get_edit_details(doc_id){
      if(doc_id){
        var url = "<?php echo $get_folder_name; ?>";
        $.ajax({
          url: url,
          type: "POST",
          data: {doc_id: doc_id},
          beforeSend: function () {
              waitingDialog.show('Please Wait...');
          },
          success: function (returnData) {
              if (returnData.is_success && returnData.response) {
                var data = returnData.response;
                $("#new_folder_modal .modal-title").text('Edit Folder');
                $("#new_folder_modal #folder_name").val(data.name);
                $("#new_folder_modal #create_folder_submit").attr('name','edit_folder_submit');
                $('<input>').attr({
                        type: 'hidden',
                        id: 'edit_doc_id',
                        class: 'edit_doc_id',
                        name: 'edit_doc_id',
                        value: doc_id
                    }).appendTo('#new_folder_modal #form_modal_create_folder');
                $("#new_folder_modal").modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
                $("#body").addClass("modal-open-custom");
              }else {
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
          show_stack('error','Folder has been not found');
      }
    }

     //on modal popup close clear fileds
    function reset_field_val(){
      $('#form_modal_create_folder').trigger("reset");
      $("#form_modal_create_folder").validate().resetForm();
      $('#form_modal_create_folder input[type="text"]').val('');
      $('#form_modal_create_folder input[type="hidden"]').val('');
      $('#form_modal_create_folder #edit_doc_id').remove();
      $("#new_folder_modal .modal-title").text('Create New Folder');
      $("#new_folder_modal #create_folder_submit").attr('name','create_folder_submit');
      $("#new_folder_modal #folder_name").removeClass("error");
    }

    //on click move button
    //Global slug
    var globalSlug = null;
    var datacss = 0;
    var finalUrl = '';
    var alreadySelect = '';
    var updatedProjectId = null;

    $("#move-all-docs").click(function(){
        $.each($("input[name='case']:checked"), function(){            
            get_move_checked_id.push($(this).val());
        });
        store_move_cheked_id = get_move_checked_id.join(", ");
        // console.log('store_move_cheked_id', store_move_cheked_id);

        if(store_move_cheked_id.length === 0){
            show_stack('error','Please select documents');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }else if(store_move_cheked_id.length > 0){
            let dataId = null;
            if(is_other_doc_view){
              var page_type_no = 3;
                dataId = 'documents/ndocs/';
                finalUrl = 'documents/ndocs/';
            }else{
                var page_type_no = 1;
                dataId = 'documents/project-documents/';
            }

            if(dataId){
                //Ajax call to set dynamic popup data
                globalSlug = dataId;
                var url = "<?php echo $move_doc_url; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: { doc_slug: dataId, page_type: page_type, page_type_no: page_type_no, pro_id: pro_id } ,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        let storeFolderArr = returnData.response;
                        
                        passId = passId + 1;
                        if (returnData) {
                            if (returnData.is_success) {
                                var htmlData = '<div class="col-md-12" id="mainDivId'+passId+'">';
                                $.each(storeFolderArr, function (key, val) {
                                    htmlData += `<lable data-id='${val.slug}' title='${val.name}' class='main-docs-click text-blue doc-title-display add_new_folders' value='${val.slug}' style='cursor: pointer;'><i id='folder${val.slug}${passId}' class='icon-folder4' style='padding-right:5px;'></i>${val.name}</lable> <br/>`;
                                });
                                htmlData += '</div>';
                                $('#docs_selected_move_modal .modal-dialog .modal-content .modal-body').append(htmlData); //append dynamic folder structure
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                        } else {
                            show_stack('error','Server encounter an error');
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
                show_stack('error','No any parent folder to move document');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1500);
                return false;
            }

            //document selected to open move popup box
            $("#docs_selected_move_modal").modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
        }
    });
    
    //on click plus button to get selected folder record.
    $(document).on('click', '.add_new_folders', function ( e ) { 
        let docSlug = $(this).attr("data-id"); //get selected folder data
        let getSelectedFolder = document.getElementById("folder"+docSlug+passId); //get previous folder icon
        getSelectedFolder.classList.remove("icon-folder4");
        getSelectedFolder.classList.add("icon-folder-open"); //add class to disabled div or all folders

        if(pastId == passId){
            let pastSelectedFolder = document.getElementById("folder"+alreadySelect+pastId); //get previous folder icon
            pastSelectedFolder.classList.remove("icon-folder-open"); //add class to disabled div or all folders
            pastSelectedFolder.classList.add("icon-folder4");
            alreadySelect = docSlug;
        }else{
            pastId = pastId + 1;
            alreadySelect = docSlug;
        }
        let passSlash = "/";
        let newProjectSlug = globalSlug.concat(docSlug).concat(passSlash); //create project new slug
        finalUrl = globalSlug.concat(docSlug).concat(passSlash); //create project new slug

        if(!docSlug){
            $("#dropdown-err-"+passId).html("please select folder");
            return false;
        }else{
            $("#dropdown-err-"+passId).hide(); //hide selection error

            if(is_other_doc_view){
              var page_type_no = 3;
            }else{
              var page_type_no = 1;
            }

            var url = "<?php echo $move_doc_url; ?>"; //move doc url
            $.ajax({
                url: url,
                type: "POST",
                data: { doc_slug: newProjectSlug, page_type: page_type, page_type_no: page_type_no, pro_id: pro_id } ,
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    let storeFolderArr = returnData.response;
                    if(storeFolderArr.length !== 0){
                        updatedProjectId = storeFolderArr[0].pro_id; //Get Project Destination Project Id                        
                    }
                    if(storeFolderArr){
                        if (returnData) {
                            if (returnData.is_success) {
                                docSlugPrevious = null;
                                let addClass = document.getElementById("mainDivId"+passId); //get previous div id
                                addClass.classList.remove("add-main-div-folder-div-visible");
                                addClass.classList.add("add-main-div-folder-div"); //add class to disabled div or all folders

                                passId = passId + 1; //set id ++
                                globalSlug = newProjectSlug; //set new global slug
                                datacss = datacss + 10; //class value++

                                //Create dynamic folder menu
                                var htmlData = '<hr id="rowHrId'+passId+'" class="dynamic_hr"><div class="col-md-12" id="mainDivId'+passId+'" style="margin-left: '+datacss+'px;">';
                                htmlData += '<div class="col-md-4">';

                                $.each(storeFolderArr, function (key, val) {
                                    htmlData += `<lable data-id='${val.slug}' title='${val.name}' class='main-docs-click text-blue doc-title-display add_new_folders' value='${val.slug}' style='cursor: pointer;'><i id='folder${val.slug}${passId}' class='icon-folder4' style='padding-right:5px; cursor: pointer;'></i>${val.name}</lable> <br />`;
                                });

                                htmlData += '</div><div class="col-md-1"><span data-id="'+docSlug+'" class="icon-arrow-up52 minus_new_folders move-doc-minus-dropdown" id="dropdown-span-'+passId+'"></span></div> </div>';
                                $('#docs_selected_move_modal .modal-dialog .modal-content .modal-body').append(htmlData);
                            } else {
                                show_stack('error',returnData.msg_string);
                                setTimeout(function() {
                                    $('.alert-styled-left').fadeOut('slow');
                                }, 2000 );
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                        }
                    }else{
                        show_stack('error','No any parent folder to move document');
                        setTimeout(function() {
                            $('.alert-styled-left').fadeOut('slow');
                        }, 1500);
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

    });

    //onlick minus button to remove last row
    $(document).on('click', '.minus_new_folders', function ( e ) {
        $("#mainDivId"+passId).remove(); //remove main div
        $("#rowHrId"+passId).remove(); //remove main div
        let docSlug = $(this).attr("data-id"); //get selected folder data
        
        if(passId == pastId){
            pastId = pastId - 2;
        }else{
            pastId = pastId - 1;
        }
        passId = passId - 1; //one amount -- from pass id
        
        let passSlash = "/";
        let deletedSlug = docSlug.concat(passSlash); //delete old slug
        let newPastSlue = globalSlug.replace(deletedSlug, ''); //create new slug of old sug as it is
        globalSlug = newPastSlue.trim(); //trim new slug
        finalUrl = globalSlug; //set pass url

        let addClass = document.getElementById("mainDivId"+passId); //enabled folder and files
        addClass.classList.remove("add-main-div-folder-div");
        addClass.classList.add("add-main-div-folder-div-visible");

        let getSelectedFolder = document.getElementById("folder"+docSlug+passId); //get previous folder icon
        getSelectedFolder.classList.remove("icon-folder-open"); //add previous folder icon
        getSelectedFolder.classList.add("icon-folder4"); //add new folder icon
    }); 

    $(document).on('hidden.bs.modal', '#docs_selected_move_modal', function (e) {
        get_move_checked_id = [];
        store_move_cheked_id = [];
    });

    //on click move button to get selected id and slugs
    $("#docs_selected_move_modal button.confirm").on("click", function () {
        if(!finalUrl){
            show_stack('error','Please select any folder to move file');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }

        if(store_move_cheked_id) {
            if(is_other_doc_view){
              var page_type_no = 3;
            }else{
              var page_type_no = 1;
            }
            
            var url = "<?php echo $move_selected_files; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: { docs_ids: store_move_cheked_id, page_type_no:page_type_no, slug: finalUrl, folderSlug: alreadySelect, destinationProId: updatedProjectId} ,
                beforeSend: function () {
                    $('#docs_selected_move_modal .confirm').attr('disabled', 'disabled');
                    $('#docs_selected_move_modal .delete-docs-btn-loader').show();
                    $("#docs_selected_move_modal .delete-close").attr('disabled', 'disabled');
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (returnData) {
                        if (returnData.is_success) {
                            show_stack('success',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                            }, 1500);
                        } else {
                            show_stack('error',returnData.msg_string);
                            setTimeout(function () {
                              location.reload();
                              waitingDialog.hide();
                            }, 3000);
                        }
                        $("#docs_selected_move_modal").modal('hide');
                    } else {
                        show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $('#docs_selected_move_modal .confirm').removeAttr("disabled");
                    $('#docs_selected_move_modal .delete-docs-btn-loader').hide();
                    $('#docs_selected_move_modal .delete-close').removeAttr("disabled");
                    waitingDialog.hide();
                }
            });
        }else{
            show_stack('error','Please select documents');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }
    });

    //on cancel button click to reload popup
    $('.move-close').on("click", function(){
        location.reload();
    });

});  
</script>

<script type="text/javascript">
    // Dropzone.autoDiscover = false;
    // var myDropzone = new Dropzone(".dropzone");
    // Dropzone.options.myDropzone = {
    //   uploadMultiple: true,
    // };  

$( document ).ready(function() {   
    //Drag and drop file upload using submit button
    Dropzone.autoDiscover = false;
    var myDropzone = new Dropzone('#upload-drag-files', {       
        paramName: "doc_file",
        dictDefaultMessage: 'Drop files here or CLICK to upload',
        maxFilesize: 1000.0, 
        maxFiles: 1000,
        parallelUploads: 10000,
        uploadMultiple: true,
        autoProcessQueue: false,
        addRemoveLinks: true,
        createImageThumbnails: true,
        thumbnailWidth: 120,
        thumbnailHeight: 120,
        success: function(file, response){
          var response = jQuery.parseJSON(response);
            if(response.is_success){
              $('#doc_file_drag_drop_upload_modal').modal('toggle');
                show_stack('success',response.msg_string);
                setTimeout(function () {
                  location.reload();
                }, 2000);
            }else{
              show_stack('error',response.msg_string);
            }

            $('#doc_file_drag_drop_upload_modal #upload_drag_file_submit').removeAttr("disabled");
            $("#doc_file_drag_drop_upload_modal .downbtn").removeAttr("disabled");
            $('#doc_file_drag_drop_upload_modal .spinner').hide();
            waitingDialog.hide();
        },
    });

    //Before form submit add form data
    myDropzone.on("sending", function (file, xhr, formData) {
      formData.append("pro_id", pro_id);
      formData.append("loc_path", loc_path);
      formData.append("upload_file_submit", true);
      if(page_type === "other_page"){
          formData.append("other_doc", true);
      }
    });

    //On submit button click upload multiple files
    $('#doc_file_drag_drop_upload_modal #upload_drag_file_submit').on('click', function () {
        if (myDropzone.files != "") {
          $('#doc_file_drag_drop_upload_modal #upload_drag_file_submit').attr('disabled', 'disabled');
          $("#doc_file_drag_drop_upload_modal .downbtn").attr('disabled', 'disabled');
          $('#doc_file_drag_drop_upload_modal .spinner').show();
          waitingDialog.show('Please Wait...');
          myDropzone.processQueue();
        }else{
            show_stack('error',"Please add documents for uploading");
            setTimeout(function () {
              $(".alert.bg-danger.alert-styled-left.alert-important").remove();
            }, 2000);
        }
    });

    //On close drag and drop modal
    $(document).on('hidden.bs.modal', '#doc_file_drag_drop_upload_modal', function (e) {
        myDropzone.removeAllFiles();
    });
});    

  /*Dropzone.options.myDropzone = {
    // The setting up of the dropzone
    init: function() {
        var myDropzone = this;
        // First change the button to actually tell Dropzone to process the queue.
        $("#doc_file_drag_drop_upload_modal #upload_drag_file_submit").on("click", function(e) {
            // Make sure that the form isn't actually being sent.
            e.preventDefault();
            e.stopPropagation();
            
            if (myDropzone.files != "") {
                myDropzone.processQueue();
            } else {
                $("#upload-drag-files").submit();
            }

        });

        // on add file
        this.on("addedfile", function(file) {
            console.log("addedfile",  file);
        });
        // on error
        this.on("error", function(file, response) {
            console.log("error ", response);
        });
        // on start
        this.on("sendingmultiple", function(file) {
             console.log("sendingmultiple", file);
        });
        // on success
        this.on("successmultiple", function(file, response) {
            // submit form
            console.log("successmultiple",response);
            $("#upload-drag-files").submit();
        });
    }
  }; */     
</script>