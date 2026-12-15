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

?>

<?php if (isset($output_data, $output_data['get_month_list']) && !empty($output_data['get_month_list'])) {
	$attd_data_all = $output_data["get_month_list"]['monthly'];
	$attd_data = $attd_data_all;
	$is_success = true;
}
?>
<div class="col-lg-12">
    <ul class="nav">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="salary_generate_div">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <?php if ($is_admin || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
                        <input type="hidden" name="view" value="monthly">
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="user_account">User Account:</label>
                            <select class="select2_group select form-control has-required" name="user_account" id="user_account" data-placeholder="All">
                                <option value='' selected='selected'>All</option>
                                <?php
if (isset($user_list) && !empty($user_list)) {
		foreach ($user_list as $user) {
			echo "<option " . ((isset($user_account) && intval($user_account) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . ucwords($user['first_name'] . ' ' . $user['last_name']) . "</option>";
		}
	}?>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 ">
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
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="req_view_month">Month:</label>
                            <input type="text" class="form-control has-required" id="req_view_month" name="req_view_month" value="<?php echo $req_view_month; ?>" placeholder="MM-YYYY" required autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 ">
                            <label class="control-label" for="less_avg_hour">Less Average Hours:</label>
                            <div class="clearfix"></div>
                            <label class="switch">
                              <input type="checkbox" name="less_avg_hour" id="less_avg_hour" value="1" <?php echo ((isset($less_avg_hour) && $less_avg_hour == 1) ? 'checked' : ''); ?>>
                              <span class="slider round"></span>
                            </label>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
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
            <span class="col-lg-offset-1 col-lg-3 col-md-3 col-sm-3 col-xs-6 ">Employee Name</span>
            <!-- <span class="col-lg-3 text-center">Present Days</span> -->
            <span class="col-lg-6 col-md-6 col-sm-6 col-xs-6 ">Monthly Avg Hours</span>
        </div>
    </div>
</div>
<?php
//$average_hours = $this->config->item('average_hours');
/*Start code*/
$this->db->select('average_month_hours');
$this->db->where('pref_id', 1);
$this->db->from('preferences');
$return_data = $this->db->get()->row();
$average_hours = $return_data->average_month_hours;
/*End code*/
if (isset($attd_data) && !empty($attd_data)) {
	foreach ($attd_data as $key => $attd) {
		$uacc_id = $key;
		$user_name = $attd['user_name'];
		$in_out_total_avg = $attd['average_hours'];
		$present_day = $attd['present_day'];

		$border = "";
		if (strtotime($in_out_total_avg) < strtotime($average_hours)) {
			$border = "miss-punch";
		}
		if (isset($less_avg_hour) && $less_avg_hour == 1) {
			if (strtotime($in_out_total_avg) >= strtotime($average_hours)) {
				continue;
			}
		}
		?>
        <div class="accordion <?=$border?>" role="tablist" aria-multiselectable="true">
            <div class="panel">
                <div class="panel-title">
                    <span class="col-lg-offset-1 col-lg-3 col-md-3 col-sm-3 col-xs-6"><?=ucwords($user_name)?></span>
                    <!-- <span class="col-lg-3 text-center"><?=$present_day?></span> -->
                    <span class="col-lg-6 col-md-6 col-sm-6 col-xs-6"><?=$in_out_total_avg?></span>
                </div>
            </div>
        </div>
        <?php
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

<?php echo listing_pagination($output_data['monthly_total'], $output_data['monthly_offset'], array('view' => 'monthly')); ?>
