<?php
   $cnt_settings = array();
   $is_cnt_settings = FALSE;
   $child = NULL;
   $salary_view = $salary_edit = false;
   $resign_approver = $allow_emp_resign = $is_confirmed = false;
   $edit_user_admin = FALSE;
   $label_error_span = $bank_label_error = $edit_user_admin_error = $admin_error_label = "";
   $empStatusInfoArray = array();
   $is_doc_view = $is_doc_insert = $is_doc_edit = $is_doc_delete = NULL;
   $assetsViewAllow = $assetsInsertAllow = $assetsEditAllow = $assetsDeleteAllow = FALSE;
   $status_view = $status_edit = false;

   //$resignation_form_url = "";
   if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
      $cnt_settings = $output_data["cnt_settings"];
      $cnt = $cnt_settings["cnt"];
      $cnt_child = $cnt_settings["cnt_child"];
      $cnt_key = $cnt_settings["cnt_key"];
      $child = $cnt_settings["child"];
      $is_cnt_settings = TRUE;
      $child_salary_info_view = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_1'];
      $child_salary_info_edit = $cnt_child["cnt_10_5"]['childs']['cnt_10_5_3'];
      $resign_update_permission = $cnt_child['cnt_10_3'];
      if ($this->auth->is_privileged($child_salary_info_view["privilege_key"], $child_salary_info_view["privilege_require"])) {
         $salary_view = true;
         //$resign_approver = true;
         if ($this->auth->is_privileged($child_salary_info_edit["privilege_key"], $child_salary_info_edit["privilege_require"])) {
            $salary_edit = true;
         }
      }
      $cnt_url = $cnt_settings['cnt']['url'];

      //Document permission check
      $child_document_view = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_1'];
      $child_document_insert = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
      $child_document_edit = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_3'];
      $child_document_delete = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_4'];
      if ($this->auth->is_privileged($child_document_view["privilege_key"], $child_document_view["privilege_require"])) {
         $is_doc_view = TRUE;
      }
      if ($this->auth->is_privileged($child_document_insert["privilege_key"], $child_document_insert["privilege_require"])) {
         $is_doc_insert = TRUE;
      }
      if ($this->auth->is_privileged($child_document_edit["privilege_key"], $child_document_edit["privilege_require"])) {
         $is_doc_edit = TRUE;
      }
      if ($this->auth->is_privileged($child_document_delete["privilege_key"], $child_document_delete["privilege_require"])) {
         $is_doc_delete = TRUE;
      }

      //Employee assets permission
      $assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
      $assetsInsert = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];
      $assetsEdit = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_3'];
      $assetsDelete = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_4'];
      if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
         $assetsViewAllow = TRUE;
      }
      if ($this->auth->is_privileged($assetsInsert["privilege_key"], $assetsInsert["privilege_require"])) {
         $assetsInsertAllow = TRUE;
      }
      if ($this->auth->is_privileged($assetsEdit["privilege_key"], $assetsEdit["privilege_require"])) {
         $assetsEditAllow = TRUE;
      }
      if ($this->auth->is_privileged($assetsDelete["privilege_key"], $assetsDelete["privilege_require"])) {
         $assetsDeleteAllow = TRUE;
      }

      //Status permission check
      if (isset($cnt_settings["child_status"])) {
         $child_status = $cnt_settings["child_status"];
         $child_status_view = $child_status['childs']['cnt_10_9_1'];
         $child_status_edit = $child_status['childs']['cnt_10_9_3'];
         if ($this->auth->is_privileged($child_status_view["privilege_key"], $child_status_view["privilege_require"])) {
            $status_view = TRUE;
         }
         if ($this->auth->is_privileged($child_status_edit["privilege_key"], $child_status_edit["privilege_require"])) {
            $status_edit = TRUE;
         }
      }

   }
   /*back*/
   $link = '';
   if (isset($_SERVER['HTTP_REFERER'])) {
      $link = $_SERVER['HTTP_REFERER'];
   }
   //$resignation_form_url = $cnt_url."load_resign_form/";
   $emp_edit = false;
   $back = base_url();
   $uacc_ext_report_to_uacc_fk = NULL;
   if (isset($output_data["profile_data"]) && !empty($output_data["profile_data"])) {
      $controller_data = $output_data["profile_data"];
      $edit_type = $output_data["edit_type"];
      if (isset($controller_data["user_accounts"], $controller_data["uacc_group"]) && !empty($controller_data["user_accounts"])) {
         $update_data = $controller_data["user_accounts"];
         $uacc_group = $controller_data["uacc_group"];
         $is_update = TRUE;
         if (!empty($controller_data["probation_leave"])) {
            $probation_leave = $controller_data['probation_leave']['total_probation_leave'];
            $update_data += array('probation_leave' => $probation_leave);
         }
         if (!empty($controller_data["intern_leave"])) {
            $intern_leave = $controller_data['intern_leave']['total_intern_leave'];
            $update_data += array('intern_leave' => $intern_leave);
         }
      } else {
         $this->auth->set_error_message("User Information has been not found");
         $this->session->set_flashdata($this->auth->get_messages_array());
         redirect(base_url_cnt());
      }
   }
   
   /**Display Error message while open Profile verify page */
   $user_suspend = $output_data["profile_data"]["user_accounts"]["uacc_suspend"];
   if(isset($output_data["edit_type"]) && $output_data["edit_type"] == "profile_edit" && $user_suspend == 1){
      $this->auth->set_error_message("Your profile status is blocked, please contact admin for more details to unblocked.");
   }else if(isset($output_data["edit_type"]) && $output_data["edit_type"] == "profile_edit" && is_null($user_suspend) && !is_numeric($user_suspend) ){
      $this->auth->set_error_message("Your status is blocked, Please fill required information to change your status to Unblocked.");
   }
   /**End code */

   /**For skill matriks if validation false then display error message */
   $is_skill_available = $output_data['is_skill_available']; //get user couted skill.
   $getPreferenceData = get_preference_setting();
   $skillRequiredNo = $getPreferenceData['required_skill'];


   if(isset($output_data["edit_type"]) && $output_data["edit_type"] == "profile_edit" && !is_null($user_suspend) && $user_suspend == 0){
      if(!isSkillValid($update_data['uacc_id'])){
         $this->auth->set_error_message("You have add minimum ". $skillRequiredNo." skill to access your account");
      }
   } /** end code */
      
   if ($edit_type == 'emp_edit') {
      $emp_edit = TRUE;
      $back = $cnt["url"];
      $label_error_span = '<span class="required">*</span>';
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
   $data = array();
   $profile = false;
   
   $cand_dob = '';
   if (isset($output_data['profile_data']) && !empty($output_data['profile_data'])) {
      $Edit = true;
      $profile_data = $output_data['profile_data']['user_accounts'];
      $doc_return_after = $profile_data['doc_return_after'];
   }
   if (isset($output_data['candidate_data'][0]) && !empty($output_data['candidate_data'][0])) {
      $edit = true;
      $data = $output_data['candidate_data'][0];
      $cand_dob = date("d-m-Y", strtotime($data['cand_dob']));
   }
   $reports_to_admin = FALSE;
   if ($profile_data['is_admin'] == '1') {
      $reports_to_admin = $profile_data['uacc_id'];
   }
   
   if ($this->auth->is_admin()) {
      $is_admin = TRUE;
      $allow_emp_resign = TRUE;
      $admin_error_label = '<span class="required">*</span>';
   }elseif($this->auth->is_privileged($resign_update_permission["privilege_key"], $this->load->get_var("can_update"))){
      $allow_emp_resign = FALSE;
   }

$current_user_id = $output_data['current_user_id'];
$profile_user_check_id = $profile_data['uacc_id'];
setlocale(LC_MONETARY, 'en_IN');

//get assets
$asset_list = $output_data["assign_asset_data"];

//Only admin and profile user have rights 
if($this->auth->is_admin() || ($current_user_id == $profile_user_check_id && !$emp_edit && $profile_data['uacc_suspend'] != 1 )){
   $edit_user_admin = TRUE;
   $edit_user_admin_error = '<span class="required">*</span>';
}
if(isset($output_data["getConfirmationQuestions"]) && !empty($output_data["getConfirmationQuestions"])){
   $getConfirmationQuestions = $output_data["getConfirmationQuestions"];
}
if(isset($output_data["getExtensionQuestions"]) && !empty($output_data["getExtensionQuestions"])){
   $getExtensionQuestions = $output_data["getExtensionQuestions"];
}
if($profile_data["uacc_ext_confirmation_date"] != null){
   $is_confirmed = TRUE;
}
$addQuesiton = $cnt["url"] . "addConfirmationQuestions";
// $getQuestions = $cnt["url"] . "getConfirmationQuestions";
$getQuestions = base_url(). "profile/getConfirmationQuestions";
$saveUserAnswers = base_url(). "profile/saveUserAnswers";
?>
<style>
   input[type="radio"], input[type="checkbox"]{
      margin: 0;
   }
   .icon-checkmark4{
      cursor: pointer;
   }
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/switch.min.js';?>"></script>
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/emp-style.css';?>">
<?php
   if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture'])) {
      $prof_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
   } else {
      $prof_url = base_url() . 'assets/images/Your+Profile+Photo.png';
   }
   if (isset($profile_data['uacc_ext_default_sign']) && !is_null($profile_data['uacc_ext_default_sign'])) {
      $sing_url = base_url() . $this->config->item("signature_path") . $profile_data['uacc_ext_default_sign'];
   } else {
      $sing_url = base_url() . 'assets/images/sign.png';
   }
   ?>   
<form id="basic_detail_part_1_form"  class="form-horizontal form-label-left form-validate" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
<div class="panel-body emp_heading_body">
<!-- comfirmation modal start -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <!-- Radio Buttons -->
        <div class="radio-btn-group">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="confirmationOption" id="confirm" value="confirm">
            <span class="form-check-span" for="confirm">Confirm</span>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="confirmationOption" id="extend" value="extend">
            <span class="form-check-span" for="extend">Extend Probation</span>
          </div>
        </div>
        <hr>
        <!-- Questions for Confirmation -->
        <div id="confirmationQuestions" style="display:none;">
          <h6>Confirmation Questions
          <button type="button" id="addConfirmationQuestion" class="btn btn-link glyphicon glyphicon-plus-sign add-que-btn" data-toggle="tooltip" data-placement="top" title="Add a new confirmation question"></button>
          </h6>
          <div class="confirmation-que">
               <ul id="confirmationQuestionList">
                  <?php if(isset($getConfirmationQuestions) && !empty($getConfirmationQuestions)) { ?>
                     <?php foreach ($getConfirmationQuestions as $question) { ?>
                     <li>
                     <b>
                        <?php echo htmlspecialchars($question['question']); ?>
                     </b>
                        <?php 
                        $answer = strip_tags(trim(html_entity_decode($question['answer']))); 
                        if (!empty($answer)) { ?>
                           <label style="display: block;">
                              <!-- <i class= "icon-arrow-right14"></i> -->
                                 <?php echo htmlspecialchars($answer); ?>
                           </label>
                        <?php } ?>
                     </li>
               <?php } ?>
            <?php }  else { ?>
                     <li>Why we are confirming?</li>
                     <li>What he/she is good at?</li>
                     <li>What is improvement area?</li>
                     <li>What is our expectation in next 2 quarter?</li>
                     <li>As per Designation and Job description what he/she has proved anything?</li>
                     <li>Let us know if anything else is there we need to know?</li>
                  <?php } ?>
               </ul>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <?php if (empty($answer)) { ?>
                  <button type="button" class="btn btn-primary" id="saveBtn">Save</button>
                  <button type="button" class="btn btn-primary" id="addBtn">Add</button>
                  <?php } ?>
               </div>
            </div>
        </div>
        <!-- Questions for Extension of Probation -->
        <div id="probationQuestions" style="display:none;">
          <h6>Probation Extension Questions
            <button type="button" id="addProbationQuestion" class="btn btn-link glyphicon glyphicon-plus-sign add-que-btn" data-toggle="tooltip" data-placement="top" title="Add a new extension question"></button>
          </h6>
          <div class="confirmation-que">
            <ul id="probationQuestionList">
            <?php if(isset($getExtensionQuestions) && !empty($getExtensionQuestions)) { ?>
                     <?php foreach($getExtensionQuestions as $question) { ?>
                        <li>
                           <b>
                              <?php echo htmlspecialchars($question['question']); ?>
                           </b>
                           <?php 
                           $answer = strip_tags(trim(html_entity_decode($question['answer']))); 
                           if (!empty($answer)) { ?>
                              <div style="display: block;">
                                 <!-- <i class= "icon-arrow-right14"></i> -->
                                    <?php echo htmlspecialchars($answer); ?>
                              </div>
                           <?php } ?>
                        </li>
                     <?php } ?>
                  <?php } else { ?>
                     <li>Why we are not confirming?</li>
                     <li>What he/she is good at?</li>
                     <li>What is improvement area?</li>
                     <li>What is our expectation in next 2 quarter?</li>
                     <li>As per Designation and Job description what he/she has proved anything?</li>
                     <li>Let us know if anything else is there we need to know?</li>
                  <?php } ?>
            </ul>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <?php if (empty($answer)) { ?>
               <button type="button" class="btn btn-primary" id="saveBtn2">Save</button>
               <button type="button" class="btn btn-primary" id="addBtn2">Add</button>
              <?php } ?>
           </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 <!-- confirmation modal end  -->
  <!-- start user modal  -->
<div class="modal fade" id="userConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="userConfirmationModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="userConfirmationModalLabel">Confirmation Questions</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <!-- Hidden Field to Store User ID -->
            <input type="hidden" id="userId" name="userId" value="<?php echo htmlspecialchars($selectedUser['uacc_ext_id']); ?>">

            <div class="confirmation-que">
               <ul id="confirmationQuestionListUser">
                  <!-- Dynamically Populated Questions -->
               </ul>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="saveUserAnswers">Save Answers</button>
         </div>
      </div>
   </div>
</div>
  <!-- End user modal  -->
  <div class="media">
      <div class="media-left">
         <a href="#" class="border" id="pic">
            <?php if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture']) && ($Edit)) {
               $sing_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
               ?>
            <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah" style="width: 55px; height: 55px;">
            <?php } else {?>
             <img src="<?php echo base_url() . 'assets/images/Your+Profile+Photo.png'; ?>" alt="img" class="emp-thumb-dark img-responsive" id="blah" style="width: 55px; height: 55px;">
             <?php } ?>  
            <i class="icon-camera pic" title="upload profile picture"></i>
            </a>
            <input type='file' name="profile_picture" id="imgInp" accept="image/*" style="visibility:hidden;width: 65px;" />           
      </div>
      <div class="media-left">
         <a href="#" class="border" id="signature">
         <?php if (isset($profile_data['uacc_ext_default_sign']) && !is_null($profile_data['uacc_ext_default_sign']) && ($Edit)) {
            $sing_url = base_url() . $this->config->item("signature_path") . $profile_data['uacc_ext_default_sign'];
            ?>
            <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah" style="width: 55px; height: 55px;">
            <?php } else {?>
            <img src="<?php echo base_url() . 'assets/images/sign.png'; ?>" alt="img" class=" img-responsive" id="blah2" style="width: 55px; height: 55px;">
            <?php } ?>
            <i class="icon-camera signature" title="upload signature"></i>
            </a>
            <input type='file' name="uacc_ext_default_sign" id="imgInp2" accept="image/*" style="visibility:hidden;width: 65px;" />           
      </div>
      <div class="media-body">
         <div class="user-info">
            <h6 class="media-heading margin-t-4" style="display: flex;align-items: center;"><b><?php echo ucfirst($profile_data['first_name'])." ".ucfirst($profile_data['last_name']); ?> (<?php echo $profile_data['emp_id']; ?>)</b><span class="grade-icon user-grade"><i title="I Grade" class="grade-icon-<?=get_user_grade($profile_data['uacc_id'])?>"></i> &nbsp;</span></h6>
            <?php if($emp_edit){
               $user_current_experience = $output_data['user_current_year_get']->current_experience;
               if(!$user_current_experience){
                  $user_current_experience = "0.0";
               }
               echo "<p class='text-muted'><span class='des'></span><span>, Current Exp - ".$user_current_experience." Years.</span></p>";
               }else{
               echo "<p class='text-muted des'></p>";
               } ?>  
         </div>

         <?php
         //If used has status update permisssion then only display status switch section
         if (($this->auth->is_admin() || $status_edit) && $emp_edit ){   
               $checked = '';
               if ($profile_data['uacc_active'] == 1) {
                  $checked = 'checked';
                  $active_label_class = "check-label-status";
                  $inactive_label_class = "uncheck-label-status";
               }else{
                  $active_label_class = "uncheck-label-status";
                  $inactive_label_class = "check-label-status";
               }
            ?>
         <div id="status_filter_user">
            <span id="active_inactive_section" class="status-section">
               <label id="active-label" class="<?= $active_label_class; ?>" >Active</label>
                  <input type="checkbox" data-on-color="success" data-off-color="default" data-on-text="<i class='icon-checkmark3'></i>" data-off-text="<i class='icon-cross3'></i>"  class="switch-status" name="uacc_active" id="uacc_active" value="1" <?php echo $checked; ?> >
               <label id="inactive-label" class="<?= $inactive_label_class; ?>" >Inactive</label>
            </span>

            <?php
               $sus_checked = 'checked';
               if ($profile_data['uacc_suspend'] == 1 || is_null($profile_data["uacc_suspend"])) {
                  $sus_checked = '';
                  $block_label_class = "check-label-status";
                  $unblock_label_class = "uncheck-label-status";
               }else{
                  $block_label_class = "uncheck-label-status";
                  $unblock_label_class = "check-label-status";
               }
            ?>

            <span id="block_unblock_section" class="status-section">
               <label id="unblock-label" class="<?= $unblock_label_class; ?>" >Unblock</label>
                  <input type="checkbox" data-on-color="success" data-off-color="default" data-on-text="<i class='icon-checkmark3'></i>" data-off-text="<i class='icon-blocked'></i>" class="switch-status" name="uacc_suspend" id="uacc_suspend" value="0" <?php echo $sus_checked; ?> >
               <label id="block-label" class="<?= $block_label_class; ?>" >Block</label>
            </span>
         </div>   
         <?php
         } else if(($this->auth->is_admin() || $status_view) && $emp_edit){ ?>
         <div id="status_filter_user">
            <span id="active_inactive_section" class="status-section">
               <?php 
                  $field_value = 'Inactive';
                  if ($profile_data['uacc_active'] == 1) {
                     $field_value = 'Active';
                  } ?>
               <label class="control-label">Status : <b><?php echo $field_value; ?></b></label>
            </span>
            <span id="block_unblock_section" class="status-section">
               <?php 
                  $field_value = 'Unblock';
                  if ($profile_data['uacc_suspend'] == 1 || is_null($profile_data["uacc_suspend"])) {
                     $field_value = 'Block';
                  } ?>
               <label class="control-label">Suspend : <b><?php echo $field_value; ?></b></label>
            </span>
         </div>
         <?php } ?>   


         <?php if ($this->auth->is_privileged($this->config->item("key_user_management_"), $this->load->get_var("can_update"))  && $profile_data['uacc_suspend'] == 0 && $emp_edit ) { ?> 
         <a href="<?php echo $cnt["url"].'generate_employeeForm_pdf/'.$profile_data['uacc_id']; ?>" class="btn theme-bg-color btn-labeled emp_form_print"><b><i class="icon-printer"></i></b> Print</a>
         <?php } ?>     
      </div>
   </div>
<div class="row emp-main-content">
   <div class="clearfix"></div>
   <div class="tabbable">
      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ver-tab">
      <ul class="nav nav-tabs nav-tabs-highlight navbar-tabs nav-pills nav-stacked emp-tab-list-side">
         <li class="active general-header"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>General</a></li>

      <?php if($emp_edit){ 
         ?>
         <li class="employment-info-header"><a href="#colored-justified-empedi-tab" data-toggle="tab"><i class="icon-users position-left"></i>Employment Information</a></li>
      <?php  }else{ ?>
         <li class="employment-info-header1"><a href="#colored-justified-empuser-tab" data-toggle="tab"><i class="icon-users position-left"></i>Employment Information</a></li>
      <?php  } ?>
         <li class="skill-tab-user"><a href="#colored-justified-skill-tab" data-toggle="tab"><i class="icon-embed2 position-left"></i>Skill Matrix</a></li> 
      <?php  if ($salary_view || $salary_edit || $current_user_id == $profile_user_check_id){ ?>
         <li class="salary-info-header"><a href="#colored-justified-usesal-tab" data-toggle="tab"><i class="icon-cash2 position-left"></i>Salary Information</a></li>
      <?php } ?>
         <li class="qualification-header"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-graduation2 position-left"></i>Qualification</a></li>
         <li class="work-experience-header"><a href="#colored-justified-tab3" data-toggle="tab"><i class="icon-portfolio position-left"></i>Work Experience</a></li>
         <li class="bank-header-tab"><a href="#colored-justified-tab5" data-toggle="tab"><i class="icon-library2 position-left"></i>Bank Details</a></li>
         <?php /* ?>    
         <li class="cred-header"><a href="#colored-justified-tab4" data-toggle="tab"><i class="icon-lock2 position-left"></i>Credentials</a></li>
         <?php */ ?>
          <?php /* <li class="employment-hardware-info"><a href="#colored-justified-hard-tab" data-toggle="tab"><i class="icon-cog52 position-left"></i>Hardware &amp; Software</a></li> */ ?>
          
         <?php if( ($emp_edit) || (!$emp_edit && !is_null($user_suspend) && $user_suspend == 0 ) ){ ?>
<?php /*
            <li class="asset-tab-user"><a href="#colored-justified-ass-tab" data-toggle="tab"><i class="icon-box position-left"></i> Assets Information</a></li>
 */ ?>
         <li class="document-tab-user"><a href="#colored-justified-doc-tab" data-toggle="tab"><i class="icon-file-empty position-left"></i>Documents</a></li> 
         <?php  } ?>

         <?php if( ($emp_edit && $allow_emp_resign) || (!$emp_edit && !is_null($user_suspend) && $user_suspend == 0 ) ) { ?> 
         <li class="resign-tab-user"><a href="#colored-justified-resign-user-tab" data-toggle="tab"><i class="icon-pencil3 position-left"></i>Resignation Information</a></li>
         <?php  } ?>

         <?php if($is_admin && $emp_edit){ ?>   
         <li class="admin-info-header"><a href="#colored-justified-ad-user-tab" data-toggle="tab"><i class="icon-cog7 position-left"></i>Admin Details</a></li>
         <?php }  ?>
      </ul>
      </div>
      <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 ver-content ver-main-con">
         <?php $uid = $profile_data['uacc_cand_id'];
            $user_id = $profile_data['uacc_id'];     
         ?>

         <input type="hidden" id="cand_id_get" name="cand_id" value="<?php echo $uid; ?>">
         <input type="hidden" id="user_id" name="user_id" value="<?php echo $user_id; ?>">
         <input type="hidden" id="store_uacc_ext_join_status" name="uacc_ext_join_status" value="<?php echo $update_data['uacc_ext_join_status']; ?>">
         <?php if ($emp_edit) {?>
         <input type="hidden" name="emp_edit" id="emp_edit_onpage" value="1">
         <?php } else {?>
         <input type="hidden" name="profile_edit" value="1"> <?php
            }
            ?>
            <?php //echo "pofile data <pre>";
               // print_r($profile_data);
               // exit;
            ?>
         <input type="hidden" id="profile_verify_user" name="profile_verify_user" value="<?php echo $profile_data['is_verify_profile'];  ?>">
         <div class="tab-content">
            <div class="tab-pane active" id="colored-justified-tab1">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
                           <div class="panel panel-white">
                              <div class="panel-heading">
                                 <h4 class="text-semibold panel-title theme-color">
                                    Basic Informations
                                 </h4>
                                 <div class="heading-elements">
                                    <ul class="icons-list">
                                       <li><a data-action="collapse"></a></li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="panel-body ">
                                 <div class="form-group">
                                    <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row" style="margin-right: <?php echo ($emp_edit) ? '7%' : '4%'; ?>">Company Email Id:</label>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_email');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = ($profile_data['uacc_email'] ? $profile_data['uacc_email'] : NULL);
                                          }
                                          ?>
                                       <?php if($emp_edit){ ?>
                                       <input type="text" tabindex="1" class="form-control" placeholder="Company Email/Username" value="<?php echo $field_value; ?>" name="uacc_email" required="required" style="width: 101%;" readonly>
                                       <?php echo form_error('uacc_email');   
                                          }else{
                                          echo '<label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12 theme-color"><b>'.$field_value.'</b></label>';
                                          }  ?> 
                                    </div>
                                 </div>
                                 <div class="form-group">
                                 <label for="first_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">First Name:<?= $edit_user_admin_error; ?></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('first_name');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['first_name'];
                                       }

                                    if($edit_user_admin){
                                       ?>
                                       <input type="text" tabindex="2" name="first_name"  class="form-control" placeholder="First Name" value="<?php echo $field_value; ?>" required="required">
                                       <?php echo form_error('first_name'); 
                                    }else{
                                       echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                    }
                                    ?>  
                                 </div>
                                 <label for="middle_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1" id="middle_name_label">Middle Name:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="width: 23%;">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('middle_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       $field_value = $profile_data['middle_name'];
                                    }

                                    if($edit_user_admin){
                                       ?>
                                       <input type="text" tabindex="3" class="form-control" placeholder="Middle Name" name="middle_name" value="<?php echo $field_value; ?>">
                                       <?php  
                                    }else{
                                       echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                    }

                                    ?>
                                 </div>
                                 <label for="last_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1" id="last_name_label">Last Name:<?= $edit_user_admin_error; ?></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('last_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       $field_value = $profile_data['last_name'];
                                    }

                                    if($edit_user_admin){
                                       ?>
                                       <input type="text" tabindex="4" class="form-control" placeholder="Last Name" name="last_name" value="<?php echo $field_value; ?>" required="required">
                                          <?php echo form_error('last_name'); 
                                    }else{
                                       echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                    }   
                                       ?>
                                 </div>
                              </div>
                                 <div class="form-group">
                                    <label for="hrm_card_id" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">HRM card id:<?= $label_error_span; ?></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('hrm_card_id');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $update_data['hrm_card_id'];
                                          }
                                          ?>
                                       <?php if($emp_edit){ ?>       
                                       <input type="text" class="form-control" id="hrm_card_id" name="hrm_card_id" required="required" placeholder="HRM card id" tabindex="7" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('hrm_card_id'); ?>
                                       <?php }else{
                                          echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }  ?>       
                                    </div>
                                    <?php //if(!$is_admin){ ?>      
                                    <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 cls-bas-txt">SDL Status:</label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php 
                                          $field_value = 'Inactive';
                                          if ($profile_data['uacc_active'] == 1) {
                                             $field_value = 'Active';
                                          }
                                           echo '<label class="control-label col-lg-6 col-md-6 col-sm-6" style="margin-left:12px;"><b>'.$field_value.'</b></label>';  ?>
                                    </div>
                                    <?php if($emp_edit){ ?>
                                       <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 cls-bas-txt">Suspend:</label>
                                       <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                          <?php 
                                             $field_value = 'Inactive';
                                             if ($profile_data['uacc_suspend'] == 1 || is_null($profile_data["uacc_suspend"])) {
                                                $field_value = 'Block';
                                             }else{
                                                $field_value = 'Unblock';
                                             }
                                              echo '<label class="control-label col-lg-6 col-md-6 col-sm-6"><b>'.$field_value.'</b></label>';  ?>
                                       </div>
                                    <?php 
                                       }
                                    //}  ?>
                                 </div>   
                              </div>
                           </div>
                           <div class="panel panel-white">
                              <div class="panel-heading">
                                 <h4 class="text-semibold panel-title theme-color">
                                    Personal Informations
                                 </h4>
                                 <div class="heading-elements">
                                    <ul class="icons-list">
                                       <li><a data-action="collapse"></a></li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="panel-body">
                                 <div class="form-group">
                                    <label for="uacc_personal_email" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-12">Personal Email Id:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('cand_email');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $update_data['uacc_personal_email'];
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" class="form-control" name="cand_email" placeholder="Personal Email Id" require="required" tabindex="18" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('cand_email'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                          ?>
                                    </div>
                                    <label for="uacc_dob" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Date of Birth:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_dob');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if($update_data['uacc_dob']){
                                                $dob = $update_data['uacc_dob'];
                                                $myDateTime = DateTime::createFromFormat('Y-m-d', $dob);
                                                $field_value = $myDateTime->format('d-m-Y');
                                             }
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_dob" id="uacc_dob" class="form-control" placeholder="DD-MM-YYYY" tabindex="19" required="required" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_dob'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }
                                          ?>
                                    </div>
                                 </div>
                                 <?php if($emp_edit){ ?>
                                 <div class="form-group custom-form-group">
                                    <label for="uacc_ext_user_exp_year" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Related work Experience:<?= $edit_user_admin_error; ?></label>
                                    <?php if($is_admin){ ?>
                                       <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                          <?php
                                             $field_value = NULL;
                                             $temp_value = set_value('uacc_ext_user_exp_year');
                                             if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                             } else {
                                                $uacc_ext_user_exp_year = $profile_data['uacc_ext_user_exp_year'];
                                                if(!empty($uacc_ext_user_exp_year) && isset($uacc_ext_user_exp_year)){
                                                   $field_value = $profile_data['uacc_ext_user_exp_year'];
                                                }else{
                                                   $field_value = NULL;
                                                }
                                             }
                                             ?>
                                          <select class="select"  name="uacc_ext_user_exp_year" id="uacc_ext_user_exp_year" tabindex="20" required="required"  data-placeholder="Select Experience Year">
                                          <?php
                                             $designation_list = $this->config->item("app_settings_3");
                                             if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                                $user_group = set_value('cand_exp_year');
                                                $user_group = $field_value;
                                                 if (!isset($user_group) || empty($user_group)) {
                                                   $user_group = ($is_update ? $data['cand_exp_year'] : NULL);
                                                   if($user_group == 0){
                                                      $user_group = "0";
                                                   }
                                                 }
                                                 echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Year</option>";
                                                   foreach ($designation_list as $key => $value) {
                                                     echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                   }
                                             }
                                             ?>
                                          </select>
                                          <?php echo form_error('uacc_ext_user_exp_year'); ?>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                       </div>
                                       <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                          <?php
                                             $field_value = NULL;
                                             $temp_value = set_value('uacc_ext_user_exp_month');
                                             if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                             } else {
                                                $uacc_ext_user_exp_month = $profile_data['uacc_ext_user_exp_month'];
                                                if(!empty($uacc_ext_user_exp_month) && isset($uacc_ext_user_exp_month)){
                                                   $field_value = $profile_data['uacc_ext_user_exp_month'];
                                                }else{
                                                   $field_value = NULL;
                                                }
                                             }
                                             ?>
                                          <select class="select"  name="uacc_ext_user_exp_month" id="uacc_ext_user_exp_month" tabindex="21" required="required"  data-placeholder="Select Experience Month">
                                          <?php
                                             $designation_list = $this->config->item("app_settings_4");
                                             if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                             $user_group = set_value('cand_exp_month');
                                             $user_group = $field_value;
                                                 if (!isset($user_group) || empty($user_group)) {
                                             $user_group = ($is_update ? $update_data['cand_exp_month'] : NULL);
                                             if($user_group == 0){
                                             $user_group = "0";
                                             }
                                                 }
                                                 echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Experience Month</option>";
                                                 foreach ($designation_list as $key => $value) {
                                                     echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                 }
                                             }
                                             ?>
                                          </select>
                                          <?php echo form_error('uacc_ext_user_exp_month'); ?>
                                       </div>
                                    <?php }else{
                                       $get_exp_year = $update_data['uacc_ext_user_exp_year'];
                                       $get_exp_month = $update_data['uacc_ext_user_exp_month'];
                                       $field_value = $get_exp_year.".".$get_exp_month." Year";
                                       echo '<div class="control-label col-lg-10 col-md-10 col-sm-10 col-xs-10"><label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label></div>';
                                    } ?>
                                 </div>
                                 <?php } ?>
                                 <div class="form-group">
                                    <label for="uacc_ext_contact_no1" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Contact No:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_contact_no1');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_contact_no1'];
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_contact_no1" id="uacc_ext_contact_no1" class="form-control" placeholder="Contact No" tabindex="22" value="<?php echo $field_value; ?>" required="required" onkeypress="return isNumberCheck(event,'contact_no1')">
                                             <?php echo form_error('uacc_ext_contact_no1'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                          ?>
                                    </div>
                                    <label for="uacc_ext_contact_no2" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Alternate Contact No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_contact_no2');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = ($data ? $data['cand_contact_no_2'] : NULL);
                                             $field_value = $profile_data['uacc_ext_contact_no2'];
                                          }
                                       if($edit_user_admin){   
                                          ?>
                                          <input type="text" name="uacc_ext_contact_no2" id="uacc_ext_contact_no2" class="form-control" placeholder="Alternate Contact No" tabindex="23" value="<?php echo $field_value; ?>" onkeypress="return isNumberCheck(event,'contact_no2')">
                                          <?php echo form_error('uacc_ext_contact_no2'); 
                                       }else{
                                          echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }   
                                          ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_father_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Name:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_father_name');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_father_name'];
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_father_name" class="form-control" placeholder="Father Name" tabindex="24" value="<?php echo $field_value; ?>" required="required">
                                             <?php echo form_error('uacc_ext_father_name'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                             ?>
                                    </div>
                                    <label for="uacc_ext_father_contact_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Contact No:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_father_contact_no');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $uacc_ext_father_contact_no = $profile_data['uacc_ext_father_contact_no'];
                                             if(!empty($uacc_ext_father_contact_no) && isset($uacc_ext_father_contact_no)){
                                                $field_value = $profile_data['uacc_ext_father_contact_no'];
                                             }else{
                                                $field_value = NULL;
                                             }
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_father_contact_no" class="form-control" placeholder="Father Contact No" tabindex="25" value="<?php echo $field_value; ?>"  id="uacc_ext_father_contact_no" onkeypress="return isNumberCheck(event,'father_contact_no')" required="required">
                                             <?php echo form_error('uacc_ext_father_contact_no'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                             ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_mother_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Name:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_mother_name');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_mother_name'];
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_mother_name" class="form-control" placeholder="Mother Name" tabindex="26" value="<?php echo $field_value; ?>" required="required">
                                             <?php echo form_error('uacc_ext_mother_name'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                             ?>
                                    </div>
                                    <label for="uacc_ext_mother_contact_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Contact No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_mother_contact_no');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $uacc_ext_mother_contact_no = $profile_data['uacc_ext_mother_contact_no'];
                                             if(!empty($uacc_ext_mother_contact_no) && isset($uacc_ext_mother_contact_no)){
                                                $field_value = $profile_data['uacc_ext_mother_contact_no'];
                                             }else{
                                                $field_value = NULL;
                                             }
                                          }
                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_mother_contact_no" class="form-control" placeholder="Mother Contact No" tabindex="27" id="uacc_ext_mother_contact_no" onkeypress="return isNumberCheck(event,'mother_contact_no')" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_ext_mother_contact_no');
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                              ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_spouse_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Spouse Name:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_spouse_name');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = ($data ? $data['uacc_ext_spouse_name'] : NULL);
                                             $field_value = $profile_data['uacc_ext_spouse_name'];
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_spouse_name" class="form-control" placeholder="Spouse Name" tabindex="28" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_ext_spouse_name'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                             ?>
                                    </div>
                                    <label for="uacc_ext_spouse_dob" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Spouse Date of Birth:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_spouse_dob');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $uacc_ext_spouse_dob = $update_data['uacc_ext_spouse_dob'];
                                             if(!empty($uacc_ext_spouse_dob) && isset($uacc_ext_spouse_dob)){
                                                $myDateTime = DateTime::createFromFormat('Y-m-d', $uacc_ext_spouse_dob);
                                                $field_value = $myDateTime->format('d-m-Y');
                                             }else{
                                                $field_value = NULL;
                                             }
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_ext_spouse_dob" id="uacc_ext_spouse_dob" class="form-control" placeholder="DD-MM-YYYY" tabindex="29" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_ext_spouse_dob'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                             ?>
                                    </div>
                                 </div>

                                 <div class="form-group"> <!-- Annniversary and Gender  Div start -->

                                       <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_gender');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $uacc_gender = $update_data['uacc_gender'];
                                          if(!empty($uacc_gender) && isset($uacc_gender)){
                                             $field_value = $uacc_gender;
                                          }else{
                                             $field_value = NULL;
                                          }
                                       }?>
                                       <!-- Gender Div -->
                                       <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="uacc_gender">Gender:<span class="required">*</span>
                                       </label>
                                       <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                          <label class="radio-inline">
                                             <input type="radio" name="uacc_gender"  class="styled1" <?=(strtoupper($field_value)==strtoupper('male') ? 'checked="checked"' : '')?> value="male" id="uacc_gender">
                                             Male
                                          </label>
                                          <label class="radio-inline">
                                             <input type="radio" name="uacc_gender" class="styled1" <?=(strtoupper($field_value)==strtoupper('female') ? 'checked="checked"' : '')?> value="female" id="uacc_gender">
                                             Female
                                          </label>
                                          <?php echo form_error('uacc_gender'); ?>
                                       </div>
                                    
                                    <!-- Anniversary Part -->
                                    <?php
                                    $activeAnniversary = '';
                                    if($edit_user_admin){ ?>
                                       <label class="control-label col-lg-1 col-md-1 col-sm-1 col-xs-1">Married:</label>
                                       <?php $activeAnniversary = '';?>
                                       <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                          <label class="switch">
                                          <input type="checkbox" name="anniversaty_dt" id="anniversaty_dt" tabindex="31" value="1" <?php echo $activeAnniversary; ?>>
                                          <span class="slider round"></span>
                                          </label>
                                       </div>   
                                    <?php } ?> 

                                    <label for="uacc_anniversary_dt" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Anniversary Date:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_anniversary_dt');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $uacc_anniversary_dt = $update_data['uacc_anniversary_dt'];
                                             if(!empty($uacc_anniversary_dt) && isset($uacc_anniversary_dt)){
                                                $myDateTime = DateTime::createFromFormat('Y-m-d', $uacc_anniversary_dt);
                                                $field_value = $myDateTime->format('d-m-Y');
                                             }else{
                                                $field_value = NULL;
                                             }
                                          }

                                          if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_anniversary_dt" id="uacc_anniversary_dt" class="form-control" readonly="readonly" placeholder="DD-MM-YYYY" tabindex="29" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_anniversary_dt'); 
                                          }else{
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          }   
                                          ?>
                                    </div>
                                 </div> <!-- End Annniversary Div -->
                                 
                                 <div class="form-group">
                                    <label for="uacc_ext_add2" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Present Address:<?= $edit_user_admin_error; ?></label>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_add2');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = ($data ? $data['cand_address'] : NULL);
                                             $field_value = $profile_data['uacc_ext_add2'];
                                          }

                                       if($edit_user_admin){
                                          ?>
                                          <textarea  name="uacc_ext_add2" class="form-control" placeholder="Present Address" id="uacc_ext_add2" tabindex="30" value="<?php echo $field_value; ?>" required="required"><?php echo $field_value; ?></textarea>
                                          <?php echo form_error('uacc_ext_add2'); 
                                       }else{
                                          echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }   
                                       ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                 <?php
                                 $active = '';
                                 if($edit_user_admin){ ?>
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Same as present address</label>
                                    <?php $active = '';?>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 div_present_add_status">
                                       <label class="switch">
                                       <input type="checkbox" name="same_address" id="same_address" tabindex="31" value="1" <?php echo $active; ?>>
                                       <span class="slider round"></span>
                                       </label>
                                    </div>
                                 <?php } ?>      
                                    <label for="uacc_ext_add1" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Permanent Address:<?= $edit_user_admin_error; ?></label>
                                    <?php
                                       if($edit_user_admin){
                                          $same_check_div = "col-lg-6 col-md-6 col-sm-6 col-xs-6 permanent-add-div";
                                       }else{
                                          $same_check_div = "col-lg-10 col-md-10 col-sm-10 col-xs-10";
                                       }
                                    ?>

                                    <div class="<?= $same_check_div; ?>">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_add1');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = ($data ? $data['cand_per_address'] : NULL);
                                             $field_value = $profile_data['uacc_ext_add1'];
                                          }

                                       if($edit_user_admin){   
                                          ?>
                                          <textarea  name="uacc_ext_add1" id="uacc_ext_add1" class="form-control" placeholder="Permanent Address" tabindex="32" value="<?php echo $field_value; ?>"><?php echo $field_value; ?></textarea>
                                          <?php echo form_error('uacc_ext_add1'); 
                                       }else{
                                          echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }   
                                          ?>
                                    </div>
                                 </div>
                                 <?php /* ?><div class="form-group">
                                    <label for="uacc_ext_pan_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">PAN Card No:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_pan_no');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_pan_no'];
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_pan_no" id="uacc_ext_pan_no" class="form-control pan-mask" tabindex="33" placeholder="PAN Card No" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_pan_no'); ?>
                                    </div>
                                    <label for="uacc_ext_driving_licence" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Driving Licence No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_driving_licence');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_driving_licence'];
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_driving_licence" id="uacc_ext_driving_licence" tabindex="34" class="form-control" placeholder="Driving Licence No" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_driving_licence'); ?>
                                    </div>
                                 </div><?php */ ?>
                                 <?php /* ?><div class="form-group">
                                    <label for="uacc_ext_adhaar_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Aadhar Card No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_adhaar_card');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_adhaar_card'];
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_adhaar_card" id="uacc_ext_adhaar_card" class="form-control adhaar-mask" tabindex="35" placeholder="Aadhar Card No" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_adhaar_card'); ?>
                                    </div>
                                    <label for="uacc_ext_passport" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Passport No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_passport');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_passport'];
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_passport" id="uacc_ext_passport" class="form-control" placeholder="Passport No" tabindex="36" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_passport'); ?>
                                    </div>
                                 </div><?php */ ?>
                                 <?php /* ?><div class="form-group">
                                    <label for="uacc_ext_election_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Election Card No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_election_card');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_election_card'];
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_election_card" id="uacc_ext_election_card" class="form-control" placeholder="Election Card No" tabindex="37" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_election_card'); ?>
                                    </div>
                                    <label for="uacc_ext_uan_number" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">UAN No: </label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_uan_number');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['uacc_ext_uan_number'];
                                          
                                          }
                                          ?>
                                       <input type="text" class="form-control" placeholder="UAN No" id="uacc_ext_uan_number" tabindex="38" name="uacc_ext_uan_number" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_uan_number'); ?>
                                    </div>
                                 </div><?php */ ?>
                                 <?php 
                                    $is_verify_profile = $update_data['is_verify_profile'];
                                       if($emp_edit){
                                          $display_checkbox = "none";
                                       }else if($is_verify_profile == 1){
                                          $display_checkbox = "none";
                                       }else{
                                          $display_checkbox = "";
                                       }
                                      ?>     
                                 <!-- <div style="display: <?php echo $display_checkbox; ?>" ><input type="checkbox" id="user_declaration" name="user_declaration" /><span class="profile_declaration_statement">I hereby declare that the information furnished above is true and accurate.</span></div> -->
                              </div>
                           </div>
                            <!--Start Identity Information module (Hidden)-->
                            <div class="panel panel-white" style="display: none;">
                               <div class="panel-heading">
                                  <h4 class="text-semibold panel-title theme-color">
                                     Identity Information 
                                  </h4>
                                  <div class="heading-elements">
                                     <ul class="icons-list">
                                        <li><a data-action="collapse"></a></li>
                                     </ul>
                                  </div>
                               </div>
                                  <div class="panel-body">
                                     <?php 
                                        $ide_error_icon = (!$emp_edit) ? "<span class='required'>*</span>"  : "";
                                      ?>
                                     <div class="form-group">
                                        <label for="uacc_ext_adhaar_card_name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on Aadhar Card:<?= $edit_user_admin_error; ?></label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_adhaar_card_name');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_adhaar_card_name'];
                                              }
 
                                           if($edit_user_admin){  
                                              ?>
                                              <input type="text" name="uacc_ext_adhaar_card_name" id="uacc_ext_adhaar_card_name" class="form-control" tabindex="33" placeholder="Name on Aadhar Card" value="<?php echo $field_value; ?>">
                                              <?php echo form_error('uacc_ext_adhaar_card_name');
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                               ?>
                                        </div>
                                        <label for="uacc_ext_adhaar_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Aadhar Card No:<?= $edit_user_admin_error; ?></label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_adhaar_card');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_adhaar_card'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_adhaar_card" id="uacc_ext_adhaar_card" class="form-control adhaar-mask" tabindex="34" placeholder="Aadhar Card No" value="<?php echo $field_value; ?>">
                                              <?php echo form_error('uacc_ext_adhaar_card'); 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                              ?>
                                        </div>
                                     </div>
                                     <div class="form-group">
                                        <label for="uacc_ext_pan_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on PAN Card:<?= $edit_user_admin_error; ?></label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_pan_name');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_pan_name'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_pan_name" id="uacc_ext_pan_name" class="form-control" tabindex="35" placeholder="Name on PAN Card" value="<?php echo $field_value; ?>">
                                              <?php echo form_error('uacc_ext_pan_name'); 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                           ?>
                                        </div>
                                        <label for="uacc_ext_pan_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">PAN Card No:<?= $edit_user_admin_error; ?></label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_pan_no');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_pan_no'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_pan_no" id="uacc_ext_pan_no" class="form-control pan-mask" tabindex="36" placeholder="PAN Card No" value="<?php echo $field_value; ?>">
                                              <?php echo form_error('uacc_ext_pan_no'); 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                              ?>
                                        </div>
                                     </div>
                                     <div class="form-group">
                                        <label for="uacc_ext_driving_licence_name" id="licence-label" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on Driving Licence:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_driving_licence_name');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_driving_licence_name'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_driving_licence_name" id="uacc_ext_driving_licence_name" tabindex="37" class="form-control" placeholder="Name on Driving Licence" value="<?php echo $field_value; ?>">
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                              ?>
                                        </div>
                                        <label for="uacc_ext_driving_licence" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Driving Licence No:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_driving_licence');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_driving_licence'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_driving_licence" id="uacc_ext_driving_licence" tabindex="38" class="form-control" placeholder="Driving Licence No" value="<?php echo $field_value; ?>">
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                              ?>
                                        </div>
                                     </div>
                                     <div class="form-group">
                                        <label for="uacc_ext_passport_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on Passport:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_passport_name');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_passport_name'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_passport_name" id="uacc_ext_passport_name" class="form-control" placeholder="Name on Passport" tabindex="39" value="<?php echo $field_value; ?>">
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }   
                                              ?>
                                        </div>
                                        <label for="uacc_ext_passport" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Passport No:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_passport');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_passport'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_passport" id="uacc_ext_passport" class="form-control" placeholder="Passport No" tabindex="40" value="<?php echo $field_value; ?>">
                                           <?php }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           } ?>
                                        </div>
                                     </div>
                                     <div class="form-group">
                                        <label for="uacc_ext_election_card_name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on Election Card:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_election_card_name');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_election_card_name'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_election_card_name" id="uacc_ext_election_card_name" class="form-control" placeholder="Name on Election Card" tabindex="41" value="<?php echo $field_value; ?>">
                                           <?php
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }  
                                           ?>
                                        </div>
                                        <label for="uacc_ext_election_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Election Card No:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_election_card');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_election_card'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" name="uacc_ext_election_card" id="uacc_ext_election_card" class="form-control" placeholder="Election Card No" tabindex="42" value="<?php echo $field_value; ?>">
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }
                                              ?>
                                        </div>
                                     </div>
                                     <div class="form-group">
                                        <label for="uacc_ext_uan_number" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">UAN<br/>(Universal Account Number) No: </label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_ext_uan_number');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_ext_uan_number'];
                                              }
 
                                           if($edit_user_admin){   
                                              ?>
                                              <input type="text" class="form-control" placeholder="UAN No" id="uacc_ext_uan_number" tabindex="43" name="uacc_ext_uan_number" value="<?php echo $field_value; ?>">
                                              <label class="uan_note">Notes: if you have PF in previous company, please add UAN No. here</label>
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           } 
                                           ?>
                                        </div>
                                        <label for="uacc_esic_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">ESIC No:</label>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                           <?php
                                              $field_value = NULL;
                                              $temp_value = set_value('uacc_esic_no');
                                              if (isset($temp_value) && !empty($temp_value)) {
                                                 $field_value = $temp_value;
                                              } else {
                                                 $field_value = $profile_data['uacc_esic_no'];
                                              }
 
                                           if($edit_user_admin){  
                                              ?>
                                              <input type="text" name="uacc_esic_no" id="uacc_esic_no" class="form-control" placeholder="ESIC No" tabindex="43" value="<?php echo $field_value; ?>">
                                              <?php 
                                           }else{
                                              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                           }
                                              ?>
                                        </div>
                                     </div>
                                  </div>
                            </div>
                            <!--End Identity Information module-->
                           <!--Start Reporting To module-->
                           <div class="panel panel-white">
                              <div class="panel-heading">
                                 <h4 class="text-semibold panel-title theme-color">
                                    Reporting Employee Detail 
                                 </h4>
                                 <div class="heading-elements">
                                    <ul class="icons-list">
                                       <li><a data-action="collapse"></a></li>
                                    </ul>
                                 </div>
                              </div>
                                 <div class="panel-body">
                                    <div class="form-group">
                                       <label for="uacc_ext_report_to_uacc_fk" style="font-size: 14px; padding-left: 0px;margin-right: 10px;" class="control-label col-lg-1 col-md-1 col-sm-1 col-xs-1 text-nowrap cls-bas-txt">Reporting To:<?= $label_error_span; ?></label>
                                       <?php $disabled = ($emp_edit) ? '' : 'disabled="true"';?>
                                       <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                          <?php 
                                             if($emp_edit){
                                                if ($reports_to_admin != '') {
                                             ?>
                                           SDL Admin
                                          <select name="uacc_ext_report_to_uacc_fk" id="uacc_ext_report_to_uacc_fk" tabindex="44" style="visibility: hidden;">
                                             <option selected value="<?php echo $reports_to_admin; ?>">Admin </option>
                                          </select>
                                          <?php } else {
                                             ?>
                                          <select class="select" tabindex="44" name="uacc_ext_report_to_uacc_fk" id="uacc_ext_report_to_uacc_fk" required="required" <?php echo $disabled; ?>>
                                          <?php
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
                                                         $emp_reporting_to = ucfirst($user_value['first_name']) . ' ' . ucfirst($user_value['last_name']);
                                                      }
                                                      echo "<option " . ((isset($user_group) && intval($user_group) == intval($user_value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user_value['uacc_id'] . "'>" . $user_value['first_name'] . ' ' . $user_value['last_name'] . "</option>";
                                                   }
                                             
                                                }
                                                ?>
                                          </select>
                                          <?php }
                                             }else{
                                          //$user_report_to = getEmpReportingUser($update_data['uacc_ext_report_to_uacc_fk']);
                                          $user_report_to = getEmpReportingUser($profile_user_check_id);
                                          $report_to_name = ucfirst($user_report_to->first_name). " ".ucfirst($user_report_to->last_name);
                                          ?>
                                          <label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo ucwords($report_to_name); ?></b></label>
                                          <?php  }
                                             echo form_error('uacc_ext_report_to_uacc_fk');?>
                                       </div>
                                       <div class = "col-lg-6 col-md-6 col-sm-4 col-xs-4 check_confirmation_btn">
                                          <button class = "btn btn-primary" type="button"  id = "checkConfirmation">View your confirmation</button>
                                       </div>
                                    </div>
                                    <div class="form-group">
                                       <label class="control-label">Employees reporting to you:</label>
                                       <table class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                                          <thead>
                                             <tr>
                                                <th class='text-center'>Sr.No</th>
                                                <th class='text-center'>Employee Name</th>
                                                <th class='text-center'>Designation</th>
                                                <th class='text-center '>Confirmation</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php  
                                             // echo "<pre>";
                                             // print_r($output_data["user_reporting_user_list"]);die;
                                             if (isset($output_data["user_reporting_user_list"]) && !empty($output_data["user_reporting_user_list"]) && count($output_data["user_reporting_user_list"]) > 0) {
                                                $sr_no = 1;
                                                foreach ($output_data["user_reporting_user_list"] as $key => $report_value) {
                                                    // Check if the user has questions
                                                    $is_confirmation_process = !empty($report_value['is_confirmation_process']) && count($report_value['is_confirmation_process']) > 0;
                                                    echo "
                                                    <tr>
                                                        <td class='text-center'>".$sr_no."</td>
                                                        <td class='text-center'>".ucfirst($report_value['first_name'])." ".ucfirst($report_value['last_name'])."</td>
                                                        <td class='text-center'>".ucfirst($report_value['desg_name'])."</td>";
                                            
                                                    // Display hourglass if there are questions
                                                    if ($is_confirmation_process) {
                                                      echo "<td class='text-center theme-color'><i class='icon-hour-glass2' data-popup='tooltip' title='Check confirmation process' data-id='{$report_value['uacc_id']}'></i></td>";
                                                    } elseif ($report_value["uacc_ext_confirmation_date"] != NULL) {
                                                      echo "<td class='text-center theme-color'><i class= 'icon-checkmark4'  data-popup='tooltip' title='View confirmation info' data-id='{$report_value['uacc_id']}'></i></td>";
                                                    }else{
                                                      echo "<td class='text-center theme-color'>__</td>";
                                                    }
                                            
                                                    echo "</tr>";
                                                    $sr_no++;
                                                }
                                            } else {
                                                echo "<tr class='text-center'>
                                                    <td colspan='4'>As of now no any employees reporting to you</td>
                                                </tr>";
                                            }
                                                ?>                                            
                                          </tbody>
                                       </table>
                                    </div>
                                 </div>
                           </div>
                           <!--End reporting to module  -->
                           <?php
                              if ($reports_to_admin != FALSE) {?>
                           <select name="uacc_ext_salary_classes" style="visibility: hidden;" >
                              <option value="<?php echo $update_data['uacc_ext_salary_classes']; ?>" selected>1</option>
                              option
                           </select>
                           <?php } ?>
                     </div>
                  </div>
               </div>
            </div>
      <?php  if(!$emp_edit){ ?>
            <div class="tab-pane" id="colored-justified-empuser-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
                        <div class="panel panel-white">
                           <?php
                           $info_emp_name = $info_joining_date = $info_emp_code = $info_confirmation_date = $info_joining_date = $info_probation_date = "";

                              $info_emp_name = ucfirst($profile_data['first_name'])." ".ucfirst($profile_data['last_name']);

                              if($update_data['uacc_ext_join_date']){
                                 $info_joining_date = strtotime($update_data['uacc_ext_join_date']);
                                 $info_joining_date = date("j<\s\up>S</\s\up>, F Y", $info_joining_date);
                              }
                              if($update_data['emp_id']){
                                 $info_emp_code = $update_data['emp_id'];
                              }
                              if($update_data['uacc_ext_confirmation_date']){
                                 $confirm_date_c = strtotime($update_data['uacc_ext_confirmation_date']);
                                 $info_confirmation_date = date("j<\s\up>S</\s\up>, F Y", $confirm_date_c);
                              }

                              if($update_data['uacc_ext_join_date']){
                                 $join_date_j = strtotime($update_data['uacc_ext_join_date']);
                                 $info_joining_date = date("j<\s\up>S</\s\up>, F Y", $join_date_j);
                              }

                              if($update_data['uacc_ext_probation_date']){
                                 $probation_date_p = strtotime($update_data['uacc_ext_probation_date']);
                                 $info_probation_date = date("j<\s\up>S</\s\up>, F Y", $probation_date_p);
                              }

                              if($update_data['uacc_ext_join_status']){

                                 if($update_data['uacc_ext_join_status'] == 1){
                                    $info_status = "Your current employment status is <span class='emp_info_sp'>Confirm</span> which is converted from Probation
                              on <span class='emp_info_sp'>".$info_confirmation_date.".</span>";

                                 }elseif($update_data['uacc_ext_join_status'] == 2){
                                    if($info_probation_date){
                                       $info_status = "Your current employment status is <span class='emp_info_sp'>On Probation</span> which is converted from Intern on <span class='emp_info_sp'>".$info_probation_date.".</span>.";
                                    }else{
                                       // If admin then no need to show this line
                                       if($is_admin) {
                                          $info_status = "";
                                       } else {
                                          $info_status = "Your current employment status is <span class='emp_info_sp'>On Probation.</span>";
                                       }
                                    }
                                 }elseif($update_data['uacc_ext_join_status'] == 3){
                                    $info_status = "Your current employment status is <span class='emp_info_sp'>Intern.</span>";
                                 }
                              }

                              if($update_data['uacc_ext_designation']){
                                 $deg_list = $update_data['uacc_ext_designation'];   
                                 foreach ($get_designation_list as $desg_key => $desg_value) {
                                    if (isset($deg_list) && intval($deg_list) == intval($desg_value['desg_id'])) {
                                       $info_designation = $desg_value['desg_name'];
                                    }
                                 }
                              }

                              if($update_data['uacc_ext_dept_id']){
                                 $get_dep = get_department_list($update_data['uacc_ext_dept_id']);
                                  $info_dept_name = $get_dep[0]['dept_name'];
                              }
                             ?> 
                              <div class="panel-body info-emp-data">
                                 <p class="emp_info_p" id="emp_info_p">Hi, <span class="emp_info_sp"><?php echo $info_emp_name;  ?></span><br/> 
                                     you have joined SDL on <span class="emp_info_sp"><?php echo $info_joining_date; ?></span>. Your Employee code is <span class="emp_info_sp"><?php echo $info_emp_code;  ?></span>.
                                    <br/>
                                    Your current designation is <span class="emp_info_sp"><?php echo $info_designation; ?>.</span> You are assigned to <span class="emp_info_sp"><?php echo $info_dept_name; ?></span> department 
                                    <?php if(!$is_admin) { ?>
                                    and your reporting manager is 
                                    <?php } ?>
                                    <span class="emp_info_sp"><?php echo $report_to_name; ?></span>
                                    <br/> 
                                    <?php echo $info_status; ?> 
                                 </p>
                              <!-- <p class="emp_info_p self_res_p" id="emp_info_p">We do not find your resignation date in system. 
                                 <button type="button" data-toggle="modal" data-target="#modal_resign" data-backdrop="static" data-keyboard="false" data-popup="tooltip" class="btn btn-primary resi_btn">Apply Resignation</button>
                              </p> -->
                           </div>
                        </div>
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Offer Information
                              </h4>
                           </div>
                              <?php 
                              $info_offer_letter_date = $info_doc_sub_date = "";

                              if( isset($profile_data['offer_letter_date']) && !empty($profile_data['offer_letter_date'])){
                                 $offer_letter_date = strtotime($profile_data['offer_letter_date']);
                                 $info_offer_letter_date = date("j<\s\up>S</\s\up>, F Y", $offer_letter_date);
                              }   

                              $info_document_needed = ($profile_data['document_needed']) ? $profile_data['document_needed'] : "";
                              $info_document = ($profile_data['type_of_document']) ? $profile_data['type_of_document'] : "";

                              $info_offered_salary = ($profile_data['uacc_ext_offered_salary']) ? "<span class='ind-rup-span'>$</span> ".$profile_data['uacc_ext_offered_salary'] : "";

                              if($profile_data['document_submitted_date']){
                                 $info_doc_sub_date = strtotime($profile_data['document_submitted_date']);
                                 $info_doc_sub_date = date("j<\s\up>S</\s\up>, F Y", $info_doc_sub_date);
                              }

                              $doc_return_after = ($profile_data['doc_return_after']) ? $profile_data['doc_return_after'] : "";

                              $vmonthData = ($profile_data['vmonth']) ? $profile_data['vmonth'] : "0";
                              $vyearData = ($profile_data['vyear']) ? $profile_data['vyear'] : "0";

                              if($doc_return_after == 1){
                                 $info_doc_return = strtotime($profile_data['committed_doc_return_date']);
                                 $info_doc_return = date("j<\s\up>S</\s\up>, F Y", $info_doc_return);
                              }elseif($doc_return_after == 0){
                                 $info_doc_return = "On Probation Completion";
                              }else{
                                 $info_doc_return = "";
                              } 
                              ?>
                              <div class="panel-body info-emp-data">
                              <p class="emp_info_p" id="emp_info_p">We both decided to work together and you have accepted the offer on <span class="emp_info_sp"><?php echo $info_offer_letter_date; ?></span> with <span class="emp_info_sp"><?php echo $info_offered_salary; ?></span> salary per month.<br/> 

                              <?php if($info_document_needed){  ?>   
                                 You have submitted <span class="emp_info_sp"><?php echo $info_document; ?></span> document on <span class="emp_info_sp"><?php echo $info_doc_sub_date ?>.</span></p>
                              <?php }  ?>  
                              
                              <?php if($vmonthData || $vyearData){ ?>
                                 <p class="emp_info_p" id="emp_info_p"> At time of HR interview, you have given verbal commitment to stay with organization for at-least <span class="emp_info_sp"> <?php echo $vyearData." year"; ?> and <?php echo $vmonthData." month."; ?> </span> </p>. 
                             <?php } ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
      <?php }  ?>
      <?php if($emp_edit){ ?>      
            <div class="tab-pane" id="colored-justified-empedi-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Employment Informations
                              </h4>
                              <div class="heading-elements">
                                 <ul class="icons-list">
                                    <li><a data-action="collapse"></a></li>
                                 </ul>
                              </div>
                           </div>
                           <div class="panel-body">
                              <div class="form-group">
                                 <label for="emp_id" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Emp Code:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('emp_id');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $update_data['emp_id'];
                                       }
                                       ?>
                                    <?php    if($emp_edit){ ?>
                                    <input type="text"  <?php echo ($is_admin) ? '' : 'disabled'; ?> class="form-control" placeholder="Ex: EMP-87458745" id="emp_id" required="required" name="emp_id" tabindex="1" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php echo form_error('emp_id'); ?>
                                    <?php    }else{
                                       echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }  ?>          
                                 </div>
                                 <label for="uacc_ext_join_date" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Joining Date:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_join_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $update_data['uacc_ext_join_date'];
                                          $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                          $field_value = $field_value->format("d-m-Y");
                                       }?>
                                    <?php if($is_admin){ ?>
                                    <input type="text" class="form-control" id="uacc_ext_join_date" name="uacc_ext_join_date" placeholder="Joining Date" required="required" value="<?php echo $field_value; ?>" autocomplete="off" tabindex="2" <?php echo ($is_admin) ? '' : 'readonly'; ?>>
                                    <?php }else{
                                       echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }  ?>       
                                    <?php echo form_error('uacc_ext_join_date'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                    <label for="uacc_ext_dept_id" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Department:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php $disabled = ($emp_edit) ? '' : 'disabled="true"';?>
                                       <?php if($emp_edit){ ?>                               
                                       <select class="select" data-placeholder="Choose a Department" name="uacc_ext_dept_id" id="uacc_ext_dept_id" required="required" tabindex="6" >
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
                                                echo "<option " . ((isset($uacc_ext_dept_id) && intval($uacc_ext_dept_id) == intval($value['dept_id'])) ? "selected='selected'" : "") . "value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
                                             }
                                          }
                                          ?>
                                       </select>
                                       <?php  }else {
                                              $get_dep = get_department_list($update_data['uacc_ext_dept_id']);
                                              $field_value = $get_dep[0]['dept_name'];   
                                         ?>
                                       <label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                       <?php  } ?>
                                       <?php echo form_error('uacc_ext_dept_id'); ?>
                                    </div>
                              </div>
                              <?php
                                 $training_val = $probation_val = $confirm_val = array();
                                 $get_uacc_ext_start_training_date = $update_data['uacc_ext_start_training_date'];
                                 $get_uacc_ext_end_training_date = $update_data['uacc_ext_end_training_date'];
                                 $get_start_prob_date = $update_data['uacc_ext_probation_date'];
                                 $get_end_prob_date = $update_data['uacc_ext_probation_end_date'];
                                 $get_uacc_ext_confirmation_date = $update_data['uacc_ext_confirmation_date'];

                                 if(!empty($get_uacc_ext_start_training_date) && !empty($get_uacc_ext_end_training_date)){
                                    if($get_uacc_ext_start_training_date){
                                       $start_training_date = new DateTime($get_uacc_ext_start_training_date);
                                       $start_training_date = $start_training_date->format("j<\s\up>S</\s\up> M Y");
                                    }
                                    if($get_uacc_ext_end_training_date){
                                       $end_training_date = new DateTime($get_uacc_ext_end_training_date);
                                       $end_training_date = $end_training_date->format("j<\s\up>S</\s\up> M Y");
                                    }

                                    $training_val = array(
                                       "status_title" => "Intern",
                                       "status_start_date" => $start_training_date,
                                       "status_end_date" => $end_training_date,
                                    );
                                    array_push($empStatusInfoArray,$training_val);
                                 }

                                 if(!empty($get_start_prob_date) && !empty($get_end_prob_date)){
                                    if($get_start_prob_date){
                                       $display_start_prob_date = new DateTime($get_start_prob_date);
                                       $start_prob_date = $display_start_prob_date->format("j<\s\up>S</\s\up> M Y");
                                    }
                                    if($get_end_prob_date){
                                       $display_end_prob_date = new DateTime($get_end_prob_date);
                                       $end_prob_date = $display_end_prob_date->format("j<\s\up>S</\s\up> M Y");
                                    }

                                    $probation_val = array(
                                       "status_title" => "On Probation",
                                       "status_start_date" => $start_prob_date,
                                       "status_end_date" => $end_prob_date,
                                    );
                                    array_push($empStatusInfoArray,$probation_val);
                                 }

                                 if(!empty($get_uacc_ext_confirmation_date)){
                                    $display_uacc_ext_confirmation_date = new DateTime($get_uacc_ext_confirmation_date);
                                    $start_confirmation_date = $display_uacc_ext_confirmation_date->format("j<\s\up>S</\s\up> M Y");

                                    $confirm_val = array(
                                       "status_title" => "Confirmation",
                                       "status_start_date" => $start_confirmation_date,
                                       "status_end_date" => "",
                                    );
                                    array_push($empStatusInfoArray,$confirm_val);
                                 }
                              ?>
                                 <div class="row emp-status-container-div emp-status-group">
                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                                             <label for="uacc_ext_join_status" class="control-label right-label col-lg-3 col-md-4 col-sm-4 col-xs-4">Status:<span class="required">*</span></label>
                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                <?php $disabled = ($emp_edit) ? '' : 'disabled="true"';?>
                                                <?php  if($emp_edit){ ?>
                                                <select name="uacc_ext_join_status" tabindex="3" type="text"  class="select" id="uacc_ext_join_status"  placeholder="Status" >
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
                                                            echo "<option " . ((intval($value['key']) == 2) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                         } else {
                                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                                         }
                                                      }
                                                   }
                                                   ?>
                                                </select>
                                                <?php }else{?>
                                                <select name="uacc_ext_join_status" tabindex="5" type="text" class="" id="uacc_ext_join_status" disabled="" placeholder="Status" style="display: none;">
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
                                                <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                                <?php } ?>                                   
                                                <?php echo form_error('uacc_ext_join_status'); ?>
                                             </div>
                                          </div>
                                          <?php if(!$is_confirmed){?>
                                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                <button class="btn btn-primary confirmation_btn" type="button"  data-bs-toggle="modal" data-bs-target="#confirmationModal">Confirmation process</button>
                                           </div>    
                                           <?php } ?> 
                                       </div>
                                       <div class="form-group">
                                             <div class="probation_leave_cls" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 2  ? 'block' : 'none')?>">

                                                <div class="probation_date_cls" style="display: <?=( isset($update_data['uacc_ext_probation_date']) && !empty($update_data['uacc_ext_probation_date'])  ? 'block' : 'none')?>">
                                                   <label for="uacc_ext_probation_date" class="control-label col-lg-2 col-md-4 col-sm-4 col-xs-4">Probation Date:<span class="required">*</span></label>
                                                   <div class="col-lg-4 col-md-8 col-sm-8 col-xs-8">
                                                      <?php
                                                      $field_value = NULL;
                                                      $temp_value = set_value('uacc_ext_probation_date');
                                                      if (isset($temp_value) && !empty($temp_value)) {
                                                         $field_value = $temp_value;
                                                      } else {
                                                         if ($is_update) {
                                                            if (isset($update_data['uacc_ext_probation_date']) && !empty($update_data['uacc_ext_probation_date'])) {
                                                               $uacc_ext_probation_date = new DateTime($update_data['uacc_ext_probation_date']);
                                                               $field_value = $uacc_ext_probation_date->format("d/m/Y");
                                                            }
                                                         }
                                                      }
                                                      ?>
                                                      <?php  if($emp_edit){ ?>
                                                      <input type="text" tabindex="6" name="uacc_ext_probation_date" id="uacc_ext_probation_date" class="form-control" placeholder="Probation Date" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                                      <?php echo form_error('uacc_ext_probation_date');
                                                         }else{
                                                            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                                         }  ?>
                                                   </div>
                                                </div>   
                                             </div>
                                             <div class="confirmationDateDiv" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 1 ? 'block' : 'none')?>">
                                                <?php
                                                   $field_value = NULL;
                                                   $temp_value = set_value('uacc_ext_confirmation_date');
                                                   if (isset($temp_value) && !empty($temp_value)) {
                                                      $field_value = $temp_value;
                                                   } else {
                                                      if ($is_update) {
                                                         if (isset($update_data['uacc_ext_confirmation_date']) && !empty($update_data['uacc_ext_confirmation_date'])) {
                                                            $uacc_ext_confirmation_date = new DateTime($update_data['uacc_ext_confirmation_date']);
                                                            $field_value = $uacc_ext_confirmation_date->format("d/m/Y");
                                                         }
                                                      }
                                                   }
                                                   ?>
                                                <label class="control-label text-nowrap col-lg-2 col-md-4 col-sm-4 col-xs-4" for="uacc_ext_confirmation_date">Confirmation Date:<span class="required">*</span></label>
                                                <div class="col-lg-4 col-md-8 col-sm-8 col-xs-8">
                                                   <?php if ($emp_edit): ?>
                                                   <input value="<?php echo $field_value; ?>" id="uacc_ext_confirmation_date" name="uacc_ext_confirmation_date" type="text" placeholder="Confirmation Date" class="form-control" <?php echo ($emp_edit) ? '' : 'readonly'; ?> autocomplete="off" tabindex="5">
                                                   <div class="calc_days1"></div>
                                                   <?php echo form_error('uacc_ext_confirmation_date'); ?>
                                                   <?php else: ?>
                                                   <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                                   <?php endif;?>   
                                                </div>
                                             </div>
                                       </div>
                                       <div class="form-group">
                                          <div class="probation_leave_cls" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 2  ? 'block' : 'none')?>">
                                             <label for="probation_leave" class="control-label text-nowrap col-lg-2 col-md-4 col-sm-4 col-xs-4"> No of Probation Leave:<span class="required">*</span></label>
                                             <div class="col-lg-4 col-md-8 col-sm-8 col-xs-8">
                                                   <?php
                                                      $field_value = NULL;
                                                      $temp_value = set_value('probation_leave');
                                                      if (isset($temp_value) && !empty($temp_value)) {
                                                         $field_value = $temp_value;
                                                      } else {
                                                         $field_value = (isset($update_data['probation_leave']) ? $update_data['probation_leave'] : '');
                                                      }
                                                      ?>
                                                   <?php  if($emp_edit){ ?>
                                                   <input type="text" tabindex="6" name="probation_leave" id="probation_leave" class="form-control" placeholder="Probation Leave" onkeypress="return isNumberCheck(event,'num_probation_leave')"  value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                                   <?php echo form_error('probation_leave');
                                                      }else{
                                                         echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                                      }  ?>
                                             </div>
                                          </div>
                                          <div class="intern_leave_cls" style="display: <?=(isset($user_group) && !empty($user_group) && $user_group == 3  ? 'block' : 'none')?>">
                                             <label for="intern_leave" class="control-label text-nowrap col-lg-2 col-md-4 col-sm-4 col-xs-4"> No of Internship Leave:<span class="required">*</span></label>
                                             <div class="col-lg-4 col-md-8 col-sm-8 col-xs-8">
                                                   <?php
                                                      $field_value = NULL;
                                                      $temp_value = set_value('intern_leave');
                                                      if (isset($temp_value) && !empty($temp_value)) {
                                                         $field_value = $temp_value;
                                                      } else {
                                                         $field_value = (isset($update_data['intern_leave']) ? $update_data['intern_leave'] : '');
                                                      }
                                                      ?>
                                                   <?php  if($emp_edit){ ?>
                                                   <input type="text" tabindex="6" name="intern_leave" id="intern_leave" class="form-control" placeholder="Internship Leave" onkeypress="return isNumberCheck(event,'num_intern_leave')"  value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                                   <?php echo form_error('intern_leave');
                                                      }else{
                                                         echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                                      }  ?>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                       <?php if(!empty($empStatusInfoArray) && count($empStatusInfoArray) > intval(0)){  ?>
                                          <div class="">
                                             <table class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
                                                <thead>
                                                   <tr>
                                                      <th class="text-center" style="padding: 0px;">Sr#</th>
                                                      <th class="text-center" style="padding: 0px;">Title</th>
                                                      <th class="text-center" style="padding: 0px;">Start Date</th>
                                                      <th class="text-center">End Date</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
                                                      if(!empty($empStatusInfoArray) && count($empStatusInfoArray) > intval(0)){
                                                         $i = 1;
                                                         foreach ($empStatusInfoArray as $key => $value) {
                                                            echo "<tr>";
                                                            echo "<td style='padding-left:7px;'>".$i."</td>";
                                                            echo "<td>".$value['status_title']."</td>";
                                                            echo "<td>".$value['status_start_date']."</td>";
                                                            echo "<td>".$value['status_end_date']."</td>";
                                                            echo "</tr>";
                                                            $i++;
                                                         }
                                                      }
                                                   ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       <?php } ?>
                                    </div>
                                 </div>
                                 <!-- <div>
                                    click here
                                 </div>  -->
                           </div>
                        </div>
                        <!--Start Designation Detail panel-->
                        <div class="panel panel-white">
                            <div class="panel-heading">
                                <h4 class="text-semibold panel-title theme-color">
                                    Designation Details
                                </h4>
                                <div class="heading-elements">
                                    <ul class="icons-list">
                                        <li><a data-action="collapse"></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                              <div class="form-group">
                                 <?php
                                    $get_design_record = get_designation_list($update_data['uacc_ext_designation']);
                                    $display_design_label = $get_design_record[0]['desg_name'];
                                 ?>
                                  <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" id="current-desig-label">Current Designation:</label>
                                  <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4" id="current-desig-value"><?php echo $display_design_label; ?></label>
                              </div>
                              <div class="form-group">
                                 <label for="uacc_ext_designation" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Upgrade Designation:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php $disabled = ($emp_edit) ? '' : 'disabled="true"';?>
                                       <?php if($emp_edit){ ?>                            
                                       <select class="select" data-placeholder="Choose a Designation" name="uacc_ext_designation" id="uacc_ext_designation" tabindex="5" required="required">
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
                                       <?php }else{ ?>
                                       <select class="" data-placeholder="Choose a Designation" name="uacc_ext_designation" id="uacc_ext_designation" tabindex="5" required="required" style="display: none;">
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
                                       <?php  }  ?>                                                      
                                       <?php echo form_error('uacc_ext_designation'); ?>
                                    </div>
                              </div>
                              <div class="form-group desig-history-lbl-div">
                                 <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-4 desig-history"><a data-id='<?= $user_id ?>' id="desig-his-a" href='javascript:void(0)'><i class='custom-arrow-report desig_arrow icon-arrow-right22'></i></a>Designation History:</label>
                              </div>
                              <div class="form-group append-desig-history"></div>
                            </div>
                        </div>
                        <!--End Designation Detail panel-->
                        <!--Start Offer letter-->
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Offer Letter
                              </h4>
                              <div class="heading-elements">
                                 <ul class="icons-list">
                                    <li><a data-action="collapse"></a></li>
                                 </ul>
                              </div>
                           </div>
                           <div class="panel-body">
                              <div class="form-group">
                                 <label for="uacc_ext_offered_salary" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Offered Salary PM:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_offered_salary');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_offered_salary'];
                                       }
                                       ?>
                                    <?php  if($is_admin){ ?>   
                                    <input type="text" name="uacc_ext_offered_salary" id="uacc_ext_offered_salary" class="form-control" placeholder="Offered salary PM" tabindex="6" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_offered_salary');
                                       }else{
                                          echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }
                                    ?>

                                 </div>
                                 <label for="offer_letter_date" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Offer Letter Date:</label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('offer_letter_date');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['offer_letter_date'])){
                                                $field_value = $profile_data['offer_letter_date'];
                                                $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                                $field_value = $field_value->format('d-m-Y');
                                             }else{
                                                $field_value = "";   
                                             }
                                          }
                                          ?>
                                       <?php  if($is_admin){ ?>   
                                       <input type="text" name="offer_letter_date" id="offer_letter_date" class="form-control" tabindex="7" placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('offer_letter_date'); 
                                       }else{
                                          echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                       }
                                       ?>
                                    </div>
                              </div>      
                              <div class="form-group">
                                 <label for="document_needed" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Document / Cheque Taken:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('document_needed');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['document_needed']) && isset($profile_data['document_needed']) && ($profile_data['document_needed'] == "1") ){
                                                $field_value = "1";
                                             }else if($profile_data['document_needed'] == "0"){
                                                $field_value = "0";
                                             }else{
                                                $field_value = NULL;
                                             }
                                          }
                                          ?>
                                       <?php  if($is_admin){ ?>   
                                       <div class="col-md-4 col-sm-4 col-xs-4">
                                          <input type="radio" tabindex="46" <?php echo ($field_value == "1")?'checked':'' ?> name="document_needed" id="document_needed"  class="styled1" value="1"> <span class="convText">Yes </span>
                                       </div>
                                       <div class="col-md-4 col-sm-4 col-xs-4">
                                          <input type="radio"  <?php echo ($field_value == "0")?'checked':'' ?> name="document_needed" tabindex="8" id="document_needed" class="styled1" value="0"><span class="convText"> No </span>
                                       </div>
                                    <?php  }else{ ?>
                                       <div style="display: none;">
                                          <div class="col-md-4 col-sm-4 col-xs-4">
                                             <input type="radio" tabindex="46" <?php echo ($field_value == "1")?'checked':'' ?> name="document_needed" id="document_needed"  class="styled1" value="1"> <span class="convText">Yes </span>
                                          </div>
                                          <div class="col-md-4 col-sm-4 col-xs-4">
                                             <input type="radio"  <?php echo ($field_value == "0")?'checked':'' ?> name="document_needed" tabindex="8" id="document_needed" class="styled1" value="0"><span class="convText"> No </span>
                                          </div>
                                       </div>
                                       <?php 
                                       if($field_value == 1){
                                          $value = "Yes";
                                       }elseif($field_value == 0){
                                          $value = "No";
                                       }else{
                                          $value = "";
                                       } 
                                       ?>
                                       <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $value; ?></b></label>
                                    <?php } ?>
                                    </div>
                                 </div>
                                 <div class="form-group document_require" style="display:none;">
                                    <label for="document_submitted_date" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Document/ Cheque Submitted Date:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('document_submitted_date');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['document_submitted_date']) && isset($profile_data['document_submitted_date']) ){
                                                $field_value = $profile_data['document_submitted_date'];
                                                $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                                $field_value = $field_value->format('d-m-Y');
                                             }else{
                                                $field_value = "";
                                             }
                                          }
                                          ?>
                                       <?php if ($is_admin): ?>
                                       <input type="text"  name="document_submitted_date" id="document_submitted_date" placeholder="DD-MM-YYYY" class="form-control"  placeholder="Document / Cheque Submitted Date" tabindex="9" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('document_submitted_date'); ?>
                                       <?php else: ?>
                                       <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                       <?php endif;?>
                                    </div>
                                    <label for="type_of_document" class="control-label text-nowrap col-lg-3 col-md-3 col-sm- col-xs-3 right-label">Document / Cheque Detail:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm- col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('type_of_document');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = $profile_data['type_of_document'];
                                          }
                                          ?>
                                       <?php if ($is_admin): ?>
                                       <input type="text"  id="type_of_document" name="type_of_document"  class="form-control" placeholder="Document / Cheque Detail" tabindex="10" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('type_of_document'); ?>
                                       <?php else: ?>
                                       <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                       <?php endif;?>
                                    </div>
                                 </div>
                                 <div class="form-group document_require" style="display:none;">
                                 <label for="doc_return_after" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Committed document / Cheque return:<span class="required">*</span></label>
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('doc_return_after');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['doc_return_after']) && isset($profile_data['doc_return_after']) && ($profile_data['doc_return_after'] == "1") ){
                                                $field_value =    "1";
                                             }else if($profile_data['doc_return_after'] == "0"){
                                                $field_value =    "0";
                                             }else{
                                                $field_value =    NULL;
                                             }
                                          }
                                          ?>
  
                                       <div class="col-md-3 col-sm-3 col-xs-3 com-doc-lbl">
                                       <?php if ($is_admin): ?>    
                                          <input type="radio" style="margin-bottom: 4px;" tabindex="46" <?php echo ($field_value == "0")?'checked':'' ?> name="doc_return_after" id="doc_return_after"  class="styled1" value="0"> <span class="convText">On Probation Completion </span><br/>
                                          <input type="radio"  <?php echo ($field_value == "1")?'checked':'' ?> name="doc_return_after" tabindex="11" id="doc_return_after" class="styled1" value="1"><span class="convText"> Any Date </span>
                                       <?php else: ?>
                                        <div style="display: none;">
                                           <div class="com-doc-lbl">
                                             <input type="radio" style="margin-bottom: 4px;" tabindex="46" <?php echo ($field_value == "0")?'checked':'' ?> name="doc_return_after" id="doc_return_after"  class="styled1" value="0"> <span class="convText">On Probation Completion </span>
                                             <input type="radio"  <?php echo ($field_value == "1")?'checked':'' ?> name="doc_return_after" tabindex="11" id="doc_return_after" class="styled1" value="1"><span class="convText"> Any Date </span>
                                          </div>
                                        </div>
                                        <?php
                                          if($field_value == 1){
                                             $value = "Any Date";
                                          }elseif($field_value == 0){
                                             $value = "On Probation Completion";
                                          }else{
                                             $value = "";
                                          }
                                        ?> 
                                        <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $value; ?></b></label>
                                       <?php endif;?>
                                       </div>
                                    <label for="doc_return_date" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Document / Cheque Return Date:</label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('doc_return_date');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['doc_return_date']) && isset($profile_data['doc_return_date']) ){
                                                $field_value = $profile_data['doc_return_date'];
                                                $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                                $field_value = $field_value->format('d-m-Y');
                                             }else{
                                                $field_value = "";
                                             }
                                          }
                                          ?>
                                       <?php 
                                       //if ($emp_edit && ($is_admin || empty($field_value))):
                                       if ($emp_edit && ($is_admin || empty($profile_data['doc_return_date']))): ?>   
                                       <input type="text" id="doc_return_date" tabindex="12" name="doc_return_date"  class="form-control" placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('doc_return_date'); ?>
        
                                        <?php else: ?>
                                       <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                       <?php endif;?>

                                    </div>
                                 </div>
                                 <div class="form-group comm_date_div" style="display:none;">
                                    <label for="committed_doc_return_date" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Committed document / Cheque return date:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('committed_doc_return_date');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['committed_doc_return_date']) && isset($profile_data['committed_doc_return_date']) ){
                                                $field_value = $profile_data['committed_doc_return_date'];
                                                $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                                $field_value = $field_value->format('d-m-Y');
                                             }else{
                                                $field_value = "";
                                             }
                                          }
                                          ?>
                                        <?php if ($is_admin): ?>  
                                       <input type="text"  name="committed_doc_return_date" id="committed_doc_return_date" placeholder="DD-MM-YYYY" class="form-control"  placeholder="DD-MM-YYYY" tabindex="13" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('committed_doc_return_date'); ?>
                                       <?php else: ?>
                                       <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $field_value; ?></b></label>
                                       <?php endif;?>
                                    </div>
                                 </div>
                                 
                                 <!-- Offer Letter Commitment given by company -->
                                 <div class="form-group">
                                    <?php if($is_admin): ?>
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <label for="vcommitment" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 right-label">Vartual commitment given to company:<span class="required">*</span></label>
                                          
                                          <?php
                                          $field_value_year = NULL;
                                          $temp_value = set_value('vyear');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value_year = $temp_value;
                                          } else {
                                             $field_value_year = ($profile_data['vyear']) ? $profile_data['vyear'] : "0" ;
                                          }
                                          
                                          $field_value_month = NULL;
                                          $temp_value = set_value('vmonth');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value_month = $temp_value;
                                          } else {
                                             $field_value_month = ($profile_data['vmonth']) ? $profile_data['vmonth'] : "0" ;
                                          }

                                          ?>
                                          <div class="col-md-2 col-sm-2 col-xs-12">
                                             <select class="select" name="vyear" id="vyear" required="required" data-placeholder="Year">
                                                   <option value='' disabled='disabled' selected="selected">Year</option>
                                                      <?php for ($i=0; $i<=11; $i++) {
                                                         echo "<option " . ((isset($field_value_year) && intval($field_value_year) == intval($i)) ? "selected='selected'" : "") . "value='" . $i . "'>" .$i. " Year</option>";
                                                      } ?>
                                             </select>
                                             <?php echo form_error('vyear'); ?>
                                             <div class="vyearerrordiv"> </div>
                                          </div>              
                                          <div class="col-md-2 col-sm-2 col-xs-12">
                                             <select class="select" data-placeholder="Month" name="vmonth" id="vmonth" required="required">
                                             <option value='' disabled='disabled' selected="selected">Month</option>
                                                   <?php for ($i=0; $i<=11; $i++) {
                                                      echo "<option " . ((isset($field_value_month) && intval($field_value_month) == intval($i)) ? "selected='selected'" : "") . "value='" . $i . "'>" .$i. " Month </option>";
                                                    } ?>
                                             </select>
                                             <?php echo form_error('vmonth'); ?>
                                             <div class="vmontherrordiv"> </div>
                                          </div>
                                          
                                       </div>
                                    <?php else: ?>
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                          <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">
                                          <?php
                                             $monthVal = $yearVal = intval(0);
                                             $monthVal = ($profile_data['vmonth']) ? $profile_data['vmonth'] : "0";
                                             $yearVal = ($profile_data['vyear']) ? $profile_data['vyear'] : "0" ;
                                          ?>
                                          </div>
                                          <p class="control-label">Vartual commitment given to company:<span> <b> <?php echo $yearVal; ?> </b> year and  <b> <?php echo $monthVal; ?> </b> month </span> </p>
                                       </div>
                                 <?php endif; ?>
                                 </div>
                                 <!-- End Offer letter vartual commitment given by company -->

                                 <?php if ($emp_edit): ?>   
                                 <div class="form-group">
                                    <label class="control-label offer_note_label" for="offer_note">Note:</label>
                                    <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('offer_note');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             if(!empty($profile_data['offer_note']) && isset($profile_data['offer_note']) ){
                                                $field_value = $profile_data['offer_note'];
                                             }else{
                                                $field_value = "";
                                             }
                                          }
                                          ?>
                                     <textarea style="width: 100%;" id="offer_note" name="offer_note"  type="text" class="form-control tinymce_basic_can_hr" tabindex="14" placeholder="Note"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('offer_note'); ?>
                                 </div>
                                 <?php endif;?>
                           </div>
                        </div>
                        <!--End offer letter module  -->
                     </div>
                  </div>
               </div>
            </div>
      <?php  }  ?>      
            <div class="tab-pane" id="colored-justified-tab2">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel panel-white">
                     <div class="panel-heading">
                        <h4 class="text-semibold panel-title theme-color">
                           Education Qualification
                        </h4>
                     </div>
                     <div class="panel-body qualification">
                        <?php if($edit_user_admin){ ?>
                        <div class="form-group">
                           <?php 
                              if(count($output_data["candidate_qualification"]) > 0){
                                 $add_emp_quli_error_count_value = count($output_data["candidate_qualification"]);
                              }else{
                                 $add_emp_quli_error_count_value = "0";
                              }
                               ?>
                           <input type="text" name="add_emp_quli_error_count" id="add_emp_quli_error_count" class="hidden" value="<?php echo $add_emp_quli_error_count_value; ?>">
                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                              <select class="select" name="course_name" id="course_name" >
                                 <option disabled="true" selected="">Select Qualification/Course/Degree</option>
                                 <option value="SSC">SSC</option>
                                 <option value="HSC">HSC</option>
                                 <option value="Diploma">Diploma</option>
                                 <option value="BE">BE</option>
                                 <option value="ME">ME</option>
                                 <option value="BCA">BCA</option>
                                 <option value="MCA">MCA</option>
                                 <option value="BSC-IT">BSC-IT</option>
                                 <option value="MSC-IT">MSC-IT</option>
                                 <option value="B.com/BSC/BA">B.com/BSC/BA</option>
                                 <option value="M.com/MSC/MA">M.com/MSC/MA</option>
                                 <option value="PHD">PHD</option>
                                 <option value="MBA">MBA</option>
                                 <option value="BBA">BBA</option>
                              </select>
                           </div>
                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                              <input type="text" class="form-control capital-letters_type" name="board_name" id="board_name" placeholder="Board/University/Institute">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <input type="text" class="form-control" name="passing_year" id="passing_year" placeholder="Year" onkeypress="return isNumberCheck(event,'qua_year')">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <input type="text" class="form-control" name="perce" id="perce" placeholder="Percentage" onkeypress="return isNumberCheck(event,'percentage')">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <a  class="btn theme-bg-color btn-labeled add-qua"><b><i class="icon-plus3"></i></b> Add</a>
                           </div>
                        </div>
                        <?php  } ?>
                        <table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
                           <thead>
                              <tr>
                                 <th>Qualification/Course/Degree</th>
                                 <th>Board/University/Institute</th>
                                 <th>Year</th>
                                 <th>Percentage</th>
                                 <?php if($edit_user_admin){ ?>
                                 <th>ACTION</th>
                                 <?php } ?>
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
                                 <?php if($edit_user_admin){ ?>
                                 <td>
                                    <ul class='icons-list'>
                                       <li><i class='icon-bin dlt-qua text-danger font-lg'></i></li>
                                    </ul>
                                 </td>
                                 <?php } ?>
                              </tr>
                              <?php }
                                 }else{
                                    echo "<tr class='text-center' id='not_qua_avail'><td colspan='4'>No any qualification available</td></tr>";
                                 }
                                 ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane work-exp-tab" id="colored-justified-tab3">
               <!-- <fieldset class="scheduler-border"> -->
               <!-- <legend class="scheduler-border">Group Name</legend> -->
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel panel-white">
                     <div class="panel-heading">
                        <h4 class="text-semibold panel-title theme-color">
                           Work Experience
                        </h4>
                     </div>
                     <div class="panel-body">
                        <?php
                           $ex_year = 0;
                           $ex_month = 0;
                           $ex_year = $output_data['profile_data']['user_accounts']['uacc_ext_user_exp_year'];
                           $ex_month = $output_data['profile_data']['user_accounts']['uacc_ext_user_exp_month'];
                           
                           if($ex_year == 0  &&  $ex_month == 0 ){
                              $work_exp_error_count_record = 1;
                           }else{
                              if(count($output_data["candidate_work_exp"]) > 0){
                                 $work_exp_error_count_record = count($output_data["candidate_work_exp"]);
                              }else{
                                 $work_exp_error_count_record = "0";
                              }
                           }
                           
                           ?>

                        <?php 
                        $exp_table_span = "4";
                           if($edit_user_admin){
                              $exp_table_span = "5";
                         ?>   
                        <div class="form-group">
                           <input type="text" name="work_exp_error_count_record" id="work_exp_error_count_record" class="hidden" value="<?php echo $work_exp_error_count_record; ?>">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="1" name="comapny" id="comapny" placeholder="Company">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="2" name="designation" id="designation" placeholder="Designation">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="3" name="salary" id="salary" placeholder="Salary per annum" onkeypress="return isNumberCheck(event,'salary')">
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control daterange-basic" tabindex="4" name="exp_period" id="exp_period" placeholder="From-To">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" name="reason" tabindex="5" id="reason" placeholder="Reason For Leave">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="6" name="company_contact_details" id="company_contact_details" placeholder="Company Contact Details">
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="7" name="hr_email_id" id="hr_email_id" placeholder="HR Email ID">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="8" name="reporting_manager_name_id" id="reporting_manager_name_id" placeholder="Reporting Manager Name and EmailID">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <a tabindex="9" class="btn theme-bg-color btn-labeled add-we"><b><i class="icon-plus3"></i></b> Add</a>
                           </div>
                        </div>
                        <?php } ?>
                        <table id="all_user_list" class="table table-striped table-bordered table-responsive we-qu-table" cellspacing="0" width="100%">
                           <thead>
                              <tr class="we-qu-table-th">
                                 <th width="5%"></th>
                                 <th>Company Name<br/>(job title)</th>
                                 <th width="15%;">Salary Per Annum</th>
                                 <th>From To</th>
                                 <?php if($edit_user_admin){ ?>
                                 <th width="10%">ACTION</th>
                                 <?php } ?>
                              </tr>
                           </thead>
                           <tbody class="table-we">
                              <?php
                                 if (isset($output_data, $output_data["candidate_work_exp"]) && !empty($output_data["candidate_work_exp"]) && count($output_data["candidate_work_exp"]) > 0) {
                                    foreach ($output_data["candidate_work_exp"] as $key => $value) {
                                       ?>
                              <tr data-id="<?php echo $value['exp_id'] ?>" class="emp_user_tr_cls" id="ex_tr_<?php echo $value['exp_id'] ?>">
                                 <td><a  data-id='<?php echo $value['exp_id'] ?>' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22 exp-a-icon'></i></a></td>
                                 <td><?php echo $value['company']. "<br/>".$value['designation']; ?></td>
                                 <td><?php echo "$ ". $value['salary']; ?></td>
                                 <td>
                                 <?php 
                                 if($value['exp_period']){
                                    $date_explode = explode(" ",$value['exp_period']);                                            
                                    $start_date = strtotime($date_explode[0]);
                                    $from_date = date("d-M-Y", $start_date);
                                    $end_date = strtotime($date_explode[2]);
                                    $to_date = date("d-M-Y", $end_date);
                                    echo $from_date." to ".$to_date; 
                                  }  
                                 ?></td>
                                 <?php if($edit_user_admin){ ?>
                                 <td>
                                    <ul class='icons-list text-center'>
                                       <li><i class='icon-bin dlt-we text-danger font-lg'></i></li>
                                    </ul>
                                 </td>
                                 <?php } ?>
                              </tr>
                              <tr class="test" id="ex_inner_content_<?php echo $value['exp_id'] ?>" style="display: none;">
                                 <td colspan="<?= $exp_table_span; ?>">
                                    <div class="panel-body">
                                       <p>Company Name:  <b><?php echo $value['company']; ?></b></p>
                                       <p>Designation:  <b><?php echo $value['designation']; ?></b></p>
                                       <p>Salary Per Annum:  <b><?php echo "$ ". $value['salary']; ?></b></p>
                                          <?php 
                                          if($value['exp_period']){
                                             $date_explode = explode(" ",$value['exp_period']);                                             
                                             $start_date = strtotime($date_explode[0]);
                                             $from_date = date("d-M-Y", $start_date);
                                             $end_date = strtotime($date_explode[2]);
                                             $to_date = date("d-M-Y", $end_date);
                                          }
                                          ?>
                                       <p>From To Date:  <b><?php echo $from_date." to ".$to_date; ?></b>
                                       </p>
                                       <p>Reason For Leave:  <b><?php echo $value['reason_for_leave']; ?></b></p>
                                       <p>Company Contact Details:  <b><?php echo $value['company_contact_details']; ?></b></p>
                                       <p>HR Email:  <b><?php echo $value['hr_email_id']; ?></b></p>
                                       <p>Reporting Manager Name and Email:  <b><?php echo $value['reporting_manager_name_id']; ?></b></p>
                                    </div>
                                 </td>
                              </tr>
                              <?php }
                                 }else{
                                    echo "<tr class='emp_user_tr_cls text-center' id='not_exp_avail'><td colspan='".$exp_table_span."'>No any work experience available</td></tr>";
                                 } ?>
                           </tbody>
                        </table>
                        <div style="height: 20px;"></div>
                     </div>
                  </div>
               </div>
               <!-- </fieldset> -->
            </div>
            <?php  /* ?>      
            <div class="tab-pane" id="colored-justified-tab4">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="row">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Openproject
                              </h4>
                           </div>
                           <div class="panel-body">
                              <div class="form-group">
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Username:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_open_project_username');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_open_project_username'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_open_project_username" id="uacc_ext_account_open_project_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php //echo form_error('uacc_ext_account_open_project_username'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Password:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_open_project_password');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_open_project_password'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_open_project_password" id="uacc_ext_account_open_project_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php //echo form_error('uacc_ext_account_open_project_password'); ?>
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
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Username:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_spark_username');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_spark_username'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_spark_username" id="uacc_ext_account_spark_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php //echo form_error('uacc_ext_account_spark_username'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Password:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_spark_password');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_spark_password'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_spark_password" id="uacc_ext_account_spark_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php //echo form_error('uacc_ext_account_spark_password'); ?>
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
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Username:<span class="required">*</span></label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_email_username');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_email_username'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_email_username" id="uacc_ext_account_email_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php echo form_error('uacc_ext_account_email_username'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Password:<span class="required">*</span></label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_email_password');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_email_password'];
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_email_password" id="uacc_ext_account_email_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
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
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Username:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_mentis_username');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_mentis_username'];
                                       
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_mentis_username" id="uacc_ext_account_mentis_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php echo form_error('uacc_ext_account_mentis_username'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label class="control-label col-lg-3 col-md-3 col-sm-6 col-xs-12">Password:</label>
                                 <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_account_mentis_password');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_account_mentis_password'];
                                       
                                       }
                                       
                                       ?>
                                    <input type="text" name="uacc_ext_account_mentis_password" id="uacc_ext_account_mentis_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>" <?php echo ($emp_edit) ? '' : 'readonly'; ?>>
                                    <?php echo form_error('uacc_ext_account_mentis_password'); ?>
                                 </div>
                              </div>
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
                     <div class="panel-body qualification">
                        <div class="form-group">
                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                              <input type="text" class="form-control" name="title" id="title" placeholder="Title">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                              <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Username">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                              <input type="text" class="form-control" name="password" id="password" placeholder="Password">
                           </div>
                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-4">
                              <textarea class="form-control" rows="1" name="description" id="description" placeholder="Description"></textarea>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <a href="JavaScript:Void(0)" class="btn theme-bg-color btn-labeled add-cred"><b><i class="icon-plus3"></i></b> Add</a>
                           </div>
                        </div>
                        <table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
                           <thead>
                              <tr>
                                 <th>Title</th>
                                 <th>Username</th>
                                 <th>Password</th>
                                 <th>Description</th>
                                 <th>ACTION</th>
                              </tr>
                           </thead>
                           <tbody class="table-credentials">
                              <?php
                                 if (isset($output_data, $output_data["candidate_cred"]) && !empty($output_data["candidate_cred"]) && count($output_data["candidate_cred"]) > 0) {
                                    foreach ($output_data["candidate_cred"] as $key => $value) {
                                       ?>
                              <tr data-id="<?php echo $value['id'] ?>">
                                 <td><?php echo $value['title']; ?></td>
                                 <td><?php echo $value['user_name']; ?></td>
                                 <td><?php echo $value['password']; ?></td>
                                 <td><?php echo $value['description']; ?></td>
                                 <td>
                                    <ul class='icons-list'>
                                       <li><i class='icon-bin dlt-cred text-danger font-lg'></i></li>
                                    </ul>
                                 </td>
                              </tr>
                              <?php }
                                 }?>
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="" style="padding: 20px;">
                  </div>
               </div>
            </div>
            <?php */ ?>
            <div class="tab-pane" id="colored-justified-tab5">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel panel-white">
                     <div class="panel-heading">
                        <h4 class="text-semibold panel-title theme-color">
                           Bank Account Information
                        </h4>
                     </div>
                     <?php 
                        if($emp_edit || is_null($user_suspend)){
                           $bank_label_error = '<span class="required">*</span>';
                        }
                        ?>
                     <div class="panel-body">
                        <label class="bank_note" style="padding-left: 2px;">Note: Please make sure bank details are correct as salary get credited into this account till you have salary account open by SDL.</label>
                        <div class="form-group">
                           <label for="uacc_ext_bank_username" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Name As Per Bank Account:<?= $bank_label_error; ?></label>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('uacc_ext_bank_username');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    $field_value = $profile_data['uacc_ext_bank_username'];
                                 }
                                 ?>
                              <?php if($emp_edit || is_null($user_suspend)){ ?>
                              <input type="text" name="uacc_ext_bank_username" id="uacc_ext_bank_username" class="form-control" placeholder="Name As Per Bank Account" required="required" value="<?php echo $field_value; ?>" <?php echo ($emp_edit || is_null($user_suspend)) ? '' : 'readonly'; ?>>
                              <?php }else{
                                 echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                 }  ?> 
                              <?php echo form_error('uacc_ext_bank_username'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_name" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Bank Name:<?= $bank_label_error; ?></label>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('uacc_ext_bank_name');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    $field_value = $profile_data['uacc_ext_bank_name'];
                                 }
                                 ?>
                              <?php if($emp_edit || is_null($user_suspend)){ ?>
                              <input type="text" name="uacc_ext_bank_name" id="uacc_ext_bank_name" class="form-control" placeholder="Bank Name" required="required" value="<?php echo $field_value; ?>" <?php echo ($emp_edit || is_null($user_suspend)) ? '' : 'readonly'; ?>>
                              <?php }else{
                                 echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                 }  ?> 
                              <?php echo form_error('uacc_ext_bank_name'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_branch_name" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Branch Name:<?= $bank_label_error; ?></label>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('uacc_ext_bank_branch_name');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    $field_value = $profile_data['uacc_ext_bank_branch_name'];
                                 }
                                 ?>
                              <?php if($emp_edit || is_null($user_suspend)){ ?>
                              <input type="text" name="uacc_ext_bank_branch_name" id="uacc_ext_bank_branch_name" class="form-control" required="required" placeholder="Branch Name" value="<?php echo $field_value; ?>" <?php echo ($emp_edit || is_null($user_suspend)) ? '' : 'readonly'; ?>>
                              <?php }else{
                                 echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                 }  ?> 
                              <?php echo form_error('uacc_ext_bank_branch_name'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_acc_no" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">A/C No:<?= $bank_label_error; ?></label>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('uacc_ext_bank_acc_no');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    $field_value = $profile_data['uacc_ext_bank_acc_no'];
                                 }
                                 ?>                      
                              <?php if($emp_edit || is_null($user_suspend)){ ?>
                              <input type="text" name="uacc_ext_bank_acc_no" id="uacc_ext_bank_acc_no" class="form-control" placeholder="A/C No" required="required" onkeypress="return isNumberCheck(event,'acc_no')"  value="<?php echo $field_value; ?>" <?php echo ($emp_edit || is_null($user_suspend)) ? '' : 'readonly'; ?>>
                              <?php }else{
                                 echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                 }  ?> 
                              <?php echo form_error('uacc_ext_bank_acc_no'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_isfc_code" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">IFSC Code:<?= $bank_label_error; ?></label>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('uacc_ext_bank_isfc_code');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    $field_value = $profile_data['uacc_ext_bank_isfc_code'];
                                 
                                 }
                                 ?>
                              <?php if($emp_edit || is_null($user_suspend)){ ?>  
                              <input type="text" name="uacc_ext_bank_isfc_code" required="required" id="uacc_ext_bank_isfc_code" class="form-control" placeholder="IFSC Code" value="<?php echo $field_value; ?>" <?php echo ($emp_edit || is_null($user_suspend)) ? '' : 'readonly'; ?>>
                              <?php }else{
                                 echo '<label class="control-label col-lg-6 col-md-6 col-sm-6 col-xs-12"><b>'.$field_value.'</b></label>';
                                 }  ?> 
                              <?php echo form_error('uacc_ext_bank_isfc_code'); ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
<?php /*
            <div class="tab-pane" id="colored-justified-hard-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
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
                              <input
                                 value="<?php echo $field_value; ?>"
                                 id="<?php echo strval($attr_value["aatb_id"]); ?>"
                                 name="<?php echo strval($attr_value["aatb_id"]); ?>"
                                 placeholder=" <?php echo $attr_value["aatb_title"]; ?>"
                                 type="text"
                                 <?php echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? 'required="required"' : NULL); ?>
                                 class="form-control" <?php echo ($emp_edit) ? '' : 'readonly'; ?> />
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
 */ ?>
            <div class="tab-pane" id="colored-justified-doc-tab">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                     <div class="panel panel-white">
                        <div class="panel-heading">
                           <h4 class="text-semibold panel-title theme-color">
                              Documents
                           </h4>
                           <div class="heading-elements">
                              <ul class="icons-list">
                                 <li><a data-action="collapse"></a></li>
                              </ul>
                           </div>
                        </div>
                        <div class="panel-body">
                           <div class="document-page_contain">                        
                           </div>
                        </div>
                     </div>
                     <style>
                        #colored-justified-doc-tab .other-doc-page-contain .emp-ndocs-crumb {
                           margin: 0;
                           padding: 8px 20px 0 !important;
                           display: block;
                           border-bottom: 0 !important;
                           background: transparent;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .emp-ndocs-crumb .breadcrumb {
                           background: transparent;
                           padding: 8px 0;
                           margin: 0;
                        }
                        #colored-justified-doc-tab #emp_ndocs_breadcrumb.doc-all-breadcrumb > li + li:before {
                           content: "/\00a0" !important;
                           padding: 0 5px;
                           color: #ccc;
                        }
                        #colored-justified-doc-tab #emp_ndocs_breadcrumb.doc-all-breadcrumb > li.emp-ndocs-back-li + li:before,
                        #colored-justified-doc-tab #emp_ndocs_breadcrumb.doc-all-breadcrumb > li.main-doc-bred-li:before {
                           content: "" !important;
                           padding: 0 !important;
                        }
                        #colored-justified-doc-tab #emp_ndocs_breadcrumb > li > a {
                           color: #007bffdb;
                        }
                        #colored-justified-doc-tab #emp-ndocs-back .icon-arrow-left8 {
                           font-size: 16px !important;
                        }
                        #colored-justified-doc-tab #emp_ndocs_breadcrumb > li.active {
                           color: #333;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .datatable-header,
                        #colored-justified-doc-tab .other-doc-page-contain .datatable-footer {
                           padding: 15px 20px;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .dataTables_length > label {
                           display: flex;
                           align-items: center;
                           margin: 0;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .dataTables_length > label > span:first-child {
                           float: none;
                           margin: 0 12px 0 0;
                           line-height: 36px;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .dataTables_length .select2-container {
                           width: 80px !important;
                        }
                        #colored-justified-doc-tab .other-doc-page-contain .dataTables_length .select2-choice {
                           height: 36px;
                           line-height: 34px;
                           min-width: 80px;
                           border: 1px solid #ddd;
                           background: #fff;
                           border-radius: 3px;
                        }
                     </style>
                     <div class="panel panel-white">
                        <div class="panel-heading">
                           <h4 class="text-semibold panel-title theme-color">
                              NDocs
                           </h4>
                           <div class="heading-elements">
                              <ul class="icons-list">
                                 <li><a data-action="collapse"></a></li>
                              </ul>
                           </div>
                        </div>
                        <div class="panel-body" style="padding: 0;">
                           <div class="other-doc-page-contain">
                              <div class="breadcrumb-line pass-breadcrumb all-folder-breadcrum emp-ndocs-crumb">
                                 <ul class="breadcrumb doc-all-breadcrumb" id="emp_ndocs_breadcrumb"></ul>
                              </div>
                              <table id="emp_ndocs_list" class="table datatable-basic" cellspacing="0" width="100%">
                                 <thead>
                                    <tr>
                                       <th></th>
                                       <th>Name</th>
                                       <th>Created By</th>
                                       <th>Created Date</th>
                                       <th>Action</th>
                                       <th>Updated Date</th>
                                    </tr>
                                 </thead>
                                 <tbody></tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
            </div>
         <?php  if ($salary_view || $salary_edit || $current_user_id == $profile_user_check_id){ ?>
            <div class="tab-pane" id="colored-justified-usesal-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel" style="padding-bottom: 0px !important; border-bottom: none !important;">
                     <div class="panel-body11" id="general-panel-body">
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Salary Information
                              </h4>
                              <div class="heading-elements">
                                 <ul class="icons-list">
                                    <li><a data-action="collapse"></a></li>
                                 </ul>
                              </div>
                           </div>
                           <div class="panel-body" style="border-bottom: 0px !important;">
                              <?php
                              if($emp_edit){
                                 $ctc_field_div = "col-lg-3 col-md-3 col-sm-3 col-xs-3";
                                 $sal_field_position = "text-right";
                                 $div_next_field = "";
                              }else{
                                 $ctc_field_div = "col-lg-4 col-md-4 col-sm-4 col-xs-4";
                                 $sal_field_position = "text-left";
                                 $div_next_field = 'style="width:17%"';
                              }
                              ?>

                              <div class="form-group" style="margin-bottom: <?php echo (!$emp_edit) ? '0px !important' : ''; ?>">
                                 <?php if($emp_edit){ ?>
                                 <label for="uacc_ext_salary" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Current Salary:<span class="required">*</span></label>
                                 <?php  } ?>
                                    <!-- Start code for dispaly salary based on month date 1 to 10 -->
                                 <div class="<?= $ctc_field_div; ?>">
                                    <?php
                                       $user_ctc_display = "";
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_salary');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_salary'];
                                          $user_ctc_display = $field_value;
                                       }
                                       ?>
                                    <?php
                                       if ($salary_edit && $emp_edit){                                          
                                          if( !empty($output_data["current_appraisal_month_details"])  &&  empty($output_data["credited_salary"]) ){
                                             ?>
                                     <input type="text" name="uacc_ext_salary_tem_performance" id="uacc_ext_salary_tem_performance" class="form-control" tabindex="1" placeholder="Salary" value="<?php echo $output_data["current_appraisal_month_details"]->spap_old_salary; ?>">
                                     <input type="hidden" name="uacc_ext_salary" id="uacc_ext_salary" class="form-control" placeholder="Salary" value="<?php echo $field_value; ?>">
                                    <?php 
                                       }else{
                                       ?>    
                                     <input type="text" name="uacc_ext_salary" tabindex="1" id="uacc_ext_salary" class="form-control" placeholder="Salary" value="<?php echo $field_value; ?>">
                                    <?php    
                                       }
                                       ?> 
                                    <?php echo form_error('uacc_ext_salary'); ?>
                                    <?php }else{ 

                                       if( !empty($output_data["current_appraisal_month_details"])  &&  empty($output_data["credited_salary"]) ){
                                          $user_ctc_display = $output_data["current_appraisal_month_details"]->spap_old_salary;
                                       }else{
                                          $user_ctc_display = $field_value;
                                       }

                                          if($emp_edit){
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$user_ctc_display.'</b></label>';
                                          }else{   
                                             echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left:0px;">Your current salary is <b>$ '.$user_ctc_display.'</b> Per Month</label>';
                                          }
                                     }
                                     ?>
                                 </div>
                                 <?php if( ($salary_edit || $salary_view) && $emp_edit){  ?>
                                 <label for="uacc_ext_salary_classes" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Salary Class:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php if($salary_edit){ ?>
                                       <select class="select" data-placeholder="Choose a class" name="uacc_ext_salary_classes" tabindex="2" id="uacc_ext_salary_classes" required="required">
                                       <?php
                                          if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
                                             $user_group = set_value('uacc_ext_salary_classes');
                                             if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['uacc_ext_salary_classes'] : NULL);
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
                                       <?php echo form_error('uacc_ext_salary_classes'); ?>
                                       <?php }elseif($salary_view){ ?>
                                       <?php
                                          if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
                                             $user_group = set_value('uacc_ext_salary_classes');
                                             if (!isset($user_group) || empty($user_group)) {
                                                $user_group = ($is_update ? $update_data['uacc_ext_salary_classes'] : NULL);
                                             }
                                             foreach ($get_classes_list as $key => $value) {
                                                if ((isset($user_group) && intval($user_group) == intval($value['scls_id']))) {
                                                   echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$value['scls_title'].'</b></label>';
                                                }
                                             }
                                          }
                                          ?>
                                       <?php } ?>
                                    </div>
                                 <?php  } ?>
                              </div>
                              <div class="form-group">
                                 <label for="uacc_ext_next_increment" class="control-label <?= $sal_field_position; ?> col-lg-3 col-md-3 col-sm-3 col-xs-3" <?= $div_next_field; ?>>First Next Increment:<?= $label_error_span; ?></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_next_increment');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_next_increment'];
                                       }
                                       ?>
                                    <?php if ($salary_edit && $emp_edit): ?>
                                    <input type="text" name="uacc_ext_next_increment" id="uacc_ext_next_increment" class="form-control" placeholder="Ex: 1 Year" tabindex="3" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_next_increment'); ?>
                                    <?php else: 
                                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                    ?>
                                    <?php endif;?>
                                 </div>
                                 <label for="uacc_ext_next_increment_date" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">First Next Increment Month:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_next_increment_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $increment_date = $profile_data['uacc_ext_next_increment_date'];
                                          if($increment_date){
                                             $next_increment_date = new DateTime($increment_date);
                                             $field_value = $next_increment_date->format("m-Y");
                                          }
                                       }
                                       ?>
                                    <?php if ($salary_edit && $emp_edit): ?>
                                    <input type="text" name="uacc_ext_next_increment_date" id="uacc_ext_next_increment_date" class="form-control" placeholder="MM-YYYY" tabindex="4" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_next_increment_date'); ?>
                                    <?php else: 
                                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                    ?>
                                    <?php endif;?>
                                 </div>
                              </div>
                           <?php if ( ($salary_edit || $salary_view) && $emp_edit): ?>   
                              <hr>
                              <div class="form-group" >
                                 <label for="uacc_ext_deduction_policy" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Salary Deduction Policy:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $active = '';
                                       if (set_value('uacc_ext_deduction_policy') == 1) {
                                          $active = 'checked';
                                       }
                                       if ($profile_data['uacc_ext_deduction_policy']) {
                                          $active = 'checked';
                                       }
                                       ?>
                                    <label class="switch">
                                    <input type="checkbox" name="uacc_ext_deduction_policy" id="uacc_ext_deduction_policy" value="1" tabindex="5" <?php echo $active; ?> <?=($salary_edit) ? '' : 'disabled'?>>
                                    <span class="slider round"></span>
                                    </label>
                                 </div>
                              </div>
                              <div class="form-group" id="deduction_info">
                                 <label for="uacc_ext_deduction_rate" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Deduction Rate(%):</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_deduction_rate');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_deduction_rate'];
                                       }
                                       ?>
                                    <?php if ($salary_edit): ?>
                                    <input type="text" name="uacc_ext_deduction_rate" id="uacc_ext_deduction_rate" class="form-control" placeholder="Deduction Rate(%)" tabindex="6" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_deduction_rate'); ?>
                                    <?php else: 
                                        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                     endif;?>
                                 </div>
                                 <label for="uacc_ext_deduction_end_date" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Deduction End Date:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_deduction_end_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = $profile_data['uacc_ext_deduction_end_date'];
                                          if (isset($field_value) && !is_null($field_value)) {
                                             $field_value = DateTime::createFromFormat('Y-m-d', $field_value);
                                             $field_value = $field_value->format('m-Y');
                                          }
                                       }
                                       ?>
                                    <?php if ($salary_edit): ?>
                                    <input type="text" name="uacc_ext_deduction_end_date" id="uacc_ext_deduction_end_date" class="form-control" placeholder="Deduction End Date" tabindex="7" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_deduction_end_date'); ?>
                                    <?php else: 
                                        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                     endif;?>
                                 </div>
                              </div>
                              <?php endif;?>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--Start Your Salary Breakdown-->
                  <div class="panel panel-white">
                     <div class="panel-heading">
                        <h4 class="text-semibold panel-title theme-color">
                           Your Salary Breakdown
                        </h4>
                        <div class="heading-elements">
                           <ul class="icons-list">
                              <li><a data-action="collapse"></a></li>
                           </ul>
                        </div>
                     </div>
                        <div class="panel-body">
                           <div class="form-group salary-data-contain">
                              <?php
                              if($user_ctc_display){
                                 $salary_data['uacc_ctc'] = $user_ctc_display;
                                 $salary_data['uacc_salary_classes'] = $update_data['uacc_ext_salary_classes'];
                                 $this->load->view('user/salary_class', $salary_data); 
                              }
                              ?>
                           </div>
                        </div>
                  </div>
                  <!--End Your Salary Breakdown  -->
               </div>
            </div>
         <?php } ?>
         <?php if($is_admin){ ?>   
            <div class="tab-pane" id="colored-justified-ad-user-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
                        <div class="panel panel-white">
                           <div class="panel-heading">
                              <h4 class="text-semibold panel-title theme-color">
                                 Admin Details
                              </h4>
                              <div class="heading-elements">
                                 <ul class="icons-list">
                                    <li><a data-action="collapse"></a></li>
                                 </ul>
                              </div>
                           </div>
                              <div class="panel-body">
                                 <div class="check_list_one">
                                       <div class="check_list">
                                          <label for="allow_to_access_from_any_ip" class="control-label ">Allow to access from any IP:</label>
                                          <div class="admin_checkbox" >
                                             <?php
                                                $active = '';
                                                if (set_value('allow_to_access_from_any_ip') == 1) {
                                                   $active = 'checked';
                                                }
                                                if ($profile_data['allow_to_access_from_any_ip']) {
                                                   $active = 'checked';
                                                }
                                                
                                                ?>
                                             <label class="switch">
                                             <input type="checkbox" name="allow_to_access_from_any_ip" id="allow_to_access_from_any_ip" value="1" tabindex="1" <?php echo $active; ?>>
                                             <span class="slider round"></span>
                                             </label>
                                          </div>
                                       </div>
                                       <div class="check_list">                      
                                             <label for="allow_to_show_snoflakes" class="control-label ">Allow to show my Snowflakes:</label>
                                             <div class="admin_checkbox ">
                                                <?php
                                                   $active = '';
                                                   if (set_value('allow_to_show_snoflakes') == 1) {
                                                      $active = 'checked';
                                                   }
                                                   if ($profile_data['allow_to_show_snoflakes']) {
                                                      $active = 'checked';
                                                   }
                                                   ?>
                                                <label class="switch">
                                                <input type="checkbox" name="allow_to_show_snoflakes" id="allow_to_show_snoflakes" value="1" tabindex="2" <?php echo $active; ?>>
                                                <span class="slider round"></span>
                                                </label>
                                             </div>
                                       </div>
                                       <div class="check_list">
                                          <label for="allow_to_show_time" class="control-label ">Set Department Time As In Time:</label>
                                          <div class="admin_checkbox ">
                                             <?php
                                                $active = '';
                                                if (set_value('allow_to_show_time') == 1) {
                                                   $active = 'checked';
                                                }
                                                if ($profile_data['allow_to_show_time']) {
                                                   $active = 'checked';
                                                }
                                                ?>
                                             <label class="switch">
                                             <input type="checkbox" name="allow_to_show_time" id="allow_to_show_time" value="1" tabindex="2" <?php echo $active; ?>>
                                             <span class="slider round"></span>
                                             </label>
                                          </div>
                                       </div>
                                 </div>
                                 <div class="check_list_two">
                                    <div class="check_list">
                                       <label for="allow_to_firstin_lastout" class="control-label text-left ">Allow to FirstIn - LastOut:</label>
                                          <div class="admin_checkbox ">
                                             <?php
                                                $active = '';
                                                if (set_value('allow_to_firstin_lastout') == 1) {
                                                   $active = 'checked';
                                                }
                                                if ($profile_data['allow_to_firstin_lastout']) {
                                                   $active = 'checked';
                                                }
                                                ?>
                                             <label class="switch">
                                             <input type="checkbox" name="allow_to_firstin_lastout" id="allow_to_firstin_lastout" value="1" tabindex="1" <?php echo $active; ?>>
                                             <span class="slider round"></span>
                                             </label>
                                          </div>
                                    </div>
                                    <div class="check_list">
                                       <label for="allow_pms_leave_deduction" class="control-label text-left ">Set SDL - Leave Deduction :</label>
                                          <div class="admin_checkbox ">
                                             <?php
                                                $active = '';
                                                if (set_value('allow_pms_leave_deduction') == 1) {
                                                   $active = 'checked';
                                                }
                                                if ($profile_data['allow_pms_leave_deduction']) {
                                                   $active = 'checked';
                                                }
                                                ?>
                                             <label class="switch">
                                             <input type="checkbox" name="allow_pms_leave_deduction" id="allow_pms_leave_deduction" value="1" tabindex="1" <?php echo $active; ?>>
                                             <span class="slider round"></span>
                                             </label>
                                          </div>
                                    </div>
                                    <div class="check_list user_role">
                                       <div class= "role_check_list">
                                          <label for="user_group" class="control-label text-left ">Role:<span class="required">*</span></label>
                                          <!-- <a href="" class="btn theme-bg-color btn-labeled send_email_btn" data-toggle="modal" data-target="#priv_email_temp_modal"  data-popup="tooltip"><b><i class="icon-mail5"></i></b>Invite Mail </a> -->
                                          <div class="admin_checkbox_role ">
                                             <?php
                                                if($emp_edit){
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
                                                $disabled = ($emp_edit) ? '' : 'disabled="true"';?>
                                             <div class="multi-select-full">
                                                <select class="multiselect" multiple name="user_group[]" id="user_group" required="required" tabindex="3" >
                                                   <option value="" disabled="disabled">Choose user role</option>
                                                   <?php foreach ($user_group_list as $key => $value) {?>
                                                   <option value="<?=$value['ugrp_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>>
                                                      <?=$value['ugrp_name']?>
                                                   </option>
                                                   <?php }?>
                                                </select>
                                             </div>
                                             <?php }else{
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
                                             <?php } ?>                                      
                                             <?php echo form_error('user_group[]'); ?>
                                          </div>
                                       </div>
                                       <!-- <button class="btn theme-bg-color btn-labeled" id="sendMailButton" style="height: fit-content;"><b><i class="icon-mail5"></i></b>Invite Email</button> -->
                                    </div>
                                 </div>
                                 <div class="check_list_three">
                                    <div class="check_list_mail">
                                       <button class="btn theme-bg-color btn-labeled" id="sendMailButton" style="height: fit-content;"><b><i class="icon-mail5"></i></b>Invite Email</button>  
                                    </div>
                                    </div>
                                 </div>
                           </div>             
                        </div>
                     </div>
                  </div>
               </div>
         <?php }  ?>

            <div class="tab-pane" id="colored-justified-resign-user-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content resign-ver-content">
                  <div class="panel-body resig-panel-body">
                     <div class="res-body-container">
                        <div class="res-heading-btn">
                           <div class="text-right res-btn-contain">  
                           </div>
                        </div>
                        <div class="regisnation-form-contain">
                        </div>
                        <div class="withdraw-form-contain">
                        </div>
                        <div class="approve-list-contain">
                        </div>
                        <div class="resign-approve-form-contain">
                        </div>
                        <div class="wizards-step-contain">
                        </div> 
                        <div class="user-resignation-list">
                        </div>
                     </div>
                  </div>
               </div>
            </div>

<?php /*
      <div class="tab-pane" id="colored-justified-ass-tab">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
               <div class="panel panel-white">
                  <div class="panel-heading">
                     <h4 class="text-semibold panel-title theme-color">
                     Assets Information
                     </h4>
                     <div class="heading-elements">
                        <ul class="icons-list">
                           <li><a data-action="collapse"></a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="panel-body">
                     <div class="assets-page_contain">                        
                     </div>
                  </div>
               </div>

               <!-- Start Previos Assets Contain -->
               <div class="panel panel-white">
                  <div class="panel-heading">
                     <h4 class="text-semibold panel-title theme-color">
                        Previous Assets Information
                     </h4>
                     <div class="heading-elements">
                        <ul class="icons-list">
                           <li><a data-action="collapse"></a></li>
                        </ul>
                     </div>
                  </div>
                     <div class="panel-body assets_previos">
                        <div class="assets_previos_page_contain">
                           
                        </div>
                     </div>
               </div>
               <!-- End Previos Assets Contain -->

            </div>
      </div>
 */ ?>

      
      <!-- Skill Matrix Div Start  --> 
      <div class="tab-pane" id="colored-justified-skill-tab">  
         <div class="isSkillDiv skill-error" id="isSkillDiv">
            <input type="text" class="hidden" id="is_skill_available" name="is_skill_available" value="<?php echo $is_skill_available;?>">
            <input type="text" class="hidden" id="skill_required_no" name="skill_required_no" value="<?php echo $skillRequiredNo; ?>">
         </div>

         <div class="skill-page_contain">
         </div>
      </div>
      <!-- Skill Matrix Div End -->
<?php 
   $user_account_data['user_account_data'] = $update_data;
   $this->load->view('user/emp_inactive_popup', $user_account_data); 
?>
         </div>
         <div class="ln_solid"></div>
         <?php
         //if user is blocked then not allow to access save and cancel button 
         if( ($user_suspend != 1 && !$emp_edit) || $emp_edit ){ ?>
         <div class="static-footer-btn sticky user-edit-div">
            <div class="">
               <button type="submit" class="btn btn-success" name="submit" id="submit">Save</button>
               <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $back; ?>'">Cancel</button>
            </div>
         </div>
         <?php } ?>
      </form>
   </div>
   </div>
</div>
<script type="text/javascript">
	var other_doc_path = "documents/ndocs/";
   var otherDocArray = [];
   var htmlContain = "";
   <?php
      if ($emp_edit) {?>
      var delete_work_exp =  '<?php echo $cnt["url"] . "deleteWorkExp/"; ?>';
      var delete_qualification =  '<?php echo $cnt["url"] . "deleteQualification/"; ?>';
      var add_qualification =  '<?php echo $cnt["url"] . "addQualification"; ?>';
      var add_work_exp =  '<?php echo $cnt["url"] . "addWorkExp"; ?>';
      var add_cred =  '<?php echo $cnt["url"] . "addCredentials"; ?>';
      var delete_cred =  '<?php echo $cnt["url"] . "deleteCredentials/"; ?>';
      var load_resign_form =  '<?php echo $cnt["url"] . "load_resign_form/"; ?>';
      var load_document_page = '<?php echo $cnt["url"] . "load_document_page/"; ?>';
      var load_assets_page = '<?php echo $cnt["url"] . "load_assets_page/"; ?>';
      var load_assets_previos_assets = '<?php echo $cnt["url"] . "load_assets_previos_assets/"; ?>';
      var assign_asset =  '<?php echo $cnt["url"] . "assignAsset"; ?>';
      var load_skill_page = '<?php echo $cnt["url"] . "load_skill_page/"; ?>';
   <?php } else if($user_suspend == intval(0) && !is_null($user_suspend)){ ?>
      var delete_work_exp =  '<?php echo base_url() . "profile_verify/deleteWorkExp"; ?>';
      var delete_qualification =  '<?php echo base_url() . "profile_verify/deleteQualification"; ?>';
      var add_qualification =  '<?php echo base_url() . "profile_verify/addQualification"; ?>';
      var add_work_exp =  '<?php echo base_url() . "profile_verify/addWorkExp"; ?>';
      var add_cred =  '<?php echo base_url() . "profile_verify/addCredentials"; ?>';
      var delete_cred =  '<?php echo base_url() . "profile_verify/deleteCredentials/"; ?>';
      var load_resign_form =  '<?php echo base_url() . "profile/load_resign_form/"; ?>';
      var load_document_page =  '<?php echo base_url() . "profile/load_document_page/"; ?>';
      var load_assets_page =  '<?php echo base_url() . "profile/load_assets_page/"; ?>';
       var load_assets_previos_assets = '<?php echo base_url() . "profile/load_assets_previos_assets/"; ?>';
      var load_skill_page = '<?php echo base_url() . "profile/load_skill_page/"; ?>';      
   <?php } else if($user_suspend == 1 || is_null($user_suspend) ){ ?>
       var delete_work_exp =  '<?php echo base_url() . "profile_verify/deleteWorkExp"; ?>';
      var delete_qualification =  '<?php echo base_url() . "profile_verify/deleteQualification"; ?>';
      var add_qualification =  '<?php echo base_url() . "profile_verify/addQualification"; ?>';
      var add_work_exp =  '<?php echo base_url() . "profile_verify/addWorkExp"; ?>';
      var add_cred =  '<?php echo base_url() . "profile_verify/addCredentials"; ?>';
      var delete_cred =  '<?php echo base_url() . "profile_verify/deleteCredentials/"; ?>';
      var load_resign_form =  '<?php echo base_url() . "profile/load_resign_form/"; ?>';
      var load_document_page =  '<?php echo base_url() . "profile/load_document_page/"; ?>';
      var load_assets_page =  '<?php echo base_url() . "profile/load_assets_page/"; ?>';
      var load_assets_previos_assets = '<?php echo base_url() . "profile/load_assets_previos_assets/"; ?>';
      var load_skill_page = '<?php echo base_url() . "profile_verify/load_skill_page/"; ?>';
   <?php } else if($user_suspend == 0  || is_null($user_suspend)){ ?>
      var delete_work_exp =  '<?php echo base_url() . "profile_verify/deleteWorkExp"; ?>';
      var delete_qualification =  '<?php echo base_url() . "profile_verify/deleteQualification"; ?>';
      var add_qualification =  '<?php echo base_url() . "profile_verify/addQualification"; ?>';
      var add_work_exp =  '<?php echo base_url() . "profile_verify/addWorkExp"; ?>';
      var add_cred =  '<?php echo base_url() . "profile_verify/addCredentials"; ?>';
      var delete_cred =  '<?php echo base_url() . "profile_verify/deleteCredentials/"; ?>';
      var load_resign_form =  '<?php echo base_url() . "profile/load_resign_form/"; ?>';
      var load_document_page =  '<?php echo base_url() . "profile/load_document_page/"; ?>';
      var load_assets_page =  '<?php echo base_url() . "profile/load_assets_page/"; ?>';
      var load_assets_previos_assets = '<?php echo base_url() . "profile/load_assets_previos_assets/"; ?>';
      var load_skill_page = '<?php echo base_url() . "profile_verify/load_skill_page/"; ?>';
   <?php } else if($user_suspend == 1){ ?>   
   <?php } else {?>
      var delete_work_exp =  '<?php echo base_url() . "profile/deleteWorkExp"; ?>';
      var delete_qualification =  '<?php echo base_url() . "profile/deleteQualification"; ?>';
      var add_qualification =  '<?php echo base_url() . "profile/addQualification"; ?>';
      var add_work_exp =  '<?php echo base_url() . "profile/addWorkExp"; ?>';
      var add_cred =  '<?php echo base_url() . "profile/addCredentials"; ?>';
      var delete_cred =  '<?php echo base_url() . "profile/deleteCredentials/"; ?>';
      var load_resign_form =  '<?php echo base_url() . "profile/load_resign_form/"; ?>';
      var load_document_page =  '<?php echo base_url() . "profile/load_document_page/"; ?>';
      var load_assets_page =  '<?php echo base_url() . "profile/load_assets_page/"; ?>';
      var load_assets_previos_assets = '<?php echo base_url() . "profile/load_assets_previos_assets/"; ?>';
      var load_skill_page = '<?php echo base_url() . "profile_verify/load_skill_page/"; ?>';
   <?php }
      ?>

var is_admin = "<?php echo $is_admin; ?>"
var uacc_id = "<?php echo $profile_data['uacc_id']; ?>";
var cand_id =  "<?php echo $profile_data['uacc_cand_id']; ?>";
var resign_approver = "<?php echo $resign_approver; ?>";
var emp_edit = "<?php echo $emp_edit; ?>";
var resign_db_date = "<?php echo $update_data['uacc_ext_resignation_date'];  ?>";
var allow_emp_resign = "<?php echo $allow_emp_resign; ?>";
var current_user_id = "<?php echo $current_user_id; ?>";

var approve_resign_button = null;
var apply_resign_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn res-btn-stp1' id='apply_resig_btn'><b><i class='icon-plus3'></i></b> Apply Resignation</a>";
var withdraw_resign_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='withdraw_resig_btn'><b><i class='icon-plus3'></i></b> Withdraw Resignation</a>";

//clear resignation container div
function clear_resign_div(){
   $(".regisnation-form-contain").empty();
   $('.regisnation-form-contain').html('');
   $(".withdraw-form-contain").empty();
   $('.withdraw-form-contain').html('');
   $(".approve-list-contain").empty();
   $('.approve-list-contain').html('');
   $(".resign-approve-form-contain").empty();
   $('.resign-approve-form-contain').html('');
   $(".wizards-step-contain").empty();
   $('.wizards-step-contain').html('');
   $(".res-btn-contain").empty();
   $('.res-btn-contain').html('');
   $(".resign-backbtn-contain").empty();
   $('.resign-backbtn-contain').html('');
   $(".user-resignation-list").empty();
   $('.user-resignation-list').html('');
   $(".without-notice-contain").empty();
   $('.without-notice-contain').html('');
   //$(".resign-backbtn-contain").empty();
   $(".res-heading-btn").css("border", "0");
}

//Click on resign tab,save button hide and show, when resign tab open save hide else show
$('body').on('click', 'ul.emp-tab-list-side li', function() {
   var uacc_id = "<?php echo $profile_data['uacc_id']; ?>";
   var cand_id =  "<?php echo $profile_data['uacc_cand_id']; ?>";
   var resign_approver = "<?php echo $resign_approver; ?>";
   var emp_edit = "<?php echo $emp_edit; ?>";
   var resign_db_date = "<?php echo $update_data['uacc_ext_resignation_date'];  ?>";
   var allow_emp_resign = "<?php echo $allow_emp_resign; ?>";
   var active_tab = $(this).attr("class");
    if(active_tab == "resign-tab-user" || active_tab ==  "resign-tab-user active"){
      $('.user-edit-div').hide();
      $.when( clear_resign_div() ).done(function() {
         if(allow_emp_resign || !emp_edit){
            var resign_get_para = "click_on_sidebar_ul";
            var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
            $(".res-btn-contain").load(load_resign_form, {'resign_data_pass':pass_para, 'emp_edit':emp_edit});
         }
      });
    }else{
      $('.user-edit-div').show();
    }

      //On document tab click
      if(active_tab == "document-tab-user" || active_tab ==  "document-tab-user active"){
         if((emp_edit && (is_admin || uacc_id != current_user_id) || !emp_edit)){
            $('.user-edit-div').hide();   
            waitingDialog.show('Please Wait...');
            $.when( ).done(function() {
               otherDocArray = [];
               var doc_pass_para = {'uacc_id': uacc_id, 'other_doc_path': other_doc_path}
               otherDocArray.push({name: "NDocs",  slug:  other_doc_path});
               $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
               load_employee_ndocs(uacc_id);
            });
         }
      }

      //on assign asset tab click
      if(active_tab == "asset-tab-user" || active_tab ==  "asset-tab-user active"){
         $('.user-edit-div').hide();
         waitingDialog.show('Please Wait...');
         $.when().done(function() {
            var assetsPara = {'emp_edit':emp_edit,'user_id': uacc_id};
            $(".assets-page_contain").load(load_assets_page, 
            {'assets_para' : assetsPara});

            $(".assets_previos_page_contain").load(load_assets_previos_assets, 
            {'assets_para' : assetsPara});

            waitingDialog.hide();
         });
      }/* else{
         $('.user-edit-div').show();
      } */

      //on skill tab click 
      if(active_tab == "skill-tab-user" || active_tab ==  "skill-tab-user active" || active_tab == "skill-tab-user tab-error"){
         $('.user-edit-div').hide();
         waitingDialog.show('Please Wait...');
         $.when().done(function() {
            var skillPara = {'emp_edit':emp_edit,'user_id': uacc_id}
            $(".skill-page_contain").load(load_skill_page, {'skill_para' : skillPara},function(data, status, jqXGR) { waitingDialog.hide(); });
         });
      }/* else{
         $('.user-edit-div').show();
      } */ //end of tab click
});

var empNdocsSlug = "documents/ndocs/";
var empNdocsTrail = [{slug: "documents/ndocs/", name: "NDocs"}];
var empNdocsTable = null;
function empNdocsCrumbLink(name, index){
   var link = $('<a href="javascript:void(0);" class="emp-ndocs-crumb-link"></a>');
   link.attr('data-index', index);
   link.append('<i class="position-left"></i>');
   link.append(document.createTextNode(name));
   return link;
}
function renderEmpNdocsBreadcrumb(){
   var list = $('#emp_ndocs_breadcrumb');
   if(!list.length){
      return;
   }
   list.empty();
   if(empNdocsTrail.length > 1){
      list.append(
         $('<li class="emp-ndocs-back-li" style="margin-left:10px;"></li>').append(
            '<a class="emp-ndocs-back" id="emp-ndocs-back" href="javascript:void(0);"><i class="icon-arrow-left8"></i></a>'
         )
      );
   }
   $.each(empNdocsTrail, function(index, value){
      if(index === empNdocsTrail.length - 1){
         list.append($('<li class="active"></li>').text(value.name));
      }else{
         list.append($('<li></li>').append(empNdocsCrumbLink(value.name, index)));
      }
   });
}
function load_employee_ndocs(employeeId){
   renderEmpNdocsBreadcrumb();
   if(empNdocsTable){
      empNdocsTable.ajax.reload(function(){
         empNdocsTable.columns.adjust();
      }, false);
      return;
   }
   empNdocsTable = $('#emp_ndocs_list').DataTable({
      responsive: true,
      iDisplayLength: 20,
      processing: true,
      serverSide: true,
      destroy: true,
      order: [[1, "asc"]],
      ajax: {
         url: "<?php echo base_url(); ?>docs/create/page_filter_data/",
         type: "POST",
         data: function(d){
            d.pro_id = employeeId;
            d.pro_slug = empNdocsSlug;
            d.page_type = "other_page";
            d.employee_uacc_id = employeeId;
         }
      },
      language: {
         search: "_INPUT_",
         searchPlaceholder: "Search Name",
         infoFiltered: ""
      },
      columnDefs: [
         {targets: [0, 5], visible: false, orderable: false},
         {targets: [1], orderable: true, className: "text-left"},
         {targets: [2, 3, 4], orderable: false}
      ],
      drawCallback: function(){
         this.api().columns.adjust();
      },
      initComplete: function(){
         var $select = $('#emp_ndocs_list_wrapper .dataTables_length select');
         if($.fn.select2 && $select.length && !$select.hasClass('select2-offscreen')){
            $select.select2({
               minimumResultsForSearch: Infinity,
               width: '80px'
            });
         }
      }
   });
}

$('body').on('click', '#emp_ndocs_list a.main-docs-click', function(e){
   e.preventDefault();
   var href = $(this).attr('href') || '';
   var slugMatch = href.match(/[?&]slug=([^&]+)/);
   if(!slugMatch){
      return;
   }
   empNdocsSlug = decodeURIComponent(slugMatch[1].replace(/\+/g, ' '));
   empNdocsTrail.push({slug: empNdocsSlug, name: $(this).attr('title') || 'NDocs'});
   renderEmpNdocsBreadcrumb();
   if(empNdocsTable){
      empNdocsTable.ajax.reload();
   }
});

function openEmpNdocsCrumb(index){
   if(!(index >= 0 && index < empNdocsTrail.length - 1)){
      return;
   }
   var nextTrail = empNdocsTrail.slice(0, index + 1);
   if(nextTrail[nextTrail.length - 1].slug === empNdocsSlug){
      return;
   }
   empNdocsTrail = nextTrail;
   empNdocsSlug = empNdocsTrail[empNdocsTrail.length - 1].slug;
   renderEmpNdocsBreadcrumb();
   if(empNdocsTable){
      empNdocsTable.ajax.reload();
   }
}

$('body').on('click', '#emp_ndocs_breadcrumb a.emp-ndocs-crumb-link', function(e){
   e.preventDefault();
   openEmpNdocsCrumb(parseInt($(this).attr('data-index'), 10));
});

$('body').on('click', '#emp-ndocs-back', function(e){
   e.preventDefault();
   e.stopPropagation();
   if(empNdocsTrail.length > 1){
      openEmpNdocsCrumb(empNdocsTrail.length - 2);
   }
});
renderEmpNdocsBreadcrumb();

//on other document folder click
$('body').on('click', '.doc-folder-cls', function(){
   var htmlContain = "";
   var getSlug = $(this).attr("data-path");
   var getName = $(this).attr("title");
   var getDataType = $(this).attr("data-type");
   var arrayRes = otherDocArray.filter(function (person) { return person.slug == getSlug });
   if(arrayRes.length == 0){
      otherDocArray.push({name: getName,  slug:  getSlug});
   }
   if(getDataType == "breadcrumb"){
      var getIndex = otherDocArray.findIndex(p => p.slug == getSlug);
      var indexPass = getIndex+1;
      otherDocArray.length=indexPass;
   }
   var docArrayLength = otherDocArray.length;
   if(docArrayLength >= 2){
      var count = 1;
      htmlContain += '<ul class="breadcrumb doc-all-breadcrumb" id="doc_all_bredcrumb">';
      htmlContain += '<li style="margin-left: 10px;"><a class="back-btn-doc" data-type="breadcrumb" href="javascript:void(0);"><i class="icon-arrow-left8"></i></a></li>';
      $.each(otherDocArray, function( index, value ) {
         if(docArrayLength == count){
            htmlContain += '<li class="active">'+value.name+'</li>';
         }else{
            htmlContain += '<li class="main-doc-bred-li"><a href="javascript:void(0);" data-type="breadcrumb" title="'+value.name+'" data-path="'+value.slug+'"" class="doc-folder-cls"><i class="position-left"></i>'+value.name+'</a></li>';
         }
         count++;
      });
      htmlContain += '</ul>';
   }

   waitingDialog.show('Please Wait...');
   var other_doc_path = $(this).attr("data-path");
   var doc_pass_para = {'uacc_id': uacc_id, 'other_doc_path': other_doc_path}
   $(".other-doc-page-contain").load(load_other_document, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { 
      $(".other-doc-main-div").append(htmlContain);
      waitingDialog.hide(); 
   });
});

//Remove last items on back button click
$('body').on('click', '.back-btn-doc', function(){
   var htmlContain = "";
   otherDocArray.splice(-1,1);
   var lastElement = otherDocArray[otherDocArray.length - 1];
   var docArrayLength = otherDocArray.length;
   if(docArrayLength >= 2){
      var count = 1;
      htmlContain += '<ul class="breadcrumb doc-all-breadcrumb" id="doc_all_bredcrumb">';
      htmlContain += '<li style="margin-left: 10px;"><a class="back-btn-doc" data-type="breadcrumb" href="javascript:void(0);"><i class="icon-arrow-left8"></i></a></li>';
      $.each(otherDocArray, function( index, value ) {
         if(docArrayLength == count){
            htmlContain += '<li class="active">'+value.name+'</li>';
         }else{
            htmlContain += '<li class="main-doc-bred-li"><a href="javascript:void(0);" data-type="breadcrumb" title="'+value.name+'" data-path="'+value.slug+'"" class="doc-folder-cls"><i class="position-left"></i>'+value.name+'</a></li>';
         }
         count++;
      });
      htmlContain += '</ul>';
   }
   waitingDialog.show('Please Wait...');
   var doc_pass_para = {'uacc_id': uacc_id, 'other_doc_path': lastElement.slug}
   $(".other-doc-page-contain").load(load_other_document, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { 
      $(".other-doc-main-div").append(htmlContain);
      waitingDialog.hide(); 
   });
});   

//on apply resignation button click
$('body').on('click', '#apply_resig_btn', function(){
   $(this).remove();
   //clear_resign_div();
   $('.user-edit-div').hide();
   $.when( clear_resign_div() ).done(function() {
      if(resign_approver){
         $(".res-btn-contain").append(approve_resign_button);
      }
      $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>Resignation Form</h3>");
      $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
      waitingDialog.show('Please Wait...');
      var resign_get_para = "apply_resign_btn_click";
      var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
      $(".regisnation-form-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
   });
});

//click on cancel button of withdraw form
$('body').on('click', '.withdraw-form-cancel-btn', function(){
   $.when( clear_resign_div() ).done(function() {
       if(resignation_list_count > 1){
         waitingDialog.show('Please Wait...');
         var resign_get_para = "user_resignation_list";
         var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
         $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
       }else{
         waitingDialog.show('Please Wait...');
         $(".res-btn-contain").prepend(withdraw_resign_button);
         $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
        var resign_get_para = "display_wizards_steps";
        var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
        $(".wizards-step-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
      }
   }); 
}); 

var salary_edit = "<?php echo $salary_edit; ?>";
if(salary_edit){
   var salary_report_load = "<?php echo $cnt_url.'get_salary_report'; ?>"
   $(document).on('change','#uacc_ext_salary_classes',function(){
      var uacc_ext_salary_classes = $(this).val();
      var uacc_salary = $("#uacc_ext_salary").val();
      $(".salary-data-contain").empty();
      waitingDialog.show('Please Wait...');
      var send_data = {'uacc_salary': uacc_salary,'uacc_ext_salary_classes': uacc_ext_salary_classes}
      $(".salary-data-contain").load(salary_report_load, {'send_data':send_data}, function(data, status, jqXGR) { waitingDialog.hide(); });
   });

   $(document).on('change blur','#uacc_ext_salary',function(){
      var uacc_salary = $(this).val();
      var uacc_ext_salary_classes = $("#uacc_ext_salary_classes").val();
      $(".salary-data-contain").empty();
      waitingDialog.show('Please Wait...');
      var send_data = {'uacc_salary': uacc_salary,'uacc_ext_salary_classes': uacc_ext_salary_classes}
      $(".salary-data-contain").load(salary_report_load, {'send_data':send_data}, function(data, status, jqXGR) { waitingDialog.hide(); });
   }); 
}
</script>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<!-- <link rel="stylesheet" type="text/css" href=""/> -->
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/employee.js?v=20261204"></script>
<!--script for sweet confirm box-->
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/jquery-confirm.min.css';?>">
<script src="<?php echo base_url() . 'assets/js/jquery-confirm.min.js';?>"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<!--end script-->
<script type="text/javascript">
   $(".switch-status").bootstrapSwitch();
   $('#user_declaration').uniform();

   //if user status is suspend then not allow close error message
   $( document ).ready(function() {
      var user_suspend = "<?php echo $user_suspend; ?>";
      var emp_edit = "<?php echo $emp_edit; ?>";
      if(user_suspend == 1 && !emp_edit ){
         $(".alert.bg-danger .close").remove();
      }
      $("input[name='confirmationOption']").change(function() {
         if ($('#confirm').is(':checked')) {
            // Show confirmation questions
            $('#confirmationQuestions').show();
            $('#probationQuestions').hide();
         } else if ($('#extend').is(':checked')) {
            // Show probation extension questions
            $('#confirmationQuestions').hide();
            $('#probationQuestions').show();
         }
      });
   });
   $(document).ready(function(){
      $(".confirmation_btn").click(function(){
         $("#confirmationModal").modal('show');
         $('#addBtn').hide();
         $('#addBtn2').hide();
      });   
      $('#addConfirmationQuestion').click(function() {
         // Check if there is already a textarea inside #confirmationQuestionList
         $('#addBtn').show();
         $('#saveBtn').hide();
         if ($('#confirmationQuestionList textarea').length === 0) {
            let newTextArea = `
                  <li>
                  <div class="answer-div">
                     <span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span>
                     <textarea class="form-control mt-2" placeholder="Add your new question here..."></textarea>
                     </div>
                 </li>
            `;
            $('#confirmationQuestionList').append(newTextArea);
            // Disable the button after adding the textarea
            $(this).prop('disabled', true);
         }
      });

      // Enable the button when the textarea is removed
      $(document).on('click', '.sprint-remove-row', function() {
         $(this).closest('li').remove();

         if ($('#confirmationQuestionList textarea').length === 0) {
            $('#addConfirmationQuestion').prop('disabled', false);
         }

         if ($('#probationQuestionList textarea').length === 0) {
            $('#addProbationQuestion').prop('disabled', false);
         }

         $('#saveBtn').show(); 
         $('#addBtn').hide();
      });

      $('#addProbationQuestion').click(function() {
         $('#addBtn2').show();
         $('#saveBtn2').hide();
         let newTextArea = `
            <li>
             <div class="answer-div">
               <span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span>
               <textarea class="form-control mt-2" placeholder="Add your new question here..."></textarea>
             </div>
            </li>
         `;
         $('#probationQuestionList').append(newTextArea);
      });

      // Save button for the confirmation questions
      $('#addBtn').click(function() {
         if ($('#confirmationQuestionList textarea').length > 0) {
            $('#confirmationQuestionList textarea').each(function() {
               let questionText = $(this).val().trim();
               if (questionText === '') {
                  validationPassed = false;
                  $(this).addClass('is-invalid');
               } else {
                  $(this).removeClass('is-invalid'); 
                  $(this).closest('li').replaceWith(`<li>${questionText}</li>`);
                  $('#addConfirmationQuestion').prop('disabled', false);
                  $('#addBtn').hide();
                  $('#saveBtn').show();
               }
            });   
         }
      });
      // Save button for the confirmation questions
      $('#saveBtn').click(function() {
         let confirmationQuestions = [];
         let probationQuestions = [];
         $('#confirmationQuestionList li').each(function() {
               let questionText = $(this).text().trim();
               if (questionText !== '') {
                  confirmationQuestions.push(questionText);
               }
         });
         let uacc_id = <?php echo $update_data['uacc_id']; ?>; 
         $.ajax({
            url: '<?php echo $addQuesiton; ?>',
            method: 'POST',
            data: {
               confirmationQuestions: confirmationQuestions,
               uacc_id: uacc_id,
               is_confirmation: 1
            },
            beforeSend: function () {
               waitingDialog.show('Please Wait...');
            },
            success: function(response) {
               response = JSON.parse(response);
               if (response.is_success) {
                  show_stack('success',response.msg_string);
                  $('#confirmationModal').modal('hide');
                  setTimeout(function() {
                     $('.alert.bg-success').fadeOut('slow', function() {
                        $(this).remove();
                     });
                  }, 1000);
               } else {
                  show_stack('error',response.msg_string);
                  setTimeout(function() {
                     $('.alert.bg-danger').fadeOut('slow', function() {
                        $(this).remove();
                     });
                  }, 1000);
               }
            },
            error: function(error) {
               console.error('Error saving questions:', error);
            },
            complete: function () {
               waitingDialog.hide();
            }
         });
      });
      // Add button for the extension questions
      $('#addBtn2').click(function() {
         if ($('#probationQuestionList textarea').length > 0) {
            $(this).text('Add');
            $('#probationQuestionList textarea').each(function() {
               let questionText = $(this).val().trim();
               if (questionText === '') {
                  validationPassed = false;
                  $(this).addClass('is-invalid'); 
               } else {
                  $(this).removeClass('is-invalid');
                  $(this).closest('li').replaceWith(`<li>${questionText}</li>`);
                  $('#addProbationQuestion').prop('disabled', false);
                  $('#addBtn2').hide();
                  $('#saveBtn2').show();
               }
            });
         }
      });

      // save button for the extension questions
      $('#saveBtn2').click(function() {
         let probationQuestions = [];
         $('#probationQuestionList li').each(function() {
               let questionText = $(this).text().trim();
               if (questionText !== '') {
                  probationQuestions.push(questionText);
               }
         });
         let uacc_id = <?php echo $update_data['uacc_id']; ?>; 
         $.ajax({
               url: '<?php echo $addQuesiton; ?>',
               method: 'POST',
               data: {
                  probationQuestions: probationQuestions,
                  is_extension : 1,
                  uacc_id: uacc_id
               },
               beforeSend: function () {
                  waitingDialog.show('Please Wait...');
               },
               success: function(response) {
                  response = JSON.parse(response);
                  if (response.is_success) {
                     show_stack('success',response.msg_string);
                     $('#confirmationModal').modal('hide');
                     setTimeout(function() {
                        $('.alert.bg-success').fadeOut('slow', function() {
                           $(this).remove();
                        });
                     }, 1000);
                  } else {
                     show_stack('error',response.msg_string);
                     setTimeout(function() {
                        $('.alert.bg-danger').fadeOut('slow', function() {
                           $(this).remove();
                        });
                     }, 1000);
                  }
               },
               error: function(error) {
                  console.error('Error saving questions:', error);
               },
               complete: function () {
                  waitingDialog.hide();
               }
         });
      });

      // Iterate over the textareas in Probation Questions
      $('#probationQuestionList textarea').each(function() {
         let questionText = $(this).val();
         if (questionText.trim() !== '') {
         $(this).closest('li').replaceWith(`<li>${questionText}</li>`);
         }
      });
      // $('#confirmationModal').modal('hide');
   });

   var confirmationQuestions = []; 
   $(document).on('click', '.icon-hour-glass2', function() {
      var userId = $(this).data('id'); 
      $.ajax({
         url: '<?php echo $getQuestions; ?>', 
         type: 'POST',
         data: { uacc_id: userId },
         dataType: 'json', 
         success: function(response) {  
            if (response.is_success) {
               var questionsHtml = '';
               confirmationQuestions = response.confirmationQuestions;
               $.each(confirmationQuestions, function(index, questionObj) {
                  var answer = questionObj.answer ? questionObj.answer : '';
                  questionsHtml += `
                        <li id="question-${questionObj.id}" style="margin-top: 15px;">
                           <b>
                              ${questionObj.question}
                           </b>
                        </li>
                        <textarea class="form-control ckeditor" id="editor-${questionObj.id}" name="userAnswer[]" placeholder="Enter your answer here...">${answer}</textarea>
                        <input type="hidden" name="questionId[]" value="${questionObj.id}">
                  `;
               });
               $('#confirmationQuestionListUser').html(questionsHtml);
               $('#userConfirmationModal').modal('show');
               $.each(response.confirmationQuestions, function(index, questionObj) {
                  CKEDITOR.replace(`editor-${questionObj.id}`, {
                        toolbar: [
                           { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
                           { name: 'paragraph', items: ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                           { name: 'list', items: ['BulletedList', 'NumberedList'] },
                           { name: 'styles', items: ['Format'] },
                           { name: 'insert', items: ['HorizontalRule'] }
                        ],
                        format_tags: 'p;h1;h2;h3;pre', 
                        removeButtons: '', 
                        height: 100, 
                  });
               });
               $("#userId").val(userId);
            }
         },
         error: function(xhr, status, error) {
               console.error('Error fetching questions:', error);
         }
      });
   });
   // Save the ansers from the reporting manager 
   $(document).on('click', '#saveUserAnswers', function() {
      var userId = $('#userId').val();
      var userAnswers = [];
      var isValid = true; 
      $.each(confirmationQuestions, function(index, questionObj) {
         var questionId = questionObj.id; 
         var editorInstance = CKEDITOR.instances[`editor-${questionId}`];
         var answer = editorInstance.getData().trim(); 
         if (answer === '') {
               isValid = false;
               show_stack('error', 'Please enter your answer for question: ' + questionObj.question);
               setTimeout(function() {
                  $('.alert.bg-danger').fadeOut('slow', function() {
                     $(this).remove();
                  });
               }, 1000);
               return false; 
         }
         userAnswers.push({
               questionId: questionId, 
               answer: answer
         });
      });
      if (isValid) {
         $.ajax({
            url: '<?php echo $saveUserAnswers; ?>',
            type: 'POST',
            data: {
               uacc_id: userId,
               userAnswers: userAnswers 
            },
            dataType: 'json',
            success: function(response) {
               if (response.is_success) {
                  show_stack('success', response.msg_string);
                  $('#userConfirmationModal').modal('hide');
                  setTimeout(function() {
                        $('.alert.bg-success').fadeOut('slow', function() {
                           $(this).remove();
                        });
                  }, 3000);
               } else {
                  show_stack('error', response.msg_string);
                  setTimeout(function() {
                        $('.alert.bg-danger').fadeOut('slow', function() {
                           $(this).remove();
                        });
                  }, 3000);
               }
            },
            error: function(xhr, status, error) {
               console.error('Error saving user answers:', error);
            }
         });
      }
   });
   // To check the data of confirmed employee 
   $(document).on('click', '.icon-checkmark4', function() {
      var userId = $(this).data('id'); 
      $.ajax({
         url: '<?php echo $getQuestions; ?>', 
         type: 'POST',
         data: { uacc_id: userId },
         dataType: 'json',
         success: function(response) {
            // if (response.is_success) {
               var questionsHtml = '';
               var confirmationQuestions = response.confirmationQuestions; 

               if (confirmationQuestions.length > 0) { 
                  $.each(confirmationQuestions, function(index, questionObj) {
                     var answer = questionObj.answer ? questionObj.answer : 'No Answer Available'; 
                     questionsHtml += `
                        <li id="question-${questionObj.id}">
                              <b>
                                 ${questionObj.question}
                              </b>
                        </li>
                        <i class= "icon-arrow-right14"></i>
                        <label>
                           ${answer}
                        </label>
                        <input type="hidden" name="questionId[]" value="${questionObj.id}">
                     `;
                  });
               } else {
                  questionsHtml = `
                     <li>No record found</li>
                  `;
               }
               $('#confirmationQuestionListUser').html(questionsHtml); 
               $('#userConfirmationModal').modal('show');
               $('#saveUserAnswers').hide();
               $("#userId").val(userId);
            // }
         },
         error: function(xhr, status, error) {
            console.error('Error fetching questions:', error);
         }
      });
   });

   $(document).on('click','#checkConfirmation' , function(){
      var userId = '<?= $current_user_id ;?>';
      $.ajax({
         url: '<?php echo $getQuestions; ?>', 
         type: 'POST',
         data: { uacc_id: userId },
         dataType: 'json',
         success: function(response) {
            // if (response.is_success) {
               var questionsHtml = '';
               var confirmationQuestions = response.confirmationQuestions; 
               if (confirmationQuestions) { 
                  $.each(confirmationQuestions, function(index, questionObj) {
                     var answer = questionObj.answer ? questionObj.answer : 'No Answer Available'; 
                     questionsHtml += `
                        <li id="question-${questionObj.id}">
                              <b>
                                 ${questionObj.question}
                              </b>
                        </li>
                        <i class= "icon-arrow-right14"></i>
                        <label>
                           ${answer}
                        </label>
                        <input type="hidden" name="questionId[]" value="${questionObj.id}">
                     `;
                  });
               } else {
                  questionsHtml = `
                     <li>No record found</li>
                  `;
               }
               $('#confirmationQuestionListUser').html(questionsHtml); 
               $('#userConfirmationModal').modal('show');
               $('#saveUserAnswers').hide();
               $("#userId").val(userId);
            // }
         },
         error: function(xhr, status, error) {
            console.error('Error fetching questions:', error);
         }
      });
   })


</script>
<?php
   if($emp_edit){ 
      $this->load->view('user/email_modal', $update_data);
      $this->load->view('candidate/modal');
   }
?>