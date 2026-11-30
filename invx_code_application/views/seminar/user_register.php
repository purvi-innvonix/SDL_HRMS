<?php
   $apply_for_list = get_apply_for_list();
   $logo_path_url = base_url() . $this->config->item("salary_logo_path");
   $orgLogo = getOrganizationLogo();
   $orgLogoPath = $logo_path_url.$orgLogo;
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <!-- Meta, title, CSS, favicons, etc. -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png"/>
      <title>Innvonix Technologies</title>
      <!-- Bootstrap -->
      <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Font Awesome -->
      <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
      <!-- iCheck -->
      <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
      <!-- Custom Theme Style -->
      <link href="<?php echo base_url(); ?>assets/css/outer.css" rel="stylesheet" type="text/css">
      <link href="<?php echo base_url(); ?>assets/css/layout.min.css" rel="stylesheet" type="text/css">
   </head>
   <body class="bg-white" id="body">
      <nav class="navbar navbar-expand-lg bg-white" id="header">
         <div class="container">
            <div class="row">
               <div class="col-xs-12 col-md-5">
               </div>
               <div class="col-xs-12 col-md-7">
                  <div class="headre-title">
                     <h4>Seminar Registration Form</h4>
                  </div>
               </div>
            </div>
         </div>
      </nav>
      <div class="main-page">
         <div class="page-content">
            <div class="container">
                     <div class="row logo_section">
                        <a href="<?php echo base_url() ?>powerups-seminar/" class="d-inline-block">
                           <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo" class="form-logo" height="60px">
                           <?php /*<img src="<?php echo base_url() ?>assets/images/invx_logo1.png" alt="Logo" class="form-logo"> */?>
                        </a>
                     </div>
               <div class="form-band">
                  <div class="row">
                     <div class="col-xs-12 col-md-10 col-lg-8">
                        <form class="form-horizontal seminar_form" role="form" method="post" autocomplete="off" action="<?php echo base_url() . 'powerups-seminar'; ?>" name="seminar_form" id="seminar_form" style="margin-top: 5px">
                           <div class="form-group">
                              <label for="firstName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label" >First Name:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <input type="text" name="firstName" class="form-control" id="firstName" placeholder="First Name" value="" data-parsley-required-message="Please enter first name"  maxlength="25" autocomplete="off">
                                 <?php echo form_error('firstName'); ?>
                              </div>
                           </div>
                           <div class="form-group">
                              <label for="lastName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Last Name:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Last Name" value=""  maxlength="25" autocomplete="off">
                                 <?php echo form_error('lastName'); ?>
                              </div>
                           </div>
                           <div class="form-group">
                              <label for="email" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Email:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <input type="text" name="email" class="form-control" id="email" placeholder="Email" value="" >
                                 <?php echo form_error('email'); ?>
                              </div>
                           </div>
                           <div class="form-group">
                              <label for="contactno" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Contact No:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <input type="text" name="contactno"  class="form-control" id="contactno" placeholder="Contact No" value="">
                                 <?php echo form_error('contactno'); ?>
                              </div>
                           </div>
                           <div class="form-group gender_div">
                             
                              <label for="gender" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Gender:<span class="required">*</span></label>
                              <div class="gender-content">
                                 <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12 padding-t-10" >
                                    <label class="label-regular"><input type="radio" name="gender" value="male" ><span> Male</span></label>
                                 </div>
                                 <div class="col-lg-6 col-md-3 col-sm-3 col-xs-12 padding-t-10 gend_option">
                                    <label class="label-regular"><input type="radio" name="gender" value="female"><span> Female</span></label>
                                 </div>
                              </div>
                             
                           </div>
                           <span class="errorTxt"></span>
                              <?php echo form_error('gender'); ?>
                           <div class="form-group">
                              <label class="control-label col-sm-4 col-lg-4 col-md-4 col-xs-6" for="cand_level">Interested For:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <select class="form-control" data-placeholder="Select Interested For" name="canda_apply_for" id="canda_apply_for">
                                 <?php
                                    if (isset($apply_for_list) && !empty($apply_for_list) && count($apply_for_list) > 0) {
                                        $user_group = set_value('canda_apply_for');
                                        if (!isset($user_group) || empty($user_group)) {
                                            $user_group = ($is_update ? $update_data['canda_apply_for'] : NULL);
                                        }
                                        if (!(isset($user_group) && !empty($user_group))) {
                                            echo "<option value='' selected='selected' disabled='disabled'>Select Interested For</option>";
                                        }
                                        foreach ($apply_for_list as $key => $value) {
                                            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['car_id'])) ? "selected='selected'" : "") . "value='" . $value['car_id'] . "'>" . $value['car_name'] . "</option>";
                                        }
                                    }
                                    ?>
                                 </select>
                                 <?php echo form_error('canda_apply_for'); ?>
                              </div>
                           </div>
                           <div class="form-group">
                              <label for="exp_year" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label">Experience:<span class="required">*</span></label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                       <select class="form-control" name="exp_year" id="exp_year" value="">
                                          <option value="" selected="selected" disabled="disabled">Year</option>
                                          <option value="0">0 Year</option>
                                          <option value="1">1 Year</option>
                                          <option value="2">2 Year</option>
                                          <option value="3">3 Year</option>
                                          <option value="4">4 Year</option>
                                          <option value="5">5 Year</option>
                                          <option value="6">6 Year</option>
                                          <option value="7">7 Year</option>
                                          <option value="8">8 Year</option>
                                          <option value="9">9 Year</option>
                                          <option value="10">10 Year</option>
                                          <option value="11">11 Year</option>
                                          <option value="12">12 Year</option>
                                          <option value="13">13 Year</option>
                                          <option value="14">14 Year</option>
                                          <option value="15">15 Year</option>
                                          <option value="16">16 Year</option>
                                          <option value="17">17 Year</option>
                                          <option value="18">18 Year</option>
                                          <option value="19">19 Year</option>
                                          <option value="20">20 Year</option>
                                       </select>
                                       <?php echo form_error('exp_year'); ?>
                                    </div>
                                    <div class="padding-top col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                       <?php
                                          $field_value = NULL;
                                          $temp_value = set_value('exp_month');
                                          if (isset($temp_value) && !empty($temp_value)) {
                                              $field_value = $temp_value;
                                          }
                                          ?>
                                       <select class="form-control" name="exp_month" id="exp_month" value="">
                                          <option disabled="true" selected>Month</option>
                                          <option value="0">0 Month</option>
                                          <option value="1">1 Month</option>
                                          <option value="2">2 Month</option>
                                          <option value="3">3 Month</option>
                                          <option value="4">4 Month</option>
                                          <option value="5">5 Month</option>
                                          <option value="6">6 Month</option>
                                          <option value="7">7 Month</option>
                                          <option value="8">8 Month</option>
                                          <option value="9">9 Month</option>
                                          <option value="10">10 Month</option>
                                          <option value="11">11 Month</option>
                                       </select>
                                       <?php echo form_error('exp_month'); ?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group">
                              <label for="firstName" class="col-sm-4 col-lg-4 col-md-4 col-xs-6 control-label" >Linkedin Profile:</label>
                              <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                                 <input type="text" name="linkedin_profile" class="form-control" id="linkedin_profile" placeholder="Linkedin Profile" value="">
                                 <?php echo form_error('linkedin_profile'); ?>
                              </div>
                           </div>
                           <div class="row text-center">
                              <div class="col-xs-12">
                                 <!-- <div class=" pull-left"> -->
                                 <button type="submit" class="btn btn-primary" name="register" id="register" >Register</button>
                                 <!-- </div> -->
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      </div>
      <div class="page-content py-3 py-lg-4">
         <div class="content footer" style="display:none;">
         </div>
      </div>
      <div class="nims_copyright_wrp bg-black">
         <div class="container">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
               <div class="dcr_pipeline text-center text-capitalize">
                  <p class="h5">
                     All Rights Reserved <span class="copyright-symbol">&#169;</span> Innvonix Technologies 2019.
                  </p>
               </div>
            </div>
         </div>
      </div>

        <!-- jQuery -->
        <script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script> 
        <script src="<?php echo base_url(); ?>assets/js/validation/validate.min.js"></script>

        <script type="text/javascript">

         $( document ).ready(function() {

            $.validator.addMethod('customphone', function (value, element) {
               return this.optional(element) || /^[+-]?\d+$/.test(value);
            }, "Please enter a valid phone number");

            $.validator.addMethod("exactlength", function(value, element, param) {
               return this.optional(element) || value.length == param;
            }, $.validator.format("Please enter exactly {0} characters."));

            $.validator.addMethod("emailValidation", function (value, element) {
               return this.optional(element) || /^[+a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i.test(value);
            });

           $('.seminar_form').validate({
              rules: {
               firstName: "required",
               lastName: "required",
               email: {
                  required: true,
                  emailValidation: true,
               },
               contactno:{
                  required: true,
                  customphone: true,
                  exactlength: 10,
               },
               gender: "required",
               canda_apply_for: "required",
               exp_year: "required",
               exp_month: "required",
               },

               messages: {
                  firstName: "Please enter your first name",
                  lastName: "Please enter your last name",
                  email: "Please enter a valid email address",
                  email: {
                     required: "Please enter email address",
                     emailValidation: "Please enter valid email address",
                  },
                  contactno: {
                     required: "Please enter contact number",
                     customphone: "Only numbers are allowed",
                     exactlength: "Please enter 10 digit contact number",
                  },
                  gender: "Please select gender",
                  canda_apply_for: "Please select interested for",
                  exp_year: "Please select experience year",
                  exp_month: "Please select experience month",
               },
               errorPlacement: function(error, element) {
                if (element.attr("name") == "gender" )
                    error.insertAfter(".gender-content");
                else
                    error.insertAfter(element);
            },
            submitHandler: function(form) {
              form.submit();
            }
            });
         });
        </script>    

   </body>
</html>