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
$temp_value = set_value('desg_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['desg_name'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_name"><?php echo ucfirst($cnt["short_title"]); ?> Title <span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="desg_name" name="desg_name"  type="text" required="required" data-parsley-required-message="Please enter designation title" class="form-control col-md-7 col-xs-12" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Title"/>
                                    <?php echo form_error('desg_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('desg_desc');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['desg_desc'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_desc"><?php echo ucfirst($cnt["short_title"]); ?> Description </label>
                                <div class=" col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <textarea rows="5" id="desg_desc" name="desg_desc" class="form-control tinymce_basic" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Description"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('desg_desc'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <?php
$field_value = NULL;
$temp_value = set_value('desg_code');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['desg_code'] : NULL);
}
?>
                                <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="desg_code"><?php echo ucfirst($cnt["short_title"]); ?> Code <span class="required">*</span>
                                </label>
                                <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="desg_code" name="desg_code"  type="text" required="required" data-parsley-required-message="Please enter designation description" class="form-control col-md-7 col-xs-12" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Code"/>
                                    <?php echo form_error('desg_code'); ?>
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

    <?php
if ($is_update) {

	$cnt_settings2 = get_site_menu();
	$cnt2 = $cnt_settings2['cnt_10'];
	$cnt_child2 = $cnt2["childs"];
	$is_cnt_settings2 = TRUE;
	$post2_link = $cnt2["url"] . "newpost/";
	$put2_link = $cnt2["url"] . "newput/";
	$delete2_link = $cnt2["url"] . "delete/";
	$employee_list = get_user_based_on_department_or_designation(null, $update_data["desg_id"]);
	?>

    <div class="page-header page-header-default">
        <div class="page-header-content">
            <div class="page-title">
                <h3><span class="text-semibold">
               <?php echo ($is_cnt_settings2) ? ucwords($cnt2["short_title"]) : NULL; ?></span></h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

            <?php if ($this->auth->is_privileged($cnt2["privilege_key"], $this->load->get_var("can_add"))) {?>
            <div class="heading-elements">
                <div class="heading-btn-group">
                    <a href="<?php echo $post2_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b>New <?=($is_cnt_settings2) ? ucwords($cnt2["short_title"]) : NULL;?></a>
                </div>
            </div>
            <?php }?>
        </div>
    </div>
    <div class="row">
   <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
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
			//$td1_str = $value["uacc_username"];
			$td2_str = $value["uacc_email"];

			$td5_data = strtotime($value["uacc_date_added"]);
			$td5_str = date("j M, Y", $td5_data);

			$edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";
			$active_str = NULL;
			$suspend_str = NULL;

			if ($this->auth->is_privileged($cnt2["privilege_key"], $this->load->get_var("can_update"))) {
				$temp_put_link = $put2_link . $id . '/emp_edit';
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
            height: 200,
            theme: 'modern',
            // plugins: [
            //     'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            //     'searchreplace wordcount visualblocks visualchars code fullscreen',
            //     'insertdatetime media nonbreaking save table contextmenu directionality',
            //     'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
            // ],
            toolbar1: 'bold italic underline| alignleft aligncenter alignright alignjustify | bullist numlist',
            // toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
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