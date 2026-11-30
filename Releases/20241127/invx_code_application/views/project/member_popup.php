<?php
$member_tab = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $childs = $child["childs"];
    $is_cnt_settings = TRUE;
}
$search_user_auto = $cnt["url"] . "search_user_auto/";
$get_project_member = $cnt["url"] . "get_project_member/";
$post_project_member = $cnt["url"] . "post_project_member/";
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$load_members_page = $cnt_url."load_members/";
$current_user = $this->current_user["uacc_id"];
$pro_id = $output_data['get_project_details'][0]['project_id'];
$getPermission = get_user_roles($current_user, $pro_id);
$user_role = $roles;
if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_update")) || $getPermission[0]['is_update'] == 3) {
    $isAllowEdit = TRUE;
}

if ($getPermission[0]['is_insert'] == IS_PROJECT_INSERT) {
    $isAllowAdd = TRUE;
}
//check if request from member tab then true
if(isset($member_popup_type) && !empty($member_popup_type)){
    $member_tab = TRUE;
}
$is_admin = $this->auth->is_admin();
?>

<div class="modal fade" role="dialog" id="member_modal">
    <div class="modal-dialog share-password-dialog">
        <div class="modal-content">
            <div class="modal-header share-modal-header">
                <button type="button" class="close share-modal-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <div class="modal-title text-bold"><h4 class='member-modal-title text-bold' id="member_modal_title">TEST</h4></div>
            </div>
            <hr class='share-modal-hr'>
            <div class="modal-body share-password-modal-body">
                <form id="form_modal_share_password" method="post" class="form-horizontal share-password-frm" autocomplete="off" >
                <?php if($isAllowAdd || $is_admin){?>
                    <div class="form-group col-xs-12 col-md-12 search-user-div">
                        <label for="add_people" class="control-label text-bold">Add People</label>
                        <select class="create_group_search" id="create_group_search">
                            <option value="" selected="selected">Start typing user name </option>
                        </select>
                        <?php echo form_error('add_people'); ?>
                        <div class="select-again_user error"></div>
                    </div>
                <?php } ?>

                    <div class="form-group col-xs-12 col-md-12">
                        <div class="form-group share-user-list">
                            <div class="panel panel-white panel-height group-panel-height">    
                                <div class="panel-heading group-members-heading">
                                    <h6 class="panel-title text-bold">Users</h6>
                                </div>
                                <div class="panel-body create-member-list-body">
                                    <table class='table grpCreateTbl'>
                                    </table>
                                </div>
                            </div>    
                        </div>
                    </div>
                    <div class="modal-footer">
                        <?php if($isAllowAdd || $is_admin){?>
                            <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="member_create_submit" name="member_create_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="member_create_submit_loader"></i>Save</button>
                        <?php } ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
var store_user_id = []; 
var store_user_data = [];
var static_user_data = [];
var member_list_display = null;
var member_tab = "<?php echo $member_tab; ?>";
var load_members_page = "<?php echo $load_members_page; ?>";

//Script for auto complete search and Append in div 
var $eventSelect = $("#create_group_search");

function formatRepo_mem (repo) {
    if (repo.loading) return repo.text;

    if (repo.user_image){
        var image_path = "<?php echo $user_image_url; ?>"+repo.user_image;
    }else{
        var image_path = "<?php echo $default_user_image; ?>";
    }

   var markup = "<div class='select2-result-repository clearfix select-user-list' data-id='"+repo.uacc_id+"' data-desg='"+repo.desg_name+"'>" +
        "<div class='select2-result-repository__avatar'><img class='user_list_image' src='"+image_path+"' /></div>" +
        "<div class='select2-result-repository__meta'>" +
        "<div class='select2-result-repository__title'><span class='repository__title text-bold'>" + repo.user_name + "</span></div>";
        markup += "<div class='select2-result-repository__description'>" + repo.user_email + "</div>";
        markup +="</div></div>";
    return markup;
}

// Format selection
function formatRepoSelection_mem (repo) {
    return repo.user_name || repo.text;
}

let userUrl = "<?php echo $search_user_auto; ?>";

// Initialize
$('#create_group_search').select2({
    dropdownCssClass: "pass_member_select2", //css class
    ajax: {
        url: userUrl,
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                q: params.term, // search term
                page: params.page,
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
    templateResult: formatRepo_mem, // omitted for brevity, see the source of this page
    templateSelection: formatRepoSelection_mem // omitted for brevity, see the source of this page
});

$('body').on('click', '#select2-create_group_search-results .select2-results__option', function() {
   var $eventSelect = $(".create_group_search");
   var uacc_id = $(this).find("div.select-user-list").attr('data-id');
   var desg_name = $(this).find("div.select-user-list").attr('data-desg');
   $('.select-again_user').text(''); 
   var admin = '<?php echo $is_admin; ?>';
   var isAllowEdit = '<?php echo $isAllowEdit; ?>';

    if (uacc_id){
       var user_name = $(this).find("span.repository__title").text();
       var user_email = $(this).find("div.select2-result-repository__description").text();
       var user_image = $(this).find('img').attr('src');

       var myArray = { "uacc_id" : uacc_id, "user_role" : "0", "member_name" : user_name, "desg_name" : desg_name };

       $('.grpCreateTbl').empty();

        if (uacc_id && user_name){
           if ($.inArray(uacc_id, store_user_id) >= 0) {
                $('.select-again_user').text('User is already selected in project');
                //$('.select-again_user').fadeIn().delay(3000).fadeOut();
           }else{
                store_user_id.push(uacc_id);
                store_user_data.push(myArray);
                $('#hid_group_members-error').remove();
           }
           //store_user_data.reverse();
            if (store_user_data && store_user_data.length > 0) {
                var count = 1;
                var close_btn = "";
                store_user_data.forEach(function(e) {
                    if(isAllowEdit || admin){
                        close_btn = "<td><i class='icon-cancel-circle2 remove-row-list' title='Remove'></i></td>";
                    }else{
                        close_btn = "<td></td>";
                    }
                    $('.grpCreateTbl').append("<tr data-id='"+e.uacc_id+"'><td>"+count+"</td><td><span>"+e.member_name+"</span></td><td>"+e.desg_name+"</td>"+close_btn+"</tr>");
                    count++;
                }); 
            }
            $eventSelect.select2("close");
            $eventSelect.select2('data');
        }
    } 
});

//On click on member count call Ajax for Get Members Details
$('body').on('click', '.member-count-listing', function() {
    var pro_id = $(this).attr("pro-id");
    var pro_name = $(this).attr("pro-name");
    var pro_count = $(this).attr("pro-count");
    var isAllowEdit = '<?php echo $isAllowEdit; ?>';
    var admin = '<?php echo $is_admin; ?>';
    if (pro_id) {
        var url = "<?php echo $get_project_member; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {pro_id: pro_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if(returnData.is_success){    
                    $('.share_table_list_username').empty();
                    store_user_id = [];  
                    store_user_data = [];
                    $('.grpCreateTbl').empty();
                    var close_btn = "";
                    var data = returnData.items;
                    if (data && data.length > 0) {
                        var i = 1;
                        data.forEach(function(e) {
                            if( e.uacc_id ){
                                var userArray = { "uacc_id" : e.uacc_id, "user_role": e.user_role, "member_name" : e.member_name, "desg_name" : e.desg_name };
                                store_user_id.push(e.uacc_id);
                                store_user_data.push(userArray);
                                if(isAllowEdit || admin){
                                    close_btn = "<td><i class='icon-cancel-circle2 remove-row-list' title='Remove'></i></td>";
                                }else{
                                    close_btn = "<td></td>";
                                }

                                member_list_display = "<tr data-id='"+e.uacc_id+"'><td>"+i+"</td><td><span>"+e.member_name+"</span></td><td>"+e.desg_name+"</td>"+close_btn+"</tr>";
                                $('.grpCreateTbl').append(member_list_display);    
                            }i++;
                        }); 

                        //open popup modal
                        var header_display = pro_name+" ("+pro_count+" Members)";
                        $('#member_modal_title').text(header_display);
                        $('#member_create_submit').attr('data-id', pro_id);
                        $("#member_modal").modal({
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
        show_stack('error','Project id not found');
      }
});

//on click on save button of Add user in project
$('body').on('click', '#member_create_submit', function() {
    var post_member_data = [];
    var pro_id = $(this).attr("data-id");
    if (pro_id){
        store_user_data.forEach(function(e) {
            if(e.user_role != 1){
                var postArray = { "uacc_id" : e.uacc_id, "user_role": e.user_role };
                post_member_data.push(postArray);
            }   
        });
    
        var myJSON_uers = JSON.stringify(post_member_data);
         $.ajax({
            url: '<?php echo $post_project_member; ?>',
            type: 'POST',
            data: {pro_id: pro_id, store_member_data: myJSON_uers },
            dataType: "json",
            beforeSend: function () {
                $('#member_create_submit').attr('disabled', 'disabled');
                $('#member_create_submit_loader').show();
            },
            success: function(returnData) {
                if (returnData.is_success) {
                    $('#member_modal').modal('toggle');
                    show_stack('success',returnData.msg_string);
                    //member page load after add member
                    if(member_tab){
                        waitingDialog.show('Please Wait...');
                        var pro_para = {'pro_id': pro_id}
                        $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                            waitingDialog.hide();
                        });
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 2000);
                    }else{
                        setTimeout(function(){location.reload();},2000);
                    }
                } else {
                    $('#member_modal').modal('toggle');
                    show_stack('error',returnData.msg_string);
                }
            },
            complete: function () {
                $("#member_create_submit").removeAttr("disabled");
                $('#member_create_submit_loader').hide();
            }           
        });
    }else{
        show_stack('error','Server encounter an error');
    }
});

//Remove tr on close button click in Share password list
$('body').on('click', '.remove-row-list', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");

    if (row_user_id && row_user_id.length > 0) {
            store_user_data = store_user_data.filter(function( obj ) {
                return obj.uacc_id !== row_user_id;
            });
            store_user_id = jQuery.grep(store_user_id, function(value) {
              return value != row_user_id;
            });
            $this.closest('tr').remove();
    }else{
        show_stack('error','Server encounter an error');
    }
});

//clear records when close member popup
$('#member_modal').on('hidden.bs.modal', function(){
    $("#body").css("padding-right", "0px");
    $("#body").removeClass("modal-open-custom");
    $('.grpCreateTbl').empty();
    $('.select-again_user').text('');
     store_user_id = [];  
     store_user_data = [];
});

$(".select").select2(); //load select 2 

</script>