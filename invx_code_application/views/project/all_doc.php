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
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
    
    $doc_page_permission = $cnt_child["cnt_26_1_2"];
    $doc_page_delete_permission = $cnt_child["cnt_26_1_4"];
    $other_doc_page_permission = $cnt_child["cnt_26_3_2"];
    $other_doc_page_delete_permission = $cnt_child["cnt_26_3_4"];
    if($this->auth->is_privileged($doc_page_permission["privilege_key"], $this->load->get_var("can_add") )){
        $is_doc_add = TRUE;
    }
    if($this->auth->is_privileged($doc_page_delete_permission["privilege_key"], $this->load->get_var("can_delete") )){
        $is_doc_delete = TRUE;
    }
    if($this->auth->is_privileged($other_doc_page_permission["privilege_key"], $this->load->get_var("can_add") )){
        $is_other_page_add = TRUE;
    }
    if($this->auth->is_privileged($other_doc_page_delete_permission["privilege_key"], $this->load->get_var("can_delete") )){
        $is_other_doc_delete = TRUE;
    }
}
$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();
$reports_base_url = base_url()."projects/pro_doc/";

$document_page_url = $reports_base_url."docs/create/";
$filter_link = $reports_base_url."page_filter_data/";
$pro_id = $output_data["pro_id"];
$project_name = $output_data['docs_data'][0]['project_name'];

$favorites_update_link = $document_page_url . "favorites_update/";
$slug_project_name = ucwords($project_name);
$project_name = preg_replace('/\s+/', '-', $project_name);
$pass_data['loc_path'] = strtolower($this->document_path.$this->pro_doc_path.$project_name)."/";
$pro_main_url = $reports_base_url."all_doc/".$pro_id;
$textCenter = "text-center";
$other_doc_main_url = $reports_base_url;
$localPath = $pass_data['loc_path'];

//Get sharing permission
if(intval($is_permission) == $is_view || $is_admin){
    $allow_view = TRUE;
}
if(intval($is_permission) == $is_edit || $is_admin){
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
        float: right;
        margin-top: -14px;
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
</style>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<?php $this->load->view("documents_management/popup_modal", $pass_data);?>
<?php $this->load->view("documents_management/share_modal");?>
    <div class="row">
        <div class="clearfix"></div> 
        <table id="all_docs_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectall" /></th>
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

<script type="text/javascript">
    var all_docs_list = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var get_slug = pro_slug = null;
    var pro_id = "<?php echo $pro_id; ?>";
    var get_slug = "<?php echo $localPath; ?>";
    var slug_two = "<?php echo $slug_two; ?>";
    var slug_below_base_url = "<?php echo $slug_below_base_url; ?>";
    var cnt_url = "<?php echo $cnt["url"] ?>";
    var page_type = "<?php echo $page_type; ?>";
    var is_fav_page = "<?php echo $is_fav_page; ?>";
    var is_doc_page = "<?php echo $is_doc_page; ?>";
    var is_other_page = "<?php echo $is_other_page; ?>";

    $(document).ready(function () {        
        load_datatable();
    });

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
        var pass_data = {"pro_id": pro_id, "pro_slug": get_slug, "page_type": page_type};
        
        all_docs_list = $('#all_docs_list').DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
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
            "columnDefs": [ {"targets": [ 1 ],"orderable": false,className: "text-left"},
                           {"targets": [ 5 ], "orderable": true,"visible": false},
                           {"targets": [2,3,4], "orderable": false},
                           {"targets": [ 0 ] , "visible": false}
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

</script>
<!-- /for datatable code -->

