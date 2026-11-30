<?php
// echo "jhj";
// exit;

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
    $child = $cnt_settings["child"];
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

$back = $cnt["url"];
$incident_base_url = base_url()."projects/incidents/";
$filter_link = $incident_base_url . "filter_data_incidents/";
$get_stack_holders = $incident_base_url . "get_stack_holders/";
?>


<?php  if($allow_add){ ?>
<div id="cr_tab_head">
    <a href="#" class="btn theme-bg-color btn-labeled" id="add_cr_btn" data-toggle="modal" data-target="#incident_create_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip"><b><i class="icon-plus3"></i></b> New Incidence</a>
</div>
<?php  } ?>

<div class="row">
    <div class="clearfix"></div>
    <table id="all_incident_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Title</th>
                <th>Type</th>
                <th>Date</th>
                <th>Created Date</th>
                <?php  if($allow_edit || $allow_delete){ ?>
                <th>Action</th>
              <?php } ?>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- load create CRS popup modal -->
<?php $this->load->view('project/incident_modal'); ?>
<!-- End CRS popup modal -->

<!-- <script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script> -->
<script type="text/javascript">
var pro_id = "<?php echo $pro_id ?>";
var allow_edit = "<?php echo $allow_edit; ?>";
var allow_delete = "<?php echo $allow_delete; ?>";
var cr_id;
var doc_cr_ids = [];

$( document ).ready(function() {
    load_table();
});

function load_table(){
  var page_no = 4;
  //var paging_look ={"targets": [ 6 ],visible:false};
  var paging_look1 = "";
  if(allow_edit || allow_delete){
    paging_look1 = {"targets": [ 5 ],"orderable": false};
   // page_no = 4;
    //paging_look = {"targets": [ 6 ],className: "text-center",visible:false};
    //paging_look1 = {"targets": [ 4 ],"orderable": false};
  }
    var all_incident_list = $('#all_incident_list').DataTable({
        responsive:true,
        'iDisplayLength': 10,
        "processing": true,
        "serverSide": true,
        "destroy": true,
        "order": [[page_no, "desc"]],
        'createdRow': function( row, data, dataIndex ) {
              $(row).addClass('pro-list-tr');
          },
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
        "columnDefs": [paging_look1 
                      ],
        "drawCallback": function( settings ) {
            waitingDialog.hide();
        }                          
    });
    $('#all_incident_list').on( 'page.dt', function () {
        waitingDialog.show('Please Wait...');
    });
    $('#all_incident_list').on( 'length.dt', function ( e, settings, len ) {
        waitingDialog.show('Please Wait...');
    });
    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        width: 'auto'
    });


  //On caret button click get details of multiple members
  $('#all_incident_list tbody').on('click', '.incidents-list-arrow', function () {
      var incident_id = $(this).attr('data-id');
      var tr = $(this).closest('tr');
      var row = all_incident_list.row( tr );
      if ( row.child.isShown() ) {
          // This row is already open - close it
          row.child.hide();
          tr.removeClass('shown');
      }else {// Open this row
          if (incident_id) {
              var url = "<?php echo $get_stack_holders; ?>";
              $.ajax({
                  url: url,
                  type: "POST",
                  data: {incident_id: incident_id, pro_id: pro_id   },
                  beforeSend: function () {
                      waitingDialog.show('Please Wait...')
                  },
                  success: function (returnData) {
                      var store_record;
                      var status_word;
                      var add_button;
                      var data_title;
                      var tr_str = "";
                      if (returnData) {
                          if (returnData.is_success) {
                              if (returnData.response) {
                                  $.each(returnData.response, function (i,v) {
                                      tr_str += v;
                                  });
                              }else{
                                  tr_str = "<tr><td colspan='6' class='text-center'><b>No Stack Holder created yet</b></td></tr>";
                              }

                              data_title = "Stack Holders";
                              add_button = '<a href="#" data-target="#stack_holder_create_modal" class="btn btn-primary btn-sm letter-temp-btn stack-hol-btn" data-id="'+incident_id+'" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip"></b>New '+data_title+' </a>';

                              store_record = '<div class="panel-body letters-his-panel"><div><label><b>'+data_title+'</b></label>'+add_button+'</div><table class="table table-striped table-bordered dt-responsive stack-holder-tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th>Sr No.</th><th>Name</th><th>Grade</th><th>Save</th><th>Date</th><th class="text-center">Action</th></tr></thead><tbody incident-id="'+incident_id+'" class="stack-tbody stack-holder-tbody-'+incident_id+'">'+tr_str+'</tbody></table></div>';
                              row.child( store_record ).show();
                              tr.addClass('shown');

                              var closet_td = $('.pro-child-tr').closest('td');
                              $(closet_td).css("padding", "0px 0px 3px 0px");
                          }else{
                              show_stack('error',returnData.msg_string);
                              setTimeout(function() {
                                 $('.alert.bg-danger').fadeOut();
                              }, 7000);  
                          }
                      } else {
                          show_stack('error','Server encounter an error');
                          setTimeout(function() {
                             $('.alert.bg-danger').fadeOut();
                          }, 7000);
                      }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                      show_stack('error','Server encounter an error');
                      setTimeout(function() {
                         $('.alert.bg-danger').fadeOut();
                      }, 7000);
                  },
                  complete: function () {
                      waitingDialog.hide();
                      $(this).removeAttr("disabled");
                  }
              });
          }
      }
  });
}
    
</script>