<?php
// Created By: Chetan Kukadiya
// Date: 21-06-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
$update_data = array();
$designation_exists_link = '';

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
	$details_post_link = $cnt["url"] . "details_post/";
	$details_put_link = $cnt["url"] . "details_put/";
	$details_delete_link = $cnt["url"] . "details_delete/";
	$content_post_link = $cnt["url"] . "content_post/";
	$content_put_link = $cnt["url"] . "content_put/";
	$content_delete_link = $cnt["url"] . "content_delete/";
	$details_functions_link = $cnt["url"] . "details_functions/";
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
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span></h3>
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id">Designation<span class="required">*</span></label>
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="sheet_title">Sheet Title<span class="required">*</span></label>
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="functions">Function<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control" name="functions" id="functions" value="" required="" placeholder="Function">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="objective">Objective<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 ckeditor">
                            <textarea type="text" class="form-control" name="objective" id="objective" required="required" placeholder="Objective" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="weightage">Weightage<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control validate-num" name="weightage" id="weightage" value="" required="" placeholder="Weightage" autocomplete="off">
                        </div>

                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-2">
                        <button type="button" class="btn btn-primary add-more" name="basic_details"><i class="icon-plus3"></i> Add</button>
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
                <tbody>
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

		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
			$temp_put_link = $put_link . $id;
		}
		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
			$delete_str = "<li><a href='javascript:;' title='Delete' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
		}

		echo '<tr data-id="' . $id . '">';
		echo "<td>" . $count_d++ . "</td>";
		echo "<td>" . $value["functions"] . "</td>";
		echo "<td>" . $value["objective"] . "</td>";
		echo "<td class='text-center'>" . $value["weightage"] . "</td>";
		echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
		echo '</tr>';
	}
}
?>
                </tbody>
            </table>
        </fieldset>
        <h6>Step-3: <br> <small>Contents</small></h6>
        <fieldset>
            <div class="row">
                <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-offset-2 col-lg-10 col-md-offset-3 col-sm-offset-3 col-lg-10 col-md-9 col-sm-9 col-xs-12 contents-form-error text-danger"></div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id">Function<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="select2 form-control" name="kra_details_id" id="kra_details_id" required="" data-placeholder="Select Function">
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="content">Content<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" class="form-control" name="content" id="content" value="" required="" placeholder="Content">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="description">Description<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control" name="description" id="description" data-parsley-errors-container="#desc-error" rows="5" required=""  ></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="check_point">Check Point<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control" name="check_point" id="check_point" data-parsley-errors-container="#check-error" rows="5" required="required" ></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="methodology">Methodology<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea type="text" class="form-control" name="methodology" id="methodology" required="" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="critical_competencies">Critical Competencies<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control" name="critical_competencies" id="critical_competencies" value="" required="" placeholder="Critical Competencies">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="supportive_competencies">Supportive Competencies<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control" name="supportive_competencies" id="supportive_competencies" value="" required="" placeholder="Supportive Competencies">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="weightage_allotment">% Weightage Allotment<span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                           <input type="text" class="form-control validate-num" name="weightage_allotment" id="weightage_allotment" value="" required="" placeholder="% Weightage Allotment">
                        </div>
                        <button type="button" class="btn btn-primary add-more-contents" name="basic_contents"><i class="icon-plus3"></i> Add</button>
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
                <tbody>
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
				}
				if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
					$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal1' title='Delete " . $title . "' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li>";
				}
				echo '<tr data-id="' . $id . '">';
				echo "<td>" . $count_content . "</td>";
				echo "<td>" . $details_value["functions"] . "</td>";
				echo "<td>" . $value["content"] . "</td>";
				echo "<td>" . $value["description"] . "</td>";
				echo "<td>" . $value["check_point"] . "</td>";
				echo "<td>" . $value["methodology"] . "</td>";
				echo "<td>" . $value["critical_competencies"] . "</td>";
				echo "<td>" . $value["supportive_competencies"] . "</td>";
				echo "<td>" . $value["weightage_allotment"] . "</td>";
				echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
				echo '</tr>';
			}
		}
	}
}
?>
                </tbody>
            </table>
        </fieldset>
    </form>
</div>

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script src="//cdn.rawgit.com/ashl1/datatables-rowsgroup/v1.0.0/dataTables.rowsGroup.js"></script>
<script type="text/javascript">
var designation_exists = "<?php echo $designation_exists_link; ?>";
var post_link = "<?php echo $post_link; ?>";
var details_post_link = "<?php echo $details_post_link; ?>";
var content_post_link = "<?php echo $content_post_link; ?>";
var details_delete_link = "<?php echo $details_delete_link; ?>";
var content_delete_link = "<?php echo $content_delete_link; ?>";
var details_functions_link = "<?php echo $details_functions_link; ?>";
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
            console.log(currentIndex)
            console.log(currentIndex_valid)

            $(".sheet-form-error").empty();
            if(currentIndex == 0){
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
                            console.log("beforeSend");
                        },
                        success: function(response) {
                            console.log(response);
                            if(response !== 'undefined' && response.is_success == true){
                                currentIndex_valid = true;
                                $("#kra_sheet_id").val(response.id);
                            }else{
                                $(".sheet-form-error").empty().html(response.msg_string);
                                currentIndex_valid = false;
                            }
                        },
                        error: function(xhr){
                            currentIndex_valid = false;
                        },
                        complete: function(){
                            console.log("comlete");
                        }
                    });
                }
            }else if(currentIndex == 1){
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
        },

        onFinishing: function (event, currentIndex) {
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
            console.log("onFinishing");
            return currentIndex_valid;
        },

        onFinished: function (event, currentIndex) {
            //var form = $(this);
            console.log("onFinished");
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

    var configShared = {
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
    config1 = CKEDITOR.tools.prototypedCopy(configShared);
    CKEDITOR.replace( 'objective',config1);
    CKEDITOR.replace( 'description',config1);
    CKEDITOR.replace( 'check_point',config1);
    CKEDITOR.replace( 'methodology',config1);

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
            else if (element.parents('div').hasClass('ckeditor')) {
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
                required: function(){
                    CKEDITOR.instances.objective.updateElement();
                    var editorcontent = $('#objective').val().replace(/<[^>]*>/gi, ''); // strip tags
                    var editor_value = $.trim(editorcontent.replace(/ /g, ''));
                    return Number(editor_value) === 0;
                },
                checkCkeditorEmpty: '#objective',
                ckrequired: true,
                // required: function(){
                //     CKEDITOR.instances.objective.updateElement();
                //     var editorcontent = $('#objective').val().replace(/<[^>]*>/gi, '');
                //     console.log(editorcontent);
                //     return editorcontent.length === 0;
                // },
                normalizer: function (value) { return $.trim(value); }
            },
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
                required:true,
                normalizer: function(value) {return $.trim(value);},
            },
            check_point: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
            },
            methodology: {
                required:true,
                normalizer: function(value) {return $.trim(value);},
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
                required: "Please enter functions",
            },
            objective:{
                ckrequired: "Please enter objective",
            },
            weightage:{
                required: "Please enter weightage",
                digits: "Enter only numeric value",
                min: jQuery.validator.format("Enter the value greater than or equal to {0}"),
                max: jQuery.validator.format("Enter the value less than or equal to {0}"),
            },
            content: {

            },
            description: {

            },
            check_point: {

            },
            methodology: {

            },
            critical_competencies: {

            },
            supportive_competencies: {

            },
            weightage_allotment: {
                required: "Please enter weightage allotment",
                digits: "Enter only numeric value",
                min: jQuery.validator.format("Enter the value greater than or equal to {0}"),
                max: jQuery.validator.format("Enter the value less than or equal to {0}"),
            },
        },
    });

    jQuery.validator.addMethod("ckrequired", function (value, element) {
        var idname = $(element).attr('id');
        console.log("call");
        return CKEDITOR.instances[idname].getData().replace(/<[^>]>/gi, '').length != 0;
        // var editor = CKEDITOR.instances[idname];
        // var ckValue = GetTextFromHtml(editor.getData()).replace(/<[^>]*>/gi, '').trim();
        // if (ckValue.length === 0) {
        // //if empty or trimmed value then remove extra spacing to current control
        //     $(element).val(ckValue);
        // } else {
        // //If not empty then leave the value as it is
        //     $(element).val(editor.getData());
        // }
        // return $(element).val().length > 0;
    }, "This field is required");

    jQuery.validator.addMethod("checkCkeditorEmpty", function(value, element, params) {
        var editorcontent = $(params).val().replace(/<[^>]*>/gi, ''); // strip tags
        var editor_value = $.trim(editorcontent.replace(/&nbsp;/g, ''));
        if(Number(editor_value) === 0){
            return false;
        };
        return true;
    });

    $(document).on('click','.add-more',function(){
        $(".details-form-error").empty();
        if($(".steps-validation").valid()){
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
                    console.log("beforeSend");
                },
                success: function(response) {
                    console.log(response);
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#details_table tbody tr").length;
                        var srno = srno+1;
                        var trstr = "<tr data-id="+response.id+">"+
                            "<td>"+srno+"</td>"+
                            "<td>"+$('#functions').val()+"</td>"+
                            "<td>"+$('#objective').val()+"</td>"+
                            "<td class='text-center'>"+$('#weightage').val()+"</td>"+
                            "<td class='text-center'><ul class='icons-list'><li><a href='javascript:;' title='Delete' class='list_delete_btn text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                            "</tr>";

                        $(trstr).appendTo("#details_table");
                        $('#functions').val('');
                        $('#objective').val('');
                        $('#weightage').val('');
                    }else{
                        $(".details-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    console.log("comlete");
                }
            });
        }
    });

    $(document).on('click','.add-more-contents',function(){
        $(".contents-form-error").empty();
        if($(".steps-validation").valid()){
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
                    console.log("beforeSend");
                },
                success: function(response) {
                    console.log(response);
                    if(response !== 'undefined' && response.is_success == true){
                        var srno = $("#contents_table tbody tr").length;
                        var srno = srno+1;
                        var trstr = "<tr data-id="+response.id+">"+
                            "<td class='text-center'>"+srno+"</td>"+
                            "<td class='text-center'>"+$('#kra_details_id option:selected').text()+"</td>"+
                            "<td class='text-center'>"+$('#content').val()+"</td>"+
                            "<td class='text-center'>"+$('#description').val()+"</td>"+
                            "<td class='text-center'>"+$('#check_point').val()+"</td>"+
                            "<td class='text-center'>"+$('#methodology').val()+"</td>"+
                            "<td class='text-center'>"+$('#critical_competencies').val()+"</td>"+
                            "<td class='text-center'>"+$('#supportive_competencies').val()+"</td>"+
                            "<td class='text-center'>"+$('#weightage_allotment').val()+"</td>"+
                            "<td class='text-center'><ul class='icons-list'><li><a href='javascript:;' title='Delete' class='list_delete_btn1 text-danger' ><i class='icon-bin font-lg' aria-hidden='true'></i></a></li></ul></td>"+
                            "</tr>";

                        $(trstr).appendTo("#contents_table");
                        $('#kra_details_id').val('').trigger('change');
                        $('#content').val('');
                        $('#description').val('');
                        $('#check_point').val('');
                        $('#methodology').val('');
                        $('#critical_competencies').val('');
                        $('#supportive_competencies').val('');
                        $('#weightage_allotment').val('');
                    }else{
                        $(".contents-form-error").empty().html(response.msg_string);
                    }
                },
                error: function(xhr){
                },
                complete: function(){
                    console.log("comlete");
                }
            });
        }
    });

    $(document).on("click", ".list_delete_btn", function () {
        $this = $(this);
        var data = $this.closest("tr").attr("data-id");
        if (typeof data != "undefined" && data != null && data.length > 0){
            delete_user_row = $this.closest("tr");
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false,
                showLoaderOnConfirm: true,
            },function(){
                var url = details_delete_link + data;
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
        if (typeof data != "undefined" && data != null && data.length > 0){
            delete_user_row = $this.closest("tr");
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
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
                console.log("beforeSend");
            },
            success: function(response) {
                console.log(response);
                if(response !== 'undefined' && response.is_success == true){
                    $("#kra_details_id").empty().append(functionsstr).trigger('change');
                    $.each(response.output_data, function( index, value ) {
                        var newOption = new Option(value.value, value.id, false, false);
                        $('#kra_details_id').append(newOption).trigger('change');
                    });
                }else{
                    $("#kra_details_id").empty().html(functionsstr);
                }
            },
            error: function(xhr){
            },
            complete: function(){
                console.log("comlete");
            }
        });
    }
}
</script>