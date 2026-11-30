<script>
    var contents_error = false;
</script>
<?php
// Created By: Chetan Kukadiya
// Date: 19-01-2018

$cnt_settings = $user_kra_ratings = array();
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
if (isset($output_data["user_kra"]) && !empty($output_data["user_kra"])) {
	$user_kra = $output_data["user_kra"];
	$kar_assigned_user_id = $user_kra['uacc_id'];
	$till_user_date = $user_kra['till_user_date'];
	$till_manager_date = $user_kra['till_manager_date'];
	//print_r($output_data["user_kra"]);
	//print_r($output_data["user_kra_sheet"]);
}
if (isset($output_data["user_kra_ratings"]) && !empty($output_data["user_kra_ratings"])) {
	$user_kra_ratings = $output_data["user_kra_ratings"];
	//print_r($user_kra_ratings);
}
$rating_arr = [1, 2, 3, 4, 5];
$back_link = base_url() . "kra/user_rating/";
?>
<style type="text/css">
.user-ratings .outer {position:relative;border: 1px solid #ccc;margin-bottom: 20px;}
.user-ratings .inner,.user-ratings .inner1 {overflow-x: scroll;overflow-y: visible;width: 100%;margin-right: 200px;max-width: calc(100% - 200px);border-right: 1px solid #ccc;}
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
            <h3><span class="text-semibold">
           <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?> <small>(<?php echo $output_data['user_kra']['sheet_title']; ?>)</small></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-arrow-left7"></i></b>Back</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row user-ratings">
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading"></div>
        <div class="panel">
            <div class="">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="user_rating_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                                <th class="col1">Your Rating</th>
                                                <th class="col2">Senior Rating</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php
if (isset($output_data["user_kra_sheet"]) && !empty($output_data["user_kra_sheet"]) && count($output_data["user_kra_sheet"]) > 0) {
	$count = 0;
	$your_avg_rating = $senior_avg_rating = 0;
	foreach ($output_data["user_kra_sheet"] as $key => $details_value) {
		$count++;
		if (isset($details_value["contents"]) && !empty($details_value["contents"]) && count($details_value["contents"]) > 0) {
			$count_content = 0;
			$total_content = count($details_value["contents"]);
			//$your_rating_sum = $senior_rating_sum = 0;
			foreach ($details_value["contents"] as $key => $value) {
				$count_content++;
				$edit_str = NULL;
				$delete_str = NULL;
				$view_str = NULL;
				$temp_put_link = "javascript:;";
				$id = $value["kra_content_id"];
				$your_rating = $senior_rating = '';
				if (count($user_kra_ratings)) {
					$rating_key = array_search($id, array_column($user_kra_ratings, 'fk_kra_content_id'));
					$your_rating = $user_kra_ratings[$rating_key]['your_rating'];
					$senior_rating = $user_kra_ratings[$rating_key]['senior_rating'];

					$your_avg_rating += $user_kra_ratings[$rating_key]['your_avg_rating'];
					$senior_avg_rating += $user_kra_ratings[$rating_key]['senior_avg_rating'];
				}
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
				if (isset($kar_assigned_user_id) && !empty($kar_assigned_user_id) && $current_user_id == $kar_assigned_user_id && $current_date <= $till_user_date) {
					//echo "<td class='col1'><input type='text' name='your_rating[" . $id . "]' value='" . $your_rating . "'></td>";
					echo "<td class='col1'>";
					echo "<select name='your_rating[" . $id . "]'><option value=''>Select</option>";
					foreach ($rating_arr as $rating) {
						echo "<option value='" . $rating . "'" . ($rating == $your_rating ? 'selected' : '') . ">" . $rating . "</option>";
					}
					echo "</select></td>";
					echo "<td class='col2'>" . $senior_rating . "</td>";
				} else if (isset($kar_assigned_user_id) && !empty($kar_assigned_user_id) && in_array($kar_assigned_user_id, $users_ids) && $current_date <= $till_manager_date) {
					echo "<td class='col1'>" . $your_rating . "</td>";
					//echo "<td class='col2'><input type='text' name='senior_rating[" . $id . "]' value='" . $senior_rating . "'></td>";
					echo "<td class='col2'>";
					echo "<select name='senior_rating[" . $id . "]'><option value=''>Select</option>";
					foreach ($rating_arr as $rating) {
						echo "<option value='" . $rating . "'" . ($rating == $senior_rating ? 'selected' : '') . ">" . $rating . "</option>";
					}
					echo "</select></td>";
				} else {
					echo "<td class='col1'>" . $your_rating . "</td>";
					echo "<td class='col2'>" . $senior_rating . "</td>";
				}
				echo '</tr>';
			}
			// if ($your_rating_sum > 0) {
			// 	$your_avg_rating += (($your_rating_sum / $count_content) / $details_value["weightage"]);
			// }
			// if ($senior_rating_sum > 0) {
			// 	$senior_avg_rating += (($senior_rating_sum / $count_content) / $details_value["weightage"]);
			// }
		}
	}
	echo '<tr>';
	echo '<td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="col1 col">' . $your_avg_rating . '</td>
            <td class="col2 col">' . $senior_avg_rating . '</td>';
	echo '</tr>';
} else {
	echo '<tr>';
	echo '<td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="col1 col"></td>
            <td class="col2 col"></td>';
	echo '</tr>';
}
?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php
if ((isset($kar_assigned_user_id) && !empty($kar_assigned_user_id) && $current_user_id == $kar_assigned_user_id && $current_date <= $till_user_date) || (isset($kar_assigned_user_id) && !empty($kar_assigned_user_id) && in_array($kar_assigned_user_id, $users_ids) && $current_date <= $till_manager_date)) {
	?>
                        <div class="static-footer-btn sticky">
                            <button type="submit" class="btn btn-success basic_details" name="basic_details">Submit</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
                        </div>
                        <?php }?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/common_footer_1");?>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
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
    $(document).on('submit','#user_rating_form',function(){
        $is_success = true;
        $('.kra_sheet select').css('border-color','#ccc');
        $('.kra_sheet select').each(function(){
            if($.trim($(this).val()) == '' || $(this).val() < 1 || $(this).val() > 5){
                $(this).css('border-color','red');
                $is_success =  false;
            }
        });
        return $is_success;
    });
});
</script>