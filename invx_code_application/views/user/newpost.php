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
   $link = base_url() . "candidate/candidate";
   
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
   $cand_dob = '';
   $cand_offer_letter_date = '';
   $cand_doc_return_date = '';
   $cand_document_submitted_date = '';
   $disabled_field = $readonly_field = $dis_readonly_field = '';

   if (isset($output_data['profile_data']) && !empty($output_data['profile_data'])) {
   	$Edit = true;
   	$profile_data = $output_data['profile_data']['user_accounts'];
   }
   if (isset($output_data['candidate_data'][0]) && !empty($output_data['candidate_data'][0])) {
   	//$edit = true;
   	$data = $output_data['candidate_data'][0];
   	if(!empty($data['cand_dob'])){
   		$cand_dob = date("d-m-Y", strtotime($data['cand_dob']));
   	}
   
   	if(!empty($data['offer_letter_date'])){
   		$cand_offer_letter_date = date("d-m-Y", strtotime($data['offer_letter_date']));
   	}
   
   	if(!empty($data['doc_return_date'])){
   		$cand_doc_return_date = date("d-m-Y", strtotime($data['doc_return_date']));
   	}
   
   	if($data['document_submitted_date']){
   		$cand_document_submitted_date = date("d-m-Y", strtotime($data['document_submitted_date']));
   	}
   }
   
   if ($this->auth->is_admin()) {
   	$is_admin = TRUE;
   }

   //if edit permission and not Admin then only allow to add mandatory fields
   $disabled_field = 'disabled="disabled"';
   $readonly_field = 'readonly="readonly"';
   $dis_readonly_field = 'disabled="disabled" readonly="readonly"';

   ?>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/emp-style.css';?>">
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
   /*.nav-tabs > li > a{
   color: #333333;
   }*/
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
</style>
<form id="basic_detail_part_1_form"  class="form-horizontal form-label-left form-validate" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data">
<div class="panel-body emp_heading_body">
   <div class="media">
      <?php /* ?><div class="media-left">
         <a href="#">
         <?php if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture']) && ($Edit)) {
            $sing_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
            ?>
         <img src="<?php echo $sing_url; ?>" style="width: 55px; height: 55px;" alt="" class="emp-thumb">
         <?php } else {?>
         <img src="<?php echo base_url() . 'assets/images/Your+Profile+Photo.png'; ?>" style="width: 55px; height: 55px;" alt="" class="emp-thumb">
         <?php }?>
         </a>
      </div><?php */  ?>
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
         <?php if (!isset($output_data['candidate_data'][0])) {?>
         <div class="heading-elements">
            <div class="heading-btn-group">
               <a href="<?php echo ''; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-pencil7"></i></b>Edit</a>
            </div>
         </div>
         <?php }
            if ($Edit) {?>
         <h6 class="media-heading margin-t-4"><b><?php echo  ucfirst($profile_data['first_name'])." ".ucfirst($profile_data['last_name']); ?></b></h6>
         <p class="text-muted">Designation</p>
         <?php } else {
            ?>
         <h6 class="media-heading margin-t-4"><b><?php echo ucfirst($data['cand_first_name'])." ".ucfirst($data['cand_last_name']); ?></b></h6>
         <p class="text-muted">Designation</p>
         <?php }?>
      </div>
   </div>
</div>
<div class="row emp-main-content">
   <div class="clearfix"></div>
   <div class="tabbable">
      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ver-tab">
      <ul class="nav nav-tabs nav-tabs-highlight navbar-tabs nav-pills nav-stacked">
         <li class="active general-header"><a href="#colored-justified-tab1" data-toggle="tab"><i class="icon-cogs position-left"></i>General</a></li>
          <li class="employment-info-header1"><a href="#colored-justified-empuser-tab" data-toggle="tab"><i class="icon-users position-left"></i>Employment Information</a></li>
         <li class="salary-info-header"><a href="#colored-justified-usesal-tab" data-toggle="tab"><i class="icon-cash2 position-left"></i>Salary Information</a></li>
         <li class="qualification-header"><a href="#colored-justified-tab2" data-toggle="tab"><i class="icon-graduation2 position-left"></i>Qualification</a></li>
         <li><a href="#colored-justified-tab3" data-toggle="tab"><i class="icon-portfolio position-left"></i>Work Experience</a></li>
         <li><a href="#colored-justified-tab5" data-toggle="tab"><i class="icon-library2 position-left"></i>Bank Details</a></li>
         <?php /* <li class="employment-hardware-info"><a href="#colored-justified-tab6" data-toggle="tab"><i class="icon-cog52 position-left"></i>Hardware &amp; Software</a></li> */ ?>
         <li><a href="#colored-justified-tab7" data-toggle="tab"><i class="icon-file-empty position-left"></i>Documents</a></li>
      </ul>
      </div>
      <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 ver-content ver-main-con">
   <?php /* ?><form id="basic_detail_part_1_form"  class="form-horizontal form-label-left form-validate" method="post" action="<?php echo current_full_url(); ?>" enctype="multipart/form-data"><?php */ ?>
         <?php if ($Edit) {
               $uid = $profile_data['uacc_cand_id'];
            } else {
               $uid = $output_data['cand_id'];
            }
            ?>
         <input type="hidden" name="cand_id" value="<?php echo $uid; ?>">
         <div class="tab-content">
            <div class="tab-pane active" id="colored-justified-tab1">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
                        <?php /* ?><div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                           <a href="#" class="border" id="pic">
                           <?php if (isset($profile_data['profile_picture']) && !is_null($profile_data['profile_picture']) && ($Edit)) {
                              $sing_url = base_url() . $this->config->item("profile_path") . $profile_data['profile_picture'];
                              ?>
                           <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah" style="width: 200px; height: 180px;">
                           <?php } else {?>
                           <img src="<?php echo base_url() . 'assets/images/Your+Profile+Photo.png'; ?>" alt="img" class="emp-thumb-dark img-responsive" id="blah" style="width: 200px; height: 180px;">
                           <?php }?>
                           <i class="icon-camera pic"></i>
                           </a>
                           <a href="#" class="border" id="signature" style="display: none;">
                           <?php if (isset($profile_data['uacc_ext_default_sign']) && !is_null($profile_data['uacc_ext_default_sign']) && ($Edit)) {
                              $sing_url = base_url() . $this->config->item("signature_path") . $profile_data['uacc_ext_default_sign'];
                              ?>
                           <img src="<?php echo $sing_url; ?>"  alt="img" class="emp-thumb-dark img-responsive sign_img_cls" id="blah2" style="width: 300px; height: 80px;">
                           <?php } else {?>
                           <img src="<?php echo base_url() . 'assets/images/sign.png'; ?>" alt="img" class=" img-responsive" id="blah2" style="width: 300px; height: 80px;">
                           <?php }?>
                           <i class="icon-camera signature"></i>
                           </a>
                           <input type='file' name="profile_picture" id="imgInp" accept="image/*" style="visibility:hidden;" />
                           <input type='file' name="uacc_ext_default_sign" id="imgInp2" accept="image/*" style="visibility:hidden;" />
                        </div>   <?php  */ ?>
                           <?php /* ?><input type="hidden" class="form-control" name="doc_return_after" id="doc_return_after" value="<?php echo $output_data['candidate_data'][0]['doc_return_after']; ?>">
                           <input type="hidden" class="form-control" name="committed_doc_return_date" id="committed_doc_return_date" value="<?php echo $output_data['candidate_data'][0]['doc_return_date']; ?>">
                           <input type="hidden" class="form-control" name="uacc_ext_offered_salary" id="uacc_ext_offered_salary" value="<?php echo $output_data['candidate_data'][0]['offered_salary']; ?>"><?php */ ?>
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
                                    <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row" style="margin-right:8%;">Company Email Id:<span class="required">*</span></label>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 company_email_emp_div">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_email');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($Edit ? $profile_data['uacc_email'] : NULL);
                                          }
                                          ?>
                                       <input type="text" tabindex="1" class="form-control company_email_emp" placeholder="Company Email/Username" value="<?php echo $field_value; ?>" name="uacc_email" required="required">
                                       <?php echo form_error('uacc_email'); ?>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 div_emp_email_postfix">
                                       <span class="form-control col-lg-2 col-md-2 col-sm-2 col-xs-2 static_emp_email_postfix">@sdl.com</span>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                 <label for="first_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">First Name:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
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
                                    <input type="text" tabindex="2" name="first_name"  class="form-control" placeholder="First Name" value="<?php echo $field_value; ?>" required="required">
                                       <?php echo form_error('first_name'); ?>
                                 </div>
                                 <label for="middle_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1" id="middle_name_label">Middle Name:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="width: 23%;">
                                     <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('middle_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       if ($Edit) {
                                          $field_value = $profile_data['middle_name'];
                                       } else {
                                          $field_value = ($data ? $data['cand_middle_name'] : NULL);
                                       }
                                    }
                                    ?>
                                   <input type="text" tabindex="3" class="form-control" placeholder="Middle Name" name="middle_name" value="<?php echo $field_value; ?>">
                                 </div>
                                 <label for="last_name" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1" id="last_name_label">Last Name:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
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
                                    <input type="text" tabindex="4" class="form-control" placeholder="Last Name" name="last_name" value="<?php echo $field_value; ?>" required="required">
                                    <?php echo form_error('last_name'); ?>
                                 </div>
                              </div>
                                 <div class="form-group">
                                    <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 basic-first-row">HRM card id:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('hrm_card_id');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = NULL;
                                          }
                                          ?>
                                       <input type="text" tabindex="6" class="form-control" id="hrm_card_id" name="hrm_card_id" required="required" placeholder="HRM card id" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('hrm_card_id'); ?>
                                    </div>
                                    <label class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 cls-bas-txt" style="margin-right: 15px;">Reporting To:<span class="required">*</span></label>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="width: 23%">
                                       <select class="select" tabindex="7"  name="uacc_ext_report_to_uacc_fk" id="uacc_ext_report_to_uacc_fk" required="required" data-placeholder="Select Report To">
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
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($user_value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user_value['uacc_id'] . "'>" . $user_value['first_name'] . ' ' . $user_value['last_name'] . "</option>";
                                             }
                                          }
                                          ?>
                                       </select>
                                       <?php echo form_error('uacc_ext_report_to_uacc_fk'); ?>
                                    </div>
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
                                    <label for="uacc_personal_email" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-12">Personal Email Id:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                       <?php
                                          $email = '';
                                          if (isset($data['cand_email'])) {
                                          	$email = $data['cand_email'];
                                          }
                                          if ($Edit) {
                                          	$email = $update_data['uacc_personal_email'];
                                          }
                                          ?>
                                       <input type="text" class="form-control" tabindex="18"  name="cand_email" placeholder="Personal Email Id" value="<?php echo $email; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('cand_email'); ?>
                                    </div>
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Date of Birth:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_dob');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($data ? $cand_dob : NULL);
                                          	if ($Edit) {
                                          		$dob = $update_data['uacc_dob'];
                                          		$myDateTime = DateTime::createFromFormat('Y-m-d', $dob);
                                          		$field_value = $myDateTime->format('d-m-Y');
                                          	}
                                          }
                                          ?>
                                       <input type="text" name="uacc_dob" id="uacc_dob" class="form-control" placeholder="DD-MM-YYYY" tabindex="19"  value="<?php echo $field_value; ?>" <?= $readonly_field;?> >
                                       <?php echo form_error('uacc_dob'); ?>
                                    </div>
                                 </div>
                                 <div class="form-group custom-form-group">
                                    <label for="uacc_ext_user_exp_year" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Related work Experience:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_user_exp_year');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = ($data ? $data['cand_exp_year'] : NULL);
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_user_exp_year'];
                                          	}
                                          }
                                          ?>
                                       <select class="select"   name="uacc_ext_user_exp_year" id="uacc_ext_user_exp_year" tabindex="20"  data-placeholder="Select Experience Year">
                                       <?php
                                          $designation_list = $this->config->item("app_settings_3");
                                          if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                          $user_group = set_value('cand_exp_year');
                                          $user_group = $field_value;
                                              if (!isset($user_group) || empty($user_group)) {
                                                  $user_group = ($is_update ? $data['cand_exp_year'] : NULL);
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
                                          	$field_value = ($data ? $data['cand_exp_month'] : NULL);
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_user_exp_month'];
                                          	}
                                          }
                                          ?>
                                       <select class="select"  name="uacc_ext_user_exp_month" id="uacc_ext_user_exp_month"  tabindex="21" data-placeholder="Select Experience Month">
                                       <?php
                                          $designation_list = $this->config->item("app_settings_4");
                                          if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
                                          $user_group = set_value('cand_exp_month');
                                          $user_group = $field_value;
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
                                       <?php echo form_error('uacc_ext_user_exp_month'); ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_contact_no1" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Contact No:</label>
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
                                       <input type="text" name="uacc_ext_contact_no1" id="uacc_ext_contact_no1" class="form-control" placeholder="Contact No" tabindex="22" value="<?php echo $field_value; ?>" onkeypress="return isNumberCheck(event,'contact_no1')" <?= $readonly_field;?> >
                                       <?php echo form_error('uacc_ext_contact_no1'); ?>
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
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_contact_no2'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="23" name="uacc_ext_contact_no2" id="uacc_ext_contact_no2" class="form-control" placeholder="Alternate Contact No" onkeypress="return isNumberCheck(event,'contact_no2')" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_contact_no2'); ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_father_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Name:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_father_name');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = NULL;
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_father_name'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" name="uacc_ext_father_name" class="form-control" placeholder="Father Name" tabindex="24" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_father_name'); ?>
                                    </div>
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Father Contact No:</label>
                                    <div for="uacc_ext_father_contact_no" class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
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
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_father_contact_no'];
                                          	}
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="25" name="uacc_ext_father_contact_no" class="form-control" placeholder="Father Contact No" id="uacc_ext_father_contact_no" onkeypress="return isNumberCheck(event,'father_contact_no')" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_father_contact_no'); ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label for="uacc_ext_mother_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Name:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_mother_name');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	$field_value = NULL;
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_mother_name'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="26" name="uacc_ext_mother_name" class="form-control" placeholder="Mother Name" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_mother_name'); ?>
                                    </div>
                                    <label for="uacc_ext_mother_contact_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Mother Contact No:</label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('uacc_ext_mother_contact_no');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                          	$field_value = $temp_value;
                                          } else {
                                          	//$field_value = ($data ? $data['uacc_ext_mother_contact_no'] : NULL);
                                          	$uacc_ext_mother_contact_no = $profile_data['uacc_ext_mother_contact_no'];
                                          	if(!empty($uacc_ext_mother_contact_no) && isset($uacc_ext_mother_contact_no)){
                                          		$field_value = $profile_data['uacc_ext_mother_contact_no'];
                                          	}else{
                                          		$field_value = NULL;
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="27" name="uacc_ext_mother_contact_no" class="form-control" placeholder="Mother Contact No" id="uacc_ext_mother_contact_no" onkeypress="return isNumberCheck(event,'mother_contact_no')" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_mother_contact_no'); ?>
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
                                          	$field_value = NULL;
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_spouse_name'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="28" name="uacc_ext_spouse_name" class="form-control" placeholder="Spouse Name" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_spouse_name'); ?>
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
                                          		if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_spouse_dob'];
                                          	}
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="29" name="uacc_ext_spouse_dob" id="uacc_ext_spouse_dob" class="form-control" placeholder="DD-MM-YYYY"  value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                       <?php echo form_error('uacc_ext_spouse_dob'); ?>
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

                                       <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="uacc_gender">Gender:<span class="required">*</span>
                                       </label>
                                       <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                          <label class="radio-inline">
                                             <input type="radio" name="uacc_gender"  class="styled1" <?=(strtoupper($field_value)==strtoupper('male') ? 'checked="checked"' : '')?> value="male" <?= $dis_readonly_field; ?>>
                                             Male
                                          </label>
                                          <label class="radio-inline">
                                             <input type="radio" name="uacc_gender" class="styled1" <?=(strtoupper($field_value)==strtoupper('female') ? 'checked="checked"' : '')?> value="female" <?= $dis_readonly_field; ?>>
                                             Female
                                          </label>
                                          <?php echo form_error('uacc_gender'); ?>
                                       </div>
                                    
                                    <!-- Anniversary Part -->
                                    <?php
                                    $activeAnniversary = '';
                                    //if($edit_user_admin){ ?>
                                       <label class="control-label col-lg-1 col-md-1 col-sm-1 col-xs-1">Married:</label>
                                       <?php $activeAnniversary = '';?>
                                       <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                          <label class="switch">
                                          <input type="checkbox" name="anniversaty_dt" id="anniversaty_dt" tabindex="31" value="1" <?php echo $dis_readonly_field; ?>>
                                          <span class="slider round"></span>
                                          </label>
                                       </div>   
                                    <?php //} ?> 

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

                                          //if($edit_user_admin){
                                             ?>
                                             <input type="text" name="uacc_anniversary_dt" id="uacc_anniversary_dt" class="form-control" readonly="readonly" placeholder="DD-MM-YYYY" tabindex="29" value="<?php echo $field_value; ?>">
                                             <?php echo form_error('uacc_anniversary_dt'); 
                                          //}else{
                                             //echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                                          //}   
                                          ?>
                                    </div>
                                 </div> <!-- End Annniversary Div -->

                                 <div class="form-group">
                                    <label for="uacc_ext_add2" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Present Address:</label>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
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
                                       <textarea  tabindex="30" name="uacc_ext_add2" class="form-control" placeholder="Present Address" value="<?php echo $field_value; ?>" id="uacc_ext_add2" <?= $dis_readonly_field; ?> ><?php echo $field_value; ?></textarea>
                                       <?php echo form_error('uacc_ext_add2'); ?>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Same as present address</label>
                                    <?php $active = '';?>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 div_present_add_status">
                                       <label class="switch">
                                       <input type="checkbox" tabindex="31" name="same_address" <?= $dis_readonly_field; ?> id="same_address" value="1" <?php echo $active; ?>>
                                       <span class="slider round"></span>
                                       </label>
                                    </div>
                                    <label for="uacc_ext_add1" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Permanent Address:</label>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 permanent-add-div">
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
                                       <textarea  name="uacc_ext_add1" id="uacc_ext_add1" class="form-control" placeholder="Permanent Address" tabindex="32" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?>><?php echo $field_value; ?></textarea>
                                       <?php echo form_error('uacc_ext_add1'); ?>
                                    </div>
                                 </div>
                                 <?php /* ?><div class="form-group">
                                    <label for="uacc_ext_pan_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">PAN Card No:</label>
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
                                       <input type="text" tabindex="33" name="uacc_ext_pan_no" id="uacc_ext_pan_no" class="form-control pan-mask" placeholder="PAN Card No" value="<?php echo $field_value; ?>">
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
                                          	$field_value = NULL;
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_driving_licence'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="34" name="uacc_ext_driving_licence" id="uacc_ext_driving_licence" class="form-control" placeholder="Driving Licence No" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_driving_licence'); ?>
                                    </div>
                                 </div><?php */ ?>
                                 <?php /* ?><div class="form-group">
                                    <label for="uacc_ext_adhaar_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Aadhar Card No:<span class="required">*</span></label>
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
                                       <input type="text" tabindex="35" name="uacc_ext_adhaar_card" id="uacc_ext_adhaar_card" class="form-control adhaar-mask" placeholder="Aadhar Card No" required="required" value="<?php echo $field_value; ?>">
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
                                       <input type="text" tabindex="36" name="uacc_ext_passport" id="uacc_ext_passport" class="form-control" placeholder="Passport No" value="<?php echo $field_value; ?>">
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
                                          	$field_value = NULL;
                                          	if ($Edit) {
                                          		$field_value = $profile_data['uacc_ext_election_card'];
                                          	}
                                          }
                                          ?>
                                       <input type="text" tabindex="37" name="uacc_ext_election_card" id="uacc_ext_election_card" class="form-control" placeholder="Election Card No" value="<?php echo $field_value; ?>">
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
                                       <input type="text" tabindex="38" class="form-control" placeholder="UAN No" id="uacc_ext_uan_number" name="uacc_ext_uan_number" value="<?php echo $field_value; ?>">
                                       <?php echo form_error('uacc_ext_uan_number'); ?>
                                    </div>
                                 </div><?php */ ?>
                              </div>
                           </div>
                           <!--Start Identity Information module-->
                           <div class="panel panel-white">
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
                                    <div class="form-group">
                                       <label for="uacc_ext_adhaar_card_name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on Aadhar Card:</label>
                                       <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                          <?php
                                             $field_value = NULL;
                                             $temp_value = set_value('uacc_ext_adhaar_card_name');
                                             if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                             } else {
                                                $field_value = NULL;
                                                if ($Edit) {
                                                   $field_value = $profile_data['uacc_ext_adhaar_card_name'];
                                                }
                                             }
                                             ?>
                                          <input type="text" tabindex="33" name="uacc_ext_adhaar_card_name" id="uacc_ext_adhaar_card_name" class="form-control" placeholder="Name on Aadhar Card" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_adhaar_card_name'); ?>
                                       </div>
                                       <label for="uacc_ext_adhaar_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Aadhar Card No:</label>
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
                                          <input type="text" tabindex="34" name="uacc_ext_adhaar_card" id="uacc_ext_adhaar_card" class="form-control adhaar-mask" placeholder="Aadhar Card No" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_adhaar_card'); ?>
                                       </div>
                                    </div>
                                    <div class="form-group">
                                       <label for="uacc_ext_pan_name" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Name on PAN Card:</label>
                                       <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                          <?php
                                             $field_value = NULL;
                                             $temp_value = set_value('uacc_ext_pan_name');
                                             if (isset($temp_value) && !empty($temp_value)) {
                                                $field_value = $temp_value;
                                             } else {
                                                $field_value = NULL;
                                                if ($Edit) {
                                                   $field_value = $profile_data['uacc_ext_pan_name'];
                                                }
                                             }
                                             ?>
                                          <input type="text" tabindex="35" name="uacc_ext_pan_name" id="uacc_ext_pan_name" class="form-control" placeholder="Name on PAN Card" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_pan_name'); ?>
                                       </div>
                                       <label for="uacc_ext_pan_no" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">PAN Card No:</label>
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
                                          <input type="text" tabindex="36" name="uacc_ext_pan_no" id="uacc_ext_pan_no" class="form-control pan-mask" placeholder="PAN Card No" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_pan_no'); ?>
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
                                                $field_value = NULL;
                                                if ($Edit) {
                                                   $field_value = $profile_data['uacc_ext_driving_licence_name'];
                                                }
                                             }
                                             ?>
                                          <input type="text" tabindex="37" name="uacc_ext_driving_licence_name" id="uacc_ext_driving_licence_name" class="form-control" placeholder="Name on Driving Licence" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_driving_licence_name'); ?>
                                       </div>
                                       <label for="uacc_ext_driving_licence" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Driving Licence No:</label>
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
                                          <input type="text" tabindex="38" name="uacc_ext_driving_licence" id="uacc_ext_driving_licence" class="form-control" placeholder="Driving Licence No" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_driving_licence'); ?>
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
                                                $field_value = NULL;
                                                if ($Edit) {
                                                   $field_value = $profile_data['uacc_ext_passport_name'];
                                                }
                                             }
                                             ?>
                                          <input type="text" tabindex="39" name="uacc_ext_passport_name" id="uacc_ext_passport_name" class="form-control" placeholder="Name on Passport" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_passport_name'); ?>
                                       </div>
                                       <label for="uacc_ext_passport" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Passport No:</label>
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
                                          <input type="text" tabindex="40" name="uacc_ext_passport" id="uacc_ext_passport" class="form-control" placeholder="Passport No" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_passport'); ?>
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
                                                $field_value = NULL;
                                                if ($Edit) {
                                                   $field_value = $profile_data['uacc_ext_election_card_name'];
                                                }
                                             }
                                             ?>
                                          <input type="text" tabindex="41" name="uacc_ext_election_card_name" id="uacc_ext_election_card_name" class="form-control" placeholder="Name on Election Card" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_election_card_name'); ?>
                                       </div>
                                       <label for="uacc_ext_election_card" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Election Card No:</label>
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
                                          <input type="text" tabindex="42" name="uacc_ext_election_card" id="uacc_ext_election_card" class="form-control" placeholder="Election Card No" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <?php echo form_error('uacc_ext_election_card'); ?>
                                       </div>
                                    </div>
                                    <div class="form-group">
                                       <label for="uacc_ext_uan_number" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">UAN(Universal Account Number) No: </label>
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
                                          <input type="text" tabindex="43" class="form-control" placeholder="UAN No" id="uacc_ext_uan_number" name="uacc_ext_uan_number" value="<?php echo $field_value; ?>" <?= $dis_readonly_field; ?> >
                                          <label class="uan_note">Notes: if you have PF in previous company, please add UAN No. here</label>
                                          <?php echo form_error('uacc_ext_uan_number'); ?>
                                       </div>
                                    </div>
                                 </div>
                           </div>
                           <!--End Identity Information module  -->
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane" id="colored-justified-empuser-tab">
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
                                          $field_value = NULL;
                                       }
                                       $emp_new_code = $output_data['new_emp_code'];
                                       ?>
                                    <input type="text" <?php echo ($is_admin) ? '' : 'readonly'; ?> tabindex="1" class="form-control" placeholder="Ex: EMP-87458745" id="emp_id" required="required" name="emp_id" value="<?php echo $emp_new_code; ?>">
                                    <?php echo form_error('emp_id'); ?>
                                 </div>
                                 <label for="uacc_ext_join_date" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Joining Date:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_join_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = NULL;
                                       }
                                       ?>
                                    <input type="text" tabindex="2" class="form-control" id="uacc_ext_join_date" name="uacc_ext_join_date" placeholder="Joining Date" required="required" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_join_date'); ?>
                                 </div>
                              </div>
                               <div class="form-group">
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Designation:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <select class="select" tabindex="3" data-placeholder="Select Designation" name="uacc_ext_designation" id="uacc_ext_designation" required="required">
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
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($desg_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $desg_value['desg_id'] . "'>" . $desg_value['desg_name'] . "</option>";
                                             }
                                          
                                          }
                                          ?>
                                       </select>
                                       <?php echo form_error('uacc_ext_designation'); ?>
                                    </div>
                                    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Department:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <select class="select" tabindex="4" data-placeholder="Select Department" name="uacc_ext_dept_id" id="uacc_ext_dept_id" required="required">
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
                                       <?php echo form_error('uacc_ext_dept_id'); ?>
                                    </div>
                               </div>
                              <div class="emp-status-group">
                              <div class="form-group">
                                 <label for="uacc_ext_join_status" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Status:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       ?>
                                    <select name="uacc_ext_join_status" tabindex="5" type="text" class="select" id="uacc_ext_join_status" data-placeholder="Choose a Join Status">
                                    <?php
                                       $app_settings_9 = $this->config->item("app_settings_9");
                                       unset($app_settings_9[0]);
                                       if (isset($app_settings_9) && !empty($app_settings_9) && count($app_settings_9) > 0) {
                                          $user_group = set_value('uacc_ext_join_status');
                                          if (!isset($user_group) || empty($user_group)) {
                                             $user_group = ($is_update ? $update_data['uacc_ext_join_status'] : NULL);
                                          }
                                          if (!(isset($user_group) && !empty($user_group))) {
                                             echo "<option value='' selected='selected' disabled='disabled'>Choose a join status</option>";
                                          }
                                          foreach ($app_settings_9 as $key => $value) {
                                             /*if (!(isset($user_group) && !empty($user_group))) {
                                                echo "<option " . ((intval($value['key']) == 2) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                             } else {*/
                                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['key'])) ? "selected='selected'" : "") . "value='" . $value['key'] . "'>" . $value['value'] . "</option>";
                                             //}
                                          }
                                       }
                                       ?>
                                    </select>
                                    <?php echo form_error('uacc_ext_join_status'); ?>
                                 </div>
                                 <div id="probation_status_div" style="display: none;">   
                                    <label for="probation_leave" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">No of Probation Leave:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('probation_leave');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = '';
                                          }
                                          ?>
                                       <input type="text" tabindex="6" name="probation_leave" id="probation_leave" class="form-control" placeholder="Probation Leave" value="<?php echo $field_value; ?>" onkeypress="return isNumberCheck(event,'num_probation_leave')">
                                       <?php echo form_error('probation_leave'); ?>
                                    </div>
                                 </div>
                                 <div id="intern_status_div" style="display: none;">   
                                    <label for="intern_leave" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2">No of Internship Leave:<span class="required">*</span></label>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('intern_leave');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                             $field_value = $temp_value;
                                          } else {
                                             $field_value = '';
                                          }
                                          ?>
                                       <input type="text" tabindex="6" name="intern_leave" id="intern_leave" class="form-control" placeholder="Internship Leave" value="<?php echo $field_value; ?>" onkeypress="return isNumberCheck(event,'num_intern_leave')">
                                       <?php echo form_error('intern_leave'); ?>
                                    </div>
                                 </div>
                              </div>

                              <?php /* ?><div class="form-group" id="probation_status_div" style="display: none;">
                                 <label for="uacc_ext_probation_date" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">Probation Date:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_probation_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = NULL;
                                       }
                                       ?>
                                    <input type="text" tabindex="13" class="form-control" id="uacc_ext_probation_date" name="uacc_ext_probation_date" placeholder="Probation Date" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_probation_date'); ?>
                                 </div>
                                 <label for="probation_leave" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2">No of Probation Leave:<span class="required">*</span></label>
                                 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('probation_leave');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = '';
                                       }
                                       ?>
                                    <input type="text" tabindex="6" name="probation_leave" id="probation_leave" class="form-control" placeholder="Probation Leave" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('probation_leave'); ?>
                                 </div>
                              </div><?php */ ?>
                              </div>
                           </div>
                        </div>
                        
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
                                 <label for="uacc_ext_offered_salary" class="control-label text-nowrap right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Offered Salary PM:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('uacc_ext_offered_salary');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       if ($Edit) {
                                          $field_value = $profile_data['uacc_ext_offered_salary'];
                                       } else {
                                          $field_value = ($data ? $data['offered_salary'] : NULL);
                                       }
                                    }
                                    ?>
                                    <input type="text" name="uacc_ext_offered_salary" id="uacc_ext_offered_salary" class="form-control" placeholder="Offered salary PM" tabindex="7" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_offered_salary'); ?>
                                 </div>
                                 <label for="offer_letter_date" class="control-label text-nowrap right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Offer Letter Date:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('offer_letter_date');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       $field_value = ($data ? $cand_offer_letter_date : NULL);
                                       if ($Edit) {
                                          $offer_letter_date = $update_data['offer_letter_date'];
                                          if($offer_letter_date){
                                             $myDateTime = DateTime::createFromFormat('Y-m-d', $offer_letter_date);
                                             $field_value = $myDateTime->format('d-m-Y');
                                          }
                                       }
                                    }
                                    ?>
                                    <input type="text" id="offer_letter_date" tabindex="8" name="offer_letter_date"  class="form-control" placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" required="required">
                                    <?php echo form_error('offer_letter_date'); ?>
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label for="document_needed" class="control-label text-nowrap right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Document / Cheque Taken:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('document_needed');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          //$field_value = ($data ? $data['document_needed'] : NULL);
                                          if ($Edit) {
                                             if(!empty($profile_data['document_needed'])){
                                                $field_value = $profile_data['document_needed'];
                                             }
                                          } else {
                                             $field_value = ($data ? $data['document_needed'] : NULL);
                                          }
                                       }
                                       ?>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <input type="radio" tabindex="9" <?php echo ($field_value == "1")?'checked':'' ?> name="document_needed" required="required" id="document_needed" class="styled1" value="1"> <span class="convText">Yes </span>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                       <input type="radio"  <?php echo ($field_value == "0")?'checked':'' ?> name="document_needed" id="document_needed" class="styled1" value="0"><span class="convText"> No </span>
                                    </div>
                                    <?php echo form_error('uacc_ext_next_increment'); ?>
                                 </div>
                              </div>
                              <div class="form-group document_require" style="display:none;">
                                 <label for="document_submitted_date" class="control-label right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Document/ Cheque Submitted Date:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('document_submitted_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          if ($Edit) {
                                             $document_submitted_date = $update_data['document_submitted_date'];
                                             if(!empty($document_submitted_date)){
                                                $myDateTime = DateTime::createFromFormat('Y-m-d', $document_submitted_date);
                                                $field_value = $myDateTime->format('d-m-Y');
                                             }
                                          }else{
                                             $field_value = ($data ? $cand_document_submitted_date : NULL);
                                          }
                                       }
                                       ?>
                                    <input type="text"  tabindex="10" name="document_submitted_date" id="document_submitted_date" class="form-control" placeholder="Document / Cheque Submitted Date" required="required" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('document_submitted_date'); ?>
                                 </div>
                                 <label for="type_of_document" class="control-label text-nowrap right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Document / Cheque Detail:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('type_of_document');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          if ($Edit) {
                                             $field_value = $profile_data['type_of_document'];
                                          } else {
                                             $field_value = ($data ? $data['type_of_document'] : NULL);
                                          }
                                       }
                                       ?>
                                    <input type="text" tabindex="11" id="type_of_document" name="type_of_document"  class="form-control" placeholder="Document / Cheque Detail" value="<?php echo $field_value; ?>" required="required">
                                    <?php echo form_error('type_of_document'); ?>
                                 </div>
                              </div>
                              <div class="form-group document_require" style="display:none;">
                                 <label for="doc_return_after" class="control-label right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Committed document / Cheque return:<span class="required">*</span></label>
                                 <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('doc_return_after');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    if ($Edit) {
                                       $field_value = $profile_data['doc_return_after'];
                                    } else {
                                       $field_value = ($data ? $data['doc_return_after'] : NULL);
                                    }
                                 }
                                 ?>
                                 <div class="col-md-3 col-sm-3 col-xs-3 com-doc-lbl">   
                                    <input type="radio" style="margin-bottom: 4px;" tabindex="12" <?php echo ($field_value == "0")?'checked':'' ?> name="doc_return_after" id="doc_return_after"  class="styled1" value="0"> <span class="convText">On Probation Completion </span><br/>
                                    <input type="radio"  <?php echo ($field_value == "1")?'checked':'' ?> name="doc_return_after" tabindex="47" id="doc_return_after" class="styled1" value="1"><span class="convText"> Any Date </span>
                                 </div>
                              </div>
                              <div class="form-group comm_date_div" style="display:none;">
                                 <label for="committed_doc_return_date" style="padding-left: 0px;" class="control-label right-label col-lg-3 col-md-3 col-sm-3 col-xs-3">Committed document / Cheque return date:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('committed_doc_return_date');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       $field_value = ($data ? $cand_doc_return_date : NULL);
                                       if ($Edit) {
                                          $committed_doc_return_date = $update_data['committed_doc_return_date'];
                                          if($offer_letter_date){
                                             $myDateTime = DateTime::createFromFormat('Y-m-d', $committed_doc_return_date);
                                             $field_value = $myDateTime->format('d-m-Y');
                                          }
                                       }
                                    }
                                    ?>  
                                    <input type="text"  name="committed_doc_return_date" id="committed_doc_return_date" placeholder="DD-MM-YYYY" class="form-control"  placeholder="DD-MM-YYYY" tabindex="13" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('committed_doc_return_date'); ?>
                                 </div>
                              </div>
                              
                              <div class="form-group">
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">

                                    </div>
                                    <?php
                                       $monthVal = $yearVal = intval(0);
                                       $monthVal = $data['vmonth'];
                                       $yearVal = $data['vyear'];
                                    ?>
                                    
                                    <p class="control-label">Vartual commitment given to company:<span> <b> <?php echo $yearVal; ?> </b> Year and  <b> <?php echo $monthVal; ?> </b> Month </span> </p>

                                    <input type="text" hidden="hidden" name="vmonth" value="<?php echo $monthVal ?>">
                                    <input type="text" hidden="hidden" name="vyear" value="<?php echo $yearVal ?>">

                                 </div>
                              </div>

                              <div class="form-group">
                                 <label for="offer_note" class="control-label offer_note_label" for="offer_note">Note:</label><br/>
                                 <label class="offer-note control-label">Please mention any description or commitment we have made at time of giving offer letter, which we need to remember in future</label>
                                 <?php
                                 $field_value = NULL;
                                 $temp_value = set_value('offer_note');
                                 if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                 } else {
                                    if ($Edit) {
                                       $field_value = $profile_data['offer_note'];
                                    } else {
                                       $field_value = ($data ? $data['offer_note'] : NULL);
                                    }
                                 }
                                 ?>
                                  <textarea style="width: 100%;" id="offer_note" tabindex="14" name="offer_note"  type="text" class="form-control tinymce_basic_can_hr" placeholder="Note"><?php echo $field_value; ?></textarea>
                                 <?php echo form_error('offer_note'); ?>
                              </div>
                           </div>
                        </div>
                        <!--End offer letter module  -->
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane" id="colored-justified-usesal-tab">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel" id="general_basic_panel">
                     <div class="panel-body" id="general-panel-body">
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
                           <div class="panel-body">
                              <div class="form-group">
                                 <label for="uacc_ext_salary" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Current CTC:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('uacc_ext_salary');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                       $field_value = $temp_value;
                                    } else {
                                       $field_value = NULL;
                                       if ($Edit) {
                                          $field_value = $profile_data['uacc_ext_salary'];
                                       }else{
                                          $field_value = ($data ? $data['offered_salary'] : NULL);
                                       }
                                    }
                                    ?>
                                    <input tabindex="1" type="text" name="uacc_ext_salary" id="uacc_ext_salary" class="form-control" placeholder="Salary(CTC)" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_salary'); ?>
                                 </div>
                                 <label for="uacc_ext_salary_classes" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Salary Class:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <select tabindex="2" class="select" data-placeholder="Choose a class" name="uacc_ext_salary_classes" id="uacc_ext_salary_classes" required="required" data-placeholder="Select Salary Classes">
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
                                 </div>
                              </div>
                              <div class="form-group">
                                 <label for="uacc_ext_next_increment" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Next Increment:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_next_increment');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = NULL;
                                       }
                                       ?>
                                    <input type="text"  name="uacc_ext_next_increment" id="uacc_ext_next_increment" tabindex="3" class="form-control" placeholder="Ex: 1 Year" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_next_increment'); ?>
                                 </div>
                                 <label for="next_increment_date" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Next Increment Month:<span class="required">*</span></label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('next_increment_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = NULL;
                                       }
                                       ?>
                                    <input type="text" id="next_increment_date" tabindex="4" name="next_increment_date"  class="form-control" placeholder="MM-YYYY" value="<?php echo $field_value; ?>" required="required">
                                    <?php echo form_error('next_increment_date'); ?>
                                 </div>
                              </div>
                              <hr>
                              <div class="form-group" >
                                 <label for="uacc_ext_deduction_policy" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Salary Deduction Policy:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label class="switch">
                                    <input type="checkbox" tabindex="5" name="uacc_ext_deduction_policy" id="uacc_ext_deduction_policy" value="1">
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
                                          $field_value = NULL;
                                       
                                       }
                                       ?>
                                    <input type="text" tabindex="6" name="uacc_ext_deduction_rate" id="uacc_ext_deduction_rate" class="form-control" placeholder="Deduction Rate(%)" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_deduction_rate'); ?>
                                 </div>
                                 <label for="uacc_ext_deduction_end_date" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3">Deduction End Date:</label>
                                 <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <?php
                                       $field_value = NULL;
                                       $temp_value = set_value('uacc_ext_deduction_end_date');
                                       if (isset($temp_value) && !empty($temp_value)) {
                                          $field_value = $temp_value;
                                       } else {
                                          $field_value = NULL;
                                       
                                       }
                                       ?>
                                    <input type="text" tabindex="7" name="uacc_ext_deduction_end_date" id="uacc_ext_deduction_end_date" class="form-control" placeholder="Deduction End Date" value="<?php echo $field_value; ?>">
                                    <?php echo form_error('uacc_ext_deduction_end_date'); ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane" id="colored-justified-tab2">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
                  <div class="panel panel-white">
                     <div class="panel-heading">
                        <h4 class="text-semibold panel-title theme-color">
                           Education Qualification
                        </h4>
                     </div>
                     <div class="panel-body qualification">
                        <div class="form-group">
                           <input type="text" name="add_emp_quli_error_count" id="add_emp_quli_error_count" class="hidden" value="0">
                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                              <select class="select" name="course_name" id="course_name" <?= $dis_readonly_field; ?> data-placeholder="Select Qualification/Course/Degree" >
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
                              <input type="text" class="form-control" name="board_name" id="board_name" <?= $dis_readonly_field; ?> placeholder="Board/University/Institute">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <input type="text" class="form-control" name="passing_year" <?= $dis_readonly_field; ?> id="passing_year" placeholder="Year" onkeypress="return isNumberCheck(event,'qua_year')">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <input type="text" class="form-control" name="perce" id="perce" <?= $dis_readonly_field; ?> placeholder="Percentage" onkeypress="return isNumberCheck(event,'percentage')">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                              <a  class="btn theme-bg-color btn-labeled add-qua" <?= $dis_readonly_field; ?> ><b><i class="icon-plus3"></i></b> Add</a>
                           </div>
                        </div>
                        <table id="all_user_list" class="table table-responsive" cellspacing="0" width="100%">
                           <thead>
                              <tr>
                                 <th>Qualification/Course/Degree</th>
                                 <th>Board/University/Institute</th>
                                 <th>Year</th>
                                 <th>Percentage</th>
                                 <th>ACTION</th>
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
                                 <td><?php echo $value['percentage']; ?></td>
                                 <td>
                                    <ul class='icons-list'>
                                       <li><i class='icon-bin dlt-qua text-danger font-lg'></i></li>
                                    </ul>
                                 </td>
                              </tr>
                              <?php }
                                 }else{
                                    echo "<tr class='text-center' id='not_qua_avail'><td colspan='4'>No any qualification available</td></tr>";
                                 }?>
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
                        <div class="form-group">
                           <input type="text" name="work_exp_error_count_record" id="work_exp_error_count_record" class="hidden" value="<?php echo $work_exp_error_count_record; ?>">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="1" name="comapny" id="comapny" placeholder="Company" <?= $dis_readonly_field; ?> >
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="2" name="designation" id="designation" placeholder="Designation" <?= $dis_readonly_field; ?> >
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="3" name="salary" id="salary" <?= $dis_readonly_field; ?> placeholder="Salary per annum" onkeypress="return isNumberCheck(event,'salary')">
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control daterange-basic" tabindex="4" <?= $dis_readonly_field; ?> name="exp_period" id="exp_period" placeholder="From-To">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" name="reason" <?= $dis_readonly_field; ?> tabindex="5" id="reason" placeholder="Reason For Leave">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="6" <?= $dis_readonly_field; ?> name="company_contact_details" id="company_contact_details" placeholder="Company Contact Details">
                           </div>
                        </div>
                        <div class="form-group">
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="7" <?= $dis_readonly_field; ?> name="hr_email_id" id="hr_email_id" placeholder="HR Email ID">
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                              <input type="text" class="form-control" tabindex="8" <?= $dis_readonly_field; ?> name="reporting_manager_name_id" id="reporting_manager_name_id" placeholder="Reporting Manager Name and EmailID">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <a tabindex="9" <?= $dis_readonly_field; ?> class="btn theme-bg-color btn-labeled add-we"><b><i class="icon-plus3"></i></b> Add</a>
                           </div>
                        </div>
                        <table id="all_user_list" class="table table-striped table-bordered table-responsive we-qu-table" cellspacing="0" width="100%">
                           <thead>
                              <tr class="we-qu-table-th">
                                 <th width="5%"></th>
                                 <th>Company Name<br/>(job title)</th>
                                 <th width="15%;">Salary Per Annum</th>
                                 <th>From To</th>
                                 <th width="10%">ACTION</th>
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
                                 <td>
                                    <ul class='icons-list text-center'>
                                       <li><i class='icon-bin dlt-we text-danger font-lg'></i></li>
                                    </ul>
                                 </td>
                              </tr>
                              <tr class="test" id="ex_inner_content_<?php echo $value['exp_id'] ?>" style="display: none;">
                                 <td colspan="5">
                                    <div class="panel-body">
                                       <p>Company Name:  <b><?php echo $value['company']; ?></b></p>
                                       <p>Designation:  <b><?php echo $value['designation']; ?></b></p>
                                       <p>Salary Per Annum::  <b><?php echo "$ ". $value['salary']; ?></b></p>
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
                                    echo "<tr class='emp_user_tr_cls text-center' id='not_exp_avail'><td colspan='5'>No any work experience available</td></tr>";
                                 }?>
                           </tbody>
                        </table>
                        <div style="height: 20px;"></div>
                     </div>
                  </div>
               </div>
               <!-- </fieldset> -->
            </div>
            <?php /* ?>		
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_open_project_username'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_open_project_username" id="uacc_ext_account_open_project_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_open_project_password'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_open_project_password" id="uacc_ext_account_open_project_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_spark_username'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_spark_username" id="uacc_ext_account_spark_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_spark_password'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_spark_password" id="uacc_ext_account_spark_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_email_username" id="uacc_ext_account_email_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_email_password" id="uacc_ext_account_email_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_mentis_username'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_mentis_username" id="uacc_ext_account_mentis_username" class="form-control" placeholder="Username" value="<?php echo $field_value; ?>">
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
                                       	$field_value = NULL;
                                       	if ($Edit) {
                                       		$field_value = $profile_data['uacc_ext_account_mentis_password'];
                                       	}
                                       }
                                       ?>
                                    <input type="text" name="uacc_ext_account_mentis_password" id="uacc_ext_account_mentis_password" class="form-control" placeholder="Password" value="<?php echo $field_value; ?>">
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
                              <a href="JavaScript:Void(0);" class="btn theme-bg-color btn-labeled add-cred"><b><i class="icon-plus3"></i></b> Add</a>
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
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <div class="" style="padding: 40px;">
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
                     <div class="panel-body">
                        <label class="bank_note" style="padding-left: 7px;">Note: Please make sure bank details are correct as salary get credited into this account till you have salary account open by SDL.</label>
                        <div class="form-group">
                           <label for="uacc_ext_bank_username" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Name As Per Bank Account:</label>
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
                              <input type="text" name="uacc_ext_bank_username" id="uacc_ext_bank_username" class="form-control" placeholder="Name As Per Bank Account" <?= $dis_readonly_field; ?> value="<?php echo $field_value; ?>">
                              <?php echo form_error('uacc_ext_bank_username'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_name" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Bank Name:</label>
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
                              <input type="text" name="uacc_ext_bank_name" id="uacc_ext_bank_name" class="form-control" <?= $dis_readonly_field; ?> placeholder="Bank Name" value="<?php echo $field_value; ?>">
                              <?php echo form_error('uacc_ext_bank_name'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_branch_name" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">Branch Name:</label>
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
                              <input type="text" name="uacc_ext_bank_branch_name" id="uacc_ext_bank_branch_name" class="form-control" placeholder="Branch Name" <?= $dis_readonly_field; ?> value="<?php echo $field_value; ?>">
                              <?php echo form_error('uacc_ext_bank_branch_name'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_acc_no" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">A/C No:</label>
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
                              <input type="text" name="uacc_ext_bank_acc_no" <?= $dis_readonly_field; ?> onkeypress="return isNumberCheck(event,'acc_no')" id="uacc_ext_bank_acc_no" class="form-control" placeholder="A/C No" value="<?php echo $field_value; ?>">
                              <?php echo form_error('uacc_ext_bank_acc_no'); ?>
                           </div>
                        </div>
                        <div class="form-group">
                           <label for="uacc_ext_bank_isfc_code" class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 bank-label-cls">IFSC Code:</label>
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
                              <input type="text" name="uacc_ext_bank_isfc_code" <?= $dis_readonly_field; ?> id="uacc_ext_bank_isfc_code" class="form-control" placeholder="IFSC Code" value="<?php echo $field_value; ?>">
                              <?php echo form_error('uacc_ext_bank_isfc_code'); ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php /* <div class="tab-pane" id="colored-justified-tab6">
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
                                  type="text"
                                  <?php
                                  //add hardware and software field is required date:- 07/03/2022 
                                  //echo ((isset($attr_value["aatb_is_require"]) && boolval($attr_value["aatb_is_require"])) ? 'required="required"' : NULL); ?>
                                  <?php echo 'required="required"'; ?>
                                  class="form-control"/>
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
            </div> */ ?>
            <div class="tab-pane" id="colored-justified-tab7">
               <div class="tab-pane" id="colored-justified-tab7">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content">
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
            <?php /* ?><div class="tab-pane" id="colored-justified-ad-user-tab">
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
                              <div class="form-group">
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
                                       <div class="multi-select-full">
                                          <select class="multiselect" tabindex="15" multiple name="user_group[]" id="user_group"  data-placeholder="Select User Role">
                                             <option value="" disabled="disabled">Choose user role</option>
                                             <?php foreach ($user_group_list as $key => $value) {?>
                                             <option value="<?=$value['ugrp_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['ugrp_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>>
                                                <?=$value['ugrp_name']?>
                                             </option>
                                             <?php }?>
                                          </select>
                                       </div>
                                       <?php echo form_error('user_group[]'); ?>
                                    </div>
                              </div>
                              
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div><?php  */ ?>
         </div>
         <div class="ln_solid"></div>
         <div class="static-footer-btn sticky">
            <div class="">
               <button type="submit" class="btn btn-success" name="submit" id="submit">Save</button>
               <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $link; ?>'">Cancel</button>
            </div>
         </div>
      </form>
      </div>
   </div>
</div>
<script type="text/javascript">
   var delete_work_exp =  '<?php echo $cnt["url"] . "deleteWorkExp/"; ?>';
   var delete_qualification =  '<?php echo $cnt["url"] . "deleteQualification/"; ?>';
   var add_qualification =  '<?php echo $cnt["url"] . "addQualification"; ?>';
   var add_work_exp =  '<?php echo $cnt["url"] . "addWorkExp"; ?>';
   var add_credentials =  '<?php echo $cnt["url"] . "addCredentials"; ?>';
   var delete_credentials =  '<?php echo $cnt["url"] . "deleteCredentials/"; ?>';
   var cand_id =  "<?php if ($Edit) {
      echo $profile_data['uacc_cand_id'];
      
      } else {
      echo $output_data['cand_id'];
      }?>";
</script>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/addemployee.js?v=20261204"></script>