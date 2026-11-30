<style type="text/css">
.font-bold-exit{
  font-weight: 700 !important
}
.text-bold{
	font-weight: 700 !important	
}
.text-center{
	text-align: center;
}
/*#list{
    color: green;
    background: white;
    font-size: 30px;
}
li{
    list-style: none;
}
li::before{
    content: "\00BB";
}*/
</style>

<div style="width: 100%";>
	<div id="personal_detail_contain">
		<p>Personal Details</p>
		<table border="1" cellpadding="4">
			<tbody>
				<tr>
					<td>Name</td>
					<td><?= $user_accounts['first_name']." ".$user_accounts['last_name']; ?></td>
				</tr>
				<tr>
					<?php
						$get_designation_list = get_designation_list($user_accounts['uacc_ext_designation']);
						$designation_title = $get_designation_list[0]['desg_name'];
					?>
					<td>Designation</td>
					<td><?= $designation_title; ?></td>
				</tr>
				<tr>
					<?php
						$get_reporting_details = get_user_name($user_accounts['uacc_ext_report_to_uacc_fk']);
						$report_first_name = $get_reporting_details->first_name;
						$report_last_name = $get_reporting_details->last_name;
						$report_full_name = $report_first_name." ".$report_last_name;
					?>
					<td>Reporting Authority</td>
					<td><?= $report_full_name; ?></td>
				</tr>
				<tr>
					<?php 
					 	$user_join_date = strtotime($user_accounts['uacc_ext_join_date']);
					 	$uacc_ext_join_date = date("jS M,Y", $user_join_date); 
					?>
					<td>Date of Joining</td>
					<td> <?= $uacc_ext_join_date; ?></td>
				</tr>
				<tr>
					<?php
						$date_of_leaving = "";
			            if(isset($resignation_details['extended_notice_period_date']) && !empty($resignation_details['extended_notice_period_date'])){
			              $extended_notice_period_date = $resignation_details['extended_notice_period_date'];
			              $extended_notice_period_date = date_create($extended_notice_period_date);
			              $date_of_leaving = date_format($extended_notice_period_date,"jS M,Y");
			            }
					?>
					<td>Date of Leaving</td>
					<td><?= $date_of_leaving; ?> </td>
				</tr>
			</tbody>
		</table>
	</div>
	<div id="reason_detail_contain">
		<label>Reasons for Leaving</label>
		<?php
			/*foreach ($reasonsList as $key => $resValue) {
				echo '<h4>'.$resValue['title'].'</h4>';
				foreach ($subReasonsList as $key => $subReasonsVal) {
					if($resValue['id'] == $subReasonsVal['resign_reason_id']){
						echo '<table border="1" cellpadding="4">';
						echo '<tbody>';
						echo '<tr>';
						echo '<td>'.$subReasonsVal['title'].'</td>';
						echo '<td></td>';
						echo '</tr>';
						echo '</tbody>';
						echo '</table>';
					}
				}
				echo "<br/>";
			}*/
			foreach ($reasonsList as $key => $resValue) {
				echo '<h4>'.$resValue['title'].'</h4>';
				echo '<ul id="list">';
				foreach ($subReasonsList as $key => $subReasonsVal) {
					if($resValue['id'] == $subReasonsVal['resign_reason_id']){
						echo '<li>'.$subReasonsVal['title'].'<li>';
					}
				}
				echo '</ul>';
			}
		?>
	</div>

	<?php
		$highly_satisfactory = intval(1);
		$satisfactory = intval(2);
		$dissatisfactory = intval(3);
		$highly_dissatisfactory = intval(4);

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

		$true_checkmark_image = base_url() . 'assets/images/true_checkmark.png';
		//$tick_mark = '<div class="tick-mark"><img src="'.$true_checkmark_image.'" alt="Checkmark" width="5px" height="5px"></div>';
		$tick_mark = '<img src="'.$true_checkmark_image.'" alt="Checkmark" width="18px" height="18px">';
	?>
	<div id="organization_rating_contain">
		<div>
			<p><b>Please give your perception in respect of the following organizational process(es) by rating them.</b></p>
		</div>
		<table width="100%" border="1" cellpadding="2">
			<thead>
				<tr>
					<th class="text-center text-bold" width="40%">Factors</th>
					<th class="text-center text-bold" width="15%">Highly Dissatisfactory</th>
					<th class="text-center text-bold" width="15%">Dissatisfactory</th>
					<th class="text-center text-bold" width="15%">Satisfactory</th>
					<th class="text-center text-bold" width="15%">Highly Satisfactory</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td align="left" width="40%">Challenges & Satisfaction in terms of job</td>
					<td align="center" width="15%"><?php echo ($rate_challenges_satisfaction_job == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_challenges_satisfaction_job == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_challenges_satisfaction_job == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_challenges_satisfaction_job == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_challenges_satisfaction_job) && !empty($rate_challenges_satisfaction_job) && $rate_challenges_satisfaction_job == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_challenges_satisfaction_job_reason) ?  $rate_challenges_satisfaction_job_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>
				<tr>
					<td align="left" width="40%">Authority Commensurate with responsibility</td>
					<td align="center" width="15%"><?php echo ($rate_authority_commensurate == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_authority_commensurate == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_authority_commensurate == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_authority_commensurate == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_authority_commensurate) && !empty($rate_authority_commensurate) && $rate_authority_commensurate == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_authority_commensurate_reason) ?  $rate_authority_commensurate_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Recognition in terms of respect & rewards</td>
					<td align="center" width="15%"><?php echo ($rate_recognition_respect == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_recognition_respect == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_recognition_respect == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_recognition_respect == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_recognition_respect) && !empty($rate_recognition_respect) && $rate_recognition_respect == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_recognition_respect_reason) ?  $rate_recognition_respect_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Opportunity in terms of growth & development</td>
					<td align="center" width="15%"><?php echo ($rate_opportunity_growth == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_opportunity_growth == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_opportunity_growth == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_opportunity_growth == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_opportunity_growth) && !empty($rate_opportunity_growth) && $rate_opportunity_growth == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_opportunity_growth_reason) ?  $rate_opportunity_growth_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Compensation package with respect to job</td>
					<td align="center" width="15%"><?php echo ($rate_compensation_to_job == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_compensation_to_job == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_compensation_to_job == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_compensation_to_job == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_compensation_to_job) && !empty($rate_compensation_to_job) && $rate_compensation_to_job == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_compensation_to_job_reason) ?  $rate_compensation_to_job_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Quality of Superior-subordinate relationship</td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_quality_superior) && !empty($rate_quality_superior) && $rate_quality_superior == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_quality_superior_reason) ?  $rate_quality_superior_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Employee's welfare</td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_employee_welfare == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_employee_welfare) && !empty($rate_employee_welfare) && $rate_employee_welfare == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_employee_welfare_reason) ?  $rate_employee_welfare_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Training Policy</td>
					<td align="center" width="15%"><?php echo ($rate_training_policy == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_training_policy == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_training_policy == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_training_policy == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_training_policy) && !empty($rate_training_policy) && $rate_training_policy == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_training_policy_reason) ?  $rate_training_policy_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Employee's participation in decision making</td>
					<td align="center" width="15%"><?php echo ($rate_emp_decision_making == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_emp_decision_making == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_emp_decision_making == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($rate_emp_decision_making == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($rate_emp_decision_making) && !empty($rate_emp_decision_making) && $rate_emp_decision_making == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($rate_emp_decision_making_reason) ?  $rate_emp_decision_making_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Organization culture</td>
					<td align="center" width="15%"><?php echo ($organization_culture == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($organization_culture == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($organization_culture == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($organization_culture == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($organization_culture) && !empty($organization_culture) && $organization_culture == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($organization_culture_reason) ?  $organization_culture_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Openness & trust</td>
					<td align="center" width="15%"><?php echo ($openness_trust == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($openness_trust == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($openness_trust == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($openness_trust == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($openness_trust) && !empty($openness_trust) && $openness_trust == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($openness_trust_reason) ?  $openness_trust_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Working conditions</td>
					<td align="center" width="15%"><?php echo ($working_conditions == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($working_conditions == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($working_conditions == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($working_conditions == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($working_conditions) && !empty($working_conditions) && $working_conditions == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($working_conditions_reason) ?  $working_conditions_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Communication process</td>
					<td align="center" width="15%"><?php echo ($communication_process == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($communication_process == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($communication_process == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($communication_process == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($communication_process) && !empty($communication_process) && $communication_process == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($communication_process_reason) ?  $communication_process_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Team work</td>
					<td align="center" width="15%"><?php echo ($team_work == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($team_work == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($team_work == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($team_work == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($team_work) && !empty($team_work) && $team_work == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($team_work_reason) ?  $team_work_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">HR & personal policies</td>
					<td align="center" width="15%"><?php echo ($hr_personal_policies == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($hr_personal_policies == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($hr_personal_policies == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($hr_personal_policies == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($hr_personal_policies) && !empty($hr_personal_policies) && $hr_personal_policies == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($hr_personal_policies_reason) ?  $hr_personal_policies_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Freedom to work creatively</td>
					<td align="center" width="15%"><?php echo ($freedom_work_creatively == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($freedom_work_creatively == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($freedom_work_creatively == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($freedom_work_creatively == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($freedom_work_creatively) && !empty($freedom_work_creatively) && $freedom_work_creatively == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($freedom_work_creatively_reason) ?  $freedom_work_creatively_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Employee are encouraged to take higher responsibility</td>
					<td align="center" width="15%"><?php echo ($emp_encourage_respo == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($emp_encourage_respo == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($emp_encourage_respo == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($emp_encourage_respo == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($emp_encourage_respo) && !empty($emp_encourage_respo) && $emp_encourage_respo == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($emp_encourage_respo_reason) ?  $emp_encourage_respo_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

				<tr>
					<td align="left" width="40%">Support & co-operation from the peers</td>
					<td align="center" width="15%"><?php echo ($support_from_peers == $highly_dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($support_from_peers == $dissatisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($support_from_peers == $satisfactory) ?  $tick_mark : "" ;  ?></td>
					<td align="center" width="15%"><?php echo ($support_from_peers == $highly_satisfactory) ?  $tick_mark : "" ;  ?></td>
				</tr>
				<tr class="factor-reason-container" id="rate_challenges_reason_container" style="display: <?=(isset($support_from_peers) && !empty($support_from_peers) && $support_from_peers == $highly_dissatisfactory  ? 'block' : 'none')?>">
					<td></td>
					<td colspan="4" class="factor-reason-container-td">
						<div>
							<label><?php echo ($support_from_peers_reason) ?  $support_from_peers_reason : "" ;  ?></label>
						</div>
					</td>
				</tr>

			</tbody>
		</table>
	</div>

	<div id="resign_question_contain">
		<div class="resign_questions">
            <label><b>Did organization treat you well after you decided to quit ? Did you expect anything different ?</b></label><br/>
            <label><?= $organization_treat; ?></label>
        </div>
        <div class="resign_questions">
            <label><b>If given an opportunity, would you like to rejoin the organization in the future ? If yes then `why`, if not then `why not`.</b></label><br/>
            <label><?= $rejoin_organization; ?></label>
        </div>
        <div class="resign_questions">
            <label><b>Any specific remarks /appreciation you would like to give regarding the organization and/or any colleague.</b></label><br/>
            <label><?= $regarding_appreciation; ?></label>
        </div>
	</div>
</div>