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
$back = base_url() . "question/question/";
?>
<style type="text/css">
    .panel-body{
        padding: 0 20px 93px;
    }
    .question_div{
        margin-top: 25px;
    }
</style>

<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : ucwords($cnt["full_title"])); ?></span></h3>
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
                <form class="form-horizontal" role="form" method="post" action="<?php echo base_url() . 'question/question/post'; ?>" id="question_adding_form" >
                    <div class="form-group">
                        <label for="dept" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12">Category <span class="required">*</span></label>
                         <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12" id="input-dpt">
                                                                                 <?php
$field_value = NULL;
$temp_value = set_value('dept');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
}
?>
                            <select class="select" name="dept" id="dept" value="" data-placeholder="Select Category">
                                <option disabled="disabled" selected>Select Category</option>
                <?php
$designation_list = get_specific_que_category(null, true);
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {

	foreach ($designation_list as $key => $value) {
		$selected = '';
		if ($field_value == $value['cat_id']) {
			$selected = 'selected';
		}
		echo "<option value='" . $value['cat_id'] . "' " . $selected . " >" . $value['category_name'] . "</option>";
	}
}
?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="que_type" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12" >Type<span class="required">*</span></label>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12" id="input-typ">
                                                        <?php
$field_value = NULL;
$temp_value = set_value('que_type');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
}
?>
                            <select class="select" data-placeholder="Select Type" name="que_type" id="que_type" value="">
                                <option disabled="true" selected>Select Type</option>
                                    <?php
$designation_list = $this->config->item("app_settings_15");
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {

	foreach ($designation_list as $key => $value) {
		$selected = '';
		if ($field_value == $value['value']) {
			$selected = 'selected';
		}
		echo "<option value='" . $value['value'] . "' " . $selected . " >" . $value['value'] . "</option>";
	}
}
?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12" for="cand_level">Text<span class="">*</span></label>
                                <?php
$field_value = NULL;
$temp_value = set_value('question_text');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
}
?>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                            <textarea name="question_text" id="question_text" class="form-control" ><?php echo $field_value; ?></textarea>
                        </div>
                    </div>

                    <div class="form-group question_div">
                        <label for="answer_select" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12">Answer Options<span class="required">*</span></label>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Answer</th>
                                        <th>Option Text</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="options">
                                    <tr>
                                        <td>
                                            <span class="radio-btn">
                                            <input type="radio" name="answer_select" class="form-control answer_select">
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" id="s1">
                                        </td>
                                        <td><span class="glyphicon glyphicon-plus-sign add_options" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span>
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody id="multi_select" style="display: none;">
                                   <tr>
                                        <td>
                                            <span class="radio-btn checkbox">
                                            <input type="checkbox" name="answer_select_chk[]" class="form-control answer_select" >
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" id="a1">
                                        </td>
                                        <td><span class="glyphicon glyphicon-plus-sign add_options_chk" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div id="error_select_op" style="display: none;">Please select answer.</div>
                             <?php echo form_error('answer_options[]'); ?>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success basic_detail" id="ques_add">Save</button>
                            <a  class="btn btn-danger" href="<?php echo $back; ?>">Cancel</a>
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() . "assets/js/"; ?>quiz.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script src="https://cdn.ckeditor.com/4.8.0/standard/ckeditor.js"></script>

<script type="text/javascript">

    (function ($) {
        $.fn.serializeFormJSON = function () {

            var o = {};
            var a = this.serializeArray();
            $.each(a, function () {
                if (o[this.name]) {
                    if (!o[this.name].push) {
                        o[this.name] = [o[this.name]];
                    }
                    o[this.name].push(this.value || '');
                } else {
                    o[this.name] = this.value || '';
                }
            });
            return o;
        };
    })(jQuery);
    $(document).ready(function(){

        CKEDITOR.replace( 'question_text', {
            // Define the toolbar groups as it is a more accessible solution.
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
            removeButtons: 'NewPage,Templates,Save,Source,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',

            filebrowserUploadUrl: '/innvonix_hrm/trunk/upload.php'
        });

        $('.add_options').click(function(){
            $('#options').append('<tr><td><span class="radio-btn"><input type="radio"  name="answer_select" class="form-control answer_select"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" required></td><td><span class="glyphicon glyphicon-minus-sign delete_option" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
        });
        $('#options').on('click','.delete_option',function(){
            $(this).parent().parent().html('');
            $('#ques_add').removeAttr('disabled');
        });

        // multiple choice.
        $('.add_options_chk').click(function(){
            $('#multi_select').append('<tr><td><span class="radio-btn checkbox"><input type="checkbox" name="answer_select_chk[]" class="form-control answer_select"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" required></td><td><span class="glyphicon glyphicon-minus-sign delete_option_chk" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
        });

        $('#multi_select').on('click','.delete_option_chk',function(){
            $(this).parent().parent().html('');
            $('#ques_add').removeAttr('disabled');
        });

        $('#que_type').change(function(){
            if($(this).val() == 'MCQ Multi Choice')
            {
                $('#options').hide();
                $('#multi_select').show();

            }else{
                 $('#options').show();
                $('#multi_select').hide();

            }
        });

         $('#ques_add').click(function(){
            var desc = CKEDITOR.instances['question_text'].getData();
            $("textarea#question_text").val(desc);
         });

         $(document).on('click','input:radio',function(){
            $("input:radio").parent('span').removeClass('checked');
           $("input:radio:checked").parent('span').addClass("checked");
         });


        $(document).on('click','input:checkbox',function(){
           if ($(this).is(':checked')){
            $(this).parent('span').addClass("checked");
           }
           else
           {
             $(this).parent('span').removeClass('checked');
           }
        });


    });
</script>
