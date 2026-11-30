<?php
$uacc_id;
$uacc_active;
$uacc_suspend;
$generate_letter_url = base_url()."user/appoinment_letter_generate";
$get_user_letters_data = base_url()."user/get_user_letters_data";
$training_letter_generate = base_url()."user/ajaxTrainingLetterGenerate";
$confirmation_letter_generate = base_url()."user/ajaxConfirmationLetterGenerate";
$designation_upgrade_letter_generate = base_url()."user/ajaxDesignationUpgradeLetterGenerate";
$appraisal_letter_generate = base_url()."user/ajaxAppraisalLetterGenerate";
$experience_letter_generate = base_url()."user/ajaxExperienceLetterGenerate";
$relieving_letter_generate = base_url()."user/ajaxRelievingLetterGenerate";
$load_document_page =  base_url()."user/load_document_page";
$get_letter_sub_templete = base_url()."user/get_user_sub_templetes";
$generate_create_document_letter = base_url()."user/generate_create_document_letter";

$appoinment_key = $this->appointment_letter_key;
$probation_from_training_key = $this->probation_from_training;
$desingation_upgrade_letter_key = $this->desingation_upgrade_letter_key;
$confirmation_letter_key = $this->confirmation_letter_key;
$appraisal_letter_key = $this->appraisal_letter_key;
$experience_letter_key = $this->experience_letter_key;
$relieving_letter_key = $this->relieving_letter_key;
?>
<!-- Appointment letter Generation Modal -->
<div class="modal fade modal_password_cre" role="dialog" id="appoinment_letter_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class="appoinment_front_title">Appointment Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="form_letter_template" method="post" name="form_letter_template" class="form-horizontal form_letter_template" autocomplete="off" action="">
                    <div class="form-group col-xs-12 col-md-12 user_account_div" id="user_account_div">
                        <label for="name" class="control-label text-bold"><span class="appoinment_front_title">Appointment Letter</span> Template<span class="require-sym">*</span> </label>
                        <select class="select" name="letter_template" id="letter_template" data-placeholder="Select Appointment Letter Template">
                                <?php 
                                  $get_appoinment_temps = get_letter_templates($appoinment_key);
                                    if (isset($get_appoinment_temps) && !empty($get_appoinment_temps) && count($get_appoinment_temps) > 0) {
                                        echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Appointment Letter Template</option>";
                                      foreach ($get_appoinment_temps as $key => $value) {
                                        echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                      }
                                    } else {
                                      echo "<option value='' >Select Appointment Letter Template</option>";
                                    }
                                ?>
                        </select>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                        <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="letter_gen_submit" name="letter_gen_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End  Appointment letter Generation Modal  -->

<!-- Probation training letter template selection modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_training_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='training-front-title'>Training Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="training-letter-form" method="post" name="training-letter-form" class="form-horizontal training-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 training-letter-div" id="training-letter-div">
                    <label for="name" class="control-label text-bold"><span class='training-front-title'> Template</span><span class="require-sym">*</span> </label>
                    <select class="select" name="training_letter_temp" id="training_letter_temp" data-placeholder="Select Training Letter Template">
                            <?php 
                              $get_training_temps = get_letter_templates($probation_from_training_key);
                                if (isset($get_training_temps) && !empty($get_training_temps) && count($get_training_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Appointment Letter Template</option>";
                                  foreach ($get_training_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Training Letter Template</option>";
                                }
                            ?>
                    </select>
                </div> 
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="training_letter_submit_edit" name="training_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--EndProbation training letter Generation Modal  -->

<!--  Confirmation letter from Probation period selection modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_confirmation_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='confirmation-front-title'>Confirmation Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="confirmation-letter-form" method="post" name="confirmation-letter-form" class="form-horizontal confirmation-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 confirmation-letter-div" id="confirmation-letter-div">
                    <label for="name" class="control-label text-bold"><span class='confirmation-front-title'>Confirmation Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="confirmation_letter_temp" id="confirmation_letter_temp" data-placeholder="Select Confirmation Letter Template">
                            <?php 
                              $get_confirmation_temps = get_letter_templates($confirmation_letter_key);
                                if (isset($get_confirmation_temps) && !empty($get_confirmation_temps) && count($get_confirmation_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Confirmation Letter Template</option>";
                                  foreach ($get_confirmation_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Confirmation Letter Template</option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="confirmation_letter_submit_edit" name="confirmation_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--End Confirmation letter Generation Modal  -->

<!--  Designation Upgrade letter modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_designation_upgrade_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='designation-upgrade-front-title'>Designation Upgrade Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="designation-upgrade-letter-form" method="post" name="designation-upgrade-letter-form" class="form-horizontal designation-upgrade-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 designation-upgrade-letter-div" id="designation-upgrade-letter-div">
                    <label for="name" class="control-label text-bold"><span class='designation-upgrade-front-title'>Designation Upgrade Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="designation_upgrade_letter_temp" id="designation_upgrade_letter_temp" data-placeholder="Select Designation Upgrade Letter Template">
                            <?php 
                              $get_desingation_upgrade_temps = get_letter_templates($desingation_upgrade_letter_key);
                                if (isset($get_desingation_upgrade_temps) && !empty($get_desingation_upgrade_temps) && count($get_desingation_upgrade_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Designation Upgrade Letter Template</option>";
                                  foreach ($get_desingation_upgrade_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Designation Upgrade Letter Template</option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="designation_upgrade_letter_submit_edit" name="designation_upgrade_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--End Designation Upgrade Modal-->

<!--  Appraisal letter modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_appraisal_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='appraisal-front-title'>Appraisal Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="appraisal-letter-form" method="post" name="appraisal-letter-form" class="form-horizontal appraisal-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 appraisal-letter-div" id="appraisal-letter-div">
                    <label for="name" class="control-label text-bold"><span class='appraisal-front-title'>Appraisal Letter</span> Template<span class="require-sym">*</span> </label>
                    <select class="select" name="appraisal_letter_temp" id="appraisal_letter_temp" data-placeholder="Select Appraisal Letter Template">
                            <?php 
                              $get_appraisal_temps = get_letter_templates($appraisal_letter_key);
                                if (isset($get_appraisal_temps) && !empty($get_appraisal_temps) && count($get_appraisal_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Appraisal Letter Template</option>";
                                  foreach ($get_appraisal_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Appraisal Letter Template</option>";
                                }
                            ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="appraisal_letter_submit_edit" name="appraisal_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--End Appraisal letter Generation Modal -->

<!-- Experience letter modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_experience_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='experience-front-title'>Experience Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="experience-letter-form" method="post" name="experience-letter-form" class="form-horizontal experience-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 experience-letter-div" id="experience-letter-div">
                    <label for="name" class="control-label text-bold"><span class='experience-front-title'> Template</span><span class="require-sym">*</span> </label>
                    <select class="select" name="experience_letter_temp" id="experience_letter_temp" data-placeholder="Select Experience Letter Template">
                            <?php 
                              $get_exp_temps = get_letter_templates($experience_letter_key);
                                if (isset($get_exp_temps) && !empty($get_exp_temps) && count($get_exp_temps) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Experience Letter Template</option>";
                                  foreach ($get_exp_temps as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Experience Letter Template</option>";
                                }
                            ?>
                    </select>
                </div> 
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="experience_letter_submit_edit" name="experience_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--End Experience letter Generation Modal -->

<!-- Experience letter modal -->
<div class="modal fade modal_password_cre" role="dialog" id="edit_relieving_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold"><span class='relieving-front-title'>Relieving Letter</span></h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
              <form id="relieving-letter-form" method="post" name="relieving-letter-form" class="form-horizontal relieving-letter-form" autocomplete="off" action="">
                <div class="form-group col-xs-12 col-md-12 relieving-letter-div" id="relieving-letter-div">
                    <label for="name" class="control-label text-bold"><span class='relieving-front-title'> Template</span><span class="require-sym">*</span> </label>
                    <select class="select" name="relieving_letter_temp" id="relieving_letter_temp" data-placeholder="Select Relieving Letter Template">
                            <?php 
                              $get_relieving_temp = get_letter_templates($relieving_letter_key);
                                if (isset($get_relieving_temp) && !empty($get_relieving_temp) && count($get_relieving_temp) > 0) {
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Experience Letter Template</option>";
                                  foreach ($get_relieving_temp as $key => $value) {
                                    echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                  }
                                } else {
                                  echo "<option value='' >Select Relieving Letter Template</option>";
                                }
                            ?>
                    </select>
                </div> 
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                    <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn cancel-btn-modal" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="relieving_letter_submit_edit" name="relieving_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!--End Experience letter Generation Modal -->

<!-- Create Document letter Generation Modal -->
<div class="modal fade modal_password_cre" role="dialog" id="letter_dynamic_generate">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Create New Document</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="form_create_doc" method="post" name="form_create_doc" class="form-horizontal form_create_doc" autocomplete="off" action="">
                    <div class="form-group col-xs-12 col-md-12" id="main_letter_temp_div">
                        <label for="name" class="control-label text-bold">Main Letter Template<span class="require-sym">*</span> </label>
                        <select class="select" name="letter_main_template" id="letter_main_template" data-placeholder="Select Main Letter Template">
                                <?php 
                                  $getMainLetter = get_letter_type_main_letter();
                                    if (isset($getMainLetter) && !empty($getMainLetter) && count($getMainLetter) > 0) {
                                        echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Main Letter Template</option>";
                                      foreach ($getMainLetter  as $key => $value) {
                                        echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                      }
                                    } else {
                                      echo "<option value='' selected='selected'>Select Main Letter Template</option>";
                                    }
                                ?>
                        </select>
                    </div>

                    <div class="form-group col-xs-12 col-md-12 sub_letter_temp_div" id="sub_letter_temp_div">
                        <label for="name" class="control-label text-bold">Sub Letter Template<span class="require-sym">*</span> </label>
                        <select class="select" name="letter_sub_template" id="letter_sub_template" data-placeholder="Select Sub Letter Template">
                          <option value='0' disabled='disabled' >Select Sub Letter Template</option>
                        </select>
                    </div>

                    <div class="form-group col-xs-12 col-md-12">
                        <label for="to_date_letter" class="control-label text-bold">Date To<span class="require-sym">*</span></label>
                        <input type="text" name="to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn cancel-btn-modal dynamic-letter-cancel" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="letter_gen_submit" name="letter_gen_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End Create document letter Generation Modal  -->

<script type="text/javascript">
    var uacc_id = "<?php echo $uacc_id; ?>";
    var appoinment_key = "<?php echo $appoinment_key; ?>";
    var load_document_page = '<?php echo $load_document_page; ?>';
    let newDocApointKey = null;
    var getVal = null;

    //On click Appoinment letter open popup modal
    $(document).on('click', '#appoi-letter-btn', function(){
        newDocApointKey = null;
        getVal = null;
        var appoinment_front_title = $(this).attr('data-title');
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = $(this).attr('data-new-key');

        var get_data = get_letter_data(appoinment_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
            var letter_temp_id = get_data.letter_temp_id;
            var letter_current_date = get_data.letter_current_date;
            $('#appoinment_letter_modal #letter_template').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#appoinment_letter_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#appoinment_letter_modal #letter_template').attr('disabled', 'disabled');
              $('#appoinment_letter_modal #letter_template').val(letter_temp_id).trigger('change');
              // getVal = $("#letter_template").val();
              getVal = letter_temp_id;
            //}
        }
        $("#appoinment_letter_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.appoinment_front_title').text(appoinment_front_title);
        $("#body").css('overflow', 'hidden');
    });

    function get_letter_data(letter_type_key, uacc_id, is_new_doc_status = null, is_doc_new_key = null){
        var response;
        var url = "<?php echo $get_user_letters_data; ?>"
         $.ajax({
            url: url,
            type: "POST",
            async: false,
            data: {letter_type_key: letter_type_key, uacc_id: uacc_id, getStatusCode: is_new_doc_status, getDocNewKey: is_doc_new_key},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
              response = returnData.items;
            },
            error: function (xhr, ajaxOptions, thrownError) {
                 show_stack('error','Server encounter an error');
            },
            complete: function () {
              waitingDialog.hide();
            }
        });
        return response;
    }

    $(function() {
        $(".form_letter_template").validate({
          rules: {
            letter_template: "required",
            to_date_letter: "required",
          },
          messages: {
            letter_template: "Please select template",
            to_date_letter: "Please select to date",
          },
          errorPlacement: function(error, element) {
            if(element.attr("name") == "letter_template"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                error.insertAfter(element);
            }
          },
          submitHandler: function(form) {
              $.ajax({
                  url: '<?php echo $generate_letter_url; ?>',
                  type: 'POST',
                  data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
                  dataType: "json",
                  beforeSend: function () {
                    $('#appoinment_letter_modal #letter_gen_submit').attr('disabled', 'disabled');
                    $('#appoinment_letter_modal .cancel-btn-modal').attr('disabled', 'disabled');
                    $('#appoinment_letter_modal .letter-spinner').show();
                  },
                  success: function(returnData) {
                    $('#appoinment_letter_modal').modal('toggle');
                      if (returnData.is_success) {
                          show_stack('success',returnData.msg_string);
                          waitingDialog.show('Please Wait...');
                          $.when( ).done(function() {
                             var doc_pass_para = {'uacc_id': uacc_id}
                             $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                          });
                      } else {
                          show_stack('error',returnData.msg_string);
                      }
                      setTimeout(function() {
                        $('.alert-styled-left').fadeOut('slow');
                      }, 5000);
                  },
                  complete: function () {
                    $("#appoinment_letter_modal #letter_gen_submit").removeAttr("disabled");
                    $("#appoinment_letter_modal .cancel-btn-modal").removeAttr("disabled");
                    $('#appoinment_letter_modal .letter-spinner').hide();
                  }           
              });
          }
        });
    });

    $(document).on('change blur', '#appoinment_letter_modal #letter_template', function(){
      var letter_template_val = $(this).val();
      if(letter_template_val) {
          $('#appoinment_letter_modal #letter_template-error').remove();
      }
    });

    /*Training Letter Section Start*/

    //Training Letter on Intern completed
    $(document).on('click', '#training-letter-btn', function(){
        var training_front_title = $(this).attr('data-title');
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = null;
         getVal = null;
        newDocApointKey = $(this).attr('data-new-key'); 
        var probation_from_training_key = "<?php echo $probation_from_training_key; ?>";
        var get_data = get_letter_data(probation_from_training_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
          var letter_temp_id = get_data.letter_temp_id;
          var letter_current_date = get_data.letter_current_date;
          $('#edit_training_letter_template_modal #training_letter_temp').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#edit_training_letter_template_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#edit_training_letter_template_modal #training_letter_temp').attr('disabled', 'disabled');
              $('#edit_training_letter_template_modal #training_letter_temp').val(letter_temp_id).trigger('change');
              // getVal = $("#training_letter_temp").val();
              getVal = letter_temp_id;
            //}
        }
        $("#edit_training_letter_template_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.training-front-title').text(training_front_title);
        $("#body").css('overflow', 'hidden');
    });

    //Remove error on select training letter template
    $(document).on('change blur', '#edit_training_letter_template_modal #training_letter_temp', function(){
      var trainng_letter_val = $(this).val();
      if(trainng_letter_val) {
          $('#edit_training_letter_template_modal #training_letter_temp-error').remove();
      }
    });

    //on submit training letter submit button
    $(function() {
      $(".training-letter-form").validate({
        rules: {
          training_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          training_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "training_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $training_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_training_letter_template_modal #training_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_training_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_training_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                $('#edit_training_letter_template_modal').modal('toggle');
                  if (returnData.is_success) {
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_training_letter_template_modal #training_letter_submit_edit").removeAttr("disabled");
                $("#edit_training_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_training_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    }); 
    /*Training Letter Section End*/

    /*Confirmation Letter Section Start*/

    //Confirmation Letter on probation completed on Re-generate button click
    $(document).on('click', '#confirmation-letter-btn', function(){
        var confirmation_front_title = $(this).attr('data-title');
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = null;
        getVal = null;
        newDocApointKey = $(this).attr('data-new-key'); 
        var confirmation_letter_key = "<?php echo $confirmation_letter_key; ?>";
        var get_data = get_letter_data(confirmation_letter_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
          var letter_temp_id = get_data.letter_temp_id;
          var letter_current_date = get_data.letter_current_date;
          $('#edit_confirmation_letter_template_modal #confirmation_letter_temp').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#edit_confirmation_letter_template_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#edit_confirmation_letter_template_modal #confirmation_letter_temp').attr('disabled', 'disabled');
              $('#edit_confirmation_letter_template_modal #confirmation_letter_temp').val(letter_temp_id).trigger('change');
              // getVal = $("#confirmation_letter_temp").val();
              getVal = letter_temp_id;
            //}
        }
        $("#edit_confirmation_letter_template_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.confirmation-front-title').text(confirmation_front_title);
        $("#body").css('overflow', 'hidden');
    });

    //Remove error on select training letter template
    $(document).on('change blur', '#edit_confirmation_letter_template_modal #confirmation_letter_temp', function(){
      var confirmation_letter_val = $(this).val();
      if(confirmation_letter_val) {
          $('#edit_confirmation_letter_template_modal #confirmation_letter_temp-error').remove();
      }
    });

    //on submit confirmation letter submit button
    $(function() {
      $(".confirmation-letter-form").validate({
        rules: {
          confirmation_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          confirmation_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "confirmation_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $confirmation_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_confirmation_letter_template_modal #confirmation_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_confirmation_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_confirmation_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                $('#edit_confirmation_letter_template_modal').modal('toggle');
                  if (returnData.is_success) {
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_confirmation_letter_template_modal #confirmation_letter_submit_edit").removeAttr("disabled");
                $("#edit_confirmation_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_confirmation_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    });
    /*Confirmation Letter Section End*/

    /*Designation Upgrade letter change start*/
    $(document).on('click', '#desig-upgrade-letter-btn', function(){
      var desig_upgrade_front_title = $(this).attr('data-title');
      var desig_upgrade_user_letter_id = $(this).attr('data-print-id');
      var desig_upgrade_user_letterhead_id = $(this).attr('data-letter-head-id');
      let getStatusCode = $(this).attr('data-new-pera');
      newDocApointKey = null;
      getVal = null;
      newDocApointKey = $(this).attr('data-new-key');
      
      var desingation_upgrade_letter_key = "<?php echo $desingation_upgrade_letter_key; ?>";
      $('<input>').attr({
            type: 'hidden',
            id: 'desig_upgrade_user_letter_id',
            name: 'desig_upgrade_user_letter_id',
            class: 'letter-hidden-field',
            value: desig_upgrade_user_letter_id,
        }).appendTo('.designation-upgrade-letter-form');
        $('<input>').attr({
            type: 'hidden',
            id: 'desig_upgrade_user_letterhead_id',
            class: 'letter-hidden-field',
            name: 'desig_upgrade_user_letterhead_id',
            value: desig_upgrade_user_letterhead_id,
        }).appendTo('.designation-upgrade-letter-form');
      var get_data = get_letter_data(desingation_upgrade_letter_key, uacc_id, getStatusCode, newDocApointKey);
      
      if(get_data){
        var letter_temp_id = get_data.letter_temp_id;
        var letter_current_date = get_data.letter_current_date;
        $('#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_temp').val(letter_temp_id).trigger('change');
        if(letter_current_date){
            var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
            $('#edit_designation_upgrade_letter_template_modal .to_date_letter').val(disp_letter_current_date);
        }
        //if(newDocApointKey){
          $('#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_temp').attr('disabled', 'disabled');
          $('#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_temp').val(letter_temp_id).trigger('change');
          // getVal = $("#designation_upgrade_letter_temp").val();
          getVal = letter_temp_id;
        //}
      }
      $("#edit_designation_upgrade_letter_template_modal").modal({
          backdrop: 'static',
          keyboard: false,
          show: true
      });
      $('.designation-upgrade-front-title').text(desig_upgrade_front_title);
      $("#body").css('overflow', 'hidden');
    });

    //Remove error on select designation letter template
    $(document).on('change blur', '#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_temp', function(){
      var designation_upgrade_letter_val = $(this).val();
      if(designation_upgrade_letter_val) {
          $('#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_temp-error').remove();
      }
    });

    //on submit Designation Upgrade letter submit button
    $(function() {
      $(".designation-upgrade-letter-form").validate({
        rules: {
          designation_upgrade_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          designation_upgrade_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "designation_upgrade_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $designation_upgrade_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_designation_upgrade_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_designation_upgrade_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                $('#edit_designation_upgrade_letter_template_modal').modal('toggle');
                  if (returnData.is_success) {
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_designation_upgrade_letter_template_modal #designation_upgrade_letter_submit_edit").removeAttr("disabled");
                $("#edit_designation_upgrade_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_designation_upgrade_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    });
    /*Designation Upgrade letter change end*/

    /*Appraisal Letter code start*/
    //On click Appraisal Letter open popup modal
    $(document).on('click', '#appraisal-letter-btn', function(){
        var appraisal_front_title = $(this).attr('data-title');
        var apprai_user_letter_id = $(this).attr('data-print-id');
        var apprai_user_letterhead_id = $(this).attr('data-letter-head-id');
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = null;
        getVal = null;
        newDocApointKey = $(this).attr('data-new-key');

        var appraisal_letter_key = "<?php echo $appraisal_letter_key; ?>";
        $('<input>').attr({
            type: 'hidden',
            id: 'apprai_user_letter_id',
            name: 'apprai_user_letter_id',
            class: 'letter-hidden-field',
            value: apprai_user_letter_id,
        }).appendTo('.appraisal-letter-form');
        $('<input>').attr({
            type: 'hidden',
            id: 'apprai_user_letterhead_id',
            class: 'letter-hidden-field',
            name: 'apprai_user_letterhead_id',
            value: apprai_user_letterhead_id,
        }).appendTo('.appraisal-letter-form');
        var get_data = get_letter_data(appraisal_letter_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
            var letter_temp_id = get_data.letter_temp_id;
            var letter_current_date = get_data.letter_current_date;
            $('#edit_appraisal_letter_template_modal #appraisal_letter_temp').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#edit_appraisal_letter_template_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#edit_appraisal_letter_template_modal #appraisal_letter_temp').attr('disabled', 'disabled');
              $('#edit_appraisal_letter_template_modal #appraisal_letter_temp').val(letter_temp_id).trigger('change');
              // getVal = $("#appraisal_letter_temp").val();
              getVal = letter_temp_id;
            //}
        }
        $("#edit_appraisal_letter_template_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.appraisal_front_title').text(appraisal_front_title);
        $("#body").css('overflow', 'hidden');
    });

    //Remove error on select designation letter template
    $(document).on('change blur', '#edit_appraisal_letter_template_modal #appraisal_letter_temp', function(){
      var appraisal_letter_temp_val = $(this).val();
      if(appraisal_letter_temp_val) {
          $('#edit_appraisal_letter_template_modal #appraisal_letter_temp-error').remove();
      }
    });

    //on submit Appraisal letter submit button
    $(function() {
      $(".appraisal-letter-form").validate({
        rules: {
          appraisal_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          appraisal_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "appraisal_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $appraisal_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_appraisal_letter_template_modal #appraisal_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_appraisal_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_appraisal_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                  if (returnData.is_success) {
                      $('#edit_appraisal_letter_template_modal').modal('toggle');
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_appraisal_letter_template_modal #appraisal_letter_submit_edit").removeAttr("disabled");
                $("#edit_appraisal_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_appraisal_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    });
    /*Appraisal letter code end*/


    //Experience Letter code start 
    $(document).on('click', '#experience-letter-btn', function(){
        var exp_front_title = $(this).attr('data-title');
        var experience_letter_key = "<?php echo $experience_letter_key; ?>";
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = null;
        getVal = null;
        newDocApointKey = $(this).attr('data-new-key'); 

        var get_data = get_letter_data(experience_letter_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
          var letter_temp_id = get_data.letter_temp_id;
          var letter_current_date = get_data.letter_current_date;
          $('#edit_experience_letter_template_modal #experience_letter_temp').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#edit_experience_letter_template_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#edit_experience_letter_template_modal #experience_letter_temp').attr('disabled', 'disabled');
              $('#edit_experience_letter_template_modal #experience_letter_temp').val(letter_temp_id).trigger('change');
              // getVal = $("#experience_letter_temp").val();
              getVal = letter_temp_id;
            //}
        }
        $("#edit_experience_letter_template_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.experience-front-title').text(exp_front_title);
        $("#body").css('overflow', 'hidden');
    });

    //Remove error on select training letter template
    $(document).on('change blur', '#edit_experience_letter_template_modal #experience_letter_temp', function(){
      var exp_letter_val = $(this).val();
      if(exp_letter_val) {
          $('#edit_experience_letter_template_modal #experience_letter_temp-error').remove();
      }
    });

    //on submit experience letter submit button
    $(function() {
      $(".experience-letter-form").validate({
        rules: {
          experience_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          experience_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "experience_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $experience_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_experience_letter_template_modal #experience_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_experience_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_experience_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                $('#edit_experience_letter_template_modal').modal('toggle');
                  if (returnData.is_success) {
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_experience_letter_template_modal #experience_letter_submit_edit").removeAttr("disabled");
                $("#edit_experience_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_experience_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    }); 
    /*Experience Letter Section End*/

    //relieving Letter code start 
    $(document).on('click', '#relieving-letter-btn', function(){
        var reli_front_title = $(this).attr('data-title');
        var relieving_letter_key = "<?php echo $relieving_letter_key; ?>";
        let getStatusCode = $(this).attr('data-new-pera');
        newDocApointKey = null;
        getVal = null;
        newDocApointKey = $(this).attr('data-new-key'); 

        var get_data = get_letter_data(relieving_letter_key, uacc_id, getStatusCode, newDocApointKey);
        if(get_data){
          var letter_temp_id = get_data.letter_temp_id;
          var letter_current_date = get_data.letter_current_date;
          $('#edit_relieving_letter_template_modal #relieving_letter_temp').val(letter_temp_id).trigger('change');
            if(letter_current_date){
                var disp_letter_current_date = moment(letter_current_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                $('#edit_relieving_letter_template_modal .to_date_letter').val(disp_letter_current_date);
            }
            //if(newDocApointKey){
              $('#edit_relieving_letter_template_modal #relieving_letter_temp').attr('disabled', 'disabled');
              $('#edit_relieving_letter_template_modal #relieving_letter_temp').val(letter_temp_id).trigger('change');
              // getVal = $("#relieving_letter_temp").val();
              getVal = letter_temp_id;
            //}
        }
        $("#edit_relieving_letter_template_modal").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $('.relieving-front-title').text(reli_front_title);
        $("#body").css('overflow', 'hidden');
    });

    //Remove error on select training letter template
    $(document).on('change blur', '#edit_relieving_letter_template_modal #relieving_letter_temp', function(){
      var exp_letter_val = $(this).val();
      if(exp_letter_val) {
          $('#edit_relieving_letter_template_modal #relieving_letter_temp-error').remove();
      }
    });

    //on submit relieving letter submit button
    $(function() {
      $(".relieving-letter-form").validate({
        rules: {
          relieving_letter_temp: "required",
          to_date_letter: "required",
        },
        messages: {
          relieving_letter_temp: "Please select template",
          to_date_letter: "Please select to date",
        },
        errorPlacement: function(error, element) {
          if(element.attr("name") == "relieving_letter_temp"){
              error.insertAfter(element.next('.select2-container'));
          }else{
              error.insertAfter(element);
          }
        },
        submitHandler: function(form) {
          $.ajax({
              url: '<?php echo $relieving_letter_generate; ?>',
              type: 'POST',
              data: $(form).serialize() + "&uacc_id="+uacc_id + "&newDocApointKey="+newDocApointKey +"&letter_temp="+getVal,
              dataType: "json",
              beforeSend: function () {
                  $('#edit_relieving_letter_template_modal #relieving_letter_submit_edit').attr('disabled', 'disabled');
                  $('#edit_relieving_letter_template_modal .cancel-btn-modal').attr('disabled', 'disabled');
                  $('#edit_relieving_letter_template_modal .letter-spinner').show();
              },
              success: function(returnData) {
                $('#edit_relieving_letter_template_modal').modal('toggle');
                  if (returnData.is_success) {
                      show_stack('success',returnData.msg_string);
                      waitingDialog.show('Please Wait...');
                      $.when( ).done(function() {
                         var doc_pass_para = {'uacc_id': uacc_id}
                         $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                      });
                  } else {
                      show_stack('error',returnData.msg_string);
                  }
                  setTimeout(function() {
                    $('.alert-styled-left').fadeOut('slow');
                  }, 5000);
              },
              complete: function () {
                $("#edit_relieving_letter_template_modal #relieving_letter_submit_edit").removeAttr("disabled");
                $("#edit_relieving_letter_template_modal .cancel-btn-modal").removeAttr("disabled");
                $('#edit_relieving_letter_template_modal .letter-spinner').hide();
              }           
          });
        }
      });
    }); 
    /*relieving Letter Section End*/

    //On close popup modal
    $(document).on('hidden.bs.modal', '#appoinment_letter_modal, #edit_training_letter_template_modal, #edit_confirmation_letter_template_modal, #edit_designation_upgrade_letter_template_modal, #edit_appraisal_letter_template_modal, #edit_experience_letter_template_modal, #edit_relieving_letter_template_modal', function (e) {
          $("#body").css("padding-right", "0px");
          $("#body").css('overflow', '');
          $("#appoinment_letter_modal #letter_template-error").empty();
          $("#edit_training_letter_template_modal #training_letter_temp-error").empty();
          $(".to_date_letter").val("");
          //Remove 
          $(".letter-hidden-field").remove();
    }); 

    $(".to_date_letter").datetimepicker({
        format: 'DD-MM-YYYY',
        useCurrent: true,
    });  

    //On click Create Document letter open popup modal
    $(document).on('click', '#letter-dynamic-generate', function(){
        $("#letter_dynamic_generate").modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });
        $("#body").css('overflow', 'hidden');
    });

    //on select to change letter sub types.
    $('#letter_main_template').on('select2:select', function (e) {
        waitingDialog.show();
        let url = '<?php echo $get_letter_sub_templete; ?>';
        let mainLetterId = $('#letter_main_template').val();
        $.post(url, {
          "mainLetterId": mainLetterId,
        }).done(function (data) {
          dataParse = $.parseJSON(data);
          $('#letter_dynamic_generate .create-pass-dialog .modal-body .sub_letter_temp_div #letter_sub_template').html('');
          $('#letter_dynamic_generate .create-pass-dialog .modal-body .sub_letter_temp_div #letter_sub_template').append(`<option value='' disabled='disabled' selected='selected'>Select Sub Letter Template</option>`);

          $.each(dataParse, function (key, val) {
            $('#letter_dynamic_generate .create-pass-dialog .modal-body .sub_letter_temp_div #letter_sub_template').append(`<option value="${val.id}"> ${val.title} </option>`);
          });
          waitingDialog.hide();
        });
    });

    //on clear main letter templete to clear sub letter templetes
    $("#letter_main_template").select2({
        allowClear: true
    }).on("select2:unselecting", function(e) {
        $(this).data('state', 'unselected');
        $('#letter_sub_template').empty();
    }).on("select2:open", function(e) {
        if ($(this).data('state') === 'unselected') {
          $(this).removeData('state'); 
          var self = $(this);
          setTimeout(function() {
            self.select2('close');
          }, 0);
        }    
    });

    /**Dynamic letter submit */
    $(function() {
        $(".form_create_doc").validate({
          rules: {
            letter_main_template: "required",
            letter_sub_template: "required",
            to_date_letter: "required",
          },
          messages: {
            letter_main_template: "Please select main template",
            letter_sub_template: "Please select sub template",
            to_date_letter: "Please select to date",
          },
          errorPlacement: function(error, element) {
            if(element.attr("name") == "letter_main_template" || element.attr("name") == "letter_sub_template"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                error.insertAfter(element);
            }
          },
          submitHandler: function(form) {
              let mainLetterId = $('#letter_main_template').val();
              $.ajax({
                  url: '<?php echo $generate_create_document_letter; ?>',
                  type: 'POST',
                  data: $(form).serialize() + "&uacc_id="+uacc_id,
                  dataType: "json",
                  beforeSend: function () {
                    $('#letter_dynamic_generate #letter_gen_submit').attr('disabled', 'disabled');
                    $('#letter_dynamic_generate .cancel-btn-modal').attr('disabled', 'disabled');
                    $('#letter_dynamic_generate .letter-spinner').show();
                  },
                  success: function(returnData) {
                    $('#letter_dynamic_generate').modal('toggle');
                      if (returnData.is_success) {
                          $('#letter_main_template option:selected').remove();
                          $("#letter_main_template")[0].selectedIndex = 0;
                          $("#letter_sub_template").empty();
                          $('.to_date_letter').val('');
                          show_stack('success',returnData.msg_string);
                          waitingDialog.show('Please Wait...');
                          $.when( ).done(function() {
                            var doc_pass_para = {'uacc_id': uacc_id};
                            $(".document-page_contain").load(load_document_page, {'doc_pass_para':doc_pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });

                          });
                      } else {
                          show_stack('error',returnData.msg_string);
                      }
                      setTimeout(function() {
                        $('.alert-styled-left').fadeOut('slow');
                      }, 5000);
                  },
                  complete: function () {
                    $("#letter_dynamic_generate #letter_gen_submit").removeAttr("disabled");
                    $("#letter_dynamic_generate .cancel-btn-modal").removeAttr("disabled");
                    $('#letter_dynamic_generate .letter-spinner').hide();
                  }           
              });
          }
        });
    });

    $(document).on('click', '.dynamic-letter-cancel', function(){
      $('#letter_main_template option:selected').remove();
      $("#letter_main_template")[0].selectedIndex = 0;
      $("#letter_sub_template").empty();
      $('.to_date_letter').val('');
    });
    
       
</script>