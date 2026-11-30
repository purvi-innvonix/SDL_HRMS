<?php
// Created By: Chetan Kukadiya
// Date: 24-04-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$is_admin = $this->auth->is_admin();

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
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
$monthly_hours_req = $output_data['monthly_hours_req'];
$tab = $output_data['tab'];


if ($tab === '2') {
    $tab1_active = '';
    $tab2_active = 'active';
    $tab3_active = '';
} elseif ($tab === '3') {
    $tab1_active = '';
    $tab2_active = '';
    $tab3_active = 'active';
} else {
    $tab1_active = 'active';
    $tab2_active = '';
    $tab3_active = '';
}


if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];

    //Used for forgot card/ miss punch
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $child1 = $cnt_settings["child1"];
    $child_update = $cnt_settings["child_update"];

    //Used for approving time track
    $cnt1 = $cnt_settings["cnt1"];
    $cnt_child1 = $cnt_settings["cnt_child1"];
    $cnt_key1 = $cnt_settings["cnt_key1"];
    $child2 = $cnt_settings["child2"];
    $child3 = $cnt_settings["child3"];
    $child_update1 = $cnt_settings["child_update1"];

    $is_cnt_settings = TRUE;

    $post_link = $cnt["url"] . "post/";
    $put_link = $cnt["url"] . "put/";
    $delete_link = $cnt["url"] . "delete/";

    // $timesheet_export_link = $cnt["url"] . "timesheet_export/";
    $bulk_sheet_link = $cnt["url"] . "bulk_sheet_insert/";
    $forgot_card_link = $cnt["url"] . "forgot_card/";
    $misspunch_link = $cnt["url"] . "miss_punch/";
    $accept_misspunch_link = $cnt["url"] . "accept_miss_punch_request/";
    $accept_forgot_card_link = $cnt["url"] . "accept_forgot_card_request/";
    $edit_fetch_miss_punch_link = $cnt["url"] . "get_miss_punch_data/";
    $edit_fetch_forgotcard_link = $cnt["url"] . "get_forgotcard_data/";
    $edit_misspunch_link = $cnt["url"] . "edit_misspunch/";
    $edit_forgotcard_link = $cnt["url"] . "edit_forgotcard/";
    $accept_user_hours_link = $cnt["url"] . "accept_user_hours_request/";
    $edit_fetch_user_hours_link = $cnt["url"] . "get_user_hours_data/";
    $edit_user_hours_link = $cnt["url"] . "edit_user_hours/";
    $delete_forgotcard_misspunch_link = $cnt["url"] . "delete_forgotcard_misspunch_request/";
    $delete_user_hours_link = $cnt["url"] . "delete_user_hours_request/";
    $get_mispunch_comparison_data_link = $cnt["url"] . "get_mispunch_comparison_data/";
}
?>
<style type="text/css">
    .alert-important .filed_error{
        color: white;
    }
    .alert-important .filed_error:before{
        display: none;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h4><span class="text-semibold">
           <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></h4>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <?php if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <!-- <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#timesheet_export'><b><i class="icon-plus3"></i></b> Timesheet Export</a> -->
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#bulk_timesheet_modal'><b><i class="icon-plus3"></i></b> Bulk Insert Timesheet</a>
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#forgot_card_modal'><b><i class="icon-plus3"></i></b> Forgot Card</a>
                <a href="" class="btn theme-bg-color btn-labeled" data-toggle='modal' data-target='#misspunch_modal'><b><i class="icon-plus3"></i></b> Mispunch</a>
            </div>
        </div>
        <?php }?>
    </div>
</div>


<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>


<?php
$attd_data = array();
$attd_data1 = array();

$is_admin = $this->auth->is_admin();
$current_uacc_id = $current_user['uacc_id'];
$user_list = $output_data['users'];


$list = $list1 = $list2 = $list3 = array();

if (isset($output_data, $output_data['get_forgot_card_list']) && !empty($output_data['get_forgot_card_list'])) {
    $list1 = $output_data["get_forgot_card_list"];
}
if (isset($output_data, $output_data['get_miss_punch_list']) && !empty($output_data['get_miss_punch_list'])) {
    $list2 = $output_data["get_miss_punch_list"];
}
if(isset($output_data,$output_data['get_approve_time_track_list']) && !empty($output_data['get_approve_time_track_list'])){
    $list3 = $output_data['get_approve_time_track_list'];
}
$list = array_merge($list1, $list2);
// echo "<pre>";
// print_r($list);die;

if (isset($list) && !empty($list)) {

    foreach ($list as $value) {
       
        if (in_array($value['uacc_id'], array_column($attd_data, 'uacc_id'))) {
        
            $found_key = array_search($value['uacc_id'], array_column($attd_data, 'uacc_id'));
            // check uacc_id exists in main array
            if ($found_key !== false) {
                $datas = $attd_data[$found_key]['date'];
                // check date is exists in main array
                if (in_array($value['date'], array_column($datas, 'date'))) {
                    // if date exists in main array then push in out time in this date
                    $found_dt_key = array_search($value['date'], array_column($datas, 'date'));
                  
                    if ($found_dt_key !== false) {
                        $attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];

                        $total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
                        if ($total_time != null) {
                            // sum of total_in_out time
                            $in_out_total = sum_of_multiple_time([$total_time, $value['total_time']]);
                            $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
                        }
                    }
                } else {
                    // if date is not same then push below array into main array
                    $attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'type' => $value['type'],'approved_by_name' => $value['approved_by_name'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
                }
            }
        } else {
            // if uacc_id is not exists then push this array below main array
            $attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'type' => $value['type'],'approved_by_name' => $value['approved_by_name'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
        }
    }
    $is_success = true;
}

if (isset($list3) && !empty($list3)) {
    foreach ($list3 as $value) {
   
        $uacc_id = $value['uacc_id'];
        $date = $value['date'];
        $in_time = $value['first_in_time'];
        $out_time = $value['last_out_time'];
        $total_time = $value['total_time'];

        $existing_uacc_index = array_search($uacc_id, array_column($attd_data1, 'uacc_id'));

        if ($existing_uacc_index !== false) {
            // uacc_id found
            $date_array = $attd_data1[$existing_uacc_index]['date'];
            if(in_array($date, array_column($date_array, 'date'))) {
                $existing_date_index = array_search($date, array_column($date_array, 'date'));
                if($existing_date_index !== false) {
                    $attd_data1[$existing_uacc_index]['date'][$existing_date_index]['in_out'][] = [
                        'date' => $date,
                        'in_time' => $in_time,
                        'out_time' => $out_time,
                        'total_time' => $total_time
                    ];
                    $total_time = $attd_data1[$existing_uacc_index]['date'][$existing_date_index]['in_out_total'];
                    if($total_time != null) {
                        // sum of total_in_out time
                        $in_out_total = sum_of_multiple_time([$total_time, $value['total_time']]);
                        $attd_data1[$existing_uacc_index]['date'][$existing_date_index]['in_out_total'] = $in_out_total;                    
                    }
                }
               
            } else {
                $attd_data1[$existing_uacc_index]['date'][] = [
                    'date' => $date,
                    'status' => $value['status'],
                    'type' => $value['type'],
                    'approved_by_name' => $value['approved_by_name'],
                    'approved_date' => $value['approved_date'],
                    'added_by' => $value['added_by_name'],
                    'in_out_total' => $total_time,
                    'is_entry_edited' => $value['is_entry_edited'],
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
            $attd_data1[] = [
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

// foreach ($attd_data as $key => $value) {
//  if ($value['uacc_id'] == $current_uacc_id) {
//      $key_skip = $key;
//  }
// }
// print_r($key_skip);
?>
<div class="row">
    <div class="clearfix"></div>
    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
            <li class="<?php echo $tab1_active; ?>"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-credit-card position-left"></i>Forgot Card</a></li>
            <li class="<?php echo $tab2_active; ?>"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-align-left position-left"></i>Mispunch</a></li>
         <li class="<?php echo $tab3_active; ?>"><a href="#colored-justified-tab3" data-toggle="tab"><i class="icon-alarm-check position-left"></i>Approve Time Track</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane <?php echo $tab1_active; ?>" id="colored-justified-tab1">
                <div class="panel-heading padding-tb-0">
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        
                                        <input type="hidden" name="view" value="monthly">
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="user_account">User Account:</label>
                                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                                <option selected>All</option>
                                                <?php
                                                if (isset($user_list) && !empty($user_list)) {
                                                    foreach ($user_list as $user) {
                                                        echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                                    }
                                                }?>
                                            </select>
                                        </div>
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                        ?>
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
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
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month">Month:</label>
                                            <input type="text" class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="less_avg_hour">Approved:</label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                              <input type="checkbox" name="approved" id="approved" value="1" <?php echo ((isset($approved) && $approved == 1) ? 'checked' : ''); ?>>
                                              <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <input type="hidden" name="tab" value="1">
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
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
                <div class="in-out-times">

                <div class="x_content">
                    <div class="accordion title" role="tablist" aria-multiselectable="true">
                        <div class="panel">
                            <div class="panel-title border">
                                <span class="icon"> &nbsp;</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2">Employee Name</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Date</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">First In</span>
                                <span class="col-lg-1 col-md-1 col-sm-1 col-xs-1 ">Last Out</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Approved/Rejected By</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Avg Hours</span>
                            </div>
                        </div>
                    </div>

                                <?php
                                $no = 0;
                                if (isset($attd_data) && !empty($attd_data)) {
                                    foreach ($attd_data as $attd) {
                                        $in_out_avg = array();
                                        if (isset($attd['date']) && !empty($attd['date'])) {
                                            foreach ($attd['date'] as $date) {
                                                $edit_str = $delete_str = $view_str = NULL;
                                                $uacc_id = $attd['uacc_id'];
                                                $user_name = $attd['user_name'];
                                                $adate = date('d-m-Y', strtotime($date['date']));
                                                $type = $date['type'];
                                                $approved_by = $date['approved_by_name'];
                                                $status = $date['status'];
                                                $in_out_total = $date['in_out_total'];
                                                if ($type == 2) {
                                                    continue;
                                                }

                if (isset($date['in_out']) && !empty($date['in_out'])) {
                    $in_out_count = count($date['in_out']) - 1;
                    $in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
                    $out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
                    if ($in_out_count > 0) {
                        $out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
                    }
                }
                ?>
                            <div class="accordion" id="accordions<?=$no?>" role="tablist" aria-multiselectable="true">
                                <div class="panel">
                                    <div class="panel-title">
                                        <span class="icon"><a class="panel-heading collapsed theme-color" role="tab" id="headingOne1" data-toggle="collapse" data-parent="#accordions<?=$no?>" href="#collapses<?=$no?>" aria-expanded="true" aria-controls="collapse">
                                            <i class="icon-arrow-right22"></i>
                                        </a></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=ucwords($user_name)?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$adate?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$in_time?></span>
                                        <span class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><?=$out_time?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$approved_by?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$in_out_total?>&nbsp;&nbsp;
                                            <?php
                                            $has_update_rights = $this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]);
                                            if ($type == 2 && $status == 0 && ($is_admin || $has_update_rights) && ($current_uacc_id != $uacc_id)) {?>
                                                <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-misspunch" title="Accept miss punch request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#accept_misspunch_modal' data-id="accordions<?=$no?>"></i></a>
                                            <?php }?>
                                            <?php if ($type == 1 && $status == 0) {
                                                if ($is_admin || $has_update_rights || ($current_uacc_id == $uacc_id)) { ?>
                                                    <?php if (($is_admin || $has_update_rights) && ($current_uacc_id != $uacc_id)) { ?>
                                                        <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-forgotcard" title="Accept forgot card request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#accept_forgotcard_modal' data-id="accordions<?=$no?>"></i></a>
                                                    <?php } ?>
                                                    <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_forgotcard_modal" title="Edit forgot card request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_forgotcard_modal' data-id="accordions1<?=$no?>"></i></a>
                                                    <?php if (($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) || ($current_uacc_id == $uacc_id)) { ?>
                                                        <a href="javascript:;"><i class="icon-bin text-danger font-lg delete_forgotcard_modal" title="Delete forgot card request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#delete_forgotcard_modal' data-id="accordions1<?=$no?>"></i></a>
                                                    <?php } ?>
                                                <?php }
                                            }
                                            if ($is_admin && $status == 1) {?>
                                            <!-- this is displaying -->
                                            <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_forgotcard_modal" title="Edit forgot card request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_forgotcard_modal' data-id="accordions1<?=$no?>"></i></a>
                                            <?php } ?>
                                        </span>
                                    </div>

                                    <div id="collapses<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="true">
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
                                                            <td><?=$time['in_time']?></td>
                                                            <td><?=$time['out_time']?></td>
                                                            <td><?=$time['total_time']?></td>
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
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        
                                        <input type="hidden" name="view" value="monthly">
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="user_account">User Account:</label>
                                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                                <option selected>All</option>
                                                <?php
                                                if (isset($user_list) && !empty($user_list)) {
                                                    foreach ($user_list as $user) {
                                                        echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                                    }
                                                }?>
                                            </select>
                                        </div>
                                        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                            ?>
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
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
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month">Month:</label>
                                            <input type="text" class="form-control has-required" id="req_view_month2" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="less_avg_hour">Approved:</label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                              <input type="checkbox" name="approved" id="approved" value="1" <?php echo ((isset($approved) && $approved == 1) ? 'checked' : ''); ?>>
                                              <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <input type="hidden" name="tab" value="2">
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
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
                <div class="in-out-times">
                <div class="x_content">
                    <div class="accordion title" role="tablist" aria-multiselectable="true">
                        <div class="panel">
                            <div class="panel-title border">
                                <span class="icon"> &nbsp;</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2">Employee Name</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Date</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">First In</span>
                                <span class="col-lg-1 col-md-1 col-sm-1 col-xs-1 ">Last Out</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Approved/Rejected By</span>
                                <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Avg Hours</span>
                            </div>
                        </div>
                    </div>

                                <?php
                    $no = 0;
                    if (isset($attd_data) && !empty($attd_data)) {
                        foreach ($attd_data as $attd) {
                            $in_out_avg = array();
                            if (isset($attd['date']) && !empty($attd['date'])) {
                                foreach ($attd['date'] as $date) {
                                    $edit_str = $delete_str = $view_str = NULL;
                                    $uacc_id = $attd['uacc_id'];
                                    $user_name = $attd['user_name'];
                                    $adate = date('d-m-Y', strtotime($date['date']));
                                    $type = $date['type'];
                                    $approved_by = $date['approved_by_name'];
                                    $status = $date['status'];
                                    $in_out_total = $date['in_out_total'];
                                    if ($type == 1) {
                                        continue;
                                    }

                                    if (isset($date['in_out']) && !empty($date['in_out'])) {
                                        $in_out_count = count($date['in_out']) - 1;
                                        $in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
                                        $out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
                                        if ($in_out_count > 0) {
                                            $out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
                                        }
                                    }
                                    ?>
                            <div class="accordion" id="accordions1_<?=$no?>" role="tablist" aria-multiselectable="true">
                                <div class="panel">
                                    <div class="panel-title">
                                        <span class="icon"><a class="panel-heading collapsed theme-color" role="tab" id="heading_<?=$no?>" data-toggle="collapse" data-parent="#accordions1_<?=$no?>" href="#collapse_<?=$no?>" aria-expanded="false" aria-controls="collapse_<?=$no?>">
                                            <i class="icon-arrow-right22"></i>
                                        </a></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=ucwords($user_name)?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$adate?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$in_time?></span>
                                        <span class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><?=$out_time?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$approved_by?></span>
                                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><?=$in_out_total?>&nbsp;&nbsp;
                                            <?php          
                                                                                        $has_update_rights = $this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]);
                                   $has_update_rights = $this->auth->is_privileged($child_update["privilege_key"], $child_update["privilege_require"]);
if ($type == 2 && $status == 0) {
                                                
if ($is_admin || $has_update_rights || ($current_uacc_id == $uacc_id)) { ?>
                                                    <?php if (($is_admin || $has_update_rights) && ($current_uacc_id != $uacc_id)) { ?>
                                                        <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-misspunch" title="Accept miss punch request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#accept_misspunch_modal' data-id="accordions1<?=$no?>"></i></a>
                                                    <?php } ?>
                                                    <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_misspunch_modal" title="Edit miss punch request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_misspunch_modal' data-id="accordions1<?=$no?>"></i></a>
                                                    <a href="javascript:;"><i class="icon-bin text-danger font-lg delete_misspunch_modal" title="Delete miss punch request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#delete_misspunch_modal' data-id="accordions1<?=$no?>"></i></a>
                                                <?php }
                                            }
                                            if ($is_admin && $status == 1) {?>
                                                <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_misspunch_modal" title="Edit miss punch request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_misspunch_modal' data-id="accordions1<?=$no?>"></i></a>
                                                <?php }?>
                                        </span>
                                    </div>

                                    <div id="collapse_<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_<?=$no?>">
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
                                                            <td><?=$time['in_time']?></td>
                                                            <td><?=$time['out_time']?></td>
                                                            <td><?=$time['total_time']?></td>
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
            </div><!-- here -->
      
            <div class="tab-pane <?php echo $tab3_active; ?>" id="colored-justified-tab3">
                <div class="panel-heading padding-tb-0">
                    <ul class="nav">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
                            <div class="salary_generate_div">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group" style="margin-bottom: 0;">
                                        
                                        <input type="hidden" name="view" value="monthly">
                                        <?php if($is_admin || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update"))){?>
                                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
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
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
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
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="req_view_month">Month:</label>
                                            <input type="text" class="form-control has-required" id="req_view_month3" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                                        </div>
                                        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="less_avg_hour">Approved:</label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                              <input type="checkbox" name="approved" id="approved" value="1" <?php echo ((isset($approved) && $approved == 1) ? 'checked' : ''); ?>>
                                              <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12" >
                                            <label class="control-label" for="monthly_hours_req">Show Monthly Request: </label>
                                            <div class="clearfix"></div>
                                            <label class="switch">
                                                <input type="checkbox" name="monthly_hours_req" id="monthly_hours_req"                           
                                                value="1" <?php echo ((isset($monthly_hours_req) && $monthly_hours_req == 1) ? 'checked' : ''); ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </div>
                                        <input type="hidden" name="tab" value="3">  
                                        <!-- <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label">&nbsp;</label>
                                            <div class="clearfix"></div>
                                            <button type="submit" class="btn btn-primary" >View</button>
                                        </div> -->

                                       
                                        <span 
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
                                        </span>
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
                            
                            <div class="panel-title border">
                                <span class="icon" style="width: 5%;"> &nbsp;</span>
                                <span class="col-md-2 col-sm-2 col-xs-2" style="width: 13%;">Employee Name</span>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;">Date</span>
                                <?php }?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;">First In</span>
                                <?php } ?>
                                <?php if ($monthly_hours_req == 0){ ?>
                                    <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;">Last Out</span>
                                <?php } ?>
                                <!-- <span class="col-lg-1 col-md-1 col-sm-1 col-xs-1 ">Avg Hours</span> -->
                                <span class="col-md-1 col-sm-1 col-xs-1" style="width: 14%;">Added By</span>
                                <span class="col-md-2 col-sm-2 col-xs-2" style="width: 14%;">Approved By</span>
                                <span class="col-md-2 col-sm-2 col-xs-2" style="width: 12%;">Approved Date</span>
                                <span class="col-md-1 col-sm-1 col-xs-1" style="width: 12%;">Avg Hours</span>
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
                            <div class="accordion" id="accordion_tab3_<?=$no?>" role="tablist" aria-multiselectable="true">
                                <div class="panel">
                                    <div class="panel-title" <?php if($is_entry_edited == 1) { echo 'style="background-color: rgb(95, 158, 160); color: white;"'; } ?>>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                        <span class="icon" style="width: 5%;"><a class="panel-heading collapsed theme-color"
                                            <?php if($is_entry_edited == 1) { echo 'style="background-color: transparent; color: white;"'; } ?>
                                            role="tab"
                                            id="heading_tab3_<?=$no?>"
                                            data-toggle="collapse"
                                            data-parent="#accordion_tab3_<?=$no?>"
                                            href="#collapse_tab3_<?=$no?>"
                                            aria-expanded="false"
                                            aria-controls="collapse_tab3_<?=$no?>">
                                            <i class="icon-arrow-right22"></i>
                                        </a></span>
                                        <?php }else{?>
                                            <span class="icon" style="width: 5%;"></span>
                                        <?php }?>

                                        <span class="col-md-2 col-sm-2 col-xs-2" style="width: 13%;"><?= ucwords($user_name ?? '') ?></span>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;"><?= $adate ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;"><?= $in_time ?? '' ?></span>
                                        <?php }?>
                                        <?php if ($monthly_hours_req == 0){ ?>
                                            <span class="col-md-1 col-sm-1 col-xs-1" style="width: 10%;"><?= $out_time ?? '' ?></span>
                                        <?php }?>
                                        <span class="col-md-1 col-sm-1 col-xs-1" style="width: 14%;"><?= $added_by ?? '' ?></span>
                                        <span class="col-md-2 col-sm-2 col-xs-2" style="width: 14%;"><?= $approved_by ?? '' ?></span>
                                        <span class="col-md-2 col-sm-2 col-xs-2" style="width: 12%;"><?= $approved_date ?? '' ?></span>
                                        <span class="col-md-1 col-sm-1 col-xs-1" style="width: 12%;"><?= $in_out_total ?? '' ?>
                                         <?php if ($status == 0) {
                                            
                                            if ($is_admin || ($current_uacc_id != $uacc_id) && ($this->auth->is_privileged($cnt1["privilege_key"], $this->load->get_var("can_update")))) {
                                                ?>
                                                <a href="javascript:;"><i class="icon-user-check theme-color font-lg accept-user-hours" <?php if($is_entry_edited == 1) { echo 'style="color: white !important;"'; } ?> title="Accept time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#accept_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php if ($monthly_hours_req == 0){
                                                    if($is_entry_edited == 0) { ?>
                                                        <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                    <?php }
                                                }?>
                                                <a href="javascript:;"><i class="icon-bin text-danger font-lg delete_user_hours_modal" title="Reject time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#delete_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php }}
                                                ?>
                                                
                                            <?php if($is_admin && $status == 1 && $monthly_hours_req == 0) {?>
                                                <a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit_user_hours_modal" <?php if($is_entry_edited == 1) { echo 'style="color: white !important;"'; } ?> title="Edit time track request" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_user_hours_modal' data-id="accordions2<?=$no?>"></i></a>
                                                <?php }?>
                                        </span>
                                    </div>

                                    <div id="collapse_tab3_<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_tab3_<?=$no?>">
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

<!-- Timesheet export modal -->
<!-- <div class="modal fade" role="dialog" id="timesheet_export"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Timesheet Export</h4>
            </div>
            <div class="modal-body">
                <form action="<?php //echo $timesheet_export_link; ?>" method="post" class="form-horizontal" id="timesheet_form">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="bult_timesheet_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-lg-12">
                            <label class="control-label" for="">User Account:<span>*</span></label>
                            <select class="select2_group select form-control uacc_id has-required" name="time_uacc_id" id="time_uacc_id" data-placeholder="Users">
                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                            <?php
                            if (isset($display_user_list) && !empty($display_user_list)) {
                                $get_current_user_index = array_search($current_uacc_id, array_column($display_user_list, 'uacc_id'));
                                if(!$admin){
                                    unset($display_user_list[$get_current_user_index]);
                                }
                                foreach ($display_user_list as $user) {
                                    echo "<option value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                }
                            }?>
                            </select>
                            <?php echo form_error('time_uacc_id'); ?>
                        </div>
                        <div class="form-group col-lg-12">
                            <label class="control-label">Month:<span>*</span></label>
                            <input type="text" class="form-control dates" id="timetrack_month" name="timetrack_month" value="" placeholder="MM-YYYY" autocomplete="off">
                            <?php echo form_error('timetrack_month'); ?>
                        </div>
                        
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Export</button>
            </div>
            </form>
        </div>
    </div>
</div> -->
<!-- /.modal -->
<!-- Timetrack Modal End -->

<div class="modal fade" role="dialog" id="bulk_timesheet_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Bulk Timesheet</h4>
            </div>
            <div class="modal-body">
                <form action="<?php //echo $bulk_sheet_link; ?>" method="post" class="form-horizontal" id="bulk_timesheet_form" enctype="multipart/form-data">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="bult_timesheet_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-lg-12">
                            <label class="control-label" for="">User Account:<span>*</span></label>
                            <select class="select2_group select form-control uacc_id has-required" name="bulk_uacc_id" id="bulk_uacc_id" data-placeholder="Users">
                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                            <?php
                            if (isset($display_user_list) && !empty($display_user_list)) {
                                $get_current_user_index = array_search($current_uacc_id, array_column($display_user_list, 'uacc_id'));
                                if(!$admin){
                                    unset($display_user_list[$get_current_user_index]);
                                }
                                foreach ($display_user_list as $user) {
                                    echo "<option value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                }
                            }?>
                            </select>
                            <?php echo form_error('bulk_uacc_id'); ?>
                        </div>
                        <div class="form-group col-lg-12">
                            <label class="control-label">Month:<span>*</span></label>
                            <input type="text" class="form-control dates" id="bulk_month" name="bulk_month" value="" placeholder="MM-YYYY" autocomplete="off">
                            <?php echo form_error('bulk_month'); ?>
                        </div>
                        <div class="form-group col-lg-12">
                            <label class="control-label">CSV:<span>*</span></label>
                            <input type="file" name="bulk_csv_file" id="bulk_csv_file" value="" />
                            <?php echo form_error('bulk_csv_file'); ?>
                        </div>
                        
                    </div>
                <!-- </form> -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary confirm" >Submit</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /. End modal div -->

<div class="modal fade" role="dialog" id="forgot_card_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Forgot Card</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $forgot_card_link; ?>" class="form-horizontal" id="forgot_card_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="forgot_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group col-lg-12">
                            <label class="control-label" for="">User Account</label>
                            <select class="select2_group select form-control uacc_id has-required" name="uacc_id" id="uacc_id">
                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                            <?php
                                if (isset($display_user_list) && !empty($display_user_list)) {
                                    $get_current_user_index = array_search($current_uacc_id, array_column($display_user_list, 'uacc_id'));
                                    if(!$admin){
                                        unset($display_user_list[$get_current_user_index]);
                                    }
                                    foreach ($display_user_list as $user) {
                                        echo "<option value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                    }
                                }
                            ?>
                            </select>
                            <?php echo form_error('uacc_id'); ?>
                        </div>
                        <div class="form-group col-lg-12">
                            <label class="control-label">Date</label>
                            <input type="text" class="form-control dates" id="forgot_date" name="forgot_date" value="" placeholder="Date" autocomplete="off">
                        </div>
                        <div class="in-out-time form-group col-lg-12">
                            <div class="row  in-out-time-inner form-group">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">IN Time</label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time</label>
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
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">00:00</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" role="dialog" id="misspunch_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Request for Mispunch</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $misspunch_link; ?>" class="form-horizontal" id="misspunch_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="misspunch_msg_log" style="display: none;">
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label" for="">User Account</label>
                            <select class="select2_group select form-control uacc_id has-required" name="uacc_id" id="uacc_id">
                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                            <?php
                                if (isset($display_user_list) && !empty($display_user_list)) {
                                    $get_current_user_index = array_search($current_uacc_id, array_column($display_user_list, 'uacc_id'));
                                    if(!$admin){
                                        unset($display_user_list[$get_current_user_index]);
                                    }
                                    foreach ($display_user_list as $user) {                                        
                                        echo "<option value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                                    }
                                }
                            ?>
                            </select>
                            <?php echo form_error('uacc_id'); ?>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Date</label>
                            <input type="text" class="form-control dates" id="misspunch_date" name="misspunch_date" value="" placeholder="Date">
                        </div>
                        <div class="in-out-time">
                            <div class="row form-group in-out-time-inner">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">IN Time</label>
                                    <input type="text" class="form-control in_time in-out" name="in_out[1][in]" value="" placeholder="IN Time">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="control-label">OUT Time</label>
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
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>  <label class="all_total_time" style="margin-right: 50px;">00:00</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="accept_misspunch_modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Accept mispunch request</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12 error_msg_log" style="display: none;">
                </div>
                
                                <p class="text-semibold font-size-lg" style="font-size: 14px;">Please compare the below-listed previous and requested entries before proceeding.
Do you want to approve this mispunch request?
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

                <p class="text-semibold mt-15" style="font-size: 12px;margin-bottom: 0px;">
                    <strong>Note:</strong> Once approved, previous entries will be replaced with the requested entries.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Accept</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="accept_user_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Accept time track request</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12 error_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to accept time track request ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Accept</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="accept_forgotcard_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Accept forgot card request</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12 error_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to accept forgot card request</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Accept</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" role="dialog" id="edit_misspunch_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit Mispunch</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $edit_misspunch_link; ?>" class="form-horizontal" id="misspunch_edit_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="edit_misspunch_msg_log" style="display: none;">
                    </div>

                    <input type="hidden" name="edit_uacc_id" class="uacc_id" id="edit_uacc_id">
                    <input type="hidden" name="edit_misspunch_date" class="dates" id="edit_misspunch_date">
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

<!-- <div class="modal fade" role="dialog" id="approve_user_hours_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Already Hours Exists</h4>
            </div>
            <div class="modal-body">
                <div class="modal-body">
                    <p> Average hours have already been entered for this employee. Do you want to update them?</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Save</button>
            </div>
        </div>
    </div>
</div> -->
<div class="modal fade" role="dialog" id="edit_forgotcard_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Edit Forgot Card</h4>
            </div>
            <div class="modal-body">
                <form action="<?php echo $edit_forgotcard_link; ?>" class="form-horizontal" id="forgotcard_edit_form" method="get" accept-charset="utf-8">
                    <div class="col-md-12 error_msg_log alert alert-danger no-border" id="edit_forgot_msg_log" style="display: none;">
                    </div>
                    <input type="hidden" name="edit_forgot_uacc_id" class="uacc_id" id="edit_forgot_uacc_id">
                    <input type="hidden" name="edit_forgot_old_date" id="edit_forgot_old_date">
                    <div class="form-group">
                        <label class="control-label">Date</label>
                        <input type="text" class="form-control dates" id="edit_forgot_date" name="edit_forgot_date" value="" placeholder="Date">
                    </div>
                    <div class="col-md-12">
                        <div class="in-out-time">

                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <label>Total Time:  </label>   <label class="all_total_time" style="margin-right: 46px;">Display Total Time</label>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Save</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="delete_forgotcard_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete forgot card request?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="delete_misspunch_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete mispunch request?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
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
<script >
    var accept_misspunch_link = "<?=$accept_misspunch_link?>";
    var accept_forgot_card_link = "<?=$accept_forgot_card_link?>";
    var accept_user_hours_link = "<?=$accept_user_hours_link?>";

    var edit_fetch_miss_punch_link = "<?=$edit_fetch_miss_punch_link?>";
    var edit_fetch_forgot_link = "<?=$edit_fetch_forgotcard_link?>";
    var edit_fetch_user_hours_link = "<?=$edit_fetch_user_hours_link?>";

    var delete_forgotcard_misspunch_link = "<?=$delete_forgotcard_misspunch_link?>";
    var delete_user_hours_link = "<?=$delete_user_hours_link?>";
    var get_mispunch_comparison_data_link = "<?=$get_mispunch_comparison_data_link?>";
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
        
        //display current, previous and next month in bulk insert
        /*var get_date = new Date();
        var get_year = get_date.getFullYear();
        var get_month = get_date.getMonth();
        $("#bulk_month").datetimepicker({
            format: 'MM-YYYY',
            minDate: new Date(get_year, get_month-1, '01'),
            maxDate: new Date(get_year, get_month+1, '31'),
        });*/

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
        $('#bulk_timesheet_modal').on('hidden.bs.modal', function () {
            $("#bulk_timesheet_modal #bulk_timesheet_form")[0].reset();
            $("#bulk_timesheet_modal #bulk_uacc_id").val('').change();;
            //$("#bulk_timesheet_modal #bulk_month").val('');
            $("#bulk_timesheet_modal #bulk_uacc_id-error").remove();
            $("#bulk_timesheet_modal #bulk_month-error").remove();
            $("#bulk_timesheet_modal #bulk_csv_file-error").remove();
            $("#bulk_timesheet_modal #bulk_csv_file").removeClass("error");
        });
        $('#forgot_card_modal').on('hidden.bs.modal', function () {
            $("#forgot_card_modal #uacc_id").val('').change();
            $("#forgot_card_modal #forgot_date").val('');
            $('#forgot_card_modal .in-out-time input').val('');
            $('#forgot_card_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#forgot_card_modal .error_msg_log").empty().html('').hide();
            $("#forgot_card_modal .total_time_display").html('00:00');
            $("#forgot_card_modal .all_total_time").html('00:00');
            inoutcount = 2;
        });
        $('#misspunch_modal').on('hidden.bs.modal', function () {
            misspunch_date = null;
            $("#misspunch_modal #uacc_id").val('').change();;
            $("#misspunch_modal #misspunch_date").val('');
            $('#misspunch_modal .in-out-time input').val('');
            $('#misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#misspunch_modal .error_msg_log").empty().html('').hide();
            $("#misspunch_modal .total_time_display").html('00:00');
             $("#misspunch_modal .all_total_time").html('00:00');
            inoutcount = 2;
        });
        $('#edit_misspunch_modal').on('hidden.bs.modal', function () {
            $("#edit_misspunch_modal #edit_uacc_id").val('').change();
            $("#edit_misspunch_modal #edit_misspunch_date").val('');
            $('#edit_misspunch_modal .in-out-time input').val('');
            $('#edit_misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#edit_misspunch_modal .error_msg_log").empty().html('').hide();
            $("#edit_misspunch_modal .total_time_display").html('00:00');
            inoutcount = 0;
        });
        $('#edit_forgotcard_modal').on('hidden.bs.modal', function () {
           // forgot_card_date = null;
            $("#edit_forgotcard_modal #edit_forgot_uacc_id").val('').change();;
            $("#edit_forgotcard_modal #edit_forgot_date").val('');
            $("#edit_forgotcard_modal #edit_forgot_old_date").val('');
            $('#edit_forgotcard_modal .in-out-time input').val('');
            $('#edit_forgotcard_modal .in-out-time .in-out-time-inner:not(:first)').remove();
            $("#edit_forgotcard_modal .error_msg_log").empty().html('').hide();
            $("#edit_forgotcard_modal .total_time_display").html('00:00');
            inoutcount = 0;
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
        $(document).on('click','#forgot_card_modal .confirm',function(){
            var url = $("#forgot_card_form").attr('action');
            var data = $('#forgot_card_form').serialize();
            var block_el = $("#forgot_card_modal");
            if(check_in_out_val('#forgot_card_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#forgot_card_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $("#forgot_card_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#forgot_card_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".send-misspunch", function () {
            $this = $(this);
            var data = $this.attr("data-date");
            if (typeof data != "undefined" && data != null && data.length > 0){
                misspunch_date = data;
                $("#misspunch_modal #misspunch_date").val(data);
                $("#misspunch_modal").modal({show: true});
            } else {
                misspunch_date = null;
            }
        });

        $(document).on('click','#misspunch_modal .confirm',function(){
            var url = $("#misspunch_form").attr('action');
            var data = $('#misspunch_form').serialize();

            if (check_in_out_val('#misspunch_modal'))
                {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                        if(response != ""){
                            if(response.is_success == false){
                                $("#misspunch_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $("#misspunch_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#misspunch_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".accept-misspunch", function () {
            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            var id = $this.attr("data-id");
            if (typeof date != "undefined" && date != null && date.length > 0 && typeof uacc_id != "undefined" && uacc_id != null && uacc_id.length > 0){
                request_date = date;
                request_uacc_id = uacc_id;
                request_id = id;

                // Load Comparison Data
                $("#old_mispunch_table tbody").html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');
                $("#new_mispunch_table tbody").html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');

                $.ajax({
                    url: get_mispunch_comparison_data_link,
                    type: 'POST',
                    data: { date: date, uacc_id: uacc_id },
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.is_success) {
                            var old_html = '';
                            if(response.old_entries && response.old_entries.length > 0) {
                                $.each(response.old_entries, function(i, item) {
                                    old_html += '<tr><td>'+item.in_time+'</td><td>'+item.out_time+'</td><td>'+item.total_time+'</td></tr>';
                                });
                            } else {
                                old_html = '<tr><td colspan="3" class="text-center text-muted">No records found</td></tr>';
                            }
                            $("#old_mispunch_table tbody").html(old_html);
                            $("#old_mispunch_table .old-total-hours").text(response.old_total_hours);

                            var new_html = '';
                            if(response.new_entries && response.new_entries.length > 0) {
                                $.each(response.new_entries, function(i, item) {
                                    new_html += '<tr><td>'+item.in_time+'</td><td>'+item.out_time+'</td><td>'+item.total_time+'</td></tr>';
                                });
                            } else {
                                new_html = '<tr><td colspan="3" class="text-center text-muted">No records found</td></tr>';
                            }
                            $("#new_mispunch_table tbody").html(new_html);
                            $("#new_mispunch_table .new-total-hours").text(response.new_total_hours);
                        } else {
                            var msg = (response && response.message) ? response.message : "Error loading data";
                            $("#old_mispunch_table tbody").html('<tr><td colspan="3" class="text-center text-danger">'+msg+'</td></tr>');
                            $("#new_mispunch_table tbody").html('<tr><td colspan="3" class="text-center text-danger">'+msg+'</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: ", status, error);
                        $("#old_mispunch_table tbody").html('<tr><td colspan="3" class="text-center text-danger">Server Error ('+status+')</td></tr>');
                        $("#new_mispunch_table tbody").html('<tr><td colspan="3" class="text-center text-danger">Server Error ('+status+')</td></tr>');
                    }
                });

            }else{
                request_date = null;
                request_uacc_id = null;
                request_id = null;
            }
        });
        $(document).on("click",".accept-user-hours",function(){
            $this = $(this);
            var date = $this.attr("data-date");
            var uacc_id = $this.attr("data-uacc_id");
            var id = $this.attr("data-id");
            // var user_id = $this.attr("data-user_id");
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
        $(document).on("click", "#accept_misspunch_modal .confirm", function () {
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){
                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                };
                $.ajax({
                    url: accept_misspunch_link,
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
                            $("#accept_misspunch_modal").modal('hide');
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

        // $(document).on("click", "#approve_user_hours_modal .confirm", function () {
        //     if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){
        //         var post_data = {
        //             "date": request_date,
        //             "uacc_id": request_uacc_id,
        //         };
        //         $.ajax({
        //             url: approve_user_hours_link,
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
        //                     $("#approve_user_hours_modal").modal('hide');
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

        $('#accept_misspunch_modal, #accept_forgotcard_modal, #edit_misspunch_modal, #edit_forgotcard_modal').on('hidden.bs.modal', function () {
            request_date = null;
            request_uacc_id = null;
            request_id = null;
        });

        $(document).on("click", ".accept-forgotcard", function () {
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

        $(document).on("click", "#accept_forgotcard_modal .confirm", function () {
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){
                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                };
                $.ajax({
                    url: accept_forgot_card_link,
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
                            $("#accept_forgotcard_modal").modal('hide');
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

        $(document).on("click", ".edit_misspunch_modal", function () {

            $('#misspunch_edit_form .in-out-time').html('');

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
                    url: edit_fetch_miss_punch_link,
                    type: 'POST',
                    data: edit_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        //console.log(returnData);
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){

                                $.each(returnData.return_data, function (k,v){

                                    $("#edit_uacc_id").val(v.uacc_id);
                                    $("#edit_misspunch_date").val(v.date);

                                    var cross_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                            '<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                        '</div>';

                                    var add_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+'<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>'+
                                        '</div>';

                                    if(inouteditcount == 0){
                                        btn = add_button;
                                    }else{
                                        btn = cross_button;
                                    }

                                    var in_t = v.in_time;
                                    var in_res = in_t.substring(0, 5);

                                    var out_t = v.out_time;
                                    var out_res = out_t.substring(0, 5);

                                    var total_t = v.total_time;
                                    var total_res = total_t.substring(0, 5);

                                    var Datastr = '<div class="row form-group in-out-time-inner">'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">IN Time</label>'+
                                            '<input type="text" class="form-control in_time in-out" name="in_out['+inouteditcount+'][in]" value="'+in_res+'" placeholder="IN Time">'+
                                        '</div>'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">OUT Time</label>'+
                                            '<input type="text" class="form-control out_time in-out" name="in_out['+inouteditcount+'][out]" value="'+out_res+'" placeholder="OUT Time">'+
                                        '</div>'+
                                          '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">Total Time</label>'+
                                            '<label class="form-control total_time_display">'+total_res+'</label>'+
                                        '</div>'
                                        +btn +
                                    '</div>';
                                $('#misspunch_edit_form .in-out-time').append(Datastr);
                                calculate_total_time("#edit_misspunch_modal");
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
        $(document).on('click','#edit_misspunch_modal .confirm',function(){
            var url = $("#misspunch_edit_form").attr('action');
            var data = $('#misspunch_edit_form').serialize();

            if(check_in_out_val('#edit_misspunch_modal')){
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
                                $("#edit_misspunch_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $('#misspunch_edit_form .in-out-time').html('');
                                $("#edit_misspunch_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#edit_misspunch_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".edit_forgotcard_modal", function () {

            $('#forgotcard_edit_form .in-out-time').html('');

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
                    url: edit_fetch_forgot_link,
                    type: 'POST',
                    data: edit_data,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (returnData) {
                        //console.log(returnData);
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success == true){

                                $.each(returnData.return_data, function (k,v){

                                    forgot_date = moment(v.date, "YYYY-MM-DD").format('DD/MM/YYYY');

                                    $("#edit_forgot_uacc_id").val(v.uacc_id);
                                    $("#edit_forgot_date").val(forgot_date);
                                    $("#edit_forgot_old_date").val(v.date);

                                    //console.log(forgot_date);

                                    var cross_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+
                                            '<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-danger remove-inout pull-right" title="Remove IN-OUT Time"><i class="icon-cross"></i></button>'+
                                        '</div>';

                                    var add_button =
                                        '<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">'+'<label class="control-label">&nbsp;</label>'+
                                            '<div class="clearfix"></div>'+
                                            '<button type="button" class="btn btn-primary add-inout pull-right" title="Add New IN-OUT Time"><i class="icon-plus3"></i></button>'+
                                        '</div>';

                                    if(inouteditcount == 0){
                                        btn = add_button;
                                    }else{
                                        btn = cross_button;
                                    }

                                    var in_t = v.in_time;
                                    var in_res = in_t.substring(0, 5);

                                    var out_t = v.out_time;
                                    var out_res = out_t.substring(0, 5);

                                    var total_t = v.total_time;
                                    var total_res = total_t.substring(0, 5);

                                    var Datastr = '<div class="row form-group in-out-time-inner">'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">IN Time</label>'+
                                            '<input type="text" class="form-control in_time in-out" name="in_out['+inouteditcount+'][in]" value="'+in_res+'" placeholder="IN Time">'+
                                        '</div>'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">OUT Time</label>'+
                                            '<input type="text" class="form-control out_time in-out" name="in_out['+inouteditcount+'][out]" value="'+out_res+'" placeholder="OUT Time">'+
                                        '</div>'+
                                        '<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">'+
                                            '<label class="control-label">Total Time</label>'+
                                            '<label class="form-control total_time_display">'+total_res+'</label>'+
                                         '</div>'+btn +
                                    '</div>';
                                $('#forgotcard_edit_form .in-out-time').append(Datastr);
                                calculate_total_time("#edit_forgotcard_modal");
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

        $(document).on('click','#edit_forgotcard_modal .confirm',function(){
            var url = $("#forgotcard_edit_form").attr('action');
            var old_date = $("#edit_forgot_old_date").val();
            var data = $('#forgotcard_edit_form').serialize();

            if(check_in_out_val('#edit_forgotcard_modal')){
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data ,
                    cache: false,
                    beforeSend: function () {
                        waitingDialog.show('Please Wait...');
                    },
                    success: function (response) {
                     console.log(response);
                        if(response != ""){
                            if(response.is_success == false){
                                $("#edit_forgotcard_modal .error_msg_log").empty().html(response.msg_string).show();
                            }
                            if(response.is_success == true){
                                show_stack('success',response.msg_string);
                                $('#edit_forgotcard_modal .in-out-time').html('');
                                $("#edit_forgotcard_modal").modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 2500);
                            }
                        }
                    },
                    error: function (xhr, status, response) {
                        if (xhr.status === 422) {
                            var returnData = xhr.responseJSON;
                            $("#edit_forgotcard_modal .error_msg_log").empty().html(returnData.message);
                        }
                    },
                    complete: function () {
                        waitingDialog.hide();
                    }
                });
            }
        });

        $(document).on("click", ".delete_forgotcard_modal", function (){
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

        $(document).on("click", "#delete_forgotcard_modal .confirm", function (){
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){

                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                    "type":"1",
                };
                $.ajax({
                    url: delete_forgotcard_misspunch_link,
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
                            $("#delete_forgotcard_modal").modal('hide');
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

        $(document).on("click", ".delete_misspunch_modal", function (){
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

        $(document).on("click", "#delete_misspunch_modal .confirm", function (){
            if (typeof request_date != "undefined" && request_date != null && request_date.length > 0 && typeof request_uacc_id != "undefined" && request_uacc_id != null && request_uacc_id.length > 0){

                var post_data = {
                    "date": request_date,
                    "uacc_id": request_uacc_id,
                    "type":"2",
                };
                $.ajax({
                    url: delete_forgotcard_misspunch_link,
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
                            $("#delete_misspunch_modal").modal('hide');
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

        function check_in_out_val(modal_id){
            var is_success = true;
            var dt = new Date();
            var error_message = '';

            if($(modal_id + ' .dates').val() == ''){
                is_success = false;
                error_message += "<div class='filed_error'>Please select date</div>";
            }

            if($(modal_id + ' .uacc_id').val() == null){
                is_success = false;
                error_message += "<div class='filed_error'>Please select user account</div>";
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

//script for remove un necessary rows
$(document).on('click','.btn-labeled',function(){
    $('#forgot_card_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#edit_forgotcard_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
    $('#edit_misspunch_modal .in-out-time .in-out-time-inner:not(:first)').remove();
});
//End Script

//Bulk insert Form validation
$(function() {
    $("#bulk_timesheet_form").validate({
      rules: {
        bulk_uacc_id: "required",
        bulk_month: "required",
        bulk_csv_file: "required",
      },
      messages: {
        bulk_uacc_id: "Please select user account",
        bulk_month: "Please enter month",
        bulk_csv_file: "Please select csv file",
      },
      errorPlacement: function(error, element) {
        if(element.attr("name") == "bulk_uacc_id"){
            error.insertAfter(element.next('.select2-container'));
        }else{
            error.insertAfter(element);
        }
      },
      submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $bulk_sheet_link; ?>',
              type: 'POST',
              data:new FormData(form),
              dataType: "json",
              contentType:false,
              cache:false,
              processData:false,
              beforeSend: function () {
                  waitingDialog.show('Please Wait...');
              },
              success: function(returnData) {
                if (returnData.is_success == true) {
                    $('#bulk_timesheet_modal').modal('toggle');
                    show_stack('success',returnData.msg_string);
                    setTimeout(function () {
                        location.reload();
                    }, 2500);
                }else{
                    show_stack('error',returnData.msg_string);
                }
              },
              error: function (xhr, status, response) {
                show_stack('error',returnData.msg_string);
              },
              complete: function () {
                  waitingDialog.hide();
              }           
          });
      }
    });

    // $('body').on('click', '#timesheet_export .confirm', function() {
    //     var uacc_id = $("#time_uacc_id").val();
    //     var month = $("#timetrack_month").val();

    //     if($("#timesheet_form").valid()){
    //         var link =  "<?php echo $timesheet_export_link; ?>";
    //         var export_link = link+"?time_uacc_id="+uacc_id+"&timetrack_month="+month;
    //         location.href = export_link;
    //         $('#time_uacc_id').val(null).trigger('change');
    //         $('#timetrack_month').val("");
    //         $('#timesheet_export').modal('toggle');
    //     }
    // });

    // $("#timesheet_form").validate({
    //   rules: {
    //     time_uacc_id: "required",
    //     timetrack_month: "required",
    //   },
    //   messages: {
    //     time_uacc_id: "Please select user account",
    //     timetrack_month: "Please enter month",
    //   },
    //   errorPlacement: function(error, element) {
    //     if(element.attr("name") == "time_uacc_id"){
    //         error.insertAfter(element.next('.select2-container'));
    //     }else{
    //         error.insertAfter(element);
    //     }
    //   },
    // });

  });

  $(document).ready(function() {
        function reloadWithFilters(tabNumber) {
            var $tab = $('#colored-justified-tab' + tabNumber);
            var user_account = $tab.find('select[name="user_account"]').val() || '';
            var department = $tab.find('select[name="department"]').val() || '';
            var req_view_month = '';
            
            if (tabNumber == 3) req_view_month = $('#req_view_month3').val() || '';

            var approved = $tab.find('input[name="approved"]').is(':checked') ? 1 : 0;
            
            var newUrl = "<?=base_url()?>Forgot_card_miss_punch?user_account=" + encodeURIComponent(user_account) +
                         "&department=" + encodeURIComponent(department) +
                         "&req_view_month=" + encodeURIComponent(req_view_month) +
                         "&approved=" + approved +
                         "&tab=" + tabNumber;
            
            if (tabNumber == 3) {
                var monthly_hours_req = $tab.find('#monthly_hours_req').is(':checked') ? 1 : 0;
                newUrl += "&monthly_hours_req=" + monthly_hours_req;
            }
            
            window.location.href = newUrl;
        }

        // Tab 3 listeners only
        $('#colored-justified-tab3').find('select, input[type="checkbox"]').on('change', function() {
            reloadWithFilters(3);
        });
        $('#req_view_month3').on('dp.change', function() {
            reloadWithFilters(3);
        });
    });


</script>