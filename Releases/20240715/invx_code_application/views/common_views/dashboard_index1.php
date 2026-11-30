<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="clearfix"></div>
<?php
$leaveurl = base_url(uri_string()) . '/getLeaveData';
$profile_path = base_url() . $this->config->item('profile_path');
$leave_primary_type_list = $this->config->item("app_settings_14");
$leaveChartData = $upcomingBirthday = $completedYear = $absentEmp = $completedProbation = $currentOpenings = [];
$week_from_date = $week_to_date = $current_date = '';

$is_admin = $this->auth->is_admin();
$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

if (isset($output_data) && !empty($output_data)) {
	if (isset($output_data['leave']) && !empty($output_data['leave'])) {
		array_push($leaveChartData, ['Present', $output_data['leave']['present']]);
		array_push($leaveChartData, ['Absent', $output_data['leave']['absent']]);

		if (isset($output_data['leave']['data']) && !empty($output_data['leave']['data'])) {
			foreach ($output_data['leave']['data'] as $value) {
				$absentEmp[$value['uacc_id']] = $value;
			}
		}
	}

	if (isset($output_data['upcomingBirthday']) && !empty($output_data['upcomingBirthday'])) {
		$upcomingBirthday = $output_data['upcomingBirthday'];
	}
	if (isset($output_data['completedYear']) && !empty($output_data['completedYear'])) {
		$completedYear = $output_data['completedYear'];
	}
	if (isset($output_data['completedProbation']) && !empty($output_data['completedProbation'])) {
		$completedProbation = $output_data['completedProbation'];
	}
	if (isset($output_data['currentOpenings']) && !empty($output_data['currentOpenings'])) {
		$currentOpenings = $output_data['currentOpenings'];
	}

	if (isset($output_data['week_from_date']) && !empty($output_data['week_from_date'])) {
		$week_from_date = date('d-m-Y', strtotime($output_data['week_from_date']));
	}
	if (isset($output_data['week_to_date']) && !empty($output_data['week_to_date'])) {
		$week_to_date = date('d-m-Y', strtotime($output_data['week_to_date']));
	}
	if (isset($output_data['current_date']) && !empty($output_data['current_date'])) {
		$current_date = date('d-m-Y', strtotime($output_data['current_date']));
	}
}
?>
<div class="row dashboard">
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div id="leave" class="panel panel-white">
        	<div class="panel-heading">
        		<h6 class="panel-title">Leave Summary</h6>
        		<div class="heading-elements">
					<ul class="icons-list">
                		<li class="refresh"><i class="icon-sync"></i></li>
                		<li class="list" style="display: none;"><i class="icon-pie-chart3"></i></li>
                		<li class="graph"><i class="icon-list-unordered"></i></li>
                	</ul>
            	</div>
        	</div>
            <div class="panel-body">
            	<div class="graph" id="leaveChart" style="width:100%;height:300px;"></div>
            	<div class="list" id="leaveReports" style="display: none;">
					<ul class="media-list">
					<?php
if (isset($absentEmp) && !empty($absentEmp)) {
	?>
	<?php
foreach ($absentEmp as $user) {
		$classname = "label-info";

		$url = base_url() . 'assets/images/profile_placeholer.png';
		$name = ucwords($user['first_name'] . ' ' . $user['last_name']);
		if (isset($user['profile_picture']) && !empty($user['profile_picture'])) {
			$url = $profile_path . $user['profile_picture'];
		}
		$date = date('d-m-Y', strtotime($user['leav_start_date'])) . ' To ' . date('d-m-Y', strtotime($user['leav_end_date']));

		$leave_primary_type_key = array_search($user['leav_primary_type'], array_column($leave_primary_type_list, 'key'));

		$leave_status_list = $this->config->item("app_settings_7");
		$leave_status_key = array_search($user['leav_status'], array_column($leave_status_list, 'key'));
		$status = $leave_status_list[$leave_status_key]['value'];

		if ($leave_primary_type_key !== false) {
			$date .= " (" . $leave_primary_type_list[$leave_primary_type_key]['value'] . ")";
		}

		if ($user['leav_status'] == 2) {
			$classname = "label-success";
		}

		?>
	<li class="media">
		<div class="media-left">
			<img src="<?=$url?>" class="img-circle img-xs" alt="">
		</div>
		<div class="media-body">
			<a href="<?=base_url() . 'leave/leave_application?tab=2&user_account=' . $user['leav_uacc_id'] . '&from_date=&to_date=&leave_status=All&leave_type=All'?>"><?=$name?>
			<label class="label pull-right <?=$classname?>"><?=$status?></label>
			<small class="display-block text-muted"><?=$date?></small></a>
		</div>
	</li>
<?php
}
} else {
	?>
	<li class="media">No any employee is absent.</li>
<?php
}
?>
					</ul>
            	</div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div id="birthday" class="panel panel-white panel-height">
        	<div class="panel-heading">
        		<h6 class="panel-title">Upcoming Birthday</h6>
        	</div>
            <div class="panel-body">
            	<div class="date-title text-center"><strong><?=$week_from_date?> To <?=$week_to_date?></strong></div>
            	<div class="table-responsive">
				<table class="table text-nowrap">
					<thead>
						<tr>
							<th>Name</th>
							<th>BirthDate</th>
							<th>Designation</th>
						</tr>
					</thead>
					<tbody>
					<?php
if (isset($upcomingBirthday) && !empty($upcomingBirthday)) {
	?>
	<?php
foreach ($upcomingBirthday as $user) {
		$url = base_url() . 'assets/images/profile_placeholer.png';
		$name = ucwords($user['first_name'] . ' ' . $user['last_name']);
		if (isset($user['profile_picture']) && !empty($user['profile_picture'])) {
			$url = $profile_path . $user['profile_picture'];
		}
		$birthdate = date('d-m-Y', strtotime($user['uacc_dob']));
		$birthdate_d = date('d', strtotime($user['uacc_dob']));
		$birthdate_m = date('m', strtotime($user['uacc_dob']));
		$todaybirthday = '';
		$current_date_d = date('d', strtotime($current_date));
		$current_date_m = date('m', strtotime($current_date));
		if ($birthdate_d == $current_date_d && $birthdate_m == $current_date_m) {
			$todaybirthday = 'today';
		}
		?>
							<tr class="<?=$todaybirthday?>">
								<td>
									<div class="media-left media-middle">
										<img src="<?=$url?>" class="img-circle img-xs" alt="">
									</div>
									<div class="media-body media-middle">
										<div class="media-heading">
											<?=$name?>
										</div>
									</div>
								</td>
								<td>
									<?=$birthdate?>
								</td>
								<td>
									<?=$user['desg_name']?>
								</td>
							</tr>
<?php
}
}
?>

					</tbody>
				</table>
				</div>
			</div>
        </div>
    </div>
                <?php
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_view"))) {
	?>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="panel panel-white panel-height">
            <div class="panel-body tabbable">
            	<ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified navbar-tabs">
					<li class="active">
						<a href="#probation" class="text-size-small text-uppercase" data-toggle="tab" aria-expanded="false">
							Probation Completed
						</a>
					</li>
					<li class="">
						<a href="#yearCompleted" class="text-size-small text-uppercase" data-toggle="tab" aria-expanded="false">
							Year Completed
						</a>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane fade active in" id="probation">
						<div class="date-title text-center"><strong><?=$week_from_date?> To <?=$week_to_date?></strong></div>
		            	<div class="table-responsive">
						<table class="table text-nowrap">
							<thead>
								<tr>
									<th>Name</th>
									<th>Designation</th>
									<th>Completion Date</th>
								</tr>
							</thead>
							<tbody>
							<?php
if (isset($completedProbation) && !empty($completedProbation)) {
		?>
			<?php
foreach ($completedProbation as $user) {
			$url = base_url() . 'assets/images/profile_placeholer.png';
			$name = ucwords($user['first_name'] . ' ' . $user['last_name']);
			if (isset($user['profile_picture']) && !empty($user['profile_picture'])) {
				$url = $profile_path . $user['profile_picture'];
			}
			$join_date_d = date('d', strtotime($user['uacc_ext_join_date']));
			$join_date_m = date('m', strtotime($user['uacc_ext_join_date']));
			$join_date_y = date('Y', strtotime($user['uacc_ext_join_date']));
			$today = '';
			$current_date_d = date('d', strtotime($current_date));
			$current_date_m = date('m', strtotime($current_date));
			$current_date_y = date('Y', strtotime($current_date));
			$join_date = date('d-m-Y', strtotime($join_date_d . '-' . $current_date_m . '-' . $current_date_y));

			if ($join_date_d == $current_date_d) {
				$today = 'today';
			}
			?>
									<tr class="<?=$today?>">
										<td>
											<div class="media-left media-middle">
												<img src="<?=$url?>" class="img-circle img-xs" alt="">
											</div>
											<div class="media-body media-middle">
												<div class="media-heading">
													<?=$name?>
												</div>
											</div>
										</td>
										<td>
											<?=$user['desg_name']?>
										</td>
										<td>
											<?=$join_date?>
										</td>
									</tr>
		<?php
}
	}
	?>

							</tbody>
						</table>
						</div>
					</div>
					<div class="tab-pane fade" id="yearCompleted">
						<div class="date-title text-center"><strong><?=$week_from_date?> To <?=$week_to_date?></strong></div>
		            	<div class="table-responsive">
						<table class="table text-nowrap">
							<thead>
								<tr>
									<th>Name</th>
									<th>Designation</th>
									<th>Completion Date</th>
									<th>Completed Year</th>
								</tr>
							</thead>
							<tbody>
							<?php
if (isset($completedYear) && !empty($completedYear)) {
		?>
			<?php
foreach ($completedYear as $user) {
			$url = base_url() . 'assets/images/profile_placeholer.png';
			$name = ucwords($user['first_name'] . ' ' . $user['last_name']);
			if (isset($user['profile_picture']) && !empty($user['profile_picture'])) {
				$url = $profile_path . $user['profile_picture'];
			}
			$join_date_d = date('d', strtotime($user['uacc_ext_join_date']));
			$join_date_m = date('m', strtotime($user['uacc_ext_join_date']));
			$join_date_y = date('Y', strtotime($user['uacc_ext_join_date']));
			$today = '';
			$current_date_d = date('d', strtotime($current_date));
			$current_date_m = date('m', strtotime($current_date));
			$current_date_y = date('Y', strtotime($current_date));
			$join_date = date('d-m-Y', strtotime($join_date_d . '-' . $join_date_m . '-' . $current_date_y));

			if ($join_date_d == $current_date_d && $join_date_m == $current_date_m) {
				$today = 'today';
			}
			?>
									<tr class="<?=$today?>">
										<td>
											<div class="media-left media-middle">
												<img src="<?=$url?>" class="img-circle img-xs" alt="">
											</div>
											<div class="media-body media-middle">
												<div class="media-heading">
													<?=$name?>
												</div>
											</div>
										</td>
										<td>
											<?=$user['desg_name']?>
										</td>
										<td>
											<?=$join_date?>
										</td>
										<td class="text-center">
											<?=($current_date_y - $join_date_y)?>
										</td>
									</tr>
		<?php
}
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
    <?php }?>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="panel panel-white panel-height">
        	<div class="panel-heading">
        		<h6 class="panel-title">Current Opening</h6>
        	</div>
            <div class="panel-body">
            	<div class="table-responsive">
				<table class="table text-nowrap">
					<thead>
						<tr>
							<th>Sr. No</th>
							<th>Title</th>
							<th>No. Of Opening</th>
						</tr>
					</thead>
					<tbody>
					<?php
if (isset($currentOpenings) && !empty($currentOpenings)) {
	$op_count = 1;
	foreach ($currentOpenings as $opening) {
		?>
							<tr>
								<td><?=$op_count++?></td>
								<td>
									<?=$opening['car_name']?>
								</td>
								<?php $htmldesc = htmlspecialchars($opening['car_desc']);
									$passvalue = htmlspecialchars_decode($htmldesc);
								 ?>
								<!-- <td><abbr title="<?php echo $opening['car_desc']; ?>">
									<?=$opening['no_of_opening']?>
								</abbr></td> -->
								<td> <span data-container="body" data-toggle="popover" data-placement="top" data-content="<?php echo strip_tags($passvalue); ?>"><?=$opening['no_of_opening']?> </span></td>

							</tr>
	<?php }
}
?>
					</tbody>
				</table>
				</div>
			</div>
        </div>
    </div>
</div>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
	google.charts.load('current', {'packages':['corechart']});
	google.charts.setOnLoadCallback(drawLeaveChart);

	var leaveChartData = jQuery.parseJSON('<?php echo json_encode($leaveChartData); ?>');
	var leaveChart;
	var options;

	var leaveurl = "<?=$leaveurl?>";

	function drawLeaveChart() {
  		var data = new google.visualization.DataTable();
		data.addColumn('string', 'Label');
		data.addColumn('number', 'P/A');
		data.addRows(leaveChartData);

		options = {
			fontName: 'Proxima Nova',
            chartArea: { width: '100%', height: '100%' },
            is3D: 'true',
            //pieHole: 0.4,
            pieSliceText: 'value',
            colors: ['#4CAF50','#F44336'],
            titlePosition: 'none',
        };

		leaveChart = new google.visualization.PieChart(document.getElementById('leaveChart'));
		//google.visualization.events.addListener(leaveChart, 'select', selectHandler);
		leaveChart.draw(data, options);
	}

	$(document).on('click',"#leave .icons-list .graph, #leave .icons-list .list",function(){
		$('#leave .graph').toggle();
		$('#leave .list').toggle();
	});

    $(document).on('click',"#leave .refresh", function() {
    	var block_el = $("#leave");
    	$.ajax({
            url: leaveurl,
            cache: false,
            beforeSend: function () {
                $(block_el).block({
                    message: '<i class="icon-spinner4 spinner"></i>',
                    overlayCSS: {
                        backgroundColor: '#000',
                        opacity: 0.8,
                        cursor: 'wait'
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'transparent'
                    }
                });
            },
            success: function (response) {
                if(typeof response.leave != "undefined"){
        			var data = new google.visualization.DataTable();
					data.addColumn('string', 'Label');
					data.addColumn('number', 'P/A');
					data.addRow(['Present', response.leave.present]);
					data.addRow(['Absent', response.leave.absent]);
        			leaveChart.draw(data, options);
                }
                var userStr = "";
                if(typeof response.users != "undefined"){
                	if(response.users.length === 0){
                		userStr += '<li class="media">No any employee is absent.</li>';
                	}else{
	                	$.each(response.users, function(k, v) {
	                		var classname = "label-info";
							// var status = "P";
	      //           		if(v.status == 0){
	      //           			classname = "bg-danger-400";
							// 	status = "A";
	      //           		}
						    if(v.lstatus == 2){
						    	classname = "label-success";
						    }
			                userStr += '<li class="media">'+
								'<div class="media-left">'+
									'<img src="'+v.url+'" class="img-circle img-xs" alt="">'+
								'</div>'+
								'<div class="media-body">'+
									//'<a href="#">'+
										v.name+
										'<label class="label '+classname+' pull-right">'+v.status+'</label>'+
									//'</a>'+
									'<small class="display-block text-muted">'+v.date+'</small>'+
								'</div>'+
							'</li>';
						});
	                }
				}
				$('#leave #leaveReports ul.media-list').empty().html(userStr);
            },
            error: function (xhr, ajaxOptions, thrownError) {

            },
            complete: function () {
                $(block_el).unblock();
            }
        });
    });
</script>
<!--Load the AJAX API-->
<script type="text/javascript">
	  // function selectHandler() {
	  //   var selectedItem = leaveChart.getSelection()[0];
	  //   var value = data.getValue(selectedItem.row, 0);
	  //   alert('The user selected ' + value);
	  // }
</script>
