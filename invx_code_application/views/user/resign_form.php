<?php
  $is_admin = $this->auth->is_admin();
  $current_user_id = $this->auth->get_user_id();
  $is_edit = FALSE;
  $maximumReasonSelect = intval(2);

  $cnt_child = $cnt_settings["cnt_child"];
  $resig_permission = $cnt_child["cnt_25_1"];
  if($this->auth->is_privileged($resig_permission["privilege_key"], $this->load->get_var("can_update"))){
    $is_edit = TRUE;
  }

    if($emp_edit){
      $cnt_url = $cnt_settings['cnt']['url'];
      $resignation_form_url = $cnt_url."load_resign_form/";
      $insert_resign_form = $cnt_url."resign_form_insert/";
      $get_user_list = $cnt_url."get_resign_user_list/";
      $resign_filter_link = $cnt_url."resign_filter_data/";
      $getAjaxSubreasons = $cnt_url."getAjaxSubreasons/";
      $load_exit_interview_form = $cnt_url."load_exit_interview_form/";
    }elseif($resign_approver){
      $cnt_url = $cnt_settings['cnt']['url'];
      $resignation_form_url = $cnt_url."load_resign_form/";
      $insert_resign_form = $cnt_url."resign_form_insert/";
      $get_user_list = $cnt_url."get_resign_user_list/";
      $resign_filter_link = $cnt_url."resign_filter_data/";
      $get_leave_left_user = $cnt_url."get_leave_left_user/";
      $getAjaxSubreasons = $cnt_url."getAjaxSubreasons/";
      $load_exit_interview_form = $cnt_url."load_exit_interview_form/";
      $activate_exit_form = $cnt_url."activate_exit_form/";
    }else{
      $base_url = base_url();
      $resignation_form_url = $base_url."profile/load_resign_form/";
      $insert_resign_form = $base_url."profile/resign_form_insert/";
      $get_user_list = $base_url."profile/get_resign_user_list/";
      $resign_filter_link = $base_url."profile/resign_filter_data/";
      $getAjaxSubreasons = $base_url."profile/getAjaxSubreasons/";
      $load_exit_interview_form = $base_url."profile/load_exit_interview_form/";
    }



  //Resignation Status List
  $resign_status_list = $this->config->item("resignation_status");
  $approved_key = $resign_status_list[0]['key'];
  $approved_value = $resign_status_list[0]['value'];
  $reject_key = $resign_status_list[1]['key'];
  $reject_value = $resign_status_list[1]['value'];
  $applied_key = $resign_status_list[2]['key'];
  $applied_value = $resign_status_list[2]['value'];
  $withdrawal_key = $resign_status_list[3]['key'];
  $withdrawal_value = $resign_status_list[3]['value'];
  $left_without_notice_key = $resign_status_list[4]['key'];
  $left_without_notice_value = $resign_status_list[4]['value'];
  $laid_off_key = $resign_status_list[5]['key'];
  $laid_off_value = $resign_status_list[5]['value'];
  $left_key = $resign_status_list[6]['key'];
  $left_value = $resign_status_list[6]['value'];
  
  $array_applied_approve = array($approved_key, $applied_key);
  $is_resign_applied_status = FALSE;
  $add_all_pass = false;
  
    if($profile_data){
      $user_details = $profile_data['user_accounts'];
      $resignation_details = $profile_data['resignation_details'];
      $db_resign_date = $user_details['uacc_ext_resignation_date'];
      $resignation_list_count = $profile_data['resignation_list_count'];
      $final_goodbye_status = $user_details['final_good_bye'];
  
      if(!empty($resignation_details)){
        $resign_id = $resignation_details['id'];
        $get_resign_status = $resignation_details['uacc_ext_resig_status'];
        $is_activated_exit_form = $resignation_details['is_activated_exit_form'];
        $is_exit_form_submit = $resignation_details['is_exit_form_submit'];
        $exit_form_name = $resignation_details['exit_form_name'];
        $without_notice_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_without_notice_comment']);
        $add_all_pass = $resignation_details['add_all_pass'];
        if(!is_null($add_all_pass)){
          $add_all_pass = true;
        }
      }
    }
  //$resignation_details
    if($resign_data){
      $resign_get_para = $resign_data['resign_get_para'];
      $allow_emp_resign = $resign_data['allow_emp_resign'];
      $uacc_id = $resign_data['user_id'];
    }
  
  //Check all single user record that user have applied status or not
  if(!empty($single_user_resignation_list)){
    foreach ($single_user_resignation_list as $key => $value) {
      $get_single_user_status = $value['uacc_ext_resig_status'];
      if(in_array($get_single_user_status, $array_applied_approve)){
        $is_resign_applied_status = TRUE;
      }
    }
  }
  
  //Add style if Approver or not
  $approve_label_width = $approve_nowrap = $applied_width = $status_width = $applied_width_label = $applied_width_text = $status_width_label = $status_width_text = "";
  if($resign_approver){
    $column_display_label = "col-lg-3 col-md-3 col-sm-3 col-xs-3";
    $column_display_text = "col-lg-3 col-md-3 col-sm-3 col-xs-3";
    $approve_nowrap = "text-nowrap";
    $approve_label_width = "approve_label_width";
    //$applied_width = 'style="width:75%"';
    $applied_width = 'style="width:100%"';
    $applied_width_label = 'style="width:20%"';
    $applied_width_text = 'style="width:80%"';
    $status_width_label = 'style="width:20%"';
    $status_width_text = 'style="width:80%"';
    //$status_width = 'style="width:78%"';
    $status_width = 'style="width:100%"';
  }else{
    $column_display_label = "col-lg-3 col-md-3 col-sm-3 col-xs-3";
    $column_display_text = "col-lg-9 col-md-9 col-sm-9 col-xs-9";
    $user_nowrap = "text-nowrap";
  }

  $final_step_error_span = "";
  if(!$final_goodbye_status){
    $final_step_error_span = '<span class="require-sym">*</span>';
  } 

  //get Resignation reason list
  $get_resignation_reasons_list = get_resignation_reasons_list();
  //$this->config->item("resign_leaving_reason");

  $uacc_aws_folder = $user_details['uacc_aws_folder'];
  $get_aws_file = $cnt_url."get_aws_file_new/".$uacc_aws_folder.$exit_form_name;

  //get All user acitve list
  $getAllUsersData = get_user_active_list();
  ?>
<script type="text/javascript">
  let storeAssestData = [];
  var maximumReasonSelect = "<?php echo $maximumReasonSelect; ?>";
  var is_edit = "<?php echo $is_edit; ?>";
  var load_resign_form = "<?php echo $resignation_form_url; ?>";
  var is_admin = "<?php echo $is_admin; ?>";
  var current_user_id = "<?php echo $current_user_id; ?>";
  var db_resign_date = "<?php echo $db_resign_date; ?>";
  var resign_get_para = "<?php echo $resign_get_para; ?>";
  var resign_approver = "<?php echo $resign_approver; ?>";
  var allow_emp_resign = "<?php echo $allow_emp_resign; ?>";
  var emp_edit = "<?php echo $emp_edit; ?>";
  var uacc_id = "<?php echo $uacc_id; ?>";
  var resignation_list_count = "<?php echo $resignation_list_count; ?>";
  var resign_id = "<?php echo $resign_id; ?>";
  var get_resign_status = "<?php echo $get_resign_status ?>";
  var is_activated_exit_form = "<?php echo $is_activated_exit_form; ?>";
  var is_exit_form_submit = "<?php echo $is_exit_form_submit; ?>";
  var exit_form_name = "<?php echo $exit_form_name; ?>";
  var final_goodbye_status = "<?php echo $final_goodbye_status; ?>";
  var resign_approver_js = false;
  var is_resign_applied_status = "<?php echo $is_resign_applied_status; ?>";
  var subreasons_url = "<?php echo $getAjaxSubreasons ?>";
  var load_exit_interview_form = "<?php echo $load_exit_interview_form; ?>";

  var without_notice_comment = "<?php echo preg_replace('~>\\s+<~m', '><', $without_notice_comment); ?>";

  var get_aws_file = "<?php echo $get_aws_file; ?>";
  
  var apply_key = "<?php echo $applied_key; ?>";
  var approved_key = "<?php echo $approved_key; ?>";
  var reject_key = "<?php echo $reject_key; ?>";
  var withdrawal_key = "<?php echo $withdrawal_key; ?>";
  var left_without_notice_key = "<?php echo $left_without_notice_key; ?>";
  var laid_off_key = "<?php echo $laid_off_key; ?>";
  var left_key = "<?php echo $left_key; ?>";
  var left_value = "<?php echo $left_value; ?>";
  
  var add_all_pass_checked = add_all_pass_date = "";
  add_all_pass_checked = "<?php echo $add_all_pass; ?>";
  add_all_pass_date = "<?php echo $resignation_details['add_all_pass_date']; ?>";
  var current_status_name = "<?php echo $resig_status_display; ?>";
  
  var approve_resign_button = null;
  var apply_resign_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn res-btn-stp1' id='apply_resig_btn'><b><i class='icon-plus3'></i></b> Apply Resignation</a>";
  var withdraw_resign_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='withdraw_resig_btn'><b><i class='icon-plus3'></i></b> Withdraw Resignation</a>";
  //var approve_resign_button = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='approve_resig_btn'><b><i class='icon-plus3'></i></b> Approve Resignation</a>";
  var approve_back_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='approve_resig_btn'><b><i class='icon-arrow-left15'></i></b> Back To List</a>";
  var without_notice_btn_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='without_notice_btn'><b><i class='icon-plus3'></i></b> Left Without Notice</a>";
  var laid_off_btn_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='laid_off_btn'><b><i class='icon-plus3'></i></b> Laid Off</a>";
  
  //when resign approve permission
  if(resign_approver && (current_user_id != uacc_id)){
    resign_approver_js = true;
  }
  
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
   $(".laid-off-contain").empty();
   $('.laid-off-contain').html('');
   //$(".resign-backbtn-contain").empty();
   $(".res-heading-btn").css("border", "0");
  }

</script>
<style type="text/css">
  .label-dis-left{
  text-align: left !important;
  }
  .resign-cust-form-group{
  margin-bottom: 0px;
  }
  .form-control-custom{
  margin-bottom: 10px; 
  }
  .form-control-custom-last{
  margin-bottom: 10px; 
  }
  #uniform-notice_period_served{
    margin-right: 5px;
  }
  #notice_period_served_div{
    margin-bottom: -4px !important;
  }
  .error{
  	color: red;
  }
  .multiselect-filtering + .btn-group, .multiselect-filtering + .btn-group .multiselect-container.dropdown-menu {
    width: 100%;
  }

</style>


<?php
  //when click on sidebar resignation information tab this condition page load 
  if(isset($resign_get_para) && !empty($resign_get_para)  && $resign_get_para == "click_on_sidebar_ul"){
  ?>
<script type="text/javascript">  
  //clear_resign_div();

  $.when( clear_resign_div() ).done(function() {
    if(resignation_list_count == 1){
      waitingDialog.show('Please Wait...');
      if((get_resign_status == apply_key || get_resign_status == approved_key) && !final_goodbye_status ){
        $(".res-btn-contain").prepend(withdraw_resign_button);
        $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
      }else if((get_resign_status == reject_key) && !final_goodbye_status ){
        $(".res-btn-contain").prepend(apply_resign_button);
        $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
      }else if(!db_resign_date && !final_goodbye_status ){
        $(".res-btn-contain").prepend(apply_resign_button);
        $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
      }

      if(get_resign_status == left_without_notice_key ){
        var resign_get_para = "left_without_notice_wizards";
      }else if(get_resign_status == laid_off_key){  
        var resign_get_para = "laid_off_wizards";
      }else{
        var resign_get_para = "display_wizards_steps";
      }
      var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
      $(".wizards-step-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
    }else if(resignation_list_count > 1){//table listing
        waitingDialog.show('Please Wait...');
        if(!is_resign_applied_status && !final_goodbye_status){
          $(".res-btn-contain").prepend(apply_resign_button);
          $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
        }
        var resign_get_para = "user_resignation_list";
        var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
        $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
    }else if(resignation_list_count == 0){
      $(".res-btn-contain").prepend("<b class='no-res-apply'>We do not find any records to show  </b>   "+apply_resign_button);
    }
  });
</script> 
<?php
  //when click on apply resignation button this condition page load Resignation form
  }elseif(isset($resign_get_para) && !empty($resign_get_para)  && $resign_get_para == "apply_resign_btn_click"){ 
  ?>
<!-- <div class="resign-form-start-class"> -->
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Date Of Resignation:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $field_value = date("d-M-Y");
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
        ?>
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Notice Period Last Date:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $get_preference_data = get_preference_setting();
        $system_notice_duration = $get_preference_data['notice_period'];
        //$system_notice_duration = $this->config->item("system_notice_period_date_duration");
        $field_value = date('d-M-Y', strtotime('+'.$system_notice_duration.' months'));
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
        ?>
    </div>
  </div>

  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Reason For Leaving:<span class="require-sym">*</span> </label>
    <div class="multi-select-full col-lg-6 col-md-6 col-sm-6 col-xs-6 reg-leave-div resig-input-div form-control-custom">
      <select class="form-control has-required multiselect-filtering multiselect-resign-reasons" multiple="multiple" name="resign_reason" id="resign_reason" data-placeholder="Reason for leaving">
        <?php
          $field_value = "";
          $resign_leaving_reason = $get_resignation_reasons_list;
          if (isset($resign_leaving_reason) && !empty($resign_leaving_reason) && count($resign_leaving_reason) > 0) {
            foreach ($resign_leaving_reason as $key => $value) {
              echo "<option value='" . $value['id'] . "' ".($field_value == $value['id'] ? 'selected': '').">" . $value['title'] . "</option>";
            }
          }
          ?>
      </select>
      <small class="help-block">(Maximum <?= $maximumReasonSelect; ?> reason can be selected)</small>
      <?php echo form_error('resign_reason'); ?>
    </div>
  </div>

  <!-- on select dropdown list show div -->
  <div class="form-group show-sub-reasons row" style="display: none;">
  </div>

  <div class="form-group resig-form-group">
    <label for="resign_comment" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Resignation Message:<span class="require-sym">*</span></label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10 resig-input-div resign-frm-comment form-control-custom">
      <textarea name="resign_comment" id="resign_comment" class="form-control" rows="10"></textarea>
    </div>
  </div>
  <div class="modal-footer resig-frm-footer">
    <button type="button" class="btn btn-danger resign-form-cancel-btn" data-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-success" id="resign_submit_button" name="resign_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="resign-frm-btn-loader"></i>Save</button>
  </div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
      $('#resign_submit_button').click(function() {
          if(resign_valid()){
              swal({
                  title: "Are you sure, you want to apply the resignation?",
                  type: "success",
                  showCancelButton: true,
                  confirmButtonColor: "#28a745",
                  confirmButtonText: "Ok",
                  cancelButtonText: "Cancel",
                  closeOnConfirm: false,
              },
              function(param){
                if(param == false){
                  return false;
                }
                var subReasonsArray = [];
                $(".case-checklist-subreasons").each(function(){
                    if ($(this).is(":checked")) {
                        subReasonsArray.push($(this).val());
                    }
                });
                var resign_reason = $('#resign_reason').val();
                var resign_comment = CKEDITOR.instances.resign_comment.getData();
                  if(resign_reason){
                    resign_approver = "<?php echo $resign_approver; ?>";
                     if(resign_approver){
                       user_id = "<?php echo $uacc_id; ?>";
                     }
                    var url = "<?php echo $insert_resign_form; ?>";
                    var resignation_form = true;
                    $.ajax({
                       url: url,
                       type: "POST",
                       data: {
                              resign_reason: resign_reason,
                              resign_comment: resign_comment,
                              resignation_form: resignation_form,
                              resign_approver: resign_approver,
                              user_id: uacc_id,
                              sub_reasons_array: subReasonsArray,
                            },
                       beforeSend: function () {
                           $('#resign_submit_button').attr('disabled', 'disabled');
                           $('#resign-frm-btn-loader').show();
                           $('.confirm').attr('disabled', 'disabled');
                           $('.cancel').attr('disabled', 'disabled');
                       },
                       success: function (returnData) {
                         if (returnData.is_success) {
                             //show_stack('success',returnData.msg_string);
                             //setTimeout(function(){$('.alert.bg-success').remove();},2500);
                              swal({
                                  title: "Resignation has been added successfully!",
                                  confirmButtonColor: "#66BB6A",
                                  type: "success"
                              }, function() {
                                $.when( clear_resign_div() ).done(function() {
                                  var new_resign_count = (resignation_list_count+1);
                                  if(new_resign_count == 1){
                                     waitingDialog.show('Please Wait...');
                                     $(".res-btn-contain").prepend(withdraw_resign_button);
                                     var resign_get_para = "display_wizards_steps";
                                     var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                                     $(".wizards-step-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                                  }else if(new_resign_count > 1){//table listing
                                     waitingDialog.show('Please Wait...');
                                     var resign_get_para = "user_resignation_list";
                                     var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                                     $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                                  }
                                });  
                              });
                         }else{
                           show_stack('error',returnData.msg_string);
                            $( ".cancel" ).trigger( "click" );
                         }
                       },
                       error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                       },
                       complete: function () {
                         $("#resign_submit_button").removeAttr("disabled");
                         $('#resign-frm-btn-loader').hide();
                         $(".confirm").removeAttr("disabled");
                         $(".cancel").removeAttr("disabled");
                       }
                    });
                  }
              });
          }
      });
  
      //function for check resignation validation
      function resign_valid(){
          var resign_valid = true;
          CKEDITOR.instances.resign_comment.updateElement();
          var resign_comment = $('#resign_comment').val();
          
          if(!$('#resign_reason').val()) {
             $("#resign_reason-error").remove();
             $('.reg-leave-div .btn-group').after(' <label id="resign_reason-error" class="validation-error-label">Please select leaving reason</label>');
              resign_valid =  false;   
          }
          if($('.case-checklist-subreasons:checked').length == 0  && $('#resign_reason').val()) {
             $("#resign_subreasons-error").remove();
             $('.show-sub-reasons').after(' <label id="resign_subreasons-error" class="validation-error-label">Please select leaving sub reason</label>');
              resign_valid =  false;   
          }
          if(!resign_comment){
              $("#resign_comment-error").remove();
              $('#cke_resign_comment').after(' <label id="resign_comment-error" class="validation-error-label">Please enter Resignation Message</label>');
              resign_valid =  false;
          }
          return resign_valid; 
      } 
  
  //Before create destroy ckeditor
  if(CKEDITOR.instances.resign_comment){
   CKEDITOR.instances.resign_comment.destroy();
  }       
  
  CKEDITOR.replace( 'resign_comment', {
    height: '280px',
    toolbarGroups: [
        /*{ name: 'document', groups: [ 'doctools', 'document', 'mode' ] },*/
       /* { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },*/
        { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
        { name: 'forms', groups: [ 'forms' ] },
        { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
        { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
        { name: 'links', groups: [ 'links' ] },
        { name: 'insert', groups: [ 'insert' ] },
        /*{ name: 'styles', groups: [ 'styles' ] },*/
        { name: 'colors', groups: [ 'colors' ] },
        { name: 'tools', groups: [ 'tools' ] },
        { name: 'others', groups: [ 'others' ] },
        { name: 'about', groups: [ 'about' ] }
    ],
    // Remove the redundant buttons from toolbar groups defined above.
   removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
  });
  
  });
  
  //click on cancel button of Resignation form
  //$('body').on('click', '.resign-form-cancel-btn', function(){
  $('.resign-form-cancel-btn').off().on('click', function() {
    $.when( clear_resign_div() ).done(function() {
      if(resignation_list_count == 1){
         waitingDialog.show('Please Wait...');
         $(".res-btn-contain").prepend(apply_resign_button);
         $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
         var resign_get_para = "display_wizards_steps";
         var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
         $(".wizards-step-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
      }else if(resignation_list_count > 1){//table listing
         waitingDialog.show('Please Wait...');
      
         if(!is_resign_applied_status && !final_goodbye_status){
           $(".res-btn-contain").prepend(apply_resign_button);
           $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
         }
         var resign_get_para = "user_resignation_list";
         var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
         $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
      }else if(resignation_list_count == 0){
       $(".res-btn-contain").prepend("<b class='no-res-apply'>We do not find any records to show  </b>   "+apply_resign_button);
      }
    });
  });
  
  //Remove error label
  $(document).on('change keyup blur', '#notice_period_last_date', function(){
      var notice_val = $('#notice_period_last_date').val();
      if(notice_val) {
          $('#notice_period_last_date-error').remove();
      }
  });
  
  $(document).on('change blur', '#resign_reason', function(){
      var resign_reason = $('#resign_reason').val();
      if(resign_reason) {
          $('#resign_reason-error').remove();
      }
  });

  $(document).on('change', '.case-checklist-subreasons', function(){
     if($('.case-checklist-subreasons:checked').length > 0){
        $("#resign_subreasons-error").remove();
     }
  });
  
  CKEDITOR.instances.resign_comment.on('key', function () {
      CKEDITOR.instances.resign_comment.updateElement();
      var resign_comment = $('#resign_comment').val();
      if(resign_comment.length > 0 ){
          $('#resign_comment-error').remove();   
      }
  });

    $(".multiselect-resign-reasons").change(function () {
       var getReasonsGroup = $(this).val();
        if(getReasonsGroup){
            var getSubResponse = getAjaxSubReasons(getReasonsGroup);
            $(".show-sub-reasons").show();
        }else{
            $(".show-sub-reasons").hide();
        }
    });

    function getAjaxSubReasons(getReasonsGroup){
        $.ajax({
              url: subreasons_url,
              type: 'POST',
              data: {getReasonsGroup: getReasonsGroup},
              dataType: "json",
              beforeSend: function () {
                waitingDialog.show('Please Wait...');
              },
              success: function(returnData) {
                var storeData = "";
                if(returnData.is_success){
                    if(returnData.getReasonsData && returnData.response){
                        $.each(returnData.getReasonsData, function (i,v) {
                            var reason_title = v.title;
                            var total_sub_reasons = v.total_sub_reasons;
                            if(total_sub_reasons > 0){
                                storeData += '<div class="contain-sub-reasons col-lg-6 col-md-6 col-sm-6 col-xs-6"><div class="section-title resign-reason-title"><h6><u>'+reason_title+'</u></h6></div>';
                                $.each(returnData.response, function (j,x) {
                                    if(v.id == x.resign_reason_id){
                                        storeData +=  '<div class="checkbox-list-container"><p><input type="checkbox" class="case-checklist-subreasons" name="resign_subreasons[]" value="'+x.id+'" /><span class="resign-sub-reason-title">'+x.title+'</span></p></div>';
                                    }
                                });
                                storeData += '</div>'; 
                            }
                        });
                        
                        $('.show-sub-reasons').html(storeData);
                        $('.case-checklist-subreasons').uniform();
                        $.uniform.update();
                    }
                }  
              },
              complete: function () {
                  waitingDialog.hide();
              }           
        });
    }

    $('.resign-select2').select2();
    $('.case-checklist-subreasons').uniform();
</script>
<?php  
  //when click on apply withdraw resignation button this condition page load withdraw form
  }elseif(isset($resign_get_para) &&  !empty($resign_get_para)  && $resign_get_para == "withdraw_resig_btn_click"){
     $user_details = $profile_data['user_accounts'];
     $db_resign_date = $user_details['uacc_ext_resignation_date']; 
     $span_error_display = "";
     if(!$resign_approver){
         $span_error_display = '<span class="require-sym">*</span>';
     } 
     ?>
<!-- <div class="resign-form-start-class"> -->
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Withdrawal Date:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $withdraw_date = date("d-M-Y");
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$withdraw_date.'</b></label>';
        ?>  
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Withdrawal Message:<?php echo $span_error_display; ?></label>
    <?php
      $db_withdraw_comment = preg_replace('~>\\s+<~m', '><', $user_details['uacc_ext_withdraw_comment']);
      $field_withdraw_comment = (!empty($db_withdraw_comment))?$db_withdraw_comment:"";
      ?>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
      <textarea name="withdrawal_description" id="withdrawal_description" class="form-control ck-pass-edit" rows="10"></textarea>
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Date of Resignation:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        if(!empty($resignation_details['resign_ext_resignation_date'])){
          $res_date = strtotime($resignation_details['resign_ext_resignation_date']);
          $res_date = date("d-M-Y", $res_date);
        }
        $field_res_date = (!empty($res_date))?$res_date:null;
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_date.'</b></label>';
        ?> 
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="uacc_ext_resig_sys_notice_last_date" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">System Notice Period Last Date:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $db_sys_notice_last_date = $resignation_details['uacc_ext_resig_sys_notice_last_date'];
         if(!empty($db_sys_notice_last_date)){
           $res_sys_notice_last_date = strtotime($db_sys_notice_last_date);
           $res_sys_notice_last_date = date("d-M-Y", $res_sys_notice_last_date);
         }
        $field_res_sys_notice_last_date = (!empty($res_sys_notice_last_date))?$res_sys_notice_last_date:null;
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_sys_notice_last_date.'</b></label>';
        ?> 
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Approved Notice Period Last Date:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $db_app_notice_last_date = $resignation_details['uacc_ext_resig_approve_notice_last_date'];
         if(!empty($db_app_notice_last_date)){
           $res_app_notice_last_date = strtotime($db_app_notice_last_date);
           $res_app_notice_last_date = date("d-M-Y", $res_app_notice_last_date);
         }
        $field_res_app_notice_last_date = (!empty($res_app_notice_last_date))?$res_app_notice_last_date:"Not Approved Yet";
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_app_notice_last_date.'</b></label>';
        ?>
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Approved Date:</label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
      <?php
        $db_approved_date = $resignation_details['uacc_ext_resig_approved_date']; 
         if(!empty($db_approved_date)){
            $res_approved_date = strtotime($db_approved_date);
            $res_approved_date = date("d-M-Y", $res_approved_date);
         }
           $field_res_approved_date = (!empty($res_approved_date))?$res_approved_date:"Not Approved Yet";
           echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_approved_date.'</b></label>';
        ?> 
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="name" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Resignation Status:</label>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
      <?php
        $uacc_ext_resig_status = $resignation_details['uacc_ext_resig_status']; 
        if($uacc_ext_resig_status){ 
          foreach ($resign_status_list as $desg_key => $desg_value) {
             if (isset($uacc_ext_resig_status) && intval($uacc_ext_resig_status) == intval($desg_value['key'])) {
                $resig_status_display = $desg_value['value'];
             }
          }
        }
          $field_res_status = (!empty($resig_status_display))?$resig_status_display:"Not Approved Yet";
          echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_status.'</b></label>';
          ?>
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="resign_leaving_reason" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Resignation Reason:</label>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 display-sub-reasons">
      <?php
        if($resignation_details['uacc_ext_resign_reason']){
          if(!empty($reasonsList)){
            $checked = "checked";
            $readonly = "disabled";
            foreach ($reasonsList as $key => $reasonVal) {
              echo '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6"><div class="section-title resign-reason-title"><h6><u>'.$reasonVal['title'].'</u></h6></div>';

                foreach ($subReasonsList as $key => $subReasonsVal) {
                    if($reasonVal['id'] == $subReasonsVal['resign_reason_id']){
                      echo '<div class="checkbox-list-container"><p><input '.$readonly.' type="checkbox" '.$checked.' class="case-checklist-subreasons" /><span class="resign-sub-reason-title">'.$subReasonsVal['title'].'</span></p></div>';
                  }
                }

              echo "</div>";
            }
          }
        } 
        ?>
    </div>
  </div>
  <div class="form-group resig-form-group">
    <label for="resign_comment" class="control-label text-nowrap col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Resignation Message:</label>
    <?php
      $db_resign_comment = $resignation_details['uacc_ext_resign_comment'];
      $field_resign_comment = (!empty($db_resign_comment))?$db_resign_comment:"";
      ?>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 form-control-custom">
      <?php echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment">'.$field_resign_comment.'</label>'; ?>
    </div>
  </div>
  <?php  if(isset($resignation_details['uacc_ext_approve_reject_comment']) && !empty($resignation_details['uacc_ext_approve_reject_comment'])){ ?>
  <div class="form-group resig-form-group">
    <label  class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 label-dis-left">Resignation Status Message:</label>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 form-control-custom">
      <?php
        $db_status_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_approve_reject_comment']); 
        $field_status_comment = (!empty($db_status_comment))?$db_status_comment:NULL;
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment">'.$field_status_comment.'</label>';
        ?>
    </div>
  </div>
  <?php  } ?>
  <div class="modal-footer resig-frm-footer">
    <button type="button" class="btn btn-danger withdraw-form-cancel-btn" data-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-success" id="withdraw_submit_button" name="withdraw_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="withdraw-frm-btn-loader"></i>Withdraw, It</button>
  </div>
</div>
<script type="text/javascript">
  var read_only = true;
  $(document).ready(function() {
    //Before create destroy ckeditor
    if(CKEDITOR.instances.withdrawal_description){
        CKEDITOR.instances.withdrawal_description.destroy();
    } 
    
  var read_only = true;
  if(!resign_approver_js || is_admin ){
   read_only = false;
  }
  CKEDITOR.replace( 'withdrawal_description', {
      height: '280px',
      readOnly: read_only,
       toolbarGroups: [
         { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
         { name: 'forms', groups: [ 'forms' ] },
         { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
         { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
         { name: 'links', groups: [ 'links' ] },
         { name: 'insert', groups: [ 'insert' ] },
         { name: 'colors', groups: [ 'colors' ] },
         { name: 'tools', groups: [ 'tools' ] },
         { name: 'others', groups: [ 'others' ] },
         { name: 'about', groups: [ 'about' ] }
     ],
      // Remove the redundant buttons from toolbar groups defined above.
     removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
  });
     
          $('#withdraw_submit_button').click(function() {
              if(withdraw_valid()){
                swal({
                  title: "Are you sure, you want to withdraw your resignation?",
                  type: "success",
                  showCancelButton: true,
                  confirmButtonColor: "#28a745",
                  confirmButtonText: "Ok",
                  cancelButtonText: "Cancel",
                  closeOnConfirm: false,
                },
                function(param){
                  if(param == false){
                    return false;
                  }
                  var withdrawal_description = CKEDITOR.instances.withdrawal_description.getData();   
                  if(withdrawal_description){
                     var url = "<?php echo $insert_resign_form; ?>";
                     var resign_id = "<?php echo $resign_id; ?>";
                     var withdrawal_form = true;
                     $.ajax({
                       url: url,
                       type: "POST",
                       data: {withdrawal_description: withdrawal_description,
                              withdrawal_form: withdrawal_form,
                              user_id: uacc_id,
                              resign_id: resign_id,
                             },
                       beforeSend: function () {
                           $('#withdraw_submit_button').attr('disabled', 'disabled');
                           $('#withdraw-frm-btn-loader').show();
                           $('.confirm').attr('disabled', 'disabled');
                           $('.cancel').attr('disabled', 'disabled');
                       },
                       success: function (returnData) {
                         if (returnData.is_success) {
                            //show_stack('success',returnData.msg_string);
                            //setTimeout(function(){$('.alert.bg-success').remove();},2500);
                            swal({
                                title: "Resignation has been withdrawal successfully!",
                                confirmButtonColor: "#66BB6A",
                                type: "success"
                            }, function() { 
                              $.when( clear_resign_div() ).done(function() {
                                if(resignation_list_count > 1){
                                    waitingDialog.show('Please Wait...');
                                    //if(!is_resign_applied_status && !final_goodbye_status){
                                      $(".res-btn-contain").prepend(apply_resign_button);
                                      $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
                                    //}
                                    var resign_get_para = "user_resignation_list";
                                    var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                                    $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                                }else{
                                  waitingDialog.show('Please Wait...');
                                  $(".res-btn-contain").prepend(apply_resign_button);
                                  var resign_get_para = "display_wizards_steps";
                                  var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                                  $(".wizards-step-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
                                }
                              });
                            });
                         }else{
                           show_stack('error',returnData.msg_string);
                           $( ".cancel" ).trigger( "click" );
                         }
                       },
                       error: function (xhr, ajaxOptions, thrownError) {
                            show_stack('error','Server encounter an error');
                            $( ".cancel" ).trigger( "click" );
                       },
                       complete: function () {
                         $("#withdraw_submit_button").removeAttr("disabled");
                         $('#withdraw-frm-btn-loader').hide();
                         $(".confirm").removeAttr("disabled");
                         $(".cancel").removeAttr("disabled");
                       }
                     });
                  }
                });
              }
          });
     
          //function for check Withdraw Resignation
            function withdraw_valid(){
                var withdraw_valid = true;
        
                CKEDITOR.instances.withdrawal_description.updateElement();
                var withdrawal_comment = $('#withdrawal_description').val();
                
                if(!withdrawal_comment){
                    $(".validation-error-label").remove();
                    $('#cke_withdrawal_description').after(' <label id="withdrawal_comment-error" class="validation-error-label">Please enter withdrawal message</label>');
                    withdraw_valid =  false;
                }
                return withdraw_valid;
            }
     
             //on key press remove error withdraw comment
             CKEDITOR.instances.withdrawal_description.on('key', function () {
                CKEDITOR.instances.withdrawal_description.updateElement();
                var withdrawal_description = $('#withdrawal_description').val();
                if(withdrawal_description.length > 0 ){
                    $('#withdrawal_comment-error').remove();   
                }
            }); 
     });       
</script>
<?php
  //After apply resignation or withdrawal form load step wizards
  }elseif(isset($resign_get_para) &&  !empty($resign_get_para)  && $resign_get_para == "display_wizards_steps"){
  
  $span_error_display = $disp_resign_date = "";
  if(!empty($resignation_details['resign_ext_resignation_date'])){
   $app_resign_date = strtotime($resignation_details['resign_ext_resignation_date']);
   $disp_resign_date = date("jS M,Y", $app_resign_date);
  }
$error_label_display = "";
if(!$resignation_details['extended_notice_period_date']){
  $error_label_display = '<span class="require-sym">*</span>';
} 

$span_error_display = "";
if(!$resign_approver){
   $span_error_display = '<span class="require-sym">*</span>';
}
  
  $resig_status_display = "";
  $db_uacc_ext_resig_status = $resignation_details['uacc_ext_resig_status'];
  if($db_uacc_ext_resig_status){ 
    foreach ($resign_status_list as $desg_key => $desg_value) {
       if (isset($db_uacc_ext_resig_status) && intval($db_uacc_ext_resig_status) == intval($desg_value['key'])) {
          $resig_status_display = $desg_value['value'];
       }
    }
  }
?>
<style type="text/css">
  .regisnation-form-contain{
  padding-top: 0px;
  }
</style>
<?php
  if( ($final_goodbye_status && $resignation_list_count == 1) || ($get_resign_status == $left_without_notice_key) || ($get_resign_status == $laid_off_key) ){
  ?>
<style type="text/css">
  .res-heading-btn{
  height: 0px !important;
  padding: 0px !important;
  }
  .regisnation-form-contain{
  padding-top: 0px !important;
  }  
</style>
<?php } ?>
<div class="resign-form-div can_wiz_form can_form_part_display" id="resign-form-step-div">
  <h6><span class="resign-step-title">Applied</span><br/><small>On: <?php echo $disp_resign_date; ?></small></h6>
  <fieldset id="fieldset_applied_info" class="resign_fieldset_cls">
    <div class="row" <?= $applied_width; ?>>
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Applied</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group resign-cust-form-group">
          <label for="name" class="control-label <?= $column_display_label; ?> <?= $approve_nowrap; ?> label-dis-left">Date Of Resignation:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              if(!empty($resignation_details['resign_ext_resignation_date'])){
                $res_date = strtotime($resignation_details['resign_ext_resignation_date']);
                $res_date = date("d-M-Y", $res_date);
              }
                $field_res_date = (!empty($res_date))?$res_date:null;
                if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key ){
                   $field_res_date = "NA";
                 }
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_date.'</b></label>';
                ?>
          </div>
          <label for="uacc_ext_resig_sys_notice_last_date" class="control-label text-nowrap <?= $column_display_label; ?> <?= $approve_nowrap; ?> label-dis-left">System Notice Period Last Date:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $db_sys_notice_last_date = $resignation_details['uacc_ext_resig_sys_notice_last_date'];
               if(!empty($db_sys_notice_last_date)){
                 $res_sys_notice_last_date = strtotime($db_sys_notice_last_date);
                 $res_sys_notice_last_date = date("d-M-Y", $res_sys_notice_last_date);
               }
                 $field_res_sys_notice_last_date = (!empty($res_sys_notice_last_date))?$res_sys_notice_last_date:null;
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_res_sys_notice_last_date = "NA";
                 }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_sys_notice_last_date.'</b></label>';
                 ?>
          </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label for="uacc_ext_resig_approved_date" class="control-label <?= $column_display_label; ?> text-nowrap label-dis-left">Approved Notice Period Last Date:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $db_approved_date = $resignation_details['uacc_ext_resig_approve_notice_last_date']; 
               if(!empty($db_approved_date)){
                 $res_approved_date = strtotime($db_approved_date);
                 $res_approved_date = date("d-M-Y", $res_approved_date);
               }
                 $field_res_approved_date = (!empty($res_approved_date))?$res_approved_date:"Not Approved Yet";
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_res_approved_date = "NA";
                 }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_approved_date.'</b></label>';
                 ?>
          </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label for="uacc_ext_resign_reason" class="control-label <?= $column_display_label; ?> <?= $approve_nowrap; ?> label-dis-left">Resignation Reason:</label>
              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 display-sub-reasons">
                <?php
                    if(!empty($reasonsList)){
                      $checked = "checked";
                      $readonly = "disabled";
                      foreach ($reasonsList as $key => $reasonVal) {
                        echo '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6"><div class="section-title resign-reason-title"><h6><u>'.$reasonVal['title'].'</u></h6></div>';

                          foreach ($subReasonsList as $key => $subReasonsVal) {
                              if($reasonVal['id'] == $subReasonsVal['resign_reason_id']){
                                echo '<div class="checkbox-list-container"><p><input '.$readonly.' type="checkbox" '.$checked.' class="case-checklist-subreasons" /><span class="resign-sub-reason-title">'.$subReasonsVal['title'].'</span></p></div>';
                            }
                          }

                        echo "</div>";
                      }
                    }
                  ?>
              </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label class="control-label text-nowrap <?= $column_display_label; ?> <?= $approve_nowrap; ?> label-dis-left">Resignation Message:</label>
          <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
            <?php
              $field_resign_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_resign_comment']); 
              $resign_read_comment = "";
              //$field_resign_comment = (!empty($db_resign_comment))?$db_resign_comment:NULL;
              if($field_resign_comment){
                 $resign_read_comment = "resign-read-comment";
               }
               if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_resign_comment = "NA";
                   $resign_read_comment = "resign-font-weight-bold";
               }
               echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 '.$resign_read_comment.'">'.$field_resign_comment.'</label>';
              ?>   
          </div>
        </div>
      </div>
    </div>
  </fieldset>
  <?php
    $app_reje_s = array($approved_key, $reject_key);
    if (in_array($db_uacc_ext_resig_status, $app_reje_s)){
     $approve_date = strtotime($resignation_details['uacc_ext_resig_approved_date']);
     $status_date = ": ".date("jS M,Y", $approve_date);
    }elseif($db_uacc_ext_resig_status == $withdrawal_key){
     $withdraw_date = strtotime($resignation_details['uacc_ext_withdraw_date']);
     $status_date = ": ". date("jS M,Y", $withdraw_date);
    }else{
     $status_date = "";
    } 
    ?>
  <h6><span class="resign-step-title">Status</span><br/><small><?php echo $resig_status_display.$status_date; ?></small></h6>
  <fieldset id="fieldset_technical_info" class="resign_fieldset_cls">
    <div class="row" <?= $status_width; ?> >
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Status</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group resign-cust-form-group">
          <label for="name" class="control-label <?= $column_display_label; ?> label-dis-left">Date Of Resignation:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              if(!empty($resignation_details['resign_ext_resignation_date'])){
                $res_date = strtotime($resignation_details['resign_ext_resignation_date']);
                $res_date = date("d-M-Y", $res_date);
              }
                $field_res_date = (!empty($res_date))?$res_date:null;
                if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_res_date = "NA";
                }
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_date.'</b></label>';
                ?>
          </div>
          <label for="uacc_ext_resig_sys_notice_last_date" class="control-label text-nowrap <?= $column_display_label; ?> label-dis-left">System Notice Period Last Date:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $db_sys_notice_last_date = $user_details['uacc_ext_resig_sys_notice_last_date'];
               if(!empty($db_sys_notice_last_date)){
                 $res_sys_notice_last_date = strtotime($db_sys_notice_last_date);
                 $res_sys_notice_last_date = date("d-M-Y", $res_sys_notice_last_date);
               }
                 $field_res_sys_notice_last_date = (!empty($res_sys_notice_last_date))?$res_sys_notice_last_date:null;
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_res_sys_notice_last_date = "NA";
                 }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_sys_notice_last_date.'</b></label>';
                 ?>
          </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label class="control-label <?= $column_display_label; ?> text-nowrap label-dis-left">Approved Notice Period Last Date:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $approve_notice_last_date = $resignation_details['uacc_ext_resig_approve_notice_last_date']; 
               if(!empty($approve_notice_last_date)){
                 $res_approved_date = strtotime($approve_notice_last_date);
                 $res_approved_date = date("d-M-Y", $res_approved_date);
               }
                 $field_res_approved_date = (!empty($res_approved_date))?$res_approved_date:"Not Approved Yet";
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                   $field_res_approved_date = "NA";
                 }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_approved_date.'</b></label>';
                 ?>
          </div>
        </div>
        <?php
            //script for get user leave after resignation apply and count leave and add leave in extended last date 
            //get user leave data for last step final good bye
            $user_leave_no = intval(0);
            $leave_extended_date = $resignation_details['uacc_ext_resig_approve_notice_last_date'];
            //Get User Leave apply, count all user leave after resignation
            $get_user_leave = get_resignation_user_leave($uacc_id);
            if($get_user_leave){
              $user_leave_no = $get_user_leave->total_leave;
              if($user_leave_no){
                $user_leave_no = ($user_leave_no) ? $user_leave_no : intval(0);
                  $round_user_leave_no = round($user_leave_no);
                  $leave_resign_notice_last_date = $resignation_details['uacc_ext_resig_approve_notice_last_date'];

                  if($leave_resign_notice_last_date && !empty($leave_resign_notice_last_date)){
                    $temp_generate_start_date = DateTime::createFromFormat('Y-m-d', $leave_resign_notice_last_date);
                    $generate_m = $temp_generate_start_date->format("m");
                    $generate_y = $temp_generate_start_date->format("Y");
                    $pass_data = $generate_m."-".$generate_y;
                    $for_next_month = $generate_y."-".$generate_m."-01";

                    $dt = strtotime($for_next_month);
                    $next_month_pass = date("m-Y", strtotime("+1 month", $dt));

                    $working_days = get_working_days($pass_data);
                    $next_month_working_days = get_working_days($next_month_pass);
                    $merge_month = array_merge($working_days,$next_month_working_days);
                    $key = array_search($leave_resign_notice_last_date, $merge_month);

                    //if date is not found in array means id date is holiday then search next date
                    if(!$key){
                      for ($i=1; $i<=30 ; $i++) { 
                        $convert_date = strtotime($i." day", strtotime($leave_resign_notice_last_date));
                        $new_date = date("Y-m-d", $convert_date);
                        $key = array_search($new_date, $merge_month);
                        if($key){
                           break; 
                        }                     
                      }
                    }

                    $get_specific_key = ($key+$round_user_leave_no);
                    $leave_extended_date = $merge_month[$get_specific_key];
                  }
                }else{
                  $user_leave_no = intval(0);
                }
            }
            ?>
            <?php //if($user_leave_no >= 0){ ?>  
              <div class="form-group form-control-custom leave_taken_div" <?= $div_bottom_style; ?>>
                <label class="control-label <?= $column_display_label; ?> text-nowrap label-dis-left" <?= $left_side_label ?> >No of Leaves:</label>
                <div class="<?= $column_display_text; ?>">
                  <?php
                  $field_value = "";
                  if(isset($resignation_details['final_leave_no_days']) && !empty($resignation_details['final_leave_no_days'])){
                    $field_value = $resignation_details['final_leave_no_days'];
                  }else{
                    $field_value = $user_leave_no;
                  }

                  //Get user leave listing
                  $get_user_apply_leave = get_resignation_user_leave($uacc_id,$get_leave_list = TRUE);
                  if($get_user_apply_leave){
                    $num=1;
                    foreach ($get_user_apply_leave as $key => $leave_val) {
                      $leav_no_of_days = $leav_start_date = $leav_end_date = $leav_type = $leav_primary_type = $leav_status = $leav_type_system = NULL;
                      $get_leave_apply_date = $leave_apply_date = $leave_start_date = NULL;

                      $get_leave_apply_date = new DateTime($leave_val["leav_created_date"]);
                      $leave_apply_date = $get_leave_apply_date->format('j M, Y');
                      $get_leave_start_date = new DateTime($leave_val["leav_start_date"]);
                      $leave_start_date = $get_leave_start_date->format('j M, Y');
                      $get_leav_end_date = new DateTime($leave_val["leav_end_date"]);
                      $leav_end_date = $get_leav_end_date->format('j M, Y');
                      $leav_no_of_days = $leave_val['leav_no_of_days'];

                      $response .=  '<tr>'.
                                    '<td>'.$num.'</td>'.
                                    '<td>'.$leave_apply_date.'</td>'.
                                    '<td>'.$leave_start_date.'</td>'.
                                    '<td>'.$leav_end_date.'</td>'.
                                    '<td>'.$leav_no_of_days.'</td>'.
                                    '</tr>';
                                    $num++;
                    }
                    $data = '<div class=""><table class="table table-striped table-bordered dt-responsive" cellspacing="0" width="80%"><thead><tr><th class="resign-leave-th">Sr#</th><th class="resign-leave-th">Apply Date</th><th class="resign-leave-th">Start Date</th><th class="resign-leave-th">End Date</th><th class="resign-leave-th">#Days</th></tr></thead><tbody>'.$response.'</tbody></table></div>';
                  }

                  if($user_leave_no > 0){
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b><span class="theme-color custom_tooltip resign-info" data-original-title="Written" data-popup="tooltip"><i class="icon-info3" aria-hidden="true"></i><span class="tooltiptext">'.$data.'</span></a></span></label>';
                  }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                  }
                  ?>
                </div>
                <label class="control-label <?= $column_display_label; ?> text-nowrap label-dis-left" <?= $right_side_label; ?> >Extended Notice Period Date:</label>
                <div class="<?= $column_display_text; ?>">
                  <?php
                  $field_value = "";
                  if(isset($resignation_details['extended_notice_period_date']) && !empty($resignation_details['extended_notice_period_date'])){
                    $extended_notice_period_date = $resignation_details['extended_notice_period_date'];
                    $extended_notice_period_date = date_create($extended_notice_period_date);
                    $field_value = date_format($extended_notice_period_date,"d-M-Y");
                  }else{
                    if($leave_extended_date){
                      $leave_extended_date_display = date_create($leave_extended_date);
                      $field_value = date_format($leave_extended_date_display,"d-M-Y");
                    }
                  }
                  echo '<label class="control-label extend_last_leave_lbl col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                  ?>
                </div>
              </div>
            <?php //} ?>
        <div class="form-group resign-cust-form-group">
          <label class="control-label <?= $column_display_label; ?> label-dis-left">Resignation Status:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $uacc_ext_resig_status = $resignation_details['uacc_ext_resig_status']; 
              if($uacc_ext_resig_status){ 
                foreach ($resign_status_list as $desg_key => $desg_value) {
                   if (isset($uacc_ext_resig_status) && intval($uacc_ext_resig_status) == intval($desg_value['key'])) {
                      $resig_status_display = $desg_value['value'];
                   }
                }
              }
                $field_res_status = (!empty($resig_status_display))?$resig_status_display:"Not Approved Yet";
                if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                  $field_res_status = "NA";
                }
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_status.'</b></label>';
                ?>
          </div>
        </div>
        <?php  if($resignation_details['uacc_ext_withdraw_date']){ ?>
        <div class="form-group resign-cust-form-group">
          <label class="control-label <?= $column_display_label; ?> label-dis-left">Withdrawal Date:</label>
          <div class="<?= $column_display_text; ?>">
            <?php
              $db_uacc_ext_withdraw_date = $resignation_details['uacc_ext_withdraw_date']; 
               if(!empty($db_uacc_ext_withdraw_date)){
                 $res_withdraw_date = strtotime($db_uacc_ext_withdraw_date);
                 $res_withdraw_date = date("d-M-Y", $res_withdraw_date);
               }
                 $field_res_withdraw_date = (!empty($res_withdraw_date))?$res_withdraw_date:"Not Approved Yet";
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                    $field_res_withdraw_date = "NA";
                  }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_withdraw_date.'</b></label>';
              ?> 
          </div>
        </div>
        <?php } ?>
        <div class="form-group resign-cust-form-group">
          <label class="control-label <?= $column_display_label; ?> label-dis-left">Resignation Reason:</label>
          <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 display-sub-reasons">
            <?php
                if(!empty($reasonsList)){
                  $checked = "checked";
                  $readonly = "disabled";
                  foreach ($reasonsList as $key => $reasonVal) {
                    echo '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6"><div class="section-title resign-reason-title"><h6><u>'.$reasonVal['title'].'</u></h6></div>';

                      foreach ($subReasonsList as $key => $subReasonsVal) {
                          if($reasonVal['id'] == $subReasonsVal['resign_reason_id']){
                            echo '<div class="checkbox-list-container"><p><input '.$readonly.' type="checkbox" '.$checked.' class="case-checklist-subreasons" /><span class="resign-sub-reason-title">'.$subReasonsVal['title'].'</span></p></div>';
                        }
                      }

                    echo "</div>";
                  }
                }
              ?>
          </div>
        </div>
        <div class="form-group form-control-custom-last resign-cust-form-group">
          <label  class="control-label <?= $column_display_label; ?> <?= $user_nowrap; ?> label-dis-left">Resignation Message:</label>
          <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
            <?php
              $resign_read_comment = "";  
              $field_resign_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_resign_comment']); 
              //$field_resign_comment = (!empty($db_resign_comment))?$db_resign_comment:NULL;
              if($field_resign_comment){
               $resign_read_comment = "resign-read-comment";
              }
              if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
               $field_resign_comment = "NA";
               $resign_read_comment = "resign-font-weight-bold";
              }
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 '.$resign_read_comment.'">'.$field_resign_comment.'</label>';
              ?>
          </div>
        </div>
        <?php  if(isset($resignation_details['uacc_ext_withdraw_comment']) && !empty($resignation_details['uacc_ext_withdraw_comment'])){ ?>
        <div class="form-group form-control-custom-last resign-cust-form-group">
          <label  class="control-label <?= $column_display_label; ?> <?= $user_nowrap; ?> label-dis-left">Withdrawal Message:</label>
          <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
            <?php
              $field_resign_withdraw_comment = $resign_read_comment =  "";
               $field_resign_withdraw_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_withdraw_comment']); 
              if($field_resign_withdraw_comment){
                $resign_read_comment = "resign-read-comment";
              }
              if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
               $field_resign_withdraw_comment = "NA";
               $resign_read_comment = "resign-font-weight-bold";
              }
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 '.$resign_read_comment.'">'.$field_resign_withdraw_comment.'</label>';
               ?>
          </div>
        </div>
        <?php  } ?>
        <?php  if(isset($resignation_details['uacc_ext_approve_reject_comment']) && !empty($resignation_details['uacc_ext_approve_reject_comment'])){ ?>
        <div class="form-group form-control-custom-last resign-cust-form-group">
          <label  class="control-label <?= $column_display_label; ?> <?= $approve_nowrap; ?> label-dis-left">Resignation Status Message:</label>
          <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
            <?php
              $field_status_comment = $resign_read_comment =  "";
                 $db_status_comment = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_approve_reject_comment']); 
                 $field_status_comment = (!empty($db_status_comment))?$db_status_comment:NULL;
                 if($field_status_comment){
                    $resign_read_comment = "resign-read-comment";
                 }
                 if($get_resign_status == $left_without_notice_key || $get_resign_status == $laid_off_key){
                    $field_status_comment = "NA";
                    $resign_read_comment = "resign-font-weight-bold";
                  }
                 echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 '.$resign_read_comment.'">'.$field_status_comment.'</label>';
                 ?>
          </div>
        </div>
        <?php  } ?>  
      </div>
    </div>
  </fieldset>

  <h6><span class="resign-step-title">Exit Interview Form</span></h6>
    <fieldset id="fieldset_exit_interview_form_info" class="resign_fieldset_cls">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
        	<div class="col-md-8 col-sm-8 col-xs-8">
	          <div class="x_title">
	            <h4>Exit Interview Form</h4>
	          </div>
	        </div>
	        <?php if($exit_form_name && $resign_approver){  ?>
		        <div class="col-md-4 col-sm-4 col-xs-4" style="margin-top:12px;">
		        	<span><b>Download Exit Form:</b></span>
		        	<a class='offer-caret-value' href='<?php echo $get_aws_file; ?>' target='_blank' title='Download Exit Form'><i class='icon-file-pdf font-offer-lg theme-color'></i></a>
		        	<!-- <a href="#" title='Download Exit Form' class="btn theme-bg-color btn-labeled emp_form_print"><b><i class="icon-file-pdf"></i></b> Download Exit Form</a> -->
		        </div>
		    <?php } ?>    
	        <div class="clearfix"></div>  
        </div>
      </div>
      <div class="exit-interview-form-container">
      </div>
    </fieldset>

  <h6><span class="resign-step-title">Checklist</span></h6>
  <fieldset id="fieldset_technical_info" class="resign_fieldset_cls">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Checklist</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 checklist-step">
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="add_all_pass_label">
            <?php
              $date_field_class = "checklist-date";
              $disabled_field = ($resign_approver) ? '' : 'disabled';
              $approver_field_disabled = $add_all_pass_checked_field = $read_only_field = '';
              if(isset($resignation_details['add_all_pass']) && !is_null($resignation_details['add_all_pass'])){
                $add_all_pass_checked_field = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
                $date_field_class = "checklist-date-field";
              }
              ?>
            <?php /* <input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $add_all_pass_checked_field; ?> name="add_all_pass" id="add_all_pass" <?php echo $disabled_field; ?>  /> <?php */?>
            <span class="resign-check-label">Added All Password in Snowflakes - verified and changed the necessary</span>

            <div id="all_pass_radio">
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['add_all_pass']=="1" ? 'checked="checked"' : '')?> name="add_all_pass" id="add_all_pass" <?= $read_only_field; ?> class="styled1 add_all_pass" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
              </label>
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['add_all_pass']=="0" ? 'checked="checked"' : '')?> name="add_all_pass" id="add_all_pass" <?= $read_only_field; ?> class="styled1 add_all_pass" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
              </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>
          <div class="date-message-div form-control-custom-last" id="all_pass_div" style="display: <?=(isset($resignation_details['add_all_pass_date']) && !empty($resignation_details['add_all_pass_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['add_all_pass_date']) && !empty($resignation_details['add_all_pass_date'])){
                  $add_all_pass_date = strtotime($resignation_details['add_all_pass_date']);
                  $field_value = date("d-M-Y", $add_all_pass_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($add_all_pass_checked_field) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="add_all_pass_date" id="add_all_pass_date" <?php echo $disabled_field; ?>>
              <?php
                $field_value = NULL;
                if(isset($resignation_details['add_all_pass_message']) && !empty($resignation_details['add_all_pass_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['add_all_pass_message']);
                }
                if($add_all_pass_checked_field){
                    if($resignation_details['add_all_pass_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
                <textarea name="add_all_pass_message" id="add_all_pass_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?>
            </div>     
          </div>
          <?php } ?>  
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="remove_server_access_label">
            <?php
              $approver_field_disabled = $remove_server_access_checked = $read_only_field = '';
              $remove_server_access_checked = "";
              if(isset($resignation_details['remove_server_access']) && !is_null($resignation_details['remove_server_access'])){
                $remove_server_access_checked = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
              }
              ?>
            <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $remove_server_access_checked; ?> name="remove_server_access" id="remove_server_access" <?php echo $disabled_field; ?> /><?php */ ?>
            <span class="resign-check-label">Remove the access from server - git, sql</span>

            <div id="remove_server_radio">
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['remove_server_access']=="1" ? 'checked="checked"' : '')?> name="remove_server_access" id="remove_server_access" <?= $read_only_field; ?> class="styled1 remove_server_access" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
              </label>
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['remove_server_access']=="0" ? 'checked="checked"' : '')?> name="remove_server_access" id="remove_server_access" class="styled1 remove_server_access" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
              </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>
          <div class="date-message-div form-control-custom-last" id="server_access_div" style="display: <?=(isset($resignation_details['remove_server_access_date']) && !empty($resignation_details['remove_server_access_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last"> 
              <?php
                $field_value = NULL;
                if(isset($resignation_details['remove_server_access_date']) && !empty($resignation_details['remove_server_access_date'])){
                  $remove_server_access_date = strtotime($resignation_details['remove_server_access_date']);
                  $field_value = date("d-M-Y", $remove_server_access_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($remove_server_access_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="remove_server_access_date" id="remove_server_access_date" <?php echo $disabled_field; ?>>
              <?php
                $field_value = NULL;
                if(isset($resignation_details['remove_server_access_message']) && !empty($resignation_details['remove_server_access_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['remove_server_access_message']);
                }
                if($remove_server_access_checked){
                    if($resignation_details['remove_server_access_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="remove_server_access_message" <?php echo $disabled_field; ?> id="remove_server_access_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?> 
            </div>  
          </div>
          <?php } ?> 
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="committed_in_git_label">
            <?php
              $approver_field_disabled = $committed_in_git_checked = $read_only_field = '';
              if(isset($resignation_details['committed_in_git']) && !is_null($resignation_details['committed_in_git'])){
                $committed_in_git_checked = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
              }
              ?>
            <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $committed_in_git_checked; ?> name="committed_in_git" id="committed_in_git" <?php echo $disabled_field; ?> /><?php */ ?>
            <span class="resign-check-label">Committed in git and all latest changes in DB</span>

            <div id="committed_in_git_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['committed_in_git']=="1" ? 'checked="checked"' : '')?> name="committed_in_git" id="committed_in_git" <?= $read_only_field; ?> class="styled1 committed_in_git" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['committed_in_git']=="0" ? 'checked="checked"' : '')?> name="committed_in_git" id="committed_in_git" <?= $read_only_field; ?> class="styled1 committed_in_git" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
              </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="committed_git_div" style="display: <?=(isset($resignation_details['committed_in_git_date']) && !empty($resignation_details['committed_in_git_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['committed_in_git_date']) && !empty($resignation_details['committed_in_git_date'])){
                  $committed_in_git_date = strtotime($resignation_details['committed_in_git_date']);
                  $field_value = date("d-M-Y", $committed_in_git_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($committed_in_git_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="committed_in_git_date" id="committed_in_git_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['committed_in_git_message']) && !empty($resignation_details['committed_in_git_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['committed_in_git_message']);
                }
                if($committed_in_git_checked){
                    if($resignation_details['committed_in_git_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="committed_in_git_message" <?php echo $disabled_field; ?> id="committed_in_git_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea> 
              <?php } ?>  
            </div>  
          </div>
          <?php  } ?>     
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="punch_card_return_label">
          <?php
            $approver_field_disabled = $punch_card_return_checked = $read_only_field = '';
            if(isset($resignation_details['punch_card_return']) && !is_null($resignation_details['punch_card_return'])){
              $punch_card_return_checked = "checked";
              $approver_field_disabled = "disabled";
              $read_only_field = "readonly";
            }
            ?>
          <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $punch_card_return_checked; ?> name="punch_card_return" id="punch_card_return" <?php echo $disabled_field; ?> /><?php */ ?>

          <span class="resign-check-label">Punch card return</span>
            <div id="punch_card_return_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['punch_card_return']=="1" ? 'checked="checked"' : '')?> name="punch_card_return" id="punch_card_return" <?= $read_only_field; ?> class="styled1 punch_card_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['punch_card_return']=="0" ? 'checked="checked"' : '')?> name="punch_card_return" id="punch_card_return" <?= $read_only_field; ?> class="styled1 punch_card_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="punch_card_div" style="display: <?=(isset($resignation_details['punch_card_return_date']) && !empty($resignation_details['punch_card_return_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['punch_card_return_date']) && !empty($resignation_details['punch_card_return_date'])){
                  $punch_card_return_date = strtotime($resignation_details['punch_card_return_date']);
                  $field_value = date("d-M-Y", $punch_card_return_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($punch_card_return_checked) ? 'disabled' : ''; ?> value="<?php echo $field_value; ?>" placeholder="DD-MM-YYYY" name="punch_card_return_date" id="punch_card_return_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['punch_card_return_message']) && !empty($resignation_details['punch_card_return_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['punch_card_return_message']);
                }
                if($punch_card_return_checked){
                    if($resignation_details['punch_card_return_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="punch_card_return_message" id="punch_card_return_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?>
            </div>
          </div>
          <?php } ?>       
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="all_hardware_return_label">
           <?php
            $approver_field_disabled = $all_hardware_return_checked = $read_only_field = '';
            if(isset($resignation_details['all_hardware_return']) && !is_null($resignation_details['all_hardware_return'])){
              $all_hardware_return_checked = "checked";
              $approver_field_disabled = "disabled";
              $read_only_field = "readonly";
            }
            ?> 
          <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" name="all_hardware_return" <?php echo $all_hardware_return_checked; ?> id="all_hardware_return" <?php echo $disabled_field; ?> /><?php */ ?>

          <span class="resign-check-label">All hardware return</span>
          <div id="all_hardware_return_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['all_hardware_return']=="1" ? 'checked="checked"' : '')?> name="all_hardware_return" id="all_hardware_return" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['all_hardware_return']=="0" ? 'checked="checked"' : '')?> name="all_hardware_return" id="all_hardware_return" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="all_hardware_div" style="display: <?=(isset($resignation_details['all_hardware_return_date']) && !empty($resignation_details['all_hardware_return_date']) ? 'block' : 'none')?>"> 
          <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last"> 
              <?php
                $field_value = NULL;
                if(isset($resignation_details['all_hardware_return_date']) && !empty($resignation_details['all_hardware_return_date'])){
                  $all_hardware_return_date = strtotime($resignation_details['all_hardware_return_date']);
                  $field_value = date("d-M-Y", $all_hardware_return_date);
                }
                ?>
              <input type="text" class="form-control <?=$date_field_class; ?>" <?php echo ($all_hardware_return_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="all_hardware_return_date" id="all_hardware_return_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['all_hardware_return_message']) && !empty($resignation_details['all_hardware_return_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['all_hardware_return_message']);
                }
                if($all_hardware_return_checked){
                  if($resignation_details['all_hardware_return_message']){
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                  }
                }else{
                ?>
              <textarea name="all_hardware_return_message" id="all_hardware_return_message" class="form-control checklist-text-message" rows="5" placeholder="Message"><?php echo $field_value; ?></textarea> 
              <?php } ?> 
            </div>   
          </div>
        <?php } ?>
        </div>
        <!-- Assets assigned div -->
        <hr />
        <div class="resign-check-label"> Assets Assigned List : </div> <br />
        <div id="dynamicDivContainer"> 
          <!-- Assets assigned div -->
          <?php 
            $assignedAssets = array();
            if($approver_field_disabled){
              $assignedAssets = assignedAssets($uacc_id, $is_resign = 1);
            }else{
              $assignedAssets = assignedAssets($uacc_id);
            }
            
            if(!empty($assignedAssets)){ ?>
              <?php foreach ($assignedAssets as $key => $value) {
                $assetsCode = $value['unique_code'];
                $assId = $value['asset_id'];
                ?>
                <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
                  <label class="res-label" id="all_hardware_return_label">
                  <span class="resign-check-label"> Return this asset: <?=$assetsCode?></span>
                  <div id="all_assets_div<?=$assId; ?>">
                    <label class="radio-inline new_drop">
                      <input type="radio" name="assets_code<?=$assId; ?>" <?=($value['is_delete']=="1" ? 'checked="checked"' : '')?>  id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                    </label><?php if(isset($resignation_details['all_hardware_return']) && !is_null($resignation_details['all_hardware_return'])){ ?>
                    <label class="radio-inline new_drop">
                      <input type="radio" name="assets_code<?=$assId; ?>" <?=($value['is_delete']=="0" ? 'checked="checked"' : '')?> id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                    </label>
                      <?php }else{ ?>
                    <label class="radio-inline new_drop">
                      <input type="radio" name="assets_code<?=$assId; ?>" id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"> <span class="convText">No</span>
                    </label>
                    <?php } ?>
                  </div>
                </div>
              <?php  }
            } ?>
           <!-- End Assign assets -->
        
        </div>
      </div>
    </div>
  </fieldset>

<?php
if($resign_approver){
  $final_step_width = 'style="width:100%"';
  $right_side_label = 'style="width:19%"';
  $left_side_field = 'style="width:20%"';
  $doc_list_cls = "col-lg-8 col-md-8 col-sm-8 col-xs-8";
  if($final_goodbye_status){
    $left_side_label = 'style="width:14%"';
    $document_des = "margin-left:0px;";
  }else{
    $left_side_label = 'style="width:14%"';
    $document_des = "margin-left:25px;";
  }
}else{
  $final_step_width = '';
  $left_side_label = 'style="width:18%"';
  $right_side_label = 'style="width:20%"';
  $left_side_field = 'style="width:23%"';
  $document_des = "margin-left:0px;margin-bottom:20px !important;";
  $doc_list_cls = "col-lg-12 col-md-12 col-sm-12 col-xs-12";
}

if($resignation_details['uacc_ext_last_date'] && !empty($resignation_details['uacc_ext_last_date'])){
  $last_date_style = 'style="padding-left:0px;"';
  $div_bottom_style = 'style="margin-bottom:0px"';
}else{
  $last_date_style = "";
  $div_bottom_style = 'style="margin-bottom:0px"';
}
?>

  <h6><span class="resign-step-title">Final Goodbye</span></h6>
  <fieldset id="fieldset_technical_info" class="resign_fieldset_cls">
    <div class="row" <?= $final_step_width; ?>>
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Final Goodbye</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



        <div class="form-group form-control-custom leave_taken_div" <?= $div_bottom_style; ?>>
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Leave Taken:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
            <?php
            $field_value = "";
            if(isset($resignation_details['leave_taken'])){
              $leave_taken = $resignation_details['leave_taken'];
              if($leave_taken == 1){
                $field_value = "Yes";  
              }else{
                $field_value = "No";
              }
            }else{
              if($user_leave_no > 0){
                $field_value = "Yes";
              }else{
                $field_value = "No";
              }
            }
            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            ?>
          </div>

          <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 text-nowrap label-dis-left" <?= $right_side_label; ?> >Approved Notice Period Last Date:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
            <?php
            $field_value = "";
            $db_approved_date = $resignation_details['uacc_ext_resig_approve_notice_last_date'];
            if(!empty($db_approved_date)){
               $res_approved_date = strtotime($db_approved_date);
               $res_approved_date = date("d-M-Y", $res_approved_date);
            }
            $field_res_approved_date = (!empty($res_approved_date))?$res_approved_date:"Not Approved Yet";
            
            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_res_approved_date.'</b></label>';
            ?>
          </div>
        </div>
 
        <div class="form-group form-control-custom leave_taken_div" <?= $div_bottom_style; ?>>
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >No of Leaves:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
            <?php
            $field_value = "";
            if(isset($resignation_details['final_leave_no_days']) && !empty($resignation_details['final_leave_no_days'])){
              $field_value = $resignation_details['final_leave_no_days'];
            }else{
              $field_value = $user_leave_no;
            }
            
            if($user_leave_no > 0){
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b><span class="theme-color custom_tooltip resign-info" data-original-title="Written" data-popup="tooltip"><i class="icon-info3" aria-hidden="true"></i><span class="tooltiptext">'.$data.'</span></a></span></label>';
            }else{
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }

            ?>
          </div>
          <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 text-nowrap label-dis-left" <?= $right_side_label; ?> >Extended Notice Period Date:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
            <?php
            $field_value = "";
            if(isset($resignation_details['extended_notice_period_date']) && !empty($resignation_details['extended_notice_period_date'])){
              $extended_notice_period_date = $resignation_details['extended_notice_period_date'];
              $extended_notice_period_date = date_create($extended_notice_period_date);
              $field_value = date_format($extended_notice_period_date,"d-M-Y ");
            }else{
              if($leave_extended_date){
                $leave_extended_date_display = date_create($leave_extended_date);
                $field_value = date_format($leave_extended_date_display,"d-M-Y ");
              }
            }
            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            ?>
          </div>
        </div>

          <div class="form-group form-control-custom" <?= $div_bottom_style; ?>>
            <label for="uacc_ext_last_date" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Date Of Leaving:<?= $final_step_error_span; ?></label>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" <?= $last_date_style; ?>>
            <?php
            if(isset($resignation_details['uacc_ext_last_date']) && !empty($resignation_details['uacc_ext_last_date'])){
              $uacc_ext_last_date = $resignation_details['uacc_ext_last_date'];
              $uacc_ext_last_date = date_create($uacc_ext_last_date);
              $field_value = date_format($uacc_ext_last_date,"d-M-Y");
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }else{
            ?>  
            <input type="text" class="form-control" placeholder="DD-MM-YYYY" name="uacc_ext_last_date" id="uacc_ext_last_date" style="width: 150px;">
            <?php
             }
            ?>   
            </div>
          </div>

          <div class="form-group form-control-custom" style="margin-bottom: 0px !important">
            <?php if(!$final_goodbye_status && is_null($resignation_details['notice_period_served'])){  ?>
                <label for="notice_period_served" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Notice Period Served:<?= $final_step_error_span; ?></label>
                 <div id="notice_period_radio" class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label class="radio-inline new_drop">
                      <input type="radio" <?=($resignation_details['notice_period_served']=="1" ? 'checked="checked"' : '')?> name="notice_period_served" id="notice_period_served" class="styled1 notice_period_served" value="1"> <span class="convText">Yes </span>
                    </label>
                    <label class="radio-inline new_drop" id="next_notice_rad">
                      <input type="radio" <?=($resignation_details['notice_period_served']=="0" ? 'checked="checked"' : '')?> name="notice_period_served" id="notice_period_served" class="styled1 notice_period_served" value="0"><span class="convText"> No </span>
                    </label> 
                  </div>                 
              
            <?php }else{  
                if($resignation_details['notice_period_served'] == 1){
                  $notice_period_serve = "Yes";
                }else{
                    $notice_period_serve = "No";
                }
              ?>
              <label class="control-label col-lg-2 col-md-2 col-sm- col-xs-2" <?= $left_side_label ?> style="padding-left: 0px;">Notice Period Served:</label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
                  <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $notice_period_serve; ?></b></label>
              </div>
              <?php } ?>
          </div>

          <div class="form-group form-control-custom" style="margin-bottom: 0px!important">
              <?php
                $document_provided_disabled = '';
                $document_provided_checked = "";
                if(isset($resignation_details['document_provided'])){
                  if($resignation_details['document_provided'] == 1){
                    $document_provided_checked = "checked";
                    $document_provided_disabled = "disabled";
                  }
                }
              ?> 
              <?php
              if(!$final_goodbye_status && is_null($resignation_details['document_provided'])){?> 
                  <?php /* ?><input type="checkbox" <?php echo $document_provided_disabled; ?> class="case-checklist" name="document_provided" <?php echo $document_provided_checked; ?> id="document_provided" /><?php */ ?>
                  <label for="document_provided" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Document Provided:<?= $final_step_error_span; ?></label>
                  <div id="document_provided_radio" class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label class="radio-inline new_drop">
                      <input type="radio" <?=($resignation_details['document_provided']=="1" ? 'checked="checked"' : '')?> name="document_provided" id="document_provided" class="styled1 document_provided" value="1"> <span class="convText">Yes </span>
                    </label>
                    <label class="radio-inline new_drop" id="next_doc_rad">
                      <input type="radio" <?=($resignation_details['document_provided']=="0" ? 'checked="checked"' : '')?> name="document_provided" id="document_provided" class="styled1 document_provided" value="0"><span class="convText"> No </span>
                    </label> 
                  </div>
              <?php
              }else{ 
                  if($resignation_details['document_provided'] == 1){
                    $doc_pro = "Yes";
                  }else{
                    $doc_pro = "No";
                  }
              ?>
                <label class="control-label col-lg-2 col-md-2 col-sm- col-xs-2" <?= $left_side_label; ?>>Document Provided:</label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
                  <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 10px;"><b><?php echo $doc_pro; ?></b></label>
              </div>
            <?php } ?>
          </div>  

          <div class="form-group resig-form-group" id="document_list_div" style="<?= $document_des; ?>">
            <label for="document_list" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 label-dis-left padd-left" <?= $left_side_label ?>>Final Note:<?= $final_step_error_span; ?></label>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 padd-left">
              <?php
              $field_value = NULL;
              if(isset($resignation_details['document_list']) && !empty($resignation_details['document_list'])){
                $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['document_list']);
              }
              if($final_goodbye_status){
                if($resignation_details['document_list']){
                  echo '<label class="control-label '.$doc_list_cls.' resign-read-comment resign-disabled">'.$field_value.'</label>';
                }
              }else{
              ?>
             <textarea name="document_list" id="document_list" class="form-control checklist-text-message" rows="5" ><?php echo $field_value; ?></textarea>
             <?php } ?>
            </div>
          </div>  

          <?php
          if(!$final_goodbye_status){ ?>
          <div id="final-step-note-div">
              <label class="note-cls" id="final-step-note">Note:</label>
              <ul class="note-cls">
                <li>Please enter list of document provided</li>
                <li>What final salary given with precise details</li>
                <li>Any dues from either parties</li>
                <li>Any specific details to be entered which has to be remember in future</li>
              </ul>
            </div>
          <?php
          }
          ?>  
      </div>
    </div>
  </fieldset>
</div>
<script type="text/javascript">
  //Step Wizards form
  
  $(document).ready(function() {
    var success_checklist = false;
    var add_all_pass_checked = add_all_pass_date = document_provided_checked = "";
    add_all_pass_checked = "<?php echo $add_all_pass; ?>";
    add_all_pass_date = "<?php echo $resignation_details['add_all_pass_date']; ?>";
    document_provided_checked = "<?php echo $document_provided_checked; ?>";
    var current_status_name = "<?php echo $resig_status_display; ?>";
    var set_leave_taken = "<?php echo $resignation_details['leave_taken']; ?>";
    var next_button = "Next";
    var key_con = [reject_key, withdrawal_key];
    var res_key = jQuery.inArray( get_resign_status, key_con );

    //load exit resignation form
    setTimeout(function(){
      //waitingDialog.show('Please Wait...');
      var pass_para = {'resign_id': resign_id, 'uacc_id': uacc_id};
      $(".exit-interview-form-container").load(load_exit_interview_form, pass_para, function(data, status, jqXGR) {
        $(".user-edit-div").hide();
      });
      //waitingDialog.hide();
    }, 1000);

    //Next Button 
    if(resign_approver && !final_goodbye_status && res_key == -1 ){
      next_button = "Save & Next";
    }

    //start index
    var startIndex = 0;
    if(resign_approver){
      if(final_goodbye_status && res_key == -1){
        startIndex = 4;
      }else if(add_all_pass_checked && res_key == -1){
        startIndex = 3;
      }/*else if(res_key == -1){
        startIndex = 3;
      }*/else if(add_all_pass_checked){
        startIndex = 3;
      }else if(is_activated_exit_form == 1 && is_exit_form_submit){
      	startIndex = 2;
      }else{
        startIndex = 1;
      }
    }else{
      if(final_goodbye_status && res_key == -1){
        startIndex = 4;
      }else if(add_all_pass_checked){
        startIndex = 3;
      }else if(is_activated_exit_form == 1){
      	startIndex = 2;
      }else{
        startIndex = 1;
      }
    }

    //Activate button label
    /*if(startIndex === 1 && get_resign_status === approved_key && is_activated_exit_form != 1){
    	next_button = "Active Exit Form";
    }*/

     var latest_index = 0;
     var currentIndex_valid = true;
       $(".resign-form-div").steps({
           headerTag: "h6",
           bodyTag: "fieldset",
           transitionEffect: "fade",
           startIndex: startIndex,
           //titleTemplate: '#title#',
           titleTemplate: '<span class="number">#index#</span> #title#',
           autoFocus: true,
           submitButtonClass: 'btn btn-primary',
           //enableAllSteps: is_update,
           //startIndex: 0,
           labels: {
             next: next_button,
           },
           onStepChanging: function(event, currentIndex, newIndex) {
              if (currentIndex > newIndex){
                return true;
              }
     
             if(currentIndex == 0){
              currentIndex_valid = true;
              return currentIndex_valid;
             }

             if(currentIndex == 1){
             	currentIndex_valid = false;
             	if(resign_approver){
             		if(is_activated_exit_form == 0 && get_resign_status == approved_key && !is_exit_form_submit){
             			activateExitForm();
             		}else if(is_activated_exit_form == 1 && is_exit_form_submit){
             			currentIndex_valid = true;
             		}else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
             			currentIndex_valid = false;
                        var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
             		}else if(is_activated_exit_form == 1 && !is_exit_form_submit){
             			currentIndex_valid = false;
                        var msg_string = "Once user submit interview form, then allow to go exit interview form";
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
             		}else{
             			currentIndex_valid = true;
             		}
             	}else{
             		if(is_activated_exit_form == 1 && get_resign_status != withdrawal_key){
             			currentIndex_valid = true;
             		}else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
                        currentIndex_valid = false;
                        var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
	                }else{
	         			currentIndex_valid = false;
	                    var msg_string = "Once exit interview form activated by approver then allow to go exit interview form";
	                    show_stack('error',msg_string);
	                    setTimeout(function(){$('.alert.bg-danger').remove();},7000);
	         		}
             	}
             	return currentIndex_valid;
             }

              if(currentIndex == 2){
                if(!resign_approver_js){
                	if(newIndex <= latest_index){
                     	currentIndex_valid = true;
                    }else if(!is_exit_form_submit){
                    	if(!validExisForm()){
                    		  currentIndex_valid = false;
                   			  var msg_string = "Please fill up the required form details";
                        	show_stack('error',msg_string);
                        	setTimeout(function(){$('.alert.bg-danger').remove();},7000);	
                        }else{
                          insertExistFromData();
                          currentIndex_valid = false;
                        }	
                    }else if(add_all_pass_checked){
                        currentIndex_valid = true;
	                  }else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
                        currentIndex_valid = false;
                        var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                    }else{
                        currentIndex_valid = false;
                        var msg_string = "Once checklist step is cleared by approver, allow to go next step";
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                    }
                }else if(resign_approver){
                    if(newIndex <= latest_index){
                      currentIndex_valid = true;
                    }else if(is_exit_form_submit && get_resign_status == approved_key){
                    	currentIndex_valid = true;
                    }else if(add_all_pass_checked){
                        currentIndex_valid = true;
                    }else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
                        currentIndex_valid = false;
                        var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                      }else{
                        currentIndex_valid = false;
                        var msg_string = "Not allow to go next step";
                        show_stack('error',msg_string);
                        setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                      }
                }
                return currentIndex_valid;
              }

            if(currentIndex == 3){
            	if(resign_approver){
            		if(newIndex <= latest_index){
		                currentIndex_valid = true;
		            }else if(final_goodbye_status && (get_resign_status == approved_key ||  get_resign_status == left_key )){
                      	currentIndex_valid = true;                  
                }else if(add_all_pass_checked.length == 0){
                    	if(!checklist_step_insert()){
                    		currentIndex_valid = false;
                    	}else{
                    		currentIndex_valid = true;
                    	}
                }else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
	                      currentIndex_valid = false;
	                      var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
	                      show_stack('error',msg_string);
	                      setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                }else if(add_all_pass_checked.length > 0){
                       currentIndex_valid = true; 
                }else{
	                      currentIndex_valid = false;
	                      var msg_string = "Not allow to go next step";
	                      show_stack('error',msg_string);
	                      setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                  	}
            	}else{
            		if(newIndex <= latest_index){
		                currentIndex_valid = true;
		            }else if(final_goodbye_status && (get_resign_status == approved_key ||  get_resign_status == left_key ) ){
                        currentIndex_valid = true;                  
                    }else if(get_resign_status == reject_key || get_resign_status == withdrawal_key){
                      currentIndex_valid = false;
                      var msg_string = "Not allow to go next step beacause, resignation status is "+current_status_name;
                      show_stack('error',msg_string);
                      setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                    }else{
                      currentIndex_valid = false;
                      var msg_string = "Once final goodbye step is cleared by approver, allow to go next step";
                      show_stack('error',msg_string);
                      setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                    }
            	}
              	return currentIndex_valid;
            }     
             return currentIndex_valid;
           },
           onStepChanged: function(event, currentIndex, priorIndex) {
             return true;
           },
           onFinishing: function(event, currentIndex) {
            if(resign_approver && !final_goodbye_status){
              //currentIndex_valid = final_good_bye_insert();
              if(stepExperienceLetter()){
                $('#experience_letter_template_modal').modal({backdrop: 'static', keyboard: false});
              }else{
                currentIndex_valid = false;
              }

              $(document).on('click', '#experience_letter_template_modal #exp_letter_submit', function(){
                  if(validExperienceLetter()){
                      $('#experience_letter_template_modal').modal('toggle');
                      $(".sweet-alert").hide();
                      $(".sweet-alert").remove();
                      $(".sweet-overlay").css("display", "");
                      $("#body").removeClass("stop-scrolling");
                       var msg_string = "Experience and relieving letter templates selected successfully";
                        show_stack('success',msg_string);
                        setTimeout(function(){$('.alert.bg-success').remove();},3000);
                        if(final_good_bye_insert()){
                            setTimeout(function () {
                            location.reload(true);
                            }, 2500);
                        }else{
                          currentIndex_valid = false;  
                        }
                  }else{
                    currentIndex_valid = false;
                  }
              });
              return currentIndex_valid;
            }else{
              setTimeout(function () {
                location.reload(true);
              }, 1000);
              return true;
            }
           },
           onFinished: function(event, currentIndex) {
  
           }
       });
  
 
  //on page load get current active li
    $("#resign-form-step-div-t-0").removeClass("cust-true-icon-a");
    $("#resign-form-step-div-t-1").removeClass("cust-true-icon-a");
    $("#resign-form-step-div-t-2").removeClass("cust-true-icon-a");
    $("#resign-form-step-div-t-3").removeClass("cust-true-icon-a");
    var get_anchor_id = $(".resign-form-div .steps .current a").attr('id');

    if( get_anchor_id == "resign-form-step-div-t-0"){
      $("#resign-form-step-div-t-3").addClass("cust-true-icon-a");
      $(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
      $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else if(get_anchor_id == "resign-form-step-div-t-1"){
      $("#resign-form-step-div-t-1").addClass("cust-true-icon-a");

      //change button label
	  	if(is_activated_exit_form == 0 && get_resign_status == approved_key && !is_exit_form_submit && resign_approver){
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Active Exit Form");
        	$(".resign-form-div .actions ul li:nth-child(2) a").addClass("active-exit-form");
        }else{
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
          	$(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
        }

    }else if(get_anchor_id == "resign-form-step-div-t-2"){
      $("#resign-form-step-div-t-2").addClass("cust-true-icon-a");
        if(resign_approver){
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        }else{
        	if(!is_exit_form_submit){
        		$(".resign-form-div .actions ul li:nth-child(2) a").text("Save & Next");
        	}else{
        		$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        	}
        } 
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");

    }else if(get_anchor_id == "resign-form-step-div-t-3" && add_all_pass_checked){
    	$("#resign-form-step-div-t-3").addClass("cust-true-icon-a");
      	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
      	$(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else if(get_anchor_id == "resign-form-step-div-t-4" && final_goodbye_status){
      $("#resign-form-step-div-t-4").addClass("cust-true-icon-a");
      $(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
      $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }

//On li click change icon
$('body').on('click', '.resign-form-div .steps li a', function() {
      $("#resign-form-step-div-t-0").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-1").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-2").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-3").removeClass("cust-true-icon-a");
      var get_anchor_id = $(this).attr('id');

    if( get_anchor_id == "resign-form-step-div-t-0"){
          $("#resign-form-step-div-t-0").addClass("cust-true-icon-a");
          $(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
          $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");

    }else if(get_anchor_id == "resign-form-step-div-t-1"){
        $("#resign-form-step-div-t-1").addClass("cust-true-icon-a");

        if(is_activated_exit_form == 0 && get_resign_status == approved_key && !is_exit_form_submit && resign_approver){
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Active Exit Form");
        	$(".resign-form-div .actions ul li:nth-child(2) a").addClass("active-exit-form");
        }else{
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
          	$(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
        }
 
    }else if(get_anchor_id == "resign-form-step-div-t-2"){
    	$("#resign-form-step-div-t-2").addClass("cust-true-icon-a");
        if(resign_approver){
        	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        }else{
        	if(!is_exit_form_submit){
        		$(".resign-form-div .actions ul li:nth-child(2) a").text("Save & Next");
        	}else{
        		$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        	}
        } 
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else if(get_anchor_id == "resign-form-step-div-t-3" && add_all_pass_checked){
        $("#resign-form-step-div-t-3").addClass("cust-true-icon-a");
        $(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else if(get_anchor_id == "resign-form-step-div-t-3" && success_checklist){
      	$("#resign-form-step-div-t-3").addClass("cust-true-icon-a");
      	$(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else if(get_anchor_id == "resign-form-step-div-t-4" && final_goodbye_status){
        $("#resign-form-step-div-t-4").addClass("cust-true-icon-a");
        $(".resign-form-div .actions ul li:nth-child(2) a").text("Next");
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }else{
    	$(".resign-form-div .actions ul li:nth-child(2) a").text("Save & Next");
        $(".resign-form-div .actions ul li:nth-child(2) a").removeClass("active-exit-form");
    }
});
  
  //Withdrawal form open
  $('body').on('click', '#withdraw_resig_btn', function(){
     $(this).remove();
     //clear_resign_div();
      $.when( clear_resign_div() ).done(function() {
         $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>Withdraw Resignation</h3>");
         $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
         waitingDialog.show('Please Wait...');
         var resign_get_para = "withdraw_resig_btn_click";
         var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
         $(".withdraw-form-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
      });
  });  
  
  //Click on Back to List Button
  //$('body').on('click', '#approve_resig_btn', function(){
  if(!resign_approver){//if user is not approver then back button click
    $('#approve_resig_btn').off().on('click', function() {
      $(this).remove();
      //clear_resign_div();
      $.when( clear_resign_div() ).done(function() {
        waitingDialog.show('Please Wait...');
        if(!is_resign_applied_status && !final_goodbye_status){
          $(".res-btn-contain").prepend(apply_resign_button);
          $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
        }
        var resign_get_para = "user_resignation_list";
        var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
        $(".user-resignation-list").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
      });
    });
  }

	async function activateExitForm(){
	  	swal({
	        title: "Are you sure you want to Activate Exit form ?",
	        type: "success",
	        html: true,
	        showCancelButton: true,
	        confirmButtonColor: "#28a745",
	        confirmButtonText: "Yes",
	        cancelButtonText: "Cancel",
	        closeOnConfirm: false,
	    },
	    function(param){
	    	if(param == false){
	          return false;
	        }
	        var url = "<?php echo $activate_exit_form; ?>";
	        $.ajax({
	         	url: url,
	         	type: "POST",
	         	async:false,
	         	data: {resign_id: resign_id},
	           	beforeSend: function () {
		              waitingDialog.show('Please Wait...');
		              $('.confirm').attr('disabled', 'disabled');
		              $('.cancel').attr('disabled', 'disabled');
	           	},
	           	success: function (returnData) {
		             if (returnData.is_success) {
		                swal({
		                  title: returnData.msg_string,
		                  confirmButtonColor: "#66BB6A",
		                  type: "success"
		                }, function() { 
		                    exitStepSuccess = true;
		                    location.reload(true);
		                });
		            }else{
		                show_stack('error',returnData.msg_string);
		                $( ".cancel" ).trigger( "click" );
		            }
	           },
	           	error: function (xhr, ajaxOptions, thrownError) {
	                show_stack('error','Server encounter an error');
	                $( ".cancel" ).trigger( "click" );
	                exitStepSuccess = false;
	           	},
	           	complete: function () {
		            waitingDialog.hide();
		            $(".confirm").removeAttr("disabled");
		            $(".cancel").removeAttr("disabled");
	          	}
	        });
		});	
	}


//first step validation and call ajax for submit data
function validAppliedStep(){
 var response = true;
 $('.res-step-err').remove();
 var step_resign_reason = $('#resign_reason').val();
 CKEDITOR.instances.step_resign_comment.updateElement();
 var step_resign_comment = $('#step_resign_comment').val();
     if(!step_resign_reason){
         $('#resign_reason').after('<div class="validation-error-label res-step-err" id="res-step-reson-err">Please select leaving reason</div>');
         response = false;
     }
     if(!step_resign_comment){
       $('#cke_step_resign_comment').after('<div class="validation-error-label res-step-err" id="res-step-resign-comment">Please enter comment</div>');
         response = false;
     }   
 return response;    
}
     
//status step validation and call ajax for submit data
function validStatusStep(){
 var response = true;
 $('.res-step-err').remove();
 var status_resign_reason = $('#status_resign_reason').val();
 CKEDITOR.instances.status_resign_comment.updateElement();
 var status_resign_comment = $('#status_resign_comment').val();
     if(!status_resign_reason){
         $('#status_resign_reason').after('<div class="validation-error-label res-step-err" id="res-status-reson-err">Please select leaving reason</div>');
         response = false;
     }
     if(!status_resign_comment){
       $('#cke_status_resign_comment').after('<div class="validation-error-label res-step-err" id="res-status-resign-comment">Please enter comment</div>');
         response = false;
     }   
 return response;    
}

function validExisForm(){
  var highly_dissatisfactory = 4;		
  var exitFormValid = true;
  if(!$("textarea[name='organization_treat']").val()){
    $("#organization_treat_error").remove();
    $("#organization_treat").after('<div class="error" id="organization_treat_error">Please enter value</div>');
    exitFormValid = false;
  }
  if(!$("textarea[name='rejoin_organization']").val()){
    $("#rejoin_organization_error").remove();
    $("#rejoin_organization").after('<div class="error" id="rejoin_organization_error">Please enter value</div>');
    exitFormValid = false;
  }
  if(!$("textarea[name='regarding_appreciation']").val()){
    $("#regarding_appreciation_error").remove();
    $("#regarding_appreciation").after('<div class="error" id="regarding_appreciation_error">Please enter value</div>');
    exitFormValid = false;
  }


  if(!$('input:radio[name=rate_challenges_satisfaction_job]:checked').val()){
    $("#rate_challenges_satisfaction_job_error").remove();
    $("#rate_challenges_satisfaction_job_err").after('<div class="error" id="rate_challenges_satisfaction_job_error">Please select value</div>');
    exitFormValid = false;
  }

  if($('input:radio[name=rate_challenges_satisfaction_job]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_challenges_satisfaction_job_reason']").val()){
  		$("#rate_challenges_satisfaction_job_reason_error").remove();
    	$("#rate_challenges_satisfaction_job_reason_err").after('<div class="error" id="rate_challenges_satisfaction_job_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_authority_commensurate]:checked').val()){
    $("#rate_authority_commensurate_error").remove();
    $("#rate_authority_commensurate_err").after('<div class="error" id="rate_authority_commensurate_error">Please select value</div>');
    exitFormValid = false;
  }

  if($('input:radio[name=rate_authority_commensurate]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_authority_commensurate_reason']").val()){
  		$("#rate_authority_commensurate_reason_error").remove();
    	$("#rate_authority_commensurate_reason_err").after('<div class="error" id="rate_authority_commensurate_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_recognition_respect]:checked').val()){
    $("#rate_recognition_respect_error").remove();
    $("#rate_recognition_respect_err").after('<div class="error" id="rate_recognition_respect_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_recognition_respect]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_recognition_respect_reason']").val()){
  		$("#rate_recognition_respect_reason_error").remove();
    	$("#rate_recognition_respect_reason_err").after('<div class="error" id="rate_recognition_respect_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_opportunity_growth]:checked').val()){
    $("#rate_opportunity_growth_error").remove();
    $("#rate_opportunity_growth_err").after('<div class="error" id="rate_opportunity_growth_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_opportunity_growth]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_opportunity_growth_reason']").val()){
  		$("#rate_opportunity_growth_reason_error").remove();
    	$("#rate_opportunity_growth_reason_err").after('<div class="error" id="rate_opportunity_growth_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_compensation_to_job]:checked').val()){
    $("#rate_compensation_to_job_error").remove();
    $("#rate_compensation_to_job_err").after('<div class="error" id="rate_compensation_to_job_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_compensation_to_job]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_compensation_to_job_reason']").val()){
  		$("#rate_compensation_to_job_reason_error").remove();
    	$("#rate_compensation_to_job_reason_err").after('<div class="error" id="rate_compensation_to_job_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_quality_superior]:checked').val()){
    $("#rate_quality_superior_error").remove();
    $("#rate_quality_superior_err").after('<div class="error" id="rate_quality_superior_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_quality_superior]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_quality_superior_reason']").val()){
  		$("#rate_quality_superior_reason_error").remove();
    	$("#rate_quality_superior_reason_err").after('<div class="error" id="rate_quality_superior_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_employee_welfare]:checked').val()){
    $("#rate_employee_welfare_error").remove();
    $("#rate_employee_welfare_err").after('<div class="error" id="rate_employee_welfare_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_employee_welfare]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_employee_welfare_reason']").val()){
  		$("#rate_employee_welfare_reason_error").remove();
    	$("#rate_employee_welfare_reason_err").after('<div class="error" id="rate_employee_welfare_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_training_policy]:checked').val()){
    $("#rate_training_policy_error").remove();
    $("#rate_training_policy_err").after('<div class="error" id="rate_training_policy_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_training_policy]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_training_policy_reason']").val()){
  		$("#rate_training_policy_reason_error").remove();
    	$("#rate_training_policy_reason_err").after('<div class="error" id="rate_training_policy_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=rate_emp_decision_making]:checked').val()){
    $("#rate_emp_decision_making_error").remove();
    $("#rate_emp_decision_making_err").after('<div class="error" id="rate_emp_decision_making_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=rate_emp_decision_making]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='rate_emp_decision_making_reason']").val()){
  		$("#rate_emp_decision_making_reason_error").remove();
    	$("#rate_emp_decision_making_reason_err").after('<div class="error" id="rate_emp_decision_making_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=organization_culture]:checked').val()){
    $("#organization_culture_error").remove();
    $("#organization_culture_err").after('<div class="error" id="organization_culture_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=organization_culture]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='organization_culture_reason']").val()){
  		$("#organization_culture_reason_error").remove();
    	$("#organization_culture_reason_err").after('<div class="error" id="organization_culture_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=openness_trust]:checked').val()){
    $("#openness_trust_error").remove();
    $("#openness_trust_err").after('<div class="error" id="openness_trust_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=openness_trust]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='openness_trust_reason']").val()){
  		$("#openness_trust_reason_error").remove();
    	$("#openness_trust_reason_err").after('<div class="error" id="openness_trust_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=working_conditions]:checked').val()){
    $("#working_conditions_error").remove();
    $("#working_conditions_err").after('<div class="error" id="working_conditions_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=working_conditions]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='working_conditions_reason']").val()){
  		$("#working_conditions_reason_error").remove();
    	$("#working_conditions_reason_err").after('<div class="error" id="working_conditions_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }


  if(!$('input:radio[name=communication_process]:checked').val()){
    $("#communication_process_error").remove();
    $("#communication_process_err").after('<div class="error" id="communication_process_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=communication_process]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='communication_process_reason']").val()){
  		$("#communication_process_reason_error").remove();
    	$("#communication_process_reason_err").after('<div class="error" id="communication_process_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=team_work]:checked').val()){
    $("#team_work_error").remove();
    $("#team_work_err").after('<div class="error" id="team_work_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=team_work]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='team_work_reason']").val()){
  		$("#team_work_reason_error").remove();
    	$("#team_work_reason_err").after('<div class="error" id="team_work_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=hr_personal_policies]:checked').val()){
    $("#hr_personal_policies_error").remove();
    $("#hr_personal_policies_err").after('<div class="error" id="hr_personal_policies_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=hr_personal_policies]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='hr_personal_policies_reason']").val()){
  		$("#hr_personal_policies_reason_error").remove();
    	$("#hr_personal_policies_reason_err").after('<div class="error" id="hr_personal_policies_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=freedom_work_creatively]:checked').val()){
    $("#freedom_work_creatively_error").remove();
    $("#freedom_work_creatively_err").after('<div class="error" id="freedom_work_creatively_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=freedom_work_creatively]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='freedom_work_creatively_reason']").val()){
  		$("#freedom_work_creatively_reason_error").remove();
    	$("#freedom_work_creatively_reason_err").after('<div class="error" id="freedom_work_creatively_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=emp_encourage_respo]:checked').val()){
    $("#emp_encourage_respo_error").remove();
    $("#emp_encourage_respo_err").after('<div class="error" id="emp_encourage_respo_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=emp_encourage_respo]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='emp_encourage_respo_reason']").val()){
  		$("#emp_encourage_respo_reason_error").remove();
    	$("#emp_encourage_respo_reason_err").after('<div class="error" id="emp_encourage_respo_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  if(!$('input:radio[name=support_from_peers]:checked').val()){
    $("#support_from_peers_error").remove();
    $("#support_from_peers_err").after('<div class="error" id="support_from_peers_error">Please select value</div>');
    exitFormValid = false;
  }
  if($('input:radio[name=support_from_peers]:checked').val() == highly_dissatisfactory){
  	if(!$("textarea[name='support_from_peers_reason']").val()){
  		$("#support_from_peers_reason_error").remove();
    	$("#support_from_peers_reason_err").after('<div class="error" id="support_from_peers_reason_error">Please enter reason</div>');
  		exitFormValid = false;
  	}  
  }

  return exitFormValid;
}

function insertExistFromData(){
  var exitStepSuccess = false;
	swal({
	    title: "Are you sure you want to submit form ?",
	    type: "success",
	    html: true,
	    showCancelButton: true,
	    confirmButtonColor: "#28a745",
	    confirmButtonText: "Ok",
	    cancelButtonText: "Cancel",
	    closeOnConfirm: false,
	},

	function(param){
	    if(param == false){
	      exitStepSuccess = false;
	      return false;
	    }
  
	    var is_exit_form = true;
	    var resign_id = "<?php echo $resign_id; ?>";
	    var url = "<?php echo $insert_resign_form; ?>";
    
	    $.ajax({
	     url: url,
	     type: "POST",
	     //async:false,
	     data: {is_exit_form: is_exit_form,
	            user_id: uacc_id,
	            resign_id: resign_id,
	            organization_treat: $("textarea[name='organization_treat']").val(),
	            rejoin_organization: $("textarea[name='rejoin_organization']").val(),
	            regarding_appreciation: $("textarea[name='regarding_appreciation']").val(),
	            rate_challenges_satisfaction_job: $('input:radio[name=rate_challenges_satisfaction_job]:checked').val(),
	            rate_challenges_satisfaction_job_reason: $("textarea[name='rate_challenges_satisfaction_job_reason']").val(),
	            rate_authority_commensurate: $('input:radio[name=rate_authority_commensurate]:checked').val(),
	            rate_authority_commensurate_reason: $("textarea[name='rate_authority_commensurate_reason']").val(),
	            rate_recognition_respect: $('input:radio[name=rate_recognition_respect]:checked').val(),
	            rate_recognition_respect_reason: $("textarea[name='rate_recognition_respect_reason']").val(),
	            rate_opportunity_growth: $('input:radio[name=rate_opportunity_growth]:checked').val(),
	            rate_opportunity_growth_reason: $("textarea[name='rate_opportunity_growth_reason']").val(),
	            rate_compensation_to_job: $('input:radio[name=rate_compensation_to_job]:checked').val(),
	            rate_compensation_to_job_reason: $("textarea[name='rate_compensation_to_job_reason']").val(),
	            rate_quality_superior: $('input:radio[name=rate_quality_superior]:checked').val(),
	            rate_quality_superior_reason: $("textarea[name='rate_quality_superior_reason']").val(),
	            rate_employee_welfare: $('input:radio[name=rate_employee_welfare]:checked').val(),
	            rate_employee_welfare_reason: $("textarea[name='rate_employee_welfare_reason']").val(),
	            rate_training_policy: $('input:radio[name=rate_training_policy]:checked').val(),
	            rate_training_policy_reason: $("textarea[name='rate_training_policy_reason']").val(),
	            rate_emp_decision_making: $('input:radio[name=rate_emp_decision_making]:checked').val(),
	            rate_emp_decision_making_reason: $("textarea[name='rate_emp_decision_making_reason']").val(),
	            organization_culture: $('input:radio[name=organization_culture]:checked').val(),
	            organization_culture_reason: $("textarea[name='organization_culture_reason']").val(),
	            openness_trust: $('input:radio[name=openness_trust]:checked').val(),
	            openness_trust_reason: $("textarea[name='openness_trust_reason']").val(),
	            working_conditions: $('input:radio[name=working_conditions]:checked').val(),
	            working_conditions_reason: $("textarea[name='working_conditions_reason']").val(),
	            communication_process: $('input:radio[name=communication_process]:checked').val(),
	            communication_process_reason: $("textarea[name='communication_process_reason']").val(),
	            team_work: $('input:radio[name=team_work]:checked').val(),
	            team_work_reason: $("textarea[name='team_work_reason']").val(),
	            hr_personal_policies: $('input:radio[name=hr_personal_policies]:checked').val(),
	            hr_personal_policies_reason: $("textarea[name='hr_personal_policies_reason']").val(),
	            freedom_work_creatively: $('input:radio[name=freedom_work_creatively]:checked').val(),
	            freedom_work_creatively_reason: $("textarea[name='freedom_work_creatively_reason']").val(),
	            emp_encourage_respo: $('input:radio[name=emp_encourage_respo]:checked').val(),
	            emp_encourage_respo_reason: $("textarea[name='emp_encourage_respo_reason']").val(),
	            support_from_peers: $('input:radio[name=support_from_peers]:checked').val(),
	            support_from_peers_reason: $("textarea[name='support_from_peers_reason']").val(),
	           },
	       beforeSend: function () {
	          //waitingDialog.show('Please Wait...');
	          $('.confirm').attr('disabled', 'disabled');
            $('.cancel').attr('disabled', 'disabled');
	       },
	       success: function (returnData) {
	          if (returnData.is_success) {
	            swal({
	              title: returnData.msg_string,
	              confirmButtonColor: "#66BB6A",
	              type: "success"
	            }, function() { 
	                exitStepSuccess = true;
	                location.reload(true);
	            });
	          }else{
	            show_stack('error',returnData.msg_string);
	            $( ".cancel" ).trigger( "click" );
	            exitStepSuccess = false;
	          }
	       },
	       error: function (xhr, ajaxOptions, thrownError) {
	            show_stack('error','Server encounter an error');
	            $( ".cancel" ).trigger( "click" );
	            exitStepSuccess = false;
	       },
	       complete: function () {
	         waitingDialog.hide();
	         $(".confirm").removeAttr("disabled");
	         $(".cancel").removeAttr("disabled");
	      }
	    });
	});    
  return exitStepSuccess;
}
  
//Checklist step validation
function validChecklistStep(){
  var response = true;
  if ($('input[name="add_all_pass"]:checked').val() == 1) {
    var add_all_pass_date = $("#add_all_pass_date").val();
    var add_all_pass_message = $("#add_all_pass_message").val();
    if(!add_all_pass_date){
      $("#date_add_all_pass_error").remove();
      $('#add_all_pass_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="date_add_all_pass_error">Please enter date</div>');
      response = false;
    }
  }else if($('input[name="add_all_pass"]:checked').val() == 0) {
  }else{
    $("#check_add_all_pass_error").remove();
    $('#all_pass_radio').after('<div class="validation-error-label check-step-err" id="check_add_all_pass_error">Please select radio button</div>');
    response = false; 
  }

  if ($('input[name="remove_server_access"]:checked').val() == 1) {  
    var remove_server_access_date = $("#remove_server_access_date").val();
    var remove_server_access_message = $("#remove_server_access_message").val();
    if(!remove_server_access_date){
      $("#remove_server_access_date_error").remove();
      $('#remove_server_access_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="remove_server_access_date_error">Please enter date</div>');
      response = false;
    }
  }else if($('input[name="remove_server_access"]:checked').val() == 0) {
  }else{
    $("#remove_server_access_error").remove();
    $('#remove_server_radio').after('<div class="validation-error-label check-step-err" id="remove_server_access_error">Please select radio button</div>');
    response = false; 
  }

  if ($('input[name="committed_in_git"]:checked').val() == 1) {  
    var committed_in_git_date = $("#committed_in_git_date").val();
    var committed_in_git_message = $("#committed_in_git_message").val();
    if(!committed_in_git_date){
      $("#committed_in_git_date_error").remove();
      $('#committed_in_git_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="committed_in_git_date_error">Please enter date</div>');
      response = false;
    }
  }else if($('input[name="committed_in_git"]:checked').val() == 0) {
  }else{
    $("#committed_in_git_error").remove();
    $('#committed_in_git_radio').after('<div class="validation-error-label check-step-err" id="committed_in_git_error">Please select radio button</div>');
    response = false; 
  }

  if ($('input[name="punch_card_return"]:checked').val() == 1) {  
    var punch_card_return_date = $("#punch_card_return_date").val();
    var punch_card_return_message = $("#punch_card_return_message").val();
    if(!punch_card_return_date){
      $("#punch_card_return_date_error").remove();
      $('#punch_card_return_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="punch_card_return_date_error">Please enter date</div>');
      response = false;
    }
  }else if($('input[name="punch_card_return"]:checked').val() == 0) {
  }else{
    $("#punch_card_return_error").remove();
    $('#punch_card_return_radio').after('<div class="validation-error-label check-step-err" id="punch_card_return_error">Please select radio button</div>');
    response = false; 
  }

  if ($('input[name="all_hardware_return"]:checked').val() == 1) {  
    var all_hardware_return_date = $("#all_hardware_return_date").val();
    var all_hardware_return_message = $("#all_hardware_return_message").val();
    if(!all_hardware_return_date){
      $("#all_hardware_return_date_error").remove();
      $('#all_hardware_return_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="all_hardware_return_date_error">Please enter date</div>');
      response = false;
    }
  }else if($('input[name="all_hardware_return"]:checked').val() == 0) {
  }else{
    $("#all_hardware_return_error").remove();
    $('#all_hardware_return_radio').after('<div class="validation-error-label check-step-err" id="all_hardware_return_error">Please select radio button</div>');
    response = false; 
  }

  let assetsDetail = <?php echo json_encode($assignedAssets); ?>;
  if(assetsDetail){
    const getRemoveIndex = $.map(assetsDetail, function(element, index) {
      let assId = element.ass_id;      
      let findId = "assets_code"+assId;
      let fieldData = $('input[name='+findId+']:checked').val();
      // console.log('fieldData', fieldData);

      if (fieldData == 1) {  
      }else if(fieldData == 0) {
      }else{
        $("#all_ass_error"+assId).remove();
        $('#all_assets_div'+assId).after('<div class="validation-error-label check-step-err" id="all_ass_error'+assId+'">Please select radio button</div>');
        response = false; 
      }
    });
  }

  return response;
}

  $(document).ready(function() {
    // Use event delegation for dynamically generated elements
    $("#dynamicDivContainer").on('change', 'input[name^="assets_code"]', function() {
        var assId = $(this).attr('name').match(/\d+/)[0];
        var selectedValue = $(this).val();
        $("#all_ass_error" + assId).remove();
    });
  });


//Experience letter form validation
function validExperienceLetter(){
  var response = true;
  var experience_letter_temp = $("#experience_letter_temp").val();
  var experience_to_date_letter = $('#experience_to_date_letter').val();
  var relieving_letter_temp = $("#relieving_letter_temp").val();
  var relieving_to_date_letter = $('#relieving_to_date_letter').val();

  if(!experience_letter_temp){
    $("#experience_letter_temp_error").remove();
    $('.experience-letter-div .select2.select2-container--default').after('<div class="validation-error-label check-step-err resig-hid-err" id="experience_letter_temp_error">Please select experience letter template</div>');
     response = false;
  }

  if(!experience_to_date_letter){
      $("#experience_letter_template_modal #experience_to_date_letter_error").remove();
      $('#experience_letter_template_modal #experience_to_date_letter').after('<div class="letter-error" id="experience_to_date_letter_error">Please select date</div>');
      response = true;
  }

  if(!relieving_letter_temp){
    $("#relieving_letter_temp_error").remove();
    $('.relieving-letter-div .select2.select2-container--default').after('<div class="validation-error-label check-step-err resig-hid-err" id="relieving_letter_temp_error">Please select relieving letter template</div>');
     response = false;
  }

  if(!relieving_to_date_letter){
      $("#experience_letter_template_modal #relieving_to_date_letter_error").remove();
      $('#experience_letter_template_modal #relieving_to_date_letter').after('<div class="letter-error" id="relieving_to_date_letter_error">Please select date</div>');
      response = false;
  }

  return response;
}
  
//Form validation of Final Good Bye step
function validFinalGoodByeStep(){
  var response = true;
  var uacc_ext_last_date = $("#uacc_ext_last_date").val();
  if(!uacc_ext_last_date){
    $("#uacc_ext_last_date_error").remove();
    $('#uacc_ext_last_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="uacc_ext_last_date_error">Please enter date of leaving</div>');
     response = false;
  }

  var notice_period_val = $('input[name="notice_period_served"]:checked').val();
  if(notice_period_val == "" || typeof notice_period_val === "undefined" ) {
    $("#notice_period_radio_error").remove();
    $('#next_notice_rad').after('<div class="validation-error-label check-step-err" id="notice_period_radio_error">Please select notice period serve</div>');
    response = false;
  }else{
    $("#notice_period_radio_error").remove();
  }

  var document_provided_val = $('input[name="document_provided"]:checked').val();
  if(document_provided_val == "" || typeof document_provided_val === "undefined" ) {
    $("#document_provided_radio_error").remove();
    $('#next_doc_rad').after('<div class="validation-error-label check-step-err" id="document_provided_radio_error">Please select document provided</div>');
    response = false;
  }else{
    $("#document_provided_radio_error").remove();
  }

  CKEDITOR.instances.document_list.updateElement();
  var document_list = $('#document_list').val();
  if(!document_list){
    $("#document_list_error").remove();
    $('#cke_document_list').after(' <label id="document_list_error" class="validation-error-label">Please enter final note</label>');
    response = false;
  }
  return response;
}

function stepExperienceLetter(){
  var step_success = false;
  if(validFinalGoodByeStep()){
    step_success = true;
  }
  return step_success;
}
  

function final_good_bye_insert(){
  var step_success = false;
    var user_leave_no = leave_extended_date = "";
    var leave_taken = 0;
    var finalgoodbye_step_form = true;
    var resign_id = "<?php echo $resign_id; ?>";
    var url = "<?php echo $insert_resign_form; ?>";
    var uacc_ext_last_date = $("#uacc_ext_last_date").val();
    var document_list = CKEDITOR.instances.document_list.getData();
    var document_provided = $('input[name="document_provided"]:checked').val();
    var notice_period_served = $('input[name="notice_period_served"]:checked').val();
    var experience_letter_temp = $('#experience_letter_template_modal #experience_letter_temp').val();
    var experience_to_date_letter = $('#experience_letter_template_modal #experience_to_date_letter').val();
    var relieving_letter_temp = $('#experience_letter_template_modal #relieving_letter_temp').val();
    var relieving_to_date_letter = $('#experience_letter_template_modal #relieving_to_date_letter').val();
    
    user_leave_no = "<?php echo $user_leave_no; ?>";
    if(user_leave_no > 0){
      leave_taken = 1;
      leave_extended_date = "<?php echo $leave_extended_date; ?>";
    }

    swal({
        title: "On submission on Finish button of resignation process would <b>Block</b> the user, <br/>Are you sure you want to finish ?",
        type: "success",
        html: true,
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Ok",
        cancelButtonText: "Cancel",
        closeOnConfirm: false,
    },
    function(param){
        if(param == false){
          step_success = false;
          return false;
        }
      $.ajax({
       url: url,
       type: "POST",
       //async:false,
       data: {finalgoodbye_step_form: finalgoodbye_step_form,
              user_id: uacc_id,
              resign_id: resign_id,
              uacc_ext_last_date: uacc_ext_last_date,
              leave_taken: leave_taken,
              final_leave_no_days: user_leave_no,
              extended_notice_period_date: leave_extended_date,
              notice_period_served: notice_period_served,
              uacc_ext_last_date: uacc_ext_last_date,
              document_provided: document_provided,
              document_list: document_list,
              left_status: true,
              experience_letter_temp: experience_letter_temp,
              experience_to_date_letter: experience_to_date_letter,
              relieving_letter_temp: relieving_letter_temp,
              relieving_to_date_letter: relieving_to_date_letter,
             },
         beforeSend: function () {
            //waitingDialog.show('Please Wait...');
            $('.confirm').attr('disabled', 'disabled');
            $('.cancel').attr('disabled', 'disabled');
         },
         success: function (returnData) {
            if (returnData.is_success) {
              swal({
                title: "Resignation form sumitted successfully!",
                confirmButtonColor: "#66BB6A",
                type: "success"
              }, function() { 
                  step_success = true;
                  location.reload(true);
              });
            }else{
              show_stack('error',returnData.msg_string);
              $( ".cancel" ).trigger( "click" );
              step_success = false;
            }
         },
         error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
              $( ".cancel" ).trigger( "click" );
              step_success = false;
         },
         complete: function () {
          waitingDialog.hide();
          $(".confirm").removeAttr("disabled");
          $(".cancel").removeAttr("disabled");
        }
      });    
    });
  return step_success;
}
  
//checklist step data insert
function checklist_step_insert(){
  var step_success = false;
  if(validChecklistStep()){
    var checklist_step_form = true;
    //var add_all_pass = $("#add_all_pass").prop("checked");
    var add_all_pass = $('input[name="add_all_pass"]:checked').val();
    var add_all_pass_date = $("#add_all_pass_date").val();
    var add_all_pass_message = CKEDITOR.instances.add_all_pass_message.getData();
    var remove_server_access = $('input[name="remove_server_access"]:checked').val();
    var remove_server_access_date = $("#remove_server_access_date").val();
    var remove_server_access_message = CKEDITOR.instances.remove_server_access_message.getData();
    var committed_in_git = $('input[name="committed_in_git"]:checked').val();
    var committed_in_git_date = $("#committed_in_git_date").val();
    var committed_in_git_message = CKEDITOR.instances.committed_in_git_message.getData();
    var punch_card_return = $('input[name="punch_card_return"]:checked').val();
    var punch_card_return_date = $("#punch_card_return_date").val();
    var punch_card_return_message = CKEDITOR.instances.punch_card_return_message.getData();
    var all_hardware_return = $('input[name="all_hardware_return"]:checked').val();
    var all_hardware_return_date = $("#all_hardware_return_date").val();
    var all_hardware_return_message = CKEDITOR.instances.all_hardware_return_message.getData();

    let assetsArr = [];

    let assetsDetail = <?php echo json_encode($assignedAssets); ?>;
    if(assetsDetail){
      const getRemoveIndex = $.map(assetsDetail, function(element, index) {
        let assId = element.ass_id;      
        let findId = "assets_code"+assId;
        let fieldData = $('input[name='+findId+']:checked').val();
        assetsArr.push({'assetsId':assId, 'fieldVal':fieldData});
      });
    }

    var resign_id = "<?php echo $resign_id; ?>";
    var url = "<?php echo $insert_resign_form; ?>";
     $.ajax({
       url: url,
       type: "POST",
       async:false,
       data: {checklist_step_form: checklist_step_form,
              user_id: uacc_id,
              add_all_pass: add_all_pass,
              add_all_pass_date: add_all_pass_date,
              add_all_pass_message: add_all_pass_message,
              remove_server_access: remove_server_access,
              remove_server_access_date: remove_server_access_date,
              remove_server_access_message: remove_server_access_message,
              committed_in_git: committed_in_git,
              committed_in_git_date: committed_in_git_date,
              committed_in_git_message: committed_in_git_message,
              punch_card_return: punch_card_return,
              punch_card_return_date: punch_card_return_date,
              punch_card_return_message: punch_card_return_message,
              all_hardware_return: all_hardware_return,
              all_hardware_return_date: all_hardware_return_date,
              all_hardware_return_message: all_hardware_return_message,
              assets_list: assetsArr,
              resign_id: resign_id,
             },
       beforeSend: function () {
          waitingDialog.show('Please Wait...');
       },
       success: function (returnData) {
          if (returnData.is_success) {
            show_stack('success',returnData.msg_string);
            setTimeout(function(){$('.alert.bg-success').remove();},7000);
            $("#resign-form-step-div-t-2").addClass("cust-true-icon-a");
            success_checklist = true;
            step_success = true;
            latest_index++;
            latest_index++;
            latest_index++;
            $('.add_all_pass').prop("disabled", true);
            $("#all_pass_radio .choice").addClass("disabled");
            $('#add_all_pass_date').prop("disabled", true);
            $('.remove_server_access').prop("disabled", true);
            $("#remove_server_radio .choice").addClass("disabled");
            $('#remove_server_access_date').prop("disabled", true);
            $('.committed_in_git').prop("disabled", true);
            $("#committed_in_git_radio .choice").addClass("disabled");
            $('#committed_in_git_date').prop("disabled", true);
            $('.punch_card_return').prop("disabled", true);
            $("#punch_card_return_radio .choice").addClass("disabled");
            $('#punch_card_return_date').prop("disabled", true);
            $('.all_hardware_return').prop("disabled", true);
            $("#all_hardware_return_radio .choice").addClass("disabled");
            $('#all_hardware_return_date').prop("disabled", true);
            CKEDITOR.instances.add_all_pass_message.setReadOnly(true);
            CKEDITOR.instances.remove_server_access_message.setReadOnly(true);
            CKEDITOR.instances.committed_in_git_message.setReadOnly(true);
            CKEDITOR.instances.punch_card_return_message.setReadOnly(true);
            CKEDITOR.instances.all_hardware_return_message.setReadOnly(true);
          }else{
            show_stack('error',returnData.msg_string);
            step_success = false;
          }
       },
       error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error','Server encounter an error');
            step_success = false;
       },
       complete: function () {
        waitingDialog.hide();
     }
   });

  }else{
    step_success = false;
  }
  return step_success;
}
     
//update applied step data and email send
function applied_step_insert(){
 var step_success = true;
 var step_resign_reason = $('#resign_reason').val();
 var step_resign_comment = CKEDITOR.instances.step_resign_comment.getData();
 if(validAppliedStep()){
   if(step_resign_reason){
       var url = "<?php echo $insert_resign_form; ?>";
       var applied_step_form = true;
       $.ajax({
         url: url,
         type: "POST",
         async:false,
         data: {resign_reason: step_resign_reason,
                resign_comment: step_resign_comment,
                applied_step_form: applied_step_form,
                user_id: uacc_id,
               },
         beforeSend: function () {
            waitingDialog.show('Please Wait...');
             /*$('#withdraw_submit_button').attr('disabled', 'disabled');
             $('#withdraw-frm-btn-loader').show();*/
         },
         success: function (returnData) {
           if (returnData.is_success) {
               show_stack('success',returnData.msg_string);
               setTimeout(function(){$('.alert.bg-success').remove();},7000);
                $('#status_resign_reason').val(step_resign_reason);
                CKEDITOR.instances.status_resign_comment.setData(step_resign_comment);
               step_success = true;
               latest_index++;
           }else{
             show_stack('error',returnData.msg_string);
             step_success = false;
           }
         },
         error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
              step_success = false;
         },
         complete: function () {
            waitingDialog.hide();
           /*$("#withdraw_submit_button").removeAttr("disabled");
           $('#withdraw-frm-btn-loader').hide();*/
         }
       });
   }
 }else{
   step_success = false;
 }
 return step_success;
}
     
//update status step wizards
function status_step_insert(){
 var step_success = true;
 var status_resign_reason = $('#status_resign_reason').val();
 var status_resign_comment = CKEDITOR.instances.status_resign_comment.getData();
 if(validStatusStep()){
   if(status_resign_reason){
       var url = "<?php echo $insert_resign_form; ?>";
       var status_step_form = true;
       $.ajax({
         url: url,
         type: "POST",
         async:false,
         data: {resign_reason: status_resign_reason,
                resign_comment: status_resign_comment,
                status_step_form: status_step_form,
                user_id: uacc_id,
               },
         beforeSend: function () {
          waitingDialog.show('Please Wait...');
             /*$('#withdraw_submit_button').attr('disabled', 'disabled');
             $('#withdraw-frm-btn-loader').show();*/
         },
         success: function (returnData) {
           if (returnData.is_success) {
               show_stack('success',returnData.msg_string);
               setTimeout(function(){$('.alert.bg-success').remove();},7000);
               step_success = true;
               latest_index++;
           }else{
             show_stack('error',returnData.msg_string);
             step_success = false;
           }
         },
         error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
              step_success = false;
         },
         complete: function () {
          waitingDialog.hide();
           /*$("#withdraw_submit_button").removeAttr("disabled");
           $('#withdraw-frm-btn-loader').hide();*/
         }
       });
   }
 }else{
   step_success = false;
 }
 return step_success;
}
  
$('.case-checklist').uniform();
//Date time picker
$(".checklist-date").datetimepicker({
    format: 'DD-MM-YYYY',
});
  

//Added All Password in Snowflakes
$('input[name="add_all_pass"]').change(function () {
    if ($('input[name="add_all_pass"]:checked').val() == '1') {
        $("#check_add_all_pass_error").remove();
        $('#all_pass_div').slideDown();
    }else {
        $('#all_pass_div').slideUp();
        $("#add_all_pass_date").val("");
        $("#add_all_pass_message").val("");
        $("#check_add_all_pass_error").remove();
        $("#date_add_all_pass_error").remove();
    }
});

//Remove the access from server
$('input[name="remove_server_access"]').change(function () {
    if ($('input[name="remove_server_access"]:checked').val() == '1') {
        $("#remove_server_access_error").remove();
        $('#server_access_div').slideDown();
    }else {
        $('#server_access_div').slideUp();
        $("#remove_server_access_date").val("");
        $("#remove_server_access_message").val("");
        $("#remove_server_access_error").remove();
        $("#remove_server_access_date_error").remove();
    }
});

//Committed in git
$('input[name="committed_in_git"]').change(function () {
    if ($('input[name="committed_in_git"]:checked').val() == '1') {
        $("#committed_in_git_error").remove();
        $('#committed_git_div').slideDown();
    }else {
        $('#committed_git_div').slideUp();
        $("#committed_in_git_date").val("");
        $("#committed_in_git_message").val("");
        $("#committed_in_git_error").remove();
        $("#committed_in_git_date_error").remove();
    }
});

//Committed in punch_card_return
$('input[name="punch_card_return"]').change(function () {
    if ($('input[name="punch_card_return"]:checked').val() == '1') {
        $("#punch_card_return_error").remove();
        $('#punch_card_div').slideDown();
    }else {
        $('#punch_card_div').slideUp();
        $("#punch_card_return_date").val("");
        $("#punch_card_return_message").val("");
        $("#punch_card_return_error").remove();
        $("#punch_card_return_date_error").remove();
    }
});

//All hardware return
$('input[name="all_hardware_return"]').change(function () {
    if ($('input[name="all_hardware_return"]:checked').val() == '1') {
        $("#all_hardware_return_error").remove();
        $('#all_hardware_div').slideDown();
    }else {
        $('#all_hardware_div').slideUp();
        $("#all_hardware_return_date").val("");
        $("#all_hardware_return_message").val("");
        $("#all_hardware_return_error").remove();
        $("#all_hardware_return_date_error").remove();
    }
});

//notice period serve error remove
$('input[name="notice_period_served"]').change(function () {
 var notice_val = $('input[name="add_all_pass"]:checked').val();
    if (notice_val == 1 || notice_val == 0) {
        $("#notice_period_radio_error").remove();
    }
});

//document provided error remove
$('input[name="document_provided"]').change(function () {
 var document_provided_val = $('input[name="document_provided"]:checked').val();
    if (document_provided_val == 1 || document_provided_val == 0) {
        $("#document_provided_radio_error").remove();
    }
});
  
  
$(document).on('change keyup blur', '#add_all_pass_date', function () {
    var add_all_pass_date = $('#add_all_pass_date').val();
    if (add_all_pass_date) {
        $('#date_add_all_pass_error').remove();
    }
});
$(document).on('change keyup blur', '#remove_server_access_date', function () {
    var remove_server_access_date = $('#remove_server_access_date').val();
    if (remove_server_access_date) {
        $('#remove_server_access_date_error').remove();
    }
});
$(document).on('change keyup blur', '#committed_in_git_date', function () {
    var committed_in_git_date = $('#committed_in_git_date').val();
    if (committed_in_git_date) {
        $('#committed_in_git_date_error').remove();
    }
});
$(document).on('change keyup blur', '#punch_card_return_date', function () {
    var punch_card_return_date = $('#punch_card_return_date').val();
    if (punch_card_return_date) {
        $('#punch_card_return_date_error').remove();
    }
});
$(document).on('change keyup blur', '#all_hardware_return_date', function () {
    var all_hardware_return_date = $('#all_hardware_return_date').val();
    if (all_hardware_return_date) {
        $('#all_hardware_return_date_error').remove();
    }
});

$(document).on('change keyup blur', '#uacc_ext_last_date', function () {
    var uacc_ext_last_date = $('#uacc_ext_last_date').val();
    if (uacc_ext_last_date) {
        $('#uacc_ext_last_date_error').remove();
    }
});

  //Date time picker
  $("#uacc_ext_last_date").datetimepicker({
      format: 'DD-MM-YYYY',
  });

  //Before create destroy ckeditor
  if(CKEDITOR.instances.add_all_pass_message){
      CKEDITOR.instances.add_all_pass_message.destroy();
  }
  if(CKEDITOR.instances.remove_server_access_message){
      CKEDITOR.instances.remove_server_access_message.destroy();
  }
  if(CKEDITOR.instances.committed_in_git_message){
      CKEDITOR.instances.committed_in_git_message.destroy();
  }
  if(CKEDITOR.instances.punch_card_return_message){
      CKEDITOR.instances.punch_card_return_message.destroy();
  }
  if(CKEDITOR.instances.all_hardware_return_message){
      CKEDITOR.instances.all_hardware_return_message.destroy();
  }      
  if(CKEDITOR.instances.document_list){
      CKEDITOR.instances.document_list.destroy();
  }

  if(!final_goodbye_status){
    CKEDITOR.replace( 'document_list', {
      height: '280px',
      //width: '70%',
      toolbarGroups: [
          { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
          { name: 'forms', groups: [ 'forms' ] },
          { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
          { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
          { name: 'links', groups: [ 'links' ] },
          { name: 'insert', groups: [ 'insert' ] },
          { name: 'colors', groups: [ 'colors' ] },
          { name: 'tools', groups: [ 'tools' ] },
          { name: 'others', groups: [ 'others' ] },
          { name: 'about', groups: [ 'about' ] }
      ],
      // Remove the redundant buttons from toolbar groups defined above.
     removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    });

    CKEDITOR.instances.document_list.on('key', function () {
        CKEDITOR.instances.document_list.updateElement();
        var document_list = $('#document_list').val();
        if(document_list.length > 0 ){
            $('#document_list_error').remove();   
        }
    });
  }
  var areas = Array('add_all_pass_message','remove_server_access_message', 'committed_in_git_message', 'punch_card_return_message', 'all_hardware_return_message');
  if(resign_approver && add_all_pass_checked.length == 0){
     $.each(areas, function (i, area) {
       CKEDITOR.replace( area, {
            height: '280px',
             toolbarGroups: [
             { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
             { name: 'forms', groups: [ 'forms' ] },
             { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
             { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
             { name: 'links', groups: [ 'links' ] },
             { name: 'insert', groups: [ 'insert' ] },
             { name: 'colors', groups: [ 'colors' ] },
             { name: 'tools', groups: [ 'tools' ] },
             { name: 'others', groups: [ 'others' ] },
             { name: 'about', groups: [ 'about' ] }
           ],
            // Remove the redundant buttons from toolbar groups defined above.
           removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
        });
     });
  }

  $(".styled1").uniform({
    radioClass: 'choice'
  });     
  
  });

$( document ).ready(function() {
  //Leave taken on select Radio button
  var set_leave_taken = "<?php echo $resignation_details['leave_taken']; ?>";
  if(!set_leave_taken){
    if ($('input[name="leave_taken"]:checked').val() == '1') {
      $('.final-leave-hidden-div').slideDown();
    }else {
      $('.final-leave-hidden-div').slideUp();
    }
  }
});
</script>
<?php
  //This section load for Resignation Approver
  //when click on approve resignation button load list of all resignation
  }elseif(isset($resign_get_para) &&  !empty($resign_get_para)  && $resign_get_para == "approve_resig_btn_click"){
  ?>
<style type="text/css">
  .res-heading-btn{
  padding-top: 0px;
  padding-bottom: 0px;
  }
  .res-heading-btn{
  height: 0px;
  }
  .regisnation-form-contain{
  padding-top: 0px;
  }
</style>
<div class="row">
  <div class="clearfix"></div>
  <table id="resign_user_list" class="table datatable-basic" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>Candidate Name</th>
        <th>Resignation Date</th>
        <th>Reason</th>
        <th>Approve Date</th>
        <th>Approve Last Notice Date</th>
        <th>Last Working Date</th>
        <th>Status</th>
        <th>Created Date</th>
      </tr>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>
<script type="text/javascript">
  var pass_row_cls = "";
  if(is_edit){
    pass_row_cls = "res-cur-list";
  }
  $(document).ready(function () {
    load_datatable();
  });
  
  $('#resignation_status_filter').off().on('change', function() {
      //var selectedCountry = $(this).children("option:selected").val();
      $(".resign-filter-check .btn-group").removeClass( "open" );
      load_datatable();
  });
   
  function load_datatable(){
    var resignation_status_filter = $('#resignation_status_filter').val();
    var resign_user_list = $('#resign_user_list').DataTable({
         responsive:true,
         "processing": true,
         "serverSide": true,
         "destroy": true,
         'iDisplayLength': 10,
         "order": [[4, "asc"]],
         "ajax": {
             "url": "<?=$resign_filter_link?>",
             "type": "POST",
             "data": {"resignation_status_filter" : resignation_status_filter},
         },
         language: {
                search: "_INPUT_",
                searchPlaceholder: "Search",
                 "infoFiltered": "",
                 'loadingRecords': '&nbsp;',
                 'processing': waitingDialog.show('Please Wait...'),
            },
         'createdRow': function( row, data, dataIndex ) {
            $(row).addClass('resign-approve-user-list-tr '+pass_row_cls);
          },
         "columnDefs": [{"targets": [ 7 , 2 ],visible:false, className: "resign_create_date_list"}, {"targets": [0], orderable: false}],
         "drawCallback": function( settings ) {
                waitingDialog.hide();
            }
     });
  
      $('#resign_user_list').on( 'page.dt', function () {
              waitingDialog.show('Please Wait...');
          });
  
      $('#resign_user_list').on( 'length.dt', function ( e, settings, len ) {
          waitingDialog.show('Please Wait...');
      });
      
     $('.dataTables_length select').select2({
         minimumResultsForSearch: Infinity,
         width: 'auto'
     });
  }    
</script>    
<?php
  //This section load for Resignation Approver
  //when click on specific user of listing then load Approve/Reject Form for approve/reject resignation
  }elseif(isset($resign_get_para) &&  !empty($resign_get_para)  && $resign_get_para == "disp_approve_resign_form"){

$appr_open_date = $resignation_details['uacc_ext_resig_sys_notice_last_date'];
$appr_open_date = strtotime($appr_open_date);
$date_picker_open_date = date("d-m-Y", $appr_open_date);

      $resign_id = $resignation_details['id'];
      $ex_resign_status =  $resignation_details['uacc_ext_resig_status'];
      $check_status = array($approved_key, $reject_key);
     if($resign_approver && !empty($ex_resign_status) && !in_array($ex_resign_status, $check_status) ){ 
      ?>   
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Employee Name:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <?php
        $field_value = ucfirst($resignation_details['first_name']). " ".ucfirst($resignation_details['last_name']);
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
        ?>
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Date Of Resignation:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <?php
        if(!empty($resignation_details['resign_ext_resignation_date'])){
          $res_date = strtotime($resignation_details['resign_ext_resignation_date']);
          $res_date = date("d-M-Y", $res_date);
        }
        $field_value = (!empty($res_date))?$res_date:null;
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
        ?>
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">System Notice Period Last Date:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <?php
        $db_sys_notice_last_date = $resignation_details['uacc_ext_resig_sys_notice_last_date'];
         if(!empty($db_sys_notice_last_date)){
           $res_sys_notice_last_date = strtotime($db_sys_notice_last_date);
           $res_sys_notice_last_date = date("d-M-Y", $res_sys_notice_last_date);
         }
           $field_value = (!empty($res_sys_notice_last_date))?$res_sys_notice_last_date:null;
           echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
           ?>
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Resignation Reason:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
        <div>
        <div class="row display-sub-reasons">
          <?php
              if(!empty($reasonsList)){
                $checked = "checked";
                $readonly = "disabled";
                foreach ($reasonsList as $key => $reasonVal) {
                  echo '<div class="col-sm-6"><div class="section-title resign-reason-title"><h6><u>'.$reasonVal['title'].'</u></h6></div>';

                    foreach ($subReasonsList as $key => $subReasonsVal) {
                        if($reasonVal['id'] == $subReasonsVal['resign_reason_id']){
                          echo '<div class="checkbox-list-container"><p><input '.$readonly.' type="checkbox" '.$checked.' class="case-checklist-subreasons" /><span class="resign-sub-reason-title">'.$subReasonsVal['title'].'</span></p></div>';
                      }
                    }

                  echo "</div>";
                }
              }
            ?>
        </div>
      </div>
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Resignation Message:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <?php
        $field_value = null;
        if($resignation_details['uacc_ext_resign_comment']){
          $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_resign_comment']);
        }
         echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment">'.$field_value.'</label>';
         ?>  
    </div>
  </div>
  <div class="form-group form-control-custom resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Resignation Status:<span class="require-sym">*</span></label>
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
      <label class="radio-inline">
      <input type="radio" name="resign_status" id="resign-status-id" class="styled1" value="<?php echo $approved_key ?>" required ><span class="">Approve </span>
      </label>
      <label class="radio-inline" id="error-dis-status">
      <input type="radio" name="resign_status" id="resign-status-id" class="styled1" value="<?php echo $reject_key ?>" required ><span class=""> Reject </span>
      </label>
    </div>
  </div>
  <div class="form-group app_notice_last_date_div resign-cust-form-group" style="display: none;">
    <label for="uacc_ext_resig_approve_notice_last_date" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Approved Notice Period Last Date:<span class="require-sym">*</span></label>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
      <input type="text" class="form-control" placeholder="DD-MM-YYYY" name="uacc_ext_resig_approve_notice_last_date" id="uacc_ext_resig_approve_notice_last_date">   
    </div>
  </div>

  <div class="form-group app_notice_last_date_div resign-cust-form-group" style="display: none; margin-bottom: 4px;" id="user-div"> <!-- Add Assign snowflakes div -->
    <label for="uacc_ext_resig_approve_assign_pass" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left">Assign Snowflakes:<span class="require-sym">*</span></label>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
    <select class="multiselect-filtering" multiple="multiple" name="assing_snoflakes_user_id[]" id="assing_snoflakes_user_id" data-placeholder="Select Full Name">
      <option value="" disabled="disabled">Assign snowflakes to user</option>
          <?php 
          $field_value = "";
          if(!empty($getAllUsersData && count($getAllUsersData) > 0)){               
              foreach ($getAllUsersData as $key => $value) {
                  echo "<option value='" . $value['uacc_id'] . "' ".($field_value == $value['uacc_id'] ? 'selected': '').">" .ucfirst($value['first_name']).' '.ucfirst($value['last_name']). "</option>";
              }
          }
          ?>
    </select>
    </div>
  </div>

  <div class="form-group form-control-custom-last resign-cust-form-group">
    <label for="uacc_ext_approve_reject_comment" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 text-nowrap label-dis-left">Resignation Status Message:<span class="require-sym">*</span></label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <textarea name="uacc_ext_approve_reject_comment" id="app_reject_comment" class="form-control" rows="10"></textarea>
    </div>
  </div>
  <div class="modal-footer app-reject-frm-footer">
    <button type="button" class="btn btn-danger app-reject-form-cancel-btn" data-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-success" id="app_reject_submit_button" name="app_reject_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="app_reject-frm-btn-loader"></i>Save</button>
  </div>
</div>
<?php  } ?>
<script src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/bootstrap_multiselect.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
<script src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/select2.min.js'; ?>"></script>

<script type="text/javascript">
  //click on cancel button of Approve/Reject resignation Form
  //$('body').on('click', '.app-reject-form-cancel-btn', function(){
  $('.app-reject-form-cancel-btn').off().on('click', function() {
     if(resign_approver){
        //clear_resign_div();
        $.when( clear_resign_div() ).done(function() {
           $(".resign-backbtn-contain").empty();
           $(".res-heading-btn").css("border-bottom", "none");
           $(".resign-filter-check").css("display", "");
           $(".without_noticebtn-contain").css("display", "");
          var resign_get_para = "approve_resig_btn_click";
          var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
          $(".approve-list-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para});
        });
     }else{
        show_stack('error',"can't access this area");
        return false;
     }
  });
  
  //click on save button of Approve/Reject resignation Form, Ajax call
  //$('body').on('click', '#app_reject_submit_button', function(){
  $('#app_reject_submit_button').off().on('click', function() {
    if(resign_approver){
      if(app_reject_valid()){
        var resign_status = $('input[name="resign_status"]:checked').val();
        var resign_notice_approve_date = $('#uacc_ext_resig_approve_notice_last_date').val();
        var assing_snoflakes_user_id = $('#assing_snoflakes_user_id').val();
        var app_reject_comment = CKEDITOR.instances.app_reject_comment.getData();
        if(resign_status){
          var resign_id = "<?php echo $resign_id; ?>";
          var url = "<?php echo $insert_resign_form; ?>";
          var app_reject_form = true;
          $.ajax({
            url: url,
            type: "POST",
            data: {app_reject_form: app_reject_form,
                   resign_status: resign_status,
                   resign_notice_approve_date: resign_notice_approve_date,
                   assing_snoflakes_user_id: assing_snoflakes_user_id,
                   uacc_ext_approve_reject_comment: app_reject_comment,
                   resign_approver: resign_approver,
                   user_id: uacc_id,
                   resign_id: resign_id,
                  },
            success: function (returnData) {
              if (returnData.is_success) {
                show_stack('success',returnData.msg_string);
                setTimeout(function(){$('.alert.bg-success').remove();},7000);
                //clear_resign_div();
                $.when( clear_resign_div() ).done(function() {
                  $(".resign-filter-check").css("display", "");
                  $(".without_noticebtn-contain").css("display", "");
                  var resign_get_para = "approve_resig_btn_click";
                  var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                  $(".approve-list-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para});
                }); 
              }else{
                show_stack('error',returnData.msg_string);
              }
            },      
            beforeSend: function () {
              $('#app_reject_submit_button').attr('disabled', 'disabled');
              $('.app-reject-form-cancel-btn').attr('disabled', 'disabled');
              $('#app_reject-frm-btn-loader').show();
            },
            error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
            },
            complete: function () {
              $("#app_reject_submit_button").removeAttr("disabled");
              $(".app-reject-form-cancel-btn").removeAttr("disabled");
              $('#app_reject-frm-btn-loader').hide();
            }
          });
        }
      }else{
        
      } 
    }else{
      show_stack('error',"can't access this area");
      return false;
     }
  });
  
  //function to check validation of Approve or Reject form
  function app_reject_valid(){
     var app_reject_valid = true;
     var resign_status = $('input[name="resign_status"]:checked').val();
  
     CKEDITOR.instances.app_reject_comment.updateElement();
     var app_reject_comment = $('#app_reject_comment').val();
     
     if(!resign_status) {
        $("#resign-status-error").remove();
        $('#error-dis-status').after(' <label id="resign-status-error" class="validation-error-label">Please select resign status</label>');
        app_reject_valid =  false;   
     }
     if(resign_status == 1){
        var resign_notice_approve_date = $('#uacc_ext_resig_approve_notice_last_date').val();
        var assing_snowflakes_user_id = $('#assing_snoflakes_user_id').val();

        if(!resign_notice_approve_date) {
          $("#resign_notice_approve_date-error").remove();
          $('#uacc_ext_resig_approve_notice_last_date').after('<label id="resign_notice_approve_date-error" class="validation-error-label">Please enter approve notice period last date</label>');
          app_reject_valid =  false;   
        }

        if(!assing_snowflakes_user_id){
          $("#assing_snowflakes_user_id-error").remove();

          $('.btn-group').after('<label id="assing_snowflakes_user_id-error" class="validation-error-label">Please assign snowflakes to user</label>');
          app_reject_valid =  false;   
        }
     }
     if(!app_reject_comment){
       $("#app_reject_comment-error").remove();
       $('#cke_app_reject_comment').after(' <label id="app_reject_comment-error" class="validation-error-label">Please enter status message</label>');
       app_reject_valid =  false;
    }
     return app_reject_valid;
  }
  
  //remove error
  $(document).on('change', 'input[name="resign_status"]', function(){
     var resign_status = $('input[name="resign_status"]:checked').val();
     if(resign_status) {
         $('#resign-status-error').remove();
     }
  });
  
  $(document).on('change keyup blur', '#uacc_ext_resig_approve_notice_last_date', function(){
     var resign_approve_date = $('#uacc_ext_resig_approve_notice_last_date').val();
     if(resign_approve_date) {
         $('#resign_notice_approve_date-error').remove();
     }
  });

  $(document).on('change keyup blur', '#assing_snoflakes_user_id', function(){
     var assing_snowflakes_user_id = $('#assing_snoflakes_user_id').val();
     if(assing_snowflakes_user_id) {
         $('#assing_snowflakes_user_id-error').remove();
     }
  });
  
  //Display hide and show based on resign status
  $('input[name="resign_status"]').change(function () {
      if ($('input[name="resign_status"]:checked').val() == '1') {
        $('.app_notice_last_date_div').slideDown();
      }else {
        $('.app_notice_last_date_div').slideUp();
        $("#uacc_ext_resig_approve_notice_last_date").val("");
        $('.multiselect-filtering').multiselect("deselectAll", false).multiselect("refresh");
        $('.multiselect-container li span').removeClass('checked');
        $('#resign_notice_approve_date-error').remove();
      }
  });
  
  //Date time picker
  $("#uacc_ext_resig_approve_notice_last_date").datetimepicker({
      format: 'DD-MM-YYYY',
  }).on("dp.show", function(){
    var system_notice_period_last_date = "<?php echo $date_picker_open_date; ?>";
    if(system_notice_period_last_date){
      $(this).data('DateTimePicker').date(system_notice_period_last_date);
    }
});
  
  //Before create destroy ckeditor
  if(CKEDITOR.instances.app_reject_comment){
      CKEDITOR.instances.app_reject_comment.destroy();
  }
  
  CKEDITOR.replace( 'app_reject_comment', {
       height: '280px',
       toolbarGroups: [
           { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
           { name: 'forms', groups: [ 'forms' ] },
           { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
           { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
           { name: 'links', groups: [ 'links' ] },
           { name: 'insert', groups: [ 'insert' ] },
           { name: 'colors', groups: [ 'colors' ] },
           { name: 'tools', groups: [ 'tools' ] },
           { name: 'others', groups: [ 'others' ] },
           { name: 'about', groups: [ 'about' ] }
       ],
       // Remove the redundant buttons from toolbar groups defined above.
      removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
   });
  
  CKEDITOR.instances.app_reject_comment.on('key', function () {
     CKEDITOR.instances.app_reject_comment.updateElement();
     var app_reject_comment = $('#app_reject_comment').val();
     if(app_reject_comment.length > 0 ){
         $('#app_reject_comment-error').remove();   
     }
  });
  $(".styled1").uniform({
    radioClass: 'choice'
  });
</script>
<?php
  //This section for User
  //Display list of all resignation of specific user if user have apply more then one resignation
  }elseif(isset($resign_get_para) && !empty($resign_get_para)  && $resign_get_para == "user_resignation_list"){
  ?>
<?php if($final_goodbye_status || $is_resign_applied_status){ ?>
<style type="text/css">
  .res-heading-btn{
  height: 0px !important;
  padding: 0px !important;
  }
  .regisnation-form-contain{
  padding-top: 0px !important;
  }  
</style>
<?php } ?>
<div class="row">
  <div class="clearfix"></div>
  <table id="resign_single_user_list" class="table datatable-basic" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>Resignation Date</th>
        <th>Reason</th>
        <th>Status</th>
        <th>created Date</th>
      </tr>
    </thead>
    <tbody>
      <?php
        if (isset($single_user_resignation_list) && !empty($single_user_resignation_list) && count($single_user_resignation_list) > 0) {
          $status_array = array($approved_key, $reject_key);
        
          foreach ($single_user_resignation_list as $key => $value) {
            $resign_id = $app_uacc_id = $first_name = $last_name = $full_name = $app_resign_date = $app_resign_reason = $disp_resign_reason = $disp_resign_date = $data_is_resign = $resign_status = $uacc_ext_resig_approved_date = $uacc_ext_resig_sys_notice_last_date = $uacc_ext_resig_approve_notice_last_date = $resignation_tble_status = $status_class = $copy_resign_date =  NULL;
            $redirect_resign_status = $created_date = false;
        
            $resign_id = $value['id'];
            $app_uacc_id = $value['uacc_id'];
            $app_resign_date = $value['resign_ext_resignation_date'];
            $app_resign_reason = $value['uacc_ext_resign_reason'];
            $resign_status = $value['uacc_ext_resig_status'];
            $created_date = $value['created_date'];
        
            if($app_resign_date){
              $data_is_resign = true;
              $app_resign_date = strtotime($app_resign_date);
              $disp_resign_date = date("d-M-Y", $app_resign_date);
            }
        
            if($app_resign_reason){
              $resi_reason_list = $this->config->item("resign_leaving_reason");   
               foreach ($resi_reason_list as $desg_key => $desg_value) {
                  if (isset($app_resign_reason) && intval($app_resign_reason) == intval($desg_value['key'])) {
                     $disp_resign_reason = $desg_value['value'];
                  }
               }
            }
        
            if($resign_status){  
              foreach ($resign_status_list as $desg_key => $desg_value) {
                 if (isset($resign_status) && intval($resign_status) == intval($desg_value['key'])) {
                    $resignation_tble_status = $desg_value['value'];
                 }
              }
            }else{
              $resignation_tble_status = NULL;
            }
        
            echo '<tr class="single-user-list-tr res-cur-list" resign-id="'.$resign_id.'" data-id="' . $app_uacc_id . '" get-status="'.$resign_status.'">';
            echo "<td>".$disp_resign_date."</td>";
            echo "<td>".$disp_resign_reason."</td>";
            echo "<td>".$resignation_tble_status."</td>";
            echo "<td>".$created_date."</td>";
            echo '</tr>';
          }
        }
        ?>
    </tbody>
  </table>
</div>
<script type="text/javascript">
  $(document).ready(function () {
      var resign_single_user_list = $('#resign_single_user_list').DataTable({
          responsive:true,
          language: {
               search: "_INPUT_",
               searchPlaceholder: "Search",
                "infoFiltered": "",
                'loadingRecords': '&nbsp;',
           },
          "order": [[3, "desc"]],
          "columnDefs": [{"targets": [ 3 ],visible:false}],
      });
      $('.dataTables_length select').select2({
          minimumResultsForSearch: Infinity,
          width: 'auto'
      });
  });
  
  //$('body').on('click', '.single-user-list-tr', function() {
  $('.single-user-list-tr').off().on('click', function() {
        $this = $(this);
        var resign_id = $this.attr("resign-id");
        var uacc_id = $this.attr("data-id");
        var get_status = $this.attr("get-status");
   
        if(resign_id && uacc_id){
           //clear_resign_div();
            $.when( clear_resign_div() ).done(function() {
                $(".resignation-app-title").empty();
                waitingDialog.show('Please Wait...');
               $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
               $(".res-btn-contain").append(approve_back_list);
               $(".resign-backbtn-contain").append(approve_back_list);
      
               if((get_status == apply_key || get_status == approved_key) && !final_goodbye_status ){
                   $(".res-btn-contain").prepend(withdraw_resign_button);
                   $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
               }    
               var resign_get_para = "display_wizards_steps";
               var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
               $(".wizards-step-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
            });
        }else{
         return false;
        }  
     });
</script>  
<?php    
  //When click on Left without notice button load left without notice form
  }elseif(isset($resign_get_para) && !empty($resign_get_para)  && $resign_get_para == "disp_without_notice_resign_form"){
  
  ?>    
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 left-without-label">Employee Name:<span class="require-sym">*</span></label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 reg-emp-acc-div resig-input-div form-control-custom">
      <select class="resign-select2" name="uacc_user_account" id="uacc_user_account"  data-placeholder="Select Employee Name">
      <?php
        $get_user_active_short_list = get_user_active_no_resignation();
        if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
          $user_group = set_value('uacc_user_account');
          if (!isset($user_group) || empty($user_group)) {
            $user_group = ($is_update ? $update_data['uacc_user_account'] : NULL);
          }
          echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
          foreach ($get_user_active_short_list as $key => $value) {
            echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
          }
        } else {
          echo "<option value=''>Select User</option>";
        }
        ?>
      </select>
      <?php echo form_error('uacc_user_account'); ?>          
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 left-without-label">Stop Coming Date:<span class="require-sym">*</span></label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 resig-input-div form-control-custom">
      <input type="text" class="form-control stop-coming-date" placeholder="DD-MM-YYYY" name="stop_coming_date" id="stop_coming_date">
    </div>
  </div>
  <div class="form-group resign-cust-form-group">
    <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 left-without-label">Resignation Status:</label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
      <?php
        $field_value = $left_without_notice_value;
        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
        ?>
    </div>
  </div>
  <div class="form-group form-control-custom-last resign-cust-form-group">
    <label for="uacc_ext_without_notice_comment" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 text-nowrap label-dis-left" style="width: 13%;">Message:<span class="require-sym">*</span></label>
    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10" style="width: 86%; margin-left: 1%;">
      <textarea name="uacc_ext_without_notice_comment" id="uacc_ext_without_notice_comment" class="form-control" rows="10"></textarea>
    </div>
  </div>
  <div class="modal-footer app-reject-frm-footer">
    <button type="button" class="btn btn-danger without-notice-form-cancel-btn" data-dismiss="modal">Cancel</button>
    <button type="button" class="btn btn-success" id="without_notice_submit_button" name="without_notice_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="without-notice-frm-btn-loader"></i>Save</button>
  </div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
  
  //function to check validation of Approve or Reject form
  function without_notice_valid(){
     var without_notice_valid = true;
     var uacc_user_account = $('#uacc_user_account').val();
     var stop_coming_date = $('#stop_coming_date').val()
     CKEDITOR.instances.uacc_ext_without_notice_comment.updateElement();
     var uacc_ext_without_notice_comment = $('#uacc_ext_without_notice_comment').val();
  
      if(!uacc_user_account) {
        $("#uacc-user-account-error").remove();
        $('.reg-emp-acc-div .select2.select2-container--default').after(' <label id="uacc-user-account-error" class="validation-error-label">Please select employee name</label>');
         resign_valid =  false;   
      }
     
     if(!stop_coming_date) {
        $("#stop-coming-date-error").remove();
        $('#stop_coming_date').after(' <label id="stop-coming-date-error" class="validation-error-label">Please enter stop coming date</label>');
        without_notice_valid =  false;   
     }
     
     if(!uacc_ext_without_notice_comment){
         $("#uacc-ext-without-notice-comment-error").remove();
         $('#cke_uacc_ext_without_notice_comment').after(' <label id="uacc-ext-without-notice-comment-error" class="validation-error-label">Please enter message</label>');
         without_notice_valid =  false;
      }
     return without_notice_valid;
  }
  
  //click on save button of without notice form resignation Form, Ajax call
  //$('body').on('click', '#without_notice_submit_button', function(){
  $('#without_notice_submit_button').off().on('click', function() { 
      if(without_notice_valid()){
        var uacc_user_account = $('#uacc_user_account').val();
        var stop_coming_date = $('#stop_coming_date').val();
        var uacc_ext_without_notice_comment = CKEDITOR.instances.uacc_ext_without_notice_comment.getData();
        var url = "<?php echo $insert_resign_form; ?>";
        var without_notice_form = true;
          $.ajax({
            url: url,
            type: "POST",
            data: {without_notice_form: without_notice_form,
                   user_id: uacc_user_account,
                   stop_coming_date:stop_coming_date,
                   uacc_ext_without_notice_comment:uacc_ext_without_notice_comment,
                  },
            success: function (returnData) {
              if (returnData.is_success) {
                show_stack('success',returnData.msg_string);
                setTimeout(function(){$('.alert.bg-success').remove();},7000);
                //clear_resign_div();

                $.when( clear_resign_div() ).done(function() {
                  $(".resign-filter-check").css("display", "");
                  $(".without_noticebtn-contain").css("display", "");
                  var resign_get_para = "approve_resig_btn_click";
                  var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
                  $(".approve-list-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para});
                }); 
              }else{
                show_stack('error',returnData.msg_string);
              }
            },      
            beforeSend: function () {
              $('#without_notice_submit_button').attr('disabled', 'disabled');
              $('#without-notice-frm-btn-loader').show();
            },
            error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
            },
            complete: function () {
              $("#without_notice_submit_button").removeAttr("disabled");
              $('#without-notice-frm-btn-loader').hide();
            }
          });
        
      }else{
        
      } 
  });
  
    //Before create destroy ckeditor
    if(CKEDITOR.instances.uacc_ext_without_notice_comment){
        CKEDITOR.instances.uacc_ext_without_notice_comment.destroy();
    }
    CKEDITOR.replace( 'uacc_ext_without_notice_comment', {
       height: '280px',
       toolbarGroups: [
           { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
           { name: 'forms', groups: [ 'forms' ] },
           { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
           { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
           { name: 'links', groups: [ 'links' ] },
           { name: 'insert', groups: [ 'insert' ] },
           { name: 'colors', groups: [ 'colors' ] },
           { name: 'tools', groups: [ 'tools' ] },
           { name: 'others', groups: [ 'others' ] },
           { name: 'about', groups: [ 'about' ] }
       ],
       // Remove the redundant buttons from toolbar groups defined above.
      removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    });
  
  //Remove error label
   $(document).on('change keyup blur', '#stop_coming_date', function(){
       var stop_coming_date = $('#stop_coming_date').val();
       if(stop_coming_date) {
           $('#stop-coming-date-error').remove();
       }
   });
     
   $(document).on('change blur', '#uacc_user_account', function(){
       var uacc_user_account = $('#uacc_user_account').val();
       if(uacc_user_account) {
           $('#uacc-user-account-error').remove();
       }
   });
     
   CKEDITOR.instances.uacc_ext_without_notice_comment.on('key', function () {
       CKEDITOR.instances.uacc_ext_without_notice_comment.updateElement();
       var uacc_ext_without_notice_comment = $('#uacc_ext_without_notice_comment').val();
       if(uacc_ext_without_notice_comment.length > 0 ){
           $('#uacc-ext-without-notice-comment-error').remove();   
       }
   });
  
  //click on cancel button of Left without Notice
  //$('body').on('click', '.without-notice-form-cancel-btn', function(){
  $('.without-notice-form-cancel-btn').off().on('click', function() {
      //clear_resign_div();
      $.when( clear_resign_div() ).done(function() {
         $(".resign-backbtn-contain").empty();
         $(".without_noticebtn-contain").empty();
         $(".res-heading-btn").css("border-bottom", "none");
         $(".resign-filter-check").css("display", "");
         $(".without_noticebtn-contain").css("display", "");
         $(".resignation-app-title").empty();
         $(".resignation-app-title").text("Resignation");
          $(".without_noticebtn-contain").prepend(without_notice_btn_list);
          $(".without_noticebtn-contain").prepend(laid_off_btn_list);
          $("#laid_off_btn").css("margin-right", "4px");
        var resign_get_para = "approve_resig_btn_click";
        var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
        $(".approve-list-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para});
      });
  });
    //Date time picker
    $(".stop-coming-date").datetimepicker({
        format: 'DD-MM-YYYY',
    });
    $('.resign-select2').select2();
  });  
</script> 

<?php  

//Left without Notice wizards steps
}elseif(isset($resign_get_para) && !empty($resign_get_para)  && ($resign_get_para == "left_without_notice_wizards" || $resign_get_para == "laid_off_wizards") ){
?>
<style type="text/css">
.res-heading-btn{
  height: 0px !important;
  padding: 0px !important;
}
.regisnation-form-contain{
  padding-top: 0px !important;
}  
</style>
<?php
$details_error_label = "";
if($resign_approver){
  $details_label_class = "left-without-label";
  $detail_message = '';
}else{
  $details_label_class = "left-without-label-user";
  $detail_message = 'style="margin-left:4%"';
}

if(!$resignation_details['stop_coming_date']){
  $details_error_label = '<span class="require-sym">*</span>';
  $resign_input_div = "resig-input-div";
  $form_control_custom = "form-control-custom";
  $status_padding = 'style="padding-left: 0px"';
}else{
  $resign_input_div = "";
  $form_control_custom = "";
  $status_padding = "";
}
?>

<div class="without-notice-step-wizards can_wiz_form can_form_part_display" id="resign-form-step-div">
  <h6><span class="resign-step-title">Details</span></h6>
  <fieldset id="fieldset_applied_info" class="resign_fieldset_cls">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Step 1 : Details</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group resign-cust-form-group">
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 <?= $details_label_class; ?>">Employee Name:<?= $details_error_label; ?></label>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 reg-emp-acc-div <?= $resign_input_div; ?> <?= $form_control_custom; ?>">
          <?php 
            $field_value = "";
            if($resignation_details['uacc_id']){ 
                $resign_uacc_id = $resignation_details['uacc_id'];
                $getUserData = get_user_profile($resign_uacc_id);
                $field_value = ucfirst($getUserData['first_name']." ".$getUserData['last_name']);
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }else{
          ?>
            <select class="resign-select2" name="uacc_user_account" id="uacc_user_account"  data-placeholder="Select Employee Name">
            <?php
              $get_user_active_short_list = get_user_active_no_resignation();
              if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                $user_group = set_value('uacc_user_account');
                if (!isset($user_group) || empty($user_group)) {
                  $user_group = ($is_update ? $update_data['uacc_user_account'] : NULL);
                }
                echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                foreach ($get_user_active_short_list as $key => $value) {
                  echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
                }
              } else {
                echo "<option value=''>Select User</option>";
              }
              ?>
            </select>
            <?php 
             echo form_error('uacc_user_account');               
            } 
          ?>           
          </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 <?= $details_label_class; ?>">Stop Coming Date:<?= $details_error_label; ?></label>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 <?= $resign_input_div; ?> <?= $form_control_custom; ?>">
            <?php 
             $field_value = "";
            if($resignation_details['stop_coming_date']){
              $db_stop_coming_date = $resignation_details['stop_coming_date'];
              $db_stop_coming_date = strtotime($db_stop_coming_date);
              $field_value = date("d-M-Y", $db_stop_coming_date);
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }else{ 
            ?>
            <input type="text" class="form-control stop-coming-date" placeholder="DD-MM-YYYY" name="stop_coming_date" id="stop_coming_date">
            <?php 
              }
            ?>
          </div>
        </div>
        <div class="form-group resign-cust-form-group">
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 <?= $details_label_class; ?>">Resignation Status:</label>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 <?= $resign_input_div; ?> <?= $form_control_custom; ?>" <?= $status_padding; ?>>
            <?php
            if($resign_get_para == "left_without_notice_wizards"){
              $field_value = $left_without_notice_value;
            }else{
              $field_value = $laid_off_value;
            }
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
              ?>
          </div>
        </div>
        <div class="form-group form-control-custom-last resign-cust-form-group">
          <label for="uacc_ext_without_notice_comment" class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 text-nowrap <?= $details_label_class; ?>" style="width: 13%;">Message:<?= $details_error_label; ?></label>
          <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10" style="width: 85%;margin-left: <?= ($resignation_details['stop_coming_date']) ? "" : '1%';  ?>">
            <?php
            $field_value = "";
            if($resignation_details['uacc_ext_without_notice_comment']){
              $filed_value = preg_replace('~>\\s+<~m', '><', $resignation_details['uacc_ext_without_notice_comment']);
              echo '<label class="control-label col-lg-8 col-md-8 col-sm-8 col-xs-8 resign-read-comment'.$resign_read_comment.'" '.$detail_message.' >'.$filed_value.'</label>';
            }else{
            ?>
            <textarea name="uacc_ext_without_notice_comment" id="uacc_ext_without_notice_comment" class="form-control" rows="10"></textarea>
      <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </fieldset>
  <h6><span class="resign-step-title">Checklist</span></h6>
  <fieldset id="fieldset_technical_info" class="resign_fieldset_cls">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Checklist</h4>
          <div class="clearfix"></div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 checklist-step">
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="add_all_pass_label">
            <?php
              $date_field_class = "checklist-date";
              $disabled_field = ($resign_approver) ? '' : 'disabled';
              $approver_field_disabled = $add_all_pass_checked_field = $read_only_field = '';
              if(isset($resignation_details['add_all_pass']) && !is_null($resignation_details['add_all_pass'])){
                $add_all_pass_checked_field = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
                $date_field_class = "checklist-date-field";
              }
              ?>
            <?php /* <input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $add_all_pass_checked_field; ?> name="add_all_pass" id="add_all_pass" <?php echo $disabled_field; ?>  /> <?php */?>
            <span class="resign-check-label">Added All Password in Snowflakes - verified and changed the necessary</span>

            <div id="all_pass_radio">
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['add_all_pass']=="1" ? 'checked="checked"' : '')?> name="add_all_pass" id="add_all_pass" <?= $read_only_field; ?> class="styled1 add_all_pass" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
              </label>
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['add_all_pass']=="0" ? 'checked="checked"' : '')?> name="add_all_pass" id="add_all_pass" <?= $read_only_field; ?> class="styled1 add_all_pass" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
              </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>
          <div class="date-message-div form-control-custom-last" id="all_pass_div" style="display: <?=(isset($resignation_details['add_all_pass_date']) && !empty($resignation_details['add_all_pass_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['add_all_pass_date']) && !empty($resignation_details['add_all_pass_date'])){
                  $add_all_pass_date = strtotime($resignation_details['add_all_pass_date']);
                  $field_value = date("d-M-Y", $add_all_pass_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($add_all_pass_checked_field) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="add_all_pass_date" id="add_all_pass_date" <?php echo $disabled_field; ?>>
              <?php
                $field_value = NULL;
                if(isset($resignation_details['add_all_pass_message']) && !empty($resignation_details['add_all_pass_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['add_all_pass_message']);
                }
                if($add_all_pass_checked_field){
                    if($resignation_details['add_all_pass_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
                <textarea name="add_all_pass_message" id="add_all_pass_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?>
            </div>     
          </div>
          <?php } ?>  
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="remove_server_access_label">
            <?php
              $approver_field_disabled = $remove_server_access_checked = $read_only_field = '';
              $remove_server_access_checked = "";
              if(isset($resignation_details['remove_server_access']) && !is_null($resignation_details['remove_server_access'])){
                $remove_server_access_checked = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
              }
              ?>
            <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $remove_server_access_checked; ?> name="remove_server_access" id="remove_server_access" <?php echo $disabled_field; ?> /><?php */ ?>
            <span class="resign-check-label">Remove the access from server - git, sql</span>

            <div id="remove_server_radio">
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['remove_server_access']=="1" ? 'checked="checked"' : '')?> name="remove_server_access" id="remove_server_access" <?= $read_only_field; ?> class="styled1 remove_server_access" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
              </label>
              <label class="radio-inline new_drop">
                <input type="radio" <?=($resignation_details['remove_server_access']=="0" ? 'checked="checked"' : '')?> name="remove_server_access" id="remove_server_access" class="styled1 remove_server_access" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
              </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>
          <div class="date-message-div form-control-custom-last" id="server_access_div" style="display: <?=(isset($resignation_details['remove_server_access_date']) && !empty($resignation_details['remove_server_access_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last"> 
              <?php
                $field_value = NULL;
                if(isset($resignation_details['remove_server_access_date']) && !empty($resignation_details['remove_server_access_date'])){
                  $remove_server_access_date = strtotime($resignation_details['remove_server_access_date']);
                  $field_value = date("d-M-Y", $remove_server_access_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($remove_server_access_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="remove_server_access_date" id="remove_server_access_date" <?php echo $disabled_field; ?>>
              <?php
                $field_value = NULL;
                if(isset($resignation_details['remove_server_access_message']) && !empty($resignation_details['remove_server_access_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['remove_server_access_message']);
                }
                if($remove_server_access_checked){
                    if($resignation_details['remove_server_access_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="remove_server_access_message" <?php echo $disabled_field; ?> id="remove_server_access_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?> 
            </div>  
          </div>
          <?php } ?> 
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="committed_in_git_label">
            <?php
              $approver_field_disabled = $committed_in_git_checked = $read_only_field = '';
              if(isset($resignation_details['committed_in_git']) && !is_null($resignation_details['committed_in_git'])){
                $committed_in_git_checked = "checked";
                $approver_field_disabled = "disabled";
                $read_only_field = "readonly";
              }
              ?>
            <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $committed_in_git_checked; ?> name="committed_in_git" id="committed_in_git" <?php echo $disabled_field; ?> /><?php */ ?>
            <span class="resign-check-label">Committed in git and all latest changes in DB</span>

            <div id="committed_in_git_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['committed_in_git']=="1" ? 'checked="checked"' : '')?> name="committed_in_git" id="committed_in_git" <?= $read_only_field; ?> class="styled1 committed_in_git" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['committed_in_git']=="0" ? 'checked="checked"' : '')?> name="committed_in_git" id="committed_in_git" <?= $read_only_field; ?> class="styled1 committed_in_git" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
              </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="committed_git_div" style="display: <?=(isset($resignation_details['committed_in_git_date']) && !empty($resignation_details['committed_in_git_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['committed_in_git_date']) && !empty($resignation_details['committed_in_git_date'])){
                  $committed_in_git_date = strtotime($resignation_details['committed_in_git_date']);
                  $field_value = date("d-M-Y", $committed_in_git_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($committed_in_git_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="committed_in_git_date" id="committed_in_git_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['committed_in_git_message']) && !empty($resignation_details['committed_in_git_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['committed_in_git_message']);
                }
                if($committed_in_git_checked){
                    if($resignation_details['committed_in_git_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="committed_in_git_message" <?php echo $disabled_field; ?> id="committed_in_git_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea> 
              <?php } ?>  
            </div>  
          </div>
          <?php  } ?>     
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="punch_card_return_label">
          <?php
            $approver_field_disabled = $punch_card_return_checked = $read_only_field = '';
            if(isset($resignation_details['punch_card_return']) && !is_null($resignation_details['punch_card_return'])){
              $punch_card_return_checked = "checked";
              $approver_field_disabled = "disabled";
              $read_only_field = "readonly";
            }
            ?>
          <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" <?php echo $punch_card_return_checked; ?> name="punch_card_return" id="punch_card_return" <?php echo $disabled_field; ?> /><?php */ ?>

          <span class="resign-check-label">Punch card return</span>
            <div id="punch_card_return_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['punch_card_return']=="1" ? 'checked="checked"' : '')?> name="punch_card_return" id="punch_card_return" <?= $read_only_field; ?> class="styled1 punch_card_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['punch_card_return']=="0" ? 'checked="checked"' : '')?> name="punch_card_return" id="punch_card_return" <?= $read_only_field; ?> class="styled1 punch_card_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="punch_card_div" style="display: <?=(isset($resignation_details['punch_card_return_date']) && !empty($resignation_details['punch_card_return_date']) ? 'block' : 'none')?>">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last">
              <?php
                $field_value = NULL;
                if(isset($resignation_details['punch_card_return_date']) && !empty($resignation_details['punch_card_return_date'])){
                  $punch_card_return_date = strtotime($resignation_details['punch_card_return_date']);
                  $field_value = date("d-M-Y", $punch_card_return_date);
                }
                ?>
              <input type="text" class="form-control <?= $date_field_class; ?>" <?php echo ($punch_card_return_checked) ? 'disabled' : ''; ?> value="<?php echo $field_value; ?>" placeholder="DD-MM-YYYY" name="punch_card_return_date" id="punch_card_return_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['punch_card_return_message']) && !empty($resignation_details['punch_card_return_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['punch_card_return_message']);
                }
                if($punch_card_return_checked){
                    if($resignation_details['punch_card_return_message']){
                      echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                    }
                }else{
                ?>
              <textarea name="punch_card_return_message" id="punch_card_return_message" class="form-control checklist-text-message" rows="5" placeholder="Message"></textarea>
              <?php } ?>
            </div>
          </div>
          <?php } ?>       
        </div>
        <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
          <label class="res-label" id="all_hardware_return_label">
           <?php
            $approver_field_disabled = $all_hardware_return_checked = $read_only_field = '';
            if(isset($resignation_details['all_hardware_return']) && !is_null($resignation_details['all_hardware_return'])){
              $all_hardware_return_checked = "checked";
              $approver_field_disabled = "disabled";
              $read_only_field = "readonly";
            }
            ?> 
          <?php /* ?><input type="checkbox" <?php echo $approver_field_disabled; ?> class="case-checklist" name="all_hardware_return" <?php echo $all_hardware_return_checked; ?> id="all_hardware_return" <?php echo $disabled_field; ?> /><?php */ ?>

          <span class="resign-check-label">All hardware return</span>
          <div id="all_hardware_return_radio">
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['all_hardware_return']=="1" ? 'checked="checked"' : '')?> name="all_hardware_return" id="all_hardware_return" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                </label>
                <label class="radio-inline new_drop">
                  <input type="radio" <?=($resignation_details['all_hardware_return']=="0" ? 'checked="checked"' : '')?> name="all_hardware_return" id="all_hardware_return" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                </label> 
            </div>
          </label>
          <?php if($resign_approver){ ?>  
          <div class="date-message-div form-control-custom-last" id="all_hardware_div" style="display: <?=(isset($resignation_details['all_hardware_return_date']) && !empty($resignation_details['all_hardware_return_date']) ? 'block' : 'none')?>"> 
          <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 form-control-custom-last"> 
              <?php
                $field_value = NULL;
                if(isset($resignation_details['all_hardware_return_date']) && !empty($resignation_details['all_hardware_return_date'])){
                  $all_hardware_return_date = strtotime($resignation_details['all_hardware_return_date']);
                  $field_value = date("d-M-Y", $all_hardware_return_date);
                }
                ?>
              <input type="text" class="form-control <?=$date_field_class; ?>" <?php echo ($all_hardware_return_checked) ? 'disabled' : ''; ?> placeholder="DD-MM-YYYY" value="<?php echo $field_value; ?>" name="all_hardware_return_date" id="all_hardware_return_date" <?php echo $disabled_field; ?> >
              <?php
                $field_value = NULL;
                if(isset($resignation_details['all_hardware_return_message']) && !empty($resignation_details['all_hardware_return_message'])){
                  $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['all_hardware_return_message']);
                }
                if($all_hardware_return_checked){
                  if($resignation_details['all_hardware_return_message']){
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 resign-read-comment resign-disabled">'.$field_value.'</label>';
                  }
                }else{
                ?>
              <textarea name="all_hardware_return_message" id="all_hardware_return_message" class="form-control checklist-text-message" rows="5" placeholder="Message"><?php echo $field_value; ?></textarea> 
              <?php } ?> 
            </div>   
          </div>
          <?php } ?> 
        </div>
        <!-- Assets assigned div -->
        <hr />
        <div class="resign-check-label"> Assets Assigned List : </div> <br />
        <div id="dynamicDivContainer">
          <?php 
          $assignedAssets = array();
          if($approver_field_disabled){
            $assignedAssets = assignedAssets($uacc_id, $is_resign = 1);
          }else{
            $assignedAssets = assignedAssets($uacc_id);
          }
          
          if(!empty($assignedAssets)){ ?>
            <?php foreach ($assignedAssets as $key => $value) {
              $assetsCode = $value['unique_code'];
              $assId = $value['asset_id'];
              ?>
              <div class="form-group resig-form-group" style="margin-bottom: 5px !important;">
                <label class="res-label" id="all_hardware_return_label">
                <span class="resign-check-label"> Return this asset: <?=$assetsCode?></span>
                <div id="all_assets_div<?=$assId; ?>">
                  <label class="radio-inline new_drop">
                    <input type="radio" name="assets_code<?=$assId; ?>" <?=($value['is_delete']=="1" ? 'checked="checked"' : '')?>  id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="1"> <span class="convText">Yes </span>
                  </label><?php if(isset($resignation_details['all_hardware_return']) && !is_null($resignation_details['all_hardware_return'])){ ?>
                  <label class="radio-inline new_drop">
                    <input type="radio" name="assets_code<?=$assId; ?>" <?=($value['is_delete']=="0" ? 'checked="checked"' : '')?> id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"><span class="convText"> No </span>
                  </label>
                    <?php }else{ ?>
                  <label class="radio-inline new_drop">
                    <input type="radio" name="assets_code<?=$assId; ?>" id="asset_code" <?= $read_only_field; ?> class="styled1 all_hardware_return" <?= $approver_field_disabled; ?> value="0"> <span class="convText">No</span>
                  </label>
                  <?php } ?>
                </div>
              </div>
            <?php  }
          } ?>
          <!-- End Assign assets -->
          <!-- </div> -->
        </div>
      </div>
    </div>
  </fieldset>
<?php
if($resign_approver){
  $final_step_width = 'style="width:100%"';
  $right_side_label = 'style="width:17%"';
  $left_side_field = 'style="width:20%"';
  $doc_list_cls = "col-lg-8 col-md-8 col-sm-8 col-xs-8";
  if($final_goodbye_status){
    $left_side_label = 'style="width:14%"';
    $document_des = "margin-left:0px;";
  }else{
    $left_side_label = 'style="width:14%"';
    $document_des = "margin-left:25px;";
  }
}else{
  $final_step_width = '';
  $left_side_label = 'style="width:18%"';
  $right_side_label = 'style="width:20%"';
  $left_side_field = 'style="width:23%"';
  $document_des = "margin-left:0px;margin-bottom:20px !important;";
  $doc_list_cls = "col-lg-12 col-md-12 col-sm-12 col-xs-12";
}

if($resignation_details['uacc_ext_last_date'] && !empty($resignation_details['uacc_ext_last_date'])){
  $last_date_style = 'style="padding-left:0px;"';
  $div_bottom_style = 'style="margin-bottom:0px"';
}else{
  $last_date_style = "";
  $div_bottom_style = 'style="margin-bottom:0px"';
}
?>

  <h6><span class="resign-step-title">Final Goodbye</span></h6>
  <fieldset id="fieldset_technical_info" class="resign_fieldset_cls">
    <div class="row" <?= $final_step_width; ?>>
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_title">
          <h4 class="resign-steping-status-title">Final Goodbye</h4>
          <div class="clearfix"></div>
        </div>
      </div>
        <?php
        /*
            $user_leave_no = "";
            $leave_extended_date = "";
            //Get User Leave apply, count all user leave after resignation
            $get_user_leave = get_resignation_user_leave($uacc_id);
            if($get_user_leave){
              $user_leave_no = $get_user_leave->total_leave;
                $user_leave_no = ($user_leave_no) ? $user_leave_no : intval(0);
                  $round_user_leave_no = round($user_leave_no);
                  $leave_resign_notice_last_date = $resignation_details['uacc_ext_resig_approve_notice_last_date'];

                  if($leave_resign_notice_last_date && !empty($leave_resign_notice_last_date)){
                    $temp_generate_start_date = DateTime::createFromFormat('Y-m-d', $leave_resign_notice_last_date);
                    $generate_m = $temp_generate_start_date->format("m");
                    $generate_y = $temp_generate_start_date->format("Y");
                    $pass_data = $generate_m."-".$generate_y;
                    $for_next_month = $generate_y."-".$generate_m."-01";

                    $dt = strtotime($for_next_month);
                    $next_month_pass = date("m-Y", strtotime("+1 month", $dt));

                    $working_days = get_working_days($pass_data);
                    $next_month_working_days = get_working_days($next_month_pass);
                    $merge_month = array_merge($working_days,$next_month_working_days);
                    $key = array_search($leave_resign_notice_last_date, $merge_month);

                    //if date is not found in array means id date is holiday then search next date
                    if(!$key){
                      for ($i=1; $i<=30 ; $i++) { 
                        $convert_date = strtotime($i." day", strtotime($leave_resign_notice_last_date));
                        $new_date = date("Y-m-d", $convert_date);
                        $key = array_search($new_date, $merge_month);
                        if($key){
                           break; 
                        }                     
                      }
                    }

                    $get_specific_key = ($key+$round_user_leave_no);
                    $leave_extended_date = $merge_month[$get_specific_key];
                  }
            }
            ?>

      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group form-control-custom leave_taken_div" <?= $div_bottom_style; ?>>
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Leave Taken:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
            <?php
            $field_value = "";
            if(isset($resignation_details['leave_taken'])){
              $leave_taken = $resignation_details['leave_taken'];
              if($leave_taken == 1){
                $field_value = "Yes";  
              }else{
                $field_value = "No";
              }
            }else{
              if($user_leave_no > 0){
                $field_value = "Yes";
              }else{
                $field_value = "No";
              }
            }
            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            ?>
          </div>
        </div>
 
        <div class="form-group form-control-custom leave_taken_div" <?= $div_bottom_style; ?>>
          <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >No of Leaves:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
            <?php
            $field_value = "";
            if(isset($resignation_details['final_leave_no_days']) && !empty($resignation_details['final_leave_no_days'])){
              $field_value = $resignation_details['final_leave_no_days'];
            }else{
              $field_value = $user_leave_no;
            }

            //Get user leave listing
            $get_user_apply_leave = get_resignation_user_leave($uacc_id,$get_leave_list = TRUE);
            if($get_user_apply_leave){
              $num=1;
              foreach ($get_user_apply_leave as $key => $leave_val) {
                $leav_no_of_days = $leav_start_date = $leav_end_date = $leav_type = $leav_primary_type = $leav_status = $leav_type_system = NULL;
                $get_leave_apply_date = $leave_apply_date = $leave_start_date = NULL;

                $get_leave_apply_date = new DateTime($leave_val["leav_created_date"]);
                $leave_apply_date = $get_leave_apply_date->format('j M, Y');
                $get_leave_start_date = new DateTime($leave_val["leav_start_date"]);
                $leave_start_date = $get_leave_start_date->format('j M, Y');
                $get_leav_end_date = new DateTime($leave_val["leav_end_date"]);
                $leav_end_date = $get_leav_end_date->format('j M, Y');
                $leav_no_of_days = $leave_val['leav_no_of_days'];

                $response .=  '<tr>'.
                              '<td>'.$num.'</td>'.
                              '<td>'.$leave_apply_date.'</td>'.
                              '<td>'.$leave_start_date.'</td>'.
                              '<td>'.$leav_end_date.'</td>'.
                              '<td>'.$leav_no_of_days.'</td>'.
                              '</tr>';
                              $num++;
              }
              $data = '<div class=""><table class="table table-striped table-bordered dt-responsive" cellspacing="0" width="80%"><thead><tr><th class="resign-leave-th">Sr#</th><th class="resign-leave-th">Apply Date</th><th class="resign-leave-th">Start Date</th><th class="resign-leave-th">End Date</th><th class="resign-leave-th">#Days</th></tr></thead><tbody>'.$response.'</tbody></table></div>';
            }

            if($user_leave_no > 0){
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b><span class="theme-color custom_tooltip resign-info" data-original-title="Written" data-popup="tooltip"><i class="icon-info3" aria-hidden="true"></i><span class="tooltiptext">'.$data.'</span></a></span></label>';
            }else{
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }
            
            ?>
          </div>
          <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-3 text-nowrap label-dis-left" <?= $right_side_label; ?> >Extended Notice Period Date:</label>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
            <?php
            $field_value = "";
            if(isset($resignation_details['extended_notice_period_date']) && !empty($resignation_details['extended_notice_period_date'])){
              $extended_notice_period_date = $resignation_details['extended_notice_period_date'];
              $extended_notice_period_date = date_create($extended_notice_period_date);
              $field_value = date_format($extended_notice_period_date,"d-M-Y ");
            }else{
              if($leave_extended_date){
                $leave_extended_date_display = date_create($leave_extended_date);
                $field_value = date_format($leave_extended_date_display,"d-M-Y ");
              }
            }
            echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            ?>
          </div>
        </div> <?php */ ?>

          <div class="form-group form-control-custom" <?= $div_bottom_style; ?>>
            <label for="uacc_ext_last_date" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Date Of Leaving:</label>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" <?= $last_date_style; ?>>
            <?php
            if(isset($resignation_details['uacc_ext_last_date']) && !empty($resignation_details['uacc_ext_last_date'])){
              $uacc_ext_last_date = $resignation_details['uacc_ext_last_date'];
              $uacc_ext_last_date = date_create($uacc_ext_last_date);
              $field_value = date_format($uacc_ext_last_date,"d-M-Y");
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
            }else{
              echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12 padd-left" id="left_last_date_label"></label>';
            }
            ?>   
            </div>
          </div>

          <div class="form-group form-control-custom" style="margin-bottom: 0px !important">
            <?php if(!$final_goodbye_status && is_null($resignation_details['notice_period_served'])){  ?>
                <label for="notice_period_served" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Notice Period Served:<?= $final_step_error_span; ?></label>
                 <div id="notice_period_radio" class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label class="radio-inline new_drop">
                      <input type="radio" <?=($resignation_details['notice_period_served']=="1" ? 'checked="checked"' : '')?> name="notice_period_served" id="notice_period_served" class="styled1 notice_period_served" value="1"> <span class="convText">Yes </span>
                    </label>
                    <label class="radio-inline new_drop" id="next_notice_rad">
                      <input type="radio" <?=($resignation_details['notice_period_served']=="0" ? 'checked="checked"' : '')?> name="notice_period_served" id="notice_period_served" class="styled1 notice_period_served" value="0"><span class="convText"> No </span>
                    </label> 
                  </div>                 
              
            <?php }else{  
                if($resignation_details['notice_period_served'] == 1){
                  $notice_period_serve = "Yes";
                }else{
                    $notice_period_serve = "No";
                }
              ?>
              <label class="control-label col-lg-2 col-md-2 col-sm- col-xs-2" <?= $left_side_label ?> style="padding-left: 0px;">Notice Period Served:</label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
                  <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b><?php echo $notice_period_serve; ?></b></label>
              </div>
              <?php } ?>
          </div>

          <div class="form-group form-control-custom" style="margin-bottom: 0px!important">
              <?php
                $document_provided_disabled = '';
                $document_provided_checked = "";
                if(isset($resignation_details['document_provided'])){
                  if($resignation_details['document_provided'] == 1){
                    $document_provided_checked = "checked";
                    $document_provided_disabled = "disabled";
                  }
                }
              ?> 
              <?php
              if(!$final_goodbye_status && is_null($resignation_details['document_provided'])){?> 
                  <?php /* ?><input type="checkbox" <?php echo $document_provided_disabled; ?> class="case-checklist" name="document_provided" <?php echo $document_provided_checked; ?> id="document_provided" /><?php */ ?>
                  <label for="document_provided" class="control-label text-nowrap col-lg-2 col-md-2 col-sm-2 col-xs-2 label-dis-left" <?= $left_side_label ?> >Document Provided:<?= $final_step_error_span; ?></label>
                  <div id="document_provided_radio" class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label class="radio-inline new_drop">
                      <input type="radio" <?=($resignation_details['document_provided']=="1" ? 'checked="checked"' : '')?> name="document_provided" id="document_provided" class="styled1 document_provided" value="1"> <span class="convText">Yes </span>
                    </label>
                    <label class="radio-inline new_drop" id="next_doc_rad">
                      <input type="radio" <?=($resignation_details['document_provided']=="0" ? 'checked="checked"' : '')?> name="document_provided" id="document_provided" class="styled1 document_provided" value="0"><span class="convText"> No </span>
                    </label> 
                  </div>
              <?php
              }else{ 
                  if($resignation_details['document_provided'] == 1){
                      $doc_pro = "Yes";
                  }else{
                    $doc_pro = "No";
                  }
              ?>
                <label class="control-label col-lg-2 col-md-2 col-sm- col-xs-2" <?= $left_side_label; ?>>Document Provided:</label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="padding-left: 0px;">
                  <label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 10px;"><b><?php echo $doc_pro; ?></b></label>
              </div>
            <?php } ?>
          </div> 

          <div class="form-group resig-form-group" id="document_list_div" style="<?= $document_des; ?>">
            <label for="document_list" class="control-label text-nowrap col-lg-1 col-md-1 col-sm-1 col-xs-1 label-dis-left padd-left" <?= $left_side_label ?>>Final Note:<?= $final_step_error_span; ?></label>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 padd-left">
              <?php
              $field_value = NULL;
              if(isset($resignation_details['document_list']) && !empty($resignation_details['document_list'])){
                $field_value = preg_replace('~>\\s+<~m', '><', $resignation_details['document_list']);
              }
              if($final_goodbye_status){
                if($resignation_details['document_list']){
                  echo '<label class="control-label '.$doc_list_cls.' resign-read-comment resign-disabled">'.$field_value.'</label>';
                }
              }else{
              ?>
             <textarea name="document_list" id="document_list" class="form-control checklist-text-message" rows="5" ><?php echo $field_value; ?></textarea>
             <?php } ?>
            </div>
          </div>  

          <?php
          if(!$final_goodbye_status){ ?>
          <div id="final-step-note-div">
              <label class="note-cls" id="final-step-note">Note:</label>
              <ul class="note-cls">
                <li>Please enter list of document provided</li>
                <li>What final salary given with precise details</li>
                <li>Any dues from either parties</li>
                <li>Any specific details to be entered which has to be remember in future</li>
              </ul>
            </div>
          <?php
          }
          ?> 
      </div>
    </div>
  </fieldset>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    if ($("#uacc_user_account").length) {
      $("#dynamicDivContainer").empty();
    }
  //set leave variable
  var success_checklist_left_1 = false;
  var success_checklist_left_2 = false;
  var user_leave_no = leave_extended_date = document_provided_checked = "";
  var resign_id_new = "";
  var leave_taken = 0;
  var next_button = "Next";
  document_provided_checked = "<?php echo $document_provided_checked; ?>";
  var without_status = "";
  var resign_get_para = "<?php echo $resign_get_para; ?>";
  if(resign_get_para == "left_without_notice_wizards"){
    without_status = left_without_notice_key;
  }else{
    without_status = laid_off_key;
  }
  let storeAssestData;

    //start index
    var startIndex = 0;
    if(get_resign_status == left_without_notice_key || get_resign_status == laid_off_key ){
      if(resign_approver){
        if(final_goodbye_status){
          startIndex = 2;
        }else if(add_all_pass_checked){
          startIndex = 2;
        }else{
          startIndex = 1;
        }
      }else{
        if(final_goodbye_status){
          startIndex = 2;
        }else if(add_all_pass_checked){
          startIndex = 1;
        }else{
          startIndex = 0;
        }
      }  
    }

    //Next Button 
    if(resign_approver && !final_goodbye_status){
      next_button = "Save & Next";
    }

    var latest_index = 0;
    var currentIndex_valid = true;
     $(".without-notice-step-wizards").steps({
         headerTag: "h6",
         bodyTag: "fieldset",
         transitionEffect: "fade",
         startIndex: startIndex,
         titleTemplate: '<span class="number">#index#</span> #title#',
         autoFocus: true,
         submitButtonClass: 'btn btn-primary',
         labels: {
           next: next_button,
         },
         onStepChanging: function(event, currentIndex, newIndex) {
            if (currentIndex > newIndex){
              return true;
            }
            
            //Step 1 details step, Left without Notice form
            if(currentIndex == 0){
              if(newIndex <= latest_index){
               return true;
              }
              if(resign_approver){
                if(get_resign_status == left_without_notice_key || get_resign_status == laid_off_key){
                  return true;   
                }
                currentIndex_valid = withoutNoticeSubmit();
                if(!currentIndex_valid){
                  return false;
                }
              }else{
                if(add_all_pass_checked){
                  return true;
                }else{
                  currentIndex_valid = false;
                  var msg_string = "Once checklist step is cleared by approver, allow to go next step";
                  show_stack('error',msg_string);
                  setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                }
              }
              return currentIndex_valid;
            }
  
          if(currentIndex == 1){
              if(newIndex <= latest_index){
               currentIndex_valid = true;
              }else if(final_goodbye_status){
                    currentIndex_valid = true;                  
              }else{ 
                if(resign_approver){
                  if(add_all_pass_checked.length == 0){
                    currentIndex_valid = checklist_step_insert();
                    if(!currentIndex_valid){
                      return false;
                    }
                  } 
                }else{
                  if(add_all_pass_checked.length == 0){
                    return true;
                  }else{
                    currentIndex_valid = false;
                    var msg_string = "Once final goodbye step is cleared by approver, allow to go next step";
                    show_stack('error',msg_string);
                    setTimeout(function(){$('.alert.bg-danger').remove();},7000);
                  }
                }
            }
            return currentIndex_valid;
          }     
   
           if(currentIndex == 2){
             if(newIndex <= latest_index){
               currentIndex_valid = true;
             }else{  
               currentIndex_valid = true;
             } 
             return currentIndex_valid;
           }
           return currentIndex_valid;
         },
         onStepChanged: function(event, currentIndex, priorIndex) {
           return true;
         },
         onFinishing: function(event, currentIndex) {
            if(resign_approver && !final_goodbye_status){
              currentIndex_valid = final_good_bye_insert();
              if(!currentIndex_valid){
                return false;
              }else{
                setTimeout(function () {
                location.reload(true);
                }, 2500);
                return currentIndex_valid;
              }
            }else{
              setTimeout(function () {
                location.reload(true);
              }, 1000);
              return true;
            }
           },
         onFinished: function(event, currentIndex) {

         }
     });

     //on page load get current active li
    $("#resign-form-step-div-t-0").removeClass("cust-true-icon-a");
    $("#resign-form-step-div-t-1").removeClass("cust-true-icon-a");
    $("#resign-form-step-div-t-2").removeClass("cust-true-icon-a");
    var get_anchor_id = $(".without-notice-step-wizards .steps .current a").attr('id');
    if( get_anchor_id == "resign-form-step-div-t-0"){
      $("#resign-form-step-div-t-0").addClass("cust-true-icon-a");
    }else if(get_anchor_id == "resign-form-step-div-t-1"){
      $("#resign-form-step-div-t-1").addClass("cust-true-icon-a");
    }else if(get_anchor_id == "resign-form-step-div-t-2" && add_all_pass_checked){
      $("#resign-form-step-div-t-2").addClass("cust-true-icon-a");
    }else if(get_anchor_id == "resign-form-step-div-t-3" && final_goodbye_status){
      $("#resign-form-step-div-t-3").addClass("cust-true-icon-a");
    }

//On li click change icon
    $('body').on('click', '.without-notice-step-wizards .steps li a', function() {
      $("#resign-form-step-div-t-0").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-1").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-2").removeClass("cust-true-icon-a");
      $("#resign-form-step-div-t-3").removeClass("cust-true-icon-a");
      var get_anchor_id = $(this).attr('id');
      if( get_anchor_id == "resign-form-step-div-t-0"){
          $("#resign-form-step-div-t-0").addClass("cust-true-icon-a");
      }else if(get_anchor_id == "resign-form-step-div-t-1" && add_all_pass_checked){
        $("#resign-form-step-div-t-1").addClass("cust-true-icon-a");
      }else if(get_anchor_id == "resign-form-step-div-t-1" && success_checklist_left_1){
        $("#resign-form-step-div-t-1").addClass("cust-true-icon-a");
      }else if(get_anchor_id == "resign-form-step-div-t-2" && (final_goodbye_status || success_checklist_left_2)){
        $("#resign-form-step-div-t-2").addClass("cust-true-icon-a");
      }
    });


  //function to check validation of Approve or Reject form
  function without_notice_valid(){
     var without_notice_valid = true;
     var uacc_user_account = $('#uacc_user_account').val();
     var stop_coming_date = $('#stop_coming_date').val()
     CKEDITOR.instances.uacc_ext_without_notice_comment.updateElement();
     var uacc_ext_without_notice_comment = $('#uacc_ext_without_notice_comment').val();

      if(!uacc_user_account) {
        $("#uacc-user-account-error").remove();
        $('.reg-emp-acc-div .select2.select2-container--default').after(' <label id="uacc-user-account-error" class="validation-error-label">Please select employee name</label>');
         resign_valid =  false;   
      }
     
      if(!stop_coming_date) {
        $("#stop-coming-date-error").remove();
        $('#stop_coming_date').after(' <label id="stop-coming-date-error" class="validation-error-label">Please enter stop coming date</label>');
        without_notice_valid =  false;   
      }
     
      if(!uacc_ext_without_notice_comment){
         $("#uacc-ext-without-notice-comment-error").remove();
         $('#cke_uacc_ext_without_notice_comment').after(' <label id="uacc-ext-without-notice-comment-error" class="validation-error-label">Please enter message</label>');
         without_notice_valid =  false;
      }
      return without_notice_valid;
  }
  
  //click on save button of without notice form resignation Form, Ajax call
  function withoutNoticeSubmit(){
    var without_notice_submit = false;
    if(without_notice_valid()){
      var uacc_user_account = $('#uacc_user_account').val();
      var stop_coming_date = $('#stop_coming_date').val();
      var uacc_ext_without_notice_comment = CKEDITOR.instances.uacc_ext_without_notice_comment.getData();
      var url = "<?php echo $insert_resign_form; ?>";
      var without_notice_form = true;
        $.ajax({
          url: url,
          type: "POST",
          async: false,
          cache: false,
          data: {without_notice_form: without_notice_form,
                 without_status: without_status, 
                 user_id: uacc_user_account,
                 stop_coming_date:stop_coming_date,
                 uacc_ext_without_notice_comment:uacc_ext_without_notice_comment,
                },
          success: function (returnData) {
            if (returnData.is_success) {
              show_stack('success',returnData.msg_string);
              setTimeout(function(){$('.alert.bg-success').remove();},7000);
              resign_id = returnData.response[0];
              uacc_id = returnData.response[1];
              latest_index++;
              success_checklist_left_1 = true;

              var stop_come_date_con = moment(stop_coming_date, "DD-MM-YYYY").format('DD-MMM-YYYY');
              $("#left_last_date_label").html("<b>"+stop_come_date_con+"</b>");
              $("#uacc_user_account").prop("disabled", true);
              $('#stop_coming_date').attr('disabled', 'disabled');
              $("#cfbk_communication_skill").attr("disabled", "disabled");
              CKEDITOR.instances.uacc_ext_without_notice_comment.setReadOnly(true);
              without_notice_submit = true;
            }else{
              show_stack('error',returnData.msg_string);
            }
          },      
          beforeSend: function () {
            $('#without_notice_submit_button').attr('disabled', 'disabled');
            $('#without-notice-frm-btn-loader').show();
          },
          error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error','Server encounter an error');
          },
          complete: function () {
            $("#without_notice_submit_button").removeAttr("disabled");
            $('#without-notice-frm-btn-loader').hide();
          }
        });
        return without_notice_submit;
    }
  }

  function withoutNoticeSubmit111(){
    var without_notice_submit = false;
    if(without_notice_valid()){
      $.when(ajaxLeftInsert()).done(function(returnData){
        if (returnData.is_success) {
          show_stack('success',returnData.msg_string);
          setTimeout(function(){$('.alert.bg-success').remove();},7000);
          without_notice_submit = true;
        }else{
          show_stack('error',returnData.msg_string);
          without_notice_submit = false;
        }
      });
    }
    return without_notice_submit;
  }  

  //function for Ajax call for insert Left without notice period data
  function ajaxLeftInsert(){
    var uacc_user_account = $('#uacc_user_account').val();
    var stop_coming_date = $('#stop_coming_date').val();
    var uacc_ext_without_notice_comment = CKEDITOR.instances.uacc_ext_without_notice_comment.getData();
    var url = "<?php echo $insert_resign_form; ?>";
    var without_notice_form = true;
    return $.ajax({
        url: url,
        type: "POST",
        data: {without_notice_form: without_notice_form,
              without_status: without_status, 
              user_id: uacc_user_account,
              stop_coming_date:stop_coming_date,
              uacc_ext_without_notice_comment:uacc_ext_without_notice_comment,
          },  
      });
  }


  // Select two elements using a common class
  $(document).on('change', '#uacc_user_account', function (e) {
    var url = '<?php echo $cnt_url . "getAssingAssest"; ?>';
    $.ajax({ /* Ajax call to get assest data */
        url: url,
        type: "POST",
        data: {
          user_id : e.target.value
        },
        success: function (returnData) {
          if (returnData.is_success) {
            $("#dynamicDivContainer").empty();

            storeAssestData = [];
            storeAssestData = returnData.response;
            storeAssestData.forEach(function(data) {
              createDynamicDivs(data);
            });
          }
        },
        error: function (xhr, ajaxOptions, thrownError) {
          show_stack('error','Server encounter an error');
        }
    });
  });

  //Create assest dynamic div
  function createDynamicDivs(data) {
    var dynamicDiv = [];
    var dynamicDiv = $("<div>")
      .addClass("form-group resig-form-group")
      .css("margin-bottom", "5px !important")
      .append($("<label>").addClass("res-label").attr("id", "all_hardware_return_label")
          .append($("<span>").addClass("resign-check-label").text("Return this asset: " + data.unique_code))
          .append($("<div>").attr("id", "all_assets_div" + data.asset_id).addClass("flex-box-radio-buttons")
              .append($("<label>").addClass("radio-inline new_drop radio-inline-new")
                  // .append($("<div>").addClass("choice").attr("id", "uniform-punch_card_return")
                      .append($("<span>")
                      .append($("<input>").attr("type", "radio").attr("name", "assets_code" + data.asset_id).attr("id", "asset_code").attr("value", "1")
                          // .prop("checked", data.is_delete == 1)
                          .addClass("styled1 all_hardware_return custom-dyamic-radio-btn")
                          // .attr("disabled", "disabled") // Add your conditions for disabling
                      // )
                      )
                  )
                  .append($("<p>").addClass("convText").text("Yes"))
              )
              .append($("<label>").addClass("radio-inline new_drop radio-inline-new")
                  // .append($("<div>").addClass("choice").attr("id", "uniform-punch_card_return")
                      .append($("<span>")
                      .append($("<input>").attr("type", "radio").attr("name", "assets_code" + data.asset_id).attr("id", "asset_code").attr("value", "0")
                          // .prop("checked", data.is_delete == 0)
                          .addClass("styled1 all_hardware_return custom-dyamic-radio-btn")
                          // .attr("disabled", "disabled") // Add your conditions for disabling
                      //)
                      )
                  )
                  .append($("<p>").addClass("convText").text("No"))
              )
          )
      );

      // console.log({dynamicDiv})
      dynamicDiv.appendTo("#dynamicDivContainer");
  }

  //Checklist step validation
  function validChecklistStep(){
    var response = true;
    if ($('input[name="add_all_pass"]:checked').val() == 1) {
      var add_all_pass_date = $("#add_all_pass_date").val();
      var add_all_pass_message = $("#add_all_pass_message").val();
      if(!add_all_pass_date){
        $("#date_add_all_pass_error").remove();
        $('#add_all_pass_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="date_add_all_pass_error">Please enter date</div>');
        response = false;
      }
    }else if($('input[name="add_all_pass"]:checked').val() == 0) {
    }else{
      $("#check_add_all_pass_error").remove();
      $('#all_pass_radio').after('<div class="validation-error-label check-step-err" id="check_add_all_pass_error">Please select radio button</div>');
      response = false; 
    }

    if ($('input[name="remove_server_access"]:checked').val() == 1) {  
      var remove_server_access_date = $("#remove_server_access_date").val();
      var remove_server_access_message = $("#remove_server_access_message").val();
      if(!remove_server_access_date){
        $("#remove_server_access_date_error").remove();
        $('#remove_server_access_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="remove_server_access_date_error">Please enter date</div>');
        response = false;
      }
    }else if($('input[name="remove_server_access"]:checked').val() == 0) {
    }else{
      $("#remove_server_access_error").remove();
      $('#remove_server_radio').after('<div class="validation-error-label check-step-err" id="remove_server_access_error">Please select radio button</div>');
      response = false; 
    }

    if ($('input[name="committed_in_git"]:checked').val() == 1) {  
      var committed_in_git_date = $("#committed_in_git_date").val();
      var committed_in_git_message = $("#committed_in_git_message").val();
      if(!committed_in_git_date){
        $("#committed_in_git_date_error").remove();
        $('#committed_in_git_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="committed_in_git_date_error">Please enter date</div>');
        response = false;
      }
    }else if($('input[name="committed_in_git"]:checked').val() == 0) {
    }else{
      $("#committed_in_git_error").remove();
      $('#committed_in_git_radio').after('<div class="validation-error-label check-step-err" id="committed_in_git_error">Please select radio button</div>');
      response = false; 
    }

    if ($('input[name="punch_card_return"]:checked').val() == 1) {  
      var punch_card_return_date = $("#punch_card_return_date").val();
      var punch_card_return_message = $("#punch_card_return_message").val();
      if(!punch_card_return_date){
        $("#punch_card_return_date_error").remove();
        $('#punch_card_return_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="punch_card_return_date_error">Please enter date</div>');
        response = false;
      }
    }else if($('input[name="punch_card_return"]:checked').val() == 0) {
    }else{
      $("#punch_card_return_error").remove();
      $('#punch_card_return_radio').after('<div class="validation-error-label check-step-err" id="punch_card_return_error">Please select radio button</div>');
      response = false; 
    }

    if ($('input[name="all_hardware_return"]:checked').val() == 1) {  
      var all_hardware_return_date = $("#all_hardware_return_date").val();
      var all_hardware_return_message = $("#all_hardware_return_message").val();
      if(!all_hardware_return_date){
        $("#all_hardware_return_date_error").remove();
        $('#all_hardware_return_date').after('<div class="validation-error-label check-step-err resig-hid-err" id="all_hardware_return_date_error">Please enter date</div>');
        response = false;
      }
    }else if($('input[name="all_hardware_return"]:checked').val() == 0) {
    }else{
      $("#all_hardware_return_error").remove();
      $('#all_hardware_return_radio').after('<div class="validation-error-label check-step-err" id="all_hardware_return_error">Please select radio button</div>');
      response = false; 
    }

    let assetsDetail = <?php echo json_encode($assignedAssets); ?>;
    if (assetsDetail.length == 0){
      assetsDetail = [];
      assetsDetail = storeAssestData;
    }
    if(assetsDetail){
      const getRemoveIndex = $.map(assetsDetail, function(element, index) {
        let assId = element.ass_id;      
        let findId = "assets_code"+assId;
        let fieldData = $('input[name='+findId+']:checked').val();
        if (fieldData == 1) {  
        }else if(fieldData == 0) {
        }else{
          $("#all_ass_error"+assId).remove();
          $('#all_assets_div'+assId).after('<div class="validation-error-label check-step-err" id="all_ass_error'+assId+'">Please select radio button</div>');
          response = false; 
        }
      });
    }

    return response;
  }

  $(document).ready(function() {
    // Use event delegation for dynamically generated elements
    $("#dynamicDivContainer").on('change', 'input[name^="assets_code"]', function() {
      var assId = $(this).attr('name').match(/\d+/)[0];
      var selectedValue = $(this).val();
      $("#all_ass_error" + assId).remove();
    });
  });

  //checklist step data insert
  function checklist_step_insert(){
    var step_success = true;
    if(validChecklistStep()){
      var checklist_step_form = true;
      var add_all_pass = $('input[name="add_all_pass"]:checked').val();
      var add_all_pass_date = $("#add_all_pass_date").val();
      var add_all_pass_message = CKEDITOR.instances.add_all_pass_message.getData();
      var remove_server_access = $('input[name="remove_server_access"]:checked').val();
      var remove_server_access_date = $("#remove_server_access_date").val();
      var remove_server_access_message = CKEDITOR.instances.remove_server_access_message.getData();
      var committed_in_git = $('input[name="committed_in_git"]:checked').val();
      var committed_in_git_date = $("#committed_in_git_date").val();
      var committed_in_git_message = CKEDITOR.instances.committed_in_git_message.getData();
      var punch_card_return = $('input[name="punch_card_return"]:checked').val();
      var punch_card_return_date = $("#punch_card_return_date").val();
      var punch_card_return_message = CKEDITOR.instances.punch_card_return_message.getData();
      var all_hardware_return = $('input[name="all_hardware_return"]:checked').val();
      var all_hardware_return_date = $("#all_hardware_return_date").val();
      var all_hardware_return_message = CKEDITOR.instances.all_hardware_return_message.getData();

      let assetsArr = [];

      let assetsDetail = <?php echo json_encode($assignedAssets); ?>;
      if (assetsDetail.length == 0){
        assetsDetail = [];
        assetsDetail = storeAssestData;
      }
      if(assetsDetail){
        const getRemoveIndex = $.map(assetsDetail, function(element, index) {
          let assId = element.ass_id;      
          let findId = "assets_code"+assId;
          let fieldData = $('input[name='+findId+']:checked').val();
          assetsArr.push({'assetsId':assId, 'fieldVal':fieldData});
        });
      }

      var url = "<?php echo $insert_resign_form; ?>";
       $.ajax({
         url: url,
         type: "POST",
         async:false,
         data: {checklist_step_form: checklist_step_form,
                user_id: uacc_id,
                add_all_pass: add_all_pass,
                add_all_pass_date: add_all_pass_date,
                add_all_pass_message: add_all_pass_message,
                remove_server_access: remove_server_access,
                remove_server_access_date: remove_server_access_date,
                remove_server_access_message: remove_server_access_message,
                committed_in_git: committed_in_git,
                committed_in_git_date: committed_in_git_date,
                committed_in_git_message: committed_in_git_message,
                punch_card_return: punch_card_return,
                punch_card_return_date: punch_card_return_date,
                punch_card_return_message: punch_card_return_message,
                all_hardware_return: all_hardware_return,
                all_hardware_return_date: all_hardware_return_date,
                all_hardware_return_message: all_hardware_return_message,
                assets_list: assetsArr,
                resign_id : resign_id,
               },
         beforeSend: function () {
            waitingDialog.show('Please Wait...');
         },
         success: function (returnData) {
            if (returnData.is_success) {
            var url_left = "<?php echo $get_leave_left_user; ?>";
            var check_stop_coming_date =  "<?php echo $resignation_details['stop_coming_date']; ?>";

              if(!check_stop_coming_date){
                $.ajax({
                     url: url_left,
                     type: "POST",
                     async:false,
                     data: {resign_id : resign_id,
                            user_id: uacc_id, 
                           },
                     success: function (returnData) {
                       user_leave_no = returnData.response['user_leave_no'];
                       leave_extended_date = returnData.response['leave_extended_date'];
                       resign_id_new = returnData.response['resign_id'];
                       if(user_leave_no > 0){
                          $("#leave_taken_lbl_val").html("<b>Yes</b>");
                          $("#leavedata_display_div").css("display", "block");
                          $("#leave_no_lbl_val").html("<b>"+user_leave_no+"</b>");
                          $("#leave_ext_date_lbl_val").html("<b>"+leave_extended_date+"</b>");
                       }else{
                          $("#leave_taken_lbl_val").html("<b>No</b>");
                       }
                     },
                });
              }

              show_stack('success',returnData.msg_string);
              setTimeout(function(){$('.alert.bg-success').remove();},7000);
              step_success = true;
              latest_index++;
              latest_index++;
              success_checklist_left_2 = true;
              $('.add_all_pass').prop("disabled", true);
              $("#all_pass_radio .choice").addClass("disabled");
              $('#add_all_pass_date').prop("disabled", true);
              $('.remove_server_access').prop("disabled", true);
              $("#remove_server_radio .choice").addClass("disabled");
              $('#remove_server_access_date').prop("disabled", true);
              $('.committed_in_git').prop("disabled", true);
              $("#committed_in_git_radio .choice").addClass("disabled");
              $('#committed_in_git_date').prop("disabled", true);
              $('.punch_card_return').prop("disabled", true);
              $("#punch_card_return_radio .choice").addClass("disabled");
              $('#punch_card_return_date').prop("disabled", true);
              $('.all_hardware_return').prop("disabled", true);
              $("#all_hardware_return_radio .choice").addClass("disabled");
              $('#all_hardware_return_date').prop("disabled", true);
              CKEDITOR.instances.add_all_pass_message.setReadOnly(true);
              CKEDITOR.instances.remove_server_access_message.setReadOnly(true);
              CKEDITOR.instances.committed_in_git_message.setReadOnly(true);
              CKEDITOR.instances.punch_card_return_message.setReadOnly(true);
              CKEDITOR.instances.all_hardware_return_message.setReadOnly(true);
            }else{
              show_stack('error',returnData.msg_string);
              step_success = false;
            }
         },
         error: function (xhr, ajaxOptions, thrownError) {
              show_stack('error','Server encounter an error');
              step_success = false;
         },
         complete: function () {
          waitingDialog.hide();
       }
     });

    }else{
      step_success = false;
    }
    return step_success;
  }

  //Form validation of Final Good Bye step
  function validFinalGoodByeStep(){
    var response = true;
    var notice_period_val = $('input[name="notice_period_served"]:checked').val();
    if(notice_period_val == "" || typeof notice_period_val === "undefined" ) {
      $("#notice_period_radio_error").remove();
      $('#next_notice_rad').after('<div class="validation-error-label check-step-err" id="notice_period_radio_error">Please select notice period serve</div>');
      response = false;
    }else{
      $("#notice_period_radio_error").remove();
    }

    var document_provided_val = $('input[name="document_provided"]:checked').val();
    if(document_provided_val == "" || typeof document_provided_val === "undefined" ) {
      $("#document_provided_radio_error").remove();
      $('#next_doc_rad').after('<div class="validation-error-label check-step-err" id="document_provided_radio_error">Please select document provided</div>');
      response = false;
    }else{
      $("#document_provided_radio_error").remove();
    }
    
    CKEDITOR.instances.document_list.updateElement();
    var document_list = $('#document_list').val();
    if(!document_list){
      $("#document_list_error").remove();
      $('#cke_document_list').after(' <label id="document_list_error" class="validation-error-label">Please enter final note</label>');
      response = false;
    }
    return response;
  }

  //Final Good Bye Step insert data
  function final_good_bye_insert(){
    var step_success = false;
    if(validFinalGoodByeStep()){
      var finalgoodbye_step_form = true;
      var url = "<?php echo $insert_resign_form; ?>";
      var check_stop_coming_date =  "<?php echo $resignation_details['stop_coming_date']; ?>";
      var document_list = CKEDITOR.instances.document_list.getData();
      if($("#document_provided").prop("checked") == true){
        var document_provided = 1;
      }else{
        var document_provided = 0;
      }

      if($("#notice_period_served").prop("checked") == true){
        var notice_period_served = 1;
      }else{
        var notice_period_served = 0;
      }

      if(check_stop_coming_date){
        user_leave_no = "<?php echo $user_leave_no; ?>";
        var resign_id = "<?php echo $resign_id; ?>";
        if(user_leave_no > 0){
          leave_taken = 1;
          leave_extended_date = "<?php echo $leave_extended_date; ?>";
        }
      }else{
        var resign_id = resign_id_new;
        if(user_leave_no > 0){
          leave_taken = 1;
          user_leave_no;
          leave_extended_date;
        }
      }
      swal({
        title: "On submission on Finish button of resignation process would <b>Block</b> the user, <br/>Are you sure you want to finish ?",
        type: "success",
        html: true,
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Ok",
        cancelButtonText: "Cancel",
        closeOnConfirm: false,
      },
      function(param){
        if(param == false){
          step_success = false;
          return false;
        }
        $.ajax({
         url: url,
         type: "POST",
         async:false,
         data: {finalgoodbye_step_form: finalgoodbye_step_form,
                user_id: uacc_id,
                resign_id : resign_id,
                //uacc_ext_last_date: uacc_ext_last_date,
                leave_taken: leave_taken,
                final_leave_no_days: user_leave_no,
                extended_notice_period_date: leave_extended_date,
                notice_period_served: notice_period_served,
                document_provided: document_provided,
                document_list: document_list,
               },
               beforeSend: function () {
                  waitingDialog.show('Please Wait...');
                  $('.confirm').attr('disabled', 'disabled');
                  $('.cancel').attr('disabled', 'disabled');
               },
               success: function (returnData) {
                  if (returnData.is_success) {
                    swal({
                      title: "Resignation form sumitted successfully!",
                      confirmButtonColor: "#66BB6A",
                      type: "success"
                    }, function() { 
                        step_success = true;
                        location.reload(true);
                        /*setTimeout(function () {
                          location.reload(true);
                        }, 2500);*/
                    });
                  }else{
                    show_stack('error',returnData.msg_string);
                    $( ".cancel" ).trigger( "click" );
                    step_success = false;
                  }
               },
               error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                    $( ".cancel" ).trigger( "click" );
                    step_success = false;
               },
             complete: function () {
              waitingDialog.hide();
              $(".confirm").removeAttr("disabled");
              $(".cancel").removeAttr("disabled");
            }
        });   
    });
    }else{
      step_success = false;
    }
    return step_success;
  }

  //Hide and show div on checkbox checked
  //Added All Password in Snowflakes
$('input[name="add_all_pass"]').change(function () {
    if ($('input[name="add_all_pass"]:checked').val() == '1') {
        $("#check_add_all_pass_error").remove();
        $('#all_pass_div').slideDown();
    }else {
        $('#all_pass_div').slideUp();
        $("#add_all_pass_date").val("");
        $("#add_all_pass_message").val("");
        $("#check_add_all_pass_error").remove();
        $("#date_add_all_pass_error").remove();
    }
});

//Remove the access from server
$('input[name="remove_server_access"]').change(function () {
    if ($('input[name="remove_server_access"]:checked').val() == '1') {
        $("#remove_server_access_error").remove();
        $('#server_access_div').slideDown();
    }else {
        $('#server_access_div').slideUp();
        $("#remove_server_access_date").val("");
        $("#remove_server_access_message").val("");
        $("#remove_server_access_error").remove();
        $("#remove_server_access_date_error").remove();
    }
});

//Committed in git
$('input[name="committed_in_git"]').change(function () {
    if ($('input[name="committed_in_git"]:checked').val() == '1') {
        $("#committed_in_git_error").remove();
        $('#committed_git_div').slideDown();
    }else {
        $('#committed_git_div').slideUp();
        $("#committed_in_git_date").val("");
        $("#committed_in_git_message").val("");
        $("#committed_in_git_error").remove();
        $("#committed_in_git_date_error").remove();
    }
});

//Committed in punch_card_return
$('input[name="punch_card_return"]').change(function () {
    if ($('input[name="punch_card_return"]:checked').val() == '1') {
        $("#punch_card_return_error").remove();
        $('#punch_card_div').slideDown();
    }else {
        $('#punch_card_div').slideUp();
        $("#punch_card_return_date").val("");
        $("#punch_card_return_message").val("");
        $("#punch_card_return_error").remove();
        $("#punch_card_return_date_error").remove();
    }
});

//All hardware return
$('input[name="all_hardware_return"]').change(function () {
    if ($('input[name="all_hardware_return"]:checked').val() == '1') {
        $("#all_hardware_return_error").remove();
        $('#all_hardware_div').slideDown();
    }else {
        $('#all_hardware_div').slideUp();
        $("#all_hardware_return_date").val("");
        $("#all_hardware_return_message").val("");
        $("#all_hardware_return_error").remove();
        $("#all_hardware_return_date_error").remove();
    }
});

//notice period serve error remove
$('input[name="notice_period_served"]').change(function () {
 var notice_val = $('input[name="add_all_pass"]:checked').val();
    if (notice_val == 1 || notice_val == 0) {
        $("#notice_period_radio_error").remove();
    }
});

//document provided error remove
$('input[name="document_provided"]').change(function () {
 var document_provided_val = $('input[name="document_provided"]:checked').val();
    if (document_provided_val == 1 || document_provided_val == 0) {
        $("#document_provided_radio_error").remove();
    }
});

  $(document).on('change keyup blur', '#add_all_pass_date', function () {
      var add_all_pass_date = $('#add_all_pass_date').val();
      if (add_all_pass_date) {
          $('#date_add_all_pass_error').remove();
      }
  });
  $(document).on('change keyup blur', '#remove_server_access_date', function () {
      var remove_server_access_date = $('#remove_server_access_date').val();
      if (remove_server_access_date) {
          $('#remove_server_access_date_error').remove();
      }
  });
  $(document).on('change keyup blur', '#committed_in_git_date', function () {
      var committed_in_git_date = $('#committed_in_git_date').val();
      if (committed_in_git_date) {
          $('#committed_in_git_date_error').remove();
      }
  });
  $(document).on('change keyup blur', '#punch_card_return_date', function () {
      var punch_card_return_date = $('#punch_card_return_date').val();
      if (punch_card_return_date) {
          $('#punch_card_return_date_error').remove();
      }
  });
  $(document).on('change keyup blur', '#all_hardware_return_date', function () {
      var all_hardware_return_date = $('#all_hardware_return_date').val();
      if (all_hardware_return_date) {
          $('#all_hardware_return_date_error').remove();
      }
  });

  $(document).on('change keyup blur', '#uacc_ext_last_date', function () {
    var uacc_ext_last_date = $('#uacc_ext_last_date').val();
    if (uacc_ext_last_date) {
        $('#uacc_ext_last_date_error').remove();
    }
  });

  
  //Before create destroy ckeditor
  if(CKEDITOR.instances.add_all_pass_message){
      CKEDITOR.instances.add_all_pass_message.destroy();
  }
  if(CKEDITOR.instances.remove_server_access_message){
      CKEDITOR.instances.remove_server_access_message.destroy();
  }
  if(CKEDITOR.instances.committed_in_git_message){
      CKEDITOR.instances.committed_in_git_message.destroy();
  }
  if(CKEDITOR.instances.punch_card_return_message){
      CKEDITOR.instances.punch_card_return_message.destroy();
  }
  if(CKEDITOR.instances.all_hardware_return_message){
      CKEDITOR.instances.all_hardware_return_message.destroy();
  }
  if(CKEDITOR.instances.document_list){
      CKEDITOR.instances.document_list.destroy();
  }

  if(!final_goodbye_status){
    CKEDITOR.replace( 'document_list', {
      height: '280px',
      toolbarGroups: [
          { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
          { name: 'forms', groups: [ 'forms' ] },
          { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
          { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
          { name: 'links', groups: [ 'links' ] },
          { name: 'insert', groups: [ 'insert' ] },
          { name: 'colors', groups: [ 'colors' ] },
          { name: 'tools', groups: [ 'tools' ] },
          { name: 'others', groups: [ 'others' ] },
          { name: 'about', groups: [ 'about' ] }
      ],
      // Remove the redundant buttons from toolbar groups defined above.
     removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    });

    CKEDITOR.instances.document_list.on('key', function () {
        CKEDITOR.instances.document_list.updateElement();
        var document_list = $('#document_list').val();
        if(document_list.length > 0 ){
            $('#document_list_error').remove();   
        }
    });
  }

if(!without_notice_comment){
  if(CKEDITOR.instances.uacc_ext_without_notice_comment){
      CKEDITOR.instances.uacc_ext_without_notice_comment.destroy();
  }

    CKEDITOR.replace( 'uacc_ext_without_notice_comment', {
      height: '280px',
      toolbarGroups: [
          { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
          { name: 'forms', groups: [ 'forms' ] },
          { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
          { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
          { name: 'links', groups: [ 'links' ] },
          { name: 'insert', groups: [ 'insert' ] },
          { name: 'colors', groups: [ 'colors' ] },
          { name: 'tools', groups: [ 'tools' ] },
          { name: 'others', groups: [ 'others' ] },
          { name: 'about', groups: [ 'about' ] }
      ],
      // Remove the redundant buttons from toolbar groups defined above.
     removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
    });

    CKEDITOR.instances.uacc_ext_without_notice_comment.on('key', function () {
       CKEDITOR.instances.uacc_ext_without_notice_comment.updateElement();
       var uacc_ext_without_notice_comment = $('#uacc_ext_without_notice_comment').val();
       if(uacc_ext_without_notice_comment.length > 0 ){
           $('#uacc-ext-without-notice-comment-error').remove();
       }
    });

}  

  var areas = Array('add_all_pass_message','remove_server_access_message', 'committed_in_git_message', 'punch_card_return_message', 'all_hardware_return_message');
  if(resign_approver && add_all_pass_checked.length == 0){
     $.each(areas, function (i, area) {
       CKEDITOR.replace( area, {
            height: '280px',
             toolbarGroups: [
             { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
             { name: 'forms', groups: [ 'forms' ] },
             { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
             { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
             { name: 'links', groups: [ 'links' ] },
             { name: 'insert', groups: [ 'insert' ] },
             { name: 'colors', groups: [ 'colors' ] },
             { name: 'tools', groups: [ 'tools' ] },
             { name: 'others', groups: [ 'others' ] },
             { name: 'about', groups: [ 'about' ] }
           ],
            // Remove the redundant buttons from toolbar groups defined above.
           removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
        });
     });
  }
  
  //Remove error label
  $(document).on('change keyup blur', '#stop_coming_date', function(){
     var stop_coming_date = $('#stop_coming_date').val();
     if(stop_coming_date) {
         $('#stop-coming-date-error').remove();
     }
  });
     
   $(document).on('change blur', '#uacc_user_account', function(){
       var uacc_user_account = $('#uacc_user_account').val();
       if(uacc_user_account) {
           $('#uacc-user-account-error').remove();
       }
   });
    
    //Date time picker
    $(".stop-coming-date").datetimepicker({
        format: 'DD-MM-YYYY',
    });

    $("#uacc_ext_last_date").datetimepicker({
      format: 'DD-MM-YYYY',
    });
    /*$("#extended_notice_period_date").datetimepicker({
      format: 'DD-MM-YYYY',
    });*/
     $(".checklist-date").datetimepicker({
      format: 'DD-MM-YYYY',
    });
    $('.resign-select2').select2();

    $('.case-checklist').uniform();
    $(".styled1").uniform({
      radioClass: 'choice'
    });
    //Date time picker
  });

</script>

<?php
  }  
?>
<script type="text/javascript">
    $('.resign-select2').select2();
    $('.case-checklist-subreasons').uniform();

    jQuery('.multiselect-resign-reasons').multiselect({
        enableFiltering: true,
        selectAll: false,
        enableCaseInsensitiveFiltering: true,
        templates: {
            filter: '<li class="multiselect-item multiselect-filter"><i class="icon-search4"></i> <input class="form-control" type="text"></li>'
        }, 
        onChange: function(option, checked) {
            var selectedOptions = jQuery('.multiselect-resign-reasons option:selected');
            if (selectedOptions.length >= maximumReasonSelect) {
                // Disable all other checkboxes.
                var nonSelectedOptions = jQuery('.multiselect-resign-reasons option').filter(function() {
                    return !jQuery(this).is(':selected');
                });

                nonSelectedOptions.each(function() {
                    var input = jQuery('input[value="' + jQuery(this).val() + '"]');
                    input.prop('disabled', true);
                    input.parent('li').addClass('disabled');
                });
                //show_stack('error','Maximum two leaving reason allow to select');
            }else {
                // Enable all checkboxes.
                jQuery('.multiselect-resign-reasons option').each(function() {
                    var input = jQuery('input[value="' + jQuery(this).val() + '"]');
                    input.prop('disabled', false);
                    input.parent('li').addClass('disabled');
                });
            }
            $('.case-checklist-subreasons, .reg-leave-div .multiselect-container input:checkbox').uniform();
        }
    });
                  
    /*Add This to Block SHIFT Key*/       
    var shiftClick = jQuery.Event("click");
    shiftClick.shiftKey = true;

    $(".multiselect-container li *").click(function(event) {
        if (event.shiftKey) {
            event.preventDefault();
            return false;
        }
    });

$( document ).ready(function() {
    $('.case-checklist-subreasons, .reg-leave-div .multiselect-container input:checkbox').uniform();
});

$(".to_date_letter").datetimepicker({
    format: 'DD-MM-YYYY',
    useCurrent: false,
    widgetPositioning: {
      horizontal: "auto",
      vertical: "bottom"
    }
});

$("#experience_letter_template_modal #experience_letter_temp").on("change", function (e) {
    var value = $(this).val();
    if(value){
        $("#experience_letter_template_modal #experience_letter_temp_error").remove();
    }                
});

$("#experience_letter_template_modal #experience_to_date_letter").on("click", function (e) {
    var value = $(this).val();
    if(value){
        $("#experience_letter_template_modal #experience_to_date_letter_error").remove();
    }                
});

$("#experience_letter_template_modal #relieving_letter_temp").on("change", function (e) {
    var value = $(this).val();
    if(value){
        $("#experience_letter_template_modal #relieving_letter_temp_error").remove();
    }                
});

$("#experience_letter_template_modal #relieving_to_date_letter").on("click", function (e) {
    var value = $(this).val();
    if(value){
        $("#experience_letter_template_modal #relieving_to_date_letter_error").remove();
    }                
});
$("#experience_letter_template_modal .close-exp").on("click", function (e) {
    $("#experience_letter_template_modal .letter-error").remove();
    $('#experience_letter_template_modal #experience_letter_temp').val("").trigger('change');
    $('#experience_letter_template_modal #experience_to_date_letter').val("");
    $('#experience_letter_template_modal #relieving_letter_temp').val("").trigger('change');
    $('#experience_letter_template_modal #relieving_to_date_letter').val("");
});
</script>

<!-- Experience letter and Relieving letter -->
<div class="modal fade modal_password_cre" role="dialog" id="experience_letter_template_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold training-close-modal close-exp" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Experience & Relieving letter</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <div class="form-group col-xs-12 col-md-12 experience-letter-div" id="experience-letter-div">
                    <label for="experience_letter_temp" class="control-label text-bold">Experience Letter Template<span class="require-sym">*</span> </label>
                    <select class="resign-select2" name="experience_letter_temp" id="experience_letter_temp"  data-placeholder="Select Experience Letter Template">
                      <?php 
                        $get_exp_let_temp = get_letter_templates($this->experience_letter_key);
                          if (isset($get_exp_let_temp) && !empty($get_exp_let_temp) && count($get_exp_let_temp) > 0) {
                            if(count($get_exp_let_temp) > 1){
                              echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . "></option>";
                            }
                            foreach ($get_exp_let_temp as $key => $value) {
                              echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                            }
                          } else {
                            echo "<option value='' ></option>";
                          }
                      ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Experience Letter Date<span class="require-sym">*</span></label>
                    <input type="text" name="experience_to_date_letter" id="experience_to_date_letter" class="form-control to_date_letter" placeholder="Select date">
                </div>
                <div class="form-group col-xs-12 col-md-12 relieving-letter-div" id="relieving-letter-div">
                    <label for="relieving_letter_temp" class="control-label text-bold">Relieving Letter Template<span class="require-sym">*</span> </label>
                    <select class="resign-select2" name="relieving_letter_temp" id="relieving_letter_temp"  data-placeholder="Select Relieving Letter Template">
                      <?php 
                        $get_relieving_letter_temp = get_letter_templates($this->relieving_letter_key);
                          if (isset($get_relieving_letter_temp) && !empty($get_relieving_letter_temp) && count($get_relieving_letter_temp) > 0) {
                            if(count($get_relieving_letter_temp) > 1){
                              echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . "></option>";
                            }
                            foreach ($get_relieving_letter_temp as $key => $value) {
                              echo "<option " . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                            }
                          } else {
                            echo "<option value='' ></option>";
                          }
                      ?>
                    </select>
                </div>
                <div class="form-group col-xs-12 col-md-12">
                    <label for="to_date_letter" class="control-label text-bold">Relieving Letter Date<span class="require-sym">*</span></label>
                    <input type="text" name="relieving_to_date_letter" id="relieving_to_date_letter" class="form-control to_date_letter"  placeholder="Select date">
                </div> 
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger downbtn close-exp" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="exp_letter_submit" name="exp_letter_submit"><i style="display:none;" class="icon-spinner4 spinner position-left letter-spinner" id="letter-spinner"></i>Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End  training letter Generation Modal  -->