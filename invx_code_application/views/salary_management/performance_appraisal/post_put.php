<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $child = NULL;
    $delete_link = NULL;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
    
        $delete_link = $cnt["url"] . "delete/";
    }
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
    }
    $is_admin = $this->auth->is_admin();
    $back = base_url() . "salary/performance_appraisal";
    $appraisal_letter_key = $this->appraisal_letter_key;
    ?>
<style type="text/css">
    #display_appraisal_div{
    margin-bottom: 20px;
    }
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php
                    if ($is_update) {
                        echo "<h2>" . "Update " . $cnt["full_title"] . "</h2>";
                    } else {
                        echo "<h2>" . "Add " . $cnt["full_title"] . "</h2>";
                    }
                    ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_uacc_id">User Account<span class="required">*</span></label>
                        <div class="col-lg-6 col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <select class="select" name="spap_uacc_id" id="spap_uacc_id" required="" data-parsley-errors-container="#user-error" data-placeholder="Select User Account" data-parsley-required-message="Please select user account">
                            <?php
                                $get_user_active_short_list = get_user_active_short_list();
                                
                                if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                                    $user_group = set_value('spap_uacc_id');
                                    if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['spap_uacc_id'] : NULL);
                                    }
                                    echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select user account</option>";
                                    foreach ($get_user_active_short_list as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
                                    }
                                } else {
                                    echo "<option value='' >Select user account</option>";
                                }
                                ?>
                            </select>
                            <?php echo form_error('spap_uacc_id'); ?>
                            <div id="user-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_applicable_date');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                if ($is_update) {
                                    if (isset($update_data['spap_applicable_date']) && !empty($update_data['spap_applicable_date'])) {
                                        $spap_applicable_date = new DateTime($update_data['spap_applicable_date']);
                                        $field_value = $spap_applicable_date->format("m/Y");
                                    }
                                }
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_applicable_date">Appraisal Given Month<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_applicable_date"  name="spap_applicable_date"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" autocomplete="off" placeholder="Appraisal Given Month" data-parsley-required-message="Please select appraisal given month"/>
                            <?php echo form_error('spap_applicable_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_old_salary');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_old_salary'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_old_salary">Current CTC<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_old_salary"  name="spap_old_salary"  type="text" required="required" class="form-control col-md-7 col-xs-12" readonly="readonly" placeholder="Current CTC" data-parsley-required-message="The Current CTC field is required"/>
                            <?php echo form_error('spap_old_salary'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_increment_type');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_increment_type'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_increment_type">Appraisal By</label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <label class="radio-inline">
                            <input type="radio" value="1" name="spap_increment_type" class="styled"
                                <?php echo ((intval($field_value) === intval(1)) ? "checked='checked'" : NULL); ?>
                                > By Percentage(%)
                            </label>
                            <label class="radio-inline">
                            <input type="radio" value="2" name="spap_increment_type" class="styled"
                                <?php echo ((intval($field_value) === intval(2)) ? "checked='checked'" : NULL); ?>
                                > By Amount
                            </label>
                            <?php echo form_error('spap_increment_type'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_increment_percentage');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_increment_percentage'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_increment_percentage">Percentage(%) <span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_increment_percentage"  name="spap_increment_percentage"  type="text" required="required" class="form-control" placeholder="Percentage(%)" data-parsley-required-message="Please enter percentage"/>
                            <?php echo form_error('spap_increment_percentage'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_increment_amount');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_increment_amount'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_increment_amount">Amount <span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_increment_amount"  name="spap_increment_amount"  type="text" required="required" class="form-control" placeholder="Amount" data-parsley-required-message="Please enter amount"/>
                            <?php echo form_error('spap_increment_amount'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_new_salary');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_new_salary'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_new_salary">New CTC <span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_new_salary"  name="spap_new_salary"  type="text" required="required" class="form-control col-md-7 col-xs-12" readonly="readonly" placeholder="New CTC" data-parsley-required-message="The New CTC is required"/>
                            <?php echo form_error('spap_new_salary'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_next_increment_date');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                if ($is_update) {
                                    if (isset($update_data['spap_next_increment_date']) && !empty($update_data['spap_next_increment_date'])) {
                                        $spap_next_increment_date = new DateTime($update_data['spap_next_increment_date']);
                                        $field_value = $spap_next_increment_date->format("m/Y");
                                    }
                                }
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_next_increment_date">Next Incement<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_next_increment_date"  name="spap_next_increment_date"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" placeholder="Next Incement" data-parsley-required-message="Please select next increment"/>
                            <?php echo form_error('spap_next_increment_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_app_letter_temp_id">Appraisal letter<span class="required">*</span></label>
                        <div class="col-lg-6 col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <select class="select" name="spap_app_letter_temp_id" id="spap_app_letter_temp_id" required="" data-parsley-errors-container="#appraisal-letter-error" data-placeholder="Select Appraisal Letter" data-parsley-required-message="Please select appraisal letter">
                            <?php
                                $get_appraisal_temps = get_letter_templates($appraisal_letter_key);
                                if (isset($get_appraisal_temps) && !empty($get_appraisal_temps) && count($get_appraisal_temps) > 0) {
                                    $user_group = set_value('spap_app_letter_temp_id');
                                    if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['spap_app_letter_temp_id'] : NULL);
                                    }
                                    if(count($get_appraisal_temps) > 1){
                                        echo "<option disabled='disabled' value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Select appraisal letter</option>";
                                    }
                                    foreach ($get_appraisal_temps as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['uacc_id'])) ? "selected='selected'" : "") . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                    }
                                } else {
                                    echo "<option value='' >Select appraisal letter</option>";
                                }
                                ?>
                            </select>
                            <?php echo form_error('spap_app_letter_temp_id'); ?>
                            <div id="appraisal-letter-error"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_app_letter_date');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                if ($is_update) {
                                    if (isset($update_data['spap_app_letter_date']) && !empty($update_data['spap_app_letter_date'])) {
                                        $spap_app_letter_date = new DateTime($update_data['spap_app_letter_date']);
                                        $field_value = $spap_app_letter_date->format("d-m-Y");
                                    }
                                }
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_app_letter_date">Appraisal letter to date<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="spap_app_letter_date"  name="spap_app_letter_date"  type="text" required="required" class="form-control col-md-7 col-xs-12 to-date-letter" placeholder="Appraisal letter date" data-parsley-required-message="Please select appraisal letter date"/>
                            <?php echo form_error('spap_app_letter_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('spap_description');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['spap_description'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spap_description">Description:<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <textarea rows="5" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> description" id="spap_description" name="spap_description"  class="form-control"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('spap_description'); ?>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="row" id="display_appraisal_div" <?php  if (!$is_update) { ?> style="display: none;" <?php } ?> >
                        <div class="clearfix"></div>
                        <h2 class="text-semibold panel-title theme-color" style="margin-bottom: 10px; margin-top: 10px;">
                            <center>Appraisal Informations</center>
                        </h2>
                        <table id="user_appraisal_table" class="table datatable-basic" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Title</th>
                                    <th >Old Ctc</th>
                                    <th >Appraisal(%)</th>
                                    <th >Appraisal Amount</th>
                                    <th >New Ctc</th>
                                    <th >Appraisal Given Month</th>
                                    <th >Next Increment</th>
                                    <th >Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if (isset($output_data, $output_data["appraisal_data"]) && !empty($output_data["appraisal_data"]) && count($output_data["appraisal_data"]) > 0) {
                                        $sr_no = 1; 
                                        foreach ($output_data["appraisal_data"] as $key => $value) {
                                    
                                            $id = $value["spap_id"];
                                            $title = ucfirst($value["first_name"]) . " " . ucfirst($value["last_name"]);
                                            $created_date = new DateTime($value["spap_created_date"]);
                                            $update_date = new DateTime($value["spap_updated_date"]);
                                    
                                            $spap_applicable_date = new DateTime($value["spap_applicable_date"]);
                                            $spap_next_increment_date = new DateTime($value["spap_next_increment_date"]);
                                            $disabled_date = date('Y-m-d', strtotime('+1 month', strtotime($value["spap_applicable_date"]))); 
                                            $disabled_date = date('Y/m/d', strtotime("+10 days", strtotime($disabled_date)));
                                            $today = date("Y/m/d");
                                            //$today = "2019/10/09";
                                    
                                            $td7_str = $edit_str = NULL;
                                            $delete_str = NULL;
                                            $temp_put_link = "javascript:;";
                                    
                                            $temp_profile_link = $profile_link . $value["spap_uacc_id"];
                                            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                                //$temp_put_link = $put_link . $id."/".$value["spap_uacc_id"];
                                                $temp_put_link = base_url()."salary/performance_appraisal/put/" . $id."/".$value["spap_uacc_id"];
                                                //if ($today < $disabled_date) {
                                                if ($value["is_edit"] == 1) {    
                                                    $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                                                }
                                            }
                                    
                                            if ($this->auth->is_privileged($child["privilege_key"], $this->load->get_var("can_delete"))) {
                                                //if ($today < $disabled_date) {
                                                if ($value["is_edit"] == 1) {     
                                                    $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' data-id='" . $id . "' ><i class='icon-bin font-lg'></i></a></li>";
                                                }    
                                            }
                                    
                                            echo '<tr data-id="' . $id . '">';
                                            echo "<td>".$sr_no."</td>";
                                            //echo "<td><a target='_blank' href='" . $temp_profile_link . "'>" . $title . "</a></td>";
                                            echo "<td>" . $title . "</td>";
                                            echo "<td >" . "&#8377; " . number_format($value["spap_old_salary"]) . "</td>";
                                            echo "<td >" . number_format($value["spap_increment_percentage"]) . "</td>";
                                            echo "<td >" . "&#8377; " . number_format($value["spap_increment_amount"]) . "</td>";
                                            echo "<td >" . "&#8377; " . number_format($value["spap_new_salary"]) . "</td>";
                                            echo "<td  data-order='" . $spap_applicable_date->getTimestamp() . "'>" . $spap_applicable_date->format('F,Y') . "</td>";
                                            echo "<td  data-order='" . $spap_next_increment_date->getTimestamp() . "'>" . $spap_next_increment_date->format('F,Y') . "</td>";
                                            //echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>";
                                            echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . /* $delete_str . */ "</ul></td>";
                                            echo '</tr>';
                                            $sr_no++;
                                        }
                                    }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail"  id="submit">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger" >Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<!-- for datatable code -->
<script type="text/javascript">
    function get_user_salary(event) {
        var uacc_ext_designation = parseFloat($("#spap_uacc_id").val());
    
        if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null) {
            var select_str = '';
            $('#display_appraisal_div').hide();
            $("#spap_old_salary").val("");
         if(!isNaN(uacc_ext_designation)){
            $.ajax({
                url: "<?php echo $cnt["url"]; ?>" + "get_user_salary/" + uacc_ext_designation,
                data: $("#select_branch_form").serialize(),
                type: "GET",
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (typeof returnData !== "undefined" && returnData !== null) {
                        if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null) {
                            if (returnData.is_success === true) {
                                if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null) {
                                    var $return_data = returnData.return_data;
                                    $("#spap_old_salary").val($return_data.uacc_ext_salary);
    
                                    get_user_all_appraisal(returnData);
                                }
                            } else {
                                show_stack('success',returnData.msg_string);
                            }
                        } else {
                            show_stack('error','Server encounter an error');
                        }
                    } else {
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
          }  
        } else {
            show_stack('error','Designation not found');
        }
    }
    
    $("#submit").click(function () {
        // If it is not checked, prevent the default behavior (your submit)
        if (!$('input[name="spap_increment_type"]').is(':checked')) {
           //show_stack('error','Please select Appraisal By');
        }
        // CKEDITOR.instances.spap_description.updateElement();
        // var spap_description = $('#spap_description').val();
        // $('#cke_spap_description').next('.validation-error').remove();

        // var isValid = true;
        // if (spap_description.trim() === '') {
        //     $('<span class="validation-error text-danger">This field is required.</span>').insertAfter('#cke_spap_description');
        //     isValid = false;
        // }

        // if (!isValid) return;

    });
    
    
    function new_salary() {
    
        var spap_increment_type = parseFloat($('input[name="spap_increment_type"]:checked').val());
        var spap_old_salary = parseFloat($('#spap_old_salary').val());
        var spap_increment_percentage = parseFloat($("#spap_increment_percentage").val());
        var spap_increment_amount = parseFloat($("#spap_increment_amount").val());
    
        var new_salary_val = null;
        var new_increment_percentage = null;
        var new_increment_amount = null;
    
    
    
        if (typeof spap_increment_type !== "undefined" && spap_increment_type !== null && spap_increment_type > 0) {
            if (typeof spap_old_salary !== "undefined" && spap_old_salary !== null && spap_old_salary > 0) {
                if (spap_increment_type == 1) {
                    var raw_val = $("#spap_increment_percentage").val();
                    if (raw_val === "-") return; // Allow typing minus sign
                    
                    if (typeof spap_increment_percentage !== "undefined" && spap_increment_percentage !== null && !isNaN(spap_increment_percentage)) {
                        new_increment_percentage = spap_increment_percentage;
                        new_increment_amount = parseFloat(parseFloat(spap_old_salary * spap_increment_percentage) / 100);
                        new_salary_val = spap_old_salary + new_increment_amount;
                    } else {
                        if(raw_val !== "") show_stack('warning','Appraisal percentage is invalid');
                    }
                } else if (spap_increment_type == 2) {
                    var raw_val = $("#spap_increment_amount").val();
                    if (raw_val === "-") return; // Allow typing minus sign

                    if (typeof spap_increment_amount !== "undefined" && spap_increment_amount !== null && !isNaN(spap_increment_amount)) {
                        new_increment_amount = spap_increment_amount;
                        new_increment_percentage = parseFloat(parseFloat(spap_increment_amount * 100) / spap_old_salary);console.log(new_increment_percentage)
                        new_increment_percentage = parseFloat(new_increment_percentage).toFixed(2);
                        new_salary_val = spap_old_salary + spap_increment_amount;
                    } else {
                         if(raw_val !== "") show_stack('warning','Appraisal amount is invalid');
                    }
                }
            } else {;
                show_stack('warning','Current CTC is invalid');
            }
    
            $("#spap_new_salary").val(new_salary_val);
            $("#spap_increment_percentage").val(new_increment_percentage);
            $("#spap_increment_amount").val(new_increment_amount);
        }
    }
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });
        $(".date_type").datetimepicker({
            format: 'MM/YYYY',
        });
        $("#spap_uacc_id").change(function (event) {
            get_user_salary(event);
        });

        $(".to-date-letter").datetimepicker({
            format: 'DD/MM/YYYY',
        });
    
        $('input[name="spap_increment_type"]:radio').change(function () {
    
            $("#spap_increment_percentage").val(null);
            $("#spap_increment_amount").val(null);
            $("#spap_new_salary").val(null);
            if (parseInt(this.value) == 1) {
                $("#spap_increment_percentage").removeAttr("readonly");
                $("#spap_increment_amount").attr({"readonly": "readonly"});
            } else if (parseInt(this.value) == 2) {
                $("#spap_increment_amount").removeAttr("readonly");
                $("#spap_increment_percentage").attr({"readonly": "readonly"});
            }
        });
        $("#spap_increment_amount").keyup(function () {
            new_salary();
        });
        $("#spap_increment_percentage").keyup(function () {
            new_salary();
        });
    });
    
    //function for get all appraisal list of specific user
    function get_user_all_appraisal(returnData){
    //$('#display_appraisal_div').hide();
    var month_name = function(dt){
    mlist = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
    return mlist[dt.getMonth()] + ", " + dt.getFullYear();
    };
    
    $("#user_appraisal_table tbody").remove();
    var app_data = returnData.return_data.appraisal_data;
    
    if (app_data.length > 0) { 
    $('#display_appraisal_div').show();
    var sr_no = 1;
    //var edit_str ="";
    //var delete_str ="";
    $.each(app_data, function(i, item) {
        var month_name_increment = month_name_applicable = edit_str = delete_str = "";
        var change_date_applicable = app_data[i].spap_applicable_date;
        if(change_date_applicable){
            var spit_date_applicable = change_date_applicable.split("-").join("/");
             month_name_applicable = month_name(new Date(spit_date_applicable));
        }
    
        var change_date_increment = app_data[i].spap_next_increment_date;
        if(change_date_increment){
            var spit_date_applicable = change_date_increment.split("-").join("/");
             month_name_increment = month_name(new Date(spit_date_applicable));
        }
    
        var spap_increment_percentage = app_data[i].spap_increment_percentage;
        var increment_percentage_display = parseFloat(spap_increment_percentage).toFixed(2);
    
        var today = moment().format('YYYY/MM/DD');
        var momentObj = moment(app_data[i].spap_applicable_date, 'YYYY/MM/DD');
        var add_one_month =  moment(momentObj).add(1, 'M');
        var new_date = moment(add_one_month, "YYYY/MM/DD").add(10, 'days');
        var disabled_date =  new_date.format('YYYY/MM/DD');
    
    //if (today < disabled_date) {   
    if (app_data[i].is_edit == 1) {
        var delete_str ="";
        var edit_con = app_data[i].spap_id+ "/"+app_data[i].spap_uacc_id;
        var edit_link = "<?php echo base_url().'salary/performance_appraisal/put/'; ?>"+edit_con;
        var edit_str = "<a title='Edit' data-popup='tooltip' class='' href='"+edit_link+"'><i class='icon-pencil7 theme-color font-lg'></i></a>";
    }else{
        var delete_str ="";
        var edit_str ="";
    }    
    
        var markup = "<tr data-id='"+ app_data[i].spap_id +"'><td>"+sr_no+"</td><td>" + (app_data[i].first_name.charAt(0).toUpperCase() + app_data[i].first_name.substr(1).toLowerCase()) +" "+(app_data[i].last_name.charAt(0).toUpperCase() + app_data[i].last_name.substr(1).toLowerCase()) + "</td><td>\$ " + app_data[i].spap_old_salary + "</td><td>" + increment_percentage_display + "</td><td>\$ " + app_data[i].spap_increment_amount + "</td><td>\$ " + app_data[i].spap_new_salary + "</td><td>" + month_name_applicable + "</td><td>" + month_name_increment + "</td><td>"+edit_str+ " "+delete_str+"</td></tr>";
        $("#user_appraisal_table").append(markup);
        sr_no++;
    })
    }else{
    $('#display_appraisal_div').show();
    $("#user_appraisal_table").append("<tr><td colspan='7'><h4><center>No any Appraisal found</center></h4></td></tr>");
    }
    }
</script>
<!-- /for datatable code -->
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null)
            {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
    
                        if (typeof returnData != "undefined")
                        {
                            if (returnData.is_success)
                            {
                                var row_id_delete = delete_user_row.attr("data-id");
                                $('#user_appraisal_table tr[data-id="'+row_id_delete+'"]').remove();
                                show_stack('success',returnData.msg_string);
                                window.setTimeout(function(){window.location.reload()}, 2000);
                            } else {
                                show_stack('warning',returnData.msg_string);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            show_stack('error','Server encounter an error');
                        }
    
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                    },
                    complete: function () {
                        $(this).removeAttr("disabled");
                    }
                });
            }
    });
    $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0)
            {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
    });  
        CKEDITOR.replace('spap_description', {
            height: 300,
            width: '600px',
            allowedContent: true,
            removeFormatAttributes: '',
            toolbarGroups: [
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'align' ] },
                { name: 'insert', groups: [ 'insert' ] },
                { name: 'styles', groups: [ 'styles' ] }
            ],
            removeButtons: 'Source,Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Form,Checkbox,Radio,TextField,CopyFormatting,RemoveFormat,Strike,Subscript,Superscript,Textarea,Select,Button,ImageButton,HiddenField,Blockquote,CreateDiv,Outdent,Indent,Language,Link,Image,Flash,Unlink,Anchor,Table,Smiley,SpecialChar,PageBreak,Iframe,FontSize,Font,Styles,TextColor,ShowBlocks,Maximize,About,BGColor'
        });

        
</script>
