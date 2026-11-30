<?php
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;

    $password_permission = $cnt_child["cnt_24_1"];
    $group_permission = $cnt_child["cnt_24_5"];
    $all_group_permission = $cnt_child["cnt_24_7"];
}

$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";

$members_filter_link = $cnt["url"] . "members_filter_data/";
$favorites_update_link = $cnt["url"] . "favorites_update/";
$filter_link = $cnt["url"] . "filter_data/"; 
$group_base_url = base_url() . "password/group/";
$search_user_group = $group_base_url."search_user_group/";
$get_group_user_list = $group_base_url. "get_group_user_list/";
$group_put = $group_base_url. "put/";
$group_exist = $group_base_url."group_exists/";

$remove_group_member = $group_base_url. "remove_group_member/";

//For Send Email
$password_send_email = base_url() . "password/password_email";

$group_details = $output_data['group_data'];
$group_user_data = $output_data['group_user_data'];
$current_user_role = $group_user_data['user_role'];
$group_create_user = $group_details['uacc_id'];
$current_user = $current_user_data['uacc_id'];
$is_admin = $this->auth->is_admin();
$group_user_role =  $this->config->item("group_user_role");
$group_owner = $group_user_role['is_owner'];
$group_members = get_group_member_list($group_id);

//page type get
$all_groups_passwords_type = $this->config->item('password_list_type')['all_groups_passwords'];

//check current member is a group member or not
function in_array_r($needle, $haystack, $strict = false) {
    foreach ($haystack as $item) {
        if (($strict ? $item === $needle : $item == $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
            return true;
        }
    }
    return false;
}

$is_group_member = in_array_r($current_user, $group_members);

$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";

if(isset($group_id) && !empty($group_id)){
     $group_id;
}
?>

<style type="text/css">
    .datatable-header, .datatable-footer{
        padding: 10px 20px 0 20px;
    }
    #all_user_list_filter{
        margin: 0 0 10px 0px;
    }
    .dataTables_length{
        margin: 0 0 10px 20px;
    }
    /* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>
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
                        <input type="text" name="group_name"  value="<?php echo $sub_page_title; ?>" placeholder="Group name" class="form-control group_title" id="group_name">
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
                        <button type="submit" class="btn btn-success" id="edit-group-btn" name="edit_group_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="edit-group-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div><!--End create password popup modal-->

<div class="page-header page-header-default group-page-header-de">
   <?php /* ?> <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($display_title) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div><?php */ ?>

<?php $all_items_url =  (!empty($sub_page_title)) ? $cnt["url"] : NULL; ?>
    <div class="breadcrumb-line pass-breadcrumb">
        <ul class="breadcrumb">
            <?php
                if($all_items_url){
                    echo "<li><a href='".$all_items_url."'><i class='position-left'></i> ".$display_title."</a></li>";
                    echo "<li class='active'> ".ucfirst($sub_page_title)."</li>";
                }else{
                    echo "<li class='active' style='margin-left: 10px;'> Groups</li>";
                }
            ?>
        </ul>
    </div>

</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
                                
<div class="row">
    <div class="tabbable">
        <div class="nav-group-tab-btn">

        <?php
        //if user is group member or admin then allow to create password  
            if(($this->auth->is_privileged($password_permission["privilege_key"], $this->load->get_var("can_add")) && $is_group_member) || $is_admin){ ?>    
            <a href="javascript:void(0);" class="btn theme-bg-color btn-labeled grp-password-create-list-btn" id="group_create_pass_btn"  data-toggle="modal" data-target="#group_pass_create_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip"><b><i class="icon-plus3 grp-list-icon"></i></b>Create Group Password</a>
        <?php } ?>    
            
        <?php
        //if group created user or admin or all group update user can Edit group
         if( ($group_owner == $current_user_role && $this->auth->is_privileged($group_permission["privilege_key"], $this->load->get_var("can_update")) ) || $is_admin || $this->auth->is_privileged($all_group_permission["privilege_key"], $this->load->get_var("can_update"))  ){ ?>    
            <a href="javascript:void(0);" class="btn theme-bg-color btn-labeled edit-group-list-btn" id="edit_group_btn"><b><i class="icon-pencil grp-list-icon"></i></b> Edit Group</a>
        <?php } ?>    

            <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified navbar-tabs group-pass-list-ul">
                <li class="active group-passwords-tabs"><a href="#solid-tab1" data-toggle="tab"><b>Passwords</b></a></li>
                <li class="group_members_tab"><a href="#solid-tab2" data-toggle="tab"><b>Member(s)</b></a></li>
            </ul> 
        </div> 

        <div class="tab-content">
            <div class="tab-pane active" id="solid-tab1">
                <div class="clearfix"></div>
                <table id="all_user_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><i class="icon-star-empty3"></i></th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>URI</th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="solid-tab2">
                <table id="all_members_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Member Info</th>
                            <?php 
                            //if group created user or admin or all group update user can Edit group
                            if( ($group_owner == $current_user_role && $this->auth->is_privileged($group_permission["privilege_key"], $this->load->get_var("can_update")) ) || $is_admin || $this->auth->is_privileged($all_group_permission["privilege_key"], $this->load->get_var("can_update")) ){
                            ?>    
                            <th>ACTION</th>
                        <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- for datatable code -->

<script type="text/javascript">
var delete_user_id = null;
var delete_user_row = null;
var delete_table_select = null;
var delete_pass_id = null;
var store_group_edit_id = [];
var edit_groups_store_data = [];
var group_id = "<?php echo $group_id; ?>";
var group_owner_id = "";

    $(document).ready(function () {
        var group_id = "<?php echo $group_id; ?>";
        var pass_list_type = "<?php echo $pass_list_type ?>";
        var pass_data = {"pass_list_type": pass_list_type, "group_id": group_id};

        var all_password_list = $('#all_user_list')/*.on( 'init.dt', function () {
                        waitingDialog.hide();
                    } )*/.DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "order": [[6, "desc"]],
            "ajax": {
                "url": "<?=$filter_link?>",
                "data": pass_data,
                "type": "POST"
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
           'createdRow': function( row, data, dataIndex ) {
               $(row).addClass('context-menu-one');
            },
           "columnDefs": [{"targets": [ 1, 2 ],"orderable": true,className: "text-left"},
                           {"targets": [ 0,3],"orderable": false,className: "text-left"},
                           {"targets": [ 4 ], "orderable": true,className: "text-left uri-list"},
                           {"targets": [ 5 ],"orderable": true,className: "text-left text-nowrap"},
                           {"targets": [ 6 ],"orderable": true,className: "text-left text-nowrap"},
                           {"targets": [ 7 ],"orderable": false,className: "text-center text-nowrap"},
                        ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }            
        });

        $('#all_user_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_user_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

        $("#pass_delete_modal button.confirm").on("click", function () {
            if (delete_pass_id && delete_pass_row) {
                var url = "<?php echo $delete_link; ?>" + delete_pass_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $('.confirm').attr('disabled', 'disabled');
                        $('.delete-pass-btn-loader').show();
                    },
                    success: function (returnData) {
                        if (returnData) {
                            if (returnData.is_success){
                                if(delete_pass_row){
                                    all_password_list.row(delete_pass_row).remove().draw(false);
                                }
                                all_password_list.draw();
                                show_stack('success',returnData.msg_string);
                                //Send Email  
                                $.ajax({
                                    url: "<?php echo $password_send_email; ?>",
                                    type: 'POST',
                                    async:false,
                                });
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                            $("#pass_delete_modal").modal('hide');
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

        $(document).on("click", ".passlist_delete_btn", function () {
            $this = $(this);
            var pass_id = $this.attr("data-id");
            if($.isNumeric(pass_id)){
                delete_pass_id = pass_id;
                delete_pass_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_pass_id = null;
                delete_pass_row = null;
                delete_table_select = null;
            }
        });
    });

    

    //on member tab click display group member list
    $('body').on('click', '.group_members_tab', function() {
        var group_id = "<?php echo $group_id; ?>";
        var pass_list_type = "<?php echo $pass_list_type ?>";
        var pass_data = {"pass_list_type": pass_list_type, "group_id": group_id, "members":1};

        var all_members_list = $('#all_members_list')/*.on( 'init.dt', function () {
                        waitingDialog.hide();
                    } )*/.DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[2, "asc"]],
            "ajax": {
                "url": "<?=$members_filter_link?>",
                "data": pass_data,
                "type": "POST"
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [ 1,2 ],"orderable": true,className: "text-left"},
                            {"targets": [ 0,3,4 ],"orderable": false,className: "text-center"}
                          ],

            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }              
        });

        $('#all_members_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_members_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        }); 


        //Group member delete
        $(document).on("click", ".memberlist_delete_btn", function () {
            $this = $(this);
            var member_id = $this.attr("data-id");
            if($.isNumeric(member_id)){
                delete_member_id = member_id;
                delete_member_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_member_id = null;
                delete_member_row = null;
                delete_table_select = null;
            }
        });

        $("#pass_delete_modal button.confirm").on("click", function () {
            if (delete_member_id && delete_member_row) {
                var url = "<?php echo $remove_group_member; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {group_id: group_id, member_id: delete_member_id},
                    beforeSend: function () {
                        $('.confirm').attr('disabled', 'disabled');
                        $('.delete-pass-btn-loader').show();
                    },
                    success: function (returnData) {
                        if (returnData) {
                            if (returnData.is_success){
                                if(delete_member_row){
                                    all_members_list.row(delete_member_row).remove().draw(false);
                                }
                                all_members_list.draw();
                                show_stack('success',returnData.msg_string);
                                //Send Email  
                                $.ajax({
                                    url: "<?php echo $password_send_email; ?>",
                                    type: 'POST',
                                    async:false,
                                });
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                            $("#pass_delete_modal").modal('hide');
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


    });

    //Add active class
    $(document).ready(function(){
        var page_url = window.location.href;
        var cnt_url = "<?php echo $cnt["url"]; ?>";
        //var all_item = cnt_url;
        var own = cnt_url+'own/';
        var own1 = cnt_url+'own';
        var shared = cnt_url+'shared/';
        var shared1 = cnt_url+'shared';
        var favorites = cnt_url+'favorites/';
        var favorites1 = cnt_url+'favorites';
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");

        if(page_url == own || page_url == own1){
            $(".sidebar.sidebar-secondary.sidebar-default li.items-i-own-li").addClass("active");
        }else if(page_url == shared || page_url == shared1){
            $(".sidebar.sidebar-secondary.sidebar-default li.shared-with-me-li").addClass("active");
        }else if(page_url == favorites || page_url == favorites1){
            $(".sidebar.sidebar-secondary.sidebar-default li.favorites-li").addClass("active");
        }

    });

    $(document).on("click", ".fave-select-pass" , function() {
        var fav_pass_id = $(this).attr("data-id");
        if(fav_pass_id){
            if($(this).hasClass('icon-star-empty3')){
                update_pass_favourite_status(fav_pass_id, 1);
                $(this).removeClass('icon-star-empty3');
                $(this).removeClass('fave-select-pass');
                $(this).addClass('icon-star-full2');
                $(this).addClass('fave-select-pass');
                show_stack('success','Password added in favorites');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }else{
                update_pass_favourite_status(fav_pass_id, 0);
                $(this).removeClass('icon-star-full2');
                $(this).removeClass('fave-select-pass');
                $(this).addClass('icon-star-empty3');
                $(this).addClass('fave-select-pass');
                show_stack('success','Password removed from favorites');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }
        }
    });

//update favourite status on favourite click
function update_pass_favourite_status(fav_pass_id, value){
  if (fav_pass_id) {
    var url = "<?php echo $favorites_update_link; ?>";
    $.ajax({
      url: url,
      type: "POST",
      data: {fav_pass_id: fav_pass_id, value: value},
      beforeSend: function () {
          $("#loading").show();
      },
      success: function (returnData) {
        if (typeof returnData != "undefined") {
            var response = returnData.response;
            var dis = $('.fave-select-pass');          
        }else {
            show_stack('error','Server encounter an error');
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
           show_stack('error','Server encounter an error');
      },
      complete: function () {
        $("#loading").hide();
        $(this).removeAttr("disabled");
      }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
} 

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
            value: "<?php echo $group_id; ?>"
        }).appendTo('#form_modal_create_pass_group');

        $('.modal-password-title').text("Create Group Password");
        $("#pass_create_modal #group_password_permission_div").css("display", "block");
        $("#pass_create_modal #is_group_permission").prop("disabled", false);

        $("#pass_create_modal #create_pass_other_div").css("display", "none");
        $("#pass_create_modal #user_account_div").css("display", "none");
        $("#pass_create_modal #create_pass_other").prop("checked", false);
        $('#pass_create_modal #uacc_user_account').trigger('change');
        $("#pass_create_modal #create_pass_other").prop("disabled", true);
        $("#pass_create_modal #uacc_user_account").prop("disabled", true);
    });
});

//on edit group button click open edit group modal, on ajax call get all data
$(document).ready(function() {
   $(document).on("click","#edit_group_btn",function() {
        var group_id = "<?php echo $group_id; ?>";
        var group_title = "<?php echo $sub_page_title; ?>";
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

                $(".group_edit_modal #group_name").val("<?php echo $sub_page_title; ?>"); 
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

//jQuery Form validation for Edit group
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
                        data: {group_id: group_id,user_id:myJSON, group_name:group_name},
                        dataType: "json",
                        beforeSend: function () {
                            $('#edit-group-btn').attr('disabled', 'disabled');
                            $('#edit-group-btn-loader').show();
                        },
                        success: function(returnData) {
                            if (returnData.is_success) {
                                $('#group_edit_modal').modal('toggle');
                                show_stack('success',returnData.msg_string);
                                setTimeout(function(){location.reload();},2000);
                                //Send Email  
                                $.ajax({
                                    url: "<?php echo $password_send_email; ?>",
                                    type: 'POST',
                                    async:false,
                                });
                            } else {
                                $('#group_edit_modal').modal('toggle');
                                show_stack('error',returnData.msg_string);
                                setTimeout(function(){location.reload();},2000);
                            }
                        },
                        complete: function () {
                            $("#edit-group-btn").removeAttr("disabled");
                            $('#edit-group-btn-loader').hide();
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
<!-- /for datatable code -->