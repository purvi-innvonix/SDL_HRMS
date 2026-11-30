<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$is_update = FALSE;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$is_admin = $this->auth->is_admin();
$current_user_id = $this->auth->get_user_id();

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

  $resig_permission = $cnt_child["cnt_25_1"];
  if($this->auth->is_privileged($resig_permission["privilege_key"], $this->load->get_var("can_update"))){
    $is_update = TRUE;
  }

	$post_link = $cnt["url"] . "post/";
	$put_link = $cnt["url"] . "put/";
	$delete_link = $cnt["url"] . "delete/";
	$details_link = $cnt["url"] . "details/";
	$filter_link = $cnt["url"] . "filter_data/";
  $resignation_form_url = $cnt["url"] . "load_resign_form/";
}
?>
<link rel="stylesheet" href="<?php echo base_url() . 'assets/css/emp-style.css';?>">
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3 class="resignation-app-title" style="display: inline-block;"><span class="text-semibold"><?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span></h3>

              <span class="resign-filter-check">
                <label class="control-label">Status: </label>
                <select class="multiselect-select-all" multiple name="resignation_status_filter[]" id="resignation_status_filter">
                 <!-- <option value="" disabled="disabled">Choose Status</option> -->
                 <?php 
                 $selected_filter_group = array(1,3);
                 $resignation_status_list = $this->config->item("resignation_status");
                  if($resignation_status_list){
                    foreach ($resignation_status_list as $key => $row){
                      $price[$key] = $row['value'];
                    }
                    array_multisort($price, SORT_ASC, $resignation_status_list);
                  }
                 foreach ($resignation_status_list as $key => $value) {?>
                  <option value="<?=$value['key']?>" <?php echo ((isset($selected_filter_group) && count($selected_filter_group) > 0 && in_array($value['key'], $selected_filter_group)) ? "selected='selected'" : ""); ?> ><?=$value['value']?></option>
                  <?php }?>
                </select>
              </span>
        </div>
        <?php if($is_update){ ?>
        <div class="heading-elements">
            <div class="heading-btn-group resign-backbtn-contain">
            </div>
            <div class="without_noticebtn-contain">
              <a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='laid_off_btn'><b><i class='icon-plus3'></i></b> Laid Off</a>
              <a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='without_notice_btn'><b><i class='icon-plus3'></i></b> Left Without Notice</a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row form-horizontal">
    <div class="approve-list-contain">
    </div>
    <div class="panel-body resignation-panel-body">
        <div class="resign-approve-form-contain">
        </div>
        <div class="wizards-step-contain">
        </div>
        <div class="without-notice-contain"> 
        </div>
        <div class="laid-off-contain"> 
        </div>
    </div>
</div>
<!-- for datatable code -->
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
$( document ).ready(function() {
  var is_update = "<?php echo $is_update; ?>";
    var approve_back_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled res-btn' id='approve_resig_btn'><b><i class='icon-arrow-left15'></i></b> Back To List</a>";
    var without_notice_btn_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='without_notice_btn'><b><i class='icon-plus3'></i></b> Left Without Notice</a>";
    var laid_off_btn_list = "<a href='javascript:void(0);' class='btn theme-bg-color btn-labeled' id='laid_off_btn'><b><i class='icon-plus3'></i></b> Laid Off</a>";

    var resign_approver = allow_emp_resign = emp_edit = true;
    var load_resign_form = "<?php echo $resignation_form_url; ?>"
    var uacc_id = "<?php echo $current_user_id;  ?>";   
    //clear_resign_div();
    $.when( clear_resign_div() ).done(function() {
      waitingDialog.show('Please Wait...');
      var resign_get_para = "approve_resig_btn_click";
      var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
      $(".approve-list-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
    });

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

    //on click approve button click by approver
    $('body').on('click', '#approve_resig_btn', function(){
      let url = "<?php echo $cnt["url"]; ?>";
       $(this).remove();
        //clear_resign_div();
        $.when( clear_resign_div() ).done(function() {
          waitingDialog.show('Please Wait...');
          $(".resignation-app-title").empty();
          $(".resignation-app-title").text("Resignation");
          $(".resign-filter-check").css("display", "");
          $(".without_noticebtn-contain").css("display", "");
          $(".without_noticebtn-contain").empty();
          $(".without_noticebtn-contain").prepend(without_notice_btn_list);
          $(".without_noticebtn-contain").prepend(laid_off_btn_list);
          $("#laid_off_btn").css("margin-right", "4px");
          var resign_get_para = "approve_resig_btn_click";
          var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id}
          $(".approve-list-contain").load(load_resign_form, {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
          window.location.href = url;
        });
    });

    //Click on Left without notice button
    $('body').on('click', '#without_notice_btn', function(){
       $(this).remove();
       $(".resign-filter-check").css("display", "none");
       $(".without_noticebtn-contain").css("display", "none");
       //clear_resign_div();
        $.when( clear_resign_div() ).done(function() {
           waitingDialog.show('Please Wait...');
           $(".resignation-app-title").empty();
           $(".resignation-app-title").text("Left Without Notice");
           $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
           $(".resign-backbtn-contain").append(approve_back_list);
           $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>Resignation Approve/Reject Form</h3>");
           var resign_get_para = "left_without_notice_wizards";
           var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
           $(".without-notice-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
        });
    });

    //Click on Laid off button
    $('body').on('click', '#laid_off_btn', function(){
       $(this).remove();
       $(".resign-filter-check").css("display", "none");
       $(".without_noticebtn-contain").css("display", "none");
        $.when( clear_resign_div() ).done(function() {
           waitingDialog.show('Please Wait...');
           $(".resignation-app-title").empty();
           $(".resignation-app-title").text("Laid Off");
           $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
           $(".resign-backbtn-contain").append(approve_back_list);
           $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>Resignation Approve/Reject Form</h3>");
           var resign_get_para = "laid_off_wizards";
           var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
           $(".laid-off-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
        });
    });
     
   //On click on resignation list redirect on specific user step wizards
   if(is_update){
     $('body').on('click', '.resign-approve-user-list-tr', function() {
       $this = $(this);
       var resign_id =  $this.closest('.resign-approve-user-list-tr').find('.resign_user_td').attr('resign-id');
       var uacc_id =  $this.closest('.resign-approve-user-list-tr').find('.resign_user_td').attr('data-id');
       var redirect_data_status =  $this.closest('.resign-approve-user-list-tr').find('.resign_user_td').attr('redirect-data-status');
       var user_full_name = $this.closest('.resign-approve-user-list-tr').find('.resign_user_td').text();

        if(resign_id && uacc_id && resign_approver){
          $(".resign-filter-check").css("display", "none");
          $(".without_noticebtn-contain").css("display", "none");
          
          if(redirect_data_status == 2){
             //clear_resign_div();
              $.when( clear_resign_div() ).done(function() {
                $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>"+user_full_name+"</h3>");
                $(".resignation-app-title").empty();
                $(".resignation-app-title").append("Resignation - "+user_full_name);
                 waitingDialog.show('Please Wait...');
                $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
                $(".res-btn-contain").append(approve_back_list);
                $(".resign-backbtn-contain").append(approve_back_list);
                var resign_get_para = "display_wizards_steps";
                var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
                $(".wizards-step-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
              });
          }else if(redirect_data_status == 3 || redirect_data_status == 4){
              if(redirect_data_status == 3){
                var resign_para_passing = "left_without_notice_wizards";
              }else{
                var resign_para_passing = "laid_off_wizards";
              }

              $.when( clear_resign_div() ).done(function() {
                $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>"+user_full_name+"</h3>");
                $(".resignation-app-title").empty();
                $(".resignation-app-title").append("Resignation - "+user_full_name);
                 waitingDialog.show('Please Wait...');
                $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
                $(".res-btn-contain").append(approve_back_list);
                $(".resign-backbtn-contain").append(approve_back_list);
                var resign_get_para = resign_para_passing;
                var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
                $(".without-notice-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
              });
          }else if(redirect_data_status == 1){
             //clear_resign_div();
            $.when( clear_resign_div() ).done(function() {
              waitingDialog.show('Please Wait...');
              $(".resignation-app-title").empty();
              $(".resignation-app-title").append("Resignation - "+user_full_name);
              $(".res-heading-btn").css("border-bottom", "1px solid #ddd");
              $(".res-btn-contain").append(approve_back_list);
              $(".resign-backbtn-contain").append(approve_back_list);
              $(".res-btn-contain").prepend("<h3 class='resign-page-title-text text-semibold'>Resignation Approve/Reject Form</h3>");
              var resign_get_para = "disp_approve_resign_form";
              var pass_para = {'resign_get_para': resign_get_para,'resign_approver': resign_approver,'allow_emp_resign':allow_emp_resign,'emp_edit':emp_edit,'user_id': uacc_id, 'resign_id': resign_id}
              $(".resign-approve-form-contain").load("<?php echo $resignation_form_url; ?>", {'resign_data_pass':pass_para}, function(data, status, jqXGR) { waitingDialog.hide(); });
            }); 
          }else{
            return false;
          }
        }  
     });
    } 
});
</script>
<!-- /for datatable code -->