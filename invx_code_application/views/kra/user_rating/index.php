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
            <!-- Rows are loaded via server-side DataTables (ajax_user_rating_list). -->
        </tbody>
    </table>

</div>

<script type="text/javascript">
    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            "processing": true,
            "serverSide": true,
            "pageLength": 10,
            "lengthMenu": [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
            keys: true,
            "order": [[5, "desc"]],
            columnDefs: [{orderable: false, targets: [6]}],
            "ajax": {
                "url": "<?php echo $cnt["url"]; ?>ajax_user_rating_list",
                "type": "POST"
            },
            "createdRow": function (row, data, dataIndex) {
                var rowId = $(row).find("td:eq(0) a").attr("data-id");
                if (rowId) {
                    $(row).attr("data-id", rowId);
                }
            }
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    });
</script>
<!-- /for datatable code -->