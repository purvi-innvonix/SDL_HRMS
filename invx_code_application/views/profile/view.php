<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

/*back*/
$link = '';
if (isset($_SERVER['HTTP_REFERER'])) {
	$link = $_SERVER['HTTP_REFERER'];
}

$is_update = FALSE;
$uacc_ext_report_to_uacc_fk = NULL;
if (isset($output_data["profile_data"]) && !empty($output_data["profile_data"])) {
	$controller_data = $output_data["profile_data"];
	if (isset($controller_data["user_accounts"], $controller_data["uacc_group"]) && !empty($controller_data["user_accounts"])) {
		$update_data = $controller_data["user_accounts"];
		$uacc_group = $controller_data["uacc_group"];
		$is_update = TRUE;
		if (!empty($controller_data["probation_leave"])) {
			$probation_leave = $controller_data['probation_leave']['leaq_probation_leave'];
			$update_data += array('probation_leave' => $probation_leave);
		}
	} else {
		$this->auth->set_error_message("User Information has been not found");
		$this->session->set_flashdata($this->auth->get_messages_array());
		redirect(base_url_cnt());
	}
}
$get_department_designation_list = array();
if (isset($output_data["get_department_designation_list"]) && !empty($output_data["get_department_designation_list"])) {
	$get_department_designation_list = $output_data["get_department_designation_list"];
}
$get_designation_list = get_designation_list();
if ($is_update) {
	$user_active_list = get_user_active_short_list(null, array(), array(), array(), array(), array($update_data['uacc_id']));
} else {
	$user_active_list = get_user_active_short_list();
}

$get_classes_list = array();
if (isset($output_data["get_classes_list"]) && !empty($output_data["get_classes_list"])) {
	$get_classes_list = $output_data["get_classes_list"];
}

$assets_list = ((isset($output_data["assets_list"]) && !empty($output_data["assets_list"])) ? $output_data["assets_list"] : NULL);
$attribute_list = ((isset($output_data["attribute_list"]) && !empty($output_data["attribute_list"])) ? $output_data["attribute_list"] : NULL);
$is_assets_available = ((isset($output_data["is_assets_available"]) && !empty($output_data["is_assets_available"])) ? $output_data["is_assets_available"] : FALSE);
$attribute_input_data = (($is_update && isset($update_data["uacc_ext_assets_attribute_value"]) && !empty($update_data["uacc_ext_assets_attribute_value"])) ? unserialize($update_data["uacc_ext_assets_attribute_value"]) : array());
$edit = false;
$Edit = false;
$is_emp = false;
$is_admin = false;
$data = array();
$profile = false;
//$delete_workExp_link = $cnt["url"] . "deleteWorkExp/";

$cand_dob = '';
if (isset($output_data['profile_data']) && !empty($output_data['profile_data'])) {
	$Edit = true;
	$profile_data = $output_data['profile_data']['user_accounts'];
}
if (isset($output_data['candidate_data'][0]) && !empty($output_data['candidate_data'][0])) {
	$edit = true;
	$data = $output_data['candidate_data'][0];
	$cand_dob = date("d-m-Y", strtotime($data['cand_dob']));
}

if ($this->auth->is_admin()) {
	$is_admin = TRUE;
}

setlocale(LC_MONETARY, 'en_IN');
?>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<style type="text/css">
	.tabbable li .position-left{
		margin-right: 8px;
	}
	.panel.panel-white{
		border-color: #ddd;
	}
	.panel-white .panel-heading{
		background-color: #eeeeee;
	}
	.nav-tabs > li > a{
		color: #333333;
	}
	label.control-label.col-lg-2.col-md-2.col-sm-2.col-xs-12{
		text-align: right;
	}
	.tabbable ul [class^="icon-"], [class*=" icon-"]{
		font-size: 20px;
	}
	.daterangepicker .calendar{
		max-width: 300px !important;
	}
	.daterangepicker .daterangepicker_input input{
		padding-left: 34px !important;
	}
	.grade-icon.user-grade {
	    padding: 10px 20px;
	    float: left;
	}
	.user-info {
	    float: left;
	}
</style>

 <div class="panel-body">
	<div class="media">
		<div class="media-left">
			<a href="#">
			<?php if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture']) && ($Edit)) {
	$sing_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
	?>
				<img src="<?php echo $sing_url; ?>" style="width: 55px; height: 55px;" alt="" class="emp-thumb">
				<?php } else {?>
				<img src="<?php echo base_url() . 'assets/images/Your+Profile+Photo.png'; ?>" style="width: 55px; height: 55px;" alt="" class="emp-thumb">
				<?php }?>
			</a>
		</div>

		<div class="media-body">

			<div class="heading-elements">
			    <div class="heading-btn-group">
			    	 <a href="<?php echo base_url() . 'profile/newput/' . $profile_data['uacc_id'] . '/profile_edit'; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-pencil7"></i></b>Edit</a>
			    </div>
		    </div>
		<div class="user-info">
		    <?php
if ($Edit) {?>
			<h6 class="media-heading margin-t-4"><b><?php echo $profile_data['first_name']; ?> (<?php echo $profile_data['emp_id']; ?>)</b></h6>
			<p class="text-muted des"></p>
			<?php } else {
	?>
				<h6 class="media-heading margin-t-4"><b><?php echo $data['cand_first_name']; ?> (<?php echo $profile_data['emp_id']; ?>)</b></h6>
			<p class="text-muted des"></p>
			<?php }?>
		</div>
		<span class="grade-icon user-grade"><i title="I Grade" class="grade-icon-<?=get_user_grade($profile_data['uacc_id'])?>"></i> &nbsp;</span>
		</div>
	</div>
</div>
<div class="row">
    <div class="clearfix"></div>
    <div class="tabbable">
        <ul class="nav nav-tabs nav-tabs-highlight nav-tabs-bottom nav-justified">
            <li class="active"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>General</a></li>
            <li><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-graduation2 position-left"></i>Qualification</a></li>
            <li><a href="#colored-justified-tab3" data-toggle="tab"><i class="icon-portfolio position-left"></i>Work Experience</a></li>
            <li><a href="#colored-justified-tab4" data-toggle="tab"><i class="icon-lock2 position-left"></i>Credentials</a></li>
            <li><a href="#colored-justified-tab5" data-toggle="tab"><i class="icon-library2 position-left"></i>Bank Details</a></li>
            <li><a href="#colored-justified-tab6" data-toggle="tab"><i class="icon-cog52 position-left"></i>Hardware &amp; Software</a></li>
            <li><a href="#colored-justified-tab7" data-toggle="tab"><i class="icon-file-empty position-left"></i>Documents</a></li>
        </ul>
        <form id="basic_detail_part_1_form"  class="form-horizontal form-label-left form-validate" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
        <?php if ($Edit) {
	$uid = $profile_data['uacc_cand_id'];

} else {
	$uid = $output_data['cand_id'];
}
?>
        <input type="hidden" name="cand_id" value="<?php echo $uid; ?>">
        <div class="tab-content">
        	 <div class="tab-pane active" id="colored-justified-tab1">
	            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
	            	<div class="panel">
            			<div class="panel-body">
            				<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
            					<a href="#" class="border" id="pic">

									<?php if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture']) && ($Edit)) {
	$sing_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
	?>
                                <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah" style="width: 200px; height: 180px;">
                            <?php } else {?>
                            <img src="<?php echo base_url() . 'assets/images/Your+Profile+Photo.png'; ?>" alt="img" class="emp-thumb-dark img-responsive" id="blah" style="width: 200px; height: 180px;">
                            <?php }?>

									<i class="icon-camera pic" style="display:  none;"></i>
								</a>
								<a href="#" class="border" id="signature">
								<?php if (isset($profile_data['uacc_ext_default_sign']) && !is_null($profile_data['uacc_ext_default_sign']) && ($Edit)) {
	$sing_url = base_url() . $this->config->item("signature_path") . $profile_data['uacc_ext_default_sign'];
	?>

	 <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah2" style="width: 300px; height: 80px;">

		<?php } else {?>
									<img src="<?php echo base_url() . 'assets/images/sign.png'; ?>" alt="img" class=" img-responsive" id="blah2" style="width: 300px; height: 80px;">
									<?php }?>

									<i class="icon-camera signature" style="display:  none;"></i>
								</a>
								<input type='file' name="profile_picture" id="imgInp" style="visibility:hidden;" />
								<input type='file' name="uacc_ext_default_sign" id="imgInp2" style="visibility:hidden;" />
            				</div>
            				<div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
            					<div class="panel panel-white">
            						<div class="panel-heading">
										<h4 class="text-semibold panel-title theme-color">
											Basic Informations
										</h4>
									</div>
									<div class="panel-body ">
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12">Email:<span class="required">*</span></label>
											<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_email');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($Edit ? $profile_data['uacc_email'] : NULL);
}
?>
												<!-- <input type="label" class="form-control" placeholder="Email/Username" value="<?php echo $field_value; ?>" name="uacc_email" required="required"> -->
												<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12 theme-color"><b><?php echo $field_value; ?></b></label>
												 <?php echo form_error('uacc_email'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">First Name:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('first_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($Edit) {
		$field_value = $profile_data['first_name'];
	} else {
		$field_value = ($data ? $data['cand_first_name'] : NULL);
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6"><b><?php echo ucwords($field_value); ?></b></label>
												<?php echo form_error('first_name'); ?>
											</div>


										</div>
										<div class="form-group">

											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Middle Name:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('middle_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($Edit ? $profile_data['middle_name'] : NULL);
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6"><b><?php echo ucwords($field_value); ?></b></label>
												<?php echo form_error('middle_name'); ?>
											</div>


										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Last Name:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('last_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($Edit) {
		$field_value = $profile_data['last_name'];
	} else {
		$field_value = ($data ? $data['cand_last_name'] : NULL);
	}
}
?>
												<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12"><b><?php echo ucwords($field_value); ?></b></label>
												<?php echo form_error('last_name'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Active:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">


											<?php
$checked = '';
$field_value = 'Inactive';
if ($Edit) {
	if ($profile_data['uacc_active'] == 1) {
		$checked = 'checked';
		$field_value = 'Active';
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6"><b><?php echo $field_value; ?></b></label>
											</div>
										</div>

										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Status:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">

											<?php
?>
												<select name="uacc_ext_join_status" type="text" class="" id="uacc_ext_join_status" disabled="" placeholder="Status" style="display: none;">
												<?php
$app_settings_9 = $this->config->item("app_settings_9");
if (isset($app_settings_9) && !empty($app_settings_9) && count($app_settings_9) > 0) {
	$user_group = set_value('uacc_ext_join_status');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_join_status'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Choose a join status</option>";
	}
	foreach ($app_settings_9 as $key => $value) {
		if (!(isset($user_group) && !empty($user_group))) {
			if (intval($value['key']) == 2) {
				$field_value = $value['value'];
			}
			echo "<option " . ((intval($value['key']) == 2) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
		} else {
			if (isset($user_group) && intval($user_group) == intval($value['key'])) {
				$field_value = $value['value'];
			}
			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
		}
	}
}
?>
												</select>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_join_status'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Department:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<select class="" data-placeholder="Choose a Department" name="uacc_ext_dept_id" id="uacc_ext_dept_id" required="required" style="display: none;">
												<?php
if (isset($get_department_designation_list) && !empty($get_department_designation_list) && count($get_department_designation_list) > 0) {
	$uacc_ext_dept_id = set_value('uacc_ext_dept_id');
	if (!isset($uacc_ext_dept_id) || empty($uacc_ext_dept_id)) {
		$uacc_ext_dept_id = ($is_update ? $update_data['uacc_ext_dept_id'] : NULL);
	}
	if (!(isset($uacc_ext_dept_id) && !empty($uacc_ext_dept_id))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
	}
	foreach ($get_department_designation_list as $key => $value) {
		if (isset($uacc_ext_dept_id) && intval($uacc_ext_dept_id) == intval($value['dept_id'])) {
			$field_value = $value['dept_name'];
		}
		echo "<option " . ((isset($uacc_ext_dept_id) && intval($uacc_ext_dept_id) == intval($value['dept_id'])) ? "selected='selected'" : "") . "value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
	}
}
?>
												</select>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_dept_id'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Probation Leave:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('probation_leave');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = (isset($update_data['probation_leave']) ? $update_data['probation_leave'] : '');
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('probation_leave'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Role:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php

function sort_by_id($a, $b) {
	return $a['ugrp_id'] < $b['ugrp_id'];
}

$user_group_list = $this->auth->get_groups();

if (isset($user_group_list) && !empty($user_group_list) && count($user_group_list) > 0) {
	usort($user_group_list, 'sort_by_id');
	$selected_user_group = array();
	$user_group = set_value('user_group');
	if (!isset($user_group) || empty($user_group)) {
		if (isset($uacc_group) && !empty($uacc_group) && is_array($uacc_group) && count($uacc_group) > 0) {
			foreach ($uacc_group as $key => $value) {
				array_push($selected_user_group, $key);
			}
		}
	} else {
		if (is_array($user_group) && count($user_group) > 0) {
			foreach ($user_group as $key => $value) {
				array_push($selected_user_group, $value);
			}
		}
	}
}
?>
												<div class="">
												<select class="" multiple name="user_group[]" id="user_group" required="required" style="display: none;">
												<option value="" disabled="disabled">Choose user role</option>
			                                        <?php foreach ($user_group_list as $key => $value) {

	if (isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) {
		$field_value = $value['ugrp_name'];
	}

	?>
			           <option value="<?=$value['ugrp_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>>
			                                                <?=$value['ugrp_name']?>
			                                        </option>
			                                        <?php }?>
			                                    </select>

			                                    </div>
			                                    <label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12">
<?php
$all_roles = [];
foreach ($user_group_list as $key => $value) {
	if ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group))) {
		$all_roles[] = ucwords($value['ugrp_name']);
	}
}
?>
			                                   	<b><?=implode(', ', $all_roles)?></b></label>
			                                    <?php echo form_error('user_group[]'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">HRM card id:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('hrm_card_id');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $update_data['hrm_card_id'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('hrm_card_id'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Reporting To:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<select class=""  name="uacc_ext_report_to_uacc_fk" id="uacc_ext_report_to_uacc_fk" required="required"  style="display: none;">
                                             <?php
$field_value = "";
if (isset($user_active_list) && !empty($user_active_list) && count($user_active_list) > 0) {
	$user_group = set_value('uacc_ext_report_to_uacc_fk');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_report_to_uacc_fk'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Report To</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Report To</option>";
	}
	foreach ($user_active_list as $user_value) {
		if (isset($user_group) && intval($user_group) == intval($user_value['uacc_id'])) {
			$field_value = $user_value['first_name'] . ' ' . $user_value['last_name'];
		}
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($user_value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user_value['uacc_id'] . "'>" . $user_value['first_name'] . ' ' . $user_value['last_name'] . "</option>";
	}
}
?>
											</select>
											<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo ucwords($field_value); ?></b></label>
											<?php echo form_error('uacc_ext_report_to_uacc_fk'); ?>
											</div>
										</div>
										<div class="form-group">

											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Emp Code<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('emp_id');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $update_data['emp_id'];
	}

}
?>
                                           <label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                           <?php echo form_error('emp_id'); ?>
											</div>


											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Joining Date:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_join_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = (isset($update_data['uacc_ext_join_date']) ? $update_data['uacc_ext_join_date'] : '');
		$field_value = DateTime::createFromFormat('Y-m-d', $field_value);
		$field_value = $field_value->format("d-m-Y");
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_join_date'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Designation:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<select class="" data-placeholder="Choose a Designation" name="uacc_ext_designation" id="uacc_ext_designation" required="required" style="display: none;">
                                        <?php
if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
	$user_group = set_value('uacc_ext_designation');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['uacc_ext_designation'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Designation</option>";
	}
	foreach ($get_designation_list as $desg_key => $desg_value) {
		if (isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) {
			$field_value = $desg_value['desg_code'] . " - " . $desg_value['desg_name'];
		}
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_code'] . " - " . $desg_value['desg_name'] . "</option>";
	}

}
?>
                                    </select>
                                    <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                    <?php echo form_error('uacc_ext_designation'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Resignation Date:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_resignation_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $update_data['uacc_ext_resignation_date'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                           <?php echo form_error('uacc_ext_resignation_date'); ?>
											</div>
										</div>

										<!-- -->

									</div>

            					</div>

            					<div class="panel panel-white">
									<div class="panel-heading">
										<h4 class="text-semibold panel-title theme-color">
											Personal Informations
										</h4>
									</div>
									<div class="panel-body">
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12">Email Id:<span class="required">*</span></label>
											<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
											<?php
$email = '';
if (isset($data['cand_email'])) {
	$email = $data['cand_email'];
}
if ($Edit) {
	$email = $update_data['uacc_personal_email'];
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $email; ?></b></label>
												<?php echo form_error('cand_email'); ?>
											</div>
										</div>


									<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Contact No:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
	<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['cand_contact_no_1'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_contact_no1'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_contact_no1'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Alternate Contact No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_contact_no2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['cand_contact_no_2'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_contact_no2'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_contact_no2'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Name:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
	<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_father_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_father_name'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_father_name'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_father_name'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Contact No:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_father_contact_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_father_contact_no'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_father_contact_no'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_father_contact_no'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Name:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
	<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_mother_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_mother_name'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_mother_name'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_mother_name'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Contact No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_mother_contact_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_mother_contact_no'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_mother_contact_no'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_mother_contact_no'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Spouse Name:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
	<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_spouse_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_spouse_name'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_spouse_name'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_spouse_name'); ?>

											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Spouse Date of Birth:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_spouse_dob');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['uacc_ext_spouse_dob'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_spouse_dob'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_spouse_dob'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Present Address:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add2');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['cand_address'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_add2'];
	}
}
?>
												<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_add2'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Permanent Address:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_add1');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['cand_per_address'] : NULL);
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_add1'];
	}
}
?>
												<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_add1'); ?>
											</div>
										</div>

										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">PAN Card No:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_pan_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_pan_no'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_pan_no'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Driving Licence No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_driving_licence');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_driving_licence'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_driving_licence'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Aadhar Card No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_adhaar_card');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_adhaar_card'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_adhaar_card'); ?>
											</div>
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Passport No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
												<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_passport');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_passport'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_passport'); ?>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Election Card No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_election_card');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_election_card'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_election_card'); ?>
											</div>

											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">UAN No:</label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_uan_number');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_uan_number'];
	}

}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
											</div>


										</div>

										<div class="form-group">
											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Date of Birth:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_dob');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($data ? $data['cand_dob'] : NULL);
	if ($Edit) {
		$dob = $update_data['uacc_dob'];
		$myDateTime = DateTime::createFromFormat('Y-m-d', $dob);
		$field_value = $myDateTime->format('d-m-Y');
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_dob'); ?>
											</div>

										</div>

									</div>

								</div>

								<div class="panel panel-white" style="display: none;">
									<div class="panel-heading">
										<h4 class="text-semibold panel-title theme-color">
											Salary Information
										</h4>
									</div>
									<div class="panel-body">
										<div class="form-group">

											<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Current Salary:<span class="required">*</span></label>
											<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_salary');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_salary'];
	}
}
?>
												<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
												<?php echo form_error('uacc_ext_salary'); ?>
											</div>
										</div>


									</div>
								</div>

            				</div>
            			</div>
            		</div>
            	</div>

            </div>


            <div class="tab-pane" id="colored-justified-tab2">
            	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Education Qualification
							</h4>
						</div>
						<div class="panel-body qualification">
							<table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
								<thead>
			                        <tr>
			                            <th>Qualification/Course/Degree</th>
			                            <th>Board/University/Institute</th>
			                            <th>Year</th>
			                            <th>Percentage</th>
			                        </tr>
			                    </thead>
			                    <tbody class="table-qua">
			                    <?php
if (isset($output_data, $output_data["candidate_qualification"]) && !empty($output_data["candidate_qualification"]) && count($output_data["candidate_qualification"]) > 0) {
	foreach ($output_data["candidate_qualification"] as $key => $value) {
		?>
			                    	<tr data-id="<?php echo $value['edu_id'] ?>">
			                    		<td><?php echo $value['qualification']; ?></td>
			                    		<td><?php echo $value['university']; ?></td>
			                    		<td><?php echo $value['passing_year']; ?></td>
			                    		<td><?php echo $value['percentage']; ?> % </td>

			                    	</tr>
			                    	<?php }
}?>
			                    </tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div class="tab-pane" id="colored-justified-tab3">
            	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Work Experience
							</h4>
						</div>
						<div class="panel-body">
							<table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
								<thead>
			                        <tr>
			                            <th>Company</th>
			                            <th>Designation</th>
			                            <th>Period</th>
			                            <th>Salary</th>
			                            <th>Reason For Leave</th>
			                        </tr>
			                    </thead>
			                    <tbody class="table-we">
			                    	<?php
if (isset($output_data, $output_data["candidate_work_exp"]) && !empty($output_data["candidate_work_exp"]) && count($output_data["candidate_work_exp"]) > 0) {
	foreach ($output_data["candidate_work_exp"] as $key => $value) {
		?>
			                    	<tr data-id="<?php echo $value['exp_id'] ?>">
			                    		<td><?php echo $value['company']; ?></td>
			                    		<td><?php echo $value['designation']; ?></td>
			                    		<td><?php echo $value['exp_period']; ?></td>
			                    		<td><?php echo "&#8377; ". money_format('%!i', $value['salary']); ?></td>
			                    		<td><?php echo $value['reason_for_leave']; ?></td>
			                    	</tr>
			                    	<?php }
}?>


			                    </tbody>

							</table>

						</div>
					</div>

				</div>
			</div>

			<div class="tab-pane" id="colored-justified-tab4">
            	<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Openproject
							</h4>
						</div>

					<div class="panel-body">
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Username:<span class="required">*</span></label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_open_project_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_open_project_username'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_open_project_username'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Password:<span class="required">*</span></label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_open_project_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_open_project_password'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_open_project_password'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Spark
							</h4>
						</div>
						<div class="panel-body">
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Username:<span class="required">*</span></label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_spark_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_spark_username'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_spark_username'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Password:<span class="required">*</span></label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_spark_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_spark_password'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_spark_password'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Email
							</h4>
						</div>
					<div class="panel-body">
						<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Username:</label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_email_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_email_username'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_email_username'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Password:</label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_email_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_email_password'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_email_password'); ?>
								</div>
							</div>
					</div>
					</div>
				</div>

				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Mantis Bug Tracker
							</h4>
						</div>
						<div class="panel-body">
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Username:</label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_mentis_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_mentis_username'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_mentis_username'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4">Password:</label>
								<div class="">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_account_mentis_password');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_account_mentis_password'];
	}
}
?>
									<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_account_mentis_password'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>



				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Custom Credentials
							</h4>
						</div>
						<div class="panel-body">
							<table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
								<thead>
			                        <tr>
			                            <th>Title</th>
			                            <th>Username</th>
			                            <th>Password</th>
			                            <th>Description</th>
			                        </tr>
			                    </thead>
			                    <tbody class="table-we">
			                    	<?php
if (isset($output_data, $output_data["candidate_cred"]) && !empty($output_data["candidate_cred"]) && count($output_data["candidate_cred"]) > 0) {
	foreach ($output_data["candidate_cred"] as $key => $value) {
		?>
			                    	<tr data-id="<?php echo $value['id'] ?>">
			                    		<td><?php echo $value['title']; ?></td>
			                    		<td><?php echo $value['user_name']; ?></td>
			                    		<td><?php echo $value['password']; ?></td>
			                    		<td><?php echo $value['description']; ?></td>
			                    	</tr>
			                    	<?php }
}?>


			                    </tbody>

							</table>

						</div>
					</div>

				</div>




			</div>

			<div class="tab-pane" id="colored-justified-tab5">
	            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-white">
						<div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								Bank Account Information
							</h4>
						</div>
						<div class="panel-body">
							<div class="form-group">
								<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Name As Per Bank Account:</label>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_username');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_bank_username'];
	}
}
?>
									<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_bank_username'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Bank Name:</label>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_bank_name'];
	}
}
?>
									<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_bank_name'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Branch Name:</label>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_branch_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_bank_branch_name'];
	}
}
?>
									<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_bank_branch_name'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">A/C No:</label>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_acc_no');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_bank_acc_no'];
	}
}
?>
									<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_bank_acc_no'); ?>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">IFSC Code:</label>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
								<?php
$field_value = NULL;
$temp_value = set_value('uacc_ext_bank_isfc_code');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = NULL;
	if ($Edit) {
		$field_value = $profile_data['uacc_ext_bank_isfc_code'];
	}

}
?>
									<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
									<?php echo form_error('uacc_ext_bank_isfc_code'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="tab-pane" id="colored-justified-tab6">
            	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-white">
						<?php
if ($is_assets_available && isset($assets_list) && !empty($assets_list) && count($assets_list) > 0) {
	if (isset($attribute_list) && !empty($attribute_list) && count($attribute_list) > 0) {
		$attribute_list_column_aatb_asst_id = array_column($attribute_list, "aatb_asst_id");
		foreach ($assets_list as $assets_list_key => $assets_list_value) {
			if (in_array($assets_list_value["asst_id"], $attribute_list_column_aatb_asst_id)) {
				?>
                        <div class="panel-heading">
							<h4 class="text-semibold panel-title theme-color">
								<?php echo $assets_list_value["asst_title"]; ?>
							</h4>
						</div>
                        <div class="panel-body">
                                        <?php
foreach ($attribute_list as $attr_key => $attr_value) {
					if (intval($assets_list_value["asst_id"]) === intval($attr_value["aatb_asst_id"])) {

						if (intval($attr_value["aatb_type"]) == 1) {

							$field_value = NULL;
							$temp_value = set_value(strval($attr_value["aatb_id"]));
							if (isset($temp_value) && !empty($temp_value)) {
								$field_value = $temp_value;
							} else {
								if ($is_update && isset($attribute_input_data) && !empty($attribute_input_data)) {
									foreach ($attribute_input_data as $post_key => $post_value) {
										if (intval($attr_value["aatb_id"]) === intval($post_value["field"])) {
											$field_value = strval($post_value["field_value"]);
										}
									}
								}
							}
							?>
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="<?php echo strval($attr_value["aatb_id"]); ?>">
                                    <?php echo $attr_value["aatb_title"]; ?>
                                    <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? '<span class="required">*</span>' : NULL); ?>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>

                                <?php echo form_error(strval($attr_value["aatb_id"])); ?>
                                </div>
                            </div>
                                                    <?php
}
					}
				}
				?>
                                    </div>
                                    <?php
}
		}
	}
}
?>



					</div>
				</div>
            </div>

            <div class="tab-pane" id="colored-justified-tab7">
            	<div class="tab-pane" id="colored-justified-tab6">
	            	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="panel panel-white">
							<div class="panel-heading">
								<h4 class="text-semibold panel-title theme-color">
									Documents
								</h4>
							</div>
							<div class="panel-body">
								<div class="form-group">

								</div>
							</div>
						</div>
					</div>
	            </div>
            </div>


        </div>

        </form>
   </div>
</div>
<script type="text/javascript">

	var cand_id =  "<?php if ($Edit) {
	echo $profile_data['uacc_cand_id'];

} else {
	echo $output_data['cand_id'];
}?>";
</script>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/employee.js?v=<?php echo $this->config->item('curr_ver')?>"></script>



