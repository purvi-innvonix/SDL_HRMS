<style type="text/css">
    .panel-group{
        margin-bottom:0;
    }
    .validation-error {
            color: red;
            margin-top: 5px;
        }
</style>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 panel-bg">
    <h4>Role Privilege Information</h4>
    <hr>
<?php echo form_error('upriv_groups[]');

$privilege_list = $this->auth->get_all_privileges();

if (isset($privilege_list) && !empty($privilege_list) && count($privilege_list) > 0) {
     
	foreach ($privilege_list as $key => $value) {    
        $view_info =$value["view_info"];
        $insert_info =$value["insert_info"];
        $update_info =$value["update_info"];
        $delete_info =$value["delete_info"];
		$id = $value["upriv_id"];
		$title = $value["upriv_title"];
		if (isset($value["children"]) && !empty($value["children"])) {  
			?>
            <div class="panel-group panel-group-control parent" data-id="<?php echo $id; ?>">
                <div class="panel panel-default">
                    <div class="panel-heading parent-panel">
                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                <h5 class="panel-title">
                                    <a class="collapsed" data-toggle="collapse" href="#<?php echo $id; ?>">
                                        <?php echo $title; ?>
                                    </a>
                                </h5>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 upriv_parent">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_view; ?>]" value="<?php echo $can_view; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_view)) ? "checked='checked'" : NULL); ?>
                                                      />View</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_add; ?>]" value="<?php echo $can_add; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_add)) ? "checked='checked'" : NULL); ?>
                                                      />Insert</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_update; ?>]" value="<?php echo $can_update; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_update)) ? "checked='checked'" : NULL); ?>
                                                      />Update</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_delete; ?>]" value="<?php echo $can_delete; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_delete)) ? "checked='checked'" : NULL); ?>
                                                      />Delete</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="<?php echo $id; ?>" class="panel-collapse collapse">
                        <div class="panel-body">
                            <?php display_group_child_node($value["children"], $privilege_data);
                         
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
} else {
			?>
            <!-- Modal markup -->
            <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true" >
            
                <form id="editModalsubmit" method="post" class="form-horizontal editModalsubmit" autocomplete="on">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel"></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                    <div class="form-group">
                                        <label for="view_info"><b>View Info</b></label>
                                        <!-- <input type="text" class="form-control" id="view_info" required='' value=""> -->
                                        <textarea class="form-control role_previlege_info" name="view_info1" id="view_info1"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="insert_info"><b>Insert Info</b></label>
                                        <!-- <input type="text" class="form-control" id="insert_info"  value="">  -->
                                        <textarea class="form-control role_previlege_info" name="insert_info1" id="insert_info1"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="update_info"><b>Update Info</b></label>
                                        <!-- <input type="text" class="form-control" id="update_info"  value=""> -->
                                        <textarea class="form-control role_previlege_info" name="update_info1" id="update_info1"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="delete_info"><b>Delete Info</b></label>
                                        <!-- <input type="text" class="form-control" id="delete_info"  value=""> -->
                                        <textarea class="form-control role_previlege_info" name="delete_info1" id="delete_info1"  value=""></textarea>
                                    </div>
                                    <input type="hidden" name="editdata" id="editdata" value="">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal fade" id="childeditModal" tabindex="-1" role="dialog" aria-labelledby="childeditModalLabel" aria-hidden="true">
                <form id="childeditModalsubmit" method="post" class="form-horizontal childeditModalsubmit" autocomplete="on">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="childeditModalLabel"></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                    <div class="form-group">
                                        <label for="view_info"><b>View Info</b></label>
                                        <!-- <input type="text" class="form-control" id="view_info1"  value=""> -->
                                        <textarea class="form-control role_previlege_info" name="view_info_child" id="view_info_child"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="insert_info"><b>Insert Info</b></label>
                                        <!-- <input type="text" class="form-control" id="insert_info1"  value="">  -->
                                        <textarea class="form-control role_previlege_info" name="insert_info_child" id="insert_info_child"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="update_info"><b>Update Info</b></label>
                                        <!-- <input type="text" class="form-control" id="update_info1"  value=""> -->
                                        <textarea class="form-control role_previlege_info" name="update_info_child" id="update_info_child"  value=""></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="delete_info"><b>Delete Info</b></label>
                                        <!-- <input type="text" class="form-control" id="delete_info1"  value=""> -->
                                        <textarea class="form-control role_previlege_info" name="delete_info_child" id="delete_info_child"  value=""></textarea>
                                        
                                    </div>
                                    <input type="hidden" name="editdatachild" id="editdatachild" value="">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="panel-group" data-id="<?php echo $id; ?>">
                <div class = "panel panel-default" >
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                <h5 class="panel-title">
                                    <?php echo $title; ?>
                        	        <span title='Edit' data-target="#editModal" data-toggle="modal" id="editmodeldata" data-id="<?php echo $id; ?>" class='edit-button'><i class='icon-pencil7 theme-color font-lg'></i></span>
                                </h5>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 upriv_parent ">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_view; ?>]" value="<?php echo $can_view; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_view)) ? "checked='checked'" : NULL); ?>
                                            />View </label>
                                            <span  data-popup="popover" class="icon-info22" data-html="true" data-placement="right" data-trigger="hover" title="<b>View Information</b>" data-content="<div class='popover-content'><p><?php echo htmlspecialchars($view_info) ?></p></div>"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_add; ?>]" value="<?php echo $can_add; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_add)) ? "checked='checked'" : NULL); ?>
                                                      />Insert</label>

                                            <span data-popup="popover" class="icon-info22" title="<b>Insert Information</b>" data-html="true" data-placement="right" data-trigger="hover" data-content="<?php echo htmlspecialchars($insert_info) ?>"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_update; ?>]" value="<?php echo $can_update; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_update)) ? "checked='checked'" : NULL); ?>
                                                      />Update</label>
                                            <span data-popup="popover" class="icon-info22" title="<b>Update Information</b>" data-html="true" data-placement="right" data-trigger="hover" data-content="<?php echo htmlspecialchars($update_info) ?>'"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_delete; ?>]" value="<?php echo $can_delete; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_delete)) ? "checked='checked'" : NULL); ?>
                                                      />Delete</label>
                                                      <span data-popup="popover" class="icon-info22" title="<b>Delete Information</b>" data-html="true" data-placement="top" data-trigger="hover" data-content="<?php echo htmlspecialchars($delete_info) ?>'"><span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
}
	}
	?>
    <div class = "panel panel-default">
        <div class = "panel-body">
        </div>
    </div>
    <?php
} else {
	?>
    <div class = "panel panel-default">
        <div class = "panel-body">
            privilege has been not found.
        </div>
    </div>
    <?php
}
?>
<?php
$privilage_url = base_url() . "Group/set_privilege_data"; // parent and child edit save data url 
$privilage_url_get = base_url() . "Group/get_privilege_data"; // parent and child edit get data url 
?>
  </div>
    
<!-- JavaScript for form submission -->
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script>
 /**New code added for updating the user privilages */
$( document ).ready(function() {
    initializeCKEditor();
    $('[data-popup="popover"]').popover({
        container: 'body',
        placement: 'bottom',
        template: '<div class="popover" style="max-width: 350px !important; width: auto;" role="tooltip"><div class="arrow"></div><h3 class="popover-title"></h3><div class="popover-content"></div></div>'
    });
});
// CKEDITOR.initialize function called here
function initializeCKEditor() {
        var areas = Array('view_info1', 'insert_info1','update_info1','delete_info1','view_info_child','insert_info_child','update_info_child','delete_info_child');
        $.each(areas, function (i, area) {
        CKEDITOR.replace(area, {
            allowedContent: true,
            removeFormatAttributes: '',
            toolbarGroups: [
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'align' ] },
                { name: 'insert', groups: [ 'insert' ] },
                { name: 'styles', groups: [ 'styles' ] }
            ],
            removeButtons: 'Source,Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Form,Checkbox,Radio,TextField,CopyFormatting,RemoveFormat,Strike,Subscript,Superscript,Textarea,Select,Button,ImageButton,HiddenField,Blockquote,CreateDiv,Outdent,Indent,Language,Link,Image,Flash,Unlink,Anchor,Table,Smiley,SpecialChar,PageBreak,Iframe,FontSize,Font,Styles,TextColor,ShowBlocks,Maximize,About,BGColor'
        });
    });
}

// parent edit modal submit form
$("#editModalsubmit").submit(function(e){
     e.preventDefault();
            CKEDITOR.instances.view_info1.updateElement();
            CKEDITOR.instances.insert_info1.updateElement();
            CKEDITOR.instances.update_info1.updateElement();
            CKEDITOR.instances.delete_info1.updateElement();
            var data_id = $("#editdata").val(); 
            var view_info = $("#view_info1").val();
            var insert_info = $("#insert_info1").val();
            var update_info = $("#update_info1").val();
            var delete_info = $("#delete_info1").val();

            var url = "<?php echo $privilage_url; ?>";

            // Remove existing validation error messages for each field
            $('#cke_view_info1').next('.validation-error').remove();
            $('#cke_insert_info1').next('.validation-error').remove();
            $('#cke_update_info1').next('.validation-error').remove();
            $('#cke_delete_info1').next('.validation-error').remove();

            var isValid = true;

            // Frontend validation
            if ($('#view_info1').val().trim() === '') {
                $('#cke_view_info1').after('<div class="validation-error">Please fill view info</div>');
                isValid = false;
            }

            if ($('#insert_info1').val().trim() === '') {
                $('#cke_insert_info1').after('<div class="validation-error">Please fill insert info</div>');
                isValid = false;
            }

            if ($('#update_info1').val().trim() === '') {
                $('#cke_update_info1').after('<div class="validation-error">Please fill update info</div>');
                isValid = false;
            }

            if ($('#delete_info1').val().trim() === '') {
                $('#cke_delete_info1').after('<div class="validation-error">Please fill delete info</div>');
                isValid = false;
            }

            // If any field is invalid, prevent form submission
            if (!isValid) {
                return;
            }
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                view_info: view_info,
                insert_info: insert_info,
                update_info: update_info,
                delete_info: delete_info,
                data_id: data_id
            },
            success: function(response) {
                if (response.is_success) {
                    $("#editModal").modal('hide');
                    show_stack('success','Successfully updated information');
                    setTimeout(function() {
                        $('.alert.bg-success').fadeOut('slow', function() {
                            $(this).remove();
                        });
                    }, 3000);
                    $('#view_info1').val('');
                    $('#insert_info1').val('');
                    $('#update_info1').val('');
                    $('#delete_info1').val('');

                    location.reload();
                }else{
                    show_stack('error',response.msg_string);
                }
            }
        });
})

// child edit modal submit form
$('#childeditModalsubmit').submit(function(e) {
    e.preventDefault();
            // ckeditor data update
            CKEDITOR.instances.view_info_child.updateElement();
            CKEDITOR.instances.insert_info_child.updateElement();
            CKEDITOR.instances.update_info_child.updateElement();
            CKEDITOR.instances.delete_info_child.updateElement();
            // ckeditor get data 
            var data_id = $("#editdatachild").val();
            var view_info = $('#view_info_child').val();
            var insert_info = $('#insert_info_child').val();
            var update_info = $('#update_info_child').val();
            var delete_info = $('#delete_info_child').val();
            var url = "<?php echo $privilage_url; ?>";

            $('#cke_view_info_child').next('.validation-error').remove();
            $('#cke_insert_info_child').next('.validation-error').remove();
            $('#cke_update_info_child').next('.validation-error').remove();
            $('#cke_delete_info_child').next('.validation-error').remove();

            var isValid = true;

            // Frontend validation
            if ($('#view_info_child').val().trim() === '') {
                $('#cke_view_info_child').after('<div class="validation-error">Please Fill the view info</div>');
                isValid = false;
            }

            if ($('#insert_info_child').val().trim() === '') {
                $('#cke_insert_info_child').after('<div class="validation-error">Please Fill the insert info</div>');
                isValid = false;
            }

            if ($('#update_info_child').val().trim() === '') {
                $('#cke_update_info_child').after('<div class="validation-error">Please Fill the update info</div>');
                isValid = false;
            }

            if ($('#delete_info_child').val().trim() === '') {
                $('#cke_delete_info_child').after('<div class="validation-error">Please Fill the delete info</div>');
                isValid = false;
            }

            // If any field is invalid, prevent form submission
            if (!isValid) {
                return;
            }
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                view_info: view_info,
                insert_info: insert_info,
                update_info: update_info,
                delete_info: delete_info,
                data_id: data_id
            },
            success: function(response) {
                if (response.is_success) {
                    $("#childeditModal").modal('hide');
                    show_stack('success','Successfully updated information');
                    setTimeout(function() {
                        $('.alert.bg-success').fadeOut('slow', function() {
                            $(this).remove();
                        });
                    }, 3000);
                    $('#view_info_child').val('');
                    $('#insert_info_child').val('');
                    $('#update_info_child').val('');    
                    $('#delete_info_child').val('');

                    location.reload();
                }else{
                    show_stack('error',response.msg_string);
                }
            }
        });
});

//parent modal button click
$(".edit-button").click(function(){
        var data_id = $(this).attr("data-id");
        var set =  $("#editdata").val(data_id);
        var url = "<?php echo $privilage_url_get; ?>";
        $.ajax({
           url: url,
           type: 'POST',
           data:{data_id: data_id},
           success: function(response) {
               if (response.is_success) {
                    var insert_info = response.response.insert_info;
                    var delete_info = response.response.delete_info;
                    var update_info = response.response.update_info;
                    var view_info = response.response.view_info;
                    var title = response.response.upriv_title;
                
                    $('#editModalLabel').text(title);
                    CKEDITOR.instances.view_info1.setData(view_info);
                    CKEDITOR.instances.insert_info1.setData(insert_info);
                    CKEDITOR.instances.update_info1.setData(update_info);
                    CKEDITOR.instances.delete_info1.setData(delete_info);
                } else { 
                    show_stack('error',"failed to update information");
                    location.reload();
                }
           },
           error: function(xhr, status, error) {
               console.log(error);
           }
       })
});

//Child modal buttom click
$(".edit-buttonchild").click(function(){
    
        var data_id = $(this).attr("data-id") 
        var set =  $("#editdatachild").val(data_id);
        var url = "<?php echo $privilage_url_get; ?>";
      
        $.ajax({
           url: url,
           type: 'POST',
           data: {data_id: data_id},
           success: function(response) {
               if (response.is_success) {

                var insert_info = response.response.insert_info;
                var delete_info = response.response.delete_info;
                var update_info = response.response.update_info;
                var view_info = response.response.view_info;
                var title = response.response.upriv_title;
                
                $('#childeditModalLabel').text(title);
                CKEDITOR.instances.view_info_child.setData(view_info);
                    CKEDITOR.instances.insert_info_child.setData(insert_info);
                    CKEDITOR.instances.update_info_child.setData(update_info);
                    CKEDITOR.instances.delete_info_child.setData(delete_info);
                } else { 
                    show_stack('error',"failed to update information");
                    location.reload();
                }
           },
           error: function(xhr, status, error) {
               console.log(error);
           }
       })
});
</script>
