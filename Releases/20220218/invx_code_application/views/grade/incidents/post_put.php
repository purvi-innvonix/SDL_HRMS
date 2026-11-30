<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018

$cnt_settings = $update_data = array();
$is_cnt_settings = FALSE;
$child = $post_stakeholder_link = NULL;
$holidays = array();
$type = "incidents";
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
	$is_update = TRUE;
	$post_stakeholder_link = $cnt["url"] . "post_stakeholder/" . $output_data["update_data"]['inci_id'];
}
$is_admin = $this->auth->is_admin();
$user_list = get_user_active_short_list();
$grade_points = $this->config->item('grade');
$grade_points = $grade_points['points'];
$back = base_url() . "grade/incidents/";
?>
<style>
/* Added slider css */
    .scroll-content-wrapper{
        padding-left: 0px !important;
    }

    .scroll-main-css{
        position: sticky !important;
    }

    .scrollcss {
        overflow-y: unset !important;
        position: unset !important;
    }
    /* End slider */
</style>

<script type="text/javascript">
    var filter_link = ids = type = "";
    $('body').addClass('sidebar-xs');
</script>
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
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="panel-heading">
            <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                </button>
                This form seems to be invalid
            </div>
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="">
                                <div class="form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="project_id">Title<span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-9 col-xs-12">
                                        <?php
$field_value = NULL;
$temp_value = set_value('title');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['title']) && !empty($update_data['title'])) {
			$field_value = $update_data['title'];
		}
	}
}
?>
                                        <input value="<?php echo $field_value; ?>" id="title" name="title" type="text" class="form-control" placeholder="Title"/>
                                        <?php echo form_error('title'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php
$field_value = NULL;
$temp_value = set_value('date');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	if ($is_update) {
		if (isset($update_data['date']) && !empty($update_data['date'])) {
			$date = new DateTime($update_data['date']);
			$field_value = $date->format("d-m-Y");
		}
	}
}
?>
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="date">Incident Date<span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-9 col-xs-12">
                                        <input value="<?php echo $field_value; ?>" id="date" name="date" type="text" class="form-control col-md-7 col-xs-12 date_type has-required" placeholder="Incident Date"/>
                                        <?php echo form_error('date'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <?php
$field_value = NULL;
$temp_value = set_value('comments');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = ($is_update ? $update_data['comments'] : NULL);
}
?>
                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="comments">Comments/Summary<span class="required">*</span></label>
                                    <div class="col-md-6 col-sm-9 col-xs-12 editor">
                                        <textarea id="" rows="5" name="comments" type="text" required="" class="form-control comments has-required"><?php echo $field_value; ?></textarea>
                                        <?php echo form_error('comments'); ?>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="row"><hr></div>
                    <?php
$temp_stake_count = 2;
if (!$is_update) {
	?>
                    <div class="row stakeholders">
                    <?php
$temp_stakeholder_value = set_value('stakeholder');
	if (isset($temp_stakeholder_value) && !empty($temp_stakeholder_value)) {
		$temp_stake_count = count($temp_stakeholder_value) + 1;
		$stke_count = 1;
		foreach ($temp_stakeholder_value as $stakeholder_value) {
			?>
                        <div class="stakeholder-inner">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="ln_solid"></div>
                                <div class="row">
                                    <?php if ($stke_count > 1) {?>
                                    <button type="button" class="btn btn-danger remove-stake pull-right"><i class="icon-cross" title="Remove Stakeholder"></i></button>
                                    <?php }?>
                                    <div class="form-group">
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label" for="">User Account<span class="required">*</span>
                                            </label>
                                            <select class="select2_group select form-control has-required" name="stakeholder[<?=$stke_count?>][uacc_id]" id="uacc_id" data-placeholder="Select User Account">
                                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                                            <?php
$field_value = NULL;
			if (isset($stakeholder_value['uacc_id']) && !empty($stakeholder_value['uacc_id'])) {
				$field_value = $stakeholder_value['uacc_id'];
			}

			if (isset($user_list) && !empty($user_list)) {
				foreach ($user_list as $user) {
					echo "<option " . ((isset($field_value) && intval($field_value) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
				}
			}?>
                                            </select>
                                            <?php echo form_error('stakeholder[' . $stke_count . '][uacc_id]'); ?>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label" for="">Rating<span class="required">*</span>
                                            </label>
                                            <select name='stakeholder[<?=$stke_count?>][grade]' class="select2_group select form-control has-required" data-placeholder="Ratingt">
                                                <option value='' selected='selected' disabled='disabled'>Rate User</option>
                                            <?php
$field_value = NULL;
			if (isset($stakeholder_value['grade']) && !empty($stakeholder_value['grade'])) {
				$field_value = $stakeholder_value['grade'];
			}
			$count = 1;
			$length = count($grade_points);
			foreach ($grade_points as $points) {
				echo "<option " . ((isset($field_value) && intval($field_value) == intval($points)) ? "selected='selected'" : "") . " value='" . $points . "'>" . $points . ($count == 1 ? ' - Very Poor' : '') . ($count == $length ? ' - Excellent' : '') . "</option>";
				$count++;
			}
			?>
                                            </select>
                                            <?php echo form_error('stakeholder[' . $stke_count . '][grade]'); ?>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label" for="">Date</label>
                                            <?php
$field_value = NULL;
			if (isset($stakeholder_value['date']) && !empty($stakeholder_value['date'])) {
				$field_value = $stakeholder_value['date'];
			}
			?>
                                            <input value="<?php echo $field_value; ?>" id="date" name="stakeholder[<?=$stke_count?>][date]" type="text" class="form-control col-md-7 col-xs-12 date_type" placeholder="Date"/>
                                            <?php echo form_error('stakeholder[' . $stke_count . '][date]'); ?>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                            <label class="control-label" for="feedback">Feedback<span class="required">*</span></label>
                                            <?php
$field_value = NULL;
			if (isset($stakeholder_value['feedback']) && !empty($stakeholder_value['feedback'])) {
				$field_value = $stakeholder_value['feedback'];
			}
			?>
                                            <textarea id="feedback" rows="5" name="stakeholder[<?=$stke_count?>][feedback]" type="text" class="form-control feedback has-required"><?php echo $field_value; ?></textarea>
                                                <?php echo form_error('stakeholder[' . $stke_count . '][feedback]'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    <?php
$stke_count++;
		}
	} else {
		?>

                        <div class="stakeholder-inner">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="ln_solid"></div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label" for="">User Account<span class="required">*</span>
                                            </label>
                                            <select class="select2_group select form-control has-required" name="stakeholder[1][uacc_id]" id="uacc_id" data-placeholder="Select User Account">
                                            <option value='' selected='selected' disabled='disabled'>Select User Account</option>
                                            <?php
if (isset($user_list) && !empty($user_list)) {
			foreach ($user_list as $user) {
				echo "<option " . ((isset($user_group) && intval($user_group) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
			}
		}?>
                                            </select>
                                            <?php echo form_error('uacc_id'); ?>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <label class="control-label" for="">Rating<span class="required">*</span>
                                            </label>
                                            <select name='stakeholder[1][grade]' class="select2_group select form-control has-required" data-placeholder="Rate User">
                                                <option value='' selected='selected' disabled='disabled'>Rate User</option>
                                            <?php
$count = 1;
		$length = count($grade_points);
		foreach ($grade_points as $points) {
			echo "<option value='" . $points . "'>" . $points . ($count == 1 ? ' - Very Poor' : '') . ($count == $length ? ' - Excellent' : '') . "</option>";
			$count++;
		}
		?>
                                            </select>
                                            <?php echo form_error('grade'); ?>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12 form-group">
                                            <label class="control-label" for="">Date</label>
                                            <input value="" id="date" name="stakeholder[1][date]" type="text" class="form-control col-md-7 col-xs-12 date_type" placeholder="Date"/>
                                            <?php echo form_error('date'); ?>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                            <label class="control-label" for="feedback">Feedback<span class="required">*</span></label>
                                            <textarea id="feedback" rows="5" name="stakeholder[1][feedback]" type="text" class="form-control feedback has-required"></textarea>
                                            <?php echo form_error('feedback'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
}
	?>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 no-padding mb-20">
                            <div class="ln_solid"></div>
                            <button type="button" class="btn theme-bg-color btn-labeled pull-right new-stake" title="Add New Stakeholder"><b><i class="icon-plus3"></i></b> New Stakeholder</button>
                        </div>
                    </div>
                    <?php }?>
                    <div class="static-footer-btn sticky">
                        <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                        <?php if (!$is_update || $update_data['type'] == 0) {?>
                        <button type="submit" class="btn btn-success" name="draft_basic_detail">Save as Draft</button>
                        <?php }?>
                        <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php if ($is_update) {
	$this->load->view('grade/stakeholder/index', compact('output_data', 'type', 'post_stakeholder_link'));
}
?>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="https://cdn.ckeditor.com/4.8.0/standard/ckeditor.js"></script>
<script type="text/javascript">
    var user_list = jQuery.parseJSON('<?php echo json_encode($user_list); ?>');
    var grade_points = jQuery.parseJSON('<?php echo json_encode($grade_points); ?>');
    var stakeholder_count = "<?php echo $temp_stake_count; ?>";
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('focus',".date_type", function(){
            $(this).datetimepicker({
                format: 'DD-MM-YYYY',
                //minDate:new Date(),
            });
        });

        var config = {
            // Define the toolbar groups as it is a more accessible solution.
            height: '150px',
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
        };

        CKEDITOR.replace( 'comments', config);
        $('.feedback').each(function(e){
            CKEDITOR.replace( this, config);
        });

        $(document).on('click','.remove-stake',function(){
            $(this).parents('.stakeholder-inner').remove();
        });
        $(document).on('click','.new-stake',function(){
            var flag = true;
            var error_message = '';
            if(flag == true){
                var user_account_option = '';

                $.each(user_list, function(k, v) {
                    user_account_option += '<option value="'+v.uacc_id+'">'+v.first_name+' ' +v.last_name+'</option>';
                });

                var grade_points_option = '';
                var gcount = 1;
                var glength = grade_points.length;
                $.each(grade_points, function(k, v) {
                    grade_points_option += '<option value="'+v+'">'+v+(gcount == 1 ? ' - Very Poor' : '') + (gcount == glength ? ' - Excellent' : '')+'</option>';
                    gcount++;
                });

                var Datastr = '<div class="stakeholder-inner">'+
                            '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">'+
                                '<div class="ln_solid"></div>'+
                                '<div class="row">'+
                                    '<button type="button" class="btn btn-danger remove-stake pull-right"><i class="icon-cross" title="Remove Stakeholder"></i></button>'+
                                    '<div class="form-group">'+
                                        '<div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">'+
                                            '<label class="control-label" for="">User Account<span class="required">*</span>'+
                                            '</label>'+
                                            '<select class="select2_group select form-control has-required" name="stakeholder['+stakeholder_count+'][uacc_id]" id="uacc_id" data-placeholder="Select User Account">'+
                                            '<option value="" selected="selected" disabled="disabled">Select User Account</option>'+
                                            user_account_option+
                                            '</select>'+
                                        '</div>'+
                                        '<div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">'+
                                            '<label class="control-label" for="">Rating<span class="required">*</span>'+
                                            '</label>'+
                                            '<select name="stakeholder['+stakeholder_count+'][grade]" class="select2_group select form-control has-required" data-placeholder="Rate User">'+
                                                '<option value="" selected="selected" disabled="disabled">Rate User</option>'+
                                            grade_points_option+
                                            '</select>'+
                                        '</div>'+
                                        '<div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">'+
                                            '<label class="control-label" for="">Date</label>'+
                                            '<input value="" id="date" name="stakeholder['+stakeholder_count+'][date]" type="text" class="form-control date_type" placeholder="Date"/>'+
                                        '</div>'+
                                        '<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">'+
                                            '<label class="control-label" for="feedback">Feedback<span class="required">*</span></label>'+
                                            '<textarea id="feedback'+stakeholder_count+'" rows="5" name="stakeholder['+stakeholder_count+'][feedback]" type="text" class="form-control feedback has-required"></textarea>'+
                                        '</div>'+
                                    '</div>'+
                                '</div>'+
                            '</div>'+
                        '</div>';

                $('.stakeholders').append(Datastr);
                $(".select").select2({
                    allowClear: true,
                });
                CKEDITOR.replace( 'feedback'+stakeholder_count, config);
                stakeholder_count++;
            }
        });
    });
</script>
<script type="text/javascript">
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;

    $(document).ready(function () {
        var all_user_list = $('#all_user_list').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [[4, "desc"]],
            "ajax": {
                "url": filter_link,
                "type": "POST",
                "data":{'pg_id':ids,'type':type},
            },
            "columnDefs": [{"targets": [ 5 ],"orderable": false,className: "text-center"}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && (typeof delete_user_row != "undefined" && delete_user_row != null) || (typeof delete_user_row1 != "undefined" && delete_user_row1 != null))
            {
                var url = delete_link + delete_user_id;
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
                                if((typeof delete_user_row != "undefined" && delete_user_row != null)){
                                    all_user_list.row(delete_user_row).remove().draw(false);
                                }
                                all_user_list.draw();
                                show_stack('success',returnData.msg_string);
                            } else {
                                show_stack('warning',returnData.msg_string);
                                show_stack('error',returnData.msg_string);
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
            var data = $this.attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0){
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });
    });
</script>