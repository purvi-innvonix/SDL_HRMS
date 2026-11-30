<?php
    $project_detail_data = $label_error = $pro_id = NULL;
    $allow_edit = $allow_add = $allow_delete = $allow_view = FALSE;
    $textCenter = "text-center";
    $get_project_sprints = NULL;
    $pro_id;
    if(isset($project_id) && !empty($project_id)){
        $pro_id = $project_id;
    }
    $currentUserId = $this->load->get_var("current_user")['uacc_id'];

    $user_role = $roles;
    $sprint_data = $sprint;

    if($cnt_settings && !empty($cnt_settings)){
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $childs = $child["childs"];
        $is_cnt_settings = TRUE;
        $is_view = $cnt_child["cnt_17_1_1"];
        $is_add = $cnt_child["cnt_17_1_2"];
        $is_edit = $cnt_child["cnt_17_1_3"];
        $is_delete = $cnt_child["cnt_17_1_4"];

        if($this->auth->is_privileged($is_view["privilege_key"], $this->load->get_var("can_view")) || $user_role[0]['is_view'] == 1){
            $allow_view = TRUE;
        }
        if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add")) || $user_role[0]['is_insert'] == 2){
            $allow_add = TRUE;
        }
        if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update")) || $user_role[0]['is_update'] == 3){
            $allow_edit = TRUE;
            $textCenter = "";
            $label_error = '<span class="require-sym">*</span>';
        }
        if($this->auth->is_privileged($is_delete["privilege_key"], $this->load->get_var("can_delete")) || $user_role[0]['is_delete'] == 4){
            $allow_delete = TRUE;
        }
    }
    $task_base_url = base_url()."projects/task/";
    $back = $cnt["url"];
    $filter_link = $task_base_url . "view_filter_data/";
    $post_tasks =  $task_base_url . "post/";
    $put_tasks =  $task_base_url . "put/";
    $delete_tasks =  $task_base_url . "delete/";
    $task_name_exists = $task_base_url . "task_name_exists/";
    $get_multiple_assignee = $task_base_url. "get_multiple_assignee/";
    $get_tasks_details = $task_base_url. "get_tasks_details/";
    $updateTaskAssignStatus = $task_base_url. "updateTaskAssignStatus/";
    $updateTaskInprogress = $task_base_url. "updateTaskInprogress/";
    $get_tasks_data = $task_base_url . "getSprintBaseTask/";
    $get_cr_tasks_data = $task_base_url . "getCRBaseTask/";
    $get_project_members = getProjectMembers($pro_id);
    $get_change_requests = getChangeRequests($pro_id);
    $get_task_assign_members = get_task_assign_members($pro_id);
    $get_project_crs = getProjectChangeRequests($pro_id);
    
    $get_project_sprints = get_sprint_details($pro_id,NULL,NULL);
    $task_assign_status = $this->config->item("task_assign_status");

    if($allow_edit || $allow_delete){
      $filter_link = $task_base_url . "filter_data/";
      $get_project_tasks = getProjectTasks($pro_id);
    }else{
      $get_project_tasks = get_tasks_details($pro_id, $currentUserId);
    }
    ?>
<!--Task Modal popup modal-->
<style>
  #assignee-filter, #tasks-filter, #CR-filter, #sprint-filter {
    width: 250px !important;
}
  </style>
<div class="modal fade modal_password_cre tasks_create_modal" role="dialog" id="tasks_modal">
    <div class="modal-dialog task-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-task-title text-bold">New Task</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body cr-modal-body">
                <form id="tasks-popup-form" method="post" class="form-horizontal tasks-popup-form" action="" autocomplete="off">
                <div class="form-group col-xs-12 col-md-12 cr-check-div">
                        <label for="is_change_request" class="control-label text-bold">Is Change Request ?</label>
                        <label class="switch" id="cr-switch">
                        <input type="checkbox" name="is_change_request" tabindex="5" id="is_change_request">
                        <span class="slider round"></span>
                        </label>
                        <?php echo form_error('is_change_request'); ?>    
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="name" class="control-label text-bold">Task Name<span class="require-sym">*</span> </label>
                        <input type="text" name="name" class="form-control" id="name" tabindex="1" placeholder="Task Name">
                        <?php echo form_error('name'); ?>
                    </div>
                    <input type="hidden" name="task_id_val" class="form-control" id="task_id_val">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="assignee" class="control-label text-bold">Assignee<span class="require-sym">*</span> </label>
                        <div class="multi-select-full" id="multi-select-full">
                          <select class="multiselect-filtering multiple-assignee" tabindex="2" multiple="multiple" name="assignee[]" id="assignee" data-placeholder="Select Project Members">
                              <?php foreach ($get_project_members as $key => $value) { ?>
                                  <option value="<?= trim($value['uacc_id']) ?>" <?= (isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['uacc_id'], $selected_user_group)) ? "selected='selected'" : ""; ?>><?= trim($value['first_name']) . ' ' . trim($value['last_name']) ?></option>
                              <?php } ?>
                          </select>
                        </div>

                        <?php echo form_error('assignee'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12" id ="sprint_name_div">
                        <label for="sprint_name" class="control-label text-bold">Sprint Name<span class="require-sym">*</span> </label>
                        <div class="multi-select-full" id="multi-select-full">
                        <select class="select2_group select form-control has-required" name="sprint_name" id="sprint_name" data-placeholder="Select Sprint Name" data-label='select'>
                          <option value="">Select Sprint Name</option>
                          <?php foreach ($sprint_data as $key => $value) { ?>
                              <option value="<?= trim($value['id']) ?>"><?= trim($value['sprint_name']) ?></option>
                          <?php } ?>
                        </select>
                        </div>
                        <?php echo form_error('sprint_name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12" id="change_request_task_div" style="display: none;">
                        <label for="cr_id" class="control-label text-bold">CR Name<span class="require-sym">*</span> </label>
                        <select class="select" data-placeholder="Select Change Request" name="cr_id" id="cr_id" tabindex="6">
                        <?php
                            if (isset($get_change_requests) && !empty($get_change_requests) && count($get_change_requests) > 0) {
                               $user_group = set_value('cr_id');
                               if (!isset($user_group) || empty($user_group)) {
                                  $user_group = ($is_update ? $update_data['cr_id'] : NULL);
                               }
                               if (!(isset($user_group) && !empty($user_group))) {
                                  echo "<option value='' selected='selected' disabled='disabled'>Select Change Request</option>";
                               } else {
                                  echo "<option value='' disabled='disabled'>Select Change Request</option>";
                               }
                               foreach ($get_change_requests as $desg_key => $desg_value) {
                                  if (isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) {
                                     $field_value = $desg_value['name'];
                                  }
                                  echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['id'] . "'>" . $desg_value['name'] . "</option>";
                               }
                            }
                            ?>
                        </select>
                        <?php echo form_error('cr_id'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="billable_hours" class="control-label text-bold">Billable Hours<span class="require-sym">*</span> </label>
                        <input type="text" name="billable_hours" tabindex="3" class="form-control" id="anytime-time-hours" placeholder="Billable Hours">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-watch2 text-muted"></i>
                        </div>
                        <?php echo form_error('billable_hours'); ?>
                    </div>
                    <!-- commented code by parth for adding static 0 in the estimated task -->
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="estimated_hours" class="control-label text-bold">Estimated Hours<span class="require-sym">*</span> </label>
                        <input type="text" name="estimated_hours" tabindex="3" class="form-control" id="estimated_hours" placeholder="Estimated Hours">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-watch2 text-muted"></i>
                        </div>
                        <?php echo form_error('estimated_hours'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12 has-feedback has-feedback-right">
                        <label for="due_date" class="control-label text-bold">Due Date<span class="require-sym">*</span> </label>
                        <input type="text" tabindex="4" name="due_date" class="form-control date_type" id="due_date" placeholder="DD-MM-YYYY">
                        <div class="form-control-feedback cr-frm-icon">
                            <i class="icon-calendar text-muted"></i>
                        </div>
                        <?php echo form_error('due_date'); ?>
                    </div>
                    <div>
                        <div class="form-group col-xs-12 col-md-12">
                          <input type="checkbox" name="divide_all" id="divide_all">
                          <label for="description" class="control-label text-bold">Divide Hours for All Assignees</label>
                            <?php echo form_error('description'); ?>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-12 lined-div">
                        <hr>
                    </div>
                    <div class="assignee-users-list">
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <div class="form-group share-user-list">
                            <div class="panel panel-white panel-height group-panel-height">
                                <div class="panel-heading group-members-heading">
                                    <h6 class="panel-title text-bold">Assign Members</h6>
                                </div>
                                <div class="panel-body create-task-list-body">
                                    <table class='table billable-members-list-tbl'>
                                        <th>Name</th>
                                        <th>Billable Hours</th>
                                        <th>Estimated Hours</th>
                                        <tbody class="assignee-members-tbl-body">
                                          <tr>
                                            <td colspan="3" align="center">
                                              No any assignee member available
                                            </td>
                                          </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="display-datepicker-modal"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success tasks_submit" id="tasks_submit" name="tasks_submit"><i style="display:none;" class="icon-spinner4 spinner position-left tasks-btn-loader" id="tasks-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End create task popup modal-->

<!-- Delete Tasks modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="tasks_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove task ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div id="cr_tab_head_task" class="<?= $textCenter; ?>">
<div class="tasks-filter-ele">
    <label for="is_cr">Is CR:</label>
    <label class="switch">&nbsp;
        <input type="checkbox" name="is_cr" id="is_cr">
        <span class="slider round"></span>
    </label>
    <div id="error-message" class="error-message"></div>
</div>
<span class="tasks-filter-ele sprint-filter">
    <label class="control-label" for="department">Sprint:</label>
    <select class="select" id="sprint-filter" name="sprint-filter" data-placeholder="All">
        <?php
        if (isset($get_project_sprints) && !empty($get_project_sprints) && count($get_project_sprints) > 0) {
            echo "<option value=''>Select sprint</option>";
            foreach ($get_project_sprints as $key => $value) {
                echo "<option value='" . $value['id'] . "'>" . $value['sprint_name'] . "</option>";
            }
        } else {
            echo "<option value=''>Select sprint</option>";
        }
        ?>
    </select>
</span>

<span class="tasks-filter-ele cr-filter">
    <label class="control-label" for="department">CR:</label>
    <select class="select" id="CR-filter" name="CR-filter" data-placeholder="All">
        <?php
        if (isset($get_project_crs) && !empty($get_project_crs) && count($get_project_crs) > 0) {
            echo "<option value=''>Select CR</option>";
            foreach ($get_project_crs as $key => $value) {
                echo "<option value='" . $value['id'] . "'>" . $value['name'] . "</option>";
            }
        } else {
            echo "<option value=''>Select CR</option>";
        }
        ?>
    </select>
</span>
    <span class="tasks-filter-ele">
      <label class="control-label" for="department">Tasks:</label>
      <select class="select" id="tasks-filter"  name="tasks-filter" data-placeholder="All">
      <?php
          // if (isset($get_project_tasks) && !empty($get_project_tasks) && count($get_project_tasks) > 0) {
          //     echo "<option  value=''>Select Task</option>";
          //     foreach ($get_project_tasks as $key => $value) {
          //         echo "<option value='" . $value['id'] . "'>" . $value['name']."  </option>";
          //     }
          // } else {
          //     echo "<option value='' >Select Task</option>";
          // }
          ?>
      </select>
    </span>

    <?php if($allow_edit){ ?>
    <span class="tasks-filter-ele">
      <label class="control-label" for="department">Assignee:</label>
      <select class="select" id="assignee-filter"  name="assignee-filter" data-placeholder="All">
      <?php
          if (isset($get_task_assign_members) && !empty($get_task_assign_members) && count($get_task_assign_members) > 0) {
              echo "<option  value=''>Select User</option>";
              foreach ($get_task_assign_members as $key => $value) {
                  echo "<option value='" . $value['uacc_id'] . "'>" . $value['assign_user_name']."  </option>";
              }
          } else {
              echo "<option value='' >Select User</option>";
          }
          ?>
      </select>
    </span>
  <?php } ?>

    <span class="resign-filter-check tasks-filter-ele">
        <label class="control-label">Status: </label>
        <select class="multiselect-select-all" multiple name="tasks_status_filter[]" id="tasks_status_filter">
            <?php 
                 if($task_assign_status){
                   foreach ($task_assign_status as $key => $row){
                     $price[$key] = $row['value'];
                   }
                   array_multisort($price, SORT_ASC, $task_assign_status);
                 }
                foreach ($task_assign_status as $key => $value) {?>
            <option value="<?=$value['key']?>"><?=$value['value']?></option>
            <?php }?>
        </select>
    </span>
    <!-- <span class="tasks-filter-apply">

    </span> -->
    <?php
    if($allow_add){ ?>
    <a href="#" class="btn theme-bg-color btn-labeled add-task-btn" id="add_cr_btn" data-toggle="modal" data-target="#tasks_modal" data-backdrop="static" data-keyboard="false" data-popup="tooltip"><b><i class="icon-plus3"></i></b> Add Task</a>
    <?php  } ?>
</div>
<div class="row">
    <div class="clearfix"></div>
    <table id="table_taks_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
          <?php if($allow_edit || $allow_delete){ ?>
            <tr>
                <th>Sr No.</th>
                <th>Task</th>
                <th>Assignee</th>
                <th>Sprint/CR Name</th>
                <th>Status</th>
                <th>Billable Hours</th>
                <th>Estimated Hours</th>
                <th>Actual Hours</th>
                <th>Due Date</th>
                <th>Action</th>
                <th>Created Date</th>
            </tr>
          <?php }else{ ?>
            <tr>
                <th>Sr No.</th>
                <th>Task</th>
                <th>Status</th>
                <th>Estimated Hours</th>
                <th>Actual Hours</th>
                <th>Due Date</th>
                <th>Action</th>
                <th>Created Date</th>
            </tr>
          <?php } ?>
        </thead>
        <tbody></tbody>
    </table>
</div>
<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
<script type="text/javascript">
    var pro_id = "<?php echo $pro_id ?>";
    var allow_edit = "<?php echo $allow_edit; ?>";
    var allow_view = "<?php echo $allow_view; ?>";
    var allow_delete = "<?php echo $allow_delete; ?>";
    var storeAssignees = [];
    var storeAssignIds = [];
    var task_assign_status = [];
    task_assign_status = <?php echo json_encode($task_assign_status); ?>;

    // return;
    $( document ).ready(function() {
      if(allow_edit || allow_delete){
        load_table();
      }else{
        loadUserViewTable();
      }
      $(".date_type").datetimepicker({
          format: 'DD-MM-YYYY',
          useCurrent: false,
      });

      $('.select').select2({
          minimumResultsForSearch: Infinity
      });
      $(".cr-filter").slideUp(10);
    // For the modal drop down
      $('input[name="is_change_request"]').click(function(){
          if($('input[name="is_change_request"]:checked').val() != 'on'){
            $("#sprint_name_div").slideDown();
              $("#change_request_task_div").slideUp();
              $('select[name="cr_id"]').val("").change();
              $("#cr_id-error").remove();
          }else{
              $("#change_request_task_div").slideDown();
              $("#sprint_name_div").slideUp();
              $('select[name="sprint_name"]').val("").change();
          }
      });
      // For task_load drop down 
      $('input[name="is_cr"]').click(function(){
          if($('input[name="is_cr"]:checked').val() != 'on'){
            $('#tasks-filter').val(null).trigger('change');
              $(".sprint-filter").slideDown(20);
              $(".cr-filter").slideUp(20);
              // $('select[name="cr_id"]').val("").change();
              $('select[name="cr-filter"]').val("").change();
              $("#cr_id-error").remove();
          }else{
             $('#tasks-filter').val(null).trigger('change');
              $(".cr-filter").slideDown(20);
              $(".sprint-filter").slideUp(20);
              // $('select[name="sprint_name"]').val("").change();
              $('select[name="sprint-filter"]').val("").change();
          }
      });
      //on close popup modal
      $(document).on('hidden.bs.modal', '.tasks_create_modal', function (e) {
        $("#body").removeClass("modal-open-custom");
        $("#body").css("padding-right", "0px");
        reset_field_val();
      });
    });
    
    //Multi dropdown remove error
    $(document).on('change blur', '#assignee', function(){
      var assignee_val = $('#assignee').val();
      if(assignee_val) {
        $('#assignee-error').remove();
      }
    });
    
    //Change request dropdown remove error
    $(document).on('change blur', '#cr_id', function(){
      var cr_id_val = $('#cr_id').val();
      if(cr_id_val) {
        $('#cr_id-error').remove();
      }
    });

    // //check group name is already exists or not
    // $.validator.addMethod("task_name_exists", function (value, element) {
    //    let success = null;
    //    var task_id_val = $("#tasks_modal #task_id_val").val();
    //     $.ajax({
    //       url: "<?php echo $task_name_exists; ?>",
    //       data: {"task_name": value, "pro_id": pro_id, "task_id_val": task_id_val},
    //       type: "POST",
    //       async:false,
    //       success: function (returnData) {
    //         if (returnData){
    //             if (returnData.is_success){
    //               success = false
    //              }else{
    //                 success = true;
    //              }
    //           }
    //        },
    //     });
    //       return success;
    //   }, function(params, element) {
    //       return 'Task name ' + $(element).val() + ' already exists'
    // });
    /**
     * Load task on the basis of sprint
     */
    function loadTasks(sprintId = null, uaccId = null, popup_modal=null){
    var dbSelect = $("#tasks-filter");
    if($.isNumeric(sprintId)){
        $("#tasks-filter").val('').change();
        var pass_url = "<?php echo $get_tasks_data; ?>";
        $.ajax({
            url: pass_url,
            type: 'POST',
            async: false,
            data: {'sprint_id': sprintId, 'uacc_id': uaccId},
            dataType: "json",
            success: function(returnData) {
                if (returnData.is_success && returnData.response) {
                    var get_tasks = returnData.response;
                    dbSelect.empty();
                    dbSelect.append($('<option/>', {
                        value: '',
                        text: 'Select Task',
                    }));
                    $.each(get_tasks, function(key, value) {
                        var task_id = value.id;
                        var task_name = value.name;
                        dbSelect.append($('<option/>', {
                            value: task_id,
                            text: task_name
                        }));
                    });
                }
            }
        }); 
    } else {
        dbSelect.empty();
        dbSelect.append($('<option/>', {
            value: '',
            text: 'No sprint selected',
        }));
    }
}

    /**
     * Load task on the basis of CR
     */
    function loadCrTasks(cr_id = null, uaccId = null){
        if($.isNumeric(cr_id)){
          $("#tasks-filter").val('').change();
            var pass_url = "<?php echo $get_cr_tasks_data; ?>";
            $.ajax({
                url: pass_url,
                type: 'POST',
                async:false,
                data: {'cr_id': cr_id, 'uacc_id': uaccId},
                dataType: "json",
                success: function(returnData) {
                    if (returnData.is_success && returnData.response) {
                        var dbSelect = $("#tasks-filter");
                        var get_tasks = returnData.response;
                        dbSelect.empty();
                        dbSelect.append($('<option/>', {
                            value: '',
                            text: 'Select Task',
                        }));
                        $.each(get_tasks, function(key, value) {
                            var task_id = value.id;
                            var task_name = value.name;
                            dbSelect.append($('<option/>', {
                                value: task_id,
                                text: task_name
                            }));
                        });
                    }
                }
            }); 
        }
    }
    //Check validation and after insert or update data
    // $(function() {
    //     $("#tasks-popup-form").validate({
    //       onkeyup: false,
    //       ignore: '.select2-search__field', // ignore hidden fields
    //       errorClass: 'validation-error-label',
    //       successClass: 'validation-valid-label',
    //       highlight: function (element, errorClass) {
    //         if($(element).next().next('span').length){
    //             $(element).next().next('span').remove();
    //             $(element).parent().removeClass('has-error');
    //         }
    //         $(element).removeClass(errorClass);
    //         if($(element).parents('div').hasClass('tab-pane')){
    //             var ids = $(element).parents('div.tab-pane').attr('id');
    //         }else{
    //             var ids = $(element).parents('div.tab-pane').attr('id');
    //         }            
    //       },
    //       unhighlight: function (element, errorClass) {
    //           $(element).removeClass(errorClass);
    //           var ids = $(element).parents('div.tab-pane').attr('id');
    //       },
    //       rules: {
    //         name:{
    //            required: true,
    //           //  task_name_exists: true,
    //         },
    //         'assignee[]': {
    //             required: true,
    //         },
    //         billable_hours: "required",
    //         estimated_hours: "required",
    //         due_date: "required",
    //         cr_id: {
    //           required: function (element) {
    //               return $("#is_change_request").prop("checked") == true;
    //           },
    //         },
    //       },
    //       messages: {
    //         name:{
    //            required: "Please enter name",
    //         },
    //         'assignee[]': {
    //             required: "Please select project member",
    //         },
    //         billable_hours: "Please enter billable hours",
    //         estimated_hours: "Please enter estimated hours",
    //         due_date: "Please enter due date",
    //         cr_id: {
    //           required: "Please select change request name",
    //         },
    //       },
    //       errorPlacement: function(error, element) {
    //         if(element.attr("id") == "assignee"){
    //             error.insertAfter(element.next('.multi-select-full .btn-group'));
    //         }else if(element.attr("name") == "cr_id"){
    //             error.insertAfter(element.next('.select2-container'));
    //         }else{
    //             error.insertAfter(element);
    //         }
    //       },
    //       submitHandler: function(form) {
    //         var pass_url;
    //         var pass_data;
    //         //if Task billable hours no less then, comapre Task billable hours with Assignee billable hours
    //         if(check_validation_save()){
    //           if(compare_billable_hours() && compareEstimatedHours()){
    //             var form_name = $(form).find('#tasks_submit').attr('name');
    //             var assignee_total_hrs = calculate_total_time();
    //             var assignee_estimated_hrs = calculate_total_time("estimated");
    //             if(compareTotalHours(assignee_total_hrs, assignee_estimated_hrs)){  
    //               console.log(storeAssignees);
    //                 storeAssignees.forEach(function(part, index, theArray) {
    //                   var getUaccId = part.to_uacc_id;
    //                   var getEstimateHours = $("#assi_estimated_hours_"+getUaccId).val();
    //                   storeAssignees[index].assign_estimated_hours = getEstimateHours;
    //                 });
    //                 var myJSON_storeAssignees = JSON.stringify(storeAssignees);

    //                 if(form_name == "edit_task_submit"){
    //                     pass_url = '<?php echo $put_tasks; ?>';
    //                     pass_data = $(form).serialize()+"&pro_id="+pro_id+"&assignee_total_hrs="+assignee_total_hrs+"&assignee_array="+myJSON_storeAssignees;
    //                 }else{
    //                     pass_url = '<?php echo $post_tasks; ?>';
    //                     pass_data = $(form).serialize()+ "&pro_id="+pro_id+"&assignee_total_hrs="+assignee_total_hrs+"&assignee_array="+myJSON_storeAssignees;
    //                 }
    //                 $.ajax({
    //                     url: pass_url,
    //                     type: 'POST',
    //                     data: pass_data,
    //                     dataType: "json",
    //                     beforeSend: function () {
    //                         $('.tasks_submit').attr('disabled', 'disabled');
    //                         $('#tasks_modal .downbtn').attr('disabled', 'disabled');
    //                         $('.tasks-btn-loader').show();
    //                     },
    //                     success: function(returnData) {
    //                         if (returnData.is_success) {
    //                             $("#body").removeClass("modal-open-custom");
    //                             $('.tasks_create_modal').modal('toggle');
    //                             $(".modal-backdrop").remove();
    //                             $("#body").css("padding-right", "0px");
    //                             waitingDialog.show('Please Wait...');
    //                             var pro_para = {'pro_id': pro_id}
    //                             $("#tasks-tab-content").load(load_tasks_page, {'pro_para':pro_para}, function(data, status, jqXGR) {
    //                                 waitingDialog.hide();
    //                             });
    //                             show_stack('success',returnData.msg_string);
    //                             setTimeout(function() {
    //                                $('.alert.bg-success').fadeOut();
    //                             }, 4000);
    //                         } else {
    //                             show_stack('error',returnData.msg_string);
    //                             setTimeout(function() {
    //                                $('.alert.bg-danger').fadeOut();
    //                             }, 4000);
    //                         }
    //                     },
    //                     complete: function () {
    //                         $(".tasks_submit").removeAttr("disabled");
    //                         $('#tasks_modal .downbtn').removeAttr("disabled");
    //                         $('.tasks-btn-loader').hide();
    //                     }           
    //                 });
    //             }
    //           }
    //         }
    //       }
    //     });
    // });
    $(function() {
        $("#tasks-popup-form").validate({
            onkeyup: false,
            ignore: '.select2-search__field', // ignore hidden fields
            errorClass: 'validation-error-label',
            successClass: 'validation-valid-label',
            highlight: function (element, errorClass) {
                if ($(element).next().next('span').length) {
                    $(element).next().next('span').remove();
                    $(element).parent().removeClass('has-error');
                }
                $(element).removeClass(errorClass);
            },
            unhighlight: function (element, errorClass) {
                $(element).removeClass(errorClass);
            },
            rules: {
                name: {
                    required: true,
                },
                'assignee[]': {
                    required: false,
                },
                billable_hours: {
                    required: false,
                },
                estimated_hours: {
                    required: false,
                },
                due_date: "required",
                cr_id: {
                    required: function (element) {
                        return $("#is_change_request").prop("checked") == true;
                    },
                },
            },
            messages: {
                name: {
                    required: "Please enter name",
                },
                due_date: "Please enter due date",
                cr_id: {
                    required: "Please select change request name",
                },
            },
            errorPlacement: function(error, element) {
                if (element.attr("id") == "assignee") {
                    error.insertAfter(element.next('.multi-select-full .btn-group'));
                } else if (element.attr("name") == "cr_id") {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function(form) {
                var pass_url;
                var pass_data;
                
                // if (check_validation_save()) {
                    var form_name = $(form).find('#tasks_submit').attr('name');
                    var myJSON_storeAssignees = JSON.stringify(storeAssignees);

                    if (form_name == "edit_task_submit") {
                        pass_url = '<?php echo $put_tasks; ?>';
                        pass_data = $(form).serialize()+ "&pro_id="+pro_id+"&assignee_array="+myJSON_storeAssignees;
                    } else {
                        pass_url = '<?php echo $post_tasks; ?>';
                        pass_data = $(form).serialize()+ "&pro_id="+pro_id+"&assignee_array="+myJSON_storeAssignees;
                    }
                    
                    $.ajax({
                        url: pass_url,
                        type: 'POST',
                        data: pass_data,
                        dataType: "json",
                        beforeSend: function () {
                            $('.tasks_submit').attr('disabled', 'disabled');
                            $('#tasks_modal .downbtn').attr('disabled', 'disabled');
                            $('.tasks-btn-loader').show();
                        },
                        success: function(returnData) {
                            if (returnData.is_success) {
                                $("#body").removeClass("modal-open-custom");
                                $('.tasks_create_modal').modal('toggle');
                                $(".modal-backdrop").remove();
                                $("#body").css("padding-right", "0px");
                                waitingDialog.show('Please Wait...');
                                var pro_para = {'pro_id': pro_id};
                                $("#tasks-tab-content").load(load_tasks_page, {'pro_para':pro_para}, function(data, status, jqXGR) {
                                    waitingDialog.hide();
                                });
                                show_stack('success', returnData.msg_string);
                                setTimeout(function() {
                                  $('.alert.bg-success').fadeOut();
                                }, 4000);
                            } else {
                                show_stack('error', returnData.msg_string);
                                setTimeout(function() {
                                  $('.alert.bg-danger').fadeOut();
                                }, 4000);
                            }
                        },
                        complete: function () {
                            $(".tasks_submit").removeAttr("disabled");
                            $('#tasks_modal .downbtn').removeAttr("disabled");
                            $('.tasks-btn-loader').hide();
                        }
                    });
                // }
            }
        });
    });

    
    //on edit modal open and get data
    $('body').on('click', '.edit-task-list', function() {
      $this = $(this);
      var task_id = $this.attr("data-id");
      reset_field_val();
      if ($.isNumeric(task_id)) {
        var url = "<?php echo $get_tasks_details; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {task_id: task_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
              storeAssignees = [];
              storeAssignIds = [];
              $('.assignee-members-tbl-body').empty();
              var assign_list_display;
              if (returnData) {
                if (returnData.is_success) {
                  if (returnData.is_success && returnData.response) {
                    $("#tasks_modal #tasks_submit").attr('name','edit_task_submit');
                    $('#tasks_modal .modal-task-title').text("Edit Task");
                    var data = returnData.response;
                    var get_row_data = returnData.response[0];
                    var get_task_id = get_row_data.id;
                    var name = get_row_data.name;
                    var sprint_id = get_row_data.sprint_id;
                    var get_billable_hours = get_row_data.billable_hours;
                    if(get_billable_hours){
                      var billable_hours = get_billable_hours.slice(0, get_billable_hours.length - 3);
                    }
                    var get_estimated_hours = get_row_data.estimated_hours;
                    if(get_estimated_hours){
                      var estimated_hours = get_estimated_hours.slice(0, get_estimated_hours.length - 3);
                    }
                    var get_due_date = get_row_data.due_date;
                    var due_date = moment(get_due_date, "YYYY-MM-DD").format('DD-MM-YYYY');                
                    var task_type = get_row_data.task_type;
                    var cr_id = get_row_data.cr_id;
                    $("#task_id_val").val(get_task_id);
                    $('#tasks_modal #name').val(name);
                    $('#tasks_modal #sprint_name').val(sprint_id).trigger('change');
                    $('#tasks_modal #anytime-time-hours').val(billable_hours);
                    $('#tasks_modal #estimated_hours').val(estimated_hours);
                    $('#tasks_modal #due_date').val(due_date);
                    if(cr_id && task_type){
                      $("#change_request_task_div").css("display", "block");
                      $("#sprint_name_div").css("display", "none");
                      $('#tasks_modal #is_change_request').prop('checked', true);
                      $('#tasks_modal #cr_id').val(cr_id).trigger('change');
                    }
                    $.each(data, function(i,e){
                      var to_uacc_id = e.to_uacc_id;
                      var get_assign_billable_hours = e.assign_billable_hours;
                      var get_assign_estimated_hours = e.assign_estimated_hours;
                      if(get_assign_billable_hours){
                        var assign_billable_hours = get_assign_billable_hours.slice(0, get_assign_billable_hours.length - 3);
                      }
                      if(get_assign_estimated_hours){
                        var assign_estimated_hours = get_assign_estimated_hours.slice(0, get_assign_estimated_hours.length - 3);
                      }
                      
                      var assign_task_status = e.assign_task_status;
                      var assign_user_name = e.assign_user_name;
                      var userArray = { "to_uacc_id" : to_uacc_id, "assign_user_name" : assign_user_name, "assign_billable_hours": assign_billable_hours, "assign_estimated_hours": assign_estimated_hours};
                      storeAssignees.push(userArray);
                      storeAssignIds.push(to_uacc_id);
                      $("#tasks_modal #assignee").find("option[value='"+e.to_uacc_id+"']").prop("selected", "selected");
                      $("#tasks_modal #assignee").multiselect("refresh");
    
                      assign_list_display = "<tr data-id='"+to_uacc_id+"'><td><span>"+assign_user_name+"</span></td><td><input type='text' name='assi_bill_hours' class='form-control assi_bill_hours' id='assi_bill_hours_"+to_uacc_id+"' value='"+assign_billable_hours+"' ><div id='assi_filed_error_"+to_uacc_id+"'></div></td><td><input type='text' name='assi_estimated_hours' class='form-control assi_estimated_hours' id='assi_estimated_hours_"+to_uacc_id+"' value='"+assign_estimated_hours+"' ><div id='estimated_filed_error_"+to_uacc_id+"'></div></td></tr>";
                      $('.assignee-members-tbl-body').append(assign_list_display);
                    });
          
                    $("#tasks_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                    $( "#multi-select-full .multiselect-container.dropdown-menu li.active span" ).addClass("checked");
                    $("#body").addClass("modal-open-custom");
                    $("#tasks_modal").css("overflow-x", "hidden");
                    $("#tasks_modal").css("overflow-y", "auto");
                  }else {
                      show_stack('error','Server encounter an error');
                  }
                }else{
                  show_stack('error',returnData.msg_string);
                }
              }else {
                  show_stack('error','Server encounter an error');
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
        show_stack('error','Server encounter an error');
      }
    });
    
    //on dropdown change add row in table
    $('body').on('change', '#tasks_modal .multiple-assignee', function() {
      var check_is_selected_val = false;
      var data_table = "";
      var arr_diff_val = [];
      var get_multi_val = $(this).val();
      $(".assignee-members-tbl-body").empty();

      //on select option if not added in array then push in array
      $("select.multiple-assignee > option:selected").each(function(index,element){
        var to_uacc_id = $(this).val();
        var assign_user_name = $.trim($(this).text());
        if(to_uacc_id){
          check_is_selected_val = true;
          if (storeAssignees.filter(function(e) { return e.to_uacc_id === to_uacc_id; }).length > 0) {
          }else{
            var userArray = { "to_uacc_id" : to_uacc_id, "assign_user_name" : assign_user_name, "assign_billable_hours" : '', "assign_estimated_hours" : ''}; 
            storeAssignees.push(userArray);
            storeAssignIds.push(to_uacc_id);
          }
        }
      });

      //compare two array and unselect option remove from array
      if(get_multi_val){
        var arr_diff_val = arr_diff(get_multi_val, storeAssignIds);
        //for those option unselect, that value remove from array
        if(arr_diff_val){
          storeAssignees = storeAssignees.filter(function( obj ) {
              return obj.to_uacc_id !== arr_diff_val[0];
          });
          storeAssignIds = storeAssignIds.filter(function( obj ) {
              return obj !== arr_diff_val[0];
          });
        }
      }

      //if no any option selected then make table is empty
      if(!check_is_selected_val){
        storeAssignees = [];
        storeAssignIds = [];
      }

      //Table record display from array using loop
      if (storeAssignees && storeAssignees.length > 0) {
          storeAssignees.forEach(function(e) {
            var dis_to_uacc_id = e.to_uacc_id;
            var dis_assign_user_name = e.assign_user_name;
            var dis_bill_hours = e.assign_billable_hours;
            var dis_estimated_hours = e.assign_estimated_hours;
            data_table = "<tr data-id='"+dis_to_uacc_id+"'><td><span>"+dis_assign_user_name+"</span></td><td><input type='text' name='assi_bill_hours' class='form-control assi_bill_hours' id='assi_bill_hours_"+dis_to_uacc_id+"' value='"+dis_bill_hours+"' ><div id='assi_filed_error_"+dis_to_uacc_id+"'></div></td><td><input type='text' name='assi_estimated_hours' class='form-control assi_estimated_hours' id='assi_estimated_hours_"+dis_to_uacc_id+"' value='"+dis_estimated_hours+"' ><div id='estimated_filed_error_"+dis_to_uacc_id+"'></div></td></tr>";
            $(".assignee-members-tbl-body").append(data_table);
          });
      }
    });

    $('body').on('change', '.tasks-filter-ele #assignee-filter,.tasks-filter-ele #sprint-filter', function() {    
      var pro_id = "<?php echo $pro_id; ?>";
      var user_id = "<?php echo $currentUserId; ?>";
      var sprint_id = $('#sprint-filter').val();
      $('#tasks-filter').val(null).trigger('change');
        if(allow_edit){
          load_table();
          loadTasks(sprint_id);
        }else{
          loadTasks(sprint_id, user_id);
          loadUserViewTable();
        }
    });
    $('body').on('change', '.tasks-filter-ele #CR-filter', function() {    
      var pro_id = "<?php echo $pro_id; ?>";
      var user_id = "<?php echo $currentUserId; ?>";
      var cr_id = $('#CR-filter').val();
      $('#tasks-filter').val(null).trigger('change');

        if(allow_edit){
          load_table();
          loadCrTasks(cr_id);
        }else{
          loadCrTasks(cr_id, user_id);
          loadUserViewTable();
        }
    });
    $('body').on('change', '.tasks-filter-ele #tasks-filter ', function() {    
      var pro_id = "<?php echo $pro_id; ?>";
      var user_id = "<?php echo $currentUserId; ?>";
      var sprint_id = $('#sprint-filter').val();
        if(allow_edit){
          load_table();
        }else{
          loadUserViewTable();
        }
    });

    $('.tasks-filter-ele #tasks_status_filter').off().on('change', function() {
      $(".tasks-filter-ele .btn-group").removeClass( "open" );
        if(allow_edit){
          load_table();
        }else{
          loadUserViewTable();
        }
    });
    
    //Time Picker
    var storeDate = new Date();
    storeDate.setHours(6); //By default 6 hours allow to add task
    storeDate.setMinutes(0);
    $('body').on('click', "#anytime-time-hours, #estimated_hours", function() {
    let $input = $(this);
    let $modal = $input.closest('.modal'); // Get the parent modal
    
    // Check if picker exists, create if it doesn't
    if (!$('#custom-time-picker').length) {
        let $picker = $('<div id="custom-time-picker" class="custom-time-picker"></div>');
        
        // Generate hours list
        let hoursList = '';
        for (let i = 0; i <= 200; i++) {
            hoursList += `
                <div class="hour-option" data-hour="${i}">
                    ${i.toString().padStart(2, '0')}:00
                </div>
                <div class="hour-option" data-hour="${i}" data-minutes="30">
                    ${i.toString().padStart(2, '0')}:30
                </div>
            `;
        }
        
        $picker.html(hoursList);
        $modal.append($picker); // Append to modal instead of body
    }
    
    let $picker = $('#custom-time-picker');
    
    // Position the picker relative to the input
    function updatePickerPosition() {
        let inputPos = $input.offset();
        let modalPos = $modal.offset();
        let scrollTop = $modal.scrollTop();
        
        $picker.css({
            top: (inputPos.top - modalPos.top) + $input.outerHeight() + scrollTop,
            left: inputPos.left - modalPos.left
        }).show();
    }
    
    // Show the picker only if it's not visible
    if ($picker.is(':hidden')) {
        updatePickerPosition();
    }
    
    // Handle hour selection
    $picker.off('click').on('click', '.hour-option', function() {
        let hours = $(this).data('hour');
        let minutes = $(this).data('minutes') || 0;
        let timeString = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
        $input.val(timeString);
        $picker.hide();
    });
    
    // Hide picker when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#custom-time-picker, #anytime-time-hours, #estimated_hours').length) {
            $picker.hide();
        }
    });
});

// Add the required CSS (no changes)
$('<style>').html(`
    .custom-time-picker {
        display: none;
        position: absolute;
        z-index: 9999;
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        width: 120px;
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .custom-time-picker .hour-option {
        padding: 8px 12px;
        cursor: pointer;
        transition: background-color 0.2s;
        font-size: 13px;
    }

    .custom-time-picker .hour-option:hover {
        background-color: #f5f5f5;
    }

    /* Scrollbar styling */
    .custom-time-picker::-webkit-scrollbar {
        width: 6px;
    }

    .custom-time-picker::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-time-picker::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .custom-time-picker::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
`).appendTo('head');

    $(document).on('focus', '.assi_bill_hours, .assi_estimated_hours', function () {
      $('.assi_bill_hours, .assi_estimated_hours').off('dp.change');
        var storeDate = new Date();
        storeDate.setHours(0);
        storeDate.setMinutes(0);

        $(this).datetimepicker({
            format: 'HH:mm',
            useCurrent: false,
            showClose: true,
            defaultDate: storeDate, // Set default time to 00:00
            widgetParent: '#tasks_modal .display-datepicker-modal',
            widgetPositioning: {
                horizontal: "auto",
                vertical: "bottom",
            },
        });
    });

    //on change Billable hours
    $(document).on('dp.change', '.assi_bill_hours', function() {
      var assign_estimated_hours = "";
      var assign_billable_hours = this.value;
      var to_uacc_id = $(this).closest('tr').attr('data-id');
      
      if(assign_billable_hours && to_uacc_id){
        $("#assi_filed_error_"+to_uacc_id).empty();
        var store_drop_user_data = $.map(storeAssignees, function(value, key) {
          if (value.to_uacc_id == to_uacc_id){ 
            var result = { "to_uacc_id" : to_uacc_id, "assign_user_name" : value.assign_user_name, "assign_billable_hours": assign_billable_hours, "assign_estimated_hours": assign_estimated_hours};
            return result;
          }
        });
        //replace array value using user id
        var newItem = {
          to_uacc_id: to_uacc_id,
          assign_user_name: store_drop_user_data[0].assign_user_name, 
          assign_billable_hours: assign_billable_hours,
          assign_estimated_hours: assign_estimated_hours,
        }
        var index = storeAssignees.findIndex(item => item.to_uacc_id === to_uacc_id);
        storeAssignees.splice(index, 1, newItem);
      }
    });

    //Estimate Hours
    $(document).on('dp.change', '.assi_estimated_hours', function() {
      var assign_estimated_hours = this.value;
      var to_uacc_id = $(this).closest('tr').attr('data-id');
      if(assign_estimated_hours && to_uacc_id){
        $("#estimated_filed_error_"+to_uacc_id).empty();  
      }
    });

    $('body').on('click', '.mark-completed-task', function() { 
          var dataIndex = $(this).attr("data-index");
          var taskAssignId = $(this).attr("data-id");
          var taskId = $(this).attr("task-id");
          if(allow_edit && !dataIndex ){
            var taskId = $(this).closest(".sub-task-tr-list").attr("task-id");
          }
          if ($.isNumeric(taskAssignId) && $.isNumeric(taskId)){
              swal({
                  title: "Are you sure you want to make task as completed ?",
                  type: "success",
                  showCancelButton: true,
                  confirmButtonColor: "#28a745",
                  confirmButtonText: "Yes",
                  cancelButtonText: "Cancel",
                  closeOnConfirm: false,
              },
              function(param){
                  if(param == false){
                      return false;
                  }
                  var url = "<?php echo $updateTaskAssignStatus; ?>";
                  $.ajax({
                      url: url,
                      type: "POST",
                      data: {taskAssignId: taskAssignId, taskId: taskId},
                      async:false,
                      beforeSend: function () {
                          $(".confirm").attr("disabled", true);
                          $(".cancel").attr("disabled", true);
                      },
                      success: function (returnData) {
                          if (returnData.is_success){
                              swal({
                                  title: returnData.msg_string,
                                  confirmButtonColor: "#66BB6A",
                                  type: "success"
                              }, function() {
                                if(allow_edit){
                                  load_table();
                                }else{
                                  loadUserViewTable();
                                }  
                              });
                          } else {
                              show_stack('error',returnData.msg_string);
                              $( ".cancel" ).trigger( "click" );
                          }                       
                      },
                      error: function (xhr, ajaxOptions, thrownError) {
                          show_stack('error','Server encounter an error');
                          $( ".cancel" ).trigger( "click" );
                      },
                      complete: function () {
                          $(".confirm").removeAttr("disabled");
                          $(".cancel").removeAttr("disabled");
                      }
                  });
              });
          }else{
              show_stack('error', 'Request data is invalid');
          }
    });

    $('body').on('click', '.mark-progress-task', function() {
        var dataIndex = $(this).attr("data-index");
        var taskAssignId = $(this).attr("data-id");
        var taskId = $(this).attr("task-id");
        if(!dataIndex){
          var taskId = $(this).closest(".sub-task-tr-list").attr("task-id");
        }
        if ($.isNumeric(taskAssignId) && $.isNumeric(taskId)){
            swal({
                title: "Are you sure you want to make task as in-progress ?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    return false;
                }
                var url = "<?php echo $updateTaskInprogress; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {taskAssignId: taskAssignId, pro_id:pro_id, taskId: taskId},
                    async:false,
                    beforeSend: function () {
                        $(".confirm").attr("disabled", true);
                        $(".cancel").attr("disabled", true);
                    },
                    success: function (returnData) {
                        if (returnData.is_success){
                            swal({
                                title: returnData.msg_string,
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {
                              if(allow_edit){
                                load_table();
                              }else{
                                loadUserViewTable();
                              }   
                            });
                        } else {
                            show_stack('error',returnData.msg_string);
                            $( ".cancel" ).trigger( "click" );
                        }                       
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                        $( ".cancel" ).trigger( "click" );
                    },
                    complete: function () {
                        $(".confirm").removeAttr("disabled");
                        $(".cancel").removeAttr("disabled");
                    }
                });
            });
        }else{
            show_stack('error', 'Request data is invalid');
        }
    }); 

    //load data table
    function load_table(){
      var tasks_status_filter = $('#tasks_status_filter').val();
      var assignee_filter = $('#assignee-filter').val(); 
      var tasks_filter = $("#tasks-filter").val();
      var cr_filter = $("#CR-filter").val();
      var sprint_filter = $("#sprint-filter").val();
      var table_taks_list = $('#table_taks_list').DataTable({
          responsive:true,
          'iDisplayLength': 11,
          "processing": true,
          "serverSide": true,
          "destroy": true,
          "order": [[9, "desc"]],
          'createdRow': function( row, data, dataIndex ) {
              $(row).addClass('pro-list-tr');
          },
          "ajax": {
              "url": "<?=$filter_link?>",
              "type": "POST",
               "data": {"pro_id": pro_id,
                        "tasks_status_filter": tasks_status_filter,
                        "assignee_filter": assignee_filter,
                        "tasks_filter": tasks_filter,
                        "cr_filter": cr_filter,
                        "sprint_filter": sprint_filter
                      },
          },
          language: {
              search: "_INPUT_",
              searchPlaceholder: "Search",
              "infoFiltered": "",
              'loadingRecords': '&nbsp;',
              'processing': waitingDialog.show('Please Wait...'),
          },
          "columnDefs": [{"targets": [ 0],"orderable": false},
                         {"targets": [ 9 ],className: "text-center","orderable": false},  
                         {"targets": [ 10 ],"orderable": true,className: "text-center",visible:false}, 
                        ],
          "drawCallback": function( settings ) {
              waitingDialog.hide();
          }                          
      });
      $('#table_taks_list').on( 'page.dt', function () {
          waitingDialog.show('Please Wait...');
      });
      $('#table_taks_list').on( 'length.dt', function ( e, settings, len ) {
          waitingDialog.show('Please Wait...');
      });
      $('.dataTables_length select').select2({
          minimumResultsForSearch: Infinity,
          width: 'auto'
      });
    
      //On caret button click get details of multiple members
      $('#table_taks_list tbody').on('click', '.tasks-list-arrow', function () {
          var task_id = $(this).attr('data-id');
          var tr = $(this).closest('tr');
          var row = table_taks_list.row( tr );
          if ( row.child.isShown() ) {
              // This row is already open - close it
              row.child.hide();
              tr.removeClass('shown');
          }else {// Open this row
              if (task_id) {
                  var url = "<?php echo $get_multiple_assignee; ?>";
                  $.ajax({
                      url: url,
                      type: "POST",
                      data: {task_id: task_id},
                      beforeSend: function () {
                          waitingDialog.show('Please Wait...')
                      },
                      success: function (returnData) {
                          var store_record;
                          var status_word;
                          var taskId;
                          if (returnData) {
                              if (returnData.is_success) {
                                  var response = returnData.response;
                                  if (response && response.length > 0) {
                                      store_record = "<table class='table datatable-basic sub-task-tbl pro-list-tbl-cls pro-child-tr' id='pro-child-tr'>";
                                      response.forEach(function(e) {
                                          var billable_hours = "0 h";
                                          var actual_hours = "0 h";
                                          var estimated_hours = "0 h";
                                          var id = null;
                                          var taskStatusIcon;
                                          var id = e.id;
                                          var taskId = e.task_id;
                                          var assign_user_name = e.assign_user_name;
                                          var task_status = e.task_status;

                                          if(e.billable_hours){
                                            var get_assi_bill = e.billable_hours;
                                            var get_hrs = get_assi_bill.slice(0, get_assi_bill.length - 3);
                                            billable_hours = get_hrs+" h";
                                          }
                                          
                                          if(e.total_actual_hours){
                                            var get_actual_hours = e.total_actual_hours;
                                            var get_act_hrs = get_actual_hours.slice(0, get_actual_hours.length - 3);
                                            actual_hours = get_act_hrs+" h";
                                          }

                                          if(e.estimated_hours){
                                            var get_estimated_hours = e.estimated_hours;
                                            var get_esti_hrs = get_estimated_hours.slice(0, get_estimated_hours.length - 3);
                                            estimated_hours = get_esti_hrs+" h";
                                          }

                                          if(e.billable_hours && e.total_actual_hours){
                                            var billDate = new Date("November 13, 2013 " + e.billable_hours);
                                            var billDateCom = billDate.getTime();
                                            var actDate = new Date("November 13, 2013 " + e.total_actual_hours);
                                            var actDateCom = actDate.getTime();
                                            if(billDateCom < actDateCom) {
                                               actual_hours = "<span class='text-danger'>"+actual_hours+"</span>";
                                            }
                                          }

                                          task_assign_status.forEach(function(e) {
                                            if (e.key == task_status){
                                               status_word = e.value;
                                               if(task_status == 1 && allow_edit){
                                                  taskStatusIcon = "<li><a title='Mark as In progress' class='mark-progress-task' data-id= '"+id+"' href='javascript:void(0);'><i class='icon-rotate-ccw3 theme-color'></i></a></li>";
                                               //}else if(task_status == 2 && (allow_edit || allow_view)){
                                               }else if(task_status == 2){
                                                  taskStatusIcon = "<li><a title='Mark as completed' class='mark-completed-task' data-id= '"+id+"' href='javascript:void(0);'><i class='icon-task theme-color'></i></a></li>";
                                               }
                                            }
                                          });
                                         store_record += "<tr class='sub-task-tr-list' task-id='"+taskId+"'><td></td><td></td><td>"+assign_user_name+"</td><td></td><td>"+status_word+"</td><td>"+billable_hours+"</td><td>"+estimated_hours+"</td><td>"+actual_hours+"</td><td></td><td class='text-center'><ul class='icons-list task-status-icon'>"+taskStatusIcon+"</ul></td></tr>";
                                      });
    
                                      store_record += "</table>";
                                  }
                                  row.child( store_record ).show();
                                  tr.addClass('shown');
    
                                  var closet_td = $('.pro-child-tr').closest('td');
                                  $(closet_td).css("padding", "0px 0px 3px 0px");
                              }else{
                                  show_stack('error',returnData.msg_string);
                                  setTimeout(function() {
                                     $('.alert.bg-danger').fadeOut();
                                  }, 4000);  
                              }
                          } else {
                              show_stack('error','Server encounter an error');
                              setTimeout(function() {
                                 $('.alert.bg-danger').fadeOut();
                              }, 4000);
                          }
                      },
                      error: function (xhr, ajaxOptions, thrownError) {
                          show_stack('error','Server encounter an error');
                          setTimeout(function() {
                             $('.alert.bg-danger').fadeOut();
                          }, 4000);
                      },
                      complete: function () {
                          waitingDialog.hide();
                          $(this).removeAttr("disabled");
                      }
                  });
              }
          }
      });
    
      $(document).on("click", ".tasklist_delete_btn", function () {
          $this = $(this);
          var task_id = $this.attr("data-id");
          if($.isNumeric(task_id)){
              delete_task_id = task_id;
              delete_task_row = $this.closest("tr");
              delete_table_select = $this.closest("table");
          } else {
              delete_task_id = null;
              delete_task_row = null;
              delete_table_select = null;
          }
      });
    
      $("#tasks_delete_modal button.confirm").on("click", function () {
          if (delete_task_id && delete_task_row) {
              var url = "<?php echo $delete_tasks; ?>" + delete_task_id +"/"+ pro_id;
              $.ajax({
                  url: url,
                  type: "GET",
                  beforeSend: function () {
                      $('.confirm').attr('disabled', 'disabled');
                      $('.delete-pass-btn-loader').show();
                  },
                  success: function (returnData) {
                      if (returnData) {
                          $("#tasks_delete_modal").modal('hide');
                          $(".modal-backdrop").remove();
                          if (returnData.is_success) {
                              var pro_para = {'pro_id': pro_id}
                              $("#tasks-tab-content").load(load_tasks_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                                waitingDialog.hide();
                              });
                              show_stack('success',returnData.msg_string);
                              setTimeout(function() {
                                 $('.alert.bg-success').fadeOut();
                              }, 4000);
                          } else {
                              show_stack('error',returnData.msg_string);
                              setTimeout(function() {
                                 $('.alert.bg-danger').fadeOut();
                              }, 4000);
                          }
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
    }

    //load user view permission table
    function loadUserViewTable(){
      var tasks_status_filter = $('#tasks_status_filter').val();
      var tasks_filter = $("#tasks-filter").val();
      var cr_filter = $("#CR-filter").val();
      var table_taks_list = $('#table_taks_list').DataTable({
          responsive:true,
          'iDisplayLength': 10,
          "processing": true,
          "serverSide": true,
          "destroy": true,
          "order": [[7, "desc"]],
          'createdRow': function( row, data, dataIndex ) {
              $(row).addClass('pro-list-tr');
          },
          "ajax": {
              "url": "<?=$filter_link?>",
              "type": "POST",
               "data": {"pro_id": pro_id,
                        "tasks_status_filter": tasks_status_filter,
                        "tasks_filter": tasks_filter,
                        "cr_filter": cr_filter
                      },
          },
          language: {
              search: "_INPUT_",
              searchPlaceholder: "Search",
              "infoFiltered": "",
              'loadingRecords': '&nbsp;',
              'processing': waitingDialog.show('Please Wait...'),
          },
          "columnDefs": [{"targets": [ 0,2 ],"orderable": false},
                         {"targets": [  6 ],"className": "text-center","orderable": false},  
                         {"targets": [ 7 ],"visible": false,"searchable": false},
                        ],
          "drawCallback": function( settings ) {
              waitingDialog.hide();
          }                          
      });
      $('#table_taks_list').on( 'page.dt', function () {
          waitingDialog.show('Please Wait...');
      });
      $('#table_taks_list').on( 'length.dt', function ( e, settings, len ) {
          waitingDialog.show('Please Wait...');
      });
      $('.dataTables_length select').select2({
          minimumResultsForSearch: Infinity,
          width: 'auto'
      });
    }

    //on modal popup close clear fileds
    function reset_field_val(){
      storeAssignees = [];
      storeAssignIds = [];
      $('#tasks-popup-form').trigger("reset");
      $("#tasks-popup-form").validate().resetForm();
      $('#tasks_modal input[type="text"]').val('');
      $('#tasks_modal input[type="hidden"]').val('');
      $("#tasks_modal .modal-task-title").text('New Task');
      $("#tasks_modal #tasks_submit").attr('name','tasks_submit');
      $('.assignee-members-tbl-body').empty();
      $('.assignee-members-tbl-body').html("<tr><td colspan='3' align='center'>No any assignee member available</td></tr>");
      $('#tasks_modal #cr_id').val('').trigger('change');
      $('#tasks_modal #assignee').multiselect( 'refresh' );
      $("#tasks_modal #change_request_task_div").css("display", "none");
      $( "#multi-select-full .multiselect-container.dropdown-menu li span" ).removeClass("checked");
    }

    //compare two array
    function arr_diff (a1, a2) {
        var a = [], diff = [];

        for (var i = 0; i < a1.length; i++) {
            a[a1[i]] = true;
        }

        for (var i = 0; i < a2.length; i++) {
            if (a[a2[i]]) {
                delete a[a2[i]];
            } else {
                a[a2[i]] = true;
            }
        }

        for (var k in a) {
            diff.push(k);
        }

        return diff;
    }

    //calculate total time Start Script function
    function calculate_total_time(getPara = null){
      var hourField = '#tasks_modal .assi_bill_hours';
      if(getPara){
        hourField = '#tasks_modal .assi_estimated_hours';
      }
      Number.prototype.padDigit = function () {
           return (this < 10) ? '0' + this : this;
      }
      var t1 = "00:00";
      var mins = 0;
      var hrs = 0;
      $(hourField).each(function () {
        t1 = t1.split(':');
        var get_val = $(this).val();
        get_val = get_val || "00:00";
        var t2 = get_val.split(':');
        Number(t1[1]) + Number(t2[1]);
        mins = Number(t1[1]) + Number(t2[1]);
        minhrs = Math.floor(parseInt(mins / 60));
        hrs = Number(t1[0]) + Number(t2[0]) + minhrs;
        mins = mins % 60;
        t1 = hrs.padDigit() + ':' + mins.padDigit();
      });
      return t1;  
    }      

    //compare between Task billable hours and Assignee billable hours
    function compare_billable_hours(){
      var return_val = false;
      var task_billable_val =  $.trim($("input[name=billable_hours]").val());
      if(task_billable_val){
        var get_total_val = calculate_total_time();
        if(task_billable_val < get_total_val){
          show_stack('error','Assignee billable hours no more than task billable hours');
          setTimeout(function() {
             $('.alert.bg-danger').fadeOut();
          }, 4000);
          return return_val;
        }
        return true;
      }else{
        $('input[name="billable_hours"]').focus();
        show_stack('error','Please enter task billable hours');
        setTimeout(function() {
           $('.alert.bg-danger').fadeOut();
        }, 4000);
        return return_val;
      }
    }

    //compare between Task billable hours and Assignee billable hours
    function compareEstimatedHours(){
      var return_val = false;
      var estimatedVal =  $.trim($("input[name=estimated_hours]").val());
      if(estimatedVal){
        var get_total_val = calculate_total_time("estimated");
        if(estimatedVal < get_total_val){
          show_stack('error','Assignee estimated hours no more than task estimated hours');
          setTimeout(function() {
             $('.alert.bg-danger').fadeOut();
          }, 4000);
          return return_val;
        }
        return true;
      }else{
        $('input[name="estimated_hours"]').focus();
        show_stack('error','Please enter task estimated hours');
        setTimeout(function() {
           $('.alert.bg-danger').fadeOut();
        }, 4000);
        return return_val;
      }
    }

    //compare total hours
    function compareTotalHours(assigneeTotalBillingHours, assigneeTotalEstimatedHours){
      var returnData = true;
      var billableHours = $("#tasks_modal input[name='billable_hours']").val();
      var estimatedHours = $("#tasks_modal input[name='estimated_hours']").val();
      if(billableHours != assigneeTotalBillingHours){
        $("#tasks_modal .assi_bill_hours").focus();
        show_stack('error','Assignee billable hours require same hours as billable hours');
          setTimeout(function() {
             $('.alert.bg-danger').fadeOut();
          }, 4000);
        return false;  
      }

      if(estimatedHours != assigneeTotalEstimatedHours){
        $("#tasks_modal .assi_estimated_hours").focus();
        show_stack('error','Assignee estimated hours require same hours as estimated hours');
          setTimeout(function() {
             $('.alert.bg-danger').fadeOut();
          }, 4000);
        return false;  
      }
      return returnData;
    }   

    //check validation that assignee billable fileds empty or not
    function check_validation_save(){
      var is_success = true;
      var error_message = '';
      $('#tasks_modal .assignee-members-tbl-body').find('input.assi_bill_hours').each(function(index,element){
        var current_assi_bill_hours = $(element).val();
        var to_uacc_id = $(element).closest('tr').attr('data-id');
        if(current_assi_bill_hours == ''){
          is_success = false;
          $("#assi_filed_error_"+to_uacc_id).html("<label class='validation-error-label'>Enter billable hours</label>");
        }
      });
      $('#tasks_modal .assignee-members-tbl-body').find('input.assi_estimated_hours').each(function(index,element){
        var current_assi_estimated_hours= $(element).val();
        var to_uacc_id = $(element).closest('tr').attr('data-id');
        if(current_assi_estimated_hours == ''){
          is_success = false;
          $("#estimated_filed_error_"+to_uacc_id).html("<label class='validation-error-label'>Enter estimated hours</label>");
        }
      });
      if(!is_success){
          show_stack('error','Please enter billable or estimated hours in selected assignee member');
          setTimeout(function() {
             $('.alert.bg-danger').fadeOut();
          }, 4000);
      }
      return is_success;
    } 

    $("#assignee-filter, #tasks-filter , #CR-filter , #sprint-filter").select2({
        allowClear: true,
        width: 'resolve',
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

    // For dividing the hours between the users when the checkbox is checked
    $('#divide_all').change(function () {
    // Check if the checkbox is checked
    if ($(this).is(':checked')) {
        // Get the hours in HH:MM format from anytime-time-hours and estimated_hours
        let anytimeHours = $('#anytime-time-hours').val();
        let estimatedHours = $('#estimated_hours').val();

        // Convert HH:MM format to decimal hours
        let decimalAnytimeHours = convertToDecimal(anytimeHours);
        let decimalEstimatedHours = convertToDecimal(estimatedHours);

        // Get the number of assi_bill_hours and assi_estimated_hours fields
        let billFields = $('.assi_bill_hours');
        let estimatedFields = $('.assi_estimated_hours');

        // Divide the hours equally
        let dividedAnytime = decimalAnytimeHours / billFields.length;
        let dividedEstimated = decimalEstimatedHours / estimatedFields.length;

        // Assign the divided values to each corresponding field
        billFields.each(function () {
            $(this).val(formatToHHMM(dividedAnytime));
            $(this).attr('value', formatToHHMM(dividedAnytime));

            // Update storeAssignees with the new divided hours
            var to_uacc_id = $(this).closest('tr').attr('data-id');
            var index = storeAssignees.findIndex(item => item.to_uacc_id === to_uacc_id);

            if (index !== -1) {
                storeAssignees[index].assign_billable_hours = formatToHHMM(dividedAnytime);
            }
        });

        estimatedFields.each(function () {
            $(this).val(formatToHHMM(dividedEstimated));
            $(this).attr('value', formatToHHMM(dividedEstimated));

            // Update storeAssignees with the new divided hours
            var to_uacc_id = $(this).closest('tr').attr('data-id');
            var index = storeAssignees.findIndex(item => item.to_uacc_id === to_uacc_id);

            if (index !== -1) {
                storeAssignees[index].assign_estimated_hours = formatToHHMM(dividedEstimated);
            }
        });
    } else {
        // Optionally, clear the values if the checkbox is unchecked
        $('.assi_bill_hours, .assi_estimated_hours').val('');

        // Clear corresponding values in the storeAssignees array
        $('.assi_bill_hours').each(function () {
            var to_uacc_id = $(this).closest('tr').attr('data-id');
            var index = storeAssignees.findIndex(item => item.to_uacc_id === to_uacc_id);

            if (index !== -1) {
                storeAssignees[index].assign_billable_hours = "";
            }
        });

        $('.assi_estimated_hours').each(function () {
            var to_uacc_id = $(this).closest('tr').attr('data-id');
            var index = storeAssignees.findIndex(item => item.to_uacc_id === to_uacc_id);

            if (index !== -1) {
                storeAssignees[index].assign_estimated_hours = "";
            }
        });
    }
});


    // Function to convert HH:MM to decimal hours
    function convertToDecimal(time) {
        if (!time) return 0;
        let [hours, minutes] = time.split(':').map(Number);
        return hours + minutes / 60;
    }

    // Function to format decimal hours back to HH:MM
    function formatToHHMM(decimal) {
        let hours = Math.floor(decimal);
        let minutes = Math.round((decimal - hours) * 60);
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
    }


</script>