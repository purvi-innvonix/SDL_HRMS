<?php
// Created By: Chetan Kukadiya
// Date: 24-04-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$is_admin = $this->auth->is_admin();

$profile_link = NULL;
$all_user_list = get_user_active_short_list();
$display_user_list = $all_user_list;
$department_list = get_department_list();
$all_user_detail = $this->auth->get_all_user_detail($user_status_get, $user_suspend_get);

$req_view_month = $output_data['req_view_month'];
$user_account = $output_data['user_account'];
$department = $output_data['department'];
$less_avg_hour = $output_data['less_avg_hour'];
$approved = $output_data['approved'];
$request_status = isset($output_data['request_status']) ? $output_data['request_status'] : NULL;
$monthly_hours_req = $output_data['monthly_hours_req'];
$tab = $output_data['tab'];
$add_user_hours = FALSE;
if ($tab === '2') {
    $tab1_active = '';
    $tab2_active = 'active';
} else {
    $tab1_active = 'active';
    $tab2_active = '';
}


if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];


    //Used for approving time track
    $cnt1 = $cnt_settings["cnt1"];
    $cnt_child1 = $cnt_settings["cnt_child1"];
    $cnt_key1 = $cnt_settings["cnt_key1"];
    $child2 = $cnt_settings["child2"];
    $child3 = $cnt_settings["child3"];
    $child_update1 = $cnt_settings["child_update1"];


    if ($this->auth->is_privileged($child3["privilege_key"], $child3["privilege_require"])) {
        $add_user_hours = TRUE;
    }
    $is_cnt_settings = TRUE;

    $accept_user_hours_link = $cnt1["url"] . "accept_user_hours_request/";
    $edit_fetch_user_hours_link = $cnt1["url"] . "get_user_hours_data/";
    $edit_user_hours_link = $cnt1["url"] . "edit_user_hours/";
    $delete_user_hours_link = $cnt1["url"] . "delete_user_hours_request/";
    $add_min_hours_link = $cnt1["url"] . "add_min_hours/";

}
?>
<style type="text/css">
    .alert-important .filed_error{
        color: white;
    }
    .alert-important .filed_error:before{
        display: none;
    }
    .new_drop .choice{
        top: 0px !important;
    }
    .rejected-entry {
        /* background-color: #d9edf7 !important; Light blue */
        /* color: #31708f !important; */
    }
    .rejected-entry a {
        /* color: #31708f !important; */
    }
    .accept-info-panel {
        position: absolute;
        z-index: 1065;
        width: 600px !important;
        max-width: calc(100vw - 24px);
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .18);
        border-radius: 4px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, .2);
        display: none;
    }
    .accept-info-panel .accept-info-title {
        padding: 8px 12px;
        font-weight: 700;
        font-size: 12px;
        border-bottom: 1px solid #ebebeb;
        text-transform: uppercase;
    }
    .accept-info-panel .accept-info-body {
        padding: 10px 12px;
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: hidden;
        word-wrap: break-word;
        font-size: 12px;
    }
    .accept-info-panel .table {
        margin-bottom: 8px;
        table-layout: fixed;
    }
    .accept-info-panel .table th,
    .accept-info-panel .table td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding: 4px 6px;
        font-size: 11px;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h4><span class="text-semibold">
           <?php echo (($is_cnt_settings) ? ucwords($child2["full_title"]) : NULL); ?></h4>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        
        <?php if ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add"))) {?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                 <?php if ($is_admin || $add_user_hours) { ?>     
                <label class="btn theme-bg-color btn-labeled open_add_min_hours_modal" data-toggle='modal' data-target='#add_min_hours_modal'><b><i class="icon-plus3"></i></b>Add User Hours</label>
            <?php } ?>
                <!-- <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#timesheet_export'><b><i class="icon-plus3"></i></b> Timesheet Export</a> -->
                <!-- <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#bulk_timesheet_modal'><b><i class="icon-plus3"></i></b> Bulk Insert Timesheet</a>
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#forgot_card_modal'><b><i class="icon-plus3"></i></b> Forgot Card</a>
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#misspunch_modal'><b><i class="icon-plus3"></i></b> Mispunch</a> -->
            </div>
        </div>
        <?php }?>
    </div>
</div>


<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>


<?php
$attd_data1 = array();
$attd_data2 = array();

$is_admin = $this->auth->is_admin();
$current_uacc_id = $current_user['uacc_id'];
$user_list = $output_data['users'];


$list = $list3 = array();

if(isset($output_data,$output_data['get_approve_time_track_list']) && !empty($output_data['get_approve_time_track_list'])){
    $list3 = $output_data['get_approve_time_track_list'];
}
if (isset($list3) && !empty($list3)) {
    // Determine the target array once based on the requested tab
    if ($tab == 2) {
        $target_attd = &$attd_data2;
    } else {
        $target_attd = &$attd_data1;
    }

   
    foreach ($list3 as $value) {
   
        $uacc_id = $value['uacc_id'];
        $date = $value['date'];
        $in_time = $value['first_in_time'];
        $out_time = $value['last_out_time'];
        $total_time = $value['total_time'];

        $is_entry_edited = isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0;
        $is_deleted = isset($value['is_deleted']) ? $value['is_deleted'] : 0;
 
        $existing_uacc_index = array_search($uacc_id, array_column($target_attd, 'uacc_id'));

        if ($existing_uacc_index !== false) {
            // uacc_id found
            $date_array = $target_attd[$existing_uacc_index]['date'];
            if(in_array($date, array_column($date_array, 'date'))) {
                $existing_date_index = array_search($date, array_column($date_array, 'date'));
                if($existing_date_index !== false) {
                    $target_attd[$existing_uacc_index]['date'][$existing_date_index]['in_out'][] = [
                        'date' => $date,
                        'in_time' => $in_time,
                        'out_time' => $out_time,
                        'total_time' => $total_time
                    ];
                    $existing_total_time = $target_attd[$existing_uacc_index]['date'][$existing_date_index]['in_out_total'];
                    if($existing_total_time != null) {
                        // sum of total_in_out time
                        $in_out_total = sum_of_multiple_time([$existing_total_time, $value['total_time']]);
                        $target_attd[$existing_uacc_index]['date'][$existing_date_index]['in_out_total'] = $in_out_total;                    
                    }
                }
               
            } else {
                $target_attd[$existing_uacc_index]['date'][] = [
                    'date' => $date,
                    'status' => $value['status'],
                    'type' => $value['type'],
                    'approved_by_name' => $value['approved_by_name'],
                    'approved_date' => $value['approved_date'],
                    'added_by' => $value['added_by_name'],
                    'in_out_total' => $total_time,
                    'is_entry_edited' => $value['is_entry_edited'],
                    'is_deleted' => $value['is_deleted'],
                    'rejected_by_name' => $value['rejected_by_name'],
                    'rejected_date' => $value['rejected_date'],
                    'is_entry_edited_reason' => $value['is_entry_edited_reason'],
                    'in_out' => [[
                        'date' => $date,
                        'in_time' => $in_time,
                        'out_time' => $out_time,
                        'total_time' => $total_time
                    ]]
                ];
            }

            
        } 
        else {
            // uacc_id not found at all, push new user
            $target_attd[] = [
                'uacc_id' => $uacc_id,
                'user_name' => $value['user_name'],
                'date' => [[
                    'date' => $date,
                    'status' => $value['status'],
                    'type' => $value['type'],
                    'approved_by_name' => $value['approved_by_name'],
                    'approved_date' => $value['approved_date'],
                    'added_by' => $value['added_by_name'],
                    'in_out_total' => $total_time,
                    'is_entry_edited' => $value['is_entry_edited'],
                    'is_deleted' => $value['is_deleted'],
                    'rejected_by_name' => $value['rejected_by_name'],
                    'rejected_date' => $value['rejected_date'],
                    'is_entry_edited_reason' => $value['is_entry_edited_reason'],
                    'in_out' => [[
                        'date' => $date,
                        'in_time' => $in_time,
                        'out_time' => $out_time,
                        'total_time' => $total_time
                    ]]
                ]]
            ];
        }
    }
    
    $is_success = true;
}

?>
<div class="row">
    <div class="clearfix"></div>
    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
            <li class="<?php echo $tab1_active; ?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-alarm-check position-left"></i>New Time Entries</a></li>
            <li class="<?php echo $tab2_active; ?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-alarm-check position-left"></i>Existing Time Entries</a></li>

        </ul>
        <div class="tab-content">      
            <div class="tab-pane <?php echo $tab1_active; ?>" id="colored-justified-tab1">
                <div class="panel-heading padding-tb-0">
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form1" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        
                                        <input type="hidden" name="view" value="monthly">
                                        <?php if($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update"))){?>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                                <label class="control-label" for="user_account">User Account:</label>
                                                <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                                <option value='' selected='selected'>All</option>
                                                    <?php
                                                            if (isset($all_user_detail) && !empty($all_user_detail)) {
                                                                foreach ($all_user_detail as $key => $value) { 
                                                                    $user = $value["user_accounts"];
                                                                    echo "<option " 
                                                                        . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected' " : "") 
                                                                        . "value='" . $user['uacc_id'] . "'>" 
                                                                        . ucwords($user['first_name'] . ' ' . $user['last_name']) 
                                                                        . "</option>";
                                                                }
                                                            }
                                                    ?>

                                                    <!-- <?php 
                                                    if (isset($user_list) && !empty($user_list)) {
                                                        foreach ($user_list as $user) {
                                                            echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                                        }
                                                    }?> -->
                                                </select>
                                            </div>
                                          <?php }?>
                                            
                                        
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update"))) {
                                            ?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="department">Department:</label>
                                            <select class="select2_group select form-control has-required" name="department" id="department" data-placeholder="All">
                                                <option value='' selected='selected'>All</option>
                                                <?php
                                            if (isset($department_list) && !empty($department_list)) {
                                                foreach ($department_list as $dept) {
                                                    echo "<option " . ((isset($department) && intval($department) == intval($dept['dept_id'])) ? "selected='selected'" : "") . "value='" . $dept['dept_id'] . "'>" . ucwords($dept['dept_name']) . "</option>";
                                                }
                                            }?>
                                            </select>
                                        </div>   
                                        <?php }?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month1">Month:</label>
                                            <input type="text" class="form-control has-required" id="req_view_month1" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="approved1">Approved:</label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                              <input type="checkbox" name="approved" id="approved1" value="1" <?php echo ((isset($approved) && $approved == 1) ? 'checked' : ''); ?>>
                                              <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" >
                                            <label class="control-label" for="monthly_hours_req1">Show Monthly Request: </label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                                <input type="checkbox" name="monthly_hours_req" id="monthly_hours_req1"                           
                                                value="1" <?php echo ((isset($monthly_hours_req) && $monthly_hours_req == 1) ? 'checked' : ''); ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add"))) { ?>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 form-group" style="text-align:right;">
                                            <label class="control-label" style="display:block;">&nbsp;</label>
                                            <span style="display:flex; justify-content:flex-end; align-items:center; gap:6px; white-space:nowrap;">
                                                <span id="bulk_count_tab1" style="font-weight:bold; color:#555; margin-right:4px;"></span>
                                                <?php if ($approved != 1 && ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")))) { ?>
                                                    <button type="button" class="btn btn-xs btn-success bulk-approve-btn" data-tab="1"><i class="icon-user-check"></i> Bulk Approve</button>
                                                <?php } ?>
                                                <?php if ($approved != 2 && $approved != 1 && ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))) { ?>
                                                    <button type="button" class="btn btn-xs btn-danger bulk-delete-btn" data-tab="1"><i class="icon-bin"></i> Bulk Reject</button>
                                                <?php } ?>
                                            </span>
                                        </div>
                                        <?php } ?>
                                        <input type="hidden" name="tab" value="3">  
                                        <!-- <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="submit" class="btn btn-primary" >View</button>
                                        </div> -->

                                       
                                        <!-- <span 
                                            data-popup="popover"
                                            data-html="true"
                                            data-trigger="hover"
                                            data-placement="bottom"
                                            title="<b>Edit Entry From Daily Tab</b>"
                                            data-content="This entry has been edited via the daily entry module."
                                            class="icon-info22 cursor-pointer ml-2"
                                            style="font-size: 16px;color: rgb(95, 158, 160); padding-top:30px;"
                                        >
                                            <i class="fa fa-info-circle"></i>
                                        </span> -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
                <div class="in-out-times">
                <div class="x_content">
                    <div class="accordion title" role="tablist" aria-multiselectable="true">
                        <div class="panel">
                            <div class="panel-title border" style="overflow:visible; display:flex; align-items:center;">
                                <span class="icon" style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"> &nbsp;</span>
                                <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;" onclick="event.stopPropagation();">
                                    <input type="checkbox" id="select_all_tab1" title="Select All Pending" onclick="event.stopPropagation();">
                                </span>
                                <span style="width: 15%; flex-shrink:0;">Employee Name</span>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 10%; flex-shrink:0;">Date</span>
                                <?php }?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 9%; flex-shrink:0;">First In</span>
                                <?php } ?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 9%; flex-shrink:0;">Last Out</span>
                                <?php } ?>
                                <span style="width: 12%; flex-shrink:0;">Added By</span>
                                <span style="width: 12%; flex-shrink:0;">Approved By</span>
                                <span style="width: 10%; flex-shrink:0;">Approved Date</span>
                                <span style="width: 7%; flex-shrink:0;">Avg Hours</span>
                                <!-- <span style="flex:1;"></span> -->
                                <span style="width: 10%; flex-shrink:0;"></span>

                            </div>
                        </div>
                    </div>

                    <?php
                    $no = 0;
                    if (isset($attd_data1) && !empty($attd_data1)) {
                        foreach ($attd_data1 as $attd) {
                            $in_out_avg = array();
                            if (isset($attd['date']) && !empty($attd['date'])) {
                                foreach ($attd['date'] as $date) {
                                  
                                    $edit_str = $delete_str = $view_str = NULL;
                                    $uacc_id = $attd['uacc_id'];
                                    $user_name = $attd['user_name'];
                                    $adate = date('d-m-Y', strtotime($date['date']));

                                    $added_by = $date['added_by'];
                                    $approved_by = $date['approved_by_name'];
                                    if(isset($date['approved_date']) && !empty($date['approved_date'])) {
                                        $approved_date = date('d-m-Y', strtotime($date['approved_date']));
                                    }else{
                                        $approved_date = $date['approved_date'];
                                    }
                                  
                                    $status = $date['status'];
                                    $is_entry_edited = isset($date['is_entry_edited']) ? $date['is_entry_edited'] : 0;
                                    $is_deleted = isset($date['is_deleted']) ? $date['is_deleted'] : 0;
                                    $in_out_total = date("H:i:s", strtotime($date['in_out_total']));
                                    // if ($type == 1) {
                                    //     continue;
                                    // }

                                    if (isset($date['in_out']) && !empty($date['in_out'])) {
                                        $in_out_count = count($date['in_out']) - 1;
                                        $in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
                                        $out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
                                        if ($in_out_count > 0) {
                                            $out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
                                        }
                                    }
                                    ?>
                            <div class="accordion" id="accordion_tab1_<?=$no?>" role="tablist" aria-multiselectable="true">
                                <div class="panel">
                                    <div class="panel-title" style="overflow:visible; display:flex; align-items:center; flex-wrap:nowrap; <?php if($is_entry_edited == 1) { echo 'background-color: rgb(95, 158, 160); color: white;'; } ?>">
                                        <?php if ($monthly_hours_req == 0){ ?>
                                        <span class="icon" style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"><a class="panel-heading collapsed theme-color"
                                            style="padding: 0; line-height: 1; <?php if($is_entry_edited == 1) { echo 'background-color: transparent; color: white;'; } ?>"
                                            role="tab"
                                            id="heading_tab1_<?=$no?>"
                                            data-toggle="collapse"
                                            data-parent="#accordion_tab1_<?=$no?>"
                                            href="#collapse_tab1_<?=$no?>"
                                            aria-expanded="false"
                                            aria-controls="collapse_tab1_<?=$no?>">
                                            <i class="icon-arrow-right22"></i>
                                        </a></span>
                                        <?php }else{?>
                                            <span class="icon" style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"></span>
                                        <?php }?>
                                        
                                        <?php if (($status == 0 || $status == 2) && ($is_admin || ($current_uacc_id != $uacc_id && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))))) { ?>
                                        <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;" onclick="event.stopPropagation();">
                                            <input type="checkbox" class="bulk-row-check tab1-check" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-is_entry_edited="<?=$is_entry_edited?>" onclick="event.stopPropagation();" <?php if($is_entry_edited == 1) { echo 'style="accent-color: white;"'; } ?>>
                                        </span>
                                        <?php } else { ?>
                                        <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"></span>
                                        <?php } ?>

                                        <span style="width: 15%; flex-shrink:0;"><?= ucwords($user_name ?? '') ?></span>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 10%; flex-shrink:0;"><?= $adate ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 9%; flex-shrink:0;"><?= $in_time ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 9%; flex-shrink:0;"><?= $out_time ?? '' ?></span>
                                        <?php }?>
                                        <span style="width: 12%; flex-shrink:0;"><?= $added_by ?? '' ?></span>
                                        <span style="width: 12%; flex-shrink:0;"><?= $approved_by ?? '' ?></span>
                                        <span style="width: 10%; flex-shrink:0;"><?= $approved_date ?? '' ?></span>
                                        <span style="width: 7%; flex-shrink:0;"><?= $in_out_total ?? '' ?></span>
                                        <!-- <span style="flex:1; text-align:right; white-space:nowrap; padding-right:4px;"> -->
                                        <span style="width: 10%; flex-shrink:0;">

                                         <?php if ($status == 0 || $status == 2) {
                                            
                                            if ($is_admin || ($current_uacc_id != $uacc_id) && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")))) {
                                                ?>
                                                <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-user-hours" <?php if($is_entry_edited == 1) { echo 'style="color: white !important;"'; } ?> title="Accept time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-is_entry_edited="<?=$is_entry_edited?>" data-toggle='modal' data-target='#accept_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <span
                                                    
                                                    data-html="true"
                                                    data-placement="bottom"
                                                    
                                                    class="icon-info22 cursor-pointer ml-2 accept-info-tooltip" data-reason="<?=htmlspecialchars($date['is_entry_edited_reason'] ?? '', ENT_QUOTES, 'UTF-8')?>"
                                                    data-date="<?=$adate?>"
                                                    data-user_name="<?=htmlspecialchars(ucwords($user_name ?? ''), ENT_QUOTES, 'UTF-8')?>"
                                                    data-uacc_id="<?=$uacc_id?>"
                                                    data-is_entry_edited="<?=$is_entry_edited?>" data-is_deleted="<?=$is_deleted?>"
                                                    style="font-size: 16px; color: rgb(95, 158, 160); <?php if($is_entry_edited == 1) { echo 'color: white !important;'; } ?>"
                                                ></span>
                                                <?php if ($monthly_hours_req == 0){
                                                    if($is_entry_edited == 0) { ?>
                                                        <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                    <?php }
                                                }?>
                                            <?php } // end can_update block
                                            
                                            // Handle Delete on can_add
                                            if ($is_admin || ($current_uacc_id != $uacc_id) && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))) {
                                                if (isset($is_deleted) && $is_deleted == 0) { ?>
                                                <a href="javascript:;"><i class="icon-bin text-danger font-lg delete_user_hours_modal" title="Reject time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#delete_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                            <?php } }
                                         }
                                         ?>
                                                
                                            <?php if($is_admin && $status == 1 && $monthly_hours_req == 0) {?>
                                                <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" <?php if($is_entry_edited == 1) { echo 'style="color: white !important;"'; } ?> title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php }?>
                                        </span>
                                    </div>

                                    <div id="collapse_tab1_<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_tab1_<?=$no?>">
                                        <div class="panel-body">
                                            <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                                <table class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th>In Time</th>
                                                            <th>Out Time</th>
                                                            <th>Total Hours</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (isset($date['in_out']) && !empty($date['in_out'])) {?>
                                                       <?php foreach ($date['in_out'] as $time) {?>
                                                        <tr>
                                                            <td><?= $time['in_time'] ?? '' ?></td>
                                                            <td><?= $time['out_time'] ?? '' ?></td>
                                                            <td><?= $time['total_time'] ?? '' ?></td>
                                                        </tr>
                                                        <?php }?>
                                                        <tr>
                                                            <th></th>
                                                            <th>Total Hours</th>
                                                            <th><?=$in_out_total?></th>
                                                        </tr>
                                                        <?php }?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <?php $no++;
                            }
                                }
                            }
                        } else {
                            ?>
                        <div class="accordion title" role="tablist" aria-multiselectable="true">
                            <div class="panel">
                                <div class="panel-title">
                                    <span class="text-center col-xs-12">No data found.</span>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="tab-pane <?php echo $tab2_active; ?>" id="colored-justified-tab2">
                <div class="panel-heading padding-tb-0">
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form2" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        
                                        <input type="hidden" name="view" value="monthly">
                                        <?php if($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update"))){?>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                                <label class="control-label" for="user_account">User Account:</label>
                                                <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                                <option value='' selected='selected'>All</option>
                                                    <?php
                                                            if (isset($all_user_detail) && !empty($all_user_detail)) {
                                                                foreach ($all_user_detail as $key => $value) { 
                                                                    $user = $value["user_accounts"];
                                                                    echo "<option " 
                                                                        . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected' " : "") 
                                                                        . "value='" . $user['uacc_id'] . "'>" 
                                                                        . ucwords($user['first_name'] . ' ' . $user['last_name']) 
                                                                        . "</option>";
                                                                }
                                                            }
                                                    ?>

                                                    <!-- <?php 
                                                    if (isset($user_list) && !empty($user_list)) {
                                                        foreach ($user_list as $user) {
                                                            echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                                        }
                                                    }?> -->
                                                </select>
                                            </div>
                                          <?php }?>
                                            
                                        
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update"))) {
                                            ?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="department">Department:</label>
                                            <select class="select2_group select form-control has-required" name="department" id="department" data-placeholder="All">
                                                <option value='' selected='selected'>All</option>
                                                <?php
                                            if (isset($department_list) && !empty($department_list)) {
                                                foreach ($department_list as $dept) {
                                                    echo "<option " . ((isset($department) && intval($department) == intval($dept['dept_id'])) ? "selected='selected'" : "") . "value='" . $dept['dept_id'] . "'>" . ucwords($dept['dept_name']) . "</option>";
                                                }
                                            }?>
                                            </select>
                                        </div>   
                                        <?php }?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month2">Month:</label>
                                            <input type="text" class="form-control has-required" id="req_view_month2" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="request_status2">Status:</label>
                                            <select class="select2_group select form-control" name="request_status" id="request_status2">
                                                <option value="0" <?= ($request_status === '0') ? 'selected="selected"' : '' ?>>Pending</option>
                                                <option value="1" <?= ($request_status == '1') ? 'selected="selected"' : '' ?>>Approved</option>
                                                <option value="2" <?= ($request_status == '2') ? 'selected="selected"' : '' ?>>Rejected</option>
                                            </select>
                                        </div>
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add"))) { ?>
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 form-group" style="text-align:right;">
                                            <label class="control-label" style="display:block;">&nbsp;</label>
                                            <span style="display:flex; justify-content:flex-end; align-items:center; gap:6px; white-space:nowrap;">
                                                <span id="bulk_count_tab2" style="font-weight:bold; color:#555; margin-right:4px;"></span>
                                                <?php if ($request_status != 1 && ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")))) { ?>
                                                    <button type="button" class="btn btn-xs btn-success bulk-approve-btn" data-tab="2"><i class="icon-user-check"></i> Bulk Approve</button>
                                                <?php } ?>
                                                <?php if ($request_status != 2 && $request_status != 1 && ($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))) { ?>
                                                    <button type="button" class="btn btn-xs btn-danger bulk-delete-btn" data-tab="2"><i class="icon-bin"></i> Bulk Reject</button>
                                                <?php } ?>
                                            </span>
                                        </div>
                                        <?php } ?>
                                        <!-- <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12" >
                                            <label class="control-label" for="monthly_hours_req">Show Monthly Request: </label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                                <input type="checkbox" name="monthly_hours_req" id="monthly_hours_req"                           
                                                value="1" <?php echo ((isset($monthly_hours_req) && $monthly_hours_req == 1) ? 'checked' : ''); ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </div> -->
                                        <input type="hidden" name="tab" value="3">  
                                        <!-- <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="submit" class="btn btn-primary" >View</button>
                                        </div> -->

                                       
                                        <!-- <span 
                                            data-popup="popover"
                                            data-html="true"
                                            data-trigger="hover"
                                            data-placement="bottom"
                                            title="<b>Edit Entry From Daily Tab</b>"
                                            data-content="This entry has been edited via the daily entry module."
                                            class="icon-info22 cursor-pointer ml-2"
                                            style="font-size: 16px;color: rgb(95, 158, 160); padding-top:30px;"
                                        >
                                            <i class="fa fa-info-circle"></i>
                                        </span> -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
                <div class="in-out-times">
                <div class="x_content">
                    <div class="accordion title" role="tablist" aria-multiselectable="true">
                        <div class="panel">
                            <div class="panel-title border" style="overflow:visible; display:flex; align-items:center;">
                                <span class="icon" style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"> &nbsp;</span>
                                <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;" onclick="event.stopPropagation();">
                                    <input type="checkbox" id="select_all_tab2" title="Select All Pending" onclick="event.stopPropagation();">
                                </span>
                                <span style="width: 16%; flex-shrink:0;">Employee Name</span>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 10%; flex-shrink:0;">Date</span>
                                <?php }?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 8%; flex-shrink:0;">First In</span>
                                <?php } ?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span style="width: 8%; flex-shrink:0;">Last Out</span>
                                <?php } ?>
                                <span style="width: 11%; flex-shrink:0;">Added By</span>
                                <span style="width: 11%; flex-shrink:0;">Approved By / Rejected By</span>
                                <span style="width: 10%; flex-shrink:0;">Approved Date / Rejected Date</span>
                                <span style="width: 8%; flex-shrink:0;">Status</span>
                                <span style="width: 7%; flex-shrink:0;">Avg Hours</span>
                                <span style="width: 4%; flex-shrink:0;"></span>
                            </div>
                        </div>
                    </div>

                    <?php
                    $no = 0;
                    if (isset($attd_data2) && !empty($attd_data2)) {
                        foreach ($attd_data2 as $attd) {
                            $in_out_avg = array();
                            if (isset($attd['date']) && !empty($attd['date'])) {
                                foreach ($attd['date'] as $date) {
                                  
                                    $edit_str = $delete_str = $view_str = NULL;
                                    $uacc_id = $attd['uacc_id'];
                                    $user_name = $attd['user_name'];
                                    $adate = date('d-m-Y', strtotime($date['date']));

                                    $added_by = $date['added_by'];
                                    $approved_by = $date['approved_by_name'];
                                    if(isset($date['approved_date']) && !empty($date['approved_date'])) {
                                        $approved_date = date('d-m-Y', strtotime($date['approved_date']));
                                    }else{
                                        $approved_date = $date['approved_date'];
                                    }

                                    $is_deleted = isset($date['is_deleted']) ? $date['is_deleted'] : 0;
                                    if ($is_deleted == 1) {
                                        $approved_by = $date['rejected_by_name'];
                                        if(isset($date['rejected_date']) && !empty($date['rejected_date'])) {
                                            $approved_date = date('d-m-Y', strtotime($date['rejected_date']));
                                        }
                                    }
                                  
                                    $status = $date['status'];
                                    $is_entry_edited = isset($date['is_entry_edited']) ? $date['is_entry_edited'] : 0;
                                    $in_out_total = date("H:i:s", strtotime($date['in_out_total']));
                                    // if ($type == 1) {
                                    //     continue;
                                    // }

                                    if (isset($date['in_out']) && !empty($date['in_out'])) {
                                        $in_out_count = count($date['in_out']) - 1;
                                        $in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
                                        $out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
                                        if ($in_out_count > 0) {
                                            $out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
                                        }
                                    }
                                    ?>
                            <div class="accordion" id="accordion_tab2_<?=$no?>" role="tablist" aria-multiselectable="true">
                                <div class="panel">
                                    <div class="panel-title" style="overflow:visible; display:flex; align-items:center; flex-wrap:nowrap;">
                                        <?php if ($monthly_hours_req == 0){ ?>
                                        <span class="icon" style="width: 30px; display: flex; justify-content: center;"><a class="panel-heading collapsed theme-color"
                                            style="padding: 0; line-height: 1;"
                                            role="tab"
                                            id="heading_tab2_<?=$no?>"
                                            data-toggle="collapse"
                                            data-parent="#accordion_tab2_<?=$no?>"
                                            href="#collapse_tab2_<?=$no?>"
                                            aria-expanded="false"
                                            aria-controls="collapse_tab2_<?=$no?>">
                                            <i class="icon-arrow-right22"></i>
                                        </a></span>
                                        <?php }else{?>
                                        <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"></span>
                                        <?php } ?>
                                        
                                        <?php if (($status == 0 || $status == 2) && ($is_admin || ($current_uacc_id != $uacc_id && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))))) { ?>
                                        <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;" onclick="event.stopPropagation();">
                                            <input type="checkbox" class="bulk-row-check tab2-check" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-is_entry_edited="<?=$is_entry_edited?>" onclick="event.stopPropagation();">
                                        </span>
                                        <?php } else { ?>
                                        <span style="width: 30px; flex: 0 0 30px; display: flex; justify-content: center; align-items: center;"></span>
                                        <?php } ?>

                                        <span style="width: 16%; flex-shrink:0;"><?= ucwords($user_name ?? '') ?></span>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 10%; flex-shrink:0;"><?= $adate ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 8%; flex-shrink:0;"><?= $in_time ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span style="width: 8%; flex-shrink:0;"><?= $out_time ?? '' ?></span>
                                        <?php }?>
                                        <span style="width: 11%; flex-shrink:0;"><?= $added_by ?? '' ?></span>
                                        <span style="width: 11%; flex-shrink:0;"><?= $approved_by ?? '' ?></span>
                                        <span style="width: 10%; flex-shrink:0;"><?= $approved_date ?? '' ?></span>
                                        <span style="width: 8%; flex-shrink:0;">
                                            <?php if (isset($is_deleted) && $is_deleted == 1) { ?>
                                                <span class="label label-danger" style="background-color: #f44336; border-color: #f44336;">Rejected</span>
                                            <?php } else if ($status == 1) { ?>
                                                <span class="label label-success" style="background-color: #4caf50; border-color: #4caf50;">Approved</span>
                                            <?php } else { ?>
                                                <span class="label label-warning" style="background-color: #ff9800; border-color: #ff9800;">Pending</span>
                                            <?php } ?>
                                        </span>
                                        <span style="width: 7%; flex-shrink:0;"><?= $in_out_total ?? '' ?></span>
                                        <span style="width: 4%; flex-shrink:0; text-align:left; white-space:nowrap;">
                                         <?php if ($status == 0 || $status == 2) {
                                            
                                            if ($is_admin || ($current_uacc_id != $uacc_id) && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")))) {
                                                ?>
                                                <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-user-hours" title="Accept time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-is_entry_edited="<?=$is_entry_edited?>" data-toggle='modal' data-target='#accept_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <span
                                                    
                                                    data-html="true"
                                                    data-placement="bottom"
                                                    
                                                    class="icon-info22 cursor-pointer ml-2 accept-info-tooltip" data-reason="<?=htmlspecialchars($date['is_entry_edited_reason'] ?? '', ENT_QUOTES, 'UTF-8')?>"
                                                    data-date="<?=$adate?>"
                                                    data-user_name="<?=htmlspecialchars(ucwords($user_name ?? ''), ENT_QUOTES, 'UTF-8')?>"
                                                    data-uacc_id="<?=$uacc_id?>"
                                                    data-is_entry_edited="<?=$is_entry_edited?>" data-is_deleted="<?=$is_deleted?>"
                                                    style="font-size: 16px; color: rgb(95, 158, 160);"
                                                ></span>
                                                <?php if ($monthly_hours_req == 0){
                                                    if($is_entry_edited == 0) { ?>
                                                        <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                    <?php }
                                                }?>
                                            <?php } 
                                            
                                            if ($is_admin || ($current_uacc_id != $uacc_id) && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")))) {
                                                if (isset($is_deleted) && $is_deleted == 0) { ?>
                                                  <a href="javascript:;"><i class="icon-bin text-danger font-lg delete_user_hours_modal" title="Reject time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#delete_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php }
                                            }
                                         }
                                         ?>
                                                
                                            <?php if($is_admin && $status == 1 && $monthly_hours_req == 0) {?>
                                                <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php }?>
                                        </span>
                                    </div>

                                    <div id="collapse_tab2_<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_tab2_<?=$no?>">
                                        <div class="panel-body">
                                            <div class="col-lg-offset-4 col-md-offset-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                                <table class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th>In Time</th>
                                                            <th>Out Time</th>
                                                            <th>Total Hours</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (isset($date['in_out']) && !empty($date['in_out'])) {?>
                                                       <?php foreach ($date['in_out'] as $time) {?>
                                                        <tr>
                                                            <td><?= $time['in_time'] ?? '' ?></td>
                                                            <td><?= $time['out_time'] ?? '' ?></td>
                                                            <td><?= $time['total_time'] ?? '' ?></td>
                                                        </tr>
                                                        <?php }?>
                                                        <tr>
                                                            <th></th>
                                                            <th>Total Hours</th>
                                                            <th><?=$in_out_total?></th>
                                                        </tr>
                                                        <?php }?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <?php $no++;
                            }
                                }
                            }
                        } else {
                            ?>
                        <div class="accordion title" role="tablist" aria-multiselectable="true">
                            <div class="panel">
                                <div class="panel-title">
                                    <span class="text-center col-xs-12">No data found.</span>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" tabindex="-1" role="dialog" id="accept_user_hours_modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Accept time track request</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12 error_msg_log" style="display: none;">
                </div>
                <div class="default-message">
                    <p>Are you sure you want to accept time track request ?</p>
                </div>
                
                <div class="comparison-view" style="display: none;">
                    <p class="text-semibold font-size-lg" style="font-size: 14px;">Please compare the below-listed previous and requested entries before proceeding.
                        Do you want to approve this request?
                    </p>

                    <div class="row comparison-row" style="display: flex; gap: 8px; align-items: start;">
                        <div class="col-md-6" style="flex: 1; min-width: 0; padding:0px;">
                            <h6 class="text-bold " style="font-size: 13px;">Previous Entries</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-xs" id="old_mispunch_table" style="font-size: 11px;">
                                    <thead>
                                        <tr class="bg-danger-300">
                                            <th>In Time</th>
                                            <th>Out Time</th>
                                            <th>Total Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Old data will be loaded here -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="">
                                            <td colspan="2" class="text-bold text-center">Total Hours</td>
                                            <td class="old-total-hours text-bold">00:00:00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6" style="flex: 1; min-width: 0; padding:0px;">
                            <h6 class="text-bold " style="font-size: 13px;">Requested Entries</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-xs" id="new_mispunch_table" style="font-size: 11px;">
                                    <thead>
                                        <tr class="bg-success-300">
                                            <th>In Time</th>
                                            <th>Out Time</th>
                                            <th>Total Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- New data will be loaded here -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="text-bold">
                                            <td colspan="2" class="text-bold text-center">Total Hours</td>
                                            <td class="new-total-hours text-bold">00:00:00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <p class="text-semibold mt-15 reason-container" style="font-size: 13px; margin-bottom: 5px; display: none;">
                        <strong>Reason:</strong> <span class="edit-reason"></span>
                    </p>
                    <p class="text-semibold" style="font-size: 12px;margin-bottom: 0px;">
                        <strong>Note:</strong> Once approved, previous entries will be replaced with the requested entries.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Accept</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Confirm Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Average Hours Update</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <p style="font-size: 14px; margin-bottom: 12px;">
          Average working hours for this employee already exist for the selected month.
          You can choose to replace them with the new entry or keep the existing hours unchanged.
        </p>
        
        <div style="font-size: 13px; padding-left: 10px;">
          <p><strong>➤ Replace with New Hours:</strong> This will replace the previously recorded hours with the new entry.</p>
          <p><strong>➤ Keep Existing Hours:</strong> This will ignore the new entry and retain the existing hours without any change.</p>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="okayBtn">Yes, Replace with New Hours</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cancelBtn">No, Keep Existing Hours</button>
      </div>
    
    </div>
  </div>
</div>
<div class="modal fade" role="dialog" id="edit_user_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit Time Track</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $edit_user_hours_link; ?>" class="form-horizontal" id="user_hours_edit_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="edit_user_hours_msg_log" style="display: none;">
                    </div>

                    <input type="hidden" name="edit_uacc_id" class="uacc_id" id="edit_uacc_id">
                    <input type="hidden" name="edit_user_hours_date" class="dates" id="edit_user_hours_date">
                    <div class="col-md-12">
                        <div class="in-out-time">

                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">Display Total Time</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Save</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php
    $all_user_detail = $this->auth->get_all_user_detail($user_status_get, $user_suspend_get, true);
    
    $current_month= date("F Y");
    $last_month= date('F Y', strtotime('-1 month', strtotime($current_month)));

    $last_month_data= date('m', strtotime('-1 month', strtotime($current_month)));
    $last_year_data=date('Y', strtotime('-1 month', strtotime($current_month)));
    // $start_date_selected_month = date('Y-m-01', strtotime("$last_year_data-$last_month_data-01"));
	// $end_date_selected_month = date('Y-m-t', strtotime("$last_year_data-$last_month_data-01"));
    $get_salary_credit_data = get_salary_credited_data( $last_month_data, $last_year_data);
    // $working_days=get_working_days($current_month);
    $this->db->select('*');
    $this->db->from('preferences');
    $query = $this->db->get();
    $data = $query->result_array();
?>
<!-- Add Minimum hours model -->
<div class="modal fade" tabindex="-1" role="dialog" id="add_min_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close add_min_hours_close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add User Hours</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $add_min_hours_link; ?>" class="form-horizontal" id="add_min_hours_form" method="get" accept-charset="utf-8">
                     <div class="col-md-12 error_msg_log alert alert-danger no-border" id="add_min_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="color">Select User</label>
                        <select class="select2_group select form-control user_id has-required" name="user_id" id="user_id">

                            <!-- <select class="form-control" name="user_id" id="user_id" > -->
                                <option value="">---Select User---</option>
                                <?php
                                    foreach ($all_user_detail as $key => $value) { 
                                    $value_user_accounts = $value["user_accounts"];
                                    $emp_id =$value_user_accounts["uacc_id"];
                                ?>
                                    <option value="<?php echo $value_user_accounts["uacc_id"];?>"><?php echo $value_user_accounts["first_name"].' '.$value_user_accounts["last_name"];?></option>
                                <?php } ?>
                            </select>
                            <div id="err_conta_user"></div> 

                        </div>
                        <div class="form-group">
                                <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="day_month_needed" style="padding-left: 0px;"> For Day / Month : <span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                                    <label class="radio-inline new_drop " style="padding-top: 0px;">
                                        <input type="radio" name="day_month_needed" id="day_month_needed_1" class="styled1" value="1"> <span class="convText"> For Day </span>
                                    </label>
                    
                                    <label class="radio-inline new_drop " style="padding-top: 0px;">
                                        <input type="radio" name="day_month_needed" id="day_month_needed_2" class="styled1" value="0"><span class="convText"> For Month </span>
                                    </label>
                                    <div id="err_conta"></div>
                                    <?php echo form_error('day_month_needed'); ?>
                                </div>    
                        </div>
                        <div class="form-group day_require" id="day_require" style="display: none;">
                        <div class="form-group">
                            <label class="control-label ">Date<span class="required">*</span></label>
                            <input type="text" class="form-control dates" id="hours_date" name="hours_date" value="" placeholder="Date">
                        </div>  
                        <div class="in-out-time">
                            <div class="row form-group in-out-time-inner">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label ">IN Time<span class="required">*</span></label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time<span class="required">*</span></label>
                                    <input type="text" class="form-control out_time in-out" name="in_out[1][out]" value="" placeholder="OUT Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">Total Time</label>
                                    <label class="form-control total_time_display">00:00</label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label class="control-label">&nbsp;</label>
                                    <div class="clearfix"></div>
                                    <button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>
                                </div>
                            </div>
                        </div>  
                        </div>
                        <div class="form-group month_require" id="month_require" style="display: none;">
                            <div class="form-group">
                                <label for="month">Month</label>
                                <?php if($get_salary_credit_data){ ?>       
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option>    
                                    <option value="<?=$current_month?>"><?php echo $current_month; ?></option>                         
                                    </select>
                                    <div id="err_conta_month"></div>

                                <?php    }  else{ ?>
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option>    
                                    <option value="<?=$current_month?>"><?php echo $current_month; ?></option> 
                                    <option value="<?=$last_month?>"><?php echo $last_month; ?></option>                            
                                    </select>                         
                                    <div id="err_conta_month"></div>

                                <?php    } ?>
                            </div>
                            <div class="form-group">
                                <label for="month_ave_hours">Monthly average hours</label>
                                <input type="text" class="form-control" id="month_ave_hours" name="month_ave_hours"  value="<?php print_r($data[0]['average_month_hours']); ?>" Disabled>
                            </div>
                        </div>
                        
                        <!-- <div class="form-group">
                            <label for="month">Month</label>
                            <?php if($get_salary_credit_data){ ?>       
                                <select class="form-control" name="month" id="month" > 
                                <option value="">---Select month---</option>    
                                <option value="<?=$current_month?>"><?php echo $current_month; ?></option>                         
                                </select>
                            <?php    }  else{ ?>
                                <select class="form-control" name="month" id="month" > 
                                <option value="">---Select month---</option>    
                                <option value="<?=$current_month?>"><?php echo $current_month; ?></option> 
                                <option value="<?=$last_month?>"><?php echo $last_month; ?></option>                            
                                </select>
                            <?php    } ?>
                        </div>
                        <div class="form-group">
                            <label for="month_ave_hours">Monthly average hours</label>
                       
                            <input type="text" class="form-control" id="month_ave_hours" name="month_ave_hours"  value="<?php print_r($data[0]['average_month_hours']); ?>" Disabled>
                        </div> -->
                         <div class="col-md-12 form-group" style="margin-top:5px;display:flex;flex-direction:column;justify-content:start;padding:0px;">
                        <label for="reason">Reason <span class="required">*</span></label>
                        <textarea name="reason" id="reason" class="form-control" placeholder="Please enter reason"></textarea>
                        <div id="err_conta_reason"></div>
                    </div>
                    </div>
                    <div class="modal-footer">
                          <label class="total_time_container" style="display: none;">Total Time:  </label>
                            <label class="all_total_time total_time_container" style="margin-right: 50px; display: none;">00:00</label>


                        <button type="button" class="btn btn-default add_min_hours_close" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary confirm" >Save</button>
                    </div>
                </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" tabindex="-1" role="dialog" id="delete_user_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete time track request?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Bulk Approve Confirmation Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="bulk_approve_modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Bulk Approve</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to approve <strong id="bulk_approve_count">0</strong> selected time track request(s)?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="bulk_approve_confirm">Approve All</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="bulk_delete_modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Bulk Delete</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="bulk_delete_count">0</strong> selected time track request(s)?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="bulk_delete_confirm">Delete All</button>
            </div>
        </div>
    </div>
</div>

<script >
 
    var accept_user_hours_link = "<?=$accept_user_hours_link?>";

    var edit_fetch_user_hours_link = "<?=$edit_fetch_user_hours_link?>";

    var delete_user_hours_link = "<?=$delete_user_hours_link?>";

    var bulk_accept_link = "<?=base_url()?>approve_time_entries/bulk_accept_user_hours_request";
    var bulk_delete_link = "<?=base_url()?>approve_time_entries/bulk_delete_user_hours_request";
    var monthly_hours_req_val = "<?php echo isset($monthly_hours_req)? $monthly_hours_req:0;?>";
</script>

<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<!-- for datatable code -->
<script type="text/javascript">
    var inoutcount = 2;
    var misspunch_date = null;
    var request_date = null;
    var request_uacc_id = null;
    var request_id = null;
    var inouteditcount = 0;
    var forgoteditcount = 0;

    $(document).ready(function () {
        $("#req_view_from_date").datetimepicker({
            format: 'DD-MM-YYYY',
            //minDate:new Date(),
        });
        $("#req_view_to_date").datetimepicker({
            format: 'DD-MM-YYYY',
            //minDate:new Date(),
        });
        $("#req_view_month").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });
        $("#req_view_month1").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });
        $("#req_view_month2").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });
        $("#req_view_month3").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });
        $("#hours_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
            minDate: moment().subtract(40, 'days'),   // 40 days ago
            useCurrent: false
        });
        $(".styled1").uniform({
        radioClass: 'choice'
});
        $("#timetrack_month").datetimepicker({
            format: 'MM-YYYY',
        });
        $("#bulk_month").datetimepicker({
            format: 'MM-YYYY',
        });
        $("#forgot_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
        });
        $("#misspunch_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
        });
        $("#edit_forgot_date").datetimepicker({
            format: 'DD/MM/YYYY',
            maxDate: new Date(),
        });
        $(document).on('focus','.in-out',function(){
            $(".in-out").datetimepicker({
                format: 'HH:mm',
            });
        });
        $(document).on('click','.remove-inout',function(){
            var parent_modal = $(this).parents(".modal").attr('id');
            $(this).parents('.in-out-time-inner').remove();
            calculate_total_time("#"+parent_modal);
        });
       
      $('#add_min_hours_modal').on('hidden.bs.modal', function () {
            $("#add_min_hours_modal .error_msg_log").empty().html('').hide();
            $('#add_min_hours_modal .day_require').val('').hide();
            $('#add_min_hours_modal .month_require').val('').hide();
            $('#add_min_hours_modal input[name="day_month_needed"]').prop('checked', false);
            $.uniform.update('#add_min_hours_modal input[name="day_month_needed"]'); 
            $("#add_min_hours_modal .total_time_display").html('00:00');
            $("#add_min_hours_modal .all_total_time").html('00:00');
            $("#add_min_hours_modal .total_time_container").hide();
            $('#add_min_hours_modal .in-out-time input').val('');
            $('#add_min_hours_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            // $('#add_min_hours_modal #user_id').val('').change();
            $('#add_min_hours_modal #hours_date').val('');
            $('#add_min_hours_modal #err_conta_user').empty().html('');
            $('#add_min_hours_modal #err_conta_month').empty().html('');
            $('#add_min_hours_modal #err_conta').empty().html('');
            // $('#add_min_hours_modal #month').val('').change();
        });
 $(document).ready(function() {
            $('#add_min_hours_modal #month').on('change', function() {
                var selectedMonth = $(this).val();
                if (selectedMonth !== '') {
                    $('#err_conta_month').text(''); // clear error text
                }
            });
            $('#add_min_hours_modal #user_id').on('change', function() {
                var selectedUser = $(this).val();
                if (selectedUser !== '') {
                    $('#err_conta_user').text(''); // clear error text
                }
            })
            $('#add_min_hours_modal #reason').on('keyup', function() {
                if($(this).val().trim() !== '') {
                    $('#err_conta_reason').empty();
                }
            });
        });

        $(document).on('click','#add_min_hours_modal .confirm',function(){
            var currentIndex_valid = true;
            var url = $("#add_min_hours_form").attr('action');
            var id =$('#user_id').find(":selected").val();
            var selected_month = $('#month').find(':selected').val();
            var block_el = $("#add_min_hours_modal");
            $("#day_month_needed_error").remove();
            $("#user_needed_error").remove();
            $("#reason_needed_error").remove();
            $("#month_needed_error").remove();

            if (!$('input[name="day_month_needed"]:checked').val()) {
                $('#err_conta').html('<label id="day_month_needed_error" class="validation-error-label" style="color:red;">Please select option for day or month</label>');
                currentIndex_valid = false;
            }

            if($('#user_id').find(":selected").val() == ""){
                $('#err_conta_user').html('<label id="user_needed_error" class="validation-error-label" style="color:red;">Please select user</label>');
                currentIndex_valid = false;
            }

            var reason = $('#add_min_hours_modal #reason').val().trim();
            if(reason == ""){
                $('#err_conta_reason').html('<label id="reason_needed_error" class="validation-error-label" style="color:red;">Please enter reason</label>');
                currentIndex_valid = false;
            }

            if ($('input[name="day_month_needed"]:checked').val() == 0) {
                if(!selected_month){
                    $('#err_conta_month').html('<label id="month_needed_error" class="validation-error-label" style="color:red;">Please select month</label>');
                    currentIndex_valid = false;
                } else {
                    $('#err_conta_month').empty();
                }
            }

            if(!currentIndex_valid) {
                return false;
            }

            if ($('input[name="day_month_needed"]:checked').val() == 1) {
                var data = $('#add_min_hours_form').serialize();

                if(check_in_out_val('#add_min_hours_modal')){
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data:data,
                        cache: false,
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...');
                        },
                        success: function (response) {
                            if(response != ""){
                                if(response.is_success == false){
                                    show_stack('error',response.msg_string);
                                            setTimeout(function () {
                                            location.reload();
                                        }, 2000);              
                                }
                                if(response.is_success == true){
                                    show_stack('success',response.msg_string);
                                    $("#add_min_hours_modal").modal('hide');
                                    setTimeout(function () {
                                        location.reload();
                                    }, 2000);
                                }
                            }
                        },
                        error: function (xhr, status, response) {
                            if (xhr.status === 422) {
                                var returnData = xhr.responseJSON;
                                $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                            }
                        },
                        complete: function () {
                            waitingDialog.hide();
                        }

                    });
                
                }
            } else if($('input[name="day_month_needed"]:checked').val() == 0) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        "user_id" : id,
                        "selected_month" : selected_month,
                        "reason" : reason
                    },
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                if(!response.response == ""){
                                    $("#confirmModal").modal("show");
                                } else {
                                    show_stack('error',response.msg_string);
                                    setTimeout(function () {
                                        location.reload();
                                    }, 2000);
                                }
                                $("#add_min_hours_modal .error_msg_log").empty().html(response.msg_string).show();
                                $("#add_min_hours_modal").modal('hide');
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);  
                                $("#add_min_hours_modal").modal('hide');
                                $("#user_id").val('');
                                setTimeout(function () {
                                    location.reload();
                                }, 2000);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        }); 
        $("#okayBtn").click(function() {
        // Perform AJAX request
        $("#confirmModal").modal('hide');
        var url = $("#add_min_hours_form").attr('action');
        var id =$('#user_id').find(":selected").val();
        var selected_month = $('#month').find(':selected').val();
        var block_el = $("#add_min_hours_modal");
        var okay_model = 1;
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                "user_id" : id,
                "selected_month" : selected_month,
                "okay_model": okay_model,
                "reason" : $('#add_min_hours_modal #reason').val().trim()
            },
            cache: false,
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (response) {
                if(response != ""){
                    if(response.is_success == false){
                        
                       $("#add_min_hours_modal .error_msg_log").empty().html(response.msg_string).show();
                       $("#add_min_hours_modal").modal('hide');
                    }
                    if(response.is_success == true){
                        show_stack('success',response.msg_string);  
                        $("#add_min_hours_modal").modal('hide');
                        $("#user_id").val('');
                        $("#month").val('');

                        setTimeout(function () {
                            location.reload();
                        }, 2000);
                    }
                }
            },
            error: function (xhr, status, response) {
                if (xhr.status === 422) {
                    var returnData = xhr.responseJSON;
                    $("#add_min_hours_modal .error_msg_log").empty().html(returnData.message);
                }
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    });

        $('.add_min_hours_close').on('click', function () {
            $('#add_min_hours_modal #user_id').val('').change();
            $('#add_min_hours_modal #month').val('').change();
            $('#add_min_hours_modal #reason').val('');
            $('#err_conta_reason').empty();
        });
        $(document).on('click','.add-inout',function(){
            var flag = true;
            var error_message = '';
            var modal_id = $(this).parents('.modal').attr('id');
            flag = check_in_out_val('#'+modal_id);
            if(flag == true){
                var Datastr = '<div class="row form-group in-out-time-inner">'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                    '<label class="control-label">IN Time</label>'+
                                    '<input type="text" class="form-control in_time in-out" name="in_out['+inoutcount+'][in]" value="" placeholder="IN Time">'+
                                '</div>'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                    '<label class="control-label">OUT Time</label>'+
                                    '<input type="text" class="form-control out_time in-out" name="in_out['+inoutcount+'][out]" value="" placeholder="OUT Time">'+
                                '</div>'+
                                '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">Total Time</label>'+
                                            '<label class="form-control total_time_display">00:00</label>'+
                                        '</div>'+
                                '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                    '<label class="control-label">&nbsp;</label>'+
                                    '<div class="clearfix"></div>'+
                                    '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                '</div>'+
                            '</div>';
                $('.in-out-time').append(Datastr);
                inoutcount++;
            }
        });

        $(document).on("click",".accept-user-hours",function(){
            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            var id = $this.attr("data-id");
            var is_entry_edited = $this.attr("data-is_entry_edited");

            if (typeof date != "undefined" && date != null && date.length > 0 && typeof uacc_id != "undefined" && uacc_id != null && uacc_id.length > 0){
                request_date = date;
                request_uacc_id = uacc_id;
                request_id = id;
            }else{
                request_date = null;
                request_uacc_id = null;
                request_id = null;
            }

            if (is_entry_edited == 1) {
                $("#accept_user_hours_modal .default-message").hide();
                $("#accept_user_hours_modal .comparison-view").show();
                $("#accept_user_hours_modal .modal-dialog").addClass("modal-md").removeClass("modal-sm");
                
                // Fetch data for comparison
                $.ajax({
                    url: edit_fetch_user_hours_link,
                    type: 'POST',
                    data: { "date": date, "uacc_id": uacc_id },
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (returnData.is_success == true) {
                            var old_html = '';
                            var new_html = '';
                            var old_total = '00:00:00';
                            var new_total = '00:00:00';

                            if (returnData.old_data && returnData.old_data.length > 0) {
                                $.each(returnData.old_data, function (k, v) {
                                    old_html += '<tr><td>'+v.in_time+'</td><td>'+v.out_time+'</td><td>'+v.total_time+'</td></tr>';
                                });
                                old_total = returnData.old_total || '00:00:00';
                            } else {
                                old_html = '<tr><td colspan="3" class="text-center">No previous records</td></tr>';
                            }

                            if (returnData.return_data && returnData.return_data.length > 0) {
                                var reason = returnData.return_data[0].is_entry_edited_reason || '';
                                if (reason != '') {
                                    $("#accept_user_hours_modal .reason-container").show();
                                    $("#accept_user_hours_modal .edit-reason").text(reason);
                                } else {
                                    $("#accept_user_hours_modal .reason-container").hide();
                                }

                                $.each(returnData.return_data, function (k, v) {
                                    new_html += '<tr><td>'+v.first_in_time+'</td><td>'+v.last_out_time+'</td><td>'+v.total_time+'</td></tr>';
                                    new_total = v.total_time; // This is actually per entry, but the controller sum logic might be needed
                                });
                                // In the requested entries, we usually sum them or take the total from the display if available.
                                // But let's assume the controller will provide totals for ease.
                                new_total = returnData.new_total || '00:00:00';
                            }

                            $("#old_mispunch_table tbody").html(old_html);
                            $("#new_mispunch_table tbody").html(new_html);
                            $(".old-total-hours").text(old_total);
                            $(".new-total-hours").text(new_total);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            } else {
                $("#accept_user_hours_modal .default-message").show();
                $("#accept_user_hours_modal .comparison-view").hide();
                $("#accept_user_hours_modal .modal-dialog").removeClass("modal-md");
            }
        });
        // $(document).on("click", "#accept_misspunch_modal .confirm", function () {
        //     if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){
        //         var post_data = {
        //             "date": request_date,
        //             "uacc_id": request_uacc_id,
        //         };
        //         $.ajax({
        //             url: accept_misspunch_link,
        //             type: 'POST',
        //             data: post_data,
        //             cache: false,
        //             beforeSend: function () {
        //                 waitingDialog.show('Please Wait...');
        //             },
        //             success: function (returnData) {
        //                 if (typeof returnData != "undefined"){
        //                     if (returnData.is_success == true){
        //                         show_stack('success',returnData.msg_string);
        //                         $("#"+request_id).remove();
        //                         setTimeout(function () {
        //                             location.reload();
        //                         }, 2500);
        //                     } else {
        //                         show_stack('error',returnData.msg_string);
        //                     }
        //                     $("#accept_misspunch_modal").modal('hide');
        //                 } else {
        //                     show_stack('error','Server encounter an error');
        //                 }
        //             },
        //             error: function (xhr, ajaxOptions, thrownError) {
        //                 show_stack('error','Server encounter an error');
        //             },
        //             complete: function () {
        //                 waitingDialog.hide();
        //             }
        //         });
        //     } else {
        //         show_stack('error','Required parameters are not found.');
        //     }
        // });

        $(document).on("click", "#accept_user_hours_modal .confirm", function () {
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){
                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                    "monthly_hours_req":"<?php echo isset($monthly_hours_req)? $monthly_hours_req:0;?>"
                };
                $.ajax({
                    url: accept_user_hours_link,
                    type: 'POST',
                    data: post_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
  
                            if (returnData.is_success == true){
                                show_stack('success',returnData.msg_string);
                                $("#"+request_id).remove();
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                            $("#accept_user_hours_modal").modal('hide');
                        } else {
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
            } else {
                show_stack('error','Required parameters are not found.');
            }
            
        });



        $(document).on("click", ".edit_user_hours_modal", function () {
            $('#user_hours_edit_form .in-out-time').html('');

            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            var id = $this.attr("data-id");
            if (typeof date != "undefined" && date != null && date.length > 0 && typeof uacc_id != "undefined" && uacc_id != null && uacc_id.length > 0){
                request_date = date;
                request_uacc_id = uacc_id;
                request_id = id;
            }else{
                request_date = null;
                request_uacc_id = null;
                request_id = null;
            }

            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){

                var edit_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                };
                inouteditcount = 0;
                var btn = '';

                $.ajax({
                    url: edit_fetch_user_hours_link,
                    type: 'POST',
                    data: edit_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){
                               let seenKeys = new Set(); // To track duplicates

                                $.each(returnData.return_data, function (k, v) {
                                    $("#edit_user_hours_modal #edit_uacc_id").val(v.uacc_id);
                                    $("#edit_user_hours_date").val(v.date);

                                    // Prepare unique key to avoid duplicates
                                    let in_t = v.first_in_time || '';
                                    let out_t = v.last_out_time || '';
                                    let total_t = v.total_time || '';
                                    let uniqueKey = in_t + '_' + out_t + '_' + total_t;

                                    // Skip if this combination is already added
                                    if (seenKeys.has(uniqueKey)) {
                                        return;
                                    }
                                    seenKeys.add(uniqueKey); // Mark as seen

                                    // Buttons
                                    let cross_button = `
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time">
                                                <i class="icon-cross"></i>
                                            </button>
                                        </div>`;

                                    let add_button = `
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time">
                                                <i class="icon-plus3"></i>
                                            </button>
                                        </div>`;

                                    let btn = (inouteditcount === 0) ? add_button : cross_button;

                                    // Safe substring
                                    let in_res = in_t.length >= 5 ? in_t.substring(0, 5) : in_t;
                                    let out_res = out_t.length >= 5 ? out_t.substring(0, 5) : out_t;
                                    let total_res = total_t.length >= 5 ? total_t.substring(0, 5) : total_t;

                                    let Datastr = `
                                        <div class="row form-group in-out-time-inner">
                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                <label class="control-label">IN Time</label>
                                                <input type="text" class="form-control in_time in-out" name="in_out[${inouteditcount}][in]" value="${in_res}" placeholder="IN Time">
                                            </div>
                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                <label class="control-label">OUT Time</label>
                                                <input type="text" class="form-control out_time in-out" name="in_out[${inouteditcount}][out]" value="${out_res}" placeholder="OUT Time">
                                            </div>
                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                <label class="control-label">Total Time</label>
                                                <label class="form-control total_time_display">${total_res}</label>
                                            </div>
                                            ${btn}
                                        </div>`;

                                    $('#user_hours_edit_form .in-out-time').append(Datastr);
                                    console.log(Datastr);
                                    calculate_total_time("#edit_user_hours_modal");
                                    inouteditcount++;
                                });

                            } else {
                                show_stack('error','Request not found');
                            }
                            //$("#accept_forgotcard_modal").modal('hide');
                        } else {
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

            }
            else {
                show_stack('error','Required parameters are not found.');
            }
        });

        $(document).on('click','#edit_user_hours_modal .confirm',function(){
            var url = $("#user_hours_edit_form").attr('action');
            var data = $('#user_hours_edit_form').serialize();

            if(check_in_out_val('#edit_user_hours_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                       // console.log(response);
                        if(response != ""){
                            if(response.is_success == false){
                                $("#edit_user_hours_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $('#user_hours_edit_form .in-out-time').html('');
                                $("#edit_user_hours_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#edit_user_hours_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });
       
        $(document).on("click", ".delete_user_hours_modal", function (){
            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            var id = $this.attr("data-id");
            if (typeof date != "undefined" && date != null && date.length > 0 && typeof uacc_id != "undefined" && uacc_id != null && uacc_id.length > 0){
                request_date = date;
                request_uacc_id = uacc_id;
                request_id = id;
            }else{
                request_date = null;
                request_uacc_id = null;
                request_id = null;
            }
        });

        $(document).on("click", "#delete_user_hours_modal .confirm", function (){
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){

                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                    // "type":"2",
                };
                $.ajax({
                    url: delete_user_hours_link,
                    type: 'POST',
                    data: post_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){
                                show_stack('success',returnData.msg_string);
                                $("#"+request_id).remove();
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            } else {
                                show_stack('error',returnData.msg_string);
                            }
                            $("#delete_user_hours_modal").modal('hide');
                        } else {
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
                show_stack('error','Required parameters are not found.');
            }
        });

        // ===================== BULK SELECT & ACTION LOGIC =====================

        // Helper: update bulk action bar for a tab
        function updateBulkBar(tab) {
            var checkClass = '.tab' + tab + '-check';
            var total = $(checkClass).length;
            var checked = $(checkClass + ':checked').length;
            var $bar = $('#bulk_action_bar_tab' + tab);

            // Always keep bar visible, just update the count
            if (checked > 0) {
                $('#bulk_count_tab' + tab).text(checked + ' selected');
            } else {
                $('#bulk_count_tab' + tab).text('0 selected');
            }

            // Sync select-all checkbox state
            if (total > 0 && checked === total) {
                $('#select_all_tab' + tab).prop('checked', true).prop('indeterminate', false);
            } else if (checked > 0) {
                $('#select_all_tab' + tab).prop('checked', false).prop('indeterminate', true);
            } else {
                $('#select_all_tab' + tab).prop('checked', false).prop('indeterminate', false);
            }
        }

        // Select All handler
        $('#select_all_tab1').on('change', function() {
            var checked = $(this).is(':checked');
            $('.tab1-check').prop('checked', checked);
            updateBulkBar(1);
        });
        $('#select_all_tab2').on('change', function() {
            var checked = $(this).is(':checked');
            $('.tab2-check').prop('checked', checked);
            updateBulkBar(2);
        });

        // Individual row checkboxes
        $(document).on('change', '.tab1-check', function() { updateBulkBar(1); });
        $(document).on('change', '.tab2-check', function() { updateBulkBar(2); });

        // Bulk Approve button
        var bulk_action_tab = 1;
        $(document).on('click', '.bulk-approve-btn', function() {
            bulk_action_tab = $(this).data('tab');
            var cnt = $('.tab' + bulk_action_tab + '-check:checked').length;
            if (cnt === 0) { show_stack('warning', 'Please select at least one entry.'); return; }
            $('#bulk_approve_count').text(cnt);
            $('#bulk_approve_modal').modal('show');
        });

        // Bulk Delete button
        $(document).on('click', '.bulk-delete-btn', function() {
            bulk_action_tab = $(this).data('tab');
            var cnt = $('.tab' + bulk_action_tab + '-check:checked').length;
            if (cnt === 0) { show_stack('warning', 'Please select at least one entry.'); return; }
            $('#bulk_delete_count').text(cnt);
            $('#bulk_delete_modal').modal('show');
        });

        // Bulk Approve Confirm
        $('#bulk_approve_confirm').on('click', function() {
            var items = [];
            $('.tab' + bulk_action_tab + '-check:checked').each(function() {
                items.push({
                    date: $(this).data('date'),
                    uacc_id: $(this).data('uacc_id'),
                    is_entry_edited: $(this).data('is_entry_edited')
                });
            });
            if (items.length === 0) return;
            $('#bulk_approve_modal').modal('hide');
            $.ajax({
                url: bulk_accept_link,
                type: 'POST',
                data: { items: JSON.stringify(items), monthly_hours_req: monthly_hours_req_val },
                cache: false,
                beforeSend: function() { waitingDialog.show('Please Wait...'); },
                success: function(returnData) {
                    if (returnData && returnData.is_success == true) {
                        show_stack('success', returnData.msg_string);
                        setTimeout(function() { location.reload(); }, 2000);
                    } else {
                        show_stack('error', returnData ? returnData.msg_string : 'Server error');
                    }
                },
                error: function() { show_stack('error', 'Server encounter an error'); },
                complete: function() { waitingDialog.hide(); }
            });
        });

        // Bulk Delete Confirm
        $('#bulk_delete_confirm').on('click', function() {
            var items = [];
            $('.tab' + bulk_action_tab + '-check:checked').each(function() {
                items.push({
                    date: $(this).data('date'),
                    uacc_id: $(this).data('uacc_id')
                });
            });
            if (items.length === 0) return;
            $('#bulk_delete_modal').modal('hide');
            $.ajax({
                url: bulk_delete_link,
                type: 'POST',
                data: { items: JSON.stringify(items) },
                cache: false,
                beforeSend: function() { waitingDialog.show('Please Wait...'); },
                success: function(returnData) {
                    if (returnData && returnData.is_success == true) {
                        show_stack('success', returnData.msg_string);
                        setTimeout(function() { location.reload(); }, 2000);
                    } else {
                        show_stack('error', returnData ? returnData.msg_string : 'Server error');
                    }
                },
                error: function() { show_stack('error', 'Server encounter an error'); },
                complete: function() { waitingDialog.hide(); }
            });
        });

        // ===================== END BULK LOGIC =====================

        // function check_in_out_val(modal_id){
        //     var is_success = true;
        //     var dt = new Date();
        //     var error_message = '';

        //     if($(modal_id + ' .dates').val() == ''){
        //         is_success = false;
        //         error_message += "<div class='filed_error'>Please select date</div>";
        //     }

        //     if($(modal_id + ' .uacc_id').val() == null){
        //         is_success = false;
        //         error_message += "<div class='filed_error'>Please select user account</div>";
        //     }

        //     $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
        //         var current_element_from = $(element).find('input.in_time').val();
        //         var current_element_to = $(element).find('input.out_time').val();

        //         if(current_element_from == ''){
        //             is_success = false;
        //             error_message += "<div class='filed_error'>Please select IN time</div>";
        //         }
        //         if(current_element_to == ''){
        //             is_success = false;
        //             error_message += "<div class='filed_error'>Please select OUT time</div>";
        //         }

        //         current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
        //         current_element_from = current_element_from.getTime();
        //         current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
        //         current_element_to = current_element_to.getTime();

        //         if(is_success && current_element_from >= current_element_to){
        //             is_success = false;
        //             error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
        //         }
        //     });

        //     if(is_success){
        //         var count_availibility = $(modal_id + ' .in-out-time').find('.in-out-time-inner').length;
        //         if(count_availibility > 0){
        //             var flag = true;
        //             $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
        //                 var current_element_from = $(element).find('input.in_time').val();
        //                 var current_element_to = $(element).find('input.out_time').val();
        //                 $current_element_in_time = $(element).find('input.in_time');
        //                 $current_element_out_time = $(element).find('input.out_time');

        //                 if(current_element_from == ''){
        //                     is_success = false;
        //                     flag = false;
        //                     error_message += "<div class='filed_error'>Please select IN time</div>";
        //                 }
        //                 if(current_element_to == ''){
        //                     is_success = false;
        //                     flag = false;
        //                     error_message += "<div class='filed_error'>Please select OUT time</div>";
        //                 }

        //                 //convert both time into timestamp
        //                 current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
        //                 current_element_from = current_element_from.getTime();
        //                 current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
        //                 current_element_to = current_element_to.getTime();

        //                 if(is_success && current_element_from >= current_element_to){
        //                     is_success = false;
        //                     flag = false;
        //                     error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
        //                 }

        //                 if(flag){
        //                     $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index1,element1){
        //                         temp_element_from = $(element1).find('input.in_time').val();
        //                         temp_element_to = $(element1).find('input.out_time').val();

        //                         $temp_element_in_time = $(element1).find('input.in_time');
        //                         $temp_element_out_time = $(element1).find('input.out_time');

        //                         temp_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_from);
        //                         temp_element_from = temp_element_from.getTime();
        //                         temp_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_to);
        //                         temp_element_to = temp_element_to.getTime();

        //                         if($current_element_in_time.prop('name') != $temp_element_in_time.prop('name')){
        //                             if((current_element_from >= temp_element_from && current_element_from <= temp_element_to) || (current_element_to >= temp_element_from && current_element_to <= temp_element_to)){
        //                                 error_message = "<div class='filed_error'>Please check overlapping of time</div>";
        //                                 is_success = false;
        //                             }
        //                         }
        //                     });
        //                 }
        //             });
        //         }
        //     }
        //     if(!is_success){
        //         $(modal_id + " .error_msg_log").empty().html(error_message).show();
        //     }else{
        //         $(modal_id + " .error_msg_log").empty().hide();
        //     }
        //     return is_success;
        // }

            function check_in_out_val(modal_id){
            var is_success = true;
            var dt = new Date();
            var error_message = '';

            if($(modal_id + ' .dates').val() == ''){
                is_success = false;
                error_message += "<div class='filed_error'>Please select date</div>";
            }

            $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
                var current_element_from = $(element).find('input.in_time').val();
                var current_element_to = $(element).find('input.out_time').val();

                if(current_element_from == ''){
                    is_success = false;
                    error_message += "<div class='filed_error'>Please select IN time</div>";
                }
                if(current_element_to == ''){
                    is_success = false;
                    error_message += "<div class='filed_error'>Please select OUT time</div>";
                }

                current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
                current_element_from = current_element_from.getTime();
                current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
                current_element_to = current_element_to.getTime();

                if(is_success && current_element_from >= current_element_to){
                    is_success = false;
                    error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
                }
            });

            if(is_success){
                var count_availibility = $(modal_id + ' .in-out-time').find('.in-out-time-inner').length;
                if(count_availibility > 0){
                    var flag = true;
                    $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index,element){
                        var current_element_from = $(element).find('input.in_time').val();
                        var current_element_to = $(element).find('input.out_time').val();
                        $current_element_in_time = $(element).find('input.in_time');
                        $current_element_out_time = $(element).find('input.out_time');

                        if(current_element_from == ''){
                            is_success = false;
                            flag = false;
                            error_message += "<div class='filed_error'>Please select IN time</div>";
                        }
                        if(current_element_to == ''){
                            is_success = false;
                            flag = false;
                            error_message += "<div class='filed_error'>Please select OUT time</div>";
                        }

                        //convert both time into timestamp
                        current_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_from);
                        current_element_from = current_element_from.getTime();
                        current_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + current_element_to);
                        current_element_to = current_element_to.getTime();

                        if(is_success && current_element_from >= current_element_to){
                            is_success = false;
                            flag = false;
                            error_message = "<div class='filed_error'>Please select OUT time greater than to IN time</div>";
                        }

                        if(flag){
                            $(modal_id + ' .in-out-time').find('.in-out-time-inner').each(function(index1,element1){
                                temp_element_from = $(element1).find('input.in_time').val();
                                temp_element_to = $(element1).find('input.out_time').val();

                                $temp_element_in_time = $(element1).find('input.in_time');
                                $temp_element_out_time = $(element1).find('input.out_time');

                                temp_element_from = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_from);
                                temp_element_from = temp_element_from.getTime();
                                temp_element_to = new Date((dt.getMonth() + 1) + "/" + dt.getDate() + "/" + dt.getFullYear() + " " + temp_element_to);
                                temp_element_to = temp_element_to.getTime();

                                if($current_element_in_time.prop('name') != $temp_element_in_time.prop('name')){
                                    if((current_element_from >= temp_element_from && current_element_from <= temp_element_to) || (current_element_to >= temp_element_from && current_element_to <= temp_element_to)){
                                        error_message = "<div class='filed_error'>Please check overlapping of time</div>";
                                        is_success = false;
                                    }
                                }
                            });
                        }
                    });
                }
            }
            if(!is_success){
                $(modal_id + " .error_msg_log").empty().html(error_message).show();
            }else{
                $(modal_id + " .error_msg_log").empty().hide();
            }
            return is_success;
        }

    });
</script>
<!-- /for datatable code -->

<!--Script for count time on blur event-->
<script type="text/javascript">
//on blur event work for Start Time
$(document).on('blur','.in-out',function(){
    var parent_modal = $(this).parents(".modal").attr('id');
    var parent = $(this).parents(".in-out-time-inner");
    var in_time_blur = $(parent).find('.in_time').val();
    var out_time_blur = $(parent).find('.out_time').val();
    var startTime=moment(in_time_blur, "HH:mm:ss");
    var endTime=moment(out_time_blur, "HH:mm:ss");
    var duration = moment.duration(endTime.diff(startTime));
    var hours = parseInt(duration.asHours());
    var minutes = parseInt(duration.asMinutes())-hours*60;
    var disp_hours = ("0" + hours).slice(-2);
    var minutes = minutes;
    var disp_mins = ("0" + minutes).slice(-2);
    $(parent).find('.total_time_display').text(disp_hours+":"+disp_mins);
    calculate_total_time("#"+parent_modal);
});
        
//calculate total time Start Script function
function calculate_total_time(modal_id){
    Number.prototype.padDigit = function () {
         return (this < 10) ? '0' + this : this;
    }
    var t1 = "00:00";
    var mins = 0;
    var hrs = 0;
    $(modal_id +' .total_time_display').each(function () {
        t1 = t1.split(':');
        var t2 = $(this).html().split(':');//console.log(t2);
        Number(t1[1]) + Number(t2[1]);
        mins = Number(t1[1]) + Number(t2[1]);
        minhrs = Math.floor(parseInt(mins / 60));
        hrs = Number(t1[0]) + Number(t2[0]) + minhrs;
        mins = mins % 60;
        t1 = hrs.padDigit() + ':' + mins.padDigit()
        //console.log(t1)
        $(modal_id +' .all_total_time').text(t1); 
    });  
} 
//End Function    

  $(document).ready(function() {
    $('[data-popup="popover"]').not('.accept-info-tooltip').popover({ container: 'body' });

    function escHtml(value) {
        return $('<div/>').text(value || '').html();
    }

    function buildRecordMetaHtml(userName, date) {
        return '<p style="margin:0 0 4px 0;"><strong>Employee Name:</strong> ' + escHtml(userName || '-') +
            ' &nbsp; <strong>Date:</strong> ' + escHtml(date || '-') + '</p>';
    }

    function buildComparisonPopoverContent(returnData, userName, date) {
        var oldRows = '';
        var newRows = '';
        var oldTotal = (returnData && returnData.old_total) ? returnData.old_total : '00:00:00';
        var newTotal = (returnData && returnData.new_total) ? returnData.new_total : '00:00:00';
        var reason = '';

        if (returnData && returnData.old_data && returnData.old_data.length > 0) {
            $.each(returnData.old_data, function(_, v) {
                oldRows += '<tr><td>' + escHtml(v.in_time) + '</td><td>' + escHtml(v.out_time) + '</td><td>' + escHtml(v.total_time) + '</td></tr>';
            });
        } else {
            oldRows = '<tr><td colspan="3" class="text-center">No previous records</td></tr>';
        }

        if (returnData && returnData.return_data && returnData.return_data.length > 0) {
            reason = returnData.return_data[0].is_entry_edited_reason || '';
            $.each(returnData.return_data, function(_, v) {
                newRows += '<tr><td>' + escHtml(v.first_in_time) + '</td><td>' + escHtml(v.last_out_time) + '</td><td>' + escHtml(v.total_time) + '</td></tr>';
            });
        } else {
            newRows = '<tr><td colspan="3" class="text-center">No requested records</td></tr>';
        }

        var reasonHtml = reason ? '<p style="margin:4px 0 4px 0;"><strong>Reason:</strong> ' + escHtml(reason) + '</p>' : '';

        return '<div>' +
            buildRecordMetaHtml(userName, date) +
            '<div style="display:flex; flex-wrap:wrap; gap:10px; align-items:flex-start;">' +
                '<div style="flex:1 1 280px; min-width:0;">' +
                    '<div style="font-weight:600; margin-bottom:4px;">Previous Entries</div>' +
                    '<div style="overflow-x:auto;">' +
                        '<table class="table table-bordered table-xs" style="font-size:11px; margin-bottom:0; width:100%; table-layout:fixed;">' +
                            '<colgroup><col style="width:30%"><col style="width:30%"><col style="width:40%"></colgroup>' +
                            '<thead><tr class="bg-danger-300"><th>In Time</th><th>Out Time</th><th>Total Hours</th></tr></thead>' +
                            '<tbody>' + oldRows + '</tbody>' +
                            '<tfoot><tr><td colspan="2" class="text-center"><strong>Total Hours</strong></td><td><strong>' + escHtml(oldTotal) + '</strong></td></tr></tfoot>' +
                        '</table>' +
                    '</div>' +
                '</div>' +
                '<div style="flex:1 1 280px; min-width:0;">' +
                    '<div style="font-weight:600; margin-bottom:4px;">Requested Entries</div>' +
                    '<div style="overflow-x:auto;">' +
                        '<table class="table table-bordered table-xs" style="font-size:11px; margin-bottom:0; width:100%; table-layout:fixed;">' +
                            '<colgroup><col style="width:30%"><col style="width:30%"><col style="width:40%"></colgroup>' +
                            '<thead><tr class="bg-success-300"><th>In Time</th><th>Out Time</th><th>Total Hours</th></tr></thead>' +
                            '<tbody>' + newRows + '</tbody>' +
                            '<tfoot><tr><td colspan="2" class="text-center"><strong>Total Hours</strong></td><td><strong>' + escHtml(newTotal) + '</strong></td></tr></tfoot>' +
                        '</table>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            reasonHtml +
            '<p style="margin:6px 0 0 0;"><strong>Note:</strong> Once approved, previous entries will be replaced with the requested entries.</p>' +
        '</div>';
    }

    var $acceptInfoPanel = $('<div class="accept-info-panel" id="accept_info_panel">' +
        '<div class="accept-info-title">Time Entry Request</div>' +
        '<div class="accept-info-body"></div>' +
    '</div>');
    $('body').append($acceptInfoPanel);
    var hidePanelTimer = null;

    function hideAcceptInfoPanel() {
        $acceptInfoPanel.hide();
    }

    function scheduleHideAcceptInfoPanel() {
        clearTimeout(hidePanelTimer);
        hidePanelTimer = setTimeout(function() {
            hideAcceptInfoPanel();
        }, 120);
    }

    function positionAcceptInfoPanel($icon) {
        var iconRect = $icon[0].getBoundingClientRect();
        var viewportWidth = $(window).width();
        var viewportHeight = $(window).height();
        var panelWidth = Math.min(600, viewportWidth - 24);
        $acceptInfoPanel.css({ width: panelWidth + 'px', maxWidth: panelWidth + 'px' });

        var panelOuterWidth = $acceptInfoPanel.outerWidth();
        var panelOuterHeight = $acceptInfoPanel.outerHeight();
        var gap = 10;
        var left = iconRect.left - panelOuterWidth - gap;
        if (left < 12) {
            left = Math.min(viewportWidth - panelOuterWidth - 12, iconRect.right + gap);
        }
        left = Math.max(12, left);

        var top = iconRect.top - 4;
        if ((top + panelOuterHeight) > (viewportHeight - 12)) {
            top = Math.max(12, viewportHeight - panelOuterHeight - 12);
        }
        top = Math.max(12, top);

        $acceptInfoPanel.css({
            left: (left + window.pageXOffset) + 'px',
            top: (top + window.pageYOffset) + 'px'
        });
    }

    $(document).on('mouseenter', '.accept-info-tooltip', function() {
        var $icon = $(this);
        var isEntryEdited = parseInt($icon.attr('data-is_entry_edited'), 10) || 0;
        var isDeleted = parseInt($icon.attr('data-is_deleted'), 10) || 0;
        var cachedHtml = $icon.data('popoverHtml');
        var date = $icon.attr('data-date');
        var userName = $icon.attr('data-user_name');
        var uaccId = $icon.attr('data-uacc_id');
        clearTimeout(hidePanelTimer);

        $acceptInfoPanel.find('.accept-info-body').html('<div style="min-width:220px;">Loading entry details...</div>');
        $acceptInfoPanel.show();
        positionAcceptInfoPanel($icon);

        if (cachedHtml) {
            $acceptInfoPanel.find('.accept-info-body').html(cachedHtml);
            positionAcceptInfoPanel($icon);
            return;
        }

        if (isEntryEdited !== 1 && isDeleted !== 1) {
            var reason = $icon.attr('data-reason');
            var reasonHtml = reason ? '<p style="margin:8px 0 4px 0;"><strong>Reason:</strong> ' + escHtml(reason) + '</p>' : '';
            var acceptInfoDefaultContent = buildRecordMetaHtml(userName, date) +
                reasonHtml + 
                '<p style="margin-bottom:0;"><strong>Note:</strong> Once approved, previous entries will be replaced with the requested entries.</p>';
            $icon.data('popoverHtml', acceptInfoDefaultContent);
            $acceptInfoPanel.find('.accept-info-body').html(acceptInfoDefaultContent);
            positionAcceptInfoPanel($icon);
            return;
        }


        $.ajax({
            url: edit_fetch_user_hours_link,
            type: 'POST',
            data: { "date": date, "uacc_id": uaccId },
            cache: false,
            success: function(returnData) {
                var fullHtml = buildComparisonPopoverContent(returnData, userName, date);
                $icon.data('popoverHtml', fullHtml);
                $acceptInfoPanel.find('.accept-info-body').html(fullHtml);
                positionAcceptInfoPanel($icon);
            },
            error: function() {
                var errorHtml = '<div>Unable to load details right now.</div>';
                $icon.data('popoverHtml', errorHtml);
                $acceptInfoPanel.find('.accept-info-body').html(errorHtml);
                positionAcceptInfoPanel($icon);
            }
        });
    });

    $(document).on('mouseleave', '.accept-info-tooltip', function() {
        scheduleHideAcceptInfoPanel();
    });

    $acceptInfoPanel.on('mouseenter', function() {
        clearTimeout(hidePanelTimer);
    }).on('mouseleave', function() {
        scheduleHideAcceptInfoPanel();
    });

    $(window).on('scroll resize', function() {
        hideAcceptInfoPanel();
    });

    $('#add_min_hours_modal').on('shown.bs.modal', function () {
    $('#user_id').select2({
        dropdownParent: $('#add_min_hours_modal'), 
        placeholder: "---Select User---",
        allowClear: true,
        width: '100%' 
    });
});

  $('input[name="day_month_needed"]').change(function(){
            if($('input[name="day_month_needed"]:checked').val() == '1'){
                $('#day_month_needed_error').hide();
                $('.day_require').slideDown();
                $('.month_require').hide();
                $('.total_time_container').show();

            }
            else if($('input[name="day_month_needed"]:checked').val() == '0'){
                $('.error_msg_log').empty().hide();
                $('#day_month_needed_error').hide();
                $('.month_require').slideDown();
                $('.day_require').hide();
                $('.total_time_container').hide();

            }
        });

        $('#add_min_hours_modal').on('shown.bs.modal', function () {
            $('#month').select2({
                dropdownParent: $('#add_min_hours_modal'),
                placeholder: "---Select Month---",
                allowClear: true,
                minimumResultsForSearch: Infinity
            });
        });
        $('#request_status2').select2({
            allowClear: true,
            placeholder: "Select Status"
        });

        function reloadWithFilters(tabNumber) {
            var $tab = $('#colored-justified-tab' + tabNumber);
            var user_account = $tab.find('select[name="user_account"]').val() || '';
            var department = $tab.find('select[name="department"]').val() || '';
            var req_view_month = $('#req_view_month' + tabNumber).val() || '';
            var monthly_hours_req = $tab.find('input[name="monthly_hours_req"]').is(':checked') ? 1 : 0;
            
            var request_status = '';
            if (tabNumber === 2) {
                request_status = $tab.find('select[name="request_status"]').val() || '';
            } else {
                // Tab 1 uses the 'approved' checkbox
                request_status = $tab.find('input[name="approved"]').is(':checked') ? 1 : 0;
            }
            
            var newUrl = "<?=base_url()?>approve_time_entries?user_account=" + encodeURIComponent(user_account) +
                         "&department=" + encodeURIComponent(department) +
                         "&req_view_month=" + encodeURIComponent(req_view_month) +
                         "&request_status=" + request_status +
                         "&monthly_hours_req=" + monthly_hours_req +
                         "&tab=" + tabNumber;
            
            window.location.href = newUrl;
        }

        // Tab listeners (Exclude bulk checkboxes from triggering a reload)
        $('#colored-justified-tab1, #colored-justified-tab2').find('select, input[type="checkbox"]').not('.bulk-row-check, [id^="select_all_tab"]').on('change', function() {
            var tabId = $(this).closest('.tab-pane').attr('id');
            var tabNumber = tabId === 'colored-justified-tab2' ? 2 : 1;
            reloadWithFilters(tabNumber);
        });

        $('#req_view_month1, #req_view_month2').on('dp.change', function() {
            var tabNumber = $(this).attr('id') === 'req_view_month2' ? 2 : 1;
            reloadWithFilters(tabNumber);
        });

        // Tab switch listener
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            var tabNumber = target === "#colored-justified-tab2" ? 2 : 1;
            
            // Only reload if the tab in the URL is different
            var urlParams = new URLSearchParams(window.location.search);
            var currentTab = urlParams.get('tab') || '1';
            if (currentTab != tabNumber) {
                reloadWithFilters(tabNumber);
            }

            // Initialize bulk bars on load
            updateBulkBar(1);
            updateBulkBar(2);
        });
    });


</script> 