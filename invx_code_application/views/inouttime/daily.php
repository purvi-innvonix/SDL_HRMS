<style type="text/css" media="screen">
.in-out-times .accordion.no-break .panel >:first-child a,
.in-out-times .accordion.no-break .panel-title {
  color: #fff;
  background-color: rgb(95, 158, 160);
}
.in-out-times .accordion.no-break .panel-title .theme-color {
  color: #fff !important;
}
.in-out-times .accordion.pending-edit .panel >:first-child a,
.in-out-times .accordion.pending-edit .panel-title {
  color: #fff;
  background-color: #ffae94;
}
.in-out-times .accordion.pending-edit .panel-title .theme-color {
  color: #fff !important;
}
</style>
<style>
#daily-pagination .paginate_button {display:inline-block;padding:6px 12px;margin:0 2px;text-decoration:none;color:#333;background:#f5f5f5;border:1px solid #ddd;border-radius:4px;min-width:30px;text-align:center;font-size:13px}
#daily-pagination .paginate_button.current {background:#2196F3!important;color:#fff!important;border-color:#2196F3!important}
#daily-pagination .paginate_button.disabled {color:#ccc;border-color:#ccc;background:#f5f5f5;cursor:not-allowed}
#daily-pagination .paginate_button:hover:not(.disabled):not(.current) {background:#e0e0e0;border-color:#999}
#daily-pagination .ellipsis {display:inline-block;padding:6px 8px;margin:0 2px;color:#666}
#daily-info {font-size:13px;color:#666;margin-top:10px;float:left}
#daily-pagination {float:right;margin-top:10px}
</style>
<?php
// Created By: Chetan Kukadiya
// Date: 27-04-2018

$attd_data = array();
$req_view_from_date = $req_view_to_date = $user_account = $department = null;
$is_admin = $this->auth->is_admin();
$current_uacc_id = $current_user['uacc_id'];
$user_list = get_user_active_short_list();
$department_list = get_department_list();

$req_view_from_date = $output_data['req_view_from_date'];
$req_view_to_date = $output_data['req_view_to_date'];
$user_account = $output_data['user_account'];
$department = $output_data['department'];

// Pagination variables
$pagination_limit = 20;
$pagination_offset = $this->input->get('offset') ? $this->input->get('offset') : 0;

$in_out_total_avgd = "00:00:00";
$present_day = 0;

if (isset($output_data, $output_data['get_list']) && !empty($output_data['get_list'])) {
	$attd_data_all = $output_data["get_list"]['daily'];
	$attd_data = array_slice($attd_data_all, $pagination_offset, $pagination_limit, true);
    
	$attd_data_avg = $output_data["get_list"]['monthly'];
   	$is_success = true;

	if (isset($attd_data_avg) && !empty($attd_data_avg)) {
		if (isset($attd_data_avg[$current_uacc_id]) && !empty($attd_data_avg[$current_uacc_id])) {
			$in_out_total_avgd = (isset($attd_data_avg[$current_uacc_id]["average_hours"]) ? $attd_data_avg[$current_uacc_id]["average_hours"] : "");
			$present_day = (isset($attd_data_avg[$current_uacc_id]["present_day"]) ? $attd_data_avg[$current_uacc_id]["present_day"] : "");
		}
	}
	// echo "<pre>";
	// echo "kkk";
	// print_r($output_data['get_list']);
	// exit;
}
?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <ul class="nav">
      
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="salary_generate_div">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {?>
                        <input type="hidden" name="view" value="daily">
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label" for="user_account">User Account:</label>
                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                <option value='' selected='selected'>All</option>
                                <?php
                                    if (isset($user_list) && !empty($user_list)) {
                                            foreach ($user_list as $user) {
                                                echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
                                            }
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label" for="department">Department:</label>
                            <select class="select2_group select form-control has-required" name="department" id="department" data-placeholder="All">
                                <option value='' selected='selected'>All</option>
                                <?php
                                    if (isset($department_list) && !empty($department_list)) {
                                            foreach ($department_list as $dept) {
                                                echo "<option " . ((isset($department) && intval($department) == intval($dept['dept_id'])) ? "selected='selected'" : "") . "value='" . $dept['dept_id'] . "'>" . ucwords($dept['dept_name']) . "</option>";
                                            }
                                        }
                                ?>
                            </select>
                        </div>
                        <?php }?>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label" for="req_view_from_date">From:</label>
                            <input type="text" class="form-control has-required" id="req_view_from_date" name="req_view_from_date" value="<?php echo $req_view_from_date; ?>" placeholder="DD-MM-YYYY" required autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label" for="req_view_to_date">To:</label>
                            <input type="text" class="form-control has-required" id="req_view_to_date" name="req_view_to_date" value="<?php echo $req_view_to_date; ?>" placeholder="DD-MM-YYYY" required autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12" style="margin-top: 15px">
                            <?php
                                $active = '';
                                if (set_value('no_break_emp') == 1) {
                                   $active = 'checked';
                                }
                                if ($output_data['no_break_emp']) {
                                    $active = 'checked';
                                 }
                            ?>
                            <label for="no_break_emp">Show No Break Employee: </label>
                            <label class="switch">&nbsp;
                                <input type="checkbox" name="no_break_emp" id="no_break_emp" value="1" tabindex="1" <?php echo  $active ?>>
                                <span class="slider round"></span>
                            </label>
                            
                        </div>
                         <span 
                                            data-popup="popover"
                                            data-html="true"
                                            data-trigger="hover"
                                            data-placement="bottom"
                                            title="<b>Edited Entry</b>"
                                            data-content="Edited entries are sent to the Approve Time Entries module for approval."
                                            class="icon-info22 cursor-pointer ml-2"
                                            style="font-size: 16px;color: #ffae94; padding-top:30px;"
                                        >
                                            <i class="fa fa-info-circle"></i>
                                        </span>
                        <!-- <?php
                                $active = '';
                                if (set_value('no_break_emp') == 1) {
                                   $active = 'checked';
                                }
                                if ($profile_data['no_break_emp']) {
                                   $active = 'checked';
                                }
                            ?> -->
                        <!-- <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label for="no_break_emp">Show No Break Employee:</label>
                            <label class="switch">&nbsp;
                                <input type="checkbox" name="no_break_emp" id="no_break_emp" value="1" tabindex="1" <?php echo  $active ?>>
                                <span class="slider round"></span>
                            </label>
                        </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </ul>
    <div class="clearfix"></div>
</div>
<div class="x_content">
<div class="accordion title" role="tablist" aria-multiselectable="true">
    <div class="panel">
        <div class="panel-title border">
            <span class="icon"> &nbsp;</span>
            <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {?>
            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3">Employee Name</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2">Date</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">First In</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Last Out</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Avg Hours</span>
            <?php } else {?>
            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3">Date</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">First In</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Last Out</span>
            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3 ">Avg Hours</span>
            <?php }?>
        </div>
    </div>
</div>
<?php
// $rowCount = 0;
$no = 1;
$setting_average_hours = getDayHoursSetting();
$average_day_hours = $setting_average_hours->average_day_hours;
$average_halfday_hours = $setting_average_hours->average_halfday_hours;

if (isset($attd_data) && !empty($attd_data)) {
   
    foreach ($attd_data as $attd) {
        $in_out_avg = array();
		if (isset($attd['date']) && !empty($attd['date'])) {
            foreach ($attd['date'] as $date) {
                $co = 0;
				$edit_str = $delete_str = $view_str = NULL;
				$uacc_id = $attd['uacc_id'];
				$user_name = $attd['user_name'];
				$date_1 = NULL;
				$adate = date('d-m-Y', strtotime($date['date']));
				$date_1 = DateTime::createFromFormat('d-m-Y', $adate);
                
				$in_out_total = date('H:i:s', strtotime($date['in_out_total']));
                $dept_time = $output_data['get_list']['monthly'][$attd['uacc_id']]['get_dept_time'];
				$border = "";
                $Flag = FALSE;
                foreach ($date['in_out'] as $in_out) {
                    if($in_out['in_time'] >= $dept_time && $in_out['out_time'] >= $dept_time){
                        $Flag = TRUE;
                        $co++;
                    }
                }
                if($output_data['no_break_emp'] == 1){
                    $border = '';
                }elseif ($date['status'] != 1) {//if miss-punch exist
                    $border = "miss-punch";
                }
                
                elseif($in_out_total < $average_day_hours && $in_out_total < $average_halfday_hours){// if less hours count
                    $border = "miss-punch";
                }
                
                elseif($date['in_out'][0]['is_entry_out_time'] == true && $Flag == True && $co == 1){// if no break is taken with early in_time
                    $border = "no-break";
                    if($output_data['no_break_emp'] == 1){
                        $border;
                    }else{
                        $border = "no-break";
                    }
                }
                elseif(count($date['in_out']) == 1){//in no break taken 
                    if($output_data['no_break_emp'] == 1){
                        $border;
                    } else{
                        $border = "no-break";
                    }
                } 
                else{
                    $border = "";
                }
                
				/*$half_hours = date('H:i:s', strtotime('07:00:00'));
				$less_hours = date('H:i:s', strtotime('04:30:00'));*/
                $half_hours = date('H:i:s', strtotime($average_day_hours));
                $less_hours = date('H:i:s', strtotime($average_halfday_hours));
                /**Code for display red colors if less hours */
				/* if ((($in_out_total < $half_hours) && ($in_out_total > $less_hours)) || ($in_out_total < $less_hours)) {
					$border = "miss-punch";
                    if($date['status'] == 1){
                        $border .= " less-hour";
                    }
				} */
                /**End code */

                if ($in_out_total < $less_hours) {
					$border = "miss-punch";
				} else {
					if ($in_out_total < $half_hours) {
						if (checkLeaveDateExists($attd['uacc_id'], $adate, $adate)) {

						} else {
							$border = "miss-punch";
						}
					}
				}
				if (isset($date['in_out']) && !empty($date['in_out'])) {
					$in_out_count = count($date['in_out']) - 1;
					$in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
					$out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
					if ($in_out_count > 0) {
						$out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
					} 
				}

                $is_entry_edited = isset($date['is_entry_edited']) ? $date['is_entry_edited'] : 0;
                if ($is_entry_edited == 1) {
                    $border = "pending-edit";
                }
				?>
                <div class="accordion <?=$border?>" id="accordion<?=$no?>" role="tablist" aria-multiselectable="true">
                    <div class="panel">
                        <div class="panel-title">
                            <span class="icon"><a class="panel-heading collapsed theme-color" role="tab" id="headingOne1" data-toggle="collapse" data-parent="#accordion<?=$no?>" href="#collapse<?=$no?>" aria-expanded="true" aria-controls="collapse">
                                <i class="icon-arrow-right22"></i>
                            </a>
                            </span>
                            <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {?>
                            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3"><?=ucwords($user_name)?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$adate?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$in_time?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$out_time?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$date['status'] ? $in_out_total : '00:00:00'?>
                            <?php if ($date['status'] == 0 && $current_uacc_id == $uacc_id) {?>
                                <i class="icon-paperplane send-misspunch" data-date="<?=$adate?>"></i>
                            <?php }?>
                            <?php 
                                $is_entry_edited = isset($date['is_entry_edited']) ? $date['is_entry_edited'] : 0;
                                $has_past_edit = $this->db->where('uacc_id', $uacc_id)->where('date', $date_1->format('Y-m-d'))->where('is_entry_edited', 1)->get('add_user_hours')->num_rows() > 0;
                                if (($date['status'] == 1 || ($current_uacc_id != $uacc_id) || $is_admin) && $is_entry_edited == 0 && (!$has_past_edit || $is_admin)) {
                                    //if($current_uacc_id != $uacc_id || $is_admin){
                                ?>
                                &nbsp;<a href="javascript:;"><i class="icon-pencil7 theme-color font-lg edit-dayily" title="Edit" data-date="<?=$adate?>" data-uacc_id="<?=$uacc_id?>" data-toggle='modal' data-target='#edit_daily_modal'></i></a>
                                <?php 
                                    //}
                                }
                            ?>
                            </span>
                            <?php } else {
					?>
                            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3"><?=$adate?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$in_time?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$out_time?></span>
                            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3 "><?=$date['status'] ? $in_out_total : '00:00:00'?>
                                <?php if ($date['status'] == 0) {
						?>
                                    <i class="icon-paperplane  send-misspunch" data-date="<?=$adate?>"></i>
                                    <?php 
                                    $is_entry_edited = isset($date['is_entry_edited']) ? $date['is_entry_edited'] : 0;
                                    if (getMisspunchRequestInfo($uacc_id, $date_1->format('Y-m-d')) && $is_entry_edited == 0) {?>
                                    <i class="icon-pencil7 edit-misspunch" data-date="<?=$adate?>"></i>

                                    <?php }
					}?>
                            </span>
                            <?php }?>
                        </div>

                        <div id="collapse<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="true">
                            <div class="panel-body text-center">
                            <div class="col-lg-offset-3 col-md-offset-3 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <table class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>In Time</th>
                                            <th>Out Time</th>
                                            <th>Total Hours</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (isset($date['in_out']) && !empty($date['in_out'])) {
					?>
                                       <?php foreach ($date['in_out'] as $time) {
                                        if($time['is_entry_out_time'] == 1){?>
                                        <tr style="background-color: #d88a8a;">
                                        <?php }else{?>
                                        <tr>
                                        <?php }?>
                                            <td><?=$time['in_time']?></td>
                                            <td><?=$time['out_time']?></td>
                                            <td><?=$time['total_time']?>
                                            <?php if($time['is_entry_out_time'] == 1){?>
                                                <a title='Approve' data-popup='tooltip' class='approve_dept_time' href="javascript:;"><i class="icon-checkmark4 font-lg theme-color" data-in_time="<?=$time['in_time']?>" data-id = "<?=$uacc_id?> "data-date="<?=$adate?>"></i></a>
                                            <?php } ?>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <th></th>
                                            <th>Total Hours</th>
                                            <th><?=$date['status'] ? $in_out_total : '00:00:00'?></th>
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

<div class="dataTables_paginate paging_full_numbers" id="daily-pagination" style="float: right; margin-top: 10px;">
    <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'daily', 'offset' => $pagination_offset - $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button previous <?php echo $pagination_offset > 0 ? '' : 'disabled'; ?>">Prev</a>
    
    <?php
    $total_records = isset($attd_data_all) ? count($attd_data_all) : 0;
    $total_pages = ceil($total_records / $pagination_limit);
    $current_page = floor($pagination_offset / $pagination_limit) + 1;
    
    $range = 2;
    $start = max(1, $current_page - $range);
    $end = min($total_pages, $current_page + $range);
    
    if ($start > 1) {
        echo '<a href="?'.http_build_query(array_merge($_GET, ['view' => 'daily', 'offset' => 0, 'limit' => $pagination_limit])).'" class="paginate_button">1</a>';
        if ($start > 2) echo '<span class="ellipsis">...</span>';
    }
    
    for ($i = $start; $i <= $end; $i++):
        $active = ($i == $current_page) ? 'current' : '';
    ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'daily', 'offset' => ($i - 1) * $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button <?php echo $active; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
    
    <?php if ($end < $total_pages) {
        if ($end < $total_pages - 1) echo '<span class="ellipsis">...</span>';
        echo '<a href="?'.http_build_query(array_merge($_GET, ['view' => 'daily', 'offset' => ($total_pages - 1) * $pagination_limit, 'limit' => $pagination_limit])).'" class="paginate_button">'.$total_pages.'</a>';
    }
    ?>
    
    <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'daily', 'offset' => $pagination_offset + $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button next <?php echo ($pagination_offset + $pagination_limit >= $total_records) ? 'disabled' : ''; ?>">Next</a>
</div>

<div class="dataTables_info" id="daily-info" style="float: left; margin-top: 10px; color: #666;">
    Showing <?php echo min(($pagination_offset + 1), $total_records); ?> to <?php echo min(($pagination_offset + $pagination_limit), $total_records); ?> of <?php echo $total_records; ?> entries
</div>