<?php
// Created By: Chetan Kukadiya
// Date: 23-04-2018

$cnt_settings = array();
$is_cnt_settings = FALSE;
$child = NULL;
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
}
$is_admin = $this->auth->is_admin();
?>
<script type="text/javascript">
    var filter_link = ids = "";
</script>
<div class="row">
    <div class="page-title">
        <div class="title_left">
            <h3>
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : ucwords($cnt["full_title"])); ?>
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_content">
                <div role="alert" class="alert alert-warning alert-dismissible fade in hidden">
                    <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span>
                    </button>
                    This form seems to be invalid
                </div>
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left"
                      method="post" action="<?php echo current_full_url(); ?>">
                    <div class="row">
                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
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
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="title">Title<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="title" name="title" type="text" required="required" class="form-control col-md-7 col-xs-12"/>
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
			$field_value = $date->format("m/d/Y");
		}
	}
}
?>
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="date">Date<span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input value="<?php echo $field_value; ?>" id="date" name="date" type="text" required="required" class="form-control col-md-7 col-xs-12 date_type"/>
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
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="comments">Comments/Summary<span class="required">*</span></label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <textarea id="comments" rows="5" name="comments" type="text" required="" class="form-control col-md-7 col-xs-12"><?php echo $field_value; ?></textarea>
                                    <?php echo form_error('comments'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                                    <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php if ($is_update) {
	$this->load->view('grade/stakeholder/index', compact('output_data', 'type'));
}
?>
</div>

<?php $this->load->view("templates/common_footer_1");?>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $(".date_type").datetimepicker({
            format: 'MM/DD/YYYY',
            //minDate:new Date(),
        });

        CKEDITOR.replace( 'comments', {
            // Define the toolbar groups as it is a more accessible solution.
            height: '200px',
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
           removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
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
            "order": [],
            "ajax": {
                "url": filter_link,
                "type": "POST",
                "data":{'pg_id':ids,'type':type},
            },
            "columnDefs": [{"targets": [ 0,6 ],"orderable": false,className: "text-center"}],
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
                                display_toast(null, returnData.msg_string, toast_option_success);
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
                            $("#priv_delete_modal").modal('hide');
                        } else {
                            display_toast(null, "Server encounter an error", toast_option_error);
                        }

                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        display_toast(null, "Server encounter an error", toast_option_error);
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
    });
</script>