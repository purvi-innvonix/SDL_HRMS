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

// Pagination variables
$pagination_limit = 20;
$pagination_offset = $this->input->get('offset') ? $this->input->get('offset') : 0;
?>
<style>
#monthly-pagination .paginate_button {display:inline-block;padding:6px 12px;margin:0 2px;text-decoration:none;color:#333;background:#f5f5f5;border:1px solid #ddd;border-radius:4px;min-width:30px;text-align:center;font-size:13px}
#monthly-pagination .paginate_button.current {background:#2196F3!important;color:#fff!important;border-color:#2196F3!important}
#monthly-pagination .paginate_button.disabled {color:#ccc;border-color:#ccc;background:#f5f5f5;cursor:not-allowed}
#monthly-pagination .paginate_button:hover:not(.disabled):not(.current) {background:#e0e0e0;border-color:#999}
#monthly-pagination .ellipsis {display:inline-block;padding:6px 8px;margin:0 2px;color:#666}
#monthly-info {font-size:13px;color:#666;margin-top:10px;float:left}
#monthly-pagination {float:right;margin-top:10px}
</style>

<?php if (isset($output_data, $output_data['get_month_list']) && !empty($output_data['get_month_list'])) {
	$attd_data_all = $output_data["get_month_list"]['monthly'];
	$attd_data = array_slice($attd_data_all, $pagination_offset, $pagination_limit, true);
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

<div class="dataTables_paginate paging_full_numbers" id="monthly-pagination" style="float: right; margin-top: 10px;">
    <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'monthly', 'offset' => $pagination_offset - $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button previous <?php echo $pagination_offset > 0 ? '' : 'disabled'; ?>">Prev</a>
    
    <?php
    $total_records = isset($attd_data_all) ? count($attd_data_all) : 0;
    $total_pages = ceil($total_records / $pagination_limit);
    $current_page = floor($pagination_offset / $pagination_limit) + 1;
    
    $range = 2;
    $start = max(1, $current_page - $range);
    $end = min($total_pages, $current_page + $range);
    
    if ($start > 1) {
        echo '<a href="?'.http_build_query(array_merge($_GET, ['view' => 'monthly', 'offset' => 0, 'limit' => $pagination_limit])).'" class="paginate_button">1</a>';
        if ($start > 2) echo '<span class="ellipsis">...</span>';
    }
    
    for ($i = $start; $i <= $end; $i++):
        $active = ($i == $current_page) ? 'current' : '';
    ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'monthly', 'offset' => ($i - 1) * $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button <?php echo $active; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
    
    <?php if ($end < $total_pages) {
        if ($end < $total_pages - 1) echo '<span class="ellipsis">...</span>';
        echo '<a href="?'.http_build_query(array_merge($_GET, ['view' => 'monthly', 'offset' => ($total_pages - 1) * $pagination_limit, 'limit' => $pagination_limit])).'" class="paginate_button">'.$total_pages.'</a>';
    }
    ?>
    
    <a href="?<?= http_build_query(array_merge($_GET, ['view' => 'monthly', 'offset' => $pagination_offset + $pagination_limit, 'limit' => $pagination_limit])); ?>" class="paginate_button next <?php echo ($pagination_offset + $pagination_limit >= $total_records) ? 'disabled' : ''; ?>">Next</a>
</div>

<div class="dataTables_info" id="monthly-info" style="float: left; margin-top: 10px; color: #666;">
    Showing <?php echo min(($pagination_offset + 1), $total_records); ?> to <?php echo min(($pagination_offset + $pagination_limit), $total_records); ?> of <?php echo $total_records; ?> entries
</div>