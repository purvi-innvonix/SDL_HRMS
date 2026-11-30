<?php
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
$all_password_permission = FALSE;
$all_group_permission = FALSE;
$all_group_update_permission = FALSE;
$group_update_permission = FALSE;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;

    $get_all_password_permission = $cnt_child["cnt_24_6"];
    $get_all_group_permission = $cnt_child["cnt_24_7"];
    $get_group_permission = $cnt_child["cnt_24_5"];

    if($this->auth->is_privileged($get_all_password_permission["privilege_key"], $this->load->get_var("can_view")) ){
        $all_password_permission = true;
    }

    if($this->auth->is_privileged($get_all_group_permission["privilege_key"], $this->load->get_var("can_view")) ){
        $all_group_permission = true;
    }

    if($this->auth->is_privileged($get_all_group_permission["privilege_key"], $this->load->get_var("can_update")) ){
        $all_group_update_permission = true;
    }

    if($this->auth->is_privileged($get_group_permission["privilege_key"], $this->load->get_var("can_update")) ){
        $group_update_permission = true;
    }
}

$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";
$filter_link = $cnt["url"] . "filter_data/";
$groups_filter_link = $cnt["url"] . "groups_filter_data/";
$favorites_update_link = $cnt["url"] . "favorites_update/";
$group_base_url = base_url() . "password/group/";
$search_user_group = $group_base_url."search_user_group/";
$get_group_user_list = $group_base_url. "get_group_user_list/";
$is_admin = $this->auth->is_admin();
$change_ownership_link = $cnt["url"] . "change_ownership/";
//page type get
$my_group_type = $this->config->item('password_list_type')['my_group'];

//For Send Email
$password_send_email = base_url() . "password/password_email";
$is_admin = $this->auth->is_admin();
?>

<style type="text/css">
    #select2-user_account-results .select2-results__option[aria-selected=true],
    #select2-type-results .select2-results__option[aria-selected=true]{
        color: #fff !important;
    }
    .user-div{
        margin-top: 26px;
    }
    .type-div{
        margin-top: 26px;   
    }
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
    .tabbable .nav.nav-tabs {
        background-color: #eeeeee;
        margin-bottom: 0 !important;
    }
    input[type="radio"], label.form-check-span{
        margin: 0;
    }
    /* .text-danger {
        color: red;
    } */
    /* End slider css */
</style>
<!-- Ownership change modal  -->
<div class="modal fade" id="change_ownership_modal" tabindex="" aria-labelledby="ownershipModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ownershipModalLabel">Change Ownership</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form id="ownershipForm" method="post">
                    <!-- Radio Buttons -->
                    <div class="form-group">
                        <label>Select Action:</label>
                        <div class="radio-btn-group">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="actionType" id="changeOwnership" value="change_ownership" checked>
                                <label class="form-check-span" for="changeOwnership">Change Ownership</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="actionType" id="assignToUser" value="assign_to_user">
                                <label class="form-check-span" for="assignToUser">Assign to User</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="fromSelect">From:</label>
                        <select class="select2_group select form-control has-required" id="fromSelect" name="fromSelect">
                            <!-- Populate with PHP -->
                            <?php
                            $get_user_active_short_list = get_password_user_active_list();
                            if (isset($get_user_active_short_list) && !empty($get_user_active_short_list)) {
                                echo "<option disabled='disabled' value='' selected='selected'>Select User</option>";
                                foreach ($get_user_active_short_list as $key => $value) {
                                    echo "<option value='" . $value['uacc_id'] . "'>" . htmlspecialchars($value['first_name'] . " " . $value['last_name']) . "</option>";
                                }
                            } else {
                                echo "<option value='' >Select User</option>";
                            }
                            ?>
                        </select>
                        <?php echo form_error('fromSelect'); ?>
                        <div class="text-danger" id="fromSelectError"></div>
                    </div>
                    <div class="form-group">
                        <label for="toSelect">To:</label>
                        <select class="select2_group select form-control has-required toSelect" id="toSelect" name="toSelect">
                            <!-- Populate with PHP -->
                            <?php
                            if (isset($get_user_active_short_list) && !empty($get_user_active_short_list)) {
                                echo "<option disabled='disabled' value='' selected='selected'>Select User</option>";
                                foreach ($get_user_active_short_list as $key => $value) {
                                    echo "<option value='" . $value['uacc_id'] . "'>" . htmlspecialchars($value['first_name'] . " " . $value['last_name']) . "</option>";
                                }
                            } else {
                                echo "<option value='' >Select User</option>";
                            }
                            ?>
                        </select>
                        <?php echo form_error('fromSelect'); ?>
                        <div class="text-danger" id="toSelectError"></div>
                    </div>
                    <input type="hidden" name="editdata" id="editdata" value="">
                    <input type="hidden" name="pswd_id" id="pswd_id" value="">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveButton">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Ownership change modal End   -->

<div class="page-header page-header-default">
  <?php /* ?>  <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($display_title) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div> <?php */ ?>

<?php /*  $all_items_url =  (!empty($sub_page_title)) ? $cnt["url"] : NULL; ?>
    <div class="breadcrumb-line pass-breadcrumb">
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
    </div> <?php */ ?>

</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="panel-heading padding-tb-0 all-pass-panel" >
    <ul class="nav">
        <!-- <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8"> -->
            <div class="salary_generate_div">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group all-contain-div">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group">
                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="Users">
                                <!-- <option>All</option> -->
                                <?php
                                $get_user_active_short_list = get_password_user_active_list();
                                if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                                    $user_group = set_value('user_account');
                                    if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['leav_uacc_id'] : NULL);
                                    }
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                                    foreach ($get_user_active_short_list as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . " (" .$value['total_passwords']. ") </option>";
                                    }
                                } else {
                                    echo "<option value='' >Select User</option>";
                                }
                                ?>
                            </select>
                        </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group" id="all-users-label">
                                    <label class="control-label" for="all_users_list" style="padding-top: 5px;">All Users:</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group" style="padding-left: 0px;margin-left: -5px;"> 
                                    <div class="clearfix"></div>
                                    <label class="switch">
                                      <input type="checkbox" name="all_users_list" id="all_users_list" value="1">
                                      <span class="slider round"></span>
                                    </label>
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group" id="delete-label" style="margin-left: 15px;">
                                    <label class="control-label" for="deleted">Deleted:</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group all-delete-div" style="padding-left: 0px;margin-left: -12px;"> 
                                    <div class="clearfix"></div>
                                    <label class="switch">
                                      <input type="checkbox" name="deleted" id="deleted" value="1">
                                      <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>

                            <!-- <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 deleted-div">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 form-group" id="delete-label">
                                    <label class="control-label" for="deleted">Deleted:</label>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 form-group all-delete-div"> 
                                    <div class="clearfix"></div>
                                    <label class="switch">
                                      <input type="checkbox" name="deleted" id="deleted" value="1">
                                      <span class="slider round"></span>
                                    </label>
                                </div>
                            </div> -->
                            <?php if($is_admin){ ?>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <button type="button" data-toggle="modal" data-target="#change_ownership_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip" class="btn btn-primary Change_Ownership_button" data-original-title="" title="">Change Ownership</button>
                                </div>
                           <?php } ?>
                        </div>
                    </div>
                </div>
           <!--  </form> -->
        </ul>
    </div>

<div class="row">
    <div class="tabbable all-pass-list-tab">
        <div class="nav-group-tab-btn">
        <?php 
            if($all_password_permission && !$all_group_permission){
                $ul_width = "width:25% !important;";
            }else if(!$all_password_permission && $all_group_permission){
                $ul_width = "width:30% !important;";
            }else{
                $ul_width = "width:100% !important;";
            }
        ?>    

            <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified navbar-tabs group-pass-list-ul" style="<?php echo $ul_width; ?>">

            <?php  if($all_password_permission) {?>
                <li class="active all-passwords-tab" id="all_pass_list" data-tab='1'><a href="#solid-tab1" data-toggle="tab"><b>Passwords</b></a></li>
            <?php  } ?>

            <?php  if($all_group_permission) {?>
                <li class="all-groups-tab" data-tab='2' id="all_group_list"><a href="#solid-tab2" data-toggle="tab"><b>Groups</b></a></li>
            <?php  } ?>  

            <?php  if($all_group_permission) {?>
                <li class="my-groups-tab" data-tab='3' id="my_group_list"><a href="#solid-tab3" data-toggle="tab"><b>My Groups</b></a></li>
            <?php  } ?>  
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
                <table id="all_groups_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><i class="icon-star-empty3"></i></th>
                            <th><span class="all_pass_group_name">Group Name </span></th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <?php if($all_group_update_permission){ ?>
                            <th>ACTION</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="solid-tab3">
                <table id="my_groups_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th><i class="icon-star-empty3"></i></th>
                            <th><span class="all_pass_group_name">Group Name </span></th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <?php if($group_update_permission || $all_group_update_permission){ ?>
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

<!-- create password popup modal -->
<?php $this->load->view('password_management/edit_group'); ?>
<!-- End code -->   

<!-- <span class="context-menu-one btn btn-neutral">right click me</span> -->
<!-- for datatable code -->

<script type="text/javascript">
    var password_id = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;

    var all_password_permission = "<?php echo $all_password_permission; ?>";
    var all_group_permission = "<?php echo $all_group_permission; ?>";

    $(document).ready(function () {
        if(all_password_permission){
            load_datatable();
        }else if(all_group_permission){
            load_groups_table();
            $( ".all-groups-tab" ).addClass( "active" );
            $( "#solid-tab1" ).removeClass( "active" );
            $( "#solid-tab2" ).addClass( "active" );
        } 
    });

    //By clicking on passwords tab
    $('body').on('click', '#all_pass_list', function() {
        if(all_password_permission){  
            load_datatable();
        }
    });

    //By clicking on groups get all groups listing
    $('body').on('click', '#all_group_list', function() {
        if(all_group_permission){
            load_groups_table();
        }
    });

    //By clickking on My group get all my group data
    $('body').on('click', '#my_group_list', function() {
        if(all_group_permission){
            load_mygroups_table();
        }
    });    

    //By clicking change filtering listing in all passwords and group
    $('body').on('change', '#user_account, #deleted, #all_users_list', function() {
        var data_tab = $("ul.group-pass-list-ul li.active").attr('data-tab');
        if(data_tab == 1){
            load_datatable();            
        }else if(data_tab == 2){
            load_groups_table();
        }else{
            load_mygroups_table();
        }
    });

    //not open dropdown after clear
    $("#user_account").select2({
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

    //password data table
    function load_datatable(){
        var user_account = $('#user_account').val();
        var deleted = ($('#deleted').prop("checked") == true) ? (1) : '';
        var all_users_list = ($('#all_users_list').prop("checked") == true) ? (1) : '';
        var pass_list_type = "<?php echo $pass_list_type ?>";
        var all_user_list = $('#all_user_list')/*.on( 'init.dt', function () {
                waitingDialog.hide();
            } )*/.DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[6, "desc"]],
            "ajax": {
                "url": "<?=$filter_link?>",
                "data": {"pass_list_type": pass_list_type,
                         "user_account" : user_account,
                         "deleted" : deleted,
                         "all_users_list" : all_users_list,
                        },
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
                var value = $(row).find("td:eq(1)").find("span").hasClass('delete-pass-class');
                if(value){
                    $(row).addClass('delete-pass-class');
                }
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

    //group data table
    function load_groups_table(){
        var user_account = $('#user_account').val();
        var deleted = ($('#deleted').prop("checked") == true) ? (1) : '';
        var all_users_list = ($('#all_users_list').prop("checked") == true) ? (1) : '';
        var all_groups_list = $('#all_groups_list')/*.on( 'init.dt', function () {
                            waitingDialog.hide();
                        } )*/.DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,     
            "destroy": true,
            "order": [[1, "ASC"]],
            "ajax": {
                "url": "<?=$groups_filter_link?>",
                "data": {"user_account" : user_account,
                         "deleted" : deleted,
                         "all_users_list" : all_users_list,
                        },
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
                var value = $(row).find("td:eq(1)").find("a").hasClass('delete-pass-class');
                if(value){
                    $(row).addClass('delete-pass-class');
                }
            },
            "columnDefs": [{"targets": [ 2,3 ],"orderable": true,className: "text-left"},
                            {"targets": [ 1 ],"orderable": true,className: "text-left", width:"35%"},
                            {"targets": [ 4 ],"orderable": false,className: "text-center"},
                            {"targets": [ 0 ],"orderable": false, "visible":false, className: "text-center"}    
                          ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }              
        });

        $('#all_groups_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_groups_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });                

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    //Load my group list tab
    function load_mygroups_table(){
        var pass_list_type = "<?php echo $pass_list_type ?>";
        var user_account = $('#user_account').val();
        var deleted = ($('#deleted').prop("checked") == true) ? (1) : '';
        var all_users_list = ($('#all_users_list').prop("checked") == true) ? (1) : '';
        var my_groups_list = $('#my_groups_list').on( 'init.dt', function () {
                            waitingDialog.hide();
                        } ).DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,     
            "destroy": true,
            "order": [[1, "ASC"]],
            "ajax": {
                "url": "<?=$groups_filter_link?>",
                "data": {"deleted" : deleted,
                         "all_users_list" : all_users_list,   
                         "pass_list_type": pass_list_type,
                         "user_account": user_account,
                        },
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
                var value = $(row).find("td:eq(1)").find("a").hasClass('delete-pass-class');
                if(value){
                    $(row).addClass('delete-pass-class');
                }
            },
            "columnDefs": [{"targets": [ 2,3 ],"orderable": true,className: "text-left"},
                            {"targets": [ 1 ],"orderable": true,className: "text-left", width:"35%"},
                            {"targets": [ 4 ],"orderable": false,className: "text-center"},
                            {"targets": [ 0 ],"orderable": false, "visible":false, className: "text-center"}    
                          ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }              
        });

        $('#my_groups_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#my_groups_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    //Add active class
    $(document).ready(function(){
        var page_url = window.location.href;
        var cnt_url = "<?php echo $cnt["url"]; ?>";
        //var all_item = cnt_url;
        var all = cnt_url+'all/';
        var all1 = cnt_url+'all';
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");

        if(page_url == all || page_url == all1){
            $(".sidebar.sidebar-secondary.sidebar-default li.all-passwords").addClass("active");
        }

    });

    $(document).on("click", ".fave-select-pass" , function() {
        var fav_pass_id = $(this).attr("data-id");
        var is_group = $(this).attr("data-title");
        if(fav_pass_id){
            if($(this).hasClass('icon-star-empty3')){
                update_pass_favourite_status(fav_pass_id, 1, is_group);
                $(this).removeClass('icon-star-empty3');
                $(this).removeClass('fave-select-pass');
                $(this).addClass('icon-star-full2');
                $(this).addClass('fave-select-pass');
                show_stack('success','Password added in favorites');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }else{
                update_pass_favourite_status(fav_pass_id, 0, is_group);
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
function update_pass_favourite_status(fav_pass_id, value, is_group){
  if (fav_pass_id) {
    if(is_group){
        var data_post = {fav_pass_id: fav_pass_id, value: value, is_group:is_group };
    }else{
        var data_post = {fav_pass_id: fav_pass_id, value: value };
    }
    var url = "<?php echo $favorites_update_link; ?>";
    $.ajax({
      url: url,
      type: "POST",
      data: data_post,
      beforeSend: function () {
          waitingDialog.show('Please Wait...');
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
        $(this).removeAttr("disabled");
         waitingDialog.hide();
      }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
} 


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
                        load_datatable();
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
// Change Ownership script
$(document).on("click", ".changeOwnership", function () {
    var data_id = $(this).attr("data-created-by");
    var set =  $("#editdata").val(data_id);
    $("#fromSelect").val(data_id).change();
    password_id = $(this).attr("data-id");
 });
$(document).on("click", ".Change_Ownership_button", function () {
    var set =  $("#editdata").val("");
});

$("#fromSelect").change(function(){
    $("#fromSelectError").text('');
});

$("#toSelect").change(function(){
    $("#toSelectError").text('');
});

$(document).on("click", "#saveButton", function () {
    var fromSelect = $("#fromSelect").val();
    var toSelect = $("#toSelect").val();
    var pass_id  = password_id;
    var actionType = $('input[name="actionType"]:checked').val();
    var isValid = true;

    // Clear previous error messages
    $('#fromSelectError').text('');
    $('#toSelectError').text('');

    // Check if "From" dropdown has a selected value
    if (!fromSelect) {
        $('#fromSelectError').text("Please select a user");
        isValid = false;
    }

    // Check if "To" dropdown has a selected value
    if (!toSelect) {
        $('#toSelectError').text("Please select a user");
        isValid = false;
    }
    
    if (isValid) {
        $.ajax({
            url: '<?php echo $change_ownership_link; ?>',
            type: 'POST',
            data: {
                fromSelect: fromSelect,
                toSelect: toSelect,
                actionType: actionType,
                pass_id: pass_id
            },
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.is_success) {
                    show_stack('success',jsonResponse.msg_string);
                    password_id = null;
                    $("#change_ownership_modal").modal('hide');
                    setTimeout(function(){
                        location.reload();
                    }, 1000);
                }else{
                    if (jsonResponse.msg_string.fromSelect) {
                        $("#fromSelectError").html(jsonResponse.msg_string.fromSelect);
                    }
                    else if (jsonResponse.msg_string.toSelect) {
                        $("#toSelectError").html(jsonResponse.msg_string.toSelect);
                    }
                    else if(jsonResponse.msg_string){
                        show_stack('error', jsonResponse.msg_string);
                    }

                }
                setTimeout(function(){
                    $('.alert.alert-styled-left').fadeOut();
                }, 3000);
            }
        });
    }
});

// Clear form values when the modal is hidden
$('#change_ownership_modal').on('hidden.bs.modal', function () {
    password_id = null;
    $('#fromSelect').val('').change();
    $('#toSelect').val('').change();
    $("#editdata").val('');
    $('#fromSelectError').text('');
    $('#toSelectError').text('');
});
</script>
<!-- /for datatable code -->