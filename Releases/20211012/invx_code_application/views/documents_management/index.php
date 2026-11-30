<?php
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
$i_have_shared = $shared_with_me = $is_fav_page = FALSE;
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
$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();
$base_url = base_url()."docs/create/";
$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";
$filter_link = $cnt["url"] . "filter_data/";
$favorites_update_link = $cnt["url"] . "favorites_update/";
if($page_type == "fav_page"){
    $is_fav_page = true;
    $filter_link = $base_url . "filter_data/";
    $favorites_update_link = $base_url . "favorites_update/";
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
    #select2-shared_user_account-results .select2-results__option[aria-selected=true],#select2-shared_with_me_user-results .select2-results__option[aria-selected=true],
    #select2-type-results .select2-results__option[aria-selected=true]{
        color: #fff !important;
    }
    .ishared-main-div{
       position: relative; 
    }
    .shared-user-div{
        margin: 10px 0px 0px 10px;
        position: absolute; 
        left: 315px; 
        z-index: 1;
    }
    .pro-check-div{
        float: right;
        display: flex;
        justify-content: flex-end;
    }
    #pro-status-fil{
        margin-top: 5px;
        margin-right: 10px; 
    }
    .switch input:checked + .slider {
        background-color: red !important;
    }

</style>

<div class="page-header page-header-default">
<?php $all_items_url =  (!empty($sub_page_title)) ? $cnt["url"] : NULL; ?>
    <div class="breadcrumb-line pass-breadcrumb <?= $shared_class; ?>">
        <ul class="breadcrumb">
            <?php
                if($all_items_url){
                    echo "<li><a href='".$all_items_url."'><i class='position-left'></i>".$page_title."</a></li>";
                    echo "<li class='active'> ".$sub_page_title."</li>";
                }else{
                    echo "<li class='active' style='margin-left: 10px;'>".$page_title."</li>";
                }
            ?>
        </ul>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
<?php if($is_admin){ ?>
    <?php /* ?><div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group shared-user-div pro-check-div">
        <label id="pro-status-fil" for="pro_status">Active</label>
        <label class="switch">
            <input type="checkbox" name="pro_status" id="pro_status" value="1">
            <span class="slider round"></span>
        </label>
    </div><?php */ ?>
<?php } ?>
        <table id="all_user_list" class="table datatable-basic tbl-pass-listing" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th><i class="icon-star-empty3<?php echo $favo_blank_class; ?>"></i></th>
                    <th>Project Id</th>
                    <th>Project Name</th>
                    <th>Created By</th>
                    <th>Created Date</th>
                    <th>Updated Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center" style="border-bottom:1px solid #ddd">No any record found</td>
                </tr>
            </tbody>
        </table>
    </div>

<!-- for datatable code -->

<script type="text/javascript">
    var all_user_list = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    var is_fav_page = "<?php echo $is_fav_page; ?>";
    
    $(document).ready(function () {
        //load_datatable();
    });

    //on shared user account change
    $('body').on('change', '#pro_status', function() {
        var project_status = ($('#pro_status').prop("checked") == true) ? (1) : '';
        if(project_status){
            $("#pro-status-fil").css("color", "red");
            $("#pro-status-fil").text("Archive");
        }else{
            $("#pro-status-fil").css("color", "#4e4a4d");
            $("#pro-status-fil").text("Active");
        }
        //load_datatable();
    });

    function load_datatable(){
        var pro_status = ($('#pro_status').prop("checked") == true) ? (1) : '';
        all_user_list = $('#all_user_list').DataTable({
            responsive:true,
            'iDisplayLength': 20,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "order": [[4, "desc"]],
            "ajax": {
                "url": "<?=$filter_link?>",
                "data": {"pro_status":pro_status, "is_fav_page": is_fav_page},
                "type": "POST"
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [{"targets": [1, 2, 3, 4 ],"orderable": true},
                           {"targets": [0 ],"orderable": false, className: "text-center"}, 
                           {"targets": [ 5 ], "orderable": true,"visible": false},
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
</script>
<!-- /for datatable code -->