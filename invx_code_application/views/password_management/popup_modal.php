<?php
$cnt_settings = array();
$cnt = NULL;
$cnt_child = NULL;
$is_cnt_settings = FALSE;
$add_password_permission = $update_password_permission = FALSE;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    $cnt_settings = $output_data["cnt_settings"];
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $is_cnt_settings = TRUE;

    $get_all_password_permission = $cnt_child["cnt_24_6"];
    if($this->auth->is_privileged($get_all_password_permission["privilege_key"], $this->load->get_var("can_add")) ){
        $add_password_permission = true;
    }
    if($this->auth->is_privileged($get_all_password_permission["privilege_key"], $this->load->get_var("can_update")) ){
        $update_password_permission = true;
    }

}

$is_admin = $this->auth->is_admin();
$pass_base_url = $output_data['cnt_settings']['cnt']['url'];
$pass_get_data_url = $pass_base_url.'get_pass_detail/';
$get_password_value = $pass_base_url.'get_password_value/';
$get_modal_info = $pass_base_url.'info_model/';
$get_shared_info = $pass_base_url.'shared_info/';
$edit_view_detail = $pass_base_url.'edit_view_detail/';
$shared_view_detail = $pass_base_url.'shared_view_detail/';
$post_link = $pass_base_url."post/";
$put_link = $pass_base_url."put/";
$delete_link = $pass_base_url.'delete/';
$assign_user_url = $pass_base_url.'get_assigned_users/';
$delete_assign_url = $pass_base_url.'delete_assigned_password/';
$user_image_url = $prof_url = base_url() . $this->config->item("profile_path");
$default_user_image = base_url()."assets/images/pass_user.png";
$default_group_image = base_url()."assets/images/pass_group.png";
$password_share_permission_status = $this->config->item("password_share_status");
$is_owner = $password_share_permission_status['is_owner'];
$can_read = $password_share_permission_status['can_read'];
$can_update = $password_share_permission_status['can_update'];

//For Send Email
$password_send_email = base_url() . "password/password_email";
$group_base_url = base_url()."password/share/";
$search_username_group = $group_base_url."search_username_group/";

//Get current user details
$current_user_id = $current_user_data['uacc_id'];
$current_user_first_name = $current_user_data['first_name'];
$current_user_last_name = $current_user_data['last_name'];
$current_user_email = $current_user_data['uacc_email'];
?>

<style type="text/css">
  #select2-uacc_user_account-results .select2-results__option[aria-selected=true],
    #select2-type-results .select2-results__option[aria-selected=true]{
        color: #fff !important;
    }
    .cke_top{
       padding: 6px 5px 2px !important;
    }
    /*.shared-userlist-table > tbody > tr > td, .shared-userlist-table > tfoot > tr > td {
       padding: 1px 0px 3px 4px;
    }
    .shared-grouplist-table > tbody > tr > td, .shared-grouplist-table > tfoot > tr > td {
       padding: 4px 4px 4px 8px;
    }*/
    .shared-view-link, .shared-close-view-link{
        color: #007bffdb;
        text-decoration: underline;
        margin-left: 7px;
    }
    .display-share-list-body{
        padding: 0 !important;
        min-height: 35px;
        max-height: calc(23vh - 20px);
        overflow-y: auto;
    }
    .dis-shared-user-list{
        padding-left: 0px;
        padding-right: 5px;
        margin-bottom: -10px !important;
    }
    .dis-shared-group-list{
        padding-right: 0px;
        padding-left: 2px;
        margin-bottom: -10px !important;
    }
    .scrollit-des{
        max-height: 150px;
        overflow-y: auto;
    }
    /*.div-his-tbl{
        max-height: 200px;
        overflow: auto;
    }*/
   
    /*.display-share-list-body{
        max-height: calc(30vh - 20px);
        overflow-y: auto;
        padding: 0px !important;
        min-height: 46px;
        margin-bottom: 3px;
    }*/
    /*.dis-group-panel-height{
        margin-bottom: 5px; 
    }*/
</style>

<div id="loading" style="display: none;"> </div>
<!--Create password popup modal-->
<div class="modal fade modal_password_cre" role="dialog" id="pass_create_modal">
    <div class="modal-dialog create-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title modal-password-title text-bold">Create Password</h4></center>
            </div>
            <hr>
            <div class="modal-body create-pass-modal-bodys">
                <form id="form_modal_create_pass" method="post" class="form-horizontal create-password-frm" action="<?php //echo $pass_base_url."post/" ?>" autocomplete="off" >

                  <?php if($add_password_permission){ ?>

                    <div class="form-group col-xs-12 col-md-12" id="create_pass_other_div">
                        <label class="control-label text-bold col-lg-5 col-md-5 col-sm-5 col-xs-12" style="padding-left: 0px;" for="leav_primary_type">Create for other user</label>
                        <!-- <div class="clearfix"></div> -->
                          <label class="switch col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="checkbox" name="create_pass_other" id="create_pass_other" value="1">
                            <span class="slider round"></span>
                          </label>
                    </div>


                    <div class="form-group col-xs-12 col-md-12 user_account_div" id="user_account_div" style="display: none;">
                        <label for="name" class="control-label text-bold">User Account<span class="require-sym">*</span> </label>
                        <select class="select" name="uacc_user_account" id="uacc_user_account"  data-placeholder="Select User Account">
                                <?php
                                  $get_user_active_short_list = get_password_user_active_list();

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
                                      echo "<option value='' >Select User</option>";
                                    }
                                ?>
                        </select>
                        <?php echo form_error('uacc_user_account'); ?>
                    </div>
                  <?php }  ?>  

                    <div class="form-group col-xs-12 col-md-12">
                        <label for="name" class="control-label text-bold">Name<span class="require-sym">*</span> </label>
                        <input type="text" name="name" class="form-control" id="name1">
                        <?php echo form_error('name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="url" class="control-label text-bold">URL<span class="require-sym">*</span></label>
                        <input type="text" name="url" class="form-control" id="url1">
                        <?php echo form_error('url'); ?>
                    </div>
                    <input id="user1" style="display:none" type="text" name="user">
                    <input id="pas1" style="display:none" type="password" name="pas">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="user_name" class="control-label text-bold">Username<span class="require-sym">*</span></label>
                        <input type="text" name="user_name" autofill="off" autocomplete="off" class="form-control" id="user_name1">
                        <?php echo form_error('user_name'); ?>
                    </div>
                     <div class="form-group col-xs-12 col-md-12">
                        <label for="password" class="control-label text-bold">Password<span class="require-sym">*</span></label>
                        <div class="input-group pass-input-cls">
                            <input type="password" name="password" autofill="off" autocomplete="off" class="form-control cre-pass" id="password1">
                            <span class="input-group-btn">
                            <button class="btn btn-default reveal" type="button"><i id="password_toggle" title="View password" class="glyphicon glyphicon-eye-close"></i></button>
                            <button class="btn btn-default reveal" type="button"><i id="pass_generate_icon" title="Generate new password" onclick="$('.cre-pass').val(generateRandomPass());" class="icon-magic-wand"></i></button>
                        </span>
                        </div>
                        <?php echo form_error('password'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12" id="group_password_permission_div" style="display: none;">
                      <label for='is_group_permission' class='control-label text-bold'>Permission<span class='require-sym'>*</span> </label>
                      <select disabled autofill='off' autocomplete='off' id='is_group_permission' name='is_group_permission' class='form-control'><option value='2'>can read</option><option value='3'>can update</option></select>
                        <?php echo form_error('is_group_permission'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="description" class="control-label text-bold">Description</label>
                        <textarea name="description" id="description1" class="form-control ck-pass-edit" rows="10"></textarea>
                        <!-- <textarea class="form-control" name="description" id="description1"></textarea> -->
                    </div>    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="create_password_submit" name="create_password_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="crt-pass-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->


<!-- Create group password modal start -->
<div class="modal fade modal_password_cre_group" role="dialog" id="group_pass_create_modal">
    <div class="modal-dialog create-group-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal"
                    aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title modal-password-title text-bold">Create Password</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body">
                <div class="group_password_div">
                        <form id="form_modal_create_pass_group" method="post" class="form-horizontal create-password-frm-group" action="<?php //echo $pass_base_url."post/" ?>" autocomplete="off">
                            <div class="group_password_div">
                              <div class="group_password_form">
                                <div class="form-group col-xs-12 col-md-12">
                                    <label for="name" class="control-label text-bold">Name<span class="require-sym">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control" id="name1">
                                    <?php echo form_error('name'); ?>
                                </div>
                                <div class="form-group col-xs-12 col-md-12">
                                    <label for="url" class="control-label text-bold">URL<span
                                            class="require-sym">*</span></label>
                                    <input type="text" name="url" class="form-control" id="url1">
                                    <?php echo form_error('url'); ?>
                                </div>
                                <input id="user1" style="display:none" type="text" name="user">
                                <input id="pas1" style="display:none" type="password" name="pas">
                                <input type='hidden' name='share_user_id[]' id='share_user_id' value=''>
                                <input type='hidden' name='check_user_name[]' id='check_user_name' value=''>
                                <div class="form-group col-xs-12 col-md-12">
                                    <label for="user_name" class="control-label text-bold">Username<span
                                            class="require-sym">*</span></label>
                                    <input type="text" name="user_name" autofill="off" autocomplete="off"
                                        class="form-control" id="user_name1">
                                    <?php echo form_error('user_name'); ?>
                                </div>

                                <div class="form-group col-xs-12 col-md-12">
                                    <label for="password" class="control-label text-bold">Password<span
                                            class="require-sym">*</span></label>
                                    <div class="input-group pass-input-cls">
                                        <input type="password" name="password" autofill="off" autocomplete="off"
                                            class="form-control cre-pass" id="password2">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default reveal" type="button"><i id="password_toggle2"
                                                    title="View password"
                                                    class="glyphicon glyphicon-eye-close"></i></button>
                                            <button class="btn btn-default reveal" type="button"><i id="pass_generate_icon"
                                                    title="Generate new password"
                                                    onclick="$('.cre-pass').val(generateRandomPass());"
                                                    class="icon-magic-wand"></i></button>
                                        </span>
                                    </div>
                                    <?php echo form_error('password'); ?>
                                </div>

                              <!-- <div class="form-group col-xs-12 col-md-12" id="group_password_permission_div">
                                    <label for='is_group_permission' class='control-label text-bold'>Permission<span
                                            class='require-sym'>*</span> </label>
                                    <select disabled autofill='off' autocomplete='off' id='is_group_permission'
                                        name='is_group_permission' class='form-control'>
                                        <option value='2'>can read</option>
                                        <option value='3'>can update</option>
                                    </select>
                                    <?php echo form_error('is_group_permission'); ?>
                              </div> -->
                              </div>
                              <div class="form-group share-user-list-create">
                                  <div class="form-group share-user-list">
                                      <div class="panel panel-white panel-height group-panel-height">
                                          <div class="panel-heading group-members-heading">
                                              <h6 class="panel-title text-bold">Users</h6>
                                          </div>
                                          <div class="panel-body create-share-list-body">
                                              <table class="table share_table_list_username">
                                                  <tbody>
                                                    
                                                  </tbody>
                                              </table>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                            </div>
                            <div class="">
                              <div class="form-group col-xs-12 col-md-12 group_password_description">
                                  <label for="description" class="control-label text-bold">Description</label>
                                  <textarea name="description" id="description2" class="form-control ck-pass-edit"
                                      rows="10"></textarea>
                                  <!-- <textarea class="form-control" name="description" id="description1"></textarea> -->
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                                  <button type="submit" class="btn btn-success" id="create_password_group_submit"
                                      name="create_password_group_submit">
                                      <i style="display:none;" class="icon-spinner4 spinner position-left"
                                          id="crt-pass-btn-loader">
                                      </i>Save</button>
                              </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Create group password modal end  -->

<!--Edit password popup modal-->
<div class="modal fade" role="dialog" id="pass_edit_modal">
    <div class="modal-dialog edit-pass-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title text-bold">Edit Password</h4></center>
            </div>
            <hr>
            <div class="modal-body edit-pass-modal-body">
                <form id="form_modal_edit_pass" method="post" class="form-horizontal edit-password-frm" action="<?php //echo $pass_base_url."put/" ?>" autocomplete="off" >
                <?php if($update_password_permission){ ?>
                    <div class="form-group col-xs-12 col-md-12 user_account_div" id="user_account_div" style="display: none11;">
                        <label for="name" class="control-label text-bold">User Account<span class="require-sym">*</span> </label>
                        <select class="select" name="uacc_user_account" id="uacc_user_account"  data-placeholder="Select User Account">
                                <?php
                                  $get_user_active_short_list = get_password_user_active_list();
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
                                      echo "<option value='' >Select User</option>";
                                    }
                                ?>
                            </select>
                        <?php echo form_error('uacc_user_account'); ?>
                    </div>
                    <?php } ?>
                    <input type="hidden" name="pass_id_val" class="form-control" id="pass_id_val">
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="name" class="control-label text-bold">Name<span class="require-sym">*</span> </label>
                        <input type="text" name="name" class="form-control" id="name">
                        <?php echo form_error('name'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="url" class="control-label text-bold">URL<span class="require-sym">*</span></label>
                        <input type="text" name="url" class="form-control" id="url">
                        <?php echo form_error('url'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                      <input id="user" style="display:none" type="text" name="user">
                      <input id="pas" style="display:none" type="password" name="pas">
                        <label for="user_name" class="control-label text-bold">Username<span class="require-sym">*</span></label>
                        <input type="text" name="user_name" class="form-control" id="user_name" autofill="off" autocomplete="off">
                        <?php echo form_error('user_name'); ?>
                    </div>
                     <div class="form-group col-xs-12 col-md-12">
                        <label for="password" class="control-label text-bold">Password<span class="require-sym">*</span></label>
                        <div class="input-group pass-input-cls">
                            <input type="password" disabled name="password" class="form-control edit-pass" autofill="off" autocomplete="off" id="password">
                            <span class="input-group-btn">
                            <button class="btn btn-default reveal" type="button"><i id="ed_pass_toggle" title="View Password" class="glyphicon glyphicon-eye-close"></i></button>
                            <button class="btn btn-default lock-pass" type="button"><i id="icon-pass-lock" title="Unlock Password" class="icon-lock2"></i></button>
                            <button class="btn btn-default reveal" type="button"><i title="Generate new password" id="pass_generate_icon" class="icon-magic-wand edi-mag-icon"></i></button>
                        </span>
                        </div>
                        <span class="pass-gen-error"></span>
                        <?php echo form_error('password'); ?>
                    </div>
                    <div class="form-group col-xs-12 col-md-12">
                        <label for="description" class="control-label text-bold">Description</label>
                        <textarea name="description" id="description" class="form-control ck-pass-edit" rows="10"></textarea>
                        <!-- <textarea class="form-control" name="description" id="description"></textarea> -->
                    </div>   
                    <?php
                          $get_shared_data = get_assign_user_id($current_user_data['uacc_id']);
                          $assign_me = $this->config->item('password_list_type')['assign_me'];
                          $favourite = $this->config->item('password_list_type')['favourite'];
                          if(!empty($get_shared_data)){?>
                            <input type="text" name="assign_me" id="assign_me" value ="" hidden> <!-- Hidden field to store assign pera -->
                            <input type="text" name="favorites_flag" id="favorites_flag" value ="<?php echo $favourite; ?>" hidden> <!-- Hidden field to store assign pera -->
                          <?php }
                    ?> 
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger downbtn" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="edit_password_submit" name="edit_password_submit"><i style="display:none;" class="icon-spinner4 spinner position-left" id="edit-pass-btn-loader"></i>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->

<!--Info password popup modal-->
<div class="modal fade" role="dialog" id="pass_info_modal">
    <div class="modal-dialog info-dialog">
        <div class="modal-content">
            <div class="modal-header infor-modal-header">
              <button type="button" class="close info-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-bold info-modal-title"></h4>
            </div>
            <div class="modal-body infor-modal-body">
                
              <div class="panel panel-white infor-panel inf-panel">
                  <div class="panel-heading infor-heading info-click">
                    <h4 class="text-semibold panel-title info-pass-title">
                      Information
                    </h4>
                    <div class="heading-elements">
                      <ul class="icons-list info-icons-list">
                        <li><a class="infor-tab-link" data-action="collapse"></a></li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body info-information-body" id="info-information-body">

                    <div class="form-group" id='username'>
                      <span class="info-label">Username:</span>
                      <a class="info-value copy-text" data-type="Username"></a>
                      <span class="copy-ori-val" id="copy-ori-uname" style="display: none;"></span>
                    </div>
                    <div class="form-group" id='password'>
                      <span class="info-label">Password:</span>
                      <span class="info-value"></span>    
                    </div>
                    <div class="form-group" id='url'>
                      <span class="info-label">URL:</span>
                      <a class="info-value copy-text" data-type="Url"></a>
                      <span class="copy-ori-val" id="copy-ori-url" style="display: none;"></span>
                    </div>
                    <div class="form-group" id='created'>
                      <span class="info-label">Created:</span>
                      <span class="info-value"></span>    
                    </div>
                    <div class="form-group" id='created-by'>
                      <span class="info-label">Created by:</span>
                      <span class="info-value"></span>    
                    </div>
                    <div class="form-group" id='modified'>
                      <span class="info-label">Last modified:</span>
                      <span class="info-value"></span>    
                    </div>
                    <div class="form-group" id='modified-by'>
                      <span class="info-label">Modified by:</span>
                      <span class="info-value"></span>    
                    </div>
                    <div class="form-group" id='shared-by'>
                      <!-- <span class="info-label">Shared by</span>
                      <span class="info-value"></span> -->    
                    </div>

                  </div>
                </div>

                <div class="panel panel-white infor-panel des-panel panel-collapsed">
                  <div class="panel-heading infor-heading des-click">
                    <h4 class="text-semibold panel-title info-pass-title">
                      Description
                    </h4>
                    <div class="heading-elements">
                      <ul class="icons-list info-icons-list">
                        <li><a class="desc-tab-link" data-action="collapse"></a></li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body info-description-body">
                     
                  </div>
                </div>

                <div class="panel panel-white infor-panel share-with-panel panel-collapsed">
                  <div class="panel-heading infor-heading shared-click">
                    <h4 class="text-semibold panel-title info-pass-title">
                      Shared With
                    </h4>
                    <div class="heading-elements">
                      <ul class="icons-list info-icons-list">
                        <li><a class="share-tab-link" data-action="collapse"></a></li>
                      </ul>
                    </div>
                  </div>
                    <!-- <div class='spinner-group shared-loader text-center' style='display: none;'><i class='icon-spinner9 spinner position-left'></i>   Please Wait...</div> -->
                  <div class="panel-body body-share-with-info shared-spinner-dark-6" id="shared-spinner-dark-6"></div>
                </div>
            <?php  if($is_admin){ ?>    
                <div class="panel panel-white infor-panel history-panel panel-collapsed">
                  <div class="panel-heading infor-heading history-heading history-click">
                    <h4 class="text-semibold panel-title info-pass-title">
                      History
                    </h4>
                    <div class="heading-elements">
                      <ul class="icons-list info-icons-list">
                        <li><a class="history-tab-link" data-action="collapse"></a></li>
                      </ul>
                    </div>
                  </div>
                  <!-- <div class='history-loader text-center' style='display: none;'><i class='icon-spinner9 spinner position-left'></i>   Please Wait...</div> -->
                  <div id="loading-history" style="display: none;"> </div>
                  <div class="panel-body body-history-info spinner-dark-6" id="spinner-dark-6">
                     
                  </div>
                </div> <?php  } ?>

            </div>
        </div>
    </div>
</div> <!--End create password popup modal-->

<!-- Delete password modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="pass_delete_modal">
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
                <p>Are you sure you want to remove password ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success confirm"><i style="display:none;" class="icon-spinner4 spinner position-left delete-pass-btn-loader" id="delete-pass-btn-loader"></i>Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- modal to the check assign users  -->
<div class="modal fade" tabindex="-1" role="dialog" id="assign_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Check Assigned Password Users</h4>
            </div>
            <div class="modal-body">
              <label for="from_user_account">From User :</label>
            <select class="select" name="from_user_account" id="from_user_account"  data-placeholder="Select User Account">
            <?php
                $get_shared_data = get_assign_user_id();
                  if (isset($get_shared_data) && !empty($get_shared_data) && count($get_shared_data) > 0) {
                      $user_group = set_value('assign_with_me');
                      echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select User</option>";
                      $get_shared_data = msort($get_shared_data, 'created_by_username');
                      foreach ($get_shared_data as $key => $value) {
                          echo "<option data-type='1' " . ((isset($user_group) && intval($user_group) == intval($value['resign_uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['resign_uacc_id'] . "'>" . strval($value['created_by_username']) . " </option>";
                      }
                  } else {
                      echo "<option value='' >Select User</option>";
                  }
              ?>
            </select>
            <div class="clearfix"></div>
                <!-- table for the to users -->
                <div class="form-group col-xs-6 col-md-12 share-user-list assigned_password_list">
                      <div class="panel panel-white panel-height group-panel-height">    
                          <div class="panel-heading group-members-heading">
                              <h6 class="panel-title text-bold">To Users:</h6>
                          </div>
                          <div class="panel-body create-share-list-body">
                            <table class="table assigned_table_list_username">
                              <!-- <tbody>
                                <tr>
                                  <td>
                                    <span class="text-bold owner_label_name">Kajol Mehta</span>
                                    <br>kajol11@yopmail.com
                                  </td>
                                </tr>
                              </tbody> -->
                            </table>
                          </div>
                      </div>    
                  </div>
                  <div class="clearfix"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success assign"><i style="display:none;" class="icon-spinner4 spinner position-left" id="assign-pass-btn-loader"></i>Submit</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- script for password toggle-->
<?php /* ?><script src="<?php echo base_url() . 'assets/js/password.js';?>"></script><?php */ ?>
<script src="<?php echo base_url() . 'assets/js/jquery.disable-autofill.js';?>"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
$('input[autofill="off"]').disableAutofill();

// Initialize Select2 for user account dropdown
$('.select').select2({
    width: '100%',
    allowClear: true,
    minimumInputLength: 0
});

var copy_text_val = null;
var lock_val = null;
var password_id = null;
var is_admin;
is_admin = "<?php echo $is_admin ?>";  
var get_password_value = "<?php echo $get_password_value; ?>";
var pass_base_url = "<?php echo $pass_base_url; ?>";

//current user record display
var current_user_id = "<?php echo $current_user_id; ?>";
var current_user_first_name = "<?php echo $current_user_first_name; ?>";
var current_user_last_name = "<?php echo $current_user_last_name; ?>";
var current_user_email = "<?php echo $current_user_email; ?>";

$(function(){
  $('#password_toggle').click(function(){
      if($(this).hasClass('glyphicon-eye-close')){ 
        $(this).removeClass('glyphicon-eye-close');
        $(this).addClass('glyphicon-eye-open');
        $('#form_modal_create_pass #password1').attr('type','text');
      }else{
        $(this).removeClass('glyphicon-eye-open');
        $(this).addClass('glyphicon-eye-close');
        $('#form_modal_create_pass #password1').attr('type','password');
      }
    });
});

$(function(){
  $('#password_toggle2').click(function(){
      if($(this).hasClass('glyphicon-eye-close')){ 
        $(this).removeClass('glyphicon-eye-close');
        $(this).addClass('glyphicon-eye-open');
        $('#form_modal_create_pass_group #password2').attr('type','text');
      }else{
        $(this).removeClass('glyphicon-eye-open');
        $(this).addClass('glyphicon-eye-close');
        $('#form_modal_create_pass_group #password2').attr('type','password');
      }
    });
});

$(function(){
  $('#ed_pass_toggle').click(function(){
        if($(this).hasClass('glyphicon-eye-close')){ 
          $(this).removeClass('glyphicon-eye-close');
          $(this).addClass('glyphicon-eye-open');
          $('#form_modal_edit_pass #password').attr('type','text');
        }else{
          $(this).removeClass('glyphicon-eye-open');
          $(this).addClass('glyphicon-eye-close');
          $('#form_modal_edit_pass #password').attr('type','password');
        }
    });
});

//Lock-unlock password icon change
$('#icon-pass-lock').on('click', function(){
    if($(this).hasClass('icon-lock2')){ 
      $(this).removeClass('icon-lock2');
      $(this).addClass('icon-unlocked2');
      $('#form_modal_edit_pass #password').val('');
      $('#form_modal_edit_pass #password').attr("disabled", false);
      $('#form_modal_edit_pass #password').attr('type','password');
      $('.pass-gen-error').empty();

       //password field set and display original password
       lock_val = 1;
       ajax_get_password(password_id);

    }else{lock_val = null;
      $(this).removeClass('icon-unlocked2');
      $(this).addClass('icon-lock2');
      $('#form_modal_edit_pass #password').val('');
      $('#form_modal_edit_pass #password').attr("disabled", true);
      $('#ed_pass_toggle').removeClass('glyphicon-eye-open');
      $('#ed_pass_toggle').addClass('glyphicon-eye-close');
      
    }
});

//close popup modal and remove class
$(document).on('hidden.bs.modal', '#pass_edit_modal, #share_password_modal, #pass_info_modal, #group_edit_modal', function (e) {
  $("#body").removeClass("modal-open-custom");
});

/*$(document).on('show.bs.modal', '#pass_edit_modal, #share_password_modal, #pass_info_modal', function (e) {
  $("#body").css("padding-right", "0px");
});*/

//after loader load, when close modal then run script
$(document).on('show.bs.modal', '#pass_edit_modal, #share_password_modal, #pass_info_modal', function (e) {
  $("#body").css("padding-right", "0px");
});


//Create password on modal open clear all fields
$(document).on('show.bs.modal', '#pass_create_modal', function (e) {
  $(".group_id_create_pass").remove();
  $('#form_modal_create_pass #password1').attr('type','password');
  $(this).find('form')[0].reset();
  clear_form();
  // Re-initialize Select2 for the modal
  $('#pass_create_modal .select').select2({
    width: '100%',
    allowClear: true,
    minimumInputLength: 0,
    dropdownParent: $('#pass_create_modal')
  });
});

//Create password on modal open clear all fields
$(document).on('show.bs.modal', '#group_pass_create_modal', function (e) {
  $(".group_id_create_pass").remove();
  $('#form_modal_create_pass_group #password2').attr('type','password');
  $(this).find('form')[0].reset();
  clear_form();
  // Re-initialize Select2 for the group modal
  $('#group_pass_create_modal .select').select2({
    width: '100%',
    allowClear: true,
    minimumInputLength: 0,
    dropdownParent: $('#group_pass_create_modal')
  });
});

//checkbox on change display user account textbox
$("#create_pass_other").change(function () {
    if ($(this).prop("checked") == true) {
        $(".user_account_div").slideDown();
    } else {
        $(".user_account_div").slideUp();
        $('#pass_create_modal #uacc_user_account').val('').trigger('change');
        $("#uacc_user_account-error").remove();
    }
});

//Create popup remove form value
function clear_form(){

  $("#pass_create_modal #create_pass_other_div").css("display", "block");
  $("#pass_create_modal #user_account_div").css("display", "none");
  $("#pass_create_modal #create_pass_other").prop("checked", false);
  $('#pass_create_modal #uacc_user_account').trigger('change');
  $("#pass_create_modal #create_pass_other").prop("disabled", false);
  $("#pass_create_modal #uacc_user_account").prop("disabled", false);
  // for group password create field
  $("#group_pass_create_modal #create_pass_other_div").css("display", "block");
  $("#group_pass_create_modal #user_account_div").css("display", "none");
  $("#group_pass_create_modal #create_pass_other").prop("checked", false);
  $('#group_pass_create_modal #uacc_user_account').trigger('change');
  $("#group_pass_create_modal #create_pass_other").prop("disabled", false);
  $("#group_pass_create_modal #uacc_user_account").prop("disabled", false);
  CKEDITOR.instances.description1.setData('');
  CKEDITOR.instances.description2.setData('');

  $(".group_id_create_pass").remove();
  $("#uacc_user_account-error").remove();
  $(".create-password-frm").validate().resetForm();
  $(".create-password-frm-group").validate().resetForm();
  $(".form-control").removeClass("error");
  $('#password_toggle').removeClass('glyphicon-eye-open');
  $('#password_toggle').addClass('glyphicon-eye-close');
  $("#group_password_permission_div").css("display", "none");
  $("#is_group_permission").prop("disabled", true);
}

//when click edit popup remove error message
function edit_form_remove_error(){
  $(".form-control").removeClass("error");
  $('#ed_pass_toggle').removeClass('glyphicon-eye-open');
  $('#ed_pass_toggle').addClass('glyphicon-eye-close');
  $('#icon-pass-lock').removeClass('icon-unlocked2');
  $('#icon-pass-lock').addClass('icon-lock2');
  $('#form_modal_edit_pass #password').val('');
  $('#form_modal_edit_pass #password').attr("disabled", true);
  $('#form_modal_edit_pass #name-error').remove();
  $('#form_modal_edit_pass #url-error').remove();
  $('#form_modal_edit_pass #user_name-error').remove();
  $('#form_modal_edit_pass #password-error').remove();
  $("#uacc_user_account-error").remove();
  $('.pass-gen-error').empty();

  //clear edit group id and permission field
  /*$("#pass_edit_modal #edit_group_password_permission_div").css("display", "none");
  $("#pass_edit_modal #is_group_permission").prop("disabled", true);
  $("#pass_edit_modal #is_group_permission").val('');*/
}

//edit password generator
$('.edi-mag-icon').on('click', function(){
  $('.pass-gen-error').empty();
  if(lock_val == 1){
    $('.edit-pass').val(generateRandomPass());
  }else{
    $('.pass-gen-error').html('Please first unlock password field for generate new password');
    /*$('.pass-gen-error').fadeIn('slow', function(){
       $('.pass-gen-error').delay(5000).fadeOut(); 
    });*/
  }
});

//In view history details when click on unlock button password will remove
$('body').on('click', '.pass-lock-icon', function() {
  var archive_pass_id = $(this).attr("data-pass");
  if (typeof archive_pass_id != "undefined" && archive_pass_id != null) {
    $('#pass-old-view-'+archive_pass_id).html('');
    $('#pass-new-view-'+archive_pass_id).html('');
    $('#pass-old-view-'+archive_pass_id).html("<a class='pass-val-list'></a>");
    $('#pass-new-view-'+archive_pass_id).html("<a class='pass-val-list'></a><i class='icon-lock2 pass-unlock-icon' data-pass='"+archive_pass_id+"'></i>");
    $(".pass-view-tr-"+archive_pass_id).removeClass("bg-find-val");
  }else{
    show_stack('error','Server encounter an error');
  }
});

//In view history click on lock password button and display previous and new password
$('body').on('click', '.pass-unlock-icon', function() {
  $this = $(this);
  var history_pass_id = $this.attr("data-pass");
  if (typeof history_pass_id != "undefined" && history_pass_id != null) {
    var response = get_pre_new_password(history_pass_id);
  }else{
    show_stack('error','Server encounter an error');
  }
});

//Get previous and password value display for view history details
function get_pre_new_password(history_pass_id){
  if (typeof history_pass_id != "undefined" && history_pass_id != null) {
    var url = "<?php echo $edit_view_detail; ?>";
    $.ajax({
      url: url,
      type: "POST",
      data: {history_pass_id: history_pass_id},
      beforeSend: function () {
          $("#loading").show();
      },
      success: function (returnData) {
        if (typeof returnData != "undefined") {
          if (returnData.is_success) {
            if (returnData.is_success && typeof returnData.response != "undefined" && returnData.response != null) {
              var data = returnData.response;
              var pre_password = $.trim(data.previous_password);
              var new_password = $.trim(data.new_password);
              var bg_password = (pre_password != new_password) ? "bg-find-val" : '';

              $('#pass-old-view-'+history_pass_id).text(pre_password);
              $('#pass-new-view-'+history_pass_id).text(new_password);
              $('#pass-new-view-'+history_pass_id).append("<i class='icon-unlocked2 pass-lock-icon' data-pass='"+history_pass_id+"'></i>");
              $('.pass-view-tr-'+history_pass_id).addClass(bg_password);

            }else {
                show_stack('error','Server encounter an error');
            }
          }else{
            show_stack('error',returnData.msg_string);
          }
        }else {
            show_stack('error','Server encounter an error');
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
           show_stack('error','Server encounter an error');
      },
      complete: function () {
        $("#loading").hide();
        $(this).removeAttr("disabled");
      }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
}

//Get password when password field is unlocked
function ajax_get_password(password_id){
  var getAssignMe = $('#assign_me').val(); //get hidden field value
  if(getAssignMe){
    getAssignMe = $('#assign_me').val();
  }else{
    getAssignMe = null;
  }

  if (typeof password_id != "undefined" && password_id != null) {
    var url = "<?php echo $get_password_value; ?>";
    $.ajax({
        url: url,
        type: "POST",
        data: {password_id: password_id, getAssignMe: getAssignMe},
        beforeSend: function () {
            $("#loading").show();
        },
        success: function (returnData) {
          if (typeof returnData != "undefined") {
            if (returnData.is_success) {
              if (returnData.is_success && typeof returnData.response != "undefined" && returnData.response != null) {
                var data = returnData.response;
                $('.edit-pass-modal-body #password').val(data.password);
              }else {
                  show_stack('error','Server encounter an error');
              }
            }else{
              show_stack('error',returnData.msg_string);
            }
          }else {
              show_stack('error','Server encounter an error');
          }
        },
        error: function (xhr, ajaxOptions, thrownError) {
             show_stack('error','Server encounter an error');
        },
        complete: function () {
          $("#loading").hide();
          $(this).removeAttr("disabled");
        }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
}
// Code for displaying group users at the time of create password
var check_user_name_array = [];
$('#group_pass_create_modal').on('shown.bs.modal', function () {
    var url = "<?php echo $search_username_group; ?>";
    $.ajax({
        url: url,
        type: "GET",
        data: { "all_user": true, "get_group_segment": lastSegment },
        success: function (returnData) {
            if (returnData.is_success) {
                var get_items = returnData.items;
                if (get_items && get_items.length > 0) {
                    $('.share_table_list_username').empty();
                    $('.share_table_list_username').append(static_owner_entry);
                    // create array for check_user_id and check_user_name
                    
                    var check_user_id_array = [];
                    get_items.forEach(function (e) {
                        if (e.user_id) {
                            var check_user_id = e.user_id;
                            var check_user_name = e.user_name;
                            var check_user_email = e.user_email;
                            var check_user_permission = e.user_permission;
                            check_user_name_array.push ({
                                  user_id: check_user_id,
                                  user_name: check_user_name,
                                  user_email: check_user_email,
                                  user_permission: check_user_permission
                              });
                            var view_select = "";
                            var insert_select = "";
                            var edit_select = "";
                            if ($.inArray(check_user_id, share_store_users) >= 0) {
                                $.map(share_store_users_data, function (value, key) {
                                    if (value.share_user_id == check_user_id) {
                                        var get_user_permission = value.user_permission;
                                        if (get_user_permission == 2) view_select = "selected='selected'";
                                        else if (get_user_permission == 3) edit_select = "selected='selected'";
                                        else if (get_user_permission == 4) insert_select = "selected='selected'";
                                        $('.share_table_list_username').append(
                                            `<tr data-type='1' data-id='${check_user_id}'><td><span class='text-bold'>${check_user_name}</span><br/>${check_user_email}</td>
                                             <td><select class='form-control share_permission dis_tr_${check_user_id}' name='share_permission'>
                                             
                                             <option value='2' ${view_select}>can read</option>
                                             </select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>`
                                        );
                                    }
                                });
                            } else {
                                var userArray = {
                                    "share_user_id": check_user_id,
                                    "user_name": check_user_name,
                                    "user_email": check_user_email,
                                    "user_permission": 2
                                };
                                share_store_users.push(check_user_id);
                                share_store_users_data.push(userArray);
                                $('.share_table_list_username').append(
                                    `<tr data-type='1' data-id='${check_user_id}'><td><span class='text-bold'>${check_user_name}</span><br/>${check_user_email}</td>
                                     <td><select class='form-control share_permission dis_tr_${check_user_id}' name='share_permission'>
                                     <option value='2'>can read</option>
                                     </select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>`
                                );
                                $('.modal').modal('handleUpdate');
                            }
                        }
                    });
                    $("#check_user_name").val(check_user_name_array);
                    $("#share_user_id").val(check_user_id_array);
                }
            } else {
                show_stack('error', returnData.msg_string);
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error', 'Server encountered an error');
        }
    });
});
//Jquery form validation for create password
$( document ).ready(function() {

  jQuery.validator.addMethod("noSpace", function(value, element) { 
    return value.indexOf(" ") < 0 && value != ""; 
  }, "No space allow in username");

  jQuery.validator.addMethod("noSpaceAllow", function(value, element) { 
    return value.indexOf(" ") < 0 && value != ""; 
  }, "No space allow in password");


  $.validator.addMethod("urlCheck", function (value, element) {
    //var pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
    var pattern = new RegExp('^((https?|s|ftp):\\/\\/)?'+ // protocol
      '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
      '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
      '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
      '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
      '(\\#[-a-z\\d_]*)?$','i'); // fragment locator
     return this.optional(element) || pattern.test(value);
  });

  $(function() {
    $(".create-password-frm").validate({
      rules: {
        uacc_user_account: "required",
        name: "required",
        user_name:{
          required: true,
          noSpace: true,
        },
        password: {
          required: true,
          noSpaceAllow : true,
        },
        url:{
            required: true,
            urlCheck: true,
         },
      },
      messages: {
        uacc_user_account: "Please select user account",
        name: "Please enter name",
        user_name: {
           required: "Please enter user name",
        },
        password:{
          required: "Please enter password",
        },
        url: {
           required: "Please enter url",
           urlCheck: "Please enter valid url",
        },
      },
      errorPlacement: function(error, element) {
        if (element.attr("name") == "password" ){
            error.insertAfter("#form_modal_create_pass .pass-input-cls");
        }else if(element.attr("name") == "uacc_user_account"){
            //error.insertAfter("#form_modal_create_pass #uacc_user_account");
            error.insertAfter(element.next('.select2-container'));
        }else{
            error.insertAfter(element);
        }
      },

      submitHandler: function(form) {
        /*var des_data = CKEDITOR.instances.description1.getData();
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }*/
        CKEDITOR.instances.description1.updateElement();
          $.ajax({
              url: '<?php echo $post_link; ?>',
              type: 'POST',
              data: $(form).serialize(),
              dataType: "json",
              beforeSend: function () {
                  $('#create_password_submit').attr('disabled', 'disabled');
                  $('#crt-pass-btn-loader').show();
              },
              success: function(returnData) {
                  if (returnData.is_success) {
                      $('#pass_create_modal').modal('toggle');
                      show_stack('success',returnData.msg_string);
                      var is_group = $('#form_modal_create_pass #group_id_create_pass').val();
                      if(is_group){
                        setTimeout(function(){location.reload();},2000);
                      }else{
                        setTimeout(function(){window.location.replace(pass_base_url);},2000);
                      }
                  } else {
                      $('#pass_create_modal').modal('toggle');
                      show_stack('error',returnData.msg_string);
                      setTimeout(function(){location.reload();},2000);
                  }
              },
              complete: function () {
                  $("#create_password_submit").removeAttr("disabled");
                  $('#crt-pass-btn-loader').hide();
              }           
          });
      }

    });
  });
  $(function() {
    $(".create-password-frm-group").validate({
      rules: {
        uacc_user_account: "required",
        name: "required",
        user_name:{
          required: true,
          noSpace: true,
        },
        password: {
          required: true,
          noSpaceAllow : true,
        },
        url:{
            required: true,
            urlCheck: true,
         },
      },
      messages: {
        uacc_user_account: "Please select user account",
        name: "Please enter name",
        user_name: {
           required: "Please enter user name",
        },
        password:{
          required: "Please enter password",
        },
        url: {
           required: "Please enter url",
           urlCheck: "Please enter valid url",
        },
      },
      errorPlacement: function(error, element) {
        if (element.attr("name") == "password" ){
            error.insertAfter("#form_modal_create_pass_group .pass-input-cls");
        }else if(element.attr("name") == "uacc_user_account"){
            //error.insertAfter("#form_modal_create_pass #uacc_user_account");
            error.insertAfter(element.next('.select2-container'));
        }else{
            error.insertAfter(element);
        }
      },

      submitHandler: function(form) {
        /*var des_data = CKEDITOR.instances.description1.getData();
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }*/
       //check_user_name_array push in form
       userArrray = JSON.stringify(check_user_name_array);
        CKEDITOR.instances.description2.updateElement();
        $.ajax({
              url: '<?php echo $post_link; ?>',
              type: 'POST',
              data: $(form).serialize() + "&userArrray=" + encodeURIComponent(userArrray),  // Append the userArrray data
              dataType: "json",
              beforeSend: function () {
                  $('#create_password_submit').attr('disabled', 'disabled');
                  $('#crt-pass-btn-loader').show();
              },
              success: function(returnData) {
                  if (returnData.is_success) {
                      $('#pass_create_modal').modal('toggle');
                      show_stack('success',returnData.msg_string);
                      var is_group = $('#form_modal_create_pass #group_id_create_pass').val();
                      if(is_group){
                        setTimeout(function(){location.reload();},2000);
                      }else{
                        setTimeout(function(){window.location.replace(pass_base_url);},2000);
                      }
                  } else {
                      $('#pass_create_modal').modal('toggle');
                      show_stack('error',returnData.msg_string);
                      setTimeout(function(){location.reload();},2000);
                  }
              },
              complete: function () {
                  $("#create_password_submit").removeAttr("disabled");
                  $('#crt-pass-btn-loader').hide();
              }           
          });

      }

    });
  });
}); 

//Jquery form validation for Edit password
$( document ).ready(function() {

  jQuery.validator.addMethod("noSpace", function(value, element) { 
    return value.indexOf(" ") < 0 && value != ""; 
  }, "No space allow in username");

  jQuery.validator.addMethod("noSpaceAllow", function(value, element) { 
    return value.indexOf(" ") < 0 && value != ""; 
  }, "No space allow in password");

  /*$.validator.addMethod("urlCheck", function (value, element) {
    //var pattern = new RegExp('^(https?:\\/\\/)?'+ // protocol
    var pattern = new RegExp('^((https?|s|ftp):\\/\\/)?'+ // protocol
      '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|'+ // domain name
      '((\\d{1,3}\\.){3}\\d{1,3}))'+ // OR ip (v4) address
      '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*'+ // port and path
      '(\\?[;&a-z\\d%_.~+=-]*)?'+ // query string
      '(\\#[-a-z\\d_]*)?$','i'); // fragment locator
     return this.optional(element) || pattern.test(value);
  });*/

  $(function() {
    $(".edit-password-frm").validate({
      rules: {
        uacc_user_account: "required",
        name: "required",
        user_name:{
            required: true,
            noSpace: true,
         },
        url:{
            required: true,
            urlCheck: true,
         },
        password: {
            required: function (element) {
                return lock_val == 1;
            },
            noSpaceAllow :true,
        },
      },
      messages: {
        uacc_user_account: "Please select user account",
        name: "Please enter name",
        user_name: {
           required: "Please enter user name",
        },
        url: {
           required: "Please enter url",
           urlCheck: "Please enter valid url",
        },
        password: {
            required: "Please enter password",
        },
      },
      errorPlacement: function(error, element) {
        if (element.attr("name") == "password" ){
            error.insertAfter("#form_modal_edit_pass .pass-input-cls");
        }else if(element.attr("name") == "uacc_user_account"){
            error.insertAfter(element.next('.select2-container'));
        }else{
            error.insertAfter(element);
        }
      },
      submitHandler: function(form) {
        CKEDITOR.instances.description.updateElement();
          $.ajax({
              url: '<?php echo $put_link; ?>',
              type: 'POST',
              data: $(form).serialize(),
              dataType: "json",
              beforeSend: function () {
                  $('#edit_password_submit').attr('disabled', 'disabled');
                  $('#edit-pass-btn-loader').show();
              },
              success: function(returnData) {
                  if (returnData.is_success) {
                      $('#pass_edit_modal').modal('toggle');
                      show_stack('success',returnData.msg_string);
                      setTimeout(function(){location.reload();},2000);
                            //Send Email  
                            $.ajax({
                                url: "<?php echo $password_send_email; ?>",
                                type: 'POST',
                                async:false,
                            });
                  } else {
                      $('#pass_edit_modal').modal('toggle');
                      show_stack('error',returnData.msg_string);
                      setTimeout(function(){location.reload();},2000);
                  }
              },
              complete: function () {
                  $("#edit_password_submit").removeAttr("disabled");
                  $('#edit-pass-btn-loader').hide();
              }           
          });
      }
    });
  });
});  

//on edit modal get data of specific password id
$('body').on('click', '.edit-pass-list', function() {
  $this = $(this);
  var pass_id = $this.attr("data-id");
  var assign_me = $this.attr("data-pass-key");
  var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list

  if(assign_me == assignMeStatus){
    assign_me = $this.attr("data-pass-key");
    $('#assign_me').val(assign_me);
  }else{
    assign_me = null;
    $('#assign_me').val('');
  }

  edit_form_remove_error();
  if ($.isNumeric(pass_id)) {
    var url = "<?php echo $pass_get_data_url; ?>";
    $.ajax({
        url: url,
        type: "POST",
        data: {pass_id: pass_id, assign_me: assign_me},
        beforeSend: function () {
            waitingDialog.show('Please Wait...');
        },
        success: function (returnData) {
          if (typeof returnData) {
            if (returnData.is_success) {
              if (returnData.is_success && returnData.response) {
                var data = returnData.response;
                password_id = data.id;
                $('.edit-pass-modal-body #pass_id_val').val(data.id);
                $('.edit-pass-modal-body #name').val(data.name);
                $('.edit-pass-modal-body #url').val(data.url);
                $('.edit-pass-modal-body #user_name').val(data.user_name);
                $('.edit-pass-modal-body #uacc_user_account').val(data.uacc_id).trigger("change");;
                CKEDITOR.instances.description.setData(data.description);

                if(data.is_group_id){
                  $('<input>').attr({
                        type: 'hidden',
                        id: 'group_id_edit_pass',
                        class: 'group_id_edit_pass',
                        name: 'group_id',
                        value: data.is_group_id
                    }).appendTo('#form_modal_edit_pass');
                }

                lock_val = null;
                $('#form_modal_edit_pass #password').attr('type','password');
                $("#pass_edit_modal").modal({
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
          }else {
              show_stack('error','Server encounter an error');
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

//open info popup when password listing info button click
$('body').on('click', '.info-pass-list', function() {
  var info_copy_class = "";
  var password_name = $(this).attr("data-name");
  var pass_id = $(this).attr("data-id");
  var share_id = $(this).attr("data-share");
  var password_copy_class =  $(this).closest('.context-menu-one').find('.pa-c-v').attr('class');
  var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list
  var favorites_flag = null;
  favorites_flag = $('#favorites_flag').val();
  if(password_copy_class){
    info_copy_class = "info-pa-c-v";
  }
  if(!share_id){
    share_id = "";
  }

  if(pass_id) {
    var url = "<?php echo $pass_get_data_url; ?>";
    $.ajax({
        url: url,
        type: "POST",
        data: {pass_info_id: pass_id, share_id:share_id, assign_me: assignMeStatus, favorites_flag: favorites_flag},
        beforeSend: function () {
            waitingDialog.show('Please Wait...');
        },
        success: function (returnData) {
          if (typeof returnData) {
              if (returnData.is_success && returnData.response) {
                var name=user_name=url=description=created_by=updated_by=created_date=updated_date=shared_user_by= '';

                var data = returnData.response;
                var password_id = data.id;

                $('#shared-by').html('');

                name = ($.trim(data.name)) ? ($.trim(data.name)) : '';
                user_name = ($.trim(data.user_name)) ? ($.trim(data.user_name)) : '';
                url = ($.trim(data.url)) ? ($.trim(data.url)) : '';
                description = ($.trim(data.description)) ? ($.trim(data.description)) : '';
                created_by = ($.trim(data.uacc_id)) ? ($.trim(data.uacc_id)) : '';
                updated_by = ($.trim(data.updated_by)) ? ($.trim(data.updated_by)) : '';
                created_date = ($.trim(data.created_date)) ? ($.trim(data.created_date)) : '';
                updated_date = ($.trim(data.updated_date)) ? ($.trim(data.updated_date)) : '';
                created_user_by = ($.trim(data.created_user_by)) ? ($.trim(data.created_user_by)) : '';
                updated_user_by = ($.trim(data.updated_user_by)) ? ($.trim(data.updated_user_by)) : '';
                shared_user_by = ($.trim(data.shared_user_by)) ? ($.trim(data.shared_user_by)) : '';

                  if(created_date != null){
                    created_date = moment(created_date).format("DD MMMM YYYY hh:mm A");
                  }
                  if(updated_date != null){
                    updated_date = moment(updated_date).format("DD MMMM YYYY hh:mm A");
                  }

                  if(description != ''){ 
                    $('.info-description-body').html(description);
                  }else{
                    $('.info-description-body').html('There is no description yet');
                  }

                $('.info-modal-title').text(name);
                $('#username #copy-ori-uname').text(user_name);
                var usernameText = add3Dots(user_name,45);
                $('#username .info-value').text(usernameText);
                $('#url #copy-ori-url').text(url);
                var urlText = add3Dots(url,45);
                $('#url .info-value').text(urlText);

                $('#password .info-value').html("<a class='pass-val-list copy-text pass-copy-val "+info_copy_class+"' data-type='Password' data-id='"+password_id+"'></a>");
                $('#created .info-value').text(created_date);
                $('#created-by .info-value').text(created_user_by);
                $('#modified .info-value').text(updated_date);
                $('#modified-by .info-value').text(updated_user_by);
                $('#shared-by .info-value').text(shared_user_by);

                if(shared_user_by){
                  var append_shareby = "<span class='info-label'>Shared by:</span><span class='info-value'>"+shared_user_by+"</span>";
                  $('#shared-by').append(append_shareby);
                }

                $('.info-modal-title').text(password_name);
                $('.body-history-info').html('');
                $('.history-tab-link').attr('data-pass-val', password_id);
                $('.history-click').attr('data-pass-val', password_id);
                $('.share-tab-link').attr('data-pass-val', password_id);
                $('.shared-click').attr('data-pass-val', password_id);

                info_menu_tab_display(); //function call for info tab display same as previous
                
                $("#pass_info_modal").modal({
                    show: true,
                });
                $("#body").addClass("modal-open-custom");
              }else {
                  show_stack('error',returnData.msg_string);
              }
          }else {
              show_stack('error','Server encounter an error');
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

function info_menu_tab_display(){
  //for information tab when modal open
  $(".infor-panel").removeClass("panel-collapsed");
  $(".infor-tab-link").removeClass("rotate-180");
  $(".info-information-body").css("display", "block");

  //for history tab when modal open
  $(".history-panel").removeClass("panel-collapsed");
  $(".history-panel").addClass("panel-collapsed");
  $(".history-tab-link").removeClass("rotate-180");
  $(".history-tab-link").addClass("rotate-180");
  $(".body-history-info").css("display", "none");

  //For description tab when info modal open make tag closed
  $(".des-panel").removeClass("panel-collapsed");
  $(".des-panel").addClass("panel-collapsed");
  $(".desc-tab-link").removeClass("rotate-180");
  $(".desc-tab-link").addClass("rotate-180");
  $(".info-description-body").css("display", "none");

  //For share tab when info modal open make close
  $(".share-with-panel").removeClass("panel-collapsed");
  $(".share-with-panel").addClass("panel-collapsed");
  $(".share-tab-link").removeClass("rotate-180");
  $(".share-tab-link").addClass("rotate-180");
  $(".body-share-with-info").css("display", "none");
  $(".body-share-with-info").empty();
}

//Popup open with ajax get data for info popup box
$('body').on('click', '.history-click', function() {
  $(".history-heading").removeAttr("style");
  var rotate = true;
  var row_click = false;
  $this = $(this);
  var pass_id = $this.attr("data-pass-val");

  if(event.target.nodeName == "A"){
    rotate = $('.history-tab-link').hasClass( "rotate-180" );
  }else{
      if($(".body-history-info").is(":visible")){
          row_click = false;
      } else{
          row_click = true;
      }
  }
  
  if (pass_id ) {
    if(!rotate || row_click){
      var url = "<?php echo $get_modal_info; ?>";
      $.ajax({
          url: url,
          type: "POST",
          data: {pass_id: pass_id},
          beforeSend: function () {
                var dark_6 = $('.spinner-dark-6').parent();
                $(dark_6).block({
                    message: '<i class="icon-spinner9 spinner spin-history"></i>   Please Wait...',
                    overlayCSS: {
                        backgroundColor: '#1B2024',
                        opacity: 0.85,
                        cursor: 'wait'
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'none',
                        color: '#fff',
                    }
                });
          },
          success: function (returnData) {
            if (typeof returnData != "undefined") {
              if (returnData.is_success) {
                if (returnData.response) {

                  var data = returnData.response;
                  var display_history = "";
                  var update_date;
                  var display_date;
                  var edit_view_detail;
                  var shared_view_detail;
                  var is_admin;

                  is_admin = "<?php echo $is_admin ?>";

                  if(data.length > 0){
                      display_history +="<div class='tree'><ul class='tree-ul'>";

                      for(var i=0; i<data.length; i++){
                          update_date = data[i].updated_date;
                          display_date = moment(update_date).format("DD MMMM YYYY hh:mm A");

                          if(is_admin == 1){
                            edit_view_detail = "<a class='edit-view-link' id='view-link-"+data[i].id+"' data-his-id="+data[i].id+">View Details</a><i class='icon-spinner11 spinner position-left view-history-spinner' id='history-spinner-"+data[i].id+"' style='display:none;'></i><div id='loading-view-history' style='display: none;'></div>";

                            shared_view_detail = "<a class='shared-view-link' id='shared-view-link-"+data[i].id+"' data-his-id="+data[i].id+">View Details</a><i class='icon-spinner11 spinner position-left view-history-spinner' id='history-spinner-"+data[i].id+"' style='display:none;'></i><div id='loading-view-history' style='display: none;'></div>";
                          }else{
                            edit_view_detail = "";
                            shared_view_detail = "";
                          }

                          if(data[i].status == 1){

                            display_history +="<li class='text-capitalize li-his-tab'><span><label class='time-his'>"+display_date+"</label><p>Created by <b>"+data[i].update_user_by+"</b></p></span></li>";

                          }else if(data[i].status == 2){

                            display_history +="<li class='li-his-tab'><span><label class='time-his'>"+display_date+"</label><p class='text-capitalize'>Edited by <b>"+data[i].update_user_by+"</b>"+ edit_view_detail +"</p><div class='info-con-div edit-info-"+data[i].id+"'></div></span></li>";

                          }else if(data[i].status == 3){

                            display_history +="<li class='text-capitalize li-his-tab'><span><label class='time-his'>"+display_date+"</label><p>Deleted by <b>"+data[i].update_user_by+"</b></p></span></li>";

                          }else if(data[i].status == 4){

                            display_history +="<li class='li-his-tab'><span><label class='time-his'>"+display_date+"</label><p class='text-capitalize'>Shared by <b>"+data[i].update_user_by+"</b>"+ shared_view_detail +"</p><div class='info-con-div shared-info-"+data[i].id+"'></div></span></li>";
                          }
                      }
                      display_history +="</ul></div>";
                  }

                  $('.body-history-info').html('');
                  $('.body-history-info').html(display_history);
                  
                  $("#pass_info_modal").modal({
                      show: true
                  });
                  //$('.infor-modal-body').animate({ scrollTop: 400 }, 'fast');
                }else {
                    show_stack('error','Server encounter an error');
                }
              }else{
                show_stack('error',returnData.msg_string);
              }
            }else {
                show_stack('error','Server encounter an error');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
               show_stack('error','Server encounter an error');
          },
          complete: function () {
            $('#spinner-dark-6').parent().unblock();
            $('.infor-modal-body').animate({ scrollTop: 400 }, 'fast');
          }
      });
   }
  }else{
      show_stack('error','Server encounter an error');
  }
});

//In info popup modal on click share with tab display shared password data using Ajax
$('body').on('click', '.shared-click', function() {
  var rotate = true;
  var row_click = false;
  var is_owner = "<?php echo $is_owner ?>";
  var can_read = "<?php echo $can_read ?>";
  var can_update = "<?php echo $can_update ?>";
  $this = $(this);
  var pass_id = $this.attr("data-pass-val");
  var div_is_empty = $('.body-share-with-info').is(':empty');
  var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list type
  var favorites_flag = null;
  favorites_flag = $('#favorites_flag').val();

  if(event.target.nodeName == "A"){
    rotate = $('.share-tab-link').hasClass( "rotate-180" );
  }else{
      if($(".body-share-with-info").is(":visible")){
          row_click = false;
      } else{
          row_click = true;
      }
  }

  if (pass_id ) {
    if( (!rotate && div_is_empty) || (row_click && div_is_empty) ){
      var url = "<?php echo $get_shared_info; ?>";
      $.ajax({
          url: url,
          type: "POST",
          data: {pass_id: pass_id, getAssignMe: assignMeStatus, favorites_flag: favorites_flag},
          beforeSend: function () {
              var dark_6 = $('.shared-spinner-dark-6').parent();
                $(dark_6).block({
                    message: '<i class="icon-spinner9 spinner spin-history"></i>   Please Wait...',
                    overlayCSS: {
                        backgroundColor: '#1B2024',
                        opacity: 0.85,
                        cursor: 'wait'
                    },
                    css: {
                        border: 0,
                        padding: 0,
                        backgroundColor: 'none',
                        color: '#fff',
                    }
                });
          },
          success: function (returnData) {
            if (returnData.is_success) {
              var data = returnData.items;
              var dis_shared_data = "";
              var image_path = "";

              if(data.length > 0){             
                   for(var i=0; i<data.length; i++){
                      var email = "";
                      var image_path = "";
                      var share_permission = "";
                      if(data[i].user_email){
                        email = "("+data[i].user_email+")";
                      } 
                      if(data[i].user_id && data[i].user_image){
                        image_path = "<?php echo $user_image_url; ?>"+data[i].user_image;
                      }else if(data[i].user_id && data[i].user_image == null){
                        image_path = "<?php echo $default_user_image; ?>";
                      }else{
                        image_path = "<?php echo $default_group_image; ?>";
                      }

                      if(data[i].password_permission == is_owner){
                        share_permission = "is owner";
                      }else if(data[i].password_permission == can_read){
                        share_permission = "can read";
                      }else if(data[i].password_permission == can_update){
                        share_permission = "can update";
                      }

                      dis_shared_data += "<div class='select2-result-repository clearfix select-user-list'><div class='select2-result-repository__avatar search_img_display'><img class='share_info_image' src='"+image_path+"' /></div><div class='select2-result-repository__meta'><div class=''><span class=''>"+data[i].user_name+" "+email+"</span><br><span>"+share_permission+"</span></div>";
                      dis_shared_data +="</div></div>";
                   }
              }

              $('.body-share-with-info').html('');
              $('.body-share-with-info').html(dis_shared_data);

            }else{
              show_stack('error',returnData.msg_string);
            }

          },
          error: function (xhr, ajaxOptions, thrownError) {
             show_stack('error','Server encounter an error');
          },
          complete: function () {
           $('.shared-spinner-dark-6').parent().unblock();
          }
      });
    }
  }else{
      show_stack('error','Server encounter an error');
  }
});

//click on close view then remove detail table
$('body').on('click', '.close-view-link', function() {
  var archive_id = $(this).attr("data-his-id");
  if (archive_id) {
    $("#view-his-tbl-"+archive_id).fadeOut("slow", function() {
      $(this).remove();
      $('#view-link-'+archive_id).text('View Details');
      $('#view-link-'+archive_id).attr('class', 'edit-view-link');
    });
  }else{
      show_stack('error','Server encounter an error');
  }
});

//click on close on shared history details
$('body').on('click', '.shared-close-view-link', function() {
  var archive_id = $(this).attr("data-his-id");
  if (archive_id) {
    $("#shared-info-div-"+archive_id).fadeOut("slow", function() {
      $(this).remove();
      $('#shared-view-link-'+archive_id).text('View Details');
      $('#shared-view-link-'+archive_id).attr('class', 'shared-view-link');
    });
  }else{
      show_stack('error','Server encounter an error');
  }
});

//Ajax call for view detail admin view data display
$('body').on('click', '.edit-view-link', function() {
  $this = $(this);
  var history_id = $this.attr("data-his-id");

  if (typeof history_id != "undefined" && history_id != null) {
    var url = "<?php echo $edit_view_detail; ?>";
    $.ajax({
      url: url,
      type: "POST",
      data: {history_id:history_id},
      beforeSend: function () {
          $('#view-link-'+history_id).addClass("hi-link-disabled");
          $("#history-spinner-"+history_id).show();
      },
      success: function (returnData) {
        if (returnData != "undefined") {
          if (returnData.is_success) {
            if (returnData.is_success &&  returnData.response ) {
              var data = returnData.response;
              var hist_id = data.id;
              var pre_name = pre_url = pre_uname = pre_password = pre_des =  pre_description = pre_des_html = null;
              var new_name = new_url = new_uname = new_password = new_des = new_description = new_des_html = null;
              var bg_name = bg_url = bg_user_name = bg_des = '';
              var dis_permission = '';

              //trim value
              pre_name = $.trim(data.previous_name);
              pre_url = $.trim(data.previous_url);
              pre_uname = $.trim(data.previous_user_name);
              pre_des = $.trim(data.previous_description);

              new_name = $.trim(data.new_name);
              new_url = $.trim(data.new_url);
              new_uname = $.trim(data.new_user_name);
              new_des = $.trim(data.new_description);

              /*if(data.previous_group_permission || data.new_group_permission){
                var pre_group_permission = data.previous_group_permission;
                var new_group_permission = data.new_group_permission;
                var bg_permi = (pre_group_permission != new_group_permission) ? "bg-find-val" : '';

                var pre_g_permi = (pre_group_permission != 3) ? "Can update" : 'Can read';
                var new_g_permi = (new_group_permission != 3) ? "Can update" : 'Can read';

                var dis_permission = "<tr class='"+bg_permi+"'><td class='his-table-title'>Group Permission</td><td>"+pre_g_permi+"</td><td>"+new_g_permi+"</td></tr>";
              }*/

              //compare fields
              bg_name = (pre_name != new_name) ? "bg-find-val" : '';
              bg_url = (pre_url != new_url) ? "bg-find-val" : '';
              bg_uname = (pre_uname != new_uname) ? "bg-find-val" : '';
              bg_des = (pre_des != new_des) ? "bg-find-val" : '';
              // pre_description = $(pre_des).text();
              // new_description = $(new_des).text();

              //add table value
              //var table = "<table class='table edit-info-tbl' id='view-his-tbl-"+history_id+"'><thead><tr><th class='his-th-field'>Fields</th><th class='his-th-field-old'>Old Values</th><th>New Values</th></tr></thead><tbody></tbody><tr class='"+bg_name+"'><td class='his-table-title'>Name</td><td>"+pre_name+"</td><td>"+new_name+"</td></tr><tr class='"+bg_url+"'><td class='his-table-title'>URI</td><td>"+pre_url+"</td><td>"+new_url+"</td></tr><tr class='"+bg_uname+"'><td class='his-table-title'>Username</td><td>"+pre_uname+"</td><td>"+new_uname+"</td></tr><tr class='pass-view-tr-"+history_id+"'><td class='his-table-title'>Password</td><td id='pass-old-view-"+history_id+"'><a class='pass-val-list'></a></td><td id='pass-new-view-"+history_id+"'><a class='pass-val-list'></a><i class='icon-unlocked2 pass-unlock-icon' data-pass='"+history_id+"'></i></td></tr><tr class='"+bg_des+"'><td class='his-table-title'>Description</td><td>"+pre_description+"</td><td>"+new_description+"</td></tr></table>";

              var table = "<div class='div-his-tbl'><table class='table edit-info-tbl' id='view-his-tbl-"+history_id+"'><thead><tr><th class='his-th-field'>Fields</th><th class='his-th-field-old'>Old Values</th><th>New Values</th></tr></thead><tbody><tr class='"+bg_name+"'><td class='his-table-title'>Name</td><td>"+pre_name+"</td><td>"+new_name+"</td></tr><tr class='"+bg_url+"'><td class='his-table-title'>URI</td><td>"+pre_url+"</td><td>"+new_url+"</td></tr><tr class='"+bg_uname+"'><td class='his-table-title'>Username</td><td>"+pre_uname+"</td><td>"+new_uname+"</td></tr><tr class='pass-view-tr-"+history_id+"'><td class='his-table-title'>Password</td><td id='pass-old-view-"+history_id+"'><a class='pass-val-list'></a></td><td id='pass-new-view-"+history_id+"'><a class='pass-val-list'></a><i class='icon-lock2 pass-unlock-icon' data-pass='"+history_id+"'></i></td></tr><tr class='"+bg_des+"'><td class='his-table-title'>Description</td><td class='pre_des_str' id='pre_des_str-"+history_id+"'></td><td class='new_des_str' id='new_des_str-"+history_id+"'></td></tr></tbody></table></div>";

              //Append data
              $('.edit-info-'+history_id).html('');
              //$('.history-heading').css("padding-bottom", "44px");
              $('.edit-info-'+history_id).append(table);
              $('#view-link-'+history_id).text('Close Details');
              $('#view-link-'+history_id).attr('class', 'close-view-link');

              //display code as html format
              // pre_des_html = document.createTextNode(pre_des);
              // new_des_html = document.createTextNode(new_des);
              // $('.pre_des_str').html(pre_des_html);
              // $('.new_des_str').html(new_des_html);
                var $log = $( "#pre_des_str-"+history_id ),
                  str = "<div class='scrollit-des'>"+pre_des+"</div>",
                  html = $.parseHTML( str ),
                  nodeNames = [];
                  $log.append( html );
                var $log_new = $( "#new_des_str-"+history_id),
                  str_new = "<div class='scrollit-des'>"+new_des+"</div>",
                  html_new = $.parseHTML( str_new ),
                  nodeNames = [];
                  $log_new.append( html_new );  
            }else {
                show_stack('error','Server encounter an error');
            }
          }else{
            show_stack('error',returnData.msg_string);
          }
        }else {
            show_stack('error','Server encounter an error');
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
           show_stack('error','Server encounter an error');
      },
      complete: function () {
        $('#view-link-'+history_id).removeClass("hi-link-disabled");
        $("#history-spinner-"+history_id).hide();
      }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
});


//get password shared details in password history for admin
$('body').on('click', '.shared-view-link', function() {
  $this = $(this);
  var history_id = $this.attr("data-his-id");

  if (history_id) {
    var url = "<?php echo $shared_view_detail; ?>";
    $.ajax({
      url: url,
      type: "POST",
      data: {history_id:history_id},
      beforeSend: function () {
          $('#shared-view-link-'+history_id).addClass("hi-link-disabled");
          $("#history-spinner-"+history_id).show();
      },
      success: function (returnData) {
        if (returnData) {
          if (returnData.is_success) {
            if (returnData.is_success &&  returnData.response ) {
                var shared_permission = shared_display_name = shared_display_email = "";
                var user_table = "<div id='shared-info-div-"+history_id+"'><div class='form-group col-xs-6 col-md-6 dis-shared-user-list'><div class='panel panel-white panel-height dis-group-panel-height'><div class='panel-heading group-members-heading'><h6 class='panel-title text-bold'>Users</h6></div><div class='panel-body display-share-list-body'><table class='table shared-userlist-table' id='shared-userlist-table-"+history_id+"'></table></div></div></div>";

                var group_table = "<div class='form-group col-xs-6 col-md-6 dis-shared-group-list'><div class='panel panel-white panel-height dis-group-panel-height'><div class='panel-heading group-members-heading'><h6 class='panel-title text-bold'>Groups</h6></div><div class='panel-body display-share-list-body'><table class='table shared-grouplist-table' id='shared-grouplist-table-"+history_id+"'></table></div></div></div></div>"; 

                $('.shared-info-'+history_id).html('');
                $('.shared-info-'+history_id).append(user_table+group_table);
              
                var shared_data = returnData.response;
                if (shared_data && shared_data.length > 0) {
                    shared_data.forEach(function(e) {
                        shared_display_name = e.shared_user_name;

                        if(e.password_permission == 2){
                            shared_permission = "Read";
                        }else if(e.password_permission == 3){
                            shared_permission = "Update";
                        }
                        if( e.user_id ){
                            shared_display_email = e.shared_user_email;
                            $('#shared-userlist-table-'+history_id).append("<tr><td>"+shared_display_name+"</td><td>"+shared_permission+"</td></tr>");
                        }else{
                            $('#shared-grouplist-table-'+history_id).append("<tr><td>"+shared_display_name+"</td><td>"+shared_permission+"</td></tr>");
                        }
                        $('#shared-view-link-'+history_id).text('Close Details');
                        $('#shared-view-link-'+history_id).attr('class', 'shared-close-view-link');
                    });
                }
            }else {
                show_stack('error','Server encounter an error');
            }
          }else{
            show_stack('error',returnData.msg_string);
          }
        }else {
            show_stack('error','Server encounter an error');
        }
      },
      error: function (xhr, ajaxOptions, thrownError) {
           show_stack('error','Server encounter an error');
      },
      complete: function () {
        $('#shared-view-link-'+history_id).removeClass("hi-link-disabled");
        $("#history-spinner-"+history_id).hide();
      }
    });
  }else{
    show_stack('error','Server encounter an error');
  }
});


//on click copy text
$('body').on('click', '.context-menu-one .copy-text', function() {
  var copy_text_val = null;
  var text_id =  $(this).closest('.context-menu-one').find('.pass-copy-val').attr('data-id');
  var popup_text_id = $(this).closest('.pass_info_modal');
  var data_type = $(this).attr('data-type');
  var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list

  if(data_type == "Password" && !$(this).hasClass("pa-c-v") ){
    return false; 
  }
  if($(this).hasClass("pa-c-v")){
    waitingDialog.show('Please Wait...');
    var pass_id = $(this).attr('data-id');
    if($.isNumeric(pass_id)){
      var url = "<?php echo $get_password_value; ?>";
          $.ajax({
              url: url,
              type: "POST",
              async: false,
              cache: false,
              data: {password_id:pass_id, getAssignMe: assignMeStatus},
              beforeSend: function () {
                   waitingDialog.show('Please Wait...');
              },
              success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                  copy_text_val = $.trim(returnData.response.password);
                }else{
                  show_stack('error',returnData.msg_string);
                  return false;
                }
              },
              'complete':function () {
                waitingDialog.hide();
              },
          });
    }
  }else{
    copy_text_val = $.trim($(this).text());
  }
  //waitingDialog.hide();
    var $temp = $('<input/>').attr({ type: 'text', value: copy_text_val, name: 'temp_copy_text', id: 'temp_copy_text', class: 'temp_copy_text' });
    //$("#all_user_list").append($temp);
    if(text_id){
      $("#all_user_list #pass_cpy_"+text_id).append($temp);
    }else{
      $("#info-information-body").append($temp);
    }
    $('#temp_copy_text').focus();
    $('#temp_copy_text').select();
    var successful = document.execCommand('copy');
    $('#temp_copy_text').remove();
      try {
        //var successful = document.execCommand('copy');
        if(successful && copy_text_val) {
          show_stack('success',data_type+' Copied !');
          setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1000);
        }else{ 
          show_stack('error','Unable to copy !');
        } 
      } catch (err) {
          show_stack('error',err);
      }
});


//When info popup click copy and paste
$('body').on('click', '#pass_info_modal .copy-text', function() {
  var copy_text_val = null;
  var data_type = $(this).attr('data-type');
  var assignMeStatus = '<?php echo $pass_list_type; ?>'; //get active pass list

  if(data_type == "Password" && !$(this).hasClass("info-pa-c-v") ){
    return false; 
  }
  if($(this).hasClass("info-pa-c-v")){
    waitingDialog.show('Please Wait...');
    var pass_id = $(this).attr('data-id');
    if($.isNumeric(pass_id)){
      var url = "<?php echo $get_password_value; ?>";
          $.ajax({
              url: url,
              type: "POST",
              async: false,
              cache: false,
              data: {password_id:pass_id, getAssignMe: assignMeStatus},
              beforeSend: function () {
                   waitingDialog.show('Please Wait...');
              },
              success: function (returnData) {
                if (returnData.is_success && returnData.response) {
                  copy_text_val = $.trim(returnData.response.password);
                }else{
                  show_stack('error',returnData.msg_string);
                  return false;
                }
              },
              'complete':function () {
                waitingDialog.hide();
              },
          });
    }
  }else{
    copy_text_val = $( this ).closest('.form-group').find('.copy-ori-val').text();
  }

  var $temp = $('<input/>').attr({ type: 'text', value: copy_text_val, name: 'temp_copy_text', id: 'temp_copy_text', class: 'temp_copy_text' });
    
    $("#info-information-body").append($temp);
    $('#temp_copy_text').focus();
    $('#temp_copy_text').select();
    var successful = document.execCommand('copy');
    $('#temp_copy_text').remove();
      try {
        if(successful && copy_text_val) {
          show_stack('success',data_type+' Copied !');
          setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1000);
        }else{ 
          show_stack('error','Unable to copy !');
        } 
      } catch (err) {
          show_stack('error',err);
      }
});


//function for limit no of string
function add3Dots(string, limit){
  var dots = "...";
  if(string.length > limit){
    string = string.substring(0,limit) + dots;
  }
  return string;
}

</script>

 <script type="text/javascript">
//for trigger click, description  
  $(document).on("click", ".des-click",  function(e) {
     if(event.target.nodeName == "A"){
      return false;
     }
    $(".desc-tab-link").triggerHandler("click");
    e.stopPropagation();
  });

//information
  $(document).on("click", ".info-click",  function(e) {
     if(event.target.nodeName == "A"){
      return false;
     }
    $(".infor-tab-link").triggerHandler("click");
    e.stopPropagation();
  });

//shared
  $(document).on("click", ".shared-click",  function(e) {
     if(event.target.nodeName == "A"){
      return false;
     }
    $(".share-tab-link").triggerHandler("click");
    e.stopPropagation();
  });

//history click
  $(document).on("click", ".history-click",  function(e) {
     if(event.target.nodeName == "A"){
      return false;
     }
    $(".history-tab-link").triggerHandler("click");
    e.stopPropagation();
  });

/**
 * Generates a random password
 *
 * @param numLc Number of lowercase letters to be used (default 4)
 * @param numUc Number of uppercase letters to be used (default 4)
 * @param numDigits Number of digits to be used (default 4)
 * @param numSpecial Number of special characters to be used (default 2)
 * @returns {*|string|String}
 */
var generateRandomPass = function(numLc, numUc, numDigits, numSpecial) {
  numLc = numLc || 12;
  //numUc = numUc || 5;
  //numDigits = numDigits || 3;
  numSpecial = numSpecial || 4;

  var lcLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';
  //var lcLetters = 'abcdefghijklmnopqrstuvwxyz';
  //var ucLetters = lcLetters.toUpperCase();
  //var numbers = '0123456789';
  var special = '!@$%^&*()_+|~-={}[]:";<>?,./';

  var getRand = function(values) {
    return values.charAt(Math.floor(Math.random() * values.length));
  }

  //+ Jonas Raoni Soares Silva
  //@ http://jsfromhell.com/array/shuffle [v1.0]
  function shuffle(o){ //v1.0
    for(var j, x, i = o.length; i; j = Math.floor(Math.random() * i), x = o[--i], o[i] = o[j], o[j] = x);
    return o;
  };

  var pass = [];
  for(var i = 0; i < numLc; ++i) { pass.push(getRand(lcLetters)) }
  //for(var i = 0; i < numUc; ++i) { pass.push(getRand(ucLetters)) }
  //for(var i = 0; i < numDigits; ++i) { pass.push(getRand(numbers)) }
  for(var i = 0; i < numSpecial; ++i) { pass.push(getRand(special)) }

  return shuffle(pass).join('');
}

var areas = Array('description', 'description1','description2');
$.each(areas, function (i, area) {
  CKEDITOR.replace( area, {
          // Define the toolbar groups as it is a more accessible solution.
          height: '200px',
          toolbarGroups: [
              { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
              // { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
              { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
              { name: 'forms', groups: [ 'forms' ] },
              { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
              { name: 'paragraph', groups: [ 'list',  'blocks', 'align', 'bidi', 'paragraph' ] },
              // { name: 'links', groups: [ 'links' ] },
              { name: 'insert', groups: [ 'insert' ] },
              { name: 'styles', groups: [ 'styles' ] },
              // { name: 'colors', groups: [ 'colors' ] },
              // { name: 'tools', groups: [ 'tools' ] },
              // { name: 'others', groups: [ 'others' ] },
              // { name: 'about', groups: [ 'about' ] }
          ],
          // Remove the redundant buttons from toolbar groups defined above.
         removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About,Subscript,Superscript,Source,Image,Table,Strike,Styles,indentlist,indentblock',
      });
});


// Code for displaying group users at the time of create password

$('#group_pass_create_modal').on('shown.bs.modal', function () {
    var url = "<?php echo $search_username_group; ?>";
    $.ajax({
        url: url,
        type: "GET",
        data: { "all_user": true, "get_group_segment": lastSegment },
        success: function (returnData) {
            if (returnData.is_success) {
                var get_items = returnData.items;
                if (get_items && get_items.length > 0) {
                    $('.share_table_list_username').empty();
                    $('.share_table_list_username').append(static_owner_entry);
                    get_items.forEach(function (e) {
                        if (e.user_id) {
                            var check_user_id = e.user_id;
                            var check_user_name = e.user_name;
                            var check_user_email = e.user_email;
                            var check_user_permission = e.user_permission;
                            var view_select = "";
                            var insert_select = "";
                            var edit_select = "";
                            if ($.inArray(check_user_id, share_store_users) >= 0) {
                                $.map(share_store_users_data, function (value, key) {
                                    if (value.share_user_id == check_user_id) {
                                        var get_user_permission = value.user_permission;
                                        if (get_user_permission == 2) view_select = "selected='selected'";
                                        else if (get_user_permission == 3) edit_select = "selected='selected'";
                                        else if (get_user_permission == 4) insert_select = "selected='selected'";
                                        $('.share_table_list_username').append(
                                            `<tr data-type='1' data-id='${check_user_id}'><td><span class='text-bold'>${check_user_name}</span><br/>${check_user_email}</td>
                                             <td><select class='form-control share_permission dis_tr_${check_user_id}' name='share_permission'>
                                             <option value='2' ${view_select}>can read</option>
                                             </select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>`
                                        );
                                    }
                                });
                            } else {
                                var userArray = {
                                    "share_user_id": check_user_id,
                                    "user_name": check_user_name,
                                    "user_email": check_user_email,
                                    "user_permission": 2
                                };
                                share_store_users.push(check_user_id);
                                share_store_users_data.push(userArray);
                                $('.share_table_list_username').append(
                                    `<tr data-type='1' data-id='${check_user_id}'><td><span class='text-bold'>${check_user_name}</span><br/>${check_user_email}</td>
                                     <td><select class='form-control share_permission dis_tr_${check_user_id}' name='share_permission'>
                                     <option value='2'>can read</option>
                                     </select></td><td><i class='icon-cancel-circle2 shareBtnDelete'></i></td></tr>`
                                );
                                $('.modal').modal('handleUpdate');
                            }
                        }
                    });
                }
            } else {
                show_stack('error', returnData.msg_string);
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error', 'Server encountered an error');
        }
    });
});


/*Remove tr on close button click in Share password list*/
$('body').on('click', '.shareBtnDelete', function() {
    $this = $(this);
    var row_user_id = $this.closest("tr").attr("data-id");
    var row_data_type = $this.closest("tr").attr("data-type");

    if (row_user_id && row_user_id.length > 0) {
      if (row_data_type == 1) {

            share_store_users_data = share_store_users_data.filter(function(obj) {
                return obj.share_user_id !== row_user_id;
            });

            // Remove user from share_store_users
            share_store_users = jQuery.grep(share_store_users, function(value) {
                return value != row_user_id;
            });

            // Remove user from check_user_name_array
            check_user_name_array = check_user_name_array.filter(function(obj) {
                return obj.user_id !== row_user_id;
            });

            $this.closest('tr').remove();
        } else if (row_data_type == 2) {
            // Remove group from share_store_groups_data
            share_store_groups_data = share_store_groups_data.filter(function(obj) {
                return obj.share_group_id !== row_user_id;
            });

            // Remove group from share_store_groups
            share_store_groups = jQuery.grep(share_store_groups, function(value) {
                return value != row_user_id;
            });

            $this.closest('tr').remove();
        } else {
            show_stack('error', 'Server encountered an error');
        }
    } else {
        show_stack('error', 'Server encountered an error');
    }
});

// code for the assign user modal
function handleAssignedUsers(fromUserId) {
    $(".search-user-div #share_people_search").prop("disabled", true);
    var url = "<?php echo $assign_user_url; ?>";

    $.ajax({
        url: url,
        type: "POST",
        data: { "from_user_id": fromUserId },
        // beforeSend: function () {
        //     waitingDialog.show('Please Wait...');
        // },
        success: function (returnData) {
          returnData = JSON.parse(returnData);
            if (returnData.is_success) {
              var get_items = returnData.response;
                if (get_items && get_items.length > 0) {
                    $('.assigned_table_list_username').empty();
                    $('.assigned_table_list_username').append(static_owner_entry);
                    get_items.forEach(function (e) {
                        if (e.user_id) {
                            var check_user_id = e.user_id;
                            var check_user_name = e.user_name;
                            var check_user_email = e.user_email;

                            // Append user details to the table
                            $('.assigned_table_list_username').append(
                                "<tr data-id='" + check_user_id + "'>" +
                                "<td><span class='text-bold'>" + check_user_name + "</span><br/>" + check_user_email + "</td>" +
                                "<td><i class='icon-cancel-circle2 assignBtnDelete'></i></td>" +
                                "</tr>"
                            );
                        }else{
                          var static_owner_entry = '<tr><td class="text-center text-bold">No user found</td></tr>';
                          $('.assigned_table_list_username').append(static_owner_entry); // Add static owner entry
                        }
                    });
                }
            } else {
                // show_stack('error', returnData.msg_string);
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error', 'Server encountered an error');
        },
        complete: function () {
            waitingDialog.hide();
        }
    });
}


// Add onchange event listener
$('#from_user_account').on('change', function () {
    var selectedUserId = $(this).val();
    handleAssignedUsers(selectedUserId);
});

$('#assign_modal').on('hidden.bs.modal', function () {
    $('#from_user_account').prop('selected', false); // Unselect all options
    $('#from_user_account').val(null).change(); // Reset the value of the select
});


$(document).on("click", ".assignBtnDelete", function () {
    var row = $(this).closest("tr"); // Get the closest row
    var toUserId = row.data("id"); // Get the data-id attribute
    var fromUserId = $("#from_user_account").val();
    var url = "<?php echo $delete_assign_url; ?>";

    swal({
            title: "Are you sure you want to delete this assigned user passwords?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false
        },
        function(isConfirm){
          if (isConfirm) {
            // AJAX call to delete
            $.ajax({
                url: url, 
                type: "POST", 
                data: { 
                  toUserId: toUserId ,
                  fromUserId: fromUserId
                 }, 
                success: function (response) {
                    swal.close();
                    handleAssignedUsers(fromUserId);
                },
                error: function (xhr, status, error) {
                    Swal.fire("Error!", "An error occurred while deleting.", "error");
                }
            });
        }else{
            swal.close();
        }
    });
});
</script>