<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;

$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    $update_data = $output_data["update_data"];
    $is_update = TRUE;
}
//echo "<pre>"; print_r($output_data['update_data']['cand_id']);exit;
//$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {

    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;
}
$back = $cnt["url"] . "/";
$interview_taken_user_list = array();
$apply_for_list = array();
if (isset($output_data["interview_taken_user_list"]) && !empty($output_data["interview_taken_user_list"])) {
    $interview_taken_user_list = $output_data["interview_taken_user_list"];
}
if (isset($output_data["apply_for_list"]) && !empty($output_data["apply_for_list"])) {
    $apply_for_list = $output_data["apply_for_list"];
}
?>
<style type="text/css">
	.error{
  		color: #F44336;
	}
    .panel-body{
        padding: 0 20px;
    }
    textarea{resize: none;}
    .table > tbody#Experience > tr > td {
        padding: 3px 0px 3px 3px;
    }
    .new_drop .choice{
        top: 0px !important;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td {
    	padding: -1px 0px 3px 20px;
	}
    .static-full-name-user{
        text-align: left !important;
        padding: 7px 0;
        /*border: 1px solid #ddd;*/
    }
    #static-prac-taken-user, #static-full-name-user{
        border: 1px solid #ddd;
        padding: 7px 0;
        border-radius: 3px;
        padding-left: 12px;
        padding-right: 31px;
        width: 100%;
        background-color: #fafafa;
        color: #999999;
    }
    .required{
        color: red;
    }
   
    
    /*.salary_class_div .select2-container--below{
        display: none;
    }*/
</style>


<?php
$basic_value = array(1,2,3,4,5);
$round_value = array(3, 2, 5);
$basic_sta = $update_data['cfbk_is_written'];
$wri_sta = $update_data['cfbk_is_written'];
$tech_sta = $update_data['cfbk_is_technical'];
$prac_sta = $update_data['cfbk_is_practical'];
$hr_sta = $update_data['cfbk_is_hr'];


if (in_array($wri_sta,$round_value)){
  $wri_radio_cls =  " radio_dis";
}else{
  $wri_radio_cls = "";  
}

if (in_array($tech_sta,$round_value)){
  $tech_radio_cls =  " radio_dis";
}else{
  $tech_radio_cls = "";  
}

if (in_array($prac_sta,$round_value)){
  $prac_radio_cls =  " radio_dis";
}else{
  $prac_radio_cls = "";  
}

if (in_array($hr_sta,$round_value)){
  $hr_radio_cls =  " radio_dis";
}else{
  $hr_radio_cls = "";  
}


if (in_array($wri_sta,$round_value)){
  $wri_read =  "disabled='disabled'";
}else{
  $wri_read = "";  
}

if (in_array($tech_sta,$round_value)){
  $tech_read =  "disabled='disabled'";
}else{
  $tech_read = "";  
}

if (in_array($prac_sta,$round_value)){
  $prac_read =  "disabled='disabled'";
}else{
  $prac_read = "";  
}

if (in_array($hr_sta,$round_value)){
  $hr_read =  "disabled='disabled'";
}else{
  $hr_read = "";  
}


if($update_data['cfbk_is_written'] == 3){
	$restrict_written = 1;
}else{
	$restrict_written = 0;
}

if($update_data['cfbk_is_technical'] == 3){
	$restrict_technical = 1;
}else{
	$restrict_technical = 0;
}

if($update_data['cfbk_is_practical'] == 3){
	$restrict_practical = 1;
}else{
	$restrict_practical = 0;
}

if($update_data['cfbk_is_hr'] == 3){
	$restrict_hr = 1;
}else{
	$restrict_hr = 0;
}		

/*For on page load display step*/

if( $update_data['cfbk_is_hr'] != 1 && $update_data['cfbk_is_practical'] == 3 && $update_data['cfbk_is_technical'] == 3 && $update_data['cfbk_is_written'] == 3 ){
    $display_current_tab = 4;
}
else if( $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 3 && $update_data['cfbk_is_technical'] == 3 && $update_data['cfbk_is_written'] == 3 ){
    $display_current_tab = 4;
}
else if( $update_data['cfbk_is_hr'] == 1 && ($update_data['cfbk_is_practical'] == 2 || $update_data['cfbk_is_practical'] == 5 || $update_data['cfbk_is_practical'] == 6 ) && $update_data['cfbk_is_technical'] == 3 && $update_data['cfbk_is_written'] == 3 ){
    $display_current_tab = 3;
}
else if( $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 1 && $update_data['cfbk_is_technical'] == 3 && $update_data['cfbk_is_written'] == 3 ){
    $display_current_tab = 3;
}
else if( $update_data['cfbk_is_written'] == 3 && $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 1 && $update_data['cfbk_is_technical'] == 1 ){
    $display_current_tab = 2;
}
else if( $update_data['cfbk_is_written'] == 3 && $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 1 && ($update_data['cfbk_is_technical'] == 2 || $update_data['cfbk_is_technical'] == 5) ){
    $display_current_tab = 2;
}
else if( $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 1 && $update_data['cfbk_is_technical'] == 1 && $update_data['cfbk_is_written'] != 1 ){
    $display_current_tab = 1;
}
else if( $update_data['cfbk_is_hr'] == 1 && $update_data['cfbk_is_practical'] == 1 && $update_data['cfbk_is_technical'] == 1 && ($update_data['cfbk_is_written'] == 1 || $update_data['cfbk_is_written'] == 4) ){
    $display_current_tab = 0;
}else{
    $display_current_tab = 1;   
}

?>



<?php
if (isset($update_data['cand_first_name']) && !empty($update_data['cand_first_name'])) {
   $cand_fir_name = $update_data['cand_first_name'];
}else{
   $cand_fir_name = "";
}
if (isset($update_data['cand_middle_name']) && !empty($update_data['cand_middle_name'])) {
   $cand_mid_name = $update_data['cand_middle_name'];
}else{
   $cand_mid_name = "";
}
if (isset($update_data['cand_last_name']) && !empty($update_data['cand_last_name'])) {
   $cand_las_name = $update_data['cand_last_name'];
}else{
   $cand_las_name = "";
}
?>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
             <?php echo ucfirst($cand_fir_name) . " " . ucfirst($cand_las_name).", ".ucfirst($update_data['car_name']); /* echo $child["short_title"] . " Information"; */ ?></span>
             <span class="can_dis_name">
                <span>
                    <label class="btn btn-primary btn-sm" id="edit_every_step">Edit</label>
                    <button type="submit" class="btn btn-success edit_step_record edit_save_btn" name="basic_detail">Save</button>
                    <a href="javascript:void(0);" class="btn btn-danger edit_step_record edit_cancel_btn">Cancel</a>
                </span>
                <?php /* <span class="dis_can_name"><?php echo ucfirst($cand_fir_name) . " " . ucfirst($cand_las_name).", ".ucfirst($update_data['car_name']); ?></span> */ ?>    
             </span></h3>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<?php $this->load->view("templates/flash_messages");?>
<!-- <div class="row theme-wizard"> -->
	<div class="row">
    <!-- <div class="theme-wizard"> -->
        <!-- <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1"> -->
            <!-- <div class="panel-heading" style="padding: 0;"></div> -->
               <!--  <div class="panel"> -->
                    <div class="panel-body">
                        <form action="<?php echo current_full_url(); ?>" class="form-horizontal form-label-left steps-basic steps-validation can_wiz_form can_form_part_display" id="basic_detail_part_1_form" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                            <h6><small>General</small> </h6>
        <fieldset id="fieldset_basic_info">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
                    <div class="panel-heading" style="padding: 0;"></div>
                        <div class="panel">
                            <div class="panel-body">
                                <div class="show-loader"></div>
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12 col-xs-12" >
                                            <div class="x_title">
                                                <h4>Basic Information</h4>
                                            </div>
                                        </div>
                                    </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group can-resume-main-div">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_resume');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_resume'] : NULL);
                                }
                            ?>
                            <label class="control-label col-md-1 col-sm-1 col-xs-1" for="cand_resume">Resume:<span class="required">*</span>
                            </label>
                            <div class="col-md-3 col-sm-3 col-xs-12 can-det-resume-div">
                               <input type="file" name="cand_resume" id="cand_resume" accept=".pdf,.doc,.docx">
                                <div class="help-block">(Allowed file extentions: pdf,doc,docx)</div>
                                <div id="resume-errors"></div>
                                <?php echo form_error('cand_resume'); ?>
                            </div>
                            <div class="col-md-3 col-sm-3 col-xs-12 can-det-resume-div">  
                            <?php
                                $applicant_resume = $this->config->item("applicant_resume");
                                if(isset($field_value) && !empty($field_value)){
                                    if(file_exists($applicant_resume . $field_value)){
                                ?>
                                     <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>
                                        <label class="control-label">Download</label><a href="<?=base_url() .$applicant_resume . $field_value?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a>     
                                <?php
                                    }else{
                                        $cand_aws_folder = $update_data['cand_aws_folder'];
                                        $aws_file_url = "candidate/candidate/get_aws_file/".$cand_aws_folder.$field_value;
                                    ?>
                                        <label class="control-label ex-re-lbl"><?= $field_value; ?></label><br/>
                                        <label class="control-label">Download</label><a href="<?php echo site_url($aws_file_url); ?>" target="_blank" title="Resume"><i class="icon-profile resume-icon-lbl"></i></a> 
                                 <?php           
                                    }
                                }
                            ?>    
                            </div>
                        </div> 
                    </div>
                </div>                    
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">   
                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_first_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_first_name'] : NULL);
                                }
                            ?>
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_first_name">First Name:<span class="required">*</span>
                            </label>

                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input value="<?php echo $field_value; ?>"  id="cand_first_name" name="cand_first_name"  type="text" required="required" data-parsley-required-message="Please enter first name" class="form-control" onkeypress="return isChar(event)" maxlength="25"/>
                                <?php echo form_error('cand_first_name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_middle_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_middle_name'] : NULL);
                                }
                            ?>
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_middle_name">Middle Name:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input value="<?php echo $field_value; ?>"  id="cand_middle_name" name="cand_middle_name"  type="text" class="form-control" onkeypress="return isChar(event)" maxlength="25"/>
                                <?php echo form_error('cand_middle_name'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_last_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_last_name'] : NULL);
                                }
                            ?>
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_last_name">Last Name:<span class="required">*</span>
                            </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>"  id="cand_last_name" name="cand_last_name"  type="text" required="required" data-parsley-required-message="Please enter last name" class="form-control" onkeypress="return isChar(event)" maxlength="25"/>
                                    <?php echo form_error('cand_last_name'); ?>
                                </div>
                        </div>

                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_marital_status');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_marital_status'] : NULL);
                                }
                            ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_marital_status">Marital Status:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_marital_status" name="cand_marital_status"  type="text" required="required" data-parsley-required-message="Please enter marital status" class="form-control" onkeypress="return isChar(event)"/>
                                    <?php echo form_error('cand_marital_status'); ?>
                                </div>
                        </div>

                        <div class="form-group">
                                <?php
												$field_value = NULL;
												$temp_value = set_value('cand_gender');
												if (isset($temp_value) && !empty($temp_value)) {
												    $field_value = $temp_value;
												} else {
												    $field_value = ($is_update ? $update_data['cand_gender'] : NULL);
												}
											?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_gender">Gender:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <label class="radio-inline">
                                        <input type="radio" name="cand_gender"  class="styled1" <?=(strtoupper($field_value)==strtoupper('male') ? 'checked="checked"' : '')?> value="male">
                                        Male
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="cand_gender" class="styled1" <?=(strtoupper($field_value)==strtoupper('female') ? 'checked="checked"' : '')?> value="female">
                                        Female
                                    </label>
                                    <?php echo form_error('cand_gender'); ?>
                                </div>
                         </div>

                        <div class="form-group">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('cand_address');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['cand_address'] : NULL);
                                }
                            ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_address">Present Address:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <textarea id="cand_address" name="cand_address" type="text" required="required" data-parsley-required-message="Please enter present address" class="form-control"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('cand_address'); ?>
                                </div>
                        </div>
                    </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cand_email');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cand_email'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_email">E-mail:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="cand_email" name="cand_email"  type="email" class="form-control"  required="required" data-parsley-required-message="Please enter email address"/>
                                    <?php echo form_error('cand_email'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cand_contact_no_1');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cand_contact_no_1'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_contact_no_1">Contact Number:<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon">+91</span>
                                        <input value="<?php echo $field_value; ?>"  id="cand_contact_no_1" name="cand_contact_no_1"  type="text"  class="form-control"  required="required" data-parsley-required-message="Please enter contact number"  data-parsley-maxlength="10" data-parsley-maxlength-message="Maximum 10 digits allowed" data-parsley-errors-container="#contact-error" onkeypress="return isNumber(event)">
                                    </div>
                                    <?php echo form_error('cand_contact_no_1'); ?>
                                    <div id="contact-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cand_contact_no_2');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cand_contact_no_2'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_contact_no_2">Alternate Number:</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon">+91</span>
                                        <input value="<?php echo $field_value; ?>"  id="cand_contact_no_2" name="cand_contact_no_2"  type="text"  class="form-control" data-parsley-maxlength="10" data-parsley-maxlength-message="Maximum 10 digits allowed" data-parsley-errors-container="#contact1-error" onkeypress="return isNumber(event)"/>
                                    </div>
                                    <?php echo form_error('cand_contact_no_2'); ?>
                                    <div id="contact1-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cand_dob');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['cand_dob']) && !empty($update_data['cand_dob'])) {
                                                $cand_dob = new DateTime($update_data['cand_dob']);
                                                $field_value = $cand_dob->format("d/m/Y");
                                            }
                                        }
                                    }
                                 ?>

                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_dob">Date Of Birth:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">

                                    <input value="<?php echo $field_value; ?>" id="cand_dob"  name="cand_dob"  type="text" required="required" data-parsley-required-message="Please enter date of birth" class="form-control" />
                                    <?php echo form_error('cand_dob'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cand_per_address');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['cand_per_address'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_per_address">Permanent Address:<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                <textarea id="cand_per_address" name="cand_per_address"  type="text" required="required" data-parsley-required-message="Please enter permanent address" class="form-control"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('cand_per_addres'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                            <div class="form-group">
                                <label for="past_job_challenging" class="col-sm-5 col-lg-5 col-md-5 col-xs-12 text-right">What aspects of your past/present jobs have been most challenging?:</label>
                                <div class="col-sm-4 col-lg-4 col-md-4 col-xs-12">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('past_job_challenging');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['past_job_challenging'] : NULL);
                                    }
                                ?>
                                    <textarea name="past_job_challenging" id="past_job_challenging" class="form-control" readonly="readonly"><?=$field_value?></textarea>
                                    <?php echo form_error('past_job_challenging'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="professional_challenge" class="col-sm-5 col-lg-5 col-md-5 col-xs-12 text-right">Tell me about a professional challenge you've faced and how it was resolved?:</label>
                                <div class="col-sm-4 col-lg-4 col-md-4 col-xs-12">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('professional_challenge');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['professional_challenge'] : NULL);
                                    }
                                ?>
                                    <textarea name="professional_challenge" id="professional_challenge" class="form-control" readonly="readonly"><?=$field_value?></textarea>
                                    <?php echo form_error('professional_challenge'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="strength" class="col-sm-5 col-lg-5 col-md-5 col-xs-12 text-right">What do you consider to be strength of yours?:</label>
                                <div class="col-sm-4 col-lg-4 col-md-4 col-xs-12">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('strength');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['strength'] : NULL);
                                    }
                                ?>
                                    <textarea name="strength" id="strength" class="form-control" readonly="readonly"><?=$field_value?></textarea>
                                    <?php echo form_error('strength'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="weaknesses" class="col-sm-5 col-lg-5 col-md-5 col-xs-12 text-right">What do you consider to be your weaknesses?:</label>
                                <div class="col-sm-4 col-lg-4 col-md-4 col-xs-12">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('weaknesses');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['weaknesses'] : NULL);
                                    }
                                ?>
                                    <textarea name="weaknesses" id="weaknesses" class="form-control" readonly="readonly"><?=$field_value?></textarea>
                                    <?php echo form_error('weaknesses'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="good_fit_position" class="col-sm-5 col-lg-5 col-md-5 col-xs-12 text-right">Tell me why you would be a good fit for this position?:</label>
                                <div class="col-sm-4 col-lg-4 col-md-4 col-xs-12">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('good_fit_position');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['good_fit_position'] : NULL);
                                    }
                                ?>
                                    <textarea name="good_fit_position" id="good_fit_position" class="form-control" readonly="readonly"><?=$field_value?></textarea>
                                    <?php echo form_error('good_fit_position'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($output_data['qualification'] != NULL) {?>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h4>Educational Qualifications</h4>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Qualification/Course/Degree</th>
                                                        <th>Board/University/Institute</th>
                                                        <th>Year</th>
                                                        <th>Percentage</th>
                                                    </tr>
                                                </thead>
<tbody id="Qualification">
    <?php
        foreach ($output_data['qualification'] as $value) {
            echo '<tr><td><input type="text" name="course_name[]" class="form-control validate_table" placeholder="Degree" value="' . $value['qualification'] . '" readonly="true"></td><td><input type="text" name="board_name[]" class="form-control validate_table"  placeholder="Board" value="' . $value['university'] . '" readonly="true"></td>
                <td><input type="text" name="year[]" class="form-control validate_table" placeholder="Year"  value="' . $value['passing_year'] . '" readonly="true"></td><td><input type="text" name="perce[]" class="form-control validate_table" placeholder="Percentage(%)" value="' . $value['percentage'] . '%" readonly="true"></td></tr>';
        }
    ?>
</tbody>
                                </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } 
                    if ($output_data['work_experience'] != NULL && $output_data['work_experience'][0]['company'] != NULL) {
                    ?>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h4>Work Experience</h4>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Company</th>
                                                <th>Designation</th>
                                                <th width="200px">From - To</th>
                                                <th>Salary</th>
                                                <th>In Hand PM</th>
                                                <th>Last Increase Month+Year</th>
                                                <th>Reason For Leave</th>
                                            </tr>
                                        </thead>
<tbody id="Experience">
<?php
    foreach ($output_data['work_experience'] as $value) {
        echo '<tr><td><textarea name="comapny[]" class="form-control" placeholder="Comapny" id="fcompany" readonly="true">' . $value['company'] . '</textarea></td><td><textarea name="designation[]" class="form-control " placeholder="Designation"  id="fdesignation" readonly="true">' . $value['designation'] . '</textarea></td><td><textarea type="text" name="fromto[]" class="form-control " placeholder="Ex: March 2010 To July 2015"  id="fformto" readonly="true">' . $value['exp_period'] . '</textarea></td><td><textarea type="text" name="salary[]" class="form-control " placeholder="Ex: 25000"  id="fsalary" onkeypress="return isNumber(event)" readonly="true">&#8377; ' . money_format('%!i', $value['salary']) . '</textarea></td><td><textarea type="text" name="in_hand_pm[]" class="form-control " placeholder="Ex: 25000"  id="fsalary" onkeypress="return isNumber(event)" readonly="true">&#8377; ' . money_format('%!i', $value['in_hand_pm']) . '</textarea></td><td><textarea type="text" name="last_increase_month_year[]" class="form-control " placeholder="Ex: 20000" readonly="true">' . $value['last_increase_month_year'] . '</textarea></td><td><textarea type="text" name="reason[]" class="form-control " placeholder="Reason For Leave"  id="freason" readonly="true">' . $value['reason_for_leave'] . '</textarea></td></tr>';
    }
?>
</tbody>
</table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php }if (($update_data['cand_iswork_before'] == "1") || ($update_data['cand_is_friend_relative_compnay'] == "1")) {
                    ?>
<div class="row">
    <div class="col-lg-12" style="border-bottom: 1px solid #eee;margin-bottom: 38px;
    padding-bottom: 38px;">
    <?php if ($update_data['cand_iswork_before'] == "1") {
        ?>
        <div class="form-group">
            <label for="work_before" class="col-lg-6" style="float: left;">Have candidate ever applied/worked for this company before ?<span class="required">*</span></label>
            <div class="col-lg-3">
                <input type="radio"  name="work_before" value="yes" disabled <?php if ($update_data['cand_iswork_before'] == "1") {
                echo 'checked';
            }
            ?> >
                <span style="margin-right: 6px;" ><span>Yes</span>
                <input type="radio" name="work_before" value="no" disabled <?php if ($update_data['cand_iswork_before'] != "1") {
                echo 'checked';
            }
            ?> > <span> No</span>
            </div>
        </div>
    <?php }?>
    <div class="form-group"  <?php if ($update_data['cand_iswork_before'] != "1") {
        echo 'hidden';
    }
    ?> >
        <label for="explain" class="col-lg-6">Please Explain</label>
        <div class="col-lg-5">
            <textarea name="explain" class="form-control" readonly="true"><?php echo $update_data['cand_current_company_explanation']; ?></textarea>
        </div>
    </div>
    <?php if ($update_data['cand_is_friend_relative_compnay'] == "1") {
        ?>
    <div class="form-group">
        <label for="work_fr" class="col-lg-6" style="float: left;">Do candidate have any friends or relatives working with this company ?<span class="required">*</span></label>
        <div class="col-lg-3">
            <input type="radio"  name="work_fr"  value="yes" disabled <?php if ($update_data['cand_is_friend_relative_compnay'] == "1") {
            echo 'checked';
        }
        ?> ><span style="margin-right: 6px;" >Yes</span>
            <input type="radio" name="work_fr"  value="no" disabled <?php if ($update_data['cand_is_friend_relative_compnay'] != "1") {
            echo 'checked';
        }
        ?> ><span>No</span>
        </div>
    </div>
    <?php }?>
    <div class="form-group" <?php if ($update_data['cand_is_friend_relative_compnay'] != "1") {
        echo 'hidden';
    }
    ?> >
        <label for="state_np" class="col-lg-6">State Name And Position</label>
        <div class="col-lg-5">
            <textarea name="state_np" class="form-control" readonly="true"><?php echo $update_data['cand_friend_relative_names']; ?></textarea>
        </div>
    </div>

 </div>
 </div>
 <?php }?>

 <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h4>Apply Job Information</h4>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_applied_for">Apply For:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select required="required"  data-parsley-required-message="Please select apply for" class="form-control select2" data-placeholder="Select Apply For" name="cand_applied_for" id="cand_applied_for">
                                            <?php
                                                if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
                                                    $user_group = set_value('cand_applied_for');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['cand_applied_for'] : NULL);
                                                    }
                                                    if (!(isset($user_group) && !empty($user_group))) {
                                                        echo "<option value='' selected='selected' disabled='disabled'>Select Apply For</option>";
                                                    }
                                                    foreach ($apply_for_list as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['car_id'])) ? "selected='selected'" : "") . "value='" . $value['car_id'] . "'>" . $value['car_name'] . "</option>";
                                                    }
                                                }
                                            ?>
                                            </select>
                                            <?php echo form_error('cand_applied_for'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_level">Profession:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select  required="required" data-parsley-required-message="Please select profession" class="form-control select2" data-placeholder="Select Profession" name="cand_level" id="cand_level">
                                                <?php
$designation_list = $this->config->item("app_settings_5");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
    $user_group = set_value('cand_level');
    if (!isset($user_group) || empty($user_group)) {
        $user_group = ($is_update ? $update_data['cand_level'] : NULL);
    }
    if (!(isset($user_group) && !empty($user_group))) {
        echo "<option value='' selected='selected' disabled='disabled'>Select Profession</option>";
    }
    foreach ($designation_list as $key => $value) {
        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
    }
}
?>
                                            </select>
                                            <?php echo form_error('cand_level'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cand_expectation');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cand_expectation'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_expectation">Expected CTC:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input  required="required" data-parsley-required-message="Please enter expected CTC" value="<?php echo $field_value; ?>" id="cand_expectation" name="cand_expectation"  type="text" class="form-control" />
                                            <?php echo form_error('cand_expectation'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">

                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_notice_period">Notice Period:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select  class="form-control select2" name="cand_notice_period" id="cand_notice_period">
                                                            <option disabled="true" selected>Select Notice Period</option>
                                        <?php
                                                $field_value = NULL;
                                                $temp_value = set_value('cand_notice_period');
                                                if (isset($temp_value) && !empty($temp_value)) {
                                                    $field_value = $temp_value;
                                                } else {
                                                    $field_value = ($is_update ? $update_data['cand_notice_period'] : NULL);
                                                }

                                                $data_list = $this->config->item("notice_period");
                                                if (isset($data_list) && !empty($data_list) && count($data_list) > 0) {

                                                    foreach ($data_list as $key => $value) {
                                                        echo "<option value='" . $value['key'] . "' ".($field_value == $value['key'] ? 'selected': '').">" . $value['value'] . "</option>";
                                                    }
                                                }
                                        ?>
                                                        </select>
                                            <?php echo form_error('cand_notice_period'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="x_title">
                                        <h4>Past Job Information</h4>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12 col-xs-12" >
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_exp_year">Experience Year:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control select2" data-placeholder="Select Experience Year" name="cand_exp_year" id="cand_exp_year">
                                                <?php
                                                $designation_list = $this->config->item("app_settings_3");
                                                if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                                    $user_group = set_value('cand_exp_year');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['cand_exp_year'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Year</option>";
                                                    foreach ($designation_list as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <?php echo form_error('cand_exp_year'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_exp_month">Experience Month:</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control select2" data-placeholder="Select Experience Month" name="cand_exp_month" id="cand_exp_month">
                                                <?php
                                                    $designation_list = $this->config->item("app_settings_4");
                                                    if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                                        $user_group = set_value('cand_exp_month');
                                                        if (!isset($user_group) || empty($user_group)) {
                                                            $user_group = ($is_update ? $update_data['cand_exp_month'] : NULL);
                                                        }
                                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Month</option>";
                                                        foreach ($designation_list as $key => $value) {
                                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                        }
                                                    }
                                                    ?>
                                            </select>
                                            <?php echo form_error('cand_exp_month'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cand_ctc');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cand_ctc'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_ctc">Current CTC:</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input  value="<?php echo $field_value; ?>" id="cand_ctc" name="cand_ctc"  type="text" class="form-control col-md-7 col-xs-12" />
                                            <?php echo form_error('cand_ctc'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h4>Interview Information</h4>

                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="row">
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cand_interview_date');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                if ($is_update) {
                                                    if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
                                                        $cand_interview_date = new DateTime($update_data['cand_interview_date']);
                                                        $field_value = $cand_interview_date->format("d/m/Y");
                                                    }
                                                }
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_interview_date">Interview Date:<span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input value="<?php echo $field_value; ?>" id="cand_interview_date"  name="cand_interview_date"  type="text" required="required" data-parsley-required-message="Please enter interview date" class="form-control" />
                                            <?php echo form_error('cand_interview_date'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cand_interview_time');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                if ($is_update) {
                                                    if (isset($update_data['cand_interview_date']) && !empty($update_data['cand_interview_date'])) {
                                                        $cand_interview_date = new DateTime($update_data['cand_interview_date']);
                                                        $field_value = $cand_interview_date->format("g:i A");
                                                    }
                                                }
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_interview_time">Interview Time:<span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <input  value="<?php echo $field_value; ?>" id="cand_interview_time" name="cand_interview_time"  type="text" required="required" data-parsley-required-message="Please enter interview time" class="form-control" />
                                            <?php echo form_error('cand_interview_time'); ?>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12" >

                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cand_comment');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cand_comment'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cand_comment">Interview Comment:</label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <textarea id="cand_comment"  name="cand_comment"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Comment"><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cand_comment'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 

                     <?php  /* ?><div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div><?php */ ?>
        </fieldset>
        <h6><small>Written</small></h6>
        <fieldset id="fieldset_written_info">
            <?php 
                $json_can_data = $update_data['json_candidate_result'];
                $store_res =   json_decode($json_can_data);

                $aptitude_test = $store_res->aptitude_test;
                $technical_test = $store_res->technical_test;

                $apptitude_attempted_question = $store_res->total_apptitude_attempted_question;
                $apptitude_question = $store_res->total_apptitude_question;
                $apptitude_correct_ans = $store_res->total_apptitude_correct_ans;
                $apptitude_Percentage = round($apptitude_correct_ans/$apptitude_question*100,2);

                $technical_attempted_question = $store_res->total_technical_attempted_question;
                $technical_question = $store_res->total_technical_question;
                $technical_correct_ans = $store_res->total_technical_correct_ans;
                $technical_Percentage = round($technical_correct_ans/$technical_question*100,2);

                $marks = $store_res->marks;
                $total_questions = $store_res->total_questions;
            ?>
            <?php if(isset($aptitude_test) || isset($technical_test)){  ?>
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_title test_res_dis">
                        <h4>Test Result Information</h4>
                    </div>
                </div>                
            <div class="row can_step_two_wiz">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-10 col-md-10 col-sm-11 col-xs-11 col-lg-offset-1" style="width: 65%;">
                    <table class="writting_result_table" align="center" border="1" cellspacing="0" cellpadding="3"> 
                        <tr>
                            <td style="text-align:center"><b>Sr#</b></td>
                            <td style="text-align:center"><b>Test</b></td>
                            <td style="text-align:center"><b>Attempted</b></td>
                            <td style="text-align:center"><b>Marks</b></td>
                            <td style="text-align:center"><b>Percentage</b></td>
                        </tr>
                        <?php $count = 1; ?>
                        <?php if(isset($aptitude_test)){ ?>
                            <tr>
                                <td style="text-align: center;"><?=$count++;?></td>
                                <td style="text-align: center;"><?=$aptitude_test?></td>
                                <td style="text-align: center;"><?=$apptitude_attempted_question?></td>
                                <td style="text-align: center;"><?=$apptitude_correct_ans?>/<?=$apptitude_question?></td>
                                <td style="text-align: center;"><?=$apptitude_Percentage?>%</td>
                            </tr>
                        <?php } ?>
                        <?php if(isset($technical_test)){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$count++;?></td>
                                    <td style="text-align: center;"><?=$technical_test?></td>
                                    <td style="text-align: center;"><?=$technical_attempted_question?></td>
                                    <td style="text-align: center;"><?=$technical_correct_ans?>/<?=$technical_question?></td>
                                    <td style="text-align: center;"><?=$technical_Percentage?>%</td>
                                </tr>
                        <?php } ?>
                                    <tr style="background-color: #b0bacc">
                                        <td style="text-align: center;" colspan="3"><b>Total</b></td>
                                        <td style="text-align: center;"><b><?=$marks?>/<?=$total_questions?></b></td>
                                        <td style="text-align: center;"><b></b></td>
                                    </tr>
                                </table>
                </div>
            </div>
            </div>
        <?php } ?>
        <div class="row" style="margin-bottom: 20px;">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                <div class="col-lg-10 col-md-10 col-sm-11 col-xs-11 col-lg-offset-1" style="margin-top: 5px;">
                <div class="form-group">
                    <?php 
                    //$get_result_id = $this->uri->segment(4); 
                    $get_result_id = $output_data['update_data']['cand_id'];
                    ?>
                    <input type="hidden" name="store_result_id" value="<?php echo $get_result_id; ?>" id="store_result_id">

                    <label class="control-label col-md-2 col-sm-4 col-xs-12" for="cfbk_is_written"> Written round:<span class="required">*</span></label>
                     <div class="col-md-8 col-sm-8 col-xs-12 control-label">
                      <label class="radio-inline new_drop" style="padding-top: 0px;">
                        <input type="radio" name="cfbk_is_written" <?php echo $wri_read; ?> id="radio_status" class="styled1" value="3" <?=($update_data['cfbk_is_written'] == 3 ? 'checked="checked"' : '') ?> required > <span class="convText wri_radio<?php echo $wri_radio_cls; ?>">Cleared </span>
                     </label>
     
                    <label class="radio-inline new_drop" style="padding-top: 0px;">
                        <input type="radio" name="cfbk_is_written" <?php echo $wri_read; ?> id="radio_status" class="styled1" value="2" <?=($update_data['cfbk_is_written'] == 2 ? 'checked="checked"' : '') ?>  required ><span class="convText wri_radio<?php echo $wri_radio_cls; ?>"> Not Cleared </span>
                     </label>
     
                     <label class="radio-inline new_drop" style="padding-top: 0px;">
                        <input type="radio" name="cfbk_is_written" <?php echo $wri_read; ?> id="radio_status" class="styled1" value="5" <?=($update_data['cfbk_is_written'] == 5 ? 'checked="checked"' : '') ?> required ><span class="convText wri_radio<?php echo $wri_radio_cls; ?>"> On Hold </span>
                     </label>
                </div>
                </div>
                <?php echo form_error('cfbk_is_written'); ?>

<?php if(!empty($update_data['cand_taken_by_id']) && isset($update_data['cand_taken_by_id']) && !empty($update_data['cfbk_is_written']) && isset($update_data['cfbk_is_written']) && ($update_data['cfbk_is_written'] == 3) ){ ?>
<div class="form-group" id="Assign">
<?php   }else{ ?>
<div class="form-group" id="Assign" style="display: none;">
<?php  } ?>
                        <label class="control-label col-md-2 col-lg-2 col-sm-4 col-xs-12" for="cand_taken_by">Assign To:<span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                    <?php  if($wri_read){ 
                                $get_cand_taken_by_name = get_user_name($update_data['cand_taken_by']);
                                $taken_by_full_name = $get_cand_taken_by_name->first_name." ".$get_cand_taken_by_name->last_name;
                                echo "<label class='control-label static-full-name-user' id='static-full-name-user'>".$taken_by_full_name."</label>";
                            } ?>
                            <span id="interview_taken_div" style="display: <?= $wri_read ? 'none' : 'block'?>;">
                                <select class="form-control select1 select2" data-placeholder="Select Interview Assign To" <?php echo $wri_read; ?> name="cand_taken_by" required id="cand_taken_by">
                                    <?php 
                                        $interview_taken_user_list = $output_data["interview_taken_user_list"]; 
                                        if (isset($interview_taken_user_list) && !empty($interview_taken_user_list) && count($interview_taken_user_list) > 0) {
                                                $user_group = $update_data['cand_taken_by'];
                                                echo "<option value='' disabled='disabled'  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Interview Assign To</option>";
                                                foreach ($interview_taken_user_list as $key => $value) {
                                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . ucfirst($value['first_name'] . " " . $value['last_name']) . (isset($value['dept_name']) ? " - " . $value['dept_name'] : NULL) . "</option>";
                                                }
                                            }
                                    ?>       
                                </select>
                            </span>
                        </div>
                </div>

        <?php  /* ?>        <div class="col-md-5 center-block assign_candcon_btn">
                    <button type="button" class="btn btn-primary Save assign_btn" disabled>Confirm</button>
                </div><?php */ ?>
            </div>


<?php
if (!empty($question_list) && isset($question_list)) {
?>

  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ques_ans_container">
    <div class="total_result">
      <div class="total_result-container">
          <div class="total_result_data col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="question col-lg-10 col-md-10 col-sm-11 col-xs-11 col-lg-offset-1 test_result_dis_tbl">

<?php
$p = 1;
  foreach ($question_list as $key => $value) {
    ?>
                    <div class="que col-lg-12 col-md-12 col-sm-12 col-xs-12 can_ques_ans_list">

                    <h4>
                        <span>Q<?php echo $p; ?></span>
                        <strong><?php echo html_entity_decode($value['question_text']); ?></strong>
                    </h4>
                    <ul>

                    <?php
$this->db->where('question_id', $value['question_id']);
    $answer_list = $this->db->get('options')->result_array();

    if ($value['question_type'] == "MCQ Single Choice") {
      echo '<li>';
      foreach ($answer_list as $key => $value1) {
        if ($value1['id'] == $value['cand_ans_id']) {
          $checked = 'checked';
        } else {
          $checked = '';
        }

        if ($value['correct_answer_id'] == $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id']) {
          $color_class = 'green_color';
        } else {
          $color_class = '';
        }

        if ($value['correct_answer_id'] != $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id']) {
          $color_class = 'red_color';
        }
        if ($value['correct_answer_id'] != $value['cand_ans_id'] && $value['correct_answer_id'] == $value1['id']) {
          $color_class = 'green_color';
        }
        ?>

                   <!-- <ul>
                    <li> -->
                     <span class="<?php echo $checked; ?>">
                         <input type="radio" id=<?php echo $value1['id']; ?> value= <?php $value1['id'];?> name="answer_array[]" disabled>
                     </span>
                    <div class=" <?php echo $color_class; ?> ">
                      <?php echo str_replace('&lt;br/&gt;', '<br>', $value1['option_text']); ?>
                    </div>
                    <?php
}
      echo '</li>';
    } else {
      echo '<li>';
      foreach ($answer_list as $key => $value2) {

        $user_ans = explode(",", $value['cand_ans_id']);
        $correct_answer_array = explode(",", $value['correct_answer_id']);

        if (in_array($value2['id'], $user_ans)) {
          $checked = 'checked';
        } else {
          $checked = '';
        }

        if (in_array($value2['id'], $correct_answer_array)) {
          $color_class = 'green_color';
        } else {

          $color_class = '';

          if (in_array($value2['id'], $user_ans)) {
            $color_class = 'red_color';
          }

        }

        /*if ($value['correct_answer_id'] != $value['cand_ans_id'] && in_array($value2['id'], $user_ans)) {
                                  $color_class = 'red_color';
                              }

                              $result_common = array_intersect($correct_answer_array, $user_ans);
                              if (in_array($value2['id'], $result_common)) {
                                  $color = 'green_color';
        */
        ?>

                            <span class=" chkbox <?php echo $checked; ?>">
                            <input type="checkbox" id="<?php echo $value2['id']; ?>" value="<?php $value2['id'];?> name="answer_array[]" disabled>
                            </span>
                            <div class="<?php echo $color_class; ?>"><?php echo str_replace('&lt;br/&gt;', '<br>', $value2['option_text']); ?>
                            </div>
                            <?php
}
      echo '</li>';
    }
    ?>

                    </ul>
                    </div>
                    <?php
$p++;
  }
  $this->session->unset_userdata('quiz_data');?>




                    </div>
                    </div>

                    </div>
                    </div>
                    </div>
                    <?php }?>


            </div> 
        </div>           
        <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
        </fieldset>
        <h6><small>Technical</small></h6>
        <fieldset id="fieldset_technical_info">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" >
                            <div class="x_title">
                                <h4>Technical Information</h4>
                                <div class="clearfix"></div>
                            </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                    <!-- <div class="row"> -->
                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_basic_skill');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
                                            }
                                        ?>

                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_basic_skill">Basic Skill:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                             <select class="form-control select2" <?php echo $tech_read;  ?> data-placeholder="Basic Skill" name="cfbk_basic_skill" id="cfbk_basic_skill" required>
                                                <?php
                                                    $basicskill_list = $this->config->item("app_settings_16");
                                                    if (isset($basicskill_list) && !empty($basicskill_list) && count($basicskill_list) > 0) {
                                                        $user_group = set_value('cfbk_basic_skill');
                                                        if (!isset($user_group) || empty($user_group)) {
                                                            $user_group = ($is_update ? $update_data['cfbk_basic_skill'] : NULL);
                                                        }
                                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Basic skill</option>";
                                                        foreach ($basicskill_list as $key => $value) {
                                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                        }
                                                    }
                                                ?>
                                            </select>

                                            <?php echo form_error('cfbk_basic_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_technical_skill');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_technical_skill">Technical Skill:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control select2 required" <?php echo $tech_read; ?> data-placeholder="Technical Skill" name="cfbk_technical_skill" id="cfbk_technical_skill" required>
                                                <?php
                                                    $cfbk_technical_skill = $this->config->item("app_settings_16");
                                                    if (isset($cfbk_technical_skill) && !empty($cfbk_technical_skill) && count($cfbk_technical_skill) > 0) {
                                                        $user_group = set_value('cfbk_technical_skill');
                                                        if (!isset($user_group) || empty($user_group)) {
                                                            $user_group = ($is_update ? $update_data['cfbk_technical_skill'] : NULL);
                                                        }
                                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Technical skill</option>";
                                                        foreach ($cfbk_technical_skill as $key => $value) {
                                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                        }
                                                    }
                                                ?>
                                            </select>

                                            <?php echo form_error('cfbk_technical_skill'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_knowledge_deepness');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_knowledge_deepness'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_knowledge_deepness">Knowledge Deepness:<span class="required">*</span>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control select2" <?php echo $tech_read;  ?> data-placeholder="Knowledge Deepness" name="cfbk_knowledge_deepness" id="cfbk_knowledge_deepness" required>

                                             <?php
                                                $cfbk_knowledge_deepness = $this->config->item("app_settings_16");
                                                if (isset($cfbk_knowledge_deepness) && !empty($cfbk_knowledge_deepness) && count($cfbk_knowledge_deepness) > 0) {
                                                    $user_group = set_value('cfbk_knowledge_deepness');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['cfbk_knowledge_deepness'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Knowledge Deepness</option>";
                                                    foreach ($cfbk_knowledge_deepness as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                            ?>
                                            </select>

                                            <?php echo form_error('cfbk_knowledge_deepness'); ?>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-6 col-sm-6 col-xs-12" >
                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_overall_skill');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_overall_skill'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_overall_skill">Overall Skill:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select class="form-control select2" <?php echo $tech_read; ?> data-placeholder="Overall Skill" name="cfbk_overall_skill" id="cfbk_overall_skill" required>

                                             <?php
                                                $cfbk_overall_skill = $this->config->item("app_settings_16");
                                                if (isset($cfbk_overall_skill) && !empty($cfbk_overall_skill) && count($cfbk_overall_skill) > 0) {
                                                    $user_group = set_value('cfbk_overall_skill');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['cfbk_overall_skill'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Overall Skill</option>";
                                                    foreach ($cfbk_overall_skill as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                            ?>
                                            </select>

                                            <?php echo form_error('cfbk_overall_skill'); ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_representation_skill');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_representation_skill'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_representation_skill">Representation Skill:<span class="required">*</span></label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                        
                                            <select class="form-control select2" data-placeholder="Representation Skill" <?php echo $tech_read; ?> name="cfbk_representation_skill" id="cfbk_representation_skill" required>

                                             <?php
                                                $cfbk_representation_skill = $this->config->item("app_settings_16");
                                                if (isset($cfbk_representation_skill) && !empty($cfbk_representation_skill) && count($cfbk_representation_skill) > 0) {
                                                    $user_group = set_value('cfbk_representation_skill');
                                                    if (!isset($user_group) || empty($user_group)) {
                                                        $user_group = ($is_update ? $update_data['cfbk_representation_skill'] : NULL);
                                                    }
                                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Representation Skill</option>";
                                                    foreach ($cfbk_representation_skill as $key => $value) {
                                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                    }
                                                }
                                            ?>
                                            </select>
                                            <?php echo form_error('cfbk_representation_skill'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                  <div class="col-md-12 col-sm-12 col-xs-12" > 
                                <div class="form-group">
                                        <?php
                                            $field_value = NULL;
                                            $temp_value = set_value('cfbk_comment');
                                            if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                            } else {
                                                $field_value = ($is_update ? $update_data['cfbk_comment'] : NULL);
                                            }
                                        ?>
                                        <label class="control-label" style="" for="cfbk_comment">Feedback Comment:</label>
                                        <div class="">
                                       <textarea style="width: 100%;" id="cfbk_comment" name="cfbk_comment"  type="text"  class="form-control tinymce_basic_can_technical custom_feed_textarea"  placeholder="Comment" required><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cfbk_comment'); ?>
                                        </div>
                                    </div>
                     </div>

    <?php /* ?>        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 	<div class="form-group">
    					<label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_comment">Feedback Comment:<span class="required">*</span> <span id="cfbk_comment_error_display" class="error" for="cfbk_comment" style="display:none;color: #F44336;">  Please enter feedback comment</span></label>
    						<div class="col-md-9 col-sm-9 col-xs-12 control-label">
							    <textarea style="width: 100%;" id="cfbk_comment" name="cfbk_comment"  type="text"  class="form-control tinymce_basic"  placeholder="Comment" required><?php echo $field_value; ?></textarea>
                                            <?php echo form_error('cfbk_comment'); ?>	
     						</div>
					</div>
            </div><?php */ ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-md-6 col-sm-6 col-xs-12" >
                 	<div class="form-group">
    					<label class="control-label col-md-4 col-sm-4 col-xs-12" for="cfbk_is_technical">Technical Round:<span class="required">*</span></label>
    						<div class="col-md-8 col-sm-8 col-xs-12 control-label">
							    <label class="radio-inline new_drop" style="padding-top: 0px;">
							        <input type="radio" name="cfbk_is_technical" <?php echo $tech_read; ?> value="3" id="cfbk_is_technical"  class="styled1" value="3" <?=($update_data['cfbk_is_technical'] == 3 ? 'checked="checked"' : '') ?>  required> <span class="convText tech_radio<?php echo $tech_radio_cls; ?>">Cleared </span>
							    </label>
     
							    <label class="radio-inline new_drop" style="padding-top: 0px;">
							        <input type="radio" value="2" <?php echo $tech_read; ?> name="cfbk_is_technical" id="cfbk_is_technical" class="styled1" value="2" <?=($update_data['cfbk_is_technical'] == 2 ? 'checked="checked"' : '') ?>  required><span class="convText tech_radio<?php echo $tech_radio_cls; ?>"> Not Cleared </span>
							    </label>
     
						      	<label class="radio-inline new_drop" style="padding-top: 0px;">
						        	<input type="radio" value="5" <?php echo $tech_read; ?> name="cfbk_is_technical" id="cfbk_is_technical" class="styled1" value="5" <?=($update_data['cfbk_is_technical'] == 5 ? 'checked="checked"' : '') ?> required ><span class="convText tech_radio<?php echo $tech_radio_cls; ?>"> On Hold </span>
						        </label>
     						</div>
					</div>
                 </div>
                 		<div class="col-md-6 col-sm-6 col-xs-12"></div>
            </div>

                
            </div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                <?php /* ?>    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="button" class="btn btn-success save_btn_tech_step" name="basic_detail_pract">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div><?php */ ?>

        </fieldset>
<h6><small>Practical</small></h6>
<fieldset id="fieldset_practical_info">

        
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="col-md-12 col-sm-12 col-xs-12" >
            <div class="x_title">
                <h4>Practical Information</h4>
                <div class="clearfix"></div>
            </div>
    	</div>
    </div>
</div>    	
<div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
        	<div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_need_practical"> Need Practical:</label>
                <div class="col-md-2 col-sm-2 col-xs-12">
                    <label class="switch">
                        <input type="checkbox" id="cfbk_need_practical" <?php echo $prac_read; ?> name="cfbk_need_practical" <?php if (isset($update_data['cfbk_need_practical']) && !empty($update_data['cfbk_need_practical'])) {echo 'checked="checked"';}?>>
                        <span class="slider round"></span>
                    </label>
                    <?php echo form_error('cfbk_need_practical'); ?>
                </div>
                <div class="pract_detail_display" style="display: <?=$update_data['cfbk_need_practical'] == '1' ? 'block' : 'none'?>;">
                    <label class="control-label col-md-2 col-lg-2 col-sm-2 col-xs-12" for="practical_taken_by">Assign To:<span class="required">*</span></label>
                    <div class="col-md-5 col-sm-5 col-xs-12">
                        <?php
                            if($prac_read){
                                $prac_cand_taken_by_name = get_user_name($update_data['practical_taken_by']);
                                $prac_taken_by_full_name = $prac_cand_taken_by_name->first_name." ".$prac_cand_taken_by_name->last_name;
                                echo "<label class='control-label static-prac-taken-user' id='static-prac-taken-user'>".$prac_taken_by_full_name."</label>";
                            }
                        ?>
                        <span id="practical_taken_div" style="display: <?= $prac_read ? 'none' : 'block'?>;">
                            <select class="form-control select1 select2" data-placeholder="Practical Assign To" <?php echo $prac_read; ?> name="practical_taken_by" id="practical_taken_by" required>    
                                <?php 
                                $interview_taken_user_list = $output_data["interview_taken_user_list"];
                                if (isset($interview_taken_user_list) && !empty($interview_taken_user_list) && count($interview_taken_user_list) > 0) {
                                    if(isset($update_data['practical_taken_by']) && !empty($update_data['practical_taken_by'])){
                                        $user_group_prac = $update_data['practical_taken_by'];
                                    }elseif(isset($update_data['cand_taken_by']) && !empty($update_data['cand_taken_by'])){
                                        $user_group_prac = $update_data['cand_taken_by'];
                                    }
                                    echo "<option value='' disabled='disabled'  " . (!(isset($user_group_prac) && !empty($user_group_prac)) ? "selected='selected'" : NULL) . "  >Select Practical Interview Assign To</option>";
                                    foreach ($interview_taken_user_list as $key => $value) {
                                        echo "<option " . ((isset($user_group_prac) && intval($user_group_prac) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . ucfirst($value['first_name'] . " " . $value['last_name']) . (isset($value['dept_name']) ? " - " . $value['dept_name'] : NULL) . "</option>";
                                    }
                                }
                                ?>       
                            </select>
                        </span>
                        <?php echo form_error('practical_taken_by'); ?>
                    </div>
                </div>    
            </div>	
        </div>  
</div>          

            <?php
                if (isset($update_data['cfbk_is_practical_time']) && !empty($update_data['cfbk_is_practical_time'])) {
                    $cand_dob = new DateTime($update_data['cfbk_is_practical_time']);
                    $prac_time = $cand_dob->format("d-m-Y H:i");
                }else{
                    $prac_time = "";
                }
            ?>   
<div class="row pract_detail_display" style="display: <?=$update_data['cfbk_need_practical'] == '1' ? 'block' : 'none'?>;">
        <div class="col-md-6 col-sm-6 col-xs-12">                      
            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical_time"> Practical Time:<span class="required">*</span></label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <input type="text" <?php echo $prac_read; ?> name="cfbk_is_practical_time" placeholder="Practical Time" id="cfbk_is_practical_time" value="<?php echo $prac_time; ?>" class="form-control" required>
                    <?php echo form_error('cfbk_is_practical_time'); ?>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_prac_complete_status"> Completed status:</label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Completed status" name="cfbk_practical_complete_status" id="cfbk_practical_complete_status">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('cfbk_practical_complete_status');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_practical_complete_status'] : NULL);
                            }

                            $complete_status_list = $this->config->item("app_settings_16");
                            if (isset($complete_status_list) && !empty($complete_status_list) && count($complete_status_list) > 0) {
                                $user_group = set_value('cfbk_practical_complete_status');
                                if (!isset($user_group) || empty($user_group)) {
                                    $user_group = ($is_update ? $update_data['cfbk_practical_complete_status'] : NULL);
                                }
                                echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Complete Status</option>";
                                foreach ($complete_status_list as $key => $value) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                    <?php echo form_error('cfbk_practical_complete_status'); ?>
                </div>
            </div>

             <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_practical_coding_std"> Coding Standard:</label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Coding Standard" name="cfbk_practical_coding_std" id="cfbk_practical_coding_std">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('cfbk_practical_coding_std');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_practical_coding_std'] : NULL);
                            }

                            $coding_std = $this->config->item("app_settings_16");
                            if (isset($coding_std) && !empty($coding_std) && count($coding_std) > 0) {
                                $user_group = set_value('cfbk_practical_coding_std');
                                if (!isset($user_group) || empty($user_group)) {
                                    $user_group = ($is_update ? $update_data['cfbk_practical_coding_std'] : NULL);
                                }
                                echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Coding Standard</option>";
                                foreach ($coding_std as $key => $value) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                    <?php echo form_error('cfbk_practical_coding_std'); ?>
                </div>
            </div>
		            <?php
		               $field_value = NULL;
		               $temp_value = set_value('cfbk_practical_time_taken');
		               if (isset($temp_value) && !empty($temp_value)) {
		                   $field_value = $temp_value;
		               } else {
		                   $field_value = ($is_update ? $update_data['cfbk_practical_time_taken'] : NULL);
		               }
		            ?>
	    <?php /* ?>        <div class="form-group">
	                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_practical_time_taken"> Time Taken: </label>
	                <div class="col-md-9 col-sm-9 col-xs-12">
	                	<input type="text" name="cfbk_practical_time_taken" placeholder="Practical Time" id="cfbk_practical_time_taken" value="<?php echo $field_value; ?>" class="form-control" required>
	                    <?php echo form_error('cfbk_practical_time_taken'); ?>
	                </div>
	            </div><?php */ ?>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">

            <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical_task"> Practical Task:</label>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <select class="form-control select2" <?php echo $prac_read; ?> data-placeholder="Select Practical Task" name="cfbk_is_practical_task" id="cfbk_is_practical_task">
		                <?php
		                if (isset($practical_task_list) && !empty($practical_task_list) && count($practical_task_list) > 0) {
		                        $user_group = $update_data['cfbk_is_practical_task'];
		                        if (!isset($user_group) || empty($user_group)) {
		                            $user_group = ($user_group ? $user_group : NULL);
		                        }
		                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Practical Task</option>";
		                    foreach ($practical_task_list as $key => $value) {
		                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['pract_id'])) ? "selected='selected'" : "") . "value='" . $value['pract_id'] . "'>". $value['desg_name'] . " - "  . $value['pract_name'] . "</option>";
		                    }
		                }
		                ?>
                	</select>
                	<?php echo form_error('cfbk_is_practical_task'); ?>
                </div>
		    </div> 

		    <div class="form-group">
	                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_practical_time_taken"> Time Taken:</label>
	                <div class="col-md-9 col-sm-9 col-xs-12">
	                	<input type="text" <?php echo $prac_read; ?> name="cfbk_practical_time_taken" placeholder="Practical Time" id="cfbk_practical_time_taken" value="<?php echo $field_value; ?>" class="form-control">
	                    <?php echo form_error('cfbk_practical_time_taken'); ?>
	                </div>
	        </div>
        </div> 
</div>      
		<div class="row">				
                <div class="form-group">
                    <?php
                        $field_value = NULL;
                        $temp_value = set_value('cfbk_practical_comment');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['cfbk_practical_comment'] : NULL);
                        }
                    ?>
                <label class="control-label" for="cfbk_practical_comment">Feedback Comment:</label>
                    <div class="">
                        <textarea style="width: 100%;" id="cfbk_practical_comment" name="cfbk_practical_comment"  type="text" class="form-control tinymce_basic_can_practical custom_feed_textarea" placeholder="Comment" required><?php echo $field_value; ?></textarea>
                        <?php echo form_error('cfbk_practical_comment'); ?>
                    </div>
                </div>
        </div>
<div class="row pract_detail_display" style="display: <?=$update_data['cfbk_need_practical'] == '1' ? 'block' : 'none'?>;">
    <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
    			<label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_practical">Practical Round:</label>
					<div class="col-md-9 col-sm-9 col-xs-12 control-label">
					    <label class="radio-inline new_drop" style="padding-top: 0px;">
					        <input type="radio" name="cfbk_is_practical" <?php echo $prac_read; ?> id="cfbk_is_practical" class="styled1" value="3" <?=($update_data['cfbk_is_practical'] == 3 ? 'checked="checked"' : '') ?>  > <span class="convText prac_radio<?php echo $prac_radio_cls; ?>">Cleared </span>
					    </label>

					    <label class="radio-inline new_drop" style="padding-top: 0px;">
					        <input type="radio" name="cfbk_is_practical" <?php echo $prac_read; ?> id="cfbk_is_practical" class="styled1" value="2" <?=($update_data['cfbk_is_practical'] == 2 ? 'checked="checked"' : '') ?>  ><span class="convText prac_radio<?php echo $prac_radio_cls; ?>"> Not Cleared </span>
					    </label>

				      	<label class="radio-inline new_drop" style="padding-top: 0px;">
				        	<input type="radio" <?php echo $prac_read; ?> name="cfbk_is_practical" id="cfbk_is_practical" class="styled1" value="5" <?=($update_data['cfbk_is_practical'] == 5 ? 'checked="checked"' : '') ?>  ><span class="convText prac_radio<?php echo $prac_radio_cls; ?>"> On Hold </span>
				        </label>
					</div>
			</div>
		</div>
	</div>

		<div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
 <?php /* ?>       <div class="static-footer-btn sticky">
            <div class="">
                <button type="button" class="btn btn-success save_btn_pract_step" name="basic_detail">Save</button>
                <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
            </div>
        </div> <?php */ ?>

        </fieldset>
        <h6><small>HR</small></h6>
        <fieldset id="fieldset_hr_info">
           <div class="row">
               <div class="col-md-12 col-sm-12 col-xs-12" >
			         <div class="x_title">
		               <h4>HR Information</h4>
		               <div class="clearfix"></div>
			         </div>
    				</div>

 					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
 						<div class="col-md-6 col-sm-6 col-xs-12">

         		<div class="form-group">
                	<label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_attitude"> Attitude:<span class="required">*</span></label>
                	<div class="col-md-9 col-sm-9 col-xs-12">
                    	<select class="form-control select2" <?php echo $hr_read; ?> data-placeholder="Attitude" name="cfbk_attitude"  id="cfbk_attitude" required>
                        <?php

                            $field_value = NULL;
                            $temp_value = set_value('cfbk_attitude');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_attitude'] : NULL);
                            }

                            $hr_attitude = $this->config->item("app_settings_16");
                            if (isset($hr_attitude) && !empty($hr_attitude) && count($hr_attitude) > 0) {
                                $user_group = set_value('cfbk_attitude');
                                if (!isset($user_group) || empty($user_group)) {
                                    $user_group = ($is_update ? $update_data['cfbk_attitude'] : NULL);
                                }
                                echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Attitude</option>";
                                foreach ($hr_attitude as $key => $value) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                }
                            }
                        ?>
                     </select>
                    <?php echo form_error('cfbk_attitude'); ?>
                  </div>
               </div>

                <div class="form-group">
                   <?php
                       $field_value = NULL;
                       $temp_value = set_value('cfbk_communication_skill');
                       if (isset($temp_value) && !empty($temp_value)) {
                           $field_value = $temp_value;
                       } else {
                           $field_value = ($is_update ? $update_data['cfbk_communication_skill'] : NULL);
                       }
                   ?>
                   <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_communication_skill">Communication Skill:<span class="required">*</span></label>
                   <div class="col-md-9 col-sm-9 col-xs-12">
								<select class="form-control select2" <?php echo $hr_read; ?> data-placeholder="Communication Skill" name="cfbk_communication_skill" id="cfbk_communication_skill" required>

                        <?php
                           $cfbk_communication_skill = $this->config->item("app_settings_16");
                           if (isset($cfbk_communication_skill) && !empty($cfbk_communication_skill) && count($cfbk_communication_skill) > 0) {
                               $user_group = set_value('cfbk_communication_skill');
                               if (!isset($user_group) || empty($user_group)) {
                                   $user_group = ($is_update ? $update_data['cfbk_communication_skill'] : NULL);
                               }
                               echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Communication Skill</option>";
                               foreach ($cfbk_communication_skill as $key => $value) {
                                   echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                               }
                           }
                       ?>
                       </select>
                       <?php echo form_error('cfbk_communication_skill'); ?>
                   </div>
               </div>


 						</div>
 						<div class="col-md-6 col-sm-6 col-xs-12">
 							

               <div class="form-group">
                	<label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_team_lead_ability"> Team lead ability:<span class="required">*</span></label>
                	<div class="col-md-9 col-sm-9 col-xs-12">
                    	<select class="form-control select2" <?php echo $hr_read; ?> data-placeholder="Team lead ability" name="cfbk_team_lead_ability" id="cfbk_team_lead_ability" required>
                        <?php

                            $field_value = NULL;
                            $temp_value = set_value('cfbk_team_lead_ability');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['cfbk_team_lead_ability'] : NULL);
                            }

                            $team_lead = $this->config->item("app_settings_16");
                            if (isset($team_lead) && !empty($team_lead) && count($team_lead) > 0) {
                                $user_group = set_value('cfbk_team_lead_ability');
                                if (!isset($user_group) || empty($user_group)) {
                                    $user_group = ($is_update ? $update_data['cfbk_team_lead_ability'] : NULL);
                                }
                                echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Team lead ability</option>";
                                foreach ($team_lead as $key => $value) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                }
                            }
                        ?>
                     </select>
                    <?php echo form_error('cfbk_team_lead_ability'); ?>
                  </div>
               </div>

 						</div>	
 					</div>

 		<div class="col-md-12 col-sm-12 col-xs-12" >
                <div class="form-group">
                    <?php
                        $field_value = NULL;
                        $temp_value = set_value('cfbk_hr_comment');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['cfbk_hr_comment'] : NULL);
                        }
                    ?>
                <label class="control-label" for="cfbk_hr_comment">Feedback Comment:<span class="required">*</span></label>
                    <div class="">
                        <textarea style="width: 100%;" id="cfbk_hr_comment" name="cfbk_hr_comment"  type="text" class="form-control tinymce_basic_can_hr custom_feed_textarea" placeholder="Comment" required><?php echo $field_value; ?></textarea>
                        <?php echo form_error('cfbk_hr_comment'); ?>
                    </div>
                </div>
      </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="col-md-6 col-sm-6 col-xs-12" >
        <div class="form-group">
              <label class="control-label col-md-3 col-sm-3 col-xs-12" for="cfbk_is_hr"> HR Round:<span class="required">*</span></label>
                <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                  <label class="radio-inline new_drop" style="padding-top: 0px;">
                      <input type="radio" name="cfbk_is_hr" <?php echo $hr_read; ?> value="3" id="cfbk_is_hr"  class="styled1" value="3" <?=($update_data['cfbk_is_hr'] == 3 ? 'checked="checked"' : '') ?>  required> <span class="convText hr_radio<?php echo $hr_radio_cls; ?>">Cleared </span>
                  </label>
     
                  <label class="radio-inline new_drop" style="padding-top: 0px;">
                      <input type="radio" value="2" <?php echo $hr_read; ?> name="cfbk_is_hr" id="cfbk_is_hr" class="styled1" value="2" <?=($update_data['cfbk_is_hr'] == 2 ? 'checked="checked"' : '') ?>  required><span class="convText hr_radio<?php echo $hr_radio_cls; ?>"> Not Cleared </span>
                  </label>
     
                    <label class="radio-inline new_drop" style="padding-top: 0px;">
                      <input type="radio" value="5" <?php echo $hr_read; ?> name="cfbk_is_hr" id="cfbk_is_hr" class="styled1" value="5" <?=($update_data['cfbk_is_hr'] == 5 ? 'checked="checked"' : '') ?> required ><span class="convText hr_radio<?php echo $hr_radio_cls; ?>"> On Hold </span>
                    </label>
                  <?php echo form_error('cfbk_is_hr'); ?>
            </div>
        </div>    
    </div>


<!--Offer Letter Modal-->
<div class="modal fade"  role="dialog" id="offer_letter_popup" style="overflow: auto;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title">Give Offer Letter</h4></center>
            </div>
            <hr>
            <div class="modal-body">
                <div class="result" id="table_result">

                </div>
                <form id="form_popup_offerletter_temp" method="post" class="form-horizontal steps-validation111">
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="to_date_letter">Date To: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="to_date_letter" placeholder="Letter Date" class="form-control to_date_letter">
                            <?php echo form_error('to_date_letter'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                    <input type="hidden" id="offer_letter_cand_id" name="offer_letter_cand_id" value="<?php echo $output_data['update_data']['cand_id']; ?>" id="store_result_id">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offer_letter_date">Offer Letter Date: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="offer_letter_date" placeholder="Offer Letter Date" id="offer_letter_date" value="" class="form-control">
                            <?php echo form_error('offer_letter_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary">Offer Salary : <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="offered_salary" id="offered_salary" class="styled1" value="1"> <span class="convText">Per Month</span>
                            </label>
            
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="offered_salary" id="offered_salary" class="styled1" value="0"><span class="convText">Per Annum </span>
                            </label>
                            <input type="hidden" class="err_conta_salary" id="err_conta_salary">
                            <?php echo form_error('offered_salary'); ?>
                       </div>    
                    </div>
                    <div class="form-group salary_require" id="salary_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_month">Per Month Salary : <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary_month" placeholder="Offer salary Per Month" id="offered_salary_month" data-display="amount-display-monthly" value="" class="form-control" >
                            <small class="help-block" id="amount-display-monthly" style="color: #4e4a4d; display: block; margin-top: 5px; width:190%"></small>
                            <?php echo form_error('offered_salary_month'); ?>
                        </div>
                    </div>
                    <div class="form-group salary_require" id="salary_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_annum">Per Annum Salary : <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary_annum" placeholder="Offer salary Per Annum" id="offered_salary_annum" data-display="amount-display-annum" value="" class="form-control" >
                            <small class="help-block" id="amount-display-annum" style="color: #4e4a4d; display: block; margin-top: 5px; width:190%"></small>
                            <?php echo form_error('offered_salary_annum'); ?>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary">Offer Salary PM: *</label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary" placeholder="Offered salary PM" id="offered_salary" value="" class="form-control" onkeypress="return isNumberCheck(event)">
                            <?php echo form_error('offered_salary'); ?>
                        </div>
                    </div> -->
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_class">Offer Salary Class: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 salary_class_div">
                            <select class="select" data-placeholder="Select offered salary class" name="offered_salary_class" id="offered_salary_class" required="required" data-placeholder="Select Salary Classes">
                                <?php
                                if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
                                   $user_group = set_value('offered_salary_class');
                                   if (!isset($user_group) || empty($user_group)) {
                                      $user_group = ($is_update ? $update_data['offered_salary_class'] : NULL);
                                   }
                                   if (!(isset($user_group) && !empty($user_group))) {
                                      echo "<option value='' selected='selected' disabled='disabled'>Select salary classes</option>";
                                   } else {
                                      echo "<option value='' disabled='disabled'>Select salary classes</option>";
                                   }
                                    foreach ($get_classes_list as $key => $value) {
                                      echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['scls_id'])) ? "selected='selected'" : "") . "value='" . $value['scls_id'] . "'>" . $value['scls_title'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_salary'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12 text-nowrap" for="offer_letter_template">Offer Letter Template: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 off-temp-div">
                            <select class="form-control select2" data-placeholder="Offer Letter Templates" name="offer_letter_template" id="offer_letter_template" required>
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('offer_letter_template');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['offer_letter_template'] : NULL);
                                    }
                                    if (isset($offer_letter_templates_list) && !empty($offer_letter_templates_list) && count($offer_letter_templates_list) > 0) {
                                        $user_group = set_value('offer_letter_template');
                                        if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($is_update ? $update_data['offer_letter_template'] : NULL);
                                        }
                                        echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Offer Letter Template</option>";
                                        foreach ($offer_letter_templates_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['id'])) ? "selected='selected'" : "") . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                        }
                                    }
                                ?>
                            </select>
                            <?php echo form_error('offer_letter_template'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12 text-nowrap" for="can_joining_date">Preferred Joining Date: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="can_joining_date" placeholder="Preferred Joining Date" id="can_joining_date" value="" class="form-control">
                            <?php echo form_error('can_joining_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_dept_id">Department: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 offered_dept_div">
                            <select class="select" data-placeholder="Select Department" name="offered_dept_id" id="offered_dept_id" required="required" data-placeholder="Select Department">
                                <?php
                                $get_department_list = get_department_list();
                                if (!isset($user_group) || empty($user_group)) {
                                  $user_group = ($is_update ? $update_data['offered_dept_id'] : NULL);
                                }
                                if (!(isset($user_group) && !empty($user_group))) {
                                  echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
                                } else {
                                  echo "<option value='' disabled='disabled'>Select Department</option>";
                                }
                                if (isset($get_department_list) && !empty($get_department_list) && count($get_department_list) > 0) {
                                    echo "<option value='' disabled='disabled'>Select Department</option>";
                                    foreach ($get_department_list as $key => $value) {
                                      echo "<option value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_dept_id'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_designation">Designation: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 offered_designation_div">
                            <select class="select" data-placeholder="Select Designation" name="offered_designation" id="offered_designation" required="required" data-placeholder="Select Designation">
                                <?php
                                $get_designation_list = get_designation_list();
                                if (!isset($user_group) || empty($user_group)) {
                                  $user_group = ($is_update ? $update_data['offered_designation'] : NULL);
                                }
                                if (!(isset($user_group) && !empty($user_group))) {
                                  echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
                                } else {
                                  echo "<option value='' disabled='disabled'>Select Designation</option>";
                                }
                                if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
                                    echo "<option value='' disabled='disabled'>Select Designation</option>";
                                    foreach ($get_designation_list as $key => $value) {
                                      echo "<option value='" . $value['desg_id'] . "'>" . $value['desg_name'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_designation'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_needed"> Document / Cheque Needed: <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="document_needed" id="document_needed" class="styled1" value="1"> <span class="convText">Yes </span>
                            </label>
            
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="document_needed" id="document_needed" class="styled1" value="0"><span class="convText"> No </span>
                            </label>
                            <input type="hidden" class="err_conta" id="err_conta">
                            <?php echo form_error('document_needed'); ?>
                       </div>    
                    </div>
                    <div class="form-group document_require" id="document_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_submitted_date">Document / Cheque Submitted Date: <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="document_submitted_date" placeholder="Document / Cheque Submitted Date" id="document_submitted_date" value="" class="form-control" >
                            <?php echo form_error('document_submitted_date'); ?>
                        </div>
                    </div>
                    <div class="form-group document_require" id="document_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="type_of_document">Document / Cheque Detail: <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="type_of_document" placeholder="Document / Cheque Detail" id="type_of_document" value="" class="form-control" >
                            <?php echo form_error('type_of_document'); ?>
                        </div>
                    </div> 
                    <div class="form-group document_require" id="document_require" style="display: none; margin-bottom: 5px;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_return_after"> Document / Cheque Return After: <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="document_return_after" id="document_return_after" class="styled1" value="0"> <span class="convText">On Probation Completion </span>
                            </label>
            
                            <label class="radio-inline new_drop" style="padding-top: 0px;">
                                <input type="radio" name="document_return_after" id="document_return_after" class="styled1" value="1"><span class="convText"> Any Date </span>
                            </label>
                            <input type="hidden" class="err_conta_date" id="err_conta_date">
                            <?php echo form_error('document_return_after'); ?>
                       </div>    
                    </div>
                    <div class="form-group return_date_div" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="doc_return_date" placeholder="Document / Cheque Return Date" id="doc_return_date" value="" class="form-control">
                            <?php echo form_error('doc_return_date'); ?>
                        </div>
                    </div> 
                    
                    <!-- Vartual commitment div -->
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="vmonth">Vartual commitment given to company: <span class="required">*</span></label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="col-md-4 col-sm-4 col-xs-12">
                                <select class="select2" name="vyear" id="vyear" required="required" data-placeholder="Year">
                                    <option value='' disabled='disabled' selected="selected">Year</option>
                                        <?php for ($i=0; $i<=11; $i++) {
                                            ?>
                                            <option value="<?php echo $i; ?>"> <?php echo $i; ?> </option>
                                        <?php } ?>
                                </select>
                                <?php echo form_error('vyear'); ?>
                                <div class="vyearerrordiv"> </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-xs-12">
                                <select class="select2" data-placeholder="Month" name="vmonth" id="vmonth" required="required">
                                <option value='' disabled='disabled' selected="selected">Month</option>
                                    <?php for ($i=0; $i<=11; $i++) {
                                        ?>
                                        <option value="<?php echo $i; ?>"> <?php echo $i; ?> </option>
                                    <?php } ?>
                                </select>
                                <?php echo form_error('vmonth'); ?>
                                <div class="vmontherrordiv"> </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Div vertual commitment -->
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn offer_modal_close" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary Save give_offer_letter_btn" name="give_offer_letter_btn"><i style="display:none;" class="icon-spinner4 spinner position-left" id="offer_spinner_loader"></i>Give Offer Letter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End offer letter modal code  -->


<div class="col-md-6 col-sm-6 col-xs-12" id="add_nims_offerletter_group">
<?php  if($update_data["cfbk_is_hr"] == 3 && empty($update_data["offer_letter_date"]) && empty($update_data["document_needed"]) ) {
    $offer = "All round clear for <b>" .$cand_fir_name." ".$cand_las_name. ",</b> click on <a data-can-id='".$get_result_id."' data-toggle='modal' data-target='#offer_letter_popup' data-backdrop='static' title='Add' data-popup='tooltip' class='btn btn-primary btn-sm offer_give_frm_btn'>Give Offer Letter</a>";
    echo $offer;
}
        if ($update_data["cfbk_is_hr"] == 3 && isset($update_data["offer_letter_date"]) && isset($update_data["document_needed"]) ) {
      		$is_exists_as_emp = cand_as_emp_exists($get_result_id);
            $add_link = base_url() . "user/post/";
            $cfbk_is_hr_str = '<span class="text-success-600" data-original-title="Written" data-popup="tooltip"><i class="icon-checkmark4" aria-hidden="true"></i></span>';
              $temp_add_link = $add_link . $get_result_id . '/add';

              if (!$is_exists_as_emp) {
                 $add_str = "All round clear for <b>" .$cand_fir_name." ".$cand_las_name. ",</b> click on <a title='Add' data-popup='tooltip' class='btn btn-primary btn-sm' href='" . $temp_add_link . "'>Add to NIMS</a> to add into NIMS";
              } else {
                $add_str = "All round clear for <b>" .$cand_fir_name." ".$cand_mid_name." ".$cand_las_name. ", Added into NIMS</b>";
              }  
              ?>
                 <?php echo $add_str; ?>
     <?php   } ?>
      </div>
</div>
      <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>


		<?php /* ?>	<div class="static-footer-btn sticky">
            <div class="">
                <button type="button" class="btn btn-success save_btn_hr_step" name="hr_detail_btn">Save</button>
                <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
            </div>
        </div><?php */ ?>
        </fieldset>
    </form>
</div>
</span>
</div>
</div>


<div class="panel-heading">
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>


<script type="text/javascript">
    var is_edit_mode_enable = false;
    var edit_current_index
    var lastChar_cur_index;
$(document).ready(function(){
// Do this before you initialize any of your modals
$.fn.modal.Constructor.prototype.enforceFocus = function() {};
//Script for edit record
/*Start code for edit button*/
$("#edit_every_step").on("click",function(){
        is_edit_mode_enable = true;
        $("#edit_every_step").hide();
        $(".edit_step_record").show();
        $("#add_nims_offerletter_group").hide();
        var edit_current_index = $(".body.current").attr('id');
        var lastChar_cur_index = edit_current_index[edit_current_index.length -1];

        /*for Step 0 tab Basic Information*/
        if(lastChar_cur_index == 0){
            $("#cand_first_name").removeAttr("disabled");
            $("#cand_middle_name").removeAttr("disabled");
            $("#cand_last_name").removeAttr("disabled");
            $("#cand_marital_status").removeAttr("disabled");
            $("input[type=radio][name=cand_gender]").prop("disabled", false);
            $("#cand_address").removeAttr("disabled");
            $("#cand_per_address").removeAttr("disabled");
            $("#cand_email").removeAttr("disabled");
            $("#cand_contact_no_1").removeAttr("disabled");
            $("#cand_contact_no_2").removeAttr("disabled");
            $("#cand_dob").removeAttr("disabled");
            $("#cand_applied_for").prop("disabled", false);
            $("#cand_level").prop("disabled", false);
            $("#cand_notice_period").prop("disabled", false);
            $("#cand_exp_year").prop("disabled", false);
            $("#cand_exp_month").prop("disabled", false);
            $("#cand_expectation").removeAttr("disabled");
            $("#cand_ctc").removeAttr("disabled");
            $("#cand_interview_date").removeAttr("disabled");
            $("#cand_interview_time").removeAttr("disabled");
            $("#cand_comment").removeAttr("disabled");   
        }
        /*for Step 1 tab Written*/
        if(lastChar_cur_index == 1){
            var can_taken_by_user = "<?php echo $update_data['cand_taken_by']; ?>";
            $("input[type=radio][name=cfbk_is_written]").prop("disabled", false);
            $('input[type=radio][name=cfbk_is_written]').css( 'cursor', 'pointer' );
            $('.wri_radio').css( 'cursor', 'pointer' );
            $("#static-full-name-user").css("display", "none");
            $("#cand_taken_by").val("").trigger('change');
            $("#cand_taken_by").val(can_taken_by_user).trigger('change');
            $("#interview_taken_div").css("display", "block");
            $("#cand_taken_by").prop("disabled", false);
        }
        /*for Step 2 tab Technical*/
        if(lastChar_cur_index == 2){
            $("input[type=radio][name=cfbk_is_technical]").prop("disabled", false);
            $("#cfbk_basic_skill").prop("disabled", false);
            $("#cfbk_technical_skill").prop("disabled", false);
            $("#cfbk_knowledge_deepness").prop("disabled", false);
            $("#cfbk_overall_skill").prop("disabled", false);
            $("#cfbk_representation_skill").prop("disabled", false);
            $('input[type=radio][name=cfbk_is_technical]').css( 'cursor', 'pointer' );
            $('.tech_radio').css( 'cursor', 'pointer' );
            tinyMCE.get('cfbk_comment').setMode('code');
            //tinyMCE.get('cfbk_comment').getBody().setAttribute('contenteditable', true);
        }
        /*for Step 3 tab Practical*/
        if(lastChar_cur_index == 3){
            var prac_taken_by_user = "<?php echo $update_data['practical_taken_by']; ?>";
            $('#cfbk_need_practical').removeAttr("disabled");
            $("#static-prac-taken-user").css("display", "none");
            $("#practical_taken_by").val("").trigger('change');
            $("#practical_taken_by").val(prac_taken_by_user).trigger('change');
            $("#practical_taken_by").removeAttr("disabled");
            $("#practical_taken_div").css("display", "block");
            $("#cfbk_is_practical_time").removeAttr("disabled");
            $("#cfbk_is_practical_task").removeAttr("disabled");
            $("#cfbk_practical_complete_status").prop("disabled", false);
            $("#cfbk_practical_coding_std").prop("disabled", false);
            $("#cfbk_practical_time_taken").prop("disabled", false);
            $("input[type=radio][name=cfbk_is_practical]").prop("disabled", false);
           // $("input[type=radio][name=cfbk_is_practical]").prop('checked', false);

            $('input[type=radio][name=cfbk_is_practical]').css( 'cursor', 'pointer' );
            $('.prac_radio').css( 'cursor', 'pointer' );
            tinyMCE.get('cfbk_practical_comment').setMode('code');
            //tinyMCE.get('cfbk_practical_comment').getBody().setAttribute('contenteditable', true);
        }
        /*for Step 4 tab HR*/
        if(lastChar_cur_index == 4){
            $('#cfbk_attitude').removeAttr("disabled");
            $("#cfbk_communication_skill").removeAttr("disabled");
            $("#cfbk_team_lead_ability").removeAttr("disabled");
            $("input[type=radio][name=cfbk_is_hr]").prop("disabled", false);
            $('input[type=radio][name=cfbk_is_hr]').css( 'cursor', 'pointer' );
            $('.hr_radio').css( 'cursor', 'pointer' );
            tinyMCE.get('cfbk_hr_comment').setMode('code');
            //tinyMCE.get('cfbk_hr_comment').getBody().setAttribute('contenteditable', true);
        }
});
/*End code*/

/*Start code cancel button*/
$(".edit_cancel_btn").on("click",function(){
    $(".edit_step_record").hide();
    $("#edit_every_step").show();
    $("#add_nims_offerletter_group").show();
    var edit_current_index = $(".body.current").attr('id');
    var lastChar_cur_index = edit_current_index[edit_current_index.length -1];
    is_edit_mode_enable = false;

    /*for Step 1 tab Written*/
    if(lastChar_cur_index == 1){
        $("input[type=radio][name=cfbk_is_written]").attr("disabled",true);
        $('input[type=radio][name=cfbk_is_written]').css( 'cursor', 'not-allowed' );
        $('.wri_radio').css( 'cursor', 'not-allowed' );
        $("#static-full-name-user").css("display", "block");
        $("#interview_taken_div").css("display", "none");
        $("#cand_taken_by").prop("disabled", true);
    }
    /*for Step 2 tab Technical*/
    if(lastChar_cur_index == 2){
        $("input[type=radio][name=cfbk_is_technical]").attr("disabled",true);
        $("#cfbk_basic_skill").prop("disabled", true);
        $("#cfbk_technical_skill").prop("disabled", true);
        $("#cfbk_knowledge_deepness").prop("disabled", true);
        $("#cfbk_overall_skill").prop("disabled", true);
        $("#cfbk_representation_skill").prop("disabled", true);
        $('input[type=radio][name=cfbk_is_technical]').css( 'cursor', 'not-allowed' );
        $('.tech_radio').css( 'cursor', 'not-allowed' );
        tinyMCE.get('cfbk_comment').setMode('readonly');
        //tinyMCE.get('cfbk_comment').getBody().setAttribute('contenteditable', false);
    }
    /*for Step 3 tab Practical*/
    if(lastChar_cur_index == 3){
        $('#cfbk_need_practical').attr('disabled', true);
        $("#static-prac-taken-user").css("display", "block");
        $("#practical_taken_div").css("display", "none");
        $("#practical_taken_by").attr("disabled", "disabled");
        $("#cfbk_is_practical_time").attr("disabled", "disabled");
        $("#cfbk_is_practical_task").attr("disabled", "disabled");
        $("#cfbk_practical_complete_status").prop("disabled", true);
        $("#cfbk_practical_coding_std").prop("disabled", true);
        $("#cfbk_practical_time_taken").prop("disabled", true);
        $("input[type=radio][name=cfbk_is_practical]").attr("disabled",true);
        $('input[type=radio][name=cfbk_is_practical]').css( 'cursor', 'not-allowed' );
        $('.prac_radio').css( 'cursor', 'not-allowed' );
        tinyMCE.get('cfbk_practical_comment').setMode('readonly');
    }
    /*for Step 3 tab Hr*/
    if(lastChar_cur_index == 4){
        $('#cfbk_attitude').attr('disabled', true);
        $("#cfbk_communication_skill").attr("disabled", "disabled");
        $("#cfbk_team_lead_ability").attr("disabled", "disabled");
        $('#cfbk_is_hr').attr('disabled', true);
        $('input[type=radio][name=cfbk_is_hr]').css( 'cursor', 'not-allowed' );
        $('.hr_radio').css( 'cursor', 'not-allowed' );
        tinyMCE.get('cfbk_hr_comment').setMode('readonly');
    }

});
/*End code*/

 /*Start code for Save button*/
    $(".edit_save_btn").on("click",function(){
        is_edit_mode_enable = "pass";
        var edit_current_index = $(".body.current").attr('id');
        var lastChar_cur_index = edit_current_index[edit_current_index.length -1];

            /*For written code*/
            if(lastChar_cur_index == 1){
                swal({
                    title: "Are you sure you want to save?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                    function(){
                        var writ_resp = writtenRoundSave(write_checking = "edit");
                        if (typeof writ_resp != "undefined" && writ_resp != null && writ_resp == 1) {
                    
                        swal({
                            title: "Record saved successfully!",
                            confirmButtonColor: "#66BB6A",
                            type: "success"
                            });
                        $( ".edit_cancel_btn" ).trigger( "click" );
                        setTimeout(location.reload.bind(location), 1500);     
                        } else {
                            swal({
                                title: "Cancelled",
                                confirmButtonColor: "#F44336",
                                type: "error"
                            });
                        }
                });
            }
            /*For technical code*/
            if(lastChar_cur_index == 2){
                swal({
                    title: "Are you sure you want to save?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                    function(){
                        var tech_resp = technicalRoundSave(tech_checking = "edit");
                        if (typeof tech_resp != "undefined" && tech_resp != null && tech_resp == 1) {
                        swal({
                            title: "Record saved successfully!",
                            confirmButtonColor: "#66BB6A",
                            type: "success"
                            });
                        $( ".edit_cancel_btn" ).trigger( "click" );
                        setTimeout(location.reload.bind(location), 1500);     
                        } else {
                            swal({
                                title: "Cancelled",
                                confirmButtonColor: "#F44336",
                                type: "error"
                            });
                        }
                });
            }
            /*For practical code*/
            if(lastChar_cur_index == 3){
                swal({
                    title: "Are you sure you want to save?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                    function(){
                        var prac_resp = practicalRoundSave(prac_checking = "edit");
                        if (typeof prac_resp != "undefined" && prac_resp != null && prac_resp == 1) {
                        swal({
                            title: "Record saved successfully!",
                            confirmButtonColor: "#66BB6A",
                            type: "success"
                            });
                        $( ".edit_cancel_btn" ).trigger( "click" );
                        setTimeout(location.reload.bind(location), 1500);     
                        } else {
                            swal({
                                title: "Cancelled",
                                confirmButtonColor: "#F44336",
                                type: "error"
                            });
                        }
                });
            }
            /*For Hr code*/
            if(lastChar_cur_index == 4){
                swal({
                    title: "Are you sure you want to save?",
                    type: "success",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                    function(){
                        var hr_resp = hrRoundSave(hr_checking = "edit");
                        if (typeof hr_resp != "undefined" && hr_resp != null && hr_resp == 1) {
                        swal({
                            title: "Record saved successfully!",
                            confirmButtonColor: "#66BB6A",
                            type: "success"
                            });
                        $( ".edit_cancel_btn" ).trigger( "click" );
                        setTimeout(location.reload.bind(location), 1500);     
                        } else {
                            swal({
                                title: "Cancelled",
                                confirmButtonColor: "#F44336",
                                type: "error"
                            });
                        }
                });
            }
    });
/*End code*/

var page_load_dis = parseInt("<?php echo $display_current_tab; ?>");
var latest_index = parseInt("<?php echo $display_current_tab; ?>");

if(latest_index == 0){
$("#edit_every_step").hide();
}

	$(".steps-validation").steps({
	  headerTag: "h6",
	  bodyTag: "fieldset",
	  transitionEffect: "fade",
	  //titleTemplate: '#title#',
	  titleTemplate: '<span class="number">#index#</span> #title#',
	  autoFocus: true,
	  submitButtonClass:'btn btn-primary',
	  //enableAllSteps: is_update,
	  startIndex: parseInt("<?php echo $display_current_tab; ?>"),
      //startIndex: page_load_page,
	  labels: {  
        next: "Save & Next",
    },

	  onStepChanging: function (event, currentIndex, newIndex) {
	  	var res_written = parseInt("<?php echo $restrict_written; ?>");
	  	var res_technical = parseInt("<?php echo $restrict_technical; ?>");
	  	var res_practical = parseInt("<?php echo $restrict_practical; ?>");
	  	var res_hr = parseInt("<?php echo $restrict_hr; ?>");

          if(is_edit_mode_enable == true){
            //var err_msg = "System is not allowing to go next round before completing edit mode of current round";
            var err_msg = "Form is in Edit mode, please Click on Save or Cancel button at top to move forward";
            show_stack('error',err_msg);
            return false;
          }

          /*if(is_edit_mode_enable == "pass"){
            return true;
          }*/
          if(newIndex == 0){
            $("#edit_every_step").hide();
          }else{
            $("#edit_every_step").show();
          }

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

	     // console.log(form)

	      // Disable validation on fields that are disabled or hidden.
	      form.validate().settings.ignore = ":disabled,:hidden";

	      // Start validation; Prevent going forward if false
	      $(".error_can_step").empty();
	      $(".success_can_step").empty();
	      //$("#cfbk_comment_error_display").hide();
	      //$("#cfbk_practical_comment_error_display").hide();

            //For Basic information
            if(currentIndex == 0){
                currentIndex_valid = basicInfoRoundSave();
            }

	      	//For Writting
	      	if(currentIndex == 1){
                   
              if(newIndex <= latest_index){//for latest index check for non ajax call
                currentIndex_valid = true;
              }else{  
                currentIndex_valid = writtenRoundSave(write_checking = "save");
              } 
            }  

            //For Technical wizard
           if(currentIndex == 2){
                if(newIndex <= latest_index){//for latest index check for non ajax call
                    currentIndex_valid = true;
                }else{
                    currentIndex_valid = technicalRoundSave(tech_checking = "save");
                } 
            } 

            //For Practical Round
            if(currentIndex == 3){
    
                if(newIndex <= latest_index){//for latest index check for non ajax call
                    currentIndex_valid = true;
                }else{
                    currentIndex_valid = practicalRoundSave(prac_checking = "save");
                }

            }    
			return currentIndex_valid;
	  },

	  onStepChanged: function (event, currentIndex, priorIndex) {
	  },

	  onFinishing: function (event, currentIndex) {

            var hr_round_status = parseInt("<?php echo $hr_sta; ?>");

            var form = $(this);
            form.validate().settings.ignore = ":disabled,:hidden";
            $(".error_can_step").empty();

            var hr_round_status = parseInt("<?php echo $hr_sta; ?>");

            if(currentIndex == 4 && hr_round_status == 1 ){
                hrRoundSave(hr_checking = "save");
            }

            if(currentIndex == 4 && hr_round_status != 1 ){
                var err_msg = "Form is already submitted, please move on edit mode to edit record";
                show_stack('error',err_msg);
                return false;
            } 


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
	       //For HR wizard
	        /*var form = $(this);
			form.validate().settings.ignore = ":disabled,:hidden";
			$(".error_can_step").empty();

            var hr_round_status = parseInt("<?php //echo $hr_sta; ?>");
            console.log(hr_round_status)

            if(currentIndex == 4 && hr_round_status != 1 ){
                hrRoundSave(hr_checking = "save");
            }

            if(currentIndex == 4 && hr_round_status == 1 ){
                currentIndex_valid = true;
            }*/
            
	  }
	}); 

    jQuery.validator.addMethod('checkEditorTechContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var cfbk_comment =$('#cfbk_comment').val();
        return (cfbk_comment.length > 0 );
    }, 'Please enter feedback comment');

    jQuery.validator.addMethod('checkEditorHrContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var cfbk_hr_comment = $('#cfbk_hr_comment').val();
        return (cfbk_hr_comment.length > 0 );
    }, 'Please enter feedback comment');

    jQuery.validator.addMethod('checkEditorPraContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var cfbk_prac_comment = $('#cfbk_practical_comment').val();
        return (cfbk_prac_comment.length > 0 );
    }, 'Please enter feedback comment');
    
    
	var validator = $(".steps-validation").validate({
        ignore: 'input[type=hidden].hidden, .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        errorPlacement: function(error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
                if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo( element.parent().parent().parent().parent() );
                }
                 else {
                    error.appendTo( element.parent().parent().parent().parent().parent() );
                }
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo( element.parent() );
            }
            else if (element.parents('div').hasClass('input-group')) {
                error.appendTo( element.parent().parent() );
            }
            else if (element.parent().hasClass('ckeditor')) {
                error.appendTo( element.parent() );
            }
           /* else if (element.is("mce-tinymce")) {
					label.insertAfter(element.next());
			}*/
            else {
                error.insertAfter(element);
            }
        },
        rules: {
        	cfbk_is_technical:{
        		required: true,	
        	},
            cfbk_basic_skill:{
                required: true,
            },
            cfbk_technical_skill:{
                required:true,
            },
            cfbk_knowledge_deepness:{
                required:true,
            },
            cfbk_overall_skill:{
                required:true,
            },
            cfbk_representation_skill:{
                required:true,
            },
            cfbk_comment:{
                required:false,
                checkEditorTechContent:true
            },
            practical_taken_by:{
                required:function(element){
                    if($("#cfbk_need_practical").prop("checked") == true){
                        return true;
                    }
                    else{
                        return false;
                    }
                },
            },
            cfbk_is_practical_time:{
                required:function(element){
                    if($("#cfbk_need_practical").prop("checked") == true){
                        return true;
                    }
                    else{
                        return false;
                    }
                },
            },
            cfbk_practical_comment:{
                required:false,
                checkEditorPraContent: {
                    depends: function(element) {
                        if($("#cfbk_need_practical").prop("checked") != true){
                            return true;
                        }
                        else{
                            return false;
                        }
                    }
                },

            },
            cfbk_is_hr:{
                required: true, 
            },
            cfbk_attitude:{
                required:true,
            },
            cfbk_communication_skill:{
                required:true,
            },
            cfbk_team_lead_ability:{
                required:true,
            },
            cfbk_hr_comment:{
                required:false,
                checkEditorHrContent:true
            },
            cfbk_is_written:{
                required:true,
            },
            cand_taken_by:{
                required:true,
            },
            cand_first_name:{
                required:true,
            },
            cand_first_name:{
                required:true,
            },
            cand_marital_status:{
                required:true,
            },
            cand_email:{
                required:true,
            },
            cand_contact_no_1:{
                required:true,
                minlength:8,
                maxlength:13
            },
            cand_dob:{
                required:true,
            },
            cand_address:{
                required:true,
            },
            cand_per_address:{
                required:true,
            },
            cand_applied_for:{
                required:true,
            },
            cand_level:{
                required:true,
            },
            cand_expectation:{
                required:true,
            },
            cand_exp_year:{
                required:true,
            },
            cand_interview_date:{
                required:true,
            },
            cand_interview_time:{
                required:true,
            },
            cand_gender:{
                required:true,
            },
        },
        messages: {
        	cfbk_is_technical:{
        		required: "Please select technical round",
        	},
            cfbk_basic_skill: {
                required: "Please select basic skill",
            },
            cfbk_technical_skill: {
                required: "Please select technical skill",
            },
            cfbk_knowledge_deepness: {
                required: "Please select knowledge deepness",
            },
            cfbk_overall_skill: {
                required: "Please select overall skill",
            },
            cfbk_representation_skill: {
                required: "Please select representation skill",
            },
            /*cfbk_comment: {
                required: "Please enter comment",
            },*/
            practical_taken_by: {
                required: "Please enter practical assign to",
            },
            cfbk_is_practical_time: {
                required: "Please enter practical time",
            },
            cfbk_is_hr:{
                required: "Please select hr round",
            },
            cfbk_attitude: {
                required: "Please select attitude",
            },
            cfbk_communication_skill: {
                required: "Please select communication skill",
            },
            cfbk_team_lead_ability: {
                required: "Please select team lead ability",
            },
            cfbk_hr_comment: {
                required: "Please enter comment",
            },
            cfbk_is_written: {
                required: "Please select written status",
            },
            cand_taken_by: {
                required: "Please select assign to",
            },
            cand_first_name: {
                required: "Please enter first name",
            },
            cand_last_name: {
                required: "Please enter last name",
            },
            cand_marital_status: {
                required: "Please enter marital status",
            },
            cand_address: {
                required: "Please enter present address",
            },
            cand_email: {
                required: "Please enter email",
            },
            cand_contact_no_1: {
                required: "Please enter contact no",
            },
            cand_dob: {
                required: "Please enter date of birth",
            },
            cand_per_address: {
                required: "Please enter permanent address",
            },
            cand_applied_for: {
                required: "Please select apply for",
            },
            cand_level: {
                required: "Please select profession",
            },
            cand_expectation: {
                required: "Please enter expectation CTC",
            },
            cand_exp_year: {
                required: "Please select experience year",
            },
            cand_interview_date: {
                required: "Please enter interview date",
            },
            cand_interview_time: {
                required: "Please enter interview time",
            },
            cand_gender: {
                required: "Please select gender",
            },
        },
    });


	$(".styled1").uniform({
        radioClass: 'choice'
    });
   $('.select2').select2({allowClear:true});
});
</script>

<script type="text/javascript">
    var latest_index;
     /*Basic information*/
        function basicInfoRoundSave(){
            var pass_data;
            var currentIndex_valid = $(".steps-validation").valid();
            if(currentIndex_valid){
                var file_val = $("#cand_resume").val();
                var show_result_id = $("#store_result_id").val();
                currentIndex_valid = false;
                var post_link = "<?php echo $cnt["url"]; ?>" + "/general_wiz_step_details";
                var form = $('#basic_detail_part_1_form')[0];
                pass_data = new FormData(form);
                pass_data.append('show_result_id', show_result_id);

                $.ajax({
                    url: post_link,
                    type: 'POST',
                    data : pass_data,
                    //data : $('form').serialize() + "&show_result_id="+show_result_id,
                    async:false,
                    contentType:false,
                    cache:false,
                    processData:false,
                    beforeSend: function(){
                        if(file_val){
                            waitingDialog.show('Please Wait...');
                        }
                    },
                    success: function(response) {
                        if(response !== 'undefined' && response == true){
                            currentIndex_valid = true;
                            if(file_val){
                                show_stack('success','Record saved successfully');
                                setTimeout(location.reload.bind(location), 1000);
                            }
                        }else{
                            var err_msg = "Error";
                            show_stack('error',err_msg);
                            currentIndex_valid = false;
                        }
                        //latest_index++;
                    },
                    error: function(xhr){
                        currentIndex_valid = false;
                    },
                    complete: function(){
                        waitingDialog.hide();
                    }
                });
            }
            return currentIndex_valid;
        } //function End 

    /*written round*/        
    function  writtenRoundSave(write_checking){
        if(write_checking !== 'undefined' && write_checking == "edit"){
            var currentIndex_valid = true;
            $('#basic_detail_part_1_form-p-1 select,#basic_detail_part_1_form-p-1 select radio').each(function() {
                $('.steps-validation').validate().element(this);
                if(!$(this).valid()){
                    currentIndex_valid = $(this).valid();
                }
            });
        }else{
            var currentIndex_valid = $(".steps-validation").valid();
        }    
        
        if(currentIndex_valid){
            var show_result_id = $("#store_result_id").val();
            var cand_taken_by = $('select[name="cand_taken_by"]').val();
            var cfbk_is_written = $('input[name="cfbk_is_written"]:checked').val();

            currentIndex_valid = false;
            var post_link = "<?php echo $cnt["url"]; ?>" + "/written_tech_step_details";

            $.ajax({
            url: post_link,
            type: 'POST',
           data:{
                write_checking: write_checking,
                show_result_id: show_result_id,
                cand_taken_by: cand_taken_by,
                cfbk_is_written: cfbk_is_written,
            },
            async:false,
            beforeSend: function(){
                waitingDialog.show('Please Wait...');
            },
            success: function(response) {
                //console.log(response);
                if(response !== 'undefined' && response == true){
                    currentIndex_valid = true;

                    //if(write_checking == "save"){
                        latest_index++;
                    //}                    
                }else{
                    var err_msg = "Record saved successfully, but system is not allowing to go next round as candidate's current round is not clear";
                    show_stack('success',err_msg);
                    currentIndex_valid = false;
                }
                $("input[type=radio][name=cfbk_is_written]").attr("disabled",true);
                $("#cand_taken_by").prop("disabled", true);
                $('input[type=radio][name=cfbk_is_written]').css( 'cursor', 'not-allowed' );
                $('.wri_radio').css( 'cursor', 'not-allowed' );   
            },
            error: function(xhr){
                currentIndex_valid = false;
            },
            complete: function(){
                waitingDialog.hide();
            }
        });

            }
            return currentIndex_valid;
        }//Function End 
   
        /*Technical Round save*/
        function technicalRoundSave(tech_checking){ 

            if(tech_checking !== 'undefined' && tech_checking == "edit"){
                var currentIndex_valid = true;
                $('#basic_detail_part_1_form-p-2 select,#basic_detail_part_1_form-p-1 select radio, #basic_detail_part_1_form-p-2 input, #basic_detail_part_1_form-p-2 textarea').each(function() {
                    $('.steps-validation').validate().element(this);
                    if(!$(this).valid()){
                        currentIndex_valid = $(this).valid();
                    }
                });
            }else{
                var currentIndex_valid = $(".steps-validation").valid();
            }

            if(currentIndex_valid){
                var show_result_id = $("#store_result_id").val();
                var cfbk_is_technical = $('#cfbk_is_technical:checked').val();
                var cfbk_basic_skill = $("#cfbk_basic_skill").val();
                var cfbk_technical_skill = $("#cfbk_technical_skill").val();
                var cfbk_knowledge_deepness = $("#cfbk_knowledge_deepness").val();
                var cfbk_overall_skill = $("#cfbk_overall_skill").val();
                var cfbk_representation_skill = $("#cfbk_representation_skill").val();
                tinyMCE.triggerSave();
                var cfbk_comment =$('#cfbk_comment').val();
                    /*if (cfbk_comment == "") {
                        $("#cfbk_comment_error_display").show();
                        $("#cfbk_comment").focus();
                        return false;
                        currentIndex_valid = false;
                        }*/
                currentIndex_valid = false;
                var post_link = "<?php echo $cnt["url"]; ?>" + "/update_tech_step_details";

                $.ajax({
                    url: post_link,
                    type: 'POST',
                    data:{
                        tech_checking:tech_checking,
                        show_result_id: show_result_id,
                        cfbk_is_technical: cfbk_is_technical,
                        cfbk_basic_skill: cfbk_basic_skill,
                        cfbk_technical_skill: cfbk_technical_skill,
                        cfbk_knowledge_deepness: cfbk_knowledge_deepness,
                        cfbk_overall_skill: cfbk_overall_skill,
                        cfbk_representation_skill: cfbk_representation_skill,
                        cfbk_comment: cfbk_comment
                    },
                    async:false,
                    beforeSend: function(){
                        waitingDialog.show('Please Wait...');
                    },
                    success: function(response) {
                        //console.log(response);
                        if(response !== 'undefined' && response == true){
                            currentIndex_valid = true;
                            latest_index++;
                            //$("#kra_sheet_id").val(response.id);

                        }/*else if(response !== 'undefined' && response == "not"){
                            var err_msg = "System is not allowing to update current round because next round is already updated.";
                            show_stack('error',err_msg);
                            currentIndex_valid = true;
                        }*/else{
                            var err_msg = "Record saved successfully, but system is not allowing to go next round as candidate's current round is not clear";
                            show_stack('success',err_msg);
                            currentIndex_valid = false;
                        }
                        $("input[type=radio][name=cfbk_is_technical]").attr("disabled",true);
                        $("#cfbk_basic_skill").prop("disabled", true);
                        $("#cfbk_technical_skill").prop("disabled", true);
                        $("#cfbk_knowledge_deepness").prop("disabled", true);
                        $("#cfbk_overall_skill").prop("disabled", true);
                        $("#cfbk_representation_skill").prop("disabled", true);
                        $('input[type=radio][name=cfbk_is_technical]').css( 'cursor', 'not-allowed' );
                        $('.tech_radio').css( 'cursor', 'not-allowed' );
                        tinyMCE.get('cfbk_comment').setMode('readonly');
                        //tinyMCE.get('cfbk_comment').getBody().setAttribute('contenteditable', false);
                        //$('#cfbk_comment').css( 'cursor', 'not-allowed' );
                        //var latest_index = latest_index + 1;
                        //latest_index++;
                        //console.log(latest_index)
                    },
                    error: function(xhr){
                        currentIndex_valid = false;
                    },
                    complete: function(){
                        waitingDialog.hide();
                    }
                });
            }
            return currentIndex_valid;
        }//function End

        //For Practical Round
        function practicalRoundSave(prac_checking){
            if(prac_checking !== 'undefined' && prac_checking == "edit"){
                var currentIndex_valid = true;
                $('#basic_detail_part_1_form-p-3 #cfbk_is_practical_time').each(function() {
                    $('.steps-validation').validate().element(this);
                    if(!$(this).valid()){
                        currentIndex_valid = $(this).valid();
                    }
                });
            }else{
                var currentIndex_valid = $(".steps-validation").valid();
            }

            if(currentIndex_valid){
                var show_result_id = $("#store_result_id").val();
                tinyMCE.triggerSave();
                var cfbk_practical_comment =$('#cfbk_practical_comment').val();

                 if($('input[name="cfbk_need_practical"]').prop("checked") == true){
                    var post_data = {
                        prac_checking: prac_checking,
                        "show_result_id": show_result_id,
                        "cfbk_need_practical": 1,
                        "practical_taken_by": $('select[name="practical_taken_by"]').val(),
                        "cfbk_is_practical_time": $("#cfbk_is_practical_time").val(),
                        "cfbk_is_practical_task": $("#cfbk_is_practical_task").val(),
                        "cfbk_is_practical": $('input[name="cfbk_is_practical"]:checked').val(),
                        "cfbk_practical_complete_status": $("#cfbk_practical_complete_status").val(),
                        "cfbk_practical_coding_std": $("#cfbk_practical_coding_std").val(),
                        "cfbk_practical_time_taken": $("#cfbk_practical_time_taken").val(),
                        "cfbk_practical_comment": cfbk_practical_comment,
                    };   
                }else if($('input[name="cfbk_need_practical"]').prop("checked") == false){
                    var post_data = {
                        prac_checking: prac_checking,
                        "show_result_id": show_result_id,
                        "cfbk_need_practical": 0,
                        "cfbk_practical_comment": cfbk_practical_comment,
                    };
                }

                    currentIndex_valid = false;
                var post_link = "<?php echo $cnt["url"]; ?>" + "/update_practical_step_details";

                $.ajax({
                    url: post_link,
                    type: 'POST',
                    data: post_data,
                    async:false,
                    beforeSend: function(){
                       waitingDialog.show('Please Wait...');
                    },
                    success: function(response) {//console.log(response);
                        if(response !== 'undefined' && response == true){
                            currentIndex_valid = true;
                            $('#cfbk_need_practical').attr('disabled', true);
                            $("#practical_taken_by").prop("disabled", true);
                            $("#cfbk_is_practical_time").attr("disabled", "disabled");
                            $("#cfbk_is_practical_task").attr("disabled", "disabled");
                            $("#cfbk_practical_complete_status").prop("disabled", true);
                            $("#cfbk_practical_coding_std").prop("disabled", true);
                            $("#cfbk_practical_time_taken").prop("disabled", true);
                            $("input[type=radio][name=cfbk_is_practical]").attr("disabled",true);
                            tinyMCE.get('cfbk_practical_comment').setMode('readonly');
                            //tinyMCE.get('cfbk_practical_comment').getBody().setAttribute('contenteditable', false);
                            latest_index++;
                            //$("#kra_sheet_id").val(response.id);
                        }else if(response !== 'undefined' && response == "no_next"){
                            var err_msg = "Record saved successfully, but system is not allowing to go next round as candidate's current round is not clear.";
                            show_stack('success',err_msg);
                            currentIndex_valid = false;
    
                        }else if(response !== 'undefined' && response == "not"){
                            var err_msg = "Record saved successfully, but system is not allowing to go next round as candidate's current round is not clear.";
                            show_stack('success',err_msg);
                            currentIndex_valid = false;
                            $('#cfbk_need_practical').attr('disabled', true);
                            $("#practical_taken_by").prop("disabled", true);
                            $("#cfbk_is_practical_time").attr("disabled", "disabled");
                            $("#cfbk_is_practical_task").attr("disabled", "disabled");
                            $("#cfbk_practical_complete_status").prop("disabled", true);
                            $("#cfbk_practical_coding_std").prop("disabled", true);
                            $("#cfbk_practical_time_taken").prop("disabled", true);
                            $("input[type=radio][name=cfbk_is_practical]").attr("disabled",true);
                            $('input[type=radio][name=cfbk_is_practical]').css( 'cursor', 'not-allowed' );
                            $('.prac_radio').css( 'cursor', 'not-allowed' );
                            tinyMCE.get('cfbk_practical_comment').getBody().setAttribute('contenteditable', false);
                        }
                       // var latest_index = latest_index + 1;
                       //latest_index++;
                        //console.log(latest_index)
                    },
                    error: function(xhr){
                        currentIndex_valid = false;
                    },
                    complete: function(){
                        waitingDialog.hide();
                    }
                });

            }
            return currentIndex_valid;
        } // End function 


        function hrRoundSave(hr_checking){

            if(hr_checking !== 'undefined' && hr_checking == "edit"){
                var currentIndex_valid = true;
                $('#basic_detail_part_1_form-p-4 select,#basic_detail_part_1_form-p-4 radio, #basic_detail_part_1_form-p-4 textarea').each(function() {
                    $('.steps-validation').validate().element(this);
                    if(!$(this).valid()){
                        currentIndex_valid = $(this).valid();
                    }//console.log(currentIndex_valid)
                });
            }else{
                var currentIndex_valid = $(".steps-validation").valid();
            }
            
            if(currentIndex_valid){
                var cfbk_is_hr = $('#cfbk_is_hr:checked').val();
                var show_result_id = $("#store_result_id").val();
                tinyMCE.triggerSave();
                var cfbk_hr_comment =$('#cfbk_hr_comment').val();
                var post_data = {
                    hr_checking: hr_checking,
                    "show_result_id": show_result_id,
                    "cfbk_is_hr": cfbk_is_hr,
                    "cfbk_attitude": $("#cfbk_attitude").val(),
                    "cfbk_communication_skill": $("#cfbk_communication_skill").val(),
                    "cfbk_team_lead_ability": $("#cfbk_team_lead_ability").val(),
                    "cfbk_hr_comment": cfbk_hr_comment,     
                  }; 

                  if (cfbk_hr_comment == "") {
                        $("#cfbk_hr_comment_error_display").show();
                        $("#cfbk_hr_comment").focus();
                        return false;
                        currentIndex_valid = false;
                    }

                currentIndex_valid = false;
                var post_link = "<?php echo $cnt["url"]; ?>" + "/update_hr_step_details";

                $.ajax({
                    url: post_link,
                    type: 'POST',
                    data: post_data,
                    async:false,
                    beforeSend: function(){
                       waitingDialog.show('Please Wait...');
                    },
                    success: function(response) {
                        //console.log(response);
                    if(response){    
                        if(response !== 'undefined' && response == true){
                            currentIndex_valid = true;
                            show_stack('success','Record saved successfully');
                            $(".success_can_step").empty().html("<p><b>Record saved successfully</<b></p>");
                        }
                        currentIndex_valid = true;
                        latest_index++;
                       // window.location.href = '<?php //echo $cnt["url"]; ?>';
                    } 

                    $('#cfbk_attitude').attr('disabled', true);
                    $("#cfbk_communication_skill").attr("disabled", "disabled");
                    $("#cfbk_team_lead_ability").attr("disabled", "disabled");
                    $('#cfbk_is_hr').attr('disabled', true);
                    $('input[type=radio][name=cfbk_is_hr]').css( 'cursor', 'not-allowed' );
                    $('.hr_radio').css( 'cursor', 'not-allowed' );
                    tinyMCE.get('cfbk_hr_comment').setMode('readonly');
                    //tinyMCE.get('cfbk_hr_comment').getBody().setAttribute('contenteditable', false);
                    location.reload();
                    //latest_index++;
                    //console.log(latest_index)

                  },
                    error: function(xhr){
                        currentIndex_valid = false;
                    },
                    complete: function(){
                       waitingDialog.hide();
                    }
                });
            }
            return currentIndex_valid;
        }//function End

</script>

<script type="text/javascript">
$(document).ready(function () {

    /*$('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });*/

    var start = new Date();
    start.setFullYear(start.getFullYear() - 70);
    var end = new Date();
    end.setFullYear(end.getFullYear() - 18);

    $("#cand_interview_date").datetimepicker({
        format: 'DD/MM/YYYY',
    });
    $("#cand_dob").datetimepicker({
        format: 'DD/MM/YYYY',
        minDate: start,
        maxDate:end,
        useCurrent:false,
    });
    $("#cand_interview_time").datetimepicker({
        format: 'LT',
    });

    if ($('#offered_salary_class').hasClass("select2-hidden-accessible")) {
        $( ".salary_class_div span:last-child" ).remove();
        $('#offered_salary_class').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
    if ($('#offered_designation').hasClass("select2-hidden-accessible")) {
        $( ".offered_designation_div span:last-child" ).remove();
        $('#offered_designation').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
    if ($('#offered_dept_id').hasClass("select2-hidden-accessible")) {
        $( ".offered_dept_div span:last-child" ).remove();
        $('#offered_dept_id').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
 });
</script>
<!--start code for on radio button change -->
<script type="text/javascript">
$(document).ready(function(){   

    $('select[name="cand_taken_by"]').change(function(){
        if($('select[name="cand_taken_by"]').val() != 'undefined'){
            $('.Save').removeAttr("disabled");
        }
    });

    $('input[name="cfbk_is_written"]').change(function(){
            if($('input[name="cfbk_is_written"]:checked').val() == '3'){
                $('#Assign').slideDown();
                $('.Save').attr('disabled', 'disabled');
            }
            else{
                $('#Assign').slideUp();
                $('.Save').removeAttr("disabled");
            }
    });

    $('input[name="cfbk_is_written"]').click(function(){
            if($('input[name="cfbk_is_written"]').val() != 'undefined'){
                $('.Save').removeAttr("disabled");
            }
    });

    $('input[name="document_needed"]').change(function(){
        if($('input[name="document_needed"]:checked').val() == '1'){
            $("#document_submitted_date").removeAttr("required");
            $("#type_of_document").removeAttr("required");
            $('.document_require').slideDown();
        }
        else{
            $('.document_require').slideUp();
            $('.return_date_div').slideUp();
            $("#document_submitted_date").val("");
            $("#type_of_document").val("");
            $("#doc_return_date").val("");
            $("#document_submitted_error").remove();
            $("#type_of_document_error").remove();
            $("#document_return_after_error").remove();
            $("#document_return_after").prop('checked', false);
            $( "#uniform-document_return_after .checked" ).addClass('').removeClass( "checked" );
        }
    });

    //on select document return after
    $('body').on('change', 'input[name="document_return_after"]', function() {
        if($('input[name="document_return_after"]:checked').val() == '1'){
            $("#doc_return_date_error").remove();
            $("#doc_return_date_error").removeAttr("required");
            $('.return_date_div').slideDown();
        }
        else{
            $('.return_date_div').slideUp();
            $("#doc_return_date_error").remove();
            $("#doc_return_date").val("");
            $("#doc_return_date_error").removeAttr("required");
            $("#document_return_after_error").remove();
        }
    });    

    var dateToday = new Date();
    //For date picker practical task schedule
    $("#cfbk_is_practical_time").datetimepicker({
            format:'DD-MM-YYYY HH:mm',
            stepping: 15,
    });

     //For offer Letter
    $("#offer_letter_date, #document_submitted_date, #can_joining_date, .to_date_letter").datetimepicker({
            format:'DD-MM-YYYY',
            useCurrent: false,
            widgetPositioning: {
              horizontal: "auto",
              vertical: "bottom"
            }
    });

    $("#doc_return_date").datetimepicker({
            format:'DD-MM-YYYY',
            widgetPositioning: {
              horizontal: "auto",
              vertical: "top"
            }
    });

			//For date picker cfbk_practical_time_taken
    $("#cfbk_practical_time_taken").datetimepicker({
            format:'HH:mm',
            /*maxHour: 8,
            maxMinutes: 30,*/
            //stepping: 15,
    });

    $('input[name="offered_salary"]').change(function(){
        let selected = $('input[name="offered_salary"]:checked').val();

        // Show both fields
        $('.salary_require').slideDown();

        if (selected === '1') {
            // PM selected
            $('#offered_salary_annum').prop('disabled', true).removeAttr('required');
            $('#offered_salary_month').prop('disabled', false).removeAttr('required');
            $('#amount-display-monthly');
            $('#amount-display-annum');
        } 
        else{
            // PA selected
            $('#offered_salary_month').prop('disabled', true).removeAttr('required');
            $('#offered_salary_annum').prop('disabled', false).removeAttr('required');
            $('#amount-display-monthly'); // Clear PM amount in words
            $('#amount-display-annum'); // Clear PA amount in words
        }
    
    });

    $('#offered_salary_month').on('keyup input', function () {
        $("#offered_salary_month_error").remove(); 
        $("#offered_salary_annum_error").remove();

        let val = $(this).val();
        // Allow only digits and a single decimal point
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // prevent multiple decimals

        $(this).val(val);

        let num = parseFloat(val);
        if (!isNaN(num)) {
            $('#amount-display-annum').show();
            $('#amount-display-monthly').show(); 
            let inWords = numberToWordsWithDecimal(num);
            $('#amount-display-monthly').text(inWords + ' \$ Only');
            
            // Calculate annual salary
            let annualSalary = (num * 12).toFixed(2);
            $('#offered_salary_annum').val(annualSalary);

            // Update annual salary in words too (optional)
            let annualInWords = numberToWordsWithDecimal(parseFloat(annualSalary));
            $('#amount-display-annum').text(annualInWords + ' \$ Only');
        } else {
              

            $('#amount-display-monthly').text('');
            $('#offered_salary_annum').val('');
            $('#amount-display-annum').text('');
        }
         
    });
    
    
    $('#offered_salary_annum').on('keyup input', function () {
        $("#offered_salary_annum_error").remove(); 
        $("#offered_salary_month_error").remove();

        let val = $(this).val();
        // Allow only digits and a single decimal point
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // prevent multiple decimals

        $(this).val(val);

        let num = parseFloat(val);
        if (!isNaN(num)) {
            $('#amount-display-annum').show();
            $('#amount-display-monthly').show(); 
            let inWords = numberToWordsWithDecimal(num);
            $('#amount-display-annum').text(inWords + ' \$ Only');

            //calculate monthly salary
            let monthlySalary = (num / 12).toFixed(2);
            $('#offered_salary_month').val(monthlySalary);

            //update month salary in words too
            let monthlyInWords = numberToWordsWithDecimal(parseFloat(monthlySalary));
            $('#amount-display-monthly').text(monthlyInWords + ' \$ Only');
        } else {
            

            $('#amount-display-annum').text('');
            $('#offered_salary_month').val('');
            $('#amount-display-monthly').text('');
        } 
    });

    function handleAnnumSalary(element) {
        let $el = $(element);
        let val = $el.val();

        // Clean the value
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // allow only one dot

        let num = parseFloat(val);

        if (!isNaN(num)) {
            let fixed = num.toFixed(2);
            $el.val(fixed); // Set back cleaned value

            // Dynamically find the matching display box
            let displayId = $el.data('display'); 
            if (displayId) {
                let words = numberToWordsWithDecimal(num);
                $('#' + displayId).text(words + ' \$ Only').show();
            }
        } else {
            $el.val('');
            let displayId = $el.data('display');
            if (displayId) {
                $('#' + displayId).text('').hide();
            }
        }
    }

    $('[data-display]').on('blur', function () {
        handleAnnumSalary(this);
    });

    $('[data-display]').on('keydown', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            $(this).blur(); // Triggers blur, which calls handleAnnumSalary
        }
    });

    function numberToWordsWithDecimal(num) {
        if (!num || num === 0) return '';

        let parts = num.toString().split('.');
        let integerPart = parseInt(parts[0], 10);
        let words = numberToWords(integerPart);

        if (parts.length > 1 && parts[1] !== '') {
            let decimalDigits = parts[1].slice(0, 2); // Limit to 2 digits
            let decimalNumber = parseInt(decimalDigits);
            if (decimalNumber > 0) {
                let decimalWords = numberToWords(decimalNumber);
                words += ' Rupees and ' + decimalWords + ' Paise';
            } else {
                words += ' Rupees';
            }
        } else {
            words += ' Rupees';
        }

        return words.trim();
    }
 
    function numberToWords(num) {
        if (num === 0) return 'Zero';
        var a = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
            'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
        ];
        var b = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        function convert(n) {
            if (n < 20) return a[n];
            if (n < 100) return b[Math.floor(n / 10)] + (n % 10 ? ' ' + a[n % 10] : '');
            if (n < 1000) return a[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' ' + convert(n % 100) : '');
            return '';
        }
        let result = '';
        let crore = Math.floor(num / 10000000);
        num %= 10000000;
        let lakh = Math.floor(num / 100000);
        num %= 100000;
        let thousand = Math.floor(num / 1000);
        num %= 1000;
        let hundred = num;
        if (crore) result += convert(crore) + ' Crore ';
        if (lakh) result += convert(lakh) + ' Lakh ';
        if (thousand) result += convert(thousand) + ' Thousand ';
        if (hundred) result += convert(hundred);
        return result.trim();
    }

});   
 

    

</script>

<script type="text/javascript">
    $(document).ready(function () {
    	$('input[name="cfbk_need_practical"]').click(function(){
	        if($(this).prop("checked") == true){
	            $(".pract_detail_display").slideDown();
                var cand_taken_by_pra = "<?php echo $update_data['cand_taken_by']; ?>";
                var practical_taken_by_pra = "<?php echo $update_data['practical_taken_by']; ?>";
                
                //check if technical assign and practical assign value empty then get value from technical dropdown 
                if(cand_taken_by_pra.length == 0 && practical_taken_by_pra.length == 0){
                    var can_taken_par = $('#cand_taken_by').val();
                    $('#practical_taken_by').val(can_taken_par);
                }

	        }else if($(this).prop("checked") == false){
	            $(".pract_detail_display").slideUp();
                $('#cfbk_is_practical_time').val("");
                $("#practical_taken_by").val("").trigger('change');
                $("#cfbk_practical_complete_status").val("").trigger('change');
                $("#cfbk_is_practical_task").val("").trigger('change');
                $("#cfbk_practical_coding_std").val("").trigger('change');
                $('#cfbk_practical_time_taken').val("");
                $("#cfbk_is_practical_time-error").remove();
                $("#practical_taken_by-error").remove();
	        }          
	    });

        var technical_store_status = "<?php echo $update_data['cfbk_is_technical']; ?>";
        var practical_store_status = "<?php echo $update_data['cfbk_is_practical']; ?>";
        var hr_store_status = "<?php echo $update_data['cfbk_is_hr']; ?>";

        var tech_read_only;
        var prac_read_only;
        var hr_read_only;

        if(technical_store_status == 2 || technical_store_status == 3 || technical_store_status == 5 ){
            tech_read_only = 1;
        }else{
            tech_read_only = 0;
        }

        if(practical_store_status == 2 || practical_store_status == 3 || practical_store_status == 5 ){
            prac_read_only = 1;
        }else{
            prac_read_only = 0;
        }

        if(hr_store_status == 2 || hr_store_status == 3 || hr_store_status == 5 ){
            hr_read_only = 1;
        }else{
            hr_read_only = 0;
        }

        /*Editor for Technical Round*/
        tinymce.init({
            selector: '.tinymce_basic_can_technical',
            mode: "textareas",
            height: 200,
            readonly : tech_read_only,
            theme: 'modern',
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
            image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });

        /*Editor for Practical Round*/
        tinymce.init({
            selector: '.tinymce_basic_can_practical',
            mode: "textareas",
            height: 200,
            readonly : prac_read_only,
            theme: 'modern',
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
            image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });

        /*Editor for HR Round*/
        tinymce.init({
            selector: '.tinymce_basic_can_hr',
            mode: "textareas",
            height: 200,
            readonly : hr_read_only,
            theme: 'modern',
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
            image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });

    });
</script>
<script type="text/javascript">
$( document ).ready(function() {
    $(".offer_give_frm_btn").click(function(){
        $('.validation-error-label').remove();
        $('#offer_letter_date').val("");
        $('.to_date_letter').val("");
        $('#offered_salary_class').val("").trigger('change');
        $('#offered_designation').val("").trigger('change');
        $('#offered_dept_id').val("").trigger('change');
        $('#can_joining_date').val("");
        // $('#offered_salary').val("");
        $('input[name="offered_salary"]').prop('checked', false);
        $("#offered_salary_month").val("");
        $("#offered_salary_annum").val("");
        $("#uniform-offered_salary .checked" ).addClass('').removeClass( "checked" );
        $('#amount-display-monthly').val('').hide();
        $('#amount-display-annum').val('').hide();
        $("#offer_letter_template").val("").trigger('change');
        $("#document_needed").prop('checked', false);
        $("#document_return_after").prop('checked', false);
        $('#document_submitted_date').val("");
        $('#type_of_document').val(""); 
        $( "#uniform-document_needed .checked" ).addClass('').removeClass( "checked" );
        $( "#uniform-document_return_after .checked" ).addClass('').removeClass( "checked" );
        $('#doc_return_date').val("");
        $('.salary_require').slideUp();
        $('.document_require').slideUp();
        $('.return_date_div').slideUp();
    });
});

//Remove error for offer letter popup
$(document).on('change keyup blur', '#offer_letter_date', function(){
    $("#offer_letter_date_error").remove();
});
$(document).on('change keyup blur', '.to_date_letter', function(){
    $("#offer_letter_to_date_letter_error").remove();
});
$(document).on('change keyup blur', '#can_joining_date', function(){
    $("#can_joining_date_error").remove();
});
$(document).on('change keyup blur', '#offer_letter_template', function(){
    $("#offer_letter_template_error").remove();
});
$(document).on('change keyup blur', '#offered_salary', function(){
    $("#offered_salary_error").remove();
});
// $(document).on('change keyup input', '#offered_salary_month', function(){
//     $("#offered_salary_month_error").remove(); 
// });
// $(document).on('change keyup input', '#offered_salary_annum', function(){
//     $("#offered_salary_annum_error").remove(); 
// });

$(document).on('change keyup blur', '#offered_salary_class', function(){
    $("#offered_salary_class_error").remove();
});
$(document).on('change keyup blur', '#offered_designation', function(){
    $("#offered_designation_error").remove();
});
$(document).on('change keyup blur', '#offered_dept_id', function(){
    $("#offered_dept_id_error").remove();
});
$(document).on('change keyup blur', '#document_needed', function(){
    $("#document_needed_error").remove();
});
$(document).on('change keyup blur', '#document_submitted_date', function(){
    $("#document_submitted_error").remove();
});
$(document).on('change keyup blur', '#type_of_document', function(){
    $("#type_of_document_error").remove();
});
$(document).on('change keyup blur', '#document_return_after', function(){
    $("#document_return_after_error").remove();
});
$(document).on('change keyup blur', '#doc_return_date', function(){
    $("#doc_return_date_error").remove();
});
//vartual commitment month error
$(document).on('change keyup blur', '#vmonth', function(){
    $("#offered_vmonth_error").remove();
});
//vartual commitment year error
$(document).on('change keyup blur', '#vyear', function(){
    $("#offered_vyear_error").remove();
});


function isNumberCheck(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        $("#offered_salary_error").remove();
        // $('#offered_salary').after(' <label id="offered_salary_error" class="validation-error-label">Only number allow</label>');
        return false;
    }
    return true;
}

    $( document ).ready(function() {
        $(".give_offer_letter_btn").click(function(){
            var currentIndex_valid = true;
            // var offered_salary = $("#offered_salary").val();
            var offered_salary = $('#offered_salary:checked').val();
            var offer_letter_date = $("#offer_letter_date").val();
            var to_date_letter = $(".to_date_letter").val();
            var offered_salary_class = $("#offered_salary_class").val();
            var offered_designation = $("#offered_designation").val();
            var offered_dept_id = $("#offered_dept_id").val();
            var can_joining_date = $("#can_joining_date").val();
            var offer_letter_template = $("#offer_letter_template").val();
            var document_needed = $('#document_needed:checked').val();
            let vmonth = $('#vmonth').val();
            let vyear = $('#vyear').val();

            if(!vmonth){
                $("#offered_vmonth_error").remove();
                $('.vmontherrordiv').after('<label id="offered_vmonth_error" class="validation-error-label">Please select month </label>');
                currentIndex_valid =  false;
            }
            
            if(!vyear){
                $("#offered_vyear_error").remove();
                $('.vyearerrordiv').after('<label id="offered_vyear_error" class="validation-error-label">Please select month </label>');
                currentIndex_valid =  false;
            }

            // if(!$('#offered_salary').val()) {
            //    $("#offered_salary_error").remove();
            //    $('#offered_salary').after(' <label id="offered_salary_error" class="validation-error-label">Please enter offer salary</label>');
            //     currentIndex_valid =  false;   
            // }

            if(!$('#offer_letter_date').val()) {
               $("#offer_letter_date_error").remove();
               $('#offer_letter_date').after(' <label id="offer_letter_date_error" class="validation-error-label">Please enter offer letter date </label>');
                currentIndex_valid =  false;   
            }

            if(!$('.to_date_letter').val()) {
               $("#offer_letter_to_date_letter_error").remove();
               $('.to_date_letter').after(' <label id="offer_letter_to_date_letter_error" class="validation-error-label">Please enter letter date </label>');
                currentIndex_valid =  false;   
            }

            if(!$('#offered_salary_class').val()) {
               $("#offered_salary_class_error").remove();
               $('.salary_class_div .select2-container--default.select2-hidden-accessible').after(' <label id="offered_salary_class_error" class="validation-error-label">Please select offer letter class </label>');
                currentIndex_valid =  false;
            }

            if(!$('#offered_designation').val()) {
               $("#offered_designation_error").remove();
               $('.offered_designation_div .select2-container--default.select2-hidden-accessible').after(' <label id="offered_designation_error" class="validation-error-label">Please select designation </label>');
                currentIndex_valid =  false;
            }

            if(!$('#offered_dept_id').val()) {
               $("#offered_dept_id_error").remove();
               $('.offered_dept_div .select2-container--default.select2-hidden-accessible').after(' <label id="offered_dept_id_error" class="validation-error-label">Please select department </label>');
                currentIndex_valid =  false;
            }

            if(!$('#offer_letter_template').val()) {
               $("#offer_letter_template_error").remove();
               $('.off-temp-div .select2-container--default').after(' <label id="offer_letter_template_error" class="validation-error-label">Select offer letter template </label>');
                currentIndex_valid =  false;   
            }

            if(!$('#can_joining_date').val()) {
               $("#can_joining_date_error").remove();
               $('#can_joining_date').after(' <label id="can_joining_date_error" class="validation-error-label">Please enter joining date </label>');
                currentIndex_valid =  false;   
            }

            if(!$('#document_needed:checked').val()) {
               $("#document_needed_error").remove();
               $('#err_conta').after(' <label id="document_needed_error" class="validation-error-label">Please select document needed </label>');
                currentIndex_valid =  false;   
            }

            if(!$('#offered_salary:checked').val()) {
               $("#offered_salary_error").remove();
               $('#err_conta_salary').after(' <label id="offered_salary_error" class="validation-error-label">Please select offer salary </label>');
                currentIndex_valid =  false;   
            }

            if($('#document_needed:checked').val() == 1){

                if(!$('#document_submitted_date').val()) {
                    $("#document_submitted_error").remove();
                    $('#document_submitted_date').after(' <label id="document_submitted_error" class="validation-error-label">Please enter document submitted date</label>');
                    currentIndex_valid =  false; 
                }

                if(!$('#type_of_document').val()) {
                    $("#type_of_document_error").remove();
                    $('#type_of_document').after(' <label id="type_of_document_error" class="validation-error-label">Please enter type of document </label>');
                    currentIndex_valid =  false; 
                }

                if( !$('#document_return_after:checked').val()) {
                   $("#document_return_after_error").remove();
                   $('#err_conta_date').after(' <label id="document_return_after_error" class="validation-error-label">Please select document return after </label>');
                    currentIndex_valid =  false;   
                }

            }
            var offeredSalaryVal = $('input[name="offered_salary"]:checked').val();

            if (offeredSalaryVal === '1') {

                if(!$('#offered_salary_month').val()) {
                    $("#offered_salary_month_error").remove();
                    $('#offered_salary_month').after(' <label id="offered_salary_month_error" class="validation-error-label">Please enter per month salary</label>');
                    currentIndex_valid =  false; 
                }
            }
            if (offeredSalaryVal === '0') {
                if(!$('#offered_salary_annum').val()) {
                    $("#offered_salary_annum_error").remove();
                    $('#offered_salary_annum').after(' <label id="offered_salary_annum_error" class="validation-error-label">Please enter per annum salary </label>');
                    currentIndex_valid =  false; 
                }

            }

            if($('#document_return_after:checked').val() == 1){
                if(!$('#doc_return_date').val()) {
                    $("#doc_return_date_error").remove();
                    $('#doc_return_date').after(' <label id="doc_return_date_error" class="validation-error-label">Please enter document return date</label>');
                    currentIndex_valid =  false; 
                }
            }

             if(currentIndex_valid == false){
                 return false;
             }   

            if(currentIndex_valid){
                var offer_letter_cand_id = $('#offer_letter_cand_id').val();
                    if (offer_letter_cand_id ){
                        var link = "<?php echo $cnt["url"]; ?>" + "/update_offer_letter";
                        var post_data = {
                            "cand_id": offer_letter_cand_id,
                            "offered_salary": $('#offered_salary_month').val(),
                            "offered_salary_class": $('#offered_salary_class').val(),
                            "offered_designation": $('#offered_designation').val(),
                            "offered_dept_id": $('#offered_dept_id').val(),
                            "offer_letter_date": $('#offer_letter_date').val(),
                            "letter_current_date": $('.to_date_letter').val(),
                            "offer_letter_template": $("#offer_letter_template").val(),
                            "can_joining_date": $('#can_joining_date').val(),
                            "document_needed": $('#document_needed:checked').val(),
                            "document_submitted_date": $('#document_submitted_date').val(),
                            "type_of_document": $('#type_of_document').val(),
                            "doc_return_after": $('#document_return_after:checked').val(),
                            "doc_return_date": $('#doc_return_date').val(),
                            "vmonth":$('#vmonth').val(),
                            "vyear":$('#vyear').val(),
                        };
                        $.ajax({
                            url: link,
                            type: 'POST',
                            data: post_data,
                            //async:false,
                            beforeSend: function(){
                                $(".give_offer_letter_btn").prop('disabled', true);
                                $(".offer_modal_close").prop('disabled', true);
                                $('#offer_spinner_loader').show();
                            },
                            success: function(returnData) {
                                if (returnData){
                                    if (returnData.is_success){
                                        show_stack('success',returnData.msg_string);
                                        $("#offer_letter_popup").modal('hide');      
                                    } 
                                } else {
                                    show_stack('error','Server encounter an error');
                                }
                                setTimeout(location.reload.bind(location), 2000);
                                $("#document_needed").prop('checked', false);
                                // $("#offered_salary")
                                $("#offered_salary").val('');
                                $("#offered_salary_class").val('');
                                $("#offered_designation").val('');
                                $("#offered_dept_id").val('');
                                $("#offer_letter_date").val('');
                                $(".to_date_letter").val('');
                                $("#can_joining_date").val('');
                                $("#offer_letter_template").val();
                                $("#document_submitted_date").val('');
                                $("#type_of_document").val('');
                                $('#vmonth').val('');
                                $('#vyear').val('');
                            },
                            error: function(xhr){
                                show_stack('error','Server encounter an error');
                            },
                            complete: function(){
                                $(".give_offer_letter_btn").prop('disabled', false);
                                $(".offer_modal_close").prop('disabled', false);
                                $('#offer_spinner_loader').hide();
                            }
                            
                        });
                    }else{
                        show_stack('error','Server encounter an error');
                        return false;   
                    }

            }       
        });
    });
$(document).ready(function () {
    waitingDialog.show('Please Wait...');
    setTimeout(function(){
        waitingDialog.hide();
    }, 1500);
});

//validation
$(document).on('change blur', '#cfbk_basic_skill', function(){
   var cfbk_basic_skill = $('#cfbk_basic_skill').val();
   if(cfbk_basic_skill) {
       $('#cfbk_basic_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_technical_skill', function(){
   var cfbk_technical_skill = $('#cfbk_technical_skill').val();
   if(cfbk_technical_skill) {
       $('#cfbk_technical_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_knowledge_deepness', function(){
   var cfbk_knowledge_deepness = $('#cfbk_knowledge_deepness').val();
   if(cfbk_knowledge_deepness) {
       $('#cfbk_knowledge_deepness-error').remove();
   }
});
$(document).on('change blur', '#cfbk_overall_skill', function(){
   var cfbk_overall_skill = $('#cfbk_overall_skill').val();
   if(cfbk_overall_skill) {
       $('#cfbk_overall_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_representation_skill', function(){
   var cfbk_representation_skill = $('#cfbk_representation_skill').val();
   if(cfbk_representation_skill) {
       $('#cfbk_representation_skill-error').remove();
   }
});
$(document).on('change blur', '#cfbk_practical_complete_status', function(){
   var cfbk_practical_complete_status = $('#cfbk_practical_complete_status').val();
   if(cfbk_practical_complete_status) {
       $('#cfbk_practical_complete_status-error').remove();
   }
});
$(document).on('change blur', '#cfbk_practical_coding_std', function(){
   var cfbk_practical_coding_std = $('#cfbk_practical_coding_std').val();
   if(cfbk_practical_coding_std) {
       $('#cfbk_practical_coding_std-error').remove();
   }
});
$(document).on('change blur', '#cfbk_is_practical_task', function(){
   var cfbk_is_practical_task = $('#cfbk_is_practical_task').val();
   if(cfbk_is_practical_task) {
       $('#cfbk_is_practical_task-error').remove();
   }
}); 
</script>