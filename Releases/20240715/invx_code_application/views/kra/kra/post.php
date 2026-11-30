<?php
// Created By: Chetan Kukadiya
// Date: 21-06-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = array();
$designation_exists_link = '';
$put_link_step2 = NULL;
$put_link_step3 = NULL;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;

	$designation_exists_link = $cnt["url"] . "check_sheet_exist_on_designation/";

	$post_link = $cnt["url"] . "post_sheet/";
    $put_link = $cnt["url"] . "put_sheet/";
    $put_link_step2 = $cnt["url"] . "put_step2/";
    $put_link_step3 = $cnt["url"] . "put_step3/";
	$details_post_link = $cnt["url"] . "details_post/";
	$details_put_link = $cnt["url"] . "details_put/";
	$details_delete_link = $cnt["url"] . "details_delete/";
	$content_post_link = $cnt["url"] . "content_post/";
	$content_put_link = $cnt["url"] . "content_put/";
	$content_delete_link = $cnt["url"] . "content_delete/";
    $details_functions_link = $cnt["url"] . "details_functions/";
    $details_functions_link_step2 = $cnt["url"] . "details_functions_get_step2_data/";
    $details_functions_link_step3 = $cnt["url"] . "details_functions_get_step3_data/";
    $filter_functions_link = $cnt["url"] . "filter_functions/";
}
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
$back = base_url() . "kra/kra/";
$designation_list = get_designation_list();
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php
            if($is_update){ 
                echo "<span class='display_sheet_title'>" .ucwords($update_data['sheet_title'])."</span> : ".(($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
            <?php }else{
                echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
           <?php } ?>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back; ?>" class="btn theme-bg-color">Back</a>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row theme-wizard">
    <form id="basic_detail_part_1_form" class="form-horizontal form-label-left steps-basic steps-validation" method="post" action="<?php echo current_full_url(); ?>">
        <h6>Step-1: <br> <small>Sheet Info</small> </h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <?php
$field_value = NULL;
$temp_value = set_value('kra_sheet_id');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['kra_sheet_id'] : NULL);
}
?>
                    <input type="hidden" class="hidden" name="kra_sheet_id" id="kra_sheet_id" value="<?php echo $field_value; ?>">
                    <div class="col-lg-offset-2 col-lg-10 col-md-offset-3 col-sm-offset-3 col-lg-10 col-md-9 col-sm-9 col-xs-12 sheet-form-error text-danger"></div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id">Designation:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="select2 form-control" name="desg_id" id="desg_id" required="" data-placeholder="Select Designation">
                                        <?php
if (isset($designation_list) && !empty($designation_list)) {
	$user_group = set_value('desg_id');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = ($is_update ? $update_data['desg_id'] : NULL);
	}
	if (!(isset($user_group) && !empty($user_group))) {
		echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
	} else {
		echo "<option value='' disabled='disabled'>Select Designation</option>";
	}
	foreach ($designation_list as $designation) {
		echo "<option " . ((isset($user_group) && intval($user_group) == intval($designation['desg_id'])) ? "selected='selected'" : "") . "value='" . $designation['desg_id'] . "'>" . $designation['desg_name'] . "</option>";
	}
}?>
                            </select>
                            <?php echo form_error('desg_id'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="sheet_title">Sheet Title:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                        <?php
$field_value = NULL;
$temp_value = set_value('sheet_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['sheet_title'] : NULL);
}
?>
                            <input type="text" class="form-control" name="sheet_title" id="sheet_title" value="<?php echo $field_value; ?>" required="">
                            <?php echo form_error('sheet_title'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>
        <h6>Step-2: <br> <small>Details</small></h6>
        <fieldset>
            <div class="row">
                <input type="hidden" name="kra_details_ids" id="kra_details_ids" value="">
                <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-offset-2 col-lg-10 col-md-offset-3 col-sm-offset-3 col-lg-10 col-md-9 col-sm-9 col-xs-12 details-form-error text-danger"></div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="functions">Function:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control" name="functions" id="functions" value="" required="" placeholder="Function">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="objective">Objective:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 ckeditor">
                            <textarea type="text" class="form-control tinymce_basic custom_kra_feedback" name="objective" id="objective"  required="required" placeholder="Objective" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="weightage">Weightage:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control validate-num" name="weightage" id="weightage" value="" required="" placeholder="Weightage" autocomplete="off">
                        </div>

                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-2">
                        <button type="button" class="btn btn-primary add-more" name="basic_details"><i class="icon-plus3"></i> Add</button>
                        <button type="button" class="btn btn-primary update-kra-more" name="basic_details"><i class="icon-plus3"></i> Update</button>
                        <input type="hidden" name="update_kra_details_id_step2" id="update_kra_details_id_step2">
                        </div>
                    </div>
                </div>
            </div>
            <table id="details_table" class="table datatable-basic mb-10" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Function</th>
                        <th>Objective</th>
                        <th class='text-center'>Weightage</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody id="details_table_tbody">
                    <?php
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {
	$count_d = 1;
	foreach ($output_data["get_details"] as $key => $value) {
		$edit_str = NULL;
		$delete_str = NULL;
		$view_str = NULL;
		$temp_put_link = "javascript:;";
		$id = $value["kra_details_id"];
		$title = $value["functions"];

		/* if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
        } */
        if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link_step2 . $id;
            $edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step2_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='javascript:;' title='Delete' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
		}

		echo '<tr data-id="' . $id . '" weightage-id="' . $value["weightage"] . '">';
		echo "<td>" . $count_d++ . "</td>";
		echo "<td>" . $value["functions"] . "</td>";
		echo "<td>" . $value["objective"] . "</td>";
        echo "<td class='text-center table_two_weightage'>" . $value["weightage"] . "</td>";
        $total_weightage += $value["weightage"];
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo '</tr>';
    }
}
?>
</tbody>
<?php
    if(empty($total_weightage)){
        $display = "none";
    }
    echo "<tr class='total_weightage_tr' style='display:".$display."'><td></td><td></td><td></td><td class='text-center display_total_weightage'><b>Total Weightage: </b>".$total_weightage."</td><td><input type='hidden' class='text_total_weightage' value = '".$total_weightage."'></td></tr>";
?>
                 
            </table>
           
        </fieldset>
        <h6>Step-3: <br> <small>Contents</small></h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-offset-2 col-lg-10 col-md-offset-3 col-sm-offset-3 col-lg-10 col-md-9 col-sm-9 col-xs-12 contents-form-error text-danger"></div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id">Function:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="select2 form-control" required="required" name="kra_details_id" id="kra_details_id"  data-placeholder="Select Function">
                                        <?php
$user_group = set_value('kra_details_id');
if (!(isset($user_group) && !empty($user_group))) {
	echo "<option value='' selected='selected' disabled='disabled'>Select Function</option>";
} else {
	echo "<option value='' disabled='disabled'>Select Function</option>";
}
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {

	foreach ($output_data["get_details"] as $key => $details_value) {
		echo "<option value='" . $details_value['kra_details_id'] . "'>" . $details_value['functions'] . "</option>";
	}
}?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="content">Content:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control" name="content" id="content" value="" required="" placeholder="Content">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="description">Description:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control tinymce_basic custom_kra_feedback" name="description" id="description" data-parsley-errors-container="#desc-error" rows="5" required=""  ></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="check_point">Check Point:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control tinymce_basic custom_kra_feedback" name="check_point" id="check_point" data-parsley-errors-container="#check-error" rows="5" required="required" ></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="methodology">Methodology:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control tinymce_basic custom_kra_feedback" name="methodology" id="methodology" required="" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="critical_competencies">Critical Competencies:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control" name="critical_competencies" id="critical_competencies" value="" required="" placeholder="Critical Competencies">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="supportive_competencies">Supportive Competencies:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control" name="supportive_competencies" id="supportive_competencies" value="" required="" placeholder="Supportive Competencies">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="weightage_allotment">% Weightage Allotment:<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control validate-num" name="weightage_allotment" id="weightage_allotment" value="" required="" placeholder="% Weightage Allotment">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-2">
                        <button type="button" class="btn btn-primary add-more-contents" name="basic_contents"><i class="icon-plus3"></i> Add</button>
                        <button type="button" class="btn btn-primary update-kra-more-contents" name="basic_contents"><i class="icon-plus3"></i> Update</button>
                        <input type="hidden" name="update_kra_contents_id_step3" id="update_kra_contents_id_step3">
                        </div>
                    </div>
                </div>
            </div>
            <table id="contents_table" class="table datatable-basic mb-10" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Function</th>
                        <th>Content</th>
                        <th>Description</th>
                        <th>Check Point</th>
                        <th>Methodology</th>
                        <th>Critical Competencies</th>
                        <th>Supportive Competencies</th>
                        <th>% Weightage Allotment</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody id="contents_table_tbody">
                    <?php
if (isset($output_data["get_details"]) && !empty($output_data["get_details"]) && count($output_data["get_details"]) > 0) {
	$count_content = 0;
	foreach ($output_data["get_details"] as $key => $details_value) {
		if (isset($details_value["contents"]) && !empty($details_value["contents"]) && count($details_value["contents"]) > 0) {
			$count_content++;
			foreach ($details_value["contents"] as $key => $value) {
				$edit_str = NULL;
				$delete_str = NULL;
				$view_str = NULL;
				$temp_put_link = "javascript:;";
				$id = $value["kra_content_id"];

				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                    $temp_put_link = $put_link_step2 . $id;
                 $edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step2_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";
				}
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
					$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal1' title='Delete " . $title . "' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
				}
				/* echo '<tr data-id="' . $id . '" weightage_allotment-id="' . $value["weightage_allotment"] . '">';
				echo "<td class='text-center'>" . $count_content . "</td>";
				echo "<td class='text-center'>" . $details_value["functions"] . "</td>";
				echo "<td class='text-center'>" . $value["content"] . "</td>";
				echo "<td class='text-center'>" . $value["description"] . "</td>";
				echo "<td class='text-center'>" . $value["check_point"] . "</td>";
				echo "<td class='text-center'>" . $value["methodology"] . "</td>";
				echo "<td class='text-center'>" . $value["critical_competencies"] . "</td>";
				echo "<td class='text-center'>" . $value["supportive_competencies"] . "</td>";
                echo "<td class='text-center'>" . $value["weightage_allotment"] . "</td>";
                $total_weightage_allotment += $value["weightage_allotment"];
				echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
				echo '</tr>'; */
			}
		}
	}
}
?>
    </tbody>
<?php
/* if(empty($total_weightage_allotment)){
    $display = "none";
} */
        echo "<tr class='total_weightage_allotment_tr' style='display:".$display."'><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td colspan='2' class='display_total_weightage_allotment text-right'><b>Total Weightage: </b>".$total_weightage_allotment."</td><td class='text-center'><input type='hidden' class='text_total_weightage_allotment' value = '".$total_weightage_allotment."'></td></tr>";
?>
            </table>
        </fieldset>
    </form>
</div>

<!-- <script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
 -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script src="//cdn.rawgit.com/ashl1/datatables-rowsgroup/v1.0.0/dataTables.rowsGroup.js"></script>
<script type="text/javascript">
var designation_exists = "<?php echo $designation_exists_link; ?>";
var post_link = "<?php echo $post_link; ?>";
var details_post_link = "<?php echo $details_post_link; ?>";
var content_post_link = "<?php echo $content_post_link; ?>";
var details_delete_link = "<?php echo $details_delete_link; ?>";
var content_delete_link = "<?php echo $content_delete_link; ?>";
var details_functions_link = "<?php echo $details_functions_link; ?>";
var details_functions_link_step2 = "<?php echo $details_functions_link_step2; ?>";
var details_functions_link_step3 = "<?php echo $details_functions_link_step3; ?>";
var put_link_step2 = "<?php echo $put_link_step2; ?>";
var put_link_step3 = "<?php echo $put_link_step3; ?>";
var block_el = $('body');
var validation = '';
var is_update = "<?php echo $is_update ?>";
var startIndex = 0;
var back_to_index = "<?php echo base_url() . 'kra/kra/'; ?>";

$(document).ready(function(){
    // Initialize wizard
    $(".steps-validation").steps({
        headerTag: "h6",
        bodyTag: "fieldset",
        transitionEffect: "fade",
        titleTemplate: '#title#',
        autoFocus: true,
        submitButtonClass:'btn btn-primary',
        enableAllSteps: is_update,
        //startIndex: 1,
        onStepChanging: function (event, currentIndex, newIndex) {
            // Always allow going backward even if the current step contains invalid fields!
            var currentIndex_valid = true;
            if (currentIndex > newIndex){
                return true;
            }

            var form = $(this);
            // Clean up if user went backward before
            if (currentIndex < newIndex){
                // To remove error styles
                $(".body:eq(" + newIndex + ") label.error", form).remove();
                $(".body:eq(" + newIndex + ") .error", form).removeClass("error");
            }

            // Disable validation on fields that are disabled or hidden.
            form.validate().settings.ignore = ":disabled,:hidden";

            // Start validation; Prevent going forward if false
            // //console.log(currentIndex)
            // //console.log(currentIndex_valid)

            $(".sheet-form-error").empty();
            if(currentIndex == 0){
                getFunctionContentstep3();
                currentIndex_valid = form.valid();
                if(currentIndex_valid){
                    var post_data = {
                        "desg_id": $('#desg_id').val(),
                        "sheet_title": $('#sheet_title').val(),
                        "kra_sheet_id": $('#kra_sheet_id').val(),
                    };
                    currentIndex_valid = false;
                    $.ajax({
                        url: post_link,
                        type: 'POST',
                        data: post_data,
                        async:false,
                        beforeSend: function(){
                            // //console.log("beforeSend");
                        },
                        success: function(response) {
                            //console.log(response);
                            if(response !== 'undefined' && response.is_success == true){
                                currentIndex_valid = true;
                                $("#kra_sheet_id").val(response.id);
                                var dis_sheet_title = $("#sheet_title").val();
                                $('.display_sheet_title').css('textTransform', 'capitalize');
                                $(".display_sheet_title").html(dis_sheet_title);
                            }else{
                                $(".sheet-form-error").empty().html(response.msg_string);
                                currentIndex_valid = false;
                            }
                        },
                        error: function(xhr){
                            currentIndex_valid = false;
                        },
                        complete: function(){
                            //console.log("comlete");
                        }
                    });
                }
            }else if(currentIndex == 1){
                getFunctionContentstep3();
                $('.validation-error-label').remove();
                var srno = $("#details_table tbody tr").length;
                if(srno > 0){
                    currentIndex_valid = true;
                    getallFunction();
                }else{
                    currentIndex_valid = form.valid();
                    if(currentIndex_valid && srno > 0){
                        currentIndex_valid = true;
                        getallFunction();
                    }else{
                        $(".details-form-error").empty().html("<p>Please add at least one details</p>");
                        currentIndex_valid =false;
                    }
                }
            }else if(currentIndex == 2){
                //getFunctionContentstep3();
                var srno = $("#contents_table tbody tr").length;
                if(srno > 0){
                    currentIndex_valid = true;
                    getallFunction();
                }else{
                    currentIndex_valid = form.valid();
                    if(currentIndex_valid && srno > 0){
                        currentIndex_valid = true;
                        getallFunction();
                    }else{
                        $(".contents-form-error").empty().html("<p>Please add at least one content</p>");
                        currentIndex_valid =false;
                    }
                }
            }
            return currentIndex_valid;
        },

        onStepChanged: function (event, currentIndex, priorIndex) {
            if(currentIndex == 1  && priorIndex == 2){
                $('#functions').val('');
                tinymce.get("objective").setContent('');
                $('#weightage').val('');
                $('#weightage').removeAttr("disabled");
                $(".add-more").show();
                $(".update-kra-more").hide();    
            }

            if(currentIndex == 2 && priorIndex <= 2 ){
                $('#weightage_allotment').removeAttr("disabled");
                $(".update-kra-more-contents").hide();
                $(".add-more-contents").show();
            }

        },

        onFinishing: function (event, currentIndex) {
            //getFunctionContentstep3();
            currentIndex_valid = true;
            var form = $(this);
            form.validate().settings.ignore = ":disabled";
            var srno = $("#contents_table tbody tr").length;
            if(srno > 0){
                currentIndex_valid = true;
                getallFunction();
            }else{
                currentIndex_valid = form.valid();
                if(currentIndex_valid && srno > 0){
                    currentIndex_valid = true;
                    getallFunction();
                }else{
                    $(".contents-form-error").empty().html("<p>Please add at least one content</p>");
                    currentIndex_valid =false;
                }
            }
            //console.log("onFinishing");
            return currentIndex_valid;
        },

        onFinished: function (event, currentIndex) {
            //var form = $(this);
            //console.log("onFinished");
            swal({
                title: "Sheet information added successfully",
                confirmButtonColor: "#66BB6A",
                type: "success",
            },function(){
                window.location = back_to_index;
            });
            //form.submit();
        }
    });

    /*var configShared = {
        // Define the toolbar groups as it is a more accessible solution.
        toolbarGroups: [
            { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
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
        removeButtons: 'NewPage,Templates,Save,Source,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About,Table,Image',
    };
    config1 = CKEDITOR.tools.prototypedCopy(configShared);*/
    // CKEDITOR.replace( 'objective',config1);
    // CKEDITOR.replace( 'description',config1);
    // CKEDITOR.replace( 'check_point',config1);
    // CKEDITOR.replace( 'methodology',config1);

    var validator = $(".steps-validation").validate({
        ignore: 'input[type=hidden].hidden, .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        errorPlacement: function(error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
                if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo( element.parent().parent().parent().parent() );
                }
                 else {
                    error.appendTo( element.parent().parent().parent().parent().parent() );
                }
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo( element.parent() );
            }
            else if (element.parent().hasClass('ckeditor')) {
                error.appendTo( element.parent() );
            }
            else {
                error.insertAfter(element);
            }
        },
        rules: {
            desg_id:{
                required: true,
                // remote: {
                //     url: designation_exists,
                //     type: "post",
                //     data: {
                //         desg_id: function(){ return $("#desg_id").val(); }
                //     }
                // }
            },
            sheet_title:{
                required:true,
                normalizer: function(value) {return $.trim(value);}
            },
            functions:{
                required:true,
                // required: function(element) {
                //     if ($("#invoice_old").val() !== '') {
                //         return false;
                //     } else {
                //         return true;
                //     }
                // },
                normalizer: function(value) {return $.trim(value);}
            },
            objective:{
                required:false,
                checkEditorObjectiveContent:true,
            },
            /*objective:{
                //ckrequired: true,
                required: true,
                // required: function(){
                //     CKEDITOR.instances.objective.updateElement();
                //     var editorcontent = $('#objective').val().replace(/<[^>]*>/gi, '');
                //     //console.log(editorcontent);
                //     return editorcontent.length === 0;
                // },
                normalizer: function (value) { return $.trim(value); }
            },*/
            weightage:{
                required:true,
                normalizer: function(value) {return $.trim(value);},
                digits:true,
                min:1,
                max:100,
            },
            content: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
            },
            description: {
                required:false,
                checkEditorDescriptionContent:true,
            },
            check_point: {
                required:false,
                checkEditorCheckpointContent:true,
            },
            methodology: {
                required:false,
                checkEditorMethodologyContent:true,
            },
            critical_competencies: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
            },
            supportive_competencies: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
            },
            weightage_allotment: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
                digits:true,
                min:1,
                max:100,
            },
        },
        messages: {
            desg_id: {
                required: "Please select designation",
                remote: "Sheet already exists for this designation",
            },
            sheet_title:{
                required: "Please enter sheet title",
            },
            functions:{
                required: "Please enter function",
            },
            /*objective:{
                ckrequired: "Please enter objective",
            },*/
            weightage:{
                required: "Please enter weightage",
                digits: "Enter only numeric value",
                min: jQuery.validator.format("Enter the value greater than or equal to {0}"),
                max: jQuery.validator.format("Enter the value less than or equal to {0}"),
            },
            content: {

            },
            /*description: {

            },*/
            /*check_point: {

            },*/
            /*methodology: {

            },*/
            kra_details_id: {
                required: "Please select function",
            },
            content: {
                required: "Please enter content",
            },
            critical_competencies: {
                required: "Please enter critical competencies",
            },
            supportive_competencies: {
                required: "Please enter supportive competencies",
            },
            weightage_allotment: {
                required: "Please enter weightage allotment",
                digits: "Enter only numeric value",
                min: jQuery.validator.format("Enter the value greater than or equal to {0}"),
                max: jQuery.validator.format("Enter the value less than or equal to {0}"),
            },
        },
    });

    jQuery.validator.addMethod('checkEditorObjectiveContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var objective_comment =$('#objective').val();
        return (objective_comment.length > 0 );
    }, 'Please enter objective');

    jQuery.validator.addMethod('checkEditorDescriptionContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var description_comment =$('#description').val();
        return (description_comment.length > 0 );
    }, 'Please enter description');

    jQuery.validator.addMethod('checkEditorCheckpointContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var check_point_comment =$('#check_point').val();
        return (check_point_comment.length > 0 );
    }, 'Please enter check point');

    jQuery.validator.addMethod('checkEditorMethodologyContent', function (value, element, param) {
        tinyMCE.triggerSave();
        var methodology_comment =$('#methodology').val();
        return (methodology_comment.length > 0 );
    }, 'Please enter methodology');

    /*jQuery.validator.addMethod("ckrequired", function (value, element) {
        var idname = $(element).attr('id');
        //console.log("call");
        var editor = CKEDITOR.instances[idname];
        var ckValue = GetTextFromHtml(editor.getData()).replace(/<[^>]*>/gi, '').trim();
        if (ckValue.length === 0) {
        //if empty or trimmed value then remove extra spacing to current control
            $(element).val(ckValue);
        } else {
        //If not empty then leave the value as it is
            $(element).val(editor.getData());
        }
        return $(element).val().length > 0;
    }, "This field is required");*/

    $(document).on('click','.add-more',function(){
        $(".details-form-error").empty();
        if($(".steps-validation").valid()){
            tinyMCE.triggerSave();
            var post_data = {
                "kra_sheet_id": $("#kra_sheet_id").val(),
                "functions": $('#functions').val(),
                "objective": $('#objective').val(),
                "weightage": $('#weightage').val(),
            };
            $.ajax({
                url: details_post_link,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
                success: function(response) {
                    ////console.log(response);
                    var srno = 0;
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#details_table tbody tr").length;
                        var srno = (srno==0) ? srno+1 : srno;
                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step2_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";
                        var trstr = "<tr data-id="+response.id+"  weightage-id="+$('#weightage').val()+">"+
                            "<td>"+srno+"</td>"+
                            "<td>"+$('#functions').val()+"</td>"+
                            "<td>"+$('#objective').val()+"</td>"+
                            "<td class='text-center'>"+$('#weightage').val()+"</td>"+
                            "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                            "</tr>";

                        $(trstr).appendTo("#details_table");
                        $(".total_weightage_tr").show();
                        var weigh_count = $(".text_total_weightage").val();
                        if(weigh_count == ""){
                            var weigh_count = 0;
                        }
                        var total_weigh = parseInt(weigh_count) + parseInt($('#weightage').val());
                        $(".text_total_weightage").val(total_weigh);
                        $(".display_total_weightage").html("<b>Total Weightage: </b>"+total_weigh);

                        $('#functions').val('');
                        //$('#objective').val('');
                        $('#weightage').val('');
                        tinymce.get("objective").setContent('');
                    }else{
                        $(".details-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    //console.log("comlete");
                }
            });
        }
    });

    $(document).on('click','.update-kra-more',function(){
        $(".details-form-error").empty();
        if($(".steps-validation").valid()){
            tinyMCE.triggerSave();
            var post_data = {
                "fk_kra_sheet_id": $("#kra_sheet_id").val(),
                "kra_details_id": $("#update_kra_details_id_step2").val(),
                "functions": $('#functions').val(),
                "objective": $('#objective').val(),
                "weightage": $('#weightage').val(),
            };
            $.ajax({
                url: put_link_step2,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
                success: function(response) {
                    /* //console.log("YASHPAL");
                    //console.log(response); */
                    var srno = 0;
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = 1;
                        var srno = $("#details_table tbody tr").length;
                        var trstr = [];
                        var sum = 0;
                        $('#details_table_tbody').empty();
                        $(".text_total_weightage").val("0");

                        var success_msg = "Record updated successfully";
                        show_stack('success',success_msg);

                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step2_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";

                            $.each(response.response_data, function(k, v) {
                                trstr = "<tr data-id="+v.kra_details_id+" weightage-id="+v.weightage+">"+
                                "<td>"+srno+"</td>"+
                                "<td>"+v.functions+"</td>"+
                                "<td>"+v.objective+"</td>"+
                                "<td class='text-center'>"+v.weightage+"</td>"+
                                "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                                "</tr>"; 
                                if ( !isNaN(v.weightage) ){    
                                    sum += parseFloat(v.weightage);
                                }        
                                srno++;
                                $(trstr).appendTo("#details_table_tbody");
                            });
                                                    
                        $("#update_kra_details_id_step2").val("");
                        $(".update-kra-more").hide();
                        $(".add-more").show();    

                        $(".total_weightage_tr").show();
                        $(".text_total_weightage").val(sum);    
                        if(sum == ""){
                            var sum = 0;
                        }
                        $(".display_total_weightage").html("<b>Total Weightage: </b>"+sum);

                        $('#functions').val('');
                        tinymce.get("objective").setContent('');
                        $('#weightage').val('');
                        $('#weightage').removeAttr("disabled");
                    }else{
                        var error_msg = "Error updating record";
                        show_stack('error',error_msg);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    //console.log("comlete");
                }
            });
        }
    });

    $(document).on('click','.add-more-contents',function(){
        $(".contents-form-error").empty();
        if($(".steps-validation").valid()){
            tinyMCE.triggerSave();
            var post_data = {
                "kra_details_id": $('#kra_details_id').val(),
                "content": $('#content').val(),
                "description": $('#description').val(),
                "check_point": $('#check_point').val(),
                "methodology": $('#methodology').val(),
                "critical_competencies": $('#critical_competencies').val(),
                "supportive_competencies": $('#supportive_competencies').val(),
                "weightage_allotment": $('#weightage_allotment').val(),
            };
            $.ajax({
                url: content_post_link,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
                success: function(response) {
                    //console.log(response);
                    var srno = 0;
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#contents_table tbody tr").length;
                        var srno = (srno==0) ? srno+1 : srno;
                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step3_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";

                        var trstr = "<tr data-id="+response.id+" weightage_allotment-id="+$('#weightage_allotment').val()+">"+
                            "<td class='text-center'>"+srno+"</td>"+
                            "<td class='text-center'>"+$('#kra_details_id option:selected').text()+"</td>"+
                            "<td class='text-center'>"+$('#content').val()+"</td>"+
                            "<td class='text-center'>"+$('#description').val()+"</td>"+
                            "<td class='text-center'>"+$('#check_point').val()+"</td>"+
                            "<td class='text-center'>"+$('#methodology').val()+"</td>"+
                            "<td class='text-center'>"+$('#critical_competencies').val()+"</td>"+
                            "<td class='text-center'>"+$('#supportive_competencies').val()+"</td>"+
                            "<td class='text-center'>"+$('#weightage_allotment').val()+"</td>"+
                            "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                            "</tr>";

                        $(trstr).appendTo("#contents_table");

                        $(".total_weightage_allotment_tr").show();
                        var weigh_count_allotment = $(".text_total_weightage_allotment").val();
                        if(weigh_count_allotment == ""){
                            var weigh_count_allotment = 0;
                        }
                        var total_weigh = parseInt(weigh_count_allotment) + parseInt($('#weightage_allotment').val());
                        $(".text_total_weightage_allotment").val(total_weigh);
                        $(".display_total_weightage_allotment").html("<b>Total Weightage: </b>"+total_weigh);

                        //$('#kra_details_id').val('').trigger('change');
                        $('#content').val('');
                       // $('#description').val('');
                       // $('#check_point').val('');
                       // $('#methodology').val('');
                        $('#critical_competencies').val('');
                        $('#supportive_competencies').val('');
                        $('#weightage_allotment').val('');
                        tinymce.get("description").setContent('');
                        tinymce.get("check_point").setContent('');
                        tinymce.get("methodology").setContent('');
                    }else{
                        $(".contents-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    //console.log("comlete");
                }
            });
        }
    });

     $(document).on('click','.update-kra-more-contents',function(){
        $(".details-form-error").empty();
        if($(".steps-validation").valid()){
            tinyMCE.triggerSave();
            var post_data = {
                "kra_content_id": $("#update_kra_contents_id_step3").val(),
                "fk_kra_details_id": $('#kra_details_id').val(),
                "content": $("#content").val(),
                "description": $('#description').val(),
                "check_point": $('#check_point').val(),
                "methodology": $('#methodology').val(),
                "critical_competencies": $('#critical_competencies').val(),
                "supportive_competencies": $('#supportive_competencies').val(),
                "kra_sheet_id": $('#kra_sheet_id').val(),
                "kra_details_id": $('#kra_details_id').val(),
            };
            $.ajax({
                url: put_link_step3,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
               success: function(response) {
                    //console.log(response);
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#contents_table tbody tr").length;
                        var srno = 1;
                        var trstr = [];
                        var sum = 0;
                        $('#contents_table_tbody').empty();
                        $(".text_total_weightage").val("0");

                        var success_msg = "Record updated successfully";
                        show_stack('success',success_msg);

                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step3_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";

                        $.each(response.response_data, function(k, u) {
                            $.each(u.contents, function(k, v) {
                                trstr = "<tr data-id="+v.kra_content_id+" weightage_allotment-id="+v.weightage_allotment+">"+
                                "<td class='text-center'>"+srno+"</td>"+
                                "<td class='text-center'>"+u.functions+"</td>"+
                                "<td class='text-center'>"+v.content+"</td>"+
                                "<td class='text-center'>"+v.description+"</td>"+
                                "<td class='text-center'>"+v.check_point+"</td>"+
                                "<td class='text-center'>"+v.methodology+"</td>"+
                                "<td class='text-center'>"+v.critical_competencies+"</td>"+
                                "<td class='text-center'>"+v.supportive_competencies+"</td>"+
                                "<td class='text-center'>"+v.weightage_allotment+"</td>"+
                                "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                                "</tr>"; 
                                if ( !isNaN(v.weightage_allotment) ){    
                                    sum += parseFloat(v.weightage_allotment);
                                }        
                                $(trstr).appendTo("#contents_table_tbody");
                            srno++;
                            });
                        });
                        $(".total_weightage_allotment_tr").show();
                        $(".text_total_weightage_allotment").val(sum);

                        if(sum == ""){
                            var sum = 0;
                        }
                        $(".display_total_weightage_allotment").html("<b>Total Weightage: </b>"+sum);

                        $(".update-kra-more-contents").hide();
                        $(".add-more-contents").show();
                        $("#update_kra_contents_id_step3").val("");

                        //$('#kra_details_id').val('').trigger('change');
                        $('#content').val('');
                        $('#critical_competencies').val('');
                        $('#supportive_competencies').val('');
                        $('#weightage_allotment').val('');
                        $('#weightage_allotment').removeAttr("disabled");
                        tinymce.get("description").setContent('');
                        tinymce.get("check_point").setContent('');
                        tinymce.get("methodology").setContent('');
                    }else{
                         var error_msg = "Error updating record";
                         show_stack('error',error_msg);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    //console.log("comlete");
                }
            });
        }
    });

    $(document).on("click", ".list_delete_btn", function () {
        $this = $(this);
        var data = $this.closest("tr").attr("data-id");
        var weightage_id = $this.closest("tr").attr("weightage-id");
        if (typeof data != "undefined" && data != null && data.length > 0){
            delete_user_row = $this.closest("tr");
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
            },function(){
                var url = details_delete_link + data;
                var total_weigh = 0;
                $.ajax({
                    url: url,
                    type: "GET",
                    cache: false,
                    beforeSend: function () {
                        $this.attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success){
                                if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                    delete_user_row.remove();
                                    
                                    var weigh_count = $(".text_total_weightage").val();
                                    if(weigh_count == ""){
                                        var weigh_count = 0;
                                    }
                            
                                    var total_weigh = parseInt(weigh_count) - parseInt(weightage_id);
                                    $(".text_total_weightage").val(total_weigh);
                                    $(".display_total_weightage").html("<b>Total Weightage: </b>"+total_weigh);

                                    $('#functions').val('');
                                    tinymce.get("objective").setContent('');
                                    $('#weightage').val('');
                                    $('#weightage').removeAttr("disabled");
                                    $(".add-more").show();
                                    $(".update-kra-more").hide();

                                    if(total_weigh == 0){
                                        $(".total_weightage_tr").hide();
                                    }
                                }
                                swal({
                                    title: returnData.msg_string,
                                    confirmButtonColor: "#66BB6A",
                                    type: "success",
                                });
                            } else {
                                swal({
                                    title: returnData.msg_string,
                                    confirmButtonColor: "#66BB6A",
                                    type: "warning",
                                });
                                var error_msg = "This sheet is not allowed to delete as it has been assigned to few users";
                                show_stack('error',error_msg);
                            }
                        } else {
                            swal({
                                title: 'Server encounter an error',
                                confirmButtonColor: "#EF5350",
                                type: "error",
                            });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        swal({
                            title: 'Server encounter an error',
                            confirmButtonColor: "#EF5350",
                            type: "error",
                        });
                    },
                    complete: function () {
                        $this.removeAttr("disabled");
                    }
                });
            });
        }
    });

    $(document).on("click", ".list_delete_btn1", function () {
        $this = $(this);
        var data = $this.closest("tr").attr("data-id");
        var weigh_count_allotment = $this.closest("tr").attr("weightage_allotment-id");
        if (typeof data != "undefined" && data != null && data.length > 0){
            delete_user_row = $this.closest("tr");
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
            },function(){
                var url = content_delete_link + data;
                $.ajax({
                    url: url,
                    type: "GET",
                    cache: false,
                    beforeSend: function () {
                        $this.attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
                        if (typeof returnData != "undefined"){
                            if (returnData.is_success){
                                if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                    delete_user_row.remove();

                                    var weigh_count = $(".text_total_weightage_allotment").val();
                                    if(weigh_count == ""){
                                    var weigh_count = 0;
                                    }
                                    var total_weigh = parseInt(weigh_count) - parseInt(weigh_count_allotment);
                                    $(".text_total_weightage_allotment").val(total_weigh);
                                    $(".display_total_weightage_allotment").html("<b>Total Weightage: </b>"+total_weigh);

                                    if(total_weigh == 0){
                                    $(".text_total_weightage_allotment").val("0");
                                    $(".total_weightage_allotment_tr").hide();
                                    }

                                    $(".add-more-contents").show();
                                    $(".update-kra-more-contents").hide();    
                                    $('#content').val('');
                                    $('#critical_competencies').val('');
                                    $('#supportive_competencies').val('');
                                    $('#weightage_allotment').val('');
                                    $('#weightage_allotment').removeAttr("disabled");
                                    tinymce.get("description").setContent('');
                                    tinymce.get("check_point").setContent('');
                                    tinymce.get("methodology").setContent('');

                                }
                                swal({
                                    title: returnData.msg_string,
                                    confirmButtonColor: "#66BB6A",
                                    type: "success",
                                });
                            } else {
                                swal({
                                    title: returnData.msg_string,
                                    confirmButtonColor: "#66BB6A",
                                    type: "warning",
                                });
                                var error_msg = "This sheet is not allowed to delete as it has been assigned to few users";
                                show_stack('error',error_msg);
                            }
                        } else {
                            swal({
                                title: 'Server encounter an error',
                                confirmButtonColor: "#EF5350",
                                type: "error",
                            });
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        swal({
                            title: 'Server encounter an error',
                            confirmButtonColor: "#EF5350",
                            type: "error",
                        });
                    },
                    complete: function () {
                        $this.removeAttr("disabled");
                    }
                });
            });
        }
    });

    $('.select2').select2({allowClear:true});
});

function getallFunction(){
    var kra_sheet_id = $("#kra_sheet_id").val();
    var functionsstr = "<option value=''>Select Function</option>";
    if(typeof kra_sheet_id !== 'undefined' && kra_sheet_id != null){
        var post_data = {
            "kra_sheet_id": $("#kra_sheet_id").val(),
        };
        $.ajax({
            url: details_functions_link,
            type: 'POST',
            data: post_data,
            async:false,
            beforeSend: function(){
                //console.log("beforeSend");
            },
            success: function(response) {
                //console.log(response);
                if(response !== 'undefined' && response.is_success == true){
                    $("#kra_details_id").empty().append(functionsstr).trigger('change');
                    $.each(response.output_data, function( index, value ) {
                        var newOption = new Option(value.value, value.id, false, false);
                        $('#kra_details_id').append(newOption).trigger('change');
                        $("#kra_details_id").prop("selectedIndex", 1).val();
                    });
                }else{
                    $("#kra_details_id").empty().html(functionsstr);
                }
            },
            error: function(xhr){
            },
            complete: function(){
                //console.log("comlete");
            }
        });
    }
}


$(document).on("click", ".edit_step2_btn", function () {
    $('.validation-error-label').remove();
    $this = $(this);
    var kra_details_id = $this.closest("tr").attr("data-id");
    var weightage_id = $this.closest("tr").attr("weightage-id");
    if(typeof kra_details_id !== 'undefined' && kra_details_id != null){
        var get_detail_row = $this.closest("tr");
        var url = details_functions_link_step2 + kra_details_id;
        $.ajax({
            url: url,
            type: 'GET',
            async:false,
            beforeSend: function(){
                //console.log("beforeSend");
            },
            success: function(response) {
                ////console.log(response);
                if(response !== 'undefined' && response.is_success == true){
                   var kra_details_id = response.output_data.kra_details_id;
                   var functions = response.output_data.functions;
                   var objective = response.output_data.objective;
                   var weightage = response.output_data.weightage;
                   
                   $(".add-more").hide();
                   $(".update-kra-more").show();
                   $('#functions').focus();
                   $('#functions').val(functions);
                   tinymce.get("objective").setContent(objective);
                   $('#objective').val(objective);
                   $('#weightage').val(weightage);
                   $("#weightage").attr("disabled", "disabled");
                   $('#update_kra_details_id_step2').val("");
                   $('#update_kra_details_id_step2').val(kra_details_id);
                }else{
                    //$("#kra_details_id").empty().html(functionsstr);
                }
            },
            error: function(xhr){
            },
            complete: function(){
                //console.log("comlete");
            }
        });
    }
});


$(document).on("click", ".edit_step3_btn", function () {
    $('.validation-error-label').remove();
    $this = $(this);
    var kra_content_id = $this.closest("tr").attr("data-id");
    var weightage_id = $this.closest("tr").attr("weightage_allotment-id");
    if(typeof kra_content_id !== 'undefined' && kra_content_id != null){
        var get_detail_row = $this.closest("tr");
        var url = details_functions_link_step3 + kra_content_id;
        $.ajax({
            url: url,
            type: 'GET',
            async:false,
            beforeSend: function(){
                //console.log("beforeSend");
            },
            success: function(response) {
                //console.log(response);
                if(response !== 'undefined' && response.is_success == true){
                        $.each(response.output_data, function(k, u) {
                            $.each(u.contents, function(k, v) {
                               // $('#functions').val(u.functions);
                                $('#content').val(v.content);
                                tinymce.get("description").setContent(v.description);
                                tinymce.get("check_point").setContent(v.check_point);
                                tinymce.get("methodology").setContent(v.methodology);
                                $('#critical_competencies').val(v.critical_competencies);
                                $('#supportive_competencies').val(v.supportive_competencies);
                                $('#weightage_allotment').val(v.weightage_allotment);
                                $('#update_kra_contents_id_step3').val("");
                                $('#update_kra_contents_id_step3').val(v.kra_content_id);
                            });
                        });
                   $(".add-more-contents").hide();
                   $(".update-kra-more-contents").show();
                   $('#content').focus();
                   $("#weightage_allotment").attr("disabled", "disabled");
                }else{
                    //$("#kra_details_id").empty().html(functionsstr);
                }
            },
            error: function(xhr){
            },
            complete: function(){
                //console.log("comlete");
            }
        });
    }
});

/**On direct click on step 3 and display first selected function value */
function getFunctionContentstep3(){
        $('#content').val('');
        $('#critical_competencies').val('');
        $('#supportive_competencies').val('');
        $('#weightage_allotment').val('');
        tinymce.get("description").setContent('');
        tinymce.get("check_point").setContent('');
        tinymce.get("methodology").setContent('');

        var kra_sheet_id = $('#kra_sheet_id').val();
        //var kra_details_id = $('#kra_details_id').val();
        var kra_details_id = $("#kra_details_id").prop("selectedIndex", 1).val();
        if (typeof kra_sheet_id != "undefined" && kra_sheet_id != null && kra_sheet_id != '' && typeof kra_details_id != "undefined" && kra_details_id != null && kra_details_id != '' ){
            var url = "<?php echo $filter_functions_link; ?>";
            var post_data = {
                "kra_details_id": kra_details_id,
                "kra_sheet_id": kra_sheet_id,
            };
           // $("#kra_details_id").prop("selectedIndex", 1).val();
            $('#kra_details_id').val(kra_details_id).trigger('change');
            $.ajax({
                url: url,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
                success: function(response) {
                    //console.log(response);
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#contents_table tbody tr").length;
                        var srno = 1;
                        var trstr = [];
                        var sum = 0;
                        $('#contents_table_tbody').empty();
                        $(".text_total_weightage").val("0");

                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step3_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";

                        $.each(response.id, function(k, u) {
                            $.each(u.contents, function(k, v) {
                                trstr = "<tr data-id="+v.kra_content_id+" weightage_allotment-id="+v.weightage_allotment+">"+
                                "<td class='text-center'>"+srno+"</td>"+
                                "<td class='text-center'>"+u.functions+"</td>"+
                                "<td class='text-center'>"+v.content+"</td>"+
                                "<td class='text-center'>"+v.description+"</td>"+
                                "<td class='text-center'>"+v.check_point+"</td>"+
                                "<td class='text-center'>"+v.methodology+"</td>"+
                                "<td class='text-center'>"+v.critical_competencies+"</td>"+
                                "<td class='text-center'>"+v.supportive_competencies+"</td>"+
                                "<td class='text-center'>"+v.weightage_allotment+"</td>"+
                                "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                                "</tr>"; 
                                if ( !isNaN(v.weightage_allotment) ){    
                                    sum += parseFloat(v.weightage_allotment);
                                }        
                                $(trstr).appendTo("#contents_table_tbody");
                            srno++;
                            });
                        });
                        $(".total_weightage_allotment_tr").show();
                        $(".text_total_weightage_allotment").val(sum);

                        if(sum == ""){
                            var sum = 0;
                        }
                        $(".display_total_weightage_allotment").html("<b>Total Weightage: </b>"+sum);

                        //$('#kra_details_id').val('').trigger('change');
                        $('#content').val('');
                       // $('#description').val('');
                       // $('#check_point').val('');
                       // $('#methodology').val('');
                        $('#critical_competencies').val('');
                        $('#supportive_competencies').val('');
                        $('#weightage_allotment').val('');
                        tinymce.get("description").setContent('');
                        tinymce.get("check_point").setContent('');
                        tinymce.get("methodology").setContent('');
                    }else{
                         $('#contents_table_tbody').empty();
                         $(".text_total_weightage_allotment").val("0");
                         $(".total_weightage_allotment_tr").hide();
                         $(".contents-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    //console.log("comlete");
                }
            });
        }else{
            $('#contents_table_tbody').empty();
            $(".text_total_weightage_allotment").val("0");
            $(".total_weightage_allotment_tr").hide();
        }
    
}

/**For step-3 Use for on change dropdown function get specific function related content in table*/
$(document).ready(function(){ 
    $('#kra_details_id').change(function(){

        $('#content').val('');
        $('#critical_competencies').val('');
        $('#supportive_competencies').val('');
        $('#weightage_allotment').val('');
        tinymce.get("description").setContent('');
        tinymce.get("check_point").setContent('');
        tinymce.get("methodology").setContent('');

        var kra_sheet_id = $('#kra_sheet_id').val();
        var kra_details_id = $('#kra_details_id').val();
        if (typeof kra_sheet_id != "undefined" && kra_sheet_id != null && kra_sheet_id != '' && typeof kra_details_id != "undefined" && kra_details_id != null && kra_details_id != '' ){
            var url = "<?php echo $filter_functions_link; ?>";
            var post_data = {
                "kra_details_id": kra_details_id,
                "kra_sheet_id": kra_sheet_id,
            };
            $.ajax({
                url: url,
                type: 'POST',
                data: post_data,
                async:false,
                beforeSend: function(){
                    //console.log("beforeSend");
                },
                success: function(response) {
                    //console.log(response);
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#contents_table tbody tr").length;
                        var srno = 1;
                        var trstr = [];
                        var sum = 0;
                        $('#contents_table_tbody').empty();
                        $(".text_total_weightage").val("0");

                        var edit_str = "<li><a href='javascript:;' title='Edit' class='edit_step3_btn' ><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";

                        $.each(response.id, function(k, u) {
                            $.each(u.contents, function(k, v) {
                                trstr = "<tr data-id="+v.kra_content_id+" weightage_allotment-id="+v.weightage_allotment+">"+
                                "<td class='text-center'>"+srno+"</td>"+
                                "<td class='text-center'>"+u.functions+"</td>"+
                                "<td class='text-center'>"+v.content+"</td>"+
                                "<td class='text-center'>"+v.description+"</td>"+
                                "<td class='text-center'>"+v.check_point+"</td>"+
                                "<td class='text-center'>"+v.methodology+"</td>"+
                                "<td class='text-center'>"+v.critical_competencies+"</td>"+
                                "<td class='text-center'>"+v.supportive_competencies+"</td>"+
                                "<td class='text-center'>"+v.weightage_allotment+"</td>"+
                                "<td class='text-center'><ul class='icons-list'>"+edit_str+"<li><a href='javascript:;' title='Delete' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                                "</tr>"; 
                                if ( !isNaN(v.weightage_allotment) ){    
                                    sum += parseFloat(v.weightage_allotment);
                                }        
                                $(trstr).appendTo("#contents_table_tbody");
                            srno++;
                            });
                        });
                        $(".total_weightage_allotment_tr").show();
                        $(".text_total_weightage_allotment").val(sum);

                        if(sum == ""){
                            var sum = 0;
                        }
                        $(".display_total_weightage_allotment").html("<b>Total Weightage: </b>"+sum);

                        //$('#kra_details_id').val('').trigger('change');
                        $('#content').val('');
                       // $('#description').val('');
                       // $('#check_point').val('');
                       // $('#methodology').val('');
                        $('#critical_competencies').val('');
                        $('#supportive_competencies').val('');
                        $('#weightage_allotment').val('');
                        tinymce.get("description").setContent('');
                        tinymce.get("check_point").setContent('');
                        tinymce.get("methodology").setContent('');
                    }else{
                         $('#contents_table_tbody').empty();
                         $(".text_total_weightage_allotment").val("0");
                         $(".total_weightage_allotment_tr").hide();
                         $(".contents-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    // //console.log("comlete");
                }
            });
        }else{
            $('#contents_table_tbody').empty();
            $(".text_total_weightage_allotment").val("0");
            $(".total_weightage_allotment_tr").hide();
        }

    });
});

</script>
<script type="text/javascript">
tinymce.init({
        selector: '.tinymce_basic',
        mode: "textareas",
        height: 200,
        theme: 'modern',
        // update validation status on change
    /*onchange_callback: function(editor) {
        tinyMCE.triggerSave();
        $("#" + editor.id).valid();
    }*/
        plugins: [
            'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen',
            'insertdatetime media nonbreaking save table contextmenu directionality',
            'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
        ],
        toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
        toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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

$(document).on("change", "#desg_id", function () {
    var optionSelected = $("option:selected", this);
    var valueSelected = this.value;
    if(valueSelected != ""){
        $('#desg_id-error').css('display','none');
    }else{
        $('#desg_id-error').css('display','block');
    }
});
</script>