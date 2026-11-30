<?php
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
$i_have_shared = $shared_with_me = $assign_with_me= FALSE;
$shared_class = "";
$favo_blank_class;
$i_shared_main_div;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
    
    $password_permission = $cnt_child["cnt_24_1"];
    $group_permission = $cnt_child["cnt_24_5"];
}
$current_user_id = $this->auth->get_user_id();
$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";
$filter_link = $cnt["url"] . "filter_data/";
$favorites_update_link = $cnt["url"] . "favorites_update/";
$group_base_url = base_url()."password/share/";
$get_shared_details = $group_base_url."get_shared_details/";
$pass_user = base_url()."assets/images/pass_user.png";
$pass_group = base_url()."assets/images/pass_group.png";

$i_shared = $this->config->item('password_list_type')['i_shared'];
$shared_me = $this->config->item('password_list_type')['shared_with_me'];
$assign_me = $this->config->item('password_list_type')['assign_me']; //get assign me password list config
if($pass_list_type == $i_shared){
    $i_have_shared = true;
    $favo_blank_class = " i-shared-fav-hed";
    $shared_class = "i-shared-bred";
    $i_shared_main_div = "ishared-main-div";
}elseif($pass_list_type == $shared_me){
    $shared_with_me = true;
    $shared_class = "i-shared-bred";
    $i_shared_main_div = "ishared-main-div";
}elseif($pass_list_type == $assign_me){
    $assign_with_me = true;
    $shared_class = "i-shared-bred";
    $i_shared_main_div = "ishared-main-div";
}

//For Send Email
$password_send_email = base_url() . "password/password_email";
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
    #select2-shared_user_account-results .select2-results__option[aria-selected=true],#select2-shared_with_me_user-results .select2-results__option[aria-selected=true],
    #select2-type-results .select2-results__option[aria-selected=true]{
        color: #fff !important;
    }
    .ishared-main-div{
       position: relative; 
    }
    .shared-user-div{
        width: 320px;
        margin: 10px 0px 0px 10px;
        position: absolute; 
        left: 315px; 
        z-index: 1;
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

<div class="page-header page-header-default">
<?php $all_items_url =  (!empty($sub_page_title)) ? $cnt["url"] : NULL; ?>
    <div class="breadcrumb-line pass-breadcrumb <?= $shared_class; ?>">
        <ul class="breadcrumb">
            <?php
                if($all_items_url){
                    echo "<li><a href='".$all_items_url."'><i class='position-left'></i> All Items</a></li>";
                    echo "<li class='active'> ".$sub_page_title."</li>";
                }else{
                    echo "<li class='active' style='margin-left: 10px;'> All Items</li>";
                }
            ?>
        </ul>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row <?= $i_shared_main_div ?>">
    <div class="clearfix"></div>

<?php  if($pass_list_type == $i_shared){ ?>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group shared-user-div">
        <select class="select2_group select form-control" name="shared_user_account" id="shared_user_account" data-placeholder="Shared Users and Groups">
            <?php
            $i_shared_get_user_list = i_shared_get_user_list($current_user_id);
            $i_shared_get_group_list = i_shared_get_group_list($current_user_id);
            $get_shared_data = array_merge($i_shared_get_user_list, $i_shared_get_group_list);
            if (isset($get_shared_data) && !empty($get_shared_data) && count($get_shared_data) > 0) {
                $user_group = set_value('shared_user_account');
                echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                $get_shared_data = msort($get_shared_data, 'shared_name');
                foreach ($get_shared_data as $key => $value) {
                    if($value['to_uacc_id']){
                        $user_type = 1;
                    }elseif($value['password_group_id']){
                        $user_type = 2;
                    }
                    echo "<option data-type='".$user_type."' " . ((isset($user_group) && intval($user_group) == intval($value['shared_id'])) ? "selected='selected'" : "") . "value='" . $value['shared_id'] . "'>" . strval($value['shared_name']) . " </option>";
                }
            } else {
                echo "<option value='' >Select User</option>";
            }
            ?>
        </select>
    </div>
    <?php }elseif($pass_list_type == $shared_me){ ?>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group shared-user-div">
            <select class="select2_group select form-control" name="shared_with_me_user" id="shared_with_me_user" data-placeholder="Shared with me Users">
                <?php
                $get_shared_data = shared_with_me_user_list($current_user_id);
                //$i_shared_get_group_list = i_shared_get_group_list($current_user_id);
                //$get_shared_data = array_merge($shared_with_me_user_list, $i_shared_get_group_list);
                if (isset($get_shared_data) && !empty($get_shared_data) && count($get_shared_data) > 0) {
                    $user_group = set_value('shared_with_me_user');
                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                    $get_shared_data = msort($get_shared_data, 'shared_name');
                    foreach ($get_shared_data as $key => $value) {
                        /*if($value['to_uacc_id']){
                            $user_type = 1;
                        }elseif($value['password_group_id']){
                            $user_type = 2;
                        }*/
                        echo "<option data-type='1' " . ((isset($user_group) && intval($user_group) == intval($value['shared_id'])) ? "selected='selected'" : "") . "value='" . $value['shared_id'] . "'>" . strval($value['shared_name']) . " </option>";
                    }
                } else {
                    echo "<option value='' >Select User</option>";
                }
                ?>
            </select>
        </div>
    <?php }elseif($pass_list_type == $assign_me){ 
        $is_admin = $this->auth->is_admin();
        ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-4 col-md-6 col-sm-4 col-xs-12 form-group shared-user-div assign-with-me">
                <select class="select2_group select form-control" name="assign_with_me" id="assign_with_me" data-placeholder="Assign with me Users">
                    <?php
                    if($is_admin){
                        $get_shared_data = get_assign_user_id();
                    }else{
                        $get_shared_data = get_assign_user_id($current_user_id);
                    }
                    if (isset($get_shared_data) && !empty($get_shared_data) && count($get_shared_data) > 0) {
                        $user_group = set_value('assign_with_me');
                        echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                        $get_shared_data = msort($get_shared_data, 'created_by_username');
                        foreach ($get_shared_data as $key => $value) {
                            echo "<option data-type='1' " . ((isset($user_group) && intval($user_group) == intval($value['resign_uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['resign_uacc_id'] . "'>" . strval($value['created_by_username']) . " </option>";
                        }
                    } else {
                        echo "<option value='' >Select User</option>";
                    }
                    ?>
                </select>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group">
                    <button type="button" class="btn btn-primary" id="assignBtn">Check assign users</button>
                </div>
            </div>
        </div>
    <?php } ?>

        <table id="all_user_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th><i class="icon-star-empty3<?php echo $favo_blank_class; ?>"></i></th>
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

<!-- for datatable code -->

<script type="text/javascript">
    var all_user_list = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var i_have_shared = "<?php echo $i_have_shared; ?>";
    var shared_with_me = "<?php echo $shared_with_me; ?>";
    var assign_me = "<?php echo $assign_me; ?>";

    $(document).ready(function () {
        load_datatable();
        //For delete password script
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
                            if (returnData.is_success) {
                                if(delete_pass_row){
                                    all_user_list.row(delete_pass_row).remove().draw(false);
                                }
                                all_user_list.draw();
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

    //on shared user account change
    $('body').on('change', '#shared_user_account', function() {
        load_datatable();
    });

    $('body').on('change', '#shared_with_me_user', function() {
        load_datatable();
    });
    
    $('body').on('change', '#assign_with_me', function() {
        load_datatable();
    });

    function load_datatable(){
        var shared_user_account = shared_user_type = shared_with_me_user = null;
        var pass_list_type = "<?php echo $pass_list_type ?>";
        if(i_have_shared){
            var shared_user_account = $('#shared_user_account').val();
            var shared_user_type = $('#shared_user_account option:selected').data('type');
            var pass_data = {"pass_list_type": pass_list_type, "shared_user_account": shared_user_account, "shared_user_type": shared_user_type};
        }else if(shared_with_me){
            var shared_with_me_user = $('#shared_with_me_user').val();
            var pass_data = {"pass_list_type": pass_list_type, "shared_with_me_user": shared_with_me_user};
        }else if(assign_me){
            var assign_with_me = $('#assign_with_me').val();
            var pass_data = {"pass_list_type": pass_list_type, "assign_with_me": assign_with_me};
        }else{
            var pass_data = {"pass_list_type": pass_list_type};
        }
        all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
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
    }

    //not open dropdown after clear
    $("#shared_user_account, #shared_with_me_user").select2({
        allowClear: true
    }).on("select2:unselecting", function(e) {
        $(this).data('state', 'unselected');
    }).on("select2:open", function(e) {
        if ($(this).data('state') === 'unselected') {
            $(this).removeData('state'); 
            var self = $(this);
            setTimeout(function() {
                self.select2('close');
            }, 0);
        }    
    });

    //Add active class
    $(document).ready(function(){
        var page_url = window.location.href;
        var cnt_url = "<?php echo $cnt["url"]; ?>";
        //var all_item = cnt_url;
        var own = cnt_url+'own/';
        var own1 = cnt_url+'own';
        var ishared = cnt_url+'ishared/';
        var ishared1 = cnt_url+'ishared';
        var shared = cnt_url+'shared/';
        var shared1 = cnt_url+'shared';
        var favorites = cnt_url+'favorites/';
        var favorites1 = cnt_url+'favorites';
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");

        if(page_url == own || page_url == own1){
            $(".sidebar.sidebar-secondary.sidebar-default li.items-i-own-li").addClass("active");
        }else if(page_url == ishared || page_url == ishared1){
            $(".sidebar.sidebar-secondary.sidebar-default li.i-shared-li").addClass("active");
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
              waitingDialog.show('Please Wait...');
          },
          success: function (returnData) {
            if (typeof returnData != "undefined") {
                var response = returnData.response;
                var dis = $('.fave-select-pass');
                /*if(response == 1){
                    dis.removeClass('icon-star-empty3');
                    dis.removeClass('fave-select-pass');
                    dis.addClass('icon-star-full2');
                    dis.addClass('fave-select-pass');
                    show_stack('success','Password added in favorites');
                }else if(response == 2){
                    dis.removeClass('icon-star-full2');
                    dis.removeClass('fave-select-pass');
                    dis.addClass('icon-star-empty3');
                    dis.addClass('fave-select-pass');
                    show_stack('success','Password removed from favorites');
                }*/
              
            }else {
                show_stack('error','Server encounter an error');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
               show_stack('error','Server encounter an error');
          },
          complete: function () {
            $(this).removeAttr("disabled");
             waitingDialog.hide();
          }
        });
      }else{
        show_stack('error','Server encounter an error');
      }
    } 

    //for shared user and group display with icon
    $(document).ready(function(){
      $("#shared_user_account, #shared_with_me_user").select2({
       templateResult: formatState,
       allowClear: true,
      });
    });

    function formatState (state) {
        var user_icon;
        var data_type = $(state.element).attr("data-type");
        if(data_type == 1){
            var user_icon = "icon-user";
        }else if(data_type == 2){
            var user_icon = "icon-users";
        }

        if (!state.id) { return state.text; }
          var $state = $(
           //'<span ><img sytle="display: inline-block;margin-bottom: 4px; margin-right: 4px;" height="12px;" width="15px;" src="'+pass_image+'" /> ' + state.text + '</span>'
           '<span ><i style="font-size:15px;" class=" '+user_icon+' "></i> '+state.text+'</span>'
          );
          return $state;
    }


    // Clear modal fields on open
    $(document).on("click", "#assignBtn", function () {
        $('#assign_modal').modal('show');
        $('.assigned_table_list_username').empty(); // Clear the table
        var static_owner_entry = '<tr><td class="text-center text-bold">No user found</td></tr>';
        $('.assigned_table_list_username').append(static_owner_entry); // Add static owner entry
    });

</script>
<!-- /for datatable code -->