<?php
$child_cnt_settings = get_site_menu();
$ids = null;
if ($type == 'project_grading') {
	$ids = $output_data["update_data"]['pg_id'];
} else if ($type == "incidents") {
	$ids = $output_data["update_data"]['inci_id'];
}
$cnt_child = $child_cnt_settings["cnt_14"]["child"]["cnt_14_3"];
$post_link = "javascript:;";
//$post_link = $cnt_child["url"] . "post/" . $ids;
$put_link = $cnt_child["url"] . "put/" . $ids . '/';
$delete_link = $cnt_child["url"] . "delete/";
$filter_link = $cnt_child["url"] . "filter_data/";

if ($this->auth->is_privileged($cnt_child["privilege_key"], $this->load->get_var("can_view"))) {
	?>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove stakeholder.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">Stakeholders</span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
if ($this->auth->is_privileged($cnt_child["privilege_key"], $this->load->get_var("can_add"))) {
		?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_stakeholder_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Stakeholder</a>
            </div>
        </div>
        <?php }?>
    </div>
</div>

<div class="row" id="basic_detail_part_2">
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Feedback</th>
                <th>Grade Point</th>
                <th>Date</th>
                <th>Created Date</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

<script type="text/javascript">
    var delete_link = "<?php echo $delete_link; ?>";
    filter_link = "<?php echo $filter_link; ?>";
    ids = "<?php echo $ids; ?>";
    type = "<?php echo $type; ?>";
</script>
<div class="clearfix mb-20"></div>
<div class="clearfix mb-20"></div>
<?php }?>