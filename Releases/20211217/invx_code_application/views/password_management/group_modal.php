<style type="text/css">
.list-item {
    background-color: #F1F1F1;
    margin: 5px 15px 2px;
    padding: 2px;
    font-size: 14px;
    line-height: 1.5;
    height: 120px;
}
.list-item h4 {
    color: #0074a2;
    margin-left: 10px;
}
.load-more {
    margin: 15px 25px;
    cursor: pointer;
    padding: 10px 0;
    text-align: center;
    font-weight:bold;
}

.select2-results__option{
    font-family: 'Proxima Nova', Georgia, sans-serif !important;
    color:#000000 !important;
}
.select2-result-repository__description{
    text-transform: none !important;
}
</style>

<?php
$is_admin = $this->auth->is_admin();
$pass_base_url = $output_data['cnt_settings']['cnt']['url'];
$group_base_url = base_url()."password/group/";
$search_user_group = $group_base_url."search_user_group/";
$group_post = $group_base_url."post/";
$group_exist = $group_base_url."group_exists/";
$get_loading_group = $group_base_url."get_loading_group/";
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$searching_group = $group_base_url."searching_group/";

//For Send Email
$password_send_email = base_url() . "password/password_email";

//Get current user details
$current_user_id = $current_user_data['uacc_id'];
$current_user_first_name = $current_user_data['first_name'];
$current_user_last_name = $current_user_data['last_name'];
$current_user_email = $current_user_data['uacc_email'];

?>
<!--Create group modal-->
<div class="modal fade group_create_modal" role="dialog" id="group_create_modal">
    <div class="modal-dialog create-group-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title text-bold">Create Group</h4></center>
            </div>
            <hr>
            <div class="modal-body create-group-modal-body">
                <form id="form_modal_create_group" method="post" class="form-horizontal create-group-frm" action="<?php echo $pass_base_url."post/" ?>" autocomplete="off" >
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="group_name" class="control-label text-bold">Group Name<span class="require-sym"> *</span> </label>
                        <input type="text" name="group_name" placeholder="Group name" class="form-control group_title" id="group_name1">
                        <?php echo form_error('group_name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 search-user-div">
                        <label for="add_people" class="control-label text-bold">Add People</label>
                        <select class="select-remote-data create_group_search" id="create_group_search_select">
                            <option value="" selected="selected">Start typing person name or email</option>
                        </select>
                        <?php echo form_error('add_people'); ?>
                        <div class="select-again_user error"></div>
                    </div>
                    
                    <div class="form-group col-xs-12 col-md-12">
                        <div class="panel panel-white panel-height group-panel-height">
                            <div class="panel-heading group-members-heading">
                                <h6 class="panel-title text-bold">Group Members<span class="require-sym"> *</span></h6>
                            </div>
                            <div class="panel-body create-group-list-body">
                                <table class='table grpCreateTbl'>
                                    
                                </table>
                                <input type="hidden" name="hid_group_members" class="form-control" id="hid_group_members">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="create-group-btn" name="create_group_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-group-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->

<script type="text/javascript">
var store_user_id = []; 
var store_user_data = [];    

//current user record display
var current_user_id = "<?php echo $current_user_id; ?>";
var current_user_first_name = "<?php echo $current_user_first_name; ?>";
var current_user_last_name = "<?php echo $current_user_last_name; ?>";
var current_user_email = "<?php echo $current_user_email; ?>";

/*Script for auto complete search and Append in div*/ 
var $eventSelect = $(".create_group_search");    
function formatRepo (repo) {
        if (repo.loading) return repo.text;

        if (typeof repo.user_image != "undefined" && repo.user_image != null){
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
    function formatRepoSelection (repo) {
        return repo.user_name || repo.text;
    }

    // Initialize
    $(".create_group_search").select2({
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
        templateResult: formatRepo, // omitted for brevity, see the source of this page
        templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
    });

$('body').on('click', '#select2-create_group_search_select-results .select2-results__option', function() {
   var $eventSelect = $(".create_group_search");
   var user_id = $(this).find("div.select-user-list").attr('data-id');
   $('.select-again_user').text(''); 

    if (user_id){
       var user_name = $(this).find("span.repository__title").text();
       var user_email = $(this).find("div.select2-result-repository__description").text();
       var user_image = $(this).find('img').attr('src');

       var myArray = { "user_id" : user_id, "user_name" : user_name, "user_email" : user_email, "user_image" : user_image };
       $('.grpCreateTbl').empty();

        if (typeof user_id != "undefined" && user_id != null && typeof user_name != "undefined" && user_name != null && typeof user_email != "undefined" && user_email != null && typeof user_image != "undefined" && user_image != null ){
           if ($.inArray(user_id, store_user_id) >= 0) {
                $('.select-again_user').text('User is already selected in group');
                //$('.select-again_user').fadeIn().delay(3000).fadeOut();
           }else if(user_id == current_user_id){
                $('.select-again_user').text('Selected user is creation of group');
                //$('.select-again_user').fadeIn().delay(3000).fadeOut();
           }else{
                store_user_id.push(user_id);
                store_user_data.push(myArray);
                $('#hid_group_members-error').remove();
           }
           store_user_data.reverse();
            if (store_user_data && store_user_data.length > 0) {
                store_user_data.forEach(function(e) {
                    $('.grpCreateTbl').append("<tr data-id='"+e.user_id+"'><td><img class='user_list_image' src='"+e.user_image+"' /></td><td><span class='text-bold'>"+e.user_name+"</span><br/>"+e.user_email+"</td><td><i class='icon-cancel-circle2 grpBtnDelete'></i></td></tr>");   
                }); 
            }
            $eventSelect.select2("close");
            $eventSelect.select2('data');
        }
    } 
});


/*Remove tr on close button click in create group list*/
$('body').on('click', '.grpBtnDelete', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");

    if (typeof row_user_id != "undefined" && row_user_id != null && row_user_id.length > 0) {
        $this.closest('tr').remove();

        store_user_data = store_user_data.filter(function( obj ) {
            return obj.user_id !== row_user_id;
        });

        store_user_id = jQuery.grep(store_user_id, function(value) {
          return value != row_user_id;
        });
    }
});

//check group name is already exists or not
$.validator.addMethod("groupNameExists", function (value, element) {
     var base_url = "<?php echo base_url(); ?>";
     let success = null;
     $.ajax({
        url: "<?php echo $group_exist; ?>",
        data: {"group_slug": value},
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
        $(".create-group-frm").validate({
            ignore: "",  
            rules: {
                group_name:{
                   required: true,
                   groupNameExists: true,
                },
                hid_group_members: {
                    required: function (element) {
                        return store_user_id.length === 0;
                    },
                },
            },
            messages: {
                group_name:{
                   required: "Please enter group name",
                },
                hid_group_members: {
                    required: "Please select user in group",
                },
            },

            errorPlacement: function(error, element) {
                if (element.attr("name") == "hid_group_members" )
                    error.insertAfter("#form_modal_create_group .group-panel-height");
                else
                    error.insertAfter(element);
            },

            submitHandler: function(form) {
                var myJSON = JSON.stringify(store_user_id);
                $.ajax({
                    url: '<?php echo $group_post; ?>',
                    type: 'POST',
                    data: $(form).serialize()+ "&user_id="+myJSON,
                    dataType: "json",
                    beforeSend: function () {
                        $('#create-group-btn').attr('disabled', 'disabled');
                        $('#crt-group-btn-loader').show();
                    },
                    success: function(returnData) {
                        if (returnData.is_success) {
                            $('#group_create_modal').modal('toggle');
                            show_stack('success',returnData.msg_string);
                            setTimeout(function(){location.reload();},2000);
                                //Send Email  
                                $.ajax({
                                    url: "<?php echo $password_send_email; ?>",
                                    type: 'POST',
                                    async:false,
                                });
                        } else {
                            $('#group_create_modal').modal('toggle');
                            show_stack('error',returnData.msg_string);
                            setTimeout(function(){location.reload();},2000);
                        }
                    },
                    complete: function () {
                        $("#create-group-btn").removeAttr("disabled");
                        $('#crt-group-btn-loader').hide();
                    }           
                });
            }

        });
    });
}); 

//Create group on modal open clear all fields
$(document).on('show.bs.modal', '#group_create_modal', function (e) {
  $(this).find('form')[0].reset();
  clear_form_fields();
});

//Create popup remove form value
function clear_form_fields(){
  $(".create-group-frm").validate().resetForm();
  $('.grpCreateTbl').empty();
  $('.select-again_user').empty();
  $('#hid_edit_group_members-error').empty();
  store_user_data = [];
  store_user_id = [];
  $(".form-control").removeClass("error");
}

//Lazy loader for group listing
$(document).ready(function(){
    var isActive = false; 
    var start_index = 0;
    var delay = 1000;
    //$(window).on('scroll', function() {
    $('.sidebar_group_listing').bind('scroll', function(){
        $('.load-more').show();
    var lastID = $('.load-more').attr('lastID');
        if (lastID) {
            if((!isActive && $(this).scrollTop() + $(this).innerHeight()>=$(this)[0].scrollHeight ) && (lastID != 0)){
                start_index += 1;
                isActive = true; 
                $.ajax({
                    async: false,
                    cache: false,
                    type:'POST',
                    url:'<?php echo $get_loading_group; ?>',
                    data:'load_id='+lastID+'&start_index='+start_index,
                    beforeSend:function(){
                        $('.load-more').show();
                    },
                    success:function(returnData){
                        if (typeof returnData != "undefined") {
                            if(start_index == 1){
                                $('.load-more').remove();
                                $('.group_list_ul').append(returnData);
                                isActive = false;
                            }else{
                                  setTimeout(function() {
                                    $('.load-more').remove();
                                    $('.group_list_ul').append(returnData);
                                    isActive = false;
                                }, delay);  
                            }
                        }
                    }
                });
            }
        }
    });
});


/*$(document).ready(function(){
    var isActive = false; 
    var start_index = 0;
    var delay = 1000;
    //$(window).on('scroll', function() {
    $('.sidebar_group_listing').scroll(function(){
    var lastID = $('.load-more').attr('lastID');
        if (lastID) {
            if((!isActive && $(window).scrollTop() == $(document).height() - $(window).height()) && (lastID != 0)){
                start_index += 1;
                isActive = true; 
                $.ajax({
                    async: false,
                    cache: false,
                    type:'POST',
                    url:'<?php echo $get_loading_group; ?>',
                    data:'load_id='+lastID+'&start_index='+start_index,
                    beforeSend:function(){
                        $('.load-more').show();
                    },
                    success:function(returnData){
                        if (typeof returnData != "undefined") {
                            console.log("start_index",start_index);
                            if(start_index == 1){
                                $('.load-more').remove();
                                $('.group_list_ul').append(returnData);
                                isActive = false;
                            }else{
                                  setTimeout(function() {
                                    $('.load-more').remove();
                                    $('.group_list_ul').append(returnData);
                                    isActive = false;
                                }, delay);  
                            }
                        }
                    }
                });
            }
        }
    });
});*/
/*Group search textbox select dropdown*/
// Format selection
function formatRepo_sidebar (repo) {
    if (repo.loading) return repo.text;

   var markup =  "<div class='search_box_title' data-id='"+repo.search_id+"'><span class='repository__title text-bold'>" + repo.search_title + "</span></div>";
    return markup;
}

function formatRepoSelection_sidebar (repo) {
    return repo.search_title || repo.text;
}

// Initialize
$(".group_search_box").select2({
    ajax: {
        url: "<?php echo $searching_group; ?>",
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
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
    minimumInputLength: 1,
    templateResult: formatRepo_sidebar, // omitted for brevity, see the source of this page
    templateSelection: formatRepoSelection_sidebar // omitted for brevity, see the source of this page
});

//on searching result listing click redirect to specific page
$('body').on('click', '#select2-group_search_box-results .select2-results__option', function() {
    $this = $(this);
    var $eventSelect_sidebar = $(".group_search_box");
    var pass_base_url = "<?php echo $pass_base_url; ?>"; 
    var search_group_id = $this.find(".search_box_title").attr("data-id");

    if (typeof search_group_id !== "undefined" && search_group_id !== null) {
        var redirect_url = pass_base_url+"group/"+search_group_id+"/";
        window.location.href = redirect_url;
    }else {
      show_stack('error','Server encounter an error');
    }

    $eventSelect_sidebar.select2("close");
    $eventSelect_sidebar.select2('data');
});
</script>
