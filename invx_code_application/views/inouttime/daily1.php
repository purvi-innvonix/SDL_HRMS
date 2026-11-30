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

if (isset($output_data, $output_data['get_list']) && !empty($output_data['get_list'])) {
	$list = $output_data["get_list"];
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
					$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
				}
			}
		} else {
			// if uacc_id is not exists then push this array below main array
			$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
		}
	}
	$is_success = true;
	// echo "<pre>";
	// print_r($attd_data);
	// exit;
}

// if not admin user
$in_out_total_avgd = "00:00:00";
$present_day = 0;
if (!$is_admin) {
	$avg_data = getMonthlyAverageTimeUsingParameter($current_uacc_id, null, null, $req_view_from_date, $req_view_to_date);

	if (isset($avg_data) && !empty($avg_data)) {
		echo $present_day = $in_out_total_avgd['present_day'];
		$in_out_total_avgd = $in_out_total_avgd['average_hours'];
	}
}
?>
<div class="x_title">
    <ul class="nav">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="salary_generate_div">
                <div class="row">
                    <div class="form-group">
                        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
	?>
                        <input type="hidden" name="view" value="daily">
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                            <label class="control-label" for="user_account">User Account:</label>
                            <select class="select2_group select form-control has-required" name="user_account" id="user_account">
                                <option value='' selected='selected'>All</option>
                                <?php
if (isset($user_list) && !empty($user_list)) {
		foreach ($user_list as $user) {
			echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
		}
	}?>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 form-group">
                            <label class="control-label" for="department">Department:</label>
                            <select class="select2_group select form-control has-required" name="department" id="department">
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
                            <label class="control-label" for="req_view_from_date">From:</label>
                            <input type="text" class="form-control has-required" id="req_view_from_date" name="req_view_from_date" value="<?php echo $req_view_from_date; ?>" placeholder="MM-DD-YYYY" required>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                            <label class="control-label" for="req_view_to_date">To:</label>
                            <input type="text" class="form-control has-required" id="req_view_to_date" name="req_view_to_date" value="<?php echo $req_view_to_date; ?>" placeholder="MM-DD-YYYY" required>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label col-xs-12">&nbsp;</label>
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
                        <?php if (!$is_admin) {
	echo "<span class='avg-hours-span'>Monthly Avg Hrs " . $in_out_total_avgd . " </span>";
}
?>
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
        <div class="panel-title">
            <span class="icon"> &nbsp;</span>
            <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {?>
            <span class="col-lg-3">Employee Name</span>
            <span class="col-lg-3 text-center">Date</span>
            <span class="col-lg-3 text-center">First IN - Last OUT</span>
            <span class="col-lg-2 pull-right text-right">Avg Hours</span>
            <?php } else {?>
            <span class="col-lg-4">Date</span>
            <span class="col-lg-4 text-center">First IN - Last OUT</span>
            <span class="col-lg-3 pull-right text-right">Avg Hours</span>
            <?php }?>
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

				$in_out_total = date('H:i:s', strtotime($date['in_out_total']));
				$border = "";
				if ($date['status'] != 1) {
					$border = "miss-punch";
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
                <div class="accordion <?=$border?>" id="accordion<?=$no?>" role="tablist" aria-multiselectable="true">
                    <div class="panel">
                        <div class="panel-title">
                            <span class="icon"><a class="panel-heading collapsed" role="tab" id="headingOne1" data-toggle="collapse" data-parent="#accordion<?=$no?>" href="#collapse<?=$no?>" aria-expanded="true" aria-controls="collapse">
                                <i class="fa fa-chevron-right"></i>
                            </a>
                            </span>
                            <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {?>
                            <span class="col-lg-3"><?=ucwords($user_name)?></span>
                            <span class="col-lg-3 text-center"><?=$adate?></span>
                            <span class="col-lg-3 text-center"><?=$in_time?> - <?=$out_time?></span>
                            <span class="col-lg-2 pull-right text-right"><?=$date['status'] ? $in_out_total : '00:00:00'?>
                            <?php if ($date['status'] == 0 && $current_uacc_id == $uacc_id) {?>
                                <i class="fa fa-send send-misspunch" data-date="<?=$adate?>"></i>
                            <?php }?>
                            </span>
                            <?php } else {?>
                            <span class="col-lg-4"><?=$adate?></span>
                            <span class="col-lg-4 text-center"><?=$in_time?> - <?=$out_time?></span>
                            <span class="col-lg-3 pull-right text-right"><?=$date['status'] ? $in_out_total : '00:00:00'?>
                                <?php if ($date['status'] == 0) {?>
                                    <i class="fa fa-send send-misspunch" data-date="<?=$adate?>"></i>
                                <?php }?>
                            </span>
                            <?php }?>
                        </div>

                        <div id="collapse<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="true">
                            <div class="panel-body">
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