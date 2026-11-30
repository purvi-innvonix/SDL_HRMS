<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $post_link = NULL;
    $put_link = NULL;
    $delete_link = NULL;
    $profile_link = NULL;
    $my_leave_status = '';
    $leave_status = '';
    $user_account = '';
    $leave_of_type = '';
    $get_list = $get_my_leave_list = array();
    $from_date = $to_date = '';
    $is_admin = $this->auth->is_admin();

    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    	$cnt_settings = $output_data["cnt_settings"];
    	$cnt = $cnt_settings["cnt"];
    	$cnt_child = $cnt_settings["cnt_child"];
    	$cnt_key = $cnt_settings["cnt_key"];
    	$child = $cnt_settings["child"];
    	$is_cnt_settings = TRUE;
    
    	$post_link = $cnt["url"] . "post/";
    	$put_link = $cnt["url"] . "put/";
    	$delete_link = $cnt["url"] . "delete/";
    	$profile_link = base_url() . "user/put/";
    
    	$user_id = $output_data["user_id"];
    }
    
    $current_user_id = $this->auth->get_user_id();
    $current_user_data = get_user_profile($current_user_id);
    $immidiate_reportsto = get_immidiate_reportsto($current_user_id);
    if (isset($output_data, $output_data["get_list"]) && !empty($output_data["get_list"]) && count($output_data["get_list"]) > 0) {
    	foreach ($output_data["get_list"]["leave"] as $key => $value) {
    		if (isset($user_id) && $user_id == $value["leav_uacc_id"]) {
    			$get_my_leave_list[] = $value;
    		}
    	}
    	$my_leave_status = $output_data["my_leave_status"]; //tab1
    	$user_account = $output_data["user_account"]; //tab2
    	$leave_status = $output_data["leave_status"];
    	$leave_of_type = $output_data["leave_type"];
    	$from_date = $output_data["from_date"];
    	$to_date = $output_data["to_date"];
    	$imidiate_report = $output_data['imidiate_report'];
    }
    if (isset($output_data, $output_data["get_list_filtered"]) && !empty($output_data["get_list_filtered"]) && count($output_data["get_list_filtered"]) > 0) {
    	foreach ($output_data["get_list_filtered"] as $key => $value) {
    		if (isset($user_id) && $user_id == $value["leav_uacc_id"]) {
    
    		} else {
    			if ($output_data['imidiate_report'] != '' && !$is_admin && !$this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
    				$in_reportsto = array_search($value["leav_uacc_id"], array_column($immidiate_reportsto, 'uacc_id'));
    			} else {
    				$in_reportsto = TRUE;
    			}
    
    			if ($in_reportsto !== FALSE) {
    				$get_list[] = $value;
    			}
    
    		}
    
    	}
    
    	$user_account = $output_data["user_account"]; //tab2
    	$leave_status = $output_data["leave_status"];
    	$leave_of_type = $output_data["leave_type"];
    	$from_date = $output_data["from_date"];
    	$to_date = $output_data["to_date"];
    	$imidiate_report = $output_data['imidiate_report'];
    }
    $tab = $output_data["tab"];
    $tab1_active = "active";
    $tab2_active = "";
    if ($tab == 2) {
    	$tab2_active = "active";
    	$tab1_active = "";
    }
    
    $user_list = array();
    
    if (isset($output_data, $output_data["get_user_list"]) && !empty($output_data["get_user_list"]) && count($output_data["get_user_list"]) > 0) {
    	$user_list = $output_data["get_user_list"];
    	foreach ($user_list as $key => $value) {
    		if ($value['uacc_id'] == $current_user_id) {
    			unset($user_list[$key]);
    			break;
    		}
    	}
    
    }
    
    $list_leave = $this->config->item("app_settings_7");
    $leave_type_array = $this->config->item("app_settings_14");
    unset($leave_type_array[3]);
    unset($leave_type_array[4]);
    
    $approve_key = array_search("status_approve", array_column($list_leave, 'dev_key'));
    $reject_key = array_search("status_reject", array_column($list_leave, 'dev_key'));
    $approve_leave_key = $list_leave[$approve_key]['key'];
    $reject_leave_key = $list_leave[$reject_key]['key'];
    
    $uacc_ext_resignation_date = $uacc_final_goodbye = null;
    if (isset($current_user_data) && !empty($current_user_data)) {
    	$uacc_ext_resignation_date = $current_user_data['uacc_ext_resignation_date'];
        $uacc_final_goodbye = $current_user_data['final_good_bye'];
    }
    
    $curentDate = date("Y/m/d");
    $passYear = get_financial_year_leave($curentDate); /**Get financial Year */
    $getFinancialYear = explode("-",$passYear);
    $getCurrentUserData = get_user_all_leave_data($current_user_id, $getFinancialYear[0], $getFinancialYear[1]); /** Get Current User Leave Record */
    $getProbationLeave = get_probation_leave($current_user_id); /** Get User Probation leaves */
    $getInternshipLeave = get_internship_leave($current_user_id);
    $used_paid_leave = $used_sick_leave = 0;
    $used_sick_leave = get_user_used_sick_leave($current_user_id, $getFinancialYear, LEAVE_PRIMARY_TYPE_SICK);
    $used_paid_leave = get_user_used_sick_leave($current_user_id, $getFinancialYear, LEAVE_PRIMARY_TYPE_PAID);

    $used_probation_leave = get_user_used_probation_leave($current_user_id, LEAVE_PRIMARY_TYPE_PROBATION);

    $used_internship_leave = get_user_used_internship_leave($current_user_id, LEAVE_PRIMARY_TYPE_INTERNSHIP);

    $getUserBirthdayLeave = get_preference_setting();
    $getBirthDateData = getYearBasedLeaveType($current_user_id, LEAVE_PRIMARY_TYPE_BIRTHDAY, $getFinancialYear[0], $getFinancialYear[1]); /**Get Year based birthday leave data user already apply leave or not */
    $getAnniversaryData = getYearBasedLeaveType($current_user_id, LEAVE_PRIMARY_TYPE_ANNIVERSARY, $getFinancialYear[0], $getFinancialYear[1]); /**Get Year based Anniversary leave data user already apply leave or not */	

    $totalBirthdayLeave = $getUserBirthdayLeave['birthday_leave']; //total no of birthday leave
    $totalAnniversaryLeave = $getUserBirthdayLeave['anniversary_leave']; //total no of anniversary leave
    $getUserData = get_user_active_list($current_user_id);
    $userBirthDate = $getUserData[0]['uacc_dob']; //get user birthdate.
    $userAnniversaryDate = $getUserData[0]['uacc_anniversary_dt']; //get User Anniversary date.
    $get_leave_deduction_logs = get_leave_deduction_logs($current_user_id, $getFinancialYear[0], $getFinancialYear[1]);
    $log_messages = "";
    $popover_content = "";
    ?>
    <style>
        .icon-info22 {
            cursor: pointer;
        }
        .modal-body {
            max-height: 400px; /* Set a maximum height */
            overflow-y: auto; /* Enable vertical scrolling */
        }
        .modal-dialog {
            width: 45%; /* Increase the width */
            max-width: none; /* Remove max-width restriction */
        }
    </style>
<!-- Modal -->
<div class="modal fade" id="myModal" class="my-leave-modal" role="dialog">
    <div class="modal-dialog modal-sm">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-transform: capitalize;">Leave application of <span id="modal_user"></span></h4>
            </div>
            <hr style="margin-bottom: 0;">
            <div class="alert alert-warning alert-styled-left alert-arrow-left alert-bordered" id="modal_warning_div" style="display:none;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span><span class="sr-only">Close</span></button>
                <span class="text-semibold">Warning!</span> User applied Sick Leave before the holiday/weekend and Paid Leave after it.
            </div>
            <div class="modal-body">
                <div class="content">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12">
                            <div class="content-group">
                                <div class="panel panel-body no-border-top no-border-radius-top">
                                    <div class="form-group">
                                        <label class="text-semibold">Leave Type:</label>
                                        <span class="pull-right-sm" id="modal_type"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Leave Day:</label>
                                        <span class="pull-right-sm" id="modal_day"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Applied By:</label>
                                        <span class="pull-right-sm" id="modal_applied_by"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Apply Date & Time:</label>
                                        <span class="pull-right-sm" id="modal_apply_date"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">User IP Address:</label>
                                        <span class="pull-right-sm" id="modal_ip_address"></span>
                                    </div>
                                    <div class="form-group present-date" style="display: none;">
                                        <label class="text-semibold">Present Date:</label>
                                        <span class="pull-right-sm" id="modal_present"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Start Date:</label>
                                        <span class="pull-right-sm" id="modal_start"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">End Date:</label>
                                        <span class="pull-right-sm" id="modal_end"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">No. of Day's:</label>
                                        <span class="pull-right-sm" id="modal_noofdays"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Status:</label>
                                        <span class="pull-right-sm" id="modal_status"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Approved/ Rejected By:</label>
                                        <span class="pull-right-sm" id="modal_approveby"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-semibold">Status Updated Date & Time:</label>
                                        <span class="pull-right-sm" id="modal_updateddt"></span>
                                    </div>
                                    <div class="form-group no-margin-bottom">
                                        <label class="text-semibold">Reason:</label>
                                        <span class="pull-right-sm" id="modal_reason"></span>
                                    </div>
                                    <div class="form-group medical-cert-div" style="display: none;">
                                        <hr>
                                        <label class="text-semibold">Medical Certificate:</label>
                                        <span class="pull-right-sm"><a href="" id="modal_cert_link" target="_blank" class="btn btn-xs btn-info"><i class="icon-download4"></i> Download</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-center">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Leave Delete Confirmation</h4>
            </div>
            <div class="modal-body text-center">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Please enter the reason for deleting the leave:</p>
                <div class="form-group">
                    <input type="text" id="delete_reason" name="delete_reason" class="form-control" placeholder="Enter reason...">
                    <span id="delete_reason_error" class="text-danger" style="display:none;">Please enter a reason before deleting.</span>
                </div>
            </div>
            <div class="modal-footer text-center" style="text-align:center;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success confirm">Confirm</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- Leave deduciton modal -->
<div class="modal fade" id="leaveDeductionModal" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Leave Deduction</h4>
            </div>
            <div class="modal-body">
                <?php
                    if($get_leave_deduction_logs){
                            $popover_content .= "<ul>";
                            foreach ($get_leave_deduction_logs as $log) {
                                $popover_content .= "<li><strong>" . $log['logged_date'] . "</strong>: " . $log['message'] . "</li><br>";
                            }
                            $popover_content .= "</ul>"; 
                    }else{
                        $popover_content .= "No logs found.";
                    }
                    $log_messages = $popover_content;
                    echo $log_messages;
                ?>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3  style="display: inline-block;"><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($child["full_title"]) : NULL; ?></span>
            </h3>
            <!-- Start Leave Display Part -->
            <?php if(!$is_admin){
                $app_settings_9 = $this->config->item("app_settings_9");
                if($current_user_data['uacc_ext_join_status'] == intval($app_settings_9[0]['key'])) {?>
                
                    <label class="control-label leave-lable"> <!-- Start Paid Leave Lable -->
                        <h6>Paid:
                            <?php if($getCurrentUserData->total_paid_leave > $used_paid_leave) { ?>
                                <label class="label label-warning">
                                <?php echo number_format(floatval($used_paid_leave), 2); ?></label>
                            <?php }else{ ?>
                                <label class="label label-danger">
                                <?php echo number_format(floatval($used_paid_leave), 2); ?></label>
                            <?php }?>
                                / <label class="label label-success"> 
                            <?php echo number_format(floatval($getCurrentUserData->total_paid_leave), 2); ?>
                            </label> 
                        </h6>
                    </label> <!-- End Paid Leave Lable -->

                    <label class="control-label leave-lable"> <!-- Start Sick Leave Lable -->
                        <h6> Sick:
                            <?php if($getCurrentUserData->total_sick_leave > $used_paid_leave) { ?>
                                <label class="label label-warning">
                                <?php echo number_format(floatval($used_sick_leave), 2); ?></label>
                            <?php }else{ ?>
                                <label class="label label-danger">
                                <?php echo number_format(floatval($used_sick_leave), 2); ?></label>
                            <?php }?>
                                / <label class="label label-success">
                                <?php echo number_format(floatval($getCurrentUserData->total_sick_leave), 2); ?>
                            </label> 
                        </h6>
                    </label> <!-- End Sick Leave Lable -->

                <?php }?>
                    <label class="control-label leave-lable"> <!-- Start Probation Leave lable -->
                        <h6>Probation: 
                            <?php if($getProbationLeave["total_probation_leave"] > $used_probation_leave) { ?>
                                <label class="label label-warning">
                                <?php echo number_format(floatval($used_probation_leave), 2); ?></label>
                            <?php }else{ ?>
                                <label class="label label-danger">
                                <?php echo number_format(floatval($used_probation_leave), 2); ?></label>
                            <?php }?>
                            / <label class="label label-success">
                            <?php echo number_format(floatval($getProbationLeave["total_probation_leave"]), 2); ?></label> 
                        </h6>
                    </label>
                <!-- Start Probation Leave lable -->
                 <!-- Start internship Leave lable -->
                    <label class="control-label leave-lable"> <!-- Start internship Leave lable -->
                        <h6>Internship: 
                            <?php if($getInternshipLeave["total_intern_leave"] > $used_internship_leave) { ?>
                                <label class="label label-warning">
                                <?php echo number_format(floatval($used_internship_leave), 2); ?></label>
                            <?php }else{ ?>
                                <label class="label label-danger">
                                <?php echo number_format(floatval($used_internship_leave), 2); ?></label>
                            <?php }?>
                            / <label class="label label-success">
                            <?php echo number_format(floatval($getInternshipLeave["total_intern_leave"]), 2); ?></label> 
                        </h6>
                    </label>
                <!-- End internship Leave lable -->

                <label class="control-label leave-lable"> <!-- Start Birthday / Anniversary Leave lable -->
                <h6>Birthday / Anniversary :
                <?php if($getBirthDateData && count($getBirthDateData) > 0){ ?>
                    <label class="label label-danger">
                    <?php echo number_format(floatval(0), 2); ?></label> 
                <?php }else{ ?>
                <?php if($userBirthDate){ ?>
                        <label class="label label-success">
                        <?php echo number_format(floatval($totalBirthdayLeave), 2); ?></label> 
                    <?php }else{?>
                        <label class="label label-danger">
                        <?php echo number_format(floatval(0), 2); ?></label> 
                    <?php }
                }?>
        
                <?php if($getAnniversaryData && count($getAnniversaryData) > 0){ ?>
                    / <label class="label label-danger">
                    <?php echo number_format(floatval(0), 2); ?></label> 
                <?php }else{ ?>
                    <?php if($userAnniversaryDate){ ?>
                    / <label class="label label-success">
                        <?php echo number_format(floatval($totalAnniversaryLeave), 2); ?></label> 
                    <?php }else{?> 
                        / <label class="label label-danger">
                        <?php echo number_format(floatval(0), 2); ?></label>
                    <?php }
                }?>

                </h6>
                </label> <!-- End Birthday Leave lable -->
                <span data-popup="popover" class="icon-info22" data-html="true" data-placement="right" data-trigger="hover" data-content="<strong>Click here to display leave deduction logs</strong>"><span>
            <?php } ?>
            <!-- End Leave Display Part -->
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view")) && $uacc_final_goodbye == null) {
            	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Leave Application</a>
            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
            <li class="<?php echo $tab1_active; ?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>Your Leave</a></li>
            <li class="<?php echo $tab2_active; ?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-laptop position-left"></i>Leaves To Approve</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane <?php echo $tab1_active; ?>" id="colored-justified-tab1">
                <div class="panel-heading padding-tb-0" >
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        <label class="control-label col-lg-1 col-md-1 col-sm-2 col-xs-2" for="req_view_month">Status:</label>
                                        <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 ">
                                            <select class="select2_group select form-control has-required" name="status" data-placeholder="All">
                                                <option selected>All</option>
                                                <?php
                                                    foreach ($list_leave as $key => $value) {
                                                    	echo "<option " . ((isset($my_leave_status) && intval($my_leave_status) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                    ?>
                                            </select>
                                        </div>
                                        <input type="hidden" name="tab" value="1">
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <button type="submit" class="btn btn-primary" >View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
                <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Leave Type</th>
                            <th>Leave Day</th>
                            <th># Days</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th class="text-center">Status</th>
                            <th>Apply Date</th>
                            <th>Reason</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if (isset($get_my_leave_list) && !empty($get_my_leave_list) && count($get_my_leave_list) > 0) {
                            	foreach ($get_my_leave_list as $key => $value) {
                            		$id = $value["leav_id"];
                            
                            		$leav_apply_by = $value["leav_apply_by_first_name"] . " " . $value["leav_apply_by_last_name"];
                            
                            		$temp_td8_str = $value["leav_reason"];
                            		$td8_str = substr($temp_td8_str, 0, 50);
                            		$sub_td8_str = (substr($temp_td8_str, 51, 100) != '') ? '...' : '';
                            
                            		$td4_str = NULL;
                            		$td5_str = NULL;
                            		$td6_str = NULL;
                            		$td7_str = NULL;
                            
                            		$td_type_str = NULL;
                            		$td_type_data = $value["leav_type"];
                            
                            		$td_leav_primary_type_str = NULL;
                            		$td_leav_primary_type_data = $value["leav_primary_type"];
                            
                            		$td4_data = new DateTime($value["leav_start_date"]);
                            		$td5_data = new DateTime($value["leav_end_date"]);
                            		$td6_data = $value["leav_status"];
                            		$td7_data = new DateTime($value["leav_created_date"]);
                            		$now = new DateTime();
                            
                            		$td4_str = $td4_data->format("j M, Y");
                            		//$td4_data_temp = $td4_data->format("Y-m-d");
                            		$td5_str = $td5_data->format("j M, Y");
                            
                            		$td7_str = $td7_data->format('d/m/Y g:i A');
                            
                            		$edit_str = NULL;
                            		$delete_str = NULL;
                            		$temp_put_link = "javascript:;";
                            		$sick_leave = NULL;
                            
                            		$list = $this->config->item("app_settings_14");
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td_leav_primary_type_data)) {
                            					$td_leav_primary_type_str = $list_value["value"];
                            					if ($list_value["dev_key"] == "sick_leave") {
                            						$sick_leave = TRUE;
                            					}
                            				}
                            			}
                            		}
                            
                            		/* EDIT FUNCTIONALITY COMMENTED OUT - as per requirement
                            		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
                            			if ($sick_leave == TRUE) {
                            				$temp_put_link = $put_link . $id . "?tab=1";
                            				$edit_str = "<li><a title='Edit' href='" . $temp_put_link . "'  data-popup='tooltip' class=''><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                            			} else {
                            				if ($td4_data->format("Y-m-d") >= $now->format("Y-m-d")) {
                            					$temp_put_link = $put_link . $id . "?tab=1";
                            					$edit_str = "<li><a title='Edit' href='" . $temp_put_link . "'  data-popup='tooltip' class=''><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                            				}
                            			}
                            		}
                            		END EDIT COMMENTED OUT */
                            		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
                            			$delete_str = "<li><a href='' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                            		}
                            
                            		$list = $this->config->item("app_settings_6");
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td_type_data)) {
                            					$td_type_str = $list_value["value"];
                            				}
                            			}
                            		}
                            
                            		$skip_row = false;
                            		$list = $this->config->item("app_settings_7");
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td6_data)) {
                            					if (strval($list_value["dev_key"]) == "status_pending") {
                            						$td6_str = '<span class="label label-info">' . $list_value["value"] . '</span>';
                            						if ($my_leave_status != '1') {
                            							$skip_row = true;
                            						}
                            					} elseif (strval($list_value["dev_key"]) == "status_approve") {
                            						$td6_str = '<span class="label label-success">' . $list_value["value"] . '</span>';
                            						$delete_str = '';
                            						if ($my_leave_status != '2') {
                            							$skip_row = true;
                            						}
                            						$edit_str = '';
                            					} elseif (strval($list_value["dev_key"]) == "status_reject") {
                            						$td6_str = '<span class="label label-danger">' . $list_value["value"] . '</span>';
                            						$delete_str = '';
                            						if ($my_leave_status != '3') {
                            							$skip_row = true;
                            						}
                            						$edit_str = '';
                            					} elseif (strval($list_value["dev_key"]) == "status_cancel") {
                            						$td6_str = '<span class="label label-default">' . $list_value["value"] . '</span>';
                            						$delete_str = '';
                            						$edit_str = '';
                            					} else {
                            						$td6_str = '<span class="label label-danger">Something went to wrong</span>';
                            						$delete_str = '';
                            						$edit_str = '';
                            					}
                            				}
                            			}
                            		}

                                    if($td_leav_primary_type_data == LEAVE_PRIMARY_TYPE_BIRTHDAY){
                                        $edit_str = '';
                                    }

                                    if($td_leav_primary_type_data == LEAVE_PRIMARY_TYPE_ANNIVERSARY){
                                        $edit_str = '';
                                    }
                            
                            		if ($skip_row == TRUE && $my_leave_status != '') {
                            			continue;
                            		}
                            $is_pattern_detected = (isset($value['leav_is_pattern_detected']) && $value['leav_is_pattern_detected'] == 1);
                             		$warning_str_t2 = '';
                             		if ($is_pattern_detected) {
                             			$warning_str_t2 = ' <i class="icon-warning22 text-danger" data-popup="tooltip" title="Leave has been applied before the holiday/weekend. Please be aware that leave request after the holiday/weekend may require additional review."></i>';
                             		}
                            		echo '<tr data-id="' . $id . '">';
                            		echo "<td>" . ucfirst(strval($value["leav_apply_by_first_name"])) . " " . ucfirst(strval($value["leav_apply_by_last_name"])) . $warning_str_t2 . "</span></td>";
                            		echo "<td>" . $td_leav_primary_type_str . "</td>";
                            		//echo "<td>" . var_dump($sick_leave) . "</td>";
                            		echo "<td>" . $td_type_str . "</td>";
                            		echo "<td class=''>" . $value["leav_no_of_days"] . "</td>";
                            		echo "<td data-order='" . $td4_data->getTimestamp() . "'>" . $td4_str . "</td>";
                            		echo "<td data-order='" . $td5_data->getTimestamp() . "'>" . $td5_str . "</td>";
                            		echo "<td class='text-center'>" . $td6_str . "</td>";
                            
                            		echo "<td data-order='" . $td7_data->getTimestamp() . "'>" . $td7_data->format('j M, Y') . "</td>";
                            		echo '<td><span data-popup="tooltip" title="' . $temp_td8_str . '">' . $td8_str . $sub_td8_str . '</span></td>';
                             		$download_cert = '';
                             		if (isset($value['leave_certificate']) && !empty($value['leave_certificate'])) {
                             			$download_cert = "<li><a title='Download Medical Certificate' data-popup='tooltip' target='_blank' href='" . base_url('leave/leave_application/download_certificate/') . $id . "'><i class='icon-download4 theme-color font-lg'></i></a></li>";
                             		}
                             		echo "<td class='text-center'><ul class='icons-list'>" . $download_cert . $edit_str . $delete_str . "</ul></td>";
                            		echo '</tr>';
                            	}
                            }
                            ?>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane <?php echo $tab2_active; ?>" id="colored-justified-tab2">
                <div class="panel-heading padding-tb-0" >
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        <input type="hidden" name="tab" value="2">
                                        <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 form-group">
                                            <label class="control-label" for="user_account">User Account:</label>
                                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                                <option selected='selected'>All</option>
                                                <?php
                                                    if (isset($user_list) && !empty($user_list)) {
                                                    	foreach ($user_list as $user) {
                                                    		echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                                    	}
                                                    }?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month">From:</label>
                                            <input type="text" class="form-control has-required" id="from_date" name="from_date" value="<?php echo $from_date; ?>" placeholder="DD-MM-YYYY"   autocomplete="off">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month">To:</label>
                                            <input type="text" class="form-control has-required" id="to_date" name="to_date" value="<?php echo $to_date; ?>" value="" placeholder="DD-MM-YYYY"   autocomplete="off">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="status">Status:</label>
                                            <select class="select2_group select form-control has-required" name="leave_status" data-placeholder="All">
                                                <option selected>All</option>
                                                <?php
                                                    foreach ($list_leave as $key => $value) {
                                                    	echo "<option " . ((isset($leave_status) && intval($leave_status) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                    ?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="status">Type Of Leave:</label>
                                            <select class="select2_group select form-control has-required" name="leave_type" data-placeholder="All">
                                                <option  selected>All</option>
                                                <?php
                                                    foreach ($leave_type_array as $key => $value) {
                                                    	echo "<option " . ((isset($leave_of_type) && intval($leave_of_type) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                    ?>
                                            </select>
                                        </div>
                                        <?php
                                            if (!$this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                            	?>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                                            <label class="control-label" for="imidiate_report">Immediate Report:</label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                            <input type="checkbox" name="imidiate_report" id="imidiate_report" value="1" <?php echo ((isset($imidiate_report) && $imidiate_report == 1) ? 'checked' : ''); ?>>
                                            <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <?php }?>
                                        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="submit" class="btn btn-primary" >View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
                <table id="all_user_list1" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Leave Type</th>
                            <th>Leave Day</th>
                            <th># Days</th>
                            <th>Apply Date</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th class="text-center">Status</th>
                            <th >Approved / Rejected By</th>
                            <th width = "12%">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if (isset($get_list) && !empty($get_list) && count($get_list) > 0) {
                            	foreach ($get_list as $key => $value) {
                                    $leave_type_system = NULL;
                            		$id = $value["leav_id"];
                            		$title = $value["leav_reason"];
                            		$leav_apply_by = $value["leav_apply_by_first_name"] . " " . $value["leav_apply_by_last_name"];
                                    $leave_type_system = $value['leav_type_system'];
                                    $leav_no_of_days = $value["leav_no_of_days"]; // Number of leave days for the current row
                                    $total_leave_days += $leav_no_of_days;
                            
                            		$td4_str = NULL;
                            		$td5_str = NULL;
                            		$td6_str = NULL;
                            		$td7_str = NULL;
                            		$td8_str = NULL;
                            		$temp_td8_str = NULL;
                            		$sub_td8_str = NULL;
                            		$approve_str = NULL;
                            		$reject_str = NULL;
                                    $edit_str = NULL;                                    
                            		$temp_put_link = "javascript:;";
                                    $delete_str = NULL;
                                    $isAdmin = NULL;
                            
                            		$td_type_str = NULL;
                            		$td_type_data = $value["leav_type"];
                            		$l_type = NULL;
                            
                            		$td_leav_primary_type_str = NULL;
                            		$td_leav_primary_type_data = $value["leav_primary_type"];
                            
                            		$td4_data = new DateTime($value["leav_start_date"]);
                                    
                            		$td5_data = new DateTime($value["leav_end_date"]);
                                    // echo "<pre>";
                                    // print_r("leav_start_date :".$td5_data);
                                    // print_r("leav_end_date :".$td4_data);
                                    // die;
                            		$td6_data = $value["leav_status"];
                            		$td7_data = new DateTime($value["leav_created_date"]);
                            		$leav_updated_date = new DateTime($value["leav_updated_date"]);
                            		$temp_td8_str = $value["leav_reason"];
                            		$approved_by = get_user_name($value["leav_updated_by"]);
                            		$td8_str = substr($temp_td8_str, 0, 50);
                            		$sub_td8_str = (substr($temp_td8_str, 51, 100) != '') ? '...' : '';
                                    
                            		$td4_str = $td4_data->format("Y-m-d");
                            		$td5_str = $td5_data->format("Y-m-d");
                            		$td7_str = $td7_data->format('Y-m-d');

                            		$td12_str = '';
                            		if (isset($value["leav_present_date"]) && !empty($value["leav_present_date"])) {
                            			$td12_str = new DateTime($value["leav_present_date"]);
                            			$td12_str = $td12_str->format('j M, Y');
                            		}
                            		$updated_dt = $leav_updated_date->format('j M, Y');
                            		$updated_dt_time = $leav_updated_date->format('j M, Y g:i A');
                            		$apply_date_time_str = $td7_data->format('j M, Y g:i A');
                            		$ip_address_str = !empty($value["leav_ip_address"]) ? $value["leav_ip_address"] : '-';
                            		$applied_by_str = '-';
                            		if (!empty($value["leav_created_by"])) {
                            			$created_by_user = get_user_name($value["leav_created_by"]);
                            			if (!empty($created_by_user) && isset($created_by_user->first_name)) {
                            				$applied_by_str = trim($created_by_user->first_name . ' ' . $created_by_user->last_name);
                            			}
                            		}
                                    $Leave_date = date('j M, Y', strtotime($value["leav_start_date"]));
                            
                            		//$from_date = new DateTime($from_date)->format("Y-m-d");
                            
                            		$list = $this->config->item("app_settings_6");
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td_type_data)) {
                            					$td_type_str = $list_value["value"];
                            				}
                            			}
                            		}

                                    if($is_admin == 1){
                                        $delete_str = "<li><a href='' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                                        //if want delete after approved or reject by admin then uncomment below code and comment above line  
                                        //  if($td6_data == 2){
                                        //     $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                                        // }elseif($td6_data == 3){
                                        //     $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                                        // }
                                        $isAdmin = 1;
                                    }else{
                                        $delete_str = '';
                                        $isAdmin = NULL;
                                    }
                            
                            		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
                            			$approve_str = "<li><a title='Approve' data-popup='tooltip' class='approve_leave' href='javascript:;'><i class='icon-checkmark4 theme-color font-lg'></i></a></li>";
                            			$reject_str = "<li><a title='Reject' data-popup='tooltip' class='reject_leave' href='javascript:;'><i class='icon-cross2 theme-color font-lg'></i></a></li>";
                            		}
                            		$skip_row1 = false;
                            		$pending = 0;
                                    $list = $this->config->item("app_settings_7");
                                    $list2 = $this->config->item("app_settings_14");
                                    $system_leave = array_search("system_leave", array_column($list2, 'dev_key'));
                                    $leav_system_type = $list2[$system_leave]['key'];
                                    if($td_leav_primary_type_data == LEAVE_PRIMARY_TYPE_LWP){
                                        if($value["leav_no_of_days"] == 0.5){
                                            $approve_rejected_by = "By ".$this->config->item('system_name')." for ".$Leave_date;                                        
                                        }else{
                                            $approve_rejected_by = "By ".$this->config->item('system_name')." for ".$Leave_date;                                        
                                        }
                                    }else{
                                        if($value["leav_primary_type"] == $leav_system_type){
                                            $approve_rejected_by = "By " . $this->config->item('system_name') . " on " . $updated_dt;
                                        }else{
                                            $approve_rejected_by = "By " . strtoupper($approved_by->first_name . " " . $approved_by->last_name) . " on " . $updated_dt;
                                        }
                                    }
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td6_data)) {
                            					if (strval($list_value["dev_key"]) == "status_pending") {
                            						$td6_str = '<span class="label label-info">' . $list_value["value"] . '</span>';
                            						if ($leave_status != '1') {
                            							$skip_row1 = true;
                            						}
                            						$pending = 1;
                            						$approve_rejected_by = "-";
                            					} elseif (strval($list_value["dev_key"]) == "status_approve") {
                            						$td6_str = '<span class="label label-success">' . $list_value["value"] . '</span>';
                            						$approve_str = '';
                            						if ($leave_status != '2') {
                            							$skip_row1 = true;
                            						}
                            					} elseif (strval($list_value["dev_key"]) == "status_reject") {
                            						$td6_str = '<span class="label label-danger">' . $list_value["value"] . '</span>';
                            						$reject_str = '';
                            						if ($leave_status != '3') {
                            							$skip_row1 = true;
                            						}
                            					} elseif (strval($list_value["dev_key"]) == "status_cancel") {
                            						$td6_str = '<span class="label label-default">' . $list_value["value"] . '</span>';
                            						$reject_str = $approve_str = '';
                            						if ($leave_status != '4') {
                            							$skip_row1 = true;
                            						}
                            					} else {
                            						$td6_str = '<span class="label label-danger">Something went to wrong</span>';
                            						$reject_str = $approve_str = '';
                            					}
                            				}
                            			}
                            		}
                            
                            		if ($user_account != '' && $user_account != $value["leav_uacc_id"]) {
                            			continue;
                            		}
                            
                            		if ($skip_row1 == TRUE && $leave_status != '') {
                            			continue;
                            		}
                            
                            		$list = $this->config->item("app_settings_14");
                            		if (isset($list) && !empty($list)) {
                            			foreach ($list as $list_key => $list_value) {
                            				if (intval($list_value["key"]) == intval($td_leav_primary_type_data)) {
                                                if($list_value["key"] == $leav_system_type){
                                                    $show_leave_type = intval($list_value["key"]);
                                                    $td_leav_primary_type_str = "LWP Leave";
                                                }else{
                                                    $show_leave_type = intval($list_value["key"]);
                                                    $td_leav_primary_type_str = $list_value["value"];
                                                }
                            				}
                            			}
                            		}
                            
                            		$system_key = array_search("system_leave", array_column($list, 'dev_key'));
                            		$system_leave = $list[$system_key]['key'];
                            
                            		if (($leave_of_type != '') && ($leave_of_type != $show_leave_type)) {
                            			continue;
                            		}
                            		if ($system_leave == $show_leave_type) {
                            			//continue;
                            		}
                            
                            		/* EDIT FUNCTIONALITY COMMENTED OUT - as per requirement
                            		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                            			$temp_put_link = $put_link . $id . "?tab=2";
                            			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                            		}
                            		END EDIT COMMENTED OUT */
                            
                            		$appoveby = ($approve_rejected_by != '-') ? $approved_by->first_name . " " . $approved_by->last_name : "-";
                            		$updated_date = ($approve_rejected_by != '-') ? $updated_dt_time : "-";
                            
                             		$is_pattern_detected = (isset($value['leav_is_pattern_detected']) && $value['leav_is_pattern_detected'] == 1);
                             		$warning_str_t2 = '';
                             		if ($is_pattern_detected) {
                             			$warning_str_t2 = ' <i class="icon-warning22 text-danger" data-popup="tooltip" title="User applied Sick Leave before the holiday/weekend and Paid Leave after it."></i>';
                             		}
                             		$modal = "<span title='View' data-popup='tooltip' data-toggle='modal' class='mymodal'
                            				data-target='#myModal'
                             				data-warning='" . ($is_pattern_detected ? '1' : '0') . "'
                            				data-id='" . $id . "'
                            				data-leavetype='" . strval($td_leav_primary_type_str) . "'
                            				data-user='" . strval($value["leav_apply_by_first_name"]) . " " . strval($value["leav_apply_by_last_name"]) . "'
                            				data-leaveday='" . $td_type_str . "'
                            				data-appliedby='" . $applied_by_str . "'
                            				data-applydate='" . $apply_date_time_str . "'
                            				data-ip='" . $ip_address_str . "'
                            				data-start='" . date('j M, Y', strtotime($td4_str)) . "'
                            				data-end='" . date('j M, Y', strtotime($td5_str)) . "'
                            				data-status='" . $td6_str . "'
                            				data-leave_status='" . $pending . "'
                            				data-noofdays='" . $value["leav_no_of_days"] . "'
                            				data-approveby='" . $appoveby . "'
                            				data-updatedon='" . $updated_date . "'
                            				data-reason='" . str_replace("'","`",$temp_td8_str) . "'
                            				data-present='" . $td12_str . "'
                             				data-certificate='" . (isset($value['leave_certificate']) ? $value['leave_certificate'] : '') . "'
                            				data-leaveprtype='" . $td_leav_primary_type_data . "'
                            				><i class='icon-eye theme-color font-lg'></i></span>";
                            
                            		echo '<tr data-id="' . $id . '" data-admin="'.$isAdmin.'" data-date="' . $td4_data->format("Y-m-d") . '">';
                            		echo "<td>" . ucfirst(strval($value["leav_apply_by_first_name"])) . " " . ucfirst(strval($value["leav_apply_by_last_name"])) . $warning_str_t2 . "</span></td>";
                            		echo "<td>" . $td_leav_primary_type_str . "</td>";
                            		echo "<td>" . $td_type_str . "</td>";
                            		echo "<td class=''>" . $value["leav_no_of_days"] . "</td>";
                            		echo "<td data-order='" . $td7_data->getTimestamp() . "'>" . date('j M, Y', strtotime($td7_str)) . "</td>";
                            		echo "<td data-order='" . $td4_data->getTimestamp() . "'>" . date('j M, Y', strtotime($td4_str)) . "</td>";
                            		echo "<td  data-order='" . $td5_data->getTimestamp() . "'>" . date('j M, Y', strtotime($td5_str)) . "</td>";
                            		echo "<td class='text-center'>" . $td6_str . "</td>";
                            
                            		//echo "<td><span data-popup='tooltip' title=' " . $temp_td8_str . " '>" . $td8_str . $sub_td8_str . "</span></td>";
                            
                            		echo "<td>" . $approve_rejected_by . "</td>";
                             		$download_cert = '';
                             		if (isset($value['leave_certificate']) && !empty($value['leave_certificate'])) {
                             			$download_cert = "<li><a title='Download Medical Certificate' data-popup='tooltip' target='_blank' href='" . base_url('leave/leave_application/download_certificate/') . $id . "'><i class='icon-download4 theme-color font-lg'></i></a></li>";
                             		}
                             		echo "<td ><ul class='icons-list'>" . $download_cert . " " . $modal . " " . $approve_str . " " . $reject_str . " " . $delete_str."</ul></td>";
                            		echo '</tr>';
                            	}
                            }?>
                    </tbody>
                    <!-- <tfoot>
                        <tr>
                            <td colspan="3"></td>
                            <td><strong>Total Leave Days: <?php echo $total_leave_days; ?></strong></td>
                            <td colspan="6"></td>
                        </tr>
                    </tfoot> -->
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_id2 = null;
    var delete_user_row = null;
    var delete_user_row1 = null;
    var delete_user_row2 = null;
    var delete_user_id3 = null;
    var delete_user_row3 = null;
    var delete_table_select = null;
    var user_unblock_btn = '<a href="javascript:;" class="color_green user_unblock"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>';
    var user_block_btn = '<a href="javascript:;" class="color_red user_block"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
    var user_intive_btn = '<a href="javascript:;" class="color_green user_inactive"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>'
    var user_active_btn = '<a href="javascript:;" class="color_red user_active"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
    var adminflag = null;
    
    var approve_leave_url = '<?php echo $cnt["url"] . "approve_reject_leave?status=" . $approve_leave_key; ?>';
    var reject_leave_url = '<?php echo $cnt["url"] . "approve_reject_leave?status=" . $reject_leave_key; ?>';
    
    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
         keys: true,
         "order": [[7, "desc"]],
         'iDisplayLength': 10,
         columnDefs: [{orderable: false, targets: [6,8]},{visible : false, targets : [2,7]}],
     	});
		$('.dataTables_length select').select2({
			minimumResultsForSearch: Infinity,
			width: 'auto'
		});
        // updateTotalLeaveDays();

		var all_user_list1 = $('#all_user_list1').DataTable({
			keys: true,
			"order": [[4, "desc"]],
			'iDisplayLength': 10,
			columnDefs: [{orderable: false, targets: [7,8,9]},{visible : false, targets : [2]}],
		});
		$('.dataTables_length select').select2({
			minimumResultsForSearch: Infinity,
			width: 'auto'
		});
		
		$("#from_date").datetimepicker({
			format: 'DD-MM-YYYY',
			ignoreReadonly: true,
			//minDate:new Date(),
		});
		$("#to_date").datetimepicker({
			format: 'DD-MM-YYYY',
			ignoreReadonly: true,
			//minDate:new Date(),
		});
		
		$('#from_date').on("dp.change", function (e) {
			$('#to_date').data("DateTimePicker").minDate(e.date);
		});
		$('#to_date').on("dp.change", function (e) {
			$('#from_date').data("DateTimePicker").maxDate(e.date);
		});
        
        $(document).on("click", ".list_delete_btn", function (e) {
            e.preventDefault();
            var $this = $(this);
            var delete_user_id = $this.closest("tr").attr("data-id");
            var adminflag = $this.closest("tr").attr("data-admin");
            var delete_user_row = $this.closest("tr");

            if (typeof delete_user_id === "undefined" || delete_user_id === null || delete_user_id.length === 0) {
                return;
            }

            swal({
                title: "Leave Delete Confirmation",
                text: "Please enter the reason for deleting the leave:",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Confirm",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
                inputPlaceholder: "Enter reason..."
            }, function (inputValue) {
                if (inputValue === false) return false;
                var delete_reason = $.trim(inputValue);
                if (delete_reason === "") {
                    swal.showInputError("Reason is required.");
                    return false;
                }

                if (adminflag == 1) {
                    var url = "<?php echo $delete_link; ?>" + delete_user_id + "/" + adminflag;
                } else {
                    var url = "<?php echo $delete_link; ?>" + delete_user_id;
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    data: { delete_reason: delete_reason },
                    success: function (returnData) {
                        if (typeof returnData != "undefined") {
                            if (returnData.is_success) {
                                swal.close();
                                show_stack('success', returnData.msg_string);
                                if (adminflag == 1) {
                                    window.location.reload();
                                }
                                if (typeof delete_user_row != "undefined" && delete_user_row != null) {
                                    if (typeof all_user_list !== "undefined") {
                                        all_user_list.row(delete_user_row).remove().draw(false);
                                    }
                                    if (typeof all_user_list1 !== "undefined") {
                                        all_user_list1.row(delete_user_row).remove().draw(false);
                                    }
                                }
                            } else {
                                swal.showInputError(returnData.msg_string);
                            }
                        } else {
                            swal.showInputError('Server encountered an error.');
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        swal.showInputError(xhr.statusText || 'Error processing request.');
                    }
                });
            });
        });

        $(document).on("click", ".list_delete_btn1", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            let adminid = $this.closest("tr").attr("data-admin");
            // Clear reason textarea and error on each open
            $("#delete_reason").val('');
            $("#delete_reason_error").hide();
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row1 = $this.closest("tr");
                delete_table_select = $this.closest("table");
                adminflag = adminid;
            } else {
                delete_user_id = null;
                delete_user_row1 = null;
                delete_table_select = null;
            }
        });
    
        $(document).on('click','.reject_leave', function() {
        	$this = $(this);
            var data = $this.closest("tr").attr("data-id");
            var data_date = $this.closest("tr").attr("data-date");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row2 = $this.closest("tr");
                delete_table_select = $this.closest("table");
    
                swal({
               title: "Are you sure you want to reject leave application?",
               type: "warning",
               showCancelButton: true,
               confirmButtonColor: "#28a745",
               confirmButtonText: "Yes",
               cancelButtonText: "No",
               closeOnConfirm: false
           },
           function(isConfirm){
           	if(isConfirm){
                window.location.href = reject_leave_url+'&id='+delete_user_id+'&date='+data_date;
            }
           });
    
    
            } else {
            	show_stack('error',"Something went wrong");
                delete_user_id = null;
                delete_user_row2 = null;
                delete_table_select = null;
            }
     	});
    
		$(document).on('click', '.mymodal', function(){
			var status = $(this).attr("data-status");
			$("#modal_status").empty();
		
			$("#myModal .present-date").hide();
			if($(this).attr("data-leaveprtype") == 5){
				$("#myModal .present-date").show();
			}
			$("#modal_user").text($(this).attr("data-user"));
			$("#modal_from").text($(this).attr("data-name"));
			$("#modal_type").text($(this).attr("data-leavetype"));
			$("#modal_day").text($(this).attr("data-leaveday"));
			$("#modal_applied_by").text($(this).attr("data-appliedby") || '-');
			$("#modal_apply_date").text($(this).attr("data-applydate") || '-');
			$("#modal_ip_address").text($(this).attr("data-ip") || '-');
			$("#modal_present").text($(this).attr("data-present"));
			$("#modal_start").text($(this).attr("data-start"));
			$("#modal_end").text($(this).attr("data-end"));
			$("#modal_noofdays").text($(this).attr("data-noofdays"));
			$("#modal_approveby").text($(this).attr("data-approveby"));
			$("#modal_updateddt").text($(this).attr("data-updatedon"));
			$("#modal_status").append(status);
			$("#modal_reason").text($(this).attr("data-reason").replace("`","'"));
            if($(this).attr("data-warning") == '1'){
                $("#modal_warning_div").show();
            } else {
                $("#modal_warning_div").hide();
            }

            $("#myModal .medical-cert-div").hide();
            var cert = $(this).attr("data-certificate");
            var leav_id = $(this).attr("data-id");
            if (cert && cert != "") {
                $("#myModal .medical-cert-div").show();
                $("#modal_cert_link").attr("href", "<?= base_url('leave/leave_application/download_certificate/'); ?>" + leav_id);
            }
		});
    
		$(document).on('click','.approve_leave', function() {
				$this = $(this);
				var data = $this.closest("tr").attr("data-id");
				var data_date = $this.closest("tr").attr("data-date");
				if (typeof data != "undefined" && data != null && data.length > 0)
				{
					delete_user_id3 = data;
					delete_user_row3 = $this.closest("tr");
					delete_table_select = $this.closest("table");
		
					swal({
				title: "Are you sure you want to approve leave application?",
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: "#28a745",
				confirmButtonText: "Yes",
				cancelButtonText: "No",
				closeOnConfirm: false
			},
			function(isConfirm){
				if(isConfirm){
					window.location.href = approve_leave_url+'&id='+delete_user_id3+'&date='+data_date;
				}
			});
				} else {
					show_stack('error',"Something went wrong");
					delete_user_id3 = null;
					delete_user_row3 = null;
					delete_table_select = null;
				}
		}); 
        $('.icon-info22').click(function(){
            $('#leaveDeductionModal').modal('show');
        });
    });
    // function updateTotalLeaveDays() {
    //     var total = 0;

    //     // Use DataTable API to get filtered data
    //     table.rows({ filter: 'applied' }).every(function() {
    //         var rowData = this.data();
    //         var leaveDays = parseFloat(rowData[3]) || 0; // 3 is the index for the # Days column
    //         total += leaveDays;
    //     });

    //     // Update the footer with the total leave days
    //     $('#total-leave-days').text(total);
    // }
</script>