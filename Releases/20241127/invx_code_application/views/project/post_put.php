<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $child = NULL;
    $holidays = array();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
    }
    $is_update = FALSE;
    $Leave_pending = FALSE;
    
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $sprint_data = $output_data['sprint_data'];
        $get_project_lead = $output_data["get_project_lead"];
        $is_update = TRUE;
    }

    $user_active_list = get_user_active_short_list();
    $is_admin = $this->auth->is_admin();
    $back = $cnt["url"];
    $projectNameExists = $cnt["url"]."project_name_exists/";
    $check_task_link = $cnt["url"]."check_task/";
    $projectIdExists = $cnt["url"]."project_id_exists/";
    ?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body pannalclass">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                    method="post" action="<?php echo current_full_url(); ?>" autocomplete="off">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('project_auto_id');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['project_auto_id']) && !empty($update_data['project_auto_id'])) {
                                                $field_value = $update_data['project_auto_id'];
                                            }
                                        }else{
                                            $field_value = generate_new_project_id();
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_auto_id">Project Id:
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4 project_id_container">
                                    <input value="<?php echo $field_value; ?>" id="project_auto_id" 
                                        name="project_auto_id" disabled type="text" for="project_auto_id"
                                        class="form-control">
                                    </input>
                                    <div>

                                        <i class="icon-pencil7 theme-color edit_icon"></i>
                                    </div>
                                        <?php echo form_error('project_auto_id'); ?>
                                    </div>
                                    
                                <?php
                                 $checked = '';
                                 if($is_update){
                                    if ($update_data['publish_status'] == 1) {
                                       $checked = 'checked';
                                    }
                                 }
                                 ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="project_auto_id">Private:
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <label class="switch">
                                      <input type="checkbox" name="publish_status" <?= $checked; ?> id="publish_status" value="1">
                                      <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('project_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['project_name']) && !empty($update_data['project_name'])) {
                                                $field_value = $update_data['project_name'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left text-nowrap" for="project_name">Project Name:<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" tabindex="1" id="project_name" name="project_name" type="text" class="form-control" placeholder="Project Name" />
                                    <?php echo form_error('project_name'); ?>
                                </div>

                                <?php
                                 $checked = '';
                                 if($is_update){
                                    if ($update_data['is_billable'] == 1) {
                                       $checked = 'checked';
                                    }
                                 }
                                 ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2" for="is_billable">Billable:
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <label class="switch">
                                      <input type="checkbox" name="is_billable" <?= $checked; ?> id="is_billable" value="1">
                                      <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                $field_value = NULL;
                                $temp_value = set_value('project_start_date');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    if ($is_update) {
                                        if (isset($update_data['project_start_date']) && !empty($update_data['project_start_date'])) {
                                            $project_start_date = new DateTime($update_data['project_start_date']);
                                            $field_value = $project_start_date->format("d-m-Y");
                                        }
                                    }
                                }
                                ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_start_date">Start Date:<span class="require-sym">*</span>
                                </label>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="project_start_date" tabindex="2" name="project_start_date" type="text" class="form-control date_type" placeholder="DD-MM-YYYY" />
                                    <div class="form-control-feedback frm-cal-icon">
                                        <i class="icon-calendar text-muted"></i>
                                    </div>
                                    <?php echo form_error('project_start_date'); ?>
                                </div>
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('project_expected_end_date');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['project_expected_end_date']) && !empty($update_data['project_expected_end_date'])) {
                                                $project_expected_end_date = new DateTime($update_data['project_expected_end_date']);
                                                $field_value = $project_expected_end_date->format("d-m-Y");
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 project_expected_end_date" for="project_expected_end_date">Expected End Date:<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="project_expected_end_date" tabindex="3" name="project_expected_end_date" type="text" class="form-control date_type project_expected_end_date" placeholder="DD-MM-YYYY" />
                                    <div class="form-control-feedback frm-cal-icon project_expected_end_date">
                                        <i class="icon-calendar text-muted"></i>
                                    </div>
                                    <?php echo form_error('project_expected_end_date'); ?>
                                </div>  
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('client_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['client_name']) && !empty($update_data['client_name'])) {
                                                $field_value = $update_data['client_name'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="client_name">Client Name:<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="client_name" tabindex="4" name="client_name" type="text" class="form-control" placeholder="Client Name" />
                                    <?php echo form_error('client_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_lead">Project Lead:<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4 multi-select-full">
                                    <?php                                            
                                    if (isset($user_active_list) && !empty($user_active_list) && count($user_active_list) > 0) {
                                         $selected_user_group = array();
                                         $user_group = ($get_project_lead && count($get_project_lead) > 0 ? $get_project_lead : NULL);
                                         // if($user_group){
                                         //    $user_group = explode(',', $user_group);
                                         // }
                                         if (!isset($user_group) || empty($user_group)) {
                                            if (isset($uacc_group) && !empty($uacc_group) && is_array($uacc_group) && count($uacc_group) > 0) {
                                               foreach ($uacc_group as $key => $value) {
                                                  array_push($selected_user_group, $key);
                                               }
                                            }
                                        } else {
                                            if (is_array($user_group) && count($user_group) > 0) {
                                                foreach ($user_group as $key => $value) {
                                                    array_push($selected_user_group, $value['uacc_id']);
                                                }
                                            }
                                        }
                                    }
                                      ?>
                                       <div class="multi-select-full">
                                          <select class="multiselect-filtering" multiple="multiple" tabindex="5"  name="project_lead[]" id="project_lead" data-placeholder="Select Project Lead">
                                             <?php foreach ($user_active_list as $key => $value) {?>
                                             <option value="<?=$value['uacc_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['uacc_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>> <?=$value['first_name'].' '.$value['last_name']?>
                                             </option>
                                             <?php }?>
                                          </select>
                                       </div>
                                </div>
                            </div>
                            <div class="form-group project_budget">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('project_budget');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['project_budget']) && !empty($update_data['project_budget'])) {
                                                $field_value = $update_data['project_budget'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_budget">Budget(US $):<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="project_budget" tabindex="6" name="project_budget" type="text" class="form-control" onkeypress="return isNumberCheck(event,'project_budget')" placeholder="Please enter Project Budget in USD" />
                                    <?php echo form_error('project_budget'); ?>
                                </div>
                            </div>
                            <div class="form-group estimated_hrs">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('estimated_hrs');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['estimated_hrs']) && !empty($update_data['estimated_hrs'])) {
                                                $field_value = $update_data['estimated_hrs'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="estimated_hrs">Estimated Hrs:<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="estimated_hrs" tabindex="6" name="estimated_hrs" type="text" class="form-control" onkeypress="return isNumberCheck(event,'estimated_hrs')" placeholder="Total estimated hrs" />
                                    <?php echo form_error('estimated_hrs'); ?>
                                </div>
                            </div>
                        </div>

                        <!-- All new Field DIV start -->
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 cr_hour_rate"> <!-- Start new changes -->
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('cr_hour_rate');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['cr_hour_rate']) && !empty($update_data['cr_hour_rate'])) {
                                                $field_value = $update_data['cr_hour_rate'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="cr_hour_rate">CR Hourly Rate(US $):<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="cr_hour_rate" tabindex="4" name="cr_hour_rate" type="text" class="form-control" onkeypress="return isNumberCheck(event,'cr_hour_rate')" placeholder="CR Hourly Rate(US $)" />
                                    <?php echo form_error('cr_hour_rate'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('warranty_period');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['warranty_period']) && !empty($update_data['warranty_period'])) {
                                                $field_value = $update_data['warranty_period'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="warranty_period">Warranty Period (in weeks):<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="warranty_period" name="warranty_period" type="text" onkeypress="return isNumberCheck(event,'warranty_period')" class="form-control" placeholder="Warranty Period (in weeks)" />
                                    <?php echo form_error('warranty_period'); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('uat_period');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        if ($is_update) {
                                            if (isset($update_data['uat_period']) && !empty($update_data['uat_period'])) {
                                                $field_value = $update_data['uat_period'];
                                            }
                                        }
                                    }
                                    ?>
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="uat_period">UAT Period (in weeks):<span class="require-sym">*</span>
                                </label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                    <input value="<?php echo $field_value; ?>" id="uat_period" name="uat_period" type="text" onkeypress="return isNumberCheck(event,'uat_period')" class="form-control" placeholder="UAT Period (in weeks)" />
                                    <?php echo form_error('uat_period'); ?>
                                </div>
                            </div>

                            <div class="form-group account_manager_id">
                                <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="account_manager_id">Account Manager<span class="require-sym">*</span></label>
                                <div class="col-md-4 col-sm-4 col-xs-4">
                                <select class="select form-control" name="account_manager_id" id="account_manager_id" required=""  data-parsley-required-message="Please select account manager" data-parsley-errors-container="#ass-error" data-placeholder="Select Account manager">
                                
                                <?php
                                if (isset($user_active_list) && !empty($user_active_list)) {
                                    $user_group = set_value('account_manager_id');
                                    if (!isset($user_group) || empty($user_group)) {                               
                                        $user_group = ($is_update ? $update_data['account_manager_id'] : NULL);
                                    }
                                    if (!(isset($user_group) && !empty($user_group))) {
                                        echo "<option value='' selected='selected' disabled='disabled'>Select Account manager</option>";
                                    } else {
                                        echo "<option value='' disabled='disabled'>Select Account manager</option>";
                                    }
                                    foreach ($user_active_list as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . $value['first_name'] . ' ' . $value['last_name'] . "</option>";
                                    }
                                }?>
                                </select>
                                <?php echo form_error('account_manager_id'); ?>
                                <div id="ass-error"></div>
                                </div>
                            </div>
                        </div> <!-- End new changes -->
                
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 div-sprint"> <!-- Start Dynamic field div -->
                            <div class="main-sprint-div main-div-css pannalclass">
                                <div class="sprint-container">
                                <?php 
                                    if($is_update){
                                        $allCountVal = count($sprint_data);
                                    }else{
                                        $arrayVal = array(0);
                                        $allCountVal = count($arrayVal);
                                    }

                                for ($i=0; $i < $allCountVal; $i++) { //all count value.
                                    
                                    ?>
                                    <div class="row d-flex sprint-contain" data-id="<?= $i; ?>">
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                        <?php if($i == 0){ ?>
                                            <label>Sprint Details:<span class="require-sym">*</span> </label> 
                                        <?php } ?>
                                            <input type="text" class="hidden" name="indexArray[]" id="indexArray-<?= $i; ?>" value="<?= $i; ?>">
                                            <input type="text" value="<?php echo $sprint_data[$i]['sprint_name']; ?>" id="sprint_name-<?= $i; ?>" data-id="<?= $i; ?>" name="sprint_name[]" class="form-control sprint-name-cls" placeholder="Sprint Name">
                                            <input type="hidden" id = "sprint_id" name="sprint_id[]" value="<?= $sprint_data[$i]['id']; ?>">
                                            <?php echo form_error('sprint_name['.$i.']'); ?>
                                            <div id="sprint-name-err-<?= $i; ?>" class="sprint-error"></div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                        <?php if($i == 0){ ?>
                                            <label>Duration(in weeks):<span class="require-sym">*</span></label>
                                        <?php } ?>
                                            <input id="duration-<?= $i; ?>" value="<?php echo $sprint_data[$i]['duration']; ?>" name="duration[]" type="text" data-id="1" class="form-control sprint-duration-cls" onkeypress="return isNumberCheck(event,'duration',0)" placeholder="Duration(in weeks)"/>
                                            <?php echo form_error('duration['.$i.']'); ?>
                                            <div id="sprint-duration-err-<?= $i; ?>" class="sprint-error"></div>
                                        </div>
                                        
                                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                        <?php if($i == 0){ ?>
                                            <label>Payment Release After Sprint:<span class="require-sym">*</span></label>
                                        <?php } ?>
                                            <select class="select form-control" name="payment_release[]" id="payment_release-<?= $i; ?>" data-id="<?= $i; ?>" data-placeholder="Select Payment Release">
                                            <option value='' selected='selected' disabled='disabled'>Payment Release</option>
                                            <option value="1" <?php if($is_update){if($sprint_data[$i]['payment_release']==1){echo "selected";} }?>>YES</option>
                                            <option value="0" <?php if($is_update){if($sprint_data[$i]['payment_release']==0){echo "selected";} }?>>NO</option>
                                            </select> 
                                            <?php echo form_error('payment_release['.$i.']'); ?>
                                            <div id="payment-err-<?= $i; ?>" class="sprint-error"></div>
                                        </div>

                                        <?php if($is_update && $i != 0){ ?>
                                            <div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>
                                        <?php } ?>

                                    </div> 
                                <?php }?>
 
                                </div> 
                                <div class="sprint-add-btn">
                                    <span class="glyphicon glyphicon-plus-sign sprint_add sprint-add-row"></span>
                                </div>
                            </div>
                        </div> <!-- END dynamic field div -->
                         <!-- All new Field DIV End -->

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('project_description');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['project_description'] : NULL);
                                    }
                                    ?>
                                <label class="control-label text-left col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_description">Description:<span class="require-sym">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea id="project_description" rows="5" tabindex="7" name="project_description" type="text" class="form-control ck-textarea"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('project_description'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <button type="submit" class="btn btn-success" name="basic_detail" id="project_save">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- <script src="<?php //echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script> -->
<script src="<?php echo base_url() . "assets/js/project_valid.js"; ?>"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script type="text/javascript">
var indexArray = [0];

    $(document).ready(function () {
        /*$('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });*/
    
        $(".date_type").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });
    
        $('#project_start_date').on("dp.change", function (e) {
            $('#project_expected_end_date').data("DateTimePicker").minDate(e.date);
        });
        $('#project_expected_end_date').on("dp.change", function (e) {
            $('#project_start_date').data("DateTimePicker").maxDate(e.date);
        });
        $('.edit_icon').click(function(){
            $('#project_auto_id').prop('disabled', false);
        })
    
        CKEDITOR.replace( 'project_description', {
            // Define the toolbar groups as it is a more accessible solution.
            height: '300px',
            toolbarGroups: [
                { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
                { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
                { name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
                { name: 'forms', groups: [ 'forms' ] },
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
                { name: 'links', groups: [ 'links' ] },
                { name: 'insert', groups: [ 'insert' ] },
                { name: 'styles', groups: [ 'styles' ] },
                { name: 'colors', groups: [ 'colors' ] },
                { name: 'tools', groups: [ 'tools' ] },
                { name: 'others', groups: [ 'others' ] },
                { name: 'about', groups: [ 'about' ] }
            ],
            // Remove the redundant buttons from toolbar groups defined above.
           removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
        });

        //on multi select dropdown select remove error
        $(document).on('change blur', '#project_lead', function(){
            var project_lead = $('#project_lead').val();
            if(project_lead) {
              $('#project_lead-error').remove();
            }
        });

        $(document).on('change keyup blur', '#account_manager_id', function(){
            var account_manager_id = $('#account_manager_id').val();
            if(account_manager_id) {
                $("#account_manager_id-error").remove();
            }
        });

        //Remove ckeditor error when enter value
        CKEDITOR.instances.project_description.on('key', function () {
          CKEDITOR.instances.project_description.updateElement();
          var project_description = $('#project_description').val();
            if(project_description.length > 0 ){
              $('#project_description-error').remove();   
            }
        });

    });

    $(function() {
        $('.sprint_add').on('click', function( e  ) { //on click (+) button to create dynamic field
            var getErrDataId = $( this ).parent().parent().children().find("div.sprint-contain:last").attr("data-id");

            var sprintErrorStatus = false;
            var sprint_name = $('#sprint_name-'+getErrDataId).val(); 
            var duration = $("#duration-"+getErrDataId).val();
            var payment_release = $("#payment_release-"+getErrDataId).val();

            //Check jquery validation
            if (!sprint_name) {
                sprintErrorStatus = true;
                $("#sprint-name-err-"+getErrDataId).html("please enter sprint");
            }
            if (!duration) {
                sprintErrorStatus = true;
                $("#sprint-duration-err-"+getErrDataId).html("please enter duration in weeks");
            }
            if(!payment_release){
                sprintErrorStatus = true;
                $("#payment-err-"+getErrDataId).html("please select release payment");
            }
            if(sprintErrorStatus){
                return false;
            } //end validation code.

            lastEl = getErrDataId;
            indexArray.push(++lastEl);
            e.preventDefault();
            var durTemp = "'duration'";

            var htmlData = '<div class="row d-flex sprint-contain" data-id="'+lastEl+'">'; //main sprint div

            htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><input type="text" class="hidden" name="indexArray[]" id="indexArray-'+lastEl+'" value="'+lastEl+'"><input type="text" id="sprint_name-'+lastEl+'" data-id="'+lastEl+'" name="sprint_name[]" class="form-control sprint-name-cls" placeholder="Sprint Name"><div id="sprint-name-err-'+lastEl+'" class="sprint-error"></div> </div>';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input id="duration-'+lastEl+'" data-id="'+lastEl+'" name="duration[]" type="text" class="form-control sprint-duration-cls" onkeypress= "return isNumberCheck(event,'+ durTemp +','+lastEl+')" placeholder="Duration(in weeks)"/><div id="sprint-duration-err-'+lastEl+'" class="sprint-error"></div></div>';

            htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><select class="select form-control" data-id="'+lastEl+'" name="payment_release[]" id="payment_release-'+lastEl+'" data-placeholder="Select Payment Release"><option value="" selected="selected" disabled="disabled">Payment Release</option><option value = 1>YES</option><option value = 0>NO</option></select> <div id="payment-err-'+lastEl+'" class="sprint-error"></div></div>';

            htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>';

            htmlData += '</div>';

            $(htmlData).appendTo( '.sprint-container' ); //apend div

            $(".select").select2(); //Add Select2 dynamically class.
        });

        // $(document).on('click', '.remove', function( e ) { //on click (-) button to remove dynamic field
        //     e.preventDefault();
        //     $(this).closest( 'div.sprint-contain' ).remove();
        // }); //End
        $(document).on('click', '.remove', function( e ) { //on click (-) button to remove dynamic field
        e.preventDefault();
        var sprintDiv = $(this).closest('.sprint-contain');
        var sprintIdValue = $(this).closest('.sprint-contain').find('input[name="sprint_id[]"]').val();
        if(! sprintIdValue){
            sprintDiv.remove();
            return false;
        }
        swal({
            title: "Are you sure you want to delete sprint?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false
        },
        function(isConfirm){
            if(isConfirm){
                $.ajax({
                    url: '<?php echo $check_task_link ?>', // Check the exisiting task in sprint
                    method: 'POST',
                    data: { sprint_id: sprintIdValue },
                    success: function(response) {
                        var response =  JSON.parse(response);
                        if(response.is_success){
                            swal.close();
                            show_stack('success',response.msg_string);
                            setTimeout(function() {
                                $('.alert.bg-success').fadeOut('slow', function() {
                                    $(this).remove();
                                });
                            }, 3000);
                            sprintDiv.remove();
                        }else{
                            swal.close();
                            show_stack('warning',response.msg_string);
                            setTimeout(function() {
                                $('.alert.bg-danger').fadeOut('slow', function() {
                                    $(this).remove();
                                });
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle any errors from the server
                        console.error(error);
                    }
                });
            }else{
                swal.close();
            }
        });
            
        
    });
        $(document).on("keypress keyup keydown", ".sprint-name-cls", function () {   //sprint detail remove error code  
            var getDataIndex = $(this).attr('data-id');
            var sprint_name = $('#sprint_name-'+getDataIndex).val(); 
            if(sprint_name){
                $('#sprint-name-err-'+getDataIndex).hide();
            }else{
                $('#sprint-name-err-'+getDataIndex).show();
            }
        }); //End this code

        $(document).on("keypress keyup keydown", ".sprint-duration-cls", function () { //duration week remove error.
            var getDataIndex = $(this).closest(".sprint-contain").attr("data-id");
            var sprint_duration = $('#duration-'+getDataIndex).val(); 

            if(sprint_duration){
                $('#sprint-duration-err-'+getDataIndex).hide();
            }else{
                $('#sprint-duration-err-'+getDataIndex).show();
            } 
        }); //End this code

        $(document).on('change',".select", function(){ //duration week remove error.
            var getDataIndex = $(this).closest(".sprint-contain").attr("data-id");
            var payment_release = $("#payment_release-"+getDataIndex).val();

            if(payment_release){
                $('#payment-err-'+getDataIndex).hide();
            }else{
                $('#payment-err-'+getDataIndex).show();
            } 
        }); //End this code

    });

    //only numeric and decimal value allowed to enter
    function isNumberCheck(evt ,para=null,durationId=null) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (event.which != 46 && (event.which < 47 || event.which > 59)) { //allow only numeric and decimal value condition
            if(para == "project_budget"){    
                $("#budget-no-error").remove();
                $('#project_budget').after('<label class="validation-error-label" id="budget-no-error">Only numeric value allowed</label>');
                setTimeout(function(e){
                    $("#budget-no-error").html("");
                },4000);
                return false;
            }else if(para == "cr_hour_rate"){
                $("#cr-hour-error").remove();
                $('#cr_hour_rate').after('<div class="validation-error-label" id="cr-hour-error">Only numeric value allowed</div>');
                setTimeout(function(e){
                    $("#cr-hour-error").html("");
                },4000);
                return false;
            }else if(para == "warranty_period"){
                $("#warranty_period-error").remove();
                $('#warranty_period').after('<div class="validation-error-label" id="warranty_period-error">Only numeric value allowed</div>');
                setTimeout(function(e){
                    $("#warranty_period-error").html("");
                },4000);
                return false;
            }else if(para == "uat_period"){
                $("#uat_period-error").remove();
                $('#uat_period').after('<div class="validation-error-label" id="uat_period-error">Only numeric value allowed</div>');
                setTimeout(function(e){
                    $("#uat_period-error").html("");
                },4000);
                return false;
            } else if(para == "duration"){
                $('#duration-error-'+durationId).remove();
                $('#duration-'+durationId).after('<div class="validation-error-label" id="duration-error-'+durationId+'">Only numeric value allowed</div>');
                setTimeout(function(e){
                    $("#duration-error-"+durationId).html("");
                },4000);
                return false;
            }else if(para == "estimated_hrs"){
                $("#estimated_hrs-error").remove();
                $('#estimated_hrs').after('<div class="validation-error-label" id="estimated_hrs-error">Only numeric value allowed</div>');
                setTimeout(function(e){
                    $("#estimated_hrs-error").html("");
                },4000);
                return false;
            }   
        }
        return true; 
    }

$.validator.addMethod("projectNameExists", function (value, element) {
    let success = null;
    var pro_id = "";
    pro_id = "<?php echo $update_data['project_id']; ?>"
    var pass_valid_data = {"pro_name": value, "pro_id": pro_id};
    $.ajax({
        url: "<?php echo $projectNameExists; ?>",
        data: pass_valid_data,
        type: "POST",
        async:false,
        success: function (returnData) {
            if (returnData){
                if (returnData.is_success){
                    success = false
                }else{
                  success = true;
                }
            }
        },
    });
    return success;
    }, function(params, element) {
    return 'Project name ' + $(element).val() + ' already exists'
});   

$.validator.addMethod("projectIdExists", function (value, element) {
    let success = null;
    var pro_id = $("#project_auto_id").val();
    var pass_valid_data = {"pro_id": pro_id};
    $.ajax({
        url: "<?php echo $projectIdExists; ?>",
        data: pass_valid_data,
        type: "POST",
        async:false,
        success: function (returnData) {
            if (returnData){
                if (returnData.is_success){
                    success = false;
                }else{
                  success = true;
                }
            }
        },
    });
    return success;
}, function(params, element) {
    return 'Project ID ' + $(element).val() + ' already exists'
});  

$("#project_auto_id").on("change", function () {
    // Trigger validation for the field
    $(this).valid();
});
</script>
