<?php
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    	$update_data = $output_data["update_data"];
    	$is_update = TRUE;
    }
    
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    	$cnt_settings = $output_data["cnt_settings"];
    	$cnt = $cnt_settings["cnt"];
    	$cnt_child = $cnt_settings["child"];
    	$child = NULL;
    	$is_cnt_settings = TRUE;
    }
    ?>
<style type="text/css">
    /* #parsley-id-21 .parsley-required:before{
    display:none !important;
    } */
    .serheight .tokenfield{
    min-height: 100px;
    }
    .panel-heading {
    padding: 0px;
    }
    #service{
    display: none; 
    }
    #vendor-service-err .parsley-errors-list, #vendor-contact-err .parsley-errors-list{
    margin-left: 25%;
    }
    #vendor-firstname-err .parsley-errors-list, #vendor-lastname-err .parsley-errors-list{
    margin-left: 17%;
    }
    .ven-no-err{
    margin-left: 26%;
    color: red;
    }
    .ven-bank-no-err{
    margin-left: 35%;
    color: red;
    }
    #contact_number{
    display: none;
    }
    .tokenfield .token-input{
        min-width: 300px !important;
    }
    .beneficiary-ac-field {
    display: flex;
    flex-direction:column;
    }
    .benefeciary-ac-span{
    position:absolute;
    right:8px;
    }
    .required{
        color:red;
    }
    .beneficiary_name{
        display:flex;
        align-items:center;
        gap:5px;
        justify-content:end;
    }
    input[type="checkbox"] {
        margin: 0px 0 0;
        margin-top: 1px \9;
        line-height: normal;
    }
    .help-block {
        display: block;
        margin-top: 0px;
        margin-bottom: 0px;
        color: #737373;
    }
    .beneficiary_name_checkbox{
        display:flex;
        gap:5px;
        align-items:center;
        padding-left:1px;
    }
    .beni-name-same{
        display:flex;
        flex-direction : column;
    }
    .ifsc_code_error{
        display: flex;
        flex-direction: column;
    }
    
</style>
<?php $this->load->view("templates/flash_messages");?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php
                    if ($is_update) {
                    	echo "<h3>" . "Update " . $cnt["full_title"] . "</h3>";
                    } else {
                    	echo "<h3>" . "Add " . $cnt["full_title"] . "</h3>";
                    }
                    ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" enctype="multipart/form-data" action="<?php echo current_full_url(); ?>">
                <div class="col-lg-6">    
                    <h4>Vendor Details</h4>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('first_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['first_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="first_name">First Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="first_name" name="first_name"  type="text" required="required" data-parsley-required-message="Please Enter First Name"  class="form-control col-md-7 col-xs-12" placeholder=" First Name"/>
                            <?php echo form_error('first_name'); ?>
                        </div>
                        <div id="vendor-firstname-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('middle_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['middle_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="middle_name">Middle Name 
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="middle_name" name="middle_name"  type="text" class="form-control col-md-7 col-xs-12" placeholder=" Middle Name"/>
                            <?php echo form_error('middle_name'); ?>
                        </div>
                        <div id="vendor-middlename-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('last_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['last_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="last_name">Last Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="last_name" name="last_name"  type="text" required="required" data-parsley-required-message="Please Enter Last Name" class="form-control col-md-7 col-xs-12" placeholder="Last Name"/>
                            <?php echo form_error('last_name'); ?>
                        </div>
                        <div id="vendor-lastname-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('company_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['company_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="company_name">Company Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="company_name" name="company_name"  type="text" required="required" data-parsley-required-message="Please Enter Company Name" class="form-control col-md-7 col-xs-12" placeholder=" Company Name"/>
                            <?php echo form_error('company_name'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('type');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['type'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="type">Type Of Vendor<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="type" name="type"  type="text" required="required" data-parsley-required-message="Please Enter Types Of Vendor" class="form-control col-md-7 col-xs-12" placeholder=" Type Of Vendor"/>
                            <?php echo form_error('type'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('email');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['email'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="email">Email Address<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="email" name="email"  type="email" required="required" data-parsley-required-message="Please Enter Email Address" class="form-control col-md-7 col-xs-12" placeholder=" Email"/>
                            <?php echo form_error('email'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('contact_number');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['contact_number'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="contact_number">Contact Number<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="contact_number" name="contact_number"  type="text" required="required" data-minLength="10" data-parsley-required-message="Please Enter Contact Number" data-parsley-errors-container="#vendor-contact-err" class="form-control col-md-7 col-xs-12 tokenfield" />    
                            <?php echo form_error('contact_number'); ?>
                        </div>
                    </div>
                    <div id="vendor-contact-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('service');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['service'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="service">Services Of Vendor<span class="required">*</span>
                        </label>
                        <div class="col-lg-8 col-md-9 col-sm-9 col-xs-12 serheight">
                            <input value="<?php echo $field_value; ?>" id="service" name="service" type="text" required="required" data-parsley-required-message="Please Enter Service Of Vendor" data-parsley-errors-container="#vendor-service-err" class="form-control col-md-7 col-xs-12 tokenfield"/>
                            <?php echo form_error('service'); ?>
                        </div>
                    </div>
                    <div id="vendor-service-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>
                    <div class="form-group">
                        <?php
                            $field_value = $imagePath = NULL;
                            $temp_value = set_value('doc_file');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['doc_file'] : NULL);
                            }
                            
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="doc_file">Visiting Card Image
                        </label>
                        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12">
                            <input id="doc_file" name="doc_file"  type="file"  class="form-control col-md-7 col-xs-12" />
                            <?php echo form_error('doc_file'); ?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <?php 
                                if($field_value){
                                    if(ENVIRONMENT == "production"){
                                        $imagePath = $cnt["url"]."get_aws_file/".$update_data['id'];
                                    }else{
                                        $imagePath = base_url().'files/vendor_doc/'.$field_value;
                                        //echo "<img src='".$imagePath;."' width='150' height='100'>";
                                    }
                                    echo "<a href='".$imagePath."' target='_blank' title='Download'> <i class=' icon-image5 font-offer-lg theme-color'></i></a>";
                                }
                                ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('address');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['address'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="address">Primary Address<span class="required">*</span>
                        </label>
                        <div class=" col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <textarea rows="4" type="text" id="address" name="address" class="form-control col-md-7 col-xs-12" required="required" data-parsley-required-message="Please Enter Primary Address " placeholder=" Primary Address "><?php echo $field_value; ?></textarea>
                            <?php echo form_error('address'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('description');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['description'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="description">Description
                        </label>
                        <div class=" col-lg-8 col-md-9 col-sm-9 col-xs-12">
                            <textarea rows="4" id="description" name="description" class="form-control tinymce_basic" placeholder=" Description"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('description');?>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?= $cnt['url']; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">

                    <h4>Bank Details</h4>

                    <!-- Bank Name -->
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('bank_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['bank_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12" for="bank_name">Bank Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="bank_name" name="bank_name"  type="text" required="required" data-parsley-required-message="Please Enter Bank Name" class="form-control col-md-7 col-xs-12" placeholder=" Bank Name"/>
                            <?php echo form_error('bank_name'); ?>
                        </div>
                    </div>

                    <!-- Branch Name -->
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('branch_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['branch_name'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12" for="branch_name">Branch Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="branch_name" name="branch_name"  type="text" required="required" data-parsley-required-message="Please Enter Branch Name" class="form-control col-md-7 col-xs-12" placeholder=" Branch Name"/>
                            <?php echo form_error('branch_name'); ?>
                        </div>
                    </div>

                    <!-- Beneficiary Name -->
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $company_name = $update_data['company_name'] ?? '';

                            $temp_value = set_value('beneficiary_name');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['beneficiary_name'] : NULL);
                            }

                            $checked = ($is_update && $field_value === $company_name) ? 'checked' : '';
                            $disabled = ($is_update && $field_value === $company_name) ? 'disabled' : '';
                        ?>


                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12 beneficiary_name" for="beneficiary_name">
                        Beneficiary Name
                           <span class="required">*</span>
                        </label>
                        

                            <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12 beni-name-same">
                                <input type="text" name="beneficiary_name" id="beneficiary_name" value="<?php echo $field_value; ?>" <?= $disabled ?>  required="required" data-parsley-required-message="Please Enter Beneficiary Name " class="form-control col-md-7 col-xs-12" placeholder="Beneficiary Name" maxlength="100"/>
                                <div class="beneficiary_name_checkbox"><input type="checkbox" id="beneficiary_name_checkbox"  name="beneficiary_name_checkbox" value="beneficiary_name_checkbox" <?= $checked ?>><small class="help-block">Beneficiary name same as company name</small></div>
                                <?php echo form_error('beneficiary_name'); ?>
                            </div>
                       
                        <div id="vendor-beneficiaryname-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>

                    </div>

                    
                    <!-- Beneficiary A/c No. -->
                    <div class="form-group">
                    <?php
                        $field_value = NULL;
                        $temp_value = set_value('beneficiary_ac_no');
                        if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                        } else {
                        $field_value = ($is_update ? $update_data['beneficiary_no'] : NULL);
                        }
                        ?>
                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12" for="email">Beneficiary A/c No.<span class="required">*</span>
                        </label>
                        <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12 beni-ac-no pass-input-cls">
                            <div class="beneficiary-ac-field " >
                            <input type="text" name="beneficiary_ac_no" autocomplete="off" id="beneficiary_ac_no" class="form-control cre-pass masked" value="<?php echo $field_value; ?>" required="required" data-parsley-required-message="Please Enter Beneficiary A/c no. " placeholder="Beneficiary A/c No." data-parsley-maxlength="18"/>    
                            <!-- <span class="input-group-btn benefeciary-ac-span">
                                    <button class="btn btn-default reveal" type="button">
                                        <i id="accnumber_toggle" title="Account Number" class="glyphicon glyphicon-eye-close"></i>
                                    </button>
                                </span> -->
                            </div>
                            <?php echo form_error('beneficiary_ac_no'); ?>
                        </div>
                        <div id="vendor-beneficiaryno-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>

                    </div>

                    <!-- Confirm A/c No. -->
                    <div class="form-group">
                     
                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12" for="confirm_ac_no">Confirm A/c No.<span class="required">*</span>
                        </label>
                        <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="confirm_ac_no" id="confirm_ac_no" value="<?php echo $field_value; ?>"  required="required"    data-parsley-equalto="#beneficiary_ac_no" data-parsley-equalto-message="Confirm A/C Number must match Beneficiary A/C Number."
                            data-parsley-required-message="Please Confirm A/c No." class="form-control col-md-7 col-xs-12" placeholder="Confirm A/c No." data-parsley-maxlength="18"/>
                            <?php echo form_error('confirm_ac_no'); ?>
                        </div>
                        <div id="vendor-confirmno-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div>

                    </div>

                    <!-- IFSC Code -->
                    <div class="form-group">
                    <?php
                        $field_value = NULL;
                        $temp_value = set_value('ifsc_code');
                        if (isset($temp_value) && !empty($temp_value)) {
                        $field_value = $temp_value;
                        } else {
                        $field_value = ($is_update ? $update_data['ifsc_code'] : NULL);
                        }
                        ?>
                        <label class="control-label col-lg-4 col-md-3 col-sm-3 col-xs-12" for="email">IFSC Code<span class="required">*</span>
                        </label>
                        <div class="col-lg-7 col-md-9 col-sm-9 col-xs-12 ifsc_code_error">
                            <div>
                                <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" maxlength="11" value="<?php echo $field_value; ?>" required="required" required data-parsley-pattern="^[A-Z]{4}0[A-Z0-9]{6}$" data-parsley-required-message="Please Enter IFSC Code" placeholder="IFSC Code"/>
                            </div>
                            
                            <div>
                                <span id="ifsc-error" style="color:red;display:none;">Enter a valid IFSC code (e.g., SBIN0001234)</span>
                            </div>
                            <?php echo form_error('ifsc_code'); ?>
                        </div>

                    </div>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/limitless_1/js/plugins/forms/tags/tagsinput.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/limitless_1/js/plugins/forms/tags/tokenfield.min.js'; ?> "></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $("#contact_number-tokenfield").bind("keypress", function (e) {
              var keyCode = e.which ? e.which : e.keyCode   
              if (!(keyCode >= 48 && keyCode <= 57)) {
                $("#vendor-contact-err").html("<p class='ven-no-err error'>only numeric number allow</p>");
                setTimeout(function(e){
                    $("#vendor-contact-err").html("");
                },4000);
                return false;
              }else{
                $("#vendor-contact-err").html("");
              }
          });
        $("#service-tokenfield").bind("keypress", function (e) {   
            var regex = new RegExp("^[a-zA-Z ]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();
                $("#vendor-service-err").html("<p class='ven-no-err error'>only alphabet value allow</p>");
                setTimeout(function(e){
                    $("#vendor-service-err").html("");
                },4000);
                return false;
            }else{
                $("#vendor-service-err").html("");
            }
        });
        $("#first_name").bind("keypress", function (e) {   
            var regex = new RegExp("^[a-zA-Z ]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();  
                $("#vendor-firstname-err").html("<p class='ven-no-err error'>only alphabet value allow</p>");
                setTimeout(function(e){
                    $("#vendor-firstname-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-firstname-err").html("");
            }
        });
        $("#middle_name").bind("keypress", function (e) {   
            var regex = new RegExp("^[a-zA-Z ]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();
                $("#vendor-middlename-err").html("<p class='ven-no-err error'>only alphabet value allow</p>");
                setTimeout(function(e){
                    $("#vendor-middlename-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-middlename-err").html("");
            }
        });
        $("#last_name").bind("keypress", function (e) {   
            var regex = new RegExp("^[a-zA-Z ]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();
                $("#vendor-lastname-err").html("<p class='ven-no-err error'>only alphabet value allow</p>");
                setTimeout(function(e){
                    $("#vendor-lastname-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-lastname-err").html("");
            }
        });
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
           
        });
    
        var department_privilege_list = $('#all_user_list').DataTable({
            keys: true,
            "order": [[2, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [3]}],
        });
    
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
        }); 
    });
    
    /*$('#contact_number')
    	.on('tokenfield:createdtoken', function (e) {
    		var re = /^\d{10}$/;
    		var valid = re.test(e.attrs.value)
    		if (!valid) {
              $("#vendor-contact-err").html('');
              $("#contact_number").addClass('parsley-error');
              $("#vendor-contact-err").html("<p class='ven-no-err error'>Contact no should be in 10 digits</p>");
              $("#contact_number-tokenfield").prop('required',true);
              $("#parsley-id-21").hide();
              $("#contact_number-tokenfield").attr('data-parsley-required-message','');
              $("#parsley-id-21").remove();
             // $("#parsley-id-21").push();
                return false;
    		}
            else{
            $("#contact_number-tokenfield").remove('required',false);
            }
    	})
    .tokenfield();*/
    $('#contact_number').tokenfield();
    $('#service').tokenfield();
</script>
<script type="text/javascript">
    
    $(document).ready(function () {
        tinymce.init({
            selector: '.tinymce_basic',
            height: 200,
            theme: 'modern',
            // plugins: [
            //     'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            //     'searchreplace wordcount visualblocks visualchars code fullscreen',
            //     'insertdatetime media nonbreaking save table contextmenu directionality',
            //     'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            // ],
            toolbar1: 'bold italic underline| alignleft aligncenter alignright alignjustify | bullist numlist',
            // toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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

    //    Created By : purvi patel 
    //    Date: 7/05/2025

    // Beneficiary Name Frontend-side validation
    $("#beneficiary_name").bind("keypress", function (e) {   
            var regex = new RegExp("^[a-zA-Z ]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();  
                $("#vendor-beneficiaryname-err").html("<p class='ven-bank-no-err error'>only alphabet value allow</p>");
                setTimeout(function(e){
                    $("#vendor-beneficiaryname-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-beneficiaryname-err").html("");
            }
    });

    $("#beneficiary_name").on("change", function () {
        $(this).parsley().reset();
    });

    // Beneficiary Account Number Frontend-side validation
    $("#beneficiary_ac_no").bind("keypress", function (e) {   
            var regex = new RegExp("^[0-9]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key)) {
                event.preventDefault();  
                $("#vendor-beneficiaryno-err").html("<p class='ven-bank-no-err error'>only numeric value allow</p>");
                setTimeout(function(e){
                    $("#vendor-beneficiaryno-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-beneficiaryno-err").html("");
            }
    });

    // Confirm Account Number Frontend-side validation
    $("#confirm_ac_no").bind("keypress", function (e) {   
            var regex = new RegExp("^[0-9]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key) ) {
                event.preventDefault();  
                $("#vendor-confirmno-err").html("<p class='ven-bank-no-err error'>only numeric value allow</p>");
                setTimeout(function(e){
                        $("#vendor-confirmno-err").html("");
                },2500);
                return false;
            }else{
                $("#vendor-confirmno-err").html("");
            }
    });

    // Prevent from Pasting Confirm Password 
    $('#confirm_ac_no').on('paste',function(e){
            e.preventDefault();
    });

    // Prevent from pasting alphabet words
    $('#beneficiary_ac_no , #confirm_ac_no ').on('input', function () {
            let val = $(this).val();
            val = val.replace(/\D/g, '');
            $(this).val(val);   
    });

    // IFSC Code Validation 
    $('#ifsc_code').on('input', function () {
            let ifsc = $(this).val().toUpperCase();
            $(this).val(ifsc); // auto uppercase
            let regex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
            if (ifsc.length === 11 && regex.test(ifsc)) {
                $('#ifsc-error').hide();
                $(this).removeClass('is-invalid');
            } else {
                $('#ifsc-error').show();
                $(this).addClass('is-invalid');
            }
    });

    // Beneficiary account number password toggle function 
    // $('#accnumber_toggle').click(function(){
    //         if($(this).hasClass('glyphicon-eye-close')){ 
    //             $('#beneficiary_ac_no').removeClass('masked');
    //             $(this).removeClass('glyphicon-eye-close');
    //             $(this).addClass('glyphicon-eye-open');
    //             $('#beneficiary_ac_no').attr('type','text');
    //         }else{
    //             $('#beneficiary_ac_no').addClass('masked');
    //             $(this).removeClass('glyphicon-eye-open');
    //             $(this).addClass('glyphicon-eye-close');
    //             $('#beneficiary_ac_no').attr('type','password');
    //         }
    // });

    // Checkbox click event 
    $('#beneficiary_name_checkbox').on('change', function () {
            if ($(this).is(':checked')) {
                $('#beneficiary_name').val($('#company_name').val());
                $('#beneficiary_name').prop('disabled', true);
                $('#beneficiary_name').parsley().reset();
                $(this).closest('.beni-name-same').find('.filed_error').html("").hide();
            } else {
                $('#beneficiary_name').val('');
                $('#beneficiary_name').prop('disabled', false);

            }
        });

        $('#company_name').on('input', function () {
            if ($('#beneficiary_name_checkbox').is(':checked')) {
                $('#beneficiary_name').val($(this).val());
            }
        });

     // tooltip popover for checkbox
     $(function(){
             $('body').popover({
                selector: '[data-toggle="popover"]',
                trigger: 'hover',
                container:'body',
                html: true,
                animation:false
             }).on('hide.bs.popover', function () {
                if ($(".popover:hover").length) {
                        return false;
                }                
            }); 
                                            
            $('body').on('mouseleave', '.popover', function(){
                     $('.popover').popover('hide');
            });
     }); 


</script>   