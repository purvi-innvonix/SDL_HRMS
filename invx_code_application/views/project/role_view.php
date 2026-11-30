<?php

    $project_detail_data = $label_error = $pro_id = NULL;
    $allow_edit = $allow_add = $allow_delete = $allow_view = FALSE;
    $textCenter = "text-center";
    $pro_id;
    if(isset($project_id) && !empty($project_id)){
        $pro_id = $project_id; //current project id
    }

    $currentUserId = $this->load->get_var("current_user")['uacc_id'];

    if($cnt_settings && !empty($cnt_settings)){
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $childs = $child["childs"];
        $is_cnt_settings = TRUE;
        $is_view = $childs["cnt_17_1_1"];
        $is_add = $childs["cnt_17_1_2"];
        $is_edit = $childs["cnt_17_1_3"];
        $is_delete = $childs["cnt_17_1_4"];

        if($this->auth->is_privileged($is_view["privilege_key"], $this->load->get_var("can_view"))){
            $allow_view = TRUE;
        }
        if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add"))){
            $allow_add = TRUE;
        }
        if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
            $allow_edit = TRUE;
            $textCenter = "";
            $label_error = '<span class="require-sym">*</span>';
        }
        if($this->auth->is_privileged($is_delete["privilege_key"], $this->load->get_var("can_delete"))){
            $allow_delete = TRUE;
        }
    }

    /** All URLs */
    $user_role_base_url = base_url()."projects/pms_role/"; //main user role url
    $get_roles_details = $user_role_base_url."get_roles_details/"; //get selected roles details
    $update_project_role = $user_role_base_url."update_project_role/"; //update user roles
    $back = $cnt["url"];

    if($allow_edit){
        $filter_link = $user_role_base_url . "filter_data/"; //filter data
        $getAllMember = getProjectMembers($pro_id); //get all project member

        //Create dropdown array of this permissions
        $get_roles_list = array("2" => "Can Insert", "3" => "Can Update", "4" => "Can Delete" );
    }
?>

<!--Task Modal popup modal-->
<div class="modal fade modal_password_cre role_edit_modal" role="dialog" id="user_roles_modal">
    <div class="modal-dialog task-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-task-title text-bold">Edit Roles</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body cr-modal-body">
                <form id="roles-popup-form" method="post" class="form-horizontal roles-popup-form" action="" autocomplete="off">
                   
                    <input type="hidden" name="uacc_id" class="form-control" id="uacc_id">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="roles" class="control-label text-bold">Roles : </label>
                        <div class="multi-select-full" id="multi-select-full">
                            <select class="multiselect-filtering multiple-assignee" tabindex="1" multiple="multiple"  name="roles[]" id="roles" data-placeholder="Select User Roles">
                                <?php foreach ($get_roles_list as $key => $value) {?>
                                <option value="<?=$key?>" > <?=$value?>
                                </option>
                                <?php }?>
                            </select>
                        </div>
                        <?php echo form_error('roles'); ?>
                    </div>
                   
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success roles_submit" id="roles_submit" name="roles_submit"><i style="display:none;" class="icon-spinner4 spinner position-left roles-btn-loader" id="roles-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End create task popup modal-->

<div class="row" id="userrole">

        <div class="clearfix"></div>
        <table id="user_role_table" class="table datatable-basic" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Member Name</th>
                    <!-- <th>Is View <span data-container="body" data-toggle="popover" data-placement="bottom" data-content="<div> <b>View Rights</b><ul><li>User can view this project detail.</li><li>User can view, this user assigned task.</li><li>User can view all member of this project.</li> <li>User can view all incidents of this project.</li> <li>User can view all cr task of this project.</li></ul><div>"><i class="icon-info22 theme-color pass-list-icon "></i></th> -->

                    <th>Can Insert <span data-container="body" data-toggle="popover" data-placement="bottom" data-content="<div> <b>Insert rights for this project</b><ul><li>Create a new tasks.</li><li>Add a new members.</li><li>Add a new incidents.</li> <li>Add a CRs.</li></ul><div>"><i class="icon-info22 theme-color pass-list-icon "></i></th>

                    <th>Can Update <span data-container="body" data-toggle="popover" data-placement="bottom" data-content="<div> <b>Update/Edit rights for this project</b><ul><li>Show the project report tab.</li><li>Show all user tasks and edit all user tasks.</li><li>Add or remove project members.</li> <li>See the reports of logged hours and costs for all members.</li> <li>Show all incidents and edit all incidents.</li> <li>Show all CRs and edit all CRs.</li>  </ul><div>"><i class="icon-info22 theme-color pass-list-icon "></i></th>

                    <th>Can Delete <span data-container="body" data-toggle="popover" data-placement="bottom" data-content="<div> <b>Delete Rights for this project</b><ul><li>Show all user tasks and delete all user tasks.</li><li>Show all incidents and delete all incidents.</li><li>Show all CRs and delete all CRs.</li> </ul><div>"><i class="icon-info22 theme-color pass-list-icon "></i></th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
<script type="text/javascript">
    var pro_id = "<?php echo $pro_id ?>"; //get current project
    load_data_table();
    
    //load datatable
    function load_data_table(){
        user_role_table = $('#user_role_table').DataTable({
            responsive:true,
            'iDisplayLength': 10,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            //"order": [[9, "desc"]],
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('pro-list-tr');
            },
            "ajax": {
                "url": "<?=$filter_link?>",
                "type": "POST",
                "data": {   
                    "pro_id": pro_id,
                },
            },
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
                'processing': waitingDialog.show('Please Wait...'),
            },
            "columnDefs": [ {"targets": [ 0 ],"orderable": false},
                            {"targets": [ 5 ],className: "text-center","orderable": false}, 
                            ],
            "drawCallback": function( settings ) {
                waitingDialog.hide();
            }                          
        });
        $('#user_role_table').on( 'page.dt', function () {
            waitingDialog.show('Please Wait...');
        });
        $('#user_role_table').on( 'length.dt', function ( e, settings, len ) {
            waitingDialog.show('Please Wait...');
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    //Check validation and after update or insert roles
    $(function() {
        $("#roles-popup-form").validate({
          onkeyup: false,
          ignore: '.select2-search__field', // ignore hidden fields
          errorClass: 'validation-error-label',
          successClass: 'validation-valid-label',
          highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);
            if($(element).parents('div').hasClass('tab-pane')){
                var ids = $(element).parents('div.tab-pane').attr('id');
            }else{
                var ids = $(element).parents('div.tab-pane').attr('id');
            }            
          },
          unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
          },
          submitHandler: function(form) {
            let uaccId = '';
            let pass_url = '';
            let pass_data = '';
            let rolesArray = [];
            rolesArray = $('#roles').val();
            uaccId = $('#uacc_id').val();

            let myJSON_storeAssignees = JSON.stringify(rolesArray);

            pass_url = '<?php echo $update_project_role; ?>';
            pass_data = $(form).serialize()+"&pro_id="+pro_id+"&uacc_id="+uaccId;

            $.ajax({
                url: pass_url,
                type: 'POST',
                data: pass_data,
                dataType: "json",
                beforeSend: function () {
                    $('.roles_submit').attr('disabled', 'disabled');
                    $('#user_roles_modal .downbtn').attr('disabled', 'disabled');
                    $('.roles-btn-loader').show();
                },
                success: function(returnData) {
                    if (returnData.is_success) {
                        $("#body").removeClass("modal-open-custom");
                        $('.role_edit_modal').modal('toggle');
                        $(".modal-backdrop").remove();
                        $("#body").css("padding-right", "0px");
                        waitingDialog.show('Please Wait...');
                        let pro_para = {'pro_id': pro_id}
                        $("#user-role-tab-content").load(load_user_role, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                            waitingDialog.hide();
                        });
                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                            $('.alert.bg-success').fadeOut();
                        }, 3000);
                    } else {
                        show_stack('error',returnData.msg_string);
                        setTimeout(function() {
                            $('.alert.bg-danger').fadeOut();
                        }, 3000);
                    }
                },
                complete: function () {
                    $(".roles_submit").removeAttr("disabled");
                    $('#user_roles_modal .downbtn').removeAttr("disabled");
                    $('.roles-btn-loader').hide();
                }           
            });
          }
        });
    });

    $(function(){
        $('body').popover({
            selector: '[data-toggle="popover"]',
            trigger: 'hover',
            container:'body',
            html: true,
            animation:false
        }).on('hide.bs.popover', function () {
            if ($(".popover:hover").length) {
            return false;
            }                
        }); 
        
        $('body').on('mouseleave', '.popover', function(){
            $('.popover').popover('hide');
        });
    });

    //on click edit button to set selected permission and open popup
    $('body').on('click', '.edit-user-role', function() {
      $this = $(this);
      $("#uacc_id").val(''); //empty value
      $('#roles-error').hide(); //hide error
      var editedUserId = $this.attr("data-id");
      if ($.isNumeric(editedUserId)) {
        var url = "<?php echo $get_roles_details; ?>";
        $("#uacc_id").val(editedUserId);
        $.ajax({
            url: url,
            type: "POST",
            data: {uacc_id: editedUserId, pro_id: pro_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
              if (returnData) {
                if (returnData.is_success) {
                  if (returnData.is_success && returnData.response) {
                    $("#user_roles_modal #roles_submit").attr('name','edit_role_submit');
                    $('#user_roles_modal .modal-task-title').text("Edit Roles");
                    let data = returnData.response[0];
                    let userId = data.to_uacc_id;

                    let isView = data.is_view;
                    let isInsert = data.is_insert;
                    let isUpdate = data.is_update;
                    let isDelete = data.is_delete;
                    
                    if(isView == 1){
                        $("#user_roles_modal #roles").find("option[value='" + isView + "']").prop("selected", "selected");
                    }
                    if(isInsert == 2){
                        $("#user_roles_modal #roles").find("option[value='" + isInsert + "']").prop("selected", "selected");
                    }
                    if(isUpdate == 3){
                        $("#user_roles_modal #roles").find("option[value='" + isUpdate + "']").prop("selected", "selected");
                    }
                    if(isDelete == 4){
                        $("#user_roles_modal #roles").find("option[value='" + isDelete + "']").prop("selected", "selected");
                    }
                    
                    $("#user_roles_modal #roles").multiselect("refresh");

                    $("#user_roles_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });

                    $( "#multi-select-full .multiselect-container.dropdown-menu li.active span" ).addClass("checked");
                    $("#body").addClass("modal-open-custom");
                    $("#user_roles_modal").css("overflow-x", "hidden");
                    $("#user_roles_modal").css("overflow-y", "auto");
                  }else {
                    // show_stack('error','Server encounter an error');
                    $("#user_roles_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                  }
                }else{
                    //show_stack('error',returnData.msg_string);
                    $("#user_roles_modal").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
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

</script>