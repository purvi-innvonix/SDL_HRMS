<?php
$radio_checked = "";
$radio_disabled = "";
$readonly = "";
$is_exit_form_submit = $resignation_details['is_exit_form_submit'];
?>
<div class="exit-form-container" style="width: 100%">
	<div class="row display-sub-reasons" style="display: block">
		<div class="exit-division-title">
			<h6><b>Personal Details</b></h6>
		</div>
		<div class="col-md-6 col-sm-6 col-xs-6">
			<label class="control-label col-md-4 col-sm-4 col-xs-4 label-dis-left font-bold-exit">Name:</label>
			<label class="control-label col-md-6 col-sm-6 col-xs-6 label-dis-left"><?= $user_accounts['first_name']." ".$user_accounts['last_name']; ?></label>
		</div>
				<?php
					$get_designation_list = get_designation_list($user_accounts['uacc_ext_designation']);
					$designation_title = $get_designation_list[0]['desg_name'];
				?>
		<div class="col-md-6 col-sm-6 col-xs-6">
			<label class="control-label col-md-4 col-sm-4 col-xs-4 label-dis-left font-bold-exit">Designation:</label>
			<label class="control-label col-md-6 col-sm-6 col-xs-6 label-dis-left"><?= $designation_title; ?></label>
		</div>
				<?php
					$get_reporting_details = get_user_name($user_accounts['uacc_ext_report_to_uacc_fk']);
					$report_first_name = $get_reporting_details->first_name;
					$report_last_name = $get_reporting_details->last_name;
					$report_full_name = $report_first_name." ".$report_last_name;
				?>
		<div class="col-md-6 col-sm-6 col-xs-6">
			<label class="control-label col-md-4 col-sm-4 col-xs-4 label-dis-left text-nowrap font-bold-exit">Reporting Authority:</label>
			<label class="control-label col-md-6 col-sm-6 col-xs-6 label-dis-left"><?= $report_full_name; ?></label>
		</div>
			<?php 
			 	$user_join_date = strtotime($user_accounts['uacc_ext_join_date']);
			 	$uacc_ext_join_date = date("d-M-Y", $user_join_date); 
			?>
		<div class="col-md-6 col-sm-6 col-xs-6">
			<label class="control-label col-md-4 col-sm-4 col-xs-4 label-dis-left font-bold-exit">Date of Joining:</label>
			<label class="control-label col-md-6 col-sm-6 col-xs-6 label-dis-left"> <?= $uacc_ext_join_date; ?></label>
		</div>
			<?php
				$field_value = "";
	            if(isset($resignation_details['extended_notice_period_date']) && !empty($resignation_details['extended_notice_period_date'])){
	              $extended_notice_period_date = $resignation_details['extended_notice_period_date'];
	              $extended_notice_period_date = date_create($extended_notice_period_date);
	              $date_of_leaving = date_format($extended_notice_period_date,"d-M-Y ");
	            }else{
	              if($leave_extended_date){
	                $leave_extended_date_display = date_create($leave_extended_date);
	                $date_of_leaving = date_format($leave_extended_date_display,"d-M-Y");
	              }
	            }
			?>
		<div class="col-md-6 col-sm-6 col-xs-6">
			<label class="control-label col-md-4 col-sm-4 col-xs-4 label-dis-left font-bold-exit">Date of Leaving:</label>
			<label class="control-label col-md-6 col-sm-6 col-xs-6 label-dis-left ext_exit_leave_date"><?= $date_of_leaving; ?> </label>
		</div>
	</div>

	<div class="row display-sub-reasons" style="display: block; margin-bottom: 16px;">
		<div class="exit-division-title">
			<h6><b>Reasons for Leaving</b></h6>
		</div>
		<?php
			$checked = "checked";
	        $readonly_check = "disabled";
			foreach ($reasonsList as $key => $resValue) {
				echo '<div class="col-md-6 col-sm-6 col-xs-6"><div class="section-title resign-reason-title"><h6><u>'.$resValue['title'].'</u></h6></div>';
				foreach ($subReasonsList as $key => $subReasonsVal) {
	                if($resValue['id'] == $subReasonsVal['resign_reason_id']){
	                  echo '<div class="checkbox-list-container"><p><input '.$readonly_check.' type="checkbox" '.$checked.' class="case-checklist-subreasons" /><span class="resign-sub-reason-title">'.$subReasonsVal['title'].'</span></p></div>';
	                }
	            }
	            echo "</div>";
			}
		?>
	</div>

	<?php
		$highly_satisfactory = intval(1);
		$satisfactory = intval(2);
		$dissatisfactory = intval(3);
		$highly_dissatisfactory = intval(4);


		if($is_exit_form_submit){
			$radio_checked = "checked";
			$radio_disabled = "disabled";
			$readonly = "readonly";

			$rate_challenges_satisfaction_job = $resignation_details['rate_challenges_satisfaction_job'];
			$rate_challenges_satisfaction_job_reason = $resignation_details['rate_challenges_satisfaction_job_reason'];
			$rate_authority_commensurate = $resignation_details['rate_authority_commensurate'];
			$rate_authority_commensurate_reason = $resignation_details['rate_authority_commensurate_reason'];
			$rate_recognition_respect = $resignation_details['rate_recognition_respect'];
			$rate_recognition_respect_reason = $resignation_details['rate_recognition_respect_reason'];
			$rate_opportunity_growth = $resignation_details['rate_opportunity_growth'];
			$rate_opportunity_growth_reason = $resignation_details['rate_opportunity_growth_reason'];
			$rate_compensation_to_job = $resignation_details['rate_compensation_to_job'];
			$rate_compensation_to_job_reason = $resignation_details['rate_compensation_to_job_reason'];
			$rate_quality_superior = $resignation_details['rate_quality_superior'];
			$rate_quality_superior_reason = $resignation_details['rate_quality_superior_reason'];
			$rate_employee_welfare = $resignation_details['rate_employee_welfare'];
			$rate_employee_welfare_reason = $resignation_details['rate_employee_welfare_reason'];
			$rate_training_policy = $resignation_details['rate_training_policy'];
			$rate_training_policy_reason = $resignation_details['rate_training_policy_reason'];
			$rate_emp_decision_making = $resignation_details['rate_emp_decision_making'];
			$rate_emp_decision_making_reason = $resignation_details['rate_emp_decision_making_reason'];
			$organization_culture = $resignation_details['organization_culture'];
			$organization_culture_reason = $resignation_details['organization_culture_reason'];
			$openness_trust = $resignation_details['openness_trust'];
			$openness_trust_reason = $resignation_details['openness_trust_reason'];
			$working_conditions = $resignation_details['working_conditions'];
			$working_conditions_reason = $resignation_details['working_conditions_reason'];
			$communication_process = $resignation_details['communication_process'];
			$communication_process_reason = $resignation_details['communication_process_reason'];
			$team_work = $resignation_details['team_work'];
			$team_work_reason = $resignation_details['team_work_reason'];
			$hr_personal_policies = $resignation_details['hr_personal_policies'];
			$hr_personal_policies_reason = $resignation_details['hr_personal_policies_reason'];
			$freedom_work_creatively = $resignation_details['freedom_work_creatively'];
			$freedom_work_creatively_reason = $resignation_details['freedom_work_creatively_reason'];
			$emp_encourage_respo = $resignation_details['emp_encourage_respo'];
			$emp_encourage_respo_reason = $resignation_details['emp_encourage_respo_reason'];
			$support_from_peers = $resignation_details['support_from_peers'];
			$support_from_peers_reason = $resignation_details['support_from_peers_reason'];

			$organization_treat = $resignation_details['organization_treat'];
			$rejoin_organization = $resignation_details['rejoin_organization'];
			$regarding_appreciation = $resignation_details['regarding_appreciation'];
		}
	?>	
	<div class="row organization_rating_contain" style="display: block">
		<div>
			<p class='font-bold-exit'>Please give your perception in respect of the following organizational process(es) by rating them.</p>
		</div>
		<table class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
			<thead>
				<tr>
					<th class="text-center">Factors</th>
					<th class="text-center">Highly Dissatisfactory</th>
					<th class="text-center">Dissatisfactory</th>
					<th class="text-center">Satisfactory</th>
					<th class="text-center">Highly Satisfactory</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td id="rate_challenges_satisfaction_job_label"><span id="rate_challenges_satisfaction_job_err">Challenges & Satisfaction in terms of job</span></td>
					<td class="text-center"><input <?= $radio_disabled; ?> type="radio" class="styled1" name="rate_challenges_satisfaction_job" value="<?= $highly_dissatisfactory; ?>" <?php echo ($rate_challenges_satisfaction_job == $highly_dissatisfactory) ?  "checked" : "" ;  ?> ></td>
					<td class="text-center"><input <?= $radio_disabled; ?> type="radio" class="styled1" name="rate_challenges_satisfaction_job" value="<?= $dissatisfactory; ?>" <?php echo ($rate_challenges_satisfaction_job == $dissatisfactory) ?  "checked" : "" ;  ?>></td>
					<td class="text-center"><input <?= $radio_disabled; ?> type="radio" class="styled1" name="rate_challenges_satisfaction_job" value="<?= $satisfactory; ?>" <?php echo ($rate_challenges_satisfaction_job == $satisfactory) ?  "checked" : "" ;  ?>></td>
					<td class="text-center"><input <?= $radio_disabled; ?> type="radio" class="styled1" name="rate_challenges_satisfaction_job" value="<?= $highly_satisfactory; ?>" <?php echo ($rate_challenges_satisfaction_job == $highly_satisfactory) ?  "checked" : "" ;  ?>></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_challenges_satisfaction_job) && !empty($rate_challenges_satisfaction_job) && $rate_challenges_satisfaction_job == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_challenges_satisfaction_job_reason_err">
							<textarea name="rate_challenges_satisfaction_job_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_challenges_satisfaction_job_reason) ?  $rate_challenges_satisfaction_job_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_authority_commensurate_err">Authority Commensurate with responsibility</span></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_authority_commensurate == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_authority_commensurate" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_authority_commensurate == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_authority_commensurate" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_authority_commensurate == $satisfactory) ?  "checked" : "" ;  ?> name="rate_authority_commensurate" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_authority_commensurate == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_authority_commensurate" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_authority_commensurate_container" style="display: <?=(isset($rate_authority_commensurate) && !empty($rate_authority_commensurate) && $rate_authority_commensurate == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_authority_commensurate_reason_err">
							<textarea name="rate_authority_commensurate_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_authority_commensurate_reason) ?  $rate_authority_commensurate_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_recognition_respect_err">Recognition in terms of respect & rewards</span></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_recognition_respect == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_recognition_respect" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_recognition_respect == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_recognition_respect" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_recognition_respect == $satisfactory) ?  "checked" : "" ;  ?> name="rate_recognition_respect" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_recognition_respect == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_recognition_respect" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_recognition_respect_container" style="display: <?=(isset($rate_recognition_respect) && !empty($rate_recognition_respect) && $rate_recognition_respect == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_recognition_respect_reason_err">
							<textarea name="rate_recognition_respect_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_recognition_respect_reason) ?  $rate_recognition_respect_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_opportunity_growth_err">Opportunity in terms of growth & development</span></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_opportunity_growth == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_opportunity_growth" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_opportunity_growth == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_opportunity_growth" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_opportunity_growth == $satisfactory) ?  "checked" : "" ;  ?> name="rate_opportunity_growth" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_opportunity_growth == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_opportunity_growth" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_opportunity_growth_container" style="display: <?=(isset($rate_opportunity_growth) && !empty($rate_opportunity_growth) && $rate_opportunity_growth == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_opportunity_growth_reason_err">
							<textarea name="rate_opportunity_growth_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_opportunity_growth_reason) ?  $rate_opportunity_growth_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_compensation_to_job_err">Compensation package with respect to job</span></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_compensation_to_job == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_compensation_to_job" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_compensation_to_job == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_compensation_to_job" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_compensation_to_job == $satisfactory) ?  "checked" : "" ;  ?> name="rate_compensation_to_job" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input  <?= $radio_disabled; ?> type="radio" class="styled1" <?php echo ($rate_compensation_to_job == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_compensation_to_job" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_compensation_to_job_container" style="display: <?=(isset($rate_compensation_to_job) && !empty($rate_compensation_to_job) && $rate_compensation_to_job == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_compensation_to_job_reason_err">
							<textarea name="rate_compensation_to_job_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_compensation_to_job_reason) ?  $rate_compensation_to_job_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_quality_superior_err">Quality of Superior-subordinate relationship</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_quality_superior == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_quality_superior" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_quality_superior == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_quality_superior" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_quality_superior == $satisfactory) ?  "checked" : "" ;  ?> name="rate_quality_superior" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_quality_superior == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_quality_superior" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_quality_superior_container" style="display: <?=(isset($rate_quality_superior) && !empty($rate_quality_superior) && $rate_quality_superior == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_quality_superior_reason_err">
							<textarea name="rate_quality_superior_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_quality_superior_reason) ?  $rate_quality_superior_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_employee_welfare_err">Employee's welfare</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_employee_welfare == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_employee_welfare" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_employee_welfare == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_employee_welfare" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_employee_welfare == $satisfactory) ?  "checked" : "" ;  ?> name="rate_employee_welfare" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_employee_welfare == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_employee_welfare" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_employee_welfare_container" style="display: <?=(isset($rate_employee_welfare) && !empty($rate_employee_welfare) && $rate_employee_welfare == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_employee_welfare_reason_err">
							<textarea name="rate_employee_welfare_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_employee_welfare_reason) ?  $rate_employee_welfare_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_training_policy_err">Training Policy</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_training_policy == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_training_policy" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_training_policy == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_training_policy" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_training_policy == $satisfactory) ?  "checked" : "" ;  ?> name="rate_training_policy" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_training_policy == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_training_policy" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_training_policy_container" style="display: <?=(isset($rate_training_policy) && !empty($rate_training_policy) && $rate_training_policy == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_training_policy_reason_err">
							<textarea name="rate_training_policy_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_training_policy_reason) ?  $rate_training_policy_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="rate_emp_decision_making_err">Employee's participation in decision making</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_emp_decision_making == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="rate_emp_decision_making" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_emp_decision_making == $dissatisfactory) ?  "checked" : "" ;  ?> name="rate_emp_decision_making" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_emp_decision_making == $satisfactory) ?  "checked" : "" ;  ?> name="rate_emp_decision_making" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($rate_emp_decision_making == $highly_satisfactory) ?  "checked" : "" ;  ?> name="rate_emp_decision_making" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="rate_emp_decision_making_container" style="display: <?=(isset($rate_emp_decision_making) && !empty($rate_emp_decision_making) && $rate_emp_decision_making == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="rate_emp_decision_making_reason_err">
							<textarea name="rate_emp_decision_making_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($rate_emp_decision_making_reason) ?  $rate_emp_decision_making_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="organization_culture_err">Organization culture</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($organization_culture == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="organization_culture" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($organization_culture == $dissatisfactory) ?  "checked" : "" ;  ?> name="organization_culture" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($organization_culture == $satisfactory) ?  "checked" : "" ;  ?> name="organization_culture" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($organization_culture == $highly_satisfactory) ?  "checked" : "" ;  ?> name="organization_culture" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="organization_culture_container" style="display: <?=(isset($organization_culture) && !empty($organization_culture) && $organization_culture == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="organization_culture_reason_err">
							<textarea name="organization_culture_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($organization_culture_reason) ?  $organization_culture_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="openness_trust_err">Openness & trust</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($openness_trust == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="openness_trust" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($openness_trust == $dissatisfactory) ?  "checked" : "" ;  ?> name="openness_trust" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($openness_trust == $satisfactory) ?  "checked" : "" ;  ?> name="openness_trust" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($openness_trust == $highly_satisfactory) ?  "checked" : "" ;  ?> name="openness_trust" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="openness_trust_container" style="display: <?=(isset($openness_trust) && !empty($openness_trust) && $openness_trust == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="openness_trust_reason_err">
							<textarea name="openness_trust_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($openness_trust_reason) ?  $openness_trust_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="working_conditions_err">Working conditions</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($working_conditions == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="working_conditions" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($working_conditions == $dissatisfactory) ?  "checked" : "" ;  ?> name="working_conditions" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($working_conditions == $satisfactory) ?  "checked" : "" ;  ?> name="working_conditions" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($working_conditions == $highly_satisfactory) ?  "checked" : "" ;  ?> name="working_conditions" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="working_conditions_container" style="display: <?=(isset($working_conditions) && !empty($working_conditions) && $working_conditions == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="working_conditions_reason_err">
							<textarea name="working_conditions_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($working_conditions_reason) ?  $working_conditions_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="communication_process_err">Communication process</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($communication_process == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="communication_process" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($communication_process == $dissatisfactory) ?  "checked" : "" ;  ?> name="communication_process" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($communication_process == $satisfactory) ?  "checked" : "" ;  ?> name="communication_process" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($communication_process == $highly_satisfactory) ?  "checked" : "" ;  ?> name="communication_process" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="communication_process_container" style="display: <?=(isset($communication_process) && !empty($communication_process) && $communication_process == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="communication_process_reason_err">
							<textarea name="communication_process_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($communication_process_reason) ?  $communication_process_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="team_work_err">Team work</span></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($team_work == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="team_work" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($team_work == $dissatisfactory) ?  "checked" : "" ;  ?> name="team_work" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($team_work == $satisfactory) ?  "checked" : "" ;  ?> name="team_work" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio"  <?= $radio_disabled; ?> class="styled1" <?php echo ($team_work == $highly_satisfactory) ?  "checked" : "" ;  ?> name="team_work" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="team_work_container" style="display: <?=(isset($team_work) && !empty($team_work) && $team_work == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="team_work_reason_err">
							<textarea name="team_work_reason" <?= $radio_disabled; ?> placeholder="Reason:*" <?= $readonly; ?> class="form-control factor-reason" rows="4"><?php echo ($team_work_reason) ?  $team_work_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="hr_personal_policies_err">HR & personal policies</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($hr_personal_policies == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="hr_personal_policies" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($hr_personal_policies == $dissatisfactory) ?  "checked" : "" ;  ?> name="hr_personal_policies" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($hr_personal_policies == $satisfactory) ?  "checked" : "" ;  ?> name="hr_personal_policies" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($hr_personal_policies == $highly_satisfactory) ?  "checked" : "" ;  ?> name="hr_personal_policies" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="hr_personal_policies_container" style="display: <?=(isset($hr_personal_policies) && !empty($hr_personal_policies) && $hr_personal_policies == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="hr_personal_policies_reason_err">
							<textarea name="hr_personal_policies_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($hr_personal_policies_reason) ?  $hr_personal_policies_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="freedom_work_creatively_err">Freedom to work creatively</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($freedom_work_creatively == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="freedom_work_creatively" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($freedom_work_creatively == $dissatisfactory) ?  "checked" : "" ;  ?> name="freedom_work_creatively" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($freedom_work_creatively == $satisfactory) ?  "checked" : "" ;  ?> name="freedom_work_creatively" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($freedom_work_creatively == $highly_satisfactory) ?  "checked" : "" ;  ?> name="freedom_work_creatively" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="freedom_work_creatively_container" style="display: <?=(isset($freedom_work_creatively) && !empty($freedom_work_creatively) && $freedom_work_creatively == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="freedom_work_creatively_reason_err">
							<textarea name="freedom_work_creatively_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($freedom_work_creatively_reason) ?  $freedom_work_creatively_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="emp_encourage_respo_err">Employee are encouraged to take higher responsibility</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($emp_encourage_respo == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="emp_encourage_respo" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($emp_encourage_respo == $dissatisfactory) ?  "checked" : "" ;  ?> name="emp_encourage_respo" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($emp_encourage_respo == $satisfactory) ?  "checked" : "" ;  ?> name="emp_encourage_respo" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($emp_encourage_respo == $highly_satisfactory) ?  "checked" : "" ;  ?> name="emp_encourage_respo" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="emp_encourage_respo_container" style="display: <?=(isset($emp_encourage_respo) && !empty($emp_encourage_respo) && $emp_encourage_respo == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="emp_encourage_respo_reason_err">
							<textarea name="emp_encourage_respo_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($emp_encourage_respo_reason) ?  $emp_encourage_respo_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
				<tr>
					<td><span id="support_from_peers_err">Support & co-operation from the peers</span></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($support_from_peers == $highly_dissatisfactory) ?  "checked" : "" ;  ?> name="support_from_peers" value="<?= $highly_dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($support_from_peers == $dissatisfactory) ?  "checked" : "" ;  ?> name="support_from_peers" value="<?= $dissatisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($support_from_peers == $satisfactory) ?  "checked" : "" ;  ?> name="support_from_peers" value="<?= $satisfactory; ?>"></td>
					<td class="text-center"><input type="radio" <?= $radio_disabled; ?> class="styled1" <?php echo ($support_from_peers == $highly_satisfactory) ?  "checked" : "" ;  ?> name="support_from_peers" value="<?= $highly_satisfactory; ?>"></td>
				</tr>
				<tr class="factor-reason-container" id="support_from_peers_container" style="display: <?=(isset($support_from_peers) && !empty($support_from_peers) && $support_from_peers == $highly_dissatisfactory  ? 'contents' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div id="support_from_peers_reason_err">
							<textarea name="support_from_peers_reason" <?= $readonly; ?> placeholder="Reason:*" <?= $radio_disabled; ?> class="form-control factor-reason" rows="4"><?php echo ($support_from_peers_reason) ?  $support_from_peers_reason : "" ;  ?></textarea>
						</div>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<hr style="width: 100%;" />

	<div class="row">
		<div class="form-group">
            <label for="organization_treat" class="control-label emp_info_sp col-sm-6 col-lg-6 col-md-6 col-xs-12 font-bold-exit">Did organization treat you well after you decided to quit ? Did you expect anything different ?<span class="required">*</span></label>
            <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12" id="organization_treat_div">
                <textarea name="organization_treat" <?= $readonly; ?> id="organization_treat" <?= $radio_disabled; ?> class="form-control" rows="4"><?php echo ($organization_treat) ?  $organization_treat : "" ;  ?></textarea>
            </div>
        </div>
        <div class="form-group">
            <label for="rejoin_organization" class="control-label emp_info_sp col-sm-6 col-lg-6 col-md-6 col-xs-12 font-bold-exit">If given an opportunity, would you like to rejoin the organization in the future ? If yes then `why`, if not then `why not`.<span class="required">*</span></label>
            <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                <textarea name="rejoin_organization" <?= $readonly; ?> id="rejoin_organization" <?= $radio_disabled; ?> class="form-control" rows="4"><?php echo ($rejoin_organization) ?  $rejoin_organization : "" ;  ?></textarea>
            </div>
        </div>
        <div class="form-group">
            <label for="regarding_appreciation" class="control-label emp_info_sp col-sm-6 col-lg-6 col-md-6 col-xs-12 font-bold-exit">Any specific remarks /appreciation you would like to give regarding the organization and/or any colleague.<span class="required">*</span></label>
            <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                <textarea name="regarding_appreciation" <?= $readonly; ?> id="regarding_appreciation" <?= $radio_disabled; ?> class="form-control" rows="4"><?php echo ($regarding_appreciation) ?  $regarding_appreciation : "" ;  ?></textarea>
            </div>
        </div>
	</div>
</div>

<script type="text/javascript">
    $('.resign-select2').select2();
    $('.case-checklist-subreasons').uniform();
    $(".styled1").uniform({
    	radioClass: 'choice'
	});

    var highly_dissatisfactory = "<?php echo $highly_dissatisfactory; ?>";
	$('input:radio[name=rate_challenges_satisfaction_job]').change(function(){
		$("#rate_challenges_satisfaction_job_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_challenges_satisfaction_job]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_challenges_reason_container").show();
		}else{
			$("#rate_challenges_reason_container").hide();
			$("#rate_challenges_satisfaction_job_reason_error").remove();
		}
	});

	$('input:radio[name=rate_authority_commensurate]').change(function(){
		$("#rate_authority_commensurate_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_authority_commensurate]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_authority_commensurate_container").show();
		}else{
			$("#rate_authority_commensurate_container").hide();
			$("#rate_authority_commensurate_reason_error").remove();
		}
	});

	$('input:radio[name=rate_recognition_respect]').change(function(){
		$("#rate_recognition_respect_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_recognition_respect]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_recognition_respect_container").show();
		}else{
			$("#rate_recognition_respect_container").hide();
			$("#rate_recognition_respect_reason_error").remove();
		}
	});

	$('input:radio[name=rate_opportunity_growth]').change(function(){
		$("#rate_opportunity_growth_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_opportunity_growth]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_opportunity_growth_container").show();
		}else{
			$("#rate_opportunity_growth_container").hide();
			$("#rate_opportunity_growth_reason_error").remove();
		}
	});

	$('input:radio[name=rate_compensation_to_job]').change(function(){
		$("#rate_compensation_to_job_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_compensation_to_job]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_compensation_to_job_container").show();
		}else{
			$("#rate_compensation_to_job_container").hide();
			$("#rate_compensation_to_job_reason_error").remove();
		}
	});

	$('input:radio[name=rate_quality_superior]').change(function(){
		$("#rate_quality_superior_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_quality_superior]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_quality_superior_container").show();
		}else{
			$("#rate_quality_superior_container").hide();
			$("#rate_quality_superior_reason_error").remove();
		}
	});

	$('input:radio[name=rate_employee_welfare]').change(function(){
		$("#rate_employee_welfare_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_employee_welfare]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_employee_welfare_container").show();
		}else{
			$("#rate_employee_welfare_container").hide();
			$("#rate_employee_welfare_reason_error").remove();
		}
	});

	$('input:radio[name=rate_training_policy]').change(function(){
		$("#rate_training_policy_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_training_policy]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_training_policy_container").show();
		}else{
			$("#rate_training_policy_container").hide();
			$("#rate_training_policy_reason_error").remove();
		}
	});

	$('input:radio[name=rate_emp_decision_making]').change(function(){
		$("#rate_emp_decision_making_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=rate_emp_decision_making]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#rate_emp_decision_making_container").show();
		}else{
			$("#rate_emp_decision_making_container").hide();
			$("#rate_emp_decision_making_reason_error").remove();
		}
	});

	$('input:radio[name=organization_culture]').change(function(){
		$("#organization_culture_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=organization_culture]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#organization_culture_container").show();
		}else{
			$("#organization_culture_container").hide();
			$("#organization_culture_reason_error").remove();
		}
	});

	$('input:radio[name=openness_trust]').change(function(){
		$("#openness_trust_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=openness_trust]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#openness_trust_container").show();
		}else{
			$("#openness_trust_container").hide();
			$("#openness_trust_reason_error").remove();
		}
	});

	$('input:radio[name=working_conditions]').change(function(){
		$("#working_conditions_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=working_conditions]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#working_conditions_container").show();
		}else{
			$("#working_conditions_container").hide();
			$("#working_conditions_reason_error").remove();
		}
	});

	$('input:radio[name=communication_process]').change(function(){
		$("#communication_process_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=communication_process]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#communication_process_container").show();
		}else{
			$("#communication_process_container").hide();
			$("#communication_process_reason_error").remove();
		}
	});

	$('input:radio[name=team_work]').change(function(){
		$("#team_work_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=team_work]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#team_work_container").show();
		}else{
			$("#team_work_container").hide();
			$("#team_work_reason_error").remove();
		}
	});

	$('input:radio[name=hr_personal_policies]').change(function(){
		$("#hr_personal_policies_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=hr_personal_policies]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#hr_personal_policies_container").show();
		}else{
			$("#hr_personal_policies_container").hide();
			$("#hr_personal_policies_reason_error").remove();
		}
	});

	$('input:radio[name=freedom_work_creatively]').change(function(){
		$("#freedom_work_creatively_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=freedom_work_creatively]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#freedom_work_creatively_container").show();
		}else{
			$("#freedom_work_creatively_container").hide();
			$("#freedom_work_creatively_reason_error").remove();
		}
	});

	$('input:radio[name=emp_encourage_respo]').change(function(){
		$("#emp_encourage_respo_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=emp_encourage_respo]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#emp_encourage_respo_container").show();
		}else{
			$("#emp_encourage_respo_container").hide();
			$("#emp_encourage_respo_reason_error").remove();
		}
	});

	$('input:radio[name=support_from_peers]').change(function(){
		$("#support_from_peers_error").remove();
		var get_rate_challenges_satisfaction_job =  $('input:radio[name=support_from_peers]:checked').val();
		if(get_rate_challenges_satisfaction_job == highly_dissatisfactory){
			$("#support_from_peers_container").show();
		}else{
			$("#support_from_peers_container").hide();
			$("#support_from_peers_reason_error").remove();
		}
	});

	$("textarea[name='organization_treat']").keypress(function(){
		if($(this).val()){
			$("#organization_treat_error").remove();
		}
	});
	$("textarea[name='rejoin_organization']").keypress(function(){
		if($(this).val()){
			$("#rejoin_organization_error").remove();
		}
	});
	$("textarea[name='regarding_appreciation']").keypress(function(){
		if($(this).val()){
			$("#regarding_appreciation_error").remove();
		}
	});

	$("textarea[name='rate_challenges_satisfaction_job_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_challenges_satisfaction_job_reason_error").remove();
		}
	});
	$("textarea[name='rate_authority_commensurate_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_authority_commensurate_reason_error").remove();
		}
	});
	$("textarea[name='rate_recognition_respect_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_recognition_respect_reason_error").remove();
		}
	});
	$("textarea[name='rate_opportunity_growth_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_opportunity_growth_reason_error").remove();
		}
	});
	$("textarea[name='rate_compensation_to_job_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_compensation_to_job_reason_error").remove();
		}
	});
	$("textarea[name='rate_quality_superior_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_quality_superior_reason_error").remove();
		}
	});
	$("textarea[name='rate_employee_welfare_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_employee_welfare_reason_error").remove();
		}
	});
	$("textarea[name='rate_training_policy_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_training_policy_reason_error").remove();
		}
	});
	$("textarea[name='rate_emp_decision_making_reason']").keypress(function(){
		if($(this).val()){
			$("#rate_emp_decision_making_reason_error").remove();
		}
	});
	$("textarea[name='organization_culture_reason']").keypress(function(){
		if($(this).val()){
			$("#organization_culture_reason_error").remove();
		}
	});
	$("textarea[name='openness_trust_reason']").keypress(function(){
		if($(this).val()){
			$("#openness_trust_reason_error").remove();
		}
	});
	$("textarea[name='working_conditions_reason']").keypress(function(){
		if($(this).val()){
			$("#working_conditions_reason_error").remove();
		}
	});
	$("textarea[name='communication_process_reason']").keypress(function(){
		if($(this).val()){
			$("#communication_process_reason_error").remove();
		}
	});
	$("textarea[name='team_work_reason']").keypress(function(){
		if($(this).val()){
			$("#team_work_reason_error").remove();
		}
	});
	$("textarea[name='hr_personal_policies_reason']").keypress(function(){
		if($(this).val()){
			$("#hr_personal_policies_reason_error").remove();
		}
	});
	$("textarea[name='freedom_work_creatively_reason']").keypress(function(){
		if($(this).val()){
			$("#freedom_work_creatively_reason_error").remove();
		}
	});
	$("textarea[name='emp_encourage_respo_reason']").keypress(function(){
		if($(this).val()){
			$("#emp_encourage_respo_reason_error").remove();
		}
	});
	$("textarea[name='support_from_peers_reason']").keypress(function(){
		if($(this).val()){
			$("#support_from_peers_reason_error").remove();
		}
	});

	var extend_leaving_date = $(".extend_last_leave_lbl").text();
	$(".ext_exit_leave_date").text(extend_leaving_date);
	
</script>