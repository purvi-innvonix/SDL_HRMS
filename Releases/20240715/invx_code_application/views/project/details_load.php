<?php
$project_detail_data = $label_error = $pro_id = NULL;
$allow_edit = FALSE;
if(isset($get_list) && !empty($get_list)){
    $project_detail_data = $get_list['0'];
    $pro_id = $project_detail_data['project_id'];
}

$user_active_list = get_user_active_short_list();

if($cnt_settings && !empty($cnt_settings)){
    $cnt = $cnt_settings["cnt"];
    $child = $cnt["childs"];
    $is_cnt_settings = TRUE;
    $get_edit_per = $child["cnt_17_1_3"];
    if($this->auth->is_privileged($get_edit_per["privilege_key"], $this->load->get_var("can_update"))){
        $allow_edit = TRUE;
        $label_error = '<span class="require-sym">*</span>';
    }
}

$put_detail_link = $cnt["url"]."put_detail_link/";
$check_task_link = $cnt["url"]."check_task/";
$back = $cnt["url"];
$currentMonth = date('Y-m');

// $actualCost = projectActualCosting($pro_id, $currentMonth); //Old actual cost formula
$actualCost = get_new_actual_cost($pro_id); //New Actual Cost Formula
$displayActualCost = ($actualCost) ? $actualCost : 0;
/** check if costing value is NAN so set variable is 0 */
if (is_nan($displayActualCost)) {
    $displayActualCost = 0;
}

// $idealCost = projectIdealCosting($pro_id, $currentMonth);//get old ideal cost calculation
$idealCost = get_new_ideal_cost($pro_id); //get new ideal cost calculation

$displayIdealCost = ($idealCost) ? $idealCost : 0;
/** check if costing value is NAN so set variable is 0 */
if (is_nan($displayIdealCost)) {
    $displayIdealCost = 0;
}

?>
<form id="pro_detail_tab_form" method="post" action="">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['project_start_date'])) {
                $project_start_date = $project_detail_data['project_start_date'];
                $project_start_date = new DateTime($project_start_date);
                $field_value = $project_start_date->format("d-m-Y");
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_start_date">Start Date:<?= $label_error; ?></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="project_start_date" tabindex="2" name="project_start_date" type="text" class="form-control date_type" placeholder="DD-MM-YYYY" />
                    <div class="form-control-feedback frm-cal-icon">
                        <i class="icon-calendar text-muted"></i>
                    </div>
            <?php echo form_error('project_start_date');
                }else{
                    $field_value = date('j M, Y', strtotime($field_value));
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
            ?>
            </div>
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['client_name'])) {
                $field_value = $project_detail_data['client_name'];
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="client_name">Client Name:<?= $label_error; ?></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="client_name" tabindex="4" name="client_name" type="text" class="form-control" placeholder="Client Name" />
            <?php echo form_error('client_name');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
            ?>
            </div>
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['project_expected_end_date'])) {
                $project_expected_end_date = $project_detail_data['project_expected_end_date'];
                $project_expected_end_date = new DateTime($project_expected_end_date);
                $field_value = $project_expected_end_date->format("d-m-Y");
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_expected_end_date">ETA:<?= $label_error; ?></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="project_expected_end_date" tabindex="3" name="project_expected_end_date" type="text" class="form-control date_type" placeholder="DD-MM-YYYY" />
                    <div class="form-control-feedback frm-cal-icon">
                        <i class="icon-calendar text-muted"></i>
                    </div>
            <?php echo form_error('project_expected_end_date');
                }else{
                    $field_value = date('j M, Y', strtotime($field_value));
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
            ?>
            </div>
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['member_count'])) {
                $field_value = $project_detail_data['member_count'];
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left">Members:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12" id="member_count_display"><b>'.$field_value.'</b></label>';
            ?>
            </div>
        </div>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php

            function searchForId($id, $array) {
               foreach ($array as $key => $val) {
                   if ($val['uacc_id'] === $id) {
                       return $val;
                   }
               }
               return null;
            }
            $displayLeaderData = "";
            if (isset($user_active_list) && !empty($user_active_list) && count($user_active_list) > 0) {
                 $selected_user_group = array();
                 $user_group = ($get_project_lead && count($get_project_lead) > 0 ? $get_project_lead : NULL);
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

                if($selected_user_group){
                    foreach ($selected_user_group as $key => $selectedValue) {
                        $getLeaderData = searchForId($selectedValue, $user_active_list);
                        $leaderData[] = $getLeaderData['first_name']. " ".$getLeaderData['last_name'];
                    }
                    if($leaderData){
                        $displayLeaderData = implode(", ",$leaderData);
                    }
                }
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_lead">Project Lead:<?= $label_error; ?></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <div class="multi-select-full">
                      <select class="multiselect-filtering" multiple="multiple" tabindex="5"  name="project_lead[]" id="project_lead" data-placeholder="Select Project Lead">
                         <?php foreach ($user_active_list as $key => $value) {?>
                         <option value="<?=$value['uacc_id']?>" <?php echo ((isset($selected_user_group) && count($selected_user_group) > 0 && in_array($value['uacc_id'], $selected_user_group)) ? "selected='selected'" : ""); ?>> <?=$value['first_name'].' '.$value['last_name']?>
                         </option>
                         <?php }?>
                      </select>
                    </div>
                 <?php echo form_error('project_lead');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$displayLeaderData.'</b></label>';
                } 
            ?>
            </div>
        </div>
    <?php if($allow_edit){ ?>    
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 text-nowrap pro-label-left">Actual Costing:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.round($displayActualCost, 2).'</b></label>';
            ?>
            </div>
        </div>
    <?php } ?>    
    <?php if($allow_edit){ ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left">Ideal Costing:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.round($displayIdealCost, 2).'</b></label>';
            ?>
            </div>
        </div>
    <?php } ?>
    <?php if($allow_edit){ ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['project_budget'])) {
                $field_value = $project_detail_data['project_budget'];
            }
            ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_budget">Budget:<?= $label_error; ?></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="project_budget" onkeypress="return isNumberCheck(event,'project_budget')" tabindex="6" name="project_budget" type="text" class="form-control" placeholder="Project Budget" />
            <?php echo form_error('project_budget');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
            ?>
            </div>
        </div>
    <?php } ?>
    
    <!-- IF User edit permission then show this div rest not show this div -->
    <?php if($allow_edit){ ?> 
        <!-- All new Field DIV start -->
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12"> <!-- Start new changes -->
            <?php
                $field_value = NULL;
                if (isset($project_detail_data['cr_hour_rate'])) {
                    $field_value = $project_detail_data['cr_hour_rate'];
                }
                ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="cr_hour_rate">CR Hourly Rate(US $):<span class="require-sym">*</span>
            </label>
            <div class="col-md-4 col-sm-4 col-xs-4">
                <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="cr_hour_rate" tabindex="4" name="cr_hour_rate" type="text" class="form-control" onkeypress="return isNumberCheck(event,'cr_hour_rate')" placeholder="CR Hourly Rate(US $)" />
                <?php echo form_error('cr_hour_rate');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
                ?>
            </div>
        </div>

        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
                $field_value = NULL;
                if (isset($project_detail_data['warranty_period'])) {
                    $field_value = $project_detail_data['warranty_period'];
                }
                ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="warranty_period">Warranty Period (in weeks):<span class="require-sym">*</span>
            </label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="warranty_period" name="warranty_period" type="text" onkeypress="return isNumberCheck(event,'warranty_period')" class="form-control" placeholder="Warranty Period (in weeks)" />
                    <?php echo form_error('warranty_period');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
                ?>
            </div>
        </div>

        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
                $field_value = NULL;
                if (isset($project_detail_data['uat_period'])) {
                    $field_value = $project_detail_data['uat_period'];
                }
                ?>
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="uat_period">UAT Period (in weeks):<span class="require-sym">*</span>
            </label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
                if($allow_edit){ ?>
                    <input value="<?php echo $field_value; ?>" id="uat_period" name="uat_period" type="text" onkeypress="return isNumberCheck(event,'uat_period')" class="form-control" placeholder="UAT Period (in weeks)" />
                    <?php echo form_error('uat_period');
                }else{
                    echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$field_value.'</b></label>';
                } 
                ?>
            </div>
        </div>

        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="account_manager_id">Account Manager<span class="require-sym">*</span></label>
            <div class="col-md-4 col-sm-4 col-xs-4">
            <?php
            if($allow_edit){ ?>
                <select class="select-search form-control" name="account_manager_id" id="account_manager_id" required=""  data-parsley-required-message="Please select account manager" data-parsley-errors-container="#ass-error" data-placeholder="Select Account manager">
                <?php
                if (isset($user_active_list) && !empty($user_active_list)) {
                    $user_group = $project_detail_data['account_manager_id'];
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
                <div id="ass-error"></div>
                <?php echo form_error('account_manager_id'); 
            }else{
                if (isset($user_active_list) && !empty($user_active_list)) {
                    $user_group = $project_detail_data['account_manager_id'];
                    if(isset($user_group) && !empty($user_group)){
                        foreach ($user_active_list as $key => $value) {
                            if(isset($user_group) && intval($user_group) == intval($value['uacc_id'])){
                                $displayName = ucfirst($value['first_name'])." ".ucfirst($value['last_name']);
                            }
                        }
                        echo '<label class="control-label col-lg-12 col-md-12 col-sm-12 col-xs-12"><b>'.$displayName.'</b></label>';
                    }
                }
            }
            ?>
            </div>
        </div> <!-- End new changes -->

        
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 div-sprint"> <!-- Start Dynamic field div -->
            <div class="main-sprint-div main-div-css pannalclass">
                <div class="sprint-container col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <?php 
                    if($sprint_data){
                        $allCountVal = count($sprint_data);
                    }
                for ($i=0; $i < $allCountVal; $i++) { //all count value. ?>
                    <div class="row d-flex sprint-contain" data-id="<?= $i; ?>">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <?php if($i == 0){ ?>
                            <label>Sprint Details:<span class="require-sym">*</span> </label> 
                        <?php } ?>
                        <?php
                        if($allow_edit){ ?>
                            <input type="text" class="hidden" name="indexArray[]" id="indexArray-<?= $i; ?>" value="<?= $i; ?>">
                            <input type="text" value="<?php echo $sprint_data[$i]['sprint_name']; ?>" id="sprint_name-<?= $i; ?>" data-id="<?= $i; ?>" name="sprint_name[]" class="form-control sprint-name-cls" placeholder="Sprint Name">
                            <input type="hidden" id = "sprint_id" name="sprint_id[]" value="<?= $sprint_data[$i]['id']; ?>">
                            <?php echo form_error('sprint_name['.$i.']'); ?>
                            <div id="sprint-name-err-<?= $i; ?>" class="sprint-error"></div>
                        <?php } else{
                            echo '<label class="control-label block-dynamic"><b>'.$sprint_data[$i]['sprint_name'].'</b></label>';
                        }?>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                        <?php if($i == 0){ ?>
                            <label>Duration(in weeks):<span class="require-sym">*</span></label>
                        <?php } ?>
                        <?php
                        if($allow_edit){ ?>
                            <input id="duration-<?= $i; ?>" value="<?php echo $sprint_data[$i]['duration']; ?>" name="duration[]" type="text" data-id="1" class="form-control sprint-duration-cls" onkeypress="return isNumberCheck(event,'duration',0)" placeholder="Duration(in weeks)"/>
                            <?php echo form_error('duration['.$i.']'); ?>
                            <div id="sprint-duration-err-<?= $i; ?>" class="sprint-error"></div>
                        <?php } else{
                            echo '<label class="control-label block-dynamic"><b>'.$sprint_data[$i]['duration'].'</b></label>';
                        }?>
                        </div>
                        
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <?php if($i == 0){ ?>
                            <label>Payment Release After Sprint:<span class="require-sym">*</span></label>
                        <?php } ?>
                        <?php
                        if($allow_edit){ ?>
                            <select class="select-search form-control payment_select" name="payment_release[]" id="payment_release-<?= $i; ?>" data-id="<?= $i; ?>" data-placeholder="Select Payment Release">
                            <option value='' selected='selected' disabled='disabled'>Payment Release</option>
                            <option value="1" <?php if($sprint_data[$i]['payment_release']==1){echo "selected";} ?>>YES</option>
                            <option value="0" <?php if($sprint_data[$i]['payment_release']==0){echo "selected";} ?>>NO</option>
                            </select> 
                            <?php echo form_error('payment_release['.$i.']'); ?>
                            <div id="payment-err-<?= $i; ?>" class="sprint-error"></div>
                        <?php } else{
                            if($sprint_data[$i]['payment_release']==1){
                                echo '<label class="control-label block-dynamic"><b>'."YES".'</b></label>';
                            }
                            if($sprint_data[$i]['payment_release']==0){
                                echo '<label class="control-label block-dynamic"><b>'."NO".'</b></label>';
                            }
                        }
                        ?>
                        </div>
                        
                        <?php
                        if($allow_edit){ ?>
                            <?php if($sprint_data && $i != 0){ ?>
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>
                            <?php }
                        } ?>
                    </div> 
                <?php }?>

                </div> 
                <?php
                    if($allow_edit){ ?>
                    <div class="sprint-add-btn">
                        <span class="glyphicon glyphicon-plus-sign sprint_add sprint-add-row"></span>
                    </div>
                <?php } ?>
            </div>
        </div> <!-- END dynamic field div -->
         <!-- END dynamic field div -->
         <?php } ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12"> <!-- Description Div Start -->
            <?php
            $field_value = NULL;
            if (isset($project_detail_data['project_description'])) {
                $field_value = $project_detail_data['project_description'];
            }
            ?>
            <label class="control-label text-left col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="project_description">Description:<?= $label_error; ?></label>
            <div class="col-md-10 col-sm-10 col-xs-10" style="width: 90%;">
            <?php
                if($allow_edit){ ?>
                    <textarea id="project_description" rows="5" tabindex="7" name="project_description" type="text" class="form-control ck-textarea"><?php echo $field_value; ?></textarea>
            <?php echo form_error('project_description');
                }else{
                    echo '<label class="control-label only-read-label col-lg-12 col-md-12 col-sm-12 col-xs-12">'.html_entity_decode($field_value).'</label>';
                } 
            ?>
            </div>
        </div>
        <?php if($allow_edit){ ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="page-header page-header-default" style="margin-bottom: 22px;">
                <div class="page-header-content">
                    <div class="page-title">
                    <h3><span class="text-semibold">
                    Projects Margin Settings
                    </span></h3>
                        <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php
            $field_value = NULL;
            if (isset($project_detail_data['margin_up_to_thirty'])) {
                $field_value = $project_detail_data['margin_up_to_thirty'];
            }
            ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="margin_up_to_thirty">Green:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
                    <input value="<?php echo $field_value; ?>" id="margin_up_to_thirty" tabindex="2" name="margin_up_to_thirty" type="text" class="form-control" placeholder="Enter  Green Margin" />
            </div>
        </div>
        <?php
        $field_value = NULL;
            if (isset($project_detail_data['margin_up_to_twenty'])) {
                $field_value = $project_detail_data['margin_up_to_twenty'];
            }
            ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="margin_up_to_twenty">Amber:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
                    <input value="<?php echo $field_value; ?>" id="margin_up_to_twenty" tabindex="2" name="margin_up_to_twenty" type="text" class="form-control" placeholder="Enter  Amber Margin" />
            </div>
        </div>
        <?php
        $field_value = NULL;
            if (isset($project_detail_data['margin_up_to_ten'])) {
                $field_value = $project_detail_data['margin_up_to_ten'];
            }
            ?>
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="margin_up_to_ten">Orange:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
                    <input value="<?php echo $field_value; ?>" id="margin_up_to_ten" tabindex="2" name="margin_up_to_ten" type="text" class="form-control" placeholder="Enter  Amber Margin" />
            </div>
        </div>
        <?php
        // $field_value = NULL;
        //     if (isset($project_detail_data['margin_over'])) {
        //         $field_value = $project_detail_data['margin_over'];
        //     }
            ?>
        <!-- <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label class="control-label col-lg-2 col-md-2 col-sm-2 col-xs-2 pro-label-left" for="margin_over">Red:</label>
            <div class="col-md-4 col-sm-4 col-xs-4">
                    <input value="<?php echo $field_value; ?>" id="margin_over" tabindex="2" name="margin_over" type="text" class="form-control" placeholder="Enter  Amber Margin"/>
            </div>
        </div> -->
        <?php } ?>    
        <!-- <div class="form-group">
            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="allow_pms_leave_deduction">Amber :<span class="required">*</span></label>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <?php
                $field_value = NULL;
                $temp_value = set_value('allow_pms_leave_deduction');
                if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                } else {
                    $field_value = ($is_update ? $update_data[0]['allow_pms_leave_deduction'] : NULL);
                }
                ?>
                <input name="amber_margin" id="amber_margin" placeholder="Enter enter Amber Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter Amber Margin">
                <?php echo form_error('allow_pms_leave_deduction'); ?>
            </div>
        </div>
        <div clas-s="form-group">
            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="allow_pms_leave_deduction">Orange :<span class="required">*</span></label>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <?php
                $field_value = NULL;
                $temp_value = set_value('allow_pms_leave_deduction');
                if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                } else {
                    $field_value = ($is_update ? $update_data[0]['allow_pms_leave_deduction'] : NULL);
                }
                ?>
                <input name="orange_margin" id="orange_margin" placeholder="Enter enter Orange Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter Orange Margin">
                <?php echo form_error('allow_pms_leave_deduction'); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="allow_pms_leave_deduction">Red :<span class="required">*</span></label>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <?php
                $field_value = NULL;
                $temp_value = set_value('allow_pms_leave_deduction');
                if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                } else {
                    $field_value = ($is_update ? $update_data[0]['allow_pms_leave_deduction'] : NULL);
                }
                ?>
                <input name="red_margin" id="red_margin" placeholder="Enter enter Red Margin" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please Enter enter Red Margin">
                <?php echo form_error('allow_pms_leave_deduction'); ?>
            </div>
        </div> -->
        <?php if($allow_edit){  ?>
        <div class="modal-footer resig-frm-footer">
            <a href="<?php echo $back; ?>" class="btn btn-danger details-form-cancel-btn">Cancel</a>
            <button type="submit" class="btn btn-success" id="details_submit_button" name="details_submit_button"><i style="display:none;" class="icon-spinner4 spinner position-left" id="details-frm-btn-loader"></i>Save</button>
        </div>
        <?php } ?>
    </div>
</form> 

<script type="text/javascript" src="<?php echo base_url(). 'assets/js/jquery-ui.min.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_select2.js'; ?>"></script>


<script type="text/javascript">
var indexArray = [0];
var getDynamicResponse = false;

//Date picker
$( document ).ready(function() {
var allow_edit = "<?php echo $allow_edit; ?>";
var pro_id = "<?php echo $pro_id; ?>";

    $(".date_type").datetimepicker({
        format: 'DD-MM-YYYY',
    });
    $('#project_start_date').on("dp.change", function (e) {
        $('#project_expected_end_date').data("DateTimePicker").minDate(e.date);
    });
    $('#project_expected_end_date').on("dp.change", function (e) {
        $('#project_start_date').data("DateTimePicker").maxDate(e.date);
    });   

    //project description CK Editor
    if(allow_edit){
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

        //Remove ckeditor error when enter value
        CKEDITOR.instances.project_description.on('key', function () {
          CKEDITOR.instances.project_description.updateElement();
          var project_description = $('#project_description').val();
            if(project_description.length > 0 ){
              $('#project_description-error').remove();   
            }
        });
    }

    //on multi select dropdown select remove error
    $(document).on('change blur', '#project_lead', function(){
        var project_lead = $('#project_lead').val();
        if(project_lead) {
          $('#project_lead-error').remove();
        }
    });

    //validate detail form and submit data
    $(function() {
        $.validator.addMethod("projectDescriptionValid", function(value, element) {
            var project_description = CKEDITOR.instances.project_description.getData();
            return project_description.length > 0;
        });
        
        // $("details_submit_button").removeAttr("disabled");

        $("#pro_detail_tab_form").validate({
          ignore: [],
          rules: {
            project_start_date: {
                required: true,
            },
            project_expected_end_date: {
                required: true,
            },
            client_name: {
                required: true,
            },
            'project_lead[]': {
                required: true,
            },
            project_budget: {
                required: true,
            },
            project_description: {
                projectDescriptionValid: true,
            },
            cr_hour_rate: {
                required: true,
            },
            warranty_period: {
                required: true,
            },
            uat_period: {
                required: true,
            },
            account_manager_id: {
                required: true,
            },  
        },
        messages: {
            project_start_date: {
                required: "Please enter project start date",
            },
            project_expected_end_date: {
                required: "Please enter project end date",
            },
            client_name: {
                required: "Please enter client name",
            },
            'project_lead[]': {
                required: "Please select project lead",
            },
            project_budget: {
                required: "Please enter project budget",
            },
            project_description: {
                projectDescriptionValid: "Please enter description",
            },
            cr_hour_rate: {
                required: "Please enter cr hourly rate",
            },
            warranty_period: {
                required: "Please enter warranty period (in weeks)",
            },
            uat_period: {
                required: "Please enter uat period (in weeks)",
            },
            account_manager_id: {
                required: "Please enter account manager",
            },
          },
          errorPlacement: function(error, element) {
            if (element.attr("name") == "password" ){
                error.insertAfter("#form_modal_create_pass .pass-input-cls");
            }// Unstyled checkboxes, radios
            else if (element.parents('div').hasClass('multi-select-full')) {
                error.appendTo(element.parent());
            }
            else if (element.hasClass('ck-textarea')){
                error.insertAfter("#cke_project_description");       
            }
            else {
                error.insertAfter(element);
            }
          },
          submitHandler: function(form) {
            var checkResult = dynamicFieldValidation();
            if(checkResult){
                return false;
            }
            CKEDITOR.instances.project_description.updateElement();
            var is_details = true;
            var publish_status = ($('#publish_status').prop("checked") == true) ? (1) : '';
              $.ajax({
                  url: '<?php echo $put_detail_link; ?>',
                  type: 'POST',
                  data: $(form).serialize()+ '&pro_id=' + pro_id+'&is_details='+is_details+'&publish_status='+publish_status,
                  dataType: "json",
                  beforeSend: function () {
                      $('#details_submit_button').attr('disabled', 'disabled');
                      $('#details-frm-btn-loader').show();
                      waitingDialog.show();
                  },
                  success: function(returnData) {
                    //Detail page load after get response from Ajax
                        waitingDialog.show('Please Wait...');
                        var pro_para = {'pro_id': pro_id}
                        $("#details-tab-content").load(load_details_page, {'pro_para':pro_para}, function(data, status, jqXGR) { 
                            waitingDialog.hide();
                        });
                        
                      if (returnData.is_success) {
                        show_stack('success',returnData.msg_string);
                        setTimeout(function() {
                           $('.alert.bg-success').fadeOut();
                        }, 2000);
                      } else {
                        show_stack('error',returnData.msg_string);
                      }
                  },
                  complete: function () {
                      $("#details_submit_button").removeAttr("disabled");
                      $('#details-frm-btn-loader').hide();
                      waitingDialog.hide();
                  }           
              });
          }

        });
    });

});    

$("#details-frm-btn-loader").click(function(){ // onclick save button to add dynamic field validation 
    getDynamicResponse = dynamicFieldValidation(); //call dynamicfieldvalidation fun
});

function dynamicFieldValidation(){ /* Check client side dynamic field validation */
    sprintErrorStatus = false;
    $(".sprint-name-cls").each(function(){
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var sprint_name = $(this).val();         
        if (!sprint_name) {
            sprintErrorStatus = true;
            $("#sprint-name-err-"+dataId).html("Please enter sprint");
        }
    });

    $(".sprint-duration-cls").each(function(){
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var duration = $(this).val();         
        if (!duration) {
            sprintErrorStatus = true;
            $("#sprint-duration-err-"+dataId).html("please enter duration in weeks");
        }
    }); 

    $(".payment_select").each(function(){
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var payment_release = $(this).val();      
        if (!payment_release) {
            sprintErrorStatus = true;
            $("#payment-err-"+dataId).html("please select release payment");
        }
    });

    return sprintErrorStatus;
} /* END FUN.. */
    // sprint outer repiter
    /**$(function() {
        $('.sprint_add').on('click', function( e  ) { //on click (+) button to create dynamic field
            var getErrDataId = $( this ).parent().parent().children().find("div.sprint-contain:last").attr("data-id");
            var sprintErrorStatus = false;
            var sprint_name = $('#milestone_name-'+getErrDataId+'-'+getErrDataId).val(); 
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
            if(sprintErrorStatus){
                return false;
            } //end validation code.

            lastEl = getErrDataId;
            indexArray.push(++lastEl);
            e.preventDefault();
            var durTemp = "'duration'";

            var htmlData = '<div class="row d-flex sprint-contain" data-id="'+lastEl+'">'; //main sprint div

            htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><input type="text" class="hidden" name="indexArray[]" id="indexArray-'+lastEl+'" value="'+lastEl+'"><input type="text" id="milestone_name-'+lastEl+'" data-id="'+lastEl+'" name="milestone_name[]" class="form-control sprint-name-cls" placeholder="Milestone Name"><div id="sprint-name-err-'+lastEl+'" class="sprint-error"></div> </div>';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input id="duration-'+lastEl+'" data-id="'+lastEl+'" name="duration[]" type="text" class="form-control sprint-duration-cls" onkeypress= "return isNumberCheck(event,'+ durTemp +','+lastEl+')" placeholder="Duration(in weeks)"/><div id="sprint-duration-err-'+lastEl+'" class="sprint-error"></div></div>';

            htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>';

            htmlData += '</div>';
            $(htmlData).appendTo( '.sprint-container' ); //apend div
            initializeSprintFunctions();

        });
        // $(document).on('click', '.remove', function( e ) { //on click (-) button to remove dynamic field
        //     e.preventDefault();
        //     $(this).closest( 'div.sprint-contain' ).remove();
        // }); //End

        $(document).on('click', '.remove', function(e) {
            e.preventDefault();
            var parent = $(this).closest('[data-id]'); // Get the closest parent with data-id
            var getDataId = parent.attr('data-id'); // Get the data-id of the parent
            
            // Remove the parent element
            parent.remove();
            
            // Remove subsequent sibling elements with the same data-id
            parent.nextAll('[data-id="' + getDataId + '"]').remove();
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

        $(document).on('change',".payment_select", function(){ //duration week remove error.
            var getDataIndex = $(this).closest(".sprint-contain").attr("data-id");
            var payment_release = $("#payment_release-"+getDataIndex).val();

            if(payment_release){
                $('#payment-err-'+getDataIndex).hide();
            }else{
                $('#payment-err-'+getDataIndex).show();
            } 
        }); //End this code

    });
    // sprint  innner repiter
    $(function() {
        $('.sprint_add_inner').on('click', function( e  ) { //on click (+) button to create dynamic field
            var getErrDataId = $( this ).parent().parent().children().find("div.sprint-contain_inner:last").attr("data-id");
            var sprintErrorStatus = false;
            var sprint_name = $('#sprint_name_inner-'+getErrDataId).val(); 
            var duration = $("#duration_inner-"+getErrDataId).val();

            //Check jquery validation
            if (!sprint_name) {
                sprintErrorStatus = true;
                $("#sprint-name-err-inner-"+getErrDataId).html("please enter sprint");
            }
            if (!duration) {
                sprintErrorStatus = true;
                $("#sprint-duration-err-inner-"+getErrDataId).html("please enter duration in weeks");
            }
            if(sprintErrorStatus){
                return false;
            } //end validation code.

            lastEl = getErrDataId;
            indexArray.push(++lastEl);
            e.preventDefault();
            var durTemp = "'duration'";

            var htmlData = '<div class="row d-flex sprint-contain_inner" data-id="'+lastEl+'">'; //main sprint div

            htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><input type="text" class="hidden" name="indexArray[]" id="indexArray-'+lastEl+'" value="'+lastEl+'"><input type="text" id="sprint_name_inner-'+lastEl+'" data-id="'+lastEl+'" name="sprint_name[]" class="form-control sprint-name-cls-inner" placeholder="Sprint Name"><div id="sprint-name-err-inner-'+lastEl+'" class="sprint-error"></div> </div>';

            htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input id="duration-'+lastEl+'" data-id="'+lastEl+'" name="duration[]" type="text" class="form-control sprint-duration-cls-inner" onkeypress= "return isNumberCheck(event,'+ durTemp +','+lastEl+')" placeholder="Duration(in weeks)"/><div id="sprint-duration-err-inner-'+lastEl+'" class="sprint-error"></div></div>';

            htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>';

            htmlData += '</div>';

            $(htmlData).appendTo( '.sprint-container_inner' ); //apend div

            $(".select").select2(); //Add Select2 dynamically class.
        });

        $(document).on('click', '.remove', function( e ) { //on click (-) button to remove dynamic field
            e.preventDefault();
            $(this).closest( 'div.sprint-contain_inner' ).remove();
        }); //End

        $(document).on("keypress keyup keydown", ".sprint-name-cls-inner", function () {   //sprint detail remove error code  
            var getDataIndex = $(this).attr('data-id');
            var sprint_name = $('#sprint_name_inner-'+getDataIndex).val(); 
            if(sprint_name){
                $('#sprint-name-err-inner-'+getDataIndex).hide();
            }else{
                $('#sprint-name-err-inner-'+getDataIndex).show();
            }
        }); //End this code

        $(document).on("keypress keyup keydown", ".sprint-duration-cls-inner", function () { //duration week remove error.
            var getDataIndex = $(this).closest(".sprint-contain_inner").attr("data-id");
            var sprint_duration = $('#duration-'+getDataIndex).val(); 

            if(sprint_duration){
                $('#sprint-duration-err-inner-'+getDataIndex).hide();
            }else{
                $('#sprint-duration-err-inner-'+getDataIndex).show();
            } 
        }); //End this code

        $(document).on('change',".select_inner", function(){ //duration week remove error.
            var getDataIndex = $(this).closest(".sprint-contain_inner").attr("data-id");
            var payment_release = $("#payment_release-inner-"+getDataIndex).val();

            if(payment_release){
                $('#payment-err-inner-'+getDataIndex).hide();
            }else{
                $('#payment-err-inner-'+getDataIndex).show();
            } 
        }); //End this code
    });
    //function for new inner repeater field
    function initializeSprintFunctions(){
        var getErrDataId = $( '.sprint_add' ).parent().parent().children().find("div.sprint-contain:last").attr("data-id");    
        var sprintErrorStatus = false;
        var sprint_name = $('#sprint_name_inner-'+getErrDataId).val(); 
        var duration = $("#duration_inner-"+getErrDataId).val();
        var payment_release = $("#payment_release_inner-"+getErrDataId).val();

        //Check jquery validation
        if (!sprint_name) {
            sprintErrorStatus = true;
            $("#sprint-name-err-inner-"+getErrDataId).html("please enter sprint");
        }
        if (!duration) {
            sprintErrorStatus = true;
            $("#sprint-duration-err-inner-"+getErrDataId).html("please enter duration in weeks");
        }
        if(sprintErrorStatus){
            return false;
        } //end validation code.
        // alert(sprintErrorStatus);
        lastEl = getErrDataId;
        // indexArray.push(++lastEl);
        // console.log(lastEl);return false;
        var durTemp = "'duration'";
        var inner_btn = " ";

        var htmlData = '<div class="m-10 main-sprint-div main-div-css pannalclass"><div class="sprint-container_inner" data-id="'+lastEl+'">'; //main sprint div

        htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><input type="text" class="hidden" name="indexArray[]" id="indexArray-'+lastEl+'" value="'+lastEl+'"><input type="text" id="sprint_name_inner-'+lastEl+'" data-id="'+lastEl+'" name="sprint_name[]" class="form-control sprint-name-cls-inner" placeholder="Sprint Name"><div id="sprint-name-err-inner-'+lastEl+'" class="sprint-error"></div> </div>';

        htmlData += '<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"><input id="duration-'+lastEl+'" data-id="'+lastEl+'" name="duration[]" type="text" class="form-control sprint-duration-cls-inner" onkeypress= "return isNumberCheck(event,'+ durTemp +','+lastEl+')" placeholder="Duration(in weeks)"/><div id="sprint-duration-err-inner-'+lastEl+'" class="sprint-error"></div></div>';

        htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>';

        htmlData += '</div><div class="sprint-add-btn" onclick="initializeSprintFunctions()"> <span class="glyphicon glyphicon-plus-sign sprint_add_inner sprint-add-row"></span></div></div>';
        $(htmlData).appendTo( '.sprint-container' ); //apend div

    } **/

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

        htmlData += '<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12"><select class="select form-control payment_select" data-id="'+lastEl+'" name="payment_release[]" id="payment_release-'+lastEl+'" data-placeholder="Select Payment Release"><option value="" selected="selected" disabled="disabled">Payment Release</option><option value = 1>YES</option><option value = 0>NO</option></select> <div id="payment-err-'+lastEl+'" class="sprint-error"></div></div>';

        htmlData += '<div class="col-lg-1 col-md-1 col-sm-6 col-xs-6"><span class="glyphicon glyphicon-minus-sign remove sprint-remove-row"></span></div>';

        htmlData += '</div>';

        $(htmlData).appendTo( '.sprint-container' ); //apend div

        $(".select").select2(); //Add Select2 dynamically class.
    });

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
            
        
    }); //End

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

    $(document).on('change',".payment_select", function(){ //duration week remove error.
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
        }   
    }
    return true; 
}

</script>