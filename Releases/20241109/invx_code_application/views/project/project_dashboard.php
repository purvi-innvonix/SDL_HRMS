<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $child = NULL;
    $get_project_details = $pro_id = NULL;
    $allow_view = $allow_add = $allow_delete = $allow_edit = FALSE;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    	$cnt_settings = $output_data["cnt_settings"];
    	$cnt = $cnt_settings["cnt"];
    	$child = $cnt["childs"];
    	$is_cnt_settings = TRUE;
    	$cnt_url = $cnt_settings['cnt']['url'];
        $is_view = $child["cnt_17_1_1"];
        $is_add = $child["cnt_17_1_2"];
        $is_edit = $child["cnt_17_1_3"];
        $is_delete = $childs["cnt_17_1_4"];
    	$get_project_details = $output_data['get_project_details'][0];
    	$pro_id = $get_project_details['project_id'];
        $current_user = $output_data['current_user'];

		
		$getPermission = get_user_roles($current_user, $pro_id);

        if($this->auth->is_privileged($is_view["privilege_key"], $this->load->get_var("can_view")) || $getPermission[0]['is_view'] == IS_PROJECT_VIEW){
            $allow_view = TRUE;
        }
        if($this->auth->is_privileged($is_add["privilege_key"], $this->load->get_var("can_add")) || $getPermission[0]['is_insert'] == IS_PROJECT_INSERT){
            $allow_add = TRUE;
        }
        if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){
            $allow_edit = TRUE;
            $textCenter = "";
            $label_error = '<span class="require-sym">*</span>';
        }
        if($this->auth->is_privileged($is_delete["privilege_key"], $this->load->get_var("can_delete")) || $getPermission[0]['is_delete'] == IS_PROJECT_DELETE){
            $allow_delete = TRUE;
        }
    }
    $load_details_page = $cnt_url."load_details/";
    $load_dashboard_page = $cnt_url."ProjectDashboard/";
    $load_tasks_page = base_url()."projects/task/";
    $load_members_page = $cnt_url."load_members/";
    $load_reports = base_url()."projects/reports/";
    $load_doc = base_url()."projects/pro_doc/";
    $load_user_role = base_url()."projects/pms_role/";

    $load_actual_costs = $cnt_url."load_actual_costs/";
    $load_ideal_costs = $cnt_url."load_ideal_costs/";
    $load_crs_page = $cnt_url."load_crs/";
    $load_incidents_page = base_url()."projects/incidents/";
    $update_publish_status = $cnt_url."update_publish_status/";
    $update_billable_status = $cnt_url."update_billable_status/";
    $change_request_icon = base_url()."assets/images/change-request.png";
    $view_details_icon = base_url()."assets/images/view-details.png";
    $this->load->view("templates/flash_messages");
    ?>

    <style>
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

    .header-scroll-css {
        margin-top: -2px !important;
    }
    /* End slider */
    </style>

<div class="page-header page-header-default">
    <div class="breadcrumb-line pass-breadcrumb">
        <ul class="breadcrumb">
            <li><a href='<?=$cnt_url;?>'><i class='position-left'></i> Projects</a></li>
            <li class='active'><?php  echo $project_name = ($get_project_details['project_name']) ? ucfirst($get_project_details['project_name']) : ""; ?></li>
        </ul>
    </div>
</div>
<?php
    $display_status = $sta_font_color = "";
    $pro_status = $get_project_details['status'];
    	if($pro_status && $pro_status == 1){
    		$display_status = "<b>Active</b>";	
    		$sta_font_color = "style='color:green'";
    	}elseif (!is_null($pro_status)) {
    		$display_status = "<b>Archive</b>";
    		$sta_font_color = "style='color:#3493B3'";
    	}
    ?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="col-md-4 col-sm-4 col-xs-4 pro-status-content">
            <b>
                <h6><?= $project_name; ?></h6>
            </b>
            <span id="pro_status_header" <?= $sta_font_color; ?> ><?= $display_status; ?></span>
        </div>
        <?php
            $field_value = $checked = $disabled = $readonly = $checkedBill = "";
            $publish_status_value = $get_project_details['publish_status'];
            $publish_billable_status = $get_project_details['is_billable'];
            if($publish_status_value == 1){
            	$checked = "checked";
            	$field_value = "Private";
            }elseif(!is_null($publish_status_value)){
            	$field_value = "Public";
            }
            if(!$allow_edit){
            	$disabled = 'disabled="disabled"';
            	$readonly = 'readonly=readonly';
            }

            if($publish_billable_status == 1){
            	$checkedBill = "checked";
            }
            ?>

        <?php //if($allow_edit){ ?>
            <div class="col-md-4 col-sm-4 col-xs-4 pro-check-div">
                <label id="pr-status" for="is_billable">Billable:</label>
                <label class="switch" id="billable-lbl-div" style="margin-right:25px;">
                    <input type="checkbox" name="is_billable" <?=$checkedBill;?> id="is_billable" <?=$disabled; ?> value="1" <?= $readonly;?>>
                    <span class="slider round"></span>
                </label>

                <label id="pr-status" for="publish_status">Private:</label>
                <label class="switch">
                    <input type="checkbox" name="publish_status" <?=$checked;?> id="publish_status" <?=$disabled; ?> value="1" <?= $readonly;?>>
                    <span class="slider round"></span>
                </label>
            </div>
        <?php //} ?>

    </div>
</div>
<div class="row">
    <div class="clearfix"></div>
    <div class="tabbable">
        <!-- <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-left-content"> -->
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified navbar-tabs" id="project-ul">
        <!-- <ul class="nav nav-tabs nav-tabs-highlight navbar-tabs nav-pills nav-stacked emp-tab-list-side"> -->
        <?php if($allow_edit){?>
            <li class="<?= $allow_edit ? 'active' : '' ?>"general-header" id="dashboard-li-tab">
                <a href="#colored-justified-dashboard-tab" data-toggle="tab">
                <i class="icon-home2 position-left"></i>Dashboard
                </a>
            </li>
        <?php } ?>
            <li class="general-header <?= !$allow_edit ? 'active' : '' ?>" id="details-li-tab">
                <a href="#colored-justified-details-tab" data-toggle="tab">
                    <img src='<?= $view_details_icon; ?>' alt='Change Requests' class='pro-tab-img' id="pro-detail-img" width='25' height='22'>Details
                </a>
            </li>
            <li id="tasks-li-tab">
                <a href="#colored-justified-tasks-tab" data-toggle="tab">
                    <i class="icon-task position-left"></i>Tasks
                </a>
            </li>
            <li id="members-li-tab">
                <a href="#colored-justified-members-tab" data-toggle="tab">
                    <i class="icon-users4 position-left"></i>Members
                </a>
            </li>
            <?php if($allow_edit){?>
            <li id="reports-li-tab">
                <a href="#colored-justified-reports-tab" data-toggle="tab">
                    <i class="icon-file-text2 position-left"></i>Reports
                </a>
            </li> 
            <?php } ?>
            <li id="incident-li-tab">
                <a href="#colored-justified-incidents-tab" data-toggle="tab">
                    <i class="icon-info3 position-left"></i>Incidents
                </a>
            </li>
            <li id="doc-li-content">
                <a href="#colored-justified-docs-tab" data-toggle="tab">
                    <i class="icon-files-empty position-left"></i>Documents
                </a>
            </li>
            <?php if($allow_edit){?>
            <li id="cr-li-tab">
                <a href="#colored-justified-crs-tab" data-toggle="tab">
                    <i class="icon-pencil4 position-left"></i>Change Requests
                </a>
            </li>
            <?php } ?>
            
            <?php if($this->auth->is_privileged($is_edit["privilege_key"], $this->load->get_var("can_update"))){ ?>
            <!-- User roles tab -->
            <li id="user-role-li-tab">
                <a href="#colored-justified-user-role-tab" data-toggle="tab">
                    <i class="icon-user-lock position-left"></i>User Roles
                </a>
            </li>
            <?php } ?>

            <?php /* ?>
            <li><a href="#colored-justified-crs-tab" data-toggle="tab"><img src='<?= $change_request_icon; ?>' alt='Change Requests' width='25' height='25' class='pro-tab-img'>Change Requests</a></li>
            <?php */ ?>
        </ul>
        <!-- </div> -->
        <!-- <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 pro-right-content"> -->
        <div class="tab-content">
            <div class="tab-pane <?= $allow_edit ? 'active' : '' ?>" id="colored-justified-dashboard-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="dashboard-tab-content"></div>
            </div>
            <div class="tab-pane <?= !$allow_edit ? 'active' : '' ?>" id="colored-justified-details-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab -content" id="details-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-tasks-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="tasks-tab-content" style="margin: 0;padding: 0;">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-members-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="members-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-reports-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="reports-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-costs-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="costs-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-incidents-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="incident-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-docs-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="doc-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-crs-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="cr-tab-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-docs-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pro-tab-content" id="doc-all-content">
                </div>
            </div>
            <div class="tab-pane" id="colored-justified-user-role-tab">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="user-role-tab-content">
                </div>
            </div>

        </div>
        <!-- </div> -->     
    </div>
</div>

<?php 
//load member popup
$member_para_pass['member_popup_type'] = "member-tab";
$this->load->view('project/member_popup', $member_para_pass); 
?>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

<script type="text/javascript">
var pro_id = "<?php echo $pro_id; ?>";
var allow_edit = "<?php echo $allow_edit; ?>";
var load_details_page = "<?php echo $load_details_page; ?>";
var load_dashboard_page = "<?php echo $load_dashboard_page; ?>";
var load_tasks_page = "<?php echo $load_tasks_page; ?>";
var load_members_page = "<?php echo $load_members_page; ?>";
var load_doc = "<?php echo $load_doc; ?>";
var load_doc_all = "<?php echo $load_doc_all; ?>";
var load_reports = "<?php echo $load_reports; ?>";
var load_crs_page = "<?php echo $load_crs_page; ?>";
var load_actual_costs = "<?php echo $load_actual_costs; ?>";
var load_ideal_costs = "<?php echo $load_ideal_costs; ?>";
var load_incidents_page = "<?php echo $load_incidents_page; ?>";
var load_user_role = "<?php echo $load_user_role; ?>";

$('body').addClass('sidebar-xs');

//On page load loading detail tab content
$( document ).ready(function() {
    waitingDialog.show('Please Wait...');


    if(allow_edit){
        var pro_para = {'pro_id': pro_id}
        $("#dashboard-tab-content").load(load_dashboard_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    }else{
        var pro_para = {'pro_id': pro_id}
        $("#details-tab-content").load(load_details_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
        	waitingDialog.hide();
        });
    }

    //On page load loading dashboard tab content

    //On details tab click load details page
    $('body').on('click', '#details-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
         $("#details-tab-content").load(load_details_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });



    

    //On taks tab click load tasks page
    $('body').on('click', '#tasks-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
         $("#tasks-tab-content").load(load_tasks_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    //On members tab click load details tab page
    $('body').on('click', '#members-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
        $("#members-tab-content").load(load_members_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    if(allow_edit){
        //On costs tab click load costs page
        $('body').on('click', '#costs-li-tab', function(){
            waitingDialog.show('Please Wait...');
            var pro_para = {'pro_id': pro_id}
             $("#costs-tab-content").load(load_actual_costs, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                waitingDialog.hide();
            });
        });

        //On Reports tab click load reports page
        $('body').on('click', '#reports-li-tab', function(){
            waitingDialog.show('Please Wait...');
            var pro_para = {'pro_id': pro_id}
            $("#reports-tab-content").load(load_reports, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                waitingDialog.hide();
            });
        });

        //On dashboard tab click load project dashboard page
        $('body').on('click', '#dashboard-li-tab', function(){
            waitingDialog.show('Please Wait...');
            window.location.reload();
            var pro_para = {'pro_id': pro_id}
            $("#dashboard-tab-content").load(load_dashboard_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                waitingDialog.hide();
            });
        });
    } 

    //On document tab click load document tab page
    $('body').on('click', '#doc-li-content', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
        $("#doc-tab-content").load(load_doc, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    //On change request tab click load cr listing page
    $('body').on('click', '#cr-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
        $("#cr-tab-content").load(load_crs_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    //On incident tab click load incident page
    $('body').on('click', '#incident-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
        $("#incident-tab-content").load(load_incidents_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    //load user roles permission tab
     $('body').on('click', '#user-role-li-tab', function(){
        waitingDialog.show('Please Wait...');
        var pro_para = {'pro_id': pro_id}
        $("#user-role-tab-content").load(load_user_role, {'pro_para':pro_para}, function(data, status, jqXGR) { 
            waitingDialog.hide();
        });
    });

    //Make project status change using Ajax
    $('body').on('click', '#publish_status', function() { 
        var publish_status = ($(this).prop("checked") == true) ? (1) : '';
        if ($.isNumeric(pro_id)){
            swal({
                title: "Are you sure you want to change project status ?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    if(publish_status){
                        $("#publish_status").prop( "checked", false);
                    }else{
                        $("#publish_status").prop( "checked", true);
                    }
                    return false;
                }
                var url = "<?php echo $update_publish_status; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {pro_id: pro_id, publish_status: publish_status},
                    async:false,
                    beforeSend: function () {
                        $(".confirm").attr("disabled", true);
                        $(".cancel").attr("disabled", true);
                    },
                    success: function (returnData) {
                        if (returnData.is_success){
                            swal({
                                title: "Project status changed successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {
                                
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
            if(publish_status){
                $("#publish_status").prop( "checked", false);
            }else{
                $("#publish_status").prop( "checked", true);
            }
        }
    });

    //Make project billable status change using Ajax
    $('body').on('click', '#is_billable', function() { 
        var is_billable = ($(this).prop("checked") == true) ? (1) : '';
        if ($.isNumeric(pro_id)){
            swal({
                title: "Are you sure you want to change billable status ?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    if(is_billable){
                        $("#is_billable").prop( "checked", false);
                    }else{
                        $("#is_billable").prop( "checked", true);
                    }
                    return false;
                }
                var url = "<?php echo $update_billable_status; ?>";
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {pro_id: pro_id, is_billable: is_billable},
                    async:false,
                    beforeSend: function () {
                        $(".confirm").attr("disabled", true);
                        $(".cancel").attr("disabled", true);
                    },
                    success: function (returnData) {
                        if (returnData.is_success){
                            swal({
                                title: "Billable status changed successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() {    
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
            if(is_billable){
                $("#is_billable").prop( "checked", false);
            }else{
                $("#is_billable").prop( "checked", true);
            }
        }
    });    
});
</script>