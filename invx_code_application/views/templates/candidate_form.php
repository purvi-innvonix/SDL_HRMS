<?php
$logo_path_url = base_url() . $this->config->item("salary_logo_path");
$orgLogo = getOrganizationLogo();
$orgLogoPath = $logo_path_url.$orgLogo;
?>
<!DOCTYPE html>
<html>

<head>
	<title></title>
</head>

<body>
	<table style="width:100%;line-height: 20px;" border="0" cellpadding="0" cellspacing="0" width="100%">
		<tbody>
			<tr>
				<td style="text-align:center;">
					<img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo" width="200">
					<?php /*<img src="<?php echo FCPATH . 'assets/images/invx_logo2.png'; ?>" width="200" /> */?>
				</td>
			</tr>
			<tr>
				<td style="text-transform: uppercase;text-align: center;font-size: 18px; font-weight: 600;"><strong>PRE-INTERVIEW CANDIDATE DETAILS</strong></td>
			</tr>
			<tr>
				<td style="text-align: right"><b>Date: </b><?=date('d-m-Y')?></td>
			</tr>
			<?php if($test == true){ ?>
			<tr>
				<td style="text-transform: uppercase;"><b>NAME: </b><?=ucfirst($candidate['cand_first_name'])?> <?=ucfirst($candidate['cand_middle_name'])?> <?=ucfirst($candidate['cand_last_name'])?></td>
			</tr>
			<tr style="">
				<td></td>
			</tr>
			<tr>
				<td style="width:100%;">
					<table style="width:100%;;">
						<tr>
							<td style="width:20%"></td>
							<td style="width:60%;">
								<table border="1" cellspacing="0" cellpadding="3" style="width:100%;margin:0 auto;display: inline-block;">
									<tr>
										<td style="text-align: center" colspan="5"><b>Written Test</b></td>
									</tr>
									<tr>
										<td style="text-align:center"><b>Sr#</b></td>
										<td style="text-align:center"><b>Test</b></td>
										<td style="text-align:center"><b>Marks</b></td>
										<td style="text-align:center"><b>Attempted</b></td>
										<td style="text-align:center"><b>Percentage</b></td>
									</tr>
									<?php $count = 1; ?>
									<?php if(isset($aptitude_test)){ ?>
									<tr>
										<td style="text-align: center;"><?=$count++;?></td>
										<td><?=$aptitude_test?></td>
										<td style="text-align: center;"><?=$total_apptitude_correct_ans?>/<?=$total_apptitude_question?></td>
										<td style="text-align: center;"><?=$total_apptitude_attempted_question?></td>
										<td style="text-align: center;"><?=round($total_apptitude_correct_ans/$total_apptitude_question*100,2)?>%</td>
									</tr>
									<?php } ?>
									<?php if(isset($technical_test)){ ?>
									<tr>
										<td style="text-align: center;"><?=$count++;?></td>
										<td><?=$technical_test?></td>
										<td style="text-align: center;"><?=$total_technical_correct_ans?>/<?=$total_technical_question?></td>
										<td style="text-align: center;"><?=$total_technical_attempted_question?></td>
										<td style="text-align: center;"><?=round($total_technical_correct_ans/$total_technical_question*100,2)?>%</td>
									</tr>
									<?php } ?>
									<tr style="background-color: #b0bacc">
										<td style="text-align: center;" colspan="2"><b>Total</b></td>
										<td style="text-align: center;"><b><?=$marks?>/<?=$total_questions?></b></td>
										<td style="text-align: center;"><b></b></td>
										<td style="text-align: center;"><b></b></td>
									</tr>
								</table>
							</td>
							<td style="width:20%"></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr style="">
				<td></td>
			</tr>
			<tr style="">
				<td style="border-top:2px solid black;"></td>
			</tr>
			<?php }else{ ?>
			<tr style="">
				<td style="border-top:2px solid black;"></td>
			</tr>
			<?php } ?>
			<tr>
				<td><b>Name: </b><?=ucfirst($candidate['cand_first_name'])?> <?=ucfirst($candidate['cand_middle_name'])?> <?=ucfirst($candidate['cand_last_name'])?></td>
			</tr>
			<tr>
				<td>
					<table style="width:100%" cellspacing="0">
						<tr>
							<td><b>Designation Apply: </b><?=$candidate['cand_applied_for']?></td>
							<td><b>Your Professional: </b><?=$candidate['cand_level']?></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td style="margin:0;" border="0">
					<table style="width:100%;margin:0;" cellspacing="0">
						<tr>
							<td><b>Contact No: </b>+91<?=$candidate['cand_contact_no_1']?></td>
							<td><b>Alternate No: </b>+91<?=$candidate['cand_contact_no_2']?></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<b>Present Address: </b><?=$candidate['cand_address']?>
				</td>
			</tr>
			<tr>
				<td>
					<b>Permanent Address: </b><?=$candidate['cand_per_address']?>
				</td>
			</tr>
			<tr>
				<td>
					<table style="width:100%" cellspacing="0">
						<tr>
							<td><b>Date-of-Birth: </b><?=date('d-m-Y',strtotime($candidate['cand_dob']))?></td>
							<td><b>Gender: </b><?=$candidate['cand_gender']?></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<table style="width:100%" cellspacing="0">
						<tr>
							<td><b>Email ID: </b><?=$candidate['cand_email']?></td>
							<td><b>Marital Status: </b><?=$candidate['cand_marital_status']?></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<table style="width:100%" cellspacing="0">
						<tr>
							<td>
								<b>Total Experience: </b><?=$candidate['cand_exp_year']?> Year <?=$candidate['cand_exp_month']?> Month
							</td>
							<td>
								<b>Expected CTC p.m.: </b> <span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span> <?=money_format('%!i', $candidate['cand_expectation'])?>
							</td>
							<td>
								<b>Notice Period: </b><?=$candidate['cand_notice_period']?>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<th><strong>Education Qualifications:</strong></th>
			</tr>
			<tr>
				<td>
					<table style="width:100%;border-spacing:0;line-height: 15px;" border="1" cellspacing="0" cellpadding="5">
						<thead>
							<tr style="font-weight: bold;">
								<th style="text-align:center">Qualification / Cource / Degree</th>
								<th style="text-align:center">Board / University / Institute</th>
								<th style="text-align:center">Year</th>
								<th style="text-align:center">Percentage / Marks</th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($education) && !empty($education)){ ?>
							<?php foreach($education as $edu){ ?>
							<tr>
								<td height="15"><?=$edu['qualification']?></td>
								<td height="15"><?=$edu['university']?></td>
								<td height="15"><?=$edu['passing_year']?></td>
								<td height="15"><?=$edu['percentage']?>%</td>
							</tr>
							<?php } ?>
							<?php }else{ ?>
							<tr>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<th><strong>Work Experience: </strong></th>
			</tr>
			<tr>
				<td>
					<table style="width:100%;border-spacing:0;line-height: 15px;" border="1" cellspacing="0" cellpadding="5">
						<thead>
							<tr style="font-weight: bold;">
								<th style="text-align:center">Company</th>
								<th style="text-align:center">Designation</th>
								<th style="text-align:center">From-To</th>
								<th style="text-align:center">CTC PM</th>
								<th style="text-align:center">In Hand PM</th>
								<th style="text-align:center">Last Increase Month+Year</th>
								<th style="text-align:center">Reason for leaving</th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($work) && !empty($work)){ ?>
							<?php foreach($work as $wk){ ?>
							<?php if($wk['company'] != "" || $wk['designation'] != "" || $wk['exp_period'] != "" || $wk['salary'] != "" || ($wk['in_hand_pm'] != "" && $wk['in_hand_pm'] > 0) || $wk['last_increase_month_year'] != "" || $wk['reason_for_leave'] != ""){ ?>
							<tr>
								<td height="15"><?=$wk['company']?></td>
								<td height="15"><?=$wk['designation']?></td>
								<td height="15"><?=$wk['exp_period']?></td>
								<td height="15"><span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span> <?=money_format('%!i', $wk['salary'])?></td>
								<td height="15"><span style="font-family: DejaVu Sans; sans-serif;">&#8377; </span> <?=money_format('%!i', $wk['in_hand_pm'])?></td>
								<td height="15"><?=$wk['last_increase_month_year']?></td>
								<td height="15"><?=$wk['reason_for_leave']?></td>
							</tr>
							<?php } ?>
							<?php } ?>
							<?php }else{ ?>
							<tr>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
								<td height="15"></td>
							</tr>
							<?php } ?>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					<b>Have you ever applied / worked for this company before? </b> <?=$candidate['cand_iswork_before'] == 1 ? 'Yes' : 'No'?>
				</td>
			</tr>
			<tr>
				<td>
					<b>If yes,please explain: </b> <?=$candidate['cand_current_company_explanation']?>
				</td>
			</tr>
			<tr>
				<td>
					<b>Do you have any friends or relatives working for this company? </b> <?=$candidate['cand_is_friend_relative_compnay'] == 1 ? 'Yes' : 'No'?>
				</td>
			</tr>
			<tr>
				<td>
					<b>If yes,state Name & Position: </b><?=$candidate['cand_friend_relative_names']?>
				</td>
			</tr>
			<tr style="margin-top:20px;">
				<td><b>What aspects of your past / present jobs have been most challenging?</b><br />
					<?=$candidate['past_job_challenging']?>
				</td>
			</tr>
			<tr style="margin-top:20px;">
				<td><b>Tell me about a professional challenge you've faced and how it was resolved?</b><br />
					<?=$candidate['professional_challenge']?>
				</td>
			</tr>
			<tr style="margin-top:20px;">
				<td><b>What do you consider to be your strength?</b><br />
					<?=$candidate['strength']?>
				</td>
			</tr>
			<tr style="margin-top:20px;">
				<td><b>What do you consider to be your weaknesses?</b><br />
					<?=$candidate['weaknesses']?>
				</td>
			</tr>
			<tr style="margin-top:20px;">
				<td><b>Tell me why you think you would be a good fit for this position:</b><br />
					<?=$candidate['good_fit_position']?>
				</td>
			</tr>
		</tbody>
	</table>
</body>

</html>