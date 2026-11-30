<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$is_admin = $this->auth->is_admin();

$get_generated_salary_list = array();
$generate_m = null;
$generate_y = null;
$generate_start_date = null;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$credited_date = '';
setlocale(LC_MONETARY, 'en_IN');

$total_net_amount = 0;
$total_ded_provident_fund = 0;
$prev_holded_salary = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
    $get_aws_file = $cnt["url"] . "get_aws_file/";
	$delete_link = $cnt["url"] . "delete/";
	$profile_link = base_url() . "user/newput/";
	$genrate_link = base_url() . "salary/create/generate_pdf";
	$sendmail_url = base_url() . "salary/create/send_email_salary";
	$savedate_url = base_url() . "salary/create/salary_credited_save";
	$send_pdf = base_url() . "salary/create/send";
	$hold_url = base_url() . "salary/create/hold";
	$footer_refresh_link = base_url() . "salary/create/footer_refresh";

	$url_m = (isset($_GET['month'])) ? $_GET['month'] : "";
	$url_y = (isset($_GET['year'])) ? $_GET['year'] : "";
	$url_s = (isset($_GET['status'])) ? $_GET['status'] : '';

	$back_link = "?month=" . $url_m . "&year=" . $url_y . "&status=created";
	$link_holded_salary = base_url() . "salary/salary_release/";

	$is_success = $output_data["is_success"];
	if ($is_success) {
		if (isset($output_data["get_generated_salary_list"]) && !empty($output_data["get_generated_salary_list"]) && count($output_data["get_generated_salary_list"]) > 0) {
			$get_generated_salary_list = $output_data["get_generated_salary_list"];
			if (isset($output_data["prev_holded_salary"]) && !empty($output_data["prev_holded_salary"])) {
				$prev_holded_salary = $output_data["prev_holded_salary"];
			}
		}

		$req_month = $req_year = $status = "";

		if (isset($output_data["status"]) && !empty($output_data["status"])) {
			$req_month = $output_data["req_month"];
			$status = $output_data["status"];
			$req_year = $output_data["req_year"];
		}
		$generate_start_date = $output_data["generate_start_date"];
		$generate_m = $generate_start_date->format("m");
		$generate_y = $generate_start_date->format("Y");
	}
}
$permission = false;
if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
	$permission = true;
}
?>
<style type="text/css">
    .theme-wizard .wizard > .actions{
        border-bottom: 1px solid #ccc;
        border-top: none;
        padding-top: 0px;
    }
    .theme-wizard .wizard > .steps > ul > li a{
        text-align: center;
        font-size: 18px;
    }
    .datatable-footer{
        margin-bottom: 60px;
    }
    .theme-wizard .wizard > .steps > ul > li a:after, .theme-wizard .wizard > .steps > ul > li a:before {
        border-top: 24px solid transparent;
        border-bottom: 24px solid transparent;
        border-left: 24px solid #f5f5f5;
        margin-top: -24px;
    }
    .theme-wizard .wizard > .steps > ul > li.current a:after {
        border-left: 24px solid #3493B3 !important;
    }
</style>

<div class="modal fade" tabindex="-1" role="dialog" id="PDF_conf_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">PDF Generate Confirmation</h4>
            </div>
            <h5>
            <div class="modal-body text-center">
                <p>Please make sure that salary of month <b><span class="month"></span>-<span class="year"></span></b> has been generated and paid by account department</p>
                <p>System will not allow to edit and changes in salary of month <b><span class="month"></span>-<span class="year"></span></b> after process this step.</p>
                <div class="text-center">Are you sure, you want to proceed?</div>
            </div>
            </h5>
            <div class="modal-footer text-center">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary generate_slip_confirm">OK</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row theme-wizard">
    <form action="<?php echo base_url() . 'salary/create/create_salary' ?>" class="form-horizontal form-label-left steps-basic steps-validation" id="generate_salary_form" method="post" accept-charset="utf-8">

        <h6>Step-1:  <small><b>Salary Creation</b></small> </h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel-body custom-body">
                    <?php $readonly = "";?>
                        <div class="form-group" style="margin-bottom: 0;">
                                <label class="control-label col-lg-1 col-md-2 col-sm-6 col-xs-12 text-right" for="req_month">Month:</label>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                    <input type="text" class="form-control" id="req_month" name="req_month" required="" value="<?php echo $output_data['req_month']; ?>" autocomplete=off <?php echo $readonly; ?> >
                                </div>
                                <?php echo form_error('req_month'); ?>

                                <label class="control-label col-lg-1 col-md-2 col-sm-6 col-xs-12 text-right" for="req_year">Year:</label>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                    <input type="text" class="form-control" id="req_year" name="req_year" required="" value="<?php echo $output_data['req_year']; ?>" autocomplete=off <?php echo $readonly; ?> >
                                </div>
                                <?php echo form_error('req_year'); ?>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-xlg" name="generate_salary" value="" id="generate_table"><b>Create Salary</b></button>

                                </div>
                                <?php if ($prev_holded_salary) {?>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 text-center">
                                    <a href="<?php echo $link_holded_salary; ?>" class="btn btn-warning btn-xlg" name="go_to_release_salary" value="Pending Holded Salary" id="go_to_release_salary" title="There are some salary is holded. Please review!"><b>Pending Holded Salary</b></a>
                                </div>
                                <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>
        <h6>Step-2: <small>Net Balance And PF Sheet</small></h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_pdf" id="download_pdf" value=""><b>Net Balance Download PDF</b></button>
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_csv_net_bal" id="download_csv_net_bal" value=""><b>CSV for HDFC</b></button>
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_csv_net_bal_icici" id="download_csv_net_bal_icici" value=""><b>CSV for ICICI</b></button>
                    <hr class="margin-tb-10">
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_pt" id="download_pt" value=""><b>PT Sheet Download</b></button>
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_pf" id="download_pf" value=""><b>PF Sheet Download</b></button>
                    <button type="submit" class="btn btn-primary btn-xlg" name="download_new_pf" id="download_new_pf" value=""><b>New PF Sheet Download</b></button>
                    <label class="btn btn-primary btn-xlg" name="send_email" id="send_email" value=""><b>Send Email</b></label>
                    <hr class="margin-tb-10">
                    <label class="control-label col-lg-5 col-md-5 col-sm-6 col-xs-12 text-right" for="">Salary Credited On : </label>
                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12" id="date_div">
                        <input type="text" class="form-control" id="final_date" name="final_date" value="" autocomplete=off>
                    </div>
                    <label id="created_date" class="control-label col-lg-2 col-md-2 col-sm-6 col-xs-12 "></label>
                    <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 text-left" style="display: none;">
                        <label class="btn btn-primary btn-md" name="save_date" id="save_date" title="This will finalize salary for this month. Any user can not add leave after this date." ><b>Save</b></label>
                    </div>


                </div>
            </div>
        </fieldset>
        <h6>Step-3: <small>Generate Pay Slip</small></h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                    <button type="button" class="btn btn-primary btn-xlg generate_slip" name="generate_slip" value=""><b>Generate Pay Slip</b></button>
                </div>
            </div>
        </fieldset>
    </form>
</div>
<div class="row">
     <div class="clearfix"></div>
        <table id="all_user_list" class="all_user_list table datatable-basic" cellspacing="0"
               width="100%">
            <thead>
                <tr>
                    <th class="">Full Name</th>
                    <th class="">Designation</th>
                    <th class="">Joining Date</th>
                    <th class="">Salary</th>
                    <th class="">Net Payable</th>
                    <th class="">Total Deduction</th>
                    <th class="text-center" width="10%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
if (isset($get_generated_salary_list) && !empty($get_generated_salary_list) && count($get_generated_salary_list) > 0) {
	$app_settings_9 = $this->config->item("app_settings_9");
	$total_net_amount = 0;
	$total_ded_provident_fund = 0;
	$credited_date = '';
	foreach ($get_generated_salary_list as $key => $value) {
		$id = $value["uacc_id"];
		$title = ucfirst($value["first_name"] . " " . $value["last_name"]);
		$uacc_ext_join_date = NULL;
		if (isset($value["uacc_ext_join_date"]) && !empty($value["uacc_ext_join_date"])) {
			$uacc_ext_join_date = new DateTime($value["uacc_ext_join_date"]);
		}
		$uacc_ext_join_status = $value["uacc_ext_join_status"];
		$uacc_ext_join_status_str = NULL;
		foreach ($app_settings_9 as $list_key => $list_value) {
			if (intval($list_value["key"]) == intval($uacc_ext_join_status)) {
				$uacc_ext_join_status_str = $list_value["value"];
			}
		}

		$edit_str = NULL;
		$delete_str = NULL;
		$temp_put_link = "javascript:;";

		$temp_profile_link = $profile_link . $id;

		$is_salary_generate = false;
		$salary_generate_status = null;
		$view_link = null;
		$view_link_td = null;
		$edit_link = null;
		$edit_link_td = null;
		$send_email_link = null;
		$send_email_td = null;
		$hold_td = null;
        $desination_path = $aws_path = $sal_id = NULL;
        $salm_aws_folder = $salm_aws_sal_slip = NULL;
		if (isset($value["salary_data"]) && !empty($value["salary_data"])) {
            // echo "<pre>";
            // print_r($value["salary_data"]);die;
			$is_salary_generate = true;

            $sal_id = $value["salary_data"]["id"];
            $salm_aws_folder = $value["salary_data"]["salm_aws_folder"];
            $salm_aws_sal_slip = $value["salary_data"]["salm_aws_sal_slip"];
			$credited_date = $value["salary_data"]["salm_credited"];
			$salary_generate_status = '<span class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';

            if($salm_aws_folder && $salm_aws_sal_slip){
                $aws_path = $get_aws_file.$sal_id;
            }

			$desination_path = $this->config->item("user_documents_path") . $generate_y . "/" . $generate_m . "/" . $id . "-" . ucfirst($value["first_name"]) . "-" . ucfirst($value["last_name"]) . ".pdf";

            if($aws_path){
                $view_link = $aws_path;
                $view_link_td = "<li><a title='View' data-popup='tooltip' class='pdfUrlPass' data-link='" . $view_link . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
                $send_email_td = "<li><a title='Send' data-popup='tooltip' class='send_pdf_email' data-user='" . $value["salary_data"]["uacc_id"] . "' data-month='" . $value["salary_data"]["salm_month_id"] . "' data-year='" . $value["salary_data"]["salm_year_id"] . "' data-fname='" . ucfirst($value["first_name"]) . "' data-lname='" . ucfirst($value["last_name"]) . "'  data-id='" . $value["salary_data"]["id"] . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";

			}else if (file_exists(FCPATH . $desination_path)) {
				$view_link = base_url() . $desination_path;
                $view_link_td = "<li><a title='View' data-popup='tooltip' class='pdfUrlPass' data-link='" . $view_link . "' href='javascript:;'><i class='icon-eye theme-color font-lg'></i></a></li>";
				$send_email_td = "<li><a title='Send' data-popup='tooltip' class='send_pdf_email' data-user='" . $value["salary_data"]["uacc_id"] . "' data-month='" . $value["salary_data"]["salm_month_id"] . "' data-year='" . $value["salary_data"]["salm_year_id"] . "' data-fname='" . ucfirst($value["first_name"]) . "' data-lname='" . ucfirst($value["last_name"]) . "'  data-id='" . $value["salary_data"]["id"] . "'><i class='icon-paperplane theme-color font-lg'></i></a></li>";

			} else {
				if ($value["salary_data"]["hold_id"] == NULL) {
					$hold_td = "<li><a title='Hold' data-popup='tooltip' class='hold' data-id='" . $value["salary_data"]["id"] . "'><i class=' icon-lock theme-color font-lg'></i></a></li>";
				}
			}

			if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
				$edit_link = $put_link . $value["salary_data"]["id"];
				$edit_link_td = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $edit_link . $back_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
				if ($view_link != NULL) {
					$edit_link_td = NULL;
				}
			}
		} else {
			$salary_generate_status = "<li class='text-danger'><i class='icon-cross2 font-lg' title='Inactive' data-popup='tooltip'></i></li>";
		}

		if (isset($value["salary_data"]) && !empty($value["salary_data"])) {
			$deduction_data = '';
			// if ($value["salary_data"]["hold_id"] == NULL) {
			// 	$total_net_amount += $value["salary_data"]["salm_net_amount"];
			// }
			$total_ded_provident_fund += $value["salary_data"]["salm_ded_provident_fund"];
			echo '<tr data-id="' . $id . '">';
			echo "<td><a  href='" . $temp_profile_link . "'>" . $title . "</a></td>";
			// echo "<td>" . $value["dept_name"] . "</td>";
			echo "<td>" . $value["desg_name"] . "</td>";

			if (isset($value["uacc_ext_join_date"]) && !empty($value["uacc_ext_join_date"])) {
				echo "<td data-order='" . $uacc_ext_join_date->getTimestamp() . "'>" . $uacc_ext_join_date->format('j F, Y') . "</td>";
			} else {
				echo "<td data-order='" . NULL . "'>" . NULL . "</td>";
			}

			$total_earning = $value["salary_data"]["salm_ear_basic"] + $value["salary_data"]["salm_ear_conveyance"] + $value["salary_data"]["salm_ear_medical"] + $value["salary_data"]["salm_ear_special"] + $value["salary_data"]["salm_ear_perform_allow"] + $value["salary_data"]["salm_ear_perform_bonus"] + $value["salary_data"]["salm_ear_deduction_credit"] + $value["salary_data"]["salm_ear_el_encash_amount"] + $value["salary_data"]["salm_ear_other"] + $value["salary_data"]["salm_ear_hra"] + $value["salary_data"]["salm_ear_lta"];

            $some_deduction = floatval($value["salary_data"]["salm_ded_provident_fund"] * 2)  + $value["salary_data"]["salm_ded_professional_tax"] + $value["salary_data"]["salm_ded_leave_ded"] + $value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"] + $value["salary_data"]["salm_ded_employer_esic"] + $value["salary_data"]["salm_ded_employee_esic"] + $value["salary_data"]["salm_tds_ded"];

            $total_salary = round($total_earning + $some_deduction);

            //ADDing Line: 
            $total_net_earning = round($value["salary_data"]['salm_gross_earning']);

            //Old Formate
            // $total_net_earning = ($total_earning < 0) ? '0' : $total_earning;
            //$total_net_payble = $total_net_earning - $value["salary_data"]["salm_ded_provident_fund"] - $value["salary_data"]["salm_ded_employer_esic"];

            //ADDing Line: 
            $total_net_payble = round($value["salary_data"]['salm_net_amount']);
            
            //old formate
            // $total_net_payble = round($total_net_earning);
            $total_netpayble = ($total_net_payble < 0) ? '0' : $total_net_payble;

			$salm_ded_professional_tax = $value["salary_data"]["salm_ded_professional_tax"];
			$salm_ded_total_ded = $value["salary_data"]["salm_ded_total_ded"];

			$net_amount_data = "<table><tr><td>Basic Salary </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_basic"]) . "</td></tr><tr><td>HRA </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_hra"]) . "</td></tr><tr><td>LTA </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_lta"]) . "</td></tr><tr><td>Conveyance Allowance </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_conveyance"]) . "</td></tr><tr><td>Medical Reimbursement </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_medical"]) . "</td></tr><tr><td>Special Allowance </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_special"]) . "</td></tr><tr><td>Performance Allowance </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_perform_allow"]) . "</td></tr><tr><td>Performance Bonus </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_perform_bonus"]) . "</td></tr><tr><td>Variable </td><td>: " . "&#8377; " . money_format('%!i', ($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td></tr><tr><td>EL Encash Amount </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_el_encash_amount"]) . "</td></tr><tr><td>Other </td><td>: " . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_ear_other"]) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td> Net Payable Amount</td><td>: " . "&#8377; " .  money_format('%!i', $total_netpayble) . "</td></tr><tr><td></td><td class='text-center'>&nbsp;</td></tr><tr><td> Gross Amount</td><td>: " . "&#8377; " . money_format('%!i', $total_net_earning) . "</td></tr></table>";

			$total_salary_data = "<table><tr><td>Basic Salary </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_basic"]) . "</td></tr><tr><td>HRA </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_hra"]) . "</td></tr><tr><td>LTA </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_lta"]) . "</td></tr><tr><td>Conveyance Allowance </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_conveyance"]) . "</td></tr><tr><td>Medical Reimbursement </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_medical"]) . "</td></tr><tr><td>Special Allowance </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_special"]) . "</td></tr><tr><td>Performance Allowance </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_perform_allow"]) . "</td></tr><tr><td>Performance Bonus </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_perform_bonus"]) . "</td></tr><tr><td>Variable </td><td>: " . "&#8377; " . formatCurrency(($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td></tr><tr><td>EL Encash Amount </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_el_encash_amount"]) . "</td></tr><tr><td>Other </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ear_other"]) . "</td></tr><tr><td>Deduction  </td><td>: " . "&#8377; " .  formatCurrency($some_deduction) . "</td></tr><tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total Salary</td><td>: " . "&#8377; " . formatCurrency($total_salary) . "</td></tr></table>";

            $total_deduction_data = "<table><tr><td>Employer PF (EPF) </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ded_provident_fund"]) . "</td></tr><tr><td>Employee PF (EPF) </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ded_provident_fund"]) . "</td></tr><tr><td>Professional Tax </td><td>: " . "&#8377; " . formatCurrency($salm_ded_professional_tax) . "</td></tr><tr><td>Leave Deduction </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ded_leave_ded"]) . "</td></tr><tr><td>TDS Deduction </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_total_tds_ded"]) . "</td></tr><tr><td>Deduction Policy </td><td>: " . "&#8377; " . formatCurrency(($value["salary_data"]["salm_ded_deduction_policy_amount"] + $value["salary_data"]["salm_late_join_deduction"])) . "</td><tr><tr><td>Employer ESIC </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ded_employer_esic"]) . "</td></tr><tr><td>Employee ESIC </td><td>: " . "&#8377; " . formatCurrency($value["salary_data"]["salm_ded_employee_esic"]) . "</td></tr><td>-----------------------------------</td><td>-----------------</td></tr><tr><td>Total Deduction</td><td>: " . "&#8377; " . formatCurrency($salm_ded_total_ded) . "</td></tr></table>";

			echo "<td>" . '<span data-popup="popover" title="<b>Salary Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $total_salary_data . '">' . "&#8377; " . money_format('%!i', $value["uacc_ext_salary"]) . "<span></td>";

			echo "<td>" . '<span data-popup="popover" title="<b>Net Payable Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $net_amount_data . ' ">' . "&#8377; " . money_format('%!i', $value["salary_data"]["salm_net_amount"]) . "<span></td>";

			echo "<td>" . '<span data-popup="popover" title="<b>Deduction Detail</b>" data-html="true" data-trigger="hover" data-placement="right" data-content=" ' . $total_deduction_data . ' ">' . "&#8377; " . money_format('%!i', $salm_ded_total_ded) . "<span></td>";

			echo "<td class='text-center' width='10%''><ul class='icons-list'>" . $hold_td . $view_link_td . $edit_link_td . $send_email_td . "</ul></td>";
			echo '</tr>';
		}
	}

}
?>
            </tbody>
        </table>

        <?php //if (isset($value["salary_data"]) && !empty($value["salary_data"])) {?>
                <div class="ln_solid"></div>
                <div class="static-footer-btn sticky">
                    <div class="col-md-4 text-center">
                        <h5 class="text-semibold no-margin"><i class="icon-cash4 position-left text-orange"></i> <?php echo "&#8377; "; ?><span class="net-amount"></span></h5>
                        <span class="text-muted text-size-small">Total</span>
                    </div>
                    <div class="col-md-4 text-center">
                        <h5 class="text-semibold no-margin"><i class="icon-cash4 position-left text-info"></i> <?php echo "&#8377; "; ?><span class="payble"></span></h5>
                        <span class="text-muted text-size-small">Total Payable</span>
                    </div>
                    <div class="col-md-4 text-center">
                        <h5 class="text-semibold no-margin"><i class="icon-piggy-bank position-left text-green"></i> <?php echo "&#8377; " . formatCurrency($total_ded_provident_fund); ?></h5>
                        <span class="text-muted text-size-small">Total Deducted Provident Fund</span>
                    </div>
                </div>

            <?php //}?>

    </div>
<script type="text/javascript">
var block_el = $('body');
var validation = '';
var is_update = 0;
var startIndex = 0;
var salary_created = "<?php echo $is_success; ?>";
var sendmail_url = "<?php echo $sendmail_url; ?>";
var savedate_url = "<?php echo $savedate_url; ?>";
var credited_date = "<?php echo $credited_date; ?>";
var send_pdf = "<?php echo $send_pdf; ?>";
var hold_url = "<?php echo $hold_url; ?>";
var step1 = "<?php echo $output_data["step1"]; ?>";
var step2 = "<?php echo $output_data["step2"]; ?>";
var step3 = "<?php echo $output_data["step3"]; ?>";
var total_ded_provident_fund = "<?php echo number_format((float) $total_ded_provident_fund, 2, '.', ''); ?>";
$(document).ready(function(){
    if(credited_date != ''){
        $("#date_div , #save_date").remove();
        var credited_date_temp = moment(credited_date   , "YYYY-MM-DD").format('DD-MM-YYYY');
        $("#created_date").text(credited_date_temp);
    }else{
        $("#created_date").remove();
    }

    $(".steps-validation").steps({
        headerTag: "h6",
        bodyTag: "fieldset",
        transitionEffect: "fade",
        titleTemplate: '#title#',
        autoFocus: true,
        submitButtonClass:'btn btn-primary',
        enableAllSteps: is_update,
        //startIndex: 1,
        onStepChanging: function (event, currentIndex, newIndex) {
            // Always allow going backward even if the current step contains invalid fields!
            var currentIndex_valid = true;
            if (currentIndex > newIndex){
                return true;
            }

            var form = $(this);
            // Clean up if user went backward before
            if (currentIndex < newIndex){
                // To remove error styles
                $(".body:eq(" + newIndex + ") label.error", form).remove();
                $(".body:eq(" + newIndex + ") .error", form).removeClass("error");
            }

            // Disable validation on fields that are disabled or hidden.
            form.validate().settings.ignore = ":disabled,:hidden";

            // Start validation; Prevent going forward if false
            $(".sheet-form-error").empty();
            if(currentIndex == 0){
                var req_month = $('#req_month').val();
                var req_year = $('#req_year').val();

                if(salary_created != 1){
                    currentIndex_valid = false;
                    show_stack('error','Please create salary');
                }

                else if(req_month == ''){
                    currentIndex_valid = false;
                    show_stack('error','Please select month');
                }

                else if(req_year == ''){
                    currentIndex_valid = false;
                    show_stack('error','Please create year');
                }

            }else if(currentIndex == 1){
                // if(step2 != 'on'){
                //     currentIndex_valid = false;
                //     show_stack('warning','Please add credited date');
                // }
                $("#save_date").click();
                if($('#final_date').val() == ''){
                    currentIndex_valid = false;
                   // show_stack('error','Please add credited date');
                }

            }else if(currentIndex == 2){

            }
            return currentIndex_valid;
        },

        onStepChanged: function (event, currentIndex, priorIndex) {
        },

        onFinishing: function (event, currentIndex) {
            currentIndex_valid = true;
            var form = $(this);
            form.validate().settings.ignore = ":disabled";
            var srno = $("#contents_table tbody tr").length;
            if(srno > 0){
                currentIndex_valid = true;
                getallFunction();
            }else{
                currentIndex_valid = form.valid();
                if(currentIndex_valid && srno > 0){
                    currentIndex_valid = true;
                    getallFunction();
                }else{
                    $(".contents-form-error").empty().html("<p>Please add at least one content</p>");
                    currentIndex_valid =false;
                }
            }
            return true;
        },

        onFinished: function (event, currentIndex) {
            location.reload();
        }
    });

    $(document).on('click','.generate_slip', function(e) {
        if(($('#req_month').val().length > 0) && ($('#req_year').val().length > 0)){
            $(".month").text($('#req_month').val());
            $(".year").text($('#req_year').val());
             $('#PDF_conf_modal').modal();
             e.preventDefault();
        }
    });

    footer_refresh()

    function footer_refresh(){
        var url = "<?php echo $footer_refresh_link; ?>";
        var year = $('#req_year').val();
        var month = $('#req_month').val();
        $.ajax({
            url: url,
            type: "GET",
            data: {
                year : year,
                month : month
            },
            success: function (returnData) {
                var payble = returnData- total_ded_provident_fund;

                var x=returnData;
                x=x.toString();
                var afterPoint = '';
                if(x.indexOf('.') > 0){
                    afterPoint = x.substring(x.indexOf('.'),x.length);
                }
                x = Math.floor(x);
                x=x.toString();
                var lastThree = x.substring(x.length-3);
                var otherNumbers = x.substring(0,x.length-3);
                if(otherNumbers != '')
                    lastThree = ',' + lastThree;
                var res = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree + afterPoint;

                var x=payble;
                x=x.toString();
                var afterPoint = '';
                if(x.indexOf('.') > 0){
                    afterPoint = x.substring(x.indexOf('.'),x.length);
                }
                x = Math.floor(x);
                x=x.toString();
                var lastThree = x.substring(x.length-3);
                var otherNumbers = x.substring(0,x.length-3);
                if(otherNumbers != '')
                    lastThree = ',' + lastThree;
                var res2 = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree + afterPoint;

                $( ".net-amount" ).html( res );
                $( ".payble" ).html( res2);

            }
        });
    }

    $(document).on('click','.generate_slip_confirm', function() {
        var year = $('#req_year').val();
        var month = $('#req_month').val();
        var url = "<?php echo $genrate_link; ?>";
        $.ajax({
            url: url,
            type: "POST",
            data: {
                req_view_year : year,
                req_view_month : month
            },
            beforeSend: function () {
                $(".generate_slip_confirm").attr('disabled', 'disabled');
                waitingDialog.show('Generating pay slip...');
            },
            success: function (returnData) {
                if (returnData == "generated") {

                   $("#PDF_conf_modal").modal('hide');
                    swal({
                        title: "Pay slip generated successfully",
                        confirmButtonColor: "#66BB6A",
                        type: "success",
                        },function(){
                            location.reload();
                        });
                } else {
                    show_stack('error','Please try again ! Pay slip generation fail');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                waitingDialog.hide();
               show_stack('error','Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
                $(".generate_slip_confirm").removeAttr("disabled");
            }
        });
    });

    $("#send_email").on("click", function () {
        $.ajax({
            url: sendmail_url,
            type: "GET",
            beforeSend: function () {
                $('#send_email').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                if (returnData == 'sent') {
                    swal({
                        title: "Mail is sent successfully",
                        confirmButtonColor: "#66BB6A",
                        type: "success",
                        });
                } else {
                    swal({
                        title: "Please try again ! Server encounter an error while sending mail",
                        confirmButtonColor: "#F44336",
                        type: "error",
                        });
                }

            },
            error: function (xhr, ajaxOptions, thrownError) {
               show_stack('error','Server encounter an error while sending mail');
            },
            complete: function () {
                $('#send_email').removeAttr("disabled");
            }
        });
    });

    $("#save_date").on("click", function () {
        var final_date = $('#final_date').val();
        var year = $('#req_year').val();
        var month = $('#req_month').val()+'-'+year;
        if(final_date == ''){
             swal({
                title: "Credited date should not be blank",
                confirmButtonColor: "#FF7043",
                type: "warning",
                });
             return false;
        }
        $.ajax({
            url: savedate_url,
            type: "POST",
            data: {
               // year : year,
                month : month,
                final_date : final_date
            },
            beforeSend: function () {
                $('#save_date').attr('disabled', 'disabled');
            },
            success: function (returnData) {
                //console.log(returnData);
                if (returnData.is_success) {
                    swal({
                        title: "Date Saved successfully",
                        confirmButtonColor: "#66BB6A",
                        type: "success",
                        });
                } else {
                    swal({
                        title: "Please try again ! Server encounter an error while saving",
                        confirmButtonColor: "#F44336",
                        type: "error",
                        });
                }

            },
            error: function (xhr, ajaxOptions, thrownError) {
               show_stack('error','Server encounter an error while saving');
            },
            complete: function () {
                $('#save_date').removeAttr("disabled");
            }
        });
    });

    $(".send_pdf_email").on("click", function () {
        var pdf_month = $(this).attr("data-month");
        var pdf_year = $(this).attr("data-year");
        var pdf_user = $(this).attr("data-user");
        var pdf_fname = $(this).attr("data-fname");
        var pdf_lname = $(this).attr("data-lname");
        var pdf_id = $(this).attr("data-id");

        $.ajax({
            url: send_pdf,
            type: "POST",
            data: {
               month : pdf_month,
               year : pdf_year,
               user_id : pdf_user,
               fname : pdf_fname,
               lname : pdf_lname,
               salary_id : pdf_id
            },
            beforeSend: function () {
                waitingDialog.show('Sending mail...');
            },
            success: function (returnData) {
                //console.log(returnData);
                if (typeof returnData != "undefined"){
                    if (returnData.is_success){
                        swal({
                        title: returnData.msg_string,
                        confirmButtonColor: "#66BB6A",
                        type: "success",
                        });
                    }else{
                        swal({
                        title: returnData.msg_string,
                        confirmButtonColor: "#F44336",
                        type: "error",
                        });
                    }
                }
                else{
                    swal({
                        title: "Please try again ! Server encounter an error while sending mail",
                        confirmButtonColor: "#F44336",
                        type: "error",
                        });
                }

            },
            error: function (xhr, ajaxOptions, thrownError) {
                waitingDialog.hide();
                show_stack('error','Server encounter an error while sending slip');
            },
            complete: function () {
                $(this).removeAttr("disabled");
                waitingDialog.hide();
            }
        });
    });

    $(".hold").on("click", function () {
        var id = $(this).attr("data-id");
        var hold_div = $(this);
        swal({
            title: "Are you sure you want to hold?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#EF5350",
            confirmButtonText: "Yes, hold it!",
            cancelButtonText: "No, cancel pls!",
            closeOnConfirm: false
        }, function(){
            $.ajax({
                url: hold_url,
                type: "POST",
                data: {
                   id : id
                },
                beforeSend: function () {
                    waitingDialog.show('Loading please wait...');
                },
                success: function (returnData) {
                    //console.log(returnData);
                    hold_div.remove();
                    if (typeof returnData != "undefined"){
                        if (returnData.is_success){
                            footer_refresh();
                            swal({
                            title: returnData.msg_string,
                            confirmButtonColor: "#66BB6A",
                            type: "success",
                            });
                        }else{
                            swal({
                            title: returnData.msg_string,
                            confirmButtonColor: "#F44336",
                            type: "error",
                            });
                        }
                    }
                    else{
                        swal({
                            title: "Please try again ! Server encounter an error while holding salary",
                            confirmButtonColor: "#F44336",
                            type: "error",
                            });
                    }

                },
                error: function (xhr, ajaxOptions, thrownError) {
                    waitingDialog.hide();
                    show_stack('error','Server encounter an error while holding salary');
                },
                complete: function () {
                    $(this).removeAttr("disabled");
                    waitingDialog.hide();
                }
            });
        });

    });

    $("#final_date").datetimepicker({
        format: 'DD-MM-YYYY',
        maxDate: new Date(),
        useCurrent: true
    });
    $("#req_month").datetimepicker({
        format: 'MMMM',
        useCurrent: false
    });
    $("#req_year").datetimepicker({
        format: 'YYYY',
        maxDate: new Date(),
        useCurrent: false
    });
    var all_user_list = $('#all_user_list').DataTable({
        keys: true,
        "order": [[0, "asc"]],
        'iDisplayLength': 100,
        columnDefs: [{orderable: false, targets: [6]},
                    { "targets": [ 3 ], "orderable": true },
        ],
    });
    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        width: 'auto'
    });

});

//Open pdf file to new tab
$('body').on('click', '.pdfUrlPass', function() {
    var url = $(this).attr("data-link");
    if(url){
        window.open(url, "_blank");
    }else{
        show_stack('error','Pdf file not found');
    }
});
</script>
