<?php
$is_admin = $this->auth->is_admin();
$group_base_url = base_url()."password/share/";
$search_username_group = $group_base_url."search_username_group/";
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$default_group_image = base_url()."assets/images/pass_group.png";
$save_share_password = $group_base_url."post/";
$get_shared_details = $group_base_url."get_shared_details/";

//Get current user details
$current_user_id = $current_user_data['uacc_id'];
$current_user_first_name = $current_user_data['first_name'];
$current_user_last_name = $current_user_data['last_name'];
$current_user_email = $current_user_data['uacc_email'];

//Send Email
$password_send_email = base_url() . "password/password_email";

?>

<!--Share modal password-->
<div class="modal fade" role="dialog" id="share_password_modal">
    <div class="modal-dialog share-password-dialog">
        <div class="modal-content">
            <div class="modal-header share-modal-header">
                <button type="button" class="close share-modal-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <div class="modal-title text-bold"><h1 class='share-modal-menu text-bold'>Share</h1><h6 class='share-modal-title text-bold'></h6></div>
            </div>
            <hr class='share-modal-hr'>
            <div class="modal-body share-password-modal-body">
                <form id="form_modal_share_password" method="post" class="form-horizontal share-password-frm-group" autocomplete="off" >

                    <div class="form-group col-xs-9 col-md-12 search-user-div">
                        <div class="form-group col-xs-9 col-md-9">
                            <label for="share_people" class="control-label text-bold">Share with people or groups</label>
                            <select class="select-remote-data share_people_search" id="share_people_search">
                                <option value="" selected="selected">Enter one name or email address</option>
                            </select>
                            <?php echo form_error('share_people'); ?>
                            <div class="share-select-again_user error"></div>
                        </div>
                        <div class="form-group col-xs-3 col-md-3 all_pro_user_div" style="float: right;margin-top: 30px;">
                           <input type='checkbox' class='case all_pro_user' name="all_pro_user" id="all_pro_user" value="1" /><span class="text-bold" style="margin-left: 8px;">All Users (<span class="countTotalMember"></span>)</span>
                           <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></label>
                       </div>
                    </div>

                    <div class="form-group col-xs-12 col-md-12">
                        <div class="form-group col-xs-6 col-md-6 share-user-list">
                            <div class="panel panel-white panel-height group-panel-height">    
                                <div class="panel-heading group-members-heading">
                                    <h6 class="panel-title text-bold">Users</h6>
                                </div>
                                <div class="panel-body create-share-list-body">
                                    <table class='table share_table_list_username'>
                                        
                                    </table>
                                </div>
                            </div>    
                        </div>
                        <div class="form-group col-xs-6 col-md-6 share-group-list" >
                            <div class="panel panel-white panel-height group-panel-height">
                               <div class="panel-heading group-members-heading">
                                    <h6 class="panel-title text-bold">Groups</h6>
                                </div>
                                <div class="panel-body create-share-list-body">
                                    <table class='table share_table_list_groupname'>
                                        
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="share-password-btn" name="share_password_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="share-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End Share modal password popup modal-->

<script type="text/javascript">
var share_store_users = [];  
var share_store_users_data = [];
var share_store_groups = [];
var share_store_groups_data = []; 
var static_owner_entry = null;
let lastSegment = null;

let getBaseUrl = window.location.href; //get current url
lastSegment = getBaseUrl.split("/").pop(); //get current browser url last segment

//current user record display
var current_user_id = "<?php echo $current_user_id; ?>";
var current_user_first_name = "<?php echo $current_user_first_name; ?>";
var current_user_last_name = "<?php echo $current_user_last_name; ?>";
var current_user_email = "<?php echo $current_user_email; ?>";

//var share_password_status = <?php //echo json_encode($share_password_status); ?>;
/*Group search textbox select dropdown*/
// Format selection
function formatRepo_share (repo) {
    if (repo.loading) return repo.text;

    if (typeof repo != "undefined" && repo != null){
        var markup = "";

        if (typeof repo.user_id != "undefined" && repo.user_id != null){

            if (typeof repo.user_image != "undefined" && repo.user_image != null){
                var image_path = "<?php echo $user_image_url; ?>"+repo.user_image;
            }else{
                var image_path = "<?php echo $default_user_image; ?>";
            }

            var markup = "<div data-per='"+repo.password_permission+"' class='select2-result-repository clearfix select-user-list' data-type='1' data-id='"+repo.user_id+"'>" +
            "<div class='select2-result-repository__avatar search_img_display'><img class='user_list_image' src='"+image_path+"' /></div>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.user_name + "</span></div>";
            markup += "<div class='select2-result-repository__description'>" + repo.user_email + "</div>";
            markup +="</div></div>";
    
        }else{

            var image_path = "<?php echo $default_group_image; ?>";
            var markup = "<div data-per='"+repo.password_permission+"' class='select2-result-repository clearfix select-user-list' data-type='2' data-id='"+repo.group_id+"'>" +
            "<div class='select2-result-repository__avatar search_img_display'><img class='user_list_image' src='"+image_path+"' /></div>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.group_title + "</span></div>";
            markup += "<div class='select2-result-repository__description'>"+repo.total_group_members+" Member(s)</div>";
            markup +="</div></div>";
        }
        return markup;
    }
}

function formatRepoSelection_share (repo) {
    return repo.search_title || repo.text;
}

// Initialize
$(".share_people_search").select2({
    dropdownCssClass: "pass_search_select2",
    ajax: {
        url: "<?php echo $search_username_group; ?>",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                q: params.term, // search term
                page: params.page,
                get_group_segment: lastSegment //pass group slug
            };
        },
        processResults: function (data, params) {
            params.page = params.page || 1;

            return {
                results: data.items,
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
    minimumInputLength: 1,
    templateResult: formatRepo_share, // omitted for brevity, see the source of this page
    templateSelection: formatRepoSelection_share // omitted for brevity, see the source of this page
});

//on all user check box click
$('body').on('change', '#all_pro_user', function() {
    if ($(this).prop("checked") == true) {
        $(".search-user-div #share_people_search").prop("disabled", true);
        var url = "<?php echo $search_username_group; ?>";
        $.ajax({
            url: url,
            type: "GET",
            data: {"all_user": true , "get_group_segment": lastSegment},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if(returnData.is_success){
                    var get_items = returnData.items;
                    if (get_items && get_items.length > 0) {
                       $('.share_table_list_username').empty();
                        $('.share_table_list_username').append(static_owner_entry);
                        get_items.forEach(function(e) {
                            if( e.user_id ){
                                var check_user_id = e.user_id;
                                var check_user_name = e.user_name;
                                var check_user_email = e.user_email;
                                var check_user_permission = e.user_permission;
                                var view_select = "";
                                var insert_select = "";
                                var edit_select = "";
                                var result  = "";
                                if ($.inArray(check_user_id, share_store_users) >= 0) {
                                    var get_pre_val = $.map(share_store_users_data, function(value, key) {
                                        if (value.share_user_id == check_user_id){ 
                                            var get_user_permission = value.user_permission
                                            if(get_user_permission == 2){
                                                var view_select = "selected='selected'";
                                            }else if(get_user_permission == 3){
                                                var edit_select = "selected='selected'";
                                            }else if(get_user_permission == 4){
                                                var insert_select = "selected='selected'";
                                            }
                                            $('.share_table_list_username').append("<tr data-id='"+check_user_id+"'><td><span class='text-bold'>"+check_user_name+"</span><br/>"+check_user_email+"</td><td><select class='form-control share_permission dis_tr_"+check_user_id+"' name='share_permission'><option value='2' "+view_select+">can read</option><option value='4' "+insert_select+">can insert</option><option  value='3' "+edit_select+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");   
                                        }
                                    });
                                }else{
                                    var userArray = { "share_user_id" : check_user_id, "user_name" : check_user_name, "user_email" : check_user_email, "user_permission" : 2 };
                                    share_store_users.push(check_user_id);
                                    share_store_users_data.push(userArray);
                                    $('.share_table_list_username').append("<tr data-type='1' data-id='"+check_user_id+"'><td><span class='text-bold'>"+check_user_name+"</span><br/>"+check_user_email+"</td><td><select class='form-control share_permission dis_tr_"+check_user_id+"' name='share_permission'><option value='2'>can read</option><option value='4'>can insert</option><option  value='3'>can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                }
                            }
                        });
                    }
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
    } else {
        share_store_users = [];  
        share_store_users_data = [];
        share_delete_ids = [];
        $(".search-user-div #share_people_search").prop("disabled", false);
        $('.share_table_list_username').empty();
        $('.share_table_list_username').append(static_owner_entry);
    }
});


//display record to table after autocomplete search
$('body').on('click', '#select2-share_people_search-results .select2-results__option', function() {
   var $eventSelect = $(".share_people_search");
   var share_user_id = $(this).find("div.select-user-list").attr('data-id');
   var user_type = $(this).find("div.select-user-list").attr('data-type');
   var user_permission = $(this).find("div.select-user-list").attr('data-per');
   
   if(typeof share_user_id !== "undefined" && share_user_id != null){

        if(user_type == 1){
            var user_name = $(this).find("span.repository__title").text();
            var user_email = $(this).find("div.select2-result-repository__description").text();
            var user_image = $(this).find('img').attr('src');
            //var user_permission = 2; 
            $('.share-select-again_user').text("");

            if (typeof share_user_id !== "undefined" && share_user_id != null && typeof user_name !== "undefined" && user_name != null && typeof user_email !== "undefined" && user_email != null && typeof user_permission !== "undefined" && user_permission != null ){

                var userStoreArray = { "share_user_id" : share_user_id, "user_name" : user_name, "user_email" : user_email, "user_image" : user_image, "user_permission" : user_permission };

                if ($.inArray(share_user_id, share_store_users) >= 0) {
                    $('.share-select-again_user').text('User is already selected for share password');
                    //$('.share-select-again_user').fadeIn().delay(3000).fadeOut();
                }else if(share_user_id == current_user_id){
                    $('.share-select-again_user').text('Selected user is owner of password');
                    //$('.share-select-again_user').fadeIn().delay(3000).fadeOut();
                }else if(user_permission != 1){
                        share_store_users.push(share_user_id);
                        share_store_users_data.push(userStoreArray);
                }
            }else{
                show_stack('error','Server encounter an error');
            }

        }else if(user_type == 2){
            var user_name = $(this).find("span.repository__title").text();
            var user_image = $(this).find('img').attr('src');
            $('.share-select-again_user').text("");

            if (typeof share_user_id != "undefined" && share_user_id != null && typeof user_name != "undefined" && user_name != null && typeof user_permission != "undefined" && user_permission != null ){

                var groupStoreArray = { "share_group_id" : share_user_id, "user_name" : user_name, "user_image" : user_image, "user_permission" : user_permission };

                if ($.inArray(share_user_id, share_store_groups) >= 0) {
                    $('.share-select-again_user').text('Group is already selected for share password');
                }else{
                    share_store_groups.push(share_user_id);
                    share_store_groups_data.push(groupStoreArray);
                }
            }else{
                show_stack('error','Server encounter an error');
            }
        }else{
            show_stack('error','Server encounter an error');
        }

        $('.share_table_list_username').empty();
        $('.share_table_list_groupname').empty();

        $('.share_table_list_username').append(static_owner_entry);

        //from userdata array append user data
        if (share_store_users_data && share_store_users_data.length > 0) {
            share_store_users_data.reverse();
            share_store_users_data.forEach(function(e) {
               var dis_view_user = "";
               var dis_edit_user = "";
               if(e.user_permission == 2){
                var dis_view_user = "selected='selected'";
               }
               else if(e.user_permission == 3){
                var dis_edit_user = "selected='selected'";
               }    
                var disp_close = "<i class='icon-cancel-circle2 shareBtnDelete'></i>";
                $('.share_table_list_username').append("<tr data-type='1' data-id='"+e.share_user_id+"'><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission dis_tr_"+e.share_user_id+"' name='share_permission' id='share_permission' data-placeholder='Select share permission'><option "+dis_view_user+" value='2'>can read</option><option "+dis_edit_user+" value='3'>can update</option></select></td><td>"+disp_close+"</td></tr>");
            }); 
        }

        //for group data append group data from group array
        if (share_store_groups_data && share_store_groups_data.length > 0) {
            share_store_groups_data.reverse();
            share_store_groups_data.forEach(function(e) {
               var dis_view_group = "selected='selected'";
               var dis_edit_group = "";

               if(e.user_permission == 2){
                 var dis_view_group = "selected='selected'";
               }else if(e.user_permission == 3){
                 var dis_edit_group = "selected='selected'";
               }
               $('.share_table_list_groupname').append("<tr data-type='2' data-id='"+e.share_group_id+"'><td><span class='text-bold'>"+e.user_name+"</span></td><td><select class='form-control grp_drop share_permission dis_tr_"+e.share_group_id+"' name='share_permission' id='share_permission' data-placeholder='Select share permission'><option value='2' "+dis_view_group+">can read</option><option "+dis_edit_group+" value='3'>can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
            }); 
        }
            //$(".share_permission").select2();
            $eventSelect.select2("close");
            $eventSelect.select2('data');

   }else{
        show_stack('error','Server encounter an error');
   }
});

//clear records when close popup
$('#share_password_modal').on('hidden.bs.modal', function(){
    $("#body").css("padding-right", "0px");
    $('.share_table_list_username').empty();
    $('.share_table_list_groupname').empty();
    $('.share-select-again_user').text('');
     share_store_users = [];  
     share_store_users_data = [];
     share_store_groups = [];
     share_store_groups_data = []; 
});

//Password listing when click on share icon ajax call, open modal and get data of shared password with permission
$('body').on('click', '.share-pass-list', function() {  
    var share_pass_id = $(this).attr("data-id");
    var password_title = $(this).attr("data-title");
    var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list
    var totalActiveUserCount;

    if (share_pass_id) {
        var url = "<?php echo $get_shared_details; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {share_pass_id: share_pass_id, assignMeData: assignMeStatus},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if(returnData.is_success){    
                $('.share_table_list_username').empty();
                $('.share_table_list_groupname').empty();
                share_store_users = [];  
                share_store_users_data = [];
                share_store_groups = [];
                share_store_groups_data = [];

                    var data = returnData.items;
                    if (data && data.length > 0) {
                        data.forEach(function(e) {
                            if( e.user_id ){
                                
                                var userArray = { "share_user_id" : e.user_id, "user_name" : e.user_name, "user_email" : e.user_email, "user_permission" : e.password_permission };
                                    
                                    if(e.password_permission != 1){
                                        share_store_users.push(e.user_id);
                                        share_store_users_data.push(userArray);
                                    }

                                   var view_select = "";
                                   var edit_select = "";
                                   if(e.password_permission == 2){
                                        var view_select = "selected='selected'";
                                   }else if(e.password_permission == 3){
                                        var edit_select = "selected='selected'";
                                   }

                                    if(e.password_permission == 1){
                                        static_owner_entry = "<tr><td><span class='text-bold owner_label_name'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission'><option selected='selected' disabled='disabled' value='1'>is owner</option></select></td></tr>";
                                        $('.share_table_list_username').append(static_owner_entry);
                                    }else{
                                        $('.share_table_list_username').append("<tr data-type='1' data-id='"+e.user_id+"'><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission dis_tr_"+e.user_id+"' name='share_permission' id='share_permission' ><option value='2' "+view_select+">can read</option><option  value='3' "+edit_select+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                    }
                                     
                            }else{
                                share_store_groups.push(e.group_id);

                                var groupArray = { "share_group_id" : e.group_id, "user_name" : e.user_name, "user_permission" : e.password_permission };

                                share_store_groups_data.push(groupArray);

                                var view_select_group = "";
                                var edit_select_group = "";
                                   if(e.password_permission == 2){
                                        var view_select_group = "selected='selected'";
                                   }else if(e.password_permission == 3){
                                        var edit_select_group = "selected='selected'";
                                   }

                                $('.share_table_list_groupname').append("<tr data-type='2' data-id='"+e.group_id+"'><td><span class='text-bold'>"+e.user_name+"</span></td><td><select class='form-control grp_drop share_permission dis_tr_"+e.group_id+"' name='share_permission' id='share_permission'><option value='2' "+view_select_group+">can read</option><option value='3' "+edit_select_group+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                            } 
                            if(e.total_group_members){
                                totalActiveUserCount = e.total_group_members;
                            }
                        }); 

                        //open popup modal
                        $('.share-modal-title').text(password_title);
                        $('#share_password_modal .countTotalMember').text(totalActiveUserCount);
                        $('#share-password-btn').attr('data-id', share_pass_id);
                        $("#share_password_modal").modal({
                            backdrop: 'static',
                            keyboard: false,
                            show: true
                        });
                        $("#body").addClass("modal-open-custom");
                    }else{
                        show_stack('error','Server encounter an error');       
                    }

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

/*Remove tr on close button click in Share password list*/
$('body').on('click', '.shareBtnDelete', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");
    var row_data_type = $this.closest("tr").attr("data-type");

    if (row_user_id && row_user_id.length > 0) {

        if(row_data_type == 1){

            share_store_users_data = share_store_users_data.filter(function( obj ) {
                return obj.share_user_id !== row_user_id;
            });

            share_store_users = jQuery.grep(share_store_users, function(value) {
              return value != row_user_id;
            });

            $this.closest('tr').remove();

        }else if(row_data_type == 2){

            share_store_groups_data = share_store_groups_data.filter(function( obj ) {
                return obj.share_group_id !== row_user_id;
            });

            share_store_groups = jQuery.grep(share_store_groups, function(value) {
              return value != row_user_id;
            });

            $this.closest('tr').remove();
        }else{
           show_stack('error','Server encounter an error'); 
       }
        
    }else{
        show_stack('error','Server encounter an error');
    }
});

//Submit form on save button click
$('body').on('click', '#share-password-btn', function() {
    var share_user_record_store = [];
    var share_group_record_store = [];
    var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list

    var password_creation_id = $(this).attr("data-id");
    if (password_creation_id){

        if (share_store_users && share_store_users.length > 0) {
            share_store_users.forEach(function(e) {
               var pass_permission = $('#share_password_modal .dis_tr_'+e).val();
               var user_selected_val = { "uacc_id" : e, "password_permission" : pass_permission };
               share_user_record_store.push(user_selected_val);
            });
        }

        if (share_store_groups && share_store_groups.length > 0) {
            share_store_groups.forEach(function(e) {
               var group_permission = $('.dis_tr_'+e).val();
               var group_selected_val = { "password_group_id" : e, "password_permission" : group_permission };
               share_group_record_store.push(group_selected_val);
            });
        }

         var myJSON_uers = JSON.stringify(share_user_record_store);
         var myJSON_groups = JSON.stringify(share_group_record_store);
         $.ajax({
            url: '<?php echo $save_share_password; ?>',
            type: 'POST',
            data: {password_creation_id: password_creation_id, share_user_data: myJSON_uers, share_group_data: myJSON_groups, getAssignMe: assignMeStatus},
            dataType: "json",
            beforeSend: function () {
                $('#share-password-btn').attr('disabled', 'disabled');
                $('#share-btn-loader').show();
            },
            success: function(returnData) {
                if (returnData.is_success) {
                    $('#share_password_modal').modal('toggle');
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){location.reload();},2000);
                        //Send email    
                        $.ajax({
                            url: "<?php echo $password_send_email; ?>",
                            type: 'POST',
                            async:false,
                        });
                } else {
                    $('#share_password_modal').modal('toggle');
                    show_stack('error',returnData.msg_string);
                }
            },
            complete: function () {
                $("#share-password-btn").removeAttr("disabled");
                $('#share-btn-loader').hide();
            }           
        });
    }else{
        show_stack('error','Server encounter an error');
    }
});

//on change dropdown value update array permission value
$(document).on('change',".share_permission", function(){
    var selected_user_permission_val = this.value;
    var user_id = $(this).closest('tr').attr('data-id');
    var user_type = $(this).closest('tr').attr('data-type');

//search array value using user id, if user-type is user
if(user_type == 1){    
    var store_drop_user_data = $.map(share_store_users_data, function(value, key) {
         if (value.share_user_id == user_id){ 
            var result = { 'share_user_id': value.share_user_id,'user_name': value.user_name, 'user_email': value.user_email, 'user_permission': value.user_permission };
            return result;   
         }
    });

    //replace array value using user id
    var newItem = {
      user_permission: selected_user_permission_val,
      share_user_id: store_drop_user_data[0].share_user_id,
      user_name: store_drop_user_data[0].user_name,
      user_email: store_drop_user_data[0].user_email,
    }

    var share_user_id = newItem.share_user_id;
    var index = share_store_users_data.findIndex(item => item.share_user_id === share_user_id);
    share_store_users_data.splice(index, 1, newItem);

}else if(user_type == 2){
    //Get old array value
    var share_drop_groups_data = $.map(share_store_groups_data, function(value, key) {
        if (value.share_group_id == user_id){ 
            var result = { 'share_group_id': value.share_group_id,'user_name': value.user_name, 'user_permission': value.user_permission };
            return result;   
        }
    });

    //replace array value using user id with after change dropdown value
    var newItem = {
      user_permission: selected_user_permission_val,
      share_group_id: share_drop_groups_data[0].share_group_id,
      user_name: share_drop_groups_data[0].user_name,
    }

    var share_group_id = newItem.share_group_id;
    var index = share_store_groups_data.findIndex(item => item.share_group_id === share_group_id);
    share_store_groups_data.splice(index, 1, newItem);
}else{
    show_stack('error','Server encounter an error');
}

});
</script>

<script type="text/javascript">
//share details display in child row
$('body').on('click', '#all_user_list .custom-arrow-link', function() {
    var response;
    var password_id = $(this).attr('data-id');
    var tr = $(this).closest('tr');
    var row = all_user_list.row( tr );
    var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list

    if ( row.child.isShown() ) {
        row.child.hide();
        tr.removeClass('shown');
    }else {
        if (password_id) {
            var url = "<?php echo $get_shared_details; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {share_pass_id: password_id, assignMeData: assignMeStatus},
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if(returnData.is_success){
                        $('#user_shatable_'+password_id).empty();
                        $('#group_shatable_'+password_id).empty();

                        response = "<div class='row-body-share'>";
                        response += "<div class='form-group col-xs-12 col-md-12 row-share-content'>";

                        response += "<div class='form-group col-xs-6 col-md-6 share-user-list'><div class='panel panel-white panel-height group-panel-height'><div class='panel-heading group-members-heading'><h6 class='panel-title text-bold'>Users</h6></div><div class='panel-body row-share-list-body'><table class='table row_share_user_table' id='user_shatable_"+password_id+"'></table></div></div> </div>";

                        response += "<div class='form-group col-xs-6 col-md-6 share-group-list'><div class='panel panel-white panel-height group-panel-height'><div class='panel-heading group-members-heading'><h6 class='panel-title text-bold'>Groups</h6></div><div class='panel-body row-share-list-body'><table class='table row_share_group_table' id='group_shatable_"+password_id+"'></table></div></div></div>"

                        response += "</div>";

                        response += "<div class='modal-footer row_share_btn_cls' id='row_share_save_"+password_id+"' data-id='"+password_id+"'><button type='button' class='btn btn-success row-save-btn' data-id='"+password_id+"' id='row_share_password_submit' name='row_share_password_submit'><i style='display:none;' class='icon-spinner4 spinner position-left' id='share-btn-loader_row'></i>Save</button></div>";

                        response += "</div>";

                        row.child( response ).show();
                        tr.addClass('shown');

                        var data = returnData.items;
                        if (data && data.length > 0) {
                            data.forEach(function(e) {
                                if( e.user_id ){
                            
                                    var userArray = { "share_user_id" : e.user_id, "user_name" : e.user_name, "user_email" : e.user_email, "user_permission" : e.password_permission };

                                   var view_select = "";
                                   var edit_select = "";
                                   if(e.password_permission == 2){
                                        var view_select = "selected='selected'";
                                   }else if(e.password_permission == 3){
                                        var edit_select = "selected='selected'";
                                   }

                                    if(e.password_permission == 1){
                                        static_owner_entry = "<tr><td><span class='text-bold owner_label_name'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission'><option selected='selected' disabled='disabled' value='1'>is owner</option></select></td></tr>";
                                        $('#user_shatable_'+password_id).append(static_owner_entry);
                                    }else{
                                        $('#user_shatable_'+password_id).append("<tr data-type='1' data-id='"+e.user_id+"'><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission dis_tr_"+e.user_id+"' name='share_permission' id='share_permission' ><option value='2' "+view_select+">can read</option><option  value='3' "+edit_select+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                    }
                                 
                                }else{
                                    var groupArray = { "share_group_id" : e.group_id, "user_name" : e.user_name, "user_permission" : e.password_permission };

                                        var view_select_group = "";
                                        var edit_select_group = "";
                                        if(e.password_permission == 2){
                                            var view_select_group = "selected='selected'";
                                        }else if(e.password_permission == 3){
                                            var edit_select_group = "selected='selected'";
                                        }

                                        $('#group_shatable_'+password_id).append("<tr data-type='2' data-id='"+e.group_id+"'><td><span class='text-bold'>"+e.user_name+"</span></td><td><select class='form-control grp_drop share_permission dis_tr_"+e.group_id+"' name='share_permission' id='share_permission'><option value='2' "+view_select_group+">can read</option><option value='3' "+edit_select_group+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                } 
                            });
                        }else{
                            show_stack('error','Server encounter an error');       
                        }

                    }else{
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
        }
    }
});

//save child row share user and group details
$('body').on('click', '.row-save-btn', function() {
    var user_id;
    var group_data_id;
    var user_arr = [];
    var group_arr = [];

    var row_save_pass_id = $(this).attr("data-id");
    var user_table = "#user_shatable_"+row_save_pass_id+" tr";
    var user_row_val = "#user_shatable_"+row_save_pass_id+" .dis_tr_";

    var group_table = "#group_shatable_"+row_save_pass_id+" tr";
    var group_row_val = "#group_shatable_"+row_save_pass_id+" .dis_tr_";

    //for users
    $(user_table).each(function() {
        user_id = $(this).attr("data-id");
        if(user_id){
            var pass_permission = $(user_row_val+user_id).val();
            var user_selected_val = { "uacc_id" : user_id, "password_permission" : pass_permission };
            user_arr.push(user_selected_val);
        }
    });

    //For groups
    $(group_table).each(function() {
        group_data_id = $(this).attr("data-id");
        if(group_data_id){
            var group_permission = $(group_row_val+group_data_id).val();
            var group_selected_val = { "password_group_id" : group_data_id, "password_permission" : group_permission };
            group_arr.push(group_selected_val);
        }
    });

     var myJSON_uers_row = JSON.stringify(user_arr);
     var myJSON_groups_row = JSON.stringify(group_arr);
     $.ajax({
        url: '<?php echo $save_share_password; ?>',
        type: 'POST',
        data: {password_creation_id: row_save_pass_id, share_user_data: myJSON_uers_row, share_group_data: myJSON_groups_row },
        dataType: "json",
        beforeSend: function () {
            $("#row_share_save_"+row_save_pass_id+" #row_share_password_submit").attr('disabled', 'disabled');
            $("#row_share_save_"+row_save_pass_id+" #share-btn-loader_row").show();
        },
        success: function(returnData) {
            if (returnData.is_success) {
                show_stack('success',returnData.msg_string);
                setTimeout(function(){location.reload();},2000);
                    //Send email    
                    $.ajax({
                        url: "<?php echo $password_send_email; ?>",
                        type: 'POST',
                        async:false,
                    });
            } else {
                show_stack('error',returnData.msg_string);
            }
        },
        complete: function () {
            $("#row_share_save_"+row_save_pass_id+" #row_share_password_submit").removeAttr("disabled");
            $("#row_share_save_"+row_save_pass_id+" #share-btn-loader_row").hide();
        }           
    });
    
});
//End save details code

// Code for conditional hiding the all user checkbox
if (!lastSegment || lastSegment === '') {
        // Hide the form group
        $('.all_pro_user_div').hide();
    } else {
        // Show the form group (optional, in case it was hidden earlier)
        $('.all_pro_user_div').show();
    }

</script>