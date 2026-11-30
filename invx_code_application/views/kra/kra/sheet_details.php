<script>
    var contents_error = false;
</script>
<?php
// Created By: Chetan Kukadiya
// Date: 21-06-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = array();
$kar_assigned_user_id = $till_user_date = $till_manager_date = null;
$current_user_id = $this->auth->get_user_id();
$users = get_report_to_uacc($current_user_id);
$users_ids = array_column($users, 'uacc_id');
$current_date = date('Y-m-d');
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$back = base_url() . "kra/kra";
$rating_arr = [1, 2, 3, 4, 5];
?>
<style type="text/css">
.user-ratings .outer {position:relative;border: 1px solid #ccc;margin-bottom: 20px;}
.user-ratings .inner,.user-ratings .inner1 {overflow-x: scroll;overflow-y: visible;width: 100%;max-width: 100%;border-right: 1px solid #ccc;}
.user-ratings .outer .inner  table {border-collapse:collapse;width: 100%;white-space: nowrap;/*table-layout: fixed;*/}
.user-ratings .outer .inner  td{vertical-align: middle;border-bottom: 1px solid #ccc;border-right: 1px solid #ccc;padding:10px;}
.user-ratings .outer .inner th {vertical-align: top;border-bottom: 2px solid #ccc;border-right: 1px solid #ccc;padding:10px;text-align: center;}
.user-ratings .outer .inner .col1,.user-ratings .outer .inner .col2{position:absolute;width:100px;padding: 10px;
    text-align: center;}
.user-ratings .outer .inner .col1{right:100px;}
.user-ratings .outer .inner .col2{right:0px;}
.user-ratings .col1 select,.user-ratings .col2 select{width: 100%;box-sizing: border-box;padding: 2px 5px;border: 1px solid #ccc;background-color: #fff;-webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);box-shadow: inset 0 1px 1px rgba(0,0,0,.075);}
.user-ratings .col1 select:focus, .user-ratings .col2 select:focus {border-color: #949698;box-shadow: none;}
.user-ratings .outer .inner  table>tbody>tr:nth-of-type(odd) {background-color: #f9f9f9;}
.user-ratings .outer .inner table .department{max-width: 150px;}
.user-ratings .outer .inner tr:first-child th {border-top: 1px solid #ccc;}
.user-ratings .inner1 .extra-scroll{height: 0.5px;}
.user-ratings .outer .inner .col1.col, .user-ratings .outer .inner .col2.col{padding:0;}
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold"><?php echo ucwords($output_data['user_kra']['sheet_title']); ?> - Sheet Information</h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back; ?>" class="btn theme-bg-color">Back</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row user-ratings">
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel">
            <div class="row">
                <div class="outer">
                    <div class="inner1">
                        <div class="extra-scroll"></div>
                    </div>
                    <div class="inner">
                        <table class="kra_sheet">
                            <thead>
                                <tr>
                                    <th class="text-center">Sr. No</th>
                                    <th>Function</th>
                                    <th>Objective</th>
                                    <th>Content</th>
                                    <th>Description</th>
                                    <th>Check Point</th>
                                    <th>Methodology</th>
                                    <th>Critical Competencies</th>
                                    <th>Supportive Competencies</th>
                                    <th class="text-center">Weightage</th>
                                    <th class="text-center">% Weightage Allotment</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
if (isset($output_data["user_kra_sheet"]) && !empty($output_data["user_kra_sheet"]) && count($output_data["user_kra_sheet"]) > 0) {
	$count = 0;
	foreach ($output_data["user_kra_sheet"] as $key => $details_value) {
		$count++;
		if (isset($details_value["contents"]) && !empty($details_value["contents"]) && count($details_value["contents"]) > 0) {
			$count_content = 0;
			$total_content = count($details_value["contents"]);
			foreach ($details_value["contents"] as $key => $value) {
				$count_content++;
				$edit_str = NULL;
				$delete_str = NULL;
				$view_str = NULL;
				$temp_put_link = "javascript:;";
				$id = $value["kra_content_id"];
				echo '<tr data-id="' . $id . '">';
				if ($count_content == 1) {

					echo "<td rowspan='" . $total_content . "' class='text-center'>" . $count . "</td>";
					echo "<td rowspan='" . $total_content . "'>" . $details_value["functions"] . "</td>";
					echo "<td rowspan='" . $total_content . "'>" . $details_value["objective"] . "</td>";
				}
				echo "<td>" . $value["content"] . "</td>";
				echo "<td>" . $value["description"] . "</td>";
				echo "<td>" . $value["check_point"] . "</td>";
				echo "<td>" . $value["methodology"] . "</td>";
				echo "<td>" . $value["critical_competencies"] . "</td>";
				echo "<td>" . $value["supportive_competencies"] . "</td>";
				if ($count_content == 1) {
					echo "<td rowspan='" . $total_content . "' class='text-center'>" . $details_value["weightage"] . "</td>";
				}
				echo "<td class='text-center'>" . $value["weightage_allotment"] . "</td>";
				echo '</tr>';
			}
		} else {
			echo '<tr>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '<td></td>';
			echo '</tr>';
		}
	}
} else {
	echo '<tr>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '<td></td>';
	echo '</tr>';
}
?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('.kra_sheet').find('tr').each(function(index,element){
        var tr_height = 0;
        tr_height = $(element).height();
        $(element).find('.col1,.col2').css('min-height',tr_height+1);
    });
    $(".extra-scroll").css('width',$('.kra_sheet').width());
    $(".inner1").scroll(function(){
        $(".inner").scrollLeft($(".inner1").scrollLeft());
    });
    $(".inner").scroll(function(){
        $(".inner1").scrollLeft($(".inner").scrollLeft());
    });
});
</script>