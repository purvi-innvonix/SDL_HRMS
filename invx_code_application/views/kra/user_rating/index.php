<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;

$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$details_link = $cnt["url"] . "details/";
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>User Account</th>
                <th>Sheet Title</th>
                <th>Till User Date</th>
                <th>Till Manager Date</th>
                <th>Month</th>
                <th>Create Date</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php
if (isset($output_data["get_list"]) && !empty($output_data["get_list"]) && count($output_data["get_list"]) > 0) {
	foreach ($output_data["get_list"] as $key => $value) {
		$details_str = NULL;
		$view_str = NULL;
		$temp_put_link = "javascript:;";
		$id = $value["user_kra_id"];
		$title = $value["sheet_title"];
		$created_date_data = new DateTime($value["created_date"]);
		$created_date_str = date("j M, Y", strtotime($value["created_date"]));
		$till_user_date = new DateTime($value["till_user_date"]);
		$till_manager_date = new DateTime($value["till_manager_date"]);
		$month_year = new DateTime($value["month_year"]);

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
			$temp_put_link = $details_link . $id;
			//$details_str = "<a title='Edit " . $title . "' class='' href='" . $temp_put_link . "'><i class='fa fa-eye fa-2x icon_center' aria-hidden='true'></i></a>";
			$details_str = "<li><a title='View' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-eye theme-color font-lg'></i></a></li>";
		}

		echo '<tr data-id="' . $id . '">';
		//echo "<td></td>";
		echo "<td>" . $value["first_name"] . ' ' . $value["last_name"] . "</td>";
		echo "<td>" . $value["sheet_title"] . "</td>";
		echo "<td>" . $till_user_date->format('j M, Y') . "</td>";
		echo "<td>" . $till_manager_date->format('j M, Y') . "</td>";
		echo "<td>" . $month_year->format('M Y') . "</td>";
		echo "<td data-order='" . $created_date_data->getTimestamp() . "'>" . $created_date_str . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $details_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
        </tbody>
    </table>

</div>

<script type="text/javascript">
    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[5, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [6]}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    });
</script>
<!-- /for datatable code -->