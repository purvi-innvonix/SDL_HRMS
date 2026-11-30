<?php
$is_update = FALSE;
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}

$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$child = NULL;
	$is_cnt_settings = TRUE;
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php
if ($is_update) {
	echo "<h3>" . "Update " . $cnt["full_title"] . "</h3>";
} else {
	echo "<h3>" . "Add " . $cnt["full_title"] . "</h3>";
}
?>
            </span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('pract_name');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                    	$field_value = $temp_value;
                                    } else {
                                    	$field_value = ($is_update ? $update_data['pract_name'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="pract_name"><?php echo ucfirst($cnt["short_title"]); ?> Title <span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="pract_name" name="pract_name"  type="text" required="required" data-parsley-required-message="Please enter practical task title" class="form-control col-md-7 col-xs-12" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Title"/>
                                    <?php echo form_error('pract_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('desg_id');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                       $field_value = ($is_update ? $update_data['desg_id'] : NULL);
                                    }
                                ?>

                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_id"><?php echo ucfirst($cnt["short_title"]); ?> Designation 
                                </label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <select class="select"  name="desg_id" id="desg_id" data-placeholder="Select Designation">
                                <?php
                                    if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
                                        if (!(isset($field_value) && !empty($field_value))) {
                                            echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
                                        } else {
                                            echo "<option value='' disabled='disabled'>Select Designation</option>";
                                        }
                                        foreach ($get_designation_list as $user_value) {
                                            echo "<option " . ((isset($field_value) && intval($field_value) == intval($user_value['desg_id'])) ? "selected='selected'" : "") . "value='" . $user_value['desg_id'] . "'>" . $user_value['desg_name'] . "</option>";
                                        }
                                    }
                                ?>
                            </select>
                                    <?php echo form_error('desg_id'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('pract_duration');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                        $field_value = $temp_value;
                                    } else {
                                       $field_value = ($is_update ? $update_data['pract_duration'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_code"><?php echo ucfirst($cnt["short_title"]); ?> Duration <span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="pract_duration" name="pract_duration"  type="text" required="required" data-parsley-required-message="Please enter practical duration" class="form-control col-md-7 col-xs-12" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Duration"/>
                                    <?php echo form_error('pract_duration'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
                                    $field_value = NULL;
                                    $temp_value = set_value('pract_desc');
                                    if (isset($temp_value) && !empty($temp_value)) {
                                    	$field_value = $temp_value;
                                    } else {
                                    	$field_value = ($is_update ? $update_data['pract_desc'] : NULL);
                                    }
                                ?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="pract_desc"><?php echo ucfirst($cnt["short_title"]); ?> Description </label>
                                <div class=" col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <textarea rows="5" id="pract_desc" name="pract_desc" class="form-control tinymce_basic" data-parsley-required-message="Please enter practical description" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Description"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('pract_desc'); ?>
                                </div>
                            </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $_SERVER['HTTP_REFERER']; ?>'">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });

     var department_privilege_list = $('#all_user_list').DataTable({
        keys: true,
        "order": [[2, "desc"]],
        'iDisplayLength': 10,
        columnDefs: [{orderable: false, targets: [3]}],
    });
    $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });


});
</script>

<script type="text/javascript">

    $(document).ready(function () {
        tinymce.init({
            selector: '.tinymce_basic',
            height: 500,
            theme: 'modern',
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
     });
</script>   
