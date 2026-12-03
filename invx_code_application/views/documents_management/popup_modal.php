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
    $file_put = $cnt_base_url."file_put/";
    $file_upload_post = $cnt_base_url."file_upload_post/";
    $drag_file_upload = $cnt_base_url."drag_file_upload/";
    $drag_file_upload_button = $cnt_base_url."drag_file_upload_button/";
    $folderNameExists = $cnt_base_url."folderNameExists/";
    $fileNameExists = $cnt_base_url."fileNameExists/";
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
                        <label for="name" class="control-label text-bold" id="folder_name_label">Folder Name<span class="require-sym">*</span> </label>
                        <div class="input-group" id="folder_name_input_wrap">
                            <input type="text" name="folder_name" class="form-control" id="folder_name" placeholder="Folder Name" autofocus>
                            <span class="input-group-addon" id="file_ext_addon" style="display:none;"></span>
                        </div>
                        <input type="hidden" name="file_extension" id="file_extension" value="">
                        <input type="hidden" name="edit_doc_type" id="edit_doc_type" value="0">
                        <small class="help-block text-muted" id="file_ext_help" style="display:none;">File type/extension cannot be changed.</small>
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

<style>
#docs_selected_move_modal .modal-dialog { width: 680px; max-width: 94%; }
#docs_selected_move_modal .modal-content { border-radius: 8px; }
#docs_selected_move_modal .modal-header { border-bottom: 1px solid #e6e6e6; padding: 16px 20px 12px; }
#docs_selected_move_modal .modal-title { font-size: 18px; font-weight: 600; color: #333; }
#docs_selected_move_modal .move-docs-subtitle { margin: 0 0 0; color: #777; font-size: 13px; }
#docs_selected_move_modal .modal-body { padding: 16px 20px; }
#docs_selected_move_modal .move-docs-location,
#docs_selected_move_modal .move-docs-destination {
    background: #f3f8fb;
    border: 1px solid #d7e8ef;
    border-radius: 8px;
    padding: 12px 14px;
}
#docs_selected_move_modal .move-docs-location-label,
#docs_selected_move_modal .move-docs-dest-label { color: #6b7c85; font-size: 12px; margin-bottom: 4px; }
#docs_selected_move_modal .move-docs-location-label i,
#docs_selected_move_modal .move-folder-icon,
#docs_selected_move_modal .move-docs-destination > i { color: #007bffdb; }
#docs_selected_move_modal .move-docs-location-path,
#docs_selected_move_modal #move-destination-path { color: #333; font-weight: 600; }
#docs_selected_move_modal .move-docs-search { position: relative; margin: 12px 0; }
#docs_selected_move_modal .move-docs-search i { position: absolute; left: 12px; top: 11px; color: #999; }
#docs_selected_move_modal .move-docs-search input {
    width: 100%;
    height: 38px;
    border: 1px solid #d9d9d9;
    border-radius: 8px;
    padding: 6px 12px 6px 34px;
}
#docs_selected_move_modal .move-docs-tree {
    border: 1px solid #e6e6e6;
    border-radius: 8px;
    max-height: 320px;
    min-height: 72px;
    overflow: auto;
    padding: 6px 0;
    scrollbar-width: thin;
    scrollbar-color: #c5c5c5 transparent;
}
#docs_selected_move_modal .move-docs-tree::-webkit-scrollbar {
    width: 6px;
}
#docs_selected_move_modal .move-docs-tree::-webkit-scrollbar-track {
    background: transparent;
}
#docs_selected_move_modal .move-docs-tree::-webkit-scrollbar-thumb {
    background: #c5c5c5;
    border-radius: 6px;
}
#docs_selected_move_modal .move-docs-empty {
    padding: 24px 12px;
    text-align: center;
    color: #777;
}
#docs_selected_move_modal .move-folder-children { margin-left: 22px; border-left: 1px solid #e6eef2; }
#docs_selected_move_modal .move-folder-row {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    cursor: pointer;
}
#docs_selected_move_modal .move-folder-row.is-selected { background: #e8f4f8; }
#docs_selected_move_modal .move-folder-toggle {
    border: 0;
    background: transparent;
    width: 22px;
    height: 22px;
    color: #7a8a92;
    padding: 0;
}
#docs_selected_move_modal .move-folder-toggle.is-empty { visibility: hidden; }
#docs_selected_move_modal .move-folder-label { flex: 1; color: #333; }
#docs_selected_move_modal .move-folder-icon { padding-right: 6px; }
#docs_selected_move_modal .move-folder-check { display: none; color: #007bffdb; }
#docs_selected_move_modal .move-folder-row.is-selected .move-folder-check { display: inline-block; }
#docs_selected_move_modal .move-docs-destination { margin-top: 12px; display: flex; gap: 10px; align-items: center; }
#docs_selected_move_modal .move-docs-destination > i { font-size: 18px; }
#docs_selected_move_modal .modal-footer { border-top: 1px solid #eee; padding-top: 10px;}
#docs_selected_move_modal .move-close { background: #fff; border: 1px solid #d0d0d0; color: #444; }
#docs_selected_move_modal .confirm:disabled { opacity: 0.55; cursor: not-allowed; }
</style>

<!-- Move selected document modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="docs_selected_move_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Move Documents</h4>
                <p class="move-docs-subtitle">Select a destination folder</p>
            </div>
            <div class="modal-body">
                <div class="move-docs-location">
                    <div class="move-docs-location-label"><i class="icon-location3"></i> Current folder location</div>
                    <div class="move-docs-location-path" id="move-current-location"></div>
                </div>
                <div class="move-docs-search">
                    <i class="icon-search4"></i>
                    <input type="text" id="move-folder-search" placeholder="Search folders..." autocomplete="off">
                </div>
                <div class="move-docs-tree" id="dropdown_menu_move">
                    <div class="move-docs-empty" id="move-folder-empty" style="display:none;">No document found</div>
                </div>
                <div class="move-docs-destination">
                    <i class="icon-folder4"></i>
                    <div>
                        <div class="move-docs-dest-label">Destination folder</div>
                        <div id="move-destination-path">Select a folder</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn move-close" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn theme-bg-color confirm" disabled><i style="display:none;" class="icon-spinner4 spinner position-left delete-docs-btn-loader"></i>Move</button>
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
         // Skip folder-name uniqueness when renaming a file
         if ($("#form_modal_create_folder #edit_doc_type").val() == "1") {
            return true;
         }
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

    $.validator.addMethod("fileNameExists", function (value, element) {
         if ($("#form_modal_create_folder #edit_doc_type").val() != "1") {
            return true;
         }
         let success = true;
         var doc_id = $("#form_modal_create_folder #edit_doc_id").val();
         var extension = $("#form_modal_create_folder #file_extension").val() || '';
         $.ajax({
            url: "<?php echo isset($fileNameExists) ? $fileNameExists : ''; ?>",
            data: {"folder_name": value, "loc_path": loc_path, "doc_id": doc_id, "extension": extension},
            type: "POST",
            async:false,
            success: function (returnData) {
                if (returnData && returnData.is_success){
                   success = false;
                }
            },
         });
         return success;
    }, function(params, element) {
        var ext = $("#form_modal_create_folder #file_extension").val();
        return 'File name ' + $(element).val() + (ext ? '.' + ext : '') + ' already exists'
    });

    //Create new folder script with validation
    $(function() {
        $(".form_modal_create_folder").validate({
          onkeyup: false,
          rules: {
            folder_name:{
               required: true,
               folderNameExists: true,
               fileNameExists: true,
            },
          },
          messages: {
            folder_name:{
               required: "Please enter name",
            },
          },
          errorPlacement: function(error, element) {
            error.insertAfter($("#folder_name_input_wrap").length ? $("#folder_name_input_wrap") : element);
          },
          submitHandler: function(form) {
            var form_submit_name = $(form).find('#create_folder_submit').attr('name');
            var doc_id = $("#form_modal_create_folder #edit_doc_id").val();
            var edit_doc_type = $("#form_modal_create_folder #edit_doc_type").val();
              if(form_submit_name == "edit_file_submit" || edit_doc_type == "1"){
                  pass_url = '<?php echo isset($file_put) ? $file_put : $folder_put; ?>';
              }else if(form_submit_name == "edit_folder_submit"){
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
                      $('.new-fol-icon').hide();
                  },
                  success: function (returnData) {
                      if(returnData.is_success){
                          show_stack('success', returnData.msg_string);
                          $("#new_folder_modal").modal('hide');
                          reset_field_val();
                          if (typeof all_docs_list !== 'undefined' && all_docs_list) {
                              all_docs_list.ajax.reload(null, false);
                          } else if ($('#all_docs_list').length) {
                              $('#all_docs_list').DataTable().ajax.reload(null, false);
                          } else {
                              location.reload();
                          }
                          setTimeout(function() {
                              $('.alert-styled-left').fadeOut('slow', function(){ $(this).remove(); });
                          }, 2000);
                      }else{
                          show_stack('error', returnData.msg_string || 'Unable to save');
                      }
                  },
                  error: function () {
                      show_stack('error','Server encounter an error');
                  },
                  complete: function () {
                      $('#create_folder_submit').removeAttr('disabled');
                      $("#new_folder_modal .downbtn").removeAttr('disabled');
                      $('#crt-pass-btn-loader').hide();
                      $('.new-fol-icon').show();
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

    //on edit icon click on folder/file listing
    $('body').on('click', '.edit-doc-listing', function() {
      $this = $(this);
      var doc_id = $this.attr("data-id");
      if($.isNumeric(doc_id)){
          get_edit_details(doc_id);
      }else{
        show_stack('error','Invalid document id');
      }
      
    });

    //on edit folder/file icon click get details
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
                var docType = (typeof data.type !== 'undefined') ? parseInt(data.type, 10) : 0;
                reset_field_val();
                if (docType === 1) {
                  $("#new_folder_modal .modal-title").text('Edit File');
                  $("#folder_name_label").html('File Name<span class="require-sym">*</span>');
                  $("#folder_name").attr('placeholder', 'File Name');
                  $("#new_folder_modal #folder_name").val(data.name);
                  $("#new_folder_modal #edit_doc_type").val('1');
                  $("#new_folder_modal #file_extension").val(data.extension || '');
                  if (data.extension) {
                    $("#file_ext_addon").text('.' + data.extension).show();
                    $("#file_ext_help").show();
                  }
                  $("#new_folder_modal #create_folder_submit").attr('name','edit_file_submit');
                  $("#new_folder_modal #create_folder_submit").html('<i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i><i class="icon-plus3 new-fol-icon"></i>Update');
                } else {
                  $("#new_folder_modal .modal-title").text('Edit Folder');
                  $("#folder_name_label").html('Folder Name<span class="require-sym">*</span>');
                  $("#folder_name").attr('placeholder', 'Folder Name');
                  $("#new_folder_modal #folder_name").val(data.name);
                  $("#new_folder_modal #edit_doc_type").val('0');
                  $("#new_folder_modal #create_folder_submit").attr('name','edit_folder_submit');
                  $("#new_folder_modal #create_folder_submit").html('<i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i><i class="icon-plus3 new-fol-icon"></i>Update');
                }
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
          show_stack('error','Document has been not found');
      }
    }

     //on modal popup close clear fileds
    function reset_field_val(){
      $('#form_modal_create_folder').trigger("reset");
      if ($("#form_modal_create_folder").data('validator')) {
        $("#form_modal_create_folder").validate().resetForm();
      }
      $('#form_modal_create_folder input[type="text"]').val('');
      $('#form_modal_create_folder #edit_doc_id').remove();
      $("#new_folder_modal .modal-title").text('Create New Folder');
      $("#folder_name_label").html('Folder Name<span class="require-sym">*</span>');
      $("#folder_name").attr('placeholder', 'Folder Name');
      $("#new_folder_modal #create_folder_submit").attr('name','create_folder_submit');
      $("#new_folder_modal #create_folder_submit").html('<i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i><i class="icon-plus3 new-fol-icon"></i>Add');
      $("#new_folder_modal #folder_name").removeClass("error");
      $("#new_folder_modal #edit_doc_type").val('0');
      $("#new_folder_modal #file_extension").val('');
      $("#file_ext_addon").text('').hide();
      $("#file_ext_help").hide();
    }

    //on click move button
    //Global slug
    var globalSlug = null;
    var datacss = 0;
    var finalUrl = '';
    var alreadySelect = '';
    var updatedProjectId = null;

    function moveRootPath(){
        return is_other_doc_view ? 'documents/ndocs/' : 'documents/project-documents/';
    }

    function moveRootLabel(){
        return is_other_doc_view ? 'NDocs' : 'Project Documents';
    }

    function moveCurrentLocationText(){
        var names = [];
        $('#doc_all_bredcrumb li').each(function(){
            var text = $.trim($(this).text());
            if(text){
                names.push(text);
            }
        });
        return names.length ? names.join(' / ') : moveRootLabel();
    }


    function buildMoveNode(folder, parentPath){
        var path = parentPath + folder.slug + '/';
        var $node = $('<div class="move-folder-node"></div>');
        $node.attr({
            'data-slug': folder.slug,
            'data-path': path,
            'data-pro-id': folder.pro_id || ''
        });
        var $row = $('<div class="move-folder-row"></div>');
        var $toggle = $('<button type="button" class="move-folder-toggle" title="Expand"><i class="icon-arrow-right5"></i></button>');
        if (parseInt(folder.has_children, 10) !== 1) {
            $toggle.addClass('is-empty');
        }
        var $label = $('<span class="move-folder-label"></span>');
        $label.append('<i class="icon-folder4 move-folder-icon"></i>');
        $label.append($('<span class="move-folder-name"></span>').text(folder.name));
        $row.append($toggle, $label, '<i class="icon-checkmark2 move-folder-check"></i>');
        $node.append($row, $('<div class="move-folder-children" style="display:none;"></div>'));
        return $node;
    }

    function buildMoveRoot(){
        var $node = $('<div class="move-folder-node move-folder-root"></div>');
        $node.attr('data-path', moveRootPath());
        var $row = $('<div class="move-folder-row"></div>');
        var $toggle = $('<button type="button" class="move-folder-toggle" title="Expand"><i class="icon-arrow-down5"></i></button>');
        var $label = $('<span class="move-folder-label"></span>');
        $label.append('<i class="icon-folder4 move-folder-icon"></i>');
        $label.append($('<span class="move-folder-name"></span>').text(moveRootLabel()));
        $row.append($toggle, $label, '<i class="icon-checkmark2 move-folder-check"></i>');
        $node.append($row, $('<div class="move-folder-children"></div>'));
        return $node;
    }

    function loadMoveChildren($node){
        if($node.data('loaded')){
            return $.Deferred().resolve().promise();
        }
        var page_type_no = is_other_doc_view ? 3 : 1;
        return $.ajax({
            url: "<?php echo $move_doc_url; ?>",
            type: "POST",
            data: { doc_slug: $node.attr('data-path'), page_type: page_type, page_type_no: page_type_no, pro_id: pro_id }
        }).done(function(returnData){
            var $children = $node.children('.move-folder-children');
            $children.empty();
            var folders = (returnData && returnData.is_success && returnData.response) ? returnData.response : [];
            if(folders.length){
                $.each(folders, function(key, val){
                    $children.append(buildMoveNode(val, $node.attr('data-path')));
                });
            }else{
                $node.children('.move-folder-row').find('.move-folder-toggle').addClass('is-empty');
            }
            $node.data('loaded', true);
        }).fail(function(){
            show_stack('error','Server encounter an error');
        });
    }

    function resetMoveDialog(){
        finalUrl = '';
        alreadySelect = '';
        updatedProjectId = null;
        $('#dropdown_menu_move .move-folder-node').remove();
        $('#move-folder-empty').hide();
        $('#move-folder-search').val('');
        $('#move-destination-path').text('Select a folder');
        $('#move-current-location').text(moveCurrentLocationText());
        $('#docs_selected_move_modal .confirm').prop('disabled', true);
    }

    $("#move-all-docs").click(function(){
        get_move_checked_id = [];
        $.each($("input[name='case']:checked"), function(){
            get_move_checked_id.push($(this).val());
        });
        store_move_cheked_id = get_move_checked_id.join(", ");

        if(store_move_cheked_id.length === 0){
            show_stack('error','Please select documents');
            setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1500);
            return false;
        }

        globalSlug = moveRootPath();
        resetMoveDialog();
        var $root = buildMoveRoot();
        $('#dropdown_menu_move').append($root);
        loadMoveChildren($root);

        $("#docs_selected_move_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
    });

    $(document).on('click', '#docs_selected_move_modal .move-folder-toggle', function(e){
        e.stopPropagation();
        if($(this).hasClass('is-empty')){
            return;
        }
        var $node = $(this).closest('.move-folder-node');
        var $children = $node.children('.move-folder-children');
        var $icon = $(this).find('i');
        if($children.is(':visible')){
            $children.hide();
            $icon.removeClass('icon-arrow-down5').addClass('icon-arrow-right5');
            return;
        }
        loadMoveChildren($node).done(function(){
            if($node.children('.move-folder-children').children().length){
                $node.children('.move-folder-children').show();
                $icon.removeClass('icon-arrow-right5').addClass('icon-arrow-down5');
            }
        });
    });

    $(document).on('click', '#docs_selected_move_modal .move-folder-row', function(){
        var $node = $(this).closest('.move-folder-node');
        if(!$node.attr('data-slug')){
            $node.children('.move-folder-row').find('.move-folder-toggle').trigger('click');
            return;
        }
        $('#docs_selected_move_modal .move-folder-row').removeClass('is-selected');
        $(this).addClass('is-selected');
        alreadySelect = $node.attr('data-slug');
        finalUrl = $node.attr('data-path');
        updatedProjectId = $node.attr('data-pro-id') || null;
        var trail = [];
        $node.parents('.move-folder-node').each(function(){
            trail.unshift($(this).children('.move-folder-row').find('.move-folder-name').text());
        });
        trail.push($(this).find('.move-folder-name').text());
        $('#move-destination-path').text(trail.join(' / '));
        $('#docs_selected_move_modal .confirm').prop('disabled', false);
    });

    $(document).on('input', '#move-folder-search', function(){
        var query = $.trim($(this).val()).toLowerCase();
        $('#dropdown_menu_move .move-folder-node').show();
        if(!query){
            $('#move-folder-empty').hide();
            return;
        }
        $('#dropdown_menu_move .move-folder-node').each(function(){
            var name = $(this).children('.move-folder-row').find('.move-folder-name').text().toLowerCase();
            var childMatch = $(this).find('.move-folder-name').filter(function(){
                return $(this).text().toLowerCase().indexOf(query) !== -1;
            }).length > 0;
            $(this).toggle(name.indexOf(query) !== -1 || childMatch);
        });
        $('#move-folder-empty').toggle($('#dropdown_menu_move .move-folder-node:visible').length === 0);
    }); 

    $(document).on('hidden.bs.modal', '#docs_selected_move_modal', function (e) {
        get_move_checked_id = [];
        store_move_cheked_id = [];
    });

    //on click move button to get selected id and slugs
    $("#docs_selected_move_modal button.confirm").on("click", function () {
        if(!finalUrl || !alreadySelect){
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
                    $("#docs_selected_move_modal .move-close").attr('disabled', 'disabled');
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
                    $('#docs_selected_move_modal .move-close').removeAttr("disabled");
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

    $('.move-close').on("click", function(){
        resetMoveDialog();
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