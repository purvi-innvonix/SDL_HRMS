<?php
// Created By: Chetan Kukadiya
// Date: 27-04-2018

$attd_data = array();
$req_view_from_date = $req_view_to_date = $user_account = $department = null;
$is_admin = $this->auth->is_admin();
$current_uacc_id = $current_user['uacc_id'];
$user_list = get_user_active_short_list();
$department_list = get_department_list();

$my_view_from_date = $output_data['my_view_from_date'];
$my_view_to_date = $output_data['my_view_to_date'];

$in_out_total_avgd = "00:00:00";
$present_day = 0;

if (isset($output_data, $output_data['get_my_list']) && !empty($output_data['get_my_list'])) {
	$attd_data = $output_data["get_my_list"]['daily'];
	$attd_data_avg = $output_data["get_my_list"]['monthly'];
	$is_success = true;

	if (isset($attd_data_avg) && !empty($attd_data_avg)) {
		if (isset($attd_data_avg[$current_uacc_id]) && !empty($attd_data_avg[$current_uacc_id])) {
			$in_out_total_avgd = (isset($attd_data_avg[$current_uacc_id]["average_hours"]) ? $attd_data_avg[$current_uacc_id]["average_hours"] : "");
			$present_day = (isset($attd_data_avg[$current_uacc_id]["present_day"]) ? $attd_data_avg[$current_uacc_id]["present_day"] : "");
		}
	}
}
?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <ul class="nav">
        <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
        <input type="hidden" name="view" value="MyTimeTrack">
            <div class="salary_generate_div">
                <div class="row">
                    <div class=" col-lg-11 col-md-11 col-sm-12 col-xs-12">
                        <div class="form-group">
                        <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12">
                            <label class="control-label" for="my_view_from_date">From:</label>
                            <input type="text" class="form-control has-required" id="my_view_from_date" name="my_view_from_date" value="<?php echo $my_view_from_date; ?>" placeholder="DD-MM-YYYY" required  autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12">
                            <label class="control-label" for="my_view_to_date">To:</label>
                            <input type="text" class="form-control has-required" id="my_view_to_date" name="my_view_to_date" value="<?php echo $my_view_to_date; ?>" placeholder="DD-MM-YYYY" required autocomplete="off">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                            <label class="control-label">&nbsp;</label>
                            <div class="clearfix"></div>
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
                        <div class="col-lg-6 col-md-4 col-sm-3 col-xs-12">
                         <?php
                            echo "<span class='avg-hours-span'>Present Day - " . $present_day . ",&nbsp;&nbsp;Monthly Avg Hours - " . $in_out_total_avgd . " </span>";
                        ?>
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
            <span class="icon"> &nbsp;</span>
            <span class="col-lg-4 col-md-4 col-sm-4 col-xs-4">Date</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">First In</span>
            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ">Last Out</span>
            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3 ">Avg Hours</span>
        </div>
    </div>
</div>
<?php
$no = 0;
$setting_average_hours = getDayHoursSetting();
$average_day_hours = $setting_average_hours->average_day_hours;
$average_halfday_hours = $setting_average_hours->average_halfday_hours;

if (isset($attd_data) && !empty($attd_data)) {
	foreach ($attd_data as $attd) {
		$in_out_avg = array();
		if (isset($attd['date']) && !empty($attd['date'])) {
			foreach ($attd['date'] as $date) {
				$edit_str = $delete_str = $view_str = NULL;
				$uacc_id = $attd['uacc_id'];
				$user_name = $attd['user_name'];
				$adate = date('d-m-Y', strtotime($date['date']));
				$date_1 = NULL;
				$date_1 = DateTime::createFromFormat('d-m-Y', $adate);

				$in_out_total = date('H:i:s', strtotime($date['in_out_total']));
				$border = "";
				if ($date['status'] != 1) {
					$border = "miss-punch";
				}

				/*$half_hours = date('H:i:s', strtotime('07:00:00'));
				$less_hours = date('H:i:s', strtotime('04:30:00'));*/

                $half_hours = date('H:i:s', strtotime($average_day_hours));
                $less_hours = date('H:i:s', strtotime($average_halfday_hours));

				if ($in_out_total < $less_hours) {
					$border = "miss-punch";
				} else {
					if ($in_out_total < $half_hours) {
						if (checkLeaveDateExists($attd['uacc_id'], $adate, $adate)) {

						} else {
							$border = "miss-punch";
						}
					}
				}

				if (isset($date['in_out']) && !empty($date['in_out'])) {
					$in_out_count = count($date['in_out']) - 1;
					$in_time = (isset($date['in_out'][0]['in_time']) && $date['in_out'][0]['in_time'] ? $date['in_out'][0]['in_time'] : 'NULL');
					$out_time = (isset($date['in_out'][0]['out_time']) && $date['in_out'][0]['out_time'] ? $date['in_out'][0]['out_time'] : 'NULL');
                    $is_entry_out_time_flag = (isset($date['in_out'][0]['is_entry_out_time']) && $date['in_out'][0]['is_entry_out_time'] ? $date['in_out'][0]['is_entry_out_time'] : FALSE);

					if ($in_out_count > 0) {
						$out_time = (isset($date['in_out'][$in_out_count]['out_time']) && $date['in_out'][$in_out_count]['out_time'] ? $date['in_out'][$in_out_count]['out_time'] : 'NULL');
					}
				}
				?>
                <div class="accordion <?=$border?>" id="accordion1<?=$no?>" role="tablist" aria-multiselectable="true">
                    <div class="panel">
                        <div class="panel-title">
                            
                            <span class="icon"><a class="panel-heading collapsed theme-color" role="tab" id="headingOne1" data-toggle="collapse" data-parent="#accordion1<?=$no?>" href="#collapse1<?=$no?>" aria-expanded="true" aria-controls="collapse">
                                <i class="icon-arrow-right22"></i>
                            </a>
                            </span>
                            <span class="col-lg-4 col-md-4 col-sm-4 col-xs-4"><?=$adate?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$in_time?></span>
                            <span class="col-lg-2 col-md-2 col-sm-2 col-xs-2 "><?=$out_time?></span>
                            <span class="col-lg-3 col-md-3 col-sm-3 col-xs-3 "><?=$date['status'] ? $in_out_total : '00:00:00'?>

                                <?php if (!getMisspunchRequestInfo($uacc_id, $date_1->format('Y-m-d'))) {
                                    $currentDate = new DateTime();
                                    if ($date_1->format('Y-m-d') !== $currentDate->format('Y-m-d')) {
                                        if ($date['status'] == 0) {?>
                                                <i class="icon-paperplane  send-misspunch" data-date="<?=$adate?>"></i>
                                           <?php 
                                        }
                                    }?>
                                <!--  <i class="icon-pencil7 edit-misspunch" data-date="<?=$adate?>"></i> -->
                                <?php }?>
                            </span>

                        </div>

                        <div id="collapse1<?=$no?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="true">
                            <div class="panel-body text-center">
                            <div class="col-lg-offset-3 col-md-offset-3 col-lg-6 col-md-6 col-sm-12 col-xs-12">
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
                                        <?php if($time['is_entry_out_time'] == 1){?>
                                        <tr style="background-color: #d88a8a;">
                                        <?php }else{?>
                                        <tr>
                                        <?php }?>
                                             <!-- $is_entry_out_time_flag -->
                                            <td><?=$time['in_time']?></td>
                                            <td><?=$time['out_time']?></td>
                                            <td><?=$time['total_time']?></td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <th></th>
                                            <th>Total Hours</th>
                                            <th><?=$date['status'] ? $in_out_total : '00:00:00'?></th>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                                </div>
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