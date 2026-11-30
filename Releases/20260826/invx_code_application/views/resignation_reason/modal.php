<?php
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        $post_link = $cnt["url"] . "post/";
        $put_link = $cnt["url"] . "put/";
        $delete_link = $cnt["url"] . "delete/";
        $get_reason_detail = $cnt["url"] . "get_reason_detail/";
        $get_sub_reason = $cnt["url"] . "sub_reason_get/";
        $subreason_post_link = $cnt["url"] . "sub_reason_post/";
        $subreason_put_link = $cnt["url"] . "sub_reason_put/";
    }
    ?>
<!--Create Resignation Reason popup modal-->
<div class="modal fade modal_password_cre" role="dialog" id="reason_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-password-title text-bold"> <span class='resign-modal-title'>Create</span> <?= ucwords($cnt["full_title"]); ?></h4>
                </center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="form_modal_create_pass" method="post" class="form-horizontal create-resignation-frm" action="<?php //echo $pass_base_url."post/" ?>" autocomplete="off" >
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="title" class="control-label text-bold">Name<span class="require-sym">*</span> </label>
                        <input type="text" placeholder="Enter reason name" name="title" class="form-control" id="title">
                        <?php echo form_error('title'); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="create_reason_submit" name="create_reason_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End create Resignation Reason popup modal-->
<!-- Delete Reason modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="reason_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <?= ucwords($cnt["full_title"]); ?> ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div>
<!-- Close Reason Modal-->
<!--Create Resignation sub Reason popup modal-->
<div class="modal fade modal_password_cre" role="dialog" id="sub_reason_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-password-title text-bold"> <span class='sub-reason-modal-title'>Create</span> Resignation Sub Reason</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-body">
                <form id="resign-sub-reason-frm" method="post" class="form-horizontal resign-sub-reason-frm" action="<?php //echo $pass_base_url."post/" ?>" autocomplete="off" >
                    <div class="form-group col-xs-12 col-md-12" id="user_account_div">
                        <label for="name" class="control-label text-bold">Resignation Reason<span class="require-sym">*</span> </label>
                        <select class="select" disabled="disabled" name="resignation_reason_id" id="resignation_reason_id"  data-placeholder="Select <?= ucwords($cnt["full_title"]); ?>">
                        <?php 
                            $user_group = "";
                            if (isset($reasons_list) && !empty($reasons_list) && count($reasons_list) > 0) {
                              echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select Resignation Reason</option>";
                              foreach ($reasons_list as $key => $value) {
                                echo "<option value='" . $value['id'] . "'>" . strval($value['title']) . "</option>";
                              }
                            } else {
                              echo "<option value='' >Select ".ucwords($cnt["full_title"])."</option>";
                            }
                            ?>
                        </select>
                        <?php echo form_error('resignation_reason_id'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="title" class="control-label text-bold">Sub Reason Name<span class="require-sym">*</span> </label>
                        <input type="text" placeholder="Enter sub reason name" name="title" class="form-control" id="sub_reason_title">
                        <?php echo form_error('title'); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="create_sub_reason_submit" name="create_sub_reason_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="sub-reason-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End create Resignation Reason popup modal-->

<!-- Delete Sub Reason modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="sub_reason_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-group-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove resignation sub reason ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div>
    </div>
</div>
<!-- Close Sub Reason Modal-->
<script type="text/javascript">
    //Jquery form validation for create password
    $( document ).ready(function() {

        $(function() {
            $(".create-resignation-frm").validate({
              rules: {
                title: "required",
              },
              messages: {
                title: "Please enter name",
              },
              submitHandler: function(form) {
                  var url = '<?php echo $post_link; ?>';
                  var reason_id = $(".create-resignation-frm #reason_id").val();
                  if(reason_id){
                    url = '<?php echo $put_link; ?>';
                  }
                  $.ajax({
                      url: url,
                      type: 'POST',
                      data: $(form).serialize(),
                      dataType: "json",
                      beforeSend: function () {
                          $('#create_reason_submit').attr('disabled', 'disabled');
                          $('.downbtn').attr('disabled', 'disabled');
                          $('#crt-pass-btn-loader').show();
                      },
                      success: function(returnData) {
                          if (returnData.is_success) {
                              $('#reason_modal').modal('toggle');
                              show_stack('success',returnData.msg_string);
                              setTimeout(function(){location.reload();},2000);
                          } else {
                              show_stack('error',returnData.msg_string);
                              setTimeout(function(){
                                $(".alert.alert-styled-left").remove();
                              },3000);
                          }
                      },
                      complete: function () {
                          $("#create_reason_submit").removeAttr("disabled");
                          $(".downbtn").removeAttr("disabled");
                          $('#crt-pass-btn-loader').hide();
                      }           
                  });
              }
    
            });
        });
    
        //on edit modal get data of specific password id
        $('body').on('click', '.edit-reason-list', function() {
          clear_fields();
          $this = $(this);
          var reason_id = $this.attr("data-id");
          if ($.isNumeric(reason_id)) {
            var url = "<?php echo $get_reason_detail; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {reason_id: reason_id},
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                  if (returnData.is_success) {
                    if (returnData.response) {
                      var data = returnData.response;
                      $('.create-resignation-frm #title').val(data.title);
                      $('#reason_modal .resign-modal-title').text("Edit");
    
                      if(data.id){
                        $('<input>').attr({
                              type: 'hidden',
                              id: 'reason_id',
                              class: 'reason_id',
                              name: 'reason_id',
                              value: data.id
                          }).appendTo('.create-resignation-frm');
                      }
    
                      $("#reason_modal").modal({
                          backdrop: 'static',
                          keyboard: false,
                          show: true
                      });
                      $("#body").addClass("modal-open-custom");
                    }else {
                        show_stack('error','Server encounter an error');
                    }
                  }else{
                    show_stack('error',returnData.msg_string);
                  }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                  waitingDialog.hide();
                }
            });
          }else{
            show_stack('error','Server encounter an error');
          }
        });
    
        $(document).on('hidden.bs.modal', '#reason_modal, #sub_reason_modal', function (e) {
            clear_fields();
        });
    
        function clear_fields(){
          $(".create-resignation-frm .reason_id").remove();
          $('#reason_modal .resign-modal-title').text("Create");
          $("#reason_modal").find('form')[0].reset();
          $(".create-resignation-frm .error").empty();
          $("#body").removeClass("modal-open-custom");
          $("#body").css("padding-right", "0px");
    
          $(".resign-sub-reason-frm .sub_reason_id").remove();
          $('#sub_reason_modal .sub-reason-modal-title').text("Create");
          $("#sub_reason_modal").find('form')[0].reset();
          $(".resign-sub-reason-frm .error").empty();
        }
    
        $('body').on('click', '.sub_reason_add_btn', function() {
            $this = $(this);
            var sub_reason_id = $this.attr("data-id");
    
            $("#sub_reason_modal").modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
            $('.resign-sub-reason-frm #resignation_reason_id').val(sub_reason_id).trigger("change");
        });
    
        //Sub Reasons
        $(function() {
            $(".resign-sub-reason-frm").validate({
              rules: {
                resignation_reason_id: "required",
                title: "required",
              },
              messages: {
                resignation_reason_id: "Please select reason",
                title: "Please enter name",
              },
              errorPlacement: function(error, element) {
                if(element.attr("name") == "resignation_reason_id"){
                    error.insertAfter(element.next('.select2-container'));
                }else{
                    error.insertAfter(element);
                }
              },
              submitHandler: function(form) {
                  var sub_reason_id = $(".resign-sub-reason-frm #sub_reason_id").val();
                  if(sub_reason_id){
                    var url = '<?php echo $subreason_put_link; ?>';
                    var pass_data = $(form).serialize()+ "&sub_reason_id="+sub_reason_id;
                    var reason_id = $('.resign-sub-reason-frm #resignation_reason_id').val();
                    console.log("reason_id: ", reason_id);
                  }else{
                    var url = '<?php echo $subreason_post_link; ?>';
                    var reason_id = $('.resign-sub-reason-frm #resignation_reason_id').val();
                    var pass_data = $(form).serialize()+ "&reason_id="+reason_id;
                  }
    
                  $.ajax({
                      url: url,
                      type: 'POST',
                      data: pass_data,
                      dataType: "json",
                      beforeSend: function () {
                          $('#create_sub_reason_submit').attr('disabled', 'disabled');
                          $('.downbtn').attr('disabled', 'disabled');
                          $('#sub-reason-btn-loader').show();
                      },
                      success: function(returnData) {
                          if (returnData.is_success) {
                              show_stack('success',returnData.msg_string);
                              //setTimeout(function(){location.reload();},3000);
                              $('#sub_reason_modal').modal('toggle');
                              setTimeout(function(){
                                $(".alert.alert-styled-left").remove();
                              },3000);
                              var tr_str = "";
                              var store_record = "";
                              var add_button = "";
                              if (returnData) {
                                  if (returnData.is_success) {
                                      if (returnData.response) {
                                          $.each(returnData.response, function (i,v) {
                                              tr_str += v;
                                          });
                                      }else{
                                          tr_str = "<tr><td colspan='4' class='text-center'><b>No sub reason created yet</b></td></tr>";
                                      }        
                                      $(".sub-reason-tbody-"+reason_id).empty();
                                      $(".sub-reason-tbody-"+reason_id).append(tr_str);
                                  }
                              } else {
                                  if(returnData.msg_string){
                                      show_stack('error',eturnData.msg_string);    
                                  }else{
                                      show_stack('error','Server encounter an error');
                                  }
                              }
                          } else {
                              show_stack('error',returnData.msg_string);
                              setTimeout(function(){
                                $(".alert.alert-styled-left").remove();
                              },3000);
                          }
                      },
                      complete: function () {
                          $("#create_sub_reason_submit").removeAttr("disabled");
                          $(".downbtn").removeAttr("disabled");
                          $('#sub-reason-btn-loader').hide();
                      }           
                  });
              }
    
            });
        });
    
        //Edit sub Reason
        $('body').on('click', '.edit-sub-reason-list', function() {
          clear_fields();
          $this = $(this);
          var sub_res_id = $this.attr("data-id");
          if ($.isNumeric(sub_res_id)) {
            var url = "<?php echo $get_sub_reason; ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {sub_res_id: sub_res_id},
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                  if (returnData.is_success) {
                    if (returnData.response) {
                      var data = returnData.response;
                      $('.resign-sub-reason-frm #sub_reason_title').val(data.title);
                      $('#sub_reason_modal .sub-reason-modal-title').text("Edit");
                      $('.resign-sub-reason-frm #resignation_reason_id').prop("disabled", false);
                      $('.resign-sub-reason-frm #resignation_reason_id').val(data.resign_reason_id).trigger("change");
    
                      if(data.id){
                        $('<input>').attr({
                              type: 'hidden',
                              id: 'sub_reason_id',
                              class: 'sub_reason_id',
                              name: 'sub_reason_id',
                              value: data.id
                          }).appendTo('.resign-sub-reason-frm');
                      }
    
                      $("#sub_reason_modal").modal({
                          backdrop: 'static',
                          keyboard: false,
                          show: true
                      });
                      $("#body").addClass("modal-open-custom");
                    }else {
                        show_stack('error','Server encounter an error');
                    }
                  }else{
                    show_stack('error',returnData.msg_string);
                  }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                     show_stack('error','Server encounter an error');
                },
                complete: function () {
                  waitingDialog.hide();
                }
            });
          }else{
            show_stack('error','Data id not found');
          }
        });
    
    });
</script>