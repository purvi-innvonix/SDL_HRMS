<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$back = $cnt["url"];
$is_admin = $this->auth->is_admin();
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>


<div class="row">
    <div class="clearfix"></div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
    <div class="panel-heading">
    </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                            <div class="form-group">
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spal_uacc_id">User Account:<span class="required">*</span></label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <select class="select" name="spal_uacc_id" id="spal_uacc_id" required="" data-parsley-errors-container="#user-error" data-placeholder="Select User Account" data-parsley-required-message="Please select user account">
                                        <?php
$get_user_active_short_list = get_user_active_short_list();

if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
	$user_group = set_value('spal_uacc_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['spal_uacc_id'] : NULL);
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
                                    <?php echo form_error('spal_uacc_id'); ?>
                                    <div id="user-error"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('spal_applicable_date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['spal_applicable_date']) && !empty($update_data['spal_applicable_date'])) {
			$spal_applicable_date = new DateTime($update_data['spal_applicable_date']);
			$field_value = $spal_applicable_date->format("m/Y");
		}
	}
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spal_applicable_date">Apply Month:<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="spal_applicable_date"  name="spal_applicable_date"  type="text" required="required" class="form-control col-md-7 col-xs-12 date_type" placeholder="Apply Month" data-parsley-required-message="Please select apply month"/>
                                    <?php echo form_error('spal_applicable_date'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('spal_old_salary');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['spal_old_salary'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spal_old_salary">Current CTC:<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="spal_old_salary"  name="spal_old_salary"  type="text" required="required" class="form-control col-md-7 col-xs-12" readonly="readonly" placeholder="Current CTC" data-parsley-required-message="The Current CTC filed is required"/>
                                    <?php echo form_error('spal_old_salary'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('spal_increment_amount');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['spal_increment_amount'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spal_increment_amount">Amount:<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="spal_increment_amount"  name="spal_increment_amount"  type="text" required="required" class="form-control col-md-7 col-xs-12" placeholder="Amount" data-parsley-required-message="Please enter amount"/>
                                    <?php echo form_error('spal_increment_amount'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('spal_reason');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                        $field_value = ($is_update ? $update_data['spal_reason'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="spal_reason">Reason:<span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <textarea rows="5" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Reason" id="spal_reason" name="spal_reason" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('spal_reason'); ?>
                                    <ul class="parsley-errors-list filled" id="ck-editor-error"><li class="parsley-required">Please enter performance bonus reason</li></ul>
                                </div>
                            </div>

                    <div class="ln_solid"></div>

                    <div class="row" id="display_appraisal_div" <?php  if (!$is_update) { ?> style="display: none;" <?php } ?> >
                        <div class="clearfix"></div>
                        <h2 class="text-semibold panel-title theme-color" style="margin-bottom: 10px; margin-top: 10px;"> <center>Bonus Informations</center></h2>
                            <table id="user_appraisal_table" class="table datatable-basic" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <th>Title</th>
                                            <th >Ctc</th>
                                            <th >Bonus Amount</th>
                                            <th >Applicable Month</th>
                                            <th >Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        <?php
function add3dots($string, $repl, $limit) 
{
  if(strlen($string) > $limit) 
  {
    return substr($string, 0, $limit) . $repl; 
  }
  else 
  {
    return $string;
  }
}

if (isset($output_data, $output_data["user_allowance_data"]) && !empty($output_data["user_allowance_data"]) && count($output_data["user_allowance_data"]) > 0) {
    $sr_no = 1; 
    foreach ($output_data["user_allowance_data"] as $key => $value) {
        $id = $value["spal_id"];
        $title = ucfirst($value["first_name"]) . " " . ucfirst($value["last_name"]);
        $created_date = new DateTime($value["spal_created_date"]);
        $update_date = new DateTime($value["spal_updated_date"]);

        $spal_applicable_date = new DateTime($value["spal_applicable_date"]);
        $spal_reason_full = $value["spal_reason"];
        $spal_reason = add3dots($spal_reason_full, "...", 50);

        $td7_str = $edit_str = NULL;
        $delete_str = NULL;
        $temp_put_link = "javascript:;";

        /*$temp_profile_link = $profile_link . $value["spal_uacc_id"];
        if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
            $temp_put_link = $put_link . $id."/".$value["spal_uacc_id"];
            $edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
        }
        if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
            $delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
        }*/
        //$suspend_str = '<span  class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></span>';
        echo '<tr data-id="' . $id . '">';
        echo "<td>".$sr_no."</td>";
        echo "<td class='list_appraisal_title'><a target='_blank' href='" . $temp_profile_link . "'>" . $title . "</a></td>";
        echo "<td>" . "&#8377; " . number_format($value["spal_old_salary"]) . "</td>";
        echo "<td>" . "&#8377; " . number_format($value["spal_increment_amount"]) . "</td>";
        echo "<td class='list_appraisal_title' data-order='" . $spal_applicable_date->getTimestamp() . "'>" . $spal_applicable_date->format('F,Y') . "</td>";
       // echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('j M, Y') . "</td>";
        //echo "<td >" . $spal_reason . "</td>";
        echo "<td >" . '<span data-popup="popover" data-html="true"  data-trigger="hover" data-placement="top" data-content=" ' . $spal_reason_full . ' ">' . $spal_reason . "<span></td>";
        //echo "<td><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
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
                          <button type="submit" id="performace_allowance_add_update"  class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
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
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<!-- for datatable code -->

<script type="text/javascript">
                                        function get_user_salary(event) {
                                            var uacc_ext_designation = parseFloat($("#spal_uacc_id").val());

                                            if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null) {
                                                $('#display_appraisal_div').hide();
                                                $("#spal_old_salary").val("");
                                             if(!isNaN(uacc_ext_designation)){
                                                var select_str = '';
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
                                                                        $("#spal_old_salary").val($return_data.uacc_ext_salary);
                                                                        get_user_all_appraisal(returnData);
                                                                    }
                                                                } else {
                                                                    show_stack('warning',returnData.msg_string);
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

                                        $(document).ready(function () {
                                            $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
                                                var ok = $('.parsley-error').length === 0;
                                                $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
                                            });
                                            $(".date_type").datetimepicker({
                                                format: 'MM/YYYY',
                                            });
                                            $("#spal_uacc_id").change(function (event) {
                                                get_user_salary(event);
                                            });

                                        });
//function for get all bonus list of specific user
function get_user_all_appraisal(returnData){

    var month_name = function(dt){
        mlist = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
        return mlist[dt.getMonth()] + ", " + dt.getFullYear();
    };

        $("#user_appraisal_table tbody").remove();
        var app_data = returnData.return_data.appraisal_data;
        if (app_data.length > 0) { 
            $('#display_appraisal_div').show();
            var sr_no = 1;
            var reason_display = "";
            var first_name = last_name = spal_old_salary = spal_increment_amount = bonus_reason =  last_name1 = last_name2 = first_name1 = first_name2 = increment_amount = old_salary = spit_date_applicable =  change_date_applicable = month_name_applicable =  "";
    
            $.each(app_data, function(i, item) {
                var change_date_applicable = app_data[i].spal_applicable_date;
                /* var spit_date_applicable = change_date_applicable.split("-").join("/");
                var month_name_applicable = month_name(new Date(spit_date_applicable)); */
                var bonus_reason = app_data[i].spal_reason;
                var first_name = app_data[i].first_name;
                var last_name = app_data[i].last_name;

                if(change_date_applicable !== null && change_date_applicable !== '') {
                    var spit_date_applicable = change_date_applicable.split("-").join("/");
                    var month_name_applicable = month_name(new Date(spit_date_applicable));
                }

                if(bonus_reason !== null && bonus_reason !== '') {
                    var reason_display = bonus_reason.substr(0,50);
                }

                if(first_name !== null && first_name !== '') {
                    var first_name1 = app_data[i].first_name.charAt(0).toUpperCase();
                    var first_name2 = app_data[i].first_name.substr(1).toLowerCase()
                } 

                if(last_name !== null && last_name !== '') {
                    var last_name1 = app_data[i].last_name.charAt(0).toUpperCase();
                    var last_name2 = app_data[i].last_name.substr(1).toLowerCase();
                }

                if(app_data[i].spal_old_salary !== null && app_data[i].spal_old_salary !== '') {
                    var old_salary = app_data[i].spal_old_salary;
                }

                if(app_data[i].spal_increment_amount !== null && app_data[i].spal_increment_amount !== '') {
                    var increment_amount = app_data[i].spal_increment_amount;
                }
                

                var markup = "<tr><td>"+sr_no+"</td><td>" + (first_name1 + first_name2) +" "+( last_name1 + last_name2) + "</td><td>\$ " + old_salary + "</td><td>\$ " + increment_amount + "</td><td>" + month_name_applicable + "</td><td><span title='"+bonus_reason+"'>"+reason_display+"</span></td></tr>";
                $("#user_appraisal_table").append(markup);
                sr_no++;
            })
        }else{
            $('#display_appraisal_div').show();
            $("#user_appraisal_table").append("<tr><td colspan='7'><h4><center>No any Bonus found</center></h4></td></tr>");
        }
}

</script>
<!-- /for datatable code -->
<script type="text/javascript">

    $(document).ready(function () {
        $('#ck-editor-error').hide(); //hide ckeditor errors
        $('#performace_allowance_add_update').parsley(); //load other errors
        tinymce.init({
            selector: '.tinymce_basic',
            height: 300,
            theme: 'modern',
            menubar: false, // Hide the menu bar
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            ],
            toolbar1: 'bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist',
            image_advtab: true,
            templates: [
                { title: 'Test template 1', content: 'Test 1' },
                { title: 'Test template 2', content: 'Test 2' }
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ],
            setup: function (editor) {

                // Clear the error message on keyup and blur events
                editor.on('keyup blur', function () {
                    $('#ck-editor-error').hide();
                });

                //on editor submit fire the event
                editor.on('submit', function (e) {
                    // Get the editor content
                    var content = editor.getContent();

                    // Check if the content consists of only whitespace characters
                    if (/^\s*$/.test(content)) {
                        // Show a custom error message
                        $('#ck-editor-error').show();
                        e.preventDefault(); // Prevent form submission
                    }
                });
            }
        });
    });

    /** On submit button click event the fire all the validations */
    $('#performace_allowance_add_update').click(function (e) {
        $('#performace_allowance_add_update').parsley().validate(); //this line is used for the other error 
        // Get the CKEditor content
        var content = tinymce.get('spal_reason').getContent();
        
        // Convert non-breaking spaces to regular spaces
        var contentWithoutNBSP = content.replace(/&nbsp;/g, ' ');

        // Remove HTML tags and extra spaces
        var contentWithoutTags = contentWithoutNBSP.replace(/<[^>]*>/g, '').trim();

        // Check if Parsley validation failed
        if ($('#performace_allowance_add_update').parsley().isValid()) {
            // Check if the content consists of only whitespace characters or non-breaking spaces
            if (!contentWithoutTags.trim()) {
                // Show a custom error message
                $('#ck-editor-error').show();
            }
        }
    });


</script>   
