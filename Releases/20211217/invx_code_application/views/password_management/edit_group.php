<?php 
$group_base_url = base_url() . "password/group/";
$search_user_group = $group_base_url."search_user_group/";
$get_group_user_list = $group_base_url. "get_group_user_list/";
$group_put = $group_base_url. "put/";

$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$group_exist = $group_base_url."group_exists/";

//For Send Email
$password_send_email = base_url() . "password/password_email";

?>
<!--Create group modal-->
<div class="modal fade group_edit_modal" role="dialog" id="group_edit_modal">
    <div class="modal-dialog create-group-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title text-bold">Edit Group</h4></center>
            </div>
            <hr>
            <div class="modal-body edit-group-modal-body">
                <form id="form_modal_edit_group" method="post" class="form-horizontal edit-group-frm" action="<?php echo $pass_base_url."put/" ?>" autocomplete="off" >
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="group_name" class="control-label text-bold">Group Name<span class="require-sym"> *</span> </label>
                        <input type="text" name="group_name" value="" placeholder="Group name" class="form-control group_title" id="group_name">
                        <?php echo form_error('group_name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 search-user-div">
                        <label for="add_people" class="control-label text-bold">Add People</label>
                        <select class="select-remote-data create_group_search" id="edit_group_search_select">
                            <option value="" selected="selected">Start typing person name or email</option>
                        </select>
                        <?php echo form_error('add_people'); ?>
                        <div class="select_edit_group error"></div>
                    </div>
                    
                    <div class="form-group col-xs-12 col-md-12">
                        <div class="panel panel-white panel-height group-panel-height">
                            <div class="panel-heading group-members-heading">
                                <h6 class="panel-title text-bold">Group Members<span class="require-sym"> *</span></h6>
                            </div>
                            <div class="panel-body create-group-list-body">
                                <table class='table grpEditTbl'>
                                    
                                </table>
                                <input type="hidden" name="hid_edit_group_members" class="form-control" id="hid_edit_group_members">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <input type="submit" class="btn btn-success" id="edit-group-btn" name="edit_group_submit" value="Save">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div><!--End create password popup modal-->


<script type="text/javascript">
var store_group_edit_id = [];
var edit_groups_store_data = [];
var group_id = "";
var group_title = "";
var group_owner_id = "";


//on edit group button click open edit group modal, on ajax call get all data
$(document).ready(function() {
   $(document).on("click","#edit_group_btn",function() {
    $this = $(this);
    group_id = $this.attr("data-id");
    group_title = $this.attr("data-title");
    $("#group_name").val(group_title);
        if($.isNumeric(group_id)){
            var url = "<?php echo $get_group_user_list; ?>";
            $.ajax({
              url: url,
              type: "POST",
              data: {group_id: group_id},
              beforeSend: function () {
                  waitingDialog.show('Please Wait...');
              },
              success: function (returnData) {
                var user_list_data = returnData.items;

                store_group_edit_id = [];
                edit_groups_store_data = [];
                group_owner_id = "";
                $(".form-control").removeClass("error");
                $('.select_edit_group').empty();
                $('.grpEditTbl').empty();

                if (user_list_data && user_list_data.length > 0) {
                    user_list_data.forEach(function(e) {
                        if(e.user_role != 1){

                            store_group_edit_id.push(e.uacc_id);

                            if(e.profile_picture){
                                var image_path = "<?php echo $user_image_url; ?>"+e.profile_picture;
                            }else{
                                var image_path = "<?php echo $default_user_image; ?>";
                            }

                            $('.grpEditTbl').append("<tr data-id='"+e.uacc_id+"'><td><img class='user_list_image' src='"+image_path+"' /></td><td><span class='text-bold'>"+e.group_member_name+"</span><br/>"+e.uacc_email+"</td><td><i class='icon-cancel-circle2 grpEditBtnDelete'></i></td></tr>");

                            var groupEditArray = { "user_id" : e.uacc_id, "user_name" : e.group_member_name, "user_email" : e.uacc_email, "user_image" : image_path };

                            edit_groups_store_data.push(groupEditArray);   

                        }else if(e.user_role == 1){
                            group_owner_id = e.uacc_id;
                        }
                    });
                }
                $(".group_edit_modal #group_name").val(group_title);
                $(".group_edit_modal").modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
              },
              error: function (xhr, ajaxOptions, thrownError) {
                   show_stack('error','Server encounter an error');
              },
              complete: function () {
                waitingDialog.hide();
                $(this).removeAttr("disabled");
              }  
            }); 

        }else{
           show_stack('error','Server encounter an error'); 
        }
    });
});


//after loader load, when close modal then run script
$(document).on('show.bs.modal', '#group_edit_modal', function (e) {
  $("#body").css("padding-right", "0px");
  $('.select_edit_group').empty();
  $("#hid_edit_group_members-error").remove();
  $("#group_name-error").remove();
  $(".form-control").removeClass("error");
});

//on edit form click remove form element and error
//Create password on modal open clear all fields
$(document).on('show.bs.modal', '#pass_create_modal', function (e) {
  $(".group_id_create_pass").remove();
  $('.modal-password-title').text("Create Password");
  $("#group_password_permission_div").css("display", "none")
  $("#is_group_permission").prop("disabled", true);
  $(this).find('form')[0].reset();
  $(".form-control").removeClass("error");
});


//On group create password button click create input field hidden
$(document).ready(function() {
   $(document).on("click","#group_create_pass_btn",function() {
    $('<input>').attr({
            type: 'hidden',
            id: 'group_id_create_pass',
            class: 'group_id_create_pass',
            name: 'group_id',
            value: group_id
        }).appendTo('#form_modal_create_pass');

        $('.modal-password-title').text("Create Group Password");
        $("#pass_create_modal #group_password_permission_div").css("display", "block");
        $("#pass_create_modal #is_group_permission").prop("disabled", false);
    });
});

function formatRepo_edit (repo) {
    if (repo.loading) return repo.text;

    if (repo.user_image && repo.user_image != null){
        var image_path = "<?php echo $user_image_url; ?>"+repo.user_image;
    }else{
        var image_path = "<?php echo $default_user_image; ?>";
    }

   var markup = "<div class='select2-result-repository clearfix select-user-list' data-id='"+repo.user_id+"'>" +
        "<div class='select2-result-repository__avatar'><img class='user_list_image' src='"+image_path+"' /></div>" +
        "<div class='select2-result-repository__meta'>" +
        "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.user_name + "</span></div>";
        markup += "<div class='select2-result-repository__description'>" + repo.user_email + "</div>";
        markup +="</div></div>";
    return markup;
}

    // Format selection
    function formatRepoSelection_edit (repo) {
        return repo.user_name || repo.text;
    }

// Initialize
    $("#edit_group_search_select").select2({
        dropdownCssClass: "pass_search_select2",
        ajax: {
            //url: "https://api.github.com/search/repositories",
            url: "<?php echo $search_user_group; ?>",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term, // search term
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;

                return {
                    results: data.items,
                    /*pagination: {
                        more: (params.page * 30) < data.total_count
                    }*/
                };
            },
            cache: true
        },
        escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
        minimumInputLength: 1,
        templateResult: formatRepo_edit, // omitted for brevity, see the source of this page
        templateSelection: formatRepoSelection_edit // omitted for brevity, see the source of this page
    });


$('body').on('click', '#select2-edit_group_search_select-results .select2-results__option', function() {
   var $eventSelect_edit = $("#edit_group_search_select");
   var user_id = $(this).find("div.select-user-list").attr('data-id');
   $('.select_edit_group').text(''); 

    if (user_id){
       var user_name = $(this).find("span.repository__title").text();
       var user_email = $(this).find("div.select2-result-repository__description").text();
       var user_image = $(this).find('img').attr('src');

       var groupEditArray = { "user_id" : user_id, "user_name" : user_name, "user_email" : user_email, "user_image" : user_image };
       $('.grpEditTbl').empty();

        if (user_id && user_name && user_email && user_image ){
           if ($.inArray(user_id, store_group_edit_id) >= 0) {
                $('.select_edit_group').text('User is already selected in group');
                //$('.select_edit_group').fadeIn().delay(3000).fadeOut();
           }else if(user_id == group_owner_id){
                $('.select_edit_group').text('Selected user is creation of group');
                //$('.select_edit_group').fadeIn().delay(3000).fadeOut();
           }else{
                store_group_edit_id.push(user_id);
                edit_groups_store_data.push(groupEditArray);
                $('#hid_edit_group_members-error').remove();
           }
           edit_groups_store_data.reverse();
            if (edit_groups_store_data && edit_groups_store_data.length > 0) {
                edit_groups_store_data.forEach(function(e) {
                    $('.grpEditTbl').append("<tr data-id='"+e.user_id+"'><td><img class='user_list_image' src='"+e.user_image+"' /></td><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><i class='icon-cancel-circle2 grpEditBtnDelete'></i></td></tr>");   
                }); 
            }
            $eventSelect_edit.select2("close");
            $eventSelect_edit.select2('data');
        }
    } 
});

/*Remove tr on close button click in create group list*/
$('body').on('click', '.grpEditBtnDelete', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");

    if (row_user_id && row_user_id.length > 0) {
        $this.closest('tr').remove();

        edit_groups_store_data = edit_groups_store_data.filter(function( obj ) {
            return obj.user_id !== row_user_id;
        });

        store_group_edit_id = jQuery.grep(store_group_edit_id, function(value) {
          return value != row_user_id;
        });
    }
});

//check group name is already exists or not
$.validator.addMethod("editgroupNameExists", function (value, element) {
     let success = null;
     $.ajax({
        url: "<?php echo $group_exist; ?>",
        data: {"group_slug": value, "group_id": group_id},
        type: "POST",
        async:false,
        //dataType: "json",
        success: function (returnData) {
            if (typeof returnData != "undefined"){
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
        return 'Group name ' + $(element).val() + ' already exists'
});

//jQuery Form validation for create group
$( document ).ready(function() {
    $(function() {
        $("#form_modal_edit_group").validate({
            ignore: "",  
            rules: {
                group_name:{
                   required: true,
                   editgroupNameExists: true,
                },
                hid_edit_group_members: {
                    required: function (element) {
                        return store_group_edit_id.length === 0;
                    },
                },
            },
            messages: {
                group_name:{
                   required: "Please enter group name",
                },
                hid_edit_group_members: {
                    required: "Please select user in group",
                },
            },

            errorPlacement: function(error, element) {
                if (element.attr("name") == "hid_edit_group_members" )
                    error.insertAfter("#form_modal_edit_group .group-panel-height");
                else
                    error.insertAfter(element);
            },

            submitHandler: function(form) {
                var myJSON = JSON.stringify(store_group_edit_id);
                if(group_id){
                    var group_name = $("#group_edit_modal #group_name").val();
                    $.ajax({
                        url: '<?php echo $group_put; ?>',
                        type: 'POST',
                        data: {group_id: group_id,user_id:myJSON,group_name:group_name},
                        dataType: "json",
                        beforeSend: function () {
                            $('#edit-group-btn').attr('disabled', 'disabled');
                        },
                        success: function(returnData) {
                            if (returnData.is_success) {
                                show_stack('success',returnData.msg_string);
                                setTimeout(function(){location.reload();},2000);
                                //Send Email  
                                $.ajax({
                                    url: "<?php echo $password_send_email; ?>",
                                    type: 'POST',
                                    async:false,
                                });
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                        }           
                    });
                }else{
                    show_stack('error','Server encounter an error');
                }
            }
        });
    });
}); 


</script>