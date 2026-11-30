<?php

$is_view = intval(2);
$is_edit = intval(3);
$allow_view = $allow_edit = FALSE;
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
$is_fav_page = $is_doc_page = $is_other_page = FALSE;
$is_doc_add = $is_other_page_add = $is_doc_delete = $is_other_doc_delete = FALSE;
$favo_blank_class;
$is_insert = intval(4);
$is_permission = isset($is_permission) ? $is_permission : NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
    
    $doc_page_permission = isset($cnt_child["cnt_26_1_2"]) ? $cnt_child["cnt_26_1_2"] : NULL;
    $doc_page_delete_permission = isset($cnt_child["cnt_26_1_4"]) ? $cnt_child["cnt_26_1_4"] : NULL;
    $other_doc_page_permission = isset($cnt_child["cnt_26_3_2"]) ? $cnt_child["cnt_26_3_2"] : NULL;
    $other_doc_page_delete_permission = isset($cnt_child["cnt_26_3_4"]) ? $cnt_child["cnt_26_3_4"] : NULL;

    if($doc_page_permission && $this->auth->is_privileged($doc_page_permission["privilege_key"], $doc_page_permission["privilege_require"] )){
        $is_doc_add = TRUE;
    }
    if($doc_page_delete_permission && $this->auth->is_privileged($doc_page_delete_permission["privilege_key"], $doc_page_delete_permission["privilege_require"] )){
        $is_doc_delete = TRUE;
    }
    if($other_doc_page_permission && $this->auth->is_privileged($other_doc_page_permission["privilege_key"], $other_doc_page_permission["privilege_require"] )){
        $is_other_page_add = TRUE;
    }
    if($other_doc_page_delete_permission && $this->auth->is_privileged($other_doc_page_delete_permission["privilege_key"], $other_doc_page_delete_permission["privilege_require"] )){
        $is_other_doc_delete = TRUE;
    }
}

$can_delete = $is_admin;
					if(!$can_delete){
						if($page_type == "other_page"){
							$can_delete = $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]);
						}elseif($page_type == "fav_page"){
							if($other_doc){
								$can_delete = $this->auth->is_privileged($other_doc_delete["privilege_key"], $other_doc_delete["privilege_require"]);
							}else{
								$can_delete = $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]);
							}
						}else{
							$can_delete = $this->auth->is_privileged($doc_delete["privilege_key"], $doc_delete["privilege_require"]);
						}
					}
$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();
$document_page_url = base_url()."docs/create/";
$filter_link = $document_page_url."page_filter_data/";
$favorites_update_link = $document_page_url . "favorites_update/";
$slug_project_name = ucwords($project_name);
$project_name = preg_replace('/\s+/', '-', $project_name);
$pass_data['loc_path'] = strtolower($this->document_path.$this->pro_doc_path.$project_name)."/";
$pro_main_url =  $cnt["url"]."all/".$pro_id;
$other_doc_main_url = $cnt["url"];
$backToProjectUrl = base_url()."project/dashboard/".$pro_id;

//Get sharing permission
if(in_array(intval($is_permission), array($is_view, $is_edit, $is_insert)) || $is_admin){
    $allow_view = TRUE;
}
if(in_array(intval($is_permission), array($is_edit)) || $is_admin){
    $allow_edit = TRUE;
}

if($page_type == "fav_page"){
    $is_fav_page = true;
}else if($page_type == "doc_page"){
    $is_doc_page = true;
}else if($page_type == "other_page"){
    $is_other_page = true;
    $pass_data['loc_path'] = $other_page_url;
    $pro_main_url = base_url()."docs/create/ndocs";
    //$pro_main_url =  $cnt["url"];
}
$pass_data['page_type'] = $page_type;
?>
<style type="text/css">
    .datatable-header, .datatable-footer{
        padding: 10px 20px 0 20px;
    }
    .dataTables_length{
        margin: 0 0 10px 20px;
    }
    .new-btn-folder{
        display: inline-block;
        float: right;margin: 5px;
    }
    .all-folder-breadcrum{
        display: inline-block;
        border-bottom: 0px !important;
    }
    .new-fol-icon{
        margin-right: 9px;
    }
    .main-doc-bred-li:before{
        content: "" !important;
    }
    #delete-all-docs{
        margin: 10px 0px 0px 10px;
        position: absolute;
        z-index: 1;
        right: 150px;
    }
    #move-all-docs{
        margin: 10px 0px 0px 10px;
        position: absolute;
        z-index: 1;
        right: 286px;
    }
    .context-menu-list {
        z-index: 10050 !important;
        min-width: 140px;
    }
</style>

<div class="page-header-default">
<?php   
$all_items_url =  (!empty($sub_page_title)) ? $document_page_url : NULL; 
if($is_other_page || $is_fav_page){
    $all_items_url = $cnt["url"];
}
$slugDataPera = NULL;
?>
    <div class="breadcrumb-line pass-breadcrumb all-folder-breadcrum">
        <ul class="breadcrumb doc-all-breadcrumb" id="doc_all_bredcrumb">
            <?php
                $slug_more_two = $slug_more_one = $slug_two = $slug_below_base_url = FALSE;
                if(isset($_GET['slug']) && !empty($_GET['slug'])){
                    $get_slug = $_GET['slug'];
                    $exp_slug = explode("/",$get_slug);
                    if(count($exp_slug) == 2){
                        $slug_two = TRUE;
                    }
                    if(count($exp_slug) > 1){
                        $slug_more_one = TRUE;
                    }
                    if(count($exp_slug) > 4){
                        $slug_more_two = TRUE;
                    }else{
                        $slug_below_base_url = TRUE;
                    }
                }

                if($all_items_url){
                    if($slug_more_one){
                        echo "<li style='margin-left: 10px;'><a class='back-btn-doc' href='javascript:void(0);'><i class='icon-arrow-left8'></i></a></li>";
                    }

                    if($is_doc_page){
                        echo "<li class='main-doc-bred-li'><a href='".$all_items_url."'><i class='position-left'></i>".$page_title."</a></li>";
                        echo "<li><a href='".$all_items_url."'><i class='position-left'></i>".$sub_page_title."</a></li>";

                        if($slug_more_two){
                            echo "<li><a href='".$pro_main_url."?slug=".$pass_data['loc_path']."'><i class='position-left'></i>".$slug_project_name."</a></li>";
                        }else{
                            echo "<li class='active'> ".$slug_project_name."</li>";
                        }
                    }elseif($is_fav_page){
                        echo "<li class='main-doc-bred-li'><a href='".$all_items_url."'><i class='position-left'></i>".$page_title."</a></li>";
                        echo "<li class='active'> ".$sub_page_title."</li>";
                    }elseif ($is_other_page) {
                        echo "<li class='main-doc-bred-li'><a href='".$all_items_url."'><i class='position-left'></i>".$page_title."</a></li>";
                        if($slug_more_one){
                            echo "<li><a href='".$other_doc_main_url."'><i class='position-left'></i>".$sub_page_title."</a></li>";
                        }else{
                            echo "<li class='active'> ".$sub_page_title."</li>";
                        }
                    }

                    if(isset($_GET['slug']) && !empty($_GET['slug'])){
                        $get_slug = $_GET['slug'];
                        $slug_parts = explode("/", $get_slug);
                        $crumbs = array();
                        $walked_path = '';
                        $path = '';

                        foreach ($slug_parts as $value) {
                            if($value === ''){
                                continue;
                            }
                            $parent_path = $walked_path;
                            $walked_path .= $value."/";
                            $get_folder_response = get_folder_name($value, $pro_id, $parent_path);
                            if($get_folder_response){
                                $crumbs[] = array(
                                    'name' => $get_folder_response->name,
                                    'slug' => $walked_path,
                                );
                                $path = $parent_path;
                            }
                        }

                        $crumb_count = count($crumbs);
                        foreach ($crumbs as $crumb_index => $crumb) {
                            if($crumb_index === $crumb_count - 1){
                                echo "<li class='active'> ".$crumb['name']."</li>";
                            }else{
                                echo "<li><a href='".$pro_main_url."?slug=".$crumb['slug']."'><i class='position-left'></i>".$crumb['name']."</a></li>";
                            }
                        }
                        $slugDataPera = $path;
                    }
                }else{
                    echo "<li class='active' style='margin-left: 10px;'>".$page_title."</li>";
                }
            ?>
        </ul>
    </div>

    <div class="new-btn-folder">
        <ul class="nav navbar-nav navbar-right">
            
        <!-- <a href="<?php echo $backToProjectUrl; ?>" class="btn btn-labeled theme-bg-color back-project"><b><i class="icon-arrow-left15"></i></b>Back To Project</a> -->

    <?php 
        $allow_new_doc = $is_admin;
        $allow_new_folder = $is_admin;
        if (!$is_admin) {
            if ($is_permission !== FALSE) {
                // Specific foldere share exists, ignore global privilege
                $allow_new_doc = in_array(intval($is_permission), $this->canInsertArray);
                $allow_new_folder = in_array(intval($is_permission), $this->canInsertArray);
            } else {
                // No specific share, use global privilege
                $allow_new_doc = ($is_doc_add || $is_other_page_add);
                $allow_new_folder = ($is_doc_add || $is_other_page_add);
            }
        }
    ?>

    <?php if ($allow_new_doc){ ?>
            <li class="dropdown dropdown-user">
                <a class="dropdown-toggle btn theme-bg-color btn-labeled add-btn-doc" data-toggle="dropdown"><i class="icon-plus3 new-fol-icon"></i>New<i class="caret"></i></a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <?php if ($allow_new_folder){ ?>
                        <li class=""><a href="" data-toggle="modal" data-target="#new_folder_modal" data-backdrop="static" data-keyboard="false"  data-popup="tooltip" class="add-new-folder-link"><i class="icon-folder-plus3"></i>New Folder</a></li>
                    <?php } ?>
                    <?php //if($allow_view || $allow_edit){ ?>
                    <li class=""><a href="" data-toggle="modal" data-target="#doc_file_upload_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip" class="add-upload-file-link"><i class="icon-file-plus2"></i>Upload File</a></li>

                    <li class=""><a href="" data-toggle="modal" data-target="#doc_file_drag_drop_upload_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip" class="add-upload-file-link"><i class="icon-file-plus2"></i>Drag and Drop File</a></li>
                    <?php //} ?>
                </ul>
            </li>
<?php } ?>  
        </ul>
    </div>  

</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<?php $this->load->view("documents_management/popup_modal", $pass_data);?>
<?php $this->load->view("documents_management/share_modal");?>
    <div class="row">
        <div class="clearfix"></div>
        <?php
            // if($is_admin){ 
                if( ($is_doc_page && $is_doc_delete) || ($is_other_page && $is_other_doc_delete) ){  ?>
                    <a class="btn theme-bg-color btn-sm" id="delete-all-docs" title="Delete Selected Document"><i class="icon-bin new-fol-icon"></i>Delete All</a>
                    <a class="btn theme-bg-color btn-sm" data-id="<?php echo $slugDataPera; ?>" id="move-all-docs" title="Move Document"><i class="icon-move move-doc"></i> Move</a>
      <?php     } 
            // } ?>    
        <table id="all_docs_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th> <?php if($can_delete || $is_admin): ?><input type="checkbox" id="selectall" /><?php endif; ?></th>
                    <th>Name</th>
                    <th>Created By</th>
                    <th>Created Date</th>
                    <th>ACTION</th>
                    <th>Updated Date</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

<!-- for datatable code -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/contextmenu/jquery.contextMenu.min.css">
<script src="<?php echo base_url(); ?>assets/contextmenu/jquery.ui.position.min.js"></script>
<script src="<?php echo base_url(); ?>assets/contextmenu/jquery.contextMenu.js"></script>

<script type="text/javascript">
    var all_docs_list = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var get_slug = pro_slug = null;
    var pro_id = "<?php echo $pro_id; ?>";
    var get_slug = "<?php echo $_GET['slug']; ?>";
    var slug_two = "<?php echo $slug_two; ?>";
    var slug_below_base_url = "<?php echo $slug_below_base_url; ?>";
    var cnt_url = "<?php echo $cnt["url"] ?>";
    var page_type = "<?php echo $page_type; ?>";
    var is_fav_page = "<?php echo $is_fav_page; ?>";
    var is_doc_page = "<?php echo $is_doc_page; ?>";
    var is_other_page = "<?php echo $is_other_page; ?>";

    $(document).ready(function () {        
        load_datatable();
        bind_doc_context_menu();
    });

    function bind_doc_context_menu(){
        if (!$.fn.contextMenu) {
            return;
        }
        $.contextMenu({
            selector: '#all_docs_list tbody tr.context-menu-one',
            callback: function(key, options) {
                var $row = options.$trigger;
                if (key === 'view') {
                    var viewLink = $row.find('a[title="View"]').attr('href');
                    if (viewLink) {
                        window.open(viewLink, '_blank');
                    }
                } else if (key === 'edit') {
                    $row.find('.edit-doc-listing').trigger('click');
                } else if (key === 'download') {
                    var downloadLink = $row.find('a[title="Download"]').get(0);
                    if (downloadLink) {
                        downloadLink.click();
                    }
                } else if (key === 'share') {
                    $row.find('.share-docs-list').trigger('click');
                } else if (key === 'delete') {
                    $row.find('.docslist_delete_btn').trigger('click');
                }
            },
            items: {
                view: {
                    name: 'View',
                    visible: function() {
                        return $(this).find('a[title="View"]').length > 0;
                    }
                },
                edit: {
                    name: 'Rename',
                    visible: function() {
                        return $(this).find('.edit-doc-listing').length > 0;
                    }
                },
                download: {
                    name: 'Download',
                    visible: function() {
                        return $(this).find('a[title="Download"]').length > 0;
                    }
                },
                share: {
                    name: 'Share',
                    visible: function() {
                        return $(this).find('.share-docs-list').length > 0;
                    }
                },
                "delete": {
                    name: 'Delete',
                    visible: function() {
                        return $(this).find('.docslist_delete_btn').length > 0;
                    }
                }
            }
        });
    }

    // /*$('body').on('click', '.main-docs-click', function() {
    //     load_datatable();
    // });*/

    $(document).on("click", "#selectall", function () {
        $(".case").prop('checked', $(this).prop("checked"));
        $('#selectall').uniform();
        $('.case').uniform();
    });

    $(document).on("click", ".case", function () {
        if(false == $(this).prop("checked")){
            $("#selectall").prop('checked', false); 
            $('#selectall').uniform();
            $('.case').uniform();
        }
        if ($('.case:checked').length == $('.case').length ){
            $("#selectall").prop('checked', true);
            $('#selectall').uniform();
            $('.case').uniform();
        }
    });

    function load_datatable(){
        var pass_data=null;
        if(is_doc_page){
            var pass_data = {"pro_id": pro_id, "pro_slug": get_slug, "page_type": page_type};
        }else if(is_fav_page){
            var pass_data = {"pro_id": true, "pro_slug": get_slug, "page_type": page_type};
        }else if(is_other_page){
            if(!get_slug){
                get_slug = "<?php echo $other_page_url; ?>";
            }
            var pass_data = {"pro_id": true, "pro_slug": get_slug, "page_type": page_type};
        }
        
        all_docs_list = $('#all_docs_list').DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
           "destroy": true,
"order": [[ 1, "asc" ]],
            // "orderFixed": [[ 1, "desc" ]],
            "ajax": {
                "url": "<?=$filter_link?>",
                "data": pass_data,
                "type": "POST"
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search Name",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            'createdRow': function( row, data, dataIndex ) {
               $(row).addClass('context-menu-one');
            },
            "columnDefs": [ {"targets": [ 1 ],"orderable": true,className: "text-left"},
                           {"targets": [ 5 ], "orderable": true,"visible": false},
                           {"targets": [0,2,3,4], "orderable": false},
                        ],
            "drawCallback": function( settings ) {
                $("#selectall").prop('checked', false);
                $('#selectall').uniform();
                $('.case').uniform();
                waitingDialog.hide();
            }            
        });

        $('#all_docs_list').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });

        $('#all_docs_list').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    $(document).on("click", ".fave-select-pass" , function() {
        var fav_doc_id = $(this).attr("data-id");
        if(fav_doc_id){
            if($(this).hasClass('icon-star-empty3')){
                update_pass_favourite_status(fav_doc_id, 1);
                $(this).removeClass('icon-star-empty3');
                $(this).removeClass('fave-select-pass');
                $(this).addClass('icon-star-full2');
                $(this).addClass('fave-select-pass');
                show_stack('success','Document added as favorites');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }else{
                update_pass_favourite_status(fav_doc_id, 0);
                $(this).removeClass('icon-star-full2');
                $(this).removeClass('fave-select-pass');
                $(this).addClass('icon-star-empty3');
                $(this).addClass('fave-select-pass');
                show_stack('success','Document removed from favorites');
                setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                }, 1000);
            }
        }
    });

    //update favourite status on favourite click
    function update_pass_favourite_status(fav_doc_id, value){
      if (fav_doc_id) {
        var url = "<?php echo $favorites_update_link; ?>";
        $.ajax({
          url: url,
          type: "POST",
          data: {fav_doc_id: fav_doc_id, value: value},
          beforeSend: function () {
              waitingDialog.show('Please Wait...');
          },
          success: function (returnData) {
            if (returnData) {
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

    $(document).on("click", ".back-btn-doc" , function() {
        // console.log("slug_below_base_url: ", slug_below_base_url);
        if(slug_below_base_url){
            window.location.href = cnt_url;
        }else{
            var s = window.location.href;
            var a = s.split('/');
            s = s.replace(a[a.length-2] + '/', '');
            window.location.href = s;
        }
    });

    /*$(document).ready(function(){
        var uri = window.location.toString();
        if (uri.indexOf("?") > 0) {
            var clean_uri = uri.substring(0, uri.indexOf("?"));
            window.history.replaceState({}, document.title, clean_uri);
        }
    });*/

</script>
<!-- /for datatable code -->
