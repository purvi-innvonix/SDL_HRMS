<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}

$is_update = FALSE;
$update_data = array();
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
	$update_data = $output_data["update_data"];
	$is_update = TRUE;
}
/*back*/
$link = '';
if (isset($_SERVER['HTTP_REFERER'])) {
	$link = $_SERVER['HTTP_REFERER'];
}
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_title">Department Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">  
                             <input type="text" placeholder="Department Name"  id="upriv_title" name="dept_name" required="required" data-parsley-required-message="Please enter department name" autofocus="true" class="form-control col-md-7 col-xs-12" <?php
$field_value = NULL;
$temp_value = set_value('dept_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['dept_name'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"
                                   />
                                   <?php echo form_error('dept_name'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="Department_time_shift">Department time shift<span class="required" >*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        
                        <input type="text" class="form-control dept_time col-md-7 col-xs-12"required="required" data-parsley-required-message="Please enter department time"
                                    <?php
$field_value = NULL;
$temp_value = set_value('dept_time');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['dept_time'] : NULL);
}
?>

name="dept_time" value="<?php echo $field_value; ?>" placeholder="Enter department time" />
<?php echo form_error('dept_time'); ?>
                                </div>
                        </div>
                    </div>

                    
                    <div class="form-group">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="upriv_desc">Department Description<span class="required">*</span></label>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('dept_desc');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = (($is_update) ? $update_data['dept_desc'] : NULL);
                            }
                        ?>
                        <textarea rows="5" placeholder="Department Description" id="upriv_desc" name="dept_desc" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                        <ul class="parsley-errors-list filled" id="ck-editor-error"><li class="parsley-required">Please enter department description</li></ul>

                        <?php echo form_error('upriv_desc'); ?>
                    </div>
                </div>


                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" id="department_add_update" class="btn btn-success" name="<?php echo (($is_update) ? "put_department" : "post_department"); ?>">Save</button>
                            <button type="button" class="btn btn-danger" onclick="document.location.href='<?php echo $link; ?>'">Cancel</button>
                        </div>
                    </div>

                 </form>
            </div>
        </div>
    </div>
</div>
<?php
if ($is_update) {

	$cnt_settings2 = get_site_menu();
	$cnt2 = $cnt_settings2['cnt_10'];
	$cnt_child2 = $cnt2["childs"];
	$is_cnt_settings2 = TRUE;
	$post2_link = $cnt2["url"] . "post/";
	$put2_link = $cnt2["url"] . "newput/";
	$delete2_link = $cnt2["url"] . "delete/";
	$employee_list = get_user_based_on_department_or_designation($update_data["dept_id"]);
	?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
           <?php echo ($is_cnt_settings2) ? ucwords($cnt2["short_title"]) : NULL; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
    </div>
</div>

<div class="row">
    <table id="all_user_list1" class="table datatable-basic" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Created Date</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
if (isset($employee_list) && !empty($employee_list) && count($employee_list) > 0) {
		foreach ($employee_list as $key => $value) {
			$id = $value["uacc_id"];
			$title = NULL;
			$title = $td3_str = implode(' ', [$value["first_name"], $value["middle_name"], $value["last_name"]]);
			$td2_str = $value["uacc_email"];

			$td5_data = strtotime($value["uacc_date_added"]);
			$td5_str = date("j M, Y", $td5_data);

			$edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";
			$active_str = NULL;
			$suspend_str = NULL;

			if ($this->auth->is_privileged($cnt2["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put2_link . $id;
				$edit_str = "<li><a title='Edit' class='' data-popup='tooltip' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg' aria-hidden='true'></i></a></li>";
			}

			echo '<tr data-id="' . $id . '">';
			echo "<td>" . $td2_str . "</td>";
			echo "<td>" . $td3_str . "</td>";
			echo "<td>" . $td5_str . "</td>";
			echo "<td class='text-center'><ul class='icons-list'>" . $edit_str . $delete_str . "</ul></td>";
			echo '</tr>';
		}
	}
	?>
                    </tbody>
                </table>

</div>
<?php
}
?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
        var ok = $('.parsley-error').length === 0;
        $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
    });

    var department_privilege_list = $('#all_user_list1').DataTable({
        keys: true,
        "order": [[2, "desc"]],
        'iDisplayLength': 10,
        columnDefs: [{orderable: false, targets: [0]}],
    });
    $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });

});
</script>

<script type="text/javascript">

    $(document).ready(function () {
        $('#ck-editor-error').hide(); //hide ckeditor errors
        $('#department_add_update').parsley(); //load other errors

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
    $('#department_add_update').click(function (e) {
        $('#department_add_update').parsley().validate();
        // Get the CKEditor content
        var content = tinymce.get('upriv_desc').getContent();
        // Convert non-breaking spaces to regular spaces
        var contentWithoutNBSP = content.replace(/&nbsp;/g, ' ');

        // Remove HTML tags and extra spaces
        var contentWithoutTags = contentWithoutNBSP.replace(/<[^>]*>/g, '').trim();

        // Check if Parsley validation failed
        if ($('#department_add_update').parsley().isValid()) {
            // Check if the content consists of only whitespace characters or non-breaking spaces
            if (!contentWithoutTags.trim()) {
                // Show a custom error message
                $('#ck-editor-error').show();
            }
        }
    });
    $(document).on('focus','.dept_time',function(){
         $(".dept_time").datetimepicker({
             format: 'HH:mm',
         });
     });

</script>   

