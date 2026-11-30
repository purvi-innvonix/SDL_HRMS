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
$back = base_url() . "question/question";
?>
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
                <form class="form-horizontal" role="form" method="post" action="<?php echo base_url() . 'question/question/put'; ?>" id="question_adding_form"  onsubmit="return validate_question_form11(this);" >
                    <div class="form-group">
                        <label for="dept" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12">Category <span class="required">*</span></label>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                            <select class="select" data-placeholder="Select Category" name="dept" id="dept" value="">
                                <option disabled="true" selected>Select Category</option>
                                    <?php
$designation_list = get_specific_que_category(null, true);
$cat_id = $output_data['selected_que']['question_detail'][0]['cat_id'];
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {

	foreach ($designation_list as $key => $value) {
		$selected = '';
		if ($cat_id == $value['cat_id']) {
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
                        <label for="que_type" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12" >Type <span class="required">*</span></label>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                            <select class="select" data-placeholder="Select Type" name="que_type" id="que_type" value="">
                                <option disabled="true" selected>Select Type</option>
                                    <?php

$designation_list = $this->config->item("app_settings_15");
$que_type = $output_data['selected_que']['question_detail'][0]['question_type'];
if (isset($designation_list) && !empty($designation_list) && count($designation_list) > 0) {
	foreach ($designation_list as $key => $value) {
		$selected = '';
		if ($que_type == $value['value']) {
			$selected = 'selected';
		}
		echo "<option value='" . $value['value'] . "' " . $selected . ">" . $value['value'] . "</option>";
	}
}
?>
                             </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12" for="cand_level">Question Text <span class="required">*</span></label>
                        <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                            <textarea name="question_text" id="question_text" class="form-control ckeditor" required="true"><?php echo $output_data['selected_que']['question_detail'][0]['question_text']; ?></textarea>
                            <input type="hidden" value="<?php echo $output_data['selected_que']['question_detail'][0]['id']; ?>" id="ques_id" name="ques_id" >
                        </div>
                    </div>

                    <div class="form-group">
                <label for="Applied_for" class="control-label col-sm-3 col-lg-2 col-md-3 col-xs-12">Answer Options<span class="required">*</span></label>
                <div class="col-sm-6 col-lg-6 col-md-6 col-xs-12">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Answer</th>
                                <th>Option Text</th>
                                 <th>Action</th>
                            </tr>
                        </thead>

                        <?php

if (count($output_data['selected_que']['question_detail']) > 0) {

	if ($output_data['selected_que']['question_detail'][0]['question_type'] == 'MCQ Single Choice') {
		echo '<tbody id="options">';
		$j = 0;
		foreach ($output_data['selected_que']['option_detail'] as $value) {
			if (count($output_data['selected_que']['answer_detail']) > 0) {
				if ($value['id'] == $output_data['selected_que']['answer_detail'][0]['answer_id']) {
					echo '<tr><td><span class="radio-btn checked"><input type="radio" name="answer_select" class="form-control answer_select" checked="true"  value="' . $value['option_text'] . '"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';
				} else {
					echo '<tr><td><span class="radio-btn"><input type="radio" name="answer_select" class="form-control answer_select" ></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';
				}
			} else {
				echo '<tr><td><span class="radio-btn"><input type="radio" name="answer_select" class="form-control answer_select" ></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';
			}
			if ($j == 0) {
				echo '<td><span class="glyphicon glyphicon-plus-sign add_options" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>';
			} else {
				echo '<td><span class="glyphicon glyphicon-minus-sign delete_option" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td>';
			}
			echo "</tr>";
			$j++;
		}
		echo '</tbody>';
		?>

                        <tbody id="multi_select_edit_time" style="display: none;">
                           <tr>
                                <td>
                                    <span class="radio-btn checkbox">
                                        <input type="checkbox" name="answer_select_chk[]" class="form-control answer_select">
                                    </span>
                                </td>
                                <td>
                                    <input type="text" name="answer_options[]" id="edit_time_text1" class="form-control validate_table_ques" placeholder="Option Text" value=""  disabled >
                                </td>
                                <td><span class="glyphicon glyphicon-plus-sign add_options_chk" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>
                            </tr>
                        </tbody>
             <?php } else {
		echo '<tbody id="multi_select">';
		$j = 0;
		$ans_array = explode(",", $output_data['selected_que']['question_detail'][0]['true_ans']);

		foreach ($output_data['selected_que']['option_detail'] as $value) {

			if (count($output_data['selected_que']['answer_detail']) > 0) {

				if (in_array($value['id'], $ans_array)) {
					echo '<tr><td><span class="radio-btn checkbox checked"><input type="checkbox" name="answer_select_chk[]" class="form-control answer_select" checked="true" value="' . $value['option_text'] . '"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';
				} else {

					echo '<tr><td><span class="radio-btn checkbox"><input type="checkbox" name="answer_select_chk[]" class="form-control answer_select" ></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';
				}
			} else {
				echo '<tr><td><span class="radio-btn checkbox "><input type="checkbox" name="answer_select_chk[]" class="form-control answer_select" ></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="' . $value['option_text'] . '" required="true"></td>';

			}

			if ($j == 0) {
				echo '<td><span class="glyphicon glyphicon-plus-sign add_options_chk" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>';
			} else {
				echo '<td><span class="glyphicon glyphicon-minus-sign delete_option_chk" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td>';
			}
			echo "</tr>";
			$j++;

		}
		echo '</tbody>';?>
                        <tbody id="options_edit_time" style="display: none;">
                            <tr>
                                <td>
                                    <span class="radio-btn">
                                    <input type="radio" name="answer_select" class="form-control answer_select">
                                    </span>
                                </td>
                                <td>
                                    <input type="text" name="answer_options[]" id="edit_time_text" class="form-control validate_table_ques" placeholder="Option Text" value=""  disabled>
                                </td>
                                <td><span class="glyphicon glyphicon-plus-sign add_options" style="font-size: 25px;color:#00BCD4;cursor: pointer;"></span></td>
                            </tr>
                        </tbody>
            <?php }
}

?>
                    </table>
                     <div id="error_select_update" style="color: #c3312d; display: none;">Please select answer.</div>
                </div>
                </div>


                <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                           <button type="submit" class="btn btn-success basic_detail" id="ques_update">Save</button>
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

<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>
<script type="text/javascript">
$(document).ready(function(){
    CKEDITOR.replace( 'question_text', {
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
        removeButtons: 'NewPage,Templates,Save,Source,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
        filebrowserUploadUrl: '/innvonix_hrm/trunk/upload.php',
    });
    var x  = '<?php echo $output_data['selected_que']['question_detail'][0]['question_type']; ?>';
    var y  = '<?php echo $output_data['selected_que']['question_detail'][0]['cat_id']; ?>';

    $('#que_type').val(x);
    $('#dept').val(y);
    $('.add_options').click(function(){
        $('#options').append('<tr><td><span class="radio-btn"><input type="radio" name="answer_select" class="form-control answer_select"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" required></td><td><span class="glyphicon glyphicon-minus-sign delete_option" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
    });
    $('#options').on('click','.delete_option',function(){
        $(this).parent().parent().html('');
        $('#ques_add').removeAttr('disabled');
    });



    $('.add_options').click(function(){
        $('#options_edit_time').append('<tr><td><span class="radio-btn"><input type="radio" name="answer_select" class="form-control answer_select"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" required></td><td><span class="glyphicon glyphicon-minus-sign delete_option" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
    });
    $('#options_edit_time').on('click','.delete_option',function(){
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




    $('.add_options_chk').click(function(){
        $('#multi_select_edit_time').append('<tr><td><span class="radio-btn checkbox"><input type="checkbox" name="answer_select_chk[]" class="form-control answer_select"></span></td><td><input type="text" name="answer_options[]" class="form-control validate_table_ques" placeholder="Option Text" value="" required></td><td><span class="glyphicon glyphicon-minus-sign delete_option_chk" style="font-size: 25px;color:#C3312D;cursor: pointer;"></span></td></tr>');
    });

    $('#multi_select_edit_time').on('click','.delete_option_chk',function(){
        $(this).parent().parent().html('');
        $('#ques_add').removeAttr('disabled');
    });




    $('#que_type').change(function(){

        if($(this).val() == 'MCQ Multi Choice')
        {

            $('#multi_select_edit_time').show();
            $("#options :input").attr("disabled", true);
            $("#multi_select :input").attr("disabled", false);
            $('#options_edit_time').hide();
            $('#options').hide();
            $('#multi_select').show();
            $("#edit_time_text").attr("disabled", true);
            $("#edit_time_text1").attr("disabled", false);
        }else{

            $('#multi_select_edit_time').hide();
            $('#options_edit_time').show();
            $("#multi_select :input").attr("disabled", true);
            $("#options :input").attr("disabled", false);
            $('#options').show();
            $('#multi_select').hide();
            $("#edit_time_text").attr("disabled", false);
            $("#edit_time_text1").attr("disabled", true);
        }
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

        if ($('input:checkbox').is(':checked')){
        $(this).parent('span').addClass("checked");
       }
       else
       {
         $(this).parent('span').removeClass('checked');
       }

       if ($('input:radio').is(':checked')){
        $(this).parent('span').addClass("checked");
       }
       else
       {
         $(this).parent('span').removeClass('checked');
       }



});
</script>