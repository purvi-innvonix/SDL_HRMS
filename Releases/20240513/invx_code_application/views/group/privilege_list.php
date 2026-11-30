<style type="text/css">
    .panel-group{
        margin-bottom:0;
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
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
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
                                        <label for="view_info">View Info</label>
                                        <input type="text" class="form-control" id="view_info" required='' value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="insert_info">Insert Info</label>
                                        <input type="text" class="form-control" id="insert_info" required='' value=""> 
                                    </div>
                                    <div class="form-group">
                                        <label for="update_info">Update Info</label>
                                        <input type="text" class="form-control" id="update_info" required='' value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="delete_info">Delete Info</label>
                                        <input type="text" class="form-control" id="delete_info" required='' value="">
                                    </div>
                                    <input type="hidden" name="editdata" id="editdata">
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
                                        <label for="view_info">View Info</label>
                                        <input type="text" class="form-control" id="view_info1" required='' value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="insert_info">Insert Info</label>
                                        <input type="text" class="form-control" id="insert_info1" required='' value=""> 
                                    </div>
                                    <div class="form-group">
                                        <label for="update_info">Update Info</label>
                                        <input type="text" class="form-control" id="update_info1" required='' value="">
                                    </div>
                                    <div class="form-group">
                                        <label for="delete_info">Delete Info</label>
                                        <input type="text" class="form-control" id="delete_info1" required='' value="">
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
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_view; ?>]" value="<?php echo $can_view; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_view)) ? "checked='checked'" : NULL); ?>
                                            />View </label>
                                            <span data-popup="popover" class="icon-info22" title="<?php echo $view_info ?>" data-html="true" data-placement="right" data-trigger="hover" data-content="''"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_add; ?>]" value="<?php echo $can_add; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_add)) ? "checked='checked'" : NULL); ?>
                                                      />Insert</label>
                                            <span data-popup="popover" class="icon-info22" title="<?php echo $insert_info ?>" data-html="true" data-placement="right" data-trigger="hover" data-content="''"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_update; ?>]" value="<?php echo $can_update; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_update)) ? "checked='checked'" : NULL); ?>
                                                      />Update</label>
                                            <span data-popup="popover" class="icon-info22" title="<?php echo $update_info ?>" data-html="true" data-placement="right" data-trigger="hover" data-content="''"><span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="checkbox upriv_box">
                                        <label><input type="checkbox" name="upriv_groups[<?php echo $id; ?>][<?php echo $can_delete; ?>]" value="<?php echo $can_delete; ?>"
                                            <?php echo (($this->auth->is_group_right_privileged($privilege_data, $id, $can_delete)) ? "checked='checked'" : NULL); ?>
                                                      />Delete</label>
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
$privilage_url = base_url() . "Group/savedata"; // parent and child edit save data url 
$privilage_url_get = base_url() . "Group/getdata"; // parent and child edit get data url 
?>
                        </div>
<!-- JavaScript for form submission -->
<script>
    //parent modal buttom click
    $(".edit-button").click(function(){
        var Id = $(this).attr("data-id");
        var set =  $("#editdata").val(Id);
        var url = "<?php echo $privilage_url_get; ?>";

        $.ajax({
           url: url,
           type: 'post',
           data: {
            Id: Id,
        },
           datatype:"json",
           success: function(response) {
               if (response.is_success) {

                var insert_info = response.response[0].insert_info;
                var delete_info = response.response[0].delete_info;
                var update_info = response.response[0].update_info;
                var view_info = response.response[0].view_info;
                var title = response.response[0].upriv_title;
                
                $('#editModalLabel').text(title);
                $("#editModalsubmit #update_info").val(update_info);
                $("#editModalsubmit #insert_info").val(insert_info);
                $("#editModalsubmit #delete_info").val(delete_info);
                $("#editModalsubmit #view_info").val(view_info);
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
    
        var Id = $(this).attr("data-id") 
        var set =  $("#editdatachild").val(Id);
        var url = "<?php echo $privilage_url_get; ?>";
      
        $.ajax({
           url: url,
           type: 'post',
           data: {
            Id: Id,
        },
           datatype:"json",
           success: function(response) {
               if (response.is_success) {

                var insert_info = response.response[0].insert_info;
                var delete_info = response.response[0].delete_info;
                var update_info = response.response[0].update_info;
                var view_info = response.response[0].view_info;
                var title = response.response[0].upriv_title;
                
                $('#childeditModalLabel').text(title);
                $("#childeditModalsubmit #update_info1").val(update_info);
                $("#childeditModalsubmit #insert_info1").val(insert_info);
                $("#childeditModalsubmit #delete_info1").val(delete_info);
                $("#childeditModalsubmit #view_info1").val(view_info);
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

 //Child modal form edit data save
$('#childeditModalsubmit').submit(function() {
    
       var id = $("#editdatachild").val();
       var view_info =$("#view_info1").val();
       var insert_info =$("#insert_info1").val();
       var update_info =$("#update_info1").val();
       var delete_info =$("#delete_info1").val();
       var url = "<?php echo $privilage_url; ?>";
      
       $.ajax({
           url: url,
           type: 'post',
           data: {
            view_info: view_info,
            insert_info: insert_info,
            update_info: update_info,
            delete_info: delete_info,
            Id: id
        },
           datatype:"json",
           success: function(response) {
               if (response.is_success) {
                    show_stack('success','Successfully updated information');  
                    location.reload();
                } else { 
                    show_stack('error',"failed to update information");
                    location.reload();
                }
           },
           error: function(xhr, status, error) {
               console.log(error);
           }
       })
   })
//parent  modal form edit data save
$('#editModalsubmit').submit(function() {
       var id = $("#editdata").val();
       var view_info =$("#view_info").val();
       var insert_info =$("#insert_info").val();
       var update_info =$("#update_info").val();
       var delete_info =$("#delete_info").val();
       var url = "<?php echo $privilage_url; ?>";
     
       $.ajax({
           url: url,
           type: 'post',
           data: {
            view_info: view_info,
            insert_info: insert_info,
            update_info: update_info,
            delete_info: delete_info,
            Id: id
        },
           datatype:"json",
           success: function(response) {
               if (response.is_success) {
                    show_stack('success','Successfully updated information');  
                    location.reload();
                } else {
                    show_stack('error',"failed to update information");
                    location.reload();
                }
           },
           error: function(xhr, status, error) {
               console.log(error);
           }
       })
   })
    // // JavaScript for submitting form data with AJAX
  $('[data-info]').hover(function() {
    var info = $(this).data('info');
    $('<div class="tooltip">' + info + '</div>').appendTo('body').fadeIn('fast');
  }, function() {
    $('.tooltip').remove();
  });
</script>