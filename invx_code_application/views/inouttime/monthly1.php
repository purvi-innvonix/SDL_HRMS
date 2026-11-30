<?php
// Created By: Chetan Kukadiya
// Date: 27-04-2018

$attd_data = array();
$req_view_from_date = $req_view_to_date = $user_account = $department = null;
$is_admin = $this->auth->is_admin();
$current_hrm_id = $current_user['uacc_id'];
$user_list = get_user_active_short_list();
$department_list = get_department_list();

$req_view_month = $output_data['req_view_month'];
$user_account = $output_data['user_account'];
$department = $output_data['department'];
$less_avg_hour = $output_data['less_avg_hour'];

if (isset($output_data, $output_data['get_month_list']) && !empty($output_data['get_month_list'])) {
	$list = $output_data["get_month_list"];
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
						$total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
						if ($total_time != null) {
							// sum of total_in_out time
							$in_out_total = sum_of_multiple_time([$total_time, $value['total_time']]);
							$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
						}
					}
				} else {
					// if date is not same then push below array into main array
					$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'in_out_total' => $value['total_time']];
				}
			}
		} else {
			// if uacc_id is not exists then push this array below main array
			$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'in_out_total' => $value['total_time']]]);
		}
	}
	$is_success = true;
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
                        <input type="hidden" name="view" value="monthly">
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
                            <label class="control-label" for="req_view_month">Month:</label>
                            <input type="text" class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                            <label class="control-label col-xs-12" for="less_avg_hour">&nbsp;</label>
                            <div class="checkbox">
                                <input type="checkbox" name="less_avg_hour" id="less_avg_hour" class="flat" value="1" <?php echo ((isset($less_avg_hour) && $less_avg_hour == 1) ? 'checked' : ''); ?>/> &nbsp;&nbsp; <b>Less Average Hours</b>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label col-xs-12">&nbsp;</label>
                            <button type="submit" class="btn btn-primary" >View</button>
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
        <div class="panel-title">
            <span class="col-lg-6">Employee Name</span>
            <span class="col-lg-6 pull-right text-right">Monthly Avg Hours</span>
        </div>
    </div>
</div>
<?php
$no = 0;
//$average_hours = $this->config->item('average_hours');
/*Start code*/
$this->db->select('average_month_hours');
$this->db->where('pref_id', 1);
$this->db->from('preferences');
$return_data = $this->db->get()->row();
$average_hours = $return_data->average_month_hours;
/*End code*/
if (isset($attd_data) && !empty($attd_data)) {
	foreach ($attd_data as $attd) {
		$in_out_avg = array();
		$in_out_total_avg = "00:00";
		$uacc_id = $attd['uacc_id'];
		$user_name = $attd['user_name'];
		$edit_str = $delete_str = $view_str = NULL;
		if (isset($attd['date']) && !empty($attd['date'])) {
			foreach ($attd['date'] as $date) {
				if (!empty($date['in_out_total'])) {
					$in_out_avg[] = $date['date'] . ' ' . $date['in_out_total'];
				} else {
					$in_out_avg[] = $date['date'] . ' 00:00:00';
				}
			}
		}
		if (!empty($in_out_avg)) {
			$in_out_total_avg = getMonthlyAverageTime($in_out_avg);
		}
		$border = "";
		if (strtotime($in_out_total_avg) < strtotime($average_hours)) {
			$border = "miss-punch";
		}
		if (isset($less_avg_hour) && $less_avg_hour == 1) {
			if (strtotime($in_out_total_avg) > strtotime($average_hours)) {
				continue;
			}
		}
		?>
        <div class="accordion <?=$border?>" role="tablist" aria-multiselectable="true">
            <div class="panel">
                <div class="panel-title">
                    <span class="col-lg-6"><?=ucwords($user_name)?></span>
                    <span class="col-lg-6 pull-right text-right"><?=$in_out_total_avg?></span>
                </div>
            </div>
        </div>
        <?php $no++;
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