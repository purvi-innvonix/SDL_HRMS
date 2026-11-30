<?php
// echo "ahr";
// exit();
$project_detail_data = $label_error = $pro_id = NULL;
$allow_edit = $allow_add = FALSE;
$pro_id;
if(isset($project_id) && !empty($project_id)){
    $pro_id = $project_id;
}
$user_active_list = get_user_active_short_list();

if($cnt_settings && !empty($cnt_settings)){
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["childs"];
    $is_cnt_settings = TRUE;
    $is_add = $cnt_child["cnt_17_1_2"];
    $is_edit = $cnt_child["cnt_17_1_3"];
    $is_delete = $cnt_child["cnt_17_1_4"];

    if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add")) || $roles[0]['is_insert'] == IS_PROJECT_INSERT){
        $allow_add = TRUE;
    }
    if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update")) || $roles[0]['is_update'] == IS_PROJECT_UPDATE){
        $allow_edit = TRUE;
        $label_error = '<span class="require-sym">*</span>';
    }
    if($this->auth->is_privileged($is_delete["privilege_key"], $this->load->get_var("can_delete")) || $roles[0]['is_delete'] == IS_PROJECT_DELETE){
        $allow_delete = TRUE;
    }
}

$put_detail_link = $cnt["url"]."put_detail_link/";
$back = $cnt["url"];
$filter_link = $cnt["url"] . "filter_data_cr/";
$post_cr =  $cnt["url"] . "post_cr/";
$put_cr =  $cnt["url"] . "put_cr/";
$delete_cr =  $cnt["url"] . "delete_cr/";
$load_crs_page = $cnt["url"]."load_crs/";
$get_crs_data = $cnt["url"]."get_crs_data/";
$cr_name_exists = $cnt["url"]."cr_name_exists/";
$change_request_path = $this->config->item("project_change_request");
$change_request_path = base_url().$change_request_path;
?>

<?php  if($allow_add){ ?>
<div id="cr_tab_head">
    <a href="#" class="btn theme-bg-color btn-labeled" id="add_cr_btn" data-toggle="modal" data-target="#cr_create_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip"><b><i class="icon-plus3"></i></b> Add CR</a>
</div>
<?php  } ?>

<div class="row">
    <div class="clearfix"></div>
    <table id="all_cr_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>CR Name</th>
                <th>Approval Date</th>
                <th>ETA</th>
                <th>Created Date</th>
                <?php  if($allow_edit || $allow_delete){ ?>
                <th>Budget</th>
                <th>Action</th>
              <?php } ?>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- load create CRS popup modal -->
<?php //$this->load->view('project/crs_dropzone'); ?>
<?php $this->load->view('project/crs_modal'); ?>
<!-- End CRS popup modal -->

<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
<script type="text/javascript">
var pro_id = "<?php echo $pro_id ?>";
var allow_edit = "<?php echo $allow_edit; ?>";
var allow_delete = "<?php echo $allow_delete; ?>";
var cr_id;
var doc_cr_ids = [];
var cr_doc_path = "<?php echo $change_request_path; ?>";
var post_cr = "<?php echo $post_cr; ?>";
var put_cr = "<?php echo $put_cr; ?>";
var dropzoneUrl=post_cr;

$( document ).ready(function() {
    load_table();
    //jquery form validation for create request
    //check group name is already exists or not
    $.validator.addMethod("cr_name_exists", function (value, element) {
       let success = null;
       var cr_name = $("#cr_create_modal #name").val();
        $.ajax({
          url: "<?php echo $cr_name_exists; ?>",
          data: {"name": value, "pro_id": pro_id, "cr_id": cr_id},
          type: "POST",
          async:false,
          success: function (returnData) {
            if (returnData){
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
          return 'CR name ' + $(element).val() + ' already exists'
    });
    $(function() {
        $(".cr-popup-form").validate({
          onkeyup: false,
          errorClass: 'validation-error-label',
          successClass: 'validation-valid-label',
          validClass: "validation-valid-label",
          // onkeyup: function(element) {
          //   $(element).valid()
          // },
          highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
          },
          unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
          },  
          rules: {
            name:{
               required: true,
               cr_name_exists: true,
            },
            approved_date: "required",
            expected_end_date: "required",
            budget: {
                required: true,
                digits: true,
            },
          },
          messages: {
            name:{
               required: "Please enter CR name",
            },
            approved_date: "Please enter approved date",
            expected_end_date: "Please enter expected end date",
            budget: {
                required: "Please enter budget",
                digits: "Enter only numeric value",
            },
          },
          errorPlacement: function(error, element) {
            error.insertAfter(element);
          },
          submitHandler: function(form) {
            var pass_url;
            var pass_data;
            var form_name = $(form).find('#cr_submit').attr('name');
            if(form_name == "edir_cr_submit"){
                pass_url = '<?php echo $put_cr; ?>';
                pass_data = new FormData(form);
                pass_data.append('pro_id', pro_id);
                pass_data.append('cr_id', cr_id);
                pass_data.append('doc_cr_ids', doc_cr_ids);
            }else{
                pass_url = '<?php echo $post_cr; ?>';
                pass_data = new FormData(form);
                pass_data.append('pro_id', pro_id);
            }

            /*$.ajax({
              url: pass_url,
              type: 'POST',
              data: pass_data,
              dataType: "json",
              contentType:false,
              cache:false,
              processData:false,
                beforeSend: function () {
                  $('#cr_submit').attr('disabled', 'disabled');
                  $('.downbtn').attr('disabled', 'disabled');
                  $('#cr-btn-loader').show();
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $("#body").removeClass("modal-open-custom");
                        $('#cr_create_modal').modal('toggle');
                        $(".modal-backdrop").remove();
                        waitingDialog.show('Please Wait...');
                        var pro_para = {'pro_id': pro_id}
                        $("#cr-tab-content").load(load_crs_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                            waitingDialog.hide();
                        });
                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 7000);
                    } else {
                        show_stack('error',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-danger').fadeOut();
                        }, 7000);
                    }
                },
                complete: function () {
                  $("#cr_submit").removeAttr("disabled");
                  $(".downbtn").removeAttr("disabled");
                  $('#cr-btn-loader').hide();
                }           
            });*/
          }
        });
    }); 
});

function load_table(){
  var page_no = 4;
  var paging_look ={"targets": [ 4 ]};
  var paging_look1 = "";
  var page_order_five = "";
  var page_order_six = "";
  if(allow_edit || allow_delete){
    page_no = 6;
    paging_look = {"targets": [ 6 ],"className": "text-center", "orderable": false};
    page_order_five = { "targets": [ 5 ], "orderable": false};
    page_order_six = { "targets": [ 6 ], "orderable": false};                    
  }
    var all_cr_list = $('#all_cr_list').DataTable({
        responsive:true,
        'iDisplayLength': 10,
        "processing": true,
        "serverSide": true,
        "destroy": true,
        // "order": [[page_no, "desc"]],
        "ajax": {
            "url": "<?=$filter_link?>",
            "type": "POST",
             "data": {"pro_id": pro_id,
                    },
        },
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search",
            "infoFiltered": "",
            'loadingRecords': '&nbsp;',
            'processing': waitingDialog.show('Please Wait...'),
        },
        "columnDefs": [paging_look, paging_look1,
                        { "width": "9%", "targets": 0, "orderable": false },page_order_five, page_order_six,
                      ],
        "drawCallback": function( settings ) {
            waitingDialog.hide();
        }                          
    });
    $('#all_cr_list').on( 'page.dt', function () {
        waitingDialog.show('Please Wait...');
    });
    $('#all_cr_list').on( 'length.dt', function ( e, settings, len ) {
        waitingDialog.show('Please Wait...');
    });
    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        width: 'auto'
    });
}    
</script>