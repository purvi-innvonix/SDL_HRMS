<?php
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

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/put/";

	$quarter_list = $output_data['quarter_list'];
	$show_quarter = $output_data['show_quarter'];
	$req_view_year = 1;
}

// $g = get_user_used_sick_leave(119, array('2018', '2019'));

// echo "<pre>";
// print_r(get_prob_user());
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php
echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

        <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php
echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
	?></a>

            </div>
        </div>
        <?php
}
?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="panel-body" style="padding-bottom: 0;">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
            <div class="quarter_filter_div">
                <div class="row">
                    <div class="form-group">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">

                            <label class="control-label col-lg-1 col-md-1 col-sm-2 col-xs-2" for="req_view_month">Year:</label>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ">
                            <select class="select2_group select form-control has-required" name="quarter" id="quarter" data-placeholder="">
                                <?php
if (isset($quarter_list) && !empty($quarter_list)) {
	foreach ($quarter_list as $val) {
		$selected = '';
		if (trim($_GET['quarter']) == $val) {
			$selected = "selected";
		}
		echo "<option " . $selected . " value=' " . $val . " '>" . ucwords($val) . "</option>";
	}
}?>
                            </select>
                            </div>

                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 ">
                            <button type="submit" class="btn btn-primary" >View</button>
                         </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <div class="clearfix"></div>
</div>


<div class="row">
    <div class="clearfix"></div>

    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th class='text-center'>Quarter year</th>
                        <th>Full Name</th>
                        <th class='text-center'>Earned leave (Used/Total)</th>
                        <th class='text-center'>Sick Leave (Used/Total)</th>
                        <th class='text-center'>Probation Leave (Used/Total)</th>
                        <th class='text-center'>ACTION</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
$main_quarter_list = array();
$prob_user_array = array();
$array_push = array();
// echo "<pre>";
// print_r($output_data['get_list']);exit;
$prob_user_data = get_prob_user();
if (isset($output_data["get_list"]) && !empty($output_data["get_list"]) && count($output_data["get_list"]) > 0) {

	$quarter_list = $output_data["get_list"];
	$leaq_year_list = array_unique(array_column($quarter_list, 'leaq_year'), SORT_NUMERIC);
	sort($leaq_year_list);
	$leaq_uacc_list = array_unique(array_column($quarter_list, 'leaq_uacc_fk'), SORT_NUMERIC);
	sort($leaq_uacc_list);
	$app_settings_8 = $this->config->item("app_settings_8");
	foreach ($leaq_year_list as $year_key => $year_value) {
		$next_year_dt = new DateTime("01-01-" . $year_value);
		$next_year_dt->add(new DateInterval('P1Y'));
		$next_year_y = $next_year_dt->format("Y");

		if (isset($prob_user_data) && !empty($prob_user_data)) {
			$count = 0;
			foreach ($quarter_list as $key => $value) {
				if ((in_array($value['leaq_uacc_fk'], $prob_user_data)) && (!in_array($value['leaq_uacc_fk'], $array_push))) {
					$prob_user_array[$count] = array(
						"quarter_title" => '2018-2019',
						"uacc_id" => $value['leaq_uacc_fk'],
						"first_name" => $value['first_name'],
						"last_name" => $value['last_name'],
						"uacc_email" => $value['uacc_email'],
						"leaq_sick_leave" => null,
						"total_max_leave" => null,
						"total_used_leave" => null,
						"quarter_list" => array(),
						"join_date" => $value['uacc_ext_join_date'],
					);
					$count++;
					array_push($array_push, $value['leaq_uacc_fk']);
				}
			}
		}

		// print_r($prob_user_array);
		// exit;
		foreach ($leaq_uacc_list as $uacc_key => $uacc_value) {
			$temp_array = array(
				"quarter_title" => null,
				"uacc_id" => null,
				"first_name" => null,
				"last_name" => null,
				"uacc_email" => null,
				"leaq_sick_leave" => null,
				"total_max_leave" => floatval(0),
				"total_used_leave" => floatval(0),
				"quarter_list" => array(),
				"join_date" => NULL,
			);

			foreach ($quarter_list as $quarter_key => $quarter_value) {
				if ((intval($quarter_value["uacc_id"]) === intval($uacc_value)) && (!in_array(intval($uacc_value), $prob_user_data))) {

					if (intval($quarter_value["leaq_year"]) === intval($year_value) && intval($quarter_value["leaq_quarter"]) === intval($app_settings_8["q1"]["DB_KEY"])) {
						$temp_array["quarter_title"] = $year_value . "-" . $next_year_y;
						$temp_array["uacc_id"] = $quarter_value["uacc_id"];
						$temp_array["first_name"] = $quarter_value["first_name"];
						$temp_array["last_name"] = $quarter_value["last_name"];
						$temp_array["uacc_email"] = $quarter_value["uacc_email"];
						$temp_array["leaq_sick_leave"] = $quarter_value["leaq_sick_leave"];
						$temp_array["quarter_list"][$app_settings_8["q1"]["DB_KEY"]] = array(
							"leaq_year" => $year_value,
							"leaq_quarter" => $app_settings_8["q1"]["DB_KEY"],
							"leaq_max_leave" => $quarter_value["leaq_max_leave"],
							"leaq_used_leave" => $quarter_value["leaq_used_leave"],
							"leaq_m1" => $quarter_value["leaq_m1"],
							"leaq_m2" => $quarter_value["leaq_m2"],
							"leaq_m3" => $quarter_value["leaq_m3"],
						);
						$temp_array["total_max_leave"] += floatval($quarter_value["leaq_max_leave"]);
						$temp_array["total_used_leave"] += floatval($quarter_value["leaq_used_leave"]);
					}
					if (intval($quarter_value["leaq_year"]) === intval($year_value) && intval($quarter_value["leaq_quarter"]) === intval($app_settings_8["q2"]["DB_KEY"])) {
						$temp_array["quarter_list"][$app_settings_8["q2"]["DB_KEY"]] = array(
							"leaq_year" => $year_value,
							"leaq_quarter" => $app_settings_8["q2"]["DB_KEY"],
							"leaq_max_leave" => $quarter_value["leaq_max_leave"],
							"leaq_used_leave" => $quarter_value["leaq_used_leave"],
							"leaq_m1" => $quarter_value["leaq_m1"],
							"leaq_m2" => $quarter_value["leaq_m2"],
							"leaq_m3" => $quarter_value["leaq_m3"],
						);
						$temp_array["total_max_leave"] += floatval($quarter_value["leaq_max_leave"]);
						$temp_array["total_used_leave"] += floatval($quarter_value["leaq_used_leave"]);
					}
					if (intval($quarter_value["leaq_year"]) === intval($year_value) && intval($quarter_value["leaq_quarter"]) === intval($app_settings_8["q3"]["DB_KEY"])) {
						$temp_array["quarter_list"][$app_settings_8["q3"]["DB_KEY"]] = array(
							"leaq_year" => $year_value,
							"leaq_quarter" => $app_settings_8["q3"]["DB_KEY"],
							"leaq_max_leave" => $quarter_value["leaq_max_leave"],
							"leaq_used_leave" => $quarter_value["leaq_used_leave"],
							"leaq_m1" => $quarter_value["leaq_m1"],
							"leaq_m2" => $quarter_value["leaq_m2"],
							"leaq_m3" => $quarter_value["leaq_m3"],
						);
						$temp_array["total_max_leave"] += floatval($quarter_value["leaq_max_leave"]);
						$temp_array["total_used_leave"] += floatval($quarter_value["leaq_used_leave"]);
					}
					if (intval($quarter_value["leaq_year"]) === intval($next_year_y) && intval($quarter_value["leaq_quarter"]) === intval($app_settings_8["q4"]["DB_KEY"])) {
						$temp_array["quarter_list"][$app_settings_8["q4"]["DB_KEY"]] = array(
							"leaq_year" => $next_year_y,
							"leaq_quarter" => $app_settings_8["q4"]["DB_KEY"],
							"leaq_max_leave" => $quarter_value["leaq_max_leave"],
							"leaq_used_leave" => $quarter_value["leaq_used_leave"],
							"leaq_m1" => $quarter_value["leaq_m1"],
							"leaq_m2" => $quarter_value["leaq_m2"],
							"leaq_m3" => $quarter_value["leaq_m3"],
						);
						$temp_array["total_max_leave"] += floatval($quarter_value["leaq_max_leave"]);
						$temp_array["total_used_leave"] += floatval($quarter_value["leaq_used_leave"]);
					}
				}
			}
			if (isset($temp_array["quarter_list"]) && !empty($temp_array["quarter_list"]) && count($temp_array["quarter_list"]) == 4) {
				array_push($main_quarter_list, $temp_array);
			}

		}
	}
}
//echo '<pre>';

foreach ($prob_user_array as $key => $value) {
	array_push($main_quarter_list, $value);
}
//print_r($main_quarter_list);
if (isset($main_quarter_list) && !empty($main_quarter_list) && count($main_quarter_list) > 0) {
	$i = 0;
	foreach ($main_quarter_list as $key => $value) {
		$i = $i + 1;
		$filter_year = '';
		$quarter_data = array();
		$id = "?quarter_title=" . $value["quarter_title"] . "&uacc_id=" . $value["uacc_id"];
		$title = $value["quarter_title"];

		$temp_year = explode("-", $value["quarter_title"]);
		$year_dt = new DateTime("01-01-" . $temp_year[0]);

		$temp_show_year = explode("-", $show_quarter);

		$filter_year = DateTime::createFromFormat('d/m/Y', "01/03" . "/" . $temp_show_year[1]);
		$filter_year = new Datetime($filter_year->format("Y-m-t") . " 23:59:59");

		$user_join_date = DateTime::createFromFormat('Y-m-d', $value['join_date']);

		if ($user_join_date != FALSE) {
			if ($user_join_date > $filter_year) {
				continue;
			}
		}

		if (($show_quarter != $title) && ($user_join_date == FALSE)) {
			continue;
		}

		$td4_str = '<span class="quarter_count"><lable class="label label-success">' . number_format(floatval($value["total_max_leave"]), 2) . '</label></span>';
		$td5_str = null;
		$probation_leave = get_probation_leave($value["uacc_id"]);
		$td_prob_leave = null;
		if (isset($probation_leave) && !empty($probation_leave)) {
			$td_prob_leave = '<span class="quarter_count"><lable class="label label-success">' . number_format(floatval($probation_leave['leaq_probation_leave']), 2) . '</label></span>';
		}

		if (floatval($value["total_used_leave"]) <= floatval($value["total_max_leave"])) {
			$td5_str = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($value["total_used_leave"]), 2) . '</label></span>';
		} else {
			$td5_str = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($value["total_used_leave"]), 2) . '</label></span>';
		}

		$user_type_a = get_user_status($value["uacc_id"]);
		$user_type = 0;
		if (isset($user_type_a['uacc_ext_join_status']) && !empty($user_type_a['uacc_ext_join_status'])) {
			$user_type = $user_type_a['uacc_ext_join_status'];
		}

		$used_prob_leave = NULL;
		$used_sick_leave = NULL;
		//if($user_type == 2)
		//{
		$leave = get_prob_user_usedleave($value["uacc_id"]);
		$used_sick_leave = get_user_used_sick_leave($value["uacc_id"], $temp_year);

		if (!empty($leave)) {
			$leave = $leave['leaq_used_leave'];
			if ($leave < 0) {
				$leave = 0;
			}
			if ($leave > $probation_leave['leaq_probation_leave']) {
				$used_prob_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leave), 2) . '</label></span>';
			} else {
				$used_prob_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leave), 2) . '</label></span>';
			}
		}
		//	}
		$td_sick_leave = null;
		$td_used_sick_leave = null;

		if (isset($value["leaq_sick_leave"]) && !empty($value["leaq_sick_leave"])) {
			$td_sick_leave = '<span class="quarter_count"><lable class="label label-success">' . number_format(floatval($value["leaq_sick_leave"]), 2) . '</label></span>';
		}
		$leave = 0;

		$leave = $used_sick_leave;
		if ($leave > $value["leaq_sick_leave"]) {
			$td_used_sick_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leave), 2) . '</label></span>';
		} else {
			$td_used_sick_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leave), 2) . '</label></span>';
		}

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			if ($user_type == 2  || $user_type == 3) {
				$edit_str = "<li></li>";
			}
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<button data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' class='btn btn-danger btn-circle list_delete_btn' ><i class='fa fa-close' aria-hidden='true'></i></button>";
		}

		echo '<tr data-id="' . $id . '">';
		echo "<td class='text-center' data-order='" . $year_dt->getTimestamp() . "'>" . $title . "</td>";
		$i = 0;
		$quarter_detail = '';
		$quarter_data = get_quarter_data($title, $value["uacc_id"]);
		foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
			$quarter_detail .= "Quarter " . ($i + 1) . ' : ';
			$quarter_detail .= $quarter_data[$i]['leaq_used_leave'] . ' / ' . $quarter_data[$i]['leaq_max_leave'] . '<br>';
			$i += 1;
		}

		echo "<td>" . strval($value["first_name"]) . " " . strval($value["last_name"]) . "</td>";
		// echo "<td>";
		// var_dump($user_join_date);
		// var_dump($temp_show_year);
		// echo "</td>";

		if ($user_type == 2 || $user_type == 3) {
			$td4_str = '';
			$td5_str = '';
			echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
		} else {
			//earned leave
			echo "<td class='text-center'>" . '<span data-popup="popover" data-html="true" title="<b>Leave Quarter Detail</b>" data-trigger="hover" data-placement="top" data-content=" ' . $quarter_detail . ' ">' . $td5_str . " / " . $td4_str . "<span></td>";
		}

		if ($td_sick_leave) {
			echo "<td class='text-center'>" . $td_used_sick_leave . " / " . $td_sick_leave . "</td>";
			//sick leave
		} else {
			echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
		}

		if ($td_prob_leave) {
			//prob leave
			echo "<td class='text-center'>" . $used_prob_leave . " / " . $td_prob_leave . "</td>";
		} else {
			echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
		}

		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
                    </tbody>
                </table>


</div>


<!-- for datatable code -->

<script type="text/javascript">

    $(document).ready(function () {

        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[1, "asc"]],
            'iDisplayLength': -1,
            columnDefs: [{orderable: false, targets: [2,3,4,5]},{visible : false, targets : [0]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });


        $("#req_year").datetimepicker({
            format: 'YYYY',
        });
    });
</script>
<!-- /for datatable code -->