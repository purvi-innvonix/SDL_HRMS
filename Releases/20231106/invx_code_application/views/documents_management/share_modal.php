<?php
$is_admin = $this->auth->is_admin();
$share_base_url = base_url()."docs/share/";
$search_username = $share_base_url."search_username/";
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$default_group_image = base_url()."assets/images/pass_group.png";
$save_share_docs = $share_base_url."post/";
$get_shared_details = $share_base_url."get_shared_details/";

//Get current user details
$current_user_id = $current_user_data['uacc_id'];
$current_user_first_name = $current_user_data['first_name'];
$current_user_last_name = $current_user_data['last_name'];
$current_user_email = $current_user_data['uacc_email'];
?>
<style type="text/css">
.select2-result-repository__description {
    text-transform: none !important;
}
#share_documents_modal{
    overflow: auto !important;
}
</style>
<!--Share modal documents-->
<div class="modal fade" role="dialog" id="share_documents_modal">
    <div class="modal-dialog share-docs-dialog">
        <div class="modal-content">
            <div class="modal-header share-modal-header">
                <button type="button" class="close share-modal-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <div class="modal-title text-bold"><h1 class='share-modal-menu text-bold'>Share</h1><h6 class='share-modal-title text-bold'></h6></div>
            </div>
            <hr class='share-modal-hr'>
            <div class="modal-body share-docs-modal-body">
                <form id="form_modal_share_docs" method="post" class="form-horizontal share-docs-frm" autocomplete="off" >
                    <div class="form-group col-xs-9 col-md-9 search-user-div">
                        <label for="share_people" class="control-label text-bold">Share with project member</label>
                        <select class="select-remote-data share_people_search" id="share_people_search">
                            <option value="" selected="selected">Enter one name or email address</option>
                        </select>
                        <?php echo form_error('share_people'); ?>
                        <div class="share-select-again_user error"></div>
                    </div>
                    <div class="form-group col-xs-3 col-md-3" style="float: right;margin-top: 30px;">
                        <input type='checkbox' class='case all_pro_user' name="all_pro_user" id="all_pro_user" value="1" /><span class="text-bold" style="margin-left: 8px;">All Users (<span class="countTotalMember"></span>)</span>
                        <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></label>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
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
                    <div class="modal-footer">
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-danger modal-close" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="share-docs-btn" name="share_doc_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="share-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End Share modal documents popup modal-->

<script type="text/javascript">
var pro_id;
var total_pro_member;
var other_doc;
var share_store_users = [];  
var share_store_users_data = [];
var share_store_groups = [];
var share_store_groups_data = [];
var share_delete_ids = [];
var static_owner_entry = null;
var getAllUserDbData = null;

//current user record display
var current_user_id = "<?php echo $current_user_id; ?>";
var current_user_first_name = "<?php echo $current_user_first_name; ?>";
var current_user_last_name = "<?php echo $current_user_last_name; ?>";
var current_user_email = "<?php echo $current_user_email; ?>";

//Documnets listing when click on share icon ajax call, open modal and get data of shared documents with permission
$('body').on('click', '.share-docs-list', function() { 
    var share_docs_id = $(this).attr("data-id");
    var docs_title = $(this).attr("data-title");
    if ($.isNumeric(share_docs_id)) {
        var url = "<?php echo $get_shared_details; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {share_docs_id: share_docs_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if(returnData.is_success){    
                $('.share_table_list_username').empty();
                //$('.share_table_list_groupname').empty();
                share_store_users = [];  
                share_store_users_data = [];
                share_delete_ids = [];
                var totalActiveUserCount = 0;
                var data = returnData.items;
                var is_all_user = returnData.is_all_user;
                getAllUserDbData = returnData.is_all_user;
                pro_id = returnData.pro_id;
                total_pro_member = returnData.total_members;
                totalActiveUserCount = returnData.totalActiveUserCount;
                other_doc = returnData.other_doc;
                    if (data && data.length > 0) {
                        data.forEach(function(e) {
                            if( e.user_id ){
                                var userArray = { "share_user_id" : e.user_id, "user_name" : e.user_name, "user_email" : e.user_email, "user_permission" : e.doc_permission };
                                    if(e.doc_permission != 1){
                                        share_store_users.push(e.user_id);
                                        share_store_users_data.push(userArray);
                                    }
                                   var view_select = "";
                                   var insert_select = "";
                                   var edit_select = "";
                                   if(e.doc_permission == 2){
                                        var view_select = "selected='selected'";
                                   }else if(e.doc_permission == 3){
                                        var edit_select = "selected='selected'";
                                   }else if(e.doc_permission == 4){
                                        var insert_select = "selected='selected'";
                                   }

                                    if(e.doc_permission == 1){
                                        static_owner_entry = "<tr><td><span class='text-bold owner_label_name'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission'><option selected='selected' disabled='disabled' value='1'>is owner</option></select></td></tr>";
                                        $('.share_table_list_username').append(static_owner_entry);
                                    }else{
                                        $('.share_table_list_username').append("<tr data-type='1' data-id='"+e.user_id+"'><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission dis_tr_"+e.user_id+"' name='share_permission'><option value='2' "+view_select+">can read</option><option value='4' "+insert_select+">can insert</option><option  value='3' "+edit_select+">can update</option></select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>");
                                    }     
                            }
                        });
                        //All users checkbox selected or not
                        all_users_checkbox();

                        //open popup modal
                        $('.share-modal-title').text(docs_title);
                        if(other_doc == 1){
                            $('#share_documents_modal .countTotalMember').text(totalActiveUserCount);
                        }else{
                            $('#share_documents_modal .countTotalMember').text(total_pro_member);
                        }
                        if(is_all_user == 1){
                            $('#share_documents_modal #uniform-all_pro_user span').addClass('checked');
                            $('#share_documents_modal #all_pro_user').prop('checked', true);
                            $(".search-user-div #share_people_search").prop("disabled", true);
                        }else{
                            $('#share_documents_modal #uniform-all_pro_user span').removeClass ( 'checked' );
                            $('#share_documents_modal #all_pro_user').prop('checked', false);
                        }
                        $('#share-docs-btn').attr('data-id', share_docs_id);
                        $("#share_documents_modal").modal({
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

// Initialize
$(".share_people_search").select2({
    dropdownCssClass: "pass_search_select2",
    ajax: {
        url: "<?php echo $search_username; ?>",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                q: params.term, // search term
                pro_id: pro_id,
                other_doc: other_doc,
                page: params.page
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

function formatRepo_share (repo) {
    if (repo.loading) return repo.text;

    if (repo){
        var markup = "";
        if (repo.user_id){
            if (repo.user_image){
                var image_path = "<?php echo $user_image_url; ?>"+repo.user_image;
            }else{
                var image_path = "<?php echo $default_user_image; ?>";
            }
            var markup = "<div data-per='"+repo.doc_permission+"' class='select2-result-repository clearfix select-user-list' data-type='1' data-id='"+repo.user_id+"'>" +
            "<div class='select2-result-repository__avatar search_img_display'><img class='user_list_image' src='"+image_path+"' /></div>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.user_name + "</span></div>";
            markup += "<div class='select2-result-repository__description'>" + repo.user_email + "</div>";
            markup +="</div></div>";
    
        }else{
            var image_path = "<?php echo $default_group_image; ?>";
            var markup = "<div data-per='"+repo.doc_permission+"' class='select2-result-repository clearfix select-user-list' data-type='2' data-id='"+repo.group_id+"'>" +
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

//display record to table after autocomplete search
$('body').on('click', '#select2-share_people_search-results .select2-results__option', function() {
   var $eventSelect = $(".share_people_search");
   var share_user_id = $(this).find("div.select-user-list").attr('data-id');
   var user_type = $(this).find("div.select-user-list").attr('data-type');
   var user_permission = $(this).find("div.select-user-list").attr('data-per');
   if(share_user_id){
        if(user_type == 1){
            var user_name = $(this).find("span.repository__title").text();
            var user_email = $(this).find("div.select2-result-repository__description").text();
            var user_image = $(this).find('img').attr('src');
            $('.share-select-again_user').text("");

            if (share_user_id && user_name && user_email ){
                var userStoreArray = { "share_user_id" : share_user_id, "user_name" : user_name, "user_email" : user_email, "user_image" : user_image, "user_permission" : user_permission };

                if ($.inArray(share_user_id, share_store_users) >= 0) {
                    $('.share-select-again_user').text('User is already selected for share document');
                }else if(share_user_id == current_user_id){
                    $('.share-select-again_user').text('Selected user is owner of document');
                }else if(user_permission != 1){
                        share_store_users.push(share_user_id);
                        share_store_users_data.push(userStoreArray);
                }
            }else{
                show_stack('error','Server encounter an error');
            }
        }else{
            show_stack('error','Server encounter an error');
        }

        $('.share_table_list_username').empty();
        $('.share_table_list_username').append(static_owner_entry);

        //from userdata array append user data
        if (share_store_users_data && share_store_users_data.length > 0) {
            share_store_users_data.reverse();
            share_store_users_data.forEach(function(e) {
               var dis_view_user = "";
               var dis_insert_user = "";
               var dis_edit_user = "";
               if(e.user_permission == 2){
                var dis_view_user = "selected='selected'";
               }else if(e.user_permission == 3){
                var dis_edit_user = "selected='selected'";
               }else if(e.user_permission == 4){
                var dis_insert_user = "selected='selected'";
               }

                var disp_close = "<i class='icon-cancel-circle2 shareBtnDelete'></i>";
                $('.share_table_list_username').append("<tr data-type='1' data-id='"+e.share_user_id+"'><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><select class='form-control share_permission dis_tr_"+e.share_user_id+"' name='share_permission' data-placeholder='Select share permission'><option "+dis_view_user+" value='2'>can read</option><option "+dis_insert_user+" value='4'>can insert</option><option "+dis_edit_user+" value='3'>can update</option></select></td><td>"+disp_close+"</td></tr>");
            }); 
        }
            $eventSelect.select2("close");
            $eventSelect.select2('data');
            all_users_checkbox();

   }else{
        show_stack('error','Server encounter an error');
   }
});

//on all user check box click
$('body').on('change', '#all_pro_user', function() {
    if ($(this).prop("checked") == true) {
        $(".search-user-div #share_people_search").prop("disabled", true);
        var url = "<?php echo $search_username; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {"all_user": true, "pro_id": pro_id, other_doc:other_doc},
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

//clear records when close popup
$('#share_documents_modal').on('hidden.bs.modal', function(){
    $("#body").css("padding-right", "0px");
    $('.share_table_list_username').empty();
    //$('.share_table_list_groupname').empty();
    $('.share-select-again_user').text('');
     share_store_users = [];  
     share_store_users_data = []; 
     share_delete_ids = [];
     pro_id = null;
     total_pro_member = null;
     other_doc = null;
     $('#all_pro_user').prop('checked',false).uniform('refresh');
});

/*Remove tr on close button click in Share documnets list*/
$('body').on('click', '.shareBtnDelete', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");
    if (row_user_id && row_user_id.length > 0) {
        share_store_users_data = share_store_users_data.filter(function( obj ) {
            return obj.share_user_id !== row_user_id;
        });
        share_store_users = jQuery.grep(share_store_users, function(value) {
          return value != row_user_id;
        });
        if ($.inArray(row_user_id, share_delete_ids) >= 0) {
        }else{
            share_delete_ids.push(row_user_id);
        }
        $this.closest('tr').remove();
    }else{
        show_stack('error','Server encounter an error');
    }
    all_users_checkbox();
});

//save share documents details
$('body').on('click', '#share-docs-btn', function() {
    var share_user_record_store = [];
    var share_del_record = [];
    var share_pass_del_record = [];
    var allUserCheck = 0;
    var shareDeletePre = false;
    //var share_group_record_store = [];
    var doc_id = $(this).attr("data-id");
    if (doc_id){
        if (share_store_users && share_store_users.length > 0) {
            share_store_users.forEach(function(e) {
               var doc_permission = $('.dis_tr_'+e).val();
               var user_selected_val = { "uacc_id" : e, "doc_permission" : doc_permission };
               share_user_record_store.push(user_selected_val);
            });
        }
         var myJSON_uers = JSON.stringify(share_user_record_store);
            if(share_delete_ids){ 
                var dele_ids = share_delete_ids.filter(function(obj) { return share_store_users.indexOf(obj) == -1; }); 
                if ($.inArray(dele_ids, share_del_record) >= 0) {
                }else{
                    share_del_record.push(dele_ids);
                }
            }

            if(share_del_record){
                share_del_record.forEach((number, index) => {
                   share_pass_del_record = number;
                });
            }
            
            if($("#all_pro_user").prop("checked") == true){
                allUserCheck = 1;
            }
            if(getAllUserDbData == 1 && allUserCheck == 0){
                shareDeletePre = true;
            }
         $.ajax({
            url: '<?php echo $save_share_docs; ?>',
            type: 'POST',
            data: {doc_id: doc_id, pro_id: pro_id, other_doc: other_doc, share_user_data: myJSON_uers, share_del_record: share_pass_del_record, allUserCheck:allUserCheck, shareDeletePre: shareDeletePre },
            dataType: "json",
            beforeSend: function () {
                $('#share-docs-btn').attr('disabled', 'disabled');
                $('.modal-close').attr('disabled', 'disabled');
                $('#share-btn-loader').show();
            },
            success: function(returnData) {
                if (returnData.is_success) {
                    $('#share_documents_modal').modal('toggle');
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){location.reload();},2000);
                } else {
                    $('#share_documents_modal').modal('toggle');
                    show_stack('error',returnData.msg_string);
                }
            },
            complete: function () {
                $("#share-docs-btn").removeAttr("disabled");
                $(".modal-close").removeAttr("disabled");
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
    //search array value using user id, if user-type is user
    if($.isNumeric(user_id)){    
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
    }else{
        show_stack('error','Server encounter an error');
    }
});

function all_users_checkbox(){
    if(share_store_users.length === total_pro_member){
        $('#all_pro_user').prop('checked',true).uniform('refresh');
        $(".search-user-div #share_people_search").prop("disabled", true);
    }else{
        $('#all_pro_user').prop('checked',false).uniform('refresh');
        $(".search-user-div #share_people_search").prop("disabled", false);
    }
}
</script>