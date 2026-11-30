<?php
$is_update = FALSE;
$update_data = array();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">Add privilege</span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
             <?php
if ($is_update) {?>
                <a href="<?php echo base_url() . "privilege/delete/" . $update_data["upriv_id"]; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-bin"></i></b>Remove</a>
                <?php }?>
            </div>
        </div>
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_title">Privilege Title<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="text" placeholder="Privilege Title Here"  id="upriv_title" name="upriv_title" required="required" data-parsley-required-message="Please enter privilege title" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('upriv_title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['upriv_title'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"
                                   />
                                   <?php echo form_error('upriv_title'); ?>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_desc">Privilege Description<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <?php
$field_value = NULL;
$temp_value = set_value('upriv_desc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['upriv_desc'] : NULL);
}
?>
                            <!-- <textarea rows="5" placeholder="Privilege Description" id="upriv_desc" name="upriv_desc" required="required" data-parsley-required-message="Please enter privilege description" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea> -->

                            <textarea rows="5" placeholder="Privilege Description" id="upriv_desc" name="upriv_desc" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('upriv_desc'); ?>
                            <ul class="parsley-errors-list filled" id="ck-editor-error"><li class="parsley-required">Please enter privilege description</li></ul>
                        </div>
                    </div>

                    <div class="form-group">

                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_parent_id">Parent Privilege</label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <select class="select2_category select" data-placeholder="Choose a Parent Privilege" name="upriv_parent_id">
                                <?php
$user_group_list = $this->auth->get_privilege();
if (isset($user_group_list) && !empty($user_group_list) && count($user_group_list) > 0) {
	$user_group = set_value('user_group');
	if (!isset($user_group) || empty($user_group)) {
		$user_group = (($is_update) ? $update_data['upriv_parent_id'] : NULL);
	}
	/*
		                                            if (!( isset($user_group) && !empty($user_group))) {
		                                                echo "<option value='' selected='selected' disabled='disabled'>Choose a Parent Privilege</option>";
		                                            }
	*/
	echo "<option value='' " . ((!(isset($user_group) && !empty($user_group))) ? "selected='selected'" : "") . ">Choose a Parent Privilege</option>";
	foreach ($user_group_list as $key => $value) {
		if ($is_update) {
			if (!(isset($update_data["upriv_id"]) && intval($update_data["upriv_id"]) == intval($value['upriv_id']))) {
				echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['upriv_id'])) ? "selected='selected'" : "") . "value='" . $value['upriv_id'] . "'>" . $value['upriv_title'] . "</option>";
			}
		} else {
			echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['upriv_id'])) ? "selected='selected'" : "") . "value='" . $value['upriv_id'] . "'>" . $value['upriv_title'] . "</option>";
		}
	}
} else {
	echo "<option value='' selected='selected'>Choose a Parent Privilege</option>";
}
?>
                            </select>
                            <?php echo form_error('upriv_parent_id'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_name">Privilege Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input type="text" placeholder="Privilege Name Here"  id="upriv_name" name="upriv_name" required="required" data-parsley-required-message="Please enter privilege name" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('upriv_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['upriv_name'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"<?php echo (($is_update) ? "readonly=''" : NULL); ?>
                                   />
                            <p class="note small">This filed use for development's end</p>
                            <?php echo form_error('upriv_name'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" id="add_update_privilege" class="btn btn-success" name="<?php echo (($is_update) ? "put_privilege" : "post_privilege"); ?>">Save</button>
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
                                });
</script>
<script type="text/javascript">

    $(document).ready(function () {
        $('#ck-editor-error').hide(); //hide ckeditor errors
        $('#add_update_privilege').parsley(); //load other errors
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

                 // Clear the error message on keyup and blur events
                editor.on('keyup blur', function () {
                    $('#ck-editor-error').hide();
                });
            }
        });
    });

    /** On previlege button click event the fire all the validations */
    $('#add_update_privilege').click(function (e) {
        $('#add_update_privilege').parsley().validate();
        // Get the CKEditor content
        var content = tinymce.get('upriv_desc').getContent();
        // Check if Parsley validation failed
        if ($('#add_update_privilege').parsley().isValid()) {
            if (/^\s*$/.test(content)) {
                // Show a custom error message
                $('#ck-editor-error').show();
            }
        }
    });
    
</script>   